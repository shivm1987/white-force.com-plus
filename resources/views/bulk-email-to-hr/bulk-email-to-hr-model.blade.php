<link rel="stylesheet" href="{{ url('assets/css/dashboard-res.css') }}">
<!-- Quill Editor CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Philosopher:ital,wght@0,400;0,700;1,400;1,700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    body {
        font-family: "Poppins", sans-serif;
    }

    .modal-content {
        border-radius: 15px 15px 0px 0px !important;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-bottom: 1px solid whitesmoke !important;
        border: white !important;
    }

    .mail-input input {
        padding: 5px 0px;
        width: 100%;
        height: auto;
        border: none;
        /* border-bottom: 1px solid gray; */
        font-size: .875rem;
        font-weight: 400;
        letter-spacing: 0;
        line-height: 1.25rem;
    }

    .mail-input {
        display: flex;
        border-bottom: 1px solid #e4e2e2ab;
        gap: 15px;
        padding: 8px 15px;
        align-items: center;
    }

    .mail-input span {
        color: #26252df5;
        font-size: 14.5px;
        font-weight: 500;
    }

    /* .subject-input {} */

    .message-input textarea {
        width: 100%;
        height: 200px;
        border: none;
        /* border-bottom: 1px solid gray; */
        font-size: .875rem;
        font-weight: 400;
        letter-spacing: 0;
        line-height: 1.25rem;
    }

    .footer-option {
        display: flex;
        gap: 20px;
        align-items: center;
        justify-content: center;
    }

    /*
    form {
        height: 77%;
    } */

    .modal-footer {
        /* position: absolute !important;
        bottom: 0% !important;
        right: 0% !important; */
        padding: 1rem 0.875rem !important;
        display: flex;
        justify-content: space-between !important;
    }

    .footer-option button {
        font-size: 16px;
        width: 100px;
        background: #0b57d0;
        border: 1px solid #0b57d0;
        border-radius: 52px;
    }

    .footer-option button:hover {
        background: #0b57d0;
        border: 1px solid #0b57d0;
    }

    .modal-header {
        /* height: 9%; */
        border-radius: 10px 10px 0px 0px;
    }

    .email-container {
        position: relative;
        width: 100%;
        /* border: 1px solid #ddd; */
        /* padding: 5px; */
        border-radius: 6px;
        /* min-height: 40px; */
        display: flex;
        align-items: center;
        flex-wrap: wrap;
    }

    .email-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
    }

    .email-tag {
        background: #ffffff;
        border: 1px solid #e0e0e0;
        padding: 8px 8px;
        gap: 10px;
        border-radius: 20px;
        font-size: 12px;
        display: flex;
        align-items: center;
    }

    .email-tag i {
        margin-left: 6px;
        cursor: pointer;
    }

    .email-input {
        border: none;
        outline: none;
        flex: 1;
        min-width: 120px;
    }

    .suggestions {
        width: fit-content;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #ddd;
        border-radius: 6px;
        margin: 0;
        padding: 0;
        list-style: none;
        display: none;
        height: auto;
        overflow-y: auto;
        z-index: 999;
    }

    .suggestions li {
        padding: 8px 10px;
        cursor: pointer;
    }

    .suggestions li:hover {
        background: #f1f1f1;
    }

    .suggestions img {
        width: 28px;
        height: 28px;
        border-radius: 50%;
    }

    .email-tag img {
        width: 22px;
        height: 22px;
        border-radius: 50%;
    }
</style>

