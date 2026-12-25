@extends('master.master')
@section('title', 'Email To Hr')
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .cardView {
        width: 97.5%;
        background: white;
        margin: 0 auto;
        padding: 1.5% 1.4%;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
    }

    .managerCards {
        width: 23.3%;
        border: 1px solid #f2f3f9;
        display: flex;
        flex-direction: column;
        border-radius: 20px;
        align-items: center;
        box-shadow: 2px 3px 6px #e4e4e6a1;
        justify-content: center;
        position: relative;
        overflow: hidden;
        padding-bottom: 14px;
        margin: 26px auto;
    }

    .managerCards2 {
        width: 23%;
        border: 1px solid #bbd7c6;
        display: flex;
        flex-direction: column;
        border-radius: 20px;
        align-items: center;
        box-shadow: 2px 3px 6px #e4e4e6a1;
        justify-content: center;
        position: relative;
        margin: 26px auto;
    }




    .nameAndProfile {
        width: 90%;
        /* border: 1px solid blue; */
        display: flex;
        align-items: center;
        justify-content: start;
        margin: 6% 0;
        padding-left: 3%;
    }

    .userImg {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #917237;
    }

    .userImg2 {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #379137;
    }

    .userImg3 {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #895c4c;
    }

    .userImg img {
        width: 100%;
        object-fit: cover;
        height: 100%;
    }

    .userImg2 img {
        width: 100%;
        object-fit: cover;
        height: 100%;
    }

    .userImg3 img {
        width: 100%;
        object-fit: cover;
        height: 100%;
    }

    .userImg4 {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #b5b61d;
    }

    .userImg4 img {
        width: 100%;
        object-fit: cover;
        height: 100%;
    }

    .restData {
        width: 90%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: start;
        margin: 0% 0;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        padding: 4% 6%;
        background: #d3f1da;
    }


    .restData2 {
        width: 90%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: start;
        margin: 0% 0;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        padding: 4% 6%;
        background: #f0f1d3;
    }

    .restData3 {
        width: 90%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: start;
        margin: 0% 0;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        padding: 4% 6%;
        background: #d3daf1;
    }

    .restData4 {
        width: 90%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: start;
        margin: 0% 0;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        padding: 4% 6%;
        background: #f6e5ea;
    }

    .restData5 {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: start;
        margin: 0% 0;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
        /* border-radius: 20px; */
        padding: 4% 6%;
        padding-bottom: 0%;
        background: #fbe9dc;
    }

    .UserName {
        margin-left: 12px;
    }

    .UserName h3 {
        font-size: 0.9rem;
        margin: 2px 0;
        font-family: "Poppins", sans-serif;
    }

    .UserName p {
        font-size: 0.8rem;
        color: black;
        font-weight: 400;
        margin: 2px 0;
        font-family: "Poppins", sans-serif;
    }

    .imgCreater {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        overflow: hidden;
        margin-right: 10px;
        border: 2px solid white;
    }

    .imgCreater img {
        width: 100%;
        object-fit: cover;
        height: 100%;
    }

    .userDetail {
        width: 100%;
    }

    .numberIcon {
        margin: 2px 0;
        color: black;
        font-size: 0.85rem;
        padding-top: 3px;
        font-family: "Poppins", sans-serif;
    }

    .emailIcon {
        margin: 2px 0;
        color: black;
        font-size: 0.85rem;
        padding-top: 3px;
        margin-bottom: 4px;
        font-family: "Poppins", sans-serif;
    }

    .createdOn {
        width: 100%;
        margin: 10px 0;
        display: flex;
        flex-direction: column;
        align-items: start;
        justify-content: center;
    }

    .createdDate {
        margin: 0 0;
        background: #ffffff;
        width: 100%;
        text-align: center;
        height: 30px;
        display: flex;
        border-radius: 30px;
        color: black;
        align-items: center;
        justify-content: center;
        font-weight: 500;
        font-size: 0.85rem;
        font-family: "Poppins", sans-serif;
    }

    .CreatedBy {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 5%;
    }

    .CreatedBy p {
        width: 80%;
        margin: 2px 0;
        color: black;
        font-size: 0.85rem;
        font-weight: 500;
        font-family: "Poppins", sans-serif;
    }

    .FontIcon {
        font-weight: 900;
        color: #171625ff;
        font-size: 0.8rem;
        margin-right: 4px;
    }

    .fa-clock {
        font-weight: 900;
        margin-right: 4px;
    }

    .checkSign {
        position: absolute;
        top: 8%;
        right: 6%;
    }

    .checkSign i {
        font-size: 1.3rem;
        color: #2f6d3a;
    }

    .checkSign2 {
        position: absolute;
        top: 8%;
        right: 6%;
    }

    .checkSign2 i {
        font-size: 1.3rem;
        color: #787a3d;
    }

    .checkSign3 {
        position: absolute;
        top: 8%;
        right: 6%;
    }

    .checkSign3 i {
        font-size: 1.3rem;
        color: #2d3650;
    }

    .checkSign4 {
        position: absolute;
        top: 8%;
        right: 6%;
    }

    .checkSign4 i {
        font-size: 1.3rem;
        color: #84374e;
    }

    .checkSign5 {
        position: absolute;
        top: 8%;
        right: 6%;
    }

    .checkSign5 i {
        font-size: 1.3rem;
        color: #945430;
    }


    .CreatedBy span {
        margin-right: 3px;
    }

    .CreatedBy span i {
        font-size: 0.8rem;
        margin-right: 3px;
    }

    /* #fbede5 */




    .checkbox:checked {
        background: #5da862 !important;
        border-color: none;
    }

    .checkbox {
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
        background: #dcdcde;
        border-radius: 50%;
        font-size: 13px !important;
        height: 22px !important;
        margin: 0;
        margin-left: auto;
        display: flex;
        flex: none;
        outline: none;
        position: relative;
        transition: all 0.2s;
        width: 22px !important;
        align-items: center;
        justify-content: center;
    }

    .checkbox:after {
        border: 2px solid #fff;
        border-top: 0;
        border-left: 0;
        content: "";
        display: block;
        height: 0.87em !important;
        /* left: 38% !important; */
        position: absolute;
        top: 17% !important;
        transform: rotate(45deg);
        width: 0.45em !important;
    }

    .checkbox {
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
        background: #dcdcde;
        border-radius: 50%;
        font-size: 13px !important;
        height: 22px !important;
        margin: 0;
        margin-left: auto;
        display: flex;
        flex: none;
        outline: none;
        position: relative;
        transition: all 0.2s;
        width: 22px !important;
        align-items: center;
        justify-content: center;
    }
    .bulk-email-btn{
        background: white;
    padding: 12px 18px;
    color: black !important;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    margin: 0;
    }
    .bulk-email-btn a{
        color: black !important;
        margin: 0;
        font-size: 16px;
    }
