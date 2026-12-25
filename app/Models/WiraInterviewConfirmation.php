<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WiraInterviewConfirmation extends Model
{
    protected $table = 'wira_interview_confirmations';

    const PENDING_STATUSES = ['scheduled', 'retry_scheduled', 'dispatching', 'queued'];
    const DONE_STATUSES = ['completed', 'exhausted'];

    // Outcomes after which the candidate must never be called again
    const RESPONDED_OUTCOMES = ['confirmed', 'rescheduled', 'declined'];

    protected $fillable = [
        'screening_history_id',
        'screening_call_id',
        'user_id',
        'software_category',
        'candidate_id',
        'position_id',
        'phone_last10',
        'status',
        'source',
        'initiated_by',
        'scheduled_at',
        'attempts',
        'last_attempt_at',
        'last_polled_at',
        'wira_call_id',
        'call_status',
        'hangup_cause',
        'interest',
        'score',
        'duration',
        'total_cost',
        'recording_url',
        'transcript',
        'summary',
        'outcome',
        'interview_day',
        'rescheduled_to',
        'decline_reason',
        'concern',
        'referral',
        'exclusion_reason',
        'last_error',
        'attempt_log',
        'completed_at',
    ];

    protected $casts = [
        'transcript' => 'array',
        'attempt_log' => 'array',
        'scheduled_at' => 'datetime',
        'last_attempt_at' => 'datetime',
        'last_polled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function screeningCall()
    {
        return $this->belongsTo(WiraCallHistory::class, 'screening_history_id');
    }
}
