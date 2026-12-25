@extends('master.master')
@section('title', 'Uploaded Resume List')
@section('content')

    <div class="content-body">
        <div class="container-fluid">

            <div class="row p-3">
                <div class="col-sm-12 border-right bg-primary" align="left" style="border-radius:10px;">
                    <h4 class="text-1 mb-1 text-dark p-1" style="color:aliceblue !important; ">Total : {{ count($investors) }}
                    </h4>

                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-body col-xl-12">

                            <div class="row">




                                <div class="col-md-2">
                                    <label for="">.</label>
                                    <a href="{{ url('candidate-master/create-investment') }}"
                                        class="btn btn-info col-md-12">Add new</a>
                                </div>




                            </div>

                        </div>
                    </div>
                </div>
            </div>


            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div id="searchResult">
                            <table class="table project-list-table table-nowrap align-middle table-borderless">
                                <thead>
                                    <tr>
                                        <th scope="col" class="ps-4" style="width: 50px;">
                                            <div class="form-check font-size-16">S.No.</div>
                                        </th>
                                        <th scope="col">Tilte</th>
                                        <th scope="col">description</th>
                                        <th scope="col">file</th>

                                        <th scope="col">section</th>

                                        <th scope="col">For Website</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Action</th>


                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($investors as $i => $investor)
                                        <tr>
                                            <th scope="row" class="ps-4">
                                                <div class="form-check font-size-16">
                                                    {{ $i + 1 + $investors->perPage() * ($investors->currentPage() - 1) }}
                                                </div>
                                            </th>
                                            <td>
                                                <img src="{{ url($investor->image ?? 'profile_images/dummy.png') }}"
                                                    alt="" class="avatar-sm rounded-circle me-2">
                                                <a href="#"
                                                    class="text-body">{{ ucfirst($investor->title ?? 'Na') }}</a>
                                            </td>
                                            <td><span class="text-body">{{ ucfirst($investor->description ?? 'Na') }}</span>
                                            </td>
                                            <td><a
                                                    href="{{ url($investor->file ?? '-') }}">{{ $investor->file ?? 'Na' }}</a>
                                            </td>

                                            <td>{{ $investor->section ?? 'Na' }}</td>

                                            <td>{{ $investor->website ?? 'Na' }}</td>
                                            @if (!empty($investor->file > 0))
                                                <td><a class="btn btn-success btn-sm">Yes</a></td>
                                            @else
                                                <td><a class="btn btn-danger btn-sm">No</a></td>
                                            @endif
                                            <td><span onclick="confirmDelete({{ $investor->id }})"><i class="fa fa-trash-o"
                                                        style="font-size:20px;color:red"></i></span>
                                                <a href="{{ url('candidate-master/investment-edit', $investor->id) }}"><i
                                                        class="fa fa-pencil-square"
                                                        style="font-size:20px;color:green"></i></a>
                                            </td>

                                        </tr>
                                    @empty
                                        <p>No data available.</p>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{ $investors->appends($_GET)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function updateCountValue(count) {
            $('#totalCountDiv').html('Total Investors: ' + count);
        }
        @if ($investors->isNotEmpty())
            updateCountValue({{ $investors->total() }});
        @endif

        function confirmDelete(contactId) {
            if (confirm('Are you sure you want to delete this record?')) {
                $.ajax({
                    url: 'delete-financial-report/' + contactId,
                    type: 'GET',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        alert('Record deleted successfully!');
                        location.reload();
                    },
                    error: function(xhr) {
                        alert('Something went wrong. Please try again.');
                    }
                });
            }
        }
    </script>

    </script>
@endsection
