@php
    $reminder = $pipeCandidate->latestInterviewReminder;
    $reminderText = null;
    $reminderColor = '#6c757d';
    if ($reminder) {
        $outcomes = [
            'confirmed' => ['Will attend', '#28a745'],
            'rescheduled' => ['Wants reschedule', '#fd7e14'],
            'declined' => ['Declined', '#dc3545'],
            'problem' => ['Has concern', '#fd7e14'],
            'unknown' => ['No clear answer', '#6c757d'],
        ];
        $states = [
            'scheduled' => ['Scheduled ' . \Carbon\Carbon::parse($reminder->scheduled_at)->format('d M h:i A'), '#17a2b8'],
            'dispatching' => ['Calling...', '#0074ff'],
            'queued' => ['Call placed', '#0074ff'],
            'completed' => ['Call done', '#28a745'],
            'skipped' => ['Skipped', '#6c757d'],
            'canceled' => ['Canceled', '#6c757d'],
            'failed' => ['Failed', '#dc3545'],
        ];
        [$reminderText, $reminderColor] = $reminder->interview_status
            ? $outcomes[$reminder->interview_status] ?? [ucfirst($reminder->interview_status), '#6c757d']
            : $states[$reminder->status] ?? [ucfirst($reminder->status), '#6c757d'];
    }
@endphp
@php
    $upcomingInterview = ! $reminder && optional(app(\App\Services\WiraInterviewReminderService::class)->interviewAt($pipeCandidate))->isFuture();
@endphp
@if ($reminder || $upcomingInterview)
    <div class="candidate-details">
        <div class="details-title" style="cursor: pointer;" title="AI interview reminder call history"
            onclick="event.preventDefault(); event.stopPropagation(); showInterviewReminderCalls({{ $pipeCandidate->id }})">
            <i class="bi bi-telephone-outbound" aria-hidden="true"></i>
            <span style="color: {{ $reminderColor }}; text-decoration: underline;">
                AI Reminder: {{ $reminderText ?? 'Pending' }}
            </span>
        </div>
    </div>
@endif
