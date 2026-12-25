<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SenderDailyMessageLimit extends Model
{
    protected $fillable = ['sender_id', 'send_date', 'count'];
    protected $casts = ['send_date' => 'date'];
}
