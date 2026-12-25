<?php



namespace App\Http\Controllers;



use App\Jobs\RelatedCandidateMailJob;

use App\Models\Candidate;

use App\Models\CandidateMatchSet;

use App\Models\Pipeline;

use App\Models\Position;

use App\Models\RelatedCandidateToken;

use Auth;

use DB;

use Illuminate\Http\Request;

use Illuminate\Pagination\LengthAwarePaginator;

use Illuminate\Pagination\Paginator;

use Illuminate\Support\Collection;

use Illuminate\Support\Facades\Http;

use App\Services\RelatedCandidate\LocationResolver;

use App\Services\RelatedCandidate\MatchSetBuilder;

use App\Services\RelatedCandidate\MatchSetQuery;



class RelatedCandidateController extends Controller

{
    public function related_candidate(Request $request, $position_id)
    {
        set_time_limit(120);

        $position = Position::findOrFail($position_id);
        $currentUser = Auth::user();
        $isOffrole = ($currentUser && $currentUser->software_category === 'offrole');
        $isAdmin = optional($currentUser)->role === 'admin';

        $selectedTitles = [];

        if ($request->filled('search_title')) {
            $selectedTitles = is_array($request->search_title)
                ? $request->search_title
                : explode(',', $request->search_title);

            $selectedTitles = array_values(
                array_filter(array_map('trim', $selectedTitles))
            );
        }

        if (empty($selectedTitles)) {
            $selectedTitles = [$position->position_name];
        }

        // Match set builder
        $builder = app(MatchSetBuilder::class);

        [$servable, $building] = $builder->resolve(
            $position,
            $selectedTitles
        );

        if ($building && $building->isBuilding()) {

            if (! $servable && (int) $building->scanned === 0) {
                $building = $builder->tickFromRequest($building, 3, true);
            }

            if ($building->isBuilding()) {
                $builder->dispatchJob($building);
            }

            if ($building->isServable()) {
                $servable = $building;
            }
        }


        $displaySet = $servable ?? $building;
        $matchQuery = app(MatchSetQuery::class);

        $paginated = $matchQuery->paginate(
            $displaySet,
            $position,
            $request,
            $isOffrole
        );


        // Full candidate access roles and user ID
        $isFranchiseOnrole = optional($currentUser)->software_category === 'franchise-onrole';

        $fullAccessRoles = [
            'admin',
            'business_head',
            'general_manager',
            'senior_manager',
        ];

        // Full access only for specified roles and IDs
        $hasFullAccess = $isFranchiseOnrole && (
            in_array(optional($currentUser)->role, $fullAccessRoles)
            || in_array((int) optional($currentUser)->id, [1031, 182, 1095])
        );

        // Only other franchise-onrole users get Top 20
        $isTop20User = $isFranchiseOnrole && !$hasFullAccess;

        if ($isTop20User) {
            $searched_candidate = collect($paginated->items())
                ->sortByDesc(fn($candidate) => (float) ($candidate->overall_percentage ?? 0))
                ->take(20)
                ->values();

            $totalCandidateCount = $searched_candidate->count();
        } else {

            $searched_candidate = $paginated;
            $totalCandidateCount = $paginated->total();
        }

        // Match status
        $matchStatus = [
            'set_id' => $building ? $building->id : null,
            'building' => $building && $building->isBuilding(),
            'failed' => $building && $building->status === 'failed',
            'first_build' => ! $servable,
            'progress' => $building ? $building->progress() : 100,
            'last_updated' => optional($displaySet->refreshed_at)->diffForHumans(),
        ];

        // Related position titles
        $userCategory = optional($currentUser)->software_category;

        $relatedPositionTitles = \Illuminate\Support\Facades\Cache::remember(
            'rel_pos_titles_' . md5($userCategory ?? 'all'),
            1800,
            function () use ($userCategory) {

                return Position::select('position_name')
                    ->whereNotNull('position_name')
                    ->where('position_name', '!=', '')
                    ->when(
                        $userCategory,
                        fn($q) => $q->where('software_category', $userCategory)
                    )
                    ->orderByDesc('id')
                    ->limit(500)
                    ->pluck('position_name')
                    ->unique()
                    ->sort()
                    ->values()
                    ->toArray();
            }
        );

        if (! in_array($position->position_name, $relatedPositionTitles)) {
            array_unshift($relatedPositionTitles, $position->position_name);
        }

        $isPartnerView = in_array(
            optional($currentUser)->software_category,
            ['franchise-onrole', 'partner']
        );

        // Top-50 users ko sirf dikhaye gaye 50 ke IDs, baaki sab ko saare IDs
        $allCandidateIds = $isTop20User
            ? $searched_candidate->pluck('id')->toArray()
            : $matchQuery->ids($displaySet, $position, $request, $isOffrole);

        return view(
            $isPartnerView
                ? 'partner.pages.related_candidate.related_candidate'
                : 'pages.related_candidate.related_candidate',
            [
                'searched_candidate' => $searched_candidate,
                'position' => $position,
                'total_candidate_count' => $totalCandidateCount,
                'request' => $request,
                'all_searched_candidate_ids' => $isPartnerView
                    ? $allCandidateIds
                    : [],
                'relatedPositionTitles' => $relatedPositionTitles,
                'matchStatus' => $matchStatus,
                'indiaStates' => array_values(LocationResolver::states()),
                'addedWithinOptions' => MatchSetQuery::ADDED_WITHIN,
                'industryOptions' => MatchSetQuery::industryOptions(),
            ]
        );
    }

    // public function related_candidate(Request $request, $position_id)
    // {
    //     set_time_limit(120);

    //     $position = Position::findOrFail($position_id);
    //     $currentUser = Auth::user();
    //     $isOffrole = ($currentUser && $currentUser->software_category === 'offrole');
    //     $isAdmin = optional($currentUser)->role === 'admin';

    //     $selectedTitles = [];

    //     if ($request->filled('search_title')) {
    //         $selectedTitles = is_array($request->search_title)
    //             ? $request->search_title
    //             : explode(',', $request->search_title);

    //         $selectedTitles = array_values(
    //             array_filter(array_map('trim', $selectedTitles))
    //         );
    //     }

    //     if (empty($selectedTitles)) {
    //         $selectedTitles = [$position->position_name];
    //     }

    //     // Match set builder
    //     $builder = app(MatchSetBuilder::class);

    //     [$servable, $building] = $builder->resolve(
    //         $position,
    //         $selectedTitles
    //     );

    //     if ($building && $building->isBuilding()) {

    //         if (! $servable && (int) $building->scanned === 0) {
    //             $building = $builder->tickFromRequest($building, 3, true);
    //         }

    //         if ($building->isBuilding()) {
    //             $builder->dispatchJob($building);
    //         }

    //         if ($building->isServable()) {
    //             $servable = $building;
    //         }
    //     }


    //     $displaySet = $servable ?? $building;

    //     $matchQuery = app(MatchSetQuery::class);

    //     $paginated = $matchQuery->paginate(
    //         $displaySet,
    //         $position,
    //         $request,
    //         $isOffrole
    //     );


    //     $isTop20User = !$isAdmin && in_array(
    //         optional($currentUser)->software_category,
    //         ['franchise-onrole', 'partner']
    //     );

    //     if ($isTop20User) {
    //         $searched_candidate = collect($paginated->items())
    //             ->sortByDesc(fn($candidate) => (float) ($candidate->overall_percentage ?? 0))
    //             ->take(20)
    //             ->values();

    //         $totalCandidateCount = $searched_candidate->count();
    //     } else {
    //         $searched_candidate = $paginated;
    //         $totalCandidateCount = $paginated->total();
    //     }

    //     // Match status
    //     $matchStatus = [
    //         'set_id' => $building ? $building->id : null,
    //         'building' => $building && $building->isBuilding(),
    //         'failed' => $building && $building->status === 'failed',
    //         'first_build' => ! $servable,
    //         'progress' => $building ? $building->progress() : 100,
    //         'last_updated' => optional($displaySet->refreshed_at)->diffForHumans(),
    //     ];

    //     // Related position titles
    //     $userCategory = optional($currentUser)->software_category;

    //     $relatedPositionTitles = \Illuminate\Support\Facades\Cache::remember(
    //         'rel_pos_titles_' . md5($userCategory ?? 'all'),
    //         1800,
    //         function () use ($userCategory) {

    //             return Position::select('position_name')
    //                 ->whereNotNull('position_name')
    //                 ->where('position_name', '!=', '')
    //                 ->when(
    //                     $userCategory,
    //                     fn($q) => $q->where('software_category', $userCategory)
    //                 )
    //                 ->orderByDesc('id')
    //                 ->limit(500)
    //                 ->pluck('position_name')
    //                 ->unique()
    //                 ->sort()
    //                 ->values()
    //                 ->toArray();
    //         }
    //     );

    //     if (! in_array($position->position_name, $relatedPositionTitles)) {
    //         array_unshift($relatedPositionTitles, $position->position_name);
    //     }

    //     $isPartnerView = in_array(
    //         optional($currentUser)->software_category,
    //         ['franchise-onrole', 'partner']
    //     );

    //     // Top-50 users ko sirf dikhaye gaye 50 ke IDs, baaki sab ko saare IDs
    //     $allCandidateIds = $isTop20User
    //         ? $searched_candidate->pluck('id')->toArray()
    //         : $matchQuery->ids($displaySet, $position, $request, $isOffrole);

    //     return view(
    //         $isPartnerView
    //             ? 'partner.pages.related_candidate.related_candidate'
    //             : 'pages.related_candidate.related_candidate',
    //         [
    //             'searched_candidate' => $searched_candidate,
    //             'position' => $position,
    //             'total_candidate_count' => $totalCandidateCount,
    //             'request' => $request,
    //             'all_searched_candidate_ids' => $isPartnerView
    //                 ? $allCandidateIds
    //                 : [],
    //             'relatedPositionTitles' => $relatedPositionTitles,
    //             'matchStatus' => $matchStatus,
    //             'indiaStates' => array_values(LocationResolver::states()),
    //             'addedWithinOptions' => MatchSetQuery::ADDED_WITHIN,
    //             'industryOptions' => MatchSetQuery::industryOptions(),
    //         ]
    //     );
    // }


