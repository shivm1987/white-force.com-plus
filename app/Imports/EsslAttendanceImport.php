<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToArray;
use Carbon\Carbon;
// class EsslAttendanceImport implements ToArray
// {
//     public function array(array $rows)
//     {
//         // -------------------------
// // Month & Year (SAFE)
// // -------------------------
//         $dateRow = collect($rows)->first(function ($row) {
//             return str_contains(implode(' ', $row), 'To');
//         });

//         $dateText = implode(' ', array_filter($dateRow ?? []));

//         preg_match('/([A-Za-z]{3})\s+\d+\s+(\d{4})\s+To\s+[A-Za-z]{3}\s+\d+\s+\d{4}/', $dateText, $m);

//         $month = isset($m[1]) ? date('m', strtotime($m[1])) : null;
//         $year = $m[2] ?? null;

//         if (!$month || !$year) {
//             throw new \Exception('Invalid month/year in attendance sheet');
//         }




//         // -------------------------
//         // 2️⃣ Days Row (1 St, 2 S ...)
//         // -------------------------
//         $daysRow = collect($rows)->first(function ($row) {
//             return isset($row[0]) && trim($row[0]) === 'Days';
//         });

//         if (!$daysRow) {
//             throw new \Exception('Days row not found');
//         }

//         // -------------------------
//         // 3️⃣ Find all Emp Code rows
//         // -------------------------
//         $empIndexes = [];

//         foreach ($rows as $i => $row) {
//             if (str_contains(implode(' ', $row), 'Emp. Code')) {
//                 $empIndexes[] = $i;
//             }
//         }

//         // -------------------------
//         // 4️⃣ Loop Each Employee
//         // -------------------------
//         foreach ($empIndexes as $index) {

//             $empRow = $rows[$index] ?? [];
//             $statusRow = $rows[$index + 1] ?? [];
//             $inRow = $rows[$index + 2] ?? [];
//             $outRow = $rows[$index + 3] ?? [];
//             $totalRow = $rows[$index + 4] ?? [];

//             // ---- Employee Code & Name
//             $empText = implode(' ', array_filter($empRow));

//             preg_match('/Emp\. Code:\s*(\d+)/', $empText, $codeMatch);
//             preg_match('/Emp\. Name:\s*([A-Za-z\s]+)/', $empText, $nameMatch);

//             $employeeCode = $codeMatch[1] ?? null;
//             $employeeName = trim($nameMatch[1] ?? '');

//             if (!$employeeCode) {
//                 continue;
//             }

//             // -------------------------
//             // 5️⃣ Day-wise Attendance
//             // -------------------------
//             foreach ($daysRow as $col => $dayText) {

//                 if (!preg_match('/^\d+/', $dayText, $d)) {
//                     continue;
//                 }

//                 $day = (int) $d[0];

//                 \DB::table('wf_employee_attendances')->updateOrInsert(
//                     [
//                         'employee_code' => $employeeCode,
//                         'attendance_date' => sprintf('%s-%s-%02d', $year, $month, $day),
//                     ],
//                     [
//                         'employee_name' => $employeeName,
//                         'status' => $statusRow[$col] ?? null,
//                         'in_time' => $inRow[$col] ?? null,
//                         'out_time' => $outRow[$col] ?? null,
//                         'total_hours' => $totalRow[$col] ?? null,
//                         'month' => $month,
//                         'year' => $year,
//                         'created_at' => now(),
//                     ]
//                 );
//             }
//         }
//     }

//     private function timeToMinutes($time)
//     {
//         if (!$time || !str_contains($time, ':')) {
//             return 0;
//         }
//         [$h, $m] = explode(':', $time);
//         return ((int) $h * 60) + (int) $m;
//     }

//     private function isSecondSaturday($date)
//     {
//         $carbon = Carbon::parse($date);
//         return $carbon->isSaturday() && $carbon->weekOfMonth == 2;
//     }
//     private function calculateFinalStatus($date, $inTime, $outTime, $totalHours)
//     {
//         // Absent if no punches at all
//         if (!$inTime && !$outTime) {
//             return 'A';
//         }

