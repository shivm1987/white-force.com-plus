
@php
    // ---- Profile percentage ----
    // Priority: Chrome extension -> incomplete-profile -> database value -> default 5%

    $pct = $profilePct ?? ($profile_pct ?? ($candidate->parser_data_percentage ?? 5));

    $pct = is_numeric($pct)
        ? max(0, min(100, (int) round($pct)))
        : 5;

    $remaining = 100 - $pct;

    if ($pct < 40) {
        $barColor = '#e5484d';
        $barTrack = '#fde4e4';
        $tagBg = '#fde8e8';
        $tagColor = '#c62828';
        $tagText = 'NEEDS ATTENTION';

    } elseif ($pct < 70) {
        $barColor = '#ff8a00';
        $barTrack = '#ffe9cc';
        $tagBg = '#fff1dc';
        $tagColor = '#c25e00';
        $tagText = 'ALMOST THERE';

    } elseif ($pct < 100) {
        $barColor = '#13a35a';
        $barTrack = '#d6f3e3';
        $tagBg = '#e3f8ec';
        $tagColor = '#0f7f46';
        $tagText = 'GOOD PROGRESS';

    } else {
        $barColor = '#13a35a';
        $barTrack = '#d6f3e3';
        $tagBg = '#e3f8ec';
        $tagColor = '#0f7f46';
        $tagText = 'PROFILE COMPLETE';
    }

    // ---- App login credentials ----

    $loginEmail = trim($loginEmail ?? '');
    $loginMobile = trim($loginMobile ?? '');
    $plainPassword = $plainPassword ?? '';

    $showLogin = $plainPassword !== ''
        && ($loginEmail !== '' || $loginMobile !== '');
@endphp

