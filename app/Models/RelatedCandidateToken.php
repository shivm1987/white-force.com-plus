<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RelatedCandidateToken extends Model
{
    use HasFactory;
    protected $fillable = [
        'token',
        'candidate_id',
        'position_id',
        'mail_send_by_id',
        'expire_date',
        'is_interested',
        'is_experienced',
        'experience_range',
        'relocate',
        'current_ctc',
        'expected_ctc',
        'notice_period',
        'revert_date',
        'changed_email',
        'changed_mobile',
        'percentage',
        'updated_percentage',
        'is_send_whatsaap',
        'mail_status',
        'mail_response',
        'remark',
        'remark_updated_at',
        'remark_by_id',
        'is_automated',
        'popup_seen',
    ];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }

    public function sendBy()
    {
        return $this->belongsTo(User::class, 'mail_send_by_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function getUser()
    {
        return $this->belongsTo(User::class, 'mail_send_by_id');
    }

    public function remarkBy()
    {
        return $this->belongsTo(User::class, 'remark_by_id');
    }
}
