<style>
    .content-body .container {
        margin-top: 40px;
        padding-right: 0px;
        padding-left: 0px;
    }

    .wf-job-card {
        max-width: 950px;
        margin: 40px auto;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(60, 80, 180, 0.08);
        padding: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transition: box-shadow 0.2s, transform 0.2s;
        position: relative;
    }

    .wf-job-card:hover,
    .wf-job-card:focus-within {
        box-shadow: 0 8px 32px rgba(60, 80, 180, 0.18);
        transform: translateY(-4px) scale(1.01);
    }

    .wf-job-card-main {
        display: flex;
        padding: 32px 32px 32px 32px;
        gap: 32px;
        background: linear-gradient(90deg, #f6faff 60%, #eaf3ff 100%);
    }

    .wf-job-card-profile {
        width: 260px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
    }

    .wf-job-card-logo {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #e0e7ff;
    }

    .wf-job-card-title {
        font-size: 1.25em;
        font-weight: 700;
        color: #2d3a5a;
        text-align: center;
        margin-bottom: 2px;
    }

    .company {
        font-size: 1em;
        color: #7b8bb7;
        text-align: center;
        margin-bottom: -20px;
    }

    .job-meta {
        font-size: 0.98em;
        color: #4e5d78;
        text-align: center;
        margin-bottom: 8px;
    }

    .wf-job-card-actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .wf-job-card-btn {
        padding: 8px 22px;
        border-radius: 24px;
        border: 1.5px solid #ff7a59;
        background: #fff;
        color: #ff7a59;
        font-weight: 600;
        font-size: 1em;
        cursor: pointer;
        transition: background 0.18s, color 0.18s, box-shadow 0.18s, transform 0.18s;
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
        box-shadow: 0 2px 8px rgba(255, 122, 89, 0.08);
        outline: none;
    }

    .wf-job-card-btn.wf-primary {
        background: linear-gradient(90deg, #ff7a59 60%, #ffb199 100%);
        color: #fff;
        border: none;
        box-shadow: 0 4px 16px rgba(255, 122, 89, 0.13);
    }

    .wf-job-card-btn:hover,
    .wf-job-card-btn:focus {
        background: #ff7a59;
        color: #fff;
        transform: translateY(-2px) scale(1.04);
        box-shadow: 0 6px 18px rgba(255, 122, 89, 0.18);
    }

    .wf-job-card-btn.wf-primary:hover,
    .wf-job-card-btn.wf-primary:focus {
        background: linear-gradient(90deg, #ff7a59 80%, #ffb199 100%);
        color: #fff;
        transform: translateY(-2px) scale(1.06);
        box-shadow: 0 8px 24px rgba(255, 122, 89, 0.22);
    }

    .wf-job-card-stats {
        flex: 1;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .wf-job-card-stat:nth-child(4) {
        grid-column: span 1;
    }

    .wf-job-card-stat:nth-child(5) {
        grid-column: span 2;
    }

    .wf-job-card-stat {
        border-radius: 12px;
        padding: 22px 0 18px 22px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(60, 80, 180, 0.04);
        position: relative;
        transition: box-shadow 0.2s, transform 0.2s;
        cursor: pointer;
    }

    .wf-job-card-stat:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12), 0 1.5px 6px rgba(0, 0, 0, 0.10);
        transform: translateY(-3px) scale(1.03);
        z-index: 1;
    }

    .wf-green {
        background: linear-gradient(90deg, #eaffea 60%, #b6f5c3 100%);
    }

    .wf-yellow {
        background: linear-gradient(90deg, #fffbe6 60%, #ffe6a7 100%);
    }

    .wf-red {
        background: linear-gradient(90deg, #ffeaea 60%, #ffb6b6 100%);
    }

    .wf-blue {
        background: linear-gradient(90deg, #e6f0ff 60%, #b6d6ff 100%);
    }

    .wf-purple {
        background-image:
            url('https://media.gettyimages.com/id/1382269943/photo/group-of-diverse-business-people-on-panel-discussion.webp?s=2048x2048&w=gi&k=20&c=_vJU_1Rp2aD2b5vR-B8aIy-q9Bn9LVjAPF3F7N3QAU4='),
            url('data:image/svg+xml,<svg width="120" height="120" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="dots" width="40" height="40" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.15)"/></pattern><radialGradient id="grad"><stop offset="0%" stop-color="rgba(255,255,255,0.2)"/><stop offset="100%" stop-color="rgba(255,255,255,0)"/></radialGradient></defs><rect width="120" height="120" fill="url(%23dots)"/><circle cx="60" cy="60" r="50" fill="url(%23grad)"/></svg>'),
            linear-gradient(135deg, rgba(147, 51, 234, 0.55) 0%, rgba(168, 85, 247, 0.5) 50%, rgba(192, 132, 252, 0.45) 100%);
        background-size: cover, 120px 120px, cover;
        background-position: center, center, center;
        background-repeat: no-repeat, repeat, no-repeat;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(147, 51, 234, 0.25);
        -webkit-backface-visibility: hidden;
        backface-visibility: hidden;
        transform: translateZ(0);
        will-change: transform;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .wf-purple:hover {
        transform: translateY(-6px) translateZ(0) scale(1.02);
        box-shadow: 0 12px 32px rgba(147, 51, 234, 0.4), 0 4px 16px rgba(147, 51, 234, 0.3);
        background-size: 110%, 120px 120px, cover;
    }

    .wf-purple:hover::after {
        background: linear-gradient(135deg, rgba(147, 51, 234, 0.35) 0%, rgba(168, 85, 247, 0.3) 50%, rgba(192, 132, 252, 0.25) 100%);
    }

    .wf-purple::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
        z-index: 0;
    }

    .wf-purple::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(147, 51, 234, 0.4) 0%, rgba(168, 85, 247, 0.35) 50%, rgba(192, 132, 252, 0.3) 100%);
        z-index: 0;
    }

    @keyframes rotate {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .wf-purple>* {
        position: relative;
        z-index: 1;
    }

    .wf-purple .wf-job-card-stat-icon {
        opacity: 0.2;
        color: rgba(255, 255, 255, 0.9);
        transition: all 0.3s ease;
    }

    .wf-purple:hover .wf-job-card-stat-icon {
        opacity: 0.3;
        transform: scale(1.1) rotate(5deg);
        filter: drop-shadow(0 4px 8px rgba(147, 51, 234, 0.4));
    }

    .wf-job-card-stat-value {
        font-size: 2.1em;
        font-weight: 700;
        margin-bottom: 2px;
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    }

    .wf-job-card-stat-label {
        font-size: 1.05em;
        font-weight: 500;
        color: #4e5d78;
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    }

    .wf-job-card-stat-icon {
        position: absolute;
        right: 18px;
        bottom: 10px;
        font-size: 2.5em;
        opacity: 0.13;
    }

    .wf-green .wf-job-card-stat-value {
        color: #2ecc40;
    }

    .wf-yellow .wf-job-card-stat-value {
        color: #ffb300;
    }

    .wf-red .wf-job-card-stat-value {
        color: #ff3b3b;
    }

    .wf-blue .wf-job-card-stat-value {
        color: #3498db;
    }

    .wf-purple .wf-job-card-stat-value {
        color: #ffffff;
        text-shadow: 0 2px 8px rgba(147, 51, 234, 0.4), 0 1px 4px rgba(0, 0, 0, 0.3);
        transition: text-shadow 0.3s ease;
    }

    .wf-purple:hover .wf-job-card-stat-value {
        text-shadow: 0 4px 16px rgba(147, 51, 234, 0.6), 0 2px 8px rgba(0, 0, 0, 0.4), 0 0 24px rgba(147, 51, 234, 0.3);
    }

    .wf-green .wf-job-card-stat-label {
        color: #2ecc40;
    }

    .wf-yellow .wf-job-card-stat-label {
        color: #ffb300;
    }

    .wf-red .wf-job-card-stat-label {
        color: #ff3b3b;
    }

    .wf-blue .wf-job-card-stat-label {
        color: #3498db;
    }

    .wf-purple .wf-job-card-stat-label {
        color: rgba(255, 255, 255, 0.95);
        text-shadow: 0 1px 4px rgba(147, 51, 234, 0.3), 0 1px 2px rgba(0, 0, 0, 0.2);
        font-weight: 600;
        transition: text-shadow 0.3s ease;
    }

    .wf-purple:hover .wf-job-card-stat-label {
        text-shadow: 0 2px 8px rgba(147, 51, 234, 0.5), 0 1px 4px rgba(0, 0, 0, 0.3), 0 0 12px rgba(147, 51, 234, 0.2);
    }

    .wf-job-card-bottom {
        border-top: 1.5px dashed #e0e7ff;
        padding: 18px 32px 18px 32px;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        background: rgba(230, 240, 255, 0.25);
    }

    .wf-job-card-info {
        min-width: 120px;
        margin-bottom: 8px;
    }

    .wf-job-card-info-label {
        font-size: 0.98em;
        color: #7b8bb7;
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    }

    .wf-job-card-info-value {
        font-size: 1.08em;
        font-weight: 600;
        color: #2d3a5a;
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
    }

    .wf-job-card-menu {
        position: absolute;
        top: 0;
        right: -260px;
        width: 260px;
        height: 100%;
        max-height: 100vh;
        overflow-y: auto;
        background: linear-gradient(135deg, #f8faff 60%, #e3f0ff 100%);
        box-shadow: 0 8px 32px 0 rgba(60, 80, 180, 0.18), 0 1.5px 6px rgba(60, 80, 180, 0.10);
        border-radius: 0 18px 18px 0;
        padding: 18px 10px 30px 10px;
        transition: right 0.35s cubic-bezier(.4, 2, .6, 1), opacity 0.2s, box-shadow 0.25s, transform 0.25s;
        opacity: 0;
        z-index: 100;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        border-left: 3px solid #ff7a59;
        backdrop-filter: blur(6px);
        transform: scale(0.98);
        box-sizing: border-box;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .wf-job-card-menu::-webkit-scrollbar {
        display: none;
    }

    .wf-job-card-menu.wf-open {
        right: 0;
        opacity: 1;
        box-shadow: 0 16px 48px 0 rgba(60, 80, 180, 0.22), 0 4px 16px rgba(255, 122, 89, 0.10);
        transform: scale(1.03);
        pointer-events: auto;
    }

    .wf-job-card-menu-btn {
        position: absolute;
        top: 18px;
        right: 18px;
        z-index: 110;
        background: #fff;
        border: none;
        border-radius: 50%;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(60, 80, 180, 0.10);
        cursor: pointer;
        transition: background 0.15s, box-shadow 0.18s;
    }

    .wf-job-card-menu-btn:hover {
        background: #f8faff;
        box-shadow: 0 4px 16px rgba(60, 80, 180, 0.13);
    }

    .wf-job-card-menu-btn .fa-ellipsis-v {
        font-size: 1.3em;
        color: #ff7a59;
    }

    .wf-job-card-wf-job-card-menu-backdrop {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(60, 80, 180, 0.08);
        z-index: 99;
    }

    .wf-job-card-menu.open~.wf-job-card-wf-job-card-menu-backdrop {
        display: block;
    }

    .wf-job-card-menu ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .wf-job-card-menu li {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        font-weight: 500;
        color: #ff7a59;
        cursor: pointer;
        font-size: 0.97em;
        border-radius: 6px;
        padding: 5px 7px 5px 7px;
        transition: background 0.18s, color 0.15s, box-shadow 0.18s, transform 0.18s, opacity 0.3s;
        opacity: 0;
        transform: translateX(20px);
    }

    .wf-job-card-menu li:last-child {
        margin-bottom: 0;
    }

    .wf-job-card:hover .wf-job-card-menu li,
    .wf-job-card:focus-within .wf-job-card-menu li {
        opacity: 1;
        transform: translateX(0);
        transition-delay: 0.12s;
    }

    .wf-job-card-menu li:hover {
        background: #fff3ed;
        color: #2d3a5a;
        box-shadow: 0 2px 8px rgba(255, 122, 89, 0.08);
        transform: scale(1.04);
    }

    .wf-job-card-menu hr {
        margin: 8px 0 8px 0;
        border: none;
        border-top: 1px solid #e0e7ff;
    }

    .wf-job-card-menu .wf-menu-icon {
        font-size: 1em;
        width: 18px;
        text-align: center;
        color: #ff7a59;
        flex-shrink: 0;
        transition: color 0.15s;
    }

    .wf-job-card-menu li:hover .wf-menu-icon {
        color: #2d3a5a;
    }

    .wf-job-card-ribbon {
        position: absolute;
        top: 0;
        left: 0;
        z-index: 120;
        background: linear-gradient(90deg, #ff7a59 60%, #ffb199 100%);
        color: #fff;
        font-size: 1.08em;
        font-weight: 800;
        padding: 10px 32px 10px 44px;
        border-radius: 0 0 18px 0;
        box-shadow: 0 4px 16px rgba(255, 122, 89, 0.18), 0 2px 8px rgba(60, 80, 180, 0.10);
        border-left: 4px solid #fff;
        border-bottom: 4px solid #fff;
        transform: translateY(-12px) translateX(-24px) rotate(-12deg);
        letter-spacing: 2px;
        pointer-events: none;
        text-shadow: 0 2px 6px rgba(60, 80, 180, 0.18), 0 1px 2px #b94e2c;
        box-sizing: border-box;
        text-align: left;
        height: 50px;
        width: 20%;
    }

    .wf-job-card-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 200;
    }

    .wf-job-card-status {
        font-size: 2em;
        font-weight: 700;
        text-align: center;
    }

    .wf-closed {
        color: #ff451b;
    }

    .wf-hold {
        color: #8ccf24;
    }

    @media (max-width: 1024px) {
        .wf-job-card-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .wf-job-card-stat:nth-child(4) {
            grid-column: span 1;
        }

        .wf-job-card-stat:nth-child(5) {
            grid-column: span 2;
        }
    }

    @media (max-width: 900px) {
        .wf-job-card-main {
            flex-direction: column;
            gap: 18px;
            padding: 18px 10px 0 10px;
        }

        .wf-job-card-bottom {
            flex-direction: column;
            gap: 8px;
            padding: 14px 10px;
        }

        .wf-job-card-profile {
            width: 100%;
            flex-direction: row;
            justify-content: flex-start;
            align-items: flex-start;
            gap: 12px;
        }

        .wf-job-card-stats {
            grid-template-columns: 1fr;
        }

        .wf-job-card-stat:nth-child(4) {
            grid-column: span 1;
        }

        .wf-job-card-stat:nth-child(5) {
            grid-column: span 1;
        }
    }
</style>
<style>
    /* ---------- JOB CARD STYLE (already optimized by you) ---------- */
    .content-body .container {
        margin-top: 40px;
        padding-right: 0px;
        padding-left: 0px;
    }

    .wf-job-card {
        max-width: 950px;
        margin: 40px auto;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px rgba(60, 80, 180, 0.08);
        padding: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        transition: box-shadow 0.2s, transform 0.2s;
        position: relative;
    }

    .wf-job-card:hover {
        box-shadow: 0 8px 32px rgba(60, 80, 180, 0.18);
        transform: translateY(-4px) scale(1.01);
    }

    .wf-job-card-menu {
        position: absolute;
        top: 0;
        right: -260px;
        width: 260px;
        height: 100%;
        background: linear-gradient(135deg, #f8faff 60%, #e3f0ff 100%);
        box-shadow: 0 8px 32px rgba(60, 80, 180, 0.18);
        border-radius: 0 18px 18px 0;
        padding: 18px 10px;
        transition: right 0.3s ease, opacity 0.2s;
        opacity: 0;
        display: flex;
        flex-direction: column;
        border-left: 3px solid #ff7a59;
    }

    .wf-job-card:hover .wf-job-card-menu {
        right: 0;
        opacity: 1;
    }

    .wf-job-card-menu ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .wf-job-card-menu li {
        margin-bottom: 10px;
        font-weight: 500;
        color: #ff7a59;
        cursor: pointer;
    }

    .wf-job-card-menu li:hover {
        color: #2d3a5a;
    }
</style>
{{-- @if ($position->is_close == 1)
@include('pages.position.elements.closedJobElement')
@elseif ($position->is_hold == 1)
@include('pages.position.elements.holdJobElement')
@elseif ($position->is_global == 1)
@include('pages.position.elements.globalJobElement')
@else --}}
<div class="wf-job-card container my-4 position-relative" style="position: relative;">
    {{-- <div class="wf-job-card-ribbon">
        <span class="ribbon-text"
            style="position: absolute; top: 15px; right: 70px;">GLOBAL</span>
    </div> --}}
    {{-- @if (($hideOptions ?? 0) == 0)
    <button class="wf-job-card-menu-btn" id="menuOpenBtn_{{ $position->id }}"
        aria-label="Open menu"
        style="position: absolute; top: 18px; right: 18px; z-index: 110;">
        <i class="fa fa-ellipsis-v"></i>
    </button>
    @endif --}}
    @if (($hideOptions ?? 0) == 0)
        <button class="wf-job-card-menu-btn" id="menuOpenBtn_{{ $position->id }}" aria-label="Open menu"
            style="position: absolute; top: 18px; right: 18px; z-index: 110;"
            onclick="toggleSlideMenu({{ $position->id }}, 'toggle')">
            <i class="fa fa-ellipsis-v"></i>
        </button>
    @endif
    @if (($hideOptions ?? 0) == 0)
        <div class="wf-job-card-menu" id="slideMenu_{{ $position->id }}" tabindex="-1"
            style="z-index: 999999 !important; right: -340px; opacity: 0; pointer-events:none; position: absolute; top: 0;">
            <ul style="margin-top: 10px;">
                <li><span class="wf-menu-icon"><i class="fa-solid fa-pause"></i></span>
                    <a onclick="AddNewCandidate({{ $position->id }});"
                        style="color: inherit; text-decoration: none;">Add
                        Candidate</a>
                </li>
                <li><span class="wf-menu-icon"><i class="fa-solid fa-pause"></i></span>
                    <a onclick="positionAction({{ $position->id }},'position-hold')"
                        style="color: inherit; text-decoration: none;">Hold
                        Position</a>
                </li>
                <li><span class="wf-menu-icon"><i class="fa-solid fa-lock"></i></span>
                    <a onclick="positionAction({{ $position->id }},'position-close')"
                        style="color: inherit; text-decoration: none;">Close
                        Position</a>
                </li>
                <li><span class="wf-menu-icon"><i class="fa-solid fa-pen-to-square"></i></span>
                    <a href="{{ route('position.edit', [$position->id]) }}"
                        style="color: inherit; text-decoration: none;">Edit
                        Position</a>
                </li>
                @if (Auth::user()->role == 'admin')
                    <li><span class="wf-menu-icon"><i class="fa-solid fa-trash"></i></span>
                        <a href="{{ route('position.destroy', [$position->id]) }}"
                            style="color: inherit; text-decoration: none;">Delete
                            Position</a>
                    </li>
                @endif
                <li><span class="wf-menu-icon"><i class="fa-solid fa-rotate"></i></span>
                    <a onclick='reCreatePosition({{ $position->id }})' href="javascript:void(0);"
                        style="color: inherit; text-decoration: none;">Recreate
                        Position</a>
                </li>
                <hr>

                <li><span class="wf-menu-icon"><i class="fa-solid fa-user-check"></i></span>
                    <a href="{{ url('all_responses', ['job_id' => $position->id, 'portal' => 'all', 'data' => 'response']) }}"
                        target="_blank" style="color: inherit; text-decoration: none;">Applied
                        Candidate - </a>
                    @if ($position->appliedCandidatesCount() > 0)
                        {{ $position->appliedCandidatesCount() }}
                        {{-- <i class="las la-check-circle text-success mt-2"></i> --}}
                    @endif
                </li>
                @if (Auth::user()->id == $position->created_by)
                    <li><span class="wf-menu-icon"><i class="fa-solid fa-share"></i></span>
                        <a onclick="openManagerlist({{ $position->id }});"
                            style="color: inherit; text-decoration: none;">Share
                            Position</a>
                    </li>
                @endif
                <li><span class="wf-menu-icon"><i class="fa-solid fa-users"></i></span>
                    <a href="{{ url('related_candidate', [$position->id]) }}" target="_blank"
                        style="color: inherit; text-decoration: none;">Related
                        Candidate</a>
                    {{-- <a
                    href="{{ url('new_related_candidate', [$position->id]) }}"
                    target="_blank"
                    style="color: inherit; text-decoration: none;">Related
                    Candidate</a> --}}
                </li>
                <li><span class="wf-menu-icon"><i class="fa-solid fa-file-lines"></i></span>
                    <a onclick="openJobPostingReport({{ $position->id }});"
                        style="color: inherit; text-decoration: none;">Job Posting
                        Report</a>
                </li>
                <li><span class="wf-menu-icon"><i class="fa-solid fa-plus"></i></span>
                    <a onclick="AddQuestionAnswer({{ $position->id }});"
                        style="color: inherit; text-decoration: none;">Add Interview
                        Q&A</a>
                </li>
                <li><span class="wf-menu-icon"><i class="fa-solid fa-list-check"></i></span>
                    <a onclick="portalReport({{ $position->id }});" style="color: inherit; text-decoration: none;">Job
                        Posting Status</a>
                </li>
                <li><span class="wf-menu-icon"><i class="fa-solid fa-image"></i></span>
                    <a onclick="generatePoster({{ $position->id }},'{{ $position->position_name }}', '{{ $position->city }}', '{{ $position->max_year_exp }}', '{{ $position->max_salary }}', '{{ Auth::user()->contact }}', '{{ Auth::user()->email }}');"
                        style="color: inherit; text-decoration: none;">Generate
                        Poster</a>
                </li>
                <li><span class="wf-menu-icon"><i class="fa-solid fa-globe"></i></span>
                    <a onclick="markAsGlobal({{ $position->id }})" style="color: inherit; text-decoration: none;">Mark
                        As Global</a>
                </li>
            </ul>
        </div>
        <div class="wf-job-card-wf-job-card-menu-backdrop" id="slideMenuBackdrop_{{ $position->id }}"
            onclick="toggleSlideMenu({{ $position->id }}, 'close')" style="display:none;"></div>
    @endif

    <script>
        // Re-usable menu toggle function for job card menu (per position ID)
        function toggleSlideMenu(posId, action) {
            var menu = document.getElementById('slideMenu_' + posId);
            var backdrop = document.getElementById('slideMenuBackdrop_' + posId);

            if (!menu || !backdrop) return;

            if (action === 'toggle') {
                var isOpen = menu.style.right === '0px' && menu.style.opacity === '1';
                if (isOpen) {
                    // Hide
                    menu.style.right = '-340px';
                    menu.style.opacity = '0';
                    menu.style.pointerEvents = 'none';
                    backdrop.style.display = 'none';
                } else {
                    // Show
                    menu.style.right = '0px';
                    menu.style.opacity = '1';
                    menu.style.pointerEvents = 'auto';
                    backdrop.style.display = 'block';

                    // Set focus to menu for focusout detection
                    menu.focus();
                }
            } else if (action === 'close') {
                menu.style.right = '-340px';
                menu.style.opacity = '0';
                menu.style.pointerEvents = 'none';
                backdrop.style.display = 'none';
            } else if (action === 'open') {
                menu.style.right = '0px';
                menu.style.opacity = '1';
                menu.style.pointerEvents = 'auto';
                backdrop.style.display = 'block';

                // Set focus to menu for focusout detection
                menu.focus();
            }
        }

        // Hide the menu if focus moves outside the sidebar (side menu)
        document.addEventListener('DOMContentLoaded', function() {
            var menu = document.getElementById('slideMenu_{{ $position->id }}');
            if (menu) {
                // using focusout because menu keeps focus with tab navigation
                menu.addEventListener('focusout', function(e) {
                    // Only close if focus moves outside the menu tree entirely
                    setTimeout(function() {
                        if (!menu.contains(document.activeElement)) {
                            toggleSlideMenu({{ $position->id }}, 'close');
                        }
                    }, 0);
                });

                // Also close menu on Escape key
                menu.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        toggleSlideMenu({{ $position->id }}, 'close');
                    }
                });
            }
        });
    </script>

    <!-- Position Overlay for Closed/Hold Status -->
    @if ($position->is_close == 1 || $position->is_hold == 1)
        <div class="wf-job-card-overlay">
            <div class="wf-job-card-status">
                <b>This Position is
                    @if ($position->is_close == 1)
                        <span class="wf-closed">Closed</span>
                    @elseif ($position->is_hold == 1)
                        on <span class="wf-hold">Hold</span>
                    @endif
                </b>
            </div>
        </div>
    @endif

    <div class="wf-job-card-main row gx-0">
        <div class="wf-job-card-profile col-auto d-flex flex-column align-items-center">
            @php
                $clientImage =
                    $position->client && $position->client->image
                        ? Storage::disk('s3')->temporaryUrl(
                            'company/images/' . $position->client->image,
                            now()->addMinutes(5),
                        )
                        : null;
            @endphp
            @if ($clientImage)
                <img class="wf-job-card-logo" src="{{ $clientImage }}" alt="Company Logo">
            @else
                <img class="wf-job-card-logo" src="{{ url('assets/user-placeholder.png') }}" alt="Company Logo">
            @endif
            <div class="wf-job-card-title">{{ ucwords($position->position_name) }}</div>
            {{-- <div class="company">{{ ucwords($position->clientname) }}</div>
            --}}
            <div class="company">{{ $position->client->name ?? '-' }}</div>
            <div class="company extra">WFJOB_{{ $position->id }}</div>
            <div class="company extra">{{ $position->city }}</div>
            <div class="wf-job-card-actions d-flex">
                <button class="wf-job-card-btn"
                    onclick='openLink("{{ url('position-details', $position->id) }}")'>Details</button>
                <a href="{{ url('position/pipeline', [$position->id]) }}" class="wf-job-card-btn wf-primary"
                    style="text-decoration: none;">
                    Pipeline <span
                        style="background:#fff; color:#ff7a59; border-radius:10px; padding:2px 8px; font-size:0.95em; margin-left:4px;">{{ $position->PipelineCount }}</span>
                </a>
            </div>
        </div>
        <div class="wf-job-card-stats col">
            {{-- $response = DB::table('portal_responses')->where('job_id',
            $position->id);
            $success = $response->where('is_success', 1)->count();
            $failed = $response->where('is_success', 0)->count();
            $left = total_portal() - $success - $failed; --}}
            @php
                $success = $position->success_count;
                $failed = $position->failed_count;

                $left = max(0, $totalPortal - ($success + $failed));
            @endphp

            <div class="wf-job-card-stat wf-green">
                <div class="wf-job-card-stat-value">{{ $success ?? '0' }}</div>
                <div class="wf-job-card-stat-label">Job Posted</div>
                <div class="wf-job-card-stat-icon"><i class="fa-solid fa-check-circle"></i></div>
            </div>
            <div class="wf-job-card-stat wf-yellow">
                <div class="wf-job-card-stat-value">{{ $left ?? '0' }}</div>
                <div class="wf-job-card-stat-label">Not Selected</div>
                <div class="wf-job-card-stat-icon"><i class="fa-solid fa-exclamation-circle"></i></div>
            </div>
            <div class="wf-job-card-stat wf-red">
                <div class="wf-job-card-stat-value">{{ $failed ?? '0' }}</div>
                <div class="wf-job-card-stat-label">Job Failed</div>
                <div class="wf-job-card-stat-icon"><i class="fa-solid fa-times-circle"></i></div>
            </div>
            {{-- @php

            $qa = \App\Models\InterviewQuestions::where('position_id',
            $position->id)->first();
            @endphp --}}
            {{-- <div class="wf-job-card-stat wf-blue">
                <div class="wf-job-card-stat-value">
                    @if (isset($qa))
                    <a href="https://www.white-force.com/jobs/interview-question-answer/{{ $position->id }}"
                        class="text-info" target="_blank"
                        style="color: inherit; text-decoration: none;">Yes</a>
                    @else
                    <a href="https://www.white-force.com/jobs/interview-question-answer/{{ $position->id }}"
                        class="text-danger" target="_blank"
                        style="color: inherit; text-decoration: none;">No</a>
                    @endif
                </div>
                <div class="wf-job-card-stat-label">Q&A Added</div>
                <div class="wf-job-card-stat-icon"><i
                        class="fa-solid fa-question-circle"></i></div>
            </div> --}}
            <div class="wf-job-card-stat wf-blue">
                <div class="wf-job-card-stat-value">
                    <a href="{{ url('jobs/interview-question-answer/' . $position->id) }}"
                        class="{{ $position->interview_questions_count > 0 ? 'text-info' : 'text-danger' }}"
                        target="_blank" style="color: inherit; text-decoration: none;">
                        {{ $position->interview_questions_count > 0 ? 'Yes' : 'No' }}
                    </a>
                </div>
                <div class="wf-job-card-stat-label">Q&A Added</div>
                <div class="wf-job-card-stat-icon">
                    <i class="fa-solid fa-question-circle"></i>
                </div>
            </div>
            {{-- <div class="wf-job-card-stat wf-blue">
                <div class="wf-job-card-stat-value">
                    {{ $position->interview_questions_count > 0 ? 'Yes' : 'No'
                    }}
                </div>
                <div class="wf-job-card-stat-label">Q&A Added</div>
            </div> --}}
            <a href="{{ url('related_candidate', $position->id) }}" class="wf-job-card-stat wf-purple">
                <div>
                    <div class="wf-job-card-stat-value" style="font-size: 1.5em;">Please Try Me</div>
                    <div class="wf-job-card-stat-label">Related candidate</div>
                    <div class="wf-job-card-stat-icon"><i class="fa-solid fa-users"></i></div>
                </div>
            </a>
        </div>
    </div>
    <div class="wf-job-card-bottom row gx-0">
        <div class="wf-job-card-info col-auto">
            <div class="wf-job-card-info-label">Parent</div>
            <div class="wf-job-card-info-value">
                {{ $position->findUserData->realparent->name ?? ($position->findUserData->name ?? '') }}
            </div>
        </div>
        <div class="wf-job-card-info col-auto">
            <div class="wf-job-card-info-label">Alloted To</div>
            <div class="wf-job-card-info-value">
                {{ $position->findUserData->name ?? ($position->findUserData->name ?? '') }}
            </div>
        </div>
        {{-- @php
        $chats = DB::table('pipeline_remarks')->where('pipeline_id',
        $position->id)->first();
        @endphp --}}

        <div class="wf-job-card-info col-auto">
            <div class="wf-job-card-info-label">Remark</div>
            <div class="wf-job-card-info-value">
                {{ $position->pipeline_remarks_count > 0
                    ? 'Remark Added'
                    : 'No
                                Remark' }}
            </div>
            {{-- @if (isset($chats))
            <div class="wf-job-card-info-value">Remark Added</div>
            @else
            <div class="wf-job-card-info-value">No Remark</div>
            @endif --}}
        </div>
        <div class="wf-job-card-info col-auto">
            <div class="wf-job-card-info-label">Date Created</div>
            <div class="wf-job-card-info-value">{{ modDate($position->created_at, 'Y, d M') }}</div>
        </div>
        <div class="wf-job-card-info col-auto">
            <div class="wf-job-card-info-label">Position Closed Date</div>
            <div class="wf-job-card-info-value">{{ modDate($position->close_date, 'Y, d M') }}</div>
        </div>
        <div class="wf-job-card-info col-auto">
            <div class="wf-job-card-info-label">Timeline</div>
            <div class="wf-job-card-info-value">{{ diffWithDate($position->created_at) }}</div>
        </div>
    </div>
</div>

<script>
    function relatedCount(e) {
        return e;
    }

    function preventFun(e) {
        console.log(e)
    }

    function positionAction(id, url) {
        let confirmation = confirm("Are you sure to perform this action")
        if (confirmation) {
            var path = `{{ url('${url}') }}` + "/" + id;
            window.open(path, "_self");
        }
    }

    // Slide menu functionality for each card
    // document.addEventListener('DOMContentLoaded', function() {
    //     const menuOpenBtn = document.getElementById('menuOpenBtn_{{ $position->id }}');
    //     const slideMenu = document.getElementById('slideMenu_{{ $position->id }}');
    //     const backdrop = document.getElementById('slideMenuBackdrop_{{ $position->id }}');

    //     if (menuOpenBtn && slideMenu && backdrop) {
    //         let hoverTimeout;

    //         function openMenu() {
    //             slideMenu.classList.add('wf-open');
    //             backdrop.style.display = 'block';
    //         }

    //         function closeMenu() {
    //             slideMenu.classList.remove('wf-open');
    //             backdrop.style.display = 'none';
    //         }

    //         function handleMouseEnter() {
    //             clearTimeout(hoverTimeout);
    //             openMenu();
    //         }

    //         function handleMouseLeave() {
    //             hoverTimeout = setTimeout(closeMenu, 120);
    //         }

    //         menuOpenBtn.addEventListener('mouseenter', handleMouseEnter);
    //         menuOpenBtn.addEventListener('mouseleave', handleMouseLeave);
    //         slideMenu.addEventListener('mouseenter', handleMouseEnter);
    //         slideMenu.addEventListener('mouseleave', handleMouseLeave);
    //         backdrop.addEventListener('mouseenter', closeMenu);
    //         backdrop.addEventListener('click', closeMenu);
    //     }
    // });  

    // function toggleSlideMenu(positionId, action) {
    //     const slideMenu = document.getElementById('slideMenu_' + positionId);
    //     const backdrop = document.getElementById('slideMenuBackdrop_' + positionId);

    //     if (!slideMenu || !backdrop) return;

    //     if (action === 'open') {
    //         slideMenu.classList.add('wf-open');
    //         backdrop.style.display = 'block';
    //     } else if (action === 'close') {
    //         slideMenu.classList.remove('wf-open');
    //         backdrop.style.display = 'none';
    //     } else if (action === 'toggle') {
    //         slideMenu.classList.toggle('wf-open');
    //         backdrop.style.display = slideMenu.classList.contains('wf-open') ? 'block' :
    //             'none';
    //     }
    // }

    function toggleMenu(id) {
        let menu = document.getElementById("slideMenu_" + id);
        menu.classList.toggle("wf-open");
    }

    function positionAction(id, url) {
        if (confirm("Are you sure to perform this action?")) {
            window.location.href = "{{ url('') }}/" + url + "/" + id;
        }
    }
</script>
{{-- @endif --}}
