<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResumeMatchingRequest extends Model
{
    use HasFactory;
    protected $table = 'resume_matching_requests';

    public function createdUser() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
