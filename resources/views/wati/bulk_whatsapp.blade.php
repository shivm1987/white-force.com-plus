
@extends('master.master')
@section('title', 'Calling Sheet')
@section('content')


<style>
    .deznav .metismenu {
        padding-top: 25px;
        padding-bottom: 15px;
    }
</style>
<div class="content-body">
    <div class="container-fluid">
        <div class="card col-12">
            <div class="card-header d-sm-flex d-block">
                <div class="">
                    <h4 class="card-title mb-2">Bulk WhatsApp:</h4>

                </div>
            </div>
        </div>
        <div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
            <div class="card col-12">
                <div class="card-header d-sm-flex d-block">


                  <div class="col-12">
                    <div class="">
                        <form action="{{ url('/import-contacts') }}" method="POST"
                            enctype="multipart/form-data">

                            @csrf

                            <div class="row">
                                <div class="col-2">
                                    <div class="mb-3">

                                        <input type="file" name="file" class="form-control"
                                            required>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="mb-3">

                                        <select name="user_id" class="form-control" required>
                                            <option value="">-- Select User --</option>
                                            @foreach($users as $user)
                                            <option value="{{ $user->id }}">
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="mb-3">

                                        <select name="template_name" class="form-control"
                                            required>
                                            <option value="">-- Select Template --</option>
                                            @foreach($templates as $template)
                                            <option value="{{ $template }}">
                                                {{ $template }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-3 mb-3">
                                    <button class="btn btn-success w-100">
                                        Upload & Send WhatsApp
                                    </button>
                                </div>
                                <div class="col-3 mb-3">
                                    <a class="btn btn-primary  w-100" href="{!! url('assets/excel/bulk_whatsapp.xlsx') !!}" download="">Download Sheet</a>

                                </div>
                            </div>
                        </form>

                    </div>
                </div>



                </div>
            </div>
            <div class="card col-12">
                <div class="card-header">
                    <div class="col-6">
                        <h4 class="card-title">Contact List</h4>
                    </div>
                    {{--  <div class="col-6 d-flex justify-content-end ">
                        <div class="badge badge-secondary"
                            style="font-size: 15px;padding-right: 20px;padding-left: 20px;padding-top: 9px;margin-right:1px;padding-bottom:9px;">
                            {{ $count ?? 0 }}</div>

                    </div>  --}}
                </div>


                <div class="card-body">
                    <div class="col-xl-12 col-lg-12">
                        <div class="card-body">
                            <!-- <fieldset class="checkbox-group"> -->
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
                                    @if(count($contactList ) > 0)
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
                                                    aria-label="Position: activate to sort column ascending"
                                                    style="width: 240.891px;">
                                                     Mobile</th>
                                                <th class="sorting text-center"
                                                    tabindex="0"
                                                    aria-controls="example"
                                                    rowspan="1" colspan="1"
                                                    aria-label="Office: activate to sort column ascending"
                                                    style="width: 117.938px;">
                                                    Status</th>
                                                <th class="sorting text-center"
                                                    tabindex="0"
                                                    aria-controls="example"
                                                    rowspan="1" colspan="1"
                                                    aria-label="Age: activate to sort column ascending"
                                                    style="width: 47.3281px;">
                                                    Date</th>


                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($contactList as $index =>
                                            $obj)
                                            <tr>
                                                <td>
                                                    <h6>
                                                        <input type="checkbox"
                                                            name="chk"
                                                            value="{{ $obj->id }}">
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
                                                        $obj->mobile
                                                        }}
                                                    </h6>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <h6>{{
                                                            $obj->status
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
                <div class="m-auto">{{ $contactList ->links() }}</div>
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

        deleteAll.addEventListener('click', () => {
            var string = arrayOfIds.toString();
            console.log(string);
            window.open('bulk_delete?id=' + string, "_self");
        });
</script>
@endsection
