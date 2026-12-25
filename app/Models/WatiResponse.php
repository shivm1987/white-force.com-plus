<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WatiResponse extends Model
{
    use HasFactory;
    protected $table = 'wati_response1';
    protected $fillable = [
        'name',
        'response',
        'position_id',
        'contact',
        'candidate_id',
        'sender_name',
        'cam_position'
    ];
}
