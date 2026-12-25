<?php

namespace App\Exports;

use App\Models\EmployeeAttendance;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon;

class EmployeeEsslMatrixExport implements FromView, WithEvents
{
    protected $month;
    protected $year;
    protected $employeeCode;
    protected $employeeName;

    public function __construct($month, $year, $employeeCode = null, $employeeName = null)
    {
        $this->month = (int) $month;
        $this->year = (int) $year;
        $this->employeeCode = $employeeCode;
        $this->employeeName = $employeeName;
    }

    public function view(): View
    {
        $totalMonthDays = Carbon::createFromDate($this->year, $this->month, 1)->daysInMonth;
        $startDateText = Carbon::createFromDate($this->year, $this->month, 1)->format('M d Y');
        $endDateText = Carbon::createFromDate($this->year, $this->month, $totalMonthDays)->format('M d Y');

        $query = EmployeeAttendance::select(
            'employee_code',
            'employee_name',
            'attendance_date',
            'in_time',
            'out_time',
            'total_hours',
            'final_status'
        )
            ->where('month', $this->month)
            ->where('year', $this->year);

        if (!empty($this->employeeCode)) {
            $query->where('employee_code', $this->employeeCode);
        }

        if (!empty($this->employeeName)) {
            $query->where('employee_name', $this->employeeName);
        }

        $allRecords = $query->orderBy('employee_code')
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('employee_code');

        $employeeBlocks = [];

        foreach ($allRecords as $code => $records) {
            // Exclude employees who did not attend even a single day in the month
            $hasAttended = $records->contains(function ($row) {
                return in_array($row->final_status, ['FD', 'HD', 'L', 'P'])
                    || (!empty($row->in_time) && $row->in_time !== '-')
                    || (!empty($row->out_time) && $row->out_time !== '-');
            });

            if (!$hasAttended) {
                continue;
            }

            $empName = $records->first()->employee_name ?? 'Employee ' . $code;
            $datesMap = $records->keyBy('attendance_date');

            $daysData = [];
            for ($d = 1; $d <= $totalMonthDays; $d++) {
                $dateStr = sprintf('%04d-%02d-%02d', $this->year, $this->month, $d);
                $row = $datesMap->get($dateStr);

                $status = $row ? ($row->final_status ?: 'A') : 'A';

                $inTime = '';
                if ($row && $row->in_time && $row->in_time !== '-') {
                    $inTime = (strlen($row->in_time) >= 5) ? substr($row->in_time, 0, 5) : $row->in_time;
                }

                $outTime = '';
                if ($row && $row->out_time && $row->out_time !== '-') {
                    $outTime = (strlen($row->out_time) >= 5) ? substr($row->out_time, 0, 5) : $row->out_time;
                }

                $total = ($row && $row->total_hours && $row->total_hours !== '-') ? $row->total_hours : '00:00';

                $daysData[$d] = [
                    'status' => $status,
                    'in_time' => $inTime,
                    'out_time' => $outTime,
                    'total' => $total,
                ];
            }

            $employeeBlocks[] = [
                'code' => $code,
                'name' => $empName,
                'days' => $daysData,
            ];
        }

        return view('essl_attendance.export_essl_matrix', [
            'employeeBlocks' => $employeeBlocks,
            'totalMonthDays' => $totalMonthDays,
            'startDateText' => $startDateText,
            'endDateText' => $endDateText,
            'month' => $this->month,
            'year' => $this->year,
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->setShowGridLines(true);
            },
        ];
    }
}
