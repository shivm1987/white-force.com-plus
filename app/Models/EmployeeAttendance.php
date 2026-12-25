<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAttendance extends Model
{
    use HasFactory;
    protected $table = 'wf_employee_attendances';

    public function GetEmpMapping()
    {
        return $this->belongsTo(EmpMapping::class, 'employee_code', 'employee_code');
    }
    protected $fillable = ['employee_code', 'employee_name', 'attendance_date', 'status', 'full_days', 'half_days', 'late_in', 'early_out', 'final_status'];
}
