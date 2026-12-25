<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Portalresponse;
use App\Models\Position;
use App\Models\JobPostingModel;
use App\Models\JobsToClickIndia;
use App\Models\MonsterPostedJob;
use App\Models\SendToBuiltin;
use App\Models\Shine;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class XmlController extends Controller
{

    public function __construct()
    {
        $this->apply_button_url = "https://happiestresume.com/job-description/";
    }


    public function sendtohelper($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            $address = "$job->city, $job->states, $job->countries";
            DB::table('send_to_my_job_helper')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'job_id' => $job->id,
                    'positionName' => $job->position_name,
                    'jobType' => $job->job_type,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'skills' => $job->skill_set,
                    'country' => $job->countries,
                    'state' => $job->states,
                    'city' => $job->city,
                    'closeDate' => $job->close_date,
                    'minYearExp' => $job->min_year_exp,
                    'job_description' => $job->job_description,
                    'apply_button_url' => "https://happiestresume.com/job-description/$job->id/my_job_helper",
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact' => $job->person_contact,
                    'person_email' => $job->person_email,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at
                ]
            );


            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            $job_posting->my_job_helper = 1;
            $job_posting->save();

            $response = new Portalresponse();
            $response->portal = 'my_job_helper';
            $response->is_success = 1;
            $response->response = 'Job Posted In My Job Helper Portal';
            $response->job_id = $job_id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'my_job_helper';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }


    public function sendToziprecruiter($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            $address = "$job->city, $job->states, $job->countries";
            DB::table('ziprecuiter_posted_jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'job_id' => $job->id,
                    'positionName' => $job->position_name,
                    'job_description' => $job->job_description,
                    'apply_button_url' => $this->apply_button_url . $job->id . '/ziprecruiter',
                    'address_address' => $address,
                    'jobType' => $job->job_type,
                    'experience' => $job->experience,
                    'education' => $job->education,
                    'pay_type' => $job->pay_type,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at,
                ]
            );


            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            $job_posting->ziprecruiter = 1;
            $job_posting->save();

            $response = new Portalresponse();
            $response->portal = 'ziprecruiter';
            $response->is_success = 1;
            $response->response = 'Job Posted In Ziprecruiter Portal';
            $response->job_id = $job_id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'ziprecruiter';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendtotimesascent($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_timesascent_jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'maxYearExp'          => $job->max_year_exp,
                    'pay_type'             => $job->pay_type,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at,
                ]
            );


            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->timesascent = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'Times Ascent USA';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Times Ascent USA Jobs';
            $response->job_id = $job_id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'Times Ascent USA';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }


    public function sendtotanqeeb($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_tanqeeb_jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'maxYearExp'          => $job->max_year_exp,
                    'payType'             => $job->pay_type,
                    'salaryType'          => $job->salary_type,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at,
                ]
            );


            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->tanqeeb = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'Tanqeeb UAE';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Tanqeeb UAE Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'Tanqeeb UAE';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }


    public function sendtoadzunaUSA($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);

            DB::table('send_to_adzuana_usa')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at,
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->adzunausa = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'adzuna usa';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in adzuna India Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'adzuna usa';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendtoadzuna($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);

            DB::table('send_to_adzuana_india')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at,
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->adzuna = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'adzuna india';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in adzuna India Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'adzuna india';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendtoCvlibrary($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            $skilset = json_encode($job->skills);

            DB::table('send_to_cvlibrary')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $skilset,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at,
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->CVLibaray = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'cvlibrary';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Cvlibrary Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'cvlibrary';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToEasyHireJob($job_id)
    {
        $job = Position::findOrFail($job_id);
        try {
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://interview.easyhire.me/rest-login',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => 'email=bhavna@happiestresume.com&password=Happiest@123',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/x-www-form-urlencoded'
                ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);
            $api_access_token = json_decode($response);
            $min_sal = intval($job->minSalary / 82);
            $max_sal = intval($job->maxSalary / 82);
            if (isset($api_access_token)) {
                $url = "https://interview.easyhire.me/jobs";
                $data = [
                    'company' => "Happiest Resume",
                    'titleValues' => [
                        [
                            'language' => 'en',
                            'value' => $job->position_name,
                        ],
                    ],
                    'location' => $job->countries,
                    'descriptionValues' => [
                        [
                            'language' => 'en',
                            'value' => $job->job_description,
                        ],
                    ],
                    'positions' => $job->openings,
                    'requirementsValues' => [
                        [
                            'language' => 'en',
                            'value' => $job->openings,
                        ],
                    ],
                    'isPublic' => true,
                    'salaryRange' => [
                        'min' => $job->min_salary,
                        'max' => $job->max_salary,
                        'currency' => 'usd',
                    ],
                ];
                // return $data;
                $curl = curl_init($url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_HTTPHEADER, array("x-easyhire-authtoken:" . $api_access_token));
                curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));

                $response = curl_exec($curl);
                curl_close($curl);
                DB::table('easyhire_jobposting_response')->insert(
                    array(
                        'position_id' => $job_id,
                        'easyhire_response' => $response,
                    )
                );

                return 1;
            } else {
                return 0;
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function sendToJobisite($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_jobisite')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'job_id' => $job->id,
                    'positionName' => $job->position_name,
                    'job_description' => $job->job_description,
                    'country' => $job->countries,
                    'state' => $job->states,
                    'city' => $job->city,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'clientImage' => $job->clientImage,
                    'aboutClient' => $job->aboutClient,
                    'skills' => $job->skill_set,
                    'jobType' => $job->job_type,
                    'closeDate' => $job->close_date,
                    'minYearExp' => $job->min_year_exp,
                    'expire_on' => $job->close_date,
                    'apply_button_url' => "https://happiestresume.com/job-description/$job->id",
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact' => $job->person_contact,
                    'person_email' => $job->person_email,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'jobisite';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Jobisite Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'jobisite';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendtowhatsjob($job_id) //whatsjoB india
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_whatsjob_india')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'job_id' => $job->id,
                    'positionName' => $job->position_name,
                    'job_description' => $job->job_description,
                    'country' => $job->countries,
                    'state' => $job->states,
                    'city' => $job->city,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'skills' => $job->skill_set,
                    'minYearExp' => $job->min_year_exp,
                    'clientImage' => $job->clientImage ?? '-',
                    'aboutClient' => $job->aboutClient ?? '-',
                    'closeDate' => $job->close_date,
                    'apply_button_url' => "https://happiestresume.com/job-description/$job->id",
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact' => $job->person_contact,
                    'person_email' => $job->person_email,
                    'postalCode' => $job->postal_code,
                    'jobType' => $job->job_type,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->whatsjob = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'whatsjob india';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in WhatsJob India';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'whatsjob india';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendtowhatsjobUSA($job_id) //whatsjoB USA
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_whatsjob_usa')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'job_id' => $job->id,
                    'positionName' => $job->position_name,
                    'job_description' => $job->job_description,
                    'country' => $job->countries,
                    'state' => $job->states,
                    'city' => $job->city,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'skills' => $job->skill_set,
                    'minYearExp' => $job->min_year_exp,
                    'closeDate' => $job->close_date,
                    'clientImage' => $job->clientImage ?? '-',
                    'aboutClient' => $job->aboutClient ?? '-',
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact' => $job->person_contact,
                    'person_email' => $job->person_email,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->whatsjobusa = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'whatsjob USA';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in whatsjobs USA Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'whatsjob USA';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }


    public function sendTojobvertise($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_jobvertise')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->job_vertise = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'job_vertise';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in jobvertise Inter Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'job_vertise';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function LinkedinAts($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('SendTOlinkedinATS_Jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'job_id' => $job->id,
                    'positionName' => $job->position_name,
                    'closeDate' => $job->close_date,
                    'jobType' => $job->job_type,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'job_description' => null,
                    'company_name' => 'White Force Outsourcing Pvt Ltd',
                    'apply_button_url' => $this->apply_button_url . $job->id . '/linkedin_ats',
                    'skillSet' => $job->skill_set,
                    'city' => $job->city,
                    'state' => $job->states,
                    'country' => $job->countries,
                    'postal_code' => $job->postal_code,
                    'address_address' => $job->city . '-' . $job->states . '-' . ($job->countries ?? null),
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact' => $job->person_contact,
                    'person_email' => $job->person_email,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at,
                    'minYearExp' => $job->min_year_exp,
                    'maxYearExp' => $job->max_year_exp,
                    'industry' => $job->industry,
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->linkedin_paid = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'Linkedin Ats';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Linkedin Ats Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'Linkedin Ats';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendtodrjobs($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('SendTOdr_Jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'job_id' => $job->id,
                    'positionName' => $job->position_name,
                    'closeDate' => $job->close_date,
                    'jobType' => $job->job_type,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'job_description' => null,
                    'company_name' => 'White Force Outsourcing Pvt Ltd',
                    'apply_button_url' => $this->apply_button_url . $job->id . '/drjobs',
                    'skillSet' => $job->skill_set,
                    'city' => $job->city,
                    'state' => $job->states,
                    'country' => $job->countries ?? 'India',
                    'postal_code' => $job->postal_code,
                    'address_address' => $job->city . '-' . $job->states . '-' . ($job->countries ?? null),
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact' => $job->person_contact,
                    'person_email' => $job->person_email,
                    'minYearExp' => $job->min_year_exp,
                    'maxYearExp' => $job->max_year_exp,
                    'industry' => $job->industry,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at,
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->drjobs = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'drjobs';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in DrJobs India';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'drjobs';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToCareerjet($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('SendTOcareer_Jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'job_id' => $job->id,
                    'positionName' => $job->position_name,
                    'closeDate' => $job->close_date,
                    'jobType' => $job->job_type,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'job_description' => null,
                    'company_name' => 'White Force Outsourcing Pvt Ltd',
                    'apply_button_url' =>  $this->apply_button_url . $job->id . '/Careerjet',
                    'skillSet' => $job->skill_set,
                    'location' => $job->city . '-' . $job->states . '-' . ($job->countries ?? null),
                    'minYearExp' => $job->min_year_exp,
                    'maxYearExp' => $job->max_year_exp,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact' => $job->person_contact,
                    'person_email' => $job->person_email,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->careerjet = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'careerjet';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in CareerJet Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'careerjet';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToJooble($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('SendTOjooble_Jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName' => $job->position_name,
                    'closeDate' => $job->close_date,
                    'jobType' => $job->job_type,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'job_description' => null,
                    'company_name' => 'White Force Outsourcing Pvt Ltd',
                    'apply_button_url' => $this->apply_button_url . $job->id . '/Jooble',
                    'skillSet' => $job->skill_set,
                    'country' => $job->countries ?? 'India',
                    'state' => $job->states,
                    'city' => $job->city,
                    'currency' => $job->salary_type ?? 'r',
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact' => $job->person_contact,
                    'person_email' => $job->person_email,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->jooble = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'jooble';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Jooble Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'jooble';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToIndeed($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('SendTOIndeed_Jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName' => $job->position_name,
                    'closeDate' => $job->close_date,
                    'jobType' => $job->job_type,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'job_description' => $job->job_description,
                    'company_name' => 'White Force Outsourcing Pvt Ltd',
                    'apply_button_url' => $this->apply_button_url . $job->id . '/indeed',
                    'skillSet' => $job->skill_set,
                    'city_indeed' => $job->city,
                    'state_indeed' => $job->states,
                    'country_indeed' => $job->countries ?? 'India',
                    'postal_code_indeed' => $job->postal_code,
                    'industry' => $job->industry,
                    'eduQualification' => $job->edu_qualification,
                    'minYearExp' => $job->min_year_exp,
                    'maxYearExp' => $job->max_year_exp,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact' => $job->person_contact,
                    'person_email' => $job->person_email,
                    'job_service' => null,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->indeed = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'indeed';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Indeed Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'indeed';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendTonoukri($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('Send_to_Naukris')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'closeDate'           => $job->close_date,
                    'jobType'             => $job->job_type,
                    'Minimum_Salary'      => $job->min_salary,
                    'Maximum_Salary'      => $job->max_salary,
                    'job_description'     => $job->job_description,
                    'skills'              => $job->skill_set,
                    'Industry_Mapping'    => $job->Industry_Mapping,
                    'Functional_Area'     => $job->Functional_Area,
                    'Minimum_Experience'  => $job->min_year_exp,
                    'Maximum_Experience'  => $job->max_year_exp,
                    'UG_Qualifications'   => $job->edu_qualification,
                    'UG_Specializations'  => $job->specification,
                    'PG_Qualifications'   => $job->edu_qualification,
                    'PG_Specializations'  => $job->specification,
                    'noukri_City'         => $job->city,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'apply_button_url'    => $job->apply_button_url ?? '-',
                    'Functional_role'     => $job->industry,
                    'naukri_job_type'     => $job->job_type,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            $job_posting->naukri = 1;
            $job_posting->save();

            $response = new Portalresponse();
            $response->portal = 'naukri';
            $response->is_success = 1;
            $response->response = 'Job Posted In Naukri Portal';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'naukri';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToJobisjob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_jobisjobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'closeDate'           => $job->close_date,
                    'jobType'             => $job->job_type,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'job_description'     => null,
                    'apply_button_url'    => $this->apply_button_url . $job->id . '/job_is_job',
                    'skillSet'            => $job->skill_set,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'minYearExp'          => $job->min_year_exp,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            $job_posting->jobisjob = 1;
            $job_posting->save();

            $response = new Portalresponse();
            $response->portal = 'jobIsJob';
            $response->is_success = 1;
            $response->response = 'Job Posted In Job is Job Portal';
            $response->job_id = $job->id;
            $response->save();
            return 1;
        } catch (\Exception $e) {
            $response = new Portalresponse();
            $response->portal = 'jobIsJob';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToPostjobsfree($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('SendToPostjobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skillSet'            => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => null,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'apply_button_url'    => $this->apply_button_url . $job->id . '/post_job_free',
                    'postal_code'         => $job->postal_code,
                    'salary'               => $job->min_salary . '-' . $job->max_salary,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            $job_posting->postjobfree = 1;
            $job_posting->save();


            $response = new Portalresponse();
            $response->portal = 'post_job_free';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in post_job_free Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'post_job_free';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToJobsora($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_jobsora_india')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            $job_posting->Jobsora = 1;
            $job_posting->save();


            $response = new Portalresponse();
            $response->portal = 'Jobsora';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Jobsora Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'Jobsora';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToLearn4Good($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_learn4good')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            $job_posting->learn4good = 1;
            $job_posting->save();


            $response = new Portalresponse();
            $response->portal = 'learn4good';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in learn4good Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'learn4good';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToJobgrin($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_jobgrin')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'job_id'               => $job->id,
                    'positionName'         => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'               => $job->skill_set,
                    'country'              => $job->countries,
                    'state'                => $job->states,
                    'city'                 => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'         => $job->min_year_exp,
                    'job_description'      => $job->job_description,
                    'contact_person_name'  => $job->contact_person_name,
                    'person_contact'       => $job->person_contact,
                    'person_email'         => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            $job_posting->jobgrin = 1;
            $job_posting->save();


            $response = new Portalresponse();
            $response->portal = 'jobgrin';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in jobgrin Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'jobgrin';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToCareerBliss($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_careerbliss')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            $job_posting->careerbliss = 1;
            $job_posting->save();


            $response = new Portalresponse();
            $response->portal = 'careerbliss';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in careerbliss Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'careerbliss';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToTheIndiaJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_the_india_job')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'indiajob';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in The india Job Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'indiajob';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToJobRapido($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_jobrapido')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'jobrapido';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Jobrapido Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'jobrapido';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToTalentJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_talent_jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'talent';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Talent Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'talent';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToEluta($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_eluta')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'eluta';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Eluta Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'eluta';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToJobswype($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_jobswype')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $response = new Portalresponse();
            $response->portal = 'jobswype';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Jobswype Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'jobswype';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToWorkCircle($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_workcircle')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $response = new Portalresponse();
            $response->portal = 'workcircle';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Workcircle Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'workcircle';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }


    public function sendToJuju($job_id)
    {
        try {
            $job = Position::where('id', $job_id)->first();
            DB::table('send_to_juju')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $response = new Portalresponse();
            $response->portal = 'juju';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Juju Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'juju';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToEconJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_econ_jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $response = new Portalresponse();
            $response->portal = 'econ';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Econ Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'econ';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToCariJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_cari_jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $response = new Portalresponse();
            $response->portal = 'cari';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in cari Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'cari';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToBebeeJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_bebee_jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );


            $response = new Portalresponse();
            $response->portal = 'bebee';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in bebee Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'bebee';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }


    public function sendToJobinventoryJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_jobinventory')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'jobinventory';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Jobinventory Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'jobinventory';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToBuiltInJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_builtin')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'builtin';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Built-in Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'builtin';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToJazzHrJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_jazz_hr')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'postalCode'          => $job->postal_code,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'jazzhr';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Jazz-Hr Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'jazzhr';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToJobvertiseNationalJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);

            DB::table('send_to_jobvertise_national')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->job_vertise = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'jobvertise';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in jobvertise National Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'jobvertise';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToSercantoJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_sercanto')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'sercanto';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Sercanto Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'sercanto';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToShine($job_position_id)
    {
        try {
            $job = Position::find($job_position_id);
            $shine = Shine::where('job_id', $job_position_id)->first();

            if (!$job || !$shine) {
                throw new \Exception("Job or Shine data not found");
            }

            $username = "HSO";
            $password = "Login@2026";
            $basicAuth = base64_encode($username . ":" . $password);


            if (!$shine->industry_id) {
                throw new \Exception("Industry ID missing");
            }

            if ($shine->min_experience_id > $shine->max_experience_id) {
                throw new \Exception("Invalid experience range");
            }

            if ($shine->min_salary_id > $shine->max_salary_id) {
                throw new \Exception("Invalid salary range");
            }

            $shineCity = array_map('intval', explode(",", $shine->city_id));
            $shineFunctional = array_map('intval', explode(",", $shine->functional_area_id));
            $shineField = explode(",", $shine->study_field_grouping_id);
            $shineStudy = array_map('intval', explode(",", $shine->study_id));


            $qualification = [
                (int) ($shineField[0] ?? 0),
                $shineStudy,
                []
            ];


            $skills = is_array($job->skill_set)
                ? implode(',', $job->skill_set)
                : $job->skill_set;


            $data = [
                "jobtitle" => $job->position_name ?? '-',
                "description" => $job->job_description ?? '-',
                "industry" => (int) $shine->industry_id,
                "minexperience" => (int) $shine->min_experience_id,
                "maxexperience" => (int) $shine->max_experience_id,
                "salarymin" => (int) $shine->min_salary_id,
                "salarymax" => (int) $shine->max_salary_id,
                "combo_flag" => false,
                "location" => $shineCity,
                "functional_area" => $shineFunctional,
                "skills" => $skills,
                "qualification_level_1" => $qualification,
                "externalapplyurl" => $this->apply_button_url . $job->id . '/shine',
                "uniquerefnum" => (string) $job->id,
            ];

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => "https://recruiter.shine.com/api/v4/job/",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => [
                    "Authorization: Basic " . $basicAuth,
                    "Content-Type: application/json"
                ],
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_TIMEOUT => 30,
            ]);

            $response = curl_exec($ch);
            if ($response === false) {
                throw new \Exception('Curl Error: ' . curl_error($ch));
            }

            $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if (str_contains($response, '<html')) {
                throw new \Exception("HTML response मिला → API failed");
            }

            $result = json_decode($response, true);

            if ($result && isset($result['detail'])) {
                preg_match('/(\d+)/', $result['detail'], $matches);
                $numericValue = (int) ($matches[1] ?? 0);

                if ($numericValue) {
                    DB::table("new_shine_job_ids")->insert([
                        'job_id' => $numericValue,
                        'position_id' => $job_position_id,
                    ]);
                }
            }

            Portalresponse::create([
                'portal' => 'shine',
                'is_success' => 1,
                'response' => $response,
                'job_id' => $job->id
            ]);

            return 1;
        } catch (\Exception $e) {

            Portalresponse::create([
                'portal' => 'shine',
                'is_success' => 0,
                'response' => $e->getMessage(),
                'job_id' => $job_position_id ?? 0
            ]);

            return 0;
        }
    }
    // public function sendToShine($job_position_id)
    // {
    //     try {
    //         $job = Position::find($job_position_id);
    //         $shine = Shine::where('job_id', $job_position_id)->first();

    //         $outputArray = [];
    //         $shineField = explode(",", $shine->study_field_grouping_id);
    //         $outputArray[] = (int)$shineField[0];
    //         $shineStudy = explode(",", $shine->study_id);
    //         $outputArray[] = array_map('intval', $shineStudy);

    //         $shineCity = explode(",", $shine->city_id);
    //         $shineFunctional = explode(",", $shine->functional_area_id);

    //         $ch = curl_init();
    //         $url = "https://recruiter.shine.com/api/v4/job/";
    //         $username = 'HSO';
    //         $password = 'White@12345';

    //         curl_setopt($ch, CURLOPT_URL, $url);
    //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    //         curl_setopt($ch, CURLOPT_HEADER, FALSE);
    //         curl_setopt($ch, CURLOPT_POST, TRUE);
    //         // $skils = json_encode($job->skillSet);
    //         $data = [
    //             "jobtitle" => $job->position_name ?? '-',
    //             "description" => $job->job_description ?? '-',
    //             "industry" => (int)$shine->industry_id ?? 0,
    //             "minexperience" => (int)$shine->min_experience_id ?? 0,
    //             "maxexperience" => (int)$shine->max_experience_id ?? 0,
    //             "salarymin" => (int)$shine->min_salary_id ?? 0,
    //             "combo_flag" => 5,
    //             "salarymax" => (int)$shine->max_salary_id ?? 0,
    //             "location" => array_map('intval', $shineCity),
    //             "functional_area" => array_map('intval', $shineFunctional),
    //             "skills" =>  json_encode($job->skill_set),
    //             "qualification_level_1" => $outputArray ?? [],
    //             'externalapplyurl' => $this->apply_button_url . $job->id . '/shine',
    //         ];

    //         $data = json_encode($data);
    //         curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    //         curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
    //         curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    //             "Content-Type: application/json",
    //         ));
    //         $response = curl_exec($ch);

    //         $data = json_decode($response, true);
    //         if ($data && isset($data['detail'])) {
    //             $detailText = $data['detail'];
    //             if (preg_match('/(\d+)/', $detailText, $matches)) {
    //                 $numericValue = (int)$matches[0]; // Corrected index to $matches[1]
    //                 DB::table("new_shine_job_ids")->insert([
    //                     'job_id' => $numericValue,
    //                     'position_id' => $job_position_id,
    //                 ]);
    //             }
    //         } elseif ($data && isset($data['errors']['combo'][0])) {
    //             $errorText = $data['errors']['combo'][0];
    //             if (preg_match('/(\d+)/', $errorText, $matches)) {
    //                 $numericValue = (int)$matches[0]; // Corrected index to $matches[1]
    //                 $dataToInsertOrUpdate = [
    //                     'job_id' => $numericValue,
    //                     'position_id' => $job_position_id,
    //                 ];
    //                 DB::table("new_shine_job_ids")->updateOrInsert(['job_id' => $numericValue], $dataToInsertOrUpdate);
    //             }
    //         }

    //         curl_close($ch);
    //         $response = new Portalresponse();
    //         $response->portal = 'shine';
    //         $response->is_success = 1;
    //         $response->response = 'Job Posted In Shine Portal';
    //         $response->job_id = $job->id;
    //         $response->save();
    //         return 1;
    //     } catch (\Exception $e) {
    //         $response = new Portalresponse();
    //         $response->portal = 'shine';
    //         $response->is_success = 0;
    //         $response->response = $e->getMessage();
    //         $response->job_id = $job->id;
    //         $response->save();
    //         return 0;
    //     }
    // }

    public function sendToCanadaJob($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('canada_jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'employer' => optional($job->findClientGet)->name ?? 'white force',
                    'jobtitle' => $job->position_name ?? '-',
                    'job_description' => $job->job_description,
                    'city' => $job->city,
                    'country' => $job->countries,
                    'state' => $job->states,
                    'joburl' => "https://happiestresume.com/job-description/{$job->id}",
                    'category' => $job->industry,
                    'job_type' => $job->job_type,
                    'dateposted' => Carbon::now()->format('Y-m-d'),
                    'education' => $job->edu_qualification,
                    'skills' => $job->skill_set,
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'canada_job';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in Canada Jobs';
            $response->job_id = $job->id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'canada_job';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToMonster($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);

            $monster = MonsterPostedJob::where('job_id', $job_id)->first();
            DB::table('send_to_monster_jobs')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'job_id' => $monster->job_id,
                    'positionName' => $job->position_name,
                    'closeDate' => $job->close_date,
                    'jobType' => $job->job_type,
                    'minSalary' => $job->min_salary,
                    'maxSalary' => $job->max_salary,
                    'job_description' => null,
                    'company_name' => 'White Force Outsourcing Pvt Ltd',
                    'apply_button_url' =>  $this->apply_button_url . $monster->job_id . '/monster',
                    'skillSet' => $job->skill_set,
                    'category_function_id' => $monster->category_function_id,
                    'industry_id' => $monster->industry_id,
                    'category_role_id' => $monster->category_role_id,
                    'monster_education_level_id' => $monster->monster_education_level_id,
                    'monster_education_stream_id' => $monster->monster_education_stream_id,
                    'locations' => $monster->monster_location_id,
                    'minYearExp' => $job->min_year_exp,
                    'maxYearExp' => $job->max_year_exp,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact' => $job->person_contact,
                    'person_email' => $job->person_email,
                    'created_at' => $job->created_at,
                    'updated_at' => $job->updated_at,
                ]
            );


            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            $job_posting->monster = 1;
            $job_posting->save();

            $response = new Portalresponse();
            $response->portal = 'monster';
            $response->is_success = 1;
            $response->response = 'Job Posted In Monster Portal';
            $response->job_id = $job_id;
            $response->save();

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'monster';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }

    public function sendToClickIndia($job_position_id, $userId)
    {
        try {
            $job = Position::find($job_position_id);
            $click_india = JobsToClickIndia::where('job_id', $job_position_id)->first();
            $user = User::find($userId);
            $url = 'https://www.clickindia.com/cron/jobs_business_api.php';
            $data = [
                "job_id" => $job->id,
                "job_title" => $job->position_name ?? '-',
                "designation" => $job->position_name ?? '-',
                "job_roles" => $job->position_name ?? '-',
                "expire_on" => $job->close_date ?? '-',
                "vacancies" => $job->openings ?? '-',
                "job_type" => $job->job_type ?? '-',
                "salary_type" => $job->salary_type ?? '-',
                "minimum_salary" => $job->min_salary ?? '-',
                "maximum_salary" => $job->max_salary ?? '-',
                "fix_salary" => "0",
                "job_description" => $job->job_description ?? '-',
                "company_name" => "White Force",
                "company_url" => "https://white-force.com/",
                "company_description" => "Not Disclosed",
                "company_location" => "Not Disclosed",
                "apply_button_url" =>  $this->apply_button_url . $job->id . '/clickindia',
                "skills" => $job->skill_set ?? '-',
                "contact_person_name" => $user->name ?? '-',
                "contact_person_mobile" => $user->contact ?? '-',
                "contact_person_email" => $user->email ?? '-',
                "job_category" => $click_india->job_category_id ?? '-',
                "job_city_id" => $click_india->city_id ?? '-',
                "job_city_name" => null,
                "minimum_qualification" => $click_india->minimum_qualification ?? '-',
                "minimum_experience" => $click_india->minimum_experience ?? '-',
                "required_candidate" => $click_india->required_candidate ?? '-',
                "click_india_working_days" => $click_india->working_days ?? '-',
                "hiring_process" => $click_india->hiring_process ?? '-'
            ];

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            //curl_setopt($ch, CURLOPT_VERBOSE, true);
            //curl_setopt($ch, CURLOPT_HEADER, true);
            $res = curl_exec($ch);
            curl_close($ch);

            if (!empty($res)) {

                $click_india->response = $res;
                $click_india->save();

                $response = new Portalresponse();
                $response->is_success = 1;
                $response->portal = 'clickindia';
                $response->response = 'Post is shared on clickindia successfully.';
                $response->job_id = $job->id;
                $response->save();
                return 1;
            }
            curl_close($ch);
        } catch (\Exception $e) {
            $response = new Portalresponse();
            $response->portal = 'clickindia';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job->id;
            $response->save();
            return 0;
        }
    }

    public function sendToJobeol($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);
            DB::table('send_to_jobeol')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'              => $job->position_name,
                    'city'                      => $job->city,
                    'state'                     => $job->states,
                    'country'                   => $job->countries,
                    'postal_code'               => $job->postal_code,
                    'job_description'           => $job->job_description,
                    'closeDate'                 => $job->close_date,
                    'jobType'                   => $job->job_type,
                    'minSalary'                 => $job->min_salary,
                    'maxSalary'                 => $job->max_salary,
                    'apply_button_url'          => $this->apply_button_url . $job->id . '/jobeol',
                    'skillSet'                  => $job->skill_set,
                    'minYearExp'                => $job->min_year_exp,
                    'maxYearExp'                => $job->max_year_exp,
                    'contact_person_name'       => $job->contact_person_name,
                    'person_contact'            => $job->person_contact,
                    'is_remote'                 => $job->is_remote_work,
                ]
            );

            $response = new Portalresponse();
            $response->portal = 'jobeol';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in jobeol';
            $response->job_id = $job->id;
            $response->save();

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->jobeol = 1;
                $job_posting->save();
            }

            DB::Table('job_posted_tos')->where('job_id', $job_id)->update(['status' => 'success', 'software_category' => Auth::user()->software_category]);
            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'jobeol';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();
            DB::Table('job_posted_tos')->where('job_id', $job_id)->update(['status' => 'faild']);
            return 0;
        }
    }

    public function sendtoJobXoom($job_id)
{
    try {
        $job = Position::findOrFail($job_id);

        $allowedCountries = ['US', 'U.S', 'U.S.', 'USA', 'UNITED STATES', 'CANADA'];
        $jobCountry = strtoupper(trim($job->country ?? ''));

        if (!in_array($jobCountry, $allowedCountries, true)) {
            throw new \Exception('JobXoom only accepts US & Canada jobs. Job country: ' . ($job->country ?: 'N/A'));
        }

        DB::table('send_to_jobxoom')->updateOrInsert(
            ['job_id' => $job->id],
            [
                'positionName'        => $job->position_name,
                'minSalary'           => $job->min_salary,
                'maxSalary'           => $job->max_salary,
                'skills'              => $job->skill_set,
                'country'             => $job->countries,
                'state'               => $job->states,
                'city'                => $job->city,
                'clientImage'         => $job->clientImage ?? '-',
                'aboutClient'         => $job->aboutClient ?? '-',
                'jobType'             => $job->job_type,
                'closeDate'           => $job->close_date,
                'minYearExp'          => $job->min_year_exp,
                'job_description'     => $job->job_description,
                'contact_person_name' => $job->contact_person_name,
                'person_contact'      => $job->person_contact,
                'person_email'        => $job->person_email,
                'created_at'          => $job->created_at,
                'updated_at'          => $job->updated_at,
            ]
        );

        $job_posting = JobPostingModel::where('job_id', $job_id)->first();
        if ($job_posting) {
            $job_posting->jobxoom = 1;
            $job_posting->save();
        }

        $response = new Portalresponse();
        $response->portal = 'jobxoom';
        $response->is_success = 1;
        $response->response = 'Job Posted Successfully in jobxoom Jobs';
        $response->job_id = $job->id;
        $response->save();

        DB::table('job_posted_tos')
            ->where('job_id', $job_id)
            ->update(['status' => 'success', 'software_category' => Auth::user()->software_category]);

        return 1;
    } catch (\Exception $e) {

        $response = new Portalresponse();
        $response->portal = 'jobxoom';
        $response->is_success = 0;
        $response->response = $e->getMessage();
        $response->job_id = $job_id;
        $response->save();

        return 0;
    }
}

    public function sendtoJobXoom1($job_id)
    {
        try {
            $job = Position::findOrFail($job_id);

            DB::table('send_to_jobxoom')->updateOrInsert(
                ['job_id' => $job->id],
                [
                    'positionName'        => $job->position_name,
                    'minSalary'           => $job->min_salary,
                    'maxSalary'           => $job->max_salary,
                    'skills'              => $job->skill_set,
                    'country'             => $job->countries,
                    'state'               => $job->states,
                    'city'                => $job->city,
                    'clientImage'         => $job->clientImage ?? '-',
                    'aboutClient'         => $job->aboutClient ?? '-',
                    'jobType'             => $job->job_type,
                    'closeDate'           => $job->close_date,
                    'minYearExp'          => $job->min_year_exp,
                    'job_description'     => $job->job_description,
                    'contact_person_name' => $job->contact_person_name,
                    'person_contact'      => $job->person_contact,
                    'person_email'        => $job->person_email,
                    'created_at'          => $job->created_at,
                    'updated_at'          => $job->updated_at,
                ]
            );

            $job_posting = JobPostingModel::where('job_id', $job_id)->first();
            if ($job_posting) {
                $job_posting->jobxoom = 1;
                $job_posting->save();
            }

            $response = new Portalresponse();
            $response->portal = 'jobxoom';
            $response->is_success = 1;
            $response->response = 'Job Posted Successfully in jobxoom Jobs';
            $response->job_id = $job->id;
            $response->save();

            DB::Table('job_posted_tos')->where('job_id', $job_id)->update(['status' => 'success', 'software_category' => Auth::user()->software_category]);

            return 1;
        } catch (\Exception $e) {

            $response = new Portalresponse();
            $response->portal = 'jobxoom';
            $response->is_success = 0;
            $response->response = $e->getMessage();
            $response->job_id = $job_id;
            $response->save();

            return 0;
        }
    }
}
