@extends('master.master')
@section('title', 'Position Pre-Screening Communications & Reverts')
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
                <div class="card col-12 mb-3">
                    <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <h4 style="font-family: 'Poppins', sans-serif; font-weight: 600;">Position Pre-Screening Report</h4>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end align-items-center gap-2">
                            <a href="{{ url('related_candidate/view-mail-revert/' . $position_id) }}" class="btn btn-sm {{ empty($filter) ? 'btn-primary' : 'btn-outline-primary' }}">
                                All Sent <span class="badge badge-light ms-1">{{ $total_mail_send_count }}</span>
                            </a>
                            <a href="{{ url('related_candidate/view-mail-revert/' . $position_id . '?filter=reverted') }}" class="btn btn-sm {{ $filter === 'reverted' ? 'btn-success' : 'btn-outline-success' }}">
                                Reverted <span class="badge badge-light ms-1">{{ $total_revert_count }}</span>
                            </a>
                            <a href="{{ url('related_candidate/view-mail-revert/' . $position_id . '?filter=pending') }}" class="btn btn-sm {{ $filter === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">
                                Pending <span class="badge badge-light ms-1">{{ max(0, $total_mail_send_count - $total_revert_count) }}</span>
                            </a>
                        </div>
                    </div>
                </div>

                @if($candidate_data->isEmpty())
                <div class="col-xl-12 col-xxl-12 col-sm-12 card text-center p-5">
                    <h5>No communications found for this position.</h5>
                </div>
                @endif

                <div class="col-lg-12">
                    @foreach($candidate_data as $candidate)
                    <div class="card mb-3 shadow-sm">
                        <div class="d-flex justify-content-between card-header">
                            <div class="d-flex" style="margin-top: 5px;">
                                <div class="client_logoDiv">
                                    <img src="{{ url('assets/user-placeholder.png') }}" alt="candidate image" />
                                </div>
                                <div class="positionHeading mx-3">
                                    <h5 style="font-weight: 600; color: #333;">
                                        {{ ucwords(strtolower($candidate->candidate->name ?? 'Candidate')) }} &nbsp;&nbsp;&nbsp;
                                        @if($candidate->is_send_whatsaap == 1)
                                        <span class="badge badge-success" style="background-color: #25d366; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 500;">WhatsApp</span>
                                        @else
                                        <span class="badge badge-info" style="background-color: #17a2b8; color: #fff; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 500;">Email</span>
                                        @endif
                                        
                                        @if(!empty($candidate->percentage))
                                            <span class="badge {{ $candidate->percentage >= 70 ? 'badge-success' : ($candidate->percentage >= 50 ? 'badge-info' : 'badge-primary') }} ms-2">
                                                {{ $candidate->percentage }}% Match
                                            </span>
                                        @endif

                                        @if(!empty($candidate->is_interested))
                                            <span class="badge badge-success ms-2"><i class="fa fa-check"></i> Reverted: {{ $candidate->is_interested == 1 ? 'Interested' : 'Not Interested' }}</span>
                                        @else
                                            <span class="badge badge-secondary ms-2"><i class="fa fa-clock-o"></i> Sent - Pending Revert</span>
                                        @endif
                                    </h5>
                                    
                                    <div class="d-flex align-items-center mt-1 flex-wrap">
                                        <h6 class="heading" style="color:#555 !important; font-size: 13px;">
                                            <strong>Candidate Mobile:</strong> <span class="text-primary">{{ $candidate->candidate->mobile ?? $candidate->changed_mobile ?? 'N/A' }}</span> &nbsp;|&nbsp;
                                            <strong>Candidate Email:</strong> <span class="text-primary">{{ $candidate->candidate->email ?? $candidate->changed_email ?? 'N/A' }}</span>
                                        </h6>
                                    </div>
                                   
                                    <div class="d-flex align-items-center mt-1">
                                        <h6 class="postedDate" style="font-size: 12px; color: #888;">
                                            @if(!empty($candidate->revert_date))
                                                <i class="fa fa-clock-o" aria-hidden="true"></i> Reverted on: {{ date('M d, Y', strtotime($candidate->revert_date)) }}
                                            @else
                                                <i class="fa fa-paper-plane-o" aria-hidden="true"></i> Sent on: {{ date('M d, Y', strtotime($candidate->created_at ?? now())) }}
                                            @endif
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <div>
                                @if(!empty($candidate->is_interested))
                                <button class="btn btn-primary btn-xs mt-3 px-3 py-1" onclick="openDetails({{ $candidate->candidate_id }})">Details</button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-center mt-4">
                        {{ $candidate_data->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
