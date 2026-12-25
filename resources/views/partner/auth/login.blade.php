<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partner Portal — Sign In | White Force</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link href="{{ url('assets/css/partner/partner_login.css') }}" rel="stylesheet">
    </link>
</head>

<body>

    <div class="bg-layer" aria-hidden="true">
        <div class="bg-fallback"></div>

        <video id="bgVideo" autoplay muted loop playsinline poster="assets/video/partner-bg-poster.jpg">
            <source src="{{ url('assets/css/partner/PartnerLogin.mp4') }}" type="video/mp4">
        </video>

        <svg class="constellation" viewBox="0 0 800 600" xmlns="http://www.w3.org/2000/svg">
            <g stroke-width="1" fill="none">
                <line x1="80" y1="120" x2="220" y2="200" stroke="var(--op-teal)"
                    stroke-opacity="0.35" />
                <line x1="220" y1="200" x2="180" y2="340" stroke="var(--op-teal)"
                    stroke-opacity="0.25" />
                <line x1="220" y1="200" x2="380" y2="150" stroke="var(--op-amber)"
                    stroke-opacity="0.3" />
                <line x1="380" y1="150" x2="520" y2="230" stroke="var(--op-teal)"
                    stroke-opacity="0.3" />
                <line x1="520" y1="230" x2="680" y2="160" stroke="var(--op-amber)"
                    stroke-opacity="0.25" />
                <line x1="520" y1="230" x2="600" y2="380" stroke="var(--op-teal)"
                    stroke-opacity="0.22" />
                <line x1="180" y1="340" x2="360" y2="420" stroke="var(--op-amber)"
                    stroke-opacity="0.22" />
                <line x1="360" y1="420" x2="600" y2="380" stroke="var(--op-teal)"
                    stroke-opacity="0.25" />
                <line x1="360" y1="420" x2="300" y2="540" stroke="var(--op-teal)"
                    stroke-opacity="0.2" />
                <line x1="600" y1="380" x2="700" y2="480" stroke="var(--op-amber)"
                    stroke-opacity="0.2" />
            </g>
            <g fill="var(--op-teal)">
                <circle cx="80" cy="120" r="3" />
                <circle cx="180" cy="340" r="2.5" />
                <circle cx="520" cy="230" r="3.5" />
                <circle cx="360" cy="420" r="2.5" />
                <circle cx="600" cy="380" r="3" />
                <circle cx="300" cy="540" r="2.5" />
            </g>
            <g fill="var(--op-amber)">
                <circle cx="220" cy="200" r="3.5" />
                <circle cx="380" cy="150" r="2.5" />
                <circle cx="680" cy="160" r="3" />
                <circle cx="700" cy="480" r="2.5" />
            </g>
        </svg>

        <div class="bg-scrim"></div>
    </div>

    <!-- Brand -->
    <header class="brand-lockup">
        <img src="{{ asset('assets/images/whiteforce_login.png') }}" alt="White Force" class="brand-logo"
            height="32" />
        <!-- <span class="brand-tag">Partner Portal</span> -->
    </header>

    <!-- Login card -->
    <main class="login-stage">

        <div class="glow-orb g1"></div>
        <div class="glow-orb g2"></div>
        <div class="glow-orb g3"></div>
        <div class="float-spark" style="width:6px;height:6px;background:var(--op-teal);top:18%;left:20%;"></div>
        <div class="float-spark"
            style="width:4px;height:4px;background:var(--op-amber);bottom:22%;right:18%;animation-delay:1.2s;"></div>

        <section class="login-card" aria-labelledby="loginHeading">
            <div class="login-card-inner">


                <div class="loginupper">
                    <div class="login-icon-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="4" y="10" width="16" height="10" rx="2" />
                            <path d="M8 10V7a4 4 0 018 0v3" />
                        </svg>
                    </div>
                    <div class="logintext">
                        <p class="eyebrow">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor">
                                <circle cx="12" cy="12" r="10" />
                            </svg>
                            Partner Access
                        </p>
                        <h1 id="loginHeading">Welcome back</h1>
                    </div>

                </div>


                <p class="subtext">Sign in to manage your candidates, positions, and reports.</p>

                @if ($errors->any())
                    <div class="top-alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="13" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('partner.login') }}" method="POST" novalidate>@csrf
                    <div class="field">
                        <label for="email">Email address</label>
                        <div class="input-icon-wrap">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M4 6h16v12H4z" />
                                <path d="M4 7l8 6 8-6" />
                            </svg>
                            <input type="email" id="email" name="email" required autocomplete="username"
                                value="{{ old('email') }}" placeholder="you@company.com">
                        </div>
                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="password-wrap input-icon-wrap">
                            <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <rect x="5" y="10" width="14" height="9" rx="2" />
                                <path d="M8 10V7a4 4 0 018 0v3" />
                            </svg>
                            <input type="password" id="password" name="password" required
                                value="{{ old('password') }}" autocomplete="current-password" placeholder="••••••••">
                            <button type="button" class="toggle-pass" aria-label="Show password"
                                aria-pressed="false">
                                <svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path
                                        d="M3 3l18 18M10.6 10.6a3 3 0 004.24 4.24M6.6 6.7C4 8.3 2 12 2 12s4 7 11 7c2 0 3.8-.5 5.3-1.3M17.4 17.4C19.7 15.9 22 12 22 12s-1.6-2.8-4.3-4.9" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-row">
                        <label class="checkbox" for="remember">
                            <input type="checkbox" name="remember" id="remember" value="1">
                            <span>Remember Me</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="link-forgot">Forgot password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-signin">
                        <span>Sign in</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </form>

                <p class="footer-note">Don't have partner access? <a href="#">Contact your account manager</a>.
                </p>
            </div>
        </section>
    </main>

    <script>
        (function() {
            var video = document.getElementById('bgVideo');
            if (video) {
                video.addEventListener('loadeddata', function() {
                    video.classList.add('is-loaded');
                });
                video.addEventListener('error', function() {
                    video.remove();
                }); // fallback gradient stays visible
            }

            var toggleBtn = document.querySelector('.toggle-pass');
            var passInput = document.getElementById('password');
            if (toggleBtn && passInput) {
                toggleBtn.addEventListener('click', function() {
                    var showing = passInput.type === 'password';
                    passInput.type = showing ? 'text' : 'password';
                    toggleBtn.classList.toggle('is-visible', showing);
                    toggleBtn.setAttribute('aria-pressed', String(showing));
                    toggleBtn.setAttribute('aria-label', showing ? 'Hide password' : 'Show password');
                });
            }
        })();
    </script>
</body>

</html>
