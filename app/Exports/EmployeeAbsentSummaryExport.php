<?php

namespace App\Exports;

use App\Models\EmployeeAttendance;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;


class EmployeeAbsentSummaryExport implements FromView, WithEvents
{
    protected $month;
    protected $year;
    protected $employeeCode;

    public function __construct($month, $year, $employeeCode = null)
    {
        $this->month = $month;
        $this->year = $year;
        $this->employeeCode = $employeeCode;
    }

    // public function view(): View
    // {
    //     $query = EmployeeAttendance::where('month', $this->month)
    //         ->where('year', $this->year)
    //         ->whereIn('final_status', ['A', 'HD']);

    //     if ($this->employeeCode) {
    //         $query->where('employee_code', $this->employeeCode);
    //     }

    //     $employees = $query->get()
    //         ->groupBy('employee_code')
    //         ->map(function ($rows) {

    //             $fullDayDates = [];
    //             $halfDayDates = [];
    //              $totalDays = [];
    //              $totalPresent = [];
    //             foreach ($rows as $row) {
    //                 $day = date('j', strtotime($row->attendance_date));

    //                 $totalDays[] = $day;
    //                 if ($row->final_status !== 'A' && $row->final_status !== 'HD') {
    //                     $totalPresent[] = $day;
    //                 }

    //                 if ($row->final_status === 'A') {
    //                     $fullDayDates[] = $day;
    //                 }

    //                 if ($row->final_status === 'HD') {
    //                     $halfDayDates[] = $day;
    //                 }


    //             }

    //             return [
    //                 'employee_code' => $rows->first()->employee_code,
    //                 'employee_name' => $rows->first()->employee_name,
    //                 'department' => $rows->first()->GetEmpMapping->department ?? '',
    //                 'manager' => $rows->first()->GetEmpMapping->manager ?? '',
    //                 'total_absent' => count($fullDayDates) + (count($halfDayDates) * 0.5),
    //                 'full_days' => implode(', ', $fullDayDates),
    //                 'half_days' => implode(', ', $halfDayDates),
    //                 'total_days' => count($totalDays),
    //                 'present_days' => count($totalPresent),
    //                 'absent_days' => count($totalDays) - count($totalPresent),
    //             ];
    //         });

    //     return view('essl_attendance.emp_abcent_export', [
    //         'employees' => $employees
    //     ]);
    // }
    public function view(): View
    {
        $query = EmployeeAttendance::where('month', $this->month)
            ->where('year', $this->year);
        if ($this->employeeCode) {
            $query->where('employee_code', $this->employeeCode);
        }
        $employees = $query->get()
            ->groupBy('employee_code')
            ->filter(function ($rows) {
                return $rows->contains(function ($row) {
                    return in_array($row->final_status, ['FD', 'HD', 'L', 'P'])
                        || (!empty($row->in_time) && $row->in_time !== '-')
                        || (!empty($row->out_time) && $row->out_time !== '-');
                });
            })
            ->map(function ($rows) {
                $fullDayDates = [];
                $halfDayDates = [];
                $totalDays = [];
                $totalPresent = [];
                foreach ($rows as $row) {
                    $day = date('j', strtotime($row->attendance_date));
                    $totalDays[] = $day;
                    if (in_array($row->final_status, ['FD', 'WO', 'L'])) {
                        $totalPresent[] = 1;
                    }
                    if ($row->final_status === 'HD') {
                        $totalPresent[] = 0.5;
                    }
                    if ($row->final_status === 'A') {
                        $fullDayDates[] = $day;
                    }
                    if ($row->final_status === 'HD') {
                        $halfDayDates[] = $day;
                    }
                }

                return [
                    'employee_code' => $rows->first()->employee_code,
                    'employee_name' => $rows->first()->employee_name,
                    'department' => $rows->first()->GetEmpMapping->department ?? '',
                    'manager' => $rows->first()->GetEmpMapping->manager ?? '',

                    'total_absent' => count($fullDayDates) + (count($halfDayDates) * 0.5),
                    'full_days' => implode(', ', $fullDayDates),
                    'half_days' => implode(', ', $halfDayDates),

                    'total_days' => count($totalDays),

                    'present_days' => array_sum($totalPresent),

                    'absent_days' => count($totalDays) - array_sum($totalPresent),
                ];
            })->sortBy('department')->values();

        return view('essl_attendance.emp_abcent_export', [
            'employees' => $employees
        ]);
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->freezePane('A2');
                foreach (range('A', 'I') as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
                }
                $sheet->getStyle('H:I')->getAlignment()->setWrapText(true);
                $sheet->getStyle('A:I')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A1:I1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12
                    ],
                    'fill' => [
                        'fillType' => 'solid',
                        'color' => ['rgb' => 'F8FC06']
                    ]
                ]);
            }
        ];
    }
}
