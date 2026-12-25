@php
    $fmt = function ($value) {
        return $value ? \Carbon\Carbon::parse($value)->format('d M Y, h:i A') : '-';
    };
    $statusColors = [
        'confirmed' => 'success',
        'rescheduled' => 'warning',
        'declined' => 'danger',
        'problem' => 'warning',
        'unknown' => 'secondary',
    ];
    $rowStatusLabels = [
        'scheduled' => ['Scheduled', 'info'],
        'dispatching' => ['Calling...', 'primary'],
        'queued' => ['Call placed', 'primary'],
        'completed' => ['Call done', 'success'],
        'skipped' => ['Skipped', 'secondary'],
        'canceled' => ['Canceled', 'secondary'],
        'failed' => ['Failed', 'danger'],
    ];
@endphp
<div class="modal-header custom-modal-header">
    <div class="col-sm-12">
        <h3>AI Interview Reminder Calls</h3>
        <small>
            {{ $pipelineData->candidate->name ?? '' }} ({{ $pipelineData->candidate->mobile ?? '-' }})
            &middot; {{ $pipelineData->position->position_name ?? '' }}
        </small>
        <br>
        <small>Current interview: <b>{{ $nextInterviewAt ? $nextInterviewAt->format('d M Y, h:i A') : 'Not scheduled' }}</b></small>
    </div>
</div>
<div class="modal-body custom-modal-body" id="modal-body">
    <div class="p-3">
        @forelse ($reminders as $reminder)
            @php
                [$rowLabel, $rowColor] = $rowStatusLabels[$reminder->status] ?? [ucfirst($reminder->status), 'secondary'];
            @endphp
            <div class="card mb-3" style="border: 1px solid #e5e9eb;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <div><b>Interview:</b> {{ $fmt($reminder->interview_at) }}</div>
                            <small class="text-muted">
                                @if ($reminder->dispatched_at)
                                    Call placed: {{ $fmt($reminder->dispatched_at) }}
                                @else
                                    Call time: {{ $fmt($reminder->scheduled_at) }}
                                @endif
                            </small>
                        </div>
                        <div class="text-end">
                            <span class="badge badge-{{ $rowColor }}">{{ $rowLabel }}</span>
                            @if ($reminder->interview_status)
                                <span class="badge badge-{{ $statusColors[$reminder->interview_status] ?? 'secondary' }}">
                                    {{ $service->statusLabel($reminder->interview_status) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    @if (in_array($reminder->status, ['skipped', 'canceled']))
                        <small class="text-muted d-block mt-2">Reason: {{ $service->skipLabel($reminder->skip_reason) }}</small>
                    @endif
                    @if ($reminder->status === 'failed' && $reminder->last_error)
                        <small class="text-danger d-block mt-2">Error: {{ \Illuminate\Support\Str::limit($reminder->last_error, 200) }}</small>
                    @endif

                    @if ($reminder->call_status)
                        <div class="mt-2" style="font-size: 13px;">
                            <div>Call status: <b>{{ ucfirst(str_replace('_', ' ', $reminder->call_status)) }}</b>
                                @if ($reminder->duration !== null)
                                    &middot; Duration: {{ gmdate('i:s', (int) $reminder->duration) }}
                                @endif
                                @if ($reminder->hangup_cause)
                                    &middot; Hangup: {{ str_replace('_', ' ', $reminder->hangup_cause) }}
                                @endif
                            </div>
                            @if ($reminder->rescheduled_time)
                                <div>Rescheduled to: <b>{{ $reminder->rescheduled_time }}</b></div>
                            @endif
                            @if ($reminder->problem_reason)
                                <div>Reason / concern: {{ $reminder->problem_reason }}</div>
                            @endif
                            @if ($reminder->referral)
                                <div>Referral: {{ $reminder->referral }}</div>
                            @endif
                        </div>
                    @endif

                    @if ($reminder->recording_url)
                        <audio controls preload="none" src="{{ $reminder->recording_url }}" style="width: 100%; height: 34px;" class="mt-2"></audio>
                    @endif

                    @if (! empty($reminder->transcript))
                        <details class="mt-2">
                            <summary style="cursor: pointer; font-size: 13px;">Transcript</summary>
                            <div style="max-height: 250px; overflow-y: auto; font-size: 12px; background: #f8f9fa; padding: 8px; border-radius: 6px;">
                                @foreach ($reminder->transcript as $line)
                                    @php
                                        $speaker = is_array($line) ? ($line['role'] ?? $line['speaker'] ?? $line['from'] ?? '') : '';
                                        $text = is_array($line) ? ($line['content'] ?? $line['text'] ?? $line['message'] ?? json_encode($line, JSON_UNESCAPED_UNICODE)) : $line;
                                    @endphp
                                    <div class="mb-1">
                                        @if ($speaker)
                                            <b>{{ in_array(strtolower($speaker), ['assistant', 'ai', 'bot', 'agent', 'model']) ? 'Wira' : (in_array(strtolower($speaker), ['user', 'candidate', 'human']) ? 'Candidate' : ucfirst($speaker)) }}:</b>
                                        @endif
                                        {{ is_string($text) ? $text : json_encode($text, JSON_UNESCAPED_UNICODE) }}
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center text-muted p-4">
                No reminder call yet.<br>
                <small>
                    @if ($nextInterviewAt)
                        AI reminder call is placed about {{ (int) config('services.wira.interview_reminder.lead_minutes', 120) / 60 }} hours before the interview
                        (calling hours {{ config('services.wira.interview_reminder.window_start', '10:00') }}–{{ config('services.wira.interview_reminder.window_end', '20:00') }}).
                    @else
                        Schedule an interview first; the reminder call is set up automatically.
                    @endif
                </small>
            </div>
        @endforelse
    </div>
</div>