<style>
    .toolbar {
        /* position: fixed;
        z-index: 999999999999;
        bottom: 18%;
        left: 45%;
        transform: translateX(-50%); */
        border: 1px solid #e6f0ff;
        font-family: "Poppins", sans-serif;
        display: flex;
        flex-wrap: nowrap;
        /* gap: 12px; */
        justify-content: space-evenly;
        padding: 8px 14px;
        background: #e6f0ff;
        border-radius: 40px;
        max-width: 70%;
        width: calc(100% - 160px);
        box-sizing: border-box;
    }

    .toolbar button,
    .toolbar select,
    .toolbar input[type="color"] {
        padding: 6px 10px;
        border: 1px solid transparent;
        background: #e6f0ff;
        cursor: pointer;
        white-space: nowrap;
    }

    .toolbar button:hover,
    .toolbar select:hover,
    .toolbar input[type="color"]:hover {
        color: blue;
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .toolbar {
            bottom: 6%;
            width: calc(100% - 80px);
            max-width: 760px;
        }
    }

    /* On small screens, make toolbar sticky inside modal and full-width */
    @media (max-width: 576px) {
        .toolbar {
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            transform: none;
            bottom: auto;
            width: 100%;
            border-radius: 0;
            padding: 8px;
            gap: 8px;
            overflow-x: auto;
            white-space: nowrap;
        }
    }

    #editor {
        font-family: "Poppins", sans-serif;
        /* margin-top: 10px; */
        /* height: 283px; */
        /* border: 1px solid #ccc; */
        padding: 10px;
        overflow-y: auto;
        color: black;
    }

    .text-color,
    .highlighter {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* editor base */
    #editor {
        position: relative;
        /* for ::before placement */
        min-height: 70px;
        /* max-height: 400px; */
        /* border: 1px solid #ccc; */
        padding: 10px;
        overflow-y: auto;
        background: #fff;
        outline: none;
    }

    /* placeholder shown when .empty is present */
    #editor.empty::before {
        content: attr(data-placeholder);
        position: absolute;
        left: 12px;
        top: 10px;
        color: #9aa0a6;
        pointer-events: none;
        white-space: pre-wrap;
        /* allows multi-line placeholder if needed */
    }

    /* optional: make placeholder smaller when focused (visual nicety) */
    #editor:focus.empty::before {
        opacity: 0.8;
    }

    .toolbar button.active {
        background: #cadefb;
        color: #000000;
    }

    .align-dropdown {
        position: relative;
        display: inline-block;
    }

    .align-toggle {
        background: #fff;
        border: 1px solid #ccc;
        padding: 6px 10px;
        border-radius: 4px;
        cursor: pointer;
    }

    .align-menu {
        display: none;
        position: absolute;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 6px;
        top: -400%;
        left: 0;
        padding: 5px;
        box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.2);
        z-index: 20;
    }

    .align-menu button {
        width: 100%;
        display: block;
        border: none;
        background: none;
        padding: 6px;
        cursor: pointer;
    }

    .align-menu button:hover {
        background: #f1f1f1;
    }

    .align-menu button.active {
        background: #cadefb;
        color: #000000;
    }

    #editor ul li {
        list-style: disc !important;
        color: black;
    }

    #editor ol li {
        list-style: auto !important;
        color: black;
    }

    /* Default bullets */
    #editor ul {
        list-style-type: disc;
        /* • bullets */
        padding-left: 25px;
    }

    /* Circle bullets */
    #editor ul.circle {
        list-style-type: circle;
        /* ○ bullets */
    }

    /* Square bullets */
    #editor ul.square {
        list-style-type: square;
        /* ▪ bullets */
    }

    /* Ordered list types */
    #editor ol {
        list-style-type: decimal;
        /* 1,2,3 */
        padding-left: 25px;
    }

    #editor ol.lower-alpha {
        list-style-type: lower-alpha;
        /* a,b,c */
    }

    #editor ol.upper-roman {
        list-style-type: upper-roman;
        /* I, II, III */
    }

    #editor.empty::before {
        content: attr(data-placeholder);
        color: #999;
        pointer-events: none;
    }

    .text-color input,
    .highlighter input {
        width: 15px;
        height: 15px;
        padding: 0 !important;
        border: 1px solid #ffffff;
    }

    .text-color label,
    .highlighter label {
        color: #1c1c1d;
        font-size: 0.85rem;
    }

    #editor p,
    #editor h3,
    #editor h2,
    #editor h1 {
        margin: 0;
    }

    .form-control {
        background: #e9eef6 !important;
    }

    .form-control:focus {
        border-color: #e9eef6 !important;
    }

    .modal.show .modal-dialog {
        transform: none;
        height: 90vh;
    }

    .modal-title {
        font-size: 1rem;
        letter-spacing: normal;
        font-weight: 600;
        margin-bottom: 0;
        line-height: 1.5;
    }

    .modal-content {
        height: 100%;
    }

    .modal-header {
        background-color: #f2f6fc;
    }

    .modal-footer {
        display: flex;
        flex-wrap: wrap;
        flex-shrink: 0;
        align-items: center;
        justify-content: end;
        padding: 0.75rem;
        /* border-top: 1px solid #EEEEEE; */
        border-bottom-right-radius: calc(0.3rem - 1px);
        border-bottom-left-radius: calc(0.3rem - 1px);
    }

    .modal-fullscreen .modal-content {
        height: 100%;
        border: 0;
        border-radius: 10px !important;
    }

    .mt-5 {
        background: #00000033;
        /* margin-top: 3rem !important; */
    }

    [data-sidebar-style="full"][data-layout="vertical"] .menu-toggle .deznav {
        width: 6%;
        overflow: visible;
        position: absolute;
    }

    .modal-body {
        padding: 0 1rem !important;
    }
</style>

