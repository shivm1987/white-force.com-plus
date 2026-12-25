<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\EmpMapping;
use Illuminate\Support\Facades\DB;

class AttendanceCalculationService
{
    // =========================
    // HH:MM -> Minutes
    // =========================
    public function timeToMinutes($time)
    {
        if (!$time || !str_contains($time, ':')) {
            return 0;
        }

        [$h, $m] = explode(':', $time);

        return ((int) $h * 60) + (int) $m;
    }

    // =========================
    // Second Saturday
    // =========================
    public function isSecondSaturday($date)
    {
        $carbon = Carbon::parse($date);

        return $carbon->isSaturday()
            && $carbon->weekOfMonth == 2;
    }

    // =========================
    // Final Status Logic
    // =========================
    public function calculate($attendance, $employee = null, array $holidays = [])
    {
        $date = $attendance->attendance_date;

        // =========================
        // Holiday Check (H)
        // =========================
        if (!empty($holidays) && in_array($date, $holidays)) {
            return 'H';
        }

        $dayName = Carbon::parse($date)->format('l');

        // =========================
        // Weekly Off
        // =========================
        if (
            $employee &&
            $employee->weekly_off === $dayName
        ) {
            return 'WO';
        }

        // =========================
        // Sunday Rule
        // =========================
        if ($dayName === 'Sunday') {
            if (
                !$employee ||
                !$employee->working_sunday
            ) {
                return 'WO';
            }
        }

        // =========================
        // Single Punch Allowed
        // =========================
        if (
            $employee &&
            $employee->allow_single_punch
        ) {
            if (
                $attendance->in_time ||
                $attendance->out_time
            ) {
                return 'FD';
            }
        }

        // =========================
        // No Punch
        // =========================
        if (
            !$attendance->in_time &&
            !$attendance->out_time
        ) {
            return 'A';
        }

        // =========================
        // Missed Punch
        // =========================
        if (
            !$attendance->in_time ||
            !$attendance->out_time
        ) {
            return 'HD';
        }

        // =========================
        // Time Calculations
        // =========================
        $workedMinutes = $this->timeToMinutes(
            $attendance->total_hours
        );

        $punchInMinutes = $this->timeToMinutes(
            $attendance->in_time
        );

        // =========================
        // Second Saturday
        // =========================
        if ($this->isSecondSaturday($date)) {
            return ($workedMinutes >= 210)
                ? 'FD'
                : 'HD';
        }

        // ==================================================
        // CUSTOM EMPLOYEE FULL DAY HOURS (FMS etc.)
        // ==================================================
        if (
            $employee &&
            !is_null($employee->full_day_hours)
        ) {
            $requiredMinutes = (int) $employee->full_day_hours;

            // Full Day
            if ($workedMinutes >= $requiredMinutes) {
                return 'FD';
            }

            // Half Day (3 hrs to custom FD hrs)
            if (
                $workedMinutes >= 180 &&
                $workedMinutes < $requiredMinutes
            ) {
                return 'HD';
            }

            // Less than 3 hrs
            return 'A';
        }

        // =========================
        // Late Rule
        // =========================
        $applyLateRule = true;

        // If employee has shift timing
        if (
            $employee &&
            !empty($employee->shift_start)
        ) {
            $shiftStartMinutes = $this->timeToMinutes(
                date('H:i', strtotime($employee->shift_start))
            );

            // Skip late rule if shift starts after 11 AM
            if ($shiftStartMinutes >= (11 * 60)) {
                $applyLateRule = false;
            }
        }

        // Apply late rule only when allowed
        if ($applyLateRule) {
            // Late after 11:23
            if ($punchInMinutes > (11 * 60 + 23)) {
                return 'HD';
            }
        }

        // =========================
        // DEFAULT COMPANY POLICY
        // =========================

        // Full Day (8.5 hrs)
        if ($workedMinutes >= 510) {
            return 'FD';
        }

        // Late (8 to 8.5 hrs)
        if (
            $workedMinutes >= 480 &&
            $workedMinutes < 510
        ) {
            return 'L';
        }

        // Half Day
        if (
            $workedMinutes >= 210 &&
            $workedMinutes < 480
        ) {
            return 'HD';
        }

        // Absent
        return 'A';
    }

    public function applyContinuousAbsenceRule($month, $year)
    {
        $records = DB::table('wf_employee_attendances')
            ->where('month', (int)$month)
            ->where('year', (int)$year)
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('employee_code');

        $idsToMarkAbsent = [];

        foreach ($records as $employeeCode => $days) {

            $dates = $days->keyBy('attendance_date');

            foreach ($dates as $date => $row) {

                $carbon = Carbon::parse($date);

                if ($carbon->isSunday()) {

                    $sat = $carbon->copy()->subDay()->toDateString();
                    $mon = $carbon->copy()->addDay()->toDateString();

                    if (
                        isset($dates[$sat], $dates[$mon]) &&
                        $dates[$sat]->final_status === 'A' &&
                        $dates[$mon]->final_status === 'A'
                    ) {
                        $idsToMarkAbsent[] = $row->id;
                    }
                }
            }
        }

        if (!empty($idsToMarkAbsent)) {
            foreach (array_chunk($idsToMarkAbsent, 1000) as $chunkIds) {
                DB::table('wf_employee_attendances')
                    ->whereIn('id', $chunkIds)
                    ->update(['final_status' => 'A']);
            }
        }
    }
}
