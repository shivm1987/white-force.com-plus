<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewUpdate extends Model
{
    use HasFactory;
    protected $table = 'new_updates';
    protected $casts = [
        'image' => 'array',
    ];
    protected $fillable = ['title', 'description', 'update_date', 'color_tag', 'image', 'link_url', 'added_by'];
}
