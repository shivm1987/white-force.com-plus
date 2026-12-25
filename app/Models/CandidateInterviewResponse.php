<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateInterviewResponse extends Model
{
    protected $fillable = [
        'candidate_id',
        'job_id',
        'pipeline_id',
        'status',
        'remark',
        'reason',
        'preferred_reschedule_date',
        'preferred_time_from',
        'preferred_time_to',
        'preferred_medium',
    ];
}
