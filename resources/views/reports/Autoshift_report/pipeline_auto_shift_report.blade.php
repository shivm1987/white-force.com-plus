@extends('master.master')
@section('title', 'Auto Shift Report')
@section('content')

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">

    <style>
        :root {
            --pas-primary: #3F3EED;
            --pas-primary-2: #6b6bff;
            --pas-teal: #0ea5a4;
            --pas-amber: #F6A609;
            --pas-success: #2faa57;
            --pas-danger: #FF4C61;
            --pas-violet: #7c3aed;
            --pas-slate: #64748b;
            --pas-card: #ffffff;
            --pas-card-2: #f6f7fd;
            --pas-head: #1c1f2e;
            --pas-text: #2b2e3f;
            --pas-body: #5b6275;
            --pas-border: #ecedf6;
            --pas-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
            --pas-shadow-lg: 0 1px 2px rgba(20, 25, 50, .05), 0 30px 60px -30px rgba(40, 45, 120, .45);
        }

        html[data-theme="dark"] {
            --pas-slate: #94a3b8;
            --pas-card: #151A24;
            --pas-card-2: #1b2230;
            --pas-head: #e8edf7;
            --pas-text: #e8edf7;
            --pas-body: #9aa6bb;
            --pas-border: #262c3c;
        }

        .pas-wrap {
            color: var(--pas-body);
            width: 90%;
            margin: 6.3% auto 20px 8% !important;
        }

        .pas-wrap,
        .pas-wrap p,
        .pas-wrap span,
        .pas-wrap label,
        .pas-wrap a,
        .pas-wrap button,
        .pas-wrap input,
        .pas-wrap select,
        .pas-wrap td,
        .pas-wrap th {
            font-family: "Poppins", sans-serif;
        }

        @keyframes pasFade {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .pas-anim {
            animation: pasFade .5s cubic-bezier(.2, .7, .3, 1) both;
        }

        /* ── hero ── */
        .pas-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 28px 32px 78px;
            background: radial-gradient(120% 160% at 100% 0%, #14b8a6 0%, transparent 45%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .6);
        }

        .pas-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .55;
        }

        .pas-hero-inner {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .pas-hero-ic {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .18);
            border: 1.5px solid rgba(255, 255, 255, .35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .pas-hero-ic i {
            color: #fff !important;
        }

        .pas-hero h4 {
            color: #fff;
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            font-family: "Space Grotesk", sans-serif;
        }

        .pas-hero p {
            color: rgba(255, 255, 255, .9);
            margin: 3px 0 0;
            font-size: 12.5px;
        }

        /* ── tiles ── */
        .pas-kpi-grid {
            position: relative;
            z-index: 3;
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 14px;
            margin: -54px 18px 20px;
        }

        .pas-kpi {
            background: var(--pas-card);
            border-radius: 14px;
            border: 1px solid var(--pas-border);
            border-top: 4px solid var(--kc);
            padding: 15px;
            box-shadow: var(--pas-shadow);
            text-decoration: none !important;
            display: block;
            transition: box-shadow .2s, transform .2s;
        }

        a.pas-kpi:hover {
            box-shadow: var(--pas-shadow-lg);
            transform: translateY(-3px);
        }

        .pas-kpi.on {
            box-shadow: 0 0 0 2px var(--kc), var(--pas-shadow-lg);
        }

        .pas-kpi-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .pas-kpi-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            background: rgba(0, 0, 0, .06);
            background: color-mix(in srgb, var(--kc) 14%, var(--pas-card));
        }

        .pas-kpi-icon i {
            color: var(--kc) !important;
        }

        .pas-kpi-val {
            font-size: 26px;
            font-weight: 700;
            color: var(--pas-head);
            line-height: 1;
            font-family: "Space Grotesk", sans-serif;
        }

        .pas-kpi-lbl {
            font-size: 12.5px;
            color: var(--pas-head);
            margin-top: 10px;
            font-weight: 600;
        }

        .pas-kpi-sub {
            font-size: 11px;
            color: var(--pas-body);
        }

        /* ── cards ── */
        .pas-card {
            background: var(--pas-card);
            border-radius: 16px;
            border: 1px solid var(--pas-border);
            box-shadow: var(--pas-shadow);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .pas-filter {
            padding: 18px 20px;
            display: flex;
            gap: 12px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .pas-fg {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1 1 130px;
            max-width: 190px;
        }

        .pas-fg.wide {
            flex-basis: 190px;
            max-width: 250px;
        }

        .pas-fg label {
            font-size: 12px;
            font-weight: 500;
            color: var(--pas-head);
            margin: 0;
        }

        .pas-fg input,
        .pas-fg select {
            width: 100%;
            border: 1px solid var(--pas-border) !important;
            border-radius: 10px !important;
            padding: 8px 12px !important;
            font-size: 13px !important;
            color: var(--pas-text) !important;
            background: var(--pas-card-2) !important;
            outline: none;
            height: 42px;
        }

        .pas-fg input:focus,
        .pas-fg select:focus {
            border-color: var(--pas-primary) !important;
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12);
        }

        .pas-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 0 22px;
            height: 42px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none !important;
            background: linear-gradient(135deg, var(--pas-primary), var(--pas-primary-2));
            color: #fff !important;
            box-shadow: 0 10px 20px -10px rgba(63, 62, 237, .7);
        }

        .pas-btn--ghost {
            background: var(--pas-card-2);
            color: var(--pas-text) !important;
            box-shadow: none;
            border-color: var(--pas-border);
        }

        /* ── table ── */
        .pas-card-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding: 14px 20px;
            background: var(--pas-card-2);
            border-bottom: 1px solid var(--pas-border);
            font-size: 14px;
            font-weight: 600;
            color: var(--pas-head);
        }

        .pas-table-wrap {
            overflow-x: auto;
        }

        .pas-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pas-table thead tr {
            background: linear-gradient(115deg, #1c1f4a, #2b2ad6);
        }

        .pas-table thead th {
            padding: 13px 16px;
            font-size: 12.5px;
            font-weight: 600;
            color: #fff;
            white-space: nowrap;
            border: none;
            text-align: left;
        }

        .pas-table tbody tr {
            border-bottom: 1px solid var(--pas-border);
            transition: background .15s;
        }

        .pas-table tbody tr:last-child {
            border-bottom: none;
        }

        .pas-table tbody tr:hover {
            background: var(--pas-card-2);
        }

        .pas-table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            color: var(--pas-text);
            border: none;
            font-size: 13px;
        }

        .pas-strong {
            font-weight: 600;
            color: var(--pas-head);
        }

        .pas-sub {
            font-size: 11.5px;
            color: var(--pas-body);
            margin-top: 2px;
            white-space: nowrap;
        }

        .pas-pos {
            color: var(--pas-head);
            font-weight: 500;
            text-decoration: none !important;
        }

        .pas-pos:hover {
            color: var(--pas-primary);
        }

        .pas-arrow {
            color: var(--pas-primary);
            font-size: 15px;
            text-align: center;
        }

        .pas-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
            color: var(--kc);
            background: rgba(0, 0, 0, .05);
            background: color-mix(in srgb, var(--kc) 13%, var(--pas-card));
        }

        .pas-pill.dot::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .pas-empty {
            text-align: center;
            padding: 52px 20px !important;
        }

        .pas-pagi {
            padding: 14px 20px;
            border-top: 1px solid var(--pas-border);
        }

        @media (max-width:1200px) {
            .pas-kpi-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width:700px) {
            .pas-kpi-grid {
                grid-template-columns: 1fr 1fr;
                margin-left: 10px;
                margin-right: 10px;
            }

            .pas-fg,
            .pas-fg.wide {
                max-width: none;
            }
        }
    </style>

    @php
        $stage = request('stage');
        $q = fn($extra) => url()->current() . '?' . http_build_query(array_filter(array_merge(request()->except('page', 'stage'), $extra)));

        // stage group => [label, color]
        $stageMeta = [
            'sourcing' => ['Sourcing', 'var(--pas-teal)'],
            'in_process' => ['In Process', 'var(--pas-primary)'],
            'joined' => ['Joined', 'var(--pas-success)'],
            'dropped' => ['Dropped Again', 'var(--pas-danger)'],
            'removed' => ['Removed', 'var(--pas-slate)'],
        ];

        $tiles = [
            [null, 'Total Shifted', $stats['added'] . ' new opening · ' . $stats['reopened'] . ' reopened', $stats['total'], 'var(--pas-violet)', 'fa-right-left'],
            [null, 'Unique Candidates', 'Different candidates', $stats['candidates'], 'var(--pas-amber)', 'fa-user-group'],
            ['sourcing', 'Still in Sourcing', 'No action taken yet', $stats['sourcing'], 'var(--pas-teal)', 'fa-hourglass-half'],
            ['in_process', 'In Process', 'Telephonic to Offered', $stats['in_process'], 'var(--pas-primary)', 'fa-spinner'],
            ['joined', 'Joined', 'Converted after shift', $stats['joined'], 'var(--pas-success)', 'fa-circle-check'],
            ['dropped', 'Dropped Again', 'Not attend / rejected / backout', $stats['dropped'], 'var(--pas-danger)', 'fa-circle-xmark'],
        ];
    @endphp

    <div class="pas-wrap">

        <div class="pas-hero pas-anim">
            <div class="pas-hero-inner">
                <div class="pas-hero-ic"><i class="fa-solid fa-arrows-rotate"></i></div>
                <div>
                    <h4>Not Attend Auto Shift Report</h4>
                    <p>Candidates moved automatically from Not Attend to Sourcing when the same position opened again in
                        the same city.</p>
                </div>
            </div>
        </div>

        {{-- ============ TILES ============ --}}
        <div class="pas-kpi-grid">
            @foreach ($tiles as [$key, $label, $sub, $val, $color, $icon])
                @php $tag = $key ? 'a' : 'div'; @endphp
                <{{ $tag }} @if ($key) href="{{ $q(['stage' => $stage === $key ? null : $key]) }}" @endif
                    class="pas-kpi pas-anim {{ $key && $stage === $key ? 'on' : '' }}" style="--kc:{{ $color }}">
                    <div class="pas-kpi-top">
                        <div class="pas-kpi-val">{{ number_format($val) }}</div>
                        <div class="pas-kpi-icon"><i class="fa-solid {{ $icon }}"></i></div>
                    </div>
                    <div class="pas-kpi-lbl">{{ $label }}</div>
                    <div class="pas-kpi-sub">{{ $sub }}</div>
                </{{ $tag }}>
            @endforeach
        </div>

        {{-- ============ FILTER ============ --}}
        <div class="pas-card pas-anim">
            <form method="GET" action="{{ url()->current() }}" class="pas-filter">
                <div class="pas-fg">
                    <label for="pasFrom">From Date</label>
                    <input type="date" name="from_date" id="pasFrom" value="{{ request('from_date') }}">
                </div>
                <div class="pas-fg">
                    <label for="pasTo">To Date</label>
                    <input type="date" name="to_date" id="pasTo" value="{{ request('to_date') }}">
                </div>
                <div class="pas-fg">
                    <label for="pasAction">Shift Type</label>
                    <select name="action" id="pasAction">
                        <option value="">All</option>
                        <option value="added" {{ request('action') === 'added' ? 'selected' : '' }}>New Opening</option>
                        <option value="reopened" {{ request('action') === 'reopened' ? 'selected' : '' }}>Reopened
                        </option>
                    </select>
                </div>
                <div class="pas-fg">
                    <label for="pasStage">Current Stage</label>
                    <select name="stage" id="pasStage">
                        <option value="">All</option>
                        @foreach (['sourcing', 'in_process', 'joined', 'dropped'] as $key)
                            <option value="{{ $key }}" {{ $stage === $key ? 'selected' : '' }}>
                                {{ $stageMeta[$key][0] }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($isSenior)
                    <div class="pas-fg">
                        <label for="pasBy">Shifted By</label>
                        <select name="shifted_by" id="pasBy">
                            <option value="">All</option>
                            @foreach ($shifters as $s)
                                <option value="{{ $s->id }}" {{ request('shifted_by') == $s->id ? 'selected' : '' }}>
                                    {{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="pas-fg wide">
                    <label for="pasSearch">Search</label>
                    <input type="text" name="search" id="pasSearch" value="{{ request('search') }}"
                        placeholder="Candidate, mobile, position or city">
                </div>
                <button type="submit" class="pas-btn">Filter</button>
                <a href="{{ url()->current() }}" class="pas-btn pas-btn--ghost">Reset</a>
            </form>
        </div>

        {{-- ============ TABLE ============ --}}
        <div class="pas-card pas-anim">
            <div class="pas-card-hdr">
                <div>Shift History</div>
                <div>{{ number_format($rows->total()) }} records</div>
            </div>

            <div class="pas-table-wrap">
                <table class="pas-table">
                    <thead>
                        <tr>
                            <th style="width:60px">S.No.</th>
                            <th>Candidate</th>
                            <th>Moved From (Not Attend)</th>
                            <th></th>
                            <th>Moved To (Sourcing)</th>
                            <th>Type</th>
                            <th>Shifted By</th>
                            <th>Current Stage</th>
                            <th>Shifted On</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $i => $r)
                            <tr>
                                <td>{{ $rows->firstItem() + $i }}</td>
                                <td>
                                    <div class="pas-strong">{{ $r->candidate_name ?: 'Unknown Candidate' }}</div>
                                    <div class="pas-sub">{{ $r->mobile ?: '—' }}</div>
                                </td>
                                <td>
                                    <a class="pas-pos" href="{{ url('position/pipeline/' . $r->from_position_id) }}"
                                        target="_blank">{{ $r->from_name ?: 'Position #' . $r->from_position_id }}</a>
                                    <div class="pas-sub">#{{ $r->from_position_id }} · {{ $r->from_city ?: '—' }}</div>
                                </td>
                                <td class="pas-arrow"><i class="fa-solid fa-arrow-right"></i></td>
                                <td>
                                    <a class="pas-pos" href="{{ url('position/pipeline/' . $r->to_position_id) }}"
                                        target="_blank">{{ $r->to_name ?: 'Position #' . $r->to_position_id }}</a>
                                    <div class="pas-sub">#{{ $r->to_position_id }} · {{ $r->to_city ?: '—' }}</div>
                                </td>
                                <td>
                                    <span class="pas-pill"
                                        style="--kc:{{ $r->action === 'added' ? 'var(--pas-violet)' : 'var(--pas-amber)' }}">
                                        {{ $r->action === 'added' ? 'New Opening' : 'Reopened' }}
                                    </span>
                                </td>
                                <td>{{ $r->shifted_by_name ?: 'System' }}</td>
                                <td>
                                    <span class="pas-pill dot"
                                        style="--kc:{{ $stageMeta[$r->stage_group][1] }}">{{ $r->stage_label }}</span>
                                </td>
                                <td>
                                    <div style="white-space:nowrap">{{ $r->shifted_on->format('d M Y') }}</div>
                                    <div class="pas-sub">{{ $r->shifted_on->format('h:i A') }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="pas-empty">No auto-shifted candidates found for this filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($rows->hasPages())
                <div class="pas-pagi">{{ $rows->links() }}</div>
            @endif
        </div>

    </div>
@endsection
