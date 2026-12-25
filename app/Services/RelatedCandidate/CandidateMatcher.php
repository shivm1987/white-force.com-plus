<?php

namespace App\Services\RelatedCandidate;

use App\Models\Position;

/**
 * Turns a position (+ the titles chosen on the page) into match criteria and scores candidates against them.
 *
 * Score = title 40% + location 25% + experience 15% + industry 10% + skills 10%.
 * A candidate whose title (or skills, when the title is empty) does not match the role is capped at 25%.
 */
class CandidateMatcher
{
    /** Bump when criteria or scoring change so every match set is rebuilt */
    public const VERSION = 1;

    public const CANDIDATE_COLUMNS = [
        'id', 'current_title', 'skills', 'current_location', 'preferred_location', 'city', 'state',
        'total_experience', 'experience', 'expected_salary', 'industry', 'highest_qualification', 'mobile', 'created_at',
        'date_of_birth', 'gender',
    ];

    public static function buildCriteria(Position $position, array $titles): array
    {
        // "Inside Sales Executive" and "inside sales  executive" are the same search (same set)
        $normalized = [];
        foreach ($titles ?: [(string) $position->position_name] as $title) {
            $title = strtolower(trim(preg_replace('/\s+/', ' ', (string) $title)));
            if ($title !== '') {
                $normalized[$title] = true;
            }
        }
        $titles = array_keys($normalized) ?: [strtolower(trim((string) $position->position_name))];

        $specs = [];
        $terms = [];
        foreach ($titles as $title) {
            $core = preg_replace(['/\([^)]*\)/', '/\[[^\]]*\]/'], ' ', $title);
            $words = array_values(array_filter(
                explode(' ', LocationResolver::clean($core)),
                fn ($w) => strlen($w) >= 2 && ! in_array($w, MatchDictionary::SOFT_WORDS, true)
            ));
            if (empty($words)) {
                continue;
            }

            $specific = array_values(array_filter($words, fn ($w) => ! in_array($w, MatchDictionary::GENERIC_ROLE_WORDS, true)));
            $generic = array_values(array_diff($words, $specific));

            $synonyms = [];
            foreach ($specific as $w) {
                foreach (MatchDictionary::SYNONYMS[$w] ?? [] as $syn) {
                    $synonyms[] = $syn;
                }
            }
            $synonyms = array_values(array_unique($synonyms));

            $phrase = self::normalizeText(implode(' ', $words));
            $specs[] = [
                'phrase' => $phrase,
                'specific' => array_values(array_unique(array_map([self::class, 'normalizeWord'], $specific))),
                'generic' => array_values(array_unique(array_map([self::class, 'normalizeWord'], $generic))),
                'synonyms' => array_values(array_diff(array_unique(array_map([self::class, 'normalizeText'], $synonyms)), [$phrase])),
            ];

            // Candidates worth scoring mention a role word (or, for titles like "Executive", the generic words) or a synonym
            array_push($terms, ...($specific ?: $generic), ...$synonyms);
        }

        $skills = self::parseSkills($position->skill_set);
        array_push($terms, ...$skills);

        [$locationMode, $locations] = self::positionLocations($position);

        $criteria = [
            'version' => self::VERSION,
            'titles' => $titles,
            'specs' => $specs,
            'prefilter' => self::prefilterFor($terms),
            'skills' => array_values(array_unique(array_map([self::class, 'normalizeText'], $skills))),
            'location_mode' => $locationMode,
            'locations' => $locations,
            'min_exp' => $position->min_year_exp !== null && $position->min_year_exp !== '' ? (float) $position->min_year_exp : null,
            'max_exp' => $position->max_year_exp !== null && $position->max_year_exp !== '' ? (float) $position->max_year_exp : null,
            'industry' => LocationResolver::clean($position->industry),
        ];
        // Offrole positions also look at the imported candidates (new_import_candidates). Only set when true,
        // so the criteria hash (and the built lists) of every other position stay the same.
        if ($position->software_category === 'offrole') {
            $criteria['include_imports'] = true;
        }

        return $criteria;
    }

