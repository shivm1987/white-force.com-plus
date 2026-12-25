@extends('partner_master.master')
@section('title', 'Work History')
@section('content')
    <style>
        .wh-wrap {
            padding: 90px 140px;
            background: #f1f4fb;
            min-height: 100vh;
        }

        /* Header */
        .wh-title {
            font-size: 19px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 2px;
        }

        .wh-sub {
            font-size: 12.5px;
            color: #6b7280;
            margin: 0;
        }

        /* Filter card */
        .wh-filter {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            padding: 16px 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .05);
            display: flex;
            align-items: flex-end;
            gap: 14px;
            flex-wrap: wrap;
        }

        .wh-fg {
            display: flex;
            flex-direction: column;
        }

        .wh-flabel {
            font-size: 10.5px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 5px;
        }

        .wh-select,
        .wh-input {
            height: 36px;
            font-size: 13px;
            border-radius: 8px;
            border: 1.5px solid #d1d5db;
            padding: 0 10px;
            color: #1f2937;
            background: #fff;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .wh-select {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 30px;
        }

        .wh-select:focus,
        .wh-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
        }

        .wh-input::placeholder {
            color: #9ca3af;
        }

        .wh-btn {
            height: 36px;
            padding: 0 18px;
            border-radius: 8px;
            background: #4f46e5;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: background .15s;
            white-space: nowrap;
        }

        .wh-btn:hover {
            background: #4338ca;
        }

        /* Status chips row */
        .wh-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }

        .wh-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            padding: 5px 13px;
            font-size: 12.5px;
            color: #374151;
            box-shadow: 0 1px 2px rgba(0, 0, 0, .04);
        }

        .wh-chip .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
            background: #9ca3af;
        }

        .wh-chip .dot.joined {
            background: #059669;
        }

        .wh-chip .dot.shortlist {
            background: #4f46e5;
        }

        .wh-chip .dot.selected {
            background: #16a34a;
        }

        .wh-chip .dot.rejected {
            background: #dc2626;
        }

        .wh-chip .dot.interview {
            background: #ea580c;
        }

        .wh-chip .dot.hold {
            background: #b45309;
        }

        /* Candidate spotlight */
        .wh-cand-bar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #ede9fe 0%, #f5f3ff 100%);
            border-bottom: 1.5px solid #ddd6fe;
        }

        .wh-cand-av {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #7c3aed;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
            flex-shrink: 0;
        }

        .wh-cand-name {
            font-weight: 700;
            font-size: 15px;
            color: #4c1d95;
            margin: 0 0 2px;
        }

        .wh-cand-meta {
            font-size: 12px;
            color: #6d28d9;
            margin: 0;
        }

        /* Main card */
        .wh-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .05);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .wh-card-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 20px;
            border-bottom: 1.5px solid #e9ecf5;
        }

        .wh-card-hdr.purple-hdr {
            background: linear-gradient(135deg, #f5f3ff 0%, #faf8ff 100%);
        }

        .wh-card-hdr.blue-hdr {
            background: linear-gradient(135deg, #f0f4ff 0%, #f8faff 100%);
        }

        .wh-hdr-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
        }

        .wh-hdr-ico {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .wh-hdr-ico.purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .wh-hdr-ico.blue {
            background: #eef2ff;
            color: #4f46e5;
        }

        /* Badge */
        .wh-badge {
            display: inline-block;
            border-radius: 6px;
            padding: 3px 11px;
            font-size: 12px;
            font-weight: 700;
        }

        .wh-badge.blue {
            background: #eef2ff;
            color: #4338ca;
        }

        .wh-badge.purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        /* Table */
        .wh-table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .wh-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .wh-table thead tr {
            background: #f8faff;
            border-bottom: 2px solid #e9ecf5;
        }

        .wh-table thead th {
            padding: 10px 16px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: #6b7280;
            white-space: nowrap;
            border: none;
        }

        .wh-table tbody tr {
            border-bottom: 1px solid #f3f4f6;
            transition: background .12s;
        }

        .wh-table tbody tr:last-child {
            border-bottom: none;
        }

        .wh-table tbody tr:hover {
            background: #f8faff;
        }

        .wh-table tbody td {
            padding: 11px 16px;
            vertical-align: middle;
            color: #1f2937;
            border: none;
        }

        /* Avatar */
        .wh-av {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            flex-shrink: 0;
            background: #eef2ff;
            color: #4f46e5;
        }

        /* Status badge */
        .wh-sb {
            display: inline-block;
            border-radius: 5px;
            padding: 3px 9px;
            font-size: 11.5px;
            font-weight: 600;
            background: #f3f4f6;
            color: #6b7280;
        }

        .wh-sb.joined {
            background: #ecfdf5;
            color: #059669;
        }

        .wh-sb.shortlist {
            background: #eef2ff;
            color: #4f46e5;
        }

        .wh-sb.selected {
            background: #f0fdf4;
            color: #16a34a;
        }

        .wh-sb.rejected {
            background: #fef2f2;
            color: #dc2626;
        }

        .wh-sb.interview {
            background: #fff7ed;
            color: #ea580c;
        }

        .wh-sb.hold {
            background: #fef9c3;
            color: #b45309;
        }

        /* Date text */
        .wh-date-join {
            font-size: 12px;
            font-weight: 600;
            color: #059669;
        }

        .wh-date-add {
            font-size: 12px;
            color: #9ca3af;
        }

        /* Pagination */
        .wh-pagi {
            padding: 14px 20px;
            border-top: 1px solid #f3f4f6;
        }

        /* Empty */
        .wh-empty {
            text-align: center;
            padding: 52px 20px;
            color: #9ca3af;
        }

        .wh-empty i {
            font-size: 38px;
            display: block;
            margin-bottom: 10px;
            opacity: .3;
        }

        .wh-empty p {
            font-size: 13.5px;
            margin: 0;
        }

        @media(max-width: 768px) {
            .wh-wrap {
                padding: 14px 12px;
            }

            .wh-filter {
                gap: 10px;
            }
        }
    </style>

    <div class="wh-wrap">

        {{-- Header --}}
        <div style="margin-bottom:22px">
            <h4 class="wh-title">
                <i class="fa-solid fa-clock-rotate-left" style="color:#7c3aed;margin-right:8px"></i>Work History
            </h4>
            <p class="wh-sub">Pipeline activity — all franchises & per candidate</p>
        </div>

        {{-- Filter bar --}}
        <form method="GET" action="{{ url('performance/work-history') }}" class="wh-filter">
            <div class="wh-fg">
                <span class="wh-flabel">Franchise</span>
                <select name="franchise_id" class="wh-select" style="width:180px">
                    <option value="">All Franchises</option>
                    @foreach ($franchises as $f)
                        <option value="{{ $f->id }}" {{ $franchiseId == $f->id ? 'selected' : '' }}>
                            {{ $f->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="wh-fg">
                <span class="wh-flabel">Month</span>
                <select name="month" class="wh-select" style="width:130px">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="wh-fg">
                <span class="wh-flabel">Year</span>
                <select name="year" class="wh-select" style="width:90px">
                    @for ($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="wh-fg">
                <span class="wh-flabel">Candidate ID <span
                        style="font-weight:400;text-transform:none;letter-spacing:0">(separate history)</span></span>
                <input type="number" name="candidate_id" class="wh-input" placeholder="Enter ID…"
                    value="{{ $candidateId }}" style="width:150px">
            </div>
            <div style="padding-bottom:0">
                <button type="submit" class="wh-btn">
                    <i class="fa-solid fa-filter"></i> Apply
                </button>
            </div>
        </form>

        {{-- Status summary chips --}}
        @if ($statusSummary->isNotEmpty())
            <div class="wh-chips">
                @foreach ($statusSummary as $status => $count)
                    <span class="wh-chip">
                        <span class="dot {{ strtolower($status) }}"></span>
                        Total:{{ ucfirst($status) }}&nbsp;<strong>{{ $count }}</strong>
                    </span>
                @endforeach
            </div>
        @endif

        {{-- Candidate spotlight --}}
        @if ($candidateId && $candidateHistory !== null)
            <div class="wh-card" style="margin-bottom:20px">
                <div class="wh-cand-bar">
                    <div class="wh-cand-av">
                        {{ strtoupper(substr($selectedCandidate->name ?? 'C', 0, 1)) }}
                    </div>
                    <div style="flex:1;min-width:0">
                        <p class="wh-cand-name">{{ $selectedCandidate->name ?? 'Candidate #' . $candidateId }}</p>
                        <p class="wh-cand-meta">
                            @if ($selectedCandidate && $selectedCandidate->mobile)
                                <i class="fa-solid fa-phone" style="margin-right:4px"></i>{{ $selectedCandidate->mobile }}
                            @endif
                            @if ($selectedCandidate && $selectedCandidate->email)
                                &nbsp;·&nbsp; <i class="fa-solid fa-envelope"
                                    style="margin-right:4px"></i>{{ $selectedCandidate->email }}
                            @endif
                        </p>
                    </div>
                    <span class="wh-badge purple">{{ $candidateHistory->count() }} records</span>
                </div>
                <div class="wh-table-wrap">
                    <table class="wh-table">
                        <thead>
                            <tr>
                                <th width="40">#</th>
                                <th>Position</th>
                                <th>Client</th>
                                <th>Franchise</th>
                                <th>Status</th>
                                <th>Joining Date</th>
                                <th>Added On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($candidateHistory as $i => $p)
                                <tr>
                                    <td style="color:#9ca3af;font-size:12px;font-weight:500">{{ $i + 1 }}</td>
                                    <td style="font-weight:600;font-size:13px">{{ $p->position_title ?? '—' }}</td>
                                    <td style="font-size:13px;color:#4b5563">{{ $p->client_name ?? '—' }}</td>
                                    <td style="font-size:13px">{{ $p->franchise_name ?? '—' }}</td>
                                    <td>
                                        <span class="wh-sb {{ strtolower($p->status) }}">{{ ucfirst($p->status) }}</span>
                                    </td>
                                    <td>
                                        @if ($p->joining_date)
                                            <span class="wh-date-join">
                                                <i class="fa-regular fa-calendar" style="margin-right:3px"></i>
                                                {{ \Carbon\Carbon::parse($p->joining_date)->format('d M Y') }}
                                            </span>
                                        @else
                                            <span style="color:#d1d5db">—</span>
                                        @endif
                                    </td>
                                    <td class="wh-date-add">
                                        {{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="wh-empty">
                                            <i class="fa-solid fa-user-slash"></i>
                                            <p>No pipeline history for this candidate.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- All Pipeline Activity --}}
        <div class="wh-card">
            <div class="wh-card-hdr blue-hdr">
                <div class="wh-hdr-left">
                    <div class="wh-hdr-ico blue"><i class="fa-solid fa-list-check"></i></div>
                    All Pipeline Activity
                </div>
                <span class="wh-badge blue">{{ $allHistory->total() }} total</span>
            </div>
            <div class="wh-table-wrap">
                <table class="wh-table">
                    <thead>
                        <tr>
                            <th width="40">#</th>
                            <th>Candidate</th>
                            <th>Position</th>
                            <th>Franchise</th>
                            <th>Status</th>
                            <th>Joining Date</th>
                            <th>Added On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allHistory as $i => $p)
                            <tr>
                                <td style="color:#9ca3af;font-size:12px;font-weight:500">
                                    {{ $allHistory->firstItem() + $i }}
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:9px">
                                        <div class="wh-av">
                                            {{ strtoupper(substr($p->candidate_name ?? 'C', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:600;font-size:13px;color:#111827">
                                                {{ $p->candidate_name ?? '—' }}
                                            </div>
                                            @if ($p->candidate_mobile)
                                                <div style="font-size:11.5px;color:#9ca3af">{{ $p->candidate_mobile }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:13px;font-weight:500;color:#1f2937;max-width:220px">
                                    <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                                        {{ $p->position_title ?? '—' }}
                                    </div>
                                </td>
                                <td style="font-size:13px;color:#4b5563">{{ $p->franchise_name ?? '—' }}</td>
                                <td>
                                    <span class="wh-sb {{ strtolower($p->status) }}">{{ ucfirst($p->status) }}</span>
                                </td>
                                <td>
                                    @if ($p->joining_date)
                                        <span class="wh-date-join">
                                            <i class="fa-regular fa-calendar" style="margin-right:3px"></i>
                                            {{ \Carbon\Carbon::parse($p->joining_date)->format('d M Y') }}
                                        </span>
                                    @else
                                        <span style="color:#d1d5db">—</span>
                                    @endif
                                </td>
                                <td class="wh-date-add">
                                    {{ \Carbon\Carbon::parse($p->pipeline_date)->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="wh-empty">
                                        <i class="fa-solid fa-inbox"></i>
                                        <p>No pipeline records found for this period.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($allHistory->hasPages())
                <div class="wh-pagi">{{ $allHistory->links() }}</div>
            @endif
        </div>

    </div>
@endsection
