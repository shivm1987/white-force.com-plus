<?php

namespace App\Jobs;

use App\Models\Position;
use App\Services\GoogleIndexingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NotifyGoogleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $backoff = 120; // seconds between retries

    public function __construct(
        public Position $position,
        public string   $notificationType = 'URL_UPDATED' // URL_UPDATED | URL_DELETED
    ) {}

    public function handle(GoogleIndexingService $indexing): void
    {
        $url    = $this->position->public_url;
        $result = $indexing->notify($url, $this->notificationType);

        $isSuccess = $result['success'] && in_array($result['status_code'], [200, 201]);

        // ---------------------------------------------------------------
        // 1. Save to job_posted_tos
        // ---------------------------------------------------------------
        $posted = DB::table('job_posted_tos')->where([
            'job_id'     => $this->position->id,
            'publish_to' => 'google',
        ])->first();

        $postedData = [
            'user_id'           => $this->position->created_by,
            'job_id'            => $this->position->id,
            'publish_to'        => 'google',
            'status'            => $isSuccess ? 'success' : 'failed',
            'response'          => json_encode($result['body']),
            'software_category' => $this->position->software_category,
            'updated_at'        => now(),
        ];

        if ($posted) {
            DB::table('job_posted_tos')
                ->where('id', $posted->id)
                ->update($postedData);
        } else {
            DB::table('job_posted_tos')->insert(array_merge($postedData, [
                'created_at' => now(),
            ]));
        }

        // ---------------------------------------------------------------
        // 2. Save raw response to portal_responses
        // ---------------------------------------------------------------
        DB::table('portal_responses')->insert([
            'job_id'            => $this->position->id,
            'portal'            => 'google',
            'response'          => json_encode($result['body']),
            'is_success'        => $isSuccess ? 1 : 0,
            'software_category' => $this->position->software_category,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        // ---------------------------------------------------------------
        // 3. Log on failure so we can debug
        // ---------------------------------------------------------------
        if (!$isSuccess) {
            Log::error('Google Indexing API failed', [
                'position_id' => $this->position->id,
                'type'        => $this->notificationType,
                'result'      => $result,
            ]);

            // Throw so Laravel retries the job
            throw new \RuntimeException(
                'Google Indexing API returned error: ' . json_encode($result['body'])
            );
        }
    }

    public function failed(\Throwable $e): void
    {
        Log::critical('NotifyGoogleJob permanently failed', [
            'position_id' => $this->position->id,
            'error'       => $e->getMessage(),
        ]);

        // Mark as permanently failed after all retries exhausted
        DB::table('job_posted_tos')->where([
            'job_id'     => $this->position->id,
            'publish_to' => 'google',
        ])->update([
            'status'     => 'permanently_failed',
            'updated_at' => now(),
        ]);
    }
}
