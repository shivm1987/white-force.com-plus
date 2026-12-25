<link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">

<style>
    :root {
        --dz-primary: #3F3EED;
        --dz-primary-2: #6b6bff;
        --dz-navy: #083A5E;
        --dz-border: #E5E4FF;
        --dz-hover-bg: #F7F7FF;
        --dz-text: #282836;
        --dz-icon: #2f2e79;
        --dz-w-collapsed: 76px;
        --dz-w-expanded: 272px;
    }

    .spnv7q-shell,
    .spnv7q-shell * {
        font-family: "Space Grotesk", sans-serif !important;
        box-sizing: border-box;
    }

    /* ---------- shell ----------
       !important on position/overflow/width because the external theme
       has its own rules directly on ".deznav" for exactly these three
       properties (confirmed via computed styles) — .spnv7q-shell is a
       class name it has never heard of, so nothing there can out-
       specificity us here, but !important is kept as a second layer
       of insurance since we now know these particular properties are
       the ones actually being contested. */
    .spnv7q-shell {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        height: 100vh !important;
        width: var(--dz-w-collapsed) !important;
        overflow: visible !important;
        display: flex !important;
        flex-direction: column;
        background: #fff;
        border-right: 1px solid var(--dz-border);
        transition: width .3s cubic-bezier(.4, 0, .2, 1), box-shadow .3s;
        z-index: 1000;
    }

    .spnv7q-shell:hover {
        width: var(--dz-w-expanded) !important;
        box-shadow: 16px 0 46px -16px rgba(20, 25, 55, .18);
    }

    /* ---------- profile ---------- */
    .spnv7q-profile {
        background: var(--dz-hover-bg);
        border: 1px solid var(--dz-border);
        border-radius: 12px;
        margin: 14px 12px;
        padding: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        overflow: hidden;
        flex-shrink: 0;
        transition: padding .3s;
        position: relative;
    }

    .spnv7q-shell:hover .spnv7q-profile {
        padding: 14px 16px;
    }

    .spnv7q-avatar {
        position: relative;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        flex-shrink: 0;
        background: linear-gradient(145deg, var(--dz-primary), var(--dz-primary-2));
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 15px;
    }

    .spnv7q-settings-btn {
        position: absolute;
        bottom: 8px;
        left: 40px;
        width: 17px;
        height: 17px;
        border-radius: 50%;
        background: #fff;
        border: 1px solid var(--dz-border);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .spnv7q-settings-btn i {
        color: var(--dz-primary);
        font-size: 8px;
    }

    .spnv7q-profile-text {
        min-width: 0;
        opacity: 0;
        max-width: 0;
        overflow: hidden;
        white-space: nowrap;
        transition: opacity .2s, max-width .3s;
    }

    .spnv7q-shell:hover .spnv7q-profile-text {
        opacity: 1;
        max-width: 200px;
    }

    .spnv7q-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--dz-navy) !important;
        margin: 0 0 1px;
        white-space: nowrap;
    }

    .spnv7q-name .spnv7q-hello {
        color: #497696;
        font-weight: 400;
    }

    .spnv7q-name .spnv7q-user {
        color: var(--dz-primary) !important;
    }

    .spnv7q-email {
        font-size: 12px;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .spnv7q-email span {
        color: #33B89F !important;
        font-weight: 600;
    }

    /* ---------- scroll area ---------- */
    .spnv7q-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        padding-bottom: 16px;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .spnv7q-scroll::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }

    /* ---------- section labels ---------- */
    .spnv7q-menu {
        list-style: none;
        margin: 0;
        padding: 6px 0 0;
        width: 100%;
    }

    .spnv7q-label {
        color: #9aa0b5;
        text-transform: uppercase;
        letter-spacing: .6px;
        font-size: 10.5px;
        font-weight: 700;
        padding: 14px 20px 6px;
        white-space: nowrap;
        opacity: 0;
        max-height: 0;
        overflow: hidden;
        display: none;
        transition: opacity .2s, max-height .2s;
    }

    .spnv7q-shell:hover .spnv7q-label {
        opacity: 1;
        max-height: 30px;
    }

    /* ---------- top-level items ---------- */
    .spnv7q-item {
        padding: 0 12px;
        margin: 3px auto;
        text-align: left;
        list-style: none;
        min-width: 95%;
    }

    .spnv7q-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 10px;
        color: var(--dz-text);
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: background .2s, color .2s;
        justify-content: start;
        cursor: pointer;
        width: 100%;
        ;
    }

    .spnv7q-shell:hover .spnv7q-link {
        justify-content: flex-start;
    }

    .spnv7q-ic-chip {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--dz-hover-bg);
        transition: background .2s;
    }

    .spnv7q-link svg {
        width: 13px;
        height: 13px;
        color: var(--dz-icon);
        flex-shrink: 0;
        transition: color .2s;
    }

    .spnv7q-item:hover>.spnv7q-link:not(.spnv7q-current) .spnv7q-ic-chip {
        background: #fff;
    }

    .spnv7q-item:hover>.spnv7q-link:not(.spnv7q-current) svg {
        color: var(--dz-primary);
    }

    .spnv7q-item:hover>.spnv7q-link:not(.spnv7q-current) {
        color: var(--dz-primary);
    }

    .spnv7q-text {
        white-space: nowrap;
        opacity: 0;
        max-width: 0;
        overflow: hidden;
        transition: opacity .2s ease .05s, max-width .3s;
    }

    .spnv7q-shell:hover .spnv7q-text {
        opacity: 1;
        max-width: 190px;
    }

    /* dropdown chevron (only meaningful once expanded) */
    .spnv7q-chevron {
        margin-left: auto;
        font-size: 11px;
        color: var(--dz-icon);
        flex-shrink: 0;
        opacity: 0;
        transition: opacity .2s, transform .3s, color .2s;
    }

    .spnv7q-shell:hover .spnv7q-chevron {
        opacity: .6;
    }

    .spnv7q-item.spnv7q-open>.spnv7q-link .spnv7q-chevron {
        transform: rotate(90deg);
        opacity: 1;
    }

    .spnv7q-item.spnv7q-open>.spnv7q-link:not(.spnv7q-current) .spnv7q-chevron {
        color: var(--dz-primary);
    }

    /* ---------- current-page highlight (server-computed via Request::is()) ---------- */
    .spnv7q-link.spnv7q-current {
        background: linear-gradient(135deg, var(--dz-primary), var(--dz-primary-2));
        color: #fff !important;
        box-shadow: 0 10px 20px -10px rgba(63, 62, 237, .6);
    }

    .spnv7q-link.spnv7q-current svg {
        color: #fff;
    }

    .spnv7q-link.spnv7q-current .spnv7q-ic-chip {
        background: rgba(255, 255, 255, .2);
    }

    .spnv7q-link.spnv7q-current .spnv7q-chevron {
        color: #fff !important;
        opacity: 1;
    }

    /* a section the user has clicked open */
    .spnv7q-item.spnv7q-open>.spnv7q-link:not(.spnv7q-current) {
        background: var(--dz-hover-bg);
        color: var(--dz-primary);
    }

    .spnv7q-item.spnv7q-open>.spnv7q-link:not(.spnv7q-current) svg {
        color: var(--dz-primary);
    }

    .spnv7q-item.spnv7q-open>.spnv7q-link:not(.spnv7q-current) .spnv7q-ic-chip {
        background: #fff;
    }

    /* ---------- submenu ---------- */
    .spnv7q-submenu {
        max-height: 0;
        overflow: hidden;
        opacity: 0;
        padding: 0 0 0 20px;
        margin: 0;
        list-style: none;
        transition: max-height .32s cubic-bezier(.4, 0, .2, 1), opacity .25s ease;
    }

    .spnv7q-submenu.spnv7q-visible {
        opacity: 1;
        padding: 4px 0 8px 20px;
    }

    .spnv7q-shell:not(:hover) .spnv7q-submenu {
        max-height: 0 !important;
        opacity: 0 !important;
        visibility: hidden;
        pointer-events: none;
    }

    .spnv7q-submenu-head {
        color: #9aa0b5 !important;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 8px 20px 4px;
        margin: 0;
        white-space: nowrap;
    }

    .spnv7q-subitem {
        margin: 0 12px;
        list-style: none;
    }

    .spnv7q-subitem a {
        display: block;
        padding: 8px 14px;
        border-radius: 8px;
        color: var(--dz-text);
        font-size: 12.8px;
        font-weight: 400;
        text-decoration: none;
        transition: background .2s, color .2s;
        white-space: nowrap;
    }

    .spnv7q-subitem a:hover,
    .spnv7q-subitem a.spnv7q-current {
        background: var(--dz-hover-bg);
        color: var(--dz-primary);
    }

    /* ---------- AI Options star badge ---------- */
    .spnv7q-ai-section {
        position: relative;
    }

    .spnv7q-star-badge {
        position: relative;
        margin-left: 6px;
        font-size: 9px;
        border-radius: 30px;
        color: #a37d12;
        font-weight: 500;
        width: 20px;
        height: 20px;
        border: 2px solid #9772074a;
        background: #f1b7100f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    html[data-theme="dark"] .spnv7q-star-badge {
        color: #f1b710;
        border-color: #f1b7104a;
        background: #f1b7100f;
    }

    .spnv7q-star-badge svg {
        width: 11px !important;
        color: #e0b212 !important;
        height: 11px !important;
        margin: 0 !important;
    }

    .spnv7q-shell:not(:hover) .spnv7q-star-badge {
        display: none;
    }

    #spnv7qMenu {
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 86%;
        overflow-y: auto;
        justify-content: start;
        overflow-x: hidden;
    }

    #spnv7qMenu::-webkit-scrollbar {
        width: 1px;
    }

    /* Scrollbar track */
    #spnv7qMenu::-webkit-scrollbar-track {
        background: transparent;
    }

    #spnv7qMenu::-webkit-scrollbar-thumb {
        background: #edf2f9;
        border-radius: 10px;
    }


    .scrollWave {
        display: flex;
        align-items: end;
    }

    .deznav {
        z-index: 88;
    }