    /**
     * new_import_candidates rows are stored in candidate_matches as IMPORT_ID_OFFSET + their id,
     * so they never collide with candidates ids; the page shows them as "imp_<id>".
     */
    public const IMPORT_ID_OFFSET = 1000000000000;

    public static function isImportId($candidateId): bool
    {
        return (int) $candidateId >= self::IMPORT_ID_OFFSET;
    }

    /** A new_import_candidates row in the shape score() reads */
    public static function importAsCandidate(object $imp): object
    {
        return (object) [
            'id' => self::IMPORT_ID_OFFSET + (int) $imp->id,
            'current_title' => $imp->designation ?? null,
            'skills' => null,
            'current_location' => $imp->location ?? null,
            'preferred_location' => null,
            'city' => null,
            'state' => null,
            'total_experience' => null,
            'experience' => null,
            'expected_salary' => null,
            'industry' => null,
            'highest_qualification' => null,
            'mobile' => $imp->mobile ?? null,
            'created_at' => $imp->created_at ?? null,
            'date_of_birth' => null,
            'gender' => null,
        ];
    }

    public static function hash(array $criteria): string
    {
        return md5(json_encode($criteria));
    }

    /**
     * Cheap first check while scanning lakhs of candidates: does the title or skills text mention any term at all?
     * Only candidates passing it are scored and stored.
     */
    public static function passesPrefilter(object $c, array $prefilter): bool
    {
        $hay = preg_replace('/([a-z])\1+/', '$1', strtolower(($c->current_title ?? '') . ' ' . ($c->skills ?? '')));
        if ($hay === ' ') {
            return false;
        }
        foreach ($prefilter['contains'] as $needle) {
            if (str_contains($hay, $needle)) {
                return true;
            }
        }

        return $prefilter['regex'] !== null && preg_match($prefilter['regex'], $hay) === 1;
    }

    /** Long terms are plain substring checks, short ones (HR, BDE) whole-word only */
    private static function prefilterFor(array $terms): array
    {
        $contains = [];
        $short = [];
        foreach ($terms as $term) {
            $term = preg_replace('/([a-z])\1+/', '$1', LocationResolver::clean($term));
            // "sales" also finds "sale", "inside sales" also "inside sale"
            if (strlen($term) > 4 && str_ends_with($term, 's')) {
                $term = substr($term, 0, -1);
            }
            if ($term === '' || in_array($term, MatchDictionary::SOFT_WORDS, true)) {
                continue;
            }
            if (strlen($term) >= 4) {
                $contains[] = $term;
            } else {
                $short[] = preg_quote($term, '/');
            }
        }

        return [
            'contains' => array_values(array_unique($contains)),
            'regex' => $short ? '/\b(' . implode('|', array_unique($short)) . ')\b/' : null,
        ];
    }

