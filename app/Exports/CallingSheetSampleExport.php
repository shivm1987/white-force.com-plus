<?php

namespace App\Exports;

use App\Models\Position;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class CallingSheetSampleExport
{
    public function generate()
    {
        $user = Auth::user();

        // 1. Fetch Dynamic Company Names
        $userPositions = Position::with('findClientGet')
            ->where('created_by', $user->id)
            ->get();

        $companies = $userPositions->map(fn($p) => trim($p->findClientGet->name ?? $p->clientname ?? ''))
            ->filter(fn($v) => $v !== '' && strtolower($v) !== 'not mentioned')
            ->unique()->values()->toArray();

        if (empty($companies)) {
            $companies = Client::where('created_by', $user->id)
                ->pluck('name')->filter()->unique()->values()->toArray();
        }

        if (empty($companies)) {
            $companies = Position::with('findClientGet')
                ->where('is_active', 1)
                ->limit(50)->get()
                ->map(fn($p) => trim($p->findClientGet->name ?? $p->clientname ?? ''))
                ->filter(fn($v) => $v !== '' && strtolower($v) !== 'not mentioned')
                ->unique()->values()->toArray();
        }

        // 2. Fetch Dynamic Positions
        $positions = $userPositions->pluck('position_name')
            ->filter(fn($v) => !empty($v))
            ->unique()->values()->toArray();

        if (empty($positions)) {
            $positions = Position::where('is_active', 1)
                ->limit(50)
                ->pluck('position_name')
                ->filter()->unique()->values()->toArray();
        }

        // 3. Fetch Dynamic Locations
        $locations = $userPositions->pluck('city')
            ->merge($userPositions->pluck('locations'))
            ->filter(fn($v) => !empty($v))
            ->unique()->values()->toArray();

        if (empty($locations)) {
            $locations = Position::whereNotNull('locations')
                ->limit(50)
                ->pluck('locations')
                ->filter()->unique()->values()->toArray();
        }

        // 4. Strictly 3 Backend Allowed Statuses
        $statuses = ['Interested', 'Not Interested', 'Call not connected'];

        // Create Spreadsheet
        $spreadsheet = new Spreadsheet();

        // Sheet 1: Main Calling Sheet Template
        $mainSheet = $spreadsheet->getActiveSheet();
        $mainSheet->setTitle('Calling Sheet');

        $headers = ['S.No', 'company_name', 'candidate_name', 'mobile', 'position', 'status', 'reference', 'location', 'feedback'];
        $mainSheet->fromArray([$headers], null, 'A1');

        // Style Headers (light red/pink background matching screenshot)
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F2DCDB'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];
        $mainSheet->getStyle('A1:I1')->applyFromArray($headerStyle);
        $mainSheet->getRowDimension(1)->setRowHeight(25);

        // Auto-fit column widths
        foreach (range('A', 'I') as $col) {
            $mainSheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Sheet 2: Hidden Lookup Reference Sheet
        $lookupSheet = new Worksheet($spreadsheet, 'LookupData');
        $spreadsheet->addSheet($lookupSheet);

        // Populate Companies
        $lookupSheet->setCellValue('A1', 'Companies');
        foreach ($companies as $idx => $val) {
            $lookupSheet->setCellValue('A' . ($idx + 2), $val);
        }

        // Populate Positions
        $lookupSheet->setCellValue('B1', 'Positions');
        foreach ($positions as $idx => $val) {
            $lookupSheet->setCellValue('B' . ($idx + 2), $val);
        }

        // Populate Statuses
        $lookupSheet->setCellValue('C1', 'Statuses');
        foreach ($statuses as $idx => $val) {
            $lookupSheet->setCellValue('C' . ($idx + 2), $val);
        }

        // Populate Locations
        $lookupSheet->setCellValue('D1', 'Locations');
        foreach ($locations as $idx => $val) {
            $lookupSheet->setCellValue('D' . ($idx + 2), $val);
        }

        // Hide Lookup Sheet
        $lookupSheet->setSheetState(Worksheet::SHEETSTATE_VERYHIDDEN);

        // Add DataValidation Dropdowns for rows 2..500
        $compMaxRow = max(2, count($companies) + 1);
        $posMaxRow = max(2, count($positions) + 1);
        $statMaxRow = max(2, count($statuses) + 1);
        $locMaxRow = max(2, count($locations) + 1);

        for ($row = 2; $row <= 300; $row++) {
            // Column B: company_name
            if (!empty($companies)) {
                $valComp = $mainSheet->getCell("B{$row}")->getDataValidation();
                $valComp->setType(DataValidation::TYPE_LIST);
                $valComp->setErrorStyle(DataValidation::STYLE_STOP);
                $valComp->setAllowBlank(true);
                $valComp->setShowDropDown(true);
                $valComp->setFormula1("LookupData!\$A\$2:\$A\${$compMaxRow}");
            }

            // Column E: position
            if (!empty($positions)) {
                $valPos = $mainSheet->getCell("E{$row}")->getDataValidation();
                $valPos->setType(DataValidation::TYPE_LIST);
                $valPos->setErrorStyle(DataValidation::STYLE_STOP);
                $valPos->setAllowBlank(true);
                $valPos->setShowDropDown(true);
                $valPos->setFormula1("LookupData!\$B\$2:\$B\${$posMaxRow}");
            }

            // Column F: status
            $valStat = $mainSheet->getCell("F{$row}")->getDataValidation();
            $valStat->setType(DataValidation::TYPE_LIST);
            $valStat->setErrorStyle(DataValidation::STYLE_STOP);
            $valStat->setAllowBlank(true);
            $valStat->setShowDropDown(true);
            $valStat->setFormula1("LookupData!\$C\$2:\$C\${$statMaxRow}");

            // Column H: location
            if (!empty($locations)) {
                $valLoc = $mainSheet->getCell("H{$row}")->getDataValidation();
                $valLoc->setType(DataValidation::TYPE_LIST);
                $valLoc->setErrorStyle(DataValidation::STYLE_STOP);
                $valLoc->setAllowBlank(true);
                $valLoc->setShowDropDown(true);
                $valLoc->setFormula1("LookupData!\$D\$2:\$D\${$locMaxRow}");
            }
        }

        return $spreadsheet;
    }
}
