@extends('partner_master.master')
@section('Title', 'Add Updates')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@500;600&display=swap">

    <style>
        /* ============================================================
           ADD / EDIT SOFTWARE UPDATE  —  op- design system (light + dark)
           Dark mode follows html[data-theme="dark"] (same as the rest of the portal)
        ============================================================ */

        /* ---- layout integration with the master template (unchanged from the old page) ---- */
        [data-sidebar-position="fixed"][data-layout="vertical"] .menu-toggle .deznav {
            box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
        }

        .content-body {
            margin-right: 20px;
            min-height: max-content !important;
        }

        [data-sidebar-style="full"][data-layout="vertical"] .menu-toggle .content-body {
            margin-left: 7rem;
        }

        [data-header-position="fixed"] .content-body {
            margin-top: 4.5rem;
            padding-top: 0;
        }

        /* ---- tokens ---- */
        .uf-root {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #1f9e86;
            --op-amber: #F6A609;
            --op-success: #2faa57;
            --op-danger: #FF4C61;
            --uf-bg: #f4f5fb;
            --uf-card: #ffffff;
            --uf-card-2: #f6f7fd;
            --uf-input: #ffffff;
            --uf-head: #1c1f2e;
            --uf-text: #2b2e3f;
            --uf-body: #6a7180;
            --uf-border: #e4e6f3;
            --uf-link: #3F3EED;
            --uf-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
            --uf-shadow-lg: 0 1px 2px rgba(20, 25, 50, .05), 0 30px 60px -30px rgba(40, 45, 120, .45);
            --uf-sticky: 5.25rem;
            background-color: var(--uf-bg);
            color: var(--uf-body);
            color-scheme: light;
        }

        html[data-theme="dark"] .uf-root,
        [data-theme-version="dark"] .uf-root {
            --uf-bg: #0d111a;
            --uf-card: #151A24;
            --uf-card-2: #1b2230;
            --uf-input: #10151f;
            --uf-head: #e8edf7;
            --uf-text: #e8edf7;
            --uf-body: #9aa6bb;
            --uf-border: #262c3c;
            --uf-link: #9a9aff;
            --uf-shadow: 0 1px 2px rgba(0, 0, 0, .3), 0 18px 40px -28px rgba(0, 0, 0, .8);
            --uf-shadow-lg: 0 1px 2px rgba(0, 0, 0, .4), 0 30px 60px -30px rgba(0, 0, 0, .9);
            color-scheme: dark;
        }

        .uf-root,
        .uf-root p,
        .uf-root span,
        .uf-root label,
        .uf-root small,
        .uf-root a,
        .uf-root button,
        .uf-root input,
        .uf-root select,
        .uf-root li,
        .uf-root td,
        .uf-root th {
            font-family: "Poppins", sans-serif;
        }

        .uf-root h1,
        .uf-root h2,
        .uf-root h3,
        .uf-root h4,
        .uf-root h5,
        .uf-root b,
        .uf-root strong {
            font-family: "Space Grotesk", sans-serif;
            letter-spacing: -.2px;
        }

        .uf-wrap {
            max-width: 1360px;
            margin: 0 auto;
            padding: 22px clamp(14px, 2.2vw, 40px) 46px;
        }

        .uf-root [hidden] {
            display: none !important;
        }

        @keyframes ufFade {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .uf-anim {
            opacity: 0;
            animation: ufFade .5s cubic-bezier(.2, .7, .3, 1) forwards;
        }

        @keyframes ufDotFloat {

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

        @keyframes ufShimmer {
            0% {
                background-position: -120% 0;
            }

            100% {
                background-position: 220% 0;
            }
        }

        @keyframes ufSpin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes ufPop {
            from {
                opacity: 0;
                transform: translateY(14px) scale(.98);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        /* ---------- hero ---------- */
        .uf-hero {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 28px 34px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .65);
        }

        .uf-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .55;
            mix-blend-mode: overlay;
        }

        .uf-hero-dot {
            position: absolute;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #fff;
            z-index: 2;
            animation: ufDotFloat 3s ease-in-out infinite;
        }

        .uf-hero-inner {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .uf-hero-ic {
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

        .uf-hero h2 {
            color: #fff;
            margin: 0;
            font-size: 25px;
            font-weight: 700;
        }

        .uf-hero p {
            color: rgba(255, 255, 255, .88);
            margin: 4px 0 0;
            font-size: 13px;
        }

        .uf-hero-stats {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .uf-stat {
            min-width: 112px;
            padding: 11px 18px;
            border-radius: 16px;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .26);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        .uf-stat b {
            display: block;
            color: #fff;
            font-size: 21px;
            line-height: 1.1;
            font-family: "JetBrains Mono", monospace;
            font-weight: 600;
            letter-spacing: -.5px;
        }

        .uf-stat span {
            display: block;
            margin-top: 3px;
            color: rgba(255, 255, 255, .82);
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .uf-stat--hl {
            background: #fff;
            border-color: #fff;
            box-shadow: 0 14px 26px -12px rgba(0, 0, 0, .45);
        }

        .uf-stat--hl b {
            color: var(--op-primary);
        }

        .uf-stat--hl span {
            color: #6a7180;
        }

        /* ---------- layout ---------- */
        .uf-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 390px;
            gap: 24px;
            align-items: start;
        }

        .uf-aside {
            position: sticky;
            top: var(--uf-sticky);
            display: flex;
            flex-direction: column;
            gap: 16px;
            z-index: 5;
        }

        .uf-panel {
            background: var(--uf-card);
            border: 1px solid var(--uf-border);
            border-radius: 18px;
            box-shadow: var(--uf-shadow);
            padding: 18px;
        }

        .uf-panel-hd {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0 0 14px;
            font-size: 12px;
            font-weight: 700;
            color: var(--uf-head);
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .uf-panel-hd i {
            color: var(--op-primary);
        }

        .uf-panel-hd .uf-pill {
            margin-left: auto;
            text-transform: none;
            letter-spacing: 0;
            font-family: "Poppins", sans-serif;
        }

        html[data-theme="dark"] .uf-panel-hd i,
        [data-theme-version="dark"] .uf-panel-hd i {
            color: #9a9aff;
        }

        .uf-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 11px;
            border-radius: 999px;
            background: var(--uf-card-2);
            border: 1px solid var(--uf-border);
            color: var(--uf-body);
            font-size: 10.5px;
            font-weight: 600;
        }

        /* ---------- composer card ---------- */
        .uf-card {
            position: relative;
            background: var(--uf-card);
            border: 1px solid var(--uf-border);
            border-radius: 20px;
            box-shadow: var(--uf-shadow);
        }

        .uf-card::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 4px;
            border-radius: 20px 20px 0 0;
            background: linear-gradient(90deg, var(--op-primary), var(--op-teal), var(--op-amber));
        }

        .uf-sec {
            padding: 24px 28px;
            border-bottom: 1px dashed var(--uf-border);
        }

        .uf-sec:first-of-type {
            padding-top: 28px;
        }

        .uf-sec-hd {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 18px;
        }

        .uf-step {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            font: 600 13px "JetBrains Mono", monospace;
            box-shadow: 0 10px 18px -10px rgba(63, 62, 237, .9);
        }

        .uf-sec-hd h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--uf-head);
        }

        .uf-sec-hd p {
            margin: 2px 0 0;
            font-size: 12px;
            color: var(--uf-body);
        }

        .uf-grid {
            display: grid;
            gap: 16px;
        }

        .uf-grid--title {
            grid-template-columns: minmax(0, 1fr) 230px;
        }

        .uf-grid--2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .uf-field {
            position: relative;
            min-width: 0;
        }

        .uf-field+.uf-field.is-stacked,
        .uf-stack>*+* {
            margin-top: 18px;
        }

        .uf-banner {
            margin: 22px 28px 0;
            padding: 12px 16px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--op-danger);
            background: color-mix(in srgb, var(--op-danger) 10%, var(--uf-card));
            border: 1px solid color-mix(in srgb, var(--op-danger) 32%, transparent);
        }

        .uf-banner i {
            font-size: 15px;
        }

        .uf-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 7px;
            padding: 0;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--uf-head);
        }

        .uf-label>i {
            color: var(--op-primary);
            font-size: 12px;
        }

        html[data-theme="dark"] .uf-label>i,
        [data-theme-version="dark"] .uf-label>i {
            color: #9a9aff;
        }

        .uf-label .opt {
            margin-left: auto;
            padding: 2px 9px;
            border-radius: 999px;
            background: var(--uf-card-2);
            border: 1px solid var(--uf-border);
            color: var(--uf-body);
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .uf-input {
            display: block;
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid var(--uf-border);
            border-radius: 12px;
            background: var(--uf-input);
            color: var(--uf-text);
            font-size: 13.5px;
            font-weight: 400;
            outline: none;
            box-shadow: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .uf-input::placeholder {
            color: var(--uf-body);
            opacity: .7;
        }

        .uf-input:focus {
            border-color: var(--op-primary);
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .15);
        }

        .uf-input.is-invalid {
            border-color: var(--op-danger) !important;
            box-shadow: 0 0 0 3px rgba(255, 76, 97, .12);
        }

        .uf-input[readonly],
        .uf-input:disabled {
            background: var(--uf-card-2);
            color: var(--uf-body);
            cursor: not-allowed;
        }

        .uf-input[type="date"] {
            padding-right: 12px;
        }

        .uf-icoin {
            position: relative;
        }

        .uf-icoin>.lead {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--uf-body);
            font-size: 13px;
            pointer-events: none;
            z-index: 1;
        }

        .uf-icoin .uf-input {
            padding-left: 40px;
        }

        .uf-lockchip {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--uf-card);
            border: 1px solid var(--uf-border);
            color: var(--uf-body);
            font-size: 10px;
            font-weight: 600;
            pointer-events: none;
        }

        .uf-hint {
            margin: 7px 2px 0;
            font-size: 11.5px;
            color: var(--uf-body);
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .uf-err {
            display: flex !important;
            align-items: center;
            gap: 7px;
            margin: 7px 2px 0 !important;
            font-size: 12px;
            font-weight: 500;
            color: var(--op-danger) !important;
        }

        /* ---------- rich-text editor (Quill, themed) ---------- */
        .uf-editor {
            background: var(--uf-input);
        }

        .uf-root .ql-toolbar.ql-snow {
            border: 1px solid var(--uf-border);
            border-radius: 12px 12px 0 0;
            background: var(--uf-card-2);
            padding: 8px 10px;
            font-family: "Poppins", sans-serif;
        }

        .uf-root .ql-container.ql-snow {
            border: 1px solid var(--uf-border);
            border-top: 0;
            border-radius: 0 0 12px 12px;
            background: var(--uf-input);
            font-family: "Poppins", sans-serif;
            font-size: 13.5px;
        }

        .uf-root .ql-editor {
            min-height: 150px;
            padding: 14px 16px;
            color: var(--uf-text);
            line-height: 1.7;
        }

        .uf-root .ql-editor.ql-blank::before {
            color: var(--uf-body);
            opacity: .65;
            font-style: normal;
            left: 16px;
            right: 16px;
        }

        .uf-root .ql-editor a {
            color: var(--uf-link);
        }

        .uf-root .ql-snow .ql-stroke {
            stroke: var(--uf-body);
        }

        .uf-root .ql-snow .ql-fill,
        .uf-root .ql-snow .ql-stroke.ql-fill {
            fill: var(--uf-body);
        }

        .uf-root .ql-snow .ql-picker {
            color: var(--uf-body);
        }

        .uf-root .ql-snow .ql-picker-options {
            background: var(--uf-card);
            border: 1px solid var(--uf-border) !important;
            border-radius: 10px;
            box-shadow: var(--uf-shadow-lg);
            color: var(--uf-text);
        }

        .uf-root .ql-snow .ql-picker-item:hover,
        .uf-root .ql-snow .ql-picker-label:hover {
            color: var(--op-primary);
        }

        .uf-root .ql-snow.ql-toolbar button:hover .ql-stroke,
        .uf-root .ql-snow.ql-toolbar button.ql-active .ql-stroke,
        .uf-root .ql-snow.ql-toolbar .ql-picker-label:hover .ql-stroke,
        .uf-root .ql-snow.ql-toolbar .ql-picker-label.ql-active .ql-stroke {
            stroke: var(--op-primary);
        }

        .uf-root .ql-snow.ql-toolbar button:hover .ql-fill,
        .uf-root .ql-snow.ql-toolbar button.ql-active .ql-fill {
            fill: var(--op-primary);
        }

        .uf-root .ql-snow .ql-tooltip {
            background: var(--uf-card);
            color: var(--uf-text);
            border: 1px solid var(--uf-border);
            border-radius: 12px;
            box-shadow: var(--uf-shadow-lg);
        }

        .uf-root .ql-snow .ql-tooltip input[type=text] {
            background: var(--uf-input);
            color: var(--uf-text);
            border: 1px solid var(--uf-border);
            border-radius: 8px;
        }

        .uf-root .ql-snow .ql-tooltip a.ql-action::after,
        .uf-root .ql-snow .ql-tooltip a.ql-remove::before {
            color: var(--uf-link);
        }

        html[data-theme="dark"] .uf-root .ql-snow .ql-stroke,
        [data-theme-version="dark"] .uf-root .ql-snow .ql-stroke {
            stroke: #aeb8cd;
        }

        html[data-theme="dark"] .uf-root .ql-snow .ql-fill,
        [data-theme-version="dark"] .uf-root .ql-snow .ql-fill {
            fill: #aeb8cd;
        }

        .uf-editor-wrap:focus-within .ql-toolbar.ql-snow,
        .uf-editor-wrap:focus-within .ql-container.ql-snow {
            border-color: color-mix(in srgb, var(--op-primary) 60%, var(--uf-border));
        }

        /* ---------- tag picker (proxy for the real <select>) ---------- */
        .uf-tagpick {
            display: none;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .uf-root.has-js .uf-tagpick {
            display: grid;
        }

        .uf-root.has-js .uf-select-native {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .uf-select-native {
            display: block;
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid var(--uf-border);
            border-radius: 12px;
            background: var(--uf-input);
            color: var(--uf-text);
            font-size: 13.5px;
        }

        .uf-select-native option {
            background: var(--uf-card);
        }

        .uf-tagopt {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 10px 12px;
            border: 1px solid var(--uf-border);
            border-radius: 14px;
            background: var(--uf-card);
            color: var(--uf-text);
            font-size: 12.5px;
            font-weight: 600;
            text-align: left;
            cursor: pointer;
            transition: border-color .2s, background .2s, transform .2s, box-shadow .2s;
        }

        .uf-tagopt .ico {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: var(--tc);
            background: color-mix(in srgb, var(--tc) 13%, var(--uf-card));
        }

        html[data-theme="dark"] .uf-tagopt .ico,
        [data-theme-version="dark"] .uf-tagopt .ico {
            color: color-mix(in srgb, var(--tc) 55%, #fff);
        }

        .uf-tagopt .nm {
            flex: 1;
            min-width: 0;
            line-height: 1.25;
        }

        .uf-tagopt:hover {
            transform: translateY(-1px);
            border-color: color-mix(in srgb, var(--tc) 45%, var(--uf-border));
        }

        .uf-tagopt:focus-visible {
            outline: 2px solid var(--op-primary);
            outline-offset: 2px;
        }

        .uf-tagopt.is-on {
            border-color: var(--tc);
            background: color-mix(in srgb, var(--tc) 10%, var(--uf-card));
            box-shadow: 0 12px 22px -16px var(--tc);
            color: var(--uf-head);
        }

        .uf-tagopt.is-on::after {
            content: "\f00c";
            font-family: "Font Awesome 7 Free", "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            top: -7px;
            right: -7px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            color: #fff;
            background: var(--tc);
            box-shadow: 0 0 0 3px var(--uf-card);
        }

        /* ---------- link field ---------- */
        .uf-linkrow {
            display: flex;
            gap: 10px;
            align-items: stretch;
        }

        .uf-linkrow .uf-icoin {
            flex: 1;
            min-width: 0;
        }

        .uf-btn-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 46px;
            padding: 0 16px;
            border-radius: 12px;
            border: 1px solid var(--uf-border);
            background: var(--uf-card-2);
            color: var(--uf-text);
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: border-color .2s, color .2s, background .2s;
        }

        .uf-btn-ghost:hover {
            border-color: var(--op-primary);
            color: var(--op-primary);
            text-decoration: none;
        }

        html[data-theme="dark"] .uf-btn-ghost:hover,
        [data-theme-version="dark"] .uf-btn-ghost:hover {
            color: #9a9aff;
            border-color: #9a9aff;
        }

        .uf-btn-ghost.is-disabled {
            opacity: .45;
            pointer-events: none;
        }

        .uf-linkstat {
            margin: 8px 2px 0;
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11.5px;
            font-weight: 500;
            color: var(--uf-body);
            min-height: 18px;
        }

        .uf-linkstat.ok {
            color: var(--op-success);
        }

        .uf-linkstat.bad {
            color: var(--op-danger);
        }

        /* ---------- image upload ---------- */
        .uf-drop {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            margin: 0;
            padding: 22px 16px;
            text-align: center;
            cursor: pointer;
            border: 1.5px dashed color-mix(in srgb, var(--op-primary) 45%, var(--uf-border));
            border-radius: 16px;
            background: color-mix(in srgb, var(--op-primary) 5%, var(--uf-card-2));
            transition: border-color .2s, background .2s, transform .2s;
        }

        .uf-drop:hover,
        .uf-drop:focus-within {
            border-color: var(--op-primary);
            background: color-mix(in srgb, var(--op-primary) 9%, var(--uf-card-2));
        }

        .uf-drop .ic {
            width: 48px;
            height: 48px;
            margin-bottom: 4px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            box-shadow: 0 14px 24px -14px rgba(63, 62, 237, .95);
        }

        .uf-drop b {
            font-size: 13.5px;
            color: var(--uf-head);
        }

        .uf-drop span {
            font-size: 11.5px;
            color: var(--uf-body);
        }

        .uf-drop input[type="file"] {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            font-size: 0;
        }

        .uf-filesum {
            margin: 10px 2px 0;
            font-size: 11.5px;
            font-weight: 500;
            color: var(--uf-body);
        }

        .uf-previews {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 12px;
        }

        .uf-previews:empty {
            display: none;
        }

        .uf-previews .preview-box {
            position: relative;
            width: 100px;
            height: 100px;
            animation: ufPop .3s ease both;
        }

        .uf-previews .preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--uf-border);
            display: block;
            background: var(--uf-card-2);
            box-shadow: 0 10px 18px -12px rgba(20, 25, 50, .6);
        }

        .uf-previews .remove-one {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 24px;
            height: 24px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--op-danger);
            color: #fff;
            font-size: 11px;
            box-shadow: 0 0 0 3px var(--uf-card);
            cursor: pointer;
        }

        .uf-previews .remove-one:hover {
            filter: brightness(1.08);
        }

        /* ---------- submit ---------- */
        .uf-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 18px 28px;
            background: var(--uf-card-2);
            border-radius: 0 0 20px 20px;
        }

        .uf-foot p {
            margin: 0;
            font-size: 12px;
            color: var(--uf-body);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .uf-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            height: 48px;
            padding: 0 28px;
            border: 0;
            border-radius: 14px;
            color: #fff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            box-shadow: 0 16px 28px -14px rgba(63, 62, 237, .95);
            transition: transform .2s, box-shadow .2s, filter .2s;
        }

        .uf-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 20px 32px -14px rgba(63, 62, 237, 1);
            filter: brightness(1.04);
        }

        .uf-btn:disabled {
            cursor: progress;
            opacity: .85;
            transform: none;
        }

        .uf-btn.is-loading i {
            display: none;
        }

        .uf-btn.is-loading::before {
            content: "";
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, .4);
            border-top-color: #fff;
            animation: ufSpin .7s linear infinite;
        }

        .uf-btn-light {
            background: var(--uf-card-2);
            color: var(--uf-text);
            border: 1px solid var(--uf-border);
            box-shadow: none;
        }

        .uf-btn-light:hover {
            box-shadow: none;
            border-color: var(--op-primary);
            filter: none;
        }

        /* ---------- live preview card ---------- */
        .uf-pv {
            --tc: #6c757d;
            position: relative;
            background: var(--uf-card);
            border: 1px solid var(--uf-border);
            border-left: 4px solid var(--tc);
            border-radius: 18px;
            padding: 16px 18px 16px 16px;
            box-shadow: 0 0 0 1px color-mix(in srgb, var(--tc) 24%, transparent), 0 22px 40px -28px color-mix(in srgb, var(--tc) 70%, transparent);
        }

        .uf-pv-hd {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .uf-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            color: var(--tc);
            background: color-mix(in srgb, var(--tc) 12%, var(--uf-card));
            border: 1px solid color-mix(in srgb, var(--tc) 30%, transparent);
            white-space: nowrap;
        }

        html[data-theme="dark"] .uf-tag,
        [data-theme-version="dark"] .uf-tag {
            color: color-mix(in srgb, var(--tc) 55%, #fff);
        }

        .uf-date {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 13px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            color: #fff;
            background: var(--tc);
            white-space: nowrap;
        }

        .uf-pv-title {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
            color: var(--uf-head);
            overflow-wrap: anywhere;
        }

        .uf-pv .is-ph {
            color: var(--uf-body);
            opacity: .7;
            font-weight: 500;
        }

        .uf-new {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font: 700 10px "Poppins", sans-serif;
            letter-spacing: .6px;
            color: #fff;
            background: linear-gradient(110deg, #ff7a18 0%, #ff4c61 45%, #ff7a18 100%);
            background-size: 220% 100%;
            animation: ufShimmer 2.8s linear infinite;
            box-shadow: 0 8px 16px -8px rgba(255, 76, 97, .9);
        }

        .uf-new i {
            font-size: 9px;
        }

        .uf-pv-body {
            font-size: 13px;
            line-height: 1.7;
            color: var(--uf-text);
            overflow-wrap: anywhere;
            max-height: 210px;
            overflow: hidden;
            -webkit-mask-image: linear-gradient(#000 82%, transparent);
            mask-image: linear-gradient(#000 82%, transparent);
        }

        .uf-pv-body>*:first-child {
            margin-top: 0;
        }

        .uf-pv-body p {
            margin: 0 0 8px;
        }

        .uf-pv-body h1,
        .uf-pv-body h2,
        .uf-pv-body h3 {
            margin: 8px 0 5px;
            font-size: 14.5px;
            color: var(--uf-head);
        }

        .uf-pv-body ol,
        .uf-pv-body ul {
            margin: 4px 0 8px;
            padding-left: 20px;
        }

        .uf-pv-body li {
            margin-bottom: 4px;
        }

        .uf-pv-body li[data-list="bullet"] {
            list-style-type: disc;
        }

        .uf-pv-body li[data-list="ordered"] {
            list-style-type: decimal;
        }

        .uf-pv-body a {
            color: var(--uf-link);
            text-decoration: underline;
        }

        .uf-pv-body .ql-ui {
            display: none;
        }

        .uf-pv-thumbs {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        .uf-pv-thumbs:empty {
            display: none;
        }

        .uf-pv-thumbs img {
            width: 62px;
            height: 62px;
            object-fit: cover;
            border-radius: 11px;
            box-shadow: 0 8px 16px -10px rgba(20, 25, 50, .6);
        }

        .uf-pv-thumbs .more {
            width: 62px;
            height: 62px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--uf-card-2);
            border: 1px solid var(--uf-border);
            color: var(--uf-head);
            font: 700 14px "Space Grotesk", sans-serif;
        }

        .uf-pv-link {
            display: inline-flex;
            flex-wrap: nowrap;
            align-items: center;
            gap: 9px;
            max-width: 100%;
            margin-top: 14px;
            padding: 8px 15px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 12px 22px -12px rgba(63, 62, 237, .95);
        }

        .uf-pv-link:hover {
            color: #fff;
            text-decoration: none;
            filter: brightness(1.06);
        }

        .uf-pv-link span {
            white-space: nowrap;
        }

        .uf-pv-link em {
            font-style: normal;
            font-weight: 500;
            opacity: .85;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            min-width: 0;
            max-width: 150px;
        }

        .uf-pv-note {
            margin: 12px 2px 0;
            font-size: 11.5px;
            color: var(--uf-body);
            display: flex;
            gap: 7px;
            align-items: flex-start;
        }

        .uf-tips {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .uf-tips li {
            display: flex;
            gap: 11px;
            align-items: flex-start;
            font-size: 12.5px;
            line-height: 1.5;
            color: var(--uf-text);
        }

        .uf-tips li i {
            width: 26px;
            height: 26px;
            flex-shrink: 0;
            margin-top: 1px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: var(--op-teal);
            background: color-mix(in srgb, var(--op-teal) 13%, var(--uf-card));
        }

        /* ---------- existing updates ---------- */
        .uf-list {
            margin-top: 26px;
            padding: 0;
            overflow: hidden;
        }

        .uf-list-hd {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            padding: 20px 24px 14px;
        }

        .uf-list-hd h3 {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: var(--uf-head);
        }

        .uf-list-hd h3 .ic {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #fff;
            background: linear-gradient(135deg, var(--op-teal), #36c3a8);
            box-shadow: 0 12px 20px -12px rgba(31, 158, 134, .95);
        }

        .uf-search {
            position: relative;
            margin-left: auto;
            width: min(320px, 100%);
        }

        .uf-search>i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: var(--uf-body);
            pointer-events: none;
        }

        .uf-search input {
            width: 100%;
            height: 40px;
            border: 1px solid var(--uf-border);
            border-radius: 999px;
            padding: 0 14px 0 36px;
            font-size: 12.5px;
            background: var(--uf-card-2);
            color: var(--uf-text);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .uf-search input::placeholder {
            color: var(--uf-body);
            opacity: .8;
        }

        .uf-search input:focus {
            border-color: var(--op-primary);
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .14);
        }

        .uf-chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            padding: 0 24px 16px;
        }

        .uf-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px 6px 10px;
            border-radius: 999px;
            border: 1px solid var(--uf-border);
            background: var(--uf-card);
            color: var(--uf-text);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: border-color .2s, background .2s;
        }

        .uf-chip i {
            color: var(--tc, var(--op-primary));
            font-size: 11px;
        }

        html[data-theme="dark"] .uf-chip i,
        [data-theme-version="dark"] .uf-chip i {
            color: color-mix(in srgb, var(--tc, #6b6bff) 55%, #fff);
        }

        .uf-chip em {
            font-style: normal;
            min-width: 20px;
            padding: 1px 7px;
            border-radius: 999px;
            background: var(--uf-card-2);
            border: 1px solid var(--uf-border);
            font: 600 10.5px "JetBrains Mono", monospace;
            color: var(--uf-body);
            text-align: center;
        }

        .uf-chip:hover {
            background: var(--uf-card-2);
        }

        .uf-chip.is-active {
            border-color: color-mix(in srgb, var(--tc, var(--op-primary)) 55%, transparent);
            background: color-mix(in srgb, var(--tc, var(--op-primary)) 11%, var(--uf-card));
            color: var(--uf-head);
        }

        .uf-tablewrap {
            max-height: 580px;
            overflow: auto;
            border-top: 1px solid var(--uf-border);
        }

        .uf-table {
            width: 100%;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .uf-table th {
            position: sticky;
            top: 0;
            z-index: 3;
            padding: 12px 18px;
            background: var(--uf-card-2);
            border-bottom: 1px solid var(--uf-border);
            color: var(--uf-body);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            text-align: left;
            white-space: nowrap;
        }

        .uf-table td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--uf-border);
            vertical-align: middle;
            color: var(--uf-text);
            font-size: 13px;
            background: var(--uf-card);
        }

        .uf-table tbody tr {
            transition: background .15s;
        }

        .uf-table tbody tr:hover td {
            background: var(--uf-card-2);
        }

        .uf-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .uf-table .cell-title {
            font-weight: 600;
            color: var(--uf-head);
            min-width: 220px;
            overflow-wrap: anywhere;
        }

        .uf-table .cell-date {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            color: var(--uf-body);
        }

        .uf-table .cell-date i {
            margin-right: 7px;
            font-size: 11px;
            opacity: .8;
        }

        .uf-rowlink {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            max-width: 100%;
            margin-top: 6px;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            color: var(--uf-link);
            background: color-mix(in srgb, var(--op-primary) 9%, var(--uf-card));
            border: 1px solid color-mix(in srgb, var(--op-primary) 22%, transparent);
            text-decoration: none;
        }

        .uf-rowlink:hover {
            text-decoration: none;
            border-color: var(--op-primary);
        }

        .uf-rowlink span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 220px;
        }

        .uf-table .table-img-container {
            display: flex;
            align-items: center;
            min-height: 46px;
        }

        .uf-table .table-img {
            position: static;
            width: 46px;
            height: 46px;
            object-fit: cover;
            border-radius: 11px;
            border: 2px solid var(--uf-card);
            margin-left: -16px;
            cursor: zoom-in;
            box-shadow: 0 8px 14px -8px rgba(20, 25, 50, .6);
            transition: transform .2s;
        }

        .uf-table .table-img:first-child {
            margin-left: 0;
        }

        .uf-table .table-img:hover {
            transform: translateY(-3px) scale(1.06);
            z-index: 2;
            position: relative;
        }

        .uf-table .table-img.is-extra {
            display: none;
        }

        .uf-table .uf-more {
            margin-left: -16px;
            width: 46px;
            height: 46px;
            border-radius: 11px;
            border: 2px solid var(--uf-card);
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--uf-card-2);
            color: var(--uf-head);
            font: 700 12px "Space Grotesk", sans-serif;
        }

        .uf-noimg {
            font-size: 12px;
            color: var(--uf-body);
            opacity: .7;
        }

        .uf-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .uf-act {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 34px;
            padding: 0 13px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: filter .2s, transform .2s;
            white-space: nowrap;
        }

        .uf-act:hover {
            transform: translateY(-1px);
            text-decoration: none;
            filter: brightness(1.05);
        }

        .uf-act--edit {
            color: #fff;
            background: linear-gradient(135deg, #2c8a55, #3aa86e);
            box-shadow: 0 10px 16px -10px rgba(47, 170, 87, .95);
        }

        .uf-act--edit:hover {
            color: #fff;
        }

        .uf-act--del {
            color: var(--op-danger);
            background: color-mix(in srgb, var(--op-danger) 9%, var(--uf-card));
            border-color: color-mix(in srgb, var(--op-danger) 32%, transparent);
        }

        .uf-act--del:hover {
            color: #fff;
            background: var(--op-danger);
        }

        .uf-emptyrow td {
            padding: 46px 20px;
            text-align: center;
            color: var(--uf-body);
            font-style: normal;
        }

        .uf-emptyrow td i {
            display: block;
            margin: 0 auto 10px;
            width: 56px;
            height: 56px;
            line-height: 56px;
            border-radius: 18px;
            font-size: 22px;
            color: var(--op-primary);
            background: color-mix(in srgb, var(--op-primary) 11%, var(--uf-card));
        }

        .uf-nomatch {
            padding: 40px 20px;
            text-align: center;
            color: var(--uf-body);
            font-size: 13px;
            border-top: 1px solid var(--uf-border);
        }

        .uf-nomatch b {
            display: block;
            margin-bottom: 4px;
            color: var(--uf-head);
            font-size: 15px;
        }

        /* ---------- edit modal ---------- */
        .update-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 24px;
            overflow-y: auto;
            overscroll-behavior: contain;
            background: rgb(6 9 18 / 62%);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            z-index: 99999998;
        }

        .update-modal-backdrop.open {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .update-modal {
            width: min(940px, 100%);
            margin: auto;
            background: var(--uf-card);
            color: var(--uf-body);
            border: 1px solid var(--uf-border);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0, 0, 0, .45);
            animation: ufPop .3s cubic-bezier(.2, .7, .3, 1) both;
        }

        .update-modal-header {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 24px;
            color: #fff;
            background: radial-gradient(120% 200% at 100% 0%, #5b5bff 0%, transparent 55%), linear-gradient(115deg, #2b2ad6, #3F3EED 70%);
        }

        .update-modal-header .ttl {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .update-modal-header .ic {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            background: rgba(255, 255, 255, .18);
            border: 1.5px solid rgba(255, 255, 255, .36);
        }

        .update-modal-header h5 {
            margin: 0;
            color: #fff;
            font-size: 17px;
            font-weight: 700;
        }

        .update-modal-header small {
            display: block;
            margin-top: 1px;
            color: rgba(255, 255, 255, .82);
            font-size: 11.5px;
        }

        .update-modal-close {
            width: 38px;
            height: 38px;
            padding: 0;
            border: 1px solid rgba(255, 255, 255, .3);
            border-radius: 50%;
            background: rgba(255, 255, 255, .14);
            color: #fff;
            font-size: 24px;
            line-height: 1;
            cursor: pointer;
            transition: background .2s;
        }

        .update-modal-close:hover {
            background: rgba(255, 255, 255, .28);
        }

        .update-modal-body {
            padding: 22px 28px 8px;
            max-height: 68vh;
            overflow-y: auto;
        }

        .update-modal-body .uf-field {
            margin-bottom: 18px;
        }

        .update-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 14px 28px 20px;
            border-top: 1px solid var(--uf-border);
            background: var(--uf-card-2);
        }

        .edit-preview {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--uf-border);
            background: var(--uf-card-2);
            box-shadow: 0 10px 16px -12px rgba(20, 25, 50, .6);
        }

        .uf-curimgs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .uf-curimgs:empty {
            display: none;
        }

        .uf-curnote {
            margin: 0 0 8px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--uf-body);
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .uf-modal-drop {
            padding: 16px;
        }

        .uf-modal-drop .ic {
            width: 40px;
            height: 40px;
            font-size: 16px;
            border-radius: 12px;
        }

        /* ---------- lightbox ---------- */
        .img-lightbox {
            display: none;
            position: fixed;
            inset: 0;
            background: rgb(6 9 18 / 72%);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 99999999;
            margin: 0;
            justify-content: center;
            align-items: center;
            cursor: zoom-out;
        }

        .img-lightbox.open {
            display: flex;
        }

        .uf-lb-fig {
            margin: 0;
            max-width: min(78vw, 1100px);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            cursor: default;
        }

        .img-lightbox img {
            max-width: 100%;
            max-height: 80vh;
            border-radius: 14px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .6);
            background: #fff;
        }

        .uf-lb-cap {
            padding: 6px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .18);
            color: #cfd2ff;
            font: 600 12px "JetBrains Mono", monospace;
        }

        .img-lightbox-close,
        .img-nav {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
            color: #fff;
            cursor: pointer;
            line-height: 1;
            padding: 0;
            transition: background .2s, transform .2s;
            user-select: none;
        }

        .img-lightbox-close {
            top: 22px;
            right: 28px;
            width: 46px;
            height: 46px;
            font-size: 28px;
        }

        .img-nav {
            top: 50%;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            font-size: 20px;
        }

        .img-nav.prev {
            left: 24px;
        }

        .img-nav.next {
            right: 24px;
        }

        .img-lightbox-close:hover,
        .img-nav:hover {
            background: rgba(255, 255, 255, .26);
        }

        .img-nav:hover {
            transform: translateY(-50%) scale(1.08);
        }

        .img-lightbox.single .img-nav {
            display: none;
        }

        /* ---------- responsive ---------- */
        @media (max-width: 1200px) {
            .uf-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .uf-aside {
                position: static;
            }
        }

        @media (max-width: 760px) {
            .uf-hero {
                padding: 22px 20px;
            }

            .uf-hero-dot--b {
                display: none;
            }

            .uf-sec {
                padding: 20px 18px;
            }

            .uf-banner {
                margin: 18px 18px 0;
            }

            .uf-foot {
                padding: 16px 18px;
            }

            .uf-foot .uf-btn {
                width: 100%;
            }

            .uf-grid--title,
            .uf-grid--2 {
                grid-template-columns: minmax(0, 1fr);
            }

            .uf-tagpick {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .uf-linkrow {
                flex-direction: column;
            }

            .uf-linkrow .uf-btn-ghost {
                height: 42px;
            }

            .uf-list-hd {
                padding: 18px 16px 12px;
            }

            .uf-chips {
                padding: 0 16px 14px;
            }

            .uf-tablewrap {
                max-height: none;
                overflow: visible;
            }

            .uf-table,
            .uf-table tbody,
            .uf-table tr,
            .uf-table td {
                display: block;
                width: 100%;
            }

            .uf-table thead {
                display: none;
            }

            .uf-table tbody tr {
                margin: 0 14px 14px;
                width: auto;
                padding: 14px 16px;
                border: 1px solid var(--uf-border);
                border-radius: 16px;
                background: var(--uf-card);
            }

            .uf-table td {
                padding: 5px 0;
                border: 0;
                background: transparent !important;
            }

            .uf-table .cell-title {
                min-width: 0;
            }

            .uf-actions {
                justify-content: flex-start;
                padding-top: 8px;
            }

            .uf-table tbody tr.uf-emptyrow {
                padding: 0;
            }

            .update-modal-backdrop {
                padding: 10px;
            }

            .update-modal-body {
                padding: 18px 16px 6px;
                max-height: 70vh;
            }

            .update-modal-footer {
                padding: 12px 16px 16px;
            }

            .img-nav.prev {
                left: 8px;
            }

            .img-nav.next {
                right: 8px;
            }

            .uf-lb-fig {
                max-width: 94vw;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .uf-anim {
                opacity: 1;
                animation: none;
            }

            .uf-hero-dot,
            .uf-new,
            .update-modal,
            .uf-previews .preview-box {
                animation: none;
            }

            .uf-tagopt,
            .uf-btn,
            .uf-act {
                transition: none;
            }
        }
    </style>

    @php
        $colors = [
            'normal' => '#6c757d',
            'minor_update' => '#855050',
            'feature_release' => '#934b16',
            'platform_enhancement' => '#476d55',
            'performance_upgrade' => '#17607d',
            'critical_fix' => '#dc3545',
        ];

        // Own addition (display only): label + icon per tag, and one pass over $updates for the hero numbers
        // and the filter counts. Nothing here changes $updates.
        $tagMeta = [
            'normal' => ['label' => 'General', 'icon' => 'fa-circle-info'],
            'minor_update' => ['label' => 'Minor Update', 'icon' => 'fa-screwdriver-wrench'],
            'feature_release' => ['label' => 'Feature Release', 'icon' => 'fa-rocket'],
            'platform_enhancement' => ['label' => 'Platform Enhancement', 'icon' => 'fa-layer-group'],
            'performance_upgrade' => ['label' => 'Performance Upgrade', 'icon' => 'fa-gauge-high'],
            'critical_fix' => ['label' => 'Critical Fix', 'icon' => 'fa-triangle-exclamation'],
        ];

        $totalUpdates = count($updates);
        $thisMonthKey = date('Y-m');
        $monthCount = 0;
        $latestTs = null;
        $tagCounts = [];
        foreach ($updates as $u) {
            $uTs = strtotime($u->update_date);
            if (date('Y-m', $uTs) === $thisMonthKey) {
                $monthCount++;
            }
            if ($latestTs === null || $uTs > $latestTs) {
                $latestTs = $uTs;
            }
            $uTag = isset($tagMeta[$u->color_tag ?? '']) ? $u->color_tag : 'normal';
            $tagCounts[$uTag] = ($tagCounts[$uTag] ?? 0) + 1;
        }
        $latestLabel = $latestTs === null ? '—' : date('d M Y', $latestTs);
    @endphp

    <div class="content-body uf-root" style="min-height: max-content;">
        <div class="uf-wrap">

            {{-- ============ HERO ============ --}}
            <div class="uf-hero uf-anim" style="animation-delay:.02s">
                <div class="uf-hero-dot" style="top:20%; left:5%; animation-delay:.2s"></div>
                <div class="uf-hero-dot uf-hero-dot--b"
                    style="width:8px; height:8px; bottom:18%; left:46%; animation-delay:.7s"></div>
                <div class="uf-hero-inner">
                    <div class="uf-hero-ic"><i class="fa-solid fa-bullhorn"></i></div>
                    <div>
                        <h2>Add New Software Update</h2>
                        <p>Publish what has changed — users will see it in the Updates popup and the Updates page.</p>
                    </div>
                </div>
                <div class="uf-hero-stats">
                    <div class="uf-stat"><b>{{ $totalUpdates }}</b><span>Published</span></div>
                    <div class="uf-stat uf-stat--hl"><b>{{ $monthCount }}</b><span>This month</span></div>
                    <div class="uf-stat"><b>{{ $latestLabel }}</b><span>Last published</span></div>
                </div>
            </div>

            <div class="uf-layout">

                {{-- ============ COMPOSER ============ --}}
                <div class="uf-main uf-anim" style="animation-delay:.1s">
                    <form id="addUpdateForm" class="uf-card" action="{{ url('new-updates/store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        @if (
                            $errors->has('title') ||
                                $errors->has('update_date') ||
                                $errors->has('description') ||
                                $errors->has('color_tag') ||
                                $errors->has('link_url') ||
                                $errors->has('image') ||
                                $errors->has('image.*'))
                            <div class="uf-banner" role="alert"><i class="fa-solid fa-circle-exclamation"></i>Please
                                review the highlighted fields below and publish again.</div>
                        @endif

                        {{-- 1 · details --}}
                        <section class="uf-sec">
                            <header class="uf-sec-hd">
                                <span class="uf-step">1</span>
                                <div>
                                    <h3>Update details</h3>
                                    <p>A short, clear title is what users notice first.</p>
                                </div>
                            </header>

                            <div class="uf-grid uf-grid--title">
                                <div class="uf-field">
                                    <label class="uf-label" for="title"><i class="fa-solid fa-heading"></i>Update
                                        Title</label>
                                    <input type="text" class="uf-input @error('title') is-invalid @enderror"
                                        name="title" id="title" placeholder="e.g. New Update Available"
                                        value="{{ old('title') }}" />
                                    @error('title')
                                        <p class="uf-err text-danger"><i
                                                class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="uf-field">
                                    <label class="uf-label" for="update_date"><i class="fa-regular fa-calendar"></i>Update
                                        Date</label>
                                    <div class="uf-icoin">
                                        <input type="date" class="uf-input @error('update_date') is-invalid @enderror"
                                            name="update_date" id="update_date" value="{{ date('Y-m-d') }}" readonly />
                                        <span class="uf-lockchip"><i class="fa-solid fa-lock"></i>Today</span>
                                    </div>
                                    @error('update_date')
                                        <p class="uf-err text-danger"><i
                                                class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        {{-- 2 · description --}}
                        <section class="uf-sec">
                            <header class="uf-sec-hd">
                                <span class="uf-step">2</span>
                                <div>
                                    <h3>What has changed?</h3>
                                    <p>Explain the change, why it matters and how to use it.</p>
                                </div>
                            </header>

                            <div class="uf-field">
                                <label class="uf-label" for="addEditor"><i
                                        class="fa-solid fa-align-left"></i>Description</label>

                                <div class="uf-editor-wrap">
                                    <div id="addEditor" class="uf-editor"></div>
                                </div>

                                <input type="hidden" name="description" id="description"
                                    value="{{ old('description') }}">

                                @error('description')
                                    <p class="uf-err text-danger"><i
                                            class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                @enderror
                            </div>
                        </section>

                        {{-- 3 · category --}}
                        <section class="uf-sec">
                            <header class="uf-sec-hd">
                                <span class="uf-step">3</span>
                                <div>
                                    <h3>Category</h3>
                                    <p>The colour tag sets the accent users see on the update.</p>
                                </div>
                            </header>

                            <div class="uf-field">
                                <label class="uf-label" for="color_tag"><i class="fa-solid fa-tags"></i>Color Tag /
                                    Category</label>

                                <div class="uf-tagpick" id="addTagPick" role="radiogroup"
                                    aria-label="Color tag / category">
                                    @foreach ($tagMeta as $tagKey => $tagInfo)
                                        <button type="button" class="uf-tagopt" role="radio" aria-checked="false"
                                            data-value="{{ $tagKey }}" style="--tc: {{ $colors[$tagKey] }};">
                                            <span class="ico"><i class="fa-solid {{ $tagInfo['icon'] }}"></i></span>
                                            <span class="nm">{{ $tagInfo['label'] }}</span>
                                        </button>
                                    @endforeach
                                </div>

                                <select class="uf-select-native" name="color_tag" id="color_tag">

                                    <option value="normal" style="color:#6c757d;"
                                        {{ old('color_tag', 'normal') == 'normal' ? 'selected' : '' }}>
                                        Normal (Gray)
                                    </option>

                                    <option value="minor_update" style="color:#855050;"
                                        {{ old('color_tag') == 'minor_update' ? 'selected' : '' }}>
                                        Minor Update (Brown)
                                    </option>

                                    <option value="feature_release" style="color:#934b16;"
                                        {{ old('color_tag') == 'feature_release' ? 'selected' : '' }}>
                                        Feature Release (Orange)
                                    </option>

                                    <option value="platform_enhancement" style="color:#476d55;"
                                        {{ old('color_tag') == 'platform_enhancement' ? 'selected' : '' }}>
                                        Platform Enhancement (Green)
                                    </option>

                                    <option value="performance_upgrade" style="color:#17607d;"
                                        {{ old('color_tag') == 'performance_upgrade' ? 'selected' : '' }}>
                                        Performance Upgrade (Blue)
                                    </option>

                                    <option value="critical_fix" style="color:#dc3545;"
                                        {{ old('color_tag') == 'critical_fix' ? 'selected' : '' }}>
                                        Critical Fix (Red)
                                    </option>

                                </select>

                                @error('color_tag')
                                    <p class="uf-err text-danger"><i
                                            class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                @enderror
                            </div>
                        </section>

                        {{-- 4 · link + images --}}
                        <section class="uf-sec">
                            <header class="uf-sec-hd">
                                <span class="uf-step">4</span>
                                <div>
                                    <h3>Link &amp; screenshots</h3>
                                    <p>Point users to the page where the change lives and show them what it looks like.</p>
                                </div>
                            </header>

                            <div class="uf-stack">
                                {{-- NEW FIELD: optional link shown to users in the Updates popup --}}
                                <div class="uf-field">
                                    <label class="uf-label" for="link_url"><i class="fa-solid fa-link"></i>Update Page
                                        Link<span class="opt">Optional</span></label>
                                    <div class="uf-linkrow">
                                        <div class="uf-icoin">
                                            <i class="fa-solid fa-globe lead"></i>
                                            <input type="url" class="uf-input @error('link_url') is-invalid @enderror"
                                                name="link_url" id="link_url"
                                                placeholder="https://example.com/page-where-the-update-lives"
                                                maxlength="2048" autocomplete="off" value="{{ old('link_url') }}" />
                                        </div>
                                        <a class="uf-btn-ghost is-disabled" id="linkTest" target="_blank"
                                            rel="noopener noreferrer" aria-disabled="true"><i
                                                class="fa-solid fa-arrow-up-right-from-square"></i>Test link</a>
                                    </div>
                                    <div class="uf-linkstat" id="linkStat">Users can click this link in the Updates popup
                                        to open the page directly.</div>
                                    @error('link_url')
                                        <p class="uf-err text-danger"><i
                                                class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="uf-field">
                                    <label class="uf-label" for="updation-image"><i class="fa-solid fa-images"></i>Upload
                                        Image<span class="opt">Optional</span></label>

                                    <label class="uf-drop" for="updation-image">
                                        <span class="ic"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                        <b>Drop images here or click to browse</b>
                                        <span>PNG, JPG or WEBP · you can select several images at once</span>
                                        <input type="file" name="image[]" id="updation-image" accept="image/*"
                                            multiple>
                                    </label>

                                    <div class="uf-filesum" id="fileSummary" hidden></div>

                                    <!-- legacy single-preview elements kept hidden for backward compatibility -->
                                    <div style="display:none;">
                                        <img id="imagePreview" src="" />
                                        <button type="button" id="removeImage">✖</button>
                                    </div>

                                    <!-- multi-image preview -->
                                    <div id="previewWrapper" class="uf-previews"></div>

                                    @error('image')
                                        <p class="uf-err text-danger"><i
                                                class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                    @enderror
                                    @error('image.*')
                                        <p class="uf-err text-danger"><i
                                                class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        <div class="uf-foot">
                            <p><i class="fa-solid fa-circle-info"></i>Once published, the update appears in the Updates
                                list.</p>
                            <button type="submit" class="uf-btn btn-publish" id="publishBtn"><i
                                    class="fa-solid fa-paper-plane"></i>Publish Update</button>
                        </div>
                    </form>
                </div>

                {{-- ============ ASIDE: live preview + tips ============ --}}
                <aside class="uf-aside uf-anim" style="animation-delay:.16s">
                    <div class="uf-panel">
                        <h5 class="uf-panel-hd"><i class="fa-solid fa-eye"></i>Live preview<span class="uf-pill">Updates
                                as you type</span></h5>

                        <article class="uf-pv" id="pvCard" style="--tc: #6c757d;">
                            <div class="uf-pv-hd">
                                <span class="uf-tag" id="pvTag"><i
                                        class="fa-solid fa-circle-info"></i><span>General</span></span>
                                <span class="uf-date"><i class="fa-regular fa-clock"></i>Today</span>
                            </div>
                            <h3 class="uf-pv-title"><span id="pvTitle" class="is-ph">Your update title</span><span
                                    class="uf-new"><i class="fa-solid fa-wand-magic-sparkles"></i>NEW</span></h3>
                            <div class="uf-pv-body" id="pvBody">
                                <p class="is-ph">The description you write will appear here.</p>
                            </div>
                            <div class="uf-pv-thumbs" id="pvThumbs"></div>
                            <a class="uf-pv-link" id="pvLink" target="_blank" rel="noopener noreferrer" hidden><i
                                    class="fa-solid fa-arrow-up-right-from-square"></i><span>Open update page</span><em
                                    id="pvLinkHost"></em></a>
                        </article>

                        <p class="uf-pv-note"><i class="fa-solid fa-circle-info"></i>Layout is indicative; the final look
                            follows the Updates page.</p>
                    </div>

                    <div class="uf-panel">
                        <h5 class="uf-panel-hd"><i class="fa-solid fa-lightbulb"></i>Writing tips</h5>
                        <ul class="uf-tips">
                            <li><i class="fa-solid fa-check"></i>Lead with the outcome: what can users do now that they
                                could not before?</li>
                            <li><i class="fa-solid fa-link"></i>Add the link of the page where the change can be tried.
                            </li>
                            <li><i class="fa-solid fa-images"></i>Attach a screenshot whenever the change is visual.</li>
                            <li><i class="fa-solid fa-triangle-exclamation"></i>Use Critical Fix only for issues that need
                                immediate attention.</li>
                        </ul>
                    </div>
                </aside>
            </div>

            {{-- ============ EXISTING UPDATES ============ --}}
            <div class="uf-panel uf-list uf-anim" style="animation-delay:.2s">
                <div class="uf-list-hd">
                    <h3><span class="ic"><i class="fa-solid fa-code-branch"></i></span>Existing Software Updates<span
                            class="uf-pill" id="ufCount">{{ $totalUpdates }}</span></h3>
                    @if ($totalUpdates > 0)
                        <div class="uf-search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="ufSearch" placeholder="Search by title or tag..."
                                autocomplete="off">
                        </div>
                    @endif
                </div>

                @if ($totalUpdates > 0)
                    <div class="uf-chips" id="ufChips">
                        <button type="button" class="uf-chip is-active" data-filter="all"><i
                                class="fa-solid fa-bars-staggered"></i>All<em>{{ $totalUpdates }}</em></button>
                        @foreach ($tagMeta as $chipKey => $chipInfo)
                            @if (!empty($tagCounts[$chipKey]))
                                <button type="button" class="uf-chip" data-filter="{{ $chipKey }}"
                                    style="--tc: {{ $colors[$chipKey] }};"><i
                                        class="fa-solid {{ $chipInfo['icon'] }}"></i>{{ $chipInfo['label'] }}<em>{{ $tagCounts[$chipKey] }}</em></button>
                            @endif
                        @endforeach
                    </div>
                @endif

                <div class="uf-tablewrap">
                    <table class="uf-table">
                        <thead>
                            <tr>
                                <th style="width:17%">Tag</th>
                                <th style="width:38%">Title</th>
                                <th style="width:15%">Date</th>
                                <th style="width:12%">Image</th>
                                <th style="width:18%" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="updatesBody">
                            @forelse($updates as $row)
                                @php
                                    $tagColor = $colors[$row->color_tag] ?? '#6c757d';

                                    $images = $row->image ?? [];

                                    if (is_string($images)) {
                                        $decoded = json_decode($images, true);
                                        $images = is_array($decoded)
                                            ? $decoded
                                            : (trim($images) !== ''
                                                ? [$images]
                                                : []);
                                    }
                                    if (!is_array($images)) {
                                        $images = [];
                                    }

                                    // display only
                                    $rowTagKey = isset($tagMeta[$row->color_tag ?? '']) ? $row->color_tag : 'normal';
                                    $rowTagLabel = isset($tagMeta[$row->color_tag ?? ''])
                                        ? $tagMeta[$row->color_tag]['label']
                                        : ($row->color_tag ?:
                                        $tagMeta['normal']['label']);
                                    $rowTagIcon = $tagMeta[$rowTagKey]['icon'];
                                    $rowLink =
                                        isset($row->link_url) && preg_match('#^https?://#i', (string) $row->link_url)
                                            ? $row->link_url
                                            : null;
                                    $rowLinkHost = $rowLink ? (parse_url($rowLink, PHP_URL_HOST) ?: $rowLink) : null;
                                    $imgCount = count($images);
                                @endphp
                                <tr data-tag="{{ $rowTagKey }}" style="--tc: {{ $tagColor }};">

                                    <td><span class="uf-tag" style="--tc: {{ $tagColor }};"><i
                                                class="fa-solid {{ $rowTagIcon }}"></i>{{ $rowTagLabel }}</span></td>

                                    <td class="cell-title">
                                        {{ $row->title }}
                                        @if ($rowLink)
                                            <div><a class="uf-rowlink" href="{{ $rowLink }}" target="_blank"
                                                    rel="noopener noreferrer"><i
                                                        class="fa-solid fa-link"></i><span>{{ $rowLinkHost }}</span></a>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="cell-date"><i
                                            class="fa-regular fa-calendar"></i>{{ date('d M Y', strtotime($row->update_date)) }}
                                    </td>

                                    <td>
                                        <div class="table-img-container">

                                            @foreach ($images as $index => $image)
                                                <img src="{{ Storage::disk('s3')->url($image) }}"
                                                    alt="Update screenshot {{ $index + 1 }}"
                                                    class="table-img image-lightbox-trigger {{ $index >= 3 ? 'is-extra' : '' }}">
                                            @endforeach

                                            @if ($imgCount > 3)
                                                <span class="uf-more">+{{ $imgCount - 3 }}</span>
                                            @endif

                                            @if ($imgCount === 0)
                                                <span class="uf-noimg">—</span>
                                            @endif

                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <div class="uf-actions">
                                            <button type="button" class="uf-act uf-act--edit btn-edit js-edit-update"
                                                data-id="{{ $row->id }}" data-title="{{ e($row->title) }}"
                                                data-description-id="description-{{ $row->id }}"
                                                data-date="{{ $row->update_date }}"
                                                data-color-tag="{{ $row->color_tag }}"
                                                data-link-url="{{ $row->link_url ?? '' }}"
                                                data-images='@json(collect($images)->map(function ($img) {
                                                        return Storage::disk('s3')->url($img);
                                                    }))'
                                                data-update-url="{{ url('new-updates/update/' . $row->id) }}">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </button>

                                            <div id="description-{{ $row->id }}" class="d-none" hidden>
                                                {!! $row->description !!}
                                            </div>

                                            <a href="{{ url('new-updates/delete/' . $row->id) }}"
                                                class="uf-act uf-act--del btn-del"
                                                onclick="return confirm('Delete Update ?')">
                                                <i class="fa-solid fa-trash-can"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="text-center text-muted uf-emptyrow" id="emptyRow">
                                    <td colspan="5"><i class="fa-regular fa-bell"></i>No updates posted yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="uf-nomatch" id="ufNoMatch" hidden><b>No updates match your search</b>Try a different keyword
                    or choose another tag.</div>
            </div>

            {{-- ============ IMAGE LIGHTBOX ============ --}}
            <div id="imgLightbox" class="img-lightbox" role="dialog" aria-modal="true" aria-label="Image preview">

                <button type="button" class="img-lightbox-close" aria-label="Close preview">&times;</button>

                <button type="button" class="img-nav prev" aria-label="Previous image">&#10094;</button>

                <button type="button" class="img-nav next" aria-label="Next image">&#10095;</button>

                <figure class="uf-lb-fig">
                    <img id="imgLightboxPic" src="" alt="Preview">
                    <figcaption class="uf-lb-cap" id="ufLbCount"></figcaption>
                </figure>

            </div>

            {{-- ============ EDIT MODAL ============ --}}
            <div id="updateEditModal" class="update-modal-backdrop" aria-hidden="true">
                <div class="update-modal" role="dialog" aria-modal="true" aria-labelledby="updateEditModalTitle">
                    <div class="update-modal-header">
                        <div class="ttl">
                            <span class="ic"><i class="fa-solid fa-pen-to-square"></i></span>
                            <div>
                                <h5 id="updateEditModalTitle">Edit Software Update</h5>
                                <small>Changes are applied as soon as you save.</small>
                            </div>
                        </div>
                        <button type="button" class="update-modal-close js-close-update-modal"
                            aria-label="Close">&times;</button>
                    </div>


                    <form id="updateEditForm"
                        action="{{ session('edit_update_id') ? url('new-updates/update/' . session('edit_update_id')) : '' }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="edit_update_id" id="edit_update_id"
                            value="{{ old('edit_update_id', session('edit_update_id')) }}" />

                        <div class="update-modal-body">

                            <div class="uf-grid uf-grid--title" style="margin-bottom: 18px;">
                                <div class="uf-field" style="margin-bottom: 0;">
                                    <label class="uf-label" for="edit_title"><i class="fa-solid fa-heading"></i>Update
                                        Title</label>
                                    <input type="text" class="uf-input @error('edit_title') is-invalid @enderror"
                                        name="edit_title" id="edit_title"
                                        value="{{ old('edit_title', session('edit_title')) }}" />
                                    @error('edit_title')
                                        <p class="uf-err text-danger mb-0"><i
                                                class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="uf-field" style="margin-bottom: 0;">
                                    <label class="uf-label" for="edit_update_date"><i
                                            class="fa-regular fa-calendar"></i>Update Date</label>
                                    <input type="date" class="uf-input @error('edit_update_date') is-invalid @enderror"
                                        name="edit_update_date" id="edit_update_date"
                                        value="{{ old('edit_update_date', session('edit_update_date')) }}" disabled />
                                    @error('edit_update_date')
                                        <p class="uf-err text-danger mb-0"><i
                                                class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="uf-field">
                                <label class="uf-label" for="edit_color_tag"><i class="fa-solid fa-tags"></i>Color Tag /
                                    Category</label>

                                <div class="uf-tagpick" id="editTagPick" role="radiogroup"
                                    aria-label="Color tag / category">
                                    @foreach ($tagMeta as $tagKey => $tagInfo)
                                        <button type="button" class="uf-tagopt" role="radio" aria-checked="false"
                                            data-value="{{ $tagKey }}" style="--tc: {{ $colors[$tagKey] }};">
                                            <span class="ico"><i class="fa-solid {{ $tagInfo['icon'] }}"></i></span>
                                            <span class="nm">{{ $tagInfo['label'] }}</span>
                                        </button>
                                    @endforeach
                                </div>

                                <select class="uf-select-native @error('edit_color_tag') is-invalid @enderror"
                                    name="edit_color_tag" id="edit_color_tag">

                                    <option value="normal" style="color:#6c757d;">Normal (Gray)</option>

                                    <option value="minor_update" style="color:#855050;">Minor Update (Brown)</option>

                                    <option value="feature_release" style="color:#934b16;">Feature Release (Orange)
                                    </option>

                                    <option value="platform_enhancement" style="color:#476d55;">Platform Enhancement
                                        (Green)</option>

                                    <option value="performance_upgrade" style="color:#17607d;">Performance Upgrade (Blue)
                                    </option>

                                    <option value="critical_fix" style="color:#dc3545;">Critical Fix (Red)</option>

                                </select>

                                @error('edit_color_tag')
                                    <p class="uf-err text-danger mb-0"><i
                                            class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- NEW FIELD: optional link shown to users in the Updates popup --}}
                            <div class="uf-field">
                                <label class="uf-label" for="edit_link_url"><i class="fa-solid fa-link"></i>Update Page
                                    Link<span class="opt">Optional</span></label>
                                <div class="uf-linkrow">
                                    <div class="uf-icoin">
                                        <i class="fa-solid fa-globe lead"></i>
                                        <input type="url"
                                            class="uf-input @error('edit_link_url') is-invalid @enderror"
                                            name="edit_link_url" id="edit_link_url"
                                            placeholder="https://example.com/page-where-the-update-lives" maxlength="2048"
                                            autocomplete="off"
                                            value="{{ old('edit_link_url', session('edit_link_url')) }}" />
                                    </div>
                                    <a class="uf-btn-ghost is-disabled" id="editLinkTest" target="_blank"
                                        rel="noopener noreferrer" aria-disabled="true"><i
                                            class="fa-solid fa-arrow-up-right-from-square"></i>Test link</a>
                                </div>
                                <div class="uf-linkstat" id="editLinkStat">Leave empty if this update has no page to open.
                                </div>
                                @error('edit_link_url')
                                    <p class="uf-err text-danger mb-0"><i
                                            class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="uf-field">
                                <label class="uf-label" for="editor"><i
                                        class="fa-solid fa-align-left"></i>Description</label>

                                <div class="uf-editor-wrap">
                                    <div id="editor" class="uf-editor"></div>
                                </div>

                                <input type="hidden" name="edit_description" id="edit_description"
                                    value="{{ old('edit_description', session('edit_description')) }}">

                                @error('edit_description')
                                    <p class="uf-err text-danger mb-0"><i
                                            class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="uf-field">
                                <label class="uf-label" for="edit_image_input"><i
                                        class="fa-solid fa-images"></i>Image</label>

                                <p class="uf-curnote" id="editCurNote" hidden>Current images</p>
                                <div id="edit_image_preview_container" class="uf-curimgs">
                                </div>

                                <label class="uf-drop uf-modal-drop" for="edit_image_input">
                                    <span class="ic"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                                    <b>Drop images here or click to browse</b>
                                    <span>Leave empty to keep current image.</span>
                                    <input type="file" name="image[]" multiple id="edit_image_input"
                                        accept="image/*" />
                                </label>
                                <div class="uf-filesum" id="editFileSummary" hidden></div>
                            </div>

                        </div>

                        <div class="update-modal-footer">
                            <button type="button" class="uf-btn uf-btn-light js-close-update-modal">Cancel</button>
                            <button type="submit" class="uf-btn"><i class="fa-solid fa-floppy-disk"></i>Save
                                Changes</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

    <script>
        (function() {
            var root = document.querySelector('.uf-root');
            if (!root) {
                return;
            }
            root.classList.add('has-js');

            /* colour + label maps come from the same PHP arrays the table uses (single source of truth) */
            var COLORS = @json($colors);
            var TAGS = @json($tagMeta);

            /* ---------- rich-text editors (same Quill setup as before, placeholder added) ---------- */
            var addQuill = new Quill('#addEditor', {
                theme: 'snow',
                placeholder: 'Describe what has changed, why it matters and how to use it...'
            });

            addQuill.root.innerHTML = @json(old('description', ''));

            var quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Describe what has changed, why it matters and how to use it...'
            });

            document.getElementById('addUpdateForm').addEventListener('submit', function() {
                document.getElementById('description').value = addQuill.root.innerHTML;
            });

            // Bootstrap modal focus fix
            if (window.jQuery && jQuery.fn.modal) {
                jQuery.fn.modal.Constructor.prototype._enforceFocus = function() {};
            }

            /* ---------- elements ---------- */
            var input = document.getElementById('updation-image');
            var lightbox = document.getElementById('imgLightbox');
            var lightboxImage = document.getElementById('imgLightboxPic');
            var lightboxCount = document.getElementById('ufLbCount');
            var updateEditModal = document.getElementById('updateEditModal');
            var updateEditForm = document.getElementById('updateEditForm');
            var editUpdateId = document.getElementById('edit_update_id');
            var editTitle = document.getElementById('edit_title');
            var editDate = document.getElementById('edit_update_date');
            var editDescription = document.getElementById('edit_description');
            var editColorTag = document.getElementById('edit_color_tag');
            var editImageInput = document.getElementById('edit_image_input');
            var editLink = document.getElementById('edit_link_url');

            var editModalActionId = @json(old('edit_update_id', session('edit_update_id')));

            var editModalImages = @json(collect(session('edit_image_path', []))->map(function ($img) {
                        return Storage::disk('s3')->url($img);
                    })->values());

            var closeUpdateModal = function() {
                if (updateEditModal) {
                    updateEditModal.classList.remove('open');
                    updateEditModal.setAttribute('aria-hidden', 'true');
                }
            };

            var openUpdateModal = function() {
                if (updateEditModal) {
                    updateEditModal.classList.add('open');
                    updateEditModal.setAttribute('aria-hidden', 'false');
                }
            };

            if (updateEditForm && editModalActionId) {
                updateEditForm.action = @json(url('new-updates/update')) + '/' + editModalActionId;
            }

            /* ---------- tag picker: chips that drive the real <select> ---------- */
            function bindTagPicker(select, picker, onChange) {
                var opts = picker ? Array.prototype.slice.call(picker.querySelectorAll('.uf-tagopt')) : [];

                function paintSelect() {
                    select.style.color = COLORS[select.value] || '#6c757d';
                    select.style.fontWeight = '600';
                }

                function sync() {
                    var any = false;
                    opts.forEach(function(o) {
                        var on = o.getAttribute('data-value') === select.value;
                        any = any || on;
                        o.classList.toggle('is-on', on);
                        o.setAttribute('aria-checked', on ? 'true' : 'false');
                        o.tabIndex = on ? 0 : -1;
                    });
                    if (!any && opts[0]) {
                        opts[0].tabIndex = 0;
                    }
                    paintSelect();
                    if (onChange) {
                        onChange();
                    }
                }

                function choose(opt) {
                    select.value = opt.getAttribute('data-value');
                    select.dispatchEvent(new Event('change', {
                        bubbles: true
                    }));
                }

                if (picker) {
                    picker.addEventListener('click', function(e) {
                        var opt = e.target.closest('.uf-tagopt');
                        if (opt) {
                            choose(opt);
                        }
                    });

                    picker.addEventListener('keydown', function(e) {
                        var i = opts.indexOf(document.activeElement);
                        if (i < 0) {
                            return;
                        }
                        var next = null;
                        if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                            next = opts[(i + 1) % opts.length];
                        } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                            next = opts[(i - 1 + opts.length) % opts.length];
                        }
                        if (next) {
                            e.preventDefault();
                            choose(next);
                            next.focus();
                        }
                    });
                }

                select.addEventListener('change', sync);
                sync();

                return {
                    sync: sync
                };
            }

            /* ---------- link field: validation hint + "Test link" ---------- */
            function parseLink(raw) {
                raw = (raw || '').trim();
                if (!raw) {
                    return null;
                }
                try {
                    var u = new URL(raw);
                    return (u.protocol === 'http:' || u.protocol === 'https:') ? u : false;
                } catch (err) {
                    return false;
                }
            }

            function bindLinkField(field, testBtn, statEl, idleText, onChange) {
                function refresh() {
                    var parsed = parseLink(field.value);

                    field.setCustomValidity(parsed === false ?
                        'Please enter a valid link that starts with http:// or https://' : '');

                    if (parsed) {
                        testBtn.href = parsed.href;
                        testBtn.classList.remove('is-disabled');
                        testBtn.setAttribute('aria-disabled', 'false');
                        statEl.className = 'uf-linkstat ok';
                        statEl.innerHTML = '<i class="fa-solid fa-circle-check"></i>';
                        statEl.appendChild(document.createTextNode('Link looks good — opens ' + parsed.host));
                    } else {
                        testBtn.removeAttribute('href');
                        testBtn.classList.add('is-disabled');
                        testBtn.setAttribute('aria-disabled', 'true');
                        if (parsed === false) {
                            statEl.className = 'uf-linkstat bad';
                            statEl.innerHTML = '<i class="fa-solid fa-circle-exclamation"></i>';
                            statEl.appendChild(document.createTextNode(
                                'Enter a full link that starts with http:// or https://'));
                        } else {
                            statEl.className = 'uf-linkstat';
                            statEl.textContent = idleText;
                        }
                    }

                    if (onChange) {
                        onChange(parsed || null);
                    }
                }

                field.addEventListener('input', refresh);
                refresh();

                return {
                    refresh: refresh
                };
            }

            /* ---------- live preview (display only) ---------- */
            var pvCard = document.getElementById('pvCard');
            var pvTag = document.getElementById('pvTag');
            var pvTitle = document.getElementById('pvTitle');
            var pvBody = document.getElementById('pvBody');
            var pvThumbs = document.getElementById('pvThumbs');
            var pvLink = document.getElementById('pvLink');
            var pvLinkHost = document.getElementById('pvLinkHost');
            var titleInput = document.getElementById('title');
            var addSelect = document.getElementById('color_tag');
            var addLinkInput = document.getElementById('link_url');
            var previewUrls = [];
            var lastLink = null;

            function updatePreview() {
                var tagKey = COLORS[addSelect.value] ? addSelect.value : 'normal';
                pvCard.style.setProperty('--tc', COLORS[tagKey]);
                pvTag.innerHTML = '<i class="fa-solid ' + TAGS[tagKey].icon + '"></i>';
                var tagText = document.createElement('span');
                tagText.textContent = TAGS[tagKey].label;
                pvTag.appendChild(tagText);

                var t = titleInput.value.trim();
                pvTitle.textContent = t || 'Your update title';
                pvTitle.classList.toggle('is-ph', !t);

                var plain = addQuill.getText().trim();
                if (plain || addQuill.root.querySelector('img')) {
                    pvBody.innerHTML = addQuill.root.innerHTML;
                } else {
                    pvBody.innerHTML = '<p class="is-ph">The description you write will appear here.</p>';
                }

                pvThumbs.innerHTML = '';
                previewUrls.slice(0, 4).forEach(function(u) {
                    var im = document.createElement('img');
                    im.src = u;
                    im.alt = '';
                    pvThumbs.appendChild(im);
                });
                if (previewUrls.length > 4) {
                    var more = document.createElement('span');
                    more.className = 'more';
                    more.textContent = '+' + (previewUrls.length - 4);
                    pvThumbs.appendChild(more);
                }

                if (lastLink) {
                    pvLink.href = lastLink.href;
                    pvLinkHost.textContent = lastLink.host;
                    pvLink.hidden = false;
                } else {
                    pvLink.hidden = true;
                    pvLink.removeAttribute('href');
                }
            }

            var addTagPicker = bindTagPicker(addSelect, document.getElementById('addTagPick'), updatePreview);
            bindLinkField(addLinkInput, document.getElementById('linkTest'), document.getElementById('linkStat'),
                'Users can click this link in the Updates popup to open the page directly.',
                function(parsed) {
                    lastLink = parsed;
                    updatePreview();
                });
            var editTagPicker = bindTagPicker(editColorTag, document.getElementById('editTagPick'));
            var editLinkField = bindLinkField(editLink, document.getElementById('editLinkTest'), document
                .getElementById('editLinkStat'),
                'Leave empty if this update has no page to open.');

            titleInput.addEventListener('input', updatePreview);
            addQuill.on('text-change', updatePreview);

            /* ---------- multi-image preview for the "Add Update" form (name="image[]") ---------- */
            function fileSizeText(files) {
                var bytes = files.reduce(function(sum, f) {
                    return sum + f.size;
                }, 0);
                return bytes >= 1048576 ? (bytes / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(bytes / 1024)) +
                    ' KB';
            }

            function revokePreviewUrls() {
                previewUrls.forEach(function(u) {
                    URL.revokeObjectURL(u);
                });
                previewUrls = [];
            }

            if (input) {
                var wrapper = document.getElementById('previewWrapper');
                var summary = document.getElementById('fileSummary');

                input.addEventListener('change', renderPreviews);

                function renderPreviews() {
                    wrapper.innerHTML = '';
                    revokePreviewUrls();
                    var files = Array.from(input.files);

                    files.forEach(function(file, index) {
                        var url = URL.createObjectURL(file);
                        previewUrls.push(url);

                        var box = document.createElement('div');
                        box.className = 'preview-box position-relative';
                        box.innerHTML =
                            '<img alt=""><button type="button" class="remove-one" aria-label="Remove image"><i class="fa-solid fa-xmark"></i></button>';
                        box.querySelector('img').src = url;
                        box.querySelector('.remove-one').setAttribute('data-index', index);
                        wrapper.appendChild(box);
                    });

                    if (files.length) {
                        summary.hidden = false;
                        summary.textContent = files.length + (files.length === 1 ? ' image' : ' images') +
                            ' selected · ' + fileSizeText(files);
                    } else {
                        summary.hidden = true;
                        summary.textContent = '';
                    }

                    updatePreview();
                }

                wrapper.addEventListener('click', function(e) {
                    var btn = e.target.closest('.remove-one');
                    if (!btn) return;
                    removeFileAt(parseInt(btn.dataset.index, 10));
                });

                function removeFileAt(index) {
                    var dt = new DataTransfer();
                    Array.from(input.files).forEach(function(file, i) {
                        if (i !== index) dt.items.add(file);
                    });
                    input.files = dt.files;
                    renderPreviews();
                }
            }

            /* ---------- edit modal: images ---------- */
            var curImgs = document.getElementById('edit_image_preview_container');
            var curNote = document.getElementById('editCurNote');

            function renderEditImages(list) {
                curImgs.innerHTML = '';
                (list || []).forEach(function(src) {
                    var im = document.createElement('img');
                    im.src = src;
                    im.className = 'edit-preview';
                    im.alt = 'Current image';
                    curImgs.appendChild(im);
                });
                curNote.hidden = !(list && list.length);
            }

            var editSummary = document.getElementById('editFileSummary');
            editImageInput.addEventListener('change', function() {
                var files = Array.from(editImageInput.files);
                if (files.length) {
                    editSummary.hidden = false;
                    editSummary.textContent = files.length + (files.length === 1 ? ' new image' :
                        ' new images') + ' selected · ' + fileSizeText(files);
                } else {
                    editSummary.hidden = true;
                    editSummary.textContent = '';
                }
            });

            updateEditForm.addEventListener('submit', function() {
                document.getElementById('edit_description').value = quill.root.innerHTML;
            });

            /* ---------- double-submit guard (new): disables the submit button once the form is sent ---------- */
            [document.getElementById('addUpdateForm'), updateEditForm].forEach(function(form) {
                form.addEventListener('submit', function() {
                    var btn = form.querySelector('button[type="submit"]');
                    if (btn) {
                        setTimeout(function() {
                            btn.disabled = true;
                            btn.classList.add('is-loading');
                        }, 0);
                    }
                });
            });

            window.addEventListener('pageshow', function(e) {
                if (e.persisted) {
                    root.querySelectorAll('button[type="submit"]').forEach(function(b) {
                        b.disabled = false;
                        b.classList.remove('is-loading');
                    });
                }
            });

            /* ---------- clicks: edit button, modal close ---------- */
            document.addEventListener('click', function(event) {
                var editButton = event.target.closest('.js-edit-update');

                if (editButton && updateEditForm && editTitle && editDate && editDescription && editColorTag) {
                    updateEditForm.action = editButton.dataset.updateUrl;
                    editUpdateId.value = editButton.dataset.id || '';
                    editTitle.value = editButton.dataset.title || '';
                    editDate.value = editButton.dataset.date || '';

                    var description = document.getElementById(
                        editButton.dataset.descriptionId
                    ).innerHTML;

                    description = description.replace(/^(<p><br><\/p>\s*)+/i, '').trim();

                    quill.root.innerHTML = description;
                    editDescription.value = description;

                    editColorTag.value = editButton.dataset.colorTag || 'normal';
                    editTagPicker.sync();

                    editLink.value = editButton.dataset.linkUrl || '';
                    editLinkField.refresh();

                    var imgs = JSON.parse(editButton.dataset.images || "[]");

                    renderEditImages(imgs);

                    editImageInput.value = '';
                    editSummary.hidden = true;
                    openUpdateModal();
                }

                if (event.target === updateEditModal) {
                    closeUpdateModal();
                }

                if (event.target.closest('.js-close-update-modal')) {
                    closeUpdateModal();
                }
            });

            /* ---------- image lightbox (table thumbnails) ---------- */
            var images = [];
            var currentIndex = 0;

            function showLightboxImage() {
                lightboxImage.setAttribute('src', images[currentIndex]);
                lightboxCount.textContent = images.length > 1 ? (currentIndex + 1) + ' / ' + images.length : '';
            }

            function stepLightbox(delta) {
                if (images.length < 2) {
                    return;
                }
                currentIndex = (currentIndex + delta + images.length) % images.length;
                showLightboxImage();
            }

            document.addEventListener('click', function(e) {
                var thumb = e.target.closest('.table-img');
                if (!thumb) {
                    return;
                }

                var container = thumb.closest('.table-img-container');
                var all = Array.prototype.slice.call(container.querySelectorAll('.table-img'));

                images = all.map(function(im) {
                    return im.getAttribute('src');
                });
                currentIndex = all.indexOf(thumb);

                lightbox.classList.toggle('single', images.length < 2);
                showLightboxImage();
                lightbox.classList.add('open');
            });

            lightbox.querySelector('.next').addEventListener('click', function(e) {
                e.stopPropagation();
                stepLightbox(1);
            });

            lightbox.querySelector('.prev').addEventListener('click', function(e) {
                e.stopPropagation();
                stepLightbox(-1);
            });

            lightbox.addEventListener('click', function() {
                lightbox.classList.remove('open');
            });
            lightbox.querySelector('.img-lightbox-close').addEventListener('click', function() {
                lightbox.classList.remove('open');
            });

            lightboxImage.addEventListener('click', function(e) {
                e.stopPropagation();
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    lightbox.classList.remove('open');
                    closeUpdateModal();
                    return;
                }

                if (!lightbox.classList.contains('open')) {
                    return;
                }

                if (event.key === 'ArrowRight') {
                    stepLightbox(1);
                } else if (event.key === 'ArrowLeft') {
                    stepLightbox(-1);
                }
            });

            /* ---------- existing updates: search + tag filter (display only) ---------- */
            var rows = Array.prototype.slice.call(document.querySelectorAll('#updatesBody tr[data-tag]'));
            var searchBox = document.getElementById('ufSearch');
            var chips = Array.prototype.slice.call(document.querySelectorAll('#ufChips .uf-chip'));
            var countEl = document.getElementById('ufCount');
            var noMatch = document.getElementById('ufNoMatch');
            var fState = {
                tag: 'all',
                q: ''
            };

            rows.forEach(function(r) {
                r._text = r.textContent.toLowerCase().replace(/\s+/g, ' ');
            });

            function applyRowFilter() {
                var shown = 0;
                rows.forEach(function(r) {
                    var show = (fState.tag === 'all' || r.getAttribute('data-tag') === fState.tag) && (fState
                        .q === '' || r._text.indexOf(fState.q) !== -1);
                    r.hidden = !show;
                    r.style.display = show ? '' : 'none';
                    if (show) {
                        shown++;
                    }
                });
                if (countEl && rows.length) {
                    countEl.textContent = (shown === rows.length) ? rows.length : shown + ' / ' + rows.length;
                }
                if (noMatch) {
                    noMatch.hidden = !(rows.length && shown === 0);
                }
            }

            if (searchBox) {
                searchBox.addEventListener('input', function() {
                    fState.q = searchBox.value.trim().toLowerCase();
                    applyRowFilter();
                });
            }

            chips.forEach(function(chip) {
                chip.addEventListener('click', function() {
                    fState.tag = chip.getAttribute('data-filter');
                    chips.forEach(function(c) {
                        c.classList.toggle('is-active', c === chip);
                    });
                    applyRowFilter();
                });
            });

            /* ---------- first paint ---------- */
            updatePreview();

            /* ---------- re-open the edit modal after a server-side validation error (same restore logic as before) ---------- */
            @if (session('edit_update_id') ||
                    $errors->has('edit_title') ||
                    $errors->has('edit_update_date') ||
                    $errors->has('edit_description') ||
                    $errors->has('edit_color_tag') ||
                    $errors->has('edit_link_url'))
                openUpdateModal();
                editTitle.value = @json(old('edit_title', ''));
                editDate.value = @json(old('edit_update_date', ''));
                quill.root.innerHTML = @json(old('edit_description', ''));
                editDescription.value = @json(old('edit_description', ''));
                editColorTag.value = @json(old('edit_color_tag', 'normal'));
                editTagPicker.sync();

                editLink.value = @json(old('edit_link_url', ''));
                editLinkField.refresh();

                renderEditImages(editModalImages);
            @endif
        })();
    </script>

@endsection
