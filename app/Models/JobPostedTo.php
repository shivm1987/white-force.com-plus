<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPostedTo extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'reference_no',
        'job_id',
        'publish_to',
        'status',
        'response',
        'software_category'
    ];
    protected $table = 'job_posted_tos';
}
