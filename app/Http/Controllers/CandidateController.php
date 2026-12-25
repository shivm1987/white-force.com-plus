<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\Sendhappybirthday;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\Industry;
use App\Models\User;
use App\Models\Source;
use App\Models\Degree;
use App\Models\Language;
use App\Models\Candidate;
use App\Models\Country;
use App\Models\Cities;
use App\Models\State;
use App\Models\History;
use App\Models\TempBulkParsedResume;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Hr;
use App\Jobs\CandidateMailJob;
use App\Models\Target;
use App\Imports\QuickerCandidateImport;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\EmailAttachmentSyncRequest;
use App\Models\InterviewQuestions;
use DB;
use Illuminate\Support\Facades\Validator;

use App\Models\NewImportCandidate;
use App\Imports\NewCandidateImport;
use App\Exports\NewCandidateExport;

use App\Models\FranchiseAllocation;


class CandidateController extends Controller
{

    function test()
    {
        $data = (object) Auth::user()->getTargetThisQuarter();
        return $target = Target::selectRaw('YEAR(created_at) AS year, QUARTER(created_at) AS quarter,  SUM(month_target) AS month_total, SUM(complete) AS complete_total, (SUM(month_target) - SUM(complete)) AS quarterly_left')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('year', 'quarter')
            ->where('user_id', 27)
            ->first();
    }

    public function download($path)
    {
        $disk = 's3';
        $filePath = base64_decode($path);
        return Storage::disk($disk)->download($filePath);
    }

    public function index(Request $request)
    {
        $authUser = Auth::user();
        $userId = $authUser->id;
        $isAdmin = ($authUser->role === 'admin');
        $isPartner = ($authUser->software_category === 'partner');

        if ($isAdmin) {
            $candidates = Candidate::with('createdBy')->where('is_active', 1);
        } elseif ($isPartner) {
            $allCandidateIds = DB::table('franchise_allocations')
                ->where('user_id', $userId)
                ->where('data_type', 'candidate')
                ->orderByDesc('data_id')
                ->limit(500)
                ->pluck('data_id')
                ->toArray();

            $candidates = Candidate::with('createdBy')
                ->where(function ($q) use ($allCandidateIds, $userId) {
                    $q->whereIn('id', $allCandidateIds)->orWhere('created_by', $userId);
                })->where('is_active', 1);
        } else {
            $user = User::find($userId);
            $childUserIds = $user->descendantIds();
            array_unshift($childUserIds, $userId);

            $candidates = Candidate::with('createdBy')
                ->whereIn('created_by', $childUserIds)
                ->where('is_active', 1)
                ->where('software_category', $authUser->software_category);
        }

        // Sync filter
        if (!empty($request->sync_request_id)) {
            $syncRequest = EmailAttachmentSyncRequest::select('candidate_ids')->find($request->sync_request_id);
            if ($syncRequest) {
                $ids = explode(',', $syncRequest->candidate_ids);
                $candidates->whereIn('id', $ids);
            }
        }

        // Filter Optimizations
        if (!empty($request->name)) {
            $candidates->where('name', 'LIKE', $request->name . '%');
        }

        if (!empty($request->name)) {
            $candidates->where('name', 'LIKE', $request->name . '%');
        }

        if (!empty($request->email)) {
            $candidates->where('email', 'LIKE', $request->email . '%');
        }

        if (!empty($request->designation)) {
            $candidates->where('current_title', 'LIKE', $request->designation . '%');
        }

        if (!empty($request->mobileNumber)) {
            $candidates->where('mobile', 'LIKE', $request->mobileNumber . '%');
        }

        if (!empty($request->added_from)) {
            $candidates->where('added_from', 'extension')->orWhere('created_by', Auth::id());
        }

        if (!empty($request->source)) {
            $candidates->where('source', $request->source);
        }

        // Added date range (created_at is IST wall-clock); invalid dates are ignored
        $fromDate = $this->validDate($request->from_date);
        $toDate = $this->validDate($request->to_date);
        if ($fromDate && $toDate && $fromDate > $toDate) {
            [$fromDate, $toDate] = [$toDate, $fromDate];
        }
        if ($fromDate) {
            $candidates->where('created_at', '>=', $fromDate . ' 00:00:00');
        }
        if ($toDate) {
            $candidates->where('created_at', '<=', $toDate . ' 23:59:59');
        }

        // Filter-based count calculation (cached for 5 mins to prevent heavy repeated scans)
        $isFiltered = !empty($request->name) || !empty($request->email) || !empty($request->designation) || !empty($request->mobileNumber) || !empty($request->added_from) || !empty($request->source) || !empty($request->sync_request_id) || $fromDate || $toDate;
        if ($isFiltered) {
            $cacheKey = 'cand_filtered_cnt_' . md5(json_encode([
                'admin' => $isAdmin,
                'uid' => $isAdmin ? 0 : $userId,
                'src' => $request->source,
                'nm' => $request->name,
                'em' => $request->email,
                'des' => $request->designation,
                'mob' => $request->mobileNumber,
                'from' => $request->added_from,
                'sync' => $request->sync_request_id,
                'fd' => $fromDate,
                'td' => $toDate,
            ]));
            $totalCandidatesCount = \Illuminate\Support\Facades\Cache::remember($cacheKey, 300, function () use ($candidates) {
                return (clone $candidates)->count();
            });
        } else {
            $cacheKey = 'total_cand_count_' . ($isAdmin ? 'admin' : ($authUser->software_category . '_' . $userId));
            $totalCandidatesCount = \Illuminate\Support\Facades\Cache::remember($cacheKey, 300, function () use ($candidates) {
                return (clone $candidates)->count();
            });
        }

        // Distinct active sources list for filter dropdown
        $sourcesList = \Illuminate\Support\Facades\Cache::remember('active_candidate_sources_list', 3600, function () {
            return Candidate::where('is_active', 1)
                ->whereNotNull('source')
                ->where('source', '!=', '')
                ->select('source')
                ->groupBy('source')
                ->havingRaw('count(*) > 10')
                ->orderBy('source')
                ->pluck('source')
                ->toArray();
        });

        // Pagination
        $perPage = 10;
        $page = (int) $request->get('page', 0);
        if ($page < 0) {
            $page = 0;
        }
        $offset = $page * $perPage;

        $candidates = $candidates->orderByDesc('id')->offset($offset)->limit($perPage)->get();
        $currentUser = $authUser->name;
        $allottedTo = User::where('software_category', Auth::user()->software_category)->where('is_active', 1)->get();

        if (in_array($authUser->software_category, ['partner', 'franchise-onrole'])) {
            return view('partner.pages.candidate.candidate_list', compact('allottedTo', 'candidates', 'currentUser', 'totalCandidatesCount', 'sourcesList', 'page', 'fromDate', 'toDate'));
        }

        return view('pages.candidate.candidate_list', compact('allottedTo', 'offset', 'candidates', 'currentUser', 'totalCandidatesCount', 'sourcesList', 'page', 'fromDate', 'toDate'));
    }

    private function validDate($value): ?string
    {
        if (empty($value)) {
            return null;
        }
        $date = \DateTime::createFromFormat('!Y-m-d', (string) $value);
        return $date && $date->format('Y-m-d') === $value ? $value : null;
    }


