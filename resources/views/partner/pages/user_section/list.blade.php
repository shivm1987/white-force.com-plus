@extends('partner_master.master')
@section('title', 'Team Section')
@section('content')

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script> --}}

    <link href="{{ url('assets/css/partner/team_list.css') }}" rel="stylesheet" type="text/css" />

    <div class="content-body op-team">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">

                {{-- ============ HEADER ============ --}}
                <div class="op-team-head op-anim" style="animation-delay:.02s">
                    <div>
                        <h4>Show Teams</h4>
                        <p>Your organisation hierarchy at a glance.</p>
                    </div>
                    <div class="op-head-actions">
                        <button type="button" class="op-poster-btn" onclick="openPosterGenerator()">
                            <i class="fa-solid fa-image"></i> Generate Poster
                        </button>
                        <a href="{{ url('dashboard') }}" class="op-back">
                            <i class="fa fa-angle-double-left"></i> Back
                        </a>
                    </div>
                </div>

                {{-- ============ KPI STATS ============
                     Backend: pass $totalFranchises, $totalRequirements,
                     $totalClosures (integers) from the controller. Closure
                     rate is derived here, no extra variable needed. --}}
                <div class="op-kpi-row">
                    <div class="op-kpi op-anim" style="--kc:#3F3EED; animation-delay:.04s">
                        <div class="op-kpi-ic"><i class="fa-solid fa-sitemap"></i></div>
                        <div>
                            <div class="op-kpi-val">{{ $totalFranchises ?? 0 }}</div>
                            <div class="op-kpi-lbl">Total Franchises</div>
                        </div>
                    </div>
                    <div class="op-kpi op-anim" style="--kc:#F6A609; animation-delay:.08s">
                        <div class="op-kpi-ic"><i class="fa-solid fa-clipboard-list"></i></div>
                        <div>
                            <div class="op-kpi-val">{{ $totalRequirements ?? 0 }}</div>
                            <div class="op-kpi-lbl">Requirements Received</div>
                        </div>
                    </div>
                    <div class="op-kpi op-anim" style="--kc:#33B89F; animation-delay:.12s">
                        <div class="op-kpi-ic"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <div class="op-kpi-val">{{ $totalClosures ?? 0 }}</div>
                            <div class="op-kpi-lbl">Total Closures</div>
                        </div>
                    </div>
                    <div class="op-kpi op-anim" style="--kc:#FF4C61; animation-delay:.16s">
                        <div class="op-kpi-ic"><i class="fa-solid fa-chart-line"></i></div>
                        <div>
                            <div class="op-kpi-val">
                                {{ ($totalRequirements ?? 0) > 0 ? round((($totalClosures ?? 0) / $totalRequirements) * 100) : 0 }}%
                            </div>
                            <div class="op-kpi-lbl">Overall Closure Rate</div>
                        </div>
                    </div>
                </div>

                {{-- ============ TOP PERFORMERS LEADERBOARD ============
                     Backend: pass $topPerformers — a collection/array sorted
                     by closure rate (desc), each item shaped like:
                     { name, role, requirements_count, closures_count, closure_rate } --}}
                @if (isset($topPerformers) && count($topPerformers) > 0)
                    <div class="op-board-card op-anim" style="animation-delay:.18s">
                        <div class="op-board-hd">
                            <h5><i class="fa-solid fa-trophy"></i> Top Performing Franchises</h5>
                            <span>Ranked by requirement-to-closure rate</span>
                        </div>
                        @foreach ($topPerformers as $i => $tp)
                            <div class="op-rank-row">
                                <div class="op-rank-num">{{ $i + 1 }}</div>
                                <div class="op-rank-name">
                                    <strong>{{ ucwords($tp['name'] ?? ($tp->name ?? 'N/A')) }}</strong>
                                    <small>{{ getRoleDisplay($tp['role'] ?? ($tp->role ?? '')) }}</small>
                                </div>
                                <div class="op-rank-stats">
                                    <div class="op-rank-stat">
                                        <b>{{ $tp['requirements_count'] ?? ($tp->requirements_count ?? 0) }}</b>
                                        <span>Reqs</span>
                                    </div>
                                    <div class="op-rank-stat">
                                        <b>{{ $tp['closures_count'] ?? ($tp->closures_count ?? 0) }}</b>
                                        <span>Closed</span>
                                    </div>
                                </div>
                                <div class="op-rank-rate">{{ $tp['closure_rate'] ?? ($tp->closure_rate ?? 0) }}%</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- ============ TREEVIEW ============ --}}
                <div class="op-tree-card op-anim" style="animation-delay:.22s">
                    <div class="treeview js-treeview">
                        <ul>
                            @include('partner.pages.user_section.show_child', [
                                'node' => $user,
                                'level' => 1,
                            ])
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal" id="designation"></div>

    <div class="modal fade op-poster-modal" id="posterGeneratorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-image me-2"></i>Generate Position Poster</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-8">
                            <label>Select Open Position</label>
                            <select id="posterPositionSelect" class="form-control"
                                onchange="loadPosterPosition(this.value)">
                                <option value="">-- Choose a position --</option>
                                @if (isset($positions))
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos->id }}">{{ $pos->position_name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="op-poster-btn"
                                style="background:var(--op-primary); color:#fff; width:100%; justify-content:center;"
                                onclick="downloadPoster()">
                                <i class="fa-solid fa-download"></i> Download Poster
                            </button>
                        </div>
                    </div>

                    <div class="op-poster-canvas-wrap">
                        <div id="posterTemplate">
                            <div class="op-poster-brand"><span class="dot"></span> White Force</div>
                            <div>
                                <span class="op-poster-badge" id="posterOpenings">Hiring Now</span>
                                <div class="op-poster-title" id="posterTitle">Select a position</div>
                                <div class="op-poster-sub" id="posterCompany">to preview the poster</div>
                            </div>
                            <div class="op-poster-details">
                                <div class="op-poster-detail-row"><i class="fa-solid fa-location-dot"></i> <span
                                        id="posterLocation">—</span></div>
                                <div class="op-poster-detail-row"><i class="fa-solid fa-sack-dollar"></i> <span
                                        id="posterSalary">—</span></div>
                                <div class="op-poster-detail-row"><i class="fa-solid fa-users"></i> <span
                                        id="posterCount">—</span></div>
                            </div>
                            <div class="op-poster-cta">Apply Now / Refer a Candidate</div>
                            <div class="op-poster-footer">Generated via White Force Partner Network</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function designation(url) {
            $.get(url, function(rs) {
                $('#designation').html(rs);
                $('#designation').modal('show');
            });
        }

        function openPosterGenerator() {
            $('#posterGeneratorModal').modal('show');
        }

        /* ── New tree pattern: collapse/expand a node's children ────── */
        function opToggleNode(btn) {
            var li = btn.closest('.op-node-item');
            var childUl = li.querySelector(':scope > .op-node-children');
            if (!childUl) return;

            var isCollapsed = li.classList.contains('op-collapsed');

            if (isCollapsed) {
                childUl.style.maxHeight = childUl.scrollHeight + 'px';
                li.classList.remove('op-collapsed');
                btn.classList.remove('op-collapsed');
                btn.style.setProperty('transform', 'rotate(0deg)', 'important');
                setTimeout(function() {
                    if (!li.classList.contains('op-collapsed')) {
                        childUl.style.maxHeight = 'none';
                    }
                }, 320);
            } else {
                childUl.style.maxHeight = childUl.scrollHeight + 'px';
                requestAnimationFrame(function() {
                    requestAnimationFrame(function() {
                        childUl.style.maxHeight = '0px';
                    });
                });
                li.classList.add('op-collapsed');
                btn.classList.add('op-collapsed');
                btn.style.setProperty('transform', 'rotate(-90deg)', 'important');
            }
        }

        function loadPosterPosition(positionId) {
            if (!positionId) return;

            $.get("{{ url('position-poster-data') }}/" + positionId, function(res) {
                document.getElementById('posterTitle').textContent = res.position_name || 'Open Position';
                document.getElementById('posterCompany').textContent = res.company_name || 'White Force';
                document.getElementById('posterLocation').textContent = res.location || 'Location not specified';
                document.getElementById('posterSalary').textContent = res.salary_range ||
                    'Salary as per industry standards';
                document.getElementById('posterCount').textContent = (res.openings || 1) + ' Opening' + ((res
                    .openings || 1) > 1 ? 's' : '');
                document.getElementById('posterOpenings').textContent = 'Hiring Now';
            }).fail(function() {
                if (typeof toastr !== 'undefined') {
                    toastr.error('Could not load position details for the poster.');
                }
            });
        }

        function downloadPoster() {
            var target = document.getElementById('posterTemplate');
            html2canvas(target, {
                scale: 3,
                backgroundColor: null
            }).then(function(canvas) {
                var link = document.createElement('a');
                var titleText = document.getElementById('posterTitle').textContent.replace(/\s+/g, '_');
                link.download = 'position_poster_' + titleText + '.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            });
        }
    </script>

@endsection
