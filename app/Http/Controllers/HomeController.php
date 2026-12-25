<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Client;
use App\Models\Event;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\Target;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\ClientAllotment;
use App\Models\FranchiseAllocation;
use App\Models\MonthlyTarget;
use App\Models\UpdatePopup;
use App\Models\SoftwareUpdate;
use App\Models\Incentive;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function index()
    {
        if (Auth::user()->software_category == 'candidates-master') {
            return redirect('candidate-master/dashboard');
        }

        if (Auth::user()->software_category == 'NSDC') {
            return redirect('nsdc/nsdc-dashboard');
        }


        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return redirect('partner/dashboard');
        }

        if (Cache::has('dashboard_view_cache_' . Auth::user()->id)) {
            return Cache::get('dashboard_view_cache_' . Auth::user()->id);
        }

        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentMonth = $date->format('F');
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(90);
        $pastDate = $pastDate->format('Y-m-d');

        $currentUser = User::find($currentUser);
        $childUsers = $currentUser->descendantIds();
        $users = User::whereIn('id', $childUsers)->get();
        array_unshift($childUsers, $currentUser->id);

        $candidates = 0;
        $positions = 0;
        $clients = 0;
        $openPositionCurrentMonth = 0;
        $closePositionCurrentMonth = 0;
        $candidateApproachCurrentMonth = 0;
        $candidateOfferedCtcCurrentMonth = 0;
        $candidateJoinedAchivedCurrentMonth = 0;
        $totalPosition = 0;
        $totalOffered = 0;
        $totalInterview = 0;
        $totalCompany = 0;
        $hotCompany = 0;
        $coldCompany = 0;
        $deadCompany = 0;



        $monthlyTarget = Target::whereIn('user_id', $childUsers)->whereYear('created_at', Carbon::now()->year)->whereMonth('created_at', Carbon::now()->month)->where('software_category', Auth::user()->software_category)->get();
        $monthlyJoinTarget = (int) $monthlyTarget->sum('month_target');
        $monthlyJoinAchived = (int) $monthlyTarget->sum('complete');
        $monthlyJoinPending = (int) $monthlyTarget->sum('remaining');


        $upcoming_interview = [];
        $offered_candidate = [];

        // Events
        $events = Event::whereDate('date', '=', date('Y-m-d'))->get();

        // Quarter Amount
        $joinedSum = [];


        date_default_timezone_set('Asia/Kolkata'); // Set the timezone to India (Asia/Kolkata)

        $currentHour = date('G');
        if (
            $currentHour >= 0 && $currentHour <= 12
        ) {
            $greeting = 'Good morning!!';
        } elseif ($currentHour >= 12 && $currentHour < 16) {
            $greeting = 'Good Afternoon!!';
        } elseif ($currentHour >= 16 && $currentHour < 19) {
            $greeting = 'Good evening!!';
        } elseif ($currentHour >= 19 && $currentHour < 24) {
            $greeting = 'Good night! - Tata Bye-Bye';
        }

        $target = (object) Auth::user()->getTargetThisQuarter();
        $assignedTarget = $target->target;
        $complete = $target->completed;
        $achievedTarget = $complete;
        $achievedTargetSum = $complete; //$achievedTarget;



        $incentives = Incentive::where('role', 'senior_manager')
            ->orderBy('amount')
            ->get(['name', 'amount', 'image'])
            ->toArray();

        $milestones = [
            ['label' => 'Start', 'amount' => 0],
        ];

        foreach ($incentives as $incentive) {
            $milestones[] = [
                'label' => $incentive['name'],
                'amount' => $assignedTarget + $incentive['amount'],
                'image' => $incentive['image'],
            ];
        }

        $completedSteps = 0;

        for ($i = 0; $i < count($milestones) - 1; $i++) {
            $currentMilestone = $milestones[$i]['amount'];
            $nextMilestone = $milestones[$i + 1]['amount'];

            if ($achievedTarget >= $currentMilestone && $achievedTarget < $nextMilestone) {
                $completedSteps = $i;
                break;
            } elseif ($achievedTarget >= $nextMilestone) {
                $completedSteps = $i + 1;
            }
        }



        $allParents = [];
        $view = view('pages.dashboard', compact('allParents', 'candidates', 'positions', 'clients', 'openPositionCurrentMonth', 'closePositionCurrentMonth', 'candidateApproachCurrentMonth', 'candidateOfferedCtcCurrentMonth', 'candidateJoinedAchivedCurrentMonth', 'currentMonth', 'currentUser', 'currentDate', 'pastDate', 'monthlyJoinTarget', 'monthlyJoinAchived', 'monthlyJoinPending', 'users', 'totalPosition', 'totalOffered', 'totalInterview', 'totalCompany', 'hotCompany', 'coldCompany', 'deadCompany', 'upcoming_interview', 'offered_candidate', 'events', 'joinedSum', 'greeting', 'achievedTargetSum', 'assignedTarget', 'achievedTarget', 'incentives', 'completedSteps', 'milestones'))->render();

        $cachedView = Cache::remember('dashboard_view_cache_' . Auth::user()->id, 300, function () use ($view) {
            return $view;
        });

        return $cachedView;
    }

    function companyCount()
    {

        $currentUser = Auth::user();
        $childUsers = $currentUser->descendantIds();

        $users = User::whereIn('id', $childUsers)->get();
        array_unshift($childUsers, $currentUser->id);


        $clients = 0;
        $clientChildUsers = $childUsers;
        if (in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition'])) {
            $getupperHierarchy = User::where('software_category', Auth::user()->software_category)->whereIn('role', ['admin', 'business_head', 'general_manager'])->pluck('id')->toArray();
            $parentids = array_diff($currentUser->ascendantIds(), $getupperHierarchy);
            $clientChildUsers = array_merge($childUsers, $parentids);
        }

        $allotted_clients = ClientAllotment::whereIn('alloted_to', $clientChildUsers)->pluck('client_id')->toArray();
        $clients = Client::where(function ($query) use ($clientChildUsers, $allotted_clients) {
            $query->whereIn('created_by', $clientChildUsers)
                ->orWhereIn('id', $allotted_clients);
        })->where('software_category', Auth::user()->software_category)->where('is_active', 1)->count();

        return $clients;
    }


    function positionCount()
    {

        $currentUser = User::find(Auth::user()->id);
        $childUsers = $currentUser->descendantIds();
        $users = User::whereIn('id', $childUsers)->get();
        array_unshift($childUsers, $currentUser->id);

        return Position::whereIn('created_by', $childUsers)->where('software_category', Auth::user()->software_category)->where('is_active', 1)->count();
    }

    function candidateCount()
    {
        $currentUser = User::find(Auth::user()->id);
        $childUsers = $currentUser->descendantIds();
        $users = User::whereIn('id', $childUsers)->get();
        array_unshift($childUsers, $currentUser->id);

        return inc_format(Candidate::whereIn('created_by', $childUsers)->where('software_category', Auth::user()->software_category)->where('is_active', 1)->count());
    }

    function openClosePosition()
    {
        $currentUser = User::find(Auth::user()->id);
        $childUsers = $currentUser->descendantIds();
        $users = User::whereIn('id', $childUsers)->get();
        array_unshift($childUsers, $currentUser->id);

        $openPositionCurrentMonth = Position::whereIn('created_by', $childUsers)->where('is_active', 1)->whereYear('created_at', Carbon::now()->year)->whereMonth('created_at', Carbon::now()->month)->where('software_category', Auth::user()->software_category)->count();

        $closePositionCurrentMonth = Position::whereIn('created_by', $childUsers)->where('is_close', 1)->whereYear('created_at', Carbon::now()->year)->whereMonth('created_at', Carbon::now()->month)->where('software_category', Auth::user()->software_category)->count();

        return [
            'openPositionCurrentMonth' => $openPositionCurrentMonth,
            'closePositionCurrentMonth' => $closePositionCurrentMonth,
        ];
    }

    function candidateStats()
    {
        $currentUser = User::find(Auth::user()->id);
        $childUsers = $currentUser->descendantIds();
        $users = User::whereIn('id', $childUsers)->get();
        array_unshift($childUsers, $currentUser->id);

        $candidateApproachCurrentMonth = Pipeline::whereIn('created_by', $childUsers)->whereNotNull('stage')->whereYear('created_at', Carbon::now()->year)->whereMonth('created_at', Carbon::now()->month)->where('software_category', Auth::user()->software_category)->count();

        $candidateOfferedCtcCurrentMonth = Pipeline::whereIn('created_by', $childUsers)->whereNotNull('offerd_ctc')->where('stage', 'offered')->whereYear('created_at', Carbon::now()->year)->whereMonth('created_at', Carbon::now()->month)->where('software_category', Auth::user()->software_category)->sum('offerd_ctc');

        $candidateJoinedAchivedCurrentMonth = Pipeline::whereIn('created_by', $childUsers)->where('stage', 'joined')->whereYear('joining_date', Carbon::now()->year)->whereMonth('joining_date', Carbon::now()->month)->where('software_category', Auth::user()->software_category)->sum('offerd_ctc');

        return [
            'candidateApproachCurrentMonth' => inc_format($candidateApproachCurrentMonth),
            'candidateOfferedCtcCurrentMonth' => inc_format($candidateOfferedCtcCurrentMonth),
            'candidateJoinedAchivedCurrentMonth' => inc_format($candidateJoinedAchivedCurrentMonth),
        ];
    }

    function joinedStats()
    {
        $currentUser = User::find(Auth::user()->id);
        $childUsers = $currentUser->descendantIds();
        array_unshift($childUsers, $currentUser->id);

        $joinedSum = Pipeline::whereIn('created_by', $childUsers)->select('join_quarter', DB::raw('SUM(offerd_ctc) as sum'))->where(['join_quarter_year' => date('Y')])->groupBy('join_quarter')->pluck('sum', 'join_quarter')->toArray();

        return [
            'q1' => inc_format($joinedSum[1] ?? 0),
            'q2' => inc_format($joinedSum[2] ?? 0),
            'q3' => inc_format($joinedSum[3] ?? 0),
            'q4' => inc_format($joinedSum[4] ?? 0),
        ];
    }
    function targetStats()
    {
        $currentUser = User::find(Auth::user()->id);
        $childUsers = $currentUser->descendantIds();
        array_unshift($childUsers, $currentUser->id);

        $quarters = [1, 2, 3, 4];
        $quarterTargets = [];

        $quarterlyTargets = MonthlyTarget::whereIn('user_id', $childUsers)
            ->where('year', date('Y'))
            ->groupBy('quarter')
            ->selectRaw('quarter, COALESCE(SUM(target), 0) as total_target')
            ->pluck('total_target', 'quarter')
            ->toArray();

        foreach ($quarters as $quarter) {
            $quarterTargets[$quarter] = $quarterlyTargets[$quarter] ?? 0;
        }

        $quarterTarget = [1 => $quarterTargets[1], 2 => $quarterTargets[2], 3 => $quarterTargets[3], 4 => $quarterTargets[4]];

        $quarterlyCompleted = Pipeline::whereIn('created_by', $childUsers)
            ->where('join_quarter_year', date('Y'))
            ->groupBy('join_quarter')
            ->selectRaw('join_quarter, COALESCE(SUM(offerd_ctc), 0) as total_offerd_ctc')
            ->pluck('total_offerd_ctc', 'join_quarter')
            ->toArray();

        foreach ($quarters as $quarter) {
            $quarterlyCompleted[$quarter] = $quarterlyCompleted[$quarter] ?? 0;
        }

        $quarterComplate = [1 => $quarterlyCompleted[1], 2 => $quarterlyCompleted[2], 3 => $quarterlyCompleted[3], 4 => $quarterlyCompleted[4]];


        $quarterPendings = [1 => $quarterTargets[1] - $quarterlyCompleted[1], 2 => $quarterTargets[2] - $quarterlyCompleted[2], 3 => $quarterTargets[3] - $quarterlyCompleted[3], 4 => $quarterTargets[4] - $quarterlyCompleted[4]];

        return view('pages.dashboard-target-section', compact('quarterTarget', 'quarterComplate', 'quarterPendings'));
    }

    public function positionReport(Request $request)
    {
        $startDate = $request->fromDate;
        $endDate = $request->toDate;
        $manager_id = $request->id;
        $currentUser = User::find($manager_id);
        $childUsers = $currentUser->descendantIds();
        $users = User::whereIn('id', $childUsers)->get();
        array_unshift($childUsers, $currentUser->id);
        $position = Position::whereIn('created_by', $childUsers)
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)->where('software_category', Auth::user()->software_category)->get();
        $totalPosition = count($position);
        $openPosition = count($position->where('is_active', 1));
        $closePosition = count($position->where('is_close', 1));
        $holdPosition = count($position->where('is_hold', 1));
        return ["total" => $totalPosition, "opened" => $openPosition, "closed" => $closePosition, "hold" => $holdPosition];
    }
    public function companyReport(Request $request)
    {
        $date = Carbon::now();
        $manager_id = $request->id ?? Auth::id();
        $currentUser = User::find($manager_id);
        if (!$currentUser) {
            return ["totalCompany" => 0, "hot" => 0, "cold" => 0, "dead" => 0];
        }
        $childUsers = $currentUser->descendantIds();
        array_unshift($childUsers, $currentUser->id);

        $clientId = Client::whereIn('created_by', $childUsers)
            ->where('is_active', 1)
            ->where('software_category', Auth::user()->software_category)
            ->pluck('id')
            ->toArray();

        $latestPositions = [];
        if (!empty($clientId)) {
            $latestPositions = \Illuminate\Support\Facades\DB::table('positions')
                ->where('software_category', Auth::user()->software_category)
                ->whereIn('client_id', $clientId)
                ->groupBy('client_id')
                ->select('client_id', \Illuminate\Support\Facades\DB::raw('MAX(created_at) as last_created_at'))
                ->pluck('last_created_at', 'client_id')
                ->toArray();
        }

        $hotCompany = 0;
        $coldCompany = 0;
        $deadCompany = 0;
        foreach ($clientId as $id) {
            if (isset($latestPositions[$id])) {
                $lastDate = substr($latestPositions[$id], 0, 10);
                $difference = $date->diffInDays(Carbon::parse($lastDate));
                if ($difference >= 0 && $difference <= 90) {
                    $hotCompany++;
                } elseif ($difference > 90 && $difference <= 180) {
                    $coldCompany++;
                } else {
                    $deadCompany++;
                }
            } else {
                $deadCompany++;
            }
        }

        return ["totalCompany" => count($clientId), "hot" => $hotCompany, "cold" => $coldCompany, "dead" => $deadCompany];
    }

    public function offeredReport(Request $request)
    {
        $startDate = $request->fromDate;
        $endDate = $request->toDate;
        $manager_id = $request->id;
        $currentUser = User::find($manager_id);
        $childUsers = $currentUser->descendantIds();
        $users = User::whereIn('id', $childUsers)->get();
        array_unshift($childUsers, $currentUser->id);
        $offered = Pipeline::whereIn('created_by', $childUsers)
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->where('software_category', Auth::user()->software_category)->whereIn('stage', ['offered', 'joined', 'backout'])->get();
        $offerCandidate = count($offered->where('stage', 'offered'));
        $joinCandidate = count($offered->where('stage', 'joined'));
        $rejectCandidate = count($offered->where('stage', 'backout'));
        return ["offered" => $offerCandidate, "joined" => $joinCandidate, "notJoined" => $rejectCandidate];
    }

    public function interviewReport(Request $request)
    {
        $startDate = $request->fromDate;
        $endDate = $request->toDate;
        $manager_id = $request->id;
        $currentUser = User::find($manager_id);
        $childUsers = $currentUser->descendantIds();
        $users = User::whereIn('id', $childUsers)->get();
        array_unshift($childUsers, $currentUser->id);
        $interview = Pipeline::whereNotNull('interview_date')->whereIn('created_by', $childUsers)
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->where('software_category', Auth::user()->software_category)->get();
        $totalInterview = $interview->count();
        $totalSelected = $interview->where('stage', 'selected')->count();
        $totalRejected = $interview->where('stage', 'rejected')->count();
        $totalNotAttend = $interview->where('stage', 'not_attend')->count();
        return ["total" => $totalInterview, "selected" => $totalSelected, "rejected" => $totalRejected, "notAttend" => $totalNotAttend];
    }

    public function getInterview(Request $request)
    {
        $manager_id = $request->id;
        $pastDate = $request->last;
        $currentDate = $request->present;
        $currentUser = User::find($manager_id);
        $childUsers = $currentUser->descendantIds();
        $users = User::whereIn('id', $childUsers)->get();

        array_unshift($childUsers, $currentUser->id);
        $upcoming_interview = Pipeline::with(['candidate', 'position', 'pco'])->whereNotNull('interview_date')->whereIn('created_by', $childUsers)
            ->whereDate('interview_date', '>=', $currentDate)
            ->where('software_category', Auth::user()->software_category)->get();

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.cards.upcoming_interview_card', compact('upcoming_interview'));
        }
        return view('pages.cards.upcoming_interview_card', compact('upcoming_interview'));
    }

    public function getOffered(Request $request)
    {
        $manager_id = $request->id;
        $pastDate = $request->last;
        $currentDate = $request->present;
        $currentUser = User::find($manager_id);
        $childUsers = $currentUser->descendantIds();
        $users = User::whereIn('id', $childUsers)->get();
        array_unshift($childUsers, $currentUser->id);
        $offered_candidate = Pipeline::whereIn('created_by', $childUsers)->where('stage', 'offered')->whereBetween('created_at', [$pastDate . ' 00:00:00', $currentDate . ' 23:59:59'])->where('software_category', Auth::user()->software_category)->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.cards.offered_candidate_card', compact('offered_candidate'));
        }
        return view('pages.cards.offered_candidate_card', compact('offered_candidate'));
    }

    public function logOut()
    {
        Session::flush();
        Auth::logout();
        return redirect('login');
    }

    public function changeAdminCategory(Request $request)
    {
        $admin = User::find(Auth::user()->id);
        $admin->software_category = $request->value;
        $admin->save();
        Cache::forget('dashboard_view_cache_' . Auth::user()->id);
        Cache::forget('position_list_cache_' . Auth::user()->id);
        return 1;
    }

    public function refreshCache($param)
    {
        $position = 'position_list_cache_' . Auth::user()->id;
        $dashboard = 'dashboard_view_cache_' . Auth::user()->id;
        if ($param == 'position') {
            DB::table('cache')->where('key', 'like', '%' . $position . '%')->delete();
        } else if ($param == 'dashboard') {
            Cache::forget($dashboard);
        }
        return back();
    }

    public function addUpdate()
    {
        $updates = SoftwareUpdate::orderBy('update_date', 'desc')->orderBy('id', 'desc')->get();
        return view('pages.position.update-popup', compact('updates'));
    }

    public function saveSoftwareUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'color_tag' => 'required|string',
            'update_date' => 'required|date',
        ]);

        $update = new SoftwareUpdate();
        $update->title = $request->title;
        $update->description = $request->description;
        $update->color_tag = $request->color_tag;
        $update->update_date = $request->update_date;
        $update->software_category = Auth::user()->software_category;
        $update->created_by = Auth::user()->id;
        $update->link = $request->link;
        $update->save();

        // Trigger popup for all users
        User::query()->update(['is_pop_show' => 1]);

        return back()->with('success', 'Software Update saved successfully and popup triggered for all users.');
    }

    public function deleteSoftwareUpdate($id)
    {
        $update = SoftwareUpdate::where('id', $id)->first();
        if ($update) {
            $update->delete();
            return back()->with('success', 'Software Update deleted successfully.');
        }
        return back()->with('error', 'Update not found or unauthorized.');
    }


    public function showPopupUser()
    {
        // Total updates count
        $totals = SoftwareUpdate::count();

        // Today's updates count
        $totayCount = SoftwareUpdate::whereDate('update_date', today())
            ->count();

        // Get all updates
        $updates = SoftwareUpdate::orderBy('update_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Render view
        $view = view('pages.position.show-popup', compact(
            'updates',
            'totals',
            'totayCount'
        ))->render();

        $status = Auth::user()->is_pop_show;

        return response()->json([
            'response' => $view,
            'status' => $status,
            'total_count' => $totals,
            'today_count' => $totayCount,
        ]);
    }


    public function closePopupUser()
    {
        $user = User::find(Auth::user()->id);
        $user->is_pop_show = 0;
        $user->save();
        return 1;
    }

    public function latestUpdates()
    {
        $updates = SoftwareUpdate::orderBy('update_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();
        return view('pages.position.latest_updates', compact('updates'));
    }


    public function checkPrescreeningReverts()
    {
        $logged_in_user_id = Auth::user()->id;
        // Find all completed pre-screening tokens sent by this user that haven't been popup-notified yet
        $reverts = \App\Models\RelatedCandidateToken::where('mail_send_by_id', $logged_in_user_id)
            ->whereNotNull('is_interested')
            ->where('popup_seen', 0)
            ->with('candidate', 'position')
            ->get();
        if ($reverts->isEmpty()) {
            return response()->json(['status' => false]);
        }
        // Render HTML view containing the popup info
        $html = view('pages.related_candidate.prescreening_popup', compact('reverts'))->render();
        return response()->json([
            'status' => true,
            'response' => $html,
            'ids' => $reverts->pluck('id')->toArray()
        ]);
    }
    public function dismissPrescreeningPopup(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            \App\Models\RelatedCandidateToken::whereIn('id', $ids)
                ->where('mail_send_by_id', Auth::user()->id)
                ->update(['popup_seen' => 1]);
        }
        return response()->json(['success' => true]);
    }

    function getCandidateByName(Request $request)
    {
        $query = Candidate::query();

        if ($request->filled('name')) {
            // $query->where('name', 'like', '%' . $request->name . '%');
            $query->where('name', $request->name);
        }

        if ($request->filled('current_title')) {
            $query->where('current_title', 'like', '%' . $request->current_title . '%');
        }

        if ($request->filled('highest_qualification')) {
            $query->where('highest_qualification', $request->highest_qualification);
        }

        $results = $query->get();

        foreach ($results as $result) {
            $result->rrpath = Storage::disk('s3')->temporaryUrl('candidate_resume/' . $result->resume_file, now()->addMinutes(5));
        }

        return response()->json([
            'success' => true,
            'data' => $results,
        ]);
    }

    function emailSection()
    {
        return view('pages.email_section');
    }

    public function agreeExtensionUpdate(Request $request)
    {
        $user = \App\Models\User::find(\Auth::user()->id);
        $user->extension_updated = 1;
        $user->save();
        \Illuminate\Support\Facades\Cache::forget('dashboard_view_cache_' . \Auth::user()->id);
        return response()->json(['status' => true]);
    }
}
