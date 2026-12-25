@extends('master.master')
@section('title', 'Naukri Response Candidate Import')
@section('content')

<style>
    .deznav .metismenu {
        padding-top: 25px;
        padding-bottom: 15px;
    }
    .badge-job-title {
        background-color: #e8f4fd;
        color: #0d6efd;
        border: 1px solid #b6d4fe;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        display: inline-block;
        max-width: 220px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="form-head mb-sm-4 mb-3 d-flex flex-wrap align-items-center">

            <!-- Flash Alerts -->
            <div class="col-12 mb-3">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong><i class="fa fa-check-circle me-1"></i> Success!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="fa fa-exclamation-triangle me-1"></i> Error!</strong> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>

            <!-- Upload Card -->
            <div class="card col-12 shadow-sm">
                <div class="card-header d-sm-flex d-block align-items-center justify-content-between">
                    <div>
                        <h4 class="card-title mb-1">
                            <i class="fa fa-file-excel-o text-success me-2"></i>Naukri Response Sheet Upload
                        </h4>
                        <small class="text-muted">Import raw exported responses from Naukri job postings directly into Candidates Master</small>
                    </div>
                    <div class="d-flex align-items-center mt-2 mt-sm-0">
                        <form action="{{ url('candidate-master/naukri-import-candidate') }}" method="post" enctype="multipart/form-data" class="d-flex">
                            @csrf
                            <div class="input-group">
                                <input type="file" class="form-control" name="file" accept=".xls,.xlsx,.csv" required>
                                <button type="submit" class="btn btn-primary text-nowrap">
                                    <i class="fa fa-upload me-1"></i> Import Sheet
                                </button>
                            </div>
                        </form>
                        <a href="{{ url('candidate-master/download-naukri-sample') }}" class="btn btn-success text-nowrap ms-2" title="Download Sample Excel Format">
                            <i class="fa fa-download me-1"></i> Download Sample Sheet
                        </a>
                    </div>
                </div>
            </div>

            <!-- Candidate List Card -->
            <div class="card col-12 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-0">Naukri Response Candidates</h4>
                        <small class="text-muted">Total candidates imported from Naukri job responses</small>
                    </div>
                    <div>
                        <span class="badge badge-secondary fs-14 py-2 px-3">
                            Total: {{ $totalCount ?? 0 }}
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <form action="{{ url('candidate-master/naukri-import-candidate') }}" method="get" class="mb-4">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-2">
                                <label class="form-label mb-1">From Date</label>
                                <input type="date" name="fromDate" class="form-control" value="{{ request('fromDate') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label mb-1">To Date</label>
                                <input type="date" name="toDate" class="form-control" value="{{ request('toDate') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label mb-1">User (Candidate Master)</label>
                                <select name="created_by" class="form-control form-select">
                                    <option value="">All Users</option>
                                    @if(isset($masterUsers))
                                        @foreach($masterUsers as $u)
                                            <option value="{{ $u->id }}" {{ request('created_by') == $u->id ? 'selected' : '' }}>
                                                {{ $u->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label mb-1">Job Title</label>
                                <select name="job_title" class="form-control form-select">
                                    <option value="">All Job Titles</option>
                                    @if(isset($jobTitles))
                                        @foreach($jobTitles as $jt)
                                            <option value="{{ $jt }}" {{ request('job_title') == $jt ? 'selected' : '' }}>
                                                {{ $jt }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label mb-1">Location</label>
                                <input type="text" name="location" class="form-control" placeholder="City / Location" value="{{ request('location') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label mb-1">Search</label>
                                <input type="text" name="search" class="form-control" placeholder="Name / Mobile" value="{{ request('search') }}">
                            </div>
                            <div class="col-12 d-flex justify-content-end mt-2">
                                <a href="{{ url('candidate-master/naukri-import-candidate') }}" class="btn btn-outline-secondary btn-sm me-2">
                                    <i class="fa fa-refresh me-1"></i> Reset Filters
                                </a>
                                <button class="btn btn-info btn-sm px-4" type="submit">
                                    <i class="fa fa-search me-1"></i> Filter Candidates
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">S.No</th>
                                    <th>Job Title (Naukri)</th>
                                    <th>Candidate Name</th>
                                    <th>Contact Info</th>
                                    <th>Exp (Yrs)</th>
                                    <th>Current Company / Role</th>
                                    <th>CTC (Lakhs)</th>
                                    <th>Location</th>
                                    <th>Imported By</th>
                                    <th>Imported At</th>
                                    <th style="width: 140px;" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($candidates as $key => $item)
                                    <tr>
                                        <td>{{ $candidates->firstItem() + $key }}</td>
                                        <td>
                                            <span class="badge-job-title" title="{{ $item->job_title ?? 'N/A' }}">
                                                {{ $item->job_title ?: 'Not Specified' }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ $item->name ?: 'N/A' }}</strong>
                                            @if($item->highest_qualification)
                                                <br><small class="text-muted">{{ $item->highest_qualification }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <i class="fa fa-phone text-muted me-1"></i> {{ $item->mobile }}
                                            @if($item->email)
                                                <br><small class="text-muted"><i class="fa fa-envelope-o text-muted me-1"></i> {{ $item->email }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $item->experience ? $item->experience . ' Yrs' : 'N/A' }}</td>
                                        <td>
                                            {{ $item->current_company ?: 'N/A' }}
                                            @if($item->current_title)
                                                <br><small class="text-muted">{{ $item->current_title }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $item->current_salary ? '₹ ' . $item->current_salary . ' L' : 'N/A' }}</td>
                                        <td>{{ $item->current_location ?: ($item->city ?: 'N/A') }}</td>
                                        <td>
                                            <span class="badge badge-light text-dark">
                                                <i class="fa fa-user me-1 text-primary"></i> {{ $item->createdBy->name ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>{{ $item->created_at ? $item->created_at->format('d-M-Y') : 'N/A' }}</td>
                                        <td class="text-center">
                                            <button type="button" 
                                                    class="btn btn-primary btn-sm view-candidate-btn text-nowrap py-1 px-2"
                                                    data-candidate='@json($item)'
                                                    data-creator="{{ $item->createdBy->name ?? 'N/A' }}"
                                                    title="View All Details">
                                                <i class="fa fa-eye me-1"></i> View All Details
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center py-4 text-muted">
                                            <i class="fa fa-info-circle fa-2x mb-2 d-block"></i>
                                            No Naukri Response candidates found matching your filter criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if(isset($candidates) && $candidates->hasPages())
                        <div class="d-flex justify-content-end mt-3">
                            {{ $candidates->withQueryString()->links() }}
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL: Candidate Complete Details (All 38+ Naukri Fields)       -->
<!-- ============================================================== -->
<div class="modal fade" id="candidateDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content shadow border-0">
            <div class="modal-header bg-primary text-white py-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px; font-size: 20px;">
                        <i class="fa fa-user"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white mb-0" id="m_candidate_name">Candidate Details</h5>
                        <small class="text-white-50" id="m_candidate_subtitle"></small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body p-4" style="max-height: 80vh; overflow-y: auto;">
                
                <!-- Quick Summary Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted d-block small">Applied Job Title</span>
                            <strong id="m_job_title" class="text-primary fs-14"></strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted d-block small">Mobile Number</span>
                            <strong id="m_mobile" class="text-success fs-14"></strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted d-block small">Total Experience</span>
                            <strong id="m_experience" class="text-dark fs-14"></strong>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted d-block small">Annual Salary (CTC)</span>
                            <strong id="m_salary" class="text-danger fs-14"></strong>
                        </div>
                    </div>
                </div>

                <!-- Section 1: Personal & Contact Details -->
                <div class="card mb-3 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 text-primary"><i class="fa fa-id-card-o me-2"></i>Personal & Contact Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Email Address</span>
                                <strong id="m_email">N/A</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Gender / Marital Status</span>
                                <strong id="m_gender_marital">N/A</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Date of Birth</span>
                                <strong id="m_dob">N/A</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Current Location</span>
                                <strong id="m_current_loc">N/A</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Preferred Location(s)</span>
                                <strong id="m_preferred_loc">N/A</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Home Town / City / Pin</span>
                                <strong id="m_hometown_pin">N/A</strong>
                            </div>
                            <div class="col-md-8">
                                <span class="text-muted d-block small">Permanent Address</span>
                                <span id="m_address" class="text-dark">N/A</span>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Work Permit for USA</span>
                                <strong id="m_usa_permit">N/A</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Professional Details -->
                <div class="card mb-3 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 text-primary"><i class="fa fa-briefcase me-2"></i>Professional & Current Employment</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Current Company</span>
                                <strong id="m_company">N/A</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Current Designation</span>
                                <strong id="m_designation">N/A</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Notice Period / Availability</span>
                                <strong id="m_notice">N/A</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Department & Role</span>
                                <strong id="m_dept_role">N/A</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Industry</span>
                                <strong id="m_industry">N/A</strong>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block small">Application Date</span>
                                <strong id="m_app_date">N/A</strong>
                            </div>
                            <div class="col-12">
                                <span class="text-muted d-block small mb-1">Key Skills</span>
                                <div id="m_skills_container">N/A</div>
                            </div>
                            <div class="col-12" id="m_headline_wrap" style="display:none;">
                                <span class="text-muted d-block small">Resume Headline</span>
                                <p id="m_headline" class="p-2 bg-light rounded mb-0 text-dark small"></p>
                            </div>
                            <div class="col-12" id="m_summary_wrap" style="display:none;">
                                <span class="text-muted d-block small">Candidate Summary</span>
                                <p id="m_summary" class="p-2 bg-light rounded mb-0 text-dark small"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Educational Background -->
                <div class="card mb-3 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 text-primary"><i class="fa fa-graduation-cap me-2"></i>Education & Qualifications</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6 border-end">
                                <h6 class="text-secondary small fw-bold mb-3"><i class="fa fa-certificate me-1"></i>UNDER GRADUATION (UG)</h6>
                                <div class="mb-2">
                                    <span class="text-muted d-block small">Degree & Specialization</span>
                                    <strong id="m_ug_degree">N/A</strong>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted d-block small">Institute / University</span>
                                    <strong id="m_ug_institute">N/A</strong>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted d-block small">Graduation Year</span>
                                    <strong id="m_ug_year">N/A</strong>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-secondary small fw-bold mb-3"><i class="fa fa-certificate me-1"></i>POST GRADUATION (PG)</h6>
                                <div class="mb-2">
                                    <span class="text-muted d-block small">Degree & Specialization</span>
                                    <strong id="m_pg_degree">N/A</strong>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted d-block small">Institute / University</span>
                                    <strong id="m_pg_institute">N/A</strong>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted d-block small">Graduation Year</span>
                                    <strong id="m_pg_year">N/A</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Screening Questions & Answers -->
                <div class="card mb-3 border" id="m_screening_card" style="display:none;">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 text-primary"><i class="fa fa-question-circle-o me-2"></i>Job Screening Answers</h6>
                    </div>
                    <div class="card-body p-3" id="m_screening_container">
                    </div>
                </div>

                <!-- Section 5: Import & Audit Information -->
                <div class="card mb-0 border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 text-muted small"><i class="fa fa-info-circle me-2"></i>Import & System Tracking</h6>
                    </div>
                    <div class="card-body py-2">
                        <div class="row g-2 text-muted small">
                            <div class="col-md-3"><strong>Source:</strong> <span id="m_source">Naukri Response</span></div>
                            <div class="col-md-3"><strong>Imported By:</strong> <span id="m_created_by" class="text-primary fw-bold">N/A</span></div>
                            <div class="col-md-3"><strong>Category:</strong> <span id="m_category">candidates-master</span></div>
                            <div class="col-md-3"><strong>Imported At:</strong> <span id="m_created_at">N/A</span></div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $(document).on('click', '.view-candidate-btn', function() {
        let candidate = $(this).data('candidate');
        let creator = $(this).data('creator') || 'N/A';

        if (!candidate) return;

        // Parse resume_parser_json safely
        let raw = {};
        if (candidate.resume_parser_json) {
            try {
                raw = typeof candidate.resume_parser_json === 'string'
                    ? JSON.parse(candidate.resume_parser_json)
                    : candidate.resume_parser_json;
            } catch(e) {
                console.error('Error parsing raw JSON:', e);
            }
        }

        // Header Title & Subtitle
        $('#m_candidate_name').text(candidate.name || raw.name || 'Candidate Details');
        let subtitleParts = [];
        if (candidate.current_title || raw.current_designation) {
            subtitleParts.push(candidate.current_title || raw.current_designation);
        }
        if (candidate.current_company || raw.current_company) {
            subtitleParts.push('@ ' + (candidate.current_company || raw.current_company));
        }
        $('#m_candidate_subtitle').text(subtitleParts.join(' ') || 'Naukri Response Candidate Profile');

        // Quick Summary Cards
        $('#m_job_title').text(candidate.job_title || raw.job_title || 'Not Specified');
        $('#m_mobile').text(candidate.mobile || raw.phone || 'N/A');
        let expText = candidate.experience || raw.total_experience || '0';
        $('#m_experience').text(expText ? (expText + (expText.indexOf('Yr') === -1 ? ' Yrs' : '')) : 'N/A');
        
        let salaryText = 'N/A';
        if (candidate.current_salary) {
            salaryText = '₹ ' + candidate.current_salary + ' Lakhs';
        } else if (raw.annual_salary && raw.annual_salary.toUpperCase() !== 'NA') {
            salaryText = raw.annual_salary;
        }
        $('#m_salary').text(salaryText);

        // Section 1: Personal Details
        $('#m_email').text(candidate.email || raw.email || 'N/A');
        let gender = candidate.gender || raw.gender || 'N/A';
        let marital = candidate.marital_status || raw.marital_status || 'N/A';
        $('#m_gender_marital').text(gender + ' / ' + marital);
        $('#m_dob').text(candidate.date_of_birth || raw.date_of_birth || 'N/A');
        $('#m_current_loc').text(candidate.current_location || raw.current_location || 'N/A');
        $('#m_preferred_loc').text(candidate.preferred_location || raw.preferred_locations || 'N/A');
        
        let city = candidate.city || raw.hometown || '';
        let pin = candidate.pin_code || raw.pin_code || '';
        $('#m_hometown_pin').text((city || pin) ? (city + (pin ? ' - ' + pin : '')) : 'N/A');
        $('#m_address').text(candidate.address || raw.permanent_address || 'N/A');
        $('#m_usa_permit').text(raw.work_permit_for_usa || 'No');

        // Section 2: Professional Info
        $('#m_company').text(candidate.current_company || raw.current_company || 'N/A');
        $('#m_designation').text(candidate.current_title || raw.current_designation || 'N/A');
        $('#m_notice').text(candidate.notice_period || raw.notice_period || 'N/A');
        
        let dept = raw.department || '';
        let role = raw.role || '';
        $('#m_dept_role').text((dept || role) ? (dept + (role ? ' / ' + role : '')) : 'N/A');
        $('#m_industry').text(candidate.industry || raw.industry || 'N/A');
        $('#m_app_date').text(raw.date_of_application || 'N/A');

        // Skills (badges)
        let skillsStr = candidate.skills || raw.key_skills || '';
        if (skillsStr && skillsStr.toUpperCase() !== 'NA') {
            let skillsArr = skillsStr.split(',');
            let skillsHtml = '';
            skillsArr.forEach(function(s) {
                let sTrim = s.trim();
                if (sTrim) {
                    skillsHtml += '<span class="badge badge-light border text-dark me-1 mb-1 p-2" style="font-size:12px;">' + sTrim + '</span> ';
                }
            });
            $('#m_skills_container').html(skillsHtml);
        } else {
            $('#m_skills_container').text('Not Specified');
        }

        // Resume Headline & Summary
        if (raw.resume_headline && raw.resume_headline.toUpperCase() !== 'NA') {
            $('#m_headline').text(raw.resume_headline);
            $('#m_headline_wrap').show();
        } else {
            $('#m_headline_wrap').hide();
        }

        if (raw.summary && raw.summary.toUpperCase() !== 'NA') {
            $('#m_summary').text(raw.summary);
            $('#m_summary_wrap').show();
        } else {
            $('#m_summary_wrap').hide();
        }

        // Section 3: Education
        let ugDeg = raw.ug_degree || 'N/A';
        let ugSpec = raw.ug_specialization && raw.ug_specialization.toUpperCase() !== 'NA' ? ' (' + raw.ug_specialization + ')' : '';
        $('#m_ug_degree').text(ugDeg + ugSpec);
        $('#m_ug_institute').text(raw.ug_university || 'N/A');
        $('#m_ug_year').text(raw.ug_year || 'N/A');

        let pgDeg = raw.pg_degree || 'N/A';
        let pgSpec = raw.pg_specialization && raw.pg_specialization.toUpperCase() !== 'NA' ? ' (' + raw.pg_specialization + ')' : '';
        $('#m_pg_degree').text(pgDeg + pgSpec);
        $('#m_pg_institute').text(raw.pg_university || 'N/A');
        $('#m_pg_year').text(raw.pg_year || 'N/A');

        // Section 4: Screening Questions & Answers
        if (raw.screening_answers && Object.keys(raw.screening_answers).length > 0) {
            let scHtml = '<div class="row g-2">';
            let hasAnswers = false;
            for (let key in raw.screening_answers) {
                let ans = raw.screening_answers[key];
                if (ans) {
                    hasAnswers = true;
                    // Format question label from key
                    let label = key.replace(/screening_ans_col_/g, 'Screening Question #').replace(/_/g, ' ');
                    scHtml += '<div class="col-md-6 mb-2">';
                    scHtml += '<div class="p-2 bg-light rounded border">';
                    scHtml += '<span class="text-muted d-block small fw-bold">' + label + '</span>';
                    scHtml += '<span class="text-dark">' + ans + '</span>';
                    scHtml += '</div></div>';
                }
            }
            scHtml += '</div>';

            if (hasAnswers) {
                $('#m_screening_container').html(scHtml);
                $('#m_screening_card').show();
            } else {
                $('#m_screening_card').hide();
            }
        } else {
            $('#m_screening_card').hide();
        }

        // Section 5: System & Tracking Info
        $('#m_source').text(candidate.source || 'Naukri Response');
        $('#m_created_by').text(creator);
        $('#m_category').text(candidate.software_category || 'candidates-master');
        
        let createdDate = 'N/A';
        if (candidate.created_at) {
            let dt = new Date(candidate.created_at);
            createdDate = dt.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) + ' ' + dt.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
        }
        $('#m_created_at').text(createdDate);

        // Open Modal (Bootstrap 4 & 5 support)
        $('#candidateDetailModal').modal('show');
    });
});
</script>

@endsection
