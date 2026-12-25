@extends('partner_master.master')
@section('title', 'Bulk WhatsApp')
@section('content')
    @include('partner.pages.Facilities.Partials._fac-style')

    <div class="content-body fac">
        <div class="container-fluid">

            <div class="fac-breadcrumb fac-reveal in-view">
                <a href="{{ route('facilities.index') }}">Facilities</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span class="current">Bulk WhatsApp</span>
            </div>

            <div class="fac-detail-hero fac-reveal in-view" style="--bar:#25c242">
                <div class="fac-detail-hero-inner">
                    <div class="fac-detail-ic"><i class="fa-brands fa-whatsapp"></i></div>
                    <div>
                        <span class="fac-detail-hero-badge"><i class="fa-solid fa-bolt"></i> Instant Reach</span>
                        <h1>Bulk WhatsApp for Real-Time Candidate Updates</h1>
                        <p>Reach candidates for interview schedules, new position openings, or rescheduling — directly on
                            WhatsApp.</p>
                    </div>
                </div>
            </div>

            <div class="fac-highlight-strip fac-reveal">
                <div class="fac-highlight-card" style="--bar:#25c242">
                    <div class="ic"><i class="fa-solid fa-calendar-check"></i></div>
                    <h5>Interview Reminders</h5>
                    <p>Scheduling &amp; reminders sent directly to candidates on WhatsApp.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#F6A609">
                    <div class="ic"><i class="fa-solid fa-bullhorn"></i></div>
                    <h5>New Position Alerts</h5>
                    <p>Instantly push new openings to relevant candidates.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#3F3EED">
                    <div class="ic"><i class="fa-solid fa-rotate"></i></div>
                    <h5>Reschedule Notices</h5>
                    <p>No candidate ever misses an interview time update.</p>
                </div>
            </div>

            <div class="fac-feature fac-reveal">
                <div class="fac-feature-text">
                    <span class="fac-feature-tag" style="--bar:#25c242">Instant Reach</span>
                    <h2>Emails Get Missed — WhatsApp Doesn't</h2>
                    <p>Reach candidates directly on WhatsApp for interview schedules, new position openings, or last-minute
                        rescheduling. It's the fastest way to make sure your message actually gets seen.</p>
                    <ul class="fac-feature-list" style="--bar:#25c242">
                        <li><i class="fa-solid fa-check"></i><span><b>Interview scheduling &amp; reminders</b> sent directly
                                to candidates.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>New position alerts</b> pushed instantly to relevant
                                candidates.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Reschedule notifications</b> — no candidate misses an
                                update.</span></li>
                    </ul>
                </div>
                <div class="fac-feature-visual" style="--bar:#25c242">
                    <div class="fac-float-dot"
                        style="width:16px;height:16px;background:#25c242;top:16%;left:14%;animation-delay:.3s"></div>
                    <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="waGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#25c242" />
                                <stop offset="100%" stop-color="#5fe083" />
                            </linearGradient>
                        </defs>
                        <circle cx="160" cy="120" r="80" fill="url(#waGrad)" opacity="0.12" />
                        <circle cx="160" cy="120" r="55" fill="url(#waGrad)" />
                        <path d="M160 150 L140 168 L145 148 A38 38 0 1 1 160 150 Z" fill="url(#waGrad)" />
                        <path d="M138 105 Q145 130 172 132" stroke="#fff" stroke-width="6" fill="none"
                            stroke-linecap="round" />
                        <circle cx="220" cy="70" r="20" fill="#F6A609" opacity="0.9">
                            <animate attributeName="r" values="20;24;20" dur="1.8s" repeatCount="indefinite" />
                        </circle>
                        <text x="220" y="76" font-size="16" font-weight="700" fill="#fff" text-anchor="middle">3</text>
                        <rect x="40" y="205" width="100" height="14" rx="7" fill="#25c242" opacity="0.18" />
                        <rect x="180" y="215" width="80" height="14" rx="7" fill="#25c242" opacity="0.28" />
                    </svg>
                </div>
            </div>

            <div class="fac-cta fac-reveal">
                <h3>Try a WhatsApp Broadcast</h3>
                <p>See delivery and read-rates that outperform traditional email outreach.</p>
                <div class="fac-cta-actions">
                    <a href="{{ route('facilities.index') }}" class="fac-cta-btn ghost"><i
                            class="fa-solid fa-arrow-left"></i> All Facilities</a>
                    <a href="{{ url('contact-us') }}" class="fac-cta-btn"><i class="fa-solid fa-paper-plane"></i> Request a
                        Demo</a>
                </div>
            </div>

        </div>
    </div>
@endsection
