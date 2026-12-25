@extends('partner_master.master')
@section('title', 'Work History')
@section('content')


    <style>
        .lead-page {
            padding: 70px 35px 30px;
            background: #f4f7fc;
            min-height: 100vh;
        }

        .lead-card {
            max-width: 1050px;
            margin: auto;
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 35px rgba(30, 50, 90, 0.07);
        }

        .lead-header {
            padding: 25px 30px;
            background: linear-gradient(120deg, #1746a2, #3978e8);
            color: #fff;
        }

        .lead-header h4 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
        }

        .lead-header p {
            margin: 6px 0 0;
            font-size: 13px;
            color: rgba(255, 255, 255, .85);
        }

        .lead-body {
            padding: 30px;
        }

        .lead-section-title {
            font-size: 15px;
            font-weight: 700;
            color: #263b5e;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #edf0f5;
        }

        .lead-form .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #34445f;
            margin-bottom: 8px;
        }

        .lead-form .form-control,
        .lead-form .form-select {
            min-height: 46px;
            border: 1px solid #dce3ed;
            border-radius: 8px;
            padding: 10px 13px;
            font-size: 13px;
            color: #293950;
            background-color: #fff;
            transition: .2s;
        }

        .lead-form .form-control:focus,
        .lead-form .form-select:focus {
            border-color: #3978e8;
            box-shadow: 0 0 0 3px rgba(57, 120, 232, .10);
        }

        .lead-form textarea.form-control {
            min-height: 105px;
            resize: vertical;
        }

        .lead-form .form-control::placeholder {
            color: #a3adbd;
        }

        .required-star {
            color: #e34b4b;
        }

        .lead-footer {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding: 20px 30px;
            background: #fafbfd;
            border-top: 1px solid #edf0f5;
        }

        .lead-submit {
            background: linear-gradient(120deg, #1746a2, #3978e8);
            border: none;
            border-radius: 8px;
            color: #fff;
            padding: 12px 27px;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .lead-submit:hover {
            background: #123b8c;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(23, 70, 162, .2);
        }

        @media(max-width: 767px) {
            .lead-page {
                padding: 15px 10px;
            }

            .lead-header,
            .lead-body {
                padding: 20px;
            }

            .lead-footer {
                padding: 15px 20px;
            }

            .lead-submit {
                width: 100%;
            }
        }
    </style>

    <div class="lead-page">
        <div class="lead-card">

            <!-- Header -->
            <div class="lead-header">
                <h4>
                    <i class="fas fa-user-plus me-2"></i>
                    Generate Lead
                </h4>
                <p>Add candidate information to generate a new lead.</p>
            </div>

            <!-- Success Message -->
            @if (session()->has('message'))
                <div class="alert alert-success alert-dismissible fade show m-3 mb-0" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Form -->
            <form id="generateLeadForm" class="lead-form" action="{{ route('generate.lead.store') }}" method="GET">

                <div class="lead-body">

                    <div class="lead-section-title">
                        <i class="fas fa-user-circle me-2"></i>
                        Candidate Information
                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label for="name" class="form-label">
                                Full Name <span class="required-star">*</span>
                            </label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Enter candidate name" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                Email Address <span class="required-star">*</span>
                            </label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Enter email address" required>
                        </div>

                        <div class="col-md-6">
                            <label for="mobile" class="form-label">
                                Mobile Number <span class="required-star">*</span>
                            </label>
                            <input type="tel" class="form-control" id="mobile" name="mobile"
                                placeholder="Enter mobile number" required>
                        </div>

                        <div class="col-md-6">
                            <label for="experience" class="form-label">
                                Total Experience <span class="required-star">*</span>
                            </label>
                            <select class="form-select" id="experience" name="experience" required>
                                <option value="">Select Experience</option>
                                <option value="0-1">0-1 Years</option>
                                <option value="1-3">1-3 Years</option>
                                <option value="3-5">3-5 Years</option>
                                <option value="5+">5+ Years</option>
                            </select>
                        </div>

                    </div>

                    <div class="lead-section-title mt-5">
                        <i class="fas fa-briefcase me-2"></i>
                        Professional Information
                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label for="current_company" class="form-label">
                                Current Company
                            </label>
                            <input type="text" class="form-control" id="current_company" name="current_company"
                                placeholder="Enter current company">
                        </div>

                        <div class="col-md-6">
                            <label for="current_title" class="form-label">
                                Current Designation
                            </label>
                            <input type="text" class="form-control" id="current_title" name="current_title"
                                placeholder="Enter current designation">
                        </div>

                        <div class="col-md-6">
                            <label for="current_salary" class="form-label">
                                Current Salary (Annual INR)
                            </label>
                            <input type="number" class="form-control" id="current_salary" name="current_salary"
                                placeholder="e.g. 500000" min="0">
                        </div>

                        <div class="col-md-6">
                            <label for="expected_salary" class="form-label">
                                Expected Salary (Annual INR)
                            </label>
                            <input type="number" class="form-control" id="expected_salary" name="expected_salary"
                                placeholder="e.g. 700000" min="0">
                        </div>

                        <div class="col-md-12">
                            <label for="skills" class="form-label">
                                Key Skills
                            </label>
                            <textarea class="form-control" id="skills" name="skills" rows="3"
                                placeholder="Enter candidate skills (e.g. PHP, Laravel, MySQL, JavaScript...)"></textarea>
                        </div>

                    </div>
                </div>

                <!-- Footer -->
                <div class="lead-footer">
                    <button type="reset" class="btn btn-light border px-4">
                        <i class="fas fa-redo me-1"></i> Reset
                    </button>

                    <button type="submit" class="btn lead-submit">
                        <i class="fas fa-plus-circle me-2"></i>
                        Generate Lead
                    </button>
                </div>

            </form>
        </div>
    </div>


@section('scripts')
@endsection
