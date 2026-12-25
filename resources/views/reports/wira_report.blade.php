@extends('master.master')
@section('title', 'WIRA AI Call Report')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --op-primary: #393e47;
            --op-primary-2: #6b6bff;
            --op-teal: #1f9e86;
            --op-amber: #F6A609;
            --op-success: #2faa57;
            --op-danger: #FF4C61;
            --op-purple: #7c5cff;
            --op-radius: 18px;
            --rc-bg: #f6f7fc;
            --rc-card: #ffffff;
            --rc-card-2: #f6f7fd;
            --rc-head: #1c1f2e;
            --rc-text: #2b2e3f;
            --rc-body: #393e47;
            --rc-border: #ecedf6;
            --rc-track: #eef0f7;
            --rc-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
            --rc-shadow-lg: 0 1px 2px rgba(20, 25, 50, .05), 0 30px 60px -30px rgba(40, 45, 120, .45);
        }

        html[data-theme="dark"] {
            --rc-bg: #0c0f17;
            --rc-card: #151A24;
            --rc-card-2: #1b2230;
            --rc-head: #e8edf7;
            --rc-text: #e8edf7;
            --rc-body: #9aa6bb;
            --rc-border: #262c3c;
            --rc-track: #232838;
        }

        .rc-wrap {
            padding: 22px 18px 30px 9px;
            margin-top: 60px;
            color: var(--rc-body);
        }

        @media (min-width: 992px) {
            .rc-wrap {
                margin-left: 7.3%;
                width: 92%;
            }
        }

        .rc-wrap h1,
        .rc-wrap h2,
        .rc-wrap h3,
        .rc-wrap h4,
        .rc-wrap h5,
        .rc-wrap h6,
        .rc-wrap strong,
        .rc-wrap b {
            color: var(--rc-head);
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
        .rc-wrap input,
        .rc-wrap select,
        .rc-wrap td,
        .rc-wrap th {
            font-family: "Poppins", sans-serif !important;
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

        .rc-card {}

        .rc-topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 22px 26px;
            background: linear-gradient(135deg, #3148a1, #3148a1);
            border-radius: var(--op-radius) var(--op-radius) 0 0;
        }

        .rc-topbar h4 {
            color: #fff;
            margin: 0;
            font-size: 19px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .rc-topbar p {
            color: rgba(255, 255, 255, .85);
            margin: 3px 0 0;
            font-size: 13px;
        }

        .rc-topbar-admin-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 11px;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
            background: rgba(255, 255, 255, .18);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .32);
            transition: .2s;
        }

        .rc-topbar-admin-btn:hover {
            background: rgba(255, 255, 255, .3);
            color: #fff;
            transform: translateY(-2px);
        }

        /* ---------- KPI cards ---------- */
        .rc-kpi {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 14px;
            background: var(--rc-card);
            border: 1px solid var(--rc-border);
            border-radius: 16px;
            padding: 18px 20px;
            height: 98px;
            box-shadow: var(--rc-shadow);
            position: relative;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s;
        }

        .rc-kpi:hover {
            transform: translateY(-3px);
            box-shadow: var(--rc-shadow-lg);
        }

        .rc-kpi::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--kpi-c, var(--op-primary));
        }

        .rc-kpi-title {
            font-size: 11.5px;
            font-weight: 700;
            color: #303541;
            letter-spacing: 0.3px;
            margin-bottom: 4px;
            position: absolute;
            top: 23%;
        }

        .rc-kpi-value {
            font-size: 25px;
            font-weight: 700;
            color: var(--rc-head);
            margin: 0;
        }

        .rc-kpi-ic {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            background: color-mix(in srgb, var(--kpi-c, var(--op-primary)) 14%, var(--rc-card));
            color: var(--kpi-c, var(--op-primary));
        }

        .rc-kpi-sub {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 7px;
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            background: rgba(246, 166, 9, .14);
            color: #b5790a;
        }

        html[data-theme="dark"] .rc-kpi-sub {
            color: #ffc24c;
        }

        /* ---------- filters ---------- */
        .rc-field-lbl {
            font-size: 11.5px;
            font-weight: 500;
            color: #014eff;
            letter-spacing: .3px;
            margin-bottom: 10px;
            display: block;
        }

        .rc-input,
        select.rc-input {
            width: 100%;
            background: var(--rc-card-2);
            border: 1px solid var(--rc-border);
            border-radius: 11px;
            padding: 11px 14px;
            color: var(--rc-text);
            font-size: 12px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .rc-input:focus {
            border-color: var(--op-primary);
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12);
        }

        .rc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 18px;
            border-radius: 11px;
            font-weight: 500;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid var(--rc-border);
            background: var(--rc-card);
            color: var(--rc-text);
            transition: transform .25s, box-shadow .25s, filter .25s;
        }

        .rc-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--rc-shadow);
            color: var(--rc-text);
        }

        .rc-btn--primary {
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            color: #fff;
            border-color: transparent;
            box-shadow: 0 12px 22px -12px rgba(63, 62, 237, .85), inset 0 1px 0 rgba(255, 255, 255, .3);
        }

        .rc-btn--primary:hover {
            color: #fff;
            filter: brightness(1.04);
        }

        .rc-btn--amber {
            background: linear-gradient(135deg, #F6A609, #ffc24c);
            color: #4a3500;
            border-color: transparent;
            box-shadow: 0 12px 20px -12px rgba(246, 166, 9, .75), inset 0 1px 0 rgba(255, 255, 255, .4);
        }

        .rc-btn--amber:hover {
            color: #4a3500;
            filter: brightness(1.05);
        }

        .rc-btn--danger {
            background: linear-gradient(135deg, #FF4C61, #ff7a8c);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 12px 20px -12px rgba(255, 76, 97, .75), inset 0 1px 0 rgba(255, 255, 255, .3);
        }

        .rc-btn--danger:hover {
            color: #fff;
            filter: brightness(1.05);
        }

        .rc-btn--wira {
            background: linear-gradient(135deg, #7c5cff, #a78bfa);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 12px 20px -12px rgba(124, 92, 255, .75), inset 0 1px 0 rgba(255, 255, 255, .3);
        }

        .rc-btn--wira:hover {
            color: #fff;
            filter: brightness(1.05);
        }

        .rc-btn:disabled {
            opacity: .65;
            cursor: not-allowed;
            transform: none;
        }

        /* ---------- bulk action bar ---------- */
        .rc-bulkbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: var(--rc-card-2);
            border: 1px solid var(--rc-border);
            border-radius: 14px;
            padding: 14px 18px;
            margin-bottom: 18px;
            position: relative;
            overflow: hidden;
        }

        .rc-bulkbar-left {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .rc-bulkbar-lbl {
            font-weight: 500;
            font-size: 12.5px;
            color: var(--rc-head);
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 21px;
        }

        .rc-bulkbar-lbl i {
            color: var(--op-primary);
        }

        .rc-count-badge {
            background: #4847e9;
            color: #fff;
            padding: 5px 15px;
            font-size: 12px;
            border: none;
            position: absolute;
            font-weight: 500;
            left: 0;
            width: 150px;
            bottom: 0;
            padding-left: 4%;
            border-top-right-radius: 17px;
        }

        /* ---------- table ---------- */
        .rc-table-wrap {
            border-radius: 14px;
            overflow: hidden;
            background: white;
            border: 1px solid #ecedf6;
            box-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
        }

        .rc-table {
            width: 100%;
            border-collapse: collapse;
        }

        .rc-table th {
            font-weight: 500;
            font-size: 12px;
            color: #ffffff;
            background: #3148a1;
            border-bottom: 1px solid var(--rc-border);
            letter-spacing: .4px;
            padding: 14px 5px;
            text-align: center;
            white-space: nowrap;
        }

        .rc-table td {
            font-size: 12px;
            color: var(--rc-text);
            padding: 13px 6px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid var(--rc-border);
        }

        .rc-table tbody tr:last-child td {
            border-bottom: none;
        }

        .rc-table tbody tr:hover {
            background: var(--rc-card-2);
        }

        .rc-table input[type="checkbox"] {
            width: 14px;
            height: 14px;
            accent-color: var(--op-primary);
            cursor: pointer;
        }

        .rc-table .cand-name {
            font-weight: 500;
            color: var(--rc-head);
        }

        /* row-hover info (date & recruiter) — same mechanism as the new design */
        .rc-hint-ic {
            font-size: 10px;
            color: var(--rc-body);
            opacity: .4;
            margin-left: 7px;
            transition: opacity .2s, color .2s;
        }

        .rc-table tbody tr:hover .rc-hint-ic {
            opacity: 1;
            color: var(--op-primary);
        }

        .rc-row-tooltip {
            position: fixed !important;
            top: 0;
            left: 0;
            min-width: 225px;
            background: #1c1f2e !important;
            color: #fff !important;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 12.5px;
            box-shadow: var(--rc-shadow-lg);
            opacity: 0;
            visibility: hidden;
            transform: translateY(4px);
            transition: opacity .15s ease, transform .15s ease, visibility .15s;
            z-index: 99999 !important;
            pointer-events: none;
            display: block !important;
        }

        .rc-row-tooltip.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .rc-tooltip-row {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .rc-tooltip-row+.rc-tooltip-row {
            margin-top: 7px;
        }

        .rc-tooltip-row i {
            color: #a78bfa;
            width: 14px;
            text-align: center;
            font-size: 11px;
        }

        .rc-duration {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
            color: var(--rc-text);
            font-variant-numeric: tabular-nums;
        }

        .rc-duration i {
            color: var(--rc-body);
            font-size: 11px;
        }

        .rc-view-btn {
            background: rgba(124, 92, 255, .09);
            color: #6c4ff0;
            border: 1px solid rgba(124, 92, 255, .18);
            padding: 7px 14px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: .2s;
        }

        .rc-view-btn:hover {
            background: var(--op-primary);
            color: #fff;
        }

        html[data-theme="dark"] .rc-view-btn {
            color: #c4b5fd;
        }

        .rc-remark-cell {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .rc-remark-text {
            max-width: 130px;
            font-size: 12px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: var(--rc-body);
        }

        .rc-remark-edit {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            border: 1px solid var(--rc-border);
            background: var(--rc-card-2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--rc-body);
            font-size: 10.5px;
            transition: .2s;
            flex-shrink: 0;
        }

        .rc-remark-edit:hover {
            background: var(--op-primary);
            color: #fff;
            border-color: transparent;
        }

        .rc-pipeline-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            background: linear-gradient(135deg, #4b4bff, #6b6bff);
            color: #fff;
            box-shadow: 0 10px 16px -10px rgba(63, 62, 237, .6);
            transition: .2s;
        }

        .rc-pipeline-btn:hover {
            color: #fff;
            filter: brightness(1.05);
            transform: translateY(-1px);
        }

        .rc-pipeline-btn:disabled {
            opacity: .7;
            cursor: not-allowed;
            transform: none;
        }

        .rc-badge {
            font-size: 10.5px;
            font-weight: 500;
            padding: 4px 11px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: 1px solid transparent;
            letter-spacing: .3px;
        }

        .rc-badge--success {
            background: rgba(47, 170, 87, .1);
            color: var(--op-success);
            border-color: rgba(47, 170, 87, .2);
        }

        .rc-badge--amber {
            background: rgba(246, 166, 9, .12);
            color: #b5790a;
            border-color: rgba(246, 166, 9, .22);
        }

        .rc-badge--purple {
            background: rgb(224 108 223 / 12%);
            color: #b50aa9;
            border-color: rgb(246 9 227 / 22%);
        }

        .rc-badge--danger {
            background: rgba(255, 76, 97, .1);
            color: var(--op-danger);
            border-color: rgba(255, 76, 97, .2);
        }

        .rc-badge--teal {
            background: rgba(31, 158, 134, .12);
            color: var(--op-teal);
            border-color: rgba(31, 158, 134, .22);
        }

        .rc-badge--indigo {
            background: rgba(63, 62, 237, .1);
            color: var(--op-primary);
            border-color: rgba(63, 62, 237, .2);
        }

        .rc-badge--dark {
            background: rgba(28, 31, 46, .08);
            color: var(--rc-head);
            border-color: rgba(28, 31, 46, .15);
        }

        .rc-badge--muted {
            background: var(--rc-card-2);
            color: var(--rc-body);
            border-color: var(--rc-border);
            font-size: 12px !important;
        }

        html[data-theme="dark"] .rc-badge--amber {
            color: #ffc24c;
        }

        /* reskin the Bootstrap .badge classes the JS generates at runtime, to match the palette above */
        .rc-table .badge,
        .rc-modal .badge {
            font-size: 10.5px !important;
            font-weight: 600 !important;
            padding: 5px 12px !important;
            border-radius: 999px !important;
        }

        .rc-table .badge-success,
        .rc-modal .badge-success {
            background: rgba(47, 170, 87, .1) !important;
            color: var(--op-success) !important;
        }

        .rc-table .badge-warning,
        .rc-modal .badge-warning {
            background: rgba(246, 166, 9, .14) !important;
            color: #b5790a !important;
        }

        .rc-table .badge-danger,
        .rc-modal .badge-danger {
            background: rgba(255, 76, 97, .1) !important;
            color: var(--op-danger) !important;
        }

        .rc-table .badge-info,
        .rc-modal .badge-info {
            background: rgba(63, 62, 237, .1) !important;
            color: var(--op-primary) !important;
        }

        .rc-table .badge-dark,
        .rc-modal .badge-dark {
            background: rgba(28, 31, 46, .08) !important;
            color: var(--rc-head) !important;
        }

        .rc-table .badge-secondary,
        .rc-modal .badge-secondary,
        .rc-table .badge-light,
        .rc-modal .badge-light {
            background: var(--rc-card-2) !important;
            color: var(--rc-body) !important;
            border: 1px solid var(--rc-border) !important;
        }

        .rc-table .badge-primary,
        .rc-modal .badge-primary {
            background: rgba(63, 62, 237, .1) !important;
            color: var(--op-primary) !important;
        }

        /* ---------- empty state ---------- */
        .rc-empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--rc-body);
            border: 2px dashed var(--rc-border);
            border-radius: 16px;
            background: var(--rc-card-2);
        }

        .rc-empty i {
            font-size: 48px;
            color: var(--rc-border);
            margin-bottom: 14px;
        }

        /* ---------- Recruiter-Wise & Software Category-Wise Performance Summary ---------- */
        .rc-summary-hd {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            padding: 34px 26px;
            border-radius: 15px;
            background: linear-gradient(45deg, #862d6c, #ae6507, #882f66);
            box-shadow: 0 12px 21px -11px color-mix(in srgb, var(--bar, #7c6628) 70%, transparent);
        }

        .rc-summary-hd h4 {
            color: #fff;
            margin: 0;
            font-size: 19px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 7px;
        }

        .rc-summary-hd h4 i {
            color: var(--op-amber);
        }

        .rc-summary-hd span {
            color: rgba(255, 255, 255, .65);
            font-size: 12.5px;
            display: block;
        }

        .rc-summary-toggle {
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .2);
            color: #fff;
            border-radius: 9px;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .rc-summary-toggle:hover {
            background: rgba(255, 255, 255, .18);
        }

        .rc-summary-toggle i {
            transition: transform .25s;
        }

        .rc-summary-toggle.collapsed i {
            transform: rotate(-90deg);
        }

        .rc-recruiter-link {
            background: none;
            border: none;
            padding: 0;
            font: inherit;
            text-align: left;
            cursor: pointer;
            color: var(--op-primary);
            font-weight: 600;
            display: block;
            font-size: 12.5px;
            transition: color .2s;
        }

        .rc-recruiter-link:hover {
            color: var(--op-primary-2);
            text-decoration: underline;
        }

        .rc-recruiter-role {
            font-size: 11px;
            color: var(--rc-body);
            display: block;
            margin-top: 1px;
            font-weight: 400;
        }

        .rc-table tfoot td {
            padding: 13px 12px;
            font-weight: 500;
            color: var(--rc-head);
            background: var(--rc-card-2);
            border-top: 2px solid var(--rc-border);
            border-bottom: none;
        }

        .rc-cost-badge {
            color: var(--op-success);
            font-weight: 500;
        }

        .rc-cost-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 15px;
            border-radius: 999px;
            background: rgba(47, 170, 87, .1);
            border: 1px solid rgba(47, 170, 87, .25);
            color: #09b123;
            font-weight: 500;
            font-size: 12.5px;
        }



        .rc-pagination .pagination {
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 0;
        }

        .rc-pagination .page-link {
            border-radius: 11px !important;
            border: 1px solid var(--rc-border);
            color: var(--rc-text);
            background: var(--rc-card);
            padding: 8px 14px;
        }

        .rc-pagination .page-item.active .page-link {
            background: var(--op-primary);
            border-color: var(--op-primary);
            color: #fff;
            box-shadow: 0 10px 18px -10px rgba(63, 62, 237, .8);
        }

        @media (max-width: 991px) {
            .rc-table-wrap {
                overflow-x: auto;
            }
        }

        /* ============================================================
                                                                       MODALS — rc- themed (entrance + premium polish)
                                                                    ============================================================ */
        @keyframes rcModalPop {
            from {
                opacity: 0;
                transform: scale(.9) translateY(18px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes rcMsgIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes rcIconPulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.12);
            }
        }

        @keyframes rcDotDrift {
            from {
                background-position: 0 0;
            }

            to {
                background-position: 40px 40px;
            }
        }

        /* Modals render as siblings of .rc-wrap in the DOM (Bootstrap keeps them
                                                                       at body level), so every color here is either a literal value or one
                                                                       of the :root-scoped variables above — nothing here depends on being
                                                                       nested inside .rc-wrap. Chrome (background/border/shadow) is marked
                                                                       !important so it always wins over the admin theme's own .modal-content
                                                                       / .modal-header rules. */
        .rc-modal .modal-dialog {
            transition: transform .1s;
        }

        .rc-modal.fade .modal-dialog {
            transform: none;
            min-width: 97% !important;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            margin-top: 0;
        }

        .rc-modal .modal-content {
            border-radius: 22px !important;
            box-shadow: var(--rc-shadow-lg) !important;
            max-height: 100vh;
            min-height: 94vh;
            overflow-y: auto;
            background: var(--rc-card) !important;
            animation: rcModalPop .38s cubic-bezier(.2, .9, .32, 1.3) both;
        }

        .rc-modal.rc-modal--tall .modal-content {
            height: 96vh;
        }

        .rc-modal .modal-header {
            position: relative;
            overflow: hidden;
            border-bottom: none !important;
            padding: 24px 28px;
            background: linear-gradient(45deg, #862d6c, #ae6507, #882f66);
            box-shadow: 0 12px 21px -11px color-mix(in srgb, var(--bar, #7c6628) 70%, transparent);
        }

        .rc-modal--danger .modal-header {
            background: radial-gradient(120% 160% at 100% 0%, #ff7a8c 0%, transparent 50%), linear-gradient(115deg, #b3222f 0%, #FF4C61 60%, #ff8a97 100%) !important;
        }

        .rc-modal--wira .modal-header {
            background: radial-gradient(120% 160% at 100% 0%, #a78bfa 0%, transparent 50%), linear-gradient(115deg, #5b3fc7 0%, #7c5cff 60%, #a78bfa 100%) !important;
        }

        .rc-modal .modal-header::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -60px;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, .18) 0%, transparent 70%);
        }

        .rc-modal .modal-header .modal-title {
            position: relative;
            z-index: 1;
            color: #fff !important;
            font-weight: 700;
            font-size: 17px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rc-modal .modal-header .modal-title i {
            color: #fff;
        }

        .rc-modal .modal-header .rc-modal-icon {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            background: rgba(255, 255, 255, .2);
            border: 1px solid rgba(255, 255, 255, .35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #fff;
            animation: rcIconPulse 2.4s ease-in-out infinite;
        }

        .rc-modal .btn-close,
        .rc-modal .btn-close-white {
            position: relative;
            z-index: 3;
            filter: invert(1) brightness(2);
            opacity: .9;
            transition: transform .2s, opacity .2s;
            width: 1em;
            height: 1em;
            padding: .5em;
            cursor: pointer;
        }

        .rc-modal .btn-close:hover {
            opacity: 1;
            transform: scale(1.1);
        }

        .rc-modal .modal-body {
            padding: 18px 28px;
            background: var(--rc-card) !important;
            color: var(--rc-text) !important;
        }

        .rc-modal .border-end {
            border-color: var(--rc-border) !important;
        }

        .rc-modal .bg-light {
            background: var(--rc-card-2) !important;
            color: var(--rc-text) !important;
        }

        .rc-modal .modal-footer {
            padding: 0px 0px;
            border-top: none;
        }

        .rc-modal .rc-btn {
            padding: 10px 18px;
        }

        .rc-modal .spinner-border.text-primary {
            color: #7c5cff !important;
        }

        #wiraCallDetailsLoader p {
            animation: rcFade 1.4s ease-in-out infinite alternate;
            color: var(--rc-body);
        }

        .rc-modal .form-label {
            font-size: 12px;
            letter-spacing: .3px;
            font-weight: 600;
            color: var(--op-primary);
            margin-bottom: 6px;
        }

        .rc-modal .form-control,
        .rc-modal .modern-input {
            background: var(--rc-card-2) !important;
            border: 1px solid var(--rc-border) !important;
            border-radius: 11px !important;
            padding: 11px 14px !important;
            color: var(--rc-text) !important;
            font-size: 13.5px !important;
            transition: border-color .2s, box-shadow .2s;
        }

        .rc-modal .form-control:focus {
            border-color: var(--op-primary) !important;
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12) !important;
            outline: none;
        }

        .rc-modal .form-control[readonly] {
            background: var(--rc-card) !important;
            opacity: .85;
        }

        .rc-modal small.text-muted {
            color: var(--rc-body) !important;
            font-size: 12px;
            line-height: 1.5;
            display: block;
            margin-top: 6px;
        }

        .rc-modal code {
            background: rgba(63, 62, 237, .1);
            color: var(--op-primary);
            padding: 1px 6px;
            border-radius: 6px;
            font-size: 11.5px;
        }

        .rc-modal .alert-info {
            background: rgba(63, 62, 237, .08);
            border: 1px solid rgba(63, 62, 237, .2);
            color: var(--rc-text);
            border-radius: 12px;
            font-size: 13px;
        }

        .rc-modal .alert-warning {
            background: rgba(246, 166, 9, .1);
            border: 1px solid rgba(246, 166, 9, .25);
            color: var(--rc-text);
            border-radius: 12px;
            font-size: 13px;
        }

        .rc-modal #bulk_candidate_count {
            color: var(--op-primary);
            font-weight: 700;
        }

        /* tabs (Overview & Summary / Screening Q&A / Clean Transcription / Original Transcription) */
        .rc-modal .nav-tabs {
            border-bottom: 1px solid var(--rc-border) !important;
            gap: 6px;
            flex-wrap: wrap;
        }

        .rc-modal .nav-tabs .nav-link {
            border: none !important;
            border-radius: 10px 10px 0 0 !important;
            color: var(--rc-body) !important;
            font-weight: 600;
            font-size: 12px;
            padding: 10px 16px;
            background: transparent !important;
            opacity: 1;
        }

        .rc-modal .nav-tabs .nav-link:hover {
            color: var(--op-primary) !important;
        }

        .rc-modal .nav-tabs .nav-link.active {
            color: var(--op-primary) !important;
            background: var(--rc-card-2) !important;
            border-bottom: 2px solid var(--op-primary) !important;
        }

        .rc-modal .tab-content {
            padding-top: 4px;
        }

        /* info boxes: screening summary / score-reason / recruiter-remark */
        .rc-info-box {
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 14px;
            border-left: 4px solid var(--bx, var(--op-primary));
            background: color-mix(in srgb, var(--bx, var(--op-primary)) 7%, var(--rc-card-2));
        }

        .rc-info-box strong {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
            color: var(--bx, var(--op-primary));
            font-size: 13.5px;
        }

        .rc-info-box p {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            color: var(--rc-text);
        }

        /* Screening Q&A table */
        .rc-modal .table-bordered {
            border-color: var(--rc-border) !important;
            color: var(--rc-text) !important;
            margin: 0;
        }

        .rc-modal .table-bordered th,
        .rc-modal .table-bordered td {
            border-color: var(--rc-border) !important;
            padding: 10px 12px;
        }

        .rc-modal .table-light {
            background: var(--rc-card-2) !important;
            color: var(--rc-head) !important;
        }

        /* call summary stat chips (4-up: Status / Role Interest / Score / Hangup Cause) */
        .rc-call-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        @media (max-width: 640px) {
            .rc-call-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .rc-call-stat {
            position: relative;
            overflow: hidden;
            background: var(--rc-card-2);
            border: 1px solid var(--rc-border);
            border-radius: 15px;
            padding: 16px 14px 14px;
            text-align: center;
            transition: transform .25s, box-shadow .25s;
            animation: rcModalPop .4s cubic-bezier(.2, .9, .32, 1.2) both;
        }

        .rc-call-stat:nth-child(1) {
            animation-delay: .05s;
        }

        .rc-call-stat:nth-child(2) {
            animation-delay: .1s;
        }

        .rc-call-stat:nth-child(3) {
            animation-delay: .15s;
        }

        .rc-call-stat:nth-child(4) {
            animation-delay: .2s;
        }

        .rc-call-stat:hover {
            transform: translateY(-3px);
            box-shadow: var(--rc-shadow);
        }

        .rc-call-stat .stat-ic {
            width: 30px;
            height: 30px;
            margin: 0 auto 8px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12.5px;
            color: #fff;
            background: linear-gradient(135deg, #7c5cff, #a78bfa);
        }

        .rc-call-stat .lbl {
            font-size: 11px;
            letter-spacing: .4px;
            color: var(--rc-body);
            font-weight: 700;
            margin-bottom: 4px;
            display: block;
            text-transform: uppercase;
        }

        .rc-call-stat .val {
            font-size: 15.5px;
            font-weight: 700;
            color: var(--rc-head);
            margin: 0;
        }

        .rc-call-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            background: var(--rc-card-2);
            border: 1px solid var(--rc-border);
            border-radius: 15px;
            padding: 15px 18px;
            margin-bottom: 24px;
            animation: rcModalPop .4s cubic-bezier(.2, .9, .32, 1.2) .18s both;
        }

        .rc-call-meta strong {
            color: var(--rc-head);
            font-weight: 600;
        }

        .rc-call-meta .meta-ic {
            width: 27px;
            height: 27px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--rc-body);
            color: #ffffff;
            font-size: 14px;
            margin-right: 8px;
        }

        #detail_duration {
            color: var(--op-primary);
            font-weight: 600;
        }

        /* chat transcript */
        .rc-chat-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            font-size: 14.5px;
            color: var(--rc-head);
            margin-bottom: 12px;
        }

        .rc-chat-title i {
            color: var(--op-purple);
        }

        .rc-chat-scroll {
            max-height: 430px;
            overflow-y: auto;
            padding: 18px;
            border-radius: 16px;
            background: var(--rc-card-2);
            border: 1px solid var(--rc-border);
            animation: rcModalPop .4s cubic-bezier(.2, .9, .32, 1.2) .24s both;
        }

        .rc-chat-msg {
            display: flex;
            align-items: flex-end;
            gap: 9px;
            max-width: 78%;
            margin-bottom: 14px;
            opacity: 0;
            animation: rcMsgIn .35s ease-out forwards;
        }

        .rc-chat-msg:last-child {
            margin-bottom: 0;
        }

        .rc-chat-msg--assistant {
            margin-right: auto;
        }

        .rc-chat-msg--candidate {
            margin-left: auto;
            flex-direction: row-reverse;
        }

        .rc-chat-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12.5px;
            color: #fff;
            box-shadow: 0 6px 14px -6px rgba(63, 62, 237, .5);
        }

        .rc-chat-msg--assistant .rc-chat-avatar {
            background: linear-gradient(135deg, #7c5cff, #a78bfa);
        }

        .rc-chat-msg--candidate .rc-chat-avatar {
            background: linear-gradient(135deg, #3F3EED, #6b6bff);
        }

        .rc-chat-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .2px;
            color: var(--rc-head);
            margin-bottom: 4px;
        }

        .rc-chat-msg--candidate .rc-chat-label {
            text-align: right;
        }

        .rc-chat-bubble {
            padding: 11px 16px;
            border-radius: 17px;
            font-size: 13.5px;
            line-height: 1.55;
            color: var(--rc-text);
            word-break: break-word;
            box-shadow: 0 3px 8px rgba(20, 25, 50, .05);
            transition: transform .2s;
        }

        .rc-chat-msg--assistant .rc-chat-bubble {
            background: var(--rc-card);
            border: 1px solid var(--rc-border);
            border-bottom-left-radius: 4px;
        }

        .rc-chat-msg--candidate .rc-chat-bubble {
            background: linear-gradient(135deg, #3F3EED, #6b6bff);
            color: #fff;
            border-bottom-right-radius: 4px;
        }

        .rc-chat-msg:hover .rc-chat-bubble {
            transform: translateY(-1px);
        }

        .rc-chat-empty {
            text-align: center;
            padding: 30px 0;
            color: var(--rc-body);
            font-size: 13.5px;
        }


        #wiraCallDetailsModal {
            z-index: 1070;
        }

        .rc-remark-edit.has-remark {
            background: rgba(47, 170, 87, .15) !important;
            color: var(--op-success) !important;
            border-color: rgba(47, 170, 87, .3) !important;
        }

        .rc-row-remark-preview {
            font-size: 11px;
            max-width: 145px;
            margin: 3px auto 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .rc-kpi-col-7 {
            flex: 0 0 14.285%;
            max-width: 14.285%;
            padding: 0 6px;
        }

        @media (max-width: 1200px) {
            .rc-kpi-col-7 {
                flex: 0 0 25%;
                max-width: 25%;
                margin-bottom: 12px;
            }
        }

        @media (max-width: 768px) {
            .rc-kpi-col-7 {
                flex: 0 0 50%;
                max-width: 50%;
                margin-bottom: 12px;
            }
        }
    </style>

    <div class="rc-wrap">

        {{-- ============ KPI METRICS ============ --}}
        <div class="row mb-4 g-2">
            <div class="rc-kpi-col-7">
                <div class="rc-kpi rc-anim" style="--kpi-c:#3F3EED; animation-delay:.02s">
                    <div>
                        <div class="rc-kpi-title">Total Calls</div>
                        <h3 class="rc-kpi-value">{{ $metrics['total'] ?? 0 }}</h3>
                    </div>
                    <div class="rc-kpi-ic"><i class="fa fa-phone"></i></div>
                </div>
            </div>
            <div class="rc-kpi-col-7">
                <div class="rc-kpi rc-anim" style="--kpi-c:#0284c7; animation-delay:.04s">
                    <div>
                        <div class="rc-kpi-title">Initiated Calls</div>
                        <h3 class="rc-kpi-value" style="color:#0284c7;">{{ $metrics['initiated'] ?? 0 }}</h3>
                    </div>
                    <div class="rc-kpi-ic"><i class="fa fa-phone-volume"></i></div>
                </div>
            </div>
            <div class="rc-kpi-col-7">
                <div class="rc-kpi rc-anim" style="--kpi-c:#2faa57; animation-delay:.06s">
                    <div>
                        <div class="rc-kpi-title">Calls Answered</div>
                        <h3 class="rc-kpi-value">{{ $metrics['completed'] ?? 0 }}</h3>
                    </div>
                    <div class="rc-kpi-ic"><i class="fa fa-check-circle"></i></div>
                </div>
            </div>
            <div class="rc-kpi-col-7">
                <a href="{{ request()->fullUrlWithQuery(['interest' => 'INTERESTED']) }}" style="text-decoration: none;">
                    <div class="rc-kpi rc-anim" style="--kpi-c:#7c5cff; animation-delay:.08s; cursor: pointer;"
                        title="Click to view all Interested Candidates">
                        <div>
                            <div class="rc-kpi-title">Interested</div>
                            <h3 class="rc-kpi-value">{{ $metrics['interested'] ?? 0 }}</h3>
                        </div>
                        <div class="rc-kpi-ic"><i class="fa fa-heart"></i></div>
                    </div>
                </a>
            </div>
            <div class="rc-kpi-col-7">
                <div class="rc-kpi rc-anim" style="--kpi-c:#F6A609; animation-delay:.10s">
                    <div>
                        <div class="rc-kpi-title">Avg Quality Score</div>
                        <h3 class="rc-kpi-value">{{ $metrics['avg_score'] ?? 0 }}%</h3>
                    </div>
                    <div class="rc-kpi-ic"><i class="fa fa-star"></i></div>
                </div>
            </div>
            <div class="rc-kpi-col-7">
                <div class="rc-kpi rc-anim" style="--kpi-c:#ea580c; animation-delay:.12s">
                    <div>
                        <div class="rc-kpi-title">Busy Calls</div>
                        <h3 class="rc-kpi-value">{{ $metrics['busy'] ?? 0 }}</h3>
                    </div>
                    <div class="rc-kpi-ic"><i class="fa fa-phone-slash"></i></div>
                </div>
            </div>
            <div class="rc-kpi-col-7">
                <div class="rc-kpi rc-anim" style="--kpi-c:#10b981; animation-delay:.14s">
                    <div>
                        <div class="rc-kpi-title">{{ $metrics['pipeline_card_label'] ?? 'Add to Pipeline' }}</div>
                        <h3 class="rc-kpi-value">{{ $metrics['pipeline_card_count'] ?? ($metrics['in_pipeline'] ?? 0) }}
                        </h3>
                    </div>
                    <div class="rc-kpi-ic"><i class="fa fa-user-plus"></i></div>
                </div>
            </div>
        </div>

        @include('reports.partials.wira_second_call_summary')

        {{-- ============ RECRUITER-WISE & SOFTWARE CATEGORY-WISE PERFORMANCE SUMMARY ============ --}}
        @if (isset($userSummary) && count($userSummary) > 0)
            <div class="rc-card rc-anim mb-4" style="animation-delay:.08s">
                <div class="rc-summary-hd">
                    <div>
                        <h4><i class="fa fa-users-cog"></i> Recruiter-Wise &amp; Software Category-Wise Performance Summary
                        </h4>
                        <span>Ground-truth AI calling statistics aggregated by user and category — click a recruiter to see
                            their full call list</span>
                    </div>
                    <button class="rc-summary-toggle" type="button" data-bs-toggle="collapse"
                        data-bs-target="#userSummaryCollapse" onclick="this.classList.toggle('collapsed')">
                        <i class="fa fa-chevron-down"></i> Toggle View
                    </button>
                </div>
                <div class="collapse show" id="userSummaryCollapse" style="padding: 1rem 0 !important;">
                    <div class="rc-table-wrap">
                        <div style="overflow-x:auto;">
                            <table class="rc-table text-center">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th style="text-align:left;">Recruiter Name</th>
                                        <th>Category</th>
                                        <th>Total Calls</th>
                                        <th>Completed</th>
                                        <th>Interested (High/Med)</th>
                                        <th>Busy</th>
                                        <th>Failed / No Answer</th>
                                        <th>Avg Score</th>
                                        <th>Pipeline</th>
                                        <th>Total Duration</th>
                                        @if (in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) ||
                                                Auth::user()->role_id == 1 ||
                                                Auth::user()->parent_id == 0)
                                            <th>Total Cost (Est.)</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($userSummary as $uIdx => $uRow)
                                        <tr>
                                            <td>{{ $uIdx + 1 }}</td>
                                            <td style="text-align:left;">
                                                <button type="button" class="rc-recruiter-link"
                                                    onclick="viewRecruiterCallHistory('{{ $uRow['user_id'] ?? '' }}', '{{ addslashes($uRow['user_name']) }}')">
                                                    {{ $uRow['user_name'] }}
                                                </button>
                                                <span class="rc-recruiter-role">{{ ucfirst($uRow['user_role']) }}</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="rc-badge {{ $uRow['software_category'] === 'offrole' ? 'rc-badge--danger' : 'rc-badge--indigo' }}">
                                                    {{ strtoupper($uRow['software_category']) }}
                                                </span>
                                            </td>
                                            <td><span class="rc-badge rc-badge--muted"
                                                    style="font-size:12.5px;">{{ $uRow['total_calls'] }}</span></td>
                                            <td><span class="rc-badge rc-badge--success">{{ $uRow['completed'] }}</span>
                                            </td>
                                            <td><span
                                                    class="rc-badge rc-badge--indigo">{{ $uRow['interested_count'] }}</span>
                                            </td>
                                            <td><span class="rc-badge rc-badge--amber">{{ $uRow['busy_count'] }}</span>
                                            </td>
                                            <td><span class="rc-badge rc-badge--muted">{{ $uRow['failed_count'] }}</span>
                                            </td>
                                            <td style="font-weight:500;">{{ $uRow['avg_score'] }}%</td>
                                            <td><span
                                                    class="rc-badge rc-badge--purple">{{ $uRow['in_pipeline'] ?? 0 }}</span>
                                            </td>
                                            <td style="color:var(--rc-body); font-weight:500;">
                                                {{ $uRow['total_duration_min'] }} m</td>
                                            @if (in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) ||
                                                    Auth::user()->role_id == 1 ||
                                                    Auth::user()->parent_id == 0)
                                                <td><span class="rc-cost-badge">₹{{ $uRow['total_cost'] }}</span></td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" style="text-align:right;">Summary Total:</td>
                                        <td><span class="rc-badge rc-badge--muted"
                                                style="font-size:12.5px;">{{ $metrics['total'] ?? 0 }}</span></td>
                                        <td><span
                                                class="rc-badge rc-badge--success">{{ $metrics['completed'] ?? 0 }}</span>
                                        </td>
                                        <td><span
                                                class="rc-badge rc-badge--indigo">{{ $metrics['interested'] ?? 0 }}</span>
                                        </td>
                                        <td><span class="rc-badge rc-badge--amber">{{ $metrics['busy'] ?? 0 }}</span></td>

                                        <td><span
                                                class="rc-badge rc-badge--muted">{{ max(0, ($metrics['total'] ?? 0) - (($metrics['completed'] ?? 0) + ($metrics['busy'] ?? 0))) }}</span>
                                        </td>
                                        <td>{{ $metrics['avg_score'] ?? 0 }}%</td>
                                        <td><span class="rc-badge rc-badge--purple">{{ $uRow['in_pipeline'] ?? 0 }}</span>
                                        </td>
                                        <td>{{ $metrics['total_duration_min'] ?? 0 }} m</td>
                                        @if (in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) ||
                                                Auth::user()->role_id == 1 ||
                                                Auth::user()->parent_id == 0)
                                            <td><span class="rc-cost-badge">₹{{ $metrics['total_cost'] ?? '0.00' }}</span>
                                            </td>
                                        @endif
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ============ MAIN TABLE + FILTERS ============ --}}
        <div class="rc-card rc-anim" style="animation-delay:.1s">
            <div class="rc-topbar">
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h4 class="mb-0"><i class="fa fa-chart-line me-2"></i>Outbound Voice Call Analytics</h4>
                        <span class="badge"
                            style="background: linear-gradient(135deg, #2563eb, #1d4ed8); font-size: 13px; font-weight: 600; padding: 6px 12px; border-radius: 8px;">
                            <i class="fa fa-users me-1"></i> {{ $reports->total() }} Candidate(s)
                        </span>
                    </div>
                    <p class="mb-0 mt-1">View candidate response histories, call durations, and transcripts</p>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-end gap-2">
                    <button type="button" class="rc-btn" onclick="triggerRealtimeApiSync(this)"><i
                            class="fa fa-sync me-1"></i> Sync Real-Time AI Calls (API)</button>
                    <a href="{{ route('wira.ai.reports.export_interested', request()->query()) }}" class="rc-btn"
                        style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center;"
                        title="Export only interested candidates date-wise to Excel">
                        <i class="fa fa-file-excel me-1"></i> Export Interested (Excel)
                    </a>
                    @if (in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) ||
                            Auth::user()->role_id == 1 ||
                            Auth::user()->parent_id == 0)
                        <button type="button" class="rc-topbar-admin-btn"
                            style="background: rgba(255, 193, 7, 0.22); border-color: rgba(255, 193, 7, 0.45); color: #fff;"
                            onclick="openReinitiateInitiatedModal()">
                            <i class="fa fa-phone-volume me-1"></i> Re-initiate Stuck / Failed Calls (Admin)
                        </button>
                        <a href="{{ route('wira.ai.cost_analysis') }}" class="rc-topbar-admin-btn">
                            <i class="fa fa-coins"></i> Admin Cost Analysis Report
                        </a>
                    @endif
                </div>
            </div>

            <div class="card-body" style="padding: 0">
                <form action="{{ route('wira.ai.reports') }}" method="GET" class="border-bottom pb-4 mb-4"
                    style="border-color: var(--rc-border) !important;background: white; padding: 23px 40px;">
                    <div class="row align-items-end g-3">
                        <div class="col-xl-2 col-md-6">
                            <label class="rc-field-lbl">Start Date</label>
                            <input type="date" name="start_date" class="rc-input"
                                value="{{ request('start_date') }}">
                        </div>
                        <div class="col-xl-2 col-md-6">
                            <label class="rc-field-lbl">End Date</label>
                            <input type="date" name="end_date" class="rc-input" value="{{ request('end_date') }}">
                        </div>
                        <!-- Manager / Leader Dropdown (Dynamic Hierarchy) -->
                        <div class="col-xl-2 col-md-6">
                            <label class="rc-field-lbl">Manager / Leader</label>
                            <select name="parent_id" id="parent_id" class="rc-input"
                                onchange="getChildrens(this.value)">
                                <option value="">All Managers / Leaders</option>
                                @if (!empty($allParents))
                                    @foreach ($allParents as $role => $parents)
                                        @if (is_array($parents))
                                            <optgroup label="{{ ucfirst($role) }}">
                                                @foreach ($parents as $pId => $pName)
                                                    <option value="{{ $pId }}"
                                                        {{ request('parent_id') == $pId ? 'selected' : '' }}>
                                                        {{ $pName }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @else
                                            <option value="{{ $role }}"
                                                {{ request('parent_id') == $role ? 'selected' : '' }}>
                                                {{ $parents }}
                                            </option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <!-- Recruiter / Team Member Dropdown -->
                        <div class="col-xl-2 col-md-6">
                            <label class="rc-field-lbl">Recruiter (Team Member)</label>
                            <select name="user_id" id="team_member_id" class="rc-input">
                                <option value="">All Recruiters</option>
                                @if (!empty($preloadedChildren))
                                    @foreach ($preloadedChildren as $role => $chUsers)
                                        @if (is_array($chUsers))
                                            <optgroup label="{{ ucfirst($role) }}">
                                                @foreach ($chUsers as $uId => $uName)
                                                    <option value="{{ $uId }}"
                                                        {{ request('user_id') == $uId ? 'selected' : '' }}>
                                                        {{ $uName }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @else
                                            <option value="{{ $role }}"
                                                {{ request('user_id') == $role ? 'selected' : '' }}>
                                                {{ $chUsers }}
                                            </option>
                                        @endif
                                    @endforeach
                                @elseif(!empty($users))
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        @if (isset($clients) && count($clients) > 0)
                            <div class="col-xl-2 col-md-6">
                                <label class="rc-field-lbl">Client</label>
                                <select name="client_id" class="rc-input">
                                    <option value="">All Clients</option>
                                    @foreach ($clients as $cId => $cName)
                                        <option value="{{ $cId }}"
                                            {{ request('client_id') == $cId ? 'selected' : '' }}>{{ $cName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        @if (isset($positions) && count($positions) > 0)
                            <div class="col-xl-2 col-md-6">
                                <label class="rc-field-lbl">Job Position</label>
                                <select name="position_id" class="rc-input">
                                    <option value="">All Positions</option>
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos->id }}"
                                            {{ request('position_id') == $pos->id ? 'selected' : '' }}>
                                            {{ $pos->position_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="col-xl-2 col-md-6">
                            <label class="rc-field-lbl">Pipeline Stage</label>
                            <select name="pipeline_stage" class="rc-input">
                                <option value="">All Pipeline Stages</option>
                                @if (isset($pipelineStages))
                                    @foreach ($pipelineStages as $stgKey => $stgLabel)
                                        <option value="{{ $stgKey }}"
                                            {{ request('pipeline_stage') == $stgKey ? 'selected' : '' }}>
                                            {{ $stgLabel }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-xl-2 col-md-6">
                            <label class="rc-field-lbl">Call Status</label>
                            <select name="status" class="rc-input">
                                <option value="">All Statuses</option>
                                <option value="initiated" {{ request('status') == 'initiated' ? 'selected' : '' }}>
                                    Initiated</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In
                                    Progress</option>
                                <option value="finalizing" {{ request('status') == 'finalizing' ? 'selected' : '' }}>
                                    Finalizing</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                    Completed</option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed
                                </option>
                                <option value="no_answer" {{ request('status') == 'no_answer' ? 'selected' : '' }}>No
                                    Answer</option>
                                <option value="busy" {{ request('status') == 'busy' ? 'selected' : '' }}>Busy</option>
                                <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Canceled
                                </option>
                            </select>
                        </div>
                        <div class="col-xl-2 col-md-6">
                            <label class="rc-field-lbl">Candidate Interest</label>
                            @php
                                $curInt = strtoupper(trim(request('interest', request('job_interest', ''))));
                            @endphp
                            <select name="interest" class="rc-input">
                                <option value="">All Candidates</option>
                                <option value="INTERESTED" {{ $curInt === 'INTERESTED' ? 'selected' : '' }}>
                                    Interested (High &amp; Medium)
                                </option>
                                <option value="HIGH" {{ $curInt === 'HIGH' ? 'selected' : '' }}>
                                    High Interest
                                </option>
                                <option value="MED" {{ in_array($curInt, ['MED', 'MEDIUM']) ? 'selected' : '' }}>
                                    Medium Interest
                                </option>
                                <option value="LOW"
                                    {{ in_array($curInt, ['LOW', 'NOT_INTERESTED']) ? 'selected' : '' }}>
                                    Not Interested / Low
                                </option>
                            </select>
                        </div>
                        <div class="col-xl-2 col-md-6">
                            <label class="rc-field-lbl">Score Range</label>
                            <select name="score_min" class="rc-input">
                                <option value="">All</option>
                                <option value="90" {{ request('score_min') == '90' ? 'selected' : '' }}>90%+</option>
                                <option value="80" {{ request('score_min') == '80' ? 'selected' : '' }}>80%+</option>
                                <option value="70" {{ request('score_min') == '70' ? 'selected' : '' }}>70%+</option>
                                <option value="60" {{ request('score_min') == '60' ? 'selected' : '' }}>60%+</option>
                                <option value="50" {{ request('score_min') == '50' ? 'selected' : '' }}>50%+</option>
                                <option value="40" {{ request('score_min') == '40' ? 'selected' : '' }}>40%+</option>
                            </select>
                        </div>
                        <div class="col-xl-2 col-md-6">
                            <label class="rc-field-lbl">Software Category</label>
                            <select class="rc-input" disabled title="Only your own software category is shown">
                                <option>
                                    {{ ucwords(str_replace(['-', '_'], ' ', \App\Services\WiraReportScope::category())) }}
                                </option>
                            </select>
                        </div>

                        @include('reports.partials.wira_second_call_filter')

                        <div class="col-12 d-flex flex-wrap justify-content-end gap-2 mt-2" style="white-space: nowrap;">

                            <a href="{{ route('wira.ai.reports') }}" class="rc-btn">Reset Filters</a>
                            <button type="submit" class="rc-btn rc-btn--primary"><i class="fa fa-filter me-1"></i> Apply
                                Filters</button>
                            <a href="{{ route('wira.ai.reports.export_interested', request()->query()) }}" class="rc-btn"
                                style="background: #10b981; color: white; border-color: #059669; text-decoration: none;"
                                title="Export only interested candidates date-wise to Excel">
                                <i class="fa fa-file-excel me-1"></i> Export Interested (Excel)
                            </a>
                        </div>
                    </div>
                </form>

                {{-- Active Filter Results Summary Banner --}}
                @php
                    $hasAnyActiveFilter =
                        ($metrics['has_active_filters'] ?? false) ||
                        request()->filled('start_date') ||
                        request()->filled('end_date') ||
                        request()->filled('user_id') ||
                        request()->filled('position_id') ||
                        request()->filled('client_id') ||
                        request()->filled('software_category');
                @endphp

                @if ($hasAnyActiveFilter)
                    <div class="d-flex align-items-center justify-content-between flex-wrap p-3 mb-3 mx-4"
                        style="background: rgba(37, 99, 235, 0.06); border: 1px solid rgba(37, 99, 235, 0.18); border-radius: 12px; gap: 10px;">
                        <div class="d-flex align-items-center flex-wrap gap-2" style="font-size: 13px;">
                            <span class="fw-bold text-dark"><i class="fa fa-filter text-primary me-1"></i> Filter
                                Applied:</span>
                            <span class="badge bg-primary fs-6 px-3 py-1" style="border-radius: 8px; font-weight: 600;">
                                <i class="fa fa-check-circle me-1"></i> {{ $reports->total() }} Candidate(s) Found
                            </span>
                            @if (request()->filled('pipeline_stage'))
                                <span class="badge bg-white text-dark border px-2 py-1"><i
                                        class="fa fa-code-branch text-success me-1"></i> Pipeline Stage:
                                    <b>{{ $pipelineStages[request('pipeline_stage')] ?? ucfirst(request('pipeline_stage')) }}</b></span>
                            @endif
                            @if (request()->filled('interest'))
                                <span class="badge bg-white text-dark border px-2 py-1"><i
                                        class="fa fa-heart text-danger me-1"></i> Interest:
                                    <b>{{ request('interest') }}</b></span>
                            @endif
                            @if (request()->filled('status'))
                                <span class="badge bg-white text-dark border px-2 py-1"><i
                                        class="fa fa-phone text-info me-1"></i> Status:
                                    <b>{{ ucfirst(request('status')) }}</b></span>
                            @endif
                            @if (request()->filled('score_min'))
                                <span class="badge bg-white text-dark border px-2 py-1"><i
                                        class="fa fa-star text-warning me-1"></i> Score:
                                    <b>{{ request('score_min') }}%+</b></span>
                            @endif
                            @if (request()->filled('start_date') || request()->filled('end_date'))
                                <span class="badge bg-white text-dark border px-2 py-1"><i
                                        class="fa fa-calendar text-primary me-1"></i> Date:
                                    <b>{{ request('start_date', 'All') }} to {{ request('end_date', 'All') }}</b></span>
                            @endif
                        </div>
                        <div>
                            <a href="{{ route('wira.ai.reports') }}" class="btn btn-sm btn-outline-danger"
                                style="border-radius: 6px; font-size: 12px;">
                                <i class="fa fa-times me-1"></i> Reset Filters
                            </a>
                        </div>
                    </div>
                @endif

                @if ($reports->isEmpty())
                    <div class="rc-empty">
                        <i class="fa-solid fa-folder-open"></i>
                        <h5 class="mb-1">No call histories found matching filters</h5>
                        <p class="text-muted mb-0">Try clearing date ranges or check candidate configurations.</p>
                    </div>
                @else
                    @include('reports.partials.wira_second_call_bulkbar')

                    <div class="rc-table-wrap">
                        <div class="table-responsive report-table-scroll">
                            <table class="rc-table text-center" id="reportTable">
                                <thead>
                                    <tr>
                                        <th style="width: 40px;">
                                            <input type="checkbox" id="selectAllWiraRows"
                                                onclick="toggleSelectAllWiraRows(this)">
                                        </th>
                                        <th>S.No</th>
                                        <th>Candidate</th>
                                        <th>Phone Number</th>
                                        <th>Job Position</th>
                                        <th>Client</th>
                                        <th>Location</th>
                                        <th>Recruiter</th>
                                        <th>Manager</th>
                                        <th>Duration</th>

                                        @if (in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) ||
                                                Auth::user()->role_id == 1 ||
                                                Auth::user()->parent_id == 0)
                                            <th>Call Cost (₹)</th>
                                        @endif

                                        <th>Score</th>
                                        <th>Status</th>
                                        <th>2nd Call</th>
                                        <th>Pipeline Action</th>
                                        <th>History Log</th>
                                        <th>Alloted To</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reports as $index => $item)
                                        @php
                                            $rowCandId =
                                                $item->candidate_id ??
                                                ($item->callingSheet ? $item->callingSheet->id : null);
                                            $rowSheetId = $item->calling_sheet_id ?? null;
                                            $rowSource = $item->candidate_id ? 'candidate' : 'sheet';
                                            $rowPosId =
                                                $item->position_id ??
                                                ($item->callingSheet ? $item->callingSheet->position_id : null);
                                            $rowDateTime = $item->created_at
                                                ? $item->created_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A')
                                                : 'N/A';
                                            $rowRecruiter = $item->user->name ?? 'Unknown';
                                            $rowManager = $item->user
                                                ? ($item->user->realparent
                                                    ? $item->user->realparent->name
                                                    : ($item->user->parent
                                                        ? $item->user->parent->name
                                                        : 'Admin'))
                                                : 'N/A';
                                            $rowPosition = $item->position;
                                            $rowClient = $rowPosition ? $rowPosition->clientNameText() : null;
                                            if (!$rowClient) {
                                                $rowClient = $item->company_name ?: '-';
                                            }
                                            $rowLocation = $rowPosition ? $rowPosition->locationText() : null;
                                            if (!$rowLocation) {
                                                $rowLocation = '-';
                                            }
                                        @endphp
                                        <tr id="wira-row-{{ $item->call_id }}"
                                            data-job-id="{{ is_numeric($item->call_id) ? $item->call_id : '' }}"
                                            data-phone="{{ $item->phone_number }}" data-datetime="{{ $rowDateTime }}"
                                            data-recruiter="{{ $rowRecruiter }}" data-manager="{{ $rowManager }}"
                                            data-remark="{{ $item->recruiter_remark ?? '' }}">
                                            <td>
                                                <input type="checkbox" class="wira-row-checkbox"
                                                    value="{{ $item->id }}" data-call-id="{{ $item->call_id }}"
                                                    data-candidate-id="{{ $rowCandId }}"
                                                    data-sheet-id="{{ $rowSheetId }}"
                                                    data-source="{{ $rowSource }}"
                                                    data-phone="{{ $item->phone_number }}"
                                                    data-position-id="{{ $rowPosId }}"
                                                    data-status="{{ $item->status }}"
                                                    data-hangup="{{ $item->hangup_cause }}"
                                                    onchange="updateWiraSelectedCount()">
                                            </td>
                                            <td>{{ $reports->firstItem() + $index }}</td>
                                            <td class="cand-name" style="text-transform: capitalize; font-weight: 500;">
                                                {{ ucwords(strtolower(trim($item->candidate->name ?? ($item->callingSheet->candidate_name ?? 'N/A')))) }}
                                                <i class="fa-regular fa-clock rc-hint-ic"
                                                    title="Hover row for date, recruiter & remark"></i>
                                            </td>
                                            <td>{{ $item->phone_number }}</td>
                                            <td><span
                                                    class="rc-badge rc-badge--muted">{{ $item->position->position_name ?? ($item->candidate->apply_for ?? ($item->callingSheet->position ?? 'N/A')) }}</span>
                                            </td>
                                            <td style="font-size: 13px;">{{ $rowClient }}</td>
                                            <td style="font-size: 13px;">{{ $rowLocation }}</td>
                                            <td>
                                                <div style="font-weight: 600; color: #1e293b; font-size: 13px;">
                                                    {{ $rowRecruiter }}</div>
                                            </td>
                                            <td>
                                                <span class="rc-badge rc-badge--muted"
                                                    style="font-size: 11px; padding: 3px 8px; font-weight: 500;"
                                                    title="Recruiter Manager: {{ $rowManager }}">
                                                    <i class="fa fa-user-tie me-1 text-secondary"></i>{{ $rowManager }}
                                                </span>
                                            </td>
                                            <td class="wira-duration">
                                                @if ($item->duration !== null && $item->duration >= 0)
                                                    @php
                                                        $mins = floor($item->duration / 60);
                                                        $secs = $item->duration % 60;
                                                    @endphp
                                                    <span class="rc-duration"><i class="fa-regular fa-clock"></i>
                                                        {{ $mins > 0 ? $mins . 'm ' : '' }}{{ $secs }}s</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            @if (in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) ||
                                                    Auth::user()->role_id == 1 ||
                                                    Auth::user()->parent_id == 0)
                                                @php
                                                    $rawCost = floatval($item->total_cost ?? 0);
                                                    $durSec = intval($item->duration ?? 0);
                                                    if ($rawCost > 0) {
                                                        if ($rawCost >= 1.0 && $rawCost <= 20.0) {
                                                            $costInr = ($rawCost / 100.0) * 85.0;
                                                        } elseif ($rawCost < 1.0) {
                                                            $costInr = $rawCost * 85.0;
                                                        } elseif ($rawCost > 20.0) {
                                                            $costInr = $rawCost / 100.0;
                                                        } else {
                                                            $costInr = $rawCost;
                                                        }
                                                    } elseif ($durSec > 0) {
                                                        $costInr = ($durSec / 60.0) * 1.5;
                                                    } else {
                                                        $costInr = 0;
                                                    }
                                                @endphp
                                                <td><span class="rc-cost-pill">₹{{ number_format($costInr, 2) }}</span>
                                                </td>
                                            @endif
                                            <td class="wira-score" style="font-weight:600;">
                                                {{ $item->score !== null ? $item->score . '%' : '-' }}
                                                @php
                                                    $onCats = function_exists('ONROLE_CATEGORY')
                                                        ? ONROLE_CATEGORY()
                                                        : ['onrole', 'franchise-onrole', 'onrole-franchise'];
                                                    $isOnrole = in_array(
                                                        strtolower($item->software_category ?? ''),
                                                        $onCats,
                                                    );

                                                    $jInt = strtoupper(trim($item->job_interest ?? ''));
                                                    $cInt = strtoupper(trim($item->interest ?? ''));
                                                    $hangup = strtolower(trim($item->hangup_cause ?? ''));

                                                    $isNegative =
                                                        in_array($jInt, ['LOW', 'NOT_INTERESTED']) ||
                                                        in_array($cInt, ['LOW', 'NOT_INTERESTED']) ||
                                                        in_array($hangup, [
                                                            'candidate_not_interested',
                                                            'language_barrier',
                                                            'no_response',
                                                        ]);

                                                    $hasValidCall =
                                                        $item->status === 'completed' &&
                                                        ($item->duration ?? 0) >= 20 &&
                                                        !in_array($hangup, [
                                                            'no_response',
                                                            'no_answer',
                                                            'candidate_busy',
                                                            'busy',
                                                            'candidate_not_interested',
                                                            'language_barrier',
                                                        ]);

                                                    $hasPassedScore = $isOnrole
                                                        ? $item->score !== null && (int) $item->score >= 50
                                                        : true;

                                                    $isHigh =
                                                        !$isNegative &&
                                                        ($jInt === 'HIGH' || (empty($jInt) && $cInt === 'HIGH'));
                                                    $isMed =
                                                        !$isNegative &&
                                                        (in_array($jInt, ['MED', 'MEDIUM']) ||
                                                            (empty($jInt) && in_array($cInt, ['MED', 'MEDIUM'])));

                                                    $isPassedInterest =
                                                        ($isHigh || $isMed) && $hasValidCall && $hasPassedScore;
                                                @endphp
                                                @if ($isPassedInterest)
                                                    <div><span class="rc-badge rc-badge--success"
                                                            style="font-size: 9.5px; padding: 2px 7px; margin-top: 3px;"
                                                            title="Interested Candidate ({{ $isHigh ? 'HIGH' : 'MED' }})"><i
                                                                class="fa fa-heart me-1"></i>{{ $isHigh ? 'HIGH' : 'MED' }}</span>
                                                    </div>
                                                @elseif($isNegative || ($isOnrole && $item->score !== null && (int) $item->score < 50))
                                                    <div><span class="rc-badge rc-badge--muted"
                                                            style="font-size: 9.5px; padding: 2px 7px; margin-top: 3px;"><i
                                                                class="fa fa-thumbs-down me-1"></i>LOW</span></div>
                                                @endif
                                            </td>
                                            <td class="wira-status">
                                                @php
                                                    $statusBadge = 'badge-secondary';
                                                    if ($item->status === 'initiated') {
                                                        $statusBadge = 'badge-warning text-dark';
                                                    } elseif (in_array($item->status, ['in_progress', 'finalizing'])) {
                                                        $statusBadge = 'badge-info';
                                                    } elseif ($item->status === 'completed') {
                                                        $statusBadge = 'badge-success';
                                                    } elseif ($item->status === 'failed') {
                                                        $statusBadge = 'badge-danger';
                                                    } elseif ($item->status === 'no_answer') {
                                                        $statusBadge = 'badge-dark';
                                                    } elseif (
                                                        $item->status === 'busy' ||
                                                        $item->hangup_cause === 'candidate_busy'
                                                    ) {
                                                        $statusBadge = 'badge-warning text-dark';
                                                    } elseif ($item->status === 'canceled') {
                                                        $statusBadge = 'badge-secondary';
                                                    }
                                                @endphp
                                                <span
                                                    class="badge {{ $statusBadge }}">{{ $item->hangup_cause === 'candidate_busy' ? 'Busy' : ucwords(str_replace('_', ' ', $item->status)) }}</span>
                                            </td>
                                            <td class="wira-second-call">
                                                @include('reports.partials.wira_second_call_cell')
                                            </td>
                                            <td class="wira-pipeline-action">
                                                @php
                                                    $candId =
                                                        $item->candidate_id ??
                                                        ($item->callingSheet ? $item->callingSheet->id : null);
                                                    $posId =
                                                        $item->position_id ??
                                                        ($item->callingSheet ? $item->callingSheet->position_id : null);
                                                    $inPipeline = !empty($item->pipeline_record);
                                                    $pStage =
                                                        $item->pipeline_stage ??
                                                        ($item->pipeline_record->stage ?? 'sourcing');
                                                @endphp
                                                @if ($inPipeline)
                                                    <span class="rc-badge rc-badge--success"
                                                        title="In Pipeline ({{ ucfirst($pStage) }})"><i
                                                            class="fa fa-check-circle"></i> {{ ucfirst($pStage) }}</span>
                                                @elseif($candId && $posId)
                                                    <button class="rc-pipeline-btn"
                                                        onclick="addWiraCandidateToPipeline({{ $candId }}, {{ $posId }}, this)">
                                                        <i class="fa fa-plus-circle"></i> Pipeline
                                                    </button>
                                                @else
                                                    <span class="text-muted fs-12">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-inline-flex align-items-center" style="gap:6px;">
                                                    <span class="rc-view-btn action-btn-view"
                                                        onclick="viewWiraCallDetails('{{ $item->call_id }}')">
                                                        <i class="fa fa-eye"></i> View </span>
                                                    <span class="rc-remark-edit"
                                                        id="remark-edit-btn-{{ $item->id }}"
                                                        title="Add/Edit Recruiter Remark"
                                                        data-remark="{{ htmlspecialchars($item->recruiter_remark ?? '', ENT_QUOTES) }}"
                                                        onclick="openWiraRemarkModal('{{ $item->id }}', this)">
                                                        <i class="fa fa-pencil"></i>
                                                    </span>
                                                    <span class="rc-remark-edit"
                                                        onclick="openWiraResumeModal('{{ $item->id }}')">
                                                        <i class="fa fa-file-arrow-up"></i>
                                                    </span>
                                                </div>
                                            </td>


                                            <td class="wira-alloted-to">
                                                <select name="allote_to" class="form-control"
                                                    data-id="{{ $item->id }}" style="width:104px;"
                                                    onchange="wiraAiDataAllote(this)">
                                                    <option value="">Allote To</option>
                                                    @foreach ($fusers as $user)
                                                        <option value="{{ $user->id }}"
                                                            {{ $item->alloted_to == $user->id ? 'selected' : '' }}>
                                                            {{ $user->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>


                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <td colspan="9" style="text-align:right;">Page Total:</td>
                                        <td class="wira-duration">
                                            @php
                                                $pageSec = $reports->sum('duration') ?? 0;
                                                $pageMin = round($pageSec / 60, 1);
                                            @endphp
                                            <span class="rc-duration"><i class="fa-regular fa-clock"></i>
                                                {{ $pageMin }} m</span>
                                        </td>
                                        @if (in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) ||
                                                Auth::user()->role_id == 1 ||
                                                Auth::user()->parent_id == 0)
                                            @php
                                                $pageCostSum = 0;
                                                foreach ($reports as $pItem) {
                                                    $rC = floatval($pItem->total_cost ?? 0);
                                                    $dS = intval($pItem->duration ?? 0);
                                                    if ($rC > 0) {
                                                        if ($rC >= 1.0 && $rC <= 20.0) {
                                                            $pageCostSum += ($rC / 100.0) * 85.0;
                                                        } elseif ($rC < 1.0) {
                                                            $pageCostSum += $rC * 85.0;
                                                        } elseif ($rC > 20.0) {
                                                            $pageCostSum += $rC / 100.0;
                                                        } else {
                                                            $pageCostSum += $rC;
                                                        }
                                                    } elseif ($dS > 0) {
                                                        $pageCostSum += ($dS / 60.0) * 1.5;
                                                    }
                                                }
                                            @endphp
                                            <td><span class="rc-cost-pill">₹{{ number_format($pageCostSum, 2) }}</span>
                                            </td>
                                        @endif
                                        <td colspan="5"></td>
                                        <td colspan="5"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 pt-3"
                        style="border-top: 1px solid var(--rc-border);">
                        <div class="d-flex align-items-center flex-wrap" style="gap:14px;">
                            <div class="text-muted" style="font-size: 13px;">
                                Showing {{ $reports->firstItem() }} to {{ $reports->lastItem() }} of
                                {{ $reports->total() }} call histories
                            </div>
                            @if (in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) ||
                                    Auth::user()->role_id == 1 ||
                                    Auth::user()->parent_id == 0)
                                <span class="rc-cost-pill"><i class="fa fa-money-bill-wave"></i> Total Filtered Calling
                                    Cost: ₹{{ $metrics['total_cost'] ?? '0.00' }}</span>
                            @endif
                        </div>
                        <div class="rc-pagination">
                            {{ $reports->appends(request()->all())->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ============ FLOATING ROW-HOVER TOOLTIP (Date/Time + Recruiter + Remark) ============ --}}
    <div class="rc-row-tooltip" id="rcRowTooltip">
        <div class="rc-tooltip-row" id="rcTooltipDate"></div>
        <div class="rc-tooltip-row" id="rcTooltipRecruiter"></div>
        <div class="rc-tooltip-row" id="rcTooltipRemark"></div>
    </div>

    {{-- ============ CALL DETAILS MODAL (matches new design exactly) ============ --}}
    <div class="modal fade rc-modal" id="wiraCallDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content" style="z-index:9999;">
                <div class="modal-header">
                    <h5 class="modal-title"><span class="rc-modal-icon"><i class="fa fa-wave-square"></i></span> WIRA
                        Voice Call Details</h5>
                    <div class="modal-footer">
                        <button type="button" class="rc-btn" data-dismiss="modal"
                            data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
                <div class="modal-body text-start" id="wiraCallDetailsBody">
                    <div class="text-center my-4 py-4" id="wiraCallDetailsLoader">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Fetching latest call details and transcript...</p>
                    </div>

                    <div class="d-none" id="wiraCallDetailsContent">
                        <ul class="nav nav-tabs mb-3" id="wiraCallTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-summary-link" data-bs-toggle="tab"
                                    data-bs-target="#tab-summary" type="button" role="tab">
                                    <i class="fa fa-align-left me-1"></i>Overview &amp; Summary
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-qa-link" data-bs-toggle="tab" data-bs-target="#tab-qa"
                                    type="button" role="tab">
                                    <i class="fa fa-list-check me-1"></i>Screening Q&amp;A
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-clean-transcript-link" data-bs-toggle="tab"
                                    data-bs-target="#tab-clean-transcript" type="button" role="tab">
                                    <i class="fa fa-language me-1"></i>Clean Transcription (English)
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-raw-transcript-link" data-bs-toggle="tab"
                                    data-bs-target="#tab-raw-transcript" type="button" role="tab">
                                    <i class="fa fa-comments me-1"></i>Original Transcription
                                </button>
                            </li>
                            @include('reports.partials.wira_second_call_tab_link')
                        </ul>

                        <div class="tab-content" id="wiraCallTabsContent">
                            {{-- TAB 1: Overview & Summary --}}
                            <div class="tab-pane fade show active" id="tab-summary" role="tabpanel">
                                <div class="rc-call-stats">
                                    <div class="rc-call-stat"><span class="lbl">Status</span>
                                        <p class="val" id="detail_status">-</p>
                                    </div>
                                    <div class="rc-call-stat"><span class="lbl">Role Interest</span>
                                        <p class="val" id="detail_job_interest">-</p>
                                    </div>
                                    <div class="rc-call-stat"><span class="lbl">AI Score</span>
                                        <p class="val" id="detail_score" style="color:var(--op-success);">-</p>
                                    </div>
                                    <div class="rc-call-stat"><span class="lbl">Hangup Cause</span>
                                        <p class="val" id="detail_hangup_cause" style="color:var(--op-primary);">-</p>
                                    </div>
                                </div>

                                <div class="rc-call-meta">
                                    <div><span class="meta-ic" style="background:#4f46e5;"><i class="fa fa-user-tie"
                                                style="color:white;"></i></span><strong>Recruiter:</strong> <span
                                            id="detail_recruiter">-</span> &bull; <strong>Manager:</strong> <span
                                            id="detail_manager">-</span></div>
                                    <div><span class="meta-ic"><i class="fa fa-clock"
                                                style="color:white;"></i></span><strong>Duration:</strong> <span
                                            id="detail_duration">-</span></div>
                                    <div id="detail_cost_wrapper" class="d-none"><span class="meta-ic"
                                            style="background:var(--op-success);"><i class="fa fa-rupee-sign"
                                                style="color:white;"></i></span><strong>Call Cost:</strong> <span
                                            id="detail_cost" style="color:var(--op-success); font-weight:700;">-</span>
                                    </div>
                                    <div id="recording_container" style="width:60%;"></div>
                                </div>

                                <div class="rc-info-box" style="--bx:var(--op-primary);" id="detail_summary_box">
                                    <strong><i class="fa fa-align-left"></i> Screening Summary</strong>
                                    <p id="detail_summary"></p>
                                </div>

                                <div class="rc-info-box d-none" style="--bx:var(--op-amber);"
                                    id="detail_score_reason_box">
                                    <strong><i class="fa fa-star"></i> Score Evaluation Reason</strong>
                                    <p id="detail_score_reason"></p>
                                </div>

                                <div class="rc-info-box d-none" style="--bx:#22c55e;" id="detail_recruiter_remark_box">
                                    <strong><i class="fa fa-comment-dots"></i> Recruiter Action Remark</strong>
                                    <p id="detail_recruiter_remark"></p>
                                </div>
                            </div>

                            {{-- TAB 2: Screening Q&A --}}
                            <div class="tab-pane fade" id="tab-qa" role="tabpanel">
                                <div class="table-responsive rc-table-wrap" id="detail_qa_box">
                                    <table class="table table-bordered mb-0 align-middle fs-13 text-start">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 35%;">Question</th>
                                                <th style="width: 30%;">Candidate Answer</th>
                                                <th style="width: 35%;">AI Inference</th>
                                            </tr>
                                        </thead>
                                        <tbody id="detail_qa_table_body"></tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- TAB 3: Clean Transcription (English) --}}
                            <div class="tab-pane fade" id="tab-clean-transcript" role="tabpanel">
                                <div class="rc-chat-scroll" id="detail_clean_transcript_box"></div>
                            </div>

                            {{-- TAB 4: Original Transcription --}}
                            <div class="tab-pane fade" id="tab-raw-transcript" role="tabpanel">
                                <div class="rc-chat-scroll" id="detail_raw_transcript_box"></div>
                            </div>

                            @include('reports.partials.wira_second_call_tab_pane')
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('reports.partials.wira_resume_update')

    {{-- ============ RECRUITER CALL HISTORY POPUP (click a name in Performance Summary) ============ --}}
    <div class="modal fade rc-modal rc-modal--recruiter" id="recruiterCallHistoryModal" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="max-width: 920px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><span class="rc-modal-icon"><i class="fa fa-user-tie"></i></span> <span
                            id="recruiterHistoryName">Recruiter</span> — All Calls</h5>
                    <div class="modal-footer">
                        <button type="button" class="rc-btn" data-dismiss="modal"
                            data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
                <div class="modal-body text-start" id="recruiterHistoryBody">
                    <div class="text-center my-4 py-4" id="recruiterHistoryLoader">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Fetching this recruiter's full call list...</p>
                    </div>
                    <div class="d-none" id="recruiterHistoryContent">
                        <div class="rc-table-wrap">
                            <div style="overflow-x:auto; max-height: 60vh; overflow-y:auto;">
                                <table class="rc-table text-center">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Candidate</th>
                                            <th>Phone Number</th>
                                            <th>Job Position</th>
                                            <th>Duration</th>
                                            @if (in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) ||
                                                    Auth::user()->role_id == 1 ||
                                                    Auth::user()->parent_id == 0)
                                                <th>Call Cost (₹)</th>
                                            @endif
                                            <th>Score</th>
                                            <th>Status</th>
                                            <th>Pipeline Action</th>
                                            <th>History Log</th>
                                            <th>Alloted To</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recruiterHistoryTableBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="rc-empty d-none" id="recruiterHistoryEmpty">
                        <i class="fa-solid fa-phone-slash"></i>
                        <h5 class="mb-1">No calls found for this recruiter</h5>
                        <p class="text-muted mb-0">This recruiter has no logged AI calls matching the current filters.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ============ RECRUITER REMARK MODAL ============ --}}
    <div class="modal fade rc-modal" id="wiraRemarkModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-comment-dots me-2"></i>Recruiter Action Remark</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <input type="hidden" id="wira_remark_call_id">
                    <div class="mb-3">
                        <label class="form-label">Action Remark / Recruiter Note</label>
                        <textarea id="wira_remark_text" class="form-control" rows="4"
                            placeholder="Enter what action was taken for candidate (e.g., Scheduled interview for Monday 11 AM, Interested in remote work, Call back requested at 5 PM, etc.)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="rc-btn" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="rc-btn rc-btn--primary" id="saveWiraRemarkBtn"
                        onclick="saveWiraRecruiterRemark()">
                        <i class="fa fa-save me-1"></i> Save Remark
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ BULK RECALL MODAL ============ --}}
    <div class="modal fade rc-modal rc-modal--wira" id="bulkWiraCallModal" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-phone-volume me-2"></i>Configure Bulk Outbound AI Recall</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="bulkWiraCallForm">
                    @csrf
                    <input type="hidden" name="source" id="bulk_wira_source" value="candidate">
                    <div id="bulk_sheet_ids_container"></div>
                    <div class="modal-body text-start">
                        <div class="alert alert-info p-3 mb-3">
                            <i class="fa fa-info-circle me-1"></i> <strong>Selected Candidates to Recall:</strong>
                            <span id="bulk_candidate_count" class="rc-badge rc-badge--indigo">0</span> candidates.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Job Position</label>
                            <select name="position_id" id="bulk_wira_position_id" class="form-control" required
                                onchange="handleBulkPositionChange(this.value)">
                                <option value="">-- Select Position --</option>
                                @if (isset($positions) && count($positions) > 0)
                                    @foreach ($positions as $pos)
                                        <option value="{{ $pos->id }}">{{ $pos->position_name }}
                                            ({{ $pos->findClientGet->name ?? 'White Force' }})
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" id="bulk_wira_company_name" name="company_name" class="form-control"
                                readonly value="White Force">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Screening Language</label>
                            @php
                                $userCat = optional(Auth::user())->software_category ?? 'offrole';
                                $defLang = $userCat === 'onrole' ? 'en' : 'hi';
                            @endphp
                            <select name="language" id="bulk_wira_language" class="form-control" required>
                                <option value="hi" {{ $defLang == 'hi' ? 'selected' : '' }}>Hindi (हिन्दी)</option>
                                <option value="en" {{ $defLang == 'en' ? 'selected' : '' }}>English</option>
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
                            <textarea name="intro" id="bulk_wira_intro" class="form-control" rows="3" required></textarea>
                            <small class="text-muted">Use <code>${name}</code>, <code>${jobTitle}</code>, and
                                <code>${companyName}</code> placeholders.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Job Description (JD)</label>
                            <textarea name="job_description" id="bulk_wira_jd" class="form-control" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="rc-btn" data-dismiss="modal"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="rc-btn rc-btn--wira" id="bulkWiraSubmitBtn"><i
                                class="fa fa-phone-volume me-1"></i> Initiate Bulk Recall</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ============ ADMIN RE-CALL BY DATE MODAL ============ --}}
    <div class="modal fade rc-modal rc-modal--danger" id="reinitiateByDateModal" tabindex="-1" role="dialog"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-calendar-alt me-2"></i>Re-call Pending / Initiated Calls By
                        Date</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="reinitiateByDateForm" onsubmit="submitReinitiateByDate(event)">
                    @csrf
                    <div class="modal-body text-start">
                        <div class="alert alert-warning p-3 mb-3">
                            <i class="fa fa-exclamation-triangle me-1"></i> Select a date to re-initiate candidate calls
                            that are stuck in <strong>Initiated / Pending</strong> status for all users.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Target Date</label>
                            <input type="date" name="target_date" id="reinitiate_target_date" class="form-control"
                                required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Call Status</label>
                            <select name="target_status" id="reinitiate_target_status" class="form-control" required>
                                <option value="initiated" selected>Initiated / Pending Calls Only</option>
                                <option value="failed">Failed Calls Only</option>
                                <option value="busy">Busy Candidates Only</option>
                                <option value="all_unanswered">Initiated, Failed, Busy &amp; No Answer Calls</option>
                            </select>
                        </div>
                        @if (count($users) > 0)
                            <div class="mb-3">
                                <label class="form-label">Recruiter Filter (Optional)</label>
                                <select name="target_user_id" id="reinitiate_target_user_id" class="form-control">
                                    <option value="">All Recruiters</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="rc-btn" data-dismiss="modal"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="rc-btn rc-btn--danger" id="reinitiateByDateSubmitBtn">
                            <i class="fa fa-phone-volume me-1"></i> Re-initiate Calls
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        var activeWiraCallData = null;

        function formatDurationSeconds(seconds) {
            if (seconds === null || seconds === undefined) return '-';
            seconds = parseInt(seconds) || 0;
            var m = Math.floor(seconds / 60);
            var s = seconds % 60;
            return m > 0 ? (m + ':' + String(s).padStart(2, '0') + ' min') : (s + ' sec');
        }

        // ---------- row-hover tooltip (date, recruiter & remark), same behaviour as the new design ----------
        $(document).on('mouseenter', '#reportTable tbody tr', function() {
            var $row = $(this);
            $('#rcTooltipDate').html('<i class="fa-regular fa-calendar-days"></i> ' + ($row.data('datetime') ||
                '-'));
            $('#rcTooltipRecruiter').html('<i class="fa-solid fa-user-tie"></i> ' + ($row.data('recruiter') ||
                '-'));
            var remarkVal = $row.data('remark');
            $('#rcTooltipRemark').html('<i class="fa-solid fa-comment-dots"></i> ' + (remarkVal ? remarkVal :
                'No remark added yet'));
            $('#rcRowTooltip').addClass('show');
        });
        $(document).on('mousemove', '#reportTable tbody tr', function(e) {
            var $tip = $('#rcRowTooltip');
            var tw = $tip.outerWidth();
            var th = $tip.outerHeight();
            var x = e.clientX + 18;
            var y = e.clientY + 16;
            if (x + tw > window.innerWidth - 12) x = e.clientX - tw - 18;
            if (y + th > window.innerHeight - 12) y = e.clientY - th - 16;
            $tip.css({
                top: y + 'px',
                left: x + 'px'
            });
        });
        $(document).on('mouseleave', '#reportTable tbody tr', function() {
            $('#rcRowTooltip').removeClass('show');
        });

        function toggleSelectAllWiraRows(headerBox) {
            var isChecked = $(headerBox).is(':checked');
            $('.wira-row-checkbox:not(:disabled)').prop('checked', isChecked);
            updateWiraSelectedCount();
        }

        function updateWiraSelectedCount() {
            var checkedCount = $('.wira-row-checkbox:checked').length;
            $('#selected_wira_count_badge').text('Selected: ' + checkedCount);
            if (checkedCount === 0) {
                $('#selectAllWiraRows').prop('checked', false);
            }
        }

        function selectAllUnansweredWiraRows() {
            $('.wira-row-checkbox').prop('checked', false);
            var selectedCount = 0;
            $('.wira-row-checkbox:not(:disabled)').each(function() {
                var status = $(this).attr('data-status') || '';
                var hangup = $(this).attr('data-hangup') || '';
                if (['no_answer', 'failed', 'initiated', 'busy', 'canceled'].includes(status) || ['no_response',
                        'candidate_busy',
                        'system_ended_call', 'user_hangup', 'requested_callback', 'call_dropped'
                    ].includes(hangup)) {
                    $(this).prop('checked', true);
                    selectedCount++;
                }
            });
            updateWiraSelectedCount();
            if (typeof toastr !== 'undefined') {
                toastr.info('Selected ' + selectedCount + ' Busy / No Answer / Unanswered candidate(s).');
            }
        }

        function openReinitiateByDateModal() {
            $('#reinitiateByDateModal').modal('show');
        }

        function submitReinitiateByDate(e) {
            e.preventDefault();
            var btn = $('#reinitiateByDateSubmitBtn');
            var targetDate = $('#reinitiate_target_date').val();
            var targetStatus = $('#reinitiate_target_status').val();
            var targetUserId = $('#reinitiate_target_user_id').val();

            if (!targetDate) {
                toastr.error('Please select a valid date.');
                return;
            }

            if (!confirm('Are you sure you want to re-initiate ' + targetStatus + ' calls for date: ' + targetDate + '?')) {
                return;
            }

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Re-initiating...');

            $.ajax({
                url: "{{ route('wira.ai.reinitiate_by_date') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    target_date: targetDate,
                    target_status: targetStatus,
                    user_id: targetUserId
                },
                success: function(res) {
                    btn.prop('disabled', false).html(
                        '<i class="fa fa-phone-volume me-1"></i> Re-initiate Calls');
                    if (res.success) {
                        toastr.success(res.message);
                        $('#reinitiateByDateModal').modal('hide');
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    } else {
                        toastr.error(res.message || 'Failed to re-initiate calls.');
                    }
                },
                error: function(err) {
                    btn.prop('disabled', false).html(
                        '<i class="fa fa-phone-volume me-1"></i> Re-initiate Calls');
                    toastr.error('Error re-initiating calls: ' + (err.responseJSON ? err.responseJSON.message :
                        'Server error'));
                }
            });
        }

        function openWiraRemarkModal(callId, currentRemarkOrEl) {
            $('#wira_remark_call_id').val(callId);
            var remarkVal = '';
            if (typeof currentRemarkOrEl === 'string') {
                remarkVal = currentRemarkOrEl;
            } else if (currentRemarkOrEl && $(currentRemarkOrEl).attr('data-remark') !== undefined) {
                remarkVal = $(currentRemarkOrEl).attr('data-remark') || '';
            } else {
                remarkVal = $('#wira-row-' + callId).attr('data-remark') || $('#remark-edit-btn-' + callId).attr(
                    'data-remark') || '';
            }
            $('#wira_remark_text').val(remarkVal);
            $('#wiraRemarkModal').modal('show');
        }

        function saveWiraRecruiterRemark() {
            var callId = $('#wira_remark_call_id').val();
            var remark = $('#wira_remark_text').val();
            var btn = $('#saveWiraRemarkBtn');

            if (!callId) {
                toastr.error('Invalid call record ID.');
                return;
            }

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Saving...');

            $.ajax({
                url: "{{ route('wira.ai.save_remark') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    call_id: callId,
                    remark: remark
                },
                success: function(res) {
                    btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save Remark');
                    if (res.success) {
                        toastr.success(res.message);
                        $('#wiraRemarkModal').modal('hide');

                        var displaySpan = $('#remark-display-' + callId);
                        if (displaySpan.length > 0) {
                            var shortRemark = remark ? (remark.length > 20 ? remark.substring(0, 20) + '...' :
                                remark) : '-';
                            displaySpan.text(shortRemark).attr('title', remark || 'Click pencil to add remark');
                        }
                    } else {
                        toastr.error(res.message || 'Failed to save remark.');
                    }
                },
                error: function(err) {
                    btn.prop('disabled', false).html('<i class="fa fa-save me-1"></i> Save Remark');
                    toastr.error('An error occurred while saving remark.');
                }
            });
        }

        function bulkRecallUnansweredWiraCalls() {
            var checkedBoxes = $('.wira-row-checkbox:checked');
            if (checkedBoxes.length === 0) {
                if (typeof toastr !== 'undefined') {
                    toastr.warning('Please select at least one candidate to recall.');
                } else {
                    alert('Please select at least one candidate to recall.');
                }
                return;
            }

            var sheetIdsContainer = $('#bulk_sheet_ids_container');
            sheetIdsContainer.empty();

            var candidateIds = [];
            var detectedPosId = null;
            var detectedSource = 'sheet';

            checkedBoxes.each(function() {
                var candId = $(this).attr('data-candidate-id') || $(this).attr('data-sheet-id') || $(this).val();
                var posId = $(this).attr('data-position-id');
                var src = $(this).attr('data-source') || 'sheet';

                if (candId) {
                    candidateIds.push(candId);
                    sheetIdsContainer.append('<input type="hidden" name="sheet_ids[]" value="' + candId + '">');
                }
                if (posId && !detectedPosId) {
                    detectedPosId = posId;
                }
                if (src) {
                    detectedSource = src;
                }
            });

            $('#bulk_wira_source').val(detectedSource);
            $('#bulk_candidate_count').text(candidateIds.length);

            var staticIntro =
                "हेलो, मैं वीरा बात कर रही हूँ व्हाइट फोर्स की तरफ से। मैं आपसे एक जॉब के बारे में बात करना चाहती हूँ।";
            if (!$('#bulk_wira_intro').val() || $('#bulk_wira_intro').val().trim() === '') {
                $('#bulk_wira_intro').val(staticIntro);
            }

            if (detectedPosId) {
                $('#bulk_wira_position_id').val(detectedPosId).trigger('change');
            } else {
                var currentUrlPos = "{{ request('position_id') }}";
                if (currentUrlPos) {
                    $('#bulk_wira_position_id').val(currentUrlPos).trigger('change');
                }
            }

            $('#bulkWiraCallModal').modal('show');
        }

        function handleBulkPositionChange(positionId) {
            var staticIntro =
                "हेलो, मैं वीरा बात कर रही हूँ व्हाइट फोर्स की तरफ से। मैं आपसे एक जॉब के बारे में बात करना चाहती हूँ।";
            if (!positionId) {
                $('#bulk_wira_company_name').val('');
                $('#bulk_wira_intro').val(staticIntro);
                $('#bulk_wira_jd').val('');
                return;
            }

            $.ajax({
                url: "{{ url('wira-ai/position-data') }}/" + positionId,
                type: "GET",
                success: function(res) {
                    if (res.success) {
                        $('#bulk_wira_company_name').val(res.company_name || '');
                        $('#bulk_wira_intro').val(res.default_intro || staticIntro);
                        $('#bulk_wira_jd').val(res.job_description || '');
                    }
                }
            });
        }

        $(document).ready(function() {
            $('#bulkWiraCallForm').on('submit', function(e) {
                e.preventDefault();
                var btn = $('#bulkWiraSubmitBtn');
                btn.prop('disabled', true).html(
                    '<i class="fa fa-spinner fa-spin me-1"></i> Queuing Recall Calls...');

                $.ajax({
                    url: "{{ route('wira.ai.initiate_bulk') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(res) {
                        btn.prop('disabled', false).html(
                            '<i class="fa fa-phone-volume me-1"></i> Initiate Bulk Recall');
                        if (res.success) {
                            if (typeof toastr !== 'undefined') toastr.success(res.message);
                            else alert(res.message);
                            $('#bulkWiraCallModal').modal('hide');
                            setTimeout(function() {
                                location.reload();
                            }, 1200);
                        } else {
                            if (typeof toastr !== 'undefined') toastr.error(res.message ||
                                "Failed to initiate calls.");
                            else alert(res.message || "Failed to initiate calls.");
                        }
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html(
                            '<i class="fa fa-phone-volume me-1"></i> Initiate Bulk Recall');
                        var errMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr
                            .responseJSON.message : "An error occurred.";
                        if (typeof toastr !== 'undefined') toastr.error(errMsg);
                        else alert(errMsg);
                    }
                });
            });
        });

        function addWiraCandidateToPipeline(candidateId, positionId, btnElem) {
            var performAdd = function() {
                var btn = $(btnElem);
                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Adding...');

                $.ajax({
                    url: "{{ route('wira.ai.add_to_pipeline') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        candidate_id: candidateId,
                        position_id: positionId
                    },
                    success: function(res) {
                        if (res.success) {
                            toastr.success(res.message);
                            btn.parent().html(
                                '<span class="rc-badge rc-badge--success"><i class="fa fa-check-circle"></i> In Pipeline</span>'
                            );
                        } else {
                            toastr.error(res.message || "Failed to add to pipeline.");
                            btn.prop('disabled', false).html(
                                '<i class="fa fa-plus-circle me-1"></i> Add to Pipeline');
                        }
                    },
                    error: function() {
                        toastr.error("An error occurred while adding to pipeline.");
                        btn.prop('disabled', false).html(
                            '<i class="fa fa-plus-circle me-1"></i> Add to Pipeline');
                    }
                });
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Add Candidate to Pipeline?',
                    text: 'Are you sure you want to add this candidate to the position pipeline?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Add Candidate',
                    cancelButtonText: 'Cancel'
                }).then(function(result) {
                    if (result.isConfirmed) {
                        performAdd();
                    }
                });
            } else {
                if (confirm('Are you sure you want to add this candidate to the position pipeline?')) {
                    performAdd();
                }
            }
        }

        function parseWiraJsonArray(val) {
            if (Array.isArray(val)) return val;
            if (typeof val === 'string' && val.trim() !== '') {
                try {
                    var parsed = JSON.parse(val);
                    if (Array.isArray(parsed)) return parsed;
                } catch (e) {}
            }
            return [];
        }

        function renderWiraTranscriptBox(targetSel, data) {
            var box = $(targetSel);
            box.empty();
            if (data && data.length > 0) {
                data.forEach(function(item, idx) {
                    var isAssistant = (item.role === 'assistant' || item.speaker === 'assistant');
                    var roleLabel = isAssistant ? 'AI Assistant' : 'Candidate';
                    var msgClass = isAssistant ? 'rc-chat-msg--assistant' : 'rc-chat-msg--candidate';
                    var avatarIcon = isAssistant ? 'fa-robot' : 'fa-user';
                    var textContent = item.content || item.text || item.english || '';
                    var delay = Math.min(idx * 0.06, 1.2);
                    box.append(
                        '<div class="rc-chat-msg ' + msgClass + '" style="animation-delay:' + delay + 's">' +
                        '<div class="rc-chat-avatar"><i class="fa-solid ' + avatarIcon + '"></i></div>' +
                        '<div class="rc-chat-body">' +
                        '<div class="rc-chat-label">' + roleLabel + '</div>' +
                        '<div class="rc-chat-bubble">' + textContent + '</div>' +
                        '</div>' +
                        '</div>'
                    );
                });
            } else {
                box.html('<div class="rc-chat-empty">No transcript available for this call state.</div>');
            }
        }

        function viewWiraCallDetails(callId) {
            if (!callId) {
                toastr.error("Invalid call ID selected.");
                return;
            }

            $('#wiraCallDetailsLoader').removeClass('d-none');
            $('#wiraCallDetailsContent').addClass('d-none');
            $('#wiraCallDetailsModal').modal('show');

            setTimeout(function() {
                $('#wiraCallDetailsModal').css('z-index', 1070);
                $('.modal-backdrop').last().css('z-index', 1065);
            }, 0);

            $.ajax({
                url: "{{ url('wira-ai/call-details') }}/" + encodeURIComponent(callId),
                type: "GET",
                success: function(response) {
                    try {
                        if (response.success) {
                            var call = response.data;
                            if (typeof renderSecondCallTab === 'function') renderSecondCallTab(call
                                .second_call);

                            var statusText = (call.status || 'initiated').toUpperCase().replace('_', ' ');
                            $('#detail_status').text(statusText);

                            var jobInt = call.job_interest || call.interest || 'N/A';
                            $('#detail_job_interest').text(jobInt.toUpperCase());

                            $('#detail_score').text(call.score !== null && call.score !== undefined ? call
                                .score + '%' : 'N/A');
                            $('#detail_hangup_cause').text(call.formatted_hangup_cause || call.hangup_cause ||
                                'N/A');
                            $('#detail_recruiter').text(call.recruiter_name || (call.user ? call.user.name :
                                'N/A'));
                            $('#detail_manager').text(call.manager_name || 'N/A');
                            $('#detail_duration').text(call.formatted_duration ? call.formatted_duration :
                                formatDurationSeconds(call.duration));

                            // Call cost (admin-only backend field — hidden automatically if absent)
                            if (call.formatted_cost) {
                                $('#detail_cost').text(call.formatted_cost);
                                $('#detail_cost_wrapper').removeClass('d-none');
                            } else {
                                $('#detail_cost_wrapper').addClass('d-none');
                            }

                            // Score reason box
                            if (call.score_reason && call.score_reason.trim() !== '') {
                                $('#detail_score_reason').text(call.score_reason);
                                $('#detail_score_reason_box').removeClass('d-none');
                            } else {
                                $('#detail_score_reason_box').addClass('d-none');
                            }

                            // Recruiter action remark box
                            if (call.recruiter_remark && call.recruiter_remark.trim() !== '') {
                                $('#detail_recruiter_remark').text(call.recruiter_remark);
                                $('#detail_recruiter_remark_box').removeClass('d-none');
                            } else {
                                $('#detail_recruiter_remark_box').addClass('d-none');
                            }

                            // Screening summary — always visible, with a sensible fallback
                            var summaryVal = call.summary;
                            if (!summaryVal || summaryVal.trim() === '') {
                                if (call.score_reason && call.score_reason.trim() !== '') {
                                    summaryVal = call.score_reason;
                                } else {
                                    summaryVal = "Voice screening call completed for candidate with score of " +
                                        (call.score !== null && call.score !== undefined ? call.score + '%' :
                                            'N/A') +
                                        ". Full questions and responses can be viewed under the Screening Q&A and Transcription tabs.";
                                }
                            }
                            $('#detail_summary').text(summaryVal);

                            var recContainer = $('#recording_container');
                            recContainer.empty();
                            if (call.recording_url) {
                                recContainer.html(
                                    '<audio controls class="w-100" style="height: 32px;"><source src="' +
                                    call.recording_url +
                                    '" type="audio/mpeg">Your browser does not support the audio element.</audio>'
                                );
                            } else {
                                recContainer.html(
                                    '<span class="text-muted fs-13">Recording not available</span>');
                            }

                            // Screening Q&A tab
                            var qaBody = $('#detail_qa_table_body');
                            qaBody.empty();
                            var qaList = parseWiraJsonArray(call.screening_qa);
                            if (qaList.length > 0) {
                                qaList.forEach(function(qa) {
                                    qaBody.append('<tr>' +
                                        '<td style="font-weight:600; color:var(--rc-head);">' + (qa
                                            .question || '-') + '</td>' +
                                        '<td style="color:var(--op-primary); font-weight:500;">' + (
                                            qa.answer || '-') + '</td>' +
                                        '<td class="text-muted fs-12">' + (qa.reason || '-') +
                                        '</td>' +
                                        '</tr>');
                                });
                            } else {
                                qaBody.append(
                                    '<tr><td colspan="3" class="text-center text-muted py-3">No Screening Q&A data recorded.</td></tr>'
                                );
                            }

                            // Clean (English) + Original transcription tabs
                            renderWiraTranscriptBox('#detail_clean_transcript_box', parseWiraJsonArray(call
                                .clean_transcript || call.transcript));
                            renderWiraTranscriptBox('#detail_raw_transcript_box', parseWiraJsonArray(call
                                .transcript || call.clean_transcript));

                            $('#wiraCallDetailsLoader').addClass('d-none');
                            $('#wiraCallDetailsContent').removeClass('d-none');
                        } else {
                            toastr.error(response.message || "Failed to load call details.");
                            $('#wiraCallDetailsModal').modal('hide');
                        }
                    } catch (err) {
                        console.error('Error rendering call details modal:', err);
                        $('#wiraCallDetailsLoader').addClass('d-none');
                        $('#wiraCallDetailsContent').removeClass('d-none');
                    }
                },
                error: function() {
                    toastr.error("An error occurred while fetching details.");
                    $('#wiraCallDetailsModal').modal('hide');
                }
            });
        }


        // ---------- Recruiter Call History popup (click a name in the Performance Summary) ----------
        var isAdminForPopup =
            {{ in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) || Auth::user()->role_id == 1 || Auth::user()->parent_id == 0 ? 'true' : 'false' }};

        function getChildrens(id) {
            if (!id) {
                var defaultOptions = '<option value="">All Recruiters</option>';
                @if (isset($users) && count($users) > 0)
                    @foreach ($users as $u)
                        defaultOptions += '<option value="{{ $u->id }}">{{ addslashes($u->name) }}</option>';
                    @endforeach
                @endif
                $('#team_member_id').html(defaultOptions);
                return;
            }
            $.ajax({
                url: "{{ url('getChildrenRollWiseWithParent') }}" + '/' + id,
                beforeSend: function() {
                    $('#team_member_id').html('<option value="">Loading Team Members...</option>');
                },
                success: function(response) {
                    $('#team_member_id').html(response);
                },
                error: function() {
                    $('#team_member_id').html('<option value="">All Recruiters</option>');
                }
            });
        }

        function viewRecruiterCallHistory(userId, userName) {
            if (!userId) {
                toastr.error("Invalid recruiter selected.");
                return;
            }

            $('#recruiterHistoryName').text(userName || 'Recruiter');
            $('#recruiterHistoryLoader').removeClass('d-none');
            $('#recruiterHistoryContent').addClass('d-none');
            $('#recruiterHistoryEmpty').addClass('d-none');
            $('#recruiterCallHistoryModal').modal('show');


            /* AJAX Recruiter Calls */
            var params = $.extend({}, activeReportFilters, {
                user_id: userId
            });

            $.ajax({
                url: "{{ url('wira-ai/recruiter-calls') }}/" + encodeURIComponent(userId),
                type: "GET",
                data: params,
                success: function(response) {
                    renderRecruiterCalls(response);
                },
                error: function() {
                    $('#recruiterHistoryLoader').addClass('d-none');
                    toastr.error("An error occurred while fetching this recruiter's call history.");
                }
            });
        }

        function renderRecruiterCalls(response) {
            $('#recruiterHistoryLoader').addClass('d-none');

            if (response.success && response.calls && response.calls.length > 0) {
                var tbody = $('#recruiterHistoryTableBody');
                tbody.empty();

                response.calls.forEach(function(call, idx) {
                    var statusBadge = 'badge-secondary';
                    if (call.status === 'initiated') statusBadge = 'badge-warning text-dark';
                    else if (['in_progress', 'finalizing'].includes(call.status)) statusBadge = 'badge-info';
                    else if (call.status === 'completed') statusBadge = 'badge-success';
                    else if (call.status === 'failed') statusBadge = 'badge-danger';
                    else if (call.status === 'no_answer') statusBadge = 'badge-dark';
                    else if (call.status === 'busy' || call.hangup_cause === 'candidate_busy') statusBadge =
                        'badge-warning text-dark';

                    var statusLabel = call.hangup_cause === 'candidate_busy' ? 'Busy' : (call.status || '-')
                        .replace('_', ' ');
                    var durationLabel = call.formatted_duration || (call.duration ? formatDurationSeconds(call
                        .duration) : '-');

                    var pipelineCell = call.in_pipeline ?
                        '<span class="rc-badge rc-badge--success"><i class="fa fa-check-circle"></i> In Pipeline</span>' :
                        '<span class="text-muted fs-12">-</span>';

                    var costCell = isAdminForPopup ?
                        '<td><span class="rc-cost-pill">₹' + (call.cost || '0.00') + '</span></td>' :
                        '';

                    tbody.append(
                        '<tr>' +
                        '<td>' + (idx + 1) + '</td>' +
                        '<td class="cand-name">' + (call.candidate_name || 'N/A') + '</td>' +
                        '<td>' + (call.phone_number || '-') + '</td>' +
                        '<td><span class="rc-badge rc-badge--muted">' + (call.position_name || 'N/A') +
                        '</span></td>' +
                        '<td><span class="rc-duration"><i class="fa-regular fa-clock"></i> ' + durationLabel +
                        '</span></td>' +
                        costCell +
                        '<td style="font-weight:600;">' + (call.score !== null && call.score !== undefined ?
                            call.score + '%' : '-') + '</td>' +
                        '<td><span class="badge ' + statusBadge + '" style="text-transform:capitalize;">' +
                        statusLabel + '</span></td>' +
                        '<td>' + pipelineCell + '</td>' +
                        '<td><span class="rc-view-btn" onclick="viewWiraCallDetails(\'' + call.call_id +
                        '\')"><i class="fa fa-eye"></i> View</span></td>' +
                        '</tr>'
                    );
                });

                $('#recruiterHistoryContent').removeClass('d-none');
            } else {
                $('#recruiterHistoryEmpty').removeClass('d-none');
            }
        }

        function triggerManualFullSync(btn) {
            triggerRealtimeApiSync(btn);
        }

        function triggerRealtimeApiSync(btn) {
            var $btn = $(btn);
            var originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Syncing Real-Time AI Data...');

            $.post("{{ route('wira.ai.sync_realtime_api') }}", {
                _token: "{{ csrf_token() }}",
                start_date: "{{ request('start_date') }}",
                end_date: "{{ request('end_date') }}",
                status: "{{ request('status') }}"
            }, function(res) {
                if (res && res.success) {
                    toastr.success(res.message || "Real-time AI Calls synced successfully!");
                    $btn.html('<i class="fa fa-check me-1"></i> Synced ' + (res.synced_count || 0) + ' calls!');
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    toastr.error(res.message || "Failed to sync real-time AI calls.");
                    $btn.prop('disabled', false).html(originalHtml);
                }
            }).fail(function() {
                toastr.error("Server error while syncing real-time AI calls.");
                $btn.prop('disabled', false).html(originalHtml);
            });
        }

        var activeReportFilters = {
            start_date: "{{ request('start_date') }}",
            end_date: "{{ request('end_date') }}",
            parent_id: "{{ request('parent_id') }}",
            user_id: "{{ request('user_id') }}",
            position_id: "{{ request('position_id') }}"
        };

        // Real-time status updates via WebSocket
        $(document).ready(function() {
            var socketUrl = "wss://astro-buddy.in/AI/real-time-call-viewer";
            var ws;

            function connectReportSocket() {
                ws = new WebSocket(socketUrl);

                ws.addEventListener("open", function() {
                    console.log("Report Page Wira AI WebSocket Connected.");
                });

                ws.addEventListener("message", function(event) {
                    try {
                        var message = JSON.parse(event.data);
                        if (message.type === "call_updated" && message.data) {
                            var call = message.data;
                            var jobId = call.id;
                            var callId = call.callId;
                            var status = call.status;

                            var targetRow = $('#wira-row-' + callId);
                            if (targetRow.length === 0 && jobId) {
                                targetRow = $('tr[data-job-id="' + jobId + '"]');
                            }

                            if (targetRow.length > 0) {
                                console.log("WebSocket Report update matching row:", call);

                                var statusCell = targetRow.find('.wira-status');
                                var statusBadgeClass = "badge-secondary";
                                if (status === "initiated") statusBadgeClass = "badge-warning text-dark";
                                else if (status === "in_progress" || status === "finalizing")
                                    statusBadgeClass = "badge-info";
                                else if (status === "completed") statusBadgeClass = "badge-success";
                                else if (status === "failed") statusBadgeClass = "badge-danger";
                                else if (status === "no_answer") statusBadgeClass = "badge-dark";

                                var statusText = status.toUpperCase().replace('_', ' ');
                                statusCell.html('<span class="badge ' + statusBadgeClass + '">' +
                                    statusText + '</span>');

                                if (targetRow.attr('id') !== 'wira-row-' + callId) {
                                    targetRow.attr('id', 'wira-row-' + callId);
                                    targetRow.find('.action-btn-view').attr('onclick',
                                        "viewWiraCallDetails('" + callId + "')");
                                }

                                if (["completed", "failed", "no_answer"].includes(status)) {
                                    $.ajax({
                                        url: "{{ url('wira-ai/call-details') }}/" + callId,
                                        type: "GET",
                                        success: function(syncResponse) {
                                            if (syncResponse.success) {
                                                var details = syncResponse.data;

                                                if (details.interest) {
                                                    var intBadge = "badge-secondary";
                                                    if (details.interest === 'HIGH') intBadge =
                                                        'badge-success';
                                                    else if (details.interest === 'MED')
                                                        intBadge = 'badge-warning text-dark';
                                                    else if (details.interest === 'LOW')
                                                        intBadge = 'badge-danger';

                                                    targetRow.find('.wira-interest').html(
                                                        '<span class="badge ' + intBadge +
                                                        '">' + details.interest + '</span>');
                                                }

                                                if (details.score !== null) {
                                                    targetRow.find('.wira-score').text(details
                                                        .score + '%');
                                                }

                                                if (details.duration !== null) {
                                                    targetRow.find('.wira-duration').html(
                                                        '<span class="rc-duration"><i class="fa-regular fa-clock"></i> ' +
                                                        formatDurationSeconds(details
                                                            .duration) + '</span>');
                                                }
                                            }
                                        }
                                    });
                                }
                            }
                        }
                    } catch (e) {
                        console.error("Error processing WebSocket message:", e);
                    }
                });

                ws.addEventListener("close", function() {
                    console.log("Report WebSocket closed. Reconnecting in 5 seconds...");
                    setTimeout(connectReportSocket, 5000);
                });

                ws.addEventListener("error", function() {
                    console.log("Report WebSocket error occurred.");
                });
            }

            connectReportSocket();

            setInterval(function() {
                if (ws && ws.readyState === WebSocket.OPEN) {
                    ws.send(JSON.stringify({
                        type: "ping"
                    }));
                }
            }, 20000);
        });

        function formatDurationSeconds(sec) {
            if (!sec || sec <= 0) return '0s';
            var mins = Math.floor(sec / 60);
            var remainingSecs = sec % 60;
            return (mins > 0 ? mins + 'm ' : '') + remainingSecs + 's';
        }

        $(document).ready(function() {
            var tooltip = $('#rcRowTooltip');
            $('#reportTable tbody tr').on('mouseenter', function(e) {
                var dt = $(this).attr('data-datetime') || 'N/A';
                var rec = $(this).attr('data-recruiter') || 'Unknown';
                var rem = $(this).attr('data-remark') || '';

                $('#rcTooltipDate').html('<i class="fa fa-calendar-alt"></i> <span>' + dt + '</span>');
                $('#rcTooltipRecruiter').html('<i class="fa fa-user-tie"></i> <span>' + rec + '</span>');
                if (rem && rem.trim() !== '') {
                    $('#rcTooltipRemark').html('<i class="fa fa-comment-dots"></i> <span>' + rem +
                        '</span>').show();
                } else {
                    $('#rcTooltipRemark').hide();
                }
                tooltip.addClass('show');
            }).on('mousemove', function(e) {
                var tooltipWidth = tooltip.outerWidth() || 220;
                var tooltipHeight = tooltip.outerHeight() || 80;
                var left = e.clientX + 15;
                var top = e.clientY + 15;
                if (left + tooltipWidth > $(window).width()) {
                    left = e.clientX - tooltipWidth - 15;
                }
                if (top + tooltipHeight > $(window).height()) {
                    top = e.clientY - tooltipHeight - 15;
                }
                tooltip.css({
                    left: left + 'px',
                    top: top + 'px'
                });
            }).on('mouseleave', function() {
                tooltip.removeClass('show');
            });
        });
    </script>

    <!-- Modal: Create Candidate & Add to Position Pipeline -->
    <div class="modal fade rc-modal" id="createCandidatePipelineModal" tabindex="-1"
        aria-labelledby="createCandidatePipelineModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title font-w700 text-white mb-0" id="createCandidatePipelineModalLabel">
                            <i class="fa fa-user-plus me-2"></i> Create Candidate Profile &amp; Add to Pipeline
                        </h5>
                        <small class="text-white-50" style="font-size: 12px;">Candidate will be created in official
                            Candidates Table and attached to Position Pipeline.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createCandidatePipelineForm" onsubmit="submitCreateCandidatePipeline(event)">
                    <div class="modal-body p-4">
                        <input type="hidden" id="cc_call_history_id" name="call_history_id">
                        <input type="hidden" id="cc_position_id" name="position_id">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="cc_name" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="cc_mobile" name="mobile" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="cc_email" name="email"
                                    placeholder="candidate@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Designation / Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="cc_current_title" name="current_title"
                                    required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Experience (Years) <span class="text-danger">*</span></label>
                                <input type="number" step="0.1" min="0" class="form-control"
                                    id="cc_total_experience" name="total_experience" value="1.0" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Current CTC <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="cc_current_salary" name="current_salary"
                                    placeholder="e.g. 3.5 LPA" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Expected CTC <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="cc_expected_salary"
                                    name="expected_salary" placeholder="e.g. 4.5 LPA" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Location / City</label>
                                <input type="text" class="form-control" id="cc_city" name="city"
                                    placeholder="e.g. Indore, Mumbai, Delhi">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Notice Period</label>
                                <select class="form-control" id="cc_notice_period" name="notice_period">
                                    <option value="Immediate">Immediate Joiner</option>
                                    <option value="15 Days">15 Days</option>
                                    <option value="30 Days">30 Days</option>
                                    <option value="45 Days">45 Days</option>
                                    <option value="60 Days">60 Days</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer p-3">
                        <button type="button" class="rc-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="cc_submit_btn" class="rc-btn rc-btn--primary">
                            <i class="fa fa-check me-1"></i> Save Profile &amp; Add to Pipeline
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        var activePipelineBtnElem = null;

        function openCreateCandidatePipelineModal(callId, posId, candName, phone, title, btnElem) {
            activePipelineBtnElem = btnElem;
            $('#cc_call_history_id').val(callId);
            $('#cc_position_id').val(posId);
            $('#cc_name').val(candName !== 'N/A' && candName !== 'Candidate' ? candName : '');
            $('#cc_mobile').val(phone || '');
            $('#cc_current_title').val(title || '');
            $('#cc_total_experience').val('1');
            $('#cc_current_salary').val('');
            $('#cc_expected_salary').val('');
            $('#cc_city').val('');

            var modal = new bootstrap.Modal(document.getElementById('createCandidatePipelineModal'));
            modal.show();
        }

        function submitCreateCandidatePipeline(event) {
            event.preventDefault();
            var form = $('#createCandidatePipelineForm');
            var submitBtn = $('#cc_submit_btn');
            var originalBtnHtml = submitBtn.html();

            submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Creating & Adding...');

            $.ajax({
                url: "{{ route('wira.ai.create_and_add_pipeline') }}",
                type: "POST",
                data: form.serialize() + "&_token={{ csrf_token() }}",
                success: function(response) {
                    submitBtn.prop('disabled', false).html(originalBtnHtml);
                    $('#createCandidatePipelineModal').modal('hide');

                    if (response.success) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: 'Success!',
                                text: response.message ||
                                    'Candidate created and added to pipeline successfully!',
                                icon: 'success',
                                confirmButtonColor: '#4f46e5',
                            });
                        } else {
                            alert(response.message || 'Candidate created and added to pipeline successfully!');
                        }

                        if (activePipelineBtnElem) {
                            $(activePipelineBtnElem).parent().html(
                                '<span class="rc-badge rc-badge--success"><i class="fa fa-check-circle"></i> In Pipeline</span>'
                            );
                        }
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: 'Error',
                                text: response.message || 'Failed to add candidate.',
                                icon: 'error',
                                confirmButtonColor: '#4f46e5',
                            });
                        } else {
                            alert(response.message || 'Failed to add candidate.');
                        }
                    }
                },
                error: function(xhr) {
                    submitBtn.prop('disabled', false).html(originalBtnHtml);
                    var errMessage = "Failed to create and add candidate.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMessage = xhr.responseJSON.message;
                    }
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Error',
                            text: errMessage,
                            icon: 'error',
                            confirmButtonColor: '#4f46e5',
                        });
                    } else {
                        alert(errMessage);
                    }
                }
            });
        }

        // ==========================================
        // Admin: Re-initiate Stuck Initiated Calls
        // ==========================================
        function openReinitiateInitiatedModal() {
            var modal = new bootstrap.Modal(document.getElementById('reinitiateInitiatedModal'));
            modal.show();
            checkInitiatedCount();
        }

        function reinitiateStatus() {
            return $('#reinitiate_call_status').val() === 'failed' ? 'failed' : 'initiated';
        }

        function reinitiateStatusLabel() {
            return reinitiateStatus() === 'failed' ? 'Failed' : 'Initiated';
        }

        function checkInitiatedCount() {
            var targetDate = $('#reinitiate_target_date').val();
            var userId = $('#reinitiate_user_id').val();
            $('.js-reinit-status-label').text(reinitiateStatusLabel());
            $('#initiatedCountNumber').html('<i class="fa fa-spinner fa-spin"></i> Checking count...');

            $.ajax({
                url: "{{ route('wira.ai.count_initiated_calls') }}",
                type: "GET",
                data: {
                    target_date: targetDate,
                    user_id: userId,
                    call_status: reinitiateStatus()
                },
                success: function(res) {
                    if (res.success) {
                        var cnt = res.count || 0;
                        var badgeClass = cnt > 0 ? 'bg-primary' : 'bg-secondary';
                        $('#initiatedCountNumber').attr('class', 'badge ' + badgeClass + ' fs-6 px-3 py-1')
                            .text(cnt + ' call(s) ready to re-initiate');
                    } else {
                        $('#initiatedCountNumber').attr('class', 'badge bg-danger fs-6 px-3 py-1')
                            .text('Error checking count');
                    }
                },
                error: function() {
                    $('#initiatedCountNumber').attr('class', 'badge bg-danger fs-6 px-3 py-1')
                        .text('Failed to load count');
                }
            });
        }

        function submitReinitiateCalls() {
            var targetDate = $('#reinitiate_target_date').val();
            var userId = $('#reinitiate_user_id').val();
            var userName = $('#reinitiate_user_id option:selected').text();
            var callStatus = reinitiateStatus();
            var statusLabel = reinitiateStatusLabel();

            if (!targetDate) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Select Date',
                        text: 'Please select a valid date.',
                        confirmButtonColor: '#2563eb'
                    });
                } else {
                    alert('Please select a valid date.');
                }
                return;
            }

            var doSubmit = function() {
                var btn = $('#btn_submit_reinitiate');
                var origHtml = btn.html();
                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Starting Dispatch...');

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Initiating AI Calls',
                        html: '<div class="py-2 text-muted"><i class="fa fa-spinner fa-spin me-2"></i> Fetching ' +
                            statusLabel.toLowerCase() + ' calls list...</div>',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                }

                // Step 1: Fetch list of candidate IDs to dispatch
                $.ajax({
                    url: "{{ route('wira.ai.reinitiate_initiated_calls') }}",
                    type: "POST",
                    data: {
                        action: 'get_ids',
                        target_date: targetDate,
                        user_id: userId,
                        call_status: callStatus,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(initRes) {
                        if (!initRes || !initRes.success || !initRes.call_ids || initRes.call_ids.length ===
                            0) {
                            btn.prop('disabled', false).html(origHtml);
                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'No Calls Found',
                                    text: 'No calls in ' + statusLabel.toLowerCase() +
                                        ' status found to re-call for the selected criteria.',
                                    confirmButtonColor: '#2563eb'
                                });
                            } else {
                                alert('No calls in ' + statusLabel.toLowerCase() + ' status found.');
                            }
                            return;
                        }

                        var allIds = initRes.call_ids;
                        var totalCalls = allIds.length;
                        var batchSize = 25;
                        var batches = [];
                        for (var i = 0; i < totalCalls; i += batchSize) {
                            batches.push(allIds.slice(i, i + batchSize));
                        }

                        var currentBatch = 0;
                        var totalDispatched = 0;
                        var totalSkipped = 0;
                        var totalSkippedActive = 0;
                        var totalFailed = 0;

                        function renderProgress(dispatchedCount) {
                            var pct = Math.min(100, Math.round((dispatchedCount / totalCalls) * 100));
                            var phtml = '<div class="text-start py-1" style="font-size: 13.5px;">' +
                                '<p class="mb-2 text-dark font-weight-medium">Dispatching AI calls in fast batches...</p>' +
                                '<div class="progress mb-2" style="height: 14px; border-radius: 7px; background-color: #e2e8f0; overflow: hidden;">' +
                                '<div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: ' +
                                pct + '%; transition: width 0.3s ease;"></div>' +
                                '</div>' +
                                '<div class="d-flex justify-content-between text-muted" style="font-size: 12.5px;">' +
                                '<span>Batch <b>' + Math.min(currentBatch + 1, batches.length) +
                                '</b> of <b>' + batches.length + '</b></span>' +
                                '<span><b>' + dispatchedCount + '</b> / ' + totalCalls + ' calls (' + pct +
                                '%)</span>' +
                                '</div>' +
                                '</div>';

                            if (typeof Swal !== 'undefined') {
                                var container = Swal.getHtmlContainer();
                                if (container) {
                                    container.innerHTML = phtml;
                                }
                            }
                        }

                        function runNextBatch() {
                            if (currentBatch >= batches.length) {
                                // All batches completed!
                                btn.prop('disabled', false).html(origHtml);
                                $('#reinitiateInitiatedModal').modal('hide');

                                var finishHtml = '<div class="text-start p-2" style="font-size:13.5px;">' +
                                    '<p class="mb-2 text-success font-weight-bold"><i class="fa fa-check-circle me-1"></i> All batches successfully processed without timeouts!</p>' +
                                    '<hr class="my-2">' +
                                    '<div><b>Total Found:</b> ' + totalCalls + '</div>' +
                                    '<div><b>Successfully Dispatched:</b> <span class="text-success font-weight-bold">' +
                                    totalDispatched + '</span></div>' +
                                    (totalSkipped > 0 ?
                                        '<div><b>Already Completed (Skipped):</b> <span class="text-info">' +
                                        totalSkipped + '</span></div>' : '') +
                                    (totalSkippedActive > 0 ?
                                        '<div><b>Call Already Running / Duplicate (Skipped):</b> <span class="text-info">' +
                                        totalSkippedActive + '</span></div>' : '') +
                                    (totalFailed > 0 ?
                                        '<div><b>Failed to Dispatch:</b> <span class="text-danger">' +
                                        totalFailed + '</span></div>' : '') +
                                    '</div>';

                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Re-calling Completed!',
                                        html: finishHtml,
                                        confirmButtonColor: '#2563eb'
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    alert('Re-calling Completed! Dispatched: ' + totalDispatched);
                                    location.reload();
                                }
                                return;
                            }

                            var chunk = batches[currentBatch];
                            renderProgress(currentBatch * batchSize);

                            $.ajax({
                                url: "{{ route('wira.ai.reinitiate_initiated_calls') }}",
                                type: "POST",
                                data: {
                                    call_ids: chunk,
                                    target_date: targetDate,
                                    user_id: userId,
                                    call_status: callStatus,
                                    _token: "{{ csrf_token() }}"
                                },
                                success: function(batchRes) {
                                    if (batchRes && batchRes.success) {
                                        totalDispatched += (batchRes.reinitiated_count || 0);
                                        totalSkipped += (batchRes.skipped_completed || 0);
                                        totalSkippedActive += (batchRes.skipped_active || 0);
                                        totalFailed += (batchRes.failed_count || 0);
                                    } else {
                                        totalFailed += chunk.length;
                                    }

                                    currentBatch++;
                                    renderProgress(Math.min(totalCalls, currentBatch *
                                        batchSize));
                                    setTimeout(runNextBatch, 200);
                                },
                                error: function() {
                                    totalFailed += chunk.length;
                                    currentBatch++;
                                    renderProgress(Math.min(totalCalls, currentBatch *
                                        batchSize));
                                    setTimeout(runNextBatch, 200);
                                }
                            });
                        }

                        // Begin batch loop
                        runNextBatch();
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).html(origHtml);
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON
                            .message : 'Server error occurred while checking initiated calls.';
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: msg,
                                confirmButtonColor: '#2563eb'
                            });
                        } else {
                            alert(msg);
                        }
                    }
                });
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Re-initiate ' + statusLabel + ' Calls?',
                    html: 'Are you sure you want to re-call all candidates currently in <b>' + statusLabel +
                        '</b> status for <b>' + targetDate + '</b> (' + userName +
                        ')?<br><br><small class="text-muted"><i class="fa fa-shield-alt text-primary me-1"></i> Each candidate will be called for their <b>exact original position</b> and duplicate completed calls will be skipped.</small>',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: '<i class="fa fa-phone me-1"></i> Yes, Start Re-calling'
                }).then((result) => {
                    if (result.isConfirmed) {
                        doSubmit();
                    }
                });
            } else {
                if (confirm('Are you sure you want to re-call all candidates currently in ' + statusLabel + ' status for ' +
                        targetDate + ' (' + userName + ')?')) {
                    doSubmit();
                }
            }
        }
    </script>

    @if (in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin']) ||
            Auth::user()->role_id == 1 ||
            Auth::user()->parent_id == 0)
        <!-- Modal: Re-initiate Stuck Initiated Calls (Admin Only) -->
        <div class="modal fade rc-modal" id="reinitiateInitiatedModal" tabindex="-1"
            aria-labelledby="reinitiateInitiatedModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="min-width: 580px !important; max-width: 620px;">
                <div class="modal-content" style="min-height: auto; max-height: 90vh;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #1e3a8a, #2563eb);">
                        <div>
                            <h5 class="modal-title font-w700 text-white mb-0" id="reinitiateInitiatedModalLabel">
                                <i class="fa fa-phone-volume me-2"></i> Re-initiate Initiated / Failed Calls (Admin)
                            </h5>
                            <small class="text-white-50" style="font-size: 12px;">Re-call candidates whose call is stuck
                                in 'Initiated' or has 'Failed', for their original assigned position</small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center gap-2"
                            style="font-size: 12.5px; border-radius: 10px; background: rgba(37, 99, 235, 0.08); border: 1px solid rgba(37, 99, 235, 0.2); color: #1e40af;">
                            <i class="fa fa-info-circle fs-5"></i>
                            <span>Candidates will receive AI calls for the <strong>exact same position</strong> for which
                                their call was originally initiated.</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="rc-field-lbl mb-1" style="font-weight: 600;">Call Status to
                                    Re-initiate</label>
                                <select id="reinitiate_call_status" class="rc-input form-control"
                                    onchange="checkInitiatedCount()">
                                    <option value="initiated">Initiated (stuck, never connected)</option>
                                    <option value="failed">Failed</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="rc-field-lbl mb-1" style="font-weight: 600;">Select Recruiter / User</label>
                                <select id="reinitiate_user_id" class="rc-input form-control"
                                    onchange="checkInitiatedCount()">
                                    <option value="">All Recruiters / Users</option>
                                    @if (isset($users) && count($users) > 0)
                                        @foreach ($users as $u)
                                            <option value="{{ $u->id }}">{{ $u->name }}
                                                ({{ ucfirst($u->role ?? 'User') }})
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="rc-field-lbl mb-1" style="font-weight: 600;">Select Call Date</label>
                                <input type="date" id="reinitiate_target_date" class="rc-input form-control"
                                    value="{{ date('Y-m-d') }}" onchange="checkInitiatedCount()">
                            </div>
                        </div>

                        <div class="mt-4 p-3 d-flex align-items-center justify-content-between"
                            style="background: var(--rc-card-2); border-radius: 12px; border: 1px dashed var(--rc-border);">
                            <div>
                                <span style="font-size: 13px; color: var(--rc-body);">Calls in '<span
                                        class="js-reinit-status-label">Initiated</span>' Status:</span>
                                <div class="mt-1" id="initiatedCountDisplay">
                                    <span class="badge bg-primary fs-6 px-3 py-1"
                                        id="initiatedCountNumber">Loading...</span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary"
                                onclick="checkInitiatedCount()">
                                <i class="fa fa-sync-alt me-1"></i> Refresh Count
                            </button>
                        </div>
                    </div>
                    <div class="modal-footer p-3 bg-light d-flex justify-content-between">
                        <button type="button" class="rc-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" id="btn_submit_reinitiate" class="rc-btn rc-btn--primary"
                            style="background: linear-gradient(135deg, #2563eb, #1d4ed8);"
                            onclick="submitReinitiateCalls()">
                            <i class="fa fa-play me-1"></i> Start Re-Calling <span
                                class="js-reinit-status-label">Initiated</span> Calls
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <script>
        function wiraAiDataAllote(el) {
            const previousValue = el.dataset.current || '';
            el.disabled = true;

            fetch("{{ route('wira.ai.allote') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        id: el.dataset.id,
                        alloted_to: el.value || null
                    })
                })
                .then(async (response) => {
                    const data = await response.json();
                    if (!response.ok) throw new Error(data.message || 'Allotment failed.');
                    return data;
                })
                .then((data) => {
                    el.dataset.current = el.value;
                    alert(data.message);
                })
                .catch((error) => {
                    el.value = previousValue;
                    alert(error.message);
                })
                .finally(() => {
                    el.disabled = false;
                });
        }
    </script>
@endsection
