@extends('partner_master.master')
@section('title', 'Position List')
@section('content')

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ url('assets/css/partner/positionlist_style.css') }}">

    <style>
        /* ---------- unified search row: text search + state/city typeahead + button ---------- */
        .opl-loc-typeahead {
            position: relative;
            flex: 1;
            min-width: 160px;
        }

        .opl-loc-typeahead input.opl-loc-select {
            width: 100%;
            padding: 8px 14px 8px 34px;
            border-radius: 10px;
            border: 1px solid #E8E8FA;
            font-size: 13.5px;
            outline: none;
            background: #fff;
            height: 100%;
            box-sizing: border-box;
        }

        .opl-loc-typeahead input.opl-loc-select:focus {
            border-color: #3F3EED;
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .12);
        }

        .opl-loc-typeahead .opl-search-ic {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #8a93a3;
            font-size: 12px;
            pointer-events: none;
        }

        .opl-suggest-box {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #E8E8FA;
            border-radius: 12px;
            box-shadow: 0 20px 40px -18px rgba(8, 58, 94, .35);
            max-height: 260px;
            overflow-y: auto;
            z-index: 500;
            display: none;
        }

        .opl-suggest-box.show {
            display: block;
        }

        .opl-suggest-item {
            padding: 9px 14px;
            font-size: 13px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #1b1b22;
            font-family: "Poppins", sans-serif !important;
            font-weight: 400;
        }

        .opl-suggest-item:hover,
        .opl-suggest-item.opl-active {
            background: #F7F7FF;
            color: #3F3EED;
        }

        .opl-suggest-item i {
            color: #3F3EED;
            font-size: 11px;
            width: 14px;
            flex-shrink: 0;
        }

        .opl-suggest-item small {
            color: #8a93a3;
            margin-left: auto;
            font-size: 11px;
        }

        .opl-suggest-empty {
            padding: 14px;
            text-align: center;
            color: #8a93a3;
            font-size: 12.5px;
        }

        .opl-search-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 44px;
            padding: 0 20px;
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #3F3EED, #6b6bff);
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            box-shadow: 0 10px 20px -10px rgba(63, 62, 237, .7);
            transition: transform .2s, filter .2s;
            flex-shrink: 0;
        }

        .opl-search-btn:hover {
            color: #fff;
            transform: translateY(-2px);
            filter: brightness(1.05);
        }

        /* ---------- nicer loading state (replaces the old plain img+text) ---------- */
        .opl-loading-state {
            text-align: center;
            padding: 60px 20px;
        }

        .opl-loading-spinner {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            border: 4px solid #E8E8FA;
            border-top-color: #3F3EED;
            margin: 0 auto 16px;
            animation: oplSpin .8s linear infinite;
        }

        @keyframes oplSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .opl-loading-state p {
            color: #5A6574;
            font-weight: 600;
            font-size: 14px;
            margin: 0;
        }

        /* ---------- daterangepicker theming ---------- */
        .daterangepicker {
            border-radius: 16px !important;
            border: 1px solid #E8E8FA !important;
            box-shadow: 0 26px 50px -24px rgba(8, 58, 94, .4) !important;
            font-family: "Space Grotesk", sans-serif !important;
            z-index: 999999 !important;
        }

        .daterangepicker .calendar-table {
            border-radius: 12px;
        }

        .daterangepicker td.active,
        .daterangepicker td.active:hover {
            background: linear-gradient(135deg, #3F3EED, #6b6bff) !important;
            border-color: transparent !important;
        }

        .applyBtn {
            color: white !important;
        }

        .daterangepicker td.in-range {
            background: #eef0ff !important;
            color: #3F3EED !important;
        }

        .daterangepicker td.today.available {
            border: 1px solid #3F3EED;
        }

        .daterangepicker .drp-buttons .btn {
            border-radius: 8px !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            padding: 6px 14px !important;
        }

        .daterangepicker .drp-buttons .applyBtn {
            background: linear-gradient(135deg, #3F3EED, #6b6bff) !important;
            border: none !important;
        }

        .daterangepicker .drp-buttons .cancelBtn {
            background: #F7F7FF !important;
            color: #5A6574 !important;
            border: 1px solid #E8E8FA !important;
        }

        #date_range {
            border-radius: 10px !important;
            padding: 8px 14px 8px 34px !important;
            border: 1px solid #E8E8FA !important;
            background: #fff url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="%233F3EED" viewBox="0 0 16 16"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/></svg>') no-repeat 12px center !important;
            background-size: 14px !important;
        }

        html[data-theme="dark"] .opl-loc-typeahead input.opl-loc-select {
            background: #151a24;
            border-color: #24272d;
            color: #dfe3ea;
        }

        html[data-theme="dark"] .opl-suggest-box {
            background: #151a24;
            border-color: #24272d;
        }

        html[data-theme="dark"] .opl-suggest-item {
            color: #dfe3ea;
        }

        html[data-theme="dark"] .opl-suggest-item:hover,
        html[data-theme="dark"] .opl-suggest-item.opl-active {
            background: #1b2130;
            color: #9a9aff;
        }

        html[data-theme="dark"] #date_range {
            background-color: #151a24 !important;
            border-color: #24272d !important;
            color: #dfe3ea !important;
        }

        html[data-theme="dark"] .daterangepicker {
            background: #151a24 !important;
            border-color: #24272d !important;
            color: #dfe3ea;
        }

        html[data-theme="dark"] .daterangepicker td {
            color: #dfe3ea;
        }

        html[data-theme="dark"] .daterangepicker .calendar-table {
            background: #151a24 !important;
            border-color: #24272d !important;
        }

        html[data-theme="dark"] .daterangepicker td.off,
        html[data-theme="dark"] .daterangepicker td.off.in-range,
        html[data-theme="dark"] .daterangepicker td.off.start-date,
        html[data-theme="dark"] .daterangepicker td.off.end-date {
            background: #151a24 !important;
            color: #4a5265 !important;
        }

        html[data-theme="dark"] .opl-loading-state p {
            color: #9aa6bb;
        }
    </style>

    <div id="loader-container" style="display:none;">
        <div class="three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="content-body op-pl">
        <div class="container mt-0">
            @php
                $checktype = $type ?? 0;

                $monthlyCounts = $monthlyCounts ?? [];
                $locations = $locations ?? [];

                $monthOptions = [];
                for ($i = 0; $i < 12; $i++) {
                    $m = \Carbon\Carbon::now()->subMonths($i);
                    $monthOptions[] = ['value' => $m->format('Y-m'), 'label' => $m->format('M Y')];
                }
            @endphp

            <div class="opl-head op-anim">
                <div>
                    <h3><i class="fa-solid fa-suitcase"></i>
                        <span class="countdiv opl-positions-total" id="jobscount"> Positions -
                            {{ $Positions->total() }}</span>
                        @if (request('category') || request('month'))
                            <small style="font-weight:400;font-size:13px;">(filtered)</small>
                        @endif
                    </h3>
                    <p>Manage your job positions, pipelines and postings.</p>
                </div>

                <div class="opl-head-actions">
                    @if (Auth::user()->software_category == 'franchise-onrole')
                        <a href="{{ url('position/create') }}" class="opl-btn opl-btn-primary"><i
                                class="fa fa-plus"></i>Post Job</a>

                        <a href="{{ url('/position/?cat=hold') }}" class="opl-btn opl-btn-primary"><i
                                class="fa fa-plus"></i>Hold Job</a>
                    @endif
                    <a href="{{ url('/position') }}" class="opl-btn opl-btn-ghost"><i class="fa fa-refresh"></i> Refresh</a>
                </div>
            </div>

            @php
                $cat = request('category');
                $base = request()->except(['category', 'page']);
            @endphp

            <div class="opl-toolbar op-anim" style="animation-delay:.05s">
                <div class="opl-toolbar op-anim" style="animation-delay:.05s">

                    <form method="GET" action="{{ route('position.index') }}" id="positionFilterForm"
                        class="opl-filter-form">

                        <div class="opl-cat-tabs">

                            <a href="{{ request()->url() }}" class="opl-cat-chip all {{ !$cat ? 'active' : '' }}">
                                <i class="fa-solid fa-layer-group"></i> All Jobs
                            </a>

                            <a href="{{ request()->fullUrlWithQuery(['category' => 'IT']) }}"
                                class="opl-cat-chip it {{ $cat == 'IT' ? 'active' : '' }}">
                                <i class="fa-solid fa-laptop-code"></i> IT Jobs &nbsp;: &nbsp;{{ $itCount }}
                            </a>

                            <a href="{{ request()->fullUrlWithQuery(['category' => 'Non-IT']) }}"
                                class="opl-cat-chip nonit {{ $cat == 'Non-IT' ? 'active' : '' }}">
                                <i class="fa-solid fa-briefcase"></i> Non-IT Jobs &nbsp; : &nbsp;{{ $nonItCount }}
                            </a>

                        </div>

                        <div class="opl-toolbar-right">

                            @if ($requestFor)
                                <input type="hidden" name="show" value="{{ $requestFor }}">
                            @endif

                            @if (request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                            <input name="date_range" id="date_range" class="form-control datepicker" autocomplete="off"
                                placeholder="Select From-To Date" value="{{ request('date_range') }}">
                        </div>

                    </form>

                </div>
            </div>

            <div class="tab-content">
                <div class="tab-pane fade active show" id="position-section" role="tabpanel">
                    <div class="">
                        @if ($checktype == 0)
                            <div class="opl-search op-anim" style="animation-delay:.1s">
                                <div class="opl-search-input">
                                    <i class="fa fa-search opl-search-ic"></i>
                                    <input type="search" id="search_query" name="search_query"
                                        class="form-control form-control-sm"
                                        placeholder="Search positions by @Position name or @Client name">
                                </div>

                                <div class="opl-loc-typeahead">
                                    <i class="fa-solid fa-map-marker-alt opl-search-ic"></i>
                                    <input type="text" id="state_select" name="location"
                                        class="form-control opl-loc-select" autocomplete="off" placeholder="State"
                                        value="{{ request('location') }}">
                                    <div class="opl-suggest-box" id="state_suggest"></div>
                                </div>

                                <div class="opl-loc-typeahead">
                                    <i class="fa-solid fa-city opl-search-ic"></i>
                                    <input type="text" id="city_select" name="city"
                                        class="form-control opl-loc-select" autocomplete="off" placeholder="City"
                                        value="{{ request('city') }}">
                                    <div class="opl-suggest-box" id="city_suggest"></div>
                                </div>

                                <div class="opl-loc-typeahead">
                                    <select id="position_for" name="position_for" class="form-control"
                                        autocomplete="off" placeholder="Position For"
                                        value="{{ request('position_for') }}">
                                        <option value="">Select Position</option>
                                        <option value="partner"
                                            {{ request('position_for') == 'partner' ? 'selected' : '' }}>Partner</option>
                                        <option value="franchise-onrole"
                                            {{ request('position_for') == 'franchise-onrole' ? 'selected' : '' }}>Franchise
                                        </option>
                                    </select>
                                    <div class="opl-suggest-box" id="city_suggest"></div>
                                </div>

                                <button type="button" class="opl-search-btn" onclick="searchPosition()">
                                    <i class="fa fa-search"></i> Search
                                </button>
                            </div>

                            <div id="positions" class=" tab-pane active" style="margin-top:0px"><br>
                                @if (count($Positions))
                                    @foreach ($Positions as $position)
                                        @include('partner.pages.position.elements.jobListElement', [
                                            'position' => $position,
                                            'serial' => $Positions->firstItem() + $loop->index,
                                            'msgCount' => $msgCount,
                                            'emailCount' => $emailCount,
                                        ])
                                    @endforeach
                                    <br>
                                    <div class="pagination-gutter" style="background: none;">
                                        {{ $Positions->appends(request()->except('page'))->links() }}
                                    </div>
                                @else
                                    <div class="card">
                                        @include('partner_master.404')
                                    </div>
                                @endif
                            </div>

                        @endif
                    </div>
                </div>

                <div class="tab-pane fade" id="shared-position-section">
                    <div class="pt-4"></div>
                </div>

                <div class="tab-pane fade" id="shared-position-section-with-me">
                    <div class="pt-4"></div>
                </div>
            </div>

        </div>
    </div>

    @include('partner.pages.position.elements.franchiseRemarksModal')
    @include('partner.pages.position.elements.positionWorkersModal')
    @include('partner.pages.position.partials.old_candidates_modal')

    <script src="https://cdn.tiny.cloud/1/zlnvr3c80gy1wujo4auc66vyudk5ioi4wyrdoh106xnorui6/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.css" />
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.min.js"></script>

    <script>
        $('.datepicker').daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear',
                applyLabel: 'Apply'
            }
        });

        $('.datepicker').on('apply.daterangepicker', function(ev, picker) {

            $(this).val(
                picker.startDate.format('DD/MM/YYYY') + ' - ' +
                picker.endDate.format('DD/MM/YYYY')
            );

            // Apply click hone ke baad form submit
            document.getElementById('positionFilterForm').submit();
        });

        $('.datepicker').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });
    </script>

    <script>
        function toggleSlideMenu(posId, action) {
            var menu = document.getElementById('slideMenu_' + posId);
            var backdrop = document.getElementById('slideMenuBackdrop_' + posId);
            if (!menu || !backdrop) return;

            var open = function() {
                menu.style.right = '0px';
                menu.style.opacity = '1';
                menu.style.pointerEvents = 'auto';
                backdrop.style.display = 'block';
                menu.focus();
            };
            var close = function() {
                menu.style.right = '-340px';
                menu.style.opacity = '0';
                menu.style.pointerEvents = 'none';
                backdrop.style.display = 'none';
            };

            if (action === 'toggle') {
                (menu.style.right === '0px' && menu.style.opacity === '1') ? close(): open();
            } else if (action === 'open') {
                open();
            } else {
                close();
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.wf-job-card-menu').forEach(function(m) {
                    toggleSlideMenu(m.id.replace('slideMenu_', ''), 'close');
                });
            }
        });

        function relatedCount(e) {
            return e;
        }

        function preventFun(e) {
            console.log(e);
        }

        function positionAction(id, url) {
            if (confirm("Are you sure to perform this action?")) {
                window.location.href = "{{ url('') }}/" + url + "/" + id;
            }
        }

        function toggleMenu(id) {
            document.getElementById("slideMenu_" + id).classList.toggle("wf-open");
        }


        function openLink(link) {
            let params =
                `scrollbars=no,resizable=no,status=no,location=no,toolbar=no,menubar=no,width=500,height=800,left=0,top=0`;
            open(link, 'test', params);
        }

        function openJobPostingReport(id) {
            $.get("{{ url('show-job-posting-full-report') }}", {
                positionId: id
            }, function(response) {
                $('#modal-section').html(response);
                $('#rightModal').modal('show');
            });
        }

        function openManagerlist(position) {
            $.get("{{ url('show-managerlist') }}", {
                position: position
            }, function(response) {
                $('#modal-section').html(response);
                $('#rightModal').modal('show');
            });
        }

        function searchPosition(page = 1) {

            var value = $('#search_query').val();
            var location = $('#state_select').val();
            var city = $('#city_select').val();
            var positionFor = $('#position_for').val();

            $('#positions').html(`
                <div class="opl-loading-state">
                    <div class="opl-loading-spinner"></div>
                    <p>Searching positions...</p>
                </div>
            `);

            $.ajax({
                url: "{{ url('search-position') }}",
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }, // ajax() detect ke liye
                data: {
                    value,
                    location,
                    city,
                    page,
                    positionFor
                },
                success: function(response) {
                    $('#positions').html(response.html);

                    $('.opl-cat-chip.it').html(
                        '<i class="fa-solid fa-laptop-code"></i> IT Jobs &nbsp;: &nbsp;' + response.itCount
                    );
                    $('.opl-cat-chip.nonit').html(
                        '<i class="fa-solid fa-briefcase"></i> Non-IT Jobs &nbsp; : &nbsp;' + response
                        .nonItCount
                    );
                    $('.opl-positions-total').text(response.totalCount);

                    $('#positions').off('click', '.pagination a').on('click', '.pagination a', function(e) {
                        e.preventDefault();
                        var pageNum = new URL(this.href).searchParams.get('page') || 1;
                        searchPosition(parseInt(pageNum));
                    });
                },
                error: function(xhr) {
                    isSearching = false;
                    if (xhr.status === 404) {
                        $('#positions').html(`
                            <div class="opl-not-found" style="text-align:center; padding: 60px 20px;">
                                <i class="fa-solid fa-magnifying-glass" style="font-size:48px; color:#ccc;"></i>
                                <h4 style="margin-top:16px; color:#555;">No Positions Found</h4>
                                <p style="color:#999;">Try adjusting your search or location filters.</p>
                            </div>
                        `);
                    }
                }
            });
        }

        $('#search_query').on('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                searchPosition();
            }
        });








        let selectedStateId = null; // city filter ke liye state_id track karo

        function oplSetupTypeahead(inputId, suggestBoxId, ajaxUrl, isState) {
            const input = document.getElementById(inputId);
            const box = document.getElementById(suggestBoxId);
            if (!input || !box) return;

            let timer = null;

            function renderSuggestions(items) {
                if (!items.length) {
                    box.innerHTML = '<div class="opl-suggest-empty">No results found</div>';
                    box.classList.add('show');
                    return;
                }
                box.innerHTML = items.map(function(m) {
                    const label = m.name;
                    const sub = isState ? '' : (m.state_name || '');
                    return '<div class="opl-suggest-item" data-value="' + label + '" data-id="' + m.id + '">' +
                        '<i class="fa-solid ' + (isState ? 'fa-map-marker-alt' : 'fa-city') + '"></i> ' +
                        label + (sub ? ' <small>' + sub + '</small>' : '') +
                        '</div>';
                }).join('');
                box.classList.add('show');
            }

            function fetchSuggestions(q) {
                const params = {
                    q: q
                };
                // city search mein selected state_id bhi bhejo (optional filter)
                if (!isState && selectedStateId) params.state_id = selectedStateId;

                $.get(ajaxUrl, params, function(data) {
                    renderSuggestions(data);
                });
            }

            input.addEventListener('input', function() {
                clearTimeout(timer);
                const q = this.value.trim();
                if (!q) {
                    box.classList.remove('show');
                    box.innerHTML = '';
                    return;
                }
                timer = setTimeout(function() {
                    fetchSuggestions(q);
                }, 200);
            });

            input.addEventListener('focus', function() {
                if (this.value.trim()) fetchSuggestions(this.value.trim());
            });

            box.addEventListener('click', function(e) {
                const item = e.target.closest('.opl-suggest-item');
                if (!item) return;
                input.value = item.getAttribute('data-value');
                if (isState) {
                    selectedStateId = item.getAttribute('data-id'); // city filter update
                    // city box clear karo jab state change ho
                    document.getElementById('city_select').value = '';
                    document.getElementById('city_suggest').classList.remove('show');
                }
                box.classList.remove('show');
                input.focus();
            });

            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    box.classList.remove('show');
                    searchPosition();
                } else if (e.key === 'Escape') {
                    box.classList.remove('show');
                }
            });

            document.addEventListener('click', function(e) {
                if (!input.contains(e.target) && !box.contains(e.target)) {
                    box.classList.remove('show');
                }
            });
        }

        oplSetupTypeahead('state_select', 'state_suggest', '{{ url('
                ajax / states ') }}', true);
        oplSetupTypeahead('city_select', 'city_suggest', '{{ url('
                ajax / cities ') }}', false);

        function AddQuestionAnswer(position) {
            $.get("{{ url('show-question-answer') }}", {
                position: position
            }, function(response) {
                $('#modal-section').html(response);
                $('#rightModal').modal('show');
            })
        }

        function portalReport(position) {
            $.ajax({
                url: "{{ url('show-posting-status') }}",
                type: "GET",
                data: {
                    position: position
                },
                success: function(response) {
                    var success = '',
                        failed = '',
                        unselected = '';
                    response.map((value) => {
                        if (value.is_success == 1)
                            success +=
                            `<div class="col-xl-3"><div class="card user-card bgl-success"><a class="badge badge-success">Success</a><div class="card-body pb-0 "><div class="d-flex mb-3 justify-content-center"><div class="client_logoDiv" style="width: fit-content; height: auto;"><img src="${value.url}" alt="" class="aspect"></div></div></div></div></div>`
                        else if (value.is_success == 0)
                            failed +=
                            `<div class="col-xl-3"><div class="card user-card bgl-danger"><a class="badge badge-danger">Failed !</a><div class="card-body pb-0 "><div class="d-flex mb-3 justify-content-center"><div class="client_logoDiv" style="width: fit-content; height: auto;"><img src="${value.url}" alt="" class="aspect"></div></div></div></div></div>`
                        else
                            unselected +=
                            `<div class="col-xl-3"><div class="card user-card bgl-primary"><a class="badge badge-warning">Not Selected</a><div class="card-body pb-0 "><div class="d-flex mb-3 justify-content-center"><div class="client_logoDiv" style="width: fit-content; height: auto;"><img src="${value.url}" alt="" class="aspect"></div></div></div></div></div>`
                    });
                    $('#modal-section').html(
                        `<div class="row mx-2 my-2"><h4 class="fs-20 text-success">Successfully Posted</h4><hr><br>${success}</div><div class="row mx-2 my-2"><h4 class="fs-20 text-danger">Not Posted</h4><hr><br>${failed}</div><div class="row mx-2 my-2"><h4 class="fs-20 text-warning">Not Selected</h4><hr><br>${unselected}</div>`
                    );
                    $('#rightModal').modal('show');
                },
                error: function(error) {
                    console.log(error);
                }
            })
        }

        function generatePoster(position, positionName, location, experiences, salaryUpto, contact, email) {
            $.ajax({
                url: `{{ url('load_poster') }}/${position}`,
                type: "GET",
                data: {
                    position: position
                },
                success: function(response) {
                    $('#modal-section').html(response);
                    $('#rightModal').modal('show');
                },
                error: function(error) {
                    console.log(error);
                }
            })
        }

        function reCreatePosition(position_id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You want to Recreate this position !",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Recreate it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch("recreate-same-position", {
                        method: "POST",
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            positionId: position_id
                        })
                    }).then(response => {
                        if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
                        return response.text();
                    }).then(data => {
                        data = JSON.parse(data);
                        if (data.success == true) {
                            Swal.fire({
                                    title: "Successful!",
                                    text: "Your Position Created Successfully.",
                                    icon: "success"
                                })
                                .then((result) => {
                                    if (result.isConfirmed) window.location.href =
                                        "{{ url('position') }}?page=1";
                                });
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went Wrong Retry",
                                icon: "error"
                            });
                        }
                    }).catch(() => {
                        Swal.fire({
                            title: "Error!",
                            text: "Something went Wrong Retry",
                            icon: "error"
                        });
                    });
                }
            });
        }

        function markAsGlobal(positionId) {
            if (confirm("Are you sure you want to mark this position as global?")) {
                $.ajax({
                    url: "{{ url('position-mark-global') }}",
                    method: 'GET',
                    data: {
                        position_id: positionId
                    },
                    success: function(response) {
                        alert(response.message || "Position marked as global successfully!");
                    },
                    error: function(xhr) {
                        alert("Something went wrong: " + xhr.responseText);
                    }
                });
            }
        }

        function initCandidateModal() {
            $('#languange').select2({
                dropdownParent: $('#rightModal'),
                width: '100%'
            });
            $('#skills').select2({
                tags: true,
                tokenSeparators: [','],
                dropdownParent: $('#rightModal'),
                width: '100%'
            });
            initResumeParser();
            $('#stickytypeheader').css('position', 'static');
        }

        function initResumeParser() {
            const resumeInput = document.querySelector('#resume');
            if (!resumeInput) return;
            const previewContainer = document.getElementById('resumePreview');
            const loader = document.getElementById('loader-container');
            resumeInput.onchange = null;

            function parseDateToYMD(dateStr) {
                if (!dateStr) return '';
                const cleaned = dateStr.replace(/(\d+)(st|nd|rd|th)/gi, '$1').replace(',', '').trim();
                const d = new Date(cleaned);
                if (isNaN(d.getTime())) return '';
                return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
            }

            resumeInput.addEventListener('change', async function(e) {
                const file = e.target.files[0];
                if (!file) return;
                if (file.size > 3 * 1024 * 1024) {
                    alert("File size exceeds 3MB");
                    return;
                }
                loader.style.display = 'block';

                const reader = new FileReader();
                reader.onload = function(e) {
                    setTimeout(() => {
                        const frame = document.createElement('iframe');
                        frame.src = e.target.result;
                        frame.style.width = '100%';
                        frame.style.height = '600px';
                        frame.style.border = 'none';
                        previewContainer.innerHTML = '';
                        previewContainer.appendChild(frame);
                    }, 200);
                };
                reader.readAsDataURL(file);

                const formData = new FormData();
                formData.append('resumes', file);

                try {
                    const res = await fetch("https://astro-buddy.in/parser/api/v1/autofill", {
                        method: "POST",
                        headers: {
                            "x-api-key": "1b2c3d4e-5f6a-7b8c-9d0e-1f2a3b4c5d6e"
                        },
                        body: formData
                    });
                    const data = await res.json();
                    loader.style.display = 'none';
                    const parsed = data?.data?.successes?.[0]?.form_data;
                    if (!parsed) return;

                    $('#name').val(parsed.full_name || '');
                    let contact = (parsed.contact || '').replace(/^(\+?0*91|\+1)[-\s]*/i, '').replace(/\D+/g,
                        '');
                    $('#contact').val(contact);
                    $('#email').val(parsed.email || '');
                    $('#industry_type').val(parsed.industry || '');
                    $('#expected_salary').val(parsed.expected_salary || '');
                    $('#preffered_location').val(parsed.preferred_location || '');
                    $('[name="notice_period"]').val(parsed.notice_period_days || '');

                    if (parsed.experience) {
                        $('#experience').val(parsed.experience.toLowerCase()).trigger('change');
                    } else if (Array.isArray(parsed.experience_details) && parsed.experience_details.length) {
                        $('#experience').val('yes').trigger('change');
                    } else {
                        $('#experience').val('no').trigger('change');
                    }

                    if (Array.isArray(parsed.education) && parsed.education.length) {
                        const edu = parsed.education[0];
                        $('#education_type').val(edu.education_type || '');
                        $('#education_name').val(edu.education_type || '');
                        $('#education_year').val(edu.education_year || '');
                    }

                    if (Array.isArray(parsed.experience_details) && parsed.experience_details.length) {
                        const exp = parsed.experience_details.at(-1);
                        $('#company_name').val(exp.company_name || '');
                        $('#designation').val(exp.role || '');
                        $('#last_company').val(exp.company_name || '');
                    }

                    $('#gender').val((parsed.gender || '').toLowerCase());
                    $('#marital_status').val((parsed.marital_status || '').toLowerCase());
                    $('#communication').val((parsed.communication || '').toLowerCase());
                    $('#date_of_birth').val(parseDateToYMD(parsed.date_of_birth));

                    if (Array.isArray(parsed.languages)) {
                        parsed.languages.forEach(lang => {
                            $('#languange option[value="' + lang + '"]').prop('selected', true);
                        });
                        $('#languange').trigger('change');
                    }
                    if (Array.isArray(parsed.skills)) {
                        const skills = $('#skills');
                        parsed.skills.forEach(skill => {
                            skills.append(new Option(skill, skill, true, true));
                        });
                        skills.trigger('change');
                    }
                    if (parsed.location) {
                        await fillLocation(parsed.location);
                    }

                    $('#json_row').val(JSON.stringify(parsed));
                } catch (error) {
                    loader.style.display = 'none';
                    console.error("Autofill Error:", error);
                }
            });
        }

        window.getStateList = function() {
            return new Promise((resolve) => {
                const countryId = $('#country').val();
                if (!countryId) {
                    resolve(true);
                    return;
                }
                $.ajax({
                    url: "{{ url('get-state') }}/" + countryId,
                    type: "GET",
                    success: function(response) {
                        let stateSelect = $("#state");
                        stateSelect.empty().append('<option value="">Select State</option>');
                        $.each(response, function(id, name) {
                            stateSelect.append(`<option value="${id}">${name}</option>`);
                        });
                        resolve(true);
                    },
                    error: function(xhr) {
                        console.error("Error loading states:", xhr.responseText);
                        resolve(true);
                    }
                });
            });
        }

        window.getCityList = function() {
            return new Promise((resolve) => {
                const stateId = $('#state').val();
                if (!stateId) {
                    resolve(true);
                    return;
                }
                $.ajax({
                    url: "{{ url('get-city') }}/" + stateId,
                    type: "GET",
                    success: function(response) {
                        let citySelect = $("#city");
                        citySelect.empty().append('<option value="">Select City</option>');
                        $.each(response, function(id, name) {
                            citySelect.append(`<option value="${id}">${name}</option>`);
                        });
                        resolve(true);
                    },
                    error: function(xhr) {
                        console.error("Error loading cities:", xhr.responseText);
                        resolve(true);
                    }
                });
            });
        }

        $('#country').on('change', function() {
            getStateList();
        });
        $('#state').on('change', function() {
            getCityList();
        });


        document.addEventListener("DOMContentLoaded", function() {
            const defaultCountry = "India";
            let indiaOption = $("#country option").filter(function() {
                return $(this).text().trim().toLowerCase() === defaultCountry.toLowerCase();
            }).first();
            if (indiaOption.length) {
                $("#country").val(indiaOption.val());
                getStateList().then(() => {});
            }

            window.fillLocation = async function(location) {
                if (!location) return;
                $('#address').val(location.address || "");
                $('[name="postel_code"]').val(location.postal_code || "");

                let countryOption = $("#country option").filter(function() {
                    return $(this).text().trim().toLowerCase() === location.country.trim()
                        .toLowerCase();
                }).first();
                if (!countryOption.length) {
                    console.warn("Country not found:", location.country);
                    return;
                }
                $("#country").val(countryOption.val());
                await getStateList();

                let stateOption = $("#state option").filter(function() {
                    return $(this).text().trim().toLowerCase() === location.state.trim()
                        .toLowerCase();
                }).first();
                if (!stateOption.length) {
                    console.warn("State not found:", location.state);
                    return;
                }
                $("#state").val(stateOption.val());
                await getCityList();

                let cityOption = $("#city option").filter(function() {
                    return $(this).text().trim().toLowerCase() === location.city.trim()
                        .toLowerCase();
                }).first();
                if (!cityOption.length) {
                    console.warn("City not found:", location.city);
                    return;
                }
                $("#city").val(cityOption.val());
            };
        });

        $('#rightModal').on('shown.bs.modal', function() {
            $('#stickytypeheader').css('position', 'static');
        });
    </script>

@endsection
