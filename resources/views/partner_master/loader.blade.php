<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shiv - IT Loader</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #0b1220;
            font-family: Arial, Helvetica, sans-serif;
        }

        .loader-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 25px;
        }

        .ring {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            position: relative;
            animation: rotate 1.6s linear infinite;
        }

        .ring::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 5px solid transparent;
            border-top: 5px solid #00e5ff;
            border-right: 5px solid #7c4dff;
            filter: drop-shadow(0 0 10px #00e5ff);
        }

        .ring::after {
            content: "";
            position: absolute;
            inset: 18px;
            border-radius: 50%;
            background: #0b1220;
            box-shadow: 0 0 20px rgba(0, 229, 255, .25);
        }

        .text {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            background: linear-gradient(90deg, #00e5ff, #7c4dff, #00e5ff);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 2s linear infinite, pulse 1.5s ease-in-out infinite;
        }

        .sub {
            color: #94a3b8;
            font-size: 14px;
            letter-spacing: 6px;
            text-transform: uppercase;
        }

        .dots {
            display: flex;
            gap: 8px;
        }

        .dots span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #00e5ff;
            animation: bounce 1.2s infinite ease-in-out;
        }

        .dots span:nth-child(2) {
            animation-delay: .15s;
        }

        .dots span:nth-child(3) {
            animation-delay: .3s;
        }

        @keyframes rotate {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes shine {
            to {
                background-position: 200% center;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                filter: drop-shadow(0 0 8px rgba(0, 229, 255, .3));
            }

            50% {
                transform: scale(1.06);
                filter: drop-shadow(0 0 18px rgba(124, 77, 255, .55));
            }
        }

        @keyframes bounce {

            0%,
            80%,
            100% {
                transform: translateY(0);
                opacity: .5;
            }

            40% {
                transform: translateY(-10px);
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <div class="loader-container">
        <div class="ring"></div>
        <div class="text">Shiv - IT</div>
        <div class="sub">Loading</div>
        <div class="dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</body>

</html>
