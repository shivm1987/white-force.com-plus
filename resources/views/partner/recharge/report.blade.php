@extends('partner_master.master')
@section('content')
    <div id="rrReport" class="recharge-report-page" style="margin-top: 80px; margin-left: 17% !important; width: 81%;">

        <div class="rr-header">
            <div>
                <h4 class="rr-title">Partner Recharge Report</h4>
                <p class="rr-subtitle">Track credits, validity and approval status of every partner recharge</p>
            </div>
            <a href="{{ route('partner.reports.recharge.export', request()->query()) }}" class="rr-btn rr-btn-outline">
                Export CSV
            </a>
        </div>

        <div class="rr-stats">
            <div class="rr-stat-card rr-accent-indigo">
                <span class="rr-stat-label">Total Recharges</span>
                <span class="rr-stat-value">{{ number_format($summary['total_recharges']) }}</span>
            </div>
            <div class="rr-stat-card rr-accent-indigo">
                <span class="rr-stat-label">Total Amount</span>
                <span class="rr-stat-value">₹{{ number_format($summary['total_amount'], 2) }}</span>
            </div>
            <div class="rr-stat-card rr-accent-teal">
                <span class="rr-stat-label">Active</span>
                <span class="rr-stat-value">{{ number_format($summary['active_count']) }}</span>
            </div>
            <div class="rr-stat-card rr-accent-amber">
                <span class="rr-stat-label">Expired</span>
                <span class="rr-stat-value">{{ number_format($summary['expired_count']) }}</span>
            </div>
        </div>

        <form method="GET" action="{{ route('partner.reports.recharge') }}" class="rr-filters">
            <div class="rr-filter-grid">
                <div class="rr-field">
                    <label>Partner</label>
                    <select name="partner_id" class="rr-input"
                        {{ Auth::user()->software_category == 'partner' ? 'disabled' : '' }}>
                        <option value="">All</option>

                        @foreach ($partners as $partner)
                            @if (Auth::user()->software_category != 'partner' || $partner->id == Auth::user()->partner_id)
                                <option value="{{ $partner->id }}" @selected(Auth::user()->software_category == 'partner' ? Auth::user()->partner_id == $partner->id : request('partner_id') == $partner->id)>
                                    {{ $partner->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>

                    @if (Auth::user()->software_category == 'partner')
                        <input type="hidden" name="partner_id" value="{{ Auth::user()->partner_id }}">
                    @endif
                </div>

                <div class="rr-field">
                    <label>Search</label>
                    <input type="text" name="search" class="rr-input" placeholder="Name or email"
                        value="{{ request('search') }}">
                </div>

                <div class="rr-field">
                    <label>Status</label>
                    <select name="status" class="rr-input">
                        <option value="">All</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="expired" @selected(request('status') === 'expired')>Expired</option>
                    </select>
                </div>

                <div class="rr-field">
                    <label>Approval</label>
                    <select name="is_approved" class="rr-input">
                        <option value="">All</option>
                        <option value="1" @selected(request('is_approved') === '1')>Approved</option>
                        <option value="0" @selected(request('is_approved') === '0')>Pending</option>
                    </select>
                </div>

                <div class="rr-field">
                    <label>Recharged By</label>
                    <select name="recharged_by" class="rr-input">
                        <option value="">All Staff</option>
                        @foreach ($staffs as $staff)
                            <option value="{{ $staff->id }}" @selected(request('recharged_by') == $staff->id)>{{ $staff->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="rr-field">
                    <label>From</label>
                    <input type="date" name="date_from" class="rr-input" value="{{ request('date_from') }}">
                </div>

                <div class="rr-field">
                    <label>To</label>
                    <input type="date" name="date_to" class="rr-input" value="{{ request('date_to') }}">
                </div>

                <div class="rr-field rr-field-actions">
                    <button type="submit" class="rr-btn rr-btn-primary">Filter</button>
                    <a href="{{ route('partner.reports.recharge') }}" class="rr-btn rr-btn-ghost">Reset</a>
                </div>
            </div>
        </form>

        <div class="rr-table-card">
            <div class="rr-table-scroll" id="rrTableScroll">
                <table class="rr-table">
                    <thead>
                        <tr>
                            <th class="rr-sticky-col">#</th>
                            <th class="rr-sticky-col rr-sticky-col-2">Partner</th>
                            <th>Recharged By</th>
                            <th>Amount</th>
                            <th>Credits</th>
                            <th>Valid Days</th>
                            <th>Starts At</th>
                            <th>Expires At</th>
                            <th>Status</th>
                            <th>Approval</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recharges as $row)
                            <tr>
                                <td class="rr-sticky-col">{{ $row->id }}</td>
                                <td class="rr-sticky-col rr-sticky-col-2">
                                    <div class="rr-partner-name">{{ $row->partner_name }}</div>
                                    <div class="rr-partner-email">{{ $row->partner_email }}</div>
                                </td>
                                <td>{{ $row->staff_name ?? '—' }}</td>
                                <td>₹{{ number_format($row->amount, 2) }}</td>
                                <td>{{ $row->credits }}</td>
                                <td>{{ $row->valid_days }}</td>
                                <td>{{ $row->starts_at ?? '—' }}</td>
                                <td>{{ $row->expires_at ?? '—' }}</td>
                                <td>
                                    <span class="rr-badge rr-badge-{{ $row->status === 'active' ? 'teal' : 'red' }}">
                                        {{ ucfirst($row->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="rr-badge rr-badge-{{ $row->is_approved ? 'green' : 'amber' }}">
                                        {{ $row->is_approved ? 'Approved' : 'Pending' }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d M Y, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="rr-empty">No recharge records found for the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($recharges->lastPage() > 1)
                <div class="rr-pagination">
                    <span class="rr-page-info">
                        Page {{ $recharges->currentPage() }} of {{ $recharges->lastPage() }} ({{ $recharges->total() }}
                        total)
                    </span>
                    <div class="rr-page-links">
                        <a href="{{ $recharges->previousPageUrl() ?? '#' }}"
                            class="rr-page-btn {{ $recharges->onFirstPage() ? 'rr-page-disabled' : '' }}">Prev</a>

                        @for ($p = max(1, $recharges->currentPage() - 2); $p <= min($recharges->lastPage(), $recharges->currentPage() + 2); $p++)
                            <a href="{{ $recharges->url($p) }}"
                                class="rr-page-btn {{ $p === $recharges->currentPage() ? 'rr-page-active' : '' }}">{{ $p }}</a>
                        @endfor

                        <a href="{{ $recharges->nextPageUrl() ?? '#' }}"
                            class="rr-page-btn {{ !$recharges->hasMorePages() ? 'rr-page-disabled' : '' }}">Next</a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <style>
        #rrReport {
            font-family: 'Poppins', Arial, sans-serif;
            color: #1e293b;
        }

        #rrReport * {
            box-sizing: border-box;
        }

        #rrReport .rr-header {
            display: flex !important;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        #rrReport .rr-title {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 22px;
            margin: 0 0 4px;
            color: #1e293b;
        }

        #rrReport .rr-subtitle {
            color: #64748b;
            font-size: 14px;
            margin: 0;
        }

        #rrReport .rr-stats {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 16px;
            margin-bottom: 24px;
        }

        #rrReport .rr-stat-card {
            background: #ffffff !important;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06), 0 8px 20px rgba(0, 0, 0, 0.06);
            border-left: 4px solid #4f46e5;
            display: flex !important;
            flex-direction: column;
            gap: 6px;
        }

        #rrReport .rr-accent-indigo {
            border-left-color: #4f46e5;
        }

        #rrReport .rr-accent-teal {
            border-left-color: #0d9488;
        }

        #rrReport .rr-accent-amber {
            border-left-color: #d97706;
        }

        #rrReport .rr-stat-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b !important;
        }

        #rrReport .rr-stat-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: #1e293b !important;
        }

        #rrReport .rr-filters {
            background: #ffffff !important;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06), 0 8px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 20px;
        }

        #rrReport .rr-filter-grid {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)) !important;
            gap: 14px;
            align-items: end;
        }

        #rrReport .rr-field label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 6px;
        }

        #rrReport .rr-input {
            width: 100%;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 14px;
            color: #1e293b;
        }

        #rrReport .rr-field-actions {
            display: flex !important;
            gap: 8px;
        }

        #rrReport .rr-btn {
            display: inline-flex !important;
            align-items: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        #rrReport .rr-btn-primary {
            background: #4f46e5 !important;
            color: #fff !important;
        }

        #rrReport .rr-btn-ghost {
            background: transparent;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        #rrReport .rr-btn-outline {
            background: transparent;
            border: 1px solid #4f46e5;
            color: #4f46e5;
        }

        #rrReport .rr-table-card {
            background: #ffffff !important;
            border-radius: 16px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06), 0 8px 20px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        #rrReport .rr-table-scroll {
            overflow-x: auto;
            position: relative;
        }

        #rrReport .rr-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        #rrReport .rr-table thead th {
            text-align: left;
            padding: 12px 16px;
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        #rrReport .rr-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid #eef1f5;
            white-space: nowrap;
        }

        #rrReport .rr-table tbody tr:hover {
            background: #f8fafc;
        }

        #rrReport .rr-sticky-col {
            position: sticky;
            left: 0;
            background: #ffffff;
            z-index: 2;
        }

        #rrReport .rr-sticky-col-2 {
            left: 60px;
        }

        #rrReport .rr-table thead th.rr-sticky-col {
            background: #f8fafc;
            z-index: 3;
        }

        #rrReport .rr-partner-name {
            font-weight: 600;
        }

        #rrReport .rr-partner-email {
            font-size: 12px;
            color: #64748b;
        }

        #rrReport .rr-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        #rrReport .rr-badge-teal {
            background: rgba(13, 148, 136, 0.12);
            color: #0d9488;
        }

        #rrReport .rr-badge-red {
            background: rgba(220, 38, 38, 0.12);
            color: #dc2626;
        }

        #rrReport .rr-badge-green {
            background: rgba(22, 163, 74, 0.12);
            color: #16a34a;
        }

        #rrReport .rr-badge-amber {
            background: rgba(217, 119, 6, 0.12);
            color: #b45309;
        }

        #rrReport .rr-empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
            white-space: normal;
        }

        #rrReport .rr-pagination {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            flex-wrap: wrap;
            gap: 10px;
            border-top: 1px solid #eef1f5;
        }

        #rrReport .rr-page-info {
            font-size: 13px;
            color: #64748b;
        }

        #rrReport .rr-page-links {
            display: flex;
            gap: 6px;
        }

        #rrReport .rr-page-btn {
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            color: #1e293b;
            font-size: 13px;
            text-decoration: none;
        }

        #rrReport .rr-page-btn:hover {
            background: #f8fafc;
        }

        #rrReport .rr-page-active {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #fff !important;
        }

        #rrReport .rr-page-disabled {
            opacity: 0.4;
            pointer-events: none;
        }

        @media (max-width: 768px) {
            #rrReport .rr-stats {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var el = document.getElementById('rrTableScroll');
            if (el) el.scrollLeft = 0;
        });
    </script>
@endsection
