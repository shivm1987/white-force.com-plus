@extends('master.master')
@section('title', 'Joined Candidates Registration Code (Offrole)')
@section('content')

    <style>
        .metric-card-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #fff;
            height: 100%;
            min-height: 110px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px;
            z-index: 1;
        }

        .metric-card-wrapper::after {
            content: '';
            position: absolute;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            top: -35px;
            right: -35px;
            z-index: -1;
            transition: all 0.3s ease;
        }

        .metric-card-wrapper:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.12);
        }

        .metric-card-wrapper:hover::after {
            transform: scale(1.12);
        }

        .bg-total-joined {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }

        .bg-code-added {
            background: linear-gradient(135deg, #10b981, #047857);
        }

        .bg-code-pending {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .metric-card-title {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            opacity: 0.92;
        }

        .metric-card-value {
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
            margin-top: 6px;
        }

        .metric-card-icon {
            position: absolute;
            bottom: 16px;
            right: 18px;
            font-size: 32px;
            opacity: 0.25;
        }

        .filter-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            padding: 22px;
            margin-bottom: 24px;
        }

        .table-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            padding: 22px;
            margin-bottom: 30px;
        }

        .form-control-custom {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 13.5px;
            font-weight: 500;
            color: #334155;
            height: auto;
        }

        .form-control-custom:focus {
            background-color: #fff;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        .custom-table thead th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 2px solid #e2e8f0;
            padding: 14px 16px;
            white-space: nowrap;
            vertical-align: middle;
        }

        .custom-table tbody td {
            vertical-align: middle;
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
            font-size: 13.5px;
        }

        .custom-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .reg-code-input {
            border: 1.5px solid #cbd5e1;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.25s ease;
            font-family: inherit;
        }

        .reg-code-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .reg-code-input.save-success {
            border-color: #10b981 !important;
            background-color: #ecfdf5 !important;
        }

        .btn-submit-code {
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 0 8px 8px 0;
            transition: all 0.2s ease;
        }

        .candidate-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #4338ca;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .badge-stage-joined {
            background: #dcfce7;
            color: #15803d;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-code-added {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-code-pending {
            background: #fef3c7;
            color: #b45309;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-locked {
            background: #fee2e2;
            color: #b91c1c;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-unlocked {
            background: #dcfce7;
            color: #166534;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .policy-alert {
            background: linear-gradient(135deg, #eff6ff, #f0fdf4);
            border-left: 5px solid #3b82f6;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 22px;
            font-size: 13px;
            color: #1e293b;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        }
    </style>

    <div class="content-body">
        <div class="container-fluid">
            <!-- Header Section -->
            <div class="row page-titles mx-0 mb-3 align-items-center">
                <div class="col-sm-7 p-md-0">
                    <div class="welcome-text">
                        <h4 class="font-w700 text-dark mb-1">
                            <i class="fa fa-id-card-o text-primary mr-2"></i> Joined Candidates Registration Code
                            <span class="badge badge-warning text-dark ml-2" style="font-size: 12px; border-radius: 12px;">Offrole Only</span>
                        </h4>
                        <p class="mb-0 text-muted" style="font-size: 13.5px;">
                            Offrole joined candidates list (from 1 October onwards) with payroll onboarding registration code
                        </p>
                    </div>
                </div>
                <div class="col-sm-5 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    <a href="{{ route('joined.candidate.export', request()->all()) }}"
                        class="btn btn-outline-success btn-rounded px-3 py-2 font-w600"
                        title="Export current view to Excel">
                        <i class="fa fa-file-excel-o mr-1"></i> Export Excel
                    </a>
                </div>
            </div>

            <!-- Locking Policy Notice -->
            <div class="policy-alert d-flex align-items-center">
                <div class="mr-3 text-primary" style="font-size: 24px;">
                    <i class="fa fa-info-circle"></i>
                </div>
                <div>
                    <b>Registration Code Lock Policy:</b> Any recruiter/user can add or update the registration code within <b>3 days</b> of the candidate's joining date. After 3 days, the candidate is automatically <b>Locked 🔒</b>. A <code>General Manager</code> can unlock the candidate up to <b>5 days</b> after locking, while an <code>Admin</code> can unlock at <b>any time</b>.
                </div>
            </div>

            <!-- Metric Summary Cards -->
            <div class="row mb-4">
                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-total-joined">
                        <div class="metric-card-title">Total Joined Candidates</div>
                        <div class="metric-card-value">{{ number_format($totalJoined) }}</div>
                        <i class="fa fa-users metric-card-icon"></i>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-code-added">
                        <div class="metric-card-title">Registration Code Added</div>
                        <div class="metric-card-value">{{ number_format($codeAddedCount) }}</div>
                        <i class="fa fa-check-circle metric-card-icon"></i>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-code-pending">
                        <div class="metric-card-title">Registration Code Pending</div>
                        <div class="metric-card-value">{{ number_format($codePendingCount) }}</div>
                        <i class="fa fa-clock-o metric-card-icon"></i>
                    </div>
                </div>
            </div>

            <!-- Filter Card -->
            <div class="filter-card">
                <form method="GET" action="{{ route('joined.candidate.registration') }}" id="filterForm">
                    <div class="row align-items-end">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Select Parent</label>
                            <select name="parent_id" id="parent_id" class="form-control form-control-custom"
                                onchange="getChildRecruiters(this.value)">
                                <option value="">-- All Parents --</option>
                                @foreach ($allParents as $role => $users)
                                    @if (count($users))
                                        <optgroup label="{{ $role }}">
                                            @foreach ($users as $id => $user)
                                                <option value="{{ $id }}"
                                                    {{ request('parent_id') == $id ? 'selected' : '' }}>{{ $user }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Select Child (Recruiter)</label>
                            <select name="child_id" id="child_id" class="form-control form-control-custom">
                                <option value="0">All Recruiters</option>
                                @if (!empty($dropdownChildren))
                                    @foreach ($dropdownChildren as $child)
                                        <option value="{{ $child->id }}"
                                            {{ request('child_id') == $child->id ? 'selected' : '' }}>{{ $child->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">From Date</label>
                            <input type="date" name="from_date" id="from_date" value="{{ $fromDate }}"
                                class="form-control form-control-custom">
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">To Date</label>
                            <input type="date" name="to_date" id="to_date" value="{{ $toDate }}"
                                class="form-control form-control-custom">
                        </div>
                    </div>
                    <div class="row align-items-end mt-1">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Code Status</label>
                            <select name="code_status" class="form-control form-control-custom">
                                <option value="all" {{ request('code_status') == 'all' ? 'selected' : '' }}>All Statuses</option>
                                <option value="added" {{ request('code_status') == 'added' ? 'selected' : '' }}>Code Added Only</option>
                                <option value="pending" {{ request('code_status') == 'pending' ? 'selected' : '' }}>Code Pending Only</option>
                            </select>
                        </div>
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Search Candidate / Position / Code</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search candidate, mobile, position, registration code..."
                                class="form-control form-control-custom">
                        </div>
                        <div class="col-md-5 col-12 mb-3 d-flex justify-content-end align-items-center" style="gap: 8px;">
                            <button type="submit" class="btn btn-primary btn-rounded px-4 font-w600">
                                <i class="fa fa-filter mr-1"></i> Apply Filter
                            </button>
                            <a href="{{ route('joined.candidate.registration') }}"
                                class="btn btn-light btn-rounded px-4 font-w600">
                                <i class="fa fa-refresh mr-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="table-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="font-w700 text-dark mb-0">
                        Offrole Joined Candidates List
                        <span class="badge badge-primary ml-2" style="border-radius: 20px; font-size: 12px;">
                            {{ $candidates->total() }} Candidates
                        </span>
                    </h5>
                    <div class="text-muted font-w500" style="font-size: 13px;">
                        Showing {{ $candidates->firstItem() ?? 0 }} - {{ $candidates->lastItem() ?? 0 }} of {{ $candidates->total() }}
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table custom-table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50px;">S.No</th>
                                <th>Candidate Details</th>
                                <th>Contact Number</th>
                                <th>Position & Location</th>
                                <th>Recruiter (Created By)</th>
                                <th>Stage</th>
                                <th>Joined Date</th>
                                <th style="min-width: 320px;">Registration Code & Lock Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($candidates as $key => $candidate)
                                @php
                                    $cName = $candidate->candidate->name ?? 'N/A';
                                    $cMobile = $candidate->candidate->mobile ?? 'N/A';
                                    $cEmail = $candidate->candidate->email ?? '';
                                    $pName = $candidate->position->position_name ?? 'N/A';
                                    $location = $candidate->position->city ?? $candidate->position->locations ?? $candidate->candidate->city ?? $candidate->candidate->current_location ?? 'N/A';
                                    $recruiterName = $candidate->pco->name ?? 'N/A';
                                    $managerName = $candidate->pco->realparent->name ?? '';
                                    $joiningDate = $candidate->joining_date 
                                        ? \Carbon\Carbon::parse($candidate->joining_date)->format('d M, Y') 
                                        : ($candidate->created_at ? $candidate->created_at->format('d M, Y') : 'N/A');
                                    $regCode = $candidate->registration_code ?? '';
                                    $initials = strtoupper(substr($cName, 0, 1));
                                    $lockInfo = $candidate->getRegistrationLockInfo();
                                    $isLocked = $lockInfo['is_locked'];
                                    $canSubmit = $lockInfo['can_submit'];
                                    $canUnlock = $lockInfo['can_unlock'];
                                @endphp
                                <tr id="row_pipeline_{{ $candidate->id }}">
                                    <td class="font-w600 text-center">{{ $candidates->firstItem() + $key }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="candidate-avatar">
                                                {{ $initials ?: 'C' }}
                                            </div>
                                            <div>
                                                <div class="font-w700 text-dark" style="font-size: 14px;">
                                                    {{ $cName }}
                                                </div>
                                                @if(!empty($cEmail))
                                                    <small class="text-muted">{{ $cEmail }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-w600 text-dark">
                                            <i class="fa fa-phone text-primary mr-1"></i> {{ $cMobile }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-w700 text-dark">{{ $pName }}</div>
                                        <div class="text-muted font-w500" style="font-size: 12px;">
                                            <i class="fa fa-map-marker text-danger mr-1"></i> {{ $location }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="font-w600 text-dark">{{ $recruiterName }}</div>
                                        @if(!empty($managerName))
                                            <small class="text-muted">Lead: {{ $managerName }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge-stage-joined">
                                            <i class="fa fa-check-circle"></i> Joined
                                        </span>
                                    </td>
                                    <td>
                                        <div class="font-w600 text-dark">
                                            <i class="fa fa-calendar-check-o text-success mr-1"></i> {{ $joiningDate }}
                                        </div>
                                    </td>
                                    <td>
                                        <div id="code_action_box_{{ $candidate->id }}">
                                            @if($canSubmit)
                                                {{-- Editable Input Form --}}
                                                <div class="input-group input-group-sm" style="max-width: 300px;">
                                                    <input type="text" 
                                                        id="reg_code_{{ $candidate->id }}" 
                                                        class="form-control reg-code-input text-uppercase font-w600" 
                                                        value="{{ $regCode }}" 
                                                        placeholder="e.g. HS-WFVC-120281"
                                                        style="border-radius: 8px 0 0 8px; font-size: 13px;"
                                                        onkeypress="handleKeyPress(event, {{ $candidate->id }})"
                                                    >
                                                    <button type="button" 
                                                        id="btn_save_{{ $candidate->id }}" 
                                                        class="btn btn-primary btn-submit-code" 
                                                        onclick="submitRegistrationCode({{ $candidate->id }})">
                                                        <i class="fa fa-paper-plane mr-1"></i> {{ !empty($regCode) ? 'Update' : 'Submit' }}
                                                    </button>
                                                </div>
                                            @else
                                                {{-- Locked State Form --}}
                                                <div class="input-group input-group-sm" style="max-width: 300px;">
                                                    <input type="text" 
                                                        id="reg_code_{{ $candidate->id }}" 
                                                        class="form-control reg-code-input text-uppercase bg-light" 
                                                        value="{{ $regCode }}" 
                                                        placeholder="🔒 Locked"
                                                        disabled
                                                        style="border-radius: 8px 0 0 8px; font-size: 13px; color: #64748b;"
                                                    >
                                                    @if($canUnlock)
                                                        <button type="button" 
                                                            id="btn_unlock_{{ $candidate->id }}" 
                                                            class="btn btn-warning font-w700 text-dark btn-sm" 
                                                            style="border-radius: 0 8px 8px 0;"
                                                            onclick="unlockCandidate({{ $candidate->id }})"
                                                            title="Click to unlock this candidate">
                                                            <i class="fa fa-unlock-alt mr-1"></i> Unlock
                                                        </button>
                                                    @else
                                                        <button type="button" 
                                                            class="btn btn-secondary btn-sm" 
                                                            disabled 
                                                            style="border-radius: 0 8px 8px 0;"
                                                            title="Locked">
                                                            <i class="fa fa-lock"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Status & Lock Badges --}}
                                        <div class="mt-1 d-flex flex-wrap align-items-center gap-1" id="status_container_{{ $candidate->id }}" style="gap: 5px;">
                                            @if(!empty($regCode))
                                                <span class="badge-code-added" id="badge_{{ $candidate->id }}">
                                                    <i class="fa fa-check"></i> Added: <b>{{ $regCode }}</b>
                                                </span>
                                            @else
                                                <span class="badge-code-pending" id="badge_{{ $candidate->id }}">
                                                    <i class="fa fa-clock-o"></i> Pending
                                                </span>
                                            @endif

                                            @if($lockInfo['is_unlocked'])
                                                <span class="badge-unlocked" id="lock_badge_{{ $candidate->id }}" title="{{ $lockInfo['message'] }}">
                                                    <i class="fa fa-unlock"></i> Unlocked
                                                </span>
                                            @elseif($isLocked)
                                                <span class="badge-locked" id="lock_badge_{{ $candidate->id }}" title="{{ $lockInfo['message'] }}">
                                                    <i class="fa fa-lock"></i> Locked
                                                </span>
                                            @else
                                                <small class="text-success font-w600" id="lock_badge_{{ $candidate->id }}" style="font-size: 11px;">
                                                    <i class="fa fa-hourglass-start"></i> {{ $lockInfo['days_left'] }}d left
                                                </small>
                                            @endif
                                        </div>
                                        <small class="text-muted d-block mt-1 font-w500" id="lock_hint_{{ $candidate->id }}" style="font-size: 11px; line-height: 1.2;">
                                            {{ $lockInfo['message'] }}
                                        </small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="py-4">
                                            <i class="fa fa-user-times text-muted mb-3" style="font-size: 48px; opacity: 0.4;"></i>
                                            <h5 class="text-muted font-w600">No Offrole Joined Candidates Found</h5>
                                            <p class="text-muted mb-0" style="font-size: 13px;">
                                                Try adjusting the date range, hierarchy filter, or search keywords.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($candidates->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <div class="text-muted" style="font-size: 13px;">
                            Showing {{ $candidates->firstItem() }} to {{ $candidates->lastItem() }} of {{ $candidates->total() }} records
                        </div>
                        <div>
                            {{ $candidates->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Scripts Section -->
    <script>
        // Hierarchy Parent-Child AJAX
        function getChildRecruiters(id) {
            if (!id) {
                $('#child_id').html('<option value="0">All Recruiters</option>');
                return;
            }
            $.ajax({
                type: 'POST',
                url: "{{ url('reports/get-user-child') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    parent_id: id,
                },
                success: function(response) {
                    $('#child_id').html(response);
                },
                error: function() {
                    $('#child_id').html('<option value="0">All Recruiters</option>');
                }
            });
        }

        // Handle Enter Key inside Registration Code Input
        function handleKeyPress(e, pipelineId) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                e.preventDefault();
                submitRegistrationCode(pipelineId);
            }
        }

        // Save / Submit Registration Code via AJAX
        function submitRegistrationCode(pipelineId) {
            const inputField = $(`#reg_code_${pipelineId}`);
            const saveBtn = $(`#btn_save_${pipelineId}`);
            const badgeContainer = $(`#status_container_${pipelineId}`);
            const codeVal = inputField.val().trim().toUpperCase();

            if (!codeVal) {
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Please enter a valid Registration Code (e.g. HS-WFVC-120281)');
                } else {
                    alert('Please enter a valid Registration Code (e.g. HS-WFVC-120281)');
                }
                inputField.focus();
                return;
            }

            // Disable button & show spinner
            const originalBtnHtml = saveBtn.html();
            saveBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

            $.ajax({
                type: 'POST',
                url: "{{ route('joined.candidate.save_code') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    pipeline_id: pipelineId,
                    registration_code: codeVal
                },
                dataType: 'json',
                success: function(response) {
                    saveBtn.prop('disabled', false).html('<i class="fa fa-paper-plane mr-1"></i> Update');

                    if (response.status) {
                        // Visual success highlight on input
                        inputField.addClass('save-success');
                        setTimeout(function() {
                            inputField.removeClass('save-success');
                        }, 2500);

                        // Update status badge
                        $(`#badge_${pipelineId}`).replaceWith(`
                            <span class="badge-code-added" id="badge_${pipelineId}">
                                <i class="fa fa-check"></i> Added: <b>${response.registration_code}</b>
                            </span>
                        `);

                        // Toastr Notification
                        if (typeof toastr !== 'undefined') {
                            toastr.success(`Registration code "${response.registration_code}" saved successfully for ${response.candidate_name}!`);
                        } else if (typeof successMsg === 'function') {
                            successMsg(`Registration code saved successfully for ${response.candidate_name}!`);
                        }
                    } else {
                        if (typeof toastr !== 'undefined') {
                            toastr.error(response.message || 'Failed to save registration code.');
                        } else {
                            alert(response.message || 'Failed to save registration code.');
                        }
                    }
                },
                error: function(xhr) {
                    saveBtn.prop('disabled', false).html(originalBtnHtml);
                    let err = 'An error occurred while saving the registration code.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        err = xhr.responseJSON.message;
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.error(err);
                    } else if (typeof errorMsg === 'function') {
                        errorMsg(err);
                    } else {
                        alert(err);
                    }
                }
            });
        }

        // Unlock Candidate via AJAX (GM & Admin Only)
        function unlockCandidate(pipelineId) {
            const unlockBtn = $(`#btn_unlock_${pipelineId}`);
            const originalBtnHtml = unlockBtn.html();

            if (!confirm('Are you sure you want to UNLOCK this candidate for registration code entry?')) {
                return;
            }

            unlockBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Unlocking...');

            $.ajax({
                type: 'POST',
                url: "{{ route('joined.candidate.unlock') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    pipeline_id: pipelineId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status) {
                        // Dynamically render the editable input group
                        const currentVal = $(`#reg_code_${pipelineId}`).val() || '';
                        $(`#code_action_box_${pipelineId}`).html(`
                            <div class="input-group input-group-sm" style="max-width: 300px;">
                                <input type="text" 
                                    id="reg_code_${pipelineId}" 
                                    class="form-control reg-code-input text-uppercase font-w600 save-success" 
                                    value="${currentVal}" 
                                    placeholder="e.g. HS-WFVC-120281"
                                    style="border-radius: 8px 0 0 8px; font-size: 13px;"
                                    onkeypress="handleKeyPress(event, ${pipelineId})"
                                >
                                <button type="button" 
                                    id="btn_save_${pipelineId}" 
                                    class="btn btn-primary btn-submit-code" 
                                    onclick="submitRegistrationCode(${pipelineId})">
                                    <i class="fa fa-paper-plane mr-1"></i> ${currentVal ? 'Update' : 'Submit'}
                                </button>
                            </div>
                        `);

                        // Update lock badge
                        $(`#lock_badge_${pipelineId}`).replaceWith(`
                            <span class="badge-unlocked" id="lock_badge_${pipelineId}">
                                <i class="fa fa-unlock"></i> Unlocked
                            </span>
                        `);

                        // Update hint
                        $(`#lock_hint_${pipelineId}`).html(`Unlocked by ${response.unlocked_by} on ${response.unlocked_at}`);

                        // Focus input
                        $(`#reg_code_${pipelineId}`).focus();

                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message);
                        } else {
                            alert(response.message);
                        }
                    } else {
                        unlockBtn.prop('disabled', false).html(originalBtnHtml);
                        if (typeof toastr !== 'undefined') {
                            toastr.error(response.message || 'Failed to unlock candidate.');
                        } else {
                            alert(response.message || 'Failed to unlock candidate.');
                        }
                    }
                },
                error: function(xhr) {
                    unlockBtn.prop('disabled', false).html(originalBtnHtml);
                    let err = 'An error occurred while unlocking.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        err = xhr.responseJSON.message;
                    }
                    if (typeof toastr !== 'undefined') {
                        toastr.error(err);
                    } else {
                        alert(err);
                    }
                }
            });
        }
    </script>
@endsection
