<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestResultQuestion extends Model
{
    protected $fillable = ['test_result_id', 'question', 'answer', 'skipped', 'score', 'type', 'interest'];
}
