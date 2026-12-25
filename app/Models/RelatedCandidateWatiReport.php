<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RelatedCandidateWatiReport extends Model
{
    protected $fillable = [
        'candidate_id',
        'position_id',
        'send_count',
        'is_send_whatsaap',
        'wati_sms_response',
        'is_success',
        'if_failed',
        'token',
    ];
    protected $table = 'related_candidate_wati_reports';
    protected $guarded = [];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }

    public function sendBy()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }
    public function getUser()
    {
        return $this->belongsTo(User::class, 'mail_send_by_id');
    }
}

