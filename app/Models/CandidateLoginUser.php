<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class CandidateLoginUser extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'candidate_login_users';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'candidate_id',
        'slug',
        'password',
        'password_reset_otp',
        'password_reset_expires_at',
        'referral_code',
        'referred_by_id',
    ];

    protected $hidden = [
        'password',
    ];

    public function setPasswordAttribute($value)
    {
        // already hashed ho to dobara hash mat karo
        $this->attributes['password'] = \Illuminate\Support\Str::startsWith((string) $value, '$2y$')
            ? $value
            : \Illuminate\Support\Facades\Hash::make($value);
    }

    /**
     * Get referrals made by this user.
     */
    public function referrals()
    {
        return $this->hasMany(CandidateReferral::class, 'referrer_id');
    }

    /**
     * Get the candidate who referred this user.
     */
    public function referrer()
    {
        return $this->belongsTo(CandidateLoginUser::class, 'referred_by_id');
    }
}
