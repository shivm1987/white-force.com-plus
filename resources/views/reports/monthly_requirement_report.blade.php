@extends('master.master')
@section('title', 'Monthly Position Requirement Report')
@section('content')

    <style>
        .metric-card-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #fff;
            height: 100%;
            min-height: 125px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 22px;
            z-index: 1;
        }

        .metric-card-wrapper::after {
            content: '';
            position: absolute;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            top: -40px;
            right: -40px;
            z-index: -1;
            transition: all 0.3s ease;
        }

        .metric-card-wrapper:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
        }

        .metric-card-wrapper:hover::after {
            transform: scale(1.15);
        }

        .bg-positions {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        }

        .bg-closed {
            background: linear-gradient(135deg, #10b981, #047857);
        }

        .bg-backlog {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .bg-companies {
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
        }

        .metric-card-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
        }

        .metric-card-value {
            font-size: 30px;
            font-weight: 800;
            line-height: 1;
            margin-top: 8px;
        }

        .metric-card-icon {
            position: absolute;
            bottom: 18px;
            right: 18px;
            font-size: 32px;
            opacity: 0.25;
        }

        .filter-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            padding: 22px;
            margin-bottom: 25px;
        }

        .table-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            padding: 22px;
            margin-bottom: 30px;
        }

        .form-control-custom {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 13.5px;
            font-weight: 500;
            color: #334155;
            height: auto;
        }

        .form-control-custom:focus {
            background-color: #fff;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        .custom-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border-bottom: 2px solid #e2e8f0;
        }

        .custom-table tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: #334155;
        }

        .badge-category {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 8px;
            border-radius: 50px;
        }

        .badge-onrole {
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .badge-offrole {
            background-color: #fdf2f8;
            color: #be185d;
            border: 1px solid #fbcfe8;
        }
    </style>

    <div class="content-body">
        <div class="container-fluid">

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert"
                    style="border-radius: 12px; background: #ecfdf5; color: #065f46;">
                    <strong><i class="fa fa-check-circle mr-1"></i> Success:</strong> {!! session('success') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert"
                    style="border-radius: 12px; background: #fef2f2; color: #991b1b;">
                    <strong><i class="fa fa-exclamation-triangle mr-1"></i> Error:</strong> {!! session('error') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Header Section -->
            <div class="row align-items-center mb-4">
                <div class="col-xl-6 col-lg-5 col-12">
                    <h3 class="text-black font-w800 mb-1" style="letter-spacing: -0.5px;">Monthly Position Requirement
                        Report</h3>
                    <p class="text-muted mb-0">Manager monthly requirement tracking, dynamic client excel import & closure
                        analytics.</p>
                </div>
                <div class="col-xl-6 col-lg-7 col-12 text-lg-right mt-3 mt-lg-0 d-flex flex-wrap justify-content-lg-end gap-2"
                    style="gap: 8px;">
                    <!-- Download Dynamic Sample -->
                    <a href="{{ route('monthly.requirement.download_sample') }}"
                        class="btn btn-outline-primary btn-rounded font-w600 shadow-sm"
                        title="Download Excel Template with Allotted Clients">
                        <i class="fa fa-download mr-1"></i> Excel Sample Template
                    </a>

                    <!-- Import Excel Modal Trigger -->
                    <button type="button" class="btn btn-success btn-rounded font-w600 shadow-sm text-white"
                        data-bs-toggle="modal" data-bs-target="#importExcelModal">
                        <i class="fa fa-file-excel-o mr-1"></i> Import Requirement Excel
                    </button>

                    <!-- Add Requirement Manually Trigger -->
                    <button type="button" class="btn btn-primary btn-rounded font-w600 shadow-sm" data-bs-toggle="modal"
                        data-bs-target="#addRequirementModal">
                        <i class="fa fa-plus-circle mr-1"></i> Add Entry
                    </button>

                    <!-- Export Report to Excel -->
                    <a href="{{ route('monthly.requirement.export', request()->all()) }}"
                        class="btn btn-dark btn-rounded font-w600 shadow-sm">
                        <i class="fa fa-file-text-o mr-1"></i> Export Report
                    </a>
                </div>
            </div>

            <!-- Summary Cards Row -->
            <div class="row mb-4">
                <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-positions">
                        <div class="metric-card-title">Total Target Positions</div>
                        <div class="metric-card-value">{{ number_format($totalPositions) }}</div>
                        <i class="fa fa-line-chart metric-card-icon"></i>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-closed">
                        <div class="metric-card-title">Total Closed Positions</div>
                        <div class="metric-card-value">{{ number_format($totalClosed) }}</div>
                        <i class="fa fa-check-circle metric-card-icon"></i>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-backlog">
                        <div class="metric-card-title">Backlog Positions</div>
                        <div class="metric-card-value">{{ number_format($totalBacklog) }}</div>
                        <i class="fa fa-clock-o metric-card-icon"></i>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-companies">
                        <div class="metric-card-title">Client Companies</div>
                        <div class="metric-card-value">{{ number_format($totalCompanies) }}</div>
                        <i class="fa fa-building metric-card-icon"></i>
                    </div>
                </div>
            </div>

            <!-- Filter Card -->
            <div class="filter-card">
                <form method="GET" action="{{ route('monthly.requirement.report') }}">
                    <div class="row align-items-end">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Select Parent</label>
                            <select name="parent_id" id="parent_id" class="form-control form-control-custom"
                                onchange="getChildRecruiters(this.value)">
                                <option value="">-- Select Parent --</option>
                                @foreach ($allParents as $role => $users)
                                    @if (count($users))
                                        <optgroup label="{{ $role }}">
                                            @foreach ($users as $id => $user)
                                                <option value="{{ $id }}"
                                                    {{ request('parent_id') == $id ? 'selected' : '' }}>{{ $user }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Select Child</label>
                            <select name="child_id" id="child_id" class="form-control form-control-custom">
                                <option value="0">All</option>
                                @if (!empty($dropdownChildren))
                                    @foreach ($dropdownChildren as $child)
                                        <option value="{{ $child->id }}"
                                            {{ request('child_id') == $child->id ? 'selected' : '' }}>{{ $child->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Company Name</label>
                            <input type="text" name="company_name" value="{{ request('company_name') }}"
                                placeholder="Search company..." class="form-control form-control-custom">
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Position Name</label>
                            <input type="text" name="position_name" value="{{ request('position_name') }}"
                                placeholder="Search position..." class="form-control form-control-custom">
                        </div>
                    </div>
                    <div class="row align-items-end mt-1">
                        <div class="col-md-2 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Month</label>
                            <input type="text" name="month" value="{{ request('month') }}"
                                placeholder="e.g. September 2026" class="form-control form-control-custom">
                        </div>
                        <div class="col-md-2 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Date From</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                class="form-control form-control-custom">
                        </div>
                        <div class="col-md-2 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Date To</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                class="form-control form-control-custom">
                        </div>
                        <div class="col-md-6 col-12 mb-3 d-flex justify-content-end gap-2" style="gap: 8px;">
                            <button type="submit" class="btn btn-primary btn-rounded px-4 font-w600"><i
                                    class="fa fa-filter mr-1"></i> Apply Filters</button>
                            <a href="{{ route('monthly.requirement.report') }}"
                                class="btn btn-light btn-rounded px-4 font-w600"><i class="fa fa-refresh mr-1"></i>
                                Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="table-card">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                    <h5 class="font-w700 text-black mb-0">Monthly Position Requirement Logs</h5>
                    <span class="text-muted font-w500" style="font-size: 13px;">Showing
                        {{ $requirements->firstItem() ?? 0 }} to {{ $requirements->lastItem() ?? 0 }} of
                        {{ $requirements->total() }} entries</span>
                </div>

                <div class="table-responsive">
                    <table class="table custom-table table-hover align-middle">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 60px;">Sno</th>
                                <th>Month</th>
                                <th>Date</th>
                                <th>Manager / User</th>
                                <th>Category</th>
                                <th>Company Name</th>
                                <th>Position Name</th>
                                <th class="text-center">Position Count</th>
                                <th class="text-center">Position Closed</th>
                                <th class="text-center">Backlog Position</th>
                                <th class="text-center" style="width: 110px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requirements as $index => $req)
                                <tr>
                                    <td class="text-center font-w700 text-muted">{{ $requirements->firstItem() + $index }}
                                    </td>
                                    <td><span class="font-w700 text-dark">{{ $req->month }}</span></td>
                                    <td>{{ $req->date ? date('d M Y', strtotime($req->date)) : '-' }}</td>
                                    <td>
                                        <div class="font-w700 text-dark">{{ $req->user->name ?? 'System' }}</div>
                                        <small class="text-muted">{{ strtoupper($req->user->role ?? '') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge-category badge-{{ strtolower($req->software_category) }}">
                                            {{ strtoupper($req->software_category) }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-primary">{{ $req->company_name }}</strong>
                                    </td>
                                    <td>
                                        <span class="font-w600 text-dark">{{ $req->position_name }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary text-white font-w700 px-3 py-2"
                                            style="font-size: 13px; border-radius: 8px;">
                                            {{ $req->position_count }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success text-white font-w700 px-3 py-2"
                                            style="font-size: 13px; border-radius: 8px;">
                                            {{ $req->position_closed }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark font-w700 px-3 py-2"
                                            style="font-size: 13px; border-radius: 8px;">
                                            {{ $req->backlog_position }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1" style="gap: 4px;">
                                            <!-- Edit Modal Trigger -->
                                            <button class="btn btn-xs btn-outline-info btn-rounded" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $req->id }}" title="Edit Requirement">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <!-- Delete Form -->
                                            <form method="POST"
                                                action="{{ route('monthly.requirement.destroy', $req->id) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this record?');"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-outline-danger btn-rounded"
                                                    title="Delete Record">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Edit Requirement Modal -->
                                        <div class="modal fade text-left" id="editModal{{ $req->id }}"
                                            tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content"
                                                    style="border-radius: 16px; border: none; overflow: hidden;">
                                                    <div class="modal-header"
                                                        style="background: linear-gradient(135deg, #27266e, #4e2657); color: #fff;">
                                                        <h5 class="modal-title font-w700 text-white"><i
                                                                class="fa fa-pencil-square-o mr-1"></i> Edit Monthly
                                                            Requirement</h5>
                                                        <button type="button" class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form method="POST"
                                                        action="{{ route('monthly.requirement.update', $req->id) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body p-4 bg-light">
                                                            <div class="mb-3">
                                                                <label class="form-label font-w600 text-dark">Month <span
                                                                        class="text-danger">*</span></label>
                                                                <input type="text" name="month"
                                                                    value="{{ $req->month }}"
                                                                    class="form-control form-control-custom" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label font-w600 text-dark">Date</label>
                                                                <input type="date" name="date"
                                                                    value="{{ $req->date }}"
                                                                    class="form-control form-control-custom">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label font-w600 text-dark">Company Name
                                                                    <span class="text-danger">*</span></label>
                                                                <input type="text" name="company_name"
                                                                    value="{{ $req->company_name }}"
                                                                    class="form-control form-control-custom" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label font-w600 text-dark">Position Name
                                                                    <span class="text-danger">*</span></label>
                                                                <input type="text" name="position_name"
                                                                    value="{{ $req->position_name }}"
                                                                    class="form-control form-control-custom" required>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-4 mb-3">
                                                                    <label class="form-label font-w600 text-dark">Position
                                                                        Count <span class="text-danger">*</span></label>
                                                                    <input type="number" name="position_count"
                                                                        value="{{ $req->position_count }}" min="0"
                                                                        class="form-control form-control-custom" required>
                                                                </div>
                                                                <div class="col-md-4 mb-3">
                                                                    <label class="form-label font-w600 text-dark">Position
                                                                        Closed</label>
                                                                    <input type="number" name="position_closed"
                                                                        value="{{ $req->position_closed }}"
                                                                        min="0"
                                                                        class="form-control form-control-custom">
                                                                </div>
                                                                <div class="col-md-4 mb-3">
                                                                    <label class="form-label font-w600 text-dark">Backlog
                                                                        Position</label>
                                                                    <input type="number" name="backlog_position"
                                                                        value="{{ $req->backlog_position }}"
                                                                        min="0"
                                                                        class="form-control form-control-custom">
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label font-w600 text-dark">Remarks /
                                                                    Notes</label>
                                                                <textarea name="remarks" rows="2" class="form-control form-control-custom">{{ $req->remarks }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-white p-3 justify-content-end">
                                                            <button type="button" class="btn btn-light btn-rounded px-4"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit"
                                                                class="btn btn-primary btn-rounded px-4"><i
                                                                    class="fa fa-save mr-1"></i> Save Changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fa fa-folder-open-o fa-3x mb-3 text-muted"
                                                style="opacity: 0.5;"></i>
                                            <h6 class="font-w600">No monthly position requirement records found.</h6>
                                            <p class="mb-0">Click <strong>Import Requirement Excel</strong> or
                                                <strong>Add Entry</strong> above to upload requirements.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-end mt-3">
                    {{ $requirements->links() }}
                </div>
            </div>

        </div>
    </div>

    <!-- Import Excel Modal -->
    <div class="modal fade" id="importExcelModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content"
                style="border-radius: 16px; border: none; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.2);">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #10b981, #047857); color: #fff; padding: 18px 24px;">
                    <h5 class="modal-title font-w700 text-white"><i class="fa fa-file-excel-o mr-1"></i> Import Monthly
                        Requirement Excel</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('monthly.requirement.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4 bg-light">
                        <!-- Instruction Alert -->
                        <div class="alert alert-info border-0 shadow-sm mb-4"
                            style="border-radius: 12px; background: #e0f2fe; color: #0369a1;">
                            <h6 class="font-w700 mb-1"><i class="fa fa-info-circle mr-1"></i> Excel Import Instructions:
                            </h6>
                            <ul class="mb-0 pl-3" style="font-size: 13px; line-height: 1.6;">
                                <li>Upload an <strong>.xlsx</strong> or <strong>.xls</strong> Excel file.</li>
                                <li>Headers required in Row 1: <code>Sno</code>, <code>Month</code>, <code>Date</code>,
                                    <code>Company Name</code>, <code>Position Name</code>, <code>Position Count</code>,
                                    <code>PositionClosed</code>, <code>Backlog Position</code>.</li>
                                <li>Download the pre-configured sample template with your allotted clients dropdown below.
                                </li>
                            </ul>
                        </div>

                        <div class="text-center mb-4">
                            <a href="{{ route('monthly.requirement.download_sample') }}"
                                class="btn btn-outline-success btn-rounded font-w600 px-4"
                                title="Download dynamic template with your allotted clients">
                                <i class="fa fa-download mr-1"></i> Download Dynamic Manager Sample Template (.xlsx)
                            </a>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label font-w700 text-dark">Select Excel File <span
                                    class="text-danger">*</span></label>
                            <input type="file" name="excel_file" accept=".xlsx, .xls, .csv"
                                class="form-control form-control-custom" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-white p-3 justify-content-end">
                        <button type="button" class="btn btn-light btn-rounded px-4"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success btn-rounded px-4 text-white"><i
                                class="fa fa-cloud-upload mr-1"></i> Upload & Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Requirement Modal -->
    <div class="modal fade" id="addRequirementModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content"
                style="border-radius: 16px; border: none; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.2);">
                <div class="modal-header"
                    style="background: linear-gradient(135deg, #27266e, #4e2657); color: #fff; padding: 18px 24px;">
                    <h5 class="modal-title font-w700 text-white"><i class="fa fa-plus-circle mr-1"></i> Add Monthly
                        Requirement</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('monthly.requirement.store') }}">
                    @csrf
                    <div class="modal-body p-4 bg-light">
                        <div class="mb-3">
                            <label class="form-label font-w600 text-dark">Month <span class="text-danger">*</span></label>
                            <input type="text" name="month" value="{{ date('F Y') }}"
                                placeholder="e.g. September 2026" class="form-control form-control-custom" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-w600 text-dark">Date</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}"
                                class="form-control form-control-custom">
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-w600 text-dark">Company Name / Client <span
                                    class="text-danger">*</span></label>
                            <select name="company_name" class="form-control form-control-custom" required>
                                <option value="">-- Select Allotted Client --</option>
                                @foreach ($allottedClients as $cli)
                                    <option value="{{ $cli->name }}">{{ $cli->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-w600 text-dark">Position Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="position_name" placeholder="e.g. HR Manager / Software Developer"
                                class="form-control form-control-custom" required>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label font-w600 text-dark">Position Count <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="position_count" value="0" min="0"
                                    class="form-control form-control-custom" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label font-w600 text-dark">Position Closed</label>
                                <input type="number" name="position_closed" value="0" min="0"
                                    class="form-control form-control-custom">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label font-w600 text-dark">Backlog Position</label>
                                <input type="number" name="backlog_position" value="0" min="0"
                                    class="form-control form-control-custom">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-w600 text-dark">Remarks / Notes</label>
                            <textarea name="remarks" rows="2" placeholder="Optional notes..." class="form-control form-control-custom"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-white p-3 justify-content-end">
                        <button type="button" class="btn btn-light btn-rounded px-4"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-rounded px-4"><i class="fa fa-save mr-1"></i>
                            Save Requirement</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function getChildRecruiters(id) {
            if (!id) {
                $('#child_id').html('<option value="0">All</option>');
                return;
            }
            $.ajax({
                type: 'POST',
                url: "{{ url('reports/get-user-child') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    parent_id: id,
                },
                success: function(response) {
                    $('#child_id').html(response);
                }
            });
        }
    </script>
@endsection
