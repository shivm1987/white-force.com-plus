<?php

namespace App\Exports;

use App\Models\EmployeeAttendance;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AttendanceSummaryExport implements FromView
{
    protected $month;
    protected $year;
    protected $employeeName;
    protected $totalMonthDays;

    public function __construct($month, $year, $employeeName = null)
    {
        $this->month = $month;
        $this->year = $year;
        $this->employeeName = $employeeName;
        $this->totalMonthDays = \Carbon\Carbon::createFromDate($year, $month, 1)->daysInMonth;
    }

    public function view(): View
    {
        $query = EmployeeAttendance::selectRaw("
            employee_code,
            employee_name,

            SUM(
                CASE
                    WHEN final_status = 'FD' THEN 1
                    WHEN final_status = 'HD' THEN 0.5
                    WHEN final_status = 'WO' THEN 1
                    WHEN final_status = 'H'  THEN 1
                    WHEN final_status = 'L'  THEN 1
                    ELSE 0
                END
            ) AS total_present,

            SUM(CASE WHEN final_status IN ('FD','L') THEN 1 ELSE 0 END) AS full_days,
            SUM(final_status = 'HD') AS half_days,

            SUM(
                CASE
                    WHEN final_status = 'A' THEN 1
                    WHEN final_status = 'HD' THEN 0.5
                    ELSE 0
                END
            ) AS total_absent,

            SUM(final_status = 'WO') AS total_weekend
        ")
            ->where('month', $this->month)
            ->where('year', $this->year);

        if (!empty($this->employeeName)) {
            $query->where('employee_name', $this->employeeName);
        }

        $employees = $query
            ->groupBy('employee_code', 'employee_name')
            ->havingRaw("SUM(CASE WHEN final_status IN ('FD','HD','L','P') OR (in_time IS NOT NULL AND in_time != '' AND in_time != '-') THEN 1 ELSE 0 END) > 0")
            ->orderBy('employee_name')
            ->get();

        return view('essl_attendance.export_attendance', [
            'employees' => $employees,
            'totalMonthDays' => $this->totalMonthDays,
            'month' => $this->month,
            'year' => $this->year,
        ]);
    }
}
