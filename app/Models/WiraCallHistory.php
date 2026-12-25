<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WiraCallHistory extends Model
{
    use HasFactory;

    protected $table = 'wira_call_histories';

    protected $fillable = [
        'user_id',
        'software_category',
        'calling_sheet_id',
        'candidate_id',
        'position_id',
        'phone_number',
        'call_id',
        'wira_call_id',
        'status',
        'language',
        'hangup_cause',
        'hangup_by',
        'interest',
        'job_interest',
        'score',
        'score_reason',
        'job_title',
        'company_name',
        'duration',
        'started_at',
        'ended_at',
        'total_cost',
        'recording_url',
        'summary',
        'transcript',
        'clean_transcript',
        'screening_questions',
        'screening_qa',
        'whatsapp_sent_status',
        'recruiter_remark',
        'recruiter_remark_updated_at',
        'error',
        'alloted_to',
        'second_call_eligible',
        'recruiter_remark_by',
    ];

    protected $casts = [
        'transcript' => 'array',
        'clean_transcript' => 'array',
        'screening_questions' => 'array',
        'screening_qa' => 'array',
        'recruiter_remark_updated_at' => 'datetime',
        'second_call_eligible' => 'boolean',
        'second_call_evaluated_at' => 'datetime',
    ];

    public function interviewConfirmation()
    {
        return $this->hasOne(WiraInterviewConfirmation::class, 'screening_history_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function callingSheet()
    {
        return $this->belongsTo(Sheet::class, 'calling_sheet_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function allotedUser()
    {
        return $this->belongsTo(\App\Models\User::class, 'alloted_to');
    }
}
