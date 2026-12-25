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

                            <form id="formDate" action="{{ url('nsdc/nsdc-edit-save', $nsdc->id) }}" method="post"
                                enctype="multipart/form-data"> @csrf

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Enter Name</label>
                                    <div class="col-sm-6">
                                        <input type="text" name="name" class="form-control" id="name"
                                            placeholder="Enter Full Name" value="{{ $nsdc->name ?? '-' }}">
                                    </div>
                                    @error('name')
                                        <span style="color:red">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Enter User Email</label>
                                    <div class="col-sm-6">
                                        <input type="email" name="email" class="form-control" id="email"
                                            placeholder="Userame/Email" value="{{ $nsdc->email ?? '-' }}">
                                    </div> @error('email')
                                        <span>{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Contact </label>
                                    <div class="col-sm-6">
                                        <input type="text" name="contact" class="form-control" placeholder="Mobile"
                                            id="contact" value="{{ $nsdc->contact ?? '-' }}">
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
                                                <option value="{{ $education->degree_name }}"
                                                    {{ $education->degree_name == $nsdc->education ? 'selected' : '' }}>
                                                    {{ ucfirst($education->degree_name) }}
                                                </option>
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
                                                <option value="{{ $course->name }}"
                                                    {{ $course->name == $nsdc->course ? 'selected' : '' }}>
                                                    {{ ucfirst($course->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('course')
                                            <span>{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Status</label>
                                    <div class="col-sm-6">
                                        <select name=" status" id="status" class="form-control">
                                           <option value="2" {{ 2 == $nsdc->status ? 'selected' : '' }}>OnBoarded
                                        </option>
                                        <option value="3" {{ 3 == $nsdc->status ? 'selected' : '' }}>Not-Intrested
                                        </option>
                                        <option value="4" {{ 4 == $nsdc->status ? 'selected' : '' }}>Hot
                                        </option>

                                        {{-- <option value="5" {{ 5 == $nsdc->status ? 'selected' : '' }}>Close
                                        </option>
                                        <option value="6" {{ 6 == $nsdc->status ? 'selected' : '' }}>Positive
                                        </option> --}}
                                        <option value="7" {{ 7 == $nsdc->status ? 'selected' : '' }}>Intrested
                                        </option>

                                        <option value="8" {{ 8 == $nsdc->status ? 'selected' : '' }}>Not
                                            Connected
                                        </option>

                                        <option value="9" {{ 8 == $nsdc->status ? 'selected' : '' }}>Back Out
                                        </option>
                                        </select>
                                        @error('education')
                                            <span>{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>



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
@endsection
