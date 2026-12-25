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
                <div class="col-sm-3 border-right bg-primary" align="center" >
                    <h4 class="text-15 mb-1 text-dark p-1" style="color:aliceblue !important;">Total</h4>
                    <span class="h3 mb-0">
                        <span id="joined-q1" style="color:aliceblue !important;">{{ count($contacts) }}</span>
                    </span>
                </div>                    
                <div class="col-sm-3 border-right bg-success p-1" align="center">
                    <h4 class="text-15 mb-1 text-dark" style="color:aliceblue !important;">Success</h4>
                    <span class="h2 font-weight-bold mb-0">
                        <span id="joined-q2" style="color:aliceblue !important;">1</span>
                    </span>
                </div>
                <div class="col-sm-3 border-right bg-info p-1" align="center">
                    <h4 class="text-15 mb-1 text-dark" style="color:aliceblue !important;">Pending</h4>
                    <span class="h2 font-weight-bold mb-0">
                        <span id="joined-q3" style="color:aliceblue !important;">
                            1
                        </span>
                    </span>
                </div>
                <div class="col-sm-3 order-right bg-warning p-1" align="center">
                    <h4 class="text-15 mb-1 text-dark" style="color:aliceblue !important;">Faild</h4>
                    <span class="h2 font-weight-bold mb-0" style="color:aliceblue !important;">
                        <span id="joined-q15">
                            1
                        </span>
                    </span>
                </div>
            </div>

            <div class="card col-xl-12">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div class="col-4">
                        <h4>Uploaded Resume List</h4>
                    </div>
                    <div class="col-4">
                        <h4>Today Edit Resume : 1</h4>
                    </div>
                    <div class="col-2" id="totalCountDiv">

                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-body col-xl-12">
                            <form class="p-2" action="{{ url('search-contact') }}" method="post">@csrf
                                <div class="d-flex">
                                    <div class="d-none d-sm-block ms-3 align-self-center">
            
                                    </div>
                                    <div class="col-sm-4 align-self-center">
                                        <div class="position-relative">
                                            <input name="name" class="form-control" type="text" placeholder="Name">
                                        </div>
                                    </div>
                                    <div class="col-sm-4 align-self-center" style="margin-left: 20px;">
                                        <div class="position-relative">
                                            <input name="email" class="form-control" type="email" placeholder="Email">
                                        </div>
                                    </div>
                                    <div class="col-sm-4 align-self-center" style="margin-left: 20px;">
                                        <div class="position-relative">
                                            <input name="mobile" class="form-control" type="text" placeholder="Mobile">
                                        </div>
                                    </div>
                                    
            
                                    <div class="d-none d-sm-block ms-3 align-self-center">
                                        <div class="position-relative">
                                            <a href="{{ url('contact-enquiry') }}" class="btn btn-primary">Reset</a>
                                        </div>
                                    </div>
                                    <div class="d-none d-sm-block ms-3 align-self-center">
                                        <div class="position-relative">
                                            <button type="submit" class="btn btn-primary">Search</button>
                                        </div>
                                    </div>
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
                        <div id="searchResult">
                            <table class="table project-list-table table-nowrap align-middle table-borderless">
                                <thead>
                                    <tr>
                                        <th scope="col" class="ps-4" style="width: 50px;">
                                            <div class="form-check font-size-16">S.No.</div>
                                        </th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Address</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Mobile</th>
                                        <th scope="col">Time</th>
                                        <th scope="col">Status</th>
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
                                            <td><span
                                                    class="badge bg-success-subtle text-success  mb-0">{{ ucfirst($contact->address ?? 'Na') }}</span>
                                            </td>
                                            <td>{{ $contact->email ?? 'Na' }}</td>
                                            <td>{{ $contact->phone ?? 'Na' }}</td>
                                            <td>{{ $contact->created_at->format('dM, Y') }}</td>
                                            @if ($contact->status == 'Not Attend')
                                                <td><a href="javascript:;" onclick="changeStatus({{ $contact->id }})"
                                                        class="btn btn-danger btn-sm">{{ ucfirst($contact->status) }}</a></td>
                                            @else
                                                <td><a href="javascript:;" onclick="changeStatus({{ $contact->id }})"
                                                        class="btn btn-success btn-sm">{{ ucfirst($contact->status) }}</a></td>
                                            @endif
    
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>  
                        </div>

                        {{ $all_resume_file->appends($_GET)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
