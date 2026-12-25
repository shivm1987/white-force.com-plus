@extends('partner_master.master')
@section('title', 'Email Sync')
@section('content')
    @include('partner.pages.Facilities.Partials._fac-style')

    <div class="content-body fac">
        <div class="container-fluid">

            <div class="fac-breadcrumb fac-reveal in-view">
                <a href="{{ route('facilities.index') }}">Facilities</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span class="current">Email Sync</span>
            </div>

            <div class="fac-detail-hero fac-reveal in-view" style="--bar:#0284c7">
                <div class="fac-detail-hero-inner">
                    <div class="fac-detail-ic"><i class="fa-solid fa-arrows-rotate"></i></div>
                    <div>
                        <span class="fac-detail-hero-badge"><i class="fa-solid fa-bolt"></i> Automation</span>
                        <h1>Email Sync — Never Miss a Resume Again</h1>
                        <p>Fetch new resumes received in emails and pull them into our centralized database automatically.
                        </p>
                    </div>
                </div>
            </div>

            <div class="fac-highlight-strip fac-reveal">
                <div class="fac-highlight-card" style="--bar:#0284c7">
                    <div class="ic"><i class="fa-solid fa-inbox"></i></div>
                    <h5>Automatic Capture</h5>
                    <p>Resumes are pulled straight from connected email accounts.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#33B89F">
                    <div class="ic"><i class="fa-solid fa-people-group"></i></div>
                    <h5>Team-Wide Access</h5>
                    <p>Instantly accessible to anyone working a similar role.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#7c3aed">
                    <div class="ic"><i class="fa-solid fa-ban"></i></div>
                    <h5>Zero Manual Entry</h5>
                    <p>No more forwarding or copy-pasting resumes by hand.</p>
                </div>
            </div>

            <div class="fac-feature fac-reveal">
                <div class="fac-feature-text">
                    <span class="fac-feature-tag" style="--bar:#0284c7">Automation</span>
                    <h2>No Resume Ever Gets Buried</h2>
                    <p>Resumes land in inboxes every day and often get buried. Email Sync automatically fetches every new
                        resume received via email and pulls it straight into our centralized database — instantly accessible
                        to anyone working a similar role, so no lead is ever lost.</p>
                    <ul class="fac-feature-list" style="--bar:#0284c7">
                        <li><i class="fa-solid fa-check"></i><span><b>Automatic resume capture</b> from connected email
                                accounts.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Centralized storage</b> — accessible across your whole
                                team instantly.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Zero manual entry</b> — no more forwarding or
                                copy-pasting resumes.</span></li>
                    </ul>
                </div>
                <div class="fac-feature-visual" style="--bar:#0284c7">
                    <div class="fac-float-dot"
                        style="width:12px;height:12px;background:#0284c7;bottom:14%;right:16%;animation-delay:.5s"></div>
                    <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="syncGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#0284c7" />
                                <stop offset="100%" stop-color="#38bdf8" />
                            </linearGradient>
                        </defs>
                        <rect x="55" y="70" width="90" height="110" rx="12" fill="url(#syncGrad)"
                            opacity="0.15" />
                        <rect x="65" y="80" width="70" height="90" rx="8" fill="url(#syncGrad)" />
                        <rect x="78" y="98" width="44" height="6" rx="3" fill="#fff" opacity="0.9" />
                        <rect x="78" y="112" width="30" height="6" rx="3" fill="#fff" opacity="0.6" />
                        <path d="M160 125 A40 40 0 1 1 160 126" stroke="url(#syncGrad)" stroke-width="8" fill="none"
                            stroke-linecap="round">
                            <animateTransform attributeName="transform" type="rotate" from="0 195 125" to="360 195 125"
                                dur="3s" repeatCount="indefinite" />
                        </path>
                        <rect x="195" y="80" width="70" height="90" rx="8" fill="url(#syncGrad)"
                            opacity="0.85" />
                        <rect x="208" y="98" width="44" height="6" rx="3" fill="#fff" opacity="0.9" />
                        <rect x="208" y="112" width="30" height="6" rx="3" fill="#fff" opacity="0.6" />
                        <circle cx="230" cy="140" r="14" fill="#25c242" />
                        <path d="M224 140 L228 145 L237 134" stroke="#fff" stroke-width="3" fill="none"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
            </div>

            <div class="fac-cta fac-reveal">
                <h3>Connect Your Inbox Today</h3>
                <p>Set up Email Sync in minutes and stop losing resumes to a crowded inbox.</p>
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
