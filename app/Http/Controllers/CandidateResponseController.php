<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CandidateResponse;
use App\Models\Candidate;
use Illuminate\Support\Facades\Auth;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\Industry;
use App\Models\User;
use App\Models\Source;
use App\Models\Degree;
use App\Models\Language;
use App\Models\Country;
use App\Models\Cities;
use App\Models\State;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Mail\CandidateAppliedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Exception;

class CandidateResponseController extends Controller
{

    public function allResponses($id, $portal, $data)
    {
        $currentUser = Auth::user()->id;
        $currentUser = User::find($currentUser);
        $childUsers = $currentUser->descendantIds();
        array_unshift($childUsers, $currentUser->id);
        $positionsId = Position::whereIn('created_by', $childUsers)->where('is_active', 1)->pluck('id')->toArray();
        $currentUser = Auth::user()->role;

        $sources = CandidateResponse::select('publish_to')
            ->whereNotNull('publish_to')
            ->where('publish_to', '!=', '')
            ->distinct()
            ->pluck('publish_to')
            ->toArray();
        if ($data != "response") {
            parse_str($data, $queryParameters);
            $fromDate = $queryParameters['fromDate'];;
            $toDate = $queryParameters['toDate'];
            $minExp = $queryParameters['minExp'];
            $maxExp = $queryParameters['maxExp'];
            $Min_Current_CTC = $queryParameters['minCtc'];
            $Max_Current_CTC = $queryParameters['maxCtc'];
            $min_Expected_Salary = $queryParameters['minExpectedCtc'];
            $max_Expected_Salary = $queryParameters['maxExpectedCtc'];
            $source = $queryParameters['source'] ?? null;
            $candidates = CandidateResponse::with('candidate')
                ->whereIn('job_id', $positionsId);

            if (!empty($source)) {
                $candidates = $candidates->where('publish_to', $source);
            }

            $candidates = $candidates->where(function ($q1) use ($fromDate, $toDate, $minExp, $maxExp, $Min_Current_CTC, $Max_Current_CTC, $min_Expected_Salary, $max_Expected_Salary) {
                $q1->where(function ($query) use ($fromDate, $toDate) {
                    $query->where('created_at', '>=', $fromDate)
                        ->orWhere('created_at', '<=', $toDate);
                })
                    ->orWhereHas('candidate', function ($query) use ($minExp, $maxExp) {
                        $query->where('total_experience', '>=', $minExp)
                            ->orWhere('total_experience', '<=', $maxExp);
                    })
                    ->orWhereHas('candidate', function ($query) use ($Min_Current_CTC, $Max_Current_CTC) {
                        $query->where('current_salary', '>=', $Min_Current_CTC)
                            ->orWhere('current_salary', '<=', $Max_Current_CTC);
                    })
                    ->orWhereHas('candidate', function ($query) use ($min_Expected_Salary, $max_Expected_Salary) {
                        $query->where('expected_salary', '>=', $min_Expected_Salary)
                            ->orWhere('expected_salary', '<=', $max_Expected_Salary);
                    });
            })
                ->orderBy('id', 'DESC')
                ->paginate(10);

            $candidates->each(function ($candidate) {});
            if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
                return view('partner.pages.candidate.candidate_response_data', compact('candidates', 'currentUser'));
            }
            return view('pages.candidate.candidate_response_data', compact('candidates', 'currentUser'));
        }

        if ($portal == "all" && $id == 0) {
            $candidates = CandidateResponse::with('candidate')->whereIn('job_id', $positionsId)->orderBy('id', 'DESC')->paginate(10);
            $candidateCount = CandidateResponse::with('candidate')->whereIn('job_id', $positionsId)->orderBy('id', 'DESC')->count();

            $candidates->each(function ($candidate) {});
        } else if (!empty($id) && $portal == 'all') {
            $candidates = CandidateResponse::with('candidate')->where('job_id', $id)->orderBy('id', 'DESC')->paginate(10);

            $candidateCount = CandidateResponse::with('candidate')->where('job_id', $id)->orderBy('id', 'DESC')->count();
            $candidates->each(function ($candidate) {});
        } else if (!empty($portal) && $id == 0) {
            $candidates = CandidateResponse::with('candidate')->whereIn('job_id', $positionsId)->where('publish_to', $portal)->orderBy('id', 'DESC')->paginate(30);
            $candidateCount = CandidateResponse::with('candidate')->whereIn('job_id', $positionsId)->where('publish_to', $portal)->orderBy('id', 'DESC')->count();
            $candidates->each(function ($candidate) {
                if ($candidate->publish_to) {
                }
            });
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.candidate.candidate_response', compact('candidates', 'currentUser', 'candidateCount', 'sources'));
        }

