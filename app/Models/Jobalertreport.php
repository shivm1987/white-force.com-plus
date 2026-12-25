<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jobalertreport extends Model
{
    protected $table = 'jobalert_reports';
    use HasFactory;

    protected $fillable = [
        'candidate_id',
        'message_response',
        'created_by',
        'name',
        'mobile',
    ];

    function jobAlertGetUser()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
