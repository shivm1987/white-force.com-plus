<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorSection extends Model
{
    protected $table = 'investor_section';
    protected $fillable = ['name'];
}
