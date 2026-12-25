<style>

    .table thead th {
        text-align: center !important;
        font-size: 14px !important;
        font-weight: 700 !important;
    }

    .table tbody tr td {
        text-align: center !important;
        font-size: 14px !important;
        font-weight: 500 !important;
    }
</style>
<table>
    <thead>
        <tr>
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #97df6d;">Employee Name</th>
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #97df6d;">Employee Code</th>
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #97df6d;">Full Days</th>
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #97df6d;">Half Days</th>
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #97df6d;">Weekend</th>
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #97df6d;">Total Days</th>
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #97df6d;">Present Days (+WO)</th>
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #97df6d;">Absent Days</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $emp)
        <tr>
            <td style="font-weight: 500;color:rgb(0, 0, 0);">{{ $emp->employee_name }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);">{{ $emp->employee_code }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);">{{ $emp->full_days }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);">{{ $emp->half_days }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);">{{ $emp->total_weekend }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);">{{ $totalMonthDays }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);">{{ $emp->total_present }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);">{{ $emp->total_absent }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
