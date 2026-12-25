{{-- ============================================================
     NEW UPDATE POPUP  —  op- design system (light + dark)
     Script at the bottom is the original one (unchanged)
     Dark mode follows html[data-theme="dark"] / [data-theme-version="dark"] (same as the rest of the portal)
============================================================ --}}

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@500;600&display=swap">

<style>
    /* ---------- tokens (light) ---------- */
    .lp-overlay {
        --op-primary: #3F3EED;
        --op-primary-2: #6b6bff;
        --lp-card: #ffffff;
        --lp-card-2: #f6f7fd;
        --lp-head: #1c1f2e;
        --lp-text: #2b2e3f;
        --lp-body: #6a7180;
        --lp-border: #ecedf6;
        --lp-link: #3F3EED;
        --lp-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 16px 34px -26px rgba(20, 25, 50, .4);
        --lp-modal-shadow: 0 50px 100px -34px rgba(15, 18, 70, .65), 0 2px 8px rgba(15, 18, 60, .14);
        /* per-popup accent (hero gradient) */
        --lp-a: #3F3EED;
        --lp-b: #6b6bff;
        --lp-deep: #2b2ad6;
        --lp-w: 980px;
    }

    html[data-theme="dark"] .lp-overlay,
    [data-theme-version="dark"] .lp-overlay {
        --lp-card: #151A24;
        --lp-card-2: #1b2230;
        --lp-head: #e8edf7;
        --lp-text: #e8edf7;
        --lp-body: #9aa6bb;
        --lp-border: #262c3c;
        --lp-link: #9a9aff;
        --lp-shadow: 0 1px 2px rgba(0, 0, 0, .3), 0 16px 34px -26px rgba(0, 0, 0, .85);
        --lp-modal-shadow: 0 50px 100px -30px rgba(0, 0, 0, .95), 0 0 0 1px rgba(255, 255, 255, .05);
    }

    /* ---------- overlay + modal shell ---------- */
    .lp-overlay {
        position: fixed;
        inset: 0;
        z-index: 99999999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        margin: 0;
        text-align: left;
        line-height: 1.5;
        color: var(--lp-text);
        background: rgba(12, 16, 36, .58);
        -webkit-backdrop-filter: blur(7px);
        backdrop-filter: blur(7px);
        font-family: "Poppins", sans-serif;
        animation: lpFade .25s ease;
    }

    html[data-theme="dark"] .lp-overlay,
    [data-theme-version="dark"] .lp-overlay {
        background: rgba(3, 5, 14, .7);
    }

    .lp-overlay *,
    .lp-overlay *::before,
    .lp-overlay *::after {
        box-sizing: border-box;
    }

    .lp-overlay p,
    .lp-overlay span,
    .lp-overlay a,
    .lp-overlay button,
    .lp-overlay li,
    .lp-overlay td,
    .lp-overlay th,
    .lp-overlay em,
    .lp-overlay small {
        font-family: "Poppins", sans-serif;
    }

    .lp-overlay h3,
    .lp-overlay h4,
    .lp-overlay b,
    .lp-overlay strong {
        font-family: "Space Grotesk", sans-serif;
        letter-spacing: -.2px;
    }

    .lp-modal {
        position: relative;
        display: flex;
        flex-direction: column;
        width: min(var(--lp-w), 100%);
        max-height: min(700px, calc(100vh - 36px));
        max-height: min(700px, calc(100dvh - 36px));
        background: var(--lp-card);
        border: 1px solid var(--lp-border);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--lp-modal-shadow);
        animation: lpPop .45s cubic-bezier(.2, .8, .25, 1);
    }

    @keyframes lpFade {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes lpPop {
        from {
            opacity: 0;
            transform: translateY(24px) scale(.94);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes lpRise {
        from {
            opacity: 0;
            transform: translateY(14px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes lpFloat {

        0%,
        100% {
            transform: translateY(0) rotate(0);
        }

        50% {
            transform: translateY(-4px) rotate(-6deg);
        }
    }

    @keyframes lpShimmer {
        0% {
            background-position: -120% 0;
        }

        100% {
            background-position: 220% 0;
        }
    }

    @keyframes lpPulse {
        0% {
            box-shadow: 0 0 0 0 rgba(255, 255, 255, .6);
        }

        100% {
            box-shadow: 0 0 0 10px rgba(255, 255, 255, 0);
        }
    }

    /* ---------- hero ---------- */
    .lp-hero {
        position: relative;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 22px 22px 22px 26px;
        overflow: hidden;
        background: radial-gradient(90% 200% at 100% 0%, var(--lp-b) 0%, transparent 60%), linear-gradient(115deg, var(--lp-deep) 0%, var(--lp-a) 64%, var(--lp-b) 130%);
    }

    .lp-hero::before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        left: -70px;
        bottom: -150px;
        border-radius: 50%;
        pointer-events: none;
        background: radial-gradient(circle, rgba(255, 255, 255, .3), transparent 68%);
    }

    .lp-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background-image: radial-gradient(rgba(255, 255, 255, .12) 1px, transparent 1px);
        background-size: 16px 16px;
        opacity: .6;
        mix-blend-mode: overlay;
    }

    .lp-hero>* {
        position: relative;
        z-index: 1;
    }

    .lp-hero-ic {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        color: #fff;
        background: rgba(255, 255, 255, .18);
        border: 1.5px solid rgba(255, 255, 255, .42);
        box-shadow: 0 16px 28px -14px rgba(0, 0, 0, .55);
    }

    .lp-hero-ic i {
        animation: lpFloat 3.6s ease-in-out infinite;
    }

    .lp-hero-txt {
        min-width: 0;
        flex: 1;
    }

    .lp-eyebrow {
        display: block;
        margin: 0 0 3px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .9px;
        text-transform: uppercase;
        color: rgba(255, 255, 255, .82);
    }

    .lp-overlay .lp-hero h3 {
        width: auto;
        margin: 0;
        padding: 0;
        color: #fff;
        font: 700 22px/1.2 "Space Grotesk", sans-serif;
        letter-spacing: -.3px;
    }

    .lp-sub {
        margin: 4px 0 0;
        font-size: 12.5px;
        color: rgba(255, 255, 255, .9);
    }

    .lp-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
    }

    .lp-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 500;
        color: #fff;
        background: rgba(255, 255, 255, .16);
        border: 1px solid rgba(255, 255, 255, .3);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
    }

    .lp-chip i {
        font-size: 10.5px;
        opacity: .9;
    }

    .lp-chip b {
        font-family: "JetBrains Mono", monospace;
        font-weight: 600;
        letter-spacing: -.3px;
    }

    .lp-chip--hl {
        background: #fff;
        border-color: #fff;
        color: #5a5a73;
        box-shadow: 0 12px 22px -12px rgba(0, 0, 0, .55);
    }

    .lp-chip--hl i,
    .lp-chip--hl b {
        color: var(--lp-a);
    }

    .lp-overlay .lp-close {
        flex-shrink: 0;
        align-self: flex-start;
        width: 38px;
        height: 38px;
        padding: 0;
        margin: 0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: static;
        font-size: 16px;
        line-height: 1;
        color: #fff;
        cursor: pointer;
        background: rgba(255, 255, 255, .16);
        border: 1px solid rgba(255, 255, 255, .42);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
        transition: transform .25s, background .2s;
    }

    .lp-overlay .lp-close:hover {
        background: rgba(255, 255, 255, .32);
        transform: rotate(90deg);
    }

    .lp-overlay .lp-close:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
    }

    /* ---------- scroll body ---------- */
    .lp-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        padding: 20px 24px 26px;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: color-mix(in srgb, var(--lp-body) 45%, transparent) transparent;
    }

    .lp-body::-webkit-scrollbar {
        width: 8px;
    }

    .lp-body::-webkit-scrollbar-track {
        background: transparent;
    }

    .lp-body::-webkit-scrollbar-thumb {
        background: color-mix(in srgb, var(--lp-body) 35%, transparent);
        border-radius: 10px;
    }

    .lp-body::-webkit-scrollbar-thumb:hover {
        background: color-mix(in srgb, var(--lp-body) 60%, transparent);
    }

    .lp-body>*:last-child {
        margin-bottom: 0;
    }

    /* ---------- update cards ---------- */
    .lp-card {
        --tc-t: var(--tc);
    }

    html[data-theme="dark"] .lp-card,
    [data-theme-version="dark"] .lp-card {
        --tc-t: color-mix(in srgb, var(--tc) 55%, #fff);
    }

    .lp-card {
        position: relative;
        margin: 0 0 14px;
        padding: 16px 20px 16px 24px;
        background: var(--lp-card);
        border: 1px solid var(--lp-border);
        border-radius: 18px;
        box-shadow: var(--lp-shadow);
        transition: box-shadow .2s, border-color .2s;
        animation: lpRise .5s cubic-bezier(.2, .7, .3, 1) both;
        animation-delay: calc(var(--i, 0) * 70ms + 160ms);
    }

    .lp-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 14px;
        bottom: 14px;
        width: 5px;
        border-radius: 0 6px 6px 0;
        background: linear-gradient(to bottom, var(--tc), color-mix(in srgb, var(--tc) 55%, #fff));
    }

    .lp-card:hover {
        border-color: color-mix(in srgb, var(--tc) 35%, var(--lp-border));
    }

    .lp-card.is-new {
        box-shadow: 0 0 0 1px color-mix(in srgb, var(--tc) 30%, transparent), 0 20px 40px -28px color-mix(in srgb, var(--tc) 75%, transparent);
    }

    .lp-card-hd {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .lp-tag {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .2px;
        color: var(--tc-t);
        background: color-mix(in srgb, var(--tc) 12%, var(--lp-card));
        border: 1px solid color-mix(in srgb, var(--tc) 30%, transparent);
    }

    .lp-new {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .6px;
        color: #fff;
        background: linear-gradient(110deg, #ff7a18 0%, #ff4c61 45%, #ff7a18 100%);
        background-size: 220% 100%;
        animation: lpShimmer 2.8s linear infinite;
        box-shadow: 0 8px 16px -8px rgba(255, 76, 97, .9);
    }

    .lp-new i {
        font-size: 9px;
    }

    .lp-date {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 13px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        color: #fff;
        background: var(--tc);
    }

    .lp-date i {
        font-size: 10.5px;
    }

    .lp-overlay .lp-title {
        width: auto;
        margin: 0 0 7px;
        padding: 0;
        border: 0;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.32;
        color: var(--lp-head);
    }

    .lp-card-main {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 18px;
        align-items: start;
    }

    .lp-card-main.has-shots {
        grid-template-columns: minmax(0, 1fr) 232px;
    }

    /* description (Quill HTML) */
    .lp-desc {
        font-size: 13.5px;
        line-height: 1.7;
        color: var(--lp-text);
        overflow-wrap: anywhere;
    }

    .lp-desc:empty {
        display: none;
    }

    .lp-desc>*:first-child {
        margin-top: 0;
    }

    .lp-desc>*:last-child {
        margin-bottom: 0;
    }

    .lp-desc p {
        margin: 0 0 8px;
        padding: 0;
        font-size: 13.5px;
        font-weight: 400;
        color: var(--lp-text);
    }

    .lp-desc h1,
    .lp-desc h2,
    .lp-desc h3,
    .lp-desc h4 {
        width: auto;
        margin: 12px 0 6px;
        padding: 0;
        border: 0;
        font-size: 15px;
        color: var(--lp-head);
    }

    .lp-desc strong,
    .lp-desc b {
        color: var(--lp-head);
    }

    .lp-desc a {
        color: var(--lp-link);
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .lp-desc ol,
    .lp-desc ul {
        margin: 4px 0 10px;
        padding-left: 22px;
    }

    .lp-desc li {
        margin: 0 0 5px;
        padding-left: 2px;
    }

    .lp-desc li[data-list="ordered"] {
        list-style-type: decimal;
    }

    .lp-desc li[data-list="bullet"] {
        list-style-type: disc;
    }

    .lp-desc li::marker {
        color: var(--tc-t);
        font-weight: 700;
    }

    .lp-desc blockquote {
        margin: 8px 0 10px;
        padding: 8px 14px;
        border-left: 3px solid var(--tc);
        background: var(--lp-card-2);
        border-radius: 0 10px 10px 0;
        color: var(--lp-text);
    }

    .lp-desc pre,
    .lp-desc code {
        font-family: "JetBrains Mono", monospace;
        font-size: 12px;
    }

    .lp-desc pre {
        margin: 8px 0 10px;
        padding: 11px 14px;
        border-radius: 12px;
        background: #11151f;
        color: #e6e9f5;
        overflow-x: auto;
    }

    .lp-desc code {
        padding: 1px 6px;
        border-radius: 6px;
        background: var(--lp-card-2);
        border: 1px solid var(--lp-border);
    }

    .lp-desc pre code {
        padding: 0;
        border: 0;
        background: transparent;
    }

    .lp-desc img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .lp-desc .ql-align-center {
        text-align: center;
    }

    .lp-desc .ql-align-right {
        text-align: right;
    }

    .lp-desc .ql-align-justify {
        text-align: justify;
    }

    .lp-desc .ql-indent-1 {
        padding-left: 3em;
    }

    .lp-desc .ql-indent-2 {
        padding-left: 6em;
    }

    .lp-desc .ql-size-small {
        font-size: .8em;
    }

    .lp-desc .ql-size-large {
        font-size: 1.25em;
    }

    .lp-desc .ql-size-huge {
        font-size: 1.6em;
    }

    /* screenshots (.table-img-container / .table-img are the hooks used by the lightbox script) */
    .lp-shots {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        align-content: start;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .lp-shots--n1 {
        grid-template-columns: minmax(0, 1fr);
    }

    .lp-shots--n3 .lp-shot:first-child {
        grid-column: 1 / -1;
    }

    .lp-shot {
        position: relative;
        display: block;
        overflow: hidden;
        border-radius: 13px;
        line-height: 0;
        background: var(--lp-card-2);
        border: 1px solid var(--lp-border);
        box-shadow: 0 10px 18px -12px rgba(20, 25, 50, .6);
    }

    .lp-shot .table-img {
        position: static;
        display: block;
        width: 100%;
        height: auto;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        margin: 0;
        padding: 0;
        transform: none;
        cursor: zoom-in;
        transition: transform .3s cubic-bezier(.2, .7, .3, 1), filter .2s;
    }

    .lp-shot:hover .table-img {
        transform: scale(1.06);
        filter: brightness(.82);
    }

    .lp-shot-zoom {
        position: absolute;
        right: 7px;
        bottom: 7px;
        width: 26px;
        height: 26px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        line-height: 1;
        color: #fff;
        background: rgba(13, 17, 30, .62);
        -webkit-backdrop-filter: blur(4px);
        backdrop-filter: blur(4px);
        opacity: 0;
        transform: translateY(4px);
        transition: opacity .2s, transform .2s;
        pointer-events: none;
    }

    .lp-shot:hover .lp-shot-zoom {
        opacity: 1;
        transform: none;
    }

    /* "Click Here" link (only when the update has a link) */
    .lp-card-ft {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed var(--lp-border);
    }

    .lp-link-host {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        max-width: 100%;
        font-size: 12px;
        font-weight: 500;
        color: var(--lp-body);
    }

    .lp-link-host i {
        width: 26px;
        height: 26px;
        flex-shrink: 0;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        color: var(--tc-t);
        background: color-mix(in srgb, var(--tc) 12%, var(--lp-card));
    }

    .lp-link-host span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .lp-overlay .lp-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 9px 20px;
        border-radius: 999px;
        color: #fff;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        background: linear-gradient(135deg, var(--tc), color-mix(in srgb, var(--tc) 68%, #fff));
        box-shadow: 0 14px 24px -14px var(--tc);
        transition: transform .2s, box-shadow .2s, filter .2s;
    }

    .lp-cta i {
        font-size: 11px;
        transition: transform .2s;
    }

    .lp-overlay .lp-cta:hover {
        color: #fff;
        text-decoration: none;
        transform: translateY(-1px);
        filter: brightness(1.07);
        box-shadow: 0 18px 28px -14px var(--tc);
    }

    .lp-cta:hover i {
        transform: translate(2px, -2px);
    }

    .lp-overlay .lp-cta:focus-visible {
        outline: 2px solid var(--lp-link);
        outline-offset: 3px;
    }

    /* ---------- empty states ---------- */
    .lp-empty {
        text-align: center;
        padding: 38px 20px;
        background: var(--lp-card);
        border: 1px dashed var(--lp-border);
        border-radius: 18px;
    }

    .lp-empty-ic {
        width: 62px;
        height: 62px;
        margin: 0 auto 12px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--lp-a);
        background: color-mix(in srgb, var(--lp-a) 12%, var(--lp-card));
    }

    .lp-empty p {
        margin: 0;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--lp-body);
    }

    /* ---------- image lightbox (update screenshots) ---------- */
    .lp-overlay .img-lightbox {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 999999999;
        margin: 0;
        justify-content: center;
        align-items: center;
        cursor: zoom-out;
        background: rgba(6, 9, 22, .86);
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
    }

    .lp-overlay .img-lightbox.open {
        display: flex;
        animation: lpFade .2s ease;
    }

    .lp-overlay .img-lightbox img {
        max-width: min(86vw, 1100px);
        max-height: 86vh;
        width: auto;
        height: auto;
        border-radius: 16px;
        cursor: default;
        border: 1px solid rgba(255, 255, 255, .16);
        box-shadow: 0 40px 90px -20px rgba(0, 0, 0, .8);
    }

    .lp-overlay .img-lightbox-close,
    .lp-overlay .img-nav {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        cursor: pointer;
        user-select: none;
        line-height: 1;
        padding: 0;
        background: rgba(255, 255, 255, .13);
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 50%;
        transition: background .2s, transform .2s;
    }

    .lp-overlay .img-lightbox-close {
        top: 20px;
        right: 24px;
        width: 46px;
        height: 46px;
        font-size: 26px;
    }

    .lp-overlay .img-nav {
        top: 50%;
        width: 50px;
        height: 50px;
        font-size: 18px;
        transform: translateY(-50%);
    }

    .lp-overlay .img-nav.prev {
        left: 22px;
    }

    .lp-overlay .img-nav.next {
        right: 22px;
    }

    .lp-overlay .img-lightbox-close:hover,
    .lp-overlay .img-nav:hover {
        background: rgba(255, 255, 255, .28);
    }

    .lp-overlay .img-lightbox-close:hover {
        transform: rotate(90deg);
    }

    .lp-overlay .img-nav:hover {
        transform: translateY(-50%) scale(1.08);
    }

    /* ---------- responsive ---------- */
    @media (max-width: 860px) {
        .lp-card-main.has-shots {
            grid-template-columns: minmax(0, 1fr);
        }

        .lp-shots {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .lp-shots--n1 {
            grid-template-columns: minmax(0, 320px);
        }

        .lp-shots--n2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .lp-shots--n3 .lp-shot:first-child {
            grid-column: auto;
        }
    }

    @media (max-width: 640px) {
        .lp-overlay {
            padding: 10px;
        }

        .lp-modal {
            border-radius: 20px;
            max-height: calc(100vh - 20px);
            max-height: calc(100dvh - 20px);
        }

        .lp-hero {
            gap: 12px;
            padding: 16px 14px 16px 16px;
        }

        .lp-hero-ic {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            font-size: 18px;
        }

        .lp-overlay .lp-hero h3 {
            font-size: 18px;
        }

        .lp-sub {
            font-size: 12px;
        }

        .lp-overlay .lp-close {
            width: 34px;
            height: 34px;
            font-size: 14px;
        }

        .lp-body {
            padding: 14px 14px 20px;
        }

        .lp-card {
            padding: 14px 14px 14px 18px;
        }

        .lp-card-ft {
            flex-direction: column;
            align-items: stretch;
        }

        .lp-overlay .lp-cta {
            justify-content: center;
        }

        .lp-overlay .img-nav {
            width: 42px;
            height: 42px;
        }

        .lp-overlay .img-nav.prev {
            left: 10px;
        }

        .lp-overlay .img-nav.next {
            right: 10px;
        }

        .lp-overlay .img-lightbox-close {
            top: 12px;
            right: 12px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .lp-overlay,
        .lp-modal,
        .lp-card,
        .lp-new,
        .lp-hero-ic i,
        .lp-overlay .img-lightbox.open {
            animation: none !important;
        }

        .lp-shot .table-img,
        .lp-overlay .lp-cta,
        .lp-overlay .lp-close,
        .lp-shot-zoom {
            transition: none;
        }
    }
</style>

{{-- =================== UPDATE POPUP =================== --}}
<div id="updatePopup" class="update-popup lp-overlay">
    @php
        $updateColors = [
            'normal' => '#6c757d',
            'minor_update' => '#855050',
            'feature_release' => '#934b16',
            'platform_enhancement' => '#476d55',
            'performance_upgrade' => '#17607d',
            'critical_fix' => '#dc3545',
        ];
        // display-only: label + icon for the category chip (colours above are the existing ones)
        $updateTagMeta = [
            'normal' => ['General', 'fa-circle-info'],
            'minor_update' => ['Minor Update', 'fa-screwdriver-wrench'],
            'feature_release' => ['Feature Release', 'fa-rocket'],
            'platform_enhancement' => ['Platform Enhancement', 'fa-layer-group'],
            'performance_upgrade' => ['Performance Upgrade', 'fa-gauge-high'],
            'critical_fix' => ['Critical Fix', 'fa-triangle-exclamation'],
        ];
        $todayDate = date('Y-m-d');
        $yesterdayDate = date('Y-m-d', strtotime('-1 day'));

        // display-only: counts for the header chips
        $updatesList = $updates ?? [];
        $updatesTotal = is_countable($updatesList) ? count($updatesList) : 0;
        $updatesRecent = 0;
        foreach (is_iterable($updatesList) ? $updatesList : [] as $__u) {
            $__d = date('Y-m-d', strtotime($__u->update_date));
            if ($__d === $todayDate || $__d === $yesterdayDate) {
                $updatesRecent++;
            }
        }
    @endphp

    <div class="lp-modal" role="dialog" aria-modal="true" aria-labelledby="lpUpdTitle">
        <div class="lp-hero">
            <div class="lp-hero-ic" aria-hidden="true"><i class="fa-solid fa-rocket"></i></div>
            <div class="lp-hero-txt" style="display: flex;  align-items: end;  justify-content: space-between;">
                <div style="width: 70%;">
                    <span class="lp-eyebrow">What's new</span>
                    <h3 id="lpUpdTitle">New Update Available</h3>
                    <p class="lp-sub">Latest improvements and fixes shipped by the development team.</p>
                </div>
                <div style="width: 30%;  display: flex;  align-items: end;  justify-content: end;">
                    @if ($updatesTotal > 0)
                        <div class="lp-hero-meta">
                            <span class="lp-chip"><i class="fa-solid fa-layer-group"></i><b>{{ $updatesTotal }}</b>
                                {{ $updatesTotal === 1 ? 'update' : 'updates' }}</span>
                            @if ($updatesRecent > 0)
                                <span class="lp-chip lp-chip--hl"><i
                                        class="fa-solid fa-bolt"></i><b>{{ $updatesRecent }}</b> new</span>
                            @endif
                        </div>
                    @endif
                </div>

            </div>
            <button type="button" class="close-btn lp-close" aria-label="Close"><i
                    class="fa-solid fa-xmark"></i></button>
        </div>

        <div class="lp-body">
            @forelse($updates ?? [] as $update)
                @php
                    $tagColor = $updateColors[$update->color_tag] ?? '#1f2745';
                    $images = is_array($update->image) ? $update->image : json_decode($update->image, true) ?? [];

                    $updateTimestamp = strtotime($update->update_date);
                    $updateDateOnly = date('Y-m-d', $updateTimestamp);

                    $isToday = $updateDateOnly === $todayDate;
                    $isYesterday = $updateDateOnly === $yesterdayDate;
                    $isRecent = $isToday || $isYesterday;

                    $dateLabel = $isToday ? 'Today' : ($isYesterday ? 'Yesterday' : date('d-m-Y', $updateTimestamp));

                    // display-only additions
                    $tagInfo = $updateTagMeta[$update->color_tag] ?? $updateTagMeta['normal'];
                    // $updateLink =
                    //     isset($update->link_url) && preg_match('#^https?://#i', (string) $update->link_url)
                    //         ? $update->link_url
                    //         : null;

                    $rawLink = trim((string) ($update->link_url ?? ''));
                    $updateLink =
                        $rawLink === '' ? null : (preg_match('#^https?://#i', $rawLink) ? $rawLink : url($rawLink));
                    $updateLinkHost = $updateLink ? (parse_url($updateLink, PHP_URL_HOST) ?: $updateLink) : null;
                @endphp

                <article class="lp-card {{ $isRecent ? 'is-new' : '' }}"
                    style="--tc: {{ $tagColor }}; --i: {{ min($loop->index, 8) }};">
                    <div class="lp-card-hd">
                        <span class="lp-tag"><i class="fa-solid {{ $tagInfo[1] }}"></i>{{ $tagInfo[0] }}</span>
                        @if ($isRecent)
                            <span class="lp-new"><i class="fa-solid fa-bolt"></i>NEW</span>
                        @endif
                        <span class="lp-date"><i class="fa-solid fa-calendar"></i> {{ $dateLabel }}</span>
                    </div>

                    <div class="lp-card-main {{ count($images) ? 'has-shots' : '' }}">
                        <div class="lp-card-copy">
                            <h4 class="lp-title">{{ $update->title }}</h4>
                            <div class="lp-desc">{!! $update->description !!}</div>
                        </div>

                        @if (count($images))
                            <div class="table-img-container lp-shots lp-shots--n{{ min(count($images), 4) }}">
                                @foreach ($images as $i => $img)
                                    <span class="lp-shot">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('s3')->url($img) }}"
                                            class="table-img" alt="Screenshot" />
                                        <i class="fa-solid fa-magnifying-glass-plus lp-shot-zoom"
                                            aria-hidden="true"></i>
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if ($updateLink)
                        <div class="lp-card-ft">
                            <span class="lp-link-host"><i
                                    class="fa-solid fa-link"></i><span>{{ $updateLinkHost }}</span></span>
                            <a class="lp-cta" href="{{ $updateLink }}"
                                aria-label="Click here to open the page for: {{ $update->title }}">
                                <span>Click Here</span><i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        </div>
                    @endif
                </article>
            @empty
                <div class="lp-empty">
                    <div class="lp-empty-ic"><i class="fa-solid fa-box-open"></i></div>
                    <p>No updates posted yet.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Lightbox --}}
    <div id="imgLightbox" class="img-lightbox">
        <span class="img-lightbox-close">&times;</span>
        <span class="img-nav prev">&#10094;</span>
        <span class="img-nav next">&#10095;</span>
        <img id="imgLightboxPic" src="" alt="Preview" />
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const popup = document.getElementById("updatePopup");
        if (!popup) {
            console.error("Popup element #updatePopup was not found in the DOM.");
            return;
        }

        function openModal() {
            popup.style.display = "flex";
            document.body.style.overflow = "hidden";
        }

        function closeModal() {
            popup.style.display = "none";
            document.body.style.overflow = "auto";
        }

        const closeBtn = popup.querySelector(".close-btn");
        if (closeBtn) {
            closeBtn.onclick = closeModal;
        }

        window.addEventListener('click', (e) => {
            if (e.target === popup) {
                closeModal();
            }
        });

        // Trigger immediately after layout paint
        setTimeout(openModal, 400);

        // Lightbox handlers
        let lightboxImages = [];
        let currentIndex = 0;

        $(document).on('click', '#updatePopup .table-img', function() {
            const container = $(this).closest('.table-img-container');
            lightboxImages = container.find('.table-img').map(function() {
                return $(this).attr('src');
            }).get();

            currentIndex = container.find('.table-img').index(this);
            $('#imgLightboxPic').attr('src', lightboxImages[currentIndex]);
            $('#imgLightbox').addClass('open');
        });

        $('#imgLightbox .next').on('click', function(e) {
            e.stopPropagation();
            if (!lightboxImages.length) return;
            currentIndex = (currentIndex + 1) % lightboxImages.length;
            $('#imgLightboxPic').attr('src', lightboxImages[currentIndex]);
        });

        $('#imgLightbox .prev').on('click', function(e) {
            e.stopPropagation();
            if (!lightboxImages.length) return;
            currentIndex = (currentIndex - 1 + lightboxImages.length) % lightboxImages.length;
            $('#imgLightboxPic').attr('src', lightboxImages[currentIndex]);
        });

        $('#imgLightbox, .img-lightbox-close').on('click', function() {
            $('#imgLightbox').removeClass('open');
        });

        $('#imgLightboxPic').on('click', function(e) {
            e.stopPropagation();
        });

        $(document).on('keydown', function(e) {
            if (!$('#imgLightbox').hasClass('open')) return;
            if (e.key === 'ArrowRight') {
                currentIndex = (currentIndex + 1) % lightboxImages.length;
                $('#imgLightboxPic').attr('src', lightboxImages[currentIndex]);
            } else if (e.key === 'ArrowLeft') {
                currentIndex = (currentIndex - 1 + lightboxImages.length) % lightboxImages.length;
                $('#imgLightboxPic').attr('src', lightboxImages[currentIndex]);
            } else if (e.key === 'Escape') {
                $('#imgLightbox').removeClass('open');
            }
        });
    });
</script>
