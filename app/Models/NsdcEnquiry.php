<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NsdcEnquiry extends Model
{
    protected $table = 'nsdc_enquiry';
    protected $fillable = ['name', 'contact', 'email', 'course', 'education', 'enquiry_from', 'added_by', 'status', 'date_range', 'is_pramossional'];

    public function findUserGet()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    protected static function booted()
    {
        static::created(function ($enquiry) {
            \DB::table('nsdc_status_history')->insert([
                'enquiry_id' => $enquiry->id,
                'status_id'  => $enquiry->status,
                'created_by' => auth()->id() ?? 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        static::updated(function ($enquiry) {
            if ($enquiry->isDirty('status')) {
                \DB::table('nsdc_status_history')->insert([
                    'enquiry_id' => $enquiry->id,
                    'status_id'  => $enquiry->status,
                    'created_by' => auth()->id() ?? 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }
}
