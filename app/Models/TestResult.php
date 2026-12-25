<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    protected $fillable = ['candidate_id', 'job_id', 'score', 'interest'];

    public function questions()
    {
        return $this->hasMany(TestResultQuestion::class);
    }
}