//         $workedMinutes = $this->timeToMinutes($totalHours);
//         $punchInMinutes = $this->timeToMinutes($inTime);

//         // Rule 4: Missed punch
//         if (!$inTime || !$outTime) {
//             return 'HD';
//         }

//         // Rule 5: Second Saturday
//         if ($this->isSecondSaturday($date)) {
//             return ($workedMinutes >= 225) ? 'FD' : 'HD'; // 3:45 = 225 min
//         }

//         // Rule 2: Late punch-in
//         if ($punchInMinutes > (11 * 60 + 22)) {
//             return 'HD';
//         }

//         // Rule 1 & 3: Working hours
//         if ($workedMinutes >= 480) { // 8 hours
//             return 'FD';
//         }

//         if ($workedMinutes >= 220) { // 3:40 hrs
//             return 'HD';
//         }

//         return 'A';
//     }

// }



class EsslAttendanceImport implements ToArray
{
    // =========================
    // Helper: HH:MM → minutes
    // =========================
    private function timeToMinutes($time)
    {
        if (!$time || !str_contains($time, ':')) {
            return 0;
        }
        [$h, $m] = explode(':', $time);
        return ((int) $h * 60) + (int) $m;
    }

    // =========================
    // Helper: Second Saturday
    // =========================
    private function isSecondSaturday($date)
    {
        $carbon = Carbon::parse($date);
        return $carbon->isSaturday() && $carbon->weekOfMonth == 2;
    }

    // =========================
    // Company Policy Logic
    // =========================
    // private function calculateFinalStatus($date, $inTime, $outTime, $totalHours)
    // {
    //     // No punches at all
    //     if (!$inTime && !$outTime) {
    //         return 'A';
    //     }

    //     // Missed punch
    //     if (!$inTime || !$outTime) {
    //         return 'HD';
    //     }

    //     $workedMinutes = $this->timeToMinutes($totalHours);
    //     $punchInMinutes = $this->timeToMinutes($inTime);
    //     // Second Saturday rule
    //     if ($this->isSecondSaturday($date)) {
    //         return ($workedMinutes >= 210) ? 'FD' : 'HD'; // 3:30 hrs
    //     }

    //     if ($punchInMinutes > (11 * 60 + 23)) {
    //         return 'HD';
    //     }

    //     // ✅ Full Day: 8.5 hours or more
    //     if ($workedMinutes >= 510) {   // 8h 30m
    //         return 'FD';
    //     }

    //     // ⚠️ Late: between 8.0 and 8.5 hours
    //     if ($workedMinutes >= 479 && $workedMinutes < 510) {
    //         return 'L'; // Late
    //     }

    //     // ⛔ Half Day: less than 8 hours
    //     if ($workedMinutes < 480 && $workedMinutes > 0) {
    //         return 'HD';
    //     }

    //     // Half day (3:30 hrs)
    //     if ($workedMinutes >= 210) {
    //         return 'HD';
    //     }

    //     return 'A';
    // }

    private function calculateFinalStatus($date, $inTime, $outTime, $totalHours)
    {
        // No punches at all
        if (!$inTime && !$outTime) {
            return 'A';
        }

        // Missed punch
        if (!$inTime || !$outTime) {
            return 'HD';
        }

        $workedMinutes = $this->timeToMinutes($totalHours);
        $punchInMinutes = $this->timeToMinutes($inTime);

        // Second Saturday rule
        if ($this->isSecondSaturday($date)) {
            return ($workedMinutes >= 210) ? 'FD' : 'HD'; // 3:30 hrs
        }

        // Less than 3 hours = Absent
        if ($workedMinutes < 180) {
            return 'A'; // Less than 3 hrs
        }

        // Late punch-in after 11:23 AM = Half Day
        if ($punchInMinutes > (11 * 60 + 23)) {
            return 'HD';
        }

        // Full Day: 8:30 hrs or more
        if ($workedMinutes >= 510) {
            return 'FD'; // 8h 30m
        }

        // Late: 8:00 hrs to less than 8:30 hrs
        if ($workedMinutes >= 479 && $workedMinutes < 510) {
            return 'L';
        }

        // Half Day: 3:00 hrs to less than 8:00 hrs
        if ($workedMinutes >= 180 && $workedMinutes < 480) {
            return 'HD';
        }

        return 'A';
    }

