<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpMapping extends Model
{
    use HasFactory;
    protected $table = 'emp_mapping';
    protected $fillable = ['employee_code', 'department', 'manager', 'weekly_off', 'working_sunday', 'allow_single_punch', 'shift_start', 'shift_end', 'full_day_hours'];
}
