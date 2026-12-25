@extends('partner_master.master')
@section('title', 'Sync Attachments')
@section('content')

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap">

    <style>
        /* ============================================================
           SYNC ATTACHMENTS — AI Resume Matching — op- design system
        ============================================================ */
        :root {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #33B89F;
            --op-amber: #F6A609;
            --op-danger: #FF4C61;
            --op-navy: #083A5E;
            --op-body: #5A6574;
            --op-border: #E8E8FA;
            --op-soft: #F7F7FF;
            --op-bg: #fbfbff;
            --op-card: #ffffff;
            --op-card-2: #F7F7FF;
            --op-radius: 14px;
            --op-shadow: 0 12px 34px -26px rgba(8, 58, 94, .55);
            --op-shadow-lg: 0 22px 50px -26px rgba(8, 58, 94, .6);
        }
        html[data-theme="dark"] {
            --op-navy: #e8edf7;
            --op-body: #9aa6bb;
            --op-border: #262c3c;
            --op-soft: #1b2230;
            --op-bg: #0c0f17;
            --op-card: #151A24;
            --op-card-2: #1b2230;
        }

        .sa-wrap, .sa-wrap * { font-family: "Poppins", sans-serif; }
        .sa-wrap h1, .sa-wrap h2, .sa-wrap h3, .sa-wrap h4, .sa-wrap h5, .sa-wrap h6 {
            font-family: "Space Grotesk", sans-serif; color: var(--op-navy);
        }
        .sa-wrap {
            padding: 10px clamp(12px, 4vw, 40px) 40px; color: var(--op-body);
            background: radial-gradient(circle at 1px 1px, rgba(63,62,237,.05) 1px, transparent 0) 0 0 / 26px 26px, var(--op-bg);
            min-height: 100%;
        }

        @keyframes saFade { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
        .sa-anim { opacity: 0; animation: saFade .5s cubic-bezier(.2,.7,.3,1) forwards; }

        /* preserved status classes — colours now pull from the op- tokens */
        .spaceInWords { word-spacing: 2px !important; font-weight: 500; line-height: 1.6; }
        .matching { color: var(--op-teal) !important; font-weight: 600 !important; }
        .missing { color: var(--op-danger) !important; font-weight: 600 !important; }

        /* ---------- hero ---------- */
        .sa-hero {
            position: relative; overflow: hidden; border-radius: 18px; padding: 22px 28px; margin-bottom: 22px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
            background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 24px 48px -28px rgba(63,62,237,.8);
        }
        .sa-hero::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .5; mix-blend-mode: overlay;
        }
        .sa-hero-inner { position: relative; z-index: 2; display: flex; align-items: center; gap: 14px; }
        .sa-hero-ic {
            width: 46px; height: 46px; border-radius: 13px; flex-shrink: 0; background: rgba(255,255,255,.18);
            border: 1.5px solid rgba(255,255,255,.35); display: flex; align-items: center; justify-content: center; font-size: 18px; color: #fff;
        }
        .sa-hero h4 { color: #fff; margin: 0; font-size: 20px; }
        .sa-hero p { color: rgba(255,255,255,.88); margin: 3px 0 0; font-size: 12.5px; position: relative; z-index: 2; }
        .sa-hero-back {
            position: relative; z-index: 2; display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 10px;
            background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.32); color: #fff; text-decoration: none; font-size: 12.5px; font-weight: 600; transition: .2s;
        }
        .sa-hero-back:hover { background: rgba(255,255,255,.26); color: #fff; }

        /* ---------- resume card ---------- */
        .sa-card {
            background: var(--op-card); border: 1px solid var(--op-border); border-radius: var(--op-radius);
            box-shadow: var(--op-shadow); overflow: hidden; margin-bottom: 50px;
        }

        .sa-card-head {
            position: relative; overflow: hidden; padding: 22px 26px;
            display: flex; align-items: center; gap: 18px; flex-wrap: wrap;
            background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
        }
        .sa-card-head::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .5; mix-blend-mode: overlay;
        }
        .sa-card-logo {
            position: relative; z-index: 2; width: 58px; height: 58px; border-radius: 14px; flex-shrink: 0;
            background: #fff; display: flex; align-items: center; justify-content: center; padding: 8px;
            box-shadow: 0 10px 22px -10px rgba(0,0,0,.35);
        }
        .sa-card-logo img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .sa-card-person { position: relative; z-index: 2; flex: 1 1 220px; min-width: 0; }
        .sa-card-person h3 { color: #fff; margin: 0; font-size: 19px; text-transform: capitalize; }
        .sa-card-person p { color: rgba(255,255,255,.85); margin: 4px 0 0; font-size: 12.5px; }

        .sa-score-ring {
            position: relative; z-index: 2; width: 84px; height: 84px; border-radius: 50%; flex-shrink: 0;
            background: conic-gradient(#fff calc(var(--pct, 0) * 1%), rgba(255,255,255,.22) 0);
            display: flex; align-items: center; justify-content: center;
        }
        .sa-score-ring::before {
            content: ""; position: absolute; inset: 6px; border-radius: 50%;
            background: #2f2ed4;
        }
        .sa-score-val { position: relative; z-index: 1; color: #fff; font-family: "Space Grotesk", sans-serif; font-weight: 700; font-size: 18px; }
        .sa-score-lbl {
            position: relative; z-index: 2; flex-basis: 100%; text-align: right; color: rgba(255,255,255,.85);
            font-size: 10.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .3px; margin-top: -4px;
        }
        @media (max-width: 560px) { .sa-score-lbl { text-align: left; margin-left: 4px; } }

        /* ---------- category grid ---------- */
        .sa-card-body { padding: 22px 26px 8px; }

        .sa-row-grid {
            display: grid; grid-template-columns: 170px 1fr 1fr; gap: 18px; align-items: start;
            padding: 14px 0; border-top: 1px solid var(--op-border);
        }
        .sa-row-grid:first-child { border-top: none; padding-top: 0; }

        .sa-row-head {
            padding-bottom: 10px; border-top: none;
        }
        .sa-row-head .sa-col-lbl {
           font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.3px;
    color: var(--op-body);
    display: flex;
    align-items: center;
    gap: 6px;
        }
        .sa-row-head .sa-col-lbl.sa-col-match i { color: var(--op-teal); }
        .sa-row-head .sa-col-lbl.sa-col-miss i { color: var(--op-danger); }

        .sa-cat-name {
            font-size: 12.5px; font-weight: 500; color: var(--op-navy); text-transform: uppercase; letter-spacing: .3px;
            padding-top: 2px;
        }
        .sa-cat-val {
            background: var(--op-card-2); border-radius: 10px; padding: 9px 12px; font-size: 13px; min-height: 20px;
        }

        @media (max-width: 700px) {
            .sa-row-grid { grid-template-columns: 1fr; gap: 8px; }
            .sa-row-head { display: none; }
            .sa-cat-name { padding-top: 0; }
            .sa-cat-val.sa-val-match::before { content: "Matching: "; font-weight: 700; color: var(--op-teal); }
            .sa-cat-val.sa-val-miss::before { content: "Missing: "; font-weight: 700; color: var(--op-danger); }
        }
    </style>

    <div class="content-body sa-wrap">
        <div class="container-fluid">

            {{-- ============ HERO ============ --}}
            <div class="sa-hero sa-anim" style="animation-delay:.02s">
                <div class="sa-hero-inner">
                    <div class="sa-hero-ic"><i class="fa-solid fa-file-circle-check"></i></div>
                    <div>
                        <h4>Sync Attachments</h4>
                        <p>{{ count($resumes) }} resume{{ count($resumes) == 1 ? '' : 's' }} matched against this requirement</p>
                    </div>
                </div>
                <a href="{{ url()->previous() }}" class="sa-hero-back"><i class="fa fa-angle-double-left"></i> Back</a>
            </div>

            <div class="row row-grid align-items-center justify-content-between">
                <div class="col-xl-12 col-lg-10 offset-xl-1 offset-lg-1" style="margin:auto;">

                    @foreach ($resumes as $resume)
                        <div class="sa-card sa-anim" style="animation-delay:.05s">

                            {{-- ============ HEADER: logo / name / score ============ --}}
                            <div class="sa-card-head">
                                <div class="sa-card-logo">
                                    <img src="https://white-force.com/plus/whiteforcelogo_portrait_color.png" alt="White Force">
                                </div>
                                <div class="sa-card-person">
                                    <h3>{{ !empty($resume->resume_data) && !empty($resume->resume_data) && $resume->resume_data->Name && $resume->resume_data->Name[0] ? $resume->resume_data->Name[0] : '-' }}</h3>
                                    <p class="spaceInWords">
                                        {{ !empty($resume->resume_data) && !empty($resume->resume_data) && $resume->resume_data->Email && $resume->resume_data->Email[0] ? $resume->resume_data->Email[0] : '-' }}
                                        &nbsp;&bull;&nbsp;
                                        {{ !empty($resume->resume_data) && !empty($resume->resume_data) && $resume->resume_data->Phone && $resume->resume_data->Phone[0] ? $resume->resume_data->Phone[0] : '-' }}
                                    </p>
                                </div>
                                @php $saScore = !empty($resume->Score) && !empty($resume->Score[0]) ? $resume->Score[0] : 0; @endphp
                                <div class="sa-score-ring" style="--pct: {{ $saScore }};">
                                    <span class="sa-score-val">{{ $saScore }}%</span>
                                </div>
                                <span class="sa-score-lbl">AI Matching Score</span>
                            </div>

                            {{-- ============ CATEGORY BREAKDOWN ============ --}}
                            <div class="sa-card-body">

                                <div class="sa-row-grid sa-row-head">
                                    <div></div>
                                    <div class="sa-col-lbl sa-col-match"><i class="mdi mdi-checkbox-marked-circle"></i> Matching Keywords</div>
                                    <div class="sa-col-lbl sa-col-miss"><i class="mdi mdi-close-circle"></i> Missing Keywords</div>
                                </div>

                                <div class="sa-row-grid">
                                    <div class="sa-cat-name">{{ strtoupper('Tools and technologies') }}</div>
                                    <div class="sa-cat-val sa-val-match spaceInWords matching">
                                        {{ !empty($resume->match_keywords) && !empty($resume->match_keywords->$tools_and_technologies) ? implode(', ', $resume->match_keywords->$tools_and_technologies) : '-' }}
                                    </div>
                                    <div class="sa-cat-val sa-val-miss spaceInWords missing">
                                        {{ !empty($resume->missing_keywords) && !empty($resume->missing_keywords->$tools_and_technologies) ? implode(', ', $resume->missing_keywords->$tools_and_technologies) : '-' }}
                                    </div>
                                </div>

                                <div class="sa-row-grid">
                                    <div class="sa-cat-name">{{ strtoupper('Roles') }}</div>
                                    <div class="sa-cat-val sa-val-match spaceInWords matching">
                                        {{ !empty($resume->match_keywords) && !empty($resume->match_keywords->Role) ? implode(', ', $resume->match_keywords->Role) : '-' }}
                                    </div>
                                    <div class="sa-cat-val sa-val-miss spaceInWords missing">
                                        {{ !empty($resume->missing_keywords) && !empty($resume->missing_keywords->Role) ? implode(', ', $resume->missing_keywords->Role) : '-' }}
                                    </div>
                                </div>

                                <div class="sa-row-grid">
                                    <div class="sa-cat-name">{{ strtoupper('Skills') }}</div>
                                    <div class="sa-cat-val sa-val-match spaceInWords matching">
                                        {{ !empty($resume->match_keywords) && !empty($resume->match_keywords->Concepts) ? implode(', ', $resume->match_keywords->Concepts) : '-' }}
                                    </div>
                                    <div class="sa-cat-val sa-val-miss spaceInWords missing">
                                        {{ !empty($resume->missing_keywords) && !empty($resume->missing_keywords->Concepts) ? implode(', ', $resume->missing_keywords->Concepts) : '-' }}
                                    </div>
                                </div>

                                <div class="sa-row-grid">
                                    <div class="sa-cat-name">{{ strtoupper('Educations') }}</div>
                                    <div class="sa-cat-val sa-val-match spaceInWords matching">
                                        {{ !empty($resume->match_keywords) && !empty($resume->match_keywords->Education) ? implode(', ', $resume->match_keywords->Education) : '-' }}
                                    </div>
                                    <div class="sa-cat-val sa-val-miss spaceInWords missing">
                                        {{ !empty($resume->missing_keywords) && !empty($resume->missing_keywords->Education) ? implode(', ', $resume->missing_keywords->Education) : '-' }}
                                    </div>
                                </div>

                                <div class="sa-row-grid">
                                    <div class="sa-cat-name">{{ strtoupper('Years Of Experience') }}</div>
                                    <div class="sa-cat-val sa-val-match spaceInWords matching">
                                        {{ !empty($resume->match_keywords) && !empty($resume->match_keywords->Yrs_of_Exp) ? implode(', ', $resume->match_keywords->Yrs_of_Exp) : '-' }}
                                    </div>
                                    <div class="sa-cat-val sa-val-miss spaceInWords missing">
                                        {{ !empty($resume->missing_keywords) && !empty($resume->missing_keywords->Yrs_of_Exp) ? implode(', ', $resume->missing_keywords->Yrs_of_Exp) : '-' }}
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>

@endsection