        return view('pages.candidate.candidate_response', compact('candidates', 'currentUser', 'candidateCount', 'sources'));
    }

    public function appliedCandidate($jobId, $portalName)
    {
        if (!Auth::check()) {
            abort(404);
        }

        $sources    = Source::get();
        $degrees    = Degree::get();
        $languages  = Language::get();
        $industries = Industry::get();
        $countries  = Country::get();
        $cities     = Cities::get();

        $position = Position::where('id', $jobId)->first();

        if (!$position) {
            abort(404);
        }

        $user     = User::where('id', $position->created_by)->first();
        $category = $user->software_category ?? "onrole";

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view(
                'partner.pages.candidate.applied_candidate',
                compact(
                    'jobId',
                    'portalName',
                    'sources',
                    'degrees',
                    'languages',
                    'industries',
                    'countries',
                    'cities',
                    'position',
                    'category'
                )
            );
        }

        return view(
            'pages.candidate.applied_candidate',
            compact(
                'jobId',
                'portalName',
                'sources',
                'degrees',
                'languages',
                'industries',
                'countries',
                'cities',
                'position',
                'category'
            )
        );
    }

    public function appliedCandidate_old($jobId, $portalName)
    {

        $sources = Source::get();
        $degrees = Degree::get();
        $languages = Language::get();
        $industries = Industry::get();
        $countries = Country::get();
        $cities = Cities::get();
        $position = Position::where('id', $jobId)->first();
        $user = User::where('id', $position->created_by)->first();
        $category = $user->software_category ?? "onrole";

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.candidate.applied_candidate', compact('jobId', 'portalName', 'sources', 'degrees', 'languages', 'industries', 'countries', 'cities', 'position', 'category'));
        }

        return view('pages.candidate.applied_candidate', compact('jobId', 'portalName', 'sources', 'degrees', 'languages', 'industries', 'countries', 'cities', 'position', 'category'));
    }

    public function candidateFromPortal(Request $request)
    {
        // return $request->all();
        $request->validate([
            "name" => 'required',
            "contact" => 'required',
            "email" => 'required',
        ]);
        $job = Position::find($request->job_id);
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
        $totalExperience = $experienceYear . '.' . $experienceMonth;
        $candidate->total_experience = $totalExperience;
        //*********************************************//
        $candidate->date_of_birth = $request->date_of_birth;
        $candidate->is_relocate = $request->relocate;
        $candidate->salary_type = $request->salary_type;

        //current salary save prosess //
        $currentSalaryInLakh = (int)$request->current_salary_lakh;
        $currentSalaryInThousand = (int)$request->current_salary_thousand;
        $result = $currentSalaryInLakh + $currentSalaryInThousand;
        $result = (string)$result;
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
            $filepath = time() . '_' . rand() . '.pdf';
            Storage::disk('s3')->put('candidate_resume/' . $filepath, file_get_contents($request->file('resume')), 'public');
            $candidate->resume_file = $filepath;
        }
        //-----------------------------------------//
        $candidate->last_company = $request->last_company;
        $candidate->last_ctc = $request->last_ctc;
        $candidate->pan_card = $request->pan;
        $candidate->aadhar_card = $request->aadhar;
        $candidate->resume_parser_json = $request->json_row;
        $candidate->save();
        //% Api
        $similarityScore = null;

        if (!empty($candidate->resume_parser_json)) {
            $resumeJson = json_decode($candidate->resume_parser_json, true);
        } else {
            $resumeJson = $this->buildResumeJsonFromCandidate($candidate);
        }
        if (!empty($job->jd_json)) {
            $jdJson = json_decode($job->jd_json, true);
        } else {
            $jdJson = $this->buildJdJsonFromPosition($job);
        }
        $response = Http::withHeaders([
            'x-api-key' => '1b2c3d4e-5f6a-7b8c-9d0e-1f2a3b4c5d6e',
            'accept' => 'application/json',
            'Content-Type' => 'application/json'
        ])->post(
            'https://astro-buddy.in/parser/api/v1/jdresume/compareResumesJSON',
            [
                "jd" => $jdJson,
                "resumes" => [$resumeJson]
            ]
        );
        if ($response->successful()) {
            $json = $response->json();
            $similarityScore = $json['data'][1]['similarity_score'] ?? null;
        }
        $candidateResponse = new CandidateResponse();
        $candidateResponse->job_id = $request->job_id;
        $candidateResponse->publish_to = $request->portal_name;
        $candidateResponse->user_name = $request->name;
        $candidateResponse->user_email = $request->email;
        $candidateResponse->user_mobile = $request->contact;
        $candidateResponse->resume = $candidate->resume_file;
        $candidateResponse->candidate_id = $candidate->id;
        $candidateResponse->software_category = $request->category;
        $candidateResponse->matching_percentage = $similarityScore;
        $candidateResponse->save();
        try {

            $recruiterEmail = $job->person_email ?? "hr@white-force.com";
            // Mail::to($recruiterEmail)->send(new CandidateAppliedMail($candidate, $job));
            $companyLogo = 'https://white-force.com/assets/worldcup/images/white-forcelogo.png';
            $companyName = 'WhiteForce';
            $jobUrl = 'https://white-force.com/plus/all_responses/0/all/response';
            Mail::to($recruiterEmail)->send(new CandidateAppliedMail($candidate, $job, $companyLogo, $companyName, $jobUrl));
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to send application email',
                'error' => $e->getMessage(),
            ], 500);
        }
        return back()->with('success', "Job Applied successfully");
    }

    public function getresponseshine()
    {
        $shines = DB::table('new_shine_job_ids')->orderBy('id', 'desc')->limit(100)->get();
        foreach ($shines as $keys => $x) {
            if (is_numeric($x->job_id)) {

                $shine_job_id = $x->job_id;
                $job_id = $shine_job_id;
                $ch = curl_init();
                $url = "https://white-force.com/plus/all_responses/0/all/response";
                $username = 'HSO';
                $password = 'Force@1234';

                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
                curl_setopt($ch, CURLOPT_HEADER, FALSE);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                    "Content-Type: application/json",
                    "Authorization: Basic " . base64_encode("$username:$password")
                ));

                $responses_json = curl_exec($ch);
                curl_close($ch);
                $responses_shine = json_decode($responses_json);

                if (!isset($responses_shine->details)) {
                    if (!empty($responses_shine) && $responses_shine->count > 0) {
                        foreach ($responses_shine->results as $key => $value) {
                            $candidate = Candidate::where(['email' => $value->email,])->first();
                            $candidate = isset($candidate) ? $candidate : new Candidate();
                            $candidate->name = $value->name;
                            $candidate->mobile = $value->phone;
                            $candidate->email = $value->email;
                            $candidate->current_company = $value->company;
                            $candidate->current_location = $value->location;
                            $candidate->total_experience = $value->total_work_experience;
                            $candidate->industry = $value->industry;
                            $candidate->current_title = $value->title ?? "";
                            $candidate->current_salary = $value->salary;
                            // if ($value->dob != "NA") {
                            //     $candidate->date_of_birth = $value->dob ?? "";
                            // }
                            $skills = [];
                            if (isset($value->skills)) {
                                if (is_string($value->skills)) {
                                    $skills = explode(",", $value->skills);
                                } elseif (is_array($value->skills)) {
                                    $skills = $value->skills;
                                }
                            }
                            $candidate->skills = implode(",", $skills);
                            $preferred_locations = isset($value->preferred_locations) ? $value->preferred_locations : [];
                            $candidate->preferred_location = implode(",", array_slice($preferred_locations, 0, 6));
                            $candidate->notice_period = isset($value->notice_period) ? $value->notice_period : null;
                            $candidate->highest_qualification = isset($value->highest_edulevel) ? $value->highest_edulevel : null;
                            $candidate->highest_qualification_type = isset($value->highest_edufield) ? $value->highest_edufield : null;
                            $candidate->save();
                            $Response_candidates = CandidateResponse::where(['job_id' => $x->position_id,])->first();
                            $Response_candidates = isset($Response_candidates) ? $Response_candidates : new CandidateResponse();
                            $Response_candidates->job_id = $x->position_id ? $x->position_id : 0;
                            $Response_candidates->publish_to = 'shine';
                            $Response_candidates->user_name = $value->name;
                            $Response_candidates->user_email = $value->email;
                            $Response_candidates->user_mobile = $value->phone;
                            $category = Position::find($x->position_id);
                            $Response_candidates->software_category = $category->software_category;
                            $Response_candidates->candidate_id = $candidate->id;
                            $Response_candidates->save();
                        }
                    }
                } else {
                    echo "job does not exists";
                }
            }
        }
    }

    public function getCandidateCount(Request $request)
    {
        try {
            $clients = Client::orderBy('id', 'DESC')->where('is_added_by_bd', 1)->where('bd_id', $request->id)->pluck('id', 'name')->toArray();
            $clientsCount = [];
            foreach ($clients as $key => $client) {
                $positions = Position::where('client_id', $client)->pluck('id')->toArray();
                $count = 0;
                foreach ($positions as $position) {
                    $count += Pipeline::where('position_id', $position)->count();
                }
                $clientsCount[$key] = $count;
            }
            return response()->json(['success' => $clientsCount], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function appliedCandidateList()
    {
        $currentUser = Auth::user()->id;
        $currentUser = User::find($currentUser);
        $childUsers = $currentUser->descendantIds();
        array_unshift($childUsers, $currentUser->id);
        $positionsId = Position::whereIn('created_by', $childUsers)->where('is_active', 1)->pluck('id')->toArray();
        $currentUser = Auth::user()->role;
        $candidates = CandidateResponse::with('candidate')->whereIn('job_id', $positionsId)->orderBy('id', 'DESC')->paginate(10);
        $candidateCount = CandidateResponse::with('candidate')->whereIn('job_id', $positionsId)->count();

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.applied_candidate_list', compact('candidates', 'currentUser', 'candidateCount'));
        }

        return view('pages.candidate.applied_candidate_list', compact('candidates', 'currentUser', 'candidateCount'));
    }

    private function buildResumeJsonFromCandidate(Candidate $candidate)
    {
        return [
            "full_name" => $candidate->name,
            "contact" => $candidate->mobile,
            "email" => $candidate->email,
            "experience" => $candidate->experience,
            "industry" => $candidate->industry,
            "skills" => $candidate->skills ? explode(',', $candidate->skills) : [],
            "experience_details" => [
                [
                    "company_name" => $candidate->current_company,
                    "role" => $candidate->current_title,
                    "industry" => $candidate->industry,
                ]
            ],
            "education" => [
                [
                    "education_type" => $candidate->highest_qualification_type,
                    "education_name" => $candidate->highest_qualification,
                    "education_year" => $candidate->highest_qualification_year,
                ]
            ],
            "location" => [
                "country" => $candidate->country,
                "state" => $candidate->state,
                "city" => $candidate->city,
                "postal_code" => $candidate->pin_code,
                "address" => $candidate->address,
            ]
        ];
    }
    private function buildJdJsonFromPosition(Position $position)
    {
        return [
            "job_title" => $position->position_name,
            "industry" => $position->industry,
            "skills" => $position->skill_set ? json_decode($position->skill_set, true) : [],
            "experience" => ($position->min_year_exp ?? 0) . "-" . ($position->max_year_exp ?? 0) . " years",
            "education" => [
                [
                    "education_type" => $position->edu_qualification,
                    "education_name" => $position->specification,
                ]
            ],
            "location" => [
                "country" => $position->countries,
                "state" => $position->states,
                "city" => $position->city,
                "postal_code" => $position->postal_code,
            ],
            "job_description" => strip_tags($position->job_description),
            "gender" => $position->gender,
        ];
    }
    public function linkedinAppliedCandidates()
    {
        $candidates = \App\Models\LinkedinJobsResponse::with('candidate.createdBy')
            ->orderBy('id', 'DESC')
            ->paginate(20);

        return view('pages.candidate.linkedin_applied_candidate', compact('candidates'));
    }
}
