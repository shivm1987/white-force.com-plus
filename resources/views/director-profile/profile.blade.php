<!DOCTYPE HTML>
<html lang="en-IN">

<head>
    <meta charset="UTF-8">
    <title>Board&amp;Leadership</title>
    <meta name="template" content="company-page-content">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="viewport" content="width=device-width">
    <link rel="stylesheet" href="{{ url('assets-director/css/style3.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ url('assets/css/style.css')}}">

</head>
<div class="py-md-6">
    <div class="content-wrapper">
        @include('front-end.master.header')

        <section class="section-frame br-fix overflow-hidden" id="home">
            <div class="wrapper image-wrapper bg-cover bg-image bg-overlay bg-overlay-500"
                data-image-src="{{ url('assets/img/team/hero-team.jpg') }}"
                style="background-image: url('{{ url('assets/img/team/hero-team.jpg') }}') ;">
                <div class="container pt-22 pt-lg-22 pb-22 pb-lg-22 text-center">
                    <div class="row">
                        <div class="col-md-9 col-lg-8 col-xl-7 col-xxl-6 mx-auto pt-6" data-cues="zoomIn"
                            data-group="page-title" data-interval="-200" data-delay="8000ms">
                            <h3 class="display-1 fs-30 text-white"class="display-1 fs-30 text-white mb-23 ml-2"
                                style="margin-left:30px; animation-name: zoomIn; animation-duration:8000ms;
                         animation-timing-function: ease; animation-delay: 200ms; animation-direction: normal;
                         animation-fill-mode: both;"
                                style="margin-left: 36px;">Team White-Force
                            </h3>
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
            <div id="container-665e3b7750" class="cmp-container ">
                <div class="aem-Grid aem-Grid--12 aem-Grid--default--12 ">
                    <section
                        class="responsive-container company-container-section aem-GridColumn aem-GridColumn--default--12 ">
                        <div id="container-95e3c2d697" class="cmp-container">
                            <div class="aem-Grid aem-Grid--12 aem-Grid--default--12">
                                <div class="generictab aem-GridColumn aem-GridColumn--default--12">
                                    <div class="container-fluid p-0 ">
                                        <div class="explore-products company-tab ">
                                            <div class="explore-tab-section  selectTabOnQuery">
                                                <div class="bike-tab-section  active ">
                                                    <div class="tab-wrapper  horizontalTabSelection ">
                                                        <ul class="nav nav-tabs">
                                                            <li class="nav-item">
                                                                <a data-tabid="board-of-directors.html"
                                                                    data-toggle="tab" aa-data-attr="track_cta"
                                                                    href="{{ url('director-page') }}" class="nav-link">Board
                                                                    Of Directors</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a href="{{ url('leadership-profile') }}" data-toggle="tab"
                                                                    aa-data-attr="track_cta"
                                                                    class="nav-link">Leadership Team</a>
                                                            </li>
                                                             <li class="nav-item">
                                                                <a href="{{ url('leadership-profile') }}" data-toggle="tab"
                                                                    aa-data-attr="track_cta"
                                                                    class="nav-link active">Profile</a>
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
                                                                                <div class="views-element-container block block-views block-views-blockchairman-block-1" id="block-views-block-chairman-block-1-2">
                                                                                    <div>
                                                                                        <div class="js-view-dom-id-35039e744a921f86401560b3bab4d120e23d83e27af28e3ace6970eb765fbdad">
                                                                                            <div class="board-content mt-xl-5 mt-lg-4 mt-md-4">
                                                                                                <div id="tab-1" class="tab-content current">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-5" style="margin-left: 40px;">
                                                                                                            <img src="{{ url('director_image/'.$director->image) }}" style="border-radius:10px; ">
                                                                                                        </div>
                                                                                                        <div class="col-sm-6">{!! $director->content !!}</div>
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
</html>





