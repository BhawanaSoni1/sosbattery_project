@extends('layouts.app')

@section('title', 'Auto Electrical Service - SOS Battery Xpert')
@section('body-class', 'page-template-default page page-id-327 page-child parent-pageid-11 wp-custom-logo kingcomposer kc-css-system')

@section('content')

<style type="text/css" id="kc-css-render">
    @media only screen and (min-width:1000px) and (max-width:5000px) {
        body.kc-css-system .kc-css-216591 {
            width: 50%;
        }

        body.kc-css-system .kc-css-820060 {
            width: 50%;
        }

        body.kc-css-system .kc-css-610885 {
            width: 20%;
        }

        body.kc-css-system .kc-css-406101 {
            width: 20%;
        }

        body.kc-css-system .kc-css-784334 {
            width: 20%;
        }

        body.kc-css-system .kc-css-103090 {
            width: 20%;
        }

        body.kc-css-system .kc-css-793731 {
            width: 20%;
        }

        body.kc-css-system .kc-css-711570 {
            width: 50%;
        }

        body.kc-css-system .kc-css-608779 {
            width: 50%;
        }

        body.kc-css-system .kc-css-636471 {
            width: 50%;
        }

        body.kc-css-system .kc-css-99936 {
            width: 50%;
        }

        body.kc-css-system .kc-css-290692 {
            width: 50%;
        }

        body.kc-css-system .kc-css-854294 {
            width: 50%;
        }
    }

    body.kc-css-system .kc-css-853528,
    body.kc-css-system .kc-css-853528 p {
        font-size: 18px;
    }

    body.kc-css-system .kc-css-702740 .kc_button {
        border-radius: 50px 50px 50px 50px;
    }

    body.kc-css-system .kc-css-546440 {
        text-align: center;
    }

    body.kc-css-system .kc-css-546440 img {
        border-radius: 50px 50px 50px 50px;
    }

    body.kc-css-system .kc-css-254335 {
        background: #b5b5b5;
    }

    body.kc-css-system .kc-css-468756.kc_title,
    body.kc-css-system .kc-css-468756 .kc_title,
    body.kc-css-system .kc-css-468756 .kc_title a.kc_title_link {
        text-align: center;
    }

    body.kc-css-system .kc-css-158622 {
        background: #b5b5b5;
    }

    body.kc-css-system .kc-css-167810 i {
        color: #000000;
        font-size: 60px;
    }

    body.kc-css-system .kc-css-167810 {
        text-align: center;
    }

    body.kc-css-system .kc-css-99300 i {
        color: #000000;
        font-size: 60px;
    }

    body.kc-css-system .kc-css-99300 {
        text-align: center;
    }

    body.kc-css-system .kc-css-916560 i {
        color: #000000;
        font-size: 60px;
    }

    body.kc-css-system .kc-css-916560 {
        text-align: center;
    }

    body.kc-css-system .kc-css-837870 i {
        color: #000000;
        font-size: 60px;
    }

    body.kc-css-system .kc-css-837870 {
        text-align: center;
    }

    body.kc-css-system .kc-css-388608 i {
        color: #000000;
        font-size: 60px;
    }

    body.kc-css-system .kc-css-388608 {
        text-align: center;
    }

    body.kc-css-system .kc-css-858887,
    body.kc-css-system .kc-css-858887 p {
        font-size: 18px;
    }

    body.kc-css-system .kc-css-719353 img {
        border-top-right-radius: 50px;
        border-bottom-left-radius: 50px;
    }

    body.kc-css-system .kc-css-920828.kc_title,
    body.kc-css-system .kc-css-920828 .kc_title,
    body.kc-css-system .kc-css-920828 .kc_title a.kc_title_link {
        text-align: center;
    }

    body.kc-css-system .kc-css-165164.kc_title,
    body.kc-css-system .kc-css-165164 .kc_title,
    body.kc-css-system .kc-css-165164 .kc_title a.kc_title_link {
        text-align: center;
    }

    body.kc-css-system .kc-css-269505 .content-desc {
        color: #000000;
    }

    body.kc-css-system .kc-css-269505 .content-icon i {
        color: #000000;
    }

    body.kc-css-system .kc-css-310619 .content-desc {
        color: #000000;
    }

    body.kc-css-system .kc-css-310619 .content-icon i {
        color: #000000;
    }

    body.kc-css-system .kc-css-947381 .content-desc {
        color: #000000;
    }

    body.kc-css-system .kc-css-947381 .content-icon i {
        color: #000000;
    }

    body.kc-css-system .kc-css-318375 .content-desc {
        color: #000000;
    }

    body.kc-css-system .kc-css-318375 .content-icon i {
        color: #000000;
    }

    body.kc-css-system .kc-css-165226 {
        text-align: center;
    }

    body.kc-css-system .kc-css-165226 img {
        border-top-right-radius: 50px;
        border-bottom-left-radius: 50px;
    }

    body.kc-css-system .kc-css-465871 .content-title {
        font-size: 30px;
        text-transform: capitalize;
    }

    body.kc-css-system .kc-css-465871 .content-position {
        font-size: 14px;
    }

    body.kc-css-system .kc-css-25413.kc_title,
    body.kc-css-system .kc-css-25413 .kc_title,
    body.kc-css-system .kc-css-25413 .kc_title a.kc_title_link {
        text-align: center;
    }

    body.kc-css-system .kc-css-233902,
    body.kc-css-system .kc-css-233902 p {
        font-size: 18px;
    }

    body.kc-css-system .kc-css-883740 .content-title {
        text-align: center;
    }

    body.kc-css-system .kc-css-883740 .content-position {
        text-align: center;
    }

    body.kc-css-system .kc-css-883740 .content-desc {
        text-align: center;
    }
