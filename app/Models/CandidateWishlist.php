<?php

namespace App\Models;
use App\Models\Stage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateWishlist extends Model
{
  use HasFactory;
  protected $table = 'candidate_wishlists';
  protected $fillable = ['candidate_id'];


  public function candidate()
  {
    return $this->belongsTo(Candidate::class, 'candidate_id');
  }
  public function positionDetails()
  {
    return $this->belongsTo(Position::class, 'job_id');
  }


  // public function company(){
  //     return $this->belongsTo(Client::class, 'id');
  // }

}