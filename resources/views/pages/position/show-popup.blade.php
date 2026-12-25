<style>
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
        margin-top: 8px;
        position: absolute;
        top: 3%;
        right: -3%;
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
        margin-right: 6px;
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


    .lp-overlay .missedPopup {
        flex-shrink: 0;
        align-self: flex-start;
        position: absolute;
        padding: 0;
        margin: 0;
        border-radius: 5px;
        position: static;
        font-size: 14px;
        padding: 9px 14px;
        line-height: 1;
        color: #fff;
        cursor: pointer;
        background: transparent;
        border: 1px solid rgb(255 255 255 / 69%);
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

    /* header layout (moved out of inline styles so phones can stack it) */
    .lp-hero-row {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
    }

    .lp-hero-main {
        width: 70%;
    }

    .lp-hero-side {
        width: 30%;
        display: flex;
        align-items: flex-end;
        justify-content: flex-end;
    }

    @media (max-width: 640px) {
        .lp-hero-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .lp-hero-main,
        .lp-hero-side {
            width: 100%;
        }

        .lp-hero-side {
            justify-content: flex-start;
        }
    }

    /* Acknowledge button (replaces the X) */
    .lp-overlay .lp-close.lp-ack {
        width: auto;
        height: auto;
        padding: 9px 14px;
        gap: 8px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        background: #fff;
        color: var(--lp-a);
        border-color: #fff;
        margin-top: 8px;
        margin-left: 7px;
    }

    .lp-overlay .lp-close.lp-ack:hover {
        transform: none;
        background: #f1f1ff;
    }

    /* S.No badge */
    .lp-sno {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        color: var(--lp-body);
        background: var(--lp-card-2);
        border: 1px solid var(--lp-border);
    }

    .lp-sno b {
        font-family: "JetBrains Mono", monospace;
        color: var(--lp-head);
    }

    /* ---------- HTML Page Layout Shell ---------- */
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        min-height: 100vh;
        font-family: "Poppins", sans-serif;
        background: #f4f6fb;
        color: #1c1f2e;
    }

    .page-shell {
        max-width: 980px;
        margin: 0 auto;
        padding: 40px 20px 64px;
    }

    .page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 24px 28px;
        background: #ffffff;
        border: 1px solid #ecedf6;
        border-radius: 20px;
        box-shadow: 0 8px 24px -18px rgba(20, 25, 50, .35);
    }

    .page-header h1 {
        margin: 0 0 4px;
        font: 700 24px/1.25 "Space Grotesk", sans-serif;
        color: #1c1f2e;
    }

    .page-header p {
        margin: 0;
        font-size: 13.5px;
        color: #6a7180;
    }

    .page-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border: 0;
        border-radius: 999px;
        background: linear-gradient(135deg, #2b2ad6, #3F3EED);
        color: #ffffff;
        font: 600 13px "Poppins", sans-serif;
        cursor: pointer;
        box-shadow: 0 10px 20px -12px #3F3EED;
        transition: transform .15s ease, opacity .15s ease;
    }

    .page-btn:hover {
        transform: translateY(-1px);
        opacity: .95;
    }
</style>


