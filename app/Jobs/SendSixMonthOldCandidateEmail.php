<?php

namespace App\Jobs;

use App\Models\Candidate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendSixMonthOldCandidateEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $candidateId;
    public $reportId;

    public $tries = 1;
    public $timeout = 120;

    public function __construct($candidateId, $reportId)
    {
        $this->candidateId = $candidateId;
        $this->reportId = $reportId;
    }
    public static function enc($id)
    {
        $key = substr(hash('sha256', config('services.shine_link.key')), 0, 16);
        $iv  = substr(md5(config('services.shine_link.key')), 0, 16);
        $raw = openssl_encrypt((string) $id, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    public function handle()
    {
        $candidate = Candidate::find($this->candidateId);

        if (!$candidate || empty($candidate->email)) {
            throw new \Exception('Candidate or email not found.');
        }

        $candidateId = self::enc($candidate->id);

        DB::table('bulk_send_report')->where('id', $this->reportId)
            ->update([
                'status' => 'processing',
                'error' => null,
                'updated_at' => now(),
            ]);

        $profileUpdateLink = url('https://white-force.com/plus/fill-data/' . $candidateId);
        $appDownloadLink = 'https://play.google.com/store/apps/details?id=com.whiteforce.hiringapp&hl=en_IN';

        $profilePct = isset($candidate->edited_data_percentage) && is_numeric($candidate->edited_data_percentage)
            ? (int) $candidate->edited_data_percentage
            : null;

        $profilePct = is_numeric($candidate->edited_data_percentage ?? null)
            ? (int) $candidate->edited_data_percentage
            : null;

        $subject = ($profilePct !== null && $profilePct < 100)
            ? "Your White Force profile is {$profilePct}% complete - unlock more job opportunities"
            : 'New Career Opportunities';

        try {
            Mail::send('emails.candidate-new-opportunity', [
                'candidateName'     => $candidate->name ?: 'Candidate',
                'profileUpdateLink' => $profileUpdateLink,
                'appDownloadLink'   => $appDownloadLink,
                'profilePct'        => $profilePct,
                'plainPassword'     => null,   // purane candidates: login block nahi dikhega
                'loginEmail'        => null,
                'loginMobile'       => null,
            ], function ($message) use ($candidate, $subject) {
                $message->to($candidate->email)->subject($subject);
            });
            
        } catch (\Throwable $e) {
            if (\App\Services\EmailVerifier::isRecipientError($e->getMessage())) {
                // email hi bad hai: suppress + 'invalid' (command isko dobara pick nahi karegi)
                \App\Services\EmailVerifier::suppress($candidate->email, $e->getMessage());
                DB::table('bulk_send_report')->where('id', $this->reportId)->update([
                    'status'     => 'invalid',
                    'error'      => mb_substr($e->getMessage(), 0, 1000),
                    'updated_at' => now(),
                ]);
                return;
            }
            throw $e; // baaki errors: failed() chalega, email suppress nahi hogi
        }

        sleep(random_int(2, 4)); // ~15-20 mails/min

        // Update report after successful email sending
        DB::table('bulk_send_report')
            ->where('id', $this->reportId)
            ->update([
                'status' => 'sent',
                'subject' => $subject,
                'sent_at' => now(),
                'error' => null,
                'updated_at' => now(),
            ]);
    }

    public function failed(Throwable $exception)
    {
        DB::table('bulk_send_report')
            ->where('id', $this->reportId)
            ->update([
                'status' => 'failed',
                'error' => substr($exception->getMessage(), 0, 60000),
                'updated_at' => now(),
            ]);

        Log::error('Six Month Candidate Email Failed', [
            'candidate_id' => $this->candidateId,
            'report_id' => $this->reportId,
            'error' => $exception->getMessage(),
        ]);
    }
}
