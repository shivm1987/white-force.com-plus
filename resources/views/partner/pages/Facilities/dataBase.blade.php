@extends('partner_master.master')
@section('title', 'Database Access')
@section('content')
    @include('partner.pages.Facilities.Partials._fac-style')

    <div class="content-body fac">
        <div class="container-fluid">

            <div class="fac-breadcrumb fac-reveal in-view">
                <a href="{{ route('facilities.index') }}">Facilities</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span class="current">Database Access</span>
            </div>

            <div class="fac-detail-hero fac-reveal in-view" style="--bar:#33B89F">
                <div class="fac-detail-hero-inner">
                    <div class="fac-detail-ic"><i class="fa-solid fa-database"></i></div>
                    <div>
                        <span class="fac-detail-hero-badge"><i class="fa-solid fa-users"></i> Talent Pool</span>
                        <h1>Access a Database of 5 Million+ Candidates</h1>
                        <p>A vast, searchable candidate pool across every role, industry, and location — growing every
                            single day.</p>
                    </div>
                </div>
            </div>

            <div class="fac-highlight-strip fac-reveal">
                <div class="fac-highlight-card" style="--bar:#33B89F">
                    <div class="ic"><i class="fa-solid fa-chart-line"></i></div>
                    <h5>5M+ &amp; Growing</h5>
                    <p>Fresh candidate sourcing added to the database every single day.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#3F3EED">
                    <div class="ic"><i class="fa-solid fa-layer-group"></i></div>
                    <h5>Every Industry</h5>
                    <p>IT, Non-IT, and everything in between — one unified pool.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#F6A609">
                    <div class="ic"><i class="fa-solid fa-magnifying-glass"></i></div>
                    <h5>Instant Search</h5>
                    <p>Filter by skills, location, experience, and more in seconds.</p>
                </div>
            </div>

            <div class="fac-feature fac-reveal">
                <div class="fac-feature-text">
                    <span class="fac-feature-tag" style="--bar:#33B89F">Talent Pool</span>
                    <h2>Stop Starting From Zero on Every Search</h2>
                    <p>Our centralized candidate database — already at 5 million profiles and growing every single day —
                        puts a vast, searchable talent pool at your fingertips across every role, industry, and location.
                    </p>
                    <ul class="fac-feature-list" style="--bar:#33B89F">
                        <li><i class="fa-solid fa-check"></i><span><b>5M+ candidate profiles</b> and growing daily with
                                fresh sourcing.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Cross-role, cross-industry</b> coverage — IT, Non-IT,
                                and everything between.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Instant search &amp; filter</b> by skills, location,
                                experience, and more.</span></li>
                    </ul>
                </div>
                <div class="fac-feature-visual" style="--bar:#33B89F">
                    <div class="fac-float-dot"
                        style="width:14px;height:14px;background:#33B89F;top:12%;right:12%;animation-delay:.4s"></div>
                    <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="dbGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#33B89F" />
                                <stop offset="100%" stop-color="#3fd6b9" />
                            </linearGradient>
                        </defs>
                        <ellipse cx="160" cy="70" rx="70" ry="22" fill="url(#dbGrad)" />
                        <path d="M90 70 L90 130 A70 22 0 0 0 230 130 L230 70" fill="url(#dbGrad)" opacity="0.85" />
                        <ellipse cx="160" cy="130" rx="70" ry="22" fill="url(#dbGrad)"
                            opacity="0.7" />
                        <path d="M90 130 L90 190 A70 22 0 0 0 230 190 L230 130" fill="url(#dbGrad)" opacity="0.55">
                            <animate attributeName="opacity" values="0.55;0.75;0.55" dur="2.6s"
                                repeatCount="indefinite" />
                        </path>
                        <ellipse cx="160" cy="190" rx="70" ry="22" fill="url(#dbGrad)"
                            opacity="0.4" />
                        <circle cx="250" cy="55" r="26" fill="#F6A609" opacity="0.18" />
                        <text x="250" y="61" font-size="15" font-weight="700" fill="#F6A609" text-anchor="middle"
                            font-family="'Space Grotesk', sans-serif">5M+</text>
                        <circle cx="55" cy="200" r="6" fill="#33B89F">
                            <animate attributeName="cy" values="200;185;200" dur="2s" repeatCount="indefinite" />
                        </circle>
                        <circle cx="75" cy="215" r="4" fill="#3F3EED">
                            <animate attributeName="cy" values="215;200;215" dur="2.4s" repeatCount="indefinite" />
                        </circle>
                    </svg>
                </div>
            </div>

            <div class="fac-cta fac-reveal">
                <h3>Search the Database Yourself</h3>
                <p>See how fast you can find the right profile with our filters and search tools.</p>
                <div class="fac-cta-actions">
                    <a href="{{ route('facilities.index') }}" class="fac-cta-btn ghost"><i
                            class="fa-solid fa-arrow-left"></i> All Facilities</a>
                    <a href="{{ url('contact-us') }}" class="fac-cta-btn"><i class="fa-solid fa-paper-plane"></i> Request
                        a Demo</a>
                </div>
            </div>

        </div>
    </div>
@endsection
