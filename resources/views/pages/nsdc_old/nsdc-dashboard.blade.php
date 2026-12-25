@extends('master.master')
@section('title', 'Candidate Dashboard')
@section('content')
    <link rel="stylesheet" href="{{ url('assets/css/dashboard-res.css') }}">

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
            height: 345px;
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
    </style>
    <div class="content-body">
        <div class="container-fluid first-section" style="padding-top: 10px;">
            <div class="row">
                <div class="col-sm-9">
                    <div>
                        <div
                            class="d-flex justify-content-between align-items-center col-sm-12 alert alert-danger left-icon-big alert-dismissible fade show">

                            <div class="media">
                                <div class="alert-left-icon-big">
                                    <span><i class="mdi mdi-check-circle-outline"></i></span>
                                </div>
                                <div class="media-body">
                                    <h5 class="mt-1 mb-2">Hi <b>{{ Auth::user()->name }}</b>, Welcome back!!</h5>

                                </div>
                            </div>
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
                                <div class="setting p-2" style="cursor: pointer;background-color:#e4e6e78f">
                                    <a href="{{ url('refresh-cache/dashboard') }}"><i data-feather="refresh-cw"></i>&nbsp;
                                        &nbsp; Refresh</a>
                                </div>
                                <div class="setting p-2" style="cursor: pointer">
                                    <a href="{{ url('edit-profile') }}"><i data-feather="settings"></i>&nbsp; &nbsp;
                                        Settings</a>
                                </div>
                            </div>

                        </div>
                        <div class="row">

                            <div class="col-sm-4" onclick="gotoClient()" style="cursor: pointer;">
                                <div class="card card-stats mb-4 mb-xl-0">
                                    <div class="card-body">
                                        <div class="row clients-call">

                                            <div class="col">
                                                <h5 class="card-title text-uppercase text-muted mb-0">
                                                    <a
                                                        href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 'total') }}">Total</a>
                                                </h5>
                                                <span class="h2 font-weight-bold mb-0">{{ count($nsdcCandidate) }}</span>
                                            </div>

                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-warning text-white rounded-circle shadow">
                                                    <i class="fas fa-chart-pie"></i>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="card card-stats mb-4 mb-xl-0">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <h5 class="card-title text-uppercase text-muted mb-0">
                                                    <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 2) }}">On
                                                        Boarded</a>
                                                </h5>
                                                <span class="h2 font-weight-bold mb-0">{{ count($onboardedNsdc) }}</span>

                                            </div>

                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                                    <i class="fas fa-users"></i>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="card card-stats mb-4 mb-xl-0">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <h5 class="card-title text-uppercase text-muted mb-0">
                                                    <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 4) }}">Hot</a>
                                                </h5>
                                                <span class="h2 font-weight-bold mb-0">{{ count($hotNsdc) }}</span>

                                            </div>
                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-info text-white rounded-circle shadow">
                                                    <i class="fas fa-percent"></i>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row open-width">
                            <div class="col-lg-6 col-md-12 mb-4">
                                <div class="p-4 rounded d-flex align-items-center bg-primary text-white">
                                    <div>
                                        <h4 class="text-18 mb-1 text-white">
                                            From software<small></small>
                                            <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 'software') }}"
                                                style="font-weight: 500;
                                font-size: 25px; position: absolute; padding: 0px 54px; color:#FFF; ">{{ $softerEnquirys->total() }}</a>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mb-4">
                                <div class="p-4 rounded d-flex align-items-center bg-primary text-white">

                                    <div>
                                        <h4 class="text-18 mb-1 text-white">From website
                                            <small></small><a
                                                href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 'website') }}"
                                                style="font-weight: 500;
                            font-size: 25px; position: absolute; padding: 0px 54px; color:#fff; ">{{ $websiteEnquirys->total() }}</a>
                                        </h4>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-sm-3 card p-2" style="height: 331px;">
                    <div class="boss-img" style="width: 100%">
                        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item imageBox active">
                                    <img class="cimg" src="{{ Auth::user()->avtar() ?? 'user_image/nsdc.png' }}"
                                        class="d-block w-100" alt="...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <h4 class="report-heading">Monthly Details</h4>
                <div class="card">
                    <div class="row p-2">
                        <div class="col-sm-3 border-right" align="center">
                            <h4 class="text-15 mb-1 text-dark">
                                <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 'montlyTotal') }}">Total
                                </a>
                            </h4>
                            <span class="h2 mb-0">
                                <span id="joined-q1">
                                    {{ count($totalMonthly) }}
                                </span>
                            </span>
                        </div>
                        <div class="col-sm-3 border-right" align="center">
                            <h4 class="text-15 mb-1 text-dark">
                                <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 'montlyOnBoarded') }}">On
                                    Boarded</a>
                            </h4>
                            <span class="h2 font-weight-bold mb-0">
                                <span id="joined-q2">
                                    {{ count($onboardedNsdcMonthly) }}
                                </span>
                            </span>
                        </div>
                        <div class="col-sm-3 border-right" align="center">
                            <h4 class="text-15 mb-1 text-dark">
                                <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 'montlyProgress') }}">In
                                    Progress</a>
                            </h4>
                            <span class="h2 font-weight-bold mb-0">
                                <span id="joined-q3">
                                    {{ count($inprogressNsdcMonthly) }}
                                </span>
                            </span>
                        </div>
                        <div class="col-sm-3" align="center">
                            <h4 class="text-15 mb-1 text-dark">
                                <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 3) }}">Not Intrested</a>
                            </h4>
                            <span class="h2 font-weight-bold mb-0">
                                <span id="joined-q15">
                                    {{ count($notintrestedNsdcMonthly) }}
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="col-sm-12">
                <h4 class="report-heading">All Candidate Details</h4>
                <div class="card">
                    <div class="row p-2">
                        <div class="col-sm-3 border-right" align="center">
                            <h4 class="text-15 mb-1 text-dark">
                                <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 4) }}">Hot</a>
        </h4>
        <span class="h2 mb-0">
            <span id="joined-q1">
                {{ count($hotNsdc) }}
            </span>
        </span>
    </div>
    <div class="col-sm-3 border-right" align="center">
        <h4 class="text-15 mb-1 text-dark">
            <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 2) }}">On Boarded</a>
        </h4>
        <span class="h2 font-weight-bold mb-0">
            <span id="joined-q2">
                {{ count($onboardedNsdc) }}
            </span>
        </span>
    </div>
    <div class="col-sm-3 border-right" align="center">
        <h4 class="text-15 mb-1 text-dark">
            <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 1) }}">InProgress</a>
        </h4>
        <span class="h2 font-weight-bold mb-0">
            <span id="joined-q3">
                {{ count($inprogressNsdc) }}
            </span>
        </span>
    </div>
    <div class="col-sm-3" align="center">
        <h4 class="text-15 mb-1 text-dark">
            <a href="{{ url('nsdc/nsdc-enquiry-list' . '?status=' . 3) }}">Not Intrested</a>
        </h4>
        <span class="h2 font-weight-bold mb-0">
            <span id="joined-q15">
                {{ count($notintrestedNsdc) }}
            </span>
        </span>
    </div>
</div>
</div>

</div> --}}

        </div>
    </div>



@endsection
