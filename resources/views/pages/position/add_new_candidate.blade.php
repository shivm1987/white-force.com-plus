

<style>
    .mt-10 {
        margin-top: 20px;
    }

    .modal.left .modal-dialog,
    .modal.right .modal-dialog {
    width: 1150px !important;
    max-width: 1150px !important;
    }
    
    .modal.left .modal-content, .modal.right .modal-content {
    height: auto !important;
    overflow-y: auto;
    }

    .card-title {
    font-size: 0.98rem;
    font-weight: 500;
    color: #000;
    text-transform: capitalize;
}
</style>
<div class="p-4">
   <form action="{{ route('candidate.store.from.position') }}" method="post"
        id="createCandidate" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-7 ">
                <div class="card">
                    <div class="card-header bg-primary">
                        <div class="col-12">
                            <h4 class="card-title text-white">Add Direct Candidate From Position To Pipeline </h4>
                            <small style="color: white;">({{ $positionDetails->position_name }})</small>
                        </div>
                    </div>
                    <div class="card-body" style="overflow: auto; height: 500px;">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title ">Basic Details</h4>
                                        </div>
                                        <div class="card-body"
                                            style="overflow-y: auto;">
                                            <div class="row" style="overflow-y: auto;">
                                                <input type="hidden" name="position_id" value="{{ $positionDetails->id }}">
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Full
                                                        Name:<span
                                                            style="color:red">*</span>
                                                    </label>
                                                    <input type="text"
                                                        class="form-control" name="name"
                                                        id="name" required>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">National/International:<span
                                                            style="color:red">*</span></label>
                                                    <select
                                                        class="default-select form-control wide"
                                                        name="nationality" required>
                                                        <option value="national">
                                                            National</option>
                                                        <option value="international">
                                                            International</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Contact:<span
                                                            style="color:red">*</span></label>
                                                    <input type="number"
                                                        class="form-control"
                                                        name="contact" id="contact" required>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Email:<span
                                                            style="color:red">*</span></label>
                                                    <input type="email"
                                                        class="form-control"
                                                        name="email" id="email" required>
                                                </div>

                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">Source:<span
                                                            style="color:red">*</span></label>
                                                    <select
                                                        class="default-select  form-control wide"
                                                        name="source">
                                                        <option value="">Select one
                                                        </option>
                                                        @foreach ($sources as $source)
                                                        <option
                                                            value="{{ $source->source_name }}">
                                                            {{ $source->source_name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label">Notice
                                                        Period:<span
                                                            style="color:red">*</span>
                                                        <small class="text-primary">
                                                            select in days</small>
                                                    </label>
                                                    <select
                                                        class="default-select  form-control wide"
                                                        name="notice_period">
                                                        <option value="">Select one
                                                        </option>
                                                        <option
                                                            value="Immediate Joiner">
                                                            Immediate Joiner</option>
                                                        <option value="15">15</option>
                                                        <option value="30">30</option>
                                                        <option value="45">45</option>
                                                        <option value="60">60</option>
                                                        <option value="90">90</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">Preffered
                                                        Location:<span
                                                            style="color:red">*</span></label>
                                                    <input type="text"
                                                        class="form-control"
                                                        list="location" name="location"
                                                        id="preffered_location">
                                                    <datalist id="location">
                                                        @foreach ($cities as $city)
                                                        <option
                                                            value="{{ $city->name }}">
                                                        </option>
                                                        @endforeach
                                                    </datalist>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label">Salary
                                                        Type:<span
                                                            style="color:red">*</span></label>
                                                    <select
                                                        class="default-select  form-control wide"
                                                        name="salary_type">
                                                        <option value="">select</option>
                                                        <option value="Inr">INR</option>
                                                        <option value="usd">USD</option>
                                                        <option value="pound">POUND
                                                        </option>
                                                        <option value="dirham">DIRHAM
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">Industry:<span
                                                            style="color:red">*</span></label>
                                                    <input type="text"
                                                        class="form-control"
                                                        name="industry" list="industry"
                                                        id="industry_type">
                                                    <datalist id="industry">
                                                        @foreach ($industries as $industry)
                                                        <option>{{
                                                            $industry->industry_name }}
                                                        </option>
                                                        @endforeach
                                                    </datalist>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Expected
                                                        Salary:<span
                                                            style="color:red">*</span>
                                                        <small
                                                            class="text-primary"></small>
                                                    </label>
                                                    <input type="text"
                                                        class="form-control"
                                                        name="expected_salary"
                                                        id="expected_salary"
                                                        placeholder="" required>
                                                    <small>Enter Amount or X % hike on
                                                        current salary</small>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">Experience:<span
                                                            style="color:red">*</span></label>
                                                    <select
                                                        class="default-select  form-control wide"
                                                        name="experience"
                                                        id="experience"
                                                        onchange="getvalue(this.value)">
                                                        <option value="">Select</option>
                                                        <option value="yes">Yes</option>
                                                        <option value="no">No</option>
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
                                                    <label class="col-form-label"
                                                        style="display:block">Company
                                                        Name:</label>
                                                    <input type="text"
                                                        class="form-control"
                                                        id="company_name"
                                                        name="company_name"
                                                        list="company_list" value="">
                                                    <datalist id="company_list"
                                                        name="company_name">
                                                        <option value="  " selected>
                                                    </datalist>

                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">Designation:</label>

                                                    <input type="text"
                                                        class="form-control"
                                                        id="designation"
                                                        name="designation"
                                                        list="designation_list"
                                                        value="">
                                                    <datalist id="designation_list">
                                                        <option value="  " selected>
                                                    </datalist>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">Current
                                                        Salary:
                                                        <small class="text-primary"> in
                                                            lakh</small>
                                                    </label>
                                                    <select name="current_salary_lakh"
                                                        id="current_salary_lakh"
                                                        class="default-select  form-control wide ">
                                                        <option value="">
                                                            Select one
                                                        </option>
                                                        @for ($i = 100000; $i <=
                                                            9900000; $i=$i + 100000)
                                                            <option>{{ $i }}
                                                            </option>
                                                            @endfor
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">Current
                                                        Salary:
                                                        <small class="text-primary"> in
                                                            thousand</small>
                                                    </label>
                                                    <select
                                                        class="default-select  form-control wide"
                                                        name="current_salary_thousand">
                                                        <option value="">Select one
                                                        </option>
                                                        @for ($i = 0; $i <= 99000; $i=$i
                                                            + 1000) <option
                                                            value="{{ $i }}">
                                                            {{ $i }}</option>
                                                            @endfor
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Last
                                                        Company:</label>
                                                    <input type="text"
                                                        class="form-control"
                                                        id="last_company"
                                                        name="last_company"
                                                        list="last_company_list">
                                                    <datalist id="last_company_list">

                                                        <option value="   " selected>

                                                    </datalist>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Last
                                                        CTC:</label>
                                                    <input type="text"
                                                        class="form-control"
                                                        name="last_ctc" id="last_ctc">
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label">Total
                                                        Experience:
                                                        <small class="text-primary"> in
                                                            years</small>
                                                    </label>
                                                    <select
                                                        class="default-select  form-control wide"
                                                        name="total_experience_year">
                                                        <option value="">Select one
                                                        </option>
                                                        @for ($i = 0; $i <= 60; $i++)
                                                            <option value="{{ $i }}">{{
                                                            $i }}
                                                            </option>
                                                            @endfor
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label">Total
                                                        Experience:
                                                        <small class="text-primary"> in
                                                            months</small>
                                                    </label>
                                                    <select
                                                        class="default-select  form-control wide"
                                                        name="total_experience_month">
                                                        <option value="">Select one
                                                        </option>
                                                        @for ($i = 0; $i <= 11; $i++)
                                                            <option value="{{ $i }}">
                                                            {{ $i }}
                                                            </option>
                                                            @endfor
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
                                            <h4 class="card-title">Education Details
                                            </h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 col-4 mb-2">
                                                    <label
                                                        class="col-form-label">Education
                                                        Type:<span
                                                            style="color:red">*</span></label>
                                                    <select
                                                        class="default-select  form-control "
                                                        name="education_type"
                                                        onchange="getType(this.value)"
                                                        id="education_type" required>
                                                        <option value="">Select
                                                            Education</option>
                                                        <option value="Below10th">Below
                                                            10th grade</option>
                                                        <option value="10th">10th grade
                                                            in high school</option>
                                                        <option value="12th">High
                                                            Secondary 12th</option>
                                                        <option value="diploma">Diploma
                                                        </option>
                                                        <option value="graduate">
                                                            Graduated</option>
                                                        <option value="post graduate">
                                                            Post Graduated</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-4 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Education
                                                        Year:<span
                                                            style="color:red">*</span></label>
                                                    <select
                                                        class="default-select  form-control "
                                                        name="education_year"
                                                        id="education_year" required>
                                                        <option value="">Select year
                                                        </option>
                                                        @for ($i = 2025; $i > 1950;
                                                        $i--)
                                                        <option value="{{ $i }}">
                                                            {{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-4 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Education
                                                        Name:<span
                                                            style="color:red">*</span></label>
                                                    <input type="text"
                                                        class="form-control"
                                                        id="education_name"
                                                        name="education_name"
                                                        list="education_list" readonly
                                                        value="" required>
                                                    <datalist id="education_list">
                                                        <option value="">
                                                        </option>
                                                        @foreach ($degrees as $degree)
                                                        <option>{{ $degree->degree_name
                                                            }}</option>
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
                                                    <label
                                                        class="col-form-label">Gender:<span
                                                            style="color:red">*</span></label>
                                                    <select class="  form-control wide"
                                                        name="gender" id="gender" required>
                                                        <option value="">Select one
                                                        </option>
                                                        <option value="male">Male
                                                        </option>
                                                        <option value="female">Female
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">Marital
                                                        Status:<span
                                                            style="color:red">*</span></label>
                                                    <select name="marital_status"
                                                        id="marital_status"
                                                        class="default-select  form-control wide" required>
                                                        <option value="">
                                                            Select One
                                                        </option>
                                                        <option value="married">Married
                                                        </option>
                                                        <option value="unmarried">
                                                            Unmarried</option>
                                                        <option value="widowed">Widowed
                                                        </option>
                                                        <option value="divorced">
                                                            Divorced</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Aadhar
                                                        Card:</label>
                                                    <input type="text"
                                                        class="form-control"
                                                        name="aadhar">
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Pan
                                                        Card:</label>
                                                    <input type="text"
                                                        class="form-control" name="pan">
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">Willing
                                                        to Relocate:<span
                                                            style="color:red">*</span></label>
                                                    <select
                                                        class="default-select  form-control wide"
                                                        name="relocate" >
                                                        <option value="">Select one
                                                        </option>
                                                        <option value="yes">Yes</option>
                                                        <option value="no">No</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label">Select
                                                        your Language:<span
                                                            style="color:red">*</span></label>
                                                    <select class="single-select "
                                                        name="language[]"
                                                        multiple="multiple"
                                                        id="languange" required>
                                                        @foreach ($languages as $language)
                                                        <option
                                                            value="{{ $language->language }}">
                                                            {{ $language->language }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label
                                                        class="col-form-label">Communication:<span
                                                            style="color:red">*</span></label>
                                                    <select name="communication"
                                                        id="communication"
                                                        class="default-select  form-control wide" required>
                                                        <option value="">Select One
                                                        </option>
                                                        <option value="excellent">
                                                            Excellent</option>
                                                        <option value="good">Good
                                                        </option>
                                                        <option value="average">Average
                                                        </option>
                                                        <option value="poor">Poor
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Date of
                                                        Birth:<span
                                                            style="color:red">*</span></label>
                                                    <input type="date"
                                                        name="date_of_birth"
                                                        class="form-control"
                                                        id="date_of_birth">
                                                </div>
                                                <div class="col-md- col-12 mb-2">
                                                    <label
                                                        class="col-form-label">Skills:<span
                                                            style="color:red">*</span></label>
                                                    <select
                                                        class="default-select  form-control wide "
                                                        name="skills[]"
                                                        multiple="multiple" id="skills"
                                                        required>
                                                    </select>
                                                    <small class="text-primary">Press
                                                        Comma "," or enter after you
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
                                                    <label
                                                        class="col-form-label">Country:<span
                                                            style="color:red">*</span></label>
                                                    <select
                                                        class="default form-control wide"
                                                        name="country" id="country" required>
                                                        <option value="" selected>Select
                                                            Country</option>
                                                        @foreach ($countries as $country)
                                                        <option
                                                            value="{{ $country->id }}">
                                                            {{ $country->name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-4 col-4 mb-2">
                                                    <label
                                                        class="col-form-label">State:<span
                                                            style="color:red">*</span></label>
                                                    <select class="form-control"
                                                        name="state" id="state" required>
                                                        <option value="">Select State
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 col-4 mb-2">
                                                    <label
                                                        class="col-form-label">City:<span
                                                            style="color:red">*</span></label>
                                                    <select class="form-control wide"
                                                        name="city" id="city" required>
                                                        <option value="">Select City
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Address:<span
                                                            style="color:red">*</span></label>
                                                    <input type="text" name="address"
                                                        id="address"
                                                        class="form-control">
                                                </div>
                                                <div class="col-md-6 col-6 mb-2">
                                                    <label class="col-form-label"
                                                        style="display:block">Postal
                                                        Code:</label>
                                                    <input type="text"
                                                        name="postel_code"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <input type="text" hidden id="json_row"
                                            name="json_row">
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
            <div class="col-5" style="height:562;" id="stickytypeheader">
                <div class="card">
                    <div class="card-header bg-primary">
                        <div class="card-title text-white">Resume</div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12 col-12 mb-2">
                            <label class="col-form-label" style="display:block">Select
                                your
                                Resume:<span style="color:red">*</span>
                                <small class="text-primary"> select pdf file
                                    only</small>
                            </label>
                            <div class="input-group ">
                                <div class="form-file">
                                    <input type="file"
                                        class="form-file-input form-control"
                                        name="resume" accept="application/pdf"
                                        id="resume" >
                                </div>
                            </div>
                        </div>

                        <div id="resumePreview" align="center">
                            @include('master.404')
                        </div>
                    </div>
                </div>
            </div>
        </div>
</form>
</div>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
     $('#country').val(101);
         getStateList();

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
                    await getCityList();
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

            $('#rightModal').on('shown.bs.modal', function () {
            $('#stickytypeheader').css('position', 'static');
            });
</script>


