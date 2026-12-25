<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CanadaJob extends Model
{
    protected $fillable = [
        'job_id',
        'employer',
        'jobtitle',
        'job_description',
        'city',
        'state',
        'province',
        'country',
        'joburl',
        'dateposted',
        'category',
        'job_type',
        'education',
        'skills',
        'auth_id',
    ];
    protected $table = 'canada_jobs';
}
