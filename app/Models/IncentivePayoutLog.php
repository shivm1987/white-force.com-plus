<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncentivePayoutLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'incentive_claim_id',
        'user_id',
        'role_name',
        'payout_amount',
        'payout_type',
        'status',
    ];

    public function claim()
    {
        return $this->belongsTo(IncentiveClaim::class, 'incentive_claim_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
