<table class="table table-bordered text-center">
    <thead class="table-dark">
        <tr>
            <th>Employee</th>
            <th>Total Days</th>
            <th>Present</th>
            <th>Absent</th>
            <th>Sundays</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $emp)
        <tr>
            <td>{{ $emp->employee_name }}</td>
            <td>{{ $totalMonthDays }}</td>
            <td class="text-success fw-bold">{{ $emp->total_present }}</td>
            <td class="text-danger fw-bold">{{ $emp->total_absent }}</td>
            <td>{{ $sundays }}</td>
            <td>
                <button class="btn btn-sm btn-primary"
                    onclick="viewAttendance('{{ $emp->employee_code }}')">
                    View
                </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
