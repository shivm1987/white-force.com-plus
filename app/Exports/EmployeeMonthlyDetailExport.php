<?php

namespace App\Exports;

use App\Models\EmployeeAttendance;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Carbon\Carbon;

class EmployeeMonthlyDetailExport implements FromView
{
    protected $employeeCode;
    protected $month;
    protected $year;

    public function __construct($employeeCode, $month, $year)
    {
        $this->employeeCode = $employeeCode;
        $this->month = (int)$month;
        $this->year = (int)$year;
    }

    public function view(): View
    {
        // 1. Fetch all daily logs for the employee
        $records = EmployeeAttendance::where('employee_code', $this->employeeCode)
            ->where('month', $this->month)
            ->where('year', $this->year)
            ->orderBy('attendance_date')
            ->get();

        // 2. Fetch employee mapping details (dept/manager)
        $mapping = \DB::table('emp_mapping')
            ->where('employee_code', $this->employeeCode)
            ->first();

        // 3. Resolve employee name
        $employeeName = 'Employee ' . $this->employeeCode;
        if ($records->isNotEmpty()) {
            $employeeName = $records->first()->employee_name;
        } else {
            $profile = \DB::table('hh_employees')
                ->where('client_emp_code', $this->employeeCode)
                ->orWhere('emp_registration_code', $this->employeeCode)
                ->first();
            if ($profile) {
                $employeeName = $profile->name;
            }
        }

        // 4. Calculate monthly summary stats
        $totalPresent = 0;
        $fullDays = 0;
        $halfDays = 0;
        $lateDays = 0;
        $totalAbsent = 0;
        $totalWeekend = 0;

        foreach ($records as $row) {
            switch ($row->final_status) {
                case 'FD':
                    $fullDays++;
                    $totalPresent += 1.0;
                    break;
                case 'HD':
                    $halfDays++;
                    $totalPresent += 0.5;
                    $totalAbsent += 0.5;
                    break;
                case 'WO':
                    $totalWeekend++;
                    $totalPresent += 1.0;
                    break;
                case 'L':
                    $lateDays++;
                    $totalPresent += 1.0;
                    $fullDays++;
                    break;
                case 'A':
                    $totalAbsent += 1.0;
                    break;
            }
        }

        $totalMonthDays = Carbon::createFromDate($this->year, $this->month, 1)->daysInMonth;

        return view('essl_attendance.export_employee_monthly', [
            'records' => $records,
            'employeeName' => $employeeName,
            'employeeCode' => $this->employeeCode,
            'mapping' => $mapping,
            'month' => $this->month,
            'year' => $this->year,
            'totalMonthDays' => $totalMonthDays,
            'stats' => [
                'total_present' => $totalPresent,
                'full_days' => $fullDays,
                'half_days' => $halfDays,
                'late_days' => $lateDays,
                'total_absent' => $totalAbsent,
                'total_weekend' => $totalWeekend,
            ]
        ]);
    }
}
