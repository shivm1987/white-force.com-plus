<?php

namespace App\Imports;
use App\Models\EmpMapping;
use Maatwebsite\Excel\Concerns\ToArray;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Shared\Date;
class EmpMappingImport implements ToArray
{
    // public function array(array $rows)
    // {
    //     foreach ($rows as $index => $row) {
    //         if ($index === 0) {
    //             continue;
    //         }
    //         if (!isset($row[0])) {
    //             continue;
    //         }
    //         EmpMapping::updateOrCreate(
    //             ['employee_code' => trim($row[0] ?? '')],
    //             [
    //                 'department' => $row[1] ?? null,
    //                 'manager' => $row[2] ?? null,
    //             ]
    //         );
    //     }
    // }

    public function array(array $rows)
    {
        $data = [];

        foreach ($rows as $index => $row) {
            if ($index === 0) {
                continue;
            }
            if (empty($row) || !isset($row[0])) {
                continue;
            }

            $employeeCode = trim($row[0]);
            if (
                !$employeeCode ||
                $employeeCode === '-' ||
                !is_numeric($employeeCode)
            ) {
                Log::warning("Invalid employee_code at row {$index}", $row);
                continue;
            }

            $data[] = [
                'employee_code' => (int) $employeeCode,
                'department' => trim($row[1] ?? ''),
                'manager' => trim($row[2] ?? ''),
                'weekly_off' => $row[3] ?? null,
                'working_sunday' => isset($row[4]) ? (int) $row[4] : 0,
                'allow_single_punch' => isset($row[5]) ? (int) $row[5] : 0,
                'shift_start' => $this->formatTime($row[6] ?? null),
                'shift_end' => $this->formatTime($row[7] ?? null),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        $data = collect($data)
            ->unique('employee_code')
            ->values()
            ->toArray();
        if (!empty($data)) {
            EmpMapping::upsert(
                $data,
                ['employee_code'],
                [
                    'department',
                    'manager',
                    'weekly_off',
                    'working_sunday',
                    'allow_single_punch',
                    'shift_start',
                    'shift_end',
                    'updated_at'
                ]
            );
        }
    }

    private function formatTime($value)
    {
        try {
            if (!$value)
                return null;
            if (is_numeric($value)) {
                return Date::excelToDateTimeObject($value)->format('H:i:s');
            }
            return Carbon::parse($value)->format('H:i:s');
        } catch (\Exception $e) {
            return null;
        }
    }
}
