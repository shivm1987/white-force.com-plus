@extends('master.master')
@section('title', 'Generate App Password')
@section('content')
    <div class="row justify-content-center h-100 align-items-center mt-5">
        <div class="col-md-6">
            <div class="authincation-content">
                <div class="row no-gutters">
                    <div class="col-xl-12">
                        <div class="auth-form" style="padding:25px;">
                            <div class="text-center mb-3">
                                <i class="fa fa-envelope" style="font-size:45px;"></i>
                            </div>
                            <h4 class="text-center mb-4">
                                Set up your Email account
                            </h4>
                            <form
                                action="{{ url('store-app-password') }}"
                            method="post" id="generateAppPassword">
                            @csrf
                            @method('POST')
                                <div class="form-group">
                                    <label class="mb-1"
                                        ><strong>Username</strong></label
                                    >
                                    <input
                                        type="text"
                                        class="form-control"
                                        placeholder="username"
                                        name="username"
                                        value="{{ $app_password->user_name ?? '' }}"
                                    />
                                </div>
                                <div class="form-group">
                                    <label class="mb-1"
                                        ><strong>Email</strong></label
                                    >
                                    <input
                                        type="email"
                                        class="form-control"
                                        placeholder="hello@example.com"
                                        name="email"
                                        value="{{ $app_password->email_address ?? '' }}"
                                    />
                                </div>
                                <div class="form-group">
                                    <label class="mb-1"
                                        ><strong>App Password</strong></label
                                    >
                                   
                                        <input
                                            type="password"
                                            class="form-control"
                                            name="password"
                                            id="password"
                                            value="{{ $app_password->app_password ?? '' }}" 
                                        /><input type="checkbox" class="form-check-input" id="togglePassword" class="mt-1" ><span class="mx-1 mt-2">&nbsp;Show password</span>

                                </div>
                                
                                <div class="form-group ">
                                    <label class="mb-1"
                                        ><strong>Account Type</strong></label
                                    >
                                    <div class="mb-3 mt-1">
                                        <label class="radio-inline me-3"><input type="radio" name="type" value="gmail" checked {{ $app_password && $app_password->account_type === 'gmail' ? 'checked' : '' }}> Gmail</label>
                                        <label class="radio-inline me-3"><input type="radio" name="type" value="zoho" {{ $app_password && $app_password->account_type === 'zoho' ? 'checked' : '' }}> Zoho</label>
                                       
                                    </div>
                                </div>
                                <div class="text-center mt-4 d-flex justify-content-between align-items-center">
                                    <button
                                        type="button"
                                        id="testConnectionBtn"
                                        class="btn btn-info me-2"
                                        style="flex: 1;"
                                    >
                                        <span id="testBtnText">Test Connection</span>
                                        <span id="testBtnSpinner" class="d-none"><i class="fa fa-spinner fa-spin"></i> Testing...</span>
                                    </button>
                                    <button
                                        type="submit"
                                        class="btn btn-primary"
                                        style="flex: 1;"
                                    >
                                        Save Data
                                    </button>
                                </div>
                            </form>
                            <div class="new-account mt-2">
                                <p>
                                   steps to create App Password ?
                                    <a data-toggle="modal" data-target="#exampleModal"
                                        class="text-primary"
                                        href="#"
                                        >Click Here</a
                                    >
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="exampleModalLabel" style="font-size: 15px;font-weight: 700;color: #fc8d5c;"><b>Steps To Create App Password</b></h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h5 class="heading" style="font-weight: 700;">Zoho-</h5></br>
                    <ul>
                        <p>1) Login to your zoho account.</p></br>
                        <p>2) In your mail dashbord from right corner click on <b class="stepFont">Settings</b>.</p></br>
                        <p>3) Now from left sidebar at the last you will found <b class="stepFont">Mail Accounts</b> option.</p></br>
                        <p>4) After clicking it you will find 5 option. Click on <b class="stepFont">IMAP</b>.</p></br>
                        <p>5) Scroll down little after that you will found one checkbox <b class="stepFont">IMAP Access</b>. </p></br>
                        <p>6) Select this checkbox and click on<b class="stepFont">Save</b>.</p></br>
                        <p>7) From top right corener click on <b class="stepFont">My Profile</b>.</p></br>
                        <p>8) Click on <b class="stepFont">My Account</b>.</p></br>
                        <p>9) From Left sidebar click on <b class="stepFont">Security</b> >> <b class="stepFont">App Passwords</b>.</p></br>
                        <p>10) Click on <b class="stepFont">Generate New Password</b>.</p></br>
                        <p>11) Enter any name of your choice (like "Sync attachment" etc).</p></br>
                        <p>12) Now you will find your App password. Just copy it and paste it in <b class="stepFont">App Password</b> feild in the form of software</p></br>
                        
                    </ul>
                    <h5 class="heading" style="font-weight: 700;">Google-</h5></br>
                    <ul>
                        <p>1) Login to your google account.</p></br>
                        <p>2) Go to <b class="stepFont">Manage your Google Account</b>.</p></br>
                        <p>3) Select <b  class="stepFont">Security</b>.</p></br>
                        <p>4) Under <b class="stepFont">How you sign in to Google, </b>click on <b class="stepFont">2-Step Verification. </b>Scroll down to the end, select <b class="stepFont">App Passwords</b>. You may need to <b class="stepFont">Sign In</b>. If you don’t have this option, it might be because:</br>
                        a. 2-Step Verification is not set up for your account.</br>
                        b. 2-Step Verification is only set up for security keys.</br>
                        c. Your account is through work, school, or other organization.</br>
                        d. You turned on Advanced Protection.</p></br>
                        <p>5) At the bottom, choose <b class="stepFont">Select app</b> and choose the app you using and then <b class="stepFont">Select device</b class="stepFont"> and choose the device you’re using and then <b class="stepFont">Generate</b>.</p></br>
                        <p>6) Copy <b class="stepFont">App Password</b> and paste it in <b class="stepFont">App Password</b> feild in the form of software</p></br>
                        <p>7) Tap Done.</p>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ url('assets') }}/vendor/jquery-validation/jquery.validate.min.js"></script>
    <script>
    $(document).ready(function ($) {

        $("#generateAppPassword").validate({
            rules: {
                email: {
                    required: true,
                    email:true,
                },
                username: {
                    required: true,
                },
                password:{
                    required: true,
                   
                },
               
            },
            messages: {
                email: {
                    required: "*Please enter your Email",
                    email: "*Please enter valid Email",
                },
                username: {
                    required: "*Please enter User name",
                },
                password:{
                    required: '*Please enter password',
                    
                },
              
               
                // aggrement: '*Please insert agreement image',
               
            },
            errorPlacement: function (error, element) {

                error.insertAfter(element);

            },
            submitHandler: function (form) {
                form.submit();
            }

        });

        $('#testConnectionBtn').on('click', function(e) {
            e.preventDefault();
            
            // Check form validity using jQuery-validation
            if (!$("#generateAppPassword").valid()) {
                return;
            }

            var btn = $(this);
            var text = $('#testBtnText');
            var spinner = $('#testBtnSpinner');

            // Disable button & show spinner
            btn.prop('disabled', true);
            text.addClass('d-none');
            spinner.removeClass('d-none');

            $.ajax({
                url: "{{ url('test-app-password') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    email: $('input[name="email"]').val(),
                    password: $('#password').val(),
                    type: $('input[name="type"]:checked').val()
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        successMsg(response.message);
                    } else {
                        errorMsg(response.message);
                    }
                },
                error: function(xhr) {
                    var errorText = 'An error occurred while testing connection.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorText = xhr.responseJSON.message;
                    }
                    errorMsg(errorText);
                },
                complete: function() {
                    // Restore button state
                    btn.prop('disabled', false);
                    text.removeClass('d-none');
                    spinner.addClass('d-none');
                }
            });
        });
    });
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('change', function(e) {
        // toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        // toggle the eye slash icon
    });
    </script>
@endsection
