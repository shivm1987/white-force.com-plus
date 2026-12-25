<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $info['subject'] }}</title>
</head>

<body style="margin:0;padding:0;background-color:#f4f6f9;font-family:'Segoe UI',Arial,sans-serif;">

    <!-- Wrapper -->
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9;padding:40px 0;">
        <tr>
            <td align="center">

                <!-- Card -->
                <table width="620" cellpadding="0" cellspacing="0"
                    style="background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">

                    <!-- Header -->
                    <tr>
                        <td
                            style="background:linear-gradient(135deg,#1a3c6e 0%,#2e6bc6 100%);padding:36px 40px;text-align:center;">
                            <img src="https://white-force.com/assets/worldcup/images/white-forcelogo.png"
                                alt="White Force" width="160"
                                style="display:block;margin:0 auto 16px;max-width:160px;"
                                onerror="this.style.display='none'" />
                            <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:700;letter-spacing:0.5px;">
                                {{ $info['title'] }}
                            </h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:36px 40px;">

                            <!-- Greeting -->
                            <p style="margin:0 0 8px;font-size:16px;color:#333333;font-weight:600;">
                                Dear {{ $info['name'] }},
                            </p>
                            <p style="margin:0 0 24px;font-size:14px;color:#666666;line-height:1.6;">
                                We hope this message finds you well. Please find the details below regarding an exciting
                                opportunity we have for you.
                            </p>

                            <!-- Divider -->
                            <hr style="border:none;border-top:1px solid #e8ecf0;margin:0 0 24px;" />

                            <!-- Subject Badge -->
                            <div
                                style="background:#eef3fb;border-left:4px solid #2e6bc6;border-radius:4px;padding:12px 16px;margin-bottom:24px;">
                                <p
                                    style="margin:0;font-size:13px;color:#2e6bc6;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">
                                    Subject</p>
                                <p style="margin:6px 0 0;font-size:15px;color:#1a3c6e;font-weight:700;">
                                    {{ $info['subject'] }}</p>
                            </div>

                            <!-- Description -->
                            <div style="background:#f9fafb;border-radius:6px;padding:20px 24px;margin-bottom:28px;">
                                <p
                                    style="margin:0 0 10px;font-size:13px;color:#888888;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;">
                                    Message</p>
                                <div style="font-size:15px;color:#444444;line-height:1.8;">
                                    {!! nl2br(e($info['description'])) !!}
                                </div>
                            </div>

                            <!-- CTA Button -->
                            <table cellpadding="0" cellspacing="0" style="margin:0 auto 28px;">
                                <tr>
                                    <td
                                        style="background:linear-gradient(135deg,#1a3c6e,#2e6bc6);border-radius:6px;text-align:center;">
                                        <a href="https://white-force.com"
                                            style="display:inline-block;padding:13px 36px;font-size:15px;font-weight:600;color:#ffffff;text-decoration:none;letter-spacing:0.3px;">
                                            Visit White Force &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Divider -->
                            <hr style="border:none;border-top:1px solid #e8ecf0;margin:0 0 20px;" />

                            <!-- Sign-off -->
                            <p style="margin:0 0 4px;font-size:14px;color:#444444;">Warm regards,</p>
                            <p style="margin:0;font-size:15px;color:#1a3c6e;font-weight:700;">Team White Force</p>
                            <p style="margin:4px 0 0;font-size:13px;color:#888888;">HR Staffing &amp; Recruitment
                                Experts</p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td
                            style="background:#f0f4f9;padding:20px 40px;text-align:center;border-top:1px solid #e2e8f0;">
                            <p style="margin:0 0 6px;font-size:12px;color:#999999;">
                                &copy; {{ date('Y') }} White Force Group &mdash; All rights reserved.
                            </p>
                            <p style="margin:0;font-size:11px;color:#bbbbbb;">
                                This email was sent to <strong>{{ $info['email'] }}</strong>.
                                If you believe this was sent in error, please disregard.
                            </p>
                        </td>
                    </tr>

                </table>
                <!-- /Card -->

            </td>
        </tr>
    </table>

</body>

</html>
