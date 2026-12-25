<?php

namespace App\Services;

use App\Models\Position;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Same position_name + same city wali DUSRI positions ke wo candidates
 * jinki un positions me sabse latest entry "not_attend" hai.
 */
class OldCandidatePool
{
    public static function query(Position $position): ?Builder
    {
        $name = trim((string) $position->position_name);
        $city = trim((string) $position->city);

        if ($name === '' || $city === '') {
            return null;
        }

        $sameIds = DB::table('positions')
            ->where('id', '!=', $position->id)
            ->whereRaw('TRIM(position_name) = ?', [$name])
            ->whereRaw('TRIM(city) = ?', [$city])
            ->pluck('id');

        if ($sameIds->isEmpty()) {
            return null;
        }

        // Har candidate ki un positions me sabse latest entry
        $latest = DB::table('pipelines')
            ->whereIn('position_id', $sameIds)
            ->groupBy('candidate_id')
            ->selectRaw('MAX(id) AS id');

        return DB::table('pipelines as p')
            ->joinSub($latest, 'l', 'l.id', '=', 'p.id')
            ->where('p.stage', 'not_attend')
            // is position me pehle se hai to nahi
            ->whereNotExists(fn($q) => $q->selectRaw('1')->from('pipelines as x')
                ->whereColumn('x.candidate_id', 'p.candidate_id')
                ->where('x.position_id', $position->id))
            // kisi bhi position me join ho chuka hai to nahi
            ->whereNotExists(fn($q) => $q->selectRaw('1')->from('pipelines as j')
                ->whereColumn('j.candidate_id', 'p.candidate_id')
                ->where(fn($w) => $w->where('j.is_joined', 1)->orWhere('j.stage', 'joined')));
    }

    public static function count(Position $position): int
    {
        $query = self::query($position);

        return $query ? $query->count() : 0;
    }
}
