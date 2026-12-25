@extends('master.master')
@section('title', 'Daily Lineup')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Poppins:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    <style>
        .dl {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #25c242;
            --op-amber: #F6A609;
            --op-red: #ef4444;
            --dl-card: #ffffff;
            --pr-parent: white;
            --dl-card-2: #F7F7FF;
            --dl-text: #343958;
            --dl-body: #2e374a;
            --dl-border: #E8E8FA;
            --dl-shadow: 0 12px 30px -22px rgba(8, 58, 94, .35);
            --dl-shadow-lg: 0 24px 48px -24px rgba(8, 58, 94, .45);
            --dl-reportHead: #ffff;
            padding-top: 1.5rem;
            color: var(--dl-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
        }
        html[data-theme="dark"] .dl {
            --op-primary: #ffff;
            --dl-card: #151A24;
            --dl-card-2: #1b2230;
            --op-teal: #9aeede;
            --pr-parent: #2f3037;
            --op-red: #ff8a8a;
            --dl-text: #e8edf7;
            --dl-body: #ffff;
            --dl-reportHead: #2a2e40;
            --dl-border: #262c3c;
            --dl-shadow: 0 14px 36px -22px rgba(0, 0, 0, .6);
            --dl-shadow-lg: 0 24px 50px -22px rgba(0, 0, 0, .7);
            background: radial-gradient(circle at 1px 1px, rgba(99, 102, 241, .07) 1px, transparent 0) 0 0 / 26px 26px, #0c0f17;
        }
        .dl, .dl * { box-sizing: border-box; font-family: "Poppins", sans-serif; }
        .dl h1, .dl h2, .dl h3, .dl h4, .dl h5, { font-family: "Space Grotesk", sans-serif !important; color: var(--dl-text); margin: 0; }

        @keyframes dlFade { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .dl-anim { opacity: 0; animation: dlFade .5s cubic-bezier(.2,.7,.3,1) forwards; }

        /* ---------- hero ---------- */
        .dl-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            padding: 24px 28px; margin-bottom: 22px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
            background:
                radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 24px 48px -28px rgba(63, 62, 237, .8);
        }
        html[data-theme="dark"] .dl-hero { box-shadow: none; }
        .dl-hero::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.09) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .6;
        }
        .dl-hero-l { position: relative; z-index: 2; display: flex; align-items: center; gap: 16px; }
        .dl-hero-ic {
            width: 52px; height: 52px; border-radius: 15px; flex-shrink: 0;
            background: rgba(255,255,255,.16); border: 1.5px solid rgba(255,255,255,.35);
            display: flex; align-items: center; justify-content: center; font-size: 21px; color: #fff;
        }
        .dl-hero h4 { color: #fff; font-size: 21px; margin: 0 0 3px; }
        .dl-hero p { color: rgba(255,255,255,.85); margin: 0; font-size: 13px; }

        /* ---------- filter card ---------- */
        .dl-filter {
            background: var(--dl-card); border: 1px solid var(--dl-border); border-radius: 18px;
            box-shadow: var(--dl-shadow); padding: 22px 24px; margin-bottom: 22px;
        }
        .dl-filter-grid { display: grid; grid-template-columns: 1.4fr 1fr 1fr auto auto; gap: 14px; align-items: center; }
        .dl-field label {
            color: var(--dl-body); font-size: 11.5px; font-weight: 500; text-transform: uppercase;
            letter-spacing: .4px; margin-bottom: 7px; display: block;
        }
        .dl-field .form-control {
            height: 44px; border-radius: 11px; border: 1px solid var(--dl-border) !important;
            background: var(--dl-card-2) !important; color: var(--dl-text) !important; font-size: 13.5px;
        }
        .dl-field .form-control:focus { border-color: var(--op-primary) !important; box-shadow: 0 0 0 3px rgba(63,62,237,.15) !important; }
        .dl-btn {
            height: 44px; padding: 0 22px; border: none; border-radius: 11px; color: #fff;
            font-weight: 500; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 12px 20px -10px rgba(63,62,237,.7); transition: .25s; cursor: pointer; white-space: nowrap;
        }
        .dl-btn:hover { transform: translateY(-2px); color: #fff; }
        .dl-btn-search { background: linear-gradient(135deg, #0284c7, #38bdf8); box-shadow: 0 12px 20px -10px rgba(2,132,199,.7); }
        .dl-btn-search:hover { box-shadow: 0 16px 26px -10px rgba(2,132,199,.8); }
        .dl-btn-export { background: linear-gradient(135deg, #3F3EED, #3F3EED, #6b6bff, #6b6bff); }
        .dl-btn-export:hover { box-shadow: 0 16px 26px -10px rgba(63,62,237,.8); }
        @media (max-width: 992px) { .dl-filter-grid { grid-template-columns: 1fr 1fr; } }

        /* ---------- table panel ---------- */
        .dl-panel { background: var(--dl-card); border: 1px solid var(--dl-border); border-radius: 18px; overflow: hidden; box-shadow: var(--dl-shadow); }
        .dl-panel-hd {
            padding: 14px 22px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
            background: linear-gradient(90deg, var(--dl-card-2), var(--dl-card));
            border-bottom: 1px solid var(--dl-border);
        }
        .dl-panel-hd h5 { font-size: 14.5px; display: flex; align-items: center; gap: 8px; }
        .dl-panel-hd h5 i { color: var(--op-primary); }
        .dl-legend { display: flex; gap: 16px; flex-wrap: wrap; }
        .dl-legend span { font-size: 12.5px; color: var(--dl-body); display: inline-flex; align-items: center; gap: 6px; font-weight: 500; }
        .dl-legend i { width: 9px; height: 9px; border-radius: 3px; display: inline-block; }

        #daily_lineup_table { max-height: 480px; overflow: auto; }

        /* Sticky/table styling applied to the ajax-loaded partial too */
        .dl-lineup-table { width: 100%; border-collapse: collapse; min-width: 900px; margin: 0 !important; }
        .dl-lineup-table thead th {
       color: var(--dl-reportHead);
    position: sticky;
    top: 0;
    z-index: 5;
    background: var(--op-primary) !important;
    font-size: 12.5px !important;
    font-weight: 500;
    letter-spacing: .3px;
    padding: 13px 12px !important;
    text-align: center;
    min-width: 128px;
    border: none !important;
    font-family: "Space Grotesk", sans-serif !important;
        }
        .dl-lineup-table tbody td {
            text-align: center; vertical-align: middle; padding: 12px 10px !important;
            font-size: 13px !important; color: var(--dl-text) !important; font-weight: 500 !important;
            border: 1px solid var(--dl-border) !important;
        }
        .dl-lineup-table tbody tr { transition: background .15s; }
        .dl-lineup-table tbody tr:nth-child(even) { background: var(--dl-card-2); }
        .dl-lineup-table tbody tr:hover { background: rgba(63,62,237,.06); }

        .dl-name { font-weight: 600; font-size: 14px; color: var(--dl-text); font-family: "Space Grotesk", sans-serif !important; }
        .dl-show-data {
            font-size: 10.5px; color: var(--op-primary); cursor: pointer; font-weight: 600;
            display: inline-flex; align-items: center; gap: 4px; margin-top: 4px;
        }
        .dl-show-data:hover { text-decoration: underline; }

        .dl-metric-cell { display: flex; flex-direction: column; align-items: center; gap: 5px; }
        .dl-badge {
            display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 20px;
            font-family: 'JetBrains Mono', monospace; font-size: 11.5px; font-weight: 700; min-width: 40px; justify-content: center;
            text-decoration: none; transition: .2s;
        }
        .dl-badge.count { background: rgba(108,131,255,.16); color: var(--op-primary); }
        .dl-badge.rejected { background: rgba(239,68,68,.12); color: var(--op-red); }
        .dl-badge:hover { transform: scale(1.06); filter: brightness(1.05); }
        .dl-detail-divider { border: none; border-top: 1px dashed var(--dl-border); margin: 3px 0; width: 60%; }

        .dl-total-cell { font-weight: 700; color: var(--dl-text); font-family: 'JetBrains Mono', monospace; font-size: 13.5px; }

        .dl-loading { display: none; align-items: center; gap: 8px; font-size: 12.5px; color: var(--op-primary); font-weight: 600; }
        .dl-loading.show { display: inline-flex; }
        .dl-loading i { animation: dlSpin .8s linear infinite; }
        @keyframes dlSpin { to { transform: rotate(360deg); } }

        /* ---------- loader overlay (kept id="loader-container") ---------- */
        #loader-container {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background-color: rgba(8, 12, 22, .55); z-index: 9999;
            display: flex; justify-content: center; align-items: center; backdrop-filter: blur(8px);
        }
        .three-bounce { margin: 0; width: 100%; height: 100%; text-align: center; }
        .three-bounce .sk-child {
            position: relative; top: 50%; transform: translateY(-50%);
            width: 20px; height: 20px; background-color: var(--op-primary, #3F3EED);
            border-radius: 100%; display: inline-block; margin: 0 4px;
            animation: sk-three-bounce 1.4s ease-in-out 0s infinite both;
        }
        .three-bounce .sk-bounce1 { animation-delay: -0.32s; }
        .three-bounce .sk-bounce2 { animation-delay: -0.16s; }
        @keyframes sk-three-bounce {
            0%, 80%, 100% { transform: scale(0); } 40% { transform: scale(1); }
        }

        /* ---------- modals (cd- style header / cross) ---------- */
        .dl-modal-overlay { background: rgba(8, 12, 22, .55); }
        .modal.right .modal-dialog { position: fixed; margin: auto; width: 660px; max-width: 92vw; height: 100%; right: 0; transform: translate3d(0,0,0); }
        .modal.right .modal-content { height: 100%; overflow-y: auto; border-radius: 0; border: none; }
        .modal.right.fade .modal-dialog { right: -320px; transition: opacity .3s linear, right .3s ease-out; }
        .modal.right.fade.in .modal-dialog, .modal.right.fade.show .modal-dialog { right: 0; }

        .dl-cd-header {
            position: sticky; top: 0; z-index: 20; overflow: hidden;
            display: flex; align-items: center; justify-content: space-between; gap: 14px;
            padding: 20px 24px; flex-wrap: wrap;
            background: radial-gradient(120% 160% at 0% 0%, #5b5bff 0%, transparent 45%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 100%);
        }
        .dl-cd-header::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .5; mix-blend-mode: overlay; pointer-events: none;
        }
        .dl-cd-header-top { position: relative; z-index: 2; display: flex; align-items: flex-start; justify-content: space-between; width: 100%; gap: 14px; }
        .dl-cd-header h5 { color: #fff !important; margin: 0 0 2px; font-size: 17px; }
        .dl-cd-header p { color: rgba(255,255,255,.82); margin: 0; font-size: 12px; }
        .dl-cd-close {
            width: 40px; height: 40px; border-radius: 12px; flex-shrink: 0;
            border: 1px solid rgba(255,255,255,.4); background: rgba(255,255,255,.16);
            color: #fff; cursor: pointer; display: grid; place-items: center; transition: .3s; backdrop-filter: blur(8px); font-size: 16px;
        }
        .dl-cd-close:hover { background: #ef4444; border-color: #ef4444; transform: rotate(90deg); }
        .dl-search-row { position: relative; z-index: 2; width: 100%; margin-top: 14px; }
        .dl-search-row input {
            width: 100%; border: 1px solid rgba(255,255,255,.4); background: rgba(255,255,255,.14); color: #fff; border-radius: 10px;
            height: 42px; padding: 0 14px; font-size: 13.5px; backdrop-filter: blur(8px);
        }
        .dl-search-row input::placeholder { color: rgba(255,255,255,.75); }
        .dl-search-row input:focus { outline: none; background: rgba(255,255,255,.22); }
        .dl-hint { position: relative; z-index: 2; margin-top: 8px; font-size: 11.5px; color: rgba(255,255,255,.78); display: flex; align-items: center; gap: 6px; }

        .dl-cd-body { padding: 22px 24px; background: var(--dl-card); }
        .dl-fab {
            position: fixed; bottom: 26px; right: 26px; z-index: 30; cursor: pointer;
            width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #33B89F, #3fd6b9); color: #fff; font-size: 24px;
            box-shadow: 0 16px 30px -12px rgba(51,184,159,.75); transition: .25s;
        }
        .dl-fab:hover { transform: translateY(-3px) scale(1.04); }

        /* small modals */
        .dl-simple-modal .modal-content { background: var(--dl-card); border-radius: 16px; border: 1px solid var(--dl-border); overflow: hidden; }
        .dl-simple-modal .dl-cd-header { padding: 16px 20px; }
        .dl-simple-modal .modal-body { background: var(--dl-card); color: var(--dl-text); padding: 20px; }
        .dl-simple-modal .modal-footer { background: var(--dl-card); border-top: 1px solid var(--dl-border); padding: 14px 20px; }

.parentClass{
color:var(--pr-parent);
font-weight: 500;
font-size: 14px;
}

.dl-lineup-table > thead > tr:nth-child(01){
        min-width: 184px;
}
.dl-panel-hd h5{
color:#000;
}
  html[data-theme="dark"] .dl-panel-hd h5{
color:white;
}
    </style>

    <div id="loader-container" style="display:none;">
        <div class="three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>

    <div class="content-body dl">
        <div class="container-fluid">

            {{-- ===================== HERO ===================== --}}
            <div class="dl-hero dl-anim" style="animation-delay:.02s">
                <div class="dl-hero-l">
                    <div class="dl-hero-ic"><i class="fa-solid fa-list-check"></i></div>
                    <div>
                        <h4>Daily Lineup Report</h4>
                        <p>Track candidate count &amp; rejections per day, per team member.</p>
                    </div>
                </div>
            </div>

            {{-- ===================== FILTER ===================== --}}
            <div class="dl-filter dl-anim" style="animation-delay:.06s">
                <div class="dl-filter-grid">
                    <div class="dl-field">
                        <label>Select Parent</label>
                        <select name="parent_id" id="parent_id" class="form-control">
                            <option value="">Select</option>
                            @foreach($allParents as $role => $users)
                                @if(count($users))
                                    <optgroup label="{{ $role }}">
                                        @foreach($users as $id => $user)
                                            <option value="{{ $id }}">{{ $user }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    {{-- <div class="dl-field">
                        <label>Select Team</label>
                        <select name="team[]" id="team" class="form-control" multiple></select>
                    </div> --}}
                    <div class="dl-field">
                        <label>From Date</label>
                        <input type="date" name="startDate" id="startDate" class="form-control" value="{{ $pastDate }}">
                    </div>
                    <div class="dl-field">
                        <label>To Date</label>
                        <input type="date" name="endDate" id="endDate" class="form-control" value="{{ $currentDate }}">
                    </div>
                    <div class="dl-field">
                        <button class="dl-btn dl-btn-search" onclick="getReport()" id="dlSearchBtn">
                            <i class="fa-solid fa-magnifying-glass" id="dlSearchIcon"></i> Search
                        </button>
                    </div>
                    {{--
                    <div class="dl-field">
                        <button class="dl-btn dl-btn-export" onclick="exportLineup()">
                            <i class="fa-solid fa-file-export"></i> Export Lineup Data
                        </button>
                    </div>
                    --}}
                    <div class="dl-field">
                        <button class="dl-btn dl-btn-export" onclick="exportLineupCount()">
                            <i class="fa-solid fa-file-arrow-down"></i> Export Count
                        </button>
                    </div>
                </div>
            </div>

            {{-- ===================== TABLE ===================== --}}
            <div class="dl-panel dl-anim" style="animation-delay:.1s">
                <div class="dl-panel-hd">
                    <h5><i class="fa-solid fa-table"></i> Daily Lineup Breakdown</h5>
                    <div style="display:flex; align-items:center; gap:16px;">
                        <span class="dl-loading" id="dlLoading"><i class="fa-solid fa-spinner"></i> Loading...</span>
                        <div class="dl-legend">
                            <span><i style="background:#3F3EED"></i> Count</span>
                            <span><i style="background:#ef4444"></i> Rejected</span>
                        </div>
                    </div>
                </div>
                <div class="table-responsive" id="daily_lineup_table">
                    @include('master.404')
                </div>
            </div>

        </div>
    </div>

    {{-- position search / right modal --}}
    <div class="modal right fade dl-modal-overlay" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="dl-cd-header">
                    <div class="dl-cd-header-top">
                        <div>
                            <h5>Search Position</h5>
                            <p>Find position by name, client or number of positions</p>
                        </div>
                        <button type="button" class="dl-cd-close" data-bs-dismiss="modal" data-dismiss="modal" title="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="dl-search-row">
                        <input type="text" id="searchQuery" placeholder="Search Position By Name, Client Name or Number Of Position" onkeyup="getC()">
                    </div>
                    <div class="dl-hint">
                        <i class="fa-solid fa-circle-info"></i>
                        Checked Position will see you after clicking the button
                    </div>
                </div>
                <div class="modal-body dl-cd-body">
                    <div class="custom-tab-1">
                        <div class="tab-content">
                            <div id="details-tab" class="tab-pane fade active show" role="tabpanel">
                                <div id="can_search_sec">
                                    <ul class="grid" style="list-style:none;padding-left:0;margin-bottom:0;"></ul>
                                    <div class="dl-fab" title="Confirm">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- resume preview modal --}}
    <div class="modal fade dl-simple-modal" id="exampleModalLong">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="dl-cd-header">
                    <div class="dl-cd-header-top">
                        <div><h5>Resume Preview</h5></div>
                        <button type="button" class="dl-cd-close" data-bs-dismiss="modal" data-dismiss="modal" title="Close">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <iframe id="pdfViewer" width="100%" height="500px" frameborder="0" style="border-radius:10px;border:1px solid var(--dl-border);"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="dl-btn" style="background:var(--dl-card-2);color:var(--dl-text);border:1px solid var(--dl-border);" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- resume unavailable modal --}}
    <div class="modal fade dl-simple-modal" id="unavalible">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body" style="text-align:center; padding:34px 20px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size:34px;color:#ef4444;margin-bottom:12px;display:block;"></i>
                    <h6 style="color:#ef4444;margin:0;">Resume Not Available</h6>
                    <button type="button" class="dl-cd-close" style="position:absolute;top:14px;right:14px;background:var(--dl-card-2);color:var(--dl-text);border:1px solid var(--dl-border);" data-bs-dismiss="modal" title="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>

        function getReport(){
            document.querySelector('#loader-container').style.display="block";
            $('#dlSearchIcon').addClass('fa-spin');
            $('#dlLoading').addClass('show');
            $.ajax({
                type: 'POST',
                url: "{{ url('reports/daily-lineup-report') }}",
                data:{
                    _token :"{{ csrf_token() }}",
                    parent_id : $("#parent_id").val(),
                    start_date: $("#startDate").val(),
                    end_date: $("#endDate").val()
                },
                success: function(response){
                    document.querySelector('#loader-container').style.display="none";
                    console.log(response);
                    $('#daily_lineup_table').empty();
                    $("#daily_lineup_table").html(response);
                },
                complete: function() {
                    $('#dlSearchIcon').removeClass('fa-spin');
                    $('#dlLoading').removeClass('show');
                }
            })
        }

        function exportLineup() {
            document.querySelector('#loader-container').style.display="block";
            $.ajax({
                type: "POST",
                url: "{{ url('reports/export-lineup-report') }}",
                xhrFields: { responseType: 'blob' },
                data: {
                    _token: "{{ csrf_token() }}",
                    start_date: $("#startDate").val(),
                    end_date: $("#endDate").val(),
                    parent_id: $("#parent_id").val(),
                },
                success: function (data) {
                    document.querySelector('#loader-container').style.display="none";
                    let a = document.createElement("a");
                    a.href = window.URL.createObjectURL(new Blob([data]));
                    a.download = "candidate_lineup_report.xlsx";
                    a.click();
                }
            });
        }

        function exportLineupCount() {
            document.querySelector('#loader-container').style.display="block";
            $.ajax({
                type: "POST",
                url: "{{ url('reports/export-lineup-count') }}",
                xhrFields: { responseType: 'blob' },
                data: {
                    _token: "{{ csrf_token() }}",
                    start_date: $("#startDate").val(),
                    end_date: $("#endDate").val(),
                    parent_id: $("#parent_id").val(),
                },
                success: function (data) {
                    document.querySelector('#loader-container').style.display="none";
                    let a = document.createElement("a");
                    a.href = window.URL.createObjectURL(new Blob([data]));
                    a.download = "candidate_lineup_count.xlsx";
                    a.click();
                }
            });
        }

        function verifyByManager(e,element) {
            console.log(e);
            console.log(element);
            $(element).removeClass('fa fa-times-circle text-danger');
            $(element).addClass('fas fa-check-circle text-success');
            $.ajax({
                type: 'POST',
                url: "{{ url('reports/verify-by-manager') }}",
                data:{
                    _token :"{{ csrf_token() }}",
                    pipeline_id : e,
                },
                success: function(response){
                    console.log(response);
                },
                error: function(error){
                    console.log(error);
                }
            });
        }
        $('#rep').tooltip();
    </script>

@endsection