<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Holiday;

class AttendancePolicyService
{
    public function markSundaysAsWO($month, $year)
    {
        DB::table('wf_employee_attendances')
            ->where('month', (int)$month)
            ->where('year', (int)$year)
            ->whereRaw('DAYOFWEEK(attendance_date) = 1')
            ->update(['final_status' => 'WO']);
    }

    public function markHolidays($month, $year)
    {
        $holidays = Holiday::where('month', (int)$month)
            ->where('year', (int)$year)
            ->pluck('holiday_date')
            ->toArray();

        if (!empty($holidays)) {
            DB::table('wf_employee_attendances')
                ->where('month', (int)$month)
                ->where('year', (int)$year)
                ->whereIn('attendance_date', $holidays)
                ->update(['final_status' => 'H']);
        }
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
