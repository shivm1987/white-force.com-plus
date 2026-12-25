@extends('partner_master.master')
@section('title', 'Job Portal Revert')
@section('content')
<style>
    .candidate-name {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
    }

    .match-score {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(280deg, #cd7100, #fd6900);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
    }
</style>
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

    .between {
        justify-content: space-between;
    }

    /* ----- MODAL STYLE ----- */
    .modal-content {
        border-radius: 0;
        border: none;
    }

    .candidate_Information {
        width: 55%;
    }

    .position_Information {
        width: 100%;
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

    .custom-tab-content {
        padding: 22px;
    }

    .custom-card {
        border: 1px solid #d2d2d2;
    }

    .card-header h6 {
        color: #555555;
    }

    .candidate_mobile h6,
    .candidate_sourcedPosition h6,
    .candidate_qualification h6,
    .candidate_email h6,
    .candidate_prefLocation h6,
    .candidate_pincode h6 {
        font-size: 14px;
        font-weight: 600;
        color: #3c3c3c;
    }

    .candidate_mobile p,
    .candidate_sourcedPosition p,
    .candidate_qualification p,
    .candidate_email p,
    .candidate_prefLocation p,
    .candidate_pincode p {
        font-size: 12px;
        font-weight: 400;
        color: #353434;
    }

</style>
<style>
    ::-webkit-scrollbar {
        width: 10px;
    }

    /* Track */
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    /* Handle */
    ::-webkit-scrollbar-thumb {
        background: #888;
    }

    /* Handle on hover */
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .card {
        border: 1px dashed rgba(0, 0, 0, 0.125) !important;
    }


    .myCard {
        padding: 10px !important;
        border-radius: 6px !important;
        color: #ec815e !important;
        /* background: #fff; */
        background: #f2f7fa70 !important;

        height: auto !important;
        box-shadow: none;
        position: relative;
        transition: all 0.2s;

        &:hover {
            border-color: #c4d1e1;
            box-shadow: 0 4px 10px -4px rgba(0, 0, 0, 0.15);
            transform: translate(-4px, -4px);
        }
    }

    .card__image {
        border-radius: 0.25em;
        height: 6em;
        min-width: 6em;
    }

    .card__content {
        flex: auto;
        padding: 0 1em;
    }

    .card h2 {
        font-weight: 700;
        margin: 0;
    }

    .card p {
        color: #546e7a;
        margin: 0;
    }

    /* Checkbox Styles */

    .checkbox {
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
        background: #e2ebf6;
        border-radius: 50%;
        height: 2em;
        margin: 0;
        margin-left: auto;
        flex: none;
        outline: none;
        position: relative;
        transition: all 0.2s;
        width: 2em;
    }

    .checkbox:after {
        border: 2px solid #fff;
        border-top: 0;
        border-left: 0;
        content: "";
        display: block;
        height: 1em;
        left: 0.625em;
        position: absolute;
        top: 0.25em;
        transform: rotate(45deg);
        width: 0.5em;
    }

    .checkbox:focus {
        box-shadow: 0 0 0 2px rgba(100, 193, 117, 0.6);
    }

    .checkbox:checked {
        background: #64c175;
        border-color: #64c175;
    }

    .checkbox-control__target {
        bottom: 0;
        cursor: pointer;
        left: 0;
        opacity: 0;
        position: absolute;
        right: 0;
        top: 0;
    }

    .checkbox-control__target {
        bottom: 0;
        cursor: pointer;
        left: 0;
        opacity: 0;
        position: absolute;
        right: 0;
        top: 0;
    }

    /* SVG Styles */

    .nude { fill: #f4f0ed; }
    .yellow { fill: #ffcb65; }
    .red { fill: #f96149; }
    .sunburn { fill: #fe9d7d; }
    .eggplant { fill: #422b42; }
    .blue { fill: #4473e9; }
    .flamingo { fill: #ffb3da; }
    .violet { fill: #4450c7; }
    .poppy { fill: #ffa128; }
    .orange { fill: #ff8e56; }

    .a14 {
        position: fixed;
        bottom: 15px;
        right: 20px;
        cursor: pointer;
        padding: 5px;
        z-index: 999;
    }

    .font-dark {
        color: #000 !important;
    }

</style>
<style>
    .client_logoDiv {
        width: 75px;
        height: 75px;
        background: #f1f1f1;
        border-radius: 10px;
        margin: 0;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px dashed #00000049;
        padding: 8px;
    }

    .client_logoDiv img {
        max-width: 100%;
        max-height: 100%;
        border-radius: 10px;
    }

    .candidate_img {
        width: 96px;
        height: 96px;
    }

    .candidate_img img {
        max-width: 100%;
        max-height: 100%;
    }

    .openModal button i {
        font-size: 20px;
    }

    .footer_details {
        background-color: rgb(228, 230, 230);
        border-radius: 5px;
    }

    .footer_details p {
        font-size: 12px;
    }

    .candidate_details span {
        display: flex;
        justify-content: center;

    }

    .tooltip {
        position: relative;
        display: inline-block;
        border-bottom: 1px dotted black;
    }

    .tooltip .tooltiptext {
        visibility: hidden;
        width: 120px;
        background-color: black;
        color: #fff;
        text-align: center;
        border-radius: 6px;
        padding: 5px 0;

        /* Position the tooltip */
        position: absolute;
        z-index: 1;
        bottom: 100%;
        left: 50%;
        margin-left: -60px;
    }

    .tooltip:hover .tooltiptext {
        visibility: visible;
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
    .flex{
            display:flex;
            justify-content: space-between;
            flex-direction: row;
            flex-wrap: wrap;
            padding:1px;
        }

</style>

{{-- ============================================================
     OPENUP THEME OVERRIDE LAYER (scoped to .op-jp)
     re-skins existing markup without touching DOM / JS / hooks
============================================================ --}}
<link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">
<style>
    .op-jp, .op-jp * { font-family: "Space Grotesk", sans-serif !important; }
    .op-jp {
        padding-top: 5.5rem;
        background:
            radial-gradient(circle at 1px 1px, rgba(63,62,237,.05) 1px, transparent 0) 0 0 / 26px 26px,
            #fbfbff;
    }

    @keyframes opFade { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
    .op-anim { opacity: 0; animation: opFade .55s cubic-bezier(.2,.7,.3,1) forwards; }

    /* slim modern scrollbar */
    .op-jp ::-webkit-scrollbar { width: 8px; height: 8px; }
    .op-jp ::-webkit-scrollbar-track { background: #f3f4fb; }
    .op-jp ::-webkit-scrollbar-thumb { background: #cfd0f7; border-radius: 8px; }
    .op-jp ::-webkit-scrollbar-thumb:hover { background: #b3b3f0; }

    /* ---------- hero ---------- */
    .op-jp .op-jp-hero {
        position: relative; overflow: hidden; border: none !important; border-radius: 20px !important;
        padding: 0; margin-bottom: 20px;
        background:
            radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%),
            linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%) !important;
        box-shadow: 0 24px 48px -28px rgba(63,62,237,.8) !important;
    }
    .op-jp .op-jp-hero::after {
        content: ""; position: absolute; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
        background-size: 16px 16px; opacity: .5; mix-blend-mode: overlay;
    }
    .op-jp-hero-inner {
        position: relative; z-index: 2; display: flex; align-items: center;
        justify-content: space-between; gap: 16px; flex-wrap: wrap; padding: 24px 30px;
    }
    .op-jp-hero-inner h4 { color: #fff; margin: 0 0 4px; font-size: 22px; font-weight: 600; }
    .op-jp-hero-inner p { color: rgba(255,255,255,.85); margin: 0; font-size: 13px; }
    .op-jp-count {
        background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.4); color: #fff;
        font-size: 20px; font-weight: 700; padding: 10px 22px; border-radius: 12px; min-width: 70px; text-align: center;
    }

    /* ---------- cards ---------- */
    .op-jp .card {
        border: 1px solid var(--op-border, #E8E8FA) !important;
        border-radius: 16px !important; background: #fff;
        box-shadow: 0 12px 34px -26px rgba(8,58,94,.55);
    }
    .op-jp #applied_candidate .card { animation: opFade .5s cubic-bezier(.2,.7,.3,1) both; transition: transform .3s, box-shadow .3s; }
    .op-jp #applied_candidate .card:hover { transform: translateY(-3px); box-shadow: 0 26px 50px -28px rgba(8,58,94,.5); }
    .op-jp .card-header { border-bottom: 1px solid #eef0f7; background: transparent; }
    .op-jp h4, .op-jp h5, .op-jp h6 { color: #083A5E; }
    .op-jp .text-primary { color: #3F3EED !important; }
    .op-jp .text-black, .op-jp .font-dark { color: #083A5E !important; }

    .op-jp .client_logoDiv {
        border: 1px solid #E8E8FA; background: #F7F7FF; border-radius: 14px;
    }
    .op-jp .candidate-name { color: #083A5E; font-size: 18px; }
    .op-jp .match-score { background: linear-gradient(280deg, #f6a609, #ffbe3d); }

    /* meta icon tiles */
    .op-jp .dt-icon {
        width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center;
        justify-content: center; flex-shrink: 0;
    }
    .op-jp .dt-icon i { color: #3F3EED !important; }
    .op-jp .bgl-info { background: rgba(51,184,159,.14) !important; }
    .op-jp .bgl-info i { color: #1f8e78 !important; }
    .op-jp .bgl-danger { background: rgba(255,76,97,.12) !important; }
    .op-jp .bgl-danger i { color: #FF4C61 !important; }
    .op-jp .bgl-primary { background: rgba(63,62,237,.10) !important; }
    .op-jp .bgl-success { background: rgba(62,183,94,.12) !important; }
    .op-jp .bgl-success i { color: #3EB75E !important; }
    .op-jp .bgl-secondary { background: #eef0f7 !important; }
    .op-jp .bgl-warning { background: rgba(246,166,9,.16) !important; }
    .op-jp .bgl-warning i { color: #c98605 !important; }
    .op-jp .dt-icon strong { line-height: 0; }

    /* skills inline chips */
    .op-jp .flaticon-381-notepad-2 ~ * { }
    .op-jp .card-body p span.font-w500 {
        display: inline-block; background: #E2E2FF; color: #3F3EED; border-radius: 6px;
        padding: 2px 10px; margin: 2px 3px; font-size: 12px; font-weight: 600;
    }

    /* ---------- badges / buttons ---------- */
    .op-jp .badge { border-radius: 8px !important; font-weight: 600; }
    .op-jp .badge-dark { background: #083A5E !important; }
    .op-jp .badge-info { background: #33B89F !important; }
    .op-jp .badge-primary { background: #3F3EED !important; }
    .op-jp .badge-success { background: #3EB75E !important; }
    .op-jp .btn-primary { background: #3F3EED !important; border-color: #3F3EED !important; border-radius: 10px !important; font-weight: 600; }
    .op-jp .btn-primary:hover { background: #2f2ed6 !important; }
    .op-jp .btn-secondary { background: #083A5E !important; border-color: #083A5E !important; border-radius: 8px !important; }
    .op-jp .btn-success { background: #33B89F !important; border-color: #33B89F !important; border-radius: 8px !important; }
    .op-jp .btn-danger { background: #FF4C61 !important; border-color: #FF4C61 !important; border-radius: 8px !important; }
    .op-jp .btn-xs { transition: .25s; }
    .op-jp .btn-xs:hover { transform: translateY(-1px); }

    /* ---------- filter form ---------- */
    .op-jp #searchForm .form-control,
    .op-jp #searchForm .default-select {
        height: 44px !important; border: 1px solid #E8E8FA !important; border-radius: 10px !important;
        background: #F7F7FF !important; color: #083A5E !important; font-size: 14px !important; margin-top: 6px;
    }
    .op-jp #searchForm .form-control:focus { border-color: #3F3EED !important; background: #fff !important; box-shadow: 0 0 0 4px rgba(63,62,237,.12) !important; }
    .op-jp #searchForm .col small { color: #8a93a3; font-weight: 400; font-size: 10px; }
    .op-jp #search { border-radius: 10px !important; padding: 12px !important; }

    /* ---------- side modal modern look ---------- */
    .op-jp ~ * .modal.right .modal-content,
    .modal.right .modal-content { border-radius: 0 !important; }
    .modal.right .custom-modal-header {
        background: linear-gradient(115deg, #2b2ad6, #3F3EED 60%, #6a6aff) !important;
        height: auto !important; min-height: 110px; border: none !important; padding: 18px 22px;
    }
    .modal.right .custom-modal-header h5,
    .modal.right .custom-modal-header p,
    .modal.right .custom-modal-header .text-dark { color: #fff !important; }
    .modal.right .custom-modal-header .client_logoDiv { background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.4); }
    .modal.right .nav-tabs { border-bottom: 1px solid #E8E8FA; }
    .modal.right .custom-nav-modal { font-weight: 600; border: none !important; }
    .modal.right .custom-nav-modal.active { color: #3F3EED !important; border-bottom: 2px solid #3F3EED !important; background: transparent; }
    .modal.right .custom-card { border: 1px solid #E8E8FA !important; border-radius: 12px !important; }
    .modal.right .custom-card .card-header { background: #F7F7FF; border-bottom: 1px solid #E8E8FA; border-radius: 12px 12px 0 0; }
    .modal.right.fade .modal-dialog { transform: translateX(40px); }
    .modal.right.fade.show .modal-dialog, .modal.right.fade.in .modal-dialog { transform: none; }

    /* pipeline floating confirm button */
    .op-jp ~ * .a14 .mdi, .a14 .mdi { transition: transform .2s; }
    .a14:hover .mdi { transform: scale(1.08); }

    /* pagination */
    .op-jp .pagination-gutter { background: none; }
    .op-jp .pagination { gap: 6px; }
    .op-jp .pagination .page-link { border: 1px solid #E8E8FA; color: #083A5E; border-radius: 8px !important; min-width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; font-weight: 500; }
    .op-jp .pagination .page-item.active .page-link { background: #3F3EED; border-color: #3F3EED; color: #fff; }

    .totalResponse{
        color:white !important;
    }
</style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <div class="content-body op-jp">
        <div class="container-fluid">
            <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
                <div class="col-xl-12 ">
                    <div class="card col-10 offset-1 op-jp-hero op-anim">
                        <div class="op-jp-hero-inner">
                            <div>
                                <h4 class="totalResponse">Total Candidate Response</h4>
                                <p>All candidate responses received from the job portal.</p>
                            </div>
                            <span class="op-jp-count">{{ $candidateCount }}</span>
                        </div>
                    </div>

                    <div class="col-xl-10 offset-1">
                        <div class="row card mx-0 op-anim" style="animation-delay:.06s">
                            <div class="col-sm-12 p-md-2">
                                <form action="javascript:void(0)" method="get" id="searchForm">
                                    <div class="flex mt-2">
                                        <div class="col font-w600 text-dark mx-2">
                                            From Date<small>(Response Date)</small>
                                            <input type="date" class="form-control"id="fromDate" name="fromDate">
                                        </div>
                                        <div class="col font-w600 text-dark mx-2">
                                            To Date<small>(Response Date)</small>
                                            <input type="date" class="form-control" id="toDate" name="toDate">
                                        </div>
                                        <div class="col font-w600 text-dark mx-2">
                                            Min Experience Year
                                            <select name="minExp" id="minExp" class="default-select  form-control wide">
                                                @for ($i = 0; $i <= 60; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="col font-w600 text-dark mx-2">
                                            Max Experience
                                            <select name="maxExp" id="maxExp" class="default-select  form-control wide">
                                                @for ($i = 0; $i <= 60; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                    <div class="flex mt-2">
                                        <div class="col font-w600 text-dark mx-2">
                                            Min Current CTC
                                            <input type="number" class="form-control"id="minCtc" name="minCtc">
                                        </div>
                                        <div class="col font-w600 text-dark mx-2">
                                            Max Current CTC
                                            <input type="number" class="form-control" id="maxCtc" name="maxCtc">
                                        </div>
                                        <div class="col font-w600 text-dark mx-2">
                                            Min Expected CTC
                                            <input type="number" class="form-control" id="minExpectedCtc"
                                                name="minExpectedCtc">
                                        </div>
                                        <div class="col font-w600 text-dark mx-2">
                                            Max Expected CTC
                                            <input type="number" class="form-control" id="maxExpectedCtc"
                                                name="maxExpectedCtc">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <div class="col-3 font-w600 text-black mt-3">
                                            <button type="button" class="btn btn-primary col-12 offset btn-block" id="search" >Search</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @if ($candidates->count() == 0)
                        <div class="col-10 card offset-1">
                            @include('partner_master.404')
                        </div>
                    @endif
                    <div class="col-lg-10 offset-1" id="applied_candidate">
                        @foreach ($candidates as $candidate)
                        <div class="card">
                            <div class="d-flex justify-content-between card-header">
                                <div class="d-flex" style="margin-top: 5px;">
                                                            <div class="client_logoDiv" id="client_logoDiv">
                                                                <img class="" id="client_logo_img"
                                                                src="https://static.vecteezy.com/system/resources/previews/000/439/863/original/vector-users-icon.jpg"
                                                                alt="no image" />
                                    </div>

                                    <div class="positionHeading mx-2">
                                        {{--  <h5>{{ ucwords($candidate?->user_name) }}
                                            <!-- <small style="color: #3e2828;
                                        font-size: 11px;
                                        margin-left: 4px;">
                                                ({{ ucwords($candidate?->publish_to) }})</small> -->
                                                </h5>  --}}

                                        <h5 class="candidate-name">
                                            {{ ucwords($candidate?->user_name) }}
                                            <span class="match-score">
                                             {{ round($candidate->matching_percentage) }}%
                                            </span>
                                        </h5>
                                      
                                        <div class="d-flex align-items-center ">
                                            <h6 class="heading" style="color:#28044d !important;line-height: 16px;">
                                                Mobile:
                                                <span class="text-primary"> {{ $candidate?->user_mobile }}</span> &nbsp;

                                                Email :<span class="text-primary"> {{ $candidate->user_email }}</span>
                                                    &nbsp;
                                            </h6>
                                        </div>
                                        @php
                                                $position_name = App\Models\Position::find($candidate->job_id);
                                         @endphp
                                        <div class="d-flex align-items-center ">
                                            <h6 class="heading" style="color:#28044d !important;line-height: 16px;">
                                                Applied For:&nbsp;
                                                <span class="text-black">{{ $position_name->position_name ?? '' }}</span>
                                            </h6>
                                            &nbsp;
                                            &nbsp;
                                            <h6 class="postedDate">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                Created on -
                                                {{ $candidate?->updated_at->format('M d, Y') }}
                                            </h6>
                                        </div>

                                    </div>
                                </div>
                                <div>

                                    <div class="dropdown">
                                        <div class="d-flex align-items-center" style="justify-content: flex-end;">
                                            <span class="badge badge-info" style="width: 146px;
                                          
                                            border-radius: 5px;
                                            text-align: center;
                                            padding: 4px;
                                            color: #f5efef;
                                            padding-top: 5px;"> ({{ ucwords($candidate?->publish_to) }})</span>
                                            <a href="{{ route('add.to.pipeline', ['candidate_id' => $candidate->candidate->id, 'job_id' => $candidate->job_id]) }}" onclick="return confirm('Are you sure you want to add?');">
                                                <span class="badge badge-primary"
                                                    style="width: 146px;
                                                        border-radius: 5px;text-align: center;
                                                                                            padding: 4px;
                                                                                            color: #f5efef;
                                                                                            padding-top: 5px;margin-left: 5px;"> Add to Pipeline</span>
                                            </a>
                                           
                                        </div>
                                        <a href="javascript:void(0)"><span class="btn px-3 py-1 btn-secondary btn-xs mt-2"
                                            data-toggle="modal"
                                            data-target="#myModal2{{ $candidate->id }}" style="width: 146px;">View</span></a>&nbsp;
                                    <a href="javascript:void(0)"><span class="btn px-3 py-1 btn-success btn-xs mt-2"
                                            data-toggle="modal" data-target="#pipeline{{ $candidate->id }}"
                                            onclick="showPositionList({{ $candidate->candidate->id }})" style="width: 146px;"><small style="    font-size: 13px;
    font-weight: 800;">+</small> Multiple Position</span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-4 mb-sm-0 mb-3 d-flex">
                                        <div class="dt-icon bgl-info me-3">
                                            <strong><i class="flaticon-032-briefcase text-black"
                                                    style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Current Company</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">
                                                {{ $candidate->candidate->current_company ?? ''}} </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-3 d-flex">
                                        <div class="dt-icon me-3 bgl-danger">

                                            <strong><i class="flaticon-055-cube text-black"
                                                    style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Current Designation</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">
                                                {{ $candidate->candidate->current_title ?? ''}}
                                            </p>
                                        </div>

                                    </div>
                                    <div class="col-sm-4 mb-sm-0 mb-3 d-flex">
                                        <div class="dt-icon bgl-primary me-3">
                                            <strong><i class="flaticon-381-location text-black"
                                                    style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Preffered Location</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">{{ $candidate->candidate->preferred_location ?? ''}}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4  mb-3 d-flex">
                                        <div class="dt-icon me-3 bgl-success">

                                            <strong><i class="flaticon-068-pencil text-black"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Total Experience</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">{{ $candidate->candidate->total_experience ?? ''}}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-sm-0 mb-3 d-flex">
                                        <div class="dt-icon bgl-secondary me-3">
                                            <strong><i class="flaticon-147-medal text-black"
                                                    style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Education</h6>
                                            <p class="mb-0 pt-1 font-w500 text-black">
                                                {{ @$candidate->candidate->highest_qualification }} </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 d-flex">
                                        <div class="dt-icon bgl-warning me-3">
                                            <strong><i class="flaticon-381-notepad-2 text-black"
                                                    style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Skills</h6>
                                            <p>
                                                @php
                                            $array = explode(',', $candidate->candidate->skills);
                                        @endphp
                                        @if (!empty($array))
                                            @if (count($array) > 3)
                                                @for ($i = 0; $i <= 2; $i++)
                                                    <span class="mb-0 pt-1 font-w500 text-black">
                                                        {{ $array[$i] }}</span>
                                                @endfor
                                            @else
                                                @for ($i = 0; $i < count($array); $i++)
                                                    <span
                                                        class="mb-0 pt-1 font-w500 text-black">{{ $array[$i] }}</span>
                                                @endfor
                                            @endif
                                        @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                            <div class="modal right fade right-Modal" id="myModal2{{ $candidate->id }}" tabindex="-1"
                                role="dialog" aria-labelledby="myModalLabel2">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header custom-modal-header">

                                                <div class=" d-flex justify-contant-space-between align-items-center ">
                                                    <div class="client_logoDiv mx-2" id="client_logoDiv">
                                                        <img class="" id="client_logo_img"
                                                            src="https://static.vecteezy.com/system/resources/previews/000/439/863/original/vector-users-icon.jpg"
                                                            alt="no image" />
                                                    </div>
                                                    <div class="candidate_info mx-3">
                                                        <h5 class="m-0">{{ ucwords($candidate?->user_name) }}<span class="text-dark" style="display:inline">&nbsp;({{ ucwords($candidate?->publish_to) }})</span></h5>
                                                        <p class="m-0">{{ $candidate?->candidate->current_title }}</p>
                                                    </div>
                                                    <div>
                                                        <a href="{{ route('candidate.edit', $candidate->id) }}">
                                                            <input type="button" class="btn custom-btn btn-secondary"
                                                                value="Edit">
                                                        </a>
                                                    @if ($currentUser == 'admin')
                                                        <form action="{{ route('candidate.destroy', $candidate->id) }}"
                                                            method="post" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <input type="submit" class="btn custom-btn btn-danger"
                                                                value="Delete">
                                                        </form>
                                                    @endif
                                                    </div>
                                                </div>
                                        </div>
                                        <div class="modal-body custom-modal-body">
                                            <div class="custom-tab-1">
                                                <ul class="nav nav-tabs" role="tablist">
                                                    <li class="nav-item" role="presentation"><a
                                                            href="#details-tab{{ $candidate->id }}" data-bs-toggle="tab"
                                                            class="nav-link custom-nav-modal show active"
                                                            aria-selected="true" role="tab"
                                                            tabindex="-1">Details</a>
                                                    </li>
                                                    <li class="nav-item" role="presentation"><a
                                                            href="#resume-tab{{ $candidate->id }}" data-bs-toggle="tab"
                                                            class="nav-link custom-nav-modal" aria-selected="false"
                                                            role="tab" tabindex="-1">Resume</a>
                                                    </li>
                                                    <li class="nav-item" role="presentation"><a
                                                            href="#history-tab{{ $candidate->id }}" data-bs-toggle="tab"
                                                            class="nav-link custom-nav-modal" aria-selected="false"
                                                            role="tab" onclick="showHistory({{ $candidate->candidate->id }})">History</a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content custom-tab-content">
                                                    <div id="details-tab{{ $candidate->id }}"
                                                        class="tab-pane fade active show" role="tabpanel">
                                                        <div class="card custom-card">
                                                            <div class="card-header">
                                                                <h6>Details</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row px-2">
                                                                    <div class="left-row col-md-6">
                                                                        <div class="candidate_mobile mb-4">
                                                                            <h6 class="m-0">Mobile</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->mobile }}</h6>
                                                                        </div>
                                                                        <div class="candidate_qualification my-4">
                                                                            <h6 class="m-0">Date of Birth</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->date_of_birth }}
                                                                                </h6>
                                                                        </div>
                                                                        <div class="candidate_sourcedPosition my-4">
                                                                            <h6 class="m-0">Marital Status</h6>
                                                                            <p class="m-0">
                                                                                {{ ucwords($candidate?->candidate->marital_status) }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="right-row col-md-6">
                                                                        <div class="candidate_email mb-4">
                                                                            <h6 class="m-0">Email</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->email }}</h6>
                                                                        </div>
                                                                        <div class="candidate_prefLocation my-4">
                                                                            <h6 class="m-0">Gender</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->gender }}</h6>
                                                                        </div>
                                                                        <div class="candidate_pincode my-4">
                                                                            <h6 class="m-0">Pincode</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->pin_code }}</h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="left-row col-md-6">
                                                                        <div class="candidate_mobile mb-4">
                                                                            <h6 class="m-0">Communication</h6>
                                                                            <p class="m-0">
                                                                                {{ ucwords($candidate?->candidate->communication) }}
                                                                                </h6>
                                                                        </div>
                                                                        <div class="candidate_qualification my-4">
                                                                            <h6 class="m-0">Skills</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->skills }}</h6>
                                                                        </div>

                                                                    </div>
                                                                    <div class="right-row col-md-6">
                                                                        <div class="candidate_email mb-4">
                                                                            <h6 class="m-0">Languages</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->languages }}
                                                                                </h6>
                                                                        </div>
                                                                        <div class="candidate_prefLocation my-4">
                                                                            <h6 class="m-0">Address</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->address }}</h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="card custom-card">
                                                            <div class="card-header">
                                                                <h6>Education Details</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row px-2">
                                                                    <div class="left-row col-md-6">
                                                                        <div class="candidate_mobile mb-4">
                                                                            <h6 class="m-0">Qualification</h6>
                                                                            <p class="m-0">
                                                                                {{ ucwords($candidate?->candidate->highest_qualification_type) }}
                                                                                In
                                                                                {{ $candidate?->candidate->highest_qualification }}
                                                                                </h6>
                                                                        </div>

                                                                    </div>
                                                                    <div class="right-row col-md-6">
                                                                        <div class="candidate_email mb-4">
                                                                            <h6 class="m-0">Qualification Year</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->highest_qualification_year }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="card custom-card">
                                                            <div class="card-header">
                                                                <h6>Company Details</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row px-2">
                                                                    <div class="left-row col-md-6">
                                                                        <div class="candidate_mobile mb-4">
                                                                            <h6 class="m-0">Current Company</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->current_company }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="right-row col-md-6">
                                                                        <div class="candidate_email mb-4">
                                                                            <h6 class="m-0">Current Designation</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->current_title }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="left-row col-md-6">
                                                                        <div class="candidate_mobile mb-4">
                                                                            <h6 class="m-0">Industry</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->industry }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="right-row col-md-6">
                                                                        <div class="candidate_email mb-4">
                                                                            <h6 class="m-0">Experience</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->total_experience }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="left-row col-md-6">
                                                                        <div class="candidate_mobile mb-4">
                                                                            <h6 class="m-0">Current Salary</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->current_salary }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="right-row col-md-6">
                                                                        <div class="candidate_email mb-4">
                                                                            <h6 class="m-0">Expected Salary</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->expected_salary }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="left-row col-md-6">
                                                                        <div class="candidate_mobile mb-4">
                                                                            <h6 class="m-0">Last Company</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->last_company }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="right-row col-md-6">
                                                                        <div class="candidate_email mb-4">
                                                                            <h6 class="m-0">Last CTC</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->last_ctc }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="left-row col-md-6">
                                                                        <div class="candidate_mobile mb-4">
                                                                            <h6 class="m-0">Pay Type</h6>
                                                                            <p class="m-0">
                                                                                {{ ucwords($candidate?->candidate->salary_type) }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="right-row col-md-6">
                                                                        <div class="candidate_email mb-4">
                                                                            <h6 class="m-0">Notice Period</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->notice_period }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="left-row col-md-6">
                                                                        <div class="candidate_mobile mb-4">
                                                                            <h6 class="m-0">Current Location</h6>
                                                                            <p class="m-0">
                                                                                {{ ucwords($candidate?->candidate->current_location) }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="right-row col-md-6">
                                                                        <div class="candidate_email mb-4">
                                                                            <h6 class="m-0">Preffered</h6>
                                                                            <p class="m-0">
                                                                                {{ $candidate?->candidate->preferred_location }}
                                                                                </h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="resume-tab{{ $candidate->id }}" class="tab-pane fade"
                                                        role="tabpanel">

                                                        @if ($candidate->resume)
                                                            <!-- <iframe src="{{ \Storage::disk('s3')->temporaryUrl('candidate_resume/' . $candidate->resume, now()->addMinutes(5)) }}" frameborder="0"
                                                                type="application/pdf"
                                                                width="100%" height="500px"></iframe> -->
                                                        @else
                                                            <p>No resume available</p>
                                                        @endif
                                                    </div>
                                                    <div id="history-tab{{ $candidate->id }}" class="tab-pane fade history"
                                                        role="tabpanel" >

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal right fade right-Modal" id="pipeline{{ $candidate->id }}" tabindex="-1"
                                role="dialog" aria-labelledby="myModalLabel2">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header custom-modal-header">
                                            <div class="d-flex flex-wrap align-items-center w-100 justify-content-between">
                                                <div class="position_Information d-flex flex-wrap align-items-center">
                                                    <input type="text" id="searchQuery"
                                                        placeholder="Serach Position By Name, Client Name or Number Of Position"
                                                        class="form-control" onkeyup="getC()">
                                                    <div class="m-2 d-flex between">
                                                        <small>Checked Position will see you
                                                            after clicking the button</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-body custom-modal-body">
                                            <div class="custom-tab-1">
                                                <div class="tab-content custom-tab-content">
                                                    <div id="details-tab" class="tab-pane fade active show" role="tabpanel">
                                                        <div id="can_search_sec">
                                                            <ul class="grid">

                                                            </ul>

                                                            <div class="a14" onclick="addToPipeline({{ $candidate->candidate->id  }});">
                                                                <span style="font-size:80px; color: coral"
                                                                    class="mdi mdi-checkbox-marked-circle"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                        {{ $candidates->links() }}

                </div>
            </div>
        </div>
    </div>
    <script>

        function showPositionList(candidateId) {
        $.ajax({
            url: "{{ url('get-position-list') }}",
            type: "POST",
            data: {
                _token :"{{ csrf_token() }}",
                id: candidateId,
            },
            success: function (response) {
                if (response) {
                    $('.grid').html("");
                    $('.grid').html(response);
                } else {
                    $('.grid').html(`<div align="center">
                    <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                        background="transparent" speed="1" style="width: 300px; height: 300px;"
                        autoplay></lottie-player>
                    </div>`);
                }

            },
            error: function (error) {
                console.log(error);
            }
        })
    }

    function addToPipeline(id) {
        console.log(id);
        var array = [];
        var a = document.getElementsByClassName('positionId');
        for (var i = 0; i < a.length; i++) {
            if (a[i].checked == true) {
                array.push(a[i].value);
            }
        }
        if (array.length !== 0) {
            console.log("add to pipeline");
            console.log(array);
            $.ajax({
                url: "{{ url('add-candidate-to-multiple-pipeline') }}",
                type: "POST",
                data: {
                    _token :"{{ csrf_token() }}",
                    positionIds: array,
                    candidateId: id
                },
                success: function (response) {
                    console.log(response);
                    location.reload(true);
                        // Swal.fire(
                        // 'Candidate Added to Pipeline',
                        // 'Successfully',
                        // 'success'
                        // );

                },
                error: function (error) {
                    console.log(error);
                    // Swal.fire(
                    //     'Faild to Add ',
                    //     'Error',
                    //     'error'
                    // );
                }
            })
        } else {
            console.log("retry");
        }
    }

    // searching function form action
    var form = document.getElementById('searchForm');
    var btn = document.querySelector('#search');
    btn.addEventListener('click', function(event) {
            event.preventDefault();
            var currentURL = window.location.href;
            //form.action = currentURL;
            <!-- console.log(currentURL); -->
            var data = {};
            for (var i = 0; i < form.length; i++) {
                if (form[i].type !== 'submit') {
                    data[form[i].name] = form[i].value;
                }
            }
            var baseUrl = currentURL.split('/').slice(0, -1).join('/');
            var newURL = baseUrl + '/' + Object.keys(data).map(key => key + '=' + encodeURIComponent(data[key])).join('&');
            console.log(newURL);
          $.ajax({
            url:newURL,
            type:"GET",
            success:function(response){
                console.log(response);
                $('#applied_candidate').empty();
                $("#applied_candidate").html(response);
            },
            error:function(error){
                console.log(error);
            }
           });
        });

        function showHistory(id){
            $.ajax({
                url:"{{ url('get-candidate-history')  }}",
                type:"POST",
                data:{
                    _token :"{{ csrf_token() }}",
                    candidateId:id
                },
                success:function(response){
                    console.log(response);
                    if (response) {
                        $('.history').html("");
                        $('.history').html(response);
                    } else {
                        $('.grid').html(`<div align="center">
                        <lottie-player src="https://assets2.lottiefiles.com/packages/lf20_NlLnID.json"
                            background="transparent" speed="1" style="width: 300px; height: 300px;"
                            autoplay></lottie-player>
                        </div>`);
                    }
                },
                error:function(error){
                    console.log(error);
                }
            })
        }

    </script>
@endsection 