<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Auth;
use App\Models\ResumeMatchingRequest;
use Storage;


class jdToResumeMatchingController extends Controller
{


    // ---------- helpers ----------
    private function resumeApiHeaders(): array
    {
        return [
            'accept'    => 'application/json',
            'x-api-key' => config('services.resume_api.key'),
        ];
    }

    private function resumeApiUrl(string $path = ''): string
    {
        return rtrim(config('services.resume_api.base'), '/') . '/' . ltrim($path, '/');
    }

    /**
     * Batch status API call karke record update karta hai.
     * pending == 0 hone par final response save + status completed/failed.
     */
    public function refreshBatchStatus(ResumeMatchingRequest $req): void
    {
        if (in_array($req->status, ['completed', 'failed'])) {
            return;
        }

        $saved   = json_decode($req->response ?? '');
        $batchId = $saved->batch_id ?? null;

        // Purane stuck rows (batch_id hi nahi mila) — 10 min baad failed mark
        if (!$batchId) {
            if ($req->created_at && $req->created_at->lt(now()->subMinutes(10))) {
                $req->status        = 'failed';
                $req->error_message = $req->error_message ?? 'Request was not submitted to the matching API.';
                $req->save();
            }
            return;
        }

        try {
            $client   = new \GuzzleHttp\Client(['timeout' => 30]);
            $response = $client->get($this->resumeApiUrl('match-gemini/' . $batchId . '/status/'), [
                'headers' => $this->resumeApiHeaders(),
            ]);

            $body = $response->getBody()->getContents();
            $data = json_decode($body);

            \Log::info('Resume Matching — status poll', [
                'request_id' => $req->id,
                'batch_id'   => $batchId,
                'body'       => substr($body, 0, 500),
            ]);

            if (!$data || !isset($data->summary->pending)) {
                return;
            }

            if ((int) $data->summary->pending === 0) {
                $req->response = $body;

                if (!empty($data->matches)) {
                    $req->status        = 'completed';
                    $req->error_message = null;
                } else {
                    $req->status        = 'failed';
                    $req->error_message = 'No matches returned by API.';
                }
                $req->save();
            }
        } catch (\Throwable $e) {
            \Log::error('Resume Matching — status poll error', [
                'request_id' => $req->id,
                'message'    => $e->getMessage(),
            ]);
        }
    }

    public function refresh_matching_status($id)
    {
        $req = ResumeMatchingRequest::findOrFail($id);
        $this->refreshBatchStatus($req);

        return redirect('multiple_resume_matching_list')->with(
            $req->status === 'completed' ? 'success' : 'error',
            $req->status === 'completed'
                ? 'Results are ready.'
                : 'Results are still being processed. Please check again shortly.'
        );
    }