    /** Row for candidate_matches (without set_id) */
    public static function score(object $c, array $cr): array
    {
        $title = self::normalizeText($c->current_title ?? '');
        $titleHay = ' ' . $title . ' ';
        $titleTokens = $title === '' ? [] : explode(' ', $title);

        $skillItems = [];
        foreach (self::parseSkills($c->skills ?? '') as $item) {
            $skillItems[] = self::normalizeText($item);
        }
        $skillsHay = ' ' . implode(' # ', $skillItems) . ' ';
        $skillTokens = array_unique(explode(' ', str_replace(' # ', ' ', trim($skillsHay))));

        // 1. Title (40%) - against each selected title, best one wins. Empty title: judged from skills, scored lower.
        $titlePct = 0;
        foreach ($cr['specs'] as $spec) {
            $titlePct = max($titlePct, $title !== ''
                ? self::titleScore($titleHay, $titleTokens, $spec)
                : self::titleFromSkills($skillsHay, $skillTokens, $spec));
            if ($titlePct === 100) {
                break;
            }
        }

        // 2. Skills (10%)
        if (! empty($cr['skills'])) {
            $matched = 0;
            foreach ($cr['skills'] as $skill) {
                if ($skill !== '' && (str_contains($skillsHay, ' ' . $skill . ' ') || str_contains($titleHay, ' ' . $skill . ' '))) {
                    $matched++;
                }
            }
            $skillPct = (int) round(100 * $matched / count($cr['skills']));
        } else {
            $skillPct = 0;
            foreach ($cr['specs'] as $spec) {
                if ($spec['phrase'] !== '' && str_contains($skillsHay, ' ' . $spec['phrase'] . ' ')) {
                    $skillPct = 100;
                    break;
                }
                if (array_intersect($spec['specific'], $skillTokens)) {
                    $skillPct = 50;
                }
            }
        }

        // 3. Location (25%) - 50 for current, 50 for preferred
        $cur = trim(LocationResolver::resolveIds($c->current_location ?? '') . ' ' . LocationResolver::resolveIds($c->city ?? '') . ' ' . LocationResolver::clean($c->state ?? ''));
        $pref = LocationResolver::resolveIds($c->preferred_location ?? '');
        $curStates = $cur !== '' ? LocationResolver::findStates($cur) : [];
        $prefStates = $pref !== '' ? LocationResolver::findStates($pref) : [];

        if ($cr['location_mode'] === 'any') {
            $locCurrent = $locPref = true;
        } elseif ($cr['location_mode'] === 'state') {
            $locCurrent = (bool) array_intersect($cr['locations'], $curStates);
            $locPref = (bool) array_intersect($cr['locations'], $prefStates);
        } else {
            $locCurrent = self::containsAny(' ' . $cur . ' ', $cr['locations']);
            $locPref = self::containsAny(' ' . $pref . ' ', $cr['locations']);
        }
        $locPct = ($locCurrent ? 50 : 0) + ($locPref ? 50 : 0);

        // 4. Experience (15%) - unknown experience is neutral, not zero
        $years = self::parseYears($c->total_experience ?? null) ?? self::parseYears($c->experience ?? null);
        if ($cr['min_exp'] === null && $cr['max_exp'] === null) {
            $expPct = 100;
        } elseif ($years === null) {
            $expPct = 50;
        } else {
            $min = $cr['min_exp'] ?? 0;
            $max = $cr['max_exp'] ?? 99;
            if ($years >= $min && $years <= $max) {
                $expPct = 100;
            } elseif ($years >= max(0, $min - 1) && $years <= $max + 2) {
                $expPct = 70;
            } else {
                $expPct = 30;
            }
        }

        // 5. Industry (10%)
        $candIndustry = LocationResolver::clean($c->industry ?? '');
        if ($cr['industry'] === '' || $candIndustry === '') {
            $indPct = 50;
        } elseif (str_contains($candIndustry, $cr['industry']) || str_contains($cr['industry'], $candIndustry)) {
            $indPct = 100;
        } else {
            $sig = fn ($text) => array_filter(explode(' ', $text), fn ($w) => strlen($w) >= 2 && ! in_array($w, MatchDictionary::INDUSTRY_STOP_WORDS, true));
            $indPct = array_intersect($sig($cr['industry']), $sig($candIndustry)) ? 60 : 0;
        }

        $overall = (int) round($titlePct * 0.40 + $locPct * 0.25 + $expPct * 0.15 + $indPct * 0.10 + $skillPct * 0.10);
        if ($titlePct === 0) {
            $overall = min($overall, 25);
        }

        $tier = $titlePct >= 70 ? 2 : ($titlePct > 0 ? 1 : 0);
        $rank = $tier * 100000 + (($locCurrent || $locPref) ? 10000 : 0) + $overall * 100 + $titlePct * 10 + $skillPct;

        $salary = (float) preg_replace('/[^0-9.]/', '', (string) ($c->expected_salary ?? ''));
        $mobile = substr(preg_replace('/\D/', '', (string) ($c->mobile ?? '')), -10);

        return [
            'overall' => min(100, $overall),
            'title_pct' => $titlePct,
            'skill_pct' => min(100, $skillPct),
            'loc_pct' => $locPct,
            'exp_pct' => $expPct,
            'ind_pct' => $indPct,
            'loc_current' => $locCurrent ? 1 : 0,
            'loc_pref' => $locPref ? 1 : 0,
            'rank_score' => $rank,
            'exp_years' => $years,
            'expected_salary' => $salary > 0 && $salary < 1e10 ? $salary : null,
            'industry' => $candIndustry !== '' ? substr($candIndustry, 0, 150) : null,
            'education' => ($edu = LocationResolver::clean($c->highest_qualification ?? '')) !== '' ? substr($edu, 0, 150) : null,
            'cur_loc' => self::locText($cur, $curStates, 255),
            'pref_loc' => self::locText($pref, $prefStates, 500),
            'mobile10' => strlen($mobile) === 10 ? $mobile : null,
            'cand_created_at' => $c->created_at ?? null,
            'birth_date' => self::birthDate($c->date_of_birth ?? null),
            'gender' => self::normalizeGender($c->gender ?? null),
        ];
    }