    public function related_candidate_old(Request $request, $position_id)
    {
        set_time_limit(120);

        $position = Position::findOrFail($position_id);
        $currentUser = Auth::user();
        $isOffrole = ($currentUser && $currentUser->software_category === 'offrole');

        // Multi-select search titles support
        $selectedTitles = [];
        if ($request->filled('search_title')) {
            $selectedTitles = is_array($request->search_title) ? $request->search_title : explode(',', $request->search_title);
            $selectedTitles = array_values(array_filter(array_map('trim', $selectedTitles)));
        }
        if (empty($selectedTitles)) {
            $selectedTitles = [$position->position_name];
        }

        $builder = app(MatchSetBuilder::class);
        [$servable, $building] = $builder->resolve($position, $selectedTitles);

        if ($building && $building->isBuilding()) {
            if (! $servable && (int) $building->scanned === 0) {
                $building = $builder->tickFromRequest($building, 3, true);
            }
            if ($building->isBuilding()) {
                $builder->dispatchJob($building);
            }
            if ($building->isServable()) {
                $servable = $building;
            }
        }

        $displaySet = $servable ?? $building;
        $matchQuery = app(MatchSetQuery::class);
        $paginated = $matchQuery->paginate($displaySet, $position, $request, $isOffrole);

        $matchStatus = [
            'set_id' => $building ? $building->id : null,
            'building' => $building && $building->isBuilding(),
            'failed' => $building && $building->status === 'failed',
            'first_build' => ! $servable,
            'progress' => $building ? $building->progress() : 100,
            'last_updated' => optional($displaySet->refreshed_at)->diffForHumans(),
        ];

        $userCategory = optional($currentUser)->software_category;
        $relatedPositionTitles = \Illuminate\Support\Facades\Cache::remember('rel_pos_titles_' . md5($userCategory ?? 'all'), 1800, function () use ($userCategory) {
            return Position::select('position_name')
                ->whereNotNull('position_name')
                ->where('position_name', '!=', '')
                ->when($userCategory, fn($q) => $q->where('software_category', $userCategory))
                ->orderByDesc('id')
                ->limit(500)
                ->pluck('position_name')
                ->unique()
                ->sort()
                ->values()
                ->toArray();
        });
        if (! in_array($position->position_name, $relatedPositionTitles)) {
            array_unshift($relatedPositionTitles, $position->position_name);
        }

        $isPartnerView = in_array(optional($currentUser)->software_category, ['franchise-onrole', 'partner']);

        return view($isPartnerView ? 'partner.pages.related_candidate.related_candidate' : 'pages.related_candidate.related_candidate', [
            'searched_candidate' => $paginated,
            'position' => $position,
            'total_candidate_count' => $paginated->total(),
            'request' => $request,
            // Only the partner page has "select all across pages"
            'all_searched_candidate_ids' => $isPartnerView ? $matchQuery->ids($displaySet, $position, $request, $isOffrole) : [],
            'relatedPositionTitles' => $relatedPositionTitles,
            'matchStatus' => $matchStatus,
            'indiaStates' => array_values(LocationResolver::states()),
            'addedWithinOptions' => MatchSetQuery::ADDED_WITHIN,
            'industryOptions' => MatchSetQuery::industryOptions(),
        ]);
    }

    /** Polled by the page while matches are being built; does the work itself when no queue worker has it */
    public function relatedCandidateMatchStatus(Request $request, $position_id)
    {
        set_time_limit(60);

        $set = CandidateMatchSet::where('position_id', $position_id)->findOrFail((int) $request->set_id);
        $builder = app(MatchSetBuilder::class);
        // Returns at once when the queue job / another poll is on this set, or REQUEST_SLOTS requests are building
        if ($set->isBuilding()) {
            $set = $builder->tickFromRequest($set, 4);
            if ($set->isBuilding()) {
                $builder->dispatchJob($set);
            }
        }

        return response()->json([
            'status' => $set->status,
            'phase' => $set->phase,
            'progress' => $set->progress(),
            'scanned' => (int) $set->scanned,
            'to_scan' => $set->toScan(),
            'found' => (int) $set->total,
            'servable' => $set->isServable(),
        ]);
    }

    /** Cities of a state for the State / City filter */
    public function relatedCandidateStateCities(Request $request)
    {
        $cities = $request->filled('state') ? LocationResolver::citiesOfState($request->state) : [];
        sort($cities);

        return response()->json($cities);
    }

    //shainki

    // public function related_candidate(Request $request, $position_id)

    // {

    //     $position = Position::findOrFail($position_id);



    //     $already_in_pipeline = Pipeline::where('position_id', $position_id)

    //         ->pluck('candidate_id');

    //     $searchText = trim($position->position_name);

    //     $baseQuery = Candidate::query()

    //         ->select('id')

    //         ->whereNotIn('id', $already_in_pipeline);

    //     if (!empty($position->industry)) {

    //         $baseQuery->where('industry', $position->industry);

    //     }

    //     if (!empty($position->min_year_exp) && !empty($position->max_year_exp)) {

    //         $baseQuery->whereBetween('total_experience', [

    //             $position->min_year_exp,

    //             $position->max_year_exp

    //         ]);

    //     }

    //     if (!empty($searchText)) {

    //         $baseQuery->whereRaw(

    //             "MATCH(current_title) AGAINST(? IN NATURAL LANGUAGE MODE)",

    //             [$searchText]

    //         );

    //     }

    //     $candidateIds = $baseQuery->limit(2000)->pluck('id');

    //     $candidates = Candidate::whereIn('id', $candidateIds)

    //         ->paginate(50);

    //     return view('pages.related_candidate.related_candidate', [

    //         'searched_candidate' => $candidates,

    //         'position' => $position,

    //         'total_candidate_count' => $candidates->total(),

    //         'request' => $request,

    //         'all_searched_candidate_ids' => []

    //     ]);

    // }

    //vrinda mam

    // public function related_candidate(Request $request, $position_id)

    // {

    //     $position = Position::find($position_id);



    //     $already_in_pipeline = Pipeline::where('position_id', $position_id)->pluck('candidate_id')->toArray();

    //     $pattern = implode(',', array_map('preg_quote', explode(',', $position->skill_set)));



    //     $candidates = Candidate::select('id', 'name', 'mobile', 'email', 'current_company', 'current_title', 'current_location', 'preferred_location', 'highest_qualification', 'total_experience', 'current_salary', 'expected_salary', 'industry', 'skills', 'last_company', 'software_category')

    //         ->whereNotIn('id', $already_in_pipeline)

    //         ->where(function ($query) use ($position, $pattern) {

    //             $query->where('current_title', 'like', '%' . $position->position_name . '%')

    //                 ->orWhereRaw("skills REGEXP '{$pattern}'")

    //                 ->where('industry', $position->industry);

    //         });



    //     if ($request->current_location) {

    //         $candidates = $candidates->where('current_location', $position->locations);

    //     }

    //     if ($request->pref_location) {

    //         $candidates = $candidates->where('preferred_location', $position->locations);

    //     }

    //     if ($request->education) {

    //         $candidates = $candidates->where('highest_qualification', $position->edu_qualification);

    //     }

    //     if ($request->expected_salary) {

    //         $candidates = $candidates->whereBetween('expected_salary', [$position->min_salary, $position->max_salary]);

    //     }

    //     $candidates = $candidates->get()->toArray();

    //     $searched_candidate = [];

    //     $all_searched_candidate_ids = [];

    //     foreach ($candidates as $candidate) {

    //         $overall_percentage = $position_percentage = $skills_percentage = $location_percentage = $experience_percentage = 0;



    //         if (!empty($candidate['current_title'])) {

    //             $position_name_arr = array_unique(changeStringToArray($position->position_name));

    //             $matched_name_words = count(array_intersect(array_unique(changeStringToArray($candidate['current_title'])), $position_name_arr));

    //             $position_percentage = round(($matched_name_words / count($position_name_arr)) * 100);

    //         }



    //         if (!empty($candidate['skills'])) {

    //             $position_skill_arr = array_unique(explode(",", $position->skill_set));

    //             $matched_skill_words = count(array_intersect(array_unique(explode(',', $candidate['skills'])), $position_skill_arr));

    //             $skills_percentage = (($matched_skill_words / count($position_skill_arr)) * 100);

    //         }



    //         if (!empty($candidate['current_location']) && ($candidate['current_location'] == $position->locations)) {

    //             $location_percentage = 50;

    //         }

    //         if (!empty($candidate['preferred_location']) && ($candidate['preferred_location'] == $position->locations)) {

    //             $location_percentage = $location_percentage + 50;

    //         }



    //         if (!empty($candidate['total_experience']) && ($candidate['total_experience'] >= $position->min_year_exp) && ($candidate['total_experience'] <= $position->max_year_exp)) {

    //             $experience_percentage = 100;

    //         }



    //         $overall_percentage = ($position_percentage + $skills_percentage + $location_percentage + $experience_percentage) / 4;



    //         $candidate['position_percentage'] = $position_percentage;

    //         $candidate['skills_percentage'] = $skills_percentage;

    //         $candidate['location_percentage'] = $location_percentage;

    //         $candidate['experience_percentage'] = $experience_percentage;

    //         $candidate['overall_percentage'] = round($overall_percentage);

    //         if (!empty($request->skill_percentage) && ($candidate['skills_percentage'] < $request->skill_percentage)) {

    //             continue;

    //         }

    //         if (!empty($request->overall_percentage) && ($candidate['overall_percentage'] < $request->overall_percentage)) {

    //             continue;

    //         }

    //         if (empty($request->overall_percentage) && $candidate['overall_percentage'] < 30) {

    //             continue;

    //         }

    //         $searched_candidate[] = $candidate;

    //         $all_searched_candidate_ids[] = $candidate['id']. '__' .$candidate['overall_percentage'];

    //     }



    //     usort($searched_candidate, function ($a, $b) {

    //         return $b['overall_percentage'] <=> $a['overall_percentage'];

    //     });

    //     $total_candidate_count = count($searched_candidate);

    //     $searched_candidate = $this->paginate($searched_candidate);

    //     return view('pages.related_candidate.related_candidate', compact('searched_candidate', 'position', 'total_candidate_count', 'request', 'all_searched_candidate_ids'));

    // }



    public function paginate($items, $perPage = 10, $page = null)

    {

        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);

