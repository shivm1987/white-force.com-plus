<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmailValidator
{
    private const VALIDATE_URL = 'https://astro-buddy.in/django/api/batch-validate-stream/';
    private const BATCH        = 25;
    private const RETRY_BATCH  = 10;

    public static function check(array $emails): array
    {
        $emails = array_values(array_unique(array_filter(
            array_map(fn($e) => strtolower(trim((string) $e)), $emails)
        )));
        $total = count($emails);

        $valid = [];
        $checked = [];

        // pehle bounce ho chuki emails API tak bhi mat bhejo, seedha invalid mark karo
        $suppressed = [];
        foreach (array_chunk($emails, 1000) as $part) {
            foreach (DB::table('email_suppressions')->whereIn('email', $part)->pluck('email') as $s) {
                $suppressed[$s] = true;
            }
        }
        foreach ($suppressed as $s => $_) {
            $checked[$s] = true;
        }
        $emails = array_values(array_diff($emails, array_keys($suppressed)));

        // Pass 1
        $results = self::fetch($emails, self::BATCH, 300);

        // Pass 2: jo valid nahi aaye unhe dobara check karo
        $retry = array_keys(array_filter($results, fn($r) => ($r['valid'] ?? false) !== true));
        if ($retry) {
            foreach ($retry as $e) {
                unset($results[$e]);
            }
            sleep(2);
            foreach (self::fetch($retry, self::RETRY_BATCH, 800) as $e => $r) {
                $results[$e] = $r;
            }
        }

        $rejectedStatus = [];
        $definiteInvalid = 0;
        $riskyAccepted = 0;
        foreach ($results as $e => $r) {
            if (($r['valid'] ?? false) === true) {
                $checked[$e] = true;
                $valid[$e] = true;
                continue;
            }

            $s = strtolower((string) ($r['status'] ?? 'unknown'));

            // risky par achha score, mx theek, disposable/role nahi: accept (Google throttle ki wajah se risky aata hai)
            if (
                $s === 'risky'
                && (int) ($r['score'] ?? 0) >= 80
                && ($r['mx'] ?? false) === true
                && ($r['disposable'] ?? false) === false
                && ($r['role_account'] ?? false) === false
            ) {
                $checked[$e] = true;
                $valid[$e] = true;
                $riskyAccepted++;
                continue;
            }

            $rejectedStatus[$s] = ($rejectedStatus[$s] ?? 0) + 1;

            // Sirf pakke galat emails 'checked' me jaate hain (invalid mark honge).
            // risky/unknown/temporary_failure checked me nahi aate, to skip hote hain aur kal dobara try honge.
            if (in_array($s, ['invalid', 'undeliverable'], true)) {
                $checked[$e] = true;
                $definiteInvalid++;
            }
        }

        Log::info('EmailValidator summary', [
            'total'           => $total,
            'suppressed'      => count($suppressed),
            'sent_to_api'     => count($emails),
            'valid'           => count($valid),
            'api_not_valid'   => array_sum($rejectedStatus),
            'definite_invalid' => $definiteInvalid,
            'risky_accepted'  => $riskyAccepted,
            'will_retry_later' => array_sum($rejectedStatus) - $definiteInvalid,
            'rejected_status' => $rejectedStatus,
            'no_response'     => count($emails) - count($results),
            'retried'         => count($retry),
        ]);

        return ['valid' => $valid, 'checked' => $checked];
    }

    /** email => result array (sirf jinka API ne jawab diya) */
    private static function fetch(array $emails, int $size, int $pauseMs): array
    {
        $out = [];

        foreach (array_chunk($emails, $size) as $chunk) {
            try {
                $response = Http::timeout(120)->asJson()->post(self::VALIDATE_URL, ['emails' => $chunk]);

                if (!$response->successful()) {
                    Log::warning('Email validation API failed', [
                        'status' => $response->status(),
                        'body'   => mb_substr($response->body(), 0, 300),
                    ]);
                } else {
                    foreach (preg_split('/\r\n|\r|\n/', $response->body()) as $line) {
                        $line = trim(preg_replace('/^data:\s*/', '', trim($line)));
                        if ($line === '') continue;

                        $row = json_decode($line, true);
                        if (!is_array($row) || ($row['type'] ?? '') !== 'result') continue;

                        $r = $row['result'] ?? [];
                        if (!empty($r['email'])) {
                            $out[strtolower(trim($r['email']))] = $r;
                        }
                    }
                }
            } catch (\Throwable $e) {
                Log::error('Email validation API error: ' . $e->getMessage());
            }

            usleep($pauseMs * 1000);
        }

        return $out;
    }

    /** Mail bounce/fail ho to isse call karo, ye email dobara kabhi queue nahi hogi */
    public static function suppress(string $email, ?string $reason = null): void
    {
        $email = strtolower(trim($email));
        if ($email === '') {
            return;
        }

        DB::table('email_suppressions')->updateOrInsert(
            ['email' => $email],
            ['reason' => $reason ? mb_substr($reason, 0, 255) : null, 'updated_at' => now(), 'created_at' => now()]
        );
    }

    public static function validEmails(array $emails): array
    {
        return self::check($emails)['valid'];
    }
}
