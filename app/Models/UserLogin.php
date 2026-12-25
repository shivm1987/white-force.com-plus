<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLogin extends Model
{
    protected $table = 'user_login';
    protected $fillable = [
        'user_id',
        'login_time',
        'logout_time',
        'ip_address',
        'plan_type',
        'valid_from',
        'valid_till',
    ];
}
