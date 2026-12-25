@extends('master.master')
@section('title', 'Create User')
@section('content')



    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color:white">Add NSDC Enquiry</h4>
                        <button class="btn btn-light btn-sm"><a href="{{ url('home') }}"><span class="btn-start text-info"><i
                                        class="fa fa-angle-double-left color-info"></i>
                                </span>Back</a></button>
                    </div>
                    <div class="card-body">
                        <div class="basic-form">

                            <form id="formDate" action="{{ route('nsdc.store') }}" method="post"
                                enctype="multipart/form-data"> @csrf
                                <div class="mb-3 row">
                                    <label for="file" class="col-sm-3 col-form-label">Import Excel Sheet</label>
                                    <div class="col-sm-6">
                                        <input type="file" name="file" id="file" accept=".xlsx, .csv"
                                            class="form-control">
                                    </div>
                                    <div class="col-sm-1">
                                        <button type="submit" id="importButton" class="btn btn-sm btn-success"
                                            style="width:91px;font-weight: 600;">Import</button>
                                    </div>
                                    <div class="col-sm-2">
                                        <a href="{{ url('nsdc_image/nsdc_sample.xlsx') }}" class="btn btn-sm btn-info"
                                            style="font-weight: 600;">Download Sheet</a>
                                    </div>

                                </div>




                                <center>
                                    <h3>Or</h3>
                                </center>



                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Enter Name</label>
                                    <div class="col-sm-6">
                                        <input type="text" name="name" class="form-control" id="name"
                                            placeholder="Enter Full Name">
                                    </div>
                                    @error('name')
                                        <span style="color:red">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Enter User Email</label>
                                    <div class="col-sm-6">
                                        <input type="email" name="email" class="form-control" id="email"
                                            placeholder="Userame/Email">
                                    </div> @error('email')
                                        <span>{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Contact </label>
                                    <div class="col-sm-6">
                                        <input type="text" name="contact" class="form-control" placeholder="Mobile"
                                            id="contact">
                                    </div>
                                    @error('mobile')
                                        <span>{{ $message }}</span>
                                    @enderror
                                </div>


                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Educcation</label>
                                    <div class="col-sm-6">
                                        <select name="education" class="form-control" required id="education">
                                            <option value="">-select-</option>
                                            @foreach ($educations as $education)
                                                <option value="{{ $education->degree_name }}">
                                                    {{ ucfirst($education->degree_name) }}</option>
                                            @endforeach
                                        </select>
                                        @error('education')
                                            <span>{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Course Name</label>
                                    <div class="col-sm-6">
                                        <select name="course" class="form-control" required id="course">>
                                            <option value="">-select-</option>
                                            @foreach ($courses as $course)
                                                <option value="{{ $course->name }}">{{ ucfirst($course->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('course')
                                            <span>{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <input name="enquiry_from" type="hidden" value="s/w">

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label"></label>
                                    <div class="col-sm-6 my-2">
                                        <button type="submit" class="btn btn-primary  w-100">Add Enquiry</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.slim.min.js"></script>
    <script src="{{ url('assets') }}/vendor/jquery-validation/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#importButton').on('click', function(e) {
                e.preventDefault();

                let formData = new FormData();
                formData.append('file', $('input[name="file"]')[0].files[0]);
                formData.append('_token', "{{ csrf_token() }}"); // Append the CSRF token here
                $(this).prop('disabled', true);

                $.ajax({
                    url: "{{ url('nsdc/nsdc-import') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        alert('File imported successfully!');
                        location.reload();
                    },
                    error: function(xhr) {
                        alert('Error occurred during file import.');
                        console.error(xhr.responseText);
                        $('#importButton').prop('disabled', false);
                    }
                });
            });
        });
    </script>


    <script>
        $(document).ready(function($) {
            $("#formDate").validate({
                rules: {
                    name: 'required',
                    education: 'required',
                    course: 'required',
                    email: {
                        required: true,
                        email: true,
                    },
                    location: 'required',
                    contact: 'required',
                },
                messages: {

                    name: '*Please Enter Your Name',
                    education: '*Please Select Education ',
                    course: '*Please Select Course',
                    email: {
                        required: '*Please enter email',
                        email: '*Please enter valid email',
                    },
                    location: '*Please Select Location',
                    contact: '*Please Select Contact',
                },
                errorPlacement: function(error, element) {
                    error.insertBefore(element);

                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
        });
    </script>
@endsection
