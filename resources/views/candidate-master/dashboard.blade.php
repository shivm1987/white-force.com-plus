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
        <div class="container-fluid first-section">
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
                                    <p class="mb-0"><b>{{ $greeting }}</b>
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
                                <div class="setting p-2" style="cursor: pointer;background-color:#e4e6e78f" >
                                    <a href="{{ url('refresh-cache/dashboard') }}"><i data-feather="refresh-cw"></i>&nbsp; &nbsp; Refresh</a>
                                </div>
                                <div class="setting p-2" style="cursor: pointer">
                                    <a href="{{ url('edit-profile') }}"><i data-feather="settings"></i>&nbsp; &nbsp; Settings</a>
                                </div>
                            </div>

                        </div>
                        <div class="row">

                            <div class="col-sm-4" onclick="gotoClient()" style="cursor: pointer;">
                                <div class="card card-stats mb-4 mb-xl-0">
                                    <div class="card-body">
                                        <div class="row clients-call">

                                            <div class="col">
                                                <h5 class="card-title text-uppercase text-muted mb-0">CLIENTS</h5>
                                                <span class="h2 font-weight-bold mb-0" id="company-count">{{ inc_format($totalClients) }}</span>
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
                                                <h5 class="card-title text-uppercase text-muted mb-0">POSITION</h5>
                                                <span class="h2 font-weight-bold mb-0" id="position-count">{{ inc_format($totalPositions ?? 0) }}</span>
                                                {{-- <br> --}}
                                                {{-- <a href="javascript::void(0)"><small class="pull-right">Click to refresh</small></a> --}}
                                            </div>

                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-yellow text-white rounded-circle shadow">
                                                    <i class="fas fa-users"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <p class="mt-3 mb-0 text-muted text-sm">
                                            <span class="text-warning mr-2"><i class="fas fa-arrow-down"></i>
                                                1.10%</span>
                                            <span class="text-nowrap">Since yesterday</span>
                                        </p> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="card card-stats mb-4 mb-xl-0">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col">
                                                <h5 class="card-title text-uppercase text-muted mb-0">CANDIDATES</h5>
                                                <span class="h2 font-weight-bold mb-0" id="candidate-count">{{ inc_format($totalCandidates ?? 0) }}</span>
                                                {{-- <br> --}}
                                                {{-- <a href="javascript::void(0)"><small class="pull-right">Click to refresh</small></a> --}}
                                            </div>
                                            <div class="col-auto">
                                                <div class="icon icon-shape bg-info text-white rounded-circle shadow">
                                                    <i class="fas fa-percent"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <p class="mt-3 mb-0 text-muted text-sm">
                                            <span class="text-success mr-2"><i class="fas fa-arrow-up"></i> 12%</span>
                                            <span class="text-nowrap">Since last month</span>
                                        </p> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row open-width">
                            <div class="col-lg-6 col-md-12 mb-4">
                                <div class="p-4 rounded d-flex align-items-center bg-primary text-white"><i
                                        class="i-Big-Data text-32 mr-3"></i>
                                    <div>
                                        <h4 class="text-18 mb-1 text-white">Open Positions - <small>{{ 'Total' }}
                                                Month</small><span
                                                style="font-weight: 700;
                                font-size: 45px;
                                position: absolute;
                                padding: 0px 54px;
                                margin-top: -15px;" id="open-position-count">{{ inc_format($totalOpenPosition ?? 0) }}</span>
                                        </h4><span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 mb-4">
                                <div class="p-4 rounded d-flex align-items-center bg-primary text-white"><i
                                        class="i-Big-Data text-32 mr-3"></i>
                                    <div>
                                        <h4 class="text-18 mb-1 text-white">Closed Positions - <small>{{ 'Total' }}
                                                Month</small><span
                                                style="font-weight: 700;
                                font-size: 45px;
                                position: absolute;
                                padding: 0px 54px;
                                margin-top: -15px;" id="close-position-count">{{ inc_format($totalClosePosition ?? 0) }}</span>
                                        </h4><span></span>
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
            <div class="col-sm-12">
                <h4 class="report-heading">All Candidate in Details</h4>
                <div class="card">
                    <div class="row p-2">
                        <div class="col-sm-3 border-right" align="center">
                            <h4 class="text-15 mb-1 text-dark">Onrole
                            </h4>
                            <span class="h2 mb-0">
                                <span id="joined-q1">
                                    {{ inc_format($onroleCandidates ?? 0) }}
                                </span>
                                </span>
                        </div>
                        <div class="col-sm-3 border-right" align="center">
                            <h4 class="text-15 mb-1 text-dark">Offrole
                            </h4>
                            <span class="h2 font-weight-bold mb-0">
                                <span id="joined-q2">
                                    {{ inc_format($offroleCandidates ?? 0) }}
                                </span>
                            </span>
                        </div>
                        <div class="col-sm-3 border-right" align="center">
                            <h4 class="text-15 mb-1 text-dark">Franchise
                            </h4>
                            <span class="h2 font-weight-bold mb-0">
                                <span id="joined-q3">
                                    {{ inc_format($franchiseCandidates ?? 0) }}
                                </span>
                            </span>
                        </div>
                        <div class="col-sm-3" align="center">
                            <h4 class="text-15 mb-1 text-dark">Happiest Resume
                            </h4>
                            <span class="h2 font-weight-bold mb-0">
                                <span id="joined-q15">
                                    {{ inc_format($totalHappiestUser ?? 0) }}
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <h4 class="report-heading">Quarter Wise Candidates</h4>
                <div class="card">
                    <div class="row p-2">
                        <div class="col-sm-3 border-right" align="center">
                            <h4 class="text-15 mb-1 text-dark">Quarter 1
                            </h4>
                            <span class="h2 mb-0">
                                <a href="{{ url('candidate-master/candidate-list?quarter=1') }}" target="_blank">
                                <span id="candidate-q1" class="h2 font-weight-bold mb-0">
                                    0
                                </span></a>
                                </span>
                        </div>
                        <div class="col-sm-3 border-right" align="center">
                            <h4 class="text-15 mb-1 text-dark">Quarter 2
                            </h4>
                            <span class="h2 font-weight-bold mb-0">
                            <a href="{{ url('candidate-master/candidate-list?quarter=2') }}" target="_blank">
                                <span id="candidate-q2" class="h2 font-weight-bold mb-0">
                                    0
                                </span></a>
                            </span>
                        </div>
                        <div class="col-sm-3 border-right" align="center">
                            <h4 class="text-15 mb-1 text-dark">Quarter 3
                            </h4>
                            <span class="h2 font-weight-bold mb-0">
                            <a href="{{ url('candidate-master/candidate-list?quarter=3') }}" target="_blank">
                                <span id="candidate-q3" class="h2 font-weight-bold mb-0">
                                    0
                                </span></a>
                            </span>
                        </div>
                        <div class="col-sm-3" align="center">
                            <h4 class="text-15 mb-1 text-dark">Quarter4
                            </h4>
                            <span class="h2 font-weight-bold mb-0">
                            <a href="{{ url('candidate-master/candidate-list?quarter=4') }}" target="_blank">
                                <span id="candidate-q4" class="h2 font-weight-bold mb-0">
                                    0
                                </span></a>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
                <div class="col-sm-12">
                    <h4 class="report-heading">Candidate Added From</h4>
                    <div class="card">
                        <div class="row p-2">
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="text-15 mb-1 text-dark">Tolal From Extension
                                </h4>
                                <span class="h2 font-weight-bold mb-0">
                                    <span id="joined-q4">
                                        {{ inc_format($total_extension_candidate ?? 0) }}
                                    </span>
                                    </span>
                            </div>
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="text-15 mb-1 text-dark">Onrole Candidate From Extension
                                </h4>
                                <span class="h2 font-weight-bold mb-0">
                                    <span id="joined-q5">
                                        {{ inc_format($onrole_extension_candidate ?? 0) }}
                                    </span>


                                    </span>
                                </span>
                            </div>
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="text-15 mb-1 text-dark">Offrole Candidate From Extension
                                </h4>
                                <span class="h2 font-weight-bold mb-0">
                                    <span id="joined-q6">
                                        {{ inc_format($offrole_extension_candidate ?? 0) }}
                                    </span>


                                    </span>
                                </span>
                            </div>
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="text-15 mb-1 text-dark">Franchise Candidate From Extension
                                </h4>
                                <span class="h2 font-weight-bold mb-0">
                                    <span id="joined-q7">
                                        {{ inc_format($franchise_extension_candidate ?? 0) }}
                                    </span>


                                    </span>
                                </span>
                            </div>


                        </div>
                    </div>
                    <div class="card">
                        <div class="row p-2">
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="text-15 mb-1 text-dark">Tolal From Email Sync
                                </h4>
                                <span class="h2 font-weight-bold mb-0">
                                    <span id="joined-q8">
                                        {{ inc_format($total_email_sync ?? 0) }}
                                    </span>
                                    </span>
                            </div>
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="text-15 mb-1 text-dark">Onrole Candidate From Email Sync
                                </h4>
                                <span class="h2 font-weight-bold mb-0">
                                    <span id="joined-q9">
                                        {{ inc_format($onrole_emailSync_candidate ?? 0) }}
                                    </span>


                                    </span>
                                </span>
                            </div>
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="text-15 mb-1 text-dark">Offrole Candidate From Email Sync
                                </h4>
                                <span class="h2 font-weight-bold mb-0">
                                    <span id="joined-q10">
                                        {{ inc_format($offrole_emailSync_candidate ?? 0) }}
                                    </span>


                                    </span>
                                </span>
                            </div>
                            <div class="col-sm-3 border-right" align="center">
                                <h4 class="text-15 mb-1 text-dark">Franchise Candidate From Email Sync
                                </h4>
                                <span class="h2 font-weight-bold mb-0">
                                    <span id="joined-q11">
                                        {{ inc_format($franchise_emailSync_candidate ?? 0) }}
                                    </span>


                                    </span>
                                </span>
                            </div>


                        </div>
                    </div>
                </div>



        </div>
    </div>
    </div>
    </div>

    <script>
         $( document ).ready(async function() {
            await getAllCandidateCount();
            await onroleAllCandidateCount();
            await offroleAllCandidateCount();
            await franchiseAllCandidateCount();
            await happiestAllCandidateCount();
            await quarter1CandidateCount();
            await quarter2CandidateCount();
            await quarter3CandidateCount();
            await quarter4CandidateCount();
            await totalExtensionCandidateCount();
            await onroleExtensionCandidateCount();
            await offroleExtensionCandidateCount();
            await franchiseExtensionCandidateCount();
            await totalEmailSyncCandidateCount();
            await onroleEmailSyncCandidateCount();
            await offroleEmailSyncCandidateCount();
            await franchiseEmailSyncCandidateCount();
            

        });

        async function getAllCandidateCount() {
            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-all-candidate-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve( formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#candidate-count').text(value);
                    },
                    function(error) {
                        $('#candidate-count').text(error);
                    }
                );
            }


        async function onroleAllCandidateCount(){


            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-all-onrole-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q1').text(value);
                    },
                    function(error) {
                        $('#joined-q1').text(error);
                    }
                );
        }
        async function offroleAllCandidateCount(){

            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-all-offrole-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q2').text(value);
                    },
                    function(error) {
                        $('#joined-q2').text(error);
                    }
                );










            // await $.get("{{ url('candidate-master/get-all-offrole-count') }}", function(response){
            //     console.log(response);
            //     $('#joined-q2').text(response);
            // })
        }


        async function franchiseAllCandidateCount(){


            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-all-franchise-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q3').text(value);
                    },
                    function(error) {
                        $('#joined-q3').text(error);
                    }
                );


            // await $.get("{{ url('candidate-master/get-all-franchise-count') }}", function(response){
            //     console.log(response);
            //     $('#joined-q3').text(response);
            // })
        }

        async function happiestAllCandidateCount(){
            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-all-happiest-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

                await myPromise.then(
                    function(value) {
                        $('#joined-q15').text(value);
                    },
                    function(error) {
                        $('#joined-q15').text(error);
                    }
                );
            }

            async function quarter1CandidateCount(){
            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-quarter-wise-candidate-count/1') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#candidate-q1').text(value);
                    },
                    function(error) {
                        $('#candidate-q1').text(error);
                    }
                );
            }

            async function quarter2CandidateCount(){
            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-quarter-wise-candidate-count/2') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#candidate-q2').text(value);
                    },
                    function(error) {
                        $('#candidate-q2').text(error);
                    }
                );
            }

            async function quarter3CandidateCount(){
            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-quarter-wise-candidate-count/3') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#candidate-q3').text(value);
                    },
                    function(error) {
                        $('#candidate-q3').text(error);
                    }
                );
            }

            async function quarter4CandidateCount(){
            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-quarter-wise-candidate-count/4') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#candidate-q4').text(value);
                    },
                    function(error) {
                        $('#candidate-q4').text(error);
                    }
                );
            }

        
        async function totalExtensionCandidateCount(){
            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-all-extension-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q4').text(value);
                    },
                    function(error) {
                        $('#joined-q4').text(error);
                    }
                );
        }

        async function onroleExtensionCandidateCount(){

            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-onrole-extension-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q5').text(value);
                    },
                    function(error) {
                        $('#joined-q5').text(error);
                    }
                );


            // await $.get("{{ url('candidate-master/get-onrole-extension-count') }}", function(response){
            //     console.log(response);
            //     $('#joined-q5').text(response);
            // })
        }
        async function offroleExtensionCandidateCount(){

            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-offrole-extension-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q6').text(value);
                    },
                    function(error) {
                        $('#joined-q6').text(error);
                    }
                );



        }
        async function franchiseExtensionCandidateCount(){
            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-franchise-extension-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q7').text(value);
                    },
                    function(error) {
                        $('#joined-q7').text(error);
                    }
                );
        }

        async function totalEmailSyncCandidateCount(){

            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-all-emailsync-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q8').text(value);
                    },
                    function(error) {
                        $('#joined-q8').text(error);
                    }
                );


        }
        async function onroleEmailSyncCandidateCount(){



            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-onrole-emailsync-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q9').text(value);
                    },
                    function(error) {
                        $('#joined-q9').text(error);
                    }
                    );
        }


        async function offroleEmailSyncCandidateCount(){

            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-offrole-emailsync-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q10').text(value);
                    },
                    function(error) {
                        $('#joined-q10').text(error);
                    }
                );


        }
        async function franchiseEmailSyncCandidateCount(){



            let myPromise = new Promise(function(resolve, reject) {
                    $.ajax({
                        url:"{{ url('candidate-master/get-franchise-emailsync-count') }}",
                        type:"GET",
                        success:function(response){
                            if (response.status != 500) {
                                resolve(formatNumberWithCommas(response));
                            } else {
                                reject("--");
                            }
                        },
                        error:function(error){
                            reject("--");
                        }
                    });
                });

               await myPromise.then(
                    function(value) {
                        $('#joined-q11').text(value);
                    },
                    function(error) {
                        $('#joined-q11').text(error);
                    }
                );


        }
        function formatNumberWithCommas(number) {
             return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function gotoClient(){
            var url = "{{ url('candidate-master/clients') }}";
            window.open(url,"_self");
        }

    </script>
@endsection
