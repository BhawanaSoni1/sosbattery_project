@extends('layouts.app')
@section('canonical')
    <link rel="canonical" href="{{ url()->current() }}">
@endsection

@section('title', 'About us - SOS Battery Xpert')

@section('content')

    <style>
        .about-section {
            padding: 60px 0;
            background-color: #f9f9f9;
        }

        .about-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .about-heading h2 {
            font-size: 30px;
            font-weight: bold;
            color: #333;
        }

        .about-heading .text-accent-color {
            color: #d9534f;
        }

        .about-heading .sep {
            width: 50px;
            height: 4px;
            background-color: #d9534f;
            margin: 10px auto;
        }

        .about-images img {
            width: 100%;
            height: auto;
        }

        .panel-heading {
            background-color: #d9534f !important;
            color: #fff !important;
        }

        .panel-title a {
            display: block;
            color: #fff;
            text-decoration: none;
        }

        .icon-list {
            list-style: none;
            padding: 0;
        }

        .icon-list li {
            margin-bottom: 8px;
        }

        .icon-list i {
            color: #d9534f;
            margin-right: 8px;
        }

        .testimonial {
            background: #fff;
            padding: 15px;
            border-left: 5px solid #d9534f;
            margin-bottom: 15px;
        }

        .about-pp {
            font-size: 16px;
            line-height: 30px;
            margin-top: 5px;
            /* padding: 15px; */
        }
    </style>

    <!-- Featured Title -->
    <!--<div id="featured-title" class="clearfix featured-title-left">-->
    <!--    <div id="featured-title-inner" class="wprt-container clearfix">-->
    <!--        <div class="featured-title-inner-wrap">-->
    <!--            <div class="featured-title-heading-wrap">-->
    <!--                <h1 class="featured-title-heading">About Us</h1>-->
    <!--            </div>-->

    <!--            <div id="breadcrumbs">-->
    <!--                <div class="breadcrumbs-inner">-->
    <!--                    <div class="breadcrumb-trail"><a href="{{ route('home') }}" title="Home" rel="home" class="trail-begin">Home</a> <span class="sep"><i class="rt-icon-right-arrow12"></i></span> <span class="trail-end">About Us</span></div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="featured-title">
        <div class="container featured-title-inner">
            <div class="title-row">
                <h1>About Us</h1>
                <div class="breadcrumb-trail">
                    <a href="{{ route('home') }}">Home</a> <i class="glyphicon glyphicon-chevron-right"></i> <span>About Us</span>
                </div>
            </div>
        </div>
    </div>
    <!-- #featured-title -->

    <!-- Main Content -->
    <div id="main-content" class="site-main clearfix">
        <div id="content-wrap">
            <div id="site-content" class="site-content clearfix">
                <div id="inner-content" class="inner-content-wrap">
                    <div class="page-content">



                        <!-- ABOUT -->
                        <div class="row-about">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="wprt-spacer clearfix" data-desktop="83" data-mobi="60" data-smobi="60"></div>

                                        <div class="about-heading wprt-headings style-1 clearfix text-center">
                                            <h2>SOS Battery <span class="text-accent-color">Xpert</span> <br> Presented by <br> Yash Battery House, Udaipur</h2>
                                            <div class="sep"></div>
                                            {{-- <p class="sub-heading clearfix">We are on a mission to revolutionize the delivery of battery-related services across India. We have taken the first step in building a robust service infrastructure that is dedicated to India’s evolving energy needs,
                                                particularly the growing electric vehicle revolution. Our goal is to pave the way for a sustainable, efficient future, where quality battery services are accessible to everyone, everywhere.</p> --}}
                                        </div>
                                        <div class="wprt-spacer clearfix" data-desktop="45" data-mobi="40" data-smobi="40"></div>
                                    </div><!-- /.col-md-12 -->
                                </div><!-- /.row -->

                                <div class="row medium-gutters">
                                     <!-- Accordion Section -->
                                     <div class="col-md-6">
                                        <div class="content-box p-4" style=" padding: 15px; ">
                                            <h2 style="font-weight: bold;">SOS Battery <span class="text-accent-color" style="color: #d9534f;">Xpert</span></h2>
                                            <p style="line-height:30px;">
                                                We are on a mission to revolutionize the delivery of battery-related services across India by creating a seamless, reliable, and customer-centric experience. We have taken the first step in building a robust service infrastructure that is dedicated to India’s evolving energy needs, particularly the growing electric vehicle revolution, as well as the increasing demand for efficient power backup solutions in homes, businesses, and industries. Our goal is to pave the way for a sustainable, efficient future, where quality battery services—ranging from advanced EV solutions to high-performance inverter and UPS batteries—are accessible to everyone, everywhere, ensuring uninterrupted power and energy security across the nation.
                                            </p>
                                        </div>

                                        {{-- <div class="panel-group" id="accordion">

                                            <!-- Online UPS & Batteries -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse1">Online UPS &
                                                            Batteries</a>
                                                    </h4>
                                                </div>
                                                <div id="collapse1" class="panel-collapse collapse in">
                                                    <div class="panel-body">
                                                        <p>We provide high-quality Online UPS systems and batteries for homes and industries.
                                                        </p>
                                                        <ul class="icon-list">
                                                            <li><i class="fa fa-check-square-o"></i> UPS Brands: Emerson (Vertiv), APC, UTL,
                                                                Socomac</li>
                                                            <li><i class="fa fa-check-square-o"></i> Batteries: Exide (Power Safe, NXT+), Amaron
                                                                (Quanta)</li>
                                                            <li><i class="fa fa-check-square-o"></i> Golf Car Batteries: Trojan, Exide</li>
                                                            <li><i class="fa fa-check-square-o"></i> Automotive Batteries: Car, Two-Wheelers
                                                            </li>
                                                            <li><i class="fa fa-check-square-o"></i> Inverter Brands: Exide, Luminous, Microtek
                                                            </li>
                                                            <li><i class="fa fa-check-square-o"></i> All Types of Vehicle Insurance Available
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Collision Repair Excellence -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse2">Collision Repair
                                                            Excellence</a>
                                                    </h4>
                                                </div>
                                                <div id="collapse2" class="panel-collapse collapse">
                                                    <div class="panel-body">
                                                        <p>We diagnose and fix even the toughest vehicle issues, serving since 1992.</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Accreditation & Certifications -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse3">Accreditation &
                                                            Certifications</a>
                                                    </h4>
                                                </div>
                                                <div id="collapse3" class="panel-collapse collapse">
                                                    <div class="panel-body">
                                                        <p>Endorsed by local standards office, all work comes with a 12-month guarantee.</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Customer Testimonials -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapse4">Customer
                                                            Testimonials</a>
                                                    </h4>
                                                </div>
                                                <div id="collapse4" class="panel-collapse collapse">
                                                    <div class="panel-body">
                                                        <div class="testimonial">
                                                            <p><strong>Rajesh Kumar</strong> - "The best UPS service I’ve experienced! Highly
                                                                recommend!"</p>
                                                        </div>
                                                        <div class="testimonial">
                                                            <p><strong>Priya Sharma</strong> - "Amazing customer service and quick response
                                                                time!"</p>
                                                        </div>
                                                        <div class="testimonial">
                                                            <p><strong>Arvind Patel</strong> - "Great quality automotive batteries and excellent
                                                                service!"</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div> --}}
                                        <!-- /.panel-group -->
                                    </div><!-- /.col-md-6 -->

                                    <div class="col-md-6">
                                        <div class="wprt-images-grid" data-layout="slider" data-column="1" data-column2="1" data-column3="1" data-column4="1" data-gaph="0" data-gapv="0">
                                            <div id="images-wrap" class="cbp">
                                                <div class="cbp-item">
                                                    <div class="item-wrap">
                                                        <a class="zoom-popup" href="assets/images/about-us-5.jpeg">
                                                            <i class="rt-icon-zoom-in-2"></i></a>
                                                        <img src="assets/images/about-us-5.jpeg" alt="SOS Battery Xpert">
                                                    </div>
                                                </div><!-- /.cbp-item -->

                                                <div class="cbp-item">
                                                    <div class="item-wrap">
                                                        <a class="zoom-popup" href="assets/images/about-us-4.jpg">
                                                            <i class="rt-icon-zoom-in-2"></i></a>
                                                        <img src="assets/images/about-us-4.jpg" alt="SOS Battery Xpert">
                                                    </div>
                                                </div><!-- /.cbp-item -->
                                            </div>
                                        </div><!-- /.wprt-images-grid -->

                                        <div class="wprt-spacer clearfix" data-desktop="0" data-mobi="40" data-smobi="40"></div>
                                    </div><!-- /.col-md-6 -->



                                </div><!-- /.row -->

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="wprt-spacer clearfix" data-desktop="70" data-mobi="60" data-smobi="60"></div>
                                    </div><!-- /.col-md-12 -->
                                </div><!-- /.row -->
                            </div><!-- /.container -->
                        </div>
                        <!-- END ABOUT -->

                        <!-- ABOUT SECTION -->
                        <div class="row-about">
                            <div class="container">

                                <!-- Vision & Mission Section -->
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <div class="content-box p-4" style=" padding: 15px; ">
                                            <h3 class="text-accent-color" style="font-weight: bold;color: #d9534f;">Our Vision</h3>
                                            <p>
                                                To be the leading service provider for electric vehicles and all battery-related needs,
                                                known for our unwavering commitment to reliability, excellence, and innovation.
                                            </p>
                                            <h3 class="text-accent-color mt-4" style="font-weight: bold;color: #d9534f;">Our Mission</h3>
                                            <p>
                                                We aim to build lasting partnerships with our customers, founded on trust, respect, and shared values.
                                                Our mission is to continuously improve our services, providing the most reliable, efficient, and
                                                sustainable battery solutions.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="about-image">
                                            <img src="{{ asset('assets/images/about-us-1.jpg') }}" alt="Vision & Mission" class="img-fluid rounded shadow-lg">
                                        </div>
                                    </div>
                                </div>

                                <div class="row align-items-center" style=" margin-top: 80px; ">
                                    <!-- Left Side: Vision & Mission Content -->
                                    <div class="col-md-6">
                                        <div class="content-box p-4" style=" padding: 15px; ">
                                            <h3 class="text-accent-color" style="font-weight: bold;color: #d9534f;">For All Your Battery Problems, Help is Just a Call Away!</h3>
                                            <p class="about-pp">
                                                Our team of skilled technicians is equipped with state-of-the-art tools and expertise to provide quick and efficient jump-start assistance, no matter how challenging the situation. We recognize that battery emergencies can occur at any time, which is why
                                                our dedicated team is available 24/7, offering on-site assistance to minimize your downtime and maximize convenience.
                                            </p>
                                            <p class="about-pp">
                                                Beyond emergency services, we also offer scheduled maintenance programs designed to take proactive care of your battery’s health. Our comprehensive maintenance services include battery testing, cleaning, and preventative measures aimed at extending your
                                                battery’s lifespan and enhancing its performance. We are committed to environmentally responsible practices and provide battery recycling services to ensure the safe disposal and recycling of used batteries.</p>
                                            <p class="about-pp">
                                                In addition to jump-start assistance and maintenance, we also provide battery replacement services, ensuring that your vehicle or system is always powered efficiently. Whether you need a replacement due to age, performance decline, or damage, our
                                                technicians are ready to install a high-quality replacement battery, offering you peace of mind and reliability wherever you go.
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Right Side: Two Images Stacked -->
                                    <div class="col-md-6">
                                        <div class="d-flex flex-column gap-3">
                                            <img src="assets/images/about-us-3.jpg" alt="Vision & Mission" class="img-fluid rounded shadow-lg">
                                            <img src="assets/images/about-us-2.jpg" alt="Our Team" class="img-fluid rounded shadow-lg" style=" margin-top: 30px; ">
                                        </div>
                                    </div>
                                </div>


                                <!-- Service Section -->
                                <div class="row mt-5" style="margin-top: 50px">
                                    <div class="col-md-12 text-center">
                                        <h3 class="text-accent-color" style="font-weight: bold;color: #d9534f;">For All Your Battery Problems, Help is Just a Call Away!</h3>
                                        <p class="sub-heading" style=" font-size: 16px; margin-top: 16px; ">Our team of skilled technicians is equipped with state-of-the-art tools and expertise to provide quick and efficient jump-start assistance, no matter how challenging the situation.</p>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-md-4">
                                        <div class="service-box text-center p-3 shadow-sm rounded" style=" padding: 15px; ">
                                            <h4>24/7 Emergency Assistance</h4>
                                            <p>Our team is available round the clock to assist with battery-related emergencies and jump-start services.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="service-box text-center p-3 shadow-sm rounded" style=" padding: 15px; ">
                                            <h4>Battery Maintenance & Recycling</h4>
                                            <p>We provide comprehensive maintenance programs, including battery testing, cleaning, and recycling services.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="service-box text-center p-3 shadow-sm rounded" style=" padding: 15px; ">
                                            <h4>Battery Replacement Services</h4>
                                            <p>Need a new battery? Our experts provide high-quality replacements for electric vehicles and other systems.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="wprt-spacer clearfix" data-desktop="70" data-mobi="60" data-smobi="60"></div>
                            </div>
                        </div>

                        <!-- CSS Styling -->
                        <style>
                            .text-accent-color {
                                color: #ff6600;
                                /* Adjust color to match your theme */
                            }

                            .service-box {
                                background: #f9f9f9;
                                border-left: 5px solid #ff6600;
                                transition: 0.3s ease-in-out;
                            }

                            .service-box:hover {
                                background: #ff6600;
                                color: white;
                                transform: translateY(-5px);
                            }

                            .content-box {
                                background: #fff;
                                border-radius: 10px;
                                box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
                            }

                            .d-flex.flex-column.gap-3 img {
                                width: 100%;
                                height: auto;
                                max-height: 300px;
                                object-fit: cover;
                                border-radius: 10px;
                            }
                        </style>


                        <!-- ON DEMAND BATTERY SERVICE SECTION -->
                        <section class="container">
                            <div class="row">
                                <div class="col-md-12 text-center">
                                    <h2 class="heading" style="font-weight: bold; color: #d9534f;">ON DEMAND BATTERY SERVICE</h2>
                                    {{-- <p class="sub-heading" style=" color: #d9534f; font-weight: bold; " >Our Services</p> --}}
                                </div>
                                <div class="col-md-12 text-center">
                                    {{-- <h2 class="heading" style="font-weight: bold;">ON DEMAND BATTERY SERVICE</h2> --}}
                                    {{-- <p class="sub-heading" style=" color: #d9534f; font-weight: bold; " >Our Services</p> --}}
                                    <h3 class="heading" style="font-weight: bold; color: #d9534f;">Our Services</h3>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <p>
                                        At <strong>SOS Battery <span style="font-weight: bold; color: #d9534f;">Xpert</span> </strong>, we understand the frustration of dealing with a dead or malfunctioning battery, which is why we offer a comprehensive range of on-demand services to get you back on track swiftly and safely. Whether you need emergency
                                        jump-start assistance, roadside battery services, scheduled maintenance, or battery replacements, our skilled team is always ready to provide quick, reliable solutions tailored to your needs. We are committed to minimizing downtime and ensuring your
                                        battery-related needs are met promptly and efficiently.
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Solar Battery Service -->
                                <div class="col-md-6">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Solar Battery Service</h3>
                                        </div>
                                        <div class="panel-body">
                                            <p>
                                                We specialize in the maintenance, repair, and optimization of solar-powered battery systems.
                                                Our expert team ensures that your solar batteries function efficiently, providing reliable and
                                                sustainable energy for your home, business, or industrial needs. Whether it's regular maintenance,
                                                troubleshooting issues, or upgrading to a more efficient system, we’ve got you covered.
                                            </p>
                                            <ul>
                                                <li>Inspection and diagnostics of solar battery performance</li>
                                                <li>Battery replacement and capacity enhancement</li>
                                                <li>Regular maintenance to ensure longevity</li>
                                                <li>Efficient energy storage solutions</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Auto Electrical Works -->
                                <div class="col-md-6">
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Auto Electrical Works</h3>
                                        </div>
                                        <div class="panel-body">
                                            <p>
                                                Our auto electrical services cover a wide range of electrical components, ensuring your vehicle
                                                operates smoothly and efficiently. From diagnosing electrical faults to replacing critical components,
                                                our skilled technicians provide top-notch solutions tailored to your vehicle’s specific needs.
                                            </p>
                                            <ul>
                                                <li>Battery testing and replacement</li>
                                                <li>Starter motor and alternator repairs</li>
                                                <li>Wiring, fuses, and lighting system repairs</li>
                                                <li>ECU (Electronic Control Unit) diagnostics and repairs</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </section>

                        <!-- FACTS -->
                        <div class="row-facts bg-light-grey">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="wprt-spacer clearfix" data-desktop="55" data-mobi="50" data-smobi="50"></div>
                                    </div><!-- /.col-md-12 -->

                                    <div class="col-md-3">
                                        <div class="wprt-animation-block" data-animate="fadeInUpSmall" data-duration="1s" data-delay="0" data-position="80%">
                                            <div class="wprt-counter style-1 clearfix icon-top text-center">
                                                <div class="inner">
                                                    <div class="icon-wrap">
                                                        <div class="icon"><i class="as-icon-mechanic"></i></div>
                                                    </div>

                                                    <div class="text-wrap">
                                                        <div class="number-wrap font-heading">
                                                            <span class="prefix"></span><span class="number accent" data-speed="3000" data-to="320" data-inviewport="yes">320</span><span class="suffix"></span>
                                                        </div>

                                                        <div class="sep"></div>
                                                        <h3 class="heading">EXPERIENCED TECHNICIALS</h3>
                                                    </div>
                                                </div>
                                            </div><!-- /.wprt-counter -->
                                        </div><!-- /.wprt-animation-block -->

                                        <div class="wprt-spacer clearfix" data-desktop="0" data-mobi="35" data-smobi="35"></div>
                                    </div><!-- /.col-md-3 -->

                                    <div class="col-md-3">
                                        <div class="wprt-animation-block" data-animate="fadeInUpSmall" data-duration="1s" data-delay="0.15s" data-position="80%">
                                            <div class="wprt-counter style-1 clearfix icon-top text-center">
                                                <div class="inner">
                                                    <div class="icon-wrap">
                                                        <div class="icon"><i class="as-icon-key2"></i></div>
                                                    </div>

                                                    <div class="text-wrap">
                                                        <div class="number-wrap font-heading">
                                                            <span class="prefix"></span><span class="number accent" data-speed="3000" data-to="100" data-inviewport="yes">100</span><span class="suffix">%</span>
                                                        </div>

                                                        <div class="sep"></div>
                                                        <h3 class="heading">CUSTOMER SATISFACTION</h3>
                                                    </div>
                                                </div>
                                            </div><!-- /.wprt-counter -->
                                        </div><!-- /.wprt-animation-block -->

                                        <div class="wprt-spacer clearfix" data-desktop="0" data-mobi="35" data-smobi="35"></div>
                                    </div><!-- /.col-md-3 -->

                                    <div class="col-md-3">
                                        <div class="wprt-animation-block" data-animate="fadeInUpSmall" data-duration="1s" data-delay="0.3s" data-position="80%">
                                            <div class="wprt-counter style-1 clearfix icon-top text-center">
                                                <div class="inner">
                                                    <div class="icon-wrap">
                                                        <div class="icon"><i class="as-icon-inspection"></i></div>
                                                    </div>

                                                    <div class="text-wrap">
                                                        <div class="number-wrap font-heading">
                                                            <span class="prefix"></span><span class="number accent" data-speed="3000" data-to="9580" data-inviewport="yes">9580</span><span class="suffix"></span>
                                                        </div>

                                                        <div class="sep"></div>
                                                        <h3 class="heading">SUCCESSFUL INSTALLATIONS</h3>
                                                    </div>
                                                </div>
                                            </div><!-- /.wprt-counter -->
                                        </div><!-- /.wprt-animation-block -->

                                        <div class="wprt-spacer clearfix" data-desktop="0" data-mobi="35" data-smobi="35"></div>
                                    </div><!-- /.col-md-3 -->

                                    <div class="col-md-3">
                                        <div class="wprt-animation-block" data-animate="fadeInUpSmall" data-duration="1s" data-delay="0.45s" data-position="80%">
                                            <div class="wprt-counter style-1 clearfix icon-top text-center">
                                                <div class="inner">
                                                    <div class="icon-wrap">
                                                        <div class="icon"><i class="as-icon-diagnostic"></i></div>
                                                    </div>

                                                    <div class="text-wrap">
                                                        <div class="number-wrap font-heading">
                                                            <span class="prefix"></span><span class="number accent" data-speed="3000" data-to="140" data-inviewport="yes">140</span><span class="suffix">+</span>
                                                        </div>

                                                        <div class="sep"></div>
                                                        <h3 class="heading">INDUSTRY RECOGNITIONS</h3>
                                                    </div>
                                                </div>
                                            </div><!-- /.wprt-counter -->
                                        </div><!-- /.wprt-animation-block -->
                                    </div><!-- /.col-md-3 -->

                                    <div class="col-md-12">
                                        <div class="wprt-spacer clearfix" data-desktop="60" data-mobi="50" data-smobi="50"></div>
                                    </div><!-- /.col-md-12 -->
                                </div><!-- /.row -->
                            </div><!-- /.container -->
                        </div>
                        <!-- END FACTS 1 -->

                        <!-- PROMOTION -->
                        @include('promotion_footer')
                        <!-- END PROMOTION -->

                        <!-- TEAM -->
                        {{-- <div class="row-team">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="wprt-spacer clearfix" data-desktop="83" data-mobi="60" data-smobi="60"></div>

                                        <div class="wprt-headings style-1 clearfix text-center">
                                            <h2 class="heading clearfix">CERTIFIED TECHNICIANS</h2>
                                            <div class="sep clearfix"></div>
                                            <p class="sub-heading clearfix">Our professionals will perform diagnostic tests, fluid flush and fills, engine replacement, oil changes, and total vehicle overhauls.</p>
                                        </div><!-- /.wprt-headings -->

                                        <div class="wprt-spacer clearfix" data-desktop="45" data-mobi="40" data-smobi="40"></div>

                                        <div class="wprt-team has-shadow bullet-circle has-bullets" data-auto="false" data-column="4" data-column2="2" data-column3="1" data-gap="30">
                                            <div class="owl-carousel owl-theme">
                                                <div class="team-item clearfix">
                                                    <div class="inner">
                                                        <div class="thumb">
                                                            <img src="assets/img/team/member-1-303x363.jpg" alt="SOS Battery Xpert">
                                                            <ul class="socials clearfix">
                                                                <li class="twitter"><a href="#"><i class="rt-icon-twitter"></i></a></li>
                                                                <li class="facebook"><a href="#"><i class="rt-icon-facebook"></i></a></li>
                                                                <li class="linkedin"><a href="#"><i class="rt-icon-linkedin"></i></a></li>
                                                            </ul>
                                                        </div><!-- /.thumb -->

                                                        <div class="text-wrap">
                                                            <h4 class="name">BARBARA MCLAREN</h4>
                                                            <div class="position">MARKETING MANAGER</div>
                                                        </div>
                                                    </div>
                                                </div><!-- /.team-item -->

                                                <div class="team-item clearfix">
                                                    <div class="inner">
                                                        <div class="thumb">
                                                            <img src="assets/img/team/member-2-303x363.jpg" alt="SOS Battery Xpert">
                                                            <ul class="socials clearfix">
                                                                <li class="twitter"><a href="#"><i class="rt-icon-twitter"></i></a></li>
                                                                <li class="facebook"><a href="#"><i class="rt-icon-facebook"></i></a></li>
                                                                <li class="linkedin"><a href="#"><i class="rt-icon-linkedin"></i></a></li>
                                                            </ul>
                                                        </div><!-- /.thumb -->

                                                        <div class="text-wrap">
                                                            <h4 class="name">BARBARA MCLAREN</h4>
                                                            <div class="position">MARKETING MANAGER</div>
                                                        </div>
                                                    </div>
                                                </div><!-- /.team-item -->

                                                <div class="team-item clearfix">
                                                    <div class="inner">
                                                        <div class="thumb">
                                                            <img src="assets/img/team/member-3-303x363.jpg" alt="SOS Battery Xpert">
                                                            <ul class="socials clearfix">
                                                                <li class="twitter"><a href="#"><i class="rt-icon-twitter"></i></a></li>
                                                                <li class="facebook"><a href="#"><i class="rt-icon-facebook"></i></a></li>
                                                                <li class="linkedin"><a href="#"><i class="rt-icon-linkedin"></i></a></li>
                                                            </ul>
                                                        </div><!-- /.thumb -->

                                                        <div class="text-wrap">
                                                            <h4 class="name">BARBARA MCLAREN</h4>
                                                            <div class="position">MARKETING MANAGER</div>
                                                        </div>
                                                    </div>
                                                </div><!-- /.team-item -->

                                                <div class="team-item clearfix">
                                                    <div class="inner">
                                                        <div class="thumb">
                                                            <img src="assets/img/team/member-4-303x363.jpg" alt="SOS Battery Xpert">
                                                            <ul class="socials clearfix">
                                                                <li class="twitter"><a href="#"><i class="rt-icon-twitter"></i></a></li>
                                                                <li class="facebook"><a href="#"><i class="rt-icon-facebook"></i></a></li>
                                                                <li class="linkedin"><a href="#"><i class="rt-icon-linkedin"></i></a></li>
                                                            </ul>
                                                        </div><!-- /.thumb -->

                                                        <div class="text-wrap">
                                                            <h4 class="name">BARBARA MCLAREN</h4>
                                                            <div class="position">MARKETING MANAGER</div>
                                                        </div>
                                                    </div>
                                                </div><!-- /.team-item -->

                                                <div class="team-item clearfix">
                                                    <div class="inner">
                                                        <div class="thumb">
                                                            <img src="assets/img/team/member-1-303x363.jpg" alt="SOS Battery Xpert">
                                                            <ul class="socials clearfix">
                                                                <li class="twitter"><a href="#"><i class="rt-icon-twitter"></i></a></li>
                                                                <li class="facebook"><a href="#"><i class="rt-icon-facebook"></i></a></li>
                                                                <li class="linkedin"><a href="#"><i class="rt-icon-linkedin"></i></a></li>
                                                            </ul>
                                                        </div><!-- /.thumb -->

                                                        <div class="text-wrap">
                                                            <h4 class="name">BARBARA MCLAREN</h4>
                                                            <div class="position">MARKETING MANAGER</div>
                                                        </div>
                                                    </div>
                                                </div><!-- /.team-item -->

                                                <div class="team-item clearfix">
                                                    <div class="inner">
                                                        <div class="thumb">
                                                            <img src="assets/img/team/member-2-303x363.jpg" alt="SOS Battery Xpert">
                                                            <ul class="socials clearfix">
                                                                <li class="twitter"><a href="#"><i class="rt-icon-twitter"></i></a></li>
                                                                <li class="facebook"><a href="#"><i class="rt-icon-facebook"></i></a></li>
                                                                <li class="linkedin"><a href="#"><i class="rt-icon-linkedin"></i></a></li>
                                                            </ul>
                                                        </div><!-- /.thumb -->

                                                        <div class="text-wrap">
                                                            <h4 class="name">BARBARA MCLAREN</h4>
                                                            <div class="position">MARKETING MANAGER</div>
                                                        </div>
                                                    </div>
                                                </div><!-- /.team-item -->

                                                <div class="team-item clearfix">
                                                    <div class="inner">
                                                        <div class="thumb">
                                                            <img src="assets/img/team/member-3-303x363.jpg" alt="SOS Battery Xpert">
                                                            <ul class="socials clearfix">
                                                                <li class="twitter"><a href="#"><i class="rt-icon-twitter"></i></a></li>
                                                                <li class="facebook"><a href="#"><i class="rt-icon-facebook"></i></a></li>
                                                                <li class="linkedin"><a href="#"><i class="rt-icon-linkedin"></i></a></li>
                                                            </ul>
                                                        </div><!-- /.thumb -->

                                                        <div class="text-wrap">
                                                            <h4 class="name">BARBARA MCLAREN</h4>
                                                            <div class="position">MARKETING MANAGER</div>
                                                        </div>
                                                    </div>
                                                </div><!-- /.team-item -->

                                                <div class="team-item clearfix">
                                                    <div class="inner">
                                                        <div class="thumb">
                                                            <img src="assets/img/team/member-4-303x363.jpg" alt="SOS Battery Xpert">
                                                            <ul class="socials clearfix">
                                                                <li class="twitter"><a href="#"><i class="rt-icon-twitter"></i></a></li>
                                                                <li class="facebook"><a href="#"><i class="rt-icon-facebook"></i></a></li>
                                                                <li class="linkedin"><a href="#"><i class="rt-icon-linkedin"></i></a></li>
                                                            </ul>
                                                        </div><!-- /.thumb -->

                                                        <div class="text-wrap">
                                                            <h4 class="name">BARBARA MCLAREN</h4>
                                                            <div class="position">MARKETING MANAGER</div>
                                                        </div>
                                                    </div>
                                                </div><!-- /.team-item -->

                                                <div class="team-item clearfix">
                                                    <div class="inner">
                                                        <div class="thumb">
                                                            <img src="assets/img/team/member-1-303x363.jpg" alt="SOS Battery Xpert">
                                                            <ul class="socials clearfix">
                                                                <li class="twitter"><a href="#"><i class="rt-icon-twitter"></i></a></li>
                                                                <li class="facebook"><a href="#"><i class="rt-icon-facebook"></i></a></li>
                                                                <li class="linkedin"><a href="#"><i class="rt-icon-linkedin"></i></a></li>
                                                            </ul>
                                                        </div><!-- /.thumb -->

                                                        <div class="text-wrap">
                                                            <h4 class="name">BARBARA MCLAREN</h4>
                                                            <div class="position">MARKETING MANAGER</div>
                                                        </div>
                                                    </div>
                                                </div><!-- /.team-item -->
                                            </div>
                                        </div><!-- /.wprt-team -->

                                        <div class="wprt-spacer clearfix" data-desktop="70" data-mobi="40" data-smobi="40"></div>
                                    </div><!-- /.col-md-12 -->
                                </div><!-- /.row -->
                            </div><!-- /.container -->
                        </div> --}}
                        <!-- END TEAM -->
                    </div><!-- /.page-content -->
                </div><!-- /#inner-content -->
            </div><!-- /#site-content -->
        </div><!-- /#content-wrap -->
    </div><!-- /#main-content -->

@endsection
