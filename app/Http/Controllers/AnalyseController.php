<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use App\Models\EmailAppPassword;
use Auth;
use App\Models\EmailAttachmentSyncRequest;
use App\Jobs\EmailAttachmentSyncRequestJob;
use Carbon\Carbon;
use App\Models\Analysis;
use App\Jobs\ResumeMatchingRequestJob;
use App\Models\ResumeMatchingRequest;
use Storage;

class AnalyseController extends Controller
{

	function analyse()
	{
		if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
			return view('partner.pages.analyse.analyse');
		}
		return view('pages.analyse.analyse');
	}
	function getMatchResult(Request $request)
	{
		$file1 = $request->file('resume');
		$file2 = $request->file('jd');
		if ($file1 && $file2) {
			$file1Path = $file1->path();
			$file2Path = $file2->path();
			$client = new Client();
			try {
				$response = $client->post('https://happyhire.co.in/upload/Resume_matching', [
					'multipart' => [
						[
							'name'     => 'resume',
							'contents' => fopen($file1Path, 'r'),
							'filename' => $file1->getClientOriginalName(),
						],
						[
							'name'     => 'jd',
							'contents' => fopen($file2Path, 'r'),
							'filename' => $file2->getClientOriginalName(),
						],
					],
				]);

				// Handle the API response if needed
				$statusCode = $response->getStatusCode();
				$responseBody = $response->getBody()->getContents();



				$data =  json_decode($responseBody, true);
				$data =  (object) $data;
				$missing_keywords = $data->data['missing_keywords'];
				$match_keywords = $data->data['match_keywords'];



				$status = $data->status ?? '';
				$message = $data->message ?? '';

				$score = $data->data['score'][0] ?? 0;

				//Missing Keywords
				$missing_tools_and_technologies = $missing_keywords['Tools_and_technologies'] ?? [];
				$missing_role = $missing_keywords['Role'] ?? [];
				$missing_concepts = $missing_keywords['Concepts'] ?? [];
				$missing_education = $missing_keywords['Education'] ?? [];
				$missing_yrs_of_exp = $missing_keywords['Yrs_of_Exp'] ?? [];


				//Match Keywords
				$matching_tools_and_technologies = $match_keywords['Tools_and_technologies'] ?? [];
				$matching_role = $match_keywords['Role'] ?? [];
				$matching_concepts = $match_keywords['Concepts'] ?? [];
				$matching_education = $match_keywords['Education'] ?? [];
				$matching_yrs_of_exp = $match_keywords['Yrs_of_Exp'] ?? [];


				if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
					$table = view('partner.pages.analyse.resume_matching_result', compact('score', 'missing_tools_and_technologies', 'missing_role', 'missing_concepts', 'missing_education', 'missing_yrs_of_exp', 'matching_tools_and_technologies', 'matching_role', 'matching_concepts', 'matching_education', 'matching_yrs_of_exp'))->render();
				}

				$table = view('pages.analyse.resume_matching_result', compact('score', 'missing_tools_and_technologies', 'missing_role', 'missing_concepts', 'missing_education', 'missing_yrs_of_exp', 'matching_tools_and_technologies', 'matching_role', 'matching_concepts', 'matching_education', 'matching_yrs_of_exp'))->render();


				$analysis = new Analysis();
				$analysis->user_id = Auth::user()->id;
				$analysis->software_category = Auth::user()->software_category;
				$analysis->score = $score;
				$analysis->save();


				return response()->json(['status' => 200, 'response' => $table]);
			} catch (\Exception $e) {
				// Handle any exceptions that might occur during the API call
				$table = view('master.404')->render();
				return response()->json(['status' => 500, 'response' => $table, 'message' => $e->getMessage()]);
			}
		}

		return 'Please upload both files.';
	}

	public function showResult(Request $request)
	{
		$data = json_decode(json_encode($request->response));
		$status = $data->status ?? '';
		$message = $data->message ?? '';

		$score = $data->data->score[0] ?? 0;

		//Missing Keywords
		$missing_tools_and_technologies = $data->data->missing_keywords->Tools_and_technologies ?? [];
		$missing_role = $data->data->missing_keywords->Role ?? [];
		$missing_concepts = $data->data->missing_keywords->Concepts ?? [];
		$missing_education = $data->data->missing_keywords->Education ?? [];
		$missing_yrs_of_exp = $data->data->missing_keywords->Yrs_of_Exp ?? [];


		//Match Keywords
		$matching_tools_and_technologies = $data->data->match_keywords->Tools_and_technologies ?? [];
		$matching_role = $data->data->match_keywords->Role ?? [];
		$matching_concepts = $data->data->match_keywords->Concepts ?? [];
		$matching_education = $data->data->match_keywords->Education ?? [];
		$matching_yrs_of_exp = $data->data->match_keywords->Yrs_of_Exp ?? [];

		if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
			return view('pages.analyse.resume_matching_result', compact('score', 'missing_tools_and_technologies', 'missing_role', 'missing_concepts', 'missing_education', 'missing_yrs_of_exp', 'matching_tools_and_technologies', 'matching_role', 'matching_concepts', 'matching_education', 'matching_yrs_of_exp'));
		}

		return view('pages.analyse.resume_matching_result', compact('score', 'missing_tools_and_technologies', 'missing_role', 'missing_concepts', 'missing_education', 'missing_yrs_of_exp', 'matching_tools_and_technologies', 'matching_role', 'matching_concepts', 'matching_education', 'matching_yrs_of_exp'));
	}

	public function sync_email_attachments()
	{
		$account_detail = EmailAppPassword::where('user_id', Auth::user()->id)->first();
		$sync_requests = EmailAttachmentSyncRequest::where('user_id', Auth::user()->id)->orderBy('id', 'Desc')->paginate(25);
		if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
			return view('partner.pages.analyse.sync_email_attachments', compact('account_detail', 'sync_requests'));
		}
		return view('pages.analyse.sync_email_attachments', compact('account_detail', 'sync_requests'));
	}

	public function sync_email_attachments_store(Request $request)
	{
		$logged_in_user_id = Auth::user()->id;
		if (!empty($request->want_to_save)) {
			$app_password = EmailAppPassword::where('user_id', $logged_in_user_id)->first();
			if (empty($app_password)) {
				$app_password = new EmailAppPassword;
			}
			$app_password->user_id = $logged_in_user_id;
			$app_password->email_address = $request->email_address;
			$app_password->app_password = $request->app_password;
			$app_password->account_type = $request->account_type;
			$app_password->save();
		}

		$sync_request = new EmailAttachmentSyncRequest();
		$sync_request->user_id = $logged_in_user_id;
		$sync_request->email = $request->email_address;
		$sync_request->app_password = $request->app_password;
		$sync_request->account_type = $request->account_type;
		$sync_request->from_date = $request->from_date;
		$sync_request->to_date = $request->to_date;
		$sync_request->software_category = Auth::user()->software_category;
		$sync_request->save();
		// EmailAttachmentSyncRequestJob::dispatch($sync_request->id)->delay(Carbon::today()->setTime(23, 0, 0));
		EmailAttachmentSyncRequestJob::dispatch($sync_request->id);
		return back()->withSuccess('Your request is successfully generated. Attachment will sync sortly');
	}

	public function delete_sync_request($id)
	{
		if (!empty($id)) {
			EmailAttachmentSyncRequest::where('id', $id)->delete();
		}
		return back()->withSuccess('Your request is successfully deleted');
	}

	public function checkemail()
	{
		$url = 'https://happyhire.co.in/mail_parsing/api/';
		$data = [
			"type"       => "gmail",
			"email"      => "vrinda.whiteforce@gmail.com",
			"password"   => "dejcofhumbejcmtb",
			"start_date" => "08-07-2025",
			"end_date"   => "10-07-2025"
		];

		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
		$response = curl_exec($curl);
		return $response;
		$click_res = json_decode($response);
		dd($click_res);
	}

	public function multiple_resume_matching()
	{
		if (Auth::check() && (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole')) {
			return view('partner.pages.analyse.multiple_resume_matching');
		}
		return view('pages.analyse.multiple_resume_matching');
	}

	public function multiple_resume_matching_result(Request $request)
	{
		$request->validate([
			'jd' => 'required|file|mimes:pdf',
			'resumes' => 'required|array',
			'resumes.*' => 'required|file|mimes:pdf',
		]);

		$logged_in_user_id = Auth::user()->id;
		$resume_matching_request = new ResumeMatchingRequest();
		$resume_matching_request->user_id = $logged_in_user_id;
		$resume_matching_request->name = $request->name;
		$resume_matching_request->software_category = Auth::user()->software_category;
		$resume_matching_request->status = 2; // In Queue
		$resume_matching_request->save();

		$resumes = $request->resumes;
		$resume_paths = [];
		$resume_path_to_delete = [];
		$jd_path = null;
		$jdfilepath = null;

		if ($request->hasFile('jd') && $resumes) {
			$path = time() . '_' . rand();
			$jdfilepath = "/multiple_resume_matching_files/jd/" . $path . '.pdf';
			Storage::disk('public_uploads')->put($jdfilepath, file_get_contents($request->file('jd')));
			$jd_path = url($jdfilepath);

			foreach ($resumes as $i => $resume) {
				$resumefilepath = "/multiple_resume_matching_files/resumes/" . $path . '_' . $i . '.pdf';
				Storage::disk('public_uploads')->put($resumefilepath, file_get_contents($resume));
				$resume_paths[] = url($resumefilepath);
				$resume_path_to_delete[] = $resumefilepath;
			}
		}

		$resume_matching_request->requested_resume_count = count($resume_paths);
		$resume_matching_request->save();

		if (!empty($jd_path) && !empty($resume_paths)) {
			ResumeMatchingRequestJob::dispatch($resume_matching_request->id, $jd_path, $resume_paths, $jdfilepath, $resume_path_to_delete);
		}

		return redirect('multiple_resume_matching_list')->with('success', "Resume Matching Request submitted successfully. AI matching is processing in background.");
	}

	public function multiple_resume_matching_list(Request $request)
	{
		$matching_requests = ResumeMatchingRequest::where('software_category', Auth::user()->software_category);
		if (Auth::user()->role != 'admin') {
			$allowed_ids = Auth::user()->descendantIds();
			$allowed_ids[] = Auth::user()->id;
			if (!empty($request->user_id) && in_array($request->user_id, $allowed_ids)) {
				$matching_requests = $matching_requests->where('user_id', $request->user_id);
			} else {
				$matching_requests = $matching_requests->where('user_id', Auth::user()->id);
			}
		} else {
			if (!empty($request->user_id)) {
				$matching_requests = $matching_requests->where('user_id', $request->user_id);
			}
		}
		if (!empty($request->date)) {
			$matching_requests = $matching_requests->whereBetween('created_at', [$request->date . ' 00:00:00', $request->date . ' 23:59:59']);
		}

		$matching_requests = $matching_requests->orderBy('id', 'Desc')->paginate();

		$matcher = app(\App\Http\Controllers\jdToResumeMatchingController::class);
		foreach ($matching_requests as $row) {
			if (in_array($row->status, ['pending', 'processing'])) {
				$matcher->refreshBatchStatus($row);
			}
		}

		if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
			return view('partner.pages.analyse.multiple_resume_matching_list', compact('matching_requests'));
		}

		return view('pages.analyse.multiple_resume_matching_list', compact('matching_requests'));
	}

	public function view_analysed_result($id)
	{
		$matching_requests = ResumeMatchingRequest::where('id', $id)->first();
		if (!$matching_requests) {
			return redirect('multiple_resume_matching_list')->with('error', 'Matching request not found.');
		}

		$response = json_decode($matching_requests->response);
		$tools_and_technologies = 'Tools and technologies';
		$resumes = [];

		if (isset($response->matches) && is_array($response->matches)) {
			$mappedResumes = [];
			foreach ($response->matches as $match) {
				$mappedResume = new \stdClass();
				$score = $match->overall_match_percent ?? ($match->similarity_score ?? 0);
				$mappedResume->Score = [$score];

				$mappedResume->resume_data = new \stdClass();
				$candidateName = $match->candidate_name ?? ($match->resume_info->candidate ?? '');
				if (empty($candidateName) && !empty($match->file_name)) {
					$candidateName = basename($match->file_name);
				}
				$mappedResume->resume_data->Name  = [$candidateName ?: 'Candidate'];
				$mappedResume->resume_data->Email = [$match->email ?? ($match->resume_info->email ?? '')];
				$mappedResume->resume_data->Phone = [$match->phone ?? ($match->resume_info->contact ?? '')];

				$analysis = $match->analysis ?? ($match->comparison ?? new \stdClass());

				$mappedResume->summary              = $analysis->strengths_summary ?? ($analysis->summary ?? '');
				$mappedResume->recommendation       = $match->recommendation ?? ($analysis->recommendation ?? '');
				$mappedResume->role_match           = $analysis->role_match ?? '';
				$mappedResume->education_match      = $analysis->education_match ?? '';
				$mappedResume->experience_match     = $analysis->experience_match ?? '';
				$mappedResume->main_profile_match   = $analysis->strengths_summary ?? ($analysis->summary ?? '');
				$mappedResume->personal_attributes_match = $analysis->gaps_summary ?? ($analysis->personal_attributes_match ?? '');

				$matchedSkills = $analysis->matched_skills ?? [];
				$missingSkills = $analysis->missing_skills ?? [];

				$mappedResume->match_keywords   = new \stdClass();
				$mappedResume->missing_keywords = new \stdClass();

				$mappedResume->match_keywords->{$tools_and_technologies}   = is_array($matchedSkills) ? $matchedSkills : [$matchedSkills];
				$mappedResume->missing_keywords->{$tools_and_technologies} = is_array($missingSkills) ? $missingSkills : [$missingSkills];

				$mappedResume->match_keywords->Role   = [];
				$mappedResume->missing_keywords->Role = [];

				$mappedResume->match_keywords->Concepts   = is_array($matchedSkills) ? $matchedSkills : [$matchedSkills];
				$mappedResume->missing_keywords->Concepts = is_array($missingSkills) ? $missingSkills : [$missingSkills];

				$mappedResume->match_keywords->Education   = $analysis->matched_qualifications ?? [];
				$mappedResume->missing_keywords->Education = $analysis->missing_qualifications ?? [];

				$mappedResume->match_keywords->Yrs_of_Exp   = [$analysis->experience_match ?? ''];
				$mappedResume->missing_keywords->Yrs_of_Exp = [];

				$mappedResumes[] = $mappedResume;
			}
			$resumes = $mappedResumes;
		} elseif (isset($response->resumes)) {
			$resumes = $response->resumes;
		}

		if (Auth::check() && (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole')) {
			return view('partner.pages.analyse.multiple_resume_matching_data', compact('resumes', 'tools_and_technologies'));
		}

		return view('pages.analyse.multiple_resume_matching_data', compact('resumes', 'tools_and_technologies'));
	}

	public function testingMatchingResume()
	{
		$apiEndpoint = 'https://happyhire.co.in/ats/bulk_best_candidate/api/pdf_url';
		$data = [
			"multiple_resume_url" => ["https://white-force.com/plus/multiple_resume_matching_files/resumes/1717506756_2011061972_0.pdf", "https://white-force.com/plus/multiple_resume_matching_files/resumes/1717506756_2011061972_1.pdf", "https://white-force.com/plus/multiple_resume_matching_files/resumes/1717506756_2011061972_2.pdf", "https://white-force.com/plus/multiple_resume_matching_files/resumes/1717506756_2011061972_3.pdf"],
			"single_jd_url" => "https://white-force.com/plus/multiple_resume_matching_files/jd/1717506756_2011061972.pdf"
		];
		$jsonData = json_encode($data);
		$curl = curl_init($apiEndpoint);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($curl, CURLOPT_HTTPHEADER, [
			'Content-Type: application/json',
			'Content-Length: ' . strlen($jsonData)
		]);
		$response = curl_exec($curl);
		$responseData = json_decode($response);
		//dd($responseData->best_candidate);
		//dd($response);
		dd($responseData->resume);
	}

	public function new_sync_email_attachments(Request $request)
	{
		$request->validate([
			'account_type' => 'required|string',
			'email_address' => 'required|email',
			'app_password' => 'required|string',
			'date' => 'required|date',
		]);
		$logged_in_user_id = Auth::id();
		if (!empty($request->want_to_save)) {
			$app_password = EmailAppPassword::firstOrNew([
				'user_id' => $logged_in_user_id
			]);
			$app_password->email_address = trim($request->email_address);
			$app_password->app_password = trim($request->app_password);
			$app_password->account_type = strtolower(trim($request->account_type));
			$app_password->save();
		}
		$sync_request = new EmailAttachmentSyncRequest();
		$sync_request->user_id = $logged_in_user_id;
		$sync_request->email = trim($request->email_address);
		$sync_request->app_password = trim($request->app_password);
		$sync_request->account_type = strtolower(trim($request->account_type));
		$sync_request->from_date = $request->date;
		$sync_request->software_category = Auth::user()->software_category;
		$sync_request->status = 0;
		$sync_request->save();
		EmailAttachmentSyncRequestJob::dispatch($sync_request->id);
		return back()->withSuccess(
			'Your request is successfully generated. Attachments will sync shortly.'
		);
	}
}
