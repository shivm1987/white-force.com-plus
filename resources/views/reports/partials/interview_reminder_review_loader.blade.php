{{-- GM follow-up popup for "will attend" candidates (AI interview reminder). Included in both master layouts. --}}
@php
    $irrReview = app(\App\Services\InterviewReminderReviewService::class);
    $irrUser = \Illuminate\Support\Facades\Auth::user();
@endphp
@if ($irrUser && $irrReview->canReview($irrUser))
    <div class="modal fade" id="irrReviewModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content" id="irrReviewContent"></div>
        </div>
    </div>
    <script>
        function irrReviewOpen(force) {
            $.get("{{ route('reports.interviewReminderReview') }}", force ? { force: 1 } : {}, function(res) {
                if (!res || !res.show) {
                    if (force) {
                        toastr.info('No data found.');
                    }
                    return;
                }
                $('#irrReviewContent').html(res.html);
                $('#irrReviewModal').modal('show');
            });
        }

        function irrReviewSave(id) {
            var $text = $('#irr-review-text-' + id);
            var remark = $.trim($text.val());
            if (remark.length < 3) {
                toastr.error('Please enter a remark.');
                $text.focus();
                return;
            }
            var $row = $('#irr-review-' + id);
            $row.find('button').prop('disabled', true).text('Saving...');
            $.post("{{ route('reports.interviewReminderReview.remark') }}", {
                _token: "{{ csrf_token() }}",
                reminder_id: id,
                remark: remark
            }).done(function() {
                $row.css({ background: '#e9f7ee', borderColor: '#b7e4c7' })
                    .find('.d-flex.mt-2').html('<span class="text-success"><i class="fa fa-check-circle"></i> Remark saved and added to the pipeline remarks.</span>');
            }).fail(function(xhr) {
                $row.find('button').prop('disabled', false).text('Save');
                toastr.error((xhr.responseJSON && xhr.responseJSON.message) || 'Remark could not be saved.');
            });
        }

        function irrReviewSnooze() {
            $.post("{{ route('reports.interviewReminderReview.snooze') }}", { _token: "{{ csrf_token() }}" });
            $('#irrReviewModal').modal('hide');
        }

        @if ($irrReview->autoPopup($irrUser))
            $(function() {
                setTimeout(function() { irrReviewOpen(false); }, 1500);
            });
        @endif
    </script>
@endif
