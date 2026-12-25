@extends('partner_master.master')

@section('title', 'Calling Sheets')

@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Poppins:wght@400;500;600&family=JetBrains+Mono:wght@500;700&display=swap"
        rel="stylesheet">

    <style>
        /* ================= TOKENS ================= */
        .pcs-wrap {
            --pcs-primary: #4f46e5;
            --pcs-primary-2: #7c3aed;
            --pcs-teal: #0d9488;
            --pcs-amber: #d97706;
            --pcs-red: #dc2626;
            --pcs-bg: #f4f6fb;
            --pcs-card: #ffffff;
            --pcs-soft: #f8f9fc;
            --pcs-border: #e6e8f0;
            --pcs-text: #1f2937;
            --pcs-muted: #6b7280;
            --pcs-shadow: 0 1px 2px rgba(16, 24, 40, .04), 0 4px 16px rgba(16, 24, 40, .05);

        }

        html[data-theme="dark"] .pcs-wrap {
            --pcs-bg: #0b1120;
            --pcs-card: #111827;
            --pcs-soft: #162033;
            --pcs-border: #243047;
            --pcs-text: #e5e7eb;
            --pcs-muted: #94a3b8;
            --pcs-shadow: 0 4px 16px rgba(0, 0, 0, .35);
        }

        /* ================= WRAPPER ================= */
        .pcs-wrap {
            font-family: 'Poppins', sans-serif;
            color: var(--pcs-text);
            background: var(--pcs-bg);
            padding: 70px 80px 60px;
            min-height: calc(100vh - 90px);
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            overflow-x: hidden;
        }

        .pcs-wrap *,
        .pcs-wrap *::before,
        .pcs-wrap *::after {
            box-sizing: border-box;
        }

        /* ================= HERO ================= */
        .pcs-hero {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            padding: 22px 26px;
            background: linear-gradient(135deg, var(--pcs-primary) 0%, var(--pcs-primary-2) 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(79, 70, 229, .25);
        }

        .pcs-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .08);
        }

        .pcs-hero-l {
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
            z-index: 1;
        }

        .pcs-hero-ic {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: rgba(255, 255, 255, .18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .pcs-hero h4 {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 22px;
            margin: 0;
            color: #fff;
        }

        .pcs-hero p {
            margin: 3px 0 0;
            font-size: 13px;
            opacity: .85;
        }

        .pcs-scope {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .3);
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* ================= STATS ================= */
        .pcs-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .pcs-stat {
            background: var(--pcs-card);
            border: 1px solid var(--pcs-border);
            border-radius: 16px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: var(--pcs-shadow);
            transition: transform .2s ease;
        }

        .pcs-stat:hover {
            transform: translateY(-2px);
        }

        .pcs-stat-ic {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .pcs-ic-indigo {
            background: rgba(79, 70, 229, .12);
            color: var(--pcs-primary);
        }

        .pcs-ic-teal {
            background: rgba(13, 148, 136, .12);
            color: var(--pcs-teal);
        }

        .pcs-ic-red {
            background: rgba(220, 38, 38, .12);
            color: var(--pcs-red);
        }

        .pcs-ic-amber {
            background: rgba(217, 119, 6, .12);
            color: var(--pcs-amber);
        }

        .pcs-stat-lb {
            font-size: 11px;
            color: var(--pcs-muted);
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 600;
        }

        .pcs-stat-vl {
            font-family: 'JetBrains Mono', monospace;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.2;
            color: var(--pcs-text);
        }

        /* ================= CARD ================= */
        .pcs-card {
            background: var(--pcs-card);
            border: 1px solid var(--pcs-border);
            border-radius: 16px;
            box-shadow: var(--pcs-shadow);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .pcs-card-hd {
            padding: 14px 20px;
            border-bottom: 1px solid var(--pcs-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .pcs-card-hd h6 {
            margin: 0;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 15px;
            color: var(--pcs-text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pcs-card-hd h6 i {
            color: var(--pcs-primary);
        }

        .pcs-toggle {
            background: var(--pcs-soft);
            border: 1px solid var(--pcs-border);
            color: var(--pcs-muted);
            border-radius: 8px;
            width: 32px;
            height: 32px;
            cursor: pointer;
            transition: transform .2s;
        }

        .pcs-toggle.collapsed-ic {
            transform: rotate(-90deg);
        }

        /* ================= FILTERS ================= */
        .pcs-filter-body {
            padding: 18px 20px 20px;
        }

        .pcs-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }

        .pcs-field label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--pcs-muted);
            text-transform: uppercase;
            letter-spacing: .4px;
            margin-bottom: 6px;
        }

        .pcs-input {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
            color: var(--pcs-text);
            background: var(--pcs-soft);
            border: 1px solid var(--pcs-border);
            border-radius: 10px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .pcs-input:focus {
            border-color: var(--pcs-primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, .15);
            background: var(--pcs-card);
        }

        .pcs-search {
            position: relative;
        }

        .pcs-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--pcs-muted);
            font-size: 13px;
        }

        .pcs-search .pcs-input {
            padding-left: 34px;
        }

        html[data-theme="dark"] .pcs-input {
            color-scheme: dark;
        }

        .pcs-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .pcs-btn {
            height: 40px;
            padding: 0 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            text-decoration: none !important;
            transition: opacity .2s, background .2s;
        }

        .pcs-btn-primary {
            background: linear-gradient(135deg, var(--pcs-primary), var(--pcs-primary-2));
            color: #fff !important;
            border: 0;
        }

        .pcs-btn-primary:hover {
            opacity: .9;
        }

        .pcs-btn-ghost {
            background: var(--pcs-card);
            color: var(--pcs-text) !important;
            border: 1px solid var(--pcs-border);
        }

        .pcs-btn-ghost:hover {
            background: var(--pcs-soft);
        }

        .pcs-chip {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            background: rgba(79, 70, 229, .12);
            color: var(--pcs-primary);
        }

        /* ================= TABLE ================= */
        .pcs-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .pcs-table {
            width: 100%;
            min-width: 1200px;
            border-collapse: collapse;
            font-size: 13px;
        }

        .pcs-table thead th {
            background: var(--pcs-soft);
            color: var(--pcs-muted);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 13px 16px;
            text-align: left;
            white-space: nowrap;
            border-bottom: 1px solid var(--pcs-border);
        }

        .pcs-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--pcs-border);
            vertical-align: middle;
            color: var(--pcs-text);
        }

        .pcs-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .pcs-table tbody tr:hover td {
            background: rgba(79, 70, 229, .04);
        }

        .pcs-num {
            font-family: 'JetBrains Mono', monospace;
            color: var(--pcs-muted);
            font-size: 12px;
        }

        .pcs-person {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 170px;
        }

        .pcs-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--pcs-primary), var(--pcs-primary-2));
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            text-transform: uppercase;
        }

        .pcs-name {
            font-weight: 600;
            line-height: 1.3;
        }

        .pcs-sub {
            font-size: 11px;
            color: var(--pcs-muted);
            line-height: 1.4;
        }

        .pcs-phone {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            color: var(--pcs-text) !important;
            text-decoration: none !important;
            background: var(--pcs-soft);
            border: 1px solid var(--pcs-border);
            padding: 5px 10px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .pcs-phone i {
            color: var(--pcs-teal);
        }

        .pcs-phone:hover {
            border-color: var(--pcs-primary);
        }

        .pcs-remark {
            max-width: 180px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pcs-dash {
            color: var(--pcs-muted);
        }

        .pcs-nowrap {
            white-space: nowrap;
        }

        .pcs-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .pcs-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .pcs-b-positive {
            background: rgba(13, 148, 136, .12);
            color: var(--pcs-teal);
        }

        .pcs-b-negative {
            background: rgba(220, 38, 38, .12);
            color: var(--pcs-red);
        }

        .pcs-b-pending {
            background: rgba(217, 119, 6, .12);
            color: var(--pcs-amber);
        }

        .pcs-b-default {
            background: rgba(100, 116, 139, .14);
            color: var(--pcs-muted);
        }

        .pcs-empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--pcs-muted);
        }

        .pcs-empty i {
            font-size: 40px;
            opacity: .4;
            display: block;
            margin-bottom: 12px;
        }

        /* ================= FOOTER ================= */
        .pcs-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 20px;
            border-top: 1px solid var(--pcs-border);
            font-size: 13px;
            color: var(--pcs-muted);
        }

        .pcs-foot .pagination {
            margin: 0;
            flex-wrap: wrap;
        }

        .pcs-foot .page-link {
            border-radius: 8px !important;
            margin: 0 2px;
            background: var(--pcs-card);
            border-color: var(--pcs-border);
            color: var(--pcs-text);
            font-size: 13px;
        }

        .pcs-foot .page-item.active .page-link {
            background: var(--pcs-primary);
            border-color: var(--pcs-primary);
            color: #fff;
        }

        .pcs-foot .page-item.disabled .page-link {
            background: var(--pcs-soft);
            color: var(--pcs-muted);
        }

        .pcs-foot nav>div:first-child {
            display: none;
        }

        /* tailwind-style duplicate text hide */

        /* ================= RESPONSIVE ================= */
        @media (max-width: 1200px) {
            .pcs-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 992px) {
            .pcs-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .pcs-wrap {
                padding: 16px;
            }

            .pcs-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 480px) {

            .pcs-grid,
            .pcs-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php
        $filterActive = collect(request()->except(['page', 'per_page']))
            ->filter()
            ->isNotEmpty();

        $badgeClass = function ($status) {
            $s = strtolower(trim((string) $status));
            if (in_array($s, ['positive', 'interested', 'selected', 'joined'])) {
                return 'pcs-b-positive';
            }
            if (in_array($s, ['negative', 'not interested', 'rejected'])) {
                return 'pcs-b-negative';
            }
            if (in_array($s, ['pending', 'callback', 'follow up', 'hold'])) {
                return 'pcs-b-pending';
            }
            return 'pcs-b-default';
        };
    @endphp

    <div class="pcs-wrap">

        {{-- ===================== HERO ===================== --}}
        <div class="pcs-hero">
            <div class="pcs-hero-l">
                <div class="pcs-hero-ic"><i class="fa-solid fa-headset"></i></div>
                <div>
                    <h4>Calling Sheets</h4>
                    <p>Track candidate calls, their status and manager remarks.</p>
                </div>
            </div>
            <span class="pcs-scope">
                <i class="fa-solid {{ $isAdmin ? 'fa-globe' : 'fa-users' }}"></i>
                &nbsp;{{ $isAdmin ? 'Viewing: All Data' : 'Viewing: My Team' }}
            </span>
        </div>

        {{-- ===================== STATS ===================== --}}
        <div class="pcs-stats">
            <div class="pcs-stat">
                <div class="pcs-stat-ic pcs-ic-indigo"><i class="fa-solid fa-phone-volume"></i></div>
                <div>
                    <div class="pcs-stat-lb">Total Calls</div>
                    <div class="pcs-stat-vl">{{ number_format($stats->total ?? 0) }}</div>
                </div>
            </div>
            <div class="pcs-stat">
                <div class="pcs-stat-ic pcs-ic-teal"><i class="fa-solid fa-circle-check"></i></div>
                <div>
                    <div class="pcs-stat-lb">Positive</div>
                    <div class="pcs-stat-vl">{{ number_format($stats->positive ?? 0) }}</div>
                </div>
            </div>
            <div class="pcs-stat">
                <div class="pcs-stat-ic pcs-ic-red"><i class="fa-solid fa-circle-xmark"></i></div>
                <div>
                    <div class="pcs-stat-lb">Negative</div>
                    <div class="pcs-stat-vl">{{ number_format($stats->negative ?? 0) }}</div>
                </div>
            </div>
            <div class="pcs-stat">
                <div class="pcs-stat-ic pcs-ic-amber"><i class="fa-solid fa-calendar-day"></i></div>
                <div>
                    <div class="pcs-stat-lb">Today</div>
                    <div class="pcs-stat-vl">{{ number_format($stats->today ?? 0) }}</div>
                </div>
            </div>
        </div>

        {{-- ===================== FILTERS ===================== --}}
        <div class="pcs-card">
            <div class="pcs-card-hd">
                <h6>
                    <i class="fa-solid fa-sliders"></i> Filters
                    @if ($filterActive)
                        <span class="pcs-chip">Active</span>
                    @endif
                </h6>
                <button type="button" class="pcs-toggle" id="pcsToggle"><i class="fa-solid fa-chevron-down"></i></button>
            </div>

            <div id="pcsFilterBody">
                <form method="GET" action="{{ url()->current() }}" class="pcs-filter-body" id="pcsFilterForm">
                    <div class="pcs-grid">
                        <div class="pcs-field">
                            <label>Search</label>
                            <div class="pcs-search">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="text" name="search" class="pcs-input" value="{{ request('search') }}"
                                    placeholder="Name, mobile, company">
                            </div>
                        </div>
                        <div class="pcs-field">
                            <label>Status</label>
                            <select name="status" class="pcs-input">
                                <option value="">All Status</option>
                                @foreach ($statuses as $st)
                                    <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>
                                        {{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pcs-field">
                            <label>{{ $isAdmin ? 'Created By' : 'Team Member' }}</label>
                            <select name="created_by" class="pcs-input">
                                <option value="">All Members</option>
                                @foreach ($members as $m)
                                    <option value="{{ $m->id }}"
                                        {{ request('created_by') == $m->id ? 'selected' : '' }}>{{ $m->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pcs-field">
                            <label>Company</label>
                            <input type="text" name="company_name" class="pcs-input"
                                value="{{ request('company_name') }}" placeholder="Company name">
                        </div>
                        <div class="pcs-field">
                            <label>Position</label>
                            <input type="text" name="position" class="pcs-input" value="{{ request('position') }}"
                                placeholder="Position">
                        </div>
                        <div class="pcs-field">
                            <label>Location</label>
                            <input type="text" name="location" class="pcs-input" value="{{ request('location') }}"
                                placeholder="Location">
                        </div>
                        <div class="pcs-field">
                            <label>Reference</label>
                            <input type="text" name="reference" class="pcs-input" value="{{ request('reference') }}"
                                placeholder="Reference">
                        </div>
                        <div class="pcs-field">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="pcs-input" value="{{ request('from_date') }}">
                        </div>
                        <div class="pcs-field">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="pcs-input" value="{{ request('to_date') }}">
                        </div>
                        <div class="pcs-field">
                            <label>Rows Per Page</label>
                            <select name="per_page" class="pcs-input">
                                @foreach ([10, 25, 50, 100] as $pp)
                                    <option value="{{ $pp }}"
                                        {{ (int) request('per_page', 25) === $pp ? 'selected' : '' }}>{{ $pp }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="pcs-actions">
                        <a href="{{ url()->current() }}" class="pcs-btn pcs-btn-ghost"><i
                                class="fa-solid fa-rotate-left"></i> Reset</a>
                        <button type="submit" class="pcs-btn pcs-btn-primary"><i class="fa-solid fa-filter"></i> Apply
                            Filters</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ===================== TABLE ===================== --}}
        <div class="pcs-card">
            <div class="pcs-card-hd">
                <h6><i class="fa-solid fa-table-list"></i> Calling Records</h6>
                <span class="pcs-chip">{{ number_format($sheets->total()) }} Records</span>
            </div>

            <div class="pcs-table-wrap">
                <table class="pcs-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Candidate</th>
                            <th>Mobile</th>
                            <th>Company / Position</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th>Manager Remark</th>
                            <th>Feedback</th>
                            <th>Created By</th>
                            <th>Manager</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sheets as $i => $row)
                            <tr>
                                <td class="pcs-num">{{ $sheets->firstItem() + $i }}</td>
                                <td>
                                    <div class="pcs-person">
                                        <div class="pcs-avatar">{{ mb_substr($row->candidate_name ?: '?', 0, 1) }}</div>
                                        <div>
                                            <div class="pcs-name">{{ $row->candidate_name ?: '—' }}</div>
                                            @if ($row->excel_id)
                                                <div class="pcs-sub">Sheet #{{ $row->excel_id }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($row->mobile)
                                        <a href="tel:{{ $row->mobile }}" class="pcs-phone"><i
                                                class="fa-solid fa-phone"></i>{{ $row->mobile }}</a>
                                    @else
                                        <span class="pcs-dash">—</span>
                                    @endif
                                </td>
                                <td class="pcs-nowrap">
                                    <div class="pcs-name">{{ $row->company_name ?: '—' }}</div>
                                    <div class="pcs-sub">{{ $row->position ?: '—' }}</div>
                                </td>
                                <td class="pcs-nowrap">{!! $row->location ? e($row->location) : '<span class="pcs-dash">—</span>' !!}</td>
                                <td>
                                    @if ($row->status)
                                        <span
                                            class="pcs-badge {{ $badgeClass($row->status) }}">{{ $row->status }}</span>
                                    @else
                                        <span class="pcs-dash">—</span>
                                    @endif
                                </td>
                                <td class="pcs-nowrap">{!! $row->reference ? e($row->reference) : '<span class="pcs-dash">—</span>' !!}</td>
                                <td>
                                    <div class="pcs-remark" title="{{ $row->manager_remerk }}">{!! $row->manager_remerk ? e($row->manager_remerk) : '<span class="pcs-dash">—</span>' !!}
                                    </div>
                                </td>
                                <td>
                                    <div class="pcs-remark" title="{{ $row->feedback }}">{!! $row->feedback ? e($row->feedback) : '<span class="pcs-dash">—</span>' !!}</div>
                                </td>
                                <td class="pcs-nowrap">{!! $row->created_by_name ? e($row->created_by_name) : '<span class="pcs-dash">—</span>' !!}</td>
                                <td class="pcs-nowrap">{!! $row->manager_name ? e($row->manager_name) : '<span class="pcs-dash">—</span>' !!}</td>
                                <td class="pcs-nowrap">
                                    @if (!empty($row->created_at))
                                        <div>{{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}</div>
                                        <div class="pcs-sub">
                                            {{ \Carbon\Carbon::parse($row->created_at)->format('h:i A') }}</div>
                                    @else
                                        <span class="pcs-dash">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if (Auth::user()->role == 'admin' || Auth::user()->role == 'senior_manager')
                                        <a class="btn btn-danger btn-sm" href="{{ route('delete-row', $row->id) }}">
                                            Delete
                                        </a>
                                    @else
                                        User not Authrized
                                    @endif

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12">
                                    <div class="pcs-empty">
                                        <i class="fa-solid fa-folder-open"></i>
                                        No calling records found{{ $filterActive ? ' for the selected filters' : '' }}.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($sheets->total() > 0)
                <div class="pcs-foot">
                    <span>Showing <b>{{ $sheets->firstItem() }}</b>–<b>{{ $sheets->lastItem() }}</b> of
                        <b>{{ number_format($sheets->total()) }}</b> records</span>
                    {{ $sheets->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var form = document.getElementById('pcsFilterForm');
            var body = document.getElementById('pcsFilterBody');
            var toggle = document.getElementById('pcsToggle');

            // Filter panel show / hide
            toggle.addEventListener('click', function() {
                var hidden = body.style.display === 'none';
                body.style.display = hidden ? '' : 'none';
                toggle.classList.toggle('collapsed-ic', !hidden);
            });

            // Dropdown / date change hote hi filter apply
            form.querySelectorAll('select, input[type="date"]').forEach(function(el) {
                el.addEventListener('change', function() {
                    form.submit();
                });
            });
        });
    </script>
@endsection
