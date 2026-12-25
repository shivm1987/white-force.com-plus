<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PositionWorkController extends Controller
{

    // private const CV_COND = "(p.batch_header_file IS NOT NULL AND p.batch_header_file <> '' AND p.batch_header_date IS NOT NULL)";

    // Purana batch header (file + date) YA naya batch header (file + date), koi ek pair poora hona chahiye
    private const OLD_CV = "(COALESCE(TRIM(p.batch_header_file), '') NOT IN ('', 'null') AND p.batch_header_date IS NOT NULL AND p.batch_header_date > '2000-01-01')";
    private const NEW_CV = "(COALESCE(TRIM(p.new_batch_header_file), '') NOT IN ('', 'null') AND p.new_batch_header_date IS NOT NULL AND p.new_batch_header_date > '2000-01-01')";
    private const CV_COND = '(' . self::OLD_CV . ' OR ' . self::NEW_CV . ')';


    private static function scope($query)
    {
        $user = Auth::user();
        if (!FranchiseRemarkController::isSenior($user)) {
            $query->where('p.created_by', $user->id);
        }
        return $query;
    }


    public static function cardStats(int $positionId): object
    {
        $cv = self::CV_COND;

        $row = self::scope(DB::table('pipelines as p')->where('p.position_id', $positionId))
            ->selectRaw("
                COUNT(DISTINCT p.created_by) AS workers,
                COUNT(DISTINCT CASE WHEN $cv THEN p.created_by END) AS workers_with_cv,
                SUM(CASE WHEN $cv THEN 1 ELSE 0 END) AS cv_uploaded,
                COUNT(*) AS candidates
            ")
            ->first();

        return (object) [
            'workers'         => (int) ($row->workers ?? 0),
            'candidates'      => (int) ($row->candidates ?? 0),
            'workers_with_cv' => (int) ($row->workers_with_cv ?? 0),
            'cv_uploaded'     => (int) ($row->cv_uploaded ?? 0),
        ];
    }




    public function workers($positionId)
    {
        $cv  = self::CV_COND;
        $fmt = fn($d) => $d ? Carbon::parse($d)->format('d M Y') : '-';

        // In users ke Type me designation dikhana hai
        $designationUsers = [110, 111, 107, 103, 1031, 1095];

        $typeLabel = fn($cat) => match ($cat) {
            'franchise-onrole' => 'Franchise',
            'partner'          => 'Partner',
            null, ''           => '-',
            default            => ucwords(str_replace(['-', '_'], ' ', $cat)),
        };

        // Jin candidates ki CV (batch header) abhi nahi bani, user-wise
        $pending = self::scope(
            DB::table('pipelines as p')
                ->leftJoin('candidates as c', 'c.id', '=', 'p.candidate_id')
                ->where('p.position_id', $positionId)
        )
            ->whereRaw("NOT $cv")
            ->select('p.created_by', 'p.candidate_id', 'c.name')
            ->get()
            ->groupBy('created_by');

        // Har candidate ka current stage, user-wise
        $stages = self::scope(
            DB::table('pipelines as p')
                ->leftJoin('candidates as c', 'c.id', '=', 'p.candidate_id')
                ->where('p.position_id', $positionId)
        )
            ->select('p.created_by', 'p.candidate_id', 'p.stage', 'c.name')
            ->orderByDesc('p.id')
            ->get()
            ->groupBy('created_by');

        $stageLabel = fn($s) => match (strtolower(trim((string) $s))) {
            ''      => '-',
            'f2f'   => 'F2F',
            default => ucwords(str_replace(['-', '_'], ' ', $s)),
        };

        $rows = self::scope(
            DB::table('pipelines as p')
                ->leftJoin('users as u', 'u.id', '=', 'p.created_by')
                ->where('p.position_id', $positionId)
        )
            ->groupBy('p.created_by', 'u.name', 'u.software_category', 'u.role', 'u.designation')
            ->selectRaw("
                p.created_by,
                u.name,
                u.software_category,
                u.role,
                u.designation,
                COUNT(*) AS candidates,
                SUM(CASE WHEN $cv THEN 1 ELSE 0 END) AS cv_uploaded,
                MAX(CASE
                    WHEN " . self::OLD_CV . " AND " . self::NEW_CV . " THEN GREATEST(p.batch_header_date, p.new_batch_header_date)
                    WHEN " . self::NEW_CV . " THEN p.new_batch_header_date
                    WHEN " . self::OLD_CV . " THEN p.batch_header_date
                END) AS last_cv_date,
                MAX(p.created_at) AS last_added
            ")
            ->orderByDesc('cv_uploaded')
            ->orderByDesc('last_added')
            ->get()
            ->map(fn($r) => [
                'name'         => $r->name ?: 'Unknown User',
                'category'     => in_array((int) $r->created_by, $designationUsers, true) && $r->designation
                    ? $r->designation
                    : $typeLabel($r->software_category),
                'role'         => $r->role ? ucwords(str_replace('_', ' ', $r->role)) : '-',
                'designation'  => $r->designation ?: '-',
                'candidates'   => (int) $r->candidates,
                'cv_uploaded'  => (int) $r->cv_uploaded,
                'last_cv_date' => $fmt($r->last_cv_date),
                'last_added'   => $fmt($r->last_added),
                'status'       => (int) $r->cv_uploaded > 0 ? 'cv' : 'working',
                'stages'       => ($stages[$r->created_by] ?? collect())
                    ->map(fn($c) => [
                        'name'  => $c->name ?: 'ID ' . $c->candidate_id,
                        'stage' => $stageLabel($c->stage),
                    ])
                    ->values(),
                'no_cv'        => (int) $r->candidates - (int) $r->cv_uploaded,
                'pending'      => ($pending[$r->created_by] ?? collect())
                    ->map(fn($c) => $c->name ?: 'ID ' . $c->candidate_id)
                    ->values(),
                'no_cv'        => (int) $r->candidates - (int) $r->cv_uploaded,
                'pending'      => ($pending[$r->created_by] ?? collect())
                    ->map(fn($c) => $c->name ?: 'ID ' . $c->candidate_id)
                    ->values(),
            ]);

        $workers       = $rows->count();
        $workersWithCv = $rows->where('status', 'cv')->count();
        $candidates    = $rows->sum('candidates');

        return response()->json([
            'success'         => true,
            'workers'         => $workers,        // tile: Working
            'workers_with_cv' => $workersWithCv,  // tile: CV Uploaded (No CV Yet = workers - this)
            'cv_uploaded'     => $candidates,     // tile: Candidate (modal yahi key padhta hai)
            'candidates'      => $candidates,
            'cv_total'        => $rows->sum('cv_uploaded'), // tile: CV Uploaded (total CVs)
            'rows'            => $rows->values(),
        ]);
    }


    public function allottedList($id)
    {
        $list = DB::table('franchise_allocations as fa')
            ->join('users as u', 'u.id', '=', 'fa.user_id')
            ->where('fa.data_type', 'position')
            ->where('fa.data_id', $id)
            ->select('u.id', 'u.name', 'u.email', 'u.contact as phone', 'u.software_category', 'fa.created_at as allotted_at')
            ->orderByDesc('fa.created_at')
            ->get();

        return response()->json([
            'status' => true,
            'count'  => $list->count(),
            'data'   => $list,
        ]);
    }

}