<div class="modal-dialog modal-xl" id="bulkEmailModal">

    <div class="modal-content">

        <div class="modal-header">
            <h4 class="modal-title">Bulk Email To Hr</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <!-- <form action="{{ url('bulk-email-to-hr') }}" method="POST" enctype="multipart/form-data">@csrf -->
        <div class="modal-body"
            style="max-height: calc(100vh - 200px); overflow-y: auto; border-radius:10px; height: 100%;">

            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            @if (session('showAppPasswordAlert'))
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'App Password Missing!',
                    text: 'Please set your Zoho email address and app password before sending bulk emails.',
                    confirmButtonText: 'OK'
                });
            </script>
            @endif

            <div class="email-inputs">
                <div class="mail-input">
                    <span>To</span>
                    <div class="email-container">
                        <div class="email-tags">
                            <input type="text" class="email-input" id="email_to" name="email_to" autocomplete="off">
                        </div>
                        <ul class="suggestions"></ul>
                    </div>
                </div>


                <div class="mail-input">
                    <span>CC</span>
                    <div class="email-container">
                        <div class="email-tags">
                            <input type="text" class="email-input" id="cc" name="cc" autocomplete="off">
                        </div>

                        <ul class="suggestions"></ul>
                    </div>
                </div>

                <div class="subject-input mail-input">
                    <!-- <span>Subject</span> -->
                    <input type="text" placeholder="Subject" name="subject" id="subject">
                </div>

                <!-- text font mail  -->
                <div style="position: relative;">

                    <!-- data-placeholder="Type from  here..." -->
                    <div id="editor" contenteditable="true" class="empty">
                        <div class="">
                            <div class="aHl"></div>
                            <div id=":1gh" tabindex="-1"></div>
                            <div id=":1g8" class="ii gt"
                                jslog="20277; u014N:xr6bB; 1:WyIjdGhyZWFkLWE6ci02MTc3MTAwNjg2OTA0MTMxMjc3Il0.; 4:WyIjbXNnLWE6ci02NTM4OTk0Njc0NTY2NzEyNTY2IixudWxsLG51bGwsbnVsbCwxLDAsWzEsMCwwXSwxMywxMTcsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLDEsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsbnVsbCxudWxsLG51bGwsMCwwXQ..">
                                <div id=":1g7" class="a3s aiL ">
                                    <div dir="ltr">
                                        <div class="adM">
                                            <br clear="all">
                                        </div>
                                        <div>
                                            <div dir="ltr" class="gmail_signature" data-smartmail="gmail_signature" style="margin-top:10%">
                                                <p style="font-size: 18px;  font-weight: 600;  padding-left: 10px;">Regards,</p>
                                                <div dir="ltr">
                                                    <table  style="color:rgb(25,28,43);font-family:Mulish,sans-serif;font-size:16px;direction:ltr;border-collapse:collapse">
                                                        <tbody>
                                                            <tr>
                                                                <td style="font-size:0px;height:12px;line-height:0px">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    <table cellpadding="0" cellspacing="0" border="0"
                                                                        width="100%" style="width:600px">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>
                                                                                    <table cellpadding="0"
                                                                                        cellspacing="0"
                                                                                        style="border-collapse:collapse;line-height:1.15">
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td
                                                                                                    style="height:1px;width:133px;vertical-align:top;padding:0.01px 1px">
                                                                                                    <table
                                                                                                        cellpadding="0"
                                                                                                        cellspacing="0"
                                                                                                        style="border-collapse:collapse">
                                                                                                        <tbody>
                                                                                                            <tr>
                                                                                                                <td
                                                                                                                    style="vertical-align:top;padding:0.01px 1px 0.01px 0.01px;width:133px;text-align:center">
                                                                                                                    <img border="0" src="{{ $user->profile_image }}" height="133" width="133" alt="photo" style="width:133px;vertical-align:middle;border-radius:4px;height:133px;border:0px;display:block" class="CToWUd" data-bit="iit">
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                </td>
                                                                                                <td valign="top"
                                                                                                    style="padding:0.01px 0.01px 0.01px 14px;vertical-align:top">
                                                                                                    <table
                                                                                                        cellpadding="0"
                                                                                                        cellspacing="0"
                                                                                                        style="border-collapse:collapse">
                                                                                                        <tbody>
                                                                                                            <tr>
                                                                                                                <td
                                                                                                                    style="font-size:18px;padding-bottom:14px">
                                                                                                                    <p
                                                                                                                        style="margin:0.1px;line-height:21.6px">
                                                                                                                        <span><span
                                                                                                                                style="font-family:Arial;font-weight:bold;color:rgb(25,32,44);letter-spacing:0px">{{ $user->name }}</span></span><span><br><span
                                                                                                                                style="font-family:Arial;font-size:13px;font-weight:bold;color:rgb(25,32,44)"><span>{{ $user->designation }}</span><span>,<span>
                                                                                                                                    </span></span></span></span><span><span
                                                                                                                                style="font-family:Arial;font-size:13px;font-weight:bold;color:rgb(25,32,44)">White Force Group</span></span>
                                                                                                                    </p>
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    style="vertical-align:bottom">
                                                                                                                    <table
                                                                                                                        cellpadding="0"
                                                                                                                        cellspacing="0"
                                                                                                                        align="right"
                                                                                                                        style="border-collapse:collapse">
                                                                                                                        <tbody>
                                                                                                                            <tr>
                                                                                                                                <td height="0"
                                                                                                                                    style="padding:0.01px 0.01px 14px 50px">
                                                                                                                                    <table
                                                                                                                                        border="0"
                                                                                                                                        cellpadding="0"
                                                                                                                                        cellspacing="0">
                                                                                                                                        <tbody>
                                                                                                                                            <tr>
                                                                                                                                                <td align="left"
                                                                                                                                                    style="padding-right:6px;text-align:center;padding-top:0px">
                                                                                                                                                    <p
                                                                                                                                                        style="margin:1px">
                                                                                                                                                        <a href="https://www.facebook.com/thewhiteforce"
                                                                                                                                                            rel="nofollow noreferrer"
                                                                                                                                                            style="color:rgb(30,144,250)"
                                                                                                                                                            target="_blank"
                                                                                                                                                            data-saferedirecturl="https://www.google.com/url?q=https://www.facebook.com/thewhiteforce&amp;source=gmail&amp;ust=1753187668493000&amp;usg=AOvVaw1GQu73mmHhzI3oI2ZuDpv8"><img
                                                                                                                                                                width="24"
                                                                                                                                                                height="24"
                                                                                                                                                                src="https://ci3.googleusercontent.com/meips/ADKq_NbcN7ePdmDyvpUD3YzqcwDR3jwkyj1FpIQbDicbHSeRPV79b7RXOggBVYxiiTzDnkPRt50d_ITe-b3lqOiF8-bgupLINMgAXSkJBYz7wMXZlnY1iQ=s0-d-e1-ft#https://gifo.srv.wisestamp.com/s/fb/19202C/48/0/background.png"
                                                                                                                                                                border="0"
                                                                                                                                                                alt="facebook"
                                                                                                                                                                style="float:left;border:none"
                                                                                                                                                                class="CToWUd"
                                                                                                                                                                data-bit="iit"></a>
                                                                                                                                                    </p>
                                                                                                                                                </td>
                                                                                                                                                <td align="left"
                                                                                                                                                    style="padding-right:6px;text-align:center;padding-top:0px">
                                                                                                                                                    <p
                                                                                                                                                        style="margin:1px">
                                                                                                                                                        <a href="https://www.instagram.com/whiteforcegroup/"
                                                                                                                                                            rel="nofollow noreferrer"
                                                                                                                                                            style="color:rgb(30,144,250)"
                                                                                                                                                            target="_blank"
                                                                                                                                                            data-saferedirecturl="https://www.google.com/url?q=https://www.instagram.com/whiteforcegroup/&amp;source=gmail&amp;ust=1753187668493000&amp;usg=AOvVaw0t2j7xNoAnzmOUPdFzF1Q4"><img
                                                                                                                                                                width="24"
                                                                                                                                                                height="24"
                                                                                                                                                                src="https://ci3.googleusercontent.com/meips/ADKq_NYAd6tgwZe7pS4pt1CsRlZClo-1MWaJFnJPrZcIlCKKANe6EptLfXNaq0b0wRUFTG_f6rcT1O7Zq7LWc5MsomjziFtvTfh0BwTjo75k_tUWtmfc07t7=s0-d-e1-ft#https://gifo.srv.wisestamp.com/s/inst/19202C/48/0/background.png"
                                                                                                                                                                border="0"
                                                                                                                                                                alt="instagram"
                                                                                                                                                                style="float:left;border:none"
                                                                                                                                                                class="CToWUd"
                                                                                                                                                                data-bit="iit"></a>
                                                                                                                                                    </p>
                                                                                                                                                </td>
                                                                                                                                                <td align="left"
                                                                                                                                                    style="padding-right:6px;text-align:center;padding-top:0px">
                                                                                                                                                    <p
                                                                                                                                                        style="margin:1px">
                                                                                                                                                        <a href="https://www.linkedin.com/company/68198091/admin/dashboard/"
                                                                                                                                                            rel="nofollow noreferrer"
                                                                                                                                                            style="color:rgb(30,144,250)"
                                                                                                                                                            target="_blank"
                                                                                                                                                            data-saferedirecturl="https://www.google.com/url?q=https://www.linkedin.com/company/68198091/admin/dashboard/&amp;source=gmail&amp;ust=1753187668493000&amp;usg=AOvVaw3-LcMCbInabLUECUWUuW1a"><img
                                                                                                                                                                width="24"
                                                                                                                                                                height="24"
                                                                                                                                                                src="https://ci3.googleusercontent.com/meips/ADKq_NZNkRLaY8-MOckratu-vDetZgVTs4le8d8-jvu_TPBvdz_EWKpKxvcino6f8VXZaSQ3Of0YH4c8VqxwqIrbxyoMQ6-Aptj5hsupu6ilBkUzjQxiJA=s0-d-e1-ft#https://gifo.srv.wisestamp.com/s/ld/19202C/48/0/background.png"
                                                                                                                                                                border="0"
                                                                                                                                                                alt="linkedin"
                                                                                                                                                                style="float:left;border:none"
                                                                                                                                                                class="CToWUd"
                                                                                                                                                                data-bit="iit"></a>
                                                                                                                                                    </p>
                                                                                                                                                </td>
                                                                                                                                            </tr>
                                                                                                                                        </tbody>
                                                                                                                                    </table>
                                                                                                                                </td>
                                                                                                                            </tr>
                                                                                                                        </tbody>
                                                                                                                    </table>
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td colspan="2"
                                                                                                                    style="padding:0.01px 0.01px 14px;border-bottom:2px solid rgb(33,33,33);border-top:2px solid rgb(33,33,33)">
                                                                                                                    <table
                                                                                                                        cellpadding="0"
                                                                                                                        cellspacing="0"
                                                                                                                        style="border-collapse:collapse;width:427.913px">
                                                                                                                        <tbody>
                                                                                                                            <tr>
                                                                                                                                <td nowrap=""
                                                                                                                                    width="278"
                                                                                                                                    height="0"
                                                                                                                                    style="height:0px;padding-top:14px;width:278px;font-family:Arial">
                                                                                                                                    <p
                                                                                                                                        style="margin:1px;line-height:12.87px;font-size:13px">
                                                                                                                                        <span><span><img
                                                                                                                                                    src="https://ci3.googleusercontent.com/meips/ADKq_NZKQCLLImGe85b-RgRVHQV7sKsGqz79M3AeuxhZMDkt-gxOtt2WsoHcS7V2zhJDcIGWDRtfJ5YSdMdEJGQEJkSNHO_R2h_oNNLYJJX9c5M=s0-d-e1-ft#https://gifo.srv.wisestamp.com/s/rfp3/19202C/26/trans.png"
                                                                                                                                                    width="13"
                                                                                                                                                    alt="icon"
                                                                                                                                                    style="line-height:15.6px;width:13px"
                                                                                                                                                    class="CToWUd"
                                                                                                                                                    data-bit="iit">
                                                                                                                                                <a href="tel:{{ $user->contact }}"
                                                                                                                                                    rel="nofollow noreferrer"
                                                                                                                                                    style="color:rgb(30,144,250);text-decoration:unset"
                                                                                                                                                    target="_blank"><span
                                                                                                                                                        style="line-height:15.6px;color:rgb(25,32,44)">{{ $user->contact }}</span></a></span><span><span
                                                                                                                                                    style="display:inline">
                                                                                                                                                </span><img
                                                                                                                                                    src="https://ci3.googleusercontent.com/meips/ADKq_NbxCYQevVtC_0ARhyhbc9FvjCk2YWv5O3K40GjjeiIx0XYhheeufrawCXPmRtDIPQZjcsSZfNNavpD1lhgWMgfUSod7b9dS9UwV_FBQ-lA=s0-d-e1-ft#https://gifo.srv.wisestamp.com/s/rfw1/19202C/26/trans.png"
                                                                                                                                                    width="13"
                                                                                                                                                    alt="icon"
                                                                                                                                                    style="line-height:15.6px;width:13px"
                                                                                                                                                    class="CToWUd"
                                                                                                                                                    data-bit="iit">
                                                                                                                                                <a href="https://www.white-force.com/"
                                                                                                                                                    rel="nofollow noreferrer"
                                                                                                                                                    style="color:rgb(30,144,250);text-decoration:unset"
                                                                                                                                                    target="_blank"
                                                                                                                                                    data-saferedirecturl="https://www.google.com/url?q=https://www.white-force.com/&amp;source=gmail&amp;ust=1753187668493000&amp;usg=AOvVaw0pI4X8uPoNgE_McXvetbXA"><span
                                                                                                                                                        style="line-height:15.6px;color:rgb(25,32,44)">www.white-force.<wbr>com</span></a></span></span>
                                                                                                                                    </p>
                                                                                                                                </td>
                                                                                                                            </tr>
                                                                                                                            <tr>
                                                                                                                                <td nowrap=""
                                                                                                                                    width="205"
                                                                                                                                    height="0"
                                                                                                                                    style="height:0px;padding-top:8px;width:205px;font-family:Arial">
                                                                                                                                    <p
                                                                                                                                        style="margin:1px;line-height:12.87px;font-size:13px">
                                                                                                                                        <span><img
                                                                                                                                                src="https://ci3.googleusercontent.com/meips/ADKq_Nbw5Qn6hn-k-MzsSlwi4o0uChyPfoVXLNRO7wmPvGwuctXPi0ibbjROEPleAkTXspR5YaSOFj3PesdDDTIBAMJJ9Lna6H6vKjiv8-4Prbik=s0-d-e1-ft#https://gifo.srv.wisestamp.com/s/rfem1/19202C/26/trans.png"
                                                                                                                                                width="13"
                                                                                                                                                alt="icon"
                                                                                                                                                style="line-height:15.6px;width:13px"
                                                                                                                                                class="CToWUd"
                                                                                                                                                data-bit="iit">
                                                                                                                                            <a href="mailto:{{ $user->email }}"
                                                                                                                                                rel="nofollow noreferrer"
                                                                                                                                                style="color:rgb(30,144,250);text-decoration:unset"
                                                                                                                                                target="_blank"><span
                                                                                                                                                    style="line-height:15.6px;color:rgb(25,32,44)">{{ $user->email }}</span></a></span>
                                                                                                                                    </p>
                                                                                                                                </td>
                                                                                                                            </tr>
                                                                                                                        </tbody>
                                                                                                                    </table>
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                </td>
                                                                                            </tr>
                                                                                        </tbody>
                                                                                    </table>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td height="0"
                                                                                    style="height:0px;line-height:0.01px;padding-top:16px;font-size:1px">
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>
                                                                                    <table cellpadding="0"
                                                                                        cellspacing="0" width="100%"
                                                                                        style="border-collapse:collapse;line-height:normal;width:600px">
                                                                                        <tbody>
                                                                                            <tr>
                                                                                                <td height="0"
                                                                                                    style="height:0px">
                                                                                                    <p
                                                                                                        style="margin:1px">
                                                                                                        <a href="https://www.white-force.com/"
                                                                                                            rel="nofollow noreferrer"
                                                                                                            style="color:rgb(30,144,250)"
                                                                                                            target="_blank"
                                                                                                            data-saferedirecturl="https://www.google.com/url?q=https://www.white-force.com/&amp;source=gmail&amp;ust=1753187668493000&amp;usg=AOvVaw0pI4X8uPoNgE_McXvetbXA"><img
                                                                                                                src="https://ci3.googleusercontent.com/meips/ADKq_NYkBXphDOOe2jZAkxce_HE5zllYfSbBsHVRXfuh9USrUXuUgLpiKh4vYz_QFYdfqUqufepM7PJobiMwliOE7bU4Z1ymv0sf4zSQXeZrBsulEWHkjNJ2AJdCCB9JNyDyjvzjcuLF2U_EDlusSoMQpXNlHQ=s0-d-e1-ft#https://d36urhup7zbd7q.cloudfront.net/a/862cf177-a8ff-4c4e-a6b4-e94aca34afec__1040x260__.png"
                                                                                                                width="598"
                                                                                                                height="149"
                                                                                                                alt="App Banner Image"
                                                                                                                style="width:598px;height:149px"
                                                                                                                class="CToWUd"
                                                                                                                data-bit="iit"></a>
                                                                                                    </p>
                                                                                                </td>
                                                                                            </tr>
                                                                                        </tbody>
                                                                                    </table>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="yj6qo"></div>
                                    <div class="adL">
                                    </div>
                                </div>
                            </div>
                            <div class="WhmR8e" data-hash="0"></div>
                        </div>
                    </div>
                </div>
                <!-- whiteforce signature -->



            </div>

            <input type="hidden" name="pipeline_id" id="pipeline_id" value="{{ implode(',', $pipelineId) }}">
        </div>

        <!-- </form> -->

        <div class="modal-footer">
            <div class="toolbar">
                <select id="heading">
                    <option value="p">Normal</option>
                    <option value="h1">Heading 1</option>
                    <option value="h2">Heading 2</option>
                    <option value="h3">Heading 3</option>
                </select>

                <button type="button" class="text-type" onclick="execCmd('bold')"><b>B</b></button>
                <button type="button" class="text-type" onclick="execCmd('italic')"><i>I</i></button>
                <button type="button" class="text-type" onclick="execCmd('underline')"><u>U</u></button>
                <button type="button" class="text-type" onclick="execCmd('strikeThrough')"><s>S</s></button>

                <div class="align-dropdown">
                    <button type="button" class="align-toggle">
                        <i class="fa-solid fa-align-left"></i>
                    </button>

                    <div class="align-menu">
                        <button type="button" onclick="execCmd('justifyLeft')">
                            <i class="fa-solid fa-align-left"></i>
                        </button>

                        <button type="button" onclick="execCmd('justifyCenter')">
                            <i class="fa-solid fa-align-center"></i>
                        </button>

                        <button type="button" onclick="execCmd('justifyRight')">
                            <i class="fa-solid fa-align-right"></i>
                        </button>

                        <button type="button" onclick="execCmd('justifyFull')">
                            <i class="fa-solid fa-align-justify"></i>
                        </button>
                    </div>
                </div>

                <button type="button" onclick="toggleList('ul')"><i class="fa-solid fa-list"
                        style="color: #000000;"></i></button>
                <button type="button" onclick="toggleList('ol')"><i class="fa-solid fa-list-ol"
                        style="color: #000000;"></i></button>

                <div class="text-color">
                    <label><i class="fa-solid fa-font" style="color: #000000;"></i></label>
                    <input type="color" onchange="execCmdValue('foreColor', this.value)    ">
                </div>
                <div class="highlighter">
                    <label>Highlighter:</label>
                    <input type="color" onchange="execCmdValue('hiliteColor', this.value)">
                </div>

            </div>
            <div class="footer-option">
                <button type="button" class="btn btn-danger" name="sendBtn" id="sendBtn"><i
                        class="fa-solid fa-paper-plane" style="color: #ffffff;"></i></button>

            </div>

        </div>
    </div>

    <script>
        const editor = document.getElementById('editor');

        function toggleList(type) {
            editor.focus();
            if (type === 'ul') {
                document.execCommand('insertUnorderedList'); // Browser handles bullet + enter
            } else {
                document.execCommand('insertOrderedList'); // Browser handles numbering + enter
            }
        }

        // Optional: placeholder handling
        editor.addEventListener('input', () => {
            if (editor.innerText.trim() === '') {
                editor.classList.add('empty');
            } else {
                editor.classList.remove('empty');
            }
        });
    </script>


    <script>

        function execCmd(command) {
            document.execCommand(command, false, null);
        }

        function execCmdValue(command, value) {
            document.execCommand(command, false, value);
        }

        document.getElementById("heading").addEventListener("change", function () {
            let tag = this.value;
            document.execCommand("formatBlock", false, tag);
        });

        // Select all buttons with class "text-type"
        const textTypeButtons = document.querySelectorAll('.text-type');

        textTypeButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                // Toggle active class for the clicked button
                btn.classList.toggle('active');
            });
        });



    </script>

    <script>

        // Toggle dropdown menu
        document.querySelector('.align-toggle').addEventListener('click', function () {
            const menu = document.querySelector('.align-menu');
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!document.querySelector('.align-dropdown').contains(e.target)) {
                document.querySelector('.align-menu').style.display = 'none';
            }
        });


        document.getElementById("heading").addEventListener("change", function () {
            let tag = this.value;
            document.execCommand("formatBlock", false, tag);
        });


        function execCmd(command) {
            document.execCommand(command, false, null);

            const alignCommands = ["justifyLeft", "justifyCenter", "justifyRight", "justifyFull"];
            const alignButtons = document.querySelectorAll('.align-menu button');
            const toggleIcon = document.querySelector('.align-toggle i');

            // Handle alignment buttons (keep existing functionality)
            alignButtons.forEach(btn => {
                let cmd = btn.getAttribute("onclick");
                if (alignCommands.some(a => cmd.includes(a))) {
                    if (cmd.includes(command)) {
                        btn.classList.add("active");
                        const icon = btn.querySelector('i').className;
                        toggleIcon.className = icon;
                    } else {
                        btn.classList.remove("active");
                    }
                }
            });
        }


    </script>

    <script>
        (function () {
            const editor = document.getElementById('editor');

            if (!editor) return;

            // Remove invisible characters that may make the element look non-empty:
            const normalizeText = (node) => {
                // innerText is reliable: it ignores tags but includes newlines/pasted text.
                // Remove zero-width spaces and non-breaking spaces and then trim.
                return (node.innerText || '').replace(/\u200B/g, '').replace(/\u00A0/g, ' ').trim();
            };

            const updatePlaceholder = () => {
                const txt = normalizeText(editor);
                if (txt === '') {
                    editor.classList.add('empty');
                } else {
                    editor.classList.remove('empty');
                }
            };

            // Run initially (in case the element contains server-rendered content)
            updatePlaceholder();

            // Listen for input-like changes. Modern browsers fire 'input' on contenteditable.
            editor.addEventListener('input', updatePlaceholder);

            // Also listen for paste — update after paste has been applied
            editor.addEventListener('paste', () => {
                // small delay to let paste insert content
                setTimeout(updatePlaceholder, 10);
            });

            // Key events (backspace/delete) sometimes don't trigger input in old browsers
            editor.addEventListener('keyup', (e) => {
                const keysThatChangeContent = [
                    'Backspace', 'Delete', 'Enter', ' ', // space
                ];
                if (keysThatChangeContent.indexOf(e.key) !== -1) updatePlaceholder();
            });

            // When form is submitted, if editor is empty we might want to clear any stray nodes
            // (optional) — uncomment if you have a form submit and want to sanitize:
            // document.querySelector('form').addEventListener('submit', () => {
            //   if (normalizeText(editor) === '') editor.innerHTML = '';
            // });

            // Optional: allow clicking placeholder area to focus editor (covers browsers where      ::before eats clicks)
            editor.addEventListener('click', () => editor.focus());
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript" src="https://apis.google.com/js/api.js"></script>

    <script>

        @php
        $hrsEmailsData = [];
        if (!empty($suggested_emails) && is_array($suggested_emails)) {
            foreach($suggested_emails as $he) {
                // generate SVG avatar (base64) with first letter and deterministic color
                $letter = strtoupper(substr(trim($he), 0, 1));
                $colors = ['#ea4335', '#fbbc04', '#34a853', '#4285f4', '#9c27b0', '#00acc1'];
                $idx = ord($letter) % count($colors);
                $bg = $colors[$idx];
                $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"><rect width="100%" height="100%" fill="'.$bg.'" rx="20" ry="20"/><text x="50%" y="50%" dy=".36em" fill="#ffffff" font-family="Poppins, Arial, sans-serif" font-size="18" font-weight="600" text-anchor="middle">'.htmlspecialchars($letter).'</text></svg>';
                $dataUri = 'data:image/svg+xml;base64,'.base64_encode($svg);
                $hrsEmailsData[] = [
                    'email' => $he,
                    'img' => $dataUri
                ];
            }
        }
        @endphp

        const emailList = {!! json_encode($hrsEmailsData)!!};

        // generate SVG avatar for arbitrary email (client-side fallback)
        function generateAvatar(email) {
            const letter = (email || '').toString().trim().charAt(0).toUpperCase() || '?';
            const colors = ['#ea4335', '#fbbc04', '#34a853', '#4285f4', '#9c27b0', '#00acc1'];
            const idx = letter.charCodeAt(0) % colors.length;
            const bg = colors[idx];
            const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40"><rect width="100%" height="100%" fill="${bg}" rx="20" ry="20"/><text x="50%" y="50%" dy=".36em" fill="#ffffff" font-family="Poppins, Arial, sans-serif" font-size="18" font-weight="600" text-anchor="middle">${letter}</text></svg>`;
            return 'data:image/svg+xml;base64,' + btoa(svg);
        }

        document.querySelectorAll(".email-container").forEach(container => {
            const input = container.querySelector(".email-input");
            const tagBox = container.querySelector(".email-tags");
            const suggestionBox = container.querySelector(".suggestions");

            const isValidEmail = email => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

            input.addEventListener("keydown", e => {
                if (e.key === "Enter") {
                    e.preventDefault();
                    const val = input.value.trim().toLowerCase();
                    if (!val) return;

                    const match = emailList.find(u => u.email.toLowerCase().startsWith(val));
                    if (match) addEmail(match);
                    else if (isValidEmail(val)) {
                        const newEmail = { email: val, img: generateAvatar(val) };
                        emailList.push(newEmail);
                        addEmail(newEmail);
                    }

                    input.value = "";
                }
            });

            input.addEventListener("input", function () {
                const val = this.value.trim().toLowerCase();
                suggestionBox.innerHTML = "";
                if (!val) { suggestionBox.style.display = "none"; return; }

                const filtered = emailList.filter(u => u.email.toLowerCase().includes(val));
                if (!filtered.length) { suggestionBox.style.display = "none"; return; }

                filtered.forEach(user => {
                    const li = document.createElement("li");
                    li.innerHTML = `<img src="${user.img}"><span>${user.email}</span>`;
                    li.onclick = () => { addEmail(user); input.value = ""; suggestionBox.style.display = "none"; input.focus(); };
                    suggestionBox.appendChild(li);
                });

                suggestionBox.style.display = "block";
            });

            function addEmail(user) {
                const existing = [...tagBox.querySelectorAll("span")].map(s => s.textContent.toLowerCase());
                if (existing.includes(user.email.toLowerCase())) return;

                const tag = document.createElement("div");
                tag.classList.add("email-tag");
                tag.innerHTML = `<img src="${user.img}"><span>${user.email}</span><i class="fa-solid fa-xmark"></i>`;
                tag.querySelector("i").onclick = () => tag.remove();

                tagBox.insertBefore(tag, input); // ✅ Always insert before input
                input.focus();
            }
        });

        // Hide suggestions
        document.addEventListener("click", e => {
            document.querySelectorAll(".suggestions").forEach(box => {
                if (!box.contains(e.target)) box.style.display = "none";
            });
        });


    </script>
    <script>

        $(document).ready(function () {

            $('#sendBtn').click(function (e) {

                e.preventDefault();

                const toEmails = Array.from(document.querySelectorAll('.email-container')[0].querySelectorAll('.email-tag span'))

                    .map(span => span.textContent.trim());

                const ccEmails = Array.from(document.querySelectorAll('.email-container')[1].querySelectorAll('.email-tag span'))

                    .map(span => span.textContent.trim());

                const subject = $('#subject').val();

                const message = $('#editor').html();

                const pipelineId = $('#pipeline_id').val();

                if (toEmails.length === 0) {

                    Swal.fire('Validation Error', 'Please add at least one recipient email', 'error');

                    return;

                }

                if (subject.trim() === '') {

                    Swal.fire('Validation Error', 'Please enter a subject', 'error');

                    return;

                }

                if (message.trim() === '') {

                    Swal.fire('Validation Error', 'Please enter a message', 'error');

                    return;

                }

                $.ajax({

                    url: '{{ url("bulk-email-to-hr") }}',

                    type: 'POST',

                    data: {

                        _token: '{{ csrf_token() }}',

                        email_to: toEmails,

                        cc: ccEmails,

                        subject: subject,

                        message: message,

                        pipeline_id: pipelineId

                    },

                    success: function (response) {

                        Swal.fire('Success', 'Email sent successfully!', 'success').then(() => {

                            document.querySelectorAll('.email-tags').forEach(box => box.innerHTML = '');

                            $('#subject').val('');

                            $('#editor').html('');

                            $('#bulkEmailModal').closest('.modal').modal('hide');

                            window.location.href = '{{ url("bulk-emails") }}';

                        });

                    },

                    error: function (xhr) {

                        let errorMsg = 'An error occurred while sending the email.';

                        if (xhr.responseJSON && xhr.responseJSON.message) {

                            errorMsg = xhr.responseJSON.message;

                        }

                        Swal.fire('Error', errorMsg, 'error');

                    }

                });

            });

        });

    </script>
