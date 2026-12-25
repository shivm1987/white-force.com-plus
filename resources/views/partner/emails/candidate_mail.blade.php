<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>{{ $subject }}</title>
</head>

<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:30px 0;">
        <tr>
            <td align="center">

                <table width="650" cellpadding="0" cellspacing="0"
                    style="background:#ffffff;border-radius:8px;overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#0d6efd;padding:20px;text-align:center;">
                            <h2 style="margin:0;color:#ffffff;">
                                White Force Recruitment
                            </h2>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:35px;">

                            <h3 style="margin-top:0;">
                                Dear {{ $candidate_name }},
                            </h3>

                            <p>
                                Congratulations!
                            </p>

                            <p>
                                We are pleased to inform you that you have been
                                <strong>shortlisted</strong> for the position of
                                <strong>{{ $title }}</strong>.
                            </p>

                            <p>
                                {!! nl2br(e($description)) !!}
                            </p>

                            <p>
                                If you are interested in this opportunity, please
                                contact us at your earliest convenience.
                            </p>

                            <table cellpadding="6" cellspacing="0" style="margin-top:20px;">
                                <tr>
                                    <td><strong>HR Email</strong></td>
                                    <td>{{ $hr_email }}</td>
                                </tr>

                                <tr>
                                    <td><strong>HR Mobile</strong></td>
                                    <td>{{ $hr_mobile }}</td>
                                </tr>
                            </table>

                            <br>

                            <p>
                                We look forward to hearing from you.
                            </p>

                            <br>

                            <p>
                                Regards,<br>
                                <strong>White Force Recruitment Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f8f8f8;padding:18px;text-align:center;font-size:13px;color:#666;">
                            © {{ date('Y') }} White Force Recruitment. All Rights Reserved.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
