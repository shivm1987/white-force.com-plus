@extends('partner_master.master')
@section('title', 'Partner Dashboard')
@section('content')

    {{-- Expects $report: rows with name, data_type ('candidate' | 'position') and total --}}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@500;600&display=swap">

    <style>
        /* ============================================================
                   PARTNER / FRANCHISE ALLOCATION REPORT  —  op- design system (light + dark)
                   Dark mode follows html[data-theme="dark"] / [data-theme-version="dark"] (same as the rest of the portal)
                ============================================================ */

        /* ---- layout integration with the master template (unchanged from the old page) ---- */
        .op-alloc-wrap {
            margin-top: 80px;
            padding: 0 24px 32px;
        }

        @media (min-width: 992px) {
            .op-alloc-wrap {
                margin-left: 6%;
            }
        }

        /* ---- tokens ---- */
        .op-alloc-wrap {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #1f9e86;
            --op-amber: #F6A609;
            --op-danger: #FF4C61;
            --oa-card: #ffffff;
            --oa-card-2: #f6f7fd;
            --oa-head: #1c1f2e;
            --oa-text: #2b2e3f;
            --oa-body: #6a7180;
            --oa-border: #ecedf6;
            --oa-teal-t: #17806c;
            --oa-amber-t: #b45309;
            --oa-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
            color: var(--oa-body);
            font-family: "Poppins", sans-serif;
        }

        html[data-theme="dark"] .op-alloc-wrap,
        [data-theme-version="dark"] .op-alloc-wrap {
            --oa-card: #151A24;
            --oa-card-2: #1b2230;
            --oa-head: #e8edf7;
            --oa-text: #e8edf7;
            --oa-body: #9aa6bb;
            --oa-border: #262c3c;
            --oa-teal-t: #5fd6bd;
            --oa-amber-t: #fbbf24;
            --oa-shadow: 0 1px 2px rgba(0, 0, 0, .3), 0 18px 40px -28px rgba(0, 0, 0, .8);
        }

        .op-alloc-wrap *,
        .op-alloc-wrap *::before,
        .op-alloc-wrap *::after {
            box-sizing: border-box;
        }

        .op-alloc-wrap p,
        .op-alloc-wrap span,
        .op-alloc-wrap label,
        .op-alloc-wrap input,
        .op-alloc-wrap td,
        .op-alloc-wrap th,
        .op-alloc-wrap li {
            font-family: "Poppins", sans-serif;
        }

        .op-alloc-wrap h4,
        .op-alloc-wrap h5,
        .op-alloc-wrap b,
        .op-alloc-wrap strong {
            font-family: "Space Grotesk", sans-serif;
            letter-spacing: -.2px;
        }

        @keyframes opAllocRise {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes opAllocDot {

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

        @keyframes opAllocFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }
        }

        .op-alloc-anim {
            animation: opAllocRise .5s cubic-bezier(.2, .7, .3, 1) both;
            animation-delay: calc(var(--d, 0) * 90ms);
        }

        /* ---------- hero ---------- */
        .op-alloc-header {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 28px 34px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .65);
        }

        .op-alloc-header::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .55;
            mix-blend-mode: overlay;
        }

        .op-alloc-hero-dot {
            position: absolute;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #fff;
            z-index: 2;
            animation: opAllocDot 3s ease-in-out infinite;
        }

        .op-alloc-hero-dot--a {
            right: 38%;
            top: 20px;
        }

        .op-alloc-hero-dot--b {
            right: 14%;
            bottom: 18px;
            width: 8px;
            height: 8px;
            animation-delay: 1.2s;
        }

        .op-alloc-hero-inner {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .op-alloc-hero-ic {
            width: 58px;
            height: 58px;
            border-radius: 17px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .18);
            border: 1.5px solid rgba(255, 255, 255, .38);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #fff;
            box-shadow: 0 16px 28px -14px rgba(0, 0, 0, .5);
        }

        .op-alloc-hero-ic i {
            animation: opAllocFloat 3.6s ease-in-out infinite;
        }

        .op-alloc-eyebrow {
            display: block;
            margin: 0 0 3px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: .9px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .82);
        }

        .op-alloc-wrap .op-alloc-title {
            margin: 0;
            padding: 0;
            color: #fff;
            font-family: "Space Grotesk", sans-serif;
            font-weight: 700;
            font-size: 25px;
            line-height: 1.2;
        }

        .op-alloc-wrap .op-alloc-subtitle {
            margin: 4px 0 0;
            color: rgba(255, 255, 255, .9);
            font-size: 13px;
        }

        .op-alloc-search {
            --sc: #fff;
            --sp: rgba(255, 255, 255, .78);
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 300px;
            padding: 11px 20px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .4);
            color: var(--sc);
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
            transition: background .2s, border-color .2s, box-shadow .2s, color .2s;
        }

        .op-alloc-search:focus-within {
            --sc: #1c1f2e;
            --sp: #8a8f9c;
            background: #fff;
            border-color: #fff;
            box-shadow: 0 18px 30px -16px rgba(0, 0, 0, .55);
        }

        .op-alloc-search svg {
            flex-shrink: 0;
        }

        .op-alloc-wrap .op-alloc-search input {
            flex: 1;
            min-width: 0;
            width: 100%;
            height: auto;
            margin: 0;
            padding: 0;
            border: none;
            box-shadow: none;
            outline: none;
            background: transparent;
            font-size: 13.5px;
            color: var(--sc);
        }

        .op-alloc-search input::placeholder {
            color: var(--sp);
            opacity: 1;
        }

        /* ---------- stat tiles ---------- */
        .op-alloc-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .op-alloc-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 22px;
            border-radius: 20px;
            color: #fff;
            background: var(--tile);
            box-shadow: 0 24px 40px -26px var(--glow);
            transition: transform .2s, box-shadow .2s;
        }

        .op-alloc-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 30px 46px -26px var(--glow);
        }

        .op-alloc-stat::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image: radial-gradient(rgba(255, 255, 255, .13) 1px, transparent 1px);
            background-size: 14px 14px;
            opacity: .6;
            mix-blend-mode: overlay;
        }

        .op-alloc-stat>* {
            position: relative;
            z-index: 1;
        }

        .op-alloc-stat--partner {
            --tile: linear-gradient(125deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 110%);
            --glow: rgba(63, 62, 237, .75);
        }

        .op-alloc-stat--candidate {
            --tile: linear-gradient(125deg, #0f766e 0%, #1f9e86 55%, #3cc4a8 110%);
            --glow: rgba(31, 158, 134, .75);
        }

        .op-alloc-stat--position {
            --tile: linear-gradient(125deg, #b45309 0%, #d97706 55%, #f0a020 110%);
            --glow: rgba(217, 119, 6, .72);
        }

        .op-alloc-stat-ic {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            background: rgba(255, 255, 255, .2);
            border: 1.5px solid rgba(255, 255, 255, .4);
            box-shadow: 0 14px 24px -14px rgba(0, 0, 0, .5);
        }

        .op-alloc-stat-body {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .op-alloc-stat-value {
            font-family: "Space Grotesk", sans-serif;
            font-size: 32px;
            line-height: 1.05;
            font-weight: 700;
            color: #fff;
            letter-spacing: -.5px;
        }

        .op-alloc-stat-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .92);
        }

        .op-alloc-stat-share {
            align-self: flex-start;
            margin-top: 7px;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 600;
            color: #fff;
            background: rgba(255, 255, 255, .2);
            border: 1px solid rgba(255, 255, 255, .34);
        }

        .op-alloc-stat-mark {
            position: absolute !important;
            right: -10px;
            bottom: -22px;
            font-size: 92px;
            line-height: 1;
            color: #fff;
            opacity: .13;
            transform: rotate(-12deg);
            pointer-events: none;
            z-index: 0 !important;
        }

        /* ---------- table card ---------- */
        .op-alloc-wrap .op-alloc-card {
            padding: 0;
            background: var(--oa-card);
            border: 1px solid var(--oa-border);
            border-radius: 20px;
            box-shadow: var(--oa-shadow);
            overflow: hidden;
        }

        .op-alloc-card-hd {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            padding: 16px 22px;
            border-bottom: 1px solid var(--oa-border);
        }

        .op-alloc-wrap .op-alloc-card-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--oa-head);
        }

        .op-alloc-card-title i {
            width: 28px;
            height: 28px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: var(--op-primary);
            background: color-mix(in srgb, var(--op-primary) 12%, var(--oa-card));
        }

        html[data-theme="dark"] .op-alloc-card-title i,
        [data-theme-version="dark"] .op-alloc-card-title i {
            color: #9a9aff;
        }

        .op-alloc-card-meta {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            font-size: 12px;
            color: var(--oa-body);
        }

        .op-alloc-legend {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .op-alloc-legend span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-weight: 500;
        }

        .op-alloc-legend span::before {
            content: "";
            width: 10px;
            height: 10px;
            border-radius: 4px;
            background: var(--op-teal);
        }

        .op-alloc-legend span.is-pos::before {
            background: var(--op-amber);
        }

        .op-alloc-count b {
            color: var(--oa-head);
            font-family: "JetBrains Mono", monospace;
            font-weight: 600;
        }

        .op-alloc-scroll {
            overflow-x: auto;
        }

        .op-alloc-table {
            width: 100%;
            min-width: 720px;
            margin: 0;
            border-collapse: collapse;
            font-size: 13px;
            background: transparent;
        }

        .op-alloc-table thead th {
            text-align: left;
            padding: 13px 22px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .6px;
            text-transform: uppercase;
            white-space: nowrap;
            color: var(--oa-body);
            background: var(--oa-card-2);
            border: 0;
            border-bottom: 1px solid var(--oa-border);
        }

        .op-alloc-row td {
            padding: 14px 22px;
            background: transparent;
            border: 0;
            border-bottom: 1px solid var(--oa-border);
            vertical-align: middle;
            color: var(--oa-text);
            transition: background .15s;
        }

        .op-alloc-row:hover td {
            background: color-mix(in srgb, var(--op-primary) 5%, var(--oa-card));
        }

        .op-alloc-row:hover td:first-child {
            box-shadow: inset 3px 0 0 var(--av);
        }

        .op-alloc-partner {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .op-alloc-avatar {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-family: "Space Grotesk", sans-serif;
            font-weight: 700;
            font-size: 15px;
            background: linear-gradient(135deg, var(--av), color-mix(in srgb, var(--av) 62%, #fff));
            box-shadow: 0 12px 18px -12px var(--av);
        }

        .op-alloc-partner-name {
            font-weight: 600;
            color: var(--oa-head);
            overflow-wrap: anywhere;
        }

        .op-alloc-split {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .op-alloc-splitbar {
            position: relative;
            width: 140px;
            height: 8px;
            border-radius: 999px;
            overflow: hidden;
            flex-shrink: 0;
            background: color-mix(in srgb, var(--op-amber) 34%, var(--oa-card-2));
        }

        .op-alloc-splitbar-fill {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--op-teal), #3cc4a8);
        }

        .op-alloc-splitpct {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: "JetBrains Mono", monospace;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            color: var(--oa-body);
        }

        .op-alloc-splitpct .c {
            color: var(--oa-teal-t);
        }

        .op-alloc-splitpct .p {
            color: var(--oa-amber-t);
        }

        .op-alloc-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 62px;
            padding: 4px 12px;
            border-radius: 999px;
            font-family: "JetBrains Mono", monospace;
            font-weight: 600;
            font-size: 12px;
            white-space: nowrap;
        }

        .op-alloc-pill i {
            font-size: 10px;
            opacity: .85;
        }

        .op-alloc-pill--candidate {
            background: color-mix(in srgb, var(--op-teal) 13%, var(--oa-card));
            border: 1px solid color-mix(in srgb, var(--op-teal) 30%, transparent);
            color: var(--oa-teal-t);
        }

        .op-alloc-pill--position {
            background: color-mix(in srgb, var(--op-amber) 15%, var(--oa-card));
            border: 1px solid color-mix(in srgb, var(--op-amber) 36%, transparent);
            color: var(--oa-amber-t);
        }

        .op-alloc-total {
            font-family: "Space Grotesk", sans-serif;
            font-weight: 700;
            font-size: 16px;
            color: var(--oa-head);
        }

        .op-alloc-empty {
            text-align: center;
            padding: 56px 20px;
            color: var(--oa-body);
        }

        .op-alloc-empty-ic {
            width: 64px;
            height: 64px;
            margin: 0 auto 12px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--op-primary);
            background: color-mix(in srgb, var(--op-primary) 11%, var(--oa-card));
        }

        html[data-theme="dark"] .op-alloc-empty-ic,
        [data-theme-version="dark"] .op-alloc-empty-ic {
            color: #9a9aff;
        }

        .op-alloc-empty p {
            margin: 0;
            font-size: 13.5px;
            font-weight: 500;
        }

        .op-alloc-nomatch[hidden] {
            display: none;
        }

        /* ---------- responsive ---------- */
        @media (max-width: 640px) {
            .op-alloc-wrap {
                padding: 0 14px 24px;
            }

            .op-alloc-header {
                padding: 22px 20px;
                border-radius: 18px;
            }

            .op-alloc-hero-inner {
                gap: 14px;
            }

            .op-alloc-hero-ic {
                width: 48px;
                height: 48px;
                border-radius: 15px;
                font-size: 20px;
            }

            .op-alloc-wrap .op-alloc-title {
                font-size: 20px;
            }

            .op-alloc-search {
                min-width: 0;
                width: 100%;
            }

            .op-alloc-hero-dot {
                display: none;
            }

            .op-alloc-card-hd {
                padding: 14px 16px;
            }

            .op-alloc-table thead th,
            .op-alloc-row td {
                padding-left: 16px;
                padding-right: 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .op-alloc-anim,
            .op-alloc-hero-dot,
            .op-alloc-hero-ic i {
                animation: none !important;
            }

            .op-alloc-stat,
            .op-alloc-search,
            .op-alloc-row td {
                transition: none;
            }

            .op-alloc-stat:hover {
                transform: none;
            }
        }
    </style>

    @php
        $grouped = collect($report)->groupBy('name');
        $totalPartners = $grouped->count();
        $totalCandidates = collect($report)->where('data_type', 'candidate')->sum('total');
        $totalPositions = collect($report)->where('data_type', 'position')->sum('total');

        // display-only: share of the two allocation types, used by the stat tiles
        $grandTotal = $totalCandidates + $totalPositions;
        $candidateShare = $grandTotal > 0 ? round(($totalCandidates / $grandTotal) * 100) : 0;
        $positionShare = $grandTotal > 0 ? 100 - $candidateShare : 0;
        // display-only: avatar colours (cycled by row position)
        $avatarColors = ['#3F3EED', '#1f9e86', '#7c4dff', '#e8553a', '#0284c7', '#c2265a'];
    @endphp

    <div class="op-alloc-wrap">

        <div class="op-alloc-header op-alloc-anim" style="--d: 0;">
            <span class="op-alloc-hero-dot op-alloc-hero-dot--a"></span>
            <span class="op-alloc-hero-dot op-alloc-hero-dot--b"></span>
            <div class="op-alloc-hero-inner">
                <div class="op-alloc-hero-ic" aria-hidden="true"><i class="fa-solid fa-diagram-project"></i></div>
                <div>
                    <span class="op-alloc-eyebrow">Allocation overview</span>
                    <h4 class="op-alloc-title">Partner / Franchise Allocation Report</h4>
                    <p class="op-alloc-subtitle">Candidates and positions allocated to each partner</p>
                </div>
            </div>
            <div class="op-alloc-search">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" id="opPartnerSearch" placeholder="Search partner..." aria-label="Search partner">
            </div>
        </div>

        <div class="op-alloc-stats">
            <div class="op-alloc-stat op-alloc-stat--partner op-alloc-anim" style="--d: 1;">
                <span class="op-alloc-stat-ic" aria-hidden="true"><i class="fa-solid fa-handshake"></i></span>
                <div class="op-alloc-stat-body">
                    <span class="op-alloc-stat-value">{{ $totalPartners }}</span>
                    <span class="op-alloc-stat-label">Partners</span>
                </div>
                <i class="fa-solid fa-handshake op-alloc-stat-mark" aria-hidden="true"></i>
            </div>
            <div class="op-alloc-stat op-alloc-stat--candidate op-alloc-anim" style="--d: 2;">
                <span class="op-alloc-stat-ic" aria-hidden="true"><i class="fa-solid fa-user-check"></i></span>
                <div class="op-alloc-stat-body">
                    <span class="op-alloc-stat-value">{{ $totalCandidates }}</span>
                    <span class="op-alloc-stat-label">Candidates Allocated</span>
                    @if ($grandTotal > 0)
                        <span class="op-alloc-stat-share">{{ $candidateShare }}% of all allocations</span>
                    @endif
                </div>
                <i class="fa-solid fa-user-check op-alloc-stat-mark" aria-hidden="true"></i>
            </div>
            <div class="op-alloc-stat op-alloc-stat--position op-alloc-anim" style="--d: 3;">
                <span class="op-alloc-stat-ic" aria-hidden="true"><i class="fa-solid fa-briefcase"></i></span>
                <div class="op-alloc-stat-body">
                    <span class="op-alloc-stat-value">{{ $totalPositions }}</span>
                    <span class="op-alloc-stat-label">Positions Allocated</span>
                    @if ($grandTotal > 0)
                        <span class="op-alloc-stat-share">{{ $positionShare }}% of all allocations</span>
                    @endif
                </div>
                <i class="fa-solid fa-briefcase op-alloc-stat-mark" aria-hidden="true"></i>
            </div>
        </div>

        <div class="op-card op-alloc-card op-alloc-anim" style="--d: 4;">
            <div class="op-alloc-card-hd">
                <h5 class="op-alloc-card-title"><i class="fa-solid fa-table-list"></i> Allocation by partner</h5>
                <div class="op-alloc-card-meta">
                    <div class="op-alloc-legend">
                        <span>Candidates</span>
                        <span class="is-pos">Positions</span>
                    </div>
                    <span class="op-alloc-count">Showing <b id="opShownCount">{{ $totalPartners }}</b> of
                        <b>{{ $totalPartners }}</b> partners</span>
                </div>
            </div>
            <div class="op-alloc-scroll">
                <table class="op-alloc-table" id="opReportTable">
                    <thead>
                        <tr>
                            <th>Partner</th>
                            <th>Allocation split</th>
                            <th>Candidates</th>
                            <th>Positions</th>
                            <th>Date</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($grouped as $name => $rows)
                            @php
                                $candidateTotal = optional($rows->firstWhere('data_type', 'candidate'))->total ?? 0;
                                $positionTotal = optional($rows->firstWhere('data_type', 'position'))->total ?? 0;
                                $sum = $candidateTotal + $positionTotal;
                                $candidatePct = $sum > 0 ? round(($candidateTotal / $sum) * 100) : 0;
                                $lastDelivered = $rows->max('delivered_at');

                                // display-only additions
                                $partnerInitial = mb_strtoupper(mb_substr(trim((string) $name), 0, 1));
                                $avatarColor = $avatarColors[$loop->index % count($avatarColors)];
                            @endphp
                            <tr class="op-alloc-row" style="--av: {{ $avatarColor }};">
                                <td>
                                    <div class="op-alloc-partner">
                                        <span class="op-alloc-avatar">{{ $partnerInitial }}</span>
                                        <span class="op-alloc-partner-name">{{ $name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="op-alloc-split">
                                        <div class="op-alloc-splitbar"
                                            title="{{ $candidateTotal }} candidates / {{ $positionTotal }} positions">
                                            <span class="op-alloc-splitbar-fill"
                                                style="width: {{ $candidatePct }}%;"></span>
                                        </div>
                                        <span class="op-alloc-splitpct">
                                            @if ($sum > 0)
                                                <b class="c">{{ $candidatePct }}%</b><span>/</span><b
                                                    class="p">{{ 100 - $candidatePct }}%</b>
                                            @else
                                                &mdash;
                                            @endif
                                        </span>
                                    </div>
                                </td>
                                <td><span class="op-alloc-pill op-alloc-pill--candidate"><i
                                            class="fa-solid fa-user-check"></i>{{ $candidateTotal }}</span></td>
                                <td><span class="op-alloc-pill op-alloc-pill--position"><i
                                            class="fa-solid fa-briefcase"></i>{{ $positionTotal }}</span></td>
                                <td style="white-space:nowrap">
                                    {{ $lastDelivered ? \Carbon\Carbon::parse($lastDelivered)->format('d M Y') : '—' }}
                                </td>
                                <td class="op-alloc-total">{{ $sum }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="op-alloc-empty">
                                    <div class="op-alloc-empty-ic"><i class="fa-solid fa-inbox"></i></div>
                                    <p>No allocations yet.</p>
                                </td>
                            </tr>
                        @endforelse
                        <tr class="op-alloc-nomatch" id="opNoMatch" hidden>
                            <td colspan="6" class="op-alloc-empty">
                                <div class="op-alloc-empty-ic"><i class="fa-solid fa-magnifying-glass"></i></div>
                                <p>No partners match your search.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('opPartnerSearch')?.addEventListener('input', function(e) {
            const q = e.target.value.toLowerCase();
            document.querySelectorAll('#opReportTable .op-alloc-row').forEach(function(row) {
                const name = row.querySelector('.op-alloc-partner-name').textContent.toLowerCase();
                row.style.display = name.includes(q) ? '' : 'none';
            });
        });
    </script>

    {{-- display-only: "Showing x of y" counter and the "no match" row; runs after the search handler above and does not touch it --}}
    <script>
        (function() {
            var input = document.getElementById('opPartnerSearch');
            if (!input) return;
            var rows = document.querySelectorAll('#opReportTable .op-alloc-row');
            var shown = document.getElementById('opShownCount');
            var none = document.getElementById('opNoMatch');
            input.addEventListener('input', function() {
                var visible = 0;
                rows.forEach(function(r) {
                    if (r.style.display !== 'none') visible++;
                });
                if (shown) shown.textContent = visible;
                if (none) none.hidden = !(rows.length > 0 && visible === 0);
            });
        })();
    </script>

@endsection
