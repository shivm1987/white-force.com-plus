<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkWhatsapp extends Model
{
    use HasFactory;
    protected $table = 'bulk_whatsapps';
    protected $fillable = [
        'name',
        'mobile',
        'status',
        'response',
    ];
}
