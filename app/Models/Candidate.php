<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\ProfileCompletion;
class Candidate extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'mobile',
        'is_subscribed',
        'email',
        'experience',
        'current_company',
        'current_title',
        'current_location',
        'preferred_location',
        'country',
        'state',
        'city',
        'address',
        'pin_code',
        'highest_qualification',
        'highest_qualification_type',
        'highest_qualification_year',
        'total_experience',
        'date_of_birth',
        'is_relocate',
        'is_local',
        'salary_type',
        'pay_type',
        'current_salary',
        'expected_salary',
        'marital_status',
        'industry',
        'languages',
        'notice_period',
        'gender',
        'communication',
        'skills',
        'last_working_day',
        'source',
        'resume_file',
        'last_company',
        'last_ctc',
        'passbook',
        'pan_card',
        'aadhar_card',
        'uan',
        'invoice',
        'payment',
        'incentive',
        'incentive_amount',
        'offer_letter',
        'image',
        'is_active',
        'created_by',
        'rating',
        'resume_parser_json',
        'added_from',
        'software_category',
        'old_resume_file',
        'experience_details',
        'education_details',
        'is_migrated',
        'from_linkedin_jobs',
        'total_relevent_experience',
        'background_report',
        'parser_data_percentage',
        'edited_data_percentage',
    ];

    protected static function booted()
    {
        static::created(function ($c) {
            $pct = ProfileCompletion::calculate($c);
            $c->forceFill([
                'parser_data_percentage' => $pct,
                'edited_data_percentage' => $pct,
            ])->saveQuietly();
        });

        static::updating(function ($c) {
            if ($c->isDirty(ProfileCompletion::FIELDS)) {
                $c->edited_data_percentage = ProfileCompletion::calculate($c);
            }
        });
    }


    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function countryName(){

        return $this->belongsTo(Country::class, 'country');
    }

    public function stateName(){

        return $this->belongsTo(State::class, 'state');
    }
    public function cityName(){

        return $this->belongsTo(Cities::class, 'city');
    }

    public function wiraCalls()
    {
        return $this->hasMany(WiraCallHistory::class, 'candidate_id');
    }
}