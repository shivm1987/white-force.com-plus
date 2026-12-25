<?php

namespace App\Imports;

use App\Models\Sheet;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SheetsImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    private $excel_id;
    private $softwareCategory;
    private $managerId;
    private $userId;
    public $importedCount = 0;
    public $duplicateCount = 0;
    public $skippedCount = 0;

    public function __construct($excel_id)
    {
        $this->excel_id = $excel_id;
        $this->softwareCategory = Auth::user()->software_category ?? 'onrole';
        $this->managerId = Auth::user()->parent_id ? Auth::user()->parent_id : 1;
        $this->userId = Auth::user()->id ?? 1;
    }

    public function getImportedCount()
    {
        return $this->importedCount ?? 0;
    }

    public function getDuplicateCount()
    {
        return $this->duplicateCount ?? 0;
    }

    public function __get($name)
    {
        if (isset($this->$name)) {
            return $this->$name;
        }
        return 0;
    }

    /**
     * Bulk process collection in high-speed chunks
     */
    public function collection(Collection $rows)
    {
        $records = [];
        $now = now()->toDateTimeString();

        foreach ($rows as $row) {
            $rawCandidateName = isset($row['candidate_name']) ? trim((string)$row['candidate_name']) : '';
            $rawCompany = isset($row['company_name']) ? trim((string)$row['company_name']) : '';
            $rawPosition = isset($row['position']) ? trim((string)$row['position']) : '';
            $rawLocation = isset($row['location']) ? trim((string)$row['location']) : '';
            $rawMobile = isset($row['mobile']) ? (string)$row['mobile'] : '';

            // Clean mobile number (strip non-digits)
            $cleanMobile = preg_replace('/[^0-9]/', '', $rawMobile);

            // Skip completely blank rows
            if (empty($rawCandidateName) && empty($cleanMobile) && empty($rawCompany) && empty($rawPosition)) {
                $this->skippedCount++;
                continue;
            }

            $standardMobile = strlen($cleanMobile) >= 10 ? substr($cleanMobile, -10) : $cleanMobile;

            $records[] = [
                'excel_id'          => $this->excel_id,
                'software_category' => $this->softwareCategory,
                'manager_id'        => $this->managerId,
                'created_by'        => $this->userId,
                'candidate_name'    => $rawCandidateName ?: null,
                'company_name'      => $rawCompany ?: null,
                'position'          => $rawPosition ?: null,
                'mobile'            => $standardMobile ?: null,
                'location'          => $rawLocation ?: null,
                'status'            => isset($row['status']) ? (string)$row['status'] : null,
                'reference'         => isset($row['reference']) ? (string)$row['reference'] : null,
                'feedback'          => isset($row['feedback']) ? (string)$row['feedback'] : null,
                'created_at'        => $now,
                'updated_at'        => $now,
            ];

            // Batch insert in memory chunks of 500 to keep SQL statements lightweight
            if (count($records) >= 500) {
                Sheet::insert($records);
                $this->importedCount += count($records);
                $records = [];
            }
        }

        // Insert any remaining records
        if (!empty($records)) {
            Sheet::insert($records);
            $this->importedCount += count($records);
            $records = [];
        }
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
