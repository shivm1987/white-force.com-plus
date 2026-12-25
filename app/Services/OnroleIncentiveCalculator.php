<?php

namespace App\Services;

use App\Models\IncentiveFormat;
use App\Models\IncentiveSlab;
use App\Models\Pipeline;

/**
 * On-Role incentive per candidate.
 *
 * 1. Countable CTC (from the position's management fee):
 *      fee <  8.33 %  ->  actual CTC × fee % × 12      e.g. 6,50,000 × 6 % × 12 = 4,68,000
 *      fee >= 8.33 %  ->  full actual CTC
 *      fee =  0       ->  flat amount (flat-fee positions), as saved at joining
 * 2. Countable CTC in LPA is matched to the monthly slab (highest slab whose min LPA <= value).
 *    Own candidate -> recruiter amount, team member's candidate -> manager amount.
 * 3. immediate_percent (default 60 %) is paid with the claim; the rest is held for hold_days (default 30).
 *
 * Slabs, percent and days are edited from Admin → Incentive Slabs (incentive_formats / incentive_slabs).
 */
class OnroleIncentiveCalculator
{
    const FULL_CTC_FEE = 8.33;

    /** @var IncentiveFormat|null|false */
    private $format = false;
    private $softwareCategory;

    public function __construct(?string $softwareCategory = 'onrole')
    {
        $this->softwareCategory = $softwareCategory ?: 'onrole';
    }

    public function format(): ?IncentiveFormat
    {
        if ($this->format === false) {
            $query = fn() => IncentiveFormat::with(['slabs' => fn($q) => $q->orderBy('min_value')])
                ->where('claim_cycle', 'monthly')
                ->where('is_active', true);

            $this->format = $query()->where('software_category', $this->softwareCategory)->latest('id')->first()
                ?? $query()->where('department', 'onrole')->latest('id')->first();
        }
        return $this->format;
    }

    /** ['immediate_percent' => 60.0, 'hold_percent' => 40.0, 'hold_days' => 30] */
    public function settings(): array
    {
        $f = $this->format();
        $now = $f && $f->immediate_percent !== null ? (float) $f->immediate_percent : 60.0;
        $now = max(0, min(100, $now));

        return [
            'immediate_percent' => $now,
            'hold_percent' => 100 - $now,
            'hold_days' => $f && $f->hold_days !== null ? (int) $f->hold_days : 30,
        ];
    }

    public function countableCtc(Pipeline $p): array
    {
        $feeRaw = $p->position->management_fee ?? null;
        $fee = is_numeric($feeRaw) ? (float) $feeRaw : null;
        $actual = (float) ($p->actual_ctc ?? 0);

        if ($fee !== null && $fee <= 0) {
            $countable = (float) ($p->position->flat_amount ?? 0) ?: (float) ($p->offerd_ctc ?? 0);
            $basis = 'flat';
        } elseif ($fee !== null && $actual > 0 && $fee >= self::FULL_CTC_FEE - 0.001) {
            $countable = $actual;
            $basis = 'full';
        } elseif ($fee !== null && $actual > 0) {
            $countable = round($actual * $fee * 12 / 100);
            $basis = 'fee';
        } else {
            // Missing fee / actual CTC -> use the value saved when the joining was marked
            $countable = (float) ($p->offerd_ctc ?? 0);
            $basis = 'stored';
        }

        return [
            'actual_ctc' => $actual,
            'management_fee' => $fee,
            'countable_ctc' => $countable,
            'lpa' => round($countable / 100000, 2),
            'basis' => $basis,
            'formula' => $this->formulaText($basis, $actual, $fee, $countable),
        ];
    }

    public function slabFor(string $type, float $lpa): ?IncentiveSlab
    {
        $f = $this->format();
        if (!$f) {
            return null;
        }
        return $f->slabs
            ->where('slab_type', $type)
            ->filter(fn($s) => (float) $s->min_value <= $lpa + 0.0001)
            ->sortByDesc(fn($s) => (float) $s->min_value)
            ->first();
    }

    /** Full breakdown for one candidate. */
    public function forPipeline(Pipeline $p, bool $isSelf): array
    {
        $ctc = $this->countableCtc($p);
        $slab = $this->slabFor('monthly', $ctc['lpa']);
        $amount = $slab ? (float) ($isSelf ? $slab->recruiter_payout : $slab->manager_payout) : 0.0;

        return $ctc + [
            'role' => $isSelf ? 'recruiter' : 'manager',
            'slab_id' => $slab->id ?? null,
            'slab_label' => $slab ? self::rangeLabel($slab) : 'Below slab',
            'amount' => $amount,
        ];
    }

    public static function rangeLabel(IncentiveSlab $s): string
    {
        $min = rtrim(rtrim(number_format((float) $s->min_value, 2, '.', ''), '0'), '.');
        $max = rtrim(rtrim(number_format((float) $s->max_value, 2, '.', ''), '0'), '.');
        return (float) $s->max_value > 0 ? "{$min}–{$max} LPA" : "{$min}+ LPA";
    }

    private function formulaText(string $basis, float $actual, ?float $fee, float $countable): string
    {
        $inr = fn($n) => '₹' . number_format($n);
        switch ($basis) {
            case 'fee':
                return $inr($actual) . ' × ' . rtrim(rtrim(number_format($fee, 2), '0'), '.') . '% × 12 = ' . $inr($countable);
            case 'full':
                return 'Fee ' . rtrim(rtrim(number_format($fee, 2), '0'), '.') . '% → full CTC ' . $inr($countable);
            case 'flat':
                return 'Flat fee position → ' . $inr($countable);
            default:
                return 'Saved CTC ' . $inr($countable);
        }
    }
}
