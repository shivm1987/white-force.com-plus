<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link
    href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap"
    rel="stylesheet">
<style>
    .fac-hero {
        position: relative;
        overflow: hidden;
        border-radius: 26px;
        padding: 24px 30px;
        margin-bottom: 34px;
        background:
            radial-gradient(130% 170% at 0% 0%, #5b5bff 0%, transparent 48%),
            radial-gradient(130% 180% at 100% 100%, #7c3aed 0%, transparent 52%),
            linear-gradient(115deg, #221fc4 0%, #3F3EED 55%, #6a6aff 100%);
        box-shadow: 0 29px 35px -30px rgba(63, 62, 237, .85);
        text-align: center;
    }

    .fac-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, .09) 1px, transparent 1px);
        background-size: 18px 18px;
        opacity: .65;
    }

    .fac-hero-badge {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .32);
        color: #fff;
        padding: 7px 16px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 500;
        letter-spacing: 0.5px;
        margin-bottom: 18px;
    }

    .fac-hero-badge i {
        color: var(--op-amber);
    }

    .fac-hero h1 {
        position: relative;
        z-index: 2;
        color: #fff !important;
        font-size: 34px;
        font-weight: 700;
        letter-spacing: -.5px;
        margin-bottom: 14px;
    }

    .fac-hero h1 span {
        color: var(--op-amber);
    }

    .fac-hero p {
        position: relative;
        z-index: 2;
        color: rgba(255, 255, 255, .85);
        font-size: 15px;
        max-width: 80%;
        margin: 0 auto 30px;
        line-height: 1.7;
    }

    .fac-stats {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .fac-stat-chip {
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 16px;
        padding: 14px 26px;
        text-align: center;
        min-width: 120px;
    }

    .fac-stat-chip b {
        display: block;
        color: #fff;
        font-size: 22px;
        font-family: "Space Grotesk", sans-serif;
    }

    .fac-stat-chip span {
        color: rgba(255, 255, 255, .78);
        font-size: 10.5px;
        text-transform: uppercase;
        letter-spacing: .4px;
        font-weight: 600;
    }

    .fac-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .fac-card {
        position: relative;
        overflow: hidden;
        display: block;
        text-decoration: none;
        background: var(--fac-card);
        border: 1px solid var(--fac-border);
        border-radius: 18px;
        padding: 26px;
        box-shadow: var(--fac-shadow);
        transition: .3s;
    }

    .fac-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--bar, var(--op-primary));
    }

    .fac-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--fac-shadow-lg);
        border-color: var(--bar, var(--op-primary));
    }

    .fac-card .ic {
        width: 54px;
        height: 54px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #fff;
        background: linear-gradient(135deg, var(--bar, var(--op-primary)), var(--bar2, var(--op-primary-2)));
        margin-bottom: 16px;
        box-shadow: 0 10px 20px -10px var(--bar, var(--op-primary));
    }

    .fac-card h3 {
        font-size: 16.5px;
        margin-bottom: 8px;
    }

    .fac-card p {
        font-size: 12.5px;
        color: var(--fac-body);
        line-height: 1.6;
        margin: 0 0 16px;
    }

    .fac-card .go {
        font-size: 12.5px;
        font-weight: 500;
        color: var(--bar, var(--op-primary));
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .fac-card .go i {
        transition: .25s;
        font-size: 11px;
    }

    .fac-card:hover .go i {
        transform: translateX(4px);
    }

    .fac-card-watermark {
        position: absolute;
        right: -14px;
        bottom: -16px;
        font-size: 90px;
        color: var(--bar, var(--op-primary));
        opacity: .05;
        transform: rotate(-10deg);
    }

    @media (max-width: 1100px) {
        .fac-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 640px) {
        .fac-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<style>
    .fac {
        --op-primary: #3F3EED;
        --op-primary-2: #6b6bff;
        --op-teal: #33B89F;
        --op-amber: #F6A609;
        --op-violet: #7c3aed;
        --op-sky: #0284c7;
        --op-rose: #ff4c61;
        --fac-card: #ffffff;
        --fac-card-2: #F7F7FF;
        --fac-text: #24263e;
        --fac-body: #2c2f3b;
        --fac-border: #E8E8FA;
        --fac-shadow: 0 16px 40px -26px rgba(8, 58, 94, .35);
        --fac-shadow-lg: 0 30px 60px -28px rgba(8, 58, 94, .5);
        padding: 1.5rem 0 60px;
        color: var(--fac-body);
        background:
            radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
            radial-gradient(1200px 460px at 90% -10%, rgba(124, 58, 237, .06), transparent),
            #fbfbff;
    }

    html[data-theme="dark"] .fac {
        --fac-card: #151A24;
        --fac-card-2: #1b2230;
        --fac-text: #e8edf7;
        --fac-body: #9aa6bb;
        --fac-border: #262c3c;
        --fac-shadow: 0 18px 44px -26px rgba(0, 0, 0, .65);
        --fac-shadow-lg: 0 32px 64px -26px rgba(0, 0, 0, .8);
        background:
            radial-gradient(circle at 1px 1px, rgba(99, 102, 241, .07) 1px, transparent 0) 0 0 / 26px 26px,
            radial-gradient(1200px 460px at 90% -10%, rgba(124, 58, 237, .1), transparent),
            #0c0f17;
    }

    .fac,
    .fac * {
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    .fac h1,
    .fac h2,
    .fac h3,
    .fac h4,
    .fac h5,
    .fac h6 {
        font-family: "Space Grotesk", sans-serif !important;
        color: var(--fac-text);
        margin: 0;
    }

    @keyframes facFadeUp {
        from {
            opacity: 0;
            transform: translateY(28px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .fac-reveal {
        opacity: 0;
    }

    .fac-reveal.in-view {
        animation: facFadeUp .7s cubic-bezier(.2, .7, .3, 1) forwards;
    }

    /* ---------- breadcrumb ---------- */
    .fac-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        font-size: 12.5px;
        color: var(--fac-body);
    }

    .fac-breadcrumb a {
        color: var(--fac-body);
        text-decoration: none;
        font-weight: 600;
        transition: .2s;
    }

    .fac-breadcrumb a:hover {
        color: var(--op-primary);
    }

    .fac-breadcrumb i {
        font-size: 9px;
    }

    .fac-breadcrumb .current {
        color: var(--op-primary);
        font-weight: 700;
    }

    /* ---------- detail hero ---------- */
    .fac-detail-hero {
        position: relative;
        overflow: hidden;
        border-radius: 26px;
        padding: 46px 40px;
        margin-bottom: 34px;
        background:
            radial-gradient(130% 170% at 0% 0%, color-mix(in srgb, var(--bar, #3F3EED) 60%, #5b5bff) 0%, transparent 48%),
            radial-gradient(130% 180% at 100% 100%, color-mix(in srgb, var(--bar, #3F3EED) 50%, #7c3aed) 0%, transparent 52%),
            linear-gradient(115deg, color-mix(in srgb, var(--bar, #3F3EED) 80%, #221fc4) 0%, var(--bar, #3F3EED) 55%, color-mix(in srgb, var(--bar, #3F3EED) 60%, #6a6aff) 100%);
        box-shadow: 0 34px 64px -30px color-mix(in srgb, var(--bar, #3F3EED) 70%, transparent);
    }

    .fac-detail-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, .09) 1px, transparent 1px);
        background-size: 18px 18px;
        opacity: .65;
    }

    .fac-detail-hero-inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .fac-detail-ic {
        width: 68px;
        height: 68px;
        border-radius: 20px;
        flex-shrink: 0;
        background: rgba(255, 255, 255, .16);
        border: 1.5px solid rgba(255, 255, 255, .35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #fff;
        backdrop-filter: blur(6px);
    }

    .fac-detail-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .32);
        color: #fff;
        padding: 5px 14px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: .6px;
        margin-bottom: 10px;
        position: absolute;
        top: 0;
        right: 0;
    }

    .fac-detail-hero h1 {
        color: #fff;
        font-size: 30px;
        font-weight: 700;
        letter-spacing: -.3px;
        margin-bottom: 6px;
    }

    .fac-detail-hero p {
        color: rgba(255, 255, 255, .85);
        font-size: 14px;
        width: 90%;
        margin: 0;
        line-height: 1.7;
    }

    /* ---------- feature layout ---------- */
    .fac-feature {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 50px;
        align-items: center;
        padding: 20px 0 46px;
    }

    .fac-feature.reverse .fac-feature-visual {
        order: 2;
    }

    .fac-feature.reverse .fac-feature-text {
        order: 1;
    }

    .fac-feature-tag {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 14px;
        border-radius: 20px;
        background: color-mix(in srgb, var(--bar, var(--op-primary)) 12%, transparent);
        color: var(--bar, var(--op-primary));
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 16px;
    }

    .fac-feature-text h2 {
        font-size: 25px;
        margin-bottom: 16px;
        line-height: 1.25;
    }

    .fac-feature-text p {
        font-size: 14px;
        line-height: 1.8;
        color: var(--fac-body);
        margin-bottom: 20px;
    }

    .fac-feature-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding-left: 0;
    }

    .fac-feature-list li {
        list-style: none;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13.5px;
        color: var(--fac-body);
    }

    .fac-feature-list li i {
        width: 22px;
        height: 22px;
        border-radius: 7px;
        flex-shrink: 0;
        margin-top: 1px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #fff;
        background: var(--bar, var(--op-primary));
    }

    .fac-feature-list li b {
        color: var(--fac-text);
        font-weight: 600;
    }

    .fac-feature-visual {
        position: relative;
        background: var(--fac-card);
        border: 1px solid var(--fac-border);
        border-radius: 24px;
        box-shadow: var(--fac-shadow);
        padding: 36px;
        overflow: hidden;
        min-height: 340px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .fac-feature-visual::before {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(400px 200px at 50% 0%, color-mix(in srgb, var(--bar, var(--op-primary)) 10%, transparent), transparent);
    }

    .fac-feature-visual svg {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 320px;
        height: auto;
    }

    .fac-feature-visual:hover svg {
        animation: facPulse 1.6s ease-in-out;
    }

    @keyframes facPulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.03);
        }
    }

    .fac-float-dot {
        position: absolute;
        border-radius: 50%;
        opacity: .5;
        animation: facFloat 5s ease-in-out infinite;
    }

    @keyframes facFloat {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-14px);
        }
    }

    /* ---------- highlight strip ---------- */
    .fac-highlight-strip {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin: 10px 0 46px;
    }

    .fac-highlight-card {
        background: var(--fac-card);
        border: 1px solid var(--fac-border);
        border-radius: 16px;
        padding: 20px;
        box-shadow: var(--fac-shadow);
        transition: .25s;
    }

    .fac-highlight-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--fac-shadow-lg);
    }

    .fac-highlight-card .ic {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 17px;
        margin-bottom: 12px;
        background: var(--bar, var(--op-primary));
    }

    .fac-highlight-card h5 {
        font-size: 14px;
        margin-bottom: 5px;
    }

    .fac-highlight-card p {
        font-size: 12.5px;
        color: var(--fac-body);
        margin: 0;
        line-height: 1.6;
    }

    @media (max-width: 991px) {

        .fac-feature,
        .fac-feature.reverse {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        .fac-feature.reverse .fac-feature-visual,
        .fac-feature.reverse .fac-feature-text {
            order: unset;
        }

        .fac-detail-hero h1 {
            font-size: 23px;
        }

        .fac-highlight-strip {
            grid-template-columns: 1fr;
        }
    }

    /* ---------- CTA ---------- */
    .fac-cta {
        position: relative;
        overflow: hidden;
        border-radius: 26px;
        padding: 42px 40px;
        margin-top: 10px;
        text-align: center;
        background: radial-gradient(130% 170% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #221fc4 0%, #3F3EED 55%, #6a6aff 100%);
        box-shadow: 0 30px 58px -28px rgba(63, 62, 237, .8);
    }

    .fac-cta::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, .08) 1px, transparent 1px);
        background-size: 18px 18px;
        opacity: .6;
    }

    .fac-cta h3 {
        position: relative;
        z-index: 2;
        color: #fff;
        font-size: 22px;
        margin-bottom: 10px;
    }

    .fac-cta p {
        position: relative;
        z-index: 2;
        color: rgba(255, 255, 255, .85);
        font-size: 13.5px;
        margin-bottom: 22px;
    }

    .fac-cta-actions {
        position: relative;
        z-index: 2;
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .fac-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        color: var(--op-primary);
        padding: 13px 26px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 13.5px;
        text-decoration: none;
        transition: .25s;
    }

    .fac-cta-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 28px -12px rgba(0, 0, 0, .4);
        color: var(--op-primary);
    }

    .fac-cta-btn.ghost {
        background: rgba(255, 255, 255, .14);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .4);
    }

    .fac-cta-btn.ghost:hover {
        background: rgba(255, 255, 255, .24);
        color: #fff;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const revealEls = document.querySelectorAll('.fac-reveal:not(.in-view)');
        if (!('IntersectionObserver' in window)) {
            revealEls.forEach(el => el.classList.add('in-view'));
            return;
        }
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15
        });
        revealEls.forEach(el => observer.observe(el));
    });
</script>
