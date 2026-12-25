<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerPayment extends Model
{
    protected $fillable = [
        'pack_name',
        'order_id',
        'transaction_id',
        'amount',
        'currency',
        'status',
        'name',
        'email',
        'mobile',
        'country',
        'response',
        'user_id',
    ];

    protected $casts = ['response' => 'array'];
}
