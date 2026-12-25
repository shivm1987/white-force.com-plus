<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncentiveSlab extends Model
{
    use HasFactory;

    protected $fillable = [
        'incentive_format_id',
        'slab_type',
        'min_value',
        'max_value',
        'recruiter_payout',
        'manager_payout',
        'sr_manager_payout',
        'gm_payout',
        'rate_type',
    ];

    public function format()
    {
        return $this->belongsTo(IncentiveFormat::class, 'incentive_format_id');
    }
}
