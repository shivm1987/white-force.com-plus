{{-- WIRA report: upload a new resume for a call's candidate; it is parsed and the candidate profile is updated --}}
<div class="modal fade rc-modal" id="wiraResumeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-file-arrow-up me-2"></i>Update Candidate Resume</h5>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body text-start">
                <input type="hidden" id="wira_resume_call_id">
                <p class="mb-2" style="font-size:13px;">Candidate: <strong id="wira_resume_candidate">-</strong></p>
                <div class="mb-2">
                    <label class="form-label">New resume (PDF, max 5 MB)</label>
                    <input type="file" id="wira_resume_file" class="form-control" accept="application/pdf,.pdf">
                </div>
                <p class="text-muted mb-0" style="font-size:12px;">The resume is parsed automatically and the
                    candidate's profile (skills, experience, education, contact details…) is updated from it.
                    Name and mobile are only filled if they are empty.</p>
                <div id="wira_resume_result" class="mt-3 d-none" style="font-size:13px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="rc-btn" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                <button type="button" class="rc-btn rc-btn--primary" id="wiraResumeUploadBtn"
                    onclick="uploadWiraResume()">
                    <i class="fa fa-upload me-1"></i> Upload &amp; Update Profile
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openWiraResumeModal(callHistoryId, candidateName) {
        $('#wira_resume_call_id').val(callHistoryId);
        $('#wira_resume_candidate').text(candidateName || '-');
        $('#wira_resume_file').val('');
        $('#wira_resume_result').addClass('d-none').html('');
        $('#wiraResumeUploadBtn').prop('disabled', false);
        $('#wiraResumeModal').modal('show');
    }

    function uploadWiraResume() {
        var file = $('#wira_resume_file')[0].files[0];
        if (!file) {
            toastr.warning('Please choose a PDF resume.');
            return;
        }
        if (!/\.pdf$/i.test(file.name)) {
            toastr.warning('Only PDF resumes are supported.');
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            toastr.warning('Resume must be 5 MB or smaller.');
            return;
        }

        var formData = new FormData();
        formData.append('_token', "{{ csrf_token() }}");
        formData.append('call_history_id', $('#wira_resume_call_id').val());
        formData.append('resume', file);

        var $btn = $('#wiraResumeUploadBtn');
        var original = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Parsing resume...');

        $.ajax({
            url: "{{ route('wira.ai.update_resume') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            timeout: 120000,
            success: function(res) {
                var fields = (res.updated_fields || []);
                var esc = function(v) {
                    return $('<div>').text(v).html();
                };
                $('#wira_resume_result').removeClass('d-none').html(
                    '<div class="alert alert-success mb-0"><strong>' + esc(res.message) + '</strong><br>' +
                    (fields.length ? 'Updated: ' + fields.map(esc).join(', ') :
                        'Resume saved; no profile field changed.') + '</div>');
                toastr.success(res.message);
            },
            error: function(xhr) {
                var msg = (xhr.responseJSON && (xhr.responseJSON.message ||
                    (xhr.responseJSON.errors && Object.values(xhr.responseJSON.errors)[0][0]))) || 'Resume update failed.';
                $('#wira_resume_result').removeClass('d-none')
                    .html('<div class="alert alert-danger mb-0">' + $('<div>').text(msg).html() + '</div>');
                toastr.error(msg);
            },
            complete: function() {
                $btn.prop('disabled', false).html(original);
            }
        });
    }
</script>
