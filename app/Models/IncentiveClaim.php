<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncentiveClaim extends Model
{
    use HasFactory;

    protected $fillable = [
        'claim_code',
        'user_id',
        'department',
        'software_category',
        'claim_cycle',
        'parent_claim_id',
        'period',
        'claimed_candidate_count',
        'matched_invoice_candidate_count',
        'monthly_slab_candidate_count',
        'quarterly_overflow_candidate_count',
        'gross_claim_amount',
        'immediate_payout_60_percent',
        'hold_balance_40_percent',
        'opening_balance',
        'total_payout_disbursed',
        'closing_balance',
        'status',
        'recruiter_remarks',
        'accounts_remarks',
        'admin_remarks',
        'submitted_at',
        'accounts_verified_at',
        'approved_at',
        'paid_at',
        'rejected_at',
        'payment_reference',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'accounts_verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'paid_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(IncentiveClaimItem::class, 'incentive_claim_id');
    }

    public function payoutLogs()
    {
        return $this->hasMany(IncentivePayoutLog::class, 'incentive_claim_id');
    }

    public function actions()
    {
        return $this->hasMany(IncentiveClaimAction::class, 'incentive_claim_id')->orderBy('id');
    }

    public function parentClaim()
    {
        return $this->belongsTo(IncentiveClaim::class, 'parent_claim_id');
    }
}
