@extends('master.master')
@section('title', 'Month Wise Report')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Poppins:wght@400;500;600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    <style>
        .mw {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #25c242;
            --op-amber: #F6A609;
            --mw-card: #ffffff;
            --mw-card-2: #F7F7FF;
            --mw-text: #343958;
            --mw-body: #2e374a;
            --mw-border: #E8E8FA;
            --mw-shadow: 0 12px 30px -22px rgba(8, 58, 94, .35);
            --mw-shadow-lg: 0 24px 48px -24px rgba(8, 58, 94, .45);
            --re-reportHead: #ffff;
            padding-top: 1.5rem;
            color: var(--mw-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
            }
            html[data-theme="dark"] .mw {
                --op-primary: #ffff;
                --mw-card: #151A24;
                --mw-card-2: #1b2230;
                --op-teal: #9aeede;
                --mw-text: #e8edf7;
                --mw-body: #ffff;
                --re-reportHead: #2a2e40;
            --mw-border: #262c3c;
            --mw-shadow: 0 14px 36px -22px rgba(0, 0, 0, .6);
            --mw-shadow-lg: 0 24px 50px -22px rgba(0, 0, 0, .7);
            background: radial-gradient(circle at 1px 1px, rgba(99, 102, 241, .07) 1px, transparent 0) 0 0 / 26px 26px, #0c0f17;
        }
        .mw, .mw * { box-sizing: border-box; font-family: "Poppins", sans-serif; }
        .mw h1, .mw h2, .mw h3, .mw h4, .mw h5, .mw h6 { font-family: "Space Grotesk", sans-serif !important; color: var(--mw-text); margin: 0; }

        @keyframes mwFade { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .mw-anim { opacity: 0; animation: mwFade .5s cubic-bezier(.2,.7,.3,1) forwards; }

        /* ---------- hero ---------- */
        .mw-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            padding: 24px 28px; margin-bottom: 22px;
            display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
            background:
                radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 24px 48px -28px rgba(63, 62, 237, .8);
        }
        html[data-theme="dark"] .mw-hero { box-shadow: none; }
        .mw-hero::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.09) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .6;
        }
        .mw-hero-ic {
            position: relative; z-index: 2;
            width: 52px; height: 52px; border-radius: 15px; flex-shrink: 0;
            background: rgba(255,255,255,.16); border: 1.5px solid rgba(255,255,255,.35);
            display: flex; align-items: center; justify-content: center; font-size: 21px; color: #fff;
        }
        .mw-hero h4 { position: relative; z-index: 2; color: #fff; font-size: 21px; margin: 0 0 3px; }
        .mw-hero p { position: relative; z-index: 2; color: rgba(255,255,255,.85); margin: 0; font-size: 13px; }

        /* ---------- filter card ---------- */
        .mw-filter {
            background: var(--mw-card); border: 1px solid var(--mw-border); border-radius: 18px;
            box-shadow: var(--mw-shadow); padding: 22px 24px; margin-bottom: 22px;
        }
        .mw-filter-grid { display: grid; grid-template-columns: 2fr 1fr auto; gap: 16px; align-items: center; }
        .mw-field label {
           color: var(--mw-body);
font-size: 11.5px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: .4px;
    margin-bottom: 7px;
    display: block;

        }
        .mw-field .form-control {
            height: 44px; border-radius: 11px; border: 1px solid var(--mw-border) !important;
            background: var(--mw-card-2) !important; color: var(--mw-text) !important; font-size: 13.5px;
        }
        .mw-field .form-control:focus { border-color: var(--op-primary) !important; box-shadow: 0 0 0 3px rgba(63,62,237,.15) !important; }
        .mw-get-btn {
            height: 44px; padding: 0 26px; border: none; border-radius: 11px; color: #fff;
            font-weight: 600; font-size: 13.5px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
         background: linear-gradient(135deg, #3F3EED, #6b6bff);
            box-shadow: 0 12px 20px -10px rgba(63,62,237,.7); transition: .25s; cursor: pointer; white-space: nowrap;
        }
        .mw-get-btn:hover { transform: translateY(-2px); box-shadow: 0 16px 26px -10px rgba(63,62,237,.8); color: #fff; }
        @media (max-width: 768px) { .mw-filter-grid { grid-template-columns: 1fr; } }

        /* ---------- table panel ---------- */
        .mw-panel { background: var(--mw-card); border: 1px solid var(--mw-border); border-radius: 18px; overflow: hidden; box-shadow: var(--mw-shadow); }
        .mw-panel-hd {
            padding: 14px 22px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
            background: linear-gradient(90deg, var(--mw-card-2), var(--mw-card));
            border-bottom: 1px solid var(--mw-border);
        }
        .mw-panel-hd h5 { font-size: 14.5px; display: flex; align-items: center; gap: 8px; }
        .mw-panel-hd h5 i { color: var(--op-primary); }
        .mw-legend { display: flex; gap: 16px; flex-wrap: wrap; }
        .mw-legend span { font-size: 12.5px;
    color: var(--mw-body);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 500; }
        .mw-legend i { width: 9px; height: 9px; border-radius: 3px; display: inline-block; }

        .mw-table-scroll { max-height: 480px; overflow: auto; }
        #month_wise_report_table { width: 100%; border-collapse: collapse; min-width: 900px; margin: 0 !important; }
        #month_wise_report_table thead th {
color: var(--re-reportHead);
position: sticky;
    top: 0;
    z-index: 5;
    background: var(--op-primary) !important;
    font-size: 12.5px !important;
    font-weight: 500;
    letter-spacing: .3px;
    padding: 13px 12px !important;
    text-align: center;
    border: none !important;
    font-family: "Space Grotesk", sans-serif !important;


        }
        #month_wise_report_table thead th strong { font-weight: 700; }
        #month_wise_report_table tbody td {
            text-align: center; vertical-align: middle; padding: 12px 10px !important;
            font-size: 13px !important; color: var(--mw-text) !important; font-weight: 500 !important;
            border: 1px solid var(--mw-border) !important;
        }
        #month_wise_report_table tbody tr { transition: background .15s; }
        #month_wise_report_table tbody tr:nth-child(even) { background: var(--mw-card-2); }
        #month_wise_report_table tbody tr:hover { background: rgba(63,62,237,.06); }

        .mw-sno {
            width: 26px; height: 26px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center;
            font-family: 'JetBrains Mono', monospace; font-size: 10.5px; font-weight: 700;
            background: var(--mw-card-2); color: var(--mw-body); border: 1px solid var(--mw-border);
        }
        .mw-name { font-weight: 600; font-size: 14px; color: var(--mw-text); font-family: "Space Grotesk", sans-serif !important; }
        .mw-detail-lbl {
          display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    font-size: 11.7px;
    font-weight: 500;
    letter-spacing: .3px;
    padding: 4px 0;
        }
        .mw-detail-lbl.approach { color: var(--op-primary); }
        .mw-detail-lbl.achieved { color: var(--op-teal); }
        .mw-detail-divider { border: none; border-top: 1px dashed var(--mw-border); margin: 3px 0; }

        .mw-metric-cell { display: flex; flex-direction: column; align-items: center; gap: 5px; }
        .mw-badge {
            display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 20px;
            font-family: 'JetBrains Mono', monospace; font-size: 11.5px; font-weight: 700; min-width: 46px; justify-content: center;
        }
        .mw-badge.approach { background: rgba(108, 131, 255, .16); color: var(--op-primary); }
        .mw-badge.achieved { background: rgb(51 184 159 / 7%); color: var(--op-teal); }
        html[data-theme="dark"] .mw-badge.approach { background: rgba(108,131,255,.16); color: #93a1ff; }
        html[data-theme="dark"] .mw-badge.achieved { background: rgba(51,184,159,.16); color: #4fd8be; }

        #month_wise_report_table tfoot td {
            background: linear-gradient(90deg, var(--mw-card-2), var(--mw-card)) !important;
            border-top: 2px solid var(--op-primary) !important;
            font-weight: 700 !important;
            padding: 14px 10px !important;
        }
        #month_wise_report_table tfoot .mw-total-label {
            color: var(--mw-text); font-family: "Space Grotesk", sans-serif !important; font-size: 14px;
            display: flex; align-items: center; gap: 8px; justify-content: flex-start; padding-left: 6px;
        }
        #month_wise_report_table tfoot .mw-badge { font-size: 12.5px; }

        .mw-empty-state { padding: 60px 20px; text-align: center; color: var(--mw-body); }
        .mw-empty-state i { font-size: 34px; color: var(--op-primary); opacity: .4; display: block; margin-bottom: 12px; }

        .mw-loading { display: none; align-items: center; gap: 8px; font-size: 12.5px; color: var(--op-primary); font-weight: 600; }
        .mw-loading.show { display: inline-flex; }
        .mw-loading i { animation: mwSpin .8s linear infinite; }
        @keyframes mwSpin { to { transform: rotate(360deg); } }
    </style>

    <div class="content-body mw">
        <div class="container-fluid">

            {{-- ===================== HERO ===================== --}}
            <div class="mw-hero mw-anim" style="animation-delay:.02s">
                <div class="mw-hero-ic"><i class="fa-solid fa-calendar-check"></i></div>
                <div>
                    <h4>Month Wise Report</h4>
                    <p>Approach vs Achieved performance, broken down by month.</p>
                </div>
            </div>

            {{-- ===================== FILTER ===================== --}}
            <div class="mw-filter mw-anim" style="animation-delay:.06s">
                <div class="mw-filter-grid">
                    <div class="mw-field">
                        <label>Select Parent</label>
                        <select name="parent" id="parent" class="form-control">
                            <option value="">Select</option>
                            @foreach($allParents as $role => $users)
                                @if(count($users))
                                    <optgroup label="{{ $role }}">
                                        @foreach($users as $id => $user)
                                            <option value="{{ $id }}">{{ ($user) }}</option>
                                        @endforeach
                                    </optgroup>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mw-field">
                        <label>Select Year</label>
                        <select name="year" id="year" class="form-control">
                            @for($i = 2023; $i <= date('Y'); $i++)
                                <option value="{{ $i }}" {{ ($i == date('Y')) ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="mw-field">
                        <button class="mw-get-btn" onclick="getReport()" id="mwGetBtn">
                            <i class="fa-solid fa-arrows-rotate" id="mwBtnIcon"></i> Get Report
                        </button>
                    </div>
                </div>
            </div>

            {{-- ===================== TABLE ===================== --}}
            <div class="mw-panel mw-anim" style="animation-delay:.1s">
                <div class="mw-panel-hd">
                    <h5><i class="fa-solid fa-table"></i> Performance Breakdown</h5>
                    <div style="display:flex; align-items:center; gap:16px;">
                        <span class="mw-loading" id="mwLoading"><i class="fa-solid fa-spinner"></i> Loading...</span>
                        <div class="mw-legend">
                            <span><i style="background:#3F3EED"></i> Approach</span>
                            <span><i style="background:#33B89F"></i> Achieved</span>
                        </div>
                    </div>
                </div>
                <div class="table-responsive mw-table-scroll">
                    <table id="month_wise_report_table" role="grid">
                        <thead>
                            <tr role="row">
                                <th><strong>S. No</strong></th>
                                <th><strong>Name</strong></th>
                                <th><strong>Details</strong></th>
                                @foreach(monthsArray() as $month)
                                    <th><strong>{{ $month }}</strong></th>
                                @endforeach
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        function getReport(){
            if($("#parent").val() == '' || $("#year").val() == ''){
                return errorMsg('Please select Parent and Year');
            }
            const $btnIcon = $("#mwBtnIcon");
            const $loading = $("#mwLoading");
            $btnIcon.addClass('fa-spin');
            $loading.addClass('show');

            $.ajax({
                type: 'POST',
                url: "{{ url('reports/month-wise-report') }}",
                data:{
                    _token: "{{ csrf_token() }}",
                    parent: $("#parent").val(),
                   year: $("#year").val()
                },
                success: function(response){
                    $('#month_wise_report_table tbody').empty();
                    $('#month_wise_report_table tfoot').empty();
                    $("#month_wise_report_table").append(response);
                },
                complete: function() {
                    $btnIcon.removeClass('fa-spin');
                    $loading.removeClass('show');
                }
            })
        }
    </script>

@endsection