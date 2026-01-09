@extends('layouts.app')
@section('title', 'Roadside Battery Assistance - SOS Battery Xpert')
@section('body-class', 'page-template-default page page-id-13 page-child parent-pageid-11 wp-custom-logo kingcomposer kc-css-system')

@section('content')

<style type="text/css" id="kc-css-render">
    @media only screen and (min-width:1000px) and (max-width:5000px) {
        body.kc-css-system .kc-css-604107 {
            width: 50%;
        }

        body.kc-css-system .kc-css-446048 {
            width: 50%;
        }

        body.kc-css-system .kc-css-25100 {
            width: 20%;
        }

        body.kc-css-system .kc-css-147493 {
            width: 20%;
        }

        body.kc-css-system .kc-css-398351 {
            width: 20%;
        }

        body.kc-css-system .kc-css-867630 {
            width: 20%;
        }

        body.kc-css-system .kc-css-518109 {
            width: 20%;
        }

        body.kc-css-system .kc-css-445457 {
            width: 50%;
        }

        body.kc-css-system .kc-css-565884 {
            width: 50%;
        }

        body.kc-css-system .kc-css-431277 {
            width: 50%;
        }

        body.kc-css-system .kc-css-756428 {
            width: 50%;
        }

        body.kc-css-system .kc-css-822753 {
            width: 50%;
        }

        body.kc-css-system .kc-css-594582 {
            width: 50%;
        }
    }

    body.kc-css-system .kc-css-126917,
    body.kc-css-system .kc-css-126917 p {
        font-size: 20px;
    }

    body.kc-css-system .kc-css-5917 .kc_button {
        border-radius: 50px 50px 50px 50px;
    }

    body.kc-css-system .kc-css-169268 {
        text-align: center;
    }

    body.kc-css-system .kc-css-169268 img {
        border-radius: 50px 50px 50px 50px;
    }

    body.kc-css-system .kc-css-201817 {
        background: #b5b5b5;
    }

    body.kc-css-system .kc-css-444092.kc_title,
    body.kc-css-system .kc-css-444092 .kc_title,
    body.kc-css-system .kc-css-444092 .kc_title a.kc_title_link {
        text-align: center;
    }

    body.kc-css-system .kc-css-73428 {
        background: #b5b5b5;
    }

    body.kc-css-system .kc-css-235707 i {
        color: #000000;
        font-size: 60px;
    }

    body.kc-css-system .kc-css-235707 {
        text-align: center;
    }

    body.kc-css-system .kc-css-358298 i {
        color: #000000;
        font-size: 60px;
    }

    body.kc-css-system .kc-css-358298 {
        text-align: center;
    }

    body.kc-css-system .kc-css-480786 i {
        color: #000000;
        font-size: 60px;
    }

    body.kc-css-system .kc-css-480786 {
        text-align: center;
    }

    body.kc-css-system .kc-css-867651 i {
        color: #000000;
        font-size: 60px;
    }

    body.kc-css-system .kc-css-867651 {
        text-align: center;
    }

    body.kc-css-system .kc-css-643901 i {
        color: #000000;
        font-size: 60px;
    }

    body.kc-css-system .kc-css-643901 {
        text-align: center;
    }

    body.kc-css-system .kc-css-62794,
    body.kc-css-system .kc-css-62794 p {
        font-size: 18px;
    }

    body.kc-css-system .kc-css-778785 {
        text-align: center;
    }

    body.kc-css-system .kc-css-778785 img {
        border-top-right-radius: 50px;
        border-bottom-left-radius: 50px;
    }

    body.kc-css-system .kc-css-849814.kc_title,
    body.kc-css-system .kc-css-849814 .kc_title,
    body.kc-css-system .kc-css-849814 .kc_title a.kc_title_link {
        text-align: center;
    }

    body.kc-css-system .kc-css-210309,
    body.kc-css-system .kc-css-210309 p {
        font-size: 18px;
    }

    .kc-css-530136 .kc_column {
        padding-left: 50px;
        padding-right: 50px;
    }

    .kc-css-530136>.kc-wrap-columns {
        margin-left: -50px;
        margin-right: -50px;
        width: calc(100% + 100px);
    }

    body.kc-css-system .kc-css-239648 .content-position {
        color: #000000;
    }

    body.kc-css-system .kc-css-239648 .content-desc {
        color: #000000;
    }

    body.kc-css-system .kc-css-239648 .content-icon i {
        color: #000000;
    }

    body.kc-css-system .kc-css-103196 .content-position {
        color: #000000;
    }

    body.kc-css-system .kc-css-103196 .content-desc {
        color: #000000;
    }

    body.kc-css-system .kc-css-103196 .content-icon i {
        color: #000000;
    }

    body.kc-css-system .kc-css-303659 .content-position {
        color: #000000;
    }

    body.kc-css-system .kc-css-303659 .content-desc {
        color: #000000;
    }

    body.kc-css-system .kc-css-303659 .content-icon i {
        color: #000000;
    }

    body.kc-css-system .kc-css-74117 .content-desc {
        color: #000000;
    }

    body.kc-css-system .kc-css-74117 .content-icon i {
        color: #000000;
    }

    body.kc-css-system .kc-css-716307 {
        text-align: center;
    }

    body.kc-css-system .kc-css-716307 img {
        border-top-left-radius: 50px;
        border-bottom-right-radius: 50px;
    }

    body.kc-css-system .kc-css-77408 .content-title {
        font-size: 30px;
        text-transform: capitalize;
    }

    body.kc-css-system .kc-css-77408 .content-position {
        font-size: 14px;
    }

    body.kc-css-system .kc-css-991672.kc_title,
    body.kc-css-system .kc-css-991672 .kc_title,
    body.kc-css-system .kc-css-991672 .kc_title a.kc_title_link {
        text-align: center;
    }

    body.kc-css-system .kc-css-272162,
    body.kc-css-system .kc-css-272162 p {
        font-size: 18px;
    }

    body.kc-css-system .kc-css-262872 .content-title {
        text-align: center;
    }

    body.kc-css-system .kc-css-262872 .content-position {
        text-align: center;
    }

    body.kc-css-system .kc-css-262872 .content-desc {
        text-align: center;
    }

    body.kc-css-system .kc-css-262872 {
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
                            Roadside Battery Assistance </h2>
                    </div>
                    <ol class="breadcrumb-list wow fadeInRight">
                        <li><a href="{{ route('home') }}">Home</a> &nbsp-&nbsp<a href="{{ route('services') }}">Services</a>&nbsp-&nbsp
                        <li class="active">Roadside Battery Assistance</li>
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
                    <section class="kc-elm kc-css-110019 kc_row">
                        <div class="kc-row-container  kc-container">
                            <div class="kc-wrap-columns">
                                <div class="kc-elm kc-css-604107 kc_col-sm-6 kc_column kc_col-sm-6">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-991653 kc-title-wrap ">

                                            <h3 class="kc_title">Vehicle Breakdown?
                                                Is Battery the Issue?</h3>
                                        </div>
                                        <div class="kc-elm kc-css-879792"
                                            style="height: 20px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-126917 kc_text_block">
                                            <p>Get Roadside Battery Assistance Service within 30 mins. Contact
                                                our Technical support to troubleshoot the cause and our
                                                technician will get you back on road in no time!</p>
                                        </div>
                                        <div class="kc-elm kc-css-174605"
                                            style="height: 20px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-5917">
                                            <a class="kc_button" href="#" onclick="">
                                                Call Now <i class="fa-phone"></i> </a>
                                        </div>
                                        <div class="kc-elm kc-css-369103"
                                            style="height: 50px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                                <div class="kc-elm kc-css-446048 kc_col-sm-6 kc_column kc_col-sm-6">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-169268 kc_shortcode kc_single_image">

                                            <img decoding="async"
                                                src="https://www.batterysos.in/wp-content/uploads/2023/06/RSA-Primary-Image-500x300xc.jpeg"
                                                class="" alt="" />
                                        </div>
                                        <div class="kc-elm kc-css-214088"
                                            style="height: 50px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section data-kc-fullwidth="row" class="kc-elm kc-css-201817 kc_row">
                        <div class="kc-row-container  kc-container">
                            <div class="kc-wrap-columns">
                                <div class="kc-elm kc-css-788449 kc_col-sm-12 kc_column kc_col-sm-12">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-152481"
                                            style="height: 50px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-444092 kc-title-wrap ">

                                            <h3 class="kc_title">How we do it?</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section data-kc-fullwidth="row" class="kc-elm kc-css-73428 kc_row">
                        <div class="kc-row-container  kc-container">
                            <div class="kc-wrap-columns">
                                <div class="kc-elm kc-css-25100 kc_col-of-5 kc_column kc_col-of-5">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-948397"
                                            style="height: 30px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-235707 kc-icon-wrapper">
                                            <i class="sl-call-out"></i>
                                        </div>
                                        <div class="kc-elm kc-css-297141"
                                            style="height: 10px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-768260 kc_text_block">
                                            <p style="text-align: center;">Call for Professional help after
                                                confirming battery issue for breakdown</p>
                                        </div>
                                        <div class="kc-elm kc-css-236231"
                                            style="height: 30px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                                <div class="kc-elm kc-css-147493 kc_col-of-5 kc_column kc_col-of-5">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-226969"
                                            style="height: 30px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-358298 kc-icon-wrapper">
                                            <i class="sl-earphones-alt"></i>
                                        </div>
                                        <div class="kc-elm kc-css-285403"
                                            style="height: 10px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-454545 kc_text_block">
                                            <p style="text-align: center;">Get Technical Support from Expert
                                                Professional and request RSA. </p>
                                        </div>
                                        <div class="kc-elm kc-css-477518"
                                            style="height: 30px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                                <div class="kc-elm kc-css-398351 kc_col-of-5 kc_column kc_col-of-5">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-611526"
                                            style="height: 30px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-480786 kc-icon-wrapper">
                                            <i class="fa-truck"></i>
                                        </div>
                                        <div class="kc-elm kc-css-450737"
                                            style="height: 10px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-615163 kc_text_block">
                                            <p style="text-align: center;">Battery Technician will arrive at the
                                                Breakdown location and troubleshoot.</p>
                                        </div>
                                        <div class="kc-elm kc-css-789200"
                                            style="height: 50px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                                <div class="kc-elm kc-css-867630 kc_col-of-5 kc_column kc_col-of-5">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-907921"
                                            style="height: 30px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-867651 kc-icon-wrapper">
                                            <i class="et-tools-2"></i>
                                        </div>
                                        <div class="kc-elm kc-css-925158"
                                            style="height: 10px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-355036 kc_text_block">
                                            <p style="text-align: center;">Our trained technician will repair
                                                the issue and get vehicle back on road. </p>
                                        </div>
                                        <div class="kc-elm kc-css-314548"
                                            style="height: 30px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                                <div class="kc-elm kc-css-518109 kc_col-of-5 kc_column kc_col-of-5">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-349093"
                                            style="height: 30px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-643901 kc-icon-wrapper">
                                            <i class="fa-road"></i>
                                        </div>
                                        <div class="kc-elm kc-css-838745"
                                            style="height: 10px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-314801 kc_text_block">
                                            <p style="text-align: center;">Get back on the road in no time. help
                                                is always a call away!</p>
                                        </div>
                                        <div class="kc-elm kc-css-104528"
                                            style="height: 30px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="kc-elm kc-css-298730 kc_row">
                        <div class="kc-row-container  kc-container">
                            <div class="kc-wrap-columns">
                                <div class="kc-elm kc-css-419113 kc_col-sm-12 kc_column kc_col-sm-12">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-835791"
                                            style="height: 50px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="kc-elm kc-css-293067 kc_row">
                        <div class="kc-row-container  kc-container">
                            <div class="kc-wrap-columns">
                                <div class="kc-elm kc-css-445457 kc_col-sm-6 kc_column kc_col-sm-6">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-307125 kc-title-wrap ">

                                            <h3 class="kc_title">Roadside 24x7 battery Related Assistance</h3>
                                        </div>
                                        <div class="kc-elm kc-css-830962"
                                            style="height: 20px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-62794 kc_text_block">
                                            <p>Dealing with a dead car battery can be frustrating and
                                                inconvenient, especially when you&#8217;re stranded on the side
                                                of the road. Fortunately, <b>SOS Battery Xpert</b> roadside battery
                                                assistance services are available to provide quick and efficient
                                                help to get you back on track. Help is just a call away. Call us
                                                tor technical support, if we can&#8217;t solve it, our
                                                technician will reach your location within 30 minutes. </p>
                                        </div>
                                        <div class="kc-elm kc-css-563825"
                                            style="height: 20px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                                <div class="kc-elm kc-css-565884 kc_col-sm-6 kc_column kc_col-sm-6">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-778785 kc_shortcode kc_single_image">

                                            <img decoding="async"
                                                src="https://www.batterysos.in/wp-content/uploads/2023/06/RSA2.jpg"
                                                class="" alt="" />
                                        </div>
                                        <div class="kc-elm kc-css-428468"
                                            style="height: 20px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="kc-elm kc-css-643359 kc_row">
                        <div class="kc-row-container  kc-container">
                            <div class="kc-wrap-columns">
                                <div class="kc-elm kc-css-871081 kc_col-sm-12 kc_column kc_col-sm-12">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-784761"
                                            style="height: 50px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-849814 kc-title-wrap ">

                                            <h1 class="kc_title">We have got you Covered!</h1>
                                        </div>
                                        <div class="kc-elm kc-css-120785"
                                            style="height: 20px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-210309 kc_text_block">
                                            <p style="text-align: center;">Do not worry if your vehicle breaks
                                                down because of Battery issues. We are just minutes away, all it
                                                takes is one call. Get to know our service features!</p>
                                        </div>
                                        <div class="kc-elm kc-css-136633"
                                            style="height: 40px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="kc-elm kc-css-530136 kc_row">
                        <div class="kc-row-container  kc-container">
                            <div class="kc-wrap-columns">
                                <div class="kc-elm kc-css-431277 kc_col-sm-6 kc_column kc_col-sm-6">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-239648 kc-feature-boxes kc-fb-layout-3">

                                            <div class="content-icon"><i class="sl-earphones-alt"></i></div>
                                            <div class="box-right">
                                                <div class="content-title">24x7 Tollfree Technical Helpline
                                                </div>
                                                <div class="content-desc">Our toll-free technical helpline
                                                    operates 24 hours a day, 7 days a week, ensuring that
                                                    assistance is just a phone call away, day or night. </div>
                                            </div>
                                        </div>
                                        <div class="kc-elm kc-css-103196 kc-feature-boxes kc-fb-layout-3">

                                            <div class="content-icon"><i class="et-caution"></i></div>
                                            <div class="box-right">
                                                <div class="content-title">Jump Start Assistance</div>
                                                <div class="content-desc">Get Jumpstart service with high
                                                    quality cables to recover from a drained out battery. </div>
                                            </div>
                                        </div>
                                        <div class="kc-elm kc-css-653387"
                                            style="height: 40px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                                <div class="kc-elm kc-css-756428 kc_col-sm-6 kc_column kc_col-sm-6">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-303659 kc-feature-boxes kc-fb-layout-3">

                                            <div class="content-icon"><i class="sl-location-pin"></i></div>
                                            <div class="box-right">
                                                <div class="content-title">Onsite Battery Testing</div>
                                                <div class="content-desc">Our technicians come equipped with
                                                    state-of-the-art battery testing equipment to accurately
                                                    diagnose the condition of your battery on-site.</div>
                                            </div>
                                        </div>
                                        <div class="kc-elm kc-css-74117 kc-feature-boxes kc-fb-layout-3">

                                            <div class="content-icon"><i class="fa-retweet"></i></div>
                                            <div class="box-right">
                                                <div class="content-title">Battery Replacement</div>
                                                <div class="content-desc">We offer a selection of high-quality
                                                    batteries that meet the specific requirements of your
                                                    vehicle.</div>
                                            </div>
                                        </div>
                                        <div class="kc-elm kc-css-618565"
                                            style="height: 40px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="kc-elm kc-css-126148 kc_row">
                        <div class="kc-row-container  kc-container">
                            <div class="kc-wrap-columns">
                                <div class="kc-elm kc-css-496321 kc_col-sm-12 kc_column kc_col-sm-12">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-851212"
                                            style="height: 20px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="kc-elm kc-css-828427 kc_row">
                        <div class="kc-row-container  kc-container">
                            <div class="kc-wrap-columns">
                                <div class="kc-elm kc-css-822753 kc_col-sm-6 kc_column kc_col-sm-6">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-716307 kc_shortcode kc_single_image">

                                            <img decoding="async"
                                                src="https://www.batterysos.in/wp-content/uploads/2023/06/RSA-Instructions-500x500xc.jpg"
                                                class="" alt="" />
                                        </div>
                                        <div class="kc-elm kc-css-563424"
                                            style="height: 20px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                                <div class="kc-elm kc-css-594582 kc_col-sm-6 kc_column kc_col-sm-6">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-77408 kc-feature-boxes kc-fb-layout-5">

                                            <div class="content-position">Safety Instructions</div>
                                            <div class="content-title">Emergency Jumpstart and Replacement
                                                Battery</div>
                                        </div>
                                        <div class="kc-elm kc-css-344526 kc_text_block">
                                            <ul>
                                                <li>It is recommended to leave the vehicle ON for at least 30
                                                    minutes.</li>
                                                <li>It is advisable to drive the vehicle for 10-15 kilometres
                                                    after a jumpstart.<br />Jumpstarting may not work if the
                                                    battery cells are severely weakened. </li>
                                                <li>We offer battery recharging support at an additional cost of
                                                    Rs. 250.</li>
                                                <li>If the battery problem persists even after recharging, it
                                                    may be necessary to replace the battery.</li>
                                                <li>Please note that our pricing model is dynamic and varies
                                                    depending on the time of service</li>
                                                <li>All spares, consumables, and applicable taxes will be
                                                    charged separately.</li>
                                            </ul>
                                        </div>
                                        <div class="kc-elm kc-css-468124"
                                            style="height: 20px; clear: both; width:100%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section data-kc-fullwidth="row" class="kc-elm kc-css-668796 kc_row">
                        <div class="kc-row-container  kc-container">
                            <div class="kc-wrap-columns">
                                <div class="kc-elm kc-css-856483 kc_col-sm-12 kc_column kc_col-sm-12">
                                    <div class="kc-col-container">
                                        <div class="kc-elm kc-css-707722"
                                            style="height: 20px; clear: both; width:100%;"></div>
                                        <div class="kc-elm kc-css-991672 kc-title-wrap ">

                                            <h2 class="kc_title">Customer Testimonials</h2>
                                        </div>
                                        <div class="kc-elm kc-css-272162 kc_text_block">
                                            <p style="text-align: center;">Here&#8217;s what our customers have
                                                to say about us!</p>
                                        </div>
                                        <div class="kc-elm kc-css-262872 kc-testimo kc-testi-layout-2">

                                            <div class="content-title">Sagar</div>
                                            <div class="content-position">Travel Enthusiast</div>
                                            <div class="content-desc">SOS Battery Xpert came to my rescue when my
                                                motorcycle's battery died in the middle of nowhere. Their prompt
                                                and professional service got me back on the road in no time. The
                                                technician was knowledgeable, friendly, and had the right tools
                                                to fix the issue efficiently. I'm grateful for their reliable
                                                assistance, making them my go-to choice for any future battery
                                                problems. Highly recommended!</div>
                                        </div>
                                        <div class="kc-elm kc-css-858394"
                                            style="height: 20px; clear: both; width:100%;"></div>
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

                                <a href="https://api.whatsapp.com/send?phone=917340066655&#038;text=Hello%20SOS Battery Xpert%2C%20need%20some%20assistance%20over%20here!"
                                    class="contact-info">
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
