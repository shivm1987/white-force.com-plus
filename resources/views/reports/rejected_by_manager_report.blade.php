@extends('master.master')
@section('title', 'Rejected Candidate By Manager Report')
@section('content')
<!-- Example file paths for DataTables CSS and JavaScript -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>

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

<div id="loader-container" style="display:none;">
    <div class="three-bounce">
        <div class="sk-child sk-bounce1"></div>
        <div class="sk-child sk-bounce2"></div>
        <div class="sk-child sk-bounce3"></div>
    </div>
</div>

<div class="content-body">
    <div class="container-fluid">
        <div class="col-xl-12 col-lg-12">
            <div class="card alljobPortals">
                <div class="card-header bg-primary">
                    <h4 class="card-title" style="color: #fff;">Rejected Candidate By Manager Report</h4>
                </div>
                <div class="card-body">
                    <div class="row col-md-12">
                        <div class="col-md-3 mb-2">
                            <label for="parent_id">Select Parent</label>
                            <select name="parent_id" id="parent_id" class="form-control" onchange="getChild(this.value)">
                                <option value="">Select Parent</option>
                                @foreach($allParents as $role => $users)
                                    @if(count($users))
                                        <optgroup label="{{ $role }}">
                                            @foreach($users as $id => $user)
                                                <option value="{{ $id }}">{{ $user }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label for="child_id">Select Child</label>
                            <select name="child_id" id="child_id" class="form-control">
                                <option value="">Select Child</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <label for="startDate">Start Date</label>
                            <input type="date" name="startDate" id="startDate" class="form-control" value="{{ $pastDate }}">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label for="endDate">End Date</label>
                            <input type="date" name="endDate" id="endDate" class="form-control" value="{{ $currentDate }}">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label for=""></label>
                            <button class="btn btn-info col-md-12 mt-1" onclick="getReport()">Search</button>
                        </div>
                    </div>
                    <hr>
                    <div class="table-responsive card table-scroll" id="rejected_candidate_report_table">
                        @include('master.404')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function getChild(id) {
        if (!id) {
            $('#child_id').html('<option value="">Select Child</option>');
            return;
        }
        $.ajax({
            type: 'POST',
            url: "{{ url('reports/get-user-child') }}",
            data: {
                _token: "{{ csrf_token() }}",
                parent_id: id,
            },
            success: function (response) {
                $('#child_id').html(response);
            }
        });
    }

    function getReport() {
        var parentId = $("#parent_id").val();
        if (!parentId) {
            alert("Please select a Parent user.");
            return;
        }
        
        document.querySelector('#loader-container').style.display = "block";
        $.ajax({
            type: 'POST',
            url: "{{ url('reports/rejected-candidate-by-manager-report-data') }}",
            data: {
                _token: "{{ csrf_token() }}",
                parent_id: parentId,
                child_id: $("#child_id").val() || 0,
                start_date: $("#startDate").val(),
                end_date: $("#endDate").val(),
            },
            success: function (response) {
                document.querySelector('#loader-container').style.display = "none";
                $('#rejected_candidate_report_table').empty();
                $("#rejected_candidate_report_table").html(response);
            },
            error: function () {
                document.querySelector('#loader-container').style.display = "none";
                alert("Error fetching report data.");
            }
        });
    }

    let cPrev = -1;
    function sortBy(c) {
        const table = document.getElementById("sortable");
        if (!table) return;
        const rows = table.rows.length;
        const columns = table.rows[0].cells.length;
        const arrTable = [...Array(rows)].map(e => Array(columns));

        for (let ro = 0; ro < rows; ro++) {
            for (let co = 0; co < columns; co++) {
                arrTable[ro][co] = table.rows[ro].cells[co].innerHTML.trim();
            }
        }

        const th = arrTable.shift();

        if (c !== cPrev) {
            arrTable.sort((a, b) => {
                return a[c].localeCompare(b[c], undefined, { sensitivity: 'base' });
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
</script>
@endsection
