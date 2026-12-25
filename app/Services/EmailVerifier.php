<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class EmailVerifier
{
    protected static array $disposable = [
        'mailinator.com',
        'tempmail.com',
        '10minutemail.com',
        'guerrillamail.com',
        'yopmail.com',
        'trashmail.com',
        'sharklasers.com',
        'throwawaymail.com',
    ];

    protected static array $typoDomains = [
        'gmial.com',
        'gmai.com',
        'gamil.com',
        'gmail.con',
        'gmail.co',
        'gmail.cm',
        'yaho.com',
        'yahoo.con',
        'yahoo.co',
        'hotmial.com',
        'hotmail.con',
        'outlok.com',
    ];

    protected static array $roleLocalParts = [
        'noreply',
        'no-reply',
        'donotreply',
        'postmaster',
        'abuse',
        'webmaster',
        'mailer-daemon',
    ];

    /**
     * Same shape as EmailValidator::check():
     * ['valid' => [email => true], 'checked' => [email => true]]
     */
    public static function check(array $emails): array
    {
        $emails = array_values(array_unique(array_filter(array_map(
            fn($e) => strtolower(trim((string) $e)),
            $emails
        ))));

        $suppressed = [];
        foreach (array_chunk($emails, 1000) as $part) {
            foreach (DB::table('email_suppressions')->whereIn('email', $part)->pluck('email') as $s) {
                $suppressed[$s] = true;
            }
        }

        $valid = [];
        $checked = [];

        foreach ($emails as $email) {
            $checked[$email] = true;

            if (isset($suppressed[$email])) {
                continue;
            }

            [$ok] = self::verify($email);
            if ($ok) {
                $valid[$email] = true;
            }
        }

        return ['valid' => $valid, 'checked' => $checked];
    }

    /** Single email: returns [bool $valid, string $reason] */
    public static function verify(string $email): array
    {
        $email = strtolower(trim($email));

        if ($email === '' || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [false, 'bad_syntax'];
        }

        [$local, $domain] = explode('@', $email, 2);

        if (strlen($local) > 64 || str_contains($local, '..') || !preg_match('/^[a-z0-9._%+\-]+$/', $local)) {
            return [false, 'bad_local_part'];
        }
        if (in_array($local, self::$roleLocalParts, true)) {
            return [false, 'role_address'];
        }
        if (in_array($domain, self::$typoDomains, true)) {
            return [false, 'typo_domain'];
        }
        if (in_array($domain, self::$disposable, true)) {
            return [false, 'disposable_domain'];
        }
        if (!self::domainHasMail($domain)) {
            return [false, 'no_mx_record'];
        }

        return [true, 'ok'];
    }

    protected static function domainHasMail(string $domain): bool
    {
        return Cache::remember('email_mx:' . $domain, now()->addDays(7), function () use ($domain) {
            return @checkdnsrr($domain, 'MX') || @checkdnsrr($domain, 'A');
        });
    }

    /**
     * Sirf wahi errors true jo recipient ki galti hain (unknown user, mailbox not found).
     * Sender spam-block / reputation / rate-limit / connection errors false.
     */
    public static function isRecipientError(string $message): bool
    {
        if (preg_match('/5\.7\.\d|spam|blocked|blacklist|reputation|policy|rate limit|too many|timeout|timed out|connection|authenticat/i', $message)) {
            return false;
        }

        return (bool) preg_match(
            '/\b(550|551|553)\b|5\.1\.[1-2]|user unknown|unknown user|no such user|mailbox (unavailable|not found)|does not exist|invalid (recipient|address)|address rejected|recipient rejected|undeliverable/i',
            $message
        );
    }

    /** Mail bounce/fail ho to call karo, ye email dobara kabhi queue nahi hogi */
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
}
