<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\ResumeMatchingRequest;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ResumeMatchingRequestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $request_id;
    public $jdFile;
    public $resumeFiles;
    public $jdFileDelete;
    public $resumeFilesDelete;
    public $timeout = 600; // 10 minutes timeout for queue worker

    /**
     * Create a new job instance.
     */
    public function __construct($request_id, $jdFile, $resumeFiles, $jdFileDelete, $resumeFilesDelete)
    {
        $this->request_id = $request_id;
        $this->jdFile = $jdFile;
        $this->resumeFiles = $resumeFiles;
        $this->jdFileDelete = $jdFileDelete;
        $this->resumeFilesDelete = $resumeFilesDelete;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $matchingRequest = ResumeMatchingRequest::find($this->request_id);
        if (!$matchingRequest) {
            Log::warning("ResumeMatchingRequestJob: Record #{$this->request_id} not found.");
            return 0;
        }

        $matchingRequest->status = 2; // In Queue / Processing
        $matchingRequest->save();

        $apiKey = 'WF-8FBQFQ0PEuHs9_IrTrLJIp0ZcvYgazloae1FiSod-W8';
        $postUrl = 'https://astro-buddy.in/django/api/resumes/match/';
        $client = new Client(['timeout' => 60, 'verify' => false]);

        try {
            $jdLocalPath = Storage::disk('public_uploads')->path($this->jdFileDelete);
            if (!file_exists($jdLocalPath)) {
                throw new \Exception("JD file not found at: {$jdLocalPath}");
            }

            $multipartData = [];
            $multipartData[] = [
                'name'     => 'jd_file',
                'contents' => fopen($jdLocalPath, 'r'),
                'filename' => basename($jdLocalPath),
            ];

            foreach ($this->resumeFilesDelete as $resumeFile) {
                $resumePath = Storage::disk('public_uploads')->path($resumeFile);
                if (file_exists($resumePath)) {
                    $multipartData[] = [
                        'name'     => 'resumes',
                        'contents' => fopen($resumePath, 'r'),
                        'filename' => basename($resumePath),
                    ];
                }
            }

            // Step 1: POST files to AI Matching API
            $postResponse = $client->post($postUrl, [
                'headers' => [
                    'accept'    => 'application/json',
                    'x-api-key' => $apiKey,
                ],
                'multipart' => $multipartData,
            ]);

            $postStatus = $postResponse->getStatusCode();
            $postBody = $postResponse->getBody()->getContents();
            $postData = json_decode($postBody);

            Log::info("ResumeMatchingRequestJob #{$this->request_id} POST response", [
                'status' => $postStatus,
                'body'   => substr($postBody, 0, 300)
            ]);

            $batchId = $postData->batch_id ?? null;
            if (!$batchId) {
                throw new \Exception("No batch_id received from matching API: " . substr($postBody, 0, 200));
            }

            // Save initial queued state with batch_id
            $matchingRequest->response = $postBody;
            $matchingRequest->status = 2; // Processing in background
            $matchingRequest->save();

            // Step 2: Poll status until complete (up to 60 attempts with 4s interval = ~4 mins)
            $statusUrl = "https://astro-buddy.in/django/api/resumes/match/{$batchId}/status/";
            $maxAttempts = 60;
            $isComplete = false;

            for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
                sleep(4);

                try {
                    $getStatusResponse = $client->get($statusUrl, [
                        'headers' => [
                            'accept'    => 'application/json',
                            'x-api-key' => $apiKey,
                        ]
                    ]);

                    $statusHttp = $getStatusResponse->getStatusCode();
                    $statusBody = $getStatusResponse->getBody()->getContents();

                    if ($statusHttp === 200) {
                        $statusData = json_decode($statusBody);
                        $pending = $statusData->summary->pending ?? null;

                        if ($pending === 0 || ($statusData->status ?? '') === 'done' || !empty($statusData->matches)) {
                            $matchingRequest->response = $statusBody;
                            $matchingRequest->status = 1; // Completed
                            $matchingRequest->save();
                            $isComplete = true;
                            Log::info("ResumeMatchingRequestJob #{$this->request_id} completed successfully on attempt #{$attempt}.");
                            break;
                        }
                    }
                } catch (\GuzzleHttp\Exception\ClientException $ce) {
                    $cStatus = $ce->getResponse()->getStatusCode();
                    if ($cStatus === 429) {
                        // Rate limited: wait slightly longer and continue polling
                        sleep(6);
                    } else {
                        Log::warning("ResumeMatchingRequestJob #{$this->request_id} poll attempt #{$attempt} client error: " . $ce->getMessage());
                    }
                } catch (\Exception $pe) {
                    Log::warning("ResumeMatchingRequestJob #{$this->request_id} poll attempt #{$attempt} error: " . $pe->getMessage());
                }
            }

            // Cleanup uploaded files
            if (!empty($this->jdFileDelete)) {
                Storage::disk('public_uploads')->delete($this->jdFileDelete);
            }
            if (!empty($this->resumeFilesDelete)) {
                Storage::disk('public_uploads')->delete($this->resumeFilesDelete);
            }

            if (!$isComplete) {
                Log::warning("ResumeMatchingRequestJob #{$this->request_id} polling timed out after {$maxAttempts} attempts. Left in status 2 for periodic checker.");
            }

            return 1;
        } catch (\Exception $e) {
            Log::error("ResumeMatchingRequestJob #{$this->request_id} failed: " . $e->getMessage());

            $matchingRequest->status = 3; // Failed
            $matchingRequest->response = json_encode(['error' => $e->getMessage()]);
            $matchingRequest->save();

            // Cleanup on error
            if (!empty($this->jdFileDelete)) {
                Storage::disk('public_uploads')->delete($this->jdFileDelete);
            }
            if (!empty($this->resumeFilesDelete)) {
                Storage::disk('public_uploads')->delete($this->resumeFilesDelete);
            }

            return 0;
        }
    }
}
