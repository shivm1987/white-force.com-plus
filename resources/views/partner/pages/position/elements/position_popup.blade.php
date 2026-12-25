<style>
    .pcp-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: rgba(15, 23, 42, .6);
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .pcp-card {
        width: 100%;
        max-width: 480px;
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(15, 23, 42, .35);
    }

    .pcp-head {
        padding: 26px;
        color: #fff;
        background: linear-gradient(135deg, #06b6d4, #2563eb);
    }

    .pcp-head h4 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #fff;
    }

    .pcp-head p {
        margin: 6px 0 0;
        opacity: .9;
    }

    .pcp-list {
        max-height: 320px;
        overflow-y: auto;
        padding: 16px 20px;
    }

    .pcp-item {
        padding: 14px;
        margin-bottom: 10px;
        border-radius: 12px;
        background: #f0f9ff;
        border-left: 4px solid #2563eb;
    }

    .pcp-title {
        font-weight: 700;
        color: #0f172a;
    }

    .pcp-meta {
        margin-top: 4px;
        font-size: 13px;
        color: #64748b;
    }

    .pcp-foot {
        padding: 0 20px 20px;
        text-align: right;
    }

    .pcp-btn {
        padding: 10px 26px;
        border: 0;
        border-radius: 9px;
        color: #fff;
        font-weight: 700;
        cursor: pointer;
        background: linear-gradient(135deg, #06b6d4, #2563eb);
    }
</style>

<div class="pcp-overlay" id="pcpOverlay">
    <div class="pcp-card">
        <div class="pcp-head">
            <h4>New Positions</h4>
            <p id="pcpCount"></p>
        </div>
        <div class="pcp-list" id="pcpList"></div>
        <div class="pcp-foot">
            <button type="button" class="pcp-btn" id="pcpClose">Got it</button>
        </div>
    </div>
</div>

<script>
    $(function() {
        $.get("{{ route('position.notifications.unseen') }}", function(res) {
            if (!res.total) {
                return;
            }

            $('#pcpCount').text(res.total + (res.total === 1 ? ' new position has' :
                ' new positions have') + ' been created.');

            $.each(res.positions, function(index, position) {
                var meta = [position.industry, position.skills_set].filter(Boolean).join(' | ');
                var item = $('<div class="pcp-item"></div>');

                item.append($('<div class="pcp-title"></div>').text(position.title));
                item.append($('<div class="pcp-meta"></div>').text(meta));
                $('#pcpList').append(item);
            });

            $('#pcpOverlay').css('display', 'flex');
        });

        $('#pcpClose').on('click', function() {
            $('#pcpOverlay').hide();

            $.post("{{ route('position.notifications.seen') }}", {
                _token: "{{ csrf_token() }}"
            });
        });
    });
</script>
