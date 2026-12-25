@extends('partner_master.master')
@section('title', 'Franchise List')
@section('content')

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap">

    <style>
        /* FRANCHISE LIST — op- design system (light + dark) */
        :root {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-amber: #F6A609;
            --op-success: #2faa57;
            --op-danger: #FF4C61;
            --op-slate: #64748b;
            --pfl-card: #ffffff;
            --pfl-card-2: #f6f7fd;
            --pfl-head: #1c1f2e;
            --pfl-text: #2b2e3f;
            --pfl-body: #1a202d;
            --pfl-border: #ecedf6;
            --pfl-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
            --pfl-shadow-lg: 0 1px 2px rgba(20, 25, 50, .05), 0 30px 60px -30px rgba(40, 45, 120, .45);
        }

        html[data-theme="dark"] {
            --op-slate: #94a3b8;
            --pfl-card: #151A24;
            --pfl-card-2: #1b2230;
            --pfl-head: #e8edf7;
            --pfl-text: #e8edf7;
            --pfl-body: #9aa6bb;
            --pfl-border: #262c3c;
        }

        .pfl-wrap {
            color: var(--pfl-body);
            width: 90%;
            margin: 6.3% auto 20px 8% !important;
        }

        .pfl-wrap,
        .pfl-wrap p,
        .pfl-wrap span,
        .pfl-wrap label,
        .pfl-wrap small,
        .pfl-wrap a,
        .pfl-wrap button,
        .pfl-wrap input,
        .pfl-wrap select,
        .pfl-wrap td,
        .pfl-wrap th {
            font-family: "Poppins", sans-serif;
        }

        @keyframes pflFade {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .pfl-anim {
            animation: pflFade .5s cubic-bezier(.2, .7, .3, 1) both;
        }

        /* ── hero ── */
        .pfl-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 28px 32px 76px;
            background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .6);
        }

        .pfl-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .55;
        }

        .pfl-hero-inner {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .pfl-hero-ic {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .18);
            border: 1.5px solid rgba(255, 255, 255, .35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
        }

        .pfl-hero-ic i {
            color: #fff !important;
        }

        .pfl-hero h4 {
            color: #fff;
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            font-family: "Space Grotesk", sans-serif;
        }

        .pfl-hero p {
            color: rgba(255, 255, 255, .9);
            margin: 3px 0 0;
            font-size: 12.5px;
        }

        /* ── KPI cards (clickable filter) ── */
        .pfl-kpi-grid {
            position: relative;
            z-index: 3;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin: -52px 18px 20px;
        }

        .pfl-kpi-card {
            background: var(--pfl-card);
            border-radius: 14px;
            border: 1px solid var(--pfl-border);
            border-top: 4px solid var(--kc);
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 13px;
            box-shadow: var(--pfl-shadow);
            text-decoration: none !important;
            transition: box-shadow .2s, transform .2s;
        }

        .pfl-kpi-card:hover {
            box-shadow: var(--pfl-shadow-lg);
            transform: translateY(-3px);
        }

        .pfl-kpi-card.on {
            border-color: var(--kc);
            box-shadow: 0 0 0 2px var(--kc), var(--pfl-shadow-lg);
        }

        .pfl-kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            background: rgba(0, 0, 0, .06);
            background: color-mix(in srgb, var(--kc) 14%, var(--pfl-card));
        }

        .pfl-kpi-icon i {
            color: var(--kc) !important;
        }

        .pfl-kpi-val {
            font-size: 26px;
            font-weight: 700;
            color: var(--pfl-head);
            line-height: 1;
            font-family: "Space Grotesk", sans-serif;
        }

        .pfl-kpi-lbl {
            font-size: 12.5px;
            color: var(--pfl-head);
            margin-top: 5px;
            font-weight: 600;
        }

        .pfl-kpi-sub {
            font-size: 11px;
            color: var(--pfl-body);
            opacity: .75;
        }

        /* ── cards ── */
        .pfl-card {
            background: var(--pfl-card);
            border-radius: 16px;
            border: 1px solid var(--pfl-border);
            box-shadow: var(--pfl-shadow);
            margin-bottom: 20px;
            overflow: hidden;
        }

        /* ── filter ── */
        .pfl-filter {
            padding: 18px 20px;
            display: flex;
            gap: 14px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .pfl-fg {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1 1 200px;
            max-width: 280px;
        }

        .pfl-fg label {
            font-size: 12px;
            font-weight: 500;
            color: var(--pfl-head);
            margin: 0;
        }

        .pfl-fg input,
        .pfl-fg select {
            width: 100%;
            border: 1px solid var(--pfl-border) !important;
            border-radius: 10px !important;
            padding: 9px 13px !important;
            font-size: 13px !important;
            color: var(--pfl-text) !important;
            background: var(--pfl-card-2) !important;
            outline: none;
            height: 42px;
        }

        .pfl-fg input:focus,
        .pfl-fg select:focus {
            border-color: var(--op-primary) !important;
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12);
        }

        .pfl-btn {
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
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            box-shadow: 0 10px 20px -10px rgba(63, 62, 237, .7);
        }

        .pfl-btn--ghost {
            background: var(--pfl-card-2);
            color: var(--pfl-text);
            box-shadow: none;
            border-color: var(--pfl-border);
        }

        /* ── table ── */
        .pfl-card-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding: 14px 20px;
            background: var(--pfl-card-2);
            border-bottom: 1px solid var(--pfl-border);
            font-size: 14px;
            font-weight: 600;
            color: var(--pfl-head);
        }

        .pfl-table-wrap {
            overflow-x: auto;
        }

        .pfl-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pfl-table thead tr {
            background: linear-gradient(115deg, #1c1f4a, #2b2ad6);
        }

        .pfl-table thead th {
            padding: 13px 18px;
            font-size: 12.5px;
            font-weight: 600;
            color: #fff;
            white-space: nowrap;
            border: none;
            text-align: left;
        }

        .pfl-table tbody tr {
            border-bottom: 1px solid var(--pfl-border);
            transition: background .15s;
        }

        .pfl-table tbody tr:last-child {
            border-bottom: none;
        }

        .pfl-table tbody tr:hover {
            background: var(--pfl-card-2);
        }

        .pfl-table tbody td {
            padding: 12px 18px;
            vertical-align: middle;
            color: var(--pfl-text);
            border: none;
            font-size: 13.5px;
        }

        .pfl-table .num {
            text-align: right;
            font-weight: 600;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .pfl-name {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            color: var(--pfl-head);
        }

        .pfl-av {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .pfl-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--kc);
            background: rgba(0, 0, 0, .05);
            background: color-mix(in srgb, var(--kc) 13%, var(--pfl-card));
        }

        .pfl-pill::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .pfl-last {
            font-size: 11px;
            margin-top: 4px;
            opacity: .75;
            white-space: nowrap;
        }

        .pfl-empty {
            text-align: center;
            padding: 52px 20px !important;
        }

        .pfl-pagi {
            padding: 14px 20px;
            border-top: 1px solid var(--pfl-border);
        }

        @media (max-width:1100px) {
            .pfl-kpi-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width:700px) {
            .pfl-kpi-grid {
                grid-template-columns: 1fr 1fr;
                margin-left: 10px;
                margin-right: 10px;
            }

            .pfl-fg {
                max-width: none;
            }
        }
    </style>

    @php
        // key => [label, card sub-text, color, icon]
        $statusMeta = [
            'all' => ['Total Franchises', 'All users', 'var(--op-primary)', 'fa-users'],
            'active' => ['Active', 'Worked in last 90 days', 'var(--op-success)', 'fa-circle-check'],
            'inactive' => ['Inactive', 'No work for 90–180 days', 'var(--op-amber)', 'fa-triangle-exclamation'],
            'deactive' => ['Deactive', 'No work for 180+ days', 'var(--op-danger)', 'fa-circle-xmark'],
            'leave' => ['Leave', 'Account turned off', 'var(--op-slate)', 'fa-user-slash'],
        ];
    @endphp

    <div class="pfl-wrap">

        <div class="pfl-hero pfl-anim">
            <div class="pfl-hero-inner">
                <div class="pfl-hero-ic"><i class="fa-solid fa-building-user"></i></div>
                <div>
                    <h4>Franchise List</h4>
                    <p>Status is based on the last batch header work date. Click a card to filter the list.</p>
                </div>
            </div>
        </div>

        {{-- ============ CARDS ============ --}}
        <div class="pfl-kpi-grid">
            @foreach ($statusMeta as $key => [$label, $sub, $color, $icon])
                <a href="{{ url()->current() }}?{{ http_build_query(array_filter(['status' => $key, 'month' => $month, 'franchise' => $franchise])) }}"
                    class="pfl-kpi-card pfl-anim {{ $status === $key ? 'on' : '' }}" style="--kc:{{ $color }}">
                    <div class="pfl-kpi-icon"><i class="fa-solid {{ $icon }}"></i></div>
                    <div>
                        <div class="pfl-kpi-val">{{ $stats[$key] }}</div>
                        <div class="pfl-kpi-lbl">{{ $label }}</div>
                        <div class="pfl-kpi-sub">{{ $sub }}</div>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- ============ FILTER ============ --}}
        <div class="pfl-card pfl-anim">
            <form method="GET" action="{{ url()->current() }}" id="pflFilterForm" class="pfl-filter">
                <div class="pfl-fg">
                    <label for="pflStatus">Status</label>
                    <select name="status" id="pflStatus">
                        @foreach ($statusMeta as $key => $meta)
                            <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>
                                {{ $key === 'all' ? 'All' : $meta[0] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pfl-fg">
                    <label for="pflFranchise">Franchise</label>
                    <select name="franchise" id="pflFranchise">
                        <option value="">All Franchises</option>
                        @foreach ($franchiseOptions as $opt)
                            <option value="{{ $opt->id }}" {{ $franchise == $opt->id ? 'selected' : '' }}>
                                {{ $opt->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pfl-fg">
                    <label for="month">Joining Date (Total Joining / Business)</label>
                    <input name="month" id="month" class="datepicker" autocomplete="off"
                        placeholder="Select From-To Date" value="{{ $month }}">
                </div>

                <button type="submit" class="pfl-btn">Filter</button>
                <a href="{{ url()->current() }}" class="pfl-btn pfl-btn--ghost">Reset</a>
            </form>
        </div>

        {{-- ============ TABLE ============ --}}
        <div class="pfl-card pfl-anim">
            <div class="pfl-card-hdr">
                <div>Franchise Report, active first, ranked by Total Business</div>
                <div>{{ $franchises->total() }} records</div>
            </div>

            <div class="pfl-table-wrap">
                <table class="pfl-table">
                    <thead>
                        <tr>
                            <th style="width:70px">S.No.</th>
                            <th>Franchise Name</th>
                            <th>Joined On</th>
                            <th>Status</th>
                            <th class="num">Total Joining</th>
                            <th class="num">Total Business</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($franchises as $i => $f)
                            <tr>
                                <td>{{ $franchises->firstItem() + $i }}</td>
                                <td>
                                    <div class="pfl-name">
                                        <div class="pfl-av">{{ mb_strtoupper(mb_substr($f->name, 0, 1)) }}</div>
                                        {{ $f->name }}
                                    </div>
                                </td>
                                <td style="white-space:nowrap">
                                    {{ $f->created_at ? \Carbon\Carbon::parse($f->created_at)->format('d M Y') : '—' }}
                                </td>
                                <td>
                                    <span class="pfl-pill"
                                        style="--kc:{{ $statusMeta[$f->f_status][2] }}">{{ $statusMeta[$f->f_status][0] }}</span>
                                    <div class="pfl-last">
                                        {{ $f->last_work_date ? 'Last work: ' . \Carbon\Carbon::parse($f->last_work_date)->format('d M Y') : 'Never worked' }}
                                    </div>
                                </td>
                                <td class="num">{{ $f->joining_count }}</td>
                                <td class="num" style="color:var(--op-success)">
                                    {{ $f->total_business > 0 ? '₹' . number_format($f->total_business) : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="pfl-empty">No franchise found for this filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($franchises->hasPages())
                <div class="pfl-pagi">{{ $franchises->links() }}</div>
            @endif
        </div>

    </div>

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.css" />
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.min.js"></script>

    <script>
        $('#pflStatus, #pflFranchise').on('change', function() {
            document.getElementById('pflFilterForm').submit();
        });

        $('.datepicker').daterangepicker({
            autoUpdateInput: false,
            locale: {
                format: 'DD/MM/YYYY',
                cancelLabel: 'Clear',
                applyLabel: 'Apply'
            }
        });

        $('.datepicker').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
            document.getElementById('pflFilterForm').submit();
        });

        $('.datepicker').on('cancel.daterangepicker', function() {
            $(this).val('');
        });
    </script>
@endsection
