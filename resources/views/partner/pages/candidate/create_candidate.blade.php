@extends('partner_master.master')
@section('title', 'Add Candidate')
@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>


    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ url('assets/css/partner/candidate_style.css') }}" />
    <div id="loader-container" style="display:none;">
        <div class="three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>

    <div class="content-body">
        <div class="container-fluid">
            <div class="">
                <div class="row">
                    <div class="col-7 ">
                        <div class="card">
                            <div class="card-header bg-primary">
                                <div class="col-4">
                                    <h4 class="card-title text-white">Add Candidate</h4>
                                </div>
                            </div>

                            <div class="card-body">
                                <form action="{{ route('candidate.store') }}" method="post" id="createCandidate"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h4 class="card-title ">Basic Details</h4>
                                                </div>
                                                <div class="card-body" style="overflow-y: auto;">
                                                    <div class="row" style="overflow-y: auto;">

                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label" style="display:block">Full
                                                                Name:<span style="color:red">*</span> </label>
                                                            <input type="text" class="form-control" name="name"
                                                                id="name">
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">National/International:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="default-select form-control wide"
                                                                name="nationality">
                                                                <option value="national">National</option>
                                                                <option value="international">International</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label"
                                                                style="display:block">Contact:<span
                                                                    style="color:red">*</span></label>
                                                            <input type="number" class="form-control" name="contact"
                                                                id="contact">
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label" style="display:block">Email:<span
                                                                    style="color:red">*</span></label>
                                                            <input type="email" class="form-control" name="email"
                                                                id="email">
                                                        </div>

                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Source:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="default-select  form-control wide"
                                                                name="source">
                                                                <option value="">Select one</option>
                                                                @foreach ($sources as $source)
                                                                    <option value="{{ $source->source_name }}">
                                                                        {{ $source->source_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Notice Period:<span
                                                                    style="color:red">*</span>
                                                                <small class="text-primary"> select in days</small>
                                                            </label>
                                                            <select class="default-select  form-control wide"
                                                                name="notice_period">
                                                                <option value="">Select one</option>
                                                                <option value="Immediate Joiner">Immediate Joiner</option>
                                                                <option value="15">15</option>
                                                                <option value="30">30</option>
                                                                <option value="45">45</option>
                                                                <option value="60">60</option>
                                                                <option value="90">90</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Preffered Location:<span
                                                                    style="color:red">*</span></label>
                                                            <input type="text" class="form-control" list="location"
                                                                name="location" id="preffered_location">
                                                            <datalist id="location">
                                                                @foreach ($cities as $city)
                                                                    <option value="{{ $city->name }}"></option>
                                                                @endforeach
                                                            </datalist>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Salary Type:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="default-select  form-control wide"
                                                                name="salary_type">
                                                                <option value="">select</option>
                                                                <option value="Inr">INR</option>
                                                                <option value="usd">USD</option>
                                                                <option value="pound">POUND</option>
                                                                <option value="dirham">DIRHAM</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Industry:<span
                                                                    style="color:red">*</span></label>
                                                            <input type="text" class="form-control" name="industry"
                                                                list="industry" id="industry_type">
                                                            <datalist id="industry">
                                                                @foreach ($industries as $industry)
                                                                    <option>{{ $industry->industry_name }}</option>
                                                                @endforeach
                                                            </datalist>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label" style="display:block">Expected
                                                                Salary:<span style="color:red">*</span>
                                                                <small class="text-primary"></small>
                                                            </label>
                                                            <input type="text" class="form-control"
                                                                name="expected_salary" id="expected_salary"
                                                                placeholder="">
                                                            <small>Enter Amount or X % hike on current salary</small>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Experience:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="default-select  form-control wide"
                                                                name="experience" id="experience"
                                                                onchange="getvalue(this.value)">
                                                                <option value="">Select</option>
                                                                <option value="yes">Yes</option>
                                                                <option value="no">No</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Candidate Comoing from:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="default-select  form-control wide"
                                                                name="candidate_coming_from" id="candidate_coming_from">
                                                                <option value="">Select</option>
                                                                <option value="self">Self</option>
                                                                <option value="other">Other</option>
                                                            </select>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row collapse" id="experienceCompany">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h4 class="card-title">Company Details</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">

                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label" style="display:block">Company
                                                                Name:</label>
                                                            <input type="text" class="form-control" id="company_name"
                                                                name="company_name" list="company_list" value="">
                                                            <datalist id="company_list" name="company_name">
                                                                <option value="  " selected>
                                                            </datalist>

                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Designation:</label>

                                                            <input type="text" class="form-control" id="designation"
                                                                name="designation" list="designation_list"
                                                                value="">
                                                            <datalist id="designation_list">
                                                                <option value="  " selected>
                                                            </datalist>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Current Salary:
                                                                <small class="text-primary"> in lakh</small>
                                                            </label>
                                                            <select name="current_salary_lakh" id="current_salary_lakh"
                                                                class="default-select  form-control wide ">
                                                                <option value="">
                                                                    Select one
                                                                </option>
                                                                @for ($i = 100000; $i <= 9900000; $i = $i + 100000)
                                                                    <option>{{ $i }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Current Salary:
                                                                <small class="text-primary"> in thousand</small>
                                                            </label>
                                                            <select class="default-select  form-control wide"
                                                                name="current_salary_thousand">
                                                                <option value="">Select one</option>
                                                                @for ($i = 0; $i <= 99000; $i = $i + 1000)
                                                                    <option value="{{ $i }}">
                                                                        {{ $i }}</option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label" style="display:block">Last
                                                                Company:</label>
                                                            <input type="text" class="form-control" id="last_company"
                                                                name="last_company" list="last_company_list">
                                                            <datalist id="last_company_list">

                                                                <option value="   " selected>

                                                            </datalist>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label" style="display:block">Last
                                                                CTC:</label>
                                                            <input type="text" class="form-control" name="last_ctc"
                                                                id="last_ctc">
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Total Experience:
                                                                <small class="text-primary"> in years</small>
                                                            </label>
                                                            <select class="default-select  form-control wide"
                                                                name="total_experience_year">
                                                                <option value="">Select one</option>
                                                                @for ($i = 0; $i <= 60; $i++)
                                                                    <option value="{{ $i }}">
                                                                        {{ $i }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Total Experience:
                                                                <small class="text-primary"> in months</small>
                                                            </label>
                                                            <select class="default-select  form-control wide"
                                                                name="total_experience_month">
                                                                <option value="">Select one</option>
                                                                @for ($i = 0; $i <= 11; $i++)
                                                                    <option value="{{ $i }}">
                                                                        {{ $i }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                        </div>

                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Relevent Experience:
                                                                <small class="text-primary"> in year</small>
                                                            </label>
                                                            <select class="default-select  form-control wide"
                                                                name="total_relevent_experience_year">
                                                                <option value="">Select one</option>
                                                                @for ($i = 0; $i <= 20; $i++)
                                                                    <option value="{{ $i }}">
                                                                        {{ $i }}</option>
                                                                @endfor
                                                            </select>
                                                        </div>

                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Relevent Experience:
                                                                <small class="text-primary"> in months</small>
                                                            </label>
                                                            <select class="default-select  form-control wide"
                                                                name="total_relevent_experience_month">
                                                                <option value="">Select one</option>
                                                                @for ($i = 0; $i <= 11; $i++)
                                                                    <option value="{{ $i }}">
                                                                        {{ $i }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                        </div>

                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Back Ground Report:</label>
                                                            <select class="default-select  form-control wide"
                                                                name="background_report">
                                                                <option value="">Select one</option>
                                                                <option value="positive">Positive</option>
                                                                <option value="negetive">Negetive</option>
                                                            </select>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h4 class="card-title">Education Details</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6 col-4 mb-2">
                                                            <label class="col-form-label">Education Type:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="default-select  form-control "
                                                                name="education_type" onchange="getType(this.value)"
                                                                id="education_type">
                                                                <option value="">Select Education</option>
                                                                <option value="Below10th">Below 10th grade</option>
                                                                <option value="10th">10th grade in high school</option>
                                                                <option value="12th">High Secondary 12th</option>
                                                                <option value="diploma">Diploma</option>
                                                                <option value="graduate">Graduated</option>
                                                                <option value="post graduate">Post Graduated</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-4 mb-2">
                                                            <label class="col-form-label" style="display:block">Education
                                                                Year:<span style="color:red">*</span></label>
                                                            <select class="default-select  form-control "
                                                                name="education_year" id="education_year">
                                                                <option value="">Select year</option>
                                                                @for ($i = 2025; $i > 1950; $i--)
                                                                    <option value="{{ $i }}">
                                                                        {{ $i }}</option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-4 mb-2">
                                                            <label class="col-form-label" style="display:block">Education
                                                                Name:<span style="color:red">*</span></label>
                                                            <input type="text" class="form-control"
                                                                id="education_name" name="education_name"
                                                                list="education_list" readonly value="">
                                                            <datalist id="education_list">
                                                                <option value="">
                                                                </option>
                                                                @foreach ($degrees as $degree)
                                                                    <option>{{ $degree->degree_name }}</option>
                                                                @endforeach
                                                            </datalist>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h4 class="card-title">Personal Details</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Gender:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="  form-control wide" name="gender"
                                                                id="gender">
                                                                <option value="">Select one</option>
                                                                <option value="male">Male</option>
                                                                <option value="female">Female</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Marital Status:<span
                                                                    style="color:red">*</span></label>
                                                            <select name="marital_status" id="marital_status"
                                                                class="default-select  form-control wide">
                                                                <option value="">
                                                                    Select One
                                                                </option>
                                                                <option value="married">Married</option>
                                                                <option value="unmarried">Unmarried</option>
                                                                <option value="widowed">Widowed</option>
                                                                <option value="divorced">Divorced</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label" style="display:block">Aadhar
                                                                Card:</label>
                                                            <input type="text" class="form-control" name="aadhar">
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label" style="display:block">Pan
                                                                Card:</label>
                                                            <input type="text" class="form-control" name="pan">
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Willing to Relocate:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="default-select  form-control wide"
                                                                name="relocate">
                                                                <option value="">Select one</option>
                                                                <option value="yes">Yes</option>
                                                                <option value="no">No</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Select your Language:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="single-select " name="language[]"
                                                                multiple="multiple" id="languange" required>
                                                                @foreach ($languages as $language)
                                                                    <option value="{{ $language->language }}">
                                                                        {{ $language->language }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label">Communication:<span
                                                                    style="color:red">*</span></label>
                                                            <select name="communication" id="communication"
                                                                class="default-select  form-control wide">
                                                                <option value="">Select One</option>
                                                                <option value="excellent">Excellent</option>
                                                                <option value="good">Good</option>
                                                                <option value="average">Average</option>
                                                                <option value="poor">Poor</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label" style="display:block">Date of
                                                                Birth:<span style="color:red">*</span></label>
                                                            <input type="date" name="date_of_birth"
                                                                class="form-control" id="date_of_birth">
                                                        </div>
                                                        <div class="col-md- col-12 mb-2">
                                                            <label class="col-form-label">Skills:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="default-select  form-control wide "
                                                                name="skills[]" multiple="multiple" id="skills"
                                                                required>
                                                            </select>
                                                            <small class="text-primary">Press Comma "," or enter after you
                                                                enter
                                                                any skill</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h4 class="card-title">Location Details</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-4 col-4 mb-2">
                                                            <label class="col-form-label">Country:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="default form-control wide" name="country"
                                                                id="country">
                                                                <option value="" selected>Select Country</option>
                                                                @foreach ($countries as $country)
                                                                    <option value="{{ $country->id }}">
                                                                        {{ $country->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 col-4 mb-2">
                                                            <label class="col-form-label">State:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="form-control" name="state" id="state">
                                                                <option value="">Select State</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-4 col-4 mb-2">
                                                            <label class="col-form-label">City:<span
                                                                    style="color:red">*</span></label>
                                                            <select class="form-control wide" name="city"
                                                                id="city">
                                                                <option value="">Select City</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label"
                                                                style="display:block">Address:<span
                                                                    style="color:red">*</span></label>
                                                            <input type="text" name="address" id="address"
                                                                class="form-control">
                                                        </div>
                                                        <div class="col-md-6 col-6 mb-2">
                                                            <label class="col-form-label" style="display:block">Postal
                                                                Code:</label>
                                                            <input type="text" name="postel_code"
                                                                class="form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="text" hidden id="json_row" name="json_row">
                                                <div class="col-12">
                                                    <button type="submit"
                                                        class="btn btn-primary btn-block disableBtnAfterSubmit">ADD
                                                        CANDIDATE</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-5" style="height:820px;" id="stickytypeheader">
                        <div class="card">
                            <div class="card-header bg-primary">
                                <div class="card-title text-white">Resume</div>
                            </div>
                            <div class="card-body" style="padding:0 0;">
                                <div class="col-md-12 col-12 mb-2" style="padding: 13px 32px;">
                                    <label class="col-form-label" style="display:block">Select your
                                        Resume:<span style="color:red">*</span>
                                        <small class="text-primary"> select pdf file only</small>
                                    </label>
                                    <div class="input-group ">
                                        <div class="form-file">
                                            <input type="file" class="form-file-input form-control" name="resume"
                                                accept="application/pdf" id="resume" required>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div id="resumePreview" align="center">
                                    @include('partner_master.404')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"
        integrity="sha512-rstIgDs0xPgmG6RX1Aba4KV5cWJbAMcvRCVmglpam9SoHZiUCyQVDdH2LPlxoHtrv17XWblE/V/PP+Tr04hbtA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // $('#country').val(101);
        // getStateList();

        var element = document.querySelector('#date_of_birth');
        let value;
        $.validator.addMethod("isTrue", function(value, element1) {

            var currentDate = new Date();
            var currentYear = currentDate.getFullYear();
            var userDate = new Date(value);
            var userYear = userDate.getFullYear();
            var res = currentYear - userYear;

            if (res >= 15) {
                return true;
            } else {
                return false;
            }

        }, "Please enter a valid date of birth.");

        function containsNumericCharacter(str) {
            return /\d/.test(str);
        }
        $.validator.addMethod("validName", function(value, el) {
            if (containsNumericCharacter(value)) {
                return false;
            } else {
                return true;
            }
        }, "Name cannot contain numbers.");

        function validateDateOfBirth(dateOfBirth) {

        }

        // form validation //
        $(document).ready(function($) {

            $("#createCandidate").validate({
                rules: {
                    submit_as: "required",
                    name: {
                        required: true,
                        validName: true
                    },
                    nationality: "required",
                    contact: {
                        required: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    email: {
                        required: true,
                        email: true,
                    },
                    apply_for: "required",
                    source: "required",
                    notice_period: "required",
                    location: "required",
                    experience: "required",
                    salary_type: "required",
                    expected_salary: "required",
                    resume: "required",
                    "skills[]": {
                        required: true
                    },
                    // industry:"required",
                    // company_name:"required",
                    // designation:"required",
                    // current_salary_lakh:"required",
                    // current_salary_thousand:"required",
                    // last_company:"required",
                    // last_ctc:"required",
                    // total_experience_year:"required",
                    // total_experience_month:"required",
                    education_type: "required",
                    education_year: "required",
                    gender: "required",
                    marital_status: "required",
                    relocate: "required",
                    communication: "required",
                    date_of_birth: {
                        isTrue: true
                    },
                    country: 'required',
                    state: 'required',
                    city: 'required',
                    address: 'required',

                },
                messages: {
                    submit_as: "*Please select any one field",
                    name: {
                        required: "*Please enter your Name",
                        validName: "Name cannot contain numbers"
                    },
                    nationality: "*Please select nationality",
                    contact: {
                        required: "*Please enter your phone number",
                        minlength: "*Please enter your valid phone number",
                        maxlength: "*Please enter your valid phone number",
                    },
                    email: {
                        required: "*Please enter your email address",
                        email: "*Please enter your valid email address",
                    },
                    apply_for: "*Please select any one field",
                    source: "*Please select any one field",
                    notice_period: "*Please select any one field",
                    location: "*Please select any one field",
                    experience: "*Please select any one field",
                    salary_type: "*Please select any one field",
                    expected_salary: "*Please enter your expected salary ",
                    resume: "*Please select your resume file",
                    "skills[]": "*Please select your skills",

                    education_type: "*Please select any one field",
                    education_year: "*Please select any one field",
                    gender: "*Please select any one field",
                    marital_status: "*Please select any one field",
                    relocate: "*Please select any one field",
                    communication: "*Please select any one field",
                    date_of_birth: {
                        isTrue: "Please enter a valid date of birth."
                    },
                    country: "*Please select any one field",
                    state: "*Please select any one field",
                    city: "*Please select any one field",
                    address: '*Please enter your address',

                },
                errorPlacement: function(error, element) {
                    $('.disableBtnAfterSubmit').prop('disabled', false);
                    error.insertBefore(element);

                },
                submitHandler: function(form) {
                    $('.disableBtnAfterSubmit').prop('disabled', true);
                    form.submit();
                }

            });
        });

        // skills selection jquery //
        $("#skills").select2({
            tags: true,
            tokenSeparators: [','],

        });




        // Experience company //

        function getvalue(e) {
            const experienceCompany = document.querySelector('#experienceCompany');
            if (e == "yes") {
                experienceCompany.style.display = "block";
            } else {
                experienceCompany.style.display = "none";
            }
        }

        //Education Type //

        function getType(e) {
            const education_name = document.querySelector('#education_name');
            if (e == "Below10th") {
                education_name.value = e;
                education_name.readOnly = true;
            } else if (e == "10th") {
                education_name.value = e;
                education_name.readOnly = true;
            } else if (e == "12th") {
                education_name.value = e;
                education_name.readOnly = true;
            } else {
                education_name.value = "";
                education_name.readOnly = false;
            }

        }


        {{--  // Resume parser json save function for add candidate//
        const loaderContainer = document.getElementById('loader-container');
        const content = document.getElementById('.content-body');
        const candidate = document.querySelector('#createCandidate');
        const previewContainer = document.getElementById('resumePreview');
        let resume = document.querySelector('#resume');
        let loader = document.querySelector('#loader');
        resume.addEventListener('change', function(e) {
        e.preventDefault();
        var loader = document.querySelector('#loader-container');
        loader.style.display = "block";
        var file = document.querySelector('#resume').files[0];
        const fileSizeLimit = 3 * 1024 * 1024;
        if (file && file.size > fileSizeLimit) {
        alert('File size exceeds the limit of 3MB.');
        loader.style.display = "none";
        return;
        }
        if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
        const preview = document.createElement('iframe');
        preview.src = e.target.result;
        preview.width = '450px';
        preview.height = '800px';
        previewContainer.innerHTML = '';
        previewContainer.appendChild(preview);
        }
        reader.readAsDataURL(file);
        }
        const formData = new FormData();
        formData.append('resume_files', file, 'userFile.pdf');
        var a = new Promise((resolve, reject) => {
        fetch('https://happyhire.co.in/ats/resume_parser', {
        method: "POST",
        body: formData,
        })
        .then(res => res.json())
        .then(data => {
        loader.style.display = "none";
        var x = data;
        console.log(x.uploaded_data[0].entities[0]);
        document.querySelector('#json_row').value = JSON.stringify(x.uploaded_data[0]
        .entities[0]);
        document.querySelector('#name').value = x.uploaded_data[0].entities[0].Name[0];
        var skills = x.uploaded_data[0].entities[0].Skills;
        for (skill of skills) {
        document.querySelector('#skills').add(dynamicOptionCreate(skill));
        }
        var phone = x.uploaded_data[0].entities[0].Phone[0];
        
        phone = phone.replace("+91", "");
        phone = parseInt(phone);
        document.querySelector('#contact').value = phone;
        document.querySelector('#email').value = x.uploaded_data[0].entities[0].Email;
        document.querySelector('#address').value = x.uploaded_data[0].entities[0]
        .Address;
        var company = x.uploaded_data[0].entities[0].work_experience;
        console.log(document.querySelector('#last_company_list'));
        console.log(document.querySelector('#designation_list'));
        console.log(document.querySelector('#company_list'));
        for (details of company) {
        document.querySelector('#company_list').appendChild(dynamicOptionCreate(
        details
        .Work_Organisation));
        document.querySelector('#designation_list').appendChild(dynamicOptionCreate(
        details.Work_Desgination));
        document.querySelector('#last_company_list').appendChild(
        dynamicOptionCreate(details
        .Work_Organisation));
        }
        document.querySelector('#date_of_birth').value = date;
        document.querySelector('#gender').add(dynamicOptionCreate(x.uploaded_data[0]
        .entities[0].Gender[0]));
        
        })
        .catch(err => {
        loader.style.display = "none";
        
        });
        });
        })  --}}

        function dynamicOptionCreate(e) {
            var option = document.createElement('option');
            if (e == undefined) {
                e = "";
            }
            option.text = e;
            option.value = e;
            option.selected = true;
            return option;
        }


        // ---- robust sticky resume panel ----------------------------------
        //  CSS position:sticky fails when a parent has overflow:hidden/auto.
        //  This pins the panel 10px from the top using fixed positioning with a
        //  placeholder (no reflow / no "double column"). The scroll listener is
        //  bound in CAPTURE mode so it works whether the WINDOW scrolls or an
        //  inner .content-body container scrolls. Decision is based on the
        //  panel's on-screen position, so it's container-agnostic.
        $(function() {
            var panel = document.getElementById('stickytypeheader');
            if (!panel) return;
            var $panel = $(panel);
            var GAP = -77; // px from top when stuck — raise to your navbar height if needed
            var ph = document.createElement('div');
            ph.id = 'stickyPlaceholder';
            var stuck = false;

            function stick() {
                var rect = panel.getBoundingClientRect();
                ph.style.width = rect.width + 'px';
                ph.style.height = rect.height + 'px';
                panel.parentNode.insertBefore(ph, panel.nextSibling);
                $panel.css({
                    position: 'fixed',
                    top: GAP + 'px',
                    left: rect.left + 'px',
                    width: rect.width + 'px',
                    margin: '0',
                    // 'z-index': 1000
                });
                stuck = true;
            }

            function unstick() {
                $panel.css({
                    position: '',
                    top: '',
                    left: '',
                    right: '',
                    width: '',
                    margin: '',
                    'z-index': ''
                });
                if (ph.parentNode) ph.parentNode.removeChild(ph);
                stuck = false;
            }

            function check() {
                if (!stuck) {
                    if (panel.getBoundingClientRect().top <= GAP) stick();
                } else if (ph.getBoundingClientRect().top > GAP) {
                    unstick();
                }
            }
            window.addEventListener('scroll', check, true); // capture = catches any scroller
            window.addEventListener('resize', function() {
                if (stuck && ph.parentNode) {
                    var r = ph.getBoundingClientRect();
                    $panel.css({
                        left: r.left + 'px',
                        width: r.width + 'px'
                    });
                }
                check();
            });
            check();
        });

        // date of birth validation //

        document.querySelector('#email').addEventListener('focusout', (e) => {
            const url = "{{ url('get-candidate-owner') }}";
            const emailId = e.target.value;

            fetch(url, {
                    method: "POST",
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    },
                    body: JSON.stringify({
                        email: emailId
                    }),
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(data => {
                    console.log(data);
                    var data = JSON.parse(data);
                    Swal.fire({
                        title: "Candidate Already Exist?",
                        html: `<h6>Added By <b class="text-danger">${data.owner}</b></h6>`,
                        icon: "info"
                    });
                })
                .catch(error => {
                    console.log("Error:", error);
                });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const resumeInput = document.querySelector('#resume');
            const previewContainer = document.getElementById('resumePreview');
            const loader = document.querySelector('#loader-container');

            /* ================= Helpers ================= */

            const $f = sel => $(sel).first();
            const clean = v => (v === null || v === undefined) ? '' : String(v).trim();

            // Refresh select plugin UI (bootstrap-select / nice-select). select2 listens to 'change'.
            function refreshPlugin($el) {
                if ($.fn.selectpicker && $el.closest('.bootstrap-select').length) $el.selectpicker('refresh');
                if ($.fn.niceSelect && $el.next('.nice-select').length) $el.niceSelect('update');
            }

            // Select option by value OR visible text (case-insensitive) + alias map
            function setSelect(selector, raw, aliases = {}) {
                const $el = $f(selector);
                let v = clean(raw).toLowerCase();
                if (!$el.length || v === '') return false;
                v = aliases[v] ?? v;

                const $opt = $el.find('option').filter(function() {
                    return this.value.trim().toLowerCase() === v || this.text.trim().toLowerCase() === v;
                }).first();
                if (!$opt.length) return false;

                $el.val($opt.val()).trigger('change');
                refreshPlugin($el);
                return true;
            }

            // Input / textarea
            function setInput(selector, value) {
                const $el = $f(selector);
                const v = clean(value);
                if ($el.length && v !== '') $el.val(v).trigger('input').trigger('change');
            }

            // Date → yyyy-mm-dd (Indian dd/mm/yyyy first)
            function parseDateToYMD(dateStr) {
                const s = clean(dateStr).replace(/(\d+)(st|nd|rd|th)/gi, '$1').replace(/,/g, '');
                if (!s) return '';
                const pad = n => String(n).padStart(2, '0');
                let m = s.match(/^(\d{1,2})[\/\-.](\d{1,2})[\/\-.](\d{4})$/);
                if (m) return `${m[3]}-${pad(m[2])}-${pad(m[1])}`;
                m = s.match(/^(\d{4})[\/\-.](\d{1,2})[\/\-.](\d{1,2})$/);
                if (m) return `${m[1]}-${pad(m[2])}-${pad(m[3])}`;
                const d = new Date(s);
                return isNaN(d) ? '' : `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
            }

            // "10+ years", "5 Years | Present", "3.5 yrs", "2 years 4 months", "8 months", 5 → {years, months}
            function parseExp(v) {
                const s = clean(v).toLowerCase();
                if (!s) return null;
                if (/^\d+(\.\d+)?$/.test(s)) {
                    const n = parseFloat(s);
                    return {
                        years: Math.floor(n),
                        months: Math.round((n % 1) * 12)
                    };
                }
                const y = s.match(/(\d+(?:\.\d+)?)\s*\+?\s*(?:years?|yrs?|y\b)/);
                const m = s.match(/(\d+)\s*\+?\s*(?:months?|mos?|m\b)/);
                if (!y && !m) return null;
                const total = Math.round((y ? parseFloat(y[1]) * 12 : 0) + (m ? parseInt(m[1]) : 0));
                return {
                    years: Math.floor(total / 12),
                    months: total % 12
                };
            }

            // Sum of experience[].duration (fallback when total_experience missing)
            function expFromList(list) {
                let total = 0;
                list.forEach(e => {
                    const p = parseExp(e.duration);
                    if (p) total += p.years * 12 + p.months;
                });
                return total ? {
                    years: Math.floor(total / 12),
                    months: total % 12
                } : null;
            }

            // Degree text → education_type option value
            function eduType(text) {
                const t = clean(text).toLowerCase();
                if (!t) return '';
                if (/(m\.?\s?tech|m\.?\s?e\b|mba|mca|m\.?\s?sc|m\.?\s?com|m\.?\s?a\b|master|post\s?grad|pg\b|phd|m\.?\s?phil)/
                    .test(t)) return 'post graduate';
                if (/(b\.?\s?tech|b\.?\s?e\b|bca|bba|b\.?\s?sc|b\.?\s?com|b\.?\s?a\b|bachelor|graduat|mbbs|b\.?\s?pharm|llb)/
                    .test(t)) return 'graduate';
                if (/(diploma|polytechnic|iti)/.test(t)) return 'diploma';
                if (/(12th|xii|hsc|higher secondary|intermediate|senior secondary)/.test(t)) return '12th';
                if (/(10th|\bx\b|ssc|matric|high school)/.test(t)) return '10th';
                return '';
            }

            const GENDER_ALIASES = {
                m: 'male',
                man: 'male',
                mr: 'male',
                f: 'female',
                woman: 'female',
                ms: 'female',
                mrs: 'female',
                miss: 'female'
            };
            const MARITAL_ALIASES = {
                single: 'unmarried',
                'never married': 'unmarried',
                bachelor: 'unmarried',
                divorcee: 'divorced',
                separated: 'divorced',
                widow: 'widowed',
                widower: 'widowed'
            };

            /* ================= Main ================= */

            resumeInput.addEventListener('change', async function(e) {
                const file = e.target.files[0];
                if (!file) return;

                if (file.size > 3 * 1024 * 1024) {
                    alert("File size exceeds 3MB");
                    resumeInput.value = '';
                    return;
                }

                // Preview
                const frame = document.createElement('iframe');
                frame.src = URL.createObjectURL(file);
                frame.width = '450';
                frame.height = '600';
                previewContainer.innerHTML = '';
                previewContainer.appendChild(frame);

                loader.style.display = 'block';

                const formData = new FormData();
                formData.append('file', file, file.name);

                try {
                    const res = await fetch("{{ url('/proxy/resume-parse') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Accept": "application/json"
                        },
                        body: formData
                    });
                    if (!res.ok) throw new Error(`HTTP ${res.status}`);

                    const data = await res.json();
                    const p = data?.data;
                    console.log("Parsed Data:", p);
                    if (!p) return;

                    /* ---------- Basic ---------- */
                    setInput('#name', p.name);

                    let contact = clean(p.phone).replace(/\D+/g, '');
                    if (contact.length === 12 && contact.startsWith('91')) contact = contact.slice(2);
                    if (contact.length === 11 && contact.startsWith('0')) contact = contact.slice(1);
                    setInput('#contact', contact);

                    setInput('#email', p.email);

                    // Address: "Jabalpur, India" → city + country
                    const address = clean(p.candidate_address);
                    const addrParts = address.split(',').map(s => s.trim()).filter(Boolean);
                    const country = addrParts.length > 1 ? addrParts[addrParts.length - 1] : '';
                    const city = addrParts[0] || '';

                    if (country) {
                        setSelect('[name="nationality"]', /^india$/i.test(country) ? 'national' :
                            'international');
                    }
                    setInput('#preffered_location', p.preferred_location || city);

                    // Notice period (agar API de)
                    if (p.notice_period) {
                        const np = clean(p.notice_period).toLowerCase();
                        if (/immediate|0\s*day/.test(np)) setSelect('[name="notice_period"]',
                            'Immediate Joiner');
                        else setSelect('[name="notice_period"]', (np.match(/\d+/) || [''])[0]);
                    }
                    setInput('#expected_salary', p.expected_salary || p.expected_ctc);
                    setInput('#industry_type', p.industry);

                    /* ---------- Experience ---------- */
                    const expList = Array.isArray(p.experience) ? p.experience.filter(x => x && (x
                        .company || x.title)) : [];
                    const totalExp = parseExp(p.total_experience) ?? expFromList(expList);
                    const hasExp = expList.length > 0 || (totalExp && totalExp.years + totalExp.months >
                        0);

                    setSelect('#experience', hasExp ? 'yes' :
                        'no'); // getvalue() inline onchange bhi chalega

                    if (hasExp) {
                        const cur = expList[0] || {};
                        const last = expList[1] || {};

                        setInput('#company_name', cur.company);
                        setInput('#designation', cur.title);
                        setInput('#last_company', last.company);
                        setInput('#last_ctc', p.last_ctc || p.current_ctc);

                        if (totalExp) {
                            setSelect('[name="total_experience_year"]', Math.min(totalExp.years, 60));
                            setSelect('[name="total_experience_month"]', totalExp.months);

                            // Relevant experience = total (recruiter zarurat ho to adjust kar le)
                            setSelect('[name="total_relevent_experience_year"]', Math.min(totalExp
                                .years, 20));
                            setSelect('[name="total_relevent_experience_month"]', totalExp.months);
                        }
                    }

                    /* ---------- Education ---------- */
                    if (Array.isArray(p.education) && p.education.length) {
                        const edu = p.education[0]; // highest / latest
                        const degree = clean(edu.degree || edu.education_name || edu.qualification);
                        const type = clean(edu.education_type) || eduType(degree);
                        setSelect('#education_type', type);
                        setInput('#education_name', degree);
                        const yr = clean(edu.year || edu.end_year || edu.passing_year).match(/\d{4}/);
                        if (yr) setSelect('#education_year', yr[0]);
                    }

                    /* ---------- Personal ---------- */
                    let gender = clean(p.gender);
                    if (!gender) {
                        const sal = clean(p.name).match(/^(mr|mrs|ms|miss)\b/i);
                        if (sal) gender = sal[1];
                    }
                    setSelect('#gender', gender, GENDER_ALIASES);
                    setSelect('#marital_status', p.marital_status, MARITAL_ALIASES);
                    setInput('#date_of_birth', parseDateToYMD(p.date_of_birth || p.dob));

                    setInput('[name="aadhar"]', clean(p.aadhar || p.aadhaar).replace(/\D/g, ''));
                    setInput('[name="pan"]', clean(p.pan).toUpperCase());

                    // Languages
                    if (Array.isArray(p.known_languages) && p.known_languages.length) {
                        const $lang = $f('#languange');
                        const wanted = p.known_languages.map(l => clean(l).toLowerCase());
                        $lang.find('option').each(function() {
                            if (wanted.includes(this.value.trim().toLowerCase())) this
                                .selected = true;
                        });
                        $lang.trigger('change');
                        refreshPlugin($lang);
                    }

                    // Skills (duplicate-safe)
                    if (Array.isArray(p.skills) && p.skills.length) {
                        const $skills = $f('#skills');
                        p.skills.forEach(skill => {
                            const s = clean(skill);
                            if (!s) return;
                            const $existing = $skills.find('option').filter((_, o) => o.value
                                .toLowerCase() === s.toLowerCase());
                            if ($existing.length) $existing.prop('selected', true);
                            else $skills.append(new Option(s, s, true, true));
                        });
                        $skills.trigger('change');
                        refreshPlugin($skills);
                    }

                    /* ---------- Location ---------- */
                    setInput('#address', address);

                    const pin = clean(p.pincode_postal_code) || (address.match(/\b\d{6}\b/) || [''])[0];
                    setInput('[name="postel_code"]', pin);

                    if (country) setSelect('#country', country); // states AJAX isi change se load honge

                    /* ---------- Raw JSON ---------- */
                    $('#json_row').val(JSON.stringify(p));

                    if (p.needs_review) {
                        console.warn(
                            'The parser has marked this resume as requiring review. Please verify the extracted fields once before proceeding.'
                        );
                    }

                } catch (error) {
                    console.error("Autofill Error:", error);
                    alert(
                        "The resume could not be parsed successfully. Please enter the details manually."
                    );
                } finally {
                    loader.style.display = 'none';
                }
            });

        });
    </script>


    <script>
        window.getStateList = function() {
            return new Promise((resolve) => {
                const countryId = $('#country').val();

                if (!countryId) {
                    console.log("No country selected.");
                    resolve(true);
                    return;
                }

                console.log("Loading states for:", countryId);

                $.ajax({
                    url: "{{ url('get-state') }}/" + countryId,
                    type: "GET",
                    success: function(response) {
                        let stateSelect = $("#state");
                        stateSelect.empty().append('<option value="">Select State</option>');

                        $.each(response, function(id, name) {
                            stateSelect.append(`<option value="${id}">${name}</option>`);
                        });

                        console.log("States Loaded:", response);
                        resolve(true);
                    },
                    error: function(xhr) {
                        console.error("Error loading states:", xhr.responseText);
                        resolve(true);
                    }
                });
            });
        }

        window.getCityList = function() {
            return new Promise((resolve) => {
                const stateId = $('#state').val();

                if (!stateId) {
                    console.log("No state selected.");
                    resolve(true);
                    return;
                }

                console.log("Loading cities for:", stateId);

                $.ajax({
                    url: "{{ url('get-city') }}/" + stateId,
                    type: "GET",
                    success: function(response) {
                        let citySelect = $("#city");
                        citySelect.empty().append('<option value="">Select City</option>');

                        $.each(response, function(id, name) {
                            citySelect.append(`<option value="${id}">${name}</option>`);
                        });

                        console.log("Cities Loaded:", response);
                        resolve(true);
                    },
                    error: function(xhr) {
                        console.error("Error loading cities:", xhr.responseText);
                        resolve(true);
                    }
                });
            });
        }

        // Auto bind on change
        $('#country').on('change', function() {
            getStateList();
        });
        $('#state').on('change', function() {
            getCityList();
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // ⭐ Auto-select India as default country
            const defaultCountry = "India";

            let indiaOption = $("#country option").filter(function() {
                return $(this).text().trim().toLowerCase() === defaultCountry.toLowerCase();
            }).first();

            if (indiaOption.length) {
                $("#country").val(indiaOption.val());
                console.log("Default Country Selected: India");

                // Load states for India
                getStateList().then(() => {
                    console.log("States for India loaded");
                });
            }

            // ⭐ Your existing fillLocation function
            window.fillLocation = async function(location) {
                if (!location) return;

                console.log("Filling Location:", location);

                $('#address').val(location.address || "");
                $('[name="postel_code"]').val(location.postal_code || "");

                // Match country
                let countryOption = $("#country option").filter(function() {
                    return $(this).text().trim().toLowerCase() === location.country.trim()
                        .toLowerCase();
                }).first();

                if (!countryOption.length) {
                    console.warn("Country not found:", location.country);
                    return;
                }

                $("#country").val(countryOption.val());
                console.log("Country Selected:", location.country);

                // Load states
                await getStateList();

                // Select state
                let stateOption = $("#state option").filter(function() {
                    return $(this).text().trim().toLowerCase() === location.state.trim()
                        .toLowerCase();
                }).first();

                if (!stateOption.length) {
                    console.warn("State not found:", location.state);
                    return;
                }

                $("#state").val(stateOption.val());
                console.log("State Selected:", location.state);

                // Load cities
                await getCityList();

                // Select city
                let cityOption = $("#city option").filter(function() {
                    return $(this).text().trim().toLowerCase() === location.city.trim()
                        .toLowerCase();
                }).first();

                if (!cityOption.length) {
                    console.warn("City not found:", location.city);
                    return;
                }

                $("#city").val(cityOption.val());
                console.log("City Selected:", location.city);
            };
        });
    </script>
@endsection
