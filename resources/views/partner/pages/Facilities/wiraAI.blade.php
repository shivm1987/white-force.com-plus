@extends('partner_master.master')
@section('title', 'WIRA AI')
@section('content')
    @include('partner.pages.Facilities.Partials._fac-style')

    <style>
        /* ---------- feature grid (for the 5 supporting features) ---------- */
        .fac-mini-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin: 6px 0 46px;
        }

        .fac-mini-card {
            position: relative;
            overflow: hidden;
            background: var(--fac-card);
            border: 1px solid var(--fac-border);
            border-radius: 18px;
            padding: 22px;
            box-shadow: var(--fac-shadow);
            transition: .3s;
        }

        .fac-mini-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--bar, var(--op-primary));
        }

        .fac-mini-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--fac-shadow-lg);
            border-color: var(--bar, var(--op-primary));
        }

        .fac-mini-card .ic {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            color: #fff;
            margin-bottom: 14px;
            background: linear-gradient(135deg, var(--bar, var(--op-primary)), var(--bar2, var(--op-primary-2)));
            box-shadow: 0 10px 18px -10px var(--bar, var(--op-primary));
        }

        .fac-mini-card h4 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .fac-mini-card p {
            font-size: 12.5px;
            color: var(--fac-body);
            line-height: 1.65;
            margin: 0;
        }

        .fac-mini-card .tag-sm {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--bar, var(--op-primary));
            margin-bottom: 8px;
        }

        .fac-mini-watermark {
            position: absolute;
            right: -10px;
            bottom: -12px;
            font-size: 62px;
            color: var(--bar, var(--op-primary));
            opacity: .06;
            transform: rotate(-10deg);
        }

        .fac-subsection-lbl {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 6px 0 18px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--fac-body);
        }

        .fac-subsection-lbl::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--fac-border);
        }

        /* ---------- "most important" ribbon on featured sections ---------- */
        .fac-feature-tag.spotlight {
            position: relative;
        }

        .fac-feature-tag.spotlight i.fa-star {
            color: var(--op-amber);
            margin-right: 4px;
        }

        /* ---------- AI Calling live-call visual extras ---------- */
        .fac-call-wave {
            display: flex;
            align-items: center;
            gap: 3px;
            height: 22px;
        }

        .fac-call-wave span {
            width: 3px;
            border-radius: 3px;
            background: #25c242;
            display: inline-block;
            animation: facWaveMove 1.1s ease-in-out infinite;
        }

        @keyframes facWaveMove {

            0%,
            100% {
                height: 6px;
            }

            50% {
                height: 20px;
            }
        }

        @media (max-width: 991px) {
            .fac-mini-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 640px) {
            .fac-mini-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="content-body fac">
        <div class="container-fluid">

            <div class="fac-breadcrumb fac-reveal in-view">
                <a href="{{ route('facilities.index') }}">Facilities</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span class="current">WIRA AI</span>
            </div>

            {{-- ===================== HERO ===================== --}}
            <div class="fac-detail-hero fac-reveal in-view" style="--bar:#3F3EED">
                <div class="fac-detail-hero-inner">
                    <div class="fac-detail-ic"><i class="fa-solid fa-robot"></i></div>
                    <div style="width:90%">
                        <span class="fac-detail-hero-badge"><i class="fa-solid fa-bolt"></i> Workforce Intelligent
                            Recruitment Assistant</span>
                        <h1>WIRA AI</h1>
                        <p>Transform your hiring process with AI-powered recruitment automation. WIRA AI helps recruiters
                            source, screen, assess, engage, and hire the right talent faster — while cutting manual effort
                            at every step.</p>
                    </div>
                </div>
            </div>

            <div class="fac-highlight-strip fac-reveal">
                <div class="fac-highlight-card" style="--bar:#3F3EED">
                    <div class="ic"><i class="fa-solid fa-layer-group"></i></div>
                    <h5>7 AI Modules</h5>
                    <p>One assistant covering the entire hiring funnel, end to end.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#25c242">
                    <div class="ic"><i class="fa-solid fa-phone-volume"></i></div>
                    <h5>Voice + Chat</h5>
                    <p>Engages candidates however they prefer — talk or type.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#F6A609">
                    <div class="ic"><i class="fa-solid fa-gauge-high"></i></div>
                    <h5>Faster Shortlisting</h5>
                    <p>Intelligent matching cuts screening time dramatically.</p>
                </div>
            </div>

            {{-- ===================== FEATURED #1: AI CHATBOT ===================== --}}
            <div class="fac-subsection-lbl fac-reveal"><i class="fa-solid fa-star" style="color:#F6A609"></i> Most Used
                Module</div>

            <div class="fac-feature fac-reveal">
                <div class="fac-feature-text">
                    <span class="fac-feature-tag spotlight" style="--bar:#3F3EED"><i class="fa-solid fa-star"></i>AI
                        ChatBot</span>
                    <h2>Let Candidates Discover &amp; Apply — Instantly</h2>
                    <p>WIRA's AI ChatBot puts the entire job board in a conversation. Candidates can browse their matched
                        openings, explore related roles they may have missed, and apply — all without leaving the chat.
                        Whether the opportunity is based in India or overseas, WIRA handles both national and international
                        applications through the same seamless flow.</p>
                    <ul class="fac-feature-list" style="--bar:#3F3EED">
                        <li><i class="fa-solid fa-check"></i><span><b>Personalized job feed</b> — candidates see openings
                                matched to their profile.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Related job discovery</b> — surfaces similar roles
                                they might have missed.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>One-chat apply</b> — no forms, no redirects, apply
                                directly in conversation.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>National &amp; international support</b> — one
                                chatbot, both job markets.</span></li>
                    </ul>
                </div>
                <div class="fac-feature-visual" style="--bar:#3F3EED">
                    <div class="fac-float-dot"
                        style="width:16px;height:16px;background:#3F3EED;top:14%;left:10%;animation-delay:.2s"></div>
                    <div class="fac-float-dot"
                        style="width:10px;height:10px;background:#6b6bff;bottom:18%;right:14%;animation-delay:.8s"></div>
                    <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="wiraGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#3F3EED" />
                                <stop offset="100%" stop-color="#6b6bff" />
                            </linearGradient>
                        </defs>
                        <rect x="60" y="40" width="200" height="150" rx="20" fill="url(#wiraGrad)"
                            opacity="0.12" />
                        <rect x="90" y="60" width="140" height="100" rx="16" fill="url(#wiraGrad)" />
                        <circle cx="130" cy="100" r="8" fill="#fff" />
                        <circle cx="190" cy="100" r="8" fill="#fff">
                            <animate attributeName="r" values="8;4;8" dur="2s" repeatCount="indefinite" />
                        </circle>
                        <rect x="130" y="128" width="60" height="8" rx="4" fill="#fff" opacity="0.85" />
                        <rect x="70" y="52" width="16" height="16" rx="4" fill="#F6A609" />
                        <path d="M155 20 L165 40 L145 40 Z" fill="url(#wiraGrad)" />
                        <rect x="30" y="200" width="90" height="40" rx="12" fill="#33B89F" opacity="0.15" />
                        <rect x="42" y="212" width="66" height="7" rx="3.5" fill="#33B89F" />
                        <rect x="42" y="224" width="40" height="7" rx="3.5" fill="#33B89F" opacity="0.6" />
                        <rect x="200" y="205" width="90" height="40" rx="12" fill="#3F3EED"
                            opacity="0.12">
                            <animate attributeName="opacity" values="0.12;0.22;0.12" dur="2.4s"
                                repeatCount="indefinite" />
                        </rect>
                        <rect x="212" y="217" width="66" height="7" rx="3.5" fill="#3F3EED" />
                        <rect x="212" y="229" width="46" height="7" rx="3.5" fill="#3F3EED"
                            opacity="0.6" />
                        <text x="255" y="55" font-size="11" font-weight="700" fill="#F6A609" text-anchor="middle"
                            font-family="'Space Grotesk', sans-serif">IN / INTL</text>
                    </svg>
                </div>
            </div>

            {{-- ===================== FEATURED #2: AI CALLING ===================== --}}
            <div class="fac-subsection-lbl fac-reveal"><i class="fa-solid fa-star" style="color:#F6A609"></i>
                Voice-Powered Screening</div>

            <div class="fac-feature reverse fac-reveal" style="display:flex;flex-direction:row-reverse;">
                <div class="fac-feature-text" style="width:60%;">
                    <span class="fac-feature-tag spotlight" style="--bar:#25c242"><i class="fa-solid fa-star"></i>AI
                        Calling</span>
                    <h2>Real Phone Calls, Run by AI</h2>
                    <p>AI Calling takes screening beyond text. WIRA dials candidates directly, discusses the job opportunity
                        in a natural voice conversation, asks screening questions, verifies key information, and records
                        every response — giving recruiters a ready-to-review call summary without spending a single minute
                        on the phone themselves.</p>
                    <ul class="fac-feature-list" style="--bar:#25c242">
                        <li><i class="fa-solid fa-check"></i><span><b>Outbound AI voice calls</b> — WIRA calls candidates
                                directly, no recruiter needed.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Natural conversation</b> — discusses the role and
                                answers candidate questions live.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Screening &amp; verification</b> — asks qualifying
                                questions and confirms details.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Recorded &amp; reviewable</b> — every call logged for
                                recruiter review.</span></li>
                    </ul>
                </div>
                <div class="fac-feature-visual" style="--bar:#25c242; width:40%;">
                    <div class="fac-float-dot"
                        style="width:14px;height:14px;background:#25c242;top:12%;right:12%;animation-delay:.3s"></div>
                    <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="callGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#25c242" />
                                <stop offset="100%" stop-color="#5fe083" />
                            </linearGradient>
                        </defs>
                        <rect x="100" y="30" width="120" height="220" rx="22" fill="url(#callGrad)"
                            opacity="0.1" />
                        <rect x="112" y="42" width="96" height="196" rx="16" fill="url(#callGrad)" />
                        <rect x="128" y="60" width="64" height="8" rx="4" fill="#fff"
                            opacity="0.9" />
                        <circle cx="160" cy="120" r="26" fill="#fff" opacity="0.95" />
                        <path d="M150 112c0-2 1-3 3-3h4l3 8-3 3c1 5 5 9 10 10l3-3 8 3v4c0 2-1 3-3 3-14 0-25-11-25-25Z"
                            fill="#25c242" />
                        <rect x="130" y="200" width="60" height="18" rx="9" fill="#fff"
                            opacity="0.9" />
                        <text x="160" y="212" font-size="9" font-weight="700" fill="#1a9c34"
                            text-anchor="middle">CALLING…</text>
                        <circle cx="245" cy="70" r="24" fill="url(#callGrad)" opacity="0.15" />
                        <circle cx="245" cy="70" r="16" fill="url(#callGrad)" />
                        <path
                            d="M239 63c0-1 .8-2 1.8-2h2.4l1.8 4.8-1.8 1.8c.6 3 3 5.4 6 6l1.8-1.8 4.8 1.8v2.4c0 1-.8 1.8-1.8 1.8-8.4 0-15-6.6-15-15Z"
                            fill="#fff" />
                        <circle cx="70" cy="190" r="20" fill="url(#callGrad)" opacity="0.15" />
                        <circle cx="70" cy="190" r="13" fill="url(#callGrad)" />
                        <path
                            d="M65.5 185.5c0-.8.6-1.5 1.5-1.5h2l1.5 4-1.5 1.5c.5 2.5 2.5 4.5 5 5l1.5-1.5 4 1.5v2c0 .8-.6 1.5-1.5 1.5-7 0-12.5-5.5-12.5-12.5Z"
                            fill="#fff" />
                        <path d="M200 120 Q 222 90 245 78" stroke="#25c242" stroke-width="2" stroke-dasharray="4 4"
                            fill="none" opacity="0.5" />
                        <path d="M120 150 Q 95 175 78 182" stroke="#25c242" stroke-width="2" stroke-dasharray="4 4"
                            fill="none" opacity="0.5" />
                    </svg>
                </div>
            </div>

            {{-- ===================== SUPPORTING FEATURES GRID ===================== --}}
            <div class="fac-subsection-lbl fac-reveal">More in WIRA AI</div>

            <div class="fac-mini-grid">
                <div class="fac-mini-card fac-reveal" style="--bar:#7c3aed; --bar2:#a970ff; animation-delay:.03s">
                    <i class="fa-solid fa-comments fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-comments"></i></div>
                    <span class="tag-sm">Interview Prep</span>
                    <h4>AI Interview Q&amp;A</h4>
                    <p>Generates personalized interview questions and model answers based on the job role and candidate
                        profile — sharpening both interview prep and evaluation.</p>
                </div>

                <div class="fac-mini-card fac-reveal" style="--bar:#0284c7; --bar2:#38bdf8; animation-delay:.06s">
                    <i class="fa-solid fa-filter fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-filter"></i></div>
                    <span class="tag-sm">Resume Screening</span>
                    <h4>AI Screening</h4>
                    <p>Automatically screens resumes, evaluates candidate profiles, and shortlists the most relevant
                        applicants using intelligent matching algorithms.</p>
                </div>

                <div class="fac-mini-card fac-reveal" style="--bar:#F6A609; --bar2:#ffc24c; animation-delay:.09s">
                    <i class="fa-solid fa-clipboard-check fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-clipboard-check"></i></div>
                    <span class="tag-sm">Assessments</span>
                    <h4>AI Test</h4>
                    <p>Creates role-specific assessments and evaluates technical, aptitude, and communication skills — with
                        instant AI-based scoring.</p>
                </div>

                <div class="fac-mini-card fac-reveal" style="--bar:#33B89F; --bar2:#3fd6b9; animation-delay:.12s">
                    <i class="fa-solid fa-magnifying-glass fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-magnifying-glass"></i></div>
                    <span class="tag-sm">For Candidates</span>
                    <h4>AI Job Search</h4>
                    <p>Lets candidates discover relevant job opportunities through AI-powered recommendations based on
                        skills, experience, and career preferences.</p>
                </div>

                <div class="fac-mini-card fac-reveal" style="--bar:#ff4c61; --bar2:#ff8190; animation-delay:.15s">
                    <i class="fa-solid fa-users-viewfinder fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-users-viewfinder"></i></div>
                    <span class="tag-sm">For Recruiters</span>
                    <h4>AI Candidate Search</h4>
                    <p>Search and identify the best candidates from your talent database using AI-driven semantic search and
                        intelligent profile matching.</p>
                </div>
            </div>

            {{-- ===================== CLOSING CTA ===================== --}}
            <div class="fac-cta fac-reveal">
                <h3>See WIRA AI Work Live</h3>
                <p>Watch a candidate get screened, tested, and called — end to end, in one demo.</p>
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
