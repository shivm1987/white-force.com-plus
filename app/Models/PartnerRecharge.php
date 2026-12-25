<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerRecharge extends Model
{
    protected $fillable = ['user_id', 'amount', 'credits', 'valid_days', 'starts_at', 'expires_at', 'status', 'recharged_by'];
    protected $table = 'partner_recharges';
}
