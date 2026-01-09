@extends('layouts.app')
@section('title', 'Scheduled Maintenance - SOS Battery Xpert')
@section('body-class', 'page-template-default page page-id-17 page-child parent-pageid-11 wp-custom-logo kingcomposer kc-css-system')

@section('content')

    <style type="text/css" id="kc-css-render">
        @media only screen and (min-width:1000px) and (max-width:5000px) {
            body.kc-css-system .kc-css-746442 {
                width: 50%;
            }

            body.kc-css-system .kc-css-775519 {
                width: 50%;
            }

            body.kc-css-system .kc-css-167807 {
                width: 20%;
            }

            body.kc-css-system .kc-css-92961 {
                width: 20%;
            }

            body.kc-css-system .kc-css-840604 {
                width: 20%;
            }

            body.kc-css-system .kc-css-405428 {
                width: 20%;
            }

            body.kc-css-system .kc-css-2473 {
                width: 20%;
            }

            body.kc-css-system .kc-css-441970 {
                width: 50%;
            }

            body.kc-css-system .kc-css-834143 {
                width: 50%;
            }

            body.kc-css-system .kc-css-590679 {
                width: 50%;
            }

            body.kc-css-system .kc-css-346734 {
                width: 50%;
            }

            body.kc-css-system .kc-css-150698 {
                width: 50%;
            }

            body.kc-css-system .kc-css-10714 {
                width: 50%;
            }
        }

        body.kc-css-system .kc-css-830258,
        body.kc-css-system .kc-css-830258 p {
            color: #000000;
            font-size: 20px;
        }

        body.kc-css-system .kc-css-489610 .kc_button {
            border-radius: 50px 50px 50px 50px;
        }

        body.kc-css-system .kc-css-445407 img {
            border-radius: 50px 50px 50px 50px;
        }

        body.kc-css-system .kc-css-111573 {
            background: #b5b5b5;
        }

        body.kc-css-system .kc-css-68989.kc_title,
        body.kc-css-system .kc-css-68989 .kc_title,
        body.kc-css-system .kc-css-68989 .kc_title a.kc_title_link {
            text-align: center;
        }

        body.kc-css-system .kc-css-323468 {
            background: #b5b5b5;
        }

        body.kc-css-system .kc-css-705636 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-705636 {
            text-align: center;
        }

        body.kc-css-system .kc-css-214503 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-214503 {
            text-align: center;
        }

        body.kc-css-system .kc-css-131193 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-131193 {
            text-align: center;
        }

        body.kc-css-system .kc-css-485187 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-485187 {
            text-align: center;
        }

        body.kc-css-system .kc-css-51076 i {
            color: #000000;
            font-size: 60px;
        }

        body.kc-css-system .kc-css-51076 {
            text-align: center;
        }

        body.kc-css-system .kc-css-941822,
        body.kc-css-system .kc-css-941822 p {
            font-size: 18px;
        }

        body.kc-css-system .kc-css-181972 img {
            border-top-right-radius: 50px;
            border-bottom-left-radius: 50px;
        }

        body.kc-css-system .kc-css-76504.kc_title,
        body.kc-css-system .kc-css-76504 .kc_title,
        body.kc-css-system .kc-css-76504 .kc_title a.kc_title_link {
            text-align: center;
        }

        body.kc-css-system .kc-css-566266,
        body.kc-css-system .kc-css-566266 p {
            font-size: 18px;
        }

        body.kc-css-system .kc-css-729958 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-75484 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-505003 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-790643 .content-desc {
            color: #000000;
        }

        body.kc-css-system .kc-css-196213 {
            text-align: center;
        }

        body.kc-css-system .kc-css-196213 img {
            border-top-right-radius: 50px;
            border-bottom-left-radius: 50px;
        }

        body.kc-css-system .kc-css-805483 .content-title {
            font-size: 30px;
            text-transform: capitalize;
        }

        body.kc-css-system .kc-css-805483 .content-position {
            font-size: 14px;
        }

        body.kc-css-system .kc-css-367951.kc_title,
        body.kc-css-system .kc-css-367951 .kc_title,
        body.kc-css-system .kc-css-367951 .kc_title a.kc_title_link {
            text-align: center;
        }

        body.kc-css-system .kc-css-363219,
        body.kc-css-system .kc-css-363219 p {
            font-size: 18px;
        }

        body.kc-css-system .kc-css-687258 .content-title {
            text-align: center;
        }

        body.kc-css-system .kc-css-687258 .content-position {
            text-align: center;
        }

        body.kc-css-system .kc-css-687258 .content-desc {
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
                                Scheduled Maintenance </h2>
                        </div>
                        <ol class="breadcrumb-list wow fadeInRight">
                            <li><a href="{{ route('home') }}">Home</a> &nbsp-&nbsp<a href="{{ route('services') }}">Services</a>&nbsp-&nbsp
                            <li class="active">Scheduled Maintenance</li>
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
                        <section class="kc-elm kc-css-111375 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-746442 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-565578 kc-title-wrap ">

                                                <h3 class="kc_title">Is Your Home and Office UPS in right condition?
                                                </h3>
                                            </div>
                                            <div class="kc-elm kc-css-554805" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-830258 kc_text_block">
                                                <p>Optimize battery performance and longevity with our regular
                                                    maintenance and inspection. Tasks include capacity testing,
                                                    voltage checks, and corrosion prevention. Trust us to keep your
                                                    batteries in peak condition.</p>
                                            </div>
                                            <div class="kc-elm kc-css-667460" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-489610">
                                                <a class="kc_button" href="https://www.batterysos.in/contact-us/" target="_self" title="Contact Us" onclick="">
                                                    Call Now <i class="fa-phone"></i> </a>
                                            </div>
                                            <div class="kc-elm kc-css-813576" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-775519 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-445407 kc_shortcode kc_single_image">

                                                <img decoding="async" src="./images/SM-1-500x300xc.jpg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-704437" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-111573 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-246904 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-514675" style="height: 50px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-68989 kc-title-wrap ">

                                                <h3 class="kc_title">How to Schedule Your Battery Service?</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-323468 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-167807 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-582665" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-705636 kc-icon-wrapper">
                                                <i class="et-phone"></i>
                                            </div>
                                            <div class="kc-elm kc-css-80629" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-930803 kc_text_block">
                                                <p style="text-align: center;">Access our convenient mobile app or
                                                    call us for easy scheduling, tracking, and communication.</p>
                                            </div>
                                            <div class="kc-elm kc-css-224975" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-92961 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-647814" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-214503 kc-icon-wrapper">
                                                <i class="sl-calender"></i>
                                            </div>
                                            <div class="kc-elm kc-css-906957" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-181246 kc_text_block">
                                                <p style="text-align: center;">Stay organized with our integrated
                                                    calendar feature, ensuring timely battery maintenance
                                                    appointments.</p>
                                            </div>
                                            <div class="kc-elm kc-css-879204" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-840604 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-751088" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-131193 kc-icon-wrapper">
                                                <i class="et-tools-2"></i>
                                            </div>
                                            <div class="kc-elm kc-css-335593" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-902472 kc_text_block">
                                                <p style="text-align: center;">Our skilled technicians use
                                                    specialized tools for professional battery maintenance and
                                                    repairs.</p>
                                            </div>
                                            <div class="kc-elm kc-css-363913" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-405428 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-170539" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-485187 kc-icon-wrapper">
                                                <i class="fa-clipboard-list"></i>
                                            </div>
                                            <div class="kc-elm kc-css-884014" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-784710 kc_text_block">
                                                <p style="text-align: center;">Thoroughly document battery details
                                                    and service history for comprehensive maintenance records.</p>
                                            </div>
                                            <div class="kc-elm kc-css-732614" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-2473 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-83149" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-51076 kc-icon-wrapper">
                                                <i class="fa-clipboard-check"></i>
                                            </div>
                                            <div class="kc-elm kc-css-914127" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-380314 kc_text_block">
                                                <p style="text-align: center;">Experience peace of mind knowing that
                                                    each task is completed and checked off for quality assurance.
                                                </p>
                                            </div>
                                            <div class="kc-elm kc-css-483304" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-519272 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-534588 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-697393" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-813146 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-441970 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-347163 kc-title-wrap ">

                                                <h3 class="kc_title">Scheduled Battery Service</h3>
                                            </div>
                                            <div class="kc-elm kc-css-113856" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-941822 kc_text_block">
                                                <p>Our scheduled maintenance service ensures your batteries stay in
                                                    peak condition. With <b>SOS Battery Xpert</b>, you can trust that your
                                                    batteries will always be ready when you need them. Don&#8217;t
                                                    let battery issues leave you stranded—let us take care of your
                                                    battery maintenance needs at home or office or vehicle, so you
                                                    can have peace of mind and uninterrupted power. Experience the
                                                    reliability and convenience of SOS Battery Xpert scheduled maintenance
                                                    for worry-free battery operation.</p>
                                            </div>
                                            <div class="kc-elm kc-css-256194" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-834143 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-181972 kc_shortcode kc_single_image">

                                                <img decoding="async" src="https://www.batterysos.in/wp-content/uploads/2023/06/SM2.jpg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-305469" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-689315 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-838278 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-694632" style="height: 50px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-76504 kc-title-wrap ">

                                                <h3 class="kc_title">Features of Our Scheduled Maintenance</h3>
                                            </div>
                                            <div class="kc-elm kc-css-799961" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-566266 kc_text_block">
                                                <p style="text-align: center;">Discover the key features of
                                                    SOS Battery Xpert&#8217;s Scheduled Maintenance Battery Service
                                                    designed to optimize your battery performance and reliability.
                                                </p>
                                            </div>
                                            <div class="kc-elm kc-css-340917" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-589374 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-590679 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-729958 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="et-clipboard"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Comprehensive Inspections</div>
                                                    <div class="content-desc">Our technicians conduct thorough
                                                        inspections to identify any potential issues or degradation
                                                        in your batteries, ensuring they are in optimal condition.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-75484 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-check-circle"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Battery Reconditioning</div>
                                                    <div class="content-desc">Our specialized reconditioning process
                                                        helps rejuvenate worn-out batteries, restoring their
                                                        performance and extending their overall lifespan.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-987602" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-346734 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-505003 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-battery-full"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Performance Optimization</div>
                                                    <div class="content-desc">SOS Battery Xpert fine-tunes your batteries
                                                        for optimal performance by implementing customized settings
                                                        and configurations tailored to your specific needs</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-790643 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-exclamation-triangle"></i>
                                                </div>
                                                <div class="box-right">
                                                    <div class="content-title">Corrosion Prevention</div>
                                                    <div class="content-desc">We employ effective corrosion
                                                        prevention techniques to safeguard your batteries from
                                                        corrosive elements, extending their lifespan and reducing
                                                        the risk of performance issues.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-466341" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-917772 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-425879 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-544711" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-534423 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-150698 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-196213 kc_shortcode kc_single_image">

                                                <img decoding="async" src="https://www.batterysos.in/wp-content/uploads/2023/06/Industrial-Battery-SM-450x500xc.jpeg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-155984" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-10714 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-805483 kc-feature-boxes kc-fb-layout-5">

                                                <div class="content-position">Safety Instructions</div>
                                                <div class="content-title">Comprehensive Battery Checkup and
                                                    Maintenance Schedule</div>
                                            </div>
                                            <div class="kc-elm kc-css-805197" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-963216 kc_text_block">
                                                <ul>
                                                    <li>Ensure proper ventilation in the area where battery
                                                        maintenance is conducted.</li>
                                                    <li><span style="font-style: inherit;">Keep a fire extinguisher
                                                            nearby in case of any fires.</span></li>
                                                    <li><span style="font-style: inherit;">Disconnect power sources
                                                            and remove any metallic jewellery before handling
                                                            batteries.</span></li>
                                                    <li>Use insulated tools and gloves when working with battery
                                                        terminals to avoid electric shock.</li>
                                                    <li>Strictly follow the manufacturer&#8217;s instructions for
                                                        battery maintenance and handling.</li>
                                                    <li>Regularly inspect batteries for leaks, cracks, or any signs
                                                        of damage.</li>
                                                    <li>In case of any doubts or concerns, consult a SOS Battery Xpert
                                                        technician for assistance.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-323666 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-866713 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-360801" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-367951 kc-title-wrap ">

                                                <h2 class="kc_title">Customer Testimonials</h2>
                                            </div>
                                            <div class="kc-elm kc-css-363219 kc_text_block">
                                                <p style="text-align: center;"><span style="text-align: center;">Here&#8217;s what our customers
                                                        have to say about our Scheduled Battery Maintenance!</span>
                                                </p>
                                            </div>
                                            <div class="kc-elm kc-css-774340" style="height: 0px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-687258 kc-testimo kc-testi-layout-2">

                                                <div class="content-title">Naveen Shankar</div>
                                                <div class="content-position">Facility Manager, Narasapura
                                                    Industrial Area</div>
                                                <div class="content-desc">Choosing SOS Battery Xpert for our battery
                                                    warehouse and office maintenance needs was a game-changer. Their
                                                    scheduled maintenance service has consistently kept our
                                                    batteries in peak condition, ensuring uninterrupted power for
                                                    our operations. The technicians are knowledgeable, efficient,
                                                    and provide excellent customer service. Thanks to SOS Battery Xpert, we
                                                    can rely on our batteries with confidence. Highly recommended!
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-551664" style="height: 20px; clear: both; width:100%;"></div>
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
