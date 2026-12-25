<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Matches computed for one position + set of selected titles; rows live in candidate_matches.
 */
class CandidateMatchSet extends Model
{
    protected $table = 'candidate_match_sets';

    protected $guarded = ['id'];

    protected $casts = [
        'criteria' => 'array',
        'heartbeat_at' => 'datetime',
        'completed_at' => 'datetime',
        'refreshed_at' => 'datetime',
        'last_viewed_at' => 'datetime',
    ];

    public function isBuilding(): bool
    {
        return $this->status === 'building';
    }

    /** Has a finished pass, so its scored rows can be shown */
    public function isServable(): bool
    {
        return $this->completed_at !== null && $this->status !== 'stale';
    }

    /** Id ranges this pass has to read: candidates, plus new_import_candidates for offrole positions */
    public function toScan(): int
    {
        return max(0, (int) $this->max_candidate_id - (int) $this->collect_from_id)
            + max(0, (int) $this->import_max_id - (int) $this->import_from_id);
    }

    public function progress(): int
    {
        if (! $this->isBuilding()) {
            return 100;
        }
        if (! in_array($this->phase, ['scan', 'import'], true) || $this->toScan() === 0) {
            return 0;
        }
        $candidatesDone = $this->phase === 'import'
            ? max(0, (int) $this->max_candidate_id - (int) $this->collect_from_id)
            : (int) $this->max_candidate_id + 1 - (int) $this->scan_cursor;
        $importsDone = $this->phase === 'import' ? (int) $this->import_max_id + 1 - (int) $this->import_cursor : 0;

        return (int) max(0, min(99, floor(100 * ($candidatesDone + $importsDone) / $this->toScan())));
    }
}
