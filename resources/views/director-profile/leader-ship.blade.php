<!DOCTYPE HTML>
<html lang="en-IN">

<head>
    <meta charset="UTF-8">
    <title>Board&amp;Leadership</title>
    <meta name="template" content="company-page-content">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="viewport" content="width=device-width">

    <link rel="stylesheet" href="{{ url('assets-director/css/style3.css') }}" type="text/css">
    <link rel="shortcut icon" href="https://white-force.com/mail_assets/whiteforcelogo.png">
    <link rel="stylesheet" href="{{ url('assets/css/plugins.css')}}">
    <link rel="stylesheet" href="{{ url('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{ url('assets/css/colors/purple.css')}}">
    <link rel="preload" href="assets/css/fonts/urbanist.css" as="style" onload="this.rel='stylesheet'">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://unpkg.com/@icon/unicons/unicons.css">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/assetsnew/dist/jquery.convform.css')}}">
    <link href="{{ url('assets/assetsnew/chatBot.css')}}" rel="stylesheet" type="text/css" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" media="all" href="{{ url('assets/css/director.css')}}">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<div class="py-md-6">
    <div class="content-wrapper">
        @include('front-end.master.header')

        <section class="section-frame br-fix overflow-hidden" id="home">
            <div class="wrapper image-wrapper bg-cover bg-image bg-overlay bg-overlay-500"
                data-image-src="assets/img/hero-img2.jpg" style="background-image: url('{{ url('assets/img/hero-img2.jpg') }}')">
                <div class="container pt-18 pt-lg-18 pb-17 pb-lg-19 text-center">
                    <div class="row">
                        <div class="col-md-9 col-lg-8 col-xl-7 col-xxl-6 mx-auto" data-cues="zoomIn"
                            data-group="page-title" data-interval="-200" data-delay="500">
                            <h3 class="display-1 fs-50 text-white mb-17 ml-2" style="margin-left: 36px;">Great
                                company needs great people that's why
                                we come in</h3>
                        </div>
                    </div>
                </div>
                <div class="overflow-hidden">
                    <div class="divider text-white mx-n2">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 60">
                            <path fill="currentColor" d="M0,0V60H1440V0A5771,5771,0,0,1,0,0Z" />
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <main class="responsive-container premia-hd-main aem-GridColumn aem-GridColumn--default--12">
            <div id="container-665e3b7750" class="cmp-container">
                <div class="aem-Grid aem-Grid--12 aem-Grid--default--12 ">
                    <section
                        class="responsive-container company-container-section aem-GridColumn aem-GridColumn--default--12">
                        <div id="container-95e3c2d697" class="cmp-container">
                            <div class="aem-Grid aem-Grid--12 aem-Grid--default--12 ">
                                <div class="generictab aem-GridColumn aem-GridColumn--default--12">
                                    <div class="container-fluid p-0">
                                        <div class="explore-products company-tab ">
                                            <div class="explore-tab-section  selectTabOnQuery">
                                                <div class="bike-tab-section  active">
                                                    <div class="tab-wrapper  horizontalTabSelection">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item">
                                                                <a data-tabid="board-of-directors.html"
                                                                    data-toggle="tab" aa-data-attr="track_cta"
                                                                    href="{{ url('director-page') }}" class="nav-link">Board
                                                                    Of Directors</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a data-tabid="leadership-team.html" data-toggle="tab"
                                                                    aa-data-attr="track_cta" href="#menu648704277"
                                                                    class="nav-link active">Leadership Team</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="my-border"></div>
                                                    <div class="bike-product-wrapper ">
                                                        <div class="tab-content">
                                                            <div id="menu648704276" class="tab-pane fade show active">
                                                                <div
                                                                    class="aem-Grid aem-Grid--12 aem-Grid--default--12 ">
                                                                    <div
                                                                        class="company-leadership-team aem-GridColumn--default--none aem-GridColumn aem-GridColumn--default--12 aem-GridColumn--offset--default--0">
                                                                        <div class="block--company-leadership-team">
                                                                            <div class="company-card-container">
                                                                                @foreach ($seniorManagers as $seniorManager)
                                                                                <a href="{{ url('director-profile', $seniorManager->id) }}">
                                                                                    <div class="leadership-card">
                                                                                        <div
                                                                                            class="social-icon-empty-content">
                                                                                        </div>
                                                                                        <div
                                                                                            class="leadership-image-container">
                                                                                            <img src="{{ url('director_image/' . $seniorManager->image) }}"
                                                                                                alt="Airchief">
                                                                                        </div>
                                                                                        <h6>{{ ucfirst($seniorManager->name) }}
                                                                                        </h6>
                                                                                        <div class="hr-container">
                                                                                            <div class="hr"></div>
                                                                                        </div>
                                                                                        <p>{{ $seniorManager->designation }}</p>
                                                                                    </div></a>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="tab-wrapper  horizontalTabSelection">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item mt-5">
                                                                <a class="nav-link active">Whiteforce Team</a>
                                                            </li>
                                                        </ul>
                                                    </div>

                                                    <div class="bike-product-wrapper ">
                                                        <div class="tab-content">
                                                            <div id="menu648704276" class="tab-pane fade show active">
                                                                <div
                                                                    class="aem-Grid aem-Grid--12 aem-Grid--default--12 ">
                                                                    <div
                                                                        class="company-leadership-team aem-GridColumn--default--none aem-GridColumn aem-GridColumn--default--12 aem-GridColumn--offset--default--0">
                                                                        <div class="block--company-leadership-team">
                                                                            <div class="company-card-container">
                                                                                @foreach ($whiteForceTeams as $whiteForceTeam)
                                                                                <a href="{{ url('director-profile', $whiteForceTeam->id) }}">
                                                                                    <div class="leadership-card">
                                                                                        <div
                                                                                            class="social-icon-empty-content">
                                                                                        </div>
                                                                                        <div
                                                                                            class="leadership-image-container">
                                                                                            <img src="{{ url('director_image/' . $whiteForceTeam->image) }}"
                                                                                                alt="Airchief">
                                                                                        </div>
                                                                                        <h6>{{ ucfirst($whiteForceTeam->name) }}
                                                                                        </h6>
                                                                                        <div class="hr-container">
                                                                                            <div class="hr"></div>
                                                                                        </div>
                                                                                        <p>{{ $whiteForceTeam->designation }}</p>
                                                                                    </div></a>
                                                                                @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
    @include('front-end.master.footer')
</div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function(){
            $('#logout-btn').click(function(e){
                e.preventDefault();
                $.ajax({
                    url: "{{ url('logout') }}",
                    method: 'POST',
                    data: {_token: "{{ csrf_token() }}"},
                    success: function(response){
                        console.log(response.message);
                        window.location.reload();
                    },
                    error: function(xhr, status, error){
                        console.error(error);
                    }
                });
            });
        });
    </script>
</html>
