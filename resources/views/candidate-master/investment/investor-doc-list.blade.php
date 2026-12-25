@extends('master.master')
@section('title', 'Uploaded Resume List')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <div class="content-body">
        <div class="container-fluid">

            <div class="row p-3">
                <div class="col-sm-12 border-right bg-primary" align="left" style="border-radius:10px;">
                    <h4 class="text-1 mb-1 text-dark p-1" style="color:aliceblue !important; ">Total :
                        :{{ count($investorDocs) }}
                    </h4>

                </div>
            </div>



            <div class="col-xl-12 col-lg-12">




                <div class="card">
                    <div class="card-body">
                        <div id="searchResult">
                            <table class="table table-striped">
                                <thead>
                                    <tr align="center">
                                        <th>S.no</th>
                                        <th>Section</th>
                                        <th>Name</th>
                                        <th>File</th>
                                        <th>Icon</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($investorDocs as $key => $investorDoc)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>{{ $investorDoc->investorUpdate->name ?? '-' }}</td>
                                            <td>{{ $investorDoc->name }}</td>
                                            <td><a href="{{ url('src/' . $investorDoc->file) }}">{{ $investorDoc->file ?? '-' }}
                                            </td>
                                            <td>{!! $investorDoc->icon !!}</td>
                                            <td><a href="{{ url('candidate-master/investor-doc-edit', $investorDoc->id) }}"><i
                                                        class="fa fa-pencil-square"
                                                        style="font-size:20px;color:green"></i></a>

                                                <a
                                                    href="{{ url('candidate-master/investor-doc-Delete', $investorDoc->id) }}"><i
                                                        class="fa fa-trash-o" style="font-size:20px;color:red"></i></a>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function updateCountValue(count) {
            $('#totalCountDiv').html('Total Investors: ' + count);
        }
        @if ($investorDocs->isNotEmpty())
            updateCountValue({{ $investorDocs->total() }});
        @endif
    </script>
@endsection
