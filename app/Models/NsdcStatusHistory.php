<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\NsdcEnquiry;
use App\Models\NsdcStatus;

class NsdcStatusHistory extends Model
{
    protected $table = 'nsdc_status_history';


    public function enquiryGet()
    {
        return $this->belongsTo(NsdcEnquiry::class, 'enquiry_id');
    }

    public function getStatus(){
        return $this->belongsTo(NsdcStatus::class, 'status_id');
    }
}
