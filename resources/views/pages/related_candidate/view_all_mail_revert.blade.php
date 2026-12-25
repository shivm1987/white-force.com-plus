@extends('master.master')
@section('title', 'All Pre-Screening Communications & Reverts')
@section('content')

<style>
    .dt-icon {
        height: 42px;
        width: 42px;
        min-width: 42px;
        line-height: 42px;
        font-size: 18px;
        text-align: center;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .bgl-primary {
        background: #f0edff;
        color: #6a4ef5;
    }
    .bgl-success {
        background: #e6fbf2;
        color: #10b981;
    }
    .bgl-danger {
        background: #ffebe8;
        color: #ef4444;
    }
    .bgl-info {
        background: #e5f6fd;
        color: #0284c7;
    }
    .bgl-warning {
        background: #fff8e6;
        color: #f59e0b;
    }
    .bgl-secondary {
        background: #f1f5f9;
        color: #475569;
    }

    .client_logoDiv {
        width: 65px;
        height: 65px;
        background: #f8fafc;
        border-radius: 12px;
        margin: 0;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px solid #e2e8f0;
        padding: 6px;
        flex-shrink: 0;
    }

    .client_logoDiv img {
        max-width: 100%;
        max-height: 100%;
        border-radius: 8px;
    }

    .revert-card {
        border-radius: 14px;
        border: 1px solid #e8ecf1 !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        transition: all 0.25s ease;
        background: #fff;
        overflow: hidden;
    }

    .revert-card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.07);
        border-color: #cbd5e1 !important;
        transform: translateY(-2px);
    }

    .stat-card-custom {
        border-radius: 12px;
        border: 1px solid #e8ecf1;
        background: #fff;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.2s;
        text-decoration: none !important;
    }

    .stat-card-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.06);
    }

    .stat-card-custom.active-tab-all {
        background: linear-gradient(135deg, #4338ca 0%, #6366f1 100%);
        color: #fff !important;
        border: none;
    }
    .stat-card-custom.active-tab-reverted {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: #fff !important;
        border: none;
    }
    .stat-card-custom.active-tab-pending {
        background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
        color: #fff !important;
        border: none;
    }

    .badge-soft-success {
        background-color: #dcfce7;
        color: #166534;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11.5px;
    }

    .badge-soft-warning {
        background-color: #fef9c3;
        color: #854d0e;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11.5px;
    }

    .badge-soft-info {
        background-color: #e0f2fe;
        color: #075985;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11.5px;
    }

    .badge-soft-danger {
        background-color: #fee2e2;
        color: #991b1b;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11.5px;
    }

    .remark-box {
        background: #f8fafc;
        border-left: 4px solid #6366f1;
        padding: 10px 14px;
        border-radius: 0 10px 10px 0;
        margin-top: 12px;
    }

    .revert-info-tile {
        padding: 10px 12px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        height: 100%;
        display: flex;
        align-items: center;
    }

    .revert-info-tile h6 {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 2px;
        font-weight: 600;
    }

    .revert-info-tile p {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
    }
</style>

<div class="content-body">
    <div class="container-fluid">

        <!-- Top Header & Breadcrumb -->
        <div class="row mb-3 align-items-center">
            <div class="col-md-7 col-12 mb-2 mb-md-0">
                <h3 class="font-w700 text-dark mb-1">
                    <i class="fa fa-envelope-open-o text-primary me-2"></i>Pre-Screening Communications & Reverts Report
                </h3>
                <p class="text-muted mb-0" style="font-size: 13px;">
                    Track and review candidate email & WhatsApp responses, candidate questionnaire reverts, and follow-up remarks.
                </p>
            </div>
            <div class="col-md-5 col-12 d-flex justify-content-md-end align-items-center gap-2">
                <a href="{{ url('all-mail-reverts') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fa fa-refresh me-1"></i>Refresh Data
                </a>
            </div>
        </div>

        <!-- Metric Cards Bar -->
        <div class="row g-3 mb-4">
            <div class="col-md-4 col-12">
                <a href="{{ url('all-mail-reverts?' . http_build_query(array_merge(request()->except(['page', 'filter']), []))) }}" 
                   class="stat-card-custom {{ empty($filter) ? 'active-tab-all' : '' }}">
                    <div>
                        <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85;">Total Sent Communications</div>
                        <div class="fs-4 font-w700 mt-1">{{ number_format($total_mail_send_count) }}</div>
                    </div>
                    <div class="dt-icon {{ empty($filter) ? 'bg-white text-primary' : 'bgl-primary' }}">
                        <i class="fa fa-paper-plane-o"></i>
                    </div>
                </a>
            </div>

            <div class="col-md-4 col-12">
                <a href="{{ url('all-mail-reverts?' . http_build_query(array_merge(request()->except(['page']), ['filter' => 'reverted']))) }}" 
                   class="stat-card-custom {{ $filter === 'reverted' ? 'active-tab-reverted' : '' }}">
                    <div>
                        <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85;">Reverted Responses</div>
                        <div class="fs-4 font-w700 mt-1">{{ number_format($total_revert_count) }}</div>
                    </div>
                    <div class="dt-icon {{ $filter === 'reverted' ? 'bg-white text-success' : 'bgl-success' }}">
                        <i class="fa fa-check-circle-o"></i>
                    </div>
                </a>
            </div>

            <div class="col-md-4 col-12">
                <a href="{{ url('all-mail-reverts?' . http_build_query(array_merge(request()->except(['page']), ['filter' => 'pending']))) }}" 
                   class="stat-card-custom {{ $filter === 'pending' ? 'active-tab-pending' : '' }}">
                    <div>
                        <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85;">Pending Pre-Screening Reverts</div>
                        <div class="fs-4 font-w700 mt-1">{{ number_format(max(0, $total_mail_send_count - $total_revert_count)) }}</div>
                    </div>
                    <div class="dt-icon {{ $filter === 'pending' ? 'bg-white text-warning' : 'bgl-warning' }}">
                        <i class="fa fa-clock-o"></i>
                    </div>
                </a>
            </div>
        </div>

        <!-- Filter & Search Card -->
        <div class="card mb-4 shadow-sm border-0" style="border-radius: 12px;">
            <div class="card-body p-3 p-md-4">
                <form action="{{ url('all-mail-reverts') }}" method="GET">
                    @if(request()->filled('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif

                    <!-- Row 1: Search, Manager/Parent, Team Member -->
                    <div class="row g-3 mb-3">
                        <div class="col-lg-4 col-md-6 col-12">
                            <label class="form-label text-muted small fw-bold mb-1">Search Candidate / Position / Recruiter</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light"><i class="fa fa-search text-muted"></i></span>
                                <input type="text" name="search" class="form-control" placeholder="Search by name, mobile, email, job..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <!-- Parent / Manager Dropdown (Dynamic Hierarchy) -->
                        <div class="col-lg-4 col-md-6 col-12">
                            <label class="form-label text-muted small fw-bold mb-1">Manager / Leader</label>
                            <select name="parent_id" id="parent_id" class="form-control form-control-sm" onchange="getChildrens(this.value)">
                                <option value="">All Managers / Leaders</option>
                                @if(!empty($allParents))
                                    @foreach($allParents as $role => $parents)
                                        @if(is_array($parents))
                                            <optgroup label="{{ ucfirst($role) }}">
                                                @foreach($parents as $id => $pName)
                                                    <option value="{{ $id }}" {{ request('parent_id') == $id ? 'selected' : '' }}>
                                                        {{ $pName }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @else
                                            <option value="{{ $role }}" {{ request('parent_id') == $role ? 'selected' : '' }}>
                                                {{ $parents }}
                                            </option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <!-- Team Member Dropdown -->
                        <div class="col-lg-4 col-md-6 col-12">
                            <label class="form-label text-muted small fw-bold mb-1">Team Member (Recruiter)</label>
                            <select name="user_id" id="team_member_id" class="form-control form-control-sm">
                                <option value="">All Team Members</option>
                                @if(!empty($preloadedChildren))
                                    @foreach($preloadedChildren as $role => $users)
                                        @if(is_array($users))
                                            <optgroup label="{{ ucfirst($role) }}">
                                                @foreach($users as $id => $uName)
                                                    <option value="{{ $id }}" {{ request('user_id') == $id ? 'selected' : '' }}>
                                                        {{ $uName }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @else
                                            <option value="{{ $role }}" {{ request('user_id') == $role ? 'selected' : '' }}>
                                                {{ $users }}
                                            </option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <!-- Row 2: Channel, From Date, To Date, Buttons -->
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-3 col-md-6 col-12">
                            <label class="form-label text-muted small fw-bold mb-1">Channel (Communication)</label>
                            <select name="channel" class="form-control form-control-sm">
                                <option value="">All Channels</option>
                                <option value="whatsapp" {{ request('channel') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                                <option value="email" {{ request('channel') == 'email' ? 'selected' : '' }}>Email</option>
                            </select>
                        </div>

                        <div class="col-lg-3 col-md-3 col-6">
                            <label class="form-label text-muted small fw-bold mb-1">From Date</label>
                            <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
                        </div>

                        <div class="col-lg-3 col-md-3 col-6">
                            <label class="form-label text-muted small fw-bold mb-1">To Date</label>
                            <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
                        </div>

                        <div class="col-lg-3 col-md-12 col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1" style="height: 38px;">
                                <i class="fa fa-search me-1"></i>Apply Filter
                            </button>
                            <a href="{{ url('all-mail-reverts') }}" class="btn btn-light btn-sm text-muted d-flex align-items-center justify-content-center" style="height: 38px; width: 42px;" title="Reset Filters">
                                <i class="fa fa-refresh"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Communications List -->
        @if($candidate_data->isEmpty())
            <div class="card revert-card text-center p-5 mb-4">
                <div class="py-4">
                    <i class="fa fa-folder-open-o text-muted" style="font-size: 52px; opacity: 0.4;"></i>
                    <h5 class="text-muted mt-3">No communications found for this selection.</h5>
                    <p class="text-muted small mb-0">Try changing the category, date range, or search keyword.</p>
                </div>
            </div>
        @endif

        @foreach($candidate_data as $candidate)
            @php
                $candId = $candidate->candidate_id ?? ($candidate->candidate->id ?? null);
                $isInterestedVal = strtolower(trim((string)$candidate->is_interested));
                $hasReverted = !empty($candidate->is_interested) || !empty($candidate->revert_date);
                $isPositive = in_array($isInterestedVal, ['1', 'yes', 'interested', 'true']);
            @endphp
            <div class="card revert-card mb-3" id="token-card-{{ $candidate->id }}">
                
                <!-- Card Header with Candidate Primary Info -->
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="client_logoDiv">
                            <img src="{{ url('assets/user-placeholder.png') }}" alt="avatar" />
                        </div>
                        <div>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <h5 class="font-w700 text-dark mb-0" style="font-size: 16px;">
                                    {{ ucwords(strtolower($candidate->candidate->name ?? 'Candidate')) }}
                                </h5>

                                @if($candidate->is_send_whatsaap == 1)
                                    <span class="badge" style="background-color: #25d366; color: #fff; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                                        <i class="fa fa-whatsapp me-1"></i>WhatsApp
                                    </span>
                                @else
                                    <span class="badge" style="background-color: #0284c7; color: #fff; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 600;">
                                        <i class="fa fa-envelope me-1"></i>Email
                                    </span>
                                @endif

                                @if(!empty($candidate->percentage))
                                    <span class="badge {{ $candidate->percentage >= 70 ? 'badge-soft-success' : ($candidate->percentage >= 50 ? 'badge-soft-info' : 'badge-soft-warning') }}">
                                        <strong>{{ $candidate->percentage }}% Match</strong>
                                    </span>
                                @endif

                                @if(!empty($candidate->is_interested))
                                    @if($isPositive)
                                        <span class="badge-soft-success"><i class="fa fa-check-circle me-1"></i>Reverted: Interested</span>
                                    @else
                                        <span class="badge-soft-danger"><i class="fa fa-times-circle me-1"></i>Reverted: Not Interested</span>
                                    @endif
                                @else
                                    <span class="badge-soft-warning"><i class="fa fa-clock-o me-1"></i>Sent - Pending Revert</span>
                                @endif
                            </div>

                            <!-- Sub Details -->
                            <div class="d-flex align-items-center flex-wrap gap-3 mt-1 text-muted" style="font-size: 13px;">
                                <div>
                                    <i class="fa fa-briefcase text-secondary me-1"></i>Position:
                                    <strong class="text-dark">{{ $candidate->position->position_name ?? 'N/A' }}</strong>
                                </div>
                                <div>
                                    <i class="fa fa-user-circle text-secondary me-1"></i>Sent By:
                                    <strong class="text-dark">{{ $candidate->sendBy->name ?? 'N/A' }}</strong>
                                    @if(!empty($candidate->sendBy->software_category))
                                        <span class="badge bg-light text-dark border ms-1" style="font-size: 10.5px;">{{ $candidate->sendBy->software_category }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side Actions -->
                    <div class="d-flex gap-2 align-items-center">
                        <button type="button" class="btn btn-outline-primary btn-sm px-3" id="btn-remark-action-{{ $candidate->id }}" onclick="openRemarkModal({{ $candidate->id }})">
                            <i id="btn-remark-icon-{{ $candidate->id }}" class="fa {{ !empty($candidate->remark) ? 'fa-pencil' : 'fa-commenting-o' }} me-1"></i>
                            <span id="btn-remark-text-{{ $candidate->id }}">{{ !empty($candidate->remark) ? 'Edit Remark' : 'Add Remark' }}</span>
                        </button>

                        @if(!empty($candId))
                            <button type="button" class="btn btn-primary btn-sm px-3" onclick="openDetails({{ $candId }})">
                                <i class="fa fa-user me-1"></i>Details
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body p-3 p-md-4">
                    
                    <!-- Contact info & Dates Row -->
                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-md-4 col-sm-6 d-flex align-items-center gap-2">
                            <div class="dt-icon bgl-success">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 11px; text-transform: uppercase;">Candidate Mobile</small>
                                <span class="fw-bold text-dark" style="font-size: 13.5px;">{{ $candidate->changed_mobile ?? ($candidate->candidate->mobile ?? 'N/A') }}</span>
                                @if(!empty($candidate->changed_mobile) && $candidate->changed_mobile != optional($candidate->candidate)->mobile)
                                    <span class="badge badge-soft-warning ms-1" style="font-size: 10px;" title="Updated during pre-screening">Updated via Pre-Screening</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-6 d-flex align-items-center gap-2">
                            <div class="dt-icon bgl-info">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 11px; text-transform: uppercase;">Candidate Email</small>
                                <span class="fw-bold text-dark text-truncate d-inline-block" style="max-width: 240px; font-size: 13.5px;" title="{{ $candidate->changed_email ?? ($candidate->candidate->email ?? '') }}">
                                    {{ $candidate->changed_email ?? ($candidate->candidate->email ?? 'N/A') }}
                                </span>
                                @if(!empty($candidate->changed_email) && $candidate->changed_email != optional($candidate->candidate)->email)
                                    <span class="badge badge-soft-warning ms-1" style="font-size: 10px;" title="Updated during pre-screening">Updated via Pre-Screening</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12 d-flex align-items-center gap-2">
                            <div class="dt-icon bgl-secondary">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 11px; text-transform: uppercase;">Timeline</small>
                                <span class="fw-bold text-dark" style="font-size: 13px;">
                                    @if(!empty($candidate->revert_date))
                                        Reverted: <span class="text-success">{{ date('M d, Y', strtotime($candidate->revert_date)) }}</span>
                                    @else
                                        Sent on: <span class="text-muted">{{ date('M d, Y', strtotime($candidate->created_at ?? now())) }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Pre-Screening Questionnaire Response Section -->
                    @if(!empty($candidate->is_interested))
                        @if($isPositive)
                            <div class="row g-2 pt-3 border-top">
                                <div class="col-md-2 col-sm-4 col-6">
                                    <div class="revert-info-tile">
                                        <div class="dt-icon bgl-info me-2" style="height: 36px; width: 36px; min-width: 36px; font-size: 15px;">
                                            <i class="fa fa-id-badge"></i>
                                        </div>
                                        <div>
                                            <h6>Experience Type</h6>
                                            <p>{{ strtolower($candidate->is_experienced) === 'yes' ? 'Experienced' : (strtolower($candidate->is_experienced) === 'no' ? 'Fresher' : ($candidate->is_experienced ?? 'N/A')) }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-4 col-6">
                                    <div class="revert-info-tile">
                                        <div class="dt-icon bgl-danger me-2" style="height: 36px; width: 36px; min-width: 36px; font-size: 15px;">
                                            <i class="fa fa-briefcase"></i>
                                        </div>
                                        <div>
                                            <h6>Experience</h6>
                                            <p>{{ !empty($candidate->experience_range) ? (is_numeric(substr($candidate->experience_range, 0, 1)) ? $candidate->experience_range . ' Yrs' : $candidate->experience_range) : 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-4 col-6">
                                    <div class="revert-info-tile">
                                        <div class="dt-icon bgl-success me-2" style="height: 36px; width: 36px; min-width: 36px; font-size: 15px;">
                                            <i class="fa fa-money"></i>
                                        </div>
                                        <div>
                                            <h6>Current CTC</h6>
                                            <p>{{ !empty($candidate->current_ctc) ? (is_numeric(substr($candidate->current_ctc, 0, 1)) ? $candidate->current_ctc . ' LPA' : $candidate->current_ctc) : 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-4 col-6">
                                    <div class="revert-info-tile">
                                        <div class="dt-icon bgl-secondary me-2" style="height: 36px; width: 36px; min-width: 36px; font-size: 15px;">
                                            <i class="fa fa-trophy"></i>
                                        </div>
                                        <div>
                                            <h6>Expected CTC</h6>
                                            <p>{{ !empty($candidate->expected_ctc) ? (strpos($candidate->expected_ctc, '%') !== false ? $candidate->expected_ctc . ' Hike' : (is_numeric(substr($candidate->expected_ctc, 0, 1)) ? $candidate->expected_ctc . ' LPA' : $candidate->expected_ctc)) : 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-4 col-6">
                                    <div class="revert-info-tile">
                                        <div class="dt-icon bgl-warning me-2" style="height: 36px; width: 36px; min-width: 36px; font-size: 15px;">
                                            <i class="fa fa-hourglass-half"></i>
                                        </div>
                                        <div>
                                            <h6>Notice Period</h6>
                                            <p>{{ !empty($candidate->notice_period) ? (is_numeric($candidate->notice_period) ? $candidate->notice_period . ' Days' : $candidate->notice_period) : 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2 col-sm-4 col-6">
                                    <div class="revert-info-tile">
                                        <div class="dt-icon bgl-primary me-2" style="height: 36px; width: 36px; min-width: 36px; font-size: 15px;">
                                            <i class="fa fa-map-marker"></i>
                                        </div>
                                        <div>
                                            <h6>Relocation</h6>
                                            <p>{{ strtolower($candidate->relocate) === 'yes' ? 'Yes (Willing)' : (strtolower($candidate->relocate) === 'no' ? 'No' : ($candidate->relocate ?? 'N/A')) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-danger bg-light-danger border-danger d-flex align-items-center gap-3 py-2 px-3 mb-0 mt-2" style="border-radius: 8px; font-size: 13px;">
                                <i class="fa fa-times-circle text-danger fs-5"></i>
                                <div>
                                    <strong>Pre-Screening Revert:</strong> Candidate completed the questionnaire and indicated they are <strong class="text-danger">Not Interested</strong> in this job position.
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="bg-light p-2 px-3 rounded d-flex align-items-center justify-content-between flex-wrap gap-2 text-muted mt-2" style="font-size: 12.5px; border: 1px dashed #cbd5e1;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa fa-hourglass-half text-warning"></i>
                                <span>Pre-screening questionnaire link sent via <strong>{{ $candidate->is_send_whatsaap == 1 ? 'WhatsApp' : 'Email' }}</strong> — Awaiting candidate response.</span>
                            </div>
                            <a href="{{ url('prescreening') . '?token=' . $candidate->token }}" target="_blank" class="btn btn-xs btn-outline-secondary" title="View Pre-Screening Form Link">
                                <i class="fa fa-external-link me-1"></i>Pre-Screening Link
                            </a>
                        </div>
                    @endif

                    <!-- Follow-up Remark Box -->
                    <div class="remark-box" id="remark-box-{{ $candidate->id }}" style="{{ empty($candidate->remark) ? 'display: none;' : '' }}">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center" style="font-size: 13px;">
                                <i class="fa fa-quote-left text-primary me-2 fs-5"></i>
                                <div>
                                    <small class="text-muted d-block" style="font-size: 11px; font-weight: 600;">
                                        FOLLOW-UP REMARK <span id="remark-by-{{ $candidate->id }}" class="text-secondary fw-normal">{{ !empty($candidate->remarkBy->name) ? '• Added by ' . $candidate->remarkBy->name : '' }}</span>
                                    </small>
                                    <span class="text-dark font-w600" id="remark-text-{{ $candidate->id }}">{{ $candidate->remark ?? '' }}</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <small class="text-muted" id="remark-date-{{ $candidate->id }}" style="font-size: 11px;">
                                    {{ !empty($candidate->remark_updated_at) ? date('M d, Y h:i A', strtotime($candidate->remark_updated_at)) : '' }}
                                </small>
                                <button type="button" class="btn btn-link btn-xs text-primary p-0" onclick="openRemarkModal({{ $candidate->id }})" title="Edit Remark">
                                    <i class="fa fa-pencil"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        @endforeach

        <!-- Pagination -->
        @if($candidate_data->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $candidate_data->links('pagination::bootstrap-4') }}
            </div>
        @endif

    </div>
</div>

<!-- Modal for Adding / Editing Candidate Revert Remark -->
<div class="modal fade" id="remarkModal" tabindex="-1" role="dialog" aria-labelledby="remarkModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white font-w600" id="remarkModalLabel">
                    <i class="fa fa-commenting-o me-2"></i>Follow-up Candidate Remark
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" onclick="$('#remarkModal').modal('hide')">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="remarkForm" action="javascript:void(0);" onsubmit="saveRemark(event)">
                @csrf
                <input type="hidden" name="token_id" id="modal_token_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Enter Follow-up Remark / Notes</label>
                        <textarea class="form-control" name="remark" id="modal_remark_text" rows="4" placeholder="e.g. Candidate confirmed interest, interview scheduled for Friday / Salary hike requested / Not willing to relocate..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal" onclick="$('#remarkModal').modal('hide')">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="btnSaveRemark">
                        <i class="fa fa-save me-1"></i>Save Remark
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Dynamically fetch children when parent/manager is selected
    function getChildrens(id) {
        if (!id) {
            $('#team_member_id').html('<option value="">All Team Members</option>');
            return;
        }
        $.ajax({
            url: "{{ url('getChildrenRollWiseWithParent') }}" + '/' + id,
            beforeSend: function() {
                $('#team_member_id').html('<option value="">Loading Team Members...</option>');
            },
            success: function(response) {
                $('#team_member_id').html(response);
            },
            error: function() {
                $('#team_member_id').html('<option value="">All Team Members</option>');
            }
        });
    }

    // Open Candidate Details Right Modal
    function openDetails(candidate_id) {
        if (!candidate_id) {
            alert('Candidate ID is missing.');
            return;
        }

        $.ajax({
            type: 'POST',
            url: "{{ url('candidate/details') }}",
            data: {
                _token: "{{ csrf_token() }}",
                candidate_id: candidate_id,
                display_action_button: 1
            },
            beforeSend: function() {
                $('#modal-section').html('<div class="p-5 text-center"><i class="fa fa-spinner fa-spin fa-3x text-primary"></i><p class="mt-3 font-w600 text-dark">Loading Candidate Details...</p></div>');
                $('#rightModal').modal('show');
            },
            success: function (response) {
                $('#modal-section').html(response);
                $('#rightModal').modal('show');
            },
            error: function(xhr) {
                $('#modal-section').html('<div class="p-4 text-center text-danger"><i class="fa fa-exclamation-triangle fa-2x"></i><p class="mt-2">Failed to load candidate details. Please try again.</p></div>');
            }
        });
    }

    // Open Remark Modal
    function openRemarkModal(tokenId) {
        if (!tokenId) {
            alert('Candidate communication ID is missing.');
            return;
        }
        $('#modal_token_id').val(tokenId);
        // Live read current remark directly from DOM to avoid any escaping or stale data bugs
        var currentRemark = $('#remark-text-' + tokenId).text().trim();
        $('#modal_remark_text').val(currentRemark);
        $('#remarkModal').modal('show');
    }

    // Save Remark via AJAX
    function saveRemark(e) {
        if (e && e.preventDefault) e.preventDefault();
        var tokenId = $('#modal_token_id').val();
        var remarkText = $('#modal_remark_text').val();
        var btn = $('#btnSaveRemark');

        if (!tokenId) {
            alert('Communication Token ID is missing.');
            return false;
        }

        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i>Saving...');

        $.ajax({
            type: 'POST',
            url: "{{ url('all-mail-reverts/update-remark') }}",
            dataType: 'json',
            data: {
                _token: "{{ csrf_token() }}",
                token_id: tokenId,
                remark: remarkText
            },
            success: function(res) {
                btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i>Save Remark');
                if (res && res.status) {
                    $('#remarkModal').modal('hide');
                    
                    // Update Remark Box in UI
                    if (res.remark && res.remark.trim() !== '') {
                        $('#remark-text-' + tokenId).text(res.remark);
                        $('#remark-date-' + tokenId).text(res.remark_date);
                        if (res.remark_by) {
                            $('#remark-by-' + tokenId).text('• Added by ' + res.remark_by);
                        }
                        $('#remark-box-' + tokenId).slideDown();

                        // Update top right action button
                        $('#btn-remark-text-' + tokenId).text('Edit Remark');
                        $('#btn-remark-icon-' + tokenId).attr('class', 'fa fa-pencil me-1');
                    } else {
                        $('#remark-text-' + tokenId).text('');
                        $('#remark-box-' + tokenId).slideUp();

                        // Update top right action button
                        $('#btn-remark-text-' + tokenId).text('Add Remark');
                        $('#btn-remark-icon-' + tokenId).attr('class', 'fa fa-commenting-o me-1');
                    }

                    if (typeof toastr !== 'undefined') {
                        toastr.success(res.message || 'Remark saved successfully!');
                    }
                } else {
                    var msg = (res && res.message) ? res.message : 'Error updating remark.';
                    if (typeof toastr !== 'undefined') {
                        toastr.error(msg);
                    } else {
                        alert(msg);
                    }
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i>Save Remark');
                var err = xhr.responseJSON ? (xhr.responseJSON.message || 'Error saving remark.') : 'An error occurred while saving remark. Please try again.';
                if (typeof toastr !== 'undefined') {
                    toastr.error(err);
                } else {
                    alert(err);
                }
            }
        });
        return false;
    }
</script>
@endsection
