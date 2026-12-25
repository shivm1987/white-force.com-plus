{{-- Manual / bulk send of the 2nd AI call (interview confirmation). Only rows with a "Send now" button are sendable. --}}
<div class="rc-bulkbar" style="margin: 0 0 14px;">
    <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
        <span style="font-weight: 600; font-size: 13px; color: var(--rc-head);"><i class="fa fa-phone-volume"
                style="color:#7c5cff;"></i> 2nd AI Call (Interview Confirmation)</span>
        <span class="rc-badge rc-badge--indigo" id="secondCallSelectedBadge">Selected eligible: 0</span>
    </div>
    <div class="rc-bulkbar-left">
        <button type="button" class="rc-btn" onclick="selectSecondCallEligibleRows()">
            <i class="fa fa-check-double"></i> Select All Eligible (this page)
        </button>
        <button type="button" class="rc-btn rc-btn--wira" id="secondCallBulkSendBtn" onclick="sendSecondCallForSelected()">
            <i class="fa fa-paper-plane"></i> Send 2nd Call to Selected
        </button>
    </div>
</div>

<script>
    function secondCallSendableIds($checkboxes) {
        var ids = [];
        $checkboxes.each(function() {
            if ($(this).closest('tr').find('.js-second-call-send').length) {
                ids.push($(this).val());
            }
        });
        return ids;
    }

    function updateSecondCallSelectedBadge() {
        $('#secondCallSelectedBadge').text('Selected eligible: ' + secondCallSendableIds($('.wira-row-checkbox:checked')).length);
    }

    function selectSecondCallEligibleRows() {
        $('.wira-row-checkbox').prop('checked', false);
        $('.js-second-call-send').each(function() {
            $(this).closest('tr').find('.wira-row-checkbox').prop('checked', true);
        });
        if (typeof updateWiraSelectedCount === 'function') updateWiraSelectedCount();
        updateSecondCallSelectedBadge();
        toastr.info('Selected ' + $('.js-second-call-send').length + ' eligible candidate(s) on this page.');
    }

    function postSecondCall(ids, $btn) {
        var original = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Sending...');
        $.ajax({
            url: "{{ route('wira.ai.second_call.send') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                ids: ids
            },
            success: function(response) {
                (response.success ? toastr.success : toastr.warning)(response.message, '', {
                    timeOut: 8000
                });
                if (response.success) {
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                }
            },
            error: function(xhr) {
                toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Could not send the 2nd call.');
            },
            complete: function() {
                $btn.prop('disabled', false).html(original);
            }
        });
    }

    function sendSecondCallForSelected() {
        var $checked = $('.wira-row-checkbox:checked');
        var ids = secondCallSendableIds($checked);
        if (!ids.length) {
            toastr.warning('Select at least one eligible (interested) candidate. Only rows with a "Send now" button can get the 2nd call.');
            return;
        }
        var skipped = $checked.length - ids.length;
        var msg = 'Send the interview confirmation call to ' + ids.length + ' eligible candidate(s)?' +
            (skipped ? '\n' + skipped + ' selected row(s) are not eligible and will be ignored.' : '');
        if (!confirm(msg)) return;
        postSecondCall(ids, $('#secondCallBulkSendBtn'));
    }

    $(document).on('click', '.js-second-call-send', function() {
        if (!confirm('Send the interview confirmation call to this candidate now?')) return;
        postSecondCall([$(this).data('id')], $(this));
    });

    $(document).on('change', '.wira-row-checkbox, #selectAllWiraRows', updateSecondCallSelectedBadge);
</script>