</style>


<div class="deznav spnv7q-shell">


    <div class="spnv7q-scroll" style="scrollWave;display: flex;
    align-items: end;">
        <ul class="spnv7q-menu" id="spnv7qMenu">

            <li class="spnv7q-label">Dashboard</li>
            <li class="spnv7q-item">
                <a class="spnv7q-link" href="{{ url('dashboard') }}">
                    <span class="spnv7q-ic-chip"><i data-feather="home"></i></span>
                    <span class="spnv7q-text">Dashboard</span>
                </a>
            </li>

            <li class="spnv7q-label">AI Options</li>
            <li class="spnv7q-item">

                <a class="spnv7q-link spnv7q-toggle" href="javascript:void()">
                    <span class="spnv7q-ic-chip"><i data-feather="cast"></i></span>
                    <span class="spnv7q-text spnv7q-ai-section">AI Options <span class="spnv7q-star-badge"><i
                                class="fa-solid fa-star"></i></span></span>
                    <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                </a>

                <ul class="spnv7q-submenu">
                    <li class="spnv7q-submenu-head">AI Section</li>
                    <li class="spnv7q-subitem"><a href="{{ url('multiple_resume_matching_list') }}">Multiple Resume
                            Matching</a></li>
                    <li class="spnv7q-subitem"><a href="{{ url('sync_email_attachments') }}">Sync Email Attachments</a>
                    </li>
                    @if (Auth::user()->id == 55)
                        <li class="spnv7q-subitem"><a href="{{ url('bulk-whatsapp') }}">Bulk WhatsApp</a></li>
                    @endif
                    <li class="spnv7q-subitem"><a href="{{ url('wira-ai/reports') }}">All Call Report</a></li>
                    <li class="spnv7q-subitem"><a href="{{ url('wira-ai/alloted-calls') }}">All Call Report</a></li>
                </ul>

            </li>

            <li class="spnv7q-label">Users</li>
            <li class="spnv7q-item">
                <a class="spnv7q-link spnv7q-toggle href="javascript:void()">
                    <span class="spnv7q-ic-chip"><i data-feather="users"></i></span>
                    <span class="spnv7q-text">Manage Team</span>
                    <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                </a>
                <ul class="spnv7q-submenu">
                    <li class="spnv7q-submenu-head">User Section</li>
                    <li class="spnv7q-subitem"><a href="{{ route('user.index') }}">My Team</a></li>
                    @if (in_array(Auth::user()->role, ['admin', 'business_head', 'general_manager', 'senior_manager']))
                        <li class="spnv7q-subitem"><a href="{{ route('user.create') }}">Add New User</a></li>
                    @elseif(Auth::user()->id = 1031)
                        <li class="spnv7q-subitem"><a href="{{ route('user.create') }}">Add New User</a></li>
                    @endif
                </ul>
            </li>



            @if (
                (!in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition']) &&
                    Auth::user()->software_category == 'franchise-onrole') ||
                    Auth::user()->id == 1031)
                <li class="spnv7q-label">Client Section</li>
                <li class="spnv7q-item">
                    <a class="spnv7q-link spnv7q-toggle" href="javascript:void()">
                        <span class="spnv7q-ic-chip"><i data-feather="briefcase"></i></span>
                        <span class="spnv7q-text">Client Section</span>
                        <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                    </a>
                    <ul class="spnv7q-submenu">
                        <li class="spnv7q-submenu-head">Client Section</li>
                        <li class="spnv7q-subitem"><a href="{{ route('client.index') }}">Client's List</a></li>
                        <li class="spnv7q-subitem"><a href="{{ route('client.create') }}">Add New Client</a></li>
                        <li class="spnv7q-submenu-head">HR Section</li>
                        <li class="spnv7q-subitem"><a href="{{ route('hr.index') }}">Client's HR List</a></li>
                        <li class="spnv7q-subitem"><a href="{{ route('hr.create') }}">Add New HR</a></li>
                        <li class="spnv7q-subitem"><a href="{{ url('birthday-wishes') }}">BirthdayWishes</a></li>
                    </ul>
                </li>
            @endif

            {{-- <li class="spnv7q-label">Positions Section</li>
            <li class="spnv7q-item">
                <a class="spnv7q-link {{ Request::is('position*') ? 'spnv7q-current' : '' }}"
                    href="{{ url('position') }}">
                    <span class="spnv7q-ic-chip"><i data-feather="layout"></i></span>
                    <span class="spnv7q-text">Requirement List</span>
                </a>
                <ul class="spnv7q-submenu">
                    <li class="spnv7q-submenu-head">Position Status/li>
                    <li class="spnv7q-subitem"><a href="{{ url('position-status-report') }}">Position Status</a></li>
                </ul>
            </li> --}}


            <li class="spnv7q-label">Positions Section</li>
            <li class="spnv7q-item">
                <a class="spnv7q-link spnv7q-toggle {{ Request::is('position*') ? 'spnv7q-current' : '' }}"
                    href="javascript:void()">
                    <span class="spnv7q-ic-chip"><i data-feather="user-plus"></i></span>
                    <span class="spnv7q-text">Requirement List</span>
                    <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                </a>
                <ul class="spnv7q-submenu">
                    <li class="spnv7q-submenu-head">Requirement List</li>
                    <li class="spnv7q-subitem"><a href="{{ url('position') }}">Requirement List</a></li>
                    <li class="spnv7q-subitem"><a href="{{ url('position-status-report') }}">Position Status</a></li>
                </ul>
            </li>





            <li class="spnv7q-label">Candidate Section</li>
            <li class="spnv7q-item">
                <a class="spnv7q-link spnv7q-toggle" href="javascript:void()">
                    <span class="spnv7q-ic-chip"><i data-feather="user-plus"></i></span>
                    <span class="spnv7q-text">Candidate Section</span>
                    <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                </a>
                <ul class="spnv7q-submenu">
                    <li class="spnv7q-submenu-head">Candidate Section</li>
                    <li class="spnv7q-subitem"><a href="{{ route('candidate.index') }}">Candidate's List</a></li>
                    <li class="spnv7q-subitem"><a href="{{ route('candidate.create') }}">Add Candidate</a></li>
                    <li class="spnv7q-subitem"><a href="{{ route('generate.lead') }}">Generate Lead</a></li>
                </ul>
            </li>

            <li class="spnv7q-label">Sheet Section</li>
            <li class="spnv7q-item">
                <a class="spnv7q-link spnv7q-toggle" href="javascript:void()">
                    <span class="spnv7q-ic-chip"><i data-feather="phone-call"></i></span>
                    <span class="spnv7q-text">Sheet Section</span>
                    <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                </a>

                <ul class="spnv7q-submenu">
                    <li class="spnv7q-subitem"><a href="{{ url('partner_sheet_view') }}">Calling Sheet</a></li>
                    <li class="spnv7q-subitem"><a href="{{ url('partner_sheet_view_list') }}">Report</a></li>
                </ul>
            </li>
            @if (
                !in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition']) &&
                    Auth::user()->software_category == 'franchise-onrole')
                <li class="spnv7q-label">Report Section</li>
                <li class="spnv7q-item">
                    <a class="spnv7q-link spnv7q-toggle" href="javascript:void()">
                        <span class="spnv7q-ic-chip"><i data-feather="folder-plus"></i></span>
                        <span class="spnv7q-text">Report Section</span>
                        <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                    </a>
                    <ul class="spnv7q-submenu">
                        <li class="spnv7q-submenu-head">Report Section</li>
                        <li class="spnv7q-subitem"><a href="{{ url('reports') }}">All Reports</a></li>
                        @if (
                            !in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition']) &&
                                Auth::user()->software_category == 'franchise-onrole')
                            <li class="spnv7q-subitem"><a href="{{ route('whatsapp.monitoring.report') }}">WhatsApp
                                    Message Report</a></li>

                            <li class="spnv7q-subitem"><a href="{{ url('new-updates/add') }}">Add Update</a></li>
                        @endif
                        <li class="spnv7q-subitem"><a href="{{ url('partner-whatsapp-report') }}">Position WhatsApp
                                Report</a></li>
                        <li class="spnv7q-subitem"><a href="{{ route('position.email.report') }}">Position Email
                                Report</a></li>
                        <li class="spnv7q-subitem"><a href="{{ url('new-updates') }}">Update Report</a></li>
                        <a href="{{ route('franchise.performance') }}"><i class="fa-solid fa-chart-line"></i>
                            Franchise Performance</a>
                    </ul>
                </li>
            @endif
            @if (Auth::user()->role != 'manager' ||
                    Auth::user()->role != 'assistant-manager' ||
                    Auth::user()->role != 'talent-acquisition')
                <li class="spnv7q-label">Work History</li>
                <li class="spnv7q-item">
                    <a class="spnv7q-link" href="{{ url('Work-history') }}">
                        <span class="spnv7q-ic-chip"><i data-feather="folder-plus"></i></span>
                        <span class="spnv7q-text">Work History</span>
                    </a>
                </li>
            @endif
            <li class="spnv7q-label">Our Facilities</li>

            <li class="spnv7q-item">

                <a class="spnv7q-link spnv7q-toggle" href="javascript:void(0)">
                    <span class="spnv7q-ic-chip"><i data-feather="folder-plus"></i></span>
                    <span class="spnv7q-text">Our Facilities</span>
                    <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                </a>

                <ul class="spnv7q-submenu">
                    <li class="spnv7q-submenu-head">Our Facilities</li>
                    <li class="spnv7q-subitem"><a href="{{ route('facilities.index') }}">All Facilities</a></li>
                    <li class="spnv7q-subitem"><a href="{{ route('facilities.wira') }}">WIRA AI Chatbot</a></li>
                    <li class="spnv7q-subitem"><a href="{{ route('facilities.database') }}">Database Access</a></li>
                    <li class="spnv7q-subitem"><a href="{{ route('facilities.bulk-mailing') }}">Bulk Mailing</a></li>
                    <li class="spnv7q-subitem"><a href="{{ route('facilities.bulk-whatsapp') }}">Bulk WhatsApp</a>
                    </li>
                    <li class="spnv7q-subitem"><a href="{{ route('facilities.email-sync') }}">Email Sync</a></li>
                    <li class="spnv7q-subitem"><a href="{{ route('facilities.resume-matching') }}">Resume
                            Matching</a></li>
                    <li class="spnv7q-subitem"><a href="{{ route('facilities.govt-tenders') }}">Government
                            Tenders</a></li>
                </ul>

            </li>

            @if (Auth::user()->role == 'admin' || Auth::user()->software_category == 'franchise-onrole')
                <li class="spnv7q-label">Allotment/Recharge</li>
                <li class="spnv7q-item">
                    <a class="spnv7q-link spnv7q-toggle" href="javascript:void(0)">
                        <span class="spnv7q-ic-chip"><i data-feather="folder-plus"></i></span>
                        <span class="spnv7q-text">Allotment/Recharge</span>
                        <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                    </a>
                    <ul class="spnv7q-submenu">
                        <li class="spnv7q-submenu-head">Allotment1</li>
                        <li class="spnv7q-subitem">
                            <a href="javascript:void(0)" onclick="packageP('{{ url('package-page') }}')">Price</a>
                        </li>
                        <li class="spnv7q-subitem"><a href="{{ url('recharge-page') }}">Approved by Manager</a></li>
                        <li class="spnv7q-subitem"><a href="{{ url('allocate') }}">Data Allocate</a></li>
                        <li class="spnv7q-subitem"><a href="{{ url('report') }}">Allocation Report</a></li>
                        <li class="spnv7q-subitem"><a href="{{ url('partner/reports/recharge') }}">Recharge
                                Report</a></li>
                    </ul>
                </li>
            @endif
            @if (Auth::user()->software_category == 'partner')
                <li class="spnv7q-label">Reports</li>
                <li class="spnv7q-item">
                    <a class="spnv7q-link spnv7q-toggle" href="javascript:void(0)">
                        <span class="spnv7q-ic-chip"><i data-feather="folder-plus"></i></span>
                        <span class="spnv7q-text">Reports</span>
                        <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                    </a>
                    <ul class="spnv7q-submenu">
                        <li class="spnv7q-submenu-head">Allotment</li>
                        <li class="spnv7q-subitem">
                            <a href="javascript:void(0)" onclick="packageP('{{ url('package-page') }}')">Recharge Now
                                User</a>
                        </li>
                        <li class="spnv7q-subitem"><a href="{{ url('report') }}">Allocation Report</a></li>

                    </ul>
                </li>
            @endif

            @if (
                !in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition']) &&
                    Auth::user()->software_category == 'franchise-onrole')
                <li class="spnv7q-label">Performance</li>
                <li class="spnv7q-item">
                    <a class="spnv7q-link spnv7q-toggle" href="javascript:void(0)">
                        <span class="spnv7q-ic-chip"><i data-feather="folder-plus"></i></span>
                        <span class="spnv7q-text">Top Performance</span>
                        <i class="fa-solid fa-chevron-right spnv7q-chevron"></i>
                    </a>
                    <ul class="spnv7q-submenu">
                        <li class="spnv7q-submenu-head">performance</li>
                        <li class="spnv7q-subitem"><a href="{{ url('performance/franchise-list') }}">Franchise
                                list</a>
                        </li>
                        {{-- <li class="spnv7q-subitem"><a href="{{ url('performance/work-history') }}">Custom Report</a></li> --}}
                        <li class="spnv7q-subitem"><a href="{{ url('performance/three-month-analysis') }}">Three
                                Month
                                Progress</a></li>
                        @if (Auth::user()->role != 'manager' ||
                                Auth::user()->role != 'assistant-manager' ||
                                Auth::user()->role != 'talent-acquisition')
                            <li class="spnv7q-subitem"><a href="{{ url('performance/joining-report') }}">Work History
                                    User
                                    Wise</a></li>
                            <li class="spnv7q-subitem"><a href="{{ url('franchise-user-report') }}">Franchise
                                    Report</a></li>
                        @endif
                    </ul>
                </li>
            @endif
        </ul>
    </div>
