@extends('partner_master.master')
@section('title', 'Candidate List')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Space+Grotesk:wght@300;400;500;600;700&display=swap">

    <style>
        /* ============================================================
                                                               CANDIDATE LIST  —  "op-" design system (matches dashboard)
                                                            ============================================================ */
        .op-cl {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #2f7b3d;
            --op-amber: #F6A609;
            --op-navy: #083A5E;
            --op-success: #3EB75E;
            --op-danger: #FF4C61;
            --op-radius: 16px;

            --cl-card: #ffffff;
            --cl-card-2: #ffffff;
            --cl-text: #2d305c;
            --cl-body: #2d305c;
            --cl-border: #E8E8FA;
            --cl-shadow: 0 12px 34px -26px rgba(8, 58, 94, .55);
            --cl-shadow-lg: 0 24px 50px -28px rgba(8, 58, 94, .55);

            padding-top: 1.5rem;
            color: var(--cl-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
        }

        html[data-theme="dark"] .op-cl {
            --cl-card: #151A24;
            --cl-card-2: #1b2230;
            --cl-text: #e8edf7;
            --cl-body: #9aa6bb;
            --cl-border: #2a3344;
            --cl-shadow: 0 14px 40px -26px rgba(0, 0, 0, .7);
            --cl-shadow-lg: 0 22px 50px -22px rgba(0, 0, 0, .75);
            background: radial-gradient(circle at 1px 1px, rgba(99, 102, 241, .06) 1px, transparent 0) 0 0 / 26px 26px, #0c0f17;
        }

        .op-cl h1,
        .op-cl h2,
        .op-cl h3,
        .op-cl h4,
        .op-cl h5,
        .op-cl h6,
        .op-cl strong,
        .op-cl b {
            font-family: "Space Grotesk", sans-serif !important;
            color: var(--cl-text);
        }

        .op-cl p,
        .op-cl span,
        .op-cl label,
        .op-cl small,
        .op-cl input,
        .op-cl select,
        .op-cl textarea,
        .op-cl button {
            font-family: "Poppins", sans-serif !important;
        }

        .svg-inline--fa {
            margin-right: 3px;
        }

        /* ---------- entrance animation ---------- */
        @keyframes clFade {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .cl-anim {
            opacity: 0;
            animation: clFade .5s cubic-bezier(.2, .7, .3, 1) forwards;
        }

        /* ---------- hero header ---------- */
        .cl-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 28px 30px;
            margin-bottom: 22px;
            background:
                radial-gradient(120% 140% at 0% 0%, #5b5bff 0%, transparent 45%),
                radial-gradient(120% 160% at 100% 100%, #2018b8 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .8);
        }

        html[data-theme="dark"] .cl-hero {
            box-shadow: none;
        }

        .cl-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .5;
            mix-blend-mode: overlay;
        }

        .cl-hero-inner {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }

        .cl-hero h4 {
            color: #fff;
            margin: 0 0 3px;
            font-size: 22px;
        }

        .cl-hero p {
            color: rgba(255, 255, 255, .85);
            margin: 0;
            font-size: 13px;
        }

        .cl-hero-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .cl-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 13.5px;
            transition: .3s;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .cl-btn-white {
            background: #fff;
            color: var(--op-primary);
        }

        .cl-btn-white:hover {
            color: var(--op-primary);
            transform: translateY(-2px);
            box-shadow: 0 14px 24px -14px rgba(0, 0, 0, .4);
        }

        .cl-btn-ghost {
            background: rgba(255, 255, 255, .14);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .4);
            backdrop-filter: blur(8px);
        }

        .cl-btn-ghost:hover {
            background: rgba(255, 255, 255, .24);
            color: #fff;
        }

        .cl-btn-ghost.is-hidden {
            display: none !important;
        }

        /* ---------- filter panel ---------- */
        .cl-filter {
            background: var(--cl-card);
            border: 1px solid var(--cl-border);
            border-radius: var(--op-radius);
            box-shadow: var(--cl-shadow);
            padding: 20px 22px;
            margin-bottom: 22px;
        }

        .cl-filter-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr) auto;
            gap: 16px;
            align-items: center;
        }

        .cl-field label {
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--cl-body);
            margin-bottom: 6px;
            display: block;
        }

        .cl-field .form-control,
        .cl-filter select.form-control {
            height: 44px;
            border-radius: 10px;
            border: 1px solid var(--cl-border) !important;
            background: var(--cl-card-2) !important;
            color: var(--cl-text) !important;
            font-size: 13.5px;
        }

        .cl-field .form-control::placeholder {
            color: var(--cl-body);
            opacity: .7;
        }

        .cl-field .form-control:focus {
            border-color: var(--op-primary) !important;
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .15) !important;
        }

        .cl-search-btn {
            height: 44px;
            padding: 0 24px;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            font-size: 13.5px;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            box-shadow: 0 12px 20px -10px rgba(63, 62, 237, .7);
            transition: .25s;
        }

        .cl-search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 26px -10px rgba(63, 62, 237, .8);
        }

        @media (max-width: 991px) {
            .cl-filter-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        /* ---------- candidate card ---------- */
        .cl-card {
            background: var(--cl-card);
            border: 1px solid var(--cl-border);
            border-radius: var(--op-radius);
            box-shadow: var(--cl-shadow);
            margin-bottom: 5%;
            overflow: hidden;
            transition: .3s;
        }

        .cl-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--cl-shadow-lg);
        }

        .cl-card-head {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 14px;
            flex-wrap: wrap;
            padding: 18px 20px;
            background: var(--cl-card-2);
            border-bottom: 1px solid var(--cl-border);
        }

        .cl-head-left {
            display: flex;
            gap: 14px;
        }

        .cl-logo {
            width: 62px;
            height: 62px;
            border-radius: 15px;
            flex-shrink: 0;
            background: var(--cl-card);
            border: 1px dashed var(--cl-border);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .cl-logo img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 12px;
        }

        .cl-name h5 {
            margin: 0 0 4px;
            font-size: 16.5px;
        }

        .cl-badge-src {
            font-size: 10.5px;
            font-weight: 600;
            padding: 2px 9px;
            border-radius: 20px;
            margin-left: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            vertical-align: middle;
        }

        .cl-badge-ext {
            background: rgb(124 214 126 / 14%);
            padding: 6px 9px;
            color: var(--op-teal);
        }

        html[data-theme="dark"] .cl-badge-ext {
            background: rgb(124 214 126 / 14%);
            padding: 6px 9px;
            color: #2ced2c;
            font-weight: 500;
            letter-spacing: 1px;
        }

        .cl-badge-email {
            background: rgba(63, 62, 237, .12);
            color: var(--op-primary);
        }

        .cl-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 18px;
            margin-top: 6px;
            font-size: 12.5px;
            color: var(--cl-body);
        }

        .cl-meta i {
            color: var(--op-primary);
            margin-right: 5px;
            width: 12px;
        }

        .cl-meta b {
            color: var(--cl-text);
            font-weight: 500;
            font-family: "Poppins", sans-serif !important;
        }

        .cl-sub-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 16px;
            margin-top: 6px;
            font-size: 12px;
            color: var(--cl-body);
            font-family: "Poppins", sans-serif !important;
        }

        .cl-sub-meta i {
            margin-right: 4px;
        }

        .cl-head-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }

        .cl-checkbox {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            cursor: pointer;
            background: var(--cl-card-2);
            border: 1px solid var(--cl-border);
            border-radius: 50%;
            height: 26px;
            width: 26px;
            position: relative;
            transition: .2s;
            outline: none;
            flex: none;
        }

        .cl-checkbox:after {
            content: "";
            display: block;
            position: absolute;
            left: 8px;
            top: 4px;
            width: 6px;
            height: 11px;
            border: 2px solid #dcdcdc;
            border-top: 0;
            border-left: 0;
            transform: rotate(45deg);
        }

        .cl-checkbox:checked {
            background: var(--op-success);
            border-color: var(--op-success);
        }

        .cl-checkbox:focus {
            box-shadow: 0 0 0 3px rgba(62, 183, 94, .25);
        }

        .cl-actions {
            display: flex;
            gap: 8px;
        }

        .cl-action-btn {
            padding: 7px 15px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 600;
            border: 1px solid var(--cl-border);
            background: var(--cl-card);
            color: var(--cl-text);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            text-decoration: none;
            transition: .25s;
        }

        .cl-action-btn:hover {
            color: var(--cl-text);
        }

        .cl-action-btn.is-view:hover {
            background: var(--op-primary);
            border-color: var(--op-primary);
            color: #fff;
        }

        .cl-action-btn.is-pipeline {
            background: linear-gradient(135deg, #317944, #3d7b4d);
            color: #fff;
            border-color: transparent;
        }

        .cl-action-btn.is-pipeline:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -10px rgba(51, 184, 159, .6);
            color: #fff;
        }

        .cl-card-body {
            padding: 18px 20px;
        }

        .cl-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            align-items: center;
            margin-bottom: 8px;
            justify-content: space-between;
        }

        .cl-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            width: 32%;
        }

        .cl-item .ic {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 15px;
            flex-shrink: 0;
        }

        .ic-blue {
            background: linear-gradient(135deg, #3F3EED, #6b6bff);
        }

        .ic-rose {
            background: linear-gradient(135deg, #ff4c61, #ff8190);
        }

        .ic-primary {
            background: linear-gradient(135deg, #4453e8, #6f7bff);
        }

        .ic-success {
            background: linear-gradient(135deg, #3eb75e, #6fd98a);
        }

        .ic-amber {
            background: linear-gradient(135deg, #f6a609, #ffc24c);
        }

        .ic-teal {
            background: linear-gradient(135deg, #33B89F, #3fd6b9);
        }

        .cl-item .lbl {
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--cl-body);
            font-weight: 600;
            display: block;
            margin-bottom: 2px;
        }

        .cl-item .val {
            margin: 0;
            font-size: 13.5px;
            color: var(--cl-text);
            font-weight: 500;
        }

        .cl-skills-row {
            display: flex;
            gap: 8px;
            align-items: center;
            width: 334px;
            padding: 10px;
            /* border: 1px solid #e9e9ef; */
            white-space: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .cl-tag {
            display: inline-block;
            padding: 3px 11px;
            border-radius: 20px;
            background: #E2E2FF;
            color: var(--op-primary);
            font-size: 11.5px;
            font-weight: 500;
        }

        html[data-theme="dark"] .cl-tag {
            background: rgba(99, 102, 241, .15);
            color: #a5abff;
        }

        /* ---------- pagination ---------- */
        .cl-pagination {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 10px;
        }

        .cl-page-btn {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 14px 22px -12px rgba(63, 62, 237, .7);
            transition: .25s;
            border: none;
        }

        .cl-page-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 26px -12px rgba(63, 62, 237, .8);
        }

        /* ---------- empty state wrapper ---------- */
        .cl-empty-wrap {
            background: var(--cl-card);
            border: 1px solid var(--cl-border);
            border-radius: var(--op-radius);
            box-shadow: var(--cl-shadow);
        }

        /* ============================================================
                                                               MODALS  —  cd- style gradient sticky header + close cross
                                                            ============================================================ */
        .modal.right .modal-dialog {
            position: fixed;
            margin: auto;
            width: 660px;
            max-width: 92vw;
            height: 100%;
            right: 0;
            transform: translate3d(0, 0, 0);
        }

        .modal.right .modal-content {
            height: 100%;
            overflow-y: auto;
            border-radius: 0;
            border: none;
        }

        .modal.right.fade .modal-dialog {
            right: -320px;
            transition: opacity .3s linear, right .3s ease-out;
        }

        .modal.right.fade.in .modal-dialog,
        .modal.right.fade.show .modal-dialog {
            right: 0;
        }

        .cl-modal-overlay {
            background: rgba(8, 12, 22, .55);
        }

        .cd-header {
            position: sticky;
            top: 0;
            z-index: 20;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 20px 24px;
            flex-wrap: wrap;
            background: radial-gradient(120% 160% at 0% 0%, #5b5bff 0%, transparent 45%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 100%);
        }

        .cd-header::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .5;
            mix-blend-mode: overlay;
            pointer-events: none;
        }

        .cd-header-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            width: 100%;
            gap: 14px;
        }

        .cd-header h5 {
            color: #fff !important;
            margin: 0 0 2px;
            font-size: 18px;
        }

        .cd-header p {
            color: rgba(255, 255, 255, .82);
            margin: 0;
            font-size: 12.5px;
        }

        .cd-close {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, .4);
            background: rgba(255, 255, 255, .16);
            color: #fff;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: .3s;
            backdrop-filter: blur(8px);
            font-size: 16px;
        }

        .cd-close:hover {
            background: var(--op-danger);
            border-color: var(--op-danger);
            transform: rotate(90deg);
        }

        .cd-search-row {
            position: relative;
            z-index: 2;
            width: 100%;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .cd-search-row input {
            border: 1px solid rgba(255, 255, 255, .4);
            background: rgba(255, 255, 255, .14);
            color: #fff;
            border-radius: 10px;
            height: 42px;
            padding: 0 14px;
            font-size: 13.5px;
            backdrop-filter: blur(8px);
        }

        .cd-search-row input::placeholder {
            color: rgba(255, 255, 255, .75);
        }

        .cd-search-row input:focus {
            outline: none;
            background: rgba(255, 255, 255, .22);
        }

        .cd-search-row .q-main {
            flex: 2;
            min-width: 220px;
        }

        .cd-search-row .q-id {
            flex: 1;
            min-width: 130px;
        }

        .cd-hint {
            position: relative;
            z-index: 2;
            font-size: 11.5px;
            color: rgba(255, 255, 255, .78);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cd-body {
            padding: 22px 24px;
            height: 75%;
            background: var(--cl-card);
        }

        .cl-fab {
            position: fixed;
            bottom: 26px;
            right: 26px;
            z-index: 30;
            cursor: pointer;
            width: 62px;
            height: 62px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--op-teal), #3fd6b9);
            color: #fff;
            font-size: 26px;
            box-shadow: 0 16px 30px -12px rgba(51, 184, 159, .75);
            transition: .25s;
        }

        .cl-fab:hover {
            transform: translateY(-3px) scale(1.04);
            box-shadow: 0 20px 34px -12px rgba(51, 184, 159, .85);
        }

        /* Send Email modal fields */
        .cl-form-group {
            margin-bottom: 16px;
        }

        .cl-form-group label {
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--cl-body);
            margin-bottom: 6px;
            display: block;
        }

        .cl-form-group .form-control {
            border-radius: 10px;
            border: 1px solid var(--cl-border) !important;
            background: var(--cl-card-2) !important;
            color: var(--cl-text) !important;
            font-size: 13.5px;
        }

        .cl-form-group .form-control:focus {
            border-color: var(--op-primary) !important;
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .15) !important;
        }

        .cl-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 24px;
            border-top: 1px solid var(--cl-border);
            background: var(--cl-card);
        }

        .cl-modal-footer .cl-btn-secondary {
            background: var(--cl-card-2);
            color: var(--cl-text);
            border: 1px solid var(--cl-border);
        }

        .cl-modal-footer .cl-btn-secondary:hover {
            background: var(--cl-border);
        }

        .cl-modal-footer .cl-btn-primary {
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            box-shadow: 0 12px 20px -10px rgba(63, 62, 237, .7);
        }

        .cl-modal-footer .cl-btn-primary:hover {
            transform: translateY(-2px);
        }

        /* scrollbar (matches dashboard) */
        .op-cl ::-webkit-scrollbar {
            width: 8px;
        }

        .op-cl ::-webkit-scrollbar-track {
            background: var(--cl-card-2);
        }

        .op-cl ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #6c63ff, #4f46e5);
            border-radius: 10px;
        }

        .op-cl ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #4f46e5, #3730a3);
        }

        @media (max-width: 575px) {
            .cl-hero {
                padding: 22px 20px;
            }

            .cl-card-head {
                flex-direction: column;
            }

            .cl-head-right {
                align-items: flex-start;
                width: 100%;
            }
        }

        .cl-skills-row::-webkit-scrollbar {
            height: 6px;
            width: 6px;
            background: radial-gradient(120% 140% at 0% 0%, #aeaee0 0%, transparent 45%), radial-gradient(120% 160% at 100% 100%, #9f3e49 0%, transparent 50%), linear-gradient(115deg, #35346a 0%, #31907d 55%, #bd9038 100%);
        }

        .cl-skills-row::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .cl-skills-row::-webkit-scrollbar-thumb {
            background: #999;
            border-radius: 10px;
        }

        .cl-skills-row::-webkit-scrollbar-thumb:hover {
            background: #999;
        }

        html[data-theme="dark"] .cl-skills-row::-webkit-scrollbar {
            background: #1b2230;
        }

        html[data-theme="dark"] .cl-skills-row::-webkit-scrollbar-thumb {
            background: green;
        }
    </style>

    <div class="content-body op-cl">
        <div class="container-fluid">

            {{-- ===================== HERO ===================== --}}
            <div class="cl-hero cl-anim" style="animation-delay:.02s">
                <div class="cl-hero-inner">
                    <div>
                        <h4>Candidate List View</h4>
                        <p>Browse, search and manage all sourced candidates.
                            <span class="badge"
                                style="background: rgba(255,255,255,0.22); color:#fff; border: 1px solid rgba(255,255,255,0.45); font-size: 13px; font-weight: 600; padding: 4px 12px; border-radius: 20px; margin-left: 8px;">
                                <i class="fa-solid fa-users me-1"></i> Total Candidates:
                                <b>{{ number_format($totalCandidatesCount ?? 0) }}</b>
                            </span>
                        </p>
                    </div>
                    <div class="cl-hero-actions">
                        <span class="cl-btn cl-btn-ghost" id="select_all" onclick="selects()">
                            <i class="fa-solid fa-check-double"></i> Select All
                        </span>
                        <span class="cl-btn cl-btn-white cl-btn-ghost is-hidden" data-bs-toggle="modal"
                            data-bs-target="#basicModal" id="sendMail">
                            <i class="fa-solid fa-paper-plane"></i> Send Email
                        </span>
                    </div>
                </div>
            </div>

            {{-- send email modal --}}
            <div class="modal fade" id="basicModal">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="cd-header">
                            <div class="cd-header-top">
                                <div>
                                    <h5>Send Email</h5>
                                    <p>Message will be sent to selected candidates</p>
                                </div>
                                <button type="button" class="cd-close" data-bs-dismiss="modal" data-dismiss="modal"
                                    title="Close">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        </div>
                        <div class="modal-body cd-body">
                            <form action="javascript:void(0)" method="get" id="emailForm">
                                <div class="cl-form-group">
                                    <label>Subject</label>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="cl-form-group">
                                    <label>Title</label>
                                    <input type="text" class="form-control">
                                </div>
                                <div class="cl-form-group" style="margin-bottom:0;">
                                    <label>Description</label>
                                    <textarea class="form-control" name="remark" id="remark" cols="60" rows="5"></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="cl-modal-footer">
                            <button type="button" class="cl-btn cl-btn-secondary" data-bs-dismiss="modal"
                                id="close">Close</button>
                            <button type="submit" class="cl-btn cl-btn-primary" onclick="sendMail()">
                                <i class="fa-solid fa-paper-plane"></i> Send Email
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== FILTER PANEL ===================== --}}
            <div class="cl-filter cl-anim" style="animation-delay:.06s">
                <form action="{{ route('candidate.index') }}" method="get">
                    <div class="cl-filter-grid"
                        style="grid-template-columns: repeat(5, 1fr) auto auto; gap: 12px; align-items: flex-end;">
                        <div class="cl-field">
                            <label>Name</label>
                            <input type="search" class="form-control" id="name" name="name" placeholder="By Name"
                                value="{{ request('name') }}">
                        </div>
                        <div class="cl-field">
                            <label>Email</label>
                            <input type="search" class="form-control" id="email" name="email" placeholder="By Email"
                                value="{{ request('email') }}">
                        </div>
                        <div class="cl-field">
                            <label>Mobile</label>
                            <input type="search" class="form-control" id="mobileNumber" name="mobileNumber"
                                placeholder="By Mobile Number" value="{{ request('mobileNumber') }}">
                        </div>
                        <div class="cl-field">
                            <label>Added From</label>
                            <select name="added_from" id="added_from" class="form-control">
                                <option value="">Select</option>
                                <option value="extension" {{ request('added_from') == 'extension' ? 'selected' : '' }}>
                                    Extension</option>
                                <option value="email" {{ request('added_from') == 'email' ? 'selected' : '' }}>Email
                                    parsing</option>

                                <option value="self" {{ request('added_from') == 'self' ? 'selected' : '' }}>Self
                                </option>

                            </select>
                        </div>
                        <div class="cl-field">
                            <label>Source</label>
                            <select name="source" id="source" class="form-control">
                                <option value="">All Sources</option>
                                @if (!empty($sourcesList))
                                    @foreach ($sourcesList as $src)
                                        <option value="{{ $src }}"
                                            {{ request('source') == $src ? 'selected' : '' }}>{{ $src }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>


                        <div class="cl-field">
                            <label>Allotted To</label>
                            <select name="allotted_to" id="allotted_to" class="form-control" onchange="allottedToOther(this.value)">
                                <option value="">Allotted To</option>
                                @if (!empty($allottedTo))
                                    @foreach ($allottedTo as $allotted)
                                        <option value="{{ $allotted->id }}"> {{ $allotted->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>


                        <div class="cl-field">
                            <button class="cl-search-btn" type="submit" id="serch">
                                <i class="fa-solid fa-magnifying-glass"></i> Search
                            </button>
                        </div>
                        <div class="cl-field">
                            <a href="{{ route('candidate.index') }}" class="cl-btn"
                                style="background: var(--cl-card-2, #f3f4f6); color: #4b5563; border: 1px solid #d1d5db; height: 44px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; padding: 0 16px; text-decoration: none; font-size: 13px; font-weight: 600;">
                                <i class="fa-solid fa-rotate-left me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            @if ($candidates->count() == 0)
                <div class="cl-empty-wrap cl-anim" style="animation-delay:.08s">
                    @include('partner_master.404')
                </div>
            @endif

            {{-- ===================== CANDIDATE CARDS ===================== --}}
            @foreach ($candidates as $candidate)
                <div class="cl-card cl-anim" style="animation-delay:.06s">
                    <div class="cl-card-head">
                        <div class="cl-head-left">
                            <div>{{ max((int) request('page', 0), 0) * 10 + $loop->iteration }}</div>
                            <div class="cl-logo" id="client_logoDiv">
                                <img id="client_logo_img" src="{{ url('assets/user-placeholder.png') }}"
                                    alt="no image" />
                            </div>
                            <div class="cl-name">
                                <h5>
                                    {{ ucwords($candidate?->name) }}
                                    @if ($candidate->added_from == 'extension')
                                        <span class="cl-badge-src cl-badge-ext"><i class="fa-solid fa-circle"
                                                style="font-size:6px"></i> Extension ({{ $candidate->source }})</span>
                                    @elseif($candidate->added_from == 'email')
                                        <span class="cl-badge-src cl-badge-email"><i class="fa-solid fa-circle"
                                                style="font-size:6px"></i> Email Parsing</span>
                                    @elseif(!empty($candidate->source))
                                        <span class="cl-badge-src"
                                            style="background:#eef2ff; color:#3F3EED; border:1px solid #c7d2fe; padding:2px 8px; border-radius:12px; font-size:11px; font-weight:600;"><i
                                                class="fa-solid fa-bolt" style="font-size:8px"></i> Source:
                                            {{ $candidate->source }}</span>
                                    @endif
                                </h5>
                                <div class="cl-meta">
                                    <span><i class="fa-solid fa-phone"></i>Mobile: <b>{{ $candidate?->mobile }}</b></span>
                                    <span><i class="fa-solid fa-envelope"></i>Email:
                                        <b>{{ $candidate?->email }}</b></span>
                                </div>
                                <div class="cl-sub-meta">
                                    <span><i class="fa-regular fa-user"></i>{{ $candidate->createdBy?->name }}</span>
                                    <span><i class="fa-regular fa-clock"></i>Created on -
                                        {{ $candidate?->updated_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="cl-head-right">
                            <label class="checkbox-control">
                                <input type="checkbox" class="cl-checkbox candidateForSearch"
                                    value="{{ $candidate?->id }}" name="chk" onchange="selectedCandidate(this)">
                            </label>
                            <div class="cl-actions">
                                <a href="javascript:void(0)" class="cl-action-btn is-view" data-toggle="modal"
                                    data-target="#myModal2{{ $candidate->id }}"
                                    onclick="openDetails({{ $candidate->id }})">
                                    <i class="fa-regular fa-eye"></i> View
                                </a>
                                <a href="javascript:void(0)" class="cl-action-btn is-pipeline" data-toggle="modal"
                                    data-target="#pipeline{{ $candidate->id }}"
                                    onclick="showPositionList({{ $candidate->id }})">
                                    <i class="fa-solid fa-diagram-project"></i> Pipeline
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="cl-card-body">
                        <div class="cl-grid">
                            <div class="cl-item">
                                <div class="ic ic-blue"><i class="fa-solid fa-briefcase"></i></div>
                                <div><span class="lbl">Current Company</span>
                                    <p class="val">{{ $candidate?->current_company }}</p>
                                </div>
                            </div>
                            <div class="cl-item">
                                <div class="ic ic-rose"><i class="fa-solid fa-id-badge"></i></div>
                                <div><span class="lbl">Current Designation</span>
                                    <p class="val">{{ $candidate?->current_title }}</p>
                                </div>
                            </div>
                            <div class="cl-item">
                                <div class="ic ic-primary"><i class="fa-solid fa-location-dot"></i></div>
                                <div><span class="lbl">Preferred Location</span>
                                    <p class="val">{{ $candidate?->preferred_location }}</p>
                                </div>
                            </div>
                            <div class="cl-item">
                                <div class="ic ic-success"><i class="fa-solid fa-chart-line"></i></div>
                                <div><span class="lbl">Total Experience</span>
                                    <p class="val">{{ $candidate?->total_experience }} Years</p>
                                </div>
                            </div>
                            <div class="cl-item">
                                <div class="ic ic-amber"><i class="fa-solid fa-graduation-cap"></i></div>
                                <div><span class="lbl">Education</span>
                                    <p class="val">{{ $candidate?->highest_qualification }}</p>
                                </div>
                            </div>
                            <div class="cl-item">
                                <div class="ic ic-teal"><i class="fa-solid fa-star"></i></div>
                                <div>
                                    <span class="lbl">Skills</span>
                                    <div class="cl-skills-row">
                                        @php $array = explode(',', $candidate->skills); @endphp
                                        @if (!empty($array))
                                            @if (count($array) > 3)
                                                @for ($i = 0; $i <= 2; $i++)
                                                    <span class="cl-tag">{{ ucwords($array[$i]) }}</span>
                                                @endfor
                                            @else
                                                @for ($i = 0; $i < count($array); $i++)
                                                    <span class="cl-tag">{{ ucwords($array[$i]) }}</span>
                                                @endfor
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- pipeline modal --}}
                <div class="modal right fade cl-modal-overlay" id="pipeline{{ $candidate->id }}" tabindex="-1"
                    role="dialog" aria-labelledby="myModalLabel2">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="cd-header">
                                <div class="cd-header-top">
                                    <div>
                                        <h5>Add to Pipeline</h5>
                                        <p>{{ ucwords($candidate?->name) }}</p>
                                    </div>
                                    <button type="button" class="cd-close" data-bs-dismiss="modal" data-dismiss="modal"
                                        title="Close" onclick="closePipelineModal({{ $candidate->id }})">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                                <div class="cd-search-row">
                                    <input type="search" id="searchQuery" class="q-main"
                                        placeholder="Search Position Name, location or Number Of Position"
                                        onkeyup="searchPosition(this.value)">
                                    <input type="text" id="position_id" name="position_id" class="q-id"
                                        placeholder="Position ID" onkeyup="searchPosition(this.value)">
                                </div>
                                <div class="cd-hint">
                                    <i class="fa-solid fa-circle-info"></i>
                                    Checked Position will see you after clicking the button
                                </div>
                            </div>

                            <div class="modal-body cd-body">
                                <div class="custom-tab-1">
                                    <div class="tab-content">
                                        <div id="details-tab" class="tab-pane fade active show" role="tabpanel">
                                            <div id="can_search_sec">
                                                <ul class="grid"
                                                    style="list-style:none;padding-left:0;margin-bottom:0;"></ul>
                                            </div>

                                            <div class="cl-fab" onclick="addToPipeline({{ $candidate->id }});"
                                                title="Confirm & add to pipeline">
                                                <i class="fa-solid fa-check"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- ===================== PAGINATION ===================== --}}
            <div class="cl-pagination">
                <button type="button" class="cl-page-btn" id="backword" onclick="candidatePages(this)">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" class="cl-page-btn" id="forword" onclick="candidatePages(this)">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function closePipelineModal(id) {
            var modalEl = document.getElementById('pipeline' + id);
            if (!modalEl) return;
            if (window.bootstrap && window.bootstrap.Modal) {
                var instance = window.bootstrap.Modal.getInstance(modalEl);
                if (instance) {
                    instance.hide();
                    return;
                }
            }
            if (window.jQuery) {
                $('#pipeline' + id).modal('hide');
                return;
            }
            modalEl.classList.remove('show', 'in');
            modalEl.style.display = 'none';
        }

        function candidatePages(e) {
            var currentUrl = new URL(window.location.href);
            var pageValue = parseInt(currentUrl.searchParams.get('page') || 0);
            if (e.id == 'forword') {
                pageValue = pageValue + 1;
            } else {
                pageValue = Math.max(0, pageValue - 1);
            }
            currentUrl.searchParams.set('page', pageValue);
            window.open(currentUrl.toString(), '_self');
        }

        let count = 1;
        var arrayOfIds = new Array();

        function selectedCandidate(e) {
            if (e.checked == true) {
                arrayOfIds.push(e.value);
                document.querySelector('#sendMail').classList.remove('is-hidden');
                console.log(arrayOfIds);
            } else {
                arrayOfIds = arrayOfIds.filter(item => item !== e.value);
                console.log(arrayOfIds);
            }
        }

        function selects() {
            var ele = document.getElementsByName('chk');
            var btn = document.querySelector('#select_all');
            if (count == 1) {
                btn.innerHTML = '<i class="fa-solid fa-xmark"></i> Deselect All';
                document.querySelector('#sendMail').classList.remove('is-hidden');
                for (var i = 0; i < ele.length; i++) {
                    if (ele[i].type == 'checkbox') ele[i].checked = true;
                    arrayOfIds.push(ele[i].value);
                }
                count = 0;
                console.log(arrayOfIds);
            } else if (count == 0) {
                btn.innerHTML = '<i class="fa-solid fa-check-double"></i> Select All';
                document.querySelector('#sendMail').classList.add('is-hidden');
                for (var i = 0; i < ele.length; i++) {
                    if (ele[i].type == 'checkbox') ele[i].checked = false;
                }
                arrayOfIds = [];
                count = 1;
                console.log(arrayOfIds);
            }
        }

        function sendMail() {
            let uniqueArray = [...new Set(arrayOfIds)];
            let form = document.querySelector('#emailForm');

            $.ajax({
                url: "send_mail_to_candidate",
                type: "GET",
                data: {
                    ids: uniqueArray,
                    subject: form[0].value,
                    title: form[1].value,
                    description: form[2].value
                },
                success: function(response) {
                    console.log(response);
                },
                error: function(error) {
                    console.log(error);
                }
            })
            form.reset();
            document.querySelector('#close').click();
        }

        function showPositionList(candidateId) {

            $.ajax({
                url: "{{ url('get-position-list') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: candidateId,
                },
                success: function(response) {
                    console.log(response)
                    if (response) {
                        $('.grid').html("");
                        $('.grid').html(response);
                    } else {
                        $('.grid').html(`<div align="center">
                <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                    background="transparent" speed="1" style="width: 300px; height: 300px;"
                    autoplay></lottie-player>
                </div>`);
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            })
        }

        function addToPipeline(id) {
            console.log(id);
            var array = [];
            var a = document.getElementsByClassName('positionId');
            for (var i = 0; i < a.length; i++) {
                if (a[i].checked == true) {
                    array.push(a[i].value);
                }
            }
            if (array.length !== 0) {
                console.log("add to pipeline");
                console.log(array);
                $.ajax({
                    url: "{{ url('add-candidate-to-multiple-pipeline') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        positionIds: array,
                        candidateId: id
                    },
                    success: function(response) {
                        console.log(response);
                    },
                    error: function(error) {
                        console.log(error);
                    }
                })
                location.reload(true);
            } else {
                console.log("retry");
            }
        }

        function showHistory(id) {
            $.ajax({
                url: "{{ url('get-candidate-history') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    candidateId: id
                },
                success: function(response) {
                    console.log(response);
                    if (response) {
                        $('.history').html("");
                        $('.history').html(response);
                    } else {
                        $('.grid').html(`<div align="center">
                <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                    background="transparent" speed="1" style="width: 300px; height: 300px;"
                    autoplay></lottie-player>
                </div>`);
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            })
        }

        function openDetails(candidate_id) {
            $.ajax({
                type: 'POST',
                url: "{{ url('candidate/details') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    candidate_id: candidate_id,
                    display_action_button: 1
                },
                success: function(response) {
                    $('#modal-section').html(response);
                    $('#rightModal').modal('show');
                }
            })
        }
    </script>

    <script>
        let searchTimer;

        function searchPosition(query) {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function() {
                $.ajax({
                    url: "{{ url('search-positions') }}",
                    type: "GET",
                    data: {
                        search: $('#searchQuery').val(),
                        position_id: $('#position_id').val()
                    },
                    success: function(response) {
                        $("#can_search_sec").html(response);
                    }
                });
            }, 300);
        }




        function allottedToOther(allottedUserId) {
            let uniqueArray = [...new Set(arrayOfIds)];
            if (!allottedUserId) {
                alert('Please select allotted user.');
                return;
            }

            if (uniqueArray.length === 0) {
                alert('Please select candidates.');
                $('#allotted_to').val('');
                return;
            }

            $.ajax({
                url: "{{ route('allotted_to_other') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    ids: uniqueArray,
                    allotted_to: allottedUserId
                },

                beforeSend: function() {
                    $('#allotted_to').prop('disabled', true);
                },

                success: function(response) {
                    if (response.status) {
                        alert(response.message);
                        arrayOfIds = [];
                        window.location.reload();
                    } else {
                        alert(response.message);
                        $('#allotted_to').val('');
                    }
                },

                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert(xhr.responseJSON?.message || 'Something went wrong!');
                    $('#allotted_to').val('');
                },
                complete: function() {
                    $('#allotted_to').prop('disabled', false);
                }
            });
        }
    </script>



@endsection
