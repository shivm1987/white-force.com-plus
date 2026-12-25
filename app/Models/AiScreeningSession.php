<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiScreeningSession extends Model
{
    use HasFactory;
    protected $fillable = [
        'session_id',
        'candidate_id',
        'last_response',
        'is_completed',
    ];
        protected $table = 'ai_screening_sessions';
}
