<table>
    <thead>
        <tr>
            <th colspan="{{ $totalMonthDays + 1 }}" style="font-weight: bold; text-align: center;">
                {{ $startDateText }} To {{ $endDateText }}
            </th>
        </tr>
        <tr>
            <th colspan="5" style="font-weight: bold;">Company: Default</th>
            <th colspan="{{ $totalMonthDays - 4 }}" style="font-weight: bold; text-align: right;">Printed On : {{ date('M d Y H:i') }}</th>
        </tr>
        <tr><th></th></tr>
    </thead>
    <tbody>
        @foreach ($employeeBlocks as $emp)
            <tr>
                <td style="font-weight: bold;">Emp. Code:</td>
                <td style="font-weight: bold;">{{ $emp['code'] }}</td>
                <td style="font-weight: bold;">Emp. Name:</td>
                <td colspan="{{ $totalMonthDays - 2 }}" style="font-weight: bold;">{{ $emp['name'] }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; background-color: #E2EFDA; text-align: center;">Date</td>
                @for ($d = 1; $d <= $totalMonthDays; $d++)
                    <td style="font-weight: bold; background-color: #E2EFDA; text-align: center;">
                        {{ sprintf('%02d', $d) }}
                    </td>
                @endfor
            </tr>
            <tr>
                <td style="font-weight: bold; background-color: #F2F2F2; text-align: center;">Status</td>
                @for ($d = 1; $d <= $totalMonthDays; $d++)
                    <td style="font-weight: bold; background-color: #F2F2F2; text-align: center;">
                        {{ $emp['days'][$d]['status'] }}
                    </td>
                @endfor
            </tr>
            <tr>
                <td style="font-weight: bold; text-align: center;">InTime</td>
                @for ($d = 1; $d <= $totalMonthDays; $d++)
                    <td style="text-align: center;">{{ $emp['days'][$d]['in_time'] }}</td>
                @endfor
            </tr>
            <tr>
                <td style="font-weight: bold; text-align: center;">OutTime</td>
                @for ($d = 1; $d <= $totalMonthDays; $d++)
                    <td style="text-align: center;">{{ $emp['days'][$d]['out_time'] }}</td>
                @endfor
            </tr>
            <tr>
                <td style="font-weight: bold; text-align: center;">Total</td>
                @for ($d = 1; $d <= $totalMonthDays; $d++)
                    <td style="text-align: center;">{{ $emp['days'][$d]['total'] }}</td>
                @endfor
            </tr>
            <tr><td colspan="{{ $totalMonthDays + 1 }}"></td></tr>
        @endforeach
    </tbody>
</table>
