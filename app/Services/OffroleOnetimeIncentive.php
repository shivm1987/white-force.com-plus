<?php

namespace App\Services;

use App\Models\IncentiveClaim;
use App\Models\IncentiveClaimItem;
use App\Models\IncentiveFormat;
use App\Models\IncentiveSlab;
use App\Models\Pipeline;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Off-Role ONE-TIME client incentive.
 *
 * Candidate type: Temp is the default; the recruiter switches a candidate to One-time on the claim form
 * (pipelines.incentive_type = 'onetime'). Type is locked once the candidate is in a live claim.
 *
 * Eligibility (no payroll check): invoice entered, found in Tally and pending <= ₹100 (same as On-Role).
 * Each claimant claims a one-time candidate once (recruiter share on own candidates, Manager / Sr. Manager
 * share on team candidates).
 *
 * Monthly (slab_type 'onetime'): slab on the number of one-time candidates of the joining month. Counted
 * across all of the claimant's claims of that month, so splitting into several claims never pays less:
 * pay = slab(previous + new) - already claimed for that month.
 *
 * Quarterly bonus (slab_type 'onetime_quarterly'): slab on the number of one-time candidates in the
 * claimant's APPROVED / PAID monthly claims of the quarter; claimable after the quarter ends.
 */
class OffroleOnetimeIncentive
{
    const TYPE = 'onetime';
    const QUARTERLY_CYCLE = 'onetime_quarterly';

    private $softwareCategory;
    private $formats = [];

    public function __construct(?string $softwareCategory = 'offrole')
    {
        $this->softwareCategory = $softwareCategory ?: 'offrole';
    }

    public static function isOnetime($pipeline): bool
    {
        return ($pipeline->incentive_type ?? null) === self::TYPE;
    }

    /* ------------------------------------------------------------------ */
    /*  Slabs                                                              */
    /* ------------------------------------------------------------------ */

    public function format(string $cycle): ?IncentiveFormat
    {
        if (!array_key_exists($cycle, $this->formats)) {
            $q = fn() => IncentiveFormat::with('slabs')->where('claim_cycle', $cycle)->where('is_active', true);
            $this->formats[$cycle] = $q()->where('software_category', $this->softwareCategory)->latest('id')->first()
                ?? $q()->where('department', 'offrole')->latest('id')->first();
        }
        return $this->formats[$cycle];
    }

    public function slabFor(string $slabType, int $count): ?IncentiveSlab
    {
        if ($count <= 0) {
            return null;
        }
        $format = $this->format($slabType === self::QUARTERLY_CYCLE ? 'quarterly' : 'monthly');
        if (!$format) {
            return null;
        }
        return $format->slabs
            ->where('slab_type', $slabType)
            ->filter(fn($s) => (float) $s->min_value <= $count)
            ->sortByDesc(fn($s) => (float) $s->min_value)
            ->first();
    }

    public function amount(string $slabType, int $count, bool $own): float
    {
        $slab = $this->slabFor($slabType, $count);
        if (!$slab) {
            return 0.0;
        }
        return (float) ($own ? $slab->recruiter_payout : ($slab->manager_payout ?: $slab->sr_manager_payout));
    }

    /* ------------------------------------------------------------------ */
    /*  Eligibility (shaped like PayrollIncentiveVerifier::describe)       */
    /* ------------------------------------------------------------------ */

