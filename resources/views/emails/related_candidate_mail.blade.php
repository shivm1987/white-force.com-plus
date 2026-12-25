<!DOCTYPE html
	PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<meta name="x-apple-disable-message-reformatting" />
		<title>WF Recruit AI – New Opportunity</title>
		<style type="text/css">
			/* Hide details triangle marker */
			details summary::-webkit-details-marker {
				display: none !important;
			}

			details summary {
				list-style: none !important;
			}

			/* Hide the summary (short description & See More button) when open */
			details[open] summary {
				display: none !important;
			}
		</style>
	</head>

	<body>

		<!-- Outer wrapper -->
		<table role="presentation" cellpadding="0" cellspacing="0" border="0"
			width="100%" style="background-color:#ffffff;">
			<tr>
				<td class="wrapper" align="center" style="padding: 30px 15px;">

					<!-- Main container -->
					<table class="main-table" role="presentation" cellpadding="0"
						cellspacing="0" border="0" width="620"
						style="width:620px; max-width:620px;">

						<!-- ══════════════ TOPBAR ══════════════ -->
						<tr>
							<td style="padding-bottom: 20px;">
								<table role="presentation" cellpadding="0" cellspacing="0"
									border="0" width="100%">
									<tr>
										<!-- Logo -->
										<td width="180" valign="middle">
											<img
												src="https://white-force.com/assets/img/white-force-logo.png"
												alt="White Force" width="160"
												style="width:160px; display:block;" />
										</td>
										<!-- Badge -->
										<td align="right" valign="middle">
											<table role="presentation" cellpadding="0" cellspacing="0"
												border="0" align="right">
												<tr>
													<td style="
                        background: rgb(49, 49, 81);
                        border-radius: 4px;
                        padding: 10px 18px;
                        font-family: Arial, sans-serif;
                        font-size: 13px;
                        font-weight: 600;
                        color: #ffffff;
                        letter-spacing: 1px;
                        white-space: nowrap;
                      ">Pre-Screening Invite</td>
												</tr>
											</table>
										</td>
									</tr>
								</table>
							</td>
						</tr>

						<!-- ══════════════ HERO ══════════════ -->
						<tr>
							<td>
								<table role="presentation" cellpadding="0" cellspacing="0"
									border="0" width="100%">
									<tr>
										<td class="hero-td" style="
                  background: linear-gradient(145deg, #4e2657 0%, #27266e 55%, #282d74 100%);
                  border-top-left-radius: 16px;
                  border-top-right-radius: 16px;
                  padding: 48px 40px 40px 40px;
                ">

											<!-- Greeting -->
											<p style="
                    margin: 0 0 12px 0;
                    font-family: Arial, sans-serif;
                    font-size: 14px;
                    font-weight: 400;
                    color: #dfc50d;
                    letter-spacing: 0.3px;
                  ">Dear {{ ucwords(strtolower($details['name'])) }},</p>

											<!-- Heading -->
											<p class="h1" style="
                    margin: 0 0 8px 0;
                    font-family: Georgia, 'Times New Roman', serif;
                    font-size: 34px;
                    font-weight: 700;
                    color: #ffffff;
                    line-height: 1.2;
                  ">Congratulations! 🎉</p>

											<p class="h1-sub" style="
                    margin: 0 0 20px 0;
                    font-family: Arial, sans-serif;
                    font-size: 26px;
                    font-weight: 300;
                    color: rgba(255,255,255,0.70);
                    line-height: 1.3;
                  ">You've been shortlisted.</p>

											<!-- Body text -->
											<p style="
                    margin: 0 0 24px 0;
                    font-family: Arial, sans-serif;
                    font-size: 14px;
                    line-height: 1.7;
                    color: rgba(255,255,255,0.65);
                    font-weight: 400;
                  ">We have a new opportunity that matches your profile by
												<strong style="color:#03cea4;">{{ $details['percentage']
													}}%</strong>.
												If you're interested, please answer a few quick
												questions by clicking the button below.
											</p>

											<!-- Match percentage badge -->
											<table role="presentation" cellpadding="0" cellspacing="0"
												border="0" style="margin-bottom: 28px;">
												<tr>
													<td style="
                        background-color: rgba(3,206,164,0.10);
                        border-radius: 100px;
                        padding: 7px 20px;
                        font-family: Arial, sans-serif;
                        font-size: 13px;
                        font-weight: 600;
                        color: #03cea4;
                        white-space: nowrap;
                      ">&#9679; {{ $details['percentage'] }}% Profile Match
													</td>
												</tr>
											</table>

											<!-- CTA Button -->
											<table role="presentation" cellpadding="0" cellspacing="0"
												border="0">
												<tr>
													<td
														style="background-color:#ffffff; border-radius:8px;">
														<a href="{{ $details['link'] }}" style="
                          display: inline-block;
                          padding: 15px 40px;
                          background-color: #ffffff;  
                          font-family: Arial, sans-serif;
                          font-size: 15px;
                          font-weight: 600;
                          color: #161618;
                          text-decoration: none;
                          border-radius: 8px;
                        ">&#128172; Start Pre-Screening Chat</a>
													</td>
												</tr>
											</table>

											<!-- Expiry -->
											<p style="
                    margin: 16px 0 0 0;
                    font-family: Arial, sans-serif;
                    font-size: 12px;
                    color: rgba(255,255,255,0.38);
                  ">This link is valid until
												<strong style="color:#EF476F;">{{ date('d M Y',
													strtotime($details['expire_date'])) }}</strong>
											</p>

										</td>
									</tr>
								</table>
							</td>
						</tr>

						<!-- ══════════════ OPPORTUNITY DETAILS ══════════════ -->
						<tr>
							<td class="card-td" style="
            background-color: #12131a;
            border-left: 1px solid rgba(255,255,255,0.07);
            border-right: 1px solid rgba(255,255,255,0.07);
            padding: 36px 40px;
          ">

								<!-- Section label -->
								<p style="
              margin: 0 0 8px 0;
              font-family: Arial, sans-serif;
              font-size: 11px;
              font-weight: 700;
              letter-spacing: 2px;
              text-transform: uppercase;
              color: #FFC43D;
            ">Opportunity Details</p>

								<!-- Job title -->
								<p style="
              margin: 0 0 24px 0;
              font-family: Georgia, 'Times New Roman', serif;
              font-size: 26px;
              font-weight: 700;
              color: #ffffff;
            ">{{ $details['position_name'] }}</p>

								<!-- Red underline -->
								<table role="presentation" cellpadding="0" cellspacing="0"
									border="0" width="100%" style="margin-bottom:24px;">
									<tr>
										<td width="180"
											style="height:2px; background-color:rgba(239,71,111,0.5); font-size:0; line-height:0;">
											&nbsp;</td>
										<td style="font-size:0; line-height:0;">&nbsp;</td>
									</tr>
								</table>

								<!-- Detail rows : label upar, value neeche (stacked / column-wise) -->
								<!-- Skills -->
								<table role="presentation" cellpadding="0" cellspacing="0"
									border="0" width="100%"
									style="border-bottom:1px solid rgba(255,255,255,0.06);">
									<tr>
										<td valign="top" style="
                  padding: 14px 0 4px 0;
                  font-family: Arial, sans-serif;
                  font-size: 12px;
                  letter-spacing: 0.8px;
                  color: rgba(255,255,255,0.50);
                  text-transform: uppercase;">Skills</td>
									</tr>
									<tr>
										<td valign="top" style="
                  padding: 0 0 14px 0;
                  font-family: Arial, sans-serif;
                  font-size: 14px;
                  color: #ffffff;
                  line-height: 1.7;
                ">
											@if(!empty($details['skillSet']))
											@foreach(explode(',', $details['skillSet']) as $skill)
											@if(!empty(trim($skill)))
											<span style="
                                  display: inline-block;
                                  background-color: rgba(255, 255, 255, 0.08);
                                  color: #ffffff;
                                  padding: 4px 10px;
                                  margin: 4px 6px 4px 0;
                                  border-radius: 4px;
                                  font-size: 13px;
                                  font-family: Arial, sans-serif;
                                  border: 1px solid rgba(255, 255, 255, 0.15);
                              ">{{ trim($skill) }}</span>
											@endif
											@endforeach
											@else
											-
											@endif
										</td>
									</tr>
								</table>

								<!-- Experience -->
								<table role="presentation" cellpadding="0" cellspacing="0"
									border="0" width="100%"
									style="border-bottom:1px solid rgba(255,255,255,0.06);">
									<tr>
										<td valign="top" style="
                  padding: 14px 0 4px 0;
                  font-family: Arial, sans-serif;
                  font-size: 12px;
                  letter-spacing: 0.8px;
                  color: rgba(255,255,255,0.50);
                  text-transform: uppercase;
                ">Experience</td>
									</tr>
									<tr>
										<td valign="top" style="
                  padding: 0 0 14px 0;
                  font-family: Arial, sans-serif;
                  font-size: 14px;
                  color: #ffffff;
                  line-height: 1.7;
                ">{{ $details['exp_range'] }}</td>
									</tr>
								</table>

								<!-- Salary -->
								<table role="presentation" cellpadding="0" cellspacing="0"
									border="0" width="100%"
									style="border-bottom:1px solid rgba(255,255,255,0.06);">
									<tr>
										<td valign="top" style="
                  padding: 14px 0 4px 0;
                  font-family: Arial, sans-serif;
                  font-size: 12px;
                  letter-spacing: 0.8px;
                  color: rgba(255,255,255,0.50);
                  text-transform: uppercase;
                ">Salary</td>
									</tr>
									<tr>
										<td valign="top" style="
                  padding: 0 0 14px 0;
                  font-family: Arial, sans-serif;
                  font-size: 14px;
                  color: #ffffff;
                  line-height: 1.7;
                ">{{ !empty($details['salary_range']) &&
											$details['salary_range'] != '0 To 0' ?
											$details['salary_range'] : 'As Per Company Norms' }}</td>
									</tr>
								</table>

								<!-- Job Type -->
								<table role="presentation" cellpadding="0" cellspacing="0"
									border="0" width="100%"
									style="border-bottom:1px solid rgba(255,255,255,0.06);">
									<tr>
										<td valign="top" style="
                  padding: 14px 0 4px 0;
                  font-family: Arial, sans-serif;
                  font-size: 12px;
                  letter-spacing: 0.8px;
                  color: rgba(255,255,255,0.50);
                  text-transform: uppercase;
                ">Job Type</td>
									</tr>
									<tr>
										<td valign="top" style="
                  padding: 0 0 14px 0;
                  font-family: Arial, sans-serif;
                  font-size: 14px;
                  color: #ffffff;
                  line-height: 1.7;
                ">{{ $details['job_type'] }}</td>
									</tr>
								</table>

								<!-- Description -->
								<table role="presentation" cellpadding="0" cellspacing="0"
									border="0" width="100%">
									<tr>
										<td valign="top" style="
                  padding: 14px 0 4px 0;
                  font-family: Arial, sans-serif;
                  font-size: 12px;
                  letter-spacing: 0.8px;
                  color: rgba(255,255,255,0.50);
                  text-transform: uppercase;
                ">Description</td>
									</tr>
									<tr>
										<td valign="top" style="
                  padding: 0 0 4px 0;
                  font-family: Arial, sans-serif;
                  font-size: 14px;
                  color: #ffffff;
                  line-height: 1.7;
                ">
											@if(!empty($details['job_description']))
											@if(strlen(strip_tags($details['job_description'])) > 160)
											<details class="jd-details" style="outline: none;">
												<summary
													style="list-style: none; outline: none; cursor: pointer; display: block;">
													<div class="desc-short-inline"
														style="display: inline; line-height: 1.7;">
														{!!
														Str::limit(strip_tags($details['job_description']),
														160, '...') !!}
													</div>
													<span class="see-more-btn"
														style="color: #03cea4; font-weight: bold; text-decoration: underline; margin-left: 5px; white-space: nowrap;">See
														More</span>
												</summary>
												<div class="desc-full" style="line-height: 1.7;">
													{!! $details['job_description'] !!}
												</div>
											</details>
											@else
											<div style="line-height: 1.7;">
												{!! $details['job_description'] !!}
											</div>
											@endif
											@else
											-
											@endif
										</td>
									</tr>
								</table>

							</td>
						</tr>

						<!-- ══════════════ CONTACT ══════════════ -->
						<tr>
							<td class="card-td" style="
            background-color: #12131a;
            border-left: 1px solid rgba(255,255,255,0.07);
            border-right: 1px solid rgba(255,255,255,0.07);
            border-top: 1px solid rgba(255,255,255,0.07);
            padding: 28px 40px 32px 40px;
            text-align: center;
          ">

								<p style="
              margin: 0 0 14px 0;
              font-family: Arial, sans-serif;
              font-size: 11px;
              font-weight: 700;
              letter-spacing: 2px;
              text-transform: uppercase;
              color: rgba(184,182,68,0.9);
            ">Or reach us directly</p>

								<!-- Contact info -->
								<p
									style="margin: 0 0 20px 0; font-family: Arial, sans-serif; font-size: 15px; color: #ffffff; line-height: 1.8;">
									&#9993; <a href="mailto:{{ $details['auth_email'] }}"
										style="color:#ffffff !important; text-decoration:none !important;">{{
										$details['auth_email'] }}</a>
									&nbsp;&nbsp;
									&#128222; <a href="tel:{{ $details['auth_number'] }}"
										style="color:#ffffff !important; text-decoration:none !important;">+91
										{{ $details['auth_number'] ?? '-' }}</a>
								</p>

								<!-- Contact buttons -->
								<table role="presentation" cellpadding="0" cellspacing="0"
									border="0" align="center">
									<tr>
										<!-- WhatsApp -->
										<td class="contact-td" style="padding: 0 6px;">
											<a href="https://api.whatsapp.com/send?phone=91{{ $details['auth_number'] }}&text=hi"
												target="_blank" style="
                    display: inline-block;
                    padding: 11px 22px;
                    border-radius: 7px;
                    background-color: rgba(18,140,126,0.12);
                    border: 1px solid rgba(37,211,102,0.25);
                    font-family: Arial, sans-serif;
                    font-size: 14px;
                    font-weight: 500;
                    color: #25d366;
                    text-decoration: none;
                    white-space: nowrap;
                  ">&#128172; WhatsApp</a>
										</td>
										<!-- Call -->
										<td class="contact-td" style="padding: 0 6px;">
											<a href="tel:{{ $details['auth_number'] }}" style="
                    display: inline-block;
                    padding: 11px 22px;
                    border-radius: 7px;
                    background-color: rgba(53,158,238,0.10);
                    border: 1px solid rgba(53,158,238,0.25);
                    font-family: Arial, sans-serif;
                    font-size: 14px;
                    font-weight: 500;
                    color: #359eee;
                    text-decoration: none;
                    white-space: nowrap;
                  ">&#128222; Call</a>
										</td>
										<!-- Email -->
										<td class="contact-td" style="padding: 0 6px;">
											<a href="mailto:{{ $details['auth_email'] }}" style="
                    display: inline-block;
                    padding: 11px 22px;
                    border-radius: 7px;
                    background-color: rgba(239,71,111,0.08);
                    border: 1px solid rgba(239,71,111,0.25);
                    font-family: Arial, sans-serif;
                    font-size: 14px;
                    font-weight: 500;
                    color: #EF476F;
                    text-decoration: none;
                    white-space: nowrap;
                  ">&#9993; Email</a>
										</td>
									</tr>
								</table>

							</td>
						</tr>

						<!-- ══════════════ FOOTER ══════════════ -->
						<tr>
							<td style="
            background-color:#24254f;
            border-left: 1px solid rgba(255,255,255,0.07);
            border-right: 1px solid rgba(255,255,255,0.07);
            border-bottom: 1px solid rgba(255,255,255,0.07);
            border-bottom-left-radius: 14px;
            border-bottom-right-radius: 14px;
            padding: 0 40px 24px 40px;
            text-align: center;
          ">

								<!-- Thin divider -->
								<table role="presentation" cellpadding="0" cellspacing="0"
									border="0" width="100%" style="margin-bottom:22px;">
									<!-- <tr><td style="height:1px; background-color:#24254f; font-size:0; line-height:0;">&nbsp;</td></tr> -->
								</table>

								<!-- Social icons -->
								<p
									style="margin: 0 0 16px 0; font-family: Arial, sans-serif; font-size: 13px;">
									<a href="https://www.facebook.com/thewhiteforce"
										target="_blank"
										style="color:rgb(255, 255, 255); text-decoration:none; margin:0 8px;">Facebook</a>
									<a href="https://twitter.com/whiteforce2020" target="_blank"
										style="color:rgb(255, 255, 255); text-decoration:none; margin:0 8px;">Twitter</a>
									<a href="https://www.instagram.com/whiteforcegroup/"
										target="_blank"
										style="color:rgb(255, 255, 255); text-decoration:none; margin:0 8px;">Instagram</a>
									<a href="https://www.linkedin.com/company/whiteforce2020"
										target="_blank"
										style="color:rgb(255, 255, 255); text-decoration:none; margin:0 8px;">LinkedIn</a>
								</p>

								<p style="
              margin: 0 0 6px 0;
              font-family: Arial, sans-serif;
              font-size: 12px;
              color: rgb(255, 255, 255);
              line-height: 1.6;
            "><strong style="color:rgb(255, 255, 255);">NOTE:</strong> This is
									a system generated message. Do not reply to this email.</p>

								<p
									style="margin:0; font-family: Arial, sans-serif; font-size: 12px;">
									<a href="https://www.white-force.com/" target="_blank"
										style="color:#d9d512; text-decoration:none;">&#169;
										Copyright by White Force</a>
								</p>

							</td>
						</tr>

						<!-- Bottom spacer -->
						<tr>
							<td style="height:30px; font-size:0; line-height:0;">&nbsp;</td>
						</tr>

					</table>
				</td>
			</tr>
		</table>

	</body>
</html>