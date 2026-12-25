@extends('master.master')
@section('title', 'Daily Lineup')
@section('content')
    <style>
        .client_logoDiv {
            width: 85px;
            height: 85px;
            background: #f1f1f1;
            border-radius: 10px;
            margin: 0;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px dashed #00000049;
            padding: 8px;
        }

        .client_logoDiv img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 10px;
        }

        th {
            text-align: center;
            padding: 10px;
            font-weight: 700 !important;
            font-size: 16px !important;
        }

        td {
            text-align: center;
            font-weight: 600 !important;
            font-size: 15px !important;
        }

        thead {
            position: sticky;
            top: 0;
            background-color: #f2f2f2;
        }


        tfoot {
            position: sticky;
            bottom: 0;
            background-color: #f2f2f2;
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
    <style>
        #loader-container {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(8px);
        }

        .three-bounce {
            margin: 0;
            width: 100%;
            height: 100%;
            text-align: center;
        }

        .three-bounce .sk-child {
            position: relative;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            background-color: var(--primary);
            border-radius: 100%;
            display: inline-block;
            -webkit-animation: sk-three-bounce 1.4s ease-in-out 0s infinite both;
            animation: sk-three-bounce 1.4s ease-in-out 0s infinite both;
        }

        .three-bounce .sk-bounce1 {
            -webkit-animation-delay: -0.32s;
            animation-delay: -0.32s;
        }

        .three-bounce .sk-bounce2 {
            -webkit-animation-delay: -0.16s;
            animation-delay: -0.16s;
        }
    </style>
    <div id="loader-container" style="display:none;">
        <div class="three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <style>
        .executive-banner-lineup {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 60%, #4338ca 100%) !important;
            border-radius: 16px !important;
            padding: 24px 30px !important;
            color: #ffffff !important;
            box-shadow: 0 10px 25px rgba(30, 27, 75, 0.3) !important;
            margin-bottom: 24px !important;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">

            <!-- Executive Banner Header -->
            <div class="executive-banner-lineup d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>

                    <h2 class="font-w700 mb-1" style="font-size: 24px; color: #ffffff !important;">Daily Lineup Master Report
                    </h2>
                </div>
                <div>
                    <button class="btn btn-light btn-sm font-w700 text-dark px-3 py-2 shadow-sm"
                        style="border-radius: 10px; background: #ffffff !important; color: #1e1b4b !important;"
                        onclick="exportLineupCount()">
                        <i class="fa fa-file-excel text-success me-1"></i> Export Lineup Count
                    </button>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12">
                <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <div class="row align-items-end g-3">
                            <div class="col-md-3">
                                <label class="font-w600 fs-12 text-secondary mb-1">Select Parent / Manager</label>
                                <select name="parent_id" id="parent_id" class="form-control" style="border-radius: 10px;">
                                    <option value="">Select Manager / Team Lead</option>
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
                            <div class="col-md-3">
                                <label class="font-w600 fs-12 text-secondary mb-1">From Date</label>
                                <input type="date" name="startDate" id="startDate" class="form-control"
                                    style="border-radius: 10px;" value="{{ $pastDate }}">
                            </div>
                            <div class="col-md-3">
                                <label class="font-w600 fs-12 text-secondary mb-1">To Date</label>
                                <input type="date" name="endDate" id="endDate" class="form-control"
                                    style="border-radius: 10px;" value="{{ $currentDate }}">
                            </div>
                            <div class="col-md-3 d-flex gap-2">
                                <button class="btn btn-primary w-100 font-w600 py-2" style="border-radius: 10px;"
                                    onclick="getReport()">
                                    <i class="fa fa-search me-1"></i> Apply Filter
                                </button>
                            </div>
                        </div>
                        <hr class="my-4">
                        <div class="table-responsive card table-scroll border-0" id="daily_lineup_table">
                            @include('master.404')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal right fade right-Modal" id="candidates" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header custom-modal-header">
                    <div class="d-flex flex-wrap align-items-center w-100 justify-content-between">
                        <div class="position_Information d-flex flex-wrap align-items-center">
                            <input type="text" id="searchQuery"
                                placeholder="Serach Position By Name, Client Name or Number Of Position"
                                class="form-control" onkeyup="getC()">
                            <div class="m-2 d-flex between">
                                <small>Checked Position will see you
                                    after clicking the button</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body custom-modal-body">
                    <div class="custom-tab-1">
                        <div class="tab-content custom-tab-content">
                            <div id="details-tab" class="tab-pane fade active show" role="tabpanel">
                                <div id="can_search_sec">
                                    <ul class="grid">

                                    </ul>

                                    <div class="a14">
                                        <span style="font-size:80px; color: coral"
                                            class="mdi mdi-checkbox-marked-circle"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModalLong">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Resume Preview</h5>
                </div>
                <div class="modal-body">
                    <iframe id="pdfViewer" width="100%" height="500px" frameborder="0"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="unavalible">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <h6 class="text-center text-danger">Resume Not Avalible</h6>
                </div>
            </div>
        </div>
    </div>
    <script>
        function getReport() {
            document.querySelector('#loader-container').style.display = "block";
            $.ajax({
                type: 'POST',
                url: "{{ url('reports/daily-lineup-report') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    parent_id: $("#parent_id").val(),
                    start_date: $("#startDate").val(),
                    end_date: $("#endDate").val()
                },
                success: function(response) {
                    document.querySelector('#loader-container').style.display = "none";
                    console.log(response);
                    $('#daily_lineup_table').empty();
                    $("#daily_lineup_table").html(response);
                }
            })
        }

        function exportLineup() {
            document.querySelector('#loader-container').style.display = "block";
            $.ajax({
                type: "POST",
                url: "{{ url('reports/export-lineup-report') }}",
                xhrFields: {
                    responseType: 'blob'
                },
                data: {
                    _token: "{{ csrf_token() }}",
                    start_date: $("#startDate").val(),
                    end_date: $("#endDate").val(),
                    parent_id: $("#parent_id").val(),
                },
                success: function(data) {
                    document.querySelector('#loader-container').style.display = "none";
                    let a = document.createElement("a");
                    a.href = window.URL.createObjectURL(new Blob([data]));
                    a.download = "candidate_lineup_report.xlsx";
                    a.click();
                }
            });
        }

        function exportLineupCount() {
            document.querySelector('#loader-container').style.display = "block";
            $.ajax({
                type: "POST",
                url: "{{ url('reports/export-lineup-count') }}",
                xhrFields: {
                    responseType: 'blob'
                },
                data: {
                    _token: "{{ csrf_token() }}",
                    start_date: $("#startDate").val(),
                    end_date: $("#endDate").val(),
                    parent_id: $("#parent_id").val(),
                },
                success: function(data) {
                    document.querySelector('#loader-container').style.display = "none";
                    let a = document.createElement("a");
                    a.href = window.URL.createObjectURL(new Blob([data]));
                    a.download = "candidate_lineup_count.xlsx";
                    a.click();
                }
            });
        }


        function verifyByManager(e, element) {
            console.log(e);
            console.log(element);
            $(element).removeClass('fa fa-times-circle text-danger');

            // Add the new classes
            $(element).addClass('fas fa-check-circle text-success');
            $.ajax({
                type: 'POST',
                url: "{{ url('reports/verify-by-manager') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    pipeline_id: e,

                },
                success: function(response) {
                    console.log(response);
                },
                error: function(error) {
                    console.log(error);
                }
            });
            //window.open("{{ url('position/pipeline/') }}"+"/" +e);
            // if(typeof e != 'undefined'){
            //   $('#rightModal').modal('hide');
            //  var pdfIframe = document.getElementById('pdfViewer');
            //  var pdfUrl = 'https://whiteforcebucket.s3.ap-south-1.amazonaws.com/candidate_resume/' + encodeURIComponent(e);

            // Set the src attribute of the iframe to the constructed URL
            // pdfIframe.src = pdfUrl;

            // Show the modal with the PDF viewer
            //$('#exampleModalLong').modal('show');  
            //  }
            //  else{
            //  $('#rightModal').modal('hide');
            //  $('#unavalible').modal('show');
            // }

        }
        $('#rep').tooltip();
    </script>

@endsection
