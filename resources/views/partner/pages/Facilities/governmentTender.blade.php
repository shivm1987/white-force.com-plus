@extends('partner_master.master')
@section('title', 'Tender IQ AI')
@section('content')
    @include('partner.pages.Facilities.Partials._fac-style')

    <style>
        /* ---------- feature grid (for the 4 supporting features) ---------- */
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
                <span class="current">Tender IQ AI</span>
            </div>

            {{-- ===================== HERO ===================== --}}
            <div class="fac-detail-hero fac-reveal in-view" style="--bar:#0284c7">
                <div class="fac-detail-hero-inner">
                    <div class="fac-detail-ic"><i class="fa-solid fa-file-contract"></i></div>
                    <div>
                        <span class="fac-detail-hero-badge"><i class="fa-solid fa-bolt"></i> Smart AI-Powered Tender
                            Analysis</span>
                        <h1>Tender IQ AI</h1>
                        <p>Upload any tender document and let AI analyze eligibility, requirements, risks, and compliance
                            within minutes — helping your organization make faster, smarter bidding decisions.</p>
                    </div>
                </div>
            </div>

            <div class="fac-highlight-strip fac-reveal">
                <div class="fac-highlight-card" style="--bar:#0284c7">
                    <div class="ic"><i class="fa-solid fa-bolt"></i></div>
                    <h5>Minutes, Not Hours</h5>
                    <p>Full document analysis delivered in minutes instead of manual review.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#33B89F">
                    <div class="ic"><i class="fa-solid fa-circle-check"></i></div>
                    <h5>Instant Eligibility</h5>
                    <p>Know upfront whether you qualify before you invest time in bidding.</p>
                </div>
                <div class="fac-highlight-card" style="--bar:#F6A609">
                    <div class="ic"><i class="fa-solid fa-shield-halved"></i></div>
                    <h5>Risk-Aware</h5>
                    <p>Surfaces compliance gaps and risks before submission, not after.</p>
                </div>
            </div>

            {{-- ===================== FEATURED #1: TENDER ANALYSIS ===================== --}}
            <div class="fac-subsection-lbl fac-reveal"><i class="fa-solid fa-star" style="color:#F6A609"></i> Where It
                Starts</div>

            <div class="fac-feature fac-reveal">
                <div class="fac-feature-text">
                    <span class="fac-feature-tag spotlight" style="--bar:#0284c7"><i class="fa-solid fa-star"></i>Tender
                        Analysis</span>
                    <h2>Every Key Detail, Extracted Automatically</h2>
                    <p>Drop in any tender document and Tender IQ AI reads through it in minutes — pulling out department
                        details, submission dates, eligibility criteria, estimated value, EMD, and every important highlight
                        buried in the fine print. No more manually scanning hundred-page PDFs for the details that matter.
                    </p>
                    <ul class="fac-feature-list" style="--bar:#0284c7">
                        <li><i class="fa-solid fa-check"></i><span><b>Department &amp; submission details</b> — extracted
                                and organized instantly.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Eligibility criteria</b> pulled out and clearly listed
                                for quick review.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Estimated value &amp; EMD</b> surfaced upfront for
                                planning.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Key highlights</b> flagged so nothing important gets
                                missed.</span></li>
                    </ul>
                </div>
                <div class="fac-feature-visual" style="--bar:#0284c7">
                    <div class="fac-float-dot"
                        style="width:16px;height:16px;background:#0284c7;top:14%;left:10%;animation-delay:.2s"></div>
                    <div class="fac-float-dot"
                        style="width:10px;height:10px;background:#38bdf8;bottom:18%;right:14%;animation-delay:.8s"></div>
                    <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="tenderGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#0284c7" />
                                <stop offset="100%" stop-color="#38bdf8" />
                            </linearGradient>
                        </defs>
                        <rect x="70" y="35" width="120" height="160" rx="12" fill="url(#tenderGrad)"
                            opacity="0.12" />
                        <rect x="82" y="47" width="96" height="136" rx="8" fill="url(#tenderGrad)" />
                        <rect x="94" y="65" width="60" height="7" rx="3.5" fill="#fff" opacity="0.9" />
                        <rect x="94" y="80" width="72" height="6" rx="3" fill="#fff" opacity="0.6" />
                        <rect x="94" y="93" width="50" height="6" rx="3" fill="#fff" opacity="0.6" />
                        <rect x="94" y="106" width="65" height="6" rx="3" fill="#fff" opacity="0.6" />
                        <rect x="94" y="125" width="72" height="18" rx="6" fill="#F6A609" opacity="0.9" />
                        <text x="130" y="137" font-size="8" font-weight="700" fill="#fff" text-anchor="middle">EMD
                            ₹50,000</text>
                        <circle cx="230" cy="75" r="34" fill="url(#tenderGrad)" opacity="0.14" />
                        <circle cx="230" cy="75" r="22" fill="url(#tenderGrad)" />
                        <path d="M221 75l6 6 12-14" stroke="#fff" stroke-width="4" fill="none"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <rect x="195" y="150" width="90" height="14" rx="7" fill="#0284c7"
                            opacity="0.15" />
                        <rect x="195" y="172" width="70" height="14" rx="7" fill="#0284c7"
                            opacity="0.25" />
                        <rect x="195" y="194" width="80" height="14" rx="7" fill="#0284c7"
                            opacity="0.15" />
                        <path d="M180 155 L195 157" stroke="#0284c7" stroke-width="2" stroke-dasharray="3 3"
                            opacity="0.5" />
                    </svg>
                </div>
            </div>

            {{-- ===================== FEATURED #2: ELIGIBILITY ASSESSMENT ===================== --}}
            <div class="fac-subsection-lbl fac-reveal"><i class="fa-solid fa-star" style="color:#F6A609"></i> The
                Decision That Matters</div>

            <div class="fac-feature reverse fac-reveal" style="display:flex;flex-direction:row-reverse;">
                <div class="fac-feature-text" style="width:60%;">
                    <span class="fac-feature-tag spotlight" style="--bar:#33B89F"><i
                            class="fa-solid fa-star"></i>Eligibility Assessment</span>
                    <h2>Know If You Qualify — Before You Bid</h2>
                    <p>Tender IQ AI compares the tender's requirements against your company profile, certifications,
                        experience, and past work orders — and tells you exactly why you qualify, or why you don't. Stop
                        wasting hours preparing bids for tenders you were never going to win, and focus your team's effort
                        where it counts.</p>
                    <ul class="fac-feature-list" style="--bar:#33B89F">
                        <li><i class="fa-solid fa-check"></i><span><b>Requirement-to-profile matching</b> against your
                                company's actual credentials.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Clear qualify / don't-qualify verdict</b> with the
                                specific reasons behind it.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Certification &amp; experience gaps</b> called out so
                                you know what's missing.</span></li>
                        <li><i class="fa-solid fa-check"></i><span><b>Past work order comparison</b> to strengthen or
                                validate your case.</span></li>
                    </ul>
                </div>
                <div class="fac-feature-visual" style="--bar:#33B89F; width:40%;">
                    <div class="fac-float-dot"
                        style="width:14px;height:14px;background:#33B89F;top:12%;right:12%;animation-delay:.4s"></div>
                    <svg viewBox="0 0 320 280" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="eligGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#33B89F" />
                                <stop offset="100%" stop-color="#3fd6b9" />
                            </linearGradient>
                        </defs>
                        <rect x="55" y="60" width="80" height="110" rx="10" fill="url(#eligGrad)"
                            opacity="0.85" />
                        <rect x="67" y="77" width="56" height="6" rx="3" fill="#fff"
                            opacity="0.9" />
                        <rect x="67" y="91" width="40" height="6" rx="3" fill="#fff"
                            opacity="0.6" />
                        <rect x="67" y="105" width="50" height="6" rx="3" fill="#fff"
                            opacity="0.6" />
                        <rect x="185" y="60" width="80" height="110" rx="10" fill="url(#eligGrad)"
                            opacity="0.5" />
                        <rect x="197" y="77" width="56" height="6" rx="3" fill="#fff"
                            opacity="0.9" />
                        <rect x="197" y="91" width="40" height="6" rx="3" fill="#fff"
                            opacity="0.6" />
                        <path d="M135 100 L185 100" stroke="#33B89F" stroke-width="2.5" stroke-dasharray="4 4"
                            opacity="0.6" />
                        <circle cx="160" cy="210" r="36" fill="url(#eligGrad)" />
                        <path d="M146 210l10 10 20-22" stroke="#fff" stroke-width="5" fill="none"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <text x="160" y="246" font-size="9" font-weight="700" fill="#33B89F" text-anchor="middle"
                            font-family="'Space Grotesk', sans-serif">QUALIFIED</text>
                        <circle cx="60" cy="200" r="6" fill="#33B89F">
                            <animate attributeName="cy" values="200;188;200" dur="2s" repeatCount="indefinite" />
                        </circle>
                    </svg>
                </div>
            </div>

            {{-- ===================== SUPPORTING FEATURES GRID ===================== --}}
            <div class="fac-subsection-lbl fac-reveal">More in Tender IQ AI</div>

            <div class="fac-mini-grid">
                <div class="fac-mini-card fac-reveal" style="--bar:#7c3aed; --bar2:#a970ff; animation-delay:.03s">
                    <i class="fa-solid fa-file-lines fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-file-lines"></i></div>
                    <span class="tag-sm">Executive Overview</span>
                    <h4>AI Summary</h4>
                    <p>Get a concise executive summary highlighting the important sections, risks, opportunities, and action
                        points — so decision-makers can act fast without reading the full document.</p>
                </div>

                <div class="fac-mini-card fac-reveal" style="--bar:#F6A609; --bar2:#ffc24c; animation-delay:.06s">
                    <i class="fa-solid fa-list-check fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-list-check"></i></div>
                    <span class="tag-sm">Bid Prep</span>
                    <h4>Requirement Extraction</h4>
                    <p>Automatically identifies required documents, certifications, technical qualifications, financial
                        criteria, manpower, equipment, and project experience needed to bid.</p>
                </div>

                <div class="fac-mini-card fac-reveal" style="--bar:#ff4c61; --bar2:#ff8190; animation-delay:.09s">
                    <i class="fa-solid fa-magnifying-glass-chart fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                    <span class="tag-sm">Advanced Insight</span>
                    <h4>Deep Dive Analysis</h4>
                    <p>Runs an advanced AI analysis to uncover hidden insights, recommend additional supporting experience,
                        identify missing qualifications, and improve overall bid readiness.</p>
                </div>

                <div class="fac-mini-card fac-reveal" style="--bar:#3F3EED; --bar2:#6b6bff; animation-delay:.12s">
                    <i class="fa-solid fa-file-pen fac-mini-watermark"></i>
                    <div class="ic"><i class="fa-solid fa-file-pen"></i></div>
                    <span class="tag-sm">Time Saver</span>
                    <h4>Annexure Auto Fill</h4>
                    <p>Automatically populates annexures and tender forms using your organization's available information —
                        cutting manual work and reducing entry errors.</p>
                </div>
            </div>

            {{-- ===================== CLOSING CTA ===================== --}}
            <div class="fac-cta fac-reveal">
                <h3>Analyze Your Next Tender in Minutes</h3>
                <p>Upload a real tender document and see the full eligibility breakdown live.</p>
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