    /**
     * @param array|null $realization result of IncentiveClaimController::checkInvoiceRealization()
     * @param string|null $block      'claimed' | 'use_monthly' | null
     */
    public function describe(Pipeline $p, ?array $realization, ?string $block = null): array
    {
        $tolerance = (float) config('services.payroll.invoice_paid_tolerance', 100);
        $invoice = trim((string) $p->invoice_no);

        $s1 = ['ok', 'One-time client', 'No payroll check — claimed on client payment', 'One-time'];
        $s2 = $invoice !== '' ? ['ok', 'Invoice entered', $invoice, 'Invoice'] : ['pending', 'Invoice entered', 'Enter the client invoice number', 'Invoice'];
        $s4 = ['ok', 'First claim', 'Not claimed by you yet', 'First claim'];

        if ($block === 'claimed') {
            $status = 'claimed';
            $reason = 'Already included in a submitted claim';
            $s3 = ['skip', 'Client paid', 'Verified at claim time', 'Paid'];
            $s4 = ['fail', 'First claim', $reason, 'First claim'];
        } elseif ($block === 'use_monthly') {
            $status = 'use_monthly';
            $reason = 'One-time candidates are claimed in the Monthly tab. The quarterly one-time bonus is shown above.';
            $s3 = ['skip', 'Client paid', '—', 'Paid'];
        } elseif ($invoice === '') {
            $status = 'invoice_required';
            $reason = 'Enter the client invoice number. It is claimable once the invoice is paid (pending ₹' . number_format($tolerance) . ' or less).';
            $s3 = ['pending', 'Client paid', 'Waiting for invoice number', 'Paid'];
        } elseif (empty($realization['found'])) {
            $status = 'invoice_not_found';
            $reason = 'Invoice ' . $invoice . ' was not found in Tally. Check the number or wait for accounts to sync it.';
            $s3 = ['fail', 'Client paid', 'Invoice not found in Tally', 'Paid'];
        } elseif (empty($realization['is_paid'])) {
            $status = 'invoice_unpaid';
            $pending = abs((float) ($realization['pending_amount'] ?? 0));
            $reason = 'Client payment pending ₹' . number_format($pending) . ' on ' . $invoice . '. Claimable when pending is ₹' . number_format($tolerance) . ' or less.';
            $s3 = ['pending', 'Client paid', 'Pending ₹' . number_format($pending), 'Paid'];
        } else {
            $status = 'eligible';
            $reason = 'Invoice ' . $invoice . ' realised' . (!empty($realization['company_name']) ? ' (' . $realization['company_name'] . ')' : '') . '. Ready to claim on the one-time slab.';
            $s3 = ['ok', 'Client paid', 'Pending ₹' . number_format(abs((float) ($realization['pending_amount'] ?? 0))), 'Paid'];
        }

        $ui = [
            'eligible' => ['ready', 'green', 'fa-check-circle', 'Ready to claim'],
            'invoice_required' => ['action', 'amber', 'fa-file-text-o', 'Enter invoice no.'],
            'invoice_not_found' => ['action', 'red', 'fa-search', 'Invoice not in Tally'],
            'invoice_unpaid' => ['waiting', 'amber', 'fa-hourglass-half', 'Client payment pending'],
            'use_monthly' => ['blocked', 'grey', 'fa-calendar', 'Claim in Monthly tab'],
            'claimed' => ['claimed', 'grey', 'fa-lock', 'Already claimed'],
        ][$status];

        $step = fn($s) => ['state' => $s[0], 'title' => $s[1], 'detail' => $s[2], 'short' => $s[3]];

        return [
            'status' => $status,
            'group' => $ui[0],
            'tone' => $ui[1],
            'icon' => $ui[2],
            'label' => $ui[3],
            'reason' => $reason,
            'type' => self::TYPE,
            'basis' => 'onetime',
            'window' => null,
            'regcode' => null,
            'client_name' => null,
            'onboarded_at' => null,
            'request_invoices' => [],
            'invoice' => $realization,
            'steps' => [$step($s1), $step($s2), $step($s3), $step($s4)],
        ];
    }

    /* ------------------------------------------------------------------ */
    /*  Monthly                                                            */
    /* ------------------------------------------------------------------ */

    /** One-time candidates already in the claimant's live claims for this joining month. */
    public function previousMonthly(int $userId, string $period): array
    {
        $items = IncentiveClaimItem::with('pipeline:id,owner')
            ->where('claim_type', self::TYPE)
            ->whereHas('claim', fn($q) => $q->where('user_id', $userId)
                ->where('claim_cycle', 'monthly')
                ->where('period', $period)
                ->where('status', '!=', 'rejected'))
            ->get();

        $own = $items->filter(fn($i) => $i->pipeline && (int) $i->pipeline->owner === $userId);
        $team = $items->diff($own);

        return [
            'self_count' => $own->count(),
            'self_amount' => (float) $own->sum('total_item_amount'),
            'team_count' => $team->count(),
            'team_amount' => (float) $team->sum('total_item_amount'),
        ];
    }

