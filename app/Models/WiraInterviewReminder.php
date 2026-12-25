<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WiraInterviewReminder extends Model
{
    protected $table = 'wira_interview_reminders';

    const PENDING_STATUSES = ['scheduled', 'dispatching', 'queued'];

    protected $fillable = [
        'pipeline_id',
        'candidate_id',
        'position_id',
        'user_id',
        'phone',
        'interview_at',
        'scheduled_at',
        'status',
        'skip_reason',
        'attempts',
        'dispatched_at',
        'last_polled_at',
        'wira_call_id',
        'from_phone',
        'language',
        'call_status',
        'interview_status',
        'rescheduled_time',
        'problem_reason',
        'referral',
        'duration',
        'hangup_by',
        'hangup_cause',
        'recording_url',
        'transcript',
        'summary',
        'last_error',
        'completed_at',
        'reviewed_by',
        'reviewed_at',
        'review_remark',
    ];

    // Datetimes are IST wall-clock values (see WiraInterviewReminderService), not cast to keep them unshifted
    protected $casts = [
        'transcript' => 'array',
    ];

    public function pipeline()
    {
        return $this->belongsTo(Pipeline::class, 'pipeline_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
