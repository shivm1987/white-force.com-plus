@extends('master.master')
@section('title', 'Create User')
@section('content')

    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">Create Incentive</h4>
                        <button class="btn btn-light btn-sm">
                            <a href="{{ url('home') }}">
                                <span class="btn-start text-info">
                                    <i class="fa fa-angle-double-left color-info"></i>
                                </span>Back
                            </a>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="basic-form">
                            <form id="userForm" action="{{ url('edit-incentive', $incentive->id) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <div id="alertContainer"></div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Name</label>
                                    <div class="col-sm-6">
                                        <input type="text" name="name" class="form-control" placeholder="Enter Name"
                                            id="name" value="{{ $incentive->name ?? '-' }}">
                                    </div>
                                    @error('name')
                                        <span style="color:red">{{ $message }}</span>
                                    @enderror
                                    <span id="name-alert" style="color:red; display:none;"></span>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Amount</label>
                                    <div class="col-sm-6">
                                        <input type="number" name="amount" class="form-control" id="amount"
                                            value="{{ $incentive->amount ?? '-' }}"
                                            placeholder="Please enter incentive amount">
                                    </div>
                                    @error('amount')
                                        <span style="color:red">{{ $message }}</span>
                                    @enderror
                                    <span id="amount-alert" style="color:red; display:none;"></span>
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Role</label>
                                    <div class="col-sm-6">
                                        <select name="role" class="form-control">
                                            <option value="">select</option>
                                            @foreach ($roles as $role)
                                                @if ($role->role != 'admin')
                                                    <option value="{{ $role->role }}"
                                                        {{ optional($incentive)->role == $role->role ? 'selected' : '' }}>
                                                        {{ ucfirst($role->role) }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('role')
                                        <span style="color:red">{{ $message }}</span>
                                    @enderror
                                </div>


                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Image</label>
                                    <div class="col-sm-6">
                                        @include('cropper.cropper')
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label"></label>
                                    <div class="col-sm-6 my-2">
                                        <button type="submit" class="btn btn-primary w-100" id="createTagBtn">Update
                                            Incentive</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.min.js"></script>
    <script src="{{ url('assets/vendor/jquery-validation/jquery.validate.min.js') }}"></script>

    <script>
        $(document).ready(function($) {
            $("#userForm").validate({
                rules: {
                    name: 'required',
                    amount: 'required',
                    role: 'required',
                },
                messages: {
                    name: '*Please Enter Name',
                    amount: '*Please Enter Amount',
                    role: '*Please Enter Role',
                },
                errorPlacement: function(error, element) {
                    error.insertAfter(element);
                },
                submitHandler: function(form) {
                    $("#createTagBtn").prop("disabled", true);
                    form.submit();
                }
            });
        });
    </script>







    <script>
        $(document).ready(function() {
            $('#name, #amount').on('input', function() {
                var name = $('#name').val();
                var amount = $('#amount').val();

                // Only proceed if both name and amount fields have values
                if (name && amount) {
                    $.ajax({
                        type: 'POST',
                        url: '{{ url('
                                                                                                                                                                check - incentive ') }}', // Laravel route for checking name and amount
                        data: {
                            name: name,
                            amount: amount, // Send the amount along with the name
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            // Check if the response indicates the combination exists
                            if (response.exists) { // If exists is true
                                // Disable the button and show error message if combination exists
                                $('#createTagBtn').prop('disabled', true);
                                var alertHtml = `
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <span class="alert-text text-black">Error: This combination of name and amount already exists in the database!</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>
            </div>
            `;
                                $('#alertContainer').html(alertHtml);
                            } else { // If exists is false
                                // Enable the button and show success message if combination does not exist
                                $('#createTagBtn').prop('disabled', false);
                                var alertHtml = `
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <span class="alert-text text-black">Success: This combination is available!</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>
            </div>
            `;
                                $('#alertContainer').html(alertHtml);
                            }
                        },
                        error: function() {
                            // Handle AJAX error
                            var alertHtml = `
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <span class="alert-text text-white">Error: Unable to check the database at this moment. Please try again later.</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>
            </div>
            `;
                            $('#alertContainer').html(alertHtml);
                        }
                    });
                } else {
                    // Clear the alert if either field is empty
                    $('#alertContainer').empty();
                    $('#createTagBtn').prop('disabled', true);
                }
            });
        });
    </script>







@endsection