    /**
     * Amounts for the new one-time candidates of a monthly claim.
     * @return array ['self_total','team_total','per_self','per_team','self_slab_count','team_slab_count','previous']
     */
    public function monthly(int $userId, string $period, int $newSelf, int $newTeam): array
    {
        $prev = $this->previousMonthly($userId, $period);

        $selfCount = $prev['self_count'] + $newSelf;
        $teamCount = $prev['team_count'] + $newTeam;
        $selfTotal = $newSelf ? max(0, $this->amount(self::TYPE, $selfCount, true) - $prev['self_amount']) : 0.0;
        $teamTotal = $newTeam ? max(0, $this->amount(self::TYPE, $teamCount, false) - $prev['team_amount']) : 0.0;

        return [
            'self_total' => round($selfTotal, 2),
            'team_total' => round($teamTotal, 2),
            'per_self' => $newSelf ? round($selfTotal / $newSelf, 2) : 0.0,
            'per_team' => $newTeam ? round($teamTotal / $newTeam, 2) : 0.0,
            'self_slab_count' => $selfCount,
            'team_slab_count' => $teamCount,
            'previous' => $prev,
        ];
    }

    /* ------------------------------------------------------------------ */
    /*  Quarterly bonus                                                    */
    /* ------------------------------------------------------------------ */

    public function quarterMonths(string $quarter): array
    {
        if (!preg_match('/^(\d{4})-Q([1-4])$/', $quarter, $m)) {
            return [];
        }
        $start = ((int) $m[2] - 1) * 3 + 1;
        return array_map(fn($i) => sprintf('%04d-%02d', $m[1], $start + $i), [0, 1, 2]);
    }

    public function quarterly(int $userId, string $quarter): array
    {
        $months = $this->quarterMonths($quarter);
        $items = IncentiveClaimItem::with(['pipeline:id,owner', 'claim:id,status'])
            ->where('claim_type', self::TYPE)
            ->whereHas('claim', fn($q) => $q->where('user_id', $userId)
                ->where('claim_cycle', 'monthly')
                ->whereIn('period', $months)
                ->whereIn('status', ['submitted', 'accounts_verified', 'approved', 'paid']))
            ->get();

        $approved = $items->filter(fn($i) => in_array($i->claim->status ?? '', ['approved', 'paid'], true));
        $selfCount = $approved->filter(fn($i) => $i->pipeline && (int) $i->pipeline->owner === $userId)->count();
        $teamCount = $approved->count() - $selfCount;

        $selfAmount = $this->amount(self::QUARTERLY_CYCLE, $selfCount, true);
        $teamAmount = $this->amount(self::QUARTERLY_CYCLE, $teamCount, false);
        $already = (float) IncentiveClaim::where('user_id', $userId)
            ->where('claim_cycle', self::QUARTERLY_CYCLE)
            ->where('period', $quarter)
            ->where('status', '!=', 'rejected')
            ->sum('gross_claim_amount');

        $end = $months ? Carbon::createFromFormat('Y-m-d', end($months) . '-01')->endOfMonth() : null;
        $ended = $end ? now()->greaterThan($end) : false;
        $due = max(0, round($selfAmount + $teamAmount - $already, 2));

        return [
            'quarter' => $quarter,
            'months' => $months,
            'self_count' => $selfCount,
            'team_count' => $teamCount,
            'pending_approval_count' => $items->count() - $approved->count(),
            'self_amount' => $selfAmount,
            'team_amount' => $teamAmount,
            'already_claimed' => $already,
            'due' => $due,
            'quarter_ended' => $ended,
            'claimable_from' => $end ? $end->copy()->addDay()->format('d M Y') : null,
            'can_claim' => $ended && $due > 0,
            'slabs' => $this->slabRows(self::QUARTERLY_CYCLE),
        ];
    }

    /** [['range' => '6–10', 'recruiter' => 3000, 'manager' => 1000], ...] for display */
    public function slabRows(string $slabType): array
    {
        $format = $this->format($slabType === self::QUARTERLY_CYCLE ? 'quarterly' : 'monthly');
        if (!$format) {
            return [];
        }
        return $format->slabs->where('slab_type', $slabType)->sortBy(fn($s) => (float) $s->min_value)
            ->map(function ($s) {
                $min = (int) $s->min_value;
                $max = (int) $s->max_value;
                return [
                    'range' => $max > 0 ? ($min === $max ? (string) $min : $min . '–' . $max) : $min . '+',
                    'recruiter' => (float) $s->recruiter_payout,
                    'manager' => (float) ($s->manager_payout ?: $s->sr_manager_payout),
                ];
            })->values()->all();
    }
}
