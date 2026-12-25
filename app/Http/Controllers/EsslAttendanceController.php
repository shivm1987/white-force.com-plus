<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmployeeAttendance;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EsslAttendanceImport;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Services\AttendancePolicyService;
use App\Exports\AttendanceSummaryExport;
use App\Exports\EmployeeAbsentSummaryExport;
use App\Imports\EmpMappingImport;
use App\Models\EmpMapping;
use App\Services\AttendanceCalculationService;
use App\Exports\EmployeeMonthlyDetailExport;
use App\Exports\EmployeeDetailedAttendanceExport;
use App\Exports\EmployeeEsslMatrixExport;
use Illuminate\Support\Facades\DB;
class EsslAttendanceController extends Controller
{
    // public function importEmployeeAttendance(Request $request)
    // {
    //     // ✅ SINGLE SOURCE OF TRUTH
    //     if ($request->filled('month_year')) {
    //         [$year, $month] = explode('-', $request->month_year);
    //     } else {
    //         $month = date('m');
    //         $year = date('Y');
    //     }

    //     $employeeName = $request->employee_name;

    //     // Month calculations
    //     $totalMonthDays = Carbon::createFromDate($year, $month, 1)->daysInMonth;

    //     $sundays = CarbonPeriod::create(
    //         Carbon::createFromDate($year, $month, 1),
    //         Carbon::createFromDate($year, $month, $totalMonthDays)
    //     )->filter(fn($date) => $date->isSunday())
    //         ->count();

    //     // Dropdown list
    //     $allEmployees = EmployeeAttendance::select('employee_name')
    //         ->where('month', $month)
    //         ->where('year', $year)
    //         ->distinct()
    //         ->orderBy('employee_name')
    //         ->get();

    //     // Summary
    //     $query = EmployeeAttendance::selectRaw("
    //         employee_code,
    //         employee_name,
    //         SUM(status = 'P') as total_present,
    //         SUM(status = 'A') as total_absent
    //     ")->where('month', $month)->where('year', $year);

    //     if (!empty($employeeName)) {
    //         $query->where('employee_name', $employeeName);
    //     }
    //     $employees = $query
    //         ->groupBy('employee_code', 'employee_name')
    //         ->orderBy('employee_name')
    //         ->paginate(10)
    //         ->withQueryString();

    //     return view('essl_attendance.import_employee_attendance', compact(
    //         'employees',
    //         'allEmployees',
    //         'month',
    //         'year',
    //         'totalMonthDays',
    //         'sundays'
    //     ));
    // }

    // public function importEmployeeAttendance(Request $request)
    // {
    //     // ✅ Month / Year (single source)
    //     if ($request->filled('month_year')) {
    //         [$year, $month] = explode('-', $request->month_year);
    //     } else {
    //         $month = date('m');
    //         $year = date('Y');
    //     }

    //     $employeeName = $request->employee_name;

    //     // -------------------------
    //     // Month calculations
    //     // -------------------------
    //     $totalMonthDays = Carbon::createFromDate($year, $month, 1)->daysInMonth;

    //     // Weekends (Saturday + Sunday)
    //     $weekends = CarbonPeriod::create(
    //         Carbon::createFromDate($year, $month, 1),
    //         Carbon::createFromDate($year, $month, $totalMonthDays)
    //     )->filter(fn($date) => $date->isSaturday() || $date->isSunday())
    //         ->count();

    //     // -------------------------
    //     // Dropdown Employees
    //     // -------------------------
    //     $allEmployees = EmployeeAttendance::select('employee_name')
    //         ->where('month', $month)
    //         ->where('year', $year)
    //         ->whereNotNull('employee_name')
    //         ->distinct()
    //         ->orderBy('employee_name')
    //         ->get();

    //     // -------------------------
    //     // FINAL STATUS BASED SUMMARY
    //     // -------------------------

