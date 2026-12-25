<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkEmailTohrs extends Model
{
    protected $table = 'bulk_email_to_hrs';

    protected $fillable = [
        'user_id',
        'from_email',
        'to_email',
        'cc',
        'subject',
        'body',
        'position_ids',
        'pipeline_ids',
        'software_category',
        'client_ids',
        'position_names',
        'client_names',
        'status',
        'error_message',
        'created_at',
        'updated_at'
    ];

    function GetUser()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
