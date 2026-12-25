<?php

namespace App\Imports;

use App\Models\NsdcCallingSheets;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Auth;

class NsdcCallingSheetImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */

    private $excel_id;

    public function __construct($excel_id)
    {
        $this->excel_id = $excel_id;
    }

    public function model(array $row)
    {
        if (empty($row['name']) && empty($row['contact']) && empty($row['status']) && empty($row['lead_type'])) {
            return null;
        }
        $sheet = new NsdcCallingSheets([
            'name' => $row['name'],
            'contact' => $row['contact'],
            'status' => $row['status'],
            'lead_type' => $row['lead_type'],
        ]);
        $sheet->manager_id = Auth::user()->parent_id ? Auth::user()->parent_id : 1;
        $sheet->created_by = Auth::user()->id;
        $sheet->software_category = Auth::user()->software_category ?? 'onrole';
        $sheet->excel_id = $this->excel_id;
        $data = [
            'name' => $row['name'],
            'contact' => $row['contact'],
            'status' => $row['status'],
            'lead_type' => $row['lead_type'],
        ];

        return $sheet;
    }
}
