<?php

namespace App\Services\RelatedCandidate;

use App\Models\Candidate;
use App\Models\CandidateMatchSet;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\WiraCallHistory;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Filters, sorts and pages the scored rows of a match set; only the shown page loads full candidate rows.
 */
class MatchSetQuery
{
    public const PER_PAGE = 50;

    /** days => label, for the "Added in database" filter */
    /**
     * Industries for the Industry dropdown: the values candidates actually have (with how many), so every
     * option finds candidates. Counted once a day.
     *
     * @return array<string, int> industry => candidates
     */
    public static function industryOptions(): array
    {
        try {
            return Cache::remember('rc_industry_options_v1', 86400, function () {
                return DB::table('candidates')
                    ->select('industry', DB::raw('COUNT(*) as total'))
                    ->whereNotNull('industry')->where('industry', '!=', '')
                    ->groupBy('industry')
                    ->having('total', '>=', 5)
                    ->orderByDesc('total')
                    ->limit(400)
                    ->pluck('total', 'industry')
                    ->sortKeys(SORT_NATURAL | SORT_FLAG_CASE)
                    ->all();
            });
        } catch (\Throwable $e) {
            return [];
        }
    }

    public const ADDED_WITHIN = [
        1 => 'Today',
        3 => 'Last 3 days',
        7 => 'Last 7 days',
        15 => 'Last 15 days',
        30 => 'Last 30 days',
        90 => 'Last 3 months',
        180 => 'Last 6 months',
        365 => 'Last 1 year',
    ];

    /** "Select all across pages" in bulk actions is capped at this many candidates */
    public const SELECT_ALL_LIMIT = 2000;

    /** Text search looks at this many best matches (after the other filters) */
    public const KEYWORD_SCOPE = 30000;

