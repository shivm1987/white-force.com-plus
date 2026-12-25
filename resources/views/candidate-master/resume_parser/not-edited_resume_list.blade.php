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
    <link rel="stylesheet" href="{{ url('assets/css/loader.css') }}" />
    <div id="loader-container" style="display:none;">
        <div class="three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <div class="content-body">
        <div class="container-fluid">



            <div class="row">
                <div class="col-xl-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-body col-xl-12">
                            <form action="{{ url('candidate-master/not-edited-resume') }}" method="post">@csrf
                                <div class="row">

                                    <div style="width: 25%;">
                                        <label for=""><b>Select Date</b></label>
                                        <input name="date_search" id="date_search" class="form-control datepicker"
                                            autocomplete="off" placeholder="Created Date Range">
                                    </div>

                                    <div style="width: 20%;" style="padding: 1px 2px !important;">
                                        <button type="submit" class="btn btn-info col-md-12 mt-4">Search</button>
                                    </div>

                                    <div style="width: 20%;" style="padding: 1px 2px 1px 2px !important;">
                                        <a href="{{ url('candidate-master/not-edited-resume') }}"
                                            class="btn btn-warning col-md-12 mt-4">Reset</a>
                                    </div>

                                    <div style="width: 20%; " style="padding: 1px 2px 1px 2px !important;">
                                        <button class="btn btn-success col-md-12 mt-4"
                                            style="font-size:15px; font-weight:800;">
                                            Total :{{ $all_resume_file->total() }}
                                        </button>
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
                        <table class="table table-striped">
                            <thead>
                                <tr align="center">
                                    <th>S.no</th>
                                    <th>Upload By</th>
                                    <th>Resume File Name</th>
                                    <th>Status</th>
                                    <th>Response</th>
                                    <th>From <br> Parser(%)</th>
                                    <th>After<br> Edit(%)</th>
                                    <th>Created <br> Date</th>
                                    <th>Edited <br>Date</th>
                                </tr>
                            </thead>
                            <tbody>

                                @php
                                    $startIndex = ($all_resume_file->currentPage() - 1) * $all_resume_file->perPage();
                                @endphp

                                @forelse ($all_resume_file as $a=> $resume_file)
                                    <tr align="center">
                                        <td>{{ $startIndex + $a + 1 }}</td>
                                        @php($uploaded_by = \App\Models\User::where('id', $resume_file->uploaded_by)->value('name'))
                                        <td><span class="badge badge-primary">{{ ucwords(strtolower($uploaded_by)) }}</span>
                                        </td>
                                        <td><a href="{{ $resume_file->link }}"
                                                target="_blank">{{ substr($resume_file->link, -25) }}</a></td>
                                        <td>
                                            @if ($resume_file->status == 0)
                                                <span class="badge badge-warning">Pending</span>
                                            @elseif($resume_file->status == 1)
                                                <span class="badge badge-success">Success</span>
                                            @elseif($resume_file->status == 2)
                                                <span class="badge badge-danger">Failed</span>
                                            @elseif($resume_file->status == 3)
                                                <span class="badge badge-danger" style="background: #51475a;">Send To
                                                    Queue</span>
                                            @endif
                                        </td>
                                        @if ($resume_file->status == 1)
                                            <td>
                                                <a type="button" onclick="openDetails({{ $resume_file->candidate_id }})"><i
                                                        class="fa fa-eye" style="color:red;"></i></a>&nbsp;&nbsp;
                                                <a target="_blank"
                                                    href="{{ route('candidate.edit', $resume_file->candidate_id ?? 0) }}"
                                                    type="button"><i class="fa fa-pen-to-square"
                                                        style="color:green;"></i></a>
                                            </td>
                                        @else
                                            <td>{{ $resume_file->error_message }}</td>
                                        @endif
                                        <td>{{ !empty($resume_file->parser_data_percentage) ? $resume_file->parser_data_percentage . '%' : '-' }}
                                        </td>
                                        <td>{{ !empty($resume_file->edited_data_percentage) ? $resume_file->edited_data_percentage . '%' : '-' }}
                                        </td>
                                        <td>{{ date('M d,Y', strtotime($resume_file->created_at)) }}</td>
                                        <td>{{ $resume_file->edit_date ? date('M d, Y', strtotime($resume_file->edit_date)) : '-' }}
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9">No records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $all_resume_file->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>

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

@endsection
