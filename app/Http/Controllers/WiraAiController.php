<?php

namespace App\Http\Controllers;

use App\Mail\CandidateAppliedMail;
use App\Models\Candidate;
use App\Models\CandidateInterviewResponse;
use App\Models\CandidateResponse;
use App\Models\CandidateWishlist;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\ScreeningResult;
use App\Models\ScreeningResultQuestion;
use App\Models\TestResult;
use App\Models\TestResultQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;

class WiraAiController extends Controller
{
    private array $backoutKeywords = ['backout', 'back out', 'back-out'];
    private array $leftKeywords    = ['left', 'resign', 'absconded', 'terminated'];

    private function normalizeMobile(string $mobile): string
    {
        $digits = preg_replace('/\D/', '', $mobile);
        return strlen($digits) > 10 ? substr($digits, -10) : $digits;
    }

    private function resolveCandidateByMobile($mobile)
    {
        $candidate = null;
        $mobile = $this->normalizeMobile($mobile);
        $loginUser = DB::table('candidate_login_users')->where('mobile', $mobile)->first();

        if ($loginUser) {
            $candidate = Candidate::find($loginUser->candidate_id);
        }

        if (!$candidate) {
            $candidate = Candidate::where('mobile', $mobile)->orderBy('id', 'desc')->first();
        }

        return $candidate;
    }