    // ---------- submit ----------
    public function multiple_resume_matching_result(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'jd'        => 'required|file|mimes:pdf|max:5120',
            'resumes'   => 'required|array|min:1',
            'resumes.*' => 'required|file|mimes:pdf|max:5120',
        ]);

        set_time_limit(120);

        $jdFile  = $request->file('jd');
        $resumes = $request->file('resumes');

        $req = new ResumeMatchingRequest();
        $req->user_id           = Auth::id();
        $req->name              = $request->name;
        $req->software_category = Auth::user()->software_category;
        $req->jd_original_name  = $jdFile->getClientOriginalName();
        $req->resume_count      = count($resumes);
        $req->status            = 'pending';
        $req->save();

        try {
            // Step 1 — POST: JD + resumes bhejo
            $multipart   = [];
            $multipart[] = [
                'name'     => 'jd_file',
                'contents' => fopen($jdFile->getPathname(), 'r'),
                'filename' => $jdFile->getClientOriginalName(),
            ];
            foreach ($resumes as $resume) {
                $multipart[] = [
                    'name'     => 'resumes',
                    'contents' => fopen($resume->getPathname(), 'r'),
                    'filename' => $resume->getClientOriginalName(),
                ];
            }

            $client       = new \GuzzleHttp\Client(['timeout' => 120]);
            $postResponse = $client->post($this->resumeApiUrl('match-gemini/'), [
                'headers'   => $this->resumeApiHeaders(),
                'multipart' => $multipart,
            ]);

            $postBody = $postResponse->getBody()->getContents();
            $postData = json_decode($postBody);

            \Log::info('Resume Matching — POST', [
                'request_id' => $req->id,
                'status'     => $postResponse->getStatusCode(),
                'body'       => substr($postBody, 0, 500),
            ]);

            if (empty($postData->batch_id)) {
                throw new \Exception('batch_id not received from API.');
            }

            // batch_id response me save — status poll isi se hoga
            $req->response               = $postBody;
            $req->requested_resume_count = $postData->count ?? count($resumes);
            $req->status                 = 'processing';
            $req->save();

            // Step 2 — thoda wait karke try karo (~30 sec), baaki view pe refresh hoga
            for ($i = 1; $i <= 6; $i++) {
                sleep(5);
                $this->refreshBatchStatus($req);
                if (in_array($req->status, ['completed', 'failed'])) {
                    break;
                }
            }
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $errorBody = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : null;

            \Log::error('Resume Matching API RequestException', [
                'request_id' => $req->id,
                'message'    => $e->getMessage(),
                'body'       => $errorBody,
            ]);

            $req->status        = 'failed';
            $req->error_message = substr($e->getMessage(), 0, 1000);
            $req->response      = $errorBody;
            $req->save();

            return redirect('multiple_resume_matching_list')
                ->with('error', 'Resume Matching API failed. Please try again.');
        } catch (\Throwable $e) {
            \Log::error('Resume Matching Throwable', [
                'request_id' => $req->id,
                'message'    => $e->getMessage(),
            ]);

            $req->status        = 'failed';
            $req->error_message = substr($e->getMessage(), 0, 1000);
            $req->save();

            return redirect('multiple_resume_matching_list')
                ->with('error', 'Resume Matching request failed: ' . $e->getMessage());
        }

        $msg = $req->status === 'completed'
            ? 'Resume Matching completed successfully.'
            : 'Resume Matching Request submitted. Results will be ready shortly.';

        return redirect('multiple_resume_matching_list')->with('success', $msg);
    }

    // ---------- view ----------
    public function view_analysed_result($id)
    {
        $matching_request = ResumeMatchingRequest::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Abhi tak complete nahi hua to status API se refresh karo
        $this->refreshBatchStatus($matching_request);

        if ($matching_request->status !== 'completed') {
            $msg = $matching_request->status === 'failed'
                ? 'This request failed: ' . ($matching_request->error_message ?? 'Unknown error')
                : 'Results are still being processed. Please check again in a moment.';

            return redirect('multiple_resume_matching_list')->with('error', $msg);
        }

        $response               = json_decode($matching_request->response);
        $tools_and_technologies = 'Tools and technologies';
        $resumes                = [];

        foreach ($response->matches ?? [] as $match) {
            if (($match->status ?? '') !== 'done') {
                continue;
            }

            $analysis = $match->analysis ?? new \stdClass();

            $matchedSkills = $analysis->matched_skills ?? [];
            $missingSkills = $analysis->missing_skills ?? [];
            $matchedQuals  = $analysis->matched_qualifications ?? [];
            $missingQuals  = $analysis->missing_qualifications ?? [];

            $r = new \stdClass();
            $r->Score = [$match->overall_match_percent ?? 0];

            $r->resume_data        = new \stdClass();
            $r->resume_data->Name  = [$match->candidate_name ?? ''];
            $r->resume_data->Email = [$match->email ?? ''];
            $r->resume_data->Phone = [$match->phone ?? ''];

            $r->summary                   = $analysis->strengths_summary ?? '';
            $r->recommendation            = $match->recommendation ?? '';
            $r->role_match                = '';
            $r->education_match           = implode(', ', $matchedQuals);
            $r->experience_match          = $analysis->experience_match ?? '';
            $r->main_profile_match        = $analysis->strengths_summary ?? '';
            $r->personal_attributes_match = $analysis->gaps_summary ?? '';

            $r->match_keywords   = new \stdClass();
            $r->missing_keywords = new \stdClass();

            $r->match_keywords->{$tools_and_technologies}   = $matchedSkills;
            $r->missing_keywords->{$tools_and_technologies} = $missingSkills;

            $r->match_keywords->Role   = [];
            $r->missing_keywords->Role = [];

            $r->match_keywords->Concepts   = $matchedSkills;
            $r->missing_keywords->Concepts = $missingSkills;

            $r->match_keywords->Education   = $matchedQuals;
            $r->missing_keywords->Education = $missingQuals;

            $r->match_keywords->Yrs_of_Exp   = [$analysis->experience_match ?? ''];
            $r->missing_keywords->Yrs_of_Exp = [];

            $resumes[] = $r;
        }

        // Highest score pehle
        usort($resumes, fn($a, $b) => ($b->Score[0] ?? 0) <=> ($a->Score[0] ?? 0));

        return view('partner.pages.analyse.multiple_resume_matching_data', compact('resumes', 'tools_and_technologies'));
    }

    public function proxyResumeParse(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf|max:3072',
        ]);

        try {
            $client   = new \GuzzleHttp\Client(['timeout' => 60]);
            $response = $client->post($this->resumeApiUrl('parse/'), [
                'headers'   => $this->resumeApiHeaders(),
                'multipart' => [[
                    'name'     => 'file',
                    'contents' => fopen($request->file('file')->getPathname(), 'r'),
                    'filename' => $request->file('file')->getClientOriginalName(),
                ]],
            ]);

            $body = $response->getBody()->getContents();
            \Log::info('Resume Parse API Response', ['body' => substr($body, 0, 1000)]);

            return response($body, 200)->header('Content-Type', 'application/json');
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $errorBody = $e->getResponse()->getBody()->getContents();
            \Log::error('Resume Parse Proxy Error', ['body' => $errorBody]);
            return response($errorBody, $e->getResponse()->getStatusCode())
                ->header('Content-Type', 'application/json');
        } catch (\Throwable $e) {
            \Log::error('Resume Parse Proxy Throwable', ['message' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // public function multiple_resume_matching_result(Request $request)
    // {
    //     $request->validate([
    //         'jd'        => 'required|file|mimes:pdf',
    //         'resumes'   => 'required|array',
    //         'resumes.*' => 'required|file|mimes:pdf',
    //     ]);

    //     $logged_in_user_id = Auth::user()->id;
    //     $resume_matching_request = new ResumeMatchingRequest();
    //     $resume_matching_request->user_id           = $logged_in_user_id;
    //     $resume_matching_request->name              = $request->name;
    //     $resume_matching_request->software_category = Auth::user()->software_category;
    //     $resume_matching_request->save();

    //     $resumes               = $request->resumes;
    //     $resume_path_to_delete = [];
    //     $jdfilepath            = null;

    //     if ($request->hasFile('jd') && $resumes) {
    //         $path       = time() . '_' . rand();
    //         $jdfilepath = "/multiple_resume_matching_files/jd/" . $path . '.pdf';
    //         Storage::disk('public_uploads')->put($jdfilepath, file_get_contents($request->file('jd')));

    //         foreach ($resumes as $i => $resume) {
    //             $resumefilepath          = "/multiple_resume_matching_files/resumes/" . $path . '_' . $i . '.pdf';
    //             Storage::disk('public_uploads')->put($resumefilepath, file_get_contents($resume));
    //             $resume_path_to_delete[] = $resumefilepath;
    //         }
    //     }

    //     $apiKey  = 'WF-8FBQFQ0PEuHs9_IrTrLJIp0ZcvYgazloae1FiSod-W8';
    //     $postUrl = 'https://astro-buddy.in/django/api/resumes/match-gemini/';

    //     try {
    //         $jdLocalPath   = Storage::disk('public_uploads')->path($jdfilepath);
    //         $multipartData = [];

    //         // JD file — field name: jd_file
    //         $multipartData[] = [
    //             'name'     => 'jd_file',
    //             'contents' => fopen($jdLocalPath, 'r'),
    //             'filename' => basename($jdLocalPath),
    //         ];

    //         // Resume files — field name: resumes (repeated)
    //         foreach ($resume_path_to_delete as $resumeFile) {
    //             $resumePath      = Storage::disk('public_uploads')->path($resumeFile);
    //             $multipartData[] = [
    //                 'name'     => 'resumes',
    //                 'contents' => fopen($resumePath, 'r'),
    //                 'filename' => basename($resumePath),
    //             ];
    //         }

    //         $client = new \GuzzleHttp\Client();


    //         $postResponse = $client->post($postUrl, [
    //             'headers'   => [
    //                 'accept'    => 'application/json',
    //                 'x-api-key' => $apiKey,
    //             ],
    //             'multipart' => $multipartData,
    //         ]);

    //         $postStatus = $postResponse->getStatusCode();
    //         $postBody   = $postResponse->getBody()->getContents();

    //         \Log::info('Resume Matching API — POST', [
    //             'status' => $postStatus,
    //             'body'   => substr($postBody, 0, 500),
    //         ]);

    //         // Files delete karo — upload ho gaye
    //         Storage::disk('public_uploads')->delete($jdfilepath);
    //         Storage::disk('public_uploads')->delete($resume_path_to_delete);

    //         if ($postStatus !== 202) {
    //             $resume_matching_request->status                  = 3;
    //             $resume_matching_request->response                = $postBody;
    //             $resume_matching_request->requested_resume_count  = count($resume_path_to_delete);
    //             $resume_matching_request->save();

    //             return redirect('multiple_resume_matching_list')
    //                 ->with('success', 'Resume Matching Request has been submitted successfully');
    //         }

    //         $postData = json_decode($postBody);
    //         $batchId  = $postData->batch_id ?? null;

    //         if (!$batchId) {
    //             throw new \Exception('batch_id not received from API.');
    //         }

    //         \Log::info('Resume Matching — batch_id: ' . $batchId);

    //         // Step 2 — GET: poll status until pending == 0
    //         $statusUrl   = 'https://astro-buddy.in/django/api/resumes/match-gemini/' . $batchId . '/status/';
    //         $maxAttempts = 10;
    //         $resultBody  = null;
    //         $resultData  = null;

    //         for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
    //             sleep(3);

    //             $getResponse = $client->get($statusUrl, [
    //                 'headers' => [
    //                     'accept'    => 'application/json',
    //                     'x-api-key' => $apiKey,
    //                 ],
    //             ]);

    //             $getStatus = $getResponse->getStatusCode();
    //             $getBody   = $getResponse->getBody()->getContents();

    //             \Log::info('Resume Matching — GET Poll #' . $attempt, [
    //                 'status' => $getStatus,
    //                 'body'   => substr($getBody, 0, 500),
    //             ]);

    //             if ($getStatus === 200) {
    //                 $getData = json_decode($getBody);
    //                 $pending = $getData->summary->pending ?? null;

    //                 if ($pending === 0 || $pending === null) {
    //                     $resultBody = $getBody;
    //                     $resultData = $getData;
    //                     break;
    //                 }
    //             }
    //         }

    //         if (!empty($resultData->matches)) {
    //             $resume_matching_request->status  = 1; // Success
    //             $resume_matching_request->response = $resultBody;
    //         } else {
    //             $resume_matching_request->status  = 3; // Failed / timeout
    //             $resume_matching_request->response = $resultBody ?? $postBody;
    //         }

    //         $resume_matching_request->requested_resume_count = count($resume_path_to_delete);
    //         $resume_matching_request->save();
    //     } catch (\GuzzleHttp\Exception\ClientException $e) {
    //         $errorBody = $e->getResponse()->getBody()->getContents();
    //         \Log::error('Resume Matching API ClientException', [
    //             'message' => $e->getMessage(),
    //             'body'    => $errorBody,
    //         ]);
    //         Storage::disk('public_uploads')->delete($jdfilepath);
    //         Storage::disk('public_uploads')->delete($resume_path_to_delete);

    //         $resume_matching_request->status   = 3;
    //         $resume_matching_request->response = $errorBody;
    //         $resume_matching_request->save();
    //     } catch (\Throwable $e) {
    //         \Log::error('Resume Matching API Throwable', [
    //             'message' => $e->getMessage(),
    //         ]);
    //         Storage::disk('public_uploads')->delete($jdfilepath);
    //         Storage::disk('public_uploads')->delete($resume_path_to_delete);

    //         $resume_matching_request->status   = 3;
    //         $resume_matching_request->response = $e->getMessage();
    //         $resume_matching_request->save();
    //     }

    //     return redirect('multiple_resume_matching_list')
    //         ->with('success', 'Resume Matching Request has been submitted successfully');
    // }

    // public function view_analysed_result($id)
    // {
    //     $matching_requests = ResumeMatchingRequest::where('id', $id)->first();
    //     $response = json_decode($matching_requests->response);
    //     $tools_and_technologies = 'Tools and technologies';

    //     if (isset($response->matches)) {
    //         $mappedResumes = [];

    //         foreach ($response->matches as $match) {
    //             $mappedResume = new \stdClass();
    //             $mappedResume->Score = [$match->overall_match_percent ?? 0];

    //             $mappedResume->resume_data = new \stdClass();
    //             $mappedResume->resume_data->Name  = [$match->candidate_name ?? ''];
    //             $mappedResume->resume_data->Email = [$match->email ?? ''];
    //             $mappedResume->resume_data->Phone = [$match->phone ?? ''];

    //             $analysis = $match->analysis ?? new \stdClass();

    //             $mappedResume->summary              = $analysis->strengths_summary ?? '';
    //             $mappedResume->recommendation       = $match->recommendation ?? '';
    //             $mappedResume->role_match           = '';
    //             $mappedResume->education_match      = '';
    //             $mappedResume->experience_match     = $analysis->experience_match ?? '';
    //             $mappedResume->main_profile_match   = $analysis->strengths_summary ?? '';
    //             $mappedResume->personal_attributes_match = $analysis->gaps_summary ?? '';

    //             $matchedSkills = $analysis->matched_skills ?? [];
    //             $missingSkills = $analysis->missing_skills ?? [];

    //             $mappedResume->match_keywords   = new \stdClass();
    //             $mappedResume->missing_keywords = new \stdClass();

    //             $mappedResume->match_keywords->{$tools_and_technologies}   = $matchedSkills;
    //             $mappedResume->missing_keywords->{$tools_and_technologies} = $missingSkills;

    //             $mappedResume->match_keywords->Role   = [];
    //             $mappedResume->missing_keywords->Role = [];

    //             $mappedResume->match_keywords->Concepts   = $matchedSkills;
    //             $mappedResume->missing_keywords->Concepts = $missingSkills;

    //             $mappedResume->match_keywords->Education   = [];
    //             $mappedResume->missing_keywords->Education = [];

    //             $mappedResume->match_keywords->Yrs_of_Exp   = [$analysis->experience_match ?? ''];
    //             $mappedResume->missing_keywords->Yrs_of_Exp = [];

    //             $mappedResumes[] = $mappedResume;
    //         }

    //         $resumes = $mappedResumes;
    //     } else {
    //         $resumes = $response->resumes ?? [];
    //     }

    //     return view('partner.pages.analyse.multiple_resume_matching_data', compact('resumes', 'tools_and_technologies'));
    // }

    // public function proxyResumeParse(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|file|mimes:pdf|max:3072',
    //     ]);

    //     try {
    //         $client = new \GuzzleHttp\Client();

    //         $response = $client->post('https://astro-buddy.in/django/api/resumes/parse/', [
    //             'headers'   => [
    //                 'accept'    => 'application/json',
    //                 'x-api-key' => 'WF-8FBQFQ0PEuHs9_IrTrLJIp0ZcvYgazloae1FiSod-W8',
    //             ],
    //             'multipart' => [
    //                 [
    //                     'name'     => 'file',
    //                     'contents' => fopen($request->file('file')->getPathname(), 'r'),
    //                     'filename' => $request->file('file')->getClientOriginalName(),
    //                 ],
    //             ],
    //         ]);

    //         $body = $response->getBody()->getContents();
    //         \Log::info('Resume Parse API Response', ['body' => substr($body, 0, 1000)]);

    //         return response($body, 200)->header('Content-Type', 'application/json');
    //     } catch (\GuzzleHttp\Exception\ClientException $e) {
    //         $errorBody = $e->getResponse()->getBody()->getContents();
    //         \Log::error('Resume Parse Proxy Error', ['body' => $errorBody]);
    //         return response($errorBody, $e->getResponse()->getStatusCode())
    //             ->header('Content-Type', 'application/json');
    //     } catch (\Throwable $e) {
    //         \Log::error('Resume Parse Proxy Throwable', ['message' => $e->getMessage()]);
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }
}
