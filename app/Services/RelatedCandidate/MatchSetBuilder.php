<?php

namespace App\Services\RelatedCandidate;

use App\Jobs\BuildCandidateMatchSetJob;
use App\Models\CandidateMatchSet;
use App\Models\Position;
use App\Models\WiraCallHistory;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Builds candidate_matches for a set in resumable steps ("ticks"):
 *   start - score the candidates already called for the position, fix the id range to scan
 *   scan  - read candidates newest first, 5000 per primary-key range query; those passing the
 *           keyword prefilter are scored and stored
 * Every candidate in the range is looked at (no LIMIT, no full-text index: MySQL full-text on common
 * words takes minutes on 20 lakh rows). A tick runs inside the queue job (queue "related"), or from a
 * status poll when no worker has picked the set up. Web requests only build through tickFromRequest(),
 * which is short and limited to REQUEST_SLOTS at a time, so they never tie up the PHP-FPM workers.
 */
class MatchSetBuilder
{
    public const REFRESH_AFTER_MINUTES = 15;
    public const REBUILD_AFTER_HOURS = 24;
    public const UNUSED_SET_DAYS = 3;
    /** Rebuilt at night when opened in the last UNUSED_SET_DAYS days and older than this */
    public const NIGHTLY_REBUILD_AFTER_HOURS = 12;

    /** Status polls building at the same time, server wide, so they never tie up the PHP-FPM workers */
    public const REQUEST_SLOTS = 2;
    /** Kept apart for the very first open of a search, so it gets results even while polls are busy */
    public const FIRST_OPEN_SLOTS = 1;
    public const QUEUE = 'related';

    private const SCAN_CHUNK = 5000;
    private const WRITE_BATCH = 1000;
    private const DELETE_BATCH = 5000;

    /**
     * The set to show and the set being built (may be the same one, or null).
     *
     * @return array{0: ?CandidateMatchSet, 1: ?CandidateMatchSet}
     */
    public function resolve(Position $position, array $titles): array
    {
        $criteria = CandidateMatcher::buildCriteria($position, $titles);
        $hash = CandidateMatcher::hash($criteria);

        $resolve = function () use ($position, $criteria, $hash) {
            $sets = CandidateMatchSet::where('position_id', $position->id)
                ->where('criteria_hash', $hash)
                ->where('status', '!=', 'stale')
                ->orderByDesc('id')
                ->get();

            foreach ($sets as $set) {
                if ($set->status === 'failed' && $set->updated_at->lt(now()->subMinutes(5))) {
                    $set->update(['status' => 'building', 'error' => null]);
                }
            }

            $servable = $sets->first(fn ($s) => $s->isServable());
            // A failed set counts as in progress: it is retried above after 5 minutes, not duplicated
            $building = $sets->first(fn ($s) => $s->isBuilding() || $s->status === 'failed');

            if (! $servable && ! $building) {
                $building = $this->create($position, $criteria, $hash);
            } elseif ($servable && ! $building && $servable->status === 'ready') {
                if ($servable->completed_at->lt(now()->subHours(self::REBUILD_AFTER_HOURS))) {
                    // Full rebuild picks up edited profiles; the old set is shown until the new one is ready
                    $building = $this->create($position, $criteria, $hash);
                } elseif (! $servable->refreshed_at || $servable->refreshed_at->lt(now()->subMinutes(self::REFRESH_AFTER_MINUTES))) {
                    // Only candidates added since the last pass
                    $servable->update([
                        'status' => 'building',
                        'phase' => 'start',
                        'collect_from_id' => $servable->max_candidate_id,
                        'import_from_id' => $servable->import_max_id,
                    ]);
                    $building = $servable;
                }
            }

            foreach (array_filter([$servable, $building]) as $set) {
                if (! $set->last_viewed_at || $set->last_viewed_at->lt(now()->subMinutes(5))) {
                    $set->forceFill(['last_viewed_at' => now()])->save();
                }
            }

            return [$servable, $building];
        };

        try {
            return Cache::lock('cms_resolve_' . $position->id . '_' . $hash, 15)->block(10, $resolve);
        } catch (LockTimeoutException $e) {
            // Worst case a duplicate set gets built; the older one is marked stale when the newer finishes
            return $resolve();
        }
    }

