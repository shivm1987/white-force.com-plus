<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NapsDataRemark extends Model
{
    protected $table = 'naps_data_remarks';

    protected $fillable = [
        'nsdc_candidate_data_id',
        'user_id',
        'approach_status',
        'remark',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function candidate()
    {
        return $this->belongsTo(NsdcCandidateData::class, 'nsdc_candidate_data_id');
    }
}
