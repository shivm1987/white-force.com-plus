<?php

namespace App\Services;

use App\Jobs\SendPositionCreatedEmail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


class PositionNotifier
{
    private const EMAIL_TAG = 'partner_position';
    private const VALIDATE_URL = 'https://astro-buddy.in/django/api/batch-validate-stream/';

    public static function send(int $positionId): void
    {
        try {
            $position = DB::table('positions')->where('id', $positionId)->first();

            if (!$position) {
                return;
            }

            $account = DB::table('email_app_password')->where('user_id', auth()->id())->where('is_verified', 1)->orderByDesc('id')->first(['id', 'email_address']);

            $mailData = [
                'title'    => $position->position_name ?? '',
                'skills'   => $position->skill_set ?? '',
                'industry' => $position->industry ?? '',
                'locations' => $position->locations ?? $position->city,
                'url'      => 'https://www.white-force.com/plus',
            ];

            $positionFor = $position->position_for ?? '';

            if ($positionFor === 'both') {
                $categories = ['franchise-onrole', 'partner'];
            } elseif ($positionFor === 'franchise') {
                $categories = ['franchise-onrole'];
            } else {
                $categories = ['partner'];
            }

            $user = DB::table('users')->where('id', 1036); //whereIn('software_category', $categories)->Orwhere('id', 380);

            $user->select('id', 'email')
                ->chunkById(200, function ($users) use ($positionId, $mailData, $account) {
                    $now = now();
                    $rows = $users->map(fn($user) => [
                        'position_id' => $positionId,
                        'user_id'     => $user->id,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ])->all();

                    DB::table('position_notifications')->insertOrIgnore($rows);
                    $validEmails = self::getValidEmails($users->pluck('email')->all());

                    foreach ($users as $user) {
                        $email = strtolower(trim((string) $user->email));
                        if (!isset($validEmails[$email])) {
                            Log::info('Skipped invalid email (position notify)', ['user_id' => $user->id, 'email' => $email]);
                            continue;
                        }
                        self::queueEmail($positionId, $email, $mailData, $account);
                    }
                });
        } catch (\Throwable $e) {
            Log::error('Position notification failed: ' . $e->getMessage());
        }
    }

    private static function getValidEmails(array $emails): array
    {
        $emails = array_values(array_unique(array_filter(
            array_map(fn($e) => strtolower(trim((string) $e)), $emails)
        )));

        $valid = [];

        foreach (array_chunk($emails, 100) as $chunk) {
            try {
                $response = Http::timeout(180)
                    ->asJson()
                    ->post(self::VALIDATE_URL, ['emails' => $chunk]);

                if (!$response->successful()) {
                    Log::warning('Email validation API failed', [
                        'status' => $response->status(),
                        'body'   => mb_substr($response->body(), 0, 500),
                    ]);
                    continue;
                }

                // Response NDJSON stream hai: har line ek JSON object
                foreach (preg_split('/\r\n|\r|\n/', $response->body()) as $line) {
                    $line = trim(preg_replace('/^data:\s*/', '', trim($line)));
                    if ($line === '') continue;

                    $row = json_decode($line, true);
                    if (!is_array($row) || ($row['type'] ?? '') !== 'result') continue;

                    $result = $row['result'] ?? [];
                    if (($result['valid'] ?? false) === true && !empty($result['email'])) {
                        $valid[strtolower(trim($result['email']))] = true;
                    }
                }
            } catch (\Throwable $e) {
                Log::error('Email validation API error: ' . $e->getMessage());
            }
        }

        return $valid;
    }

    private static function queueEmail(int $positionId, string $email, array $mailData, ?object $account): void
    {
        $isValid = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
        $logId = DB::table('email_send_logs')->insertGetId([
            'user_id'    => 0,
            'from_email' => $account->email_address ?? config('mail.from.address'),
            'to_email'   => $email,
            'subject'    => Str::limit('New Position Created: ' . $mailData['title'], 250, ''),
            'status'     => $isValid ? 'queued' : 'failed',
            'context'    => 'position_created',
            'ref_id'     => $positionId,
            'error'      => $isValid ? null : 'Invalid email address',
            'tag'        => self::EMAIL_TAG,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!$isValid) {
            return;
        }

        try {
            SendPositionCreatedEmail::dispatch($logId, $account->id ?? null, $email, $mailData)->onQueue('position-emails');
        } catch (\Throwable $e) {
            DB::table('email_send_logs')->where('id', $logId)
                ->update([
                    'status'     => 'failed',
                    'error'      => Str::limit($e->getMessage(), 1000),
                    'updated_at' => now(),
                ]);
        }
    }
}
