@extends('partner_master.master')
@section('title', 'AI raman Related Candidates')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap">

    <style>
        /* ============================================================
                   AI RELATED CANDIDATES  —  premium "rc-" dashboard theme
                ============================================================ */
        .rc-wrap {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #1f9e86;
            --op-amber: #F6A609;
            --op-success: #2faa57;
            --op-danger: #FF4C61;
            --op-radius: 18px;

            --rc-bg: #f6f7fc;
            --rc-card: #ffffff;
            --rc-card-2: #f6f7fd;
            --rc-head: #1c1f2e;
            --rc-text: #2b2e3f;
            --rc-body: #6a7180;
            --rc-border: #ecedf6;
            --rc-track: #eef0f7;
            --rc-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
            --rc-shadow-lg: 0 1px 2px rgba(20, 25, 50, .05), 0 30px 60px -30px rgba(40, 45, 120, .45);
        }

        .rc-wrap h1,
        .rc-wrap h2,
        .rc-wrap h3,
        .rc-wrap h4,
        .rc-wrap h5,
        .rc-wrap h6,
        .rc-wrap strong,
        .rc-wrap b,
        .rc-wrap .rc-ring-val {
            color: #2c2e34;
            font-weight: 600;
            letter-spacing: -.2px;
            font-family: "Poppins", sans-serif !important;
        }

        .rc-wrap p,
        .rc-wrap span,
        .rc-wrap label,
        .rc-wrap small,
        .rc-wrap a,
        .rc-wrap button,
        .rc-wrap input {
            font-family: "Poppins", sans-serif !important;
        }

        .rc-wrap {
            padding: 24px;
            color: var(--rc-body);
            border-radius: 22px;
        }

        @keyframes rcFade {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .rc-anim {
            opacity: 0;
            animation: rcFade .55s cubic-bezier(.2, .7, .3, 1) forwards;
        }

        .rc-card {
            background: var(--rc-card);
            border: 1px solid var(--rc-border);
            border-radius: var(--op-radius);
            box-shadow: var(--rc-shadow);
        }

        .rc-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 24px;
            border-bottom: 1px solid var(--rc-border);
            background: linear-gradient(180deg, rgba(63, 62, 237, .035), transparent 70%);
            border-radius: var(--op-radius) var(--op-radius) 0 0;
        }

        .rc-topbar--gradient {
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            border-bottom: none;
        }

        .rc-topbar--gradient .rc-count,
        .rc-topbar--gradient .rc-count b {
            color: #fff;
        }

        .rc-topbar--gradient .rc-count-ic {
            background: rgba(255, 255, 255, .22);
            box-shadow: none;
        }

        .rc-found-badge {
            background: rgba(255, 255, 255, .22);
            color: #fff;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
        }

        .rc-count {
            display: inline-flex;
            align-items: center;
            gap: 13px;
            font-weight: 600;
            color: var(--rc-text);
            font-size: 15px;
            flex-wrap: wrap;
        }

        .rc-count .rc-count-ic {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            color: #fff;
            font-size: 18px;
            background: linear-gradient(135deg, #4b4bff, #6b6bff 55%, #8a7bff);
            box-shadow: 0 12px 22px -10px rgba(63, 62, 237, .75), inset 0 1px 0 rgba(255, 255, 255, .35);
        }

        .rc-count b {
            font-size: 22px;
            color: var(--op-primary);
            margin-left: 2px;
        }

        /* meta badges (client / openings) next to the "Position Details" label */
        .rc-meta-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 11px;
            border-radius: 999px;
            background: rgba(63, 62, 237, .08);
            margin-right: 5px;
            color: var(--op-primary);
            border: 1px solid rgba(63, 62, 237, .16);
        }

        .rc-meta-badge i {
            font-size: 11px;
        }

        .rc-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .rc-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border-radius: 11px;
            font-weight: 500;
            font-size: 12.5px;
            text-decoration: none;
            cursor: pointer;
            transition: transform .25s, box-shadow .25s, filter .25s;
            border: 1px solid var(--rc-border);
            background: var(--rc-card);
            color: var(--rc-text);
        }

        .rc-btn i {
            font-size: 14px;
        }

        .rc-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--rc-shadow);
            color: var(--rc-text);
        }

        .rc-btn--primary {
            background: linear-gradient(135deg, #4b4bff, #6b6bff);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 12px 22px -12px rgba(63, 62, 237, .85), inset 0 1px 0 rgba(255, 255, 255, .3);
        }

        .rc-btn--primary:hover {
            color: #fff;
            filter: brightness(1.04);
            box-shadow: 0 16px 26px -12px rgba(63, 62, 237, .9);
        }

        .rc-btn--success {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, #19a05a, #25c06d);
            box-shadow: 0 12px 22px -12px rgba(33, 160, 77, .8), inset 0 1px 0 rgba(255, 255, 255, .3);
        }

        .rc-btn--success:hover {
            color: #fff;
            filter: brightness(1.05);
        }

        .rc-btn--wira {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, #7c5cff, #a78bfa);
            box-shadow: 0 12px 22px -12px rgba(124, 92, 255, .8), inset 0 1px 0 rgba(255, 255, 255, .3);
        }

        .rc-btn--wira:hover {
            color: #fff;
            filter: brightness(1.06);
        }

        .rc-btn--danger {
            background: linear-gradient(135deg, #ff4c61, #ff7a8c) !important;
            color: #fff !important;
            border-color: transparent !important;
            box-shadow: 0 12px 22px -12px rgba(255, 76, 97, .8) !important;
        }

        #selectAll {
            background: linear-gradient(135deg, #2c3350, #434c73);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 12px 22px -12px rgba(44, 51, 80, .8), inset 0 1px 0 rgba(255, 255, 255, .18);
        }

        #selectAll:hover {
            filter: brightness(1.08);
            color: #fff;
        }

        .sendMail {
            background: linear-gradient(135deg, #ffb703, #ffcf3f) !important;
            color: #4a3500 !important;
            border-color: transparent !important;
            box-shadow: 0 12px 22px -12px rgba(246, 166, 9, .85), inset 0 1px 0 rgba(255, 255, 255, .5) !important;
        }

        .sendMail:hover {
            filter: brightness(1.04);
            color: #4a3500 !important;
        }

        .rc-selectall {
            display: none;
            align-items: center;
            gap: 10px;
            margin: 14px 24px 2px;
            background: rgba(63, 62, 237, .07);
            border: 1px solid rgba(63, 62, 237, .18);
            border-radius: 12px;
            padding: 12px 16px;
        }

        .rc-selectall input {
            width: 17px;
            height: 17px;
            accent-color: var(--op-primary);
            cursor: pointer;
        }

        .rc-selectall label {
            margin: 0;
            color: var(--rc-text);
            font-size: 13px;
            cursor: pointer;
        }

        .rc-badge-c {
            background: var(--op-primary);
            color: #fff;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .rc-chips {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
        }

        .rc-chip {
            position: relative;
            overflow: hidden;
            background: var(--rc-card-2);
            border: 1px solid var(--rc-border);
            border-radius: 14px;
            padding: 14px 16px 14px 19px;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }

        .rc-chip::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: var(--bar, var(--op-primary));
        }

        .rc-chip::after {
            content: "";
            position: absolute;
            right: -30px;
            top: -30px;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--bar, var(--op-primary));
            opacity: .05;
        }

        .rc-chip:hover {
            transform: translateY(-3px);
            box-shadow: var(--rc-shadow);
        }

        .rc-chip .lbl {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--rc-body);
            font-weight: 600;
            display: block;
            margin-bottom: 4px;
        }

        .rc-chip .val {
            margin: 0;
            font-size: 13.5px;
            color: var(--rc-text);
            font-weight: 600;
        }

        /* individual skill pills (inside the Skills chip) */
        .rc-skill-pill {
            display: inline-block;
            padding: 3px 9px;
            margin: 2px 3px 2px 0;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            background: rgba(124, 92, 255, .1);
            color: #6c4ff0;
            border: 1px solid rgba(124, 92, 255, .18);
        }

        .rc-search-title {
            font-size: 12px;
            margin-bottom: 12.5px;
            color: var(--rc-head);
            letter-spacing: .3px;
            font-family: "Poppins", sans-serif !important;
            font-weight: 500;
        }

        .rc-check {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 13px;
            cursor: pointer;
        }

        .rc-check input {
            width: 16px;
            height: 16px;
            accent-color: var(--op-primary);
            cursor: pointer;
        }

        .rc-check label {
            margin: 0;
            color: var(--rc-text);
            font-size: 12.5px;
            cursor: pointer;
            font-family: "Poppins", sans-serif !important;
        }

        .rc-field-lbl {
            font-size: 12.5px;
            color: var(--rc-body);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 500;
        }

        .rc-input {
            width: 100%;
            background: var(--rc-card-2);
            border: 1px solid var(--rc-border);
            border-radius: 11px;
            padding: 11px 14px;
            color: var(--rc-text);
            font-size: 12.5px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .rc-input:focus {
            border-color: var(--op-primary);
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12);
        }

        /* ---------- real-time score sliders ---------- */
        .rc-slider-block {
            margin-bottom: 18px;
            width: 37%;
        }

        .rc-slider-badge {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--op-primary);
            background: rgba(63, 62, 237, .1);
            padding: 2px 9px;
            border-radius: 999px;
        }

        .rc-slider {
            -webkit-appearance: none;
            appearance: none;
            width: 100%;
            height: 6px;
            border-radius: 999px;
            background: var(--rc-track);
            outline: none;
            margin-top: 6px;
        }

        .rc-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--op-primary);
            cursor: pointer;
            border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(63, 62, 237, .35);
            transition: transform .1s;
        }

        .rc-slider::-webkit-slider-thumb:hover {
            transform: scale(1.15);
        }

        .rc-slider::-moz-range-thumb {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--op-primary);
            cursor: pointer;
            border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(63, 62, 237, .35);
        }

        /* ---------- live search bar ---------- */
        .rc-searchbar {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 18px;
        }

        .rc-searchbar i {
            color: var(--rc-body);
            font-size: 15px;
        }

        .rc-searchbar input {
            border: none;
            background: transparent;
            flex: 1;
            font-size: 14px;
            color: var(--rc-text);
            outline: none;
            padding: 12px 0;
        }

        /* ---------- empty state ---------- */
        .rc-empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--rc-body);
        }

        .rc-empty i {
            font-size: 48px;
            color: var(--rc-border);
            margin-bottom: 14px;
        }

        /* ---------- candidate card ---------- */
        .rc-cand {
            position: relative;
            overflow: hidden;
            background: var(--rc-card);
            border: 1px solid var(--rc-border);
            border-radius: var(--op-radius);
            box-shadow: var(--rc-shadow);
            transition: transform .3s, box-shadow .3s, border-color .3s;
            margin-bottom: 20px;
            margin-bottom: 4%;
        }

        .rc-cand::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 6px;
            background: linear-gradient(var(--accent, var(--op-primary)), color-mix(in srgb, var(--accent, var(--op-primary)) 55%, #ffffff));
        }

        .rc-cand:hover {
            transform: translateY(-4px);
            box-shadow: var(--rc-shadow-lg);
            border-color: color-mix(in srgb, var(--accent, var(--op-primary)) 30%, var(--rc-border));
        }

        .rc-cand-inner {
            padding: 24px 28px;
        }

        .rc-cand-layout {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 0;
        }

        .rc-cand-left {
            flex: 0 0 90%;
            min-width: 250px;
            display: flex;
            gap: 14px;
            padding-right: 26px;
        }

        .rc-cand-middle {
            min-width: 270px;
            padding: 4px 0px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
            width: 95%;
            margin-top: 1%;
        }

        .rc-cand-right {
            flex: 1;
            width: 100%;
            min-width: 220px;
            padding-left: 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            display: flex;
            flex-direction: row-reverse;
        }

        @media (max-width: 1200px) {
            .rc-cand-layout {
                flex-direction: column;
                gap: 20px;
            }

            .rc-cand-left {
                padding-right: 0;
            }

            .rc-cand-middle {
                border-left: none;
                border-right: none;
                padding: 18px 0;
                border-top: 1px dashed var(--rc-border);
                border-bottom: 1px dashed var(--rc-border);
            }

            .rc-cand-right {
                padding-left: 0;
            }
        }

        .rc-cand-identity {
            min-width: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: start;
            justify-content: center;
            width: 50%;
        }

        .rc-cand-name {
            margin: 0 0 3px;
            font-size: 16.5px;
            display: inline;
        }

        .rc-cand-title {
            color: var(--rc-body);
            font-size: 13px;
            display: block;
            margin-top: 2px;
        }

        .rc-cand-badges {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .rc-cand-contact {
            display: flex;
            width: 99%;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 16px;
        }

        .rc-status-badge {
            font-size: 10.5px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: 1px solid transparent;
        }

        .rc-status-badge--whatsapp {
            background: rgba(37, 211, 102, .1);
            color: #1f9e56;
            border-color: rgba(37, 211, 102, .2);
        }

        .rc-status-badge--email {
            background: rgba(6, 182, 212, .1);
            color: #0891b2;
            border-color: rgba(6, 182, 212, .2);
        }

        .rc-ring-wrap {
            text-align: center;
        }

        .rc-ring {
            --p: 0;
            position: relative;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            margin: 0 auto;
            background: conic-gradient(var(--ring-c) calc(var(--p) * 1%), var(--rc-track) 0);
            filter: drop-shadow(0 4px 8px color-mix(in srgb, var(--ring-c, #3f3eed) 35%, transparent));
        }

        .rc-ring::before {
            content: "";
            position: absolute;
            inset: 6px;
            border-radius: 50%;
            background: var(--rc-card);
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, .06);
        }

        .rc-ring .rc-ring-val {
            position: relative;
            z-index: 1;
            font-size: 24px;
            font-weight: 700;
            color: var(--rc-head);
        }

        .rc-ring-lbl {
            display: block;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--rc-body);
            margin-top: 8px;
            font-weight: 600;
        }

        .rc-bars-grid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 85%;
        }

        .rc-bar {
            width: 22%;
        }

        .rc-pick {
            margin-top: 1.3%;
            margin-right: -1%;
            margin-left: 1%;
        }

        .rc-pref-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 18px;
        }

        .rc-pick {
            position: relative;
            flex-shrink: 0;
        }

        .rc-pick input {
            -webkit-appearance: none;
            appearance: none;
            width: 25px;
            height: 25px;
            border-radius: 30px;
            border: 2px solid #d7e6d3;
            background: var(--rc-card-2);
            cursor: pointer;
            transition: .2s;
            position: relative;
        }

        .rc-pick input:hover {
            border-color: var(--op-success);
        }

        .rc-pick input:checked {
            background: linear-gradient(135deg, #19a05a, #25c06d);
            border-color: transparent;
            box-shadow: 0 8px 16px -8px rgba(33, 160, 77, .8);
        }

        .rc-pick input:checked::after {
            content: "";
            position: absolute;
            left: 9px;
            top: 4px;
            width: 7px;
            height: 13px;
            border: solid #fff;
            border-width: 0 2.5px 2.5px 0;
            transform: rotate(45deg);
        }

        .rc-pill {
            border: none;
            border-radius: 4px;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: transform .25s, box-shadow .25s, filter .25s, border-color .25s, color .25s;
        }

        .rc-pill i {
            font-size: 12px;
        }

        .rc-pill--pipeline {
            background: var(--rc-card-2);
            box-shadow: 0 9px 12px -9px rgb(196 196 210 / 80%), inset 0 1px 0 rgb(253 253 253);
            border: 1px solid var(--rc-border);
            color: var(--rc-text);
        }

        .rc-pill--pipeline:hover {
            border-color: var(--op-teal);
            color: var(--op-teal);
            transform: translateY(-2px);
        }

        .rc-pill--details {
            background: linear-gradient(135deg, #4b4bff, #6b6bff);
            color: #fff;
            box-shadow: 0 12px 20px -12px rgba(63, 62, 237, .8), inset 0 1px 0 rgba(255, 255, 255, .3);
        }

        .rc-pill--details:hover {
            color: #fff;
            transform: translateY(-2px);
            filter: brightness(1.05);
        }

        .rc-pill--success {
            background: linear-gradient(135deg, #19a05a, #25c06d) !important;
            color: #fff !important;
        }

        .rc-quick-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid var(--rc-border);
            background: var(--rc-card-2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 9px 12px -9px rgb(196 196 210 / 80%), inset 0 1px 0 rgb(253 253 253);
            transition: .2s;
            color: var(--rc-text);
            font-size: 13px;
        }

        .rc-quick-btn:hover {
            transform: translateY(-2px);
        }

        .rc-quick-btn--email:hover {
            background: #06b6d4;
            color: #fff;
        }

        .rc-quick-btn--whatsapp:hover {
            background: #25d366;
            color: #fff;
        }

        .rc-avatar {
            position: relative;
            width: 60px;
            height: 60px;
            border-radius: 18px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            font-size: 20px;
            font-weight: 700;
            box-shadow: 0 12px 22px -10px rgba(63, 62, 237, .35), inset 0 1px 0 rgba(255, 255, 255, .35);
        }

        .rc-info {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .rc-info .ic {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .ic--blue {
            background: rgba(63, 62, 237, .10);
            color: #4b4bff;
        }

        .ic--teal {
            background: rgba(51, 184, 159, .14);
            color: #1f9e86;
        }

        .ic--amber {
            background: rgba(246, 166, 9, .15);
            color: #d98a00;
        }

        .ic--rose {
            background: rgba(255, 76, 97, .12);
            color: #f0445a;
        }

        .rc-info .lbl {
            font-size: 11px;
            color: var(--rc-body);
            display: block;
            font-weight: 500;
            margin-bottom: 1px;
        }

        .rc-info .val {
            font-size: 13px;
            color: var(--rc-text);
            margin: 0;
            font-weight: 500;
            word-break: break-word;
        }

        .rc-bar .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .rc-bar .top h6 {
            margin: 0;
            font-size: 12px;
            color: #32363f;
            font-weight: 500;
        }

        .rc-bar .top .pct {
            font-size: 12.5px;
            font-weight: 600;
            color: #2f3036;
        }

        .rc-bar .track {
            height: 7px;
            border-radius: 8px;
            background: var(--rc-track);
            overflow: hidden;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, .06);
        }

        .rc-bar .fill {
            height: 100%;
            border-radius: 8px;
            transition: width .6s cubic-bezier(.2, .7, .3, 1);
        }

        .fill--pos {
            background: linear-gradient(90deg, #4b4bff, #6b6bff);
        }

        .fill--skl {
            background: linear-gradient(90deg, #7c5cff, #a78bfa);
        }

        .fill--loc {
            background: linear-gradient(90deg, #f6a609, #ffc24c);
        }

        .fill--exp {
            background: linear-gradient(90deg, #19a05a, #3fd6b9);
        }

        .rc-actions-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 40%;
        }

        .rc-pagination .pagination {
            gap: 6px;
            flex-wrap: wrap;
        }

        .rc-pagination .page-link {
            border-radius: 11px !important;
            border: 1px solid var(--rc-border);
            color: var(--rc-text);
            background: var(--rc-card);
            font-family: "Poppins", sans-serif !important;
            padding: 8px 14px;
        }

        .rc-pagination .page-item.active .page-link {
            background: var(--op-primary);
            border-color: var(--op-primary);
            color: #fff;
            box-shadow: 0 10px 18px -10px rgba(63, 62, 237, .8);
        }

        /* ---------- floating bulk toolbar ---------- */
        .rc-floating {
            width: 60%;
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translate(-50%, 120px);
            background: linear-gradient(135deg, #232a41, #1e2439);
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 999px;
            padding: 16px 26px;
            z-index: 1000;
            box-shadow: 0 20px 44px -20px rgba(20, 20, 60, .6);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .rc-floating.active {
            transform: translate(-50%, 0);
        }

        .rc-floating-badge {
            background: var(--op-primary-2);
            color: #69ff0e;
            font-weight: 700;
            font-size: 18px;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 991px) {
            .rc-chips {
                grid-template-columns: repeat(2, 1fr);
            }

            .rc-bars-grid {
                grid-template-columns: 1fr;
            }
        }

        .positionDetails {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .inboxMatching {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            margin-top: 40px !important;
            justify-content: space-between;
        }

        .innerCriteria {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        /* ============================================================
               Wira AI call modals — rc- themed (self-contained variables)
            ============================================================ */
        .rc-modal {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --rc-card: #ffffff;
            --rc-card-2: #f6f7fd;
            --rc-head: #1c1f2e;
            --rc-text: #2b2e3f;
            --rc-body: #6a7180;
            --rc-border: #ecedf6;
            --rc-shadow-lg: 0 1px 2px rgba(20, 25, 50, .05), 0 30px 60px -30px rgba(40, 45, 120, .45);
        }

        .rc-modal,
        .rc-modal * {
            font-family: "Poppins", sans-serif !important;
        }

        .rc-modal .modal-content {
            border: 1px solid var(--rc-border);
            border-radius: 20px;
            box-shadow: var(--rc-shadow-lg);
            overflow: hidden;
            height: 93vh;
        }

        .rc-modal .modal-header {
            background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            border-bottom: none;
            padding: 20px 26px;
        }

        .rc-modal .modal-header .modal-title {
            color: #fff;
            font-weight: 500;
            font-size: 16px;
            display: flex;
            align-items: center;
        }

        .rc-modal .modal-header .modal-title i {
            color: #fff;
        }

        .rc-modal .btn-close {
            filter: invert(1) brightness(2);
            opacity: .85;
        }

        .rc-modal .btn-close:hover {
            opacity: 1;
        }

        .rc-modal .modal-body {
            padding: 16px 28px;
            background: var(--rc-card);
            padding-bottom: 0;
        }

        .rc-modal .form-label {
            font-size: 12px;
            letter-spacing: .3px;
            font-weight: 500;
            color: #4343d0 !important;
            margin-bottom: 6px;
        }

        .rc-modal .form-control {
            background: var(--rc-card-2);
            border: 1px solid var(--rc-border);
            border-radius: 11px;
            padding: 11px 14px;
            color: var(--rc-text);
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .rc-modal .form-control:focus {
            border-color: var(--op-primary);
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12);
            outline: none;
        }

        .rc-modal .form-control[readonly] {
            background: #eef0f7;
            color: #232832;
            font-weight: 500;
            letter-spacing: 0.25px;
        }

        .rc-modal small.text-muted {
            color: #222c40 !important;
            font-size: 12px;
            line-height: 1.5;
            display: block;
            margin-top: 6px;
        }

        .rc-modal code {
            background: rgba(63, 62, 237, .08);
            color: var(--op-primary);
            padding: 1px 6px;
            border-radius: 6px;
            font-size: 11.5px;
        }

        .rc-modal .alert-info {
            background: rgba(63, 62, 237, .06);
            border: 1px solid rgba(63, 62, 237, .18);
            color: var(--rc-text);
            border-radius: 12px;
            font-size: 13px;
        }

        .rc-modal .alert-info strong {
            color: var(--op-primary);
        }

        .rc-modal #bulk_candidate_count {
            color: var(--op-primary);
            font-weight: 700;
        }

        .rc-modal .modal-footer {
            border-top: 1px solid var(--rc-border);
            background: var(--rc-card-2);
            padding: 8px 26px;
        }

        .rc-modal .rc-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 11px;
            font-weight: 500;
            font-size: 13px;
            cursor: pointer;
            border: 1px solid var(--rc-border);
            background: var(--rc-card);
            color: var(--rc-text);
            transition: transform .2s, box-shadow .2s, filter .2s;
        }

        .rc-modal .rc-btn:hover {
            transform: translateY(-2px);
        }

        .rc-modal .rc-btn--wira {
            background: linear-gradient(135deg, #7c5cff, #a78bfa);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 12px 22px -12px rgba(124, 92, 255, .8), inset 0 1px 0 rgba(255, 255, 255, .3);
        }

        .rc-modal .rc-btn--wira:hover {
            color: #fff;
            filter: brightness(1.06);
        }

        .btn-close:before {
            display: none;
        }

        .openingsName {
            width: 100%;
        }

        #wiraCallForm {
            height: 100%;
            overflow-y: auto;
        }
    </style>

    <div class="content-body">
        <div class="rc-wrap">

            {{-- ============ POSITION DETAILS + ADVANCED FILTER ============ --}}
            <div class="row g-4 positionDetails">
                <div class="col-xl-12 col-lg-12 d-flex" style="width: 98%;">
                    <div class="rc-card rc-anim w-100 d-flex flex-column" style="animation-delay:.04s">
                        <div class="rc-topbar">
                            <div class="rc-count">
                                <span class="rc-count-ic"><i class="fa-solid fa-briefcase"></i></span>
                                <div class="positionDetail">
                                    <h1 style="font-size: 19px;">Position Details</h1>
                                    <div class="openingsName">
                                        <span class="rc-meta-badge">
                                            <i class="fa-solid fa-building"></i>
                                            {{ $position->findClientGet->name ?? ($position->clientname ?? 'White Force') }}
                                        </span>
                                        @if (!empty($position->openings))
                                            <span class="rc-meta-badge">
                                                <i class="fa-solid fa-users"></i> {{ $position->openings }} Openings
                                            </span>
                                        @endif
                                    </div>
                                </div>


                            </div>
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div>
                                    <span style="font-size:13px;">Selected:</span>
                                    <strong style="color:var(--op-primary); margin-left:4px;"
                                        id="selection-count">0</strong>
                                </div>

                                <div class="rc-actions">
                                    <button class="rc-btn" id="selectAll" onclick="selectAllCandidate()">
                                        <i class="fa-solid fa-check-double"></i> Select All
                                    </button>

                                    <form action="" method="POST" style="display: none;" id="bulkActionForm">
                                        @csrf
                                        <input type="hidden" name="selectedCandidate[]" id="selectedCandidate">
                                        <input type="hidden" name="positionId" id="positionId" value="{{ $position->id }}">
                                    </form>

                                    <button type="button" class="rc-btn sendMail" onclick="sendBulkMail()">
                                        <i class="fa-solid fa-paper-plane"></i> Send Mail
                                    </button>

                                    <button type="button" class="rc-btn rc-btn--success" onclick="sendWhatsApp()">
                                        <i class="fa-brands fa-whatsapp"></i> Send WhatsApp
                                    </button>

                                    @if (optional(Auth::user())->is_wira_call_allowed == 1)
                                        <button type="button" class="rc-btn rc-btn--wira"
                                            onclick="openBulkWiraCallModal()">
                                            <i class="fa-solid fa-phone"></i> Bulk AI Call
                                        </button>
                                    @endif

                                    <a class="rc-btn rc-btn--primary"
                                        href="{{ url('related_candidate/view-mail-revert/') . '/' . $position->id }}"
                                        target="_blank">
                                        <i class="fa-solid fa-reply-all"></i> Reverts
                                    </a>
                                </div>
                            </div>

                            <div id="select_all_option" class="rc-selectall">
                                <input type="checkbox" name="select_all_candidates" id="select_all_candidates"
                                    onchange="selectCandidateFromALlPages(this)">
                                <label for="select_all_candidates">
                                    Select all <span class="rc-badge-c">{{ count($all_searched_candidate_ids) }}</span>
                                    candidates across all paginated pages
                                </label>
                            </div>
                        </div>
                        <div class="card-body p-4 flex-grow-1 d-flex flex-column justify-content-between">
                            <div class="rc-chips">
                                <div class="rc-chip" style="--bar:#3F3EED">
                                    <span class="lbl">Position</span>
                                    <p class="val">{{ ucwords(strtolower($position->position_name)) }}</p>
                                </div>
                                <div class="rc-chip" style="--bar:#33B89F">
                                    <span class="lbl">Industry</span>
                                    <p class="val">{{ $position->industry ?? 'N/A' }}</p>
                                </div>
                                <div class="rc-chip" style="--bar:#F6A609">
                                    <span class="lbl">Education</span>
                                    <p class="val">{{ $position->edu_qualification ?? 'N/A' }}</p>
                                </div>
                                <div class="rc-chip" style="--bar:#6b6bff">
                                    <span class="lbl">Experience</span>
                                    <p class="val">{{ $position->min_year_exp }} - {{ $position->max_year_exp }} yrs</p>
                                </div>
                                <div class="rc-chip" style="--bar:#FF4C61">
                                    <span class="lbl">Locations</span>
                                    <p class="val">{{ $position->locations ?? 'N/A' }}</p>
                                </div>
                                <div class="rc-chip" style="--bar:#7c5cff">
                                    <span class="lbl">Skills</span>
                                    @php
                                        $rawPosSkills = $position->skill_set ?? 'N/A';
                                        if (is_string($rawPosSkills) && str_starts_with(trim($rawPosSkills), '[')) {
                                            $decoded = json_decode($rawPosSkills, true);
                                            if (is_array($decoded)) {
                                                $rawPosSkills = implode(', ', $decoded);
                                            }
                                        }
                                        $skillArr = array_filter(array_map('trim', explode(',', $rawPosSkills)));
                                    @endphp
                                    @if (count($skillArr) > 0)
                                        <div style="margin-top:3px;">
                                            @foreach ($skillArr as $sk)
                                                <span class="rc-skill-pill">{{ $sk }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="val" style="font-size:12px;">N/A</p>
                                    @endif
                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                <div class="col-xl-12 col-lg-12 d-flex" style="width: 98%;">
                    <div class="rc-card rc-anim w-100 d-flex flex-column" style="animation-delay:.08s">
                        <div class="rc-topbar rc-topbar--gradient">
                            <div class="rc-count">
                                <span class="rc-count-ic"><i class="fa-solid fa-sliders"></i></span>
                                Advanced AI Matching Filter
                            </div>
                            <span class="rc-found-badge">Found: {{ $total_candidate_count ?? 0 }}</span>
                        </div>

                        <div class="card-body p-4 flex-grow-1">
                            <form method="GET" action="">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <div class="rc-field-lbl">Designation / Title Search</div>
                                        <input type="text" name="search_title" class="rc-input"
                                            placeholder="e.g. Sales Executive, Java Developer..."
                                            value="{{ $request->search_title ?? '' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="rc-field-lbl">Target City / Location</div>
                                        <input type="text" name="filter_location" class="rc-input"
                                            placeholder="e.g. Mumbai, Delhi, Remote..."
                                            value="{{ $request->filter_location ?? '' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <div class="rc-field-lbl">Industry Filter</div>
                                        <input type="text" name="filter_industry" class="rc-input"
                                            placeholder="e.g. IT, Logistics, Retail..."
                                            value="{{ $request->filter_industry ?? '' }}">
                                    </div>
                                    <div class="col-md-4">
                                        <div class="rc-field-lbl">Exp Range (Years)</div>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="number" name="min_exp" class="rc-input" placeholder="Min"
                                                min="0" value="{{ $request->min_exp ?? '' }}">
                                            <span style="color:var(--rc-body);">-</span>
                                            <input type="number" name="max_exp" class="rc-input" placeholder="Max"
                                                min="0" value="{{ $request->max_exp ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="rc-field-lbl">Wira AI Call Status</div>
                                        <select name="call_status" class="rc-input">
                                            <option value="">All Candidates</option>
                                            <option value="not_called"
                                                {{ ($request->call_status ?? '') == 'not_called' ? 'selected' : '' }}>Not
                                                Called Yet</option>
                                            <option value="initiated"
                                                {{ ($request->call_status ?? '') == 'initiated' ? 'selected' : '' }}>
                                                Initiated / Pending</option>
                                            <option value="completed"
                                                {{ ($request->call_status ?? '') == 'completed' ? 'selected' : '' }}>
                                                Completed / Answered</option>
                                            <option value="interested"
                                                {{ ($request->call_status ?? '') == 'interested' ? 'selected' : '' }}>
                                                Interested Candidates</option>
                                            <option value="busy"
                                                {{ ($request->call_status ?? '') == 'busy' ? 'selected' : '' }}>Busy
                                                Candidates</option>
                                            <option value="failed"
                                                {{ ($request->call_status ?? '') == 'failed' ? 'selected' : '' }}>Failed /
                                                No Answer</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row inboxMatching">
                                    <div class="col-md-12 innerCriteria">
                                        <div class="rc-search-title">Match Criteria Filters</div>

                                        <div class="rc-check">
                                            <input type="checkbox" id="pref_location" name="pref_location"
                                                value="1" {{ !empty($request->pref_location) ? 'checked' : '' }}>
                                            <label for="pref_location"><i class="fa fa-location-dot me-1"
                                                    style="color:var(--op-primary);"></i> Preferred Location</label>
                                        </div>
                                        <div class="rc-check">
                                            <input type="checkbox" id="current_location" name="current_location"
                                                value="1" {{ !empty($request->current_location) ? 'checked' : '' }}>
                                            <label for="current_location"><i class="fa fa-map-pin me-1"
                                                    style="color:var(--op-danger);"></i> Current Location</label>
                                        </div>
                                        <div class="rc-check">
                                            <input type="checkbox" id="education" name="education" value="1"
                                                {{ !empty($request->education) ? 'checked' : '' }}>
                                            <label for="education"><i class="fa fa-graduation-cap me-1"
                                                    style="color:var(--op-amber);"></i> Matches Education</label>
                                        </div>
                                        <div class="rc-check">
                                            <input type="checkbox" id="expected_salary" name="expected_salary"
                                                value="1" {{ !empty($request->expected_salary) ? 'checked' : '' }}>
                                            <label for="expected_salary"><i class="fa fa-indian-rupee-sign me-1"
                                                    style="color:var(--op-success);"></i> Matches Budget Range</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12 innerCriteria">
                                        <div class="rc-search-title">Score Ranges (Real-Time)</div>

                                        <div class="rc-slider-block">
                                            <label class="rc-field-lbl">Overall Percentage Match
                                                <span class="rc-slider-badge"
                                                    id="overall-val">{{ !empty($request->overall_percentage) ? $request->overall_percentage : '30' }}%</span>
                                            </label>
                                            <input type="range" id="overall-slider-input" name="overall_percentage"
                                                class="rc-slider" min="30" max="100"
                                                value="{{ !empty($request->overall_percentage) ? $request->overall_percentage : '30' }}"
                                                oninput="document.getElementById('overall-val').innerText = this.value + '%'; liveFilterByScores();">
                                        </div>

                                        <div class="rc-slider-block">
                                            <label class="rc-field-lbl">Skills Match Score
                                                <span class="rc-slider-badge"
                                                    id="skills-val">{{ !empty($request->skill_percentage) ? $request->skill_percentage : '0' }}%</span>
                                            </label>
                                            <input type="range" id="skills-slider-input" name="skill_percentage"
                                                class="rc-slider" min="0" max="100"
                                                value="{{ !empty($request->skill_percentage) ? $request->skill_percentage : '0' }}"
                                                oninput="document.getElementById('skills-val').innerText = this.value + '%'; liveFilterByScores();">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4 g-2">
                                    <div class="col-md-8">
                                        <button type="submit" class="rc-btn rc-btn--primary w-100"
                                            style="justify-content:center;">
                                            <i class="fa fa-search me-1"></i> Apply Advanced Filters
                                        </button>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="{{ url('new_related_candidate/' . $position->id) }}"
                                            class="rc-btn w-100" style="justify-content:center;">
                                            Reset Filters
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============ LIVE SEARCH ============ --}}
            <div class="rc-card  col-xl-11" style="animation-delay:.1s; margin: 30px auto;">
                <div class="rc-searchbar">
                    <i class="fa fa-search"></i>
                    <input type="text" id="candidateSearchInput"
                        placeholder="Type name, title, preferred location, or specific skills to instantly search the list..."
                        onkeyup="liveFilterByScores();">
                </div>
            </div>


            {{-- ============ TOP 20 HIGH SCORE CANDIDATES ============ --}}

            <div class="rc-card mb-4" style="width:98%; margin:20px auto;">
                <div class="rc-topbar rc-topbar--gradient">
                    <div class="rc-count">
                        <span class="rc-count-ic">
                            <i class="fa-solid fa-trophy"></i>
                        </span>
                        Top 20 High Score Candidates
                    </div>

                    <span class="rc-found-badge">
                        {{ $top20Candidates->count() }} Candidates
                    </span>
                </div>

                <div class="card-body p-3">
                    @forelse($top20Candidates as $index => $candidate)
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 p-3 mb-2"
                            style="border:1px solid #e5e7eb; border-radius:12px; background:#fff;">

                            {{-- Candidate Details --}}
                            <div class="d-flex align-items-center gap-3">

                                <div
                                    style="
                        width:38px;
                        height:38px;
                        border-radius:50%;
                        background:#eef2ff;
                        color:#4338ca;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-weight:700;">
                                    {{ $index + 1 }}
                                </div>

                                <div>
                                    <h6 class="mb-1" style="font-weight:700;color:#1e293b;">
                                        {{ ucwords(strtolower($candidate->name ?? 'Candidate')) }}
                                    </h6>

                                    <div style="font-size:12px;color:#64748b;">
                                        {{ $candidate->current_title ?? 'N/A' }}
                                    </div>

                                    <div style="font-size:12px;color:#64748b;">
                                        <i class="fa-solid fa-location-dot"></i>
                                        {{ $candidate->current_location ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>

                            {{-- Match Score --}}
                            <div class="text-center">
                                <div
                                    style="
                        font-size:24px;
                        font-weight:800;
                        color:{{ $candidate->overall_percentage >= 75 ? '#16a34a' : '#3F3EED' }};">
                                    {{ $candidate->overall_percentage }}%
                                </div>
                                <small style="color:#64748b;">Overall Match</small>
                            </div>

                            {{-- Score Details --}}
                            <div style="min-width:180px;font-size:12px;">

                                <div class="d-flex justify-content-between">
                                    <span>Role</span>
                                    <strong>{{ $candidate->position_percentage }}%</strong>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <span>Skills</span>
                                    <strong>{{ $candidate->skills_percentage }}%</strong>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <span>Location</span>
                                    <strong>{{ $candidate->location_percentage }}%</strong>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <span>Experience</span>
                                    <strong>{{ $candidate->experience_percentage }}%</strong>
                                </div>
                            </div>

                            {{-- Profile Button --}}
                            <button type="button" class="rc-btn rc-btn--primary" data-toggle="modal"
                                data-target="#candidates" onclick="openDetails('{{ $candidate->id }}');">
                                <i class="fa-regular fa-id-card"></i> Profile
                            </button>

                        </div>

                    @empty

                        <div class="text-center p-4">
                            <i class="fa-solid fa-users" style="font-size:30px;color:#94a3b8;"></i>
                            <p class="mt-2 mb-0">No high-score candidates found.</p>
                        </div>
                    @endforelse
                </div>
            </div>


            {{-- ============ CANDIDATES LISTING ============ --}}
            <div id="candidates-list-container" class="col-xl-11"
                style="animation-delay:.1s; margin: 10px auto;width: 98%;">

                @if ($searched_candidate->isEmpty())
                    <div class="rc-card rc-empty" id="no-candidates-card">
                        <i class="fa-solid fa-folder-open"></i>
                        <h5>No candidates found matching the selected filters.</h5>
                        <p class="text-muted mb-0">Try adjusting the match score sliders or toggling the locations
                            switches.</p>
                    </div>
                @endif

                @foreach ($searched_candidate as $candidate)
                    @php
                        $accentColor = '#8a93a3';
                        $avatarBg = 'linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%)';
                        $avatarColor = '#475569';

                        if ($candidate->overall_percentage >= 75) {
                            $accentColor = '#2faa57';
                            $avatarBg = 'linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%)';
                            $avatarColor = '#065f46';
                        } elseif ($candidate->overall_percentage >= 60) {
                            $accentColor = '#3F3EED';
                            $avatarBg = 'linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%)';
                            $avatarColor = '#1e40af';
                        } elseif ($candidate->overall_percentage >= 45) {
                            $accentColor = '#F6A609';
                            $avatarBg = 'linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%)';
                            $avatarColor = '#92400e';
                        }

                        $monogram = 'C';
                        if (!empty($candidate->name)) {
                            $words = explode(' ', trim($candidate->name));
                            $monogram = strtoupper(substr($words[0], 0, 1));
                            if (count($words) > 1 && !empty($words[count($words) - 1])) {
                                $monogram .= strtoupper(substr($words[count($words) - 1], 0, 1));
                            }
                        }
                    @endphp

                    <div class="candidate-card-container" data-id="{{ $candidate->id }}"
                        data-name="{{ $candidate->name }}"
                        data-title="{{ $candidate->current_title ?? 'Software Professional' }}"
                        data-locations="{{ ($candidate->preferred_location ?? '') . ' ' . ($candidate->current_location ?? '') }}"
                        data-skills="{{ $candidate->skills ?? '' }}" data-overall="{{ $candidate->overall_percentage }}"
                        data-skills-pct="{{ $candidate->skills_percentage }}">

                        <div class="rc-cand rc-anim" style="--accent: {{ $accentColor }}; animation-delay:.06s">
                            <div class="rc-cand-inner">
                                <div class="rc-cand-layout">

                                    {{-- LEFT: identity + primary contact --}}
                                    <div class="rc-cand-left">


                                        <div class="rc-avatar"
                                            style="background: {{ $avatarBg }}; color: {{ $avatarColor }};">
                                            {{ $monogram }}
                                        </div>

                                        <div class="rc-cand-identity">
                                            <h5 class="rc-cand-name text-truncate" title="{{ $candidate->name }}">
                                                {{ ucwords(strtolower($candidate->name)) }}</h5>
                                            <span class="rc-cand-title text-truncate d-block"
                                                title="{{ $candidate->current_title ?? 'Software Developer' }}">
                                                {{ ucwords(strtolower($candidate->current_title ?? 'Software Developer')) }}
                                            </span>

                                            @if (!empty($candidate->last_whatsapp_sent) || !empty($candidate->last_mail_sent))
                                                <div class="rc-cand-badges">
                                                    @if (!empty($candidate->last_whatsapp_sent))
                                                        <span class="rc-status-badge rc-status-badge--whatsapp"
                                                            title="Last WhatsApp send date">
                                                            <i class="fa-brands fa-whatsapp"></i>
                                                            {{ $candidate->last_whatsapp_sent }}
                                                        </span>
                                                    @endif
                                                    @if (!empty($candidate->last_mail_sent))
                                                        <span class="rc-status-badge rc-status-badge--email"
                                                            title="Last Email send date">
                                                            <i class="fa fa-envelope"></i>
                                                            {{ $candidate->last_mail_sent }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif


                                        </div>


                                        <div class="rc-actions-row">
                                            <span class="rc-pill rc-pill--details" data-toggle="modal"
                                                data-target="#candidates" onclick="openDetails('{{ $candidate->id }}');">
                                                <i class="fa-regular fa-id-card"></i> Profile
                                            </span>

                                            <span class="rc-pill rc-pill--pipeline"
                                                id="addToPipelineLink-{{ $candidate->id }}"
                                                onclick="addCandidateToPipeline('{{ $candidate->id }}', this)">
                                                <i class="fa fa-plus"></i> Pipeline
                                            </span>

                                            <span class="rc-quick-btn rc-quick-btn--email"
                                                onclick="sendIndividualMail('{{ $candidate->id }}', {{ $candidate->overall_percentage }}, this)"
                                                title="Send Email Shortlist Invite">
                                                <i class="fa-regular fa-envelope"></i>
                                            </span>

                                            <span class="rc-quick-btn rc-quick-btn--whatsapp"
                                                onclick="sendIndividualWhatsApp('{{ $candidate->id }}', {{ $candidate->overall_percentage }}, this)"
                                                title="Send WhatsApp Shortlist Invite">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </span>

                                            @if (optional(Auth::user())->is_wira_call_allowed == 1)
                                                @php
                                                    $latestCall = $candidate->wiraCalls->sortByDesc('id')->first();
                                                @endphp
                                                <div id="wira-call-cell-{{ $candidate->id }}"
                                                    data-call-id="{{ $latestCall ? $latestCall->call_id : '' }}"
                                                    data-candidate-id="{{ $candidate->id }}"
                                                    class="d-inline-flex align-items-center gap-2 wira-call-container">
                                                    @if ($latestCall)
                                                        @php
                                                            $statusBadgeClass = 'badge-secondary';
                                                            if ($latestCall->status === 'initiated') {
                                                                $statusBadgeClass = 'badge-warning text-dark';
                                                            } elseif (
                                                                in_array($latestCall->status, [
                                                                    'in_progress',
                                                                    'finalizing',
                                                                ])
                                                            ) {
                                                                $statusBadgeClass = 'badge-info';
                                                            } elseif ($latestCall->status === 'completed') {
                                                                $statusBadgeClass = 'badge-success';
                                                            } elseif ($latestCall->status === 'failed') {
                                                                $statusBadgeClass = 'badge-danger';
                                                            } elseif ($latestCall->status === 'no_answer') {
                                                                $statusBadgeClass = 'badge-dark';
                                                            }
                                                        @endphp
                                                        <span class="badge {{ $statusBadgeClass }} cursor-pointer"
                                                            onclick="viewWiraCallDetails('{{ $latestCall->call_id }}')"
                                                            style="font-size: 11px; padding: 6px 10px; border-radius: 999px; cursor:pointer;"
                                                            title="Click to view call details">
                                                            {{ ucwords(str_replace('_', ' ', $latestCall->status)) }}
                                                        </span>
                                                        @if (in_array($latestCall->status, ['initiated', 'in_progress', 'finalizing']))
                                                            <span class="rc-quick-btn"
                                                                onclick="refreshWiraCallStatus('{{ $latestCall->call_id }}', {{ $candidate->id }})"
                                                                title="Refresh status">
                                                                <i class="fa fa-refresh"></i>
                                                            </span>
                                                        @endif
                                                        @if (in_array($latestCall->status, ['completed', 'failed', 'no_answer']))
                                                            <span class="rc-pill rc-pill--success"
                                                                onclick="openWiraCallModal({{ $candidate->id }}, '{{ addslashes($candidate->name) }}', '{{ $candidate->mobile }}')"
                                                                title="Call again to re-screen candidate">
                                                                <i class="fa fa-redo"></i> Call Again
                                                            </span>
                                                        @endif
                                                    @else
                                                        <span class="rc-pill rc-pill--wira"
                                                            style="background: linear-gradient(135deg, #4faf48, #488443);
                                                                color: #fff;
                                                                box-shadow: 0 12px 20px -12px rgba(63, 62, 237, .8), inset 0 1px 0 rgba(255, 255, 255, .3);"
                                                            onclick="openWiraCallModal({{ $candidate->id }}, '{{ addslashes($candidate->name) }}', '{{ $candidate->mobile }}')"
                                                            title="Initiate AI Voice Screening Call">
                                                            <i class="fa fa-phone"></i> AI Call
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                        <label class="rc-pick mb-0">
                                            <input type="checkbox" class="candidateForSearch"
                                                value="{{ $candidate->id }}__{{ $candidate->overall_percentage }}"
                                                name="checkAllCandidate" onchange="selectedCandidate(this)">
                                        </label>
                                    </div>

                                    {{-- MIDDLE: match score --}}
                                    <div class="rc-cand-middle">
                                        <div class="rc-cand-contact">
                                            <div class="rc-info">
                                                <span class="ic ic--blue"><i class="fa-regular fa-envelope"></i></span>
                                                <div class="text-truncate">
                                                    <span class="lbl">Email</span>
                                                    <p class="val text-truncate" title="{{ $candidate->email }}">
                                                        {{ $candidate->email ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <div class="rc-info">
                                                <span class="ic ic--teal"><i
                                                        class="fa-solid fa-mobile-screen-button"></i></span>
                                                <div class="text-truncate">
                                                    <span class="lbl">Mobile</span>
                                                    <p class="val text-truncate" title="{{ $candidate->mobile }}">
                                                        {{ $candidate->mobile ?? 'N/A' }}</p>
                                                </div>
                                            </div>

                                            <div class="rc-info">
                                                <span class="ic ic--blue"><i class="fa-regular fa-paper-plane"></i></span>
                                                <div class="text-truncate">
                                                    <span class="lbl">Preferred Location</span>
                                                    <p class="val text-truncate">
                                                        {{ Str::limit($candidate->preferred_location ?? 'Anywhere', 26) }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="rc-info">
                                                <span class="ic ic--rose"><i
                                                        class="fa-solid fa-map-location-dot"></i></span>
                                                <div class="text-truncate">
                                                    <span class="lbl">Current Location</span>
                                                    <p class="val text-truncate">
                                                        {{ Str::limit($candidate->current_location ?? 'N/A', 26) }}</p>
                                                </div>
                                            </div>
                                            <div class="rc-info">
                                                <span class="ic ic--amber"><i
                                                        class="fa-solid fa-indian-rupee-sign"></i></span>
                                                <div class="text-truncate">
                                                    <span class="lbl">Expected Salary</span>
                                                    <p class="val text-truncate">
                                                        {{ $candidate->expected_salary ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- RIGHT: preferences + actions --}}
                                    <div class="rc-cand-right">
                                        <div class="rc-ring-wrap">
                                            <div class="rc-ring"
                                                style="--p: {{ $candidate->overall_percentage }}; --ring-c: {{ $accentColor }};">
                                                <span class="rc-ring-val">{{ $candidate->overall_percentage }}%</span>
                                            </div>
                                            <span class="rc-ring-lbl">Overall Match</span>
                                        </div>

                                        <div class="rc-bars-grid">
                                            <div class="rc-bar">
                                                <div class="top">
                                                    <h6><i class="fa fa-briefcase me-1"></i>Role</h6><span
                                                        class="pct">{{ $candidate->position_percentage }}%</span>
                                                </div>
                                                <div class="track">
                                                    <div class="fill fill--pos"
                                                        style="width: {{ $candidate->position_percentage }}%"></div>
                                                </div>
                                            </div>
                                            <div class="rc-bar">
                                                <div class="top">
                                                    <h6><i class="fa fa-code me-1"></i>Skills</h6><span
                                                        class="pct">{{ $candidate->skills_percentage }}%</span>
                                                </div>
                                                <div class="track">
                                                    <div class="fill fill--skl"
                                                        style="width: {{ $candidate->skills_percentage }}%"></div>
                                                </div>
                                            </div>
                                            <div class="rc-bar">
                                                <div class="top">
                                                    <h6><i class="fa fa-location-dot me-1"></i>Location</h6><span
                                                        class="pct">{{ $candidate->location_percentage }}%</span>
                                                </div>
                                                <div class="track">
                                                    <div class="fill fill--loc"
                                                        style="width: {{ $candidate->location_percentage }}%"></div>
                                                </div>
                                            </div>
                                            <div class="rc-bar">
                                                <div class="top">
                                                    <h6><i class="fa fa-hourglass-half me-1"></i>Exp</h6><span
                                                        class="pct">{{ $candidate->experience_percentage }}%</span>
                                                </div>
                                                <div class="track">
                                                    <div class="fill fill--exp"
                                                        style="width: {{ $candidate->experience_percentage }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="rc-pagination d-flex justify-content-center mt-3">
                    {{ $searched_candidate->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- ============ FLOATING BULK TOOLBAR ============ --}}
    <div id="floating-actions-toolbar" class="rc-floating shadow-lg">
        <div class="d-flex align-items-center justify-content-between gap-4">
            <div class="d-flex align-items-center gap-2">
                <span class="rc-floating-badge" id="toolbar-selection-count">0</span>
                <span class="text-white font-w600" style="font-size: 13.5px; letter-spacing: 0.2px;">Candidates
                    Selected</span>
            </div>
            <div class="d-flex gap-2">
                <button class="rc-btn sendMail" onclick="sendBulkMail()">
                    <i class="fa fa-envelope me-1"></i> Send Mail
                </button>
                <button class="rc-btn rc-btn--success" onclick="sendWhatsApp()">
                    <i class="fa-brands fa-whatsapp me-1"></i> Send WhatsApp
                </button>
                @if (optional(Auth::user())->is_wira_call_allowed == 1)
                    <button class="rc-btn rc-btn--wira" onclick="openBulkWiraCallModal()">
                        <i class="fa fa-phone me-1"></i> Bulk AI Call
                    </button>
                @endif
                <button class="rc-btn"
                    style="background:rgba(255,255,255,.12); color:#fff; border-color:rgba(255,255,255,.3);"
                    onclick="deselectAllCandidates()">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    <script>
        // Initialize array of Selected Candidate tokens
        let count = 1;
        var arrayOfIds = new Array();

        function selectedCandidate(checkbox) {
            if (checkbox.checked == true) {
                if (!arrayOfIds.includes(checkbox.value)) {
                    arrayOfIds.push(checkbox.value);
                }
            } else {
                arrayOfIds = arrayOfIds.filter(item => item !== checkbox.value);
            }
            updateSelectedInputs();
        }

        function updateSelectedInputs() {
            $('#selectedCandidate').val(arrayOfIds.join(','));
            $('#selection-count').text(arrayOfIds.length);
            $('#toolbar-selection-count').text(arrayOfIds.length);

            if (arrayOfIds.length > 0) {
                $('#floating-actions-toolbar').addClass('active');
            } else {
                $('#floating-actions-toolbar').removeClass('active');
            }
        }

        function selectAllCandidate() {
            var checkboxes = document.getElementsByClassName('candidateForSearch');
            if (count == 1) {
                document.getElementById("selectAll").innerHTML = '<i class="fa fa-times me-1"></i> Deselect All';
                document.getElementById("selectAll").classList.add('rc-btn--danger');
                document.getElementById("select_all_option").style.display = "none";

                for (var i = 0; i < checkboxes.length; i++) {
                    if (checkboxes[i].type == 'checkbox') {
                        checkboxes[i].checked = true;
                        if (!arrayOfIds.includes(checkboxes[i].value)) {
                            arrayOfIds.push(checkboxes[i].value);
                        }
                    }
                }
                count = 0;
            } else {
                document.getElementById("selectAll").innerHTML = '<i class="fa fa-check-double me-1"></i> Select All';
                document.getElementById("selectAll").classList.remove('rc-btn--danger');
                document.getElementById("select_all_option").style.display = "none";

                for (var i = 0; i < checkboxes.length; i++) {
                    if (checkboxes[i].type == 'checkbox') {
                        checkboxes[i].checked = false;
                    }
                }
                arrayOfIds = [];
                count = 1;
            }
            document.getElementById('select_all_candidates').checked = false;
            updateSelectedInputs();
        }

        function deselectAllCandidates() {
            var checkboxes = document.getElementsByClassName('candidateForSearch');
            for (var i = 0; i < checkboxes.length; i++) {
                checkboxes[i].checked = false;
            }
            document.getElementById('select_all_candidates').checked = false;

            document.getElementById("selectAll").innerHTML = '<i class="fa fa-check-double me-1"></i> Select All';
            document.getElementById("selectAll").classList.remove('rc-btn--danger');
            document.getElementById("select_all_option").style.display = "none";

            arrayOfIds = [];
            count = 1;
            updateSelectedInputs();
        }

        function selectCandidateFromALlPages(checkbox) {
            if (checkbox.checked == true) {
                var allIds = {{ Js::from($all_searched_candidate_ids) }};
                var formatted = allIds.map(id => id + '__0').join(',');
                $('#selectedCandidate').val(formatted);
                $('#selection-count').text(allIds.length);
                $('#toolbar-selection-count').text(allIds.length);
                $('#floating-actions-toolbar').addClass('active');
            } else {
                deselectAllCandidates();
            }
        }

        function liveFilterByScores() {
            var minOverall = parseInt(document.getElementById('overall-slider-input').value) || 0;
            var minSkill = parseInt(document.getElementById('skills-slider-input').value) || 0;
            var query = document.getElementById('candidateSearchInput').value.toLowerCase();

            var cards = document.getElementsByClassName('candidate-card-container');
            var visibleCount = 0;

            for (var i = 0; i < cards.length; i++) {
                var card = cards[i];
                var cardOverall = parseInt(card.getAttribute('data-overall')) || 0;
                var cardSkill = parseInt(card.getAttribute('data-skills-pct')) || 0;

                var queryMatch = true;
                if (query) {
                    var name = (card.getAttribute('data-name') || '').toLowerCase();
                    var title = (card.getAttribute('data-title') || '').toLowerCase();
                    var locations = (card.getAttribute('data-locations') || '').toLowerCase();
                    var skills = (card.getAttribute('data-skills') || '').toLowerCase();
                    queryMatch = name.includes(query) || title.includes(query) || locations.includes(query) || skills
                        .includes(query);
                }

                if (cardOverall >= minOverall && cardSkill >= minSkill && queryMatch) {
                    card.style.display = "";
                    card.style.opacity = "1";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                    card.style.opacity = "0";
                }
            }

            var placeholder = document.getElementById('no-candidates-card');
            if (visibleCount === 0) {
                if (!placeholder) {
                    var container = document.getElementById('candidates-list-container');
                    var emptyHtml = `
                    <div class="rc-card rc-empty" id="no-candidates-card">
                        <i class="fa-solid fa-folder-open"></i>
                        <h5>No candidates match the current filters.</h5>
                        <p class="text-muted mb-0">Try moving the ranges sliders down or refining your keyword search.</p>
                    </div>`;
                    container.insertAdjacentHTML('afterbegin', emptyHtml);
                } else {
                    placeholder.style.display = "";
                }
            } else {
                if (placeholder) {
                    placeholder.style.display = "none";
                }
            }
        }

        function addCandidateToPipeline(candidateId, btn) {
            var positionIds = ['{{ $position->id }}'];
            var originalContent = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Adding';
            btn.style.pointerEvents = 'none';
            btn.style.opacity = '0.7';

            $.ajax({
                type: 'POST',
                url: "{{ url('add-candidate-to-multiple-pipeline') }}",
                data: {
                    '_token': "{{ csrf_token() }}",
                    candidateId: candidateId,
                    positionIds: positionIds
                },
                success: function(response) {
                    btn.innerHTML = '<i class="fa fa-check"></i> Added';
                    btn.classList.add('rc-pill--success');
                    successMsg("Added To Pipeline successfully");
                },
                error: function() {
                    btn.innerHTML = originalContent;
                    btn.style.pointerEvents = 'auto';
                    btn.style.opacity = '1';
                    errorMsg("Failed to add candidate to pipeline.");
                }
            });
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
            });
        }

        if (typeof Swal === 'undefined') {
            var script = document.createElement('script');
            script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
            document.head.appendChild(script);
        }

        function sendBulkMail() {
            var positionId = $('#positionId').val();
            var selectedCandidate = $('#selectedCandidate').val();
            if (!selectedCandidate || selectedCandidate.length <= 0) {
                errorMsg("Please select candidate");
                return false;
            }

            Swal.fire({
                title: 'Sending Mails',
                text: 'Mails are being queued for delivery. Please wait...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                type: 'POST',
                url: "{{ url('send-related-candidate-mail') }}",
                data: {
                    positionId: positionId,
                    selectedCandidate: selectedCandidate,
                    '_token': "{{ csrf_token() }}"
                },
                success: function(response) {
                    Swal.close();
                    if (response == 1 || response.status === 'success') {
                        successMsg("Mails shortlisting campaigns launched successfully.");
                    } else if (response.error_type === 'app_password_missing' || response.error_type ===
                        'app_password_invalid') {
                        Swal.fire({
                            title: 'Email Setup Required',
                            text: response.message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Update App Password'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ url('generate-app-password') }}";
                            }
                        });
                    } else {
                        errorMsg(response.message || response);
                    }
                },
                error: function() {
                    Swal.close();
                    errorMsg("SMTP connection or transmission failed. Please verify configurations.");
                }
            });
        }

        function sendWhatsApp() {
            var positionId = $('#positionId').val();
            var selectedCandidate = $('#selectedCandidate').val();

            if (!selectedCandidate || selectedCandidate.length <= 0) {
                errorMsg("Please select candidate");
                return false;
            }

            Swal.fire({
                title: 'Sending WhatsApp Messages',
                text: 'Sending messages via WATI API. Please wait...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                type: 'POST',
                url: "{{ url('send-related-candidate-whatsappSms') }}",
                data: {
                    positionId: positionId,
                    selectedCandidate: selectedCandidate,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    Swal.close();
                    successMsg("WhatsApp Campaign launched successfully.");
                },
                error: function(xhr) {
                    Swal.close();
                    console.error(xhr.responseText);
                    errorMsg("Failed to dispatch WhatsApp campaign.");
                }
            });
        }

        function sendIndividualMail(candidateId, percentage, btn) {
            var positionId = $('#positionId').val();
            var originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';

            $.ajax({
                type: 'POST',
                url: "{{ url('send-related-candidate-mail') }}",
                data: {
                    positionId: positionId,
                    selectedCandidate: candidateId + '__' + percentage,
                    '_token': "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response == 1 || response.status === 'success') {
                        btn.innerHTML = '<i class="fa fa-check"></i>';
                        successMsg("Mail Sent Successfully");
                    } else if (response.error_type === 'app_password_missing' || response.error_type ===
                        'app_password_invalid') {
                        btn.innerHTML = originalText;
                        Swal.fire({
                            title: 'Email Setup Required',
                            text: response.message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Update App Password'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ url('generate-app-password') }}";
                            }
                        });
                    } else {
                        btn.innerHTML = originalText;
                        errorMsg(response.message || response);
                    }
                },
                error: function() {
                    btn.innerHTML = originalText;
                    errorMsg("SMTP connection failed. Please verify credentials.");
                }
            });
        }

        function sendIndividualWhatsApp(candidateId, percentage, btn) {
            var positionId = $('#positionId').val();
            var originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';

            $.ajax({
                type: 'POST',
                url: "{{ url('send-related-candidate-whatsappSms') }}",
                data: {
                    positionId: positionId,
                    selectedCandidate: candidateId + '__' + percentage,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    btn.innerHTML = '<i class="fa fa-check"></i>';
                    successMsg("WhatsApp Message Sent Successfully");
                },
                error: function(xhr) {
                    btn.innerHTML = originalText;
                    console.error(xhr.responseText);
                    errorMsg("Failed to dispatch WhatsApp message.");
                }
            });
        }
    </script>

    @if (optional(Auth::user())->is_wira_call_allowed == 1)
        <!-- Wira AI Modals -->

        <div class="modal fade rc-modal" id="wiraCallModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-phone me-2"></i>Configure Outbound AI Call</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i
                                class="fa-solid fa-xmark"></i></button>
                    </div>
                    <form id="wiraCallForm">
                        @csrf
                        <input type="hidden" name="source" value="candidate">
                        <input type="hidden" name="sheet_id" id="wira_sheet_id">
                        <div class="modal-body text-start">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Candidate Name</label>
                                    <input type="text" name="candidate_name" id="wira_candidate_name"
                                        class="form-control" required readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number (E.164)</label>
                                    <input type="text" name="mobile" id="wira_mobile" class="form-control" required
                                        readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Position / Job Title</label>
                                    <input type="text" name="position" id="wira_position" class="form-control"
                                        readonly required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Company Name</label>
                                    <input type="text" name="company_name" id="wira_company_name"
                                        class="form-control" readonly required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Screening Language</label>
                                <select name="language" id="wira_language" class="form-control" required>
                                    <option value="hi" selected>Hindi (हिन्दी)</option>
                                    <option value="en">English</option>
                                    <option value="bn">Bengali (বাংলা)</option>
                                    <option value="gu">Gujarati (ગુજરાતી)</option>
                                    <option value="kn">Kannada (ಕನ್ನಡ)</option>
                                    <option value="ml">Malayalam (മലയാളം)</option>
                                    <option value="mr">Marathi (मराठी)</option>
                                    <option value="or">Oriya (ଓଡ଼ିଆ)</option>
                                    <option value="pa">Punjabi (ਪੰਜਾਬੀ)</option>
                                    <option value="ta">Tamil (தமிழ்)</option>
                                    <option value="te">Telugu (తెలుగు)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Opening Greeting / Intro Speech</label>
                                <textarea name="intro" id="wira_intro" class="form-control" rows="3" required></textarea>
                                <small class="text-muted">Use <code>${name}</code>, <code>${jobTitle}</code>, and
                                    <code>${companyName}</code> placeholders. They will be auto-substituted by the
                                    AI.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Job Description (JD)</label>
                                <textarea name="job_description" id="wira_jd" class="form-control" rows="4" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="rc-btn" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="rc-btn rc-btn--wira" id="wiraSubmitBtn">Initiate Call</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade rc-modal" id="bulkWiraCallModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-phone me-2"></i>Configure Bulk Outbound AI Call</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="bulkWiraCallForm">
                        @csrf
                        <input type="hidden" name="source" value="candidate">
                        <input type="hidden" name="position_id" value="{{ $position->id }}">
                        <div id="bulk_sheet_ids_container"></div>
                        <div class="modal-body text-start">
                            <div class="alert alert-info p-2 mb-3">
                                <strong>Selected Candidates:</strong> <span id="bulk_candidate_count">0</span> candidates.
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Position / Job Title</label>
                                    <input type="text" class="form-control" value="{{ $position->position_name }}"
                                        readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Company Name</label>
                                    <input type="text" id="bulk_wira_company_name" class="form-control"
                                        value="{{ $position->findClientGet->name ?? 'White Force' }}" readonly>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Screening Language</label>
                                <select name="language" id="bulk_wira_language" class="form-control" required>
                                    <option value="hi" selected>Hindi (हिन्दी)</option>
                                    <option value="en">English</option>
                                    <option value="bn">Bengali (বাংলা)</option>
                                    <option value="gu">Gujarati (ગુજરાતী)</option>
                                    <option value="kn">Kannada (ಕನ್ನಡ)</option>
                                    <option value="ml">Malayalam (മലയാളം)</option>
                                    <option value="mr">Marathi (मराठी)</option>
                                    <option value="or">Oriya (ଓଡ଼ିଆ)</option>
                                    <option value="pa">Punjabi (ਪੰਜਾਬੀ)</option>
                                    <option value="ta">Tamil (தமிழ்)</option>
                                    <option value="te">Telugu (తెలుగు)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Opening Greeting / Intro Speech</label>
                                <textarea name="intro" id="bulk_wira_intro" class="form-control" rows="3" required></textarea>
                                <small class="text-muted">Use <code>${name}</code>, <code>${jobTitle}</code>, and
                                    <code>${companyName}</code> placeholders. They will be auto-substituted for each
                                    candidate.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Job Description (JD)</label>
                                <textarea name="job_description" id="bulk_wira_jd" class="form-control" rows="4" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="rc-btn" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="rc-btn rc-btn--wira" id="bulkWiraSubmitBtn">Initiate Bulk
                                Call</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="wiraCallDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-history text-primary me-2"></i>AI Voice Call Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-start" id="wiraCallDetailsBody">
                        <div class="text-center my-4 py-4" id="wiraCallDetailsLoader">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Fetching latest call details and transcript...</p>
                        </div>

                        <div class="d-none" id="wiraCallDetailsContent">
                            <div class="row mb-4 text-center">
                                <div class="col-sm-4 border-end">
                                    <span class="d-block text-muted text-uppercase font-w500 fs-13 mb-1">Status</span>
                                    <h4 class="mb-0 font-w600" id="detail_status">-</h4>
                                </div>
                                <div class="col-sm-4 border-end">
                                    <span class="d-block text-muted text-uppercase font-w500 fs-13 mb-1">Interest
                                        Level</span>
                                    <h4 class="mb-0 font-w600" id="detail_interest">-</h4>
                                </div>
                                <div class="col-sm-4">
                                    <span class="d-block text-muted text-uppercase font-w500 fs-13 mb-1">AI Score</span>
                                    <h4 class="mb-0 font-w600" id="detail_score">-</h4>
                                </div>
                            </div>

                            <div class="card bg-light border-0 mb-4">
                                <div class="card-body p-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-6 mb-2 mb-md-0">
                                            <strong>Duration:</strong> <span id="detail_duration">-</span> seconds
                                        </div>
                                        <div class="col-md-6 text-md-end" id="recording_container"></div>
                                    </div>
                                </div>
                            </div>

                            <h5 class="font-w600 mb-3"><i class="fa fa-comments text-info me-2"></i>Call Transcript</h5>
                            <div class="border rounded p-3 bg-white" style="max-height: 350px; overflow-y: auto;"
                                id="detail_transcript"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="rc-btn" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            const WIRA_LOCALIZED_INTROS = {
                hi: "हेलो, मैं वीरा एआई बात कर रही हूँ व्हाइट फोर्स की तरफ से। मैं आपसे एक जॉब के बारे में बात करना चाहती हूँ। क्या अभी बात करने का सही समय है?",
                en: "Hello, I am Wira AI speaking from White Force. I would like to talk to you about a job opportunity. Is now a good time to talk?",
                bn: "হ্যালো, আমি হোয়াইট ফোর্সের পক্ষ থেকে ভিরা বলছি। আমি আপনার সাথে একটি চাকরি সম্পর্কে কথা বলতে চাই।",
                gu: "હેલો, હું વ્હાઇટ ફોર્સ તરફથી વીરા વાત કરી રહી છું. હું તમારી સાથે એક નોકરી વિશે વાત કરવા માંગુ છું.",
                kn: "ಹಲೋ, ನಾನು ವೈಟ್ ಫೋರ್ಸ್ ಕಡೆಯಿಂದ ವೀರಾ ಮಾತನಾಡುತ್ತಿದ್ದೇನೆ. ನಾನು ನಿಮ್ಮೊಂದಿಗೆ ಕೆಲಸದ ಬಗ್ಗೆ ಮಾತನಾಡಲು ಬಯಸುತ್ತೇನೆ.",
                ml: "ഹലോ, വൈറ്റ് ഫോഴ്‌സിൽ നിന്ന് വീരയാണ് സംസാരിക്കുന്നത്. ഒരു ജോലിയെക്കുറിച്ച് നിങ്ങളോട് സംസാരിക്കാൻ ഞാൻ ആഗ്രഹിക്കുന്നു.",
                mr: "हॅलो, मी व्हाईट फोर्स तर्फे वीरा बोलत आहे. मला तुमच्याशी एका नोकरीबद्दल बोलायचे आहे.",
                or: "ହାଲୋ, ମୁଁ ହ୍ୱାଇଟ୍ ଫୋର୍ସ ପକ୍ଷରୁ ଭିରା କହୁଛି। ମୁଁ ଆପଣଙ୍କ ସହିତ ଗୋଟିଏ ଚାକିରି ବିଷୟରେ କଥା ହେବାକୁ ଚାହୁଁଛି।",
                pa: "ਹੈਲੋ, ਮੈਂ ਵਾਈਟ ਫੋਰਸ ਵੱਲੋਂ ਵੀਰਾ ਬੋਲ ਰਹੀ ਹਾਂ। ਮੈਂ ਤੁਹਾਡੇ ਨਾਲ ਇੱਕ ਨੌਕਰੀ ਬਾਰੇ ਗੱਲ ਕਰਨਾ ਚਾਹੁੰਦੀ ਹਾਂ।",
                ta: "ஹலோ, நான் வொயிட் ஃபோர்ஸ் சார்பாக வீரா பேசுகிறேன். உங்களோடு ஒரு வேலை வாய்ப்பு பற்றி பேச விரும்புகிறேன்.",
                te: "హలో, నేను వైట్ ఫోర్స్ తరపున వీరా మాట్లాడుతున్నాను. నేను మీతో ఒక ఉద్యోగం గురించి మాట్లాడాలనుకుంటున్నాను."
            };

            function getWiraLocalizedIntro(lang) {
                return WIRA_LOCALIZED_INTROS[lang] || WIRA_LOCALIZED_INTROS['hi'];
            }

            $(document).on('change', '#wira_language', function() {
                $('#wira_intro').val(getWiraLocalizedIntro($(this).val()));
            });
            $(document).on('change', '#bulk_wira_language', function() {
                $('#bulk_wira_intro').val(getWiraLocalizedIntro($(this).val()));
            });

            function openWiraCallModal(candidateId, name, mobile) {
                $('#wira_sheet_id').val(candidateId);
                $('#wira_candidate_name').val(name);
                $('#wira_mobile').val(mobile);

                $('#wira_position').val("{{ $position->position_name }}");
                $('#wira_company_name').val("{{ $position->findClientGet->name ?? 'White Force' }}");

                var currentLang = $('#wira_language').val() || 'hi';
                $('#wira_intro').val(getWiraLocalizedIntro(currentLang));

                @php
                    $location = $position->locations ?? ($position->city ?? 'N/A');
                    $experience = 'N/A';
                    if ($position->min_year_exp !== null && $position->max_year_exp !== null) {
                        $experience = $position->min_year_exp . ' to ' . $position->max_year_exp . ' Years';
                    } elseif ($position->min_year_exp !== null) {
                        $experience = $position->min_year_exp . '+ Years';
                    }
                    $salary = 'N/A';
                    if ($position->min_salary !== null && $position->max_salary !== null) {
                        $salary = $position->min_salary . ' - ' . $position->max_salary;
                    }
                    $edu = $position->edu_qualification ?? 'N/A';
                    $skills = $position->skill_set ?? 'N/A';

                    $rawJd = strip_tags(html_entity_decode($position->job_description ?? ''));
                    $rawJd = trim(preg_replace('/\s+/', ' ', $rawJd));

                    $cleanJd = 'Job Title: ' . $position->position_name . "\n" . 'Location: ' . $location . "\n" . 'Experience Required: ' . $experience . "\n" . 'Salary Range: ' . $salary . "\n" . 'Education Qualification: ' . $edu . "\n" . 'Skills Required: ' . $skills . "\n" . "Job Description:\n" . $rawJd;
                @endphp
                var jdText = {!! json_encode($cleanJd) !!};
                $('#wira_jd').val(jdText);

                $('#wiraCallModal').modal('show');
            }

            function openBulkWiraCallModal() {
                if (arrayOfIds.length === 0) {
                    toastr.warning("Please select at least one candidate using checkboxes.");
                    return;
                }

                var cleanIds = arrayOfIds.map(function(val) {
                    return val.split('__')[0];
                });

                $('#bulk_candidate_count').text(cleanIds.length);

                var container = $('#bulk_sheet_ids_container');
                container.empty();
                cleanIds.forEach(function(id) {
                    container.append('<input type="hidden" name="sheet_ids[]" value="' + id + '">');
                });

                var currentLang = $('#bulk_wira_language').val() || 'hi';
                $('#bulk_wira_intro').val(getWiraLocalizedIntro(currentLang));

                @php
                    $location = $position->locations ?? ($position->city ?? 'N/A');
                    $experience = 'N/A';
                    if ($position->min_year_exp !== null && $position->max_year_exp !== null) {
                        $experience = $position->min_year_exp . ' to ' . $position->max_year_exp . ' Years';
                    } elseif ($position->min_year_exp !== null) {
                        $experience = $position->min_year_exp . '+ Years';
                    }
                    $salary = 'N/A';
                    if ($position->min_salary !== null && $position->max_salary !== null) {
                        $salary = $position->min_salary . ' - ' . $position->max_salary;
                    }
                    $edu = $position->edu_qualification ?? 'N/A';
                    $skills = $position->skill_set ?? 'N/A';

                    $rawJd = strip_tags(html_entity_decode($position->job_description ?? ''));
                    $rawJd = trim(preg_replace('/\s+/', ' ', $rawJd));

                    $cleanJd = 'Job Title: ' . $position->position_name . "\n" . 'Location: ' . $location . "\n" . 'Experience Required: ' . $experience . "\n" . 'Salary Range: ' . $salary . "\n" . 'Education Qualification: ' . $edu . "\n" . 'Skills Required: ' . $skills . "\n" . "Job Description:\n" . $rawJd;
                @endphp
                var jdText = {!! json_encode($cleanJd) !!};
                $('#bulk_wira_jd').val(jdText);

                $('#bulkWiraCallModal').modal('show');
            }

            $('#wiraCallForm').on('submit', function(e) {
                e.preventDefault();
                var submitBtn = $('#wiraSubmitBtn');
                submitBtn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Initiating...'
                );

                $.ajax({
                    url: "{{ route('wira.ai.initiate') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#wiraCallModal').modal('hide');
                            toastr.success(response.message || "Call initiated successfully!");
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        } else {
                            toastr.error(response.message || "Failed to initiate call.");
                            submitBtn.prop('disabled', false).text('Initiate Call');
                        }
                    },
                    error: function(xhr) {
                        var msg = xhr.responseJSON ? xhr.responseJSON.message : "An error occurred.";
                        toastr.error(msg);
                        submitBtn.prop('disabled', false).text('Initiate Call');
                    }
                });
            });

            $('#bulkWiraCallForm').on('submit', function(e) {
                e.preventDefault();
                var submitBtn = $('#bulkWiraSubmitBtn');
                submitBtn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Initiating...'
                );

                $.ajax({
                    url: "{{ route('wira.ai.initiate_bulk') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#bulkWiraCallModal').modal('hide');
                            toastr.success(response.message || "Bulk calls initiated successfully!");
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        } else {
                            toastr.error(response.message || "Failed to initiate bulk calls.");
                            submitBtn.prop('disabled', false).text('Initiate Bulk Call');
                        }
                    },
                    error: function(xhr) {
                        var msg = xhr.responseJSON ? xhr.responseJSON.message : "An error occurred.";
                        toastr.error(msg);
                        submitBtn.prop('disabled', false).text('Initiate Bulk Call');
                    }
                });
            });

            function refreshWiraCallStatus(callId, candidateId) {
                var cell = $('#wira-call-cell-' + candidateId);
                var originalHtml = cell.html();
                cell.html(
                    '<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
                );

                $.ajax({
                    url: "{{ url('wira-ai/refresh-status') }}/" + callId,
                    type: "GET",
                    success: function(response) {
                        if (response.success) {
                            toastr.success("Status synced successfully!");
                            setTimeout(function() {
                                location.reload();
                            }, 500);
                        } else {
                            toastr.error(response.message || "Failed to refresh status.");
                            cell.html(originalHtml);
                        }
                    },
                    error: function() {
                        toastr.error("An error occurred while refreshing status.");
                        cell.html(originalHtml);
                    }
                });
            }

            function viewWiraCallDetails(callId) {
                $('#wiraCallDetailsLoader').removeClass('d-none');
                $('#wiraCallDetailsContent').addClass('d-none');
                $('#wiraCallDetailsModal').modal('show');

                $.ajax({
                    url: "{{ url('wira-ai/call-details') }}/" + callId,
                    type: "GET",
                    success: function(response) {
                        if (response.success) {
                            var call = response.data;

                            var statusText = call.status.toUpperCase().replace('_', ' ');
                            $('#detail_status').text(statusText);
                            $('#detail_interest').text(call.interest ? call.interest.toUpperCase() : 'N/A');
                            $('#detail_score').text(call.score !== null ? call.score : 'N/A');
                            $('#detail_duration').text(call.duration !== null ? call.duration : '0');

                            var recContainer = $('#recording_container');
                            recContainer.empty();
                            if (call.recording_url) {
                                recContainer.html(
                                    '<audio controls class="w-100" style="height: 32px;"><source src="' + call
                                    .recording_url +
                                    '" type="audio/mpeg">Your browser does not support the audio element.</audio>'
                                );
                            } else {
                                recContainer.html('<span class="text-muted fs-13">Recording not available</span>');
                            }

                            var transBox = $('#detail_transcript');
                            transBox.empty();
                            if (call.transcript && call.transcript.length > 0) {
                                call.transcript.forEach(function(item) {
                                    var roleLabel = item.role === 'assistant' ? 'AI Assistant' :
                                        'Candidate';
                                    var alertClass = item.role === 'assistant' ? 'alert-info' :
                                        'alert-secondary';
                                    transBox.append('<div class="alert ' + alertClass +
                                        ' p-2 mb-2"><strong class="d-block mb-1 fs-12 text-primary">' +
                                        roleLabel + ':</strong>' + item.content + '</div>');
                                });
                            } else {
                                transBox.html(
                                    '<div class="text-center text-muted my-3">No transcript available for this call state.</div>'
                                );
                            }

                            $('#wiraCallDetailsLoader').addClass('d-none');
                            $('#wiraCallDetailsContent').removeClass('d-none');
                        } else {
                            toastr.error(response.message || "Failed to load call details.");
                            $('#wiraCallDetailsModal').modal('hide');
                        }
                    },
                    error: function() {
                        toastr.error("An error occurred while fetching details.");
                        $('#wiraCallDetailsModal').modal('hide');
                    }
                });
            }

            $(document).ready(function() {
                var socketUrl = "wss://astro-buddy.in/AI/real-time-call-viewer";
                var ws = new WebSocket(socketUrl);

                ws.addEventListener("open", function() {
                    console.log("Connected to Wira AI WebSocket Server.");
                    setInterval(function() {
                        if (ws.readyState === WebSocket.OPEN) {
                            ws.send(JSON.stringify({
                                type: "ping"
                            }));
                        }
                    }, 20000);
                });

                ws.addEventListener("message", function(event) {
                    try {
                        var message = JSON.parse(event.data);
                        if (message.type === "call_updated" && message.data) {
                            var call = message.data;
                            var jobId = call.id;
                            var callId = call.callId;
                            var status = call.status;

                            console.log("Real-time call update received:", call);

                            var badgeContainer = $('.wira-call-container[data-call-id="' + callId + '"]');
                            if (badgeContainer.length === 0 && jobId) {
                                badgeContainer = $('.wira-call-container[data-call-id="' + jobId + '"]');
                            }

                            if (badgeContainer.length > 0) {
                                var candidateId = badgeContainer.data('candidate-id');
                                var statusBadgeClass = "badge-secondary";
                                if (status === "initiated") statusBadgeClass = "badge-warning text-dark";
                                else if (status === "in_progress" || status === "finalizing") statusBadgeClass =
                                    "badge-info";
                                else if (status === "completed") statusBadgeClass = "badge-success";
                                else if (status === "failed") statusBadgeClass = "badge-danger";
                                else if (status === "no_answer") statusBadgeClass = "badge-dark";

                                var statusText = status.toUpperCase().replace("_", " ");

                                var badgeHtml = '<span class="badge ' + statusBadgeClass +
                                    ' cursor-pointer" onclick="viewWiraCallDetails(\'' + callId +
                                    '\')" style="font-size: 11px; padding: 6px 10px;">' +
                                    statusText + '</span>';

                                if (["initiated", "in_progress", "finalizing"].includes(status)) {
                                    badgeHtml +=
                                        '<span class="rc-quick-btn" onclick="refreshWiraCallStatus(\'' +
                                        callId + '\', ' + candidateId +
                                        ')" title="Refresh status"><i class="fa fa-refresh"></i></span>';
                                }
                                if (["completed", "failed", "no_answer"].includes(status)) {
                                    badgeHtml +=
                                        '<span class="rc-pill rc-pill--success" onclick="openWiraCallModal(' +
                                        candidateId + ', \'' + call.name + '\', \'' + call.fromPhone +
                                        '\')" title="Call Again"><i class="fa fa-redo"></i> Call Again</span>';
                                }

                                badgeContainer.html(badgeHtml);

                                if (callId && badgeContainer.attr('data-call-id') !== callId) {
                                    badgeContainer.attr('data-call-id', callId);
                                }

                                if (["completed", "failed", "no_answer"].includes(status)) {
                                    toastr.info("Call status updated to: " + statusText);
                                    $.ajax({
                                        url: "{{ url('wira-ai/call-details') }}/" + callId,
                                        type: "GET"
                                    });
                                }
                            }
                        }
                    } catch (e) {
                        console.error("Error processing WebSocket message:", e);
                    }
                });

                ws.addEventListener("close", function() {
                    console.log("WebSocket connection closed. Reconnecting in 5 seconds...");
                    setTimeout(function() {
                        location.reload();
                    }, 5000);
                });
            });
        </script>
    @endif
@endsection
