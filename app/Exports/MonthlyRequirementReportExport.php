<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MonthlyRequirementReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $collection;
    protected $sno = 1;

    public function __construct($collection)
    {
        $this->collection = $collection;
    }

    public function collection()
    {
        return $this->collection;
    }

    public function headings(): array
    {
        return [
            'S.No',
            'Month',
            'Date',
            'Category',
            'Manager / User',
            'Company Name',
            'Position Name',
            'Position Count',
            'Position Closed',
            'Backlog Position',
            'Remarks'
        ];
    }

    public function map($row): array
    {
        return [
            $this->sno++,
            $row->month ?? '',
            $row->date ? date('d-m-Y', strtotime($row->date)) : '',
            strtoupper($row->software_category ?? ''),
            $row->user->name ?? 'N/A',
            $row->company_name ?? '',
            $row->position_name ?? '',
            (int) $row->position_count,
            (int) $row->position_closed,
            (int) $row->backlog_position,
            $row->remarks ?? ''
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '27266E']
                ]
            ],
        ];
    }
}
