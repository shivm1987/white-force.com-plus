@extends('master.master')
@section('title', 'Reschedule Not Attend Candidates')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Premium Page Design System */
    .reschedule-card {
        background: #ffffff;
        border-radius: 16px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        margin-bottom: 25px;
        transition: all 0.3s ease;
    }
    .reschedule-card:hover {
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
    }
    .gradient-header {
        background: linear-gradient(135deg, #FF6F61, #DE6262);
        color: #fff;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
        padding: 20px 24px;
    }
    .gradient-header h4 {
        color: #fff !important;
        margin: 0;
        font-weight: 700;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
    }
    .btn-gradient {
        background: linear-gradient(135deg, #FF6F61, #DE6262);
        border: none;
        color: #fff !important;
        font-weight: 600;
        border-radius: 8px;
        padding: 10px 24px;
        transition: all 0.3s ease;
    }
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(254, 111, 97, 0.3);
    }
    .btn-gradient:active {
        transform: translateY(0);
    }
    .btn-gradient-secondary {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
        border: none;
        color: #fff !important;
        font-weight: 600;
        border-radius: 8px;
        padding: 10px 24px;
        transition: all 0.3s ease;
    }
    .btn-gradient-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
    }
    .table-container {
        padding: 10px 20px;
    }
    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
    }
    .custom-table thead th {
        background: #f8f9fa;
        border: none;
        color: #555;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        padding: 12px 16px;
    }
    .custom-table tbody tr {
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    .custom-table tbody tr:hover {
        background: #fffcfb;
        transform: scale(1.005);
    }
    .custom-table tbody td {
        padding: 14px 16px;
        border: none;
        vertical-align: middle;
    }
    .custom-table tbody td:first-child {
        border-top-left-radius: 8px;
        border-bottom-left-radius: 8px;
    }
    .custom-table tbody td:last-child {
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
    }
    /* Warning and Alerts */
    .password-warning {
        background: rgba(254, 111, 97, 0.08);
        border: 1px dashed #FF6F61;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .password-warning i {
        font-size: 24px;
        color: #FF6F61;
    }
    .password-warning p {
        margin: 0;
        color: #333;
        font-size: 0.95rem;
    }
    /* Select2 Skinning */
    .select2-container--default .select2-selection--multiple {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        min-height: 45px;
        padding: 5px;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #FF6F61;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #FF6F61;
        border: none;
        color: #fff;
        border-radius: 4px;
        padding: 2px 10px;
        font-size: 13px;
        font-weight: 500;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #fff;
        margin-right: 5px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #ffe6e4;
    }
    .badge-xs {
        font-size: 10px;
        padding: 3px 8px;
        font-weight: 700;
    }
</style>

<div class="content-body">
    <div class="container-fluid">
        <!-- Page Title & Header -->
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Reschedule Not Attend Candidates</h4>
                    <p class="mb-0">Bulk reschedule candidates who were marked as "Not Attend" in the last week.</p>
                </div>
            </div>
        </div>

        <!-- Warning banner if no app password found -->
        @if(!$has_app_password)
            <div class="password-warning">
                <i class="fa fa-exclamation-triangle"></i>
                <div class="flex-grow-1">
                    <p><strong>Email App Password Missing!</strong> You have not configured your SMTP email credentials. Please configure your email app password first to enable rescheduling emails to candidates.</p>
                </div>
                <a href="{{ url('generate-app-password') }}" class="btn btn-sm btn-gradient">Set App Password</a>
            </div>
        @endif

        <div class="row">
            <!-- Step 1: Filters -->
            <div class="col-xl-12">
                <div class="card reschedule-card">
                    <div class="gradient-header">
                        <h4>Step 1: Select Positions to Fetch Candidates</h4>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-end">
                            <div class="col-md-9 mb-3 mb-md-0">
                                <label class="form-label font-w600 text-dark">Select Multiple Positions</label>
                                <select class="form-control select2-multiple" name="position_ids[]" id="position_select" multiple="multiple">
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-gradient-secondary btn-block" id="btn_fetch_candidates">
                                    <i class="fa fa-search mr-2"></i>Fetch Candidates
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Candidate List & Reschedule Form -->
            <div class="col-xl-12">
                <form id="reschedule_form" action="{{ url('not-attend-reschedule/process') }}" method="POST">
                    @csrf
                    <div class="row">
                        <!-- Left Panel: Candidate List -->
                        <div class="col-lg-8">
                            <div class="card reschedule-card">
                                <div class="card-header border-0 pb-0">
                                    <h4 class="card-title font-w700 text-dark">Step 2: Select Candidates</h4>
                                </div>
                                <div class="card-body table-container">
                                    <div class="table-responsive">
                                        <table class="table custom-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 50px; text-align: center;">
                                                        <div class="form-check custom-checkbox">
                                                            <input type="checkbox" class="form-check-input" id="check_all_candidates">
                                                            <label class="form-check-label" for="check_all_candidates"></label>
                                                        </div>
                                                    </th>
                                                    <th>Candidate Name</th>
                                                    <th>Position</th>
                                                    <th>Email</th>
                                                    <th>Mobile</th>
                                                    <th>Stage</th>
                                                    <th>Last Interview</th>
                                                </tr>
                                            </thead>
                                            <tbody id="candidate_table_body">
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted py-5">
                                                        <i class="fa fa-users d-block mb-3" style="font-size: 28px; color: #ccc;"></i>
                                                        Please select positions and click Fetch Candidates.
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Panel: New Details -->
                        <div class="col-lg-4">
                            <div class="card reschedule-card">
                                <div class="gradient-header">
                                    <h4>Step 3: New Reschedule Details</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group mb-3">
                                        <label class="form-label font-w600 text-dark">Interview Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="interview_date" required min="{{ date('Y-m-d') }}">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label font-w600 text-dark">Time From <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control" name="interview_time_from" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label font-w600 text-dark">Time To <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control" name="interview_time_to" required>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label class="form-label font-w600 text-dark">Venue <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="interview_venue" rows="3" placeholder="Enter interview venue or online link" required></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-gradient btn-block py-3 font-w700" id="btn_submit_reschedule" @if(!$has_app_password) disabled @endif>
                                        <i class="fa fa-paper-plane mr-2"></i>Reschedule & Send Mail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 with dynamic AJAX loading
        $('#position_select').select2({
            placeholder: "Search and select positions",
            allowClear: true,
            width: '100%',
            ajax: {
                url: "{{ url('not-attend-reschedule/search-positions') }}",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term // search term
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                },
                cache: true
            },
            minimumInputLength: 0
        });

        // Toggle Select All Candidates Checkbox
        $('#check_all_candidates').on('change', function() {
            $('.candidate-checkbox').prop('checked', this.checked);
        });

        // Trigger checkbox change dynamically when row clicked
        $(document).on('click', '.candidate-row', function(e) {
            if ($(e.target).is('input') || $(e.target).is('label')) {
                return;
            }
            var checkbox = $(this).find('.candidate-checkbox');
            checkbox.prop('checked', !checkbox.prop('checked'));
            
            // Handle checkall state
            updateCheckAllState();
        });

        $(document).on('change', '.candidate-checkbox', function() {
            updateCheckAllState();
        });

        function updateCheckAllState() {
            var total = $('.candidate-checkbox').length;
            var checked = $('.candidate-checkbox:checked').length;
            $('#check_all_candidates').prop('checked', total > 0 && total === checked);
        }

        // Fetch Candidates via AJAX
        $('#btn_fetch_candidates').on('click', function() {
            var positionIds = $('#position_select').val();
            if (!positionIds || positionIds.length === 0) {
                errorMsg("Please select at least one position.");
                return;
            }

            var btn = $(this);
            btn.html('<i class="fa fa-spinner fa-spin mr-2"></i>Fetching...').prop('disabled', true);
            
            $('#candidate_table_body').html('<tr><td colspan="7" class="text-center py-5"><i class="fa fa-spinner fa-spin mr-2"></i>Loading candidates...</td></tr>');

            $.ajax({
                url: "{{ url('not-attend-reschedule/get-candidates') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    position_ids: positionIds
                },
                success: function(response) {
                    btn.html('<i class="fa fa-search mr-2"></i>Fetch Candidates').prop('disabled', false);
                    if (response.status === 'success') {
                        $('#candidate_table_body').html(response.html);
                        $('#check_all_candidates').prop('checked', false);
                    } else {
                        errorMsg(response.message || "An error occurred while fetching candidates.");
                    }
                },
                error: function(xhr) {
                    btn.html('<i class="fa fa-search mr-2"></i>Fetch Candidates').prop('disabled', false);
                    errorMsg("Failed to connect to the server.");
                }
            });
        });

        // Handle Reschedule Form Submission
        $('#reschedule_form').on('submit', function(e) {
            e.preventDefault();

            // Validate that at least one candidate is selected
            var selectedCandidates = $('.candidate-checkbox:checked').length;
            if (selectedCandidates === 0) {
                errorMsg("Please select at least one candidate to reschedule.");
                return;
            }

            var submitBtn = $('#btn_submit_reschedule');
            submitBtn.html('<i class="fa fa-spinner fa-spin mr-2"></i>Processing...').prop('disabled', true);

            $.ajax({
                url: $(this).attr('action'),
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status === 'success') {
                        successMsg(response.message);
                        // Refresh candidate list
                        $('#btn_fetch_candidates').trigger('click');
                        // Reset reschedule inputs
                        $('#reschedule_form')[0].reset();
                        submitBtn.html('<i class="fa fa-paper-plane mr-2"></i>Reschedule & Send Mail').prop('disabled', false);
                    } else {
                        errorMsg(response.message || "An error occurred during rescheduling.");
                        submitBtn.html('<i class="fa fa-paper-plane mr-2"></i>Reschedule & Send Mail').prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    submitBtn.html('<i class="fa fa-paper-plane mr-2"></i>Reschedule & Send Mail').prop('disabled', false);
                    if (xhr.status === 422) {
                        var response = xhr.responseJSON;
                        if(response.message) {
                            errorMsg(response.message);
                        } else {
                            errorMsg("Validation failed. Please verify form values.");
                        }
                    } else {
                        errorMsg("An internal server error occurred.");
                    }
                }
            });
        });
    });
</script>
@endsection
