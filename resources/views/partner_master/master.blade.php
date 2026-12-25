<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <meta name="keywords" content="" />
    <meta name="author" content="" />
    <meta name="robots" content="" />
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') | White Force Plus</title>
    <!-- Favicon icon -->

    <link rel="icon" type="image/png" sizes="16x16" href="{{ url('assets') }}/images/favicon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link
        href="https://fonts.googleapis.com/css2?family=Anton&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Philosopher:ital,wght@0,400;0,700;1,400;1,700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Urbanist:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    @include('partner_master.links')

    <style>
        .error {
            color: red;
            margin: 4px;
            font-weight: 400;
        }

        .col-sm-3 {
            color: #000000e8;
            font-weight: 500;
        }

        .deznav .metismenu {

            padding-top: 25px;
            padding-bottom: 15px;
        }


        [data-sidebar-style="full"][data-layout="vertical"] .menu-toggle .deznav .metismenu>li:hover>a {
            border-radius: 8px;
            background: "transparent";
            color: #fff;
        }

        .img-round {
            border-radius: 50%;
        }

        .ps__rail-y {
            display: none !important;
        }

        .ps__thumb-x {
            display: none !important;
        }
    </style>

    <style>
        .logo-box {
            max-width: none !important;
            animation: rotateY-anim 2s linear infinite;
            height: 15px;
            position: absolute;
            top: -3px;
            left: -2px;
            filter: drop-shadow(1px 0px 0px #ccc);
        }

        @keyframes rotateY-anim {

            0%,
            30% {
                transform: rotateY(0deg);
            }

            100%,
            70% {
                transform: rotateY(360deg);
            }
        }

        .form-check-input {
            clear: left;
        }

        .form-switch.form-switch-sm {
            margin-bottom: 0.5rem;
            /* JUST FOR STYLING PURPOSE */
        }

        .form-switch.form-switch-sm .form-check-input {
            height: 1rem;
            width: calc(1rem + 0.75rem);
            border-radius: 2rem;
        }

        .form-switch.form-switch-md {
            margin-bottom: 1rem;
            /* JUST FOR STYLING PURPOSE */
        }

        .form-switch.form-switch-md .form-check-input {
            height: 1.5rem;
            width: calc(2rem + 0.75rem);
            border-radius: 3rem;
        }

        .form-switch.form-switch-lg {
            margin-bottom: 1.5rem;
            /* JUST FOR STYLING PURPOSE */
        }

        .form-switch.form-switch-lg .form-check-input {
            height: 2rem;
            width: calc(3rem + 0.75rem);
            border-radius: 4rem;
        }

        .form-switch.form-switch-xl {
            margin-bottom: 2rem;
            /* JUST FOR STYLING PURPOSE */
        }

        .form-switch.form-switch-xl .form-check-input {
            height: 2.5rem;
            width: calc(4rem + 0.75rem);
            border-radius: 5rem;
        }

        .page-item.active .page-link {

            background: var(--primary) !important;
            border-color: var(--primary) !important;
        }

        .pagination {
            margin-bottom: 0.25rem;
            display: flex;
            flex-wrap: nowrap;
            justify-content: center;
        }

        .pagination-gutter {
            background-color: white;
            width: auto;
            padding: 4px;
            border-radius: 5px;
            margin: auto;
        }


        .pagination-gutter .page-item .page-link {
            border-radius: 0.35rem !important;
            background: white;
        }

        #loader-container {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(8px);
        }

        .op-logo-dark {
            display: none;
        }

        html[data-theme="dark"] .op-logo-light {
            display: none;
        }

        html[data-theme="dark"] .op-logo-dark {
            display: inline-block;
        }


        html[data-theme="dark"] .op-logo-dark {
            display: inline-block;
            filter: brightness(0) invert(1);
        }


        /* body scroll lock while any modal is open */
        body.modal-lock {
            overflow: hidden !important;
            touch-action: none;
        }

        /* stop scroll from chaining into the background page
       once a scrollable modal area hits its top/bottom */
        .modal-content,
        .cd-body,
        .custom-modal-body,
        #can_search_sec,
        .op-table-scroll,
        .op-data-scroll {
            overscroll-behavior: contain;
        }

        .helpButton {
            bottom: 50px;
            z-index: 1;
            background: #4a49e6 !important;
            color: white !important;
            padding: 5px 13px;
            font-size: 14px;
            border-radius: 4px;
            border: none;
        }

        .nav-header .brand-logo {
            justify-content: flex-start !important;
            padding-left: 25px !important;
        }


        #page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 999999;
            opacity: 0;
            visibility: hidden;
            transition: opacity .25s ease;
            --wf-gold: #daab08;
            --wf-red: #1a20b0;
        }

        #page-loader.show {
            opacity: 1;
            visibility: visible;
        }

        .wf-loader {
            text-align: center;
        }

        .wf-stage {
            position: relative;
            width: 190px;
            height: 128px;
            margin: 0 auto;
            animation: wf-shake 3s ease-in-out infinite;
        }

        .wf-glow {
            position: absolute;
            inset: -30px;
            border-radius: 50%;
            background: radial-gradient(circle, rgb(190 199 85 / 35%), rgb(0 47 255 / 22%) 55%, transparent 75%);
            filter: blur(18px);
            opacity: 0;
            animation: wf-glow 3s ease-in-out infinite;
        }

        .wf-mark-svg {
            position: relative;
            width: 68%;
            overflow: visible;
            z-index: 2;
        }

        .wf-piece {
            transform-box: fill-box;
            transform-origin: 50% 50%;
        }

        .wf-piece-left path {
            fill: var(--wf-gold);
        }

        .wf-piece-right path {
            fill: var(--wf-red);
        }

        .wf-piece-left {
            animation: wf-fly-left 3s cubic-bezier(.55, 0, .1, 1) infinite;
        }

        .wf-piece-right {
            animation: wf-fly-right 3s cubic-bezier(.55, 0, .1, 1) infinite;
        }

        .wf-shock {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 150px;
            height: 150px;
            margin: -75px 0 0 -75px;
            z-index: 1;
            opacity: 0;
            animation: wf-shock 3s ease-out infinite;
        }

        .wf-shock circle {
            fill: none;
            stroke: var(--wf-gold);
            stroke-width: 6;
        }

        .wf-shock2 {
            animation-delay: .08s;
        }

        .wf-shock2 circle {
            stroke: var(--wf-red);
        }

        .wf-flash {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 70px;
            height: 70px;
            margin: -35px 0 0 -35px;
            border-radius: 50%;
            background: radial-gradient(circle, #fff 0%, rgb(77 97 205 / 90%) 35%, rgba(255, 0, 0, 0) 70%);
            opacity: 0;
            z-index: 3;
            animation: wf-flash 3s ease-out infinite;
        }

        .wf-dust {
            position: absolute;
            left: 50%;
            bottom: 6px;
            width: 0;
            height: 0;
            z-index: 1;
        }

        .wf-dust span {
            position: absolute;
            left: 0;
            top: 0;
            width: 9px;
            height: 9px;
            margin: -4px 0 0 -4px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(150, 140, 120, .9), rgba(150, 140, 120, 0) 70%);
            transform: translate(0, 0) scale(0);
            opacity: 0;
            animation: wf-dust 3s ease-out infinite;
        }

        .wf-ground-shadow {
            width: 100px;
            height: 16px;
            margin: 10px auto 18px;
            border-radius: 50%;
            background: radial-gradient(ellipse, rgba(0, 0, 0, .2), transparent 72%);
            animation: wf-shadow 3s ease-in-out infinite;
        }

        .wf-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 20px;
            margin-top: -40%;
        }

        .wf-brand span:first-child {
            color: #2b307f;
        }

        .wf-brand span:last-child {
            color: #2b307f;
            margin-left: 6px;
        }

        .wf-partner-tag {
            margin-top: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: #7c8797;
        }

        .wf-status {
            margin-top: 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #94a0b4;
        }

        .wf-status .wf-dots span {
            display: inline-block;
            animation: wf-blink 1.4s infinite;
        }

        .wf-status .wf-dots span:nth-child(2) {
            animation-delay: .2s;
        }

        .wf-status .wf-dots span:nth-child(3) {
            animation-delay: .4s;
        }

        @keyframes wf-fly-left {
            0% {
                transform: translate(-420px, -160px) rotate(-140deg) scale(.4);
                opacity: 0;
            }

            16% {
                opacity: 1;
            }

            50% {
                transform: translate(14px, -10px) rotate(8deg) scale(1.15);
                opacity: 1;
            }

            56% {
                transform: translate(-10px, 4px) rotate(-6deg) scale(.88);
            }

            62% {
                transform: translate(5px, -2px) rotate(3deg) scale(1.04);
            }

            68% {
                transform: translate(-2px, 1px) rotate(-1deg) scale(.99);
            }

            76%,
            100% {
                transform: translate(0, 0) rotate(0) scale(1);
                opacity: 1;
            }
        }

        @keyframes wf-fly-right {
            0% {
                transform: translate(420px, -160px) rotate(140deg) scale(.4);
                opacity: 0;
            }

            16% {
                opacity: 1;
            }

            50% {
                transform: translate(-14px, -10px) rotate(-8deg) scale(1.15);
                opacity: 1;
            }

            56% {
                transform: translate(10px, 4px) rotate(6deg) scale(.88);
            }

            62% {
                transform: translate(-5px, -2px) rotate(-3deg) scale(1.04);
            }

            68% {
                transform: translate(2px, 1px) rotate(1deg) scale(.99);
            }

            76%,
            100% {
                transform: translate(0, 0) rotate(0) scale(1);
                opacity: 1;
            }
        }

        @keyframes wf-shake {

            0%,
            48% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(3px, 1px);
            }

            51% {
                transform: translate(-4px, -1px);
            }

            52% {
                transform: translate(4px, 1px);
            }

            53% {
                transform: translate(-3px, 0);
            }

            54% {
                transform: translate(2px, -1px);
            }

            55%,
            100% {
                transform: translate(0, 0);
            }
        }

        @keyframes wf-glow {

            0%,
            46% {
                opacity: 0;
            }

            52% {
                opacity: 1;
            }

            70% {
                opacity: .5;
            }

            100% {
                opacity: 0;
            }
        }

        @keyframes wf-flash {

            0%,
            48% {
                opacity: 0;
                transform: scale(.3);
            }

            52% {
                opacity: 1;
                transform: scale(1.6);
            }

            62% {
                opacity: 0;
                transform: scale(2.6);
            }

            100% {
                opacity: 0;
            }
        }

        @keyframes wf-shock {

            0%,
            48% {
                opacity: 0;
                transform: scale(.2);
            }

            52% {
                opacity: .8;
                transform: scale(.4);
            }

            75% {
                opacity: 0;
                transform: scale(1.6);
            }

            100% {
                opacity: 0;
            }
        }

        @keyframes wf-dust {

            0%,
            50% {
                transform: translate(0, 0) scale(0);
                opacity: 0;
            }

            56% {
                opacity: .9;
                transform: translate(0, 0) scale(.5);
            }

            80% {
                transform: translate(var(--dx), var(--dy)) scale(1);
                opacity: .5;
            }

            100% {
                transform: translate(calc(var(--dx) * 1.6), calc(var(--dy) * 1.6)) scale(1.3);
                opacity: 0;
            }
        }

        @keyframes wf-shadow {

            0%,
            48% {
                transform: scale(.3);
                opacity: 0;
            }

            54% {
                transform: scale(1.25);
                opacity: .35;
            }

            64% {
                transform: scale(.85);
                opacity: .16;
            }

            100% {
                transform: scale(.9);
                opacity: .16;
            }
        }

        @keyframes wf-blink {

            0%,
            80%,
            100% {
                opacity: .15;
            }

            40% {
                opacity: 1;
            }
        }

        /* Dark mode */
        html[data-theme="dark"] #page-loader {
            background: radial-gradient(120% 120% at 50% 0%, #161822 0%, #12161e 65%);
            --wf-gold: #ffffff;
            --wf-red: #ffffff;
        }

        html[data-theme="dark"] .wf-brand span:first-child,
        html[data-theme="dark"] .wf-brand span:last-child {
            color: #ffffff;
        }

        html[data-theme="dark"] .wf-partner-tag {
            color: #a9b2c8;
        }

        html[data-theme="dark"] .wf-status {
            color: #7c88a3;
        }

        html[data-theme="dark"] .wf-glow {
            background: radial-gradient(circle, rgba(255, 255, 255, .3), rgba(255, 255, 255, .12) 55%, transparent 75%);
        }

        html[data-theme="dark"] .wf-flash {
            background: radial-gradient(circle, #fff 0%, rgba(255, 255, 255, .8) 35%, rgba(255, 255, 255, 0) 70%);
        }

        html[data-theme="dark"] .wf-dust span {
            background: radial-gradient(circle, rgba(255, 255, 255, .8), rgba(255, 255, 255, 0) 70%);
        }

        html[data-theme="dark"] .wf-ground-shadow {
            background: radial-gradient(ellipse, rgba(255, 255, 255, .18), transparent 72%);
        }
    </style>
</head>

<body style="background:#edf2f9;font-family: 'Plus Jakarta Sans', sans-serif !important;" data-theme-version="light"
    data-layout="vertical" data-nav-headerbg="color_1" data-headerbg="color_1" data-sidebar-style="full"
    data-sidebarbg="color_1" data-sidebar-position="fixed" data-header-position="fixed" data-container="wide"
    direction="ltr" data-primary="color_1">

    <!--*******************
        Preloader start
    ********************-->

    <div id="page-loader" class="show">
        <div class="wf-loader">
            <div class="wf-stage">
                <div class="wf-glow"></div>
                <svg class="wf-shock" viewBox="0 0 300 300">
                    <circle cx="150" cy="150" r="60" />
                </svg>
                <svg class="wf-shock wf-shock2" viewBox="0 0 300 300">
                    <circle cx="150" cy="150" r="60" />
                </svg>
                <div class="wf-flash"></div>
                <svg class="wf-mark-svg" viewBox="0 0 609 410" xmlns="http://www.w3.org/2000/svg">
                    <g class="wf-piece wf-piece-left">
                        <path d="M 20,30 L 139,233 L 143,231 L 260,33 L 257,29 L 22,28 Z" />
                    </g>
                    <g class="wf-piece wf-piece-right">
                        <path
                            d="M 582,30 L 495,28 L 371,237 L 334,178 L 418,30 L 331,30 L 175,294 L 218,368 L 223,369 L 295,245 L 304,242 L 387,372 Z" />
                    </g>
                </svg>
                <div class="wf-dust">
                    <span style="--dx:-40px; --dy:-16px; animation-delay:0s;"></span>
                    <span style="--dx:-20px; --dy:-24px; animation-delay:.04s;"></span>
                    <span style="--dx:0px; --dy:-26px; animation-delay:.08s;"></span>
                    <span style="--dx:20px; --dy:-24px; animation-delay:.02s;"></span>
                    <span style="--dx:40px; --dy:-16px; animation-delay:.1s;"></span>
                    <span style="--dx:-10px; --dy:-12px; animation-delay:.14s;"></span>
                    <span style="--dx:10px; --dy:-12px; animation-delay:.06s;"></span>
                </div>
            </div>
            <div class="wf-ground-shadow"></div>
            <div class="wf-brand">
                <span>White</span><span>Force</span>
            </div>
        </div>
    </div>

    <a href="{{ url('https://white-force.com/plus/tutorial/WFP_Tutorial.html') }}" target="_blank">
        <span class="a14 btn btn-primary helpButton" style="bottom:50px;z-index:1">Help</span>
    </a>
    <div id="main-wrapper" class="menu-toggle">
        <div class="nav-header">
            <a href="{{ url('dashboard') }}" class="brand-logo">
                <img class="op-logo op-logo-light" src="{{ url('assets/images/whiteforce.png') }}" style="width: 100%"
                    alt="" />
                <img class="op-logo op-logo-dark" src="{{ url('assets/images/whiteforce.png') }}" style="width: 100%"
                    alt="" />
            </a>
        </div>

        @include('partner_master.nav');
        @include('partner_master.sidebar')
        @auth
            @include('partner.birthday._popup')
        @endauth
        {{-- content section --}}
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>

        @yield('css')
        @yield('content')

    </div>

    <!--MODAL Start--->
    <div class="modal fade" id="commonModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header"></div>
                <div class="modal-body" id="commonModalBody"></div>
                <div class="modal-footer"></div>
            </div>
        </div>
    </div>
    <!--MODAL END--->



    <!--RIGHT MODAL CSS AND HTML--->
    <style>
        .right-Modal {
            background: rgb(98 98 98 / 59%);
        }

        .modal.left .modal-dialog,
        .modal.right .modal-dialog {
            position: fixed;
            margin: auto;
            width: 642px;
            max-width: 642px;
            height: 100%;
            -webkit-transform: translate3d(0%, 0, 0);
            -ms-transform: translate3d(0%, 0, 0);
            -o-transform: translate3d(0%, 0, 0);
            transform: translate3d(0%, 0, 0);
        }

        .modal.left .modal-content,
        .modal.right .modal-content {
            height: 100%;
            overflow-y: auto;
        }


        /*Left*/
        .modal.left.fade .modal-dialog {
            left: -320px;
            -webkit-transition: opacity 0.3s linear, left 0.3s ease-out;
            -moz-transition: opacity 0.3s linear, left 0.3s ease-out;
            -o-transition: opacity 0.3s linear, left 0.3s ease-out;
            transition: opacity 0.3s linear, left 0.3s ease-out;
        }

        .modal.left.fade.in .modal-dialog {
            left: 0;
        }

        /*Right*/
        .modal.right.fade .modal-dialog {
            right: 0;
            -webkit-transition: opacity 0.3s linear, right 0.3s ease-out;
            -moz-transition: opacity 0.3s linear, right 0.3s ease-out;
            -o-transition: opacity 0.3s linear, right 0.3s ease-out;
            transition: opacity 0.3s linear, right 0.3s ease-out;
        }

        .modal.right.fade.in .modal-dialog {
            right: 0;
        }

        /* ----- MODAL STYLE ----- */
        .modal-content {
            border-radius: 0;
            border: none;
        }

        .candidate_Information {
            width: 55%;
        }

        .custom-modal-header {
            border-bottom-color: #EEEEEE;
            background-color: #F2F7FA;
            height: 114px;
        }

        .custom-modal-header .candidate_img {
            width: 80px;
            height: 80px;
            background: #f2f7fa;
            border-radius: 50%;
        }

        .custom-modal-header .candidate_img img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 50%;
        }

        .custom-btn {
            padding: 4px 18px;
            font-size: 12px;
        }

        .custom-modal-body {
            padding: 0;
        }

        .custom-nav-modal {
            padding: 0.8rem 1.4rem !important;
            color: #858585;
        }

        .modal-header {
            position: sticky;
            top: 0;
            z-index: 1055;
            background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 24px 48px -28px rgba(63, 62, 237, .8);
        }

        .modal-footer {
            position: sticky;
            bottom: 0;
            /* background-color: inherit; [1] */
            z-index: 1055;
            /* [2] */
        }

        #toast-container>div {
            /* top: 70px !important; */
            max-width: 370px !important;
            width: 370px !important;
        }
    </style>
    <div class="modal right fade right-Modal" id="rightModal" tabindex="-1" role="dialog"
        aria-labelledby="rightModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content" id="modal-section">

            </div>
        </div>
    </div>

    <style>
        <style>.select2-container {
            width: 100% !important;
        }

        .select2-container--default .select2-selection--single {
            border-radius: 8px;
            border: 0.0625rem solid #eeeeee;
            height: 3.2rem;
            background: #fff;
        }

        .select2-container--default .select2-selection--single:hover,
        .select2-container--default .select2-selection--single:focus,
        .select2-container--default .select2-selection--single.active {
            box-shadow: none;
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            border: none !important;
        }


        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 2.5rem;
            color: grey;
            padding-left: 0.9375rem;
            min-height: 2.5rem;
            font-weight: 400;
        }

        .select2-container--default .select2-selection--multiple {
            border-color: #eeeeee;
            border-radius: 0;
        }

        .select2-dropdown {
            border-radius: 0;
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: var(--primary);
        }

        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #eeeeee;
            background: white;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 0.375rem;
            right: 0.9375rem;
        }

        .select2-container .select2-selection--multiple {
            min-height: 2.5rem;
            color: grey;
            border-radius: 1px;
            border: 0.0625rem solid #eeeeee;
        }

        .select2-dropdown {
            border-color: #eeeeee;
        }

        .swal2-popup .swal2-content {
            color: #eeeeee;
        }

        .select2-selection--multiple {
            min-height: 50px !important;
            border-radius: 5px !important;
            padding: 12px;
            overflow: hidden;
        }

        .select2-search__field {
            width: 100% !important;
        }

        .tox-notification--warning {
            display: none !important;
        }
    </style>
    @include('partner_master.scripts')

    <script>
        (function() {
            let openModalCount = 0;

            function lockBodyScroll() {
                openModalCount++;
                document.body.classList.add('modal-lock');
            }

            function unlockBodyScroll() {
                openModalCount = Math.max(0, openModalCount - 1);
                if (openModalCount === 0) {
                    document.body.classList.remove('modal-lock');
                }
            }

            // Works for both Bootstrap 4 (jQuery events) and Bootstrap 5 (native events)
            document.addEventListener('show.bs.modal', lockBodyScroll);
            document.addEventListener('hidden.bs.modal', unlockBodyScroll);

            if (window.jQuery) {
                $(document).on('show.bs.modal', lockBodyScroll);
                $(document).on('hidden.bs.modal', unlockBodyScroll);
            }
        })();
    </script>

    <script>
        (function() {
            const loader = document.getElementById('page-loader');
            if (!loader) return;

            const MIN_VISIBLE = 2400; // minimum 2.4 sec
            const MAX_VISIBLE = 5000; // maximum 5 sec

            let shownAt = Date.now();
            let hideTimer = null;

            function showLoader() {
                shownAt = Date.now();
                loader.classList.add('show');

                // Maximum 5 seconds ke baad loader force close
                clearTimeout(hideTimer);

                hideTimer = setTimeout(function() {
                    loader.classList.remove('show');
                }, MAX_VISIBLE);
            }

            function hideLoader() {
                const elapsed = Date.now() - shownAt;
                const wait = Math.max(0, MIN_VISIBLE - elapsed);

                clearTimeout(hideTimer);

                hideTimer = setTimeout(function() {
                    loader.classList.remove('show');
                }, wait);
            }

            // Page completely loaded
            if (document.readyState === 'complete') {
                hideLoader();
            } else {
                window.addEventListener('load', hideLoader);
            }

            // Back / Forward / BFCache
            window.addEventListener('pageshow', function() {
                showLoader();
                hideLoader();
            });

            // Link click
            document.addEventListener('click', function(e) {
                const link = e.target.closest('a');
                if (!link) return;

                const href = link.getAttribute('href');

                if (
                    href &&
                    !href.startsWith('#') &&
                    !href.startsWith('javascript:') &&
                    !link.hasAttribute('download') &&
                    link.target !== '_blank'
                ) {
                    showLoader();
                }
            });

            // Form submit
            document.addEventListener('submit', function(e) {
                if (
                    e.target &&
                    e.target.tagName === 'FORM' &&
                    !e.target.hasAttribute('data-no-loader')
                ) {
                    showLoader();
                }
            });

        })();
    </script>

    <script>
        (function() {

            const messages = [
                'Loading',
                'Preparing your dashboard',
                'Fetching partner data',
                'Almost there'
            ];

            const el = document.getElementById('wfStatusText');

            if (!el) return;

            let i = 0;

            // Message har 1.5 sec mein change hoga
            const messageInterval = setInterval(function() {

                i = (i + 1) % messages.length;
                el.textContent = messages[i];

            }, 1500);

            // Maximum 5 seconds ke baad interval completely stop
            setTimeout(function() {
                clearInterval(messageInterval);
            }, 5000);

        })();
    </script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/js/all.min.js"
        integrity="sha512-6BTOlkauINO65nLhXhthZMtepgJSghyimIalb+crKRPhvhmsCdnIuGcVbR5/aQY2A+260iC1OPy1oCdB6pSSwQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>

</html>