    //     $query = EmployeeAttendance::selectRaw("
    //     employee_code,
    //     employee_name,
    //     -- Present (FD=1, HD=0.5, WO=1)
    //     SUM(
    //         CASE
    //             WHEN final_status = 'FD' THEN 1
    //             WHEN final_status = 'HD' THEN 0.5
    //             WHEN final_status = 'WO' THEN 1
    //             WHEN final_status = 'L' THEN 1
    //             ELSE 0
    //         END
    //     ) AS total_present,
    //           SUM(CASE
    //             WHEN final_status = 'FD' THEN 1
    //             WHEN final_status = 'L' THEN 1
    //             ELSE 0
    //         END ) AS full_days,
    //        SUM(final_status = 'HD') AS haf_days,
    //        SUM(final_status = 'L') AS full_days_late,
    //     -- Absent (A=1, HD=0.5)
    //     SUM(
    //         CASE
    //             WHEN final_status = 'A' THEN 1
    //             WHEN final_status = 'HD' THEN 0.5
    //             ELSE 0
    //         END
    //     ) AS total_absent,

    //     -- Weekend (WO only)
    //     SUM(final_status = 'WO') AS total_weekend
    // ")
    //         ->where('month', $month)
    //         ->where('year', $year);
    //     if (!empty($employeeName)) {
    //         $query->where('employee_name', $employeeName);
    //     }
    //     $employees = $query
    //         ->groupBy('employee_code', 'employee_name')
    //         ->orderBy('employee_name')
    //         ->paginate(10)
    //         ->withQueryString();
    //     return view('essl_attendance.import_employee_attendance', compact(
    //         'employees',
    //         'allEmployees',
    //         'month',
    //         'year',
    //         'totalMonthDays',
    //         'weekends'
    //     ));
    // }

