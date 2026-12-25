<style>
    .bw-page {
        --bw-ink: #0f2547;
        --bw-mut: #6b7a99;
        --bw-line: #e8ecf6;
        --bw-card: #fff;
        --bw-soft: #f3f5fc;
        --bw-1: #4f46e5;
        --bw-2: #6366f1;
        font-family: 'Poppins', 'Space Grotesk', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--bw-ink);
        padding: 65px 4px 0px 80px;
        width: 96%;
        margin: 10px auto;
    }

    html[data-theme="dark"] .bw-page {
        --bw-ink: #e6e9f7;
        --bw-mut: #9aa6c7;
        --bw-line: #2a3354;
        --bw-card: #171d36;
        --bw-soft: #1d2444
    }

    .bw-page * {
        box-sizing: border-box
    }

    /* Hero */
    .bw-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #6366f1 0%, #4338ca 55%, #312e81 100%);
        border-radius: 22px;
        padding: 30px 34px;
        color: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        box-shadow: 0 18px 40px -14px rgba(79, 70, 229, .6)
    }

    .bw-hero:before,
    .bw-hero:after {
        content: "";
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08)
    }

    .bw-hero:before {
        width: 260px;
        height: 260px;
        right: -60px;
        top: -110px
    }

    .bw-hero:after {
        width: 160px;
        height: 160px;
        right: 180px;
        bottom: -90px
    }

    .bw-hero>* {
        position: relative;
        z-index: 1
    }

    .bw-eyebrow {
        font-size: 12px;
        letter-spacing: .14em;
        text-transform: uppercase;
        font-weight: 600;
        opacity: .8;
        margin-bottom: 6px
    }

    .bw-hero h1 {
        font-size: 26px;
        font-weight: 700;
        margin: 0 0 6px;
        color: #fff
    }

    .bw-hero p {
        margin: 0;
        opacity: .85;
        font-size: 14px;
        max-width: 560px
    }

    .bw-hero-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap
    }

    /* Buttons */
    .bw-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 0;
        border-radius: 12px;
        padding: 10px 18px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none !important;
        transition: transform .15s, box-shadow .15s, opacity .15s;
        font-family: inherit
    }

    .bw-btn:hover {
        transform: translateY(-1px)
    }

    .bw-btn[disabled] {
        opacity: .6;
        cursor: not-allowed;
        transform: none
    }

    .bw-btn-white {
        background: #fff;
        color: #4338ca !important;
        box-shadow: 0 8px 18px -8px rgba(0, 0, 0, .35)
    }

    .bw-btn-glass {
        background: rgba(255, 255, 255, .16);
        color: #fff !important;
        border: 1px solid rgba(255, 255, 255, .3)
    }

    .bw-btn-primary {
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: #fff !important;
        box-shadow: 0 10px 20px -10px rgba(79, 70, 229, .8)
    }

    .bw-btn-ghost {
        background: var(--bw-soft);
        color: var(--bw-ink) !important;
        border: 1px solid var(--bw-line)
    }

    .bw-btn-sm {
        padding: 7px 14px;
        font-size: 12.5px;
        border-radius: 10px
    }

    /* Stat tiles */
    .bw-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin: 22px 0
    }

    .bw-tile {
        background: var(--bw-card);
        border-radius: 16px;
        padding: 20px 22px;
        border-left: 4px solid var(--c);
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 28px -14px rgba(30, 41, 90, .28)
    }

    .bw-tile .lbl {
        font-size: 12px;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: #2a41c7;
        font-weight: 500;
    }

    .bw-tile .num {
        font-size: 32px;
        font-weight: 700;
        line-height: 1.1;
        margin-top: 4px
    }

    .bw-tile .ico {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: white;
        background: linear-gradient(135deg, var(--c), var(--c2));
        box-shadow: 0 8px 16px -8px var(--c)
    }

    /* Cards */
    .bw-card {
        background: var(--bw-card);
        border-radius: 18px;
        box-shadow: 0 10px 28px -14px rgba(30, 41, 90, .28);
        padding: 22px 24px;
        margin-bottom: 22px
    }

    .bw-card-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 16px;
        position: sticky;
        top: 0;
        background: white;
        padding: 20px 15px;
    }

    .bw-card-head h3 {
           margin: 0;
    font-size: 1.35rem;
    font-weight: 700;
    color: #1d1f2f;
    }

    .bw-card-head small {
     color: #2034a8;
    font-weight: 500;
    font-size: 13.3px;
    }

    /* Tabs */
    .bw-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap
    }

    .bw-tab {
        border: 1px solid var(--bw-line);
        background: var(--bw-soft);
        color: var(--bw-mut);
        border-radius: 999px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit
    }

    .bw-tab .cnt {
        display: inline-block;
        min-width: 22px;
        padding: 1px 7px;
        border-radius: 999px;
        background: var(--bw-line);
        color: var(--bw-ink);
        font-size: 11.5px;
        margin-left: 6px
    }

    .bw-tab.active {
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 10px 18px -10px rgba(79, 70, 229, .8)
    }

    .bw-tab.active .cnt {
        background: rgba(255, 255, 255, .22);
        color: #fff
    }

    .bw-search {
        border: 1px solid var(--bw-line);
        background: var(--bw-soft);
        color: var(--bw-ink);
        border-radius: 12px;
        padding: 9px 14px;
        font-size: 13px;
        min-width: 220px;
        font-family: inherit
    }

    /* Table */
    .bw-table-wrap {
        overflow-x: auto
    }

    .bw-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px
    }

    .bw-table th {
          font-size: 12px;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: #1427cc;
    font-weight: 600;
    text-align: left;
    padding: 4px 14px;
    }

    .bw-table td {
        background: var(--bw-soft);
        padding: 13px 14px;
        font-size: 13.5px;
        vertical-align: middle
    }

    .bw-table td:first-child {
        border-radius: 14px 0 0 14px
    }

    .bw-table td:last-child {
        border-radius: 0 14px 14px 0
    }

    .bw-table tr.bw-focus td {
        background: #eef0ff;
        box-shadow: inset 0 0 0 1.5px #6366f1
    }

    html[data-theme="dark"] .bw-table tr.bw-focus td {
        background: #252d5c
    }

    .bw-person {
        display: flex;
        align-items: center;
        gap: 12px
    }

    .bw-av {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex: 0 0 40px
    }

    .bw-person b {
        display: block;
        font-size: 14px
    }

    .bw-sub {
        color: var(--bw-mut);
        font-size: 12px
    }

    /* Badges */
    .bw-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600
    }

    .bw-b-hr {
        background: #e0e7ff;
        color: #3730a3
    }

    .bw-b-user {
        background: #d1fae5;
        color: #047857
    }

    .bw-b-ok {
        background: #d1fae5;
        color: #047857
    }

    .bw-b-warn {
        background: #fef3c7;
        color: #b45309
    }

    .bw-b-bad {
        background: #ffe4e6;
        color: #be123c
    }

    .bw-b-info {
        background: #dbeafe;
        color: #1d4ed8
    }

    .bw-chan {
        font-size: 11.5px;
        color: var(--bw-mut);
        margin-top: 4px
    }

    .bw-chan .s-sent {
        color: #059669;
        font-weight: 600
    }

    .bw-chan .s-failed {
        color: #e11d48;
        font-weight: 600
    }

    /* Empty */
    .bw-empty {
        text-align: center;
        padding: 46px 10px;
        color: var(--bw-mut)
    }

    .bw-empty .big {
        font-size: 44px;
        margin-bottom: 6px
    }

    /* Forms */
    .bw-form-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px
    }

    .bw-field label {
           display: block;
    font-size: 12px;
    font-weight: 600;
    color: #21233a;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: .06em;
    }

    .bw-field input,
    .bw-field select {
        width: 100%;
        border: 1px solid var(--bw-line);
        background: var(--bw-soft);
        color: var(--bw-ink);
        border-radius: 12px;
        padding: 11px 13px;
        font-size: 14px;
        font-family: inherit
    }

    .bw-field input:focus,
    .bw-field select:focus,
    .bw-search:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, .18)
    }

    .bw-err {
        color: #e11d48;
        font-size: 12px;
        margin-top: 4px
    }

    .bw-alert {
        border-radius: 14px;
        padding: 12px 16px;
        margin: 18px 0 0;
        font-size: 14px;
        font-weight: 600
    }

    .bw-alert-ok {
        background: #d1fae5;
        color: #047857
    }

    /* Toast */
    .bw-toast {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 99999;
        background: #111936;
        color: #fff;
        padding: 13px 18px;
        border-radius: 14px;
        font-size: 13.5px;
        box-shadow: 0 18px 36px -12px rgba(0, 0, 0, .5);
        max-width: 360px;
        transform: translateY(20px);
        opacity: 0;
        transition: .25s;
        pointer-events: none
    }

    .bw-toast.show {
        transform: none;
        opacity: 1
    }

    .bw-toast.ok {
        border-left: 4px solid #10b981
    }

    .bw-toast.err {
        border-left: 4px solid #f43f5e
    }

    @media(max-width:1100px) {
        .bw-stats {
            grid-template-columns: repeat(2, 1fr)
        }

        .bw-form-grid {
            grid-template-columns: repeat(2, 1fr)
        }
    }

    @media(max-width:620px) {

        .bw-stats,
        .bw-form-grid {
            grid-template-columns: 1fr
        }

        .bw-page {
            padding: 14px
        }

        .bw-hero {
            padding: 22px
        }
    }
</style>