</style>


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="content-body">
    <div class="container-fluid">

        <div class="row p-3">
            <div class="col-sm-12 bg-primary text-light d-flex justify-content-between align-items-center"
                style="border-radius: 3px;">
                <div>
                    <h4 class="text-1 mb-1 text-dark p-3 mb-0 text-white">
                        Mail To Hr - {{ count($candidates) }}
                    </h4>
                </div>
                <div>
                    <h4 class="bulk-email-btn">

                        <a href="{{url('bulk-emails')}}" class="text-white text-decoration-none">
                            Email List  <i class="fa-solid fa-hand-point-up" style="color: #28292a; padding-left: 6px;"></i>
                        </a>
                    </h4>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if (!$app_password_exist || empty($app_password_exist->email_address) ||
        empty($app_password_exist->app_password))
        <script>
            Swal.fire({
                title: "App Password Verification Required!",
                text: "Please generate your app password and verify your email before continuing. If already generated, kindly verify the existing details and click the “Save Data” button once.",
                icon: "warning",
                confirmButtonText: "Go to Generate App Password",
                allowOutsideClick: false, // prevent closing by clicking outside
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('generate-app-password') }}";
                }
            });
        </script>
        @endif

        <div class="col-xl-12 col-lg-12">
            <form action="{{ url('manager-wise-candidate') }}" method="post" enctype="multipart/form-data">@csrf
                <div class="card p-4">

                    <div class="row mt-3">

                        <div class="col-sm-10">
                            <label>Position List / Client / Location</label>
                            <select id="positionSelect" name="positions[]" class="form-control" multiple>
                                @foreach ($positions as $position)
                                <option value="{{ $position->id }}"
                                    data-client="{{ optional($position->findClientGet)->name ?? '-' }}"
                                    data-location="{{ $position->locations ?? '-' }}"
                                    data-user="{{ optional($position->findUserData)->name ?? '-' }}" {{
                                    in_array($position->id, (array) $selectedPosition ?? []) ? 'selected' : '' }}>
                                    {{ ucfirst($position->position_name) }}
                                </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-sm-1 mt-4">
                            <button type="submit" class="btn btn-primary btn-sm">Search</button>
                        </div>

                        <div class="col-sm-1 mt-4">
                            <a href="{{ url('manager-wise-candidate') }}" class="btn btn-primary btn-sm">Reset</a>
                        </div>

                    </div>
                </div>
            </form>

            <div class="card col-12">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div class="col-3">
                        <h4>Candidate List View</h4>
                    </div>

                    <div class="col-6 position-relative">
                        <input type="text" id="searchCandidate" class="form-control ps-5"
                            placeholder="Search by name, email, or mobile">
                        <i class="fa fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    </div>



                    <div class="col-3 " style="display: flex;
                        justify-content: flex-end;">
                        <span class="btn custom-btn btn-success" id="select_all" onclick="selects()">Select
                            All</span>
                        &nbsp;
                        <!-- <span class="btn custom-btn btn-secondary collapse" id="sendMail" onclick="bulkEmailToHr()">Send Email To HR</span> -->
                         <span class="btn custom-btn btn-secondary collapse" id="sendMail" onclick="openCandidatePreview()">Review Batch Headers</span>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-lg-12 ">
            <div class="row" id="resultList">
                @include('bulk-email-to-hr.searchResult')
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).on('keyup', '#searchCandidate', function () {
        let query = $(this).val().trim();
        let selectedPosition = $('#positionSelect').val();

        if (query.length < 1) {
            $.ajax({
                url: "{{ url('manager-wise-candidate') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    positions: selectedPosition
                },
                beforeSend: function () {
                    $('#resultList').html(
                        '<div class="text-center p-3">Loading previous candidates...</div>');
                },
                success: function (data) {
                    let html = $(data).find('#resultList').html();
                    $('#resultList').html(html);
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    $('#resultList').html(
                        '<div class="text-danger p-3">Error loading candidates.</div>');
                }
            });
            return;
        }

        $.ajax({
            url: "{{ url('search-candidates') }}",
            type: "GET",
            data: {
                query: query,
                selectedPosition: selectedPosition
            },
            beforeSend: function () {
                $('#resultList').html('<div class="text-center p-3">Searching...</div>');
            },
            success: function (data) {
                $('#resultList').html(data);
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                $('#resultList').html('<div class="text-danger p-3">Something went wrong.</div>');
            }
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="modal fade mt-5" id="bulkEmailToHr" style="margin-top:0px !important"></div>
<div class="modal fade mt-5" id="email_status"></div>
<div class="modal fade mt-5" id="candidatePreviewModal" style="margin-top:0px !important"></div>

<script>
    $(document).ready(function () {
        $('#positionSelect').select2({
            placeholder: 'Select positions',
            allowClear: true,
            matcher: function(params, data) {
                // If there are no search terms, return all of the data
                if ($.trim(params.term) === '') {
                    return data;
                }
                // Do not display the item if there is no 'text' property
                if (typeof data.text === 'undefined') {
                    return null;
                }
                // `params.term` should be the term that is used for searching
                // `data.text` is the text that is displayed for the data object
                let term = params.term.toLowerCase();
                let text = data.text.toLowerCase();
                let client = $(data.element).data('client') ? $(data.element).data('client').toLowerCase() : '';
                let location = $(data.element).data('location') ? $(data.element).data('location').toLowerCase() : '';
                let user = $(data.element).data('user') ? $(data.element).data('user').toLowerCase() : '';
                // Check if the term matches the text, client, location, or user
                if (text.indexOf(term) > -1 || client.indexOf(term) > -1 || location.indexOf(term) > -1 || user.indexOf(term) > -1) {
                    return data;
                }
                // Return `null` if the term should not be displayed
                return null;
            },

            templateResult: function (data) {
                if (!data.id) return data.text;

                let client = $(data.element).data('client');
                const location = $(data.element).data('location') || '-';
                const user = $(data.element).data('user') || '-';
                const position = data.text.trim();

                if (!client || client === 'null' || client === '-') {
                    client = 'Client';
                }

                return $(`
                <span>
                    ${position} [ <strong>${client}</strong> - ${location} - ${user} ]
                </span>
            `);
            },

            templateSelection: function (data) {
                if (!data.id) return data.text;

                let client = $(data.element).data('client');
                const location = $(data.element).data('location') || '-';
                const user = $(data.element).data('user') || '-';
                const position = data.text.trim();

                if (!client || client === 'null' || client === '-') {
                    client = 'Client';
                }

                return $(`
                <span>
                    ${position} [ ${client} - ${location} - ${user} ]
                </span>
            `);
            }
        });
    });

    let count = 1;
    let arrayOfIds = [];

    function selectedCandidate(e) {
        if (e.checked) {
            arrayOfIds.push(e.value);
            document.querySelector('#sendMail').classList.remove('collapse');
        } else {
            arrayOfIds = arrayOfIds.filter(item => item !== e.value);
            if (arrayOfIds.length === 0) {
                document.querySelector('#sendMail').classList.add('collapse');
            }
        }

    }

    function selects() {
        const ele = document.getElementsByName('chk');
        const btn = document.querySelector('#select_all');

        if (count === 1) {
            btn.innerHTML = "Deselect All";
            btn.classList.remove('btn-success');
            btn.classList.add('btn-primary');
            document.querySelector('#sendMail').classList.remove('collapse');

            arrayOfIds = [];
            for (let i = 0; i < ele.length; i++) {
                if (ele[i].type === 'checkbox') {
                    ele[i].checked = true;
                    arrayOfIds.push(ele[i].value);
                }
            }
            count = 0;
        } else {
            btn.innerHTML = "Select All";
            btn.classList.remove('btn-primary');
            btn.classList.add('btn-success');
            document.querySelector('#sendMail').classList.add('collapse');

            for (let i = 0; i < ele.length; i++) {
                if (ele[i].type === 'checkbox') ele[i].checked = false;
            }
            arrayOfIds = [];
            count = 1;
        }
    }

    function bulkEmailToHr() {
        var candidateIds = arrayOfIds;
        $(".candidateCard input[type=checkbox]:checked").each(function () {
            candidateIds.push(this.value);
        });

        if (candidateIds.length === 0) {
            alert("Please select candidates");
            return false;
        }

        $.get("{{ url('bulk-email-to-hr-sidebar') }}", {
            candidateIds: candidateIds,
        }, function (response) {
            $('#candidatePreviewModal').modal('hide');
            $('#bulkEmailToHr').html(response);
            $('#bulkEmailToHr').modal('show');
        });
    }


    function emailStatus(url) {
        $.get(url, function (rs) {
            $('#email_status').html(rs);
            $('#email_status').modal('show');
        });
    }

    function openCandidatePreview() {
        if (arrayOfIds.length === 0) {
            alert("Please select candidates");
            return;
        }

        $('#candidatePreviewModal').html('<tr><td colspan="2">Loading...</td></tr>');

        $.get("{{ url('bulk-batch-header-update') }}", {
            candidateIds: arrayOfIds
        }, function (response) {
            $('#candidatePreviewModal').html(response);
            $('#candidatePreviewModal').modal('show');
        });
    }

</script>

@endsection
