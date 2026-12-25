@extends('partner_master.master')
@section('title', 'Bulk Mailing')
@section('content')
    @include('partner.pages.Facilities.Partials._fac-style')

    <div class="content-body fac">
        <div class="container-fluid">

            <div class="fac-breadcrumb fac-reveal in-view">
                <a href="{{ route('facilities.index') }}">Facilities</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span class="current">Bulk Mailing</span>
            </div>

            <div class="fac-detail-hero fac-reveal in-view" style="--bar:#F6A609">
                <div class="fac-detail-hero-inner">
                    <div class="fac-detail-ic"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <span class="fac-detail-hero-badge"><i class="fa-solid fa-bolt"></i> Outreach</span>
                        <h1>Bulk Mailing to Reach Candidates Instantly</h1>
                        <p>Mass mailing to our database candidates for exclusive reach to maximum people at one click.</p>
                    </div>
                </div>
            </div>

            <div class="fac-highlight-strip fac-reveal">
                <div class="fac-highlight-card" style="--bar:#F6A609">
                    <div class="ic"><i class="fa-solid fa-paper-plane"></i></div>
                    <h5>One-Click Send</h5>
                    <p>Mass mailing to targeted candidate segments in a single action.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#3F3EED">
                    <div class="ic"><i class="fa-solid fa-bullseye"></i></div>
                    <h5>Exclusive Reach</h5>
                    <p>Get your openings in front of the maximum number of the right people.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#33B89F">
                    <div class="ic"><i class="fa-solid fa-chart-simple"></i></div>
                    <h5>Trackable Delivery</h5>
                    <p>Know exactly how your outreach is landing and being read.</p>
                </div>
            </div>

            <div class="fac-feature fac-reveal">
                <div class="fac-feature-text">
                    <span class="fac-feature-tag" style="--bar:#F6A609">Outreach</span>
                    <h2>Reach Thousands in a Single Click</h2>
                    <p>Reach thousands of relevant candidates from our database in a single click. Whether it's a new
                        opening, a walk-in drive, or an exclusive announcement — mass mailing gets your message to the
                        maximum number of the right people, instantly.</p>
                    <ul class="fac-feature-list" style="--bar:#F6A609">
                        <li><i class="fa-solid fa-check"></i><span><b>One-click mass mailing</b> to targeted candidate
                                segments.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Exclusive reach</b> — get your openings in front of
                                maximum eyes.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Trackable delivery</b> so you know your outreach is
                                landing.</span></li>
                    </ul>
                </div>
                <div class="fac-feature-visual" style="--bar:#F6A609">
                    <div class="fac-float-dot"
                        style="width:12px;height:12px;background:#F6A609;bottom:16%;left:12%;animation-delay:.6s"></div>
                    <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="mailGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#F6A609" />
                                <stop offset="100%" stop-color="#ffc24c" />
                            </linearGradient>
                        </defs>
                        <rect x="80" y="80" width="160" height="110" rx="14" fill="url(#mailGrad)" />
                        <path d="M80 90 L160 150 L240 90" stroke="#fff" stroke-width="6" fill="none"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <circle cx="255" cy="60" r="5" fill="#3F3EED">
                            <animate attributeName="cy" values="60;40;60" dur="1.6s" repeatCount="indefinite" />
                            <animate attributeName="opacity" values="1;0;1" dur="1.6s" repeatCount="indefinite" />
                        </circle>
                        <circle cx="235" cy="45" r="4" fill="#33B89F">
                            <animate attributeName="cy" values="45;25;45" dur="1.9s" repeatCount="indefinite" />
                            <animate attributeName="opacity" values="1;0;1" dur="1.9s" repeatCount="indefinite" />
                        </circle>
                        <circle cx="65" cy="50" r="4.5" fill="#ff4c61">
                            <animate attributeName="cy" values="50;30;50" dur="2.1s" repeatCount="indefinite" />
                            <animate attributeName="opacity" values="1;0;1" dur="2.1s" repeatCount="indefinite" />
                        </circle>
                        <circle cx="60" cy="220" r="18" fill="#F6A609" opacity="0.15" />
                        <circle cx="60" cy="220" r="10" fill="#F6A609" opacity="0.35" />
                        <circle cx="260" cy="225" r="14" fill="#F6A609" opacity="0.15" />
                        <circle cx="260" cy="225" r="7" fill="#F6A609" opacity="0.35" />
                    </svg>
                </div>
            </div>

            <div class="fac-cta fac-reveal">
                <h3>Send Your First Bulk Campaign</h3>
                <p>Let us show you how to reach your target audience in under a minute.</p>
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
