<?php

namespace App\Http\Controllers;

use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FranchisePerformanceController extends Controller
{
    // CV upload = batch_header_file bhari ho + batch_header_date ho
    private const CV = "(p.batch_header_file IS NOT NULL AND p.batch_header_file <> '' AND p.batch_header_date IS NOT NULL)";

    public const STATUS_LABELS = FranchiseRemarkController::STATUSES;

    public function index(Request $request)
    {
        abort_unless(FranchiseRemarkController::isSenior(Auth::user()), 403);

        $request->validate([
            'from'      => 'nullable|date_format:Y-m-d',
            'to'        => 'nullable|date_format:Y-m-d',
            'franchise' => 'nullable|integer',
        ]);

        $to   = $request->input('to') ?: now()->toDateString();
        $from = $request->input('from') ?: now()->subDays(29)->toDateString();
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }
        $fromDt = $from . ' 00:00:00';
        $toDt   = $to . ' 23:59:59';
        $hours  = max(1, (int) config('services.franchise_cv.deadline_hours', 48));
        $cv     = self::CV;

        // Franchise users (senior wale bahar)
        $allFranchises = DB::table('users')
            ->where('software_category', 'franchise-onrole')
            ->where('is_active', 1)
            ->whereNotIn('id', FranchiseRemarkController::SENIOR_IDS)
            ->where(fn($q) => $q->whereNull('role')->orWhereNotIn('role', FranchiseRemarkController::SENIOR_ROLES))
            ->orderBy('name')
            ->get(['id', 'name']);

        $names    = $allFranchises->pluck('name', 'id');
        $selected = $request->filled('franchise') && $names->has((int) $request->franchise) ? (int) $request->franchise : null;
        $ids      = $selected ? [$selected] : $allFranchises->pluck('id')->map(fn($i) => (int) $i)->all();
        $idsSafe  = $ids ?: [0];

        // 1. Pipeline activity (date range me)
        $pipe = DB::table('pipelines as p')
            ->whereIn('p.created_by', $idsSafe)
            ->where(fn($q) => $q->whereBetween('p.created_at', [$fromDt, $toDt])
                ->orWhereBetween('p.batch_header_date', [$fromDt, $toDt]))
            ->groupBy('p.created_by')
            ->selectRaw("
                p.created_by,
                SUM(CASE WHEN p.created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) AS candidates,
                SUM(CASE WHEN $cv AND p.batch_header_date BETWEEN ? AND ? THEN 1 ELSE 0 END) AS cvs,
                COUNT(DISTINCT CASE WHEN $cv AND p.batch_header_date BETWEEN ? AND ? THEN p.position_id END) AS cv_positions,
                MAX(p.created_at) AS last_activity
            ", [$fromDt, $toDt, $fromDt, $toDt, $fromDt, $toDt])
            ->get()
            ->keyBy('created_by');

        // 2. Requirements engaged + abhi overdue (same rule as CV Upload Alerts)
        $threads = DB::table('position_franchise_threads as t')
            ->join('positions as pos', 'pos.id', '=', 't.position_id')
            ->whereIn('t.franchise_user_id', $idsSafe)
            ->groupBy('t.franchise_user_id')
            ->selectRaw("
                t.franchise_user_id,
                COUNT(*) AS engaged,
                SUM(CASE WHEN COALESCE(pos.is_close, 0) = 0 AND COALESCE(pos.is_hold, 0) = 0
                    AND t.work_status NOT IN ('on_hold', 'closed')
                    AND t.created_at <= ?
                    AND NOT EXISTS (
                        SELECT 1 FROM pipelines p
                        WHERE p.position_id = t.position_id AND p.created_by = t.franchise_user_id AND $cv
                    ) THEN 1 ELSE 0 END) AS overdue
            ", [now()->subHours($hours)->toDateTimeString()])
            ->get()
            ->keyBy('franchise_user_id');

        // 3. Tag hone se pehle CV tak ka average time (ghante)
        $firstCv = DB::table('pipelines as p')
            ->whereRaw($cv)
            ->whereIn('p.created_by', $idsSafe)
            ->groupBy('p.position_id', 'p.created_by')
            ->selectRaw('p.position_id, p.created_by, MIN(p.batch_header_date) AS first_cv');

        $speed = DB::table('position_franchise_threads as t')
            ->joinSub($firstCv, 'fc', function ($j) {
                $j->on('fc.position_id', '=', 't.position_id')->on('fc.created_by', '=', 't.franchise_user_id');
            })
            ->whereColumn('fc.first_cv', '>=', 't.created_at')
            ->whereIn('t.franchise_user_id', $idsSafe)
            ->groupBy('t.franchise_user_id')
            ->selectRaw('t.franchise_user_id, AVG(TIMESTAMPDIFF(HOUR, t.created_at, fc.first_cv)) AS avg_hours')
            ->pluck('avg_hours', 'franchise_user_id');

        // 4. Working status distribution
        $statusCounts = DB::table('position_franchise_threads')
            ->whereIn('franchise_user_id', $idsSafe)
            ->groupBy('work_status')
            ->selectRaw('work_status, COUNT(*) AS c')
            ->pluck('c', 'work_status');

        // 5. Daily CV trend
        $trendRaw = DB::table('pipelines as p')
            ->whereIn('p.created_by', $idsSafe)
            ->whereRaw($cv)
            ->whereBetween('p.batch_header_date', [$fromDt, $toDt])
            ->groupBy(DB::raw('DATE(p.batch_header_date)'))
            ->selectRaw('DATE(p.batch_header_date) AS d, COUNT(*) AS c')
            ->pluck('c', 'd');

        $trend = ['labels' => [], 'values' => []];
        foreach (CarbonPeriod::create($from, $to) as $day) {
            $trend['labels'][] = $day->format('d M');
            $trend['values'][] = (int) ($trendRaw[$day->toDateString()] ?? 0);
        }

        // Leaderboard rows
        $rows = collect($ids)->map(function ($id) use ($names, $pipe, $threads, $speed) {
            $p    = $pipe[$id] ?? null;
            $t    = $threads[$id] ?? null;
            $cand = (int) ($p->candidates ?? 0);
            $cvs  = (int) ($p->cvs ?? 0);

            return (object) [
                'id'            => $id,
                'name'          => $names[$id] ?? 'Unknown',
                'engaged'       => (int) ($t->engaged ?? 0),
                'candidates'    => $cand,
                'cvs'           => $cvs,
                'cv_positions'  => (int) ($p->cv_positions ?? 0),
                'cv_rate'       => $cand ? min(100, (int) round($cvs / $cand * 100)) : null,
                'avg_hours'     => isset($speed[$id]) ? (int) round($speed[$id]) : null,
                'overdue'       => (int) ($t->overdue ?? 0),
                'last_activity' => $p->last_activity ?? null,
            ];
        })->sortByDesc(fn($r) => [$r->cvs, $r->candidates])->values();

        $speedValues = collect($speed)->filter(fn($v) => $v !== null);

        $summary = [
            'active'     => $rows->filter(fn($r) => $r->candidates > 0 || $r->cvs > 0)->count(),
            'total'      => $rows->count(),
            'engaged'    => $rows->sum('engaged'),
            'cvs'        => $rows->sum('cvs'),
            'candidates' => $rows->sum('candidates'),
            'avg_hours'  => $speedValues->isNotEmpty() ? (int) round($speedValues->avg()) : null,
            'overdue'    => $rows->sum('overdue'),
        ];

        $top = $rows->filter(fn($r) => $r->cvs > 0)->take(10)->values();

        $charts = [
            'trend'  => $trend,
            'top'    => ['labels' => $top->pluck('name'), 'values' => $top->pluck('cvs')],
            'status' => [
                'labels' => array_values(self::STATUS_LABELS),
                'values' => collect(array_keys(self::STATUS_LABELS))->map(fn($k) => (int) ($statusCounts[$k] ?? 0))->all(),
            ],
        ];

        return view('partner.reports.franchise_performance', compact(
            'rows', 'summary', 'charts', 'allFranchises', 'selected', 'from', 'to', 'hours'
        ));
    }
}