    public function dispatchJob(CandidateMatchSet $set): void
    {
        if (! Cache::add('cms_job_' . $set->id, 1, 600)) {
            return;
        }
        try {
            BuildCandidateMatchSetJob::dispatch($set->id)->onQueue(self::QUEUE);
        } catch (\Throwable $e) {
            Cache::forget('cms_job_' . $set->id);
            Log::warning('Related candidates: could not queue match set ' . $set->id . ': ' . $e->getMessage());
        }
    }

    /** tick() for a web request: skipped when all slots of its kind are taken by other requests */
    public function tickFromRequest(CandidateMatchSet $set, float $budget, bool $firstOpen = false): CandidateMatchSet
    {
        [$prefix, $slots] = $firstOpen ? ['cms_first_slot_', self::FIRST_OPEN_SLOTS] : ['cms_request_slot_', self::REQUEST_SLOTS];
        for ($i = 1; $i <= $slots; $i++) {
            $slot = Cache::lock($prefix . $i, (int) ceil($budget) + 60);
            if ($slot->get()) {
                try {
                    return $this->tick($set, $budget);
                } finally {
                    $slot->release();
                }
            }
        }

        return $set;
    }

    /**
     * Queue a fresh build of every set opened in the last few days that was built more than
     * NIGHTLY_REBUILD_AFTER_HOURS ago, so the daytime 24-hour rebuild does not hit working hours.
     */
    public function queueNightlyRebuilds(): int
    {
        $queued = 0;
        $sets = CandidateMatchSet::where('status', 'ready')
            ->where('last_viewed_at', '>=', now()->subDays(self::UNUSED_SET_DAYS))
            ->where('completed_at', '<', now()->subHours(self::NIGHTLY_REBUILD_AFTER_HOURS))
            ->get();

        foreach ($sets as $old) {
            $position = Position::find($old->position_id);
            if (! $position) {
                continue;
            }
            $criteria = CandidateMatcher::buildCriteria($position, $old->criteria['titles'] ?? []);
            $hash = CandidateMatcher::hash($criteria);
            $alreadyBuilding = CandidateMatchSet::where('position_id', $position->id)->where('criteria_hash', $hash)
                ->whereIn('status', ['building', 'failed'])->exists();
            if ($alreadyBuilding) {
                continue;
            }
            $this->dispatchJob($this->create($position, $criteria, $hash));
            $queued++;
        }

        return $queued;
    }

    /** Work on the set for about $budget seconds */
    public function tick(CandidateMatchSet $set, float $budget): CandidateMatchSet
    {
        $lock = Cache::lock('cms_build_' . $set->id, (int) ceil($budget) + 120);
        if (! $lock->get()) {
            return $set->fresh() ?? $set;
        }

        try {
            $set->refresh();
            if (! $set->isBuilding()) {
                return $set;
            }
            $deadline = microtime(true) + $budget;
            $this->beat($set);

            if ($set->phase === 'start') {
                $this->start($set);
            }
            // At least one chunk per tick, so the set always moves forward
            do {
                if ($this->scanChunk($set) === 0) {
                    $this->finish($set);
                    break;
                }
                $this->beat($set);
            } while (microtime(true) < $deadline);
        } catch (\Throwable $e) {
            Log::error('Related candidates: match set ' . $set->id . ' failed: ' . $e->getMessage(), ['exception' => $e]);
            $set->forceFill(['status' => 'failed', 'error' => mb_substr($e->getMessage(), 0, 1000)])->save();
        } finally {
            $lock->release();
        }

        return $set->fresh() ?? $set;
    }

