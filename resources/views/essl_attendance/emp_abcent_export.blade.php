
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
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #f8fc06;color:red;">Employee Code</th>

            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #f8fc06;color:red;">Employee Name</th>

            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #f8fc06;color:red;">Department</th>

            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #f8fc06;color:red;">Manager</th>

            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #f8fc06;color:red;">Total Days</th>

            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #f8fc06;color:red;">Final Present</th>

            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #f8fc06;color:red;">Final Absent</th>
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #f8fc06;color:red;">Full Day Absent Dates</th>
            <th style="font-weight: 700;color:rgb(0, 0, 0);background-color: #f8fc06;color:red;">Half Day Absent Dates</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $row)
        <tr>
            <td style="font-weight: 500;color:rgb(0, 0, 0);" >{{ $row['employee_code'] }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);" >{{ $row['employee_name'] }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);" >{{ $row['department'] }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);" >{{ $row['manager'] }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);" >{{ $row['total_days'] }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);" >{{ $row['present_days'] }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);" >{{ $row['total_absent'] }}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);" >{!! str_replace(',', ",\n", $row['full_days']) !!}</td>
            <td style="font-weight: 500;color:rgb(0, 0, 0);" >{!! str_replace(',', ",\n", $row['half_days']) !!}</td>
        </tr>
        @endforeach
    </tbody>
</table>
