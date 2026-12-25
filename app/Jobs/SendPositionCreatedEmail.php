<?php

namespace App\Jobs;

use App\Mail\PositionCreatedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendPositionCreatedEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = 60;

    private int $logId;
    private ?int $accountId;
    private string $email;
    private array $mailData;

    public function __construct(int $logId, ?int $accountId, string $email, array $mailData)
    {
        $this->logId = $logId;
        $this->accountId = $accountId;
        $this->email = $email;
        $this->mailData = $mailData;
    }

    public function handle(): void
    {
        $account = $this->accountId
            ? DB::table('email_app_password')
            ->where('id', $this->accountId)
            ->where('is_verified', 1)
            ->first()
            : null;

        if ($account) {
            $this->sendFromAccount($account);
        } else {
            Mail::to($this->email)->send(new PositionCreatedMail($this->mailData));
        }

        DB::table('email_send_logs')
            ->where('id', $this->logId)
            ->update([
                'status'     => 'sent',
                'error'      => null,
                'updated_at' => now(),
            ]);
    }

    public function failed(\Throwable $e): void
    {
        DB::table('email_send_logs')
            ->where('id', $this->logId)
            ->update([
                'status'     => 'failed',
                'error'      => Str::limit($e->getMessage(), 1000),
                'updated_at' => now(),
            ]);
    }

    private function sendFromAccount(object $account): void
    {
        $hosts = [
            'gmail' => 'smtp.gmail.com',
            'zoho'  => 'smtp.zoho.in',
        ];

        $accountType = strtolower(trim($account->account_type));

        if (!isset($hosts[$accountType])) {
            throw new \RuntimeException('Unsupported email account type: ' . $account->account_type);
        }

        $mailerName = 'position_sender';

        Config::set("mail.mailers.$mailerName", [
            'transport'  => 'smtp',
            'host'       => $hosts[$accountType],
            'port'       => 587,
            'encryption' => 'tls',
            'username'   => $account->email_address,
            'password'   => $account->app_password,
            'timeout'    => 30,
        ]);

        Mail::purge($mailerName);

        Mail::mailer($mailerName)
            ->to($this->email)
            ->send(new PositionCreatedMail($this->mailData, $account->email_address));
    }
}
