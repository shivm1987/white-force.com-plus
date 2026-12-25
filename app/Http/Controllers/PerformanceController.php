<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\Candidate;
use Illuminate\Support\Facades\Auth;

class PerformanceController extends Controller
{

    public function franchiseList(Request $request)
    {
        $authUser  = Auth::user();
        $softCat   = $authUser->software_category;
        $status    = in_array($request->status, ['active', 'inactive', 'deactive', 'leave'], true) ? $request->status : 'all';
        $month     = $request->month ?? null;
        $franchise = $request->franchise ?? null;

        // ── Team IDs ── senior roles ko saare franchise (Franchise Users Report jaisa), baaki roles ko sirf apni team
        if (in_array($authUser->role, ['admin', 'business_head', 'general_manager', 'senior_manager'])) {
            $teamIds = null;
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

        // ── Date range (joining_date par lagta hai) ───────────────
        $startDate = $endDate = null;
        if ($month) {
            $dates = explode(' - ', $month);
            if (count($dates) === 2) {
                $startDate = Carbon::createFromFormat('d/m/Y', trim($dates[0]))->startOfDay();
                $endDate   = Carbon::createFromFormat('d/m/Y', trim($dates[1]))->endOfDay();
            }
        }

        // ── Status rule: card count, filter aur table badge teeno isi ek CASE se bante hain ──
        $m3 = now()->subDays(90)->startOfDay()->toDateTimeString();
        $m6 = now()->subDays(180)->startOfDay()->toDateTimeString();

        $statusSql = "CASE
            WHEN users.is_active = 0 THEN 'leave'
            WHEN lw.last_work_date >= ? THEN 'active'
            WHEN lw.last_work_date >= ? THEN 'inactive'
            ELSE 'deactive'
        END";

        // Last work = batch header file + date dono bhare hon, unki max date
        $lastWork = DB::table('pipelines')
            ->whereNotNull('batch_header_file')->where('batch_header_file', '!=', '')
            ->whereNotNull('batch_header_date')
            ->groupBy('created_by')
            ->selectRaw('created_by, MAX(batch_header_date) AS last_work_date');

        // Total joining + total business
        $joinings = DB::table('pipelines')
            ->where('is_joined', 1)
            ->where('software_category', $softCat)
            ->whereNotNull('joining_date')
            ->when($startDate && $endDate, fn($q) => $q->whereBetween('joining_date', [$startDate, $endDate]))
            ->groupBy('created_by')
            ->selectRaw('created_by, COUNT(*) AS joining_count, SUM(offerd_ctc) AS total_business');

        $scope = User::query()->toBase()
            ->where('users.software_category', $softCat)
            ->when($teamIds !== null, fn($q) => $q->whereIn('users.id', $teamIds));

        $franchiseOptions = (clone $scope)->select('users.id', 'users.name')->orderBy('users.name')->get();

        $base = (clone $scope)
            ->leftJoinSub($lastWork, 'lw', 'lw.created_by', '=', 'users.id')
            ->when($franchise, fn($q) => $q->where('users.id', $franchise));

        // ── Cards (status filter lagne par bhi card count same rahenge) ──
        $counts = (clone $base)
            ->selectRaw("{$statusSql} AS f_status, COUNT(*) AS cnt", [$m3, $m6])
            ->groupBy('f_status')
            ->pluck('cnt', 'f_status');

        $stats = [
            'all'      => (int) $counts->sum(),
            'active'   => (int) ($counts['active'] ?? 0),
            'inactive' => (int) ($counts['inactive'] ?? 0),
            'deactive' => (int) ($counts['deactive'] ?? 0),
            'leave'    => (int) ($counts['leave'] ?? 0),
        ];

        // ── Table ─────────────────────────────────────────────────
        $franchises = (clone $base)
            ->leftJoinSub($joinings, 'jn', 'jn.created_by', '=', 'users.id')
            ->when($status !== 'all', fn($q) => $q->whereRaw("{$statusSql} = ?", [$m3, $m6, $status]))
            ->select('users.id', 'users.name', 'users.created_at', 'lw.last_work_date')
            ->selectRaw('COALESCE(jn.joining_count, 0) AS joining_count')
            ->selectRaw('COALESCE(jn.total_business, 0) AS total_business')
            ->selectRaw("{$statusSql} AS f_status", [$m3, $m6])
            // Active pehle, phir inactive, deactive, aakhir me leave
            ->orderByRaw("CASE
                WHEN users.is_active = 0 THEN 4
                WHEN lw.last_work_date >= ? THEN 1
                WHEN lw.last_work_date >= ? THEN 2
                ELSE 3
            END", [$m3, $m6])
            ->orderByDesc('total_business')
            ->orderByDesc('joining_count')
            ->orderBy('users.id')
            ->paginate(25)
            ->withQueryString();

        return view('partner.performance.franchise-list', compact(
            'franchises',
            'franchiseOptions',
            'stats',
            'status',
            'month',
            'franchise'
        ));
    }

    // public function franchiseList(Request $request)
    // {
    //     $authUser  = Auth::user();
    //     $status    = $request->status ?? 'all';
    //     $month     = $request->month ?? null;
    //     $franchise = $request->franchise ?? null;
    //     $softCat   = $authUser->software_category;

    //     // ── Team IDs ──────────────────────────────────────────────
    //     if ($authUser->role === 'admin') {
    //         $teamIds = null;
    //     } elseif (in_array($authUser->role, ['business_head', 'general_manager', 'senior_manager'])) {
    //         $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
    //     } elseif ($authUser->role === 'manager') {
    //         $teamIds = array_unique([$authUser->parent->id, $authUser->id, ...$authUser->descendantIds()]);
    //     } elseif ($authUser->role === 'assistant_manager') {
    //         $manager = getParent($authUser->id, 1);
    //         $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
    //     } elseif ($authUser->role === 'talent_acquisition') {
    //         $manager = getParent($authUser->id, 2);
    //         $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
    //     } else {
    //         $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
    //     }

    //     // ── Date range ────────────────────────────────────────────
    //     $startDate = $endDate = null;
    //     if ($month) {
    //         $dates = explode(' - ', $month);
    //         if (count($dates) === 2) {
    //             $startDate = Carbon::createFromFormat('d/m/Y', trim($dates[0]))->startOfDay();
    //             $endDate   = Carbon::createFromFormat('d/m/Y', trim($dates[1]))->endOfDay();
    //         }
    //     }

    //     // ── Thresholds ────────────────────────────────────────────
    //     $threeMonthsAgo = now()->subDays(90)->startOfDay()->toDateTimeString();
    //     $sixMonthsAgo   = now()->subDays(180)->startOfDay()->toDateTimeString();


    //     // ── Base user query (no status filter — for counts) ───────
    //     $baseQuery = User::where('users.software_category', $softCat)
    //         ->when($teamIds !== null, fn($q) => $q->whereIn('users.id', $teamIds))
    //         ->when($franchise, fn($q) => $q->where('users.id', $franchise));

    //     // ── All user IDs in scope (for pipeline-based counts) ─────
    //     $allUserIds = (clone $baseQuery)->pluck('users.id')->toArray();

    //     $lastWorkDates = Pipeline::whereNotNull('batch_header_file')
    //         ->whereIn('created_by', $allUserIds)
    //         ->groupBy('created_by')
    //         ->selectRaw('created_by, MAX(batch_header_date) as last_work_date')
    //         ->pluck('last_work_date', 'created_by');

    //     $total = User::where('software_Category', Auth::user()->software_category)->count();

    //     $activeIds    = [];
    //     $nonActiveIds = [];
    //     $deactiveIds  = [];

    //     foreach ($allUserIds as $userId) {
    //         if (!isset($lastWorkDates[$userId])) {
    //             $deactiveIds[] = $userId;
    //         } elseif ($lastWorkDates[$userId] >= $threeMonthsAgo) {
    //             $activeIds[] = $userId;
    //         } elseif ($lastWorkDates[$userId] >= $sixMonthsAgo) {
    //             $nonActiveIds[] = $userId;
    //         } else {
    //             $deactiveIds[] = $userId;
    //         }
    //     }

    //     $activeCount    = count($activeIds);
    //     $nonActiveCount = count($nonActiveIds);
    //     $deactiveCount  = count($deactiveIds);
    //     $totalCount     = count($allUserIds);

    //     if ($status === 'active') {
    //         $baseQuery->whereIn('users.id', $activeIds);
    //     } elseif ($status === 'non-active') {
    //         $baseQuery->whereIn('users.id', $nonActiveIds);
    //     } elseif ($status === 'deactive') {
    //         $baseQuery->whereIn('users.id', $deactiveIds);
    //     }

    //     $joinedCount = Pipeline::where('is_joined', 1)
    //         ->where('software_category', $softCat)
    //         ->whereNotNull('joining_date')
    //         ->when($teamIds !== null, fn($q) => $q->whereIn('created_by', $teamIds))
    //         ->when($franchise, fn($q) => $q->where('created_by', $franchise))
    //         ->when(
    //             $startDate && $endDate,
    //             fn($q) => $q->whereBetween('joining_date', [$startDate, $endDate])
    //         )
    //         ->count();

    //     $franchises = (clone $baseQuery)
    //         ->leftJoin('pipelines', function ($join) use ($softCat, $startDate, $endDate) {
    //             $join->on('users.id', '=', 'pipelines.created_by')
    //                 ->where('pipelines.is_joined', 1)
    //                 ->where('pipelines.software_category', $softCat)
    //                 ->whereNotNull('pipelines.joining_date');
    //             if ($startDate && $endDate) {
    //                 $join->whereBetween('pipelines.joining_date', [$startDate, $endDate]);
    //             }
    //         })
    //         ->select(
    //             'users.id',
    //             'users.name',
    //             'users.email',
    //             'users.contact',
    //             'users.is_active',
    //             'users.created_at',
    //             DB::raw('COUNT(pipelines.id) as joining_count'),
    //             DB::raw('SUM(pipelines.offerd_ctc) as total_business')
    //         )
    //         ->groupBy(
    //             'users.id',
    //             'users.name',
    //             'users.email',
    //             'users.contact',
    //             'users.is_active',
    //             'users.created_at'
    //         )
    //         ->orderByRaw('COALESCE(SUM(pipelines.offerd_ctc), 0) DESC')
    //         ->paginate(25)
    //         ->appends($request->all());

    //     $lastActiveDates = $lastWorkDates; // already ready hai upar se

    //     // ── Franchise dropdown ────────────────────────────────────
    //     $franchiseOptions = User::where('software_category', $softCat)
    //         ->when($teamIds !== null, fn($q) => $q->whereIn('id', $teamIds))
    //         ->select('id', 'name', 'profile_image')
    //         ->orderBy('name')
    //         ->get();

    //     return view('partner.performance.franchise-list', compact(
    //         'franchise',
    //         'month',
    //         'franchiseOptions',
    //         'franchises',
    //         'status',
    //         'activeCount',
    //         'nonActiveCount',
    //         'deactiveCount',
    //         'totalCount',
    //         'joinedCount',
    //         'lastActiveDates',
    //         'total'
    //     ));
    // }

    public function threeMonthAnalysis(Request $request)
    {
        $user = auth()->user();
        $months = collect([2, 1, 0])->map(fn($i) => now()->subMonths($i));

        $franchises = User::where('software_category', $user->software_category)
            ->whereNotIn('role', ['admin', 'business_head', 'general_manager'])
            ->where('is_active', 1)
            ->get(['id', 'name']);

        $analysis = $franchises->map(function ($franchise) use ($months) {
            $monthlyData = $months->map(function ($month) use ($franchise) {
                $positions = Position::where('created_by', $franchise->id)
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count();

                $joined = DB::table('pipelines')
                    ->where('created_by', $franchise->id)
                    ->where('is_joined', 1)
                    ->whereNotNull('joining_date')
                    ->whereYear('joining_date', $month->year)
                    ->whereMonth('joining_date', $month->month)
                    ->count();

                return [
                    'label'     => $month->format('M Y'),
                    'positions' => $positions,
                    'joined'    => $joined,
                ];
            });

            return [
                'franchise'   => $franchise,
                'monthly'     => $monthlyData,
                'total_pos'   => $monthlyData->sum('positions'),
                'total_join'  => $monthlyData->sum('joined'),
            ];
        })
            ->sortByDesc('total_join')
            ->values();

        $monthLabels = $months->map(fn($m) => $m->format('M Y'))->values();

        return view('partner.performance.three-month-analysis', compact('analysis', 'monthLabels'));
    }


    public function workHistory(Request $request)
    {
        $franchiseId = $request->franchise_id ?? null;
        $candidateId = $request->candidate_id ?? null;
        $month       = $request->month ?? now()->month;
        $year        = $request->year  ?? now()->year;

        $franchises = User::where('software_category', auth()->user()->software_category)->where('is_active', 1)->orderBy('name')->get(['id', 'name']);

        if ($franchiseId) {
            $franchiseIds = [$franchiseId];
        } else {
            $franchiseIds = $franchises->pluck('id')->toArray();
        }

        $allHistory = DB::table('pipelines')
            ->leftJoin('candidates', 'pipelines.candidate_id', '=', 'candidates.id')
            ->leftJoin('positions',  'pipelines.position_id',  '=', 'positions.id')
            ->whereIn('pipelines.created_by', $franchiseIds)
            ->where('pipelines.is_joined', 1)
            ->whereYear('pipelines.joining_date', $year)
            ->whereMonth('pipelines.joining_date', $month)
            ->select(
                'pipelines.id',
                'pipelines.status',
                'pipelines.joining_date',
                'pipelines.created_at as pipeline_date',
                'pipelines.created_by',
                'candidates.name as candidate_name',
                'candidates.mobile as candidate_mobile',
                'positions.position_name as position_title',
                'pipelines.joining_date',
            )
            ->orderByDesc('pipelines.created_at')
            ->paginate(20)
            ->appends($request->all());


        $franchiseMap = $franchises->pluck('name', 'id');
        $allHistory->getCollection()->transform(function ($row) use ($franchiseMap) {
            $row->franchise_name = $franchiseMap[$row->created_by] ?? '—';
            return $row;
        });


        $statusSummary = DB::table('pipelines')
            ->whereIn('created_by', $franchiseIds)
            ->where('is_joined', 1)
            ->whereYear('joining_date', $year)
            ->whereMonth('joining_date', $month)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // ── Candidate History ──
        $candidateHistory  = null;
        $selectedCandidate = null;
        if ($candidateId) {
            $candidateHistory = DB::table('pipelines')
                ->join('positions', 'pipelines.position_id', '=', 'positions.id')
                ->leftJoin('users', 'pipelines.created_by', '=', 'users.id')
                ->where('pipelines.candidate_id', $candidateId)
                ->select(
                    'pipelines.id',
                    'pipelines.status',
                    'pipelines.joining_date',
                    'pipelines.created_at',
                    'positions.position_name as position_title',
                    'positions.client_id',
                    'users.name as franchise_name',
                    'pipelines.joining_date',
                )
                ->orderByDesc('pipelines.created_at')
                ->get();


            $clientIds = $candidateHistory->pluck('client_id')->filter()->unique()->toArray();
            $clientMap = DB::table('clients')
                ->whereIn('id', $clientIds)
                ->pluck('name', 'id');

            $candidateHistory->transform(function ($row) use ($clientMap) {
                $row->client_name = $clientMap[$row->client_id] ?? '—';
                return $row;
            });

            $selectedCandidate = Candidate::find($candidateId, ['id', 'name', 'mobile', 'email']);
        }

        return view('partner.performance.work-history', compact(
            'allHistory',
            'candidateHistory',
            'selectedCandidate',
            'franchises',
            'franchiseId',
            'candidateId',
            'month',
            'year',
            'statusSummary'
        ));
    }


    public function joiningReport(Request $request)
    {
        $authUser = auth()->user();
        // ── 1. Role-based team scope ──────────────────────────────────────────
        if ($authUser->role === 'admin') {
            $teamIds = null; // all franchise users visible
        } elseif (in_array($authUser->role, ['business_head', 'general_manager', 'senior_manager'])) {
            $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
        } elseif ($authUser->role === 'manager') {
            $teamIds = array_unique(array_filter([optional($authUser->parent)->id, $authUser->id, ...$authUser->descendantIds()]));
        } elseif (in_array($authUser->role, ['assistant_manager', 'talent_acquisition'])) {
            $manager = getParent($authUser->id, $authUser->role === 'assistant_manager' ? 1 : 2);
            $teamIds = $manager
                ? array_unique(array_filter([optional($manager->parent)->id, $manager->id, ...$manager->descendantIds()]))
                : [$authUser->id];
        } else {
            $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
        }

        // ── 2. Filters ────────────────────────────────────────────────────────
        $dateRange   = $request->date_range ?? null;
        $startDate   = null;
        $endDate     = null;

        if ($dateRange && str_contains($dateRange, ' - ')) {
            try {
                [$start, $end] = explode(' - ', $dateRange);
                $startDate = \Carbon\Carbon::createFromFormat('d/m/Y', trim($start))->startOfDay();
                $endDate   = \Carbon\Carbon::createFromFormat('d/m/Y', trim($end))->endOfDay();
            } catch (\Throwable $e) {
                $startDate = $endDate = null;
            }
        }

        $selectedUser = $request->input('user');

        // ── 3. Franchise list scoped to team ──────────────────────────────────
        $franchiseQuery = User::where('software_category', Auth::user()->software_category)
            ->where('is_active', 1)
            ->orderBy('name');

        if ($teamIds !== null) {
            $franchiseQuery->whereIn('id', $teamIds);
        }

        $franchises   = $franchiseQuery->get(['id', 'name']);
        $franchiseIds = $franchises->pluck('id')->toArray();
        $franchiseMap = $franchises->pluck('name', 'id');

        // ── 4. Users dropdown (same scope) ───────────────────────────────────
        $users = $franchises; // already scoped — reuse

        // ── 5. Summary query ──────────────────────────────────────────────────
        $summaryQuery = DB::table('pipelines')
            ->leftJoin('positions', 'pipelines.position_id', '=', 'positions.id')
            ->whereIn('pipelines.created_by', $franchiseIds)
            ->where('pipelines.is_joined', 1);

        if ($startDate && $endDate) {
            $summaryQuery->whereBetween('pipelines.joining_date', [$startDate, $endDate]);
        }
        if ($selectedUser) {
            $summaryQuery->where('pipelines.created_by', $selectedUser);
        }

        $summary = $summaryQuery->select(
            'pipelines.created_by as franchise_id',
            'positions.position_name',
            DB::raw('COUNT(*) as total_joining'),
            DB::raw('MIN(pipelines.joining_date) as first_joining'),
            DB::raw('MAX(pipelines.joining_date) as last_joining'),
        )
            ->groupBy('pipelines.created_by', 'positions.position_name')
            ->orderBy('pipelines.created_by')
            ->get();

        // ── 6. Franchise-wise totals ──────────────────────────────────────────
        $totalQuery = DB::table('pipelines')->whereIn('created_by', $franchiseIds)->where('is_joined', 1);

        if ($startDate && $endDate) {
            $totalQuery->whereBetween('joining_date', [$startDate, $endDate]);
        }
        if ($selectedUser) {
            $totalQuery->where('created_by', $selectedUser);
        }

        $franchiseTotals = $totalQuery
            ->select('created_by as franchise_id', DB::raw('COUNT(*) as total'))
            ->groupBy('created_by')
            ->pluck('total', 'franchise_id');

        $grouped = $summary->groupBy('franchise_id');

        return view('partner.performance.joining-report', compact(
            'grouped',
            'franchiseMap',
            'franchiseTotals',
            'dateRange',
            'startDate',
            'endDate',
            'users',
            'selectedUser'
        ));
    }

    private const ALLOWED_ROLES = ['admin', 'business_head', 'general_manager', 'senior_manager'];

    public function franchiseUserReport(Request $request)
    {
        abort_unless(in_array(auth()->user()->role, self::ALLOWED_ROLES, true), 403);

        $request->validate([
            'from_date' => 'nullable|date_format:Y-m-d',
            'to_date'   => 'nullable|date_format:Y-m-d|after_or_equal:from_date',
            'date_by'   => 'nullable|in:created_at,last_work',
            'status'    => 'nullable|in:active,inactive,deactive,non_active',
            'search'    => 'nullable|string|max:100',
        ]);

        // pipelines ke columns. Agar tumhare yahan "new_batch_header_*" use hote hain to sirf ye 2 naam badlo.
        $fileCol = 'batch_header_file';
        $dateCol = 'batch_header_date';

        $m3 = now()->subDays(90)->startOfDay()->toDateTimeString();   // 90 days
        $m6 = now()->subDays(180)->startOfDay()->toDateTimeString();  // 180 days

        // Working = file aur date dono bhari hon. Last work date = unki max date.
        $lastWork = DB::table('pipelines')
            ->whereNotNull($fileCol)->where($fileCol, '!=', '')
            ->whereNotNull($dateCol)
            ->groupBy('created_by')
            ->selectRaw("created_by, MAX({$dateCol}) AS last_work_date");

        $dateBy   = $request->input('date_by', 'created_at');
        $fromDate = $request->input('from_date');
        $toDate   = $request->input('to_date');
        $dateExpr = $dateBy === 'last_work' ? 'lw.last_work_date' : 'users.created_at';

        $base = DB::table('users')
            ->leftJoinSub($lastWork, 'lw', 'lw.created_by', '=', 'users.id')
            ->where('users.software_category', 'franchise-onrole')
            ->when($fromDate, fn($q, $d) => $q->whereRaw("{$dateExpr} >= ?", [$d . ' 00:00:00']))
            ->when($toDate, fn($q, $d) => $q->whereRaw("{$dateExpr} <= ?", [$d . ' 23:59:59']))
            ->when($request->search, function ($q, $s) {
                $q->where(function ($w) use ($s) {
                    $w->where('users.name', 'like', "%{$s}%")
                        ->orWhere('users.email', 'like', "%{$s}%")
                        ->orWhere('users.contact', 'like', "%{$s}%");
                });
            });

        $stats = (clone $base)
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('SUM(users.is_active = 1 AND lw.last_work_date >= ?) AS active', [$m3])
            ->selectRaw('SUM(users.is_active = 0) AS non_active')
            ->selectRaw('SUM(users.is_active = 1 AND lw.last_work_date < ? AND lw.last_work_date >= ?) AS inactive', [$m3, $m6])
            ->selectRaw('SUM(users.is_active = 1 AND (lw.last_work_date IS NULL OR lw.last_work_date < ?)) AS deactive', [$m6])
            ->first();

        $users = (clone $base)
            ->when($request->status, function ($q, $s) use ($m3, $m6) {
                switch ($s) {
                    case 'active':
                        $q->where('users.is_active', 1);
                        break;
                    case 'non_active':
                        $q->where('users.is_active', 0);
                        break;
                    case 'inactive':
                        $q->where('users.is_active', 1)->where('lw.last_work_date', '<', $m3)->where('lw.last_work_date', '>=', $m6);
                        break;
                    case 'deactive':
                        $q->where('users.is_active', 1)
                            ->where(fn($w) => $w->whereNull('lw.last_work_date')->orWhere('lw.last_work_date', '<', $m6));
                        break;
                }
            })
            // Working pehle, phir inactive, deactive, aur aakhir me non-active accounts
            ->orderByRaw("
                CASE
                    WHEN users.is_active = 1 AND lw.last_work_date >= ? THEN 1
                    WHEN users.is_active = 1 AND lw.last_work_date >= ? THEN 2
                    WHEN users.is_active = 1 THEN 3
                    ELSE 4
                END
            ", [$m3, $m6])
            ->orderByDesc('lw.last_work_date')   // group ke andar latest kaam wala upar
            ->orderByDesc('users.id')            // same date ho to naya user upar
            ->select([
                'users.id',
                'users.name',
                'users.email',
                'users.contact',
                'users.designation',
                'users.dob',
                'users.is_active',
                'users.created_at',
                'lw.last_work_date',
            ])
            ->paginate(25)->withQueryString();

        $m3c = Carbon::parse($m3);
        $m6c = Carbon::parse($m6);

        $users->getCollection()->transform(function ($u) use ($m3c, $m6c) {
            $u->account_status = $u->is_active ? 'active' : 'non_active';

            $la = $u->last_work_date ? Carbon::parse($u->last_work_date) : null;
            $u->idle_days = $la ? (int) $la->diffInDays(now()) : null;

            if (!$u->is_active) {
                $u->work_status = null;
            } elseif (!$la || $la->lt($m6c)) {
                $u->work_status = 'deactive';
            } elseif ($la->lt($m3c)) {
                $u->work_status = 'inactive';
            } else {
                $u->work_status = 'working';
            }

            return $u;
        });

        return view('partner.reports.whats_app.franchise_user_report', compact('users', 'stats', 'fromDate', 'toDate', 'dateBy'));
    }
}
