{{-- early theme apply — runs before CSS so no white flash on dark pages --}}
<script>
    (function() {
        var t = localStorage.getItem('op-theme') || 'light';
        document.documentElement.setAttribute('data-theme', t);
    })();
</script>


<link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">

<style>
    .op-head,
    .op-head * {
        font-family: "Space Grotesk", sans-serif !important;
    }

    .op-head.header {
        background: #fff;
        border-bottom: 1px solid #E8E8FA;
        box-shadow: 0 6px 24px -20px rgba(8, 58, 94, .5);
    }

    .op-head .header-content {
        min-height: 78px;
    }

    .op-head .inner {
        min-height: 84px !important;
    }

    .op-head .navbar {
        padding: 10px 6px;
    }

    /* ---------- target progress ---------- */
    .op-head .target-box {
        max-width: 320px;
        margin: 0 auto;
    }

    .op-head .target-box h6 {
        font-size: 12px;
        font-weight: 600;
        color: #083A5E;
        margin: 0 0 6px;
    }

    .op-head .target-box h6 .pull-end {
        color: #3F3EED;
        font-weight: 700;
    }

    .op-head .progress {
        height: 18px;
        width: 100%;
        background: #EEF0F7;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        color: #fff;
    }

    .op-head .progress .value {
        background: linear-gradient(90deg, #3F3EED, #6b6bff);
        display: inline-block;
        height: 100%;
        border-radius: 20px;
        transition: width .6s ease;
    }

    .op-head .progress .value:before {
        content: attr(data-label);
        font-size: 10px;
        position: absolute;
        top: 1px;
        left: 50%;
        transform: translateX(-50%);
        font-weight: 700;
        width: max-content;
        color: #083A5E;
    }

    .op-head .target-none {
        font-size: 12px;
        font-weight: 600;
        color: #083A5E;
    }

    .op-head .target-note {
        font-size: 10px;
        color: #FF4C61;
    }

    /* ---------- countdown ---------- */
    .op-head .countdown-wrap {
        border-radius: 12px;
        padding: 8px 14px;
        min-width: 250px;
        display: flex;
        align-items: center;
        width: 362px;
        justify-content: space-between;
    }

    .op-head .countdown-title {
        display: block;
        text-align: center;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 1px;
        color: #1eb12b;
    }

    .op-head .countdown-wrap ul {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .op-head .countdown-wrap ul li {
        display: flex;
        flex-direction: column;
        align-items: center;
        font-size: 10px;
        font-weight: 500;
        color: #414053;
        letter-spacing: .5px;
        margin: 0 4px;
        text-transform: uppercase;
    }

    .op-head .countdown-wrap ul li span {
        font-size: 19px;
        font-weight: 700;
        color: #3F3EED;
        line-height: 1.1;
    }

    /* ---------- role select ---------- */
    .op-head .op-role-select {
        height: 113% !important;
        border: none;
        border-radius: 0px !important;
        color: #ffffff !important;
        font-size: 19px !important;
        background: radial-gradient(120% 140% at 0% 0%, #aeaee0 0%, transparent 45%), radial-gradient(120% 160% at 100% 100%, #9f3e49 0%, transparent 50%), linear-gradient(115deg, #35346a 0%, #31907d 55%, #bd9038 100%);
        box-shadow: 0 26px 50px -28px rgb(114 114 136 / 80%);
        font-weight: 500;
        padding: 0 14px !important;
        outline: none;
        text-align: center;
        display: flex;
        width: 196px;
        text-transform: uppercase;
        align-items: center;
        position: absolute;
        justify-content: center;
        letter-spacing: 3px;
        bottom: -20%;
        left: 9.2%;
    }

    html[data-theme="dark"] .op-head .op-role-select {
        background: radial-gradient(120% 140% at 0% 0%, #151a24 0%, transparent 45%), radial-gradient(120% 160% at 100% 100%, #151a24 0%, transparent 50%), linear-gradient(115deg, #3f55d2 0%, #151a24 55%, #151a24 100%);
    }

    html[data-theme="dark"] .op-head .op-role-select {
        box-shadow: none;
    }

    /* .op-head .op-role-select:focus { border-color: #3F3EED !important; box-shadow: none !important; } */

    /* ---------- profile ---------- */
    .op-head .header-profile>a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 10px;
        border-radius: 12px;
        transition: .25s;
    }

    .op-head .header-profile>a:hover {
        background: #F7F7FF;
    }

    .op-head .header-profile img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #E5E4FF;
    }

    .op-head .header-profile .header-info span {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #083A5E;
        line-height: 1.2;
    }

    .op-head .header-profile .header-info small {
        font-size: 11px;
        color: #5A6574;
    }

    .op-head .dropdown-menu {
        border: 1px solid #E8E8FA;
        border-radius: 14px;
        padding: 8px;
        box-shadow: 0 18px 40px -20px rgba(8, 58, 94, .45);
        margin-top: 10px;
    }

    .op-head .dropdown-menu .dropdown-item {
        display: flex;
        align-items: center;
        gap: 4px;
        border-radius: 10px;
        padding: 9px 12px;
        font-size: 13.5px;
        font-weight: 500;
        color: #083A5E;
        transition: .2s;
    }

    .op-head .dropdown-menu .dropdown-item svg {
        width: 17px;
        height: 17px;
    }

    .op-head .dropdown-menu .dropdown-item:hover {
        background: #EEF0FF;
        color: #3F3EED;
    }

    .op-head .dropdown-menu .dropdown-item:hover svg,
    .op-head .dropdown-menu .dropdown-item:hover i {
        color: #3F3EED;
    }

    .op-head .dropdown-menu .dropdown-item:last-child {
        color: #FF4C61;
    }

    .op-head .dropdown-menu .dropdown-item:last-child:hover {
        background: rgba(255, 76, 97, .1);
        color: #FF4C61;
    }

    /* ---------- theme toggle button ---------- */
    .op-theme-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        cursor: pointer;
        border: 1px solid #dfdff0;
        background: #fff;
        color: #3F3EED;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: .25s;
        padding: 0;
    }

    .op-theme-btn:hover {
        background: #EEF0FF;
    }

    .op-theme-btn svg {
        width: 19px;
        height: 19px;
    }

    .op-theme-btn .op-ic-sun {
        display: none;
    }

    /* ---------- back-to-admin floating btn ---------- */
    .a14 {
        position: fixed;
        bottom: 14px;
        right: 10px;
        cursor: pointer;
        z-index: 999;
    }

    .a14 .btn {
        background: #3F3EED;
        border: none;
        border-radius: 10px;
        padding: 10px 16px;
        font-weight: 500;
        font-size: 13px;
        box-shadow: 0 12px 26px -14px rgba(63, 62, 237, .8);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    @media (max-width: 991px) {
        .op-head .countdown-wrap {
            min-width: auto;
        }

        .op-head .target-box {
            max-width: 100%;
        }
    }

    /* =====================================================================
       DARK THEME  —  toggled by data-theme="dark" on <html>
       body #090E18 · boxes #151A24 · borders #e5e4ff0d · text #fff
       Kept identical in both themes: .op-role-select (gradient),
       .op-banner (admin hero), .op-stat::before (colored left bar).
    ===================================================================== */

    /* base surfaces */
    html[data-theme="dark"] body,
    html[data-theme="dark"] .content-body {
        background: #090E18 !important;
    }

    /* ---- header ---- */
    html[data-theme="dark"] .op-head.header {
        background: #151A24;
        border-bottom: 1px solid #e5e4ff0d;
        box-shadow: none;
    }

    html[data-theme="dark"] .op-head .header-profile>a:hover {
        background: rgba(255, 255, 255, .06);
    }

    html[data-theme="dark"] .op-head .header-profile .header-info span {
        color: #fff;
    }

    html[data-theme="dark"] .op-head .header-profile .header-info small {
        color: #c3c8d1 !important;
    }

    html[data-theme="dark"] .op-head .countdown-wrap ul li {
        color: #c7cdd9;
    }

    html[data-theme="dark"] .op-head .dropdown-menu {
        background: #151A24;
        border-color: #e5e4ff0d;
    }

    html[data-theme="dark"] .op-head .dropdown-menu .dropdown-item {
        color: #fff;
    }

    html[data-theme="dark"] .op-head .dropdown-menu .dropdown-item:hover {
        background: rgba(255, 255, 255, .06);
        color: #fff;
    }

    html[data-theme="dark"] .op-head .dropdown-menu .dropdown-item:hover svg,
    html[data-theme="dark"] .op-head .dropdown-menu .dropdown-item:hover i {
        color: #fff;
    }

    html[data-theme="dark"] .op-theme-btn {
        background: #0f1420;
        border-color: #e5e4ff0d;
        color: #F6A609;
    }

    html[data-theme="dark"] .op-theme-btn:hover {
        background: #1a2030;
    }

    html[data-theme="dark"] .op-theme-btn .op-ic-sun {
        display: block;
    }

    html[data-theme="dark"] .op-theme-btn .op-ic-moon {
        display: none;
    }

    /* ---- sidebar (.deznav) ---- */
    html[data-theme="dark"] .deznav {
        background: #151A24;
        border-right: 1px solid #e5e4ff0d;
    }

    html[data-theme="dark"] .deznav .main-profile {
        background: #151A24;
        border-color: #e5e4ff0d;
    }

    html[data-theme="dark"] .deznav .main-profile .name {
        color: #fff !important;
    }

    html[data-theme="dark"] .deznav .main-profile .name .font-w400 {
        color: #9aa3b2;
    }

    html[data-theme="dark"] .deznav .metismenu>li.nav-label {
        color: #7e879c;
    }

    html[data-theme="dark"] .deznav .metismenu>li>a {
        color: #e7eaf0;
    }

    html[data-theme="dark"] .deznav .metismenu>li>a svg {
        color: #aab1c5;
    }

    html[data-theme="dark"] .deznav .metismenu>li>a:hover,
    html[data-theme="dark"] .deznav .metismenu>li.mm-active>a {
        color: #272931;
        background: rgba(255, 255, 255, .05);
    }

    html[data-theme="dark"] .deznav .metismenu>li>a:hover svg,
    html[data-theme="dark"] .deznav .metismenu>li.mm-active>a svg {
        color: #272931;
    }

    html[data-theme="dark"] [data-sidebar-style="full"][data-layout="vertical"] .menu-toggle .deznav .metismenu>li.mm-active>a svg {
        color: #272931;
    }

    html[data-theme="dark"] .deznav .metismenu ul li a:hover,
    html[data-theme="dark"] .deznav .metismenu ul li a.mm-active {
        background: linear-gradient(45deg, #fefefe, #ffffff);
        color: #20212b;
    }

    /* ---- dashboard surface ---- */
    html[data-theme="dark"] .op-dash {
        background: #090E18 color: #c7cdd9;
    }

    html[data-theme="dark"] .op-dash h1,
    html[data-theme="dark"] .op-dash h2,
    html[data-theme="dark"] .op-dash h3,
    html[data-theme="dark"] .op-dash h4,
    html[data-theme="dark"] .op-dash h5,
    html[data-theme="dark"] .op-dash h6 {
        color: #fff;
    }

    html[data-theme="dark"] .op-section-title {
        color: #fff;
    }

    html[data-theme="dark"] .op-section-title small {
        color: #9aa3b2;
    }

    /* stat cards (left bar .op-stat::before stays its own colour) */
    html[data-theme="dark"] .op-stat {
        background: #151A24;
        border-color: #e5e4ff0d;
        box-shadow: none;
    }

    html[data-theme="dark"] .op-stat:hover {
        border-color: rgba(255, 255, 255, .14);
    }

    html[data-theme="dark"] .op-stat-value {
        color: #fff;
    }

    html[data-theme="dark"] .op-stat-label {
        color: #9aa3b2;
    }

    /* chart cards */
    html[data-theme="dark"] .op-chart-card {
        background: #151A24;
        border-color: #e5e4ff0d;
        box-shadow: none;
    }

    html[data-theme="dark"] .op-chart-head .sub {
        color: #9aa3b2;
    }

    html[data-theme="dark"] .op-legend span {
        color: #c7cdd9;
    }

    html[data-theme="dark"] .op-donut-center b {
        color: #fff;
    }

    html[data-theme="dark"] .op-donut-center small {
        color: #9aa3b2;
    }

    /* tables (thead keeps brand #3837e5) */
    html[data-theme="dark"] .op-table-wrap {
        background: #151A24;
        border-color: #e5e4ff0d;
        box-shadow: none;
    }

    html[data-theme="dark"] .op-table tbody td,
    html[data-theme="dark"] .op-table tbody th {
        color: #e7eaf0;
        border-bottom-color: rgba(255, 255, 255, .06);
    }

    html[data-theme="dark"] .op-table tbody tr:hover {
        background: rgba(255, 255, 255, .04);
    }

    html[data-theme="dark"] .op-mini-bar {
        background: rgba(255, 255, 255, .1);
    }

    /* panels + selects */
    html[data-theme="dark"] .op-panel {
        background: #151A24;
        border-color: #e5e4ff0d;
        box-shadow: none;
    }

    html[data-theme="dark"] .op-select {
        background: #0f1420;
        border-color: #e5e4ff0d;
        color: #fff;
    }

    html[data-theme="dark"] .op-select option {
        background: #151A24;
        color: #fff;
    }

    /* calendar */
    html[data-theme="dark"] .op-calendar-card {
        background: #151A24;
        border-color: #e5e4ff0d;
        box-shadow: none;
    }

    html[data-theme="dark"] .op-empty-note {
        background: rgba(255, 255, 255, .03);
        border-color: #e5e4ff0d;
        color: #9aa3b2;
    }

    /* generic modals (HR birthday / rightModal etc.) */
    html[data-theme="dark"] .modal-content {
        background: #151A24 !important;
        border-color: #e5e4ff0d !important;
        color: #fff;
    }

    html[data-theme="dark"] .modal-content h3 {
        color: #fff !important;
    }
</style>

<div class="header op-head">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between align-items-center">
                <ul class="navbar-nav header-right main-notification align-items-center" style="gap:14px;">

                    {{-- Role switcher --}}
                    <li class="nav-item">
                        <h3 class="form-control op-role-select">
                            @if (Auth::user()->software_category == 'franchise-onrole')
                                Franchise
                            @elseif(Auth::user()->software_category == 'partner')
                                Partner
                            @else
                                Auth::user()->software_category
                            @endif
                        </h3>
                    </li>

                    <li class="nav-item" style="margin: 0 auto;">
                        <div class="countdown-wrap" id="countdown">
                            <small class="countdown-title">QUARTER 2 ENDS IN —</small>
                            <ul>
                                <li><span id="days"></span>Days</li>
                                <li><span id="hours"></span>Hours</li>
                                <li><span id="minutes"></span>Min</li>
                                <li><span id="seconds"></span>Sec</li>
                            </ul>
                        </div>
                    </li>

                    @if (Auth::user()->role == 'admin')
                        <li class="nav-item dropdown notification_dropdown">
                            <select name="admin_role" id="admin_role" class="form-control" onchange="switchRole();"
                                style="height:2.5rem" {{ Auth::user()->role == 'admin' ? '' : 'disabled' }}>
                                @foreach (CATEGORIES() as $category)
                                    <option value="{{ $category }}"
                                        {{ Auth::user()->software_category == $category ? 'selected' : '' }}>
                                        {{ ucwords($category) }}
                                    </option>
                                @endforeach
                            </select>
                        </li>
                    @endif

                    {{-- Theme toggle (default light → click dark) --}}
                    <li class="nav-item" style="margin-right: -2%;">
                        <button type="button" class="op-theme-btn" onclick="opToggleTheme()"
                            title="Toggle dark / light" aria-label="Toggle theme">
                            <svg class="op-ic-moon" viewBox="0 0 24 24" fill="none" stroke="#5857f7"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
                            </svg>
                            <svg class="op-ic-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="4" />
                                <path
                                    d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                            </svg>
                        </button>
                    </li>

                    {{-- Profile --}}
                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="{{ url(Auth::user()->profile_image) }}" alt="" />
                            <div class="header-info">
                                <span>{{ ucfirst(Auth::user()->name) }}</span>
                                <small>{{ getRoleDisplay(Auth::user()->role) }}</small>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="javascript:" onclick="addEdit('{{ url('profileSetting', [Auth::user()->id]) }}')"
                                class="dropdown-item ai-icon">
                                <i data-feather="user"></i>
                                <span class="ms-2">Profile Setting</span>
                            </a>

                            <a target="_blank"
                                href="https://chromewebstore.google.com/detail/rajpal-opc-profile-extrac/pfmmpafnjkcekkeenmjobadjlaeflmpc"
                                class="dropdown-item ai-icon">
                                <i data-feather="chrome"></i>
                                <span class="ms-2">Chrome Extension</span>
                            </a>

                            <a target="_blank"
                                href="https://chromewebstore.google.com/detail/teamleese-profile-extract/jdeihmjbngeolkdcfhmihofccofmckao"
                                class="dropdown-item ai-icon">
                                <i data-feather="chrome"></i>
                                <span class="ms-2">Naukri Chrome Extension</span>
                            </a>

                            @if (Auth::user()->role == 'admin')
                                <a href="{{ url('add-update-popup') }}" class="dropdown-item ai-icon">
                                    <i data-feather="plus-square"></i>
                                    <span class="ms-2">Update Popup</span>
                                </a>
                            @endif

                            <a href="{{ url('generate-app-password') }}" class="dropdown-item ai-icon">
                                <i data-feather="key"></i>
                                <span class="ms-2">Generate App Password</span>
                            </a>

                            <form method="POST" action="{{ route('partner.logout') }}">@csrf
                                <button type="submit" class="dropdown-item ai-icon">
                                    <i data-feather="log-out"></i>
                                    <span class="ms-2">Logout</span>
                                </button>
                            </form>

                        </div>
                    </li>

                </ul>
            </div>
        </nav>
    </div>
</div>

@if (session()->has('admin_session'))
    <a href="{{ url('back-to-admin') }}">
        <button class="a14 btn btn-primary"><i data-feather="chevron-left"></i> Back To Previous User</button>
    </a>
@endif

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<script>
    function switchRole() {
        var value = $('#admin_role').val();
        $.get("{{ url('change-admin-category') }}", {
            value: value
        }, function(result) {
            if (result == 1) {
                window.location.replace("{{ url('/dashboard') }}");
            }
        });
    }

    function addEdit(url, id) {
        $.get(url, id, function(response) {
            $('#modal-section').html(response);
            $('#rightModal').modal('show');
        });
    }

    /* ---------- theme toggle ---------- */
    function opToggleTheme() {
        var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('op-theme', next);
    }

    function getQuarterEndDate() {
        const now = new Date();
        const month = now.getMonth(); // 0-indexed

        // Q1: Jan-Mar (0-2) → ends Mar 31
        // Q2: Apr-Jun (3-5) → ends Jun 30
        // Q3: Jul-Sep (6-8) → ends Sep 30
        // Q4: Oct-Dec (9-11) → ends Dec 31

        const year = now.getFullYear();

        if (month <= 2) return new Date(year, 2, 31, 23, 59, 59); // Q1
        if (month <= 5) return new Date(year, 5, 30, 23, 59, 59); // Q2
        if (month <= 8) return new Date(year, 8, 30, 23, 59, 59); // Q3
        return new Date(year, 11, 31, 23, 59, 59); // Q4
    }

    function getCurrentQuarterLabel() {
        const month = new Date().getMonth();
        if (month <= 2) return "QUARTER 1";
        if (month <= 5) return "QUARTER 2";
        if (month <= 8) return "QUARTER 3";
        return "QUARTER 4";
    }

    function startCountdown() {
        const target = getQuarterEndDate();
        const label = getCurrentQuarterLabel();

        // Title update
        document.querySelector('.countdown-title').textContent = `${label} ENDS IN —`;

        const timer = setInterval(() => {
            const now = new Date();
            const diff = target - now;

            if (diff <= 0) {
                clearInterval(timer);
                startCountdown(); // next quarter shuru
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            document.getElementById('days').textContent = String(days).padStart(2, '0');
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
        }, 1000);
    }

    startCountdown();
</script>