    /** A believable date of birth (14 to 80 years old), else null */
    public static function birthDate($value): ?string
    {
        $time = $value ? strtotime((string) $value) : false;
        if (! $time) {
            return null;
        }
        $year = (int) date('Y', $time);
        $thisYear = (int) date('Y');

        return ($year >= $thisYear - 80 && $year <= $thisYear - 14) ? date('Y-m-d', $time) : null;
    }

    /** male | female | other | null, from the many ways it is written (M, Male, FEMALE, f, ...) */
    public static function normalizeGender($value): ?string
    {
        $value = strtolower(trim((string) $value));
        if ($value === '') {
            return null;
        }
        if (in_array($value, ['m', 'male', 'man', 'boy', 'mr'], true)) {
            return 'male';
        }
        if (in_array($value, ['f', 'female', 'woman', 'girl', 'ms', 'mrs'], true)) {
            return 'female';
        }

        return in_array($value, ['other', 'others', 'transgender', 'non-binary', 'nonbinary'], true) ? 'other' : null;
    }

    private static function titleScore(string $hay, array $tokens, array $spec): int
    {
        if ($spec['phrase'] !== '' && str_contains($hay, ' ' . $spec['phrase'] . ' ')) {
            return 100;
        }
        $specific = $spec['specific'];
        $generic = $spec['generic'];
        $matchedGeneric = count(array_intersect($generic, $tokens));
        if (empty($specific)) {
            return $generic ? (int) round(100 * $matchedGeneric / count($generic)) : 0;
        }
        $matchedSpecific = count(array_intersect($specific, $tokens));
        if ($matchedSpecific > 0) {
            $fracGeneric = $generic ? $matchedGeneric / count($generic) : 1;

            return (int) round(100 * (0.8 * $matchedSpecific / count($specific) + 0.2 * $fracGeneric));
        }
        foreach ($spec['synonyms'] as $syn) {
            if ($syn !== '' && str_contains($hay, ' ' . $syn . ' ')) {
                return 60;
            }
        }

        return 0;
    }

    private static function titleFromSkills(string $skillsHay, array $skillTokens, array $spec): int
    {
        if ($spec['phrase'] !== '' && str_contains($skillsHay, ' ' . $spec['phrase'] . ' ')) {
            return 70;
        }
        if (! empty($spec['specific'])) {
            $matched = count(array_intersect($spec['specific'], $skillTokens));
            if ($matched === count($spec['specific'])) {
                return 60;
            }
            if ($matched > 0) {
                return 40;
            }
        }
        foreach ($spec['synonyms'] as $syn) {
            if ($syn !== '' && str_contains($skillsHay, ' ' . $syn . ' ')) {
                return 40;
            }
        }

        return 0;
    }

