<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkSendReport extends Model
{
    use HasFactory;
    protected $table = 'bulk_send_report';
    function getCandidate()
    {
        return $this->belongsTo('App\Models\Candidate', 'source_reference_id');
    }

     protected $fillable = [
        'source',
        'source_reference_id',
        'segment',
        'source_table',
        'user_login_id',
        'source_user_id',
        'channel',
        'contact_person',
        'company_name',
        'recipient',
        'subject',
        'template_name',
        'status',
        'sender_name',
        'sender_id',
        'error',
        'sent_at',
    ];
}
