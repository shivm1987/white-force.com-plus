{{--  <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>White Force Plus | Login</title>
    <link rel="stylesheet" href="{{ url('v2login/style.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        .input-container {
            position: relative;
            width: 88%;
            margin: 50px auto;
        }

        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 12px 40px 12px 20px;
            background: transparent;
            border: 2px solid #4e4e4e;
            border-radius: 40px;
            font-size: 1.2em;
            color: #000000;
            outline: none;
        }

        .toggle-eye {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 1.2em;
            color: #555;
        }
    </style>
</head>

<body>
    @php
        // $user = \Illuminate\Support\Facades\DB::table('users')->find(29);
        $members = \Illuminate\Support\Facades\DB::table('users')
            ->whereIn('software_category', ['onrole', 'offrole'])
            ->where('name', 'not like', '%dummy%')
            ->where('name', 'not like', '%trainee%')
            ->where('name', 'not like', '%head%')
            ->where('name', 'not like', '%admin%')
            ->where('is_dummy', 0)
            ->inRandomOrder()
            ->paginate(16);
        // $members = \Illuminate\Support\Facades\DB::table('members')->inRandomOrder()->paginate(15);
    @endphp
    <div class="main">
        <div class="img-cards">

            @foreach ($members as $key => $member)
                <div class="card card-{{ ++$key }}">
                    <div class="profile">
                        <img class="profile-photo" src="https://white-force.com/plus/{{ $member->profile_image }}"
                            alt="" />
                    </div>
                    <div class="details">
                        <h4 class="name">{{ $member->name }}</h4>
                        <p class="designation">{{ getRoleDisplay($member->role) }}</p>
                    </div>
                </div>
            @endforeach

       
            <!-- <div class="card card-1">
          <div class="profile">
            <img
              class="profile-photo"
              src="https://white-force.com/plus/src/public/member_images/OwO5ZoP36R0oKrSAx7bN.png"
              alt=""
            />
          </div>
          <div class="details">
            <h4 class="name">Lorem Ipsum</h4>
            <p class="designation">He is something</p>
          </div>
        </div>

        <div class="card card-16">
          <div class="profile">
            <img
              class="profile-photo"
              src="profile-circle-2.256x255.png"
              alt=""
            />
          </div>
          <div class="details">
            <h4 class="name">Lorem Ipsum</h4>
            <p class="designation">He is something</p>
          </div>
        </div> -->
        </div>

        <div class="img-cards img-cards-row2">

            @foreach ($members as $key => $member)
                <div class="card card-{{ ++$key }} cardR">
                    <div class="profile">
                        <img class="profile-photo" src="https://white-force.com/plus/{{ $member->profile_image }}"
                            alt="" />
                    </div>
                    <div class="details">
                        <h4 class="name">{{ $member->name }}</h4>
                        <p class="designation">{{ getRoleDisplay($member->role) }}</p>
                    </div>
                </div>
            @endforeach
        
            <!-- <div class="card card-1 cardR">
          <div class="profile">
            <img
              class="profile-photo"
              src="https://white-force.com/plus/src/public/member_images/nySOEYoRYNC2cvjw6Snv.png"
              alt=""
            />
          </div>
          <div class="details">
            <h4 class="name">Lorem Ipsum</h4>
            <p class="designation">He is something</p>
          </div>
        </div>

        <div class="card card-16 cardR">
          <div class="profile">
            <img
              class="profile-photo"
              src="profile-circle-2.256x255.png"
              alt=""
            />
          </div>
          <div class="details">
            <h4 class="name">Lorem Ipsum</h4>
            <p class="designation">He is something</p>
          </div>
        </div> -->
        </div>
    </div>

    <div class="ring-main">
        <div class="ring">
            <i style="--clr: yellow"></i>
            <i style="--clr: red"></i>
            <i style="--clr: yellow"></i>

            <form method="POST" action="{{ route('login') }}" class="login">
                @csrf
                <!-- <h2>Welcome Back!</h2> -->
                <div class="logo">
                    <img src="{{ url('v2login') }}/logo/whiteforcelogo_portrait_color.png" style="width: 7rem"
                        alt="" />
                    <img class="plus-logo" src="{{ url('v2login') }}/logo/plusLogo.png"
                        style="position: absolute; width: 5rem; top: 45px" />
                </div>
                <div class="inputBx">
                    <span
                        style="
                color: #7c7d80;
                font-size: 0.875rem;
                margin: 1rem;
                font-weight: 600;
              ">Your
                        Email</span>
                    <input type="text" placeholder="eg. user@white-force.in" name="email" id="email"
                        value="{{ old('email') }}" />
                </div>
                <div class="inputBx">
                  <span style="color: #7c7d80;font-size: 0.875rem;margin: 1rem;font-weight: 600;">Your Password </span>
                  <input type="password" placeholder="eg. password" id="password" name="password" />
                </div>
                <!-- <div class="inputBx">
                    <span style="color: #7c7d80;font-size: 0.875rem;margin: 1rem;font-weight: 600;">Your Password </span>
                    <input type="password" id="password" placeholder="eg. password" />
                    <i class="fas fa-eye toggle-eye" id="eyeIcon" onclick="togglePassword()"></i>
                </div> -->
                <div class="inputBx">
                    <input type="submit" value="Sign in" />
                </div>
                <!-- <div class="links">
            <a href="#">Forget Password</a>
            <a href="#">Signup</a>
          </div> -->

                <!-- leaders -->

            </form>
        </div>
    </div>

    <div class="semi-circle"></div>

    <!-- <div class="putlogo">
      <img src="logo/whiteforcelogo_portrait_color.png" alt="" />
    </div> -->
