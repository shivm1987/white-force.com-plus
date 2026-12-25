<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class NsdcCandidateSampleExport
{
    public function generate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('NSDC Candidates');

        $headers = [
            'Code',
            'Name',
            'eKYC Completed',
            'Email',
            'Mobile',
            'Gender',
            'Age',
            'Beneficiary ID Status',
            'State',
            'District',
            'City',
            'Address',
            'Pincode',
            'Profile Completion (Can be: Incomplete/Complete)',
            'Education Type',
            'Education Name'
        ];

        $sampleRow = [
            'WDGTC1295',
            'mr pratham p n',
            'No',
            'pnpratham@gmail.com',
            '7975129570',
            'Male',
            '20',
            'In Progress',
            'Karnataka',
            'Bengaluru Urban',
            'Valagerehalli Village',
            'valagerehalli village, mylasandra post, kengeri hobli, bangalore south, valagerehalli village, karnataka, bengaluru urban, 560060',
            '560060',
            'Complete',
            'Diploma',
            'ITI'
        ];

        $sheet->fromArray([$headers, $sampleRow], null, 'A1');

        // Header style
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E2EFDA'], // Soft Green tint
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];

        $sheet->getStyle('A1:P1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(25);
        $sheet->getRowDimension(2)->setRowHeight(22);

        // Auto-size columns
        foreach (range('A', 'P') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $spreadsheet;
    }
}
