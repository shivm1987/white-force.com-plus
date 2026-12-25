<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Pipeline;
use App\Services\WiraInterviewReminderService;

class SendInterviewReminder extends Command
{
    protected $signature = 'interview:reminder';
    protected $description = 'Send interview reminder before interview time';

    public function handle(WiraInterviewReminderService $service)
    {
        // Interview date/time are IST wall-clock values
        $now = Carbon::now('Asia/Kolkata');

        // where (not whereDate) so the interview_date index is used
        Pipeline::where('interview_date', $now->toDateString())
            ->whereNotNull('interview_time_from')->orderBy('id')->chunk(100, function ($pipelines) use ($service, $now) {
                foreach ($pipelines as $pipeline) {
                    $interviewDateTime = $service->interviewAt($pipeline);
                    if (! $interviewDateTime) {
                        continue;
                    }
                    $minutes = $now->diffInMinutes($interviewDateTime, false);
                    // Already sent for this interview; a sent_at from before a reschedule does not count
                    $sentAt = $pipeline->interview_reminder_sent_at ? Carbon::parse($pipeline->interview_reminder_sent_at, 'Asia/Kolkata') : null;
                    if ($sentAt && $sentAt->gte($interviewDateTime->copy()->subHours(3))) {
                        continue;
                    }
                    // About 2 hours before; a later run still sends it when an earlier one was missed
                    if ($minutes <= 120 && $minutes >= 30) {
                        try {
                            sendWhatsappInterviewReminder($pipeline);
                        } catch (\Throwable $e) {
                            \Log::error("interview:reminder WhatsApp failed (pipeline {$pipeline->id}): " . $e->getMessage());
                        }
                        $pipeline->interview_reminder_sent_at = $now->format('Y-m-d H:i:s');
                        $pipeline->save();
                    }
                }
            });
    }
}
