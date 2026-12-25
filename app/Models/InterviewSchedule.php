<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterviewSchedule extends Model
{
    protected $table = 'interview_schedule';
    protected $fillable = ['name', 'mobile', 'user_id', 'message_response', 'type', 'message_id'];
}
