@extends('master.master')
@section('title', 'Sync Attachments')
@section('content')
    <style>
        .label {
            font-size: 17px !important;
            color: #000 !important;
        }
    </style>

    <style id="CUSTOM_STYLE_TAG">
        .icon {
            width: 50px;
            height: 50px;
            background-color: #eee;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 39px
        }

        .form-control {
            display: flex;
            position: relative;
            border-color: rgba(14, 66, 140, 0.274);
            border-top-width: 1px !important;
            border-right-width: 1px !important;
            border-bottom-width: 1px !important;
            border-left-width: 1px !important;
            -webkit-border-top-left-radius: 5px !important;
            -moz-border-radius-topleft: 5px !important;
            border-top-left-radius: 5px !important;
            -webkit-border-top-right-radius: 5px !important;
            -moz-border-radius-topright: 5px !important;
            border-top-right-radius: 5px !important;
            -webkit-border-bottom-right-radius: 5px !important;
            -moz-border-radius-bottomright: 5px !important;
            border-bottom-right-radius: 5px !important;
            -webkit-border-bottom-left-radius: 5px !important;
            -moz-border-radius-bottomleft: 5px !important;
            border-bottom-left-radius: 5px !important;
            margin-top: 0px;
            height: 42px;
        }

        .badge-pending span {
            background-color: #fffbec;
            width: 90px;
            height: 33px;
            padding-bottom: 3px;
            border-radius: 5px;
            display: flex;
            color: #fed85d;
            justify-content: center;
            align-items: center;
            font-weight: 900;
            font-size: 13px;
        }

        .badge-green span {
            background-color: #ddffd5;
            width: 90px;
            height: 33px;
            padding-bottom: 3px;
            border-radius: 5px;
            display: flex;
            color: #4ecc2e;
            justify-content: center;
            align-items: center;
            font-weight: 900;
            font-size: 13px;
        }

        .badge-inqueue span {
            background-color: #fde7ff;
            width: 90px;
            height: 33px;
            padding-bottom: 3px;
            border-radius: 5px;
            display: flex;
            color: #b903cc;
            justify-content: center;
            align-items: center;
            font-weight: 900;
            font-size: 13px;
        }

        .badge-failed span {
            background-color: #ffdcdc;
            width: 90px;
            height: 33px;
            padding-bottom: 3px;
            border-radius: 5px;
            display: flex;
            color: #ff1414;
            justify-content: center;
            align-items: center;
            font-weight: 900;
            font-size: 13px;
        }

        .badge-notfound span {
            background-color: #dbfffd;
            width: 120px;
            height: 33px;
            padding-bottom: 3px;
            border-radius: 5px;
            display: flex;
            color: #12ded3;
            justify-content: center;
            align-items: center;
            font-weight: 900;
            font-size: 13px;
        }

        .badge-timeout span {
            background-color: #f1f1ef;
            color: #71706d;
            width: 90px;
            height: 33px;
            padding-bottom: 3px;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 900;
            font-size: 13px;
        }

        .progress {
            height: 10px;
            border-radius: 10px
        }

        .progress div {
            background-color: red
        }

        .text1 {
            font-size: 14px;
            font-weight: 600
        }

        .text2 {
            color: #a5aec0
        }

        .mail {
            font-weight: 600;
        }

        .ds {
            display: flex;
            width: 98%;
            justify-content: space-around;
        }

        input[type="text"] {
            font-size: 18px;

        }

        input[type="password"] {
            font-size: 22px;

        }

        .tempSubfrmWrapper .formSubInfoText {
            margin-top: 0px;
        }

        .tempHeadContBdr .frmTitle {
            font-family: Lato;
            font-size: 42px;
            color: #FFFFFF;
            font-style: normal;
            font-weight: 700
        }

        .tempHeadContBdr .frmDesc {
            font-family: Lato;
            font-size: 14px;
            color: #FFFFFF;
            font-style: normal;
            font-weight: 400
        }

        .formFieldWrapper>.tempFrmWrapper>.labelName,
        .formFieldWrapper>.tempFrmWrapper>.tempContDiv .labelName {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            color: #1a1816;
            font-style: normal;
            font-weight: 600
        }

        .tempSubfrmWrapper .labelName {
            font-family: Nunito;
            font-size: 15px;
            color: #222222;
            font-style: normal;
            font-weight: 400
        }


        .formPageHeader h2,
        .pTitle td {
            font-family: Nunito;
            font-size: 22px;
            color: #000000;
            font-style: normal;
            font-weight: 400
        }

        .next_previous {
            font-family: Nunito;
            font-size: 15px;
            color: #222222;
            font-style: normal;
            font-weight: 400
        }

        .sfCardDiv .lableText {
            font-family: Nunito;
            font-size: 13px;
            color: #666666;
            font-style: normal;
            font-weight: 400
        }

        .sfCardDiv .recordVal {
            font-family: Nunito;
            font-size: 13px;
            color: #444444;
            font-style: normal;
            font-weight: 400
        }

        .sfCardDiv .addEntryIconLabel {
            color: #24A68A;
        }

        @font-face {
            font-family: "Lato";
            font-weight: 400;
            font-style: normal;
            src: url("https://webfonts.zohowebstatic.com/latoregular/font.eot");
            src: url("https://webfonts.zohowebstatic.com/latoregular/font.woff2") format("woff2"),
                url("https://webfonts.zohowebstatic.com/latoregular/font.woff") format("woff"),
                url("https://webfonts.zohowebstatic.com/latoregular/font.ttf") format("truetype");
        }

        @font-face {
            font-family: "Nunito";
            font-weight: 400;
            font-style: normal;
            src: url("https://webfonts.zohowebstatic.com/nunitoregular/font.eot");
            src: url("https://webfonts.zohowebstatic.com/nunitoregular/font.woff2") format("woff2"),
                url("https://webfonts.zohowebstatic.com/nunitoregular/font.woff") format("woff"),
                url("https://webfonts.zohowebstatic.com/nunitoregular/font.ttf") format("truetype");
        }

        .formFieldWrapper>.tempFrmWrapper {
            margin: 14px 15px 5px 15px
        }

        .tempHeadContBdr {
            text-align: center
        }

        .tempHeadContBdr {
            background-image: none;
            background-color: #e66025
        }

        .subContWrap {
            background-image: none;
            margin-top: 40px;
            background-color: transparent
        }

        .submitColor {
            background-image: none;
            background-color: #e66025
        }

        .zfCusRadio .customRadioBtn,
        .zfCusCheckbox .customCheckBox {
            position: relative;
            margin: 0 0 0px 0;
            text-align: left;
            width: 40%;
            display: inline-block;
            padding-left: 0 !important;
            padding-right: 0;
            display: flex;
        }

        .modelone.cusMedium .customRadioBtn input[type="radio"]+.cusChoiceLabel:after {
            width: 10px;
            height: 10px;
            margin: 5px 0 0 2px;
            border-radius: 50%;
            border-width: 1px;
            left: 0;
            top: 0;
        }


        .switch {
            position: relative;
            bottom: 5px;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
        }

        input:checked+.slider {
            background-color: #e66025;
        }

        input:focus+.slider {
            box-shadow: 0 0 1px #e66025;
        }

        input:checked+.slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }

        .submitColor {
            padding: 12px 40px 12px 40px;
        }

        .submitColor {
            font-family: Tahoma, Geneva, sans-serif;
            font-size: 17px;
            color: #FFFFFF;
            font-style: normal;
            font-weight: 400;
        }

        .flex {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
        }

        .flex-col {
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
        }

        .stepFont {
            font-weight: 900;
        }

        .btn-sm {
            padding: 6px;
        }
    </style>



    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card" style="padding: 20px;">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">Email Synchronization</h4>
                        <button class="btn btn-light btn-sm">
                            <a data-bs-toggle="modal" data-bs-target="#myModal"><span class="btn-start text-info">
                                </span>Email Sync</a>
                        </button>
                    </div>
                    <table id="example" class="table table-striped">
                        <thead class="bgl bgl-dark">
                            <tr style="background-color: #fff !important; padding:20px !important;">
                                <th scope="col">
                                    <h6>S.No</h6>
                                </th>
                                <th scope="col">
                                    <h6>Email Id</h6>
                                </th>
                                <th scope="col">
                                    <h6>Status</h6>
                                </th>
                                <th scope="col">
                                    <h6>Date Range:</h6>
                                </th>
                                <th scope="col">
                                    <h6>Created At</h6>
                                </th>
                                <th scope="col">
                                    <h6>Action</h6>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sync_requests as $i => $sync_request)
                                <tr>
                                    <td>{{ ($sync_requests->currentPage() - 1) * $sync_requests->perPage() + ($i + 1) }}
                                    </td>

                                    <td class="text-danger">
                                        <h6>{{ $sync_request->email }}</h6>
                                    </td>
                                    <td>
                                        @if ($sync_request->status == 0)
                                            <div class="badge-pending"> <span>Pending</span> </div>
                                        @elseif($sync_request->status == 1)
                                            <div class="badge-green"> <span>Success</span> </div>
                                        @elseif($sync_request->status == 2)
                                            <div class="badge-inqueue"> <span>In Queue</span> </div>
                                        @elseif($sync_request->status == 3)
                                            <div class="badge-failed"> <span>Failed</span> </div>
                                        @elseif($sync_request->status == 4)
                                            <div class="badge-notfound"> <span>Data Not Found</span> </div>
                                        @elseif($sync_request->status == 5)
                                            <div class="badge-timeout"> <span>Time Out</span> </div>
                                        @endif
                                    </td>
                                    <td class="text-black">
                                        {{ date('M d,Y', strtotime($sync_request->from_date)) }} -
                                        {{--  {{ date('M d,Y', strtotime($sync_request->to_date)) }}  --}}
                                    </td>
                                    <td>
                                        <h6 class="text-primary">{{ date('M d,Y', strtotime($sync_request->created_at)) }}
                                        </h6>
                                    </td>
                                    <td class="text-black">
                                        @if (!empty($sync_request->candidate_ids))
                                            <a class="btn btn-success btn-sm"
                                                href="{{ url('candidate?sync_request_id=') . $sync_request->id }}"
                                                target="_blank">View
                                                Candidate</a>
                                       @elseif($sync_request->status == 1 && empty($sync_request->candidate_ids))
                                                <div class="btn btn-warning btn-sm" > <span>Already Exist</span> </div>
                                               
                                        @else
                                            <a class="btn btn-danger btn-sm"
                                                href="{{ url('delete_sync_request') . '/' . $sync_request->id }}">Delete
                                            </a>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $sync_requests->links() }}
                </div>
                <!-- The Modal -->
                <div class="modal mt-5" id="myModal">

                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">

                            <!-- Modal Header -->
                            <div class="modal-header">
                                <h4 class="modal-title">Email Sync Attachments </h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <!-- Modal body -->
                            <form action="{{ url('new_sync_email_attachments') }}" method="post" id="createClient"
                                enctype="multipart/form-data">@csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <label style="font-size: 17px; color:#000;">Enter Your Email *</label>
                                            <input class="form-control" type="email" placeholder="" name="email_address"
                                                id="email_address"
                                                value="{{ !empty($account_detail->email_address) ? $account_detail->email_address : '' }}"
                                                required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label style="font-size: 17px; color:#000;">Enter Your App Password *</label>
                                            <input class="form-control" type="password" placeholder="" id="app_password"
                                                name="app_password"
                                                value="{{ !empty($account_detail->app_password) ? $account_detail->app_password : '' }}"
                                                style="position: relative;" required>
                                            <a href="#" data-toggle="modal" data-target="#exampleModal"
                                                style="color: #fa753b;font-weight: 700;"><b>Steps to create App
                                                    Password</b></a>
                                        </div>
                                    </div>

                                    <div class="row">

                                        <label id="Radio-arialabel" class="labelName"><span
                                                style="font-size: 17px; color:#000;">Select
                                                Account Type :</span>
                                            <em class="important" aria-label="Required">*</em>
                                        </label>
                                        <div class="subFrmFieldsHidden subFrmFieldsHiddenCont" style="display:none"
                                            elemname="fieldHiddenDiv"><em><svg class="icon icon-Denied-1-01">
                                                    <use xlink:href="#icon-rules-denied-01"></use>
                                                </svg></em>
                                            <span>N/A</span>
                                        </div>

                                        <div class="tempContDiv" elemname="fieldContentDiv">
                                            <div class="overflow customRadioBtn" role="radiogroup"
                                                aria-labelledby="Radio-arialabel">
                                                <span class="multiAttType cusChoiceSpan">
                                                    <input aria-describedby="Radio-arialabel hint-Radio"
                                                        onmousedown="event.preventDefault();" type="radio" id="Radio_1"
                                                        name="account_type" elname="Radio" class="radioBtnType"
                                                        value="gmail" formula_val="" textassign_val=""
                                                        onchange="ZFLive.prefillFieldLabel(this); ZFLive.hideClosestFieldElemErrorDiv(this);"
                                                        {{ !empty($account_detail->account_type) && $account_detail->account_type == 'gmail' ? 'checked' : '' }}
                                                        required>
                                                    <label for="Radio_1" class="radioChoice cusChoiceLabel">
                                                        <div class="checker"></div><em
                                                            class="cusChoiceEm">Gmail</em>&nbsp;&nbsp;
                                                    </label>
                                                </span>
                                                <span class="multiAttType cusChoiceSpan"> <input
                                                        aria-describedby="Radio-arialabel hint-Radio"
                                                        onmousedown="event.preventDefault();" type="radio"
                                                        id="Radio_2" name="account_type" elname="Radio"
                                                        class="radioBtnType" value="zoho" formula_val=""
                                                        textassign_val=""
                                                        onchange="ZFLive.prefillFieldLabel(this); ZFLive.hideClosestFieldElemErrorDiv(this);"
                                                        {{ !empty($account_detail->account_type) && $account_detail->account_type == 'zoho' ? 'checked' : '' }}
                                                        required>
                                                    <label for="Radio_2" class="radioChoice cusChoiceLabel">
                                                        <div class="checker"></div><em class="cusChoiceEm">Zoho</em>
                                                    </label>
                                                </span>

                                                <div class="clearBoth"></div>
                                            </div>
                                            <p class="errorMessage" elname="error" id="error-Radio"></p>
                                        </div>
                                        <div class="clearBoth"></div>

                                        <div class="row" class="tempFrmWrapper name namelarge" elname="livefield-elem"
                                            comptype="7" needdata="true" id="Name-li" compname="Name"
                                            linkname="" isvisible="true" mandatory="true" page_no=""
                                            page_link_name="" regex_type="0" showlabel="true" counteruid="">
                                            <label class="labelName" for="SingleLine-arialabel">

                                                <span style="font-size: 17px; color:#000;">Want to save password for later
                                                    use ?
                                                </span>

                                                <label class="switch">
                                                    <input type="checkbox" name="want_to_save" id="want_to_save"
                                                        {{ !empty($account_detail) ? 'checked' : '' }} value="1">
                                                    <span class="slider round"></span>
                                                </label>

                                            </label><br><br>
                                            <label class="labelName" id="Name-arialabel">
                                                <span style="font-size: 17px; color:#000;">Select Date :</span>
                                                <em class="important" aria-hidden="true">*</em>
                                            </label>

                                            <div class="subFrmFieldsHidden subFrmFieldsHiddenCont" style="display:none"
                                                elemname="fieldHiddenDiv"><em><svg class="icon icon-Denied-1-01">
                                                        <use xlink:href="#icon-rules-denied-01"></use>
                                                    </svg></em>
                                                <span>N/A</span>
                                            </div><br>
                                            <div class="tempContDiv twoType" elemname="fieldContentDiv">
                                                <div class="nameWrapper">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <span elname="compEachElem">
                                                                <span class="sr-only" elname="ariaReqSpan"
                                                                    id="ariarequired-Name0">Required</span>
                                                                <input type="date" name="date" id="date"
                                                                    class="form-control" placeholder="From date" required>
                                                            </span><br>
                                                        </div>
                                                        {{--  <div class="col-sm-6">
                                                            <span elname="compEachElem">
                                                                <span class="sr-only" elname="ariaReqSpan"
                                                                    id="ariarequired-Name1">Required</span>
                                                                <input type="date" name="to_date" id="to_date"
                                                                    class="form-control" placeholder="From date" required>
                                                            </span>
                                                        </div>
                                                        <div class="clearBoth"></div>  --}}
                                                    </div>
                                                    <p class="errorMessage" elname="error" id="error-Name"></p>
                                                </div>
                                                <div class="clearBoth"></div>

                                            </div>
                                        </div>

                                    </div>
                                    <!-- Modal footer -->
                                    <div class="modal-footer">
                                        <button class=" btn btn-primary fmSmtButton submitColor  submitWrapper"
                                            type="submit"><em>Sync
                                                Attachments</em></button>
                                    </div>
                            </form>

                        </div>
                    </div>
                </div>

                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title" id="exampleModalLabel"
                                    style="font-size: 15px;font-weight: 700;color: #fc8d5c;">
                                    <b>Steps To Create App Password</b>
                                </h2>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <h5 class="heading" style="font-weight: 700;">Zoho-</h5></br>
                                <ul>
                                    <p>1) Login to your zoho account.</p>
                                    <p>2) In your mail dashbord from right corner click on <b
                                            class="stepFont">Settings</b>.</p>
                                    <p>3) Now from left sidebar at the last you will found <b class="stepFont">Mail
                                            Accounts</b>
                                        option.
                                    </p>
                                    <p>4) After clicking it you will find 5 option. Click on <b class="stepFont">IMAP</b>.
                                    </p>
                                    <p>5) Scroll down little after that you will found one checkbox <b
                                            class="stepFont">IMAP
                                            Access</b>.
                                    </p>
                                    <p>6) Select this checkbox and click on<b class="stepFont">Save</b>.</p>
                                    <p>7) From top right corener click on <b class="stepFont">My Profile</b>.</p>
                                    <p>8) Click on <b class="stepFont">My Account</b>.</p>
                                    <p>9) From Left sidebar click on <b class="stepFont">Security</b> >> <b
                                            class="stepFont">App
                                            Passwords</b>.</p>
                                    <p>10) Click on <b class="stepFont">Generate New Password</b>.</p>
                                    <p>11) Enter any name of your choice (like "Sync attachment" etc).</p>
                                    <p>12) Now you will find your App password. Just copy it and paste it in <b
                                            class="stepFont">App
                                            Password</b> feild in the form of software</p>

                                </ul>
                                <h5 class="heading" style="font-weight: 700;">Google-</h5></br>
                                <ul>
                                    <p>1) Login to your google account.</p>
                                    <p>2) Go to <b class="stepFont">Manage your Google Account</b>.</p>
                                    <p>3) Select <b class="stepFont">Security</b>.</p>
                                    <p>4) Under <b class="stepFont">How you sign in to Google, </b>click on <b
                                            class="stepFont">2-Step
                                            Verification. </b>Scroll down to the end, select <b class="stepFont">App
                                            Passwords</b>. You
                                        may need to <b class="stepFont">Sign In</b>. If you don’t have this option, it
                                        might be
                                        because:
                                        a. 2-Step Verification is not set up for your account.
                                        b. 2-Step Verification is only set up for security keys.
                                        c. Your account is through work, school, or other organization.
                                        d. You turned on Advanced Protection.</p>
                                    <p>5) At the bottom, choose <b class="stepFont">Select app</b> and choose the app you
                                        using and
                                        then <b class="stepFont">Select device</b class="stepFont"> and choose the device
                                        you’re using
                                        and then <b class="stepFont">Generate</b>.</p>
                                    <p>6) Copy <b class="stepFont">App Password</b> and paste it in <b
                                            class="stepFont">App
                                            Password</b> feild in the form of software</p>
                                    <p>7) Tap Done.</p>
                                </ul>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    const togglePassword = document.querySelector('#togglePassword');
                    const password = document.querySelector('#app_password');

                    togglePassword.addEventListener('click', function(e) {
                        // toggle the type attribute
                        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                        password.setAttribute('type', type);
                        // toggle the eye slash icon
                        this.classList.toggle('mdi-eye-off');
                    });
                </script>
                <script src="https://kit.fontawesome.com/d31220f8d2.js" crossorigin="anonymous"></script>
                </section>


            </div>
        </div>
    </div>
@endsection
