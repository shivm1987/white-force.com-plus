@extends('partner_master.master')
@section('title', 'Create New Position')
@section('content')


    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">

    <style>
        /* ---------- design tokens ---------- */
        .content-body {
            --wf-primary: #4d4ccc;
            --wf-primary-2: #4d4ccc;
            --wf-primary-600: #2E2DD6;
            --wf-ink: #083A5E;
            --wf-text: #3E3E52;
            --wf-muted: #8A90A6;
            --wf-border: #E7E6FF;
            --wf-soft: #F4F4FF;
            --wf-teal: #33B89F;

            --wf-card-bg: #ffffff;
            --wf-body-bg: #ffffff;
            --wf-input-bg: #ffffff;
            --wf-input-text: #2c2b4d;
            --wf-label-text: #3d4151;
            --wf-scroll-track: #EFEFFA;
            --wf-tile-bg: #ffffff;
            --wf-tile-border: #c1c2e2;
            --wf-tile-icon: #494949;
            --wf-tile-label: #707070;
            --wf-checkbox-dot-border: #b5bfd9;

            font-family: 'Space Grotesk', sans-serif;
        }

        html[data-theme="dark"] .content-body {
            --wf-primary: #7d7bff;
            --wf-primary-2: #7d7bff;
            --wf-primary-600: #6a68ff;
            --wf-ink: #e8edf7;
            --wf-text: #cfd3e6;
            --wf-muted: #9aa1bd;
            --wf-border: #2c2e4d;
            --wf-soft: #1b1e33;
            --wf-teal: #4fd8be;

            --wf-card-bg: #151726;
            --wf-body-bg: #10121e;
            --wf-input-bg: #1b1e33;
            --wf-input-text: #e8edf7;
            --wf-label-text: #cfd3e6;
            --wf-scroll-track: #1b1e33;
            --wf-tile-bg: #1b1e33;
            --wf-tile-border: #33375a;
            --wf-tile-icon: #cfd3e6;
            --wf-tile-label: #9aa1bd;
            --wf-checkbox-dot-border: #454a72;
        }

        .content-body {
            min-height: 10px !important;
            background: var(--wf-body-bg);
            color: var(--wf-text);
        }

        /* ---------- entrance animations ---------- */
        @keyframes wfRise {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes wfPop {
            0% {
                transform: scale(.6);
                opacity: 0;
            }

            60% {
                transform: scale(1.12);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes wfShine {
            from {
                transform: translateX(-120%) skewX(-18deg);
            }

            to {
                transform: translateX(220%) skewX(-18deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }
        }

        /* ---------- left card ---------- */
        .content-body .card {
            border: 1px solid var(--wf-border);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 18px 50px -34px rgba(63, 62, 237, .55);
            animation: wfRise .55s cubic-bezier(.22, 1, .36, 1) both;
            margin-top: 3%;
            background: var(--wf-card-bg);
        }

        .content-body .card-header.bg-primary {
            background: linear-gradient(120deg, #3F3EED 0%, #6F6EF6 60%, #8B8AFF 100%) !important;
            border: 0;
            padding: 18px 22px;
            position: relative;
            overflow: hidden;
        }

        .content-body .card-header.bg-primary::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 60px;
            background: rgba(255, 255, 255, .35);
            filter: blur(6px);
            animation: wfShine 4.5s ease-in-out 1s infinite;
        }

        .content-body .card-header .card-title {
            color: #fff !important;
            font-weight: 600;
            letter-spacing: .2px;
            margin: 0;
        }

        .ccard-body {
            background: var(--wf-card-bg);
            margin-top: 1.5%;
        }

        /* ---------- step headings ---------- */
        .content-body .basic-form h5 {
            position: relative;
            display: inline-block;
            color: var(--wf-ink);
            font-weight: 600;
            padding-left: 14px;
            margin: 0;
            margin-bottom: 10px;
        }

        .content-body .basic-form h5::before {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 5px;
            height: 70%;
            border-radius: 4px;
            background: linear-gradient(180deg, var(--wf-primary), var(--wf-primary-2));
        }

        .content-body .mt-5 {
            animation: wfRise .5s ease both;
        }

        /* ---------- labels ---------- */
        .content-body .col-sm-3 {
            color: var(--wf-label-text);
            font-weight: 500;
            font-family: "Poppins", sans-serif;
            font-size: 13.5px;
        }

        /* ---------- inputs / selects ---------- */
        .content-body .form-control,
        .content-body .single-select,
        .content-body .select2-container--default .select2-selection--single,
        .content-body .select2-selection {
            border: 1.5px solid var(--wf-border) !important;
            border-radius: 11px !important;
            background: var(--wf-input-bg) !important;
            color: var(--wf-input-text) !important;
            transition: border-color .2s, box-shadow .2s, transform .2s;
        }

        .content-body .form-control::placeholder {
            color: var(--wf-muted);
            opacity: .8;
        }

        .content-body .form-control:focus,
        .content-body .single-select:focus {
            border-color: var(--wf-primary) !important;
            box-shadow: 0 0 0 4px rgba(63, 62, 237, .12) !important;
            outline: none;
        }

        .content-body .select2-container--default.select2-container--focus .select2-selection--single,
        .content-body .select2-container--open .select2-selection--single {
            border-color: var(--wf-primary) !important;
            box-shadow: 0 0 0 4px rgba(63, 62, 237, .12) !important;
        }

        .content-body .select2-container--default .select2-selection--single {
            height: 42px;
            display: flex;
            align-items: center;
        }

        .content-body .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: var(--wf-input-text) !important;
        }

        .content-body .select2-dropdown {
            border: 1.5px solid var(--wf-primary) !important;
            border-radius: 12px !important;
            overflow: hidden;
            background: var(--wf-input-bg) !important;
        }

        .content-body .select2-container--default .select2-results__option {
            color: var(--wf-input-text) !important;
            background: var(--wf-input-bg) !important;
        }

        .content-body .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background: #5897fb !important;
            color: #fff !important;
        }

        .content-body .select2-selection__choice {
            background: var(--wf-soft) !important;
            color: var(--wf-input-text) !important;
            border-color: var(--wf-border) !important;
        }

        /* skills multi-select (typed tags) */
        .content-body .select2-container {
            width: 100% !important;
        }

        .content-body .select2-container--default .select2-selection--multiple {
            min-height: 42px;
            display: block;
            padding: 3px 8px;
            cursor: text;
        }

        .content-body .select2-container--default .select2-selection--multiple .select2-selection__rendered {
            display: flex;
            flex-wrap: wrap;
            padding: 0;
        }

        .content-body .select2-container--default .select2-selection--multiple .select2-selection__choice {
            margin-top: 5px;
            border-radius: 8px !important;
            padding: 2px 8px;
        }

        .content-body .select2-container--default .select2-selection--multiple .select2-search--inline .select2-search__field {
            margin-top: 8px;
            color: var(--wf-input-text) !important;
            background: transparent !important;
            font-family: inherit;
        }

        .form-file .form-control {
            margin: 0;
            border-radius: 0;
            border: 0;
            height: 45px;
            line-height: 28px;
            margin-top: 7px;
            margin-left: 0;
        }

        /* ---------- submit button ---------- */
        .content-body .btn-primary {
            position: relative;
            overflow: hidden;
            border: 0;
            border-radius: 12px;
            padding: 13px 18px;
            font-weight: 500;
            font-size: 14px;
            font-family: "Poppins", sans-serif;
            letter-spacing: .3px;
            background: linear-gradient(120deg, var(--wf-primary) 0%, var(--wf-primary-2) 100%);
            box-shadow: 0 12px 26px -12px rgba(63, 62, 237, .8);
            transition: transform .2s, box-shadow .2s, filter .2s;
            color: #fff;
        }

        .content-body .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px -12px rgba(63, 62, 237, .85);
            filter: brightness(1.04);
        }

        .content-body .btn-primary:active {
            transform: translateY(0) scale(.99);
        }

        .content-body .btn-primary::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 45px;
            background: rgba(255, 255, 255, .4);
            filter: blur(7px);
            transform: translateX(-150%) skewX(-18deg);
        }

        .content-body .btn-primary:hover::after {
            animation: wfShine .9s ease;
        }

        /* ---------- right column portal panels ---------- */
        .content-body .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            width: 98%;
            margin: 10px auto;
            user-select: none;
            background: var(--wf-card-bg);
            border: 1px solid var(--wf-border);
            border-radius: 18px;
            padding: 18px 12px 22px;
            box-shadow: 0 18px 50px -38px rgba(63, 62, 237, .5);
            animation: wfRise .6s cubic-bezier(.22, 1, .36, 1) .1s both;
        }

        .content-body .checkbox-group>* {
            margin: .5rem .5rem;
        }

        .content-body .checkbox-group>h5 {
            width: 100%;
            text-align: center !important;
            color: var(--wf-ink);
            font-weight: 600;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .content-body .form-check-label {
            color: var(--wf-text);
        }

        .content-body .form-check-input:checked {
            background-color: var(--wf-primary);
            border-color: var(--wf-primary);
        }

        .bigbox {
            width: 100%;
            display: flex;
            flex-direction: row;
        }

        .checkbox-group-legend {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--wf-muted);
            text-align: center;
            line-height: 1.125;
            margin-bottom: 1.25rem;
        }

        /* ---------- visually-hidden native checkbox ---------- */
        .checkbox-input {
            clip: rect(0 0 0 0);
            clip-path: inset(100%);
            height: 1px;
            width: 1px;
            overflow: hidden;
            position: absolute;
            white-space: nowrap;
        }

        /* ---------- checked / focus states (indigo) ---------- */
        .checkbox-input:checked+.checkbox-tile {
            border-color: var(--wf-primary);
            box-shadow: 0 10px 22px -10px rgba(63, 62, 237, .65);
            color: var(--wf-primary);
            transform: translateY(-3px);
        }

        .checkbox-input:checked+.checkbox-tile:before {
            transform: scale(1);
            opacity: 1;
            background-color: var(--wf-primary);
            border-color: var(--wf-primary);
            animation: wfPop .35s ease;
        }

        .checkbox-input:checked+.checkbox-tile .checkbox-icon,
        .checkbox-input:checked+.checkbox-tile .checkbox-label {
            color: var(--wf-primary);
        }

        .checkbox-input:focus+.checkbox-tile {
            border-color: var(--wf-primary);
            box-shadow: 0 0 0 4px rgba(63, 62, 237, .18);
        }

        .checkbox-input:focus+.checkbox-tile:before {
            transform: scale(1);
            opacity: 1;
        }

        /* ---------- tile ---------- */
        .checkbox-tile {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            width: 102px;
            margin: 6px;
            min-height: 102px;
            border-radius: 14px;
            border: 1px solid var(--wf-tile-border);
            background-color: var(--wf-tile-bg);
            box-shadow: 0 6px 16px -10px rgba(8, 58, 94, .35);
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
            cursor: pointer;
            position: relative;
        }

        .checkbox-tile:hover {
            border-color: var(--wf-primary);
            transform: translateY(-4px);
            box-shadow: 0 14px 26px -12px rgba(63, 62, 237, .5);
        }

        .checkbox-tile:before {
            content: "";
            position: absolute;
            display: block;
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid var(--wf-checkbox-dot-border);
            background-color: var(--wf-tile-bg);
            border-radius: 50%;
            top: .35rem;
            left: .35rem;
            opacity: 0;
            transform: scale(0);
            transition: .25s ease;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='192' height='192' fill='%23FFFFFF' viewBox='0 0 256 256'%3E%3Crect width='256' height='256' fill='none'%3E%3C/rect%3E%3Cpolyline points='216 72.005 104 184 48 128.005' fill='none' stroke='%23FFFFFF' stroke-linecap='round' stroke-linejoin='round' stroke-width='32'%3E%3C/polyline%3E%3C/svg%3E");
            background-size: 12px;
            background-repeat: no-repeat;
            background-position: 50% 50%;
            z-index: 2;
        }

        .checkbox-tile:hover:before {
            transform: scale(1);
            opacity: 1;
        }

        .checkbox-icon {
            transition: .375s ease;
            color: var(--wf-tile-icon);
            padding: 6px;
        }

        .checkbox-icon svg {
            width: 3rem;
            height: 3rem;
        }

        .checkbox-icon img {
            max-width: 100%;
        }

        .checkbox-label {
            color: var(--wf-tile-label);
            transition: .375s ease;
            text-align: center;
        }

        .alljobPortals {
            height: auto;
        }

        /* ---------- modal ---------- */
        .modal-body {
            padding: 10px;
        }

        .modal-content {
            background: var(--wf-card-bg, #fff);
        }

        .modal-title {
            color: var(--wf-ink, #083A5E);
        }

        /* ---------- scrollbars (indigo) ---------- */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background-color: var(--wf-scroll-track);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            border-radius: 10px;
            background: linear-gradient(180deg, var(--wf-primary), var(--wf-primary-2));
        }

        .hide::-webkit-scrollbar {
            width: .5em;
        }

        .hide::-webkit-scrollbar-thumb {
            background-color: transparent;
        }

        .hide::-webkit-scrollbar-track {
            background-color: transparent;
        }
    </style>

    <link href="{{ url('assets/css/jobpoststyle.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

    <div class="content-body" style="padding-top: 4rem">
        <div class="container-fluid row" style="
        max-height: calc(100vh - 100px);
        overflow: auto;
    ">
            <div class="col-xl-7 col-lg-7">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color: #fff;">Create Position
                        </h4>
                    </div>
                    <div class="card-body ccard-body">
                        <div class="basic-form">
                            <form action="{{ route('position.store') }}" method="post" id='createPosition'>
                                {{-- <form action="{{ url('add-position') }}"
                            method="post" id='createPosition'> --}}
                                @csrf
                                <div class="mb-3 mb-4 row">
                                    <div class="col-sm-12">
                                        <h5>Step 1 - Basic Information</h5>
                                    </div>
                                </div>

                                <input type="text" hidden id="jd_json" name="jd_json">
                                <div class="mb-3 row">
                                    <div class="col-sm-3">Select Client<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <select class="single-select" name='client_id' required>
                                            <option value="" disabled selected>
                                                Select Client</option>
                                            @foreach ($Clients as $client)
                                                <option value="{{ $client->id }}">{{ ucfirst($client->name) }}
                                                </option>
                                            @endforeach

                                        </select>
                                        @error('client_id')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="mb-3 row" style="margin-top:35px">
                                    <div class="col-sm-3">Choose Your JD <span style="color:red">*</span><small
                                            style="color:#43ae6d">(Select PDF
                                            File
                                            Only)</small></div>
                                    <div class="col-sm-9 ">
                                        <input type="file" class="form-control" style="padding-top: 9px !important;"
                                            value="" name="jd" accept="application/pdf" id="jdParser"
                                            onchange="getJd()" required>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col-sm-3">Management Fees<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <select class="single-select" name='management_fee' required
                                            onchange="getFlatAmount(this.value)" id="management_fee">
                                            <option value="" disabled selected>
                                                Select Percentage</option>
                                            <option value="0">Flat Amount
                                            </option>
                                            <option value="2">2%</option>
                                            <option value="3">3%</option>
                                            <option value="4">4%</option>
                                            <option value="5">5%</option>
                                            <option value="5.5">5.5%</option>
                                            <option value="6">6%</option>
                                            <option value="6.33">6.33%</option>
                                            <option value="6.5">6.5%</option>
                                            <option value="7">7%</option>
                                            <option value="7.33">7.33%</option>
                                            <option value="7.5">7.5%</option>
                                            <option value="8">8%</option>
                                            <option value="8.33">8.33%</option>
                                            <option value="10">10%</option>

                                        </select>
                                        @error('client_id')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 row collapse" id="flatAmount">
                                    <div class="col-sm-3">Enter Flat Amount
                                    </div>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" name='flat_amount'>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-3">Position Name<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" value="" name="position_name"
                                            placeholder="Position Name" value="{{ old('position_name') }}"
                                            id="position_name">
                                        @error('position_name')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col-sm-3">Is Remote (WFH)<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <select name="is_remote_work" class="single-select" id="is_remote_work"
                                            onchange="showLocation(this)">
                                            <option value="0" selected>No
                                            </option>
                                            <option value="1">Yes</option>
                                        </select>
                                        @error('is_remote_work')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3 row" id="showLocation">
                                    <div class="col-sm-3">Location<span style="color:red">*</span></div>
                                    <div class="col-sm-3">
                                        <select class="default form-control wide" name="countries" id="country"
                                            onchange="getStateList()">
                                            <option value="" disabled selected>
                                                Country</option>
                                            @foreach ($CountryList as $country)
                                                <option value="{{ $country->id }}">
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <select class="default form-control wide" name="states" id="state"
                                            onchange="getCityList();">
                                            <option value="" disabled selected>
                                                State</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3">
                                        <select class="default form-control wide" name="city" id="city">
                                            <option value="" disabled selected>
                                                City</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col-sm-3">Postal Code<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" value="" name="postal_code"
                                            placeholder="Postal Code" value="{{ old('postal_code') }}" data-max="6">
                                    </div>

                                </div>

                                <div class="collapse" id="loader">
                                    <h5 style="padding-left:300px;margin-top:-10px">
                                        <img src="{{ url('assets/images/agif.gif') }}" height="100px"
                                            width="100px"><br>
                                        <h4
                                            style="padding-left:292px;margin-top: -19px;
                                                             margin-bottom: 73px;color:#4d4ccc">
                                            Please Wait...</h4>
                                    </h5>


                                </div>

                                <div class="mt-5 mb-3 mb-4 row" style="margin-top: 9% !important;">
                                    <div class="col-sm-12" style="margin-bottom: 10px;">
                                        <h5>Step 2 - Enter General Information
                                        </h5>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col-sm-3">Close By Date<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <input type="date" class="form-control" name="close_date"
                                            placeholder="Close Date">
                                        @error('close_date')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>
                                <div class="mb-3 row">
                                    <div class="col-sm-3">No of openings<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <input type="Number" class="form-control" name="openings"
                                            placeholder="Openings" value={{ old('openings') }}>
                                        @error('openings')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>


                                <div class="mt-5 mb-3 mb-4 row" style="margin-top: 9% !important;">
                                    <div class="col-sm-12" style="margin-bottom: 10px;">
                                        <h5>Step 3 - Enter Essential Information
                                        </h5>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col-sm-3">Qualification<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <select name="edu_qualification" class="single-select" id="select2Multiple">

                                            <option value="" disabled selected>
                                                Select Qualification</option>
                                            <option>10th</option>
                                            <option>12th</option>
                                            <option>Under Graduate</option>
                                            <option> Any Graduate</option>
                                            <option> Bachelor of Agriculture
                                                (B.Sc. (Agriculture))
                                            </option>
                                            <option> Bachelor of Architecture
                                                (B.Arch.)</option>
                                            <option> Bachelor of Arts (B.A.)
                                            </option>
                                            <option> Bachelor of Ayurvedic
                                                Medicine &amp; Surgery
                                                (B.A.M.S.)</option>
                                            <option> Bachelor of Business
                                                Administration (B.B.A.)
                                            </option>
                                            <option>Bachelor of Commerce
                                                (B.Com.)</option>
                                            <option> Bachelor of Computer
                                                Applications (B.C.A.)</option>
                                            <option> Bachelor of Computer
                                                Science (B.Sc. (Computer
                                                Science))</option>
                                            <option> Bachelor of Dental Surgery
                                                (B.D.S.)</option>
                                            <option> Bachelor of Design (B.Des.
                                                - B.D.)</option>
                                            <option> Bachelor of Education
                                                (B.Ed.)</option>
                                            <option> Bachelor of Engineering -
                                                Bachelor of Technology
                                                (B.E./B.Tech.)</option>
                                            <option> Bachelor of Fine Arts (BFA
                                                - BVA)</option>
                                            <option> Bachelor of Fisheries
                                                Science (B.F.Sc. - B.Sc.
                                                (Fisheries))</option>
                                            <option> Bachelor of Home Science
                                                (B.A. - B.Sc. (Home
                                                Science))</option>
                                            <option> Bachelor of Homeopathic
                                                Medicine and Surgery
                                                (B.H.M.S.)</option>
                                            <option> Bachelor of Laws (L.L.B.)
                                            </option>
                                            <option> Bachelor of Library Science
                                                (B.Lib. - B.Lib.Sc.)
                                            </option>
                                            <option> Bachelor of Mass
                                                Communications (B.M.C. - B.M.M.)
                                            </option>
                                            <option> Bachelor of Medicine and
                                                Bachelor of Surgery
                                                (M.B.B.S.)</option>
                                            <option> Bachelor of Nursing (B.Sc.
                                                (Nursing))</option>
                                            <option> Bachelor of Pharmacy
                                                (B.Pharm.)</option>
                                            <option> Bachelor of Physical
                                                Education (B.P.Ed.)</option>
                                            <option> Bachelor of Physiotherapy
                                                (B.P.T.)</option>
                                            <option> Bachelor of Science (B.Sc.)
                                            </option>
                                            <option> Bachelor of Social Work
                                                (BSW or B.A. (SW))</option>
                                            <option> Bachelor of Veterinary
                                                Science &amp; Animal
                                                Husbandry (B.V.Sc.)
                                            <option>
                                            <option>Doctor of Medicine in
                                                Homoeopathy (M.D.
                                                (Homoeopathy))</option>
                                            <option>Master in Home Science (M.A.
                                                - M.Sc. (Home Science))
                                            </option>
                                            <option>Master of Architecture
                                                (M.Arch.)</option>
                                            <option>Master of Arts (M.A.)
                                            </option>
                                            <option>Master of Business
                                                Administration (M.B.A.)</option>
                                            <option>Master of Chirurgiae (M.Ch.)
                                            </option>
                                            <option>Master of Commerce (M.Com.)
                                            </option>
                                            <option>Master of Computer
                                                Applications (M.C.A.)</option>
                                            <option>Master of Dental Surgery
                                                (M.D.S.)</option>
                                            <option>Master of Design (M.Des. -
                                                M.Design.)</option>
                                            <option>Master of Education (M.Ed.)
                                            </option>
                                            <option>Master of Engineering -
                                                Master of Technology
                                                (M.E./M.Tech.)</option>
                                            <option>Master of Fine Arts (MFA -
                                                MVA)</option>
                                            <option>Master of Fishery Science
                                                (M.F.Sc. - M.Sc.
                                                (Fisheries))</option>
                                            <option>Master of Laws (L.L.M.)
                                            </option>
                                            <option>Master of Library Science
                                                (M.Lib. - M.Lib.Sc.)
                                            </option>
                                            <option>Master of Mass
                                                Communications (M.M.C - M.M.M.)
                                            </option>
                                            <option>Master of Pharmacy (M.Pharm)
                                            </option>
                                            <option>Master of Philosophy
                                                (M.Phil.)</option>
                                            <option>Master of Physical Education
                                                (M.P.Ed. - M.P.E.)
                                            </option>
                                            <option>Master of Physiotherapy
                                                (M.P.T.)</option>
                                            <option>Master of Science (M.Sc.)
                                            </option>
                                            <option>Master of Science in
                                                Agriculture (M.Sc.
                                                (Agriculture))</option>
                                            <option>Master of Social Work
                                                (M.S.W. or M.A. (SW))</option>
                                            <option>Master of Surgery (M.S.)
                                            </option>
                                            <option>Master of Veterinary Science
                                                (M.V.Sc.)</option>
                                            <option>Charted Accountant</option>
                                        </select>
                                        @error('edu_qualification')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col-sm-3">Education<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <input type="text" class="as_colorpicker form-control asColorPicker-input"
                                            value="" name="specification" placeholder="Specification">
                                        @error('specification')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 row">

                                    <div class="col-sm-3">Enter Skills<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <select name="skill_set[]" class=""
                                            placeholder="Enter skills by comma sepration" id="skills"
                                            multiple="multiple">
                                        </select>
                                        @error('skill_set')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                        <small class="p-2">Enter multiple skills
                                            with (,) comma separated </small>
                                        <p></p>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-3">Job
                                        Description<span style="color:red">*</span>

                                    </div>

                                    <div class="col-9">
                                        <div id="editor" style="height: 200px;">
                                            {!! old('job_description') !!}</div>

                                        <textarea name="job_description" id="hiddenArea" style="display:none;">{{ old('job_description') }}</textarea>
                                        @error('job_description')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mt-5 mb-3 mb-4 row" style="margin-top: 9% !important;">
                                    <div class="col-sm-12" style="margin-bottom: 10px;">
                                        <h5>Step 4 - Enter Salary Information
                                        </h5>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-3">Type<span style="color:red">*</span></div>
                                    <div class="col-sm-4">
                                        <select name="salary_type" class="single-select">
                                            <option value="INR" selected>INR
                                            </option>
                                            <option value="USD">USD</option>
                                            <option value="POUND">POUND</option>
                                            <option value="DIRHAM">DIRHAM
                                            </option>
                                        </select>
                                        @error('salary_type')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-5">
                                        <select name="pay_type" class="single-select">
                                            <option value="annually" selected>
                                                Annually</option>
                                            <option value="monthly">Monthly
                                            </option>
                                            <option value="hourly">Hourly
                                            </option>
                                        </select>
                                        @error('pay_type')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-3">
                                        Salary (INR)<span style="color:red">*</span>
                                    </div>

                                    {{-- Minimum Salary --}}
                                    <div class="col-sm-4">
                                        <select name="min_salary" id="min_salary" class="single-select salary-select">
                                            <option value="">Select Min Salary</option>
                                            <option value="5000">05 Thousand</option>
                                            <option value="10000">10 Thousand</option>
                                            <option value="20000">20 Thousand</option>
                                            <option value="30000">30 Thousand</option>
                                            <option value="50000">50 Thousand</option>

                                            @for ($i = 1; $i < 50; $i++)
                                                <option value="{{ $i * 100000 }}">
                                                    {{ $i }} Lacs
                                                </option>
                                            @endfor
                                        </select>

                                        <input type="number" id="min_salary_custom" name="min_salary_custom"
                                            class="form-control mt-2 salary-custom"
                                            placeholder="Custom Min Salary (e.g. 5.540 Lacs)" min="0"
                                            step="any">
                                    </div>

                                    {{-- Maximum Salary --}}
                                    <div class="col-sm-5">
                                        <select name="max_salary" id="max_salary" class="single-select salary-select">
                                            <option value="">Select Max Salary</option>
                                            <option value="10000">10 Thousand</option>
                                            <option value="20000">20 Thousand</option>
                                            <option value="30000">30 Thousand</option>
                                            <option value="50000">50 Thousand</option>

                                            @for ($i = 1; $i <= 50; $i++)
                                                <option value="{{ $i * 100000 }}">
                                                    {{ $i }} Lacs
                                                </option>
                                            @endfor
                                        </select>

                                        <input type="number" id="max_salary_custom" name="max_salary_custom"
                                            class="form-control mt-2 salary-custom"
                                            placeholder="Custom Max Salary (e.g. 10.540 Lacs)" min="0"
                                            step="any">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-3">Job Type<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <select name="job_type" class="single-select">
                                            <option value="Full Time">Full Time
                                            </option>
                                            <option value="Part Time">Part Time
                                            </option>
                                            <option value="Temporary">Temporary
                                            </option>
                                            <option value="Contract">Contract
                                            </option>
                                            <option value="Internship">
                                                Internship</option>
                                        </select>
                                        @error('job_type')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-3">Experience<span style="color:red">*</span></div>
                                    <div class="col-sm-4">
                                        <select name="min_year_exp" id="minYearExp" class="single-select">
                                            <option value="" selected disabled>
                                                Select Min Experience</option>
                                            @for ($i = 0; $i <= 15; $i++)
                                                <option value="{{ $i }}">
                                                    {{ $i }} Year</option>
                                            @endfor
                                        </select>
                                        @error('min_year_exp')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-5">
                                        <select name="max_year_exp" id="maxYearExp" class="single-select">
                                            <option value="" selected disabled>
                                                Select Max Experience</option>
                                            @for ($i = 0; $i <= 30; $i++)
                                                <option value="{{ $i }}">
                                                    {{ $i }} Year</option>
                                            @endfor
                                        </select>
                                        @error('max_year_exp')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>


                                <div class="mt-5 mb-3 mb-4 row" style="margin-top: 9% !important;">
                                    <div class="col-sm-12" style="margin-bottom: 10px;">
                                        <h5>Step 5 - Enter Experience Information</h5>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-3">Select Industry<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <select name="industry" class="single-select">
                                            <option value="" disabled selected>
                                                Select Industry</option>
                                            <option value="IT-Software / Software Services">
                                                IT-Software /
                                                Software Services
                                            </option>
                                            <option value="BPO / Call Centre / ITES">
                                                BPO / Call Centre /
                                                ITES
                                            </option>

                                            <option value="Automotive / Auto Ancillary / Auto Components">
                                                Automotive / Auto Ancillary /
                                                Auto Components</option>

                                            <option value="Accounting / Finance">
                                                Accounting / Finance
                                            </option>
                                            <option value="Advertising / PR / MR / Event Management">
                                                Advertising / PR / MR / Event
                                                Management</option>

                                            <option value="Agriculture / Diary">
                                                Agriculture / Diary
                                            </option>

                                            <option value="Airlines">Airlines
                                            </option>
                                            <option value="Animation / Gaming">
                                                Animation / Gaming
                                            </option>

                                            <option value="Architecture / Interior Design">
                                                Architecture /
                                                Interior Design</option>
                                            <option value="Aviation / Aerospace">
                                                Aviation / Aerospace
                                            </option>
                                            <option value="Banking / Financial Services / Broking">
                                                Banking
                                                /
                                                Financial Services / Broking
                                            </option>
                                            <option value="Brewery / Distillery">
                                                Brewery / Distillery
                                            </option>
                                            <option value="Broadcasting">
                                                Broadcasting</option>

                                            <option value="Ceramics / Sanitary ware">
                                                Ceramics /
                                                Sanitary
                                                ware</option>
                                            <option value="Chemicals / Petro Chemicals / Plastics / Rubber">
                                                Chemicals / Petro
                                                Chemicals
                                                / Plastics / Rubber</option>
                                            <option value="Construction / Engineering / Cement / Metals">
                                                Construction /
                                                Engineering
                                                /
                                                Cement / Metals</option>
                                            <option value="Consumer Electronics / Appliances / Durables">
                                                Consumer Electronics /
                                                Appliances / Durables</option>
                                            <option value="Courier / Transportation / Freight / Warehousing">
                                                Courier /
                                                Transportation /
                                                Freight / Warehousing</option>
                                            <option value="Education / Teaching / Training">
                                                Education /
                                                Teaching / Training</option>
                                            <option value="Electricals /  Switchgears">
                                                Electricals /
                                                Switchgears</option>
                                            <option value="Export / Import">
                                                Export / Import</option>

                                            <option value="Glass/ Glassware">
                                                Glass/ Glassware</option>

                                            <option value="Facility Management">
                                                Facility Management
                                            </option>

                                            <option value="Fertilizers / Pesticides">
                                                Fertilizers /
                                                Pesticides</option>
                                            <option value="FMCG / Food / Beverages">
                                                FMCG / Food /
                                                Beverages
                                            </option>
                                            <option value="Food Processing">Food
                                                Processing</option>

                                            <option value="Gems / Jewelry">Gems
                                                / Jewelry</option>

                                            <option value="Government / Defence">
                                                Government / Defence
                                            </option>
                                            <option value="Heat Ventilation / Air Conditioning">
                                                Heat
                                                Ventilation / Air Conditioning
                                            </option>
                                            <option value="Industrial Products / Heavy Machinery">
                                                Industrial
                                                Products / Heavy Machinery
                                            </option>
                                            <option value="Insurance">Insurance
                                            </option>

                                            <option value="Iron &amp; Steel">
                                                Iron &amp; Steel</option>

                                            <option value="IT - Hardware &amp; Networking">
                                                IT -
                                                Hardware
                                                &amp; Networking</option>
                                            <option value="KPO / Research Analysis">
                                                KPO / Research
                                                Analysis
                                            </option>
                                            <option value="Legal">Legal</option>
                                            <option value="Media / Entertainment / Internet">
                                                Media /
                                                Entertainment / Internet
                                            </option>
                                            <option value="Internet / E-commerce">
                                                Internet /
                                                E-commerce
                                            </option>
                                            <option value="Leather / Medical / Hospitals">
                                                Leather / Medical
                                                / Hospitals</option>
                                            <option value="Medical Devices / Equipment">
                                                Medical
                                                Devices /
                                                Equipment</option>
                                            <option value="Mining / Quarrying">
                                                Mining / Quarrying
                                            </option>

                                            <option value="NGO / Social Service / Regulators / Industry Associations">
                                                NGO /
                                                Social
                                                Service / Regulators / Industry
                                                Associations</option>

                                            <option value="Office Equipment / Automation">
                                                Office Equipment /
                                                Automation</option>
                                            <option value="Oil &amp; Gas / Energy / Power Infrastructure">
                                                Oil &amp; Gas / Energy / Power
                                                Infrastructure</option>

                                            <option value="Pulp &amp; Paper">
                                                Pulp &amp; Paper</option>

                                            <option value="Pharma / Biotech / Clinical Research">
                                                Pharma /
                                                Biotech / Clinical Research
                                            </option>
                                            <option value="Printing / Packaging">
                                                Printing / Packaging
                                            </option>
                                            <option value="Publishing">
                                                Publishing</option>

                                            <option value="Real Estate / Property">
                                                Real Estate /
                                                Property
                                            </option>
                                            <option value="Recruitment / Staffing">
                                                Recruitment /
                                                Staffing
                                            </option>
                                            <option value="Retail/Wholesale">
                                                Retail/Wholesale</option>

                                            <option value="Security / Law Enforcement">
                                                Security / Law
                                                Enforcement</option>
                                            <option value="Semiconductors/Electronics">
                                                Semiconductors/Electronics
                                            </option>
                                            <option value="Shipping/Marine">
                                                Shipping/Marine</option>

                                            <option value="Strategy/    Management Consulting">
                                                Strategy/
                                                Management Consulting</option>
                                            <option value="Sugar">Sugar</option>
                                            <option value="Telecom/ISP">
                                                Telecom/ISP</option>

                                            <option value="Textiles/Garments/Accessories">
                                                Textiles/Garments/Accessories
                                            </option>
                                            <option value="Travel/Hotels/Restaurants">
                                                Travel/Hotels/Restaurants
                                            </option>
                                            <option value="Tyres">Tyres</option>
                                            <option value="Water Treatment / Waste Management">
                                                Water
                                                Treatment / Waste Management
                                            </option>
                                            <option value="Wellness/Fitness/Sports/Beauty">
                                                Wellness/Fitness/Sports/Beauty
                                            </option>
                                            <option value="Fintech">
                                                Fintech</option>
                                            <option value="Others">Others
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-3">Job For<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <select name="gender" class="single-select" id="gender">
                                            <option value="" disabled selected>
                                                Select Gender</option>
                                            <option value="male&female">Male And
                                                Female</option>
                                            <option value="male">Male Only
                                            </option>
                                            <option value="female">Female Only
                                            </option>
                                        </select>
                                        @error('gender')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col-sm-3">Job Location<span style="color:red">*</span></div>
                                    <div class="col-sm-9">
                                        <select name="is_local" class="single-select">
                                            <option value="1">National</option>
                                            <option value="0">International
                                            </option>
                                        </select>

                                        @error('is_local')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-sm-3">Position For</div>
                                    <div class="col-sm-9">
                                        <select name="position_for" class="single-select">
                                            <option value="">select</option>
                                            <option value="franchise" selected>Franchise</option>
                                            <option value="partner">Partner</option>
                                            <option value="both">Both</option>
                                        </select>
                                        @error('position_for')
                                            <span style="color:red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                @if (in_array(auth()->user()->id, [4, 25]))
                                    <div class="mb-3 row">
                                        <div class="col-sm-3">Visible In White Force+</div>
                                        <div class="col-sm-9">
                                            <select name="visible_in_plus" class="single-select">
                                                <option value="0">No</option>
                                                <option value="1">Yes</option>
                                            </select>

                                            @error('visible_in_plus')
                                                <span style="color:red">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                @endif


                                <div id="shine_portals_form" class="col-sm-12">

                                </div>
                                <div id="clickindia_portals_form" class="col-sm-12">

                                </div>
                                <div id="monster_portals_form" class="col-sm-12">

                                </div>
                                <div id="jora_portals_form" class="col-sm-12">

                                </div>
                                <div id="naukri_portals_form" class="col-sm-12">

                                </div>
                                <div id="jooble_portals_form" class="col-sm-12">

                                </div>
                                <div id="timesjob_portals_form" class="col-sm-12">

                                </div>
                                <div id="googlejob_portals_form" class="col-sm-12">

                                </div>
                                <div id="ziprecruiter_portals_form" class="col-sm-12">

                                </div>
                                <div id="reed_portal_form" class="col-sm-12">

                                </div>





                                <center style="margin-top: 9% !important;"><button type="submit"
                                        id="createPositionButton"
                                        class="btn btn-primary btn-sm w-100 disableBtnAfterSubmit" name="submit"> <span
                                            class="fa fa-plus"></span>&nbsp;
                                        Create Job Position</button></center>


                        </div>

                    </div>
                </div>
            </div>


            {{-- id="stickytypeheader" --}}
            <div class="col-xl-5 col-lg-5"
                style="
            position: sticky;
            top: 0;
            height: max-content;
            align-self: start;margin-top: 1%;
        ">
                <fieldset class="checkbox-group">
                    <h5>Choose Your National Portal</h5>

                    <div class="form-check form-switch form-switch-sm">
                        <input class="form-check-input" type="checkbox" onclick="toggleJobProtals();" id="toogle_id">
                        <label class="form-check-label" for="flexSwitchCheckDefault">This toggle only for
                            <b>National
                                Job</b> portals.</label>
                    </div>


                    <div class="d-flex flex-wrap justify-content-evenly">

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" class="checkbox-input " value="shine"
                                    id="shine" onchange="showShineForm();">
                                <span class="checkbox-tile" style="overflow:hidden;border:2px solid #1976c6;">
                                    <span
                                        style="background: linear-gradient(90deg, rgba(13,4,168,1) 0%, rgba(0,212,255,1) 100%);
                                padding: 3px 7px;
                                color: white;
                                font-size: 10px;
                                width: 100%;
                                position: absolute;
                                text-align: center;
                                rotate: 45deg;
                                translate: 35px -35px;">
                                        Paid
                                    </span>
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/shine.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" id="clickIndia" class="checkbox-input "
                                    value="clickIndia" onchange="showClickIndiaForm();">
                                <span class="checkbox-tile" style="overflow:hidden;border:2px solid #1976c6;">
                                    <span
                                        style="background: linear-gradient(90deg, rgba(13,4,168,1) 0%, rgba(0,212,255,1) 100%);
                                    padding: 3px 7px;
                                    color: white;
                                    font-size: 10px;
                                    width: 100%;
                                    position: absolute;
                                    text-align: center;
                                    rotate: 45deg;
                                    translate: 35px -35px;">
                                        Paid
                                    </span><span class="checkbox-icon">
                                        <img src="{{ url('images/jobpostingportal/clickIndia.png') }}" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" id="monster" class="checkbox-input "
                                    onchange="showMonsterForm();" value="monster">
                                <span class="checkbox-tile" style="overflow:hidden;border:2px solid #1976c6;">
                                    <span
                                        style="background: linear-gradient(90deg, rgba(13,4,168,1) 0%, rgba(0,212,255,1) 100%);
                                    padding: 3px 7px;
                                    color: white;
                                    font-size: 10px;
                                    width: 100%;
                                    position: absolute;
                                    text-align: center;
                                    rotate: 45deg;
                                    translate: 35px -35px;">
                                        Paid
                                    </span> <span class="checkbox-icon">
                                        <img src="{{ url('images/jobpostingportal/monster.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>

                        <!-- <div class="checkbox">
                                                                                <label class="checkbox-wrapper">
                                                                                    <input type="checkbox" id="naukri" onchange="showNaukriForm();" name="jobPortals[]" disabled
                                                                                        class="checkbox-input " value="naukri">
                                                                                        <span class="checkbox-tile" style="overflow:hidden;border:2px solid #1976c6;">
                                                                                            <span style="background: linear-gradient(90deg, rgba(13,4,168,1) 0%, rgba(0,212,255,1) 100%);
                                    padding: 3px 7px;
                                    color: white;
                                    font-size: 10px;
                                    width: 100%;
                                    position: absolute;
                                    text-align: center;
                                    rotate: 45deg;
                                    translate: 35px -35px;">
                                                                                                Paid
                                                                                            </span>  <span class="checkbox-icon">
                                                                                            <img src="{{ url('images/jobpostingportal/Naukri.jpg') }}" alt="">
                                                                                        </span>

                                                                                    </span>
                                                                                </label>
                                                                            </div> -->
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" id="timesjob" name="jobPortals[]" class="checkbox-input "
                                    value="timesjob" onchange="showTimesJobForm();">
                                <span class="checkbox-tile" style="overflow:hidden;border:2px solid #1976c6;">
                                    <span
                                        style="background: linear-gradient(90deg, rgba(13,4,168,1) 0%, rgba(0,212,255,1) 100%);
                                    padding: 3px 7px;
                                    color: white;
                                    font-size: 10px;
                                    width: 100%;
                                    position: absolute;
                                    text-align: center;
                                    rotate: 45deg;
                                    translate: 35px -35px;">
                                        Paid
                                    </span> <span class="checkbox-icon">
                                        <img src="{{ url('images/jobpostingportal/TimesJobs-logo.png') }}"
                                            alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" id="linkedinATS"
                                    class="checkbox-input jobportal" value="linkedinATS">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/linkedin.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" class="checkbox-input jobportal"
                                    value="linkedin">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/Linkedin1.png') }}" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" id="facebook" name="jobPortals[]"
                                    class="checkbox-input jobportal" value="facebook">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/facebook.png') }}" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" id="google" name="jobPortals[]"
                                    class="checkbox-input jobportal" value="google" onchange="showGoogleJobForm();">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/google.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" class="checkbox-input jobportal"
                                    value="jobIsJob">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/jobisjob.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" class="checkbox-input jobportal"
                                    value="careerJet">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('images/jobpostingportal/careerjet.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" id="indeed" name="jobPortals[]"
                                    class="checkbox-input jobportal" value="indeed">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('images/jobpostingportal/Indeed-logo.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" id="jooble" name="jobPortals[]"
                                    class="checkbox-input jobportal" value="jooble" onchange="showJoobleForm();">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/Jooble1.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" id="drJob"
                                    class="checkbox-input jobportal" value="drJob">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('images/jobpostingportal/dr-logo-org.webp') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" id="adzuna_india"
                                    class="checkbox-input jobportal" value="adzuna_india">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('images/jobpostingportal/Adzuna_Logo.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" id="jora" onchange="showJoraForm();"
                                    class="checkbox-input jobportal" value="jora">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('images/jobpostingportal/jora.jpg') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>


                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" class="checkbox-input jobportal"
                                    value="postJobFree">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('images/jobpostingportal/postJobFree.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>



                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" id="whatJobs" name="jobPortals[]"
                                    class="checkbox-input jobportal" value="whatJobs">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/whatjobs.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" class="checkbox-input jobportal"
                                    value="jobsora">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/jobsora.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="learn4good" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="learn4good" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/learn4good.jpg') }}" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="jobgrin" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="jobgrin" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/jobgrin.png') }}" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="careerbliss" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="careerbliss" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/careerbliss.png') }}" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="theindiajobs" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="theindiajobs" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/theIndiaJobs.png') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="jobrapido" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="jobrapido" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/jobrapido.webp') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="jobisite" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="jobisite" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/jobisite.jpg') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="talent" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="talent" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/talent.png') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="econjobs" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="econjobs" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/econ.png') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="carijobs" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="carijobs" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/cari.png') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="bebee" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="bebee" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/bebee.jpg') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="jobinventory" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="jobinventory" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/jobinventory.png') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="easyhire" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="easyhire" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/easyhire.png') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="jazzhr" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="jazzhr" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/jazzhr.jpg') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="jobvertise" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="jobvertise" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/jobvertise.jpg') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="sercanto" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="sercanto" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/sercanto.png') }}" width="300px" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="jooble" name="jobPortals[]"
                                    class="checkbox-input jobportal" id="Jobeol" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('assets/images/logos/jobeol.png') }}" width="300px"
                                            alt="">
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" class="checkbox-input" value="happiest"
                                    checked>
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/HappiestResume.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" class="checkbox-input" value="whiteforce"
                                    checked>
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/whiteforce.png') }}" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>

                    </div>


                </fieldset>
                <br>
                <fieldset class="checkbox-group">
                    <h5>Choose Your International Portal</h5>
                    <div class="form-check form-switch form-switch-sm">
                        <input class="form-check-input" type="checkbox" onclick="toggleInternationalJobProtals();"
                            id="toogle_international_id">
                        <label class="form-check-label" for="flexSwitchCheckDefault">This toggle only for
                            <b>International
                                Job</b> portals.</label>
                    </div>

                    <div class="d-flex flex-wrap justify-content-evenly">
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="job_vertise_inter" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/jobvertise.webp') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="my_job_helper_inter" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/MyJobHelper.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="cv_libaray_inter" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/CVLibrary.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="adzuna_inter" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('images/jobpostingportal/Adzuna_Logo.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>


                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="whatjobs_inter" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/whatjobs.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" id="ziprecruiter_inter"
                                    onchange="showZiprecruiterForm();" class="checkbox-input in_jobportal"
                                    value="ziprecruiter_inter">
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/ziprecruiter.png') }}" alt="">
                                    </span>


                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="times_ascent_inter" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/TimeAscent.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="tanqeeb_inter" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/tanqeeb.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="canada_jobs" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/canada.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" name="jobPortals[]" class="checkbox-input "
                                    onchange="showReedForm();" id="reed" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/reed.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="eluta" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/eluta.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="jobswype" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/jobswype.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="workcircle" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/workcircle.png') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="juju" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/juju.jpg') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="builtin" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('logo/builtin.jpg') }}" alt="">
                                    </span>

                                </span>
                            </label>
                        </div>

                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" value="jobxoom" name="jobPortals[]"
                                    class="checkbox-input in_jobportal" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <img src="{{ url('assets/images/logos/jobxoom.jpg') }}" alt="">
                                    </span>
                                </span>
                            </label>
                        </div>

                    </div>
                </fieldset>
            </div>

        </div>
        </form>
    </div>

    <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="mx-4 my-2 col-12">
                    <h5 class="modal-title">Select Job Template</h5>
                </div>
                <div class="modal-body" id="template" style="overflow: auto; position:relative; margin:5px;">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light collapse" data-bs-dismiss="modal"
                        id="close_template">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"
        integrity="sha512-rstIgDs0xPgmG6RX1Aba4KV5cWJbAMcvRCVmglpam9SoHZiUCyQVDdH2LPlxoHtrv17XWblE/V/PP+Tr04hbtA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <link rel="stylesheet" href="{{ asset('/richtexteditor/rte_theme_default.css') }}" />
    <script type="text/javascript" src="{{ asset('/richtexteditor/rte.js') }}"></script>
    <script type="text/javascript" src="{{ asset('/richtexteditor/plugins/all_plugins.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            window.quill = new Quill('#editor', {
                theme: 'snow'
            });
            const oldJD = document.getElementById('hiddenArea').value;
            if (oldJD) {
                quill.clipboard.dangerouslyPasteHTML(oldJD);
            }
            quill.on('text-change', function() {
                document.getElementById('hiddenArea').value =
                    quill.root.innerHTML;
            });
        });
    </script>

    <script>
        $('#country').val(101);
        getStateList();

        function getStateList() {
            const countryId = $('#country').val(); // Replace with the desired country ID
            $.ajax({
                url: "{{ url('get-state') }}" + "/" + countryId,
                type: 'GET',
                success: function(response) {
                    console.log(response);
                    const selectElement = $('#state');
                    selectElement.empty();
                    const option = $('<option>').val('').text('Select State');
                    selectElement.append(option);
                    selectElement.html(response.html);
                    // $.each(response, function(id, name) {
                    //     const option = $('<option>').val(id).text(name);
                    //     selectElement.append(option);
                    // });
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });

        }

        function getCityList() {
            const stateId = $('#state').val();
            $.ajax({
                url: "{{ url('get-city') }}" + "/" + stateId,
                type: 'GET',
                success: function(response) {
                    console.log(response);
                    const selectElement = $('#city');
                    selectElement.empty();
                    const option = $('<option>').val('').text('Select City');
                    selectElement.append(option);
                    selectElement.html(response.html);
                    // $.each(response, function(id, name) {
                    //     const option = $('<option>').val(id).text(name);
                    //     selectElement.append(option);
                    // });
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        }

        function getFlatAmount(e) {
            var flat = document.querySelector('#flatAmount');
            if (e === "0") {
                flat.classList.remove('collapse');
            } else {
                flat.classList.add('collapse');
            }
        }

        $.validator.addMethod(
            "customFlatAmountRequired",
            function(value, element) {
                // Get the value of managment_fee field
                var managment_fee = parseFloat($("#management_fee").val());

                // Check if managment_fee is equal to 0
                if (managment_fee === 0) {
                    // If managment_fee is 0, then flat_amount is required
                    return value.trim() !== "";
                }

                // If managment_fee is not 0, then flat_amount is not required
                return true;
            },
            " Amount is required when Management Fee is Flat Amount."
        );

        $.validator.addMethod(
            "locationRequired",
            function(value, element) {
                var remote = $("#is_remote_work").val();
                if (remote == "0") {
                    return value != "";
                }
                return true;
            },
            "Location is required when Remote Work is No"
        );

        $(document).ready(function($) {

            $("#createPosition").validate({
                rules: {
                    client_id: "required",
                    position_name: "required",
                    openings: {
                        required: true,
                        min: 1,
                    },
                    job_description: "required",
                    management_fee: "required",
                    flat_amount: {
                        customFlatAmountRequired: true,
                    },
                    min_year_exp: "required",
                    max_year_exp: "required",
                    specification: "required",
                    salary_type: "required",
                    pay_type: "required",
                    min_salary: "required",
                    max_salary: "required",
                    job_Type: "required",
                    industry: "required",
                    gender: "required",
                    is_remote_work: "required",
                    countries: {
                        locationRequired: true
                    },
                    states: {
                        locationRequired: true
                    },
                    city: {
                        locationRequired: true
                    },

                    "skill_set[]": "required",
                    edu_qualification: "required",
                    close_date: "required",
                },
                messages: {
                    client_id: "Select Client",
                    position_name: "Enter Position Name",
                    openings: {
                        required: "Enter Openings",
                        min: "Enter Positive value",
                    },
                    job_description: "Enter Job Description",
                    management_fee: "Select Management Fees",
                    min_year_exp: "Select Minimum Experience",
                    max_year_exp: "Select Maximum Experience",
                    specification: "Enter Education Specification",
                    salary_type: "Select Salary Type",
                    pay_type: "Select Pay Type",
                    min_salary: "Select minimum salary",
                    max_salary: "Select maximum salary",
                    job_Type: "Select Job Type ",
                    industry: "Select Industry",
                    gender: "Select Job For",
                    is_remote_work: "Select Is Remote ",
                    countries: "Select Country ",
                    states: "Select State ",
                    city: "Select city ",

                    "skill_set[]": "Enter Skills ",
                    edu_qualification: "Select Qualification",
                    close_date: "Select Close date",
                },
                errorPlacement: function(error, element) {
                    $('.disableBtnAfterSubmit').prop('disabled', false);
                    error.insertAfter(element);
                },
                submitHandler: function(form) {
                    $('.disableBtnAfterSubmit').prop('disabled', true);
                    form.submit();
                }

            });
        });

        $("#skills").select2({
            tags: true,
            tokenSeparators: [','],
            placeholder: "Enter skills (type and press comma or Enter)",
            width: '100%'
        });


        function dynamicOptionCreate(e) {
            var option = document.createElement('option');
            option.text = e;
            option.value = e;
            option.selected = true;
            return option;
        }

        $(document).ready(function() {
            $('#js-example-basic-multiple').select2();
        });

        $('.select-single').select2();
        $('.select-multiple').select2({
            tags: true,
            tokenSeparators: [',']
        });

        function selectDescription(e) {
            $.ajax({
                url: "position/create/" + e,
                success: function(result) {

                    var textarea = document.querySelector('#textarea');
                    textarea.innerText = result;
                    var a = document.querySelector('.modal-content');

                }
            });

        }


        function showShineForm() {
            var checkBox = document.getElementById("shine");
            if (checkBox.checked) {
                $.get("{{ url('get-portal-form') }}", {
                    portal: 'shine'
                }, function(response) {
                    $('#shine_portals_form').html(response);
                    // document.getElementById("shine_portals_form").scrollIntoView();

                });
            } else {
                $('#shinetext').remove();
            }
        }

        function showClickIndiaForm() {
            var checkBox = document.getElementById("clickIndia");
            if (checkBox.checked) {
                $.get("{{ url('get-portal-form') }}", {
                    portal: 'clickIndia'
                }, function(response) {
                    $('#clickindia_portals_form').html(response);
                    // document.getElementById("clickindia_portals_form").scrollIntoView();
                });
            } else {
                $('#clicktext').remove();
            }
        }

        function showMonsterForm() {
            var checkBox = document.getElementById("monster");
            if (checkBox.checked) {
                $.get("{{ url('get-portal-form') }}", {
                    portal: 'monster'
                }, function(response) {
                    $('#monster_portals_form').html(response);
                    // document.getElementById("monster_portals_form").scrollIntoView();
                });
            } else {
                $('#monstertext').remove();
            }
        }

        function showJoraForm() {
            var checkBox = document.getElementById("jora");
            if (checkBox.checked) {
                $.get("{{ url('get-portal-form') }}", {
                    portal: 'jora'
                }, function(response) {
                    $('#jora_portals_form').html(response);
                    // document.getElementById("jora_portals_form").scrollIntoView();
                });
            } else {
                $('#joratext').remove();
            }
        }

        function showNaukriForm() {
            var checkBox = document.getElementById("naukri");
            if (checkBox.checked) {
                $.get("{{ url('get-portal-form') }}", {
                    portal: 'naukri'
                }, function(response) {
                    $('#naukri_portals_form').html(response);
                    // document.getElementById("naukri_portals_form").scrollIntoView();
                });
            } else {
                $('#naukritext').remove();
            }
        }

        function showJoobleForm() {
            var checkBox = document.getElementById("jooble");
            if (checkBox.checked) {
                $.get("{{ url('get-portal-form') }}", {
                    portal: 'jooble'
                }, function(response) {
                    $('#jooble_portals_form').html(response);
                    // document.getElementById("jooble_portals_form").scrollIntoView();
                });
            } else {
                $('#joobletext').remove();
            }
        }

        function showTimesJobForm() {
            var checkBox = document.getElementById("timesjob");
            if (checkBox.checked) {
                $.get("{{ url('get-portal-form') }}", {
                    portal: 'timesjob'
                }, function(response) {
                    $('#timesjob_portals_form').html(response);
                    // document.getElementById("timesjob_portals_form").scrollIntoView();
                });
            } else {
                $('#timejobtext').remove();
            }
        }

        function showGoogleJobForm() {
            var checkBox = document.getElementById("google");
            if (checkBox.checked) {
                $.get("{{ url('get-portal-form') }}", {
                    portal: 'google'
                }, function(response) {
                    $('#googlejob_portals_form').html(response);
                    // document.getElementById("googlejob_portals_form").scrollIntoView();
                });
            } else {
                $('#googlejobtext').remove();
            }
        }

        function showZiprecruiterForm() {
            var checkBox = document.getElementById("ziprecruiter_inter");
            if (checkBox.checked) {
                $.get("{{ url('get-portal-form') }}", {
                    portal: 'ziprecruiter_inter'
                }, function(response) {
                    $('#ziprecruiter_portals_form').html(response);
                    // document.getElementById("ziprecruiter_portals_form").scrollIntoView();
                });
            } else {
                $('#ziprecruiter_portals_form').children().remove();
            }
        }

        function showReedForm() {
            var checkBox = document.getElementById("reed");
            if (checkBox.checked) {
                $.get("{{ url('get-portal-form') }}", {
                    portal: 'reed'
                }, function(response) {
                    $('#reed_portal_form').html(response);
                    // document.getElementById("ziprecruiter_portals_form").scrollIntoView();
                });
            } else {
                $('#reed_portal_form').children().remove();
            }
        }




        function toggleJobProtals() {
            var value = $("#toogle_id").is(":checked");
            $(".jobportal").click();
        }

        function toggleInternationalJobProtals() {
            var value = $("#toogle_international_id").is(":checked");
            $(".in_jobportal").click();
        }

        $(document).ready(function() {
            $('.select2-multiple').select2({
                placeholder: "Select",
                allowClear: true
            });
        });

        const jd = $('#jdParser')[0];

        function getJd() {}

        function getJobTemplate() {
            $.ajax({
                url: "{{ url('get-job-template') }}",
                type: "GET",
                success: function(response) {
                    console.log(response);

                    $("#template").empty();
                    $("#template").html(response);
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }




        function addTemplate(event) {
            const parentElement = event.target.closest('.project-info');
            const jobTemplateDiv = parentElement.querySelector('.jobTemplate');
            const templateContent = jobTemplateDiv.innerHTML; // get HTML, not plain text
            quill.root.innerHTML = templateContent;
            document.querySelector('#close_template').click();
        }



        function showLocation(e) {
            var location = e.value;
            if (location == "1") {
                document.querySelector('#showLocation').classList.add('collapse')
            } else {
                document.querySelector('#showLocation').classList.remove('collapse');
            }
        }
    </script>

    <script>
        async function fillLocation(location) {
            if (!location) return;
            console.log("Filling Location:", location);
            if (location.postal_code) {
                $('[name="postal_code"]').val(location.postal_code);
            }
            const countryOption = $("#country option").filter(function() {
                return $(this).text().trim().toLowerCase() ===
                    location.country.trim().toLowerCase();
            }).first();

            if (!countryOption.length) {
                console.warn("Country not found:", location.country);
                return;
            }

            $("#country").val(countryOption.val());
            console.log("Country selected:", location.country);

            // 2️⃣ LOAD STATES
            await getStateList();

            // 3️⃣ STATE
            const stateOption = $("#state option").filter(function() {
                return $(this).text().trim().toLowerCase() ===
                    location.state.trim().toLowerCase();
            }).first();

            if (!stateOption.length) {
                console.warn("State not found:", location.state);
                return;
            }

            $("#state").val(stateOption.val());
            console.log("State selected:", location.state);

            // 4️⃣ LOAD CITIES
            await getCityList();

            // 5️⃣ CITY
            const cityOption = $("#city option").filter(function() {
                return $(this).text().trim().toLowerCase() ===
                    location.city.trim().toLowerCase();
            }).first();

            if (!cityOption.length) {
                console.warn("City not found:", location.city);
                return;
            }

            $("#city").val(cityOption.val());
            console.log("City selected:", location.city);
            if (parsed.location) {
                await fillLocation(parsed.location);
            }
        }
    </script>

    <script>
        function getJd() {
            let fileInput = document.getElementById('jdParser');
            if (!fileInput.files.length) return;
            let formData = new FormData();
            formData.append('file', fileInput.files[0]);
            $('#loader').collapse('show');
            fetch("https://astro-buddy.in/AI/get-job-description-file", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.json())
                .then(res => {
                    $('#loader').collapse('hide');

                    if (res.statusCode !== 200) {
                        alert("JD parsing failed");
                        return;
                    }
                    //let jd = res.data;
                    const jd = JSON.parse(res.data);
                    document.getElementById('jd_json').value = JSON.stringify(jd);
                    fillJDData(jd);
                })
                .catch(err => {
                    $('#loader').collapse('hide');
                    console.error(err);
                    alert("Something went wrong while parsing JD");
                });
        }
    </script>

    <script>
        function fillJDData(jd) {
            $('#position_name').val(jd.position_name || jd.title);

            if (jd.experience_range) {
                $('#minYearExp').val(jd.experience_range.min_years).trigger('change');
                $('#maxYearExp').val(jd.experience_range.max_years).trigger('change');
            }




            if (jd.industry) {
                $('select[name="industry"]').val(jd.industry).trigger('change');
            }

            if (jd.openings) {
                $('input[name="openings"]').val(jd.openings);
            }

            if (jd.gender_preference) {
                const gender = jd.gender_preference ?? 'male&female';
                $('select[name="gender"]').val(gender).trigger('change');
            }

            if (jd.education) {
                $('#select2Multiple').val(jd.education.qualification).trigger('change');
                $('input[name="specification"]').val(jd.education.specification);
            }

            if (jd.required_skills && jd.required_skills.length) {
                jd.required_skills.forEach(skill => {
                    let newOption = new Option(skill, skill, true, true);
                    $('#skills').append(newOption).trigger('change');
                });
            }

            // Remote / Location

            if (jd.location_details) {
                fillLocationFromJD(jd.location_details);
            }
            if (jd.job_description_html) {
                quill.root.innerHTML = jd.job_description_html;
                $('#hiddenArea').val(jd.job_description_text);
            }
        }
    </script>

    <script>
        $('#createPosition').on('submit', function() {
            $('#hiddenArea').val(quill.root.innerHTML);
        });
    </script>

    <script>
        function fillLocationFromJD(location) {

            $('#is_remote_work')
                .val(location.is_remote ? 1 : 0)
                .trigger('change');

            if (location.is_remote) return;

            let countrySelect = $('#country');
            let countryOption = countrySelect.find('option')
                .filter(function() {
                    return $(this).text().trim().toLowerCase() === location.country.toLowerCase();
                });

            if (countryOption.length) {
                countrySelect.val(countryOption.val()).trigger('change');
                let stateInterval = setInterval(() => {
                    let stateSelect = $('#state');
                    let stateOption = stateSelect.find('option')
                        .filter(function() {
                            return $(this).text().trim().toLowerCase() === location.state.toLowerCase();
                        });
                    if (stateOption.length) {
                        clearInterval(stateInterval);
                        stateSelect.val(stateOption.val()).trigger('change');
                        let cityInterval = setInterval(() => {
                            let citySelect = $('#city');
                            let cityOption = citySelect.find('option')
                                .filter(function() {
                                    return $(this).text().trim().toLowerCase() === location.city
                                        .toLowerCase();
                                });

                            if (cityOption.length) {
                                clearInterval(cityInterval);
                                citySelect.val(cityOption.val()).trigger('change');
                            }
                        }, 300);
                    }
                }, 300);
            }
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            function setupSalary(selectId, inputId) {
                const select = document.getElementById(selectId);
                const input = document.getElementById(inputId);

                select.addEventListener('change', function() {
                    if (this.value !== '') {
                        input.value = '';
                    }
                });

                input.addEventListener('input', function() {
                    if (this.value !== '') {
                        select.value = '';
                        // Select2 / single-select plugin support
                        if (window.jQuery) {
                            jQuery(select).trigger('change.select2');
                        }
                    }
                });

                // Submit the selected/custom value under the same field name
                select.addEventListener('change', updateName);
                input.addEventListener('input', updateName);

                function updateName() {
                    if (input.value !== '') {
                        select.removeAttribute('name');
                        input.setAttribute('name', selectId);
                    } else {
                        input.removeAttribute('name');
                        select.setAttribute('name', selectId);
                    }
                }
            }

            setupSalary('min_salary', 'min_salary_custom');
            setupSalary('max_salary', 'max_salary_custom');
        });
    </script>
@endsection
