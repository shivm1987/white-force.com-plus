<?php

namespace App\Exports;

use App\Models\EmployeeAttendance;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ManualExcelAbsentSummaryExport implements FromView
{
    protected $employeeCodes;
    protected $month;
    protected $year;

    public function __construct(array $employeeCodes, $month, $year)
    {
        $this->employeeCodes = $employeeCodes;
        $this->month = $month;
        $this->year = $year;
    }

    public function view(): View
    {
        $rows = [];

        foreach ($this->employeeCodes as $code) {

            $records = EmployeeAttendance::where('employee_code', $code)
                ->where('month', $this->month)
                ->where('year', $this->year)
                ->whereIn('final_status', ['A', 'HD'])
                ->orderBy('attendance_date')
                ->get();

            $full = [];
            $half = [];

            foreach ($records as $r) {
                $day = date('j', strtotime($r->attendance_date));

                if ($r->final_status === 'A') {
                    $full[] = $day;
                }
                if ($r->final_status === 'HD') {
                    $half[] = $day;
                }
            }

            $rows[] = [
                'employee_code' => $code,
                'employee_name' => $records->first()->employee_name ?? '',
                'total_absent' => count($full) + (count($half) * 0.5),
                'full_days' => implode(', ', $full),
                'half_days' => implode(', ', $half),
            ];
        }

        return view('essl_attendance.emp_abcent_export', [
            'rows' => $rows
        ]);
    }
}
