@extends('master.master')
@section('title', 'Email Whatsapp Report')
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
            max-height: 400px;
            overflow-y: scroll;
            border-top: 1px solid #ccc;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card alljobPortals">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color: #fff;">Related Candidate Mailing & Whatsapp Report</h4>
                    </div>
                    <div class="card-body">
                        <div class="row col-md-12">
                            <div class="col-md-2">
                                <label for="parent">Select Parent</label>
                                <select name="parent" id="parent" class="form-control" required
                                    onchange="getChildrens(this.value)">
                                    <option value="">Select</option>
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
                            <div class="col-md-2">
                                <label for="">Select User</label>
                                <select name="team" id="team" class="form-control">

                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="from_date">Select From Date</label>
                                <input type="date" name="from_date" id="from_date" value="" class="form-control"
                                    required>
                            </div>
                            <div class="col-md-2">
                                <label for="to_date">Select To Date</label>
                                <input type="date" name="to_date" id="to_date" value="" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label for="to_date">Type</label>
                                <select class="form-control" name="type" id="type">
                                    <option value="">-select-</option>
                                    <option value="0" selected>Email</option>
                                    <option value="1">WhatsApp</option>
                                </select>
                            </div>


                            <div class="col-md-2" style="padding-top:5px">
                                <label for=""></label>
                                <button class="btn btn-info col-md-12" onclick="getReport()">Get Report</button>
                            </div>

                            <div class="col-md-2" style="padding-top:5px">
                                <label for=""></label>
                                <a href="{{ url('reports/email-whatsapp-report') }}"
                                    class="btn btn-info col-md-12">Reset</a>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive table-scroll">
                            <table id="interview_pannel_report_table" class="table table-bordered table-hover"
                                style="min-width: 845px" role="grid">
                                <thead>
                                    <tr role="row">
                                        <th><strong>S. No</strong></th>
                                        <th><strong>R. Name</strong></th>
                                        <th><strong>Email</strong></th>
                                        <th><strong>Position Name</strong></th>
                                        <th><strong>Type</strong></th>
                                        <th><strong>App Password</strong></th>
                                        <th><strong>No.</strong></th>

                                        <th><strong>Count</strong></th>
                                        <th><strong>Sent At</strong></th>

                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="myModal4"></div>




    <script>
        function getChildrens(id) {
            $.ajax({
                url: "{{ url('getChildrenRollWiseWithParent') }}" + '/' + id,
                success: function(reponse) {
                    $('#team').html(reponse);
                }
            })
        }

        function getReport() {
            let parent = $("#parent").val();
            if (!parent) {
                errorMsg("Please select parent");
                return false;
            }
            $.ajax({
                type: 'POST',
                url: "{{ url('reports/email-whatsapp-report-data') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    parent: $("#parent").val(),
                    team: $("#team").val(),
                    from_date: $("#from_date").val(),
                    to_date: $("#to_date").val(),
                    type: $("#type").val(),
                },
                success: function(response) {
                    $('#interview_pannel_report_table tbody').remove();
                    $('#interview_pannel_report_table tfoot').remove();
                    $('#interview_pannel_report_table').append(response);
                }
            })
        }
    </script>

@endsection