    public function markSundaysAsWO($month, $year)
    {
        \DB::table('wf_employee_attendances')
            ->where('month', $month)
            ->where('year', $year)
            ->whereRaw('DAYOFWEEK(attendance_date) = 1') // Sunday
            ->update(['final_status' => 'WO']);
    }

    // =========================
    // MAIN IMPORT METHOD
    // =========================
    public function array(array $rows)
    {
        // -------------------------
        // Month & Year
        // -------------------------
        $dateRow = collect($rows)->first(
            fn($row) =>
            str_contains(implode(' ', $row), 'To')
        );

        $dateText = implode(' ', array_filter($dateRow ?? []));
        preg_match('/([A-Za-z]{3})\s+\d+\s+(\d{4})\s+To/', $dateText, $m);

        $month = isset($m[1]) ? date('m', strtotime($m[1])) : null;
        $year = $m[2] ?? null;

        if (!$month || !$year) {
            throw new \Exception('Invalid month/year in attendance sheet');
        }

        // -------------------------
        // Days Row
        // -------------------------
        $daysRow = collect($rows)->first(
            fn($row) =>
            isset($row[0]) && trim($row[0]) === 'Days'
        );

        if (!$daysRow) {
            throw new \Exception('Days row not found');
        }

        // -------------------------
        // Employee Blocks
        // -------------------------
        $empIndexes = [];
        foreach ($rows as $i => $row) {
            if (str_contains(implode(' ', $row), 'Emp. Code')) {
                $empIndexes[] = $i;
            }
        }

        // -------------------------
        // Loop Employees with Bulk Upsert
        // -------------------------
        $now = now();
        $batchData = [];

        foreach ($empIndexes as $index) {

            $empRow = $rows[$index] ?? [];
            $statusRow = $rows[$index + 1] ?? [];
            $inRow = $rows[$index + 2] ?? [];
            $outRow = $rows[$index + 3] ?? [];
            $totalRow = $rows[$index + 4] ?? [];

            $empText = implode(' ', array_filter($empRow));
            preg_match('/Emp\. Code:\s*(\d+)/', $empText, $codeMatch);
            preg_match('/Emp\. Name:\s*([A-Za-z\s]+)/', $empText, $nameMatch);

            $employeeCode = $codeMatch[1] ?? null;
            $employeeName = trim($nameMatch[1] ?? '');

            if (!$employeeCode) {
                continue;
            }

            // -------------------------
            // Day-wise Attendance
            // -------------------------
            foreach ($daysRow as $col => $dayText) {

                if (!preg_match('/^\d+/', $dayText, $d)) {
                    continue;
                }

                $day = (int) $d[0];
                $date = sprintf('%04d-%02d-%02d', $year, $month, $day);

                $inTime = $inRow[$col] ?? null;
                $outTime = $outRow[$col] ?? null;
                $total = $totalRow[$col] ?? null;

                $finalStatus = $this->calculateFinalStatus(
                    $date,
                    $inTime,
                    $outTime,
                    $total
                );

                $batchData[] = [
                    'employee_code' => $employeeCode,
                    'employee_name' => $employeeName,
                    'attendance_date' => $date,
                    'status' => $statusRow[$col] ?? null,
                    'final_status' => $finalStatus,
                    'in_time' => $inTime,
                    'out_time' => $outTime,
                    'total_hours' => $total,
                    'month' => (int) $month,
                    'year' => (int) $year,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (count($batchData) >= 500) {
                    \DB::table('wf_employee_attendances')->upsert(
                        $batchData,
                        ['employee_code', 'attendance_date'],
                        ['employee_name', 'status', 'final_status', 'in_time', 'out_time', 'total_hours', 'month', 'year', 'updated_at']
                    );
                    $batchData = [];
                }
            }
        }

        if (!empty($batchData)) {
            \DB::table('wf_employee_attendances')->upsert(
                $batchData,
                ['employee_code', 'attendance_date'],
                ['employee_name', 'status', 'final_status', 'in_time', 'out_time', 'total_hours', 'month', 'year', 'updated_at']
            );
        }
    }



}
