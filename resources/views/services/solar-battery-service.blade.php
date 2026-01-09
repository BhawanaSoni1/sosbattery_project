@extends('layouts.app')
@section('title', 'Solar Battery Service - SOS Battery Xpert')
@section('body-class', 'page-template-default page page-id-325 page-child parent-pageid-11 wp-custom-logo kingcomposer kc-css-system')

@section('content')

    <style type="text/css" id="kc-css-render">
        @media only screen and (min-width:1000px) and (max-width:5000px) {
            body.kc-css-system .kc-css-197808 {
                width: 50%;
            }

            body.kc-css-system .kc-css-464499 {
                width: 50%;
            }

            body.kc-css-system .kc-css-598268 {
                width: 20%;
            }

            body.kc-css-system .kc-css-73003 {
                width: 20%;
            }

            body.kc-css-system .kc-css-113 {
                width: 20%;
            }

            body.kc-css-system .kc-css-45608 {
                width: 20%;
            }

            body.kc-css-system .kc-css-603813 {
                width: 20%;
            }

            body.kc-css-system .kc-css-244347 {
                width: 50%;
            }

            body.kc-css-system .kc-css-565096 {
                width: 50%;
            }

            body.kc-css-system .kc-css-272590 {
                width: 50%;
            }

            body.kc-css-system .kc-css-710296 {
                width: 50%;
            }

            body.kc-css-system .kc-css-306651 {
                width: 50%;
            }

            body.kc-css-system .kc-css-117067 {
                width: 50%;
            }
        }

        body.kc-css-system .kc-css-333289,
        body.kc-css-system .kc-css-333289 p {
            font-size: 18px;
        }

        body.kc-css-system .kc-css-690894 .kc_button {
            border-radius: 50px 50px 50px 50px;
        }

        body.kc-css-system .kc-css-496859 {
            text-align: center;
        }

        body.kc-css-system .kc-css-496859 img {
            border-radius: 50px 50px 50px 50px;
        }

        body.kc-css-system .kc-css-689382 {
            background: #b5b5b5;
        }

        body.kc-css-system .kc-css-438498.kc_title,
        body.kc-css-system .kc-css-438498 .kc_title,
        body.kc-css-system .kc-css-438498 .kc_title a.kc_title_link {
            text-align: center;
        }

        body.kc-css-system .kc-css-197721 {
            background: #b5b5b5;
        }

        body.kc-css-system .kc-css-147051 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-147051 {
            text-align: center;
        }

        body.kc-css-system .kc-css-677989 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-677989 {
            text-align: center;
        }

        body.kc-css-system .kc-css-375129 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-375129 {
            text-align: center;
        }

        body.kc-css-system .kc-css-420634 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-420634 {
            text-align: center;
        }

        body.kc-css-system .kc-css-688489 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-688489 {
            text-align: center;
        }

        body.kc-css-system .kc-css-975659,
        body.kc-css-system .kc-css-975659 p {
            font-size: 18px;
        }

        body.kc-css-system .kc-css-994147 img {
            border-top-right-radius: 50px;
            border-bottom-left-radius: 50px;
        }

        body.kc-css-system .kc-css-219090.kc_title,
        body.kc-css-system .kc-css-219090 .kc_title,
        body.kc-css-system .kc-css-219090 .kc_title a.kc_title_link {
            text-align: center;
        }

        body.kc-css-system .kc-css-447347 .content-position {
            color: #000000;
        }

        body.kc-css-system .kc-css-447347 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-447347 .content-icon i {
            color: #000000;
        }

        body.kc-css-system .kc-css-640861 .content-position {
            color: #000000;
        }

        body.kc-css-system .kc-css-640861 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-640861 .content-icon i {
            color: #000000;
        }

        body.kc-css-system .kc-css-318982 .content-position {
            color: #000000;
        }

        body.kc-css-system .kc-css-318982 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-318982 .content-icon i {
            color: #000000;
        }

        body.kc-css-system .kc-css-732607 .content-position {
            color: #000000;
        }

        body.kc-css-system .kc-css-732607 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-732607 .content-icon i {
            color: #000000;
        }

        body.kc-css-system .kc-css-481105 {
            text-align: center;
        }

        body.kc-css-system .kc-css-481105 img {
            border-top-left-radius: 50px;
            border-bottom-right-radius: 50px;
        }

        body.kc-css-system .kc-css-278257 .content-title {
            font-size: 30px;
            text-transform: capitalize;
        }

        body.kc-css-system .kc-css-278257 .content-position {
            font-size: 14px;
        }

        body.kc-css-system .kc-css-492291.kc_title,
        body.kc-css-system .kc-css-492291 .kc_title,
        body.kc-css-system .kc-css-492291 .kc_title a.kc_title_link {
            text-align: center;
        }

        body.kc-css-system .kc-css-560076,
        body.kc-css-system .kc-css-560076 p {
            font-size: 18px;
        }

        body.kc-css-system .kc-css-625605 .content-title {
            text-align: center;
        }

        body.kc-css-system .kc-css-625605 .content-position {
            text-align: center;
        }

        body.kc-css-system .kc-css-625605 .content-desc {
            text-align: center;
        }

        body.kc-css-system .kc-css-625605 {
            text-align: center;
        }
    </style>

    <section id="breadcrumb-section" class="breadcrumb-area breadcrumb-left breadcrumb-effect-active">
        <div class="av-container">
            <div class="av-columns-area">
                <div class="av-column-12">
                    <div class="breadcrumb-content">
                        <div class="breadcrumb-heading wow fadeInLeft">
                            <h2>
                                Solar Battery Service </h2>
                        </div>
                        <ol class="breadcrumb-list wow fadeInRight">
                            <li><a href="{{ route('home') }}">Home</a> &nbsp-&nbsp<a href="{{ route('services') }}">Services</a>&nbsp-&nbsp
                            <li class="active">Solar Battery Service</li>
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
                        <section class="kc-elm kc-css-800612 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-197808 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-423604 kc-title-wrap ">

                                                <h3 class="kc_title">Solar Battery Service</h3>
                                            </div>
                                            <div class="kc-elm kc-css-140519" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-333289 kc_text_block">
                                                <p>The ultimate solar battery service for your home solar system.
                                                    With our cutting-edge technology and expertise, we ensure
                                                    optimal performance and longevity of your batteries, maximizing
                                                    your solar energy utilization and minimizing downtime. Keep
                                                    maximum uptime with SOS Battery Xpert solar battery maintenance
                                                    services. </p>
                                            </div>
                                            <div class="kc-elm kc-css-836833" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-690894">
                                                <a class="kc_button" href="https://www.batterysos.in/contact-us/" target="_self" title="Contact Us" onclick="">
                                                    Call Now <i class="fa-phone"></i> </a>
                                            </div>
                                            <div class="kc-elm kc-css-69822" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-464499 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-496859 kc_shortcode kc_single_image">

                                                <img decoding="async" src="./images/SB-1-500x300xc.jpg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-150252" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-689382 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-318708 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-347753" style="height: 50px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-438498 kc-title-wrap ">

                                                <h3 class="kc_title">How to Avail Solar Battery Service Request?
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-197721 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-598268 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-477360" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-147051 kc-icon-wrapper">
                                                <i class="et-caution"></i>
                                            </div>
                                            <div class="kc-elm kc-css-169726" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-955955 kc_text_block">
                                                <p style="text-align: center;">If you detect any problems with your
                                                    solar battery, you need immediate professional assistance.</p>
                                            </div>
                                            <div class="kc-elm kc-css-876711" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-73003 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-508724" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-677989 kc-icon-wrapper">
                                                <i class="sl-call-out"></i>
                                            </div>
                                            <div class="kc-elm kc-css-882863" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-809954 kc_text_block">
                                                <p style="text-align: center;">Easily reach us for prompt assistance
                                                    and to schedule your solar battery service.</p>
                                            </div>
                                            <div class="kc-elm kc-css-45202" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-113 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-515935" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-375129 kc-icon-wrapper">
                                                <i class="fa-truck"></i>
                                            </div>
                                            <div class="kc-elm kc-css-591214" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-349705 kc_text_block">
                                                <p style="text-align: center;">Our mobile service unit comes to your
                                                    doorstep for convenient on-site maintenance.</p>
                                            </div>
                                            <div class="kc-elm kc-css-148745" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-45608 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-453942" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-420634 kc-icon-wrapper">
                                                <i class="fa-list-alt"></i>
                                            </div>
                                            <div class="kc-elm kc-css-593533" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-565805 kc_text_block">
                                                <p style="text-align: center;">We conduct thorough inspections and
                                                    follow a comprehensive checklist for efficient service.</p>
                                            </div>
                                            <div class="kc-elm kc-css-638955" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-603813 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-259047" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-688489 kc-icon-wrapper">
                                                <i class="fa-battery-full"></i>
                                            </div>
                                            <div class="kc-elm kc-css-32717" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-367936 kc_text_block">
                                                <p style="text-align: center;">Our expertise ensures your home solar
                                                    panels&#8217; batteries are optimized for maximum energy
                                                    storage.</p>
                                            </div>
                                            <div class="kc-elm kc-css-175062" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-264269 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-820644 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-714454" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-625436 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-244347 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-286843 kc-title-wrap ">

                                                <h3 class="kc_title">Maximize Solar Energy Utility with Solar
                                                    Battery Service</h3>
                                            </div>
                                            <div class="kc-elm kc-css-817343" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-975659 kc_text_block">
                                                <p><b>SOS Battery Xpert</b>&#8216;s dedicated team specializes in
                                                    optimizing the performance and lifespan of your home solar setup
                                                    batteries. With our advanced technology and thorough maintenance
                                                    routines, we ensure that your batteries function at their best,
                                                    allowing you to make the most of your solar energy system. Count
                                                    on SOS Battery Xpert to keep your domestic solar panels running
                                                    smoothly, providing you with reliable and efficient clean energy
                                                    for years to come.</p>
                                            </div>
                                            <div class="kc-elm kc-css-646079" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-565096 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-994147 kc_shortcode kc_single_image">

                                                <img decoding="async" src="https://www.batterysos.in/wp-content/uploads/2023/06/SB-2.jpg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-620664" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-360873 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-380441 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-807592" style="height: 50px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-219090 kc-title-wrap ">

                                                <h3 class="kc_title">Features of Our Solar Battery Service</h3>
                                            </div>
                                            <div class="kc-elm kc-css-97625" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-639854 kc_text_block">
                                                <p style="text-align: center;">No need to stress over solar battery
                                                    breakdowns. Our prompt response is just one call away for
                                                    reliable domestic solar power service. Discover our exceptional
                                                    features!</p>
                                            </div>
                                            <div class="kc-elm kc-css-381089" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-118575 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-272590 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-447347 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="sl-calender"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Regular Maintenance</div>
                                                    <div class="content-desc">Scheduled maintenance visits to
                                                        inspect and maintain the health of your solar battery
                                                        system.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-640861 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-percent"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Performance Optimization</div>
                                                    <div class="content-desc">Fine-tuning the settings and
                                                        configurations to optimize the overall performance of your
                                                        solar battery system.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-425887" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-710296 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-318982 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="et-hourglass"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Emergency Response</div>
                                                    <div class="content-desc">Prompt assistance during battery
                                                        failures or emergencies to minimize downtime.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-732607 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="et-linegraph"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Energy Storage Analysis</div>
                                                    <div class="content-desc">Thorough analysis of your energy usage
                                                        patterns to determine the optimal size and capacity of
                                                        batteries for your home</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-154375" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-244651 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-357659 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-902882" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-381155 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-306651 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-481105 kc_shortcode kc_single_image">

                                                <img decoding="async" src="https://www.batterysos.in/wp-content/uploads/2023/06/SB-3-600x500xc.png" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-432042" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-117067 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-278257 kc-feature-boxes kc-fb-layout-5">

                                                <div class="content-position">Safety Instructions</div>
                                                <div class="content-title">On Demand Solar Battery Technician </div>
                                            </div>
                                            <div class="kc-elm kc-css-149039 kc_text_block">
                                                <ul>
                                                    <li>Ensure that the AC power supply and solar power supply are
                                                        both switched off before performing any maintenance.</li>
                                                    <li>Avoid touching exposed electrical connections or components
                                                        without proper insulation or protection.</li>
                                                    <li>Keep flammable materials away from the battery storage area
                                                        to minimize the risk of fire or explosion.</li>
                                                    <li>Regularly inspect the battery system for signs of damage,
                                                        leaks, or corrosion. If any issues are identified, contact a
                                                        qualified professional for assistance.</li>
                                                    <li>Do not attempt to repair or modify the battery system
                                                        yourself unless you have the necessary expertise. Contact a
                                                        SOS Battery Xpert for a certified technician instead.</li>
                                                    <li>In case of an emergency, such as a fire or electrical shock,
                                                        know the location of the emergency shut-off switch or
                                                        circuit breaker to quickly disconnect power.</li>
                                                </ul>
                                            </div>
                                            <div class="kc-elm kc-css-400759" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-156969 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-250459 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-193580" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-492291 kc-title-wrap ">

                                                <h2 class="kc_title">Customer Testimonials</h2>
                                            </div>
                                            <div class="kc-elm kc-css-560076 kc_text_block">
                                                <p style="text-align: center;">Here&#8217;s what our customers have
                                                    to say about us!</p>
                                            </div>
                                            <div class="kc-elm kc-css-625605 kc-testimo kc-testi-layout-2">

                                                <div class="content-title">Mohammad Siraj</div>
                                                <div class="content-position">Homeowner</div>
                                                <div class="content-desc">SOS Battery Xpert team was professional,
                                                    efficient, and knowledgeable. They addressed all my concerns and
                                                    ensured my home solar panels were running optimally. With their
                                                    expertise, I now enjoy uninterrupted clean energy and peace of
                                                    mind. I highly recommend SOS Battery Xpert for their exceptional
                                                    service and commitment to customer satisfaction.</div>
                                            </div>
                                            <div class="kc-elm kc-css-647232" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </section>
        <div class="footer-one">
            <div class="footer-above">
                <div class="av-container">
                    <div class="av-columns-area">
                        <div class="av-column-4 av-sm-column-6">
                            <aside class="widget widget-contact">
                                <div class="contact-area">
                                    <div class="contact-icon"><i class="fa fa-volume-control-phone"></i></div>

                                    <a href="#" class="contact-info">
                                        <span class="text">Roadside Assistance</span>
                                        <span class="title">24x7 Avalilable</span>
                                    </a>

                                </div>
                            </aside>
                        </div>
                        <div class="av-column-4 av-sm-column-6">
                            <aside class="widget widget-contact">
                                <div class="contact-area">
                                    <div class="contact-icon"><i class="fa fa-whatsapp"></i></div>

                                    <a href="https://api.whatsapp.com/send?phone=917340066655&#038;text=Hello%20SOS Battery Xpert%2C%20need%20some%20assistance%20over%20here!" class="contact-info">
                                        <span class="text">Whatsapp</span>
                                        <span class="title">+91 73400 66655</span>
                                    </a>

                                </div>
                            </aside>
                        </div>
                        <div class="av-column-4 av-sm-column-6">
                            <aside class="widget widget-contact">
                                <div class="contact-area">
                                    <div class="contact-icon"><i class="fa fa-map-marker"></i></div>

                                    <a href="#" class="contact-info">
                                        <span class="text">Service Available in</span>
                                        <span class="title">Hoskote, Narasapura</span>
                                    </a>

                                </div>
                            </aside>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- @include('sub_footer') --}}
@endsection
