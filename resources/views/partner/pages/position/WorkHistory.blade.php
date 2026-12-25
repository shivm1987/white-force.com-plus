@extends('partner_master.master')
@section('title', 'single franchise wise Work History')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link href="{{ url('assets/css/partner/work_history.css') }}" rel="stylesheet">
    </link>

    <div class="content-body wh" style="margin-top:5px; margin-right:10px;">
        <div class="container">

            <div class="wh-hero anim">
                <div class="wh-hero-l">
                    <h3><i class="fa-solid fa-chart-line"></i> Work History</h3>
                    <p>White Force {{ ucfirst(Auth::user()->software_category) }}</p>
                </div>
                @php
                    $curPeriod = request('period', 'all');
                    $baseQuery = collect(request()->except('period', 'page'))->toArray();
                @endphp
                <div class="wh-hero-r">
                    <a href="{{ request()->fullUrlWithQuery(array_merge($baseQuery, ['period' => 'month'])) }}"
                        class="wh-period {{ $curPeriod === 'month' ? 'active' : '' }}">This Month</a>
                    <a href="{{ request()->fullUrlWithQuery(array_merge($baseQuery, ['period' => 'quarter'])) }}"
                        class="wh-period {{ $curPeriod === 'quarter' ? 'active' : '' }}">Last 3 Months</a>
                    <a href="{{ request()->fullUrlWithQuery(array_merge($baseQuery, ['period' => 'all'])) }}"
                        class="wh-period {{ $curPeriod === 'all' ? 'active' : '' }}">All Time</a>
                </div>

            </div>

            {{-- KPI CARDS --}}
            <div class="wh-kpis anim" style="animation-delay:.05s">
                @foreach ($kpis as $kpi)
                    <div class="wh-kpi {{ $kpi['k'] }}">
                        <div class="uperDual">
                            <div class="labelNum">
                                <div class="wh-kpi-lbl">{{ $kpi['label'] }}</div>
                                <div class="wh-kpi-num">{{ $kpi['num'] }}</div>
                            </div>
                            <div class="wh-kpi-ic"><i class="fa-solid {{ $kpi['icon'] }}"></i></div>
                        </div>
                        <div class="wh-kpi-sub">{!! $kpi['sub'] !!}</div>
                    </div>
                @endforeach
            </div>

            {{-- CHART + STATUS SPLIT --}}
            <div class="wh-grid anim" style="animation-delay:.1s">
                <div class="wh-panel">
                    <div class="wh-panel-hd"><i class="fa-solid fa-chart-column"></i> CVs Added — Monthly</div>
                    <div class="wh-chart">
                        <div class="wh-bars">
                            @foreach ($monthly as $mon => $val)
                                <div class="wh-bar-col">
                                    <span class="wh-bar-val">{{ $val }}</span>
                                    <div class="wh-bar" style="height: {{ round(($val / $maxMonthly) * 100) }}%"></div>
                                    <span class="wh-bar-mon">{{ $mon }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="wh-panel">
                    <div class="wh-panel-hd"><i class="fa-solid fa-layer-group"></i> Position Status</div>
                    <div class="wh-summary">
                        @foreach ($statusSplit as $st)
                            <div class="wh-srow">
                                <span class="wh-sdot" style="background: {{ $st['color'] }}"></span>
                                <span class="wh-sname">{{ $st['name'] }}</span>
                                <span class="wh-sbar"><span
                                        style="width: {{ round(($st['count'] / $statusTotal) * 100) }}%; background: {{ $st['color'] }}"></span></span>
                                <span class="wh-sval">{{ $st['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- WORK HISTORY TABLE --}}
            <div class="wh-panel anim" style="animation-delay:.15s">
                <div class="wh-panel-hd"><i class="fa-solid fa-clipboard-list"></i> Positions Worked On &amp; CVs Added
                </div>
                <div class="wh-table-scroll">
                    <table class="wh-table">
                        <thead>
                            <tr>
                                <th>Position</th>
                                <th>Client</th>
                                <th>Worked On</th>
                                <th>Status</th>
                                <th>CVs Added</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $i => $r)
                                @php $cvTotal = max(array_sum($r['stages']), 1); @endphp
                                <tr>
                                    <td>
                                        <div class="wh-pos">
                                            <span class="wh-pos-sl">#{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                            <div>
                                                <div class="wh-pos-nm">{{ $r['title'] }}</div>
                                                <div class="wh-loc"><i class="fa-solid fa-location-dot"
                                                        style="font-size:10px"></i> {{ $r['loc'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $r['client'] }}</td>
                                    <td><span class="wh-date">{{ $r['date'] }}</span></td>
                                    <td>
                                        <span class="wh-st {{ $r['status'] }}">
                                            <i class="fa-solid {{ $r['status_icon'] }}" style="font-size:9px"></i>
                                            {{ $r['status_label'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="wh-cv">
                                            <div class="wh-cv-top">
                                                <span class="wh-cv-num">{{ $r['cvs'] }}</span>
                                                <span class="wh-cv-lbl">CVs</span>
                                            </div>
                                            <div class="wh-cv-bar">
                                                <span class="seg-scr"
                                                    style="width: {{ round(($r['stages'][0] / $cvTotal) * 100) }}%"></span>
                                                <span class="seg-sho"
                                                    style="width: {{ round(($r['stages'][1] / $cvTotal) * 100) }}%"></span>
                                                <span class="seg-int"
                                                    style="width: {{ round(($r['stages'][2] / $cvTotal) * 100) }}%"></span>
                                                <span class="seg-sel"
                                                    style="width: {{ round(($r['stages'][3] / $cvTotal) * 100) }}%"></span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="wh-legend">
                    <span><i style="background:#1a3af5"></i> Screened</span>
                    <span><i style="background:#7c3aed"></i> Shortlisted</span>
                    <span><i style="background:#0284c7"></i> Interviewed</span>
                    <span><i style="background:#0f766e"></i> Selected</span>
                </div>

                <div class="wh-pagination">
                    {{ $rows->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>
    </div>

@endsection
