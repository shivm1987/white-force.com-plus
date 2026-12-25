<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Models\Sheet;
use Illuminate\Support\Facades\Auth;

class CallingSheetImport implements ToModel, WithHeadingRow
{
    private $excel_id;
    private $softwareCategory;
    private $seenMobiles = [];
    public $importedCount = 0;
    public $duplicateCount = 0;
    public $skippedCount = 0;

    public function __construct($excel_id)
    {
        $this->excel_id = $excel_id;
        $this->softwareCategory = Auth::user()->software_category ?? 'onrole';
        $this->seenMobiles = [];
    }

    public function model(array $row)
    {
        $rawCandidateName = isset($row['candidate_name']) ? trim((string)$row['candidate_name']) : '';
        $rawCompany = isset($row['company_name']) ? trim((string)$row['company_name']) : '';
        $rawPosition = isset($row['position']) ? trim((string)$row['position']) : '';
        $rawLocation = isset($row['location']) ? trim((string)$row['location']) : '';
        $rawMobile = isset($row['mobile']) ? (string)$row['mobile'] : '';

        $cleanMobile = preg_replace('/[^0-9]/', '', $rawMobile);

        if (empty($rawCandidateName) && empty($cleanMobile) && empty($rawCompany) && empty($rawPosition)) {
            $this->skippedCount++;
            return null;
        }

        if (empty($cleanMobile)) {
            $this->skippedCount++;
            return null;
        }

        $standardMobile = strlen($cleanMobile) >= 10 ? substr($cleanMobile, -10) : $cleanMobile;

        // Skip duplicates in same file
        if (in_array($standardMobile, $this->seenMobiles)) {
            $this->duplicateCount++;
            return null;
        }

        // Skip duplicate candidates already in database
        $alreadyExists = Sheet::where('software_category', $this->softwareCategory)
            ->where(function ($query) use ($cleanMobile, $standardMobile) {
                $query->where('mobile', $cleanMobile)
                    ->orWhere('mobile', 'LIKE', '%' . $standardMobile);
            })
            ->exists();

        if ($alreadyExists) {
            $this->duplicateCount++;
            return null;
        }

        $this->seenMobiles[] = $standardMobile;

        $sheet = new Sheet([
            'company_name' => $rawCompany ?: null,
            'candidate_name' => $rawCandidateName ?: null,
            'mobile' => $standardMobile,
            'position' => $rawPosition ?: null,
            'status' => $row['status'] ?? null,
            'reference' => $row['reference'] ?? null,
            'location' => $rawLocation ?: null,
            'feedback' => $row['feedback'] ?? null,
        ]);
        $sheet->manager_id = Auth::user()->parent_id ? Auth::user()->parent_id : 1;
        $sheet->created_by = Auth::user()->id;
        $sheet->software_category = $this->softwareCategory;
        $sheet->excel_id = $this->excel_id;

        $this->importedCount++;
        return $sheet;
    }
}
