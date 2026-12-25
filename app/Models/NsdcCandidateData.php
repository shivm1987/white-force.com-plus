<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NsdcCandidateData extends Model
{
    use HasFactory;

    protected $table = 'nsdc_candidate_data';

    protected $fillable = [
        'code',
        'name',
        'ekyc_completed',
        'email',
        'mobile',
        'gender',
        'age',
        'beneficiary_id_status',
        'state',
        'district',
        'city',
        'address',
        'pincode',
        'profile_completion',
        'education_type',
        'education_name',
        'created_by',
        'approach_status',
        'approached_by',
        'approached_at',
        'last_remark',
        'nsdc_enquiry_id',
        'converted_by',
        'converted_at',
    ];

    protected $casts = [
        'approached_at' => 'datetime',
        'converted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approachedByUser()
    {
        return $this->belongsTo(User::class, 'approached_by');
    }

    public function convertedByUser()
    {
        return $this->belongsTo(User::class, 'converted_by');
    }

    public function enquiry()
    {
        return $this->belongsTo(NsdcEnquiry::class, 'nsdc_enquiry_id');
    }

    public function napsRemarks()
    {
        return $this->hasMany(NapsDataRemark::class, 'nsdc_candidate_data_id')->latest();
    }
}
