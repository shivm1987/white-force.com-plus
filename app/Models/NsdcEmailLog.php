<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NsdcEmailLog extends Model
{
    protected $table = 'nsdc_email_logs';

    public function getUser()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
