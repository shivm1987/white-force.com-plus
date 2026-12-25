<table>
    <thead>
        <!-- Title and Header info -->
        <tr>
            <th colspan="6"
                style="font-size: 16px; font-weight: bold; text-align: center; background-color: #3b82f6; color: #ffffff;">
                Monthly Attendance Report - {{ \Carbon\Carbon::create($year, $month)->format('F Y') }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; background-color: #f1f5f9;">Employee Name:</th>
            <th colspan="4" style="text-align: left;">{{ $employeeName }}</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; background-color: #f1f5f9;">Employee Code:</th>
            <th colspan="4" style="text-align: left;">{{ $employeeCode }}</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; background-color: #f1f5f9;">Department:</th>
            <th colspan="4" style="text-align: left;">{{ $mapping->department ?? 'N/A' }}</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; background-color: #f1f5f9;">Manager:</th>
            <th colspan="4" style="text-align: left;">{{ $mapping->manager ?? 'N/A' }}</th>
        </tr>
        <tr>
            <th colspan="6"></th> <!-- Spacer row -->
        </tr>
        <!-- Main Data Table Headers -->
        <tr>
            <th style="font-weight: bold; text-align: center; background-color: #94a3b8; color: #ffffff; width: 15px;">
                Date</th>
            <th style="font-weight: bold; text-align: center; background-color: #94a3b8; color: #ffffff; width: 15px;">
                Day</th>
            <th style="font-weight: bold; text-align: center; background-color: #94a3b8; color: #ffffff; width: 12px;">
                Punch In</th>
            <th style="font-weight: bold; text-align: center; background-color: #94a3b8; color: #ffffff; width: 12px;">
                Punch Out</th>
            <th style="font-weight: bold; text-align: center; background-color: #94a3b8; color: #ffffff; width: 12px;">
                Total Hours</th>
            <th style="font-weight: bold; text-align: center; background-color: #94a3b8; color: #ffffff; width: 18px;">
                Final Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($records as $row)
            @php
                $dateObj = \Carbon\Carbon::parse($row->attendance_date);
                $dayName = $dateObj->format('l');

                // Set color highlights for statuses
                $statusColor = '';
                $statusText = '';
                switch ($row->final_status) {
                    case 'FD':
                        $statusText = 'Present';
                        break;
                    case 'HD':
                        $statusText = 'Half Day';
                        $statusColor = '#fef08a'; // Light yellow
                        break;
                    case 'WO':
                        $statusText = 'Weekend';
                        $statusColor = '#bbf7d0'; // Light green
                        break;
                    case 'L':
                        $statusText = 'Full Day Late';
                        $statusColor = '#fed7aa'; // Light orange
                        break;
                    case 'A':
                        $statusText = 'Absent';
                        $statusColor = '#fecaca'; // Light red
                        break;
                    default:
                        $statusText = $row->final_status ?? '';
                }
            @endphp
            <tr>
                <td style="text-align: center;">{{ $dateObj->format('d-M-Y') }}</td>
                <td style="text-align: center;">{{ $dayName }}</td>
                <td style="text-align: center;">{{ $row->in_time ?? '-' }}</td>
                <td style="text-align: center;">{{ $row->out_time ?? '-' }}</td>
                <td style="text-align: center;">{{ $row->total_hours ?? '-' }}</td>
                <td style="text-align: center; background-color: {{ $statusColor }}; font-weight: 500;">
                    {{ $statusText }}
                </td>
            </tr>
        @endforeach

        <tr>
            <th colspan="6"></th> <!-- Spacer row -->
        </tr>

        <!-- Summary Stats Block -->
        <tr>
            <th colspan="3" style="font-weight: bold; text-align: center; background-color: #e2e8f0;">Summary Metrics
            </th>
            <th colspan="3" style="font-weight: bold; text-align: center; background-color: #e2e8f0;">Days Count</th>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; background-color: #f8fafc;">Total Month Days:</td>
            <td colspan="3" style="text-align: center;">{{ $totalMonthDays }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; background-color: #f8fafc;">Present Days (+WO):</td>
            <td colspan="3" style="text-align: center; font-weight: bold; color: #16a34a;">
                {{ $stats['total_present'] }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; background-color: #f8fafc;">Full Days (Standard):</td>
            <td colspan="3" style="text-align: center;">{{ $stats['full_days'] - $stats['late_days'] }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; background-color: #f8fafc;">Full Days (Late Punches):</td>
            <td colspan="3" style="text-align: center;">{{ $stats['late_days'] }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; background-color: #f8fafc;">Half Days:</td>
            <td colspan="3" style="text-align: center;">{{ $stats['half_days'] }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; background-color: #f8fafc;">Weekends (WO):</td>
            <td colspan="3" style="text-align: center;">{{ $stats['total_weekend'] }}</td>
        </tr>
        <tr>
            <td colspan="3" style="font-weight: bold; background-color: #f8fafc;">Absent Days:</td>
            <td colspan="3" style="text-align: center; font-weight: bold; color: #dc2626;">
                {{ $stats['total_absent'] }}</td>
        </tr>
    </tbody>
</table>
