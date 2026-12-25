@extends('partner_master.master')
@section('title', 'Partner Dashboard')
@section('content')
    <style>
        .deznav .metismenu {
            margin-top: 0% !important;
            padding-top: 25px !important;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">

    <link rel="stylesheet" href="{{ asset('assets/css/partner/dashboard_style.css') }}" type="text/css">

    <div class="content-body op-dash">
        <div class="container-fluid">

            {{-- ===================== HERO ===================== --}}
            <div class="op-banner op-anim" style="animation-delay:.02s">
                <div class="op-banner-inner">
                    <div class="hi-row">
                        <!-- <div class="hi-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div> -->
                        <div class="hi-avatar"><img class="adminImage" src="{{ url(Auth::user()->profile_image) }}"
                                alt=""></div>
                        <div>
                            <h3>Hi {{ ucwords(Auth::user()->name) }}, welcome back 👋</h3>
                            <p>Here’s what’s happening across your recruitment pipeline today.</p>
                        </div>
                    </div>
                    <div class="op-actions">
                        <a href="{{ url('refresh-cache/dashboard') }}" class="op-btn op-btn-ghost">
                            <i data-feather="refresh-cw"></i> Refresh
                        </a>
                        <a href="{{ url('edit-profile') }}" class="op-btn op-btn-white">
                            <i data-feather="settings"></i> Settings
                        </a>
                    </div>
                </div>
            </div>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

                </div>
            @endif
            {{-- ===================== STAT CARDS ===================== --}}
            <div class="row op-row">
                <div class="col-lg-3 col-sm-6 mb-3 mb-lg-0">
                    <div class="op-stat op-anim" style="--bar:#3F3EED; animation-delay:.06s">
                        <div class="op-stat-top">
                            <div class="op-stat-icon op-ic-blue"><i class="fa-solid fa-suitcase"></i></div>
                            <span class="op-delta up"><i class="fas fa-arrow-up"></i> 8%</span>
                        </div>
                        <div class="op-stat-label">Clients</div>
                        <div class="op-stat-foot">
                            <div class="op-stat-value" id="company-count">{{ $clients ?? '0' }}</div>
                            <svg class="op-spark" viewBox="0 0 78 30" preserveAspectRatio="none">
                                <polyline fill="none" stroke="#3F3EED" stroke-width="2"
                                    points="0,22 13,18 26,20 39,12 52,15 65,7 78,9" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3 mb-lg-0">
                    <div class="op-stat op-anim" style="--bar:#33B89F; animation-delay:.12s">
                        <div class="op-stat-top">
                            <div class="op-stat-icon op-ic-teal positionCards "><i class="fas fa-layer-group"></i></div>
                            <span class="op-delta up"><i class="fas fa-arrow-up"></i> 12%</span>
                        </div>
                        <div class="op-stat-label">Positions</div>
                        <div class="op-stat-foot">
                            <div class="op-stat-value" id="position-count">{{ $positions ?? '0' }}</div>
                            <svg class="op-spark" viewBox="0 0 78 30" preserveAspectRatio="none">
                                <polyline fill="none" stroke="#33B89F" stroke-width="2"
                                    points="0,20 13,22 26,14 39,16 52,9 65,12 78,5" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mb-3 mb-sm-0">
                    <div class="op-stat op-anim" style="--bar:#F6A609; animation-delay:.18s">
                        <div class="op-stat-top">
                            <div class="op-stat-icon op-ic-amber"><i class="fas fa-users"></i></div>
                            <span class="op-delta up"><i class="fas fa-arrow-up"></i> 5%</span>
                        </div>
                        <div class="op-stat-label">Candidates</div>
                        <div class="op-stat-foot">
                            <div class="op-stat-value" id="candidate-count">{{ $candidates ?? '0' }}</div>
                            <svg class="op-spark" viewBox="0 0 78 30" preserveAspectRatio="none">
                                <polyline fill="none" stroke="#F6A609" stroke-width="2"
                                    points="0,16 13,12 26,18 39,10 52,13 65,8 78,11" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="op-stat op-anim" style="--bar:#FF4C61; animation-delay:.24s">
                        <div class="op-stat-top">
                            <div class="op-stat-icon op-ic-rose"><i class="fas fa-check-circle"></i></div>
                            <span class="op-delta down"><i class="fas fa-arrow-down"></i> 3%</span>
                        </div>
                        <div class="op-stat-label">Closures (MTD)</div>
                        <div class="op-stat-foot">
                            <div class="op-stat-value" id="closure-count">{{ $closer ?? '0' }}</div>
                            <svg class="op-spark" viewBox="0 0 78 30" preserveAspectRatio="none">
                                <polyline fill="none" stroke="#FF4C61" stroke-width="2"
                                    points="0,10 13,14 26,11 39,17 52,13 65,19 78,16" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>





            {{-- ===================== CHARTS ROW 1 ===================== --}}
            <div class="row op-row">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="op-chart-card op-anim" style="animation-delay:.28s">
                        <div class="op-chart-head">
                            <div>
                                <h5>Recruitment Activity</h5>
                                <div class="sub">Sourced vs Closures — last 8 months</div>
                            </div>
                            <div class="op-legend">
                                <span><i class="op-dot" style="background:#3F3EED"></i> Sourced</span>
                                <span><i class="op-dot" style="background:#33B89F"></i> Closures</span>
                            </div>
                        </div>
                        <div class="op-canvas-wrap" style="height:300px;">
                            <canvas id="opActivityChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="op-chart-card op-anim" style="animation-delay:.32s">
                        <div class="op-chart-head">
                            <div>
                                <h5>Position Status</h5>
                                <div class="sub">Open / Hold / Closed</div>
                            </div>
                        </div>
                        <div class="op-canvas-wrap" style="height:220px;">
                            <canvas id="opStatusChart"></canvas>
                            <div class="op-donut-center">
                                <b id="opStatusTotal">{{ $position ?? '0' }}</b>
                                <small>Total</small>
                            </div>
                        </div>
                        <div class="op-legend" style="justify-content:center;margin-top:14px;">
                            <span><i class="op-dot" style="background:#3F3EED"></i> Open</span>
                            <span><i class="op-dot" style="background:#F6A609"></i> Hold</span>
                            <span><i class="op-dot" style="background:#33B89F"></i> Closed</span>
                        </div>
                    </div>
                </div>

            </div>



            {{-- ===================== CATEGORY BOXES (IT / NON-IT) ===================== --}}
            <div class="row op-row">
                <div class="col-lg-6 col-sm-6 mb-3 mb-sm-0">

                    <a href="{{ url('position?category=IT') }}" class="op-cat-card op-anim ITposition"
                        style="--cat:#3F3EED; animation-delay:.06s">
                        <i class="fa-solid fa-laptop-code op-cat-watermark"></i>
                        <div class="op-cat-top">
                            <div class="op-cat-icon op-ic-blue ITIconFont"><i class="fa-solid fa-laptop-code"></i></div>
                            <div class="op-cat-body">
                                <h5>IT Positions</h5>
                                <p class="itClass">Technology &amp; development roles</p>
                            </div>
                            <span class="op-cat-chip ITTag"><i class="fa-solid fa-circle" style="font-size:7px"></i>
                                IT</span>
                        </div>

                        <div class="op-cat-foot">
                            <div class="op-cat-count">
                                <span id="it-count">{{ $itCount ?? 0 }}</span>
                                <small class="ItCount">Total Positions</small>
                            </div>
                            <span class="op-cat-link viewALL">View all <i class="fa-solid fa-arrow-right"></i></span>
                        </div>
                    </a>
                </div>

                <div class="col-lg-6 col-sm-6">

                    <a href="{{ url('position?category=Non-IT') }}" class="op-cat-card op-anim nonItCode"
                        style="--cat:#33B89F; animation-delay:.12s">
                        <i class="fa-solid fa-briefcase op-cat-watermark"></i>
                        <div class="op-cat-top">
                            <div class="op-cat-icon op-ic-teal nonITIcon"><i class="fa-solid fa-briefcase"></i></div>
                            <div class="op-cat-body">
                                <h5>Non-IT Positions</h5>
                                <p class="nonIt">Operations, HR &amp; support roles</p>
                            </div>
                            <span class="op-cat-chip nonITTag"><i class="fa-solid fa-circle" style="font-size:7px"></i>
                                Non-IT</span>
                        </div>

                        <div class="op-cat-foot">
                            <div class="op-cat-count">
                                <span id="nonit-count">{{ $nonItCount ?? 0 }}</span>
                                <small class="smallNonIt">Total Positions</small>
                            </div>
                            <span class="op-cat-link">View all <i class="fa-solid fa-arrow-right"></i></span>
                        </div>
                    </a>
                </div>
            </div>



            {{-- ===================== CHARTS ROW 2 (bar + interviews) ===================== --}}
            <div class="row op-row">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="op-chart-card op-anim" style="animation-delay:.20s">
                        <div class="op-chart-head">
                            <div>
                                <h5>Monthly Target vs Achieved</h5>
                                <div class="sub">Closure target performance</div>
                            </div>
                            <div class="op-legend">
                                <span><i class="op-dot" style="background:#E2E2FF"></i> Target</span>
                                <span><i class="op-dot" style="background:#3F3EED"></i> Achieved</span>
                            </div>
                        </div>
                        <div class="op-canvas-wrap" style="height:280px;">
                            <canvas id="opTargetChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <h4 class="op-section-title">Upcoming Interviews</h4>
                    <div class="op-panel op-anim" style="animation-delay:.16s">
                        <div class="op-panel-head">
                            <span class="op-count countOfInterview" id="countOfInterview">0</span>
                            <select class="op-select" onchange="getInterview(this.value)">
                                <option value="{{ auth()->id() }}" selected>
                                    {{ ucwords(auth()->user()->name ?? 'Select User') }}
                                </option>

                                @foreach ($users as $user)
                                    @if ($user->id != auth()->id())
                                        <option value="{{ $user->id }}">
                                            {{ ucwords($user->name) }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>



                        </div>
                        <div class="dataContainer op-data-scroll">
                            <div align="center">
                                <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                                    background="transparent" speed="1" style="width:240px;height:240px;" autoplay>
                                </lottie-player>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== WEEKLY MILESTONES ===================== --}}
            <div class="op-calendar-card op-anim" style="animation-delay:.1s">
                <h3 class="head-year">June 2026</h3>
                <p class="head-sub">Weekly Achieved Milestones</p>
                <div id="calendar-container" class="op-empty-note">
                    Incorrect Target Assigned or Target Unassigned !!
                </div>
            </div>

            {{-- ===================== INCENTIVES + OFFERED ===================== --}}
            <div class="row op-row">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <h4 class="op-section-title">Incentive Plans for You</h4>
                    <div class="op-table-wrap op-anim" style="animation-delay:.12s">
                        <div class="op-table-scroll">
                            <table class="op-table">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Closure Done</th>
                                        <th>Incentive</th>
                                        <th>Achieved</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th>1.</th>
                                        <td>10</td>
                                        <td>₹5,000</td>
                                        <td><span class="op-badge op-badge-yes">Yes</span></td>
                                    </tr>
                                    <tr>
                                        <th>2.</th>
                                        <td>5</td>
                                        <td>₹2,000</td>
                                        <td><span class="op-badge op-badge-no">No</span></td>
                                    </tr>
                                    <tr>
                                        <th>3.</th>
                                        <td>10</td>
                                        <td>₹5,000</td>
                                        <td><span class="op-badge op-badge-yes">Yes</span></td>
                                    </tr>
                                    <tr>
                                        <th>4.</th>
                                        <td>5</td>
                                        <td>₹2,000</td>
                                        <td><span class="op-badge op-badge-no">No</span></td>
                                    </tr>
                                    <tr>
                                        <th>5.</th>
                                        <td>10</td>
                                        <td>₹5,000</td>
                                        <td><span class="op-badge op-badge-yes">Yes</span></td>
                                    </tr>
                                    <tr>
                                        <th>6.</th>
                                        <td>5</td>
                                        <td>₹2,000</td>
                                        <td><span class="op-badge op-badge-no">No</span></td>
                                    </tr>
                                    <tr>
                                        <th>7.</th>
                                        <td>10</td>
                                        <td>₹5,000</td>
                                        <td><span class="op-badge op-badge-yes">Yes</span></td>
                                    </tr>
                                    <tr>
                                        <th>8.</th>
                                        <td>5</td>
                                        <td>₹2,000</td>
                                        <td><span class="op-badge op-badge-no">No</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <h4 class="op-section-title">Offered Candidates</h4>
                    <div class="op-panel op-anim" style="animation-delay:.16s">
                        <div class="op-panel-head">
                            <span class="op-count" id="countOffered">0</span>

                            <select class="op-select" onchange="getOffered(this.value)">

                                <option value="{{ auth()->id() }}" selected>
                                    {{ ucwords(auth()->user()->name ?? 'Select User') }}
                                </option>

                                @foreach ($users as $user)
                                    @if ($user->id != auth()->id())
                                        <option value="{{ $user->id }}">
                                            {{ ucwords($user->name) }}
                                        </option>
                                    @endif
                                @endforeach

                            </select>
                        </div>

                        <div id="offeredCandidates" class="offered-scroll"></div>

                        <div id="offeredCandidates" class="offered-scroll"></div>

                        <div class="dataContainer op-data-scroll" id="offeredNoData">
                            <div align="center">
                                <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                                    background="transparent" speed="1" style="width:240px;height:240px;" autoplay>
                                </lottie-player>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    @if (!empty($updates) && $updates->count())
        @include('partner.pages.update_popup')
    @endif

    @include('partner.pages.position.elements.position_popup')
    @include('partner.pages.cvOverdueAlert')
    <style>
        .offered-scroll {
            max-height: 280px;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 10px;
        }

        /* Scrollbar */
        .offered-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .offered-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .offered-scroll::-webkit-scrollbar-thumb {
            background: #bbb;
            border-radius: 10px;
        }

        .offered-scroll::-webkit-scrollbar-thumb:hover {
            background: #888;
        }
    </style>
    {{-- ===================== CHART.JS ===================== --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        $(document).ready(async function() {
            var user = "{{ $currentUser->id }}";
            openPopupForUpdate();
            await getHrBday();
            await getWeeklyAchivement(generateCurrentWeekCalendar);
            await getMomTasks();
            await companyCount();
            await positionCount();
            await candidateCount();
            await openClosePositionCount();
            await joinedStats();
            await targetStats();
            await getoffered(user);
            await companyReport();
            await positionReport();
            await offeredReport();
            await interviewReport();
            await candidateStats();
            await getInterview(user);
        });

        async function getInterview(managerId) {
            var todayDate = "<?php echo $currentDate; ?>";
            var lastDate = "<?php echo $pastDate; ?>";

            await $.ajax({
                url: "manager_vise_interview",
                type: "GET",
                data: {
                    id: managerId,
                    present: todayDate,
                    last: lastDate
                },
                success: function(response) {
                    var countLength = $(response).find("countInterview");
                    console.log(countLength);
                    document.querySelector('.countOfInterview').innerHTML = countLength.length;
                    console.log(response);
                    if (response) {
                        $('.dataContainer').html(response);
                    } else {
                        $('.dataContainer').html(`<div align="center">
                    <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                        background="transparent" speed="1" style="width: 300px; height: 300px;"
                        autoplay></lottie-player>
                    </div>`);
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            })
        }

        $(document).ready(function() {
            getInterview({{ auth()->id() }});
        });

        function getOffered(userId) {
            $.ajax({
                url: "{{ url('get-offered') }}",
                type: "GET",
                data: {
                    id: userId
                },
                success: function(response) {
                    $('#countOffered').text(response.count);
                    if (response.count > 0 && response.html) {
                        $('#offeredCandidates')
                            .html(response.html)
                            .show();
                        $('#offeredNoData').hide();
                    } else {
                        $('#offeredCandidates').empty().hide();
                        $('#offeredNoData').show();
                    }
                },

                error: function(xhr) {
                    console.log(xhr.responseText);
                    $('#countOffered').text(0);
                    $('#offeredCandidates').empty().hide();
                    $('#offeredNoData').show();
                }
            });
        }

        $(document).ready(function() {
            getOffered({{ auth()->id() }});
        });

        const opData = {
            months: ['Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            sourced: [320, 410, 380, 520, 470, 610, 580, 690],
            closures: [22, 28, 25, 35, 31, 42, 38, 47],

            positionStatus: {
                open: 540,
                hold: 120,
                closed: 118
            },

            targetMonths: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            target: [40, 40, 45, 45, 50, 50],
            achieved: [32, 38, 41, 35, 48, 44],
        };

        function opBuildCharts() {
            if (typeof Chart === 'undefined') return;
            Chart.defaults.font.family = "'Space Grotesk', sans-serif";
            Chart.defaults.color = '#5A6574';

            // ---- Area line: Recruitment Activity ----
            const actCtx = document.getElementById('opActivityChart');
            if (actCtx) {
                const g1 = actCtx.getContext('2d').createLinearGradient(0, 0, 0, 300);
                g1.addColorStop(0, 'rgba(63,62,237,.28)');
                g1.addColorStop(1, 'rgba(63,62,237,0)');
                const g2 = actCtx.getContext('2d').createLinearGradient(0, 0, 0, 300);
                g2.addColorStop(0, 'rgba(51,184,159,.28)');
                g2.addColorStop(1, 'rgba(51,184,159,0)');
                new Chart(actCtx, {
                    type: 'line',
                    data: {
                        labels: opData.months,
                        datasets: [{
                                label: 'Sourced',
                                data: opData.sourced,
                                borderColor: '#3F3EED',
                                backgroundColor: g1,
                                fill: true,
                                tension: .4,
                                borderWidth: 2.5,
                                pointRadius: 3,
                                pointBackgroundColor: '#3F3EED',
                                yAxisID: 'y'
                            },
                            {
                                label: 'Closures',
                                data: opData.closures,
                                borderColor: '#33B89F',
                                backgroundColor: g2,
                                fill: true,
                                tension: .4,
                                borderWidth: 2.5,
                                pointRadius: 3,
                                pointBackgroundColor: '#33B89F',
                                yAxisID: 'y1'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                border: {
                                    display: false
                                }
                            },
                            y: {
                                position: 'left',
                                grid: {
                                    color: '#eef0f7'
                                },
                                border: {
                                    display: false
                                },
                                ticks: {
                                    precision: 0
                                }
                            },
                            y1: {
                                position: 'right',
                                grid: {
                                    drawOnChartArea: false
                                },
                                border: {
                                    display: false
                                },
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }

            // ---- Donut: Position Status ----
            const stCtx = document.getElementById('opStatusChart');
            if (stCtx) {
                const ps = opData.positionStatus;
                const total = ps.open + ps.hold + ps.closed;
                const tEl = document.getElementById('opStatusTotal');
                if (tEl) tEl.textContent = total.toLocaleString();
                new Chart(stCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Open', 'Hold', 'Closed'],
                        datasets: [{
                            data: [ps.open, ps.hold, ps.closed],
                            backgroundColor: ['#3F3EED', '#F6A609', '#33B89F'],
                            borderWidth: 0,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // ---- Bar: Target vs Achieved ----
            const tgCtx = document.getElementById('opTargetChart');
            if (tgCtx) {
                new Chart(tgCtx, {
                    type: 'bar',
                    data: {
                        labels: opData.targetMonths,
                        datasets: [{
                                label: 'Target',
                                data: opData.target,
                                backgroundColor: '#E2E2FF',
                                borderRadius: 6,
                                barPercentage: .6,
                                categoryPercentage: .6
                            },
                            {
                                label: 'Achieved',
                                data: opData.achieved,
                                backgroundColor: '#3F3EED',
                                borderRadius: 6,
                                barPercentage: .6,
                                categoryPercentage: .6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                border: {
                                    display: false
                                }
                            },
                            y: {
                                grid: {
                                    color: '#eef0f7'
                                },
                                border: {
                                    display: false
                                },
                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                });
            }
        }

        if (document.readyState !== 'loading') opBuildCharts();
        else document.addEventListener('DOMContentLoaded', opBuildCharts);
    </script>

    <script src="https://kit.fontawesome.com/66f2518709.js" crossorigin="anonymous"></script>
@endsection
