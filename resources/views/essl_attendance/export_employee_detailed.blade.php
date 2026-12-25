<table>
    <thead>
        <tr>
            <th style="font-weight: bold; background-color: #4F81BD; color: #FFFFFF; text-align: center;">Employee Code</th>
            <th style="font-weight: bold; background-color: #4F81BD; color: #FFFFFF; text-align: left;">Employee Name</th>
            <th style="font-weight: bold; background-color: #4F81BD; color: #FFFFFF; text-align: center;">Date</th>
            <th style="font-weight: bold; background-color: #4F81BD; color: #FFFFFF; text-align: center;">Punch In</th>
            <th style="font-weight: bold; background-color: #4F81BD; color: #FFFFFF; text-align: center;">Punch Out</th>
            <th style="font-weight: bold; background-color: #4F81BD; color: #FFFFFF; text-align: center;">Total Hours</th>
            <th style="font-weight: bold; background-color: #4F81BD; color: #FFFFFF; text-align: center;">Final Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($records as $row)
            <tr>
                <td style="text-align: center;">{{ $row->employee_code }}</td>
                <td style="text-align: left;">{{ $row->employee_name }}</td>
                <td style="text-align: center;">{{ $row->attendance_date }}</td>
                <td style="text-align: center;">{{ $row->in_time ?: '-' }}</td>
                <td style="text-align: center;">{{ $row->out_time ?: '-' }}</td>
                <td style="text-align: center;">{{ $row->total_hours ?: '-' }}</td>
                <td style="text-align: center;">{{ $row->final_status ?: '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
