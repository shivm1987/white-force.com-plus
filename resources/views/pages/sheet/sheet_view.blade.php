@extends('master.master')
@section('title', 'Calling Sheet Candidates')
@section('content')

    <style>
        .deznav .metismenu {
            padding-top: 25px;
            padding-bottom: 15px;
        }

        .filter-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        }

        .filter-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 5px;
            display: block;
        }

        .status-badge-interested {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .status-badge-not-interested {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .status-badge-not-connected {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
    </style>

    <div class="content-body">
        <div class="container-fluid">
            <!-- Page Title & Upload Header -->
            <div class="form-head mb-3 d-flex flex-wrap align-items-center">
                <div class="card col-12">
                    <div class="card-header d-sm-flex d-block align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-1 text-primary"><i class="fa fa-phone me-2"></i>Calling Sheet Candidates
                            </h4>
                            <p class="text-muted mb-0 font-w500" style="font-size: 12px;">Manage team candidate calling
                                sheets, status tracking, and manager remarks.</p>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <form action="{{ url('importExcel') }}" method="post" enctype="multipart/form-data"
                                class="d-flex align-items-center gap-2" id="excelForm">
                                @csrf
                                <input type="file" class="form-control form-control-sm" name="file" id="sheet"
                                    required style="max-width: 220px;">
                                <button type="submit" class="btn btn-info btn-sm"><i class="fa fa-upload me-1"></i> Import
                                    Sheet</button>
                            </form>
                            <a href="{!! url('download-calling-sheet-sample') !!}" class="btn btn-outline-success btn-sm ms-2"><i
                                    class="las la-download scale3 me-1"></i> Sample</a>
                        </div>
                    </div>
                </div>

                <!-- Hierarchy & Multi-Criteria Filter Bar -->
                <div class="card col-12 filter-card mb-4">
                    <div class="card-body" style="padding: 18px 24px;">
                        <form method="GET" action="{{ url('sheet_view') }}" id="filterForm">
                            <div class="row g-3">
                                <!-- Parent Manager Filter -->
                                <div class="col-md-3">
                                    <label class="filter-label">Manager / Parent</label>
                                    <select name="parent_id" class="form-control form-control-sm select2">
                                        <option value="">-- All Managers --</option>
                                        @foreach ($parentUsers as $pUser)
                                            <option value="{{ $pUser->id }}"
                                                {{ request('parent_id') == $pUser->id ? 'selected' : '' }}>
                                                {{ $pUser->name }} ({{ ucfirst(str_replace('_', ' ', $pUser->role)) }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Child / Recruiter Filter -->
                                <div class="col-md-3">
                                    <label class="filter-label">Recruiter / Team Member</label>
                                    <select name="user_id" class="form-control form-control-sm select2">
                                        <option value="">-- All Recruiters --</option>
                                        @foreach ($recruiterUsers as $rUser)
                                            <option value="{{ $rUser->id }}" data-parent="{{ $rUser->parent_id }}"
                                                {{ request('user_id') == $rUser->id ? 'selected' : '' }}>
                                                {{ $rUser->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Start Date -->
                                <div class="col-md-3">
                                    <label class="filter-label">From Date</label>
                                    <input type="date" name="start_date" class="form-control form-control-sm"
                                        value="{{ request('start_date') }}">
                                </div>

                                <!-- End Date -->
                                <div class="col-md-3">
                                    <label class="filter-label">To Date</label>
                                    <input type="date" name="end_date" class="form-control form-control-sm"
                                        value="{{ request('end_date') }}">
                                </div>

                                <!-- Company Name Filter -->
                                <div class="col-md-3">
                                    <label class="filter-label">Company Name</label>
                                    <select name="company_name" class="form-control form-control-sm select2">
                                        <option value="">-- All Companies --</option>
                                        @foreach ($distinctCompanies as $comp)
                                            <option value="{{ $comp }}"
                                                {{ request('company_name') == $comp ? 'selected' : '' }}>
                                                {{ $comp }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Position / Role Filter -->
                                <div class="col-md-3">
                                    <label class="filter-label">Role / Position</label>
                                    <select name="position" class="form-control form-control-sm select2">
                                        <option value="">-- All Positions --</option>
                                        @foreach ($distinctPositions as $pos)
                                            <option value="{{ $pos }}"
                                                {{ request('position') == $pos ? 'selected' : '' }}>
                                                {{ $pos }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Location Filter -->
                                <div class="col-md-3">
                                    <label class="filter-label">Location</label>
                                    <select name="location" class="form-control form-control-sm select2">
                                        <option value="">-- All Locations --</option>
                                        @foreach ($distinctLocations as $loc)
                                            <option value="{{ $loc }}"
                                                {{ request('location') == $loc ? 'selected' : '' }}>
                                                {{ $loc }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Status Filter -->
                                <div class="col-md-3">
                                    <label class="filter-label">Call Status</label>
                                    <select name="status" class="form-control form-control-sm select2">
                                        <option value="">-- All Statuses --</option>
                                        @foreach ($distinctStatuses as $stItem)
                                            <option value="{{ $stItem }}"
                                                {{ request('status') == $stItem ? 'selected' : '' }}>
                                                {{ ucwords($stItem) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2 mt-3 pt-2 border-top">
                                <a href="{{ url('sheet_view') }}" class="btn btn-light btn-sm text-dark font-w600"><i
                                        class="fa fa-undo me-1"></i> Reset Filters</a>
                                <button type="submit" class="btn btn-primary btn-sm font-w600"><i
                                        class="fa fa-search me-1"></i> Apply Filters</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Candidates Data Table Card -->
                <div class="card col-12">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="card-title mb-0">Candidate Calling List</h4>
                            <small class="text-muted">Total Candidates: <b>{{ $count }}</b></small>
                        </div>
                    </div>

                    <div class="card-body">
                        @if ($candidates->isEmpty())
                            <div class="text-center py-5">
                                <i class="fa fa-folder-open-o text-muted mb-2" style="font-size: 40px;"></i>
                                <h6 class="text-muted font-w600">No calling sheet candidates found matching your filters.
                                </h6>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px;">S.No</th>
                                            <th>Candidate Name</th>
                                            <th>Mobile</th>
                                            <th>Company Name</th>
                                            <th>Role / Position</th>
                                            <th>Location</th>
                                            <th>Uploaded By</th>
                                            <th>Date</th>
                                            <th style="width: 150px;">Status</th>
                                            <th>Manager Remark</th>
                                            <th>Feedback</th>
                                            <th class="text-center" style="width: 90px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($candidates as $index => $item)
                                            <tr>
                                                <td><b>{{ $candidates->firstItem() + $index }}.</b></td>
                                                <td>
                                                    <span
                                                        class="font-w600 text-dark">{{ ucwords($item->candidate_name ?? 'N/A') }}</span>
                                                </td>
                                                <td>
                                                    <a href="tel:{{ $item->mobile }}" class="text-primary font-w500"><i
                                                            class="fa fa-phone text-success me-1"></i>{{ $item->mobile }}</a>
                                                </td>
                                                <td><span
                                                        class="badge bg-light text-dark font-w500">{{ $item->company_name ?? '-' }}</span>
                                                </td>
                                                <td>{{ $item->position ?? '-' }}</td>
                                                <td><small class="text-muted"><i
                                                            class="fa fa-map-marker text-danger me-1"></i>{{ $item->location ?? '-' }}</small>
                                                </td>
                                                <td>
                                                    <small
                                                        class="font-w600 text-secondary">{{ $item->GetUser->name ?? 'System' }}</small>
                                                </td>
                                                <td><small
                                                        class="text-muted">{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</small>
                                                </td>

                                                <!-- Imported Status Badge -->
                                                <td>
                                                    @php
                                                        $rawStatus = trim($item->status ?? '');
                                                        $statusLower = strtolower($rawStatus);
                                                        $badgeStyle =
                                                            'background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;';
                                                        $badgeStyle =
                                                            'background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;';
                                                    @endphp
                                                    <span class="badge font-w600"
                                                        style="font-size: 11px; padding: 5px 10px; border-radius: 6px; {{ $badgeStyle }}">
                                                        {{ $rawStatus !== '' ? ucwords($rawStatus) : '-' }}
                                                    </span>
                                                </td>

                                                <!-- Manager Remark -->
                                                <td>
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <span id="remark-text-{{ $item->id }}"
                                                            class="text-dark small font-w500">
                                                            {{ $item->manager_remerk ?? '-' }}
                                                        </span>
                                                        <button type="button" class="btn btn-outline-primary btn-xs ms-2"
                                                            onclick="openRemarkModal({{ $item->id }}, '{{ addslashes($item->manager_remerk ?? '') }}')"
                                                            title="Add Manager Remark">
                                                            <i class="fa fa-comment-o"></i>
                                                        </button>
                                                    </div>
                                                </td>

                                                <!-- Feedback -->
                                                <td>
                                                    <span class="text-dark small font-w500">
                                                        {{ $item->feedback ?? '-' }}
                                                    </span>
                                                </td>

                                                <!-- Action -->
                                                <td class="text-center">
                                                    <form action="{{ url('calling-sheet-delete', $item->id) }}"
                                                        method="post"
                                                        onsubmit="return confirm('Are you sure you want to delete this candidate record?');"
                                                        style="display:inline;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-danger btn-xs"
                                                            title="Delete Candidate">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Fast Pagination Bar -->
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                <small class="text-muted">Showing {{ $candidates->firstItem() }} to
                                    {{ $candidates->lastItem() }} of {{ $candidates->total() }} candidates</small>
                                <div>{{ $candidates->links() }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Uploaded Excel Sheets Accordion Card -->
                <div class="card col-12 mt-3">
                    <div class="card-header d-flex align-items-center justify-content-between cursor-pointer"
                        data-bs-toggle="collapse" data-bs-target="#excelUploadsCollapse">
                        <h5 class="card-title mb-0 text-secondary"><i
                                class="fa fa-file-excel-o me-2 text-success"></i>Uploaded Excel Files History</h5>
                        <i class="fa fa-chevron-down"></i>
                    </div>
                    <div class="collapse" id="excelUploadsCollapse">
                        <div class="card-body">
                            @if ($excelSheet->isEmpty())
                                <p class="text-muted mb-0">No uploaded excel files found.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>S.No</th>
                                                <th>Excel Name</th>
                                                <th>Uploaded By</th>
                                                <th>Date</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($excelSheet as $i => $obj)
                                                <tr>
                                                    <td>{{ $excelSheet->firstItem() + $i }}</td>
                                                    <td><b>{{ $obj->name }}</b></td>
                                                    <td>{{ $obj->GetUser->name ?? '-' }}</td>
                                                    <td>{{ $obj->created_at ? $obj->created_at->format('d/m/Y') : '-' }}
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ url('sheet', $obj->id) }}"
                                                            class="btn btn-secondary btn-xs me-1">View Sheet</a>
                                                        @if ($currentUser == 'admin')
                                                            <form action="{{ url('delete_excel', $obj->id) }}"
                                                                method="post" style="display:inline"
                                                                onsubmit="return confirm('Delete this excel sheet and all its candidates?');">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="btn btn-danger btn-xs">Delete</button>
                                                            </form>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-2">{{ $excelSheet->links() }}</div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Manager Remark Modal -->
    <div class="modal fade" id="managerRemarkModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 12px;">
                <div class="modal-header bg-primary text-white"
                    style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <h5 class="modal-title text-white mb-0"><i class="fa fa-commenting me-2"></i>Add Manager Remark</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="managerRemarkForm">
                    @csrf
                    <input type="hidden" id="remark_candidate_id" name="candidate_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label font-w600">Manager Remark</label>
                            <textarea name="remark" id="remark_text_area" class="form-control" rows="4"
                                placeholder="Enter manager remarks or notes..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm" id="saveRemarkBtn">Save Remark</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ url('assets') }}/vendor/global/global.min.js"></script>
    <script>
        function openRemarkModal(candidateId, existingRemark) {
            $('#remark_candidate_id').val(candidateId);
            $('#remark_text_area').val(existingRemark);
            $('#managerRemarkModal').modal('show');
        }

        $(document).ready(function() {
            $(".select2").select2({ width: "100%" });
            // Status change handler (Strictly 3 Statuses)
            $('.status-select').on('change', function() {
                var candidateId = $(this).data('id');
                var newStatus = $(this).val();
                var selectElem = $(this);

                $.ajax({
                    url: "{{ url('update-sheet-candidate-status') }}/" + candidateId,
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        status: newStatus
                    },
                    success: function(res) {
                        if (res.success) {
                            if (typeof toastr !== 'undefined') {
                                toastr.success(res.message || "Status updated!");
                            } else {
                                alert(res.message || "Status updated!");
                            }
                        }
                    },
                    error: function(xhr) {
                        var msg = xhr.responseJSON ? xhr.responseJSON.message :
                            "Failed to update status.";
                        if (typeof toastr !== 'undefined') toastr.error(msg);
                        else alert(msg);
                    }
                });
            });

            // Save Manager Remark handler
            $('#managerRemarkForm').on('submit', function(e) {
                e.preventDefault();
                var candidateId = $('#remark_candidate_id').val();
                var remarkVal = $('#remark_text_area').val();
                var btn = $('#saveRemarkBtn');

                btn.prop('disabled', true).text('Saving...');

                $.ajax({
                    url: "{{ url('add_manager_remark') }}/" + candidateId,
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        remark: remarkVal
                    },
                    success: function(res) {
                        btn.prop('disabled', false).text('Save Remark');
                        $('#managerRemarkModal').modal('hide');
                        $('#remark-text-' + candidateId).text(remarkVal || '-');
                        if (typeof toastr !== 'undefined') toastr.success(res.message ||
                            "Manager remark saved!");
                        else alert(res.message || "Manager remark saved!");
                    },
                    error: function(xhr) {
                        btn.prop('disabled', false).text('Save Remark');
                        var msg = xhr.responseJSON ? xhr.responseJSON.message :
                            "Failed to save remark.";
                        if (typeof toastr !== 'undefined') toastr.error(msg);
                        else alert(msg);
                    }
                });
            });
            // Dynamic Cascading Parent-Manager -> Child-Recruiter Filter
            var parentChildMap = @json($parentChildMap ?? []);
            var initialRecruiterOptions = [];

            $('select[name="user_id"] option').each(function() {
                initialRecruiterOptions.push({
                    value: $(this).attr('value') || '',
                    text: $(this).text(),
                    parentId: $(this).data('parent')
                });
            });

            function filterRecruitersByParent() {
                var selectedParentId = $('select[name="parent_id"]').val();
                var recruiterSelect = $('select[name="user_id"]');
                var currentRecruiterVal = "{{ request('user_id') }}" || recruiterSelect.val();

                var allowedUserIds = null;
                if (selectedParentId && parentChildMap[selectedParentId]) {
                    allowedUserIds = parentChildMap[selectedParentId];
                }

                recruiterSelect.empty();

                initialRecruiterOptions.forEach(function(opt) {
                    if (opt.value === '') {
                        recruiterSelect.append(new Option(opt.text, opt.value));
                    } else if (!allowedUserIds) {
                        recruiterSelect.append(new Option(opt.text, opt.value));
                    } else {
                        var optValNum = parseInt(opt.value);
                        if (allowedUserIds.includes(optValNum)) {
                            recruiterSelect.append(new Option(opt.text, opt.value));
                        }
                    }
                });

                if (currentRecruiterVal && recruiterSelect.find('option[value="' + currentRecruiterVal + '"]')
                    .length > 0) {
                    recruiterSelect.val(currentRecruiterVal);
                } else {
                    recruiterSelect.val('');
                }
            }

            $('select[name="parent_id"]').on('change', function() {
                filterRecruitersByParent();
            });

            if ($('select[name="parent_id"]').val()) {
                filterRecruitersByParent();
            }
        });
    </script>

@endsection
