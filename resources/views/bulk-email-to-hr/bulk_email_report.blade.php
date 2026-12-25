@extends('master.master')
@section('title', 'Mail To Hr Report')
@section('content')
    <div id="loader-container" style="display:none;">
        <div class="three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <div class="content-body">
        <div class="container-fluid">

            <div class="row p-3">
                <div class="col-sm-12 border-right bg-primary" align="left" style="border-radius:10px;">
                    <h4 class="text-1 mb-1 text-dark p-1" style="color:aliceblue !important; ">
                        Mail To HR Report
                    </h4>

                </div>
            </div>
            <div class="card-body" style="background-color: white;">
                <div class="row col-md-12">
                    <div class="col-md-3">
                        <label for="parent">Select Parent</label>
                        <select name="parent" id="parent" class="form-control" onchange="getChildrens(this.value)">
                            <option value="">Select</option>
                            @foreach ($allParents as $role => $users)
                                @if (count($users))
                                    <optgroup label="{{ $role }}">
                                        @foreach ($users as $id => $user)
                                            <option value="{{ $id }}"
                                                {{ isset($filters['parent']) && $filters['parent'] == $id ? 'selected' : '' }}>
                                                {{ $user }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="team">Select User</label>
                        <select name="team" id="team" class="form-control">
                            @if (!empty($filters['team']))
                                <option value="{{ $filters['team'] }}" selected>
                                    {{ getUserNameById($filters['team']) ?? 'Selected User' }}
                                </option>
                            @endif
                        </select>
                    </div>
                    
                    <!-- <div class="col-md-3">
                        <label for="position">Position Name <small>(optional)</small></label>
                        <input type="text" class="form-control" id="position" name="position"
                            value="{{ $filters['position'] ?? '' }}">
                    </div>
                    
                    <div class="col-md-3">
                        <label for="client">Client Name <small>(optional)</small></label>
                        <input type="text" class="form-control" id="client" name="client"
                            value="{{ $filters['client'] ?? '' }}">
                    </div> -->

                    <div class="col-md-3">
                        <label for="from_date">Select From Date</label>
                        <input type="date" name="from_date" id="from_date" value="{{ $filters['from_date'] ?? '' }}"
                            class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label for="to_date">Select To Date</label>
                        <input type="date" name="to_date" id="to_date" value="{{ $filters['to_date'] ?? '' }}"
                            class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button class="btn btn-info col-md-12" type="button" onclick="getReport()">Get Report</button>
                    </div>

                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <a class="btn btn-success col-md-12" href="{{ url('reports/bulk-email-report') }}">Reset</a>
                    </div>
                </div>

                <br>
                <div class="table-responsive table-scroll">
                    <table id="mail_to_hr_report_table" class="table table-bordered table-striped" style="min-width: 845px" role="grid">
                    </table>
                </div>
            </div>
        </div>

        <div class="modal fade" id="showCandidate"></div>
        <script>
            function showCandidate(url) {
                $.get(url, function(rs) {
                    $('#showCandidate').html(rs);
                    $('#showCandidate').modal('show');
                });
            }
        </script>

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
                document.querySelector('#loader-container').style.display="block";
                if ($("#parent").val() == '') {
                    return errorMsg('Please select Parent to display report');
                }
                $.ajax({
                    type: 'POST',
                    url: "{{ url('reports/bulk-email-report-data') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        parent: $("#parent").val(),
                        team: $("#team").val(),
                        from_date: $("#from_date").val(),
                        to_date: $("#to_date").val()
                    },
                    success: function(response) {
                        document.querySelector('#loader-container').style.display="none";
                        $("#mail_to_hr_report_table").empty();
                        $("#mail_to_hr_report_table").append(response);
                    }
                })
            }
        </script>
    @endsection
