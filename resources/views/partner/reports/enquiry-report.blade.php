@extends('master.master')
@section('title', 'Interview Pannel Report')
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

        .status-badge {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 6px;
            font-weight: 600;
        }

        .status-badge.attended {
            background-color: #28a745 !important;
            color: #fff !important;
        }

        .status-badge.not-attended {
            background-color: #007bff !important;
            color: #fff !important;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card alljobPortals">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color: #fff;" id="totalCountDiv">
                            Website Enquiry Report : {{ $enqs->total() }}
                        </h4>
                    </div>

                    <div class="card-body">
                        <div class="row col-md-12">
                            <div class="col-md-2">
                                <label for="parent">Enter Name</label>
                                <input class="form-control" type="text" name="name" id="name"
                                    placeholder="Enter Your Name..">
                            </div>
                            <div class="col-md-2">
                                <label for="">Enter Email</label>
                                <input class="form-control" type="email" name="email" id="email"
                                    placeholder="Enter Your Email..">
                            </div>
                            <div class="col-md-2">
                                <label for="">Enter mobile</label>
                                <input class="form-control" type="mobile" name="mobile" id="mobile"
                                    placeholder="Enter Your Mobile..">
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
                                    <option value="Jobseeker">Jobseeker</option>
                                    <option value="Employer">Employeer</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="to_date">Website</label>
                                <select class="form-control" name="website" id="website">
                                    <option value="">-select-</option>
                                    <option value="whiteforce" selected>WhiteForce</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="to_date">Enquiry Type</label>
                                <select class="form-control" name="enquiry_type" id="enquiry_type">
                                    <option value="">-select-</option>
                                    <option value="chatbot">Chatbot</option>
                                    <option value="enquiry-form">Enquiry-Form</option>
                                    <option value="contact-form">Contact-Form</option>
                                </select>
                            </div>

                            <div class="col-md-2" style="padding-top:5px">
                                <label for=""></label>
                                <button class="btn btn-info col-md-12" onclick="getReport()">Get Report</button>
                            </div>

                            <div class="col-md-2" style="padding-top:5px">
                                <label for=""></label>

                                <a href="{{ url('reports/website-enquiry') }}" class="btn btn-info col-md-12"
                                    onclick="searchMode=false">Reset</a>
                            </div>
                        </div>
                        <hr>
                        <div id="searchResults">
                            @include('reports.search_enquiry')
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="openStatusModal"></div>
    <script>
        function getChildrens(id) {
            $.ajax({
                url: "{{ url('getChildrenRollWiseWithParent') }}" + '/' + id,
                success: function(reponse) {
                    $('#team').html(reponse);
                }
            })
        }

        function getReport(page = 1) {
            searchMode = true;

            $.ajax({
                type: 'get',
                url: "{{ url('reports/enquiry-report-data') }}",
                data: {
                    name: $("#name").val(),
                    email: $("#email").val(),
                    mobile: $("#mobile").val(),
                    from_date: $("#from_date").val(),
                    to_date: $("#to_date").val(),
                    website: $("#website").val(),
                    type: $("#type").val(),
                    enquiry_type: $("#enquiry_type").val(),
                    page: page
                },
                success: function(response) {
                    $('#searchResults').html(response.html);
                    $('#totalCountDiv').text('Website Enquiry Report : ' + response.count);
                }
            });
        }
    </script>
@endsection
