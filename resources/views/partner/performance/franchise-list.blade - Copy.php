@extends('partner_master.master')
@section('title', 'Franchise List')
@section('content')

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap">

    <style>
        /* ============================================================
                                                                                                                                                                                                                               FRANCHISE LIST  —  op- design system (light + dark)
                                                                                                                                                                                                                            ============================================================ */
        :root {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #1f9e86;
            --op-amber: #F6A609;
            --op-success: #2faa57;
            --op-danger: #FF4C61;
            --pfl-card: #ffffff;
            --pfl-card-2: #f6f7fd;
            --pfl-head: #1c1f2e;
            --pfl-text: #2b2e3f;
            --pfl-body: #1a202d;
            --pfl-border: #ecedf6;
            --nfl-ttone: #0045ff;
            --rr-seter: #1027f4;
            --pfl-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
            --pfl-shadow-lg: 0 1px 2px rgba(20, 25, 50, .05), 0 30px 60px -30px rgba(40, 45, 120, .45);
        }

        html[data-theme="dark"] {
            --pfl-card: #151A24;
            --pfl-card-2: #1b2230;
            --pfl-head: #e8edf7;
            --pfl-text: #e8edf7;
            --pfl-body: #9aa6bb;
            --rr-seter: white;
            --nfl-ttone: white;
            --pfl-border: #262c3c;
        }

        .pfl-wrap {
            padding: 0 0;
            color: var(--pfl-body);
            width: 90%;
            margin: 6.3% auto !important;
            margin-bottom: 20px !important;
            margin-left: 8% !important;
        }

        .pfl-wrap h1,
        .pfl-wrap h2,
        .pfl-wrap h3,
        .pfl-wrap h4,
        .pfl-wrap h5,
        .pfl-wrap h6,
        .pfl-wrap strong,
        .pfl-wrap b {
            color: var(--pfl-head);
            font-weight: 600;
            letter-spacing: -.2px;
            font-family: "Space Grotesk", sans-serif;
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
            opacity: 0;
            animation: pflFade .5s cubic-bezier(.2, .7, .3, 1) forwards;
        }

        @keyframes pflDotFloat {

            0%,
            100% {
                transform: translateY(0);
                opacity: .5;
            }

            50% {
                transform: translateY(-8px);
                opacity: 1;
            }
        }

        /* ── hero ── */
        .pfl-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 26px 32px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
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
            mix-blend-mode: overlay;
        }

        .pfl-hero-dot {
            position: absolute;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #fff;
            z-index: 2;
            animation: pflDotFloat 3s ease-in-out infinite;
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

        .pfl-hero h4 {
            color: #fff;
            margin: 0;
            font-size: 20px;
        }

        .pfl-hero p {
            color: rgba(255, 255, 255, .88);
            margin: 3px 0 0;
            font-size: 12.5px;
        }

        /* ── tab pills ── */
        .pfl-tabs {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .pfl-tab {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            color: #fff;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .28);
            text-decoration: none;
            transition: .2s;
        }

        .pfl-tab:hover {
            background: rgba(255, 255, 255, .24);
            color: #fff;
        }

        .pfl-tab.active {
            background: #fff;
            color: var(--op-primary);
            border-color: transparent;
        }

        .pfl-tab .tc {
            background: rgba(0, 0, 0, .12);
            border-radius: 20px;
            padding: 1px 8px;
            font-size: 10.5px;
            font-weight: 700;
        }

        .pfl-tab.active .tc {
            background: rgba(63, 62, 237, .12);
            color: var(--op-primary);
        }

        /* ── filter card ── */
        .pfl-card {
            background: var(--pfl-card);
            border-radius: 16px;
            border: 1px solid var(--pfl-border);
            box-shadow: var(--pfl-shadow);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .pfl-filter-body {
            padding: 18px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        .pfl-view-toggle {
            display: inline-flex;
            background: var(--pfl-card-2);
            border: 1px solid var(--pfl-border);
            border-radius: 999px;
            padding: 4px;
            gap: 2px;
            margin-bottom: 14px;
        }

        .pfl-view-toggle a {
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--pfl-body);
            text-decoration: none;
            transition: .2s;
        }

        .pfl-view-toggle a.active {
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            box-shadow: 0 8px 16px -8px rgba(63, 62, 237, .6);
        }

        .pfl-filter-row {
            display: flex;
            gap: 12px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .pfl-range-hint {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: var(--pfl-body);
            font-weight: 500;
            background: var(--pfl-card-2);
            border: 1px solid var(--pfl-border);
            border-radius: 10px;
            padding: 9px 13px;
            margin-top: 12px;
        }

        .pfl-range-hint i {
            color: var(--op-primary);
        }

        .pfl-range-hint b {
            color: var(--pfl-head);
            font-weight: 700;
        }

        .pfl-range-hint .pfl-inprogress {
            color: #b5790a;
            font-weight: 600;
            margin-left: 4px;
        }

        html[data-theme="dark"] .pfl-range-hint .pfl-inprogress {
            color: #ffc24c;
        }

        .pfl-fg {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .pfl-fg label {
            font-size: 11px;
            font-weight: 500;
            color: var(--nfl-ttone);
            letter-spacing: 0.3px;
            margin-left: 5px;
        }

        .pfl-fg input,
        .pfl-fg select {
            border: 1px solid var(--pfl-border) !important;
            border-radius: 10px !important;
            padding: 9px 13px !important;
            font-size: 13px !important;
            color: var(--pfl-text) !important;
            background: var(--pfl-card-2) !important;
            outline: none;
            min-height: 40px;
            transition: border-color .2s, box-shadow .2s;
        }

        .pfl-fg input:focus,
        .pfl-fg select:focus {
            border-color: var(--op-primary) !important;
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12);
        }

        .pfl-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            min-height: 40px;
            text-decoration: none;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            box-shadow: 0 10px 20px -10px rgba(63, 62, 237, .7);
            transition: transform .2s, filter .2s;
        }

        .pfl-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            filter: brightness(1.05);
        }

        .pfl-btn--ghost {
            background: var(--pfl-card-2);
            color: var(--pfl-text);
            box-shadow: none;
            border: 1px solid var(--pfl-border);
        }

        .pfl-btn--ghost:hover {
            color: var(--pfl-text);
            background: var(--pfl-border);
        }

        /* ── KPI grid ── */
        .pfl-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .pfl-kpi-card {
            position: relative;
            overflow: hidden;
            background: var(--pfl-card);
            border-radius: 14px;
            border: 1px solid var(--pfl-border);
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: var(--pfl-shadow);
            transition: box-shadow .2s, transform .2s;
        }

        .pfl-kpi-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--kc, var(--op-primary));
        }

        .pfl-kpi-card:hover {
            box-shadow: var(--pfl-shadow-lg);
            transform: translateY(-2px);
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
            color: var(--kc, var(--op-primary)) !important;
            background: rgba(0, 0, 0, .06);
            /* static fallback for browsers without color-mix() */
            background: color-mix(in srgb, var(--kc, var(--op-primary)) 14%, var(--pfl-card));
        }

        .pfl-kpi-icon i {
            color: inherit !important;
        }

        .pfl-kpi-val {
            font-size: 24px;
            font-weight: 700;
            color: var(--pfl-head);
            line-height: 1;
            letter-spacing: -.3px;
            font-family: "Space Grotesk", sans-serif;
        }

        .pfl-kpi-lbl {
            font-size: 10.5px;
            color: var(--pfl-body);
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-weight: 500;
        }

        /* ── main card ── */
        .pfl-card-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            background: var(--pfl-card-2);
            border-bottom: 1px solid var(--pfl-border);
            flex-wrap: wrap;
            gap: 10px;
        }

        .pfl-card-hdr-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            color: var(--pfl-head);
        }

        .pfl-hdr-ico {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: rgba(63, 62, 237, .1);
            color: var(--op-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .pfl-search-box {
            position: relative;
        }

        .pfl-search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--pfl-body);
            font-size: 12px;
        }

        .pfl-search-box input {
            border: 1px solid var(--pfl-border);
            border-radius: 999px;
            padding: 8px 14px 8px 32px;
            font-size: 12.5px;
            background: var(--pfl-card);
            color: var(--pfl-text);
            outline: none;
            min-width: 220px;
        }

        .pfl-search-box input:focus {
            border-color: var(--op-primary);
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12);
        }

        /* ── table ── */
        .pfl-table-wrap {
            overflow-x: auto;
        }

        .pfl-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pfl-table thead tr {
            background: var(--pfl-card-2);
            border-bottom: 2px solid var(--pfl-border);
        }

        .pfl-table thead th {
            padding: 11px 18px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--pfl-body);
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

        .pfl-table tbody tr.pfl-podium {
            background: color-mix(in srgb, var(--op-amber) 4%, var(--pfl-card));
        }

        .pfl-table tbody td {
            padding: 12px 18px;
            vertical-align: middle;
            color: var(--pfl-text);
            border: none;
            font-size: 13.5px;
        }

        /* ── rank badge ── */
        .pfl-rank {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-weight: 600;
            font-size: 12.5px;
            color: var(--pfl-body);
            width: 34px;
        }

        .pfl-rank i {
            font-size: 15px;
        }

        .pfl-rank--1 i {
            color: #F6A609 !important;
        }

        .pfl-rank--2 i {
            color: #9aa3b2 !important;
        }

        .pfl-rank--3 i {
            color: #c9793f !important;
        }

        .pfl-rank--4 i,
        .pfl-rank--5 i {
            color: var(--op-primary) !important;
            font-size: 12px;
        }

        /* ── avatar ── */
        .pfl-av {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(63, 62, 237, .1);
            color: var(--op-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .pfl-av img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ── pills ── */
        .pfl-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 999px;
            padding: 4px 11px;
            font-size: 11.5px;
            font-weight: 600;
        }

        .pfl-pill.grn {
            background: rgba(47, 170, 87, .1);
            color: var(--op-success);
        }

        .pfl-pill.amb {
            background: rgba(246, 166, 9, .12);
            color: #b5790a;
        }

        html[data-theme="dark"] .pfl-pill.amb {
            color: #ffc24c;
        }

        .pfl-pill.red {
            background: rgba(255, 76, 97, .1);
            color: var(--op-danger);
        }

        .pfl-pill.blu {
            background: rgba(63, 62, 237, .1);
            color: var(--op-primary);
        }

        .pfl-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .pfl-last-active {
            font-size: 10.5px;
            color: var(--pfl-body);
            display: block;
            margin-top: 3px;
        }

        /* ── empty / pagination ── */
        .pfl-empty {
            text-align: center;
            padding: 52px 20px;
            color: var(--pfl-body);
        }

        .pfl-empty i {
            font-size: 38px;
            display: block;
            margin-bottom: 10px;
            opacity: .3;
        }

        .pfl-empty p {
            font-size: 13.5px;
            margin: 0;
        }

        .pfl-pagi {
            padding: 14px 20px;
            border-top: 1px solid var(--pfl-border);
        }

        @media (max-width:900px) {
            .pfl-kpi-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width:480px) {
            .pfl-kpi-grid {
                grid-template-columns: 1fr;
            }

            .pfl-tabs {
                gap: 4px;
            }
        }
    </style>

    <div class="pfl-wrap">

        <div class="pfl-hero pfl-anim" style="animation-delay:.02s">
            <div class="pfl-hero-dot" style="top:20%; left:6%; animation-delay:.2s"></div>
            <div class="pfl-hero-dot" style="width:8px; height:8px; bottom:22%; right:14%; animation-delay:.7s"></div>
            <div class="pfl-hero-inner">
                <div class="pfl-hero-ic"><i class="fa-solid fa-building-user"></i></div>
                <div>
                    <h4>Franchise List</h4>
                    <p>All registered franchise partners, ranked by total business generated.</p>
                </div>
            </div>
            <div class="pfl-tabs">

                <div class="pfl-tabs">
                    <a href="{{ url('performance/franchise-list') }}?{{ http_build_query(array_filter(['month' => $month, 'franchise' => $franchise])) }}"
                        class="pfl-tab {{ $status === 'all' ? 't-all' : '' }}">
                        All <span class="tc">{{ $totalCount }}</span>
                    </a>
                    <a href="{{ url('performance/franchise-list') }}?{{ http_build_query(array_filter(['status' => 'active', 'month' => $month, 'franchise' => $franchise])) }}"
                        class="pfl-tab {{ $status === 'active' ? 't-grn' : '' }}">
                        <span class="pfl-dot" style="background:#10b981"></span>
                        Active <span class="tc">{{ $activeCount }}</span>
                    </a>
                    <a href="{{ url('performance/franchise-list') }}?{{ http_build_query(array_filter(['status' => 'non-active', 'month' => $month, 'franchise' => $franchise])) }}"
                        class="pfl-tab {{ $status === 'non-active' ? 't-red' : '' }}">
                        <span class="pfl-dot" style="background:#ef4444"></span>
                        Non-Active <span class="tc">{{ $nonActiveCount ?? '0' }}</span>
                    </a>
                </div>

                <a href="{{ url('performance/franchise-list') }}?{{ http_build_query(array_filter(['status' => 'deactive'])) }}"
                    class="pfl-tab {{ $status === 'deactive' ? 'active' : '' }}">
                    <span class="pfl-dot" style="background:#ef4444"></span> Deactive <span
                        class="tc">{{ $deactiveCount ?? 0 }}</span>
                </a>
            </div>
        </div>


        <div class="pfl-card pfl-anim" style="animation-delay:.06s">
            <div class="pfl-filter-body">

                <form method="GET" action="{{ url()->current() }}"
                    style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:16px">

                    {{-- Status filter preserve --}}
                    @if (request('status') && request('status') !== 'all')
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif

                    {{-- Month filter --}}
                    <div style="display:flex;align-items:center;gap:6px">
                        <label style="font-size:12px;color:#6b7280;font-weight:500">Dates Range</label>

                        <input name="month" id="month" class="form-control datepicker" autocomplete="off"
                            placeholder="Select From-To Date" value="{{ request('month') }}"
                            style="border:1px solid #e5e7eb;border-radius:8px;padding:6px 10px;font-size:13px;color:#111827;outline:none>

            </div>

            {{-- Franchise filter --}}
                    <div style="display:flex;align-items:center;gap:6px">
                        <label style="font-size:12px;color:#6b7280;font-weight:500">Franchise</label>
                        <select name="franchise"
                            style="border:1px solid #e5e7eb;border-radius:8px;padding:6px 10px;font-size:13px;color:#111827;outline:none;min-width:160px">
                            <option value="">All Franchises</option>
                            @foreach ($franchiseOptions as $opt)
                                <option value="{{ $opt->id }}" {{ $franchise == $opt->id ? 'selected' : '' }}>
                                    {{ $opt->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Apply --}}
                    <button type="submit"
                        style="background:#6366f1;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:13px;cursor:pointer;font-weight:500">
                        Apply
                    </button>

                    {{-- Reset --}}
                    @if ($month || $franchise)
                        <a href="{{ url()->current() }}"
                            style="font-size:12px;color:#6b7280;text-decoration:none;padding:7px 12px;border:1px solid #e5e7eb;border-radius:8px">
                            Reset
                        </a>
                    @endif

                </form>
                <div class="pfl-range-hint col-12" id="pflRangeHint">
                    <i class="fa-regular fa-calendar"></i> <span id="pflRangeHintText">Showing data for the selected
                        period.</span>
                </div>
            </div>
        </div>

        {{-- ============ KPI CARDS ============ --}}
        <div class="pfl-kpi-grid">

            <div class="pfl-kpi-card pfl-anim" style="--kc:#3F3EED; animation-delay:.08s">
                <div class="pfl-kpi-icon"><i class="fa-solid fa-users"></i></div>
                <div>
                    <div class="pfl-kpi-val">{{ $total ?? 0 }}
                    </div>
                    <div class="pfl-kpi-lbl">Total Franchises</div>
                </div>
            </div>



            <div class="pfl-kpi-card pfl-anim" style="--kc:#F6A609; animation-delay:.14s">
                <div class="pfl-kpi-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div>
                    <div class="pfl-kpi-val">{{ $nonActiveCount ?? 0 }}</div>
                    <div class="pfl-kpi-lbl">Active <small style="text-transform:none;">(3–6 mo)</small></div>
                </div>
            </div>

            <div class="pfl-kpi-card pfl-anim" style="--kc:#FF4C61; animation-delay:.17s">
                <div class="pfl-kpi-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                <div>
                    <div class="pfl-kpi-val">{{ $deactiveCount ?? 0 }}</div>
                    <div class="pfl-kpi-lbl">Deactive <small style="text-transform:none;">(6+ mo)</small></div>
                </div>
            </div>

            <div class="pfl-kpi-card pfl-anim" style="--kc:#2faa57; animation-delay:.11s">
                <div class="pfl-kpi-icon"><i class="fa-solid fa-circle-check"></i></div>
                <div>
                    <div class="pfl-kpi-val">{{ $activeCount ?? 0 }}</div>
                    <div class="pfl-kpi-lbl"> Non Active</div>
                </div>
            </div>

        </div>


        {{-- ============ DIRECTORY TABLE ============ --}}
        <div class="pfl-card pfl-anim" style="animation-delay:.2s">
            <div class="pfl-card-hdr">
                <div class="pfl-card-hdr-left">
                    <div class="pfl-hdr-ico"><i class="fa-solid fa-ranking-star"></i></div>
                    Franchise Directory — Ranked by Total Business
                </div>
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="pfl-search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" id="pflQuickSearch" placeholder="Quick search this page...">
                    </div>
                    <span class="pfl-pill blu">{{ $franchises->total() }} records</span>
                </div>
            </div>

            <div class="pfl-table-wrap">
                <table class="pfl-table" id="pflTable">
                    <thead>
                        <tr>
                            <th style="width:56px;">Rank</th>
                            <th>Franchise Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Joined On</th>
                            <th>Status</th>
                            <th>Total joining</th>
                            <th>Total Business</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($franchises as $i => $f)
                            @php
                                $globalRank = $franchises->firstItem() + $i;

                                // lastActiveDates controller se aa raha hai [user_id => date]
                                $lastDate = $lastActiveDates[$f->id] ?? null;
                                $monthsAgo = $lastDate ? \Carbon\Carbon::parse($lastDate)->diffInMonths(now()) : null;

                                // Status tier determine karo
                                if ($lastDate === null) {
                                    $statusTier = 'deactive'; // kabhi kaam nahi kiya
                                } elseif ($monthsAgo < 3) {
                                    $statusTier = 'active';
                                } elseif ($monthsAgo < 6) {
                                    $statusTier = 'nonactive';
                                } else {
                                    $statusTier = 'deactive';
                                }
                            @endphp

                            <tr class="{{ $globalRank <= 3 ? 'pfl-podium' : '' }}">

                                {{-- RANK --}}
                                <td>
                                    <span class="pfl-rank" style="color:#0e52ef;">{{ $globalRank }}</span>
                                </td>

                                {{-- NAME --}}
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px">
                                        <div class="pfl-av">
                                            @if (!empty($f->profile_image))
                                                <img src="{{ $f->profile_image }}" alt="">
                                            @else
                                                {{ strtoupper(substr($f->name, 0, 1)) }}
                                            @endif
                                        </div>
                                        <div style="font-weight:500;font-size:13.5px;color:var(--pfl-head)">
                                            {{ $f->name }}
                                        </div>
                                    </div>
                                </td>

                                {{-- EMAIL --}}
                                <td style="color:var(--pfl-body);font-size:13px">{{ $f->email ?? '—' }}</td>

                                {{-- MOBILE --}}
                                <td style="font-size:13px;font-weight:500;color:var(--rr-seter)">{{ $f->contact ?? '—' }}
                                </td>

                                {{-- JOINED ON --}}
                                <td style="color:var(--pfl-body);font-size:12.5px">
                                    {{ \Carbon\Carbon::parse($f->created_at)->format('d M Y') }}
                                </td>

                                {{-- STATUS + LAST ACTIVE --}}
                                <td>
                                    @if ($statusTier === 'active')
                                        <span class="pfl-pill grn">
                                            <span class="pfl-dot" style="background:#10b981"></span> Active
                                        </span>
                                    @elseif ($statusTier === 'nonactive')
                                        <span class="pfl-pill amb">
                                            <span class="pfl-dot" style="background:#F6A609"></span> Non-active
                                        </span>
                                    @else
                                        <span class="pfl-pill red">
                                            <span class="pfl-dot" style="background:#ef4444"></span> Deactive
                                        </span>
                                    @endif

                                    {{-- Last active line --}}
                                    <div style="margin-top:3px;font-size:11px;color:#9ca3af;">
                                        @if ($lastDate)
                                            Last active:
                                            {{ \Carbon\Carbon::parse($lastDate)->format('d M Y') }}
                                            <span
                                                style="color:
                        {{ $statusTier === 'active' ? '#10b981' : ($statusTier === 'nonactive' ? '#F6A609' : '#ef4444') }}">
                                                ({{ $monthsAgo }}mo ago)
                                            </span>
                                        @else
                                            <span style="color:#ef4444;">Never worked</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- JOINING COUNT --}}
                                <td style="font-size:13px;font-weight:600;color:var(--pfl-head);text-align:center">
                                    {{ $f->joining_count ?? 0 }}
                                </td>

                                {{-- TOTAL BUSINESS --}}
                                <td style="font-size:13px;font-weight:600;color:var(--op-success)">
                                    {{ $f->total_business ? '₹' . number_format($f->total_business) : '—' }}
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="pfl-empty">
                                        <i class="fa-solid fa-inbox"></i>
                                        <p>No franchise found for this filter.</p>
                                    </div>
                                </td>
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

    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.css" />
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.min.js"></script>

    <script>
        $('.datepicker').daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear',
                applyLabel: 'Apply'
            }
        });

        $('.datepicker').on('apply.daterangepicker', function(ev, picker) {

            $(this).val(
                picker.startDate.format('DD/MM/YYYY') + ' - ' +
                picker.endDate.format('DD/MM/YYYY')
            );

            // Apply click hone ke baad form submit
            document.getElementById('positionFilterForm').submit();
        });

        $('.datepicker').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });
    </script>
@endsection
