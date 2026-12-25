<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncentiveFormat extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'department',
        'software_category',
        'claim_cycle',
        'immediate_percent',
        'hold_days',
        'description',
        'is_active',
        'created_by',
    ];

    public function slabs()
    {
        return $this->hasMany(IncentiveSlab::class, 'incentive_format_id');
    }
}
