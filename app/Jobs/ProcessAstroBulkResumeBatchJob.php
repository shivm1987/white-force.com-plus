<?php

namespace App\Jobs;

use App\Models\TempBulkParsedResume;
use App\Services\AstroResumeParserService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessAstroBulkResumeBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $batchId;
    protected $tempIds;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 15;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $backoff = 5;

    /**
     * Create a new job instance.
     *
     * @param string $batchId
     * @param array $tempIds
     */
    public function __construct(string $batchId, array $tempIds = [])
    {
        $this->batchId = $batchId;
        $this->tempIds = $tempIds;
    }

    /**
     * Execute the job.
     *
     * @param AstroResumeParserService $parserService
     * @return void
     */
    public function handle(AstroResumeParserService $parserService)
    {
        if (empty($this->batchId)) {
            return;
        }

        $statusData = $parserService->getBatchStatus($this->batchId);
        if (!$statusData || !isset($statusData['resumes'])) {
            // Retry later if batch is not ready yet
            $this->release(5);
            return;
        }

        $resumes = $statusData['resumes'] ?? [];
        $allCompleted = true;

        foreach ($resumes as $resumeItem) {
            $status = $resumeItem['status'] ?? 'pending';
            $apiFile = $resumeItem['file'] ?? '';
            $originalFileName = basename($apiFile);

            // Match with TempBulkParsedResume
            $temp = null;
            if (!empty($this->tempIds)) {
                $temp = TempBulkParsedResume::whereIn('id', $this->tempIds)
                    ->where(function ($q) use ($originalFileName) {
                        $q->where('file_name', 'like', '%' . $originalFileName . '%')
                          ->orWhere('link', 'like', '%' . $originalFileName . '%');
                    })
                    ->first();
            }

            if (!$temp && !empty($originalFileName)) {
                $temp = TempBulkParsedResume::where('status', 0)
                    ->where(function ($q) use ($originalFileName) {
                        $q->where('file_name', 'like', '%' . $originalFileName . '%')
                          ->orWhere('link', 'like', '%' . $originalFileName . '%');
                    })
                    ->orderBy('id', 'desc')
                    ->first();
            }

            if (in_array($status, ['done', 'failed', 'error'])) {
                $parserService->saveCandidateFromParsedData($resumeItem, $temp);
            } else {
                $allCompleted = false;
            }
        }

        if (!$allCompleted) {
            // Still some files pending in Celery queue, poll again after 5 seconds
            $this->release(5);
        }
    }
}
