{{-- ============ POSITION WORKERS MODAL (PositionList me ek baar include) ============ --}}
<div class="modal fade pw-modal" id="positionWorkersModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content pw-content">
            <div class="pw-head">
                <div>
                    <div class="pw-eyebrow">Working On This Position</div>
                    <h5 class="pw-title" id="pwPositionName">Position</h5>
                </div>
                <button type="button" class="pw-close" data-dismiss="modal" data-bs-dismiss="modal"
                    aria-label="Close">&times;</button>
            </div>

            <div class="pw-stats">
                <div class="pw-stat" style="--pw-c:#3F3EED;">
                    <span class="pw-stat-lbl">Working</span>
                    <strong id="pwWorkers">0</strong>
                </div>
                <div class="pw-stat" style="--pw-c:#7c3aed;">
                    <span class="pw-stat-lbl">Candidate</span>
                    <strong id="pwCvTotal">0</strong>
                </div>
                <div class="pw-stat" style="--pw-c:#12a150;">
                    <span class="pw-stat-lbl">CV Uploaded</span>
                    <strong id="pwWithCv">0</strong>
                </div>
                <div class="pw-stat" style="--pw-c:#f59e0b;">
                    <span class="pw-stat-lbl">No CV Yet</span>
                    <strong id="pwNoCv">0</strong>
                </div>

            </div>

            <div class="pw-body">
                <table class="pw-table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Candidates Added</th>
                            <th>CVs Uploaded</th>
                            <th>Last CV Date</th>
                            <th>Stage</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="pwRows"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    var pwUrl = "{{ route('position.workers', ':p') }}";

    function openPositionWorkers(positionId, positionName) {
        var modalEl = document.getElementById('positionWorkersModal');
        if (modalEl.parentElement !== document.body) document.body.appendChild(modalEl);

        $('#pwPositionName').text(positionName || 'Position');
        $('#pwWorkers, #pwWithCv, #pwNoCv, #pwCvTotal').text('0');
        $('#pwRows').html(
            '<tr><td colspan="7" class="pw-empty"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>');
        $(modalEl).modal('show');

        $.get(pwUrl.replace(':p', positionId))
            .done(function(res) {
                $('#pwWorkers').text(res.workers);
                $('#pwWithCv').text(res.cv_total);
                $('#pwNoCv').text(res.candidates - res.cv_total);
                $('#pwCvTotal').text(res.candidates);

                var body = $('#pwRows').empty();
                if (!res.rows.length) {
                    body.html(
                        '<tr><td colspan="7" class="pw-empty">No one has started working on this position yet.</td></tr>'
                    );
                    return;
                }
                res.rows.forEach(function(r, i) {
                    body.append($('<tr>').append(
                        $('<td>').text(i + 1),
                        $('<td class="pw-name">').text(r.name),
                        $('<td>').text(r.category),
                        $('<td>').text(r.candidates),
                        $('<td>').text(r.cv_uploaded),
                        $('<td>').text(r.last_cv_date),
                        $('<td>').append(
                            $('<div style="max-height:130px;overflow-y:auto;">').append(
                                r.stages.map(function(s) {
                                    return $('<div style="font-size:12px;margin-bottom:4px;">').append(
                                        $('<span>').text(s.name + ': '),
                                        $('<strong style="color:#3F3EED;">').text(s.stage)
                                    );
                                })
                            )
                        ),
                        $('<td>').append(
                            $('<span class="pw-badge">').addClass(r.status)
                            .text(r.status === 'cv' ? 'CV Uploaded' : 'Working - No CV Yet'),
                            r.no_cv > 0 ?
                            $('<div style="margin-top:4px;font-size:11px;color:#b45309;">')
                            .text('No CV: ' + r.pending.join(', ')) :
                            null
                        )
                    ));
                });
            })
            .fail(function(xhr) {
                var msg = (xhr.status === 401 || xhr.status === 419) ?
                    'Your session has expired. Please log in again.' :
                    ((xhr.responseJSON && xhr.responseJSON.message) || 'Unable to load data.');
                $('#pwRows').html($('<tr>').append($('<td colspan="7" class="pw-empty">').text(msg)));
            });
    }
</script>

<style>
    .pw-content {
        border: 0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 30px 60px -20px rgba(20, 20, 60, .45);
    }

    .pw-content,
    .pw-content * {
        font-family: "Poppins", sans-serif;
    }

    .pw-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 24px;
        background: linear-gradient(45deg, #862d6c, #ae6507, #882f66);
        color: #fff;
    }

    .pw-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        opacity: .85;
    }

    .pw-title {
        margin: 2px 0 0;
        color: #fff;
        font-size: 19px;
        font-weight: 700;
    }

    .pw-close {
        background: rgba(255, 255, 255, .2);
        border: 0;
        color: #fff;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
    }

    .pw-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        padding: 18px 22px 6px;
        background: #f8fafc;
    }

    .pw-stat {
        background: #fff;
        border-radius: 14px;
        padding: 12px 14px;
        border: 1px solid #E8E8FA;
        border-top: 4px solid var(--pw-c);
        box-shadow: 0 8px 18px -14px rgba(8, 58, 94, .4);
    }

    .pw-stat-lbl {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #64748b;
    }

    .pw-stat strong {
        font-size: 24px;
        color: var(--pw-c);
    }

    .pw-body {
        padding: 14px 22px 22px;
        background: #f8fafc;
        max-height: 420px;
        overflow-y: auto;
    }

    .pw-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
        font-size: 13px;
    }

    .pw-table th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #64748b;
        padding: 0 10px;
        text-align: left;
    }

    .pw-table td {
        background: #fff;
        padding: 11px 10px;
        color: #20264a;
        border-top: 1px solid #E8E8FA;
        border-bottom: 1px solid #E8E8FA;
    }

    .pw-table td:first-child {
        border-left: 1px solid #E8E8FA;
        border-radius: 10px 0 0 10px;
    }

    .pw-table td:last-child {
        border-right: 1px solid #E8E8FA;
        border-radius: 0 10px 10px 0;
    }

    .pw-name {
        font-weight: 600;
        text-transform: capitalize;
    }

    .pw-badge {
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .pw-badge.cv {
        background: #dcfce7;
        color: #15803d;
    }

    .pw-badge.working {
        background: #fef3c7;
        color: #b45309;
    }

    .pw-empty {
        text-align: center;
        color: #94a3b8;
        padding: 30px 0 !important;
    }

    @media (max-width: 768px) {
        .pw-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    html[data-theme="dark"] .pw-stats,
    html[data-theme="dark"] .pw-body {
        background: #10141c;
    }

    html[data-theme="dark"] .pw-stat,
    html[data-theme="dark"] .pw-table td {
        background: #151a24;
        border-color: #24272d;
        color: #dfe3ea;
    }
</style>
