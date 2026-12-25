<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <title>New Candidate Applied</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap"
      rel="stylesheet">
    <style>
      body {
        margin: 0;
        padding: 0;
        background-color: #f4f6f8;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto,
        Arial, sans-serif;
        color: #333333;
      }
      table {
        border-collapse: collapse;
      }
      a {
        color: #1a73e8;
        text-decoration: none;
      }
      @media only screen and (max-width: 600px) {
        .container {
          width: 100% !important;
          padding: 12px !important;
        }

        .content {
          padding: 16px !important;
        }

        .two-column {
          display: block !important;
          width: 100% !important;
        }

        .btn {
          display: block !important;
          width: 100% !important;
        }
      }
    </style>
  </head>
  <body>
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
      <tr>
        <td align="center" style="padding: 24px 12px;">
          <table class="container" width="600" cellpadding="0" cellspacing="0"
            role="presentation"
            style="width:600px; max-width:600px; background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 6px rgba(16,24,40,0.08);">
            <!-- Header -->
            <tr>
              <td
                style="background: linear-gradient(90deg,#0f172a,#1e3a8a); padding:18px 20px; color:#fff;">
                <table width="100%" cellpadding="0" cellspacing="0"
                  role="presentation">
                  <tr>
                    <td valign="middle" style="vertical-align:middle;">
                      <img src="https://white-force.com/assets/worldcup/images/white-forcelogo.png"
                        alt="" width="140"
                        style="display:block; border:0; max-width:140px;">
                    </td>
                    <td align="right" valign="middle"
                      style="vertical-align:middle; color:#e6eefc; font-size:14px;">
                      <strong>{{ $job->clientname ?? '-' }}</strong><br>
                      <span style="opacity:.85; font-size:12px;">New Candidate
                        Applied</span>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>

            <!-- Body -->
            <tr>
              <td class="content" style="padding:20px 24px;">
                <h2 style="margin:0 0 12px 0; font-size:20px; color:#0b1226;">
                  New Candidate Applied</h2>

                {{-- Job Card --}}
                <table width="100%" cellpadding="0" cellspacing="0"
                  role="presentation" style="margin-bottom:16px;">
                  <tr>
                    <td
                      style="padding:12px; border:1px solid #e6eef6; border-radius:6px; background:#fbfdff;">
                      <p style="margin:0 0 6px 0;"><strong
                          style="color:#0b1226;">Job Title:</strong> {{
                        $job->position_name ?? '-' }}</p>
                      <p style="margin:0 0 6px 0;"><strong
                          style="color:#0b1226;">Industry:</strong> {{
                        $job->industry ?? '-' }}</p>
                      <p style="margin:0 0 0 0;"><strong
                          style="color:#0b1226;">City:</strong> {{ $job->city ??
                        '-' }}</p>
                    </td>
                  </tr>
                </table>

                <hr
                  style="border:none; border-top:1px solid #eef3f7; margin:16px 0;">

                {{-- Candidate Details --}}
                <h3 style="margin:0 0 12px 0; font-size:16px; color:#0b1226;">
                  Candidate Details</h3>
                <table width="100%" cellpadding="0" cellspacing="0"
                  role="presentation">
                  <tr>
                    <td style="padding:8px 0;">
                      <strong>Name:</strong> {{ $candidate->name ?? '-' }}
                    </td>
                  </tr>
                  <tr>
                    <td style="padding:8px 0;">
                      <strong>Email:</strong> <a
                        href="mailto:{{ $candidate->email ?? '' }}">{{
                        $candidate->email ?? '-' }}</a>
                    </td>
                  </tr>
                  <tr>
                    <td style="padding:8px 0;">
                      <strong>Mobile:</strong> {{ $candidate->mobile ?? '-' }}
                    </td>
                  </tr>
                  <tr>
                    <td style="padding:8px 0 0 0;">
                      <strong>Candidate ID:</strong> {{ $candidate->candidate_id
                      ?? '-' }}
                    </td>
                  </tr>
                </table>

                {{-- CTA --}}
                <table width="100%" cellpadding="0" cellspacing="0"
                  role="presentation" style="margin-top:18px;">
                  <tr>
                    <td align="left">
                      {{-- $jobUrl should be provided; fallback to a generic
                      dashboard --}}
                      <a href="{{ $jobUrl ?? url('https://white-force.com/plus/all_responses/0/all/response') }}"
                        class="btn"
                        style="display:inline-block; background:#1f6feb; color:#ffffff; padding:12px 18px; border-radius:6px; text-decoration:none; font-weight:600;">View
                        Candidate / Job</a>
                    </td>
                  </tr>
                </table>

                {{-- Footer note --}}
                <p style="margin:18px 0 0 0; color:#667085; font-size:13px;">
                  This is an automated message. Please do not reply to this
                  email. Log in to your recruiter dashboard to view full
                  candidate profile and CV.
                </p>
              </td>
            </tr>

            <!-- Footer bar -->
            <tr>
              <td
                style="background:#f7fafc; padding:12px 24px; text-align:center; font-size:12px; color:#6b7280;">
                &copy; {{ date('Y') }} {{ $companyName ?? 'WhiteForce' }}. All
                rights reserved.
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
</html>