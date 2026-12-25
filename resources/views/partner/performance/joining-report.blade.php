@extends('partner_master.master')
@section('title', 'All Franchise Work History')
@section('content')

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap">

    <style>
        :root {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #1f9e86;
            --op-amber: #F6A609;
            --op-success: #2faa57;
            --op-danger: #FF4C61;
            --jr-card: #ffffff;
            --jr-card-2: #f6f7fd;
            --jr-head: #1c1f2e;
            --jr-text: #2b2e3f;
            --jr-body: #191d26;
            --jr-border: #ecedf6;
            --mn-month: #0a26f3;
            --jr-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
            --jr-shadow-lg: 0 1px 2px rgba(20, 25, 50, .05), 0 30px 60px -30px rgba(40, 45, 120, .45);
        }

        html[data-theme="dark"] {
            --jr-card: #151A24;
            --jr-card-2: #1b2230;
            --jr-head: #e8edf7;
            --jr-text: #e8edf7;
            --mn-month: white;
            --jr-body: #9aa6bb;
            --jr-border: #262c3c;
        }

        .jr-wrap {
            padding: 0 0;
            color: var(--pfl-body);
            width: 90%;
            margin: 6.3% auto !important;
            margin-bottom: 20px !important;
            margin-left: 8% !important;
        }

        .jr-wrap h1,
        .jr-wrap h2,
        .jr-wrap h3,
        .jr-wrap h4,
        .jr-wrap h5,
        .jr-wrap h6,
        .jr-wrap strong,
        .jr-wrap b {
            color: var(--jr-head);
            font-weight: 600;
            letter-spacing: -.2px;
            font-family: "Space Grotesk", sans-serif;
        }

        .jr-wrap,
        .jr-wrap p,
        .jr-wrap span,
        .jr-wrap label,
        .jr-wrap small,
        .jr-wrap a,
        .jr-wrap button,
        .jr-wrap input,
        .jr-wrap select,
        .jr-wrap td,
        .jr-wrap th {
            font-family: "Poppins", sans-serif;
        }

        @keyframes jrFade {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .jr-anim {
            opacity: 0;
            animation: jrFade .5s cubic-bezier(.2, .7, .3, 1) forwards;
        }

        @keyframes jrDotFloat {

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
        .jr-hero {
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

        .jr-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .55;
            mix-blend-mode: overlay;
        }

        .jr-hero-dot {
            position: absolute;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #fff;
            z-index: 2;
            animation: jrDotFloat 3s ease-in-out infinite;
        }

        .jr-hero-inner {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .jr-hero-ic {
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

        .jr-hero h4 {
            color: #fff;
            margin: 0;
            font-size: 20px;
        }

        .jr-hero p {
            color: rgba(255, 255, 255, .88);
            margin: 3px 0 0;
            font-size: 12.5px;
        }

        .jr-hero-back {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .32);
            color: #fff;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 600;
            transition: .2s;
        }

        .jr-hero-back:hover {
            background: rgba(255, 255, 255, .26);
            color: #fff;
        }

        /* ── filter card ── */
        .jr-card {
            background: var(--jr-card);
            border-radius: 16px;
            border: 1px solid var(--jr-border);
            box-shadow: var(--jr-shadow);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .jr-filter-body {
            padding: 18px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        .jr-view-toggle {
            display: inline-flex;
            background: var(--jr-card-2);
            border: 1px solid var(--jr-border);
            border-radius: 999px;
            padding: 4px;
            gap: 2px;
            margin-bottom: 14px;
        }

        .jr-view-toggle a {
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: .2s;
            color: var(--jr-body);
        }

        .jr-view-toggle a.active {
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            box-shadow: 0 8px 16px -8px rgba(63, 62, 237, .6);
        }

        .jr-filter-row {
            display: flex;
            gap: 12px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .jr-fg {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .jr-fg label {
            font-size: 11px;
            font-weight: 500;
            color: var(--mn-month);
            letter-spacing: 0.3px;
            margin-left: 5px;
        }

        .jr-fg input,
        .jr-fg select {
            border: 1px solid var(--jr-border) !important;
            border-radius: 10px !important;
            padding: 9px 13px !important;
            font-size: 13px !important;
            color: var(--jr-text) !important;
            background: var(--jr-card-2) !important;
            outline: none;
            min-height: 40px;
            transition: border-color .2s, box-shadow .2s;
        }

        .jr-fg input:focus,
        .jr-fg select:focus {
            border-color: var(--op-primary) !important;
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12);
        }

        .jr-btn {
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

        .jr-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            filter: brightness(1.05);
        }

        .jr-btn--ghost {
            background: var(--jr-card-2);
            color: var(--jr-text);
            box-shadow: none;
            border: 1px solid var(--jr-border);
        }

        .jr-btn--ghost:hover {
            color: var(--jr-text);
            background: var(--jr-border);
        }

        .jr-range-hint {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: var(--jr-body);
            font-weight: 500;
            background: var(--jr-card-2);
            border: 1px solid var(--jr-border);
            border-radius: 10px;
            padding: 9px 13px;
            margin-top: 12px;
        }

        .jr-range-hint i {
            color: var(--op-primary);
        }

        .jr-range-hint b {
            color: var(--jr-head);
            font-weight: 700;
        }

        .jr-range-hint .jr-inprogress {
            color: #b5790a;
            font-weight: 600;
            margin-left: 4px;
        }

        html[data-theme="dark"] .jr-range-hint .jr-inprogress {
            color: #ffc24c;
        }

        /* ── KPI grid ── */
        .jr-kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .jr-kpi-card {
            position: relative;
            overflow: hidden;
            background: var(--jr-card);
            border-radius: 14px;
            border: 1px solid var(--jr-border);
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: var(--jr-shadow);
            transition: box-shadow .2s, transform .2s;
        }

        .jr-kpi-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--kc, var(--op-primary));
        }

        .jr-kpi-card:hover {
            box-shadow: var(--jr-shadow-lg);
            transform: translateY(-2px);
        }

        .jr-kpi-icon {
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
            background: color-mix(in srgb, var(--kc, var(--op-primary)) 14%, var(--jr-card));
        }

        .jr-kpi-icon i {
            color: inherit !important;
        }

        .jr-kpi-val {
            font-size: 24px;
            font-weight: 700;
            color: var(--jr-head);
            line-height: 1;
            letter-spacing: -.3px;
            font-family: "Space Grotesk", sans-serif;
        }

        .jr-kpi-lbl {
            font-size: 11px;
            color: var(--jr-body);
            margin-top: 4px;
            letter-spacing: .3px;
            font-weight: 500;
        }

        /* ── main card ── */
        .jr-card-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            background: var(--jr-card-2);
            border-bottom: 1px solid var(--jr-border);
            flex-wrap: wrap;
            gap: 10px;
        }

        .jr-card-hdr-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            color: var(--jr-head);
        }

        .jr-hdr-ico {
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

        .jr-search-box {
            position: relative;
        }

        .jr-search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--jr-body);
            font-size: 12px;
        }

        .jr-search-box input {
            border: 1px solid var(--jr-border);
            border-radius: 999px;
            padding: 8px 14px 8px 32px;
            font-size: 12.5px;
            background: var(--jr-card);
            color: var(--jr-text);
            outline: none;
            min-width: 220px;
        }

        .jr-search-box input:focus {
            border-color: var(--op-primary);
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12);
        }

        /* ── franchise group ── */
        .jr-group {
            border-bottom: 1px solid var(--jr-border);
        }

        .jr-group:last-child {
            border-bottom: none;
        }

        .jr-group-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 20px;
            cursor: pointer;
            transition: background .15s;
        }

        .jr-group-row:hover {
            background: var(--jr-card-2);
        }

        .jr-group-row.jr-podium {
            background: color-mix(in srgb, var(--op-amber) 4%, var(--jr-card));
        }

        .jr-chevron {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            background: var(--jr-card-2);
            border: 1px solid var(--jr-border);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform .25s, background .2s;
        }

        .jr-chevron i {
            font-size: 10px;
            color: var(--jr-body);
            transition: transform .25s;
        }

        .jr-group-row.jr-open .jr-chevron i {
            transform: rotate(90deg);
        }

        .jr-group-row.jr-open .jr-chevron {
            background: rgba(63, 62, 237, .1);
        }

        .jr-rank {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            font-weight: 700;
            font-size: 12.5px;
            color: var(--jr-body);
            width: 30px;
            flex-shrink: 0;
        }

        .jr-rank i {
            font-size: 15px;
        }

        .jr-rank--1 i {
            color: #F6A609 !important;
        }

        .jr-rank--2 i {
            color: #9aa3b2 !important;
        }

        .jr-rank--3 i {
            color: #c9793f !important;
        }

        .jr-rank--4 i,
        .jr-rank--5 i {
            color: var(--op-primary) !important;
            font-size: 12px;
        }

        .jr-av {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(63, 62, 237, .1);
            color: var(--op-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .jr-av img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .jr-fname {
            flex: 1;
            min-width: 0;
        }

        .jr-fname .nm {
            font-weight: 600;
            font-size: 14px;
            color: var(--jr-head);
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .jr-fname .meta {
            font-size: 11.5px;
            color: var(--jr-body);
            margin-top: 2px;
        }

        .jr-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 999px;
            padding: 3px 10px;
            font-size: 10.5px;
            font-weight: 700;
        }

        .jr-pill.grn {
            background: rgba(47, 170, 87, .1);
            color: var(--op-success);
        }

        .jr-pill.amb {
            background: rgba(246, 166, 9, .12);
            color: #b5790a;
        }

        html[data-theme="dark"] .jr-pill.amb {
            color: #ffc24c;
        }

        .jr-pill.red {
            background: rgba(255, 76, 97, .1);
            color: var(--op-danger);
        }

        .jr-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .jr-stat-block {
            text-align: center;
            flex-shrink: 0;
            min-width: 78px;
        }

        .jr-stat-block b {
            display: block;
            font-size: 17px;
            color: var(--jr-head);
            font-family: "Space Grotesk", sans-serif;
        }

        .jr-stat-block span {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--jr-body);
            font-weight: 600;
        }

        .jr-effected {
            font-size: 11.5px;
            color: var(--jr-body);
            flex-shrink: 0;
            min-width: 130px;
        }

        .jr-effected i {
            color: var(--op-primary);
            margin-right: 4px;
        }

        /* ── collapsible position sub-rows ── */
        .jr-subwrap {
            overflow: hidden;
            max-height: 0;
            opacity: 0;
            transition: max-height .32s cubic-bezier(.4, 0, .2, 1), opacity .25s ease;
            background: var(--jr-card-2);
        }

        .jr-subwrap.jr-visible {
            opacity: 1;
        }

        .jr-subtable {
            width: 100%;
            border-collapse: collapse;
        }

        .jr-subtable th {
            padding: 8px 20px 8px 78px;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--mn-month);
            font-weight: 600;
            text-align: left;
            border-bottom: 1px solid var(--jr-border);
        }

        .jr-subtable td {
            padding: 9px 20px 9px 78px;
            font-size: 12.8px;
            color: var(--jr-text);
            border-bottom: 1px solid var(--jr-border);
        }

        .jr-subtable tr:last-child td {
            border-bottom: none;
        }

        .jr-subtable .jr-pos-badge {
            background: var(--jr-card);
            border: 1px solid var(--jr-border);
            border-radius: 8px;
            padding: 3px 10px;
            font-size: 12px;
        }

        .jr-subtable .jr-join-badge {
            background: rgba(47, 170, 87, .1);
            color: var(--op-success);
            border-radius: 999px;
            padding: 3px 11px;
            font-size: 12px;
            font-weight: 700;
        }

        .jr-view-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            text-decoration: none;
            box-shadow: 0 10px 18px -10px rgba(63, 62, 237, .7);
            transition: transform .2s, filter .2s;
            flex-shrink: 0;
        }

        .jr-view-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            filter: brightness(1.05);
        }

        .jr-empty {
            text-align: center;
            padding: 52px 20px;
            color: var(--jr-body);
        }

        .jr-empty i {
            font-size: 38px;
            display: block;
            margin-bottom: 10px;
            opacity: .3;
        }

        .jr-empty p {
            font-size: 13.5px;
            margin: 0;
        }

        .jr-pagi {
            padding: 14px 20px;
            border-top: 1px solid var(--jr-border);
        }

        @media (max-width:900px) {
            .jr-kpi-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width:820px) {
            .jr-group-row {
                flex-wrap: wrap;
            }

            .jr-effected,
            .jr-stat-block {
                min-width: unset;
            }
        }
    </style>

    <div class="jr-wrap">

        {{-- ============ HERO ============ --}}
        <div class="jr-hero jr-anim" style="animation-delay:.02s">
            <div class="jr-hero-dot" style="top:20%; left:6%; animation-delay:.2s"></div>
            <div class="jr-hero-dot" style="width:8px; height:8px; bottom:22%; right:14%; animation-delay:.7s"></div>
            <div class="jr-hero-inner">
                <div class="jr-hero-ic"><i class="fa-solid fa-users"></i></div>
                <div>
                    <h4>Joining Report — All Franchises</h4>
                    <p>Positions worked on and candidates joined, broken down by franchise.</p>
                </div>
            </div>
            <a href="{{ url('performance/franchise-list') }}" class="jr-hero-back"><i class="fa-solid fa-building-user"></i>
                Franchise List</a>
        </div>

        <div class="jr-card jr-anim" style="animation-delay:.06s">
            <div class="jr-filter-body">
                <div class="jr-view-toggle">
                    <h4>View Report - {{ request('date_range') }}</h4>
                </div>

                <form method="GET" class="jr-filter-row" id="jrFilterForm">
                    <div class="jr-fg">
                        <label>User</label>
                        <select name="user" id="userInput">
                            <option value="">All Users</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ $selectedUser == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}</option>
                            @endforeach

                        </select>
                    </div>
                    <div class="jr-fg" style="margin-top:20px;">
                        <label>Select Date Range</label>
                        <input name="date_range" id="date_range" class="form-control datepicker" autocomplete="off"
                            placeholder="Select From-To Date" value="{{ request('date_range') }}">
                    </div>

                    <button type="submit" class="jr-btn"><i class="fa fa-filter"></i> Apply</button>
                    <a href="{{ url()->current() }}" class="jr-btn jr-btn--ghost">Reset</a>
                </form>

                <div class="jr-range-hint col-12" id="jrRangeHint">
                    <i class="fa-regular fa-calendar"></i> <span id="jrRangeHintText">Showing data for the selected
                        period.</span>
                </div>
            </div>
        </div>
        @php
            $totalPositions = $grouped->sum(fn($rows) => $rows->count());
            $totalJoinings = $franchiseTotals->sum();
            $avgPerFranchise = $grouped->count() > 0 ? round($totalJoinings / $grouped->count(), 1) : 0;
            $totalRequirements = collect($franchiseRequirements ?? [])->sum();
        @endphp
        <div class="jr-kpi-grid">
            <div class="jr-kpi-card jr-anim" style="--kc:#3F3EED; animation-delay:.08s">
                <div class="jr-kpi-icon"><i class="fa-solid fa-building-user"></i></div>
                <div>
                    <div class="jr-kpi-val">{{ $grouped->count() }}</div>
                    <div class="jr-kpi-lbl">Franchises Reporting</div>
                </div>
            </div>
            <div class="jr-kpi-card jr-anim" style="--kc:#1f9e86; animation-delay:.10s">
                <div class="jr-kpi-icon"><i class="fa-solid fa-file-circle-plus"></i></div>
                <div>
                    <div class="jr-kpi-val">{{ $totalRequirements }}</div>
                    <div class="jr-kpi-lbl">Requirements Received</div>
                </div>
            </div>
            <div class="jr-kpi-card jr-anim" style="--kc:#2faa57; animation-delay:.11s">
                <div class="jr-kpi-icon"><i class="fa-solid fa-user-check"></i></div>
                <div>
                    <div class="jr-kpi-val">{{ $totalJoinings }}</div>
                    <div class="jr-kpi-lbl">Total Joinings</div>
                </div>
            </div>
            <div class="jr-kpi-card jr-anim" style="--kc:#F6A609; animation-delay:.14s">
                <div class="jr-kpi-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                <div>
                    <div class="jr-kpi-val">{{ $totalPositions }}</div>
                    <div class="jr-kpi-lbl">Positions Worked</div>
                </div>
            </div>
            <div class="jr-kpi-card jr-anim" style="--kc:#7c5cff; animation-delay:.17s">
                <div class="jr-kpi-icon"><i class="fa-solid fa-chart-simple"></i></div>
                <div>
                    <div class="jr-kpi-val">{{ $avgPerFranchise }}</div>
                    <div class="jr-kpi-lbl">Avg Joining / Franchise</div>
                </div>
            </div>
        </div>

        {{-- ============ MAIN TABLE ============ --}}
        <div class="jr-card jr-anim" style="animation-delay:.2s">
            <div class="jr-card-hdr">
                <div class="jr-card-hdr-left">
                    <div class="jr-hdr-ico"><i class="fa-solid fa-ranking-star"></i></div>
                    Franchise-Wise Joining Summary — Ranked by Total Joinings
                </div>
                <div class="jr-search-box">
                    <i class="fa fa-search"></i>
                    <input type="text" id="jrQuickSearch" placeholder="Quick search franchise...">
                </div>
            </div>

            <div id="jrGroups">
                @php $rank = 0; @endphp
                @forelse($grouped as $franchiseId => $rows)
                
                    @php
                        $rank++;
                        $lastActivity = $franchiseLastActivity[$franchiseId] ?? null;
                        $statusTier = 'active';
                        $monthsSinceActive = null;
                        if (!empty($lastActivity)) {
                            $monthsSinceActive = \Carbon\Carbon::parse($lastActivity)->diffInMonths(now());
                            if ($monthsSinceActive >= 6) {
                                $statusTier = 'deactive';
                            } elseif ($monthsSinceActive >= 3) {
                                $statusTier = 'nonactive';
                            }
                        }

                        $photo = $franchisePhotos[$franchiseId] ?? null;
                    @endphp
                    <div class="jr-group" data-name="{{ strtolower($franchiseMap[$franchiseId] ?? '') }}">
                        <div class="jr-group-row {{ $rank <= 3 ? 'jr-podium' : '' }}" onclick="jrToggleGroup(this)">
                            <div class="jr-chevron"><i class="fa-solid fa-chevron-right"></i></div>

                            @if ($rank == 1)
                                <span class="jr-rank jr-rank--1"><i class="fa-solid fa-trophy"></i></span>
                            @elseif ($rank == 2)
                                <span class="jr-rank jr-rank--2"><i class="fa-solid fa-trophy"></i></span>
                            @elseif ($rank == 3)
                                <span class="jr-rank jr-rank--3"><i class="fa-solid fa-trophy"></i></span>
                            @elseif ($rank == 4 || $rank == 5)
                                <span class="jr-rank jr-rank--{{ $rank }}"><i class="fa-solid fa-star"></i>
                                    {{ $rank }}</span>
                            @else
                                <span class="jr-rank">#{{ $rank }}</span>
                            @endif

                            <div class="jr-av">
                                @if ($photo)
                                    <img src="{{ $photo }}" alt="">
                                @else
                                    {{ strtoupper(substr($franchiseMap[$franchiseId] ?? 'F', 0, 1)) }}
                                @endif
                            </div>

                            <div class="jr-fname">
                                <div class="nm">
                                    {{ $franchiseMap[$franchiseId] ?? '—' }}
                                    @if ($statusTier === 'active')
                                        <span class="jr-pill grn"><span class="jr-dot" style="background:#10b981"></span>
                                            Active</span>
                                    @elseif ($statusTier === 'nonactive')
                                        <span class="jr-pill amb"><span class="jr-dot" style="background:#F6A609"></span>
                                            Non-active</span>
                                    @else
                                        <span class="jr-pill red"><span class="jr-dot" style="background:#ef4444"></span>
                                            Deactive</span>
                                    @endif
                                </div>
                                <div class="meta">{{ $rows->count() }} position{{ $rows->count() == 1 ? '' : 's' }}
                                    worked
                                    on{{ $monthsSinceActive !== null ? ' · last active ' . $monthsSinceActive . ' mo ago' : '' }}
                                </div>
                            </div>

                            <div class="jr-stat-block">
                                {{-- <b>{{ $franchiseRequirements[$franchiseId] ?? 0 }}</b> --}}
                               <b>{{ $rows->sum('openings') }}</b>
                                <span>Requirements</span>
                            </div>

                            <div class="jr-stat-block">
                                <b>{{ $franchiseTotals[$franchiseId] ?? 0 }}</b>
                                <span>Joined</span>
                            </div>

                            <div class="jr-effected">
                                <i class="fa fa-calendar-days"></i>
                                @php
                                    $firstAll = $rows->min('first_joining');
                                    $lastAll = $rows->max('last_joining');
                                @endphp
                                @if ($firstAll === $lastAll)
                                    {{ \Carbon\Carbon::parse($firstAll)->format('d M Y') }}
                                @else
                                    {{ \Carbon\Carbon::parse($firstAll)->format('d M') }} –
                                    {{ \Carbon\Carbon::parse($lastAll)->format('d M Y') }}
                                @endif
                            </div>

                            <a href="{{ url('/Work-history') }}?franchise_id={{ $franchiseId }}" class="jr-view-btn"
                                onclick="event.stopPropagation();">
                                View History <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>

                        <div class="jr-subwrap">
                            <table class="jr-subtable">
                                <thead>
                                    <tr>
                                        <th>Position</th>
                                        <th>Total Joining</th>
                                        <th>Effected On</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rows as $row)
                                        <tr>
                                            <td><span class="jr-pos-badge">{{ $row->position_name ?? '—' }}</span></td>
                                            <td><span class="jr-join-badge">{{ $row->total_joining }}</span></td>
                                            <td style="color:var(--jr-body)">
                                                @if ($row->first_joining === $row->last_joining)
                                                    {{ \Carbon\Carbon::parse($row->first_joining)->format('d M Y') }}
                                                @else
                                                    {{ \Carbon\Carbon::parse($row->first_joining)->format('d M') }} –
                                                    {{ \Carbon\Carbon::parse($row->last_joining)->format('d M Y') }}
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="jr-empty">
                        <i class="fa-solid fa-inbox"></i>
                        <p>No joining records for this period.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <script>
        function jrToggleGroup(row) {
            var group = row.closest('.jr-group');
            var subwrap = group.querySelector('.jr-subwrap');
            if (!subwrap) return;

            var isOpen = row.classList.contains('jr-open');
            if (isOpen) {
                subwrap.style.maxHeight = '0px';
                subwrap.classList.remove('jr-visible');
                row.classList.remove('jr-open');
            } else {
                subwrap.style.maxHeight = subwrap.scrollHeight + 'px';
                subwrap.classList.add('jr-visible');
                row.classList.add('jr-open');
            }
        }
    </script>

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
