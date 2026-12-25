<?php

namespace App\Services;

use App\Models\IncentiveClaimItem;
use App\Models\Pipeline;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Off-Role incentive eligibility, verified against the Payroll software.
 *
 * Payroll API (POST {payroll_url}/incentive-eligibility) decides, per candidate:
 *   - which payroll onboarding (user row) belongs to this joining (matched by Aadhaar),
 *   - claim window = onboarding month + next month,
 *   - eligible if payroll in window has payment_status = 1 (payment request raised), or
 *     attendance in window without payroll + a realised invoice of the same client.
 *
 * This class adds the WF Plus side rule: the same employee can be claimed only once per client
 * (by any recruiter). A new onboarding for a different client is claimable again.
 */
class PayrollIncentiveVerifier
{
    const CACHE_MINUTES = 10;
    const CHUNK = 100;

    /** Status -> UI meta: [group, tone, icon, label] */
    const STATUS_UI = [
        'eligible'             => ['ready',   'green', 'fa-check-circle',     'Ready to claim'],
        'invoice_required'     => ['action',  'amber', 'fa-file-text-o',      'Enter invoice no.'],
        'invoice_mismatch'     => ['action',  'red',   'fa-exchange',         'Invoice mismatch'],
        'invoice_not_found'    => ['action',  'red',   'fa-search',           'Invoice not in Tally'],
        'invoice_other_client' => ['action',  'red',   'fa-building-o',       'Invoice of other client'],
        'invoice_unpaid'       => ['waiting', 'amber', 'fa-hourglass-half',   'Client payment pending'],
        'payment_pending'      => ['waiting', 'amber', 'fa-hourglass-half',   'Payment request pending'],
        'awaiting_payroll'     => ['waiting', 'blue',  'fa-clock-o',          'Waiting for payroll'],
        'service_unavailable'  => ['waiting', 'grey',  'fa-plug',             'Payroll check unavailable'],
        'error'                => ['waiting', 'grey',  'fa-exclamation',      'Check failed'],
        'not_onboarded'        => ['blocked', 'red',   'fa-user-times',       'Not onboarded'],
        'no_identity'          => ['blocked', 'red',   'fa-id-card-o',        'Aadhaar missing'],
        'outside_window'       => ['blocked', 'red',   'fa-calendar-times-o', 'Outside claim window'],
        'attendance_short'     => ['blocked', 'red',   'fa-calendar-minus-o', 'Too few working days'],
        'no_activity'          => ['blocked', 'red',   'fa-calendar-times-o', 'No payroll in window'],
        'duplicate'            => ['blocked', 'grey',  'fa-clone',            'Already claimed for client'],
        'claimed'              => ['claimed', 'grey',  'fa-lock',             'Already claimed'],
    ];

    const GROUPS = [
        'ready'   => 'Ready to claim',
        'action'  => 'Needs your action',
        'waiting' => 'Waiting (payroll / payment)',
        'blocked' => 'Not eligible',
        'claimed' => 'Already claimed',
    ];

    /**
     * @param iterable<Pipeline> $pipelines  (candidate relation loaded)
     * @return array<int, array>  keyed by pipeline id
     */
    public function verify($pipelines, $fresh = false)
    {
        $pipelines = collect($pipelines)->keyBy('id');
        $results = [];
        $toFetch = [];

        foreach ($pipelines as $id => $p) {
            $key = $this->cacheKey($p);
            if (!$fresh && ($cached = Cache::get($key)) !== null) {
                $results[$id] = $cached;
            } else {
                $toFetch[$id] = $p;
            }
        }

        foreach (array_chunk($toFetch, self::CHUNK, true) as $chunk) {
            $fetched = $this->callApi($chunk);
            foreach ($chunk as $id => $p) {
                $r = $fetched[(string) $id] ?? $this->unavailable();
                $results[$id] = $r;
                if (!in_array($r['status'], ['service_unavailable', 'error'], true)) {
                    Cache::put($this->cacheKey($p), $r, now()->addMinutes(self::CACHE_MINUTES));
                }
            }
        }

        return $this->applyDuplicateCheck($results, $pipelines);
    }

    public function forget(Pipeline $p)
    {
        Cache::forget($this->cacheKey($p));
    }

