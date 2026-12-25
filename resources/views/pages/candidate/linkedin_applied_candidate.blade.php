@extends('master.master')
@section('title', 'LinkedIn Applied Candidates')
@section('content')
<style>
    .client_logoDiv {
        width: 75px;
        height: 75px;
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

    .card {
        border: 1px dashed rgba(0, 0, 0, 0.125) !important;
    }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
            <div class="col-xl-10 offset-1">
                <div class="card col-12">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div class="col-7">
                            <h4 style="font-family: 'Poppins', sans-serif; font-weight: 600;">LinkedIn Applied Candidates</h4>
                        </div>
                        <div class="col-md-5 d-flex justify-content-end align-items-center">
                            <span><b>Total Candidates:</b> <span class="badge badge-success">{{ $candidates->total() }}</span></span>
                        </div>
                    </div>
                </div>

                @if($candidates->count() == 0)
                <div class="col-xl-12 col-xxl-12 col-sm-12 card text-center p-5">
                    <h5>No LinkedIn applied candidates found.</h5>
                </div>
                @endif

                <div class="col-lg-12">
                    @foreach($candidates as $candidate)
                    <div class="card mb-3">
                        <div class="d-flex justify-content-between card-header">
                            <div class="d-flex" style="margin-top: 5px;">
                                <div class="client_logoDiv">
                                    <img src="{{ url('assets/user-placeholder.png') }}" alt="candidate image" />
                                </div>
                                <div class="positionHeading mx-3">
                                    <h5 style="font-weight: 600; color: #333;">
                                        {{ ucwords(strtolower($candidate->candidate?->name ?? $candidate->user_name ?? 'N/A')) }} 
                                        <small class="text-muted">(Job Title: {{ $candidate->job_title ?? 'N/A' }})</small>
                                        <span class="badge badge-info ms-2">LinkedIn</span>
                                    </h5>
                                    
                                    <div class="d-flex align-items-center mt-1">
                                        <h6 class="heading" style="color:#555 !important; font-size: 13px;">
                                            <strong>Mobile:</strong> <span class="text-primary">{{ $candidate->candidate?->mobile ?? $candidate->user_mobile ?? 'N/A' }}</span> &nbsp;|&nbsp;
                                            <strong>Email:</strong> <span class="text-primary">{{ $candidate->candidate?->email ?? $candidate->user_email ?? 'N/A' }}</span>
                                        </h6>
                                    </div>
                                   
                                    <div class="d-flex align-items-center mt-1">
                                        <h6 class="postedDate" style="font-size: 12px; color: #888;">
                                            <i class="fa fa-clock-o" aria-hidden="true"></i> Applied on: {{ $candidate->created_at->format('M d, Y') }}
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <div>
                                @if($candidate->candidate_id)
                                <button class="btn btn-primary btn-xs mt-3 px-3 py-1" onclick="openDetails({{ $candidate->candidate_id }})">Details</button>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4 mb-3 d-flex">
                                    <div class="dt-icon bgl-info me-3" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                        <i class="fa fa-briefcase text-dark"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-dark mb-0" style="font-size: 13px; font-weight: 600;">Current Company</h6>
                                        <p class="mb-0 text-muted" style="font-size: 12px;">{{ $candidate->candidate?->current_company ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-4 mb-3 d-flex">
                                    <div class="dt-icon me-3 bgl-danger" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                        <i class="fa fa-id-badge text-dark"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-dark mb-0" style="font-size: 13px; font-weight: 600;">Current Title</h6>
                                        <p class="mb-0 text-muted" style="font-size: 12px;">{{ $candidate->candidate?->current_title ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-4 mb-3 d-flex">
                                    <div class="dt-icon bgl-primary me-3" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                        <i class="fa fa-map-marker text-dark"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-dark mb-0" style="font-size: 13px; font-weight: 600;">Preferred Location</h6>
                                        <p class="mb-0 text-muted" style="font-size: 12px;">{{ $candidate->candidate?->preferred_location ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-4 mb-3 d-flex">
                                    <div class="dt-icon me-3 bgl-success" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                        <i class="fa fa-clock-o text-dark"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-dark mb-0" style="font-size: 13px; font-weight: 600;">Total Experience</h6>
                                        <p class="mb-0 text-muted" style="font-size: 12px;">{{ $candidate->candidate?->total_experience ?? 'N/A' }} @if($candidate->candidate?->total_experience) Years @endif</p>
                                    </div>
                                </div>
                                <div class="col-sm-4 mb-3 d-flex">
                                    <div class="dt-icon bgl-secondary me-3" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                        <i class="fa fa-graduation-cap text-dark"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-dark mb-0" style="font-size: 13px; font-weight: 600;">Education</h6>
                                        <p class="mb-0 text-muted" style="font-size: 12px;">{{ $candidate->candidate?->highest_qualification ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-sm-4 mb-3 d-flex">
                                    <div class="dt-icon bgl-warning me-3" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                        <i class="fa fa-code text-dark"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-dark mb-0" style="font-size: 13px; font-weight: 600;">Skills</h6>
                                        <p class="mb-0 text-muted" style="font-size: 12px;">
                                            @php
                                            $array = explode(",", $candidate->candidate?->skills ?? '');
                                            @endphp
                                            @if(!empty($array) && reset($array) !== '')
                                                @if(count($array) > 3)
                                                    @for($i = 0; $i <= 2; $i++)
                                                        {{ ucwords($array[$i]) }},
                                                    @endfor
                                                    ...
                                                @else
                                                    @for($i = 0; $i < count($array); $i++)
                                                        {{ ucwords($array[$i]) }}{{ $i < count($array) - 1 ? ',' : '' }}
                                                    @endfor
                                                @endif
                                            @else
                                                N/A
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    <div class="col-12 pagination-gutter mt-3">
                        {{ $candidates->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openDetails(candidate_id){
        $.ajax({
            type: 'POST',
            url: "{{ url('candidate/details') }}",
            data: {
                _token: "{{ csrf_token() }}",
                candidate_id: candidate_id,
                display_action_button: 1
            },
            success: function (response) {
                $('#modal-section').html(response);
                $('#rightModal').modal('show');
            }
        });
    }
</script>
@endsection