<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>New Career Opportunities Await You! | White Force</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            width: 100% !important;
            background: #e9eefb;
            -webkit-text-size-adjust: 100%;
        }

        table {
            border-collapse: collapse;
        }

        img {
            border: 0;
            outline: none;
            text-decoration: none;
            display: block;
        }

        a {
            text-decoration: none;
        }

        @media only screen and (max-width:620px) {
            .container {
                width: 100% !important;
            }

            .px {
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            .hero-title {
                font-size: 28px !important;
                line-height: 36px !important;
            }

            .pct-big {
                font-size: 40px !important;
                line-height: 44px !important;
            }

            .col {
                display: block !important;
                width: 100% !important;
                padding: 0 0 12px 0 !important;
            }

            .btn a {
                display: block !important;
                text-align: center !important;
            }

            .hide-m {
                display: none !important;
            }
        }
    </style>
</head>

<body style="margin:0;padding:0;background:#e9eefb;">

    <!-- preheader -->
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#e9eefb;font-size:1px;line-height:1px;">
        @if ($pct !== null && $pct < 100)
            Your White Force profile is {{ $pct }}% complete. Complete it to get noticed by more recruiters and
            unlock more job opportunities.
        @else
            Your next career opportunity could be just around the corner. Update your profile &amp; explore new openings
            with White Force.
        @endif
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#e9eefb">
        <tr>
            <td align="center" style="padding:30px 12px;">

                <table role="presentation" class="container" width="680" cellpadding="0" cellspacing="0"
                    border="0"
                    style="width:680px;max-width:680px;border-radius:24px;overflow:hidden;box-shadow:0 18px 50px rgba(11,31,77,0.22);">

                    <!-- top accent bar -->
                    <tr>
                        <td height="6" bgcolor="#ff8a00"
                            style="height:6px;font-size:0;line-height:0;background:linear-gradient(90deg,#ff8a00,#ffc23d,#ff8a00);">
                            &nbsp;</td>
                    </tr>

                    <!-- ============ HEADER + HERO ============ -->
                    <tr>
                        <td bgcolor="#0b1f4d" class="px" align="center"
                            style="background-color:#0b1f4d;background-image:linear-gradient(145deg,#081538 0%,#12358a 60%,#1c54c8 100%);padding:34px 40px 0 40px;">

                            <a href="https://www.white-force.com" target="_blank">
                                <img src="https://www.white-force.com/plus/assets/images/whitelogo2.png"
                                    alt="WHITE FORCE" width="190"
                                    style="display:block;margin:0 auto;width:190px;max-width:190px;height:auto;border:0;outline:none;font-family:Arial,sans-serif;font-size:26px;font-weight:800;letter-spacing:3px;color:#ffffff;" />
                            </a>
                            <p
                                style="margin:12px 0 0 0;font-family:Arial,Helvetica,sans-serif;font-size:12px;letter-spacing:4px;font-weight:700;color:#ffb347;text-transform:uppercase;">
                                Your Career, Our Priority
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center"
                                style="margin:26px auto 0 auto;">
                                <tr>
                                    <td align="center"
                                        style="background:rgba(255,255,255,0.12);border:1px solid rgba(255,255,255,0.22);border-radius:50px;padding:8px 20px;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:800;letter-spacing:1.5px;color:#ffffff;">
                                        &#128640;&nbsp; NEW JOB OPENINGS FOR YOU
                                    </td>
                                </tr>
                            </table>

                            <h1 class="hero-title"
                                style="margin:20px 0 12px 0;font-family:Arial,Helvetica,sans-serif;font-size:38px;line-height:46px;font-weight:900;color:#ffffff;">
                                New Career Opportunities<br><span style="color:#ffb347;">Await You!</span>
                            </h1>
                            <p
                                style="margin:0 auto;max-width:450px;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:26px;color:#d3def7;">
                                A complete profile is the fastest way to get noticed by recruiters and land the right
                                job.
                            </p>

                            <!-- ===== floating profile-strength card ===== -->
                            <table role="presentation" width="88%" cellpadding="0" cellspacing="0" border="0"
                                align="center" style="margin:30px auto 0 auto;">
                                <tr>
                                    <td bgcolor="#ffffff"
                                        style="background:#ffffff;border-radius:18px 18px 0 0;padding:22px 24px 20px 24px;box-shadow:0 -6px 24px rgba(0,0,0,0.12);">

                                        @if ($pct !== null)
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                                border="0">
                                                <tr>
                                                    <td valign="middle"
                                                        style="font-family:Arial,Helvetica,sans-serif;text-align:left;">
                                                        <div
                                                            style="font-size:11px;font-weight:800;letter-spacing:2px;color:#6b7a99;">
                                                            YOUR PROFILE STRENGTH</div>
                                                        <div class="pct-big"
                                                            style="font-size:48px;line-height:52px;font-weight:900;color:{{ $barColor }};padding-top:4px;">
                                                            {{ $pct }}%</div>
                                                    </td>
                                                    <td align="right" valign="middle">
                                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                                            <tr>
                                                                <td bgcolor="{{ $tagBg }}"
                                                                    style="background:{{ $tagBg }};border-radius:50px;padding:7px 14px;font-family:Arial,Helvetica,sans-serif;font-size:11px;font-weight:800;letter-spacing:0.5px;color:{{ $tagColor }};white-space:nowrap;">
                                                                    {{ $tagText }}</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>

                                            <!-- progress bar -->
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                                border="0"
                                                style="margin:14px 0 10px 0;border-radius:50px;overflow:hidden;">
                                                <tr>
                                                    @if ($pct <= 0)
                                                        <td height="12" bgcolor="{{ $barTrack }}"
                                                            style="height:12px;font-size:0;line-height:0;background:{{ $barTrack }};border-radius:50px;">
                                                            &nbsp;</td>
                                                    @elseif ($pct >= 100)
                                                        <td height="12" bgcolor="{{ $barColor }}"
                                                            style="height:12px;font-size:0;line-height:0;background:{{ $barColor }};border-radius:50px;">
                                                            &nbsp;</td>
                                                    @else
                                                        <td width="{{ $pct }}%" height="12"
                                                            bgcolor="{{ $barColor }}"
                                                            style="width:{{ $pct }}%;height:12px;font-size:0;line-height:0;background:{{ $barColor }};border-radius:50px 0 0 50px;">
                                                            &nbsp;</td>
                                                        <td width="{{ $remaining }}%" height="12"
                                                            bgcolor="{{ $barTrack }}"
                                                            style="width:{{ $remaining }}%;height:12px;font-size:0;line-height:0;background:{{ $barTrack }};border-radius:0 50px 50px 0;">
                                                            &nbsp;</td>
                                                    @endif
                                                </tr>
                                            </table>

                                            <div
                                                style="font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:20px;color:#44506b;text-align:left;">
                                                @if ($pct < 100)
                                                    Only <strong style="color:#0b1f4d;">{{ $remaining }}%</strong>
                                                    left to complete.
                                                    Profiles that are complete appear higher in recruiter searches.
                                                @else
                                                    Great work! Keep your details up to date so recruiters always see
                                                    your latest experience.
                                                @endif
                                            </div>
                                        @else
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                                border="0">
                                                <tr>
                                                    <td width="48" valign="middle">
                                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                                            <tr>
                                                                <td width="46" height="46" align="center"
                                                                    bgcolor="#e8f0ff"
                                                                    style="width:46px;height:46px;background:#e8f0ff;border-radius:50%;font-size:22px;line-height:46px;">
                                                                    &#128100;</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td valign="middle"
                                                        style="padding-left:12px;font-family:Arial,Helvetica,sans-serif;text-align:left;">
                                                        <div style="font-size:14px;font-weight:800;color:#0b1f4d;">Your
                                                            Skills &amp; Experience</div>
                                                        <div style="font-size:12px;color:#6b7a99;padding-top:2px;">
                                                            Matched with new White Force openings</div>
                                                    </td>
                                                    <td align="right" valign="middle" class="hide-m">
                                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                                            <tr>
                                                                <td bgcolor="#e3f8ec"
                                                                    style="background:#e3f8ec;border-radius:50px;padding:6px 12px;font-family:Arial,Helvetica,sans-serif;font-size:11px;font-weight:800;color:#13a35a;">
                                                                    &#10004; MAY MATCH</td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- ============ BODY ============ -->
                    <tr>
                        <td bgcolor="#ffffff" class="px" style="background:#ffffff;padding:36px 40px 8px 40px;">

                            <p
                                style="margin:0 0 18px 0;font-family:Arial,Helvetica,sans-serif;font-size:19px;line-height:26px;font-weight:800;color:#0b1f4d;">
                                Dear {{ $candidateName ?? 'Candidate' }},
                            </p>

                            {{-- <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="margin:0 0 20px 0;">
                                <tr>
                                    <td bgcolor="#fff4e0"
                                        style="background:linear-gradient(90deg,#fff4e0,#fffaf1);border-left:5px solid #ff8a00;border-radius:12px;padding:18px 20px;font-family:Arial,Helvetica,sans-serif;font-size:18px;line-height:27px;font-weight:800;color:#0b1f4d;">
                                        Are you currently looking for a new job opportunity?
                                    </td>
                                </tr>
                            </table> --}}

                            <p
                                style="margin:0 0 14px 0;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:26px;color:#44506b;">
                                We are reaching out from <strong style="color:#0b1f4d;">White Force</strong> because we
                                have
                                new job openings that may match your skills, qualifications, and experience.
                            </p>
                            <p
                                style="margin:0 0 26px 0;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:26px;color:#44506b;">
                                @if ($pct !== null && $pct < 100)
                                    Your profile is currently <strong
                                        style="color:{{ $barColor }};">{{ $pct }}% complete</strong>.
                                    Recruiters shortlist candidates based on the details in their profile, so completing
                                    the
                                    remaining sections can significantly increase the number of opportunities you are
                                    considered for.
                                @else
                                    We would love to connect with you and help you explore suitable career
                                    opportunities.
                                @endif
                            </p>

                            <!-- ===== Why complete your profile: 3 benefit tiles ===== -->
                            <p
                                style="margin:0 0 14px 0;font-family:Arial,Helvetica,sans-serif;font-size:12px;font-weight:800;letter-spacing:2px;color:#3b7bff;">
                                WHY A COMPLETE PROFILE MATTERS</p>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                border="0" style="margin:0 0 30px 0;">
                                <tr>
                                    <td class="col" width="33%" valign="top" style="padding:0 6px 0 0;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            border="0">
                                            <tr>
                                                <td bgcolor="#eef4ff"
                                                    style="background:linear-gradient(160deg,#eef4ff,#dde8ff);border-radius:16px;padding:20px 14px;text-align:center;font-family:Arial,Helvetica,sans-serif;">
                                                    <div style="font-size:28px;line-height:32px;">&#128065;</div>
                                                    <div
                                                        style="font-size:15px;font-weight:900;color:#0b1f4d;padding-top:8px;">
                                                        More Visibility</div>
                                                    <div
                                                        style="font-size:12.5px;line-height:19px;color:#5a6a8c;padding-top:4px;">
                                                        Rank higher when recruiters search for candidates</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="col" width="33%" valign="top" style="padding:0 3px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            border="0">
                                            <tr>
                                                <td bgcolor="#fff3e2"
                                                    style="background:linear-gradient(160deg,#fff6ea,#ffe6c4);border-radius:16px;padding:20px 14px;text-align:center;font-family:Arial,Helvetica,sans-serif;">
                                                    <div style="font-size:28px;line-height:32px;">&#127919;</div>
                                                    <div
                                                        style="font-size:15px;font-weight:900;color:#0b1f4d;padding-top:8px;">
                                                        Better Matches</div>
                                                    <div
                                                        style="font-size:12.5px;line-height:19px;color:#6b5a40;padding-top:4px;">
                                                        Get job openings that fit your skills and experience</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="col" width="33%" valign="top" style="padding:0 0 0 6px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                            border="0">
                                            <tr>
                                                <td bgcolor="#e6f8ee"
                                                    style="background:linear-gradient(160deg,#ecfaf2,#d3f2e1);border-radius:16px;padding:20px 14px;text-align:center;font-family:Arial,Helvetica,sans-serif;">
                                                    <div style="font-size:28px;line-height:32px;">&#9889;</div>
                                                    <div
                                                        style="font-size:15px;font-weight:900;color:#0b1f4d;padding-top:8px;">
                                                        Faster Shortlisting</div>
                                                    <div
                                                        style="font-size:12.5px;line-height:19px;color:#3f6a52;padding-top:4px;">
                                                        Receive interview calls sooner</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- ============ CARD 1: UPDATE PROFILE ============ -->
                    <tr>
                        <td bgcolor="#ffffff" class="px" style="background:#ffffff;padding:0 40px 22px 40px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                border="0"
                                style="border:1px solid #d6e2fb;border-radius:18px;background:#f3f7ff;">
                                <tr>
                                    <td height="5" bgcolor="#16419a"
                                        style="height:5px;font-size:0;line-height:0;background:linear-gradient(90deg,#16419a,#3b7bff);border-radius:18px 18px 0 0;">
                                        &nbsp;</td>
                                </tr>
                                <tr>
                                    <td style="padding:26px 28px 30px 28px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td width="58" height="58" align="center" valign="middle"
                                                    bgcolor="#16419a"
                                                    style="width:58px;height:58px;background:linear-gradient(135deg,#16419a,#3b7bff);border-radius:16px;font-size:28px;line-height:58px;">
                                                    &#128196;</td>
                                                <td style="padding-left:16px;font-family:Arial,Helvetica,sans-serif;">
                                                    <div
                                                        style="font-size:11px;font-weight:800;letter-spacing:2px;color:#3b7bff;">
                                                        STEP 1</div>
                                                    <div
                                                        style="font-size:19px;line-height:25px;font-weight:900;color:#0b1f4d;padding-top:2px;">
                                                        @if ($pct !== null && $pct < 100)
                                                            Complete Your Profile to 100%
                                                        @else
                                                            Update Your Profile &amp; Resume
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                        <p
                                            style="margin:16px 0 22px 0;font-family:Arial,Helvetica,sans-serif;font-size:14.5px;line-height:24px;color:#44506b;">
                                            Upload your latest resume and add your experience, education, skills and
                                            salary details. It takes only a few minutes and helps recruiters discover
                                            your
                                            talent for relevant opportunities.
                                        </p>
                                        <table role="presentation" class="btn" cellpadding="0" cellspacing="0"
                                            border="0">
                                            <tr>
                                                <td align="center" bgcolor="#16419a"
                                                    style="background:linear-gradient(135deg,#16419a,#2c64e0);border-radius:50px;box-shadow:0 8px 18px rgba(22,65,154,0.35);">
                                                    <a href="{{ $profileUpdateLink }}" target="_blank"
                                                        style="display:inline-block;padding:15px 34px;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:800;color:#ffffff;border-radius:50px;letter-spacing:0.3px;">
                                                        @if ($pct !== null && $pct < 100)
                                                            Complete My Profile &nbsp;&rarr;
                                                        @else
                                                            Update Profile Now &nbsp;&rarr;
                                                        @endif
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- ============ CARD 2: APP + LOGIN ============ -->
                    <tr>
                        <td bgcolor="#ffffff" class="px" style="background:#ffffff;padding:0 40px 32px 40px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                border="0"
                                style="border:1px solid #ffdca8;border-radius:18px;background:#fff6e8;">
                                <tr>
                                    <td height="5" bgcolor="#ff8a00"
                                        style="height:5px;font-size:0;line-height:0;background:linear-gradient(90deg,#ff8a00,#ffc23d);border-radius:18px 18px 0 0;">
                                        &nbsp;</td>
                                </tr>
                                <tr>
                                    <td style="padding:26px 28px 30px 28px;">
                                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td width="58" height="58" align="center" valign="middle"
                                                    bgcolor="#ff8a00"
                                                    style="width:58px;height:58px;background:linear-gradient(135deg,#ff8a00,#ffb347);border-radius:16px;font-size:28px;line-height:58px;">
                                                    &#128241;</td>
                                                <td style="padding-left:16px;font-family:Arial,Helvetica,sans-serif;">
                                                    <div
                                                        style="font-size:11px;font-weight:800;letter-spacing:2px;color:#e07600;">
                                                        STEP 2</div>
                                                    <div
                                                        style="font-size:19px;line-height:25px;font-weight:900;color:#0b1f4d;padding-top:2px;">
                                                        Download the White Force App</div>
                                                </td>
                                            </tr>
                                        </table>
                                        <p
                                            style="margin:16px 0 18px 0;font-family:Arial,Helvetica,sans-serif;font-size:14.5px;line-height:24px;color:#5a4a33;">
                                            Stay connected with the latest job opportunities, apply in one tap and track
                                            your
                                            applications anytime, anywhere.
                                        </p>

                                        @if ($showLogin)
                                            <!-- login credentials -->
                                            <table role="presentation" width="100%" cellpadding="0"
                                                cellspacing="0" border="0" style="margin:0 0 20px 0;">
                                                <tr>
                                                    <td bgcolor="#ffffff"
                                                        style="background:#ffffff;border:1px dashed #ffb35c;border-radius:14px;padding:18px 20px;font-family:Arial,Helvetica,sans-serif;">
                                                        <div
                                                            style="font-size:11px;font-weight:800;letter-spacing:2px;color:#e07600;padding-bottom:12px;">
                                                            &#128273;&nbsp; YOUR APP LOGIN DETAILS</div>
                                                        <table role="presentation" width="100%" cellpadding="0"
                                                            cellspacing="0" border="0">
                                                            @if ($loginEmail !== '')
                                                                <tr>
                                                                    <td width="38%"
                                                                        style="padding:6px 0;font-size:13px;color:#6b5a40;">
                                                                        Email</td>
                                                                    <td
                                                                        style="padding:6px 0;font-size:14px;font-weight:800;color:#0b1f4d;word-break:break-all;">
                                                                        {{ $loginEmail }}</td>
                                                                </tr>
                                                            @endif
                                                            @if ($loginMobile !== '')
                                                                <tr>
                                                                    <td width="38%"
                                                                        style="padding:6px 0;font-size:13px;color:#6b5a40;border-top:1px solid #fbe6c8;">
                                                                        Mobile</td>
                                                                    <td
                                                                        style="padding:6px 0;font-size:14px;font-weight:800;color:#0b1f4d;border-top:1px solid #fbe6c8;">
                                                                        {{ $loginMobile }}</td>
                                                                </tr>
                                                            @endif
                                                            <tr>
                                                                <td width="38%"
                                                                    style="padding:6px 0;font-size:13px;color:#6b5a40;border-top:1px solid #fbe6c8;">
                                                                    Password</td>
                                                                <td
                                                                    style="padding:6px 0;border-top:1px solid #fbe6c8;">
                                                                    <span
                                                                        style="display:inline-block;background:#0b1f4d;color:#ffffff;font-family:'Courier New',Courier,monospace;font-size:15px;font-weight:700;letter-spacing:1px;padding:5px 12px;border-radius:8px;">{{ $plainPassword }}</span>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                        <div
                                                            style="font-size:12px;line-height:18px;color:#8a7350;padding-top:12px;">
                                                            For your security, please change your password after your
                                                            first login and do not share it with anyone.
                                                        </div>
                                                    </td>
                                                </tr>
                                            </table>
                                        @endif

                                        <table role="presentation" class="btn" cellpadding="0" cellspacing="0"
                                            border="0">
                                            <tr>
                                                <td align="center" bgcolor="#ff8a00"
                                                    style="background:linear-gradient(135deg,#ff8a00,#ff6a00);border-radius:50px;box-shadow:0 8px 18px rgba(255,122,0,0.38);">
                                                    <a href="{{ $appDownloadLink }}" target="_blank"
                                                        style="display:inline-block;padding:15px 34px;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:800;color:#ffffff;border-radius:50px;letter-spacing:0.3px;">
                                                        Download White Force App &nbsp;&darr;
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- ============ CLOSING BAND ============ -->
                    <tr>
                        <td bgcolor="#0b1f4d" class="px" align="center"
                            style="background-color:#0b1f4d;background-image:linear-gradient(145deg,#081538 0%,#12358a 100%);padding:34px 40px 36px 40px;">
                            <p
                                style="margin:0 0 18px 0;font-family:Arial,Helvetica,sans-serif;font-size:19px;line-height:28px;font-weight:800;color:#ffffff;">
                                The more complete your profile, the more<br><span style="color:#ffb347;">opportunities
                                    come your way!</span>
                            </p>
                            <p
                                style="margin:0;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:23px;color:#c3d1f0;">
                                Best Regards,<br>
                                <strong style="color:#ffffff;font-size:16px;">Team White Force</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- ============ FOOTER ============ -->
                    <tr>
                        <td align="center" bgcolor="#060f2b" class="px"
                            style="background:#060f2b;padding:26px 30px 28px 30px;">
                            <p
                                style="margin:0 0 6px 0;font-family:Arial,Helvetica,sans-serif;font-size:17px;font-weight:900;letter-spacing:3px;color:#ffffff;">
                                WHITE FORCE</p>
                            <p style="margin:0 0 14px 0;font-family:Arial,Helvetica,sans-serif;font-size:13px;">
                                <a href="https://www.white-force.com" target="_blank"
                                    style="color:#ffb347;font-weight:700;">www.white-force.com</a>
                            </p>
                            <p
                                style="margin:0;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:19px;color:#8fa0c9;">
                                You are receiving this email because you previously connected with White Force.<br>
                                If you do not wish to receive future career updates, you may
                                <a href="https://white-force.com" target="_blank"
                                    style="color:#ffffff;text-decoration:underline;">unsubscribe</a>.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>
</body>

</html>
