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
use App\Models\CandidateLoginUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Throwable;

class SendIncompleteProfileEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 1;
    public $timeout = 120;

    public function __construct(
        public int $userLoginId,
        public int $reportId,
        public string $profileState,
        public int $profilePct
    ) {}

    private function dec($enc)
    {
        $key = substr(hash('sha256', config('services.shine_link.key')), 0, 16);
        $iv  = substr(md5(config('services.shine_link.key')), 0, 16);

        $b = strtr($enc, '-_', '+/');
        $b .= str_repeat('=', (4 - strlen($b) % 4) % 4);

        $id = openssl_decrypt(base64_decode($b, true) ?: '', 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);

        if ($id === false || !ctype_digit($id)) {
            abort(404);
        }
        return $id;
    }

    public static function enc($id)
    {
        $key = substr(hash('sha256', config('services.shine_link.key')), 0, 16);
        $iv  = substr(md5(config('services.shine_link.key')), 0, 16);
        $raw = openssl_encrypt((string) $id, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    public function handle(): void
    {
        $report = DB::table('bulk_send_report')->where('id', $this->reportId)->first();
        if (!$report || $report->status === 'sent') {
            return;
        }

        DB::table('bulk_send_report')->where('id', $this->reportId)
            ->update(['status' => 'processing', 'updated_at' => now()]);

        $user = DB::table('user_login')
            ->select('id', 'name', 'email', 'contact', 'image')
            ->where('id', $this->userLoginId)
            ->first();

        if (!$user || empty($user->email)) {
            $this->markFailed('User or email not found');
            return;
        }

        $mobile = $this->cleanMobile($user->contact);
        $email  = strtolower(trim((string) $user->email));

        // candidates + candidate_login_user: unique entry, duplicate nahi
        $candidateId = DB::transaction(function () use ($user, $mobile, $email) {

            // 1) candidates: mobile ya email se pehle se ho to wahi use karo
            $candidate = Candidate::query()
                ->where(function ($q) use ($mobile, $email) {
                    if ($mobile) {
                        $q->orWhere('mobile', $mobile);
                    }
                    $q->orWhereRaw('LOWER(email) = ?', [$email]);
                })
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (!$candidate) {
                $candidate = new Candidate();
                $candidate->name   = $user->name;
                $candidate->mobile = $mobile;
                $candidate->email  = $email;
                $candidate->save();
            } elseif (empty($candidate->name) && !empty($user->name)) {
                $candidate->name = $user->name;
                $candidate->save();
            }

            $loginUser = CandidateLoginUser::where(function ($q) use ($candidate, $email) {
                $q->where('candidate_id', $candidate->id)->orWhere('email', $email);
            })
                ->orderByRaw('candidate_id = ? DESC', [$candidate->id])
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if ($loginUser) {
                $fill = [];
                if (empty($loginUser->name) && !empty($user->name)) {
                    $fill['name'] = $user->name;
                }
                if (empty($loginUser->profile_image) && !empty($user->image)) {
                    $fill['profile_image'] = $user->image;
                }
                if ($fill) {
                    $loginUser->forceFill($fill)->save();
                }
                \Log::info('IncompleteProfile: login user already exists', [
                    'login_user_id' => $loginUser->id,
                    'candidate_id'  => $candidate->id,
                    'email'         => $email,
                ]);
            } else {
                $new = new CandidateLoginUser();
                $new->forceFill([
                    'candidate_id'  => $candidate->id,
                    'name'          => $user->name,
                    'email'         => $email,
                    'mobile'        => $mobile,
                    'slug'          => 'self',
                    'profile_image' => $user->image ?? null,
                    'password'      => Hash::make(Str::random(10)),
                ])->save();
                \Log::info('IncompleteProfile: login user created', [
                    'login_user_id' => $new->id,
                    'candidate_id'  => $candidate->id,
                    'email'         => $email,
                ]);
            }

            return $candidate->id;
        });

        DB::table('bulk_send_report')->where('id', $this->reportId)->update(['source_reference_id' => $candidateId, 'updated_at' => now()]);

        $profileUpdateLink = 'http://white-force.com/plus/fill-data/' . enc($candidateId);
        $appLink = 'https://play.google.com/store/apps/details?id=com.whiteforce.hiringapp&hl=en_IN&pli=1';

        try {
            Mail::send('emails.candidate-new-opportunity', [
                'candidateName'     => $user->name,
                'profileUpdateLink' => $profileUpdateLink,
                'appDownloadLink'   => $appLink,
                'profile_state'     => $this->profileState,
                'profile_pct'       => $this->profilePct,
            ], function ($message) use ($user, $report) {
                $message->to($user->email, $user->name)->subject($report->subject);
            });
        } catch (Throwable $e) {
            if (\App\Services\EmailVerifier::isRecipientError($e->getMessage())) {
                \App\Services\EmailVerifier::suppress($user->email, $e->getMessage());
                DB::table('bulk_send_report')->where('id', $this->reportId)->update([
                    'status'     => 'invalid',
                    'error'      => mb_substr($e->getMessage(), 0, 1000),
                    'updated_at' => now(),
                ]);
                return;
            }
            throw $e;
        }

        sleep(random_int(2, 4)); // ~15-20 mails/min

        DB::table('bulk_send_report')->where('id', $this->reportId)->update([
            'status'     => 'sent',
            'sent_at'    => now(),
            'error'      => null,
            'updated_at' => now(),
        ]);
    }

    private function cleanMobile($phone)
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        return strlen($digits) >= 10 ? substr($digits, -10) : null;
    }

    public function failed(Throwable $e): void
    {
        $this->markFailed($e->getMessage());
    }

    private function markFailed(string $error): void
    {
        DB::table('bulk_send_report')->where('id', $this->reportId)->update([
            'status'     => 'failed',
            'error'      => mb_substr($error, 0, 1000),
            'updated_at' => now(),
        ]);
    }
}
