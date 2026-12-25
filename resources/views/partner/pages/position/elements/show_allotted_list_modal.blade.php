<div class="modal fade" id="allottedModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content al-modal">
            <div class="al-head">
                <div>
                    <div class="al-eyebrow">Allotted Franchises</div>
                    <h5 class="al-title" id="alTitle">Position</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="al-count" id="alCount">0</span>
                    <button type="button" class="al-close" aria-label="Close">&times;</button>
                </div>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table al-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Franchise / Partner</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Allotted On</th>
                            </tr>
                        </thead>
                        <tbody id="alBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .al-close {
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 10px;
        display: grid;
        place-items: center;
        background: rgba(255, 255, 255, .18);
        color: #fff;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
        transition: all .2s ease;
    }

    .al-close:hover {
        background: rgba(255, 255, 255, .32);
        transform: rotate(90deg);
    }

    .al-modal {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(49, 46, 129, .35);
    }

    .al-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        background: linear-gradient(135deg, #312e81 0%, #4f46e5 55%, #7c3aed 100%);
        color: #fff;
    }

    .al-eyebrow {
        font-size: 11px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        opacity: .8;
        font-weight: 600;
    }

    .al-title {
        margin: 2px 0 0;
        font-family: 'Space Grotesk', sans-serif;
        font-weight: 700;
        font-size: 20px;
    }

    .al-count {
        min-width: 42px;
        text-align: center;
        padding: 6px 12px;
        border-radius: 12px;
        background: rgba(255, 255, 255, .18);
        font-family: 'JetBrains Mono', monospace;
        font-weight: 700;
    }

    .al-table thead th {
        background: #eef2ff;
        color: #3730a3;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .6px;
        border: 0;
        padding: 12px 16px;
        position: sticky;
        top: 0;
    }

    .al-table tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        border-color: #eef0f6;
        font-size: 14px;
    }

    .al-table tbody tr:hover {
        background: #f8f9ff;
    }

    .al-user {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        color: #1e1b4b;
    }

    .al-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        color: #fff;
        font-weight: 700;
        background: linear-gradient(135deg, #4f46e5, #14b8a6);
    }

    .al-badge {
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 6px;
        background: #fef3c7;
        color: #92400e;
        font-weight: 600;
    }

    .al-empty {
        text-align: center;
        padding: 40px 16px !important;
        color: #6b7280;
    }

    html[data-theme="dark"] .al-table thead th {
        background: #1e1b4b;
        color: #c7d2fe;
    }

    html[data-theme="dark"] .al-table tbody td {
        color: #e5e7eb;
        border-color: #2d2b55;
    }

    html[data-theme="dark"] .al-table tbody tr:hover {
        background: #1a1840;
    }

    html[data-theme="dark"] .al-user {
        color: #e0e7ff;
    }
</style>

<script>
    $(document).on('click', '.al-close', function() {
        $('#allottedModal').modal('hide');
    });

    $(document).on('click', '.btn-allotted-list', function() {
        const id = $(this).data('id');
        const esc = s => $('<div>').text(s ?? '-').html();

        $('#alTitle').text($(this).data('title') || 'Position');
        $('#alCount').text('…');
        $('#alBody').html('<tr><td colspan="5" class="al-empty">Loading…</td></tr>');
        $('#allottedModal').modal('show');

        $.get("{{ url('/position') }}/" + id + "/allotted-list")
            .done(function(res) {
                $('#alCount').text(res.count);
                if (!res.count) {
                    $('#alBody').html(
                        '<tr><td colspan="5" class="al-empty">This position has not been allotted to any franchise yet.</td></tr>'
                    );
                    return;
                }
                let rows = '';
                res.data.forEach(function(u, i) {
                    const initial = esc((u.name || '?').charAt(0).toUpperCase());
                    const date = u.allotted_at ? new Date(u.allotted_at.replace(' ', 'T'))
                        .toLocaleDateString('en-IN', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        }) : '-';
                    rows += `<tr>
                        <td>${i + 1}</td>
                        <td>
                            <div class="al-user">
                                <span class="al-avatar">${initial}</span>
                            <div>${esc(u.name)}<div>
                        </div></td>
                        <td>${esc(u.email)}</td>
                        <td>${esc(u.phone)}</td>
                        <td>${date}</td>
                    </tr>`;
                });
                $('#alBody').html(rows);
            })
            .fail(function() {
                $('#alCount').text('0');
                $('#alBody').html(
                    '<tr><td colspan="5" class="al-empty text-danger">Could not load the allotted list.</td></tr>'
                );
            });
    });
</script>