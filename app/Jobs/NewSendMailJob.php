<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NewSendMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if (empty($this->data) || !is_array($this->data)) {
            Log::warning("NewSendMailJob: Received empty or invalid data payload.");
            return;
        }

        $ch = curl_init();
        $url = 'https://happyhire.co.in/bulk_validate/interview_schedule/api/';
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($this->data));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $curl_error = curl_error($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);
        $isSuccess = false;
        if (!$curl_error && $http_code == 200 && is_array($result)) {
            if (isset($result['valid_emails']) && is_array($result['valid_emails'])) {
                $candEmail = $this->data['candidate_email'] ?? null;
                if ($candEmail && in_array($candEmail, $result['valid_emails'])) {
                    $isSuccess = true;
                }
            } elseif (isset($result['status']) && $result['status'] == 'success') {
                $isSuccess = true;
            }
        }

        // Only update related_candidate_tokens if token_id is provided
        // (Interview scheduled/rescheduled jobs do not use tokens, only candidate shortlist mails use tokens)
        if (!empty($this->data['token_id'])) {
            try {
                DB::table('related_candidate_tokens')
                    ->where('id', $this->data['token_id'])
                    ->update([
                        'mail_status' => $isSuccess ? 'success' : 'failed',
                        'mail_response' => $isSuccess ? null : ($curl_error ?: $response),
                        'updated_at' => now(),
                    ]);
            } catch (\Throwable $e) {
                Log::error("NewSendMailJob: Failed to update token ID " . $this->data['token_id'] . ": " . $e->getMessage());
            }
        }
    }
}
