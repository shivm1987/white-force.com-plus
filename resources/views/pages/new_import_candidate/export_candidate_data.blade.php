@extends('master.master')
@section('title', 'New Candidate Upload')
@section('content')


<style>
    .deznav .metismenu {
        padding-top: 25px;
        padding-bottom: 15px;
    }
</style>
<div class="content-body" style="min-height:unset !important;">
    <div class="container-fluid">
        {{--  <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">

            <div class="card col-12">
                <div class="card-header">
                    <div class="col-6 ">
                        <h4 class="card-title mb-2 " style="font-size: 17px !important;
                    font-weight: 600;">Get Candidate Data</h4>
                    </div>
                    <div class="col-6 d-flex justify-content-end ">
                        <div class="badge badge-secondary"
                            style="font-size: 15px;padding-right: 20px;padding-left: 20px;padding-top: 9px;margin-right:1px;padding-bottom:9px;">
                            {{ $candidateCount ?? 0 }}</div>

                    </div>
                </div>

                <div class="card-body">
                    <form
                        action="{{ url('export-new-candidate-data') }}"
                        method="POST">
                        @csrf
                        <div class="row col-md-12">
                            <div class="col-md-3">
                                <label for="">Candidate Type</label>
                                <select name="candidate_type" id="candidate_type" class="form-control">
                                    <option value="all" {{ old('candidate_type', $candidateType ?? '' )=='all'
                                        ? 'selected' : '' }}>Select All</option>
                                    <option value="new" {{ old('candidate_type', $candidateType ?? '' )=='new'
                                        ? 'selected' : '' }}>New Candidate</option>
                                    <option value="existing" {{ old('candidate_type', $candidateType ?? ''
                                        )=='existing' ? 'selected' : '' }}>Existing Candidate</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="">Select Location</label>
                                <select name="location" id="location" class="form-control">
                                    <option value="" {{ old('location') == $location ? 'selected' : '' }}>Select Location</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="">Select Role</label>
                                <select name="role" id="role" class="form-control">
                                    <option value="" {{ old('role') == $role ? 'selected' : '' }}>Select Role</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for=""></label>
                                <button class="btn btn-primary col-md-12 "
                                    type="submit">Get Excel Data</button>
                            </div>
                        </div>
                    </form>
                    <hr>
                </div>
            </div>
        
        </div>  --}}
        <div class="form-head  mb-1 d-flex flex-wrap align-items-center">
            <div class="card col-12">
                <div class="card-header">
                    <div class="col-6">
                        <h4 class="card-title">New & Existing Candidate List</h4>
                    </div>
                    <div class="col-6 d-flex justify-content-end ">
                        <div class="badge badge-secondary"
                            style="font-size: 15px;padding-right: 20px;padding-left: 20px;padding-top: 9px;margin-right:1px;padding-bottom:9px;">
                            {{ $mergedCount ?? 0 }}</div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ url('get-candidate-data') }}"
                        method="get">
                        <div class="row col-md-12">
                            <div class="col-md-2">
                                <label for="">Candidate Type</label>
                               <select name="candidate_type" id="candidate_type1" class="form-control">
                                <option value="all" {{ old('candidate_type', $candidateType ?? '' )=='all'
                                    ? 'selected' : '' }}>Select All</option>
                                <option value="new" {{ old('candidate_type', $candidateType ?? '' )=='new'
                                    ? 'selected' : '' }}>New Candidate</option>
                                <option value="existing" {{ old('candidate_type', $candidateType ?? ''
                                    )=='existing' ? 'selected' : '' }}>Existing Candidate</option>
                            </select>
                         </div>
                            <div class="col-md-2">
                                <label for="">Select Location</label>
                                <select name="location" id="location1"  class="form-control">
                                    <option value="" {{ old('location') == $location ? 'selected' : '' }}>Select Location</option>
                                    {{--  @foreach ($candidate as $obj)
                                    <option value="{{ $obj['location'] }}">{{ $obj['location'] }}</option>
                                    @endforeach  --}}
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="">Select Role</label>
                                <select name="role" id="role1" class="form-control">
                                    <option value="" {{ old('role') == $role ? 'selected' : '' }}>Select Role</option>
                                </select>
                            </div>

                            {{--  <div class="col-sm-2">
                                <label>Select Date</label>
                                <input name="date_range" class="form-control datepicker" autocomplete="off"
                                    value="{{ request('date_range') }}" placeholder="Select Date"
                                    id="date_range">
                            </div>  --}}
                            <div class="col-md-2">
                                <label for=""></label>
                                <button class="btn btn-primary col-md-12"
                                    type="submit">Search</button>
                            </div>
                            {{--  <div class="col-md-2">
                                <label for=""></label>
                                <a href="{{ url('export-new-candidate-data') }}?{{ http_build_query(request()->all()) }}"
                                    class="btn btn-success col-md-12">
                                    Export Excel
                                </a>
                            </div>  --}}
                            <div class="col-md-2">
                                <label for=""></label>
                                <a href="{{ url('https://white-force.com/plus/get-candidate-data') }}?{{ http_build_query(request()->all()) }}"
                                    class="btn btn-info col-md-12">
                                   Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <hr>
                    <div class="col-xl-12 col-lg-12">
                        <div class="card-body">
                            <div class="table-responsive">
                                <!-- @if (Session::has('success'))
                                                    <div class="alert alert-success alert-dismissible alert-alt fade show">
                                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                            aria-label="btn-close">
                                                        </button>
                                                        <strong>{{ session('success') }}</strong>
                                                    </div>
                                                @endif -->
                                <div id="example_wrapper" class="dataTables_wrapper">
                                    @if(count($mergedCandidatesView) > 0)
                                    <table class="table table-striped"
                                        style="min-width: 845px" role="grid"
                                        aria-describedby="example_info">
                                        <thead>
                                            <tr role="row">
                                                <th class="sorting_asc " tabindex="0"
                                                    aria-controls="example" rowspan="1"
                                                    colspan="1" aria-sort="ascending"
                                                    aria-label="Name: activate to sort column descending"
                                                    style="width: 20.641px;">
                                                    S.No</th>
                                                <th class="sorting text-center" tabindex="0"
                                                    aria-controls="example" rowspan="1"
                                                    colspan="1"
                                                    aria-label="Position: activate to sort column ascending"
                                                    style="width: 240.891px;">
                                                    Name</th>
                                                <th class="sorting text-center" tabindex="0"
                                                    aria-controls="example" rowspan="1"
                                                    colspan="1"
                                                    aria-label="Age: activate to sort column ascending"
                                                    style="width: 47.3281px;">
                                                    Mobile</th>
                                                <th class="sorting text-center" tabindex="0"
                                                    aria-controls="example" rowspan="1"
                                                    colspan="1"
                                                    aria-label="Salary: activate to sort column ascending"
                                                    style="width: 200px;">Role
                                                </th>
                                                <th class="sorting text-center" tabindex="0"
                                                    aria-controls="example" rowspan="1"
                                                    colspan="1"
                                                    aria-label="Salary: activate to sort column ascending"
                                                    style="width: 200px;">Location
                                                </th>
                                                <th class="sorting text-center" tabindex="0"
                                                    aria-controls="example" rowspan="1"
                                                    colspan="1"
                                                    aria-label="Salary: activate to sort column ascending"
                                                    style="width: 200px;">Candidate Type
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mergedCandidatesView as $index =>
                                            $obj)
                                            <tr>
                                                <td>
                                                    <h6>

                                                        &nbsp;{{ ++$index }}.
                                                    </h6>
                                                </td>
                                                <td class="text-center">
                                                    <h6 class="text-primary">
                                                        {{
                                                        ucwords($obj['name'])
                                                        }} </h6>
                                                </td>
                                                {{--  <td class="text-center">
                                                    <h6 class="text-primary">
                                                        {{
                                                        ucwords($obj->email ?? '-')
                                                        }} </h6>
                                                </td>  --}}
                                                <td class="text-center">
                                                    <div>
                                                        <h6>{{
                                                            $obj['mobile']
                                                            }}</h6>

                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <h6>@if(!empty($obj['designation']))
                                                            {{ $obj['designation'] }}
                                                            @else
                                                            -
                                                        @endif</h6>

                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <h6>{{
                                                            $obj['location']
                                                            }}</h6>

                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <h6 class="text-center">
                                                            {{
                                                            $obj['type']
                                                            ?? '-' }}
                                                        </h6>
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
            </div>
            <div class="d-flex justify-content-center">
                <div class="m-auto">{{ $mergedCandidatesView->appends(request()->query())->links() }}</div>
            </div>
        </div>

    </div>
