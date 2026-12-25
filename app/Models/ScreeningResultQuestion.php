<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScreeningResultQuestion extends Model
{
    protected $fillable = ['screening_result_id', 'question', 'answer', 'skipped', 'type', 'interest'];
}
