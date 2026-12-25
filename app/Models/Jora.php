<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jora extends Model
{
    protected $fillable = [
        'job_id',
        'title',
        'description',
        'url',
        'location',
        'city',
        'state',
        'postcode',
        'country',
        'job_type',
        'listed_date',
        'closing_date',
        'salary',
        'organisation',
        'industry_id',
        'category_function_id',
        'education_level_id',
    ];
}