</body>

</html>  --}}
{{--  <script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>  --}}

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Page</title>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="{{url('/assets/login')}}/enquiry.css">
        <link
            href="https://fonts.googleapis.com/css2?family=Anton&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Philosopher:ital,wght@0,400;0,700;1,400;1,700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
            rel="stylesheet">
            <link rel="stylesheet"
                href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
                integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
                crossorigin="anonymous" referrerpolicy="no-referrer" />
        <style>
            .step {
                display: none;
                width: 100%;
            }

            .step.active {
                display: block;
            }

            .forgotTags {
                cursor: pointer;
                font-size: 14px;
            }
            .inputWithIcon i {
            position: absolute;
            top: 32%;
            transform: translateY(-50%);
            color: #999;
            z-index: 9999;
            }
        </style>

    </head>
    <body>
        <header class="newHeaderAdd">
            <div class="addHeader">
                <div class="LogoOfWF">
                    <a href="">
                        <div class="WFimgAdd rotateBox">
                            <img src="{{url('/assets/login')}}/images/WF-logo.png" alt="">
                        </div>
                    </a>
                </div>
                <div class="BackToButton">
                    <a href="https://www.white-force.com">
                        <button>Back <i
                                class="fa-solid fa-share fa-flip-horizontal"></i></button>
                    </a>
                </div>
            </div>
        </header>
        <section class="enquiryForm">

            <div class="happyVideo">
                <video autoplay muted loop playsinline>
                    <source src="{{url('/assets/login')}}/images/loginVideo.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>



            <div class="formEnquiry">

                <div class="FormContainer">
                    <div class="imagePutGirl">
                        <img src="{{url('/assets/login')}}/images/loginPhoto.png" alt="">
                    </div>
                    <div class="headingForm">
                        <h1>Welcome Back!</h1>

                    </div>
                    {{--  <form class="formTags" id="authForm">

                        <!-- LOGIN STEP -->
                        <div class="step step-login active">
                            <div class="anotherFormFill">


                                <div class="companyName inputWithIcon">
                                    <i class="fa-solid fa-user"></i>
                                    <input type="text" id="loginUser"
                                        placeholder="Enter Your UserID">
                                </div>

                                <div class="companyName inputWithIcon">
                                    <i class="fa-solid fa-lock"></i>
                                    <input type="password" id="loginPass"
                                        placeholder="Enter Your Password">
                                    <i class="fa-solid fa-eye toggleEye"
                                        data-target="loginPass"></i>
                                </div>


                                <a href="javascript:void(0)" class="forgotTags"
                                    id="openForgot">
                                    Forgot Password?
                                </a>

                                <div class="submitButton">
                                    <button type="submit">Login</button>
                                </div>

                            </div>
                        </div>

                        <!-- STEP 1: EMAIL -->
                        <div class="step step-email">
                            <div class="companyName inputWithIcon">
                                <i class="fa-solid fa-envelope"></i>
                                <input type="email" id="fpEmail"
                                    placeholder="Enter your Email ID">
                            </div>


                            <div class="submitButton">
                                <button type="button" id="sendOtp">Next</button>
                            </div>
                        </div>

                        <!-- STEP 2: OTP -->
                        <div class="step step-otp">
                            <div class="companyName inputWithIcon">
                                <i class="fa-solid fa-key"></i>
                                <input type="text" id="otp"
                                    placeholder="Enter OTP">
                            </div>

                            <div class="submitButton">
                                <button type="button"
                                    id="verifyOtp">Next</button>
                            </div>
                        </div>

                        <!-- STEP 3: NEW PASSWORD -->
                        <div class="step step-reset">
                            <div class="companyName inputWithIcon">
                                <i class="fa-solid fa-lock"></i>
                                <input type="password" id="newPass"
                                    placeholder="New Password">
                                <i class="fa-solid fa-eye toggleEye"
                                    data-target="newPass"></i>
                            </div>

                            <div class="companyName inputWithIcon">
                                <i class="fa-solid fa-lock"></i>
                                <input type="password" id="confirmPass"
                                    placeholder="Confirm Password">
                                <i class="fa-solid fa-eye toggleEye"
                                    data-target="confirmPass"></i>
                            </div>

                            <div class="submitButton">
                                <button type="button"
                                    id="resetPass">Submit</button>
                            </div>
                        </div>

                    </form>  --}}
                    <form class="formTags" method="POST" action="{{ route('login') }}">
                        @csrf
                        <!-- LOGIN STEP -->
                        <div class="step step-login active">
                            <div class="anotherFormFill">
                    
                    
                                <div class="companyName inputWithIcon">
                                    <i class="fa-solid fa-user"></i>
                                    <input type="text" id="loginUser" name="email"
                                        placeholder="Enter Your UserID">
                                </div>
                    
                                <div class="companyName inputWithIcon">
                                    <i class="fa-solid fa-lock"></i>
                                    <input type="password" id="loginPass" name="password"
                                        placeholder="Enter Your Password">
                                    <i class="fa-solid fa-eye toggleEye"
                                        data-target="loginPass"></i>
                                </div>
                    
                                <a href="javascript:void(0)" class="forgotTags" >
                                    Forgot Password?
                                </a>
                    
                                <div class="submitButton">
                                    <button type="submit">Login</button>
                                </div>
                    
                            </div>
                        </div>
                    
                        <!-- STEP 1: EMAIL -->
                        <div class="step step-email">
                            <div class="companyName inputWithIcon">
                                <i class="fa-solid fa-envelope"></i>
                                <input type="email" id="fpEmail" placeholder="Enter your Email ID">
                            </div>
                    
                    
                            <div class="submitButton">
                                <button type="button" id="sendOtp">Next</button>
                            </div>
                        </div>
                    
                        <!-- STEP 2: OTP -->
                        <div class="step step-otp">
                            <div class="companyName inputWithIcon">
                                <i class="fa-solid fa-key"></i>
                                <input type="text" id="otp" placeholder="Enter OTP">
                            </div>
                    
                            <div class="submitButton">
                                <button type="button" id="verifyOtp">Next</button>
                            </div>
                        </div>
                    
                        <!-- STEP 3: NEW PASSWORD -->
                        <div class="step step-reset">
                            <div class="companyName inputWithIcon">
                                <i class="fa-solid fa-lock"></i>
                                <input type="password" id="newPass" placeholder="New Password">
                                <i class="fa-solid fa-eye toggleEye" data-target="newPass"></i>
                            </div>
                    
                            <div class="companyName inputWithIcon">
                                <i class="fa-solid fa-lock"></i>
                                <input type="password" id="confirmPass"
                                    placeholder="Confirm Password">
                                <i class="fa-solid fa-eye toggleEye" data-target="confirmPass"></i>
                            </div>
                    
                            <div class="submitButton">
                                <button type="submit" id="resetPass">Submit</button>
                            </div>
                        </div>
                    
                    </form>

                </div>
                <p class="copyRights">© 2026 Happy Hire. All rights reserved.
                </p>
            </div>
        </section>
        {{--  <script>
            document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector(".formTags");
  const email = document.querySelector('#loginUser');
  const password = document.querySelector('#loginPass');


  email.addEventListener("input", () => {
    const pattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;
    email.classList.toggle("error", !pattern.test(email.value));
  });

 
  password.addEventListener("input", () => {
    const passwordPattern = /^(?=.*\d).{6,}$/;
    password.classList.toggle("error", !passwordPattern.test(password.value));
  });

  
  form.addEventListener("submit", function (e) {
    e.preventDefault();
    let isValid = true;

    email.classList.remove("error");
    password.classList.remove("error");

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;
    const passwordPattern = /^(?=.*\d).{6,}$/;

    if (!emailPattern.test(email.value)) {
      email.classList.add("error");
      isValid = false;
    }

    if (!passwordPattern.test(password.value)) {
      password.classList.add("error");
      isValid = false;
    }

    if (isValid) {
      console.log("Form is valid ✅");
    }
  });
});
        </script>  --}}


        <script>
            const steps = {
      login: document.querySelector(".step-login"),
      email: document.querySelector(".step-email"),
      otp: document.querySelector(".step-otp"),
      reset: document.querySelector(".step-reset"),
    };

    function show(step) {
      Object.values(steps).forEach(s => s.classList.remove("active"));
      steps[step].classList.add("active");
    }

    document.getElementById("openForgot").onclick = () => {
      show("email");
    };

    document.getElementById("sendOtp").onclick = () => {
      const email = fpEmail.value.trim();
      if (!email.includes("@")) {
        alert("Enter valid email");
        return;
      }
      alert("OTP sent to email (demo OTP: 123456)");
      show("otp");
    };

    document.getElementById("verifyOtp").onclick = () => {
      if (otp.value !== "123456") {
        alert("Invalid OTP");
        return;
      }
      show("reset");
    };

    document.getElementById("resetPass").onclick = () => {
      if (newPass.value.length < 6) {
        alert("Password must be at least 6 characters");
        return;
      }
      if (newPass.value !== confirmPass.value) {
        alert("Passwords do not match");
        return;
      }
      alert("Password reset successful");
      show("login");
    };
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".toggleEye").forEach(eye => {
    eye.addEventListener("click", () => {
      const input = document.getElementById(eye.dataset.target);

      if (!input) return;

      if (input.type === "password") {
        input.type = "text";
        eye.classList.replace("fa-eye", "fa-eye-slash");
      } else {
        input.type = "password";
        eye.classList.replace("fa-eye-slash", "fa-eye");
      }
    });
  });
});
        </script>







      
    </body>

</html>