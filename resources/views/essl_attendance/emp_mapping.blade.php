@extends('master.master')
@section('title', 'WF Attendance')
@section('content')
<div class="content-body">
    <div class="container-fluid">


<div class="form-head mb-sm-5 mb-3 d-flex flex-wrap align-items-center">
    <div class="card col-12">
        <div class="card-header d-sm-flex d-block">
            <div class="col-3">
                <h4 class="card-title mb-2">Employee Mapping Upload:
                </h4>
            </div>
            <div class="col-8 ">
                <div class="row">
                    <div class="col-8">
                        <div class="form-file">
                           <form action="{{ route('emp.mapping.upload') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="file" class="form-control" name="mapping_file" required>
                        </div>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-primary">
                            Upload Mapping
                        </button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card col-12">
    <div class="card-header">
        <div class="col-6">
            <h4 class="card-title">Employee Mapping List</h4>
        </div>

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
                    <div id="example_wrapper" class="dataTables_wrapper">
                        @if(count($mappings))

                       <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Employee Code</th>
                                    <th>Department</th>
                                    <th>Manager</th>
                                    <th>Weekly Off</th>
                                    <th>Sunday Working</th>
                                    <th>Single Punch</th>
                                    <th>Shift Start</th>
                                    <th>Shift End</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mappings as $index => $row)
                                <tr>
                                    <td>{{ $mappings->firstItem() + $index }}</td>
                                    <td>{{ $row->employee_code ?? '-' }}</td>
                                    <td>{{ $row->department ?? '-' }}</td>
                                    <td>{{ $row->manager ?? '-' }}</td>
                                    <td>{{ $row->weekly_off ?? '-' }}</td>
                                    <td>
                                        @if($row->working_sunday)
                                        <span class="badge bg-success">Yes</span>
                                        @else
                                        <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($row->allow_single_punch)
                                        <span class="badge bg-info">Allowed</span>
                                        @else
                                        <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                        
                                    <td>
                                        {{ $row->shift_start ?
                                        \Carbon\Carbon::parse($row->shift_start)->format('h:i A') : '-'
                                        }}
                                    </td>
                        
                                    <td>
                                        {{ $row->shift_end ?
                                        \Carbon\Carbon::parse($row->shift_end)->format('h:i A') : '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-danger">
                                        No Data Found
                                    </td>
                                </tr>
                                @endforelse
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
    <div class="m-auto">{{ $mappings->links() }}</div>
</div>

</div>
</div>
@endsection
