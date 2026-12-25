<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
@extends('master.master')
@section('title', 'Position List')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <style>
        #loader-container {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(8px);
        }

        .three-bounce {
            margin: 0;
            width: 100%;
            height: 100%;
            text-align: center;
        }

        .three-bounce .sk-child {
            position: relative;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            background-color: var(--primary);
            border-radius: 100%;
            display: inline-block;
            -webkit-animation: sk-three-bounce 1.4s ease-in-out 0s infinite both;
            animation: sk-three-bounce 1.4s ease-in-out 0s infinite both;
        }

        .three-bounce .sk-bounce1 {
            -webkit-animation-delay: -0.32s;
            animation-delay: -0.32s;
        }

        .three-bounce .sk-bounce2 {
            -webkit-animation-delay: -0.16s;
            animation-delay: -0.16s;
        }
    </style>
    <div id="loader-container" style="display:none;">
        <div class="three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    {{--
<link rel="stylesheet" href="{{ url('assets') }}/vendor/select2/css/select2.min.css">
<link href="{{ url('assets') }}/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">

<script src="{{ url('/') }}/assets/vendor/select2/js/select2.full.min.js"></script>

<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head> --}}
    <style>
        .mwrapper {
            /* opacity: 0.6;*/
            /* border: 1px solid #ccc; */
            pointer-events: none;
        }

        .newJobDetailsBox {
            /* padding: 15px 0px; */
            /* border-top: 1px solid #00000012; */
            position: relative;
            left: 24px;
            /* border-bottom: 1px solid #00000012; */
            /* margin: 5px 0px; */
        }



        .blur {
            opacity: 1;
            font-size: 16px;
        }

        .ps {
            color: #110150;
            font-size: 16px;
        }

        .grpButton {
            /* width: 165px; */
            border-radius: 0;
        }

        .btn-group.special {
            display: flex;
        }

        .special .btn {
            flex: 1
        }

        .positionHeading {
            text-align: left;
            /* padding: 10px 18px; */
        }

        .c-position-div {
            padding: 28px 25px;
            background-color: white;
            margin-top: 20px;
            border-radius: 20px;
            height: auto;
            border: 6px solid #2161fb1c;
        }

        .btn {
            border-radius: 4px !important;
        }

        .btn-sm {
            padding: 6px 15px;
        }

        h1,
        .h1,
        h2,
        .h2,
        h3,
        .h3,
        h4,
        .h4,
        h5,
        .h5,
        h6,
        .h6 {
            color: #000;
            font-weight: 500;
        }

        .divCsearch .slide {
            position: absolute;
            right: 0;
            top: 50%;
            width: max-content;
            border-radius: 8px;
            padding: 10px 7px;
            height: max-content;
            z-index: 1;
            transform: translateY(-50%);
            transition: all 0.3s ease-in-out;
            opacity: 0;
            box-shadow: 3px 3px 14px -7px #aaa;
            background: #ffffff;
            overflow: hidden;
        }

        .divCsearch .slide li {
            color: #e66025;
            padding: 6px 20px;
            cursor: pointer;
            outline: 1px dashed transparent;
            transition: all 0.3s ease-in-out;
            border-radius: 3px
        }

        .divCsearch .slide li:hover {
            outline: 1px dashed orange;
        }

        .divCsearch:hover .slide {
            opacity: 1;
            transform: translateY(-50%) translateX(calc(100% + 10px))
        }

        .posted {
            font-size: 22px;
            color: #8ccf24;
        }

        .not-posted {
            font-size: 22px;
            color: #d11313
        }

        .card-header {
            padding: 15px;
            background: #f5f5f4;
            border-radius: 15px;
            margin-top: 0px;
        }

        .hold {
            /* background: #fff; */
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 999;
            width: calc(100% - 50px);
        }

        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.6);
            z-index: 100;
            backdrop-filter: blur(5px);
            pointer-events: none;

        }

        .nav-tabs {
            border-bottom: none;
        }

        .nav-tabs .nav-item.show .nav-link {
            background-color: #f7f7f700 !important;
        }

        .custom-tab-1 .nav-link:focus,
        .custom-tab-1 .nav-link:hover,
        .custom-tab-1 .nav-link.active {
            background-color: #ffffff00;
        }

        .aspect {
            aspect-ratio: 3/2;
            object-fit: contain;
        }
    </style>

    <link href="{{ url('assets/css/positionstyle.css') }}" rel="stylesheet">
    <div class="content-body">
        <div class="container mt-0">
            @php
                $checktype = $type ?? 0;
            @endphp

            <div class="row">
                <div class="custom-tab-1 col-7">
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <a class="nav-link {{ $requestFor ? '' : 'active' }}" href="{{ url('position') }}"><i
                                    class="la la-briefcase me-2"></i> Positions</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $requestFor == 'shared-with-me' ? 'active' : '' }}"
                                href="{{ url('position?show=shared-with-me') }}" style="position: relative;"><i
                                    class="la la-share-square me-2"></i> Shared With Me
                                &nbsp;</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $requestFor == 'shared-by-me' ? 'active' : '' }}"
                                href="{{ url('position?show=shared-by-me') }}" style="position: relative;"><i
                                    class="la la-download me-2"></i> Shared By Me &nbsp; </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ $requestFor == 'created-by-me' ? 'active' : '' }}"
                                href="{{ url('position?show=created-by-me') }}" style="position: relative;"><i
                                    class="flaticon-381-user-4 me-2"></i> Created By Me &nbsp; </a>
                        </li>

                    </ul>
                </div>
                <div class="col-2">
                    <form method="GET" action="{{ route('position.index') }}">
                        <select id="user" name="user" class="form-control" onchange="this.form.submit()">
                            <option value="">All</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="custom-tab-1 col-3">

                    {{-- <a href="{{ url('position/create') }}"><button class="btn btn-primary pull-right"><span class="fa fa-plus"></span> Post Job</button></a> --}}
                    <div class="btn-group pull-right" role="group" aria-label="Basic example">
                        <a href="{{ url('position/create') }}"><button class="btn btn-primary "><span
                                    class="fa fa-plus"></span> Post Job</button></a>
                        &nbsp;
                        <a href="{{ url('refresh-cache/position') }}"><button class="btn btn-light"><span
                                    class="fa fa-refresh"></span> Refresh</button></a>
                    </div>
                </div>
            </div>

            <div class="tab-content">
                <div class="tab-pane fade active show" id="position-section" role="tabpanel">
                    <div class="pt-4">


                        @if ($checktype == 0)
                            <div class="row">
                                <div class="col-sm-12">
                                    {{--  <input type="search" onblur="searchPosition(this);" id="search_query" name="search_query" class="form-control form-control-sm" placeholder="Search positions by enter @Position name or @Client name">  --}}
                                    <input type="search" id="search_query" name="search_query"
                                        class="form-control form-control-sm"
                                        placeholder="Search positions by enter @Position name or @Client name">
                                    <small class="pull-right" style="margin-right: 8px; margin-top: 10px;">Press Enter to
                                        show search result</small>
                                </div>
                            </div>
                            <div id="positions" class=" tab-pane active" style="margin-top:0px"><br>
                                @if (count($Positions))
                                    @foreach ($Positions as $key => $position)
                                        @include(
                                            'pages.position.elements.jobListElement',
                                            compact('position'))
                                    @endforeach
                                    <br>
                                    <div class="pagination-gutter" style="background: none;">
                                        {{ $Positions->appends(request()->except('page'))->links() }}
                                    </div>
                                @else
                                    <div class="card">
                                        @include('master.404')
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                <div class="tab-pane fade" id="shared-position-section">
                    <div class="pt-4">


                    </div>
                </div>
                <div class="tab-pane fade" id="shared-position-section-with-me">
                    <div class="pt-4">


                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="col-sm-12" style="margin-top:5px;margin-bottom:15px ;margin-left:760px">
        <div class="row">
            <div class="col-md-3" style="margin-left: 66px">
                <a href="{{ url('position') }}"><button class="btn btn-sm btn-info">Positions</button></a>
