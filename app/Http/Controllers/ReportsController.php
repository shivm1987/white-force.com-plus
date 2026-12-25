<?php

namespace App\Http\Controllers;

use App\Exports\CallingSheetExport;
use App\Exports\CompanyReportExport;
use App\Exports\InterviewPanelReportExport;
use App\Exports\JoiningReportExport;
use App\Exports\LineupCountExport;
use App\Exports\LineupReportExport;
use App\Exports\PipelineExport;
use App\Models\Analysis;
// use Illuminate\Support\Facades\Auth;
use App\Models\Candidate;
use App\Models\CandidateResponse;
use App\Models\Client;
use App\Models\ClientAllotment;
use App\Models\Enquiry;
use App\Models\Hr;
use App\Models\Pipeline;
use App\Models\PipelineReportRemark;
use App\Models\Position;
use App\Models\RelatedCandidateToken;
use App\Models\ResumeMatchingRequest;
use App\Models\Sheet;
use App\Models\SocialPost;
use App\Models\Source;
use App\Models\Target;
use App\Models\ThirdPartyJobs;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ReportsController extends Controller
{
    public function index()
    {

        $user = Auth::user()->role;
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.index', compact('user'));
        }
        return view('reports.index', compact('user'));
    }

    public function social_list_report()
    {
        $admin = Auth::user()->role == 'admin';
        $report = true;
        $allUsers = User::where('role', 'social_media')->select('name')->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.social_media.list', compact(['admin', 'report', 'allUsers']));
        }
        return view('pages.social_media.list', compact(['admin', 'report', 'allUsers']));
    }

    public function social_list_report_data(Request $request)
    {
        $posts = SocialPost::query();
        $admin = Auth::user()->role == 'admin';
        $report = true;

        if ($request->user_id) {
            $posts->where('created_by', $request->user_id);
        }

        if ($request->start_date) {
            $startDate = Carbon::parse($request->start_date);

            if ($request->end_date) {
                $endDate = Carbon::parse($request->end_date);
            } else {
                $endDate = Carbon::now();
            }

            $posts->whereBetween('created_at', [$startDate, $endDate]);
        }

        $posts = $posts->orderBy('id', 'desc')->with('createdBy')->get();

        return view('reports.social_list_report_data', compact(['posts', 'admin', 'report']));
    }

    public function job_analysis_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();
        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('d M');
            $start->addDay();
        }
        $allParents = getAllParentRollWise();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.job_analysis_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
        }
        return view('reports.job_analysis_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
    }

    public function job_analysis_report_data(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $manager_id = $request->parent_id;

        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay();
        }
        $allChilds = User::where('parent_id', $manager_id)->where('software_category', Auth::user()->software_category)->pluck('id')->toArray();
        array_unshift($allChilds, (int) $manager_id);
        $team = User::whereIn('id', $allChilds)->orderByRaw("FIELD(id, '" . implode("','", $allChilds) . "')")->pluck('name')->toArray();
        $combine = [];
        $counts = [];
        foreach ($allChilds as $key => $id) {
            $countsRow = [];
            for ($i = 0; $i < count($dates); $i++) {
                $countsRow[$i] = Analysis::where('user_id', $id)->whereDate('created_at', Carbon::parse($dates[$i]))->count();
            }
            $score = [];
            for ($i = 0; $i < count($dates); $i++) {
                $score[$i] = Analysis::where('user_id', $id)->whereDate('created_at', Carbon::parse($dates[$i]))->select('score', 'created_at', 'jd_name', 'resume_name')
                    ->get();
            }

            $counts['id'] = $id;
            $counts['name'] = $team[$key];
            $counts['counts'] = $countsRow;
            $counts['total'] = array_sum($countsRow);
            $counts['score'] = $score;
            $combine[] = $counts;
        }

        // return $combine;
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.job_analysis_report_data', compact('dates', 'combine'));
        }
        return view('reports.job_analysis_report_data', compact('dates', 'combine'));
    }

    public function job_analysis_report_miltiple()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();
        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('d M');
            $start->addDay(); // Increment the date by one day
        }
        $allParents = getAllParentRollWise();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.job_analysis_report_multiple', compact('allParents', 'currentDate', 'pastDate', 'dates'));
        }


        return view('reports.job_analysis_report_multiple', compact('allParents', 'currentDate', 'pastDate', 'dates'));
    }

    public function job_analysis_report_multiple_data(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $manager_id = $request->parent_id;

        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay();
        }

        $allChilds = User::where('parent_id', $manager_id)->where('software_category', Auth::user()->software_category)->pluck('id')->toArray();

        array_unshift($allChilds, (int) $manager_id);

        $team = User::whereIn('id', $allChilds)->orderByRaw("FIELD(id, '" . implode("','", $allChilds) . "')")->pluck('name')->toArray();

        $combine = [];
        $counts = [];
        foreach ($allChilds as $key => $id) {
            $countsRow = [];
            for ($i = 0; $i < count($dates); $i++) {
                $countsRow[$i] = ResumeMatchingRequest::where('user_id', $id)->whereDate('created_at', Carbon::parse($dates[$i]))->sum('requested_resume_count');
            }

            $counts['id'] = $id;
            $counts['name'] = $team[$key];
            $counts['counts'] = $countsRow;
            $counts['total'] = array_sum($countsRow);
            //$counts['score'] = $score;
            $combine[] = $counts;
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.job_analysis_report_multiple_data', compact('dates', 'combine'));
        }

        // return $combine;
        return view('reports.job_analysis_report_multiple_data', compact('dates', 'combine'));
    }

    public function monthly_target_report()
    {
        $allParents = getAllParentRollWise();

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.monthly_target_report', compact('allParents'));
        }

        return view('reports.monthly_target_report', compact('allParents'));
    }

    public function monthly_target_report_data(Request $request)
    {
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
        $curQuarter = ceil(date('n', time()) / 3);
        $roles = allRoles();
        $users = collect(User::where('parent_id', $request->parent_id)->orWhere('id', $request->parent_id)->select('id', 'name', 'profile_image', 'role')->orderByRaw("FIELD(role, '" . implode("','", array_flip($roles)) . "')")->get());
        $all_users_id = $users->pluck('id')->toArray();

        $joined = [];
        $backout = [];
        $quarter_joined = [];
        $currency = '';

        $approach = Pipeline::select('created_by', \DB::raw('count(id) as approach_candidate'))->whereBetween('created_at', [$start_date, $end_date])->whereIn('created_by', $all_users_id)->groupBy('created_by')->pluck('approach_candidate', 'created_by')->toArray();

        if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {
            $joined = Pipeline::select('created_by', \DB::raw('sum(offerd_ctc) as total_join_ctc'))->whereBetween('joining_date', [$start_date, $end_date])->whereIn('created_by', $all_users_id)->where('stage', '=', 'joined')->groupBy('created_by')->pluck('total_join_ctc', 'created_by')->toArray();

            $backout = Pipeline::select('created_by', \DB::raw('sum(offerd_ctc) as total_backout_ctc'))->whereBetween('updated_at', [$start_date, $end_date])->whereIn('created_by', $all_users_id)->where('stage', '=', 'backout')->groupBy('created_by')->pluck('total_backout_ctc', 'created_by')->toArray();

            $quarter_joined = Pipeline::select('created_by', \DB::raw('sum(offerd_ctc) as total_join_ctc'))->where('join_quarter', $curQuarter)->whereIn('created_by', $all_users_id)->where('stage', '=', 'joined')->groupBy('created_by')->pluck('total_join_ctc', 'created_by')->toArray();

            $currency = '₹';
        } elseif (in_array(Auth::user()->software_category, OFFROLE_CATEGORY())) {
            $joined = Pipeline::select('created_by', \DB::raw('count(id) as total_joined'))->whereBetween('joining_date', [$start_date, $end_date])->whereIn('created_by', $all_users_id)->where('stage', '=', 'joined')->groupBy('created_by')->pluck('total_joined', 'created_by')->toArray();

            $backout = Pipeline::select('created_by', \DB::raw('count(id) as total_backout'))->whereBetween('updated_at', [$start_date, $end_date])->whereIn('created_by', $all_users_id)->where('stage', '=', 'backout')->groupBy('created_by')->pluck('total_backout', 'created_by')->toArray();

            $quarter_joined = Pipeline::select('created_by', \DB::raw('count(id) as total_joined'))->where('join_quarter', $curQuarter)->whereIn('created_by', $all_users_id)->where('stage', '=', 'joined')->groupBy('created_by')->pluck('total_joined', 'created_by')->toArray();
        }

        $total_approach = ! empty($approach) ? array_sum($approach) : 0;
        $total_joined = ! empty($joined) ? array_sum($joined) : 0;
        $total_backout = ! empty($backout) ? array_sum($backout) : 0;
        $total_quarter_joined = ! empty($quarter_joined) ? array_sum($quarter_joined) : 0;

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.monthly_target_report_data', compact('approach', 'joined', 'backout', 'quarter_joined', 'users', 'currency', 'total_approach', 'total_joined', 'total_backout', 'total_quarter_joined'));
        }

        return view('reports.monthly_target_report_data', compact('approach', 'joined', 'backout', 'quarter_joined', 'users', 'currency', 'total_approach', 'total_joined', 'total_backout', 'total_quarter_joined'));
    }

    public function month_wise_report()
    {
        $allParents = getAllParentRollWise();

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.month_wise_report', compact('allParents'));
        }

        return view('reports.month_wise_report', compact('allParents'));
    }

    public function month_wise_report_data(Request $request)
    {
        $roles = allRoles();
        $months = monthsArray();
        $users = collect(User::where('parent_id', $request->parent)->orWhere('id', $request->parent)->select('id', 'name', 'profile_image', 'role')->orderByRaw("FIELD(role, '" . implode("','", array_flip($roles)) . "')")->get());
        $all_users_id = $users->pluck('id')->toArray();
        $all_approach_array = [];
        $all_achieved_array = [];
        $currency = '';
        foreach ($months as $month => $month_name) {
            $approach = Pipeline::select('created_by', \DB::raw('count(id) as approach_candidate'))->whereMonth('created_at', '=', date($month))->whereYear('created_at', $request->year)->whereIn('created_by', $all_users_id)->groupBy('created_by')->pluck('approach_candidate', 'created_by')->toArray();
            $all_approach_array[$month] = $approach;
            if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {
                $achieved = Pipeline::select('created_by', \DB::raw('sum(offerd_ctc) as achieved_candidate'))->where('stage', '=', 'joined')->whereMonth('joining_date', '=', date($month))->whereYear('joining_date', $request->year)->whereIn('created_by', $all_users_id)->groupBy('created_by')->pluck('achieved_candidate', 'created_by')->toArray();
                $currency = '₹';
            } elseif (in_array(Auth::user()->software_category, OFFROLE_CATEGORY())) {
                $achieved = Pipeline::select('created_by', \DB::raw('count(id) as achieved_candidate'))->where('stage', '=', 'joined')->whereMonth('joining_date', '=', date($month))->whereYear('joining_date', $request->year)->whereIn('created_by', $all_users_id)->groupBy('created_by')->pluck('achieved_candidate', 'created_by')->toArray();
            }
            $all_achieved_array[$month] = $achieved;
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.month_wise_report_data', compact('months', 'users', 'all_approach_array', 'all_achieved_array', 'currency'));
        }

        return view('reports.month_wise_report_data', compact('months', 'users', 'all_approach_array', 'all_achieved_array', 'currency'));
    }

    public function interview_pannel_report()
    {
        $allParents = getAllParentRollWise();
        $from_date = Carbon::today()->subDays(7)->format('Y-m-d');
        $to_date = Carbon::today()->format('Y-m-d');
        $clients = Client::where('is_active', 1)
            ->where('software_category', Auth::user()->software_category)
            ->orderBy('name', 'asc')
            ->get();


        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.interview_pannel_report', compact('allParents', 'from_date', 'to_date', 'clients'));
        }


        return view('reports.interview_pannel_report', compact('allParents', 'from_date', 'to_date', 'clients'));
    }

    // public function interview_pannel_report_data(Request $request)
    // {
    //     if (empty($request->team)) {
    //         $parent = User::find($request->parent);
    //         $user_ids = $parent->descendantIds();
    //         array_unshift($user_ids, $request->parent);
    //     } else {
    //         $user_ids = [$request->team];
    //     }
    //     $interviews = Pipeline::select('id', 'position_id', 'candidate_id', 'stage', 'interview_date', 'created_by', 'owner')->whereBetween('interview_date', [$request->from_date, $request->to_date])->whereIn('created_by', $user_ids);
    //     if (!empty($request->stage)) {
    //         $interviews = $interviews->where('stage', $request->stage);
    //     }
    //     if (!empty($request->client)) {
    //         $interviews = $interviews->whereHas('position.findClientGet', function ($query) use ($request) {
    //             $query->where('name', 'like', '%' . $request->client . '%');
    //         });
    //     }
    //     $interviews = $interviews->with(['position:id,client_id,position_name,locations', 'position.findClientGet:id,name', 'candidate:id,name,mobile', 'pco:id,name', 'position_owner:id,name'])
    //         ->get();

    //     return view('reports.interview_pannel_report_data', compact('interviews'));
    // }

    public function interview_pannel_report_data(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date',
            'parent' => 'required',
        ]);

        if (empty($request->team)) {
            $parent = User::findOrFail($request->parent);
            $user_ids = $parent->descendantIds();
            array_unshift($user_ids, $request->parent);
        } else {
            $user_ids = [(int) $request->team];
        }

        $cacheKey = 'interview_panel_ids_' . md5(json_encode([
            $request->from_date,
            $request->to_date,
            $request->stage,
            $request->client,
            $user_ids,
        ]));

        $pipelineIds = Cache::remember($cacheKey, 300, function () use ($request, $user_ids) {
            $query = Pipeline::query()
                ->whereBetween('pipelines.interview_date', [
                    $request->from_date,
                    $request->to_date,
                ])
                ->whereIn('pipelines.created_by', $user_ids);
            if (! empty($request->stage)) {
                $query->where('pipelines.stage', $request->stage);
            }
            if (! empty($request->client)) {
                $query->join('positions', 'positions.id', '=', 'pipelines.position_id')
                    ->join('clients', 'clients.id', '=', 'positions.client_id');
                if (is_numeric($request->client)) {
                    $query->where('clients.id', $request->client);
                } else {
                    $query->where('clients.name', 'like', '%' . $request->client . '%');
                }
            }

            return $query->pluck('pipelines.id')->toArray();
        });

        $interviews = Pipeline::whereIn('id', $pipelineIds)
            ->with([
                'position:id,client_id,position_name,locations',
                'position.findClientGet:id,name',
                'candidate:id,name,mobile',
                'pco:id,name',
                'position_owner:id,name',
            ])
            ->withCount(['pipelineRemarks'])
            ->orderByDesc('interview_date')
            ->paginate(50)
            ->appends($request->all());

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.interview_pannel_report_data', compact('interviews'));
        }


        return view('reports.interview_pannel_report_data', compact('interviews'));
    }

    public function quarter_wise_report()
    {
        $allParents = getAllParentRollWise();

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.quarter_wise_report', compact('allParents'));
        }

        return view('reports.quarter_wise_report', compact('allParents'));
    }

    // public function quarter_wise_report_data(Request $request)
    // {
    //     $months = getQuarterMonths($request->quarter);
    //     $roles = allRoles();
    //     if (empty($request->team)) {
    //         $parent = User::find($request->parent);
    //         $user_ids = $parent->descendantIds();
    //         array_unshift($user_ids, $request->parent);
    //     } else {
    //         $user_ids = [$request->team];
    //     }
    //     $users = User::whereIn('id', $user_ids)->select('id', 'name', 'role')->orderByRaw("FIELD(role, '" . implode("','", array_flip($roles)) . "')")->get();

    //     $all_target = $all_offered = $all_joined = [];
    //     $grand_total_offered = $grand_total_joined = $grand_total_remaining = 0;
    //     $spillover_quarter = ($request->quarter == 1) ? 4 : ($request->quarter - 1);
    //     $spillover_quarter_year = ($request->quarter == 1) ? ($request->year - 1) : $request->year;

    //     foreach ($months as $key => $month) {
    //         $user_target = Target::whereIn('user_id', $user_ids)->whereMonth('created_at', $key)->pluck('month_target', 'user_id')->toArray();
    //         $all_target[$key] = !empty($user_target) ? $user_target : [];
    //         if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {
    //             $offered = Pipeline::select('created_by', \DB::raw('sum(offerd_ctc) as total_offered'))->whereMonth('created_at', $key)->whereYear('created_at', $request->year)->whereIn('created_by', $user_ids)->groupBy('created_by')->pluck('total_offered', 'created_by')->toArray();
    //             $all_offered[$key] = !empty($offered) ? $offered : [];

    //             $joined = Pipeline::select('created_by', \DB::raw('sum(offerd_ctc) as total_joined'))->whereMonth('joining_date', $key)->whereYear('joining_date', $request->year)->where('stage', '=', 'joined')->where('join_quarter', $request->quarter)->where('join_quarter_year', $request->year)->whereIn('created_by', $user_ids)->groupBy('created_by')->pluck('total_joined', 'created_by')->toArray();
    //             $all_joined[$key] = !empty($joined) ? $joined : [];
    //         } elseif (in_array(Auth::user()->software_category, OFFROLE_CATEGORY())) {
    //             $offered = Pipeline::select('created_by', \DB::raw('count(id) as total_offered'))->whereMonth('created_at', $key)->whereYear('created_at', $request->year)->whereIn('created_by', $user_ids)->groupBy('created_by')->pluck('total_offered', 'created_by')->toArray();
    //             $all_offered[$key] = !empty($offered) ? $offered : [];

    //             $joined = Pipeline::select('created_by', \DB::raw('count(id) as total_joined'))->whereMonth('joining_date', $key)->whereYear('joining_date', $request->year)->where('stage', '=', 'joined')->where('join_quarter', $request->quarter)->where('join_quarter_year', $request->year)->whereIn('created_by', $user_ids)->groupBy('created_by')->pluck('total_joined', 'created_by')->toArray();
    //             $all_joined[$key] = !empty($joined) ? $joined : [];
    //         }
    //     }

    //     if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {
    //         $spillover = Pipeline::select('created_by', \DB::raw('sum(offerd_ctc) as total_joined'))->where('stage', '=', 'joined')->where('cre_quarter', $spillover_quarter)->where('cre_quarter_year', $spillover_quarter_year)->where('join_quarter', $request->quarter)->where('join_quarter_year', $request->year)->whereIn('created_by', $user_ids)->groupBy('created_by')->pluck('total_joined', 'created_by')->toArray();
    //     } elseif (in_array(Auth::user()->software_category, OFFROLE_CATEGORY())) {
    //         $spillover = Pipeline::select('created_by', \DB::raw('count(id) as total_joined'))->where('stage', '=', 'joined')->where('cre_quarter', $spillover_quarter)->where('cre_quarter_year', $spillover_quarter_year)->where('join_quarter', $request->quarter)->where('join_quarter_year', $request->year)->whereIn('created_by', $user_ids)->groupBy('created_by')->pluck('total_joined', 'created_by')->toArray();
    //     }

    //     return view('reports.quarter_wise_report_data', compact('months', 'all_target', 'all_offered', 'all_joined', 'users', 'grand_total_offered', 'grand_total_joined', 'grand_total_remaining', 'spillover'));
    // }

    public function quarter_wise_report_data(Request $request)
    {
        // -----------------------------
        // 1️⃣ BASIC VALIDATION
        // -----------------------------
        $request->validate([
            'parent' => 'required',
            'quarter' => 'required|in:1,2,3,4',
            'year' => 'required|integer',
        ]);

        // -----------------------------
        // 2️⃣ USER IDS
        // -----------------------------
        if (empty($request->team)) {
            $parent = User::findOrFail($request->parent);
            $user_ids = $parent->descendantIds();
            array_unshift($user_ids, $request->parent);
        } else {
            $user_ids = [(int) $request->team];
        }

        // -----------------------------
        // 3️⃣ MONTHS & DATE RANGE
        // -----------------------------
        $months = getQuarterMonths($request->quarter);
        [$fromDate, $toDate] = getQuarterDateRange($request->quarter, $request->year);

        // -----------------------------
        // 4️⃣ USERS
        // -----------------------------
        $roles = allRoles();
        $users = User::whereIn('id', $user_ids)
            ->select('id', 'name', 'role')
            ->orderByRaw("FIELD(role, '" . implode("','", array_flip($roles)) . "')")
            ->get();

        // -----------------------------
        // 5️⃣ TARGETS (ONE QUERY)
        // -----------------------------
        $targets = Target::whereIn('user_id', $user_ids)
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->get()
            ->groupBy(fn($t) => (int) $t->created_at->format('m'))
            ->map(fn($rows) => $rows->pluck('month_target', 'user_id'))
            ->toArray();

        // -----------------------------
        // 6️⃣ PIPELINE DATA (ONE QUERY)
        // -----------------------------
        $pipelineRows = Pipeline::select(
            'created_by',
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(id) as offered_count'),
            DB::raw("SUM(CASE WHEN stage = 'joined' THEN 1 ELSE 0 END) as joined_count"),
            DB::raw('SUM(offerd_ctc) as offered_ctc'),
            DB::raw("SUM(CASE WHEN stage = 'joined' THEN offerd_ctc ELSE 0 END) as joined_ctc")
        )
            ->whereBetween('created_at', [$fromDate, $toDate])
            ->whereIn('created_by', $user_ids)
            ->groupBy('created_by', DB::raw('MONTH(created_at)'))
            ->get();

        $all_offered = [];
        $all_joined = [];

        foreach ($pipelineRows as $row) {
            if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {
                $all_offered[$row->month][$row->created_by] = $row->offered_ctc;
                $all_joined[$row->month][$row->created_by] = $row->joined_ctc;
            } else {
                $all_offered[$row->month][$row->created_by] = $row->offered_count;
                $all_joined[$row->month][$row->created_by] = $row->joined_count;
            }
        }

        // -----------------------------
        // 7️⃣ SPILLOVER (ONE QUERY)
        // -----------------------------
        $spilloverQuarter = ($request->quarter == 1) ? 4 : ($request->quarter - 1);
        $spilloverYear = ($request->quarter == 1) ? ($request->year - 1) : $request->year;

        $spillover = Pipeline::select(
            'created_by',
            in_array(Auth::user()->software_category, ONROLE_CATEGORY())
                ? DB::raw('SUM(offerd_ctc) as total')
                : DB::raw('COUNT(id) as total')
        )
            ->where('stage', 'joined')
            ->where('cre_quarter', $spilloverQuarter)
            ->where('cre_quarter_year', $spilloverYear)
            ->where('join_quarter', $request->quarter)
            ->where('join_quarter_year', $request->year)
            ->whereIn('created_by', $user_ids)
            ->groupBy('created_by')
            ->pluck('total', 'created_by')
            ->toArray();

        // -----------------------------
        // 8️⃣ FINAL REPORT PRE-CALCULATION
        // -----------------------------
        $report = [];
        $grand_total_offered = 0;
        $grand_total_joined = 0;
        $grand_total_remaining = 0;

        foreach ($users as $user) {

            $row = [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'spillover' => $spillover[$user->id] ?? 0,
                'months' => [],
                'total_offered' => 0,
                'total_joined' => 0,
                'total_remaining' => 0,
            ];

            foreach ($months as $monthKey => $monthName) {

                $target = $targets[$monthKey][$user->id] ?? 0;
                $offered = $all_offered[$monthKey][$user->id] ?? 0;
                $joined = $all_joined[$monthKey][$user->id] ?? 0;
                $remaining = max($target - $joined, 0);

                $row['months'][$monthKey] = [
                    'target' => $target,
                    'offered' => $offered,
                    'joined' => $joined,
                    'remaining' => $remaining,
                ];

                $row['total_offered'] += $offered;
                $row['total_joined'] += $joined;
                $row['total_remaining'] += $remaining;
            }

            $grand_total_offered += $row['total_offered'];
            $grand_total_joined += $row['total_joined'];
            $grand_total_remaining += $row['total_remaining'];

            $report[] = $row;
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.quarter_wise_report_data', compact(
                'months',
                'report',
                'grand_total_offered',
                'grand_total_joined',
                'grand_total_remaining'
            ));
        }

        // -----------------------------
        // 9️⃣ RETURN VIEW
        // -----------------------------
        return view('reports.quarter_wise_report_data', compact(
            'months',
            'report',
            'grand_total_offered',
            'grand_total_joined',
            'grand_total_remaining'
        ));
    }

    public function company_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();

        $allParents = getAllParentRollWise();

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.company_report', compact('allParents', 'currentDate', 'pastDate'));
        }

        return view('reports.company_report', compact('allParents', 'currentDate', 'pastDate'));
    }

    public function company_report_data(Request $request)
    {
        $parent = User::find($request->parent_id);
        if (!$parent) {
            return view('reports.company_report_data', ['companies' => collect([]), 'status' => $request->status]);
        }
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) $request->parent_id);
        if ($request->child_id == 0) {
            $users = $allChilds;
        } else {
            $users = [$request->child_id];
        }

        $allotted_clients = ClientAllotment::whereIn('alloted_to', $users)->pluck('client_id')->toArray();
        $clientId = Client::where('is_active', 1)->where(function ($query) use ($users, $allotted_clients) {
            $query->whereIn('created_by', $users)
                ->orWhereIn('id', $allotted_clients);
        })->pluck('id')->toArray();

        $userCategory = Auth::user()->software_category;
        $latestPositions = [];
        if (!empty($clientId)) {
            $latestPositions = \Illuminate\Support\Facades\DB::table('positions')
                ->where('software_category', $userCategory)
                ->whereIn('client_id', $clientId)
                ->groupBy('client_id')
                ->select('client_id', \Illuminate\Support\Facades\DB::raw('MAX(created_at) as last_created_at'))
                ->pluck('last_created_at', 'client_id')
                ->toArray();
        }

        $date = Carbon::now();
        $hotCompany = [];
        $coldCompany = [];
        $deadCompany = [];

        foreach ($clientId as $id) {
            if (isset($latestPositions[$id])) {
                $lastDate = substr($latestPositions[$id], 0, 10);
                $difference = $date->diffInDays(Carbon::parse($lastDate));
                if ($difference >= 0 && $difference <= 90) {
                    $hotCompany[] = $id;
                } elseif ($difference > 90 && $difference <= 180) {
                    $coldCompany[] = $id;
                } else {
                    $deadCompany[] = $id;
                }
            } else {
                $deadCompany[] = $id;
            }
        }

        if ($request->status == 'hot') {
            $clients = $hotCompany;
        } elseif ($request->status == 'cold') {
            $clients = $coldCompany;
        } elseif ($request->status == 'dead') {
            $clients = $deadCompany;
        } else {
            $clients = array_merge($hotCompany, $coldCompany, $deadCompany);
        }
        $status = $request->status;

        $companies = collect([]);
        if (!empty($clients)) {
            $companies = Client::with([
                'owner',
                'positions' => function ($q) {
                    $q->select('id', 'client_id', 'states');
                },
            ])->whereIn('id', $clients)->orderBy('id', 'DESC')->get();

            foreach ($companies as $company) {
                if (in_array($company->id, $hotCompany)) {
                    $company->setAttribute('status', 'hot');
                } elseif (in_array($company->id, $coldCompany)) {
                    $company->setAttribute('status', 'cold');
                } else {
                    $company->setAttribute('status', 'dead');
                }
                $lastDate = $latestPositions[$company->id] ?? null;
                $company->last_position_formatted = $lastDate ? Carbon::parse($lastDate)->format('F d, Y') : '-';
            }
        }

        return view('reports.company_report_data', compact('companies', 'status'));
    }

    public function company_report_export(Request $request)
    {
        return Excel::download(new CompanyReportExport($request), 'company_report.xlsx');
    }

    public function getChildrenRollWiseWithParent($id)
    {
        $allChilds = getAllChildrenRollWise($id);
        $parent = User::find($id);
        $html = '<option value="">All</option>';
        $html .= '<option value="' . $parent->id . '">' . $parent->name . '</option>';
        foreach ($allChilds as $role => $users) {
            $html .= '<optgroup label="' . $role . '">';
            foreach ($users as $id => $user) {
                $html .= '<option value="' . $id . '">' . $user . '</option>';
            }
            $html .= '</optgroup>';
        }

        return $html;
    }

    public function hr_birthdays(Request $request)
    {
        // Initialize variables
        $manager = $request->manager;
        $status = $request->status ?? 'after';
        $days = $request->days ?? 0;
        $cur_date = Carbon::now();
        $endDate = $cur_date->copy()->addDays($days);

        // Adjust endDate based on status
        if ($status == 'before') {
            $endDate = $cur_date->copy()->subDays($days);
        }
        // Get the parent and all descendant users
        $parent = User::find(Auth::user()->id);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) Auth::user()->id);

        // If a manager is specified, adjust the list of users
        if (isset($manager) && $manager != 1) {
            $manager_id = User::find($manager);
            $allChilds = $manager_id->descendantIds();
            array_unshift($allChilds, (int) $manager_id->id);
        }

        // Fetch the client IDs
        $client_id = Client::whereIn('created_by', $allChilds)->pluck('id')->toArray();
        $alloted_client = ClientAllotment::whereIn('alloted_to', $allChilds)->pluck('client_id')->toArray();
        $client_id = [...$client_id, ...$alloted_client];
        //  return $client_id;

        // Fetch HR data
        $hrdata = $this->getHrData($client_id, $cur_date, $endDate, $status, $days);
        // return $hrdata;
        // Fetch users
        $users = getAllParentRollWise();
        // return $users;

        // Return the view
        return view('reports.hr_birthday_report', compact('hrdata', 'users', 'manager', 'days', 'status'));
    }

    private function getHrData($client_id, $cur_date, $endDate, $status, $days)
    {

        if ($cur_date > $endDate) {
            [$cur_date, $endDate] = [$endDate, $cur_date]; // Swap dates
        }
        $data = Hr::with('hr_master')
            ->whereIn('client_id', $client_id)
            ->where('software_category', Auth::user()->software_category);
        if (empty($days)) {
            $data = $data;
        } else {
            $data = $data->whereBetween(
                \DB::raw('DATE_FORMAT(dob, "%m-%d")'),
                [$cur_date->format('m-d'), $endDate->format('m-d')]
            );
        }

        return $data->get();
    }

    public function calling_sheet_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $date = $date->subDays(1);
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();
        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('d-M');
            $start->addDay(); // Increment the date by one day
        }
        $allParents = getAllParentRollWise();

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.calling_sheet_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
        }

        return view('reports.calling_sheet_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
    }

    public function calling_sheet_report_data(Request $request)
    {

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $manager_id = $request->parent_id;
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay(); // Increment the date by one day
        }
        $parent = User::find($manager_id);
        $user_ids = $parent->descendantIds();
        array_unshift($user_ids, (int) $manager_id);
        $counts = [];
        // foreach ($user_ids as $id) {
        //     $countsRow = [];
        //     for ($i = 0; $i < count($dates); $i++) {
        //         $countsRow[$i] = Sheet::where('created_by', $id)->whereDate('created_at', Carbon::parse($dates[$i]))->where('software_category', Auth::user()->software_category)->orderBy('id', 'DESC')->count();
        //     }
        //     $counts[$id] = $countsRow;
        // }
        // foreach ($user_ids as $id) {
        //     $countsRow = [];
        //     for ($i = 0; $i < count($dates); $i++) {
        //         $d = $dates[$i];
        //         $startOfDay = $d . ' 00:00:00';
        //         $endOfDay = $d . ' 23:59:59';
        //         $countsRow[$i] = Sheet::where('created_by', $id)->whereBetween('created_at', [$startOfDay, $endOfDay])->where('software_category', Auth::user()->software_category)->count();
        //     }
        //     $user = User::where('id',$id)->first();
        //     $countsRow["user"] = $user->name;
        //     $counts[] = $countsRow;
        // }
        // $counts = [];
        // Prepare a query to fetch the sheets data
        $sheetsQuery = Sheet::whereIn('created_by', $user_ids)
            ->whereBetween('created_at', [
                $dates[0] . ' 00:00:00',
                end($dates) . ' 23:59:59',
            ])
            ->where('software_category', Auth::user()->software_category)
            ->select('created_by', 'created_at');

        // Execute the query and fetch all results at once
        $sheetsData = $sheetsQuery->get();
        // Group the sheets data by user ID
        $sheetsByUser = $sheetsData->groupBy('created_by');
        // Iterate through each user
        foreach ($user_ids as $id) {
            $countsRow = [];

            // Get the user name
            $user = User::find($id);
            $userName = $user ? $user->name : 'Unknown User';
            $countsRow['user'] = $userName;

            // Check if sheets data exists for the current user ID
            if (isset($sheetsByUser[$id])) {
                // Iterate through each date
                foreach ($dates as $date) {
                    // Count the number of sheets for the current user and date
                    $count = $sheetsByUser[$id]->where('created_at', '>=', $date . ' 00:00:00')
                        ->where('created_at', '<=', $date . ' 23:59:59')
                        ->count();
                    $countsRow[] = $count;
                }
            } else {
                // If sheets data doesn't exist for the current user ID, fill countsRow with zeros for all dates
                foreach ($dates as $date) {
                    $countsRow[] = 0;
                }
            }
            // Store the counts row for the current user
            $counts[] = $countsRow;
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.calling_sheet_report_data', compact('dates', 'counts'));
        }

        // return $counts;
        return view('reports.calling_sheet_report_data', compact('dates', 'counts'));
    }

    public function resume_matching_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $date = $date->subDays(1);
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();
        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('d-M');
            $start->addDay(); // Increment the date by one day
        }
        $allParents = getAllParentRollWise();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.resume_matching_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
        }
        return view('reports.resume_matching_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
    }

    public function resume_matching_report_data(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $manager_id = $request->parent_id;
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay(); // Increment the date by one day
        }
        $parent = User::find($manager_id);
        if (! $parent) {
            return '<div class="alert alert-danger text-center">Manager not found.</div>';
        }
        $user_ids = $parent->descendantIds();
        array_unshift($user_ids, (int) $manager_id);

        $counts = [];

        // Prepare a query to fetch the resume matching requests data
        $requestsQuery = ResumeMatchingRequest::whereIn('user_id', $user_ids)
            ->whereBetween('created_at', [
                $dates[0] . ' 00:00:00',
                end($dates) . ' 23:59:59',
            ])
            ->where('software_category', Auth::user()->software_category)
            ->select('user_id', 'requested_resume_count', 'created_at');

        // Execute query
        $requestsData = $requestsQuery->get();
        // Group the data by user_id
        $requestsByUser = $requestsData->groupBy('user_id');

        // Iterate through each user
        foreach ($user_ids as $id) {
            $countsRow = [];

            // Get the user name
            $user = User::find($id);
            $userName = $user ? $user->name : 'Unknown User';
            $countsRow['user'] = $userName;
            $countsRow['user_id'] = $id;

            // Check if data exists for the current user ID
            if (isset($requestsByUser[$id])) {
                // Iterate through each date
                foreach ($dates as $date) {
                    $dayData = $requestsByUser[$id]->where('created_at', '>=', $date . ' 00:00:00')
                        ->where('created_at', '<=', $date . ' 23:59:59');
                    $count = $dayData->count();
                    $resumes = $dayData->sum('requested_resume_count');
                    $countsRow[] = [
                        'requests' => $count,
                        'resumes' => $resumes,
                    ];
                }
            } else {
                // Fill with zeros for all dates
                foreach ($dates as $date) {
                    $countsRow[] = [
                        'requests' => 0,
                        'resumes' => 0,
                    ];
                }
            }
            // Store the counts row for the current user
            $counts[] = $countsRow;
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.resume_matching_report_data', compact('dates', 'counts'));
        }

        return view('reports.resume_matching_report_data', compact('dates', 'counts'));
    }

    public function export_calling_sheet(Request $request)
    {
        // return $request->all();

        return Excel::download(new CallingSheetExport($request), 'calling_sheet_report.xlsx');
    }

    public function get_calling_detail(Request $request)
    {
        return $request;
    }

    public function daily_lineup_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();
        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('d M');
            $start->addDay(); // Increment the date by one day
        }
        $allParents = getAllParentRollWise();

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.daily_lineup_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
        }

        return view('reports.daily_lineup_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
    }

    public function daily_lineup_report_data(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $manager_id = $request->parent_id;

        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay();
        }

        $allChilds = User::where('parent_id', $manager_id)
            ->where('software_category', Auth::user()->software_category)
            ->pluck('id')
            ->toArray();

        array_unshift($allChilds, (int) $manager_id);
        $allChilds = array_values(array_unique(array_filter($allChilds)));

        $team = User::whereIn('id', $allChilds)
            ->orderByRaw("FIELD(id, '" . implode("','", $allChilds) . "')")
            ->pluck('name')
            ->toArray();

        // FULLY OPTIMIZED: Run ONE single aggregated query instead of thousands in nested loops
        $rawCounts = Pipeline::select(
            'created_by',
            DB::raw('DATE(created_at) as date_key'),
            DB::raw('COUNT(id) as total_count'),
            DB::raw("SUM(CASE WHEN sent_to_hr IS NOT NULL AND sent_to_hr != '0000-00-00 00:00:00' AND sent_to_hr != '' THEN 1 ELSE 0 END) as sent_count"),
            // DB::raw("SUM(CASE WHEN sent_to_hr IS NULL OR sent_to_hr = '0000-00-00 00:00:00' OR sent_to_hr = '' THEN 1 ELSE 0 END) as not_sent_count"),
            DB::raw("SUM(CASE WHEN (sent_to_hr IS NULL OR sent_to_hr = '0000-00-00 00:00:00' OR sent_to_hr = '') AND (rejected_by_manager IS NULL OR rejected_by_manager = 0 OR rejected_by_manager = '') THEN 1 ELSE 0 END) as not_sent_count"),
            DB::raw("SUM(CASE WHEN rejected_by_manager = 1 THEN 1 ELSE 0 END) as rejected_count")
        )
            ->whereIn('created_by', $allChilds)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('software_category', Auth::user()->software_category)
            ->groupBy('created_by', DB::raw('DATE(created_at)'))
            ->get();

        // Build 0-ms in-memory lookup table
        $lookupTable = [];
        foreach ($rawCounts as $row) {
            $lookupTable[$row->created_by][$row->date_key] = [
                'total' => (int) $row->total_count,
                'sent' => (int) $row->sent_count,
                'not_sent' => (int) $row->not_sent_count,
                'rejected' => (int) $row->rejected_count,
            ];
        }

        $combine = [];
        foreach ($allChilds as $key => $id) {
            $countsRow = [];
            $sentToHrCountsRow = [];
            $notSentToHrCountsRow = [];
            $rejectedCountsRow = [];

            foreach ($dates as $i => $dateKey) {
                $item = $lookupTable[$id][$dateKey] ?? ['total' => 0, 'sent' => 0, 'not_sent' => 0, 'rejected' => 0];
                $countsRow[$i] = $item['total'];
                $sentToHrCountsRow[$i] = $item['sent'];
                $notSentToHrCountsRow[$i] = $item['not_sent'];
                $rejectedCountsRow[$i] = $item['rejected'];
            }

            $combine[] = [
                'id' => $id,
                'name' => $team[$key] ?? 'Unknown',
                'counts' => $countsRow,
                'countsSent' => $sentToHrCountsRow,
                'countsNotSent' => $notSentToHrCountsRow,
                'countsR' => $rejectedCountsRow,
                'total' => array_sum($countsRow),
                'totalSent' => array_sum($sentToHrCountsRow),
                'totalNotSent' => array_sum($notSentToHrCountsRow),
                'totalR' => array_sum($rejectedCountsRow),
            ];
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.daily_lineup_report_data', compact('dates', 'combine'));
        }

        return view('reports.daily_lineup_report_data', compact('dates', 'combine'));
    }

    public function get_lineup_report_data(Request $request)
    {
        $query = Pipeline::with(['candidate', 'position', 'pco', 'pipelineRemarks'])
            ->where('created_by', $request->user_id)
            ->where('software_category', Auth::user()->software_category);

        if (!empty($request->start_date) && !empty($request->end_date)) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        } elseif (!empty($request->date) && $request->date !== 'all') {
            $query->whereDate('created_at', Carbon::parse($request->date));
        }

        if ($request->has('hr_status') && !empty($request->hr_status)) {
            if ($request->hr_status === 'sent') {
                $query->whereNotNull('sent_to_hr')
                    ->where('sent_to_hr', '!=', '0000-00-00 00:00:00')
                    ->where('sent_to_hr', '!=', '');
            } elseif ($request->hr_status === 'not_sent') {
                $query->where(function ($q) {
                    $q->whereNull('sent_to_hr')
                        ->orWhere('sent_to_hr', '0000-00-00 00:00:00')
                        ->orWhere('sent_to_hr', '');
                })->where(function ($q) {
                    $q->whereNull('rejected_by_manager')
                        ->orWhere('rejected_by_manager', 0)
                        ->orWhere('rejected_by_manager', '');
                });
            } elseif ($request->hr_status === 'rejected') {
                $query->where('rejected_by_manager', 1);
            }
        }

        $candidates = $query->orderBy('id', 'DESC')->get();

        foreach ($candidates as $key => $candidate) {
            $pipelineIds = Pipeline::where('candidate_id', $candidate->candidate_id)->pluck('position_id')->toArray();
            $position = Position::whereIn('id', $pipelineIds)->get();
            $candidate->pipelineInfo = $position;
        }

        $hrFilterStatus = $request->hr_status ?? 'all';

        return view('reports.lineup_candidate', compact('candidates', 'hrFilterStatus'));
    }

    public function export_lineup_report(Request $request)
    {
        return Excel::download(new LineupReportExport($request), 'candidate_lineup_report.xlsx');
    }

    public function exportLineupCount(Request $request)
    {
        return Excel::download(
            new LineupCountExport($request),
            'lineup_count_report.xlsx'
        );
    }

    public function pipeline_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();
        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('d M');
            $start->addDay(); // Increment the date by one day
        }
        $allParents = getAllParentRollWise();

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.pipeline_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
        }

        return view('reports.pipeline_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
    }

    public function get_user_child(Request $request)
    {
        $allChilds = User::where('parent_id', $request->parent_id)->where('software_category', Auth::user()->software_category)->pluck('id')->toArray();

        array_unshift($allChilds, (int) $request->parent_id);

        $childs = User::whereIn('id', $allChilds)->where('software_category', Auth::user()->software_category)->get();
        echo '<option value="0">All</option>';
        foreach ($childs as $child) {
            echo '<option value="' . $child->id . '">' . $child->name . '</option>';
        }
    }

    public function pipeline_report_data(Request $request)
    {
        $parent = User::find($request->parent_id);
        $allChilds = $parent ? $parent->descendantIds() : [];
        if ($request->parent_id) {
            array_unshift($allChilds, (int) $request->parent_id);
        }

        $query = Pipeline::with(['candidate', 'position', 'pco'])
            ->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
            ->where('software_category', Auth::user()->software_category)
            ->orderBy('id', 'DESC');

        if (!empty($allChilds) && $request->child_id == 0) {
            $query->whereIn('created_by', $allChilds);
        } elseif ($request->child_id != 0) {
            $query->where('created_by', $request->child_id);
        }

        // Apply Stage Filter if selected, otherwise fetch all stages
        $stageFilter = $request->stage ?? 'all';
        if (!empty($stageFilter) && $stageFilter !== 'all') {
            $query->where('stage', $stageFilter);
        }

        $candidates = $query->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.pipeline_report_data', compact('candidates'));
        }
        return view('reports.pipeline_report_data', compact('candidates'));
    }

    public function joining_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();

        $allParents = getAllParentRollWise();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.joining_report', compact('allParents', 'currentDate', 'pastDate'));
        }
        return view('reports.joining_report', compact('allParents', 'currentDate', 'pastDate'));
    }

    public function joining_report_data(Request $request)
    {
        $parent = User::find($request->parent_id);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) $request->parent_id);

        if ($request->status == 0) {
            $status = ['joined', 'backout', 'offered'];
        } else {
            $status = [$request->status];
        }

        if ($request->child_id == 0) {
            $candidates = Pipeline::with(['candidate', 'position', 'pco'])
                ->whereIn('created_by', $allChilds)
                ->whereNotNull('offerd_ctc')
                ->whereBetween('joining_date', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
                ->whereIn('stage', $status)
                ->orderBy('id', 'DESC')
                ->where('software_category', Auth::user()->software_category)
                ->get();
        } else {
            $candidates = Pipeline::with(['candidate', 'position', 'pco'])
                ->where('created_by', $request->child_id)
                ->whereNotNull('offerd_ctc')
                ->whereBetween('joining_date', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
                ->whereIn('stage', $status)
                ->orderBy('id', 'DESC')
                ->where('software_category', Auth::user()->software_category)
                ->get();
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('reports.joining_report_data', compact('candidates'));
        }

        return view('reports.joining_report_data', compact('candidates'));
    }

    public function chrome_extension_report()
    {
        $allParents = getAllParentRollWise();
        $sources = Source::where('extension_created', 1)->get();

        return view('reports.chrome_extension_report', compact('allParents', 'sources'));
    }

    public function chrome_extension_report_data(Request $request)
    {
        $sources = Source::where('extension_created', 1)->get();
        $roles = allRoles();

        if (empty($request->team)) {
            $parent = User::find($request->parent);
            $user_ids = $parent->descendantIds();
            array_unshift($user_ids, $request->parent);
        } else {
            $user_ids = [$request->team];
        }
        $users = User::whereIn('id', $user_ids)->select('id', 'name', 'role')->orderByRaw("FIELD(role, '" . implode("','", array_flip($roles)) . "')")->get();
        $source_wise_candidate = [];
        $all_candidates = Candidate::select('id', 'added_from', 'source', 'created_by', 'created_at', 'software_category')->where('added_from', 'extension')->where('software_category', Auth::user()->software_category);
        if (! empty($request->from_date) && ! empty($request->to_date)) {
            $all_candidates = $all_candidates->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
        }
        $all_candidates = collect($all_candidates->get());
        foreach ($users as $user) {
            $candidatesCountBySource = $all_candidates->where('created_by', $user->id)->groupBy('source')
                ->map(function ($groupedCandidates) {
                    return $groupedCandidates->count();
                });
            if ($candidatesCountBySource->isNotEmpty()) {
                $source_wise_candidate[$user->id] = $candidatesCountBySource;
            }
        }
        $all_total = 0;
        $all_src_totals = [];

        return view('reports.chrome_extension_report_data', compact('sources', 'users', 'source_wise_candidate', 'all_total'));
    }

    public function consolidate_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();

        $allParents = getAllParentRollWise();

        return view('reports.consolidate_report', compact('allParents', 'currentDate', 'pastDate'));
    }

    public function consolidate_report_data(Request $request)
    {

        // try {
        $parent = User::find($request->parent_id);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) $request->parent_id);
        $details = [];
        if ($request->child_id == 0) {
            foreach ($allChilds as $key => $id) {
                $detailsRow['user'] = User::find($id);
                $detailsRow['parent'] = User::find($id)->parent;
                $detailsRow['sheet'] = Sheet::where('created_by', $id)
                    ->whereBetween('created_at', [$request->end_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
                    ->where('software_category', Auth::user()->software_category)
                    ->orderBy('id', 'DESC')->count();

                $detailsRow['pipeline'] = Pipeline::where('created_by', $id)
                    ->whereBetween('created_at', [$request->end_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
                    ->where('software_category', Auth::user()->software_category)
                    ->orderBy('id', 'DESC')->count();

                $detailsRow['interview'] = Pipeline::where('created_by', $id)
                    ->where('interview_date', $request->end_date)
                    ->where('software_category', Auth::user()->software_category)
                    ->orderBy('id', 'DESC')->count();

                $detailsRow['joining'] = Pipeline::where('created_by', $id)
                    ->where('joining_date', $request->end_date)
                    ->where('software_category', Auth::user()->software_category)
                    ->orderBy('id', 'DESC')->count();

                $detailsRow['joining_ctc'] = Pipeline::where('created_by', $id)
                    ->where('joining_date', $request->end_date)
                    ->where('software_category', Auth::user()->software_category)
                    ->orderBy('id', 'DESC')->sum('offerd_ctc');

                $details[$key] = $detailsRow;
            }
            // return $details;
        } else {
            $id = $request->child_id;

            $detailsRow['user'] = User::find($id);
            $detailsRow['parent'] = User::find($id)->parent;
            $detailsRow['sheet'] = Sheet::where('created_by', $id)
                ->whereBetween('created_at', [$request->end_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
                ->where('software_category', Auth::user()->software_category)
                ->orderBy('id', 'DESC')->count();

            $detailsRow['pipeline'] = Pipeline::where('created_by', $id)
                ->whereBetween('created_at', [$request->end_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
                ->where('software_category', Auth::user()->software_category)
                ->orderBy('id', 'DESC')->count();

            $detailsRow['interview'] = Pipeline::where('created_by', $id)
                ->where('interview_date', $request->end_date)
                ->where('software_category', Auth::user()->software_category)
                ->orderBy('id', 'DESC')->count();

            $detailsRow['joining'] = Pipeline::where('created_by', $id)
                ->where('joining_date', $request->end_date)
                ->where('software_category', Auth::user()->software_category)
                ->orderBy('id', 'DESC')->count();

            $detailsRow['joining_ctc'] = Pipeline::where('created_by', $id)
                ->where('joining_date', $request->end_date)
                ->where('software_category', Auth::user()->software_category)
                ->orderBy('id', 'DESC')->sum('offerd_ctc');

            $details[0] = $detailsRow;
            // return $details;
        }

        return view('reports.consolidate_report_data', compact('details'));
        // $view = view('reports.consolidate_report_data', compact('details'))->render();
        // return response()->json(['status' => 200, 'response' => $details]);
        // } catch (\Exception $e) {
        //     return response()->json(['status' => 500]);
        // }
    }

    public function requirement_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();

        $allParents = getAllParentRollWise();


        if (Auth::user()->software_category == "partner" || Auth::user()->software_category == "franchise-onrole") {
            return view('partner.reports.requirement_report', compact('allParents', 'currentDate', 'pastDate'));
        }


        return view('reports.requirement_report', compact('allParents', 'currentDate', 'pastDate'));
    }

    public function requirement_report_data(Request $request)
    {

        $parent = User::find($request->parent_id);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) $request->parent_id);
        $details = [];
        if ($request->child_id == 0) {
            $users = $allChilds;
        } else {
            $users = [$request->child_id];
        }
        $positions = Position::whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59'])->whereIn('created_by', $users)->where('is_active', 1)->get();
        $totalCv = $positions->sum('PipelineCount');
        $totalOpenings = $positions->sum('openings');
        $actualOpenings = PositionRequirementController::actualOpenings($positions); // ACTUAL-REQ
        $reqStats = PositionRequirementController::reportStats($positions); // ACTUAL-REQ

        if (Auth::user()->software_category == "partner" || Auth::user()->software_category == "franchise-onrole") {
            return view('partner.reports.requirement_report_data', compact('positions', 'totalCv', 'totalOpenings', 'actualOpenings', 'reqStats'));
        }

        return view('reports.requirement_report_data', compact('positions', 'totalCv', 'totalOpenings', 'actualOpenings', 'reqStats'));
    }

    //     public function get_extension_data(Request $request){
    //         $source = $request->source;
    //         $candidates = Candidate::where('added_from','extension')->where('source',$request->source)->where('created_by',$request->user_id)->where('software_category',Auth::user()->software_category);
    //         if (!empty($request->from_date) && !empty($request->to_date)) {
    //             $candidates = $candidates->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
    //         }
    //         $candidates = $candidates->get();
    //         $total_count = count($candidates);
    //         return view('reports.extension_candidate_data',compact('candidates','source','total_count'));

    //    }

    public function month_joining_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        // $currentDate = $date->format('Y-m-d');
        // $pastDate = $date->subDays(6);
        // $start = $pastDate;
        // $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();
        $allParents = getAllParentRollWise();
        $month = date('m');

        return view('reports.month_joining_report', compact('allParents', 'month'));
    }

    public function month_joining_report_data(Request $request)
    {
        $parent = User::find($request->parent_id);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) $request->parent_id);

        if ($request->child_id == 0) {
            $candidates = Pipeline::with(['candidate', 'position', 'pco'])
                ->whereIn('created_by', $allChilds)
                ->whereNotNull('offerd_ctc')
                ->whereMonth('joining_date', '=', (int) $request->month)
                ->whereYear('joining_date', '=', Carbon::now()->year)
                ->where('stage', 'joined')
                ->orderBy('id', 'DESC')
                ->where('software_category', Auth::user()->software_category)
                ->get();
        } else {
            $candidates = Pipeline::with(['candidate', 'position', 'pco'])
                ->where('created_by', $request->child_id)
                ->whereNotNull('offerd_ctc')
                ->whereMonth('joining_date', '=', (int) $request->month)
                ->whereYear('joining_date', '=', Carbon::now()->year)
                ->where('stage', 'joined')
                ->orderBy('id', 'DESC')
                ->where('software_category', Auth::user()->software_category)
                ->get();
        }

        return view('reports.month_joining_report_data', compact('candidates'));
    }

    public function client_portal_jobs()
    {

        $portals = ThirdPartyJobs::select('publisher')->distinct()->pluck('publisher')->toArray();
        $totalJobs = ThirdPartyJobs::count();
        $jobCount = [];
        foreach ($portals as $key => $portal) {
            $jobCount[$portal] = ThirdPartyJobs::where('publisher', $portal)->count();
        }

        return view('reports.client_portal_job_report', compact('jobCount', 'totalJobs'));
    }

    public function applied_candidate_report()
    {
        $allParents = getAllParentRollWise();
        $source = CandidateResponse::select('publish_to')
            ->whereNotNull('publish_to')
            ->where('publish_to', '!=', '')
            ->distinct()
            ->pluck('publish_to')
            ->toArray();

        return view('reports.applied_candidate_report', compact('source', 'allParents'));
    }

    public function applied_candidate_report_data(Request $request)
    {
        $user = Auth::user();

        if (! empty($request->team)) {
            $userIds = [(int) $request->team];
        } elseif (! empty($request->parent)) {
            $parentUser = User::find($request->parent);
            if ($parentUser) {
                $userIds = $parentUser->descendantIds();
                array_unshift($userIds, $parentUser->id);
            } else {
                $userIds = [(int) $request->parent];
            }
        } else {
            if ($user->role == 'admin') {
                $userIds = null;
            } else {
                $userIds = $user->descendantIds();
                array_unshift($userIds, $user->id);
            }
        }

        $query = CandidateResponse::query();

        if ($request->source && $request->source !== 'all') {
            $query->where('publish_to', $request->source);
        }

        if ($request->fromdate && $request->todate) {
            $query->whereBetween('created_at', [$request->fromdate . ' 00:00:00', $request->todate . ' 23:59:59']);
        }

        if ($userIds !== null) {
            $query->whereHas('positionDetails', function ($q) use ($userIds) {
                $q->whereIn('created_by', $userIds);
            });
        }

        $total = (clone $query)->count();
        $candidates = $query->with(['candidate.createdBy', 'positionDetails'])->paginate(20);

        return view('reports.applied_candidate_report_data', compact('candidates', 'total'));
    }

    public function verify_by_manager(Request $request)
    {
        $verify = Pipeline::find($request->pipeline_id);
        $verify->is_varified = 1;
        $verify->save();

        return ['success' => 'approved'];
    }

    public function client_allotment_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        // $currentDate = $date->format('Y-m-d');
        // $pastDate = $date->subDays(6);
        // $start = $pastDate;
        // $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();
        $allParents = getAllParentRollWise();
        $month = date('m');

        return view('reports.client_allotment_report', compact('allParents', 'month'));
    }

    // public function client_allotment_report_data(Request $request){
    //     $parent = $request->parent_id;
    //     $child = $request->child_id;
    //     $month = $request->month;
    //     $year = $request->year;
    //     $parent = User::find($request->parent_id);
    //     $allChilds = $parent->descendantIds();
    //     array_unshift($allChilds, (int)$request->parent_id);

    //     $alloted_client = ClientAllotment::with('clientName','allotedTo');
    //     if($child !=0){
    //         $alloted_client = $alloted_client->where('alloted_to',$child)->whereYear('created_at', $year)
    //         ->whereMonth('created_at', $month)->get();
    //         return view('reports.client_allotment_report_data',compact('alloted_client'));
    //     }
    //     $alloted_client = $alloted_client->whereIn('alloted_to',$allChilds)->whereYear('created_at', $year)
    //     ->whereMonth('created_at', $month)->get();
    //     // return $alloted_client;
    //     return view('reports.client_allotment_report_data',compact('alloted_client'));
    // }

    public function client_allotment_report_data(Request $request)
    {

        $parent_id = $request->parent_id;
        $child = $request->child_id;
        $month = $request->month;
        $year = $request->year;
        $qtr = $request->qtr;
        $parent = User::find($parent_id);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) $parent_id);

        $alloted_client = ClientAllotment::with('clientName', 'allotedTo');

        if ($child != 0) {
            $alloted_client = $alloted_client->where('alloted_to', $child)->whereYear('created_at', $year);
        } else {
            $alloted_client = $alloted_client->whereIn('alloted_to', $allChilds)->whereYear('created_at', $year);
        }

        if ($month) {
            $alloted_client = $alloted_client->whereMonth('created_at', $month);
        }

        if ($qtr) {
            switch ($qtr) {
                case 'first_qtr':
                    $alloted_client = $alloted_client->whereBetween('created_at', ["$year-01-01", "$year-03-31"]);
                    break;
                case 'second_qtr':
                    $alloted_client = $alloted_client->whereBetween('created_at', ["$year-04-01", "$year-06-30"]);
                    break;
                case 'third_qtr':
                    $alloted_client = $alloted_client->whereBetween('created_at', ["$year-07-01", "$year-09-30"]);
                    break;
                case 'fourth_qtr':
                    $alloted_client = $alloted_client->whereBetween('created_at', ["$year-10-01", "$year-12-31"]);
                    break;
            }
        }
        $alloted_client = $alloted_client->get();

        return view('reports.client_allotment_report_data', compact('alloted_client'));
    }

    public function client_previous_chat(Request $request)
    {
        try {
            $chats = DB::table('company_remarks')->where('company_id', $request->id)->select('image_path', 'chat', 'created_by', 'created_at', 'id')->limit(50)->orderBy('id', 'DESC')->get();
            $chats = $chats->reverse();

            return view('pages.position.pipeline.pipeline_chat', compact('chats'));
        } catch (Exception $e) {
            return response()->json(['error' => 'somthing wrong.'], 500);
        }
    }

    public function store_company_chat(Request $request)
    {
        try {
            if ($request->hasFile('file')) {
                $image = $request->file('file');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move('pipeline_chats', $imageName); // Move the image to
                $chatId = DB::table('company_remarks')->insertGetId([
                    'company_id' => $request->company_id,
                    'image_path' => $imageName,
                    'chat' => $request->text,
                    'created_by' => Auth::user()->id,
                ]);
            } else {
                $chatId = DB::table('company_remarks')->insertGetId([
                    'company_id' => $request->company_id,
                    'chat' => $request->text,
                    'created_by' => Auth::user()->id,
                ]);
            }
            $chat = DB::table('company_remarks')->where('id', $chatId)->first();

            return response()->json(['success' => $chat], 200);
        } catch (Exception $e) {
            return response()->json(['error' => 'File not found or invalid.'], 500);
        }
    }

    public function chrome_extension_excel()
    {
        $allParents = getAllParentRollWise();
        $sources = Source::where('extension_created', 1)->get();
        $portals = Source::select('source_name')->get();

        return view('reports.chrome_extension_excel', compact('allParents', 'sources', 'portals'));
    }

    public function chrome_extension_excel_data_old(Request $request)
    {
        $sources = Source::where('extension_created', 1)->get();
        $roles = allRoles();

        if (empty($request->team)) {
            $parent = User::find($request->parent);
            $user_ids = $parent->descendantIds();
            array_unshift($user_ids, $request->parent);
        } else {
            $user_ids = [$request->team];
        }
        $users = User::whereIn('id', $user_ids)->select('id', 'name', 'role')->orderByRaw("FIELD(role, '" . implode("','", array_flip($roles)) . "')")->get();

        $source_wise_candidate = [];
        $all_candidates = Candidate::select('id', 'added_from', 'source', 'created_by', 'created_at', 'software_category', 'name', 'email', 'mobile', 'state', 'city')->where('added_from', 'extension')->where('software_category', Auth::user()->software_category);
        if (! empty($request->from_date) && ! empty($request->to_date)) {
            $all_candidates = $all_candidates->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59'])->where('source', 'Job hai')->where('created_by', $request->team);
        }
        $all_candidates = collect($all_candidates->get());
        $excelData = [];
        foreach ($all_candidates as $key => $candidate) {
            $excel = [
                ++$key,
                $candidate->created_at,
                $candidate->createdBy->name ?? '-',
                $candidate->name,
                $candidate->mobile,
                $candidate->email,
                $candidate->state,
            ];
            $excelData[$key] = $excel;
        }

        $data = [
            [
                'S.No',
                'Date',
                'Created BY',
                'Name of the Candidate',
                'Mobile Number',
                'Email',
                'Current Location',
            ],
            $excelData,

        ];

        $user = Auth::user()->name;
        $time = time();
        $filename = $user . '_Job_hai_' . date('y-m-d') . '.xlsx';

        return Excel::download(new PipelineExport($data), $filename);
    }

    public function chrome_extension_excel_data(Request $request)
    {

        $sources = Source::where('extension_created', 1)->get();
        $roles = allRoles();

        if (empty($request->team)) {
            $parent = User::find($request->parent);
            $user_ids = $parent->descendantIds();
            array_unshift($user_ids, $request->parent);
        } else {
            $user_ids = [$request->team];
        }

        $users = User::whereIn('id', $user_ids)
            ->select('id', 'name', 'role')
            ->orderByRaw("FIELD(role, '" . implode("','", array_flip($roles)) . "')")
            ->get();

        $createdBy = ! empty($request->team) ? $request->team : Auth::id();

        $all_candidates = Candidate::select('id', 'added_from', 'source', 'created_by', 'created_at', 'software_category', 'name', 'email', 'mobile', 'current_location', 'current_title')
            ->where('added_from', 'extension')
            ->where('software_category', Auth::user()->software_category);

        if (! empty($request->from_date) && ! empty($request->to_date)) {
            $all_candidates = $all_candidates
                ->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59'])
                ->whereIn('created_by', $user_ids);
        }
        if (! empty($request->source)) {
            $all_candidates = $all_candidates
                ->where('source', $request->source);
        }

        $all_candidates = $all_candidates->get();

        // **Excel Header Me Portal Name Aur Date Range Add Karein**
        $portalName = strtoupper($request->source ?? 'Unknown Portal');
        $dateRange = (! empty($request->from_date) && ! empty($request->to_date))
            ? 'From: ' . $request->from_date . ' To: ' . $request->to_date
            : 'All Dates';

        $excelData = [];

        foreach ($all_candidates as $key => $candidate) {
            $excelData[] = [
                ++$key,
                $candidate->created_at,
                $candidate->createdBy->name ?? '-',
                $candidate->name,
                $candidate->mobile,
                $candidate->email,
                $candidate->current_location,
                $candidate->source,
                $candidate->current_title,
            ];
        }

        $data = [
            [
                'S.No',
                'Date',
                'Created By',
                'Name of the Candidate',
                'Mobile Number',
                'Email',
                'Current Location',
                'Portal Name',
                'Current Title',
            ],
            ...$excelData, // Spread Operator se data merge kar diya
        ];

        $user = Auth::user()->name;
        $time = time();
        $filename = $user . '' . $request->source . '' . date('y-m-d') . '.xlsx';

        return Excel::download(new PipelineExport($data), $filename);
    }

    public function getHrDataSevenDays()
    {
        $days = 7; // Fetch data for 7 days
        $cur_date = Carbon::now();
        $endDate = $cur_date->copy()->addDays($days);

        $parent = User::find(Auth::id());
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, Auth::id());

        // If a manager is specified, adjust the list of users
        if (! empty(request()->manager) && request()->manager != 1) {
            $manager = User::find(request()->manager);
            $allChilds = $manager->descendantIds();
            array_unshift($allChilds, $manager->id);
        }

        // Fetch the client IDs
        $client_id = Client::whereIn('created_by', $allChilds)->pluck('id')->toArray();
        $alloted_client = ClientAllotment::whereIn('alloted_to', $allChilds)->pluck('client_id')->toArray();
        $client_id = array_merge($client_id, $alloted_client);

        // Ensure proper date range formatting
        if ($cur_date->greaterThan($endDate)) {
            [$cur_date, $endDate] = [$endDate, $cur_date]; // Swap dates if needed
        }

        // Fetch HR data within the next 7 days
        return Hr::with('hr_master')
            ->whereIn('client_id', $client_id)
            ->where('software_category', Auth::user()->software_category)
            ->whereBetween(\DB::raw('DATE_FORMAT(dob, "%m-%d")'), [$cur_date->format('m-d'), $endDate->format('m-d')])
            ->get();
    }

    public function curl($url, $content_type, $parameters = [], $post = true)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        if ($post) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $parameters);
        }
        curl_setopt($ch, CURLOPT_POST, $post);
        $headers = [];
        $headers[] = "Content-Type: {$content_type}";
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($ch);

        return $result;
    }

    public function payrollReport()
    {
        $url = 'https://whiteforcepayroll.com/admin/api/get-payroll-report-dropdown';
        $response = $this->curl($url, 'application/x-www-form-urlencoded', [], false);
        $response = json_decode($response, true);
        $clients = $response['data']['clients'];
        $months = $response['data']['months'];

        return view('reports.payroll_report', compact('clients', 'months'));
    }

    public function payrollReportData(Request $request)
    {
        $url = 'https://whiteforcepayroll.com/admin/api/get-payroll-report-data';
        $parameters = [
            'client_id' => $request->client_id,
            'month' => $request->month,
            'year' => $request->year,
        ];
        $response = $this->curl($url, 'application/x-www-form-urlencoded', http_build_query($parameters), true);
        $response = json_decode($response, true);
        $data = $response['data'];

        return view('reports.payroll_report_data', compact('data'));
    }

    public function getPayrollUserList(Request $request)
    {
        $url = 'https://whiteforcepayroll.com/admin/api/get-payroll-user-list';
        $parameters = [
            'client_id' => $request->client_id,
        ];
        $response = $this->curl($url, 'application/x-www-form-urlencoded', http_build_query($parameters), true);
        $response = json_decode($response, true);
        $data = $response['data'];
        echo '<option value="0">All</option>';
        foreach ($data as $dt) {
            echo '<option value="' . $dt['user_id'] . '">' . $dt['name'] . '</option>';
        }

        return $data;
    }

    public function exportInterviewReport(Request $request)
    {
        return Excel::download(new InterviewPanelReportExport($request), 'interview_panel_report.xlsx');
    }

    //shiv bhiya
    public function websiteEnquiry()
    {
        $allParents = getAllParentRollWise();
        $enqs = Enquiry::wherewebsite('whiteforce')->orderBy('id', 'DESC')->paginate(25);

        return view('reports.enquiry-report', compact('allParents', 'enqs'));
    }

    public function enquiryReportData(Request $request)
    {

        $enq = Enquiry::where('website', 'whiteforce');

        if ($request->filled('name')) {
            $enq->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('email')) {
            $enq->where('email', 'like', '%' . $request->email . '%');
        }

        if ($request->filled('mobile')) {
            $enq->where('number', 'like', '%' . $request->mobile . '%');
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $enq->whereBetween('created_at', [$request->from_date, $request->to_date]);
        }

        if ($request->filled('type')) {
            $enq->where('type', $request->type);
        }

        if ($request->filled('enquiry_type')) {
            $enq->where('enquiry_type', $request->enquiry_type);
        }

        $enqs = $enq->orderBy('id', 'DESC')->paginate(25);
        $html = view('reports.search_enquiry', compact('enqs'))->render();

        return response()->json([
            'html' => $html,
            'count' => $enqs->total(),
        ]);
    }

    public function emailWhatsappReport()
    {
        $allParents = getAllParentRollWise();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.email-whats-app-report', compact('allParents'));
        }
        return view('reports.email-whats-app-report', compact('allParents'));
    }

    public function emailWhatsappReportDate(Request $request)
    {
        if (empty($request->team)) {
            $parent = User::find($request->parent);
            if (! $parent) {
                return back()->with('error', 'Parent user not found.');
            }
            $user_ids = $parent->descendantIds();
            array_unshift($user_ids, $request->parent);
        } else {
            $user_ids = [$request->team];
        }

        $emails = RelatedCandidateToken::select(
            'related_candidate_tokens.mail_send_by_id',
            'related_candidate_tokens.position_id',
            'related_candidate_tokens.is_send_whatsaap',
            DB::raw('MIN(related_candidate_tokens.created_at) as created_at'),
            DB::raw('COUNT(*) as total'),
            'email_app_password.app_password'
        )
            ->leftJoin(
                'email_app_password',
                'email_app_password.user_id',
                '=',
                'related_candidate_tokens.mail_send_by_id'
            )
            ->where(function ($query) use ($user_ids) {
                $query->whereIn('related_candidate_tokens.mail_send_by_id', $user_ids)
                    ->orWhere('related_candidate_tokens.mail_send_by_id', 1);
            });

        if (! empty($request->from_date) && ! empty($request->to_date)) {
            $emails->whereBetween(
                DB::raw('DATE(related_candidate_tokens.created_at)'),
                [$request->from_date, $request->to_date]
            );
        }

        if ($request->type === '1') {
            $emails->where('related_candidate_tokens.is_send_whatsaap', 1);
        } elseif ($request->type === '0') {
            $emails->where(function ($q) {
                $q->where('related_candidate_tokens.is_send_whatsaap', 0)
                    ->orWhereNull('related_candidate_tokens.is_send_whatsaap');
            });
        }

        $emails = $emails->groupBy(
            'related_candidate_tokens.mail_send_by_id',
            'related_candidate_tokens.position_id',
            'related_candidate_tokens.is_send_whatsaap',
            'email_app_password.app_password',
            DB::raw('DATE(related_candidate_tokens.created_at)')
        )->get();

        $emailRevertsQuery = RelatedCandidateToken::where('is_interested', 'yes')
            ->where(function ($query) use ($user_ids) {
                $query->whereIn('mail_send_by_id', $user_ids)
                    ->orWhere('mail_send_by_id', 1);
            });

        if (! empty($request->from_date) && ! empty($request->to_date)) {
            $emailRevertsQuery->whereBetween(
                DB::raw('DATE(created_at)'),
                [$request->from_date, $request->to_date]
            );
        }

        if ($request->type === '1') {
            $emailRevertsQuery->where('is_send_whatsaap', 1);
        } elseif ($request->type === '0') {
            $emailRevertsQuery->where(function ($q) {
                $q->where('is_send_whatsaap', 0)
                    ->orWhereNull('is_send_whatsaap');
            });
        }

        $emailReverts = $emailRevertsQuery->selectRaw('
            mail_send_by_id,
            position_id,
            COALESCE(is_send_whatsaap, 0) as is_whatsapp,
            DATE(created_at) as send_date,
            COUNT(*) as revert_count
        ')
            ->groupBy('mail_send_by_id', 'position_id', 'is_whatsapp', DB::raw('DATE(created_at)'))
            ->get()
            ->keyBy(function ($item) {
                return $item->mail_send_by_id . '_' . $item->position_id . '_' . $item->is_whatsapp . '_' . $item->send_date;
            });

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('reports.email-whats-app-report-data', compact('emails', 'emailReverts'));
        }

        return view('reports.email-whats-app-report-data', compact('emails', 'emailReverts'));
    }

    // public function emailWhatsappReportDate(Request $request)
    // {
    //     if (empty($request->team)) {
    //         $parent = User::find($request->parent);
    //         if (!$parent) {
    //             return back()->with('error', 'Parent user not found.');
    //         }
    //         $user_ids = $parent->descendantIds();
    //         array_unshift($user_ids, $request->parent);
    //     } else {
    //         $user_ids = [$request->team];
    //     }
    //     $emails = RelatedCandidateToken::select(
    //         'users.name as user_name',
    //         'related_candidate_tokens.mail_send_by_id',
    //         'related_candidate_tokens.position_id',
    //         'related_candidate_tokens.is_send_whatsaap',
    //         DB::raw('COUNT(*) as total')
    //     )->join('users', 'users.id', '=', 'related_candidate_tokens.mail_send_by_id')->whereIn('related_candidate_tokens.mail_send_by_id', $user_ids);

    //     if (!empty($request->from_date) && !empty($request->to_date)) {
    //         $emails->whereBetween(
    //             DB::raw('DATE(related_candidate_tokens.created_at)'),
    //             [$request->from_date, $request->to_date]
    //         );
    //     }

    //     if ($request->type == "1") {
    //         $emails->where('related_candidate_tokens.is_send_whatsaap', 1);
    //     }

    //     $emails = $emails->groupBy(
    //         'related_candidate_tokens.mail_send_by_id',
    //         'related_candidate_tokens.position_id',
    //         'related_candidate_tokens.is_send_whatsaap',
    //         'users.name'
    //     )->get();

    //     return view('reports.email-whats-app-report-data', compact('emails'));
    // }

    public function totalCount(Request $request)
    {
        $query = RelatedCandidateToken::with('candidate', 'position')
            ->where('mail_send_by_id', $request->user_id)
            ->where('position_id', $request->position_id);

        if ((string)$request->is_whatsapp === '1') {
            $query->where('is_send_whatsaap', 1);
        } else {
            $query->where(function ($q) {
                $q->where('is_send_whatsaap', 0)
                    ->orWhereNull('is_send_whatsaap');
            });
        }

        if (!empty($request->date)) {
            $query->whereDate('created_at', $request->date);
        }

        $records = $query->orderBy('id', 'desc')->get();

        return view('reports.remark.email_report_model', compact('records'));
    }

    public function consolidatedPipelineReport(Request $request)
    {
        $allParents = getAllParentRollWise();


        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.consolidated_pipeline_report', compact('allParents'));
        }


        return view('reports.consolidated_pipeline_report', compact('allParents'));
    }

    public function getPositionsByUser($userId)
    {
        $user = User::find($userId);
        $positions = Position::with('findClientGet')->where([
            'is_active' => '1',
            'is_close' => 0,
            'is_hold' => 0,
            'software_category' => ($user->software_category ?? 'onrole'),
        ])->orderBy('id', 'DESC');
        if ($user->role !== 'admin') {
            if ($user->role == 'assistant_manager') {
                $manager = getParent($user->id, 1);
                $teamIds = [$manager->parent->id, $manager->id, ...$manager->descendantIds()];
            } elseif ($user->role == 'talent_acquisition') {
                $manager = getParent($user->id, 2);
                $teamIds = [$manager->parent->id, $manager->id, ...$manager->descendantIds()];
            } elseif ($user->role == 'manager') {
                $teamIds = [$user->parent->id, $user->id, ...$user->descendantIds()];
            } else {
                $descendantIds = $user->descendantIds();
                $teamIds = [$user->id, ...$descendantIds];
            }
            $positions = $positions->whereIn('created_by', $teamIds);
        }
        $positions = $positions->whereExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('pipelines')
                ->whereColumn('pipelines.position_id', 'positions.id')
                ->limit(1);
        });
        $positions = $positions->select('id', 'position_name', 'client_id', 'locations', 'created_by')->get();
        $html = '<option value=""></option>';
        foreach ($positions as $position) {
            $html .= '<option value="' . $position->id . '">' . $position->position_name . '</option>';
        }

        return $html;
    }

    public function consolidatedPipelineReportData(Request $request)
    {
        if (empty($request->team)) {
            $parent = User::find($request->parent);
            $user_ids = $parent->descendantIds();
            array_unshift($user_ids, $request->parent);
        } else {
            $user_ids = [$request->team];
        }
        $positions = Position::with('findClientGet')->where([
            'is_active' => '1',
            'is_close' => 0,
            'is_hold' => 0,
        ])->whereIn('created_by', $user_ids);
        $positions = $positions->whereExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('pipelines')
                ->whereColumn('pipelines.position_id', 'positions.id')
                ->limit(1);
        });
        $positions = $positions->select('id', 'position_name', 'client_id', 'locations', 'created_by')->orderBy('id', 'DESC')->paginate(25);
        $pipelineData = Pipeline::whereIn('position_id', $positions->pluck('id')->toArray())
            ->with('position:id,position_name,client_id,created_by', 'position.findClientGet:id,name', 'position.findUserData:id,name')
            ->groupBy('position_id')
            ->select(
                'position_id',
                DB::raw('COUNT(*) as total_pipelines'),
                DB::raw('SUM(CASE WHEN stage = "sourcing" THEN 1 ELSE 0 END) as total_sourcing'),
                DB::raw('SUM(CASE WHEN stage = "rejected" THEN 1 ELSE 0 END) as total_rejected'),
                DB::raw('SUM(CASE WHEN stage = "not_attend" THEN 1 ELSE 0 END) as total_notattend'),
                DB::raw('SUM(CASE WHEN stage = "hot" THEN 1 ELSE 0 END) as total_hot'),
                DB::raw('SUM(CASE WHEN stage = "offered" THEN 1 ELSE 0 END) as total_offered'),
                DB::raw('SUM(CASE WHEN stage = "joined" THEN 1 ELSE 0 END) as total_joined'),
                DB::raw('SUM(CASE WHEN stage = "backout" THEN 1 ELSE 0 END) as total_backout'),
                DB::raw('SUM(CASE WHEN stage = "f2f" THEN 1 ELSE 0 END) as total_f2f'),
                DB::raw('SUM(CASE WHEN stage = "hold" THEN 1 ELSE 0 END) as total_hold'),
                DB::raw('SUM(CASE WHEN stage = "selected" THEN 1 ELSE 0 END) as total_selected'),
                DB::raw('SUM(CASE WHEN stage = "telephonic" THEN 1 ELSE 0 END) as total_telephonic'),
                DB::raw('SUM(CASE WHEN interview_date is NOT NULL THEN 1 ELSE 0 END) as total_interview_scheduled'),
                DB::raw('SUM(CASE WHEN rejected_by_manager = 1 THEN 1 ELSE 0 END) as total_rejected_by_manager'),
                DB::raw('SUM(CASE WHEN software_sent_to_hr != "0000-00-00 00:00:00" THEN 1 ELSE 0 END) as total_sent_to_hr')
            )->get()->keyBy('position_id');


        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.consolidated_pipeline_report_data', compact('pipelineData'));
        }


        return view('reports.consolidated_pipeline_report_data', compact('pipelineData'));
    }

    public function pipelineCandidateRemark(Request $request)
    {
        // $remarks = PipelineReportRemark::where('candidate_id', $request->id)
        //     ->where('position_id', $request->position_id)
        //     ->with('user')
        //     ->orderBy('id', 'DESC')
        //     ->get();
        // return view('reports.remark.pipeline_candidate_remark', [
        //     'remarks' => $remarks,
        //     'position_id' => $request->position_id,
        //     'candidate_id' => $request->id
        // ]);
        $remarks = PipelineReportRemark::where('candidate_id', $request->id)->where('report_type', $request->report_type)
            ->where('position_id', $request->position_id)
            ->with('user')
            ->orderBy('id', 'DESC')
            ->get();

        return view('reports.remark.pipeline_candidate_remark', [
            'remarks' => $remarks,
            'position_id' => $request->position_id,
            'candidate_id' => $request->id,
            'report_type' => $request->report_type,
        ]);
    }

    public function pipelineReportRemarkData(Request $request)
    {
        if (str_contains($request->candidate_id, '?')) {
            $parts = explode('?', $request->candidate_id);
            $candidate_id = $parts[0];

            parse_str($parts[1], $query);
            $position_id = $query['position_id'] ?? null;
        } else {
            $candidate_id = $request->candidate_id;
            $position_id = $request->position_id;
        }

        if (! $request->remark) {
            return response()->json('Remark required', 422);
        }

        $comments = new PipelineReportRemark();
        $comments->candidate_id = $candidate_id;
        $comments->position_id = $position_id;
        $comments->remark = $request->remark;
        $comments->user_id = Auth::id();
        $comments->software_catagory = Auth::user()->software_category;
        $comments->report_type = $request->report_type;
        if (! empty($request->follow_up_date)) {
            $comments->follow_up_date = $request->follow_up_date;
        }
        if ($request['screenshort']) {
            $image_code = $request['screenshort'];
            foreach ($image_code as $i => $file) {
                $filepath = time() . '.png';
                Storage::disk('s3')->put($filepath, file_get_contents($file), 'public');
                $data[] = $filepath;
            }
            $imagedata = implode(',', $data);
            $comments->screenshort = $imagedata;
        }
        $comments->save();

        return response()->json($comments->remark);
    }

    public function export_joining_report(Request $request)
    {
        return Excel::download(new JoiningReportExport($request), 'joining_report.xlsx');
    }

    public function rescheduleReport()
    {
        $allParents = getAllParentRollWise();

        return view('reports.reschedule-report', compact('allParents'));
    }

    public function rescheduleReportData(Request $request)
    {
        if (empty($request->team)) {
            $parent = User::find($request->parent);
            if (! $parent) {
                return response()->json(['status' => 'error', 'message' => 'Parent user not found.'], 404);
            }
            $user_ids = $parent->descendantIds();
            array_unshift($user_ids, $request->parent);
        } else {
            $user_ids = [$request->team];
        }
        $query = \App\Models\History::with(['candidate', 'position', 'changeBy'])
            ->where('type', 'interview')
            ->whereIn('changed_by', $user_ids);
        if (! empty($request->from_date) && ! empty($request->to_date)) {
            $query->whereBetween(\DB::raw('DATE(created_at)'), [$request->from_date, $request->to_date]);
        }
        $reschedules = $query->orderBy('id', 'DESC')->get();

        return view('reports.reschedule-report-data', compact('reschedules'));
    }

    public function rejected_candidate_by_manager_report()
    {
        $date = Carbon::now();
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6)->format('Y-m-d');
        $allParents = getAllParentRollWise();

        return view('reports.rejected_by_manager_report', compact('allParents', 'currentDate', 'pastDate'));
    }

    public function rejected_candidate_by_manager_report_data(Request $request)
    {
        $parent = User::find($request->parent_id);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) $request->parent_id);

        if ($request->child_id == 0) {
            $candidates = Pipeline::with(['candidate', 'position', 'pco'])
                ->whereIn('created_by', $allChilds)
                ->where('rejected_by_manager', 1)
                ->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
                ->orderBy('id', 'DESC')
                ->where('software_category', Auth::user()->software_category)
                ->get();
        } else {
            $candidates = Pipeline::with(['candidate', 'position', 'pco'])
                ->where('created_by', $request->child_id)
                ->where('rejected_by_manager', 1)
                ->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
                ->orderBy('id', 'DESC')
                ->where('software_category', Auth::user()->software_category)
                ->get();
        }

        return view('reports.rejected_by_manager_report_data', compact('candidates'));
    }

    public function candidate_rejoin_report(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $recruiters = User::where('is_active', 1)->orderBy('name')->select('id', 'name')->get();
        $clients = Client::orderBy('name')->select('id', 'name')->get();

        return view('reports.candidate_rejoin_report', compact('recruiters', 'clients'));
    }

    public function candidate_rejoin_report_data(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // Subquery: Find mobile numbers that have been joined in more than 1 pipeline globally
        $duplicateMobilesSubquery = Pipeline::join('candidates', 'pipelines.candidate_id', '=', 'candidates.id')
            ->where('pipelines.stage', 'joined')
            ->whereNotNull('candidates.mobile')
            ->where('candidates.mobile', '!=', '')
            ->groupBy('candidates.mobile')
            ->havingRaw('COUNT(pipelines.id) > 1')
            ->select('candidates.mobile');

        // Main Query: Filter target mobile numbers based on optional filters
        $filteredMobilesQuery = Pipeline::join('candidates', 'pipelines.candidate_id', '=', 'candidates.id')
            ->join('positions', 'pipelines.position_id', '=', 'positions.id')
            ->where('pipelines.stage', 'joined')
            ->whereIn('candidates.mobile', $duplicateMobilesSubquery);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $filteredMobilesQuery->whereBetween('pipelines.joining_date', [$request->start_date, $request->end_date]);
        }
        if ($request->filled('recruiter_id')) {
            $filteredMobilesQuery->where('pipelines.created_by', $request->recruiter_id);
        }
        if ($request->filled('client_id')) {
            $filteredMobilesQuery->where('positions.client_id', $request->client_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $filteredMobilesQuery->where(function ($q) use ($search) {
                $q->where('candidates.name', 'like', "%{$search}%")
                    ->orWhere('candidates.mobile', 'like', "%{$search}%")
                    ->orWhere('candidates.email', 'like', "%{$search}%");
            });
        }

        $targetMobiles = $filteredMobilesQuery->distinct()->pluck('candidates.mobile')->toArray();

        // Fetch the full pipeline list for the target candidates
        $pipelines = Pipeline::with(['candidate', 'position.findClientGet', 'pco'])
            ->join('candidates', 'pipelines.candidate_id', '=', 'candidates.id')
            ->where('pipelines.stage', 'joined')
            ->whereIn('candidates.mobile', $targetMobiles)
            ->orderBy('candidates.mobile')
            ->orderBy('pipelines.joining_date', 'desc')
            ->select('pipelines.*')
            ->get();

        $groupedPipelines = $pipelines->groupBy(function ($item) {
            return $item->candidate->mobile;
        });

        return view('reports.candidate_rejoin_report_data', compact('groupedPipelines'));
    }

    public function whatsappMonitoringReport(Request $request)
    {
        extract($this->whatsappReportData($request));

        // Default metrics array to satisfy Blade until the AJAX loader queries it
        $metrics = [
            'sent' => 0,
            'delivered' => 0,
            'read' => 0,
            'replied' => 0,
            'failed' => 0,
        ];

        $templatesList = $this->getWhatsappMonitoringTemplatesList();

        // Fetch parent-child dropdown lists filtered by category
        $allParentsRaw = getAllParentRollWise();
        $allParents = [];
        foreach ($allParentsRaw as $role => $users) {
            $filtered = array_intersect_key($users, array_flip(array_map('intval', $categoryUserIds)));
            if (! empty($filtered)) {
                $allParents[$role] = $filtered;
            }
        }

        $dropdownChildren = [];
        if ($request->filled('parent_id')) {
            $dropdownChildren = User::where('parent_id', $request->parent_id)
                ->where('software_category', Auth::user()->software_category)
                ->get();
        }

        $authUser = Auth::user();
        if (in_array($authUser->role, ['admin', 'business_head', 'general_manager', 'senior_manager'])) {
            $teamIds = User::where('software_category', $authUser->software_category)->pluck('id')->toArray();
        } elseif ($authUser->role === 'manager') {
            $teamIds = array_unique([$authUser->parent->id, $authUser->id, ...$authUser->descendantIds()]);
        } elseif ($authUser->role === 'assistant_manager') {
            $manager = getParent($authUser->id, 1);
            $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
        } elseif ($authUser->role === 'talent_acquisition') {
            $manager = getParent($authUser->id, 2);
            $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
        } else {
            $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
        }

        $positions = Position::select('id', 'position_name')->whereIn('created_by', $teamIds)->where('is_close', 0)->where('is_hold', 0)->where('created_at', '>=', now()->subMonths(6))->get();

        // Candidate pehle se kin positions ki pipeline me hai
        $candidateIds = collect($reportItems)->pluck('candidate_id')->filter()->unique()->all();

        $addedPipelines = DB::table('pipelines')
            ->join('positions', 'positions.id', '=', 'pipelines.position_id')
            ->whereIn('pipelines.candidate_id', $candidateIds)
            ->where('pipelines.software_category', Auth::user()->software_category)
            ->where('pipelines.created_at', '>=', now()->subMonths(6))
            ->orderBy('pipelines.id')
            ->get(['pipelines.id', 'pipelines.candidate_id', 'pipelines.position_id', 'pipelines.stage', 'pipelines.created_at', 'positions.position_name'])
            ->groupBy('candidate_id');


        // Har row ka latest whatsapp remark
        $lastRemarks = DB::table('lead_remarks')->where('lead_type', 'whatsapp')
            ->whereIn('lead_generate_id', collect($reportItems)->pluck('id')->filter()->all())
            ->orderBy('id')
            ->pluck('remark', 'lead_generate_id');

        // Client dropdown: clients that have at least one position
        $clientsList = DB::table('clients')
            ->whereIn('id', DB::table('positions')->select('client_id'))
            ->whereNotNull('name')
            ->orderBy('name')
            ->pluck('name', 'id');

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.reports.whatsapp_monitoring_report', compact('clientsList', 'addedPipelines', 'lastRemarks', 'positions', 'reportItems', 'metrics', 'templatesList', 'totalMessages', 'totalPages', 'currentPage', 'allParents', 'dropdownChildren'));
        }

        return view('reports.whatsapp_monitoring_report', compact(
            'reportItems',
            'metrics',
            'templatesList',
            'totalMessages',
            'totalPages',
            'currentPage',
            'allParents',
            'dropdownChildren',
            'isAdmin',
            'positions',
            'lastRemarks',
            'addedPipelines',
            'clientsList'
        ));
    }

    /**
     * Fetch WhatsApp messages from the tracking API, pair replies, attach candidate
     * and position (client / job location) details, and apply all filters.
     */
    private function whatsappReportData(Request $request): array
    {
        $url = env('WHATSAPP_TRACKING_URL', 'https://wfadmanager.astro-buddy.in');
        $apiKey = env('WHATSAPP_TRACKING_API_KEY');
        $sourceApp = env('WHATSAPP_TRACKING_SOURCE_APP', 'ats');

        // Recruiter hierarchy filter setup
        $currentUser = Auth::user();
        $isAdmin = ($currentUser->role === 'admin');
        $softwareCategory = $currentUser->software_category ?? 'onrole';

        // Retrieve all user IDs in the current software category
        $categoryUserIds = User::where('software_category', $softwareCategory)->pluck('id')->map('strval')->toArray();

        $descendants = [];
        $allowedRecruiterIds = [];
        if (! $isAdmin) {
            $descendants = $currentUser->descendantIds();
            $myTeamIds = array_merge([$currentUser->id], $descendants);
            $myTeamIds = array_map('strval', $myTeamIds);
            // Restrict allowed recruiters to only those in the current category
            $allowedRecruiterIds = array_intersect($myTeamIds, $categoryUserIds);
        } else {
            $allowedRecruiterIds = $categoryUserIds;
        }

        // Parent-Child select validation and allowed scope filtering
        $selectedRecruiter = null;
        if ($isAdmin) {
            if ($request->filled('child_id') && $request->child_id > 0) {
                $selectedRecruiter = (string) $request->child_id;
            } elseif ($request->filled('parent_id')) {
                $parent = User::find($request->parent_id);
                if ($parent) {
                    $descendants = $parent->descendantIds();
                    $allowedIds = array_merge([$parent->id], $descendants);
                    $allowedIds = array_map('strval', $allowedIds);
                    $allowedRecruiterIds = array_intersect($allowedIds, $categoryUserIds);
                }
            }
        } else {
            // Manager or Recruiter security check
            if ($request->filled('child_id') && $request->child_id > 0) {
                if (in_array((string) $request->child_id, $allowedRecruiterIds)) {
                    $selectedRecruiter = (string) $request->child_id;
                }
            } elseif ($request->filled('parent_id')) {
                if (in_array((string) $request->parent_id, $allowedRecruiterIds)) {
                    $parent = User::find($request->parent_id);
                    if ($parent) {
                        $pDescendants = $parent->descendantIds();
                        $allowedIds = array_merge([$parent->id], $pDescendants);
                        $allowedIds = array_intersect($allowedIds, $myTeamIds);
                        $allowedRecruiterIds = array_intersect($allowedIds, $categoryUserIds);
                        $allowedRecruiterIds = array_map('strval', array_values($allowedRecruiterIds));
                    }
                }
            } else {
                if (empty($descendants)) {
                    $selectedRecruiter = (string) $currentUser->id;
                }
            }
        }

        // Enable server-side pagination for single recruiter or overall admin view without hierarchy filter
        $isHierarchyFiltered = ($request->filled('parent_id') || $request->filled('child_id'));
        $useServerSidePagination = ($selectedRecruiter !== null || ($isAdmin && ! $isHierarchyFiltered));
        // Client / location (and pipeline) filters are applied locally, so fetch the full list
        $hasPositionFilter = $request->filled('client_id') || $request->filled('location');
        if ($request->status === 'replied' || $hasPositionFilter) {
            $useServerSidePagination = false;
        }

        $queryParams = [
            'source_app' => $sourceApp,
        ];

        if ($useServerSidePagination) {
            $queryParams['limit'] = 20;
            $queryParams['page'] = $request->page ?? 1;
            $queryParams['direction'] = 'outgoing'; // Only fetch outgoing templates first

            if ($selectedRecruiter !== null) {
                $queryParams['source_user_id'] = $selectedRecruiter;
            }
        } else {
            // Hierarchy team view / status filter fallback: fetch a medium-sized list
            $queryParams['limit'] = 1000;
            $queryParams['direction'] = 'outgoing';
            if ($selectedRecruiter !== null) {
                $queryParams['source_user_id'] = $selectedRecruiter;
            }
        }

        // Pass filters that are safe for both outgoing and incoming messages
        if ($request->filled('recipient_number')) {
            $cleanPhone = preg_replace('/\D/', '', $request->recipient_number);
            $queryParams['recipient_number'] = $cleanPhone;
        }

        if ($request->filled('date_from')) {
            $queryParams['date_from'] = Carbon::parse($request->date_from)->startOfDay()->toIso8601String();
        }

        if ($request->filled('date_to')) {
            $queryParams['date_to'] = Carbon::parse($request->date_to)->endOfDay()->toIso8601String();
        }

        if ($request->filled('template_name')) {
            $queryParams['template_name'] = $request->template_name;
        }

        // Only pass status to API if we're not doing local status-replied mapping
        if ($request->filled('status') && $request->status !== 'replied') {
            $queryParams['status'] = $request->status;
        }

        $messagesList = [];
        $totalMessages = 0;
        $totalPages = 1;
        $currentPage = (int) ($request->page ?? 1);

        try {
            if ($selectedRecruiter !== null) {
                // Single recruiter view
                $response = \Illuminate\Support\Facades\Http::withHeaders([
                    'x-internal-api-key' => $apiKey,
                ])->get("{$url}/api/whatsapp/external/messages", $queryParams);

                if ($response->successful()) {
                    $data = $response->json();
                    $messagesList = $data['messages'] ?? [];
                    if ($useServerSidePagination) {
                        $totalMessages = $data['total'] ?? 0;
                        $totalPages = $data['totalPages'] ?? 1;
                    }
                }
            } elseif (! empty($allowedRecruiterIds) && ($request->filled('parent_id') || ! $isAdmin)) {
                // Team Manager view: query API for each team member ID concurrently via Http::pool
                $targetIds = array_values($allowedRecruiterIds);
                $responses = \Illuminate\Support\Facades\Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($url, $apiKey, $queryParams, $targetIds) {
                    foreach ($targetIds as $uid) {
                        $params = array_merge($queryParams, [
                            'source_user_id' => (string) $uid,
                            'limit' => 50,
                        ]);
                        $pool->as("user_{$uid}")->withHeaders([
                            'x-internal-api-key' => $apiKey,
                        ])->get("{$url}/api/whatsapp/external/messages", $params);
                    }
                });

                $allTeamMsgs = [];
                foreach ($responses as $res) {
                    if ($res instanceof \Illuminate\Http\Client\Response && $res->successful()) {
                        $m = $res->json()['messages'] ?? [];
                        $allTeamMsgs = array_merge($allTeamMsgs, $m);
                    }
                }

                // Remove duplicate messages by message_id if any
                $uniqueMsgs = [];
                foreach ($allTeamMsgs as $msg) {
                    $uniqueMsgs[$msg['message_id']] = $msg;
                }
                $messagesList = array_values($uniqueMsgs);
            } else {
                // Overall Admin view
                $response = \Illuminate\Support\Facades\Http::withHeaders([
                    'x-internal-api-key' => $apiKey,
                ])->get("{$url}/api/whatsapp/external/messages", $queryParams);

                if ($response->successful()) {
                    $data = $response->json();
                    $messagesList = $data['messages'] ?? [];
                    if ($useServerSidePagination) {
                        $totalMessages = $data['total'] ?? 0;
                        $totalPages = $data['totalPages'] ?? 1;
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to fetch WhatsApp monitoring report list: ' . $e->getMessage());
        }

        // Fetch matching incoming replies in a separate single batch to match locally
        $repliesList = [];
        if (! empty($messagesList)) {
            $replyQueryParams = [
                'source_app' => $sourceApp,
                'direction' => 'incoming',
                'limit' => 1000,
            ];
            if ($request->filled('recipient_number')) {
                $replyQueryParams['recipient_number'] = $queryParams['recipient_number'];
            }
            if ($request->filled('date_from')) {
                $replyQueryParams['date_from'] = $queryParams['date_from'];
            }
            if ($request->filled('date_to')) {
                $replyQueryParams['date_to'] = $queryParams['date_to'];
            }

            try {
                $replyResponse = \Illuminate\Support\Facades\Http::withHeaders([
                    'x-internal-api-key' => $apiKey,
                ])->get("{$url}/api/whatsapp/external/messages", $replyQueryParams);

                if ($replyResponse->successful()) {
                    $repliesList = $replyResponse->json()['messages'] ?? [];
                }
            } catch (\Exception $e) {
                \Log::error('Failed to fetch WhatsApp replies for pairing: ' . $e->getMessage());
            }
        }

        $combinedList = array_merge($messagesList, $repliesList);

        // Pair outgoing templates with incoming replies chronologically
        $outgoing = [];
        $unpairedIncoming = [];
        $replies = [];

        foreach ($combinedList as $msg) {
            $msgId = $msg['message_id'];
            if (($msg['direction'] ?? 'outgoing') === 'outgoing') {
                $senderId = (string) ($msg['source_user_id'] ?? '');

                // Filter outgoing messages based on selected recruiter / parent team / manager scope
                if ($selectedRecruiter !== null) {
                    if ($senderId !== (string) $selectedRecruiter) {
                        continue;
                    }
                } elseif ($request->filled('parent_id') || ! $isAdmin) {
                    if (! empty($allowedRecruiterIds) && ! in_array($senderId, $allowedRecruiterIds)) {
                        continue;
                    }
                }

                $outgoing[$msgId] = $msg;
            } else {
                $replyTo = $msg['reply_to_message_id'] ?? null;
                if (! empty($replyTo)) {
                    $replies[$replyTo] = $msg;
                } else {
                    $recipient = $msg['recipient_number'];
                    $unpairedIncoming[$recipient][] = $msg;
                }
            }
        }

        // Match remaining unpaired incoming replies to the closest preceding outgoing templates
        foreach ($unpairedIncoming as $recipient => $incMsgs) {
            // Sort incoming messages by sent_at ascending
            usort($incMsgs, function ($a, $b) {
                return strcmp($a['sent_at'] ?? '', $b['sent_at'] ?? '');
            });

            foreach ($incMsgs as $incMsg) {
                $incTime = $incMsg['sent_at'] ?? null;
                if (! $incTime) {
                    continue;
                }

                $bestOutMsgId = null;
                $bestOutTime = null;

                foreach ($outgoing as $outMsgId => $outMsg) {
                    if ((string) $outMsg['recipient_number'] === (string) $recipient) {
                        $outTime = $outMsg['sent_at'] ?? null;
                        if ($outTime && $outTime < $incTime) {
                            if (isset($replies[$outMsgId])) {
                                continue;
                            }
                            if ($bestOutTime === null || $outTime > $bestOutTime) {
                                $bestOutTime = $outTime;
                                $bestOutMsgId = $outMsgId;
                            }
                        }
                    }
                }

                if ($bestOutMsgId !== null) {
                    $replies[$bestOutMsgId] = $incMsg;
                }
            }
        }

        // Retrieve candidate details for matching recipient numbers
        $recipientNumbers = collect($outgoing)->pluck('recipient_number')->map(function ($num) {
            return substr($num, -10);
        })->unique()->toArray();

        $candidates = [];
        if (! empty($recipientNumbers)) {
            // OPTIMIZATION: Avoid LIKE "%suffix" leading wildcard full-table scans.
            // Generate exact formats of common phone prefixes and query using whereIn.
            $possibleMobiles = [];
            foreach ($recipientNumbers as $num) {
                $possibleMobiles[] = $num;
                $possibleMobiles[] = '91' . $num;
                $possibleMobiles[] = '+91' . $num;
                $possibleMobiles[] = '0' . $num;
                $possibleMobiles[] = '91 ' . $num;
                $possibleMobiles[] = '+91 ' . $num;
                $possibleMobiles[] = '+91-' . $num;
                $possibleMobiles[] = '91-' . $num;
            }
            $possibleMobiles = array_unique($possibleMobiles);

            $candidateQuery = Candidate::whereIn('mobile', $possibleMobiles)
                ->select('id', 'name', 'mobile')
                ->get();

            foreach ($candidateQuery as $cand) {
                $cleanCandMobile = preg_replace('/\D/', '', $cand->mobile);
                $candidates[substr($cleanCandMobile, -10)] = $cand;
            }
        }

        // Client / job location of each message, via its position
        $msgPositions = $this->whatsappMessagePositions($outgoing, $candidates);
        $locationNeedle = trim((string) $request->location);

        // Construct report items & calculate metrics locally
        $reportItemsAll = [];
        foreach ($outgoing as $msgId => $outMsg) {
            $cleanRecipient = preg_replace('/\D/', '', $outMsg['recipient_number']);
            $candidateKey = substr($cleanRecipient, -10);

            $candidateName = isset($candidates[$candidateKey]) ? $candidates[$candidateKey]->name : 'Unknown Candidate';
            $candidateId = isset($candidates[$candidateKey]) ? $candidates[$candidateKey]->id : null;

            $replyText = isset($replies[$msgId]) ? ($replies[$msgId]['received_message_text'] ?? null) : null;
            $repliedAt = isset($replies[$msgId]) ? ($replies[$msgId]['sent_at'] ?? null) : null;

            // Resolve final status
            $status = $outMsg['status'];
            if (isset($replies[$msgId]) || ! empty($replyText) || $status === 'replied') {
                $status = 'replied';
            }

            // Apply template_name and status local filter (only when not doing server-side pagination)
            if (! $useServerSidePagination) {
                if ($request->filled('template_name') && $outMsg['template_name'] !== $request->template_name) {
                    continue;
                }
                if ($request->filled('status') && $status !== $request->status) {
                    continue;
                }
            }

            $pos = $msgPositions[$msgId] ?? null;
            if ($request->filled('client_id') && (string) ($pos['client_id'] ?? '') !== (string) $request->client_id) {
                continue;
            }
            if ($locationNeedle !== '' && stripos($pos['location_match'] ?? '', $locationNeedle) === false) {
                continue;
            }

            $reportItemsAll[] = [
                'id' => $outMsg['id'] ?? null,
                'recipient_number' => $outMsg['recipient_number'],
                'candidate_name' => $candidateName,
                'candidate_id' => $candidateId,
                'template_name' => $outMsg['template_name'],
                'status' => $status,
                'message_id' => $msgId,
                'sent_at' => $outMsg['sent_at'] ?? null,
                'params' => $this->whatsappFlatParams($outMsg['template_params_json'] ?? []),
                'reply_text' => $replyText,
                'replied_at' => $repliedAt,
                'sender_name' => $outMsg['source_user_name'] ?? 'System',
                'api_status' => $outMsg['status'] ?? null,
                'position_name' => $pos['position_name'] ?? null,
                'client_id' => $pos['client_id'] ?? null,
                'client_name' => $pos['client_name'] ?? null,
                'job_location' => $pos['location'] ?? null,
            ];
        }

        // Sort report items by sent_at DESC
        usort($reportItemsAll, function ($a, $b) {
            return strcmp($b['sent_at'] ?? '', $a['sent_at'] ?? '');
        });

        // Pipeline filter: saare messages par, pagination se pehle
        if (in_array($request->pipeline, ['sourcing', 'added', 'not_added'], true)) {
            $candIds = collect($reportItemsAll)->pluck('candidate_id')->filter()->unique()->values();

            $pipeRows = DB::table('pipelines')
                ->whereIn('candidate_id', $candIds)
                ->where('software_category', Auth::user()->software_category)
                ->when($request->pipeline === 'sourcing', fn($q) => $q->where('stage', 'sourcing'))
                ->get(['candidate_id', 'created_at'])
                ->groupBy('candidate_id');

            $reportItemsAll = array_values(array_filter($reportItemsAll, function ($item) use ($pipeRows, $request) {
                $sentAt = !empty($item['sent_at']) ? Carbon::parse($item['sent_at']) : null;

                // Sirf message bhejne ke BAAD wali pipeline entry gini jayegi
                $in = $sentAt && !empty($item['candidate_id'])
                    && collect($pipeRows[$item['candidate_id']] ?? [])
                    ->contains(fn($p) => $p->created_at && Carbon::parse($p->created_at)->gte($sentAt));

                return $request->pipeline === 'not_added' ? !$in : $in;
            }));
        }

        // Pipeline filter: saare messages par, pagination se pehle
        if (in_array($request->pipeline, ['sourcing', 'added', 'not_added'], true)) {
            $candIds = collect($reportItemsAll)->pluck('candidate_id')->filter()->unique()->values();

            $inPipeline = DB::table('pipelines')
                ->whereIn('candidate_id', $candIds)
                ->where('software_category', Auth::user()->software_category)
                ->when($request->pipeline === 'sourcing', fn($q) => $q->where('stage', 'sourcing'))
                ->pluck('candidate_id')
                ->flip();

            $reportItemsAll = array_values(array_filter($reportItemsAll, function ($item) use ($inPipeline, $request) {
                $in = !empty($item['candidate_id']) && isset($inPipeline[$item['candidate_id']]);

                return $request->pipeline === 'not_added' ? !$in : $in;
            }));
        }

        // Resolve pagination
        if ($useServerSidePagination) {
            $reportItems = $reportItemsAll;
        } else {
            $totalMessages = count($reportItemsAll);
            $totalPages = (int) ceil($totalMessages / 20);
            if ($totalPages < 1) {
                $totalPages = 1;
            }
            if ($currentPage < 1) {
                $currentPage = 1;
            }
            if ($currentPage > $totalPages) {
                $currentPage = $totalPages;
            }
            $offset = ($currentPage - 1) * 20;
            $reportItems = array_slice($reportItemsAll, $offset, 20);
        }

        return compact('reportItems', 'reportItemsAll', 'totalMessages', 'totalPages', 'currentPage', 'isAdmin', 'categoryUserIds');
    }

    /**
     * Template params as a flat key => string map. The API sometimes returns a value as a
     * list/object (or the whole set as a JSON string); the views expect plain strings.
     */
    private function whatsappFlatParams($params): array
    {
        if (is_string($params)) {
            $params = json_decode($params, true) ?: [];
        }
        if (! is_array($params)) {
            return [];
        }

        $flat = [];
        foreach ($params as $key => $value) {
            if (is_array($value) || is_object($value)) {
                $value = json_decode(json_encode($value), true);
                $scalars = array_filter((array) $value, fn($v) => is_scalar($v) && $v !== '');
                $value = count($scalars) === count((array) $value)
                    ? implode(', ', $scalars)
                    : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
            $flat[$key] = $value === null ? '' : (string) $value;
        }

        return $flat;
    }

    /**
     * Map each outgoing message to its position (client + job location).
     *  1. related_candidate link carries a prescreening token -> related_candidate_tokens.position_id
     *  2. interview_schedule link ends with /interview-question-answer/{position_id}
     *  3. otherwise the job title param, preferring a position the candidate is in the pipeline for
     * Templates without a job (NSDC) get no position.
     */
    private function whatsappMessagePositions(array $outgoing, array $candidates): array
    {
        $jobTitleTemplates = ['related_candidate', 'interview_schedule', 'not_atended_candidate'];

        $info = []; // msgId => [position_id, token, title, candidate_id]
        foreach ($outgoing as $msgId => $msg) {
            $params = $msg['template_params_json'] ?? [];
            if (is_string($params)) {
                $params = json_decode($params, true) ?: [];
            }
            $params = is_array($params) ? $params : [];
            $values = array_values($params);

            $row = ['position_id' => null, 'token' => null, 'title' => null, 'candidate_id' => null];
            foreach ($values as $v) {
                if (! is_string($v)) {
                    continue;
                }
                if (preg_match('/[?&]token=([^&\s]+)/', $v, $m)) {
                    $row['token'] = urldecode($m[1]);
                }
                if (preg_match('#interview-question-answer/(\d+)#', $v, $m)) {
                    $row['position_id'] = (int) $m[1];
                }
            }

            $title = $params['job_title'] ?? (in_array($msg['template_name'] ?? '', $jobTitleTemplates) ? ($values[1] ?? null) : null);
            if (is_string($title) && trim($title) !== '' && strcasecmp(trim($title), 'Not Available') !== 0) {
                $row['title'] = trim($title);
            }

            $key = substr(preg_replace('/\D/', '', (string) ($msg['recipient_number'] ?? '')), -10);
            $row['candidate_id'] = isset($candidates[$key]) ? $candidates[$key]->id : (is_numeric($msg['reference_id'] ?? null) ? (int) $msg['reference_id'] : null);

            $info[$msgId] = $row;
        }

        // 1. tokens
        $tokens = array_filter(array_unique(array_column($info, 'token')));
        $tokenPositions = $tokens ? DB::table('related_candidate_tokens')->whereIn('token', $tokens)->pluck('position_id', 'token')->toArray() : [];

        // 3. job titles (only for messages still without a position)
        $titles = [];
        $candidateIds = [];
        foreach ($info as $row) {
            if (! $row['position_id'] && empty($tokenPositions[$row['token']] ?? null) && $row['title']) {
                $titles[$row['title']] = true;
                if ($row['candidate_id']) {
                    $candidateIds[$row['candidate_id']] = true;
                }
            }
        }

        $pipelinePositions = []; // "candidateId|title" => position_id
        $titlePositions = [];    // "title" => latest position_id
        if ($titles) {
            $titleList = array_keys($titles);
            if ($candidateIds) {
                $rows = DB::table('pipelines')
                    ->join('positions', 'positions.id', '=', 'pipelines.position_id')
                    ->whereIn('pipelines.candidate_id', array_keys($candidateIds))
                    ->whereIn('positions.position_name', $titleList)
                    ->orderBy('pipelines.id')
                    ->get(['pipelines.candidate_id', 'positions.position_name', 'positions.id']);
                foreach ($rows as $r) {
                    $pipelinePositions[$r->candidate_id . '|' . strtolower(trim($r->position_name))] = $r->id;
                }
            }
            foreach (DB::table('positions')->whereIn('position_name', $titleList)->orderBy('id')->get(['id', 'position_name']) as $r) {
                $titlePositions[strtolower(trim($r->position_name))] = $r->id;
            }
        }

        $msgPositionIds = [];
        foreach ($info as $msgId => $row) {
            $pid = $row['position_id'] ?: ($row['token'] ? ($tokenPositions[$row['token']] ?? null) : null);
            if (! $pid && $row['title']) {
                $t = strtolower($row['title']);
                $pid = $pipelinePositions[$row['candidate_id'] . '|' . $t] ?? $titlePositions[$t] ?? null;
            }
            if ($pid) {
                $msgPositionIds[$msgId] = (int) $pid;
            }
        }

        if (! $msgPositionIds) {
            return [];
        }

        $positions = DB::table('positions')
            ->leftJoin('clients', 'clients.id', '=', 'positions.client_id')
            ->whereIn('positions.id', array_unique($msgPositionIds))
            ->get(['positions.id', 'positions.position_name', 'positions.client_id', 'clients.name as client_name', 'positions.city', 'positions.states', 'positions.job_address'])
            ->keyBy('id');

        // positions.city / positions.states hold either a name or an id
        $cityIds = $positions->pluck('city')->filter(fn($v) => is_numeric($v))->unique()->all();
        $stateIds = $positions->pluck('states')->filter(fn($v) => is_numeric($v))->unique()->all();
        $cityNames = $cityIds ? DB::table('cities')->whereIn('id', $cityIds)->pluck('name', 'id')->toArray() : [];
        $stateNames = $stateIds ? DB::table('states')->whereIn('id', $stateIds)->pluck('name', 'id')->toArray() : [];

        $positionInfo = [];
        foreach ($positions as $p) {
            $city = is_numeric($p->city) ? ($cityNames[$p->city] ?? null) : $p->city;
            $state = is_numeric($p->states) ? ($stateNames[$p->states] ?? null) : $p->states;
            $parts = array_values(array_unique(array_filter([trim((string) $city), trim((string) $state)])));
            $location = implode(', ', $parts);
            // job_address is kept for matching only (it often repeats the city)
            $match = trim($location . ' ' . ($p->job_address ?? ''));
            $positionInfo[$p->id] = [
                'position_name' => $p->position_name,
                'client_id' => $p->client_id,
                'client_name' => $p->client_name,
                'location' => $location !== '' ? $location : ($p->job_address ?: null),
                'location_match' => $match,
            ];
        }

        $result = [];
        foreach ($msgPositionIds as $msgId => $pid) {
            if (isset($positionInfo[$pid])) {
                $result[$msgId] = $positionInfo[$pid];
            }
        }

        return $result;
    }

    public function storeWhatsappRemark(Request $request)
    {
        $data = $request->validate([
            'lead_generate_id' => 'required|integer',
            'remark'           => 'required|string|max:1000',
        ]);

        DB::table('lead_remarks')->insert([
            'lead_generate_id'     => $data['lead_generate_id'],
            'wira_call_history_id' => null,
            'user_id'              => auth()->id(),
            'remark'               => trim($data['remark']),
            'lead_type'            => 'whatsapp',
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);

        return response()->json(['status' => true, 'message' => 'Remark saved successfully.']);
    }

    public function whatsappRemarks(Request $request)
    {
        $request->validate([
            'lead_generate_id' => 'required',
        ]);

        $remarks = DB::table('lead_remarks')
            ->leftJoin('users', 'users.id', '=', 'lead_remarks.user_id')
            ->where('lead_remarks.lead_type', 'whatsapp')
            ->where('lead_remarks.lead_generate_id', $request->lead_generate_id)
            ->orderByDesc('lead_remarks.id')
            ->get(['lead_remarks.remark', 'users.name as user_name', 'lead_remarks.created_at'])
            ->map(fn($r) => [
                'remark'     => $r->remark,
                'user_name'  => $r->user_name ?? '—',
                'created_at' => \Carbon\Carbon::parse($r->created_at)->format('d M Y, h:i A'),
            ]);

        return response()->json(['status' => true, 'data' => $remarks]);
    }


    private function getWhatsappMonitoringTemplatesList(): array
    {
        return \Illuminate\Support\Facades\Cache::remember('wm_report_templates_list_v1', 3600, function () {
            $labels = [
                'interview_schedule' => 'Interview Schedule',
                'interview_confirmation_after_hr_call' => 'Interview Confirmation After HR Call',
                'related_candidate' => 'Related Candidate',
                'related_candidate_1' => 'Related Candidate 1',
                'related_candidate_4' => 'Related Candidate 4',
                'not_atended_candidate' => 'Not Attended Candidate',
                'clone_nsdc_1' => 'NSDC 1',
                'nsdc_2' => 'NSDC 2',
                'nsdc_2027' => 'NSDC 2027',
                'shortlisted_candidate' => 'Shortlisted Candidate',
                'pipeline_candidate_infom' => 'Pipeline Candidate Inform',
                'clone_pipeline_stages' => 'Pipeline Stages',
                'clone_clone_pipeline_stages' => 'Pipeline Stages (Clone)',
                'start_hiring' => 'Start Hiring',
                'partner_position' => 'Partner Position',
                'candidate_profile_completion_reminder' => 'Candidate Profile Completion Reminder',
                'candidate-new-opportunity' => 'Candidate New Opportunity',
                'hbdy_v1' => 'Birthday Wish (HBDY v1)',
                'calling_sheet' => 'Calling Sheet',
                'franchise_2' => 'Franchise 2',
                'happiest_resume_enq3' => 'Happiest Resume Enquiry',
                'overdue_payment_reminder' => 'Overdue Payment Reminder',
                'password_reset' => 'Password Reset',
                'temp_bd' => 'Temp BD',
                'temp_bd_new' => 'Temp BD New',
                'backend_daily_team_report' => 'Backend Daily Team Report',
                'frontend_daily_team_report' => 'Frontend Daily Team Report',
                'jalert1' => 'Job Alert 1',
                'jalert3' => 'Job Alert 3',
                'update' => 'Update',
            ];

            $templates = $labels;

            // Live Meta approved templates via White Force Manager API
            try {
                $wa = new \App\Services\WfWhatsapp();
                $after = null;
                for ($p = 0; $p < 5; $p++) {
                    $q = ['fields' => 'name,status', 'limit' => 100];
                    if ($after) {
                        $q['after'] = $after;
                    }
                    $res = $wa->templates($q);
                    if (empty($res['ok'])) {
                        break;
                    }
                    $list = $res['data']['data'] ?? $res['data']['templates'] ?? [];
                    if (!is_array($list) || empty($list)) {
                        break;
                    }
                    foreach ($list as $tpl) {
                        $name = trim((string) ($tpl['name'] ?? ''));
                        $status = strtoupper((string) ($tpl['status'] ?? ''));
                        if ($name === '' || $name === 'hello_world' || ($status !== '' && $status !== 'APPROVED')) {
                            continue;
                        }
                        if (!isset($templates[$name])) {
                            $templates[$name] = ucwords(str_replace(['_', '-'], ' ', $name));
                        }
                    }
                    $after = $res['data']['paging']['cursors']['after'] ?? null;
                    if (!$after || !isset($res['data']['paging']['next'])) {
                        break;
                    }
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('WM template list Meta fetch failed: ' . $e->getMessage());
            }

            // Distinct templates logged locally in whatsapp_pipeline_logs
            try {
                $dbNames = \App\Models\WhatsappPipelineLog::query()
                    ->whereNotNull('template_name')
                    ->where('template_name', '!=', '')
                    ->distinct()
                    ->pluck('template_name');
                foreach ($dbNames as $dbName) {
                    $name = trim((string) $dbName);
                    if ($name !== '' && !isset($templates[$name])) {
                        $templates[$name] = ucwords(str_replace(['_', '-'], ' ', $name));
                    }
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('WM template list DB fetch failed: ' . $e->getMessage());
            }

            asort($templates, SORT_NATURAL | SORT_FLAG_CASE);
            return $templates;
        });
    }

    public function whatsappMonitoringMetrics(Request $request)
    {
        // Client / location are not known to the tracking API: count from the locally filtered list
        if ($request->filled('client_id') || $request->filled('location')) {
            $metricsRequest = $request->duplicate(array_merge($request->query(), ['status' => null, 'page' => null]));
            $items = $this->whatsappReportData($metricsRequest)['reportItemsAll'];

            $metrics = ['sent' => 0, 'delivered' => 0, 'read' => 0, 'replied' => 0, 'failed' => 0];
            foreach ($items as $item) {
                if (isset($metrics[$item['api_status']]) && $item['api_status'] !== 'replied') {
                    $metrics[$item['api_status']]++;
                }
                if ($item['status'] === 'replied') {
                    $metrics['replied']++;
                }
            }

            return response()->json(['success' => true, 'metrics' => $metrics]);
        }

        $url = env('WHATSAPP_TRACKING_URL', 'https://wfadmanager.astro-buddy.in');
        $apiKey = env('WHATSAPP_TRACKING_API_KEY');
        $sourceApp = env('WHATSAPP_TRACKING_SOURCE_APP', 'ats');

        $currentUser = Auth::user();
        $isAdmin = ($currentUser->role === 'admin');
        $softwareCategory = $currentUser->software_category ?? 'onrole';

        // Retrieve all user IDs in the current software category
        $categoryUserIds = User::where('software_category', $softwareCategory)->pluck('id')->map('strval')->toArray();

        $descendants = [];
        $allowedRecruiterIds = [];
        if (! $isAdmin) {
            $descendants = $currentUser->descendantIds();
            $myTeamIds = array_merge([$currentUser->id], $descendants);
            $myTeamIds = array_map('strval', $myTeamIds);
            $allowedRecruiterIds = array_intersect($myTeamIds, $categoryUserIds);
        } else {
            $allowedRecruiterIds = $categoryUserIds;
        }

        // Parent-Child select validation and allowed scope filtering
        $selectedRecruiter = null;
        if ($isAdmin) {
            if ($request->filled('child_id') && $request->child_id > 0) {
                $selectedRecruiter = (string) $request->child_id;
            } elseif ($request->filled('parent_id')) {
                $parent = User::find($request->parent_id);
                if ($parent) {
                    $descendants = $parent->descendantIds();
                    $allowedIds = array_merge([$parent->id], $descendants);
                    $allowedIds = array_map('strval', $allowedIds);
                    $allowedRecruiterIds = array_intersect($allowedIds, $categoryUserIds);
                }
            }
        } else {
            // Manager or Recruiter security check
            if ($request->filled('child_id') && $request->child_id > 0) {
                if (in_array((string) $request->child_id, $allowedRecruiterIds)) {
                    $selectedRecruiter = (string) $request->child_id;
                }
            } elseif ($request->filled('parent_id')) {
                if (in_array((string) $request->parent_id, $allowedRecruiterIds)) {
                    $parent = User::find($request->parent_id);
                    if ($parent) {
                        $pDescendants = $parent->descendantIds();
                        $allowedIds = array_merge([$parent->id], $pDescendants);
                        $allowedIds = array_intersect($allowedIds, $myTeamIds);
                        $allowedRecruiterIds = array_intersect($allowedIds, $categoryUserIds);
                        $allowedRecruiterIds = array_map('strval', array_values($allowedRecruiterIds));
                    }
                }
            } else {
                if (empty($descendants)) {
                    $selectedRecruiter = (string) $currentUser->id;
                }
            }
        }

        // Build base parameters for querying the metrics locally
        $baseParams = [
            'source_app' => $sourceApp,
        ];

        if ($request->filled('template_name')) {
            $baseParams['template_name'] = $request->template_name;
        }

        if ($request->filled('recipient_number')) {
            $baseParams['recipient_number'] = preg_replace('/\D/', '', $request->recipient_number);
        }

        if ($request->filled('date_from')) {
            $baseParams['date_from'] = Carbon::parse($request->date_from)->startOfDay()->toIso8601String();
        }

        if ($request->filled('date_to')) {
            $baseParams['date_to'] = Carbon::parse($request->date_to)->endOfDay()->toIso8601String();
        }

        // Cache metrics for 10 seconds to speed up rendering
        $cacheKey = 'whatsapp_metrics_json_' . md5(json_encode($baseParams) . '_' . $selectedRecruiter . '_' . json_encode($allowedRecruiterIds) . '_' . json_encode($categoryUserIds));

        $counts = Cache::remember($cacheKey, 10, function () use ($url, $apiKey, $baseParams, $selectedRecruiter, $allowedRecruiterIds, $categoryUserIds, $request) {
            $statuses = ['sent', 'delivered', 'read', 'failed'];

            $metrics = [
                'sent' => 0,
                'delivered' => 0,
                'read' => 0,
                'replied' => 0,
                'failed' => 0,
            ];

            try {
                $targetUserIds = [];

                if ($selectedRecruiter !== null) {
                    // Single child recruiter selected
                    $targetUserIds = [$selectedRecruiter];
                } elseif ($request->filled('parent_id') && $request->parent_id > 0) {
                    // Parent Manager selected: extract parent + ALL child recruiter IDs belonging to this parent
                    $parent = User::find($request->parent_id);
                    if ($parent) {
                        $pDescendants = $parent->descendantIds();
                        $pTeam = array_merge([$parent->id], $pDescendants);
                        $pTeam = array_map('strval', $pTeam);
                        $targetUserIds = array_values(array_intersect($pTeam, $categoryUserIds));
                    }
                } elseif (! empty($allowedRecruiterIds) && count($allowedRecruiterIds) < count($categoryUserIds)) {
                    // Non-admin Manager viewing their own team
                    $targetUserIds = array_values($allowedRecruiterIds);
                }

                if (! empty($targetUserIds)) {
                    // Query each child/team member ID concurrently in parallel HTTP pool
                    $responses = \Illuminate\Support\Facades\Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($url, $apiKey, $baseParams, $targetUserIds, $statuses) {
                        foreach ($targetUserIds as $uid) {
                            foreach ($statuses as $status) {
                                $params = array_merge($baseParams, [
                                    'direction' => 'outgoing',
                                    'limit' => 1,
                                    'status' => $status,
                                    'source_user_id' => (string) $uid,
                                ]);
                                $pool->as("{$status}_{$uid}")->withHeaders([
                                    'x-internal-api-key' => $apiKey,
                                ])->get("{$url}/api/whatsapp/external/messages", $params);
                            }

                            $replyParams = array_merge($baseParams, [
                                'direction' => 'incoming',
                                'limit' => 1,
                                'source_user_id' => (string) $uid,
                            ]);
                            $pool->as("replied_{$uid}")->withHeaders([
                                'x-internal-api-key' => $apiKey,
                            ])->get("{$url}/api/whatsapp/external/messages", $replyParams);
                        }
                    });

                    foreach ($responses as $key => $res) {
                        if ($res instanceof \Illuminate\Http\Client\Response && $res->successful()) {
                            $parts = explode('_', $key);
                            $statusName = $parts[0];
                            if (isset($metrics[$statusName])) {
                                $metrics[$statusName] += $res->json()['total'] ?? 0;
                            }
                        }
                    }
                } else {
                    // Fast overall system view (5 requests total, ~100ms)
                    $responses = \Illuminate\Support\Facades\Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($url, $apiKey, $baseParams, $statuses) {
                        foreach ($statuses as $status) {
                            $params = array_merge($baseParams, [
                                'direction' => 'outgoing',
                                'limit' => 1,
                                'status' => $status,
                            ]);
                            $pool->as($status)->withHeaders([
                                'x-internal-api-key' => $apiKey,
                            ])->get("{$url}/api/whatsapp/external/messages", $params);
                        }

                        $replyParams = array_merge($baseParams, [
                            'direction' => 'incoming',
                            'limit' => 1,
                        ]);
                        $pool->as('replied')->withHeaders([
                            'x-internal-api-key' => $apiKey,
                        ])->get("{$url}/api/whatsapp/external/messages", $replyParams);
                    });

                    foreach ($responses as $key => $res) {
                        if ($res instanceof \Illuminate\Http\Client\Response && $res->successful()) {
                            $metrics[$key] = $res->json()['total'] ?? 0;
                        }
                    }
                }
            } catch (\Throwable $e) {
                \Log::error('WhatsApp Metrics Exception: ' . $e->getMessage());
            }

            return $metrics;
        });

        return response()->json([
            'success' => true,
            'metrics' => $counts,
        ]);
    }

    public function whatsappConversationTimeline($phone, Request $request)
    {

        $url = env('WHATSAPP_TRACKING_URL', env('WHATSAPP_TRACK_BASE_URL', 'https://wfadmanager.astro-buddy.in'));
        $apiKey = env('WHATSAPP_TRACKING_API_KEY', env('WHATSAPP_TRACK_API_KEY', 'whiteforceadmanager2026garg18'));
        $sourceApp = env('WHATSAPP_TRACKING_SOURCE_APP', env('WHATSAPP_SOURCE_APP', 'ats'));

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'x-internal-api-key' => $apiKey,
            ])->get("{$url}/api/whatsapp/external/conversation/{$phone}", [
                'source_app' => $sourceApp,
            ]);

            return response()->json($response->json(), $response->status());
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch conversation: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show the main search/filter page for the Not Interested Calling Report.
     */
    /**
     * Show the main search/filter page for the Not Interested Calling Report.
     */
    public function notInterestedCallingReport()
    {
        $userCategory = auth()->user()->software_category ?? 'onrole';
        $oneWeekAgo = \Carbon\Carbon::now()->subDays(7)->endOfDay();

        // Get unique company names from calling_sheets matching the user's category and 1 week or older
        $companies = Sheet::distinct()
            ->where('software_category', $userCategory)
            ->where('created_at', '<=', $oneWeekAgo)
            ->whereNotNull('company_name')
            ->orderBy('company_name')
            ->pluck('company_name')
            ->toArray();

        // Get unique positions from calling_sheets matching the user's category and 1 week or older
        $positions = Sheet::distinct()
            ->where('software_category', $userCategory)
            ->where('created_at', '<=', $oneWeekAgo)
            ->whereNotNull('position')
            ->orderBy('position')
            ->pluck('position')
            ->toArray();

        // Get actual active Positions matching user's category for the bulk WhatsApp Position dropdown
        $positionsList = Position::where('software_category', $userCategory)
            ->orderBy('position_Name')
            ->get();

        return view('reports.not_interested_calling_report', compact('companies', 'positions', 'positionsList'));
    }

    /**
     * Return the filtered candidates list data via AJAX.
     */
    public function notInterestedCallingReportData(Request $request)
    {
        $userCategory = auth()->user()->software_category ?? 'onrole';

        // Enforce 1 week old limit (data must be created/uploaded at least 7 days ago)
        $oneWeekAgo = \Carbon\Carbon::now()->subDays(7)->endOfDay();

        // Exclude candidates who have already been reapproached
        $reapproachedIds = \DB::table('calling_reapproaches')->pluck('calling_sheet_id')->toArray();

        // Filter out any candidates whose status is exactly "Interested"
        // and restrict candidate list to the logged-in user's category and 1 week or older
        $query = Sheet::with('GetUser')
            ->where('software_category', $userCategory)
            ->whereNotIn('id', $reapproachedIds)
            ->where('created_at', '<=', $oneWeekAgo)
            ->where(function ($q) {
                $q->whereNotIn('status', ['Interested', 'interested', 'intrested', 'Intrested'])
                    ->orWhereNull('status');
            });

        // Apply remaining drop-down filters dynamically
        if ($request->filled('company_name')) {
            $query->where('company_name', $request->company_name);
        }
        if ($request->filled('position')) {
            $query->where('position', $request->position);
        }

        $candidates = $query->orderBy('id', 'desc')->get();
        $total = $candidates->count();

        return view('reports.not_interested_calling_report_data', compact('candidates', 'total'));
    }

    /**
     * Bulk WhatsApp sender action using Wati templates.
     */
    public function sendBulkWhatsappReport(Request $request)
    {
        $request->validate([
            'candidate_ids' => 'required|array',
            'position_id' => 'required|integer',
        ]);

        $position = Position::find($request->position_id);
        if (!$position) {
            return response()->json(['status' => false, 'message' => 'Selected position not found.'], 404);
        }

        $candidates = Sheet::whereIn('id', $request->candidate_ids)->get();
        if ($candidates->isEmpty()) {
            return response()->json(['status' => false, 'message' => 'No selected candidates found.'], 404);
        }

        $authToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJhZjRiODYyMi1mYTlhLTQ5ZTEtOTBhMy1lNmYyMGM4YTVhNDEiLCJ1bmlxdWVfbmFtZSI6InN1cHBvcnRAYXN0cm8tYnVkZHkuY29tIiwibmFtZWlkIjoic3VwcG9ydEBhc3Ryby1idWRkeS5jb20iLCJlbWFpbCI6InN1cHBvcnRAYXN0cm8tYnVkZHkuY29tIiwiYXV0aF90aW1lIjoiMDUvMDUvMjAyNSAxMjo1MTozNyIsInRlbmFudF9pZCI6IjQzMzk1OCIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.Nji5FGoql7CeQICd5ZSLzgougafxuMr44iKicEqZNuk';
        $successCount = 0;

        foreach ($candidates as $cand) {
            if (!$cand->mobile) continue;

            $contact = preg_replace('/\D/', '', $cand->mobile);
            if (strlen($contact) == 10) {
                $whatsappNumber = '91' . $contact;
            } elseif (strlen($contact) == 12 && str_starts_with($contact, '91')) {
                $whatsappNumber = $contact;
            } else {
                continue;
            }

            $postData = [
                "template_name" => "calling_sheet",
                "broadcast_name" => "calling_sheet_bulk",
                "parameters" => [
                    ["name" => "candidate_name", "value" => $cand->candidate_name ?? 'Sir/Madam'],
                    ["name" => "position_name", "value" => $position->position_Name ?? 'N/A'],
                    ["name" => "location", "value" => $position->locations ?? 'N/A'],
                    ["name" => "experience", "value" => ($position->min_year_exp . ' - ' . $position->max_year_exp . ' Years')],
                    ["name" => "company_name", "value" => $position->clientname ?? 'N/A']
                ]
            ];

            $apiUrl = "https://live-mt-server.wati.io/433958/api/v2/sendTemplateMessage?whatsappNumber={$whatsappNumber}";

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($postData),
                CURLOPT_HTTPHEADER => [
                    "Authorization: Bearer {$authToken}",
                    "Content-Type: application/json"
                ],
            ]);

            $apiResponse = curl_exec($curl);
            curl_close($curl);

            // Log response in WatiResponse table
            \App\Models\WatiResponse::create([
                'name' => $cand->candidate_name ?? '-',
                'contact' => $whatsappNumber,
                'position_id' => $position->id,
                'candidate_id' => 0, // from calling_sheets
                'response' => $apiResponse,
                'sender_name' => auth()->user()->name ?? 'System'
            ]);

            $successCount++;
        }

        return response()->json([
            'status' => true,
            'message' => "WhatsApp messages successfully initiated for {$successCount} candidates."
        ]);
    }

    /**
     * Candidate Reapproach action handler.
     */
    public function reapproachCandidate(Request $request)
    {
        $request->validate([
            'calling_sheet_id' => 'required|integer',
            'status' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        $sheet = Sheet::find($request->calling_sheet_id);
        if (!$sheet) {
            return response()->json(['status' => false, 'message' => 'Candidate not found.'], 404);
        }

        // Save reapproach record
        \App\Models\CallingReapproach::create([
            'calling_sheet_id' => $sheet->id,
            'candidate_name' => $sheet->candidate_name,
            'mobile' => $sheet->mobile,
            'category' => $sheet->software_category,
            'company_name' => $sheet->company_name,
            'position' => $sheet->position,
            'reapproached_by' => auth()->id(),
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Candidate successfully reapproached and moved from the list.'
        ]);
    }

    /**
     * Show personal reapproached list for the recruiter.
     */
    public function myReapproaches()
    {
        $reapproaches = \App\Models\CallingReapproach::where('reapproached_by', auth()->id())
            ->orderBy('id', 'desc')
            ->get();
        return view('reports.my_reapproaches', compact('reapproaches'));
    }

    /**
     * Update existing reapproach record status.
     */
    public function updateReapproachStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'status' => 'required|string',
            'remarks' => 'nullable|string',
        ]);

        $reapproach = \App\Models\CallingReapproach::where('id', $request->id)
            ->where('reapproached_by', auth()->id())
            ->first();

        if (!$reapproach) {
            return response()->json(['status' => false, 'message' => 'Reapproach record not found.'], 404);
        }

        $reapproach->update([
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Reapproach status updated successfully.'
        ]);
    }

    /**
     * Show team reapproach report filter base page.
     */
    public function reapproachReport()
    {
        $allParents = getAllParentRollWise();
        $startDate = \Carbon\Carbon::now()->subDays(7)->format('Y-m-d');
        $endDate = \Carbon\Carbon::now()->format('Y-m-d');
        return view('reports.reapproach_report', compact('allParents', 'startDate', 'endDate'));
    }

    /**
     * Return team reapproach report data grid via AJAX (candidate-level detail).
     */
    public function reapproachReportData(Request $request)
    {
        $startDate = $request->start_date ? $request->start_date : \Carbon\Carbon::now()->subDays(7)->format('Y-m-d');
        $endDate   = $request->end_date   ? $request->end_date   : \Carbon\Carbon::now()->format('Y-m-d');

        $manager_id  = $request->parent_id;
        $recruiter_id = $request->recruiter_id; // specific child recruiter

        // Build user ID scope from parent selection
        $user_ids = [];
        if ($manager_id && $manager_id != '0') {
            $parent = User::find($manager_id);
            if ($parent) {
                $children = User::where('parent_id', $manager_id)
                    ->where('software_category', auth()->user()->software_category)
                    ->pluck('id')->toArray();
                array_unshift($children, (int) $manager_id);
                $user_ids = $children;
            }
        } else {
            $user_ids = User::where('software_category', auth()->user()->software_category)
                ->pluck('id')->toArray();
        }

        // If specific recruiter selected, narrow to just them
        if ($recruiter_id && $recruiter_id != '0' && in_array((int)$recruiter_id, $user_ids)) {
            $user_ids = [(int)$recruiter_id];
        }

        // Candidate-level detail query
        $records = \App\Models\CallingReapproach::with('GetUser')
            ->whereIn('reapproached_by', $user_ids)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reports.reapproach_report_data', compact('records'));
    }
}
