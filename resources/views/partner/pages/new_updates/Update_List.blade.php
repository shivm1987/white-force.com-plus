@extends('partner_master.master')
@section('Title', 'Updates List')
@section('content')


{{-- Expects $updates: collection of rows with title, update_date, description (Quill HTML), color_tag, image (array of S3 paths) --}}

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@500;600&display=swap">


<style>
    /* ============================================================
       UPDATES LIST  —  op- design system (light + dark)
       Dark mode follows html[data-theme="dark"] (same as the rest of the portal)
    ============================================================ */

    /* ---- layout integration with the master template (unchanged from the old page) ---- */
    [data-sidebar-position="fixed"][data-layout="vertical"] .menu-toggle .deznav{
        box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
    }
    .content-body {
        /* margin-left: 20px; */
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
    .up-root {
        --op-primary: #3F3EED;
        --op-primary-2: #6b6bff;
        --op-teal: #1f9e86;
        --op-amber: #F6A609;
        --op-danger: #FF4C61;
        --up-bg: #f4f5fb;
        --up-card: #ffffff;
        --up-card-2: #f6f7fd;
        --up-head: #1c1f2e;
        --up-text: #2b2e3f;
        --up-body: #6a7180;
        --up-border: #ecedf6;
        --up-link: #3F3EED;
        --up-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
        --up-shadow-lg: 0 1px 2px rgba(20, 25, 50, .05), 0 30px 60px -30px rgba(40, 45, 120, .45);
        --up-sticky: 5.25rem;
        background-color: var(--up-bg);
        color: var(--up-body);
    }
    html[data-theme="dark"] .up-root,
    [data-theme-version="dark"] .up-root {
        --up-bg: #0d111a;
        --up-card: #151A24;
        --up-card-2: #1b2230;
        --up-head: #e8edf7;
        --up-text: #e8edf7;
        --up-body: #9aa6bb;
        --up-border: #262c3c;
        --up-link: #9a9aff;
        --up-shadow: 0 1px 2px rgba(0, 0, 0, .3), 0 18px 40px -28px rgba(0, 0, 0, .8);
        --up-shadow-lg: 0 1px 2px rgba(0, 0, 0, .4), 0 30px 60px -30px rgba(0, 0, 0, .9);
    }

    .up-root, .up-root p, .up-root span, .up-root label, .up-root small, .up-root a, .up-root button, .up-root input, .up-root li { font-family: "Poppins", sans-serif; }
    .up-root h1, .up-root h2, .up-root h3, .up-root h4, .up-root b, .up-root strong { font-family: "Space Grotesk", sans-serif; letter-spacing: -.2px; }
    .up-wrap { max-width: 1360px; margin: 0 auto; padding: 22px clamp(14px, 2.2vw, 40px) 46px; }

    @keyframes upFade { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    .up-anim { opacity: 0; animation: upFade .5s cubic-bezier(.2,.7,.3,1) forwards; }
    @keyframes upDotFloat { 0%, 100% { transform: translateY(0); opacity: .5; } 50% { transform: translateY(-8px); opacity: 1; } }
    @keyframes upRing { 0%, 60%, 100% { transform: rotate(0); } 10% { transform: rotate(14deg); } 20% { transform: rotate(-12deg); } 30% { transform: rotate(9deg); } 40% { transform: rotate(-6deg); } 50% { transform: rotate(3deg); } }
    @keyframes upShimmer { 0% { background-position: -120% 0; } 100% { background-position: 220% 0; } }

    /* ---------- hero ---------- */
    .up-hero {
        position: relative; overflow: hidden; border-radius: 22px; padding: 28px 34px; margin-bottom: 22px;
        display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;
        background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
        box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .65);
    }
    .up-hero::after {
        content: ""; position: absolute; inset: 0; pointer-events: none;
        background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
        background-size: 16px 16px; opacity: .55; mix-blend-mode: overlay;
    }
    .up-hero-dot { position: absolute; width: 12px; height: 12px; border-radius: 50%; background: #fff; z-index: 2; animation: upDotFloat 3s ease-in-out infinite; }
    .up-hero-inner { position: relative; z-index: 2; display: flex; align-items: center; gap: 18px; }
    .up-hero-ic {
        width: 58px; height: 58px; border-radius: 17px; flex-shrink: 0; background: rgba(255,255,255,.18);
        border: 1.5px solid rgba(255,255,255,.38); display: flex; align-items: center; justify-content: center; font-size: 24px; color: #fff;
        box-shadow: 0 16px 28px -14px rgba(0,0,0,.5);
    }
    .up-hero-ic i { transform-origin: 50% 8%; animation: upRing 4.5s ease-in-out infinite; }
    .up-hero h2 { color: #fff; margin: 0; font-size: 25px; font-weight: 700; }
    .up-hero p { color: rgba(255,255,255,.88); margin: 4px 0 0; font-size: 13px; }
    .up-hero-stats { position: relative; z-index: 2; display: flex; gap: 12px; flex-wrap: wrap; }
    .up-stat {
        min-width: 112px; padding: 11px 18px; border-radius: 16px; background: rgba(255,255,255,.14); border: 1px solid rgba(255,255,255,.26);
        backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
    }
    .up-stat b { display: block; color: #fff; font-size: 21px; line-height: 1.1; font-family: "JetBrains Mono", monospace; font-weight: 600; letter-spacing: -.5px; }
    .up-stat span { display: block; margin-top: 3px; color: rgba(255,255,255,.82); font-size: 10.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
    .up-stat--hl { background: #fff; border-color: #fff; box-shadow: 0 14px 26px -12px rgba(0,0,0,.45); }
    .up-stat--hl b { color: var(--op-primary); }
    .up-stat--hl span { color: #6a7180; }

    /* ---------- two-column layout ---------- */
    .up-layout { display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 24px; align-items: start; }
    .up-aside { position: sticky; top: var(--up-sticky); display: flex; flex-direction: column; gap: 16px; max-height: calc(100vh - var(--up-sticky) - 14px); overflow-y: auto; padding: 2px; scrollbar-width: thin; z-index: 5; }
    .up-panel { background: var(--up-card); border: 1px solid var(--up-border); border-radius: 16px; box-shadow: var(--up-shadow); padding: 16px; }
    .up-panel-hd { display: flex; align-items: center; gap: 9px; margin: 0 0 12px; font-size: 12px; font-weight: 700; color: var(--up-head); text-transform: uppercase; letter-spacing: .5px; font-family: "Space Grotesk", sans-serif; }
    .up-panel-hd i { color: var(--op-primary); }
    html[data-theme="dark"] .up-panel-hd i, [data-theme-version="dark"] .up-panel-hd i { color: #9a9aff; }

    .up-search { position: relative; }
    .up-search > i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 12px; color: var(--up-body); pointer-events: none; }
    .up-search input {
        width: 100%; border: 1px solid var(--up-border); border-radius: 999px; padding: 10px 36px 10px 34px; font-size: 12.5px;
        background: var(--up-card-2); color: var(--up-text); outline: none; transition: border-color .2s, box-shadow .2s;
    }
    .up-search input::placeholder { color: var(--up-body); opacity: .8; }
    .up-search input:focus { border-color: var(--op-primary); box-shadow: 0 0 0 3px rgba(63,62,237,.14); }
    .up-search-clear { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 24px; height: 24px; border: 0; border-radius: 50%; background: var(--up-border); color: var(--up-body); font-size: 11px; cursor: pointer; display: none; align-items: center; justify-content: center; }
    .up-search-clear.is-on { display: flex; }

    .up-ftypes { display: flex; flex-direction: column; gap: 5px; }
    .up-ftype {
        display: flex; align-items: center; gap: 10px; width: 100%; padding: 8px 10px; border-radius: 12px; border: 1px solid transparent;
        background: transparent; color: var(--up-text); font-size: 12.5px; font-weight: 500; text-align: left; cursor: pointer; transition: background .2s, border-color .2s;
    }
    .up-ftype .ico { width: 28px; height: 28px; border-radius: 9px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 12px; color: var(--tc, var(--op-primary)); background: color-mix(in srgb, var(--tc, var(--op-primary)) 13%, var(--up-card)); }
    .up-ftype .lbl { flex: 1; }
    .up-ftype .cnt { min-width: 26px; padding: 2px 8px; border-radius: 999px; background: var(--up-card-2); border: 1px solid var(--up-border); font-size: 11px; font-weight: 600; text-align: center; font-family: "JetBrains Mono", monospace; color: var(--up-body); }
    .up-ftype:hover { background: var(--up-card-2); }
    .up-ftype.is-active { background: color-mix(in srgb, var(--tc, var(--op-primary)) 11%, var(--up-card)); border-color: color-mix(in srgb, var(--tc, var(--op-primary)) 38%, transparent); color: var(--up-head); font-weight: 600; }
    html[data-theme="dark"] .up-ftype .ico, [data-theme-version="dark"] .up-ftype .ico { color: color-mix(in srgb, var(--tc, #6b6bff) 55%, #fff); }

    .up-jumps { display: flex; flex-direction: column; gap: 3px; }
    .up-jump { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 7px 10px; border-radius: 10px; color: var(--up-text); font-size: 12.5px; text-decoration: none; transition: background .2s, opacity .2s; }
    .up-jump:hover { background: var(--up-card-2); color: var(--up-head); text-decoration: none; }
    .up-jump em { font-style: normal; font-size: 11px; font-weight: 600; font-family: "JetBrains Mono", monospace; color: var(--up-body); }
    .up-jump.is-empty { opacity: .38; }

    /* ---------- result bar ---------- */
    .up-resultbar { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin: 0 0 16px; font-size: 12.5px; color: var(--up-body); }
    .up-resultbar b { color: var(--up-head); font-family: "JetBrains Mono", monospace; font-weight: 600; }
    .up-legend { display: flex; gap: 12px; flex-wrap: wrap; }
    .up-legend span { display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 600; }
    .up-legend i { width: 8px; height: 8px; border-radius: 50%; background: var(--tc); }

    /* ---------- timeline ---------- */
    .up-timeline { position: relative; padding-left: 32px; }
    .up-timeline::before { content: ""; position: absolute; left: 10px; top: 8px; bottom: 8px; width: 2px; border-radius: 2px; background: linear-gradient(to bottom, var(--op-primary-2), var(--up-border) 140px, var(--up-border)); opacity: .9; }
    .up-month { scroll-margin-top: var(--up-sticky); }
    .up-month.is-hidden, .up-card.is-hidden { display: none; }
    .up-month-hd { display: flex; align-items: center; gap: 12px; margin: 2px 0 14px -32px; }
    .up-month-node { width: 22px; height: 22px; border-radius: 50%; flex-shrink: 0; margin-left: 0; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #fff; background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2)); box-shadow: 0 0 0 4px var(--up-bg), 0 8px 14px -6px rgba(63,62,237,.8); }
    .up-month-pill { font-family: "Space Grotesk", sans-serif; font-size: 15px; font-weight: 700; color: var(--up-head); }
    .up-month-count { font-size: 11px; font-weight: 600; padding: 3px 11px; border-radius: 999px; background: var(--up-card); border: 1px solid var(--up-border); color: var(--up-body); }
    .up-month-line { flex: 1; height: 1px; background: linear-gradient(to right, var(--up-border), transparent); }

    .up-card {
        --tc-t: var(--tc);
        position: relative; background: var(--up-card); border: 1px solid var(--up-border); border-left: 4px solid var(--tc); border-radius: 18px;
        padding: 18px 22px 18px 20px; margin-bottom: 18px; box-shadow: var(--up-shadow); transition: transform .2s, box-shadow .2s;
    }
    html[data-theme="dark"] .up-card, [data-theme-version="dark"] .up-card { --tc-t: color-mix(in srgb, var(--tc) 55%, #fff); }
    .up-card:hover { transform: translateY(-2px); box-shadow: var(--up-shadow-lg); }
    .up-card.is-new { box-shadow: 0 0 0 1px color-mix(in srgb, var(--tc) 32%, transparent), 0 22px 44px -28px color-mix(in srgb, var(--tc) 70%, transparent); }
    .up-dot { position: absolute; left: -35px; top: 21px; width: 20px; height: 20px; border-radius: 50%; background: var(--up-card); border: 4px solid var(--tc); box-shadow: 0 0 0 4px var(--up-bg); }
    .up-card.is-new .up-dot { background: var(--tc); }

    .up-card-hd { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 11px; }
    .up-tag {
        display: inline-flex; align-items: center; gap: 7px; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; letter-spacing: .2px;
        color: var(--tc-t); background: color-mix(in srgb, var(--tc) 12%, var(--up-card)); border: 1px solid color-mix(in srgb, var(--tc) 30%, transparent);
    }
    .up-date { display: inline-flex; align-items: center; gap: 6px; padding: 4px 13px; border-radius: 999px; font-size: 11px; font-weight: 600; color: #fff; background: var(--tc); }
    .up-title { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin: 0 0 8px; font-size: 18px; font-weight: 700; color: var(--up-head); line-height: 1.3; }
    .up-new {
        display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; letter-spacing: .6px; color: #fff;
        font-family: "Poppins", sans-serif; background: linear-gradient(110deg, #ff7a18 0%, #ff4c61 45%, #ff7a18 100%); background-size: 220% 100%; animation: upShimmer 2.8s linear infinite;
        box-shadow: 0 8px 16px -8px rgba(255,76,97,.9);
    }
    .up-new i { font-size: 9px; }

    .up-card-main { display: grid; grid-template-columns: minmax(0, 1fr); gap: 18px; }
    .up-card-main.has-gallery { grid-template-columns: minmax(0, 1fr) auto; }

    /* ---------- description (Quill HTML) ---------- */
    .up-body { font-size: 13.5px; line-height: 1.72; color: var(--up-text); overflow-wrap: anywhere; }
    .up-body > *:last-child { margin-bottom: 0; }
    .up-body p { margin: 0 0 9px; font-size: 13.5px; color: var(--up-text); font-weight: 400; }
    .up-body h1, .up-body h2, .up-body h3, .up-body h4 { margin: 12px 0 6px; color: var(--up-head); font-size: 15px; }
    .up-body strong, .up-body b { color: var(--up-head); }
    .up-body a { color: var(--up-link); text-decoration: underline; text-underline-offset: 2px; }
    .up-body ol, .up-body ul { margin: 4px 0 10px; padding-left: 22px; }
    .up-body li { margin-bottom: 5px; padding-left: 2px; }
    .up-body li[data-list="ordered"] { list-style-type: decimal; }
    .up-body li[data-list="bullet"] { list-style-type: disc; }
    .up-body li::marker { color: var(--tc-t); font-weight: 700; }
    .up-body blockquote { margin: 8px 0 10px; padding: 8px 14px; border-left: 3px solid var(--tc); background: var(--up-card-2); border-radius: 0 10px 10px 0; color: var(--up-text); }
    .up-body pre, .up-body code { font-family: "JetBrains Mono", monospace; font-size: 12px; }
    .up-body pre { margin: 8px 0 10px; padding: 11px 14px; border-radius: 12px; background: #11151f; color: #e6e9f5; overflow-x: auto; }
    .up-body code { padding: 1px 6px; border-radius: 6px; background: var(--up-card-2); border: 1px solid var(--up-border); }
    .up-body pre code { padding: 0; border: 0; background: transparent; }
    .up-body img { max-width: 100%; height: auto; border-radius: 10px; }
    .up-body .ql-align-center { text-align: center; }
    .up-body .ql-align-right { text-align: right; }
    .up-body .ql-align-justify { text-align: justify; }
    .up-body .ql-indent-1 { padding-left: 3em; }
    .up-body .ql-indent-2 { padding-left: 6em; }
    .up-body .ql-size-small { font-size: .8em; }
    .up-body .ql-size-large { font-size: 1.25em; }
    .up-body .ql-size-huge { font-size: 1.6em; }
    .up-body.is-clamped { max-height: 150px; overflow: hidden; -webkit-mask-image: linear-gradient(#000 62%, transparent); mask-image: linear-gradient(#000 62%, transparent); }
    .up-more { margin-top: 8px; padding: 4px 0; border: 0; background: none; color: var(--up-link); font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 7px; }
    .up-more[hidden] { display: none; }
    .up-more i { font-size: 10px; transition: transform .2s; }
    .up-more[aria-expanded="true"] i { transform: rotate(180deg); }

    /* ---------- screenshots ---------- */
    .up-gallery { display: grid; grid-template-columns: repeat(2, 80px); grid-auto-rows: 80px; gap: 8px; align-content: start; }
    .up-gallery[data-count="1"] { grid-template-columns: 176px; grid-auto-rows: 116px; }
    .up-thumb {
        position: relative; padding: 0; border: 0; border-radius: 13px; overflow: hidden; cursor: zoom-in; background: var(--up-card-2);
        box-shadow: 0 8px 16px -10px rgba(20, 25, 50, .6); outline: 2px solid transparent; outline-offset: 1px; transition: transform .2s, outline-color .2s;
    }
    .up-thumb img { display: block; width: 100%; height: 100%; object-fit: cover; }
    .up-thumb:hover { transform: scale(1.05); outline-color: var(--tc); }
    .up-thumb:focus-visible { outline-color: var(--op-primary); }
    .up-thumb.is-extra { display: none; }
    .up-thumb-more { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(13, 17, 30, .64); color: #fff; font: 700 16px "Space Grotesk", sans-serif; }

    /* ---------- "Click Here" link (only when the update has a link) ---------- */
    .up-card-ft { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 16px; padding-top: 14px; border-top: 1px dashed var(--up-border); }
    .up-link-host { display: inline-flex; align-items: center; gap: 8px; min-width: 0; max-width: 100%; font-size: 12px; font-weight: 500; color: var(--up-body); }
    .up-link-host i { width: 26px; height: 26px; flex-shrink: 0; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 11px; color: var(--tc-t); background: color-mix(in srgb, var(--tc) 12%, var(--up-card)); }
    .up-link-host span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .up-cta {
        display: inline-flex; align-items: center; gap: 10px; padding: 9px 20px; border-radius: 999px; color: #fff; font-size: 12.5px; font-weight: 600; text-decoration: none; white-space: nowrap;
        background: linear-gradient(135deg, var(--tc), color-mix(in srgb, var(--tc) 68%, #fff)); box-shadow: 0 14px 24px -14px var(--tc); transition: transform .2s, box-shadow .2s, filter .2s;
    }
    .up-cta i { font-size: 11px; transition: transform .2s; }
    .up-cta:hover { color: #fff; text-decoration: none; transform: translateY(-1px); filter: brightness(1.07); box-shadow: 0 18px 28px -14px var(--tc); }
    .up-cta:hover i { transform: translate(2px, -2px); }
    .up-cta:focus-visible { outline: 2px solid var(--up-link); outline-offset: 3px; }

    /* ---------- empty / no-match ---------- */
    .up-empty { text-align: center; padding: 56px 20px; background: var(--up-card); border: 1px dashed var(--up-border); border-radius: 20px; box-shadow: var(--up-shadow); }
    .up-empty[hidden] { display: none; }
    .up-empty-ic { width: 70px; height: 70px; margin: 0 auto 14px; border-radius: 22px; display: flex; align-items: center; justify-content: center; font-size: 26px; color: var(--op-primary); background: color-mix(in srgb, var(--op-primary) 11%, var(--up-card)); }
    .up-empty h4 { margin: 0 0 4px; font-size: 16px; color: var(--up-head); }
    .up-empty p { margin: 0; font-size: 12.5px; color: var(--up-body); }
    .up-empty button { margin-top: 14px; padding: 8px 18px; border: 0; border-radius: 999px; background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2)); color: #fff; font-size: 12px; font-weight: 600; cursor: pointer; box-shadow: 0 12px 22px -12px rgba(63,62,237,.9); }

    /* ---------- lightbox ---------- */
    .img-lightbox {
        display: none; position: fixed; inset: 0; background: rgb(6 9 18 / 72%); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
        z-index: 99999999; margin: 0; justify-content: center; align-items: center; cursor: zoom-out;
    }
    .img-lightbox.open { display: flex; }
    .up-lb-fig { margin: 0; max-width: min(78vw, 1100px); display: flex; flex-direction: column; align-items: center; gap: 12px; cursor: default; }
    .img-lightbox img { max-width: 100%; max-height: 80vh; border-radius: 14px; box-shadow: 0 24px 60px rgba(0,0,0,.6); background: #fff; }
    .up-lb-cap { display: flex; align-items: center; gap: 12px; padding: 7px 16px; border-radius: 999px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18); color: #fff; font-size: 12px; font-weight: 500; max-width: 100%; }
    .up-lb-cap #upLbTitle { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .up-lb-cap #upLbCount { font-family: "JetBrains Mono", monospace; font-weight: 600; color: #cfd2ff; white-space: nowrap; }
    .img-lightbox-close, .img-nav {
        position: absolute; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255,255,255,.22); border-radius: 50%;
        background: rgba(255,255,255,.12); color: #fff; cursor: pointer; line-height: 1; padding: 0; transition: background .2s, transform .2s; user-select: none;
    }
    .img-lightbox-close { top: 22px; right: 28px; width: 46px; height: 46px; font-size: 28px; }
    .img-nav { top: 50%; transform: translateY(-50%); width: 50px; height: 50px; font-size: 20px; }
    .img-nav.prev { left: 24px; }
    .img-nav.next { right: 24px; }
    .img-lightbox-close:hover, .img-nav:hover { background: rgba(255,255,255,.26); }
    .img-nav:hover { transform: translateY(-50%) scale(1.08); }
    .img-lightbox.single .img-nav { display: none; }

    /* ---------- responsive ---------- */
    @media (max-width: 1100px) {
        .up-layout { grid-template-columns: minmax(0, 1fr); }
        .up-aside { position: static; max-height: none; overflow: visible; order: -1; }
        .up-ftypes { flex-direction: row; flex-wrap: wrap; }
        .up-ftype { width: auto; padding: 6px 10px 6px 7px; border-color: var(--up-border); }
        .up-jumps { flex-direction: row; flex-wrap: wrap; }
        .up-jump { border: 1px solid var(--up-border); }
    }
    @media (max-width: 700px) {
        .up-hero { padding: 22px 20px; }
        .up-hero-dot--b { display: none; }
        .up-card-main.has-gallery { grid-template-columns: minmax(0, 1fr); }
        .up-gallery { grid-template-columns: repeat(4, 1fr); grid-auto-rows: 74px; }
        .up-gallery[data-count="1"] { grid-template-columns: 1fr; grid-auto-rows: 150px; }
        .up-timeline { padding-left: 24px; }
        .up-timeline::before { left: 10px; }
        .up-month-hd { margin-left: -24px; }
        .up-dot { left: -25px; width: 16px; height: 16px; top: 22px; border-width: 3px; }
        .img-nav.prev { left: 8px; } .img-nav.next { right: 8px; }
        .up-lb-fig { max-width: 94vw; }
        .up-card-ft { flex-direction: column; align-items: stretch; }
        .up-cta { justify-content: center; }
    }
    @media (prefers-reduced-motion: reduce) {
        .up-anim { opacity: 1; animation: none; }
        .up-hero-dot, .up-hero-ic i, .up-new { animation: none; }
        .up-card, .up-thumb, .up-cta, .up-cta i { transition: none; }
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

    $today = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    // Own addition (display only): label + icon per type, and a single pass over $updates
    // to build month groups, type counts and the hero numbers. Nothing here changes $updates.
    // Groups are built from consecutive rows, so the original order of $updates is never altered.
    $tagMeta = [
        'normal' => ['General', 'fa-circle-info'],
        'minor_update' => ['Minor Update', 'fa-screwdriver-wrench'],
        'feature_release' => ['Feature Release', 'fa-rocket'],
        'platform_enhancement' => ['Platform Enhancement', 'fa-layer-group'],
        'performance_upgrade' => ['Performance Upgrade', 'fa-gauge-high'],
        'critical_fix' => ['Critical Fix', 'fa-triangle-exclamation'],
    ];

    $totalUpdates = count($updates);
    $groups = [];
    $tagCounts = [];
    $recentCount = 0;
    $latestTs = null;
    foreach ($updates as $u) {
        $uTs = strtotime($u->update_date);
        $uMonthKey = date('Y-m', $uTs);
        if (empty($groups) || $groups[count($groups) - 1]['key'] !== $uMonthKey) {
            $groups[] = ['key' => $uMonthKey, 'label' => date('F Y', $uTs), 'items' => []];
        }
        $groups[count($groups) - 1]['items'][] = $u;

        $uTag = isset($tagMeta[$u->color_tag ?? '']) ? $u->color_tag : 'normal';
        $tagCounts[$uTag] = ($tagCounts[$uTag] ?? 0) + 1;

        $uDay = date('Y-m-d', $uTs);
        if ($uDay === $today || $uDay === $yesterday) {
            $recentCount++;
        }
        if ($latestTs === null || $uTs > $latestTs) {
            $latestTs = $uTs;
        }
    }
    $latestLabel = $latestTs === null
        ? '—'
        : (date('Y-m-d', $latestTs) === $today ? 'Today' : (date('Y-m-d', $latestTs) === $yesterday ? 'Yesterday' : date('d M Y', $latestTs)));
@endphp

<div class="content-body up-root" style="min-height: max-content;">
    <div class="up-wrap">

        {{-- ============ HERO ============ --}}
        <div class="up-hero up-anim" style="animation-delay:.02s">
            <div class="up-hero-dot" style="top:20%; left:5%; animation-delay:.2s"></div>
            <div class="up-hero-dot up-hero-dot--b" style="width:8px; height:8px; bottom:18%; left:46%; animation-delay:.7s"></div>
            <div class="up-hero-inner">
                <div class="up-hero-ic"><i class="fa-solid fa-bell"></i></div>
                <div>
                    <h2>Latest Updates</h2>
                    <p>New features, fixes, and improvements — all in one place.</p>
                </div>
            </div>
            <div class="up-hero-stats">
                <div class="up-stat"><b>{{ $totalUpdates }}</b><span>Updates</span></div>
                <div class="up-stat up-stat--hl"><b>{{ $recentCount }}</b><span>New · last 2 days</span></div>
                <div class="up-stat"><b>{{ $latestLabel }}</b><span>Last update</span></div>
            </div>
        </div>

        @if ($totalUpdates === 0)

            <div class="up-empty up-anim" style="animation-delay:.08s">
                <div class="up-empty-ic"><i class="fa-regular fa-bell"></i></div>
                <h4>No updates posted yet.</h4>
                <p>New features, fixes and improvements will show up here as soon as the team publishes them.</p>
            </div>

        @else

        <div class="up-layout">

            {{-- ============ MAIN: month-grouped timeline ============ --}}
            <main class="up-main up-anim" style="animation-delay:.1s">
                <div class="up-resultbar">
                    <span>Showing <b id="upShown">{{ $totalUpdates }}</b> of <b>{{ $totalUpdates }}</b> updates</span>
                    <div class="up-legend">
                        @foreach ($tagMeta as $legendKey => $legendMeta)
                            @if (!empty($tagCounts[$legendKey]))
                                <span style="--tc: {{ $colors[$legendKey] }};"><i></i>{{ $legendMeta[0] }}</span>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="up-timeline" id="upTimeline">

                    @foreach ($groups as $gi => $group)
                        @php
                            $monthUpdates = $group['items'];
                        @endphp
                        <section class="up-month" id="up-m-{{ $gi }}" data-month="{{ $gi }}">
                            <div class="up-month-hd">
                                <span class="up-month-node"><i class="fa-regular fa-calendar"></i></span>
                                <span class="up-month-pill">{{ $group['label'] }}</span>
                                <span class="up-month-count">{{ count($monthUpdates) }} {{ count($monthUpdates) === 1 ? 'update' : 'updates' }}</span>
                                <span class="up-month-line"></span>
                            </div>

                            @foreach ($monthUpdates as $update)
                                @php
                                    $tagColor = $colors[$update->color_tag] ?? '#6c757d';
                                    $images = $update->image ?? [];

                                    $updateTimestamp = strtotime($update->update_date);
                                    $updateDateOnly = date('Y-m-d', $updateTimestamp);

                                    $isToday = $updateDateOnly === $today;
                                    $isYesterday = $updateDateOnly === $yesterday;
                                    $isRecent = $isToday || $isYesterday;

                                    $dateLabel = $isToday
                                        ? 'Today'
                                        : ($isYesterday ? 'Yesterday' : date('d-m-Y', $updateTimestamp));

                                    // display only
                                    $tagKey = isset($tagMeta[$update->color_tag ?? '']) ? $update->color_tag : 'normal';
                                    $tagLabel = $tagMeta[$tagKey][0];
                                    $tagIcon = $tagMeta[$tagKey][1];
                                    $imageCount = count($images);
                                    // optional link set by the admin in the Add Update form (only real web links are shown)
                                    $updateLink = (isset($update->link_url) && preg_match('#^https?://#i', (string) $update->link_url)) ? $update->link_url : null;
                                    $updateLinkHost = $updateLink ? (parse_url($updateLink, PHP_URL_HOST) ?: $updateLink) : null;
                                @endphp

                                <article class="up-card {{ $isRecent ? 'is-new' : '' }}" style="--tc: {{ $tagColor }};" data-tag="{{ $tagKey }}">
                                    <span class="up-dot"></span>

                                    <div class="up-card-hd">
                                        <span class="up-tag"><i class="fa-solid {{ $tagIcon }}"></i>{{ $tagLabel }}</span>
                                        <span class="up-date" title="{{ date('l, d F Y', $updateTimestamp) }}"><i class="fa-regular fa-clock"></i>{{ $dateLabel }}</span>
                                    </div>

                                    <h3 class="up-title">
                                        {{ $update->title }}
                                        @if($isRecent)
                                            <span class="up-new"><i class="fa-solid fa-wand-magic-sparkles"></i>NEW</span>
                                        @endif
                                    </h3>

                                    <div class="up-card-main {{ $imageCount ? 'has-gallery' : '' }}">
                                        <div class="up-content">
                                            <div class="up-body">{!! $update->description !!}</div>
                                            <button type="button" class="up-more" aria-expanded="false" hidden>
                                                <span>Read more</span><i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>

                                        @if($imageCount)
                                            <div class="up-gallery" data-count="{{ min($imageCount, 4) }}" data-title="{{ $update->title }}">
                                                @foreach($images as $i => $img)
                                                    <button type="button" class="up-thumb {{ $i >= 4 ? 'is-extra' : '' }}" data-index="{{ $i }}" aria-label="Preview image {{ $i + 1 }} of {{ $imageCount }}">
                                                        <img src="{{ Storage::disk('s3')->url($img) }}" alt="{{ $update->title }} — screenshot {{ $i + 1 }}" loading="lazy" />
                                                        @if($i === 3 && $imageCount > 4)
                                                            <span class="up-thumb-more">+{{ $imageCount - 4 }}</span>
                                                        @endif
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    @if($updateLink)
                                        <div class="up-card-ft">
                                            <span class="up-link-host"><i class="fa-solid fa-link"></i><span>{{ $updateLinkHost }}</span></span>
                                            <a class="up-cta" href="{{ $updateLink }}" target="_blank" rel="noopener noreferrer" aria-label="Click here to open the page for: {{ $update->title }}">
                                                <span>Click Here</span><i class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </section>
                    @endforeach

                    <div class="up-empty" id="upNoMatch" hidden>
                        <div class="up-empty-ic"><i class="fa-solid fa-magnifying-glass"></i></div>
                        <h4>No updates match your filters</h4>
                        <p>Try a different keyword or switch the update type.</p>
                        <button type="button" id="upReset">Clear filters</button>
                    </div>
                </div>
            </main>

            {{-- ============ ASIDE: search, type filter, jump to month ============ --}}
            <aside class="up-aside up-anim" style="animation-delay:.16s">
                <div class="up-panel">
                    <h5 class="up-panel-hd"><i class="fa-solid fa-magnifying-glass"></i>Find an update</h5>
                    <div class="up-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="upSearch" placeholder="Search title or details..." autocomplete="off">
                        <button type="button" class="up-search-clear" id="upSearchClear" aria-label="Clear search"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                </div>

                <div class="up-panel">
                    <h5 class="up-panel-hd"><i class="fa-solid fa-filter"></i>Update type</h5>
                    <div class="up-ftypes">
                        <button type="button" class="up-ftype is-active" data-filter="all" aria-pressed="true">
                            <span class="ico"><i class="fa-solid fa-bars-staggered"></i></span>
                            <span class="lbl">All updates</span>
                            <span class="cnt">{{ $totalUpdates }}</span>
                        </button>
                        @foreach ($tagMeta as $filterKey => $filterMeta)
                            @if (!empty($tagCounts[$filterKey]))
                                <button type="button" class="up-ftype" data-filter="{{ $filterKey }}" aria-pressed="false" style="--tc: {{ $colors[$filterKey] }};">
                                    <span class="ico"><i class="fa-solid {{ $filterMeta[1] }}"></i></span>
                                    <span class="lbl">{{ $filterMeta[0] }}</span>
                                    <span class="cnt">{{ $tagCounts[$filterKey] }}</span>
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="up-panel">
                    <h5 class="up-panel-hd"><i class="fa-regular fa-calendar"></i>Jump to</h5>
                    <div class="up-jumps">
                        @foreach ($groups as $gj => $jumpGroup)
                            <a class="up-jump" href="#up-m-{{ $gj }}" data-month="{{ $gj }}">
                                <span>{{ $jumpGroup['label'] }}</span><em>{{ count($jumpGroup['items']) }}</em>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

        </div>

        @endif

    </div>

    <div id="imgLightbox" class="img-lightbox" role="dialog" aria-modal="true" aria-label="Image preview">
        <button type="button" class="img-lightbox-close" aria-label="Close preview">&times;</button>

        <button type="button" class="img-nav prev" aria-label="Previous image">&#10094;</button>
        <button type="button" class="img-nav next" aria-label="Next image">&#10095;</button>

        <figure class="up-lb-fig">
            <img id="imgLightboxPic" src="" alt="Preview" />
            <figcaption class="up-lb-cap"><span id="upLbTitle"></span><span id="upLbCount"></span></figcaption>
        </figure>
    </div>
</div>

<script>
(function ()
{
    var root = document.querySelector('.up-root');
    if (!root)
    {
        return;
    }

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Image lightbox (same behaviour as before, no jQuery needed) ---------- */
    var lightbox = document.getElementById('imgLightbox');
    var lbPic = document.getElementById('imgLightboxPic');
    var lbTitle = document.getElementById('upLbTitle');
    var lbCount = document.getElementById('upLbCount');
    var images = [];
    var currentIndex = 0;
    var lastFocus = null;

    function showImage()
    {
        lbPic.setAttribute('src', images[currentIndex]);
        lbCount.textContent = images.length > 1 ? (currentIndex + 1) + ' / ' + images.length : '';
    }

    function step(delta)
    {
        if (images.length < 2)
        {
            return;
        }
        currentIndex = (currentIndex + delta + images.length) % images.length;
        showImage();
    }

    function closeLightbox()
    {
        lightbox.classList.remove('open');
        if (lastFocus && lastFocus.focus)
        {
            lastFocus.focus();
        }
    }

    root.addEventListener('click', function (e)
    {
        var thumb = e.target.closest('.up-thumb');
        if (!thumb)
        {
            return;
        }

        var gallery = thumb.closest('.up-gallery');
        images = Array.prototype.map.call(gallery.querySelectorAll('img'), function (img)
        {
            return img.getAttribute('src');
        });
        currentIndex = parseInt(thumb.getAttribute('data-index'), 10) || 0;

        lbTitle.textContent = gallery.getAttribute('data-title') || '';
        lightbox.classList.toggle('single', images.length < 2);
        showImage();

        lastFocus = thumb;
        lightbox.classList.add('open');
        lightbox.querySelector('.img-lightbox-close').focus();
    });

    lightbox.querySelector('.next').addEventListener('click', function (e)
    {
        e.stopPropagation();
        step(1);
    });

    lightbox.querySelector('.prev').addEventListener('click', function (e)
    {
        e.stopPropagation();
        step(-1);
    });

    lightbox.addEventListener('click', closeLightbox);
    lightbox.querySelector('.img-lightbox-close').addEventListener('click', closeLightbox);

    lbPic.addEventListener('click', function (e)
    {
        e.stopPropagation();
    });

    document.addEventListener('keydown', function (e)
    {
        if (!lightbox.classList.contains('open'))
        {
            return;
        }

        if (e.key === 'ArrowRight')
        {
            step(1);
        }
        else if (e.key === 'ArrowLeft')
        {
            step(-1);
        }
        else if (e.key === 'Escape')
        {
            closeLightbox();
        }
    });

    /* ---------- Search + type filter + month jump ---------- */
    var cards = Array.prototype.slice.call(root.querySelectorAll('.up-card'));
    var months = Array.prototype.slice.call(root.querySelectorAll('.up-month'));
    var typeButtons = Array.prototype.slice.call(root.querySelectorAll('.up-ftype'));
    var jumpLinks = Array.prototype.slice.call(root.querySelectorAll('.up-jump'));
    var searchInput = document.getElementById('upSearch');
    var searchClear = document.getElementById('upSearchClear');
    var shownEl = document.getElementById('upShown');
    var noMatch = document.getElementById('upNoMatch');
    var resetBtn = document.getElementById('upReset');
    var state = { tag: 'all', q: '' };

    cards.forEach(function (card)
    {
        var copy = card.cloneNode(true);
        Array.prototype.forEach.call(copy.querySelectorAll('.up-card-ft'), function (n) { n.remove(); });
        card._text = copy.textContent.toLowerCase();
    });

    function applyFilters()
    {
        var total = 0;

        cards.forEach(function (card)
        {
            var okTag = state.tag === 'all' || card.getAttribute('data-tag') === state.tag;
            var okText = state.q === '' || card._text.indexOf(state.q) !== -1;
            var show = okTag && okText;
            card.classList.toggle('is-hidden', !show);
            if (show)
            {
                total++;
            }
        });

        months.forEach(function (month)
        {
            var visible = month.querySelectorAll('.up-card:not(.is-hidden)').length;
            month.classList.toggle('is-hidden', visible === 0);

            var countEl = month.querySelector('.up-month-count');
            if (countEl)
            {
                countEl.textContent = visible + (visible === 1 ? ' update' : ' updates');
            }

            var link = root.querySelector('.up-jump[data-month="' + month.getAttribute('data-month') + '"]');
            if (link)
            {
                link.classList.toggle('is-empty', visible === 0);
                link.querySelector('em').textContent = visible;
            }
        });

        if (shownEl)
        {
            shownEl.textContent = total;
        }
        if (noMatch)
        {
            noMatch.hidden = total !== 0;
        }
        if (searchClear)
        {
            searchClear.classList.toggle('is-on', state.q !== '');
        }

        measureBodies();
    }

    typeButtons.forEach(function (btn)
    {
        btn.addEventListener('click', function ()
        {
            state.tag = btn.getAttribute('data-filter');
            typeButtons.forEach(function (b)
            {
                var active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            applyFilters();
        });
    });

    if (searchInput)
    {
        searchInput.addEventListener('input', function ()
        {
            state.q = searchInput.value.trim().toLowerCase();
            applyFilters();
        });
    }

    if (searchClear)
    {
        searchClear.addEventListener('click', function ()
        {
            searchInput.value = '';
            state.q = '';
            applyFilters();
            searchInput.focus();
        });
    }

    if (resetBtn)
    {
        resetBtn.addEventListener('click', function ()
        {
            state.tag = 'all';
            state.q = '';
            if (searchInput)
            {
                searchInput.value = '';
            }
            typeButtons.forEach(function (b)
            {
                var active = b.getAttribute('data-filter') === 'all';
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            applyFilters();
        });
    }

    jumpLinks.forEach(function (link)
    {
        link.addEventListener('click', function (e)
        {
            var target = document.getElementById(link.getAttribute('href').slice(1));
            if (!target)
            {
                return;
            }
            e.preventDefault();
            target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        });
    });

    /* ---------- Collapse long descriptions ("Read more") ---------- */
    var CLAMP_HEIGHT = 150;

    function measureBodies()
    {
        cards.forEach(function (card)
        {
            if (card.classList.contains('is-hidden'))
            {
                return;
            }

            var body = card.querySelector('.up-body');
            var btn = card.querySelector('.up-more');
            if (!body || !btn || btn.getAttribute('aria-expanded') === 'true')
            {
                return;
            }

            body.classList.remove('is-clamped');
            if (body.scrollHeight > CLAMP_HEIGHT + 40)
            {
                body.classList.add('is-clamped');
                btn.hidden = false;
            }
            else
            {
                btn.hidden = true;
            }
        });
    }

    root.addEventListener('click', function (e)
    {
        var btn = e.target.closest('.up-more');
        if (!btn)
        {
            return;
        }

        var body = btn.closest('.up-content').querySelector('.up-body');
        var open = btn.getAttribute('aria-expanded') === 'true';

        body.classList.toggle('is-clamped', open);
        btn.setAttribute('aria-expanded', open ? 'false' : 'true');
        btn.querySelector('span').textContent = open ? 'Read more' : 'Show less';
    });

    var resizeTimer = null;
    window.addEventListener('resize', function ()
    {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(measureBodies, 150);
    });
    window.addEventListener('load', measureBodies);
    measureBodies();
})();
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- carried over from the old list page; delete this block if you don't need the toast here --}}
@if (session('success'))

<script>

document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        toast: true,
        position: 'bottom-end',
        icon: 'success',
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
});

</script>

@endif

@endsection