</div>
<script src="{{ url('assets') }}/vendor/global/global.min.js"></script>
<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<!-- Datatable -->
<script src="{{ url('assets') }}/vendor/datatables/js/jquery.dataTables.min.js">
</script>
<script src="{{ url('assets') }}/js/plugins-init/datatables.init.js"></script>
<script src="{{ url('assets') }}/js/custom.js"></script>
<script src="{{ url('assets') }}/js/deznav-init.js"></script>
<script src="{{ url('assets') }}/js/demo.js"></script>
<script src="{{ url('assets') }}/js/styleSwitcher.js"></script>
//
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" type="text/css"
    href="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.css" />
<script
    src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js">
</script>
<script
    src="https://cdn.jsdelivr.net/npm/daterangepicker@3.1.0/daterangepicker.min.js">
</script>
//
<script>
    document.addEventListener('DOMContentLoaded', function () {

    const selectedCandidateType = "{{ old('candidate_type', $candidateType ?? '') }}";
    const selectedLocation = "{{ old('location', $location ?? '') }}";
    const selectedRole = "{{ old('role', $role ?? '') }}";

    function setupDropdowns(candidateTypeId, locationId, roleId) {

        const candidateTypeSelect = document.getElementById(candidateTypeId);
        const locationSelect = document.getElementById(locationId);
        const roleSelect = document.getElementById(roleId);

        // 🎯 Static Role Categories
        const roleCategories = [
            "Delivery","Nurse / Compounder","Sales","Driver","Mechanic",
            "Cook / Chef","Waiter / Steward","Labour/Helper","Carpenter",
            "Customer Support / TeleCaller","Video Editor","Warehouse / Logistics",
            "Accountant","Technician","Receptionist","Manufacturing",
            "Electrician","Plumber","Refrigerator & AC Technician",
            "Recruiter / HR / Admin","Back Office / Data Entry",
            "Digital Marketing","Graphic / Web Designer",
            "IT / Hardware / Network Engineer","Marketing","Cashier",
            "Peon","Housekeeping","IT / Software / Data Analyst"
        ];

        // 📍 Load Locations
        function loadLocations(candidateType, selectedLoc = '') {
        locationSelect.innerHTML = '<option value="">Loading...</option>';
        locationSelect.disabled = true; 
        fetch(`get-location-by-candidate_type?candidate_type=${candidateType}`)
        .then(res => res.json())
        .then(data => {
        let options = '<option value="">Select Location</option>';
        data.forEach(loc => {
        const isSelected = loc === selectedLoc ? 'selected' : '';
        options += `<option value="${loc}" ${isSelected}>${loc}</option>`;
        });
        
        locationSelect.innerHTML = options;
        
        locationSelect.disabled = false;
        })
        .catch(err => {
        console.error('Error:', err);
        locationSelect.innerHTML = '<option>Error loading</option>';
        locationSelect.disabled = false;
        });
        }

        // 🎯 Load Roles (STATIC)
        function loadRoles(selectedR = '') {
            roleSelect.innerHTML = '<option value="">Select Role</option>';

            roleCategories.forEach(role => {
                const isSelected = role === selectedR ? 'selected' : '';
                roleSelect.innerHTML += `<option value="${role}" ${isSelected}>${role}</option>`;
            });
        }

        // 🔄 Events
        candidateTypeSelect.addEventListener('change', function () {
            loadLocations(this.value);
        });

        // 🚀 Initial Load
        loadRoles(selectedRole);

        if (selectedCandidateType) {
            loadLocations(selectedCandidateType, selectedLocation);
        }
    }

    setupDropdowns('candidate_type1', 'location1', 'role1');
});


// 📅 Datepicker
$('.datepicker').daterangepicker({
    autoUpdateInput: false,
    locale: { cancelLabel: 'Clear' }
});

$('.datepicker').on('apply.daterangepicker', function(ev, picker) {
    $(this).val(
        picker.startDate.format('DD/MM/YYYY') + ' - ' +
        picker.endDate.format('DD/MM/YYYY')
    );
});

$('.datepicker').on('cancel.daterangepicker', function() {
    $(this).val('');
});
</script>
@endsection
