@extends('master.master')
@section('title', 'New Candidate Upload')
@section('content')


<style>
    .deznav .metismenu {
        padding-top: 25px;
        padding-bottom: 15px;
    }
</style>
<div class="content-body">
    <div class="container-fluid">
        <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
            <div class="card col-12">
                <div class="card-header d-sm-flex d-block">
                    <div class="col-3">
                        <h4 class="card-title mb-2">New Candidate Upload:</h4>
                    </div>
                    <div class="col-6 ">
                        <div class="row">
                            <div class="col-8">
                                <div class="form-file">
                                    <form action="{{ url('candidate-master/new-import-candidate') }}"
                                        style="display:inline;" method="post"
                                        enctype="multipart/form-data"
                                        id="excelForm">
                                        @csrf
                                        <input type="file"
                                            class="form-file-input form-control"
                                            name="file" id="sheet" required>
                                </div>
                            </div>
                            <div class="col-4">
                                <button type="submit" class="btn btn-info">+
                                    Import Sheet</button>
                            </div>
                            </form>
                        </div>
                    </div>
                    <a href="{!! url('assets/new_candidate_import_sheet/new_candidate_import_sheet.xlsx') !!}"
                        class="btn btn-success me-3" download><i
                            class="las la-download scale3 me-2"></i>Download
                        Sample Sheet</a>
                </div>
            </div>
            <div class="card col-12">
                <div class="card-header">
                    <div class="col-6">
                        <h4 class="card-title">Candidate List</h4>
                    </div>
                    <div class="col-6 d-flex justify-content-end ">
                        <div class="badge badge-secondary"
                            style="font-size: 15px;padding-right: 20px;padding-left: 20px;padding-top: 9px;margin-right:1px;padding-bottom:9px;">
                            {{ $candidateCount ?? 0 }}</div>

                    </div>
                </div>


                <div class="card-body">
                    <form action="{{ url('candidate-master/new-import-candidate') }}" method="get">
                            <div class="row col-md-12">
                                <div class="col-md-2">
                                    <label for="">Start Date</label>
                                    <input type="date" name="fromDate" class="form-control"  value="{{ old('fromDate', request('fromDate')) }}"
                                        >
                                </div>
                                <div class="col-md-2">
                                    <label for="">End Date</label>
                                    <input type="date" name="toDate" = class="form-control" value="{{ old('toDate', request('toDate')) }}"
                                       >
                                </div>
                                <div class="col-md-3">
                                    <label for="">Role</label>
                                    <input type="text" name="role" = class="form-control" value="{{ old('role', request('role')) }}"
                                       >
                                </div>
                                <div class="col-md-3">
                                    <label for="">Location</label>
                                    <input type="text" name="location" = class="form-control" value="{{ old('location', request('location')) }}"
                                       >
                                </div>
                                <div class="col-md-2">
                                    <label for=""></label>
                                    <button class="btn btn-info col-md-12" type="submit"
                                       >Search</button>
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
                                <div id="example_wrapper"
                                    class="dataTables_wrapper">
                                    @if(count($candidate))
                                    <table class="table table-striped"
                                        style="min-width: 845px" role="grid"
                                        aria-describedby="example_info">
                                        <thead>
                                            <tr role="row">
                                                <th class="sorting_asc "
                                                    tabindex="0"
                                                    aria-controls="example"
                                                    rowspan="1" colspan="1"
                                                    aria-sort="ascending"
                                                    aria-label="Name: activate to sort column descending"
                                                    style="width: 20.641px;">
                                                    S.No</th>

                                                <th class="sorting text-center"
                                                    tabindex="0"
                                                    aria-controls="example"
                                                    rowspan="1" colspan="1"
                                                    aria-label="Position: activate to sort column ascending"
                                                    style="width: 240.891px;">
                                                     Name</th>
                                                <th class="sorting text-center"
                                                    tabindex="0"
                                                    aria-controls="example"
                                                    rowspan="1" colspan="1"
                                                    aria-label="Office: activate to sort column ascending"
                                                    style="width: 117.938px;">
                                                    Email</th>
                                                <th class="sorting text-center"
                                                    tabindex="0"
                                                    aria-controls="example"
                                                    rowspan="1" colspan="1"
                                                    aria-label="Age: activate to sort column ascending"
                                                    style="width: 47.3281px;">
                                                    Mobile</th>

                                                <th class="sorting text-center"
                                                    tabindex="0"
                                                    aria-controls="example"
                                                    rowspan="1" colspan="1"
                                                    aria-label="Salary: activate to sort column ascending"
                                                    style="width: 200px;">Role
                                                </th>
                                                <th class="sorting text-center"
                                                    tabindex="0"
                                                    aria-controls="example"
                                                    rowspan="1" colspan="1"
                                                    aria-label="Salary: activate to sort column ascending"
                                                    style="width: 200px;">Location
                                                </th>
                                                <th class="sorting text-center"
                                                    tabindex="0"
                                                    aria-controls="example"
                                                    rowspan="1" colspan="1"
                                                    aria-label="Salary: activate to sort column ascending"
                                                    style="width: 200px;">Created Date
                                                </th>
                                                <th class="sorting text-center"
                                                    tabindex="0"
                                                    aria-controls="example"
                                                    rowspan="1" colspan="1"
                                                    aria-label="Salary: activate to sort column ascending"
                                                    style="width: 200px;">Created By
                                                </th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($candidate as $index =>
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
                                                        ucwords($obj->name)
                                                        }} </h6>
                                                </td>
                                                <td class="text-center">
                                                    <h6 class="text-primary">
                                                        {{
                                                        ucwords($obj->email ?? '-')
                                                        }} </h6>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <h6>{{
                                                            $obj->mobile
                                                            }}</h6>

                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <h6>{{
                                                            $obj->designation
                                                            }}</h6>

                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <h6>{{
                                                            $obj->location
                                                            }}</h6>

                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <h6 class="text-center">
                                                            {{
                                                            $obj->created_at->format('d/m/Y')
                                                            ?? '-' }}
                                                        </h6>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div>
                                                        <h6 class="text-center">
                                                            {{
                                                            $obj->createdBy->name}}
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
                <div class="m-auto">{{ $candidate ->links() }}</div>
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

@endsection
