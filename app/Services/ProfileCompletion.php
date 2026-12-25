<?php

namespace App\Services;
use App\Models\Candidate;

class ProfileCompletion
{
    public const FIELDS = [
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

    public static function calculate(Candidate $candidate): float
    {
        $filled = 0;
        foreach (self::FIELDS as $field) {
            $v = $candidate->{$field};
            if (!is_null($v) && trim((string) $v) !== '') {
                $filled++;
            }
        }
        return round(($filled / count(self::FIELDS)) * 100, 2);
    }
}
