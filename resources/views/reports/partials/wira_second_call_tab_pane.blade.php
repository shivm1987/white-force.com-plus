{{-- 2nd AI call (interview confirmation) details tab in the call details modal. The screening call stays in the other tabs. --}}
<style>
    .rc-sc2-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-bottom: 14px; }
    .rc-sc2-stat { background: var(--rc-card-2); border: 1px solid var(--rc-border); border-radius: 12px; padding: 10px 12px; }
    .rc-sc2-stat .lbl { display: block; font-size: 11.5px; color: #6b7280; margin-bottom: 3px; }
    .rc-sc2-stat .val { font-size: 14px; font-weight: 600; color: var(--rc-head); margin: 0; word-break: break-word; }
    .rc-sc2-msg { padding: 7px 11px; border-radius: 10px; margin-bottom: 6px; max-width: 85%; font-size: 13px; white-space: pre-wrap; }
    .rc-sc2-msg.ai { background: #eef2ff; }
    .rc-sc2-msg.user { background: #ecfdf5; margin-left: auto; }
    .rc-sc2-msg .who { display: block; font-size: 11px; font-weight: 600; color: #6b7280; margin-bottom: 2px; }
    .rc-sc2-attempts { width: 100%; font-size: 12.5px; }
    .rc-sc2-attempts th, .rc-sc2-attempts td { padding: 6px 8px; border-bottom: 1px solid var(--rc-border); text-align: left; }
</style>
<div class="tab-pane fade" id="tab-second-call" role="tabpanel">
    <div class="rc-sc2-grid" id="sc2_stats"></div>
    <div id="sc2_recording" class="mb-3"></div>
    <div class="rc-info-box" style="--bx:#7c5cff;">
        <strong><i class="fa fa-align-left"></i> 2nd Call Summary</strong>
        <p id="sc2_summary" class="mb-0"></p>
    </div>
    <div class="rc-info-box" style="--bx:#0284c7;" id="sc2_attempts_box">
        <strong><i class="fa fa-list-ol"></i> Call Attempts</strong>
        <table class="rc-sc2-attempts mt-2">
            <thead>
                <tr><th>#</th><th>Result</th><th>Call status</th><th>Time</th></tr>
            </thead>
            <tbody id="sc2_attempts"></tbody>
        </table>
    </div>
    <div class="rc-info-box" style="--bx:#2faa57;">
        <strong><i class="fa fa-comments"></i> 2nd Call Transcript</strong>
        <div class="rc-chat-scroll mt-2" id="sc2_transcript"></div>
    </div>
</div>

<script>
    function renderSecondCallTab(sc) {
        var $item = $('#tab-second-call-item');
        if (!sc) {
            if ($('#tab-second-call-link').hasClass('active')) {
                $('#tab-summary-link').trigger('click');
            }
            $item.addClass('d-none');
            return;
        }
        $item.removeClass('d-none');
        if (window.wiraOpenSecondCallTab) {
            window.wiraOpenSecondCallTab = false;
            setTimeout(function() {
                $('#tab-second-call-link').trigger('click');
            }, 0);
        }

        var esc = function(v) {
            return $('<div>').text(v === null || v === undefined ? '' : String(v)).html();
        };
        var label = function(v) {
            return v ? String(v).replace(/_/g, ' ').replace(/\b\w/g, function(c) {
                return c.toUpperCase();
            }) : '-';
        };
        var statusLabels = {
            scheduled: 'Scheduled', retry_scheduled: 'Retry scheduled', dispatching: 'Calling…', queued: 'Calling…',
            completed: 'Completed', exhausted: 'Not reached (all attempts)', skipped: 'Skipped', failed: 'Rejected by WIRA'
        };

        var stats = [
            ['Result', sc.outcome ? label(sc.outcome) : (statusLabels[sc.status] || label(sc.status))],
            ['Sent', (sc.source === 'manual' ? 'Manually' : 'Automatically') + (sc.initiated_by ? ' by ' + sc.initiated_by : '')],
            ['Attempts', sc.attempts || 0],
            ['Duration', sc.duration ? (Math.floor(sc.duration / 60) ? Math.floor(sc.duration / 60) + ' min ' : '') + (sc.duration % 60) + ' sec' : '-']
        ];
        if (sc.interview_day) stats.push(['Interview day', sc.interview_day]);
        if (sc.rescheduled_to) stats.push(['Rescheduled to', sc.rescheduled_to]);
        if (sc.decline_reason) stats.push(['Decline reason', sc.decline_reason]);
        if (sc.concern) stats.push(['Candidate concern', sc.concern]);
        if (sc.referral) stats.push(['Referral', sc.referral]);
        if (sc.exclusion) stats.push(['Why not called', sc.exclusion]);
        if (['scheduled', 'retry_scheduled'].indexOf(sc.status) !== -1 && sc.scheduled_at) stats.push(['Next call at', sc.scheduled_at]);
        if (sc.completed_at) stats.push(['Finished at', sc.completed_at]);
        else if (sc.last_attempt_at) stats.push(['Last call at', sc.last_attempt_at]);

        $('#sc2_stats').html(stats.map(function(s) {
            return '<div class="rc-sc2-stat"><span class="lbl">' + esc(s[0]) + '</span><p class="val">' + esc(s[1]) + '</p></div>';
        }).join(''));

        $('#sc2_recording').html(sc.recording_url ?
            '<audio controls preload="none" style="width:100%;"><source src="' + esc(sc.recording_url) + '"></audio>' : '');
        $('#sc2_summary').text(sc.summary || 'No summary yet.');

        var attempts = Array.isArray(sc.attempt_log) ? sc.attempt_log : [];
        $('#sc2_attempts_box').toggleClass('d-none', attempts.length === 0);
        $('#sc2_attempts').html(attempts.map(function(a) {
            return '<tr><td>' + esc(a.attempt) + '</td><td>' + esc(label(a.outcome)) + '</td><td>' + esc(label(a.call_status)) +
                '</td><td>' + esc(a.at) + '</td></tr>';
        }).join(''));

        var transcript = Array.isArray(sc.transcript) ? sc.transcript : [];
        $('#sc2_transcript').html(transcript.length ? transcript.map(function(m) {
            var isAi = (m.role || '') !== 'user';
            return '<div class="rc-sc2-msg ' + (isAi ? 'ai' : 'user') + '"><span class="who">' + (isAi ? 'WIRA AI' : 'Candidate') +
                '</span>' + esc(m.content || m.text || '') + '</div>';
        }).join('') : '<p class="text-muted mb-0">No transcript yet.</p>');
    }
</script>
