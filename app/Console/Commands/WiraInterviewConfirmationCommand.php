<?php

namespace App\Console\Commands;

use App\Services\WiraInterviewConfirmationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class WiraInterviewConfirmationCommand extends Command
{
    protected $signature = 'wira:interview-confirmations
                            {--no-sync : Do not pull the latest screening results from WIRA first}
                            {--evaluate-days= : Only evaluate eligibility for this many days back (no calls), e.g. to backfill the report}';

    protected $description = 'Evaluate, schedule, dial and track the second WIRA AI call (interview confirmation) for eligible interested candidates';

    public function handle(WiraInterviewConfirmationService $service)
    {
        $config = config('services.wira.interview_confirmation');

        if ($this->option('evaluate-days')) {
            $evaluated = $service->refreshEligibility((int) $this->option('evaluate-days'));
            $this->info("Evaluated {$evaluated} screening calls.");
            return 0;
        }

        if (! $this->option('no-sync')) {
            try {
                Artisan::call('wira:sync-calls', ['--pages' => 3, '--days' => $config['lookback_days']]);
            } catch (\Exception $e) {
                Log::error('WIRA confirmation: screening sync failed: ' . $e->getMessage());
            }
        }

        $evaluated = $service->refreshEligibility($config['lookback_days']);
        $this->info("Evaluated {$evaluated} screening calls.");

        if (! config('services.wira.api_key')) {
            if ($config['enabled']) {
                $this->error('WIRA_AI_API_KEY is not set.');
                return 1;
            }
            $this->info('Second AI call is disabled (WIRA_CONFIRMATION_ENABLED=false): nothing scheduled or dialled.');
            return 0;
        }

        // When automatic calling is disabled, only second calls sent manually from the report are dialled and tracked
        $queued = $config['enabled'] ? $service->queueEligible($config['lookback_days']) : 0;
        $dispatched = $service->dispatchDue(null, ! $config['enabled']);
        $finished = $service->pollQueued();

        if (! $config['enabled']) {
            $this->info('Automatic second AI call is disabled (WIRA_CONFIRMATION_ENABLED=false): only manual calls processed.');
        }

        $this->info("Scheduled {$queued}, dialled {$dispatched}, finished {$finished}.");

        return 0;
    }
}
