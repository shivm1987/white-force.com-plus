<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pre-screening Completed Notification</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f8; font-family: Arial, sans-serif; -webkit-text-size-adjust: none; text-size-adjust: none;">

<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background-color: #f4f6f8; padding: 30px 15px;">
  <tr>
    <td align="center">
      <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="width: 600px; max-width: 600px; background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); overflow: hidden;">
        
        <!-- Header -->
        <tr>
          <td style="background-color: #27266e; padding: 30px 40px; text-align: center;">
            <h1 style="margin: 0; font-family: Georgia, 'Times New Roman', serif; font-size: 24px; color: #ffffff; font-weight: 700; letter-spacing: 0.5px;">Pre-screening Completed!</h1>
            <p style="margin: 5px 0 0 0; font-size: 14px; color: #dfc50d;">Candidate shortlisting update</p>
          </td>
        </tr>

        <!-- Content -->
        <tr>
          <td style="padding: 40px 40px 30px 40px;">
            <p style="margin: 0 0 20px 0; font-size: 16px; color: #333333; line-height: 1.5;">
              Dear Recruiter,
            </p>
            <p style="margin: 0 0 24px 0; font-size: 15px; color: #555555; line-height: 1.6;">
              A candidate has completed the pre-screening chat for the position of <strong>{{ $candidate_data->position->position_name ?? 'N/A' }}</strong>. Below are the details and responses submitted by the candidate:
            </p>

            <!-- Details Table -->
            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse: collapse; margin-bottom: 30px; font-size: 14px;">
              
              <!-- Candidate Name -->
              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555; width: 40%;">Candidate Name</td>
                <td style="padding: 12px 10px; color: #333333;">{{ !empty($candidate_data->candidate->name) ? ucwords(strtolower($candidate_data->candidate->name)) : 'N/A' }}</td>
              </tr>

              <!-- Position -->
              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Position Name</td>
                <td style="padding: 12px 10px; color: #333333;">{{ $candidate_data->position->position_name ?? 'N/A' }}</td>
              </tr>

              <!-- Interested -->
              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Is Interested?</td>
                <td style="padding: 12px 10px; color: #333333; text-transform: capitalize;">
                  @if(!empty($candidate_data->is_interested) && strtolower($candidate_data->is_interested) == 'yes')
                    <span style="color: #25d366; font-weight: bold;">Yes</span>
                  @else
                    <span style="color: #ef476f; font-weight: bold;">No</span>
                  @endif
                </td>
              </tr>

              <!-- Experience -->
              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Experienced?</td>
                <td style="padding: 12px 10px; color: #333333; text-transform: capitalize;">{{ $candidate_data->is_experienced ?? 'N/A' }}</td>
              </tr>

              @if(!empty($candidate_data->is_experienced) && strtolower($candidate_data->is_experienced) == 'yes')
              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Experience Range</td>
                <td style="padding: 12px 10px; color: #333333;">{{ $candidate_data->experience_range ?? 'N/A' }}</td>
              </tr>
              @endif

              <!-- Current CTC -->
              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Current CTC</td>
                <td style="padding: 12px 10px; color: #333333;">{{ $candidate_data->current_ctc ?? 'N/A' }}</td>
              </tr>

              <!-- Expected CTC -->
              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Expected CTC</td>
                <td style="padding: 12px 10px; color: #333333;">{{ $candidate_data->expected_ctc ?? 'N/A' }}</td>
              </tr>

              <!-- Notice Period -->
              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Notice Period</td>
                <td style="padding: 12px 10px; color: #333333;">{{ $candidate_data->notice_period ?? 'N/A' }}</td>
              </tr>

              <!-- Relocate -->
              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Willing to Relocate?</td>
                <td style="padding: 12px 10px; color: #333333; text-transform: capitalize;">{{ $candidate_data->relocate ?? 'N/A' }}</td>
              </tr>

              <!-- Contact Info -->
              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Email Address</td>
                <td style="padding: 12px 10px; color: #333333;">
                  {{ $candidate_data->candidate->email ?? 'N/A' }}
                  @if(!empty($candidate_data->changed_email))
                    <br><span style="font-size: 12px; color: #888888;">(Updated: {{ $candidate_data->changed_email }})</span>
                  @endif
                </td>
              </tr>

              <tr style="border-bottom: 1px solid #eeeeee;">
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Mobile Number</td>
                <td style="padding: 12px 10px; color: #333333;">
                  {{ $candidate_data->candidate->mobile ?? 'N/A' }}
                  @if(!empty($candidate_data->changed_mobile))
                    <br><span style="font-size: 12px; color: #888888;">(Updated: {{ $candidate_data->changed_mobile }})</span>
                  @endif
                </td>
              </tr>

              <!-- Revert Date -->
              <tr>
                <td style="padding: 12px 10px; font-weight: bold; color: #555555;">Completed Date</td>
                <td style="padding: 12px 10px; color: #333333;">{{ !empty($candidate_data->revert_date) ? date('d-m-Y', strtotime($candidate_data->revert_date)) : 'N/A' }}</td>
              </tr>
            </table>

            <p style="margin: 0; font-size: 14px; color: #777777; line-height: 1.5; text-align: center;">
              You can view the detailed profile and matching candidate details in the WhiteForce dashboard.
            </p>
          </td>
        </tr>

        <!-- Footer -->
        <tr>
          <td style="background-color: #24254f; padding: 20px 40px; text-align: center; font-size: 12px; color: #bbbbbb;">
            <p style="margin: 0;">This is a system generated notification. Please do not reply to this email.</p>
            <p style="margin: 5px 0 0 0;">&copy; {{ date('Y') }} White Force. All rights reserved.</p>
          </td>
        </tr>

      </table>
    </td>
  </tr>
</table>

</body>
</html>
