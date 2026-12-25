<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'new_payments';

    protected $fillable = [
        'user_id',
        'amount',
        'status',
        'plan',
        'transaction_id',
        'order_id',
        'response',
        'payment_from'
    ];
}
