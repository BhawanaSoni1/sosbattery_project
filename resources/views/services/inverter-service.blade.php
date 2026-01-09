@extends('layouts.app')
@section('title', 'Inverter Service - SOS Battery Xpert')
@section('body-class', 'page-template-default page page-id-323 page-child parent-pageid-11 wp-custom-logo kingcomposer kc-css-system')


@section('content')

    <style type="text/css" id="kc-css-render">
        @media only screen and (min-width:1000px) and (max-width:5000px) {
            body.kc-css-system .kc-css-429287 {
                width: 50%;
            }

            body.kc-css-system .kc-css-225531 {
                width: 50%;
            }

            body.kc-css-system .kc-css-710009 {
                width: 20%;
            }

            body.kc-css-system .kc-css-266025 {
                width: 20%;
            }

            body.kc-css-system .kc-css-918511 {
                width: 20%;
            }

            body.kc-css-system .kc-css-432717 {
                width: 20%;
            }

            body.kc-css-system .kc-css-680959 {
                width: 20%;
            }

            body.kc-css-system .kc-css-683334 {
                width: 50%;
            }

            body.kc-css-system .kc-css-479934 {
                width: 50%;
            }

            body.kc-css-system .kc-css-853912 {
                width: 50%;
            }

            body.kc-css-system .kc-css-314867 {
                width: 50%;
            }

            body.kc-css-system .kc-css-125550 {
                width: 50%;
            }

            body.kc-css-system .kc-css-350387 {
                width: 50%;
            }
        }

        body.kc-css-system .kc-css-870826,
        body.kc-css-system .kc-css-870826 p {
            font-size: 18px;
        }

        body.kc-css-system .kc-css-257799 .kc_button {
            border-radius: 50px 50px 50px 50px;
        }

        body.kc-css-system .kc-css-692303 {
            text-align: center;
        }

        body.kc-css-system .kc-css-692303 img {
            border-radius: 50px 50px 50px 50px;
        }

        body.kc-css-system .kc-css-917948 {
            background: #b5b5b5;
        }

        body.kc-css-system .kc-css-172138.kc_title,
        body.kc-css-system .kc-css-172138 .kc_title,
        body.kc-css-system .kc-css-172138 .kc_title a.kc_title_link {
            text-align: center;
        }

        body.kc-css-system .kc-css-828055 {
            background: #b5b5b5;
        }

        body.kc-css-system .kc-css-72043 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-72043 {
            text-align: center;
        }

        body.kc-css-system .kc-css-357466 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-357466 {
            text-align: center;
        }

        body.kc-css-system .kc-css-910296 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-910296 {
            text-align: center;
        }

        body.kc-css-system .kc-css-505003 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-505003 {
            text-align: center;
        }

        body.kc-css-system .kc-css-538150 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-538150 {
            text-align: center;
        }

        body.kc-css-system .kc-css-39713,
        body.kc-css-system .kc-css-39713 p {
            font-size: 18px;
        }

        body.kc-css-system .kc-css-557292 img {
            border-top-right-radius: 50px;
            border-bottom-left-radius: 50px;
        }

        body.kc-css-system .kc-css-865933.kc_title,
        body.kc-css-system .kc-css-865933 .kc_title,
        body.kc-css-system .kc-css-865933 .kc_title a.kc_title_link {
            text-align: center;
        }

        body.kc-css-system .kc-css-42291 .content-position {
            color: #000000;
        }

        body.kc-css-system .kc-css-42291 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-42291 .content-icon i {
            color: #000000;
        }

        body.kc-css-system .kc-css-94315 .content-position {
            color: #000000;
        }

        body.kc-css-system .kc-css-94315 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-94315 .content-icon i {
            color: #000000;
        }

        body.kc-css-system .kc-css-629273 .content-position {
            color: #000000;
        }

        body.kc-css-system .kc-css-629273 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-629273 .content-icon i {
            color: #000000;
        }

        body.kc-css-system .kc-css-623814 .content-position {
            color: #000000;
        }

        body.kc-css-system .kc-css-623814 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-623814 .content-icon i {
            color: #000000;
        }

        body.kc-css-system .kc-css-981861 {
            text-align: center;
        }

        body.kc-css-system .kc-css-981861 img {
            border-top-left-radius: 50px;
            border-bottom-right-radius: 50px;
        }

        body.kc-css-system .kc-css-297004 .content-title {
            font-size: 30px;
            text-transform: capitalize;
        }

        body.kc-css-system .kc-css-297004 .content-position {
            font-size: 14px;
        }

        body.kc-css-system .kc-css-702513.kc_title,
        body.kc-css-system .kc-css-702513 .kc_title,
        body.kc-css-system .kc-css-702513 .kc_title a.kc_title_link {
            text-align: center;
        }

        body.kc-css-system .kc-css-553281,
        body.kc-css-system .kc-css-553281 p {
            font-size: 18px;
        }

        body.kc-css-system .kc-css-472579 .content-title {
            text-align: center;
        }

        body.kc-css-system .kc-css-472579 .content-position {
            text-align: center;
        }

        body.kc-css-system .kc-css-472579 .content-desc {
            text-align: center;
        }

        body.kc-css-system .kc-css-472579 {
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
                                Inverter Service </h2>
                        </div>
                        <ol class="breadcrumb-list wow fadeInRight">
                            <li><a href="{{ route('home') }}">Home</a> &nbsp-&nbsp<a href="{{ route('services') }}">Services</a>&nbsp-&nbsp
                            <li class="active">Inverter Service</li>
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
                        <section class="kc-elm kc-css-324244 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-429287 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-237528 kc-title-wrap ">

                                                <h3 class="kc_title">UPS Inverter Services </h3>
                                            </div>
                                            <div class="kc-elm kc-css-190261" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-870826 kc_text_block">
                                                <p>With SOS Battery Xpert&#8217;s expertise, we address the pressing need
                                                    for reliable power backup solutions in homes, offices,
                                                    warehouses, factories, and all locations. Experience
                                                    uninterrupted operations and secure peace of mind with
                                                    SOS Battery Xpert UPS Inverter Services.</p>
                                            </div>
                                            <div class="kc-elm kc-css-703756" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-257799">
                                                <a class="kc_button" href="https://www.batterysos.in/contact-us/" target="_self" title="Contact Us" onclick="">
                                                    <i class="fa-leaf"></i> Call Now </a>
                                            </div>
                                            <div class="kc-elm kc-css-227044" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-225531 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-692303 kc_shortcode kc_single_image">

                                                <img decoding="async" src="{{ asset('assets/images/IS-1-500x300xc.jpg') }}" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-106852" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-917948 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-547058 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-442011" style="height: 50px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-172138 kc-title-wrap ">

                                                <h3 class="kc_title">How to Avail Solar Battery Service Request?
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-828055 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-710009 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-244705" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-72043 kc-icon-wrapper">
                                                <i class="et-caution"></i>
                                            </div>
                                            <div class="kc-elm kc-css-902254" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-421565 kc_text_block">
                                                <p style="text-align: center;">If you detect any problems with your
                                                    UPS inverter, you need immediate professional assistance.</p>
                                            </div>
                                            <div class="kc-elm kc-css-434579" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-266025 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-473421" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-357466 kc-icon-wrapper">
                                                <i class="sl-call-out"></i>
                                            </div>
                                            <div class="kc-elm kc-css-909192" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-509281 kc_text_block">
                                                <p style="text-align: center;">Easily reach us for prompt assistance
                                                    and to schedule your UPS inverter service.</p>
                                            </div>
                                            <div class="kc-elm kc-css-582031" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-918511 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-387270" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-910296 kc-icon-wrapper">
                                                <i class="fa-truck"></i>
                                            </div>
                                            <div class="kc-elm kc-css-836456" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-532253 kc_text_block">
                                                <p style="text-align: center;">Our mobile service unit comes to your
                                                    doorstep for convenient on-site maintenance.</p>
                                            </div>
                                            <div class="kc-elm kc-css-39418" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-432717 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-937982" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-505003 kc-icon-wrapper">
                                                <i class="fa-list-alt"></i>
                                            </div>
                                            <div class="kc-elm kc-css-929222" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-362340 kc_text_block">
                                                <p style="text-align: center;">We conduct thorough inspections and
                                                    follow a comprehensive checklist for efficient service.</p>
                                            </div>
                                            <div class="kc-elm kc-css-946385" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-680959 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-226743" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-538150 kc-icon-wrapper">
                                                <i class="fa-battery-full"></i>
                                            </div>
                                            <div class="kc-elm kc-css-41883" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-329712 kc_text_block">
                                                <p style="text-align: center;">Our expertise ensures your UPS
                                                    inverter is optimized for maximum energy storage.</p>
                                            </div>
                                            <div class="kc-elm kc-css-521518" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-441531 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-818286 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-735376" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-887046 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-683334 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-830710 kc-title-wrap ">

                                                <h3 class="kc_title">Maximize Solar Energy Utility with Solar
                                                    Battery Service</h3>
                                            </div>
                                            <div class="kc-elm kc-css-145318" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-39713 kc_text_block">
                                                <p><b>SOS Battery Xpert</b> offers comprehensive UPS inverter services
                                                    designed to meet the power backup needs of homes, offices,
                                                    warehouses, factories, and all locations. Our skilled
                                                    technicians provide expert installation, maintenance, and repair
                                                    services, ensuring reliable power supply during outages or
                                                    fluctuations. With SOS Battery Xpert, you can experience uninterrupted
                                                    operations, safeguard sensitive equipment, and protect against
                                                    data loss. Our services are tailored to your specific
                                                    requirements, delivering exceptional performance and peace of
                                                    mind. </p>
                                            </div>
                                            <div class="kc-elm kc-css-552769" style="height: 10px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-479934 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-557292 kc_shortcode kc_single_image">

                                                <img decoding="async" src="https://www.batterysos.in/wp-content/uploads/2023/06/IS-2.jpg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-248771" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-673487 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-242815 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-885841" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-865933 kc-title-wrap ">

                                                <h3 class="kc_title">Features of Our UPS Inverter Services</h3>
                                            </div>
                                            <div class="kc-elm kc-css-8641" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-380451 kc_text_block">
                                                <p style="text-align: center;">No need to worry about power
                                                    failures. Just a phone call away, our UPS inverter service
                                                    offers quick assistance. Discover our service features!</p>
                                            </div>
                                            <div class="kc-elm kc-css-990098" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-133358 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-853912 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-42291 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="et-clipboard"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Comprehensive Maintenance</div>
                                                    <div class="content-desc">Regular maintenance checks and
                                                        servicing are conducted to keep the UPS inverters in top
                                                        condition.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-94315 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-chart-line"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Energy Efficiency Optimization</div>
                                                    <div class="content-desc">We optimize UPS inverter systems for
                                                        energy efficiency, helping you reduce energy consumption and
                                                        lower utility costs.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-72194" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-314867 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-629273 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-rupee-sign"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Competitive Pricing</div>
                                                    <div class="content-desc">Our UPS inverter services are
                                                        competitively priced, offering value for money without
                                                        compromising on quality.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-623814 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-bolt"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Backup Power Planning</div>
                                                    <div class="content-desc">Our experts assist in developing
                                                        backup power plans, including load shedding strategies and
                                                        battery replacement schedules, to maintain uninterrupted
                                                        power supply.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-234801" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-64659 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-511416 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-790518" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-490618 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-125550 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-981861 kc_shortcode kc_single_image">

                                                <img decoding="async" src="https://www.batterysos.in/wp-content/uploads/2023/06/Inverter-Serv-600x500xc.jpg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-992910" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-350387 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-297004 kc-feature-boxes kc-fb-layout-5">

                                                <div class="content-position">Safety Instructions</div>
                                                <div class="content-title">Increase Backup Power Efficiency with UPS
                                                    Inverter</div>
                                            </div>
                                            <div class="kc-elm kc-css-631045 kc_text_block">
                                                <ul>
                                                    <li>Keep the UPS inverter in a well-ventilated area to prevent
                                                        overheating.</li>
                                                    <li>Regularly inspect the UPS inverter for any signs of damage
                                                        or wear.</li>
                                                    <li>Disconnect the UPS inverter from the power source before
                                                        performing any maintenance or repairs.</li>
                                                    <li>Avoid overloading the UPS inverter by not exceeding its
                                                        specified capacity.</li>
                                                    <li>Keep the UPS inverter away from flammable materials and
                                                        liquids.</li>
                                                    <li>In case of an emergency, such as smoke or unusual smells,
                                                        disconnect the UPS inverter immediately and contact
                                                        SOS Battery Xpert for professional for assistance.</li>
                                                    <li>Familiarize yourself with the emergency shutdown procedures
                                                        outlined by the manufacturer.</li>
                                                </ul>
                                            </div>
                                            <div class="kc-elm kc-css-779005" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-132554 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-992015 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-775296" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-702513 kc-title-wrap ">

                                                <h2 class="kc_title">Customer Testimonials</h2>
                                            </div>
                                            <div class="kc-elm kc-css-553281 kc_text_block">
                                                <p style="text-align: center;">Here&#8217;s what our customers have
                                                    to say about us!</p>
                                            </div>
                                            <div class="kc-elm kc-css-472579 kc-testimo kc-testi-layout-2">

                                                <div class="content-title">Shikha Sharma</div>
                                                <div class="content-position">Small Business Owner</div>
                                                <div class="content-desc">SOS Battery Xpert saved the day! Their UPS
                                                    inverter service was prompt and efficient. We had uninterrupted
                                                    power during a critical outage, thanks to their reliable
                                                    equipment and expert team. Highly recommended!</div>
                                            </div>
                                            <div class="kc-elm kc-css-856239" style="height: 20px; clear: both; width:100%;"></div>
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
