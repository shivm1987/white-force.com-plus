@extends('partner_master.master')
@section('title', 'Create User')
@section('content')

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap">

    <style>
        /* ============================================================
           CREATE USER  —  op- design system (light + dark)
        ============================================================ */
        :root {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-danger: #FF4C61;
            --cu-card: #ffffff;
            --cu-card-2: #f6f7fd;
            --cu-head: #ffffff;
            --cu-text: #2b2e3f;
            --cu-body: #6a7180;
            --cu-border: #ecedf6;
            --cu-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
        }
        html[data-theme="dark"] {
            --cu-card: #151A24;
            --cu-card-2: #1b2230;
            --cu-head: #e8edf7;
            --cu-text: #e8edf7;
            --cu-body: #9aa6bb;
            --cu-border: #262c3c;
        }

        .cu-wrap { padding: 28px clamp(16px, 5vw, 70px) 40px; color: var(--cu-body); min-height: 100vh; }
        .cu-wrap h1, .cu-wrap h2, .cu-wrap h3, .cu-wrap h4, .cu-wrap h5, .cu-wrap h6, .cu-wrap strong, .cu-wrap b {
            color: var(--cu-head); font-weight: 600; letter-spacing: -.2px; font-family: "Space Grotesk", sans-serif;
        }
        .cu-wrap, .cu-wrap p, .cu-wrap span, .cu-wrap label, .cu-wrap small, .cu-wrap a, .cu-wrap button,
        .cu-wrap input, .cu-wrap select, .cu-wrap td, .cu-wrap th { font-family: "Poppins", sans-serif; }

        @keyframes cuFade { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .cu-anim { opacity: 0; animation: cuFade .5s cubic-bezier(.2,.7,.3,1) forwards; }
        @keyframes cuDotFloat { 0%, 100% { transform: translateY(0); opacity: .5; } 50% { transform: translateY(-8px); opacity: 1; } }

        .cu-form-shell { max-width: 100%; margin: 0 auto; }

        /* ---------- hero ---------- */
        .cu-hero {
            position: relative; overflow: hidden; border-radius: 20px; padding: 26px 32px; margin-bottom: 20px;
            display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap;
            background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .6);
        }
        .cu-hero::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .55; mix-blend-mode: overlay;
        }
        .cu-hero-dot { position: absolute; width: 12px; height: 12px; border-radius: 50%; background: #fff; z-index: 2; animation: cuDotFloat 3s ease-in-out infinite; }
        .cu-hero-inner { position: relative; z-index: 2; display: flex; align-items: center; gap: 16px; }
        .cu-hero-ic {
            width: 50px; height: 50px; border-radius: 14px; flex-shrink: 0; background: rgba(255,255,255,.18);
            border: 1.5px solid rgba(255,255,255,.35); display: flex; align-items: center; justify-content: center; font-size: 20px; color: #fff;
        }
        .cu-hero h4 { color: #fff; margin: 0; font-size: 20px; }
        .cu-hero p { color: rgba(255,255,255,.88); margin: 3px 0 0; font-size: 12.5px; }
        .cu-hero-back {
            position: relative; z-index: 2; display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 10px;
            background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.32); color: #fff; text-decoration: none; font-size: 12.5px; font-weight: 600; transition: .2s;
        }
        .cu-hero-back:hover { background: rgba(255,255,255,.26); color: #fff; }

        /* ---------- form card ---------- */
        .cu-card { background: var(--cu-card); border-radius: 18px; border: 1px solid var(--cu-border); box-shadow: var(--cu-shadow); padding: 30px clamp(20px, 4vw, 40px); }

        .cu-field { margin-bottom: 20px; }
        .cu-field label { display: block; font-size: 12.5px; font-weight: 500; color: var(--cu-head); margin-bottom: 8px; }
        .cu-field label .req { color: var(--op-danger); margin-left: 2px; }
        .cu-field input,
        .cu-field select {
            width: 100%; border: 1px solid var(--cu-border) !important; border-radius: 11px !important; padding: 11px 15px !important;
            font-size: 13.5px !important; color: var(--cu-text) !important; background: var(--cu-card-2) !important;
            outline: none; transition: border-color .2s, box-shadow .2s; height: auto;
        }
        .cu-field input:focus, .cu-field select:focus { border-color: var(--op-primary) !important; box-shadow: 0 0 0 3px rgba(63,62,237,.12); }
        .cu-field select {
            appearance: none; cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236a7180' d='M6 8L1 3h10z'/%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important; background-position: right 14px center !important; padding-right: 34px !important;
        }
        .cu-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        @media (max-width: 620px) { .cu-field-row { grid-template-columns: 1fr; } }

        .cu-field label.error, .cu-field span.error {
            display: block; color: var(--op-danger); font-size: 11.5px; font-weight: 600; margin-top: 6px;
        }
        .cu-field input.error, .cu-field select.error { border-color: var(--op-danger) !important; }

        .cu-section-lbl {
            font-size: 11px; font-weight: 600; color: var(--op-primary); text-transform: uppercase; letter-spacing: .5px;
            margin: 28px 0 14px; display: flex; align-items: center; gap: 8px;
        }
        .cu-section-lbl:first-child { margin-top: 0; }
        .cu-section-lbl::after { content: ""; flex: 1; height: 1px; background: var(--cu-border); }

        .cu-submit-btn {
            width: 100%; border: none; border-radius: 12px; padding: 13px; font-size: 14px; font-weight: 500; cursor: pointer;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2)); color: #fff;
            box-shadow: 0 14px 26px -12px rgba(63,62,237,.75), inset 0 1px 0 rgba(255,255,255,.3);
            transition: transform .2s, filter .2s; margin-top: 8px;
        }
        .cu-submit-btn:hover { color: #fff; transform: translateY(-2px); filter: brightness(1.05); }

        /* upload/cropper area wrapper */
        .cu-upload-wrap { border: 1.5px dashed var(--cu-border); border-radius: 13px; padding: 16px; background: var(--cu-card-2); }
        .modal-backdrop {
    display: none;
}
    </style>

    <div class="content-body cu-wrap">
        <div class="cu-form-shell">

            {{-- ============ HERO ============ --}}
            <div class="cu-hero cu-anim" style="animation-delay:.02s">
                <div class="cu-hero-dot" style="top:20%; left:6%; animation-delay:.2s"></div>
                <div class="cu-hero-dot" style="width:8px; height:8px; bottom:22%; right:14%; animation-delay:.7s"></div>
                <div class="cu-hero-inner">
                    <div class="cu-hero-ic"><i class="fa-solid fa-user-plus"></i></div>
                    <div>
                        <h4>Create User</h4>
                        <p>Add a new team member and place them in the reporting hierarchy.</p>
                    </div>
                </div>

                <button onclick="history.back()" class="cu-hero-back"  onclick="history.back()">
                <i class="fa fa-angle-double-left"></i>
                Back
                </button>
            </div>

            {{-- ============ FORM CARD ============ --}}
            <div class="cu-card cu-anim" style="animation-delay:.08s">
                <form id="userForm" action="{{ route('user.store') }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="cu-section-lbl">Account Details</div>

                    <div class="cu-field">
                        <label>Full Name <span class="req">*</span></label>
                        <input type="text" name="name" placeholder="Enter Full Name">
                        @error('name')
                            <span style="color:var(--op-danger); font-size:11.5px; font-weight:600; display:block; margin-top:6px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="cu-field-row">
                        <div class="cu-field">
                            <label>Username / Email <span class="req">*</span></label>
                            <input type="email" name="email" placeholder="Username / Email">
                            @error('email')
                                <span style="color:var(--op-danger); font-size:11.5px; font-weight:600; display:block; margin-top:6px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="cu-field">
                            <label>Create Password <span class="req">*</span></label>
                            <input type="password" name="password" placeholder="Password">
                            @error('password')
                                <span style="color:var(--op-danger); font-size:11.5px; font-weight:600; display:block; margin-top:6px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="cu-field-row">
                        <div class="cu-field">
                            <label>Contact <span class="req">*</span></label>
                            <input type="tel" name="contact" placeholder="Contact number" required>
                        </div>
                        <div class="cu-field">
                            <label>Designation</label>
                            <input type="text" name="designation" placeholder="Designation">
                            @error('designation')
                                <span style="color:var(--op-danger); font-size:11.5px; font-weight:600; display:block; margin-top:6px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="cu-section-lbl">Access &amp; Hierarchy</div>

                    <div class="cu-field-row">
                        <div class="cu-field">
                            <label>Software Category <span class="req">*</span></label>
                            <select name="software_category" id="software_category">
                                <option value="">Select Category</option>
                                @foreach (CATEGORIES() as $category)
                                    <option value="{{ $category }}" {{ Auth::user()->software_category == $category ? 'selected' : '' }}>
                                        {{ ucwords($category) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('software_category')
                                <span style="color:var(--op-danger); font-size:11.5px; font-weight:600; display:block; margin-top:6px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="cu-field">
                            <label>Role <span class="req">*</span></label>
                            <select name="role" onchange="getParent(this);" id="role">
                                <option value="">Select Role</option>
                                <option value="business_head">Business Head</option>
                                <option value="general_manager">General Manager</option>
                                <option value="senior_manager">Senior Manager</option>
                                <option value="manager">Manager</option>
                                <option value="assistant_manager">Assistant Manager</option>
                                <option value="talent_acquisition">Talent Acquisition (Recruiter)</option>
                            </select>
                            @error('role')
                                <span style="color:var(--op-danger); font-size:11.5px; font-weight:600; display:block; margin-top:6px;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="cu-field-row">
                        <div class="cu-field">
                            <label>Parent <span class="req">*</span></label>
                            <select name="parent_id" id="parent">
                                <option value="">Select Parent</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ ucwords($user->name) }}</option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <span style="color:var(--op-danger); font-size:11.5px; font-weight:600; display:block; margin-top:6px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="cu-field">
                            <label>Is Dummy <span class="req">*</span></label>
                            <select name="is_dummy" id="is_dummy">
                                <option value="">Select Type</option>
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>
                    </div>

                    <div class="cu-section-lbl">Profile Photo</div>

                    <div class="cu-field">
                        <div class="cu-upload-wrap">
                            @include('cropper.cropper')
                        </div>
                    </div>

                    <button type="submit" class="cu-submit-btn"><i class="fa fa-user-plus me-1"></i> Create User</button>
                </form>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.slim.min.js"></script>
    <script src="{{ url('assets') }}/vendor/jquery-validation/jquery.validate.min.js"></script>
    <script>
        // form validation //

        $(document).ready(function($) {

            $("#userForm").validate({
                rules: {
                    name: 'required',
                    password: 'required',
                    software_category: 'required',
                    role: 'required',
                    profile_image: 'required',
                    email: {
                        required: true,
                        email: true,
                    },
                    parent_id: 'required',
                    contact: 'required',
                    is_dummy: 'required',
                },
                messages: {

                    name: '*Please Enter Your Name',
                    password: '*Please Enter Your Password',
                    software_category: '*Please Select Software Category',
                    role: '*Please Select Role',
                    profile_image: '*Please Upload Profile Image',
                    email: {
                        required: '*Please enter email',
                        email: '*Please enter valid email',
                    },
                    parent_id: '*Please Select Parent',
                    contact: '*Please Select Contact',
                    is_dummy: '*Please Select Type',
                },
                errorPlacement: function(error, element) {

                    error.insertBefore(element);

                },
                submitHandler: function(form) {
                    form.submit();
                }

            });
        });


        function getParent(dis) {
            var role = $(dis).val();
            var software_category = $('#software_category').val();
            $.get("{{ url('get-parent-user') }}", {
                role: role,
                software_category: software_category
            }, function(response) {
                $('#parent').html(response);
            })
        }
    </script>
@endsection