<!-- =================== UPDATE POPUP =================== -->
<div id="updatePopup" class="lp-overlay">
    <div class="lp-modal" role="dialog" aria-modal="true" aria-labelledby="lpUpdTitle">

        <div class="lp-hero">
            <div class="lp-hero-ic" aria-hidden="true"><i class="fa-solid fa-rocket"></i></div>
            <div class="lp-hero-txt lp-hero-row">
                <div class="lp-hero-main">
                    <span class="lp-eyebrow">What's new</span>
                    <h3 id="lpUpdTitle">New Update Available</h3>
                    <p class="lp-sub">Latest improvements and fixes shipped by the development team.</p>
                </div>
                <div class="lp-hero-side">
                    <div class="lp-hero-meta">
                        <span class="lp-chip"><i class="fa-solid fa-layer-group"></i><b>{{ $totals ?? '-' }}</b>
                            updates</span>
                        <span class="lp-chip lp-chip--hl"><i
                                class="fa-solid fa-bolt"></i><b>{{ $totayCount ?? '-' }}</b> new</span>
                    </div>
                </div>
            </div>
            <button type="button" class="close-btn lp-close lp-ack" aria-label="Acknowledge">
                <i class="fa-solid fa-circle-check"></i><span>Acknowledge</span>
            </button>
        </div>

        <div class="lp-body">
            @forelse($updates as $i=>$update)
                <article class="lp-card is-new" style="--tc: #934b16; --i: 0;">
                    <div class="lp-card-hd">
                        <span class="lp-sno">S.No <b>{{ ++$i }}.</b></span>
                        <span class="lp-tag"><i class="fa-solid fa-rocket"></i>Feature Release</span>
                        <span class="lp-new"><i class="fa-solid fa-bolt"></i>NEW</span>
                        <span class="lp-date"><i class="fa-solid fa-calendar"></i>
                            {{ date('d-m-y', strtotime($update->update_date)) }}</span>
                    </div>

                    <div class="lp-card-main">
                        <div class="lp-card-copy">
                            <h4 class="lp-title">{{ $update->title }}</h4>
                            <div class="lp-desc">
                                <p>{{ $update->description }}.</p>
                            </div>
                        </div>
                    </div>


                    <div class="lp-card-ft">
                        <span class="lp-link-host"><i
                                class="fa-solid fa-link"></i><span>{{ $update?->link }}</span></span>
                        <a class="lp-cta" href="{{ $update?->link }}" target="_blank"
                            aria-label="Click here to open the page for: Improved Candidate Follow-Up Tracker">
                            <span>Click Here</span><i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>


                </article>
            @empty
                <div style="padding: 30px; text-align: center;">
                    <p class="text-muted">No new updates currently available.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>

<script>
    (function() {
        const updatePopup = document.getElementById("updatePopup");
        const openBtn = document.getElementById("openUpdatePopupBtn");

        function openUpdatePopup() {
            if (!updatePopup) return;
            updatePopup.style.display = "flex";
            document.body.style.overflow = "hidden";
        }

        function closeUpdatePopup() {
            if (!updatePopup) return;
            updatePopup.style.display = "none";
            document.body.style.overflow = "auto";
        }

        if (updatePopup) {
            const ackBtn = updatePopup.querySelector(".close-btn");
            if (ackBtn) {
                ackBtn.addEventListener("click", closeUpdatePopup);
            }
        }

        if (openBtn) {
            openBtn.addEventListener("click", openUpdatePopup);
        }

        setTimeout(openUpdatePopup, 400);

        // Image lightbox (for update popup screenshots)
        let lightboxImages = [];
        let currentIndex = 0;
        const lightbox = document.getElementById('imgLightbox');
        const lightboxPic = document.getElementById('imgLightboxPic');

        if (updatePopup && lightbox && lightboxPic) {
            updatePopup.addEventListener('click', function(e) {
                const img = e.target.closest('.table-img');
                if (!img) return;
                const container = img.closest('.table-img-container');
                if (!container) return;

                const imgs = Array.from(container.querySelectorAll('.table-img'));
                lightboxImages = imgs.map(el => el.getAttribute('src'));
                currentIndex = imgs.indexOf(img);
                lightboxPic.setAttribute('src', lightboxImages[currentIndex]);
                lightbox.classList.add('open');
            });

            const nextBtn = updatePopup.querySelector('.next');
            const prevBtn = updatePopup.querySelector('.prev');
            const closeBtn = lightbox.querySelector('.img-lightbox-close');

            if (nextBtn) {
                nextBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (!lightboxImages.length) return;
                    currentIndex = (currentIndex + 1) % lightboxImages.length;
                    lightboxPic.setAttribute('src', lightboxImages[currentIndex]);
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (!lightboxImages.length) return;
                    currentIndex = (currentIndex - 1 + lightboxImages.length) % lightboxImages.length;
                    lightboxPic.setAttribute('src', lightboxImages[currentIndex]);
                });
            }

            lightbox.addEventListener('click', function() {
                lightbox.classList.remove('open');
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', function() {
                    lightbox.classList.remove('open');
                });
            }

            lightboxPic.addEventListener('click', function(e) {
                e.stopPropagation();
            });

            document.addEventListener('keydown', function(e) {
                if (!lightbox.classList.contains('open') || !lightboxImages.length) return;

                if (e.key === 'ArrowRight') {
                    currentIndex = (currentIndex + 1) % lightboxImages.length;
                } else if (e.key === 'ArrowLeft') {
                    currentIndex = (currentIndex - 1 + lightboxImages.length) % lightboxImages.length;
                } else if (e.key === 'Escape') {
                    lightbox.classList.remove('open');
                    return;
                }

                lightboxPic.setAttribute('src', lightboxImages[currentIndex]);
            });
        }
    })();
</script>
