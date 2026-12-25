<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestorUpdate extends Model
{
    protected $table = 'investor_updates';
    protected $fillable = [
        'name',
        'section_id',
        'description',
        'icon'
    ];
}