        $items = $items instanceof Collection ? $items : Collection::make($items);



        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, [

            'path' => Paginator::resolveCurrentPath(),

            'pageName' => 'page',

        ]);
    }



    private static function calculateMatchPercentage($candidateData, $positionData)

    {

        if (empty($candidateData) || empty($positionData)) {

            return 0;
        }



        $candidateArr = array_unique(explode(',', strtolower($candidateData)));

        $positionArr = array_unique(explode(',', strtolower($positionData)));



        $matchedWords = count(array_intersect($candidateArr, $positionArr));



        return ! empty($positionArr) ? round(($matchedWords / count($positionArr)) * 100) : 0;
    }



    private static function calculateLocationMatch($candidate, $positionLocations)

    {

        $locationPercentage = 0;

        $locations = explode(',', $positionLocations);



        if (in_array($candidate->current_location, $locations)) {

            $locationPercentage += 50;
        }



        if (in_array($candidate->preferred_location, $locations)) {

            $locationPercentage += 50;
        }



        return $locationPercentage;
    }



    /**

     * Calculate experience match percentage.

     */

    private static function calculateExperienceMatch($candidateExperience, $minExp, $maxExp)

    {

        return ($candidateExperience >= $minExp && $candidateExperience <= $maxExp) ? 100 : 0;
    }



    public function related_candidate_oo(Request $request, $position_id)

    {

        $position = Position::find($position_id);



        if (! $position) {

            return response()->json(['error' => 'Position not found'], 404);
        }



        $already_in_pipeline = Pipeline::where('position_id', $position_id)->pluck('candidate_id')->toArray();



        // Optimized Skill Filtering

        $skills = explode(',', $position->skill_set);



        $candidates = Candidate::select([

            'id',

            'name',

            'mobile',

            'email',

            'current_company',

            'current_title',

            'current_location',

            'preferred_location',

            'highest_qualification',

            'total_experience',

            'current_salary',

            'expected_salary',

            'industry',

            'skills',

            'last_company',

            'software_category',

        ])

            ->whereNotIn('id', $already_in_pipeline)

            ->where('industry', $position->industry)

            ->where(function ($query) use ($position, $skills) {

                $query->where('current_title', 'like', "%{$position->position_name}%");



                foreach ($skills as $skill) {

                    $query->orWhere('skills', 'like', "%{$skill}%");
                }
            });



        // Apply Filters

        if ($request->filled('current_location')) {

            $candidates->where('current_location', $position->locations);
        }



        if ($request->filled('pref_location')) {

            $candidates->where('preferred_location', $position->locations);
        }



        if ($request->filled('education')) {

            $candidates->where('highest_qualification', $position->edu_qualification);
        }



        if ($request->filled('expected_salary')) {

            $candidates->whereBetween('expected_salary', [$position->min_salary, $position->max_salary]);
        }



        // Paginate Early to Avoid Memory Issues

        $candidates = $candidates->paginate(50); // Change 50 to any suitable limit



        // Process Matching Scores

        $searched_candidate = $candidates->map(function ($candidate) use ($position) {

            $candidate->position_percentage = $this->calculatePositionMatch($candidate->current_title, $position->position_name);

            $candidate->skills_percentage = $this->calculateSkillMatch($candidate->skills, $position->skill_set);

            $candidate->location_percentage = $this->calculateLocationMatch($candidate->current_location, $candidate->preferred_location, $position->locations);

            $candidate->experience_percentage = $this->calculateExperienceMatch($candidate->total_experience, $position->min_year_exp, $position->max_year_exp);



            $candidate->overall_percentage = round(

                ($candidate->position_percentage + $candidate->skills_percentage + $candidate->location_percentage + $candidate->experience_percentage) / 4

            );



            return $candidate;
        })->filter(function ($candidate) use ($request) {

            return (! $request->filled('skill_percentage') || $candidate->skills_percentage >= $request->skill_percentage) &&

                (! $request->filled('overall_percentage') || $candidate->overall_percentage >= $request->overall_percentage) &&

                ($request->missing('overall_percentage') || $candidate->overall_percentage >= 30);
        })->sortByDesc('overall_percentage')->values();



        $total_candidate_count = $searched_candidate->count();



        return view('pages.related_candidate.related_candidate', compact('searched_candidate', 'position', 'total_candidate_count', 'request'));
    }



    private function calculatePositionMatch($currentTitle, $positionName)

    {

        if (empty($currentTitle) || empty($positionName)) {

            return 0;
        }



        // Convert strings into arrays of words

        $positionNameArr = array_unique($this->changeStringToArray($positionName));

        $currentTitleArr = array_unique($this->changeStringToArray($currentTitle));



        // Find common words

        $matchedWords = count(array_intersect($currentTitleArr, $positionNameArr));



        // Avoid division by zero

        return count($positionNameArr) > 0 ? round(($matchedWords / count($positionNameArr)) * 100) : 0;
    }



    private function calculateSkillMatch($candidateSkills, $requiredSkills)

    {

        if (empty($candidateSkills) || empty($requiredSkills)) {

            return 0;
        }



        // Convert comma-separated strings into arrays and remove duplicates

        $candidateSkillArr = array_unique(array_map('trim', explode(',', strtolower($candidateSkills))));

        $requiredSkillArr = array_unique(array_map('trim', explode(',', strtolower($requiredSkills))));



        // Find matching skills

        $matchedSkills = count(array_intersect($candidateSkillArr, $requiredSkillArr));



        // Avoid division by zero

        return count($requiredSkillArr) > 0 ? round(($matchedSkills / count($requiredSkillArr)) * 100) : 0;
    }



    // private function calculateLocationMatch($currentLocation, $preferredLocation, $positionLocation)

    // {

    //     $score = 0;



    //     if (!empty($currentLocation) && $currentLocation === $positionLocation) {

    //         $score += 50; // If the candidate's current location matches the position's location

    //     }



    //     if (!empty($preferredLocation) && $preferredLocation === $positionLocation) {

    //         $score += 50; // If the candidate's preferred location matches the position's location

    //     }



    //     return $score; // Returns 0, 50, or 100

    // }



    // private function calculateExperienceMatch($candidateExperience, $minExperience, $maxExperience)

    // {

    //     if (empty($candidateExperience) || empty($minExperience) || empty($maxExperience)) {

    //         return 0; // No experience data available

    //     }



    //     // If candidate's experience is within the required range

    //     if ($candidateExperience >= $minExperience && $candidateExperience <= $maxExperience) {

    //         return 100; // Perfect match

    //     }



    //     // If candidate has slightly less experience, give a partial score

    //     if ($candidateExperience >= ($minExperience - 1) && $candidateExperience < $minExperience) {

    //         return 50; // Close match, but slightly below requirement

    //     }



    //     // If candidate has more experience than required, give a partial score

    //     if ($candidateExperience > $maxExperience) {

    //         return 75; // More experience than required, but still relevant

    //     }



    //     return 0; // No match

    // }



    // public function related_candidate(Request $request, $position_id)

    // {

    //     $position = Position::find($position_id);



    //     $already_in_pipeline = Pipeline::where('position_id', $position_id)->pluck('candidate_id')->toArray();



    //     $pattern = implode(',', array_map('preg_quote', explode(',', $position->skill_set)));

    //     // dd($pattern);

    //     $candidates = Candidate::select('id', 'name', 'mobile', 'email', 'current_company', 'current_title', 'current_location', 'preferred_location', 'highest_qualification', 'total_experience', 'current_salary', 'expected_salary', 'industry', 'skills', 'last_company', 'software_category')

    //         ->whereNotIn('id', $already_in_pipeline)

    //         ->where(function ($query) use ($position, $pattern) {

    //             $query->where('current_title', 'like', '%' . $position->position_name . '%')

    //                 ->orWhereRaw("skills REGEXP '{$pattern}'")

    //                 ->where('industry', $position->industry);

    //         });



    //     if ($request->current_location) {

    //         $candidates = $candidates->where('current_location', $position->locations);

    //     }



    //     if ($request->pref_location) {

    //         $candidates = $candidates->where('preferred_location', $position->locations);

    //     }



    //     if ($request->education) {

    //         $candidates = $candidates->where('highest_qualification', $position->edu_qualification);

    //     }



    //     if ($request->expected_salary) {

    //         $candidates = $candidates->whereBetween('expected_salary', [$position->min_salary, $position->max_salary]);

    //     }

    //     $sql = vsprintf(str_replace('?', "'%s'", $candidates->toSql()), $candidates->getBindings());



    //     $candidates = $candidates->get()->toArray();



    //     $searched_candidate = [];

    //     $all_searched_candidate_ids = [];

    //     foreach ($candidates as $candidate) {

    //         $overall_percentage = $position_percentage = $skills_percentage = $location_percentage = $experience_percentage = 0;



    //         if (!empty($candidate['current_title'])) {

    //             $position_name_arr = array_unique(changeStringToArray($position->position_name));

    //             $matched_name_words = count(array_intersect(array_unique(changeStringToArray($candidate['current_title'])), $position_name_arr));

    //             $position_percentage = round(($matched_name_words / count($position_name_arr)) * 100);

    //         }



    //         if (!empty($candidate['skills'])) {

    //             $position_skill_arr = array_unique(explode(",", $position->skill_set));

    //             $matched_skill_words = count(array_intersect(array_unique(explode(',', $candidate['skills'])), $position_skill_arr));

    //             $skills_percentage = (($matched_skill_words / count($position_skill_arr)) * 100);

    //         }



    //         if (!empty($candidate['current_location']) && ($candidate['current_location'] == $position->locations)) {

    //             $location_percentage = 50;

    //         }



    //         if (!empty($candidate['preferred_location']) && ($candidate['preferred_location'] == $position->locations)) {

    //             $location_percentage = $location_percentage + 50;

    //         }



    //         if (!empty($candidate['total_experience']) && ($candidate['total_experience'] >= $position->min_year_exp) && ($candidate['total_experience'] <= $position->max_year_exp)) {

    //             $experience_percentage = 100;

    //         }



    //         $overall_percentage = ($position_percentage + $skills_percentage + $location_percentage + $experience_percentage) / 4;



    //         $candidate['position_percentage'] = $position_percentage;

    //         $candidate['skills_percentage'] = $skills_percentage;

    //         $candidate['location_percentage'] = $location_percentage;

    //         $candidate['experience_percentage'] = $experience_percentage;

    //         $candidate['overall_percentage'] = round($overall_percentage);

    //         if (!empty($request->skill_percentage) && ($candidate['skills_percentage'] < $request->skill_percentage)) {

    //             continue;

    //         }

    //         if (!empty($request->overall_percentage) && ($candidate['overall_percentage'] < $request->overall_percentage)) {

    //             continue;

    //         }

    //         if (empty($request->overall_percentage) && $candidate['overall_percentage'] < 30) {

    //             continue;

    //         }

    //         $searched_candidate[] = $candidate;

    //         $all_searched_candidate_ids[] = $candidate['id'] . '__' . $candidate['overall_percentage'];

    //     }



    //     usort($searched_candidate, function ($a, $b) {

    //         return $b['overall_percentage'] <=> $a['overall_percentage'];

    //     });

    //     $total_candidate_count = count($searched_candidate);

    //     $searched_candidate = $this->paginate($searched_candidate);

    //     return view('pages.related_candidate.related_candidate', compact('searched_candidate', 'position', 'total_candidate_count', 'request', 'all_searched_candidate_ids'));

    // }



    // public function related_candidate(Request $request, $position_id)

    // {

    //     $position = Position::find($position_id);



    //     $already_in_pipeline = Pipeline::where('position_id', $position_id)->pluck('candidate_id')->toArray();

    //     $pattern = implode(',', array_map('preg_quote', explode(',', $position->skill_set)));



    //     $candidates = Candidate::select('id', 'name', 'mobile', 'email', 'current_company', 'current_title', 'current_location', 'preferred_location', 'highest_qualification', 'total_experience', 'current_salary', 'expected_salary', 'industry', 'skills', 'last_company', 'software_category')

    //         ->whereNotIn('id', $already_in_pipeline)

    //         ->where(function ($query) use ($position, $pattern) {

    //             $query->where('current_title', 'like', '%' . $position->position_name . '%')

    //                 ->orWhereRaw("skills REGEXP '{$pattern}'")

    //                 ->where('industry', $position->industry);

    //         });

    //     if ($request->current_location) {

    //         $candidates = $candidates->where('current_location', $position->locations);

    //     }

    //     if ($request->pref_location) {

    //         $candidates = $candidates->where('preferred_location', $position->locations);

    //     }

    //     if ($request->education) {

    //         $candidates = $candidates->where('highest_qualification', $position->edu_qualification);

    //     }

    //     if ($request->expected_salary) {

    //         $candidates = $candidates->whereBetween('expected_salary', [$position->min_salary, $position->max_salary]);

    //     }

    //     $candidates = $candidates->get()->toArray();

    //     $searched_candidate = [];

    //     $all_searched_candidate_ids = [];

    //     foreach ($candidates as $candidate) {

    //         $overall_percentage = $position_percentage = $skills_percentage = $location_percentage = $experience_percentage = 0;



    //         if (!empty($candidate['current_title'])) {

    //             $position_name_arr = array_unique(changeStringToArray($position->position_name));

    //             $matched_name_words = count(array_intersect(array_unique(changeStringToArray($candidate['current_title'])), $position_name_arr));

    //             $position_percentage = round(($matched_name_words / count($position_name_arr)) * 100);

    //         }



    //         if (!empty($candidate['skills'])) {

    //             $position_skill_arr = array_unique(explode(",", $position->skill_set));

    //             $matched_skill_words = count(array_intersect(array_unique(explode(',', $candidate['skills'])), $position_skill_arr));

    //             $skills_percentage = (($matched_skill_words / count($position_skill_arr)) * 100);

    //         }



    //         if (!empty($candidate['current_location']) && ($candidate['current_location'] == $position->locations)) {

    //             $location_percentage = 50;

    //         }

    //         if (!empty($candidate['preferred_location']) && ($candidate['preferred_location'] == $position->locations)) {

    //             $location_percentage = $location_percentage + 50;

    //         }



    //         if (!empty($candidate['total_experience']) && ($candidate['total_experience'] >= $position->min_year_exp) && ($candidate['total_experience'] <= $position->max_year_exp)) {

    //             $experience_percentage = 100;

    //         }



    //         $overall_percentage = ($position_percentage + $skills_percentage + $location_percentage + $experience_percentage) / 4;



    //         $candidate['position_percentage'] = $position_percentage;

    //         $candidate['skills_percentage'] = $skills_percentage;

    //         $candidate['location_percentage'] = $location_percentage;

    //         $candidate['experience_percentage'] = $experience_percentage;

    //         $candidate['overall_percentage'] = round($overall_percentage);

    //         if (!empty($request->skill_percentage) && ($candidate['skills_percentage'] < $request->skill_percentage)) {

    //             continue;

    //         }

    //         if (!empty($request->overall_percentage) && ($candidate['overall_percentage'] < $request->overall_percentage)) {

    //             continue;

    //         }

    //         if (empty($request->overall_percentage) && $candidate['overall_percentage'] < 30) {

    //             continue;

    //         }

    //         $searched_candidate[] = $candidate;

    //         $all_searched_candidate_ids[] = $candidate['id'];

    //     }



    //     usort($searched_candidate, function ($a, $b) {

    //         return $b['overall_percentage'] <=> $a['overall_percentage'];

    //     });

    //     $total_candidate_count = count($searched_candidate);

    //     $searched_candidate = $this->paginate($searched_candidate);

    //     return view('pages.related_candidate.related_candidate', compact('searched_candidate', 'position', 'total_candidate_count', 'request', 'all_searched_candidate_ids'));

    // }



    public function send_related_candidate_mail(Request $request)

    {

        try {

            $selected_candidates_data = ! empty($request->selectedCandidate) ? array_unique(explode(',', $request->selectedCandidate)) : [];

            $selected_candidates_percentage = $selected_candidates = [];

            foreach ($selected_candidates_data as $candidate) {

                $data_array = explode('__', $candidate);

                $selected_candidates_percentage[$data_array[0]] = $data_array[1];

                array_push($selected_candidates, $data_array[0]);
            }

            $mail_date = date('Y-m-d h:i:s');

            $numericIds = [];

            $importIds = [];

            foreach ($selected_candidates as $sId) {

                if (str_starts_with($sId, 'imp_')) {

                    $importIds[] = (int) str_replace('imp_', '', $sId);
                } elseif (is_numeric($sId)) {

                    $numericIds[] = (int) $sId;
                }
            }



            $candidates = [];

            if (! empty($numericIds)) {

                $candList = Candidate::select('id', 'name', 'email')->whereIn('id', $numericIds)->get()->toArray();

                $candidates = array_merge($candidates, $candList);
            }



            if (! empty($importIds) && \Illuminate\Support\Facades\Schema::hasTable('new_import_candidates')) {

                $impList = \App\Models\NewImportCandidate::select('id', 'name', 'email')->whereIn('id', $importIds)->get();

                foreach ($impList as $imp) {

                    $candidates[] = [

                        'id' => 'imp_' . $imp->id,

                        'name' => $imp->name ?? 'Candidate',

                        'email' => $imp->email ?? '',

                    ];
                }
            }



            $position = Position::select('id', 'position_name', 'min_year_exp', 'max_year_exp', 'min_salary', 'max_salary', 'job_type', 'skill_set', 'job_description')->find($request->positionId);

            if (! empty($candidates)) {

                foreach ($candidates as $candidate) {

                    $token = base64_encode($candidate['id'] . '_' . $request->positionId . '_' . $mail_date);

                    $from_date = strtotime(date('Y-m-d', strtotime($mail_date)));

                    $expire_date = date('Y-m-d', strtotime(' 15 days', $from_date));

                    $validate_email = [

                        'email' => $candidate['email'],

                    ];

                    $ch = curl_init();

                    $url = 'https://happyhire.co.in/bulk_validate/single_mail_api/';

                    curl_setopt($ch, CURLOPT_URL, $url);

                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                    curl_setopt($ch, CURLOPT_HEADER, false);

                    curl_setopt($ch, CURLOPT_POST, true);

                    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($validate_email));

                    $valid_email_response = curl_exec($ch);

                    curl_close($ch);

                    $valid_email_response = json_decode($valid_email_response);

                    if ($valid_email_response->status == 'valid') {

                        $details = [

                            'name' => $candidate['name'],

                            'email' => $valid_email_response->email ?? '',

                            'position_name' => $position->position_name,

                            'exp_range' => $position->min_year_exp . ' To' . $position->max_year_exp . ' Years',

                            'salary_range' => $position->min_salary . ' To' . $position->max_salary,

                            'job_type' => $position->job_type,

                            'skillSet' => $position->skill_set,

                            'auth_email' => Auth::user()->email,

                            'auth_name' => Auth::user()->name,

                            'auth_number' => Auth::user()->contact,

                            'job_description' => $position->job_description,

                            'link' => url('prescreening') . '?token=' . $token,

                            'percentage' => $selected_candidates_percentage[$candidate['id']],

                            'expire_date' => $expire_date,

                        ];

                        // RelatedCandidateMailJob::dispatch($details)->delay(now()->addMinutes(70));

                        RelatedCandidateMailJob::dispatch($details);
                    } else {
                    }



                    $candTokenId = str_starts_with((string)$candidate['id'], 'imp_') ? (int)str_replace('imp_', '', $candidate['id']) : (int)$candidate['id'];

                    $related_candidate_token = RelatedCandidateToken::where(['candidate_id' => $candTokenId, 'position_id' => $request->positionId, 'mail_send_by_id' => Auth::user()->id])->first();

                    if (empty($related_candidate_token)) {

                        $related_candidate_token = new RelatedCandidateToken();
                    }

                    $related_candidate_token->token = $token;

                    $related_candidate_token->candidate_id = $candTokenId;

                    $related_candidate_token->position_id = $request->positionId;

                    $related_candidate_token->mail_send_by_id = Auth::user()->id;

                    $related_candidate_token->expire_date = $expire_date;

                    $related_candidate_token->percentage = $selected_candidates_percentage[$candidate['id']] ?? 0;

                    $related_candidate_token->save();
                }
            }



            return 1;
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }



    public function prescreening(Request $request)

    {

        $candidate_data = RelatedCandidateToken::where('token', $request['token'])->with('candidate', 'sendBy', 'position:id,position_name')->first();

        if (! empty($candidate_data)) {

            $current_date = date('Y-m-d');

            if ($candidate_data->expire_date >= $current_date) {

                if (! empty($candidate_data->candidate->gender) && in_array($candidate_data->candidate->gender, ['female', 'FEMALE', 'Female'])) {

                    $candidate_image = url('images/femaleimage.jpg');
                } else {

                    $candidate_image = url('images/maleimage.jpg');
                }



                return view('pages.related_candidate.prescreening.form', compact('candidate_data', 'candidate_image'));
            } else {

                $message = 'This link is expired. You can contact to our executive though mail';

                // The sender's user account may have been deleted since the mail went out
                $mail = optional($candidate_data->sendBy)->email;

                $phone_number = optional($candidate_data->sendBy)->contact;



                return view('pages.related_candidate.prescreening.error_page', compact('message', 'mail', 'phone_number'));
            }
        } else {

            $message = 'Invalid Request';



            return view('pages.related_candidate.prescreening.error_page', compact('message'));
        }
    }



    public function prescreeningStoreData(Request $request, $id)

    {

        if (empty($id)) {

            $message = 'Invalid Request';



            return view('pages.related_candidate.prescreening.error_page', compact('message'));
        }

        $candidate_data = RelatedCandidateToken::where('id', $id)->first();

        // $candidate_data = RelatedCandidateToken::where('id', $id)->first();

        $candidate_data = RelatedCandidateToken::where('id', $id)->with('candidate', 'sendBy', 'position:id,position_name')->first();

        if (empty($candidate_data)) {

            $message = 'Candidate Not Found';



            return view('pages.related_candidate.prescreening.error_page', compact('message'));
        }

        $current_date = date('Y-m-d');

        if ($candidate_data->expire_date < $current_date) {

            $message = 'This link is expired. You can contact to our executive though mail';

            $mail = $candidate_data->sendBy->email;

            $phone_number = $candidate_data->sendBy->contact;



            return view('pages.related_candidate.prescreening.error_page', compact('message', 'mail', 'phone_number'));
        }

        $candidate_data->is_interested = $request->is_interested;

        $candidate_data->is_experienced = $request->is_exp;

        $candidate_data->experience_range = $request->exp_year;

        $candidate_data->relocate = $request->relocate;

        $candidate_data->current_ctc = $request->current_ctc;

        $candidate_data->expected_ctc = $request->exp_ctc;

        $candidate_data->revert_date = date('Y-m-d');

        $candidate_data->notice_period = $request->notice_period;

        $candidate_data->changed_email = $request->changed_email;

        $candidate_data->changed_mobile = $request->changed_mobile;

        $candidate_data->popup_seen = 0; // Trigger popup on recruiter's dashboard

        $candidate_data->save();



        try {

            if ($candidate_data->sendBy && $candidate_data->sendBy->email) {

                // Dynamically apply recruiter's SMTP settings if available

                $recruiter_app_password = \App\Models\EmailAppPassword::where('user_id', $candidate_data->mail_send_by_id)->first();

                if ($recruiter_app_password) {

                    $host = ($recruiter_app_password->account_type === 'zoho') ? 'smtp.zoho.in' : 'smtp.gmail.com';

                    app('config')->set('mail.mailers.smtp', [

                        'transport' => 'smtp',

                        'host' => $host,

                        'port' => 587,

                        'encryption' => 'tls',

                        'username' => $recruiter_app_password->email_address,

                        'password' => $recruiter_app_password->app_password,

                    ]);

                    \Illuminate\Support\Facades\Mail::purge('smtp');
                }



                \Illuminate\Support\Facades\Mail::to($candidate_data->sendBy->email)

                    ->send(new \App\Mail\PrescreeningRevertMail($candidate_data));
            }
        } catch (\Exception $e) {

            \Log::error('Failed to send prescreening revert mail: ' . $e->getMessage());
        }



        return redirect('prescreening/thank-you');
    }



    public function view_mail_revert(Request $request, $position_id)
    {

        $baseQuery = RelatedCandidateToken::where('position_id', $position_id);
        $total_mail_send_count = (clone $baseQuery)->count();
        $total_revert_count = (clone $baseQuery)->whereNotNull('is_interested')->count();
        $candidate_data = (clone $baseQuery);
        $filter = $request->get('filter');

        if ($filter === 'reverted') {
            $candidate_data = $candidate_data->whereNotNull('is_interested');
        } elseif ($filter === 'pending') {
            $candidate_data = $candidate_data->whereNull('is_interested');
        }

        $candidate_data = $candidate_data->with(['candidate', 'position', 'sendBy', 'remarkBy'])->orderByDesc('id')->paginate(25);
        if (in_array(Auth::user()->software_category, ['partner', 'franchise-onrole'])) {
            return view('partner.pages.related_candidate.view_mail_revert', compact('candidate_data', 'total_revert_count', 'total_mail_send_count', 'position_id'));
        }

        return view('pages.related_candidate.view_mail_revert', compact('candidate_data', 'total_revert_count', 'total_mail_send_count', 'position_id', 'filter'));
    }



    public function view_mail_revert_search(Request $request)

    {

        $position_id = $request->position_id;

        $candidate_data = RelatedCandidateToken::where('position_id', $position_id);

        if (! empty($request->is_exp)) {

            $candidate_data = $candidate_data->where('is_experienced', $request->is_exp);
        }

        if (! empty($request->exp_range)) {

            $candidate_data = $candidate_data->where('experience_range', $request->exp_range);
        }

        if (! empty($request->current_ctc)) {

            $candidate_data = $candidate_data->where('current_ctc', $request->current_ctc);
        }

        if (! empty($request->expected_ctc)) {

            $candidate_data = $candidate_data->where('expected_ctc', $request->expected_ctc);
        }

        if (! empty($request->notice_period)) {

            $candidate_data = $candidate_data->where('notice_period', $request->notice_period);
        }

        if (! empty($request->relocate)) {

            $candidate_data = $candidate_data->where('relocate', $request->relocate);
        }

        $candidate_data = $candidate_data->paginate(25);



        $total_revert_count = 0;

        $total_mail_send_count = 0;



        if (in_array(Auth::user()->software_category, ['partner', 'franchise-onrole'])) {

            return view('partner.pages.related_candidate.view_mail_revert_search', compact('candidate_data', 'total_revert_count', 'total_mail_send_count', 'position_id'));
        }



        return view('pages.related_candidate.view_mail_revert_search', compact('candidate_data', 'total_revert_count', 'total_mail_send_count', 'position_id'));
    }



    public function compareJsonToTable()

    {

        $position = Position::find(47);

        $similarityPercentages = [];



        // Retrieve the JSON data from the table and compare with the given JSON

        $query = \DB::table('candidates')

            // ->whereRaw('JSON_CONTAINS(resume_parser_json, ?)', [$position->jd_json])

            ->whereNotNull('resume_parser_json')

            ->select('resume_parser_json')

            ->get();

        foreach ($query as $row) {

            if (! empty($position->jd_json) && ! empty($tableJson)) {

                $tableJson = $row->resume_parser_json;

                $similarityPercentage = $this->calculateJsonSimilarity($position->jd_json, $tableJson);

                $similarityPercentages[] = $similarityPercentage;
            }
        }



        return $similarityPercentages;
    }



    public function calculateJsonSimilarityOld($json1, $json2)

    {

        $decodedJson1 = json_decode($json1, true);

        $decodedJson2 = json_decode($json2, true);



        $matchingKeys = count(array_intersect_key($decodedJson1, $decodedJson2));

        $totalKeys = count($decodedJson1) + count($decodedJson2);



        $similarityPercentage = ($matchingKeys / $totalKeys) * 100;



        return $similarityPercentage;
    }



    public function calculateJsonSimilarity($jsonArray1, $jsonArray2)

    {

        $array1 = $this->flattenArray(json_decode($jsonArray1, true));

        $array2 = $this->flattenArray(json_decode($jsonArray2, true));

        $JD = collect($array1);

        $Candidate = collect($array2);

        $count = $JD->intersect($Candidate)->count();

        $percentage = ($count / $JD->count()) * 100;



        return $percentage;
    }



    public function unique_multidim_array($array, $key)

    {

        $temp_array = [];

        $i = 0;

        $key_array = [];



        foreach ($array as $val) {

            if (! in_array($val->$key, $key_array)) {

                $key_array[$i] = $val->$key;

                $temp_array[$i] = $val;
            }

            $i++;
        }



        return $temp_array;
    }



    public function test()

    {

        $jsonArray2 = '{"Skills":["Platforms","Windows/Linux","Python","Web Technologies","HTML","CSS","JavaScript","JQuery","Bootstrap","Material","Django","Django","Rest Framework","Angular","VSCode","Sublime Text","MySQL","Sqlite3","PSQL","Postman"],"Additional_Skills":[],"Education":[{"Level":"Bachelor of Technology(CSE)","term":"2019","percentage":"69.76","college_school":"Unknown"},{"college_school":"ABES Engineering College","term":"2015","percentage":"81","Level":"Unknown"},{"college_school":"Harihar Singh Academy","Level":"Matriculation(CBSE","term":"2013","percentage":"9.4"},{"college_school":"ST. Joseph School","Level":"Unknown","term":"Unknown","percentage":"Unknown"}],"work_experience":[{"Work_Exp_Summary":"I Have 3+ years of professional IT experience in Python & Django. Good Extensive experience in Developing/Handling highly interactive web-based applications, especially using Python & Django. Basic understanding of front-end technologies, such as HTML, CSS, Javascript, and JQuery. Having good knowledge of Object-oriented programming concepts. Familiarity with MySQL/Sqlite3/Postgres databases and their declarative query languages. Proficient understanding of code versioning tools, such as Git and Gitlab. Excellent analytical, problem-solving, and programming skills. Committed, goal-oriented & has the zeal to learn new things & technologies. Possess good problem-solving skills, having the capability to work alone. Ability to learn new technologies and also to deliver outputs within short deadlines","Work_Desgination":"Unknown","Work_Organisation":"Unknown","Work_Duration":"Unknown"},{"Work_Duration":"Aug 2019 - Till Date","Work_Organisation":"VVDN Technologies","Work_Desgination":"Software Developer","Work_Exp_Summary":"Unknown"}],"Interest":[],"Current_designation":[],"Achievements":["Project Details Project 4: Human Resource Management System (HRMS) Technologies/Framework - Python, Django, Postgresql, HTML, CSS, Bootstrap, JQuery, Angularjs, JavaScript Description: The application is developed for the management of employee data and the joining process. It has Talent Acquisition(TA) module for shortlisting candidate profiles and giving offers. OnBoarding module onboards the offered candidate into organization, Employee Salary module for managing salary of the employees. Dashboard for getting reports for different modules . Import module to import bulk data on the tool","Project 3: Nexus Technologies/Framework - Python, Django, Postgresql, Django rest framework,HTML, CSS, JQuery, JavaScript, Bootstrap,Social Auth Description: The application is developed for managing travel, reimbursement and courier requests . Its web and mobile app . Here employee can raise their requests and RM will approve/deny those requests and then the admin will process the raised ticket . Rest API is created for the mobile app","Project 2: VVDN Appraisal Recognition Dashboard (VARD) Technologies/Framework - Python, Django, Mysql,HTML, CSS, JQuery, Angularjs, JavaScript, Bootstrap Description: The application is developed for conducting the appraisal process smoothly . Employees fill the form sharing his/her contribution in the development of the organization, respective reporting manager(RM) reviews against those contributions and give his/her feedback . Dashboard implemented for getting the reports","Project 1: Expense Manager Technologies/Framework - Angular , Django Rest Framework,Mysql,HTML, CSS, JQuery, JavaScript, Bootstrap Description: The application is developed for collecting all the expenses at one place . Users from different departments create expense tickets and are approved/denied by the ticket admin"],"Work_duration_T2":[]}';



        $jsonArray1 = '{"Tools_and_technologies":["python","Django","Flask","SOA","MongoDB","MySQL","Kafka","Rabbit MQ","Hadoop","Python","AWS","AWS","Hadoop","AWS Datawarehouse","Python","AWS","S3","python","Python","Hadoop","DynamoDB"],"Concept":["ecosystem","data collection","APIs","Design","develop","API based architectures","micro-services","Data ETL","Data Quality","Relational DB","Business Intelligence applications","Agile SDLC framework","Deployment","troubleshooting","Healthcare","Product Development ecosystem","design architecture","Educational Qualification","Data Mapping","ETL programming","cloud","analytics","Big Data","File System","Lambda","cloud solutions","warehouse","File System","closure","productivity"],"Role":["Python Developer","Python Developer","Python Developer","Senior Developer"],"Yrs_of_Exp":["4+ Years"],"Education":["Bachelor"],"Domain":["Computer science"],"Certifications":[]}';



        return $this->compareJsonArrays($jsonArray1, $jsonArray2);
    }



    public function compareJsonArrays($jsonArray1, $jsonArray2)

    {

        $array1 = $this->flattenArray(json_decode($jsonArray1, true));

        $array2 = $this->flattenArray(json_decode($jsonArray2, true));



        $JD = collect($array1);

        $Candidate = collect($array2);

        $count = $JD->intersect($Candidate)->count();

        $jd_count = ! empty($JD) ? $JD->count() : 0;

        $percentage = 0;

        if (! empty($jd_count)) {

            $percentage = ($count / $JD->count()) * 100;
        }



        return $percentage;
    }



    public function flattenArray($array)

    {

        $result = [];

        foreach ($array as $value) {

            if (is_array($value)) {

                $result = array_merge($result, $this->flattenArray($value));
            } else {

                $result[] = $value;
            }
        }



        return $result;
    }



    // public function related_candidate(Request $request, $position_id)

    // {

    //     // Fetch position details

    //     $position = Position::findOrFail($position_id);



    //     // Get candidates already in the pipeline to exclude them

    //     $excludedCandidates = Pipeline::where('position_id', $position_id)->pluck('candidate_id')->toArray();



    //     // Prepare skills array

    //     $positionSkills = array_filter(array_unique(explode(',', $position->skill_set)));



    //     // Start building query

    //     $candidatesQuery = Candidate::select([

    //         'id',

    //         'name',

    //         'mobile',

    //         'email',

    //         'current_company',

    //         'current_title',

    //         'current_location',

    //         'preferred_location',

    //         'highest_qualification',

    //         'total_experience',

    //         'current_salary',

    //         'expected_salary',

    //         'industry',

    //         'skills',

    //         'last_company',

    //         'software_category'

    //     ])

    //         ->whereNotIn('id', $excludedCandidates)

    //         ->where('industry', $position->industry)

    //         ->where(function ($query) use ($position, $positionSkills) {

    //             $query->where('current_title', 'like', '%' . $position->position_name . '%');



    //             if (!empty($positionSkills)) {

    //                 foreach ($positionSkills as $skill) {

    //                     $query->orWhereRaw("FIND_IN_SET(?, skills) > 0", [$skill]);

    //                 }

    //             }

    //         });



    //     // Apply filters dynamically

    //     if ($request->current_location) {

    //         $candidatesQuery->whereIn('current_location', explode(',', $position->locations));

    //     }



    //     if ($request->pref_location) {

    //         $candidatesQuery->whereIn('preferred_location', explode(',', $position->locations));

    //     }



    //     if ($request->education) {

    //         $candidatesQuery->where('highest_qualification', $position->edu_qualification);

    //     }



    //     if ($request->expected_salary) {

    //         $candidatesQuery->whereBetween('expected_salary', [$position->min_salary, $position->max_salary]);

    //     }



    //     // Fetch paginated candidates

    //     $candidates = $candidatesQuery->paginate(10);



    //     // Process candidates and calculate match scores

    //     $searchedCandidates = $candidates->map(function ($candidate) use ($position, $positionSkills, $request) {

    //         $positionPercentage = self::calculateMatchPercentage($candidate->current_title, $position->position_name);

    //         $skillsPercentage = self::calculateMatchPercentage($candidate->skills, implode(',', $positionSkills));

    //         $locationPercentage = self::calculateLocationMatch($candidate, $position->locations);

    //         $experiencePercentage = self::calculateExperienceMatch($candidate->total_experience, $position->min_year_exp, $position->max_year_exp);



    //         // Overall match percentage

    //         $overallPercentage = round(($positionPercentage + $skillsPercentage + $locationPercentage + $experiencePercentage) / 4);



    //         // Apply filters

    //         if (

    //             (!empty($request->skill_percentage) && $skillsPercentage < $request->skill_percentage) ||

    //             (!empty($request->overall_percentage) && $overallPercentage < $request->overall_percentage) ||

    //             (empty($request->overall_percentage) && $overallPercentage < 30)

    //         ) {

    //             return null;

    //         }



    //         // Add calculated percentages to candidate object

    //         $candidate->position_percentage = $positionPercentage;

    //         $candidate->skills_percentage = $skillsPercentage;

    //         $candidate->location_percentage = $locationPercentage;

    //         $candidate->experience_percentage = $experiencePercentage;

    //         $candidate->overall_percentage = $overallPercentage;



    //         return $candidate;

    //     })->filter()->sortByDesc('overall_percentage')->values();



    //     // Return the view with required data

    //     return view('pages.related_candidate.related_candidate', [

    //         'searched_candidate' => $searchedCandidates,

    //         'position' => $position,

    //         'total_candidate_count' => $searchedCandidates->count(),

    //         'request' => $request,

    //         'all_searched_candidate_ids' => $searchedCandidates->map(fn($c) => $c->id . '__' . $c->overall_percentage)->toArray(),

    //         'candidates' => $candidates,

    //     ]);

    // }



    // public function new_related_candidate(Request $request, $position_id)

    // {

    //     $position = Position::findOrFail($position_id);



    //     // 🔥 Call AI API

    //     $response = Http::post('https://astro-buddy.in/AI/search-candidates-enriched', [

    //         'data' => [

    //             'id' => $position->id,

    //             'position_name' => $position->position_name,

    //             'skill_set' => $position->skill_set,

    //             'min_year_exp' => $position->min_year_exp,

    //             'max_year_exp' => $position->max_year_exp,

    //             'locations' => $position->locations,

    //             'industry' => $position->industry,

    //         ],

    //         'threshold' => 75,

    //         'limit' => 50,

    //         'page' => $request->get('page', 1),

    //     ]);



    //     $apiData = $response->json();



    //     // 🧠 Extract candidates

    //     $candidates = collect($apiData['data'] ?? []);



    //     $candidates = $candidates->map(function ($item) use ($position) {



    //         $candidate = (object) $item['data']; // actual candidate

    //         $candidate->similarity = $item['similarity'];



    //         // Fix experience

    //         $candidate->total_experience = is_numeric($candidate->total_experience)

    //             ? (float) $candidate->total_experience

    //             : 0;



    //         $position_percentage = 0;

    //         $skills_percentage = 0;

    //         $location_percentage = 0;

    //         $experience_percentage = 0;



    //         // 🎯 Position Match

    //         if (! empty($candidate->current_title)) {

    //             $positionWords = array_unique(changeStringToArray($position->position_name));

    //             $candidateWords = array_unique(changeStringToArray($candidate->current_title));



    //             $matched = count(array_intersect($candidateWords, $positionWords));



    //             if (count($positionWords) > 0) {

    //                 $position_percentage = round(($matched / count($positionWords)) * 100);

    //             }

    //         }



    //         // 🧠 Skills Match

    //         if (! empty($candidate->skills)) {

    //             $positionSkills = array_unique(explode(',', strtolower($position->skill_set)));

    //             $candidateSkills = array_unique(explode(',', strtolower($candidate->skills)));



    //             $matched = count(array_intersect($candidateSkills, $positionSkills));



    //             if (count($positionSkills) > 0) {

    //                 $skills_percentage = round(($matched / count($positionSkills)) * 100);

    //             }

    //         }



    //         // 📍 Location Match

    //         if ($candidate->current_location == $position->locations) {

    //             $location_percentage += 50;

    //         }

    //         if ($candidate->preferred_location == $position->locations) {

    //             $location_percentage += 50;

    //         }



    //         // ⏳ Experience Match

    //         if (

    //             $candidate->total_experience >= $position->min_year_exp &&

    //             $candidate->total_experience <= $position->max_year_exp

    //         ) {

    //             $experience_percentage = 100;

    //         }



    //         // 🧮 Final Score (AI + Manual)

    //         $manualScore = round(

    //             ($position_percentage +

    //                 $skills_percentage +

    //                 $location_percentage +

    //                 $experience_percentage) / 4

    //         );



    //         $candidate->position_percentage = $position_percentage;

    //         $candidate->skills_percentage = $skills_percentage;

    //         $candidate->location_percentage = $location_percentage;

    //         $candidate->experience_percentage = $experience_percentage;



    //         $candidate->overall_percentage = round(($manualScore + $candidate->similarity) / 2);



    //         return $candidate;

    //     });

    //     $candidates = $candidates->sortByDesc('overall_percentage')->values();



    //     $pagination = $apiData['pagination'] ?? [];



    //     $paginated = new \Illuminate\Pagination\LengthAwarePaginator(

    //         $candidates,

    //         $pagination['total'] ?? count($candidates),

    //         $pagination['limit'] ?? 50,

    //         $pagination['page'] ?? 1,

    //         [

    //             'path' => request()->url(),

    //             'query' => request()->query(),

    //         ]

    //     );



    //     return view('pages.related_candidate.new_related_candidate', [

    //         'searched_candidate' => $paginated,

    //         'position' => $position,

    //         'total_candidate_count' => $paginated->total(),

    //         'request' => $request,

    //         'all_searched_candidate_ids' => $candidates->pluck('id')->toArray(),

    //     ]);

    // }



    public function new_related_candidate(Request $request, $position_id)

    {

        $position = Position::findOrFail($position_id);



        // 🔥 Call AI API

        $response = Http::post('https://astro-buddy.in/AI/search-candidates-enriched', [

            'data' => [

                'id' => $position->id,

                'position_name' => $position->position_name,

                'skill_set' => $position->skill_set,

                'min_year_exp' => $position->min_year_exp,

                'max_year_exp' => $position->max_year_exp,

                'locations' => $position->locations,

                'industry' => $position->industry,

            ],

            'threshold' => 65,

            'limit' => 50,

            'page' => $request->get('page', 1),

        ]);



        $apiData = $response->json();



        // 🧠 Extract candidates

        $candidates = collect($apiData['data'] ?? []);



        $candidateIds = $candidates->map(function ($item) {

            return $item['data']['id'] ?? null;
        })->filter()->toArray();



        $existingTokens = [];

        $wiraCalls = [];

        if (! empty($candidateIds)) {

            $existingTokens = \App\Models\RelatedCandidateToken::where('position_id', $position->id)

                ->whereIn('candidate_id', $candidateIds)

                ->get()

                ->groupBy('candidate_id');



            $wiraCalls = \App\Models\WiraCallHistory::whereIn('candidate_id', $candidateIds)

                ->get()

                ->groupBy('candidate_id');
        }



        $candidates = $candidates->map(function ($item) use ($position, $existingTokens, $wiraCalls) {



            $candidate = (object) $item['data']; // actual candidate

            $candidate->wiraCalls = isset($wiraCalls[$candidate->id]) ? $wiraCalls[$candidate->id] : collect();

            $candidate->similarity = $item['similarity'];



            // Fix experience

            $candidate->total_experience = is_numeric($candidate->total_experience)

                ? (float) $candidate->total_experience

                : 0;



            $position_percentage = 0;

            $skills_percentage = 0;

            $location_percentage = 0;

            $experience_percentage = 0;



            // 🎯 Position Match

            if (! empty($candidate->current_title)) {

                $positionWords = array_unique(changeStringToArray($position->position_name));

                $candidateWords = array_unique(changeStringToArray($candidate->current_title));



                $matched = count(array_intersect($candidateWords, $positionWords));



                if (count($positionWords) > 0) {

                    $position_percentage = round(($matched / count($positionWords)) * 100);
                }
            }



            // 🧠 Skills Match

            if (! empty($candidate->skills)) {

                $positionSkills = array_unique(explode(',', strtolower($position->skill_set)));

                $candidateSkills = array_unique(explode(',', strtolower($candidate->skills)));



                $matched = count(array_intersect($candidateSkills, $positionSkills));



                if (count($positionSkills) > 0) {

                    $skills_percentage = round(($matched / count($positionSkills)) * 100);
                }
            }



            // 📍 Location Match

            if ($candidate->current_location == $position->locations) {

                $location_percentage += 50;
            }

            if ($candidate->preferred_location == $position->locations) {

                $location_percentage += 50;
            }



            // ⏳ Experience Match

            if (

                $candidate->total_experience >= $position->min_year_exp &&

                $candidate->total_experience <= $position->max_year_exp

            ) {

                $experience_percentage = 100;
            }



            // 🧮 Final Score (AI + Manual)

            $manualScore = round(

                ($position_percentage +

                    $skills_percentage +

                    $location_percentage +

                    $experience_percentage) / 4

            );



            $candidate->position_percentage = $position_percentage;

            $candidate->skills_percentage = $skills_percentage;

            $candidate->location_percentage = $location_percentage;

            $candidate->experience_percentage = $experience_percentage;



            $candidate->overall_percentage = round(($manualScore + $candidate->similarity) / 2);



            // Fetch communications history

            $tokens = isset($existingTokens[$candidate->id]) ? $existingTokens[$candidate->id] : null;

            $candidate->last_mail_sent = null;

            $candidate->last_whatsapp_sent = null;

            if ($tokens) {

                $whatsappToken = $tokens->where('is_send_whatsaap', 1)->sortByDesc('created_at')->first();

                if ($whatsappToken) {

                    $candidate->last_whatsapp_sent = date('M d, Y', strtotime($whatsappToken->created_at));
                }



                $mailToken = $tokens->where('is_send_whatsaap', 0)->sortByDesc('created_at')->first();

                if ($mailToken) {

                    $candidate->last_mail_sent = date('M d, Y', strtotime($mailToken->created_at));
                }
            }



            return $candidate;
        });



        // Apply Filters

        if ($request->filled('current_location') && $request->current_location == 1 && ! empty($position->locations)) {

            $targetLocations = array_filter(array_map('trim', explode(',', strtolower($position->locations))));

            if (! empty($targetLocations)) {

                $candidates = $candidates->filter(function ($candidate) use ($targetLocations) {

                    if (empty($candidate->current_location)) {

                        return false;
                    }

                    $candidateLoc = strtolower($candidate->current_location);

                    foreach ($targetLocations as $loc) {

                        if (str_contains($candidateLoc, $loc) || str_contains($loc, $candidateLoc)) {

                            return true;
                        }
                    }



                    return false;
                });
            }
        }



        if ($request->filled('pref_location') && $request->pref_location == 1 && ! empty($position->locations)) {

            $targetLocations = array_filter(array_map('trim', explode(',', strtolower($position->locations))));

            if (! empty($targetLocations)) {

                $candidates = $candidates->filter(function ($candidate) use ($targetLocations) {

                    if (empty($candidate->preferred_location)) {

                        return false;
                    }

                    $candidateLoc = strtolower($candidate->preferred_location);

                    foreach ($targetLocations as $loc) {

                        if (str_contains($candidateLoc, $loc) || str_contains($loc, $candidateLoc)) {

                            return true;
                        }
                    }



                    return false;
                });
            }
        }



        if ($request->filled('education') && $request->education == 1) {

            $candidates = $candidates->filter(function ($candidate) use ($position) {

                if (empty($candidate->highest_qualification) || empty($position->edu_qualification)) {

                    return false;
                }



                return str_contains(strtolower($candidate->highest_qualification), strtolower($position->edu_qualification)) ||

                    str_contains(strtolower($position->edu_qualification), strtolower($candidate->highest_qualification));
            });
        }



        if ($request->filled('expected_salary') && $request->expected_salary == 1) {

            $candidates = $candidates->filter(function ($candidate) use ($position) {

                if (! isset($candidate->expected_salary) || empty($position->min_salary) || empty($position->max_salary)) {

                    return false;
                }

                preg_match('/[0-9]+(?:\.[0-9]+)?/', $candidate->expected_salary, $matches);

                if (empty($matches)) {

                    if (stripos($candidate->expected_salary, 'norm') !== false || stripos($candidate->expected_salary, 'negotiable') !== false) {

                        return true;
                    }



                    return false;
                }

                $val = (float) $matches[0];



                return $val >= (float) $position->min_salary && $val <= (float) $position->max_salary;
            });
        }



        if ($request->filled('skill_percentage')) {

            $candidates = $candidates->filter(function ($candidate) use ($request) {

                return isset($candidate->skills_percentage) && $candidate->skills_percentage >= (float) $request->skill_percentage;
            });
        }



        if ($request->filled('overall_percentage')) {

            $candidates = $candidates->filter(function ($candidate) use ($request) {

                return isset($candidate->overall_percentage) && $candidate->overall_percentage >= (float) $request->overall_percentage;
            });
        }



        $candidates = $candidates->sortBy(function ($c) {

            $hasCalls = isset($c->wiraCalls) && collect($c->wiraCalls)->isNotEmpty();



            return [$hasCalls ? 1 : 0, - ($c->overall_percentage ?? 0)];
        })->values();



        $pagination = $apiData['pagination'] ?? [];

        $isFiltered = $request->filled('current_location') ||

            $request->filled('pref_location') ||

            $request->filled('education') ||

            $request->filled('expected_salary') ||

            $request->filled('skill_percentage') ||

            $request->filled('overall_percentage');



        $totalCount = $isFiltered ? count($candidates) : ($pagination['total'] ?? count($candidates));



        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(

            $candidates,

            $totalCount,

            $pagination['limit'] ?? 50,

            $pagination['page'] ?? 1,

            [

                'path' => request()->url(),

                'query' => request()->query(),

            ]

        );



        if (in_array(Auth::user()->software_category, ['partner', 'franchise-onrole'])) {

            return view('partner.pages.related_candidate.new_related_candidate', [

                'searched_candidate' => $paginated,

                'position' => $position,

                'total_candidate_count' => $totalCount,

                'request' => $request,

                'all_searched_candidate_ids' => $candidates->pluck('id')->toArray(),

            ]);
        }



        return view('pages.related_candidate.new_related_candidate', [

            'searched_candidate' => $paginated,

            'position' => $position,

            'total_candidate_count' => $totalCount,

            'request' => $request,

            'all_searched_candidate_ids' => $candidates->pluck('id')->toArray(),

        ]);
    }



    // public function testAutoMails()

    // {

    //     try {

    //         \Illuminate\Support\Facades\Artisan::call('emails:send-auto-related-candidates', ['--now' => true]);

    //         $output = \Illuminate\Support\Facades\Artisan::output();

    //         return response()->json([

    //             'status' => 'success',

    //             'message' => 'Command executed successfully',

    //             'output' => $output

    //         ]);

    //     } catch (\Exception $e) {

    //         return response()->json([

    //             'status' => 'error',

    //             'message' => $e->getMessage()

    //         ], 500);

    //     }

    // }



    // public function automatedMailsReport(Request $request)

    // {

    //     $query = RelatedCandidateToken::where('is_automated', 1)

    //         ->with(['candidate', 'position', 'sendBy', 'remarkBy']);



    //     $total_mail_send_count = $query->count();

    //     $total_revert_count = (clone $query)->whereNotNull('is_interested')->count();



    //     $candidate_data = $query->orderBy('id', 'desc')->paginate(25);



    //     return view('pages.related_candidate.automated_mails_report', compact('candidate_data', 'total_revert_count', 'total_mail_send_count'));

    // }



    // public function all_mail_reverts(Request $request)

    // {

    //     $logged_in_user_id = Auth::user()->id;

    //     $currentUser = \App\Models\User::find($logged_in_user_id);

    //     $childUsers = $currentUser ? $currentUser->descendantIds() : [];

    //     if ($currentUser) {

    //         array_unshift($childUsers, $currentUser->id);

    //     }



    //     $baseQuery = RelatedCandidateToken::query();

    //     if (! empty($childUsers) && Auth::user()->role !== 'admin') {

    //         $baseQuery->whereIn('mail_send_by_id', $childUsers);

    //     }



    //     $total_mail_send_count = (clone $baseQuery)->count();

    //     $total_revert_count = (clone $baseQuery)->whereNotNull('is_interested')->count();



    //     $candidate_data = (clone $baseQuery);

    //     $filter = $request->get('filter');

    //     if ($filter === 'reverted') {

    //         $candidate_data = $candidate_data->whereNotNull('is_interested');

    //     } elseif ($filter === 'pending') {

    //         $candidate_data = $candidate_data->whereNull('is_interested');

    //     }



    //     $candidate_data = $candidate_data->with(['candidate', 'position', 'sendBy', 'remarkBy'])

    //         ->orderByDesc('id')

    //         ->paginate(25);



    //     return view('pages.related_candidate.view_all_mail_revert', compact('candidate_data', 'total_revert_count', 'total_mail_send_count', 'filter'));

    // }



    public function all_mail_reverts(Request $request)

    {

        $user = Auth::user();

        $userCategory = $user->software_category ?? 'onrole';



        $baseQuery = RelatedCandidateToken::query();



        // Strictly scope by Auth::user()->software_category

        $baseQuery->whereHas('sendBy', function ($q) use ($userCategory) {

            if ($userCategory === 'candidate-master' || $userCategory === 'candidates-master') {

                $q->whereIn('software_category', ['candidate-master', 'candidates-master']);
            } else {

                $q->where('software_category', $userCategory);
            }
        });



        // Parent / Child Hierarchy Filter

        if ($request->filled('user_id')) {

            // Specific child/user selected

            $baseQuery->where('mail_send_by_id', $request->user_id);
        } elseif ($request->filled('parent_id')) {

            // Parent selected: include parent + all descendants

            $parentObj = \App\Models\User::find($request->parent_id);

            if ($parentObj) {

                $parentChildIds = $parentObj->descendantIds();

                array_unshift($parentChildIds, (int) $parentObj->id);

                $baseQuery->whereIn('mail_send_by_id', $parentChildIds);
            }
        } else {

            // Default to logged-in user's hierarchy if not admin

            if ($user->role !== 'admin') {

                $currentUser = \App\Models\User::find($user->id);

                $childUsers = $currentUser ? $currentUser->descendantIds() : [];

                if ($currentUser) {

                    array_unshift($childUsers, $currentUser->id);
                }

                if (!empty($childUsers)) {

                    $baseQuery->whereIn('mail_send_by_id', $childUsers);
                }
            }
        }



        // WhatsApp / Email Channel Filter

        if ($request->filled('channel')) {

            if ($request->channel === 'whatsapp') {

                $baseQuery->where('is_send_whatsaap', 1);
            } elseif ($request->channel === 'email') {

                $baseQuery->where(function ($q) {

                    $q->where('is_send_whatsaap', 0)->orWhereNull('is_send_whatsaap');
                });
            }
        }



        // Keyword Search Filter

        if ($request->filled('search')) {

            $search = trim($request->search);

            $baseQuery->where(function ($q) use ($search) {

                $q->whereHas('candidate', function ($cq) use ($search) {

                    $cq->where('name', 'like', "%{$search}%")

                        ->orWhere('mobile', 'like', "%{$search}%")

                        ->orWhere('email', 'like', "%{$search}%");
                })

                    ->orWhereHas('position', function ($pq) use ($search) {

                        $pq->where('position_name', 'like', "%{$search}%");
                    })

                    ->orWhereHas('sendBy', function ($sq) use ($search) {

                        $sq->where('name', 'like', "%{$search}%");
                    })

                    ->orWhere('changed_mobile', 'like', "%{$search}%")

                    ->orWhere('changed_email', 'like', "%{$search}%");
            });
        }



        // Date Range Filter

        if ($request->filled('from_date') && $request->filled('to_date')) {

            $baseQuery->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
        }



        $total_mail_send_count = (clone $baseQuery)->count();

        $total_revert_count = (clone $baseQuery)->whereNotNull('is_interested')->count();



        $candidate_data = (clone $baseQuery);

        $filter = $request->get('filter');

        if ($filter === 'reverted') {

            $candidate_data = $candidate_data->whereNotNull('is_interested');
        } elseif ($filter === 'pending') {

            $candidate_data = $candidate_data->whereNull('is_interested');
        }



        $candidate_data = $candidate_data->with(['candidate', 'position', 'sendBy', 'remarkBy'])

            ->orderByDesc('id')

            ->paginate(25)

            ->appends($request->all());



        $allParents = function_exists('getAllParentRollWise') ? getAllParentRollWise() : [];



        $preloadedChildren = [];

        if ($request->filled('parent_id') && function_exists('getAllChildrenRollWise')) {

            $preloadedChildren = getAllChildrenRollWise($request->parent_id);
        }



        if (in_array(Auth::user()->software_category, ['partner', 'franchise-onrole'])) {

            return view('partner.pages.related_candidate.view_all_mail_revert', compact('candidate_data', 'total_revert_count', 'total_mail_send_count'));
        }



        return view('pages.related_candidate.view_all_mail_revert', compact(

            'candidate_data',

            'total_revert_count',

            'total_mail_send_count',

            'filter',

            'allParents',

            'preloadedChildren'

        ));
    }







    public function update_mail_revert_remark(Request $request)
    {
        try {
            $request->validate([
                'token_id' => 'required',
                'remark' => 'nullable|string',
            ]);

            $token = RelatedCandidateToken::find($request->token_id);
            if (!$token) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate communication record not found.'
                ], 404);
            }

            $remark = $request->filled('remark') ? trim($request->remark) : null;
            $token->remark = $remark;
            $token->remark_updated_at = now();
            $token->remark_by_id = Auth::id() ?: ($token->remark_by_id ?: 1);
            $token->save();

            $userName = Auth::user() ? Auth::user()->name : ($token->remarkBy ? $token->remarkBy->name : 'User');

            return response()->json([
                'status' => true,
                'message' => 'Remark saved successfully.',
                'remark' => $token->remark ?? '',
                'remark_date' => $token->remark_updated_at ? date('M d, Y h:i A', strtotime($token->remark_updated_at)) : '',
                'remark_by' => $userName,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to save remark: ' . $e->getMessage()
            ], 500);
        }
    }



    public function relatedCandidateWhatsappMessageReport()

    {

        $user = auth()->user();

        $isAdmin = $user && $user->role === 'admin';



        $query = DB::table('related_candidate_wati_reports as r')

            ->leftJoin('candidates as c', 'c.id', '=', 'r.candidate_id')

            ->leftJoin('positions as p', 'p.id', '=', 'r.position_id')

            ->leftJoin('users as u', 'u.id', '=', 'r.sender_id')

            ->select(

                'r.candidate_id',

                'r.position_id',

                'r.sender_id',                         // <-- add: click pe pass karne ke liye

                'c.name as candidate_name',

                'p.position_name as position_name',

                'u.name as sender_name',

                DB::raw('IFNULL(r.is_success, 0) as success_count'),

                DB::raw('IFNULL(r.if_failed, 0) as failed_count'),

                DB::raw('(IFNULL(r.is_success,0) + IFNULL(r.if_failed,0)) as total_sent'),

                DB::raw('(

                                SELECT COUNT(DISTINCT r2.position_id)

                                FROM related_candidate_wati_reports r2

                                WHERE r2.candidate_id = r.candidate_id

                                AND r2.sender_id   = r.sender_id

                            ) as position_count'),

                'r.updated_at as last_sent'

            )

            ->orderByDesc('r.updated_at')

            ->orderByDesc('r.id');



        if (! $isAdmin) {

            $query->where('r.sender_id', $user->id);
        }



        $report = $query->paginate(25);

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {

            return view('partner.pages.related_candidate.related_candidate_whatsapp_report', compact('report'));
        }

        return view('pages.related_candidate.related_candidate_whatsapp_report', compact('report'));
    }



    public function relatedCandidateReportDetail(Request $request)

    {

        $request->validate([

            'candidate_id' => 'required',

            'position_id' => 'required',

        ]);



        $user = auth()->user();

        $isAdmin = $user && $user->role === 'admin';   // <-- same role logic



        $query = DB::table('related_candidate_wati_reports as r')

            ->leftJoin('candidates as c', 'c.id', '=', 'r.candidate_id')

            ->leftJoin('positions as p', 'p.id', '=', 'r.position_id')

            ->leftJoin('users as u', 'u.id', '=', 'r.sender_id')

            ->where('r.candidate_id', $request->candidate_id)

            ->where('r.position_id', $request->position_id)

            ->select(

                'r.id',

                'c.name as candidate_name',

                'p.position_name',

                'u.name as sender_name',

                'r.is_send_whatsaap',

                DB::raw('IFNULL(r.is_success, 0) as success_count'),

                DB::raw('IFNULL(r.if_failed, 0) as failed_count'),

                'r.wati_sms_response',

                'r.created_at',

                'r.updated_at as last_sent'

            )

            ->orderByDesc('r.updated_at');



        if (! $isAdmin) {

            $query->where('r.sender_id', $user->id);
        }



        $details = $query->get();



        $details->transform(function ($d) {

            $d->last_sent = $d->last_sent

                ? \Carbon\Carbon::parse($d->last_sent)->format('d M Y, h:i A')

                : '';



            return $d;
        });



        return response()->json(['status' => 'success', 'data' => $details]);
    }



    public function relatedCandidatePositionList(Request $request)

    {

        $request->validate([

            'candidate_id' => 'required',

            'sender_id' => 'required',

        ]);



        $positions = DB::table('related_candidate_wati_reports as r')

            ->leftJoin('candidates as c', 'c.id', '=', 'r.candidate_id')

            ->leftJoin('positions as p', 'p.id', '=', 'r.position_id')

            ->leftJoin('users as u', 'u.id', '=', 'r.sender_id')

            ->where('r.candidate_id', $request->candidate_id)

            ->where('r.sender_id', $request->sender_id)

            ->select(

                'r.position_id',

                'c.name as candidate_name',

                'p.position_name',

                'u.name as sender_name',

                DB::raw('SUM(IFNULL(r.is_success,0)) as success_count'),

                DB::raw('SUM(IFNULL(r.if_failed,0)) as failed_count'),

                DB::raw('MAX(r.updated_at) as last_sent')

            )

            ->groupBy('r.position_id', 'c.name', 'p.position_name', 'u.name')

            ->orderBy('p.position_name')

            ->get();



        $positions->transform(function ($d) {

            $d->last_sent = $d->last_sent

                ? \Carbon\Carbon::parse($d->last_sent)->format('d M Y, h:i A')

                : '';



            return $d;
        });



        return response()->json(['status' => 'success', 'data' => $positions]);
    }



    /**

     * Public Diagnostic API to benchmark and debug Related Candidates matching performance & gateway timeouts in real-time.

     */

    public function apiDebugRelatedCandidates(Request $request, $position_id)

    {

        $startTime = microtime(true);



        $position = Position::find($position_id);

        if (! $position) {

            return response()->json([

                'status' => 'error',

                'message' => 'Position ID not found.',

                'position_id' => $position_id,

            ], 404);
        }



        $currentUser = Auth::user();

        $isOffrole = ($currentUser && $currentUser->software_category === 'offrole') || ($request->get('category') === 'offrole');



        // Multi-select search titles support

        $selectedTitles = [];

        if ($request->filled('search_title')) {

            if (is_array($request->search_title)) {

                $selectedTitles = array_values(array_filter(array_map('trim', $request->search_title)));
            } else {

                $selectedTitles = array_values(array_filter(array_map('trim', explode(',', $request->search_title))));
            }
        }



        if (empty($selectedTitles)) {

            $selectedTitles = [$position->position_name];
        }



        $skillSet = trim($position->skill_set ?? '');



        // Location setup

        $genericRegions = ['india', 'maharashtra', 'pan india', 'all india', 'anywhere', 'state', 'country', 'delhi ncr'];

        $rawLoc = $request->filled('filter_location') ? $request->filter_location : ($position->locations ?? $position->city ?? '');

        $locClean = sanitizeSpecialCharsTitle($rawLoc);

        $positionLocations = array_values(array_filter(array_map('trim', explode(' ', strtolower($locClean))), function ($l) use ($genericRegions) {

            return strlen($l) > 2 && ! in_array($l, $genericRegions);
        }));

        $topLocations = array_slice($positionLocations, 0, 2);



        $alreadyInPipeline = Pipeline::where('position_id', $position_id)->pluck('candidate_id')->toArray();



        $genericSoftSkills = [

            'hardworking',

            'honest',

            'punctual',

            'sincere',

            'dedicated',

            'smart',

            'energetic',

            'good',

            'fresher',

            'communication',

            'basic',

            'computer',

            'work',

            'job',

            'task',

            'staff',

            'member',

            'person',

            'male',

            'female',

            'urgent',

            'immediate',

            'experienced',

        ];



        $genericRoleSuffixes = [

            'executive',

            'associate',

            'officer',

            'assistant',

            'specialist',

            'agent',

            'representative',

            'consultant',

            'trainee',

            'senior',

            'junior',

            'lead',

            'coordinator',

        ];



        $hasActiveCustomFilters = ($request->filled('filter_location') || $request->filled('filter_industry') || $request->filled('search_title') || $request->filled('min_exp') || $request->filled('max_exp'));



        $topKeywords = [];

        foreach ($selectedTitles as $titleItem) {

            $cleanT = sanitizeSpecialCharsTitle($titleItem);

            $wordsT = array_values(array_filter(explode(' ', strtolower(preg_replace('/[^a-zA-Z0-9\s]/', '', $cleanT))), function ($w) use ($genericSoftSkills) {

                return strlen(trim($w)) >= 1 && ! in_array(strtolower(trim($w)), $genericSoftSkills);
            }));



            $specificWords = array_values(array_filter($wordsT, function ($w) use ($genericRoleSuffixes) {

                return ! in_array(strtolower(trim($w)), $genericRoleSuffixes);
            }));



            $targetWords = ! empty($specificWords) ? $specificWords : $wordsT;

            foreach ($targetWords as $wVal) {

                $topKeywords[] = $wVal;
            }
        }

        $maxKwLimit = $hasActiveCustomFilters ? 4 : 8;

        $topKeywords = array_values(array_unique(array_slice($topKeywords, 0, $maxKwLimit)));



        // Step 1: Candidate Query

        $candidateQuery = Candidate::with(['wiraCalls' => function ($q) {

            $q->select('id', 'candidate_id', 'status', 'call_id', 'hangup_cause', 'interest');
        }]);



        if (! empty($alreadyInPipeline)) {

            $candidateQuery->whereNotIn('candidates.id', $alreadyInPipeline);
        }



        // Note: Location filtering is performed 100% in-memory in PHP (Step 3) to prevent unindexed 500,000-row SQL table scans and Gateway Timeouts.



        if ($request->filled('min_exp') || $request->filled('max_exp')) {

            $minE = $request->filled('min_exp') ? (int) $request->min_exp : 0;

            $maxE = $request->filled('max_exp') ? (int) $request->max_exp : 99;

            $candidateQuery->whereBetween('candidates.total_experience', [$minE, $maxE]);
        }



        if ($request->filled('filter_industry')) {

            $cleanInd = sanitizeSpecialCharsTitle($request->filter_industry);

            $candidateQuery->where('candidates.industry', 'like', '%' . $cleanInd . '%');
        }



        if (! empty($topKeywords)) {

            $candidateQuery->where(function ($q) use ($topKeywords) {

                foreach ($topKeywords as $word) {

                    $q->orWhere('candidates.current_title', 'like', '%' . $word . '%')

                        ->orWhere('candidates.skills', 'like', '%' . $word . '%');
                }
            });
        }



        $fetchLimit = $hasActiveCustomFilters ? 800 : 1200;

        $candidates = $candidateQuery

            ->select('candidates.id', 'candidates.name', 'candidates.email', 'candidates.mobile', 'candidates.current_title', 'candidates.skills', 'candidates.current_location', 'candidates.preferred_location', 'candidates.city', 'candidates.total_experience', 'candidates.expected_salary', 'candidates.industry')

            ->orderByDesc('candidates.id')

            ->limit($fetchLimit)

            ->get();



        $step1Count = $candidates->count();



        // Step 2: Offrole Table

        $step2Count = 0;

        if ($isOffrole) {

            try {

                if (\Illuminate\Support\Facades\Schema::hasTable('new_import_candidates')) {

                    try {

                        \Illuminate\Support\Facades\DB::statement('SET SESSION max_execution_time = 1000');
                    } catch (\Exception $ex) {

                        // ignore

                    }



                    $importQuery = \App\Models\NewImportCandidate::select('id', 'name', 'mobile', 'designation', 'location', 'email');

                    $primaryKw = $topKeywords[0] ?? null;

                    if (! empty($primaryKw) && strlen($primaryKw) >= 2) {

                        $importQuery->where(function ($q) use ($primaryKw) {

                            $q->where('designation', 'like', $primaryKw . '%');
                        });
                    }



                    if (! empty($positionLocations)) {

                        $firstLoc = $positionLocations[0] ?? null;

                        if ($firstLoc && strlen($firstLoc) >= 3) {

                            $importQuery->where('location', 'like', '%' . $firstLoc . '%');
                        }
                    }



                    $importLimit = $hasActiveCustomFilters ? 100 : 200;

                    $importedCandidates = $importQuery->orderByDesc('id')->limit($importLimit)->get();

                    $step2Count = $importedCandidates->count();



                    foreach ($importedCandidates as $imp) {

                        $c = new Candidate();

                        $c->id = 'imp_' . $imp->id;

                        $c->raw_import_id = $imp->id;

                        $c->name = $imp->name ?? 'Candidate';

                        $c->mobile = $imp->mobile ?? 'N/A';

                        $c->email = $imp->email ?? 'N/A';

                        $c->current_title = $imp->designation ?? implode(', ', $selectedTitles);

                        $c->skills = $imp->designation ?? $skillSet;

                        $c->current_location = $imp->location ?? 'N/A';

                        $c->preferred_location = $imp->location ?? 'N/A';

                        $c->total_experience = 0;

                        $c->is_imported = true;

                        $c->setRelation('wiraCalls', collect([]));

                        $candidates->push($c);
                    }
                }
            } catch (\Exception $e) {

                // Ignore exception in debug mode

            }
        }



        $executionTimeMs = round((microtime(true) - $startTime) * 1000, 2);



        $samples = $candidates->take(5)->map(function ($c) {

            return [

                'id' => $c->id,

                'name' => $c->name,

                'title' => $c->current_title,

                'location' => $c->current_location ?? $c->city ?? 'N/A',

                'experience' => $c->total_experience ?? 0,

            ];
        });



        return response()->json([

            'status' => 'success',

            'execution_time_ms' => $executionTimeMs,

            'is_fast_execution' => ($executionTimeMs < 1000),

            'position_id' => (int) $position_id,

            'position_name' => $position->position_name,

            'software_category' => $isOffrole ? 'offrole' : 'onrole',

            'request_parameters' => [

                'selected_titles' => $selectedTitles,

                'filter_location' => $request->filter_location,

                'filter_industry' => $request->filter_industry,

                'min_exp' => $request->min_exp,

                'max_exp' => $request->max_exp,

                'call_status' => $request->call_status,

                'score_min' => $request->score_min,

                'overall_percentage' => $request->overall_percentage,

            ],

            'query_diagnostics' => [

                'extracted_db_keywords' => $topKeywords,

                'extracted_locations' => $topLocations,

                'candidates_table_count' => $step1Count,

                'import_table_count' => $step2Count,

                'total_candidates_processed' => $candidates->count(),

            ],

            'sample_candidates' => $samples,

        ]);
    }
}
