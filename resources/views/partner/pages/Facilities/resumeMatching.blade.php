@extends('partner_master.master')
@section('title', 'Resume Services')
@section('content')
    @include('partner.pages.Facilities.Partials._fac-style')

    <style>
        /* ---------- feature grid (for supporting features) ---------- */
        .fac-mini-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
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

        .fac-feature-tag.spotlight i.fa-star {
            color: var(--op-amber);
            margin-right: 4px;
        }

        /* ---------- template chip row (ATS section) ---------- */
        .fac-template-chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .fac-template-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 20px;
            background: color-mix(in srgb, var(--bar, var(--op-primary)) 10%, transparent);
            border: 1px solid color-mix(in srgb, var(--bar, var(--op-primary)) 25%, transparent);
            color: var(--bar, var(--op-primary));
            font-size: 11.5px;
            font-weight: 600;
        }

        .fac-template-chip i {
            font-size: 10px;
        }

        @media (max-width: 991px) {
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
                <span class="current">Resume Services</span>
            </div>

            {{-- ===================== HERO ===================== --}}
            <div class="fac-detail-hero fac-reveal in-view" style="--bar:#7c3aed">
                <div class="fac-detail-hero-inner">
                    <div class="fac-detail-ic"><i class="fa-solid fa-file-circle-check"></i></div>
                    <div>
                        <span class="fac-detail-hero-badge"><i class="fa-solid fa-bolt"></i> AI-Powered Resume
                            Intelligence</span>
                        <h1>Resume Services</h1>
                        <p>Improve candidate profiles with intelligent resume analysis, parsing, and ATS optimization —
                            increasing hiring success at every step of the funnel.</p>
                    </div>
                </div>
            </div>

            <div class="fac-highlight-strip fac-reveal">
                <div class="fac-highlight-card" style="--bar:#7c3aed">
                    <div class="ic"><i class="fa-solid fa-gauge-high"></i></div>
                    <h5>Instant Scoring</h5>
                    <p>Comprehensive resume score generated in seconds, not hours.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#0284c7">
                    <div class="ic"><i class="fa-solid fa-database"></i></div>
                    <h5>Structured Data</h5>
                    <p>Every resume parsed into clean, searchable candidate data.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#33B89F">
                    <div class="ic"><i class="fa-solid fa-file-shield"></i></div>
                    <h5>ATS-Ready</h5>
                    <p>Formats built to pass automated screeners and get seen.</p>
                </div>
            </div>

            {{-- ===================== FEATURED #1: INSTANT RESUME SCORE ===================== --}}
            <div class="fac-subsection-lbl fac-reveal"><i class="fa-solid fa-star" style="color:#F6A609"></i> Where Every
                Resume Starts</div>

            <div class="fac-feature fac-reveal">
                <div class="fac-feature-text">
                    <span class="fac-feature-tag spotlight" style="--bar:#7c3aed"><i class="fa-solid fa-star"></i>Instant
                        Resume Score</span>
                    <h2>Know Resume Quality at a Glance</h2>
                    <p>Every resume gets analyzed instantly and returns a comprehensive score based on content quality,
                        skills, formatting, ATS compatibility, and completeness. Instead of manually skimming every
                        submission, recruiters can immediately see which resumes are strong, which need work, and which
                        candidates deserve a closer look first.</p>
                    <ul class="fac-feature-list" style="--bar:#7c3aed">
                        <li><i class="fa-solid fa-check"></i><span><b>Content quality scoring</b> — evaluates depth,
                                clarity, and relevance.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Skills &amp; formatting check</b> — flags gaps and
                                structural issues.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>ATS compatibility score</b> — know if it'll even reach
                                a human.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Completeness check</b> — catches missing sections
                                before they cost an interview.</span></li>
                    </ul>
                </div>
                <div class="fac-feature-visual" style="--bar:#7c3aed">
                    <div class="fac-float-dot"
                        style="width:14px;height:14px;background:#7c3aed;top:14%;right:12%;animation-delay:.2s"></div>
                    <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="scoreGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#7c3aed" />
                                <stop offset="100%" stop-color="#a970ff" />
                            </linearGradient>
                        </defs>
                        <rect x="60" y="40" width="90" height="130" rx="10" fill="url(#scoreGrad)"
                            opacity="0.85" />
                        <rect x="72" y="57" width="60" height="6" rx="3" fill="#fff" opacity="0.9" />
                        <rect x="72" y="71" width="44" height="6" rx="3" fill="#fff" opacity="0.6" />
                        <rect x="72" y="85" width="52" height="6" rx="3" fill="#fff" opacity="0.6" />
                        <rect x="72" y="99" width="38" height="6" rx="3" fill="#fff" opacity="0.6" />
                        <circle cx="230" cy="90" r="52" fill="url(#scoreGrad)" opacity="0.12" />
                        <circle cx="230" cy="90" r="40" fill="none" stroke="url(#scoreGrad)"
                            stroke-width="8" stroke-linecap="round" stroke-dasharray="220" stroke-dashoffset="40"
                            transform="rotate(-90 230 90)" />
                        <text x="230" y="86" font-size="20" font-weight="700" fill="#7c3aed" text-anchor="middle"
                            font-family="'Space Grotesk', sans-serif">88</text>
                        <text x="230" y="102" font-size="8" fill="#7c3aed" text-anchor="middle"
                            opacity="0.85">SCORE</text>
                        <rect x="60" y="195" width="200" height="12" rx="6" fill="#eee6ff" />
                        <rect x="60" y="195" width="160" height="12" rx="6" fill="url(#scoreGrad)" />
                        <circle cx="70" cy="230" r="5" fill="#33B89F" />
                        <text x="82" y="234" font-size="9" fill="#33B89F" font-weight="600">Skills Match: Strong</text>
                    </svg>
                </div>
            </div>

            {{-- ===================== FEATURED #2: ATS-FRIENDLY RESUME (+ templates) ===================== --}}
            <div class="fac-subsection-lbl fac-reveal"><i class="fa-solid fa-star" style="color:#F6A609"></i> Built to
                Get Candidates Selected</div>

            <div class="fac-feature reverse fac-reveal" style="display:flex;flex-direction:row-reverse;">
                <div class="fac-feature-text" style="width:60%;">
                    <span class="fac-feature-tag spotlight" style="--bar:#33B89F"><i
                            class="fa-solid fa-star"></i>ATS-Friendly Resume</span>
                    <h2>AI-Built Resumes, Designed to Get Shortlisted</h2>
                    <p>We don't just check ATS compatibility — we fix it. Our AI converts any resume into a clean,
                        ATS-optimized format, and generates the candidate's resume using professionally designed templates
                        built to pass automated screeners and impress human recruiters alike. The result: candidates with
                        meaningfully better formatting, structure, and presentation — and a noticeably higher chance of
                        getting selected.</p>
                    <ul class="fac-feature-list" style="--bar:#33B89F">
                        <li><i class="fa-solid fa-check"></i><span><b>AI-generated resumes</b> — built automatically from
                                parsed candidate data.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Professional template library</b> — polished,
                                recruiter-friendly layouts.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>ATS-optimized formatting</b> — structured to pass
                                automated screeners.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Higher selection chances</b> — better-presented
                                resumes, better outcomes.</span></li>
                    </ul>
                    <div class="fac-template-chips">
                        <span class="fac-template-chip" style="--bar:#33B89F"><i class="fa-solid fa-swatchbook"></i>
                            Modern Template</span>
                        <span class="fac-template-chip" style="--bar:#33B89F"><i class="fa-solid fa-swatchbook"></i>
                            Classic Template</span>
                        <span class="fac-template-chip" style="--bar:#33B89F"><i class="fa-solid fa-swatchbook"></i>
                            Executive Template</span>
                        <span class="fac-template-chip" style="--bar:#33B89F"><i class="fa-solid fa-swatchbook"></i> +
                            More</span>
                    </div>
                </div>
                <div class="fac-feature-visual" style="--bar:#33B89F; width:40%;">
                    <div class="fac-float-dot"
                        style="width:12px;height:12px;background:#33B89F;bottom:16%;left:12%;animation-delay:.6s"></div>
                    <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="atsGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#33B89F" />
                                <stop offset="100%" stop-color="#3fd6b9" />
                            </linearGradient>
                        </defs>
                        <rect x="45" y="50" width="80" height="110" rx="9" fill="url(#atsGrad)"
                            opacity="0.35" transform="rotate(-6 85 105)" />
                        <rect x="70" y="45" width="80" height="110" rx="9" fill="url(#atsGrad)" />
                        <rect x="82" y="62" width="56" height="6" rx="3" fill="#fff"
                            opacity="0.9" />
                        <rect x="82" y="76" width="40" height="6" rx="3" fill="#fff"
                            opacity="0.6" />
                        <rect x="82" y="90" width="50" height="6" rx="3" fill="#fff"
                            opacity="0.6" />
                        <rect x="82" y="104" width="34" height="6" rx="3" fill="#fff"
                            opacity="0.6" />
                        <path d="M155 100 L195 100" stroke="#33B89F" stroke-width="2.5" stroke-dasharray="4 4"
                            opacity="0.6" />
                        <circle cx="235" cy="100" r="42" fill="url(#atsGrad)" opacity="0.14" />
                        <circle cx="235" cy="100" r="30" fill="url(#atsGrad)" />
                        <path d="M222 100l9 9 18-20" stroke="#fff" stroke-width="5" fill="none"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <rect x="60" y="210" width="60" height="26" rx="8" fill="#33B89F"
                            opacity="0.15" />
                        <rect x="130" y="210" width="60" height="26" rx="8" fill="#33B89F"
                            opacity="0.25" />
                        <rect x="200" y="210" width="60" height="26" rx="8" fill="#33B89F"
                            opacity="0.15" />
                        <text x="90" y="227" font-size="8" font-weight="700" fill="#1f8a73"
                            text-anchor="middle">TEMPLATE 1</text>
                        <text x="160" y="227" font-size="8" font-weight="700" fill="#1f8a73"
                            text-anchor="middle">TEMPLATE 2</text>
                        <text x="230" y="227" font-size="8" font-weight="700" fill="#1f8a73"
                            text-anchor="middle">TEMPLATE 3</text>
                    </svg>
                </div>
            </div>

            {{-- ===================== SUPPORTING FEATURES GRID ===================== --}}
            <div class="fac-subsection-lbl fac-reveal">More in Resume Services</div>

            <div class="fac-mini-grid">
                <div class="fac-mini-card fac-reveal" style="--bar:#0284c7; --bar2:#38bdf8; animation-delay:.03s">
                    <i class="fa-solid fa-database fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-database"></i></div>
                    <span class="tag-sm">Data Extraction</span>
                    <h4>Resume Parsing</h4>
                    <p>Extracts candidate information — personal details, education, experience, skills, certifications,
                        projects, and achievements — into clean, structured data ready for search and matching.</p>
                </div>

                <div class="fac-mini-card fac-reveal" style="--bar:#F6A609; --bar2:#ffc24c; animation-delay:.06s">
                    <i class="fa-solid fa-swatchbook fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-swatchbook"></i></div>
                    <span class="tag-sm">Presentation</span>
                    <h4>Smart Resume Templates</h4>
                    <p>Choose from a curated library of AI-assisted resume templates, each designed to present a candidate's
                        experience clearly and professionally — helping them stand out and improving their odds of
                        selection.</p>
                </div>
            </div>

            {{-- ===================== CLOSING CTA ===================== --}}
            <div class="fac-cta fac-reveal">
                <h3>See Resume Services on a Real Profile</h3>
                <p>Upload a resume and watch it get scored, parsed, and rebuilt in real time.</p>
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
