@extends('master.master')
@section('title', 'Attendance Sheet')
@section('content')
    <style>
        .deznav .metismenu {
            padding-top: 25px;
            padding-bottom: 15px;
        }

        .table thead th {
            text-align: center !important;
            font-size: 14px !important;
        }

        .table tbody tr td {
            text-align: center !important;
            font-size: 14px !important;
        }

        .bg-purple {
            background-color: #7952b3 !important;
            color: #fff !important;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
                <div class="card col-12">
                    <div class="card-header d-sm-flex d-block">
                        <div class="col-3">
                            <h4 class="card-title mb-2">Attendance Sheet Upload:
                            </h4>
                        </div>
                        <div class="col-8 ">
                            <div class="row">
                                <div class="col-8">
                                    <div class="form-file">
                                        <form action="{{ route('attendance.import.store') }}" style="display:inline;"
                                            method="post" enctype="multipart/form-data" id="excelForm">
                                            @csrf
                                            <input type="file" class="form-file-input form-control"
                                                name="attendance_file" id="attendance_file" required>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <button type="submit" class="btn btn-info">+
                                        Import Attendance</button>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card col-12 border border-secondary"
                    style="border-style: dashed !important; background: rgba(0,0,0,0.01);">
                    <div class="card-header d-sm-flex d-block">
                        <div class="col-3">
                            <h4 class="card-title mb-2" style="color: #64748b;">Biometric .dat Log Upload:
                            </h4>
                        </div>
                        <div class="col-8">
                            <div class="row">
                                <div class="col-8">
                                    <div class="form-file">
                                        <form action="{{ route('attendance.import.biometric.store') }}"
                                            style="display:inline;" method="post" enctype="multipart/form-data"
                                            id="biometricForm">
                                            @csrf
                                            <input type="file" class="form-file-input form-control" name="biometric_file"
                                                id="biometric_file" accept=".dat,.txt,.log" required>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <button type="submit" class="btn btn-secondary">+
                                        Import Biometric Log</button>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card col-12">
                    <div class="card-header d-sm-flex d-block">
                        <div class="row col-12">
                            <form method="GET" class="row g-2 mb-3 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">Month</label>
                                    <input type="month" name="month_year"
                                        value="{{ request('month_year', $year . '-' . $month) }}" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Employee Code</label>
                                    <input type="number" name="employee_code" value="{{ request('employee_code') }}" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Employee Name</label>
                                    <select name="employee_name" class="form-control">
                                        <option value="">All Employees</option>
                                        @foreach ($allEmployees as $emp)
                                            <option value="{{ $emp->employee_name }}"
                                                {{ request('employee_name') == $emp->employee_name ? 'selected' : '' }}>
                                                {{ $emp->employee_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3" style="margin-bottom: 6px;">
                                    <button class="btn btn-primary w-100"><i class="fa fa-filter me-1"></i> Filter</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card col-12">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-0">Attendance Sheets</h4>
                        </div>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <!-- Manage Holidays Button -->
                            <button type="button" class="btn btn-danger text-white mb-2" data-bs-toggle="modal" data-bs-target="#holidayModal">
                                <i class="fa fa-calendar-check-o me-1"></i> Manage Holidays ({{ $totalHolidays ?? 0 }})
                            </button>

                            <a href="{{ route('attendance.recalculate', request()->query()) }}"
                                class="btn btn-secondary mb-2">
                                <i class="fa fa-refresh me-1"></i> Recalculate Attendance
                            </a>
                            <a href="{{ route('attendance.export.essl_matrix', request()->query()) }}"
                                class="btn btn-info text-white mb-2">
                                <i class="fa fa-table me-1"></i> Export Detailed Report
                            </a>
                            <a href="{{ route('attendance.export.absent.summary', request()->query()) }}"
                                class="btn btn-warning mb-2">
                                <i class="fa fa-file-excel-o me-1"></i> Export Absent Report
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="col-xl-12 col-lg-12">
                            <div class="table-responsive">
                                <div id="example_wrapper" class="dataTables_wrapper">
                                    @if (count($employees))
                                        <table class="table table-striped" style="min-width: 845px">
                                            <thead>
                                                <tr>
                                                    <th>Employee</th>
                                                    <th>Employee Code</th>
                                                    <th>Department</th>
                                                    <th>Manager</th>
                                                    <th>Full Days</th>
                                                    <th>Half Days</th>
                                                    <th>Weekend</th>
                                                    <th>Holidays</th>
                                                    <th>Total Days</th>
                                                    <th>Present Days (+W+H)</th>
                                                    <th>Absent Days</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($employees as $emp)
                                                    <tr>
                                                        <td class="fw-bold">{{ $emp->employee_name }}</td>
                                                        <td class="fw-bold">{{ $emp->employee_code }}</td>

                                                        <td class="fw-bold">
                                                            {{ $emp->GetEmpMapping->department ?? '' }}
                                                        </td>
                                                        <td class="fw-bold">{{ $emp->GetEmpMapping->manager ?? '' }}
                                                        </td>
                                                        <td class="fw-bold">
                                                            {{ $emp->full_days }}
                                                        </td>
                                                        <td class="fw-bold">
                                                            {{ $emp->haf_days }}
                                                        </td>
                                                        <td class="fw-bold">
                                                            {{ $emp->total_weekend }}
                                                        </td>
                                                        <td class="fw-bold">
                                                            <span class="badge bg-purple"
                                                                style="font-size: 14px; padding: 7px 12px; border-radius: 4px;">
                                                                {{ $emp->total_holidays ?? 0 }}
                                                            </span>
                                                        </td>
                                                        <td class="fw-bold">
                                                            <div class="badge badge-secondary"
                                                                style="font-size: 14px;padding-right: 15px;padding-left: 15px;padding-top: 9px;margin-right:1px;padding-bottom:9px;">
                                                                {{ $totalMonthDays }}</div>
                                                        </td>
                                                        <td class="fw-bold">
                                                            <div class="badge badge-success"
                                                                style="font-size: 14px;padding-right: 15px;padding-left: 15px;padding-top: 9px;margin-right:1px;padding-bottom:9px;"
                                                                title="FD + HD(0.5) + WO + H">
                                                                {{ $emp->total_present }}</div>
                                                        </td>

                                                        <td class="fw-bold">
                                                            <div class="badge badge-danger"
                                                                style="font-size: 14px;padding-right: 15px;padding-left: 15px;padding-top: 9px;margin-right:1px;padding-bottom:9px;">
                                                                {{ $emp->total_absent }}</div>
                                                        </td>

                                                        <td>
                                                            <div class="d-flex justify-content-center align-items-center"
                                                                style="gap: 6px;">
                                                                <button class="btn btn-sm btn-primary"
                                                                    onclick="viewAttendance('{{ $emp->employee_code }}')">
                                                                    View
                                                                </button>
                                                                <a href="{{ route('attendance.export.user', ['employee_code' => $emp->employee_code, 'month_year' => $year . '-' . $month]) }}"
                                                                    class="btn btn-sm btn-success text-white">
                                                                    Excel
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @else
                                        @include('master.404')
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center">
                    <div class="m-auto">{{ $employees->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- HOLIDAY MANAGEMENT MODAL -->
    <div class="modal fade" id="holidayModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title text-white">
                        <i class="fa fa-calendar-check-o me-2"></i> Holiday Management - Add / View Holidays
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Add Holiday Form -->
                    <div class="card border border-danger mb-4 shadow-sm">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 text-danger font-weight-bold"><i class="fa fa-plus-circle me-1"></i> Add Official Holiday</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('attendance.holiday.store') }}" method="POST">
                                @csrf
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-4">
                                        <label class="form-label font-weight-bold">Holiday Date <span class="text-danger">*</span></label>
                                        <input type="date" name="holiday_date" class="form-control"
                                            value="{{ request('month_year') ? request('month_year') . '-01' : date('Y-m-d') }}" required>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label font-weight-bold">Holiday / Festival Name <span class="text-danger">*</span></label>
                                        <input type="text" name="holiday_name" class="form-control" placeholder="e.g. Independence Day, Diwali, Ganesh Chaturthi" required>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="fa fa-check me-1"></i> Add & Apply
                                        </button>
                                    </div>
                                </div>
                                <small class="text-muted mt-2 d-block">
                                    <i class="fa fa-info-circle me-1 text-primary"></i> Adding a holiday will automatically mark that date as <strong>Paid Holiday (H)</strong> for all employees in this month.
                                </small>
                            </form>
                        </div>
                    </div>

                    <!-- Current Month Holidays List -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="font-weight-bold mb-0">Holidays for Filtered Month ({{ \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y') }}):</h6>
                        <small class="text-muted">Total: {{ !empty($holidays) ? $holidays->count() : 0 }} Holiday(s)</small>
                    </div>
                    @if(!empty($holidays) && $holidays->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped text-center align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Day</th>
                                        <th>Holiday Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($holidays as $idx => $h)
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td class="fw-bold">{{ date('d-M-Y', strtotime($h->holiday_date)) }}</td>
                                            <td><span class="badge bg-secondary">{{ date('l', strtotime($h->holiday_date)) }}</span></td>
                                            <td class="fw-bold text-danger">{{ $h->holiday_name }}</td>
                                            <td>
                                                <a href="{{ route('attendance.holiday.delete', $h->id) }}"
                                                    class="btn btn-xs btn-outline-danger"
                                                    onclick="return confirm('Are you sure you want to delete this holiday? Attendance will be restored.');">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-light border text-center py-4 text-muted mb-0">
                            <i class="fa fa-calendar-times-o fa-2x mb-2 d-block text-secondary"></i>
                            No holidays configured for {{ \Carbon\Carbon::createFromDate($year, $month, 1)->format('F Y') }}.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- DAY-WISE ATTENDANCE MODAL -->
    <div class="modal fade" id="attendanceModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background: #e17544;">
                    <h5 class="modal-title" id="modalTitle" style="color: white;"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="color: white;"></button>
                </div>

                <div class="modal-body">
                    <table class="table table-bordered text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>In</th>
                                <th>Out</th>
                                <th>Total</th>
                                <th>Final Status</th>
                            </tr>
                        </thead>
                        <tbody id="attendanceBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewAttendance(empCode) {
            let month = "{{ $month }}";
            let year = "{{ $year }}";

            fetch(`attendance/employee-monthly?employee_code=${empCode}&month=${month}&year=${year}`)
                .then(res => res.json())
                .then(res => {
                    document.getElementById('modalTitle').innerText =
                        res.employee_name + ' - {{ \Carbon\Carbon::create($year, $month)->format('F Y') }}';

                    let html = '';
                    let holidaysMap = res.holidays || {};

                    res.data.forEach(row => {
                        let date = new Date(row.attendance_date);
                        let cls = '';
                        if (row.final_status === 'A') cls = 'table-danger';
                        if (row.final_status === 'HD') cls = 'table-warning';
                        if (row.final_status === 'WO') cls = 'table-success';
                        if (row.final_status === 'H') cls = 'table-info';

                        let statusText = '';

                        if (row.final_status === 'FD') {
                            statusText = '<span class="badge bg-success">Present</span>';
                        } else if (row.final_status === 'A') {
                            statusText = '<span class="badge bg-danger">Absent</span>';
                        } else if (row.final_status === 'HD') {
                            statusText = '<span class="badge bg-warning text-dark">Half Day</span>';
                        } else if (row.final_status === 'WO') {
                            statusText = '<span class="badge bg-secondary">Weekend</span>';
                        } else if (row.final_status === 'H') {
                            let hName = holidaysMap[row.attendance_date] || 'Holiday';
                            statusText = `<span class="badge bg-purple"><i class="fa fa-star me-1"></i> Holiday (${hName})</span>`;
                        } else if (row.final_status === 'L') {
                            statusText = '<span class="badge bg-info text-white">Full Day Late</span>';
                        } else {
                            statusText = row.final_status ?? '';
                        }

                        html += `
            <tr class="${cls}">
                <td>
                    ${date.toLocaleDateString('en-IN', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                    })}
                </td>
                <td>${date.toLocaleString('en-IN', { weekday: 'long' })}</td>
                <td>${row.in_time ?? '-'}</td>
                <td>${row.out_time ?? '-'}</td>
                <td>${row.total_hours}</td>
                <td>${statusText}</td>
            </tr>
            `;
                    });

                    document.getElementById('attendanceBody').innerHTML = html;

                    new bootstrap.Modal(document.getElementById('attendanceModal')).show();
                });
        }
    </script>
@endsection
