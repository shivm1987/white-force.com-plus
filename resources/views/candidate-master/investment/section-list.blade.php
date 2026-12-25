@extends('master.master')
@section('title', 'Uploaded Resume List')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <div class="content-body">
        <div class="container-fluid">

            <div class="row p-3">
                <div class="col-sm-12 border-right bg-primary" align="left" style="border-radius:10px;">
                    <h4 class="text-1 mb-1 text-dark p-1" style="color:aliceblue !important; ">Total
                        :{{ count($investorUpdateList) }}
                    </h4>

                </div>
            </div>

            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div id="searchResult">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col" class="ps-4" style="width: 50px;">
                                            <div class="form-check font-size-16">S.No.</div>
                                        </th>
                                        <th scope="col">Name</th>
                                        <th scope="col">description</th>
                                        <th scope="col">icon</th>
                                        <th scope="col">is_active</th>
                                        <th scope="col">Uploade Document</th>
                                        <th scope="col">Action</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($investorUpdateList as $i => $investorUpdate)
                                        <tr>
                                            <th scope="row" class="ps-4">
                                                <div class="form-check font-size-16">
                                                    {{ $i + 1 + $investorUpdateList->perPage() * ($investorUpdateList->currentPage() - 1) }}
                                                </div>
                                            </th>
                                            <td>{{ $investorUpdate->name ?? '-' }} </td>
                                            <td><span
                                                    class="text-body">{{ ucfirst($investorUpdate->description ?? 'Na') }}</span>
                                            </td>
                                            <td>{!! $investorUpdate->icon !!}</td>
                                            <td>{{ $investorUpdate->is_active ?? 'Na' }}</td>

                                            <td>
                                                <a href="javascript:"
                                                    onclick="uploadeDocuments('{{ url('candidate-master/uploade-document' . '?id=' . $investorUpdate->id) }}')"
                                                    class="btn btn-primary btn-sm">Uploade</a>
                                            </td>

                                            <td><a
                                                    href="{{ url('candidate-master/investor-Delete', $investorUpdate->id) }}"><i
                                                        class="fa fa-trash-o" style="font-size:20px;color:red"></i></a>

                                                <a
                                                    href="{{ url('candidate-master/investor-update-edit', $investorUpdate->id) }}"><i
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

                        {{ $investorUpdateList->appends($_GET)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true"></div>
    <script>
        function uploadeDocuments(url) {
            $.get(url, function(rs) {
                $('#staticBackdrop').html(rs);
                $('#staticBackdrop').modal('show');
            });
        }

        function updateCountValue(count) {
            $('#totalCountDiv').html('Total Investors: ' + count);
        }
        @if ($investorUpdateList->isNotEmpty())
            updateCountValue({{ $investorUpdateList->total() }});
        @endif
    </script>


@endsection
