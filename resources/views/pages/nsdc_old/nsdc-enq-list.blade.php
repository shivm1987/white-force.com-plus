@extends('master.master')
@section('title', 'Nsdc Enquiry List')
@section('content')

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="content-body">
        <div class="container-fluid">

            <div class="card col-12" style="border-radius: 15px !important;">
                <div class="card-body d-flex justify-content-between align-items-center"
                    style="border-radius: 25px !important;">
                    <div class="col-7">
                        <h4>NSDC Enquiry List</h4>
                    </div>
                    <div class="col-2"></div>
                    <div class="col-3 " style="display: flex;justify-content: flex-end;">
                        <span class="btn custom-btn btn-success" id="totalCountDiv">
                            <h3> Total:{{ $nsdcenquirys->total() }}</h3>
                        </span>
                        &nbsp;
                        <span class="btn custom-btn btn-secondary collapse" data-bs-toggle="modal"
                            data-bs-target="#basicModal" id="sendMail">Send
                            Email</span>
                    </div>
                </div>
            </div>

            <div class="col-xl-12">
                <div class="card o-hidden mb-4" style="border-radius: 15px !important;">
                    <div class="card-body col-xl-12">
                        <form id="enqForm" action="javascript:void(0);" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-sm-3">
                                    <label for="name"><b>Name</b></label>
                                    <input name="name" class="form-control" type="text" placeholder="Name"
                                        value="{{ request('name') }}" id="name">
                                </div>

                                <div class="col-sm-3">
                                    <label for="contact"><b>Contact</b></label>
                                    <input name="contact" class="form-control" type="text" placeholder="Contact"
                                        value="{{ request('contact') }}" id="contact">
                                </div>

                                <div class="col-sm-3">
                                    <label for="email"><b>Email</b></label>
                                    <input name="email" class="form-control" type="email" placeholder="Email"
                                        value="{{ request('email') }}" id="email">
                                </div>

                                <div class="col-sm-3">
                                    <label for="status"><b>Select Status</b></label>

                                    <select name="status" class="form-control" id="status">
                                        <option value="">All</option>
                                        <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>OnBoarded
                                        </option>
                                        <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Not
                                            Interested</option>
                                        <option value="4" {{ request('status') == '4' ? 'selected' : '' }}>Hot
                                        </option>

                                        <option value="7" {{ request('status') == '7' ? 'selected' : '' }}>Intrested
                                        </option>
                                        <option value="8" {{ request('status') == '8' ? 'selected' : '' }}>Not
                                            Connected
                                        </option>
                                        <option value="9" {{ request('status') == '9' ? 'selected' : '' }}>Back Out
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-3">
                                    <label for="enquiry_from"><b>Enquiry From</b></label>
                                    <select name="enquiry_from" class="form-control" id="enquiry_from">
                                        <option value="">Select</option>
                                        @foreach ($addedfroms as $addedfrom)
                                            <option value="{{ $addedfrom->name }}">{{ ucfirst($addedfrom->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-3">
                                    <label for="added_by"><b>Added By</b></label>
                                    <select name="added_by" class="form-control" id="added_by">
                                        <option value="">Select</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ request('added_by') == $user->id ? 'selected' : '' }}>
                                                {{ ucfirst($user->name) }}
                                            </option>
                                            {{-- @if (Auth::user()->role === 'business_head')
                                                <option value="{{ $user->id }}"
                                                    {{ request('added_by') == $user->id ? 'selected' : '' }}>
                                                    {{ ucfirst($user->name) }}
                                                </option>
                                            @else
                                                <option value="">select</option>
                                                @if (Auth::user()->id == $user->id)
                                                    <option value="{{ $user->id }}" selected>
                                                        {{ ucfirst($user->name) }}
                                                    </option>
                                                @endif
                                            @endif --}}
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-3">
                                    <label>Date</label>
                                    <input name="date_range" class="form-control datepicker" autocomplete="off"
                                        value="{{ request('date_range') }}" placeholder="Select Date" id="date_range">
                                </div>

                                <div style="width: 12%">
                                    <label for="search">.</label>
                                    <button type="button" class="btn btn-info col-md-12"
                                        onclick="SearchNsdc()">Search</button>
                                </div>

                                <div style="width: 12%">
                                    <label for="reset">.</label>
                                    <a href="{{ url('nsdc/nsdc-enquiry-list') }}"
                                        class="btn btn-warning col-md-12">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div id="results" class="card" style="padding: 12px; 16px; border-radius: 15px !important;">
                @include('pages/nsdc/card')
            </div>



        </div>
    </div>

    <div class="modal fade" id="myModal" role="dialog"></div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.min.js"></script>
    <script>
        function Remark(url) {
            $.get(url, function(rs) {
                $('#myModal').html(rs);
                $('#myModal').modal('show');
                scrollBottom()
            });
        }


        function deleteEnquiry(id) {
            if (confirm('Are you sure you want to delete this enquiry?')) {
                $.ajax({
                    url: 'delete-nsdc-enq/' + id,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        alert('Nsdc Enquiry Deleted');
                        location.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting enquiry:', error);
                        alert('Failed to delete the enquiry.');
                    }
                });
            }
        }

        function SearchNsdc() {
            const data = {
                name: $('#name').val(),
                email: $('#email').val(),
                contact: $('#contact').val(),
                status: $('#status').val(),
                enquiry_from: $('#enquiry_from').val(),
                added_by: $('#added_by').val(),
                date_range: $('#date_range').val(),
            };

            $.ajax({
                url: '{{ url('nsdc/search-nsdc') }}',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: data,
                success: function(response) {
                    $('#results').html(response); // Update the results
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                },
            });
        }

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

        function ApprochList(url) {
        $.get(url, function(rs) {
        $('#myModal').html(rs);
        $('#myModal').modal('show');
        });
        }
    </script>

@endsection
