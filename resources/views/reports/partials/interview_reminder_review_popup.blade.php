@php
    $fmt = function ($value) {
        return $value ? \Carbon\Carbon::parse($value)->format('d M, h:i A') : '-';
    };
    $stageLabels = \App\Http\Controllers\InterviewReminderReportController::STAGE_LABELS;
@endphp
<div class="modal-header" style="background: #f6f7fc; border-bottom: 1px solid #ecedf6;">
    <div>
        <h5 class="modal-title mb-0" style="font-weight: 600;">
            <i class="fa fa-user-check" style="color: #2faa57;"></i> Candidates who confirmed the interview: follow-up
        </h5>
        <small class="text-muted">
            Candidates who told the AI reminder call they will attend the interview (last {{ $lookbackDays }} days). If the stage is still not updated {{ $graceHours }} hours after the interview, add a remark here; it will appear in the pipeline remarks.
        </small>
    </div>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
</div>
<div class="modal-body" style="max-height: 70vh; overflow-y: auto; font-size: 13px;">

    <div class="d-flex flex-wrap mb-3" style="gap: 10px;">
        @foreach ([
            ['Said will attend', $totals['will_attend'], '#2faa57'],
            ['Interview time passed', $totals['interview_over'], '#6b6bff'],
            ['Stage updated', $totals['stage_updated'], '#1f9e86'],
            ['Did Not Attend', $totals['not_attend'], '#F6A609'],
            ['Stage NOT updated', $totals['pending'], '#FF4C61'],
            ['GM remark added', $totals['reviewed'], '#8a8f98'],
        ] as [$label, $value, $color])
            <div style="flex: 1 1 130px; border: 1px solid #ecedf6; border-left: 4px solid {{ $color }}; border-radius: 8px; padding: 8px 12px;">
                <div style="font-size: 20px; font-weight: 700;">{{ $value }}</div>
                <div class="text-muted" style="font-size: 12px;">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <h6 style="font-weight: 600;">Recruiter-wise</h6>
    <div style="overflow-x: auto;">
        <table class="table table-bordered table-sm mb-3" style="font-size: 12px;">
            <thead style="background: #f6f7fc;">
                <tr>
                    <th>Recruiter</th>
                    <th class="text-center">Will attend</th>
                    <th class="text-center">Interview time passed</th>
                    <th class="text-center">Stage updated</th>
                    <th class="text-center">Did Not Attend</th>
                    <th class="text-center">Stage NOT updated</th>
                    <th class="text-center">GM remark added</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teams as $t)
                    <tr>
                        <td>{{ $t['user']->name ?? 'Unknown' }}</td>
                        <td class="text-center">{{ $t['will_attend'] }}</td>
                        <td class="text-center">{{ $t['interview_over'] }}</td>
                        <td class="text-center text-success">{{ $t['stage_updated'] }}</td>
                        <td class="text-center">{{ $t['not_attend'] }}</td>
                        <td class="text-center {{ $t['pending'] ? 'text-danger font-weight-bold' : '' }}">{{ $t['pending'] }}</td>
                        <td class="text-center">{{ $t['reviewed'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">No candidate said "will attend" in the last {{ $lookbackDays }} days.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h6 style="font-weight: 600;">Remark required ({{ $pending->count() }})</h6>
    @forelse ($pending as $r)
        <div class="irr-review-row" id="irr-review-{{ $r->id }}" style="border: 1px solid #ecedf6; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px;">
            <div class="d-flex justify-content-between flex-wrap" style="gap: 6px;">
                <div>
                    <b>{{ $r->candidate->name ?? '-' }}</b>
                    <span class="text-muted">({{ $r->candidate->mobile ?? $r->phone }})</span>
                    <br>
                    <span class="text-muted">{{ $r->position->position_name ?? '-' }}{{ $r->position && $r->position->clientNameText() ? ' · ' . $r->position->clientNameText() : '' }}</span>
                </div>
                <div class="text-right">
                    <span>Recruiter: <b>{{ $r->user->name ?? '-' }}</b></span><br>
                    <span class="text-muted">Interview: {{ $fmt($r->interview_at) }}</span><br>
                    <span class="badge badge-light">Stage: {{ $stageLabels[$r->pipeline->stage] ?? ucfirst(str_replace('_', ' ', (string) $r->pipeline->stage)) }}</span>
                </div>
            </div>
            <div class="d-flex mt-2" style="gap: 8px;">
                <textarea class="form-control form-control-sm" rows="1" maxlength="1000" id="irr-review-text-{{ $r->id }}"
                    placeholder="Add a remark (e.g. spoke to recruiter, candidate attended / did not attend, stage updated)"></textarea>
                <button type="button" class="btn btn-primary btn-sm" style="white-space: nowrap;" onclick="irrReviewSave({{ $r->id }})">Save</button>
            </div>
        </div>
    @empty
        <div class="text-center text-muted p-3">All candidates have their stage updated or a remark added.</div>
    @endforelse
</div>
<div class="modal-footer" style="justify-content: space-between;">
    <a href="{{ route('reports.interviewReminderReport', ['tab' => 'confirmed', 'stage_update' => 'not_updated']) }}" class="btn btn-light btn-sm">
        <i class="fa fa-external-link-alt"></i> Full report
    </a>
    <div>
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="irrReviewSnooze()">Remind me in {{ $snoozeHours }} hours</button>
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
    </div>
</div>
