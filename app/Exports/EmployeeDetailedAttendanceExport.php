<?php

namespace App\Exports;

use App\Models\EmployeeAttendance;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class EmployeeDetailedAttendanceExport implements FromView, WithEvents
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

        $filteredRecords = collect();

        foreach ($allRecords as $code => $empRecords) {
            $hasAttended = $empRecords->contains(function ($row) {
                return in_array($row->final_status, ['FD', 'HD', 'L', 'P'])
                    || (!empty($row->in_time) && $row->in_time !== '-')
                    || (!empty($row->out_time) && $row->out_time !== '-');
            });

            if ($hasAttended) {
                $filteredRecords = $filteredRecords->concat($empRecords);
            }
        }

        return view('essl_attendance.export_employee_detailed', [
            'records' => $filteredRecords,
            'month' => $this->month,
            'year' => $this->year,
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $sheet->getStyle('A1:G1')->getFont()->setBold(true);
                $sheet->getStyle('A1:G1')->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('4F81BD');
                $sheet->getStyle('A1:G1')->getFont()->getColor()->setARGB('FFFFFF');

                foreach (range('A', 'G') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
            },
        ];
    }
}
