{{-- 2nd AI call (interview confirmation) state for one screening call row --}}
@php
    $conf = $item->interviewConfirmation;
    $outcomeBadges = [
        'confirmed' => ['rc-badge--success', 'Confirmed'],
        'rescheduled' => ['rc-badge--indigo', 'Rescheduled'],
        'declined' => ['rc-badge--muted', 'Declined'],
        'problem' => ['rc-badge--muted', 'Concern – HR follow-up'],
    ];
@endphp
@if ($conf)
    @if ($conf->source === 'manual')
        <div class="fs-12 text-muted">Manual</div>
    @endif
    @if (in_array($conf->status, \App\Models\WiraInterviewConfirmation::PENDING_STATUSES))
        @if ($conf->status === 'queued')
            <span class="badge badge-info">Calling…</span>
        @else
            <span class="badge badge-warning text-dark"
                title="Attempt {{ $conf->attempts + 1 }}">{{ $conf->status === 'retry_scheduled' ? 'Retry' : 'Scheduled' }}
                {{ optional($conf->scheduled_at)->setTimezone('Asia/Kolkata')->format('d M, h:i A') }}</span>
        @endif
    @elseif (in_array($conf->status, \App\Models\WiraInterviewConfirmation::DONE_STATUSES))
        @php [$badgeClass, $badgeLabel] = $outcomeBadges[$conf->outcome] ?? ['rc-badge--muted', ucwords(str_replace('_', ' ', $conf->outcome ?? 'unknown'))]; @endphp
        <span class="rc-badge {{ $badgeClass }}"
            title="{{ $conf->summary }}">{{ $badgeLabel }}{{ $conf->status === 'exhausted' ? ' (' . $conf->attempts . ' tries)' : '' }}</span>
        @if ($conf->outcome === 'confirmed' && $conf->interview_day)
            <div class="fs-12 text-muted">{{ $conf->interview_day }}</div>
        @elseif ($conf->outcome === 'rescheduled' && $conf->rescheduled_to)
            <div class="fs-12 text-muted">{{ \Illuminate\Support\Str::limit($conf->rescheduled_to, 40) }}</div>
        @elseif ($conf->outcome === 'declined' && $conf->decline_reason)
            <div class="fs-12 text-muted" title="{{ $conf->decline_reason }}">{{ \Illuminate\Support\Str::limit($conf->decline_reason, 30) }}</div>
        @endif
        @if ($conf->referral)
            <div class="fs-12 text-muted" title="Referral">Ref: {{ $conf->referral }}</div>
        @endif
    @else
        <span class="rc-badge rc-badge--muted"
            title="{{ $secondCallService->exclusionLabel($conf->exclusion_reason) }}">Skipped</span>
    @endif
@elseif ($item->second_call_eligible === true)
    <span class="rc-badge rc-badge--indigo">Eligible</span>
@elseif ($item->second_call_eligible === false)
    <span class="text-muted fs-12"
        title="{{ $secondCallService->exclusionLabel($item->second_call_exclusion_reason) }}">Excluded</span>
@else
    <span class="text-muted fs-12">-</span>
@endif
@if ($conf && ($conf->summary || $conf->attempts))
    <div>
        <a href="javascript:void(0)" class="fs-12" style="color:#7c5cff;"
            onclick="window.wiraOpenSecondCallTab = true; viewWiraCallDetails('{{ $item->call_id }}')"><i
                class="fa fa-headphones"></i> 2nd call details</a>
    </div>
@endif
@if ($secondCallService->canSendManually($item))
    <div class="mt-1">
        <button type="button" class="rc-btn rc-btn--wira js-second-call-send" data-id="{{ $item->id }}"
            style="padding: 3px 10px; font-size: 11.5px;" title="Send the interview confirmation call now">
            <i class="fa fa-phone-volume"></i> Send now
        </button>
    </div>
@endif
