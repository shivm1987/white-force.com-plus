<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PartnerSheetController extends Controller
{
    public function partnerSheetView()
    {
        $currentUser = Auth::user();
        $candidates = DB::table('candidates');
        $excelSheet = DB::table('calling_sheets')->where('created_by', $currentUser->id)->get();
        $count = $candidates->count();
        return view('partner.pages.sheet.sheet_view', compact('candidates', 'excelSheet', 'currentUser'));
    }


    public function partnerSheetViewList(Request $request)
    {
        $user    = Auth::user();
        $isAdmin = $user->role === 'admin';

        // Admin => full category data | Others => own + team (hierarchy below them)
        $teamIds = $isAdmin ? null : $this->getTeamIds($user);

        // if ($user->role === 'assistant_manager') {
        //     $manager = getParent($user->id, 1);
        //     $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
        // } elseif ($user->role === 'talent_acquisition') {
        //     $manager = getParent($user->id, 2);
        //     $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
        // } elseif ($user->role === 'manager') {
        //     $teamIds = array_unique([$user->parent->id, $user->id, ...$user->descendantIds()]);
        // } else {
        //     $teamIds = array_unique([$user->id, ...$user->descendantIds()]);
        // }

        $query = DB::table('calling_sheets as cs')
            ->leftJoin('users as cu', 'cu.id', '=', 'cs.created_by')
            ->leftJoin('users as mu', 'mu.id', '=', 'cs.manager_id')
            ->where('cs.software_category', $user->software_category);

        if (!$isAdmin) {
            $query->where(function ($q) use ($teamIds, $user) {
                $q->whereIn('cs.created_by', $teamIds)
                    ->orWhere('cs.manager_id', $user->id);
            });
        }

        // ---------------- Filters ----------------
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('cs.candidate_name', 'like', "%{$s}%")
                    ->orWhere('cs.mobile', 'like', "%{$s}%")
                    ->orWhere('cs.company_name', 'like', "%{$s}%")
                    ->orWhere('cs.position', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status'))       $query->where('cs.status', $request->status);
        if ($request->filled('company_name')) $query->where('cs.company_name', 'like', '%' . $request->company_name . '%');
        if ($request->filled('position'))     $query->where('cs.position', 'like', '%' . $request->position . '%');
        if ($request->filled('location'))     $query->where('cs.location', 'like', '%' . $request->location . '%');
        if ($request->filled('reference'))    $query->where('cs.reference', 'like', '%' . $request->reference . '%');
        if ($request->filled('from_date'))    $query->whereDate('cs.created_at', '>=', $request->from_date);
        if ($request->filled('to_date'))      $query->whereDate('cs.created_at', '<=', $request->to_date);

        if ($request->filled('created_by')) {
            // non-admin sirf apni team ke member ko hi filter kar sake
            if ($isAdmin || in_array((int) $request->created_by, $teamIds)) {
                $query->where('cs.created_by', $request->created_by);
            }
        }

        // ---------------- Stats (filter ke hisaab se) ----------------
        $stats = (clone $query)->selectRaw("
            COUNT(*) as total,
            SUM(LOWER(cs.status) = 'positive') as positive,
            SUM(LOWER(cs.status) = 'negative') as negative,
            SUM(DATE(cs.created_at) = CURDATE()) as today
        ")->first();

        // ---------------- Dropdown data ----------------
        $statuses = (clone $query)->whereNotNull('cs.status')->where('cs.status', '!=', '')
            ->distinct()->orderBy('cs.status')->pluck('cs.status');

        $members = DB::table('users')
            ->where('software_category', $user->software_category)
            ->when(!$isAdmin, fn($q) => $q->whereIn('id', $teamIds))
            ->orderBy('name')
            ->get(['id', 'name']);

        // ---------------- Listing ----------------
        $perPage = in_array((int) $request->per_page, [10, 25, 50, 100]) ? (int) $request->per_page : 25;

        $sheets = $query
            ->select('cs.*', 'cu.name as created_by_name', 'mu.name as manager_name')
            ->orderByDesc('cs.id')
            ->paginate($perPage)
            ->withQueryString();

        return view('partner.pages.sheet.list', compact('sheets', 'stats', 'statuses', 'members', 'isAdmin'));
    }

    public function DeleteRow($id)
    {
        $query = DB::table('calling_sheets')->where('id', $id)->first();
        if ($query) {
            DB::table('calling_sheets')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Row deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Row not found');
        }
    }

    private function getTeamIds($user)
    {
        if ($user->software_category === 'partner') {
            return [(int) $user->id];
        }

        $ids   = [(int) $user->id];
        $queue = [(int) $user->id];

        while (!empty($queue)) {
            $children = DB::table('users')
                ->whereIn('parent_id', $queue)          // <-- apna column
                ->pluck('id')
                ->map(fn($id) => (int) $id)
                ->diff($ids)
                ->values()
                ->all();

            $ids   = array_merge($ids, $children);
            $queue = $children;
        }

        return $ids;
    }
}
