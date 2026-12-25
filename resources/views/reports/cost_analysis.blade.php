@extends('master.master')
@section('title', 'WIRA AI Calling - Admin Master Cost Analysis')
@section('content')

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        --card-bg: rgba(255, 255, 255, 0.95);
        --glass-border: 1px solid rgba(226, 232, 240, 0.8);
        --shadow-subtle: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
        --radius-lg: 16px;
    }

    .cost-dashboard-container {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    .executive-header {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 60%, #4338ca 100%);
        border-radius: var(--radius-lg);
        padding: 28px 32px;
        color: #ffffff;
        box-shadow: 0 20px 25px -5px rgba(49, 46, 129, 0.25);
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .executive-header::after {
        content: '';
        position: absolute;
        right: -50px;
        top: -50px;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .kpi-card-v2 {
        background: var(--card-bg);
        border: var(--glass-border);
        border-radius: var(--radius-lg);
        padding: 20px 24px;
        box-shadow: var(--shadow-subtle);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
    }

    .kpi-card-v2:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08);
    }

    .kpi-card-v2 .badge-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 14px;
    }

    .bg-spent { background: #eff6ff; color: #2563eb; }
    .bg-calls { background: #f0fdf4; color: #16a34a; }
    .bg-duration { background: #faf5ff; color: #9333ea; }
    .bg-avg-call { background: #fff7ed; color: #ea580c; }
    .bg-avg-min { background: #f0fdfa; color: #0d9488; }
    .bg-rate { background: #fef2f2; color: #dc2626; }

    .kpi-val {
        font-size: 26px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
    }

    .kpi-lbl {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 4px;
    }

    .filter-card {
        background: var(--card-bg);
        border: var(--glass-border);
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-subtle);
        margin-bottom: 24px;
    }

    .custom-tab-nav {
        border-bottom: 2px solid #e2e8f0;
        gap: 12px;
    }

    .custom-tab-nav .nav-link {
        border: none;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 14px;
        color: #64748b;
        border-radius: 10px 10px 0 0;
        transition: all 0.2s;
    }

    .custom-tab-nav .nav-link.active {
        color: #4f46e5;
        background: #ffffff;
        border-bottom: 3px solid #4f46e5;
    }

    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-modern th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 14px 16px;
        border-bottom: 2px solid #e2e8f0;
    }

    .table-modern td {
        padding: 14px 16px;
        font-size: 14px;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .table-modern tbody tr:hover {
        background-color: #f8fafc;
    }

    .currency-tag {
        font-weight: 700;
        color: #059669;
    }
</style>

<div class="content-body cost-dashboard-container">
    <div class="container-fluid">

        <!-- Executive Header -->
        <div class="executive-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-warning text-dark font-w600 px-3 py-1 mb-2" style="border-radius: 20px; font-size: 11px; text-transform: uppercase;">
                    <i class="fa fa-shield-alt me-1"></i> Admin Privilege Required
                </span>
                <h2 class="text-white font-w700 mb-1" style="font-size: 26px;">WIRA AI Voice Calling — Master Cost Analysis</h2>
                <p class="text-white-50 mb-0 fs-14">Financial audits, recruiter consumption benchmarks, and campaign expenditure ledgers</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('wira.ai.reports') }}" class="btn btn-light btn-sm font-w600 text-dark px-3 py-2" style="border-radius: 10px;">
                    <i class="fa fa-arrow-left me-1"></i> Back to Call Reports
                </a>
                <button onclick="window.print()" class="btn btn-outline-light btn-sm font-w600 px-3 py-2" style="border-radius: 10px;">
                    <i class="fa fa-print me-1"></i> Export / Print
                </button>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="filter-card">
            <form action="{{ route('wira.ai.cost_analysis') }}" method="GET">
                <div class="row align-items-end g-3">
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <label class="form-label font-w600 fs-12 text-secondary mb-1">Start Date</label>
                        <input type="date" name="start_date" class="form-control modern-input" value="{{ $startDate }}">
                    </div>
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <label class="form-label font-w600 fs-12 text-secondary mb-1">End Date</label>
                        <input type="date" name="end_date" class="form-control modern-input" value="{{ $endDate }}">
                    </div>
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <label class="form-label font-w600 fs-12 text-secondary mb-1">Recruiter</label>
                        <select name="user_id" class="form-control modern-input">
                            <option value="">All Recruiters</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <label class="form-label font-w600 fs-12 text-secondary mb-1">Job Position</label>
                        <select name="position_id" class="form-control modern-input">
                            <option value="">All Positions</option>
                            @foreach ($positions as $pos)
                                <option value="{{ $pos->id }}" {{ request('position_id') == $pos->id ? 'selected' : '' }}>
                                    {{ $pos->position_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4 col-sm-6">
                        <label class="form-label font-w600 fs-12 text-secondary mb-1">Category</label>
                        <select name="software_category" class="form-control modern-input">
                            <option value="">All Categories</option>
                            <option value="onrole" {{ request('software_category') == 'onrole' ? 'selected' : '' }}>Onrole</option>
                            <option value="offrole" {{ request('software_category') == 'offrole' ? 'selected' : '' }}>Offrole</option>
                        </select>
                    </div>
                    <div class="col-xl-2 col-md-4 col-sm-6 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 font-w600 py-2" style="border-radius: 10px;">
                            <i class="fa fa-filter me-1"></i> Apply
                        </button>
                        <a href="{{ route('wira.ai.cost_analysis') }}" class="btn btn-secondary py-2" style="border-radius: 10px;" title="Reset Filters">
                            <i class="fa fa-sync-alt"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- 6 KPI Grid Cards -->
        <div class="kpi-grid">
            <div class="kpi-card-v2">
                <div class="badge-icon bg-spent"><i class="fa fa-indian-rupee-sign"></i></div>
                <div class="kpi-val text-success">₹{{ number_format($metrics['total_spent'], 2) }}</div>
                <div class="fs-12 text-muted mt-1 font-w600"><i class="fa fa-dollar-sign"></i> ${{ number_format($metrics['total_spent_usd'], 2) }} USD</div>
                <div class="kpi-lbl mt-2">Total Expenditure (INR / USD)</div>
            </div>
            <div class="kpi-card-v2">
                <div class="badge-icon bg-calls"><i class="fa fa-phone-volume"></i></div>
                <div class="kpi-val">{{ number_format($metrics['total_calls']) }}</div>
                <div class="fs-12 text-muted mt-1 font-w600">Outbound Calls</div>
                <div class="kpi-lbl mt-2">Total Outbound Calls</div>
            </div>
            <div class="kpi-card-v2">
                <div class="badge-icon bg-rate"><i class="fa fa-check-double"></i></div>
                <div class="kpi-val text-primary">{{ number_format($metrics['completed_calls']) }} <small class="fs-14 text-muted">({{ $metrics['answer_rate'] }}%)</small></div>
                <div class="fs-12 text-muted mt-1 font-w600">Candidate Answered Rate</div>
                <div class="kpi-lbl mt-2">Calls Answered</div>
            </div>
            <div class="kpi-card-v2">
                <div class="badge-icon bg-duration"><i class="fa fa-clock"></i></div>
                <div class="kpi-val">{{ $metrics['formatted_duration'] }}</div>
                <div class="fs-12 text-muted mt-1 font-w600">Conversation Spoken Time</div>
                <div class="kpi-lbl mt-2">Total Spoken Duration</div>
            </div>
            <div class="kpi-card-v2">
                <div class="badge-icon bg-avg-call"><i class="fa fa-calculator"></i></div>
                <div class="kpi-val">₹{{ number_format($metrics['avg_cost_per_call'], 2) }}</div>
                <div class="fs-12 text-muted mt-1 font-w600"><i class="fa fa-dollar-sign"></i> ${{ number_format($metrics['avg_cost_per_call_usd'], 3) }} USD</div>
                <div class="kpi-lbl mt-2">Avg Cost / Outbound Call</div>
            </div>
            <div class="kpi-card-v2">
                <div class="badge-icon bg-avg-min"><i class="fa fa-stopwatch"></i></div>
                <div class="kpi-val">₹{{ number_format($metrics['avg_cost_per_min'], 2) }}</div>
                <div class="fs-12 text-muted mt-1 font-w600">Per Spoken Minute</div>
                <div class="kpi-lbl mt-2">Avg Cost / Spoken Min</div>
            </div>
        </div>

        <!-- Tabs Navigation for Breakdown Tables -->
        <div class="card border-0 shadow-sm" style="border-radius: var(--radius-lg); background: #ffffff;">
            <div class="card-header bg-white border-bottom p-3">
                <ul class="nav nav-tabs custom-tab-nav border-0" id="costAnalysisTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="tab-recruiter-tab" data-bs-toggle="tab" data-bs-target="#tab-recruiter" type="button">
                            <i class="fa fa-users me-2"></i>Recruiter Expenditure
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="tab-position-tab" data-bs-toggle="tab" data-bs-target="#tab-position" type="button">
                            <i class="fa fa-briefcase me-2"></i>Position & Client Spend
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="tab-daily-tab" data-bs-toggle="tab" data-bs-target="#tab-daily" type="button">
                            <i class="fa fa-calendar-day me-2"></i>Daily Spend Trend
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="tab-ledger-tab" data-bs-toggle="tab" data-bs-target="#tab-ledger" type="button">
                            <i class="fa fa-list-check me-2"></i>Master Call Cost Ledger
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4">
                <div class="tab-content" id="costAnalysisTabContent">

                    <!-- TAB 1: RECRUITER BREAKDOWN -->
                    <div class="tab-pane fade show active" id="tab-recruiter" role="tabpanel">
                        <h5 class="font-w700 text-dark mb-3"><i class="fa fa-users text-primary me-2"></i>Expenditure & Consumption Breakdown By Recruiter</h5>
                        <div class="table-responsive">
                            <table class="table table-modern align-middle text-center">
                                <thead>
                                    <tr>
                                        <th class="text-start">Recruiter Name</th>
                                        <th>Total Calls Initiated</th>
                                        <th>Answered Calls</th>
                                        <th>Answer Rate</th>
                                        <th>Total Duration (Mins)</th>
                                        <th>Total Spent (₹)</th>
                                        <th>Avg Cost / Call</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recruiterBreakdown as $rec)
                                        @php
                                            $uName = $rec->user->name ?? 'Unknown Recruiter (ID: ' . $rec->user_id . ')';
                                            $ansPct = $rec->total_calls > 0 ? round(($rec->completed_calls / $rec->total_calls) * 100, 1) : 0;
                                            $mins = round($rec->total_duration_secs / 60, 1);
                                            $avgCst = $rec->total_calls > 0 ? ($rec->total_spent / $rec->total_calls) : 0;
                                        @endphp
                                        <tr>
                                            <td class="text-start font-w600 text-dark">
                                                <i class="fa fa-user-circle text-secondary me-2"></i>{{ $uName }}
                                            </td>
                                            <td class="font-w600">{{ number_format($rec->total_calls) }}</td>
                                            <td><span class="badge bg-success light font-w600">{{ number_format($rec->completed_calls) }}</span></td>
                                            <td><span class="badge bg-primary light font-w600">{{ $ansPct }}%</span></td>
                                            <td>{{ $mins }} min</td>
                                            <td class="currency-tag">₹{{ number_format($rec->total_spent, 2) }}</td>
                                            <td class="text-muted">₹{{ number_format($avgCst, 3) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-muted py-4">No recruiter call logs found for selected period.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: POSITION & CLIENT BREAKDOWN -->
                    <div class="tab-pane fade" id="tab-position" role="tabpanel">
                        <h5 class="font-w700 text-dark mb-3"><i class="fa fa-briefcase text-primary me-2"></i>Expenditure By Job Position & Client</h5>
                        <div class="table-responsive">
                            <table class="table table-modern align-middle text-center">
                                <thead>
                                    <tr>
                                        <th class="text-start">Job Position Title</th>
                                        <th>Company / Client Name</th>
                                        <th>Total Calls</th>
                                        <th>Answered Calls</th>
                                        <th>Total Duration</th>
                                        <th>Total Spent (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($positionBreakdown as $pos)
                                        @php
                                            $mins = round($pos->total_duration_secs / 60, 1);
                                        @endphp
                                        <tr>
                                            <td class="text-start font-w600 text-dark">
                                                {{ $pos->job_title ?? ($pos->position->position_name ?? 'N/A') }}
                                            </td>
                                            <td class="text-muted font-w500">
                                                <i class="fa fa-building me-1 text-secondary"></i>{{ $pos->company_name ?? ($pos->position->findClientGet->name ?? 'White Force') }}
                                            </td>
                                            <td class="font-w600">{{ number_format($pos->total_calls) }}</td>
                                            <td><span class="badge bg-success light font-w600">{{ number_format($pos->completed_calls) }}</span></td>
                                            <td>{{ $mins }} min</td>
                                            <td class="currency-tag">₹{{ number_format($pos->total_spent, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-muted py-4">No position breakdown found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 3: DAILY SPEND TREND -->
                    <div class="tab-pane fade" id="tab-daily" role="tabpanel">
                        <h5 class="font-w700 text-dark mb-3"><i class="fa fa-calendar-day text-primary me-2"></i>Day-Wise AI Call Spend Log</h5>
                        <div class="table-responsive">
                            <table class="table table-modern align-middle text-center">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Total Calls Initiated</th>
                                        <th>Answered Calls</th>
                                        <th>Spoken Duration (Mins)</th>
                                        <th>Daily Expenditure (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($dailyTrend as $day)
                                        @php
                                            $mins = round($day->total_duration_secs / 60, 1);
                                        @endphp
                                        <tr>
                                            <td class="font-w600 text-dark"><i class="fa fa-calendar-alt text-primary me-2"></i>{{ date('d M Y (D)', strtotime($day->call_date)) }}</td>
                                            <td class="font-w600">{{ number_format($day->total_calls) }}</td>
                                            <td><span class="badge bg-success light font-w600">{{ number_format($day->completed_calls) }}</span></td>
                                            <td>{{ $mins }} min</td>
                                            <td class="currency-tag">₹{{ number_format($day->total_spent, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-muted py-4">No daily data available.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 4: MASTER CALL COST LEDGER -->
                    <div class="tab-pane fade" id="tab-ledger" role="tabpanel">
                        <h5 class="font-w700 text-dark mb-3"><i class="fa fa-list-check text-primary me-2"></i>Individual Call Cost Log Ledger</h5>
                        <div class="table-responsive">
                            <table class="table table-modern align-middle text-center">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Call Timing</th>
                                        <th>Recruiter</th>
                                        <th>Candidate / Phone</th>
                                        <th>Position</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>AI Score</th>
                                        <th>Call Cost (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($callLogs as $idx => $log)
                                        @php
                                            $candName = $log->candidate->name ?? ($log->callingSheet ? $log->callingSheet->candidate_name : 'Candidate');
                                            $durMins = floor(($log->duration ?? 0) / 60);
                                            $durSecs = ($log->duration ?? 0) % 60;
                                            $formattedDur = ($durMins > 0 ? "{$durMins}m " : "") . "{$durSecs}s";
                                        @endphp
                                        <tr>
                                            <td>{{ $callLogs->firstItem() + $idx }}</td>
                                            <td class="text-muted fs-13">{{ date('d M Y, h:i A', strtotime($log->created_at)) }}</td>
                                            <td class="font-w500 text-dark">{{ $log->user->name ?? 'System' }}</td>
                                            <td class="text-start">
                                                <strong class="d-block text-dark">{{ $candName }}</strong>
                                                <span class="text-muted fs-12">{{ $log->phone_number }}</span>
                                            </td>
                                            <td class="font-w500">{{ $log->job_title ?? ($log->position->position_name ?? 'N/A') }}</td>
                                            <td>{{ $formattedDur }}</td>
                                            <td>
                                                @if ($log->status === 'completed')
                                                    <span class="badge bg-success light font-w600">Completed</span>
                                                @elseif ($log->status === 'no_answer')
                                                    <span class="badge bg-secondary light font-w600">No Answer</span>
                                                @elseif ($log->status === 'failed')
                                                    <span class="badge bg-danger light font-w600">Failed</span>
                                                @else
                                                    <span class="badge bg-warning light text-dark font-w600">{{ ucfirst($log->status) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($log->score !== null)
                                                    <span class="font-w700 text-primary">{{ $log->score }}%</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="currency-tag">
                                                <strong class="text-success">₹{{ number_format($log->cost_inr ?? 0, 2) }}</strong>
                                                <span class="d-block text-muted" style="font-size: 11px;">(${{ number_format($log->cost_usd ?? 0, 3) }})</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-muted py-4">No individual call history logs found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="text-muted fs-13">Showing {{ $callLogs->firstItem() ?? 0 }} to {{ $callLogs->lastItem() ?? 0 }} of {{ $callLogs->total() }} records</span>
                            <div>
                                {{ $callLogs->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection
