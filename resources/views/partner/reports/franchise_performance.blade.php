@extends('partner_master.master')
@section('title', 'Franchise Performance')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        .fp-root {
            --fp-surface: #ffffff;
            --fp-plane: #f5f6fb;
            --fp-ink: #191919;
            --fp-ink-2: #666666;
            --fp-grid: #e7e7e7;
            --fp-axis: #c2c2c2;
            --fp-border: #E8E8FA;
            --fp-series-1: #257de0;
            /* blue */
            --fp-series-3: #00b894;
            /* aqua */
            --fp-series-7: #6a4ce2;
            /* violet */
            --fp-critical: #dc3c3d;
            --fp-good: #0aac23;
            font-family: "Poppins", sans-serif;
            color: var(--fp-ink);
        }

        html[data-theme="dark"] .fp-root {
            --fp-surface: #151a24;
            --fp-plane: #0f131b;
            --fp-ink: #efefef;
            --fp-ink-2: #9c9c9c;
            --fp-grid: #2a2f3a;
            --fp-axis: #474747;
            --fp-border: #24272d;
            --fp-series-1: #338ced;
            --fp-series-3: #00a888;
            --fp-series-7: #9887ef;
        }

        .fp-root * {
            box-sizing: border-box;
        }

        /* ---------- hero ---------- */
        .fp-hero {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 28px 32px;
            margin-bottom: 22px;
            color: #fff;
            background: linear-gradient(120deg, #1e1b4b 0%, #3730a3 45%, #0e7490 100%);
            box-shadow: 0 26px 50px -28px rgba(30, 27, 75, .75);
        }

        .fp-hero::after {
            content: "";
            position: absolute;
            right: -80px;
            top: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, .18), transparent 70%);
        }

        .fp-hero-row {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            flex-wrap: wrap;
        }

        .fp-eyebrow {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            opacity: .8;
        }

        .fp-hero h2 {
            color: #fff;
            font-weight: 700;
            font-size: 28px;
            margin: 6px 0 4px;
        }

        .fp-hero p {
            margin: 0;
            opacity: .85;
            font-size: 14px;
        }

        .fp-hero-big {
            text-align: right;
        }

        .fp-hero-big strong {
            display: block;
            font-size: 46px;
            line-height: 1;
            font-weight: 800;
        }

        .fp-hero-big span {
            font-size: 12.5px;
            opacity: .85;
        }

        /* ---------- filters ---------- */
        .fp-filters {
            display: flex;
            gap: 12px;
            align-items: flex-end;
            flex-wrap: wrap;
            background: var(--fp-surface);
            border: 1px solid var(--fp-border);
            border-radius: 18px;
            padding: 16px 18px;
            margin-bottom: 22px;
            box-shadow: 0 14px 30px -24px rgba(8, 58, 94, .45);
        }

        .fp-filters label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--fp-ink-2);
            margin-bottom: 5px;
        }

        .fp-filters .form-control {
            border-radius: 10px;
            height: 42px;
            min-width: 170px;
            border-color: var(--fp-border);
            background: var(--fp-surface);
            color: var(--fp-ink);
        }

        .fp-btn {
            height: 42px;
            border: 0;
            border-radius: 10px;
            padding: 0 20px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .fp-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #3730a3, #0e7490);
            box-shadow: 0 10px 20px -10px rgba(55, 48, 163, .8);
        }

        .fp-btn-ghost {
            color: var(--fp-ink-2);
            background: var(--fp-plane);
            border: 1px solid var(--fp-border);
        }

        /* ---------- stat tiles ---------- */
        .fp-tiles {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        .fp-tile {
            background: var(--fp-surface);
            border: 1px solid var(--fp-border);
            border-radius: 18px;
            padding: 18px 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 18px 36px -26px rgba(8, 58, 94, .5);
            transition: transform .2s;
        }

        .fp-tile:hover {
            transform: translateY(-3px);
        }

        .fp-tile::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 4px;
            background: var(--tile-c);
        }

        .fp-tile-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .fp-tile-lbl {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--fp-ink-2);
        }

        .fp-tile-ic {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--tile-c);
            background: color-mix(in srgb, var(--tile-c) 12%, transparent);
        }

        .fp-tile-val {
            font-size: 30px;
            font-weight: 800;
            margin-top: 10px;
            color: var(--fp-ink);
        }

        .fp-tile-sub {
            font-size: 12px;
            color: var(--fp-ink-2);
        }

        /* ---------- chart cards ---------- */
        .fp-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        .fp-card {
            background: var(--fp-surface);
            border: 1px solid var(--fp-border);
            border-radius: 20px;
            padding: 20px 22px;
            box-shadow: 0 18px 36px -26px rgba(8, 58, 94, .5);
            min-width: 0;
        }

        .fp-card-head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 14px;
        }

        .fp-card-title {
            font-size: 15.5px;
            font-weight: 700;
            color: var(--fp-ink);
            margin: 0;
        }

        .fp-card-sub {
            font-size: 12px;
            color: var(--fp-ink-2);
        }

        .fp-chart {
            position: relative;
            height: 300px;
        }

        .fp-chart-sm {
            position: relative;
            height: 300px;
        }

        .fp-empty-chart {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--fp-ink-2);
            font-size: 13px;
        }

        /* ---------- leaderboard ---------- */
        .fp-table-wrap {
            overflow-x: auto;
        }

        .fp-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
            font-size: 13px;
        }

        .fp-table th {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--fp-ink-2);
            padding: 0 12px;
            white-space: nowrap;
            text-align: left;
        }

        .fp-table td {
            background: var(--fp-plane);
            padding: 12px;
            color: var(--fp-ink);
            white-space: nowrap;
        }

        .fp-table td:first-child {
            border-radius: 12px 0 0 12px;
        }

        .fp-table td:last-child {
            border-radius: 0 12px 12px 0;
        }

        .fp-rank {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12.5px;
            background: var(--fp-surface);
            border: 1px solid var(--fp-border);
        }

        .fp-rank.top {
            color: #fff;
            border: 0;
            background: linear-gradient(135deg, #3730a3, #0e7490);
        }

        .fp-name {
            font-weight: 600;
            text-transform: capitalize;
        }

        .fp-num {
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .fp-rate {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 130px;
        }

        .fp-rate-bar {
            flex: 1;
            height: 6px;
            border-radius: 6px;
            background: var(--fp-grid);
            overflow: hidden;
        }

        .fp-rate-bar span {
            display: block;
            height: 100%;
            border-radius: 6px;
            background: var(--fp-series-3);
        }

        .fp-pill {
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 11.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .fp-pill-bad {
            background: color-mix(in srgb, var(--fp-critical) 12%, transparent);
            color: var(--fp-critical);
        }

        .fp-pill-ok {
            background: color-mix(in srgb, var(--fp-good) 12%, transparent);
            color: #006c10;
        }

        html[data-theme="dark"] .fp-pill-ok {
            color: #53c556;
        }

        .fp-muted {
            color: var(--fp-ink-2);
        }

        @media (max-width: 1200px) {
            .fp-tiles {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 992px) {
            .fp-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 620px) {
            .fp-tiles {
                grid-template-columns: repeat(2, 1fr);
            }

            .fp-hero-big {
                text-align: left;
            }
        }

        .fp-presets {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            background: var(--fp-plane);
            border: 1px solid var(--fp-border);
            border-radius: 12px;
            padding: 4px;
        }

        .fp-preset {
            padding: 7px 12px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            color: var(--fp-ink-2);
            text-decoration: none;
        }

        .fp-preset:hover {
            color: #3730a3;
        }

        .fp-preset.active {
            color: #fff;
            background: linear-gradient(135deg, #3730a3, #0e7490);
        }
    </style>

    @php
        $fmtHours = function ($h) {
            if ($h === null) {
                return '—';
            }
            return $h >= 24 ? floor($h / 24) . 'd ' . $h % 24 . 'h' : $h . 'h';
        };
    @endphp

    <div class="content-body">
        <div class="container-fluid fp-root">

            {{-- HERO --}}
            <div class="fp-hero">
                <div class="fp-hero-row">
                    <div>
                        <div class="fp-eyebrow"><i class="fa-solid fa-chart-line"></i> Franchise Performance</div>
                        <h2>How our franchises are performing</h2>
                        <p>{{ \Carbon\Carbon::parse($from)->format('d M Y') }} –
                            {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
                            · CVs counted by upload date</p>
                    </div>
                    <div class="fp-hero-big">
                        <strong>{{ number_format($summary['cvs']) }}</strong>
                        <span>CVs uploaded in this period</span>
                    </div>
                </div>
            </div>

            {{-- FILTERS --}}
            <form method="GET" action="{{ route('franchise.performance') }}" class="fp-filters">
                <div>
                    <label for="fp_from">From</label>
                    <input type="date" id="fp_from" name="from" class="form-control" value="{{ $from }}">
                </div>
                <div>
                    <label for="fp_to">To</label>
                    <input type="date" id="fp_to" name="to" class="form-control" value="{{ $to }}">
                </div>
                <div>
                    <label for="fp_franchise">Franchise</label>
                    <select id="fp_franchise" name="franchise" class="form-control">
                        <option value="">All Franchises</option>
                        @foreach ($allFranchises as $f)
                            <option value="{{ $f->id }}" {{ (int) $selected === (int) $f->id ? 'selected' : '' }}>
                                {{ ucwords(strtolower($f->name)) }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="fp-btn fp-btn-primary"><i class="fa-solid fa-filter"></i> Apply</button>

                @php
                    $presets = [
                        '30 Days' => now()->subDays(29),
                        '3 Months' => now()->subMonths(3),
                        '6 Months' => now()->subMonths(6),
                        '1 Year' => now()->subYear(),
                        'All Time' => \Carbon\Carbon::parse('2020-01-01'),
                    ];
                @endphp
                <div class="fp-presets">
                    @foreach ($presets as $label => $start)
                        <a href="{{ route('franchise.performance', array_filter(['from' => $start->toDateString(), 'to' => now()->toDateString(), 'franchise' => $selected])) }}"
                            class="fp-preset {{ $from === $start->toDateString() ? 'active' : '' }}">{{ $label }}</a>
                    @endforeach
                </div>
                <a href="{{ route('franchise.performance') }}" class="fp-btn fp-btn-ghost"><i
                        class="fa-solid fa-rotate-left"></i> Reset</a>
            </form>

            {{-- STAT TILES --}}
            <div class="fp-tiles">
                <div class="fp-tile" style="--tile-c: var(--fp-series-1);">
                    <div class="fp-tile-top"><span class="fp-tile-lbl">Active Franchises</span>
                        <span class="fp-tile-ic"><i class="fa-solid fa-store"></i></span>
                    </div>
                    <div class="fp-tile-val">{{ $summary['active'] }}</div>
                    <div class="fp-tile-sub">of {{ $summary['total'] }} added candidates or CVs</div>
                </div>
                <div class="fp-tile" style="--tile-c: var(--fp-series-7);">
                    <div class="fp-tile-top"><span class="fp-tile-lbl">Requirements Engaged</span>
                        <span class="fp-tile-ic"><i class="fa-solid fa-briefcase"></i></span>
                    </div>
                    <div class="fp-tile-val">{{ number_format($summary['engaged']) }}</div>
                    <div class="fp-tile-sub">tagged or started by franchises</div>
                </div>
                <div class="fp-tile" style="--tile-c: var(--fp-series-3);">
                    <div class="fp-tile-top"><span class="fp-tile-lbl">Candidates Added</span>
                        <span class="fp-tile-ic"><i class="fa-solid fa-user-plus"></i></span>
                    </div>
                    <div class="fp-tile-val">{{ number_format($summary['candidates']) }}</div>
                    <div class="fp-tile-sub">to pipelines in this period</div>
                </div>
                <div class="fp-tile" style="--tile-c: var(--fp-series-1);">
                    <div class="fp-tile-top"><span class="fp-tile-lbl">Avg Time to First CV</span>
                        <span class="fp-tile-ic"><i class="fa-solid fa-stopwatch"></i></span>
                    </div>
                    <div class="fp-tile-val">{{ $fmtHours($summary['avg_hours']) }}</div>
                    <div class="fp-tile-sub">from tag to first CV upload</div>
                </div>
                <div class="fp-tile" style="--tile-c: var(--fp-critical);">
                    <div class="fp-tile-top"><span class="fp-tile-lbl">Overdue Now</span>
                        <span class="fp-tile-ic"><i class="fa-solid fa-triangle-exclamation"></i></span>
                    </div>
                    <div class="fp-tile-val">{{ $summary['overdue'] }}</div>
                    <div class="fp-tile-sub">no CV after {{ $hours }}h deadline</div>
                </div>
            </div>

            {{-- CHARTS ROW 1 --}}
            <div class="fp-grid">
                <div class="fp-card">
                    <div class="fp-card-head">
                        <h4 class="fp-card-title">CVs uploaded per day</h4>
                        <span class="fp-card-sub">All selected franchises</span>
                    </div>
                    <div class="fp-chart"><canvas id="fpTrend" aria-label="CVs uploaded per day"></canvas></div>
                </div>
                <div class="fp-card">
                    <div class="fp-card-head">
                        <h4 class="fp-card-title">Working status</h4>
                        <span class="fp-card-sub">Requirements by status</span>
                    </div>
                    <div class="fp-chart-sm"><canvas id="fpStatus" aria-label="Requirements by working status"></canvas>
                    </div>
                </div>
            </div>

            {{-- CHARTS ROW 2 --}}
            <div class="fp-card" style="margin-bottom:18px;">
                <div class="fp-card-head">
                    <h4 class="fp-card-title">Top franchises by CVs uploaded</h4>
                    <span class="fp-card-sub">Top 10 in this period</span>
                </div>
                <div class="fp-chart" id="fpTopWrap"><canvas id="fpTop"
                        aria-label="Top franchises by CVs uploaded"></canvas></div>
            </div>

            {{-- LEADERBOARD --}}
            <div class="fp-card">
                <div class="fp-card-head">
                    <h4 class="fp-card-title">Franchise leaderboard</h4>
                    <span class="fp-card-sub">Sorted by CVs uploaded</span>
                </div>
                <div class="fp-table-wrap">
                    <table class="fp-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Franchise</th>
                                <th>Requirements</th>
                                <th>Candidates</th>
                                <th>CVs Uploaded</th>
                                <th>CV Rate</th>
                                <th>Avg Time to CV</th>
                                <th>Overdue</th>
                                <th>Last Activity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $i => $r)
                                <tr>
                                    <td><span
                                            class="fp-rank {{ $i < 3 && $r->cvs > 0 ? 'top' : '' }}">{{ $i + 1 }}</span>
                                    </td>
                                    <td class="fp-name">{{ strtolower($r->name) }}</td>
                                    <td class="fp-num">{{ $r->engaged }}</td>
                                    <td class="fp-num">{{ $r->candidates }}</td>
                                    <td class="fp-num">{{ $r->cvs }}
                                        @if ($r->cv_positions)
                                            <span class="fp-muted" style="font-weight:400;">· {{ $r->cv_positions }}
                                                req.</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($r->cv_rate === null)
                                            <span class="fp-muted">—</span>
                                        @else
                                            <div class="fp-rate">
                                                <div class="fp-rate-bar"><span
                                                        style="width: {{ $r->cv_rate }}%"></span></div>
                                                <span class="fp-num">{{ $r->cv_rate }}%</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="fp-num">{{ $fmtHours($r->avg_hours) }}</td>
                                    <td>
                                        @if ($r->engaged === 0)
                                            <span class="fp-muted">—</span>
                                        @elseif ($r->overdue > 0)
                                            <span class="fp-pill fp-pill-bad"><i
                                                    class="fa-solid fa-triangle-exclamation"></i>
                                                {{ $r->overdue }} overdue</span>
                                        @else
                                            <span class="fp-pill fp-pill-ok"><i class="fa-solid fa-circle-check"></i> On
                                                track</span>
                                        @endif
                                    </td>
                                    <td class="fp-muted">
                                        {{ $r->last_activity ? \Carbon\Carbon::parse($r->last_activity)->format('d M Y') : 'No activity' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="fp-muted" style="text-align:center;">No franchises found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        (function() {
            var data = @json($charts);
            var root = document.querySelector('.fp-root');
            var css = function(v) {
                return getComputedStyle(root).getPropertyValue(v).trim();
            };

            var ink2 = css('--fp-ink-2'),
                grid = css('--fp-grid'),
                axis = css('--fp-axis');
            var blue = css('--fp-series-1'),
                aqua = css('--fp-series-3'),
                surface = css('--fp-surface');

            Chart.defaults.font.family = 'Poppins, sans-serif';
            Chart.defaults.font.size = 12;
            Chart.defaults.color = ink2;

            var tooltip = {
                backgroundColor: '#1e1b4b',
                padding: 10,
                cornerRadius: 8,
                displayColors: false,
                titleFont: {
                    weight: '600'
                }
            };

            var scaleCommon = {
                grid: {
                    color: grid,
                    drawTicks: false
                },
                border: {
                    color: axis
                },
                ticks: {
                    padding: 8
                }
            };

            function emptyState(canvasId, text) {
                var box = document.getElementById(canvasId).parentElement;
                box.innerHTML = '<div class="fp-empty-chart">' + text + '</div>';
            }

            // 1. Daily trend (line + crosshair tooltip)
            if (data.trend.values.some(function(v) {
                    return v > 0;
                })) {
                var ctx = document.getElementById('fpTrend').getContext('2d');
                var grad = ctx.createLinearGradient(0, 0, 0, 300);
                grad.addColorStop(0, blue + '33');
                grad.addColorStop(1, blue + '00');

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.trend.labels,
                        datasets: [{
                            label: 'CVs uploaded',
                            data: data.trend.values,
                            borderColor: blue,
                            backgroundColor: grad,
                            fill: true,
                            borderWidth: 2,
                            tension: .3,
                            cubicInterpolationMode: 'monotone',
                            pointRadius: 0,
                            pointHoverRadius: 5,
                            pointHoverBackgroundColor: blue,
                            pointHoverBorderColor: surface,
                            pointHoverBorderWidth: 2
                        }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: tooltip
                        },
                        scales: {
                            x: Object.assign({}, scaleCommon, {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    maxTicksLimit: 10,
                                    padding: 8
                                }
                            }),
                            y: Object.assign({}, scaleCommon, {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    padding: 8
                                }
                            })
                        }
                    }
                });
            } else {
                emptyState('fpTrend', 'No CVs uploaded in this period.');
            }

            // 2. Working status (one hue, horizontal bars)
            if (data.status.values.some(function(v) {
                    return v > 0;
                })) {
                new Chart(document.getElementById('fpStatus'), {
                    type: 'bar',
                    data: {
                        labels: data.status.labels,
                        datasets: [{
                            label: 'Requirements',
                            data: data.status.values,
                            backgroundColor: aqua,
                            borderRadius: 4,
                            borderSkipped: 'start',
                            maxBarThickness: 18
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: tooltip
                        },
                        scales: {
                            x: Object.assign({}, scaleCommon, {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    padding: 8
                                }
                            }),
                            y: Object.assign({}, scaleCommon, {
                                grid: {
                                    display: false
                                }
                            })
                        }
                    }
                });
            } else {
                emptyState('fpStatus', 'No requirements engaged yet.');
            }

            // 3. Top franchises (one hue, horizontal bars)
            if (data.top.values.length) {
                document.getElementById('fpTopWrap').style.height = Math.max(180, data.top.values.length * 38 + 40) +
                    'px';
                new Chart(document.getElementById('fpTop'), {
                    type: 'bar',
                    data: {
                        labels: data.top.labels.map(function(n) {
                            return (n || '').replace(/\b\w/g, function(c) {
                                return c.toUpperCase();
                            });
                        }),
                        datasets: [{
                            label: 'CVs uploaded',
                            data: data.top.values,
                            backgroundColor: blue,
                            borderRadius: 4,
                            borderSkipped: 'start',
                            maxBarThickness: 20
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: tooltip
                        },
                        scales: {
                            x: Object.assign({}, scaleCommon, {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    padding: 8
                                }
                            }),
                            y: Object.assign({}, scaleCommon, {
                                grid: {
                                    display: false
                                }
                            })
                        }
                    }
                });
            } else {
                emptyState('fpTop', 'No CVs uploaded in this period.');
            }
        })();
    </script>

@endsection
