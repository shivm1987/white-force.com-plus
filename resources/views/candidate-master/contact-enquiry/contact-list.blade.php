@extends('master.master')
@section('title', 'Uploaded Resume List')
@section('content')
    <style>
        table,
        tbody,
        th {
            font-size: 15px !important;
            font-weight: 500 !important;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="content-body">
        <div class="container-fluid">

            <div class="row p-3">
                <div class="col-sm-12 border-right bg-primary" align="left" style="border-radius:10px;">
                    <h4 class="text-1 mb-1 text-dark p-1" style="color:aliceblue !important; ">Total :
                        {{ $contacts->total() }}</h4>

                </div>
            </div>

            <div class="row">
                <div class="col-xl-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-body col-xl-12">
                            <form id="enqForm" action="{{ url('candidate-master/search-contact') }}" method="get">@csrf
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
                                            <option value="white-force">White-Force</option>
                                            <option value="happiestresume">Happiestresume</option>
                                            <option value="happyhire">Happyhire</option>
                                            <option value="happy-square">Happy-Square</option>
                                        </select>
                                    </div>


                                    <div class="col-md-2">
                                        <label for="">.</label>
                                        <button type="submit" class="btn btn-info col-md-12">Search</button>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="">.</label>
                                        <a href="{{ url('candidate-master/contact-enquiry') }}"
                                            class="btn btn-warning col-md-12">Reset</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <table id="example" class="table table-hover table-bordered ">
                            <thead class="bgl bgl-dark">
                                <tr>

                                    <th scope="col" class="ps-4" style="width: 50px;">
                                        <div class="form-check font-size-16">S.No.</div>
                                    </th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Mobile</th>
                                    <th scope="col">Time</th>
                                    <th scope="col">Category</th>

                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($contacts as $i => $contact)
                                    <tr>
                                        <th scope="row" class="ps-4">
                                            <div class="form-check font-size-16">
                                                {{ $i + 1 + $contacts->perPage() * ($contacts->currentPage() - 1) }}
                                            </div>
                                        </th>
                                        <td>
                                            <img src="{{ url($contact->image ?? 'profile_images/dummy.png') }}"
                                                alt="" class="avatar-sm rounded-circle me-2">
                                            <a href="#" class="text-body">{{ ucfirst($contact->name ?? 'Na') }}</a>
                                        </td>
                                        <td>{{ $contact->email ?? 'Na' }}</td>
                                        <td>{{ $contact->contact ?? 'Na' }}</td>
                                        <td>{{ $contact->created_at->format('dM, Y') }}</td>
                                        <td>{{ ucfirst($contact->from_website) }}</td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{ $contacts->appends($_GET)->links() }}
                </div>
            </div>
        </div>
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
