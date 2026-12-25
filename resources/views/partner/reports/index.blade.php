@extends('partner_master.master')
@section('title', 'Reports')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/partner/report_index.css') }}" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <div class="content-body rp">
        <div class="container-fluid">


            <div class="rp-hero rp-anim" style="animation-delay:.02s">
                <div class="rp-hero-top">
                    <div class="rp-hero-l">
                        <div class="rp-hero-ic"><i class="fa-solid fa-chart-pie"></i></div>
                        <div>
                            <h4>Reports Center</h4>
                            <p>All recruitment, communication &amp; performance reports — in one place.</p>
                        </div>
                    </div>
                    <div class="rp-stats">
                        <div class="rp-stat-chip"><b id="rpTotalCount">0</b><span>Reports</span></div>
                        <div class="rp-stat-chip"><b>4</b><span>Categories</span></div>
                        <div class="rp-stat-chip"><b>Live</b><span>Data</span></div>
                    </div>
                </div>
                <div class="rp-search-wrap">
                    <div class="rp-search">
                        <input type="text" id="rpSearchInput"
                            placeholder="Search reports — e.g. pipeline, calling sheet, joining..." oninput="rpFilter()">
                        <div class="searchReports">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== CATEGORY TABS ===================== --}}
            <div class="rp-tabs">
                <span class="rp-tab active" data-cat="all" onclick="rpSetCategory('all', this)"><i
                        class="fa-solid fa-border-all"></i> All Reports</span>
                <span class="rp-tab" data-cat="recruitment" onclick="rpSetCategory('recruitment', this)"><i
                        class="fa-solid fa-people-arrows"></i> Recruitment</span>
                <span class="rp-tab" data-cat="communication" onclick="rpSetCategory('communication', this)"><i
                        class="fa-solid fa-comments"></i> Communication</span>
                <span class="rp-tab" data-cat="performance" onclick="rpSetCategory('performance', this)"><i
                        class="fa-solid fa-gauge-high"></i> Performance</span>
                <span class="rp-tab" data-cat="operations" onclick="rpSetCategory('operations', this)"><i
                        class="fa-solid fa-briefcase"></i> Operations</span>
            </div>

            {{-- ===================== REPORT CARDS ===================== --}}
            <div class="rp-grid" id="rpGrid">


                <a target="_blank" href="{{ url('reports/month-wise-report') }}" class="rp-card rp-anim"
                    data-cat="performance" data-name="month wise report"
                    style="--bar:#3F3EED; --bar2:#6b6bff; animation-delay:.03s">
                    <i class="fa-solid fa-calendar-check rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-solid fa-calendar-check"></i></div>
                        <div>
                            <h3>Month Wise</h3>
                            <span class="tag">Performance Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('reports/daily-lineup-report') }}" class="rp-card rp-anim"
                    data-cat="operations" data-name="daily lineup report"
                    style="--bar:#33B89F; --bar2:#3fd6b9; animation-delay:.05s">
                    <i class="fa-solid fa-clock rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-solid fa-clock"></i></div>
                        <div>
                            <h3>Daily Lineup</h3>
                            <span class="tag">Operations Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('reports/calling-sheet-report') }}" class="rp-card rp-anim"
                    data-cat="communication" data-name="daily calling sheet report"
                    style="--bar:#FF4C61; --bar2:#ff8190; animation-delay:.07s">
                    <i class="fa-solid fa-phone rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-solid fa-phone"></i></div>
                        <div>
                            <h3>Daily Calling Sheet</h3>
                            <span class="tag">Communication Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('reports/interview-pannel-report') }}" class="rp-card rp-anim"
                    data-cat="recruitment" data-name="interview panel report"
                    style="--bar:#7c3aed; --bar2:#a970ff; animation-delay:.09s">
                    <i class="fa-solid fa-handshake rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-solid fa-handshake"></i></div>
                        <div>
                            <h3>Interview Panel</h3>
                            <span class="tag">Recruitment Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('reports/pipeline-report') }}" class="rp-card rp-anim"
                    data-cat="recruitment" data-name="pipeline stage report"
                    style="--bar:#0284c7; --bar2:#38bdf8; animation-delay:.11s">
                    <i class="fa-solid fa-chart-pie rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-solid fa-chart-pie"></i></div>
                        <div>
                            <h3>Pipeline Stage</h3>
                            <span class="tag">Recruitment Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('reports/quarter-wise-report') }}" class="rp-card rp-anim"
                    data-cat="performance" data-name="quarter wise report"
                    style="--bar:#33B89F; --bar2:#3fd6b9; animation-delay:.13s">
                    <i class="fa-solid fa-calendar-days rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-solid fa-calendar-days"></i></div>
                        <div>
                            <h3>Quarter Wise</h3>
                            <span class="tag">Performance Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('reports/joining-report') }}" class="rp-card rp-anim"
                    data-cat="operations" data-name="team joining report"
                    style="--bar:#F6A609; --bar2:#ffc24c; animation-delay:.15s">
                    <i class="fa-solid fa-indian-rupee-sign rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-solid fa-indian-rupee-sign"></i></div>
                        <div>
                            <h3>Team Joining</h3>
                            <span class="tag">Operations Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('reports/requirement-report') }}" class="rp-card rp-anim"
                    data-cat="recruitment" data-name="position requirement report"
                    style="--bar:#7c3aed; --bar2:#a970ff; animation-delay:.17s">
                    <i class="fa-solid fa-bullhorn rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-solid fa-bullhorn"></i></div>
                        <div>
                            <h3>Position Requirement</h3>
                            <span class="tag">Recruitment Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('reports/email-whatsapp-report') }}" class="rp-card rp-anim"
                    data-cat="communication" data-name="email whatsapp report"
                    style="--bar:#0284c7; --bar2:#38bdf8; animation-delay:.19s">
                    <i class="fa-solid fa-envelope rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-solid fa-envelope"></i></div>
                        <div>
                            <h3>Email &amp; WhatsApp</h3>
                            <span class="tag">Communication Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('reports/consolidated-pipeline-report') }}" class="rp-card rp-anim"
                    data-cat="recruitment" data-name="consolidated pipeline report"
                    style="--bar:#33B89F; --bar2:#3fd6b9; animation-delay:.21s">
                    <i class="fa-solid fa-building rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-solid fa-building"></i></div>
                        <div>
                            <h3>Consolidated Pipeline</h3>
                            <span class="tag">Recruitment Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('related-candidate-whatsapp-message-report') }}" class="rp-card rp-anim"
                    data-cat="communication" data-name="related candidate whatsapp report"
                    style="--bar:#FF4C61; --bar2:#ff8190; animation-delay:.23s">
                    <i class="fa-brands fa-whatsapp rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-brands fa-whatsapp"></i></div>
                        <div>
                            <h3>Related Candidate WhatsApp</h3>
                            <span class="tag">Communication Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <a target="_blank" href="{{ url('wira-ai/reports') }}" class="rp-card rp-anim" data-cat="communication"
                    data-name="related candidate whatsapp report"
                    style="--bar:#FF4C61; --bar2:#ff8190; animation-delay:.23s">
                    <i class="fa-brands fa-whatsapp rp-card-watermark"></i>
                    <div class="rp-card-top">
                        <div class="rp-ic"><i class="fa-brands fa-whatsapp"></i></div>
                        <div>
                            <h3>Wira-AI/Report</h3>
                            <span class="tag">Wira-AI/Report</span>
                        </div>
                    </div>
                    <div class="rp-card-foot">Open Report <i class="fa-solid fa-arrow-right"></i></div>
                </a>

            </div>

            <div class="rp-empty" id="rpEmpty">
                <i class="fa-solid fa-magnifying-glass-minus"></i>
                <p>No reports match your search.</p>
            </div>

            {{-- ===================== DISABLED / COMMENTED REPORTS (kept for future use) ===================== --}}
            {{-- <a target="_blank" href="{{ url('reports/monthly-target-report') }}" class="rp-card" data-cat="performance"><h3>Monthly Target</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('reports/hr_birthdays') }}" class="rp-card" data-cat="operations"><h3>HR Birthday</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('reports/leader-board') }}" class="rp-card" data-cat="performance"><h3>Leader Board</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('reports/chrome-extension-report') }}" class="rp-card" data-cat="operations"><h3>Chrome Extension</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('reports/joining-consolidate-report') }}" class="rp-card" data-cat="operations"><h3>Team Consolidate</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('reports/company-report') }}" class="rp-card" data-cat="operations"><h3>Company Report</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('reports/job-analysis-report') }}" class="rp-card" data-cat="performance"><h3>Job Analysis Report</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('reports/job-analysis-report-multiple') }}" class="rp-card" data-cat="performance"><h3>Job Analysis Report</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('reports/client-allotment-report') }}" class="rp-card" data-cat="operations"><h3>Clients Allotment Report</h3></a> --}}
            {{-- @if ($user == 'admin') <a target="_blank" href="{{ url('reports/client-portal-jobs') }}" class="rp-card" data-cat="operations"><h3>Client's Portal Jobs</h3></a> @endif --}}
            {{-- <a target="_blank" href="{{ url('reports/applied-candidate-report') }}" class="rp-card" data-cat="recruitment"><h3>Applied Candidate</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('reports/social/list') }}" class="rp-card" data-cat="communication"><h3>Social Posting Report</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('reports/chrome-extension-excel') }}" class="rp-card" data-cat="operations"><h3>Chrome Extension Sheet</h3></a> --}}
            {{-- @if (Auth::user()->software_category == 'offrole') <a target="_blank" href="{{ url('reports/payroll-report') }}" class="rp-card" data-cat="operations"><h3>Payroll Report</h3></a> @endif --}}
            {{-- @if (Auth::user()->role == 'admin' || Auth::user()->role == 'business_head' || Auth::user()->role == 'general_manager' || Auth::user()->role == 'senior_manager')
                <a target="_blank" href="{{ url('reports/website-enquiry') }}" class="rp-card" data-cat="communication"><h3>Website Enquiries</h3></a>
            @endif --}}
            {{-- <a target="_blank" href="{{ url('reports/bulk-email-report') }}" class="rp-card" data-cat="communication"><h3>Mail To HR</h3></a> --}}
            {{-- <a target="_blank" href="{{ url('candidate-whatsapp-message-report') }}" class="rp-card" data-cat="communication"><h3>Candidate WhatsApp Report</h3></a> --}}

        </div>
    </div>

    <script>
        let rpCurrentCategory = 'all';

        function rpSetCategory(cat, el) {
            rpCurrentCategory = cat;
            document.querySelectorAll('.rp-tab').forEach(t => t.classList.remove('active'));
            el.classList.add('active');
            rpFilter();
        }

        function rpFilter() {
            const query = document.getElementById('rpSearchInput').value.trim().toLowerCase();
            const cards = document.querySelectorAll('#rpGrid .rp-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const matchesCategory = rpCurrentCategory === 'all' || card.dataset.cat === rpCurrentCategory;
                const matchesSearch = !query || (card.dataset.name || '').includes(query);
                const show = matchesCategory && matchesSearch;
                card.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            document.getElementById('rpEmpty').style.display = visibleCount === 0 ? 'block' : 'none';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const total = document.querySelectorAll('#rpGrid .rp-card').length;
            document.getElementById('rpTotalCount').textContent = total;
        });
    </script>
@endsection