    /**
     * Delete rows that are no longer stored (title match 0%) from sets built before that rule,
     * set by set so every delete runs on the primary key prefix. Returns rows deleted.
     */
    public function pruneUnrelated(float $budget): int
    {
        $deadline = microtime(true) + $budget;
        $deleted = 0;
        foreach (CandidateMatchSet::where('status', '!=', 'stale')->orderBy('id')->pluck('id') as $setId) {
            do {
                $count = DB::table('candidate_matches')->where('set_id', $setId)->where('title_pct', 0)
                    ->limit(self::DELETE_BATCH)->delete();
                $deleted += $count;
                if (microtime(true) > $deadline) {
                    return $deleted;
                }
            } while ($count > 0);
            CandidateMatchSet::where('id', $setId)->update(['total' => DB::table('candidate_matches')->where('set_id', $setId)->count()]);
        }

        return $deleted;
    }

    /** Delete replaced sets and sets nobody opened for a while */
    public function purgeStale(float $budget): void
    {
        $deadline = microtime(true) + $budget;
        $sets = CandidateMatchSet::where('status', 'stale')
            ->orWhere('last_viewed_at', '<', now()->subDays(self::UNUSED_SET_DAYS))
            ->orWhere(fn ($q) => $q->whereNull('last_viewed_at')->where('created_at', '<', now()->subDays(self::UNUSED_SET_DAYS)))
            ->pluck('id');

        foreach ($sets as $setId) {
            do {
                $deleted = DB::table('candidate_matches')->where('set_id', $setId)->limit(self::DELETE_BATCH)->delete();
                if (microtime(true) > $deadline) {
                    return;
                }
            } while ($deleted > 0);
            CandidateMatchSet::where('id', $setId)->delete();
        }
    }

    private function create(Position $position, array $criteria, string $hash): CandidateMatchSet
    {
        return CandidateMatchSet::create([
            'position_id' => $position->id,
            'criteria_hash' => $hash,
            'criteria' => $criteria,
            'status' => 'building',
            'phase' => 'start',
            'last_viewed_at' => now(),
        ]);
    }

    private function start(CandidateMatchSet $set): void
    {
        $maxId = (int) DB::table('candidates')->max('id');

        // Candidates already called for this position stay visible for the call status filter
        if ((int) $set->collect_from_id === 0) {
            $called = WiraCallHistory::where('position_id', $set->position_id)->whereNotNull('candidate_id')
                ->distinct()->pluck('candidate_id')->all();
            foreach (array_chunk($called, self::WRITE_BATCH) as $ids) {
                $this->write($set, DB::table('candidates')->whereIn('id', $ids)->get(CandidateMatcher::CANDIDATE_COLUMNS), false);
            }
        }

        $importMax = (int) $set->import_from_id;
        if (! empty($set->criteria['include_imports']) && Schema::hasTable('new_import_candidates')) {
            $importMax = max($importMax, (int) DB::table('new_import_candidates')->max('id'));
        }

        $set->forceFill([
            'phase' => 'scan',
            'max_candidate_id' => max($maxId, (int) $set->collect_from_id),
            'scan_cursor' => max($maxId, (int) $set->collect_from_id) + 1,
            'import_max_id' => $importMax,
            'import_cursor' => $importMax + 1,
            'scanned' => 0,
        ])->save();
    }

