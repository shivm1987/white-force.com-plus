<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>job details</title>
        <link
            href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
            rel="stylesheet" />
    </head>
    @include('partner_master.web_header')

    <body>
        <div class="mt-5">
            <img src="" alt="">
            <div class="job-listing-container" style="margin-top: 1rem;">

                <div class="header mt-1" style="margin-left:4%;">
                    <button class="button2">
                        <span class="fa-regular fa-circle-left"
                            onclick="history.back()">GO BACK</span>
                    </button>

                    <a href="#" style="text-decoration: none">
                        <button class="button3 toggle-btn" id="applyBtn">
                            <span>APPLY NOW</span>
                        </button>
                    </a>
                </div>

                <!-- <i class="fa-regular fa-circle-left"></i> -->

                <hr />

                <div class="job-details">
                    <h1>{{ ucfirst($position->position_name ?? '') }}</h1>
                    <p class="restaurant">
                        Job opening at <a class="job-opening" href="#">{{
                            ucfirst($position->city ?? '') }}</a>
                    </p>

                    <!-- Service section in a single column -->
                    <div class="job-info-column">
                        <div class="info-row">
                            <div class="info-title">
                                <i class="fas fa-map-marker-alt"></i>
                                <strong>Location</strong>
                            </div>
                            <div class="info-detail">
                                <p>{{ ucfirst($position->city ?? '') }}</p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-title">
                                <i class="fas fa-address-card"></i>
                                <strong>Address</strong>
                            </div>
                            <div class="info-detail">
                                <p>{{ $position->job_address ?? '' }}</p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-title">
                                <i class="fas fa-briefcase"></i>
                                <strong>Employment</strong>
                            </div>
                            <div class="info-detail">
                                <p>{{ $position->full_time ?? 'Full Time' }}</p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-title">
                                <i class="fas fa-calendar-alt"></i>
                                <strong>Qualification</strong>
                            </div>
                            <div class="info-detail">
                                <p>{{ ucwords($position->edu_qualification ??
                                    '') }}</p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-title">
                                <i class="fas fa-euro-sign"></i>
                                <strong>Payment</strong>
                            </div>
                            <div class="info-detail">
                                <p>{{ $position->min_salary ?? '' }} to {{
                                    $position->max_salary ?? '' }}</p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-title">
                                <i class="fas fa-users"></i>
                                <strong>Date Posted</strong>
                            </div>
                            <div class="info-detail">
                                <p>{{ $position->created_at->format('Y M,d') ??
                                    '' }}</p>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-title">
                                <i class="fa-solid fa-user-tie"></i>
                                <strong>HR</strong>
                            </div>
                            <div class="info-detail">
                                <p>{{ $position->contact_person_name ?? '' }}
                                </p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-title">
                                <i class="fa-regular fa-id-badge"></i>
                                <strong>Contact</strong>
                            </div>
                            <div class="info-detail">
                                <p>{{ $position->person_email ?? '' }}</p>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-title">
                                <i class="fa-regular fa-id-badge"></i>
                                <strong>Mobile</strong>
                            </div>
                            <div class="info-detail">
                                <p>{{ $position->person_contact ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr />

                <div class="job-description">
                    <h2>Job description</h2>
                    {!! nl2br($position->job_description) !!}
                    {{-- <p>
                        {!! nl2br(substr($position->job_description, 0, 400))
                        !!}
                        <a class="read-more" href="javascript:void(0);"
                            data-id="job-{{ $position->id }}">Read more</a>
                    </p>

                    <div id="full-description-job-{{ $position->id }}"
                        style="display:none;">
                        <p>
                            {!! nl2br(substr($position->job_description, 00))
                            !!}
                        </p>
                    </div> --}}
                </div>


                <hr />
                @php $skills = json_decode($position->skill_set);@endphp
                <div class="job-requirements">
                    <h2>Job requirements</h2>
                    <ul>
                        <li>
                            <b>Experience:</b> {{ $position->min_year_exp ?? ''
                            }} to
                            {{ $position->max_year_exp ?? '' }}
                            Year.
                        </li>
                        <li>
                            <b>Education :</b> {{ $position->edu_qualification
                            ?? '' }}
                        </li>
                        <li>
                            <b>Specilization :</b> {{ $position->specification
                            ?? '' }}...
                        </li>
                        <li>
                            <?php $Skills = json_decode($position->skill_set);
                        if (!is_array($Skills)) {
                            $Skills = [];
                        }
                        ?>
                            <b>Skills :</b><br>
                            @foreach ($Skills as $i => $Skill)
                            <b>{{ ++$i }}</b> {{ $Skill ?? '-' }} <br>
                            @endforeach
                        </li>
                        <li>
                            <b>Industry Type :</b> {{ $position->industry ?? '-'
                            }}
                        </li>
                        <li>
                            <b>Status :</b> Not Disclose.
                        </li>
                    </ul>
                </div>

                <hr />

                {{-- <div class="company-info">
                    <img class="company-logo"
                        src="{{ File::exists(public_path('client_images/' . $position->findClientGet->image)) ? url('client_images/' . $position->findClientGet->image) : asset('images/whiteforcelogo.png') }}"
                        height="100" />
                    <h4 class="company-name">Company Name&nbsp;:&nbsp;{{
                        $position->clientname ?? '' }}</h4>
                    <a href="{{ url($position->findClientGet->website) }}"
                        class="website-button"> Website<i
                            class="fas fa-external-link-alt"></i></a>
                </div>
                <hr />

                <div class="about-company mt-3">
                    <h3 style="margin-bottom: 10px">About Company</h3>
                    <p style="font-size: 16px">
                        {!! nl2br(substr($position->findClientGet->about, 0,
                        400)) !!}
                        <span id="full-description-about-{{ $position->id }}"
                            style="display:none;">
                            {!! nl2br(substr($position->findClientGet->about,
                            400)) !!}
                        </span>
                        <a class="read-more" href="javascript:void(0);"
                            data-id="about-{{ $position->id }}">Read more</a>
                    </p>
                </div> --}}


                <hr />
                <br>
                <div class="footer">
                    <a href="#" style="text-decoration: none">
                        <button
                            class="button1 footer-apply-btn toggle-btn">Apply to
                            Job</button>
                    </a>
                </div>
            </div>


            <div class="sidebar" id="sidebar">
                <form action="{{ url('applied_candidate') }}" method="post"
                    id="appliedCandidate" enctype="multipart/form-data">
                    @csrf
                    <div class="container">
                        <!-- Your Form Here -->
                        <i class="fa-solid fa-circle-xmark toggle-btn cut-button"
                            id="closeBtn"></i>

                        <h5>Basic Details</h5>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="resume">Resume</label>
                                <input type="text" id="json_row" name="json_row"
                                    hidden>
                                <input type="text" id="job_id" name="job_id"
                                    value="{{ $jobId }}" hidden>
                                <input type="text" id="portal_name"
                                    name="portal_name" value="{{ $portalName }}"
                                    hidden>
                                <input type="text" id="category" name="category"
                                    value="{{ $category }}" hidden>
                                <input type="file" id="resume"
                                    class="form-control"
                                    accept="application/pdf" name="resume">
                            </div>
                            <div class="form-group">
                                <label for="fullName">Full Name</label>
                                <input type="text" class="form-control"
                                    name="name" id="name"
                                    placeholder="Enter your full name">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact">Contact</label>
                                <input type="number" class="form-control"
                                    name="contact" id="contact"
                                    placeholder="Enter contact">
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control"
                                    name="email" id="email"
                                    placeholder="Enter email">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="location">Preferred Location</label>
                                <input type="text" class="form-control"
                                    list="location" name="location"
                                    id="preffered_location">
                                <datalist id="location">
                                    @foreach ($cities as $city)
                                    <option value="{{ $city->name }}"></option>
                                    @endforeach
                                </datalist>
                            </div>
                            <div class="form-group">
                                <label for="noticePeriod">Notice Period</label>
                                <select
                                    class="default-select  form-control wide"
                                    name="notice_period">
                                    <option value="">Select one</option>
                                    <option value="0">Immediate Joiner</option>
                                    <option value="15">15</option>
                                    <option value="30">30</option>
                                    <option value="45">45</option>
                                    <option value="60">60</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="industry">Industry</label>
                                <input type="text" class="form-control"
                                    name="industry" list="industry"
                                    id="industry_type"
                                    placeholder="Enter industry">
                                <datalist id="industry">
                                    @foreach ($industries as $industry)
                                    <option>{{ $industry->industry_name }}
                                    </option>
                                    @endforeach
                                </datalist>
                            </div>
                            <div class="form-group">
                                <label for="expectedSalary">Expected
                                    Salary</label>
                                <input type="number" class="form-control"
                                    name="expected_salary" id="expected_salary"
                                    placeholder="In amount">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="experience">Experience</label>
                                <select
                                    class="default-select  form-control wide"
                                    name="experience" id="experience"
                                    onchange="getvalue(this.value)">
                                    <option value="">Select</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>
                        </div>

                        <!-- Company Details -->
                      <div id="experienceSection" style="display:none;">
                    
                        <h5>Company Details</h5>
                    
                        <div class="form-row">
                            <div class="form-group">
                                <label>Company Name</label>
                                <input type="text" class="form-control" id="company_name"
                                    name="company_name">
                            </div>
                    
                            <div class="form-group">
                                <label>Designation</label>
                                <input type="text" class="form-control" id="designation"
                                    name="designation">
                            </div>
                        </div>
                    
                        <div class="form-row">
                            <div class="form-group">
                                <label>Current Salary in Lakh</label>
                                <select class="form-control" name="current_salary_lakh">
                                    <option value="">Select</option>
                                </select>
                            </div>
                    
                            <div class="form-group">
                                <label>Current Salary in Thousand</label>
                                <select class="form-control" name="current_salary_thousand">
                                    <option value="">Select</option>
                                </select>
                            </div>
                        </div>
                    
                        <div class="form-row">
                            <div class="form-group">
                                <label>Total Experience (Years)</label>
                                <select class="form-control" name="total_experience_year">
                                    <option value="">Select</option>
                                </select>
                            </div>
                    
                            <div class="form-group">
                                <label>Total Experience (Months)</label>
                                <select class="form-control" name="total_experience_month">
                                    <option value="">Select</option>
                                </select>
                            </div>
                        </div>
                    
                    </div>

                        <!-- Education Details -->
                        <h5>Education Details</h5>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="educationType">Education
                                    Type</label>
                                <select class="default-select  form-control "
                                    name="education_type"
                                    onchange="getType(this.value)"
                                    id="education_type">
                                    <option value="">Select Education</option>
                                    <option value="Below10th">Below 10th grade
                                    </option>
                                    <option value="10th">10th grade in high
                                        school</option>
                                    <option value="12th">High Secondary 12th
                                    </option>
                                    <option value="diploma">Diploma</option>
                                    <option value="graduate">Graduated</option>
                                    <option value="post graduate">Post Graduated
                                    </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="educationYear">Education
                                    Year</label>
                                <select class="default-select  form-control "
                                    name="education_year" id="education_year">
                                    <option value="">Select year</option>
                                    @for ($i = 2024; $i > 1950; $i--)
                                    <option value="{{ $i }}">
                                        {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="educationName">Education Name</label>
                            <input type="text" class="form-control"
                                id="education_name" name="education_name"
                                list="education_list" readonly value=""
                                aria-readonly="true">
                            <datalist id="education_list">
                                <option value=""></option>
                                @foreach ($degrees as $degree)
                                <option>{{ $degree->degree_name }}</option>
                                @endforeach
                            </datalist>
                        </div>

                        <!-- Personal Details -->
                        <h5>Personal Details</h5>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select class="  form-control wide"
                                    name="gender" id="gender">
                                    <option value="">Select one</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="maritalStatus">Marital
                                    Status</label>
                                <select name="marital_status"
                                    id="marital_status"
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
                        </div>


                        <div class="form-row">
                            <label class="form-label"
                                for="form6Example1">Willing to Relocate</label>
                            <select class="default-select form-control wide"
                                name="relocate">
                                <option value="">Select one</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>


                            <div class="mb-3 col-12 col-md-12">
                                <label for="expertise" class="form-label">Select
                                    your Language</label>
                                <select name="language[]" id="language" multiple
                                    class="form-control language" required>
                                    @foreach ($languages as $language)
                                    <option value="{{ $language->language }}">
                                        {{ $language->language }}
                                    </option>
                                    @endforeach
                                </select>




                            </div>
                        </div>


                        <div class="form-row">
                            <div class="form-group">
                                <label for="communication">Communication</label>
                                <select name="communication" id="communication"
                                    class="default-select  form-control wide">
                                    <option value="">Select One</option>
                                    <option value="excellent">Excellent</option>
                                    <option value="good">Good</option>
                                    <option value="average">Average</option>
                                    <option value="poor">Poor</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="dob">Date of Birth</label>
                                <input type="date" name="date_of_birth"
                                    class="form-control" id="date_of_birth">
                            </div>
                        </div>

                        <div class="mb-3 col-12 col-md-12">
                            <label for="skills">Skills</label>
                            <select name="skills[]" id="skills" multiple
                                class="form-control skills">

                            </select>
                        </div>



                        <!-- Location Details -->
                        <h5>Location Details</h5>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="country">Country</label>
                                <select class="default form-control wide"
                                    name="country" id="country"
                                    onchange="getStateList();">
                                    <option value="">Country</option>
                                    @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">
                                        {{ $country->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">

                                <label for="State">State</label>
                                <select class="form-control" name="state"
                                    id="state" onchange="getCityList();">
                                    <option value=""> State</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="city">City</label>
                                <select class="form-control wide" name="city"
                                    id="city">
                                    <option value=""> City</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" name="address" id="address"
                                    class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="postalCode">Postal Code</label>
                                <input type="text" name="postel_code"
                                    class="form-control">
                            </div>
                        </div>
                        <!-- Continue adding the rest of the form as provided -->
                        <div class="formbtn">
                            <button type="submit"
                                class="submit-btn button1">Submit</button>
                        </div>
                    </div>
                </form>
                <div id="loader-container" style="display:none">
                    <p>Parsing resume, please wait...</p>
                </div>
            </div>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script
                src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js">
            </script>
            <script
                src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js">
            </script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
    
        const resumeInput = document.getElementById('resume');
        const loader = document.getElementById('loader-container');
    
        if (!resumeInput) {
            console.error("Resume input not found");
            return;
        }
    
        // 🔹 Convert DOB → yyyy-mm-dd
        function parseDateToYMD(dateStr) {
            if (!dateStr) return '';
            const cleaned = dateStr.replace(/(\d+)(st|nd|rd|th)/gi, '$1').replace(',', '').trim();
            const d = new Date(cleaned);
            if (isNaN(d)) return '';
            return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
        }
    
        // 🔥 Resume change handler
        resumeInput.addEventListener('change', async function () {
    
            console.log("Resume selected");
    
            const file = this.files[0];
            if (!file) return;
    
            if (file.size > 3 * 1024 * 1024) {
                alert("Resume size must be under 3MB");
                this.value = "";
                return;
            }
    
            loader.style.display = 'block';
    
            const formData = new FormData();
            formData.append('resumes', file);
    
            try {
                console.log("Calling resume parser API...");
    
                const response = await fetch(
                    "https://astro-buddy.in/parser/api/v1/autofill",
                    {
                        method: "POST",
                        headers: {
                            "x-api-key": "1b2c3d4e-5f6a-7b8c-9d0e-1f2a3b4c5d6e"
                        },
                        body: formData
                    }
                );
    
                const result = await response.json();
                loader.style.display = 'none';
    
                console.log("Parser Response:", result);
    
                const parsed = result?.data?.successes?.[0]?.form_data;
                if (!parsed) {
                    console.warn("No parsed data returned");
                    return;
                }
    
              await fillParsedCandidateData(parsed);
    
            } catch (err) {
                loader.style.display = 'none';
                console.error("Resume parser error:", err);
            }
        });
    });

    async function fillParsedCandidateData(parsed) {
    
    /* ================= BASIC ================= */
    $('#name').val(parsed.full_name || '');
    $('#email').val(parsed.email || '');
    
    let contact = parsed.contact || '';
    contact = contact.replace(/^(\+?0*91|\+1)[-\s]*/i, '');
    contact = contact.replace(/\D+/g, '');
    $('#contact').val(contact);
    
    $('#industry_type').val(parsed.industry || '');
    $('#expected_salary').val(parsed.expected_salary || '');
    $('#preffered_location').val(parsed.preferred_location || '');
    $('[name="notice_period"]').val(parsed.notice_period_days || '');
    
    /* ================= EXPERIENCE ================= */
    if (
    Array.isArray(parsed.experience_details) &&
    parsed.experience_details.length > 0
    ) {
    $('#experience').val('yes').trigger('change');
    
    const lastExp = parsed.experience_details.at(-1);
    
    $('#company_name').val(lastExp.company_name || '');
    $('#designation').val(lastExp.role || '');
    
    } else {
    $('#experience').val('no').trigger('change');
    }
    
    /* ================= EDUCATION (HIGHEST) ================= */
    const highestEdu = getHighestEducation(parsed.education);
    if (highestEdu) {
    
    $('#education_type option').each(function () {
    if
    ($(this).text().toLowerCase().includes(highestEdu.education_type.toLowerCase()))
    {
    $('#education_type').val($(this).val());
    }
    });
    
    $('#education_name').val(highestEdu.education_name || '');
    $('#education_year').val(highestEdu.education_year || '');
    }
    
    /* ================= PERSONAL ================= */
    $('#gender').val((parsed.gender || '').toLowerCase());
    $('#marital_status').val(normalizeMaritalStatus(parsed.marital_status));
    $('#communication').val((parsed.communication || '').toLowerCase());
    $('#date_of_birth').val(parseDOBtoYMD(parsed.date_of_birth));
    
    /* ================= LANGUAGES ================= */
    if (Array.isArray(parsed.languages)) {
    $('#language option').each(function () {
    if (parsed.languages.includes($(this).val())) {
    $(this).prop('selected', true);
    }
    });
    }
    
    /* ================= SKILLS ================= */
    if (Array.isArray(parsed.skills)) {
    const skillsSelect = $('#skills');
    skillsSelect.empty();
    parsed.skills.forEach(skill => {
    skillsSelect.append(new Option(skill, skill, true, true));
    });
    skillsSelect.trigger('change');
    }
    
    /* ================= LOCATION ================= */
    if (parsed.location) {
    await fillLocation(parsed.location);
    }
    
    /* ================= STORE JSON ================= */
    $('#json_row').val(JSON.stringify(parsed));
    }

    window.fillLocation = async function (location) {
    
    if (!location) return;
    
    $('#address').val(location.address || '');
    $('[name="postel_code"]').val(location.postal_code || '');
    
    // COUNTRY
    const countryOption = $('#country option').filter(function () {
    return $(this).text().trim().toLowerCase() === location.country?.toLowerCase();
    }).first();
    
    if (!countryOption.length) return;
    
    $('#country').val(countryOption.val());
    await getStateList();
    
    // STATE
    const stateOption = $('#state option').filter(function () {
    return $(this).text().trim().toLowerCase() === location.state?.toLowerCase();
    }).first();
    
    if (!stateOption.length) return;
    
    $('#state').val(stateOption.val());
    await getCityList();
    
    // CITY
    const cityOption = $('#city option').filter(function () {
    return $(this).text().trim().toLowerCase() === location.city?.toLowerCase();
    }).first();
    
    if (!cityOption.length) return;
    
    $('#city').val(cityOption.val());
    };

    function normalizeMaritalStatus(value) {
    if (!value) return '';
    value = value.toLowerCase();
    if (value.includes('un')) return 'unmarried';
    if (value.includes('married')) return 'married';
    if (value.includes('widow')) return 'widowed';
    if (value.includes('divorce')) return 'divorced';
    return '';
    }
    
    function parseDOBtoYMD(dob) {
    if (!dob) return '';
    const parts = dob.split('-');
    if (parts.length !== 3) return '';
    return `${parts[2]}-${parts[1]}-${parts[0]}`;
    }
    
    function getHighestEducation(educationArray) {
    if (!Array.isArray(educationArray)) return null;
    
    const priority = [
    'phd',
    'm.sc',
    'msc',
    'm.tech',
    'mba',
    'post',
    'graduate',
    'diploma'
    ];
    
    return educationArray.sort((a, b) => {
    const aIndex = priority.findIndex(p =>
    a.education_type.toLowerCase().includes(p));
    const bIndex = priority.findIndex(p =>
    b.education_type.toLowerCase().includes(p));
    return (aIndex === -1 ? 99 : aIndex) - (bIndex === -1 ? 99 : bIndex);
    })[0];
    }
            </script>
            <script type="application/ld+json">
                {
        "@context": "https://schema.org/",
        "@type": "JobPosting",
        "title": "Technical Sales Engineer",
        "description": "Sales and Business Development:\n\nIdentify new business opportunities in the clean tech sector, focusing on acquiring new clients and expanding existing accounts.\n\nConduct product demonstrations, presentations, and site visits to showcase the technical advantages and benefits of Sparkle Clean Tech products.\n\nGenerate technical proposals and quotations tailored to customer requirements, including specifications and pricing.\n\nManage the entire sales lifecycle: prospecting, lead generation, product recommendation, negotiations, and closing deals.\n\nMaintain strong relationships with new and existing clients, providing ongoing support and ensuring satisfaction.\n\nTechnical Consultation:\n\nUnderstand customer needs and deliver tailored technical solutions, addressing client-specific challenges.\n\nProvide technical advice, guidance, and solutions during pre-sales and post-sales stages.\n\nAssist clients in system design and integration of clean tech solutions, ensuring compatibility and efficiency.\n\nRespond to technical inquiries, providing in-depth product knowledge and troubleshooting assistance.\n\nCollaboration with Engineering Teams:\n\nWork closely with engineering teams to ensure the technical specifications align with customer needs.\n\nCommunicate customer requirements and feedback to product development teams for ongoing product improvement.\n\nMarket Research & Competitive Analysis:\n\nStay informed on the latest market trends, innovations, and competitive landscape in the clean tech industry.",
        "identifier": {
            "@type": "PropertyValue",
            "name": "Google",
            "value": "1234567"
        },
        "datePosted": "2025-05-02",
        "validThrough": "2025-05-17T00:00:00+05:30",
        "employmentType": "FULL_TIME",
        "hiringOrganization": {
            "@type": "Organization",
            "name": "White Force",
            "sameAs": "https://white-force.com/",
            "logo": "https://white-force.com/plus/v2login/logo/whiteforcelogo_portrait_color.png"
        },
        "jobLocation": {
            "@type": "Place",
            "address": {
            "@type": "PostalAddress",
            "streetAddress": "123 Industrial Area, Andheri East",
            "addressLocality": "Mumbai",
            "addressRegion": "MH",
            "postalCode": "400001",
            "addressCountry": "IN"
            }
        },
        "baseSalary": {
            "@type": "MonetaryAmount",
            "currency": "INR",
            "value": {
            "@type": "QuantitativeValue",
            "minValue": 600000,
            "maxValue": 700000,
            "unitText": "YEAR"
            }
        }
        }
            </script>


            <script>
                $(document).ready(function($) {
                $("#appliedCandidate").validate({
                    rules: {
                       
                        name: {
                            required: true,
                            validName: true
                        },
                        contact: {
                            required: true,
                            minlength: 10,
                            maxlength: 10
                        },
                        email: {
                            required: true,
                            email: true,
                        },
                        expected_salary: "required",
                        location: "required",
                        notice_period: "required",
                        industry: "required",
                        expected_salary: "required",
                        education_type: "required",
                        education_year: "required",
                        gender: "required",
                        marital_status: "required",
                        communication: "required",
                        date_of_birth: "required",
                        skills: "required",
                        country: "required",
                        state: "required",
                        city: "required",
                        address: "required",
                    },
                    messages: {
                       
                        name: {
                            required: "*Please enter your Name",
                            validName: "Name cannot contain numbers"
                        },
                        contact: {
                            required: "*Please enter your phone number",
                            minlength: "*Please enter your valid phone number",
                            maxlength: "*Please enter your valid phone number",
                        },
                        email: {
                            required: "*Please enter your email address",
                            email: "*Please enter your valid email address",
                        },
                        location: "*Please enter your location ",
                        notice_period: "*Please enter your notice period",
                        industry: "*Please enter your industry",
                        expected_salary: "*Please enter your expected salary",
                        education_type: "*Please enter your education type",
                        education_year: "*Please enter your education year",
                        gender: "*Please enter your gender",
                        marital_status: "*Please enter your marital status",
                        communication: "*Please enter your communication",
                        date_of_birth: "*Please enter your date of birth",
                        skills: "*Please enter your skills",
                        country: "*Please enter your country",
                        state: "*Please enter your state",
                        city: "*Please enter your city",
                        address: "*Please enter your address",
                    },
                    errorPlacement: function(error, element) {

                        error.insertBefore(element);

                    },
                    submitHandler: function(form) {
                        form.submit();
                    }

                });
            });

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

            {{--  let resume = document.querySelector('#resume');
            resume.addEventListener('change', function(e) {
                var loader = document.querySelector('#loader-container');
                loader.style.display = "block";
                e.preventDefault();
                var file = document.querySelector('#resume').files[0];
                const formData = new FormData();
                formData.append('resume', file, 'userFile.pdf');
                var a = new Promise((resolve, reject) => {
                    fetch('https://happyhire.co.in/new_resume/api', {
                            method: "POST",
                            body: formData,
                        })
                        .then(res => res.json())
                        .then(data => {
                            var x = data;
                            loader.style.display = "none";
                            console.log(x);
                            document.querySelector('#json_row').value = JSON.stringify(x.data);
                            document.querySelector('#name').value = x.data.Name[0];
                            var skills = x.data.Skills;
                            for (skill of skills) {
                                document.querySelector('#skills').add(dynamicOptionCreate(skill));
                            }
                            var phone = x.data.Phone[0];
                            phone = phone.replace("+91", "");
                            phone = parseInt(phone);
                            document.querySelector('#contact').value = phone;
                            document.querySelector('#email').value = x.data.Email;
                            document.querySelector('#address').value = x.data.Address;
                            var company = x.data.work_experience;
                            for (details of company) {
                                document.querySelector('#company_list').appendChild(dynamicOptionCreate(
                                    details
                                    .Work_Organisation));
                                document.querySelector('#designation_list').appendChild(dynamicOptionCreate(
                                    details.Work_Desgination));
                            }
                            document.querySelector('#gender').add(dynamicOptionCreate(x.data.Gender[0]));
                        })
                        .catch(err => console.log(err));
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

            $(".language").select2({
                tags: true,
                tokenSeparators: [',', ' ']
            });

            $(".skills").select2({
                tags: true,
                tokenSeparators: [',', ' ']
            });
            </script>

            <script>
                const sidebar = document.getElementById("sidebar");
            const toggleBtns = document.querySelectorAll(".toggle-btn"); // Select all toggle buttons
            const mainContent = document.getElementById("mainContent");
            const jobListingContainer = document.querySelector(
                ".job-listing-container"
            );

            toggleBtns.forEach((btn) => {
                btn.addEventListener("click", () => {
                    sidebar.classList.toggle("active"); // Toggle the sidebar active state
                    jobListingContainer.classList.toggle("active-sidebar-joblist");
                    console.log("madebyaman");
                    jobListingContainer.classList.toggle("website-button-sidebarActive");

                    if (sidebar.classList.contains("active")) {
                        mainContent.style.marginRight = "400px"; // Adjust the main content
                    } else {
                        mainContent.style.marginRight = "0"; // Restore the main content
                    }
                });
            });
            </script>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                document.querySelectorAll('.read-more').forEach(function(button) {
                    button.addEventListener('click', function(event) {
                        event.preventDefault();

                        // Get the ID associated with this "Read more" button
                        let id = this.getAttribute('data-id'); // e.g., 'job-1' or 'about-1'
                        let descriptionDiv = document.getElementById('full-description-' + id);

                        if (descriptionDiv) {
                            // Toggle visibility
                            if (descriptionDiv.style.display === 'none') {
                                descriptionDiv.style.display = 'block';
                                this.textContent = 'Read less'; // Change button text to 'Read less'
                            } else {
                                descriptionDiv.style.display = 'none';
                                this.textContent =
                                    'Read more'; // Change button text back to 'Read more'
                            }
                        } else {
                            console.warn('Description div not found for id:', id);
                        }
                    });
                });
            });


            function getStateList() {
                const countryId = $('#country').val();
                $.ajax({
                    url: "{{ url('get-state') }}" + "/" + countryId,
                    type: 'GET',
                    success: function(response) {
                        $('#state').html(response.html);
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }

            function getCityList() {
                const stateId = $('#state').val();
                $.ajax({
                    url: "{{ url('get-city') }}" + "/" + stateId,
                    type: 'GET',
                    success: function(response) {
                        $('#city').html(response.html);
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            }
            </script>
            <script>
                document.getElementById('applyBtn').addEventListener('click', function() {
                document.getElementById('applyBtn').style.visibility =
                    'hidden'; // Hide the apply button but retain its space and styles
                document.getElementById('sidebar').style.visibility = 'visible'; // Show the form
            });

            document.getElementById('closeBtn').addEventListener('click', function() {
                document.getElementById('sidebar').style.visibility = 'hidden'; // Hide the form
                document.getElementById('applyBtn').style.visibility = 'visible'; // Show the apply button again
            });

            
            </script>
            <script>
                function getvalue(value) {
            
                if (value === 'yes') {
                    $('#experienceSection').slideDown();
                } else {
                    $('#experienceSection').slideUp();
            
                    // Clear values when NO
                    $('#company_name, #designation').val('');
                    $('[name="current_salary_lakh"]').val('');
                    $('[name="current_salary_thousand"]').val('');
                    $('[name="total_experience_year"]').val('');
                    $('[name="total_experience_month"]').val('');
                }
            }
            </script>
            <script>
                $(document).ready(function () {
            
                // Default → NO experience
                $('#experience').val('no');
                $('#experienceSection').hide();
            
            });
            </script>
        </div>
    </body>

</html>