    public function importEmployeeAttendance(Request $request)
    {
        // ✅ Month / Year (single source)
        if ($request->filled('month_year')) {
            [$year, $month] = explode('-', $request->month_year);
        } else {
            $month = date('m');
            $year = date('Y');
        }
        $employeeName = $request->employee_name;
        $employeeCode = $request->employee_code;
        $totalMonthDays = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        // Weekends (Saturday + Sunday)
        $weekends = CarbonPeriod::create(
            Carbon::createFromDate($year, $month, 1),
            Carbon::createFromDate($year, $month, $totalMonthDays)
        )->filter(fn($date) => $date->isSaturday() || $date->isSunday())
            ->count();

        $allEmployees = EmployeeAttendance::select('employee_name')
            ->where('month', $month)
            ->where('year', $year)
            ->whereNotNull('employee_name')
            ->distinct()
            ->orderBy('employee_name')
            ->get();

        $holidays = Holiday::where('month', (int)$month)
            ->where('year', (int)$year)
            ->orderBy('holiday_date')
            ->get();
        $totalHolidays = $holidays->count();

        $query = EmployeeAttendance::selectRaw("
        employee_code,
        employee_name,
        -- Present (FD=1, HD=0.5, WO=1, H=1, L=1)
        SUM(
            CASE
                WHEN final_status = 'FD' THEN 1
                WHEN final_status = 'HD' THEN 0.5
                WHEN final_status = 'WO' THEN 1
                WHEN final_status = 'H' THEN 1
                WHEN final_status = 'L' THEN 1
                ELSE 0
            END
        ) AS total_present,
        SUM(CASE
            WHEN final_status = 'FD' THEN 1
            WHEN final_status = 'L' THEN 1
            ELSE 0
        END ) AS full_days,
        SUM(final_status = 'HD') AS haf_days,
        SUM(final_status = 'L') AS full_days_late,
        SUM(final_status = 'H') AS total_holidays,
        -- Absent (A=1, HD=0.5)
        SUM(
            CASE
                WHEN final_status = 'A' THEN 1
                WHEN final_status = 'HD' THEN 0.5
                ELSE 0
            END
        ) AS total_absent,
        -- Weekend (WO only)
        SUM(final_status = 'WO') AS total_weekend
    ")
            ->where('month', $month)
            ->where('year', $year);
        if (!empty($employeeName)) {
            $query->where('employee_name', $employeeName);
        }
        if (!empty($employeeCode)) {
            $query->where('employee_code', $employeeCode);
        }
        $employees = $query
            ->groupBy('employee_code', 'employee_name')
            ->orderBy('employee_name')
            ->paginate(10)
            ->withQueryString();
        return view('essl_attendance.import_employee_attendance', compact(
            'employees',
            'allEmployees',
            'month',
            'year',
            'totalMonthDays',
            'weekends',
            'holidays',
            'totalHolidays'
        ));
    }
    public function importEmployeeAttendanceStore(
        Request $request,
        AttendancePolicyService $policyService
    ) {
        $request->validate([
            'attendance_file' => 'required|file|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new EsslAttendanceImport, $request->file('attendance_file'));
        $latest = \DB::table('wf_employee_attendances')
            ->orderBy('attendance_date', 'desc')
            ->first();
        if (!$latest) {
            return back()->with('error', 'No attendance data found after import');
        }
        $date = Carbon::parse($latest->attendance_date);
        $month = $date->month;
        $year = $date->year;
        $policyService->markSundaysAsWO($month, $year);
        $policyService->markHolidays($month, $year);
        $policyService->applyContinuousAbsenceRule($month, $year);
        return back()->with('success', 'Attendance imported & policies applied successfully');
    }

    public function employeeMonthlyAjax(Request $request)
    {
        $records = EmployeeAttendance::where('employee_code', $request->employee_code)
            ->where('month', $request->month)
            ->where('year', $request->year)
            ->orderBy('attendance_date')
            ->get();
        $holidaysMap = Holiday::where('month', (int)$request->month)
            ->where('year', (int)$request->year)
            ->pluck('holiday_name', 'holiday_date')
            ->toArray();

        return response()->json([
            'employee_name' => $records->first()->employee_name ?? '',
            'data' => $records,
            'holidays' => $holidaysMap
        ]);
    }

    public function exportAttendanceExcel(Request $request)
    {
        if ($request->filled('month_year')) {
            [$year, $month] = explode('-', $request->month_year);
        } else {
            $month = date('m');
            $year = date('Y');
        }

        $employeeName = $request->employee_name;

        return Excel::download(
            new AttendanceSummaryExport($month, $year, $employeeName),
            "Attendance_Summary_{$month}_{$year}.xlsx"
        );
    }

    public function exportAbsentSummary(Request $request)
    {
        if ($request->filled('month_year')) {
            $date = Carbon::createFromFormat('Y-m', $request->month_year);
            $month = $date->month;
            $year = $date->year;
        } else {
            $month = now()->month;
            $year = now()->year;
        }


        return Excel::download(
            new EmployeeAbsentSummaryExport($month, $year, $request->employee_code),
            "Absent_Summary_{$month}_{$year}.xlsx"
        );
    }

    public function exportDetailedAttendanceExcel(Request $request)
    {
        if ($request->filled('month_year')) {
            [$year, $month] = explode('-', $request->month_year);
        } else {
            $month = date('m');
            $year = date('Y');
        }

        $employeeCode = $request->employee_code;
        $employeeName = $request->employee_name;

        return Excel::download(
            new EmployeeDetailedAttendanceExport($month, $year, $employeeCode, $employeeName),
            "Employee_Detailed_Attendance_{$month}_{$year}.xlsx"
        );
    }

    public function exportEsslMatrixExcel(Request $request)
    {
        if ($request->filled('month_year')) {
            [$year, $month] = explode('-', $request->month_year);
        } else {
            $month = date('m');
            $year = date('Y');
        }

        $employeeCode = $request->employee_code;
        $employeeName = $request->employee_name;

        return Excel::download(
            new EmployeeEsslMatrixExport($month, $year, $employeeCode, $employeeName),
            "eSSL_Matrix_Attendance_{$month}_{$year}.xlsx"
        );
    }

    public function empMapping()
    {
        $mappings = EmpMapping::orderBy('employee_code')->paginate(20);
        return view('essl_attendance.emp_mapping', compact('mappings'));
    }
    public function uploadEmpMapping(Request $request)
    {
        $request->validate([
            'mapping_file' => 'required|file|mimes:xlsx,xls'
        ]);

        Excel::import(new EmpMappingImport, $request->file('mapping_file'));

        return back()->with('success', 'Employee Mapping Imported Successfully');
    }

    // public function recalculateAttendance(
    //     Request $request,
    //     AttendanceCalculationService $calcService
    // ) {
    //     [$year, $month] = explode('-', $request->month_year);
    //     $records = EmployeeAttendance::where('month', $month)
    //         ->where('year', $year)
    //         ->get();
    //     foreach ($records as $attendance) {
    //         $finalStatus = $calcService->calculate($attendance);
    //         $attendance->update([
    //             'final_status' => $finalStatus
    //         ]);
    //     }
    //     $calcService->applyContinuousAbsenceRule(
    //         $month,
    //         $year
    //     );
    //     return back()->with(
    //         'success',
    //         'Attendance recalculated successfully'
    //     );
    // }

    public function recalculateAttendance(
        Request $request,
        AttendanceCalculationService $calcService
    ) {
        set_time_limit(0);

        if ($request->filled('month_year')) {
            [$year, $month] = explode('-', $request->month_year);
        } else {
            $month = date('m');
            $year = date('Y');
        }

        // =========================
        // PRELOAD EMPLOYEES
        // =========================
        $employees = EmpMapping::where(function ($q) {
            $q->whereNotNull('weekly_off')
                ->orWhereNotNull('shift_start')
                ->orWhereNotNull('shift_end')
                ->orWhereNotNull('full_day_hours')
                ->orWhere('working_sunday', 1)
                ->orWhere('allow_single_punch', 1);
        })
            ->get()
            ->keyBy('employee_code');

        $holidayDates = Holiday::where('month', (int)$month)
            ->where('year', (int)$year)
            ->pluck('holiday_date')
            ->toArray();

        // =========================
        // PROCESS IN CHUNKS & ACCUMULATE UPDATES
        // =========================
        $statusUpdates = [];

        EmployeeAttendance::where('month', (int)$month)
            ->where('year', (int)$year)
            ->chunkById(1000, function ($records) use ($calcService, $employees, $holidayDates, &$statusUpdates) {

                foreach ($records as $attendance) {
                    $employee = $employees[$attendance->employee_code] ?? null;

                    $finalStatus = $calcService->calculate(
                        $attendance,
                        $employee,
                        $holidayDates
                    );

                    if ($attendance->final_status != $finalStatus) {
                        $statusUpdates[$finalStatus][] = $attendance->id;
                    }
                }
            });

        // =========================
        // BATCH UPDATE DATABASE
        // =========================
        foreach ($statusUpdates as $status => $ids) {
            if (!empty($ids)) {
                foreach (array_chunk($ids, 1000) as $chunkIds) {
                    DB::table('wf_employee_attendances')
                        ->whereIn('id', $chunkIds)
                        ->update([
                            'final_status' => $status
                        ]);
                }
            }
        }

        $calcService->applyContinuousAbsenceRule(
            (int)$month,
            (int)$year
        );

        return back()->with(
            'success',
            'Attendance recalculated successfully'
        );
    }

    // ==========================================
    // REPLICATED ESSL EXCEL RULES PRIVATE METHODS
    // ==========================================
    private function esslTimeToMinutes($time)
    {
        if (!$time || !str_contains($time, ':')) {
            return 0;
        }
        [$h, $m] = explode(':', $time);
        return ((int) $h * 60) + (int) $m;
    }

    private function esslIsSecondSaturday($date)
    {
        $carbon = Carbon::parse($date);
        return $carbon->isSaturday() && $carbon->weekOfMonth == 2;
    }

    private function esslCalculateFinalStatus($date, $inTime, $outTime, $totalHours)
    {
        // No punches at all
        if (!$inTime && !$outTime) {
            return 'A';
        }

        // Missed punch
        if (!$inTime || !$outTime) {
            return 'HD';
        }

        $workedMinutes = $this->esslTimeToMinutes($totalHours);
        $punchInMinutes = $this->esslTimeToMinutes($inTime);

        // Second Saturday rule
        if ($this->esslIsSecondSaturday($date)) {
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
            return 'FD';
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
    // private function esslCalculateFinalStatus($date, $inTime, $outTime, $totalHours)
    // {
    //     // No punches at all
    //     if (!$inTime && !$outTime) {
    //         return 'A';
    //     }

    //     // Missed punch
    //     if (!$inTime || !$outTime) {
    //         return 'HD';
    //     }

    //     $workedMinutes = $this->esslTimeToMinutes($totalHours);
    //     $punchInMinutes = $this->esslTimeToMinutes($inTime);
        
    //     // Second Saturday rule
    //     if ($this->esslIsSecondSaturday($date)) {
    //         return ($workedMinutes >= 210) ? 'FD' : 'HD'; // 3:30 hrs
    //     }

    //     if ($punchInMinutes > (11 * 60 + 23)) {
    //         return 'HD';
    //     }

    //     // Full Day: 8.5 hours or more
    //     if ($workedMinutes >= 510) {   // 8h 30m
    //         return 'FD';
    //     }

    //     // Late: between 8.0 and 8.5 hours
    //     if ($workedMinutes >= 479 && $workedMinutes < 510) {
    //         return 'L'; // Late
    //     }

    //     // Half Day: less than 8 hours
    //     if ($workedMinutes < 480 && $workedMinutes > 0) {
    //         return 'HD';
    //     }

    //     // Half day (3:30 hrs)
    //     if ($workedMinutes >= 210) {
    //         return 'HD';
    //     }

    //     return 'A';
    // }

    /**
     * Store biometric .dat attendance logs and apply ESSL policy rules.
     */
    public function importBiometricAttendanceStore(Request $request, AttendancePolicyService $policyService)
    {
        $request->validate([
            'biometric_file' => 'required|file'
        ]);

        $file = $request->file('biometric_file');
        $path = $file->getRealPath();

        // 1. Read file line by line
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (empty($lines)) {
            return back()->with('error', 'The uploaded biometric file is empty');
        }

        // 2. Parse punches from DAT file
        $punches = [];
        $monthYearCounts = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) {
                continue;
            }

            // Split line by whitespace, tab, or comma
            $parts = preg_split('/[\s,\t]+/', $line);
            if (count($parts) < 3) {
                continue;
            }

            $empCode = trim($parts[0]);
            $dateStr = trim($parts[1]); // Expected YYYY-MM-DD
            $timeStr = trim($parts[2]); // Expected HH:MM:SS

            // Validate date and time format
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr) && preg_match('/^\d{2}:\d{2}:\d{2}$/', $timeStr)) {
                $punches[$empCode][$dateStr][] = $timeStr;

                $monthYear = substr($dateStr, 0, 7); // YYYY-MM
                $monthYearCounts[$monthYear] = ($monthYearCounts[$monthYear] ?? 0) + 1;
            }
        }

        if (empty($punches)) {
            return back()->with('error', 'No valid punch records found in the file. Ensure layout is: EmployeeCode YYYY-MM-DD HH:MM:SS');
        }

        // 3. Determine the primary month and year of this import
        arsort($monthYearCounts);
        $primaryMonthYear = key($monthYearCounts); // e.g. "2026-06"
        [$year, $month] = explode('-', $primaryMonthYear);
        $monthVal = sprintf('%02d', $month);
        $yearVal = (string)$year;

        $totalMonthDays = Carbon::createFromDate($yearVal, $monthVal, 1)->daysInMonth;

        // 4. Get employee codes present in the file
        $allEmpCodes = array_keys($punches);

        // Load employee names for profile mapping
        $existingNames = \DB::table('wf_employee_attendances')
            ->whereNotNull('employee_name')
            ->select('employee_code', 'employee_name')
            ->distinct()
            ->get()
            ->pluck('employee_name', 'employee_code')
            ->toArray();

        $employeeNamesFromProfile = \DB::table('hh_employees')
            ->select('client_emp_code', 'emp_registration_code', 'name')
            ->get()
            ->flatMap(function ($emp) {
                $res = [];
                if (!empty($emp->client_emp_code)) {
                    $res[trim($emp->client_emp_code)] = $emp->name;
                }
                if (!empty($emp->emp_registration_code)) {
                    $res[trim($emp->emp_registration_code)] = $emp->name;
                }
                return $res;
            })
            ->toArray();

        // 5. Build records for all days of the month for all employees (filling absent days)
        $upsertData = [];
        foreach ($allEmpCodes as $empCode) {
            if (empty($empCode)) {
                continue;
            }

            $employeeName = $existingNames[$empCode] ?? ($employeeNamesFromProfile[$empCode] ?? 'Employee ' . $empCode);

            for ($day = 1; $day <= $totalMonthDays; $day++) {
                $date = sprintf('%04d-%02d-%02d', $yearVal, $monthVal, $day);
                
                $dayPunches = $punches[$empCode][$date] ?? [];
                
                $inTime = null;
                $outTime = null;
                $total = null;

                if (!empty($dayPunches)) {
                    sort($dayPunches);
                    $inTime = substr(reset($dayPunches), 0, 5); // Extract HH:MM

                    if (count($dayPunches) > 1) {
                        $outTime = substr(end($dayPunches), 0, 5); // Extract HH:MM

                        // Calculate worked hours duration
                        $inMin = $this->esslTimeToMinutes($inTime);
                        $outMin = $this->esslTimeToMinutes($outTime);
                        $diff = max(0, $outMin - $inMin);
                        $total = sprintf('%02d:%02d', floor($diff / 60), $diff % 60);
                    }
                }

                // Apply replicated Excel-parity status calculation
                $finalStatus = $this->esslCalculateFinalStatus($date, $inTime, $outTime, $total);

                $upsertData[] = [
                    'employee_code' => $empCode,
                    'attendance_date' => $date,
                    'employee_name' => $employeeName,
                    'status' => !empty($dayPunches) ? 'P' : 'A', // raw ESSL status
                    'final_status' => $finalStatus,              // policy-based
                    'in_time' => $inTime,
                    'out_time' => $outTime,
                    'total_hours' => $total,
                    'month' => (int)$monthVal,
                    'year' => (int)$yearVal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Perform bulk upsert in chunks of 500 records to be safe
        if (!empty($upsertData)) {
            foreach (array_chunk($upsertData, 500) as $chunk) {
                \DB::table('wf_employee_attendances')->upsert(
                    $chunk,
                    ['employee_code', 'attendance_date'],
                    ['employee_name', 'status', 'final_status', 'in_time', 'out_time', 'total_hours', 'month', 'year', 'updated_at']
                );
            }
        }

        // 6. Apply policy post-processing (Sundays as WO, continuous absences)
        $policyService->markSundaysAsWO((int)$monthVal, (int)$yearVal);
        $policyService->applyContinuousAbsenceRule((int)$monthVal, (int)$yearVal);

        return back()->with('success', "Biometric .dat log file for {$primaryMonthYear} successfully imported and policies applied.");
    }

    /**
     * Export user-wise detailed monthly attendance report to Excel.
     */
    public function exportUserAttendance(Request $request)
    {
        $request->validate([
            'employee_code' => 'required',
            'month_year' => 'required'
        ]);

        [$year, $month] = explode('-', $request->month_year);

        return Excel::download(
            new EmployeeMonthlyDetailExport($request->employee_code, $month, $year),
            "Attendance_Detail_{$request->employee_code}_{$month}_{$year}.xlsx"
        );
    }

    // ==========================================
    // HOLIDAY MANAGEMENT METHODS
    // ==========================================
    public function storeHoliday(Request $request, AttendancePolicyService $policyService)
    {
        $request->validate([
            'holiday_date' => 'required|date',
            'holiday_name' => 'required|string|max:255',
            'description'  => 'nullable|string',
        ]);

        $date = Carbon::parse($request->holiday_date);
        $month = (int) $date->month;
        $year = (int) $date->year;

        $holiday = Holiday::updateOrCreate(
            ['holiday_date' => $date->toDateString()],
            [
                'holiday_name' => $request->holiday_name,
                'month'        => $month,
                'year'         => $year,
                'description'  => $request->description,
                'created_by'   => \Illuminate\Support\Facades\Auth::id() ?? 1,
            ]
        );

        // Auto-mark Holiday for all attendance records on this date
        DB::table('wf_employee_attendances')
            ->where('attendance_date', $date->toDateString())
            ->update(['final_status' => 'H']);

        return back()->with('success', "Holiday '{$request->holiday_name}' added successfully for " . $date->format('d-M-Y') . " and applied to all employees.");
    }

    public function deleteHoliday($id, AttendanceCalculationService $calcService)
    {
        $holiday = Holiday::findOrFail($id);
        $date = $holiday->holiday_date;
        $month = (int) $holiday->month;
        $year = (int) $holiday->year;
        $name = $holiday->holiday_name;

        $holiday->delete();

        // Recalculate attendance for that specific date
        $remainingHolidays = Holiday::where('month', $month)
            ->where('year', $year)
            ->pluck('holiday_date')
            ->toArray();

        $employees = EmpMapping::get()->keyBy('employee_code');

        $records = EmployeeAttendance::where('attendance_date', $date)->get();
        foreach ($records as $att) {
            $emp = $employees[$att->employee_code] ?? null;
            $status = $calcService->calculate($att, $emp, $remainingHolidays);
            $att->update(['final_status' => $status]);
        }

        return back()->with('success', "Holiday '{$name}' deleted and attendance status restored.");
    }

    public function getHolidays(Request $request)
    {
        $month = $request->month ?? date('m');
        $year = $request->year ?? date('Y');

        $holidays = Holiday::where('month', (int)$month)
            ->where('year', (int)$year)
            ->orderBy('holiday_date')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $holidays
        ]);
    }
}
