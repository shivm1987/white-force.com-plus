<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiPrescreening extends Model
{
    protected $fillable = [
        'response',
        'score',
        'status',
        'prescreening_score',
        'feedback',
    ];
    
       
  protected $table = 'prescreening';
}
