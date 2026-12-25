<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TempBulkParsedResume;
use App\Services\AstroResumeParserService;
use Illuminate\Support\Facades\Log;

class BulkResumeParsing extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bulkresume:parsing';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Parse pending bulk resumes via Django + Groq LLM API';

    protected $parserService;

    /**
     * Create a new command instance.
     *
     * @param AstroResumeParserService $parserService
     */
    public function __construct(AstroResumeParserService $parserService)
    {
        parent::__construct();
        $this->parserService = $parserService;
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->info('Starting Bulk Resume Parsing Job...');

        // 1. Process records that already have a batch_id (recent 24h batches only, max 10 to avoid API rate limits)
        $batches = TempBulkParsedResume::where('status', 0)
            ->whereNotNull('batch_id')
            ->where('created_at', '>=', now()->subHours(24))
            ->groupBy('batch_id')
            ->orderByRaw('MAX(id) DESC')
            ->select('batch_id')
            ->take(10)
            ->get();

        foreach ($batches as $b) {
            $batchId = $b->batch_id;
            usleep(300000); // 300ms pause to avoid hitting 429 Too Many Requests rate limit
            $this->info("Checking status for batch: {$batchId}");

            $statusData = $this->parserService->getBatchStatus($batchId);
            if (empty($statusData['resumes'])) {
                continue;
            }

            $batchTemps = TempBulkParsedResume::where('batch_id', $batchId)->where('status', 0)->get();
            $tempsByResumeId = [];
            foreach ($batchTemps as $t) {
                $decoded = json_decode($t->response, true);
                if (!empty($decoded['resume_id'])) {
                    $tempsByResumeId[(int)$decoded['resume_id']] = $t;
                }
            }

            foreach ($statusData['resumes'] as $resumeItem) {
                $status = $resumeItem['status'] ?? '';
                if (!in_array($status, ['done', 'failed', 'error', 'duplicate', 'skipped'])) {
                    continue;
                }

                $resumeId = (int)($resumeItem['id'] ?? 0);
                $matchedTemp = ($resumeId > 0 && isset($tempsByResumeId[$resumeId])) ? $tempsByResumeId[$resumeId] : null;

                if (!$matchedTemp) {
                    $apiFile = $resumeItem['file'] ?? '';
                    $apiFileName = basename($apiFile);
                    $apiSlug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($apiFileName, PATHINFO_FILENAME)));
                    foreach ($batchTemps as $t) {
                        if ($t->status != 0) continue;
                        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($t->file_name, PATHINFO_FILENAME)));
                        if ($slug === $apiSlug || str_contains($apiSlug, $slug) || str_contains($slug, $apiSlug)) {
                            $matchedTemp = $t;
                            break;
                        }
                    }
                }

                if ($matchedTemp && $matchedTemp->status == 0) {
                    $candidateId = $this->parserService->saveCandidateFromParsedData($resumeItem, $matchedTemp);
                    $this->info("Processed Temp ID {$matchedTemp->id}: Status {$status}, Candidate: " . ($candidateId ?: 'Duplicate/None'));
                }
            }
        }

        // 2. Upload pending records that do NOT have a batch_id yet (process newest first)
        $pendingWithoutBatch = TempBulkParsedResume::where('status', 0)
            ->where(function ($q) {
                $q->whereNull('response')->orWhere('response', 'not like', '%batch_id%');
            })
            ->orderBy('id', 'desc')
            ->take(50)
            ->get();

        $chunks = $pendingWithoutBatch->chunk(10);
        foreach ($chunks as $chunk) {
            $filesToUpload = [];
            $tempMap = [];

            foreach ($chunk as $temp) {
                $rawLink = $temp->link;
                $cleanFilename = basename($rawLink);
                
                // Paths to check on server
                $possiblePaths = [
                    public_path('parser_resume/' . $cleanFilename),
                    '/home/admin/web/white-force.com/public_html/plus/parser_resume/' . $cleanFilename,
                    '/home/admin/web/white-force.com/public_html/plus/public/bulk_resume_to_parse/' . $cleanFilename,
                ];

                $foundPath = null;
                foreach ($possiblePaths as $path) {
                    if (file_exists($path)) {
                        $foundPath = $path;
                        break;
                    }
                }

                if ($foundPath) {
                    $filesToUpload[] = [
                        'path' => $foundPath,
                        'name' => $cleanFilename,
                    ];
                    $tempMap[] = $temp;
                } else {
                    $temp->status = 2;
                    $temp->error_message = "File not found locally on server: {$cleanFilename}";
                    $temp->save();
                    $this->warn("File not found for Temp ID {$temp->id}: {$cleanFilename}");
                }
            }

            if (!empty($filesToUpload)) {
                $uploadResult = $this->parserService->uploadResumes($filesToUpload);
                if ($uploadResult && !empty($uploadResult['batch_id'])) {
                    $batchId = $uploadResult['batch_id'];
                    $this->info("Uploaded batch of " . count($filesToUpload) . " resumes. Batch ID: {$batchId}");

                    foreach ($tempMap as $t) {
                        $t->response = json_encode(['batch_id' => $batchId]);
                        $t->save();
                    }
                } else {
                    $this->error("Failed to upload batch to parser API.");
                }
            }
        }

        $this->info('Bulk Resume Parsing run completed.');
    }
}
