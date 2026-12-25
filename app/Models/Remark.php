<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Remark extends Model
{
    protected $fillable = ['nsdc_user_id', 'nsdc_enquiry_id', 'status_id', 'remark', 'images'];
}