    public static function aadhaarHash($aadhaar)
    {
        $digits = preg_replace('/\D/', '', (string) $aadhaar);
        return strlen($digits) >= 10 ? hash('sha256', $digits) : null;
    }

    /**
     * UI-ready description of a result: status pill + 4 plain-language checks.
     */
    public function describe(array $r, $invoiceNo = null)
    {
        $status = $r['status'] ?? 'error';

        // Eligible in payroll but WF Plus invoice still empty -> recruiter action
        if ($status === 'eligible' && empty(trim((string) $invoiceNo))) {
            $status = 'invoice_required';
            $r['reason'] = 'Eligible in payroll. Enter the invoice number to claim.';
        }

        [$group, $tone, $icon, $label] = self::STATUS_UI[$status] ?? self::STATUS_UI['error'];

        if ($status === 'claimed') {
            return [
                'status' => 'claimed', 'group' => $group, 'tone' => $tone, 'icon' => $icon, 'label' => $label,
                'reason' => $r['reason'] ?? 'Already included in a submitted claim',
                'basis' => null, 'window' => null, 'regcode' => null, 'client_name' => null, 'onboarded_at' => null,
                'request_invoices' => [],
                'steps' => [
                    ['state' => 'skip', 'title' => 'Onboarded in payroll', 'detail' => 'Verified at claim time'],
                    ['state' => 'skip', 'title' => 'Payroll in claim window', 'detail' => 'Verified at claim time'],
                    ['state' => 'skip', 'title' => 'Payment verified', 'detail' => 'Verified at claim time'],
                    ['state' => 'fail', 'title' => 'First claim for this client', 'detail' => 'Already included in a submitted claim'],
                ],
            ];
        }

        $rec = $r['record'] ?? null;
        $window = $rec ? $this->windowLabel($rec['window'] ?? []) : null;

        // Step 1: onboarding
        if ($rec) {
            $s1 = ['ok', 'Onboarded in payroll', trim(
                Carbon::parse($rec['onboarded_at'])->format('d M Y') . ' · ' . ($rec['client_name'] ?? 'Client #' . $rec['client_id'])
                . (($r['onboarding_count'] ?? 1) > 1 ? ' · ' . $r['onboarding_count'] . ' onboardings found, nearest to joining used' : '')
            )];
        } elseif (in_array($status, ['service_unavailable', 'error'], true)) {
            $s1 = ['pending', 'Onboarded in payroll', 'Could not reach payroll'];
        } else {
            $s1 = ['fail', 'Onboarded in payroll', $r['reason'] ?? 'Not found'];
        }

        // Step 2: payroll / attendance in window
        $s2 = ['skip', 'Payroll in claim window', '—'];
        if ($rec) {
            $payrolls = $rec['payrolls'] ?? [];
            $attendance = array_values(array_filter($rec['attendance'] ?? [], function ($a) { return $a['present'] > 0 || $a['paid_days'] > 0; }));
            if (!empty($payrolls)) {
                $s2 = ['ok', 'Payroll in claim window', 'Payroll ' . $this->monthsLabel(array_column($payrolls, 'month')) . ' (window ' . $window . ')'];
            } elseif (!empty($attendance)) {
                $days = array_sum(array_column($attendance, 'present'));
                $s2 = [
                    $status === 'attendance_short' ? 'fail' : 'warn',
                    'Payroll in claim window',
                    'No payroll · worked ' . $days . ' day(s) in ' . $this->monthsLabel(array_column($attendance, 'month'))
                        . ($status === 'attendance_short' ? ' (minimum ' . (int) config('services.payroll.incentive_min_attendance_days', 5) . ')' : ''),
                ];
            } elseif ($status === 'awaiting_payroll') {
                $s2 = ['pending', 'Payroll in claim window', 'Waiting for ' . $window];
            } else {
                $s2 = ['fail', 'Payroll in claim window', $r['reason'] ?? ('Nothing in ' . $window)];
            }
        }

        // Step 3: payment proof
        $s3 = ['skip', 'Payment verified', '—'];
        if ($rec) {
            $inv = $rec['invoice'] ?? null;
            switch ($status) {
                case 'eligible':
                case 'invoice_required':
                    if (($r['basis'] ?? null) === 'payroll') {
                        $p = collect($rec['payrolls'] ?? [])->firstWhere('payment_status', 1);
                        $s3 = ['ok', 'Payment verified', 'Payment request ' . ($p['payment_request'] ?? '') . ' · Invoice ' . ($p['invoice_number'] ?? '—')];
                    } elseif (($r['basis'] ?? null) === 'attendance' && $status === 'eligible') {
                        $s3 = ['ok', 'Payment verified', 'Invoice ' . ($inv['number'] ?? $invoiceNo) . ' paid by client'];
                    } else {
                        $s3 = ['pending', 'Payment verified', 'Enter client invoice number'];
                    }
                    break;
                case 'payment_pending':
                    $s3 = ['pending', 'Payment verified', 'Payroll done, payment request not raised yet'];
                    break;
                case 'invoice_unpaid':
                    $s3 = ['pending', 'Payment verified', $r['reason']];
                    break;
                case 'invoice_mismatch':
                case 'invoice_not_found':
                case 'invoice_other_client':
                    $s3 = ['fail', 'Payment verified', $r['reason']];
                    break;
                case 'duplicate':
                    $s3 = [($r['eligible_before_duplicate'] ?? false) ? 'ok' : 'skip', 'Payment verified', ($r['eligible_before_duplicate'] ?? false) ? 'Verified' : '—'];
                    break;
            }
        }

        // Step 4: not claimed before for this client
        if (!empty($r['duplicate'])) {
            $d = $r['duplicate'];
            $s4 = ['fail', 'First claim for this client', 'Claimed in ' . $d['claim_code'] . ' by ' . $d['claimed_by'] . ' (' . $d['period'] . ')'];
        } elseif ($rec) {
            $s4 = ['ok', 'First claim for this client', 'No earlier claim for ' . ($rec['client_name'] ?? 'this client')];
        } else {
            $s4 = ['skip', 'First claim for this client', '—'];
        }

        return [
            'status' => $status,
            'group' => $group,
            'tone' => $tone,
            'icon' => $icon,
            'label' => $label,
            'reason' => $r['reason'] ?? '',
            'basis' => $r['basis'] ?? null,
            'window' => $window,
            'regcode' => $rec['regcode'] ?? null,
            'client_name' => $rec['client_name'] ?? null,
            'onboarded_at' => !empty($rec['onboarded_at']) ? Carbon::parse($rec['onboarded_at'])->format('d M Y') : null,
            'request_invoices' => $rec['invoice']['request_invoices'] ?? [],
            'steps' => array_map(function ($s) { return ['state' => $s[0], 'title' => $s[1], 'detail' => $s[2]]; }, [$s1, $s2, $s3, $s4]),
        ];
    }

