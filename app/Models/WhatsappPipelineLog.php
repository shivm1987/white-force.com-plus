<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappPipelineLog extends Model
{
    protected $table = 'whatsapp_pipeline_logs';

    protected $fillable = [
        'phone_number_id',
        'recipient_number',
        'message_id',
        'template_name',
        'template_language',
        'source_user_id',
        'source_user_name',
        'source_reference_id',
        'template_params',
        'meta_response',
        'status',
        'source_app',
    ];

    protected $casts = [
        'template_params' => 'array',
        'meta_response'   => 'array',
    ];

    /** Candidate name from template_params */
    public function getCandidateNameAttribute(): string
    {
        return $this->template_params['name'] ?? '—';
    }

    /** Job title from template_params */
    public function getJobTitleAttribute(): string
    {
        return $this->template_params['job_title'] ?? '—';
    }
}
