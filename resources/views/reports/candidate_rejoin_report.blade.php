@extends('master.master')
@section('title', 'Candidate Re-Joining Report')
@section('content')
<style>
    th {
        text-align: center;
        padding: 12px 10px;
        font-size: 14px !important;
        color: black;
        font-weight: bold !important;
        background-color: #f8f9fa;
    }

    td {
        text-align: center;
        font-weight: 500 !important;
        font-size: 13px !important;
        color: black;
    }

    .table-scroll {
        max-height: 600px; 
        overflow-y: auto;
        border: 1px solid #e9ecef; 
        border-radius: 4px;
    }

    .nested-table th {
        background-color: #edf2f7;
        font-size: 12px !important;
        padding: 8px !important;
    }

    .nested-table td {
        font-size: 12px !important;
        padding: 8px !important;
    }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="col-xl-12 col-lg-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="card-title" style="color: #fff;">Recruiter Candidate Re-Joining Report (Admin Only)</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3 col-sm-6">
                            <label class="form-label font-w600 text-dark">From Date</label>
                            <input type="date" id="start_date" class="form-control">
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="form-label font-w600 text-dark">To Date</label>
                            <input type="date" id="end_date" class="form-control">
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="form-label font-w600 text-dark">Select Recruiter</label>
                            <select id="recruiter_id" class="form-control default-select">
                                <option value="">All Recruiters</option>
                                @foreach($recruiters as $recruiter)
                                    <option value="{{ $recruiter->id }}">{{ $recruiter->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="form-label font-w600 text-dark">Select Company</label>
                            <select id="client_id" class="form-control default-select">
                                <option value="">All Companies</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-9 col-sm-12 my-3">
                            <label class="form-label font-w600 text-dark">Search Candidate</label>
                            <input type="text" id="search" class="form-control" placeholder="Search by Candidate Name, Phone Number, or Email...">
                        </div>
                        <div class="col-md-3 col-sm-12 my-3 d-flex align-items-end">
                            <button class="btn btn-info w-100" onclick="getReport()">Get Report</button>
                        </div>
                    </div>
                    <hr>
                    <div class="table-responsive table-scroll mt-4" id="report_container">
                        <div class="text-center p-5 text-muted">
                            Please select filters and click "Get Report" to display the records.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function getReport() {
        $("#report_container").html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2">Loading report records...</p></div>');
        
        $.ajax({
            type: 'POST',
            url: "{{ url('reports/candidate-rejoin-report-data') }}",
            data: {
                _token: "{{ csrf_token() }}",
                start_date: $("#start_date").val(),
                end_date: $("#end_date").val(),
                recruiter_id: $("#recruiter_id").val(),
                client_id: $("#client_id").val(),
                search: $("#search").val()
            },
            success: function(response) {
                $("#report_container").html(response);
            },
            error: function() {
                $("#report_container").html('<div class="alert alert-danger m-3">An error occurred while loading the report. Please try again.</div>');
            }
        });
    }
</script>
@endsection
