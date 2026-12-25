@once
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .wf-job-card,
        .wf-job-card * {
            font-family: "Poppins", sans-serif !important;
            box-sizing: border-box;
        }

        .content-body .container {
            margin-top: 40px;
            padding-right: 0;
            padding-left: 0;
        }

        @keyframes opcIn {
            from {
                opacity: 0;
                transform: translateY(22px) scale(.985);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        @keyframes opcShine {
            0% {
                transform: translateX(-120%);
            }

            60%,
            100% {
                transform: translateX(260%);
            }
        }

        /* ---------- shell ---------- */
        .wf-job-card {
            position: relative;
            width: 100%;
            margin: 26px auto;
            background: #fff;
            border: 1px solid #E8E8FA;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 46px -30px rgba(8, 58, 94, .5);
            transition: box-shadow .3s, transform .3s;
            animation: opcIn .6s cubic-bezier(.2, .7, .3, 1) both;
        }

        .wf-job-card:hover,
        .wf-job-card:focus-within {
            transform: translateY(-5px);
            box-shadow: 0 34px 64px -34px rgba(8, 58, 94, .55);
        }

        .wf-job-card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            height: 5px;
            width: 100%;
            z-index: 3;
            background: #2cad10;
        }

        .wf-job-card.opc-closed::before {
            background: linear-gradient(#FF4C61, #ff8190);
        }

        .wf-job-card.opc-hold::before {
            background: linear-gradient(#33B89F, #6fd9c4);
        }

        /* ---------- header strip ---------- */
        .opc-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            padding: 22px 26px 18px 30px;
            background: linear-gradient(120deg, #fbfbff 0%, #eef0ff 100%);
            border-bottom: 1px solid #eef0f7;
        }

        .opc-head-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .opc-head-right {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            justify-content: flex-end;
            margin-right: 6%;
        }

        .opc-avatar {
            width: 54px;
            height: 54px;
            border-radius: 15px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(115deg, #2f384e 60%, #1f273a);
            box-shadow: 0 12px 22px -12px rgb(40 40 104 / 85%);
        }

        .opc-titles {
            min-width: 0;
        }

        .opc-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .opc-serial {
            flex-shrink: 0;
            font-size: 1rem;
            font-weight: 500;
            color: #f80808 background: #eef0ff;
            border: 1px solid #d8d8ff;
            border-radius: 8px;
            padding: 3px 10px;
            line-height: 1;
        }

        .opc-title {
            font-size: 1.22em;
            font-weight: 700;
            color: #2f384e;
            margin: 0;
            line-height: 1.2;
        }

        .opc-sub {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 5px;
        }

        .opc-chip-mini {
            font-size: .85em;
            font-weight: 500;
            color: #169414;
            background: #fff;
            border: 1px solid #E8E8FA;
            border-radius: 20px;
            padding: 3px 10px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .opc-chip-mini i {
            color: #3F3EED;
            font-size: .95em;
        }

        /* ---------- CTC highlight ---------- */
        .opc-ctc {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            line-height: 1.05;
            padding: 8px 18px;
            border-radius: 4px;
            background: linear-gradient(135deg, #f0f2ff 0%, #f0f2ff 100%);
            border: 1px solid #d8d8ff;
        }

        .opc-ctc-lbl {
            font-size: .66em;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: #404856;
        }

        .opc-ctc-val {
            font-size: 1.55em;
            font-weight: 700;
            background: linear-gradient(120deg, #944049, #384e90);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ---------- buttons ---------- */
        .opc-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .opc-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 4px;
            font-weight: 600;
            font-size: .9em;
            cursor: pointer;
            transition: .22s;
            text-decoration: none;
            border: 1.5px solid #c9c9e2;
            background: #fff;
            color: #353554;
        }

        .opc-btn:hover {
            background: #3F3EED;
            color: #fff;
            transform: translateY(-2px);
        }

        .opc-btn-primary {
            background: linear-gradient(115deg, #2f384e 60%, #1f273a);
            color: #fff;
            border: none;
            box-shadow: 0 10px 20px -10px rgba(63, 62, 237, .85);
        }

        html[data-theme="dark"] .opc-btn-primary {
            border: none;
            box-shadow: 0 10px 20px -10px rgb(52 52 76 / 85%);
        }

        .opc-btn-primary:hover {
            color: #fff;
            transform: translateY(-2px) scale(1.02);
        }

        .opc-pill-count {
            background: #fff;
            color: #3F3EED;
            border-radius: 9px;
            padding: 1px 9px;
            font-size: .92em;
            font-weight: 700;
        }

        /* ---------- related-candidate CTA banner ---------- */
        .opc-cta {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 19px 26px 19px 30px;
            padding: 16px 22px;
            border-radius: 16px;
            text-decoration: none;
            background: linear-gradient(45deg, #862d6c, #ae6507, #882f66);
            box-shadow: 0 12px 21px -11px color-mix(in srgb, var(--bar, #7c6628) 70%, transparent);
            transition: transform .3s, box-shadow .3s;
        }

        .opc-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 22px 40px -18px rgba(63, 62, 237, .8);
        }

        .opc-cta::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 40%;
            height: 100%;
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .28), transparent);
            transform: translateX(-120%);
            animation: opcShine 3.6s ease-in-out infinite;
        }

        .opc-cta-left {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .opc-cta-ic {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .4);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 19px;
        }

        .opc-cta h5 {
            color: #fff;
            margin: 0;
            font-size: 1.05em;
            font-weight: 600;
            letter-spacing: 0.4px;
            position: relative;
        }

        .opc-cta p {
            color: rgba(255, 255, 255, .85);
            margin: 2px 0 0;
            font-size: .82em;
        }

        .opc-cta-count {
            position: relative;
            z-index: 1;
            min-width: 36px;
            height: 34px;
            padding: 0 12px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .22);
            border: 1px solid rgba(255, 255, 255, .45);
            color: #fff;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .95em;
            margin-left: auto;
            margin-right: 14px;
        }

        .opc-cta-go {
            position: relative;
            z-index: 1;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff;
            color: #3F3EED;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: transform .25s;
        }

        .opc-cta:hover .opc-cta-go {
            transform: translateX(4px);
        }

        /* ---------- footer (only date) ---------- */
        .opc-foot {
            padding: 16px 26px 20px 30px;
            border-top: 1px dashed #E5E4FF;
        }

        .opc-meta-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }

        .opc-meta-ic {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: #F7F7FF;
            border: 1px solid #E8E8FA;
            color: #3F3EED;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        .opc-meta-lbl {
            font-size: .72em;
            color: #8a93a3;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .opc-meta-val {
            font-size: .92em;
            color: #083A5E;
            font-weight: 600;
            word-break: break-word;
        }

        /* ---------- menu button + slide dropdown ---------- */
        .wf-job-card-menu-btn {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 110;
            background: #fff;
            border: 1px solid #E8E8FA;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px -8px rgba(8, 58, 94, .4);
            cursor: pointer;
            transition: .25s;
        }

        .wf-job-card-menu-btn:hover {
            background: #3F3EED;
            transform: rotate(90deg);
        }

        .wf-job-card-menu-btn:hover .fa-ellipsis-v {
            color: #fff;
        }

        .wf-job-card-menu-btn .fa-ellipsis-v {
            font-size: 1.2em;
            color: #3F3EED;
            transition: color .2s;
        }

        .wf-job-card-menu {
            position: absolute;
            top: 0;
            right: 16px;
            width: 272px;
            height: 40%;
            max-height: 100vh;
            overflow-y: auto;
            background: linear-gradient(160deg, #ffffff 58%, #eef0ff 100%);
            box-shadow: -14px 0 44px -18px rgba(8, 58, 94, .5);
            border-radius: 67px 22px 67px 8px;
            padding: 22px 12px 30px;
            border-left: none;
            transition: right .4s cubic-bezier(.4, 1.35, .5, 1), opacity .25s;
            opacity: 0;
            display: flex;
            flex-direction: column;
            z-index: 999999;
            backdrop-filter: blur(6px);
            padding-left: 9%;
            scrollbar-width: none;
        }

        .wf-job-card-menu::-webkit-scrollbar {
            display: none;
        }

        .wf-job-card-menu.wf-open {
            right: 0;
            opacity: 1;
            pointer-events: auto;
        }

        .wf-job-card-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .wf-job-card-menu li {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 5px;
            font-weight: 500;
            color: #083A5E;
            cursor: pointer;
            font-size: .94em;
            border-radius: 9px;
            padding: 9px 10px;
            transition: background .18s, color .15s, transform .18s;
        }

        .wf-job-card-menu li a {
            color: inherit !important;
            text-decoration: none;
        }

        .wf-job-card-menu li:hover {
            background: #eef0ff;
            color: #3F3EED;
            transform: translateX(3px);
        }

        .wf-job-card-menu li:hover .wf-menu-icon {
            color: #3F3EED;
        }

        .wf-job-card-menu hr {
            margin: 8px 0;
            border: none;
            border-top: 1px solid #E8E8FA;
        }

        .wf-job-card-menu .wf-menu-icon {
            font-size: 1em;
            width: 20px;
            text-align: center;
            color: #6b6bff;
            flex-shrink: 0;
            transition: color .15s;
        }

        .wf-job-card-wf-job-card-menu-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(8, 58, 94, .18);
            backdrop-filter: blur(2px);
            z-index: 99;
        }

        /* ---------- overlay (closed / hold) ---------- */
        .wf-job-card-overlay {
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, .9);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 200;
            backdrop-filter: blur(2px);
        }

        .wf-job-card-status {
            font-size: 1.9em;
            font-weight: 700;
            text-align: center;
            color: #083A5E;
        }

        .wf-closed {
            color: #FF4C61;
        }

        .wf-hold {
            color: #33B89F;
        }

        .relatedPaid {
            position: absolute;
            right: -21%;
            top: -17%;
            font-size: 10.5px;
            letter-spacing: 2px;
            border-radius: 15px;
            color: #f3c608;
            font-weight: 500;
            padding: 2px 8px;
            border: 2px solid #f8df064a;
            background: #f1b7100f;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 620px) {
            .opc-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .opc-head-right {
                width: 100%;
                justify-content: space-between;
            }

            .opc-ctc {
                align-items: flex-start;
            }
        }

        /* ============ DARK THEME ============ */
        html[data-theme="dark"] .wf-job-card {
            background: #151a24;
            border-color: #24272d;
            box-shadow: 0 20px 46px -30px rgba(0, 0, 0, .85);
            margin-bottom: 2% !important;
        }

        html[data-theme="dark"] .wf-job-card:hover,
        html[data-theme="dark"] .wf-job-card:focus-within {
            box-shadow: 0 34px 64px -34px rgba(0, 0, 0, .9);
        }

        html[data-theme="dark"] .opc-head {
            background: linear-gradient(120deg, #1a2030 0%, #1d2438 100%);
            border-bottom-color: #24272d;
        }

        html[data-theme="dark"] .opc-title {
            color: #eef0f6;
        }

        html[data-theme="dark"] .opc-serial {
            background: #20204a;
            border-color: #34348a;
            color: #a9a9ff;
        }

        html[data-theme="dark"] .opc-chip-mini {
            background: #1b2130;
            border-color: #2a3040;
            color: #aeb6c4;
        }

        html[data-theme="dark"] .opc-chip-mini i {
            color: #8b8bff;
        }

        html[data-theme="dark"] .opc-ctc {
            background: linear-gradient(135deg, #1b2238 0%, #16302a 100%);
            border-color: #2f2f6a;
        }

        html[data-theme="dark"] .opc-ctc-lbl {
            color: #8893a5;
        }

        html[data-theme="dark"] .opc-ctc-val {
            background: linear-gradient(120deg, #9a9aff, #4fd6bd);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        html[data-theme="dark"] .opc-btn {
            background: #ffffff;
            color: #2e2e3b;
        }

        html[data-theme="dark"] .opc-btn:hover {
            background: #151a24;
            color: #fff;
        }

        html[data-theme="dark"] .opc-pill-count {
            background: #151a24;
            color: #a9a9ff;
        }

        html[data-theme="dark"] .opc-cta {
            box-shadow: 0 16px 30px -18px rgba(0, 0, 0, .7);
        }

        html[data-theme="dark"] .opc-foot {
            border-top-color: #2a2f3a;
        }

        html[data-theme="dark"] .opc-meta-ic {
            background: #20242e;
            border-color: #2a3040;
            color: #8b8bff;
        }

        html[data-theme="dark"] .opc-meta-lbl {
            color: #7c8696;
        }

        html[data-theme="dark"] .opc-meta-val {
            color: #dfe3ea;
        }

        html[data-theme="dark"] .wf-job-card-menu-btn {
            background: #1b2130;
            border-color: #474e63;
            box-shadow: 0 6px 16px -8px rgba(0, 0, 0, .7);
        }

        html[data-theme="dark"] .wf-job-card-menu-btn .fa-ellipsis-v {
            color: #9a9aff;
        }

        html[data-theme="dark"] .wf-job-card-menu-btn:hover {
            background: #3837e5;
        }

        html[data-theme="dark"] .wf-job-card-menu-btn:hover .fa-ellipsis-v {
            color: #fff;
        }

        html[data-theme="dark"] .wf-job-card-menu {
            background: linear-gradient(160deg, #151a24 58%, #1a1f33 100%);
            border-left-color: #3837e5;
            box-shadow: -14px 0 44px -18px rgba(0, 0, 0, .85);
        }

        html[data-theme="dark"] .wf-job-card-menu li {
            color: #cfd5e0;
        }

        html[data-theme="dark"] .wf-job-card-menu li:hover {
            background: #20253a;
            color: #b9b9ff;
        }

        html[data-theme="dark"] .wf-job-card-menu li:hover .wf-menu-icon {
            color: #b9b9ff;
        }

        html[data-theme="dark"] .wf-job-card-menu hr {
            border-top-color: #24272d;
        }

        html[data-theme="dark"] .wf-job-card-menu .wf-menu-icon {
            color: #8b8bff;
        }

        html[data-theme="dark"] .wf-job-card-overlay {
            background: rgba(13, 16, 23, .82);
        }

        html[data-theme="dark"] .wf-job-card-status {
            color: #eef0f6;
        }

        html[data-theme="dark"] .wf-closed {
            color: #ff6f80;
        }

        html[data-theme="dark"] .wf-hold {
            color: #4fd6bd;
        }

        #positions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
        }

        html[data-theme="dark"] .opc-cta {
            background: linear-gradient(135deg, #2f6f2f, #374466);
            box-shadow: 0 14px 15px -18px rgb(51 51 75 / 87%);
        }

        html[data-theme="dark"] .fa-ellipsis-vertical {
            color: white;
        }

        /* ---------- communication status row (new) ---------- */
        .opc-comm-row {
            display: flex;
            gap: 10px;
            align-items: stretch;
            margin: 0 26px 19px 30px;
            flex-wrap: wrap;
        }

        .opc-comm-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px;
            border-radius: 13px;
            border: 1px solid #E8E8FA;
            background: #fff;
            flex: 1;
            min-width: 148px;
            transition: transform .2s, box-shadow .2s;
        }

        .opc-comm-chip:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -14px rgba(8, 58, 94, .35);
        }

        .opc-comm-chip .opc-comm-ic {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
            background: #F7F7FF;
            color: #8a93a3;
        }

        .opc-comm-chip .lbl {
            display: block;
            font-size: 11.5px;
            color: #18ae0b;
            font-weight: 500;
        }

        .opc-comm-chip .val {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #20264a;
            margin-top: 1px;
        }

        .opc-comm-chip.opc-comm-done {
            border-color: rgba(47, 170, 87, .25);
            background: rgba(47, 170, 87, .05);
        }

        .opc-comm-chip.opc-comm-done .opc-comm-ic {
            background: rgba(47, 170, 87, .13);
            color: #2faa57;
        }

        .opc-comm-chip.opc-comm-done .val {
            color: #2faa57;
        }

        .opc-comm-view-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 0 16px;
            letter-spacing: 0.3px;
            border-radius: 13px;
            font-weight: 500;
            font-size: .82em;
            cursor: pointer;
            border: none;
            background: linear-gradient(115deg, #2f384e 60%, #1f273a);
            color: #fff;
            box-shadow: 0 10px 20px -10px rgba(63, 62, 237, .8);
            transition: transform .2s, filter .2s;
            flex-shrink: 0;
        }

        .opc-comm-view-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            filter: brightness(1.08);
        }

        html[data-theme="dark"] .opc-comm-chip {
            background: #151a24;
            border-color: #24272d;
        }

        html[data-theme="dark"] .opc-comm-chip .opc-comm-ic {
            background: #1b2130;
            color: #7c8696;
        }

        html[data-theme="dark"] .opc-comm-chip .lbl {
            color: #7c8696;
        }

        html[data-theme="dark"] .opc-comm-chip .val {
            color: #dfe3ea;
        }

        html[data-theme="dark"] .opc-comm-chip.opc-comm-done {
            border-color: rgba(79, 214, 189, .3);
            background: rgba(79, 214, 189, .07);
        }

        html[data-theme="dark"] .opc-comm-chip.opc-comm-done .opc-comm-ic {
            background: rgba(79, 214, 189, .15);
            color: #4fd6bd;
        }

        html[data-theme="dark"] .opc-comm-chip.opc-comm-done .val {
            color: #4fd6bd;
        }

        /* ---------- communication log popup (new) ---------- */
        .opc-comm-modal .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
            box-shadow: 0 30px 60px -20px rgba(20, 20, 60, .4);
        }

        .opc-comm-modal .modal-header {
            overflow: hidden;
            border: none;
            padding: 0px 26px;
            background: linear-gradient(45deg, #862d6c, #ae6507, #882f66);
            box-shadow: 0 12px 21px -11px color-mix(in srgb, var(--bar, #7c6628) 70%, transparent);
        }

        .opc-comm-modal .modal-header::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .12) 1.5px, transparent 1.5px);
            background-size: 18px 18px;
            opacity: .55;
        }

        .opc-comm-modal .modal-title {
            position: relative;
            z-index: 1;
            color: #fff;
            font-weight: 700;
            font-size: 16px;
        }

        .opc-comm-modal .btn-close {
            position: relative;
            z-index: 1;
            filter: invert(1) brightness(2);
        }

        .opc-comm-modal .modal-body {
            padding: 20px 26px;
        }

        .opc-comm-tabs {
            display: flex;
            gap: 6px;
            margin-bottom: 16px;
            background: #F7F7FF;
            border: 1px solid #E8E8FA;
            border-radius: 999px;
            padding: 4px;
        }

        .opc-comm-tab {
            flex: 1;
            text-align: center;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            color: #34394e;
            cursor: pointer;
            transition: .2s;
            border: none;
            background: none;
        }

        .opc-comm-tab.active {
            background: linear-gradient(135deg, #3F3EED, #6b6bff);
            color: #fff;
            box-shadow: 0 8px 16px -8px rgba(63, 62, 237, .6);
        }

        .opc-comm-pane {
            display: none;
            max-height: 360px;
            overflow-y: auto;
        }

        .opc-comm-pane.active {
            display: block;
        }

        .opc-comm-log-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border: 1px solid #E8E8FA;
            border-radius: 12px;
            margin-bottom: 8px;
        }

        .opc-comm-log-row:last-child {
            margin-bottom: 0;
        }

        .opc-comm-log-ic {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #F7F7FF;
            color: #3F3EED;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .opc-comm-log-name {
            font-weight: 600;
            font-size: 13.5px;
            color: #083A5E;
        }

        .opc-comm-log-meta {
            font-size: 11.5px;
            color: #8a93a3;
            margin-top: 1px;
        }

        .opc-comm-log-empty {
            text-align: center;
            padding: 40px 20px;
            color: #8a93a3;
        }

        .opc-comm-log-empty i {
            font-size: 32px;
            display: block;
            margin-bottom: 10px;
            opacity: .35;
        }

        html[data-theme="dark"] .opc-comm-tabs {
            background: #1b2130;
            border-color: #2a3040;
        }

        html[data-theme="dark"] .opc-comm-tab {
            color: #9aa6bb;
        }

        html[data-theme="dark"] .opc-comm-log-row {
            border-color: #24272d;
        }

        html[data-theme="dark"] .opc-comm-log-ic {
            background: #1b2130;
            color: #8b8bff;
        }

        html[data-theme="dark"] .opc-comm-log-name {
            color: #eef0f6;
        }
    </style>

    <script>
        function openCommLog(positionId) {
            var modalEl = document.getElementById('commLogModal_' + positionId);
            if (!modalEl) return;

            if (modalEl.parentElement !== document.body) {
                document.body.appendChild(modalEl);
            }

            $(modalEl).modal('show');
        }

        function opcCommTab(positionId, tab) {
            var modalEl = document.getElementById('commLogModal_' + positionId);
            if (!modalEl) return;
            modalEl.querySelectorAll('.opc-comm-tab').forEach(function(el) {
                el.classList.toggle('active', el.getAttribute('data-tab') === tab);
            });
            modalEl.querySelectorAll('.opc-comm-pane').forEach(function(el) {
                el.classList.toggle('active', el.getAttribute('data-pane') === tab);
            });
        }
    </script>
@endonce

@php
    $minc = $position->min_salary ?? null;
    $maxc = $position->max_salary ?? null;

    if ($minc && $maxc) {
        $ctcText = formatIndianCurrency($minc) . ' - ' . formatIndianCurrency($maxc);
    } elseif ($maxc) {
        $ctcText = 'Up to ' . formatIndianCurrency($maxc);
    } elseif ($minc) {
        $ctcText = formatIndianCurrency($minc) . '+';
    } else {
        $ctcText = 'Not Disclosed';
    }

    if (isset($relatedCandidatesCount)) {
        $relatedCount = $relatedCandidatesCount;
    } elseif (method_exists($position, 'relatedCandidatesCount')) {
        $relatedCount = $position->relatedCandidatesCount();
    } elseif (isset($position->related_candidates_count)) {
        $relatedCount = $position->related_candidates_count;
    } else {
        $relatedCount = $position->appliedCandidatesCount();
    }

@endphp

<div class="wf-job-card container my-4 position-relative @if ($position->is_close == 1) opc-closed @elseif ($position->is_hold == 1) opc-hold @else opc-open @endif"
    style="position: relative;">

    @if (($hideOptions ?? 0) == 0)
        <button class="wf-job-card-menu-btn" id="menuOpenBtn_{{ $position->id }}" aria-label="Open menu"
            style="position: absolute; top: 7%; right: 18px; z-index: 110;"
            onclick="toggleSlideMenu({{ $position->id }}, 'toggle')">
            <i class="fa fa-ellipsis-v"></i>
        </button>

        <div class="wf-job-card-menu" id="slideMenu_{{ $position->id }}" tabindex="-1"
            style="z-index: 999999 !important; right: 16px; opacity: 0; pointer-events:none; position: absolute; top: 16px;">
            <ul style="margin-top: 10px;">

                <li><span class="wf-menu-icon"><i class="fa-solid fa-user-plus"></i></span>
                    <a href="{{ url('candidate/create') }}" style="color: inherit; text-decoration: none;">Add
                        Candidate</a>
                </li>

                <li><span class="wf-menu-icon"><i class="fa-solid fa-image"></i></span>
                    <a onclick="generatePoster({{ $position->id }},'{{ $position->position_name }}', '{{ $position->city }}', '{{ $position->max_year_exp }}', '{{ $position->max_salary }}', '{{ Auth::user()->contact }}', '{{ Auth::user()->email }}');"
                        style="color: inherit; text-decoration: none;">Generate Poster</a>
                </li>

                @if (!in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition']))
                    <li><span class="wf-menu-icon"><i class="fa-solid fa-pen-to-square"></i></span>
                        <a href="{{ route('position.edit', [$position->id]) }}"
                            style="color: inherit; text-decoration: none;">Edit
                            Position</a>
                    </li>

                    <li><span class="wf-menu-icon"><i class="fa-solid fa-trash"></i></span>
                        <a href="{{ route('position.destroy', [$position->id]) }}"
                            style="color: inherit; text-decoration: none;">Delete
                            Position</a>
                    </li>
                @endif

                <li><span class="wf-menu-icon"><i class="fa-solid fa-pause"></i></span>
                    <a onclick="positionAction({{ $position->id }},'position-hold')"
                        style="color: inherit; text-decoration: none;">Hold
                        Position</a>
                </li>

                <li><span class="wf-menu-icon"><i class="fa-solid fa-lock"></i></span>
                    <a onclick="positionAction({{ $position->id }},'position-close')"
                        style="color: inherit; text-decoration: none;">Close
                        Position</a>
                </li>

                @if (Auth::user()->id == $position->created_by)
                    <li><span class="wf-menu-icon"><i class="fa-solid fa-share"></i></span>
                        <a onclick="openManagerlist({{ $position->id }});"
                            style="color: inherit; text-decoration: none;">Share
                            Position</a>
                    </li>
                @endif

            </ul>
        </div>
        <div class="wf-job-card-wf-job-card-menu-backdrop" id="slideMenuBackdrop_{{ $position->id }}"
            onclick="toggleSlideMenu({{ $position->id }}, 'close')" style="display:none;"></div>
    @endif

    {{-- Closed / Hold overlay --}}
    @if ($position->is_close == 1 || $position->is_hold == 1)
        <div class="wf-job-card-overlay">
            <div class="wf-job-card-status">
                <b>This Position is
                    @if ($position->is_close == 1)
                        <span class="wf-closed">Closed : {{ $position->position_name ?? '-' }}</span>
                    @elseif ($position->is_hold == 1)
                        on <span class="wf-hold">Hold:{{ $position->position_name ?? '-' }}</span>
                    @endif
                </b>
            </div>
        </div>
    @endif

    {{-- ============ HEADER ============ --}}
    <div class="opc-head">
        <div class="opc-head-left">
            <div class="opc-avatar">{{ $serial ?? $Positions->firstItem() + $loop->index }}</div>
            <div class="opc-titles">
                <div class="opc-title-row">
                    <h3 class="opc-title">{{ ucwords($position->position_name) }}</h3>
                </div>
                <div class="opc-sub">
                    <span class="opc-chip-mini"><i class="fa-solid fa-location-dot"></i>
                        {{ $position->city ?: 'Location N/A' }}</span>
                </div>
            </div>
        </div>

        <div class="opc-head-right">
            <div class="opc-actions">
                
                <button type="button" class="ocp-btn" data-ocp-position="{{ $position->id }}"
                    data-ocp-name="{{ $position->position_name }}" data-ocp-city="{{ $position->city }}">
                    <i class="fa fa-history"></i> Old Candidates <span class="ocp-count">…</span>
                </button>

                <a href="javascript:void(0);" onclick="openLink('{{ url('position-details', $position->id) }}')"
                    class="opc-btn">
                    <i class="fa-solid fa-eye"></i> View Job Details
                </a>

                <a href="{{ url('position/pipeline', [$position->id]) }}" class="opc-btn opc-btn-primary">
                    <i class="fa-solid fa-diagram-project"></i> Pipeline
                    @if ($isSenior ?? false)
                        <span class="opc-pill-count">{{ $position->PipelineCount }}</span>
                    @else
                        <span class="opc-pill-count">{{ $myPipelineCount[$position->id] ?? 0 }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>

    {{-- ============ RELATED CANDIDATE CTA (with count) ============ --}}


    <a href="{{ url('related_candidate', $position->id) }}" class="opc-cta">
        <div class="opc-cta-left">
            <div class="opc-cta-ic"><i class="fa-solid fa-users"></i></div>
            <div>
                <h5>Related Candidates <span class="relatedPaid">*</span></h5>
                <p>{{ $relatedCount }} candidate{{ $relatedCount == 1 ? '' : 's' }} for this position</p>
            </div>
        </div>
        <span class="opc-cta-count">{{ $relatedCount }}+</span>
        <span class="opc-cta-go"><i class="fa-solid fa-arrow-right"></i></span>
    </a>

    <div class="opc-comm-row">
        <div class="opc-comm-chip {{ ($wiraCount[$position->id] ?? 0) > 0 ? 'opc-comm-done' : '' }}">
            <div class="opc-comm-ic"><i class="fa-solid fa-phone-volume"></i></div>
            <div>
                <span class="lbl">WIRA AI Call ({{ $wiraCount[$position->id] ?? 0 }})</span>
                <span
                    class="val">{{ ($wiraCount[$position->id] ?? 0) > 0 ? $wiraCount[$position->id] . ' Called' : 'Not Called Yet' }}</span>
            </div>
        </div>

        <div class="opc-comm-chip {{ ($msgCount[$position->id] ?? 0) > 0 ? 'opc-comm-done' : '' }}">
            <div class="opc-comm-ic"><i class="fa-brands fa-whatsapp"></i></div>
            <div>
                <span class="lbl">WhatsApp ({{ $msgCount[$position->id] ?? 0 }})</span>
                <span
                    class="val">{{ ($msgCount[$position->id] ?? 0) > 0 ? $msgCount[$position->id] . ' Sent' : 'Not Sent' }}</span>
            </div>
        </div>

        @php $pwStats = \App\Http\Controllers\PositionWorkController::cardStats($position->id); @endphp
        <div class="opc-comm-chip {{ $pwStats->workers_with_cv > 0 ? 'opc-comm-done' : '' }}" style="cursor:pointer;"
            onclick="openPositionWorkers({{ $position->id }}, @js(ucwords($position->position_name)))">
            <div class="opc-comm-ic"><i class="fa-solid fa-user-clock"></i></div>
            <div>
                <span class="lbl">Working ({{ $pwStats->workers }})</span>
                <span class="val">
                    {{ $pwStats->workers > 0 ? $pwStats->workers_with_cv . ' uploaded CV · ' . $pwStats->cv_uploaded . ' CVs' : 'No one yet' }}
                </span>
            </div>
        </div>

        <div class="opc-comm-chip {{ ($emailCount[$position->id] ?? 0) > 0 ? 'opc-comm-done' : '' }}">
            <div class="opc-comm-ic"><i class="fa-solid fa-envelope"></i></div>
            <div>
                <span class="lbl">Email ({{ $emailCount[$position->id] ?? 0 }})</span>
                <span
                    class="val">{{ ($emailCount[$position->id] ?? 0) > 0 ? $emailCount[$position->id] . ' Sent' : 'Not Sent' }}</span>
            </div>
        </div>

        @php
            $frUser = Auth::user();
            $frCanUse =
                \App\Http\Controllers\FranchiseRemarkController::isSenior($frUser) ||
                \App\Http\Controllers\FranchiseRemarkController::isFranchise($frUser);
            $frUnread = $frCanUse ? \App\Http\Controllers\FranchiseRemarkController::unreadCount($position->id) : 0;
        @endphp
        @if ($frCanUse)
            <button type="button" class="opc-comm-view-btn opc-fr-btn"
                onclick="openFranchiseRemarks({{ $position->id }}, @js(ucwords($position->position_name)))">
                <i class="fa-solid fa-comments"></i> Franchise Remarks
                @if ($frUnread > 0)
                    <span class="opc-fr-badge">{{ $frUnread }}</span>
                @endif
            </button>
        @endif

        <button type="button" class="opc-comm-view-btn" onclick="openCommLog({{ $position->id }})">
            <i class="fa-solid fa-list-check"></i> View Log
        </button>
    </div>

    {{-- ============ FOOTER (only Date Created) ============ --}}
    <div class="opc-foot relatedCTC">
        <div class="opc-meta-item">
            <div class="opc-meta-ic"><i class="fa-solid fa-calendar-plus"></i></div>
            <div>
                <div class="opc-meta-lbl">Date Created</div>
                <div class="opc-meta-val">{{ modDate($position->created_at, 'Y, d M') }}</div>
            </div>
        </div>
        <div class="opc-ctc">
            <span class="opc-ctc-lbl">CTC</span>

            @if ($position->min_budget && in_array(Auth::user()->software_category, ['franchise-onrole', 'partner']))
                <span class="opc-ctc-val">{{ $position->min_budget }}</span>
            @else
                <span class="opc-ctc-val">{{ $ctcText }}</span>
            @endif
        </div>
    </div>
</div>

<div class="modal fade opc-comm-modal" id="commLogModal_{{ $position->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-list-check me-2"></i>Communication Log &mdash;
                    {{ ucwords($position->position_name) }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="opc-comm-tabs">
                    <button type="button" class="opc-comm-tab active" data-tab="whatsapp"
                        onclick="opcCommTab({{ $position->id }}, 'whatsapp')">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp ({{ $msgCount[$position->id] ?? 0 }})
                    </button>
                    <button type="button" class="opc-comm-tab" data-tab="email"
                        onclick="opcCommTab({{ $position->id }}, 'email')">
                        <i class="fa-solid fa-envelope"></i> Email ({{ $emailCount[$position->id] ?? 0 }})
                    </button>
                    <button type="button" class="opc-comm-tab" data-tab="aicall"
                        onclick="opcCommTab({{ $position->id }}, 'aicall')">
                        <i class="fa-solid fa-phone-volume"></i> AI Call ({{ $wiraCount[$position->id] ?? 0 }})
                    </button>
                </div>

                <div class="opc-comm-pane active" data-pane="whatsapp">
                    @forelse ($msgLogs[$position->id] ?? [] as $m)
                        <div class="opc-comm-log-row">
                            <div class="opc-comm-log-ic"><i class="fa-brands fa-whatsapp"></i></div>
                            <div>
                                <div class="opc-comm-log-name">{{ $m->candidate?->name ?? 'Candidate' }}</div>
                                <div class="opc-comm-log-meta">
                                    {{ $m->phone ?? '' }}
                                    @if (!empty($m->created_at))
                                        &middot; Sent {{ modDate($m->created_at, 'd M, h:i A') }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="opc-comm-log-empty">
                            <i class="fa-brands fa-whatsapp"></i>
                            <p class="mb-0">No WhatsApp messages sent yet for this position.</p>
                        </div>
                    @endforelse
                </div>

                <div class="opc-comm-pane" data-pane="email">
                    @forelse ($emailLogs[$position->id] ?? [] as $e)
                        <div class="opc-comm-log-row">
                            <div class="opc-comm-log-ic"><i class="fa-solid fa-envelope"></i></div>
                            <div>
                                <div class="opc-comm-log-name">{{ $e->candidate_name ?? ($e->name ?? 'Candidate') }}
                                </div>
                                <div class="opc-comm-log-meta">
                                    {{ $e->email ?? '' }}
                                    @if (!empty($e->sent_at))
                                        &middot; Sent {{ modDate($e->sent_at, 'd M, h:i A') }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="opc-comm-log-empty">
                            <i class="fa-solid fa-envelope"></i>
                            <p class="mb-0">No emails sent yet for this position.</p>
                        </div>
                    @endforelse
                </div>

                <div class="opc-comm-pane" data-pane="aicall">
                    @forelse ($wiraLogs[$position->id] ?? [] as $w)
                        <div class="opc-comm-log-row">
                            <div class="opc-comm-log-ic"><i class="fa-solid fa-phone-volume"></i></div>
                            <div>
                                <div class="opc-comm-log-name">{{ $w->candidate_name ?? ($w->name ?? 'Candidate') }}
                                </div>
                                <div class="opc-comm-log-meta">
                                    {{ $w->phone ?? ($w->mobile ?? '') }}
                                    @if (!empty($w->status))
                                        &middot; {{ ucfirst($w->status) }}
                                    @endif
                                    @if (!empty($w->called_at))
                                        &middot; {{ modDate($w->called_at, 'd M, h:i A') }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="opc-comm-log-empty">
                            <i class="fa-solid fa-phone-volume"></i>
                            <p class="mb-0">No WIRA AI calls made yet for this position.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="modal-footer opc-comm-footer">
                <button type="button" class="opc-btn" data-bs-dismiss="modal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