    public function getCandidateByMobile(Request $request)
    {
        $request->validate([
            'mobile' => 'nullable|string',
            'mobiles' => 'nullable',
        ]);

        $rawInputs = [];

        if ($request->filled('mobile')) {
            $rawInputs[] = $request->input('mobile');
        }

        if ($request->filled('mobiles')) {
            $mobilesInput = $request->input('mobiles');
            if (is_array($mobilesInput)) {
                $rawInputs = array_merge($rawInputs, $mobilesInput);
            } else {
                $rawInputs[] = $mobilesInput;
            }
        }

        $mobiles = [];
        foreach ($rawInputs as $item) {
            if (!is_string($item) && !is_numeric($item)) {
                continue;
            }

            foreach (explode(',', (string) $item) as $part) {
                $cleanNumber = trim($part);
                if ($cleanNumber !== '') {
                    $mobiles[] = $cleanNumber;
                }
            }
        }

        $mobiles = array_values(array_unique($mobiles));
        if (empty($mobiles)) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide at least one valid mobile number.',
                'data' => [],
            ], 422);
        }
        foreach ($mobiles as $num) {
            if (mb_strlen($num) < 10 || mb_strlen($num) > 20) {
                return response()->json([
                    'success' => false,
                    'message' => "Invalid mobile number length for: {$num}",
                    'data' => [],
                ], 422);
            }
        }

        $response = [];
        foreach ($mobiles as $mobile) {
            $normalizedMobile = $this->normalizeMobile($mobile);
            $candidate = $this->resolveCandidateByMobile($normalizedMobile);

            $response[] = [
                'mobile' => $mobile,
                'exists' => (bool) $candidate,
            ];
        }

        return response()->json([
            'success' => true,
            'total' => count($response),
            'data' => $response,
        ]);
    }

    public function checkCandidateExists(Request $request)
    {
        $input = $request->input('mobile')
            ?? $request->input('mobiles')
            ?? $request->input('phone')
            ?? $request->input('contact');

        // Array ya comma-separated string, dono accept
        $mobiles = collect(is_array($input) ? $input : explode(',', (string) $input))
            ->map(fn($m) => trim((string) $m))
            ->filter(fn($m) => $m !== '')
            ->unique()
            ->values();

        if ($mobiles->isEmpty()) {
            return response()->json([
                'status'     => false,
                'statusCode' => 422,
                'message'    => "Please provide 'mobile' as an array of mobile numbers.",
            ], 422);
        }

        if ($mobiles->count() > 100) {
            return response()->json([
                'status'     => false,
                'statusCode' => 422,
                'message'    => 'Maximum 100 mobile numbers allowed per request.',
            ], 422);
        }

        $results = $mobiles->map(function ($mobile) {
            $last10Digits = $this->normalizeMobile($mobile);

            if (strlen($last10Digits) < 10) {
                return [
                    'mobile'  => $mobile,
                    'exists'  => false,
                    'message' => 'Invalid mobile number.',
                    'data'    => null,
                ];
            }

            // 1a. candidate_login_users + exact mobile (existing helper)
            $candidate = $this->resolveCandidateByMobile($mobile);

            // 1b. Fallback: +91 / spaces / 0 prefix wale stored numbers
            if (!$candidate) {
                $candidate = Candidate::where('mobile', 'like', '%' . $last10Digits)
                    ->orderByDesc('id')
                    ->first();
            }

            if ($candidate) {
                return [
                    'mobile' => $mobile,
                    'exists' => true,
                    'source' => 'candidates',
                    'data'   => [
                        'id'               => $candidate->id,
                        'name'             => $candidate->name,
                        'email'            => $candidate->email,
                        'mobile'           => $candidate->mobile,
                        'current_company'  => $candidate->current_company,
                        'current_title'    => $candidate->current_title,
                        'total_experience' => $candidate->total_experience,
                        'city'             => $candidate->current_location ?? $candidate->address,
                        'created_at'       => $candidate->created_at ? $candidate->created_at->format('Y-m-d H:i:s') : null,
                    ],
                ];
            }

            // 2. new_import_candidates table
            $importCand = DB::table('new_import_candidates')
                ->where(function ($q) use ($mobile, $last10Digits) {
                    $q->where('mobile', $mobile)
                        ->orWhere('mobile', $last10Digits)
                        ->orWhere('mobile', 'like', '%' . $last10Digits);
                })
                ->orderByDesc('id')
                ->first();

            if ($importCand) {
                return [
                    'mobile' => $mobile,
                    'exists' => true,
                    'source' => 'new_import_candidates',
                    'data'   => [
                        'id'               => $importCand->id,
                        'name'             => $importCand->name ?? ($importCand->candidate_name ?? 'Candidate'),
                        'email'            => $importCand->email ?? null,
                        'mobile'           => $importCand->mobile ?? null,
                        'current_company'  => $importCand->current_company ?? null,
                        'current_title'    => $importCand->current_title ?? ($importCand->designation ?? null),
                        'total_experience' => $importCand->total_experience ?? null,
                        'created_at'       => $importCand->created_at ?? null,
                    ],
                ];
            }

            return [
                'mobile'  => $mobile,
                'exists'  => false,
                'message' => 'Candidate does not exist.',
                'data'    => null,
            ];
        });

        $foundCount = $results->where('exists', true)->count();

        return response()->json([
            'status'        => $foundCount > 0,
            'statusCode'    => 200,
            'message'       => "{$foundCount} of {$results->count()} mobile numbers found.",
            'total'         => $results->count(),
            'found_count'   => $foundCount,
            'missing_count' => $results->count() - $foundCount,
            'data'          => $results->values(),
        ], 200);
    }


    private function candidateProfileColumns(): array
    {
        return [
            'id',
            'name',
            'mobile',
            'email',
            'experience',
            'current_company',
            'current_title',
            'current_location',
            'preferred_location',
            'country',
            'state',
            'city',
            'address',
            'pin_code',
            'highest_qualification',
            'highest_qualification_type',
            'highest_qualification_year',
            'total_experience',
            'date_of_birth',
            'is_relocate',
            'salary_type',
            'expected_salary',
            'marital_status',
            'industry',
            'languages',
            'notice_period',
            'gender',
            'communication',
            'experience_details',
            'education_details',
            'skills',
            'last_company',
            'last_ctc',
            'resume_parser_json',
            'is_active',
            'is_subscribed',
            'created_at',
        ];
    }

    private function forgetCandidateCache($mobile)
    {
        Cache::forget('wira_candidate_mobile_' . $mobile);
    }

    public function getCandidateWishlistIds(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $jobIds = Cache::remember(
                'wira_wishlist_ids_' . $candidate->id,
                now()->addMinutes(15),
                fn() => CandidateWishlist::where('candidate_id', $candidate->id)->pluck('job_id')
            );

            return response()->json([
                'status' => true,
                'message' => 'Wishlist job IDs retrieved successfully',
                'data' => $jobIds,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get wishlist job IDs',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getCandidateAppliedIds(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $jobIds = Cache::remember(
                'wira_applied_ids_' . $candidate->id,
                now()->addMinutes(15),
                fn() => CandidateResponse::where('candidate_id', $candidate->id)->pluck('job_id')
            );

            return response()->json([
                'status' => true,
                'message' => 'Applied job IDs retrieved successfully',
                'data' => $jobIds,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get applied job IDs',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getCandidateApplicationStatus(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'job_id' => 'required',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $candidateId = $candidate->id;

            $jobIds = is_array($request->job_id) ? $request->job_id : explode(',', $request->job_id);
            $jobIds = array_map('trim', $jobIds);

            $sortedIds = $jobIds;
            sort($sortedIds);
            $cacheKey = 'wira_app_status_' . $candidateId . '_' . md5(implode(',', $sortedIds));

            $result = Cache::remember(
                $cacheKey,
                now()->addMinutes(15),
                function () use ($candidateId, $jobIds) {
                    $appliedJobIds = CandidateResponse::where('candidate_id', $candidateId)
                        ->whereIn('job_id', $jobIds)
                        ->pluck('job_id')
                        ->toArray();

                    $pipelines = Pipeline::where('candidate_id', $candidateId)
                        ->whereIn('position_id', $jobIds)->get()
                        ->keyBy('position_id');

                    $result = [];

                    foreach ($jobIds as $jobId) {
                        $status = 'not applied';
                        $pipelineData = null;

                        if (in_array($jobId, $appliedJobIds)) {
                            $status = 'applied';

                            if (isset($pipelines[$jobId])) {
                                $pipeline = $pipelines[$jobId];
                                $pipelineData = $pipeline;

                                if ($pipeline->is_joined) {
                                    $status = 'joined';
                                } elseif (!empty($pipeline->stage)) {
                                    $status = strtolower($pipeline->stage);
                                }
                            }
                        }

                        $result[] = [
                            'id' => (int) $jobId,
                            'status' => $status,
                            'pipeline_data' => $pipelineData,
                        ];
                    }

                    return $result;
                }
            );

            return response()->json([
                'status' => true,
                'message' => 'Candidate application status retrieved successfully',
                'data' => $result,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get candidate application status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function applyJob(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'job_id' => 'required',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $candidateId = $candidate->id;

            $jobIds = is_array($request->job_id) ? $request->job_id : explode(',', $request->job_id);

            $jobIds = array_map('trim', $jobIds);

            $result = [];

            foreach ($jobIds as $jobId) {
                $job = Position::find($jobId);

                if (!$job) {
                    $result[] = [
                        'id' => (int) $jobId,
                        'success' => false,
                        'message' => 'Job not found',
                    ];
                    continue;
                }

                $existing = CandidateResponse::where(['job_id' => $jobId, 'candidate_id' => $candidateId])->first();

                if ($existing) {
                    $result[] = [
                        'id' => (int) $jobId,
                        'success' => false,
                        'message' => 'Already applied',
                    ];
                    continue;
                }

                $response = new CandidateResponse();
                $response->job_id = $jobId;
                $response->candidate_id = $candidateId;
                $response->user_name = $candidate->name;
                $response->user_email = $candidate->email;
                $response->user_mobile = $candidate->mobile;
                $response->software_category = $job->category;
                $response->publish_to = 'wf_wira';
                $response->save();

                try {
                    $recruiterEmail = $job->person_email ?? "hr@white-force.com";
                    $companyLogo = 'https://white-force.com/assets/worldcup/images/white-forcelogo.png';
                    $companyName = 'WhiteForce';
                    $jobUrl = 'https://white-force.com/plus/all_responses/' . $job->id . '/all/response';
                    Mail::to($recruiterEmail)->send(new CandidateAppliedMail($candidate, $job, $companyLogo, $companyName, $jobUrl));
                } catch (\Exception $e) {
                }

                $result[] = [
                    'id' => (int) $jobId,
                    'success' => true,
                    'message' => 'Applied successfully',
                ];
            }

            // Invalidate applied IDs cache after applying
            Cache::forget('wira_applied_ids_' . $candidateId);

            return response()->json([
                'status' => true,
                'message' => 'Application process completed',
                'data' => $result,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to apply for job',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function upsertCandidate(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'data'   => 'nullable|array',
            ]);

            $allowedFields = [
                'name',
                'mobile',
                'email',
                'experience',
                'preferred_location',
                'country',
                'state',
                'city',
                'address',
                'pin_code',
                'total_experience',
                'date_of_birth',
                'is_relocate',
                'expected_salary',
                'marital_status',
                'industry',
                'notice_period',
                'gender',
                'communication',
                'skills',
                'source',
                'resume',
                'resume_parser_json',
                'experience_details',
                'education_details',
                'languages',
            ];

            $identityFields = ['name', 'mobile', 'email'];

            $mobile = $request->input('mobile');
            $data   = $request->input('data', []);

            $candidate = Candidate::where('mobile', $mobile)->orderByDesc('id')->first();

            $created = false;

            if (!$candidate) {

                $candidate = new Candidate();
                $candidate->mobile = $mobile;

                if (isset($data['name'])) {
                    $candidate->name = $data['name'];
                }
                if (isset($data['email'])) {
                    $candidate->email = $data['email'];
                }

                $created = true;
            }

            foreach ($allowedFields as $field) {
                if (in_array($field, $identityFields)) {
                    continue;
                }

                if (array_key_exists($field, $data)) {
                    $candidate->{$field} = $data[$field];
                }
            }

            $candidate->save();

            // Invalidate candidate cache since profile was updated
            $this->forgetCandidateCache($mobile);

            // ---- Log this response against wf_wira channel (skip if already logged) ----
            $alreadyLogged = DB::table('candidate_response_master')
                ->where('candidate_id', $candidate->id)
                ->where('publish_to', 'wf_wira')
                ->exists();

            if (!$alreadyLogged) {
                DB::table('candidate_response_master')->insert([
                    'job_id'            => $request->input('job_id', 0),
                    'publish_to'        => 'wf_wira',
                    'is_not_interested' => 0,
                    'user_name'         => $candidate->name,
                    'user_email'        => $candidate->email,
                    'user_mobile'       => $candidate->mobile,
                    'resume'            => $data['resume'] ?? null,
                    'candidate_id'      => $candidate->id,
                    'software_category' => null,
                    'user_id'           => null,
                    'status'            => null,
                ]);
            }

            // ---- Candidate login account: create only if not already present ----
            $loginUser = DB::table('candidate_login_users')->where('mobile', $mobile)->first();

            $isNewLogin    = false;
            $plainPassword = null;

            if ($loginUser && (int) $loginUser->candidate_id !== (int) $candidate->id) {
                DB::table('candidate_login_users')
                    ->where('id', $loginUser->id)
                    ->update(['candidate_id' => $candidate->id]);
            }

            if (!$loginUser) {
                $isNewLogin    = true;
                $plainPassword = Str::random(8);

                $baseSlug = Str::slug($candidate->name ?: 'candidate');
                $slug     = $baseSlug;
                $suffix   = 1;

                while (DB::table('candidate_login_users')->where('slug', $slug)->exists()) {
                    $suffix++;
                    $slug = $baseSlug . '-' . $suffix;
                }

                DB::table('candidate_login_users')->insert([
                    'candidate_id' => $candidate->id,
                    'name'         => $candidate->name,
                    'email'        => $candidate->email,
                    'mobile'       => $candidate->mobile,
                    'password'     => Hash::make($plainPassword),
                    'slug'         => $slug,
                    'created_at'   => now(),
                ]);
            }

            // ---- Build response: candidate data always, login extras only if new ----
            $responseData = [
                'candidateId' => $candidate->id,
                'created'     => $created,
                'candidate'   => $candidate,
            ];

            if ($isNewLogin) {
                $responseData['candidateTypeNew'] = true;
                $responseData['mobile']           = $candidate->mobile;
                $responseData['email']            = $candidate->email;
                $responseData['password']         = $plainPassword;
            }

            return response()->json([
                'status'  => true,
                'message' => 'Candidate profile updated successfully.',
                'data'    => $responseData,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to upsert candidate',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function submitTestResult(Request $request)
    {
        try {
            $request->validate([
                'mobile'                  => 'required|string',
                'jobId'                   => 'required|integer',
                'score'                   => 'required|integer|min:0|max:100',
                'interest'                => 'nullable|in:LOW,MEDIUM,HIGH',
                'questions'               => 'required|array|min:1',
                'questions.*.question'    => 'required|string',
                'questions.*.answer'      => 'nullable|string',
                'questions.*.skipped'     => 'required|boolean',
                'questions.*.score'       => 'required|integer|min:0|max:10',
                'questions.*.type'        => 'nullable|in:MCQ,QNA',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $job = Position::find($request->jobId);

            if (!$job) {
                return response()->json([
                    'status' => false,
                    'message' => 'Job not found.'
                ], 404);
            }

            DB::beginTransaction();

            $testResult = TestResult::create([
                'candidate_id' => $candidate->id,
                'job_id'       => $request->jobId,
                'score'        => $request->score,
                'interest'     => $request->interest ?? null,
            ]);

            foreach ($request->questions as $q) {
                TestResultQuestion::create([
                    'test_result_id' => $testResult->id,
                    'question'       => $q['question'],
                    'answer'         => $q['skipped'] ? null : ($q['answer'] ?? null),
                    'skipped'        => $q['skipped'],
                    'score'          => $q['skipped'] ? 0 : $q['score'],
                    'type'           => $q['type'] ?? null,
                ]);
            }

            DB::commit();

            // Invalidate test result cache for this candidate+job
            Cache::forget('wira_test_result_' . $candidate->id . '_' . $request->jobId);

            return response()->json([
                'status' => true,
                'message' => 'Test result submitted successfully.',
                'data' => [
                    'testId' => $testResult->id,
                ],
            ], 200);
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json([
                'status' => false,
                'message' => 'Failed to submit test result',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getTestResult(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'jobId'  => 'required',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $jobIds = is_array($request->jobId) ? $request->jobId : explode(',', $request->jobId);
            $jobIds = array_values(array_unique(array_map('trim', $jobIds)));

            $sortedIds = $jobIds;
            sort($sortedIds);
            $cacheKey = 'wira_test_result_' . $candidate->id . '_' . md5(implode(',', $sortedIds));

            $result = Cache::remember(
                $cacheKey,
                now()->addMinutes(15),
                function () use ($candidate, $jobIds) {
                    $testResults = TestResult::where('candidate_id', $candidate->id)
                        ->whereIn('job_id', $jobIds)
                        ->with('questions')
                        ->orderBy('created_at', 'desc')
                        ->get()
                        ->unique('job_id')
                        ->keyBy('job_id');

                    $result = [];

                    foreach ($jobIds as $jobId) {
                        if (!isset($testResults[$jobId])) {
                            $result[] = [
                                'jobId'     => (int) $jobId,
                                'found'     => false,
                                'testId'    => null,
                                'score'     => null,
                                'questions' => [],
                            ];
                            continue;
                        }

                        $testResult = $testResults[$jobId];

                        $result[] = [
                            'jobId'    => (int) $jobId,
                            'found'    => true,
                            'testId'   => $testResult->id,
                            'score'    => $testResult->score,
                            'interest' => $testResult->interest,
                            'questions' => $testResult->questions->map(function ($q) {
                                return [
                                    'question' => $q->question,
                                    'answer'   => $q->answer,
                                    'skipped'  => (bool) $q->skipped,
                                    'score'    => $q->score,
                                    'type'     => $q->type,
                                ];
                            }),
                        ];
                    }

                    return $result;
                }
            );

            return response()->json([
                'status' => true,
                'data' => $result,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch test result',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function submitScreeningResult(Request $request)
    {
        try {
            $request->validate([
                'mobile'                => 'required|string',
                'jobId'                 => 'required|integer',
                'interest'              => 'required|in:LOW,MEDIUM,HIGH',
                'score'                 => 'required|integer|min:1|max:100',
                'questions'             => 'required|array|min:1',
                'questions.*.question'  => 'required|string',
                'questions.*.answer'    => 'nullable|string',
                'questions.*.skipped'   => 'required|boolean',
                'questions.*.type'      => 'nullable|in:MCQ,QNA',
                'questions.*.interest'  => 'nullable|in:LOW,MEDIUM,HIGH',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $job = Position::find($request->jobId);

            if (!$job) {
                return response()->json([
                    'status' => false,
                    'message' => 'Job not found.'
                ], 404);
            }

            DB::beginTransaction();

            $screeningResult = ScreeningResult::create([
                'candidate_id' => $candidate->id,
                'job_id'       => $request->jobId,
                'interest'     => $request->interest,
                'score'        => $request->score,
            ]);

            foreach ($request->questions as $q) {
                ScreeningResultQuestion::create([
                    'screening_result_id' => $screeningResult->id,
                    'question'            => $q['question'],
                    'answer'              => $q['skipped'] ? null : ($q['answer'] ?? null),
                    'skipped'             => $q['skipped'],
                    'type'                => $q['type'] ?? null,
                    'interest'            => $q['interest'] ?? null,
                ]);
            }

            DB::commit();

            // Invalidate screening result cache for this candidate+job
            Cache::forget('wira_screening_result_' . $candidate->id . '_' . $request->jobId);

            return response()->json([
                'status' => true,
                'message' => 'Screening result submitted successfully.',
                'data' => [
                    'screeningId' => $screeningResult->id,
                ],
            ], 200);
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            return response()->json([
                'status' => false,
                'message' => 'Failed to submit screening result',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getScreeningResult(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'jobId'  => 'required',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $jobIds = is_array($request->jobId) ? $request->jobId : explode(',', $request->jobId);
            $jobIds = array_values(array_unique(array_map('trim', $jobIds)));

            $sortedIds = $jobIds;
            sort($sortedIds);
            $cacheKey = 'wira_screening_result_' . $candidate->id . '_' . md5(implode(',', $sortedIds));

            $result = Cache::remember(
                $cacheKey,
                now()->addMinutes(15),
                function () use ($candidate, $jobIds) {
                    $screeningResults = ScreeningResult::where('candidate_id', $candidate->id)
                        ->whereIn('job_id', $jobIds)
                        ->with('questions')
                        ->orderBy('created_at', 'desc')
                        ->get()
                        ->unique('job_id')
                        ->keyBy('job_id');

                    $result = [];

                    foreach ($jobIds as $jobId) {
                        if (!isset($screeningResults[$jobId])) {
                            $result[] = [
                                'jobId' => (int) $jobId,
                                'found' => false,
                                'screeningId' => null,
                                'interest' => null,
                                'score' => null,
                                'questions' => [],
                            ];
                            continue;
                        }

                        $screeningResult = $screeningResults[$jobId];

                        $result[] = [
                            'jobId'       => (int) $jobId,
                            'found'       => true,
                            'screeningId' => $screeningResult->id,
                            'interest'    => $screeningResult->interest,
                            'score'       => $screeningResult->score,
                            'questions' => $screeningResult->questions->map(function ($q) {
                                return [
                                    'question' => $q->question,
                                    'answer'   => $q->answer,
                                    'skipped'  => (bool) $q->skipped,
                                ];
                            }),
                        ];
                    }

                    return $result;
                }
            );

            return response()->json([
                'status' => true,
                'data' => $result,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch screening result',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function jobSubscription(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'action' => 'required|in:subscribe,unsubscribe',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $candidate->is_subscribed = $request->action === 'subscribe';
            $candidate->save();

            // Invalidate subscription + candidate cache since is_subscribed changed
            Cache::forget('wira_subscription_' . $candidate->id);
            $this->forgetCandidateCache($request->mobile);

            return response()->json([
                'status' => true,
                'message' => 'Subscription updated successfully.',
                'data' => [
                    'subscribed' => (bool) $candidate->is_subscribed,
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update subscription',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function markNotInterested(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'jobIds' => 'required',
            ]);

            $jobIds = is_array($request->jobIds) ? $request->jobIds : explode(',', $request->jobIds);

            $jobIds = array_map('trim', $jobIds);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $candidateId = $candidate->id;
            $result = [];

            foreach ($jobIds as $jobId) {
                $application = CandidateResponse::where('candidate_id', $candidateId)->whereIn('publish_to', ['wf_app', 'web_app'])->where('job_id', $jobId)->first();

                if (!$application) {
                    $result[] = [
                        'jobId'   => (int) $jobId,
                        'success' => false,
                        'message' => 'No application found for this job.',
                    ];
                    continue;
                }

                $application->status = 'not_interested';
                $application->is_not_interested = 1;
                $application->save();

                $result[] = [
                    'jobId'   => (int) $jobId,
                    'success' => true,
                    'message' => 'Marked as not interested.',
                ];
            }

            // Invalidate applied IDs cache since status changed
            Cache::forget('wira_applied_ids_' . $candidateId);

            return response()->json([
                'status' => true,
                'data' => $result,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function parseTime($time)
    {
        if (empty($time)) {
            return null;
        }

        $formats = [
            'H:i:s',
            'H:i',
            'h:i A',
            'h:iA',
            'g:i A',
            'g:iA',
            'g A',
            'h A',
        ];

        foreach ($formats as $format) {
            try {
                return Carbon::createFromFormat($format, trim($time))->format('H:i:s');
            } catch (\Exception $e) {
            }
        }

        try {
            return Carbon::parse($time)->format('H:i:s');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function parseDate($date)
    {
        if (empty($date)) {
            return null;
        }

        try {
            return Carbon::parse($date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    public function interviewResponse(Request $request)
    {
        try {
            $request->validate([
                'mobile'                     => 'required|string',
                'responses'                  => 'required|array|min:1',
                'responses.*.jobId'          => 'required|integer',
                'responses.*.status'         => 'required|in:confirmed,rejected,reschedule-requested',
                'responses.*.remark'         => 'nullable|string',
                'responses.*.reason'         => 'nullable|string',
                'responses.*.preferredDate'  => 'nullable|date',
                'responses.*.preferredTimeFrom' => 'nullable|string',
                'responses.*.preferredTimeTo'   => 'nullable|string',
                'responses.*.preferredMedium'   => 'nullable|string',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $candidateId = $candidate->id;
            $result = [];

            foreach ($request->responses as $res) {
                if ($res['status'] === 'rejected' && empty($res['reason'])) {
                    $result[] = [
                        'jobId'   => (int) $res['jobId'],
                        'success' => false,
                        'message' => 'Reason is required when status is rejected.',
                    ];
                    continue;
                }

                if ($res['status'] === 'reschedule-requested') {
                    if (empty($res['reason'])) {
                        $result[] = [
                            'jobId'   => (int) $res['jobId'],
                            'success' => false,
                            'message' => 'Reason is required when status is reschedule-requested.',
                        ];
                        continue;
                    }
                    if (empty($res['preferredDate']) || empty($res['preferredTimeFrom']) || empty($res['preferredTimeTo'])) {
                        $result[] = [
                            'jobId'   => (int) $res['jobId'],
                            'success' => false,
                            'message' => 'Preferred date/time range is required when status is reschedule-requested.',
                        ];
                        continue;
                    }
                }

                $pipeline = Pipeline::where('candidate_id', $candidateId)->where('position_id', $res['jobId'])->first();

                if (!$pipeline) {
                    $result[] = [
                        'jobId'   => (int) $res['jobId'],
                        'success' => false,
                        'message' => 'No interview pipeline found for this job.',
                    ];
                    continue;
                }

                CandidateInterviewResponse::updateOrCreate(
                    [
                        'candidate_id' => $candidateId,
                        'job_id'       => $res['jobId'],
                    ],
                    [
                        'pipeline_id'               => $pipeline->id,
                        'status'                    => $res['status'],
                        'remark'                    => $res['remark'] ?? null,
                        'reason'                    => $res['reason'] ?? null,
                        'preferred_reschedule_date' => $this->parseDate($res['preferredDate'] ?? null),
                        'preferred_time_from'       => $this->parseTime($res['preferredTimeFrom'] ?? null),
                        'preferred_time_to'         => $this->parseTime($res['preferredTimeTo'] ?? null),
                        'preferred_medium'          => $res['preferredMedium'] ?? null,
                    ]
                );

                $result[] = [
                    'jobId'   => (int) $res['jobId'],
                    'success' => true,
                    'message' => 'Interview response recorded successfully.',
                ];
            }

            // Invalidate interview responses cache
            Cache::forget('wira_interview_responses_' . $candidateId);

            return response()->json([
                'status' => true,
                'data' => $result,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to record interview response',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function interviewResponsesStatus(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'jobId'  => 'nullable',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $jobIds = null;
            if ($request->filled('jobId')) {
                $jobIds = is_array($request->jobId) ? $request->jobId : explode(',', $request->jobId);
                $jobIds = array_map('trim', $jobIds);
            }

            $sortedIds = $jobIds ? $jobIds : [];
            sort($sortedIds);
            $cacheKey = 'wira_interview_responses_' . $candidate->id . ($jobIds ? '_' . md5(implode(',', $sortedIds)) : '_all');

            $data = Cache::remember(
                $cacheKey,
                now()->addMinutes(15),
                function () use ($candidate, $jobIds) {
                    $query = CandidateInterviewResponse::where('candidate_id', $candidate->id);

                    if ($jobIds) {
                        $query->whereIn('job_id', $jobIds);
                    }

                    $responses = $query->orderBy('id', 'desc')->get();

                    return $responses->map(function ($r) {
                        return [
                            'id'                        => $r->id,
                            'jobId'                     => $r->job_id,
                            'status'                    => $r->status,
                            'remark'                    => $r->remark,
                            'reason'                    => $r->reason,
                            'preferredDate'             => $r->preferred_reschedule_date,
                            'preferredTimeFrom'         => $r->preferred_time_from,
                            'preferredTimeTo'           => $r->preferred_time_to,
                            'preferredMedium'           => $r->preferred_medium,
                            'createdAt'                 => $r->created_at,
                        ];
                    });
                }
            );

            return response()->json([
                'status' => true,
                'data' => $data,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch interview responses',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getSubscriptionStatus(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $data = Cache::remember(
                'wira_subscription_' . $candidate->id,
                now()->addMinutes(15),
                fn() => [
                    'mobile'     => $candidate->mobile,
                    'subscribed' => (bool) $candidate->is_subscribed,
                ]
            );

            return response()->json([
                'status' => true,
                'data' => $data,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch subscription status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateCandidateWishlist(Request $request)
    {
        try {
            $request->validate([
                'mobile'              => 'required|string',
                'data'                => 'required|array|min:1',
                'data.*.jobId'        => 'required|integer',
                'data.*.wishlist'     => 'required|boolean',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $candidateId = $candidate->id;
            $result = [];

            foreach ($request->data as $item) {
                $jobId = $item['jobId'];
                $wishlist = $item['wishlist'];

                $existing = CandidateWishlist::where('candidate_id', $candidateId)->where('job_id', $jobId)->first();

                if ($wishlist) {
                    if (!$existing) {
                        CandidateWishlist::create([
                            'candidate_id' => $candidateId,
                            'job_id'       => $jobId,
                        ]);
                    }

                    $result[] = [
                        'jobId'   => (int) $jobId,
                        'success' => true,
                        'message' => 'Added to wishlist.',
                    ];
                } else {
                    if ($existing) {
                        $existing->delete();
                    }

                    $result[] = [
                        'jobId'   => (int) $jobId,
                        'success' => true,
                        'message' => 'Removed from wishlist.',
                    ];
                }
            }

            // Invalidate wishlist caches after any add/remove
            Cache::forget('wira_wishlist_ids_' . $candidateId);
            foreach ($request->data as $item) {
                Cache::forget('wira_wishlist_status_' . $candidateId . '_' . $item['jobId']);
            }

            return response()->json([
                'status' => true,
                'data' => $result,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update wishlist',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getJobWishlistStatus(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'job_id' => 'required|integer',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found.'
                ], 404);
            }

            $isWishlisted = Cache::remember(
                'wira_wishlist_status_' . $candidate->id . '_' . $request->job_id,
                now()->addMinutes(15),
                fn() => CandidateWishlist::where('candidate_id', $candidate->id)
                    ->where('job_id', $request->job_id)
                    ->exists()
            );

            return response()->json([
                'status' => true,
                'data' => [
                    'jobId'       => (int) $request->job_id,
                    'is_wishlist' => $isWishlisted,
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch wishlist status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function shortlistCandidate(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'required|string',
                'job_id' => 'required',
            ]);

            $candidate = $this->resolveCandidateByMobile($request->mobile);

            if (!$candidate) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Candidate not found.',
                ], 404);
            }

            $candidateId = $candidate->id;
            $jobIds = is_array($request->job_id) ? $request->job_id : explode(',', $request->job_id);
            $jobIds = array_map('trim', $jobIds);
            $result = [];

            foreach ($jobIds as $jobId) {
                $jobId = (int) $jobId;

                $job = DB::table('positions')->where('id', $jobId)->select('id', 'created_by')->first();

                if (!$job) {
                    $result[] = [
                        'id'      => $jobId,
                        'success' => false,
                        'message' => 'Job not found',
                    ];
                    continue;
                }

                $exists = DB::table('pipelines')->where('position_id',  $jobId)->where('candidate_id', $candidateId)->exists();

                if ($exists) {
                    $result[] = [
                        'id'      => $jobId,
                        'success' => false,
                        'message' => 'Already shortlisted',
                    ];
                    continue;
                }

                DB::table('pipelines')->insert([
                    'position_id'  => $jobId,
                    'candidate_id' => $candidateId,
                    'stage'        => 'sourcing',
                    'created_by'   => $job->created_by,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);

                $result[] = [
                    'id'      => $jobId,
                    'success' => true,
                    'message' => 'Shortlisted successfully',
                ];
            }

            return response()->json([
                'status'  => true,
                'message' => 'Candidate shortlisted successfully',
                'data'    => $result,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to shortlist candidate',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }


    public function getJobsDetail(Request $request)
    {
        try {
            // ── 1. Validate ──────────────────────────────────────────────
            $request->validate([
                'mobile'      => 'nullable|string',
                'candidateId' => 'nullable|integer',
                'jobIds'      => 'required',           // "101,102" or [101,102]
            ]);

            if (!$request->filled('mobile') && !$request->filled('candidateId')) {
                return response()->json([
                    'status'  => false,
                    'message' => 'mobile or candidateId is required.',
                ], 422);
            }

            // ── 2. Resolve candidate ──────────────────────────────────────
            $candidate = null;

            if ($request->filled('candidateId')) {
                $cacheKey  = 'wira_candidate_id_' . $request->candidateId;
                $candidate = Cache::remember(
                    $cacheKey,
                    now()->addMinutes(15),
                    fn() => Candidate::select('id', 'name', 'email', 'mobile', 'is_subscribed')
                        ->find($request->candidateId)
                );
            }

            if (!$candidate && $request->filled('mobile')) {
                $candidate = $this->resolveCandidateByMobile($request->mobile);
            }

            if (!$candidate) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Candidate not found.',
                ], 404);
            }

            $candidateId = $candidate->id;

            // ── 3. Parse jobIds ───────────────────────────────────────────
            $rawIds = is_array($request->jobIds)
                ? $request->jobIds
                : explode(',', $request->jobIds);

            $jobIds = array_values(array_unique(array_filter(array_map('trim', $rawIds))));

            if (empty($jobIds)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'jobIds empty hain.',
                ], 422);
            }

            // ── 4. Fetch all data in 3 queries (no N+1) ──────────────────
            $sortedIds   = $jobIds;
            sort($sortedIds);
            $idHash      = md5(implode(',', $sortedIds));

            // 4a. Positions (full table data)
            $positions = Cache::remember(
                'wira_positions_' . $idHash,
                now()->addMinutes(15),
                fn() => Position::whereIn('id', $jobIds)->get()->keyBy('id')
            );

            // 4b. Wishlisted job IDs for this candidate
            $wishlistedIds = Cache::remember(
                'wira_wishlist_ids_' . $candidateId,
                now()->addMinutes(15),
                fn() => CandidateWishlist::where('candidate_id', $candidateId)
                    ->whereIn('job_id', $jobIds)
                    ->pluck('job_id')
                    ->toArray()
            );

            // 4c. Applied responses + pipeline in one go
            $appliedJobIds = Cache::remember(
                'wira_applied_ids_' . $candidateId . '_' . $idHash,
                now()->addMinutes(15),
                fn() => CandidateResponse::where('candidate_id', $candidateId)
                    ->whereIn('job_id', $jobIds)
                    ->pluck('job_id')
                    ->toArray()
            );

            $pipelines = Cache::remember(
                'wira_pipelines_' . $candidateId . '_' . $idHash,
                now()->addMinutes(15),
                fn() => Pipeline::where('candidate_id', $candidateId)
                    ->whereIn('position_id', $jobIds)
                    ->get()
                    ->keyBy('position_id')
            );

            // ── 5. Build response ─────────────────────────────────────────
            $data = [];

            foreach ($jobIds as $jobId) {
                $job         = $positions[$jobId] ?? null;
                $isApplied   = in_array($jobId, $appliedJobIds);
                $isWishlisted = in_array($jobId, $wishlistedIds);
                $pipeline    = $pipelines[$jobId] ?? null;

                $data[] = [
                    'jobId'        => (int) $jobId,
                    'job'          => $job,                  // full positions row (null if not found)
                    'isWishlisted' => $isWishlisted,
                    'isApplied'    => $isApplied,
                    'pipeline'     => $isApplied ? $pipeline : null,
                ];
            }

            return response()->json([
                'status' => true,
                'data'   => $data,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch job details',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getCandidateAppliedJobs(Request $request)
    {
        try {
            $request->validate([
                'mobile' => 'nullable|string',
                'job_id' => 'nullable|integer',
            ]);

            // At least ek toh hona chahiye
            if (!$request->filled('mobile') && !$request->filled('job_id')) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Please provide mobile or job_id (or both).',
                ], 422);
            }

            $perPage = $request->input('per_page', 10);

            $query = DB::table('pipelines as p')
                ->join('positions as pos', 'pos.id', '=', 'p.position_id')
                ->select([
                    // Pipeline fields
                    'p.id as pipeline_id',
                    'p.position_id',
                    'p.candidate_id',
                    'p.stage',
                    'p.status',
                    'p.interview_date',
                    'p.interview_time_from',
                    'p.interview_time_to',
                    'p.interview_venue',
                    'p.interview_stage',
                    'p.joining_date',
                    'p.offerd_ctc',
                    'p.actual_ctc',
                    'p.is_joined',
                    'p.matching_percentage',
                    'p.software_category',
                    'p.created_at as applied_at',

                    // Position fields
                    'pos.id as job_id',
                    'pos.clientname',
                    'pos.position_name',
                    'pos.city',
                    'pos.states',
                    'pos.locations',
                    'pos.min_year_exp',
                    'pos.max_year_exp',
                    'pos.min_salary',
                    'pos.max_salary',
                    'pos.salary_type',
                    'pos.pay_type',
                    'pos.job_type',
                    'pos.is_remote_work',
                    'pos.industry',
                    'pos.gender',
                    'pos.edu_qualification',
                    'pos.skill_set',
                    'pos.job_description',
                    'pos.openings',
                ]);

            // Mobile filter
            if ($request->filled('mobile')) {
                $candidate = $this->resolveCandidateByMobile($request->mobile);

                if (!$candidate) {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Candidate not found.',
                    ], 404);
                }

                $query->where('p.candidate_id', $candidate->id);
            }

            // Job ID filter
            if ($request->filled('job_id')) {
                $query->where('p.position_id', $request->job_id);
            }

            $results = $query->orderByDesc('p.id')->paginate($perPage);

            if ($results->isEmpty()) {
                return response()->json([
                    'status'  => true,
                    'message' => 'No applied jobs found.',
                    'data'    => [],
                    'meta'    => [
                        'total'        => 0,
                        'per_page'     => $perPage,
                        'current_page' => 1,
                        'last_page'    => 1,
                    ],
                ], 200);
            }

            return response()->json([
                'status'  => true,
                'message' => 'Applied jobs retrieved successfully.',
                'data'    => $results->items(),
                'meta'    => [
                    'total'        => $results->total(),
                    'per_page'     => $results->perPage(),
                    'current_page' => $results->currentPage(),
                    'last_page'    => $results->lastPage(),
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch applied jobs.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }


    public function getProfileData(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'candidate_id' => ['nullable', 'integer'],
                'mobile'       => ['nullable', 'string', 'regex:/^\+?[\d\s\-]{7,15}$/'],
            ]);

            $candidateId = $request->candidate_id ?? null;

            if (!empty($candidateId)) {
                $candidate = Cache::remember(
                    'wira_profile_' . (int) $candidateId,
                    now()->addMinutes(30),
                    fn() => Candidate::select($this->candidateProfileColumns())->find((int) $candidateId)
                );
            } elseif (!empty($request->mobile)) {
                $loginUser = \DB::table('candidate_login_users')->where('mobile', $request->mobile)->select('candidate_id')->first();
                if ($loginUser) {
                    $resolvedId = $loginUser->candidate_id;
                } else {
                    $resolved = $this->resolveCandidateByMobile(
                        (string) $request->mobile
                    );

                    if (!$resolved) {
                        return response()->json([
                            'status'  => false,
                            'message' => 'Candidate not found.',
                        ], 404);
                    }

                    $resolvedId = $resolved->id;
                }
                $candidate = Cache::remember(
                    'wira_profile_' . (int) $resolvedId,
                    now()->addMinutes(30),
                    fn() => Candidate::select($this->candidateProfileColumns())->find((int) $resolvedId)
                );
            } else {
                return response()->json([
                    'status'  => false,
                    'message' => 'candidate_id or mobile is required.',
                ], 422);
            }

            if (!$candidate) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Candidate not found.',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'data'   => $candidate,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status'  => false,
                'message' => 'Validation failed.',
                'errors'   => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {

            \Log::error('getProfileData error', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Something went wrong.',
            ], 500);
        }
    }

    public function getMultipleCandidateProfiles(Request $request)
    {
        try {
            $request->validate([
                'mobiles' => 'required',
            ]);

            $mobilesArray = is_array($request->mobiles)
                ? array_map('trim', $request->mobiles)
                : array_map('trim', explode(',', $request->mobiles));

            $results = [];

            foreach ($mobilesArray as $mobile) {
                $candidate = $this->resolveCandidateByMobile($mobile);

                if (!$candidate) {
                    $results[] = [
                        'mobile'  => $mobile,
                        'status'  => false,
                        'message' => 'Candidate not found.',
                        'data'    => null,
                    ];
                    continue;
                }

                $columns   = $this->candidateProfileColumns();
                $data      = collect($candidate)->only($columns)->toArray();
                $data['is_subscribed'] = (bool) $candidate->is_subscribed;

                $results[] = [
                    'mobile'  => $mobile,
                    'status'  => true,
                    'message' => 'Candidate found.',
                    'data'    => $data,
                ];
            }

            return response()->json([
                'status'  => true,
                'message' => 'Candidate profiles fetched.',
                'total'   => count($mobilesArray),
                'found'   => collect($results)->where('status', true)->count(),
                'data'    => $results,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch candidate profiles.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getCandidates(Request $request)
    {
        // API key check
        $key = config('services.candidate_api.API_KEY');
        if (!$key || !hash_equals((string) $key, (string) $request->header('x-api-key'))) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
        }

        $candidates = Candidate::query()
            ->select($this->candidateProfileColumns())
            ->orderByDesc('id')
            ->paginate(40);

        return response()->json([
            'status'       => true,
            'current_page' => $candidates->currentPage(),
            'per_page'     => $candidates->perPage(),
            'total'        => $candidates->total(),
            'totalPages'   => $candidates->lastPage(),
            'next_page'    => $candidates->nextPageUrl(),
            'prev_page'    => $candidates->previousPageUrl(),
            'candidates'   => $candidates->items(),
        ]);
    }

    public function history(Request $request)
    {
        $key = config('services.candidate_api.API_KEY');
        if (!$key || !hash_equals((string) $key, (string) $request->header('x-api-key'))) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
        }

        // mobile: "98..,91.." string  YA  ["98..","91.."] array  YA  mobiles key
        $raw = $request->input('mobile', $request->input('mobiles', ''));

        $all = collect(is_array($raw) ? $raw : [$raw])
            ->flatMap(fn($m) => preg_split('/[,;|\r\n]+/', (string) $m, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn($m) => $this->normalizeMobile((string) $m))
            ->filter(fn($m) => $m !== '')
            ->unique()
            ->values();

        $mobiles = $all->filter(fn($m) => strlen($m) === 10)->values();
        $invalid = $all->reject(fn($m) => strlen($m) === 10)->values();

        if ($mobiles->isEmpty()) {
            return response()->json(['status' => false, 'message' => 'Valid 10 digit mobile required'], 422);
        }
        if ($mobiles->count() > 50) {
            return response()->json(['status' => false, 'message' => 'Maximum 50 mobile numbers allowed per request'], 422);
        }

        // Single mobile: purana response format (backward compatible)
        if ($mobiles->count() === 1 && $invalid->isEmpty() && !is_array($raw) && !str_contains((string) $raw, ',')) {
            $candidate = $this->resolveCandidateByMobile($mobiles->first());
            if (!$candidate) {
                return response()->json(['status' => false, 'message' => 'Candidate not found'], 404);
            }
            return response()->json(array_merge(['status' => true], $this->buildHistory($candidate)));
        }

        // Multiple mobiles
        $results  = [];
        $notFound = [];

        foreach ($mobiles as $mobile) {
            $candidate = $this->resolveCandidateByMobile($mobile);
            if (!$candidate) {
                $notFound[] = $mobile;
                continue;
            }
            $results[] = array_merge(['requested_mobile' => $mobile], $this->buildHistory($candidate));
        }

        if (empty($results)) {
            return response()->json([
                'status'    => false,
                'message'   => 'Candidate not found',
                'not_found' => $notFound,
                'invalid'   => $invalid,
            ], 404);
        }

        return response()->json([
            'status'    => true,
            'total'     => count($results),
            'results'   => $results,
            'not_found' => $notFound,
            'invalid'   => $invalid,
        ]);
    }

    private function buildHistory($candidate): array
    {
        $pipelines = DB::table('pipelines')
            ->where('candidate_id', $candidate->id)
            ->select([
                'id',
                'position_id',
                'stage',
                'status',
                'interview_stage',
                'interview_date',
                'interview_time_from',
                'interview_time_to',
                'interview_venue',
                'offerd_ctc',
                'actual_ctc',
                'joining_date',
                'is_joined',
                'is_varified',
                'sent_to_hr',
                'software_sent_to_hr',
                'rejected_by_manager',
                'rejected_reason',
                'matching_percentage',
                'created_by',
                'owner',
                'created_at',
                'updated_at',
            ])
            ->orderByDesc('id')
            ->get()
            ->map(function ($p) {
                $text = strtolower(trim(($p->stage ?? '') . ' ' . ($p->status ?? '')));
                $p->is_backout = $this->containsAny($text, $this->backoutKeywords);
                $p->is_left    = $this->containsAny($text, $this->leftKeywords);
                return $p;
            });

        $joined  = $pipelines->first(fn($p) => (int) $p->is_joined === 1);
        $backout = $pipelines->first(fn($p) => $p->is_backout);
        $left    = $pipelines->first(fn($p) => $p->is_left);

        return [
            'candidate' => [
                'id'               => $candidate->id,
                'name'             => $candidate->name,
                'mobile'           => $candidate->mobile,
                'email'            => $candidate->email,
                'current_company'  => $candidate->current_company,
                'current_title'    => $candidate->current_title,
                'last_company'     => $candidate->last_company,
                'last_ctc'         => $candidate->last_ctc,
                'expected_salary'  => $candidate->expected_salary,
                'total_experience' => $candidate->total_experience,
                'notice_period'    => $candidate->notice_period,
                'current_location' => $candidate->current_location,
            ],
            'summary' => [
                'total_pipelines' => $pipelines->count(),
                'latest_stage'    => optional($pipelines->first())->stage,
                'latest_status'   => optional($pipelines->first())->status,
                'ever_joined'     => (bool) $joined,
                'joining_date'    => optional($joined)->joining_date,
                'offered_ctc'     => optional($joined)->offerd_ctc,
                'actual_ctc'      => optional($joined)->actual_ctc,
                'backout'         => (bool) $backout,
                'backout_date'    => optional($backout)->updated_at,
                'left'            => (bool) $left,
                'left_date'       => optional($left)->updated_at,
            ],
            'pipelines' => $pipelines,
        ];
    }

    private function containsAny(string $text, array $words): bool
    {
        foreach ($words as $w) {
            if ($text !== '' && str_contains($text, $w)) return true;
        }
        return false;
    }



    
}
