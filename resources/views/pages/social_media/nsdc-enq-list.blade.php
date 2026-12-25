@extends('master.master')
@section('title', 'Uploaded Resume List')
@section('content')
    <style>
        table,
        tbody,
        th {
            font-size: 16px !important;
            font-weight: 800 !important;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="content-body">
        <div class="container-fluid">

            <div class="row p-3">
                <div class="col-sm-12 border-right bg-primary" align="left" style="border-radius:10px;">
                    <h4 class="text-1 mb-1 text-dark p-1" style="color:aliceblue !important; ">Total :
                        {{ $nsdcenquirys->total() }}</h4>

                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-body col-xl-12">
                            <form id="enqForm" action="{{ url('social/search-nsdc') }}" method="POST">@csrf
                                <div class="row">


                                    <div class="col-md-2">
                                        <label for=""><b>Name</b></label>
                                        <input name="name" class="form-control" type="text" placeholder="Name">
                                    </div>

                                    <div class="col-md-2">
                                        <label for=""><b>Mobile</b></label>
                                        <input name="mobile" class="form-control" type="text" placeholder="Mobile">
                                    </div>

                                    <div class="col-md-2">
                                        <label for=""><b>Email</b></label>
                                        <input name="email" class="form-control" type="email" placeholder="Email">
                                    </div>

                                    <div class="col-md-2">
                                        <label for=""><b>Select Category</b></label>
                                        <select name="category" class="form-control">
                                            <option value="whiteforce">Whiteforce</option>
                                            <option value="happiestresume">Happiestresume</option>
                                            <option value="happyhire">Happyhire</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label for="">.</label>
                                        <a href="{{ url('social/nsdc-enquiry-list') }}"
                                            class="btn btn-warning col-md-12">Reset</a>
                                    </div>

                                    <div class="col-md-2">
                                        <label for="">.</label>
                                        <button type="submit" class="btn btn-info col-md-12">Search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table table-hover table-bordered table-striped" id="sortable">
                <thead class="bgl-dark">
                    <tr>
                        <th>
                            <h6 style="cursor: pointer">S.No</h6>
                        </th>

                        <th>
                            <h6 style="cursor: pointer">Name</h6>
                        </th>
                        <th>
                            <h6 style="cursor: pointer">Email</h6>
                        </th>
                        <th>
                            <h6 style="cursor: pointer">Mobile</h6>
                        </th>
                        <th>
                            <h6 style="cursor: pointer">Date/Time</h6>
                        </th>
                        <th>
                            <h6 style="cursor: pointer">Course</h6>
                        </th>
                        <th>
                            <h6 style="cursor: pointer">Status</h6>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($nsdcenquirys as $i => $nsdcenquiry)
                        <tr role="row">
                            <td class="text-black">
                                {{ $i + 1 + $nsdcenquirys->perPage() * ($nsdcenquirys->currentPage() - 1) }}.</td>

                            <td class="text-danger" style="position: relative">
                                <h6 style="display: inline-block; margin: 0;">{{ ucfirst($nsdcenquiry->name ?? 'Na') }}</h6>
                            </td>
                            <td class="text-black">{{ $nsdcenquiry->email ?? 'Na' }}</td>
                            <td class="text-black">{{ $nsdcenquiry->contact ?? 'Na' }}</td>
                            <td class="text-black">{{ $nsdcenquiry->created_at->format('dM, Y') }}</td>
                            <td class="text-black">{{ ucfirst($nsdcenquiry->course) }}</td>
                            <td>
                                @if ($nsdcenquiry->status == '0')
                                    <a href="javascript:;" onclick="changeStatus({{ $nsdcenquiry->id }})"
                                        class="btn btn-danger btn-sm">Not attended</a>
                                @else
                                    <a href="javascript:;" onclick="changeStatus({{ $nsdcenquiry->id }})"
                                        class="btn btn-success btn-sm">Attended</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>

            {{ $nsdcenquirys->appends($_GET)->links() }}

        </div>
    </div>

    <script>
        function changeStatus(id) {
            var contactId = id;
            $.ajax({
                url: '/contact-status-change',
                method: 'POST',
                data: {
                    id: contactId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    alert('Status updated successfully');
                    window.location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error updating status:', error);
                }
            });
        }
    </script>

@endsection
