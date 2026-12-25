<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opening WF Jobs App...</title>
    <!-- Google Fonts Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #311042 100%);
            --card-bg: rgba(255, 255, 255, 0.05);
            --card-border: rgba(255, 255, 255, 0.1);
            --accent-primary: #3b82f6;
            --accent-secondary: #a855f7;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-gradient);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 20px;
        }

        .container {
            max-width: 450px;
            width: 100%;
            text-align: center;
            position: relative;
        }

        /* Abstract glow effects in background */
        .glow-sphere-1 {
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.2) 0%, rgba(0,0,0,0) 70%);
            top: -150px;
            left: -150px;
            z-index: -1;
            filter: blur(40px);
        }

        .glow-sphere-2 {
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(168, 85, 247, 0.2) 0%, rgba(0,0,0,0) 70%);
            bottom: -150px;
            right: -150px;
            z-index: -1;
            filter: blur(40px);
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .logo-container {
            position: relative;
            width: 80px;
            height: 80px;
            margin: 0 auto 24px auto;
        }

        .logo-ring {
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            border: 4px solid transparent;
            border-top-color: var(--accent-primary);
            border-bottom-color: var(--accent-secondary);
            border-radius: 50%;
            animation: spin 1.5s linear infinite;
        }

        .logo-inner {
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .logo-inner img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 12px;
            background: linear-gradient(to right, #3b82f6, #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .status-text {
            color: var(--text-secondary);
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .referral-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.2);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            color: #60a5fa;
            font-weight: 500;
            margin-bottom: 24px;
        }

        .divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 24px 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 14px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-primary) 0%, var(--accent-secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(168, 85, 247, 0.3);
            margin-bottom: 12px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(168, 85, 247, 0.4);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .footer {
            margin-top: 24px;
            font-size: 12px;
            color: var(--text-secondary);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="glow-sphere-1"></div>
        <div class="glow-sphere-2"></div>
        
        <div class="card">
            <div class="logo-container">
                <div class="logo-ring"></div>
                <div class="logo-inner">
                    <img src="https://white-force.com/assets/worldcup/images/white-forcelogo.png" alt="WF Jobs">
                </div>
            </div>

            <h1>Opening WF Jobs</h1>
            
            <div class="referral-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                Referral Code: <strong>{{ $referral_code }}</strong>
            </div>

            <p class="status-text" id="status-message">
                Detecting your device and opening the WF Jobs App. If the app is installed, it will open automatically...
            </p>

            <a href="{{ $deepLinkUrl }}" class="btn btn-primary" id="btn-action">Open WF Jobs App</a>
            
            <div class="divider"></div>

            <p style="font-size: 13px; color: var(--text-secondary); margin-bottom: 12px;">
                Not redirecting? Choose your option below:
            </p>

            @if($isAndroid)
                <a href="{{ $playStoreUrl }}" class="btn btn-secondary">Go to Play Store</a>
            @elseif($isiOS)
                <a href="{{ $appStoreUrl }}" class="btn btn-secondary">Go to App Store</a>
            @else
                <div style="display: flex; gap: 10px;">
                    <a href="{{ $playStoreUrl }}" class="btn btn-secondary" style="flex: 1; font-size: 13px;">Google Play</a>
                    <a href="{{ $appStoreUrl }}" class="btn btn-secondary" style="flex: 1; font-size: 13px;">App Store</a>
                </div>
            @endif

            <div class="footer">
                &copy; {{ date('Y') }} WhiteForce. All rights reserved.
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var deepLinkUrl = "{{ $deepLinkUrl }}";
            var playStoreUrl = "{{ $playStoreUrl }}";
            var appStoreUrl = "{{ $appStoreUrl }}";
            
            var isAndroid = {{ $isAndroid ? 'true' : 'false' }};
            var isiOS = {{ $isiOS ? 'true' : 'false' }};

            var targetStoreUrl = playStoreUrl;
            if (isiOS) {
                targetStoreUrl = appStoreUrl;
            }

            // Update status message
            var statusMsg = document.getElementById("status-message");

            // Attempt to trigger deep link
            window.location.href = deepLinkUrl;

            // Set a timeout to redirect to store if the app didn't open
            var start = Date.now();
            setTimeout(function() {
                // If the app successfully opened, browser tab might lose focus and we shouldn't redirect immediately.
                // We check if the time elapsed is significantly larger than the timeout, which means browser was suspended.
                if (Date.now() - start < 2500) {
                    statusMsg.innerHTML = "Redirecting to the App Store for download...";
                    window.location.href = targetStoreUrl;
                }
            }, 2000);
        });
    </script>
</body>
</html>
