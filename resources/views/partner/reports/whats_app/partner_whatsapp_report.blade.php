@extends('partner_master.master')
@section('title', 'Partner WhatsApp Report')
@section('content')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Poppins:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap"
        rel="stylesheet">

    <style>
        .wpr {

            --wpr-ink: #10233f;
            --wpr-muted: #62738c;
            --wpr-line: #dfe9f5;
            --wpr-soft: #f3f8fd;
            --wpr-cyan: #06b6d4;
            --wpr-blue: #2563eb;
            --wpr-green: #059669;
            --wpr-violet: #6d28d9;
            --wpr-red: #dc2626;
            --wpr-amber: #c2410c;
            --wpr-shadow: 0 16px 40px rgba(25, 75, 145, .11);
            color: var(--wpr-ink);
            font-family: 'Poppins', Arial, sans-serif;
            font-size: 14px;
            padding: 70px 70px 70px 80px;
        }

        .wpr *,
        .wpr *::before,
        .wpr *::after {
            box-sizing: border-box;
        }

        .wpr h1,
        .wpr h2 {
            font-family: 'Space Grotesk', Arial, sans-serif;
            margin: 0;
        }

        .wpr a {
            text-decoration: none;
        }

        .wpr-hero {
            position: relative;
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
            align-items: center;
            justify-content: space-between;
            padding: 30px 34px;
            margin-bottom: 20px;
            overflow: hidden;
            color: #fff;
            background: linear-gradient(118deg, #0891b2 0%, #1d6fe0 52%, #4f46e5 100%);
            border-radius: 22px;
            box-shadow: 0 20px 44px rgba(37, 99, 235, .3);
        }

        .wpr-hero::before,
        .wpr-hero::after {
            content: '';
            position: absolute;
            border: 34px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            pointer-events: none;
        }

        .wpr-hero::before {
            width: 300px;
            height: 300px;
            top: -170px;
            right: 12%;
        }

        .wpr-hero::after {
            width: 190px;
            height: 190px;
            bottom: -120px;
            right: -40px;
        }

        .wpr-hero>* {
            position: relative;
            z-index: 1;
        }

        .wpr-eyebrow {
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            opacity: .88;
        }

        .wpr-hero h1 {
            font-size: 30px;
            line-height: 1.15;
            color: #fff;
        }

        .wpr-hero p {
            margin: 8px 0 0;
            max-width: 620px;
            color: rgba(255, 255, 255, .9);
        }

        .wpr-rates {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .wpr-rate {
            min-width: 138px;
            padding: 12px 16px;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 14px;
            backdrop-filter: blur(8px);
        }

        .wpr-rate strong {
            display: block;
            font: 700 24px/1.1 'JetBrains Mono', monospace;
        }

        .wpr-rate span {
            font-size: 12px;
            opacity: .9;
        }

        .wpr-alert {
            padding: 12px 16px;
            margin-bottom: 16px;
            border: 1px solid;
            border-radius: 12px;
            font-weight: 500;
        }

        .wpr-alert.error {
            color: #991b1b;
            background: #fef2f2;
            border-color: #fecaca;
        }

        .wpr-alert.warn {
            color: #9a3412;
            background: #fff7ed;
            border-color: #fed7aa;
        }

        .wpr-stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .wpr-tile {
            position: relative;
            min-height: 124px;
            padding: 18px;
            overflow: hidden;
            color: #fff;
            border-radius: 18px;
            box-shadow: var(--wpr-shadow);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .wpr-tile:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 44px rgba(25, 75, 145, .18);
        }

        .wpr-tile::after {
            content: '';
            position: absolute;
            width: 96px;
            height: 96px;
            right: -24px;
            bottom: -34px;
            background: rgba(255, 255, 255, .14);
            border-radius: 50%;
        }

        .wpr-tile.total {
            background: linear-gradient(135deg, #1e40af, #2563eb);
        }

        .wpr-tile.delivered {
            background: linear-gradient(135deg, #065f46, #059669);
        }

        .wpr-tile.read {
            background: linear-gradient(135deg, #5b21b6, #7c3aed);
        }

        .wpr-tile.pending {
            background: linear-gradient(135deg, #9a3412, #c2410c);
        }

        .wpr-tile.failed {
            background: linear-gradient(135deg, #991b1b, #dc2626);
        }

        .wpr-tile-label {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            opacity: .92;
        }

        .wpr-tile-value {
            margin: 9px 0 3px;
            font: 700 32px/1 'JetBrains Mono', monospace;
        }

        .wpr-tile-note {
            font-size: 12px;
            opacity: .9;
        }

        .wpr-insights {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(250px, .85fr) minmax(0, 1.2fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .wpr-card {
            min-width: 0;
            padding: 20px;
            background: #fff;
            border: 1px solid var(--wpr-line);
            border-radius: 18px;
            box-shadow: var(--wpr-shadow);
        }

        .wpr-card h2 {
            margin-bottom: 4px;
            font-size: 18px;
            color: var(--wpr-ink);
        }

        .wpr-card-sub {
            margin: 0 0 18px;
            color: var(--wpr-muted);
            font-size: 12.5px;
        }

        .wpr-bars {
            display: flex;
            gap: 7px;
            align-items: flex-end;
            height: 190px;
            padding-top: 22px;
            overflow-x: auto;
            overflow-y: hidden;
            border-bottom: 2px solid var(--wpr-line);
        }

        .wpr-bar-col {
            display: flex;
            flex: 1 0 30px;
            flex-direction: column;
            justify-content: flex-end;
            height: 100%;
            min-width: 30px;
        }

        .wpr-bar-value {
            margin-bottom: 3px;
            color: var(--wpr-muted);
            font: 700 11px 'JetBrains Mono', monospace;
            text-align: center;
        }

        .wpr-bar {
            width: 100%;
            min-height: 5px;
            overflow: hidden;
            background: linear-gradient(180deg, var(--wpr-cyan), var(--wpr-blue));
            border-radius: 7px 7px 2px 2px;
        }

        .wpr-bar-failed {
            display: block;
            background: var(--wpr-red);
        }

        .wpr-bar-labels {
            display: flex;
            gap: 7px;
            margin-top: 7px;
            overflow: hidden;
        }

        .wpr-bar-labels span {
            flex: 1 0 30px;
            min-width: 30px;
            color: var(--wpr-muted);
            font-size: 9.5px;
            text-align: center;
            white-space: nowrap;
        }

        .wpr-donut-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        .wpr-donut {
            display: grid;
            width: 148px;
            height: 148px;
            place-items: center;
            border-radius: 50%;
        }

        .wpr-donut-inner {
            display: grid;
            width: 98px;
            height: 98px;
            place-content: center;
            text-align: center;
            background: #fff;
            border-radius: 50%;
            box-shadow: inset 0 0 0 1px var(--wpr-line);
        }

        .wpr-donut-inner strong {
            font: 700 20px/1 'JetBrains Mono', monospace;
        }

        .wpr-donut-inner span {
            margin-top: 3px;
            color: var(--wpr-muted);
            font-size: 11px;
        }

        .wpr-legend {
            display: grid;
            gap: 7px;
            width: 100%;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .wpr-legend li {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 12.5px;
        }

        .wpr-legend b {
            font-family: 'JetBrains Mono', monospace;
        }

        .wpr-dot {
            display: inline-block;
            width: 9px;
            height: 9px;
            margin-right: 7px;
            border-radius: 50%;
        }

        .wpr-pos-list {
            display: grid;
            gap: 14px;
        }

        .wpr-pos-head {
            display: flex;
            gap: 12px;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .wpr-pos-name {
            overflow: hidden;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .wpr-pos-count {
            flex: none;
            color: var(--wpr-muted);
            font: 700 12px 'JetBrains Mono', monospace;
        }

        .wpr-track {
            height: 9px;
            overflow: hidden;
            background: #e8f0f9;
            border-radius: 99px;
        }

        .wpr-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--wpr-cyan), var(--wpr-blue));
            border-radius: 99px;
        }

        .wpr-pos-meta {
            margin-top: 5px;
            color: var(--wpr-muted);
            font-size: 11.5px;
        }

        .wpr-filter {
            margin-bottom: 20px;
        }

        .wpr-filter-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 12px;
        }

        .wpr-field label {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            font-weight: 600;
        }

        .wpr-field input,
        .wpr-field select {
            width: 100%;
            height: 40px;
            padding: 0 11px;
            color: var(--wpr-ink);
            background: var(--wpr-soft);
            border: 1px solid var(--wpr-line);
            border-radius: 10px;
            font: inherit;
            outline: none;
        }

        .wpr-field input:focus,
        .wpr-field select:focus {
            background: #fff;
            border-color: var(--wpr-blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .13);
        }

        .wpr-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-top: 14px;
        }

        .wpr-btn {
            display: inline-flex;
            height: 40px;
            padding: 0 17px;
            align-items: center;
            justify-content: center;
            color: var(--wpr-blue);
            background: #fff;
            border: 1px solid #bfd4f2;
            border-radius: 10px;
            cursor: pointer;
            font: 600 13px 'Poppins', Arial, sans-serif;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .wpr-btn:hover {
            color: var(--wpr-blue);
            box-shadow: 0 8px 18px rgba(37, 99, 235, .15);
            transform: translateY(-1px);
        }

        .wpr-btn.primary {
            color: #fff;
            background: linear-gradient(120deg, var(--wpr-cyan), var(--wpr-blue));
            border: 0;
        }

        .wpr-btn.export {
            margin-left: auto;
            color: #fff;
            background: linear-gradient(120deg, #047857, #059669);
            border: 0;
        }

        .wpr-table-card {
            padding: 0;
            overflow: hidden;
        }

        .wpr-table-head {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            justify-content: space-between;
            padding: 18px 20px;
        }

        .wpr-table-head h2 {
            margin: 0;
        }

        .wpr-table-count {
            color: var(--wpr-muted);
            font-size: 12.5px;
        }

        .wpr-table-wrap {
            overflow-x: auto;
        }

        .wpr-table {
            width: 100%;
            min-width: 980px;
            border-collapse: collapse;
        }

        .wpr-table th {
            padding: 12px 16px;
            color: #fff;
            background: linear-gradient(100deg, #0e7490, #1d4ed8);
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: .05em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .wpr-table td {
            padding: 13px 16px;
            border-bottom: 1px solid var(--wpr-line);
            vertical-align: middle;
        }

        .wpr-table tbody tr:nth-child(even) {
            background: #fafcff;
        }

        .wpr-table tbody tr:hover {
            background: #eef7ff;
        }

        .wpr-table tbody tr.is-failed {
            box-shadow: inset 4px 0 0 var(--wpr-red);
        }

        .wpr-partner {
            display: flex;
            gap: 10px;
            align-items: center;
            min-width: 170px;
        }

        .wpr-avatar {
            display: grid;
            flex: none;
            width: 36px;
            height: 36px;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, var(--wpr-cyan), var(--wpr-blue));
            border-radius: 11px;
            font: 700 14px 'Space Grotesk', Arial, sans-serif;
        }

        .wpr-strong {
            font-weight: 600;
        }

        .wpr-small {
            color: var(--wpr-muted);
            font-size: 12px;
        }

        .wpr-mono {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
        }

        .wpr-badge {
            display: inline-flex;
            gap: 6px;
            align-items: center;
            padding: 5px 10px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .wpr-badge::before {
            content: '';
            width: 7px;
            height: 7px;
            background: currentColor;
            border-radius: 50%;
        }

        .wpr-badge.pending {
            color: #9a3412;
            background: #ffedd5;
        }

        .wpr-badge.delivered {
            color: #065f46;
            background: #d1fae5;
        }

        .wpr-badge.read {
            color: #5b21b6;
            background: #ede9fe;
        }

        .wpr-badge.failed {
            color: #991b1b;
            background: #fee2e2;
        }

        .wpr-error {
            max-width: 240px;
            margin-top: 5px;
            color: #991b1b;
            font-size: 11.5px;
            line-height: 1.35;
        }

        .wpr-empty {
            padding: 56px 20px;
            color: var(--wpr-muted);
            text-align: center;
        }

        .wpr-empty strong {
            display: block;
            margin-bottom: 4px;
            color: var(--wpr-ink);
            font-size: 16px;
        }

        .wpr-empty-small {
            padding: 32px 10px;
            color: var(--wpr-muted);
            text-align: center;
        }

        .wpr-pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            background: var(--wpr-soft);
        }

        .wpr-page-links {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .wpr-disabled {
            pointer-events: none;
            opacity: .45;
        }

        @media (max-width: 1250px) {
            .wpr-stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .wpr-insights {
                grid-template-columns: minmax(0, 1.5fr) minmax(240px, 1fr);
            }

            .wpr-position-card {
                grid-column: 1 / -1;
            }

            .wpr-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .wpr {
                padding: 12px;
            }

            .wpr-hero {
                padding: 24px 20px;
                border-radius: 18px;
            }

            .wpr-hero h1 {
                font-size: 25px;
            }

            .wpr-rates,
            .wpr-rate {
                width: 100%;
            }

            .wpr-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .wpr-tile.total {
                grid-column: 1 / -1;
            }

            .wpr-tile-value {
                font-size: 28px;
            }

            .wpr-insights {
                grid-template-columns: minmax(0, 1fr);
            }

            .wpr-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .wpr-field.search {
                grid-column: 1 / -1;
            }

            .wpr-btn.export {
                margin-left: 0;
            }

            .wpr-actions .wpr-btn {
                flex: 1 1 130px;
            }
        }
    </style>

    @php
        $total = max(1, $stats['total']);
        $deliveredOnly = $stats['delivered'] - $stats['read'];
        $readStop = round(($stats['read'] / $total) * 100, 2);
        $deliveredStop = round($readStop + ($deliveredOnly / $total) * 100, 2);
        $pendingStop = round($deliveredStop + ($stats['pending'] / $total) * 100, 2);
        $donut = $stats['total']
            ? "conic-gradient(#6d28d9 0 {$readStop}%, #059669 {$readStop}% {$deliveredStop}%, #c2410c {$deliveredStop}% {$pendingStop}%, #dc2626 {$pendingStop}% 100%)"
            : 'conic-gradient(#e8f0f9 0 100%)';
        $statusLabels = ['pending' => 'Pending', 'delivered' => 'Delivered', 'read' => 'Read', 'failed' => 'Failed'];
        $baseFilters = request()->except(['page', 'refresh', 'export']);
    @endphp

    <div class="wpr">
        <section class="wpr-hero">
            <div>
                <div class="wpr-eyebrow">WhatsApp Campaign Report</div>
                <h1>Partner Position Alerts</h1>
                <p>Track position notifications sent to partners, along with delivery, read and failure status.</p>
            </div>
            <div class="wpr-rates">
                <div class="wpr-rate"><strong>{{ number_format($stats['delivery_rate'], 1) }}%</strong><span>Delivery
                        rate</span></div>
                <div class="wpr-rate"><strong>{{ number_format($stats['read_rate'], 1) }}%</strong><span>Read rate</span>
                </div>
                <div class="wpr-rate"><strong>{{ number_format($stats['partners']) }}</strong><span>Partners reached</span>
                </div>
            </div>
        </section>

        @if ($apiError)
            <div class="wpr-alert error">{{ $apiError }} Please try again shortly.</div>
        @endif
        @if ($truncated)
            <div class="wpr-alert warn">This date range has more records than the report can load. Please select a shorter
                range.</div>
        @endif

        <section class="wpr-stats" aria-label="Message summary">
            <div class="wpr-tile total">
                <div class="wpr-tile-label">Total messages</div>
                <div class="wpr-tile-value">{{ number_format($stats['total']) }}</div>
                <div class="wpr-tile-note">Accepted by WhatsApp</div>
            </div>
            <div class="wpr-tile delivered">
                <div class="wpr-tile-label">Delivered</div>
                <div class="wpr-tile-value">{{ number_format($stats['delivered']) }}</div>
                <div class="wpr-tile-note">Includes read messages</div>
            </div>
            <div class="wpr-tile read">
                <div class="wpr-tile-label">Read</div>
                <div class="wpr-tile-value">{{ number_format($stats['read']) }}</div>
                <div class="wpr-tile-note">Opened by partners</div>
            </div>
            <div class="wpr-tile pending">
                <div class="wpr-tile-label">Pending</div>
                <div class="wpr-tile-value">{{ number_format($stats['pending']) }}</div>
                <div class="wpr-tile-note">Awaiting delivery update</div>
            </div>
            <div class="wpr-tile failed">
                <div class="wpr-tile-label">Failed</div>
                <div class="wpr-tile-value">{{ number_format($stats['failed']) }}</div>
                <div class="wpr-tile-note">Could not be delivered</div>
            </div>
        </section>

        <section class="wpr-insights">
            <div class="wpr-card">
                <h2>Daily activity</h2>
                <p class="wpr-card-sub">Messages per day, with failures shown in red. The latest 14 active days are
                    displayed.</p>
                @if (count($daily))
                    <div class="wpr-bars">
                        @foreach ($daily as $day)
                            @php $failedHeight = $day['total'] ? round(($day['failed'] / $day['total']) * 100, 2) : 0; @endphp
                            <div class="wpr-bar-col"
                                title="{{ $day['label'] }}: {{ $day['total'] }} sent, {{ $day['delivered'] }} delivered, {{ $day['failed'] }} failed">
                                <div class="wpr-bar-value">{{ $day['total'] }}</div>
                                <div class="wpr-bar" style="height: {{ $day['height'] }}%">
                                    <span class="wpr-bar-failed" style="height: {{ $failedHeight }}%"></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="wpr-bar-labels">
                        @foreach ($daily as $day)
                            <span>{{ $day['label'] }}</span>
                        @endforeach
                    </div>
                @else
                    <div class="wpr-empty-small">No activity in this period.</div>
                @endif
            </div>

            <div class="wpr-card">
                <h2>Status split</h2>
                <p class="wpr-card-sub">Latest status of every message.</p>
                <div class="wpr-donut-wrap">
                    <div class="wpr-donut" style="background: {{ $donut }}">
                        <div class="wpr-donut-inner">
                            <strong>{{ number_format($stats['total']) }}</strong>
                            <span>Messages</span>
                        </div>
                    </div>
                    <ul class="wpr-legend">
                        <li><span><i class="wpr-dot"
                                    style="background:#6d28d9"></i>Read</span><b>{{ number_format($stats['read']) }}</b>
                        </li>
                        <li><span><i class="wpr-dot" style="background:#059669"></i>Delivered,
                                unread</span><b>{{ number_format($deliveredOnly) }}</b></li>
                        <li><span><i class="wpr-dot"
                                    style="background:#c2410c"></i>Pending</span><b>{{ number_format($stats['pending']) }}</b>
                        </li>
                        <li><span><i class="wpr-dot"
                                    style="background:#dc2626"></i>Failed</span><b>{{ number_format($stats['failed']) }}</b>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="wpr-card wpr-position-card">
                <h2>Top positions</h2>
                <p class="wpr-card-sub">Highest message volume and delivery rate.</p>
                @if (count($positions))
                    <div class="wpr-pos-list">
                        @foreach ($positions as $position)
                            <div>
                                <div class="wpr-pos-head">
                                    <span class="wpr-pos-name"
                                        title="{{ $position['position'] }}">{{ $position['position'] }}</span>
                                    <span class="wpr-pos-count">{{ number_format($position['total']) }}</span>
                                </div>
                                <div class="wpr-track">
                                    <div class="wpr-fill" style="width: {{ $position['rate'] }}%"></div>
                                </div>
                                <div class="wpr-pos-meta">{{ $position['rate'] }}% delivered ·
                                    {{ number_format($position['read']) }} read · {{ number_format($position['failed']) }}
                                    failed</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="wpr-empty-small">No position data in this period.</div>
                @endif
            </div>
        </section>

        <section class="wpr-card wpr-filter">
            <form method="GET" action="{{ route('partner.whatsapp.report') }}">
                <div class="wpr-filter-grid">
                    <div class="wpr-field">
                        <label for="wpr-from">From date</label>
                        <input id="wpr-from" type="date" name="from" value="{{ $from }}">
                    </div>
                    <div class="wpr-field">
                        <label for="wpr-to">To date</label>
                        <input id="wpr-to" type="date" name="to" value="{{ $to }}">
                    </div>
                    <div class="wpr-field">
                        <label for="wpr-status">Status</label>
                        <select id="wpr-status" name="status">
                            <option value="">All status</option>
                            @foreach ($statusLabels as $value => $label)
                                <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                                    {{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="wpr-field">
                        <label for="wpr-position">Position</label>
                        <select id="wpr-position" name="position">
                            <option value="">All positions</option>
                            @foreach ($positionOptions as $positionName)
                                <option value="{{ $positionName }}"
                                    {{ request('position') === $positionName ? 'selected' : '' }}>{{ $positionName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="wpr-field">
                        <label for="wpr-sender">Sent by</label>
                        <select id="wpr-sender" name="sender">
                            <option value="">All users</option>
                            @foreach ($senderOptions as $senderId => $senderName)
                                <option value="{{ $senderId }}"
                                    {{ (string) request('sender') === (string) $senderId ? 'selected' : '' }}>
                                    {{ $senderName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="wpr-field search">
                        <label for="wpr-q">Search</label>
                        <input id="wpr-q" type="search" name="q" value="{{ request('q') }}"
                            placeholder="Partner or mobile">
                    </div>
                </div>
                <div class="wpr-actions">
                    <button type="submit" class="wpr-btn primary">Apply filters</button>
                    <a class="wpr-btn" href="{{ route('partner.whatsapp.report') }}">Reset</a>
                    <a class="wpr-btn"
                        href="{{ route('partner.whatsapp.report', array_merge($baseFilters, ['refresh' => 1])) }}">Refresh
                        status</a>
                    {{-- <a class="wpr-btn export"
                        href="{{ route('partner.whatsapp.report', array_merge($baseFilters, ['export' => 'csv'])) }}">Export
                        CSV</a> --}}
                </div>
            </form>
        </section>

        <section class="wpr-card wpr-table-card">
            <div class="wpr-table-head">
                <h2>Message log</h2>
                <span class="wpr-table-count">{{ number_format($logs->total()) }}
                    {{ \Illuminate\Support\Str::plural('record', $logs->total()) }}</span>
            </div>
            <div class="wpr-table-wrap">
                <table class="wpr-table">
                    <thead>
                        <tr>
                            <th>Partner</th>
                            <th>Position</th>
                            <th>Sent on</th>
                            <th>Status</th>
                            <th>Sent by</th>
                            <th>Reference</th>
                            <th>Message ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr class="{{ $log['status'] === 'failed' ? 'is-failed' : '' }}">
                                <td>
                                    <div class="wpr-partner">
                                        <span
                                            class="wpr-avatar">{{ mb_strtoupper(mb_substr($log['partner'], 0, 1)) }}</span>
                                        <div>
                                            <div class="wpr-strong">{{ $log['partner'] }}</div>
                                            <div class="wpr-small wpr-mono">
                                                {{ $log['number'] ? '+' . $log['number'] : '—' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="wpr-strong">{{ $log['position'] }}</td>
                                <td>
                                    <div>{{ $log['date_label'] }}</div>
                                    <div class="wpr-small">{{ $log['time_label'] }}</div>
                                </td>
                                <td>
                                    <span
                                        class="wpr-badge {{ $log['status'] }}">{{ $statusLabels[$log['status']] }}</span>
                                    @if ($log['status'] === 'failed' && $log['error'] !== '')
                                        <div class="wpr-error">{{ $log['error'] }}</div>
                                    @endif
                                </td>
                                <td>{{ $log['sender_name'] }}</td>
                                <td class="wpr-mono">{{ $log['reference'] ?: '—' }}</td>
                                <td class="wpr-mono" title="{{ $log['message_id'] }}">
                                    {{ \Illuminate\Support\Str::limit($log['message_id'], 22) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="wpr-empty">
                                        <strong>No messages found</strong>
                                        Try a wider date range or remove some filters.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($logs->lastPage() > 1)
                <div class="wpr-pagination">
                    <span class="wpr-small">Showing {{ $logs->firstItem() }} to {{ $logs->lastItem() }} of
                        {{ number_format($logs->total()) }}</span>
                    <div class="wpr-page-links">
                        <a class="wpr-btn {{ $logs->onFirstPage() ? 'wpr-disabled' : '' }}"
                            href="{{ $logs->previousPageUrl() ?: '#' }}">Previous</a>
                        <span class="wpr-small">Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }}</span>
                        <a class="wpr-btn {{ $logs->hasMorePages() ? '' : 'wpr-disabled' }}"
                            href="{{ $logs->nextPageUrl() ?: '#' }}">Next</a>
                    </div>
                </div>
            @endif
        </section>
    </div>
@endsection
