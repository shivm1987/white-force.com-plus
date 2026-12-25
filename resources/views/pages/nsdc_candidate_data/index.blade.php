@extends('master.master')
@section('title', 'NSDC Candidate Data')
@section('content')

    <style>
        .nsdc-stat-card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: none;
        }

        .nsdc-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .nsdc-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .modern-table th {
            background-color: #f8fafc !important;
            color: #475569 !important;
            font-weight: 600 !important;
            font-size: 12px !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 14px !important;
            border-bottom: 2px solid #e2e8f0 !important;
            white-space: nowrap;
        }

        .modern-table td {
            padding: 12px 14px !important;
            vertical-align: middle !important;
            font-size: 13px !important;
            color: #1e293b;
            border-bottom: 1px solid #f1f5f9 !important;
        }

        .badge-soft-success {
            background-color: #dcfce7;
            color: #166534;
            font-weight: 600;
            border-radius: 6px;
            padding: 4px 8px;
        }

        .badge-soft-warning {
            background-color: #fef9c3;
            color: #854d0e;
            font-weight: 600;
            border-radius: 6px;
            padding: 4px 8px;
        }

        .badge-soft-danger {
            background-color: #fee2e2;
            color: #991b1b;
            font-weight: 600;
            border-radius: 6px;
            padding: 4px 8px;
        }

        .badge-soft-info {
            background-color: #e0f2fe;
            color: #075985;
            font-weight: 600;
            border-radius: 6px;
            padding: 4px 8px;
        }

        .badge-soft-purple {
            background-color: #f3e8ff;
            color: #6b21a8;
            font-weight: 600;
            border-radius: 6px;
            padding: 4px 8px;
        }
    </style>

    <div class="content-body">
        <div class="container-fluid">

            <!-- Alerts -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                    <i class="fa fa-check-circle fs-4 me-2"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                    <i class="fa fa-exclamation-triangle fs-4 me-2"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Header Section -->
            <div class="row mb-4">
                <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h3 class="font-w700 text-dark mb-1">
                            <i class="fa fa-graduation-cap text-primary me-2"></i>NSDC Candidate Data
                        </h3>
                        <p class="text-muted mb-0" style="font-size: 13px;">Manage, filter, and import NSDC registered
                            candidates directly from Excel.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ url('candidate-master/nsdc-candidate-data/sample-download') }}"
                            class="btn btn-outline-success d-flex align-items-center gap-2">
                            <i class="fa fa-download"></i>
                            <span>Download Sample Excel</span>
                        </a>
                        <button type="button" class="btn btn-primary d-flex align-items-center gap-2"
                            data-bs-toggle="modal" data-bs-target="#importExcelModal">
                            <i class="fa fa-file-excel-o"></i>
                            <span>Import Excel Data</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Metric Statistics Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
                    <div class="card nsdc-stat-card bg-white h-100">
                        <div class="card-body p-3 d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted"
                                    style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Total Candidates
                                </div>
                                <div class="fs-4 font-w700 text-dark mt-1">{{ number_format($totalCount) }}</div>
                            </div>
                            <div class="nsdc-stat-icon bg-primary-light text-primary">
                                <i class="fa fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
                    <div class="card nsdc-stat-card bg-white h-100">
                        <div class="card-body p-3 d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted"
                                    style="font-size: 12px; font-weight: 600; text-transform: uppercase;">eKYC Completed
                                </div>
                                <div class="fs-4 font-w700 text-success mt-1">{{ number_format($ekycCompletedCount) }}</div>
                            </div>
                            <div class="nsdc-stat-icon" style="background-color: #dcfce7; color: #166534;">
                                <i class="fa fa-id-card"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
                    <div class="card nsdc-stat-card bg-white h-100">
                        <div class="card-body p-3 d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted"
                                    style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Profile Completed
                                </div>
                                <div class="fs-4 font-w700 text-info mt-1">{{ number_format($profileCompletedCount) }}</div>
                            </div>
                            <div class="nsdc-stat-icon" style="background-color: #e0f2fe; color: #075985;">
                                <i class="fa fa-check-square-o"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 mb-3 mb-xl-0">
                    <div class="card nsdc-stat-card bg-white h-100">
                        <div class="card-body p-3 d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted"
                                    style="font-size: 12px; font-weight: 600; text-transform: uppercase;">Filtered Results
                                </div>
                                <div class="fs-4 font-w700 text-warning mt-1">{{ number_format($candidates->total()) }}
                                </div>
                            </div>
                            <div class="nsdc-stat-icon" style="background-color: #fef9c3; color: #854d0e;">
                                <i class="fa fa-filter"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Panel -->
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                    <h5 class="card-title font-w600 text-dark mb-0" style="font-size: 15px;">
                        <i class="fa fa-sliders me-2 text-primary"></i>Filter Candidates
                    </h5>
                </div>
                <div class="card-body pt-3 pb-3">
                    <form action="{{ url('candidate-master/nsdc-candidate-data') }}" method="GET">
                        <div class="row g-2">
                            <div class="col-md-3">
                                <label class="form-label text-muted small fw-bold mb-1">Search Keywords</label>
                                <input type="text" name="search" class="form-control form-control-sm"
                                    placeholder="Name, Mobile, Code, Email..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-muted small fw-bold mb-1">State</label>
                                <select name="state" class="form-control form-control-sm">
                                    <option value="">All States</option>
                                    @foreach ($distinctStates as $st)
                                        <option value="{{ $st }}"
                                            {{ request('state') == $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-muted small fw-bold mb-1">District / City</label>
                                <input type="text" name="district" class="form-control form-control-sm"
                                    placeholder="e.g. Bengaluru, Pune..." value="{{ request('district') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-muted small fw-bold mb-1">Education</label>
                                <select name="education_type" class="form-control form-control-sm">
                                    <option value="">All Education Types</option>
                                    @foreach ($distinctEduTypes as $edu)
                                        <option value="{{ $edu }}"
                                            {{ request('education_type') == $edu ? 'selected' : '' }}>{{ $edu }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label text-muted small fw-bold mb-1">User</label>
                                <select name="user" class="form-control form-control-sm">
                                    <option value="">All Education Types</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" @selected(request('user') == $user->id)>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label class="form-label text-muted small fw-bold mb-1">Gender</label>
                                <select name="gender" class="form-control form-control-sm">
                                    <option value="">All</option>
                                    <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male
                                    </option>
                                    <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end gap-1">
                                <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                    <i class="fa fa-search me-1"></i>Filter
                                </button>
                                <a href="{{ url('candidate-master/nsdc-candidate-data') }}"
                                    class="btn btn-light btn-sm text-muted" title="Reset Filters">
                                    <i class="fa fa-refresh"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Candidate Data Table Card -->
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div
                    class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="card-title font-w600 text-dark mb-0" style="font-size: 15px;">Candidate Records</h5>
                        <span class="badge bg-light text-dark border ms-2">Showing {{ $candidates->firstItem() ?? 0 }} -
                            {{ $candidates->lastItem() ?? 0 }} of {{ $candidates->total() }}</span>
                    </div>
                    <div id="bulkActionDiv" style="display: none;">
                        <button type="button" class="btn btn-danger btn-sm" onclick="performBulkDelete()">
                            <i class="fa fa-trash me-1"></i>Delete Selected (<span id="selectedCount">0</span>)
                        </button>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover modern-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 30px;">
                                        <input type="checkbox" id="selectAll" class="form-check-input"
                                            onclick="toggleSelectAll(this)">
                                    </th>
                                    <th>Candidate</th>
                                    <th>Contact Details</th>
                                    <th>eKYC & Status</th>
                                    <th>Location Info</th>
                                    <th>Education</th>
                                    <th>Creater Name</th>
                                    <th>Age / Gender</th>
                                    <th>Added Date</th>
                                    <th class="text-center" style="width: 60px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($candidates as $c)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="form-check-input row-checkbox"
                                                value="{{ $c->id }}" onclick="updateBulkState()">
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ ucwords($c->name ?? 'N/A') }}</div>
                                            @if ($c->code)
                                                <span class="badge-soft-info" style="font-size: 11px;">Code:
                                                    {{ $c->code }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-1 text-dark">
                                                <i class="fa fa-phone text-success" style="font-size: 11px;"></i>
                                                <span class="fw-semibold">{{ $c->mobile ?? 'N/A' }}</span>
                                            </div>
                                            @if ($c->email)
                                                <div class="text-muted small text-truncate" style="max-width: 180px;"
                                                    title="{{ $c->email }}">
                                                    <i class="fa fa-envelope-o text-muted me-1"
                                                        style="font-size: 11px;"></i>{{ $c->email }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="mb-1">
                                                @if (stripos($c->ekyc_completed ?? '', 'yes') !== false)
                                                    <span class="badge-soft-success"><i class="fa fa-check me-1"></i>eKYC:
                                                        Yes</span>
                                                @else
                                                    <span class="badge-soft-danger"><i class="fa fa-times me-1"></i>eKYC:
                                                        No</span>
                                                @endif
                                            </div>
                                            <div>
                                                @if (stripos($c->profile_completion ?? '', 'complete') !== false)
                                                    <span class="badge-soft-success">Profile: Complete</span>
                                                @else
                                                    <span class="badge-soft-warning">Profile:
                                                        {{ $c->profile_completion ?? 'Incomplete' }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $c->city ?? ($c->district ?? 'N/A') }}
                                            </div>
                                            <div class="text-muted small">{{ $c->state ?? '' }}
                                                {{ $c->pincode ? '(' . $c->pincode . ')' : '' }}</div>
                                            @if ($c->address)
                                                <small class="text-muted d-block text-truncate" style="max-width: 220px;"
                                                    title="{{ $c->address }}">{{ $c->address }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($c->education_type || $c->education_name)
                                                <span class="badge-soft-purple">{{ $c->education_type ?? '' }}</span>
                                                @if ($c->education_name)
                                                    <small class="d-block text-muted">{{ $c->education_name }}</small>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>{{ $c->user->name ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <div>{{ $c->gender ?? '-' }}</div>
                                            <small class="text-muted">{{ $c->age ? $c->age . ' Yrs' : '' }}</small>
                                        </td>
                                        <td>
                                            <span
                                                class="text-muted small">{{ $c->created_at ? $c->created_at->format('d M Y') : '-' }}</span>
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ url('candidate-master/nsdc-candidate-data/' . $c->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this candidate record?');"
                                                style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-xs p-1"
                                                    title="Delete">
                                                    <i class="fa fa-trash-o"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <div class="py-4">
                                                <i class="fa fa-folder-open-o text-muted"
                                                    style="font-size: 48px; opacity: 0.5;"></i>
                                                <h5 class="text-muted mt-3">No NSDC Candidate Records Found</h5>
                                                <p class="text-muted small mb-3">Upload an Excel sheet or refine your
                                                    filter search.</p>
                                                <button type="button" class="btn btn-primary btn-sm"
                                                    data-bs-toggle="modal" data-bs-target="#importExcelModal">
                                                    <i class="fa fa-upload me-1"></i>Import Excel
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                @if ($candidates->hasPages())
                    <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Showing {{ $candidates->firstItem() }} to {{ $candidates->lastItem() }} of
                            {{ $candidates->total() }} entries
                        </div>
                        <div>
                            {{ $candidates->links() }}
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Modal: Import Excel -->
    <div class="modal fade" id="importExcelModal" tabindex="-1" aria-labelledby="importExcelModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white font-w600" id="importExcelModalLabel">
                        <i class="fa fa-file-excel-o me-2"></i>Import NSDC Candidates Excel
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form action="{{ url('candidate-master/nsdc-candidate-data/import') }}" method="POST"
                    enctype="multipart/form-data" id="importForm">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center gap-2"
                            style="font-size: 13px;">
                            <i class="fa fa-info-circle fs-5"></i>
                            <div>High-speed batch processing enabled. Handles large files smoothly without timeout.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Select Excel / CSV File <span
                                    class="text-danger">*</span></label>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                            <small class="text-muted">Supported formats: .xlsx, .xls, .csv (Max: 50MB)</small>
                        </div>

                        <div class="p-3 bg-light rounded mb-2" style="font-size: 12px;">
                            <strong class="text-dark d-block mb-1">Expected Excel Columns:</strong>
                            <span class="text-muted">Code, Name, eKYC Completed, Email, Mobile, Gender, Age, Beneficiary ID
                                Status, State, District, City, Address, Pincode, Profile Completion, Education Type,
                                Education Name</span>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm" id="btnUploadSubmit">
                            <i class="fa fa-upload me-1"></i>Start High-Speed Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bulk Delete Form -->
    <form id="bulkDeleteForm" action="{{ url('candidate-master/nsdc-candidate-data/bulk-delete') }}" method="POST"
        style="display: none;">
        @csrf
        <input type="hidden" name="ids" id="bulkIdsInput">
    </form>

    <script>
        function toggleSelectAll(master) {
            var checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(function(cb) {
                cb.checked = master.checked;
            });
            updateBulkState();
        }

        function updateBulkState() {
            var selected = document.querySelectorAll('.row-checkbox:checked');
            var bulkDiv = document.getElementById('bulkActionDiv');
            var countSpan = document.getElementById('selectedCount');

            if (selected.length > 0) {
                bulkDiv.style.display = 'block';
                countSpan.innerText = selected.length;
            } else {
                bulkDiv.style.display = 'none';
                document.getElementById('selectAll').checked = false;
            }
        }

        function performBulkDelete() {
            var selected = document.querySelectorAll('.row-checkbox:checked');
            if (selected.length === 0) return;

            if (confirm('Are you sure you want to delete ' + selected.length + ' selected candidate record(s)?')) {
                var ids = Array.from(selected).map(function(cb) {
                    return cb.value;
                }).join(',');
                document.getElementById('bulkIdsInput').value = ids;
                document.getElementById('bulkDeleteForm').submit();
            }
        }

        document.getElementById('importForm').addEventListener('submit', function() {
            var btn = document.getElementById('btnUploadSubmit');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i>Importing Data...';
        });
    </script>

@endsection