</style>

    <section id="breadcrumb-section" class="breadcrumb-area breadcrumb-left breadcrumb-effect-active">
        <div class="av-container">
            <div class="av-columns-area">
                <div class="av-column-12">
                    <div class="breadcrumb-content">
                        <div class="breadcrumb-heading wow fadeInLeft">
                            <h2> Auto Electrical Service </h2>
                        </div>
                        <ol class="breadcrumb-list wow fadeInRight">
                            <li><a href="{{ route('home') }}">Home</a> &nbsp-&nbsp<a href="{{ route('services') }}">Services</a>&nbsp-&nbsp
                            <li class="active">Auto Electrical Service</li>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="content" class="gradiant-content">
        <section id="post-section" class="post-section av-py-default">
            <div class="av-container">
                <div class="av-columns-area">

                    <div id="av-primary-content" class="av-column-12 ">
                        <div class="kc_clfw"></div>
                        <section class="kc-elm kc-css-611275 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-216591 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-633033 kc-title-wrap ">

                                                <h3 class="kc_title">Auto Electrical Works for All Vehicles</h3>
                                            </div>
                                            <div class="kc-elm kc-css-453127" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-853528 kc_text_block">
                                                <p style="text-align: left;">SOS Battery Xpert specializes in auto
                                                    electrical works for all vehicles. Our expert technicians
                                                    provide comprehensive diagnostics, repairs, and maintenance
                                                    services for electrical systems, ensuring optimal performance
                                                    and reliability. Trust SOS Battery Xpert for all your vehicle
                                                    electrical needs.</p>
                                            </div>
                                            <div class="kc-elm kc-css-124428" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-702740">
                                                <a class="kc_button" href="{{ route('contact') }}" target="_self" title="Contact Us" onclick="">
                                                    <i class="fa-leaf"></i> Call Now </a>
                                            </div>
                                            <div class="kc-elm kc-css-283706" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-820060 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-546440 kc_shortcode kc_single_image">

                                                <img decoding="async" src="{{ asset('assets/images/AEW-1-500x300xc.jpg') }}" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-839076" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-254335 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-828966 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-403124" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-468756 kc-title-wrap ">

                                                <h3 class="kc_title">Our Expertise</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-158622 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-610885 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-100912" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-167810 kc-icon-wrapper">
                                                <i class="fa-volume-up"></i>
                                            </div>
                                            <div class="kc-elm kc-css-668665" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-826368 kc_text_block">
                                                <p style="text-align: center;">Enjoy superior audio system
                                                    installations and repairs for your vehicle&#8217;s entertainment
                                                    needs.</p>
                                            </div>
                                            <div class="kc-elm kc-css-542766" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-406101 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-291217" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-99300 kc-icon-wrapper">
                                                <i class="et-speedometer"></i>
                                            </div>
                                            <div class="kc-elm kc-css-645064" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-936644 kc_text_block">
                                                <p style="text-align: center;">Accurate diagnosis and repair of
                                                    speedometer and instrument cluster issues.</p>
                                            </div>
                                            <div class="kc-elm kc-css-433258" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-784334 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-416392" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-916560 kc-icon-wrapper">
                                                <i class="fa-location-arrow"></i>
                                            </div>
                                            <div class="kc-elm kc-css-672457" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-150176 kc_text_block">
                                                <p style="text-align: center;">Reliable GPS installation and
                                                    maintenance services for seamless navigation on the road.</p>
                                            </div>
                                            <div class="kc-elm kc-css-717755" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-103090 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-963849" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-837870 kc-icon-wrapper">
                                                <i class="et-video"></i>
                                            </div>
                                            <div class="kc-elm kc-css-686752" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-928452 kc_text_block">
                                                <p style="text-align: center;">Enhance your driving experience with
                                                    top-notch video system installations and repairs.</p>
                                            </div>
                                            <div class="kc-elm kc-css-569247" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-793731 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-261091" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-388608 kc-icon-wrapper">
                                                <i class="fa-camera"></i>
                                            </div>
                                            <div class="kc-elm kc-css-296223" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-982892 kc_text_block">
                                                <p style="text-align: center;">Expert installation and
                                                    troubleshooting of high-quality cameras for improved vehicle
                                                    safety.</p>
                                            </div>
                                            <div class="kc-elm kc-css-873884" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-295391 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-632837 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-672430" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-987961 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-711570 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-627500 kc-title-wrap ">

                                                <h3 class="kc_title">Reliable and Efficient Auto Electrical Works
                                                </h3>
                                            </div>
                                            <div class="kc-elm kc-css-481213" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-858887 kc_text_block">
                                                <p>Our experienced technicians specialize in diagnosing and
                                                    repairing electrical issues, ensuring optimal performance of
                                                    your vehicle&#8217;s electrical system. Whether it&#8217;s a
                                                    faulty battery, alternator, starter motor, or complex wiring
                                                    problems, we have the expertise to fix them all. We also provide
                                                    installation services for audio systems, GPS units, video
                                                    systems, and cameras to enhance your driving experience. With
                                                    our commitment to quality and customer satisfaction, you can
                                                    trust <b>SOS Battery Xpert</b> to deliver reliable and efficient auto
                                                    electrical solutions for your vehicle.</p>
                                            </div>
                                            <div class="kc-elm kc-css-389633" style="height: 10px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-608779 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-719353 kc_shortcode kc_single_image">

                                                <img decoding="async" src="https://www.batterysos.in/wp-content/uploads/2023/06/AEW-2.jpg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-88629" style="height: 10px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-56977 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-830481 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-360853" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-920828 kc-title-wrap ">

                                                <h3 class="kc_title">Auto Electrical Works</h3>
                                            </div>
                                            <div class="kc-elm kc-css-310606" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-110479 kc_text_block">
                                                <p style="text-align: center;">For quick and reliable auto
                                                    electrical assistance, SOS Battery Xpert is a one-stop solution. Our
                                                    service features ensure prompt solutions for battery-related
                                                    breakdowns.</p>
                                            </div>
                                            <div class="kc-elm kc-css-607232" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-943577 kc-raw-code">
                                                <style type="text/css" scoped>
                                                    .rbs_gallery_6793aceaa41b9Spinner {
                                                        margin: 50px auto;
                                                        width: 50px;
                                                        height: 40px;
                                                        text-align: center;
                                                        font-size: 10px;
                                                    }

                                                    .rbs_gallery_6793aceaa41b9Spinner>div {
                                                        background-color: #333;
                                                        height: 100%;
                                                        width: 6px;
                                                        display: inline-block;
                                                        -webkit-animation: rbs_gallery_6793aceaa41b9-stretchdelay 1.2s infinite ease-in-out;
                                                        animation: rbs_gallery_6793aceaa41b9-stretchdelay 1.2s infinite ease-in-out;
                                                    }

                                                    .rbs_gallery_6793aceaa41b9Spinner .rbs_gallery_6793aceaa41b9Rect2 {
                                                        -webkit-animation-delay: -1.1s;
                                                        animation-delay: -1.1s;
                                                    }

                                                    .rbs_gallery_6793aceaa41b9Spinner .rbs_gallery_6793aceaa41b9Rect3 {
                                                        -webkit-animation-delay: -1.0s;
                                                        animation-delay: -1.0s;
                                                    }

                                                    .rbs_gallery_6793aceaa41b9Spinner .rbs_gallery_6793aceaa41b9Rect4 {
                                                        -webkit-animation-delay: -0.9s;
                                                        animation-delay: -0.9s;
                                                    }

                                                    .rbs_gallery_6793aceaa41b9Spinner .rbs_gallery_6793aceaa41b9Rect5 {
                                                        -webkit-animation-delay: -0.8s;
                                                        animation-delay: -0.8s;
                                                    }

                                                    @-webkit-keyframes rbs_gallery_6793aceaa41b9-stretchdelay {

                                                        0%,
                                                        40%,
                                                        100% {
                                                            -webkit-transform: scaleY(0.4)
                                                        }

                                                        20% {
                                                            -webkit-transform: scaleY(1.0)
                                                        }
                                                    }

                                                    @keyframes rbs_gallery_6793aceaa41b9-stretchdelay {

                                                        0%,
                                                        40%,
                                                        100% {
                                                            transform: scaleY(0.4);
                                                            -webkit-transform: scaleY(0.4);
                                                        }

                                                        20% {
                                                            transform: scaleY(1.0);
                                                            -webkit-transform: scaleY(1.0);
                                                        }
                                                    }
                                                </style>
                                                <div class="robo-gallery-wrap robo-gallery-wrap-id390 robo-gallery-grid">
                                                    <div id="rbs_gallery_6793aceaa41b9-block-loader" class="rbs_gallery_6793aceaa41b9Spinner">
                                                        <div class="rbs_gallery_6793aceaa41b9Rect1"></div>
                                                        <div class="rbs_gallery_6793aceaa41b9Rect2"></div>
                                                        <div class="rbs_gallery_6793aceaa41b9Rect3"></div>
                                                        <div class="rbs_gallery_6793aceaa41b9Rect4"></div>
                                                        <div class="rbs_gallery_6793aceaa41b9Rect5"></div>
                                                    </div>
                                                    <div id="robo_gallery_main_block_rbs_gallery_6793aceaa41b9" class="robogallery-gallery-390" style="width:100%;  display: none;">
                                                        <div id="rbs_gallery_6793aceaa41b9" data-options="rbs_gallery_6793aceaa41b9" style="width:100%;" class="robo_gallery  ">
                                                            <div class="rbs-img  category390 ">
                                                                <div class="rbs-img-image   ">
                                                                    <div class="rbs-img-thumbs" data-thumbnail="https://www.batterysos.in/wp-content/uploads/2023/06/Selfmotor-Display-300x200.jpg" title="Selfmotor Display" data-width="300" data-height="200"></div>
                                                                    <div class="rbs-img-data-popup" data-popup="https://www.batterysos.in/wp-content/uploads/2023/06/Selfmotor-Display.jpg" title="Vehicle Self Motor"></div>
                                                                    <div class="thumbnail-overlay">
                                                                        <div class="rbsTitle ">Selfmotor Display
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="rbs-img  category390 ">
                                                                <div class="rbs-img-image   ">
                                                                    <div class="rbs-img-thumbs" data-thumbnail="https://www.batterysos.in/wp-content/uploads/2023/06/Battery-load-test-at-Vehicle-300x200.jpg" title="Battery load test at Vehicle" data-width="300" data-height="200"></div>
                                                                    <div class="rbs-img-data-popup" data-popup="https://www.batterysos.in/wp-content/uploads/2023/06/Battery-load-test-at-Vehicle.jpg" title="Battery Load Test"></div>
                                                                    <div class="thumbnail-overlay">
                                                                        <div class="rbsTitle ">Battery load test at
                                                                            Vehicle</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="rbs-img  category390 ">
                                                                <div class="rbs-img-image   ">
                                                                    <div class="rbs-img-thumbs" data-thumbnail="https://www.batterysos.in/wp-content/uploads/2023/06/Diagnosis-300x200.jpg" title="Diagnosis" data-width="300" data-height="200"></div>
                                                                    <div class="rbs-img-data-popup" data-popup="https://www.batterysos.in/wp-content/uploads/2023/06/Diagnosis.jpg" title="Diagnosis of Vehicle Parts"></div>
                                                                    <div class="thumbnail-overlay">
                                                                        <div class="rbsTitle ">Diagnosis</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="rbs-img  category390 ">
                                                                <div class="rbs-img-image   ">
                                                                    <div class="rbs-img-thumbs" data-thumbnail="https://www.batterysos.in/wp-content/uploads/2023/06/Alternator-Volt-Test.jpg" title="Alternator Volt Test" data-width="300" data-height="200"></div>
                                                                    <div class="rbs-img-data-popup" data-popup="https://www.batterysos.in/wp-content/uploads/2023/06/Alternator-Volt-Test.jpg" title="Alternator Volt Test"></div>
                                                                    <div class="thumbnail-overlay">
                                                                        <div class="rbsTitle ">Alternator Volt Test
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="rbs-img  category390 ">
                                                                <div class="rbs-img-image   ">
                                                                    <div class="rbs-img-thumbs" data-thumbnail="https://www.batterysos.in/wp-content/uploads/2023/06/Auto-electrical-works-Parts-Display-300x200.jpg" title="Auto electrical works Parts Display" data-width="300" data-height="200"></div>
                                                                    <div class="rbs-img-data-popup" data-popup="https://www.batterysos.in/wp-content/uploads/2023/06/Auto-electrical-works-Parts-Display.jpg" title="Auto Electrical Parts"></div>
                                                                    <div class="thumbnail-overlay">
                                                                        <div class="rbsTitle ">Auto electrical works
                                                                            Parts Display</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="rbs-img  category390 ">
                                                                <div class="rbs-img-image   ">
                                                                    <div class="rbs-img-thumbs" data-thumbnail="https://www.batterysos.in/wp-content/uploads/2023/06/Alternator-Display-300x200.jpg" title="Alternator Display" data-width="300" data-height="200"></div>
                                                                    <div class="rbs-img-data-popup" data-popup="https://www.batterysos.in/wp-content/uploads/2023/06/Alternator-Display.jpg" title="Vehicle Alternator"></div>
                                                                    <div class="thumbnail-overlay">
                                                                        <div class="rbsTitle ">Alternator Display
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <script data-cfasync="false" src="./js/email-decode.min.js"></script>
                                                <script>
                                                    var rbs_gallery_6793aceaa41b9 = {
                                                        "version": "3.2.23",
                                                        "id": 390,
                                                        "class": "id390",
                                                        "roboGalleryDelay": 1000,
                                                        "mainContainer": "#robo_gallery_main_block_rbs_gallery_6793aceaa41b9",
                                                        "loadingContainer": "#rbs_gallery_6793aceaa41b9-block-loader",
                                                        "loadingContainerObj": "rbs_gallery_6793aceaa41b9-block-loader",
                                                        "columnWidth": "auto",
                                                        "columns": 3,
                                                        "resolutions": [{
                                                            "columnWidth": "auto",
                                                            "columns": 3,
                                                            "maxWidth": 960
                                                        }, {
                                                            "columnWidth": "auto",
                                                            "columns": 2,
                                                            "maxWidth": 650
                                                        }, {
                                                            "columnWidth": "auto",
                                                            "columns": 1,
                                                            "maxWidth": 450
                                                        }],
                                                        "lightboxOptions": {
                                                            "gallery": {
                                                                "enabled": true,
                                                                "tCounter": "%curr% of %total%"
                                                            }
                                                        },
                                                        "overlayEffect": "direction-aware-fade",
                                                        "boxesToLoadStart": 12,
                                                        "boxesToLoad": 8,
                                                        "waitUntilThumbLoads": 1,
                                                        "LoadingWord": "Loading...",
                                                        "loadMoreWord": "Load More",
                                                        "noMoreEntriesWord": "No More Entries",
                                                        "horizontalSpaceBetweenBoxes": 15,
                                                        "verticalSpaceBetweenBoxes": 15,
                                                        "lazyLoad": 1,
                                                        "wrapContainer": "#robo-gallery-wrap-rbs_gallery_6793aceaa41b9"
                                                    };
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-100035 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-435417 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-822790" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-165164 kc-title-wrap ">

                                                <h3 class="kc_title">Features of Our Auto Electrical Works</h3>
                                            </div>
                                            <div class="kc-elm kc-css-995054" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-557513 kc_text_block">
                                                <p style="text-align: center;">For quick and reliable auto
                                                    electrical assistance, SOS Battery Xpert is a one-stop solution. Our
                                                    service features ensure prompt solutions for battery-related
                                                    breakdowns.</p>
                                            </div>
                                            <div class="kc-elm kc-css-458245" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-382315 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-636471 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-269505 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-th-list"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Electrical System Inspection</div>
                                                    <div class="content-desc">Conduct comprehensive inspections to
                                                        identify potential electrical issues and ensure overall
                                                        system integrity.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-310619 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-link"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Electrical System Maintenance</div>
                                                    <div class="content-desc">Offer routine maintenance services to
                                                        keep the vehicle's electrical system in optimal condition.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-424978" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-99936 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-947381 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fab-bluetooth"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Accessory Installation</div>
                                                    <div class="content-desc">Install and integrate a wide range of
                                                        accessories, such as USB chargers, Bluetooth connectivity,
                                                        and auxiliary input.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-318375 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="et-compass"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">GPS INSTALLATION AND INTEGRATION
                                                    </div>
                                                    <div class="content-desc"> Install and integrate GPS systems for
                                                        accurate navigation and tracking.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-504532" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-20080 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-766114 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-215218" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-656804 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-290692 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-165226 kc_shortcode kc_single_image">

                                                <img decoding="async" src="https://www.batterysos.in/wp-content/uploads/2023/06/AEW-3-400x400xc.jpeg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-367269" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-854294 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-465871 kc-feature-boxes kc-fb-layout-5">

                                                <div class="content-position">Safety Instructions</div>
                                                <div class="content-title">Diagnostics and Installation for All
                                                    Electrical Vehicle Parts</div>
                                            </div>
                                            <div class="kc-elm kc-css-57377 kc_text_block">
                                                <ul>
                                                    <li>Disconnect the battery by removing the negative terminal
                                                        first, followed by the positive terminal.</li>
                                                    <li>Use insulated tools when working with electrical components
                                                        to prevent electrical shocks.</li>
                                                    <li>Avoid working on electrical systems in wet or rainy
                                                        conditions to reduce the risk of electrical hazards.</li>
                                                    <li>Double-check connections and ensure they are secure and
                                                        properly insulated.</li>
                                                    <li>Regularly inspect the wiring and electrical components for
                                                        signs of damage or wear.</li>
                                                    <li>If uncertain or inexperienced, consult SOS Battery Xpert&#8217;s
                                                        professional auto electrician for complex electrical
                                                        repairs.</li>
                                                    <li>In case of any sparks, smoke, or unusual smells, immediately
                                                        disconnect the power source and seek professional
                                                        assistance.</li>
                                                </ul>
                                            </div>
                                            <div class="kc-elm kc-css-940620" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-912722 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-774268 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-783282" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-25413 kc-title-wrap ">

                                                <h3 class="kc_title">Customer Testimonial</h3>
                                            </div>
                                            <div class="kc-elm kc-css-233902 kc_text_block">
                                                <p style="text-align: center;">Here&#8217;s What Our Customers have
                                                    to Say!</p>
                                            </div>
                                            <div class="kc-elm kc-css-883740 kc-testimo kc-testi-layout-2">

                                                <div class="content-title">Jeevan</div>
                                                <div class="content-position">Customer</div>
                                                <div class="content-desc">I was impressed with the exceptional
                                                    service from SOS Battery Xpert. The technicians diagnosed and fixed the
                                                    complex wiring issue in my car with utmost precision. Their
                                                    expertise and professionalism exceeded my expectations. I highly
                                                    recommend their services to anyone in need of reliable and
                                                    efficient auto electrical solutions. </div>
                                            </div>
                                            <div class="kc-elm kc-css-439754" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </section>
        @include('sub_footer')
    </div>

@endsection
