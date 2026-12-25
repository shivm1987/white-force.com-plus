<?php

namespace App\Http\Controllers;
use DB;
use Str;

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With,Content-Type');
header('Access-Control-Allow-Methods: POST,GET,OPTIONS');


use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Models\ClientAllotment;
use App\Models\Client;
use App\Models\Position;

class ApiController extends Controller
{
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

    public function sendError($error, $errorMessages = [], $code = 200)
    {
        $response = [
            'status' => false,
            'message' => $error,
        ];

        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }
        return response()->json($response, $code);
    }

    public function getUserListByType($software_category){
        $message = "User List";
        if ($software_category) {
            $allUsers = getManagerAndSmList($software_category);
            return $this->sendResponse($allUsers, $message);
        }
        return $this->sendError('Invalid Request', 'Invalid Request');
    }


    public function allotClientManager(){
        $data = file_get_contents("php://input");
        $request = json_decode($data, TRUE);
        if ($request) {
            $client = Client::where(['bd_id' => $request['enquiry_id'],'is_added_by_bd'=>1])->first();
            if(empty($check)){
                $client = new Client ();
            }
            $client->bd_id = $request['enquiry_id'];
            $client->name = $request['client_name'];
            $client->type = $request['type'];
            $client->created_by = 0;
            $client->alloted_to = 0;
            $client->alloted_by = $request['alloted_by'];
            $client->percentage = $request['percentage'];
            $client->website = $request['website'];
            $client->about = $request['aboutClient'];
            $image_code = $request['clientImage'];
            if(!empty($image_code)){
                $filepath = time() . '_' . rand() . '.png';
                Storage::disk('s3')->put('company/images/'.$filepath, base64_decode($image_code), 'public');
                $client->image = $filepath;
            }
            $client->email = $request['email'];
            $client->alloted_date = $request['alloted_date'];
            $client->no_requirement = $request['no_req'];
            $client->location = $request['address_address'];
            $client->sub_type = $request['sub_type'];
            $client->is_added_by_bd = 1;
            $client->software_category = $request['alloted_software_type'];
            $client->save();

            $allotted = ClientAllotment::where('client_id',$client->id)->delete();
            $allotted_to_array = json_decode($request['alloted_to']);
            foreach($allotted_to_array as $allotted_to){
                $allotment = new ClientAllotment();
                $allotment->client_id = $client->id;
                $allotment->alloted_by = $request['alloted_by'];
                $allotment->alloted_to = $allotted_to;
                $allotment->software_category = $request['alloted_software_type'];
                $allotment->save();
            }

            $message= 'true';
            return $this->sendResponse($request, $message);
        }
    }

    public function UserName($id){
        $message = 'User name';
        $comment = User::where('id',$id)->value('name');
        return $this->sendResponse($comment, $message);
    }

    public function UserNameId($id){
        $message = 'User name';
        $ids =json_decode($id);
        $comment = User::whereIn('id',$ids)->get('name');
        return $this->sendResponse($comment, $message);
    }

    public function sendJobsToRemotive()
    {
        $jobs = Position::where('is_active', 1)
            ->where('is_remote_work', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $data = $dom->createElement('data');
        $jobsElement = $dom->createElement('jobs');
        $data->appendChild($jobsElement);

        foreach ($jobs as $job) {
            $jobElement = $dom->createElement('job');
            $jobElement->appendChild($dom->createElement('job-id', (string) Str::uuid()));
            $jobElement->appendChild($dom->createElement('title', htmlspecialchars($job->position_name)));
            $jobElement->appendChild($dom->createElement('url', 'https://happiestresume.com/national-job' . $job->id));
            $jobElement->appendChild($dom->createElement('publication-date', $job->created_at->format('Y-m-d\TH:i:s\Z')));

            // Description (inside CDATA)
            $desc = $dom->createElement('description');
            $descContent = '<h1>Job Description</h1><p>' . strip_tags($job->job_description ?? 'No details provided') . '</p>';
            $desc->appendChild($dom->createCDATASection($descContent));
            $jobElement->appendChild($desc);

            $jobElement->appendChild($dom->createElement('company-name', htmlspecialchars($job->clientname)));
            $jobElement->appendChild($dom->createElement('hq-location', htmlspecialchars($job->city ?? 'India')));
            $jobElement->appendChild($dom->createElement('category', htmlspecialchars($job->industry)));

            // Optional fields
            $jobElement->appendChild($dom->createElement('candidate-location-restriction', 'India'));
            $jobElement->appendChild($dom->createElement('job-type', 'full_time'));
            $jobElement->appendChild($dom->createElement('company-description', 'We connect talent to remote opportunities.'));
            $jobElement->appendChild($dom->createElement('salary', $job->min_salary . '-' . $job->max_salary . ' INR per year'));

            $jobsElement->appendChild($jobElement);
        }
        $dom->appendChild($data);
        return response($dom->saveXML(), 200)
            ->header('Content-Type', 'application/xml');
    }

    public function aiTestPreparation(Request $request)
    {
        $data = DB::table('ai_test')
            ->where('candidate_id', $request->candidate_id)
            ->where('position_id', $request->position_id)
            ->first();
        if (!$data) {
            return response()->json([
                [
                    'status' => false,
                    'message' => 'Record not found'
                ]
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
            (array) $updatedData
        ]);
    }

    public function aiPrescreening(Request $request)
    {
        $data = DB::table('prescreening')
            ->where('candidate_id', $request->candidate_id)
            ->where('position_id', $request->position_id)
            ->first();
        if (!$data) {
            return response()->json([
                [
                    'status' => false,
                    'message' => 'Record not found'
                ]
            ]);
        }
        DB::table('prescreening')
            ->where('candidate_id', $request->candidate_id)
            ->where('position_id', $request->position_id)
            ->update([
                'response' => $request->response ?? $data->response,
                'score' => $request->score ?? $data->score,
                'status' => $request->status ?? $data->status,
            ]);

        $updatedData = DB::table('prescreening')
            ->where('candidate_id', $request->candidate_id)
            ->where('position_id', $request->position_id)
            ->first();

        return response()->json([
            (array) $updatedData
        ]);
    }

    public function jobPortalData(Request $request)
    {
        $query = DB::table('job_portals_data');
        if ($request->filled('portal_name')) {
            $query->where('portal_name', $request->portal_name);
        }
        if ($request->filled('company_name')) {
            $query->where('company_name', 'like', "%{$request->company_name}%");
        }
        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }
        if ($request->filled('active_only') && $request->active_only == 1) {
            $query->where(function ($q) {
                $q->whereNull('expiry_date')
                    ->orWhereDate('expiry_date', '>=', now());
            });
        }

            $query->selectRaw("
        MAX(id) as id,
        company_name,
        portal_name,
        COUNT(*) as total_positions
    ");

        $query->groupBy('company_name', 'portal_name');

        $companies = $query->paginate(20);

        $companies->getCollection()->transform(function ($company) {

            $latest = DB::table('job_portals_data')
                ->where('id', $company->id)
                ->first();

            $json = json_decode($latest->json_data, true);

            return [
                'company_name' => $company->company_name,
                'portal_name' => $company->portal_name,
                'total_positions' => $company->total_positions,

                'position_name' => $json['title'] ?? null,

                'location' => $latest->location,

                'posted_date' => $latest->posted_date,

                'expiry_date' => $latest->expiry_date,

                'hr_name' => $json['hrName'] ?? null,

                'hr_phone' => $json['hrPhone'] ?? null,

                'hr_email' => $json['hrEmail'] ?? null,

                'job_link' => $json['link'] ?? null,

                'job_data' => $json
            ];
        });

        return response()->json([
            'status' => true,
            'total' => $companies->total(),
            'data' => $companies->items()
        ]);
    }



}


