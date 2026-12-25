<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Services\OldCandidatePool;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OldCandidateController extends Controller
{
    // Position list ke cards ke liye counts: ?ids[]=1&ids[]=2
    public function counts(Request $request)
    {
        $ids = collect((array) $request->input('ids'))
            ->map(fn($id) => (int) $id)->filter()->unique()->take(50);

        $counts = Position::whereIn('id', $ids)->get()
            ->mapWithKeys(fn($p) => [$p->id => $this->canAccess($p) ? OldCandidatePool::count($p) : 0]);

        return response()->json($counts);
    }

    // Modal ki list
    public function index(Position $position)
    {
        abort_unless($this->canAccess($position), 403);

        $query = OldCandidatePool::query($position);

        $rows = !$query ? collect() : $query
            ->leftJoin('candidates as c', 'c.id', '=', 'p.candidate_id')
            ->leftJoin('positions as op', 'op.id', '=', 'p.position_id')
            ->leftJoin('users as u', 'u.id', '=', 'p.created_by')
            ->orderByDesc('p.updated_at')
            ->orderByDesc('p.id')
            ->limit(500)
            ->get([
                'p.candidate_id', 'p.interview_date', 'p.updated_at', 'p.created_at',
                'c.name', 'c.mobile',
                'op.id as old_position_id', 'op.position_name as old_position', 'op.city', 'op.clientname',
                'u.name as added_by',
            ])
            ->map(fn($r) => [
                'candidate_id'    => $r->candidate_id,
                'name'            => $r->name ?: 'Candidate #' . $r->candidate_id,
                'mobile'          => $r->mobile,
                'old_position_id' => $r->old_position_id,
                'old_position'    => trim((string) $r->old_position) ?: 'Position #' . $r->old_position_id,
                'city'            => trim((string) $r->city),
                'client'          => $r->clientname,
                'added_by'        => $r->added_by ?: '—',
                'interview_date'  => $this->fmt($r->interview_date),
                'not_attend_on'   => $this->fmt($r->updated_at ?: $r->created_at),
            ]);

        return response()->json([
            'position' => trim($position->position_name),
            'city'     => trim((string) $position->city),
            'rows'     => $rows,
        ]);
    }

    // Single ya bulk: candidate_ids[] ko is position ki Sourcing me daalo
    public function add(Request $request, Position $position)
    {
        abort_unless($this->canAccess($position), 403);

        $data = $request->validate([
            'candidate_ids'   => 'required|array|max:200',
            'candidate_ids.*' => 'integer',
        ]);

        $query = OldCandidatePool::query($position);

        // Sirf wahi candidates jo abhi bhi pool me hain (duplicate ya galat id skip)
        $pool = !$query ? collect() : $query
            ->whereIn('p.candidate_id', $data['candidate_ids'])
            ->get(['p.id', 'p.position_id', 'p.candidate_id'])
            ->unique('candidate_id');

        $user    = Auth::user();
        $now     = now();
        $stage   = $position->stagesArr[0] ?? 'sourcing';
        $added   = [];
        $logs    = [];

        DB::transaction(function () use ($pool, $position, $user, $now, $stage, &$added, &$logs) {
            foreach ($pool as $p) {
                $newId = DB::table('pipelines')->insertGetId([
                    'position_id'       => $position->id,
                    'candidate_id'      => $p->candidate_id,
                    'stage'             => $stage,
                    'created_by'        => $user->id,
                    'owner'             => $position->created_by,
                    'cre_quarter'       => ceil($now->month / 3),
                    'cre_quarter_year'  => $now->year,
                    'software_category' => $user->software_category,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]);

                $added[] = (int) $p->candidate_id;
                $logs[]  = [
                    'pipeline_id'       => $newId,
                    'candidate_id'      => $p->candidate_id,
                    'from_position_id'  => $p->position_id,
                    'from_pipeline_id'  => $p->id,
                    'to_position_id'    => $position->id,
                    'action'            => 'added',
                    'shifted_by'        => $user->id,
                    'software_category' => $user->software_category,
                    'created_at'        => $now,
                ];
            }
        });

        // Auto Shift Report me bhi dikhe (log fail ho to bhi add ho chuka hai)
        try {
            if ($logs) {
                DB::table('pipeline_auto_shifts')->insert($logs);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        $skipped = count(array_unique($data['candidate_ids'])) - count($added);
        $message = count($added) === 1 ? '1 candidate added to Sourcing.' : count($added) . ' candidates added to Sourcing.';
        if ($skipped > 0) {
            $message .= " {$skipped} skipped (already in this position or no longer eligible).";
        }

        return response()->json([
            'added'     => $added,
            'remaining' => OldCandidatePool::count($position),
            'message'   => $message,
        ]);
    }

    private function canAccess(Position $position): bool
    {
        $user = Auth::user();

        if ($user->software_category === 'partner') {
            return DB::table('franchise_allocations')
                ->where('user_id', $user->id)
                ->where('data_type', 'position')
                ->where('data_id', $position->id)
                ->exists();
        }

        return $position->software_category === $user->software_category;
    }

    private function fmt($date): ?string
    {
        if (!$date || str_starts_with((string) $date, '0000')) {
            return null;
        }

        try {
            return Carbon::parse($date)->format('d M Y');
        } catch (\Throwable $e) {
            return null;
        }
    }
}