    /** ['city', [...city names and areas]] | ['state', [...state names]] | ['any', []] */
    private static function positionLocations(Position $position): array
    {
        $text = (string) ($position->locationText() ?? '');
        if (trim((string) $position->locations) !== '' && ! str_contains(strtolower($text), strtolower(trim($position->locations)))) {
            $text .= ', ' . $position->locations;
        }

        $cities = [];
        $states = [];
        foreach (preg_split('/[,;|\/]/', $text) as $part) {
            $part = LocationResolver::resolveIds($part);
            if ($part === '' || in_array($part, MatchDictionary::NO_LOCATION_WORDS, true)) {
                continue;
            }
            if (LocationResolver::isState($part)) {
                $states[] = $part;
                continue;
            }
            $found = LocationResolver::findCities($part);
            if (empty($found)) {
                $found = [$part];
            }
            foreach ($found as $city) {
                array_push($cities, ...LocationResolver::expandCity($city));
                // "Vehicle Factory Jabalpur" is a city entry of its own; candidates just write "Jabalpur"
                if (str_contains($city, ' ')) {
                    foreach (explode(' ', $city) as $word) {
                        if (isset(LocationResolver::cityStates()[$word])) {
                            array_push($cities, ...LocationResolver::expandCity($word));
                        }
                    }
                }
            }
        }

        if ($cities) {
            return ['city', array_values(array_unique($cities))];
        }

        return $states ? ['state', array_values(array_unique($states))] : ['any', []];
    }

    public static function parseSkills($value): array
    {
        $value = trim((string) $value);
        if ($value === '') {
            return [];
        }
        if (str_starts_with($value, '[')) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $value = implode(',', array_filter($decoded, 'is_scalar'));
            }
        }
        $skills = [];
        foreach (preg_split('/[,;|\n]/', $value) as $skill) {
            $skill = LocationResolver::clean($skill);
            if (strlen($skill) >= 2 && ! in_array($skill, MatchDictionary::SOFT_WORDS, true)) {
                $skills[] = $skill;
            }
        }

        return array_values(array_unique($skills));
    }

    public static function parseYears($value): ?float
    {
        $value = strtolower(trim((string) $value));
        if ($value === '') {
            return null;
        }
        if (is_numeric($value)) {
            $years = (float) $value;
        } elseif (preg_match('/(\d+(?:\.\d+)?)\s*(?:y|yr|yrs|year|years)\b/', $value, $y)) {
            $years = (float) $y[1];
            if (preg_match('/(\d+)\s*(?:m|mon|month|months)\b/', $value, $m)) {
                $years += $m[1] / 12;
            }
        } elseif (preg_match('/(\d+)\s*(?:m|mon|month|months)\b/', $value, $m)) {
            $years = $m[1] / 12;
        } elseif (str_contains($value, 'fresher')) {
            $years = 0;
        } elseif (preg_match('/\d+(?:\.\d+)?/', $value, $n)) {
            $years = (float) $n[0];
        } else {
            return null;
        }

        return ($years >= 0 && $years <= 60) ? round($years, 2) : null;
    }

    /** lower-case words, spelling-normalized (counsellor = counselor, sales = sale) */
    public static function normalizeText(?string $text): string
    {
        $clean = LocationResolver::clean($text);
        if ($clean === '') {
            return '';
        }

        return implode(' ', array_map([self::class, 'normalizeWord'], explode(' ', $clean)));
    }

    public static function normalizeWord(string $word): string
    {
        $word = preg_replace('/([a-z])\1+/', '$1', $word);
        if (strlen($word) > 3 && str_ends_with($word, 's')) {
            $word = substr($word, 0, -1);
        }

        return $word;
    }

    private static function containsAny(string $hay, array $needles): bool
    {
        foreach ($needles as $needle) {
            if ($needle !== '' && str_contains($hay, ' ' . $needle . ' ')) {
                return true;
            }
        }

        return false;
    }

    private static function locText(string $text, array $states, int $max): ?string
    {
        $value = trim($text . ($states ? ' | ' . implode(', ', $states) : ''));

        return $value !== '' ? substr($value, 0, $max) : null;
    }
}
