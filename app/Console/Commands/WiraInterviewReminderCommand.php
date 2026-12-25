<?php

namespace App\Console\Commands;

use App\Services\WiraInterviewReminderService;
use Illuminate\Console\Command;

class WiraInterviewReminderCommand extends Command
{
    protected $signature = 'wira:interview-reminders';

    protected $description = 'Schedule, dial and track WIRA AI reminder calls before pipeline interviews';

    public function handle(WiraInterviewReminderService $service)
    {
        if (! config('services.wira.interview_reminder.enabled')) {
            $this->info('Interview reminder calls are disabled (WIRA_REMINDER_ENABLED=false).');
            return 0;
        }

        if (! config('services.wira.api_key')) {
            $this->error('WIRA_AI_API_KEY is not set.');
            return 1;
        }

        $scheduled = $service->syncSchedules();
        $dispatched = $service->dispatchDue();
        $finished = $service->pollQueued();

        $this->info("Scheduled {$scheduled}, dialled {$dispatched}, finished {$finished}.");

        return 0;
    }
}
