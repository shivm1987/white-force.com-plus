<?php

namespace App\Http\Controllers;

use App\Jobs\NewSendMailJob;
use App\Models\Candidate;
use App\Models\EmailAppPassword;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\RelatedCandidateToken;
use App\Models\SenderDailyMessageLimit;
use App\Models\User;
use Carbon\Carbon;
use Google\Client as GoogleClient;
use Google\Service\Calendar as GoogleCalendar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class NewSendMailController extends Controller
{
    public function generate_app_password()
    {
        $logged_in_user_id = Auth::user()->id;
        $app_password = EmailAppPassword::where('user_id', $logged_in_user_id)->first();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.app_password', compact('app_password'));
        }
        return view('app_password', compact('app_password'));
    }

    public function store_app_password(Request $request)
    {
        $logged_in_user_id = Auth::user()->id;
        $app_password = EmailAppPassword::where('user_id', $logged_in_user_id)->first();

        if (empty($app_password)) {
            // No app password found for the user, create a new one
            $app_password = new EmailAppPassword;
            $app_password->user_id = $logged_in_user_id;
            $app_password->user_name = $request->username;
            $app_password->email_address = $request->email;
            $app_password->app_password = $request->password;
            $app_password->account_type = $request->type;
            $app_password->is_verified = 1;
            $app_password->save();

            return back()->with('success', 'App Password Saved Successfully');
        } else {
            $app_password->user_id = $logged_in_user_id;
            $app_password->user_name = $request->username;
            $app_password->email_address = $request->email;
            $app_password->app_password = $request->password;
            $app_password->account_type = $request->type;
            $app_password->is_verified = 1;
            $app_password->save();

            return back()->with('success', 'User\'s App Password Updated');
        }
    }

    public function set_interview(Request $request)
    {

        try {
            $logged_in_user_id = Auth::user()->id;
            $app_password = EmailAppPassword::where('user_id', $logged_in_user_id)->first();
            $pipelineId = $request->pipeline;
            $data = Pipeline::find($pipelineId);
            $data->interview_date = $request->interview_date;
            $data->interview_time_from = $request->interview_time_from;
            $data->interview_time_to = $request->interview_time_to;
            $data->interview_venue = $request->interview_venue;
            $interview_date = Carbon::parse($data->interview_date)->format('d-m-Y');

            $data->save();
            sendWhatsappInterviewMessage($data);

            $dispach_time = getDispatchTime();
            if (isset($app_password)) {
                $info = [
                    'name' => $data->candidate->name ?? '',
                    'candidate_email' => $data->candidate->email,
                    // 'candidate_email' => 'kapilkumarkol.whiteforce@gmail.com',
                    'qa' => 'https://www.white-force.com/jobs/interview-question-answer/' . $data->position->id,
                    'position' => $data->position->position_name,
                    'companyname' => $data->position->clientname,
                    'interview_date' => $interview_date ?? '',
                    'timefrom' => $data->interview_time_from,
                    'timeto' => $data->interview_time_to,
                    'venue' => $data->interview_venue,
                    'job_description' => $data->position->job_description,
                    'min_exp' => $data->position->min_year_exp,
                    'max_exp' => $data->position->max_year_exp,
                    'job_type' => $data->position->job_type,
                    'min_salary' => $data->position->min_salary,
                    'max_salary' => $data->position->max_salary,
                    'sender_email' => Auth::user()->email,
                    'sender_name' => Auth::user()->name,
                    'sender_contact' => Auth::user()->contact,
                    'app_password' => $app_password->app_password,
                    'account_type' => $app_password->account_type,
                ];

                $html = $this->get_mail_template($info);
                // return $html;

                $data = [
                    'candidate_email' => $data->candidate->email,
                    //'candidate_email' => 'kapilkumarkol.whiteforce@gmail.com',
                    'sender_email' => $app_password->email_address,
                    'app_password' => $app_password->app_password,
                    'account_type' => $app_password->account_type,
                    'subject' => 'Interview Schduled',
                    'html' => $html,
                ];
                // return $data;
                NewSendMailJob::dispatch($data)->delay($dispach_time);
            }

            return 1;
        } catch (\Exception $ex) {
            // return $ex->getMessage();
            return 1;
        }
    }

    public function set_interview_multiple(Request $request)
    {
        $pipelines = $request->pipeline ?? [];
        $dispach_time = getDispatchTime();
        foreach ($pipelines as $pipelineId) {
            $data = Pipeline::find($pipelineId);
            $data->interview_date = $request->interview_date;
            $data->interview_time_from = $request->interview_time_from;
            $data->interview_time_to = $request->interview_time_to;
            $data->interview_venue = $request->interview_venue;
            $interview_date = Carbon::parse($data->interview_date)->format('d-m-Y');

            $data->save();
            sendWhatsappInterviewMessage($data);

            $logged_in_user_id = Auth::user()->id;
            $app_password = EmailAppPassword::where('user_id', $logged_in_user_id)->first();
            if (isset($app_password)) {
                $info = [
                    'name' => $data->candidate->name ?? '',
                    'candidate_email' => $data->candidate->email,
                    // 'candidate_email' => 'kapilkumarkol.whiteforce@gmail.com',
                    'qa' => 'https://www.white-force.com/jobs/interview-question-answer/' . $data->position->id,
                    'position' => $data->position->position_name,
                    'companyname' => $data->position->clientname,
                    'interview_date' => $interview_date ?? '',
                    'timefrom' => $data->interview_time_from,
                    'timeto' => $data->interview_time_to,
                    'venue' => $data->interview_venue,
                    'job_description' => $data->position->job_description,
                    'min_exp' => $data->position->min_year_exp,
                    'max_exp' => $data->position->max_year_exp,
                    'job_type' => $data->position->job_type,
                    'min_salary' => $data->position->min_salary,
                    'max_salary' => $data->position->max_salary,
                    'sender_email' => Auth::user()->email,
                    'sender_name' => Auth::user()->name,
                    'sender_contact' => Auth::user()->contact,
                    'app_password' => $app_password->app_password,
                    'account_type' => $app_password->account_type,
                ];

                $html = $this->get_mail_template($info);
                // return $html;
                $data = [
                    'candidate_email' => $data->candidate->email,
                    // 'candidate_email' => 'kapilkumarkol.whiteforce@gmail.com',
                    'sender_email' => $app_password->email_address,
                    'app_password' => $app_password->app_password,
                    'account_type' => $app_password->account_type,
                    'subject' => 'Interview Schduled',
                    'html' => $html,
                ];
                // return $data;
                NewSendMailJob::dispatch($data)->delay($dispach_time);
            }
        }

        return 1;
    }

    public function get_mail_template($info)
    {
        try {
            $contact = $info['sender_contact'];
            $job_description = strip_tags($info['job_description']);
            $view = view('newmail', compact('info', 'contact', 'job_description'));
            $html = $view->render();

            return $html;
        } catch (\Exception $ex) {
            return $ex->getMessage();

            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    /**
     * Batch validate email addresses using Astro-Buddy Email Validation API
     *
     * @param array $emails
     * @return array Map of [lowercase_email => ['valid' => bool, 'status' => string, 'reason' => string, 'details' => array]]
     */
    private function validateEmailBatch(array $emails): array
    {
        $resultsMap = [];
        $uniqueEmails = array_values(array_unique(array_filter(array_map('trim', $emails))));

        if (empty($uniqueEmails)) {
            return $resultsMap;
        }

        $validSyntaxEmails = [];
        foreach ($uniqueEmails as $email) {
            $emailLower = strtolower($email);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $resultsMap[$emailLower] = [
                    'valid' => false,
                    'status' => 'invalid_syntax',
                    'reason' => 'Invalid email format/syntax',
                    'details' => ['syntax_error' => true]
                ];
            } else {
                // Pre-populate with valid true by default so slow API or failures never block valid candidates
                $resultsMap[$emailLower] = [
                    'valid' => true,
                    'status' => 'deliverable',
                    'reason' => 'Syntax valid',
                    'details' => []
                ];
                $validSyntaxEmails[] = $email;
            }
        }

        if (empty($validSyntaxEmails)) {
            return $resultsMap;
        }

        $chunks = array_chunk($validSyntaxEmails, 50);
        $apiUrl = 'https://astro-buddy.in/django/api/batch-validate/';

        foreach ($chunks as $chunk) {
            try {
                $payload = json_encode(['emails' => array_values($chunk)]);
                $ch = curl_init($apiUrl);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Content-Type: application/json',
                    'User-Agent: WhiteForce-ATS/2.0'
                ]);
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
                curl_setopt($ch, CURLOPT_TIMEOUT, 4); // Max 4 seconds so web request stays fast
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlErr = curl_error($ch);
                curl_close($ch);

                if (!$curlErr && $httpCode === 200 && !empty($response)) {
                    $data = json_decode($response, true);
                    if (isset($data['results']) && is_array($data['results'])) {
                        foreach ($data['results'] as $res) {
                            $e = strtolower(trim($res['email'] ?? ''));
                            if (empty($e)) continue;

                            $status = strtolower($res['status'] ?? '');
                            $score = (int) ($res['score'] ?? 0);
                            $isDisposable = !empty($res['disposable']);
                            $smtpStatus = strtolower($res['smtp']['smtp_status'] ?? '');
                            $smtpCode = (int) ($res['smtp']['smtp_code'] ?? 0);

                            // Email is undeliverable only if explicitly mailbox doesn't exist, disposable, or score < 40
                            $isUndeliverable = ($status === 'undeliverable'
                                || $smtpStatus === 'mailbox_does_not_exist'
                                || $smtpCode === 550
                                || $isDisposable
                                || ($score < 40 && $status !== 'deliverable'));

                            $isValid = !$isUndeliverable;

                            $reason = 'Valid email';
                            if (!$isValid) {
                                $smtpMsg = $res['smtp']['smtp_message'] ?? null;
                                if (!empty($smtpStatus) && $smtpStatus !== 'smtp_port_blocked') {
                                    $reason = str_replace('_', ' ', $smtpStatus);
                                } elseif (!empty($smtpMsg)) {
                                    $reason = $smtpMsg;
                                } elseif ($isDisposable) {
                                    $reason = 'Disposable temporary email address';
                                } else {
                                    $reason = $status ?: 'Undeliverable mailbox';
                                }
                            }

                            $resultsMap[$e] = [
                                'valid' => $isValid,
                                'status' => $status ?: ($isValid ? 'deliverable' : 'undeliverable'),
                                'reason' => $reason,
                                'details' => $res
                            ];
                        }
                    }
                }
            } catch (\Throwable $th) {
                // Ignore API errors, keep pre-populated deliverable status
            }
        }

        return $resultsMap;
    }

    public function send_related_candidate_mail(Request $request)
    {
        @set_time_limit(120);
        @ignore_user_abort(true);

        try {
            $dispach_time = getDispatchTime();
            $logged_in_user_id = Auth::user()->id;
            $app_password = EmailAppPassword::where('user_id', $logged_in_user_id)->first();

            if (! $app_password) {
                return response()->json([
                    'status' => 'error',
                    'error_type' => 'app_password_missing',
                    'message' => 'You have not set up your Email App Password. Please configure it to send mails.',
                ]);
            }

            $selected_candidates_percentage = [];
            $candCollection = $this->resolveSelectedCandidates($request->selectedCandidate, $selected_candidates_percentage);
            $candidates = $candCollection->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'email' => $c->email])->toArray();

            if (empty($candidates)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No candidates selected for mailing.',
                ]);
            }

            $mail_date = date('Y-m-d H:i:s');
            $position = Position::select('id', 'position_name', 'min_year_exp', 'max_year_exp', 'min_salary', 'max_salary', 'job_type', 'skill_set', 'job_description')->find($request->positionId);

            if (! $position) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Position not found.',
                ]);
            }

            // 1. Batch validate emails before dispatching
            $rawEmails = array_map(fn($c) => $c['email'] ?? '', $candidates);
            $validationMap = $this->validateEmailBatch($rawEmails);

            $validCount = 0;
            $invalidCount = 0;

            foreach ($candidates as $candidate) {
                $candEmail = trim($candidate['email'] ?? '');
                $candEmailLower = strtolower($candEmail);
                $hasValidSyntax = !empty($candEmail) && filter_var($candEmail, FILTER_VALIDATE_EMAIL);

                $valInfo = $validationMap[$candEmailLower] ?? [
                    'valid' => (bool)$hasValidSyntax,
                    'status' => $hasValidSyntax ? 'deliverable' : 'undeliverable',
                    'reason' => $hasValidSyntax ? 'Valid email' : 'Empty or missing email address',
                    'details' => []
                ];

                $token = base64_encode($candidate['id'] . '_' . $request->positionId . '_' . $mail_date);
                $from_date = strtotime(date('Y-m-d', strtotime($mail_date)));
                $expire_date = date('Y-m-d', strtotime(' 15 days', $from_date));

                // Find or initialize RelatedCandidateToken with is_send_whatsaap = 0
                $related_candidate_token = RelatedCandidateToken::where([
                    'candidate_id' => $candidate['id'],
                    'position_id' => $request->positionId,
                    'mail_send_by_id' => Auth::user()->id,
                    'is_send_whatsaap' => 0,
                ])->first();

                if (empty($related_candidate_token)) {
                    $related_candidate_token = new RelatedCandidateToken();
                }

                $related_candidate_token->token = $token;
                $related_candidate_token->candidate_id = $candidate['id'];
                $related_candidate_token->position_id = $request->positionId;
                $related_candidate_token->mail_send_by_id = Auth::user()->id;
                $related_candidate_token->is_send_whatsaap = 0;
                $related_candidate_token->expire_date = $expire_date;
                $related_candidate_token->percentage = $selected_candidates_percentage[$candidate['id']] ?? 0;

                if ($valInfo['valid']) {
                    // Valid Email -> Set status pending, save and dispatch NewSendMailJob
                    $related_candidate_token->mail_status = 'pending';
                    $related_candidate_token->mail_response = json_encode([
                        'validation' => [
                            'status' => $valInfo['status'] ?? 'deliverable',
                            'score' => $valInfo['details']['score'] ?? 100,
                            'smtp' => $valInfo['details']['smtp'] ?? null,
                        ]
                    ]);
                    $related_candidate_token->save();

                    $details = [
                        'name' => $candidate['name'],
                        'email' => $candEmail,
                        'position_name' => $position->position_name,
                        'exp_range' => $position->min_year_exp . ' To ' . $position->max_year_exp . ' Years',
                        'salary_range' => $position->min_salary . ' To ' . $position->max_salary,
                        'job_type' => $position->job_type,
                        'skillSet' => $position->skill_set,
                        'auth_email' => Auth::user()->email,
                        'auth_name' => Auth::user()->name,
                        'auth_number' => Auth::user()->contact,
                        'job_description' => $position->job_description,
                        'link' => url('prescreening') . '?token=' . $token,
                        'percentage' => $selected_candidates_percentage[$candidate['id']] ?? 0,
                        'expire_date' => $expire_date,
                    ];

                    $html = $this->get_related_mail_template($details);

                    $data = [
                        'candidate_email' => $candEmail,
                        'sender_email' => $app_password->email_address,
                        'app_password' => $app_password->app_password,
                        'account_type' => $app_password->account_type,
                        'subject' => 'Congrats!! You have been shortlisted for ' . $details['position_name'] . ' position!',
                        'html' => $html,
                        'token_id' => $related_candidate_token->id,
                    ];

                    NewSendMailJob::dispatch($data);
                    $validCount++;
                } else {
                    // Invalid Email -> Record as failed with validation reason, DO NOT dispatch mail job
                    $related_candidate_token->mail_status = 'failed';
                    $related_candidate_token->mail_response = json_encode([
                        'error' => 'Invalid email: ' . ($valInfo['reason'] ?? 'Undeliverable'),
                        'validation' => [
                            'status' => $valInfo['status'] ?? 'undeliverable',
                            'reason' => $valInfo['reason'] ?? 'Mailbox unavailable',
                            'score' => $valInfo['details']['score'] ?? 0,
                            'smtp' => $valInfo['details']['smtp'] ?? null,
                        ]
                    ]);
                    $related_candidate_token->save();
                    $invalidCount++;
                }
            }

            $message = "Mails processed: {$validCount} sent/dispatched";
            if ($invalidCount > 0) {
                $message .= ", {$invalidCount} invalid emails skipped (logged in report).";
            }

            return response()->json([
                'status' => 'success',
                'total' => count($candidates),
                'valid_count' => $validCount,
                'invalid_count' => $invalidCount,
                'message' => $message,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // public function send_related_candidate_mail(Request $request)
    // {
    //     try {
    //         $dispach_time = getDispatchTime();
    //         $logged_in_user_id = Auth::user()->id;
    //         $app_password = EmailAppPassword::where('user_id', $logged_in_user_id)->first();

    //         if (! $app_password) {
    //             return response()->json([
    //                 'status' => 'error',
    //                 'error_type' => 'app_password_missing',
    //                 'message' => 'You have not set up your Email App Password. Please configure it to send mails.',
    //             ]);
    //         }

    //         // // Verify SMTP connection
    //         // $host = ($app_password->account_type === 'zoho') ? 'smtp.zoho.in' : 'smtp.gmail.com';
    //         // // try {
    //         // //     app('config')->set('mail.mailers.smtp', [
    //         // //         'transport' => 'smtp',
    //         // //         'host' => $host,
    //         // //         'port' => 587,
    //         // //         'encryption' => 'tls',
    //         // //         'username' => $app_password->email_address,
    //         // //         'password' => $app_password->app_password,
    //         // //     ]);

    //         // //     \Illuminate\Support\Facades\Mail::purge('smtp');

    //         // //     $transport = \Illuminate\Support\Facades\Mail::mailer('smtp')->getSymfonyTransport();
    //         // //     $transport->start();
    //         // //     $transport->stop();
    //         // // } catch (\Exception $ex) {
    //         // //     return response()->json([
    //         // //         'status' => 'error',
    //         // //         'error_type' => 'app_password_invalid',
    //         // //         'message' => 'Your Email App Password verification failed: '.$ex->getMessage().'. Please update it.',
    //         // //     ]);
    //         // // }
    //         // try {

    //         //     config([
    //         //         'mail.mailers.smtp' => [
    //         //             'transport' => 'smtp',
    //         //             'host' => $host,
    //         //             'port' => 587,
    //         //             'encryption' => 'tls',
    //         //             'username' => $app_password->email_address,
    //         //             'password' => $app_password->app_password,
    //         //         ]
    //         //     ]);

    //         //     Mail::purge('smtp');

    //         //     Mail::mailer('smtp')->raw('SMTP Connection Test', function ($message) use ($app_password) {
    //         //         $message->to($app_password->email_address)
    //         //             ->subject('SMTP Verification');
    //         //     });
    //         // } catch (\Exception $ex) {

    //         //     return response()->json([
    //         //         'status' => 'error',
    //         //         'error_type' => 'app_password_invalid',
    //         //         'message' => 'SMTP verification failed: ' . $ex->getMessage(),
    //         //     ]);
    //         // }
    //         $selected_candidates_data = ! empty($request->selectedCandidate) ? array_unique(explode(',', $request->selectedCandidate)) : [];
    //         $selected_candidates_percentage = $selected_candidates = [];
    //         foreach ($selected_candidates_data as $candidate) {
    //             $data_array = explode('__', $candidate);
    //             $selected_candidates_percentage[$data_array[0]] = $data_array[1];
    //             array_push($selected_candidates, $data_array[0]);
    //         }
    //         $mail_date = date('Y-m-d h:i:s');
    //         $candidates = Candidate::select('id', 'name', 'email')->whereIn('id', $selected_candidates)->get()->toArray();
    //         $position = Position::select('id', 'position_name', 'min_year_exp', 'max_year_exp', 'min_salary', 'max_salary', 'job_type', 'skill_set', 'job_description')->find($request->positionId);
    //         if (! empty($candidates)) {
    //             foreach ($candidates as $candidate) {
    //                 $token = base64_encode($candidate['id'] . '_' . $request->positionId . '_' . $mail_date);
    //                 $from_date = strtotime(date('Y-m-d', strtotime($mail_date)));
    //                 $expire_date = date('Y-m-d', strtotime(' 15 days', $from_date));

    //                 $details = [
    //                     'name' => $candidate['name'],
    //                     'email' => $candidate['email'],
    //                     //'email' => 'kapilkumarkol.whiteforce@gmail.com',
    //                     'position_name' => $position->position_name,
    //                     'exp_range' => $position->min_year_exp . ' To' . $position->max_year_exp . ' Years',
    //                     'salary_range' => $position->min_salary . ' To' . $position->max_salary,
    //                     'job_type' => $position->job_type,
    //                     'skillSet' => $position->skill_set,
    //                     'auth_email' => Auth::user()->email,
    //                     'auth_name' => Auth::user()->name,
    //                     'auth_number' => Auth::user()->contact,
    //                     'job_description' => $position->job_description,
    //                     'link' => url('prescreening') . '?token=' . $token,
    //                     'percentage' => $selected_candidates_percentage[$candidate['id']],
    //                     'expire_date' => $expire_date,
    //                 ];

    //                 $html = $this->get_related_mail_template($details);
    //                 if (isset($app_password)) {
    //                     $related_candidate_token = RelatedCandidateToken::where([
    //                         'candidate_id' => $candidate['id'],
    //                         'position_id' => $request->positionId,
    //                         'mail_send_by_id' => Auth::user()->id,
    //                     ])->first();

    //                     if (empty($related_candidate_token)) {
    //                         $related_candidate_token = new RelatedCandidateToken();
    //                     }
    //                     $related_candidate_token->token = $token;
    //                     $related_candidate_token->candidate_id = $candidate['id'];
    //                     $related_candidate_token->position_id = $request->positionId;
    //                     $related_candidate_token->mail_send_by_id = Auth::user()->id;
    //                     $related_candidate_token->expire_date = $expire_date;
    //                     $related_candidate_token->percentage = $selected_candidates_percentage[$candidate['id']];
    //                     $related_candidate_token->mail_status = 'pending';
    //                     $related_candidate_token->save();

    //                     $data = [
    //                         'candidate_email' => $candidate['email'],
    //                         'sender_email' => $app_password->email_address,
    //                         'app_password' => $app_password->app_password,
    //                         'account_type' => $app_password->account_type,
    //                         'subject' => 'Congrats!! You have been shortlisted for ' . $details['position_name'] . ' position!',
    //                         'html' => $html,
    //                         'token_id' => $related_candidate_token->id,
    //                     ];

    //                     NewSendMailJob::dispatch($data);
    //                 }
    //             }
    //         }

    //         return 1;
    //     } catch (\Exception $e) {
    //         return $e->getMessage();
    //     }
    // }


    public function get_related_mail_template($details)
    {
        try {
            $view = view('emails.related_candidate_mail', compact('details'));
            $html = $view->render(); // This will render the view to HTML

            return $html;
        } catch (\Exception $ex) {
            return $ex->getMessage();

            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    public function send_jd($pipeline_id)
    {
        try {
            $dispach_time = getDispatchTime();
            $logged_in_user_id = Auth::user()->id;
            $app_password = EmailAppPassword::where('user_id', $logged_in_user_id)->first();
            $data = Pipeline::find($pipeline_id);
            if (isset($app_password)) {
                $info = [
                    'name' => $data->candidate->name ?? '',
                    'candidate_email' => $data->candidate->email,
                    //'candidate_email' => 'kapilkumarkol.whiteforce@gmail.com',
                    'qa' => 'https://www.white-force.com/jobs/interview-question-answer/' . $data->position->id,
                    'position' => $data->position->position_name,
                    'companyname' => $data->position->clientname,
                    'job_description' => $data->position->job_description,
                    'min_exp' => $data->position->min_year_exp,
                    'max_exp' => $data->position->max_year_exp,
                    'job_type' => $data->position->job_type,
                    'min_salary' => $data->position->min_salary,
                    'max_salary' => $data->position->max_salary,
                    'sender_email' => Auth::user()->email,
                    'sender_name' => Auth::user()->name,
                    'sender_contact' => Auth::user()->contact,
                    'app_password' => $app_password->app_password,
                    'account_type' => $app_password->account_type,
                ];

                $html = $this->get_jdmail_template($info);
                // return $html;

                $data = [
                    'candidate_email' => $data->candidate->email,
                    // 'candidate_email' => 'kapilkumarkol.whiteforce@gmail.com',
                    'sender_email' => $app_password->email_address,
                    'app_password' => $app_password->app_password,
                    'account_type' => $app_password->account_type,
                    'subject' => 'Job Details',
                    'html' => $html,
                ];
                // return $data;
                NewSendMailJob::dispatch($data)->delay($dispach_time);
            }

            return 1;
        } catch (\Exception $ex) {
            // return $ex->getMessage();
            return 1;
        }
    }

    public function get_jdmail_template($info)
    {
        try {
            $contact = $info['sender_contact'];
            $job_description = strip_tags($info['job_description']);
            $view = view('new_send_jd', compact('info', 'contact', 'job_description'));
            $html = $view->render(); // This will render the view to HTML

            return $html;
        } catch (\Exception $ex) {
            return $ex->getMessage();

            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    public function scheduleInterview($interviewDetails)
    {
        // Initialize Google API Client
        $client = new GoogleClient();
        $client->setAuthConfig('path/to/client_secret.json'); // Path to your credentials JSON file
        $client->setAccessType('offline'); // Offline access for refresh token

        // Create Google Calendar Service
        $service = new GoogleCalendar($client);

        // Get calendar ID or set it manually
        $calendarId = 'primary'; // Primary calendar

        // Create Event
        $event = new \Google\Service\Calendar\Event([
            'summary' => 'Interview', // Event title
            'description' => 'Interview with ' . $interviewDetails['candidate_name'], // Event description
            'start' => [
                'dateTime' => $interviewDetails['start_time'], // Interview start time (format: 'Y-m-d\TH:i:sP')
            ],
            'end' => [
                'dateTime' => $interviewDetails['end_time'], // Interview end time (format: 'Y-m-d\TH:i:sP')
            ],
        ]);

        // Insert event into calendar
        $event = $service->events->insert($calendarId, $event);

        // Return the event data or ID for further use
        return $event->getId();
    }



        public function sendRelatedCandidateWwhatsAppSms(Request $request)
    {
        @set_time_limit(180);

        $request->validate([
            'positionId' => 'required',
            'selectedCandidate' => 'required|string',
        ]);

        $selected_candidates_percentage = [];
        $candidates = $this->resolveSelectedCandidates($request->selectedCandidate, $selected_candidates_percentage);

        if ($candidates->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'No matching candidates found'], 404);
        }

        $position = Position::select('id', 'position_name', 'contact_person_name', 'person_contact')
            ->find($request->positionId);

        if (!$position) {
            return response()->json(['status' => 'error', 'message' => 'Position not found'], 404);
        }

        $dailyLimit = 50;
        $senderId = auth()->check() ? auth()->id() : null;
        $today = now()->toDateString();
        $whatsapp_date = date('Y-m-d H:i:s');

        $tracker = SenderDailyMessageLimit::firstOrCreate(['sender_id' => $senderId, 'send_date' => $today], ['count' => 0]);

        $results = [];
        $sent = 0;
        $failed = 0;
        $skipped = 0;

        $version = 'v25.0';
        $phoneId = '1074482565758550';
        $token = 'EAAMBTEQ7FrwBRpKZC4t91hmhTHUACCZBZCkkcuI6fDxZCVUj3opouvMgjCQy8Dhfq92PfnHWtQpAq6lJ0ePOH41eBUfKU0ZBS4FwaLuHnK2SP2zifdauVHWVZCHm7JdZAfwiCGupH7WRko6cQ7wSayi7pZC4lWVDZCzf7LryO2c8Ogz31IqtEmH1ZBdkR7FC0g';

        $queueForSend = [];

        foreach ($candidates as $candidate) {
            if ($tracker->count + count($queueForSend) >= $dailyLimit) {
                $skipped++;
                $results[] = [
                    'candidate_id' => $candidate->id,
                    'status' => 'skipped',
                    'message' => "Daily sending limit reached ({$dailyLimit} per day)",
                ];
                continue;
            }

            $rawDigits = preg_replace('/[^0-9]/', '', $candidate->mobile ?? '');
            if (empty($rawDigits) || strlen($rawDigits) < 10) {
                $failed++;
                $results[] = [
                    'candidate_id' => $candidate->id,
                    'status' => 'error',
                    'message' => 'Candidate mobile number not found or invalid',
                ];
                continue;
            }

            $candToken = base64_encode($candidate->id . '_' . $request->positionId . '_' . $whatsapp_date);
            $from_date = strtotime(date('Y-m-d', strtotime($whatsapp_date)));
            $expire_date = date('Y-m-d', strtotime(' 15 days', $from_date));
            $candTokenId = str_starts_with((string)$candidate->id, 'imp_') ? (int)str_replace('imp_', '', $candidate->id) : (int)$candidate->id;

            // Create/Update RelatedCandidateToken record
            $related_candidate_token = RelatedCandidateToken::where([
                'candidate_id' => $candTokenId,
                'position_id' => $request->positionId,
                'mail_send_by_id' => Auth::user()->id,
            ])->first();

            if (empty($related_candidate_token)) {
                $related_candidate_token = new RelatedCandidateToken();
            }
            $related_candidate_token->token = $candToken;
            $related_candidate_token->candidate_id = $candTokenId;
            $related_candidate_token->position_id = $request->positionId;
            $related_candidate_token->mail_send_by_id = Auth::user()->id;
            $related_candidate_token->expire_date = $expire_date;
            $related_candidate_token->percentage = $selected_candidates_percentage[$candidate->id] ?? 0;
            $related_candidate_token->is_send_whatsaap = 1;
            $related_candidate_token->save();

            $whatsappNumber = '91' . (strlen($rawDigits) >= 10 ? substr($rawDigits, -10) : $rawDigits);
            $linkUrl = !empty($candToken) ? ('https://white-force.com/plus/prescreening-new?token=' . $candToken) : 'https://white-force.com/plus';

            $payload = [
                'messaging_product' => 'whatsapp',
                'to' => $whatsappNumber,
                'type' => 'template',
                'template' => [
                    'name' => 'related_candidate_1',
                    'language' => ['code' => 'en'],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => [
                                [
                                    'type' => 'text',
                                    'parameter_name' => 'name',
                                    'text' => trim($candidate->name ?? '') ?: 'Candidate',
                                ],
                                [
                                    'type' => 'text',
                                    'parameter_name' => 'job_title',
                                    'text' => trim($position->position_name ?? '') ?: 'Not Available',
                                ],
                                [
                                    'type' => 'text',
                                    'parameter_name' => 'phone',
                                    'text' => trim($position->person_contact ?? '') ?: 'Not Available',
                                ],
                                [
                                    'type' => 'text',
                                    'parameter_name' => 'link',
                                    'text' => $linkUrl,
                                ],
                            ],
                        ],
                    ],
                ],
            ];

            $queueForSend[] = [
                'candidate' => $candidate,
                'payload' => $payload,
                'whatsappNumber' => $whatsappNumber,
                'token' => $candToken,
            ];
        }

        // Process WhatsApp sends in concurrent batches of 10 requests using Http::pool
        if (!empty($queueForSend)) {
            $chunks = array_chunk($queueForSend, 10);
            foreach ($chunks as $chunk) {
                $responses = \Illuminate\Support\Facades\Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($chunk, $token, $version, $phoneId) {
                    $requests = [];
                    foreach ($chunk as $idx => $item) {
                        $requests[$idx] = $pool->withToken($token)
                            ->timeout(15)
                            ->post("https://graph.facebook.com/{$version}/{$phoneId}/messages", $item['payload']);
                    }
                    return $requests;
                });

                foreach ($chunk as $idx => $item) {
                    $res = $responses[$idx] ?? null;
                    $isSuccess = ($res instanceof \Illuminate\Http\Client\Response && $res->successful());
                    $responseData = ($res instanceof \Illuminate\Http\Client\Response) ? $res->json() : ['error' => 'No response'];
                    $responseJson = json_encode($responseData);

                    if ($isSuccess) {
                        $sent++;
                        $tracker->increment('count');
                        $msgId = $responseData['messages'][0]['id'] ?? '';
                        if ($msgId && function_exists('trackWhatsappMessage')) {
                            trackWhatsappMessage([
                                'phone_number_id' => $phoneId,
                                'recipient_number' => preg_replace('/[^0-9]/', '', $item['whatsappNumber']),
                                'message_id' => $msgId,
                                'template_name' => 'related_candidate_1',
                                'source_user_id' => (string)($senderId ?? ''),
                                'source_user_name' => auth()->check() ? auth()->user()->name : '',
                                'source_reference_id' => (string)($item['candidate']->id ?? ''),
                                'template_language' => 'en',
                                'template_params' => [
                                    'name' => $item['candidate']->name ?? '',
                                    'job_title' => $position->position_name ?? '',
                                    'phone' => $position->person_contact ?? '',
                                    'link' => 'https://white-force.com/plus/prescreening-new?token=' . $item['token'],
                                ],
                                'meta_response' => $responseData
                            ]);
                        }
                    } else {
                        $failed++;
                    }

                    // Save to RelatedCandidateWatiReport
                    $report = \App\Models\RelatedCandidateWatiReport::firstOrNew([
                        'candidate_id' => $item['candidate']->id,
                        'position_id' => $request->positionId,
                    ]);
                    $report->sender_id = $senderId;
                    $report->is_send_whatsaap = $isSuccess ? 1 : 0;
                    $report->wati_sms_response = $responseJson;
                    $report->save();

                    $results[] = [
                        'candidate_id' => $item['candidate']->id,
                        'status' => $isSuccess ? 'success' : 'error',
                        'message' => $isSuccess ? 'Message sent' : ($responseData['error']['message'] ?? 'Failed to send WhatsApp message'),
                    ];
                }
            }
        }

        $limitReached = $skipped > 0;
        if ($limitReached && $sent === 0 && $failed === 0) {
            $msg = "Daily sending limit reached ({$dailyLimit}/day). Try again tomorrow.";
        } elseif ($sent > 0 && $failed === 0 && $skipped === 0) {
            $msg = "{$sent} WhatsApp message(s) sent successfully.";
        } else {
            $parts = ["{$sent} sent"];
            if ($failed > 0) {
                $parts[] = "{$failed} failed";
            }
            if ($skipped > 0) {
                $parts[] = "{$skipped} skipped (limit {$dailyLimit}/day)";
            }
            $msg = implode(', ', $parts) . '.';
        }

        return response()->json([
            'status' => ($sent > 0 || ($failed === 0 && $skipped === 0)) ? 'success' : 'error',
            'message' => $msg,
            'limit_reached' => $limitReached,
            'sent_count' => $sent,
            'failed_count' => $failed,
            'skipped_count' => $skipped,
            'results' => $results,
        ]);
    }

    public function testAppPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'type' => 'required|in:gmail,zoho',
        ]);

        $email = $request->email;
        $password = $request->password;
        $type = $request->type;

        $host = ($type === 'zoho') ? 'smtp.zoho.in' : 'smtp.gmail.com';

        try {
            app('config')->set('mail.mailers.smtp', [
                'transport' => 'smtp',
                'host' => $host,
                'port' => 587,
                'encryption' => 'tls',
                'username' => $email,
                'password' => $password,
            ]);

            \Illuminate\Support\Facades\Mail::purge('smtp');

            $transport = \Illuminate\Support\Facades\Mail::mailer('smtp')->getSymfonyTransport();
            $transport->start();
            $transport->stop();

            return response()->json([
                'success' => true,
                'message' => 'Connection successful! App password is valid.',
            ]);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Connection failed: ' . $ex->getMessage(),
            ]);
        }
    }

    /**
     * Parse selectedCandidate parameter (handles numeric & imp_ IDs) and fetch candidate collection.
     */
    private function resolveSelectedCandidates($selectedCandidateInput, &$selected_candidates_percentage)
    {
        $selected_candidates_data = !empty($selectedCandidateInput) ? array_unique(explode(',', $selectedCandidateInput)) : [];
        $selected_candidates_percentage = [];
        $selected_candidates = [];

        foreach ($selected_candidates_data as $candidate) {
            $data_array = explode('__', $candidate);
            $candId = trim($data_array[0] ?? '');
            $perc = trim($data_array[1] ?? '0');
            if ($candId !== '') {
                $selected_candidates_percentage[$candId] = $perc;
                // Also map plain numeric ID if prefixed with imp_
                if (str_starts_with($candId, 'imp_')) {
                    $cleanNum = (int) str_replace('imp_', '', $candId);
                    $selected_candidates_percentage[$cleanNum] = $perc;
                }
                $selected_candidates[] = $candId;
            }
        }

        $numericIds = [];
        $importIds = [];
        foreach ($selected_candidates as $sId) {
            if (str_starts_with((string)$sId, 'imp_')) {
                $importIds[] = (int) str_replace('imp_', '', $sId);
            } elseif (is_numeric($sId)) {
                $numericIds[] = (int) $sId;
            } else {
                $cleanDigits = (int) preg_replace('/[^0-9]/', '', $sId);
                if ($cleanDigits > 0) {
                    $importIds[] = $cleanDigits;
                    $numericIds[] = $cleanDigits;
                }
            }
        }

        $candidates = collect([]);

        // 1. Normal Candidates Table
        if (! empty($numericIds)) {
            $candItems = Candidate::select('id', 'name', 'mobile', 'email')->whereIn('id', $numericIds)->get();
            $candidates = $candidates->merge($candItems);
        }

        // 2. Imported Candidates (new_import_candidates table if exists)
        if (! empty($importIds)) {
            if (\Illuminate\Support\Facades\Schema::hasTable('new_import_candidates')) {
                $impItems = \App\Models\NewImportCandidate::select('id', 'name', 'mobile', 'email')->whereIn('id', $importIds)->get();
                foreach ($impItems as $imp) {
                    $c = new Candidate();
                    $c->id = 'imp_' . $imp->id;
                    $c->name = $imp->name ?? 'Candidate';
                    $c->mobile = $imp->mobile ?? '';
                    $c->email = $imp->email ?? '';
                    $candidates->push($c);
                }
            }

            // Fallback 1: Check candidates table by numeric ID
            $foundImpNumericIds = $candidates->pluck('id')
                ->filter(fn($id) => str_starts_with((string)$id, 'imp_'))
                ->map(fn($id) => (int)str_replace('imp_', '', $id))
                ->toArray();
            $missingImpIds = array_diff($importIds, $foundImpNumericIds);

            if (! empty($missingImpIds)) {
                $fallbackCandItems = Candidate::select('id', 'name', 'mobile', 'email')->whereIn('id', $missingImpIds)->get();
                foreach ($fallbackCandItems as $fc) {
                    $c = new Candidate();
                    $c->id = 'imp_' . $fc->id;
                    $c->name = $fc->name ?? 'Candidate';
                    $c->mobile = $fc->mobile ?? '';
                    $c->email = $fc->email ?? '';
                    $candidates->push($c);
                }
            }

            // Fallback 2: Check calling_sheets table
            $foundImpNumericIds = $candidates->pluck('id')
                ->filter(fn($id) => str_starts_with((string)$id, 'imp_'))
                ->map(fn($id) => (int)str_replace('imp_', '', $id))
                ->toArray();
            $missingImpIds = array_diff($importIds, $foundImpNumericIds);

            if (! empty($missingImpIds) && \Illuminate\Support\Facades\Schema::hasTable('calling_sheets')) {
                $sheetItems = \Illuminate\Support\Facades\DB::table('calling_sheets')
                    ->select('id', 'candidate_name as name', 'mobile')
                    ->whereIn('id', $missingImpIds)
                    ->get();
                foreach ($sheetItems as $cs) {
                    $c = new Candidate();
                    $c->id = 'imp_' . $cs->id;
                    $c->name = $cs->name ?? 'Candidate';
                    $c->mobile = $cs->mobile ?? '';
                    $c->email = '';
                    $candidates->push($c);
                }
            }
        }

        // 3. Absolute Safeguard: If selected_candidates were passed but candidates collection is still missing any candidate, construct candidate objects for remaining IDs
        $existingIds = $candidates->pluck('id')->map(fn($id) => (string)$id)->toArray();
        foreach ($selected_candidates as $sId) {
            $sIdStr = (string)$sId;
            if (!in_array($sIdStr, $existingIds)) {
                $c = new Candidate();
                $c->id = $sId;
                $c->name = 'Candidate';
                $c->mobile = '';
                $c->email = '';
                $candidates->push($c);
            }
        }

        return $candidates;
    }
}
