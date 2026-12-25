@extends('partner_master.master')
@section('title', 'Position List')
@section('content')

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet"href="{{ url('assets/css/partner/positionlist_style.css') }}">



    <div id="loader-container" style="display:none;">
        <div class="three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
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
                        <span class="countdiv" id="jobscount"> Positions - {{ $Positions->total() }}</span>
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
                                placeholder="Select From-To Date" value="{{ request('month') }}">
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

                                <select name="location" form="positionFilterForm" class="form-control opl-loc-select"
                                    id="state_select" onchange="document.getElementById('positionFilterForm').submit()">
                                    <option value="">All Locations</option>
                                    @foreach ($locations ?? [] as $location)
                                        <option value="{{ $location->name }}"
                                            {{ request('location') == $location->name ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>


                                <select name="city" id="city_select" form="positionFilterForm"
                                    class="form-control opl-loc-select"
                                    onchange="document.getElementById('positionFilterForm').submit()">
                                    <option value="">All City</option>
                                    @foreach ($citys ?? [] as $city)
                                        <option value="{{ $city->name }}"
                                            {{ request('city') == $city->name ? 'selected' : '' }}>
                                            {{ $city->name }}
                                        </option>
                                    @endforeach
                                </select>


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

    <script src="https://cdn.tiny.cloud/1/zlnvr3c80gy1wujo4auc66vyudk5ioi4wyrdoh106xnorui6/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.css" />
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

        let isSearching = false;

        function searchPosition(dis) {
            if (isSearching) return;
            isSearching = true;
            var value = $(dis).val();
            var location = $('select[name="location"]').val();
            var path = "{{ url('assets/loading.gif') }}";
            $('#positions').html(`<div align="center" class="mt-3"><img src="${path}"><br><h3>LOADING...</h3></div>`);
            $.get("{{ url('search-position') }}", {
                value,
                location
            }, function(response) {
                $('#positions').html(response);
                isSearching = false;
            });
        }

        $('#search_query').on('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                searchPosition(this);
            }
        });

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
