<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

use App\Http\Controllers\CommonController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\TimesjobController;
use App\Jobs\adzunaIndia_Job;
use App\Jobs\adzunaUSA_job;
use App\Jobs\bebee_Job;
use App\Jobs\builtin_Job;
use App\Jobs\careerjet_Job;
use App\Jobs\Canada_job;
use App\Jobs\cari_Job;
use App\Jobs\carrierblissJob;
use App\Jobs\clickIndiaJob;
use App\Jobs\cvLibrary_Job;
use App\Jobs\drJob_job;
use App\Jobs\easyhire_Job;
use App\Jobs\econ_Job;
use App\Jobs\eluta_Job;
use App\Jobs\facebookJob;
use App\Jobs\indeedJob;
use App\Jobs\jazzhr_Job;
use App\Jobs\jobgrinJob;
use App\Jobs\jobinventory_Job;
use App\Jobs\jobisite_Job;
use App\Jobs\jobisjob_Job;
use App\Jobs\jobrapidoJob;
use App\Jobs\jobsoraJob;
use App\Jobs\jobswype_Job;
use App\Jobs\jobvertise_job;
use App\Jobs\jobvertise_national_Job;
use App\Jobs\joobleJob;
use App\Jobs\joraJob;
use App\Jobs\juju_Job;
use App\Jobs\learn4good;
use App\Jobs\linkedinAts_Job;
use App\Jobs\linkedinJob;
use App\Jobs\monsterJob;
use App\Jobs\myJobHelper_Job;
use App\Jobs\naukriJob;
use App\Jobs\postJobFree_Job;
use App\Jobs\reedJob;
use App\Jobs\sercanto_Job;
use App\Jobs\shineJob;
use App\Jobs\talentJob;
use App\Jobs\tanqeeb_UAE_Job;
use App\Jobs\theIndiaJob;
use App\Jobs\timesAscent_Job;
use App\Jobs\timesjob_Job;
use App\Jobs\whatsJob;
use App\Jobs\whatsUSA_job;
use App\Jobs\workcircle_Job;
use App\Jobs\ziprecruiter_USA_Job;
use App\Models\Candidate;
use App\Models\CandidateResponse;
use App\Models\CanadaJob;
use App\Models\Cities;
use App\Models\Client;
use App\Models\Industry;
use App\Models\ClientAllotment;
use App\Models\Country;
use App\Models\InterviewQuestions;
use App\Models\JobDescription;
use App\Models\JobPostedTo;
use App\Models\JobPostingModel;
use App\Models\JobsToClickIndia;
use App\Models\Jobstonoukri;
use App\Models\Jobs_to_google;
use App\Models\Jobs_to_timesjobs;
use App\Models\Job_to_facebooks;
use App\Models\Jora;
use App\Models\MonsterPostedJob;
use App\Models\NewMonsterFieldArea;
use App\Models\NewShineEducationStream;
use App\Models\Pipeline;
use App\Models\Portalresponse;
use App\Models\Position;
use App\Models\Shareposition;
use App\Models\Shine;
use App\Models\Stage;
use App\Models\State;
use App\Models\User;
use App\Models\Ziprecruiter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use App\Models\JobGrin;
use App\Models\RelatedCandidateToken;
use App\Models\RelatedCandidateWatiReport;
use App\Services\PositionNotifier;
use App\Models\WiraCallHistory;
use Illuminate\Support\Facades\DB;

class PositionController extends Controller
{

