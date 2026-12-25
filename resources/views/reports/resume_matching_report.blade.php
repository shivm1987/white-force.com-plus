@extends('master.master')
@section('title', 'Resume Matching Report')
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
    font-size:16px !important;
}

td{
    text-align: center;
    font-weight: 600 !important;
    font-size:15px !important;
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
.table-container{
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
<div class="content-body">
    <div class="container-fluid">
        <div class="col-xl-12 col-lg-12">
            <div class="card alljobPortals">
                <div class="card-header bg-primary">
                    <h4 class="card-title" style="color: #fff;">Resume Matching Report</h4>
                </div>
                <div class="card-body">
                    <div class="row col-md-12">
                        <div class="col-md-4">
                            <label for="">Select Parent</label>
                            <select name="parent_id" id="parent_id" class="form-control">
                                <option value="">Select</option>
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
                        <div class="col-md-3">
                            <label for="">Start Date</label>
                            <input type="date" name="startDate" id="startDate" class="form-control" value="{{ $pastDate }}">
                        </div>
                        <div class="col-md-3">
                            <label for="">End Date</label>
                            <input type="date" name="endDate" id="endDate" class="form-control" value="{{ $currentDate }}">
                        </div>
                        <div class="col-md-2">
                            <label for=""></label>
                            <button class="btn btn-info col-md-12 text-white" onclick="getReport()">Search</button>
                        </div>
                    </div>
                    <hr>
                    <div class="table-responsive table-scroll">
                        <table id="resume_matching_table" class="table table-bordered table-striped" style="min-width: 845px" role="grid">
                            <thead id="stickytypeheader">
                                <tr role="row">
                                    <th><h6>Managers</h6></th>
                                    @foreach($dates as $date)
                                    <th><h6>{{ $date }}</h6></th>
                                    @endforeach
                                    <th><h6>Total (Reqs / Resumes)</h6></th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function getReport() {
        var parentId = $("#parent_id").val();
        if(!parentId) {
            alert("Please select a parent manager");
            return;
        }
        document.querySelector('#loader-container').style.display = "block";
        $.ajax({
            type: 'POST',
            url: "{{ url('reports/resume-matching-report') }}",
            data: {
                _token: "{{ csrf_token() }}",
                parent_id: parentId,
                start_date: $("#startDate").val(),
                end_date: $("#endDate").val()
            },
            success: function(response) {
                document.querySelector('#loader-container').style.display = "none";
                $('#resume_matching_table').empty();
                $("#resume_matching_table").append(response);
            },
            error: function(error) {
                document.querySelector('#loader-container').style.display = "none";
                alert("Failed to load report data");
            }
        });
    }
</script>
@endsection