    public function paginate(CandidateMatchSet $set, Position $position, Request $request, bool $isOffrole): LengthAwarePaginator
    {
        $query = $this->filtered($set, $position, $request, $isOffrole);

        $countKey = 'cms_count_' . md5(json_encode([$set->id, $set->scanned, $set->total, $set->refreshed_at, $query->toSql(), $query->getBindings()]));
        $total = Cache::remember($countKey, 120, fn () => (clone $query)->count());

        $this->sort($query, $request);

        $page = max(1, (int) $request->get('page', 1));
        $rows = $query->select('m.*')->forPage($page, self::PER_PAGE)->get();

        return new LengthAwarePaginator(
            $this->hydrate($rows, $position),
            $total,
            self::PER_PAGE,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    /** Ids of the filtered candidates in page order, for selecting across pages */
    public function ids(CandidateMatchSet $set, Position $position, Request $request, bool $isOffrole, int $limit = self::SELECT_ALL_LIMIT): array
    {
        $query = $this->filtered($set, $position, $request, $isOffrole);
        $this->sort($query, $request);

        return $query->limit($limit)->pluck('m.candidate_id')
            ->map(fn ($id) => CandidateMatcher::isImportId($id) ? 'imp_' . ($id - CandidateMatcher::IMPORT_ID_OFFSET) : (int) $id)
            ->all();
    }

    private function filtered(CandidateMatchSet $set, Position $position, Request $request, bool $isOffrole)
    {
        $query = DB::table('candidate_matches as m')->where('m.set_id', $set->id);
        $this->applyFilters($query, $set, $position, $request, $isOffrole);

        return $query;
    }

    private function sort($query, Request $request): void
    {
        if ($request->get('sort_by') === 'newest') {
            $query->orderByRaw('m.cand_created_at IS NULL')->orderByDesc('m.cand_created_at')->orderByDesc('m.rank_score');
        } elseif ($request->get('sort_by') === 'oldest') {
            $query->orderByRaw('m.cand_created_at IS NULL')->orderBy('m.cand_created_at')->orderByDesc('m.rank_score');
        } else {
            $query->orderByDesc('m.rank_score')->orderByDesc('m.cand_created_at');
        }
        $query->orderByDesc('m.candidate_id');
    }

    private function applyFilters($query, CandidateMatchSet $set, Position $position, Request $request, bool $isOffrole): void
    {
        $criteria = $set->criteria;
        $hasJobLocation = $criteria['location_mode'] !== 'any';

        // Imported candidates (new_import_candidates) are for offrole users only
        if (! $isOffrole) {
            $query->where('m.candidate_id', '<', CandidateMatcher::IMPORT_ID_OFFSET);
        }

        $inPipeline = Pipeline::where('position_id', $position->id)->whereNotNull('candidate_id')->distinct()->pluck('candidate_id')->all();
        if ($inPipeline) {
            $query->whereNotIn('m.candidate_id', $inPipeline);
        }

        // Which candidate location the location switches / state / city filters look at
        $current = (bool) $request->current_location;
        $preferred = (bool) $request->pref_location;
        $scope = ($current && ! $preferred) ? 'current' : (($preferred && ! $current) ? 'pref' : 'both');

        // Offrole only sees candidates around the job location
        if ($isOffrole && $hasJobLocation) {
            $query->where(fn ($q) => $q->where('m.loc_current', 1)->orWhere('m.loc_pref', 1));
        }
        if ($hasJobLocation && ($current || $preferred)) {
            if ($scope === 'current') {
                $query->where('m.loc_current', 1);
            } elseif ($scope === 'pref') {
                $query->where('m.loc_pref', 1);
            } else {
                $query->where(fn ($q) => $q->where('m.loc_current', 1)->orWhere('m.loc_pref', 1));
            }
        }

        if ($request->filled('filter_state')) {
            $this->whereLocation($query, [LocationResolver::clean($request->filter_state)], $scope);
        }
        if ($request->filled('filter_city')) {
            $this->whereLocation($query, LocationResolver::expandCity($request->filter_city), $scope);
        }
        if ($request->filled('filter_location')) {
            $this->whereLocation($query, LocationResolver::expandCity($request->filter_location), $scope);
        }

        if ($request->filled('added_within') && (int) $request->added_within > 0) {
            $query->where('m.cand_created_at', '>=', now()->subDays((int) $request->added_within)->startOfDay());
        }

        if ($request->filled('min_exp') || $request->filled('max_exp')) {
            $query->whereNotNull('m.exp_years')
                ->whereBetween('m.exp_years', [(float) ($request->min_exp ?: 0), $request->filled('max_exp') ? (float) $request->max_exp : 99]);
        }

        if ($request->filled('filter_industry')) {
            $industry = LocationResolver::clean($request->filter_industry);
            if ($industry !== '') {
                $query->where('m.industry', 'like', '%' . $industry . '%');
            }
        }

        // Age from the stored birth date; candidates without one are left out once an age is asked for
        if ($request->filled('min_age')) {
            $query->where('m.birth_date', '<=', now()->subYears((int) $request->min_age)->toDateString());
        }
        if ($request->filled('max_age')) {
            $query->where('m.birth_date', '>', now()->subYears((int) $request->max_age + 1)->toDateString());
        }

        if (in_array($request->gender, ['male', 'female', 'other'], true)) {
            $query->where('m.gender', $request->gender);
        }

        if ($request->education && ! empty($position->edu_qualification)) {
            $edu = LocationResolver::clean($position->edu_qualification);
            $query->whereNotNull('m.education')->where(function ($q) use ($edu) {
                $q->where('m.education', 'like', '%' . $edu . '%')
                    ->orWhereRaw("? LIKE CONCAT('%', m.education, '%')", [$edu]);
            });
        }

        if ($request->expected_salary && ($position->min_salary || $position->max_salary)) {
            $min = (float) ($position->min_salary ?? 0);
            $max = (float) ($position->max_salary ?: 99999999);
            $query->where(fn ($q) => $q->whereNull('m.expected_salary')->orWhereBetween('m.expected_salary', [$min, $max]));
        }

        if (! empty($request->skill_percentage)) {
            $query->where('m.skill_pct', '>=', (int) $request->skill_percentage);
        }

        $minScore = $request->filled('score_min') ? (int) $request->score_min : (int) ($request->overall_percentage ?? 0);
        if ($minScore > 0) {
            $query->where('m.overall', '>=', $minScore);
        }

        if ($request->filled('call_status')) {
            $this->whereCallStatus($query, $position, strtolower(trim($request->call_status)));
        }

        $keyword = trim($request->search_keyword ?? $request->q ?? $request->candidateName ?? '');
        $phoneDigits = preg_replace('/\D/', '', $keyword);
        if ($keyword !== '' && strlen($phoneDigits) >= 6 && ! preg_match('/[a-z]/i', $keyword)) {
            // Phone number: the whole set, from the stored last 10 digits
            $query->where('m.mobile10', 'like', '%' . substr($phoneDigits, -10) . '%');
        } elseif ($keyword !== '') {
            // Text: matching it means reading candidate rows, so only the best KEYWORD_SCOPE rows of the filtered set
            $topIds = (clone $query)->orderByDesc('m.rank_score')->limit(self::KEYWORD_SCOPE)->pluck('m.candidate_id')->all();
            $terms = array_slice(array_filter(explode(' ', strtolower($keyword))), 0, 5);
            $found = [];
            $importIds = [];
            foreach ($topIds as $i => $id) {
                if (CandidateMatcher::isImportId($id)) {
                    $importIds[] = $id - CandidateMatcher::IMPORT_ID_OFFSET;
                    unset($topIds[$i]);
                }
            }
            foreach (array_chunk($importIds, 5000) as $ids) {
                $lookup = DB::table('new_import_candidates')->whereIn('id', $ids);
                foreach ($terms as $term) {
                    $like = '%' . addcslashes($term, '%_\\') . '%';
                    $lookup->where(function ($q) use ($like) {
                        $q->where('name', 'like', $like)
                            ->orWhere('designation', 'like', $like)
                            ->orWhere('email', 'like', $like)
                            ->orWhere('mobile', 'like', $like)
                            ->orWhere('location', 'like', $like);
                    });
                }
                array_push($found, ...$lookup->pluck('id')->map(fn ($id) => CandidateMatcher::IMPORT_ID_OFFSET + $id)->all());
            }
            foreach (array_chunk($topIds, 5000) as $ids) {
                $lookup = DB::table('candidates')->whereIn('id', $ids);
                foreach ($terms as $term) {
                    $like = '%' . addcslashes($term, '%_\\') . '%';
                    $lookup->where(function ($q) use ($like) {
                        $q->where('name', 'like', $like)
                            ->orWhere('current_title', 'like', $like)
                            ->orWhere('skills', 'like', $like)
                            ->orWhere('email', 'like', $like)
                            ->orWhere('mobile', 'like', $like)
                            ->orWhere('current_location', 'like', $like)
                            ->orWhere('preferred_location', 'like', $like)
                            ->orWhere('city', 'like', $like);
                    });
                }
                array_push($found, ...$lookup->pluck('id')->all());
            }
            $query->whereIn('m.candidate_id', $found ?: [0]);
        }
    }

    /** cur_loc / pref_loc hold the location text plus the resolved state names */
    private function whereLocation($query, array $terms, string $scope): void
    {
        $terms = array_values(array_filter(array_map([LocationResolver::class, 'clean'], $terms)));
        if (! $terms) {
            return;
        }
        $query->where(function ($q) use ($terms, $scope) {
            foreach ($terms as $term) {
                $like = '%' . $term . '%';
                if ($scope !== 'pref') {
                    $q->orWhere('m.cur_loc', 'like', $like);
                }
                if ($scope !== 'current') {
                    $q->orWhere('m.pref_loc', 'like', $like);
                }
            }
        });
    }

    private function whereCallStatus($query, Position $position, string $status): void
    {
        $byCandidate = [];
        $byPhone = [];
        $calls = WiraCallHistory::where(fn ($q) => $q->where('position_id', $position->id)->orWhereNull('position_id'))
            ->orderByDesc('id')
            ->get(['id', 'candidate_id', 'phone_number', 'status', 'hangup_cause', 'interest']);
        foreach ($calls as $call) {
            if ($call->candidate_id && ! isset($byCandidate[$call->candidate_id])) {
                $byCandidate[$call->candidate_id] = $call;
            }
            $phone = substr(preg_replace('/\D/', '', (string) $call->phone_number), -10);
            if (strlen($phone) === 10 && ! isset($byPhone[$phone])) {
                $byPhone[$phone] = $call;
            }
        }

        if ($status === 'not_called') {
            if ($byCandidate) {
                $query->whereNotIn('m.candidate_id', array_keys($byCandidate));
            }
            if ($byPhone) {
                $query->where(fn ($q) => $q->whereNull('m.mobile10')->orWhereNotIn('m.mobile10', array_map('strval', array_keys($byPhone))));
            }

            return;
        }

        $matches = function ($call) use ($status) {
            switch ($status) {
                case 'initiated':
                case 'completed':
                    return $call->status === $status;
                case 'interested':
                    return in_array(strtoupper((string) $call->interest), ['HIGH', 'MED', 'MEDIUM'], true);
                case 'busy':
                    return $call->status === 'busy' || $call->hangup_cause === 'candidate_busy';
                case 'failed':
                    return in_array($call->status, ['failed', 'no_answer'], true);
            }

            return true;
        };
        $ids = array_keys(array_filter($byCandidate, $matches));
        $phones = array_map('strval', array_keys(array_filter($byPhone, $matches)));

        $query->where(function ($q) use ($ids, $phones) {
            $q->whereRaw('1 = 0');
            if ($ids) {
                $q->orWhereIn('m.candidate_id', $ids);
            }
            if ($phones) {
                $q->orWhereIn('m.mobile10', $phones);
            }
        });
    }

    private function hydrate($rows, Position $position)
    {
        if ($rows->isEmpty()) {
            return collect();
        }

        [$importRows, $candidateRows] = $rows->partition(fn ($row) => CandidateMatcher::isImportId($row->candidate_id));
        $candidates = Candidate::whereIn('id', $candidateRows->pluck('candidate_id'))->get()->keyBy('id');
        $imports = $importRows->isEmpty() ? collect() : DB::table('new_import_candidates')
            ->whereIn('id', $importRows->map(fn ($row) => $row->candidate_id - CandidateMatcher::IMPORT_ID_OFFSET))
            ->get()->keyBy('id');

        $items = collect();
        foreach ($rows as $row) {
            $candidate = CandidateMatcher::isImportId($row->candidate_id)
                ? $this->importedCandidate($imports->get($row->candidate_id - CandidateMatcher::IMPORT_ID_OFFSET))
                : $candidates->get($row->candidate_id);
            if (! $candidate) {
                continue;
            }
            $candidate->position_percentage = (int) $row->title_pct;
            $candidate->skills_percentage = (int) $row->skill_pct;
            $candidate->location_percentage = (int) $row->loc_pct;
            $candidate->experience_percentage = (int) $row->exp_pct;
            $candidate->industry_percentage = (int) $row->ind_pct;
            $candidate->overall_percentage = (int) $row->overall;
            $candidate->is_location_matched = $row->loc_current || $row->loc_pref;
            $candidate->is_role_matched = $row->title_pct > 0;
            $candidate->days_in_database = $candidate->created_at
                ? $candidate->created_at->copy()->startOfDay()->diffInDays(now()->startOfDay())
                : null;
            $candidate->age = $row->birth_date ? \Carbon\Carbon::parse($row->birth_date)->age : null;
            $candidate->gender_label = $row->gender ? ucfirst($row->gender) : null;
            $items->push($candidate);
        }

        $this->attachWiraCalls($items, $position);

        return $items;
    }

    /**
     * A new_import_candidates row as a Candidate for the cards; the "imp_" id is what the profile, pipeline,
     * mail, WhatsApp and Wira endpoints expect for imported candidates.
     */
    private function importedCandidate(?object $imp): ?Candidate
    {
        if (! $imp) {
            return null;
        }
        $candidate = new Candidate();
        $candidate->incrementing = false;
        $candidate->keyType = 'string';
        $candidate->id = 'imp_' . $imp->id;
        $candidate->raw_import_id = $imp->id;
        $candidate->is_imported = true;
        $candidate->name = $imp->name ?: 'Candidate';
        $candidate->mobile = $imp->mobile ?? null;
        $candidate->email = $imp->email ?? null;
        $candidate->current_title = $imp->designation ?? null;
        $candidate->current_location = $imp->location ?? null;
        $candidate->created_at = $imp->created_at ?? null;

        return $candidate;
    }

    /** Calls for this position (or without position) by candidate id, else by phone; a completed call wins */
    private function attachWiraCalls($items, Position $position): void
    {
        $phoneOf = fn ($c) => substr(preg_replace('/\D/', '', (string) $c->mobile), -10);
        // Calls of imported candidates are stored under the import id, which can clash with a candidates id: phone only
        $ids = $items->reject(fn ($c) => ! empty($c->is_imported))->pluck('id')->all();
        $phones = $items->map($phoneOf)->filter(fn ($p) => strlen($p) === 10)->unique()->values()->all();

        $calls = WiraCallHistory::where(function ($q) use ($ids, $phones) {
            $q->whereIn('candidate_id', $ids);
            foreach ($phones as $phone) {
                $q->orWhere('phone_number', 'like', '%' . $phone);
            }
        })
            ->where(fn ($q) => $q->where('position_id', $position->id)->orWhereNull('position_id'))
            ->select('id', 'candidate_id', 'phone_number', 'position_id', 'status', 'call_id', 'hangup_cause', 'interest', 'score', 'created_at')
            ->orderByDesc('id')
            ->get();

        $byCandidate = $calls->groupBy('candidate_id');
        $byPhone = $calls->groupBy(fn ($c) => substr(preg_replace('/\D/', '', (string) $c->phone_number), -10));

        foreach ($items as $candidate) {
            $candidateCalls = empty($candidate->is_imported) ? $byCandidate->get($candidate->id, collect()) : collect();
            if ($candidateCalls->isEmpty() && ($phone = $phoneOf($candidate)) !== '') {
                $candidateCalls = $byPhone->get($phone, collect());
            }
            $completed = $candidateCalls->firstWhere('status', 'completed');
            $candidate->setRelation('wiraCalls', $completed ? collect([$completed]) : $candidateCalls);
        }
    }
}
