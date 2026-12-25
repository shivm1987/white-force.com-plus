@extends('master.master') @section('title', 'Clients Allotment Report')
@section('content')
    <!-- Example file paths for DataTables CSS and JavaScript -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css" />
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>

    <style>
        .client_logoDiv {
            width: 65px;
            height: 65px;
            background: #f1f1f1;
            border-radius: 10px;
            margin: 0;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px dashed #00000049;
            padding: 4px;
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

    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css" />
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>

    <div id="loader-container" style="display: none">
        <div class="three-bounce">
            <div class="loader-container"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card alljobPortals">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color: #fff">
                            Clients Allotment Report
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row col-md-12">
                            <div class="col-md-2">
                                <label for="">Select Parent</label>
                                <select name="parent_id" id="parent_id" class="form-control"
                                    onchange="getChild(this.value)">
                                    <option value="">Select</option>
                                    @foreach ($allParents as $role => $users)
                                        @if (count($users))
                                            <optgroup label="{{ $role }}">
                                                @foreach ($users as $id => $user)
                                                    <option value="{{ $id }}"> {{ $user }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="">Select Child</label>
                                <select name="child_id" id="child_id" class="form-control">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="">Quarterly report</label>
                                <select name="qtr" id="qtr" class="form-control">
                                    <option value="">Select</option>
                                    <option value="first_qtr">First Quarter</option>
                                    <option value="second_qtr">Second Quarter</option>
                                    <option value="third_qtr">Third Quarter</option>
                                    <option value="fourth_qtr">Fourth Quarter</option>
                                </select>
                            </div>
                            <div class="col-2">
                                <label for="">Select Month</label>
                                <select name="month" id="month" class="form-control">
                                    <option value="">Select</option>
                                    <option value="01">Jan</option>
                                    <option value="02">Feb</option>
                                    <option value="03">Mar</option>
                                    <option value="04">Apr</option>
                                    <option value="05">May</option>
                                    <option value="06">Jun</option>
                                    <option value="07">Jul</option>
                                    <option value="08">Aug</option>
                                    <option value="09">Sep</option>
                                    <option value="10">Oct</option>
                                    <option value="11">Nov</option>
                                    <option value="12">Dec</option>
                                </select>
                            </div>
                            <div class="col-2">
                                <label for="">Select Year</label>
                                <select name="year" id="year" class="form-control">
                                    @for ($i = 2023; $i <= date('Y'); $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-2">
                                <label for=""></label>
                                <button class="btn btn-info col-md-12" onclick="getReport()">
                                    Search
                                </button>
                            </div>
                        </div>
                        <hr />
                        <div class="table-responsive card table-scroll" id="client_allotment_report_table">
                            @include('master.404')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function getChild(id) {
            $.ajax({
                type: "POST",
                url: "{{ url('reports/get-user-child') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    parent_id: id,
                },
                success: function(response) {
                    $("#child_id").html(response);
                },
            });
        }

        function getReport() {
            document.querySelector("#loader-container").style.display = "block";
            $.ajax({
                type: "POST",
                url: "{{ url('reports/client-allotment-report') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    parent_id: $("#parent_id").val(),
                    child_id: $("#child_id").val(),
                    month: $("#month").val(),
                    year: $("#year").val(),
                    qtr: $("#qtr").val(),
                },
                success: function(response) {
                    document.querySelector("#loader-container").style.display =
                        "none";
                    console.log(response);
                    $("#client_allotment_report_table").empty();
                    $("#client_allotment_report_table").html(response);
                },
            });
        }

        let cPrev = -1;

        function sortBy(c) {
            const table = document.getElementById("sortable");
            const rows = table.rows.length;
            const columns = table.rows[0].cells.length;
            const arrTable = [...Array(rows)].map((e) => Array(columns));

            for (let ro = 0; ro < rows; ro++) {
                for (let co = 0; co < columns; co++) {
                    arrTable[ro][co] = table.rows[ro].cells[co].innerHTML.trim();
                }
            }
            const th = arrTable.shift();
            if (c !== cPrev) {
                arrTable.sort((a, b) => {
                    return a[c].localeCompare(b[c], undefined, {
                        sensitivity: "base",
                    });
                });
            } else {
                arrTable.reverse();
            }
            cPrev = c;
            arrTable.unshift(th);
            for (let ro = 0; ro < rows; ro++) {
                for (let co = 0; co < columns; co++) {
                    table.rows[ro].cells[co].innerHTML = arrTable[ro][co];
                }
            }
        }

        function impList(e, status) {
            var url = "{{ url('mark-as-important') }}" + "/" + e + "/" + status;
            $.ajax({
                url: url,
                type: "GET",
                success: (response) => {
                    if (response == 1) {
                        getReport();
                    }
                },
                error: (error) => {},
            });
        }
    </script>
@endsection
