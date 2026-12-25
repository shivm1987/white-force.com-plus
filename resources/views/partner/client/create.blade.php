@extends('partner_master.master')
@section('title', 'Add Client')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap">

    <style>
        /* ============================================================
           ADD CLIENT  —  "op-" design system (dual theme)
        ============================================================ */
        .cli {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #25c242;
            --op-amber: #F6A609;
            --op-danger: #FF4C61;
            --op-radius: 16px;

            --cli-card: #ffffff;
            --cli-card-2: #F7F7FF;
            --cli-text: #2d305c;
            --cli-body: #5B6478;
            --cli-border: #E8E8FA;
            --cli-shadow: 0 12px 34px -26px rgba(8, 58, 94, .55);
            --cli-shadow-lg: 0 24px 50px -28px rgba(8, 58, 94, .55);

            padding-top: 1.5rem;
            color: var(--cli-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
        }
        html[data-theme="dark"] .cli {
            --cli-card: #151A24;
            --cli-card-2: #1b2230;
            --cli-text: #e8edf7;
            --cli-body: #9aa6bb;
            --cli-border: #2a3344;
            --cli-shadow: 0 14px 40px -26px rgba(0, 0, 0, .7);
            --cli-shadow-lg: 0 22px 50px -22px rgba(0, 0, 0, .75);
            background: radial-gradient(circle at 1px 1px, rgba(99, 102, 241, .06) 1px, transparent 0) 0 0 / 26px 26px, #0c0f17;
        }
        .cli, .cli * { box-sizing: border-box; font-family: "Poppins", sans-serif; }
        .cli h1, .cli h2, .cli h3, .cli h4, .cli h5, .cli h6, .cli strong, .cli b {
            font-family: "Space Grotesk", sans-serif !important;
            color: var(--cli-text);
        }

        @keyframes cliFade { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .cli-anim { opacity: 0; animation: cliFade .5s cubic-bezier(.2,.7,.3,1) forwards; }

        /* ---------- hero ---------- */
        .cli-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            padding: 24px 28px; margin-bottom: 22px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
            background:
                radial-gradient(120% 140% at 0% 0%, #5b5bff 0%, transparent 45%),
                radial-gradient(120% 160% at 100% 100%, #2018b8 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .8);
        }
        html[data-theme="dark"] .cli-hero { box-shadow: none; }
        .cli-hero::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .5; mix-blend-mode: overlay;
        }
        .cli-hero-left { position: relative; z-index: 2; display: flex; align-items: center; gap: 14px; }
        .cli-hero-ic {
            width: 50px; height: 50px; border-radius: 14px; flex-shrink: 0;
            background: rgba(255,255,255,.18); border: 1.5px solid rgba(255,255,255,.4);
            display: flex; align-items: center; justify-content: center; font-size: 20px; color: #fff;
        }
        .cli-hero h4 { color: #fff; margin: 0 0 2px; font-size: 20px; }
        .cli-hero p { color: rgba(255,255,255,.85); margin: 0; font-size: 12.5px; }
        .cli-hero-actions { position: relative; z-index: 2; }
        .cli-btn-white {
            display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px;
            border-radius: 10px; font-weight: 600; font-size: 13.5px; background: #fff; color: var(--op-primary);
            border: none; transition: .25s; text-decoration: none; cursor: pointer;
        }
        .cli-btn-white:hover { color: var(--op-primary); transform: translateY(-2px); box-shadow: 0 14px 24px -14px rgba(0,0,0,.4); }

        /* ---------- form card ---------- */
        .cli-form-card {
            background: var(--cli-card); border: 1px solid var(--cli-border); border-radius: var(--op-radius);
            box-shadow: var(--cli-shadow); padding: 30px 34px; margin-bottom: 22px;
        }
        .cli-section-title {
          font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.3px;
    color: var(--op-primary);
    display: flex;
    align-items: center;
    gap: 4px;
    margin: 26px 0 16px;
    padding-top: 18px;
    border-top: 1px solid var(--cli-border);
        }
        .cli-section-title:first-of-type { margin-top: 0; padding-top: 0; border-top: none; }

        .cli-field-row { display: flex; align-items: flex-start; gap: 20px; margin-bottom: 20px; flex-wrap: wrap; }
        .cli-field-row > label {
            flex: 0 0 190px; font-size: 13px; font-weight: 500; color: var(--cli-text); padding-top: 11px;
        }
        .cli-field-row > .cli-field-input { flex: 1 1 320px; max-width: 460px; }
        .cli-field-row > .cli-field-input.is-wide { max-width: 600px; }

        .cli .form-control {
            height: 44px;  border: 1px solid var(--cli-border) !important;
            background: var(--cli-card-2) !important; color: var(--cli-text) !important; font-size: 13.5px !important;
        }
        .cli textarea.form-control { height: auto; min-height: 110px; padding: 12px; }
        .cli .form-control:focus { border-color: var(--op-primary) !important; box-shadow: 0 0 0 3px rgba(63,62,237,.15) !important; outline: none; }
        .cli .form-control::placeholder { color: var(--cli-body); opacity: .7; }

        .cli-loc-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; max-width: 640px; }
        @media (max-width: 640px) { .cli-loc-grid { grid-template-columns: 1fr; } }

        /* ---------- agreement upload ---------- */
        .cli-agr-preview {
            border: 1px solid var(--cli-border); border-radius: 12px; overflow: hidden; background: var(--cli-card-2);
            max-width: 600px; min-height: 2px;
        }
        .cli-agr-preview:empty { display: none; }
        .cli-agr-preview iframe { width: 100%; display: block; background: #fff; }

        /* ---------- submit ---------- */
        .cli-submit-row { margin-top: 8px; }
        .cli-submit-btn {
            height: 46px; padding: 0 34px; border: none; border-radius: 11px; color: #fff; font-weight: 600; font-size: 14px;
            display: inline-flex; align-items: center; gap: 9px;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            box-shadow: 0 14px 24px -10px rgba(63,62,237,.7); transition: .25s; cursor: pointer;
        }
        .cli-submit-btn:hover { transform: translateY(-2px); box-shadow: 0 18px 30px -10px rgba(63,62,237,.8); color: #fff; }

        /* validation error text (jquery-validate appends a <label class="error">) */
        .cli label.error { color: var(--op-danger) !important; font-size: 12px; font-weight: 500; display: block; margin-top: 5px; }

        /* ---------- cropper modal stacking + duplicate fix ---------- */
        .modal-backdrop { z-index: 1040 !important; }
        #modal_crop.modal { z-index: 1055 !important; }

        @media (max-width: 767px) {
            .cli-field-row { flex-direction: column; }
            .cli-field-row > label { flex: none; padding-top: 0; }
        }

.newElement{
   display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
}
.cli-field-row{
    width: 48%;
}
.form-file{
border:none;
background:none;
}
    </style>

    <div class="content-body cli">
        <div class="container-fluid">

            {{-- ===================== HERO ===================== --}}
            <div class="cli-hero cli-anim" style="animation-delay:.02s">
                <div class="cli-hero-left">
                    <div class="cli-hero-ic"><i class="fa-solid fa-building-circle-check"></i></div>
                    <div>
                        <h4>Client Details</h4>
                        <p>Add a new client — company info, agreement &amp; location.</p>
                    </div>
                </div>
                <div class="cli-hero-actions">
                    <a href="{{ url('client') }}" class="cli-btn-white"><i class="fa-solid fa-arrow-left"></i> Back to Client List</a>
                </div>
            </div>

            {{-- ===================== FORM ===================== --}}
            <div class="cli-form-card cli-anim" style="animation-delay:.06s">
                <div class="basic-form">
                    <form action="{{ route('client.store') }}" method="post" id="createClient" enctype="multipart/form-data" style="position:relative;">
                        @csrf

                        <div class="cli-section-title"><i class="fa-solid fa-building"></i> Company Details</div>

                        <div class="newElement">

                       

                        <div class="cli-field-row">
                            <label class="col-form-label">Company Name</label>
                            <div class="cli-field-input">
                                <input type="text" class="form-control" placeholder=" Company name"
                                    name="company_name">
                            </div>
                        </div>

                        <div class="cli-field-row">
                            <label class="col-form-label">Email Address</label>
                            <div class="cli-field-input">
                                <input type="email" class="form-control" placeholder=" Enter Email Address"
                                    name="email">
                            </div>
                        </div>

                        <div class="cli-field-row">
                            <label class="col-form-label">Company Percentage</label>
                            <div class="cli-field-input">
                                <input type="number" class="form-control" placeholder="Enter Company Percentage"
                                    name="percent">
                            </div>
                        </div>

                        <div class="cli-field-row">
                            <label class="col-form-label">Company Type</label>
                            <div class="cli-field-input">
                                <div class="input-group ">
                                    <select class="form-control " name="type">
                                        <option selected value="">Select</option>
                                        @foreach($industries as $industry)
                                        <option value="{{ $industry->industry_name }}">{{ $industry->industry_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="cli-field-row">
                            <label class="col-form-label">Company Website</label>
                            <div class="cli-field-input">
                                <input type="text" class="form-control" placeholder="Company Website"
                                    name="company_website">
                            </div>
                        </div>

 </div>

                        <div class="cli-section-title"><i class="fa-solid fa-image"></i> Branding &amp; Documents</div>

<div style="display: flex;  align-items: start;   justify-content: space-between;">



                        <div class="cli-field-row">
                            <label class="col-form-label">Company Image</label>
                            <div class="cli-field-input">
                                <div class="input-group ">
                                    <div class="form-file">
                                        @include('cropper.cropper')
                                    </div>
                                </div>
                            </div>
                        </div>

<div style="display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;">
                        <div class="cli-field-row" style="min-width: 90%;">
                            <label class="col-form-label">Aggrement</label>
                            <div class="cli-field-input is-wide">
                                <div class="input-group ">
                                    <div class="form-file">
                                        <input type="file" class="form-file-input form-control"
                                         name="aggrement" accept="application/pdf" id="aggrement">
                                    </div>
                                </div>
                                <div id="aggrementPreview" class="cli-agr-preview mt-4">

                                </div>
                            </div>
                        </div>

                        <div class="cli-field-row" id="editor" style="min-width: 90%;">
                            <label class="col-form-label">About Company</label>
                            <div class="cli-field-input is-wide">
                                <textarea class="form-control" placeholder="About Company"
                                    name="about_company"></textarea>
                            </div>
                        </div>
</div>

                        </div>

                        <div class="cli-section-title"><i class="fa-solid fa-location-dot"></i> Location</div>

                        <div class="cli-field-row">
                            <label class="col-form-label">Select Location</label>
                            <div class="cli-field-input is-wide">
                                <div class="cli-loc-grid">
                                    <div class="">
                                        <select class="default form-control wide" name="countries" id="country" onchange="getStateList();">
                                            <option  value="">Country</option>
                                            @foreach($countries as $country)
                                            <option  value="{{ $country->id }}">{{ $country->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <select class="form-control" name="states" id="state"
                                        onchange="getCityList();">
                                        <option value=""> State</option>
                                    </select>
                                    <select class="form-control wide" name="city" id="city">
                                        <option value=""> City</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="cli-field-row cli-submit-row" style=" position: absolute; right: 2%;  bottom: 0%;">
                            <label class="col-form-label"></label>
                            <div class="cli-field-input">
                                <button class="cli-submit-btn" type="submit"><i class="fa-solid fa-circle-plus"></i> Create
                                    Company</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>


    <script src="{{ url('assets') }}/vendor/jquery-validation/jquery.validate.min.js"></script>
    <script>

            $('#country').val(101);
            getStateList();

            function getStateList(){
                const countryId = $('#country').val(); // Replace with the desired country ID
                $.ajax({
                    url: "{{ url('get-state') }}" +"/"+ countryId,
                    type: 'GET',
                    success: function(response) {
                        // Handle the response containing the state list
                        console.log(response);
                        // Handle the response containing the state list
                        const selectElement = $('#state');

                        // Clear previous options
                        selectElement.empty();

                        // Append new options
                        const option = $('<option>').val('').text('Select State');
                        selectElement.append(option);
                        $.each(response, function(id, name) {
                            selectElement.html(name)
                            // const option = $('<option>').val(id).text(name);
                            // selectElement.append(option);
                        });
                    },
                    error: function(xhr) {
                        // Handle any errors
                        console.log(xhr.responseText);
                    }
                });

            }
            function getCityList(){
                const stateId = $('#state').val(); // Replace with the desired country ID
                $.ajax({
                    url: "{{ url('get-city') }}" +"/"+ stateId,
                    type: 'GET',
                    success: function(response) {
                        // Handle the response containing the state list
                        console.log(response);
                        // Handle the response containing the state list
                        const selectElement = $('#city');

                        // Clear previous options
                        selectElement.empty();

                        // Append new options
                        const option = $('<option>').val('').text('Select City');
                        selectElement.append(option);
                        $.each(response, function(id, name) {
                            selectElement.html(name)
                            // const option = $('<option>').val(id).text(name);
                            // selectElement.append(option);
                        });
                    },
                    error: function(xhr) {
                        // Handle any errors
                        console.log(xhr.responseText);
                    }
                });
            }




        // form validation //
        $(document).ready(function ($) {

            $("#createClient").validate({
                rules: {

                    email: {
                        required: true,
                        email: true,
                    },

                    percent: {
                        required: true,
                        number: true,
                        min: 0,
                        max: 100
                    },
                    company_name: 'required',
                    company_website: 'required',
                    type: 'required',
                    image: 'required',
                    // aggrement: 'required',
                    about_company: 'required',
                    countries: 'required',
                    states: 'required',
                    city: 'required'
                },
                messages: {

                    email: {
                        required: "*Please enter your Email",
                        email: "*Please enter valid Email",
                    },

                    percent: {
                        required: "*Please enter Company Percentage",
                        number: "*Please enter Company Percentage",
                        min: "*Please enter a value less than or equal to 100",
                        max:"*Please enter a value less than or equal to 100"
                    },
                    company_name: '*Please enter company name',
                    company_website: '*Please mention company website',
                    type: '*Please select company type',
                    image: '*Please insert company image',
                    // aggrement: '*Please insert agreement image',
                    about_company: '*Please enter company about',
                    countries: "* select country",
                    states: "* select state",
                    city: "* select city"
                },
                errorPlacement: function (error, element) {

                    error.insertAfter(element);

                },
                submitHandler: function (form) {
                    form.submit();
                }

            });
        });


        let aggrement=document.querySelector('#aggrement');
        let previewContainer=document.querySelector('#aggrementPreview');
        aggrement.addEventListener('change',()=>{
            var file = aggrement.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const preview = document.createElement('iframe');
                        preview.src = e.target.result;
                        preview.width = '550px';
                        preview.height = '550px';
                        previewContainer.innerHTML = '';
                        previewContainer.appendChild(preview);
                    }
                    reader.readAsDataURL(file);
                }
        })

        // ---- cropper modal fix: prevent duplicate #modal_crop + stacking-context trap ----
        var $allCropModals = $('#modal_crop');
        if ($allCropModals.length > 1) {
            $allCropModals.slice(1).remove();
        }
        $('#modal_crop').appendTo('body');
        $(document).on('shown.bs.modal', '#modal_crop', function() {
            $('.modal-backdrop').slice(0, -1).remove();
        });
    </script>

@endsection