<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

class EmployeeCodeImport implements ToArray
{
    public array $employeeCodes = [];

    public function array(array $rows)
    {
        foreach ($rows as $index => $row) {
            if ($index === 0)
                continue; // skip header

            if (!empty($row[1])) {
                $this->employeeCodes[] = trim($row[1]);
            }
        }
    }
}
