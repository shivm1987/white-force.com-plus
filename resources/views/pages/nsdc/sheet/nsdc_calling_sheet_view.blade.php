@extends('master.master')
@section('title', 'Calling Sheet')
@section('content')

    <style>
        /* ─── WF Plus Color Tokens ─── */
        :root {
            --wf-orange: #E8541A;
            --wf-orange-lt: #FFF0EA;
            --wf-dark: #1A1A2E;
            --wf-card-bg: #FFFFFF;
            --wf-border: #E8ECF0;
            --wf-bg: #F5F7FA;
            --wf-text: #2C3E50;
            --wf-muted: #8A99AB;
            --wf-green: #27AE60;
            --wf-red: #E74C3C;
            --wf-blue: #2980B9;
            --wf-yellow: #F39C12;
            --wf-grey: #95A5A6;
        }

        .nsdc-wrapper {
            background: var(--wf-bg);
            min-height: 100vh;
            padding: 28px 24px;
            font-family: 'Segoe UI', system-ui, sans-serif;
            color: var(--wf-text);
        }

        /* ─── Header Bar ─── */
        .nsdc-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .nsdc-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--wf-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nsdc-title span.file-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--wf-orange);
            background: var(--wf-orange-lt);
            padding: 4px 12px;
            border-radius: 20px;
        }

        /* ─── Filter Card ─── */
        .filter-card {
            background: var(--wf-card-bg);
            border: 1px solid var(--wf-border);
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            align-items: flex-end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 160px;
        }

        .filter-group label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--wf-muted);
        }

        .filter-group input,
        .filter-group select {
            border: 1px solid var(--wf-border);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 13.5px;
            color: var(--wf-text);
            background: #FAFBFC;
            outline: none;
            transition: border-color .2s;
            height: 38px;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            border-color: var(--wf-orange);
            background: #fff;
        }

        .btn-filter {
            background: var(--wf-orange);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0 22px;
            height: 38px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
            display: flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
        }

        .btn-filter:hover {
            background: #c94415;
            color: #fff;
        }

        .btn-reset {
            background: var(--wf-bg);
            color: var(--wf-muted);
            border: 1px solid var(--wf-border);
            border-radius: 8px;
            padding: 0 18px;
            height: 38px;
            font-size: 13.5px;
            font-weight: 500;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-reset:hover {
            background: #fff;
            border-color: var(--wf-orange);
            color: var(--wf-orange);
        }

        /* ─── Table Card ─── */
        .table-card {
            background: var(--wf-card-bg);
            border: 1px solid var(--wf-border);
            border-radius: 12px;
            overflow: hidden;
        }

        .table-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 20px;
            border-bottom: 1px solid var(--wf-border);
            font-size: 13px;
            color: var(--wf-muted);
        }

        .table-meta strong {
            color: var(--wf-dark);
            font-weight: 700;
        }

        .nsdc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .nsdc-table thead tr {
            background: #F8FAFB;
        }

        .nsdc-table thead th {
            padding: 13px 16px;
            text-align: left;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--wf-muted);
            border-bottom: 1px solid var(--wf-border);
            white-space: nowrap;
        }

        .nsdc-table tbody tr {
            border-bottom: 1px solid #F0F3F6;
            transition: background .15s;
        }

        .nsdc-table tbody tr:hover {
            background: #FAFCFF;
        }

        .nsdc-table tbody tr:last-child {
            border-bottom: none;
        }

        .nsdc-table td {
            padding: 13px 16px;
            vertical-align: middle;
        }

        /* ─── S.No Circle ─── */
        .sno-badge {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--wf-orange-lt);
            color: var(--wf-orange);
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ─── Status Badges ─── */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-Positive,
        .status-Intrested {
            background: #EAF7EF;
            color: var(--wf-green);
        }

        .status-Not-Interested,
        .status-Not_Interested {
            background: #FDECEA;
            color: var(--wf-red);
        }

        .status-NotConnected,
        .status-Not_Connected {
            background: #EBF5FB;
            color: var(--wf-blue);
        }

        .status-Positive {
            background: #EAF7EF;
            color: var(--wf-green);
        }

        .status-Pending {
            background: #FEF9E7;
            color: var(--wf-yellow);
        }

        /* ─── Lead Type ─── */
        .lead-new {
            color: var(--wf-green);
            font-weight: 600;
            font-size: 13px;
        }

        .lead-old {
            color: var(--wf-muted);
            font-weight: 500;
            font-size: 13px;
        }

        /* ─── Contact Number ─── */
        .contact-num {
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: var(--wf-dark);
            letter-spacing: .3px;
        }

        /* ─── Empty State ─── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--wf-muted);
        }

        .empty-state svg {
            opacity: .35;
            margin-bottom: 14px;
        }

        .empty-state p {
            font-size: 15px;
            margin: 0;
        }

        /* ─── Pagination ─── */
        .pagination-wrap {
            padding: 16px 20px;
            border-top: 1px solid var(--wf-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination-wrap .paging-info {
            font-size: 13px;
            color: var(--wf-muted);
        }

        .pagination-wrap nav .pagination {
            margin: 0;
            gap: 5px;
            display: flex;
        }

        .pagination .page-link {
            border-radius: 8px !important;
            border-color: var(--wf-border);
            color: var(--wf-text);
            font-size: 13px;
            padding: 6px 12px;
        }

        .pagination .page-item.active .page-link {
            background: var(--wf-orange);
            border-color: var(--wf-orange);
        }

        /* ─── Responsive ─── */
        @media (max-width: 768px) {
            .nsdc-wrapper {
                padding: 16px 12px;
            }

            .nsdc-table {
                font-size: 12px;
            }

            .nsdc-table th,
            .nsdc-table td {
                padding: 10px 10px;
            }

            .filter-card {
                flex-direction: column;
            }

            .filter-group {
                min-width: 100%;
            }
        }
    </style>

    <div class="nsdc-wrapper" style="margin-left:100px; margin-top:50px;">

        {{-- ─── Header ─── --}}
        <div class="nsdc-header">
            <div class="nsdc-title">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#E8541A" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="16" y1="13" x2="8" y2="13" />
                    <line x1="16" y1="17" x2="8" y2="17" />
                    <polyline points="10 9 9 9 8 9" />
                </svg>
                Uploaded Calling Sheet :


                <div class="row">
                    <div class="col-6">
                        <div class="form-file mt-3">
                            <form action="{{ url('nsdc/nsdc-calling-sheet-import') }}" style="display:inline;"
                                method="post" enctype="multipart/form-data" id="excelForm">
                                @csrf
                                <input type="file" class="form-file-input form-control" name="file" id="sheet"
                                    required>
                        </div>
                    </div>
                    <div class="col-2">
                        <button type="submit" class="btn btn-info">+ Import Sheet</button>
                    </div>
                    <div class="col-4">
                        <a href="{!! url('nsdc_image/nsdc_calling_sheet.xlsx') !!}" class="btn btn-success me-3" download>
                            <i class="las la-download scale3 me-2"></i>Download Sample Sheet</a>
                    </div>
                    </form>
                </div>



            </div>
        </div>




        {{-- ─── Filters ─── --}}
        <form method="GET" action="{{ request()->url() }}">
            <div class="filter-card">

                <div class="filter-group">
                    <label>Search Name</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or number...">
                </div>

                <div class="filter-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="">All Status</option>
                        @foreach (['Positive', 'Intrested', 'Not-Interested', 'NotConnected', 'Pending'] as $s)
                            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                                {{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Lead Type</label>
                    <select name="lead_type">
                        <option value="">All</option>
                        <option value="New" {{ request('lead_type') == 'New' ? 'selected' : '' }}>New</option>
                        <option value="Old" {{ request('lead_type') == 'Old' ? 'selected' : '' }}>Old</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}">
                </div>

                <div class="filter-group">
                    <label>To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}">
                </div>

                <div class="filter-group">
                    <label>User</label>
                    <select name="user">
                        <option value="">All</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="display:flex; gap:8px; align-items:flex-end;">
                    <button type="submit" class="btn-filter">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        Search
                    </button>
                    <a href="{{ request()->url() }}" class="btn-reset">
                        <i class="fa fa-refresh"></i>
                    </a>
                </div>

            </div>
        </form>

        {{-- ─── Table ─── --}}
        <div class="table-card">

            <div class="table-meta">
                <div>
                    Total Records: <strong>{{ $sheets->total() }}</strong>
                </div>
                <div>Sorted by: Latest First</div>
            </div>

            <div style="overflow-x: auto;">
                <table class="nsdc-table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Candidate Name</th>
                            <th>Contact</th>
                            <th>Status</th>
                            {{-- <th>Reference</th> --}}
                            <th>Lead Type</th>
                            <th>Created By</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sheets as $index => $row)
                            <tr>
                                <td>
                                    <div class="sno-badge">{{ $sheets->firstItem() + $index }}</div>
                                </td>
                                <td style="font-weight: 600; color: var(--wf-dark);">
                                    {{ $row->name }}
                                </td>
                                <td>
                                    <span class="contact-num">{{ $row->contact }}</span>
                                </td>
                                <td>
                                    @php
                                        $statusClass = str_replace([' ', '-'], ['_', '-'], $row->status);
                                    @endphp
                                    <span class="status-badge status-{{ $statusClass }}">
                                        {{ $row->status }}
                                    </span>
                                </td>
                                {{-- <td style="color: var(--wf-muted);">
                                    {{ $row->from_website ?? '–' }}
                                </td> --}}
                                <td>
                                    <span class="lead-{{ strtolower($row->lead_type) }}">
                                        {{ $row->lead_type }}
                                    </span>
                                </td>
                                <td style="color: var(--wf-muted); font-size: 13px;">
                                    {{ $row->GetUser->name ?? '–' }}
                                </td>
                                <td style="color: var(--wf-muted); font-size: 12.5px; white-space: nowrap;">
                                    {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none"
                                            stroke="#8A99AB" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <line x1="12" y1="8" x2="12" y2="12" />
                                            <line x1="12" y1="16" x2="12.01" y2="16" />
                                        </svg>
                                        <p>Koi record nahi mila. Filter change karo.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ─── Pagination ─── --}}
            @if ($sheets->hasPages())
                <div class="pagination-wrap">
                    <div class="paging-info">
                        Showing {{ $sheets->firstItem() }} – {{ $sheets->lastItem() }} of {{ $sheets->total() }} records
                    </div>
                    {{ $sheets->appends(request()->query())->links() }}
                </div>
            @endif

        </div>

    </div>

@endsection