    public function create()
    {
        $users = User::get();
        $positions = Position::get();
        $sources = Source::get();
        $degrees = Degree::get();
        $languages = Language::get();
        $industries = Industry::get();
        $countries = Country::get();
        $cities = Cities::get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.candidate.create_candidate', compact('users', 'positions', 'sources', 'degrees', 'languages', 'industries', 'countries', 'cities'));
        }
        return view('pages.candidate.create_candidate', compact('users', 'positions', 'sources', 'degrees', 'languages', 'industries', 'countries', 'cities'));
    }


    public function store(Request $request)
    {

        $request->validate([
            "name" => 'required',
            "nationality" => 'required',
            "contact" => 'required',
            "email" =>  'required',
            "source" => 'required',
            "notice_period" => 'required',
            "location" => 'required',
            "experience" => 'required',
            "salary_type" => 'required',
            "relocate" => 'required',
            "communication" => 'required',
            "date_of_birth" => 'required',
            "country" => 'required',
            "state" => 'required',
            "city" => 'required',
            "address" => 'required',
        ]);
        // $candidate = Candidate::where(['email' => $request->email])->first();
        // $candidate = isset($candidate) ? $candidate : new Candidate();
        $candidate = new Candidate();
        $candidate->name = $request->name;
        $candidate->mobile = $request->contact;
        $candidate->email = $request->email;
        $candidate->is_local = $request->nationality;
        $candidate->experience = $request->experience;
        $candidate->current_company = $request->company_name;
        $candidate->current_title = $request->designation;
        $city = Cities::find($request->city);
        $candidate->current_location = $city->name ?? '';
        $candidate->preferred_location = $request->location;
        $country = Country::find($request->country);
        $candidate->country = $country->name;
        $state = State::find($request->state);
        $candidate->state = $state->name;
        $candidate->city = $city->name;
        $candidate->address = $request->address;
        $candidate->pin_code = $request->postel_code;
        $candidate->highest_qualification = $request->education_name;
        $candidate->highest_qualification_type = $request->education_type;
        $candidate->highest_qualification_year = $request->education_year;
        // to calculate total experience //
        $experienceYear = $request->total_experience_year;
        $experienceMonth = $request->total_experience_month;
        $totalExperience = $experienceYear . '.' . $experienceMonth;
        $candidate->total_experience = $totalExperience;
        //*********************************************//

        $candidate->date_of_birth = $request->date_of_birth;
        $candidate->is_relocate = $request->relocate;


        $candidate->salary_type = $request->salary_type;
        $candidate->is_active = 1;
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
        $language = implode(',', $request->language);
        $candidate->languages = $language;
        $candidate->notice_period = $request->notice_period;
        $candidate->gender = $request->gender;
        $candidate->communication = $request->communication;
        $skills = implode(',', $request->skills);
        $candidate->skills = $skills;
        //$candidate->last_working_day=$request->contact;
        $candidate->source = $request->source;
        //---------candidate resume save-------------------//
        if ($request->hasFile('resume')) {
            $filepath = time() . '_' . rand() . '.pdf';
            Storage::disk('public_uploads')->put('candidate_resume/' . $filepath, file_get_contents($request->file('resume')));
            $base_path = str_replace('src', '', base_path());
            $temppdfpath = $base_path . "/candidate_resume/" . $filepath;
            $convertedpdfpath = convertPdfVersion($temppdfpath);
            if (!empty($convertedpdfpath)) {
                Storage::disk('s3')->put('candidate_resume/' . $filepath, file_get_contents($convertedpdfpath), 'public');
                unlink($convertedpdfpath);
            } else {
                Storage::disk('s3')->put('candidate_resume/' . $filepath, file_get_contents($temppdfpath), 'public');
            }
            unlink($temppdfpath);
            $candidate->resume_file = $filepath;
        }
        //-----------------------------------------//
        $candidate->last_company = $request->last_company;
        $candidate->last_ctc = $request->last_ctc;
        $candidate->pan_card = $request->pan;
        $candidate->aadhar_card = $request->aadhar;
        $candidate->created_by = Auth::user()->id;
        $candidate->resume_parser_json = $request->json_row;
        $candidate->software_category = Auth::user()->software_category ?? 'onrole';
        $candidate->save();

        // \App\Services\ProfileCompletion::syncCreated($candidate->id);

        if (Auth::user()->software_category == 'partner') {
            $c = new FranchiseAllocation();
            $c->data_id = $candidate->id;
            $c->user_id = Auth::id();
            $c->data_type = 'candidate';
            $c->save();
        }


        $candidate->refresh();
        $response = Http::post('https://astro-buddy.in/AI/save-candidates', $candidate->toArray());
        if (!$response->successful()) {
            \Log::error('Save Job API Failed', [
                'status' => $response->status(),
                'response' => $response->body(),
            ]);
        }

        return redirect('candidate')->with('success', 'Candidate saved successfully..');
    }


    public function show($id) {}

    public function edit($id)
    {

        $users = User::get();
        $positions = Position::get();
        $sources = Source::get();
        $degrees = Degree::get();
        $languages = Language::get();
        $industries = Industry::get();
        $candidate = Candidate::where('id', $id)->first();
        $disk = Storage::disk('s3');
        if (!empty($candidate->resume_file)) {
            $disk = Storage::disk('s3');
            $candidate->resume_file = $disk->temporaryUrl('candidate_resume/' . $candidate->resume_file, now()->addMinutes(5));
        }
        $salaryInThousand = 0;
        $salaryInLakh = 0;
        if (!empty($candidate->current_salary)) {
            $digits = strlen($candidate->current_salary);
            $diviser = 1;
            for ($i = 0; $i < $digits - 1; $i++) {
                $diviser .= 0;
            }
            $salary = (int)$candidate->current_salary;
            $salaryInThousand = $salary % $diviser;
            $salaryInLakh = $salary - $salaryInThousand;
        }
        $countries = Country::get();
        $cities = Cities::get();
        $countryId = Country::where('name', $candidate->country)->first();
        $countryId = $countryId->id ?? '';
        $stateId = State::where('name', $candidate->state)->first();
        $stateId = $stateId->id ?? '';
        $cityId = Cities::where('name', $candidate->city)->first();
        $cityId = $cityId->id ?? '';
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.candidate.edit_candidate', compact('users', 'positions', 'sources', 'degrees', 'languages', 'industries', 'candidate', 'countries', 'cities', 'salaryInLakh', 'salaryInThousand', 'countryId', 'stateId', 'cityId'));
        }
        return view('pages.candidate.edit_candidate', compact('users', 'positions', 'sources', 'degrees', 'languages', 'industries', 'candidate', 'countries', 'cities', 'salaryInLakh', 'salaryInThousand', 'countryId', 'stateId', 'cityId'));
    }

    public function update(Request $request, $id)
    {

        $request->validate([

            "name" => 'required',
            "nationality" => 'required',
            "contact" => 'required',
            "email" => 'required',
            "source" => 'required',
            "notice_period" => 'required',
            "location" => 'required',
            "experience" => 'required',
            "salary_type" => 'required',
            "expected_salary" => 'required',
            "education_type" => 'required',
            "education_year" => 'required',
            "education_name" => 'required',
            "gender" => 'required',
            "marital_status" => 'required',
            "relocate" => 'required',
            "communication" => 'required',
            "date_of_birth" => 'required',
            "country" => 'required',
            "state" => 'required',
            "city" => 'required',
            "address" => 'required',

        ]);
        $candidate = Candidate::where('id', $id)->first();
        $old_candidate_data = $candidate;
        $candidate->name = $request->name;
        $candidate->mobile = $request->contact;
        $candidate->email = $request->email;
        $candidate->experience = $request->experience;
        $candidate->current_company = $request->company_name;
        $candidate->current_title = $request->designation;
        $candidate->preferred_location = $request->location;
        $country = Country::where('id', $request->country)->first();
        $candidate->country = $country->name;
        $state = State::where('id', $request->state)->first();
        $candidate->state = $state->name;
        $city = Cities::find($request->city);
        $candidate->current_location = $city->name ?? '';
        $candidate->city = $city->name ?? '';
        $candidate->address = $request->address;
        $candidate->pin_code = $request->postel_code;
        $candidate->highest_qualification = $request->education_name;
        $candidate->highest_qualification_type = $request->education_type;
        $candidate->highest_qualification_year = $request->education_year;
        // to calculate total experience //
        $experienceYear = $request->total_experience_year;
        $experienceMonth = $request->total_experience_month;
        $totalExperience = $experienceYear . '.' . $experienceMonth;
        $candidate->total_experience = $totalExperience;
        //*********************************************//
        $candidate->date_of_birth = $request->date_of_birth;
        $candidate->is_relocate = $request->relocate;
        // $candidate->age=$request->contact;
        $candidate->salary_type = $request->salary_type;
        // $candidate->pay_type=$request->contact;
        //current salary save prosess //
        $currentSalaryInLakh = (int)$request->current_salary_lakh;
        $currentSalaryInThousand = (int)$request->current_salary_thousand;
        $result = $currentSalaryInLakh + $currentSalaryInThousand;
        $current_salary = (string)$result;
        $candidate->current_salary = $current_salary;
        //********************************** *//
        $candidate->expected_salary = $request->expected_salary;
        $candidate->marital_status = $request->marital_status;


        $candidate->industry = $request->industry;
        $language = implode(',', $request->language);
        $candidate->languages = $language;
        $candidate->notice_period = $request->notice_period;
        $candidate->gender = $request->gender;
        $candidate->communication = $request->communication;
        $skills = implode(',', $request->skills);
        $candidate->skills = $skills;
        // $candidate->last_working_day=$request->contact;
        $candidate->source = $request->source;
        //---------candidate resume save-------------------//
        $oldResumePath = $candidate->resume_file;

        if ($request->hasFile('resume')) {
            $uploadedFile = $request->file('resume');

            if ($uploadedFile) {
                $filepath = time() . '_' . rand() . '.pdf';
                Storage::disk('public_uploads')->put('candidate_resume/' . $filepath, file_get_contents($uploadedFile));
                $base_path = str_replace('src', '', base_path());
                $temppdfpath = $base_path . "/candidate_resume/" . $filepath;
                $convertedpdfpath = convertPdfVersion($temppdfpath);
                if (!empty($convertedpdfpath)) {
                    Storage::disk('s3')->put('candidate_resume/' . $filepath, file_get_contents($convertedpdfpath), 'public');
                    unlink($convertedpdfpath);
                } else {
                    Storage::disk('s3')->put('candidate_resume/' . $filepath, file_get_contents($temppdfpath), 'public');
                }
                unlink($temppdfpath);
                $candidate->resume_file = $filepath;

                if ($oldResumePath) {
                    $deleted = Storage::disk('s3')->delete($oldResumePath);

                    if ($deleted) {

                        echo 'Old resume file deleted successfully.';
                    } else {

                        echo 'Failed to delete the old resume file.';
                    }
                }
            }
        }


        //-----------------------------------------//
        $candidate->last_company = $request->last_company;
        $candidate->last_ctc = $request->last_ctc;
        $candidate->pan_card = $request->pan;
        $candidate->aadhar_card = $request->aadhar;
        $candidate->software_category = Auth::user()->software_category ?? 'onrole';
        $candidate->save();

        $temp = TempBulkParsedResume::where('candidate_id', $id)->first();
        if (isset($temp)) {
            $temp->edit_date = date('Y-m-d');
            $temp->edited_data_percentage = calculateCandidateDataPercentage($id);
            $temp->save();
        }
        //For Updating Batch Header
        $request->current_location = $city->name ?? '';
        $request->age = !empty($request->date_of_birth) ? (date('Y') - date('Y', strtotime($request->date_of_birth))) : '-';
        $request->current_salary = $current_salary;
        $request->total_experience = $totalExperience;
        $request->language = $language;
        $request->resume = !empty($filepath) ? $filepath : '';
        updateBatchHeader($old_candidate_data, $request);
        return redirect('candidate')->with('success', 'Candidate details updated successfully');
    }


    public function destroy($id)
    {
        $candidate = Candidate::where('id', $id)->first();
        $candidate->is_active = 0;
        $candidate->save();
        return redirect('candidate')->with('success', 'Candidate deleted successfully');
    }


    public function interviewForm(Request $request)
    {

        $Pipeline = Pipeline::where('stage_id', $request->stageId)->first();

        $Pipeline->interview_date = $request->interviewDate;
        $Pipeline->interview_time_from = $request->interviewTimeFro;
        $Pipeline->interview_time_to = $request->interviewTimeTo;
        $Pipeline->interview_venue = $request->interviewVenue;
        $Pipeline->interview_stage = $request->interviewStage;
        $Pipeline->interview_time_to = $request->interviewerEmail;
        $Pipeline->status = $request->interviewStage;
        $Pipeline->update();
        return redirect()->back()->with('success', 'Position is Close Successfully');
    }

    public function bh()
    {
        return view('pages.batchHeader.batchheader');
    }

    public function sendMail(Request $request)
    {

        $ids = $request->input('ids');
        $title = $request->title;
        $subject = $request->subject;
        $description = $request->description;
        foreach ($ids as $id) {
            $candidate = Candidate::find($id);
            $info = array(
                "name" => $candidate->name ?? "",
                "email" => $candidate->email ?? "",
                "title" => $title,
                "subject" => $subject,
                "description" => $description,
            );
            CandidateMailJob::dispatch($info);
        }
        return response()->json(['message' => 'Emails sent successfully.'], 200);
    }

    public function set_interview(Request $request)
    {
        $pipelineId = $request->pipeline;
        $data = Pipeline::find($pipelineId);
        $data->interview_date = $request->interview_date;
        $data->interview_time_from = $request->interview_time_from;
        $data->interview_time_to = $request->interview_time_to;
        $data->interview_venue = $request->interview_venue;
        $interview_date = Carbon::parse($data->interview_date)->format('d-m-Y');

        $data->save();

        $validate_email = [
            'email' => $data->candidate->email,
        ];
        $ch = curl_init();
        $url = 'https://happyhire.co.in/bulk_validate/single_mail_api/';
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($validate_email));
        $valid_email_response = curl_exec($ch);
        curl_close($ch);
        $valid_email_response = json_decode($valid_email_response);
        if ($valid_email_response->status == 'valid') {
            $info = array(
                'name' => $data->candidate->name ?? '',
                'candidate_email' => $valid_email_response->email ?? '',
                // 'candidate_email' => 'aadishriz@mailinator.com',
                'position' => $data->position->position_name,
                'companyname' => $data->position->clientname,
                'interview_date' =>  $interview_date ?? '',
                'timefrom' => $data->interview_time_from,
                'timeto' => $data->interview_time_to,
                'venue' => $data->interview_venue,
                'job_description' => $data->position->job_description,
                'min_exp' => $data->position->min_year_exp,
                'max_exp' => $data->position->max_year_exp,
                'job_type' =>  $data->position->job_type,
                'min_salary' => $data->position->min_salary,
                'max_salary' => $data->position->max_salary,
                'sender_email' => Auth::user()->email,
                'sender_name' => Auth::user()->name,
                'sender_contact' => Auth::user()->contact,
                // 'qdata' => $qdata,
                // 'date'=> ''
            );

            return 1;
        } else {
            return 1;
        }
    }

    public function set_interview_multiple(Request $request)
    {
        $pipelines = $request->pipeline ?? [];

        foreach ($pipelines as $pipelineId) {
            $data = Pipeline::find($pipelineId);
            $data->interview_date = $request->interview_date;
            $data->interview_time_from = $request->interview_time_from;
            $data->interview_time_to = $request->interview_time_to;
            $data->interview_venue = $request->interview_venue;
            $interview_date = Carbon::parse($data->interview_date)->format('d-m-Y');

            $data->save();

            $questions = InterviewQuestions::where('position_id', $data->position->id)->first();
            $qdata = $questions->description ?? '<h5>-</h5>';

            $validate_email = [
                'email' => $data->candidate->email,
            ];
            $ch = curl_init();
            $url = 'https://happyhire.co.in/bulk_validate/single_mail_api/';
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($validate_email));
            $valid_email_response = curl_exec($ch);
            curl_close($ch);
            $valid_email_response = json_decode($valid_email_response);

            if ($valid_email_response->status == 'valid') {
                $info = array(
                    'name' => $data->candidate->name ?? '',
                    'candidate_email' => $valid_email_response->email ?? '',
                    // 'candidate_email' => 'aadishriz@mailinator.com',
                    'position' => $data->position->position_name,
                    'companyname' => $data->position->clientname,
                    'interview_date' =>  $interview_date ?? '',
                    'timefrom' => $data->interview_time_from,
                    'timeto' => $data->interview_time_to,
                    'venue' => $data->interview_venue,
                    'job_description' => $data->position->job_description,
                    'min_exp' => $data->position->min_year_exp,
                    'max_exp' => $data->position->max_year_exp,
                    'job_type' =>  $data->position->job_type,
                    'min_salary' => $data->position->min_salary,
                    'max_salary' => $data->position->max_salary,
                    'sender_email' => Auth::user()->email,
                    'sender_name' => Auth::user()->name,
                    'sender_contact' => Auth::user()->contact,
                    'qdata' => $qdata,
                    // 'date'=> ''
                );
            } else {
            }
        }
        return 1;
    }

    public function setOfferDetail(Request $request)
    {
        $pipelineId = $request->pipeline;
        $data = Pipeline::find($pipelineId);
        $data->joining_date = $request->joining_date;
        $data->actual_ctc = $request->offerd_ctc;
        $data->offerd_ctc = $request->offerd_ctc;
        $data->stage = 'offered';
        $data->save();
        return 1;
    }

    public function sendbirthdaymail($hr)
    {
        $hr = Hr::find($hr);
        $info = array(
            'name' => $hr->name ?? '',
            'candidate_email' => $hr->email ?? '',
        );
        Sendhappybirthday::dispatch($info);

        return back()->with('success', 'Birthday Wishes send Succesfully.');
    }


    public function getPositionList(Request $request)
    {

        $candidateId = $request->id;
        $pipeline_position = Pipeline::where('candidate_id', $candidateId)->pluck('position_id')->toArray();
        $softwareCategory = Auth::user()->software_category ?? 'onrole';
        $user = User::find(Auth::user()->id);

        $query = Position::with('portalResponse')
            ->whereNotIn('id', $pipeline_position)
            ->where(['is_active' => '1', 'software_category' => $softwareCategory])
            ->orderBy('id', 'DESC');

        if (Auth::user()->role !== 'admin') {
            $teamIds = [Auth::user()->id, ...$user->ascendantIds(), ...$user->descendantIds()];
            $query->whereIn('created_by', $teamIds);
        }

        // Admin: no created_by filter → sees all positions

        $Positions = $query->paginate(100);

        if (in_array($softwareCategory, ['partner', 'franchise-onrole'])) {
            return view('partner.pages.candidate.position_list_pipeline', compact('Positions'));
        }

        return view('pages.candidate.position_list_pipeline', compact('Positions'));
    }


    public function addToMultiplePipeline(Request $request)
    {
        try {
            $curQuarter = ceil(date('n') / 3);
            $curYear = date('Y');
            $stages = (new Position())->stagesArr;
            $positionIds = $request->positionIds ?? [];
            $candidateId = $request->candidateId;
            $candidate = Candidate::find($candidateId);
            if (!$candidate && str_starts_with((string)$candidateId, 'imp_')) {
                $cleanId = (int) str_replace('imp_', '', $candidateId);
                $imp = \App\Models\NewImportCandidate::find($cleanId);
                if ($imp) {
                    $candidate = Candidate::where(function ($q) use ($imp) {
                        if (!empty($imp->mobile)) $q->where('mobile', $imp->mobile);
                        if (!empty($imp->email)) $q->orWhere('email', $imp->email);
                    })->first();

                    if (!$candidate) {
                        $candidate = new Candidate();
                        $candidate->name = $imp->name ?? 'Candidate';
                        $candidate->mobile = $imp->mobile ?? 'N/A';
                        $candidate->email = $imp->email ?? 'N/A';
                        $candidate->current_title = $imp->designation ?? 'N/A';
                        $candidate->skills = $imp->designation ?? '';
                        $candidate->city = $imp->location ?? '';
                        $candidate->current_location = $imp->location ?? '';
                        $candidate->preferred_location = $imp->location ?? '';
                        $candidate->created_by = $imp->created_by ?? auth()->id();
                        $candidate->save();
                    }
                }
            }
            if (!$candidate) {
                return response()->json(['error' => 'Candidate not found'], 404);
            }
            if (!empty($candidate->resume_parser_json)) {
                $resumeJSON = json_decode($candidate->resume_parser_json, true);
            } else {
                $resumeJSON = [
                    "full_name" => $candidate->name,
                    "contact" => $candidate->mobile,
                    "email" => $candidate->email,
                    "experience" => $candidate->experience,
                    "industry" => $candidate->industry,
                    "skills" => $candidate->skills ? json_decode($candidate->skills, true) : [],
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
            foreach ($positionIds as $positionId) {
                $position = Position::find($positionId);
                if (!$position) {
                    continue;
                }
                if (!empty($position->jd_json)) {
                    $jdJSON = json_decode($position->jd_json, true);
                } else {
                    $jdJSON = [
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
                $similarityScore = null;
                $response = Http::withHeaders([
                    'x-api-key' => '1b2c3d4e-5f6a-7b8c-9d0e-1f2a3b4c5d6e',
                    'accept' => 'application/json',
                    'Content-Type' => 'application/json'
                ])->post(
                    "https://astro-buddy.in/parser/api/v1/jdresume/compareResumesJSON",
                    [
                        "jd" => $jdJSON,
                        "resumes" => [$resumeJSON]
                    ]
                );
                if ($response->successful()) {
                    $json = $response->json();
                    $similarityScore = $json['data'][1]['similarity_score'] ?? null;
                }
                $pipe = new Pipeline();
                $pipe->position_id = $positionId;
                $pipe->stage = $stages[0];
                $pipe->candidate_id = $candidate->id;
                $pipe->created_by = auth()->id();
                $pipe->owner = $candidate->created_by;
                $pipe->cre_quarter = $curQuarter;
                $pipe->cre_quarter_year = $curYear;
                $pipe->software_category = auth()->user()->software_category ?? 'onrole';
                $pipe->matching_percentage = $similarityScore;
                $pipe->save();
            }

            return response()->json([
                'status' => true,
                'message' => 'Candidate Successfully Added To Pipeline'
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getHistory(Request $request)
    {
        $history = History::with(['position', 'candidate', 'createBy', 'changeBy'])->where('candidate_id', $request->candidateId)->orderBy('id', 'DESC')->get();
        if (Auth::user()->software_category === 'partner' || Auth::user()->software_category === 'franchise-onrole') {
            return view('partner.pages.candidate.candidate_history', compact('history'));
        }
        return view('pages.candidate.candidate_history', compact('history'));
    }


    /**
     * View candidate resume PDF securely with automatic S3 and local storage resolution.
     */
    public function viewResume($id)
    {
        $candidate = Candidate::find($id);
        if (!$candidate || empty($candidate->resume_file)) {
            return response('<div style="font-family:sans-serif;padding:30px;text-align:center;color:#666;"><h3>Resume Not Available</h3><p>No resume file was attached to this candidate profile.</p></div>', 404, ['Content-Type' => 'text/html']);
        }

        $rawFile = $candidate->resume_file;
        $s3Key = 'candidate_resume/' . $rawFile;

        // 1. Direct S3 check
        if (Storage::disk('s3')->exists($s3Key)) {
            $url = Storage::disk('s3')->temporaryUrl($s3Key, now()->addMinutes(30));
            return redirect()->away($url);
        }

        // 2. Check local parser_resume and candidate_resume directories
        $basePath = '/home/admin/web/white-force.com/public_html/plus';
        $searchDirs = [
            $basePath . '/parser_resume',
            $basePath . '/candidate_resume',
            $basePath . '/storage/app/parser_resume',
            $basePath . '/storage/app/candidate_resume',
        ];

        foreach ($searchDirs as $dir) {
            if (!is_dir($dir)) continue;
            $files = scandir($dir);
            foreach ($files as $f) {
                if ($f === '.' || $f === '..') continue;
                if ($f === $rawFile || str_ends_with($f, '_' . $rawFile) || str_ends_with($f, $rawFile)) {
                    $filePath = $dir . '/' . $f;
                    $mime = @mime_content_type($filePath) ?: 'application/pdf';

                    // Upload to S3 in background for future fast access
                    try {
                        Storage::disk('s3')->put($s3Key, file_get_contents($filePath), 'public');
                    } catch (\Exception $e) {
                    }

                    return response(file_get_contents($filePath), 200, [
                        'Content-Type' => $mime,
                        'Content-Disposition' => 'inline; filename="' . basename($rawFile) . '"',
                    ]);
                }
            }
        }

        // 3. Fallback: Check TempBulkParsedResume table
        $temp = TempBulkParsedResume::where('candidate_id', $candidate->id)->first();
        if ($temp && !empty($temp->file_name)) {
            $tempFile = $temp->file_name;
            foreach ($searchDirs as $dir) {
                if (!is_dir($dir)) continue;
                $files = scandir($dir);
                foreach ($files as $f) {
                    if ($f === '.' || $f === '..') continue;
                    if ($f === $tempFile || str_ends_with($f, '_' . $tempFile) || str_ends_with($f, $tempFile)) {
                        $filePath = $dir . '/' . $f;
                        $mime = @mime_content_type($filePath) ?: 'application/pdf';
                        try {
                            Storage::disk('s3')->put($s3Key, file_get_contents($filePath), 'public');
                        } catch (\Exception $e) {
                        }

                        return response(file_get_contents($filePath), 200, [
                            'Content-Type' => $mime,
                            'Content-Disposition' => 'inline; filename="' . basename($rawFile) . '"',
                        ]);
                    }
                }
            }
        }

        return response('<div style="font-family:sans-serif;padding:30px;text-align:center;color:#888;"><h3>Resume File Not Found</h3><p>The specified resume document (' . htmlspecialchars($rawFile) . ') could not be located on storage servers.</p></div>', 404, ['Content-Type' => 'text/html']);
    }

    public function candidateDetails(Request $request)
    {
        $candidate = null;
        if (!empty($request->candidate_id)) {
            if (str_starts_with((string)$request->candidate_id, 'imp_')) {
                $rawId = (int) str_replace('imp_', '', $request->candidate_id);
                $imp = \App\Models\NewImportCandidate::find($rawId);
                if ($imp) {
                    $candidate = new Candidate();
                    $candidate->incrementing = false;
                    $candidate->keyType = 'string';
                    $candidate->id = 'imp_' . $imp->id;
                    $candidate->raw_import_id = $imp->id;
                    $candidate->name = $imp->name ?? 'Candidate';
                    $candidate->mobile = $imp->mobile ?? 'N/A';
                    $candidate->email = $imp->email ?? 'N/A';
                    $candidate->current_title = $imp->designation ?? 'N/A';
                    $candidate->skills = $imp->designation ?? '';
                    $candidate->current_location = $imp->location ?? 'N/A';
                    $candidate->preferred_location = $imp->location ?? 'N/A';
                    $candidate->city = $imp->location ?? 'N/A';
                }
            } else {
                $candidate = Candidate::where('id', $request->candidate_id)->first();
            }
        }

        if ($candidate && (empty($candidate->resume_parser_json) || strlen($candidate->resume_parser_json) < 15)) {
            $tempResp = \App\Models\TempBulkParsedResume::where('candidate_id', $candidate->id)
                ->whereNotNull('response')
                ->where('response', 'like', '%data%')
                ->orderBy('id', 'desc')
                ->value('response');
            if (!empty($tempResp)) {
                $candidate->resume_parser_json = $tempResp;
            }
        }

        $display_action_button = $request->display_action_button;
        if (Auth::user()->software_category === 'partner' || Auth::user()->software_category === 'franchise-onrole') {
            return view('partner.pages.candidate.candidate_details', compact('candidate', 'display_action_button'));
        }
        return view('pages.candidate.candidate_details', compact('candidate', 'display_action_button'));
    }

    public function cloneCandidateData()
    {
        $candidatejson = file_get_contents("https://white-force.com/onrole/api/all-candidate-new");
        $candidates = json_decode($candidatejson, true);
        //dd($clients);
        if (!empty($candidates['data'])) {
            $total_fetched_candidate = count($candidates['data']);
            $total_save_candidate = 0;
            $total_failed_candidate = 0;
            $already_existes_candidate = 0;
            foreach ($candidates['data'] as $candidate) {
                try {
                    $checkExist = Candidate::where('email', $candidate['email'])->where('mobile', $candidate['mobile'])->first();
                    if (empty($checkExist)) {
                        //Source
                        if (!empty($candidate['source'])) {
                            if (is_numeric($candidate['source'])) {
                                $source = Source::where('id', $candidate['source'])->value('source_name');
                            } else {
                                $source = Source::where('source_name', $candidate['source'])->value('source_name');
                            }
                        }
                        //Industry
                        if (!empty($candidate['industry'])) {
                            $industry = Industry::where('industry_name', $candidate['industry'])->value('industry_name');
                        }
                        //Country
                        if (!empty($candidate['country'])) {
                            if (is_numeric($candidate['country'])) {
                                $county = Country::where('id', $candidate['country'])->value('name');
                            } else {
                                $county = Country::where('name', $candidate['country'])->value('name');
                            }
                        }
                        //State
                        if (!empty($candidate['state'])) {
                            if (is_numeric($candidate['state'])) {
                                $state = State::where('id', $candidate['state'])->value('name');
                            } else {
                                $state = State::where('name', $candidate['state'])->value('name');
                            }
                        }
                        //Current Location
                        if (!empty($candidate['currentLocation'])) {
                            if (is_numeric($candidate['currentLocation'])) {
                                $current_location = Cities::where('id', $candidate['currentLocation'])->value('name');
                            } else {
                                $current_location = Cities::where('name', $candidate['currentLocation'])->value('name');
                            }
                        }
                        //Preferred Location
                        if (!empty($candidate['preferredLocation'])) {
                            if (is_numeric($candidate['preferredLocation'])) {
                                $preferred_location = Cities::where('id', $candidate['preferredLocation'])->value('name');
                            } else {
                                $preferred_location = Cities::where('name', $candidate['preferredLocation'])->value('name');
                            }
                        }
                        //Highest Qualification
                        if (!empty($candidate['highestQualification'])) {
                            if (is_numeric($candidate['highestQualification'])) {
                                $highest_qualification = Degree::where('id', $candidate['highestQualification'])->value('degree_name');
                            } else {
                                $highest_qualification = Degree::where('degree_name', $candidate['highestQualification'])->value('degree_name');
                            }
                        }
                        //language
                        $language_array = !empty($candidate['languages']) ? json_decode($candidate['languages']) : '';
                        if (is_array($language_array)) {
                            $language = implode(',', $language_array);
                        }
                        //Skills
                        $skill_array = !empty($candidate['skills']) ? json_decode($candidate['skills']) : '';
                        if (is_array($skill_array)) {
                            $skill = implode(',', $skill_array);
                        }

                        $newcandidate = new Candidate();
                        $newcandidate->name                       = $candidate['name'];
                        $newcandidate->mobile                     = $candidate['mobile'];
                        $newcandidate->email                      = $candidate['email'];
                        $newcandidate->experience                 = $candidate['experience'];
                        $newcandidate->current_company            = $candidate['currentCompany'];
                        $newcandidate->current_title              = $candidate['currentTitle'];
                        $newcandidate->address                    = $candidate['address'];
                        $newcandidate->pin_code                   = $candidate['pinCode'];
                        $newcandidate->highest_qualification_type = $candidate['highestQualification_type'];
                        $newcandidate->highest_qualification_year = $candidate['highestQualification_year'];
                        $newcandidate->total_experience           = $candidate['totalExperience'];
                        $newcandidate->date_of_birth              = $candidate['dateofBirth'];
                        $newcandidate->is_relocate                = $candidate['is_relocate'];
                        $newcandidate->salary_type                = $candidate['salary_type'];
                        $newcandidate->pay_type                   = $candidate['pay_type'];
                        $newcandidate->current_salary             = $candidate['currentSalary'];
                        $newcandidate->expected_salary            = $candidate['expectedSalary'];
                        $newcandidate->languages                  = !empty($language) ? $language : $candidate['languages'];
                        $newcandidate->notice_period              = $candidate['noticePeriod'];
                        $newcandidate->communication              = $candidate['communication'];
                        $newcandidate->skills                     = !empty($skill) ? $skill : $candidate['skills'];
                        $newcandidate->old_resume_file            = $candidate['resumeFile'];
                        $newcandidate->last_company               = $candidate['lastCompany'];
                        $newcandidate->last_ctc                   = $candidate['lastCtc'];
                        $newcandidate->rating                     = $candidate['rating'];
                        $newcandidate->software_category          = 'onrole';
                        $newcandidate->created_at                 = $candidate['created_at'];
                        $newcandidate->updated_at                 = $candidate['updated_at'];
                        $newcandidate->source                     = !empty($source) ? $source : null;
                        $newcandidate->industry                   = !empty($industry) ? $industry : null;
                        $newcandidate->country                    = !empty($county) ? $county : null;
                        $newcandidate->state                      = !empty($state) ? $state : null;
                        $newcandidate->current_location           = !empty($current_location) ? $current_location : null;
                        $newcandidate->preferred_location         = !empty($preferred_location) ? $preferred_location : null;
                        $newcandidate->highest_qualification      = !empty($highest_qualification) ? $highest_qualification : null;
                        $newcandidate->added_from                 = 'old';
                        $newcandidate->marital_status             = !empty($candidate['maritalStatus']) ? strtolower($candidate['maritalStatus']) : null;
                        $newcandidate->gender                     = !empty($candidate['gender']) ? strtolower($candidate['gender']) : null;
                        $newcandidate->save();
                        $total_save_candidate++;
                    } else {
                        $already_existes_candidate++;
                    }
                } catch (\Exception $e) {
                    $total_failed_candidate++;
                }
            }
            return "Total:-" . $total_fetched_candidate . " Saved:-" . $total_save_candidate . " Already Exists:-" . $already_existes_candidate . " Failed:-" . $total_failed_candidate;
        } else {
            return "No record found";
        }
    }

    public function cloneOffroleCandidateData()
    {
        $candidatejson = file_get_contents("https://white-force.com/offrole/api/all-candidate-new");
        $candidates = json_decode($candidatejson, true);
        //dd($clients);
        if (!empty($candidates['data'])) {
            $total_fetched_candidate = count($candidates['data']);
            $total_save_candidate = 0;
            $total_failed_candidate = 0;
            $already_existes_candidate = 0;
            foreach ($candidates['data'] as $candidate) {
                try {
                    $checkExist = Candidate::where('email', $candidate['email'])->where('mobile', $candidate['mobile'])->first();
                    if (empty($checkExist)) {
                        //Source
                        if (!empty($candidate['source'])) {
                            if (is_numeric($candidate['source'])) {
                                $source = Source::where('id', $candidate['source'])->value('source_name');
                            } else {
                                $source = Source::where('source_name', $candidate['source'])->value('source_name');
                            }
                        }
                        //Industry
                        if (!empty($candidate['industry'])) {
                            $industry = Industry::where('industry_name', $candidate['industry'])->value('industry_name');
                        }
                        //Country
                        if (!empty($candidate['country'])) {
                            if (is_numeric($candidate['country'])) {
                                $county = Country::where('id', $candidate['country'])->value('name');
                            } else {
                                $county = Country::where('name', $candidate['country'])->value('name');
                            }
                        }
                        //State
                        if (!empty($candidate['state'])) {
                            if (is_numeric($candidate['state'])) {
                                $state = State::where('id', $candidate['state'])->value('name');
                            } else {
                                $state = State::where('name', $candidate['state'])->value('name');
                            }
                        }
                        //Current Location
                        if (!empty($candidate['currentLocation'])) {
                            if (is_numeric($candidate['currentLocation'])) {
                                $current_location = Cities::where('id', $candidate['currentLocation'])->value('name');
                            } else {
                                $current_location = Cities::where('name', $candidate['currentLocation'])->value('name');
                            }
                        }
                        //Preferred Location
                        if (!empty($candidate['preferredLocation'])) {
                            if (is_numeric($candidate['preferredLocation'])) {
                                $preferred_location = Cities::where('id', $candidate['preferredLocation'])->value('name');
                            } else {
                                $preferred_location = Cities::where('name', $candidate['preferredLocation'])->value('name');
                            }
                        }
                        //Highest Qualification
                        if (!empty($candidate['highestQualification'])) {
                            if (is_numeric($candidate['highestQualification'])) {
                                $highest_qualification = Degree::where('id', $candidate['highestQualification'])->value('degree_name');
                            } else {
                                $highest_qualification = Degree::where('degree_name', $candidate['highestQualification'])->value('degree_name');
                            }
                        }
                        //language
                        $language_array = !empty($candidate['languages']) ? json_decode($candidate['languages']) : '';
                        if (is_array($language_array)) {
                            $language = implode(',', $language_array);
                        }
                        //Skills
                        $skill_array = !empty($candidate['skills']) ? json_decode($candidate['skills']) : '';
                        if (is_array($skill_array)) {
                            $skill = implode(',', $skill_array);
                        }

                        $newcandidate = new Candidate();
                        $newcandidate->name                       = $candidate['name'];
                        $newcandidate->mobile                     = $candidate['mobile'];
                        $newcandidate->email                      = $candidate['email'];
                        $newcandidate->experience                 = $candidate['experience'];
                        $newcandidate->current_company            = $candidate['currentCompany'];
                        $newcandidate->current_title              = $candidate['currentTitle'];
                        $newcandidate->address                    = $candidate['address'];
                        $newcandidate->pin_code                   = $candidate['pinCode'];
                        $newcandidate->highest_qualification_type = $candidate['highestQualification_type'];
                        $newcandidate->highest_qualification_year = $candidate['highestQualification_year'];
                        $newcandidate->total_experience           = $candidate['totalExperience'];
                        $newcandidate->date_of_birth              = $candidate['dateofBirth'];
                        $newcandidate->is_relocate                = $candidate['is_relocate'];
                        // $newcandidate->salary_type                = $candidate['salary_type'];
                        // $newcandidate->pay_type                   = $candidate['pay_type'];
                        $newcandidate->current_salary             = $candidate['currentSalary'];
                        $newcandidate->expected_salary            = $candidate['expectedSalary'];
                        $newcandidate->languages                  = !empty($language) ? $language : $candidate['languages'];
                        $newcandidate->notice_period              = $candidate['noticePeriod'];
                        $newcandidate->communication              = $candidate['communication'];
                        $newcandidate->skills                     = !empty($skill) ? $skill : $candidate['skills'];
                        $newcandidate->old_resume_file            = $candidate['resumeFile'];
                        // $newcandidate->last_company               = $candidate['lastCompany'];
                        // $newcandidate->last_ctc                   = $candidate['lastCtc'];
                        $newcandidate->rating                     = $candidate['rating'];
                        $newcandidate->software_category          = 'offrole';
                        $newcandidate->created_at                 = $candidate['created_at'];
                        $newcandidate->updated_at                 = $candidate['updated_at'];
                        $newcandidate->source                     = !empty($source) ? $source : null;
                        $newcandidate->industry                   = !empty($industry) ? $industry : null;
                        $newcandidate->country                    = !empty($county) ? $county : null;
                        $newcandidate->state                      = !empty($state) ? $state : null;
                        $newcandidate->current_location           = !empty($current_location) ? $current_location : null;
                        $newcandidate->preferred_location         = !empty($preferred_location) ? $preferred_location : null;
                        $newcandidate->highest_qualification      = !empty($highest_qualification) ? $highest_qualification : null;
                        $newcandidate->added_from                 = 'old';
                        $newcandidate->marital_status             = !empty($candidate['maritalStatus']) ? strtolower($candidate['maritalStatus']) : null;
                        $newcandidate->gender                     = !empty($candidate['gender']) ? strtolower($candidate['gender']) : null;
                        $newcandidate->save();
                        $total_save_candidate++;
                    } else {
                        $already_existes_candidate++;
                    }
                } catch (\Exception $e) {
                    $total_failed_candidate++;
                }
            }
            return "Total:-" . $total_fetched_candidate . " Saved:-" . $total_save_candidate . " Already Exists:-" . $already_existes_candidate . " Failed:-" . $total_failed_candidate;
        } else {
            return "No record found";
        }
    }

    public function get_candidate_owner(Request $request)
    {
        try {
            return $candidate = Candidate::where('email', $request->email)->first();
            if (isset($candidate)) {
                $owner = User::where('id', $candidate->created_by)->first();
                return response()->json(["success" => "Candidate already exist", "owner" => $owner->name], 200);
            } else {
                return response()->json(["success" => "fresh Candidate"], 200);
            }
        } catch (Exception $e) {
            return response()->json(["error" => $e->getMessage()], 500);
        }
    }

    public function quickerCandidateImport(Request $request)
    {
        $request->validate([
            'file' => 'required'
        ]);
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        Excel::import(new QuickerCandidateImport(), $file);
        return back()->with('success', 'Quickr Excel Imported Successfully');
    }

    function showDBMatchedCandidate(Request $request)
    {
        $query = Candidate::query()
            // ALWAYS filter by name AND mobile
            ->where('name', $request['name'])
            ->where('mobile', $request['mobile']);

        // Now handle the optional other filters—if any is present, match ANY (OR):
        $query->when(
            $request->filled('current_title') || $request->filled('highest_qualification'),
            function (Builder $q) use ($request) {
                $q->where(function (Builder $sub) use ($request) {
                    if ($request->filled('current_title')) {
                        $sub->orWhere('current_title', 'like', '%' . $request->current_title . '%');
                    }
                    if ($request->filled('highest_qualification')) {
                        $sub->orWhere('highest_qualification', $request->highest_qualification);
                    }
                });
            }
        );

        $candidates = $query->get();
        if (Auth::user()->software_category === 'partner' || Auth::user()->software_category === 'franchise-onrole') {
            return view('partner.pages.candidate.candidate_list_for_naukri', compact('candidates'));
        }
        return view('pages.candidate.candidate_list_for_naukri', compact('candidates'));
    }

    public function newImportCandidate(Request $request)
    {
        // return $request->all();
        $candidate = NewImportCandidate::orderBy('id', 'desc');
        $fromDate = $request->fromDate;
        $toDate = $request->toDate;
        $location = $request->location;
        $role = $request->role;
        if (!empty($location)) {
            $candidate = $candidate->where('location', 'like', '%' . $location . '%');
        }
        if (!empty($role)) {
            $candidate = $candidate->where('designation', 'like', '%' . $role . '%');
        }
        if (!empty($fromDate) && !empty($toDate)) {
            $candidate = $candidate->whereBetween('created_at', [$fromDate, $toDate]);
        }
        $candidate2 = $candidate->get();
        $candidate = $candidate->paginate(10);
        $candidateCount = $candidate2->count();
        if (Auth::user()->software_category === 'partner' || Auth::user()->software_category === 'franchise-onrole') {
            return view('partner.pages.new_import_candidate.new_import_candidate_list', compact('candidate', 'candidateCount'));
        }
        return view('pages.new_import_candidate.new_import_candidate_list', compact('candidate', 'candidateCount'));
    }

    public function newImportCandidateStore(Request $request)
    {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '512M');

        $request->validate([
            'file' => 'required|mimes:xls,xlsx,csv',
        ]);
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xls,xlsx,csv',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            $file = $request->file('file');
            $import = new NewCandidateImport();
            Excel::import($import, $file);

            $msg = "Data imported successfully.";
            if (isset($import->importedCount) && isset($import->skippedCount)) {
                $msg .= " (" . $import->importedCount . " new added, " . $import->skippedCount . " skipped/duplicates).";
            }
            return redirect()->back()->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error importing data: ' . $e->getMessage());
        }
    }

    public function getCandidateData(Request $request)
    {
        // return $request->all();
        $role = $request->input('role');
        $location = $request->input('location');
        $candidateType = $request->candidate_type ?? 'new';

        // 🎯 Role Mapping
        $roleMap = [
            'Delivery' => ['delivery', 'delivery boy', 'delivery executive', 'driver', 'courier'],
            'Nurse / Compounder' => ['nurse'],
            'Sales' => ['sales', 'business development', 'telesales', 'sales executive'],
            'Driver' => ['driver', 'cab', 'auto', 'uber', 'ola'],
            'Mechanic' => ['mechanic'],
            'Cook / Chef' => ['cook', 'chef', 'kitchen'],
            'Waiter / Steward' => ['waiter', 'steward'],
            'Labour/Helper' => ['helper', 'labour', 'loader'],
            'Carpenter' => ['carpenter'],
            'Customer Support / TeleCaller' => ['telecaller', 'customer support', 'bpo'],
            'Video Editor' => ['video editor'],
            'Warehouse / Logistics' => ['warehouse', 'picker', 'packer', 'logistics'],
            'Accountant' => ['account', 'finance'],
            'Technician' => ['technician'],
            'Receptionist' => ['receptionist'],
            'Manufacturing' => ['production', 'welder'],
            'Electrician' => ['electrician'],
            'Plumber' => ['plumber'],
            'Refrigerator & AC Technician' => ['ac', 'refrigerator'],
            'Recruiter / HR / Admin' => ['hr', 'recruiter', 'admin'],
            'Back Office / Data Entry' => ['data entry', 'back office'],
            'Digital Marketing' => ['digital marketing', 'seo'],
            'Graphic / Web Designer' => ['designer', 'graphic'],
            'IT / Hardware / Network Engineer' => ['network', 'hardware'],
            'Marketing' => ['marketing'],
            'Cashier' => ['cashier'],
            'Peon' => ['peon', 'office boy'],
            'Housekeeping' => ['housekeeping'],
            'IT / Software / Data Analyst' => ['software', 'developer', 'data analyst'],
        ];

        $query = NewImportCandidate::select(
            'id',
            'name',
            'mobile',
            'designation',
            'location'
        );

        $query1 = Candidate::select(
            'id',
            'name',
            'mobile',
            'current_title as designation',
            'city as location'
        );

        if ($role) {
            $keywords = $roleMap[$role] ?? [$role];
            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->orWhere('designation', 'like', $word . '%');
                }
            });
            $query1->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->orWhere('current_title', 'like', $word . '%');
                }
            });
        }

        if ($location) {
            $query->where('location', 'like', $location . '%');
            $query1->where('city', 'like', $location . '%');
        }

        if ($candidateType === 'new') {

            $mergedCandidatesView = $query
                ->orderBy('id', 'desc')
                ->paginate(10)
                ->through(fn($item) => [
                    'id' => $item->id,
                    'name' => $item->name,
                    'mobile' => $item->mobile,
                    'designation' => $item->designation,
                    'location' => $item->location,
                    'type' => 'New Candidate',
                ]);
        } elseif ($candidateType === 'existing') {

            $mergedCandidatesView = $query1
                ->orderBy('id', 'desc')
                ->paginate(10)
                ->through(fn($item) => [
                    'id' => $item->id,
                    'name' => $item->name,
                    'mobile' => $item->mobile,
                    'designation' => $item->designation,
                    'location' => $item->location,
                    'type' => 'Existing Candidate',
                ]);
        } else {

            $mergedCandidatesView = $query
                ->orderBy('id', 'desc')
                ->paginate(10)
                ->through(fn($item) => [
                    'id' => $item->id,
                    'name' => $item->name,
                    'mobile' => $item->mobile,
                    'designation' => $item->designation,
                    'location' => $item->location,
                    'type' => 'New Candidate',
                ]);
        }

        return view('pages.new_import_candidate.export_candidate_data', [
            'mergedCandidatesView' => $mergedCandidatesView,
            'mergedCount' => $mergedCandidatesView->total(),
            'candidateType' => $candidateType,
            'role' => $role,
            'location' => $location
        ]);
    }



    public function exportNewCandidateData(Request $request)
    {
        $role = $request->input('role');
        $location = $request->input('location');
        $candidateType = $request->candidate_type ?? 'new';

        // 🎯 Role Map
        $roleMap = [
            'Delivery' => ['delivery', 'delivery boy', 'delivery executive', 'driver', 'courier'],
            'Nurse / Compounder' => ['nurse'],
            'Sales' => ['sales', 'business development', 'telesales', 'sales executive'],
            'Driver' => ['driver', 'cab', 'auto', 'uber', 'ola'],
            'Mechanic' => ['mechanic'],
            'Cook / Chef' => ['cook', 'chef', 'kitchen'],
            'Waiter / Steward' => ['waiter', 'steward'],
            'Labour/Helper' => ['helper', 'labour', 'loader'],
            'Carpenter' => ['carpenter'],
            'Customer Support / TeleCaller' => ['telecaller', 'customer support', 'bpo'],
            'Video Editor' => ['video editor'],
            'Warehouse / Logistics' => ['warehouse', 'picker', 'packer', 'logistics'],
            'Accountant' => ['account', 'finance'],
            'Technician' => ['technician'],
            'Receptionist' => ['receptionist'],
            'Manufacturing' => ['production', 'welder'],
            'Electrician' => ['electrician'],
            'Plumber' => ['plumber'],
            'Refrigerator & AC Technician' => ['ac', 'refrigerator'],
            'Recruiter / HR / Admin' => ['hr', 'recruiter', 'admin'],
            'Back Office / Data Entry' => ['data entry', 'back office'],
            'Digital Marketing' => ['digital marketing', 'seo'],
            'Graphic / Web Designer' => ['designer', 'graphic'],
            'IT / Hardware / Network Engineer' => ['network', 'hardware'],
            'Marketing' => ['marketing'],
            'Cashier' => ['cashier'],
            'Peon' => ['peon', 'office boy'],
            'Housekeeping' => ['housekeeping'],
            'IT / Software / Data Analyst' => ['software', 'developer', 'data analyst'],
        ];

        // 🧠 Role detection function
        $getRole = function ($designation) use ($roleMap) {
            $designation = strtolower($designation);

            foreach ($roleMap as $category => $keywords) {
                foreach ($keywords as $word) {
                    if (str_contains($designation, strtolower($word))) {
                        return $category;
                    }
                }
            }
            return 'Other';
        };

        $query = NewImportCandidate::select('id', 'name', 'mobile', 'designation', 'location');
        $query1 = Candidate::select('id', 'name', 'mobile', 'current_title as designation', 'city as location');

        if ($location) {
            $query->where('location', 'like', $location . '%');
            $query1->where('city', 'like', $location . '%');
        }
        if ($role) {
            $keywords = array_slice($roleMap[$role] ?? [$role], 0, 2);

            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->orWhere('designation', 'like', $word . '%');
                }
            });

            $query1->where(function ($q) use ($keywords) {
                foreach ($keywords as $word) {
                    $q->orWhere('current_title', 'like', $word . '%');
                }
            });
        }
        $limit = 50000;

        if ($candidateType === 'new') {

            $data = $query->limit($limit)->get()->map(fn($item) => [
                $item->id,
                $item->name,
                $item->mobile,
                $getRole($item->designation), // ✅ mapped role
                $item->location,
                'New Candidate'
            ]);
        } elseif ($candidateType === 'existing') {

            $data = $query1->limit($limit)->get()->map(fn($item) => [
                $item->id,
                $item->name,
                $item->mobile,
                $getRole($item->designation),
                $item->location,
                'Existing Candidate'
            ]);
        } else {

            $new = $query->limit($limit)->get()->map(fn($item) => [
                $item->id,
                $item->name,
                $item->mobile,
                $getRole($item->designation),
                $item->location,
                'New Candidate'
            ]);

            $existing = $query1->limit($limit)->get()->map(fn($item) => [
                $item->id,
                $item->name,
                $item->mobile,
                $getRole($item->designation),
                $item->location,
                'Existing Candidate'
            ]);

            $data = $new->merge($existing);
        }

        return Excel::download(new NewCandidateExport($data), 'candidates.xlsx');
    }


    public function getRolesByLocation(Request $request)
    {
        $location = $request->input('location');
        $firstPipeline = Pipeline::orderBy('created_at', 'asc')->first();
        $startYear = $firstPipeline
            ? Carbon::parse($firstPipeline->created_at)->startOfYear()
            : Carbon::create(2007, 1, 1)->startOfDay();
        $endYear = Carbon::now()->subYears(1)->endOfYear();
        $newRoles = NewImportCandidate::where('location',  'like', '%' . $location . '%')
            ->pluck('designation')
            ->toArray();
        $existingRoles = Pipeline::where('stage', 'rejected')->whereHas('candidate', function ($q) use ($location) {
            $q->where('city', $location);
        })->where('software_category', 'offrole')->whereBetween('created_at', [$startYear, $endYear])->with('candidate:id,current_title,city')
            ->get()
            ->pluck('candidate.current_title')
            ->filter()
            ->toArray();
        $roles = array_unique(array_merge($newRoles, $existingRoles));
        return response()->json(array_values($roles));
    }

    public function getLocationByCandidateType(Request $request)
    {
        $candidateType = $request->input('candidate_type');

        if ($candidateType === 'new') {

            $locations = NewImportCandidate::whereNotNull('location')
                ->where('location', '!=', '')
                ->select('location')
                ->groupBy('location') // ⚡ faster than distinct
                ->orderBy('location')
                ->limit(200)
                ->pluck('location')
                ->toArray();
        } elseif ($candidateType === 'existing') {

            // 🚀 FASTEST APPROACH (no sorting before limit)
            $locations = Candidate::whereNotNull('current_location')
                ->where('current_location', '!=', '')
                ->limit(1000) // take small chunk first
                ->pluck('current_location')
                ->map(fn($loc) => trim($loc))
                ->filter()
                ->unique()
                ->sort()
                ->take(200)
                ->values()
                ->toArray();
        } else {

            $newLocations = NewImportCandidate::whereNotNull('location')
                ->where('location', '!=', '')
                ->limit(1000)
                ->pluck('location');

            $existingLocations = Candidate::whereNotNull('current_location')
                ->where('current_location', '!=', '')
                ->limit(1000)
                ->pluck('current_location');

            $locations = $newLocations
                ->merge($existingLocations)
                ->map(fn($loc) => trim($loc))
                ->filter()
                ->unique()
                ->sort()
                ->take(200)
                ->values()
                ->toArray();
        }

        return response()->json($locations);
    }

    public function searchPosition(Request $request)
    {
        $search     = trim($request->search);
        $positionId = trim($request->position_id);
        $candidateId = $request->candidate_id; // blade se pass karo

        $pipeline_position = Pipeline::where('candidate_id', $candidateId)
            ->pluck('position_id')
            ->toArray();

        $softwareCategory = Auth::user()->software_category ?? 'onrole';
        $user    = User::find(Auth::user()->id);

        $query = Position::with('portalResponse')
            ->where('is_active', '1')
            ->where('software_category', $softwareCategory)
            ->whereNotIn('id', $pipeline_position)
            ->orderBy('id', 'DESC');

        if (Auth::user()->role !== 'admin') {
            $teamIds = [Auth::user()->id, ...$user->ascendantIds(), ...$user->descendantIds()];
            $query->whereIn('created_by', $teamIds);
        }

        if (!empty($positionId) && is_numeric($positionId)) {
            $query->where('id', $positionId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('position_name', 'LIKE', "%{$search}%")
                    ->orWhere('locations',      'LIKE', "%{$search}%")
                    ->orWhere('openings',       'LIKE', "%{$search}%");
            });
        }

        $Positions = $query->paginate(100);

        if (in_array($softwareCategory, ['partner', 'franchise-onrole'])) {
            return view('partner.pages.candidate.position_list_pipeline', compact('Positions'));
        }

        return view('pages.candidate.position_list_pipeline', compact('Positions'));
    }

    public function addNewCandidateModel(Request $request)
    {
        $users = User::get();
        $positions = Position::get();
        $sources = Source::get();
        $degrees = Degree::get();
        $languages = Language::get();
        $industries = Industry::get();
        $countries = Country::get();
        $cities = Cities::get();
        $position = $request->position;
        $positionDetails = Position::where('id', $position)->first();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.add_new_candidate', compact('users', 'positions', 'sources', 'degrees', 'languages', 'industries', 'countries', 'cities', 'positionDetails'));
        }
        return view('pages.position.add_new_candidate', compact('users', 'positions', 'sources', 'degrees', 'languages', 'industries', 'countries', 'cities', 'positionDetails'));
    }

    public function candidateStoreFromPosition(Request $request)
    {
        // return $request->all();
        $request->validate([
            "name" => 'required',
            "nationality" => 'required',
            "contact" => 'required',
            "email" => 'required',
            "source" => 'required',
            "notice_period" => 'required',
            "location" => 'required',
            "experience" => 'required',
            "salary_type" => 'required',
            "relocate" => 'required',
            "communication" => 'required',
            "date_of_birth" => 'required',
            "country" => 'required',
            "state" => 'required',
            "city" => 'required',
            "address" => 'required',
        ]);
        // $candidate = Candidate::where(['email' => $request->email])->first();
        // $candidate = isset($candidate) ? $candidate : new Candidate();
        $candidateExist = Candidate::where('email', $request->email)->first();
        if ($candidateExist) {
            // return response()->json(['error' => 'Candidate with this email already exists.'], 400);
            return redirect()->back()->with('error', 'Candidate with this email already exists.');
        }
        $candidate = new Candidate();
        $candidate->name = $request->name;
        $candidate->mobile = $request->contact;
        $candidate->email = $request->email;
        $candidate->is_local = $request->nationality;
        $candidate->experience = $request->experience;
        $candidate->current_company = $request->company_name;
        $candidate->current_title = $request->designation;
        $city = Cities::find($request->city);
        $candidate->current_location = $city->name ?? '';
        $candidate->preferred_location = $request->location;
        $country = Country::find($request->country);
        $candidate->country = $country->name;
        $state = State::find($request->state);
        $candidate->state = $state->name ?? '';
        $candidate->city = $city->name ?? '';
        $candidate->address = $request->address;
        $candidate->pin_code = $request->postel_code;
        $candidate->highest_qualification = $request->education_name;
        $candidate->highest_qualification_type = $request->education_type;
        $candidate->highest_qualification_year = $request->education_year;
        // to calculate total experience //
        $experienceYear = $request->total_experience_year;
        $experienceMonth = $request->total_experience_month;
        $totalExperience = $experienceYear . '.' . $experienceMonth;
        $candidate->total_experience = $totalExperience;

        $candidate->date_of_birth = $request->date_of_birth;
        $candidate->is_relocate = $request->relocate;
        $candidate->salary_type = $request->salary_type;
        $candidate->is_active = 1;
        $currentSalaryInLakh = (int) $request->current_salary_lakh;
        $currentSalaryInThousand = (int) $request->current_salary_thousand;
        $result = $currentSalaryInLakh + $currentSalaryInThousand;
        $result = (string) $result;
        $candidate->current_salary = $result;
        $candidate->expected_salary = $request->expected_salary;
        $candidate->marital_status = $request->marital_status;
        $candidate->industry = $request->industry;
        $language = implode(',', $request->language);
        $candidate->languages = $language ?? '';
        $candidate->notice_period = $request->notice_period;
        $candidate->gender = $request->gender;
        $candidate->communication = $request->communication;
        $skills = implode(',', $request->skills);
        $candidate->skills = $skills ?? '';
        $candidate->source = $request->source;
        if ($request->hasFile('resume')) {
            $filepath = time() . '_' . rand() . '.pdf';
            Storage::disk('public_uploads')->put('candidate_resume/' . $filepath, file_get_contents($request->file('resume')));
            $base_path = str_replace('src', '', base_path());
            $temppdfpath = $base_path . "/candidate_resume/" . $filepath;
            $convertedpdfpath = convertPdfVersion($temppdfpath);
            if (!empty($convertedpdfpath) && file_exists($convertedpdfpath) && filesize($convertedpdfpath) > 0) {
                Storage::disk('s3')->put('candidate_resume/' . $filepath, file_get_contents($convertedpdfpath), 'public');
                unlink($convertedpdfpath);
            } else {
                Storage::disk('s3')->put('candidate_resume/' . $filepath, file_get_contents($temppdfpath), 'public');
            }
            unlink($temppdfpath);
            $candidate->resume_file = $filepath;
        }
        $candidate->last_company = $request->last_company;
        $candidate->last_ctc = $request->last_ctc;
        $candidate->pan_card = $request->pan;
        $candidate->aadhar_card = $request->aadhar;
        $candidate->created_by = Auth::user()->id;
        $candidate->resume_parser_json = $request->json_row;
        $candidate->software_category = Auth::user()->software_category ?? 'onrole';
        $candidate->save();

        $candidateId = $candidate->id;
        $positionId = $request->position_id;
        $job = Position::find($positionId);
        $existingPipelineCandidateIds = Pipeline::where('position_id', $positionId)
            ->where('candidate_id', $candidateId)->first();
        if ($existingPipelineCandidateIds) {
            return redirect()->back()->with('error', 'Candidate already exists in the pipeline.');
        }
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
        $pipeline = new Pipeline();
        $pipeline->position_id = $positionId;
        $pipeline->stage = 'sourcing';
        $pipeline->candidate_id = $candidateId;
        $pipeline->created_by = Auth::user()->id;
        $pipeline->owner = Position::find($positionId)->created_by;
        $pipeline->software_category = Auth::user()->software_category ?? 'onrole';
        $pipeline->matching_percentage = $similarityScore;
        $pipeline->save();
        return redirect()->back()->with('success', 'Candidate added successfully from position to pipeline.');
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


    public function reapproachList(Request $request)
    {
        $softwareCategory = Auth::user()->software_category ?? 'onrole';

        $query = Pipeline::with(['candidate', 'position.findClientGet'])
            ->join('candidates', 'pipelines.candidate_id', '=', 'candidates.id')
            ->join('positions', 'pipelines.position_id', '=', 'positions.id')
            ->where('pipelines.stage', 'joined')
            ->where('pipelines.software_category', $softwareCategory)
            ->whereDate('pipelines.joining_date', '<=', Carbon::now()->subDays(120));

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('candidates.name', 'like', "%{$search}%")
                    ->orWhere('candidates.mobile', 'like', "%{$search}%")
                    ->orWhere('candidates.email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('position')) {
            $query->where('positions.position_name', $request->position);
        }

        if ($request->filled('location')) {
            $query->where('positions.city', $request->location);
        }

        $pipelines = $query->orderBy('pipelines.joining_date', 'desc')
            ->select('pipelines.*')
            ->paginate(50);

        // Fetch distinct values for filter dropdowns (only for candidates joined > 120 days ago)
        $distinctPositions = Pipeline::join('positions', 'pipelines.position_id', '=', 'positions.id')
            ->where('pipelines.stage', 'joined')
            ->where('pipelines.software_category', $softwareCategory)
            ->whereDate('pipelines.joining_date', '<=', Carbon::now()->subDays(120))
            ->distinct()
            ->pluck('positions.position_name')
            ->filter()
            ->toArray();

        $distinctLocations = Pipeline::join('positions', 'pipelines.position_id', '=', 'positions.id')
            ->where('pipelines.stage', 'joined')
            ->where('pipelines.software_category', $softwareCategory)
            ->whereDate('pipelines.joining_date', '<=', Carbon::now()->subDays(120))
            ->distinct()
            ->pluck('positions.city')
            ->filter()
            ->toArray();

        if (Auth::user()->software_category === 'partner' || Auth::user()->software_category === 'franchise-onrole') {
            return view('partner.pages.candidate.candidate_reapproach_list', compact('pipelines', 'distinctPositions', 'distinctLocations'));
        }

        return view('pages.candidate.candidate_reapproach_list', compact('pipelines', 'distinctPositions', 'distinctLocations'));
    }

    public function getReapproachPositions(Request $request)
    {
        $candidateId = $request->candidate_id;
        $currentClientId = $request->current_client_id;
        $queryText = $request->input('query');
        $posId = $request->input('position_id');

        $pipeline_position = Pipeline::where('candidate_id', $candidateId)->pluck('position_id')->toArray();

        $user = User::find(Auth::user()->id);
        $teamIds = [Auth::user()->id];
        if (Auth::user()->role !== "admin") {
            $ascendantIds = $user->ascendantIds();
            $descendantIds = $user->descendantIds();
            $teamIds = array_merge($teamIds, $ascendantIds, $descendantIds);
        } else {
            $descendantIds = $user->descendantIds();
            $teamIds = array_merge($teamIds, $descendantIds);
        }

        $PositionsQuery = Position::with('portalResponse')
            ->whereNotIn('id', $pipeline_position)
            ->where('client_id', '!=', $currentClientId) // EXCLUDE CURRENT CLIENT
            ->whereIn('created_by', $teamIds)
            ->where([
                'is_active' => '1',
                'software_category' => (Auth::user()->software_category ?? 'onrole')
            ]);

        if (!empty($queryText)) {
            $PositionsQuery->where(function ($q) use ($queryText) {
                $q->where('position_name', 'like', "%{$queryText}%")
                    ->orWhere('city', 'like', "%{$queryText}%");
            });
        }

        if (!empty($posId)) {
            $PositionsQuery->where('id', $posId);
        }

        $Positions = $PositionsQuery->orderBy('id', 'DESC')->get();
        if (Auth::user()->software_category === 'partner' || Auth::user()->software_category === 'franchise-onrole') {
            return view('partner.pages.candidate.position_list_pipeline', compact('Positions'));
        }
        return view('pages.candidate.position_list_pipeline', compact('Positions'));
    }

    public function addReapproachPipeline(Request $request)
    {
        try {
            $curQuarter = ceil(date('n') / 3);
            $curYear = date('Y');
            $stages = (new Position())->stagesArr;
            $positionIds = $request->positionIds ?? [];
            $candidateId = $request->candidateId;
            $candidate = Candidate::find($candidateId);
            if (!$candidate) {
                return response()->json(['status' => false, 'message' => 'Candidate not found'], 404);
            }

            foreach ($positionIds as $positionId) {
                $pipe = new Pipeline();
                $pipe->position_id = $positionId;
                $pipe->stage = $stages[0] ?? 'sourcing';
                $pipe->candidate_id = $candidate->id;
                $pipe->created_by = auth()->id();
                $pipe->owner = $candidate->created_by;
                $pipe->cre_quarter = $curQuarter;
                $pipe->cre_quarter_year = $curYear;
                $pipe->software_category = auth()->user()->software_category ?? 'onrole';
                $pipe->is_reapproached = 1; // Mark candidate as reapproached!
                $pipe->save();
            }

            return response()->json([
                'status' => true,
                'message' => 'Candidate Successfully Added To Pipeline'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function getCandidatesByID($id)
    {
        $c = Candidate::find($id);
        return response()->json($c);
    }

    public function allottedAddToPipeline(Request $request)
    {

        $request->validate([
            'candidate_id' => 'required|integer|exists:candidates,id',
            'position_id'  => 'required|integer|exists:positions,id',
        ]);

        $exists = Pipeline::where('candidate_id', $request->candidate_id)->where('position_id', $request->position_id)->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'Candidate already added to this position!'
            ], 409);
        }

        Pipeline::create([
            'candidate_id' => $request->candidate_id,
            'position_id'  => $request->position_id,
            'stage'        => 'sourcing',
            'created_by'   => Auth::user()->id,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Candidate successfully added to pipeline!'
        ]);
    }
}
