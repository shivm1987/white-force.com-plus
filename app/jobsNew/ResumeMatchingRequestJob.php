<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\ResumeMatchingRequest;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Storage;

class ResumeMatchingRequestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $request_id;
    public $resumeFiles;
    public $jdFile;
    public $timeout = 0;


    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($request_id,$jdFile,$resumeFiles,$jdFileDelete,$resumeFilesDelete)
    {
        $this->request_id = $request_id;
        $this->resumeFiles = $resumeFiles;
        $this->jdFile = $jdFile;
        $this->jdFileDelete = $jdFileDelete;
        $this->resumeFilesDelete = $resumeFilesDelete;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $resume_matching_request = ResumeMatchingRequest::find($this->request_id);
        $resume_matching_request->status = 2;
        $resume_matching_request->save();
        try{
            $apiEndpoint = 'https://happyhire.co.in/ats/bulk_best_candidate/api/pdf_url';
            $data = [
                "multiple_resume_url" => $this->resumeFiles,
                "single_jd_url" => $this->jdFile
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
            if ($response === false) {
                if (curl_errno($curl) == 300) {
                    $resume_matching_request->status = 4;
                    $resume_matching_request->save();
                    return 0;
                } else {
                    $resume_matching_request->status = 3;
                    $resume_matching_request->response = $response;
                    $resume_matching_request->save();
                    return 0;
                }
            }
            
            $responseBodyData = json_decode($response);
            if(empty($responseBodyData) || empty($responseBodyData->resume)){
                $resume_matching_request->status = 5;
                $resume_matching_request->response = $response;
                $resume_matching_request->matching_request_data = $data;
                $resume_matching_request->save();
                return 0;
            }
            $responses['resumes'] = $responseBodyData->resume;
            //$responses['best_candidates'] = $responseBodyData->best_candidate;
            $resume_matching_request->response = $responses;
            $resume_matching_request->status = 1;
            $resume_matching_request->save();
            if(!empty($this->jdFileDelete) && !empty($this->resumeFilesDelete)) {
                Storage::disk('public_uploads')->delete($this->jdFileDelete);
                Storage::disk('public_uploads')->delete($this->resumeFilesDelete);
            }
            return 1;
        } catch(Exception $e){
            $resume_matching_request->status = 3;
            $resume_matching_request->response = $e->getMessage();
            $resume_matching_request->save();
            return 0;
        }
    }
}
