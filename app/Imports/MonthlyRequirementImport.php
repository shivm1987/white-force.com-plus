<?php

namespace App\Imports;

use App\Models\Client;
use App\Models\MonthlyPositionRequirement;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class MonthlyRequirementImport
{
    protected $importedCount = 0;
    protected $errors = [];

    public function import($filePath)
    {
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray(null, true, true, true);

        if (empty($rows) || count($rows) < 2) {
            $this->errors[] = "The uploaded file is empty or missing data rows.";
            return $this;
        }

        // Detect Header Row (Row 1)
        $headerRow = array_shift($rows);
        $headerMap = [];

        foreach ($headerRow as $colLetter => $headerText) {
            if (empty($headerText)) continue;
            $cleanHeader = strtolower(trim(preg_replace('/[^a-zA-Z0-9]/', '', (string)$headerText)));

            if (in_array($cleanHeader, ['sno', 'sno.', 'sno', 'srno', 's'])) {
                $headerMap['sno'] = $colLetter;
            } elseif (in_array($cleanHeader, ['month', 'monthname', 'reqmonth'])) {
                $headerMap['month'] = $colLetter;
            } elseif (in_array($cleanHeader, ['date', 'reqdate', 'entrydate'])) {
                $headerMap['date'] = $colLetter;
            } elseif (in_array($cleanHeader, ['companyname', 'company', 'clientname', 'client'])) {
                $headerMap['company_name'] = $colLetter;
            } elseif (in_array($cleanHeader, ['positionname', 'position', 'jobtitle', 'designation', 'role'])) {
                $headerMap['position_name'] = $colLetter;
            } elseif (in_array($cleanHeader, ['positioncount', 'count', 'openpositions', 'totalpositions'])) {
                $headerMap['position_count'] = $colLetter;
            } elseif (in_array($cleanHeader, ['positionclosed', 'closedposition', 'closedcount', 'closed'])) {
                $headerMap['position_closed'] = $colLetter;
            } elseif (in_array($cleanHeader, ['backlogposition', 'backlog', 'backlogcount'])) {
                $headerMap['backlog_position'] = $colLetter;
            }
        }

        $user = Auth::user();
        $userId = $user->id;
        $category = $user->software_category ?? 'onrole';

        $clientMap = Client::pluck('id', 'name')->toArray();

        $rowNum = 1;
        foreach ($rows as $row) {
            $rowNum++;

            // Extract values based on mapped column letters
            $monthVal = isset($headerMap['month']) ? trim((string)$row[$headerMap['month']]) : '';
            $dateValRaw = isset($headerMap['date']) ? $row[$headerMap['date']] : null;
            $companyVal = isset($headerMap['company_name']) ? trim((string)$row[$headerMap['company_name']]) : '';
            $positionVal = isset($headerMap['position_name']) ? trim((string)$row[$headerMap['position_name']]) : '';
            $countVal = isset($headerMap['position_count']) ? intval($row[$headerMap['position_count']]) : 0;
            $closedVal = isset($headerMap['position_closed']) ? intval($row[$headerMap['position_closed']]) : 0;
            $backlogVal = isset($headerMap['backlog_position']) ? intval($row[$headerMap['backlog_position']]) : 0;

            // Skip row if Company Name and Position Name are both empty
            if (empty($companyVal) && empty($positionVal)) {
                continue;
            }

            // Parse Date
            $parsedDate = null;
            if (!empty($dateValRaw)) {
                if (is_numeric($dateValRaw)) {
                    try {
                        $parsedDate = Carbon::instance(ExcelDate::excelToDateTimeObject($dateValRaw))->format('Y-m-d');
                    } catch (\Exception $e) {
                        $parsedDate = date('Y-m-d');
                    }
                } else {
                    try {
                        $parsedDate = Carbon::parse($dateValRaw)->format('Y-m-d');
                    } catch (\Exception $e) {
                        $parsedDate = date('Y-m-d');
                    }
                }
            }

            // Default month if missing
            if (empty($monthVal)) {
                $monthVal = $parsedDate ? date('F Y', strtotime($parsedDate)) : date('F Y');
            }

            // Client ID lookup by name match
            $clientId = null;
            if (!empty($companyVal)) {
                foreach ($clientMap as $cName => $cId) {
                    if (strcasecmp(trim($cName), trim($companyVal)) === 0) {
                        $clientId = $cId;
                        break;
                    }
                }
            }

            // Save Record
            MonthlyPositionRequirement::create([
                'user_id' => $userId,
                'software_category' => $category,
                'month' => $monthVal,
                'date' => $parsedDate ?: date('Y-m-d'),
                'company_name' => $companyVal,
                'client_id' => $clientId,
                'position_name' => $positionVal,
                'position_count' => max(0, $countVal),
                'position_closed' => max(0, $closedVal),
                'backlog_position' => max(0, $backlogVal),
            ]);

            $this->importedCount++;
        }

        return $this;
    }

    public function getImportedCount()
    {
        return $this->importedCount;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}
