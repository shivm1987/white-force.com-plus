<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Rescheduled - White Force</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
      body {
        margin: 0;
        padding: 0;
        background-color: #f8fafc;
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
        color: #334155;
        -webkit-font-smoothing: antialiased;
      }
      table {
        border-collapse: collapse;
        width: 100%;
      }
      td {
        padding: 0;
      }
      a {
        color: #FF6F61;
        text-decoration: none;
      }
      .email-container {
        width: 100%;
        max-width: 600px;
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        margin: 20px auto;
      }
      .header-gradient {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        padding: 30px 40px;
        color: #ffffff;
      }
      .logo-img {
        height: 40px;
        display: block;
        border: 0;
      }
      .content {
        padding: 40px;
      }
      .greeting {
        font-size: 22px;
        font-weight: 600;
        color: #0f172a;
        margin: 0 0 10px 0;
      }
      .intro-text {
        font-size: 16px;
        line-height: 1.6;
        color: #64748b;
        margin: 0 0 30px 0;
      }
      .details-card {
        background: #fffcfb;
        border: 1px solid #ffe6e4;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 30px;
      }
      .details-title {
        font-size: 16px;
        font-weight: 700;
        color: #FF6F61;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 0 0 18px 0;
        display: flex;
        align-items: center;
      }
      .detail-row {
        margin-bottom: 12px;
        font-size: 15px;
        line-height: 1.5;
      }
      .detail-row:last-child {
        margin-bottom: 0;
      }
      .detail-label {
        font-weight: 600;
        color: #0f172a;
        width: 110px;
        display: inline-block;
        vertical-align: top;
      }
      .detail-val {
        color: #475569;
        display: inline-block;
        width: calc(100% - 120px);
        vertical-align: top;
      }
      .section-divider {
        border: none;
        border-top: 1px solid #f1f5f9;
        margin: 30px 0;
      }
      .job-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 30px;
      }
      .job-title {
        font-size: 18px;
        font-weight: 600;
        color: #0f172a;
        margin: 0 0 16px 0;
      }
      .grid-item {
        width: 50%;
        float: left;
        margin-bottom: 12px;
        box-sizing: border-box;
      }
      .grid-label {
        font-size: 12px;
        font-weight: 600;
        color: #94a3b8;
        text-transform: uppercase;
        margin-bottom: 2px;
      }
      .grid-val {
        font-size: 14px;
        color: #334155;
        font-weight: 500;
      }
      .jd-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
        font-size: 13.5px;
        line-height: 1.6;
        color: #475569;
        max-height: 150px;
        overflow-y: auto;
      }
      .btn-cta {
        display: inline-block;
        background: linear-gradient(135deg, #FF6F61 0%, #DE6262 100%);
        color: #ffffff !important;
        font-weight: 600;
        font-size: 15px;
        padding: 14px 28px;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0 4px 6px -1px rgba(254, 111, 97, 0.2), 0 2px 4px -1px rgba(254, 111, 97, 0.1);
        margin: 10px 0 30px 0;
      }
      .btn-cta:hover {
        box-shadow: 0 10px 15px -3px rgba(254, 111, 97, 0.3);
      }
      .recruiter-signature {
        background: #f1f5f9;
        border-radius: 12px;
        padding: 20px 24px;
        margin-top: 30px;
      }
      .recruiter-title {
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 10px;
      }
      .recruiter-name {
        font-size: 16px;
        font-weight: 600;
        color: #0f172a;
        margin: 0 0 4px 0;
      }
      .recruiter-info {
        font-size: 14px;
        color: #475569;
        margin: 2px 0;
      }
      .footer-bar {
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        padding: 24px;
        text-align: center;
        font-size: 12px;
        color: #94a3b8;
      }
      .clear {
        clear: both;
      }
      @media only screen and (max-width: 600px) {
        .content {
          padding: 24px;
        }
        .header-gradient {
          padding: 20px 24px;
        }
        .grid-item {
          width: 100%;
          float: none;
        }
        .detail-label, .detail-val {
          display: block;
          width: 100%;
        }
        .detail-val {
          margin-top: 4px;
        }
      }
    </style>
  </head>
  <body>
    <table role="presentation">
      <tr>
        <td align="center" style="padding: 20px 10px;">
          <div class="email-container">
            <!-- Header -->
            <div class="header-gradient">
              <table role="presentation">
                <tr>
                  <td>
                    <img src="https://white-force.com/assets/worldcup/images/white-forcelogo.png" alt="White Force Logo" class="logo-img">
                  </td>
                  <td align="right" style="font-size: 12px; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">
                    Interview Update
                  </td>
                </tr>
              </table>
            </div>

            <!-- Content Body -->
            <div class="content">
              <h2 class="greeting">Hello {{ $info['name'] }},</h2>
              <p class="intro-text">
                Your interview details for the <strong>{{ $info['position'] }}</strong> position at <strong>{{ $info['companyname'] ?? 'our client company' }}</strong> have been rescheduled. Please review the updated schedule and venue details below:
              </p>

              <!-- Rescheduled Details Card -->
              <div class="details-card">
                <h3 class="details-title">
                  <span style="margin-right: 8px;">🕒</span> Updated Schedule
                </h3>
                
                <div class="detail-row">
                  <span class="detail-label">New Date:</span>
                  <span class="detail-val"><strong>{{ $info['interview_date'] }}</strong></span>
                </div>
                
                <div class="detail-row">
                  <span class="detail-label">New Time:</span>
                  <span class="detail-val">{{ Carbon\Carbon::parse($info['timefrom'])->format('h:i A') }} to {{ Carbon\Carbon::parse($info['timeto'])->format('h:i A') }}</span>
                </div>
                
                <div class="detail-row">
                  <span class="detail-label">Venue / Link:</span>
                  <span class="detail-val">{{ $info['venue'] }}</span>
                </div>
              </div>

              <hr class="section-divider">

              <!-- Job Specifications Card -->
              <div class="job-card">
                <h3 class="job-title">Job Profile details</h3>
                
                <div style="margin-bottom: 10px;">
                  <div class="grid-item">
                    <div class="grid-label">Position</div>
                    <div class="grid-val">{{ $info['position'] }}</div>
                  </div>
                  <div class="grid-item">
                    <div class="grid-label">Job Type</div>
                    <div class="grid-val">{{ ucfirst($info['job_type'] ?? 'Full Time') }}</div>
                  </div>
                  <div class="clear"></div>
                </div>

                <div style="margin-bottom: 10px;">
                  <div class="grid-item">
                    <div class="grid-label">Experience Required</div>
                    <div class="grid-val">{{ $info['min_exp'] }} - {{ $info['max_exp'] }} Years</div>
                  </div>
                  <div class="grid-item">
                    <div class="grid-label">Salary Range</div>
                    <div class="grid-val">
                      @if($info['min_salary'] && $info['max_salary'])
                        ₹{{ number_format($info['min_salary']) }} - ₹{{ number_format($info['max_salary']) }}
                      @else
                        Best in Industry
                      @endif
                    </div>
                  </div>
                  <div class="clear"></div>
                </div>

                @if(!empty($job_description))
                  <div class="grid-label" style="margin-top: 15px;">Job Description</div>
                  <div class="jd-box">
                    {!! nl2br(e($job_description)) !!}
                  </div>
                @endif
              </div>

              <!-- CTA for Questions and Answers -->
              @if(!empty($info['qa']))
                <div style="text-align: center;">
                  <a href="{{ $info['qa'] }}" target="_blank" class="btn-cta">
                    Prepare with Interview Q&As
                  </a>
                </div>
              @endif

              <p class="intro-text" style="margin-bottom: 0;">
                If you have any questions or require further assistance, please contact your coordinator using the contact details provided below.
              </p>

              <!-- Recruiter Card -->
              <div class="recruiter-signature">
                <div class="recruiter-title">Your Coordinator Details</div>
                <h4 class="recruiter-name">{{ $info['sender_name'] }}</h4>
                <p class="recruiter-info">✉️ <a href="mailto:{{ $info['sender_email'] }}" style="color: #475569;">{{ $info['sender_email'] }}</a></p>
                @if(!empty($info['sender_contact']))
                  <p class="recruiter-info">📞 {{ $info['sender_contact'] }}</p>
                @endif
              </div>
            </div>

            <!-- Footer -->
            <div class="footer-bar">
              <p style="margin: 0 0 8px 0;">This email was sent via White Force Recruitment Platform.</p>
              <p style="margin: 0;">&copy; {{ date('Y') }} White Force. All rights reserved.</p>
            </div>
          </div>
        </td>
      </tr>
    </table>
  </body>
</html>
