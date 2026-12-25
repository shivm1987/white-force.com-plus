<link rel="stylesheet" href="{{ url('web_assets/css/onestyle.css') }}">
<link rel="stylesheet" href="{{ url('web_assets/css/web_style.css') }}">
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
    rel="stylesheet" />
<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    .head {
        color: #0000008C !important;
        font-size: 18px !important;
    }
</style>
<nav class="navbar navbar-expand-lg center-nav transparent position-absolute navbar-dark px-md-10 px-xxl-0"
    style="color: #0000008C !important; font-size:18px !important; padding-bottom: 10px !important;">
    <div class="container-fluid flex-lg-row flex-nowrap align-items-center">
        {{--  <div class="navbar-brand w-100" style="margin-left:5% !important;">  --}}
        <div class="navbar-brand w-100" style="margin-left:5% !important;">
            <a href="{{ url('/') }}">
                <img style="height:40px;" src="{{ url('images/white-force-logo.png') }}">
            </a>
        </div>
        <div class="navbar-collapse offcanvas offcanvas-nav offcanvas-start">
            <div class="offcanvas-header d-lg-none">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>
            <div class="offcanvas-body ms-lg-auto d-flex flex-column h-100">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link head " href="https://white-force.com">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link head" target="_blank" href="https://white-force.com/jobs">Jobs</a>
                    </li>
                    <!-- <li class="nav-item">
                            <a class="nav-link head"  target="_blank" href="https://white-force.com#aboutus">About</a>
                        </li> -->
                    <!-- <li class="nav-item">
                            <a class="nav-link head"  target="_blank" href="https://white-force.com/our-team">Leadership</a>
                        </li> -->

                    <!-- <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle head" href="https://white-force.com#services"
                                data-bs-toggle="dropdown" >Services</a>
                            <ul class="dropdown-menu">
                                <li class="nav-item head"><a class="dropdown-item"  target="_blank"  href ="https://white-force.com/fms">Facility
                                    Management</a>
                                </li>
                                <li class="nav-item head"><a class="dropdown-item"  target="_blank" href ="https://white-force.com#services">Other Services</a></li>
                            </ul>
                        </li> -->
                    <li class="nav-item">
                        <a class="nav-link head" target="_blank" href="https://white-force.com/fms">FMS</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link head" target="_blank" href="https://white-force.com/franchise">Franchise</a>
                    </li>

                    <li class="nav-item ">
                        <a class="nav-link head" target="_blank" href="https://white-force.com/investor">Investor
                            Corner</a>
                    </li>


                    <!-- <li class="nav-item ">
                            <a class="nav-link head" target="_blank" href="https://white-force.com#contact" >Contact</a>
                        </li> -->
                    <!-- <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle head" href="https://white-force.com#gallery" data-bs-toggle="dropdown">Gallery</a>
                            <ul class="dropdown-menu">
                                <li class="nav-item head"><a class="dropdown-item" target="_blank"  href ="https://white-force.com/life-at" >Life at whiteforce</a></li>
                                <li class="nav-item head"><a class="dropdown-item"  target="_blank" href ="https://white-force.com/see-all-member">Team WhiteForce</a></li>
                                <li class="nav-item head"><a class="dropdown-item"  target="_blank" href ="https://white-force.com/director-page" >Directors</a></li>
                            </ul>
                        </li> -->

                    <li class="nav-item ">
                        <a class="nav-link head" target="_blank" href="https://white-force.com/nsdc">NSDC</a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link head" target="_blank" href="https://white-force.com/news-room">News
                            Room</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link head" href="https://white-force.com/our-team"
                            data-bs-toggle="dropdown">Leadership</a>

                        <ul class="dropdown-menu">
                            <li class="nav-item head"><a class="dropdown-item" target="_blank"
                                    href="https://white-force.com/our-team#directorSection">Directors</a>
                            </li>
                            <li class="nav-item"><a class="dropdown-item head" target="_blank"
                                    href="https://white-force.com/our-team#leaderSection">Key
                                    Person</a>
                            </li>
                            <li class="nav-item"><a class="dropdown-item head" target="_blank"
                                    href="https://white-force.com/our-team#coreTeamSection">Core
                                    Team</a>
                            </li>
                            <li class="nav-item"><a class="dropdown-item head" target="_blank"
                                    href="https://white-force.com/our-team#itSection">IT
                                    Team</a>
                            </li>
                            <li class="nav-item"><a class="dropdown-item head" target="_blank"
                                    href="https://white-force.com/life-at">Life @White Force</a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <!-- /.navbar-nav -->
                <div class="offcanvas-footer d-lg-none">
                    <div>
                        <a href="mailto:support@white-force.com" class="link-inverse"><span
                                class="__cf_email__">support@white-force.com</span></a>
                        <a href="tel:(+1) 680-200-0000" class="link-inverse">(+1) 680-200-0000</a>
                        <br>
                        <nav class="mt-4 nav social social-white">
                            <a href="https://twitter.com/whiteforce2020"><i class="uil uil-twitter"></i></a>
                            <a href="https://www.facebook.com/thewhiteforce"><i class="uil uil-facebook-f"></i></a>
                            <a href="https://www.linkedin.com/company/whiteforce2020"><i
                                    class="uil uil-linkedin"></i></a>
                            <a href="https://instagram.com/whiteforcegroup"><i class="uil uil-instagram"></i></a>
                            <a href="https://youtube.com/channel/UCi-9nZe2Rh9o16LVZA38NKg"><i
                                    class="uil uil-youtube"></i></a>
                        </nav>
                        <!-- /.social -->
                    </div>
                </div>
                <!-- /.offcanvas-footer -->
            </div>
            <!-- /.offcanvas-body -->
        </div>
        <!-- /.navbar-collapse -->
        <div class="navbar-other w-100 d-flex ms-auto">
            <ul class="flex-row navbar-nav align-items-center ms-auto">

                <li class="nav-item"><a class="nav-link" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvas-search"></a></li>
                <li class="nav-item d-lg-none">
                    <button class="hamburger offcanvas-nav-btn"><span></span></button>
                </li>
            </ul>
            <!-- /.navbar-nav -->
        </div>
        <!-- /.navbar-other -->
    </div>
    <!-- /.container -->
</nav>
