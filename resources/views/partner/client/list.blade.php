@extends('partner_master.master')
@section('title', 'Client List')
@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap">

    <style>
        /* ============================================================
                       CLIENT LIST  —  "op-" design system (dual theme)
                    ============================================================ */
        .cli {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #25c242;
            --op-amber: #F6A609;
            --op-danger: #FF4C61;
            --op-radius: 16px;

            --cli-card: #ffffff;
            --cli-card-2: #F7F7FF;
            --cli-text: #2d305c;
            --cli-body: #5B6478;
            --cli-border: #E8E8FA;
            --cli-shadow: 0 12px 34px -26px rgba(8, 58, 94, .55);
            --cli-shadow-lg: 0 24px 50px -28px rgba(8, 58, 94, .55);
            --cli-backdrop: rgba(8, 12, 24, .5);

            padding-top: 1.5rem;
            color: var(--cli-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
        }

        html[data-theme="dark"] .cli {
            --cli-card: #151A24;
            --cli-card-2: #1b2230;
            --cli-text: #e8edf7;
            --cli-body: #9aa6bb;
            --cli-border: #2a3344;
            --cli-shadow: 0 14px 40px -26px rgba(0, 0, 0, .7);
            --cli-shadow-lg: 0 22px 50px -22px rgba(0, 0, 0, .75);
            --cli-backdrop: rgba(0, 0, 0, .65);
            background: radial-gradient(circle at 1px 1px, rgba(99, 102, 241, .06) 1px, transparent 0) 0 0 / 26px 26px, #0c0f17;
        }

        .cli,
        .cli * {
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        .cli h1,
        .cli h2,
        .cli h3,
        .cli h4,
        .cli h5,
        .cli h6,
        .cli strong,
        .cli b {
            font-family: "Space Grotesk", sans-serif !important;
            color: var(--cli-text);
        }

        @keyframes cliFade {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .cli-anim {
            opacity: 0;
            animation: cliFade .5s cubic-bezier(.2, .7, .3, 1) forwards;
        }

        /* ---------- hero ---------- */
        .cli-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 24px 28px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            background:
                radial-gradient(120% 140% at 0% 0%, #5b5bff 0%, transparent 45%),
                radial-gradient(120% 160% at 100% 100%, #2018b8 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .8);
        }

        html[data-theme="dark"] .cli-hero {
            box-shadow: none;
        }

        .cli-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .5;
            mix-blend-mode: overlay;
        }

        .cli-hero-left {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .cli-hero-ic {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, .18);
            border: 1.5px solid rgba(255, 255, 255, .4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
        }

        .cli-hero h4 {
            color: #fff;
            margin: 0 0 2px;
            font-size: 20px;
        }

        .cli-hero p {
            color: rgba(255, 255, 255, .85);
            margin: 0;
            font-size: 12.5px;
        }

        .cli-hero-actions {
            position: relative;
            z-index: 2;
        }

        .cli-btn-white {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 13.5px;
            background: #fff;
            color: var(--op-primary);
            border: none;
            transition: .25s;
            text-decoration: none;
            cursor: pointer;
        }

        .cli-btn-white:hover {
            color: var(--op-primary);
            transform: translateY(-2px);
            box-shadow: 0 14px 24px -14px rgba(0, 0, 0, .4);
        }

        /* ---------- toolbar ---------- */
        .cli-toolbar {
            background: var(--cli-card);
            border: 1px solid var(--cli-border);
            border-radius: var(--op-radius);
            box-shadow: var(--cli-shadow);
            padding: 16px 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .cli-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .cli-field label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--cli-body);
        }

        .cli-toolbar .form-control {
            height: 42px;
            border-radius: 10px;
            border: 1px solid var(--cli-border) !important;
            background: var(--cli-card-2) !important;
            color: var(--cli-text) !important;
            font-size: 13.5px !important;
        }

        .cli-toolbar .form-control:focus {
            border-color: var(--op-primary) !important;
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .15) !important;
            outline: none;
        }

        .cli-count-chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 18px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            white-space: nowrap;
            margin-top: 1.2%;
            background: rgba(246, 166, 9, .14);
            color: #b5790a;
        }

        html[data-theme="dark"] .cli-count-chip {
            color: #ffc24c;
        }

        .cli-search-wrap {
            position: relative;
            flex: 1 1 220px;
            max-width: 320px;
            margin-top: 1.2%;
            R
        }

        .cli-search-wrap input {
            width: 100%;
            padding-right: 40px;
        }

        .cli-search-wrap i {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--op-primary);
            cursor: pointer;
            font-size: 14px;
        }

        .cli-toolbar-spacer {
            flex: 1;
            position: absolute;
            left: 50%;
            top: 2%;
        }

        /* ---------- client card ---------- */
        .cli-card {
            background: var(--cli-card);
            border: 1px solid var(--cli-border);
            border-radius: var(--op-radius);
            box-shadow: var(--cli-shadow);
            margin-bottom: 16px;
            padding: 18px 22px;
            position: relative;
            transition: .25s;
        }

        .cli-card:hover {
            box-shadow: var(--cli-shadow-lg);
            transform: translateY(-2px);
        }

        .cli-imp-badge {
            position: absolute;
            top: -1px;
            right: 22px;
            background: linear-gradient(90deg, #0d04a8, #00d4ff);
            padding: 4px 9px;
            border-radius: 0 0 6px 6px;
            color: #fff;
            font-size: 11px;
            box-shadow: 0 6px 14px -6px rgba(13, 4, 168, .6);
        }

        .cli-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
        }

        .cli-identity {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1 1 240px;
            min-width: 0;
        }

        .cli-logo {
            width: 58px;
            height: 58px;
            border-radius: 12px;
            flex-shrink: 0;
            background: var(--cli-card-2);
            border: 1px dashed var(--cli-border);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 4px;
        }

        .cli-logo img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 8px;
            object-fit: contain;
        }

        .cli-identity h5 {
            font-size: 15px;
            margin: 0 0 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .cli-identity .cli-updated {
            font-size: 12px;
            color: var(--cli-body);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cli-identity .cli-updated i {
            color: var(--op-primary);
        }

        .cli-stats {
            display: flex;
            gap: 10px;
            flex: 1 1 220px;
            flex-wrap: wrap;
        }

        .cli-stat-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
            transition: .2s;
            white-space: nowrap;
        }

        .cli-stat-pill:hover {
            transform: translateY(-2px);
            text-decoration: none;
        }

        .cli-stat-pill.is-hr {
            background: rgba(37, 194, 66, .13);
            color: #1ea836;
        }

        .cli-stat-pill.is-pos {
            background: rgba(63, 62, 237, .1);
            color: var(--op-primary);
        }

        .cli-owner {
            flex: 1 1 200px;
            font-size: 12.5px;
        }

        .cli-owner a {
            color: var(--cli-text);
            text-decoration: none;
            font-weight: 500;
        }

        .cli-owner a:hover {
            color: var(--op-primary);
            text-decoration: none;
        }

        .cli-owner .cli-owner-line {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 3px;
        }

        .cli-owner .cli-owner-line i {
            color: var(--op-amber);
            font-size: 11px;
        }

        .cli-menu-wrap {
            margin-left: auto;
        }

        .cli-menu-trigger {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--cli-card-2);
            border: 1px solid var(--cli-border);
            transition: .2s;
        }

        .cli-menu-trigger:hover {
            background: rgba(63, 62, 237, .1);
        }

        .cli-menu-trigger svg path {
            stroke: var(--cli-body);
        }

        .cli-card .dropdown-menu {
            background: var(--cli-card);
            border: 1px solid var(--cli-border);
            border-radius: 12px;
            box-shadow: var(--cli-shadow-lg);
            padding: 6px;
            min-width: 190px;
        }

        .cli-card .dropdown-menu .dropdown-item {
            border-radius: 8px;
            font-size: 13px;
            color: var(--cli-text);
            padding: 8px 12px;
        }

        .cli-card .dropdown-menu .dropdown-item:hover {
            background: rgba(63, 62, 237, .08);
            color: var(--op-primary);
        }

        .cli-card .dropdown-menu hr {
            border-color: var(--cli-border);
            margin: 4px 0;
        }

        .cli-card .dropdown-menu form {
            margin: 0;
        }

        .cli-card .dropdown-menu form .dropdown-item {
            color: var(--op-danger);
            width: 100%;
            text-align: left;
            background: none;
            border: none;
        }

        .cli-card .dropdown-menu form .dropdown-item:hover {
            background: rgba(255, 76, 97, .1);
        }

        /* ---------- empty state wrapper ---------- */
        .cli-empty-wrap {
            background: var(--cli-card);
            border: 1px solid var(--cli-border);
            border-radius: var(--op-radius);
            box-shadow: var(--cli-shadow);
            padding: 10px;
            margin-bottom: 16px;
        }

        /* ---------- pagination ---------- */
        .cli-pagination-wrap {
            display: flex;
            justify-content: center;
            margin-top: 6px;
        }

        .cli-pagination-wrap .page-link {
            border-radius: 8px !important;
            border: 1px solid var(--cli-border) !important;
            margin: 0 2px !important;
            color: var(--cli-text) !important;
            background: var(--cli-card) !important;
        }

        .cli-pagination-wrap .page-item.active .page-link {
            background: var(--op-primary) !important;
            border-color: var(--op-primary) !important;
            color: #fff !important;
        }

        /* ---------- remark chatbox drawer ---------- */
        .chatbox {
            width: 1260px;
            max-width: 100vw;
            height: 100vh;
            position: fixed;
            right: 0;
            top: 0;
            z-index: 1050;
            display: none;
            background: var(--cli-card);
            box-shadow: -18px 0 50px -20px rgba(8, 12, 24, .45);
            transition: all 0.3s;
            border-left: 1px solid var(--cli-border);
        }

        .chatbox::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -1;
            background: var(--cli-backdrop);
            pointer-events: none;
        }

        .cli-chat-tabs {
            background: linear-gradient(90deg, var(--op-primary), var(--op-primary-2)) !important;
            border: none !important;
            padding: 0 10px;
        }

        .cli-chat-tabs .nav-link {
            color: rgba(255, 255, 255, .9) !important;
            font-size: 20px;
            font-weight: 600;
            padding: 10px 16px !important;
            border: none !important;
        }

        .cli-chat-history-box {
            border-radius: 0 !important;
            border: none !important;
            box-shadow: none !important;
            background: var(--cli-card) !important;
        }

        .chat-list-header {
            background: var(--cli-card-2) !important;
            border-bottom: 1px solid var(--cli-border) !important;
            padding: 16px !important;
        }

        .chat-list-header h6 {
            color: var(--cli-text) !important;
        }

        .msg_card_body {
            background: var(--cli-card) !important;
        }

        .remarks-container {
            padding: 6px 4px;
        }

        .msg_cotainer,
        .msg_cotainer_send {
            display: inline-block;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 13px;
            color: var(--cli-text);
            max-width: 78%;
        }

        .msg_cotainer {
            background: var(--cli-card-2);
            border: 1px solid var(--cli-border);
            border-top-left-radius: 4px;
        }

        .msg_cotainer_send {
            background: rgba(63, 62, 237, .1);
            border: 1px solid rgba(63, 62, 237, .2);
            border-top-right-radius: 4px;
        }

        .msg_time_send {
            color: var(--cli-body) !important;
        }

        .card-footer {
            background: var(--cli-card-2) !important;
            border-top: 1px solid var(--cli-border) !important;
        }

        .card-footer .form-control {
            background: var(--cli-card) !important;
            border: 1px solid var(--cli-border) !important;
            color: var(--cli-text) !important;
        }

        /* ---------- allot modal ---------- */
        #selectUser .modal-content {
            background: var(--cli-card);
            border: 1px solid var(--cli-border);
            border-radius: 16px;
            color: var(--cli-text);
        }

        #selectUser .modal-header,
        #selectUser .modal-footer {
            border-color: var(--cli-border) !important;
        }

        #selectUser .modal-title {
            color: var(--cli-text) !important;
        }

        #selectUser .form-control {
            background: var(--cli-card-2) !important;
            border: 1px solid var(--cli-border) !important;
            color: var(--cli-text) !important;
        }

        #selectUser label {
            color: var(--cli-body);
        }

        @media (max-width: 991px) {
            .cli-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .cli-search-wrap {
                max-width: none;
            }

            .cli-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .cli-menu-wrap {
                margin-left: 0;
                align-self: flex-end;
            }
        }
    </style>
    <div class="content-body cli">
        <div class="container-fluid">

            {{-- ===================== HERO ===================== --}}
            <div class="cli-hero cli-anim" style="animation-delay:.02s">
                <div class="cli-hero-left">
                    <div class="cli-hero-ic"><i class="fa-solid fa-building"></i></div>
                    <div>
                        <h4>Client List View</h4>
                        <p>All onboarded clients — HR contacts, open positions &amp; allotments.</p>
                    </div>
                </div>
                <div class="cli-hero-actions">
                    <a href="{{ url('client?imp=true') }}" class="cli-btn-white"><i class="fa-solid fa-star"></i> Important
                        Clients</a>
                </div>
            </div>

            {{-- ===================== TOOLBAR ===================== --}}
            <div class="cli-toolbar cli-anim" style="animation-delay:.06s">
                <div class="cli-field">
                    <label for="created_by">Created By</label>
                    <select class="default-select form-control wide" name="created_by" id="created_by"
                        onchange="createdByClient();">
                        <option selected value="0">All</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ $selectedUser == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="cli-count-chip"><i class="fa-solid fa-users me-2"></i>{{ $totalCount ?? '' }}</div>

                <div class="cli-search-wrap d-lg-inline-flex d-none">
                    <input type="search" class="form-control" placeholder="Search Clients here..." id="search"
                        client="{{ $serch }}">
                    <!-- <i class="fa-solid fa-magnifying-glass" id="serchIcon"></i> -->
                </div>

                <div class="cli-toolbar-spacer"></div>
            </div>

            @if (count($clients))
                @foreach ($clients as $i => $client)
                    <div class="cli-card cli-anim" style="animation-delay:.08s" id="list">

                        @if ($client->is_imp == 1)
                            <span class="cli-imp-badge"><i class="fas fa-star"></i></span>
                        @endif
                        <div class="cli-row">
                            <div>{{ $clients->firstItem() + $loop->index }}.</div>
                            <div class="cli-identity">
                                <div class="cli-logo" id="client_logoDiv">
                                    <img id="client_logo_img"
                                        src="{{ Storage::disk('s3')->temporaryUrl('company/images/' . $client->image, now()->addMinutes(5)) }}"
                                        alt="no image" />
                                </div>
                                <div style="min-width:0;">
                                    <h5 class="name">{{ ucwords($client?->name) }}</h5>
                                    <div class="cli-updated"><i class="far fa-calendar" aria-hidden="true"></i>Updated At :
                                        {{ $client?->updated_at->format('M d, Y') }}</div>
                                </div>
                            </div>

                            <div class="cli-stats">
                                <a href="{{ url('hr?client=' . $client->id) }}" class="cli-stat-pill is-hr"><i
                                        class="fa-solid fa-user-tie"></i>HR :
                                    {{ count($client?->hrs) }}</a>

                                <a href="{{ url('position?id=' . $client->id) }}" class="cli-stat-pill is-pos"><i
                                        class="fa-solid fa-briefcase"></i>Total
                                    Positions :
                                    {{ count($client?->position->where('is_active', 1)) }}</a>
                            </div>

                            @php
                                $allAllotedUsers = getClientAllotedToNames($client->id, $childUsers);
                            @endphp
                            <div class="cli-owner">
                                @if (!empty($client->owner))
                                    <div class="cli-owner-line"><i class="fa-solid fa-user"></i><a href="">Added
                                            By : {{ $client->owner?->name }}</a></div>
                                @else
                                    <div class="cli-owner-line"><i class="fa-solid fa-user"></i><a href="">Alloted By
                                            : {{ $client->alloted_by }}</a></div>
                                    <div class="cli-owner-line"><i class="fa-solid fa-users"></i><a href="">Alloted
                                            To :
                                            {{ implode(',', $allAllotedUsers) }}</a></div>
                                @endif
                            </div>

                            <div class="cli-menu-wrap">
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="cli-menu-trigger" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13Z"
                                                stroke="#575757" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path
                                                d="M12 6C12.5523 6 13 5.55228 13 5C13 4.44772 12.5523 4 12 4C11.4477 4 11 4.44772 11 5C11 5.55228 11.4477 6 12 6Z"
                                                stroke="#575757" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                            <path
                                                d="M12 20C12.5523 20 13 19.5523 13 19C13 18.4477 12.5523 18 12 18C11.4477 18 11 18.4477 11 19C11 19.5523 11.4477 20 12 20Z"
                                                stroke="#575757" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </svg>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" onclick="hrList({{ $client?->id }})"><i
                                                class="fa-solid fa-user-tie me-2"></i>Hr
                                            list</a>
                                        @if ($client->bd_id)
                                            <a class="nav-link bell bell-link dropdown-item" href="javascript:void(0);"
                                                onclick="openChatBox({{ $client->id }})"><i
                                                    class="fa-solid fa-comments me-2"></i>Remark Model</a>
                                        @endif
                                        <hr>
                                        @if ($client->is_imp == 0)
                                            <a class="dropdown-item" onclick="impList({{ $client?->id }},1)"
                                                style="cursor:pointer"><i class="fa-solid fa-star me-2"></i>Mark as
                                                Important</a>
                                        @else
                                            <a class="dropdown-item" onclick="impList({{ $client?->id }},0)"
                                                style="cursor:pointer"><i
                                                    class="fa-solid fa-star-half-stroke me-2"></i>Remove from Important</a>
                                        @endif
                                        <a class="dropdown-item js-edit-client"
                                            href="{{ route('client.edit', $client->id) }}"><i
                                                class="fa-solid fa-pen-to-square me-2"></i>Edit</a>

                                        @if ($currentUser == 'admin')
                                            <form action="{{ route('client.destroy', $client?->id) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <input type="submit" value="Delete"
                                                    class="dropdown-item js-delete-client">
                                            </form>
                                            <!-- <a class="dropdown-item" data-toggle="modal" data-target="#selectUser">
                                                        Allot</a> -->
                                            <a class="dropdown-item" data-toggle="modal"
                                                onclick="selectuserModal({{ $client->id }})"><i
                                                    class="fa-solid fa-share-nodes me-2"></i>
                                                Allot</a>
                                        @else
                                            <a class="dropdown-item" href="javascript:void(0);" id="">Only admin
                                                can delete Clients</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="chatbox" id="viewRemarkModel{{ $client->id }}">
                        <!-- <div class="chatbox-close" style="right:500px;"></div> -->
                        <div class="custom-tab-1">
                            <ul class="nav nav-tabs cli-chat-tabs">
                                <!-- <li class="nav-item">
                                                                        <a class="nav-link" data-bs-toggle="tab" href="#notes">Notes</a>
                                                                    </li>
                                                                    <li class="nav-item">
                                                                        <a class="nav-link" data-bs-toggle="tab" href="#alerts">Alerts</a>
                                                                    </li> -->
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab"
                                        onclick="closeChat({{ $client->id }})" style="cursor:pointer;"> x </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane active show" id="chat" role="tabpanel">
                                    <div class="card chat dz-chat-history-box cli-chat-history-box">
                                        <div class="text-center card-header chat-list-header">
                                            <!-- <a href="#" class="dz-chat-history-back">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><polygon points="0 0 24 0 24 24 0 24"></polygon><rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000) " x="14" y="7" width="2" height="10" rx="1"></rect><path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997) "></path></g></svg>
                                                                                </a> -->
                                            <div class="m-auto text-center">
                                                <h6 class="mb-1">Company Allotment Chat History</h6>
                                                <p class="mb-0 text-success"></p>
                                            </div>
                                            <!-- <div class="dropdown">
                                                                                    <a href="#" data-bs-toggle="dropdown" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg></a>
                                                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                                                        <li class="dropdown-item"><i class="fa fa-user-circle text-primary me-2"></i> View profile</li>
                                                                                        <li class="dropdown-item"><i class="fa fa-users text-primary me-2"></i> Add to close friends</li>
                                                                                        <li class="dropdown-item"><i class="fa fa-plus text-primary me-2"></i> Add to group</li>
                                                                                        <li class="dropdown-item"><i class="fa fa-ban text-primary me-2"></i> Block</li>
                                                                                    </ul>
                                                                                </div> -->
                                        </div>
                                        <div class="card-body msg_card_body dz-scroll ps"
                                            id="DZ_W_Contacts_Body3-{{ $client->bd_id }}">
                                            <div id="remarks-container-{{ $client->bd_id }}" class="remarks-container"
                                                style="height:380px; overflow-x: hidden;">
                                                @if (isset($remarks[$client->bd_id]) && !empty($remarks[$client->bd_id]))
                                                    @foreach ($remarks[$client->bd_id] as $remark)
                                                        @if ($remark['sender_id'])
                                                            <div class="mb-4 d-flex justify-content-start">
                                                                <div class="img_cont_msg">
                                                                    <img style="width: 40px; height: 40px; translate: -4px 0;"
                                                                        src="https://white-force.com/BD/{{ $remark['recruiter_image'] }}"
                                                                        class="rounded-circle user_img_msg"
                                                                        alt="">
                                                                </div>
                                                                <div class="msg_cotainer">
                                                                    <div
                                                                        style="    display: flex;justify-content: space-between;">
                                                                        <b
                                                                            style="font-size: 0.8rem;">{{ $remark['recruiter_name'] }}</b>
                                                                        <b style="font-size: 0.5rem;line-height: 2;"
                                                                            class="badge bg-warning">BD</b>
                                                                    </div>
                                                                    <br>
                                                                    {{ $remark['remark'] }} <br>
                                                                    <span class="msg_time_send"
                                                                        style="font-size: 0.8rem;opacity: unset;font-weight: 500;">Posted
                                                                        Date -
                                                                        {{ \Carbon\Carbon::parse($remark['created_at'])->format('d M, Y') }}</span>
                                                                </div>
                                                            </div>
                                                        @elseif($remark['receiver_id'])
                                                            <div class="mb-4 d-flex justify-content-end">
                                                                <div class="msg_cotainer_send">
                                                                    <b>{{ $remark['recruiter_name'] }}</b><br>
                                                                    {{ $remark['remark'] }} <br>
                                                                    <span class="msg_time_send"
                                                                        style="font-size: 0.8rem;opacity: unset;font-weight: 500;">Posted
                                                                        Date -
                                                                        {{ \Carbon\Carbon::parse($remark['created_at'])->format('d M, Y') }}</span>
                                                                </div>
                                                                <div class="img_cont_msg">
                                                                    <img style="width: 40px; height: 40px; translate: -4px 0;"
                                                                        src="{{ asset($remark['recruiter_image']) }}"
                                                                        class="rounded-circle user_img_msg"
                                                                        alt="">
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </div>
                                            {{--  <div class="three-bounce" id="loader_preview">
                                                                        <div class="text-center">Wait For Response</div>
                                                                        <div class="sk-child sk-bounce1"></div>
                                                                        <div class="sk-child sk-bounce2"></div>
                                                                        <div class="sk-child sk-bounce3"></div>
                                                                    </div>  --}}
                                            <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                                                <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;">
                                                </div>
                                            </div>
                                            <div class="ps__rail-y" style="top: 0px; right: 0px;">
                                                <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer" style="padding:2px 0px;">
                                            <div class="mt-3 input-group">
                                                {{--  <div class="input-group-prepend">
                                                                <span class="input-group-text " style="height:50px;" onclick="openfile()"  data-placement="top" title="Select Image" id="selected_file"><i class="fas fa-paperclip"></i></span>
                                                                <input type="file" name="screenshot" id="file" hidden>
                                                            </div>  --}}
                                                &nbsp;&nbsp;&nbsp;&nbsp;
                                                <input type="hidden" class="mt-1 form-control" name="bd_id"
                                                    id="bd_id_{{ $client->bd_id }}" value ="{{ $client->bd_id }}">
                                                <input type="hidden" class="mt-1 form-control" name="receiver_id"
                                                    id="receiver_id_{{ $client->bd_id }}"
                                                    value ="{{ Auth::user()->id }}">
                                                <input type="hidden" class="mt-1 form-control" name="recruiter_image"
                                                    id="recruiter_image_{{ $client->bd_id }}"
                                                    value ="{{ Auth::user()->profile_image }}">
                                                <input type="hidden" class="mt-1 form-control" name="recruiter_name"
                                                    id="recruiter_name_{{ $client->bd_id }}"
                                                    value ="{{ Auth::user()->name }}">
                                                <input type="text" class="mt-1 form-control" name="message"
                                                    placeholder="Type your message..." id="message_{{ $client->bd_id }}">
                                                &nbsp;
                                                <div class="input-group-append">
                                                    <button type="button" class="mt-1 btn btn-primary"
                                                        onclick="saveData({{ $client->bd_id }})"><i
                                                            class="fa fa-location-arrow"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="cli-pagination-wrap">
                    {{ $clients->links() }}
                </div>
            @else
                <div class="cli-empty-wrap">
                    @include('master.404')
                </div>
            @endif
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="selectUser" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="{{ url('allotOldClients') }}" method="POST">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Allot Client To Other User</h5>
                    </div>
                    <div class="modal-body">

                        @csrf
                        <input type="hidden" name="client_id" id="client_id">
                        <label for="allot_user">Select User To Allot Client</label>
                        <select name="allot_user" id="allot_user" class="form-control">
                            @foreach ($manager_and_sm_list as $role => $users)
                                <optgroup label="{{ $role }}">
                                    @foreach ($users as $id => $user)
                                        <option value="{{ $id }}">{{ $user }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Allot</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function selectuserModal(client_id) {
            $('#client_id').val(client_id);
            $('#selectUser').modal('toggle');
        }

        // serch in table //
        var serch = document.querySelector('#search');
        var serchIcon = document.querySelector('#serchIcon');
        serch.addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                var client = serch.value;
                var url = "{{ url('client') }}?serch=" + client;
                window.open(url, "_self");
            }
        });

        serchIcon.addEventListener('click', () => {
            var client = serch.value;
            var url = "{{ url('client') }}?serch=" + client;
            window.open(url, "_self");
        });


        // choose by manager function //

        function createdByClient() {

            var user = $('#created_by').val();
            var url = "{{ url('client') }}?user=" + user;
            window.open(url, "_self");
        }
        // client edit alert //
        document.querySelectorAll('.js-edit-client').forEach(function(edit) {
            edit.addEventListener('click', () => {
                confirm('Are you sure to modify the Client ?');
            });
        });

        // client delete alert  //
        document.querySelectorAll('.js-delete-client').forEach(function(del) {
            del.addEventListener('click', () => {
                confirm('Are you sure to delete the Client ?');
            });
        });

        // to see client according hr list //
        function hrList(e) {
            var url = "{{ url('hr') }}?client=" + e;
            window.open(url, "_self");
        }

        function impList(e, status) {
            var url = "{{ url('mark-as-important') }}" + "/" + e + "/" + status;
            //    window.open(url,"_self");
            $.ajax({
                url: url,
                type: "GET",
                success: (response) => {
                    // console.log(response);
                    if (response == 1) {
                        window.location.reload();
                    }
                },
                error: (error) => {
                    // console.log(error);
                }
            })
            // console.log(url);
        }

        function handleKeyPress(event) {
            $('#start_conversation').remove();
            if (event.key === 'Enter') {
                saveData();
            }
        }

        // Function to open the chatbox for the clicked client and close any other open chatboxes
        function openChatBox(clientId) {
            // Close any currently open chatboxes
            let chatboxes = document.querySelectorAll('.chatbox');
            chatboxes.forEach(function(chatbox) {
                chatbox.style.display = 'none';
            });

            // Open the specific chatbox for the clicked client
            document.getElementById('viewRemarkModel' + clientId).style.display = 'block';
        }

        // Function to close the specific chatbox
        function closeChat(clientId) {
            document.getElementById('viewRemarkModel' + clientId).style.display = 'none';
        }
    </script>
    <script>
        function saveData(bd_id) {
            const bdId = document.getElementById('bd_id_' + bd_id).value;
            const receiverId = document.getElementById('receiver_id_' + bd_id).value;
            const recruiterImage = document.getElementById('recruiter_image_' + bd_id).value;
            const recruiterName = document.getElementById('recruiter_name_' + bd_id).value;
            const message = document.getElementById('message_' + bd_id).value;

            const data = {
                bd_id: bdId,
                receiver_id: receiverId,
                recruiter_image: recruiterImage,
                recruiter_name: recruiterName,
                message: message
            };

            fetch('https://white-force.com/BD/api/save-recruiter-remark', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {

                        document.getElementById('message_' + bd_id).value = '';
                        const currentDateTime = new Date();
                        const formattedDate = currentDateTime.toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: true
                        });

                        const newRemarkHtml = `
                    <div class="mb-4 d-flex justify-content-end">
                        <div class="msg_cotainer_send">
                            <b>${recruiterName}</b><br>
                            ${message}<br>
                            <span class="msg_time_send" style="font-size: 0.9rem; opacity: unset;">Posted Date - ${formattedDate}</span>
                        </div>
                        <div class="img_cont_msg">
                            <img style="width: 40px; height: 40px; translate: -4px 0;" src="https://white-force.com/plus/${recruiterImage}" class="rounded-circle user_img_msg" alt="${recruiterName}">
                        </div>
                    </div>
                `;

                        const remarksContainer = document.getElementById('remarks-container-' + bd_id);
                        remarksContainer.insertAdjacentHTML('beforeend', newRemarkHtml);
                    } else {
                        alert(data.error);
                    }
                })
                .catch((error) => {
                    console.error('Error:', error);
                    alert('An error occurred while saving the remark.');
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.dz-scroll.ps').forEach(function(element) {
                new SimpleBar(element);
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.js"></script>
@endsection
