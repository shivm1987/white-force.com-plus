@extends('master.master')
@section('title', 'Uploaded Resume List')
@section('content')
    <style>
        table,
        tbody,
        th {
            font-size: 16px !important;
            font-weight: 800 !important;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="content-body">
        <div class="container-fluid">

            <div class="row p-3">
                <div class="col-sm-3 border-right bg-primary" align="center" >
                    <h4 class="text-15 mb-1 text-dark p-1" style="color:aliceblue !important;">Total</h4>
                    <span class="h3 mb-0">
                        <span id="joined-q1" style="color:aliceblue !important;">{{ count($total) }}</span>
                    </span>
                </div>                    
                <div class="col-sm-3 border-right bg-success p-1" align="center">
                    <h4 class="text-15 mb-1 text-dark" style="color:aliceblue !important;">Success</h4>
                    <span class="h2 font-weight-bold mb-0">
                        <span id="joined-q2" style="color:aliceblue !important;">{{ count($success_all_resume_file) }}</span>
                    </span>
                </div>
                <div class="col-sm-3 border-right bg-info p-1" align="center">
                    <h4 class="text-15 mb-1 text-dark" style="color:aliceblue !important;">Pending</h4>
                    <span class="h2 font-weight-bold mb-0">
                        <span id="joined-q3" style="color:aliceblue !important;">
                            {{ count($pending_all_resume_file) }}
                        </span>
                    </span>
                </div>
                <div class="col-sm-3 order-right bg-warning p-1" align="center">
                    <h4 class="text-15 mb-1 text-dark" style="color:aliceblue !important;">Faild</h4>
                    <span class="h2 font-weight-bold mb-0" style="color:aliceblue !important;">
                        <span id="joined-q15">
                            {{ count($failed_all_resume_file) }}
                        </span>
                    </span>
                </div>
            </div>

            <div class="card col-xl-12">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div class="col-4">
                        <h4>Uploaded Resume List</h4>
                    </div>
                    <div class="col-4">
                        <h4>Today Edit Resume : {{ count($editResumeCount) }}</h4>
                    </div>
                    <div class="col-2" id="totalCountDiv">

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-body col-xl-12">
                            <form id="enqForm">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label for=""><b>Select Date</b></label>
                                        <input name="date_search" id="date_search" class="form-control datepicker"
                                            autocomplete="off" placeholder="Select Date Range">
                                    </div>

                                    <div class="col-md-3">
                                        <label for=""><b>Status</b></label>
                                        <select name="status" id="status" class="form-control">
                                            <option value="">All</option>
                                            <option value="1"
                                                {{ !empty($input['status']) && $input['status'] == 1 ? 'selected' : '' }}>
                                                Success</option>
                                            <option value="0"
                                                {{ isset($input['status']) && $input['status'] == 0 ? 'selected' : '' }}>
                                                Pending</option>
                                            <option value="2"
                                                {{ !empty($input['status']) && $input['status'] == 2 ? 'selected' : '' }}>
                                                Failed</option>
                                            <option value="3"
                                                {{ !empty($input['status']) && $input['status'] == 3 ? 'selected' : '' }}>
                                                Send To Queue</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label for=""><b>Uploaded By</b></label>
                                        <select name="uploaded_by" id="uploaded_by" class="form-control">
                                            @if (Auth::user()->role == 'admin')
                                                {
                                                <option value="">All</option>
                                                @foreach ($users as $uploaded_by)
                                                    <option value="{{ $uploaded_by->id }}">{{ $uploaded_by->name }}</option>
                                                @endforeach
                                                }
                                            @else{
                                                @foreach ($users as $uploaded_by)
                                                    <option value="{{ $uploaded_by->id }}">{{ $uploaded_by->name }}</option>
                                                @endforeach
                                                }
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="">.</label>
                                        <a href="{{ url('candidate-master/uploaded_resume_list') }}"
                                            class="btn btn-warning col-md-12">Reset</a>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="">.</label>
                                        <button type="submit" class="btn btn-info col-md-12">Search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div id="searchResult">
                            @include('candidate-master.resume_parser.searchResult')
                        </div>

                        {{ $all_resume_file->appends($_GET)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function openDetails(candidate_id) {
            $.ajax({
                type: 'POST',
                url: "{{ url('candidate/details') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    candidate_id: candidate_id,
                    display_action_button: 1
                },
                success: function(response) {
                    $('#modal-section').html(response);
                    $('#rightModal').modal('show');
                }
            })
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        $('.datepicker').daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            }
        });

        $('.datepicker').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
        });

        $('.datepicker').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });
    </script>

    <script>
        $(document).ready(function() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            $('#enqForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: "{{ url('candidate-master/search-resumes') }}",
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response && typeof response === 'string') {
                            $('#searchResult').html(response);
                        } else {
                            console.error('Invalid response:', response);
                        }
                    },
                    error: function(error) {
                        console.error('Error:', error);
                    }
                });
            });
        });
    </script>
@endsection
