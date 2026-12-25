<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>White Force Plus | Login</title>
    <link rel="stylesheet" href="{{ url('v2login/style.css') }}" />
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

            {{-- <div class="card card-16">
                <div class="profile">
                    <img class="profile-photo" src="https://white-force.com/plus/{{ $user->profile_image }}"
                        alt="" />
                </div>
                <div class="details">
                    <h4 class="name">{{ $user->name }}</h4>
                    <p class="designation">{{ ucwords('talent acquisition associate') }}</p>
                </div>
            </div> --}}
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
            {{-- <div class="card card-16 cardR">
                <div class="profile">
                    <img class="profile-photo" src="https://white-force.com/plus/{{ $user->profile_image }}"
                        alt="" />
                </div>
                <div class="details">
                    <h4 class="name">{{ $user->name }}</h4>
                    <p class="designation">{{ ucwords('talent acquisition associate') }}</p>
                </div>
            </div> --}}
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
                    <span
                        style="
                color: #7c7d80;
                font-size: 0.875rem;
                margin: 1rem;
                font-weight: 600;
              ">Your
                        Password </span>
                    <input type="password" placeholder="eg. password" id="password" name="password" />

                </div>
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

</html>
