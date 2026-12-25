<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\EnquiryStatus;

class Enquiry extends Model
{
    protected $table = 'enquiries';
    protected $fillable = ['name', 'number', 'email', 'message', 'type', 'website', 'enquiry_type', 'company_name', 'hiring_need', 'hiring_type', 'no_of_opening', 'status', 'enquiry_status_id'];

    function EnquiryStatus()
    {
        return $this->belongsTo(EnquiryStatus::class, 'status', 'id');
    }
}
