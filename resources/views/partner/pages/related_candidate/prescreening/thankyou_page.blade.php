{{--  <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>White Force</title>
    <link rel="shortcut icon" href="https://white-force.com/mail_assets/whiteforcelogo.png" type="image/x-icon">
    <link rel="stylesheet" href="{{ url('assets/prescreening/pageAssets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/prescreening/pageAssets/css/style.css') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,500;1,600&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="row thanks-container mx-auto my-auto">
        <div class="thanks-img col-md-5">
            <img src="{{ url('assets/prescreening/pageAssets/img/email-thank-you.png') }}" alt="">
        </div>
        <div class="thanks-text col-md-5 text-start">
            <h1>
                Thank You
            </h1>
            <h6>
                Your answers are submitted sucessfully.
                <hr>
                You will be contacted soon by our exeutive.
            </h6>
            <a href="https://white-force.com/" class="btn button-74 mt-4">Go to Homepage</a>
        </div>
    </div>
</body>

</html>  --}}

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
        <title>Thank You – White Force</title>
        <link rel="shortcut icon"
            href="https://white-force.com/mail_assets/whiteforcelogo.png"
            type="image/x-icon">
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js">
        </script>
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/CustomEase.min.js">
        </script>
        <link
            href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap"
            rel="stylesheet">
        <style>
            *,
            *::before,
            *::after {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            html,
            body {
                height: 100%;
                width: 100%;
            }

            body {
                font-family: 'Inter', sans-serif;
                min-height: 100vh;
                background: linear-gradient(145deg, #1a1c25 0%, #1f1c2b 50%, #21242b 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                overflow-y: auto;
                padding: 24px 16px;
            }

            #particles {
                position: fixed;
                inset: 0;
                z-index: 0;
                pointer-events: none;
            }

            .glow-orb {
                position: fixed;
                border-radius: 50%;
                pointer-events: none;
                z-index: 0;
            }

            .glow-orb.a {
                width: 400px;
                height: 400px;
                background: radial-gradient(circle, rgba(53, 158, 238, 0.09) 0%, transparent 70%);
                top: -100px;
                right: -80px;
            }

            .glow-orb.b {
                width: 350px;
                height: 350px;
                background: radial-gradient(circle, rgba(239, 71, 111, 0.07) 0%, transparent 70%);
                bottom: -80px;
                left: -60px;
            }

            /* ── Card ── */
            .card {
                position: relative;
                z-index: 10;
                width: 100%;
                max-width: 460px;
                background: rgba(30, 33, 46, 0.85);
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 24px;
                padding: 36px 32px 32px;
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                box-shadow: 0 24px 64px rgba(0, 0, 0, 0.5), inset 0 0 0 1px rgba(255, 255, 255, 0.04);
                text-align: center;
                opacity: 0;
                transform: translateY(24px);
            }

            /* ── SVG logo ── */
            .svgWrap {
                width: 180px;
                height: 180px;
                margin: 0 auto 16px;
            }

            .svgWrap svg {
                width: 100%;
                height: 100%;
                visibility: hidden;
            }

            /* ── Gradient accent line ── */
            .grad-line {
                height: 2px;
                border-radius: 2px;
                background: linear-gradient(90deg, #EF476F 0%, #359eee 35%, #03cea4 65%, #FFC43D 100%);
                margin: 0 auto 22px;
                width: 48px;
                opacity: 0;
            }

            /* ── Checkmark ── */
            .check-wrap {
                width: 58px;
                height: 58px;
                margin: 0 auto 18px;
                border-radius: 50%;
                background: rgba(3, 206, 164, 0.1);
                border: 1.5px solid rgba(3, 206, 164, 0.35);
                display: flex;
                align-items: center;
                justify-content: center;
                opacity: 0;
            }

            .check-wrap svg {
                width: 24px;
                height: 24px;
            }

            /* ── Text ── */
            .heading {
                font-family: 'Outfit', sans-serif;
                font-size: 1.9rem;
                font-weight: 700;
                color: #ffffff;
                line-height: 1.15;
                letter-spacing: -0.4px;
                margin-bottom: 10px;
                opacity: 0;
            }

            .sub {
                font-family: 'Inter', sans-serif;
                font-size: 0.88rem;
                color: rgba(255, 255, 255, 0.5);
                line-height: 1.7;
                margin-bottom: 22px;
                opacity: 0;
            }

            .sub strong {
                color: rgba(255, 255, 255, 0.9);
                font-weight: 600;
            }

            .divider {
                height: 1px;
                background: rgba(255, 255, 255, 0.07);
                margin-bottom: 18px;
                opacity: 0;
            }

            /* ── Steps — always a horizontal row ── */
            .steps {
                display: flex;
                flex-direction: row;
                gap: 8px;
                margin-bottom: 22px;
                opacity: 0;
            }

            .step {
                flex: 1;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.07);
                border-radius: 12px;
                padding: 12px 6px;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 5px;
            }

            .step-icon {
                font-size: 1.1rem;
                line-height: 1;
            }

            .step-label {
                font-size: 0.58rem;
                color: rgba(255, 255, 255, 0.3);
                letter-spacing: 0.8px;
                text-transform: uppercase;
                font-family: 'Inter', sans-serif;
            }

            .step-value {
                font-family: 'Outfit', sans-serif;
                font-size: 0.72rem;
                font-weight: 600;
                color: rgba(255, 255, 255, 0.8);
                line-height: 1.3;
                text-align: center;
            }

            /* ── CTA ── */
            .btn-wrap {
                opacity: 0;
            }

            .cta-btn {
                display: inline-block;
                font-family: 'Outfit', sans-serif;
                font-size: 0.92rem;
                font-weight: 600;
                color: #ffffff;
                text-decoration: none;
                padding: 13px 42px;
                border-radius: 50px;
                background: linear-gradient(135deg, #359eee 0%, #EF476F 100%);
                box-shadow: 0 8px 24px rgba(53, 158, 238, 0.22);
                transition: opacity 300ms, transform 300ms;
            }

            .cta-btn:hover {
                opacity: 0.88;
                transform: translateY(-2px);
            }

            .powered {
                font-family: 'Outfit', sans-serif;
                font-size: 0.7rem;
                color: rgba(255, 255, 255, 0.17);
                margin-top: 18px;
                letter-spacing: 0.5px;
                opacity: 0;
            }

            /* ── Tighten on short screens ── */
            @media (max-height: 700px) {
                body {
                    padding: 16px;
                    align-items: flex-start;
                }

                .card {
                    padding: 26px 24px 24px;
                }

                .svgWrap {
                    width: 180px;
                    height: 180px;
                    margin-bottom: 12px;
                }

                .grad-line {
                    margin-bottom: 16px;
                }

                .check-wrap {
                    width: 50px;
                    height: 50px;
                    margin-bottom: 14px;
                }

                .heading {
                    font-size: 1.6rem;
                    margin-bottom: 8px;
                }

                .sub {
                    font-size: 0.82rem;
                    margin-bottom: 16px;
                }

                .divider {
                    margin-bottom: 14px;
                }

                .steps {
                    margin-bottom: 16px;
                }

                .step {
                    padding: 10px 5px;
                }

                .cta-btn {
                    padding: 11px 34px;
                    font-size: 0.85rem;
                }

                .powered {
                    margin-top: 12px;
                }
            }

            @media (max-width: 360px) {
                .card {
                    padding: 28px 18px 22px;
                }

                .heading {
                    font-size: 1.5rem;
                }

                .step-value {
                    font-size: 0.65rem;
                }

                .cta-btn {
                    padding: 12px 28px;
                }
            }
           
        </style>
    </head>
    <body>

        <canvas id="particles"></canvas>
        <div class="glow-orb a"></div>
        <div class="glow-orb b"></div>

        <div class="card" id="mainCard">
            <div class="svgWrap">
                <svg id="logoSVG" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 800 600">
                    <defs>
                        <linearGradient id="aiGrad" x1="513.98" y1="290"
                            x2="479.72" y2="320" gradientUnits="userSpaceOnUse">
                            <stop offset="0" stop-color="#000"
                                stop-opacity="0" />
                            <stop offset="0.15" stop-color="#EF476F" />
                            <stop offset="0.4" stop-color="#359eee" />
                            <stop offset="0.6" stop-color="#03cea4" />
                            <stop offset="0.78" stop-color="#FFC43D" />
                            <stop offset="1" stop-color="#000"
                                stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <ellipse class="ell" cx="400" cy="300" rx="80" ry="80"
                        fill="none" stroke-width="2" />
                    <ellipse class="ell" cx="400" cy="300" rx="80" ry="80"
                        fill="none" stroke-width="2" />
                    <ellipse class="ell" cx="400" cy="300" rx="80" ry="80"
                        fill="none" stroke-width="2" />
                    <ellipse class="ell" cx="400" cy="300" rx="80" ry="80"
                        fill="none" stroke-width="2" />
                    <ellipse class="ell" cx="400" cy="300" rx="80" ry="80"
                        fill="none" stroke-width="2" />
                    <ellipse class="ell" cx="400" cy="300" rx="80" ry="80"
                        fill="none" stroke-width="2" />
                    <ellipse class="ell" cx="400" cy="300" rx="80" ry="80"
                        fill="none" stroke-width="2" />
                    <ellipse class="ell" cx="400" cy="300" rx="80" ry="80"
                        fill="none" stroke-width="2" />
                    <ellipse class="ell" cx="400" cy="300" rx="80" ry="80"
                        fill="none" stroke-width="2" />
                    <ellipse class="ell" cx="400" cy="300" rx="80" ry="80"
                        fill="none" stroke-width="2" />
                    <path opacity="0" id="aiPath"
                        d="m417.17,323.85h-34.34c-3.69,0-6.67-2.99-6.67-6.67v-34.34c0-3.69,2.99-6.67,6.67-6.67h34.34c3.69,0,6.67,2.99,6.67,6.67v34.34c0,3.69-2.99,6.67-6.67,6.67Zm-5.25-12.92v-21.85c0-.55-.45-1-1-1h-21.85c-.55,0-1,.45-1,1v21.85c0,.55.45,1,1,1h21.85c.55,0,1-.45,1-1Zm23.08-16.29h-11.15m-47.69,0h-11.15m70,10.73h-11.15m-47.69,0h-11.15m40.37,29.63v-11.15m0-47.69v-11.15m-10.73,70v-11.15m0-47.69v-11.15"
                        stroke="url(#aiGrad)" stroke-linecap="round"
                        stroke-miterlimit="10" stroke-width="2" fill="none" />
                </svg>
            </div>
            <div class="grad-line" id="gradLine"></div>
            <div class="check-wrap" id="checkWrap">
                <svg viewBox="0 0 32 32" fill="none">
                    <path id="checkPath" d="M7 16.5L13 22.5L25 10"
                        stroke="#03cea4" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round"
                        stroke-dasharray="30" stroke-dashoffset="30" />
                </svg>
            </div>
            <h1 class="heading" id="heading">Thank You! 🎉</h1>
            <p class="sub" id="subtext">
                Your answers have been <strong>submitted
                    successfully.</strong><br>
                Our recruitment team will review your responses and
                reach out to you within <strong>2–3 business days.</strong>
            </p>
            <div class="divider" id="divider"></div>
            <div class="steps" id="steps">
                <div class="step">
                    <div class="step-icon">&#128269;</div>
                    <div class="step-label">Step 1</div>
                    <div class="step-value">Profile Review</div>
                </div>
                <div class="step">
                    <div class="step-icon">&#128222;</div>
                    <div class="step-label">Step 2</div>
                    <div class="step-value">Team Reaches Out</div>
                </div>
                <div class="step">
                    <div class="step-icon">&#128197;</div>
                    <div class="step-label">Step 3</div>
                    <div class="step-value">Interview Scheduled</div>
                </div>
            </div>

            <div class="btn-wrap" id="btnWrap">
                <a href="https://white-force.com/" class="cta-btn">Go to
                    Homepage</a>
            </div>

            <p class="powered" id="powered">Powered by White Force</p>

        </div>

        <script>
            gsap.registerPlugin(CustomEase);

    /* ── Particles ── */
    (function () {
      const canvas = document.getElementById("particles");
      const ctx = canvas.getContext("2d");
      let W, H;
      const COLORS = ["rgba(53,158,238,","rgba(239,71,111,","rgba(3,206,164,","rgba(255,196,61,"];
      const pts = Array.from({ length: 40 }, () => ({
        x: Math.random() * window.innerWidth,
        y: Math.random() * window.innerHeight,
        r: Math.random() * 1.2 + 0.3,
        dx: (Math.random() - 0.5) * 0.2,
        dy: (Math.random() - 0.5) * 0.2,
        color: COLORS[Math.floor(Math.random() * COLORS.length)],
        o: Math.random() * 0.3 + 0.08
      }));
      function resize() { W = canvas.width = window.innerWidth; H = canvas.height = window.innerHeight; }
      resize(); window.addEventListener("resize", resize);
      (function draw() {
        ctx.clearRect(0, 0, W, H);
        pts.forEach(p => {
          ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
          ctx.fillStyle = p.color + p.o + ")"; ctx.fill();
          p.x += p.dx; p.y += p.dy;
          if (p.x < 0 || p.x > W) p.dx *= -1;
          if (p.y < 0 || p.y > H) p.dy *= -1;
        });
        requestAnimationFrame(draw);
      })();
    })();

    /* ── Logo ── */
    function initLogo() {
      const svg = document.getElementById("logoSVG");
      const ells = svg.querySelectorAll(".ell");
      const eM = CustomEase.create("eM","M0,0 C0.2,0 0.432,0.147 0.507,0.374 0.59,0.629 0.822,1 1,1");
      const eO = CustomEase.create("eO","M0,0 C0.266,0.412 0.297,0.582 0.453,0.775 0.53,0.87 0.78,1 1,1");
      const eI = CustomEase.create("eI","M0,0 C0.594,0.062 0.79,0.698 1,1");
      const colors = gsap.utils.interpolate(["#359EEE","#FFC43D","#EF476F","#03CEA4"]);
      gsap.set(svg, { visibility: "visible" });
      ells.forEach((el, i) => {
        gsap.delayedCall(i / (ells.length - 1), () => {
          gsap.set(el, { opacity: 1 - i / ells.length, stroke: colors(i / ells.length) });
          const tl = gsap.timeline({ defaults: { ease: eM }, repeat: -1 });
          tl.to(el, { attr: { ry: `-=${(i+1)*2.3}`, rx: `+=${(i+1)*1.4}` }, ease: eI })
            .to(el, { attr: { ry: `+=${(i+1)*2.3}`, rx: `-=${(i+1)*1.4}` }, ease: eO })
            .to(el, { duration: 1, rotation: -180, transformOrigin: "50% 50%" }, 0)
            .timeScale(0.5);
        });
      });
      gsap.to("#aiGrad",  { duration: 4, delay: 0.75, attr: { x1: "-=300", x2: "-=300" }, repeat: -1, ease: "none" });
      gsap.to("#aiPath",  { duration: 1, opacity: 1, scale: 1.1, transformOrigin: "50% 50%", repeat: -1, yoyo: true, ease: eM });
    }

    /* ── Entrance ── */
    window.addEventListener("load", () => {
      initLogo();
      const tl = gsap.timeline({ defaults: { ease: "power3.out" } });
      tl.to("#mainCard",  { opacity: 1, y: 0, duration: 0.6 })
        .to("#gradLine",  { opacity: 1, duration: 0.35 }, "-=0.25")
        .to("#checkWrap", { opacity: 1, scale: 1, duration: 0.4, ease: "back.out(1.7)" }, "-=0.1")
        .to("#checkPath", { strokeDashoffset: 0, duration: 0.5, ease: "power2.out" }, "-=0.1")
        .to("#heading",   { opacity: 1, y: 0, duration: 0.4 }, "-=0.1")
        .to("#subtext",   { opacity: 1, y: 0, duration: 0.4 }, "-=0.25")
        .to("#divider",   { opacity: 1, duration: 0.3 }, "-=0.15")
        .to("#steps",     { opacity: 1, y: 0, duration: 0.4 }, "-=0.15")
        .to("#btnWrap",   { opacity: 1, duration: 0.35 }, "-=0.2")
        .to("#powered",   { opacity: 1, duration: 0.35 }, "-=0.2");

      if (window.innerWidth > 480) {
        gsap.to("#mainCard", { y: -6, duration: 3.5, repeat: -1, yoyo: true, ease: "sine.inOut", delay: 1 });
      }
    });
        </script>
    </body>
</html>