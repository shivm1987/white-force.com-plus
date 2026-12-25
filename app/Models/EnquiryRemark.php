<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnquiryRemark extends Model
{
    public function getUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
