@extends('partner_master.master')
@section('title', 'Partner Dashboard')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@500;600&display=swap">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet" />

    <style>
        /* ============================================================
                                           ALLOCATE DATA TO PARTNER  —  op- design system (light + dark)
                                           Dark mode follows html[data-theme="dark"] / [data-theme-version="dark"] (same as the rest of the portal)
                                        ============================================================ */

        /* ---- layout integration with the master template (unchanged from the old page) ---- */
        .allocation-wrap {
            max-width: 100%;
            margin-top: 2% !important;
            margin-left: 6% !important;
            padding: 3rem 2.5rem 0rem;
        }

        @media (max-width: 992px) {
            .allocation-wrap {
                margin-left: 0 !important;
            }
        }

        /* ---- tokens ---- */
        .allocation-wrap {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #1f9e86;
            --op-amber: #F6A609;
            --op-danger: #FF4C61;
            --al-card: #ffffff;
            --al-card-2: #f6f7fd;
            --al-head: #1c1f2e;
            --al-text: #2b2e3f;
            --al-body: #6a7180;
            --al-border: #ecedf6;
            --al-link: #3F3EED;
            --al-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
            --al-shadow-lg: 0 1px 2px rgba(20, 25, 50, .05), 0 28px 54px -30px rgba(40, 45, 120, .5);
            color: var(--al-body);
            font-family: "Poppins", sans-serif;
        }

        html[data-theme="dark"] .allocation-wrap,
        [data-theme-version="dark"] .allocation-wrap {
            --al-card: #151A24;
            --al-card-2: #1b2230;
            --al-head: #e8edf7;
            --al-text: #e8edf7;
            --al-body: #9aa6bb;
            --al-border: #262c3c;
            --al-link: #9a9aff;
            --al-shadow: 0 1px 2px rgba(0, 0, 0, .3), 0 18px 40px -28px rgba(0, 0, 0, .8);
            --al-shadow-lg: 0 1px 2px rgba(0, 0, 0, .4), 0 28px 54px -30px rgba(0, 0, 0, .9);
        }

        .allocation-wrap *,
        .allocation-wrap *::before,
        .allocation-wrap *::after {
            box-sizing: border-box;
        }

        .allocation-wrap p,
        .allocation-wrap span,
        .allocation-wrap label,
        .allocation-wrap input,
        .allocation-wrap button,
        .allocation-wrap td,
        .allocation-wrap th,
        .allocation-wrap small,
        .allocation-wrap li {
            font-family: "Poppins", sans-serif;
        }

        .allocation-wrap h1,
        .allocation-wrap h2,
        .allocation-wrap h3,
        .allocation-wrap h4,
        .allocation-wrap h5,
        .allocation-wrap h6,
        .allocation-wrap b,
        .allocation-wrap strong {
            font-family: "Space Grotesk", sans-serif;
            letter-spacing: -.2px;
        }

        @keyframes allocFade {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .alloc-anim {
            animation: allocFade .5s cubic-bezier(.2, .7, .3, 1) both;
            animation-delay: calc(var(--d, 0) * 90ms);
        }

        @keyframes allocFloat {

            0%,
            100% {
                transform: translateY(0);
                opacity: .5;
            }

            50% {
                transform: translateY(-8px);
                opacity: 1;
            }
        }

        @keyframes allocBob {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }
        }

        /* ---------- hero ---------- */
        .allocation-wrap .alloc-hero {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 28px 34px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .65);
        }

        .alloc-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .55;
            mix-blend-mode: overlay;
        }

        .alloc-hero-dot {
            position: absolute;
            border-radius: 50%;
            background: #fff;
            z-index: 2;
            animation: allocFloat 3s ease-in-out infinite;
        }

        .alloc-hero-dot--a {
            width: 12px;
            height: 12px;
            right: 36%;
            top: 18px;
        }

        .alloc-hero-dot--b {
            width: 8px;
            height: 8px;
            right: 12%;
            bottom: 16px;
            animation-delay: 1.2s;
        }

        .alloc-hero-l {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .alloc-hero-ic {
            width: 58px;
            height: 58px;
            border-radius: 17px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .18);
            border: 1.5px solid rgba(255, 255, 255, .38);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #fff;
            box-shadow: 0 16px 28px -14px rgba(0, 0, 0, .5);
        }

        .alloc-hero-ic i {
            animation: allocBob 3.6s ease-in-out infinite;
        }

        .alloc-hero-badge {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 7px;
            padding: 3px 12px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: #fff;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .3);
        }

        .alloc-hero-badge i {
            color: #ffd166;
        }

        .allocation-wrap .alloc-hero h4 {
            position: relative;
            z-index: 2;
            margin: 0 0 3px;
            padding: 0;
            color: #fff;
            font-size: 25px;
            font-weight: 700;
            line-height: 1.2;
        }

        .allocation-wrap .alloc-hero p {
            position: relative;
            z-index: 2;
            margin: 0;
            color: rgba(255, 255, 255, .9);
            font-size: 13px;
        }

        .alloc-steps {
            position: relative;
            z-index: 2;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .alloc-steps li {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 6px 15px 6px 7px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
            color: #fff;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .3);
            -webkit-backdrop-filter: blur(6px);
            backdrop-filter: blur(6px);
        }

        .alloc-steps li b {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font: 600 11px "JetBrains Mono", monospace;
            color: var(--op-primary);
            background: #fff;
        }

        /* ---------- partner panel ---------- */
        .allocation-wrap .al-panel {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            padding: 20px 24px;
            background: var(--al-card);
            border: 1px solid var(--al-border);
            border-radius: 20px;
            box-shadow: var(--al-shadow);
        }

        .al-panel-hd {
            display: flex;
            align-items: center;
            gap: 14px;
            flex: 1 1 260px;
            min-width: 0;
        }

        .al-step-ic {
            width: 46px;
            height: 46px;
            border-radius: 15px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #fff;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            box-shadow: 0 14px 22px -14px var(--op-primary);
        }

        .allocation-wrap .al-panel-hd h5 {
            margin: 0 0 2px;
            padding: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--al-head);
        }

        .allocation-wrap .al-panel-hd p {
            margin: 0;
            font-size: 12.5px;
            color: var(--al-body);
        }

        .allocation-wrap .al-field {
            flex: 1 1 340px;
            min-width: 0;
            max-width: 460px;
            margin: 0;
        }

        .allocation-wrap .al-field label {
            display: block;
            margin: 0 0 6px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--al-body);
        }

        /* ---------- select2 (partner dropdown) ---------- */
        /* the open dropdown is appended to <body>, outside .allocation-wrap, so it needs its own theme tokens */
        .select2-container {
            --al-card: #ffffff;
            --al-card-2: #f6f7fd;
            --al-text: #2b2e3f;
            --al-body: #6a7180;
            --al-border: #ecedf6;
        }

        html[data-theme="dark"] .select2-container,
        [data-theme-version="dark"] .select2-container {
            --al-card: #151A24;
            --al-card-2: #1b2230;
            --al-text: #e8edf7;
            --al-body: #9aa6bb;
            --al-border: #262c3c;
        }

        .select2-container--default .select2-selection--single {
            max-width: 100%;
            height: 48px !important;
            display: flex;
            align-items: center;
            padding: 0 10px;
            border-radius: 14px !important;
            border: 1px solid var(--al-border, #ecedf6) !important;
            background: var(--al-card-2, #f6f7fd) !important;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            flex: 1 1 auto;
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            line-height: 46px !important;
            padding-left: 6px !important;
            padding-right: 26px !important;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--al-text, #2b2e3f);
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            color: var(--al-body, #6a7180);
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 46px !important;
            right: 12px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: var(--al-body, #6a7180) transparent transparent transparent;
        }

        .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
            border-color: transparent transparent var(--al-body, #6a7180) transparent;
        }

        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #3F3EED !important;
            background: var(--al-card, #fff) !important;
            box-shadow: 0 0 0 4px rgba(63, 62, 237, .14);
        }

        .select2-dropdown {
            overflow: hidden;
            border: 1px solid var(--al-border, #ecedf6) !important;
            border-radius: 14px !important;
            background: var(--al-card, #fff);
            box-shadow: 0 28px 50px -22px rgba(20, 25, 70, .5);
            z-index: 100000000;
        }

        .select2-container--default .select2-search--dropdown {
            padding: 10px;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field {
            height: 38px;
            padding: 0 12px;
            border: 1px solid var(--al-border, #ecedf6);
            border-radius: 10px;
            outline: none;
            background: var(--al-card-2, #f6f7fd);
            color: var(--al-text, #2b2e3f);
            font-size: 13px;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: #3F3EED;
        }

        .select2-results__option {
            padding: 9px 14px !important;
            font-size: 13.5px;
            color: var(--al-text, #2b2e3f);
        }

        .select2-container--default .select2-results__option[aria-selected=true] {
            background-color: color-mix(in srgb, #3F3EED 9%, var(--al-card, #fff));
            color: var(--al-text, #2b2e3f);
            font-weight: 600;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background: linear-gradient(115deg, #2b2ad6, #3F3EED) !important;
            color: #fff !important;
        }

        html[data-theme="dark"] .select2-dropdown,
        [data-theme-version="dark"] .select2-dropdown {
            box-shadow: 0 28px 50px -22px rgba(0, 0, 0, .9);
        }

        /* ---------- select2 (multiple partners) ---------- */
        .allocation-wrap .al-field {
            max-width: 620px;
        }

        .select2-container--default .select2-selection--multiple {
            min-height: 48px;
            padding: 5px 10px;
            border-radius: 14px !important;
            border: 1px solid var(--al-border, #ecedf6) !important;
            background: var(--al-card-2, #f6f7fd) !important;
            cursor: text;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .select2-container--default.select2-container--focus .select2-selection--multiple,
        .select2-container--default.select2-container--open .select2-selection--multiple {
            border-color: #3F3EED !important;
            background: var(--al-card, #fff) !important;
            box-shadow: 0 0 0 4px rgba(63, 62, 237, .14);
        }

        .select2-container--default .select2-selection--multiple .select2-selection__rendered {
            display: flex !important;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            padding: 0 !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            display: inline-flex;
            align-items: center;
            margin: 0 !important;
            padding: 4px 12px 4px 6px;
            border: 0 !important;
            border-radius: 999px !important;
            font-size: 12.5px;
            font-weight: 500;
            color: #fff !important;
            background: linear-gradient(135deg, #2b2ad6, #3F3EED 60%, #6b6bff) !important;
            box-shadow: 0 8px 14px -10px rgba(63, 62, 237, .9);
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            position: static !important;
            width: 18px;
            height: 18px;
            margin: 0 6px 0 0 !important;
            padding: 0 !important;
            border: 0 !important;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            line-height: 1;
            color: #fff !important;
            background: rgba(255, 255, 255, .22) !important;
            transition: background .2s;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            background: rgba(255, 255, 255, .45) !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__display {
            padding: 0 !important;
        }

        .select2-container--default .select2-selection--multiple .select2-search--inline .select2-search__field {
            margin: 0 !important;
            height: 28px;
            font-size: 13.5px;
            color: var(--al-text, #2b2e3f);
        }

        .select2-container--default .select2-selection--multiple .select2-selection__clear {
            margin: 0 4px 0 0;
            font-size: 18px;
            color: var(--al-body, #6a7180);
        }

        /* select all / clear links */
        .al-field-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .allocation-wrap .al-field-top label {
            margin: 0;
        }

        .al-field-tools {
            display: flex;
            gap: 6px;
        }

        .al-field-tools button {
            padding: 2px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            color: var(--al-link);
            background: color-mix(in srgb, #3F3EED 10%, var(--al-card));
            border: 1px solid color-mix(in srgb, #3F3EED 25%, transparent);
        }

        .al-field-tools button:hover {
            background: #3F3EED;
            color: #fff;
        }

        /* ---------- pickers ---------- */
        .al-col {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .al-col>.allocation-card {
            flex: 1 1 auto;
        }

        #pickerRow {
            position: relative;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        #pickerRow.disabled-overlay {
            pointer-events: none;
        }

        #pickerRow.disabled-overlay .allocation-card {
            opacity: .5;
            filter: saturate(.55);
        }

        .al-hint {
            position: absolute;
            z-index: 5;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            display: none;
            align-items: center;
            gap: 12px;
            width: max-content;
            max-width: calc(100% - 32px);
            padding: 14px 22px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            text-align: left;
            color: var(--al-head);
            background: var(--al-card);
            border: 1px solid var(--al-border);
            box-shadow: 0 24px 44px -20px rgba(20, 25, 70, .55);
        }

        .al-hint i {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #fff;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
        }

        #pickerRow.disabled-overlay .al-hint {
            display: flex;
        }

        .allocation-card {
            --card-accent: var(--op-primary);
            --card-accent-t: var(--op-primary);
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
            background: var(--al-card);
            border: 1px solid var(--al-border);
            border-radius: 20px;
            box-shadow: var(--al-shadow);
            transition: box-shadow .25s, opacity .25s, filter .25s;
        }

        .allocation-card::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--card-accent), color-mix(in srgb, var(--card-accent) 55%, #fff));
            z-index: 1;
        }

        .allocation-card:hover {
            box-shadow: var(--al-shadow-lg);
        }

        .allocation-card.is-positions {
            --card-accent: var(--op-amber);
            --card-accent-t: #b45309;
        }

        .allocation-card.is-candidates {
            --card-accent: var(--op-teal);
            --card-accent-t: #17806c;
        }

        html[data-theme="dark"] .allocation-card.is-positions,
        [data-theme-version="dark"] .allocation-card.is-positions {
            --card-accent-t: #fbbf24;
        }

        html[data-theme="dark"] .allocation-card.is-candidates,
        [data-theme-version="dark"] .allocation-card.is-candidates {
            --card-accent-t: #5fd6bd;
        }

        .allocation-card .card-header-custom {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 20px 22px 16px;
            background: linear-gradient(to bottom, color-mix(in srgb, var(--card-accent) 9%, var(--al-card)), var(--al-card));
        }

        .allocation-wrap .allocation-card .card-header-custom h6 {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin: 0;
            padding: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--al-head);
            letter-spacing: -.2px;
        }

        .allocation-card .card-header-custom h6 i {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: #fff;
            background: linear-gradient(135deg, var(--card-accent), color-mix(in srgb, var(--card-accent) 62%, #fff));
            box-shadow: 0 12px 18px -12px var(--card-accent);
        }

        .allocation-card .card-header-custom h6 small {
            flex-basis: 100%;
            margin: -6px 0 0 50px;
            font-size: 11.5px;
            font-weight: 400;
            color: var(--al-body);
        }

        .count-badge {
            margin-top: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 14px;
            border-radius: 999px;
            white-space: nowrap;
            font-size: 12px;
            font-weight: 600;
            color: var(--card-accent-t);
            background: color-mix(in srgb, var(--card-accent) 13%, var(--al-card));
            border: 1px solid color-mix(in srgb, var(--card-accent) 32%, transparent);
        }

        .count-badge span {
            font-family: "JetBrains Mono", monospace;
            font-weight: 600;
        }

        .allocation-search-wrap {
            position: relative;
            margin: 0 22px;
        }

        .allocation-search-wrap i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: var(--al-body);
            pointer-events: none;
        }

        .allocation-wrap .allocation-search {
            display: block;
            width: 100%;
            height: 42px;
            margin: 0;
            padding: 0 16px 0 40px;
            border-radius: 999px;
            font-size: 13.5px;
            color: var(--al-text);
            background: var(--al-card-2);
            border: 1px solid var(--al-border);
            outline: none;
            box-shadow: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .allocation-search::placeholder {
            color: var(--al-body);
            opacity: .85;
        }

        .allocation-wrap .allocation-search:focus {
            background: var(--al-card);
            border-color: var(--card-accent);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--card-accent) 16%, transparent);
        }

        .allocation-list {
            max-height: 360px;
            overflow: auto;
            margin: 16px 22px 0;
            border: 1px solid var(--al-border);
            border-radius: 14px;
            background: var(--al-card);
            scrollbar-width: thin;
            scrollbar-color: color-mix(in srgb, var(--al-body) 45%, transparent) transparent;
        }

        .allocation-list::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .allocation-list::-webkit-scrollbar-thumb {
            background: color-mix(in srgb, var(--al-body) 35%, transparent);
            border-radius: 10px;
        }

        .allocation-wrap .allocation-list table {
            width: 100%;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
            background: transparent;
        }

        .allocation-wrap .allocation-list thead th {
            position: sticky;
            top: 0;
            z-index: 1;
            padding: 11px 14px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .6px;
            text-transform: uppercase;
            white-space: nowrap;
            color: #fff;
            border: 0;
            background: linear-gradient(115deg, color-mix(in srgb, var(--card-accent) 72%, #000), var(--card-accent));
        }

        .allocation-wrap .allocation-list td {
            padding: 10px 14px;
            font-size: 13.5px;
            vertical-align: middle;
            color: var(--al-text);
            border: 0;
            border-bottom: 1px solid var(--al-border);
            background: transparent;
            transition: background .15s;
        }

        .allocation-wrap .allocation-list tbody tr:last-child td {
            border-bottom: 0;
        }

        .allocation-list tbody tr:nth-child(even) td {
            background: var(--al-card-2);
        }

        .allocation-list tbody tr:hover td {
            background: color-mix(in srgb, var(--card-accent) 8%, var(--al-card));
        }

        .allocation-list tbody tr:has(input:checked) td {
            background: color-mix(in srgb, var(--card-accent) 13%, var(--al-card));
        }

        .allocation-list tbody td:nth-child(2) {
            font-family: "JetBrains Mono", monospace;
            font-size: 12px;
            font-weight: 500;
            color: var(--al-body);
        }

        .allocation-list input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin: 0;
            vertical-align: middle;
            accent-color: var(--card-accent);
            cursor: pointer;
        }

        .allocation-list input[type="checkbox"]:disabled {
            cursor: not-allowed;
            opacity: .8;
        }

        .allocation-wrap .allocation-list thead input[type="checkbox"] {
            accent-color: #fff;
        }

        /* already-allocated row + badge (styles kept for rows that carry these classes) */
        .allocation-list tr.is-allocated-row td {
            background: color-mix(in srgb, var(--op-teal) 9%, var(--al-card)) !important;
        }

        .allotted-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-left: 8px;
            padding: 2px 9px;
            border-radius: 999px;
            vertical-align: middle;
            white-space: nowrap;
            font-size: 10.5px;
            font-weight: 700;
            color: var(--op-teal);
            background: color-mix(in srgb, var(--op-teal) 14%, transparent);
        }

        .allocation-wrap .allocation-list td.allocation-empty {
            padding: 30px 14px;
            text-align: center;
            font-size: 13px;
            color: var(--al-body);
            background: transparent;
        }

        .allocation-pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            min-height: 22px;
            padding: 14px 22px 20px;
        }

        .allocation-wrap .allocation-pagination button {
            min-width: 34px;
            margin: 0;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            line-height: 1.3;
            color: var(--al-text);
            background: var(--al-card-2);
            border: 1px solid var(--al-border);
            transition: color .2s, background .2s, border-color .2s, box-shadow .2s;
        }

        .allocation-wrap .allocation-pagination button:hover {
            color: var(--card-accent-t);
            border-color: var(--card-accent);
        }

        .allocation-wrap .allocation-pagination button.active {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--card-accent), color-mix(in srgb, var(--card-accent) 65%, #000));
            box-shadow: 0 10px 16px -10px var(--card-accent);
        }

        .allocation-wrap .allocation-pagination button.active:hover {
            color: #fff;
        }

        .allocation-wrap .allocation-pagination button:focus-visible {
            outline: 2px solid var(--card-accent);
            outline-offset: 2px;
        }

        /* selected chips (styles kept for markup the page may add later) */
        .alloc-chip-row {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            padding: 6px 22px 18px;
        }

        .alloc-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            max-width: 220px;
            padding: 5px 8px 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
            color: var(--card-accent-t);
            background: color-mix(in srgb, var(--card-accent) 13%, var(--al-card));
        }

        .alloc-chip span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .alloc-chip .chip-remove {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            cursor: pointer;
            background: color-mix(in srgb, var(--card-accent) 22%, transparent);
            transition: .2s;
        }

        .alloc-chip .chip-remove:hover {
            color: #fff;
            background: var(--card-accent);
        }

        /* ---------- footer actions ---------- */
        .alloc-actions {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            padding: 16px 22px;
            background: var(--al-card);
            border: 1px solid var(--al-border);
            border-radius: 20px;
            box-shadow: var(--al-shadow);
        }

        .allocation-wrap .alloc-submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            padding: 12px 30px;
            border: 0;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, #2b2ad6, #3F3EED 60%, #6b6bff);
            box-shadow: 0 16px 26px -14px rgba(63, 62, 237, .8);
            transition: transform .2s, box-shadow .2s, filter .2s, opacity .2s;
        }

        .alloc-submit-btn i {
            font-size: 13px;
            transition: transform .2s;
        }

        .allocation-wrap .alloc-submit-btn:hover:not(:disabled) {
            color: #fff;
            transform: translateY(-2px);
            filter: brightness(1.07);
            box-shadow: 0 20px 30px -14px rgba(63, 62, 237, .9);
        }

        .alloc-submit-btn:hover:not(:disabled) i {
            transform: translate(2px, -2px) rotate(8deg);
        }

        .allocation-wrap .alloc-submit-btn:disabled {
            opacity: .5;
            cursor: not-allowed;
            box-shadow: none;
            filter: grayscale(.35);
        }

        .allocation-wrap .alloc-submit-btn:focus-visible {
            outline: 2px solid var(--al-link);
            outline-offset: 3px;
        }

        .alloc-actions-hint {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--al-body);
        }

        .alloc-actions-hint i {
            color: var(--op-primary);
        }

        html[data-theme="dark"] .alloc-actions-hint i,
        [data-theme-version="dark"] .alloc-actions-hint i {
            color: #9a9aff;
        }

        .alloc-actions:has(#submitBtn:not(:disabled)) .alloc-actions-hint {
            display: none;
        }

        /* ---------- responsive ---------- */
        @media (min-width: 901px) {
            .allocation-card .card-header-custom {
                min-height: 94px;
            }
        }

        @media (max-width: 900px) {
            #pickerRow {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 640px) {
            .allocation-wrap {
                padding: 3rem 14px 14px;
            }

            .allocation-wrap .alloc-hero {
                padding: 22px 20px;
                border-radius: 18px;
            }

            .alloc-hero-l {
                gap: 14px;
            }

            .alloc-hero-ic {
                width: 48px;
                height: 48px;
                border-radius: 15px;
                font-size: 20px;
            }

            .allocation-wrap .alloc-hero h4 {
                font-size: 20px;
            }

            .alloc-hero-dot {
                display: none;
            }

            .allocation-wrap .al-panel {
                padding: 16px;
            }

            .al-field {
                flex-basis: 100%;
                max-width: none;
            }

            .allocation-card .card-header-custom {
                padding: 18px 16px 14px;
            }

            .allocation-search-wrap,
            .allocation-list {
                margin-left: 16px;
                margin-right: 16px;
            }

            .allocation-pagination {
                padding: 12px 16px 18px;
            }

            .alloc-actions {
                padding: 14px 16px;
            }

            .allocation-wrap .alloc-submit-btn {
                width: 100%;
                justify-content: center;
            }

            .al-hint {
                top: 110px;
                transform: translateX(-50%);
                border-radius: 18px;
                padding: 12px 16px;
                font-size: 12.5px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .alloc-anim,
            .alloc-hero-dot,
            .alloc-hero-ic i {
                animation: none !important;
            }

            .allocation-card,
            .alloc-submit-btn,
            .alloc-submit-btn i,
            .allocation-search {
                transition: none;
            }

            .alloc-submit-btn:hover:not(:disabled) {
                transform: none;
            }
        }
    </style>

    <div class="allocation-wrap" style="margin-left: 250px; margin-top: 50px;">

        <div class="alloc-hero alloc-anim" style="--d: 0;">
            <span class="alloc-hero-dot alloc-hero-dot--a"></span>
            <span class="alloc-hero-dot alloc-hero-dot--b"></span>
            <div class="alloc-hero-l">
                <div class="alloc-hero-ic" aria-hidden="true"><i class="fa-solid fa-share-nodes"></i></div>
                <div>
                    <span class="alloc-hero-badge"><i class="fa-solid fa-bolt"></i> Allocation</span>
                    <h4>Allocate Data to Partner</h4>
                    <p>Choose a partner, select positions, then allocate the matched candidates.</p>
                </div>
            </div>
            <ol class="alloc-steps">
                <li><b>1</b> Partner</li>
                <li><b>2</b> Positions</li>
                <li><b>3</b> Candidates</li>
                <li><b>4</b> Allocate</li>
            </ol>
        </div>

        <form id="allocateForm" action="{{ route('franchise.allocate.store') }}" method="POST">
            @csrf

            <div class="al-panel alloc-anim" style="--d: 1;">
                <div class="al-panel-hd">
                    <span class="al-step-ic" aria-hidden="true"><i class="fa-solid fa-user-tie"></i></span>
                    <div>
                        <h5>Select partner</h5>
                        <p>The selected partner receives everything you pick below.</p>
                    </div>
                </div>
                <div class="al-field form-group">
                    <div class="al-field-top">
                        <label for="partnerSelect">Partners</label>
                        <div class="al-field-tools">
                            <button type="button" id="partnerSelectAll">Select all</button>
                            <button type="button" id="partnerClearAll">Clear</button>
                        </div>
                    </div>
                    <select name="user_id[]" id="partnerSelect" class="form-control select2-multi" multiple required>
                        @foreach ($partners as $partner)
                            <option value="{{ $partner->id }}"
                                {{ is_array(old('user_id')) && in_array($partner->id, old('user_id')) ? 'selected' : '' }}>
                                {{ $partner->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="pickerRow">
                <div class="al-hint" aria-hidden="true"><i class="fa-solid fa-lock"></i><span>Select a partner above to load
                        their available candidates &amp; positions</span></div>

                <div class="al-col alloc-anim" style="--d: 2;">
                    <div class="allocation-card is-positions">
                        <div class="card-header-custom">
                            <h6><i class="fa-solid fa-briefcase"></i> Positions</h6>
                            <span class="count-badge"><span id="positionCount">0</span> selected</span>
                        </div>
                        <div class="allocation-search-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" class="allocation-search" id="positionSearch"
                                placeholder="Search positions...">
                        </div>
                        <div class="allocation-list">
                            <table>
                                <thead>
                                    <tr>
                                        <th width="36"><input type="checkbox" id="positionSelectAll"></th>
                                        <th width="70">ID</th>
                                        <th>Name</th>
                                    </tr>
                                </thead>
                                <tbody id="positionTableBody"></tbody>
                            </table>
                        </div>
                        <div class="allocation-pagination" id="positionPagination"></div>
                    </div>
                    <div id="positionHiddenInputs"></div>
                </div>

                <div class="al-col alloc-anim" style="--d: 3;">
                    <div class="allocation-card is-candidates" id="candidateCard">
                        <div class="card-header-custom">
                            <h6><i class="fa-solid fa-user-check"></i> Candidates <small>(matched to selected position
                                    skills)</small></h6>
                            <span class="count-badge"><span id="candidateCount">0</span> selected</span>
                        </div>
                        <div class="allocation-search-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" class="allocation-search" id="candidateSearch"
                                placeholder="Search candidates...">
                        </div>
                        <div class="allocation-list">
                            <table>
                                <thead>
                                    <tr>
                                        <th width="36"><input type="checkbox" id="candidateSelectAll"></th>
                                        <th width="70">ID</th>
                                        <th>Name</th>
                                    </tr>
                                </thead>
                                <tbody id="candidateTableBody"></tbody>
                            </table>
                        </div>
                        <div class="allocation-pagination" id="candidatePagination"></div>
                    </div>
                    <div id="candidateHiddenInputs"></div>
                </div>
            </div>

            <div class="alloc-actions alloc-anim" style="--d: 4;">
                <button type="submit" class="alloc-submit-btn" id="submitBtn" disabled><i
                        class="fa-solid fa-paper-plane"></i><span>Allocate</span></button>
                <span class="alloc-actions-hint"><i class="fa-regular fa-circle-question"></i> Select at least one
                    position or candidate to enable Allocate.</span>
            </div>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
    <script>
        $(function() {
            $('#partnerSelect').select2({
                placeholder: 'Select one or more partners...',
                allowClear: true,
                closeOnSelect: false,
                width: '100%'
            });

            $('#partnerSelectAll').on('click', function() {
                $('#partnerSelect > option').prop('selected', true);
                $('#partnerSelect').trigger('change');
            });
            $('#partnerClearAll').on('click', function() {
                $('#partnerSelect').val(null).trigger('change');
            });
            $('#pickerRow').addClass('disabled-overlay');

            let selected = {
                candidate: {},
                position: {}
            };

            function loadItems(type, page, search) {
                const userId = $('#partnerSelect').val() || [];
                if (!userId.length) return;
                const positionIds = Object.keys(selected.position);
                if (type === 'candidate' && positionIds.length === 0) {
                    $('#candidateSelectAll').prop('checked', false);
                    $('#candidateTableBody').html(
                        '<tr><td colspan="3" class="allocation-empty">Select position before and  wait ...</td></tr>'
                    );
                    $('#candidatePagination').empty();
                    return;
                }

                $('#' + type + 'SelectAll').prop('checked', false);
                const body = $('#' + type + 'TableBody');
                body.html('<tr><td colspan="3" class="allocation-empty">Loading...</td></tr>');
                const url = type === 'candidate' ?
                    '{{ route('franchise.available-candidates') }}' :
                    '{{ route('franchise.available-positions') }}';
                const params = {
                    user_id: userId,
                    search: search || '',
                    page: page || 1
                };
                if (type === 'candidate') {
                    params.position_ids = positionIds;
                }

                $.get(url, params)
                    .done(function(res) {
                        body.empty();
                        if (!res.data || !res.data.length) {
                            body.append(
                                '<tr><td colspan="3" class="allocation-empty">No records found</td></tr>');
                            return;
                        }
                        res.data.forEach(function(item) {
                            const label = type === 'candidate' ? item.name : item.position_name;
                            const boxChecked = selected[type][item.id] ? 'checked' : '';
                            body.append(
                                `<tr>
                        <td><input type="checkbox" class="${type}-check" data-id="${item.id}" data-label="${label}" ${boxChecked}></td>
                        <td>${item.id}</td>
                        <td>${label}</td>
                    </tr>`
                            );
                        });
                        const pag = $('#' + type + 'Pagination').empty();

                        let current = res.current_page;
                        let last = res.last_page;

                        let start = Math.max(1, current - 1);
                        let end = Math.min(last, current + 1);

                        if (current == 1) {
                            end = Math.min(last, 3);
                        }

                        if (current == last) {
                            start = Math.max(1, last - 2);
                        }

                        if (current > 1) {
                            pag.append(`
        <button type="button"
            class="page-btn"
            data-type="${type}"
            data-page="${current - 1}"
            data-search="${search || ''}">
            Prev
        </button>
    `);
                        }

                        for (let p = start; p <= end; p++) {
                            pag.append(`
        <button type="button"
            class="${p === current ? 'active' : ''} page-btn"
            data-type="${type}"
            data-page="${p}"
            data-search="${search || ''}">
            ${p}
        </button>
    `);
                        }

                        if (current < last) {
                            pag.append(`
        <button type="button"
            class="page-btn"
            data-type="${type}"
            data-page="${current + 1}"
            data-search="${search || ''}">
            Next
        </button>
    `);
                        }
                    })
                    .fail(function(xhr) {
                        body.html('<tr><td colspan="3" class="allocation-empty" style="color:#dc3545;">Error ' +
                            xhr.status + ': ' + (xhr.statusText || 'failed to load') + '</td></tr>');
                        console.error(type + ' load failed:', xhr.status, xhr.responseText);
                    });
            }

            $(document).on('click', '.page-btn', function() {
                loadItems($(this).data('type'), $(this).data('page'), $(this).data('search'));
            });

            $(document).on('change', '#candidateSelectAll', function() {
                $('.candidate-check').prop('checked', this.checked).trigger('change');
            });
            $(document).on('change', '#positionSelectAll', function() {
                $('.position-check').prop('checked', this.checked).trigger('change');
            });

            $(document).on('change', '.candidate-check, .position-check', function() {
                const type = $(this).hasClass('candidate-check') ? 'candidate' : 'position';
                const id = $(this).data('id'),
                    label = $(this).data('label');
                if (this.checked) selected[type][id] = label;
                else delete selected[type][id];
                updateSummary(type);

                // position selection changed -> candidate matches change, reload them
                if (type === 'position') {
                    loadItems('candidate', 1, $('#candidateSearch').val());
                }
            });

            function updateSummary(type) {
                const count = Object.keys(selected[type]).length;
                $('#' + type + 'Count').text(count);

                const container = $('#' + type + 'HiddenInputs').empty();
                Object.keys(selected[type]).forEach(function(id) {
                    container.append(`<input type="hidden" name="${type}_ids[]" value="${id}">`);
                });

                const totalSelected = Object.keys(selected.candidate).length + Object.keys(selected.position)
                    .length;
                $('#submitBtn').prop('disabled', totalSelected === 0);
            }

            function debounce(fn, delay) {
                let timer;
                return function(...args) {
                    clearTimeout(timer);
                    timer = setTimeout(() => fn.apply(this, args), delay);
                };
            }

            $('#candidateSearch').on('keyup', debounce(function() {
                loadItems('candidate', 1, $(this).val());
            }, 400));
            $('#positionSearch').on('keyup', debounce(function() {
                loadItems('position', 1, $(this).val());
            }, 400));

            $('#partnerSelect').on('change', function() {
                selected = {
                    candidate: {},
                    position: {}
                };
                updateSummary('candidate');
                updateSummary('position');

                if (($(this).val() || []).length) {
                    $('#pickerRow').removeClass('disabled-overlay');
                    loadItems('position', 1, '');
                    loadItems('candidate', 1, ''); // no position selected yet -> shows placeholder
                } else {
                    $('#pickerRow').addClass('disabled-overlay');
                    $('#candidateTableBody, #positionTableBody').empty();
                    $('#candidatePagination, #positionPagination').empty();
                }
            });
        });
    </script>
@endsection
