<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\RelatedCandidateToken;

class ClearAutoRelatedCandidateMails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:clear-auto-related-candidates {--all : Clear all NewSendMailJob queue entries} {--count : Only count the pending jobs without deleting} {--from-date=2026-05-25 : Delete or count jobs created on or after this date (YYYY-MM-DD)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deletes or counts automated or all related candidate mail jobs from the database queue with date filtering';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $clearAll = $this->option('all');
        $onlyCount = $this->option('count');
        $fromDateStr = $this->option('from-date');

        $fromTimestamp = null;
        if ($fromDateStr) {
            try {
                $fromTimestamp = \Carbon\Carbon::parse($fromDateStr, 'Asia/Kolkata')->startOfDay()->timestamp;
            } catch (\Exception $e) {
                $this->error("Invalid --from-date format. Please use YYYY-MM-DD.");
                return 1;
            }
        }

        if ($onlyCount) {
            $this->info('Analyzing queued mail jobs...');
            if ($fromDateStr) {
                $this->info("Filtering jobs created on or after: {$fromDateStr} (Timestamp: {$fromTimestamp})");
            }
        } else {
            $this->info($clearAll ? 'Starting cleanup of ALL NewSendMailJob jobs...' : 'Starting cleanup of automated mail jobs...');
            if ($fromDateStr) {
                $this->info("Filtering jobs created on or after: {$fromDateStr} (Timestamp: {$fromTimestamp})");
            }
            Log::info($clearAll ? 'Starting cleanup of ALL NewSendMailJob jobs...' : 'Starting cleanup of automated mail jobs...');
        }

        if (!DB::getSchemaBuilder()->hasTable('jobs')) {
            $this->error('The jobs table does not exist.');
            return 1;
        }

        // Get automated tokens from the last 2 days
        $automatedTokens = RelatedCandidateToken::where('is_automated', 1)
            ->where('created_at', '>=', now()->subDays(2))
            ->pluck('token')
            ->toArray();

        // Fetch all jobs in the database queue
        $jobs = DB::table('jobs')->get();
        $totalJobs = $jobs->count();
        $newSendMailJobsTotal = 0;
        $newSendMailJobsAutomated = 0;
        $jobsToDelete = [];

        foreach ($jobs as $job) {
            $payload = $job->payload;

            // Check if it is a mail job
            if (strpos($payload, 'NewSendMailJob') !== false) {
                // Apply date filter
                if ($fromTimestamp !== null && isset($job->created_at) && $job->created_at < $fromTimestamp) {
                    continue;
                }

                $newSendMailJobsTotal++;

                $isAutomated = false;
                foreach ($automatedTokens as $token) {
                    if (strpos($payload, $token) !== false) {
                        $isAutomated = true;
                        break;
                    }
                }

                if ($isAutomated) {
                    $newSendMailJobsAutomated++;
                }

                if ($clearAll || $isAutomated) {
                    $jobsToDelete[] = $job->id;
                }
            }
        }

        if ($onlyCount) {
            $this->line("------------------------------------------------");
            $this->info("Total jobs in 'jobs' table: " . $totalJobs);
            $this->info("Total NewSendMailJob queued (after {$fromDateStr}): " . $newSendMailJobsTotal);
            $this->info("Total Automated NewSendMailJob (token-matched, after {$fromDateStr}): " . $newSendMailJobsAutomated);
            $this->line("------------------------------------------------");
            return 0;
        }

        $deleteCount = count($jobsToDelete);
        if ($deleteCount > 0) {
            DB::table('jobs')->whereIn('id', $jobsToDelete)->delete();
        }

        $this->info("Successfully deleted {$deleteCount} mail jobs from the queue (created on/after {$fromDateStr}).");
        if (!$onlyCount) {
            Log::info("Successfully deleted {$deleteCount} mail jobs from the queue.");
        }
        return 0;
    }
}
