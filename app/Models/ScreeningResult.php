<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScreeningResult extends Model
{
    protected $fillable = ['candidate_id', 'job_id', 'interest', 'score'];

    public function questions()
    {
        return $this->hasMany(ScreeningResultQuestion::class);
    }
}
