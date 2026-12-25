@extends('partner_master.master')
@section('title', 'Our Facilities')
@section('content')
    @include('partner.pages.Facilities.Partials._fac-style')

    <div class="content-body fac">
        <div class="container-fluid">

            <div class="fac-hero fac-reveal in-view">
                <span class="fac-hero-badge"><i class="fa-solid fa-star"></i> Everything You Need, One Platform</span>
                <h1>Recruitment, <span>Reimagined</span> for the AI Era</h1>
                <p>From AI-powered candidate screening to a database of millions, bulk outreach, and government tender
                    fulfillment — explore every facility we bring to your hiring workflow.</p>
                <div class="fac-stats">
                    <div class="fac-stat-chip"><b>5M+</b><span>Candidates</span></div>
                    <div class="fac-stat-chip"><b>24/7</b><span>AI Screening</span></div>
                    <div class="fac-stat-chip"><b>7+</b><span>Core Facilities</span></div>
                    <div class="fac-stat-chip"><b>1-Click</b><span>Bulk Outreach</span></div>
                </div>
            </div>

            <div class="fac-grid">
                <a href="{{ route('facilities.wira') }}" class="fac-card fac-reveal"
                    style="--bar:#3F3EED; --bar2:#6b6bff; animation-delay:.03s">
                    <i class="fa-solid fa-robot fac-card-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-robot"></i></div>
                    <h3>WIRA AI</h3>
                    <p>AI-powered pre-screening, job matching, one-click apply, and auto interview scheduling.</p>
                    <span class="go">Learn more <i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="{{ route('facilities.resume-matching') }}" class="fac-card fac-reveal"
                    style="--bar:#7c3aed; --bar2:#a970ff; animation-delay:.18s">
                    <i class="fa-solid fa-file-circle-check fac-card-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-file-circle-check"></i></div>
                    <h3>Resume Services</h3>
                    <p>Check match percentage against job descriptions, plus ATS-friendly resumes.</p>
                    <span class="go">Learn more <i class="fa-solid fa-arrow-right"></i></span>
                </a>



                <a href="{{ route('facilities.bulk-mailing') }}" class="fac-card fac-reveal"
                    style="--bar:#F6A609; --bar2:#ffc24c; animation-delay:.09s">
                    <i class="fa-solid fa-envelope fac-card-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-envelope"></i></div>
                    <h3>Bulk Mailing</h3>
                    <p>Mass mailing to database candidates for exclusive reach at one click.</p>
                    <span class="go">Learn more <i class="fa-solid fa-arrow-right"></i></span>
                </a>

                <a href="{{ route('facilities.bulk-whatsapp') }}" class="fac-card fac-reveal"
                    style="--bar:#25c242; --bar2:#5fe083; animation-delay:.12s">
                    <i class="fa-brands fa-whatsapp fac-card-watermark"></i>
                    <div class="ic"><i class="fa-brands fa-whatsapp"></i></div>
                    <h3>Bulk WhatsApp</h3>
                    <p>Reach candidates instantly for interview schedules, openings &amp; reschedules.</p>
                    <span class="go">Learn more <i class="fa-solid fa-arrow-right"></i></span>
                </a>

                <a href="{{ route('facilities.email-sync') }}" class="fac-card fac-reveal"
                    style="--bar:#0284c7; --bar2:#38bdf8; animation-delay:.15s">
                    <i class="fa-solid fa-arrows-rotate fac-card-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-arrows-rotate"></i></div>
                    <h3>Email Sync</h3>
                    <p>Automatically fetch resumes from email into our centralized database.</p>
                    <span class="go">Learn more <i class="fa-solid fa-arrow-right"></i></span>
                </a>

                <a href="{{ route('facilities.database') }}" class="fac-card fac-reveal"
                    style="--bar:#33B89F; --bar2:#3fd6b9; animation-delay:.06s">
                    <i class="fa-solid fa-database fac-card-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-database"></i></div>
                    <h3>Database Access</h3>
                    <p>Access our growing candidate database of 5 million+ profiles across every role.</p>
                    <span class="go">Learn more <i class="fa-solid fa-arrow-right"></i></span>
                </a>

                <a href="{{ route('facilities.govt-tenders') }}" class="fac-card fac-reveal"
                    style="--bar:#ff4c61; --bar2:#ff8190; animation-delay:.21s">
                    <i class="fa-solid fa-landmark fac-card-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-landmark"></i></div>
                    <h3>Tender IQ AI</h3>
                    <p>Manpower supply for government contracts — housekeeping, engineers, doctors &amp; more.</p>
                    <span class="go">Learn more <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>

        </div>
    </div>
@endsection
