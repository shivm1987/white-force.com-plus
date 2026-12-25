<?php

namespace App\Exports;

use App\Models\Client;
use App\Models\ClientAllotment;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MonthlyRequirementSampleExport
{
    public function generate()
    {
        $user = Auth::user();
        $userCategory = $user->software_category ?? 'onrole';

        // 1. Fetch Dynamic Allotted Clients for this Manager / User
        $userAndDescendants = array_merge([$user->id], $user->descendantIds($userCategory) ?? []);
        $allottedClientIds = ClientAllotment::whereIn('alloted_to', $userAndDescendants)
            ->pluck('client_id')
            ->filter()
            ->unique()
            ->toArray();

        $companies = [];
        if (!empty($allottedClientIds)) {
            $companies = Client::where(function($q) use ($allottedClientIds, $userAndDescendants) {
                    $q->whereIn('id', $allottedClientIds)
                      ->orWhereIn('created_by', $userAndDescendants);
                })
                ->where('software_category', $userCategory)
                ->where('is_active', 1)
                ->pluck('name')
                ->filter(fn($v) => !empty(trim($v)))
                ->unique()
                ->values()
                ->toArray();
        }

        // Fallback if no specific allotments found
        if (empty($companies)) {
            $companies = Client::where('software_category', $userCategory)
                ->where('is_active', 1)
                ->pluck('name')
                ->filter(fn($v) => !empty(trim($v)))
                ->unique()
                ->values()
                ->toArray();
        }

        // Create Spreadsheet
        $spreadsheet = new Spreadsheet();

        // Sheet 1: Main Template Sheet
        $mainSheet = $spreadsheet->getActiveSheet();
        $mainSheet->setTitle('Monthly Requirement');

        $headers = [
            'Sno',
            'Month',
            'Date',
            'Company Name',
            'Position Name',
            'Position Count',
            'PositionClosed',
            'Backlog Position'
        ];

        $mainSheet->fromArray([$headers], null, 'A1');

        // Style Header Row
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '27266E'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];
        $mainSheet->getStyle('A1:H1')->applyFromArray($headerStyle);
        $mainSheet->getRowDimension(1)->setRowHeight(28);

        // Pre-fill Sample Row 2
        $sampleCompany = !empty($companies) ? $companies[0] : 'Sample Client Ltd';
        $currentMonthStr = date('F Y');
        $currentDateStr = date('Y-m-d');
        $sampleRow = [
            1,
            $currentMonthStr,
            $currentDateStr,
            $sampleCompany,
            'HR Manager',
            10,
            3,
            7
        ];
        $mainSheet->fromArray([$sampleRow], null, 'A2');

        // Column Auto-fit Widths
        foreach (range('A', 'H') as $col) {
            $mainSheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Sheet 2: Hidden Lookup Reference Sheet for Dynamic Dropdowns
        $lookupSheet = new Worksheet($spreadsheet, 'LookupData');
        $spreadsheet->addSheet($lookupSheet);

        // Populate Companies Column A in Lookup Sheet
        $lookupSheet->setCellValue('A1', 'Allotted Companies');
        foreach ($companies as $idx => $val) {
            $lookupSheet->setCellValue('A' . ($idx + 2), $val);
        }

        // Hide Lookup Sheet
        $lookupSheet->setSheetState(Worksheet::SHEETSTATE_VERYHIDDEN);

        // Add DataValidation Dropdown for Company Name (Column D) for rows 2 to 300
        $compMaxRow = max(2, count($companies) + 1);
        for ($row = 2; $row <= 300; $row++) {
            if (!empty($companies)) {
                $valComp = $mainSheet->getCell("D{$row}")->getDataValidation();
                $valComp->setType(DataValidation::TYPE_LIST);
                $valComp->setErrorStyle(DataValidation::STYLE_STOP);
                $valComp->setAllowBlank(true);
                $valComp->setShowDropDown(true);
                $valComp->setFormula1("LookupData!\$A\$2:\$A\${$compMaxRow}");
            }
        }

        return $spreadsheet;
    }
}
