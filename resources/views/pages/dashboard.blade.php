@extends('master.master')
@section('title', 'Dashboard')
@section('content')
    <link rel="stylesheet" href="{{ url('assets/css/dashboard-res.css') }}">
    <style>
        #carouselExampleCaptions {
            height: 100%;
        }

        .carousel-inner {
            height: 100%;
        }

        .imageBox {
            width: 100%;
            height: 100%;
        }

        .alert-danger {
            background: #ffffff;
            border-color: #ffefee;
            color: #FF4C41;
            margin-left: 16px;
            width: 94%;
        }
    </style>
    <style>
        .card-body-custom {
            height: auto;
        }

        .card-custom {
            height: auto;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .blue {
            color: #32325D;
        }

        .card-header-custom {
            height: 50px;
            border-radius: 5px;
            padding: 1rem 0.5rem;
            margin-bottom: 0;
            background-color: rgba(0, 0, 0, 0.03);
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
        }

        .card-footer-custom {
            height: 50px;
            border-radius: 5px;
            padding: 1rem 0.5rem;
        }

        .alert-danger {
            background: #ffffff;
            border-color: #ffefee;
            color: #FF4C41;
        }

        .card {
            padding: 10px 2px;
        }

        .yearCard {
            padding: 5px 2px !important;
        }

        h2,
        h5,
        .h2,
        .h5 {
            font-family: inherit;
            font-weight: 600;
            line-height: 1.5;
            margin-bottom: .5rem;
            color: #32325d;
        }

        h5,
        .h5 {
            font-size: .8125rem;
        }

        @media (min-width: 992px) {

            .col-lg-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }

        @media (min-width: 1200px) {

            .col-xl-3 {
                max-width: 25%;
                flex: 0 0 25%;
            }

            .col-xl-6 {
                max-width: 50%;
                flex: 0 0 50%;
            }
        }


        .bg-danger {
            background-color: #f5365c !important;
        }



        @media (min-width: 1200px) {

            .justify-content-xl-between {
                justify-content: space-between !important;
            }
        }


        .pt-5 {
            padding-top: 3rem !important;
        }

        .pb-8 {
            padding-bottom: 8rem !important;
        }

        @media (min-width: 768px) {

            .pt-md-8 {
                padding-top: 8rem !important;
            }
        }

        @media (min-width: 1200px) {

            .mb-xl-0 {
                margin-bottom: 0 !important;
            }
        }




        .font-weight-bold {
            font-weight: 600 !important;
        }


        a.text-success:hover,
        a.text-success:focus {
            color: #24a46d !important;
        }

        .text-warning {
            color: #fb6340 !important;
        }

        a.text-warning:hover,
        a.text-warning:focus {
            color: #fa3a0e !important;
        }

        .text-danger {
            color: #f5365c !important;
        }

        a.text-danger:hover,
        a.text-danger:focus {
            color: #ec0c38 !important;
        }

        .text-white {
            color: #fff !important;
        }

        a.text-white:hover,
        a.text-white:focus {
            color: #e6e6e6 !important;
        }

        .text-muted {
            color: #8898aa !important;
        }

        @media print {

            *,
            *::before,
            *::after {
                box-shadow: none !important;
                text-shadow: none !important;
            }

            a:not(.btn) {
                text-decoration: underline;
            }

            p,
            h2 {
                orphans: 3;
                widows: 3;
            }

            h2 {
                page-break-after: avoid;
            }

            @ page {
                size: a3;
            }

            body {
                min-width: 992px !important;
            }
        }

        figcaption,
        main {
            display: block;
        }

        main {
            overflow: hidden;
        }

        .bg-yellow {
            background-color: #ffd600 !important;
        }






        .icon {
            width: 3rem;
            height: 3rem;
        }

        .icon i {
            font-size: 2.25rem;
        }

        .icon-shape {
            display: inline-flex;
            padding: 12px;
            text-align: center;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
        }

        .imageBox {
            width: 100%;
            {{--  height: 345px;  --}} height: 315px;
        }

        .cimg {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carousel-caption {
            z-index: 1;
            background: #0000004f;
            /* border-radius: 150px; */
            padding: 2px;
            -webkit-clip-path: ellipse(60% 80px at bottom center);
            clip-path: ellipse(60% 80px at bottom center);
        }

        .carousel-caption {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            height: 86px;
            padding-top: 1.25rem;
            padding-bottom: 1.25rem;
            color: #fff;
            text-align: center;
        }

        .border-right {
            border-right: 1px solid #00000045;
        }

        .report-heading {
            padding: 6px 0px;
            color: #32325d;
        }

        .text-15 {
            font-size: 15px;
        }

        .search-area {
            width: 25%;
        }

        .blink_me {
            animation: blinker 1s linear infinite;
        }

        @keyframes blinker {
            50% {
                opacity: 0;
            }
        }

        .stepper-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            position: relative;
            margin-bottom: 20px;
        }

        .stepper-wrapper::before {
            content: "";
            position: absolute;
            top: 57%;
            left: 50px;
            right: 50px;
            height: 4px;
            background-color: #ddd;
            z-index: 1;
            transform: translateY(-50%);
        }

        .stepper-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            flex: 1;
        }

        .step-counter {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ccc;
            color: #fff;
            font-weight: bold;
            font-size: 14px;
            position: relative;
            z-index: 2;
            margin-bottom: 10px;
        }

        .stepper-item.completed .step-counter {
            background-color: #4bb543;
        }

        .stepper-item.active .step-counter {
            background-color: #4bb543;
            color: #fff;
        }

        .step-icon {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .step-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .step-name {
            font-size: 14px;
            color: #333;
            margin-top: 6px;
            font-weight: bold;
        }

        .milestone-amount {
            font-size: 13px;
            color: #666;
        }

        .stepper-item.completed::after {
            content: "";
            position: absolute;
            top: 57%;
            left: 0;
            right: 0;
            height: 4px;
            background-color: #4bb543;
            z-index: 1;
        }

        .centered-number {
            position: absolute;
            font-size: 24px;
            font-weight: bold;
            color: #333;
            z-index: 2;
        }
    </style>
    <style>
        .dropdown:hover>.dropdown-menu {
            display: block;
        }

        .dropdown>.dropdown-toggle:active {
            /*Without this, clicking will make it sticky*/
            pointer-events: none;
        }

        .week-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .day-block {
            position: relative;
            width: 91px;
            height: 37px;
            /* width: 40px;
                                                                                        height: 50px; */
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .day-block.today {
            background-color: #409644;
            color: white;
            font-weight: bold;
        }

        .day-block.today .tooltip {
            position: absolute;
            bottom: -35px;
            left: 50%;
            transform: translateX(-50%);
            background-color: black;
            color: rgb(224, 39, 39);
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            visibility: visible;
            /* Always visible */
        }

        /* manual css start  */

        .WFcalender {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .yearWeek {
            width: 20%;
            display: flex;
            flex-direction: column;
            align-items: start;
            justify-content: center;
        }

        #calendar-container {
            width: 75%;
        }

        .week-container {
            display: flex;
            justify-content: space-around !important;
            margin-bottom: 2px;
        }

        .headingofYear {
            font-family: "Montserrat", serif;
            font-size: 1.4rem;
            font-weight: 600;
            color: #212529;
            margin-top: 9px;
            margin-bottom: 3px;
        }

        .paraHeading {
            font-family: "Poppins", serif;
            font-size: 0.8rem;
            font-weight: 500;
            color: #0a971c;
            margin-bottom: 11px;
        }

        .taskDropdown {
            width: 10%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .taskPrimary {
            color: #fff;
            background-color: #32413a;
            width: 124px;
            height: 40px;
            font-size: 0.95rem;
            font-weight: 500;
            border: none;
        }


        .dropdown-menu {
            position: absolute;
            top: 116%;
            left: 0;
            z-index: 1000;
            display: none;
            min-width: 145px;
            float: left;
            /* min-width: 10rem; */
            /* padding-left: 5%; */
            padding: 10px 13px;
            /* padding: .5rem 0; */
            margin: .125rem 0 0;
            font-size: 1rem;
            color: #212529;
            text-align: left;
            list-style: none;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: .25rem;
        }

        .dropdown-menu li {
            font-family: "Poppins", serif;
            font-size: 0.85rem;
            font-weight: 400;
            color: #171817;
            border-bottom: 1px solid #e7e7e7;
            margin-bottom: 8px;
            padding-bottom: 8px;
            padding-left: 7px;
        }

        .day-block {
            font-family: "Poppins", serif;
            font-weight: 500;
            border: 1px solid #ddd !important;
        }

        .week-container {
            display: flex;
            justify-content: space-between;
        }

        .day-block {
            border: 1px solid #ddd !important;
        }

        .date {
            width: 100%;
            display: flex;
            /* flex-direction: column; */
            justify-content: center;
            align-items: center;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            color: #252526;
        }

        .day-block.today .date {
            color: white !important;
        }

        .day-block.today {
            /* background-color: #4CAF50; */
            background-color: #eb8153;
            color: white;
            font-weight: bold;
        }

        .day-block.today .target {
            position: absolute;
            bottom: -41px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #4caf50;
            color: white;
            padding: 6px 11px;
            border-radius: 4px;
            font-size: 13px;
            white-space: nowrap;
            font-weight: 500;
            visibility: visible;
        }

        .day-block.today .target::after {
            content: '';
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            border-width: 5px;
            border-style: solid;
            border-color: transparent transparent #4caf50 transparent;
        }

        .day-name {
            margin-right: 6px;
        }
    </style>
    <style>
        .dropdown:hover>.dropdown-menu {
            display: block;
        }

        .dropdown>.dropdown-toggle:active {
            /*Without this, clicking will make it sticky*/
            pointer-events: none;
        }
    </style>
    <style>
        .setting:hover {
            background: rgba(0, 0, 0, 0.04)
        }

        .setting {
            background: rgba(255, 255, 255, 0) padding: 7px;
            border-radius: 5px;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid first-section">

            <div class="row">
                @include('pages.related_candidate.tagline')
                <div class="col-12">
                    @if (in_array(Auth::user()->role, ['manager', 'senior_manager', 'admin', 'business_head']))
                        <div class="col-12 mb-4">
                            <div class="card yearCard">
                                <div
                                    class="d-flex justify-content-between align-items-center col-sm-12 left-icon-big alert-dismissible fade show ">
                                    <div class="WFcalender">
                                        <small class="yearWeek" style="font-size:10px; color:gray;">
                                            <h3 class="headingofYear">{{ $currentMonth ?? '' }}
                                                {{ Carbon\Carbon::now()->year ?? '' }}
                                            </h3>
                                            <p class="paraHeading">Weekly Achieved Milestones.</p>
                                        </small>
                                        <div id="calendar-container"></div>
                                    </div>

                                    <style>
                                        .setting:hover {
                                            background: rgba(0, 0, 0, 0.04);
                                        }

                                        .setting {
                                            background: rgba(255, 255, 255, 0);
                                            padding: 7px;
                                            border-radius: 5px;
                                        }
                                    </style>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-sm-9">
                    <div class="row">
                        <div
                            class="d-flex justify-content-between align-items-center col-sm-12 alert alert-danger left-icon-big alert-dismissible fade show">

                            <div class="media">
                                <div class="alert-left-icon-big">
                                    <span><i class="mdi mdi-check-circle-outline"></i></span>
                                </div>
                                <div class="media-body">
                                    <h5 class="mt-1 mb-2">Hi <b>{{ Auth::user()->name }}</b>, Welcome back!!</h5>
                                    <p class="mb-0"><b>{{ $greeting }}</b>
                                </div>
                            </div>
                            <style>
                                .dropdown:hover>.dropdown-menu {
                                    display: block;
                                }

                                .dropdown>.dropdown-toggle:active {
                                    /*Without this, clicking will make it sticky*/
                                    pointer-events: none;
                                }
                            </style>

                            <style>
                                .setting:hover {
                                    background: rgba(0, 0, 0, 0.04)
                                }

                                .setting {
                                    background: rgba(255, 255, 255, 0) padding: 7px;
                                    border-radius: 5px;
                                }
                            </style>


                            <div class="d-flex justify-content-end">
                                <div class="p-2 setting" style="cursor: pointer;background-color:#e4e6e78f">
                                    <a href="{{ url('refresh-cache/dashboard') }}"><i data-feather="refresh-cw"></i>&nbsp;
                                        &nbsp; Refresh</a>
                                </div>
                                <div class="p-2 setting" style="cursor: pointer">
                                    <a href="{{ url('edit-profile') }}"><i data-feather="settings"></i>&nbsp; &nbsp;
                                        Settings</a>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-sm-4">
                                <div class="mb-4 card card-stats mb-xl-0">
                                    <div class="card-body">
                                        <div class="row clients-call">
                                            <div class="col">
                                                <h5 class="mb-0 card-title text-uppercase text-muted">CLIENTS</h5>
                                                <span class="mb-0 h2 font-weight-bold" id="company-count">-</span>
                                                {{-- <br> --}}
                                                {{-- <a href="javascript::void(0)"><small class="pull-right">Click to
                                                    refresh</small></a> --}}
                                            </div>
                                            <div class="col-auto">
                                                <div class="text-white shadow icon icon-shape bg-warning rounded-circle">
                                                    <i class="fas fa-chart-pie"></i>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-4 card card-stats mb-xl-0">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <h5 class="mb-0 card-title text-uppercase text-muted">POSITION</h5>
                                                <span class="mb-0 h2 font-weight-bold" id="position-count">-</span>
                                                {{-- <br> --}}
                                                {{-- <a href="javascript::void(0)"><small class="pull-right">Click to
                                                    refresh</small></a> --}}
                                            </div>

                                            <div class="col-auto">
                                                <div class="text-white shadow icon icon-shape bg-yellow rounded-circle">
                                                    <i class="fas fa-users"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <p class="mt-3 mb-0 text-sm text-muted">
                                                                                                                                <span class="mr-2 text-warning"><i class="fas fa-arrow-down"></i>
                                                                                                                                    1.10%</span>
                                                                                                                                <span class="text-nowrap">Since yesterday</span>
                                                                                                                            </p> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="mb-4 card card-stats mb-xl-0">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <h5 class="mb-0 card-title text-uppercase text-muted">CANDIDATES</h5>
                                                <span class="mb-0 h2 font-weight-bold" id="candidate-count">-</span>
                                                {{-- <br> --}}
                                                {{-- <a href="javascript::void(0)"><small class="pull-right">Click to
                                                    refresh</small></a> --}}
                                            </div>
                                            <div class="col-auto">
                                                <div class="text-white shadow icon icon-shape bg-info rounded-circle">
                                                    <i class="fas fa-percent"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <p class="mt-3 mb-0 text-sm text-muted">
                                                                                                                                <span class="mr-2 text-success"><i class="fas fa-arrow-up"></i> 12%</span>
                                                                                                                                <span class="text-nowrap">Since last month</span>
                                                                                                                            </p> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row open-width">
                            <div class="mb-4 col-lg-6 col-md-12">
                                <div class="p-4 text-white rounded d-flex align-items-center bg-primary"><i
                                        class="mr-3 i-Big-Data text-32"></i>
                                    <div>
                                        <h4 class="mb-1 text-white text-18">Open Positions - <small>{{ $currentMonth }}
                                                Month</small><span
                                                style="font-weight: 700;
                                font-size: 45px;
                                position: absolute;
                                padding: 0px 54px;
                                margin-top: -15px;"
                                                id="open-position-count">-</span>
                                        </h4><span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4 col-lg-6 col-md-12">
                                <div class="p-4 text-white rounded d-flex align-items-center bg-primary"><i
                                        class="mr-3 i-Big-Data text-32"></i>
                                    <div>
                                        <h4 class="mb-1 text-white text-18">Closed Positions - <small>{{ $currentMonth }}
                                                Month</small><span
                                                style="font-weight: 700;
                                font-size: 45px;
                                position: absolute;
                                padding: 0px 54px;
                                margin-top: -15px;"
                                                id="close-position-count">-</span>
                                        </h4><span></span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="p-2 col-sm-3 card row" style="height: 331px;">
                    <div class="boss-img"
                        style="width: 100%;padding-left: 0;
                        height: 100%;
                        padding-right: 0;">
                        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @if (count($events))
                                    @foreach ($events as $key => $event)
                                        <div class="carousel-item imageBox {{ $key == 0 ? 'active' : '' }}">
                                            <img class="cimg" src="{{ url($event->img) }}" class="d-block w-100"
                                                alt="...">
                                            <div class="carousel-caption d-none d-md-block">

                                                <small>{{ $event->event }}</small>
                                                <h6 style="color: #b3ff59; margin: 0px;">{{ $event->name }}</h6>
                                                <small>{{ $event->team }}</small>

                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="carousel-item imageBox active">
                                        <img class="cimg" src="{{ Auth::user()->avtar() }}" class="d-block w-100"
                                            alt="...">
                                        {{-- <div class="carousel-caption d-none d-md-block">

                                    <small>{{ $event->event }}</small>
                                    <h6 style="color: #b3ff59; margin: 0px;">{{ Auth::user()->name }}</h6>
                                    <small> {{ Auth::user()->role }} </small>

                                </div> --}}
                                    </div>
                                @endif

                            </div>
                            @if (count($events) > 1)
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @if (Auth::user()->role != 'admin' && !empty($incentives) && !empty($assignedTarget))
                <div class="row">
                    <div class="col-sm-12">
                        <div class="mb-4 card card-stats mb-xl-0">
                            <div class="card-body">
                                <div style="display: flex; justify-content: space-between; padding: 10px 0;">
                                    <h4>Assigned Target: {{ number_format($assignedTarget, 0) }}</h4>
                                    <h4>Achieved Target: {{ number_format($achievedTargetSum, 0) }}</h4>
                                </div>

                                <div class="stepper-wrapper" style="width: 100%; overflow-x: auto; white-space: nowrap;">
                                    @foreach ($milestones as $index => $milestone)
                                        <div
                                            class="stepper-item {{ $index <= $completedSteps ? 'completed' : '' }} {{ $index == $completedSteps ? 'active' : '' }}">
                                            <div class="step-icon">
                                                @if ($index == 0)
                                                    <img src="{{ url('assets/images/run.jpg') }}" alt="img">
                                                @else
                                                    <img src="{{ asset($milestone['image']) }}"
                                                        alt="{{ $milestone['label'] }}">
                                                @endif
                                            </div>
                                            <div class="step-counter">
                                                @if ($index <= $completedSteps)
                                                    <span>&#10004;</span>
                                                @else
                                                    {{ $index + 1 }}
                                                @endif
                                            </div>
                                            <div class="milestone">
                                                <div class="milestone-label">{{ $milestone['label'] }}</div>
                                                <div class="milestone-amount">{{ number_format($milestone['amount'], 0) }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
            @endif
            <div class="row">
                <div class="col-4">
                    <div class="p-0 card">
                        <div class="card-body">
                            <div class="row">
                                <div class="mt-2 col-2">
                                    <i class="flaticon-381-user-4 text-dark" style="font-size:40px;"></i>
                                </div>
                                <div class="mt-3 col-10">
                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="text-20 text-dark">Candidate Approach</h4>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mmonth">
                                            <strong class="text-primary">{{ $currentMonth }} Month </strong>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="" style="color:#32325D" id="candidate-approch-count"> -
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-0 card">
                        <div class="card-body ">
                            <div class="row">
                                <div class="mt-2 col-2">
                                    <i class="flaticon-381-star text-dark" style="font-size:40px;"></i>
                                </div>
                                <div class="mt-3 col-10">
                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="text-20 text-dark">Candidate Offered
                                                {{ in_array(Auth::user()->software_category, ONROLE_CATEGORY()) ? 'CTC' : 'Count' }}
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mmonth">
                                            <strong class="text-primary">{{ $currentMonth }} Month </strong>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="" style="color:#32325D">
                                                {{ in_array(Auth::user()->software_category, ONROLE_CATEGORY()) ? '₹' : '' }}
                                                <span id="candidate-offered-count">-</span>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-0 card">
                        <div class="card-body ">
                            <div class="row">
                                <div class="mt-2 col-2">
                                    <i class="flaticon-381-success-2 text-dark" style="font-size:40px;"></i>
                                </div>
                                <div class="mt-3 col-10">
                                    <div class="row">
                                        <div class="col-12">
                                            <h4 class="text-20 text-dark">Candidate Joined
                                                {{ in_array(Auth::user()->software_category, ONROLE_CATEGORY()) ? 'CTC' : 'Count' }}
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mmonth">
                                            <a href="{{ url('reports/month-joining-report') }}" id="rep"
                                                data-toggle="tooltip" data-placement="top" title="View Report"><strong
                                                    class="text-primary">&nbsp;{{ $currentMonth }} Month
                                                </strong></a>
                                        </div>
                                        <div class="col-6">
                                            <h4 class="" style="color:#32325D">
                                                {{ in_array(Auth::user()->software_category, ONROLE_CATEGORY()) ? '₹' : '' }}
                                                <span id="candidate-joined-count">
                                                    -
                                                </span>

                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            @if ($currentUser->role != 'admin')
                <div class="row" id="user-target-details">
                    <div class="col-12">
                        <div class="col-sm-12">
                            <div class="p-3 card">
                                <div class="row">
                                    <div class="col-sm-3 ">
                                        <h4 class="mb-1 text-15 text-dark">Type
                                        </h4>
                                        <div class="mt-2">
                                            <strong class="" style="color:#32325D">Quarter Target</strong>
                                        </div>
                                        <div class="mt-2">
                                            <strong class="" style="color:#32325D">Quarter Achieved</strong>
                                        </div>
                                        <div class="mt-2">
                                            <strong class="" style="color:#32325D">Quarter Pending</strong>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 border-right" align="center">
                                        <h4 class="mb-1 text-15 text-dark">Quarter 1
                                        </h4>
                                        <div class="mt-2">
                                            <strong class="mb-0 h4 font-weight-bold text-secondary"> -</strong>
                                        </div>
                                        <div class="mt-2">
                                            <strong class="mb-0 h4 font-weight-bold text-secondary">-</strong>
                                        </div>
                                        <div class="mt-2">

                                            <strong class="mb-0 h4 font-weight-bold text-secondary">-</strong>

                                        </div>

                                    </div>
                                    <div class="col-sm-2 border-right" align="center">
                                        <h4 class="mb-1 text-15 text-dark">Quarter 2
                                        </h4>
                                        <div class="mt-2">
                                            <strong class="mb-0 h4 font-weight-bold text-primary">-</strong>

                                        </div>
                                        <div class="mt-2">
                                            <strong class="mb-0 h4 font-weight-bold text-primary"> -</strong>
                                        </div>
                                        <div class="mt-2">

                                            <strong class="mb-0 h4 font-weight-bold text-primary">-</strong>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 border-right" align="center">
                                        <h4 class="mb-1 text-15 text-dark">Quarter 3
                                        </h4>
                                        <div class="mt-2">
                                            <strong class="mb-0 h4 font-weight-bold text-success"> -</strong>
                                        </div>
                                        <div class="mt-2">
                                            <strong class="mb-0 h4 font-weight-bold text-success">-</strong>
                                        </div>
                                        <div class="mt-2">
                                            <strong class="mb-0 h4 font-weight-bold text-success">-</strong>
                                        </div>
                                    </div>
                                    <div class="col-sm-2" align="center">
                                        <h4 class="mb-1 text-15 text-dark">Quarter 4
                                        </h4>
                                        <div class="mt-2">

                                            <strong class="mb-0 h4 font-weight-bold text-info"> -</strong>
                                        </div>
                                        <div class="mt-2">
                                            <strong class="mb-0 h4 font-weight-bold text-info">-</strong>
                                        </div>
                                        <div class="mt-2">
                                            <strong class="mb-0 h4 font-weight-bold text-info">-</strong>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="col-sm-12">
                    <h4 class="report-heading">Quarter Joined Achieved</h4>
                    <div class="card">
                        <div class="p-2 row">
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="mb-1 text-15 text-dark">Quarter 1
                                </h4>
                                <span class="mb-0 h2 font-weight-bold">
                                    {{ in_array(Auth::user()->software_category, ONROLE_CATEGORY()) ? '₹' : '' }}
                                    <span id="joined-q1">
                                        -
                                    </span>
                                </span>
                            </div>
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="mb-1 text-15 text-dark">Quarter 2
                                </h4>
                                <span class="mb-0 h2 font-weight-bold">
                                    {{ in_array(Auth::user()->software_category, ONROLE_CATEGORY()) ? '₹' : '' }}
                                    <span id="joined-q2">
                                        -
                                    </span>
                                </span>
                            </div>
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="mb-1 text-15 text-dark">Quarter 3
                                </h4>
                                <span class="mb-0 h2 font-weight-bold">
                                    {{ in_array(Auth::user()->software_category, ONROLE_CATEGORY()) ? '₹' : '' }}
                                    <span id="joined-q3">
                                        -
                                    </span>
                                </span>
                            </div>
                            <div class="col-sm-3" align="center">
                                <h4 class="mb-1 text-15 text-dark">Quarter 4
                                </h4>
                                <span class="mb-0 h2 font-weight-bold">
                                    {{ in_array(Auth::user()->software_category, ONROLE_CATEGORY()) ? '₹' : '' }}
                                    <span id="joined-q4">
                                        -
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div class="row res-flex">
                <div class="col-sm-8 position-com">
                    <div class="col-sm-12">
                        <h4 class="report-heading">Position Report</h4>
                        <div class="p-3 card">
                            <div class="row">
                                <div class="col-sm-3 search-area">
                                    <input type="date" placeholder="Enter Date" class="form-control"
                                        value="{{ $pastDate }}" id="position_start_date">
                                </div>
                                <div class="col-sm-3 search-area">
                                    <input type="date" placeholder="Enter Date" class="form-control"
                                        value="{{ $currentDate }}" id="position_end_date">
                                </div>
                                <div class="col-sm-3 search-area">
                                    <select class="form-control" id="manager">
                                        <option value="{{ $currentUser->id }}" selected>{{ $currentUser->name }}
                                        </option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <button class="btn btn-primary w-100" style="padding: 7px;"
                                        onclick="positionReport()">
                                        <span class="fa fa-search"></span> &nbsp; Search</button>
                                </div>
                            </div>
                            <hr>
                            <div class="p-2 row">
                                <div class="col-sm-3 border-right" align="center">
                                    <h4 class="mb-1 text-15 text-dark">Total
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold " id="totalPosition">0</span>
                                </div>
                                <div class="col-sm-3 border-right" align="center">
                                    <h4 class="mb-1 text-15 text-dark">Open
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-secondary" id="openPosition">0</span>
                                </div>
                                <div class="col-sm-3 border-right" align="center">
                                    <h4 class="mb-1 text-15 text-dark ">Close
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-success" id="closePosition">0</span>
                                </div>
                                <div class="col-sm-3" align="center">
                                    <h4 class="mb-1 text-15 text-dark ">Hold
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-warning" id="holdPosition">0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4 class="report-heading">Company Report</h4>
                        <div class="p-3 card">
                            <div class="row">
                                <div class="col-sm-3 search-area">
                                    <input type="date" placeholder="Enter Date" class="form-control"
                                        value="{{ $pastDate }}" id="company_start_date">
                                </div>
                                <div class="col-sm-3 search-area">
                                    <input type="date" placeholder="Enter Date" class="form-control"
                                        value="{{ $currentDate }}" id="company_end_date">
                                </div>
                                <div class="col-sm-3 search-area">
                                    <select class="form-control" id="companyManagerId">
                                        <option value="{{ $currentUser->id }}" selected>{{ $currentUser->name }}
                                        </option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <button class="btn btn-primary w-100" style="padding: 7px;"
                                        onclick="companyReport()"><span class="fa fa-search"></span> &nbsp;
                                        Search</button>
                                </div>
                            </div>
                            <hr>
                            <div class="p-2 row">
                                <div class="col-sm-3 border-right" align="center">
                                    <h4 class="mb-1 text-15 text-dark">Total
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold "
                                        id="totalCompany">{{ $totalCompany ?? 0 }}</span>
                                </div>
                                <div class="col-sm-3 border-right" align="center">
                                    <h4 class="mb-1 text-15 text-dark">Hot
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-secondary"
                                        id="hot">{{ $hotCompany ?? 0 }}</span>
                                </div>
                                <div class="col-sm-3 border-right" align="center">
                                    <h4 class="mb-1 text-15 text-dark ">Cold
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-success"
                                        id="cold">{{ $coldCompany ?? 0 }}</span>
                                </div>
                                <div class="col-sm-3" align="center">
                                    <h4 class="mb-1 text-15 text-dark ">Dead
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-warning"
                                        id="dead">{{ $deadCompany ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="upcoming-candidate 700plus" style="display: none;">
                    <div class="col-sm-4 upcoming-off">
                        <h4 class="report-heading">Upcoming Interviews</h4>

                        <div class="p-3 mb-5 card laravel-height" style="height: 398px;">
                            <div class="mb-2 row" style="margin-top: -17px">
                                <div class="col-2">
                                    <span class="my-3 badge badge-dark countOfInterview" style="height:30px;"
                                        id="">{{ count($upcoming_interview) }}</span>
                                </div>
                                <div class="col-10">
                                    <select class="my-3 form-control" onchange="getInterview(this.value)"
                                        style="height:35px;">
                                        <option value="{{ $currentUser->id }}" selected>{{ $currentUser->name }}
                                        </option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div id="dataContainer" style="height: 400px; overflow:auto">
                                @if (count($upcoming_interview) == 0)
                                    <div align="center">

                                        <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                                            background="transparent" speed="1" style="width: 300px; height: 300px;"
                                            autoplay>
                                        </lottie-player>
                                    </div>
                                @endif
                                @foreach ($upcoming_interview as $person)
                                    <div
                                        style="border: 2px dashed #eb815378;border-radius: 10px; padding: 10px 10px; margin-bottom: 10px;">
                                        <div class="project-info">
                                            <div class="col-sm-8 left-laravel">
                                                <p class="mb-1 text-primary">#
                                                    {{ ucwords($person->position->position_name) }}
                                                </p>
                                                <h4 class="mb-1 title font-w600"><a
                                                        href="{{ url('position/pipeline', $person?->position_id) }}"
                                                        class="text-black">{{ ucwords($person?->candidate->name) }}</a>
                                                </h4>
                                                <p class="mb-1 text-dark">Stage -{{ ucwords($person?->stage) }}</p>
                                                <p class="mb-1 text-dark">Interview Date -
                                                    {{ ucwords($person?->interview_date) }}
                                                </p>
                                                <p class="mb-1 text-dark">Time -
                                                    {{ ucwords($person?->interview_time_from) }}
                                                    -
                                                    {{ ucwords($person?->interview_time_to) }}</p>
                                                <p class="mb-1 text-dark">Venue - {{ ucwords($person?->interview_venue) }}
                                                </p>

                                            </div>
                                            <div class="col-sm-4 right-laravel">

                                                <span>Manager</span>
                                                <h5 class="pt-1 mb-2 text-black font-w50">
                                                    {{ ucwords($person->pco->parent == null ? '-' : $person->pco->realparent->name) }}
                                                </h5>
                                                <span>Recruiter</span>
                                                <h5 class="pt-1 mb-0 text-black font-w50">
                                                    {{ ucwords($person?->pco->name) }}
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 can-right">
                        <h4 class="report-heading">Offered Candidate</h4>
                        <div class="p-3 mb-5 card" style="height: 390px;">
                            <div class="mb-2 row">
                                <div class="col-2">
                                    <span class="my-3 badge badge-dark" style="height:30px;"
                                        id="countOfOffered">{{ count($offered_candidate) }}</span>

                                </div>
                                <div class="col-10">
                                    <select class="my-3 form-control" onchange=" getoffered(this.value)"
                                        style="height:35px;">
                                        <option value="{{ $currentUser->id }}" selected>{{ $currentUser->name }}
                                        </option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="offeredContainer" style="height: 446px; overflow:auto">
                                @if (count($offered_candidate) == 0)
                                    <div align="center">

                                        <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                                            background="transparent" speed="1" style="width: 300px; height: 300px;"
                                            autoplay>
                                        </lottie-player>
                                    </div>
                                @endif
                                @foreach ($offered_candidate as $person)
                                    <div
                                        style="border: 2px dashed #eb815378;border-radius: 10px; padding: 10px 10px; margin-bottom: 10px;">
                                        <div class="project-info">
                                            <div class="col-sm-8">
                                                <span class="mb-1 text-primary">
                                                    #{{ ucwords($person->position->position_name) }}</span>
                                                <h4 class="mb-1 title font-w600"><a
                                                        href="{{ url('position/pipeline', $person?->position_id) }}"
                                                        class="text-black">{{ ucwords($person?->candidate->name) }} </a>
                                                </h4>
                                                <p class="mb-1 text-dark">Stage - {{ ucwords($person?->stage) }}</p>
                                                <p class="mb-1 text-dark">Joining Date -
                                                    {{ ucwords($person?->joining_date) }}
                                                </p>
                                                <p class="mb-1 text-dark">Time - 10:30 AM - 12:00 PM</p>
                                            </div>
                                            <div class="col-sm-4">
                                                <span>Manager</span>
                                                <h5 class="pt-1 mb-2 text-black font-w50">
                                                    {{ ucwords($person->pco->parent == null ? '-' : $person->pco->realparent->name) }}
                                                </h5>
                                                <span>Recruiter</span>
                                                <h5 class="pt-1 mb-0 text-black font-w50">
                                                    {{ ucwords($person?->pco->name) }}
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-sm-4 upcoming-off 1200plus" style="display: none;">
                    <h4 class="report-heading">Upcoming Interviews</h4>

                    <div class="p-3 mb-5 card laravel-height" style="height: 434px;">
                        <div class="mb-2 row" style="margin-top: -17px">
                            <div class="col-2">
                                <span class="my-3 badge badge-dark countOfInterview" style="height:30px;"
                                    id="">{{ count($upcoming_interview) }}</span>
                            </div>
                            <div class="col-10">
                                <select class="my-3 form-control" onchange="getInterview(this.value)"
                                    style="height:35px;">
                                    <option value="{{ $currentUser->id }}" selected>{{ $currentUser->name }}</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="dataContainer" style="height: 400px; overflow:auto">
                            @if (count($upcoming_interview) == 0)
                                <div align="center">

                                    <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                                        background="transparent" speed="1" style="width: 300px; height: 300px;"
                                        autoplay>
                                    </lottie-player>
                                </div>
                            @endif
                            @foreach ($upcoming_interview as $person)
                                <div
                                    style="border: 2px dashed #eb815378;border-radius: 10px; padding: 10px 10px; margin-bottom: 10px;">
                                    <div class="project-info">
                                        <div class="col-sm-8 left-laravel">
                                            <p class="mb-1 text-primary"># {{ ucwords($person->position->position_name) }}
                                            </p>
                                            <h4 class="mb-1 title font-w600"><a
                                                    href="{{ url('position/pipeline', $person?->position_id) }}"
                                                    class="text-black">{{ ucwords($person?->candidate->name) }}</a> </h4>
                                            <p class="mb-1 text-dark">Stage -{{ ucwords($person?->stage) }}</p>
                                            <p class="mb-1 text-dark">Interview Date -
                                                {{ ucwords($person?->interview_date) }}
                                            </p>
                                            <p class="mb-1 text-dark">Time - {{ ucwords($person?->interview_time_from) }}
                                                -
                                                {{ ucwords($person?->interview_time_to) }}</p>
                                            <p class="mb-1 text-dark">Venue - {{ ucwords($person?->interview_venue) }}
                                            </p>

                                        </div>
                                        <div class="col-sm-4 right-laravel">

                                            <span>Manager</span>
                                            <h5 class="pt-1 mb-2 text-black font-w50">
                                                {{ ucwords($person->pco->parent == null ? '-' : $person->pco->realparent->name) }}
                                            </h5>
                                            <span>Recruiter</span>
                                            <h5 class="pt-1 mb-0 text-black font-w50">{{ ucwords($person?->pco->name) }}
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>


            </div>
            <div class="row offered-can">
                <div class="col-sm-8 off-report">
                    <div class="col-sm-12">
                        <h4 class="report-heading">Offered Report</h4>
                        <div class="p-3 card">
                            <div class="row">
                                <div class="col-sm-3 search-area">
                                    <input type="date" placeholder="Enter Date" class="form-control"
                                        value="{{ $pastDate }}" id="offered_start_date">
                                </div>
                                <div class="col-sm-3 search-area">
                                    <input type="date" placeholder="Enter Date" class="form-control"
                                        value="{{ $currentDate }}" id="offered_end_date">
                                </div>
                                <div class="col-sm-3 search-area">
                                    <select class="form-control" id="offeredManagerId">
                                        <option value="{{ $currentUser->id }}" selected>{{ $currentUser->name }}
                                        </option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <button class="btn btn-primary w-100" style="padding: 7px;"
                                        onclick="offeredReport()"><span class="fa fa-search"></span> &nbsp;
                                        Search</button>
                                </div>
                            </div>
                            <hr>
                            <div class="p-2 row joined-off">
                                <div class="col-sm-4 border-right border-long" align="center">
                                    <h4 class="mb-1 text-15 text-dark">Offered
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold " id="offered_candidate">-</span>
                                </div>
                                <div class="col-sm-4 border-right border-long" align="center">
                                    <h4 class="mb-1 text-15 text-dark">Joined
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-secondary" id="joined_candidate">-</span>
                                </div>
                                <div class="col-sm-4" align="center">
                                    <h4 class="mb-1 text-15 text-dark ">Not Joined
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-success" id="rejected_candidate">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4 class="report-heading">Interview Report</h4>
                        <div class="p-3 card">
                            <div class="row">
                                <div class="col-sm-3 search-area">
                                    <input type="date" placeholder="Enter Date" class="form-control"
                                        value="{{ $pastDate }}" id="interview_start_date">
                                </div>
                                <div class="col-sm-3 search-area">
                                    <input type="date" placeholder="Enter Date" class="form-control"
                                        value="{{ $currentDate }}" id="interview_end_date">
                                </div>
                                <div class="col-sm-3 search-area">
                                    <select class="form-control" id="interviewManagerId">
                                        <option value="{{ $currentUser->id }}" selected>{{ $currentUser->name }}
                                        </option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <button class="btn btn-primary w-100" style="padding: 7px;"
                                        onclick="interviewReport()"><span class="fa fa-search"></span> &nbsp;
                                        Search</button>
                                </div>
                            </div>
                            <hr>
                            <div class="p-2 row">
                                <div class="col-sm-3 border-right" align="center">
                                    <h4 class="mb-1 text-15 text-dark">Total
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold " id="total_interview">-</span>
                                </div>
                                <div class="col-sm-3 border-right" align="center">
                                    <h4 class="mb-1 text-15 text-dark">Selected
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-secondary" id="total_selected">-</span>
                                </div>
                                <div class="col-sm-3 border-right" align="center">
                                    <h4 class="mb-1 text-15 text-dark ">Rejected
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-success" id="total_rejected">-</span>
                                </div>
                                <div class="col-sm-3" align="center">
                                    <h4 class="mb-1 text-15 text-dark ">Not Attended
                                    </h4>
                                    <span class="mb-0 h1 font-weight-bold text-warning" id="not_attended">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4 off-right">
                    <h4 class="report-heading">Offered Candidate</h4>
                    <div class="p-3 mb-5 card" style="height: 435px;">
                        <div class="mb-2 row">
                            <div class="col-2">
                                <span class="my-3 badge badge-dark" style="height:30px;"
                                    id="countOfOffered">{{ count($offered_candidate) }}</span>

                            </div>
                            <div class="col-10">
                                <select class="my-3 form-control" onchange=" getoffered(this.value)"
                                    style="height:35px;">
                                    <option value="{{ $currentUser->id }}" selected>{{ $currentUser->name }}</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="offeredContainer" style="height: 446px; overflow:auto">
                            @if (count($offered_candidate) == 0)
                                <div align="center">

                                    <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                                        background="transparent" speed="1" style="width: 300px; height: 300px;"
                                        autoplay>
                                    </lottie-player>
                                </div>
                            @endif
                            @foreach ($offered_candidate as $person)
                                <div
                                    style="border: 2px dashed #eb815378;border-radius: 10px; padding: 10px 10px; margin-bottom: 10px;">
                                    <div class="project-info">
                                        <div class="col-sm-8">
                                            <span class="mb-1 text-primary">
                                                #{{ ucwords($person->position->position_name) }}</span>
                                            <h4 class="mb-1 title font-w600"><a
                                                    href="{{ url('position/pipeline', $person?->position_id) }}"
                                                    class="text-black">{{ ucwords($person?->candidate->name) }} </a></h4>
                                            <p class="mb-1 text-dark">Stage - {{ ucwords($person?->stage) }}</p>
                                            <p class="mb-1 text-dark">Joining Date -
                                                {{ ucwords($person?->joining_date) }}
                                            </p>
                                            <p class="mb-1 text-dark">Time - 10:30 AM - 12:00 PM</p>
                                        </div>
                                        <div class="col-sm-4">
                                            <span>Manager</span>
                                            <h5 class="pt-1 mb-2 text-black font-w50">
                                                {{ ucwords($person->pco->parent == null ? '-' : $person->pco->realparent->name) }}
                                            </h5>
                                            <span>Recruiter</span>
                                            <h5 class="pt-1 mb-0 text-black font-w50">{{ ucwords($person?->pco->name) }}
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" tabindex="-1" id="hrbirthdayModal">
        <div class="modal-dialog" style="margin-top: 7%;">
            <div class="modal-content">
                <div class="modal-body">
                    <h3 class="headingofYear">Upcoming HR's Birthday</h3>
                    <hr>
                    <div id="hrBirthdayData"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(async function() {
            var user = "{{ $currentUser->id }}";
            openPopupForUpdate();
            await getHrBday();
            await getWeeklyAchivement(generateCurrentWeekCalendar);
            await getMomTasks();
            await companyCount();
            await positionCount();
            await candidateCount();
            await openClosePositionCount();
            await joinedStats();
            await targetStats();
            await getoffered(user);
            await companyReport();
            await positionReport();
            await offeredReport();
            await interviewReport();
            await candidateStats();
            await getInterview(user);
        });

        async function getHrBday() {
            await $.get("{{ url('reports/get-hr-data') }}", function(response) {

                if (response.length > 0) {
                    let modalBody = $('#hrBirthdayData');
                    let tableHtml = `
        <table class="table">
            <thead>
                <tr>
                    <th>Name & Contact</th>
                    <th>Days Left</th>
                </tr>
            </thead>
            <tbody>`;

                    response.forEach(hr => {
                        console.log(hr);

                        let dob = moment(hr.dob, "YYYY-MM-DD");
                        let today = moment();
                        let nextBirthday = dob.year(today.year());

                        // If the birthday has already passed this year, set it to next year
                        if (nextBirthday.isBefore(today, 'day')) {
                            nextBirthday.add(1, 'year');
                        }

                        let daysLeft = nextBirthday.diff(today, 'days');
                        daysLeft = daysLeft + 1;

                        tableHtml += `
                            <tr>
                                <td><b>${hr.name}</b> <br> ${hr.designation} in <b>${hr.hr_master.name}</b> <br> ${hr.mobile} </td>
                                <td><h4> <b>${daysLeft} </b> days left</h4></td>
                            </tr>`;
                    });

                    tableHtml += `</tbody></table>`;

                    modalBody.html(
                        tableHtml); // Use `.html()` instead of `.append()` to replace existing content
                    $('#hrbirthdayModal').modal('show');
                }


            })
        }

        async function companyCount() {
            await $.get("{{ url('dashboard/company-count') }}", function(response) {
                $('#company-count').text(response);
            })
        }
        async function positionCount() {
            await $.get("{{ url('dashboard/position-count') }}", function(response) {
                $('#position-count').text(response);
            })
        }
        async function candidateCount() {
            await $.get("{{ url('dashboard/candidate-count') }}", function(response) {
                $('#candidate-count').text(response);
            })
        }

        async function openClosePositionCount() {
            await $.get("{{ url('dashboard/open-close-position') }}", function(response) {
                $('#open-position-count').text(response.openPositionCurrentMonth);
                $('#close-position-count').text(response.closePositionCurrentMonth);
            })
        }
        async function candidateStats() {
            await $.get("{{ url('dashboard/candidate-stats') }}", function(response) {
                $('#candidate-approch-count').text(response.candidateApproachCurrentMonth);
                $('#candidate-offered-count').text(response.candidateOfferedCtcCurrentMonth);
                $('#candidate-joined-count').text(response.candidateJoinedAchivedCurrentMonth);
            })
        }
        async function joinedStats() {
            await $.get("{{ url('dashboard/joined-stats') }}", function(response) {
                $('#joined-q1').text(response.q1);
                $('#joined-q2').text(response.q2);
                $('#joined-q3').text(response.q3);
                $('#joined-q4').text(response.q4);
            })
        }
        async function targetStats() {
            await $.get("{{ url('dashboard/target-stats') }}", function(response) {
                $('#user-target-details').html(response);
            })
        }



        //position report ajax function //
        async function positionReport() {
            let startDate = document.querySelector('#position_start_date').value;
            let endDate = document.querySelector('#position_end_date').value;
            let manager = document.querySelector('#manager').value;
            await $.ajax({
                url: "position_report",
                type: "GET",
                data: {
                    fromDate: startDate,
                    toDate: endDate,
                    id: manager
                },
                success: function(response) {
                    console.log(response);
                    document.querySelector('#totalPosition').innerHTML = response.total;
                    document.querySelector('#openPosition').innerHTML = response.opened;
                    document.querySelector('#closePosition').innerHTML = response.closed;
                    document.querySelector('#holdPosition').innerHTML = response.hold;
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }
        //company report ajax function //
        async function companyReport() {
            let startDate = document.querySelector('#company_start_date').value;
            let endDate = document.querySelector('#company_end_date').value;
            let manager = document.querySelector('#companyManagerId').value;
            await $.ajax({
                url: "company_report",
                type: "GET",
                data: {
                    fromDate: startDate,
                    toDate: endDate,
                    id: manager
                },
                success: function(response) {
                    console.log(response);
                    document.querySelector('#totalCompany').innerHTML = response.totalCompany;
                    document.querySelector('#hot').innerHTML = response.hot;
                    document.querySelector('#cold').innerHTML = response.cold;
                    document.querySelector('#dead').innerHTML = response.dead;
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        //offered report ajax function //
        async function offeredReport() {
            let startDate = document.querySelector('#offered_start_date').value;
            let endDate = document.querySelector('#offered_end_date').value;
            let manager = document.querySelector('#offeredManagerId').value;
            await $.ajax({
                url: "offered_report",
                type: "GET",
                data: {
                    fromDate: startDate,
                    toDate: endDate,
                    id: manager
                },
                success: function(response) {
                    console.log(response);
                    document.querySelector('#offered_candidate').innerHTML = response.offered;
                    document.querySelector('#joined_candidate').innerHTML = response.joined;
                    document.querySelector('#rejected_candidate').innerHTML = response.notJoined;
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        //interview report ajax function //
        async function interviewReport() {
            let startDate = document.querySelector('#interview_start_date').value;
            let endDate = document.querySelector('#interview_end_date').value;
            let manager = document.querySelector('#interviewManagerId').value;
            await $.ajax({
                url: "interview_report",
                type: "GET",
                data: {
                    fromDate: startDate,
                    toDate: endDate,
                    id: manager
                },
                success: function(response) {
                    console.log(response);
                    document.querySelector('#total_interview').innerHTML = response.total;
                    document.querySelector('#total_selected').innerHTML = response.selected;
                    document.querySelector('#total_rejected').innerHTML = response.rejected;
                    document.querySelector('#not_attended').innerHTML = response.notAttend;
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }

        async function getInterview(managerId) {
            var todayDate = "<?php echo $currentDate; ?>";
            var lastDate = "<?php echo $pastDate; ?>";
            await $.ajax({
                url: "manager_vise_interview",
                type: "GET",
                data: {
                    id: managerId,
                    present: todayDate,
                    last: lastDate
                },
                success: function(response) {
                    var countLength = $(response).find(".countInterview");
                    console.log(countLength);
                    document.querySelector('.countOfInterview').innerHTML = countLength.length;
                    console.log(response);
                    if (response) {
                        $('.dataContainer').html(response);
                    } else {
                        $('.dataContainer').html(`<div align="center">
                    <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                        background="transparent" speed="1" style="width: 300px; height: 300px;"
                        autoplay></lottie-player>
                    </div>`);
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            })
        }

        async function getoffered(managerId) {
            var todayDate = "<?php echo $currentDate; ?>";
            var lastDate = "<?php echo $pastDate; ?>";
            await $.ajax({
                url: "manager_vise_offered",
                type: "GET",
                data: {
                    id: managerId,
                    present: todayDate,
                    last: lastDate
                },
                success: function(response) {
                    var countLength = $(response).find(".countOffered");
                    document.querySelector('#countOfOffered').innerHTML = countLength.length;
                    if (response) {
                        $('.offeredContainer').html(response);
                    } else {
                        $('.offeredContainer').html(`<div align="center">
                    <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                        background="transparent" speed="1" style="width: 300px; height: 300px;"
                        autoplay></lottie-player>
                    </div>`);
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            })
        }

        $(window).resize(function() {
            checkSize();
        });

        $(document).ready(function() {
            checkSize();
        })

        function checkSize() {
            var windowWidth = $(window).width();
            if (windowWidth >= 700 && windowWidth <= 1200) {

                $('.700plus').show();
                $('.1200plus').hide();
            } else {

                $('.700plus').hide();
                $('.1200plus').show();
            }
        }

        $('#rep').tooltip();
        async function getMomTasks() {
            await $.ajax({
                url: "{{ url('get-mom-tasks') }}",
                type: "GET",
                success: (response) => {
                    $('#taskList').empty();
                    console.log(response);
                    if (response.tasks && Array.isArray(response.tasks)) {
                        response.tasks.forEach((task) => {
                            // Create a task item for each task in the response
                            var taskItem = `<li>
                                <a class="dropdown-item">
                                <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox${task.id}" ${task.is_complete ? 'checked' : ''} onclick="markComplete(${task.id})">
                                    <label class="form-check-label text-wrap" for="customCheckBox${task.id}" style="display: block; max-width: 300px; white-space: normal;">
                                    ${task.tasks}
                                    </label>
                                </div>
                                </a>
                            </li>`;

                            // Append the task item to the task list
                            $('#taskList').append(taskItem);
                        });
                    } else {
                        console.error('Invalid response format:', response);
                    }
                },
                error: (error) => {
                    console.log(error);
                }
            })
        }

        async function getWeeklyAchivement(callback) {
            await $.ajax({
                url: "{{ url('reports/achivement') }}",
                type: "GET",
                success: (response) => {
                    console.log(response);
                    var target = response.weekTarget;
                    var achived = response.currentWeekJoined;
                    callback(target, achived);
                },
                error: (error) => {
                    console.log(error);
                }
            })
        }

        function generateCurrentWeekCalendar(target, achieved) {
            const container = document.getElementById('calendar-container');
            container.innerHTML = ''; // Clear previous content
            if (target == 0) {
                container.innerHTML = `<div class="week-container">Incorrect Target Assigned or Target Unassigned !!</div>`;
            } else {
                const currentDate = moment(); // Current date
                const startOfWeek = currentDate.clone().startOf('isoWeek'); // Monday of the current week
                const endOfWeek = currentDate.clone().endOf('isoWeek'); // Sunday of the current week

                let week = [];
                let dayPointer = startOfWeek.clone();

                // Loop through the days of the current week
                while (dayPointer <= endOfWeek) {
                    const isToday = dayPointer.isSame(currentDate, 'day');
                    const dayName = dayPointer.format('ddd'); // Get the day name (e.g., Monday, Tuesday)
                    week.push(
                        `<div class="day-block ${isToday ? 'today' : ''}">

                                    <div class="date"><div class="day-name">${dayName}</div>${dayPointer.date()}</div>
                                    ${isToday ? `<div class="target">  <span style="font-size:17px;"> ${'₹ '+formatPrice(achieved)} </span> /  <span style="font-size:17px;"> ${'₹ '+formatPrice(target)} </span> </div>` : ''}
                                </div>`
                    );
                    dayPointer.add(1, 'day');
                }

                container.innerHTML = `<div class="week-container">${week.join('')}</div>`;
            }
        }


        function formatPrice(amount) {
            if (isNaN(amount)) {
                return "Invalid number";
            }

            // Convert amount to a string
            const amountString = amount.toString();

            // Split the integer and decimal parts (if any)
            const [integerPart, decimalPart] = amountString.split('.');

            // Format the integer part for Indian numbering system
            const lastThreeDigits = integerPart.slice(-3);
            const otherDigits = integerPart.slice(0, -3);
            const formattedIntegerPart = otherDigits ?
                otherDigits.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + "," + lastThreeDigits :
                lastThreeDigits;

            // Add back the decimal part (if any)
            return decimalPart ? formattedIntegerPart + '.' + decimalPart : formattedIntegerPart;
        }


        function markComplete(id) {
            $.ajax({
                url: "{{ url('mark-task-complete') }}",
                type: "POST",
                data: {
                    _token: "{{ @csrf_token() }}",
                    id: id
                },
                success: (response) => {
                    // console.log(response);
                    return;
                },
                error: (error) => {
                    console.log(error);
                }
            })
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const achievedTarget = {
                {
                    $achievedTargetSum
                }
            };
            const assignedTarget = {
                {
                    $assignedTarget
                }
            };
            const incentives = @json($incentives); // Convert Blade variable to JSON
            const congratulationImageUrl =
                "{{ url('assets/images/congratulation.jpg') }}"; // Set the URL to your image
            let alertShown = false; // Flag to track if an alert has been shown

            if (achievedTarget >= assignedTarget) {
                Swal.fire({
                    title: 'Congratulations!',
                    text: "You've achieved your assigned target.",
                    imageUrl: congratulationImageUrl,
                    imageWidth: 100,
                    imageHeight: 100,
                    imageAlt: 'Congratulations Image',
                    confirmButtonText: 'Great!'
                });
                alertShown = true; // Set flag to true after showing alert
            }

            // Check each incentive and show an alert if an incentive level is reached
            incentives.forEach(function(incentive) {
                if (!alertShown && achievedTarget >= incentive.amount) {
                    Swal.fire({
                        title: 'Congratulations!',
                        text: "You are a winner with the incentive: " + incentive.name,
                        imageUrl: congratulationImageUrl,
                        imageWidth: 100,
                        imageHeight: 100,
                        imageAlt: 'Congratulations Image',
                        confirmButtonText: 'Awesome!'
                    });
                    alertShown = true; // Set flag to true to prevent further alerts
                }
            });
        });
    </script>
    <!-- Chrome Extension Update Required Modal -->
    @if (Auth::check() && !Auth::user()->extension_updated)
        <div class="modal fade" id="extensionUpdateModal" tabindex="-1" role="dialog"
            aria-labelledby="extensionUpdateModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 550px;">
                <div class="modal-content"
                    style="border: 3px solid #ff4d4d; border-radius: 16px; box-shadow: 0 15px 35px rgba(255, 77, 77, 0.4); overflow: hidden; background: #fff;">
                    <!-- Header -->
                    <div class="modal-header d-flex align-items-center justify-content-between"
                        style="background: linear-gradient(135deg, #ff4d4d 0%, #cc0000 100%); color: white; border-bottom: none; padding: 22px 24px;">
                        <h5 class="modal-title font-weight-bold d-flex align-items-center" id="extensionUpdateModalLabel"
                            style="font-size: 1.3rem; margin: 0;">
                            <span class="mr-2"
                                style="animation: blink-animation 1s infinite; font-size: 1.4rem;">🚨</span>
                            Action Required: Extension Update
                        </h5>
                    </div>
                    <!-- Body -->
                    <div class="modal-body text-center" style="padding: 35px 25px; background: #fffdfd;">
                        <div class="mb-4">
                            <div
                                style="display: inline-flex; align-items: center; justify-content: center; width: 80px; height: 80px; background: #ffe6e6; border-radius: 50%; border: 2px solid #ff9999; animation: pulse-animation 1.5s infinite;">
                                <i class="fa fa-exclamation-triangle text-danger" style="font-size: 2.8rem;"></i>
                            </div>
                        </div>

                        <h4
                            style="color: #2c3e50; font-weight: 800; margin-bottom: 12px; font-family: 'Plus Jakarta Sans', sans-serif;">
                            New Chrome Extension Published!</h4>

                        <p
                            style="color: #64748b; font-size: 1rem; line-height: 1.6; margin-bottom: 25px; font-family: 'Plus Jakarta Sans', sans-serif;">
                            We have updated our Chrome Extension <strong>(OPC Profile
                                Extractor 21)</strong>.
                            Please follow these steps to update it in your browser:
                        </p>

                        <!-- Instructions List -->
                        <div class="text-left mx-auto mb-4"
                            style="max-width: 440px; background: white; padding: 22px; border-radius: 12px; border: 1px solid #ffd1d1; box-shadow: 0 4px 15px rgba(255, 77, 77, 0.05);">
                            <div class="d-flex align-items-start mb-3">
                                <span
                                    style="background: #ff4d4d; color: white; border-radius: 50%; width: 26px; height: 26px; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 12px; flex-shrink: 0; font-size: 0.9rem; box-shadow: 0 2px 5px rgba(255, 77, 77, 0.3);">1</span>
                                <span
                                    style="color: #334155; font-size: 0.95rem; font-family: 'Plus Jakarta Sans', sans-serif;">
                                    <strong>Remove</strong> your old extension first. Go
                                    to extensions list and remove the old OPC Profile
                                    Extractor.
                                </span>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <span
                                    style="background: #ff4d4d; color: white; border-radius: 50%; width: 26px; height: 26px; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 12px; flex-shrink: 0; font-size: 0.9rem; box-shadow: 0 2px 5px rgba(255, 77, 77, 0.3);">2</span>
                                <span
                                    style="color: #334155; font-size: 0.95rem; font-family: 'Plus Jakarta Sans', sans-serif;">
                                    Click <strong>Update Extension Now</strong> to open
                                    Chrome Web Store and install the new version.
                                </span>
                            </div>
                            <div class="d-flex align-items-start">
                                <span
                                    style="background: #ff4d4d; color: white; border-radius: 50%; width: 26px; height: 26px; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 12px; flex-shrink: 0; font-size: 0.9rem; box-shadow: 0 2px 5px rgba(255, 77, 77, 0.3);">3</span>
                                <span
                                    style="color: #334155; font-size: 0.95rem; font-family: 'Plus Jakarta Sans', sans-serif;">
                                    Click the button below to confirm that you have
                                    updated and stop this alarm.
                                </span>
                            </div>
                        </div>

                        <!-- Action Link -->
                        <a href="https://chromewebstore.google.com/detail/opc-profile-extractor-21/gndmdodammobgcfpkhkjdhkcijcpobkg"
                            target="_blank" class="btn btn-danger btn-lg font-weight-bold mb-3 px-4 py-3"
                            style="border-radius: 30px; box-shadow: 0 6px 20px rgba(255, 77, 77, 0.4); text-transform: uppercase; letter-spacing: 0.5px; font-size: 1.05rem; border: none; background: #ff4d4d; transition: all 0.3s ease;"
                            id="btn-update-extension">
                            <i class="fa fa-chrome mr-2"></i> Update Extension Now
                        </a>

                        <div>
                            <button type="button" class="btn btn-link btn-sm text-muted" id="btn-mute-siren"
                                style="text-decoration: none; font-size: 0.85rem; font-family: 'Plus Jakarta Sans', sans-serif;">
                                <i class="fa fa-volume-up mr-1" id="mute-icon"></i> Mute
                                Alarm Sound
                            </button>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer d-flex justify-content-center"
                        style="background: #f8fafc; border-top: 1px solid #f1f5f9; padding: 20px;">
                        <button type="button" class="btn btn-success btn-lg px-5 py-3 font-weight-bold"
                            id="btn-confirm-extension-update"
                            style="border-radius: 30px; box-shadow: 0 6px 18px rgba(34, 197, 94, 0.3); border: none; background: #22c55e; font-size: 1.05rem; transition: all 0.3s ease;">
                            I Have Installed The New Extension
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <style>
            @keyframes blink-animation {
                0% {
                    opacity: 1;
                }

                50% {
                    opacity: 0.4;
                }

                100% {
                    opacity: 1;
                }
            }

            @keyframes pulse-animation {
                0% {
                    transform: scale(1);
                    box-shadow: 0 0 0 0 rgba(255, 77, 77, 0.4);
                }

                70% {
                    transform: scale(1.08);
                    box-shadow: 0 0 0 15px rgba(255, 77, 77, 0);
                }

                100% {
                    transform: scale(1);
                    box-shadow: 0 0 0 0 rgba(255, 77, 77, 0);
                }
            }

            #btn-update-extension:hover {
                background: #e62e2e !important;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(255, 77, 77, 0.5) !important;
            }

            #btn-confirm-extension-update:hover {
                background: #16a34a !important;
                transform: translateY(-2px);
                box-shadow: 0 8px 22px rgba(34, 197, 94, 0.4) !important;
            }
        </style>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Web Audio API Siren Synthesis Setup
                let sirenContext = null;
                let sirenOscillator = null;
                let sirenGain = null;
                let sirenInterval = null;
                let sirenMuted = false;

                function startSiren() {
                    if (sirenMuted) return;
                    try {
                        if (!sirenContext) {
                            sirenContext = new(window.AudioContext || window.webkitAudioContext)();
                        }

                        // Resume if context is suspended (browser autoplay restrictions)
                        if (sirenContext.state === 'suspended') {
                            sirenContext.resume();
                        }

                        if (sirenOscillator) return; // Already running

                        sirenOscillator = sirenContext.createOscillator();
                        sirenGain = sirenContext.createGain();

                        sirenOscillator.type = 'sawtooth';
                        sirenOscillator.frequency.setValueAtTime(350, sirenContext.currentTime);

                        sirenOscillator.connect(sirenGain);
                        sirenGain.connect(sirenContext.destination);

                        sirenGain.gain.setValueAtTime(0.06, sirenContext.currentTime);

                        sirenOscillator.start();

                        let goingUp = true;
                        sirenInterval = setInterval(() => {
                            if (!sirenOscillator || !sirenContext) return;
                            let now = sirenContext.currentTime;
                            sirenOscillator.frequency.cancelScheduledValues(now);
                            if (goingUp) {
                                sirenOscillator.frequency.linearRampToValueAtTime(650, now + 0.5);
                                goingUp = false;
                            } else {
                                sirenOscillator.frequency.linearRampToValueAtTime(350, now + 0.5);
                                goingUp = true;
                            }
                        }, 500);
                    } catch (e) {
                        console.warn("Audio Context failed to start: ", e);
                    }
                }

                function stopSiren() {
                    if (sirenOscillator) {
                        try {
                            sirenOscillator.stop();
                            sirenOscillator.disconnect();
                        } catch (e) {}
                        sirenOscillator = null;
                    }
                    if (sirenInterval) {
                        clearInterval(sirenInterval);
                        sirenInterval = null;
                    }
                }

                // Auto open the modal manually to bypass jQuery/Bootstrap conflicts
                $('#extensionUpdateModal').addClass('show').css({
                    'display': 'block',
                    'background': 'rgba(0, 0, 0, 0.55)',
                    'overflow-y': 'auto'
                });
                $('body').addClass('modal-open');

                // Try to start the siren immediately (works if browser autoplay allows it)
                startSiren();

                // Start/Resume sound on any user interaction on the document
                $(document).on('click keydown mousedown touchstart', function() {
                    if ($('#extensionUpdateModal').hasClass('show')) {
                        startSiren();
                    }
                });

                // Mute / Unmute
                $('#btn-mute-siren').on('click', function(e) {
                    e.stopPropagation(); // Avoid triggering document level click listener
                    sirenMuted = !sirenMuted;
                    if (sirenMuted) {
                        stopSiren();
                        $('#mute-icon').removeClass('fa-volume-up').addClass('fa-volume-mute');
                        $(this).html(
                            '<i class="fa fa-volume-mute mr-1" id="mute-icon"></i> Unmute Alarm Sound');
                    } else {
                        $('#mute-icon').removeClass('fa-volume-mute').addClass('fa-volume-up');
                        $(this).html('<i class="fa fa-volume-up mr-1" id="mute-icon"></i> Mute Alarm Sound');
                        startSiren();
                    }
                });

                // Confirm Update action
                $('#btn-confirm-extension-update').on('click', function(e) {
                    e.stopPropagation();
                    let btn = $(this);
                    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-2"></i> Confirming...');

                    $.ajax({
                        url: "{{ url('agree-extension-update') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            if (res.status) {
                                stopSiren();
                                $('#extensionUpdateModal').removeClass('show').css('display',
                                    'none');
                                $('body').removeClass('modal-open');

                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Thank You!',
                                        text: 'Extension update confirmation received. You can now use the dashboard.',
                                        confirmButtonText: 'OK',
                                        confirmButtonColor: '#22c55e'
                                    });
                                } else {
                                    alert('Thank you! Extension update confirmation received.');
                                }
                            } else {
                                alert('Something went wrong. Please try again.');
                                btn.prop('disabled', false).text(
                                    'I Have Installed The New Extension');
                            }
                        },
                        error: function() {
                            alert('Connection error. Please try again.');
                            btn.prop('disabled', false).text('I Have Installed The New Extension');
                        }
                    });
                });
            });
        </script>
    @endif
@endsection
