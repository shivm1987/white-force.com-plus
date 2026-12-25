<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateReferral extends Model
{
    use HasFactory;

    protected $table = 'candidate_referrals';

    protected $fillable = [
        'referrer_id',
        'referred_candidate_id',
        'referral_code',
        'device_id',
        'ip_address',
        'user_agent',
        'status',
    ];

    /**
     * Get the candidate who referred.
     */
    public function referrer()
    {
        return $this->belongsTo(CandidateLoginUser::class, 'referrer_id');
    }

    /**
     * Get the candidate who was referred.
     */
    public function referredCandidate()
    {
        return $this->belongsTo(CandidateLoginUser::class, 'referred_candidate_id');
    }
}