</div>
<div class="col-md-3" style="margin-left: -180px">
    <button class="btn btn-sm btn-info">Shared Position</button>
</div>
</div>
</div>
<form action="{{ url('position') }}" method="get">
    <div class="input-group">
        <input type="search" value="{{ $position_name }}" class="form-control rounded" placeholder="Global Position Search" name="global_position_search" aria-label="Search" aria-describedby="search-addon" />
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i>
        </button>
    </div>
</form> --}}
    </div>
    </div>
    </div>
    <script src="https://cdn.tiny.cloud/1/zlnvr3c80gy1wujo4auc66vyudk5ioi4wyrdoh106xnorui6/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const cards = document.querySelectorAll("#customCard");
        const dropdown = document.querySelectorAll(".customDropDown");

        for (let i = 0; i < cards.length; i++) {
            cards[i].addEventListener("mousemove", function() {
                dropdown[i].style.display = "inline";
            });

            cards[i].addEventListener("mouseleave", function() {
                dropdown[i].style.display = "none";
            });

            cards[i].onmousemove = (e) => {
                for (const card of document.getElementsByClassName(
                        cards[i].classList[0]
                    )) {
                    const rect = card.getBoundingClientRect(),
                        x = e.clientX - rect.left,
                        y = e.clientY - rect.top;

                    card.style.setProperty("--mouse-x", `${x}px`);
                    card.style.setProperty("--mouse-y", `${y}px`);
                }
            };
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
                // alert(1)
                $('#modal-section').html(response);
                $('#rightModal').modal('show');
            });

        }

        function openManagerlist(position) {

            $.get("{{ url('show-managerlist') }}", {
                position: position
            }, function(response) {
                // alert(1)
                $('#modal-section').html(response);
                $('#rightModal').modal('show');
            });
            // $('#rightModal').modal('show');
            //
        }

        {{--  function searchPosition(dis) {
        var value = $(dis).val();
        var path = "{{ url('assets/loading.gif') }}";
        $('#positions').html(`<div align="center" class="mt-3"><img src="` + path + `"> <br> <h3>lOADING...</h3>  </div>`);
        $.get("{{ url('search-position') }}", {
            value
        }, function(response) {
            console.log(response);
            $('#positions').html(response);
        });
    }


    $('#search_query').on('keydown', function(event) {
        if (event.keyCode === 13) { // Check for Enter key (key code 13)
            event.preventDefault(); // Prevent form submission (if the input is inside a form)
            $('#search_query').blur();
        }
    });  --}}
        let isSearching = false;

        function searchPosition(dis) {
            if (isSearching) return;
            isSearching = true;

            var value = $(dis).val();
            var path = "{{ url('assets/loading.gif') }}";

            $('#positions').html(`
    <div align="center" class="mt-3">
        <img src="${path}">
        <br>
        <h3>LOADING...</h3>
    </div>
    `);

            $.get("{{ url('search-position') }}", {
                value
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
                    console.log(response);
                    var success = '';
                    var failed = '';
                    var unselected = '';
                    response.map((value) => {
                        if (value.is_success == 1)
                            success += `<div class="col-xl-3">
                    <div class="card user-card bgl-success">
                        <a  class="badge badge-success">Success</a>
                        <div class="card-body pb-0 ">
                            <div class="d-flex mb-3 justify-content-center">
                                <div class="client_logoDiv" style="width: fit-content;
                                height: auto;">
                                    <img src="${value.url}"
                                    alt="" class="aspect">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`
                        else if (value.is_success == 0) {
                            failed += `<div class="col-xl-3">
                        <div class="card user-card bgl-danger">
                            <a  class="badge badge-danger">Failed !</a>
                            <div class="card-body pb-0 ">
                                <div class="d-flex mb-3 justify-content-center">
                                    <div class="client_logoDiv" style="width: fit-content;
                                    height: auto;">
                                        <img src="${value.url}"
                                        alt="" class="aspect">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`
                        } else {
                            unselected += `<div class="col-xl-3">
                        <div class="card user-card bgl-primary">
                            <a  class="badge badge-warning">Not Selected</a>
                            <div class="card-body pb-0 ">
                                <div class="d-flex mb-3 justify-content-center">
                                    <div class="client_logoDiv" style="width: fit-content;
                                    height: auto;">
                                        <img src="${value.url}"
                                        alt="" class="aspect">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`
                        }
                    });
                    $('#modal-section').html(`<div class="row mx-2 my-2">
                    <h4 class="fs-20 text-success">Successfully Posted</h4>
                    <hr>
                    <br>
                                            ${success}
                                        </div>
                                        <div class="row mx-2 my-2">
                                            <h4 class="fs-20 text-danger">Not Posted</h4>
                                            <hr>
                                            <br>
                                            ${failed}
                                        </div>
                                        <div class="row mx-2 my-2">
                                            <h4 class="fs-20 text-warning">Not Selected</h4>
                                            <hr>
                                            <br>
                                            ${unselected}
                                        </div>`);
                    $('#rightModal').modal('show');
                },
                error: function(error) {
                    console.log(error);
                }
            })



        }

        function generatePoster(position, positionName, location, experiences, salaryUpto, contact, email) {
            // $('#rightModal').modal('hide');

            // var html = `
        //     <div class="modal-header custom-modal-header">
        //         <div class="col-sm-12">
        //             <h3>Position Poster</h3>
        //             <small>Create Poster of created jobs.</small>
        //         </div>
        //     </div>

        //     <div class="modal-body custom-modal-body p-3" id="modal-body">`;

            // $.ajax({
            //     url:`{{ url('load_poster') }}/${positionId}`,
            //     type:"GET",
            //     success:function(response){
            //         html += response;
            //         html += `</div>`
            //         $('#modal-section').html(html)
            //         $('#rightModal').modal('show');
            //     },
            //     error:function(error){
            //         console.log(error);
            //     }
            // })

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
            // console.log(position_id);
            Swal.fire({
                title: "Are you sure?",
                text: "You want to Recreate this position !",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Recreate it!"
            }).then((result) => {
                // console.log(result);
                if (result.isConfirmed) {
                    var url = "recreate-same-position";
                    fetch(url, {
                        method: "POST",
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        },
                        body: JSON.stringify({
                            positionId: position_id,
                        })
                    }).then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status}`);
                        }
                        return response.text();
                    }).then(data => {
                        console.log(data);
                        var data = JSON.parse(data);
                        if (data.success == true) {
                            Swal.fire({
                                title: "Successful!",
                                text: "Your Position Created Successfully.",
                                icon: "success"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ url('position') }}?page=1";
                                }
                            });
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: "Something went Wrong Retry",
                                icon: "error"
                            });
                        }
                    }).catch((error) => {
                        // console.log(error);
                        Swal.fire({
                            title: "Error!",
                            text: "Something went Wrong Retry",
                            icon: "error"
                        });
                    });
                } else {
                    return;
                }
            });
        }

        function markAsGlobal(positionId) {
            if (confirm("Are you sure you want to mark this position as global?")) {
                $.ajax({
                    url: "{{ url('position-mark-global') }}", // Your Laravel route here
                    method: 'GET',
                    data: {
                        position_id: positionId
                    },
                    success: function(response) {
                        alert(response.message || "Position marked as global successfully!");
                        // Optionally reload page or update UI

                    },
                    error: function(xhr) {
                        alert("Something went wrong: " + xhr.responseText);
                    }
                });
            } else {
                // If user clicked "No"
                console.log("User canceled marking position as global.");
            }
        }
    </script>
    <script>
        function AddNewCandidate(position) {

            const loader = document.getElementById('loader-container');
            if (loader) loader.style.display = 'flex';
            setTimeout(() => {
                $.get("{{ url('add-new-candidate-model') }}", {
                        position
                    })
                    .done(function(response) {
                        $('#modal-section').html(response);
                        $('#rightModal').modal('show');
                        $('#rightModal')
                            .off('shown.bs.modal')
                            .on('shown.bs.modal', function() {
                                initCandidateModal();
                            });
                    })
                    .fail(function() {
                        alert('Failed to load candidate form');
                    })
                    .always(function() {
                        if (loader) loader.style.display = 'none';
                    });
            }, 50);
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

            //initCandidateValidation();
            initResumeParser();

            $('#stickytypeheader').css('position', 'static');

        }


        function initCandidateValidation() {
            if (!window.jQuery || !$.validator) {
                console.error('jQuery Validate not loaded');
                return;
            }
            if (!$.validator.methods.isTrue) {
                $.validator.addMethod("isTrue", function(value) {
                    if (!value) return false;
                    const today = new Date();
                    const dob = new Date(value);
                    let age = today.getFullYear() - dob.getFullYear();
                    return age >= 15;
                }, "Please enter a valid date of birth.");
            }
            if (!$.validator.methods.validName) {
                $.validator.addMethod("validName", function(value) {
                    return !/\d/.test(value);
                }, "Name cannot contain numbers.");
            }
            if ($("#createCandidate").data('validator')) {
                $("#createCandidate").validate().destroy();
            }

            $("#createCandidate").validate({
                rules: {
                    name: {
                        required: true,
                        validName: true
                    },
                    nationality: "required",
                    contact: {
                        required: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    source: "required",
                    notice_period: "required",
                    experience: "required",
                    salary_type: "required",
                    expected_salary: "required",
                    resume: "required",
                    "skills[]": {
                        required: true
                    },
                    education_type: "required",
                    education_year: "required",
                    gender: "required",
                    marital_status: "required",
                    relocate: "required",
                    communication: "required",
                    date_of_birth: {
                        isTrue: true
                    },
                    country: "required",
                    state: "required",
                    city: "required",
                    address: "required"
                },
                submitHandler: function(form) {
                    $('.disableBtnAfterSubmit').prop('disabled', true);
                    form.submit();
                }
            });
        }

        function initResumeParser() {
            const resumeInput = document.querySelector('#resume');
            if (!resumeInput) return; // modal not loaded yet

            const previewContainer = document.getElementById('resumePreview');
            const loader = document.getElementById('loader-container');

            // Prevent duplicate event binding
            resumeInput.onchange = null;

            // Convert date to yyyy-mm-dd
            function parseDateToYMD(dateStr) {
                if (!dateStr) return '';
                const cleaned = dateStr
                    .replace(/(\d+)(st|nd|rd|th)/gi, '$1')
                    .replace(',', '')
                    .trim();
                const d = new Date(cleaned);
                if (isNaN(d.getTime())) return '';
                return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2,
    '0')}-${String(d.getDate()).padStart(2, '0')}`;
            }

            resumeInput.addEventListener('change', async function(e) {

                const file = e.target.files[0];
                if (!file) return;

                if (file.size > 3 * 1024 * 1024) {
                    alert("File size exceeds 3MB");
                    return;
                }

                loader.style.display = 'block';

                // ✅ Preview PDF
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

                // ✅ Send to parser API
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

                    // ✅ Autofill fields
                    $('#name').val(parsed.full_name || '');

                    let contact = parsed.contact || '';
                    contact = contact.replace(/^(\+?0*91|\+1)[-\s]*/i, '').replace(/\D+/g, '');
                    $('#contact').val(contact);

                    $('#email').val(parsed.email || '');
                    $('#industry_type').val(parsed.industry || '');
                    $('#expected_salary').val(parsed.expected_salary || '');
                    $('#preffered_location').val(parsed.preferred_location || '');
                    $('[name="notice_period"]').val(parsed.notice_period_days || '');

                    // Experience
                    if (parsed.experience) {
                        $('#experience').val(parsed.experience.toLowerCase()).trigger('change');
                    } else if (Array.isArray(parsed.experience_details) &&
                        parsed.experience_details.length) {
                        $('#experience').val('yes').trigger('change');
                    } else {
                        $('#experience').val('no').trigger('change');
                    }

                    // Education
                    if (Array.isArray(parsed.education) && parsed.education.length) {
                        const edu = parsed.education[0];
                        $('#education_type').val(edu.education_type || '');
                        $('#education_name').val(edu.education_type || '');
                        $('#education_year').val(edu.education_year || '');
                    }

                    // Company
                    if (Array.isArray(parsed.experience_details) &&
                        parsed.experience_details.length) {
                        const exp = parsed.experience_details.at(-1);
                        $('#company_name').val(exp.company_name || '');
                        $('#designation').val(exp.role || '');
                        $('#last_company').val(exp.company_name || '');
                    }

                    $('#gender').val((parsed.gender || '').toLowerCase());
                    $('#marital_status').val((parsed.marital_status || '').toLowerCase());
                    $('#communication').val((parsed.communication || '').toLowerCase());
                    $('#date_of_birth').val(parseDateToYMD(parsed.date_of_birth));

                    // Languages
                    if (Array.isArray(parsed.languages)) {
                        parsed.languages.forEach(lang => {
                            $('#languange option[value="' + lang + '"]').prop('selected', true);
                        });
                        $('#languange').trigger('change');
                    }

                    // Skills
                    if (Array.isArray(parsed.skills)) {
                        const skills = $('#skills');
                        parsed.skills.forEach(skill => {
                            skills.append(new Option(skill, skill, true, true));
                        });
                        skills.trigger('change');
                    }

                    // Location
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
    </script>
    <script>
        window.getStateList = function() {
            return new Promise((resolve) => {
                const countryId = $('#country').val();

                if (!countryId) {
                    console.log("No country selected.");
                    resolve(true);
                    return;
                }

                console.log("Loading states for:", countryId);

                $.ajax({
                    url: "{{ url('get-state') }}/" + countryId,
                    type: "GET",
                    success: function(response) {
                        let stateSelect = $("#state");
                        stateSelect.empty().append('<option value="">Select State</option>');

                        $.each(response, function(id, name) {
                            stateSelect.append(`<option value="${id}">${name}</option>`);
                        });

                        console.log("States Loaded:", response);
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
                    console.log("No state selected.");
                    resolve(true);
                    return;
                }

                console.log("Loading cities for:", stateId);

                $.ajax({
                    url: "{{ url('get-city') }}/" + stateId,
                    type: "GET",
                    success: function(response) {
                        let citySelect = $("#city");
                        citySelect.empty().append('<option value="">Select City</option>');

                        $.each(response, function(id, name) {
                            citySelect.append(`<option value="${id}">${name}</option>`);
                        });

                        console.log("Cities Loaded:", response);
                        resolve(true);
                    },
                    error: function(xhr) {
                        console.error("Error loading cities:", xhr.responseText);
                        resolve(true);
                    }
                });
            });
        }

        // Auto bind on change
        $('#country').on('change', function() {
            getStateList();
        });
        $('#state').on('change', function() {
            getCityList();
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // ⭐ Auto-select India as default country
            const defaultCountry = "India";

            let indiaOption = $("#country option").filter(function() {
                return $(this).text().trim().toLowerCase() === defaultCountry.toLowerCase();
            }).first();

            if (indiaOption.length) {
                $("#country").val(indiaOption.val());
                console.log("Default Country Selected: India");

                // Load states for India
                getStateList().then(() => {
                    console.log("States for India loaded");
                });
            }

            // ⭐ Your existing fillLocation function
            window.fillLocation = async function(location) {
                if (!location) return;

                console.log("Filling Location:", location);

                $('#address').val(location.address || "");
                $('[name="postel_code"]').val(location.postal_code || "");

                // Match country
                let countryOption = $("#country option").filter(function() {
                    return $(this).text().trim().toLowerCase() === location.country.trim()
                        .toLowerCase();
                }).first();

                if (!countryOption.length) {
                    console.warn("Country not found:", location.country);
                    return;
                }

                $("#country").val(countryOption.val());
                console.log("Country Selected:", location.country);

                // Load states
                await getStateList();

                // Select state
                let stateOption = $("#state option").filter(function() {
                    return $(this).text().trim().toLowerCase() === location.state.trim()
                        .toLowerCase();
                }).first();

                if (!stateOption.length) {
                    console.warn("State not found:", location.state);
                    return;
                }
                $("#state").val(stateOption.val());
                console.log("State Selected:", location.state);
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
                console.log("City Selected:", location.city);
            };
        });

        $('#rightModal').on('shown.bs.modal', function() {
            $('#stickytypeheader').css('position', 'static');
        });
    </script>
@endsection