    /**
     * Next SCAN_CHUNK rows below the cursor: candidates first, then (offrole positions) new_import_candidates.
     * Returns how many were read (0 = done).
     */
    private function scanChunk(CandidateMatchSet $set): int
    {
        if ($set->phase === 'scan') {
            $candidates = DB::table('candidates')
                ->where('id', '>', $set->collect_from_id)
                ->where('id', '<', $set->scan_cursor)
                ->orderByDesc('id')
                ->limit(self::SCAN_CHUNK)
                ->get(CandidateMatcher::CANDIDATE_COLUMNS);
            if ($candidates->isNotEmpty()) {
                $set->scan_cursor = $candidates->last()->id;
                $set->scanned += $candidates->count();
                $set->total += $this->write($set, $candidates, true);

                return $candidates->count();
            }
            if ((int) $set->import_max_id <= (int) $set->import_from_id) {
                return 0;
            }
            $set->phase = 'import';
        }

        $imports = DB::table('new_import_candidates')
            ->where('id', '>', $set->import_from_id)
            ->where('id', '<', $set->import_cursor)
            ->orderByDesc('id')
            ->limit(self::SCAN_CHUNK)
            ->get();
        if ($imports->isEmpty()) {
            return 0;
        }
        $set->import_cursor = $imports->last()->id;
        $set->scanned += $imports->count();
        $set->total += $this->write($set, $imports->map([CandidateMatcher::class, 'importAsCandidate']), true, true);

        return $imports->count();
    }

    /** Score and store candidates; returns how many were stored */
    private function write(CandidateMatchSet $set, $candidates, bool $prefilter, bool $imported = false): int
    {
        $criteria = $set->criteria;
        $rows = [];
        foreach ($candidates as $candidate) {
            if ($prefilter && ! CandidateMatcher::passesPrefilter($candidate, $criteria['prefilter'])) {
                continue;
            }
            $row = CandidateMatcher::score($candidate, $criteria);
            // Neither title nor skills fit the role (found only through a position skill like "Excel"):
            // capped at 25%, hidden by the page's 30% cutoff, and most of the table. Called candidates stay.
            if ($prefilter && $row['title_pct'] === 0) {
                continue;
            }
            $rows[] = ['set_id' => $set->id, 'candidate_id' => $candidate->id] + $row;
        }

        if ($imported && $rows) {
            $rows = $this->withoutKnownMobiles($rows);
        }

        foreach (array_chunk($rows, self::WRITE_BATCH) as $batch) {
            DB::table('candidate_matches')->upsert(
                $batch,
                ['set_id', 'candidate_id'],
                array_values(array_diff(array_keys($batch[0]), ['set_id', 'candidate_id']))
            );
        }

        return count($rows);
    }

    /** Imported candidates whose mobile is already in the candidates table show up from there, not twice */
    private function withoutKnownMobiles(array $rows): array
    {
        $variants = [];
        foreach ($rows as $row) {
            if ($row['mobile10']) {
                array_push($variants, $row['mobile10'], '91' . $row['mobile10'], '+91' . $row['mobile10'], '0' . $row['mobile10'], '+91 ' . $row['mobile10']);
            }
        }
        if (! $variants) {
            return $rows;
        }
        $known = [];
        foreach (array_chunk(array_unique($variants), 2000) as $chunk) {
            foreach (DB::table('candidates')->whereIn('mobile', $chunk)->pluck('mobile') as $mobile) {
                $known[substr(preg_replace('/\D/', '', (string) $mobile), -10)] = true;
            }
        }

        return array_values(array_filter($rows, fn ($row) => ! $row['mobile10'] || ! isset($known[$row['mobile10']])));
    }

    private function finish(CandidateMatchSet $set): void
    {
        $total = DB::table('candidate_matches')->where('set_id', $set->id)->count();
        $set->forceFill([
            'status' => 'ready',
            'total' => $total,
            'error' => null,
            'completed_at' => $set->completed_at ?? now(),
            'refreshed_at' => now(),
        ])->save();

        CandidateMatchSet::where('position_id', $set->position_id)
            ->where('criteria_hash', $set->criteria_hash)
            ->where('id', '<', $set->id)
            ->update(['status' => 'stale']);
    }

    private function beat(CandidateMatchSet $set): void
    {
        $set->forceFill(['heartbeat_at' => now()])->save();
    }
}
