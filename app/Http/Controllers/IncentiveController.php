<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Incentive;
use App\Models\MonthlyTarget;
use App\Models\Pipeline;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;

class IncentiveController extends Controller
{
    public function incentiveCreate()
    {
        $roles = User::select('role')->where('software_category', Auth::user()->software_category)->distinct()->get();
        $users = User::where('software_category', Auth::user()->software_category)->get();
        return view('pages.incentive.incentive-create', compact('roles', 'users'));
    }

    public function incentiveStore(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'role' => 'required|string|max:255',
        ]);
        $incentive = new Incentive();
        $incentive->created_by = Auth::user()->id;
        $incentive->name = $validatedData['name'];
        $incentive->amount = $validatedData['amount'];
        $incentive->role = $validatedData['role'];
        $basePath = 'incentive_image/';
        $incentive->image = $basePath . uploadImageWithBase64($request->imageBaseString, $basePath);
        $incentive->software_category = Auth::user()->software_category;
        $incentive->save();
        return redirect('incentive-create')->with('success', 'Incentive successfully stored!');
    }

    public function incentiveList(Request $request)
    {
        $incentives = Incentive::where('software_category', Auth::user()->software_category);
        if ($request->name) {
            $incentives = $incentives->where('id', $request->name);
        }

        if ($request->amount) {
            $incentives = $incentives->where('amount', $request->amount);
        }
        $incentives = $incentives->orderBy('id', 'DESC')->paginate(25);
        $incentives->appends($request->all());

        if ($incentives->isEmpty()) {
            return view('404page.404page');
        }
        $users = User::get();
        return view('pages.incentive.list', compact('incentives', 'users'));
    }

    public function editIncentive($id)
    {
        $incentive = Incentive::find($id);
        $roles = User::select('role')->distinct()->get();
        return view('pages.incentive.edit', compact('roles', 'incentive'));
    }

    public function editIncentiveSave(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'role' => 'required|string|max:255',
        ]);

        $incentive = Incentive::find($id);
        $incentive->name = $request->name;
        $incentive->amount = $request->amount;
        $incentive->role = $request->role;
        $incentive->software_category = Auth::user()->software_category;

        if ($request->filled('imageBaseString')) {
            $basePath = "incentive_image/";
            $incentive->image = $basePath . uploadImageWithBase64($request->imageBaseString, $basePath);
        }

        $incentive->save();
        return redirect('incentive-list')->with('success', 'Incentive updated successfully.');
    }

    public function deleteIncentive($id)
    {
        $incentive = Incentive::findOrFail($id);
        $incentive->delete();
        return redirect('incentive-list')->with('success', 'Incentive successfully deleted!');
    }

    public function checkIncentive(Request $request)
    {
        $exists = Incentive::where('name', 'like', '%' . $request->name . '%')->where('amount', $request->amount)->exists();
        return response()->json(['exists' => $exists]);
    }

    public function searchProgressss(Request $request)
    {
        $month = $request->input('month', '0'); // Default to '0' for "All"
        $user_id = $request->input('user_id', '0'); // Default to '0' for "All"

        $assignTargetQuery = MonthlyTarget::where('is_assigned', 1)
            ->where('year', now()->year)->where('user_id', 4)->sum('target');

        $user_business = Pipeline::selectRaw('owner, SUM(offerd_ctc) as total_ctc')
            ->where('is_joined', 1)
            ->whereYear('joining_date', now()->year)
            ->where('owner', 4)
            ->groupBy('owner')->get();

        $incentives = Incentive::where('created_by', 4)->get();
        return $incentives;

        foreach ($userCTCSums as $userCTC) {
            $userCTC->percentage = ($assignTarget > 0) ? ($userCTC->total_ctc / $assignTarget) * 100 : 0;
        }

        $userName = ""; // Initialize user name for view
        $users = User::all(); // Get all users for dropdown options

        return view('pages.incentive.progress-bar', compact('users', 'userCTCSums', 'assignTarget', 'month', 'user_id', 'userName', ));
    }

    public function searchProgresss(Request $request)
    {
        $month = $request->input('month', '0'); // Default to '0' for "All"
        $user_id = $request->input('user_id', '0');

        $users = User::where('is_active', 1)->get();
        $userName = $users->where('id', $user_id)->value('name');

        $user = User::find($request->user_id ?? 1);
        $allChilds = array_merge([(int) $request->user_id], $user->descendantIds());
        $targets = [];
        foreach ($allChilds as $child) {
            $targetSum = MonthlyTarget::where('user_id', $child)->where('is_assigned', 1)
                ->where('year', now()->year)->sum('target');
            $targets[$child] = $targetSum;
        }
        $complete = [];
        foreach ($allChilds as $child) {
            $completeTarget = Pipeline::where('owner', $child)->where('is_joined', 1)->where('cre_quarter_year', now()->year)
                ->sum('offerd_ctc');
            $complete[$child] = $completeTarget;
        }

        $results = array_combine(
            array_keys($targets),
            array_map(function ($target, $offered) {
                $percentage = $target > 0 ? ($offered / $target) * 100 : 0;
                return [
                    'offered' => $offered,
                    'target' => $target,
                    'percentage' => number_format($percentage, 2),
                ];
            }, $targets, $complete)
        );

        $collection = collect($results);
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 25;
        $total = $collection->count();
        $items = $collection->slice(($currentPage - 1) * $perPage, $perPage)->all();
        $paginatedResults = new LengthAwarePaginator($items, $total, $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'query' => request()->all(),
        ]);
        return view('pages.incentive.progress-bar', compact('users', 'user_id', 'month', 'paginatedResults'));
    }

    public function searchProgress(Request $request)
    {

        $currentYear = now()->year;
        $auth_user_id = Auth::user()->role === 'admin' ? 2 : Auth::user()->id;

        $assignTargetQuery = MonthlyTarget::where('is_assigned', 1)
            ->where('year', $currentYear)
            ->where('user_id', $auth_user_id)
            ->sum('target');

        $userBusiness = Pipeline::selectRaw('owner, SUM(offerd_ctc) as total_ctc')
            ->where('is_joined', 1)
            ->whereYear('joining_date', $currentYear)
            ->where('owner', $auth_user_id)
            ->groupBy('owner')
            ->first();

        $totalCtc = $userBusiness ? $userBusiness->total_ctc : 0;

        $totalIncentives = Incentive::where('created_by', $auth_user_id)->sum('amount');
        $incentives = Incentive::where('created_by', $auth_user_id)->get();

        $dataPoints = [
            'Assigned Target' => $assignTargetQuery,
            'Achieved Business' => $totalCtc,
        ];

        $colors = ['red', 'green', 'blue', 'orange', 'magenta', 'yellow'];
        foreach ($incentives as $index => $incentive) {
            $dataPoints[$incentive->name] = [
                'amount' => $incentive->amount,
                'color' => $colors[$index % count($colors)],
            ];
        }

        // Calculate progress percentage
        $progress = $assignTargetQuery > 0 ? ($totalCtc / $assignTargetQuery) * 100 : 0;

        // Retrieve all users for dropdown options
        $users = User::all();
        $user_id = "";
        $month = "";
        // Pass the data to the view
        return view('pages.incentive.progress-bar', compact(
            'dataPoints',
            'progress',
            'totalCtc',
            'assignTargetQuery',
            'totalIncentives',
            'users',
            'user_id',
            'month'
        ));
    }
}