</div>


<div class="modal fade" id="packageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-0" id="packageModalBody">
            </div>
        </div>
    </div>
</div>

<script>
    function packageP(url) {
        $('#packageModalBody').html(
            '<div class="text-center p-5"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');

        var modal = new bootstrap.Modal(document.getElementById('packageModal'));
        modal.show();
        $.ajax({
            url: url,
            type: 'GET',
            success: function(response) {
                $('#packageModalBody').html(response);
            },
            error: function() {
                $('#packageModalBody').html(
                    '<div class="alert alert-danger m-3">Unable to load data.</div>'
                );
            }
        });
    }

    /* ── Sidebar collapse-to-icons / hover-to-expand ─────────────────
       Entirely "spnv7q-" namespaced (both the classes and this script's
       own querying), so nothing here can be touched by — or clash
       with — any external theme script/CSS keyed on .deznav/.metismenu/
       .mm-active/.has-arrow.

       This version goes one step further: on top of the namespaced
       CSS above, every critical property is ALSO forced via inline
       style with priority "important" from JS, and a second <style>
       tag with the same rules is injected at runtime and appended
       last in <head>. Inline-!important beats essentially anything
       an external stylesheet can do, and appending our own <style>
       tag last means that even in an exact specificity+importance
       tie, source order gives us the win. If the sidebar still isn't
       behaving after this, the cause is almost certainly something
       outside this partial entirely (a wrapping element with its own
       overflow, or this file not actually being the one loaded) —
       the console.log at the bottom confirms whether this script
       even ran, which is the fastest way to tell the two apart. --- */
    (function() {
        try {
            var shell = document.querySelector('.spnv7q-shell');
            if (!shell) {
                console.error('[spnv7q] .spnv7q-shell not found.');
                return;
            }

            var scroller = shell.querySelector('.spnv7q-scroll');
            var items = Array.from(shell.querySelectorAll('.spnv7q-menu > .spnv7q-item'));

            function force(el, prop, val) {
                if (el) el.style.setProperty(prop, val, 'important');
            }

            function openSection(item) {
                var ul = item.querySelector(':scope > .spnv7q-submenu');
                if (!ul) return; // plain link, nothing to open
                item.classList.add('spnv7q-open');
                ul.classList.add('spnv7q-visible');
                force(ul, 'max-height', ul.scrollHeight + 'px');
                force(ul, 'opacity', '1');
                force(ul, 'visibility', 'visible');
                force(ul, 'pointer-events', 'auto');
            }

            function closeSection(item) {
                var ul = item.querySelector(':scope > .spnv7q-submenu');
                if (!ul) return;
                item.classList.remove('spnv7q-open');
                force(ul, 'max-height', '0px');
                force(ul, 'opacity', '0');
                force(ul, 'visibility', 'hidden');
                force(ul, 'pointer-events', 'none');
                ul.classList.remove('spnv7q-visible');
            }

            function closeAllSections() {
                items.forEach(closeSection);
            }

            function remeasureOpenSection() {
                var openItem = shell.querySelector('.spnv7q-menu > .spnv7q-item.spnv7q-open');
                if (openItem) openSection(openItem);
            }

            function applyCollapsed() {
                force(shell, 'width', '76px');
                force(shell, 'position', 'fixed');
                force(shell, 'top', '0');
                force(shell, 'left', '0');
                force(shell, 'height', '100vh');
                force(shell, 'overflow', 'visible');
                shell.querySelectorAll('.spnv7q-text, .spnv7q-label').forEach(function(el) {
                    force(el, 'opacity', '0');
                    force(el, 'max-width', '0');
                });
                // Critical fix: a submenu opened while hovering was previously
                // left forced-visible (inline !important) with nothing to ever
                // close it again — it just sat there, mis-aligned, inside the
                // 76px collapsed rail. Collapsing the shell now always closes
                // whatever section was open too.
                closeAllSections();
            }

            function applyExpanded() {
                force(shell, 'width', '272px');
                shell.querySelectorAll('.spnv7q-text').forEach(function(el) {
                    force(el, 'opacity', '1');
                    force(el, 'max-width', '190px');
                });
                shell.querySelectorAll('.spnv7q-label').forEach(function(el) {
                    force(el, 'opacity', '1');
                    force(el, 'max-height', '30px');
                });
            }
            if (scroller) {
                force(scroller, 'overflow-y', 'auto');
                force(scroller, 'overflow-x', 'hidden');
                force(scroller, 'scrollbar-width', 'none');
            }

            applyCollapsed();
            shell.addEventListener('mouseenter', applyExpanded);
            shell.addEventListener('mouseleave', applyCollapsed);

            items.forEach(function(item) {
                var link = item.querySelector(':scope > .spnv7q-link.spnv7q-toggle');
                var ul = item.querySelector(':scope > .spnv7q-submenu');
                if (!link || !ul) return; // plain link item — let it navigate normally

                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (item.classList.contains('spnv7q-open')) {
                        closeSection(item);
                        return;
                    }
                    items.forEach(function(el) {
                        if (el !== item) closeSection(el);
                    });
                    openSection(item);
                });
            });

            shell.addEventListener('mouseenter', function() {
                setTimeout(remeasureOpenSection, 310);
            });


            var runtimeCss = document.createElement('style');
            runtimeCss.setAttribute('data-spnv7q-runtime', 'true');
            runtimeCss.textContent =
                '.spnv7q-scroll::-webkit-scrollbar{display:none!important;width:0!important;height:0!important;}' +
                '.spnv7q-scroll{scrollbar-width:none!important;-ms-overflow-style:none!important;}';
            document.head.appendChild(runtimeCss);

            console.log('[spnv7q] sidebar initialized OK — ' + items.length + ' top-level items.');
        } catch (err) {
            console.error('[spnv7q] sidebar init failed:', err);
        }
    })();
</script>
