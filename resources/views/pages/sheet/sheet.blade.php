@extends('master.master')
@section('title', 'Sheets')
@section('content')
@php
    $isFranchise = (optional(Auth::user())->is_wira_call_allowed == 1);
@endphp
<style>
    /* table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    } */


    .sticky-col {
        position: sticky;
        left: 0;
        z-index: 1;
    }

</style>
<!-- <link href="{{ url('assets') }}/vendor/datatables/css/jquery.dataTables.min.css" rel="stylesheet">
<link href="{{ url('assets') }}/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
<link href="{{ url('assets') }}/css/style.css" rel="stylesheet"> -->

<div class="content-body">
    <div class="container-fluid">
        <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-sm-flex d-block">
                        <div class="col-6">
                            <h4 class="card-title mb-2">Uploaded Calling Sheet :
                                <span class="text-primary">{{ $sheetName ?? "Not Found" }}</span></h4>
                        </div>
                        <div class="col-6 d-flex justify-content-end align-items-center gap-2">
                            @if($isFranchise)
                                <button class="btn btn-primary btn-sm" onclick="openBulkWiraCallModal()"><i class="fa fa-phone me-1"></i> Bulk AI Call</button>
                                <button class="btn btn-dark btn-sm" id="btn" onclick="selects()">Select All</button>
                            @endif
                            <button class="btn btn-danger btn-sm collapse" id="bulkDelete">Delete All</button>
                        </div>
                    </div>
                    @if($sheet->count()==0)
                    <div class="card">
                        @include('master.404')
                    </div>
                    @else
                    <div class="card-body">
                        <div class="col-xl-12 col-lg-12">
                            <div class="card-body">
                                <!-- <fieldset class="checkbox-group"> -->
                                <div class="table-responsive">
                                    <!-- @if(Session::has('success'))
                                    <div class="alert alert-success alert-dismissible alert-alt fade show">
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="btn-close">
                                        </button>
                                        <strong>{{ session('success') }}</strong>
                                    </div>
                                    @endif -->
                                    <div id="example_wrapper" class="dataTables_wrapper">
                                        <table id="example" class="table table-striped" style="min-width: 845px"
                                            role="grid" aria-describedby="example_info">
                                            <thead>
                                                <tr role="row">
                                                    <th class="sorting_asc " tabindex="0" aria-controls="example"
                                                        rowspan="2" colspan="1" aria-sort="ascending"
                                                        aria-label="Name: activate to sort column descending"
                                                        style="width: 150.641px;">S.No</th>
                                                    <th class="sorting text-center" tabindex="0" aria-controls="example"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Age: activate to sort column ascending"
                                                        style="width: 47.3281px;">Company Name</th>

                                                    <th class="sorting text-center" tabindex="0" aria-controls="example"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Salary: activate to sort column ascending"
                                                        style="width: 200px;">Candidate Name</th>
                                                    <th class="sorting text-center" tabindex="0" aria-controls="example"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending"
                                                        style="width: 240.891px;">Mobile</th>
                                                    <th class="sorting text-center" tabindex="0" aria-controls="example"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending"
                                                        style="width: 240.891px;">Position</th>
                                                    <th class="sorting text-center" tabindex="0" aria-controls="example"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending"
                                                        style="width: 240.891px;">Status</th>
                                                    <th class="sorting text-center" tabindex="0" aria-controls="example"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending"
                                                        style="width: 240.891px;">Reference</th>
                                                    <th class="sorting text-center" tabindex="0" aria-controls="example"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending"
                                                        style="width: 240.891px;">Location</th>
                                                    <th class="sorting text-center " tabindex="0"
                                                        aria-controls="example" rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending"
                                                        style="width: 240.891px;">Manager Remark</th>
                                                        <th class="sorting text-center " tabindex="0"
                                                        aria-controls="example" rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending"
                                                        style="width: 240.891px;">GM Remark</th>
                                                        <th class="sorting text-center " tabindex="0"
                                                        aria-controls="example" rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending"
                                                        style="width: 240.891px;">Feedback</th>
                                                    @if($isFranchise)
                                                        <th class="sorting text-center" tabindex="0" aria-controls="example"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Position: activate to sort column ascending"
                                                            style="width: 200px;">AI CALL</th>
                                                    @endif
                                                    <th class="sorting text-center" tabindex="0" aria-controls="example"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending"
                                                        style="width: 240.891px;">ACTION</th>

                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach($sheet as $index=>$obj)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if($isFranchise)
                                                                <input type="checkbox" name="chk" value="{{ $obj->id }}" class="me-2 candidate-checkbox">
                                                            @endif
                                                            <h6>&nbsp;{{ ++$index }}.</h6>
                                                        </div>
                                                    </td>

                                                    <td>
                                                        <div>
                                                            <h6 class="text-center">
                                                                {{ ucwords($obj->company_name ?? '-') }}</h6>

                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <h6 class="text-center">
                                                                {{ ucwords($obj->candidate_name ?? '-') }}</h6>

                                                        </div>
                                                    </td>
                                                    <td>
                                                        <h6>{{ucwords ($obj->mobile ?? '-') }}</h6>
                                                    </td>
                                                    <td class="text-center">
                                                        <h6>{{ ucwords($obj->position ?? '-') }}</h6>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge badge-info"
                                                            name="status">{{ ucwords($obj->status ?? '-') }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <h6>{{ ucwords($obj->reference ?? '-') }}</h6>
                                                    </td>
                                                    <td class="text-center">
                                                        <h6>{{ ucwords($obj->location ?? '-') }}</h6>
                                                    </td>
                                                    <td class="text-center">
                                                        <h6>{{ ucwords($obj->manager_remerk ?? '-') }}</h6>
                                                    </td>
                                                    <td class="text-center">
                                                        <h6>{{ ucwords($obj->gm_remark ?? '-') }}</h6>
                                                    </td>
                                                    <td class="text-center">
                                                        <h6>{{ ucwords($obj->feedback ?? '-') }}</h6>
                                                    </td>
                                                    @if($isFranchise)
                                                        <td class="text-center">
                                                            @php
                                                                $lastCall = $obj->wiraCalls->first();
                                                            @endphp
                                                            <div id="wira-call-cell-{{ $obj->id }}">
                                                                @if($lastCall)
                                                                    @php
                                                                        $statusBadge = 'badge-secondary';
                                                                        if ($lastCall->status === 'initiated') $statusBadge = 'badge-warning text-dark';
                                                                        elseif (in_array($lastCall->status, ['in_progress', 'finalizing'])) $statusBadge = 'badge-info';
                                                                        elseif ($lastCall->status === 'completed') $statusBadge = 'badge-success';
                                                                        elseif ($lastCall->status === 'failed') $statusBadge = 'badge-danger';
                                                                        elseif ($lastCall->status === 'no_answer') $statusBadge = 'badge-dark';
                                                                    @endphp
                                                                    <div class="d-flex flex-column align-items-center gap-1">
                                                                        <span class="badge {{ $statusBadge }} cursor-pointer" onclick="viewWiraCallDetails('{{ $lastCall->call_id }}')">
                                                                            {{ ucwords(str_replace('_', ' ', $lastCall->status)) }}
                                                                            @if($lastCall->status === 'completed' && $lastCall->interest)
                                                                                 ({{ $lastCall->interest }})
                                                                            @endif
                                                                        </span>
                                                                        
                                                                        <div class="d-flex align-items-center gap-2 mt-1">
                                                                            @if(in_array($lastCall->status, ['initiated', 'in_progress', 'finalizing']))
                                                                                <button class="btn btn-xxs btn-light p-1 shadow-none" onclick="refreshWiraCallStatus('{{ $lastCall->call_id }}', {{ $obj->id }})" title="Refresh status" style="padding: 1px 4px !important; font-size: 10px;">
                                                                                    <i class="fa fa-refresh"></i>
                                                                                </button>
                                                                            @endif
                                                                            @if(in_array($lastCall->status, ['completed', 'failed', 'no_answer']))
                                                                                <button class="btn btn-xxs btn-info p-1 shadow-none" onclick="viewWiraCallDetails('{{ $lastCall->call_id }}')" title="View Call History/Details" style="padding: 1px 4px !important; font-size: 10px;">
                                                                                    <i class="fa fa-eye"></i>
                                                                                </button>
                                                                            @endif
                                                                            <button class="btn btn-xxs btn-outline-primary p-1 shadow-none" onclick="openWiraCallModal({{ $obj->id }}, '{{ addslashes($obj->candidate_name) }}', '{{ $obj->mobile }}', '{{ addslashes($obj->position) }}', '{{ addslashes($obj->company_name) }}')" title="Call Again" style="padding: 1px 4px !important; font-size: 10px;">
                                                                                <i class="fa fa-phone"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <button class="btn btn-xs btn-primary font-w600" onclick="openWiraCallModal({{ $obj->id }}, '{{ addslashes($obj->candidate_name) }}', '{{ $obj->mobile }}', '{{ addslashes($obj->position) }}', '{{ addslashes($obj->company_name) }}')">
                                                                        <i class="fa fa-phone"></i> AI Call
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    @endif
                                                    @if(Auth::user()->role=="admin")
                                                    <td>
                                                        <div class="d-flex action-button">
                                                            <a href="javascript:void(0)"
                                                                class="ms-2 btn btn-xs px-2 light btn-danger">
                                                                <form
                                                                    action="{{ url('calling-sheet-delete',$obj->id) }}"
                                                                    method="post">
                                                                    @csrf
                                                                    @method('POST')
                                                                    <button type="submit" class="border-0">
                                                                        <svg width="20" height="20" viewBox="0 0 24 24"
                                                                            fill="none" xmlns="">
                                                                            <path d="M3 6H5H21" stroke="#fff"
                                                                                stroke-width="2" stroke-linecap="round"
                                                                                stroke-linejoin="round"></path>
                                                                            <path
                                                                                d="M8 6V4C8 3.46957 8.21071 2.96086 8.58579 2.58579C8.96086 2.21071 9.46957 2 10 2H14C14.5304 2 15.0391 2.21071 15.4142 2.58579C15.7893 2.96086 16 3.46957 16 4V6M19 6V20C19 20.5304 18.7893 21.0391 18.4142 21.4142C18.0391 21.7893 17.5304 22 17 22H7C6.46957 22 5.96086 21.7893 5.58579 21.4142C5.21071 21.0391 5 20.5304 5 20V6H19Z"
                                                                                stroke="#fff" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"></path>
                                                                        </svg>
                                                                    </button>
                                                                </form>
                                                            </a>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-primary mb-2" data-bs-toggle="modal"
                                                            data-bs-target="#basicModal" style="cursor: pointer;"
                                                            onclick="getGmId({{ $obj->id }})">+GM Remark</span>
                                                    </td>
                                                    @elseif(Auth::user()->role =='general_manager')
                                                    <td>
                                                        <span class="badge badge-primary mb-2" data-bs-toggle="modal"
                                                            data-bs-target="#basicModal" style="cursor: pointer;"
                                                            onclick="getGmId({{ $obj->id }})">+GM Remark</span>
                                                    </td>
                                                    @elseif(Auth::user()->role!="admin" &&
                                                    Auth::user()->role!="talent_acquisition")
                                                    <td>
                                                        <span class="badge badge-primary mb-2" data-bs-toggle="modal"
                                                            data-bs-target="#basicModal" style="cursor: pointer;"
                                                            onclick="getid({{ $obj->id }})">+Add Remark</span>
                                                    </td>
                                                    @endif
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <!-- Modal -->
                                        <div class="modal fade" id="basicModal">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Add Remark Here</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form action="" method="get" id="addRemarkForm">
                                                            <textarea class="form-control" name="remark" id="remark"
                                                                cols="60" rows="5"></textarea>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-danger light"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <script src="{{ url('assets') }}/vendor/global/global.min.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="{{ url('assets') }}/vendor/datatables/js/jquery.dataTables.min.js"></script>
<script src="{{ url('assets') }}/js/plugins-init/datatables.init.js"></script>
<script src="{{ url('assets') }}/js/custom.js"></script>
<script src="{{ url('assets') }}/js/deznav-init.js"></script>
<script src="{{ url('assets') }}/js/demo.js"></script>
<script src="{{ url('assets') }}/js/styleSwitcher.js"></script> -->
<script>
    let count = 1;
    var arrayOfIds = new Array();
    let deleteAll = document.querySelector('#bulkDelete');
    //select all function using check box //
    function selects() {
        var ele = document.getElementsByName('chk');
        var btn = document.querySelector('#btn');
        if (count == 1) {
            document.querySelector('#btn').innerHTML = "Deselect All";
            for (var i = 0; i < ele.length; i++) {
                if (ele[i].type == 'checkbox')
                    ele[i].checked = true;
                arrayOfIds.push(ele[i].value);

            }
            console.log(arrayOfIds);
            count = 0;
        } else if (count == 0) {
            document.querySelector('#btn').innerHTML = "Select All";
            for (var i = 0; i < ele.length; i++) {
                if (ele[i].type == 'checkbox')
                    ele[i].checked = false;

            }
            arrayOfIds = [];
            count = 1;
            console.log(arrayOfIds);
        }
    }

    // bulk delete function //
    // deleteAll.addEventListener('click', () => {
    //     var string = arrayOfIds.toString();
    //     console.log(string);
    //     window.open('bulk_delete_sheetdata?id=' + string, "_self");
    // });

    // Add manager remark function //
    function getid(id) {
        let form = document.querySelector('#addRemarkForm');
        var url = "{{ url('add_manager_remark') }}" + "/";
        form.action = url + id;
        console.log(form);
    }
    function getGmId(id) {
        let form = document.querySelector('#addRemarkForm');
        var url = "{{ url('add_gm_remark') }}" + "/";
        form.action = url + id;
        console.log(form);
    }

</script>

<!-- Wira AI Modals (For Franchise Only) -->
@if($isFranchise)
<div class="modal fade" id="wiraCallModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-phone text-primary me-2"></i>Configure Outbound AI Call</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="wiraCallForm">
                @csrf
                <input type="hidden" name="sheet_id" id="wira_sheet_id">
                <div class="modal-body text-start">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-w600">Candidate Name</label>
                            <input type="text" name="candidate_name" id="wira_candidate_name" class="form-control" required readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-w600">Phone Number (E.164)</label>
                            <input type="text" name="mobile" id="wira_mobile" class="form-control" required readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-w600">Select Position (from Position Table)</label>
                        <select name="position_id" id="wira_position_id" class="form-control" required onchange="handlePositionChange(this.value)">
                            <option value="">-- Select Position --</option>
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}">{{ $pos->position_name }} ({{ $pos->findClientGet->name ?? 'No Client' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <input type="hidden" name="position" id="wira_position">
                        <div class="col-md-12 mb-3">
                            <label class="form-label font-w600">Company Name (Client Name)</label>
                            <input type="text" name="company_name" id="wira_company_name" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-w600">Screening Language</label>
                        <select name="language" id="wira_language" class="form-control" required>
                            <option value="hi" selected>Hindi (हिन्दी)</option>
                            <option value="en">English</option>
                            <option value="bn">Bengali (বাংলা)</option>
                            <option value="gu">Gujarati (ગુજરાતી)</option>
                            <option value="kn">Kannada (ಕನ್ನಡ)</option>
                            <option value="ml">Malayalam (മലയാളം)</option>
                            <option value="mr">Marathi (मराठी)</option>
                            <option value="or">Oriya (ଓଡ଼ିଆ)</option>
                            <option value="pa">Punjabi (ਪੰਜਾਬী)</option>
                            <option value="ta">Tamil (தமிழ்)</option>
                            <option value="te">Telugu (తెలుగు)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-w600">Opening Greeting / Intro Speech (Hindi / English)</label>
                        <textarea name="intro" id="wira_intro" class="form-control" rows="3" required></textarea>
                        <small class="text-muted">Use <code>${name}</code>, <code>${jobTitle}</code>, and <code>${companyName}</code> placeholders. They will be auto-substituted by the AI.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-w600">Job Description (JD)</label>
                        <textarea name="job_description" id="wira_jd" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="wiraSubmitBtn">Initiate Call</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="bulkWiraCallModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-phone text-primary me-2"></i>Configure Bulk Outbound AI Call</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="bulkWiraCallForm">
                @csrf
                <div id="bulk_sheet_ids_container"></div>
                <div class="modal-body text-start">
                    <div class="alert alert-info p-2 mb-3">
                        <strong>Selected Candidates:</strong> <span id="bulk_candidate_count">0</span> candidates.
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-w600">Select Position (from Position Table)</label>
                        <select name="position_id" id="bulk_wira_position_id" class="form-control" required onchange="handleBulkPositionChange(this.value)">
                            <option value="">-- Select Position --</option>
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}">{{ $pos->position_name }} ({{ $pos->findClientGet->name ?? 'No Client' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label font-w600">Company Name (Client Name)</label>
                            <input type="text" id="bulk_wira_company_name" name="company_name" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-w600">Screening Language</label>
                        <select name="language" id="bulk_wira_language" class="form-control" required>
                            <option value="hi" selected>Hindi (हिन्दी)</option>
                            <option value="en">English</option>
                            <option value="bn">Bengali (বাংলা)</option>
                            <option value="gu">Gujarati (ગુજરાતી)</option>
                            <option value="kn">Kannada (ಕನ್ನಡ)</option>
                            <option value="ml">Malayalam (മലയാളം)</option>
                            <option value="mr">Marathi (मराठी)</option>
                            <option value="or">Oriya (ଓଡ଼ିଆ)</option>
                            <option value="pa">Punjabi (ਪੰਜਾਬী)</option>
                            <option value="ta">Tamil (தமிழ்)</option>
                            <option value="te">Telugu (తెలుగు)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-w600">Opening Greeting / Intro Speech (Hindi / English)</label>
                        <textarea name="intro" id="bulk_wira_intro" class="form-control" rows="3" required></textarea>
                        <small class="text-muted">Use <code>${name}</code>, <code>${jobTitle}</code>, and <code>${companyName}</code> placeholders. They will be auto-substituted for each candidate.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-w600">Job Description (JD)</label>
                        <textarea name="job_description" id="bulk_wira_jd" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="bulkWiraSubmitBtn">Initiate Bulk Call</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="wiraCallDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-history text-primary me-2"></i>AI Voice Call Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start" id="wiraCallDetailsBody">
                <div class="text-center my-4 py-4" id="wiraCallDetailsLoader">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Fetching latest call details and transcript...</p>
                </div>
                
                <div class="d-none" id="wiraCallDetailsContent">
                    <div class="row mb-4 text-center">
                        <div class="col-sm-4 border-end">
                            <span class="d-block text-muted text-uppercase font-w500 fs-13 mb-1">Status</span>
                            <h4 class="mb-0 font-w600" id="detail_status">-</h4>
                        </div>
                        <div class="col-sm-4 border-end">
                            <span class="d-block text-muted text-uppercase font-w500 fs-13 mb-1">Interest Level</span>
                            <h4 class="mb-0 font-w600" id="detail_interest">-</h4>
                        </div>
                        <div class="col-sm-4">
                            <span class="d-block text-muted text-uppercase font-w500 fs-13 mb-1">AI Score</span>
                            <h4 class="mb-0 font-w600" id="detail_score">-</h4>
                        </div>
                    </div>
                    
                    <div class="card bg-light border-0 mb-4">
                        <div class="card-body p-3">
                            <div class="row align-items-center">
                                <div class="col-md-6 mb-2 mb-md-0">
                                    <strong>Duration:</strong> <span id="detail_duration">-</span> seconds
                                </div>
                                <div class="col-md-6 text-md-end" id="recording_container">
                                    <!-- Player will be added here -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <h5 class="font-w600 mb-3"><i class="fa fa-comments text-info me-2"></i>Call Transcript</h5>
                    <div class="border rounded p-3 bg-white" style="max-height: 350px; overflow-y: auto;" id="detail_transcript">
                        <!-- Transcripts go here -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Keep track of checkbox changes manually
    $(document).on('change', 'input[name="chk"]', function() {
        var id = $(this).val();
        if ($(this).is(':checked')) {
            if (!arrayOfIds.includes(id)) {
                arrayOfIds.push(id);
            }
        } else {
            arrayOfIds = arrayOfIds.filter(function(item) {
                return item !== id;
            });
        }
        console.log(arrayOfIds);
    });

    function openWiraCallModal(sheetId, name, mobile, position, company) {
        $('#wira_sheet_id').val(sheetId);
        $('#wira_candidate_name').val(name);
        $('#wira_mobile').val(mobile);
        
        // Reset selections
        $('#wira_position_id').val('');
        $('#wira_position').val('');
        $('#wira_company_name').val('');
        $('#wira_intro').val('');
        $('#wira_jd').val('');
        
        $('#wiraCallModal').modal('show');
    }

    function handlePositionChange(positionId) {
        if (!positionId) return;
        
        var name = $('#wira_candidate_name').val();
        
        $.ajax({
    const WIRA_LOCALIZED_INTROS = {
        hi: "हेलो, मैं वीरा बात कर रही हूँ व्हाइट फोर्स की तरफ से। मैं आपसे एक जॉब के बारे में बात करना चाहती हूँ।",
        en: "Hello, I am Wira speaking from White Force. I would like to talk to you about a job opportunity.",
        bn: "হ্যালো, আমি হোয়াইট ফোর্সের পক্ষ থেকে ভিরা বলছি। আমি আপনার সাথে একটি চাকরি সম্পর্কে কথা বলতে চাই।",
        gu: "હેલો, હું વ્હાઇટ ફોર્સ તરફથી વીરા વાત કરી રહી છું. હું તમારી સાથે એક નોકરી વિશે વાત કરવા માંગુ છું.",
        kn: "ಹಲೋ, ನಾನು ವೈಟ್ ಫೋರ್ಸ್ ಕಡೆಯಿಂದ ವೀರಾ ಮಾತನಾಡುತ್ತಿದ್ದೇನೆ. ನಾನು ನಿಮ್ಮೊಂದಿಗೆ ಕೆಲಸದ ಬಗ್ಗೆ ಮಾತನಾಡಲು ಬಯಸುತ್ತೇನೆ.",
        ml: "ഹലോ, വൈറ്റ് ഫോഴ്‌സിൽ നിന്ന് വീരയാണ് സംസാരിക്കുന്നത്. ഒരു ജോലിയെക്കുറിച്ച് നിങ്ങളോട് സംസാരിക്കാൻ ഞാൻ ആഗ്രഹിക്കുന്നു.",
        mr: "हॅलो, मी व्हाईट फोर्स तर्फे वीरा बोलत आहे. मला तुमच्याशी एका नोकरीबद्दल बोलायचे आहे.",
        or: "ହାଲୋ, ମୁଁ ହ୍ୱାଇଟ୍ ଫୋର୍ସ ପକ୍ଷରୁ ଭିରା କହୁଛି। ମୁଁ ଆପଣଙ୍କ ସହିତ ଗୋଟିଏ ଚାକିରି ବିଷୟରେ କଥା ହେବାକୁ ଚାହୁଁଛି।",
        pa: "ਹੈਲੋ, ਮੈਂ ਵਾਈਟ ਫੋਰਸ ਵੱਲੋਂ ਵੀਰਾ ਬੋਲ ਰਹੀ ਹਾਂ। ਮੈਂ ਤੁਹਾਡੇ ਨਾਲ ਇੱਕ ਨੌਕਰੀ ਬਾਰੇ ਗੱਲ ਕਰਨਾ ਚਾਹੁੰਦੀ ਹਾਂ।",
        ta: "ஹலோ, நான் வொயிட் ஃபோர்ஸ் சார்பாக வீரா பேசுகிறேன். உங்களோடு ஒரு வேலை வாய்ப்பு பற்றி பேச விரும்புகிறேன்.",
        te: "హలో, నేను వైట్ ఫోర్స్ తరపున వీరా మాట్లాడుతున్నాను. నేను మీతో ఒక ఉద్యోగం గురించి మాట్లాడాలనుకుంటున్నాను."
    };

    function getWiraLocalizedIntro(lang) {
        return WIRA_LOCALIZED_INTROS[lang] || WIRA_LOCALIZED_INTROS['hi'];
    }

    $(document).on('change', '#wira_language', function() {
        var lang = $(this).val();
        $('#wira_intro').val(getWiraLocalizedIntro(lang));
    });

    $(document).on('change', '#bulk_wira_language', function() {
        var lang = $(this).val();
        $('#bulk_wira_intro').val(getWiraLocalizedIntro(lang));
    });

    function handlePositionChange(positionId) {
        if (!positionId) return;

        $.ajax({
            url: "{{ url('wira-ai/position-data') }}/" + positionId,
            type: "GET",
            success: function(res) {
                if (res.success) {
                    $('#wira_position').val(res.position_name);
                    $('#wira_company_name').val(res.company_name);
                    
                    var currentLang = $('#wira_language').val() || 'hi';
                    $('#wira_intro').val(getWiraLocalizedIntro(currentLang));
                    $('#wira_jd').val(res.job_description);
                }
            }
        });
    }

    function openBulkWiraCallModal() {
        if (arrayOfIds.length === 0) {
            toastr.warning("Please select at least one candidate using checkboxes.");
            return;
        }

        $('#bulk_candidate_count').text(arrayOfIds.length);
        
        var container = $('#bulk_sheet_ids_container');
        container.empty();
        arrayOfIds.forEach(function(id) {
            container.append('<input type="hidden" name="ids[]" value="' + id + '">');
                    container.append('<input type="hidden" name="sheet_ids[]" value="' + id + '">');
        });

        // Reset fields
        $('#bulk_wira_position_id').val('');
        $('#bulk_wira_company_name').val('');
        var currentLang = $('#bulk_wira_language').val() || 'hi';
        $('#bulk_wira_intro').val(getWiraLocalizedIntro(currentLang));
        $('#bulk_wira_jd').val('');

        $('#bulkWiraCallModal').modal('show');
    }

    function handleBulkPositionChange(positionId) {
        if (!positionId) return;

        $.ajax({
            url: "{{ url('wira-ai/position-data') }}/" + positionId,
            type: "GET",
            success: function(res) {
                if (res.success) {
                    $('#bulk_wira_company_name').val(res.company_name);
                    
                    var currentLang = $('#bulk_wira_language').val() || 'hi';
                    $('#bulk_wira_intro').val(getWiraLocalizedIntro(currentLang));
                    $('#bulk_wira_jd').val(res.job_description);
                }
            }
        });
    }

    $('#wiraCallForm').on('submit', function(e) {
        e.preventDefault();
        var submitBtn = $('#wiraSubmitBtn');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Initiating...');
        
        $.ajax({
            url: "{{ route('wira.ai.initiate') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#wiraCallModal').modal('hide');
                    toastr.success(response.message || "Call initiated successfully!");
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message || "Failed to initiate call.");
                    submitBtn.prop('disabled', false).text('Initiate Call');
                }
            },
            error: function(xhr) {
                var msg = xhr.responseJSON ? xhr.responseJSON.message : "An error occurred.";
                toastr.error(msg);
                submitBtn.prop('disabled', false).text('Initiate Call');
            }
        });
    });

    $('#bulkWiraCallForm').on('submit', function(e) {
        e.preventDefault();
        var submitBtn = $('#bulkWiraSubmitBtn');
        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Initiating...');

        $.ajax({
            url: "{{ route('wira.ai.initiate_bulk') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#bulkWiraCallModal').modal('hide');
                    toastr.success(response.message || "Bulk calls initiated successfully!");
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    toastr.error(response.message || "Failed to initiate bulk calls.");
                    submitBtn.prop('disabled', false).text('Initiate Bulk Call');
                }
            },
            error: function(xhr) {
                var msg = xhr.responseJSON ? xhr.responseJSON.message : "An error occurred.";
                toastr.error(msg);
                submitBtn.prop('disabled', false).text('Initiate Bulk Call');
            }
        });
    });

    function triggerCallAgain(sheetId) {
        var row = $('#wira-call-cell-' + sheetId).closest('tr');
        var name = row.find('td:eq(2) h6').text().trim();
        var mobile = row.find('td:eq(3) h6').text().trim();
        var position = row.find('td:eq(4) h6').text().trim();
        var company = row.find('td:eq(1) h6').text().trim();
        
        openWiraCallModal(sheetId, name, mobile, position, company);
    }

    function refreshWiraCallStatus(callId, sheetId) {
        var cell = $('#wira-call-cell-' + sheetId);
        var originalHtml = cell.html();
        cell.html('<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div>');
        
        $.ajax({
            url: "{{ url('wira-ai/refresh-status') }}/" + callId,
            type: "GET",
            success: function(response) {
                if (response.success) {
                    toastr.success("Status synced successfully!");
                    setTimeout(function() {
                        location.reload();
                    }, 500);
                } else {
                    toastr.error(response.message || "Failed to refresh status.");
                    cell.html(originalHtml);
                }
            },
            error: function() {
                toastr.error("An error occurred while refreshing status.");
                cell.html(originalHtml);
            }
        });
    }

    function viewWiraCallDetails(callId) {
        $('#wiraCallDetailsLoader').removeClass('d-none');
        $('#wiraCallDetailsContent').addClass('d-none');
        $('#wiraCallDetailsModal').modal('show');
        
        $.ajax({
            url: "{{ url('wira-ai/call-details') }}/" + callId,
            type: "GET",
            success: function(response) {
                if (response.success) {
                    var call = response.data;
                    
                    // Set Status Badge
                    var statusText = call.status.toUpperCase().replace('_', ' ');
                    $('#detail_status').text(statusText);
                    
                    // Interest
                    $('#detail_interest').text(call.interest ? call.interest.toUpperCase() : 'N/A');
                    
                    // Score
                    $('#detail_score').text(call.score !== null ? call.score : 'N/A');
                    
                    // Duration
                    $('#detail_duration').text(call.duration !== null ? call.duration : '0');
                    
                    // Audio Recording
                    var recContainer = $('#recording_container');
                    recContainer.empty();
                    if (call.recording_url) {
                        recContainer.html('<audio controls class="w-100" style="height: 32px;"><source src="' + call.recording_url + '" type="audio/mpeg">Your browser does not support the audio element.</audio>');
                    } else {
                        recContainer.html('<span class="text-muted fs-13">Recording not available</span>');
                    }
                    
                    // Transcript
                    var transBox = $('#detail_transcript');
                    transBox.empty();
                    if (call.transcript && call.transcript.length > 0) {
                        call.transcript.forEach(function(item) {
                            var roleLabel = item.role === 'assistant' ? 'AI Assistant' : 'Candidate';
                            var alertClass = item.role === 'assistant' ? 'alert-info' : 'alert-secondary';
                            transBox.append('<div class="alert ' + alertClass + ' p-2 mb-2"><strong class="d-block mb-1 fs-12 text-primary">' + roleLabel + ':</strong>' + item.content + '</div>');
                        });
                    } else {
                        transBox.html('<div class="text-center text-muted my-3">No transcript available for this call state.</div>');
                    }
                    
                    $('#wiraCallDetailsLoader').addClass('d-none');
                    $('#wiraCallDetailsContent').removeClass('d-none');
                } else {
                    toastr.error(response.message || "Failed to load call details.");
                    $('#wiraCallDetailsModal').modal('hide');
                }
            },
            error: function() {
                toastr.error("An error occurred while fetching details.");
                $('#wiraCallDetailsModal').modal('hide');
            }
        });
    }

    // Connect to real-time call status WebSocket
    $(document).ready(function() {
        var socketUrl = "wss://astro-buddy.in/AI/real-time-call-viewer";
        var ws = new WebSocket(socketUrl);

        ws.addEventListener("open", function() {
            console.log("Connected to Wira AI WebSocket Server.");
            setInterval(function() {
                if (ws.readyState === WebSocket.OPEN) {
                    ws.send(JSON.stringify({ type: "ping" }));
                }
            }, 20000);
        });

        ws.addEventListener("message", function(event) {
            try {
                var message = JSON.parse(event.data);
                if (message.type === "call_updated" && message.data) {
                    var call = message.data;
                    var sheetId = call.conversationCandidateId; // Maps to our local sheet ID
                    var callId = call.callId;
                    var status = call.status;

                    console.log("Real-time call update received:", call);

                    var badgeContainer = $("#wira-call-cell-" + sheetId);
                    if (badgeContainer.length > 0) {
                        var statusBadgeClass = "badge-secondary";
                        if (status === "initiated") statusBadgeClass = "badge-warning text-dark";
                        else if (status === "in_progress" || status === "finalizing") statusBadgeClass = "badge-info";
                        else if (status === "completed") statusBadgeClass = "badge-success";
                        else if (status === "failed") statusBadgeClass = "badge-danger";
                        else if (status === "no_answer") statusBadgeClass = "badge-dark";

                        var statusText = status.toUpperCase().replace("_", " ");
                        
                        var badgeHtml = '<div class="d-flex flex-column align-items-center gap-1">' +
                            '<span class="badge ' + statusBadgeClass + ' cursor-pointer" onclick="viewWiraCallDetails(\'' + callId + '\')">' +
                                statusText +
                            '</span>' +
                            '<div class="d-flex align-items-center gap-2 mt-1">';

                        if (["initiated", "in_progress", "finalizing"].includes(status)) {
                            badgeHtml += '<button class="btn btn-xxs btn-light p-1 shadow-none" onclick="refreshWiraCallStatus(\'' + callId + '\', ' + sheetId + ')" title="Refresh status" style="padding: 1px 4px !important; font-size: 10px;">' +
                                '<i class="fa fa-refresh"></i>' +
                                '</button>';
                        }
                        if (["completed", "failed", "no_answer"].includes(status)) {
                            badgeHtml += '<button class="btn btn-xxs btn-info p-1 shadow-none" onclick="viewWiraCallDetails(\'' + callId + '\')" title="View Call History/Details" style="padding: 1px 4px !important; font-size: 10px;">' +
                                '<i class="fa fa-eye"></i>' +
                                '</button>';
                        }

                        badgeHtml += '<button class="btn btn-xxs btn-outline-primary p-1 shadow-none" onclick="triggerCallAgain(' + sheetId + ')" title="Call Again" style="padding: 1px 4px !important; font-size: 10px;">' +
                            '<i class="fa fa-phone"></i>' +
                            '</button>' +
                            '</div></div>';

                        badgeContainer.html(badgeHtml);

                        if (["completed", "failed", "no_answer"].includes(status)) {
                            toastr.info("Call status updated to: " + statusText);
                            $.ajax({
                                url: "{{ url('wira-ai/call-details') }}/" + callId,
                                type: "GET"
                            });
                        }
                    }
                }
            } catch(e) {
                console.error("Error processing WebSocket message:", e);
            }
        });

        ws.addEventListener("close", function() {
            console.log("WebSocket connection closed. Reconnecting in 5 seconds...");
            setTimeout(function() {
                location.reload();
            }, 5000);
        });
    });
</script>
@endif
@endsection
