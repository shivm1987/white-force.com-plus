<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinkedinJobsResponse extends Model
{
  protected $table = 'linkedin_jobs_response';
  public function candidate()
  {
    return $this->belongsTo(Candidate::class, 'candidate_id');
  }
  
  public function PipelineDetails()
  {
    return $this->hasMany(Pipeline::class, 'candidate_id', 'candidate_id');
  }

}