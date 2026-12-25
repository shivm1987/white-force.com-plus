@extends('master.master')
@section('title', 'Rescheduled Interview Report')
@section('content')
    <style>
        th {
            text-align: center;
            padding: 10px;
            font-size: 15px !important;
            color: black;
        }

        td {
            text-align: center;
            font-weight: 500 !important;
            font-size: 14px !important;
            color: black;
        }

        table.table tr {
            border-top: 1px solid #cfcfcf !important;
            border-bottom: 1px solid #cfcfcf !important;
        }

        table.table tr>td,
        table.table tr>th {
            border: 1px solid #cfcfcf !important;
        }

        .table-container {
            position: relative;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            position: sticky;
            top: 0;
            background-color: white;
            z-index: 1;
        }

        .table-scroll {
            max-height: 500px;
            overflow-y: auto;
            border-top: 1px solid #ccc;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card alljobPortals shadow-lg border-0" style="border-radius: 10px; overflow: hidden;">
                    <div class="card-header bg-primary">
                        <h4 class="card-title text-white font-weight-bold" style="color: #fff; margin-bottom: 0;">
                            <i class="fa fa-envelope-o mr-2"></i> Rescheduled Interview Mail Report
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-end">
                            <div class="col-md-3 mb-3">
                                <label for="parent" class="font-weight-bold">Select Parent Manager</label>
                                <select name="parent" id="parent" class="form-control" required
                                    onchange="getChildrens(this.value)">
                                    <option value="">Select Manager</option>
                                    @foreach ($allParents as $role => $users)
                                        @if (count($users))
                                            <optgroup label="{{ $role }}">
                                                @foreach ($users as $id => $user)
                                                    <option value="{{ $id }}">{{ $user }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="team" class="font-weight-bold">Select Recruiter / User</label>
                                <select name="team" id="team" class="form-control">
                                    <option value="">All</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="from_date" class="font-weight-bold">Select From Date</label>
                                <input type="date" name="from_date" id="from_date" value="{{ date('Y-m-d') }}" class="form-control"
                                    required>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="to_date" class="font-weight-bold">Select To Date</label>
                                <input type="date" name="to_date" id="to_date" value="{{ date('Y-m-d') }}" class="form-control">
                            </div>

                            <div class="col-md-2 mb-3 d-flex">
                                <button class="btn btn-info mr-2 flex-grow-1" onclick="getReport()">
                                    <i class="fa fa-filter mr-1"></i> Get Report
                                </button>
                                <a href="{{ url('reports/reschedule-report') }}" class="btn btn-light border">
                                    <i class="fa fa-refresh"></i>
                                </a>
                            </div>
                        </div>
                        <hr class="my-4">
                        <div class="table-responsive table-scroll">
                            <table id="reschedule_report_table" class="table table-bordered table-hover"
                                style="min-width: 1000px" role="grid">
                                <thead class="thead-light">
                                    <tr role="row">
                                        <th><strong>S. No</strong></th>
                                        <th><strong>Action Date</strong></th>
                                        <th><strong>Recruiter Name</strong></th>
                                        <th><strong>Candidate Name</strong></th>
                                        <th><strong>Position Name</strong></th>
                                        <th><strong>Pipeline Stage</strong></th>
                                        <th><strong>New Interview Schedule</strong></th>
                                        <th><strong>Venue / Link</strong></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            Please select parent manager and click "Get Report" to load data.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function getChildrens(id) {
            if (!id) {
                $('#team').html('<option value="">All</option>');
                return;
            }
            $.ajax({
                url: "{{ url('getChildrenRollWiseWithParent') }}" + '/' + id,
                success: function(response) {
                    $('#team').html(response);
                }
            });
        }

        function getReport() {
            let parent = $("#parent").val();
            if (!parent) {
                errorMsg("Please select parent manager");
                return false;
            }
            
            // Add a loading state
            $('#reschedule_report_table tbody').html('<tr><td colspan="8" class="text-center py-4"><i class="fa fa-spinner fa-spin mr-2"></i>Loading report data...</td></tr>');
            
            $.ajax({
                type: 'POST',
                url: "{{ url('reports/reschedule-report-data') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    parent: $("#parent").val(),
                    team: $("#team").val(),
                    from_date: $("#from_date").val(),
                    to_date: $("#to_date").val(),
                },
                success: function(response) {
                    $('#reschedule_report_table tbody').remove();
                    $('#reschedule_report_table tfoot').remove();
                    $('#reschedule_report_table').append(response);
                },
                error: function(xhr) {
                    errorMsg("Something went wrong while fetching the report.");
                    $('#reschedule_report_table tbody').html('<tr><td colspan="8" class="text-center text-danger py-4"><i class="fa fa-exclamation-triangle mr-2"></i>Failed to load report data. Please try again.</td></tr>');
                }
            });
        }
    </script>
@endsection
