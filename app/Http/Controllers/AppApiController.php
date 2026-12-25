<?php

namespace App\Http\Controllers;

use App\Mail\CandidateAppliedMail;
use App\Models\AiPrescreening;
use App\Models\Candidate;
use App\Models\CandidateLoginUser;
use App\Models\CandidateResponse;
use App\Models\CandidateWishlist;
use App\Models\Cities;
use App\Models\Client;
use App\Models\Country;
use App\Models\Degree;
use App\Models\Industry;
use App\Models\LinkedinJobsResponse;
use App\Models\Payment;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\UserLogin;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AppApiController extends Controller
{
    /**
     * Success response function (200)
     *
     * @param  mixed  $data
     */
    protected function successResponse($data = null, string $message = 'Success'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ], 200);
    }

    /**
     * Error response function (500)
     *
     * @param  mixed  $errors
     */
    protected function errorResponse(string $message = 'Error occurred', $errors = null): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => now()->toISOString(),
        ], 500);
    }

    /**
     * Test endpoint to verify API is working
     */
    public function test(): JsonResponse
    {
        return $this->successResponse([
            'api_name' => 'App API',
            'version' => '1.0.0',
            'status' => 'active',
        ], 'API is working successfully');
    }

    /**
     * Get API status
     */
    public function getStatus(): JsonResponse
    {
        try {
            $status = [
                'api_status' => 'active',
                'server_time' => now()->format('Y-m-d H:i:s'),
                'timezone' => config('app.timezone'),
                'environment' => config('app.env'),
            ];

            return $this->successResponse($status, 'API status retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get API status', $e->getMessage());
        }
    }

    /**
     * Get position list
     */
    // public function getPositionList(Request $request): JsonResponse
    // {
    //     try {
    //         $page = $request->get('page', 1);
    //         $limit = $request->get('limit', 10);
    //         $status = $request->get('status', 'active');
    //         $query = \DB::table('positions'); // Adjust table name as needed
    //         $positionName = $request->get('position_name', '');
    //         $states = $request->get('states', '');
    //         $city = $request->get('city', '');
    //         if (!empty($positionName)) {
    //             $query->where('position_name', 'LIKE', "%{$positionName}%");
    //         }
    //         if (!empty($states)) {
    //             $query->where('states', 'LIKE', "%{$states}%");
    //         }
    //         if (!empty($city)) {
    //             $query->where('city', 'LIKE', "%{$city}%");
    //         }
    //         if (!empty($status)) {
    //             $query->where('status', $status);
    //         }
    //         $total = $query->count();
    //         $positions = $query->skip(($page - 1) * $limit)
    //             ->take($limit)
    //             ->orderBy('created_at', 'desc')
    //             ->get();

    //         $data = [
    //             'positions' => $positions,
    //             'pagination' => [
    //                 'current_page' => (int)$page,
    //                 'per_page' => (int)$limit,
    //                 'total' => $total,
    //                 'last_page' => ceil($total / $limit)
    //             ]
    //         ];

    //         return $this->successResponse($data, 'Position list retrieved successfully');
    //     } catch (\Exception $e) {
    //         return $this->errorResponse('Failed to get position list', $e->getMessage());
    //     }
    // }
    public function getPositionList(Request $request): JsonResponse
    {
        try {
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 10);
            $status = $request->get('status', 'active');
            $candidateId = $request->get('candidate_id');
            $query = \DB::table('positions');
            if ($request->filled('position_name')) {
                $query->where('position_name', 'LIKE', "%{$request->position_name}%");
            }
            if ($request->filled('states')) {
                $query->where('states', 'LIKE', "%{$request->states}%");
            }
            if ($request->filled('city')) {
                $query->where('city', 'LIKE', "%{$request->city}%");
            }
            if ($request->filled('status')) {
                $query->where('status', $status);
            }
            $total = $query->count();
            $positions = $query->skip(($page - 1) * $limit)
                ->take($limit)
                ->orderBy('created_at', 'desc')
                ->get();
            foreach ($positions as $job) {
                $job->is_applied = CandidateResponse::where('job_id', $job->id)
                    ->where('candidate_id', $candidateId)
                    ->exists() ? true : false;
                $job->is_wishlisted = CandidateWishlist::where('job_id', $job->id)
                    ->where('candidate_id', $candidateId)
                    ->exists() ? true : false;
            }
            $data = [
                'positions' => $positions,
                'pagination' => [
                    'current_page' => (int) $page,
                    'per_page' => (int) $limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit),
                ],
            ];

            return $this->successResponse($data, 'Position list retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get position list', $e->getMessage());
        }
    }

    /**
     * Filter positions
     */
    public function filterPositions(Request $request): JsonResponse
    {
        try {
            $filters = $request->all();
            $query = \DB::table('positions');
            foreach ($filters as $key => $value) {
                if (! empty($value) && $key !== 'page' && $key !== 'limit') {
                    switch ($key) {
                        case 'title':
                        case 'city':
                        case 'clientname':
                            $query->where($key, 'LIKE', "%{$value}%");
                            break;
                        case 'min_salary':
                            $query->where('salary', '>=', $value);
                            break;
                        case 'max_salary':
                            $query->where('salary', '<=', $value);
                            break;
                        case 'min_year_exp':
                            $query->where('min_year_exp', '>=', $value);
                            break;
                        case 'max_year_exp':
                            $query->where('max_year_exp', '<=', $value);
                            break;
                        case 'job_type':
                        case 'status':
                            $query->where($key, $value);
                            break;
                        case 'skills':
                            // For skills array
                            if (is_array($value)) {
                                $query->where(function ($q) use ($value) {
                                    foreach ($value as $skill) {
                                        $q->orWhere('required_skills', 'LIKE', "%{$skill}%");
                                    }
                                });
                            }
                            break;
                    }
                }
            }
            // Pagination
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 10);

            $total = $query->count();

            $positions = $query->skip(($page - 1) * $limit)
                ->take($limit)
                ->orderBy('created_at', 'desc')
                ->get();

            $data = [
                'positions' => $positions,
                'filters_applied' => $filters,
                'pagination' => [
                    'current_page' => (int) $page,
                    'per_page' => (int) $limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit),
                ],
            ];

            return $this->successResponse($data, 'Positions filtered successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to filter positions', $e->getMessage());
        }
    }

    /**
     * Get all states
     */
    public function getStates(Request $request): JsonResponse
    {
        try {
            // $request->validate([
            //     "country_id" => 'required',
            // ]);
            $countryId = $request->country_id ?? 101;
            $states = \DB::table('states')
                ->select('id', 'name')
                ->where('country_id', $countryId)
                ->orderBy('name', 'asc')
                ->get();

            return $this->successResponse($states, 'States retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get states', $e->getMessage());
        }
    }

    /**
     * Get cities by state
     */
    public function getCities(Request $request): JsonResponse
    {
        try {
            $stateId = $request->get('state_id');
            $cityName = $request->get('city_name');
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 20);

            $query = \DB::table('cities')
                ->select('id', 'name', 'state_id');

            if (! empty($stateId)) {
                $query->where('state_id', $stateId);
            } else {
                $query->whereIn('state_id', function ($q) {
                    $q->select('id')->from('states')->where('country_id', 101);
                });
            }

            if (! empty($cityName)) {
                $query->where('name', 'like', '%'.$cityName.'%');
            }

            $total = $query->count();

            $cities = $query->orderBy('name', 'asc')
                ->skip(($page - 1) * $limit)
                ->take($limit)
                ->get();

            $data = [
                'cities' => $cities,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit),
                ],
            ];

            return $this->successResponse($data, 'Cities retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get cities', $e->getMessage());
        }
    }

    /**
     * Get unique position names
     */
    public function getUniquePositionNames(Request $request): JsonResponse
    {
        try {
            $search = $request->get('position_name', '');
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 40);

            $query = \DB::table('positions')
                ->select('position_name')
                ->whereNotNull('position_name')
                ->where('position_name', '!=', '');

            if ($search !== '') {
                $query->where('position_name', 'like', "%{$search}%");
            }

            $total = $query->distinct()->count();

            $positionNames = $query->distinct()
                ->orderBy('position_name', 'asc')
                ->skip(($page - 1) * $limit)
                ->take($limit)
                ->pluck('position_name');

            $data = [
                'position_names' => $positionNames,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit),
                ],
            ];

            return $this->successResponse($data, 'Unique position names retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get unique position names', $e->getMessage());
        }
    }

    public function AppApiController(Request $request): JsonResponse
    {
        try {
            $search = $request->get('position_name', '');
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 40);

            $query = \DB::table('positions')
                ->select('position_name')
                ->whereNotNull('position_name')
                ->where('position_name', '!=', '');

            if ($search !== '') {
                $query->where('position_name', 'like', "%{$search}%");
            }

            $total = $query->distinct()->count();

            $positionNames = $query->distinct()
                ->orderBy('position_name', 'asc')
                ->skip(($page - 1) * $limit)
                ->take($limit)
                ->pluck('position_name');

            $data = [
                'position_names' => $positionNames,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit),
                ],
            ];

            return $this->successResponse($data, 'Unique position names retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get unique position names', $e->getMessage());
        }
    }

    public function candidateFromPortal(Request $request)
    {
        // return $request;
        $request->validate([
            'name' => 'required',
            'contact' => 'required',
            'email' => 'required',
            'expected_salary' => 'required',
        ]);

        $candidate = Candidate::where(['email' => $request->email])->first();
        $candidate = isset($candidate) ? $candidate : new Candidate();
        $candidate->name = $request->name;
        $candidate->mobile = $request->contact;
        $candidate->email = $request->email;
        // $candidate->is_local=$request->nationality;
        $candidate->experience = $request->experience;
        $candidate->current_company = $request->company_name;
        $candidate->current_title = $request->designation;
        $city = Cities::where('id', $request->city)->first();
        $candidate->current_location = $city->name ?? '';
        $candidate->preferred_location = $request->location;
        $country = Country::where('id', $request->country)->first();
        $candidate->country = $country->name ?? '';
        $state = State::where('id', $request->state)->first();
        $candidate->state = $state->name ?? '';
        $candidate->city = $city->name ?? '';
        $candidate->address = $request->address;
        $candidate->pin_code = $request->postel_code;
        $candidate->highest_qualification = $request->education_name;
        $candidate->highest_qualification_type = $request->education_type;
        $candidate->highest_qualification_year = $request->education_year;
        // to calculate total experience //
        $experienceYear = $request->total_exp_year;
        $experienceMonth = $request->total_exp_month;
        $totalExperience = $experienceYear.'.'.$experienceMonth;
        $candidate->total_experience = $totalExperience;
        //*********************************************//
        $candidate->date_of_birth = $request->date_of_birth;
        $candidate->is_relocate = $request->relocate;
        $candidate->salary_type = $request->salary_type;

        //current salary save prosess //
        $currentSalaryInLakh = (int) $request->current_salary_lakh;
        $currentSalaryInThousand = (int) $request->current_salary_thousand;
        $result = $currentSalaryInLakh + $currentSalaryInThousand;
        $result = (string) $result;
        $candidate->current_salary = $result;
        //********************************** *//
        $candidate->expected_salary = $request->expected_salary;
        $candidate->marital_status = $request->marital_status;

        $candidate->industry = $request->industry;
        if (isset($request->language)) {

            $language = implode(',', $request->language);
            $candidate->languages = $language;
        }
        $candidate->notice_period = $request->notice_period;
        $candidate->gender = $request->gender;
        $candidate->communication = $request->communication;
        if (isset($request->skills)) {

            $skills = implode(',', $request->skills);
            $candidate->skills = $skills;
        }
        $candidate->source = $request->source;
        //---------candidate resume save-------------------//
        if ($request->hasFile('resume')) {
            $filepath = time().'_'.rand().'.pdf';
            Storage::disk('s3')->put('candidate_resume/'.$filepath, file_get_contents($request->file('resume')), 'public');
            $candidate->resume_file = $filepath;
        }
        //-----------------------------------------//
        $candidate->last_company = $request->last_company;
        $candidate->last_ctc = $request->last_ctc;
        $candidate->pan_card = $request->pan;
        $candidate->aadhar_card = $request->aadhar;
        $candidate->resume_parser_json = $request->json_row;
        $candidate->save();

        $candidateResponse = new CandidateResponse();
        $candidateResponse->job_id = $request->job_id;
        $candidateResponse->publish_to = $request->portal_name;
        $candidateResponse->user_name = $request->name;
        $candidateResponse->user_email = $request->email;
        $candidateResponse->user_mobile = $request->contact;
        $candidateResponse->resume = $candidate->resume_file;
        $candidateResponse->candidate_id = $candidate->id;
        $candidateResponse->software_category = $request->category;
        $candidateResponse->save();

        return back()->with('success', 'Job Applied successfully');
    }

    public function appIndustriesApi(Request $request)
    {
        try {
            $request->validate([
                'industry_per_page' => 'sometimes|integer|min:1',
            ]);
            $industryPerPage = $request->input('industry_per_page', 100);
            $industries = Industry::select('id', 'industry_name as name')
                ->orderBy('industry_name', 'asc')
                ->paginate($industryPerPage, ['*'], 'industry_page');

            return response()->json([
                'status' => true,
                'message' => 'Industries retrieved successfully',
                'industries' => [
                    'data' => $industries->items(),
                    'current_page' => $industries->currentPage(),
                    'last_page' => $industries->lastPage(),
                    'per_page' => $industries->perPage(),
                    'total' => $industries->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get industries and cities',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function appCityApi(Request $request)
    {
        try {
            $request->validate([
                'city_per_page' => 'sometimes|integer|min:1',
            ]);
            $cityPerPage = $request->input('city_per_page', 50);
            $cities = Cities::select('id', 'name')
                ->whereIn('state_id', function ($q) {
                    $q->select('id')->from('states')->where('country_id', 101);
                })->orderBy('name', 'asc')->paginate($cityPerPage, ['*'], 'city_page');

            return response()->json([
                'status' => true,
                'message' => 'cities retrieved successfully',
                'cities' => [
                    'data' => $cities->items(),
                    'current_page' => $cities->currentPage(),
                    'last_page' => $cities->lastPage(),
                    'per_page' => $cities->perPage(),
                    'total' => $cities->total(),
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get industries and cities',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // public function saveAppliedCandidate(Request $request)
    // {
    //     // return $request;
    //     $request->validate([
    //         "job_id" => 'required',
    //         "candidate_id" => 'required',
    //     ]);
    //     $user = CandidateLoginUser::where('candidate_id', $request->candidate_id)->first();
    //     $job = Position::find($request->job_id);
    //     if (!$user) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Candidate not found',
    //         ], 404);
    //     }
    //     $existingApplication = CandidateResponse::where([
    //         'job_id' => $request->job_id,
    //         'candidate_id' => $request->candidate_id,
    //     ])->first();
    //     if ($existingApplication) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Candidate has already applied for this job',
    //         ], 409);
    //     }
    //     $candidateResponse = new CandidateResponse();
    //     $candidateResponse->job_id = $request->job_id;
    //     $candidateResponse->publish_to = 'wf_app';
    //     $candidateResponse->user_name = $user->name;
    //     $candidateResponse->user_email = $user->email;
    //     $candidateResponse->user_mobile = $user->mobile;
    //     $candidateResponse->candidate_id = $request->candidate_id;
    //     $candidateResponse->software_category = $job->category;
    //     $candidateResponse->save();
    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Candidate application saved successfully',
    //     ], 200);
    //     // $candidate->is_local=$request->
    // }
    public function saveAppliedCandidate(Request $request)
    {
        $request->validate([
            'job_id' => 'required|integer',
            'candidate_id' => 'required|integer',
        ]);
        $candidate = CandidateLoginUser::where('candidate_id', $request->candidate_id)->first();
        $job = Position::find($request->job_id);

        if (! $candidate) {
            return response()->json([
                'status' => false,
                'message' => 'Candidate not found',
            ], 404);
        }
        $existing = CandidateResponse::where([
            'job_id' => $request->job_id,
            'candidate_id' => $request->candidate_id,
        ])->first();
        if ($existing) {
            return response()->json([
                'status' => false,
                'message' => 'Candidate has already applied for this job',
            ], 409);
        }
        $response = new CandidateResponse();
        $response->job_id = $request->job_id;
        $response->candidate_id = $request->candidate_id;
        $response->user_name = $candidate->name;
        $response->user_email = $candidate->email;
        $response->user_mobile = $candidate->mobile;
        $response->software_category = $job->category;
        $response->publish_to = 'wf_app';
        $response->save();
        try {
            $recruiterEmail = $job->person_email ?? 'hr@white-force.com';
            Mail::to($recruiterEmail)->send(new CandidateAppliedMail($candidate, $job));
            $companyLogo = 'https://white-force.com/assets/worldcup/images/white-forcelogo.png';
            $companyName = 'WhiteForce';
            $jobUrl = 'https://white-force.com/plus/all_responses/'.$job->id.'/all/response';
            Mail::to($recruiterEmail)->send(new CandidateAppliedMail($candidate, $job, $companyLogo, $companyName, $jobUrl));

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to send application email',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'Candidate application saved successfully',
        ], 200);
    }

    private function resolveCandidateIdFromRequest(Request $request)
    {
        $candidateId = $request->candidate_id ?? $request->id ?? null;
        if (!empty($candidateId)) {
            return (int) $candidateId;
        }

        $phone = $request->phone ?? $request->mobile ?? $request->phone_number ?? $request->mobile_number ?? null;
        if (!empty($phone)) {
            $rawPhone = preg_replace('/[^0-9]/', '', (string) $phone);
            if (strlen($rawPhone) >= 10) {
                $last10 = substr($rawPhone, -10);
                $candidate = Candidate::where('mobile', 'LIKE', '%' . $last10)
                    ->orWhere('mobile', $phone)
                    ->orWhere('mobile', '+' . $rawPhone)
                    ->orWhere('mobile', '91' . $last10)
                    ->orWhere('mobile', '+91' . $last10)
                    ->first();
                if ($candidate) {
                    return $candidate->id;
                }
            }
        }

        return null;
    }

    public function CandidateAppliedJobs(Request $request)
    {
        try {
            $candidateId = $this->resolveCandidateIdFromRequest($request);
            if (!$candidateId) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate ID or valid Phone number is required',
                ], 400);
            }

            $perPage = $request->input('per_page', 10);
            $candidateResponses = CandidateResponse::where('candidate_id', $candidateId)
                ->with('positionDetails')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage)
                ->appends([
                    'candidate_id' => $candidateId,
                    'phone' => $request->phone ?? $request->mobile,
                    'per_page' => $perPage,
                ]);

            $jobIds = $candidateResponses->pluck('job_id')->toArray();
            $pipelines = Pipeline::where('candidate_id', $candidateId)
                ->whereIn('position_id', $jobIds)->select('id', 'position_id', 'stage', 'updated_at', 'interview_date', 'interview_time_from', 'interview_time_to', 'interview_venue', 'interview_stage', 'joining_date', 'is_joined')
                ->get()
                ->keyBy('position_id');

            $wishlistJobIds = CandidateWishlist::where('candidate_id', $candidateId)
                ->whereIn('job_id', $jobIds)
                ->pluck('job_id')
                ->toArray();

            foreach ($candidateResponses as $job) {
                $job->is_wishListed = in_array($job->job_id, $wishlistJobIds);
                if (isset($pipelines[$job->job_id])) {
                    $job->in_pipeline = true;
                    $job->pipeline_data = $pipelines[$job->job_id];
                } else {
                    $job->in_pipeline = false;
                    $job->pipeline_data = null;
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'Applied jobs retrieved successfully',
                'data' => $candidateResponses->items(),
                'pagination' => [
                    'current_page' => $candidateResponses->currentPage(),
                    'last_page' => $candidateResponses->lastPage(),
                    'per_page' => $candidateResponses->perPage(),
                    'total' => $candidateResponses->total(),
                    'next_page_url' => $candidateResponses->nextPageUrl(),
                    'prev_page_url' => $candidateResponses->previousPageUrl(),
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get applied jobs',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // public function CandidateAppliedJobs(Request $request)
    // {
    //     try {
    //         $request->validate([
    //             "candidate_id" => 'required|integer',
    //         ]);

    //         $perPage = $request->input('per_page', 10);

    //         $candidateResponses = CandidateResponse::where('candidate_id', $request->candidate_id)
    //             ->with('positionDetails')
    //             ->orderBy('created_at', 'desc')
    //             ->paginate($perPage)
    //             ->appends([
    //                 'candidate_id' => $request->candidate_id,
    //                 'per_page' => $perPage
    //             ]);

    //         foreach ($candidateResponses as $job) {
    //             $job->is_wishListed = CandidateWishlist::where('job_id', $job->job_id)->where('candidate_id', $request->candidate_id)
    //                 ->exists() ? true : false;
    //         }
    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Applied jobs retrieved successfully',
    //             'data' => $candidateResponses->items(),
    //             'pagination' => [
    //                 'current_page' => $candidateResponses->currentPage(),
    //                 'last_page' => $candidateResponses->lastPage(),
    //                 'per_page' => $candidateResponses->perPage(),
    //                 'total' => $candidateResponses->total(),
    //                 'next_page_url' => $candidateResponses->nextPageUrl(),
    //                 'prev_page_url' => $candidateResponses->previousPageUrl(),
    //             ]
    //         ], 200);

    //     } catch (\Throwable $e) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Failed to get applied jobs',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }
    public function appliedJobsIds(Request $request)
    {
        try {
            $request->validate([
                'candidate_id' => 'required|integer',
            ]);
            $appliedJobIds = CandidateResponse::where('candidate_id', $request->candidate_id)->pluck('job_id')->toArray();

            return response()->json([
                'status' => true,
                'message' => 'Applied jobs ids retrieved successfully',
                'data' => $appliedJobIds,
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get applied jobs ids',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function candidateProfileUpdate(Request $request)
    {
        // return $request->all();
        $request->validate([
            'candidate_id' => 'required',
            // "resume_parser_json" => 'required',
            'preferred_location' => 'required',
            'notice_period' => 'required',
            'industry' => 'required',
            // "expected_salary" => 'required',
            // "experience" => 'required',
            'education_data' => 'required|array',
            'gender' => 'required',
            'marital_status' => 'required',
            'relocate' => 'required',
            'language' => 'required|array',
            // "communication" => 'required',
            'date_of_birth' => 'required|date',
            'skills' => 'required|array',
            'country' => 'required',
            'state' => 'required',
            'city' => 'required',
            'address' => 'required',
            'postel_code' => 'required',
        ]);

        $candidate = Candidate::find($request->candidate_id);
        $candidate->preferred_location = $request->preferred_location;
        $candidate->notice_period = $request->notice_period;
        $candidate->industry = $request->industry;
        $candidate->expected_salary = $request->expected_salary;
        $candidate->experience = $request->experience;
        if ($request->experience == 'yes' && ! empty($request->experience_data)) {
            $experienceData = [];
            foreach ($request->experience_data as $exp) {
                $currentSalaryInLakh = (int) ($exp['current_salary_lakh'] ?? 0);
                $currentSalaryInThousand = (int) ($exp['current_salary_thousand'] ?? 0);
                $result = $currentSalaryInLakh + $currentSalaryInThousand;

                $totalExperience = ($exp['total_experience_year'] ?? 0).'.'.($exp['total_experience_month'] ?? 0);
                $experienceData[] = [
                    'company_name' => $exp['company_name'] ?? null,
                    'designation' => $exp['designation'] ?? null,
                    'current_salary' => (string) $result,
                    'total_experience' => $totalExperience,
                    'is_current_company' => $exp['is_current_company'],
                    'start_date' => $exp['start_date'] ?? null,
                    'end_date' => $exp['end_date'] ?? null,
                ];
            }
            $candidate->experience_details = json_encode($experienceData);
            $lastExp = end($experienceData);
            if ($lastExp) {
                $candidate->current_company = $lastExp['company_name'] ?? null;
                $candidate->current_title = $lastExp['designation'] ?? null;
                $candidate->current_salary = $lastExp['current_salary'] ?? null;
                $candidate->total_experience = $lastExp['total_experience'] ?? null;
            }
        }
        if (! empty($request->education_data)) {
            $educationData = [];
            foreach ($request->education_data as $edu) {
                $educationData[] = [
                    'education_type' => $edu['education_type'] ?? null,
                    'education_name' => $edu['education_name'] ?? null,
                    'education_year' => $edu['education_year'] ?? null,
                    'university' => $edu['university'] ?? null,
                    'start_date' => $edu['start_date'] ?? null,
                    'end_date' => $edu['end_date'] ?? null,
                ];
            }
            $candidate->education_details = json_encode($educationData);
            $lastEdu = end($educationData);
            if ($lastEdu) {
                $candidate->highest_qualification_type = $lastEdu['education_type'] ?? null;
                $candidate->highest_qualification = $lastEdu['education_name'] ?? null;
                $candidate->highest_qualification_year = $lastEdu['education_year'] ?? null;
            }
        }
        $candidate->gender = $request->gender;
        $candidate->marital_status = $request->marital_status;
        $candidate->is_relocate = $request->relocate;
        $candidate->languages = implode(',', $request->language);
        $candidate->communication = $request->communication;
        $candidate->date_of_birth = $request->date_of_birth;
        $candidate->skills = implode(',', $request->skills);
        $candidate->current_location = $request->city ?? '';
        $candidate->country = $request->country ?? '';
        $candidate->state = $request->state ?? '';
        $candidate->city = $request->city ?? '';
        $candidate->address = $request->address;
        $candidate->pin_code = $request->postel_code;
        $candidate->is_active = 1;
        $candidate->source = $request->source;
        if ($request->hasFile('resume')) {
            $filepath = time().'_'.rand().'.pdf';
            Storage::disk('public_uploads')->put('candidate_resume/'.$filepath, file_get_contents($request->file('resume')));
            $base_path = str_replace('src', '', base_path());
            $temppdfpath = $base_path.'/candidate_resume/'.$filepath;
            $convertedpdfpath = convertPdfVersion($temppdfpath);
            if (! empty($convertedpdfpath)) {
                Storage::disk('s3')->put('candidate_resume/'.$filepath, file_get_contents($convertedpdfpath), 'public');
                unlink($convertedpdfpath);
            } else {
                Storage::disk('s3')->put('candidate_resume/'.$filepath, file_get_contents($temppdfpath), 'public');
            }
            unlink($temppdfpath);
            $candidate->resume_file = $filepath;
        }
        $candidate->last_company = $request->last_company;
        $candidate->last_ctc = $request->last_ctc;
        $candidate->resume_parser_json = $request->resume_parser_json;
        $candidate->save();

        return response()->json([
            'status' => true,
            'message' => 'Candidate data saved successfully',
            'data' => $candidate,
        ], 200);
    }

    public function appDegreesAPi(Request $request)
    {
        try {
            $degrees = Degree::get();

            return response()->json([
                'status' => true,
                'message' => 'Degrees retrieved successfully',
                'degrees' => $degrees,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get Degrees ',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function appCountryAPi(Request $request)
    {
        try {
            $countries = Country::get();

            return response()->json([
                'status' => true,
                'message' => 'countries retrieved successfully',
                'degrees' => $countries,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get countries ',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getCscIds(Request $request)
    {
        try {
            $request->validate([
                'country_name' => 'required',
                'state_name' => 'required',
                'city_name' => 'required',
            ]);
            $country = Country::where('name', $request->country_name)->first();
            $state = \DB::table('states')->where('name', $request->state_name)->where('country_id', $country->id ?? 0)->first();
            $city = Cities::where('name', $request->city_name)->where('state_id', $state->id ?? 0)->first();

            return response()->json([
                'status' => true,
                'message' => 'csc ids retrieved successfully',
                'data' => [
                    'country_id' => $country->id ?? null,
                    'state_id' => $state->id ?? null,
                    'city_id' => $city->id ?? null,
                ],
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get csc ids',
                'error' => $th->getMessage(),
            ], 500);
        }
    }

    public function saveCandidateWishlist(Request $request)
    {
        try {
            $request->validate([
                'candidate_id' => 'required|integer',
                'job_id' => 'required|integer',
            ]);
            $existingWishlist = CandidateWishlist::where([
                'candidate_id' => $request->candidate_id,
                'job_id' => $request->job_id,
            ])->first();
            if ($existingWishlist) {
                $existingWishlist->delete();

                return response()->json([
                    'status' => true,
                    'message' => 'Job removed from wishlist successfully',
                ], 200);
            }
            $wishlist = new CandidateWishlist();
            $wishlist->candidate_id = $request->candidate_id;
            $wishlist->job_id = $request->job_id;
            $wishlist->save();

            return response()->json([
                'status' => true,
                'message' => 'Job added to wishlist successfully',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to add job to wishlist',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getCandidateWishlist(Request $request)
    {
        try {
            $candidateId = $this->resolveCandidateIdFromRequest($request);
            if (!$candidateId) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate ID or valid Phone number is required',
                ], 400);
            }

            $perPage = $request->input('per_page', 10);
            $wishlistItems = CandidateWishlist::where('candidate_id', $candidateId)
                ->with('positionDetails')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage)
                ->appends([
                    'candidate_id' => $candidateId,
                    'phone' => $request->phone ?? $request->mobile,
                    'per_page' => $perPage,
                ]);

            foreach ($wishlistItems as $job) {
                $job->is_applied = CandidateResponse::where('job_id', $job->job_id)->where('candidate_id', $candidateId)
                    ->exists() ? true : false;
            }

            return response()->json([
                'status' => true,
                'message' => 'Wishlist retrieved successfully',
                'data' => $wishlistItems->items(),
                'pagination' => [
                    'current_page' => $wishlistItems->currentPage(),
                    'last_page' => $wishlistItems->lastPage(),
                    'per_page' => $wishlistItems->perPage(),
                    'total' => $wishlistItems->total(),
                    'next_page_url' => $wishlistItems->nextPageUrl(),
                    'prev_page_url' => $wishlistItems->previousPageUrl(),
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get wishlist',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getProfileData(Request $request): JsonResponse
    {
        try {
            $candidateId = $this->resolveCandidateIdFromRequest($request);
            if (!$candidateId) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate ID or valid Phone number is required',
                ], 400);
            }

            $candidate = Candidate::find($candidateId);
            if (! $candidate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Candidate not found',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Candidate profile data retrieved successfully',
                'data' => $candidate,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get candidate profile data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function internationalJobsCount(Request $request): JsonResponse
    {
        try {
            $count = Position::where('is_international', 1)->count();

            return response()->json([
                'status' => true,
                'message' => 'International jobs count retrieved successfully',
                'data' => $count,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get international jobs count',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function nationalJobsCount(Request $request): JsonResponse
    {
        try {
            $count = Position::where('is_local', 1)->count();

            return response()->json([
                'status' => true,
                'message' => 'National jobs count retrieved successfully',
                'data' => $count,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get national jobs count',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function jobTypeCount(Request $request): JsonResponse
    {
        try {

            $fresherCount = Position::where('min_year_exp', '=', 0)->count();
            $femaleCount = Position::where('gender', 'female')->count();
            $remoteCount = Position::where('is_active', 1)
                ->where('is_remote_work', 1)->count();

            return response()->json([
                'status' => true,
                'message' => 'Job type counts retrieved successfully',
                'data' => [
                    'fresher' => $fresherCount,
                    'female' => $femaleCount,
                    'remote' => $remoteCount,
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get fresher jobs count',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function appSimilerJobs(Request $request): JsonResponse
    {
        try {
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 10);
            $status = $request->get('status', 'active');
            $candidateId = $request->get('candidate_id');
            $query = \DB::table('positions')->where('position_name', 'LIKE', "%{$request->position_name}%")->where('is_active', 1);
            $total = $query->count();
            $positions = $query->skip(($page - 1) * $limit)
                ->take($limit)
                ->orderBy('created_at', 'desc')
                ->get();
            foreach ($positions as $job) {
                $job->is_applied = CandidateResponse::where('job_id', $job->id)
                    ->where('candidate_id', $candidateId)
                    ->exists() ? true : false;
                $job->is_wishlisted = CandidateWishlist::where('job_id', $job->id)
                    ->where('candidate_id', $candidateId)
                    ->exists() ? true : false;
            }
            $data = [
                'similer_jobs' => $positions,
                'pagination' => [
                    'current_page' => (int) $page,
                    'per_page' => (int) $limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit),
                ],
            ];

            return $this->successResponse($data, 'Similer Jobs retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get position list', $e->getMessage());
        }
    }

    public function blueCollarJobs(Request $request): JsonResponse
    {
        try {
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 10);
            $status = $request->get('status', 'active');
            $candidateId = $request->get('candidate_id');
            $client = Client::where('sub_type', 'temp')->get()->pluck('id')->toArray();
            $query = \DB::table('positions')->whereIn('client_id', $client)->where('is_active', 1);
            $total = $query->count();
            $positions = $query->skip(($page - 1) * $limit)
                ->take($limit)
                ->orderBy('created_at', 'desc')
                ->get();
            foreach ($positions as $job) {
                $job->is_applied = CandidateResponse::where('job_id', $job->id)
                    ->where('candidate_id', $candidateId)
                    ->exists() ? true : false;
                $job->is_wishlisted = CandidateWishlist::where('job_id', $job->id)
                    ->where('candidate_id', $candidateId)
                    ->exists() ? true : false;
            }
            $data = [
                'blue_collar_jobs' => $positions,
                'pagination' => [
                    'current_page' => (int) $page,
                    'per_page' => (int) $limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit),
                ],
            ];

            return $this->successResponse($data, 'Blue Collar Jobs retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get blue collar jobs list', $e->getMessage());
        }
    }

    public function whiteCollarJobs(Request $request): JsonResponse
    {
        try {
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 10);
            $status = $request->get('status', 'active');
            $candidateId = $request->get('candidate_id');
            $client = Client::whereIn('sub_type', ['one-time', 'IT'])->get()->pluck('id')->toArray();
            $query = \DB::table('positions')->whereIn('client_id', $client)->where('is_active', 1);
            $total = $query->count();
            $positions = $query->skip(($page - 1) * $limit)
                ->take($limit)
                ->orderBy('created_at', 'desc')
                ->get();
            foreach ($positions as $job) {
                $job->is_applied = CandidateResponse::where('job_id', $job->id)
                    ->where('candidate_id', $candidateId)
                    ->exists() ? true : false;
                $job->is_wishlisted = CandidateWishlist::where('job_id', $job->id)
                    ->where('candidate_id', $candidateId)
                    ->exists() ? true : false;
            }
            $data = [
                'white_collar_jobs' => $positions,
                'pagination' => [
                    'current_page' => (int) $page,
                    'per_page' => (int) $limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit),
                ],
            ];

            return $this->successResponse($data, 'White Collar Jobs retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get white collar jobs list', $e->getMessage());
        }
    }

    public function savePayment(Request $request)
    {
        DB::beginTransaction();

        try {
            do {
                $orderId = mt_rand(10000, 99999);
            } while (Payment::where('order_id', $orderId)->exists());

            $payment = Payment::create([
                'user_id' => $request->user_id,
                'amount' => $request->amount,
                'status' => $request->status,
                'plan' => $request->plan,
                'transaction_id' => $request->transaction_id,
                'order_id' => $orderId,
                'response' => json_encode($request->response),
                'payment_from' => $request->payment_from,
            ]);

            if ($request->status == 'success') {
                $validFrom = Carbon::now();

                if ($request->plan == 'one_month') {
                    $validTill = $validFrom->copy()->addMonth();
                } elseif ($request->plan == 'three_month') {
                    $validTill = $validFrom->copy()->addMonths(3);
                } elseif ($request->plan == 'six_month') {
                    $validTill = $validFrom->copy()->addMonths(6);
                } elseif ($request->plan == 'one_year') {
                    $validTill = $validFrom->copy()->addYear();
                } else {
                    throw new \Exception('Invalid plan type');
                }

                UserLogin::where('id', $request->user_id)
                    ->update([
                        'plan_type' => $request->plan,
                        'valid_from' => $validFrom,
                        'valid_till' => $validTill,
                    ]);
            }
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Payment saved successfully',
                'order_id' => $orderId,
                'data' => $payment,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Error saving payment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function sendResponse($result, $message)
    {
        // return $result;
        $response = [
            'status' => true,
            'data' => $result,
            'message' => $message,
        ];

        return response()->json($response, 200);
    }

    public function getAppVersion()
    {
        $app_version = '1.0.7';
        // $app_version = AppVersion::orderBy('id','desc')->first();
        if (! empty($app_version)) {
            $message = 'App Version Details';

            return $this->sendResponse($app_version, $message);
        } else {
            $message = 'Data not found';

            return $this->sendError($message);
        }
    }

    public function getCandidatesByIds(Request $request)
    {
        $candidateIds = $request->candidate_id;
        if (empty($candidateIds) || ! is_array($candidateIds)) {
            return response()->json([
                'status' => false,
                'message' => 'candidate_id must be an array',
            ], 400);
        }
        $candidates = Candidate::whereIn('id', $candidateIds)->get();

        return response()->json([
            'status' => true,
            'data' => $candidates,
        ]);
    }

    public function getJobsByIds(Request $request)
    {
        $jobIds = $request->job_id;
        if (empty($jobIds) || ! is_array($jobIds)) {
            return response()->json([
                'status' => false,
                'message' => 'job_id must be an array',
            ], 400);
        }
        $jobs = Position::whereIn('id', $jobIds)->get();

        return response()->json([
            'status' => true,
            'data' => $jobs,
        ]);
    }

    public function getSubscriptionDetails(Request $request)
    {
        try {
            $request->validate([
                'user_id' => 'required|integer',
            ]);
            $subscription = UserLogin::where('id', $request->user_id)->select('plan_type', 'valid_from', 'valid_till')->first();
            if (! $subscription) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Subscription details retrieved successfully',
                'data' => $subscription,
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get subscription details',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function saveAppResumeDetails(Request $request)
    {
        if ($request) {
            $userId = $request->user_id;
            $data = $request->resume_data;
            $loggedInUser = UserLogin::find($userId);
            $loggedInUserData = UserLogin::where(['id' => $loggedInUser->id])->first();
            $loggedInUserData->resume_data = json_encode($data);
            $loggedInUserData->user_data = json_encode($data);
            $loggedInUserData->save();

            return response()->json(['message' => 'save data'], 200);
        } else {
            return response()->json(['message' => 'Null data'], 500);
        }
    }

    public function getAppResumeDetails(Request $request)
    {
        if ($request) {
            $userId = $request->user_id;
            $loggedInUserData = UserLogin::where(['id' => $userId])->first();

            return response()->json([
                'status' => true,
                'message' => 'Resume details retrieved successfully',
                'data' => json_decode($loggedInUserData ?? '{}'),
            ], 200);
        } else {
            return response()->json(['message' => 'Null data'], 500);
        }
    }

    public function aiPrescreeningResult(Request $request)
    {
        // $request->validate([
        //     'prescreening_id' => 'required|exists:ai_prescreenings,id',
        //     'response' => 'nullable',
        //     'score' => 'nullable|numeric',
        //     'status' => 'required'
        // ]);

        $data = AiPrescreening::find($request->prescreening_id);

        if (! $data) {
            return response()->json([
                'status' => false,
                'message' => 'Record not found',
            ], 404);
        }

        $data->update([
            'response' => $request->response,
            'score' => $request->score,
            'status' => $request->status,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Updated successfully',
            'data' => $data,
        ]);
    }

    public function aiTestUpdate(Request $request)
    {
        $data = DB::table('ai_test')
            ->where('candidate_id', $request->candidate_id)
            ->where('position_id', $request->position_id)
            ->first();

        if (! $data) {
            return response()->json([
                [
                    'status' => false,
                    'message' => 'Record not found',
                ],
            ]);
        }

        DB::table('ai_test')
            ->where('candidate_id', $request->candidate_id)
            ->where('position_id', $request->position_id)
            ->update([
                'response' => $request->response ?? $data->response,
                'score' => $request->score ?? $data->score,
                'status' => $request->status ?? $data->status,
            ]);

        $updatedData = DB::table('ai_test')
            ->where('candidate_id', $request->candidate_id)
            ->where('position_id', $request->position_id)
            ->first();

        return response()->json([
            (array) $updatedData,
        ]);
    }

    public function saveLinkedinJobAppliedCandidate(Request $request)
    {
        try {

            $request->validate([
                'name' => 'required_without:resume',
                'email' => 'required_without:resume|email',
                'number' => 'required_without:resume',
                'job_title' => 'required_without:resume',
                'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            ]);

            $candidate = new Candidate();
            $resumeJson = null;
            $parsedData = [];
            // ==============================
            // Resume Upload + Resume Parsing
            // ==============================
            if ($request->hasFile('resume')) {
                $file = $request->file('resume');
                $extension = $file->getClientOriginalExtension();
                $filepath = time().'_'.rand(1000, 9999).'.'.$extension;
                // Save locally temporarily
                $tempPath = storage_path('app/temp/'.$filepath);

                if (! file_exists(storage_path('app/temp'))) {
                    mkdir(storage_path('app/temp'), 0777, true);
                }

                file_put_contents($tempPath, file_get_contents($file));

                // Upload to S3
                Storage::disk('s3')->put(
                    'candidate_resume/'.$filepath,
                    file_get_contents($tempPath),
                    'public'
                );

                // ==============================
                // Resume Parser API Call
                // ==============================
                $response = Http::withHeaders([
                    'x-api-key' => '1b2c3d4e-5f6a-7b8c-9d0e-1f2a3b4c5d6e',
                ])->attach(
                    'resumes',
                    file_get_contents($tempPath),
                    $filepath
                )->post('https://astro-buddy.in/parser/api/v1/autofill');

                // Delete temp file
                if (file_exists($tempPath)) {
                    unlink($tempPath);
                }

                $apiResponse = $response->json();

                $parsedData = $apiResponse['data']['successes'][0]['form_data'] ?? [];

                $resumeJson = json_encode($parsedData);

                $candidate->resume_file = $filepath;
            }

            // ==============================
            // Candidate Basic Details
            // ==============================

            $candidate->name = $request->name;

            $contact = $parsedData['contact'] ?? $request->number;

            $contact = preg_replace('/^(\+?0*91|\+1)[-\s]*/i', '', $contact);
            $contact = preg_replace('/\D+/', '', $contact);

            $candidate->mobile = $contact;

            $candidate->email = $parsedData['email'] ?? $request->email;

            // Current Company
            if (! empty($parsedData['experience_details'])) {

                $lastExperience = end($parsedData['experience_details']);

                $candidate->current_company =
                    $lastExperience['company_name'] ?? 'N/A';

                $candidate->current_title =
                    $lastExperience['role'] ?? 'N/A';

            } else {

                $candidate->current_company = $request->company ?? 'N/A';
                $candidate->current_title = $request->designation ?? 'N/A';
            }

            $location = $parsedData['location'] ?? null;

            if (is_array($location)) {
                $candidate->address = implode(', ', array_filter($location));
            } else {
                $candidate->address = $location ?? $request->address ?? 'N/A';
            }

            // Qualification
            if (! empty($parsedData['education'][0])) {

                $candidate->highest_qualification =
                    $parsedData['education'][0]['education_type'] ?? 'N/A';

            } else {

                $candidate->highest_qualification =
                    $request->education ?? 'N/A';
            }

            // Languages
            if (! empty($parsedData['languages'])) {

                if (is_array($parsedData['languages'])) {

                    $languages = array_map(function ($lang) {
                        return is_array($lang)
                            ? json_encode($lang)
                            : $lang;
                    }, $parsedData['languages']);

                    $candidate->languages = implode(',', $languages);

                } else {

                    $candidate->languages = $parsedData['languages'];
                }
            }

            // Skills
            if (! empty($parsedData['skills'])) {

                if (is_array($parsedData['skills'])) {

                    $skills = array_map(function ($skill) {
                        return is_array($skill)
                            ? json_encode($skill)
                            : $skill;
                    }, $parsedData['skills']);

                    $candidate->skills = implode(',', $skills);

                } else {

                    $candidate->skills = $parsedData['skills'];
                }
            }

            // Resume JSON
            $candidate->resume_parser_json = $resumeJson;

            $candidate->save();

            // ==============================
            // Similarity / Resume Matching
            // ==============================

            $similarityScore = null;

            if (! empty($candidate->resume_parser_json)) {
                $resumeJsonArray = json_decode(
                    $candidate->resume_parser_json,
                    true
                );
            } else {
                $resumeJsonArray = $this->buildResumeJsonFromCandidate($candidate);
            }

            $candidateResponse = new LinkedinJobsResponse();
            $candidateResponse->job_title = $request->job_title ?? 'N/A';
            $candidateResponse->publish_to = 'linkedin';
            $candidateResponse->user_name = $request->name ?? $candidate->name;
            $candidateResponse->user_email = $request->email ?? $candidate->email;
            $candidateResponse->user_mobile = $request->number ?? $candidate->mobile;
            $candidateResponse->resume = $candidate->resume_file;
            $candidateResponse->candidate_id = $candidate->id;
            $candidateResponse->save();

            return response()->json([
                'status' => true,
                'message' => 'LinkedIn applied candidate saved successfully',
                'data' => $candidate,
                'parsed_data' => $parsedData,
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => false,
                'message' => 'Failed to save LinkedIn applied candidate',
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    private function buildResumeJsonFromCandidate(Candidate $candidate)
    {
        return [
            'full_name' => $candidate->name,
            'contact' => $candidate->mobile,
            'email' => $candidate->email,
            'experience' => $candidate->experience,
            'industry' => $candidate->industry,
            'skills' => $candidate->skills ? explode(',', $candidate->skills) : [],
            'experience_details' => [
                [
                    'company_name' => $candidate->current_company,
                    'role' => $candidate->current_title,
                    'industry' => $candidate->industry,
                ],
            ],
            'education' => [
                [
                    'education_type' => $candidate->highest_qualification_type,
                    'education_name' => $candidate->highest_qualification,
                    'education_year' => $candidate->highest_qualification_year,
                ],
            ],
            'location' => [
                'country' => $candidate->country,
                'state' => $candidate->state,
                'city' => $candidate->city,
                'postal_code' => $candidate->pin_code,
                'address' => $candidate->address,
            ],
        ];
    }

    private function buildJdJsonFromPosition(Position $position)
    {
        return [
            'job_title' => $position->position_name,
            'industry' => $position->industry,
            'skills' => $position->skill_set ? json_decode($position->skill_set, true) : [],
            'experience' => ($position->min_year_exp ?? 0).'-'.($position->max_year_exp ?? 0).' years',
            'education' => [
                [
                    'education_type' => $position->edu_qualification,
                    'education_name' => $position->specification,
                ],
            ],
            'location' => [
                'country' => $position->countries,
                'state' => $position->states,
                'city' => $position->city,
                'postal_code' => $position->postal_code,
            ],
            'job_description' => strip_tags($position->job_description),
            'gender' => $position->gender,
        ];
    }

    public function getCandidateDetails(Request $request): JsonResponse
    {
        try {
            $candidateId = $request->input('candidate_id');
            if (empty($candidateId)) {
                return response()->json([
                    'status' => false,
                    'success' => false,
                    'message' => 'candidate_id is required',
                ], 400);
            }
            $candidate = Candidate::find($candidateId);
            if (! $candidate) {
                return response()->json([
                    'status' => false,
                    'success' => false,
                    'message' => 'Candidate not found',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'success' => true,
                'message' => 'Candidate details retrieved successfully',
                'data' => $candidate,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'success' => false,
                'message' => 'Failed to get candidate details',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getPositionDetails(Request $request): JsonResponse
    {
        try {
            $positionId = $request->input('position_id');
            if (empty($positionId)) {
                return response()->json([
                    'status' => false,
                    'success' => false,
                    'message' => 'position_id is required',
                ], 400);
            }
            $position = Position::find($positionId);
            if (! $position) {
                return response()->json([
                    'status' => false,
                    'success' => false,
                    'message' => 'Position not found',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'success' => true,
                'message' => 'Position details retrieved successfully',
                'data' => $position,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'success' => false,
                'message' => 'Failed to get position details',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function saveCandidateTracking(Request $request)
    {
        try {
            $request->validate([
                'pipeline_id' => 'required|integer|exists:pipelines,id',
                'location_tracking' => 'required',
            ]);

            $pipeline = Pipeline::find($request->pipeline_id);
            if (! $pipeline) {
                return response()->json([
                    'status' => false,
                    'message' => 'Pipeline not found',
                ], 404);
            }

            $locationTracking = $request->location_tracking;
            if (is_array($locationTracking) || is_object($locationTracking)) {
                $locationTracking = json_encode($locationTracking);
            }

            $pipeline->location_tracking = $locationTracking;
            $pipeline->save();

            return response()->json([
                'status' => true,
                'message' => 'Candidate tracking saved successfully',
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to save tracking data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
