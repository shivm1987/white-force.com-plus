<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateResponse extends Model
{
    protected $table = 'candidate_response_master';
    public function candidate(){
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }
    public function positionDetails()
    {
        return $this->belongsTo(Position::class, 'job_id', 'id');
    }
    public function PipelineDetails()
    {
        return $this->hasMany(Pipeline::class, 'candidate_id', 'candidate_id    ');
    }
    
}