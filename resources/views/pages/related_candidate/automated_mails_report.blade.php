@extends('master.master')
@section('title', 'Automated Mails Report')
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

    .myCard {
        padding: 10px !important;
        border-radius: 6px !important;
        color: #ec815e !important;
        background: #f2f7fa70 !important;
        height: auto !important;
        box-shadow: none;
        position: relative;
        transition: all 0.2s;
    }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
            <div class="col-xl-10 offset-1 ">
                <!-- Stats Header -->
                <div class="row mb-4">
                    <div class="col-xl-4 col-sm-6">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5>Total Auto Mails Sent</h5>
                                <h2 class="text-white">{{ $total_mail_send_count }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-6">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5>Total Reverted</h5>
                                <h2 class="text-white">{{ $total_revert_count }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-6">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5>Revert Rate</h5>
                                <h2 class="text-white">
                                    {{ $total_mail_send_count > 0 ? round(($total_revert_count / $total_mail_send_count) * 100, 1) : 0 }}%
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Title and Filter Button -->
                <div class="card col-12 mb-4">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h4>Automated Related Candidate Mailing Report</h4>
                        </div>
                    </div>
                </div>

                @if($candidate_data->isEmpty())
                <div class="col-xl-12 col-xxl-12 col-sm-12 card text-center p-5">
                    <h5>No automated mail records found.</h5>
                </div>
                @endif

                <div class="col-lg-12" id="datadiv">
                    @foreach($candidate_data as $candidate)
                    <div class="col-lg-12 mb-3">
                        <div class="card">
                            <div class="d-flex justify-content-between card-header">
                                <div class="d-flex" style="margin-top: 5px;">
                                    <div class="client_logoDiv" id="client_logoDiv">
                                        <img class="" id="client_logo_img" src="{{ url('assets/user-placeholder.png') }}" alt="no image" />
                                    </div>

                                    <div class="positionHeading mx-2">
                                        <h5>{{ ucwords($candidate->candidate->name ?? 'Candidate Name Not Found') }}&nbsp;&nbsp;&nbsp;
                                            @if(!empty($candidate->percentage))
                                                @if($candidate->percentage >= 70)
                                                <span class="dt-icon bgl-success me-3" style="padding: 6px;">
                                                    <strong>{{ $candidate->percentage }}%</strong>
                                                </span>
                                                @elseif($candidate->percentage < 70 && $candidate->percentage >= 50 )
                                                <span class="dt-icon bgl-info me-3" style="padding: 6px;">
                                                    <strong>{{ $candidate->percentage }}%</strong>
                                                </span>
                                                @else
                                                <span class="dt-icon bgl-primary me-3" style="padding: 6px;">
                                                    <strong>{{ $candidate->percentage }}%</strong>
                                                </span>
                                                @endif
                                            @endif
                                        </h5>

                                        <div class="d-flex align-items-center ">
                                            <h6 class="heading" style="color:#28044d !important;line-height: 16px;">
                                                Mobile:
                                                <span class="text-primary"> {{ $candidate->candidate->mobile ?? '-' }}
                                                    @if(!empty($candidate->changed_mobile))
                                                    ({{ $candidate->changed_mobile }})
                                                    @endif
                                                </span> &nbsp;
                                                Email: <span class="text-primary"> {{ $candidate->candidate->email ?? '-' }}
                                                    @if(!empty($candidate->changed_email))
                                                    (<b style="color:black">Changed: </b>{{ $candidate->changed_email }})
                                                    @endif
                                                </span>
                                            </h6>
                                        </div>

                                        <div class="d-flex align-items-center ">
                                            <h6 class="heading" style="color:#3c3c3c !important;line-height: 16px;">
                                                Position: <strong class="text-danger">{{ $candidate->position->position_name ?? 'N/A' }}</strong> &nbsp;|&nbsp;
                                                Recruiter: <strong class="text-info">{{ $candidate->sendBy->name ?? 'System' }}</strong>
                                            </h6>
                                        </div>

                                        <div class="d-flex align-items-center ">
                                            <h6 class="postedDate">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                Sent on: {{ date('M d, Y h:i A', strtotime($candidate->created_at)) }}
                                                @if(!empty($candidate->revert_date))
                                                &nbsp;|&nbsp; Reverted on: {{ date('M d, Y', strtotime($candidate->revert_date)) }}
                                                @endif
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    @if($candidate->is_interested === 'yes')
                                    <span class="badge badge-success mt-4">Interested</span>
                                    @elseif($candidate->is_interested === 'no')
                                    <span class="badge badge-danger mt-4">Not Interested</span>
                                    @else
                                    <span class="badge badge-secondary mt-4">No Revert Yet</span>
                                    @endif
                                </div>
                            </div>
                            
                            @if(!empty($candidate->revert_date))
                            <div class="card-body border-top">
                                <div class="row">
                                    <div class="col-sm-4 mb-sm-0 mb-3 d-flex">
                                        <div class="dt-icon bgl-info me-3">
                                            <strong><i class="flaticon-032-briefcase text-black" style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Is Experienced</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">{{ $candidate->is_experienced }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-3 d-flex">
                                        <div class="dt-icon me-3 bgl-danger">
                                            <strong><i class="flaticon-055-cube text-black" style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Experience Range</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">{{ $candidate->experience_range ?? '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-sm-0 mb-3 d-flex">
                                        <div class="dt-icon bgl-primary me-3">
                                            <strong><i class="flaticon-381-location text-black" style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Ready to Relocate</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">{{ $candidate->relocate }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-3 d-flex">
                                        <div class="dt-icon me-3 bgl-success">
                                            <strong><i class="flaticon-068-pencil text-black"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Current CTC</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">{{ $candidate->current_ctc }} LPA</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-3 d-flex">
                                        <div class="dt-icon bgl-secondary me-3">
                                            <strong><i class="flaticon-147-medal text-black" style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Expected CTC</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">{{ $candidate->expected_ctc }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-sm-0 d-flex">
                                        <div class="dt-icon bgl-warning me-3">
                                            <strong><i class="flaticon-381-notepad-2 text-black" style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Notice Period</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">{{ $candidate->notice_period ?? '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                    
                    <div class="col-12 pagination-gutter">
                        {{ $candidate_data->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
