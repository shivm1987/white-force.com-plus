@extends('partner_master.master')
@section('content')
    <style>
        :root {
            --psr-bg: #f5f7fb;
            --psr-card: #ffffff;
            --psr-text: #0f172a;
            --psr-muted: #64748b;
            --psr-border: #e7eaf3;
        }

        html[data-theme="dark"] {
            --psr-bg: #0b1020;
            --psr-card: #131a2e;
            --psr-text: #e5e7eb;
            --psr-muted: #94a3b8;
            --psr-border: #222b45;
        }

        .psr-wrap {
            font-family: 'Poppins', sans-serif;
            color: var(--psr-text);
            padding: 60px 0px 0px 80px;
        }

        .psr-wrap h2,
        .psr-wrap h4,
        .psr-wrap h5 {
            font-family: 'Space Grotesk', sans-serif;
        }

        .psr-num {
            font-family: 'JetBrains Mono', monospace;
        }

        /* ---------- Hero ---------- */
        .psr-hero {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 28px 30px;
            color: #fff;
            margin-bottom: 22px;
            background: linear-gradient(135deg, #312e81 0%, #4f46e5 42%, #7c3aed 75%, #0d9488 135%);
            box-shadow: 0 18px 40px -18px rgba(79, 70, 229, .65);
        }

        .psr-hero:before,
        .psr-hero:after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .08);
        }

        .psr-hero:before {
            width: 300px;
            height: 300px;
            right: -90px;
            top: -140px;
        }

        .psr-hero:after {
            width: 190px;
            height: 190px;
            right: 170px;
            bottom: -120px;
        }

        .psr-hero-inner {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .psr-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .28);
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 11px;
            letter-spacing: .6px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .psr-badge i {
            margin-right: 6px;
        }

        .psr-hero h2 {
            font-weight: 700;
            font-size: 27px;
            margin: 0 0 6px;
            color: #fff;
        }

        .psr-hero p {
            margin: 0;
            opacity: .86;
            font-size: 13.5px;
            max-width: 560px;
        }

        .psr-hero-chip {
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .2);
            padding: 10px 16px;
            border-radius: 14px;
            font-size: 12px;
            margin-top: 14px;
        }

        .psr-hero-chip b {
            display: block;
            font-size: 15px;
            font-family: 'Space Grotesk', sans-serif;
        }

        /* ---------- Cards / Filter ---------- */
        .psr-card {
            background: var(--psr-card);
            border: 1px solid var(--psr-border);
            border-radius: 18px;
            box-shadow: 0 12px 30px -18px rgba(15, 23, 42, .22);
        }

        .psr-filter {
            padding: 18px 20px 6px;
            margin-bottom: 22px;
        }

        .psr-filter label {
            font-size: 11px;
            font-weight: 600;
            color: var(--psr-muted);
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 6px;
        }

        .psr-filter .form-control {
            border-radius: 12px;
            border: 1px solid var(--psr-border);
            background: var(--psr-bg);
            color: var(--psr-text);
            height: 42px;
            font-size: 13.5px;
            box-shadow: none;
        }

        .psr-filter .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, .15);
        }

        .psr-search {
            position: relative;
        }

        .psr-search i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--psr-muted);
        }

        .psr-search .form-control {
            padding-left: 38px;
        }

        .psr-btn {
            border: 0;
            border-radius: 12px;
            height: 42px;
            padding: 0 18px;
            font-weight: 600;
            font-size: 13px;
            transition: all .2s;
        }

        .psr-btn-primary {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: #fff;
            box-shadow: 0 8px 18px -8px rgba(79, 70, 229, .85);
        }

        .psr-btn-primary:hover {
            transform: translateY(-1px);
            color: #fff;
        }

        .psr-btn-light {
            background: var(--psr-bg);
            color: var(--psr-text);
            border: 1px solid var(--psr-border);
        }

        /* ---------- KPI tiles ---------- */
        .psr-kpis {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            grid-gap: 14px;
            margin-bottom: 22px;
        }

        @media (max-width:1199px) {
            .psr-kpis {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width:575px) {
            .psr-kpis {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .psr-kpi {
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            padding: 18px 16px 14px;
            background: var(--psr-card);
            border: 1px solid var(--psr-border);
            box-shadow: 0 10px 24px -16px rgba(15, 23, 42, .28);
            transition: transform .2s, box-shadow .2s;
        }

        .psr-kpi[data-status] {
            cursor: pointer;
        }

        .psr-kpi[data-status]:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 32px -18px var(--c);
        }

        .psr-kpi:before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 4px;
            background: var(--c);
        }

        .psr-kpi.is-selected {
            border-color: var(--c);
            box-shadow: 0 0 0 2px var(--cs), 0 18px 32px -18px var(--c);
        }

        .psr-kpi .ic {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--cs);
            color: var(--c);
            font-size: 16px;
            margin-bottom: 12px;
        }

        .psr-kpi .lbl {
            font-size: 11px;
            color: var(--psr-muted);
            text-transform: uppercase;
            letter-spacing: .6px;
            font-weight: 600;
        }

        .psr-kpi .val {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.15;
            margin-top: 2px;
        }

        .psr-kpi .bar {
            height: 5px;
            border-radius: 5px;
            background: var(--psr-bg);
            margin-top: 10px;
            overflow: hidden;
        }

        .psr-kpi .bar i {
            display: block;
            height: 100%;
            background: var(--c);
            border-radius: 5px;
        }

        .psr-kpi .pct {
            position: absolute;
            right: 14px;
            top: 18px;
            font-size: 11px;
            font-weight: 600;
            color: var(--c);
            background: var(--cs);
            padding: 2px 8px;
            border-radius: 20px;
        }

        /* ---------- Table ---------- */
        .psr-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            padding: 16px 20px;
            border-bottom: 1px solid var(--psr-border);
        }

        .psr-toolbar h5 {
            margin: 0;
            font-weight: 700;
            font-size: 17px;
        }

        .psr-toolbar small {
            color: var(--psr-muted);
        }

        .psr-bulk {
            display: none;
            align-items: center;
            background: linear-gradient(135deg, rgba(79, 70, 229, .10), rgba(124, 58, 237, .10));
            border: 1px solid rgba(99, 102, 241, .25);
            padding: 6px 6px 6px 14px;
            border-radius: 14px;
        }

        .psr-bulk.show {
            display: flex;
        }

        .psr-bulk .cnt {
            font-weight: 700;
            color: #4f46e5;
            margin-right: 10px;
            font-size: 13px;
        }

        .psr-bulk select {
            height: 36px;
            border-radius: 10px;
            border: 1px solid var(--psr-border);
            background: var(--psr-card);
            color: var(--psr-text);
            font-size: 13px;
            padding: 0 10px;
            margin-right: 6px;
        }

        .psr-bulk .psr-btn {
            height: 36px;
            padding: 0 14px;
        }

        .psr-table-wrap {
            overflow-x: auto;
            max-height: 640px;
        }

        .psr-table {
            width: 100%;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .psr-table thead th {
            background: var(--psr-bg);
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--psr-muted);
            font-weight: 700;
            padding: 12px 14px;
            border: 0;
            white-space: nowrap;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        .psr-table tbody td {
            padding: 13px 14px;
            border-top: 1px solid var(--psr-border);
            vertical-align: middle;
            font-size: 13.5px;
        }

        .psr-table tbody tr {
            transition: background .15s;
        }

        .psr-table tbody tr:hover {
            background: rgba(79, 70, 229, .045);
        }

        .psr-table tbody tr.is-checked {
            background: rgba(79, 70, 229, .07);
        }

        .psr-pos-title {
            font-weight: 600;
            color: var(--psr-text);
        }

        .psr-sub {
            font-size: 12px;
            color: var(--psr-muted);
        }

        .psr-id {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            background: var(--psr-bg);
            padding: 3px 8px;
            border-radius: 8px;
            color: var(--psr-muted);
        }

        .psr-avatar {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #0d9488);
            color: #fff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12.5px;
            margin-right: 8px;
            flex-shrink: 0;
        }

        .psr-user {
            display: flex;
            align-items: center;
        }

        .psr-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 11px;
            border-radius: 30px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .psr-pill:before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
            margin-right: 6px;
        }

        .psr-pill.active {
            background: rgba(13, 148, 136, .12);
            color: #0d9488;
        }

        .psr-pill.inactive {
            background: rgba(100, 116, 139, .15);
            color: #64748b;
        }

        .psr-pill.hold {
            background: rgba(245, 158, 11, .15);
            color: #d97706;
        }

        .psr-pill.close {
            background: rgba(225, 29, 72, .12);
            color: #e11d48;
        }

        /* ---------- Toggle switch ---------- */
        .psr-switch {
            position: relative;
            display: inline-block;
            width: 42px;
            height: 23px;
            margin: 0;
            vertical-align: middle;
        }

        .psr-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .psr-switch span {
            position: absolute;
            cursor: pointer;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
            background: #cbd5e1;
            border-radius: 30px;
            transition: .25s;
        }

        html[data-theme="dark"] .psr-switch span {
            background: #334155;
        }

        .psr-switch span:before {
            content: "";
            position: absolute;
            width: 17px;
            height: 17px;
            left: 3px;
            top: 3px;
            background: #fff;
            border-radius: 50%;
            transition: .25s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .25);
        }

        .psr-switch input:checked+span {
            background: var(--c);
            box-shadow: 0 4px 12px -4px var(--c);
        }

        .psr-switch input:checked+span:before {
            transform: translateX(19px);
        }

        .psr-switch input:disabled+span {
            opacity: .55;
            cursor: wait;
        }

        /* ---------- Footer / states ---------- */
        .psr-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            padding: 14px 20px;
            border-top: 1px solid var(--psr-border);
        }

        .psr-foot .pagination {
            margin: 0;
        }

        .psr-foot .page-link {
            border-radius: 10px !important;
            margin: 0 3px;
            border: 1px solid var(--psr-border);
            color: #4f46e5;
            background: var(--psr-card);
        }

        .psr-foot .page-item.active .page-link {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-color: transparent;
            color: #fff;
        }

        .psr-empty {
            text-align: center;
            padding: 60px 20px;
            color: var(--psr-muted);
        }

        .psr-empty i {
            font-size: 42px;
            color: #c7d2fe;
            margin-bottom: 12px;
            display: block;
        }

        #psr_result {
            position: relative;
            min-height: 200px;
        }

        #psr_result.psr-loading:after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
            background: rgba(255, 255, 255, .55);
            border-radius: 18px;
            z-index: 5;
        }

        html[data-theme="dark"] #psr_result.psr-loading:after {
            background: rgba(11, 16, 32, .55);
        }

        #psr_result.psr-loading:before {
            content: "";
            position: absolute;
            left: 50%;
            top: 140px;
            width: 38px;
            height: 38px;
            margin-left: -19px;
            border-radius: 50%;
            border: 4px solid #c7d2fe;
            border-top-color: #4f46e5;
            animation: psrSpin .8s linear infinite;
            z-index: 6;
        }

        @keyframes psrSpin {
            to {
                transform: rotate(360deg);
            }
        }

        /* ---------- Toast ---------- */
        .psr-toast {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 9999;
            min-width: 260px;
            padding: 13px 18px;
            border-radius: 14px;
            color: #fff;
            font-size: 13.5px;
            font-weight: 500;
            box-shadow: 0 14px 30px -12px rgba(0, 0, 0, .4);
            transform: translateY(20px);
            opacity: 0;
            transition: all .3s;
        }

        .psr-toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .psr-toast.success {
            background: linear-gradient(135deg, #0d9488, #14b8a6);
        }

        .psr-toast.error {
            background: linear-gradient(135deg, #e11d48, #f43f5e);
        }
    </style>

    <div class="psr-wrap container-fluid">

        {{-- ================= HERO ================= --}}
        <div class="psr-hero">
            <div class="psr-hero-inner">
                <div>
                    <span class="psr-badge"><i class="fa fa-tasks"></i> Partner Reports</span>
                    <h2>Position Status Manager</h2>
                    <p>Track active, inactive, on-hold and closed positions for you and your team, and update their status
                        instantly.</p>
                </div>
                <div class="psr-hero-chip">
                    Logged in as
                    <b>{{ $auth->name }}</b>
                    <span class="psr-num">{{ $teamMembers->count() }}</span> team member(s)
                </div>
            </div>
        </div>

        {{-- ================= FILTERS ================= --}}
        <div class="psr-card psr-filter">
            <input type="hidden" id="psr_parent_id" value="{{ $auth->id }}">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-3">
                    <label>Member</label>
                    <select id="psr_child_id" class="form-control">
                        <option value="">Me + My Team (All)</option>
                        <option value="{{ $auth->id }}">Only Me</option>
                        @if ($teamMembers->count())
                            <optgroup label="Team Members">
                                @foreach ($teamMembers as $m)
                                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                </div>
                <div class="col-lg-2 col-md-6 mb-3">
                    <label>Status</label>
                    <select id="psr_status" class="form-control">
                        <option value="all">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="hold">On Hold</option>
                        <option value="close">Closed</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-6 mb-3">
                    <label>From</label>
                    <input type="date" id="psr_start" class="form-control">
                </div>
                <div class="col-lg-2 col-md-6 mb-3">
                    <label>To</label>
                    <input type="date" id="psr_end" class="form-control">
                </div>
                <div class="col-lg-3 col-md-12 mb-3">
                    <label>Search</label>
                    <div class="psr-search">
                        <input type="text" id="psr_search" class="form-control" placeholder="Position name or ID">
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end mb-3">
                <button type="button" id="psr_reset" class="psr-btn psr-btn-light mr-2"><i class="fa fa-undo"></i>
                    Reset</button>
                <button type="button" id="psr_apply" class="psr-btn psr-btn-primary"><i class="fa fa-filter"></i> Apply
                    Filters</button>
            </div>
        </div>

        {{-- ================= AJAX RESULT (KPIs + table) ================= --}}
        <div id="psr_result"></div>
    </div>

    <div id="psr_toast" class="psr-toast"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            (function($) {
                var PSR = {
                    dataUrl: "{{ route('position_status_report.data') }}",
                    updateUrl: "{{ route('position_status_report.update') }}",
                    token: "{{ csrf_token() }}",
                    page: 1,
                    timer: null
                };

                function params() {
                    return {
                        parent_id: $('#psr_parent_id').val(),
                        child_id: $('#psr_child_id').val(),
                        position_status: $('#psr_status').val(),
                        start_date: $('#psr_start').val(),
                        end_date: $('#psr_end').val(),
                        search: $.trim($('#psr_search').val()),
                        page: PSR.page
                    };
                }

                function errMsg(xhr) {
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var first = Object.keys(xhr.responseJSON.errors)[0];
                        return xhr.responseJSON.errors[first][0];
                    }
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        return xhr.responseJSON.message;
                    }
                    return 'Something went wrong. Please try again.';
                }

                function toast(msg, type) {
                    var $t = $('#psr_toast');
                    $t.removeClass('success error show').addClass(type).text(msg);
                    setTimeout(function() {
                        $t.addClass('show');
                    }, 10);
                    clearTimeout($t.data('t'));
                    $t.data('t', setTimeout(function() {
                        $t.removeClass('show');
                    }, 3000));
                }

                function load(page) {
                    PSR.page = page || 1;
                    $('#psr_result').addClass('psr-loading');

                    $.get(PSR.dataUrl, params())
                        .done(function(html) {
                            $('#psr_result').html(html);
                            updateBulkBar();
                        })
                        .fail(function(xhr) {
                            toast(errMsg(xhr), 'error');
                        })
                        .always(function() {
                            $('#psr_result').removeClass('psr-loading');
                        });
                }

                function selectedIds() {
                    return $('.psr-row-check:checked').map(function() {
                        return $(this).val();
                    }).get();
                }

                function updateBulkBar() {
                    var ids = selectedIds();
                    $('#psr_bulk_count').text(ids.length + ' selected');
                    $('#psr_bulk').toggleClass('show', ids.length > 0);

                    $('.psr-row-check').each(function() {
                        $(this).closest('tr').toggleClass('is-checked', this.checked);
                    });

                    var total = $('.psr-row-check').length;
                    $('#psr_check_all').prop('checked', total > 0 && ids.length === total);
                }

                function update(ids, status, $el) {
                    if ($el) {
                        $el.closest('tr').find('.psr-toggle').prop('disabled', true);
                    }

                    $.post(PSR.updateUrl, {
                            _token: PSR.token,
                            position_ids: ids,
                            status: status
                        })
                        .done(function(res) {
                            toast(res.message, 'success');
                            load(PSR.page);
                        })
                        .fail(function(xhr) {
                            toast(errMsg(xhr), 'error');
                            load(PSR.page); // asli state wapas
                        });
                }

                // ---------- Filters ----------
                $('#psr_apply').on('click', function() {
                    if (($('#psr_start').val() && !$('#psr_end').val()) || (!$('#psr_start').val() && $(
                                '#psr_end')
                            .val())) {
                        toast('Please select both From and To dates.', 'error');
                        return;
                    }
                    load(1);
                });

                $('#psr_child_id, #psr_status').on('change', function() {
                    load(1);
                });

                $('#psr_search').on('keyup', function() {
                    clearTimeout(PSR.timer);
                    PSR.timer = setTimeout(function() {
                        load(1);
                    }, 450);
                });

                $('#psr_reset').on('click', function() {
                    $('#psr_child_id').val('');
                    $('#psr_status').val('all');
                    $('#psr_start, #psr_end, #psr_search').val('');
                    load(1);
                });

                // ---------- KPI tile click = status filter ----------
                $(document).on('click', '.psr-kpi[data-status]', function() {
                    $('#psr_status').val($(this).data('status'));
                    load(1);
                });

                // ---------- Pagination (AJAX) ----------
                $(document).on('click', '.psr-foot .pagination a', function(e) {
                    e.preventDefault();
                    var m = $(this).attr('href').match(/[?&]page=(\d+)/);
                    load(m ? parseInt(m[1], 10) : 1);
                });

                // ---------- Row toggles ----------
                $(document).on('change', '.psr-toggle', function() {
                    var $el = $(this);
                    var field = $el.data('field'); // active | hold | close
                    var status;

                    if ($el.is(':checked')) {
                        status = field;
                    } else {
                        // Active off = Inactive, Hold/Close off = wapas Active
                        status = (field === 'active') ? 'inactive' : 'active';
                    }

                    // same row me sirf ek switch on
                    var $row = $el.closest('tr');
                    $row.find('.psr-toggle').prop('checked', false);
                    if (status !== 'inactive') {
                        $row.find('.psr-toggle[data-field="' + status + '"]').prop('checked', true);
                    }

                    update([$el.data('id')], status, $el);
                });

                // ---------- Checkboxes ----------
                $(document).on('change', '#psr_check_all', function() {
                    $('.psr-row-check').prop('checked', this.checked);
                    updateBulkBar();
                });

                $(document).on('change', '.psr-row-check', function() {
                    updateBulkBar();
                });

                // ---------- Bulk action ----------
                $(document).on('click', '#psr_bulk_apply', function() {
                    var action = $('#psr_bulk_action').val();
                    var ids = selectedIds();

                    if (!action) {
                        toast('Please choose an action.', 'error');
                        return;
                    }
                    if (!ids.length) {
                        toast('Please select at least one position.', 'error');
                        return;
                    }

                    var label = $('#psr_bulk_action option:selected').text();
                    if (!confirm(label + ' for ' + ids.length + ' position(s)?')) {
                        return;
                    }
                    update(ids, action, null);

                });

                // first load
                $(function() {
                    load(1);
                });

            })(jQuery);
        });
    </script>
@endsection
