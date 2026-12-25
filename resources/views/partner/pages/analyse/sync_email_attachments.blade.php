@extends('partner_master.master')
@section('title', 'Sync Attachments')
@section('content')

    {{-- ======================================================================
        EMAIL SYNCHRONIZATION  —  OPENUP WHITE THEME + ANIMATION
        - palette: primary #3F3EED, teal #33B89F, amber #F6A609, navy #083A5E.
        - All logic preserved: $sync_requests table (serial already
          pagination-aware), status badges (0-5), action branches
          (View Candidate / Already Exist / Delete), pagination links,
          #myModal sync form (action new_sync_email_attachments, @csrf, all
          fields/names/IDs, gmail/zoho radios + ZFLive onchange, want_to_save
          switch, date), #exampleModal app-password steps.
        - FIX: added the #togglePassword button the existing script expects
          (previously missing -> threw a JS error).
    ======================================================================= --}}

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">

    <style>
        :root {
            --op-primary: #3F3EED;
            --op-teal: #33B89F;
            --op-amber: #F6A609;
            --op-navy: #083A5E;
            --op-body: #5A6574;
            --op-border: #E8E8FA;
            --op-soft: #F7F7FF;
            --op-danger: #FF4C61;
            --op-radius: 16px;
            --op-shadow: 0 14px 36px -26px rgba(8, 58, 94, .55);
        }

        .op-sync,
        .op-sync * { font-family: "Space Grotesk", sans-serif !important; }

        .op-sync {
            padding-top: 5.5rem;
            color: var(--op-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
            min-height: 100%;
        }
        .op-sync h1, .op-sync h2, .op-sync h3, .op-sync h4, .op-sync h5, .op-sync h6 { color: var(--op-navy); }

        @keyframes opFade { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
        .op-anim { opacity: 0; animation: opFade .6s cubic-bezier(.2,.7,.3,1) forwards; }

        /* ---------- header ---------- */
        .op-sync-head {
            position: relative; overflow: hidden; border-radius: 20px;
            padding: 26px 32px; margin-bottom: 22px;
            display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap;
            background:
                radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 24px 48px -28px rgba(63, 62, 237, .8);
        }
        .op-sync-head::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .5; mix-blend-mode: overlay;
        }
        .op-sync-head h4 { color: #fff; margin: 0 0 4px; font-size: 22px; font-weight: 600; position: relative; z-index: 2; }
        .op-sync-head p { color: rgba(255,255,255,.85); margin: 0; font-size: 13px; position: relative; z-index: 2; }
        .op-btn-new {
            position: relative; z-index: 2; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;
            background: #fff; color: var(--op-primary); padding: 11px 20px; border-radius: 10px;
            font-weight: 600; font-size: 14px; text-decoration: none; transition: .3s; border: none;
        }
        .op-btn-new:hover { color: var(--op-primary); transform: translateY(-2px); box-shadow: 0 14px 24px -14px rgba(0,0,0,.4); }

        /* ---------- table ---------- */
        .op-table-card { background: #fff; border: 1px solid var(--op-border); border-radius: var(--op-radius); box-shadow: var(--op-shadow); overflow: hidden; }
        .op-table-scroll { overflow-x: auto; }
        table#example.op-table { width: 100%; border-collapse: collapse; margin: 0; }
        .op-table thead th { background: var(--op-navy) !important; color: #fff; font-weight: 500; font-size: 12.5px; text-transform: uppercase; letter-spacing: .4px; padding: 14px 18px; text-align: left; white-space: nowrap; }
        .op-table thead th h6 { color: #fff !important; margin: 0; font-size: 12.5px; font-weight: 500; }
        .op-table tbody td { padding: 13px 18px; font-size: 14px; color: var(--op-navy); border-bottom: 1px solid #eef0f7; vertical-align: middle; }
        .op-table tbody td h6 { margin: 0; font-size: 14px; font-weight: 600; }
        .op-table tbody tr { transition: background .2s; }
        .op-table tbody tr:hover { background: var(--op-soft); }
        .op-table tbody tr:last-child td { border-bottom: none; }
        .op-table .text-danger h6 { color: var(--op-danger) !important; }
        .op-table .text-primary { color: var(--op-primary) !important; }

        /* ---------- status badges (kept class names, restyled) ---------- */
        .badge-pending span, .badge-green span, .badge-inqueue span,
        .badge-failed span, .badge-notfound span, .badge-timeout span {
            width: auto; min-width: 92px; height: 30px; padding: 0 14px; border-radius: 20px;
            display: inline-flex; justify-content: center; align-items: center; font-weight: 600; font-size: 12.5px;
        }
        .badge-pending span  { background: rgba(246,166,9,.16); color: #c98605; }
        .badge-green span    { background: rgba(62,183,94,.14); color: #2fa14a; }
        .badge-inqueue span  { background: rgba(185,3,204,.10); color: #b903cc; }
        .badge-failed span   { background: rgba(255,76,97,.14); color: var(--op-danger); }
        .badge-notfound span { min-width: 120px; background: rgba(18,222,211,.14); color: #0bb4ab; }
        .badge-timeout span  { background: #eef0f7; color: #6b7787; }

        /* ---------- action buttons ---------- */
        .op-act { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 600; text-decoration: none; transition: .25s; border: 1px solid transparent; cursor: pointer; }
        .op-act-green  { background: rgba(62,183,94,.12); color: #2fa14a; }
        .op-act-green:hover  { background: #2fa14a; color: #fff; }
        .op-act-amber  { background: rgba(246,166,9,.16); color: #c98605; }
        .op-act-danger { background: rgba(255,76,97,.12); color: var(--op-danger); }
        .op-act-danger:hover { background: var(--op-danger); color: #fff; }

        /* ---------- pagination ---------- */
        .op-pagination { padding: 16px 18px; }
        .op-pagination .pagination { margin: 0; gap: 6px; display: flex; flex-wrap: wrap; }
        .op-pagination .page-item .page-link { border: 1px solid var(--op-border); color: var(--op-navy); border-radius: 8px !important; min-width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 500; background: #fff; box-shadow: none; }
        .op-pagination .page-item.active .page-link { background: var(--op-primary); border-color: var(--op-primary); color: #fff; }
        .op-pagination .page-item .page-link:hover { background: var(--op-soft); color: var(--op-primary); }
        .op-pagination .page-item.disabled .page-link { color: #c2c9d4; background: #fafbff; }

        /* ---------- modal styling ---------- */
        .op-sync .modal-content { border: none; border-radius: 18px; overflow: hidden; box-shadow: 0 30px 70px -30px rgba(8,58,94,.6); }
        .op-sync .modal-header {
            background: linear-gradient(115deg, #2b2ad6, #3F3EED 60%, #6a6aff); border: none; padding: 18px 24px;
        }
        .op-sync .modal-header .modal-title, .op-sync .modal-header h2, .op-sync .modal-header h4 { color: #fff !important; font-weight: 600; }
        .op-sync .modal-header .btn-close { filter: brightness(0) invert(1); opacity: .9; }
        .op-sync .modal-header .close { color: #fff; opacity: .9; background: none; border: none; font-size: 22px; }
        .op-sync .modal-body { padding: 24px; }
        .op-sync .modal-footer { border-top: 1px solid var(--op-border); padding: 16px 24px; }

        /* ---- modern animated modal ---- */
        .op-sync .modal-header { display: flex; align-items: center; gap: 14px; }
        .op-modal-icon {
            width: 46px; height: 46px; border-radius: 13px; flex-shrink: 0;
            background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.4);
            display: flex; align-items: center; justify-content: center; color: #fff; font-size: 19px;
        }
        .op-modal-titles .modal-title { line-height: 1.2; }
        .op-modal-titles small { display: block; color: rgba(255,255,255,.82); font-weight: 400; font-size: 12px; margin-top: 2px; }

        /* spring open / smooth close */
        .op-sync .modal.op-modal-anim .modal-dialog {
            transform: translateY(34px) scale(.92);
            opacity: 0;
            transition: transform .45s cubic-bezier(.34, 1.56, .64, 1), opacity .3s ease;
        }
        .op-sync .modal.op-modal-anim.show .modal-dialog {
            transform: none;
            opacity: 1;
        }
        /* staggered field entrance once modal is shown */
        @keyframes opFieldIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
        .op-sync .modal.op-modal-anim.show .modal-body > .row { opacity: 0; animation: opFieldIn .5s ease forwards; }
        .op-sync .modal.op-modal-anim.show .modal-body > .row:nth-of-type(1) { animation-delay: .12s; }
        .op-sync .modal.op-modal-anim.show .modal-body > .row:nth-of-type(2) { animation-delay: .22s; }
        .op-sync .modal.op-modal-anim.show .modal-footer { opacity: 0; animation: opFieldIn .5s ease forwards; animation-delay: .3s; }

        .op-sync label, .op-sync .labelName { color: var(--op-navy) !important; font-weight: 600; font-size: 14px !important; }
        .op-sync .modal-body .form-control {
            height: 46px !important; border: 1px solid var(--op-border) !important; border-radius: 10px !important;
            padding: 0 14px !important; font-size: 15px !important; color: var(--op-navy); background: #fff; transition: .2s; margin-top: 6px;
        }
        .op-sync .modal-body input[type="date"].form-control { font-size: 14px !important; }
        .op-sync .modal-body .form-control:focus { border-color: var(--op-primary) !important; box-shadow: 0 0 0 4px rgba(63,62,237,.12) !important; }

        .op-pass-wrap { position: relative; }
        #togglePassword { position: absolute; right: 14px; top: 40px; cursor: pointer; color: var(--op-body); font-size: 16px; z-index: 4; }
        #togglePassword:hover { color: var(--op-primary); }
        .op-applink { color: #fa753b; font-weight: 700; font-size: 13px; display: inline-block; margin-top: 8px; }

        /* radios as selectable chips */
        .op-sync .customRadioBtn { display: flex; gap: 14px; flex-wrap: wrap; margin-top: 8px; }
        .op-sync .cusChoiceSpan { position: relative; width: auto; display: inline-flex; }
        .op-sync .cusChoiceSpan input[type="radio"] { position: absolute; opacity: 0; }
        .op-sync .cusChoiceLabel {
            display: inline-flex; align-items: center; gap: 8px; cursor: pointer; margin: 0;
            border: 1.5px solid var(--op-border); background: #fff; border-radius: 12px; padding: 10px 20px;
            font-weight: 600; color: var(--op-navy); transition: .2s;
        }
        .op-sync .cusChoiceLabel .checker { width: 16px; height: 16px; border-radius: 50%; border: 2px solid #c7cbe0; transition: .2s; }
        .op-sync .cusChoiceSpan input[type="radio"]:checked + .cusChoiceLabel { border-color: var(--op-primary); background: rgba(63,62,237,.06); color: var(--op-primary); }
        .op-sync .cusChoiceSpan input[type="radio"]:checked + .cusChoiceLabel .checker { border-color: var(--op-primary); background: var(--op-primary); box-shadow: inset 0 0 0 3px #fff; }
        .op-sync .cusChoiceEm { font-style: normal; }

        /* toggle switch (recolored) */
        .switch { position: relative; display: inline-block; width: 52px; height: 28px; vertical-align: middle; bottom: 0; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; inset: 0; background: #ccc; transition: .4s; }
        .slider:before { position: absolute; content: ""; height: 22px; width: 22px; left: 3px; bottom: 3px; background: #fff; transition: .4s; }
        input:checked + .slider { background: var(--op-primary); }
        input:focus + .slider { box-shadow: 0 0 1px var(--op-primary); }
        input:checked + .slider:before { transform: translateX(24px); }
        .slider.round { border-radius: 34px; }
        .slider.round:before { border-radius: 50%; }

        .submitColor, .op-sync .submitColor {
            background: linear-gradient(115deg, #2b2ad6, #3F3EED 60%, #6a6aff) !important;
            border: none !important; border-radius: 10px !important; padding: 12px 34px !important;
            font-size: 15px !important; font-weight: 600 !important; color: #fff !important; transition: .3s;
        }
        .submitColor:hover { transform: translateY(-2px); box-shadow: 0 16px 30px -16px rgba(63,62,237,.85); }
        .submitColor em { font-style: normal; }

        .op-steps h5 { color: var(--op-navy); font-weight: 700; margin: 14px 0 8px; }
        .op-steps p { font-size: 13.5px; color: var(--op-body); margin: 0 0 8px; line-height: 1.6; }
        .stepFont { color: var(--op-navy); font-weight: 700; }
    </style>

    <div class="content-body op-sync">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">

                {{-- ============ HEADER ============ --}}
                <div class="op-sync-head op-anim" style="animation-delay:.02s">
                    <div>
                        <h4>Email Synchronization</h4>
                        <p>Sync attachments from your mailbox and turn them into candidates.</p>
                    </div>
                    <a class="op-btn-new" data-bs-toggle="modal" data-bs-target="#myModal">＋ Email Sync</a>
                </div>

                {{-- ============ TABLE ============ --}}
                <div class="op-table-card op-anim" style="animation-delay:.08s">
                    <div class="op-table-scroll">
                        <table id="example" class="op-table">
                            <thead>
                                <tr>
                                    <th scope="col"><h6>S.No</h6></th>
                                    <th scope="col"><h6>Email Id</h6></th>
                                    <th scope="col"><h6>Status</h6></th>
                                    <th scope="col"><h6>Date Range</h6></th>
                                    <th scope="col"><h6>Created At</h6></th>
                                    <th scope="col"><h6>Action</h6></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sync_requests as $i => $sync_request)
                                    <tr>
                                        <td>{{ ($sync_requests->currentPage() - 1) * $sync_requests->perPage() + ($i + 1) }}</td>

                                        <td class="text-danger"><h6>{{ $sync_request->email }}</h6></td>

                                        <td>
                                            @if ($sync_request->status == 0)
                                                <div class="badge-pending"><span>Pending</span></div>
                                            @elseif($sync_request->status == 1)
                                                <div class="badge-green"><span>Success</span></div>
                                            @elseif($sync_request->status == 2)
                                                <div class="badge-inqueue"><span>In Queue</span></div>
                                            @elseif($sync_request->status == 3)
                                                <div class="badge-failed"><span>Failed</span></div>
                                            @elseif($sync_request->status == 4)
                                                <div class="badge-notfound"><span>Data Not Found</span></div>
                                            @elseif($sync_request->status == 5)
                                                <div class="badge-timeout"><span>Time Out</span></div>
                                            @endif
                                        </td>

                                        <td class="text-black">
                                            {{ date('M d,Y', strtotime($sync_request->from_date)) }} -
                                            {{ date('M d,Y', strtotime($sync_request->to_date)) }}
                                        </td>

                                        <td><h6 class="text-primary">{{ date('M d,Y', strtotime($sync_request->created_at)) }}</h6></td>

                                        <td class="text-black">
                                            @if (!empty($sync_request->candidate_ids))
                                                <a class="op-act op-act-green"
                                                    href="{{ url('candidate?sync_request_id=') . $sync_request->id }}"
                                                    target="_blank">View Candidate</a>
                                            @elseif($sync_request->status == 1 && empty($sync_request->candidate_ids))
                                                <span class="op-act op-act-amber">Already Exist</span>
                                            @else
                                                <a class="op-act op-act-danger"
                                                    href="{{ url('delete_sync_request') . '/' . $sync_request->id }}">Delete</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="op-pagination">
                        {{ $sync_requests->links() }}
                    </div>
                </div>

                {{-- ============ EMAIL SYNC MODAL ============ --}}
                <div class="modal fade op-modal-anim mt-5" id="myModal">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="op-modal-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
                                <div class="op-modal-titles">
                                    <h4 class="modal-title">Email Sync Attachments</h4>
                                    <small>Connect a mailbox to import attachments as candidates</small>
                                </div>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i></button>
                            </div>

                            <form action="{{ url('new_sync_email_attachments') }}" method="post" id="createClient"
                                enctype="multipart/form-data">@csrf
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <label>Enter Your Email *</label>
                                            <input class="form-control" type="email" name="email_address" id="email_address"
                                                value="{{ !empty($account_detail->email_address) ? $account_detail->email_address : '' }}" required>
                                        </div>
                                        <div class="col-sm-6 op-pass-wrap">
                                            <label>Enter Your App Password *</label>
                                            <input class="form-control" type="password" id="app_password" name="app_password"
                                                value="{{ !empty($account_detail->app_password) ? $account_detail->app_password : '' }}" required>
                                            <i class="fa-solid fa-eye" id="togglePassword"></i>
                                            <a href="#" data-toggle="modal" data-target="#exampleModal" class="op-applink">
                                                <b>Steps to create App Password</b>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <label id="Radio-arialabel" class="labelName">
                                            Select Account Type : <em class="important" aria-label="Required">*</em>
                                        </label>

                                        <div class="tempContDiv" elemname="fieldContentDiv">
                                            <div class="overflow customRadioBtn" role="radiogroup" aria-labelledby="Radio-arialabel">
                                                <span class="multiAttType cusChoiceSpan">
                                                    <input aria-describedby="Radio-arialabel hint-Radio"
                                                        onmousedown="event.preventDefault();" type="radio" id="Radio_1"
                                                        name="account_type" elname="Radio" class="radioBtnType" value="gmail"
                                                        formula_val="" textassign_val=""
                                                        onchange="ZFLive.prefillFieldLabel(this); ZFLive.hideClosestFieldElemErrorDiv(this);"
                                                        {{ !empty($account_detail->account_type) && $account_detail->account_type == 'gmail' ? 'checked' : '' }} required>
                                                    <label for="Radio_1" class="radioChoice cusChoiceLabel">
                                                        <div class="checker"></div><em class="cusChoiceEm">Gmail</em>
                                                    </label>
                                                </span>
                                                <span class="multiAttType cusChoiceSpan">
                                                    <input aria-describedby="Radio-arialabel hint-Radio"
                                                        onmousedown="event.preventDefault();" type="radio" id="Radio_2"
                                                        name="account_type" elname="Radio" class="radioBtnType" value="zoho"
                                                        formula_val="" textassign_val=""
                                                        onchange="ZFLive.prefillFieldLabel(this); ZFLive.hideClosestFieldElemErrorDiv(this);"
                                                        {{ !empty($account_detail->account_type) && $account_detail->account_type == 'zoho' ? 'checked' : '' }} required>
                                                    <label for="Radio_2" class="radioChoice cusChoiceLabel">
                                                        <div class="checker"></div><em class="cusChoiceEm">Zoho</em>
                                                    </label>
                                                </span>
                                                <div class="clearBoth"></div>
                                            </div>
                                            <p class="errorMessage" elname="error" id="error-Radio"></p>
                                        </div>

                                        <div class="tempFrmWrapper name namelarge mt-3" elname="livefield-elem"
                                            comptype="7" needdata="true" id="Name-li" compname="Name" linkname=""
                                            isvisible="true" mandatory="true" page_no="" page_link_name="" regex_type="0"
                                            showlabel="true" counteruid="">

                                            <label class="labelName d-flex align-items-center gap-2" for="want_to_save" style="gap:10px;">
                                                <span>Want to save password for later use?</span>
                                                <label class="switch mb-0">
                                                    <input type="checkbox" name="want_to_save" id="want_to_save"
                                                        {{ !empty($account_detail) ? 'checked' : '' }} value="1">
                                                    <span class="slider round"></span>
                                                </label>
                                            </label>

                                            <label class="labelName mt-3 d-block" id="Name-arialabel">
                                                Select Date : <em class="important" aria-hidden="true">*</em>
                                            </label>

                                            <div class="tempContDiv twoType" elemname="fieldContentDiv">
                                                <div class="nameWrapper">
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <input type="date" name="date" id="date" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <p class="errorMessage" elname="error" id="error-Name"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button class="btn fmSmtButton submitColor submitWrapper" type="submit">
                                        <em>Sync Attachments</em>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ============ APP PASSWORD STEPS MODAL ============ --}}
                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title" id="exampleModalLabel"><b>Steps To Create App Password</b></h2>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body op-steps">
                                <h5>Zoho</h5>
                                <p>1) Login to your Zoho account.</p>
                                <p>2) In your mail dashboard, from the right corner click on <b class="stepFont">Settings</b>.</p>
                                <p>3) From the left sidebar, at the end you will find <b class="stepFont">Mail Accounts</b>.</p>
                                <p>4) After clicking it you will find 5 options. Click on <b class="stepFont">IMAP</b>.</p>
                                <p>5) Scroll down a little, you will find a checkbox <b class="stepFont">IMAP Access</b>.</p>
                                <p>6) Select this checkbox and click on <b class="stepFont">Save</b>.</p>
                                <p>7) From top right corner click on <b class="stepFont">My Profile</b>.</p>
                                <p>8) Click on <b class="stepFont">My Account</b>.</p>
                                <p>9) From left sidebar click on <b class="stepFont">Security</b> &raquo; <b class="stepFont">App Passwords</b>.</p>
                                <p>10) Click on <b class="stepFont">Generate New Password</b>.</p>
                                <p>11) Enter any name of your choice (like "Sync attachment" etc).</p>
                                <p>12) Now you will find your App password. Copy it and paste it in the <b class="stepFont">App Password</b> field in the form.</p>

                                <h5>Google</h5>
                                <p>1) Login to your Google account.</p>
                                <p>2) Go to <b class="stepFont">Manage your Google Account</b>.</p>
                                <p>3) Select <b class="stepFont">Security</b>.</p>
                                <p>4) Under <b class="stepFont">How you sign in to Google</b>, click on <b class="stepFont">2-Step Verification</b>. Scroll to the end and select <b class="stepFont">App Passwords</b>. You may need to <b class="stepFont">Sign In</b>. If you don't have this option, it might be because: a. 2-Step Verification is not set up; b. it is only set up for security keys; c. your account is through work/school/organization; d. you turned on Advanced Protection.</p>
                                <p>5) At the bottom, choose <b class="stepFont">Select app</b>, choose the app, then <b class="stepFont">Select device</b> and choose the device, then <b class="stepFont">Generate</b>.</p>
                                <p>6) Copy the <b class="stepFont">App Password</b> and paste it in the <b class="stepFont">App Password</b> field in the form.</p>
                                <p>7) Tap Done.</p>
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

                    if (togglePassword && password) {
                        togglePassword.addEventListener('click', function(e) {
                            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                            password.setAttribute('type', type);
                            // swap eye icon
                            this.classList.toggle('fa-eye');
                            this.classList.toggle('fa-eye-slash');
                            this.classList.toggle('mdi-eye-off');
                        });
                    }
                </script>
                  <script src="https://kit.fontawesome.com/66f2518709.js" crossorigin="anonymous"></script>

            </div>
        </div>
    </div>
@endsection