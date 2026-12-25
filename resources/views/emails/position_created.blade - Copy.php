<!DOCTYPE html>
<html>

<body style="margin:0;padding:24px;background:#eef6fb;font-family:Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0"
        style="max-width:600px;margin:auto;background:#ffffff;border-radius:14px;overflow:hidden;">
        <tr>
            <td
                style="background:#0284c7;background:linear-gradient(135deg,#06b6d4,#2563eb);padding:32px;color:#ffffff;">
                <div style="font-size:13px;letter-spacing:1px;">NEW OPENING</div>
                <div style="font-size:24px;font-weight:bold;margin-top:8px;">{{ $position['title'] }}</div>
                <div style="font-size:24px;font-weight:bold;margin-top:8px;">{{ $position['locations'] ?? '-' }}</div>
            </td>
        </tr>
        <tr>
            <td style="padding:28px;color:#334155;font-size:15px;line-height:1.6;">
                <p style="margin-top:0;">A new position has been created. Please review the details below.</p>
                <p><strong>Industry:</strong> {{ $position['industry'] ?: 'Not specified' }}</p>
                <p><strong>Skills:</strong> {{ $position['skills'] ?: 'Not specified' }}</p>
                <a href="{{ $position['url'] }}"
                    style="display:inline-block;margin-top:10px;padding:12px 24px;background:#2563eb;color:#ffffff;text-decoration:none;border-radius:8px;font-weight:bold;">View
                    Position</a>
            </td>
        </tr>
    </table>
</body>

</html>