    public function index(Request $request)
    {
        $requestFor = $request->show ?? 0;
        $totalPortal = 45;
        $page        = $request->page ?? 1;
        $cat         = $request->category ?? '';
        $month       = $request->month ?? '';
        $location    = $request->location ?? '';

        $authUser  = auth()->user();
        $isPartner = $authUser->software_category === 'partner';


        $users = $isPartner
            ? collect()
            : User::select('id', 'name')
            ->where('software_category', $authUser->software_category)
            ->whereIn('id', getAllChildrenIds($authUser->id))
            ->get();


        $query = Position::with([
            'client:id,name,image',
            'findUserData:id,name,parent_id',
        ])
            ->withCount([
                'portalResponses as success_count' => fn($q) => $q->where('is_success', 1),
                'portalResponses as failed_count'  => fn($q) => $q->where('is_success', 0),
                'interviewQuestions',
                'pipelineRemarks',
            ])
            ->where('is_active', 1)
            ->where('is_hold', 0)
            ->orderBy('id', 'DESC');


        if ($isPartner) {
            $allocatedPositionIds = DB::table('franchise_allocations')
                ->where('user_id', $authUser->id)
                ->where('data_type', 'position')
                ->pluck('data_id');

            $query->whereIn('id', $allocatedPositionIds);
        } else {
            $query->where('software_category', $authUser->software_category);
        }

        // ─── Filters ──────────────────────────────────────────────────────
        if ($request->id) {
            $query->where('client_id', $request->id);
        }

        if ($cat === 'IT') {
            $query->where('industry', 'IT-Software / Software Services');
        } elseif ($cat === 'Non-IT') {
            $query->where('industry', '!=', 'IT-Software / Software Services');
        }

        $citys = Cache::remember('city_all', 86400, fn() => Cities::all());
        if ($location) {
            $query->where('states', $location);
            $stateId = State::where('name', $location)->value('id');
            $citys = Cities::where('state_id', $stateId)->get();
        }

        if ($request->city) {
            $query->where('city', $request->city);
        }



        if ($request->date_range) {
            [$startDate, $endDate] = array_map('trim', explode('-', $request->date_range));
            $startDate = Carbon::createFromFormat('d/m/Y', $startDate)->startOfDay();
            $endDate   = Carbon::createFromFormat('d/m/Y', $endDate)->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        // ─── Show filter (shared/created-by) ─────────────────────────────
        if ($requestFor === 'shared-by-me') {
            $ids = Shareposition::where('sharebyid', $authUser->id)->pluck('positionId');
            $query->whereIn('id', $ids);
        } elseif ($requestFor === 'shared-with-me') {
            $ids = Shareposition::where('sharetoId', $authUser->id)->pluck('positionId');
            $query->whereIn('id', $ids);
        } else {
            if (!$isPartner && $authUser->role !== 'admin') {
                if (!empty($request->user)) {
                    $teamIds = [(int) $request->user];
                } elseif ($authUser->role === 'assistant_manager') {
                    $manager = getParent($authUser->id, 1);
                    $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
                } elseif ($authUser->role === 'talent_acquisition') {
                    $manager = getParent($authUser->id, 2);
                    $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
                } elseif ($authUser->role === 'manager') {
                    $teamIds = array_unique([$authUser->parent->id, $authUser->id, ...$authUser->descendantIds()]);
                } else {
                    $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
                }
                $query->whereIn('created_by', $teamIds);
            } else {
                $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
            }

            if (!$isPartner && $requestFor === 'created-by-me') {
                $query->where('created_by', $authUser->id);
            }
        }


        $baseQuery  = clone $query;
        $itCount    = (clone $baseQuery)->where('industry', 'IT-Software / Software Services')->count();
        $nonItCount = (clone $baseQuery)->where('industry', '!=', 'IT-Software / Software Services')->count();

        $positions = $query->paginate(10);


        // ─── Msg / Email counts ───────────────────────────────────────────

        $msgCount = RelatedCandidateWatiReport::where('sender_id', $authUser->id)
            ->where('is_send_whatsaap', 1)
            ->select('position_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('position_id')
            ->pluck('cnt', 'position_id');

        $emailCount = RelatedCandidateToken::where('mail_send_by_id', $authUser->id)
            ->where('mail_status', 'success')
            ->select('position_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('position_id')
            ->pluck('cnt', 'position_id');

        $wiraCount = WiraCallHistory::where('user_id', $authUser->id)
            ->where('software_category', $authUser->software_category)
            ->select('position_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('position_id')
            ->pluck('cnt', 'position_id');

        // Detail logs (modal ke liye)
        $msgLogs = RelatedCandidateWatiReport::with('candidate')
            ->where('sender_id', $authUser->id)
            ->where('is_send_whatsaap', 1)
            ->get()
            ->groupBy('position_id');

        $emailLogs = RelatedCandidateToken::where('mail_send_by_id', $authUser->id)
            ->where('mail_status', 'success')
            ->get()
            ->groupBy('position_id');

        $wiraLogs = WiraCallHistory::where('user_id', $authUser->id)
            ->where('software_category', $authUser->software_category)
            ->get()
            ->groupBy('position_id');

        // Pipeline count:  logged-in user

        $myPipelineCount = DB::table('pipelines')
            ->whereIn('created_by', $teamIds)
            ->whereIn('position_id', $positions->pluck('id'))
            ->select('position_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('position_id')
            ->pluck('cnt', 'position_id');

        $allottedCounts = DB::table('franchise_allocations')
            ->where('data_type', 'position')
            ->whereIn('data_id', $positions->pluck('id'))
            ->select('data_id', DB::raw('COUNT(DISTINCT user_id) as total'))
            ->groupBy('data_id')
            ->pluck('total', 'data_id');

        // ─── Locations — cache karo ───────────────────────────────────────
        $locations = Cache::remember('states_all', 86400, fn() => State::all());

        // ─── View ─────────────────────────────────────────────────────────
        $data = [
            'users'     => $users,
            'Positions' => $positions,
        ];

        $isSenior = $this->isSeniorUser($authUser);

        if ($isPartner || $authUser->software_category === 'franchise-onrole') {
            return view('partner.pages.position.PositionList', array_merge(
                $data,
                compact(
                    'nonItCount',
                    'citys',
                    'itCount',
                    'locations',
                    'totalPortal',
                    'requestFor',
                    'cat',
                    'month',
                    'location',
                    'positions',
                    'msgCount',
                    'emailCount',
                    'wiraCount',
                    'msgLogs',
                    'emailLogs',
                    'wiraLogs',
                    'allottedCounts',
                    'myPipelineCount',
                    'isSenior'
                )
            ));
        }

        return view('pages.position.PositionList', array_merge($data, [
            'totalPortal' => $totalPortal,
            'requestFor'  => $requestFor,
        ]));
    }

    // public function index(Request $request)
    // {
    //     $requestFor = $request->show ?? 0;
    //     $totalPortal = 45;
    //     $page        = $request->page ?? 1;
    //     $cat         = $request->category ?? '';
    //     $month       = $request->month ?? '';
    //     $location    = $request->location ?? '';

    //     $authUser  = auth()->user();
    //     $isPartner = $authUser->software_category === 'partner';


    //     $users = $isPartner
    //         ? collect()
    //         : User::select('id', 'name')
    //         ->where('software_category', $authUser->software_category)
    //         ->whereIn('id', getAllChildrenIds($authUser->id))
    //         ->get();


    //     $query = Position::with([
    //         'client:id,name,image',
    //         'findUserData:id,name,parent_id',
    //     ])
    //         ->withCount([
    //             'portalResponses as success_count' => fn($q) => $q->where('is_success', 1),
    //             'portalResponses as failed_count'  => fn($q) => $q->where('is_success', 0),
    //             'interviewQuestions',
    //             'pipelineRemarks',
    //         ])
    //         ->where('is_active', 1)
    //         ->where('is_hold', 0)
    //         ->orderBy('id', 'DESC');


    //     if ($isPartner) {
    //         $allocatedPositionIds = DB::table('franchise_allocations')
    //             ->where('user_id', $authUser->id)
    //             ->where('data_type', 'position')
    //             ->pluck('data_id');

    //         $query->whereIn('id', $allocatedPositionIds);
    //     } else {
    //         $query->where('software_category', $authUser->software_category);
    //     }

    //     // ─── Filters ──────────────────────────────────────────────────────
    //     if ($request->id) {
    //         $query->where('client_id', $request->id);
    //     }

    //     if ($cat === 'IT') {
    //         $query->where('industry', 'IT-Software / Software Services');
    //     } elseif ($cat === 'Non-IT') {
    //         $query->where('industry', '!=', 'IT-Software / Software Services');
    //     }

    //     $citys = Cache::remember('city_all', 86400, fn() => Cities::all());
    //     if ($location) {
    //         $query->where('states', $location);
    //         $stateId = State::where('name', $location)->value('id');
    //         $citys = Cities::where('state_id', $stateId)->get();
    //     }

    //     if ($request->city) {
    //         $query->where('city', $request->city);
    //     }



    //     if ($request->date_range) {
    //         [$startDate, $endDate] = array_map('trim', explode('-', $request->date_range));
    //         $startDate = Carbon::createFromFormat('d/m/Y', $startDate)->startOfDay();
    //         $endDate   = Carbon::createFromFormat('d/m/Y', $endDate)->endOfDay();
    //         $query->whereBetween('created_at', [$startDate, $endDate]);
    //     }

    //     // ─── Show filter (shared/created-by) ─────────────────────────────
    //     // ─── Team IDs (role-wise) —  ──────────────────
    //     $teamIds = null; // null

    //     if ($isPartner) {
    //         $teamIds = [$authUser->id];
    //     } elseif ($authUser->role !== 'admin') {
    //         if (!empty($request->user)) {
    //             $teamIds = [(int) $request->user];
    //         } else {
    //             $base = match ($authUser->role) {
    //                 'assistant_manager'  => getParent($authUser->id, 1),
    //                 'talent_acquisition' => getParent($authUser->id, 2),
    //                 default              => $authUser,
    //             };
    //             $base = $base ?: $authUser; // parent na mile to crash na ho
    //             $withParent = in_array($authUser->role, ['assistant_manager', 'talent_acquisition', 'manager'], true);
    //             $teamIds = array_values(array_unique(array_filter([
    //                 $withParent ? $base->parent?->id : null,
    //                 $base->id,
    //                 ...$base->descendantIds(),
    //             ])));
    //         }
    //     }

    //     // ─── Show filter (shared/created-by) ─────────────────────────────
    //     if ($requestFor === 'shared-by-me') {
    //         $ids = Shareposition::where('sharebyid', $authUser->id)->pluck('positionId');
    //         $query->whereIn('id', $ids);
    //     } elseif ($requestFor === 'shared-with-me') {
    //         $ids = Shareposition::where('sharetoId', $authUser->id)->pluck('positionId');
    //         $query->whereIn('id', $ids);
    //     } else {
    //         if (!$isPartner && $teamIds !== null) {
    //             $query->whereIn('created_by', $teamIds);
    //         }

    //         if (!$isPartner && $requestFor === 'created-by-me') {
    //             $query->where('created_by', $authUser->id);
    //         }
    //     }
    //     $baseQuery  = clone $query;
    //     $itCount    = (clone $baseQuery)->where('industry', 'IT-Software / Software Services')->count();
    //     $nonItCount = (clone $baseQuery)->where('industry', '!=', 'IT-Software / Software Services')->count();

    //     $positions = $query->paginate(10);


    //     // ─── Msg / Email counts ───────────────────────────────────────────

    //     $msgCount = RelatedCandidateWatiReport::where('sender_id', $authUser->id)
    //         ->where('is_send_whatsaap', 1)
    //         ->select('position_id', DB::raw('COUNT(*) as cnt'))
    //         ->groupBy('position_id')
    //         ->pluck('cnt', 'position_id');

    //     $emailCount = RelatedCandidateToken::where('mail_send_by_id', $authUser->id)
    //         ->where('mail_status', 'success')
    //         ->select('position_id', DB::raw('COUNT(*) as cnt'))
    //         ->groupBy('position_id')
    //         ->pluck('cnt', 'position_id');

    //     $wiraCount = WiraCallHistory::where('user_id', $authUser->id)
    //         ->where('software_category', $authUser->software_category)
    //         ->select('position_id', DB::raw('COUNT(*) as cnt'))
    //         ->groupBy('position_id')
    //         ->pluck('cnt', 'position_id');

    //     // Detail logs (modal ke liye)
    //     $msgLogs = RelatedCandidateWatiReport::with('candidate')
    //         ->where('sender_id', $authUser->id)
    //         ->where('is_send_whatsaap', 1)
    //         ->get()
    //         ->groupBy('position_id');

    //     $emailLogs = RelatedCandidateToken::where('mail_send_by_id', $authUser->id)
    //         ->where('mail_status', 'success')
    //         ->get()
    //         ->groupBy('position_id');

    //     $wiraLogs = WiraCallHistory::where('user_id', $authUser->id)
    //         ->where('software_category', $authUser->software_category)
    //         ->get()
    //         ->groupBy('position_id');

    //     // Pipeline count:  logged-in user

    //     $myPipelineCount = DB::table('pipelines')
    //         ->when($teamIds !== null, fn($q) => $q->whereIn('created_by', $teamIds))
    //         ->whereIn('position_id', $positions->pluck('id'))
    //         ->select('position_id', DB::raw('COUNT(*) as cnt'))
    //         ->groupBy('position_id')
    //         ->pluck('cnt', 'position_id');

    //     $allottedCounts = DB::table('franchise_allocations')
    //         ->where('data_type', 'position')
    //         ->whereIn('data_id', $positions->pluck('id'))
    //         ->select('data_id', DB::raw('COUNT(DISTINCT user_id) as total'))
    //         ->groupBy('data_id')
    //         ->pluck('total', 'data_id');

    //     // ─── Locations — cache karo ───────────────────────────────────────
    //     $locations = Cache::remember('states_all', 86400, fn() => State::all());

    //     // ─── View ─────────────────────────────────────────────────────────
    //     $data = [
    //         'users'     => $users,
    //         'Positions' => $positions,
    //     ];

    //     $isSenior = $this->isSeniorUser($authUser);

    //     if ($isPartner || $authUser->software_category === 'franchise-onrole') {
    //         return view('partner.pages.position.PositionList', array_merge(
    //             $data,
    //             compact(
    //                 'nonItCount',
    //                 'citys',
    //                 'itCount',
    //                 'locations',
    //                 'totalPortal',
    //                 'requestFor',
    //                 'cat',
    //                 'month',
    //                 'location',
    //                 'positions',
    //                 'msgCount',
    //                 'emailCount',
    //                 'wiraCount',
    //                 'msgLogs',
    //                 'emailLogs',
    //                 'wiraLogs',
    //                 'allottedCounts',
    //                 'myPipelineCount',
    //                 'isSenior'
    //             )
    //         ));
    //     }

    //     return view('pages.position.PositionList', array_merge($data, [
    //         'totalPortal' => $totalPortal,
    //         'requestFor'  => $requestFor,
    //     ]));
    // }

    private function isSeniorUser($user)
    {
        $seniorRoles = ['admin', 'business_head', 'general_manager', 'senior_manager'];
        $seniorIds   = [1031, 346, 374, 380];

        return in_array($user->role, $seniorRoles) || in_array($user->id, $seniorIds);
    }

    public function index_old(Request $request)
    {
        $requestFor = $request->show ?? 0;
        $totalPortal = 45;
        $page = $request->page ?? 1;
        $companyId = $request->id ?? 0;
        $cacheKey = "position_data_" . auth()->id() . "_{$requestFor}_{$page}_{$companyId}";
        // $data = Cache::remember($cacheKey, 300, function () use ($request, $requestFor) {
        // });
        $authUser = auth()->user();
        $users = User::select('id', 'name')
            ->where('software_category', $authUser->software_category)
            ->whereIn('id', getAllChildrenIds($authUser->id))
            ->get();
        $query = Position::with([
            'client:id,name,image',
            'findUserData:id,name,parent_id'
        ])->withCount([
            'portalResponses as success_count' => fn($q) => $q->where('is_success', 1),
            'portalResponses as failed_count' => fn($q) => $q->where('is_success', 0),
            'interviewQuestions',
            'pipelineRemarks'
        ])
            ->where('is_active', 1)
            ->where('is_hold', 0)
            ->where('software_category', $authUser->software_category)
            ->orderByDesc('id');
        if ($request->id) {
            $query->where('client_id', $request->id);
        }
        if ($requestFor === 'shared-by-me') {
            $ids = Shareposition::where('sharebyid', $authUser->id)
                ->pluck('positionId');
            $query->whereIn('id', $ids);
        } elseif ($requestFor === 'shared-with-me') {
            $ids = Shareposition::where('sharetoId', $authUser->id)
                ->pluck('positionId');
            $query->whereIn('id', $ids);
        } else {

            if ($authUser->role !== 'admin') {
                if (!empty($request->user)) {
                    $teamIds = [(int) $request->user];
                } elseif ($authUser->role === 'assistant_manager') {
                    $manager = getParent($authUser->id, 1);
                    $teamIds = array_unique([
                        $manager->parent->id,
                        $manager->id,
                        ...$manager->descendantIds()
                    ]);
                } elseif ($authUser->role === 'talent_acquisition') {
                    $manager = getParent($authUser->id, 2);
                    $teamIds = array_unique([
                        $manager->parent->id,
                        $manager->id,
                        ...$manager->descendantIds()
                    ]);
                } elseif ($authUser->role === 'manager') {
                    $teamIds = array_unique([
                        $authUser->parent->id,
                        $authUser->id,
                        ...$authUser->descendantIds()
                    ]);
                } else {
                    $teamIds = array_unique([
                        $authUser->id,
                        ...$authUser->descendantIds()
                    ]);
                }

                $query->whereIn('created_by', $teamIds);
            }

            if ($requestFor === 'created-by-me') {
                $query->where('created_by', $authUser->id);
            }
        }
        // return [
        //     'users' => $users,
        //     'Positions' => $query->simplePaginate(10),
        // ];
        $data = [
            'users' => $users,
            'Positions' => $query->simplePaginate(10),
        ];

        return view('pages.position.PositionList', array_merge($data, [
            'totalPortal' => $totalPortal,
            'requestFor' => $requestFor,
        ]));
    }



    public function positionInfo(Request $request, $id)
    {
        if (Auth::user()->software_category == 'partner') {

            $isAllocated = DB::table('franchise_allocations')
                ->where('user_id', Auth::user()->id)
                ->where('data_type', 'position')
                ->where('data_id', $id)
                ->exists();

            $position = $isAllocated
                ? Position::with('findClientGet')->find($id)
                : null;
        } else {
            $position = Position::with('findClientGet')
                ->where(['id' => $id, 'software_category' => (Auth::user()->software_category ?? 'onrole')])
                ->find($id);
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.positiondetails', compact('position', 'id'));
        }
        return view('pages.position.positiondetails', compact('position', 'id'));
    }

    public function editPosition($id)
    {
        $position = Position::find($id);
        $currentUser = User::find(Auth::user()->id);
        $childUsers = $currentUser->descendantIds();
        if (in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition'])) {
            $getupperHierarchy = User::where('software_category', Auth::user()->software_category)->whereIn('role', ['admin', 'business_head'])->pluck('id')->toArray();
            $parentids = array_diff($currentUser->ascendantIds(), $getupperHierarchy);
            $childUsers = array_merge($childUsers, $parentids);
        }
        array_unshift($childUsers, $currentUser->id);

        $allotted_clients = ClientAllotment::whereIn('alloted_to', $childUsers)->pluck('client_id')->toArray();
        $clients = Client::where(function ($query) use ($childUsers, $allotted_clients) {
            $query->whereIn('created_by', $childUsers)
                ->orWhereIn('id', $allotted_clients);
        })->where('is_active', 1)->where('software_category', Auth::user()->software_category)->orderBy("name", "asc")->get();
        $CountryList = Country::get();

        $cities = Cities::get();
        $jobDescriptions = JobDescription::get();

        $industries = $this->industryOptions();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.editPosition', compact('position', 'countryList', 'clients', 'jobDescriptions', 'cities', 'industries'));
        }

        return view('pages.position.editPosition', compact('position', 'countryList', 'clients', 'jobDescriptions', 'cities', 'industries'));
    }

    public function positionSearch(Request $request)
    {
        $keyword = request('search');

        if (Auth::user()->software_category == 'partner') {

            $allocatedPositionIds = DB::table('franchise_allocations')
                ->where('user_id', Auth::user()->id)
                ->where('data_type', 'position')
                ->pluck('data_id')
                ->toArray();

            $Position = Position::whereIn('id', $allocatedPositionIds)
                ->where('position_name', 'LIKE', "%$keyword%")
                ->orderBy('id', 'DESC')
                ->paginate(25);
        } else {
            $Position = Position::where('position_name', 'LIKE', "%$keyword%")
                ->orderBy('id', 'DESC')
                ->paginate(25);
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.PositionList', compact('Position'));
        }
        return view('pages.position.PositionList', compact('Position'));
    }

    public function renderDescendants(User $node)
    {
        // $html = '<li>' . $node->name;
        // if ($node->descendants->isNotEmpty()) {
        //     $html .= '<ul>';
        //     foreach ($node->descendants as $descendant) {
        //         $html .= $this->renderDescendants($descendant);
        //     }
        //     $html .= '</ul>';
        // }
        // $html .= '</li>';
        return $node;
    }
    public function getDescription($id)
    {
        $jobDescriptions = JobDescription::where('id', $id)->first();
        $description = $jobDescriptions->description;
        return response($description);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        $currentUser = User::find(Auth::user()->id);
        $childUsers = $currentUser->descendantIds();
        if (in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition'])) {
            $getupperHierarchy = User::where('software_category', Auth::user()->software_category)->whereIn('role', ['business_head'])->pluck('id')->toArray();
            array_push($getupperHierarchy, 1);
            $parentids = array_diff($currentUser->ascendantIds(), $getupperHierarchy);
            $childUsers = array_merge($childUsers, $parentids);
        }
        array_unshift($childUsers, $currentUser->id);

        $allotted_clients = ClientAllotment::whereIn('alloted_to', $childUsers)->pluck('client_id')->toArray();
        $Clients = Client::where(function ($query) use ($childUsers, $allotted_clients) {
            $query->whereIn('created_by', $childUsers)
                ->orWhereIn('id', $allotted_clients);
        })->where('is_active', 1)->where('software_category', Auth::user()->software_category)->orderBy("name", "asc")->get();
        $CountryList = Country::get();
        $cities = Cities::get();
        $jobDescriptions = JobDescription::get();
        $industries = $this->industryOptions();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.addPosition', compact('CountryList', 'Clients', 'jobDescriptions', 'cities', 'industries'));
        }
        return view('pages.position.addPosition', compact('CountryList', 'Clients', 'jobDescriptions', 'cities', 'industries'));
    }

    /**
     * Management fee of the latest position created for a client,
     * used to prefill the fee when another position is created for the same client.
     */
    public function clientLastFee($clientId)
    {
        // Only clients of the logged-in user's software category
        $client = Client::where('id', $clientId)
            ->where('software_category', Auth::user()->software_category)->first(['id', 'type']);
        if (!$client) {
            return response()->json(['found' => false, 'management_fee' => null, 'flat_amount' => null, 'client_industry' => null]);
        }

        $last = Position::where('client_id', $clientId)
            ->whereNotNull('management_fee')
            ->orderByDesc('id')
            ->first(['management_fee', 'flat_amount']);

        return response()->json([
            'found'           => (bool) $last,
            'management_fee'  => $last->management_fee ?? null,
            'flat_amount'     => $last->flat_amount ?? null,
            'client_industry' => $client->type ? trim(html_entity_decode($client->type, ENT_QUOTES | ENT_HTML5, 'UTF-8')) : null, // industry chosen on the client form
        ]);
    }

    /**
     * Industry names for the position dropdown: the industry_type master
     * plus any value already saved on a position (legacy names stay selectable).
     */
    private function industryOptions()
    {
        $master = Industry::whereNotNull('industry_name')->where('industry_name', '!=', '')->pluck('industry_name');
        $used   = Position::whereNotNull('industry')->where('industry', '!=', '')->distinct()->pluck('industry');

        // Some industry_type rows are stored HTML-encoded ("Iron &amp; Steel") — decode so the
        // dropdown shows / saves "Iron & Steel", same as positions saved earlier.
        return $master->merge($used)
            ->map(fn($n) => trim(html_entity_decode((string) $n, ENT_QUOTES | ENT_HTML5, 'UTF-8')))
            ->filter()
            ->unique(fn($n) => mb_strtolower($n))
            ->sortBy(fn($n) => mb_strtolower($n))
            ->values();
    }

    /**
     * Add a newly typed industry to the industry_type master so it shows up
     * everywhere (position, candidate and client forms). Case-insensitive duplicate check.
     */
    private function addIndustryToMaster($name)
    {
        $name = trim(html_entity_decode((string) $name, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($name === '') {
            return;
        }
        // Match both "Iron & Steel" and the HTML-encoded "Iron &amp; Steel" already in the table
        $plain   = mb_strtolower($name);
        $encoded = mb_strtolower(htmlspecialchars($name, ENT_QUOTES, 'UTF-8'));
        $exists = Industry::whereRaw('LOWER(TRIM(industry_name)) IN (?, ?)', [$plain, $encoded])->exists();
        if (!$exists) {
            $industry = new Industry();
            $industry->industry_name = $name;
            $industry->save();
        }
    }

    public function store(Request $request)
    {

        $minSalary = $request->filled('min_salary_custom')
            ? (float) $request->min_salary_custom * 100000
            : $request->min_salary;

        $maxSalary = $request->filled('max_salary_custom')
            ? (float) $request->max_salary_custom * 100000
            : $request->max_salary;

        $selectedPortals = $request->jobPortals;
        $Position = new Position();
        $Position->client_id = request('client_id');
        $Position->jd_json = request('jd_json');
        $Position->position_Name = request('position_name');
        $Position->openings = request('openings');
        $Position->job_description = request('job_description');
        $Position->management_fee = request('management_fee');
        $Position->flat_amount = request('flat_amount');
        $Position->min_year_exp = request('min_year_exp');
        $Position->max_year_exp = request('max_year_exp');
        $Position->specification = request('specification');
        $Position->salary_type = request('salary_type');
        $Position->pay_type = request('pay_type');
        $Position->min_salary = $minSalary; //request('min_salary');
        $Position->max_salary = $maxSalary; //request('max_salary');

        $Position->job_type = request('job_type');
        $Position->industry = trim((string) request('industry')) ?: null;
        $this->addIndustryToMaster($Position->industry);


        $Position->min_budget = request('min_budget');


        $Position->gender = request('gender');
        $Position->is_remote_work = request('is_remote_work') ?? 0;

        $countries = Country::where('id', request('countries'))->value('name');
        $states = State::where('id', request('states'))->value('name');
        $city = Cities::where('id', request('city'))->value('name');

        $Position->countries = $countries ?? 'Update country';
        $Position->states = $states ?? 'Update State';
        $Position->city = $city ?? 'Remote Job';

        $Position->locations = $city ?? 'Remote Job';
        $Position->job_address = $city ?? 'Remote Job';

        $Position->postal_code = request('postal_code');
        $skills = implode(',', $request->skill_set ?? 'No Skills Found');
        $Position->skill_set = $skills;
        $Position->edu_qualification = request('edu_qualification');
        $Position->close_Date = Carbon::parse(request('close_date'))->format('Y-m-d');
        $Position->contact_person_name = Auth::user()->name ?? '-';
        $Position->person_email = Auth::user()->email ?? '-';
        $Position->person_contact = Auth::user()->contact ?? '-';
        $Position->software_category = Auth::user()->software_category ?? 'onrole';
        $Position->created_by = Auth::user()->id;
        // ACTUAL-REQ: link to an existing requirement of the same client
        if ($request->filled('parent_position_id')) {
            $Position->parent_position_id = PositionRequirementController::resolveParentId($request->parent_position_id, $Position->client_id);
        }
        $Position->save();

        $Position->refresh();
        $response = Http::post('https://astro-buddy.in/AI/save-jobs', $Position->toArray());
        if (!$response->successful()) {
            \Log::error('Save Job API Failed', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);
        }

        if (in_array(Auth::user()->software_category, ['franchise-onrole'])) {
            PositionNotifier::send($Position->id);
            $data = [
                'position_name' => $Position->position_name,
                'created_at' => $Position->created_at,
                'position_id' => $Position->id,
                'location' => $Position->locations,
            ];

            dispatch(function () use ($data) {
                sendPotiosionForPartner($data);
            })->afterResponse();
        }

        $Position->clientname = $Position->findClientGet->name ?? '-';
        $Position->save();

        $whiteforce = new PortalResponse();
        $whiteforce->is_success = 1;
        $whiteforce->portal = 'whiteforce';
        $whiteforce->response = 'Job Posted Successfully In WhiteForce';
        $whiteforce->job_id = $Position->id;
        $whiteforce->save();

        $happiest = new PortalResponse();
        $happiest->is_success = 1;
        $happiest->portal = 'happiest';
        $happiest->response = 'Job Posted Successfully In Happiest Resume ';
        $happiest->job_id = $Position->id;
        $happiest->save();

        $dispach_time = getDispatchTime();

        if ($Position->save()) {
            $job_id = $Position->id;
            $job_posting = new JobPostingModel();
            $job_posting->job_id = $Position->id;
            $job_posting->save();

            $TimesjobController = new TimesjobController();
            $commoncontroller = new CommonController();
            $reference_no = $Position->random_no; //from job_posted_tos

            if (in_array('linkedin', $selectedPortals)) {
                $linkedinArr = [
                    'job_id' => $job_id,
                    'reference_no' => $reference_no,
                    'auth_id' => Auth::user()->id,
                    'job_description' => request('job_description_linkedin'),
                ];

                //Job Dispatch
                // return (new CommonController())->sendToLinkedin($linkedinArr['job_id']);
                linkedinJob::dispatch($linkedinArr)->delay($dispach_time);
            }
            if (in_array('shine', $selectedPortals)) { //completed//

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'shine';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                $shine = new Shine();
                $shine->job_id = $job_id;
                function convertToString($value)
                {
                    return is_array($value) ? implode(',', $value) : $value;
                }
                $shine->city_id = convertToString(request('shine_cities_id'));
                $shine->industry_id = convertToString(request('shine_industries_id'));
                $shine->study_field_grouping_id = convertToString(request('shine_study_field_grouping_id'));
                $shine->study_id = convertToString(request('shine_study_id'));
                $shine->functional_area_id = convertToString(request('shine_functional_areas_id'));

                $shine->min_experience_id = $request->shine_min_experience_id;
                $shine->max_experience_id = $request->shine_max_experience_id;
                $shine->min_salary_id = $request->shine_min_salary_id;
                $shine->max_salary_id = $request->shine_max_salary_id;

                $shine->save();


                shineJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('clickIndia', $selectedPortals)) {

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'clickindia';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                $job_to_click_india = new JobsToClickIndia();
                $job_to_click_india->job_id = $job_id;
                $job_to_click_india->job_category_id = request('click_india_job_category');
                $job_to_click_india->city_id = request('click_india_city_id');
                // $job_to_click_india->city_name = request('click_india_city_name');
                $job_to_click_india->minimum_qualification = request('click_india_minimum_qualification');
                $job_to_click_india->minimum_experience = request('click_india_minimum_experience');
                // $job_to_click_india->required_candidate = request('click_india_required_candidate');
                $job_to_click_india->working_days = json_encode(request('click_india_working_days'));
                $job_to_click_india->hiring_process = request('click_india_hiring_process');
                $job_to_click_india->save();


                clickIndiaJob::dispatch($job_id, Auth::user()->id)->delay($dispach_time);
            }
            if (in_array('monster', $selectedPortals)) { //done//

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'monster';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                $monster = new MonsterPostedJob();
                $monster->job_id = $job_id;
                $monster->industry_id = request('monster_industry_id');
                $monster->category_function_id = request('monster_category_function_id');
                $monster->category_role_id = request('category_role_id');
                $monster->monster_education_level_id = request('monster_education_level_id');
                $monster->monster_education_stream_id = request('monster_education_stream_id');
                $monster->monster_location_id = request('monster_location');
                $monster->save();

                //Job Dispatch
                // return (new CommonController())->sendToMonster($job_id);
                monsterJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jobIsJob', $selectedPortals)) { //done//
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'jobisjob';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                jobisjob_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('careerJet', $selectedPortals)) { //done//

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'careerjet';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();
                //Job Dispatch
                // return (new CommonController())->sendToCareerjet($job_id);
                careerjet_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('postJobFree', $selectedPortals)) {

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'postjobfree';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();
                //Job Dispatch
                // return (new CommonController())->sendToPostjobsfree($job_id);
                postJobFree_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jora', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'jora';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                $jora = new Jora();
                $jora->job_id = $job_id;
                $jora->industry_id = request('Jora_industry_id');
                $jora->category_function_id = request('Jora_category_function_id');
                $jora->education_level_id = request('Jora_education_level_id');
                $jora->save();
                // return (new CommonController())->sendToJora($job_id);
                joraJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('naukri', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'noukri';
                $job_posted_tos->user_id = Auth::user()->id;

                $job_posted_tos->save();

                $job_to_noukri = new jobstonoukri();
                $job_to_noukri->jobs_id = $job_id;
                $job_to_noukri->UG_Qualifications = request('UG_Qualifications');
                $job_to_noukri->UG_Specializations = request('UG_Specializations');
                $job_to_noukri->PG_Qualifications = request('PG_Qualifications');
                $job_to_noukri->PG_Specializations = request('PG_Specializations');
                $job_to_noukri->Functional_Area = request('Functional_Area');
                $job_to_noukri->Functional_role = request('Functional_role');
                $job_to_noukri->Industry_Mapping = request('Industry_Mapping');
                $job_to_noukri->noukri_Country = request('noukri_Country');
                $job_to_noukri->noukri_City = request('noukri_City');
                $job_to_noukri->Minimum_Experience = request('Minimum_Experience');
                $job_to_noukri->Maximum_Experience = request('Maximum_Experience');
                $job_to_noukri->Minimum_Salary = request('Minimum_Salary');
                $job_to_noukri->Maximum_Salary = request('Maximum_Salary');
                $words = str_word_count(request('noukri_job_description'), 1);
                $limitedText = implode(' ', array_slice($words, 0, 260));
                //$job_to_noukri->noukri_job_description = request('noukri_job_description');

                $job_to_noukri->noukri_job_description = $limitedText;
                $job_to_noukri->naukri_job_type = request('naukri_job_type');
                $job_to_noukri->save();
                // return (new CommonController())->sendTonoukri($job_id);
                naukriJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('indeed', $selectedPortals)) {

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'indeed';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();
                // return (new CommonController())->sendToIndeed($job_id);
                indeedJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jooble', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'Jooble';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                $currency = request('Jooble_currency') ?? 'r';
                // return (new CommonController())->sendToJooble($job_id, $currency);
                joobleJob::dispatch($job_id, $currency)->delay($dispach_time);
            }
            if (in_array('timesjob', $selectedPortals)) {

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'timesjobs';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                $Jobs_to_timesjobs = new Jobs_to_timesjobs();
                $Jobs_to_timesjobs->job_id = $job_id;
                $Jobs_to_timesjobs->times_min_year_exp = request('times_minYearExp');
                $Jobs_to_timesjobs->times_max_year_exp = request('times_maxYearExp');
                $Jobs_to_timesjobs->times_location = json_encode(request('times_location'));
                $Jobs_to_timesjobs->times_location_others = request('times_location_others');
                $Jobs_to_timesjobs->times_currency = request('times_currency');
                $Jobs_to_timesjobs->times_show_salary = request('times_show_salary');
                $Jobs_to_timesjobs->times_min_salary_lakh = request('times_min_salary_lakh');
                $Jobs_to_timesjobs->times_min_salary_thousand = request('times_min_salary_thousand');
                $Jobs_to_timesjobs->times_max_salary_lakh = request('times_max_salary_lakh');
                $Jobs_to_timesjobs->times_max_salary_thousand = request('times_max_salary_thousand');
                $Jobs_to_timesjobs->times_industry = json_encode(request('times_industry'));
                $Jobs_to_timesjobs->times_industry_others = request('times_industry_others');
                $Jobs_to_timesjobs->times_farea = json_encode(request('times_farea'));
                $Jobs_to_timesjobs->times_area_Of_Spec = json_encode(request('times_areaOfSpec'));
                $Jobs_to_timesjobs->times_Fa_Roles = json_encode(request('times_FaRoles'));
                $Jobs_to_timesjobs->times_farea_others = request('times_farea_others');
                $Jobs_to_timesjobs->times_Graduation = request('times_Graduation');
                $Jobs_to_timesjobs->times_Graduation_Course = json_encode(request('times_Graduation_Course'));
                $Jobs_to_timesjobs->times_Graduation_Specialisation = request('times_Graduation_Specialisation');
                $Jobs_to_timesjobs->times_post_Graduation = request('times_post_Graduation');
                $Jobs_to_timesjobs->times_post_Graduation_Course = json_encode(request('times_post_Graduation_Course'));
                $Jobs_to_timesjobs->times_post_Graduation_Specialisation = request('times_post_Graduation_Specialisation');
                $description = request('times_job_description');
                $times_job_description = str_replace(array(
                    '\'',
                    '"',
                    ',',
                    ';',
                    '<',
                    '>',
                    '&',
                    '●',
                    ':',
                    '-',
                ), ' ', $description);
                $Jobs_to_timesjobs->times_job_description = $times_job_description;
                $Jobs_to_timesjobs->save();
                // return (new TimesjobController())->sendTotimesjobs($job_id);
                timesjob_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('facebook', $selectedPortals)) {

                $Job_to_faecbook = new Job_to_facebooks();
                $Job_to_faecbook->job_id = $job_id;
                $Job_to_faecbook->save();

                facebookJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('google', $selectedPortals)) {

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'google';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                $Jobs_to_google = new Jobs_to_google();
                $Jobs_to_google->job_id = $job_id;
                $Jobs_to_google->employment_type = request('employment_type');
                $Jobs_to_google->save();

                $api_hit = file_get_contents("https://happiestresume.com/google_final/index.php?jobId=$job_id");

                if ($api_hit == 200) {
                    $response = new Portalresponse();
                    $response->portal = 'google';
                    $response->response = 'Job Posted In Google Portal';
                    $response->job_id = $job_id;
                    $response->is_success = 1;
                    $response->save();
                }

                $api_hit = file_get_contents("https://white-force.com/plus/google_final/index.php?jobId=$job_id");
                if ($api_hit == 200) {
                    $response = new Portalresponse();
                    $response->portal = 'whiteforce-google';
                    $response->response = 'Job Posted In Google Portal';
                    $response->job_id = $job_id;
                    $response->is_success = 1;
                    $response->save();
                }
            }
            if (in_array('whatJobs', $selectedPortals)) {

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'whatsjob';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                whatsJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('drJob', $selectedPortals)) {

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'drjobs';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new CommonController())->sendtodrjobs($job_id);
                drJob_job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('adzuna_india', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'adzuna';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new CommonController())->sendtoadzuna($job_id);
                adzunaIndia_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('linkedinATS', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'linkedin_paid';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                // return (new CommonController())->LinkedinAts($job_id);
                linkedinAts_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jobsora', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'jobsora';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new NewJobPostingController())->sendTojobsora($job_id);
                jobsoraJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('learn4good', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'learn4good';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new NewJobPostingController())->sendTojobsora($job_id);
                learn4good::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jobgrin', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'jobgrin';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new NewJobPostingController())->sendTojobsora($job_id);
                jobgrinJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('careerbliss', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'careerbliss';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new NewJobPostingController())->sendTojobsora($job_id);
                carrierblissJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('theindiajobs', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'theindiajobs';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new NewJobPostingController())->sendTojobsora($job_id);
                theIndiaJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jobrapido', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'jobrapido';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new NewJobPostingController())->sendTojobsora($job_id);
                jobrapidoJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jobisite', $selectedPortals)) { //done//

                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'jobisite';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();
                //Job Dispatch

                jobisite_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('talent', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'talent';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new NewJobPostingController())->sendTojobsora($job_id);
                talentJob::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('econjobs', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'econjobs';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new NewJobPostingController())->sendTojobsora($job_id);
                econ_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('carijobs', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'carijobs';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                //Job Dispatch
                // return (new NewJobPostingController())->sendTojobsora($job_id);
                cari_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('bebee', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'bebee';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                bebee_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jobinventory', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'jobinventory';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                jobinventory_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('easyhire', $selectedPortals)) {
                easyhire_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jazzhr', $selectedPortals)) {
                jazzhr_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jobvertise', $selectedPortals)) {
                jobvertise_national_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('sercanto', $selectedPortals)) {
                sercanto_Job::dispatch($job_id)->delay($dispach_time);
            }

            //------------------international portal------------

            if (in_array('job_vertise_inter', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'job_vertise';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                jobvertise_job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('my_job_helper_inter', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'my_job_helper';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();
                myJobHelper_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('cv_libaray_inter', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'CvLibrary';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                cvLibrary_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('adzuna_inter', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'adzunausa';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                adzunaUSA_job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('whatjobs_inter', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'whatsjobusa';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                whatsUSA_job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('ziprecruiter_inter', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'ziprecruiter';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                $ziprecruiter_jobs = new Ziprecruiter();
                $ziprecruiter_jobs->job_id = $job_id;
                $ziprecruiter_jobs->experience = request('experience');
                $ziprecruiter_jobs->education = request('education');
                $ziprecruiter_jobs->pay_type = request('pay_type');
                $ziprecruiter_jobs->save();
                ziprecruiter_USA_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('times_ascent_inter', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'timesascent';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                timesAscent_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('tanqeeb_inter', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'tanqeeb';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();
                tanqeeb_UAE_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('reed', $selectedPortals)) {
                $reedInfo = [
                    "job_id" => $job_id,
                    "reed_job_type" => $request->reed_job_type,
                    "reed_working_hour" => $request->reed_working_hour,
                    "reed_currency_type" => $request->reed_currency_type,
                    "reed_salary_type" => $request->reed_salary_type,
                ];
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'reed';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();
                reedJob::dispatch($reedInfo)->delay($dispach_time);
            }
            if (in_array('eluta', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'eluta';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();
                eluta_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('jobswype', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'jobswype';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();
                jobswype_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('workcircle', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'workcircle';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();
                workcircle_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('juju', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'juju';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                juju_Job::dispatch($job_id)->delay($dispach_time);
            }
            if (in_array('builtin', $selectedPortals)) {
                builtin_Job::dispatch($job_id)->delay($dispach_time);
            }

            if (in_array('canada_jobs', $selectedPortals)) {
                $job_posted_tos = new JobPostedTo();
                $job_posted_tos->job_id = $job_id;
                $job_posted_tos->reference_no = $reference_no;
                $job_posted_tos->publish_to = 'canada_job';
                $job_posted_tos->user_id = Auth::user()->id;
                $job_posted_tos->save();

                Canada_job::dispatch($job_id)->delay($dispach_time);
            }
        }
        Cache::forget('position_list_cache_' . Auth::user()->id);
        return back()->with('success', 'Position Added Successfully.');
    }

    public function show($id)
    {
        $Position = Position::find($id);
        $Position->is_active = 0;
        $Position->save();
        return redirect('position');
    }


    public function edit(Position $position)
    {

        $Clients = Client::where(['is_active' => 1, 'software_category' => Auth::user()->software_category])->get();
        $CountryList = Country::get();
        $cities = Cities::get();
        $jobDescriptions = JobDescription::get();
        $industries = $this->industryOptions();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.editPosition', compact('CountryList', 'Clients', 'jobDescriptions', 'cities', 'position', 'industries'));
        }
        return view('pages.position.editPosition', compact('CountryList', 'Clients', 'jobDescriptions', 'cities', 'position', 'industries'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Position $position)
    {

        $selectedPortals = $request->jobPortals;

        $Position = Position::find($position->id);

        $Position->jd_json = $request->jd_json;
        $Position->client_id = $request->client_id;
        $Position->position_name = $request->position_name;
        $Position->management_fee = $request->management_fee;
        $Position->flat_amount = $request->flat_amount;
        $Position->locations = $request->locations;
        $Position->close_date = $request->close_date;
        $Position->openings = $request->openings;
        $Position->is_remote_work = $request->is_remote_work;
        $Position->postal_code = $request->postal_code;
        $Position->skill_set = $request->skill_set;
        $Position->locations = $request->localtion;
        $Position->job_description = $request->job_description;
        $Position->specification = $request->specification;
        $Position->salary_type = $request->salary_type;
        $Position->pay_type = $request->pay_type;
        $Position->min_salary = $request->min_salary;
        $Position->max_salary = $request->max_salary;
        $Position->job_type = $request->job_type;
        $Position->min_year_exp = $request->min_year_exp;
        $Position->max_year_exp = $request->max_year_exp;
        $Position->edu_qualification = $request->edu_qualification;
        $Position->industry = trim((string) $request->industry) ?: null;
        $this->addIndustryToMaster($Position->industry);
        $Position->job_address = $request->job_address;


        $Position->min_budget = request('min_budget');


        $Position->gender = $request->gender;
        $Position->is_local = $request->is_local;
        $Position->status = 'active';
        $Position->software_category = (Auth::user()->software_category ?? 'onrole');

        $countries = Country::where('id', request('countries'))->value('name');
        $states = State::where('id', request('states'))->value('name');
        $city = Cities::where('id', request('city'))->value('name');

        $Position->countries = $countries ?? "Update Country";
        $Position->states = $states ?? "Update State";
        $Position->city = $city ?? "Remote Job";
        $Position->job_address = $city ?? "Remote Job";
        $Position->locations = $city ?? "Remote Job";
        $Position->is_active = 1;
        // ACTUAL-REQ: only when the form sent the field, so other forms keep the link
        if ($request->has('parent_position_id')) {
            $Position->parent_position_id = PositionRequirementController::resolveParentId($request->parent_position_id, $Position->client_id, $Position->id);
        }
        $Position->update();

        $Position->clientname = $Position->findClientGet->name ?? '-';
        $Position->update();

        $check_job_posting = JobPostingModel::where('job_id', $Position->id)->first();

        if ($check_job_posting == "") {
            $job_posting = new JobPostingModel();
            $job_posting->job_id = $Position->id;
            $job_posting->save();
        }

        $dispach_time = getDispatchTime();

        if ($Position->save()) {
            $job_id = $Position->id;

            $job_posting = new JobPostingModel();
            $job_posting->job_id = $Position->id;
            $job_posting->save();

            $TimesjobController = new TimesjobController();
            $commoncontroller = new CommonController();
            $reference_no = $Position->random_no;
            if ($selectedPortals > 0) {

                if (in_array('linkedin', $selectedPortals)) {
                    $linkedinArr = [
                        'job_id' => $job_id,
                        'reference_no' => $reference_no,
                        'auth_id' => Auth::user()->id,
                        'job_description' => request('job_description_linkedin'),
                    ];

                    //Job Dispatch
                    // return (new CommonController())->sendToLinkedin($linkedinArr['job_id']);
                    linkedinJob::dispatch($linkedinArr)->delay($dispach_time);
                }
                if (in_array('shine', $selectedPortals)) { //completed//

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'shine';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    $shine = new Shine();
                    $shine->job_id = $job_id;
                    function convertToString($value)
                    {
                        return is_array($value) ? implode(',', $value) : $value;
                    }
                    $shine->city_id = convertToString(request('shine_cities_id'));
                    $shine->industry_id = convertToString(request('shine_industries_id'));
                    $shine->study_field_grouping_id = convertToString(request('shine_study_field_grouping_id'));
                    $shine->study_id = convertToString(request('shine_study_id'));
                    $shine->functional_area_id = convertToString(request('shine_functional_areas_id'));

                    $shine->min_experience_id = $request->shine_min_experience_id;
                    $shine->max_experience_id = $request->shine_max_experience_id;
                    $shine->min_salary_id = $request->shine_min_salary_id;
                    $shine->max_salary_id = $request->shine_max_salary_id;

                    $shine->save();


                    shineJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('clickIndia', $selectedPortals)) {

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'clickindia';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    $job_to_click_india = JobsToClickIndia::firstOrNew(['job_id' => $job_id]);
                    $job_to_click_india->job_id = $job_id;
                    $job_to_click_india->job_category_id = request('click_india_job_category');
                    $job_to_click_india->city_id = request('click_india_city_id');
                    $job_to_click_india->city_name = request('click_india_city_name');
                    $job_to_click_india->minimum_qualification = request('click_india_minimum_qualification');
                    $job_to_click_india->minimum_experience = request('click_india_minimum_experience');
                    // $job_to_click_india->required_candidate = request('click_india_required_candidate');
                    $job_to_click_india->working_days = json_encode(request('click_india_working_days'));
                    $job_to_click_india->hiring_process = request('click_india_hiring_process');
                    $job_to_click_india->save();

                    //Job Dispatch

                    clickIndiaJob::dispatch($job_id, Auth::user()->id)->delay($dispach_time);
                }
                if (in_array('monster', $selectedPortals)) {

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'monster';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    $monster = MonsterPostedJob::firstOrNew(['job_id' => $job_id]);
                    $monster->job_id = $job_id;
                    $monster->industry_id = request('monster_industry_id');
                    $monster->category_function_id = request('category_function_id');
                    $monster->category_role_id = request('category_role_id');
                    $monster->monster_education_level_id = request('monster_education_level_id');
                    $monster->monster_education_stream_id = request('monster_education_stream_id');
                    $monster->monster_location_id = request('monster_location');
                    $monster->save();

                    //Job Dispatch
                    monsterJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('jobIsJob', $selectedPortals)) {

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'jobisjob';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    jobisjob_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('careerJet', $selectedPortals)) {

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'careerjet';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();
                    //Job Dispatch
                    careerjet_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('postJobFree', $selectedPortals)) {

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'postjobfree';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();
                    //Job Dispatch
                    postJobFree_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('jora', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'jora';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    $jora = new Jora();
                    $jora->job_id = $job_id;
                    $jora->industry_id = request('Jora_industry_id');
                    $jora->category_function_id = request('Jora_category_function_id');
                    $jora->education_level_id = request('Jora_education_level_id');
                    $jora->save();

                    joraJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('naukri', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'noukri';
                    $job_posted_tos->user_id = Auth::user()->id;

                    $job_posted_tos->save();

                    $job_to_noukri = jobstonoukri::find($job_id);
                    $job_to_noukri->jobs_id = $job_id;
                    $job_to_noukri->UG_Qualifications = request('UG_Qualifications');
                    $job_to_noukri->UG_Specializations = request('UG_Specializations');
                    $job_to_noukri->PG_Qualifications = request('PG_Qualifications');
                    $job_to_noukri->PG_Specializations = request('PG_Specializations');
                    $job_to_noukri->Functional_Area = request('Functional_Area');
                    $job_to_noukri->Functional_role = request('Functional_role');
                    $job_to_noukri->Industry_Mapping = request('Industry_Mapping');
                    $job_to_noukri->noukri_Country = request('noukri_Country');
                    $job_to_noukri->noukri_City = request('noukri_City');
                    $job_to_noukri->Minimum_Experience = request('Minimum_Experience');
                    $job_to_noukri->Maximum_Experience = request('Maximum_Experience');
                    $job_to_noukri->Minimum_Salary = request('Minimum_Salary');
                    $job_to_noukri->Maximum_Salary = request('Maximum_Salary');
                    $job_to_noukri->noukri_job_description = request('noukri_job_description');
                    $job_to_noukri->naukri_job_type = request('naukri_job_type');
                    $job_to_noukri->save();

                    naukriJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('indeed', $selectedPortals)) {

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'indeed';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    indeedJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('jooble', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'Jooble';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    $currency = request('Jooble_currency') ?? 'r';

                    joobleJob::dispatch($job_id, $currency)->delay($dispach_time);
                }
                if (in_array('timesjob', $selectedPortals)) {

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'timesjobs';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    $Jobs_to_timesjobs = Jobs_to_timesjobs::firstOrNew(['job_id' => $job_id]);
                    $Jobs_to_timesjobs->job_id = $job_id;
                    $Jobs_to_timesjobs->times_min_year_exp = request('times_minYearExp');
                    $Jobs_to_timesjobs->times_max_year_exp = request('times_maxYearExp');
                    $Jobs_to_timesjobs->times_location = json_encode(request('times_location'));
                    $Jobs_to_timesjobs->times_location_others = request('times_location_others');
                    $Jobs_to_timesjobs->times_currency = request('times_currency');
                    $Jobs_to_timesjobs->times_show_salary = request('times_show_salary');
                    $Jobs_to_timesjobs->times_min_salary_lakh = request('times_min_salary_lakh');
                    $Jobs_to_timesjobs->times_min_salary_thousand = request('times_min_salary_thousand');
                    $Jobs_to_timesjobs->times_max_salary_lakh = request('times_max_salary_lakh');
                    $Jobs_to_timesjobs->times_max_salary_thousand = request('times_max_salary_thousand');
                    $Jobs_to_timesjobs->times_industry = json_encode(request('times_industry'));
                    $Jobs_to_timesjobs->times_industry_others = request('times_industry_others');
                    $Jobs_to_timesjobs->times_farea = json_encode(request('times_farea'));
                    $Jobs_to_timesjobs->times_area_Of_Spec = json_encode(request('times_areaOfSpec'));
                    $Jobs_to_timesjobs->times_Fa_Roles = json_encode(request('times_FaRoles'));
                    $Jobs_to_timesjobs->times_farea_others = request('times_farea_others');
                    $Jobs_to_timesjobs->times_Graduation = request('times_Graduation');
                    $Jobs_to_timesjobs->times_Graduation_Course = json_encode(request('times_Graduation_Course'));
                    $Jobs_to_timesjobs->times_Graduation_Specialisation = request('times_Graduation_Specialisation');
                    $Jobs_to_timesjobs->times_post_Graduation = request('times_post_Graduation');
                    $Jobs_to_timesjobs->times_post_Graduation_Course = json_encode(request('times_post_Graduation_Course'));
                    $Jobs_to_timesjobs->times_post_Graduation_Specialisation = request('times_post_Graduation_Specialisation');
                    $description = request('times_job_description');
                    $times_job_description = str_replace(array(
                        '\'',
                        '"',
                        ',',
                        ';',
                        '<',
                        '>',
                        '&',
                        '●',
                        ':',
                        '-',
                    ), ' ', $description);
                    $Jobs_to_timesjobs->times_job_description = $times_job_description;
                    $Jobs_to_timesjobs->save();

                    timesjob_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('facebook', $selectedPortals)) {

                    $Job_to_faecbook = new Job_to_facebooks();
                    $Job_to_faecbook->job_id = $job_id;
                    $Job_to_faecbook->save();

                    facebookJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('google', $selectedPortals)) {

                    // $job_posted_tos = new JobPostedTo();
                    // $job_posted_tos->job_id = $job_id;
                    // $job_posted_tos->reference_no = $reference_no;
                    // $job_posted_tos->publish_to = 'google';
                    // $job_posted_tos->user_id = Auth::user()->id;
                    // $job_posted_tos->save();

                    // $Jobs_to_google = new Jobs_to_google();
                    // $Jobs_to_google->job_id = $job_id;
                    // $Jobs_to_google->employment_type = request('employment_type');
                    // $Jobs_to_google->save();

                    // //Job Dispatch
                    // google_Job::dispatch($job_id)->delay($dispach_time);

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'google';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    $Jobs_to_google = new Jobs_to_google();
                    $Jobs_to_google->job_id = $job_id;
                    $Jobs_to_google->employment_type = request('employment_type');
                    $Jobs_to_google->save();

                    $api_hit = file_get_contents("https://happiestresume.com/google_final/index.php?jobId=$job_id");

                    if ($api_hit == 200) {
                        $response = new Portalresponse();
                        $response->portal = 'google';
                        $response->response = 'Job Posted In Google Portal';
                        $response->job_id = $job_id;
                        $response->is_success = 1;
                        $response->save();
                    }

                    $api_hit = file_get_contents("https://white-force.com/plus/google_final/index.php?jobId=$job_id");
                    if ($api_hit == 200) {
                        $response = new Portalresponse();
                        $response->portal = 'whiteforce-google';
                        $response->response = 'Job Posted In Google Portal';
                        $response->job_id = $job_id;
                        $response->is_success = 1;
                        $response->save();
                    }
                }
                if (in_array('whatJobs', $selectedPortals)) {

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'whatsjob';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    whatsJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('drJob', $selectedPortals)) {

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'drjobs';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    drJob_job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('adzuna_india', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'adzuna';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    adzunaIndia_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('linkedinATS', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'linkedin_paid';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    linkedinAts_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('jobsora', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'jobsora';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();
                    //Job Dispatch
                    // return (new NewJobPostingController())->sendTojobsora($job_id);
                    jobsoraJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('learn4good', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'learn4good';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    // return (new NewJobPostingController())->sendTojobsora($job_id);
                    learn4good::dispatch($job_id)->delay($dispach_time);
                }

                if (in_array('careerbliss', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'careerbliss';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    // return (new NewJobPostingController())->sendTojobsora($job_id);
                    carrierblissJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('theindiajobs', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'theindiajobs';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    // return (new NewJobPostingController())->sendTojobsora($job_id);
                    theIndiaJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('jobisite', $selectedPortals)) { //done//

                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'jobisite';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();
                    //Job Dispatch

                    jobisite_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('jobrapido', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'jobrapido';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    // return (new NewJobPostingController())->sendTojobsora($job_id);
                    jobrapidoJob::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('econjobs', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'econjobs';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    // return (new NewJobPostingController())->sendTojobsora($job_id);
                    econ_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('carijobs', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'carijobs';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    // return (new NewJobPostingController())->sendTojobsora($job_id);
                    cari_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('bebee', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'bebee';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    // return (new NewJobPostingController())->sendTojobsora($job_id);
                    bebee_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('jobinventory', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'jobinventory';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    // return (new NewJobPostingController())->sendTojobsora($job_id);
                    jobinventory_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('easyhire', $selectedPortals)) {
                    // return (new NewJobPostingController())->sendToEasyHireJob($job_id);
                    easyhire_Job::dispatch($job_id)->delay($dispach_time);
                    // easyhire_Job::dispatch($job_id);
                }
                if (in_array('jazzhr', $selectedPortals)) {
                    // return (new NewJobPostingController())->sendToJazzHrJob($job_id);
                    jazzhr_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('jobvertise', $selectedPortals)) {
                    // return (new NewJobPostingController())->sendToJobvertiseNationalJob($job_id);
                    jobvertise_national_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('sercanto', $selectedPortals)) {
                    // return (new NewJobPostingController())->sendToSercantoJob($job_id);
                    sercanto_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('jobgrin', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'jobgrin';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    //Job Dispatch
                    // return (new NewJobPostingController())->sendTojobsora($job_id);
                    jobgrinJob::dispatch($job_id)->delay($dispach_time);
                }
                //-----------international portal------------
                if (in_array('job_vertise_inter', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'job_vertise';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    jobvertise_job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('my_job_helper_inter', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'my_job_helper';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    myJobHelper_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('cv_libaray_inter', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'CvLibrary';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    cvLibrary_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('adzuna_inter', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'adzunausa';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    adzunaUSA_job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('whatjobs_inter', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'whatsjobusa';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    whatsUSA_job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('ziprecruiter_inter', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'ziprecruiter';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    $ziprecruiter_jobs = new Ziprecruiter();
                    $ziprecruiter_jobs->job_id = $job_id;
                    $ziprecruiter_jobs->experience = request('experience');
                    $ziprecruiter_jobs->education = request('education');
                    $ziprecruiter_jobs->pay_type = request('pay_type');
                    $ziprecruiter_jobs->save();

                    ziprecruiter_USA_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('times_ascent_inter', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'timesascent';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    timesAscent_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('tanqeeb_inter', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'tanqeeb';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    tanqeeb_UAE_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('reed', $selectedPortals)) {
                    $reedInfo = [
                        "job_id" => $job_id,
                        "reed_job_type" => $request->reed_job_type,
                        "reed_working_hour" => $request->reed_working_hour,
                        "reed_currency_type" => $request->reed_currency_type,
                        "reed_salary_type" => $request->reed_salary_type,
                    ];
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'reed';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();
                    // return (new NewJobPostingController())->sendToReed($reedInfo);
                    reedJob::dispatch($reedInfo)->delay($dispach_time);
                }
                if (in_array('eluta', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'eluta';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    eluta_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('jobswype', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'jobswype';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    jobswype_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('workcircle', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'workcircle';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    workcircle_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('juju', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'juju';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    juju_Job::dispatch($job_id)->delay($dispach_time);
                }
                if (in_array('builtin', $selectedPortals)) {

                    builtin_Job::dispatch($job_id)->delay($dispach_time);
                }

                if (in_array('canada_jobs', $selectedPortals)) {
                    $job_posted_tos = new JobPostedTo();
                    $job_posted_tos->job_id = $job_id;
                    $job_posted_tos->reference_no = $reference_no;
                    $job_posted_tos->publish_to = 'canada_job';
                    $job_posted_tos->user_id = Auth::user()->id;
                    $job_posted_tos->save();

                    Canada_job::dispatch($job_id)->delay($dispach_time);
                }
            }
        }
        Cache::forget('position_list_cache_' . Auth::user()->id);
        return redirect('position')->with('success', 'Position Updated Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $position = Position::where('id', $id)->firstorfail()->delete();
        Cache::forget('position_list_cache_' . Auth::user()->id);
        return back()->with('success', 'Position Deleted Successfully.');
    }

    public function pipelineBird($id)
    {
        $positionId = $id;
        $candidateList = "";
        $candidateList = Candidate::where('created_by', Auth::user()->id)->get();
        $stages = Stage::where('positionId', $positionId)->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.pipeline_bird', compact('positionId', 'stages', 'candidateList'));
        }
        return view('pages.position.pipeline_bird', compact('positionId', 'stages', 'candidateList'));
    }

    public function addtoipeline(Request $request)
    {
        $CandList = $request->addtopipeline;
        foreach ($CandList as $candidates) {
            $Pipeline = Pipeline::where('candidate_id', $candidates)->count();
            if ($Pipeline == '0') {
                $stage = new Stage();
                $stage->positionId = $request->positionId;
                $stage->stageName = "Sourcing";
                $stage->save();
                $pipeline = new Pipeline();
                $pipeline->candidate_id = $candidates;
                $pipeline->position_id = $request->positionId;
                $pipeline->status = "Sourcing";
                $pipeline->stage_id = $stage->id;
                $pipeline->created_by = Auth::user()->id;
                $pipeline->save();
                $candidate = Candidate::where('id', $candidates)->update(['stageId' => $stage->id, 'positionId' => $request->positionId]);
                Session::flash('success', 'Candidate Added in Pipeline.');
            } else {
                Session::flash('success', 'Candidate Already Exist in Pipeline.');
            }
        }
        return redirect('position')->with('msg', 'send');
    }

    public function positionhold($positionId)
    {

        $Position = Position::find($positionId);
        if ($Position->is_hold == 0) {
            $Position->is_hold = 1;
            $Position->update();
        }
        Cache::forget('position_list_cache_' . Auth::user()->id);
        return redirect()->back()->with('success', 'Position has been hold Successfully');
    }
    public function positionunhold($positionId)
    {
        // return $positionId;
        $Position = Position::find($positionId);
        // return $Position->is_hold;
        if ($Position->is_hold == 1) {
            $Position->is_hold = 0;
            $Position->update();
            // return $Position;
        }
        Cache::forget('position_list_cache_' . Auth::user()->id);
        return redirect()->back()->with('success', 'Position has been Opened Successfully');
    }

    public function positionclose($positionId)
    {
        $Position = Position::find($positionId);
        $Position->is_close = 1;
        $Position->update();
        // return $Position;
        Cache::forget('position_list_cache_' . Auth::user()->id);
        return redirect()->back()->with('success', 'Position has been Closed Successfully');
    }
    public function positionopen($positionId)
    {
        $Position = Position::find($positionId);
        if ($Position->is_close == 1) {
            $Position->is_close = 0;
            $Position->update();
        }
        Cache::forget('position_list_cache_' . Auth::user()->id);
        return redirect()->back()->with('success', 'Position has been Opened Successfully');
    }

    public function stagechange($id, $stage)
    {
        $stage = Stage::find($id);
        $stage->stageName = "telephonic";
        $stage->update();
        return redirect()->back()->with('success', 'stage is change Successfully');
    }
    public function appliedCandidate($positionId)
    {
        $stageId = Stage::where('positionId', $positionId)->pluck('id');
        $appliedCandidate = Candidate::whereIn('stageId', $stageId)->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.candidate.positionCandidate', compact('appliedCandidate'));
        }
        return view('pages.candidate.positionCandidate', compact('appliedCandidate'));
    }
    public function sharePosition($positionId)
    {
        $sharePositionTo = User::where('is_active', '1')->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.sharePosition', compact('sharePositionTo', 'positionId'));
        }
        return view('pages.position.sharePosition', compact('sharePositionTo', 'positionId'));
    }
    public function sharePositionTo(Request $request)
    {
        $sharePosition = new Shareposition();
        $sharePosition->positionId = $request->positionId;
        $sharePosition->shareToId = json_encode(request('shareposition'));
        $sharePosition->save();
        Cache::forget('position_list_cache_' . Auth::user()->id);
        return redirect()->back()->with('success', 'stage is change Successfully');
    }

    public function changestage(Request $request)
    {
        $stage = Stage::find($request->id);
        $stage->stageName = $request->stageName;
        $stage->update();
        return redirect()->back()->with('success', 'stage is change Successfully');
    }

    public function jobPostingReports(Request $request)
    {
        $currentUser = User::find(Auth::user()->id);
        $childUsers = $currentUser->descendantIds();
        array_unshift($childUsers, $currentUser->id);
        $users = User::whereIn('id', $childUsers)->get();
        $job_platforms = Portalresponse::select('portal')->distinct()->pluck('portal')->toArray();
        $logos = logo();
        $fromDate = $request->fromdate;
        $toDate = $request->todate;
        $manager_id = $request->manager;
        $jobPortals = [];
        if (!empty($fromDate) && !empty($toDate)) {
            $manager = User::find($request->manager);
            $all_ids = $manager->descendantIds();
            array_unshift($all_ids, $manager->id);
            $jobs_ids = Position::whereIn('created_by', $all_ids)->where('is_active', 1)->pluck('id')->toArray();
            // return $jobs_ids;
            foreach ($job_platforms as $result) {
                $positionCount = Portalresponse::whereIn('job_id', $jobs_ids)->where('portal', $result)->where('is_success', 1)->whereBetween('created_at', [$fromDate, $toDate])->count();
                $candidateCount = CandidateResponse::whereIn('job_id', $jobs_ids)->where('publish_to', $result)->whereBetween('created_at', [$fromDate, $toDate])->count();
                $portal = [
                    'name' => $result,
                    'logo' => $logos[$result],
                    'position' => $positionCount,
                    'candidate' => $candidateCount,
                ];
                $jobPortals[] = $portal;
            }
            if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
                return view('partner.pages.position.job_posting_reports')->with(compact('users', 'jobPortals', 'fromDate', 'toDate', 'manager_id'));
            }
            return view('pages.position.job_posting_reports')->with(compact('users', 'jobPortals', 'fromDate', 'toDate', 'manager_id'));
        } else {
            $manager = User::find(Auth::user()->id);
            $all_ids = $manager->descendantIds();
            array_unshift($all_ids, $manager->id);
            $jobs_ids = Position::whereIn('created_by', $all_ids)->where('is_active', 1)->pluck('id')->toArray();
            foreach ($job_platforms as $result) {
                $positionCount = $portalResults = Portalresponse::whereIn('job_id', $jobs_ids)->where('is_success', 1)->where('portal', $result)->count();
                $candidateCount = CandidateResponse::whereIn('job_id', $jobs_ids)->where('publish_to', $result)->count();
                $portal = [
                    'name' => $result,
                    'logo' => $logos[$result],
                    'position' => $positionCount,
                    'candidate' => $candidateCount,
                ];
                $jobPortals[] = $portal;
            }
        }
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.job_posting_reports')->with(compact('users', 'jobPortals', 'manager_id'));
        }
        return view('pages.position.job_posting_reports')->with(compact('users', 'jobPortals', 'manager_id'));
    }

    public function positionList(Request $request)
    {

        if (Auth::user()->software_category == 'partner') {

            $allocatedPositionIds = DB::table('franchise_allocations')
                ->where('user_id', Auth::user()->id)
                ->where('data_type', 'position')
                ->pluck('data_id')
                ->toArray();

            $Positions = Position::where('is_active', '1')
                ->whereIn('id', $allocatedPositionIds)
                ->orderBy('id', 'DESC')
                ->paginate('25');
        } else {

            $Positions = Position::where(['is_active' => '1', 'software_category' => (Auth::user()->software_category ?? 'onrole')])->orderBy('id', 'DESC');

            if (Auth::user()->role !== "admin") {
                $user = User::find(Auth::user()->id);
                $ascendantIds = $user->ascendantIds();
                $Positions = $Positions->whereIn('created_by', $ascendantIds);
            }

            $Positions = $Positions->paginate('25');
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.PositionList', compact('Positions'));
        }
        return view('pages.position.PositionList', compact('Positions'));
    }

    public function getState(Request $request)
    {
        $country = $request->country;
        $state = State::where('country_id', $country)->get();
        echo '<option value="">Select State</option>';
        foreach ($state as $row) {

            echo '<option value="' . $row->id . '">' . $row->name . '</option>';
        }
    }
    public function getCity(Request $request)
    {
        //   return $request;
        $state = $request->state;
        //   return $state;
        $city = Cities::where('state_id', $state)->get();
        //   echo '<option value="">Select City</option>';
        foreach ($city as $row) {
            // echo '<option>' . $row->city_name . '</option>';
            echo '<option value="' . $row->id . '">' . $row->name . '</option>';
            // return $row->city_name;
        }
    }

    public function getPortalForm()
    {
        $portal = request('portal');

        switch ($portal) {
            case "shine":
                return view('pages.position.portal_forms.shine');
                break;
            case "clickIndia":
                return view('pages.position.portal_forms.clickIndia');
                break;
            case "monster":
                return view('pages.position.portal_forms.monster');
                break;
            case "jora":
                return view('pages.position.portal_forms.jora');
                break;
            case "naukri":
                return view('pages.position.portal_forms.naukri');
                break;
            case "jooble":
                return view('pages.position.portal_forms.jooble');
                break;
            case "timesjob":
                return view('pages.position.portal_forms.timesjob');
                break;
            case "google":
                return view('pages.position.portal_forms.google');
                break;
            case "ziprecruiter_inter":
                return view('pages.position.portal_forms.ziprecruiter');
                break;
            case "reed":
                return view('newjobportal.reed_form');
                break;
            default:
                echo "Your favorite color is neither red, blue, nor green!";
        }
    }

    public function jobPostingReport(Request $request)
    {

        $portals = Portalresponse::where('job_id', $request->positionId)->get();
        $portalsArray = Portalresponse::where('job_id', $request->positionId)->pluck('portal')->toArray();
        $allPortalsArray = Portalresponse::select('portal')->distinct()->pluck('portal')->toArray();

        $notSelectedPortals = array_diff($allPortalsArray, $portalsArray);
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.jobpostingreport', compact('portals', 'notSelectedPortals'));
        }
        return view('pages.position.jobpostingreport', compact('portals', 'notSelectedPortals'));
    }

    public function closedPosition(Request $request)
    {
        $totalPortal = 45;
        $position_name = $request->global_position_search ?? '';

        if (Auth::user()->software_category == 'partner') {

            $allocatedPositionIds = DB::table('franchise_allocations')
                ->where('user_id', Auth::user()->id)
                ->where('data_type', 'position')
                ->pluck('data_id')
                ->toArray();

            $Positions = Position::where('is_active', '1')
                ->where('is_close', 1)
                ->whereIn('id', $allocatedPositionIds)
                ->orderBy('id', 'DESC')
                ->paginate('25');
        } else {

            $Positions = Position::where(['is_active' => '1', 'software_category' => (Auth::user()->software_category ?? 'onrole'), 'is_close' => 1])->orderBy('id', 'DESC');

            if (Auth::user()->role !== "admin") {
                $user = User::find(Auth::user()->id);
                $ascendantIds = $user->ascendantIds();

                $teamIds = [Auth::user()->id, ...$ascendantIds];
                $Positions = $Positions->whereIn('created_by', $teamIds);
            }

            $Positions = $Positions->paginate('25');
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.closedpositionList', compact('Positions', 'position_name', 'totalPortal'));
        }
        return view('pages.position.closedpositionList', compact('Positions', 'position_name', 'totalPortal'));
    }

    public function holdPosition(Request $request)
    {
        $totalPortal = 45;
        $position_name = $request->global_position_search ?? '';
        $Positions = Position::where(['is_active' => '1', 'software_category' => Auth::user()->software_category ?? 'onrole', 'is_hold' => 1])->orderBy('id', 'DESC');

        if (Auth::user()->role !== "admin") {
            $user = User::find(Auth::user()->id);
            $ascendantIds = $user->ascendantIds();

            $teamIds = [Auth::user()->id, ...$ascendantIds];
            $Positions = $Positions->whereIn('created_by', $teamIds);
        }
        $Positions = $Positions->paginate('25');
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.holdpositionList', compact('Positions', 'position_name', 'totalPortal'));
        }
        return view('pages.position.holdpositionList', compact('Positions', 'position_name', 'totalPortal'));
    }
    public function showManagerList(Request $request)
    {
        $positionId = $request->position;

        $alreadyShared = Shareposition::where(['positionId' => $positionId, 'sharebyid' => Auth::user()->id])->pluck('sharetoId')->toArray();

        $managerlist = User::where(['software_category' => (Auth::user()->software_category ?? 'onrole')])->whereIn('role', ['senior_manager', 'manager', 'assistant_manager', 'talent_acquisition'])->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.managerslist', compact('managerlist', 'positionId', 'alreadyShared'));
        }
        return view('pages.position.managerslist', compact('managerlist', 'positionId', 'alreadyShared'));
    }

    public function sharedmanager(Request $request)
    {
        $managerIds = $request->manager ?? [];

        $position = SharePosition::where(['positionId' => $request->position, 'sharebyid' => Auth::user()->id])->delete();
        if (count($managerIds)) {
            foreach ($managerIds as $managerId) {
                $position = new SharePosition();
                $position->positionId = $request->position;
                $position->sharetoId = $managerId;
                $position->sharebyId = Auth::user()->id;
                $position->software_category = Auth::user()->software_category ?? 'onrole';
                $position->save();
            }
        }

        return redirect()->back()->with('success', 'Position has been shared to manager');
    }


    public function searchPosition(Request $request)
    {
        if (in_array(Auth::user()->software_category, ['partner', 'franchise-onrole'])) {
            return $this->PartnerSearchPosition($request);
        }

        $search      = trim($request->input('value', ''));
        $totalPortal = 45;
        $authUser    = Auth::user();

        $positions = Position::query()
            ->with(['client:id,name,image', 'findUserData:id,name,parent_id'])
            ->withCount([
                'portalResponses as success_count' => fn($q) => $q->where('is_success', 1),
                'portalResponses as failed_count'  => fn($q) => $q->where('is_success', 0),
                'interviewQuestions',
                'pipelineRemarks',
            ])
            ->orderByDesc('id')
            ->where('is_active', 1)
            ->where('is_hold', 0)
            ->where('software_category', $authUser->software_category);

        if ($authUser->role !== 'admin') {
            if (in_array($authUser->role, ['assistant_manager', 'talent_acquisition'])) {
                $level   = $authUser->role === 'assistant_manager' ? 1 : 2;
                $manager = getParent($authUser->id, $level);
                $teamIds = [optional($manager->parent)->id, $manager->id, ...$manager->descendantIds()];
            } elseif ($authUser->role === 'manager') {
                $teamIds = [optional($authUser->parent)->id, $authUser->id, ...$authUser->descendantIds()];
            } else {
                $teamIds = [$authUser->id, ...$authUser->descendantIds()];
            }
            $positions->whereIn('created_by', array_filter(array_unique($teamIds)));
        }

        if ($search !== '') {
            $positions->where(function ($q) use ($search) {
                if (is_numeric($search)) {
                    $q->orWhere('id', (int) $search);
                }
                $q->orWhere('position_name', 'LIKE', "%{$search}%")
                    ->orWhereHas('client', fn($c) => $c->where('name', 'LIKE', "%{$search}%"));
            });
        }

        if ($request->position_for !== null && $request->position_for !== '') {
            $positions->where('position_for', $request->position_for);
        }


        $Positions = $positions->paginate(10, ['*'], 'page', $request->input('page', 1));

        return view('pages.position.positionResult', compact('Positions', 'totalPortal'));
    }

    public function PartnerSearchPosition(Request $request)
    {
        $search      = trim($request->input('value', ''));
        $location    = trim($request->input('location', ''));
        $city        = trim($request->input('city', ''));
        $totalPortal = 45;
        $authUser    = Auth::user();

        $positions = Position::query()
            ->with(['client:id,name,image', 'findUserData:id,name,parent_id'])
            ->withCount([
                'portalResponses as success_count' => fn($q) => $q->where('is_success', 1),
                'portalResponses as failed_count'  => fn($q) => $q->where('is_success', 0),
                'interviewQuestions',
                'pipelineRemarks',
            ])
            ->orderByDesc('id');


        if ($authUser->software_category === 'partner') {
            $allocatedPositionIds = DB::table('franchise_allocations')
                ->where('user_id', $authUser->id)
                ->where('data_type', 'position')
                ->pluck('data_id')
                ->toArray();

            $positions->where('is_active', 1)
                ->where('is_hold', 0)
                ->whereIn('id', $allocatedPositionIds);
        } else {
            $positions->where('is_active', 1)
                ->where('is_hold', 0)
                ->where('software_category', $authUser->software_category);

            if ($authUser->role !== 'admin') {
                if (in_array($authUser->role, ['assistant_manager', 'talent_acquisition'])) {
                    $level   = $authUser->role === 'assistant_manager' ? 1 : 2;
                    $manager = getParent($authUser->id, $level);
                    $teamIds = [optional($manager->parent)->id, $manager->id, ...$manager->descendantIds()];
                } elseif ($authUser->role === 'manager') {
                    $teamIds = [optional($authUser->parent)->id, $authUser->id, ...$authUser->descendantIds()];
                } else {
                    $teamIds = [$authUser->id, ...$authUser->descendantIds()];
                }
                $positions->whereIn('created_by', array_filter(array_unique($teamIds)));
            }
        }


        if ($search !== '') {
            $positions->where(function ($q) use ($search) {
                if (is_numeric($search)) {
                    $q->orWhere('id', (int) $search);
                }
                $q->orWhere('position_name', 'LIKE', "%{$search}%")
                    ->orWhereHas('client', fn($c) => $c->where('name', 'LIKE', "%{$search}%"));
            });
        }

        if ($request->positionFor !== null && $request->positionFor !== '') {
            if ($request->positionFor == 'partner') {
                $positions->where('position_for', $request->positionFor);
            } elseif ($request->positionFor == 'franchise-onrole') {
                $positions->where('software_category', 'franchise-onrole')->where('position_for', null);
            } else {
                $positions->where('software_category', ['franchise-onrole', 'partner']);
            }
        }

        if ($location !== '') {
            $positions->where('states', $location);
        }

        if ($city !== '') {
            $positions->where('city', $city);
        }


        $hasFilter = $search !== '' || $location !== '' || $city !== '';
        if ($hasFilter && (clone $positions)->count() === 0) {
            if ($request->ajax()) {
                return response()->json(['not_found' => true], 404);
            }
            abort(404);
        }


        $baseQuery  = clone $positions;
        $itCount    = (clone $baseQuery)->where('industry', 'IT-Software / Software Services')->count();
        $nonItCount = (clone $baseQuery)->where('industry', '!=', 'IT-Software / Software Services')->count();
        $totalCount = (clone $baseQuery)->count();


        $Positions = $positions->paginate(10, ['*'], 'page', $request->input('page', 1));

        $isPartnerView = in_array($authUser->software_category, ['partner', 'franchise-onrole']);
        $view = $isPartnerView
            ? 'partner.pages.position.positionResult'
            : 'pages.position.positionResult';

        if ($request->ajax()) {
            return response()->json([
                'html'       => view($view, compact('Positions', 'totalPortal'))->render(),
                'itCount'    => $itCount,
                'nonItCount' => $nonItCount,
                'totalCount' => $totalCount,
            ]);
        }

        return view($view, compact('Positions', 'totalPortal'));
    }


    public function getTemplate()
    {
        $template = JobDescription::orderBy('id', 'DESC')->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.job_descriptions.job_template', compact('template'));
        }
        return view('pages.job_descriptions.job_template', compact('template'));
    }

    public function refreshCache($param)
    {
        return $param;
    }

    public function getSpecilization(Request $request)
    {

        $specilization = NewShineEducationStream::where('degree_id', $request->shine_study_field_grouping_id)->get();
        if (!empty($specilization)) {
            foreach ($specilization as $value) {
                echo "<option value='{$value->id}'>{$value->specialization}</option>";
            }
        } else {
            echo "<option value='-'>All</option>";
        }
    }

    public function getIndustry(Request $request)
    {
        $area = NewMonsterFieldArea::where('industry_id', $request->monster_industry_id)->get();
        foreach ($area as $value) {
            echo "<option value='{$value->category_function_id}'>{$value->category_function_name}</option>";
        }
    }

    public function showQuestionAnswer(Request $request)
    {
        $position = $request->position;
        $data = InterviewQuestions::where('position_id', $position)->first();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.qnaList', compact('position', 'data'));
        }
        return view('pages.position.qnaList', compact('position', 'data'));
    }

    public function show_posting_status(Request $request)
    {
        $result = logo();
        $postingData = PortalResponse::where('job_id', $request->position)
            ->select('portal', 'is_success', 'response')
            ->orderBy('is_success', 'desc')
            ->get();

        $responseData = [];

        foreach ($postingData as $d) {
            $entry = [
                'portal' => $d->portal,
                'is_success' => $d->is_success,
                'response' => $d->response,
            ];

            if (isset($result[$d->portal])) {
                $entry['url'] = $result[$d->portal];
                unset($result[$d->portal]);
            } else {
                $entry['url'] = null; // Or any default value for URLs that are not found
            }

            $responseData[] = $entry;
        }

        // Appending remaining URLs from $result
        foreach ($result as $portal => $url) {
            $responseData[] = [
                'portal' => $portal,
                'url' => $url,
                // You can set other fields here if needed
            ];
        }

        return response()->json($responseData);
    }

    public function saveQuestionAndAnswer(Request $request)
    {

        $qna = InterviewQuestions::firstOrNew(array('position_id' => $request->position));
        $qna->questions = $request->questions;
        $qna->answers = $request->answer;
        $qna->created_by = Auth::user()->id;

        $qna->save();
        return back()->with('success', 'Question Answer saved successfully.');
    }


    public function recreate_position(Request $request)
    {
        try {
            $position = Position::findOrFail($request->positionId);
            $newPosition = $position->replicate();
            $newPosition->is_close = 0;
            $newPosition->is_hold = 0;
            $newPosition->created_by = Auth::id();
            $newPosition->created_at = now();
            $newPosition->updated_at = now();
            $newPosition->save();
            Cache::flush();
            return response()->json([
                'success' => true,
                'new_id' => $newPosition->id
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    function positionMarkGlobal(Request $request)
    {
        $position = Position::find($request->position_id);
        $position->is_position_global = 1;
        $position->save();
        return 1;
    }

    public function globalPosition(Request $request)
    {
        $totalPortal = 45;
        $position_name = $request->global_position_search ?? '';

        if (Auth::user()->software_category == 'partner') {

            $allocatedPositionIds = DB::table('franchise_allocations')
                ->where('user_id', Auth::user()->id)
                ->where('data_type', 'position')
                ->pluck('data_id')
                ->toArray();

            $Positions = Position::where('is_active', '1')
                ->where('is_position_global', 1)
                ->whereIn('id', $allocatedPositionIds)
                ->orderBy('id', 'DESC')
                ->paginate('25');
        } else {

            $Positions = Position::where(['is_active' => '1', 'is_position_global' => 1])
                ->where('software_category', Auth::user()->software_category ?? 'onrole')
                ->orderBy('id', 'DESC')
                ->paginate('25');
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.globalpositionList', compact('Positions', 'position_name', 'totalPortal'));
        }
        return view('pages.position.globalpositionList', compact('Positions', 'position_name', 'totalPortal'));
    }

    public function generateAndSaveQna(Request $request)
    {
        set_time_limit(180);

        $request->validate([
            'position' => 'required',
            'language' => 'required|string',
        ]);

        $position = Position::find($request->position);
        if (!$position) {
            return back()->with('error', 'Position not found');
        }

        $payload = [
            "positions" => [$position->position_name],
            "amount" => 10,
            "modelName" => "llama-3.1-8b-instant",
            "streaming" => false,
            "language" => $request->language,
        ];

        $response = Http::timeout(120)
            ->connectTimeout(30)
            ->post('https://astro-buddy.in/AI/qna-generate', $payload);

        if (!$response->successful()) {
            return back()->with('error', 'AI service timeout or failure');
        }

        $apiData = $response->json();

        if (!isset($apiData['data'][0]['qna'])) {
            return back()->with('error', 'Invalid AI response format');
        }

        $questions = [];
        $answers = [];

        foreach ($apiData['data'][0]['qna'] as $item) {
            $questions[] = $item['question'];
            $answers[] = $item['answer'];
        }

        $qna = InterviewQuestions::firstOrNew([
            'position_id' => $position->id
        ]);

        $qna->questions = $questions;
        $qna->answers = $answers;
        $qna->created_by = Auth::id();
        $qna->save();

        return back()->with('success', 'AI Question Answer generated & saved successfully.');
    }


    public function ajaxStates(Request $request)
    {
        $q = $request->q ?? '';
        $states = State::select('id', 'name')
            ->when($q, fn($query) => $query->where('name', 'LIKE', "%{$q}%"))
            ->orderBy('name')
            ->limit(15)
            ->get();

        return response()->json($states);
    }

    public function ajaxCities(Request $request)
    {
        $q       = $request->q        ?? '';
        $stateId = $request->state_id ?? null;

        $cities = Cities::select('cities.id', 'cities.name', 'states.name as state_name')
            ->join('states', 'states.id', '=', 'cities.state_id')
            ->when($q, fn($query) => $query->where('cities.name', 'LIKE', "%{$q}%"))
            ->when($stateId, fn($query) => $query->where('cities.state_id', $stateId))
            ->orderBy('cities.name')
            ->limit(15)
            ->get();

        return response()->json($cities);
    }

    public function getPositionWeekly(Request $request)
    {
        $date = $request->date
            ? Carbon::parse($request->date)->startOfDay()
            : now()->subDays(7)->startOfDay();

        $positions = Position::select(
            'position_name',
            'software_category'
        )
            ->whereDate('created_at', $date)
            ->orderBy('position_name')
            ->get();

        return response()->json([
            'status' => true,
            'date' => $date->toDateString(),
            'count' => $positions->count(),
            'data' => $positions
        ]);
    }
}
