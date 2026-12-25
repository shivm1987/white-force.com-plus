<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;


class WorkHistoryController extends Controller
{

    public function worHistory(Request $request)
    {
        $authUser = Auth::user();
        $softwareCategory = $authUser->software_category;
        $isPartner = $softwareCategory === 'partner';

        // ── Franchise filter (joining-report se click pe aata hai) ──

        $period = $request->get('period', 'all'); // 'month' | 'quarter' | 'all'
        $periodStart = match ($period) {
            'month'   => now()->startOfMonth(),
            'quarter' => now()->subMonths(3)->startOfDay(),
            default   => null,
        };

        $franchiseId = $request->franchise_id ?? null;
        $franchiseUser = $franchiseId ? User::find($franchiseId) : null;
        $branchName = $franchiseUser
            ? 'White Force · ' . $franchiseUser->name
            : 'White Force · ' . ucfirst($softwareCategory);

        // ── Franchise ID pass hone pe directly us user ka data ──
        if ($franchiseId && $franchiseUser) {
            $positionId = Pipeline::where('created_by', $franchiseId)->whereNotNull('batch_header_file')->whereNotNull('batch_header_date')->pluck('position_id')->ToArray();
            $positionsQuery  = Position::whereIn('id', $positionId);
            $candidatesQuery = Pipeline::where('created_by', $franchiseId)->whereNotNull('batch_header_file')->whereNotNull('batch_header_date');
        } elseif ($isPartner) {
            $hasValidAccess = DB::table('partner_recharges')
                ->where('user_id', $authUser->id)
                ->where('status', 'active')
                ->where('expires_at', '>=', now())
                ->exists();

            $allocatedPositionIds = $hasValidAccess
                ? DB::table('franchise_allocations')->where('user_id', $authUser->id)->where('data_type', 'position')->pluck('data_id')
                : collect();

            $allocatedCandidateIds = $hasValidAccess
                ? DB::table('franchise_allocations')->where('user_id', $authUser->id)->where('data_type', 'candidate')->pluck('data_id')
                : collect();
            $positionId = Pipeline::whereIn('id', $allocatedPositionIds)->whereNotNull('batch_header_file')->whereNotNull('batch_header_date')->pluck('position_id')->ToArray();
            $positionsQuery = Position::whereIn('id', $positionId);
            $candidatesQuery = Pipeline::whereIn('id', $allocatedCandidateIds)->whereNotNull('batch_header_file')->whereNotNull('batch_header_date');
        } elseif ($authUser->role === 'admin') {
            $positionId = Pipeline::where('software_category', $softwareCategory)->whereNotNull('batch_header_file')->whereNotNull('batch_header_date')->pluck('position_id')->ToArray();
            $positionsQuery = Position::whereIn('id', $positionId);
            $candidatesQuery = Pipeline::where('software_category', $softwareCategory)->whereNotNull('batch_header_file')->whereNotNull('batch_header_date');
        } else {
            //self and team
            if ($authUser->role === 'assistant_manager') {
                $manager = getParent($authUser->id, 1);
                $scopeUserIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
            } elseif ($authUser->role === 'talent_acquisition') {
                $manager = getParent($authUser->id, 2);
                $scopeUserIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
            } elseif ($authUser->role === 'manager') {
                $scopeUserIds = array_unique([$authUser->parent->id, $authUser->id, ...$authUser->descendantIds()]);
            } else {
                // senior_manager, general_manager, business_head, etc.
                $scopeUserIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
            }
            $positionId = Pipeline::whereIn('created_by', $scopeUserIds)->whereNotNull('batch_header_file')->whereNotNull('batch_header_date')->pluck('position_id')->ToArray();
            $positionsQuery = Position::whereIn('id', $positionId);
            $candidatesQuery = Pipeline::whereIn('created_by', $scopeUserIds)->whereNotNull('batch_header_file')->whereNotNull('batch_header_date');
            // $candidatesQuery = Candidate::whereIn('id', $pipelineId);
        }

        if ($periodStart) {
            $positionsQuery  = (clone $positionsQuery)->where('positions.created_at', '>=', $periodStart);
            $candidatesQuery = (clone $candidatesQuery)->where('batch_header_date', '>=', $periodStart);
        }

        $statusCounts = (clone $positionsQuery)->selectRaw("
        COUNT(*) as total,
        SUM(CASE WHEN is_active = 1 AND is_close = 0 THEN 1 ELSE 0 END) as active_count,
        SUM(CASE WHEN is_active = 1 AND is_close = 1 THEN 1 ELSE 0 END) as filled_count,
        SUM(CASE WHEN is_active = 0 AND is_close = 0 THEN 1 ELSE 0 END) as hold_count,
        SUM(CASE WHEN is_active = 0 AND is_close = 1 THEN 1 ELSE 0 END) as closed_count
        ")->first();

        $totalPositions = (int) $statusCounts->total;
        $activeCount    = (int) $statusCounts->active_count;
        $filledCount    = (int) $statusCounts->filled_count;
        $holdCount      = (int) $statusCounts->hold_count;
        $closedCount    = (int) $statusCounts->closed_count;

        $positionsThisMonth = (clone $positionsQuery)->where('created_at', '>=', now()->startOfMonth())->count();
        $totalCvs = (clone $candidatesQuery)->count();

        $thisMonthCvs = (clone $candidatesQuery)->whereBetween('batch_header_date', [now()->startOfMonth(), now()->endOfMonth()])->count();

        $lastMonthCvs = (clone $candidatesQuery)
            ->whereBetween('batch_header_date', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])
            ->count();

        $cvGrowthPercent = $lastMonthCvs > 0 ? round((($thisMonthCvs - $lastMonthCvs) / $lastMonthCvs) * 100) : 0;
        $avgCvPerPosition = $totalPositions > 0 ? round($totalCvs / $totalPositions, 1) : 0;

        $kpis = [
            ['k' => 'k1', 'icon' => 'fa-suitcase', 'label' => 'Positions Worked', 'num' => $totalPositions, 'sub' => '<span class="up">▲ ' . $positionsThisMonth . '</span> this month'],
            ['k' => 'k2', 'icon' => 'fa-file-lines', 'label' => 'CVs Added', 'num' => number_format($totalCvs), 'sub' => '<span class="up">▲ ' . $cvGrowthPercent . '%</span> vs Total'],
            ['k' => 'k3', 'icon' => 'fa-circle-play', 'label' => 'Active', 'num' => $activeCount, 'sub' => 'currently open'],
            ['k' => 'k4', 'icon' => 'fa-circle-check', 'label' => 'Filled', 'num' => $filledCount, 'sub' => 'positions closed-won'],
            ['k' => 'k5', 'icon' => 'fa-chart-simple', 'label' => 'Avg CV / Pos', 'num' => $avgCvPerPosition, 'sub' => 'across all positions'],
        ];

        $rangeStart = now()->subMonths(12)->startOfMonth();
        $monthlyRaw = (clone $candidatesQuery)
            ->where('batch_header_date', '>=', $rangeStart)
            ->selectRaw("DATE_FORMAT(batch_header_date, '%Y-%m') as ym, COUNT(*) as cnt")
            ->groupBy('ym')
            ->pluck('cnt', 'ym');

        $monthly = [];
        for ($i = 12; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthly[$month->format('M')] = (int) ($monthlyRaw[$month->format('Y-m')] ?? 0);
        }
        $maxMonthly = max(max($monthly), 1);

        $statusSplit = [
            ['name' => 'Active',  'count' => $activeCount, 'color' => '#0f766e'],
            ['name' => 'Filled',  'count' => $filledCount, 'color' => '#7c3aed'],
            ['name' => 'On Hold', 'count' => $holdCount,   'color' => '#d97706'],
            ['name' => 'Closed',  'count' => $closedCount, 'color' => '#ef4444'],
        ];
        $statusTotal = max(array_sum(array_column($statusSplit, 'count')), 1);

        $stageOrder = ['screened' => 1, 'shortlisted' => 2, 'interviewed' => 3, 'selected' => 4, 'joined' => 5];
        $statusLabels = ['active' => 'Active', 'filled' => 'Filled', 'hold' => 'On Hold', 'closed' => 'Closed'];
        $statusIcons  = ['active' => 'fa-circle-play', 'filled' => 'fa-circle-check', 'hold' => 'fa-pause', 'closed' => 'fa-lock'];

        $positions = (clone $positionsQuery)->with('client')->orderByDesc('created_at')->limit(50)->get();

        $positionIds = $positions->pluck('id');

        $cvCountsByPosition = Pipeline::whereIn('position_id', $positionIds)
            ->select('position_id', DB::raw('COUNT(DISTINCT candidate_id) as cnt'))
            ->groupBy('position_id')
            ->pluck('cnt', 'position_id');

        $pipelineCountsByPosition = Pipeline::whereIn('position_id', $positionIds)
            ->whereIn('stage', array_keys($stageOrder))
            ->select('position_id', 'stage', DB::raw('COUNT(*) as cnt'))
            ->groupBy('position_id', 'stage')
            ->get()
            ->groupBy('position_id');

        $rows = $positions->map(function ($position) use (
            $stageOrder,
            $statusLabels,
            $statusIcons,
            $cvCountsByPosition,
            $pipelineCountsByPosition
        ) {
            $cvCount = (int) ($cvCountsByPosition[$position->id] ?? 0);

            $stageCountsForPosition = optional($pipelineCountsByPosition->get($position->id))
                ->pluck('cnt', 'stage') ?? collect();

            $stageCounts = [];
            foreach (['screened', 'shortlisted', 'interviewed', 'selected'] as $stage) {
                $threshold = $stageOrder[$stage];
                $stagesFromHere = array_keys(array_filter($stageOrder, fn($o) => $o >= $threshold));

                $cumulative = 0;
                foreach ($stagesFromHere as $s) {
                    $cumulative += (int) ($stageCountsForPosition[$s] ?? 0);
                }
                $stageCounts[] = $cumulative;
            }

            if ($position->is_active && !$position->is_close) {
                $status = 'active';
            } elseif ($position->is_active && $position->is_close) {
                $status = 'filled';
            } elseif (!$position->is_active && !$position->is_close) {
                $status = 'hold';
            } else {
                $status = 'closed';
            }

            return [
                'title'        => $position->position_name,
                'client'       => optional($position->client)->name ?? '-',
                'loc'          => $position->location ?? '-',
                'date'         => optional($position->created_at)->format('d M Y') ?? '-',
                'status'       => $status,
                'status_label' => $statusLabels[$status],
                'status_icon'  => $statusIcons[$status],
                'cvs'          => $cvCount,
                'stages'       => $stageCounts,
            ];
        });

        $page = request()->get('page', 1);
        $perPage = 25;

        $rows = new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );

        return view('partner.pages.position.WorkHistory', compact('branchName', 'kpis', 'monthly', 'maxMonthly', 'statusSplit', 'statusTotal', 'rows'));
    }
}
