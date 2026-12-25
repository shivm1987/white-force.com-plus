{{-- ============ FRANCHISE REMARKS MODAL (PositionList me ek baar include) ============ --}}
<div class="modal fade fr-modal" id="franchiseRemarksModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content fr-content">
            <div class="fr-head">
                <div>
                    <div class="fr-eyebrow">Franchise Remarks</div>
                    <h5 class="fr-title" id="frPositionName">Position</h5>
                </div>
                <button type="button" class="fr-close" data-dismiss="modal" data-bs-dismiss="modal"
                    aria-label="Close">&times;</button>
            </div>

            <div class="fr-body">
                {{-- Left: franchise threads (sirf senior) --}}
                <aside class="fr-side" id="frSide">
                    <button type="button" class="fr-new-btn" onclick="frShowCompose()">
                        <i class="fa-solid fa-pen-to-square"></i> New Remark
                    </button>
                    <div class="fr-side-title">Conversations</div>
                    <div class="fr-thread-list" id="frThreadList"></div>
                </aside>

                {{-- Right: compose (senior) ya chat --}}
                <section class="fr-main">
                    <div class="fr-compose" id="frCompose" style="display:none;">
                        <div class="fr-compose-title">Send a remark to franchises</div>
                        <p class="fr-compose-sub">Each selected franchise receives this remark in its own private
                            conversation. Franchises cannot see each other's conversations.</p>
                        <input type="text" class="form-control fr-search" id="frFranchiseSearch"
                            placeholder="Search franchises..." oninput="frFilterFranchises(this.value)">
                        <div class="fr-select-all">
                            <label><input type="checkbox" id="frSelectAll" onchange="frToggleAll(this.checked)">
                                Select all visible</label>
                            <span id="frSelectedCount">0 selected</span>
                        </div>
                        <div class="fr-franchise-list" id="frFranchiseList"></div>
                    </div>

                    <div class="fr-chat" id="frChat" style="display:none;">
                        <div class="fr-chat-head">
                            <div>
                                <div class="fr-chat-with" id="frChatWith">Senior Team</div>
                                <div class="fr-chat-note">Private conversation</div>
                            </div>
                            <div class="fr-status-wrap" id="frStatusWrap" style="display:none;">
                                <label for="frStatus">Working Status</label>
                                <select id="frStatus" class="form-control"
                                    onchange="frUpdateStatus(this.value)"></select>
                            </div>
                        </div>
                        <div class="fr-messages" id="frMessages"></div>
                    </div>

                    <div class="fr-empty-main" id="frEmptyMain">
                        <i class="fa-solid fa-comments"></i>
                        <p>Select a conversation or create a new remark.</p>
                    </div>

                    <div class="fr-foot" id="frFoot" style="display:none;">
                        <textarea id="frMessageText" class="form-control fr-input" rows="2" placeholder="Write your remark..."></textarea>
                        <button type="button" class="fr-send" id="frSendBtn" onclick="frSend()">
                            <i class="fa-solid fa-paper-plane"></i> Send
                        </button>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<style>
    .fr-content {
        border: 0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 30px 60px -20px rgba(20, 20, 60, .45);
    }

    .fr-content,
    .fr-content * {
        font-family: "Poppins", sans-serif;
    }

    .fr-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 18px 24px;
        background: linear-gradient(45deg, #862d6c, #ae6507, #882f66);
        color: #fff;
        position: relative;
    }

    .fr-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        opacity: .85;
    }

    .fr-title {
        margin: 2px 0 0;
        color: #fff;
        font-size: 19px;
        font-weight: 700;
    }

    .fr-close {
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

    .fr-body {
        display: flex;
        height: 560px;
        max-height: 75vh;
        background: #f8fafc;
    }

    .fr-side {
        width: 290px;
        flex-shrink: 0;
        border-right: 1px solid #E8E8FA;
        background: #fff;
        display: flex;
        flex-direction: column;
        padding: 14px;
    }

    .fr-new-btn {
        border: 0;
        border-radius: 12px;
        padding: 11px 14px;
        color: #fff;
        font-weight: 600;
        font-size: 13px;
        background: linear-gradient(115deg, #2f384e 60%, #1f273a);
        box-shadow: 0 10px 20px -10px rgba(63, 62, 237, .8);
    }

    .fr-side-title {
        margin: 16px 4px 8px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #8a93a3;
    }

    .fr-thread-list {
        overflow-y: auto;
        flex: 1;
    }

    .fr-thread {
        padding: 10px 12px;
        border-radius: 12px;
        border: 1px solid transparent;
        cursor: pointer;
        margin-bottom: 6px;
        transition: background .15s, border-color .15s;
    }

    .fr-thread:hover {
        background: #F7F7FF;
    }

    .fr-thread.active {
        background: #eef0ff;
        border-color: #d8d8ff;
    }

    .fr-thread-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    .fr-thread-name {
        font-weight: 600;
        font-size: 13.5px;
        color: #20264a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .fr-unread {
        background: #ef4444;
        color: #fff;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        padding: 1px 8px;
    }

    .fr-thread-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 5px;
        font-size: 11px;
        color: #8a93a3;
    }

    .fr-badge {
        border-radius: 999px;
        padding: 2px 9px;
        font-size: 10.5px;
        font-weight: 600;
    }

    .fr-st-not_started {
        background: #f1f5f9;
        color: #64748b;
    }

    .fr-st-working {
        background: #dcfce7;
        color: #15803d;
    }

    .fr-st-cv_shared {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .fr-st-on_hold {
        background: #fef3c7;
        color: #b45309;
    }

    .fr-st-closed {
        background: #fee2e2;
        color: #b91c1c;
    }

    .fr-side-empty {
        color: #94a3b8;
        font-size: 12.5px;
        text-align: center;
        padding: 20px 6px;
    }

    .fr-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .fr-compose {
        padding: 18px 22px;
        overflow-y: auto;
        flex: 1;
    }

    .fr-compose-title {
        font-weight: 700;
        font-size: 16px;
        color: #20264a;
    }

    .fr-compose-sub {
        font-size: 12.5px;
        color: #64748b;
        margin: 4px 0 12px;
    }

    .fr-search {
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .fr-select-all {
        display: flex;
        justify-content: space-between;
        font-size: 12.5px;
        color: #475569;
        margin-bottom: 8px;
    }

    .fr-select-all label {
        margin: 0;
        cursor: pointer;
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .fr-franchise-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 8px;
    }

    .fr-franchise {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 9px 12px;
        border-radius: 10px;
        background: #fff;
        border: 1px solid #E8E8FA;
        cursor: pointer;
        font-size: 13px;
        color: #20264a;
        margin: 0;
    }

    .fr-franchise:has(input:checked) {
        border-color: #7c3aed;
        background: #f5f3ff;
    }

    .fr-chat {
        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .fr-chat-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 12px 22px;
        background: #fff;
        border-bottom: 1px solid #E8E8FA;
    }

    .fr-chat-with {
        font-weight: 700;
        color: #20264a;
        font-size: 15px;
    }

    .fr-chat-note {
        font-size: 11.5px;
        color: #8a93a3;
    }

    .fr-status-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .fr-status-wrap label {
        margin: 0;
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        white-space: nowrap;
    }

    .fr-status-wrap select {
        border-radius: 10px;
        min-width: 150px;
        height: 36px;
        font-size: 13px;
    }

    .fr-messages {
        flex: 1;
        overflow-y: auto;
        padding: 18px 22px;
    }

    .fr-msg {
        max-width: 72%;
        margin-bottom: 12px;
    }

    .fr-msg.mine {
        margin-left: auto;
    }

    .fr-bubble {
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 13.5px;
        white-space: pre-wrap;
        word-break: break-word;
        background: #fff;
        color: #1e293b;
        border: 1px solid #E8E8FA;
        box-shadow: 0 4px 12px rgba(15, 23, 42, .05);
    }

    .fr-msg.mine .fr-bubble {
        background: linear-gradient(135deg, #3F3EED, #6b6bff);
        color: #fff;
        border: 0;
    }

    .fr-msg-meta {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
    }

    .fr-msg.mine .fr-msg-meta {
        text-align: right;
    }

    .fr-empty-main {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
    }

    .fr-empty-main i {
        font-size: 40px;
        opacity: .35;
        margin-bottom: 10px;
    }

    .fr-foot {
        display: flex;
        gap: 10px;
        align-items: flex-end;
        padding: 12px 18px;
        background: #fff;
        border-top: 1px solid #E8E8FA;
    }

    .fr-input {
        border-radius: 12px;
        resize: vertical;
    }

    .fr-send {
        border: 0;
        border-radius: 12px;
        padding: 11px 20px;
        color: #fff;
        font-weight: 600;
        white-space: nowrap;
        background: linear-gradient(135deg, #3F3EED, #7c3aed);
        box-shadow: 0 8px 18px -8px rgba(63, 62, 237, .7);
    }

    .fr-send:disabled {
        opacity: .6;
    }

    .opc-fr-btn {
        position: relative;
    }

    .opc-fr-badge {
        background: #ef4444;
        color: #fff;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        padding: 1px 7px;
        margin-left: 4px;
    }

    @media (max-width: 768px) {
        .fr-body {
            flex-direction: column;
            height: auto;
            max-height: none;
        }

        .fr-side {
            width: 100%;
            max-height: 220px;
            border-right: 0;
            border-bottom: 1px solid #E8E8FA;
        }

        .fr-messages {
            max-height: 50vh;
        }
    }

    html[data-theme="dark"] .fr-body,
    html[data-theme="dark"] .fr-messages {
        background: #10141c;
    }

    html[data-theme="dark"] .fr-side,
    html[data-theme="dark"] .fr-chat-head,
    html[data-theme="dark"] .fr-foot {
        background: #151a24;
        border-color: #24272d;
    }

    html[data-theme="dark"] .fr-thread-name,
    html[data-theme="dark"] .fr-chat-with,
    html[data-theme="dark"] .fr-compose-title {
        color: #eef0f6;
    }

    html[data-theme="dark"] .fr-thread:hover,
    html[data-theme="dark"] .fr-thread.active {
        background: #1b2130;
        border-color: #2a3040;
    }

    html[data-theme="dark"] .fr-bubble,
    html[data-theme="dark"] .fr-franchise {
        background: #1b2130;
        color: #dfe3ea;
        border-color: #2a3040;
    }
</style>

<script>
    var FR = {
        position: null,
        mode: null,
        threadId: null,
        threadFranchiseId: null,
        franchises: [],
        statuses: {}
    };

    var frUrls = {
        index: "{{ route('franchise.remarks.index', ':p') }}",
        send: "{{ route('franchise.remarks.send', ':p') }}",
        thread: "{{ route('franchise.remarks.thread', ':t') }}",
        status: "{{ route('franchise.remarks.status', ':t') }}"
    };

    function frToast(type, msg) {
        if (window.toastr) {
            toastr[type](msg);
            return;
        }
        if (window.Swal) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                timer: 2500,
                showConfirmButton: false,
                icon: type,
                title: msg
            });
            return;
        }
        alert(msg);
    }

    function frFail(xhr, fallback) {
        if (xhr.status === 401 || xhr.status === 419) {
            frToast('error', 'Your session has expired. Please log in again.');
            setTimeout(function() {
                window.location.reload();
            }, 1500);
            return;
        }
        frToast('error', (xhr.responseJSON && xhr.responseJSON.message) || fallback);
    }

    function frShow(panel) {
        $('#frCompose, #frChat, #frEmptyMain').hide();
        $(panel).css('display', panel === '#frCompose' ? 'block' : 'flex');
        $('#frFoot').css('display', panel === '#frEmptyMain' ? 'none' : 'flex');
    }

    function openFranchiseRemarks(positionId, positionName) {
        var modalEl = document.getElementById('franchiseRemarksModal');
        if (modalEl.parentElement !== document.body) document.body.appendChild(modalEl);

        FR.position = positionId;
        FR.threadId = null;
        FR.threadFranchiseId = null;
        $('#frPositionName').text(positionName || 'Position');
        $('#frMessageText').val('');
        $('#frThreadList').html('<div class="fr-side-empty"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
        frShow('#frEmptyMain');
        $(modalEl).modal('show');

        frLoadIndex();
        frStartPolling();
    }

    // Har 15 sec me chat + list + status refresh (modal khula rehne tak)
    var frPollTimer = null;

    function frStartPolling() {
        frStopPolling();
        frPollTimer = setInterval(frRefresh, 15000);
    }

    function frStopPolling() {
        if (frPollTimer) clearInterval(frPollTimer);
        frPollTimer = null;
    }

    $(document).on('hidden.bs.modal', '#franchiseRemarksModal', frStopPolling);

    function frRefresh() {
        if (!FR.position || $('#frStatus').is(':focus')) return;

        $.get(frUrls.index.replace(':p', FR.position)).done(function(res) {
            if (res.mode === 'senior') {
                FR.franchises = res.franchises || FR.franchises;
                frRenderThreads(res.threads || []);

                // Compose khula ho to chhedo mat, chat khuli ho to uske naye messages laao
                if (FR.threadId && $('#frChat').is(':visible')) {
                    $.get(frUrls.thread.replace(':t', FR.threadId)).done(function(r) {
                        frRenderChat(r.thread, r.thread.franchise_name);
                    });
                }
            } else {
                frRenderChat(res.thread, 'Senior Team');
            }
        });
    }

    function frLoadIndex(openThreadId) {
        $.get(frUrls.index.replace(':p', FR.position))
            .done(function(res) {
                FR.mode = res.mode;
                FR.statuses = res.statuses || {};

                if (res.mode === 'senior') {
                    $('#frSide').show();
                    FR.franchises = res.franchises || [];
                    frRenderThreads(res.threads || []);

                    var target = openThreadId || FR.threadId;
                    if (target) {
                        frOpenThread(target);
                    } else if (!(res.threads || []).length) {
                        frShowCompose();
                    }
                } else {
                    // Franchise: sirf apni conversation
                    $('#frSide').hide();
                    frRenderChat(res.thread, 'Senior Team');
                }
            })
            .fail(function(xhr) {
                frFail(xhr, 'Unable to load remarks.');
            });
    }

    function frRenderThreads(threads) {
        var box = $('#frThreadList').empty();
        if (!threads.length) {
            box.html('<div class="fr-side-empty">No conversations yet. Use "New Remark" to tag franchises.</div>');
            return;
        }
        threads.forEach(function(t) {
            var item = $('<div class="fr-thread">').attr('data-id', t.id).toggleClass('active', t.id == FR
                    .threadId)
                .on('click', function() {
                    frOpenThread(t.id);
                });
            var top = $('<div class="fr-thread-top">').append($('<span class="fr-thread-name">').text(t.name));
            if (t.unread > 0 && t.id != FR.threadId) top.append($('<span class="fr-unread">').text(t.unread));
            var meta = $('<div class="fr-thread-meta">').append(
                $('<span class="fr-badge">').addClass('fr-st-' + t.work_status).text(FR.statuses[t
                    .work_status] || t.work_status),
                $('<span>').text(t.last_at || '')
            );
            box.append(item.append(top, meta));
        });
    }

    function frOpenThread(threadId) {
        FR.threadId = threadId;
        $('.fr-thread').removeClass('active').filter('[data-id="' + threadId + '"]').addClass('active')
            .find('.fr-unread').remove();
        $('#frMessages').html('<div class="fr-side-empty"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
        frShow('#frChat');

        $.get(frUrls.thread.replace(':t', threadId))
            .done(function(res) {
                frRenderChat(res.thread, res.thread.franchise_name);
            })
            .fail(function(xhr) {
                frFail(xhr, 'Unable to load the conversation.');
            });
    }

    // .text() se render: message me HTML ho to bhi safe
    function frRenderChat(thread, chatWith) {
        frShow('#frChat');
        $('#frChatWith').text(chatWith || 'Conversation');
        $('#frMessageText').attr('placeholder', FR.mode === 'senior' ? 'Reply to this franchise...' :
            'Write a message to the senior team...');

        var box = $('#frMessages').empty();

        if (!thread) {
            FR.threadId = null;
            $('#frStatusWrap').hide();
            box.html(
                '<div class="fr-side-empty">No messages yet. Start the conversation with the senior team below.</div>'
            );
            return;
        }

        FR.threadId = thread.id;
        FR.threadFranchiseId = thread.franchise_user_id;

        var sel = $('#frStatus').empty();
        $.each(FR.statuses, function(key, label) {
            sel.append($('<option>').val(key).text(label));
        });
        sel.val(thread.work_status);
        $('#frStatusWrap').css('display', 'flex');

        if (!thread.messages.length) {
            box.html('<div class="fr-side-empty">No messages yet.</div>');
        }
        thread.messages.forEach(function(m) {
            box.append(
                $('<div class="fr-msg">').toggleClass('mine', m.mine).append(
                    $('<div class="fr-bubble">').text(m.text),
                    $('<div class="fr-msg-meta">').text(m.by + ' · ' + m.at)
                )
            );
        });
        box.scrollTop(box[0].scrollHeight);
    }

    function frShowCompose() {
        FR.threadId = null;
        $('.fr-thread').removeClass('active');
        $('#frFranchiseSearch').val('');
        $('#frSelectAll').prop('checked', false);
        $('#frMessageText').attr('placeholder', 'Write the remark for the selected franchises...');

        var list = $('#frFranchiseList').empty();
        if (!FR.franchises.length) {
            list.html('<div class="fr-side-empty">No active franchises found.</div>');
        }
        FR.franchises.forEach(function(f) {
            list.append(
                $('<label class="fr-franchise">').attr('data-name', (f.name || '').toLowerCase()).append(
                    $('<input type="checkbox" class="fr-franchise-cb">').val(f.id).on('change',
                        frUpdateSelectedCount),
                    $('<span>').text(f.name)
                )
            );
        });
        frUpdateSelectedCount();
        frShow('#frCompose');
    }

    function frFilterFranchises(q) {
        q = (q || '').toLowerCase().trim();
        $('#frFranchiseList .fr-franchise').each(function() {
            $(this).toggle(!q || $(this).attr('data-name').indexOf(q) !== -1);
        });
    }

    function frToggleAll(checked) {
        $('#frFranchiseList .fr-franchise:visible .fr-franchise-cb').prop('checked', checked);
        frUpdateSelectedCount();
    }

    function frUpdateSelectedCount() {
        $('#frSelectedCount').text($('.fr-franchise-cb:checked').length + ' selected');
    }

    function frSend() {
        var text = $.trim($('#frMessageText').val());
        var btn = $('#frSendBtn');
        if (!text) {
            frToast('error', 'Please write a remark.');
            return;
        }

        var data = {
            _token: "{{ csrf_token() }}",
            message: text
        };
        var composing = $('#frCompose').is(':visible');

        if (FR.mode === 'senior') {
            var ids = composing ?
                $('.fr-franchise-cb:checked').map(function() {
                    return this.value;
                }).get() : [FR.threadFranchiseId];
            if (!ids.length || !ids[0]) {
                frToast('error', 'Please select at least one franchise.');
                return;
            }
            data.franchise_ids = ids;
        }

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Sending...');

        $.post(frUrls.send.replace(':p', FR.position), data)
            .done(function(res) {
                $('#frMessageText').val('');
                frToast('success', res.message || 'Sent.');

                if (FR.mode === 'senior') {
                    // Ek hi franchise ko bheja to seedha uski chat kholo
                    var openId = composing ?
                        ((res.thread_ids || []).length === 1 ? res.thread_ids[0] : null) :
                        FR.threadId;
                    FR.threadId = openId;
                    frLoadIndex(openId);
                    if (!openId) frShow('#frEmptyMain');
                } else {
                    frRenderChat(res.thread, 'Senior Team');
                }
            })
            .fail(function(xhr) {
                frFail(xhr, 'Failed to send the remark.');
            })
            .always(function() {
                btn.prop('disabled', false).html('<i class="fa-solid fa-paper-plane"></i> Send');
            });
    }

    function frUpdateStatus(status) {
        if (!FR.threadId) return;
        $.post(frUrls.status.replace(':t', FR.threadId), {
                _token: "{{ csrf_token() }}",
                work_status: status
            })
            .done(function(res) {
                frToast('success', res.message || 'Status updated.');
                if (FR.mode === 'senior') {
                    $('.fr-thread[data-id="' + FR.threadId + '"] .fr-badge')
                        .attr('class', 'fr-badge fr-st-' + status).text(FR.statuses[status] || status);
                }
            })
            .fail(function(xhr) {
                frFail(xhr, 'Failed to update the status.');
            });
    }
</script>
