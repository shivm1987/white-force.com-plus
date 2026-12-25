@extends('master.master')
@section('title', 'Mail Revert')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        :root {
            --wa-green: #25D366;
            --wa-dark: #128C7E;
        }

        .wa-hero {
            /* background: linear-gradient(135deg, #0f3460 0%, #16213e 50%, #1a1a2e 100%); */
            background: linear-gradient(176deg, #f16427 0%, #1581ed 50%, #1a1a2e 100%);
            border-radius: 1rem;
            padding: 2rem 2.5rem;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .wa-hero::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 240px;
            height: 240px;
            background: rgba(37, 211, 102, .15);
            border-radius: 50%;
        }

        .wa-hero::after {
            content: '';
            position: absolute;
            bottom: -40px;
            left: -40px;
            width: 160px;
            height: 160px;
            background: rgba(37, 211, 102, .08);
            border-radius: 50%;
        }

        .stat-tile {
            background: #fff;
            border-radius: .85rem;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 4px 24px rgba(0, 0, 0, .07);
            border-left: 5px solid var(--wa-green);
            transition: transform .2s, box-shadow .2s;
        }

        .stat-tile:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, .12);
        }

        .stat-tile.sent {
            border-color: #25D366;
        }

        .stat-tile.delivered {
            border-color: #0dcaf0;
        }

        .stat-tile.failed {
            border-color: #dc3545;
        }

        .stat-tile.total {
            border-color: #6366f1;
        }

        .stat-tile .num {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }

        .stat-tile .lbl {
            font-size: .8rem;
            color: #666;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-top: .25rem;
        }

        .filter-card {
            background: #fff;
            border-radius: .85rem;
            padding: 1.5rem;
            box-shadow: 0 2px 16px rgba(0, 0, 0, .06);
            margin-bottom: 1.5rem;
        }

        .report-table thead th {
            background: linear-gradient(135deg, #0f3460, #16213e);
            color: #fff;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .06em;
            border: none;
            padding: .85rem 1rem;
            white-space: nowrap;
        }

        .report-table tbody tr:hover {
            background: #f0fdf4;
        }

        .report-table tbody td {
            vertical-align: middle;
            font-size: .88rem;
        }

        .badge-sent {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-delivered {
            background: #cffafe;
            color: #155e75;
        }

        .badge-read {
            background: #ede9fe;
            color: #4c1d95;
        }

        .badge-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .wa-icon {
            color: var(--wa-green);
            font-size: 1.3rem;
        }

        .table-card {
            background: #fff;
            border-radius: .85rem;
            box-shadow: 0 2px 16px rgba(0, 0, 0, .06);
            overflow: hidden;
        }

        .btn-wa {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: #fff;
            border: none;
            border-radius: .5rem;
            padding: .45rem 1.2rem;
            font-weight: 600;
            font-size: .85rem;
        }

        .btn-wa:hover {
            color: #fff;
            opacity: .9;
        }

        .py-4 {
            padding-left: 6rem !important;
            padding-top: 3.5rem !important;
            padding-bottom: 1.5rem !important;
        }
    </style>


    <div class="container-fluid px-4 py-4">

        {{-- ===== HERO ===== --}}
        <div class="wa-hero mb-4">
            <div class="d-flex align-items-center gap-3">
                <div>
                    <i class="fab fa-whatsapp fa-3x" style="color: #25D366;"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">WhatsApp Pipeline Report</h3>
                    <p class="mb-0 opacity-75 small">Pipeline stage candidate messages — sent via Meta Cloud API</p>
                </div>
            </div>
        </div>

        {{-- ===== STAT TILES ===== --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-tile total">
                    <div class="num text-indigo">{{ number_format($stats['total']) }}</div>
                    <div class="lbl">Total Sent</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile sent">
                    <div class="num" style="color:#25D366">{{ number_format($stats['sent']) }}</div>
                    <div class="lbl">✓ Sent</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile delivered">
                    <div class="num" style="color:#0dcaf0">{{ number_format($stats['delivered']) }}</div>
                    <div class="lbl">✓✓ Delivered</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-tile failed">
                    <div class="num" style="color:#dc3545">{{ number_format($stats['failed']) }}</div>
                    <div class="lbl">✗ Failed</div>
                </div>
            </div>
        </div>

        {{-- ===== FILTERS ===== --}}
        <div class="filter-card">
            <form method="GET" action="{{ route('reports.whatsapp.pipeline') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">From Date</label>
                        <input type="date" name="date_from" class="form-control form-control-sm"
                            value="{{ request('date_from') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">To Date</label>
                        <input type="date" name="date_to" class="form-control form-control-sm"
                            value="{{ request('date_to') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Status</option>
                            @foreach (['sent', 'delivered', 'read', 'failed'] as $s)
                                <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">Template</label>
                        <select name="template_name" class="form-select form-select-sm">
                            <option value="">All Templates</option>
                            @foreach ($templates as $t)
                                <option value="{{ $t }}"
                                    {{ request('template_name') == $t ? 'selected' : '' }}>
                                    {{ $t }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">Sent By</label>
                        <select name="source_user_id" class="form-select form-select-sm">
                            <option value="">All Users</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->source_user_id }}"
                                    {{ request('source_user_id') == $u->source_user_id ? 'selected' : '' }}>
                                    {{ $u->source_user_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-semibold mb-1">Search Name/Phone</label>
                        <input type="text" name="search" class="form-control form-control-sm"
                            placeholder="Name or mobile…" value="{{ request('search') }}">
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-wa">
                            <i class="fas fa-filter me-1"></i> Apply Filters
                        </button>
                        <a href="{{ route('reports.whatsapp.pipeline') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-redo me-1"></i> Reset
                        </a>
                        {{-- CSV Export --}}
                        {{-- <a href="{{ route('reports.whatsapp.pipeline') }}?{{ http_build_query(array_merge(request()->all(), ['export' => 'csv'])) }}"
                            class="btn btn-outline-success btn-sm ms-auto">
                            <i class="fas fa-file-csv me-1"></i> Export CSV
                        </a> --}}
                    </div>

                </div>
            </form>
        </div>

        {{-- ===== TABLE ===== --}}
        <div class="table-card">
            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date &amp; Time</th>
                            <th>Candidate</th>
                            <th>Mobile</th>
                            <th>Job Title</th>
                            <th>Template</th>
                            <th>Status</th>
                            <th>Sent By</th>
                            <th>Msg ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $i => $log)
                            <tr>
                                <td class="text-muted small">{{ $logs->firstItem() + $i }}</td>
                                <td class="small text-nowrap">
                                    {{ $log->created_at->format('d M Y') }}<br>
                                    <span class="text-muted">{{ $log->created_at->format('h:i A') }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $log->candidate_name }}</div>
                                </td>
                                <td class="small text-nowrap">
                                    <i class="fab fa-whatsapp wa-icon me-1"></i>
                                    +{{ $log->recipient_number }}
                                </td>
                                <td class="small">{{ $log->job_title }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border small">
                                        {{ $log->template_name }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $badgeClass =
                                            [
                                                'sent' => 'badge-sent',
                                                'delivered' => 'badge-delivered',
                                                'read' => 'badge-read',
                                                'failed' => 'badge-failed',
                                            ][$log->status] ?? 'bg-secondary text-white';
                                        $icon =
                                            [
                                                'sent' => '✓',
                                                'delivered' => '✓✓',
                                                'read' => '✓✓',
                                                'failed' => '✗',
                                            ][$log->status] ?? '';
                                    @endphp
                                    <span class="badge {{ $badgeClass }} rounded-pill px-2 py-1">
                                        {{ $icon }} {{ ucfirst($log->status) }}
                                    </span>
                                </td>
                                <td class="small">{{ $log->source_user_name ?: '—' }}</td>
                                <td>
                                    <span class="text-muted small font-monospace" title="{{ $log->message_id }}">
                                        {{ Str::limit($log->message_id, 20) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fab fa-whatsapp fa-2x mb-2 d-block opacity-25"></i>
                                    No records found for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($logs->hasPages())
                <div class="d-flex justify-content-between align-items-center px-3 py-3 border-top bg-light">
                    <small class="text-muted">
                        Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} records
                    </small>
                    {{ $logs->links() }}
                </div>
            @endif
        </div>

    </div>
@endsection
