<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncentiveClaimAction extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'incentive_claim_id',
        'action',
        'from_status',
        'to_status',
        'remarks',
        'payment_reference',
        'actor_source',
        'actor_id',
        'actor_name',
        'actor_email',
        'actor_role',
        'ip',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function claim()
    {
        return $this->belongsTo(IncentiveClaim::class, 'incentive_claim_id');
    }
}