    // ------------------------------------------------------------------

    private function callApi(array $pipelines)
    {
        $payload = [];
        foreach ($pipelines as $id => $p) {
            $payload[] = [
                'ref' => (string) $id,
                'aadhaar' => $p->candidate->aadhar_card ?? null,
                'mobile' => $p->candidate->mobile ?? null,
                'joining_date' => $p->joining_date ? Carbon::parse($p->joining_date)->toDateString() : null,
                'invoice_no' => $p->invoice_no ? strtoupper(trim($p->invoice_no)) : null,
            ];
        }

        try {
            $url = rtrim(config('services.payroll.url'), '/') . '/incentive-eligibility';
            $response = Http::timeout(25)
                ->acceptJson()
                ->withHeaders(['X-Api-Key' => (string) config('services.payroll.key')])
                ->post($url, [
                    'candidates' => $payload,
                    'min_attendance_days' => (int) config('services.payroll.incentive_min_attendance_days', 5),
                ]);

            if (!$response->successful() || $response->json('status') !== 'success') {
                Log::warning('Payroll incentive-eligibility failed', ['http' => $response->status(), 'body' => mb_substr($response->body(), 0, 500)]);
                return [];
            }

            $out = [];
            foreach ((array) $response->json('data') as $row) {
                if (isset($row['ref'])) {
                    $out[(string) $row['ref']] = $row;
                }
            }
            return $out;
        } catch (\Throwable $e) {
            Log::warning('Payroll incentive-eligibility unreachable: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Same employee + same client may be claimed only once (any recruiter, any pipeline).
     */
    private function applyDuplicateCheck(array $results, $pipelines)
    {
        $userIds = [];
        $hashes = [];
        foreach ($results as $id => $r) {
            if (!empty($r['record']['payroll_user_id'])) {
                $userIds[] = $r['record']['payroll_user_id'];
            }
            $h = self::aadhaarHash($pipelines[$id]->candidate->aadhar_card ?? null);
            if ($h) {
                $hashes[] = $h;
            }
        }
        if (empty($userIds) && empty($hashes)) {
            return $results;
        }

        $existing = IncentiveClaimItem::with(['claim.user:id,name'])
            ->whereHas('claim', function ($q) { $q->where('status', '!=', 'rejected'); })
            ->where(function ($q) use ($userIds, $hashes) {
                if ($userIds) $q->orWhereIn('payroll_user_id', array_unique($userIds));
                if ($hashes) $q->orWhereIn('aadhaar_hash', array_unique($hashes));
            })
            ->get(['id', 'incentive_claim_id', 'pipeline_id', 'payroll_user_id', 'payroll_client_id', 'aadhaar_hash']);

        if ($existing->isEmpty()) {
            return $results;
        }

        foreach ($results as $id => $r) {
            $rec = $r['record'] ?? null;
            if (!$rec) continue;
            $hash = self::aadhaarHash($pipelines[$id]->candidate->aadhar_card ?? null);

            $hit = $existing->first(function ($item) use ($id, $rec, $hash) {
                if ((int) $item->pipeline_id === (int) $id) return false; // same pipeline handled as "claimed"
                if ((int) $item->payroll_user_id === (int) $rec['payroll_user_id']) return true;
                return $hash && $item->aadhaar_hash === $hash && (int) $item->payroll_client_id === (int) $rec['client_id'];
            });

            if ($hit) {
                $results[$id]['eligible_before_duplicate'] = !empty($r['eligible']);
                $results[$id]['eligible'] = false;
                $results[$id]['status'] = 'duplicate';
                $results[$id]['duplicate'] = [
                    'claim_code' => $hit->claim->claim_code ?? ('#' . $hit->incentive_claim_id),
                    'claimed_by' => $hit->claim->user->name ?? 'another recruiter',
                    'period' => $hit->claim->period ?? '',
                ];
                $results[$id]['reason'] = 'This employee is already claimed for ' . ($rec['client_name'] ?? 'this client')
                    . ' in ' . $results[$id]['duplicate']['claim_code'] . ' by ' . $results[$id]['duplicate']['claimed_by'];
            }
        }

        return $results;
    }

    private function unavailable()
    {
        return [
            'status' => 'service_unavailable',
            'eligible' => false,
            'basis' => null,
            'record' => null,
            'reason' => 'Payroll verification service is not reachable right now. Please re-check after some time.',
        ];
    }

    private function cacheKey(Pipeline $p)
    {
        return 'inc_payroll_verify:' . $p->id . ':' . md5(implode('|', [
            preg_replace('/\D/', '', (string) ($p->candidate->aadhar_card ?? '')),
            preg_replace('/\D/', '', (string) ($p->candidate->mobile ?? '')),
            (string) $p->joining_date,
            strtoupper(trim((string) $p->invoice_no)),
        ]));
    }

    /** ['2026-02','2026-03','2026-04'] -> "Feb 2026 – Apr 2026" */
    private function windowLabel(array $window)
    {
        if (empty($window)) {
            return '';
        }
        $first = reset($window);
        $last = end($window);
        return $first === $last ? $this->monthsLabel([$first]) : $this->monthsLabel([$first]) . ' – ' . $this->monthsLabel([$last]);
    }

    private function monthsLabel(array $months, $glue = ', ')
    {
        $labels = [];
        foreach (array_unique($months) as $m) {
            $labels[] = preg_match('/^\d{4}-\d{2}$/', (string) $m) ? Carbon::createFromFormat('Y-m-d', $m . '-01')->format('M Y') : $m;
        }
        return implode($glue, $labels);
    }
}
