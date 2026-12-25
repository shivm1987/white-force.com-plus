<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PipelineAutoShiftReportController extends Controller
{
    // Current stage ke groups (pipelines.stage)
    private const STAGE_GROUPS = [
        'sourcing'   => ['sourcing'],
        'in_process' => ['telephonic', 'f2f', 'hot', 'hold', 'selected', 'offered'],
        'joined'     => ['joined'],
        'dropped'    => ['not_attend', 'rejected', 'backout'],
    ];

    public function index(Request $request)
    {
        $request->validate([
            'from_date'  => 'nullable|date_format:Y-m-d',
            'to_date'    => 'nullable|date_format:Y-m-d|after_or_equal:from_date',
            'action'     => 'nullable|in:added,reopened',
            'stage'      => 'nullable|in:' . implode(',', array_keys(self::STAGE_GROUPS)),
            'shifted_by' => 'nullable|integer',
            'search'     => 'nullable|string|max:100',
        ]);

        $user     = Auth::user();
        $isSenior = FranchiseRemarkController::isSenior($user);
        $groups   = self::STAGE_GROUPS;

        $base = DB::table('pipeline_auto_shifts as s')
            ->leftJoin('pipelines as p', 'p.id', '=', 's.pipeline_id')
            ->leftJoin('candidates as c', 'c.id', '=', 's.candidate_id')
            ->leftJoin('positions as fp', 'fp.id', '=', 's.from_position_id')
            ->leftJoin('positions as tp', 'tp.id', '=', 's.to_position_id')
            ->leftJoin('users as u', 'u.id', '=', 's.shifted_by')
            // Senior sab dekhe, baaki sirf apni positions / apne shift
            ->when(!$isSenior, fn($q) => $q->where(fn($w) => $w
                ->where('s.shifted_by', $user->id)
                ->orWhere('tp.created_by', $user->id)))
            ->when($request->from_date, fn($q, $d) => $q->where('s.created_at', '>=', $d . ' 00:00:00'))
            ->when($request->to_date, fn($q, $d) => $q->where('s.created_at', '<=', $d . ' 23:59:59'))
            ->when($request->action, fn($q, $a) => $q->where('s.action', $a))
            ->when($isSenior && $request->shifted_by, fn($q) => $q->where('s.shifted_by', (int) $request->shifted_by))
            ->when($request->search, function ($q, $s) {
                $q->where(function ($w) use ($s) {
                    $w->where('c.name', 'like', "%{$s}%")
                        ->orWhere('c.mobile', 'like', "%{$s}%")
                        ->orWhere('tp.position_name', 'like', "%{$s}%")
                        ->orWhere('tp.city', 'like', "%{$s}%");
                });
            });

        $in = fn($key) => "'" . implode("','", $groups[$key]) . "'";

        // ── Cards (stage filter se pehle, taaki tiles hamesha poore number dikhayein) ──
        $stats = (clone $base)->selectRaw("
                COUNT(*) AS total,
                SUM(s.action = 'added') AS added,
                SUM(s.action = 'reopened') AS reopened,
                COUNT(DISTINCT s.candidate_id) AS candidates,
                SUM(p.stage IN ({$in('sourcing')})) AS sourcing,
                SUM(p.stage IN ({$in('in_process')})) AS in_process,
                SUM(p.stage IN ({$in('joined')}) OR p.is_joined = 1) AS joined,
                SUM(p.stage IN ({$in('dropped')})) AS dropped
            ")->first();

        $stats = array_map('intval', (array) $stats);

        $rows = (clone $base)
            ->when($request->stage, function ($q, $st) use ($groups) {
                $st === 'joined'
                    ? $q->where(fn($w) => $w->whereIn('p.stage', $groups['joined'])->orWhere('p.is_joined', 1))
                    : $q->whereIn('p.stage', $groups[$st]);
            })
            ->select([
                's.id',
                's.action',
                's.created_at',
                's.from_position_id',
                's.to_position_id',
                'c.name as candidate_name',
                'c.mobile',
                'fp.position_name as from_name',
                'fp.city as from_city',
                'tp.position_name as to_name',
                'tp.city as to_city',
                'u.name as shifted_by_name',
                'p.stage',
                'p.is_joined',
            ])
            ->orderByDesc('s.id')
            ->paginate(25)
            ->withQueryString();

        $stageGroup = function ($stage, $isJoined) use ($groups) {
            if ($isJoined) return 'joined';
            foreach ($groups as $key => $list) {
                if (in_array($stage, $list, true)) return $key;
            }
            return $stage ? 'in_process' : 'removed';
        };

        $rows->getCollection()->transform(function ($r) use ($stageGroup) {
            $r->stage_group = $stageGroup($r->stage, (int) $r->is_joined === 1);
            $r->stage_label = $r->stage ? ucwords(str_replace('_', ' ', $r->stage)) : 'Removed';
            $r->shifted_on  = Carbon::parse($r->created_at);
            return $r;
        });

        $shifters = $isSenior
            ? DB::table('pipeline_auto_shifts as s')
            ->join('users as u', 'u.id', '=', 's.shifted_by')
            ->distinct()->orderBy('u.name')->get(['u.id', 'u.name'])
            : collect();

        return view('reports.Autoshift_report.pipeline_auto_shift_report', compact('rows', 'stats', 'shifters', 'isSenior'));
    }
}
