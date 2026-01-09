@extends('layouts.app')
@section('canonical')
    <link rel="canonical" href="{{ url()->current() }}">
@endsection



@section('title', 'Battery Services in Udaipur & Kota | Inverter, Car, UPS & More | SOS Battery Xpert')

@section('meta')
<meta name="description" content="Get car battery, inverter battery, UPS battery services in Udaipur & Kota. Fast delivery, installation, Amaron, Exide, Luminous batteries available.">
<meta name="keywords" content="Battery Services Udaipur, Car Battery Replacement Udaipur, Inverter Battery Services Kota, UPS Battery Udaipur, Battery Installation Udaipur, Emergency Battery Support Kota, Battery Dealers Udaipur, Amaron Battery Service Udaipur, Exide Battery Kota">
<meta name="author" content="SOS Battery Xpert">
@endsection

@push('meta')
<meta name="robots" content="index, follow">
@endpush



@section('content')
    <style>
        /* Ensure all columns align properly */
        .services-row {
            display: flex;
            flex-wrap: wrap;
        }

        .services-col {
            display: flex;
            flex-direction: column;
        }

        /* Make all cards the same height */
        .panel {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        /* Make the description flexible */
        .desc {
            flex-grow: 1;
        }

        /* Ensure button is at the bottom and centered */
        .panel-body {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            align-items: center;
            /* Center the button */
        }

        /* Adjust button width and center it */
        .btn-bottom {
            margin-top: auto;
            width: auto;
            min-width: 120px;
            display: inline-block;
        }
    </style>
    <!-- Featured Title -->
    <!--<div id="featured-title" class="clearfix featured-title-left">-->
    <!--    <div id="featured-title-inner" class="wprt-container clearfix">-->
    <!--        <div class="featured-title-inner-wrap">-->
    <!--            <div class="featured-title-heading-wrap">-->
    <!--                <h1 class="featured-title-heading">Services We Offer</h1>-->
    <!--            </div>-->

    <!--            <div id="breadcrumbs">-->
    <!--                <div class="breadcrumbs-inner">-->
    <!--                    <div class="breadcrumb-trail"><a href="{{ route('home') }}" title="Home" rel="home" class="trail-begin">Home</a> <span class="sep"><i class="rt-icon-right-arrow12"></i></span> <span class="trail-end">Services</span></div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="featured-title">
        <div class="container featured-title-inner">
            <div class="title-row">
                <h1>Best Services at SOS Battery </h1>
                <div class="breadcrumb-trail">
                    <a href="{{ route('home') }}">Home</a> <i class="glyphicon glyphicon-chevron-right"></i> <span>Services</span>
                </div>
            </div>
        </div>
    </div>
    <!-- #featured-title -->

    @php
        $services = [
            [
                'title' => 'Solar Battery Service',
                'image' => 'assets/images/ser1.jpg',
                'description' => 'We offer comprehensive services for solar battery systems, ensuring they run efficiently and remain optimized throughout their lifespan. Trust our experts for thorough maintenance and system optimization.',
                'link' => '#',
            ],
            [
                'title' => 'Auto Electrical Works',
                'image' => 'assets/images/ser2.jpg',
                'description' => "Our expert technicians provide repairs and maintenance for all types of automobile electrical components. Whether it's the battery, wiring, or lighting, we handle it all, ensuring your vehicle remains in optimal condition.",
                'link' => '#',
            ],
            [
                'title' => 'Roadside Battery Assistance',
                'image' => 'assets/images/ser3.jpg',
                'description' => 'Stuck on the road with a dead battery? Our roadside assistance service is designed to provide immediate support, helping you get back on track quickly and safely.',
                'link' => '#',
            ],
            [
                'title' => 'On Call Assistance',
                'image' => 'assets/images/ser4.jpg',
                'description' => 'No matter where you are, our on-call assistance ensures that you receive immediate help for any technical issues related to automobile and stationary batteries. We’re just a call away, anytime, anywhere.',
                'link' => '#',
            ],
            [
                'title' => 'Scheduled Maintenance',
                'image' => 'assets/images/ser5.jpg',
                'description' => 'Routine servicing is key to extending the life of your batteries. Our scheduled maintenance services ensure your batteries are running at peak performance, preventing costly breakdowns before they happen.',
                'link' => '#',
            ],
            [
                'title' => 'Inverter Service',
                'image' => 'assets/images/ser6_.jpg',
                'description' => 'Our team is skilled in repairing and maintaining UPS power inverters, essential for homes, offices, and factories. Trust SOS Battery Xpert to keep your inverters running smoothly for uninterrupted power supply.',
                'link' => '#',
            ],
        ];
    @endphp

    <!-- Main Content -->
    <div id="main-content" class="site-main clearfix" style="margin-top: 50px;">
        <div id="content-wrap">
            <div id="site-content" class="site-content clearfix">
                <div id="inner-content" class="inner-content-wrap">
                    <div class="page-content">
                        <!-- SERVICES -->
                        <div class="row-services">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12 text-center">
                                        <h2 class="heading">Our Services</h2>
                                        <div class="sep"></div>
                                        <p class="sub-heading">
                                            At SOS Battery Xpert, we specialize in providing reliable and efficient battery solutions, designed to meet all your power needs. From routine maintenance to emergency assistance, we ensure your devices and vehicles remain powered up, offering complete peace of mind.
                                        </p>
                                    </div>
                                </div>
                                @foreach ($services as $index => $service)
                                    @if ($index % 3 == 0)
                                        <div class="row services-row" style="margin-bottom: 30px;">
                                    @endif

                                    <div class="col-md-4 services-col">
                                        <div class="panel panel-default">
                                            <div class="panel-body text-center">
                                                <div class="thumb">
                                                    <img src="{{ asset($service['image']) }}" alt="{{ $service['title'] }}" class="img-responsive">
                                                </div>
                                                <h3 class="title">
                                                    <a target="_blank" href="{{ $service['link'] }}">{{ $service['title'] }}</a>
                                                </h3>
                                                <p class="desc">{{ $service['description'] }}</p>
                                                <a class="btn btn-primary btn-sm btn-bottom" href="{{ $service['link'] }}">READ MORE</a>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($index % 3 == 2 || $loop->last)
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>


                    <!-- SERVICES -->

                </div><!-- /.row-services -->

                <!-- SERVICES -->

            </div><!-- /.row-services -->

        </div>
        <!-- END SERVICES -->
        
        
        <!-- FOR SEO ADDED -->
        <div class="row-services bg-light-grey" style="margin-top: 50px;">
               <div class="container">
                <div class="row">
                    
        <h1>Best Battery Services in Udaipur & Kota - SOS Battery Xpert</h1>

  <p>Looking for <strong>car battery replacement in Udaipur</strong> or <strong>inverter battery services in Kota</strong>? SOS Battery Xpert is your one-stop solution. We provide <strong>fast delivery</strong>, <strong>installation support</strong> and offer the best brands like <strong>Amaron, Exide, and Luminous</strong>.</p>

  <h2>Our Major Battery Services</h2>

  <ul>
    <li>Car Battery Replacement in Udaipur</li>
    <li>Inverter Battery Installation in Kota</li>
    <li>Solar Battery Setup and Support</li>
    <li>UPS Battery Home Services</li>
    <li>Emergency Roadside Battery Support in Udaipur</li>
    <li>Battery AMC Plans for Commercial & Home Users</li>
  </ul>

  <h2>Why Choose SOS Battery Xpert for Battery Replacement in Udaipur?</h2>
  <p>We are the most trusted <strong>battery dealers in Udaipur</strong> and Kota, providing genuine battery brands with proper warranty, 24/7 support, and affordable pricing. Our battery technicians are trained and ensure your vehicle or home never stops running smoothly.</p>

  <h2>FAQ - Battery Services in Udaipur & Kota</h2>

  <h3>Where can I find the best car battery replacement in Udaipur?</h3>
  <p>SOS Battery Xpert offers the fastest and most reliable car battery replacement services at your doorstep in Udaipur and nearby areas.</p>

  <h3>Do you provide inverter battery services in Kota?</h3>
  <p>Yes, we offer the best inverter battery installation and replacement services in Kota with trusted brands and full installation support.</p>

  <h3>Which brands of batteries do you offer?</h3>
  <p>We deal in top brands like Amaron, Exide, Luminous, SF Sonic, Livguard, and more. Best rates guaranteed!</p>

  <h2>Contact SOS Battery Xpert Today!</h2>
  <p>Need emergency battery delivery or replacement in Udaipur or Kota? Call us at <strong>+91 96100-03236</strong> or visit our store.</p>
</div>
</div>
</div>
</div>

<!-- For SEO ENDED -->>

        <!-- SERVICES -->
        <div class="row-services bg-light-grey" style="margin-top: 50px;">
            <div class="container">
                <div class="row">
                    <div class="col-md-7">
                        <div class="wprt-spacer clearfix" data-desktop="104" data-mobi="60" data-smobi="60"></div>

                        <div class="wprt-headings style-1 clearfix">
                            <h2 class="heading clearfix">TRUST OUR SERVICES</h2>
                            <div class="sep clearfix"></div>
                        </div><!-- /.wprt-headings -->

                        <div class="wprt-spacer clearfix" data-desktop="30" data-mobi="25" data-smobi="25"></div>

                        <div class="wprt-tabs clearfix style-1">
                            <ul class="tab-title clearfix">
                                <li class="item-title active">
                                    <span class="inner">QUALITY</span>
                                </li>
                                <li class="item-title">
                                    <span class="inner">CUSTOMER SATISFACTION</span>
                                </li>
                                <li class="item-title">
                                    <span class="inner">AFFORDABILITY</span>
                                </li>
                                <li class="item-title">
                                    <span class="inner">RELIABILITY</span>
                                </li>
                            </ul>

                            <div class="tab-content-wrap">
                                <!-- Tab 1 - Quality -->
                                <div class="tab-content">
                                    <div class="item-content">
                                        <p>At Yash Battery House, we ensure the highest quality standards in all our services. We only work with premium brands like Exide, Luminous, and Emerson, guaranteeing exceptional performance and long-lasting reliability in our products.</p>

                                        <div class="wprt-list clearfix icon-left icon-top style-1">
                                            <div class="inner">
                                                <span class="icon-wrap">
                                                    <span class="icon"><i class="fa fa-check"></i></span>
                                                    <span class="text font-size-15">High-quality batteries, UPS systems, and inverters</span>
                                                </span>
                                            </div>
                                        </div><!-- /.wprt-list -->

                                        <div class="wprt-list clearfix icon-left icon-top style-1">
                                            <div class="inner">
                                                <span class="icon-wrap">
                                                    <span class="icon"><i class="fa fa-check"></i></span>
                                                    <span class="text font-size-15">Expert installation and maintenance services</span>
                                                </span>
                                            </div>
                                        </div><!-- /.wprt-list -->

                                        <div class="wprt-list clearfix icon-left icon-top style-1">
                                            <div class="inner">
                                                <span class="icon-wrap">
                                                    <span class="icon"><i class="fa fa-check"></i></span>
                                                    <span class="text font-size-15">All services come with a minimum 12-month warranty</span>
                                                </span>
                                            </div>
                                        </div><!-- /.wprt-list -->
                                    </div>
                                </div><!-- /.tab-content -->

                                <!-- Tab 2 - Customer Satisfaction -->
                                <div class="tab-content">
                                    <div class="item-content">
                                        <p>We take pride in offering personalized services that cater to our customers’ unique needs. Our team is dedicated to ensuring complete customer satisfaction with every service, from product selection to after-sales support.</p>

                                        <div class="wprt-list clearfix icon-left icon-top style-1">
                                            <div class="inner">
                                                <span class="icon-wrap">
                                                    <span class="icon"><i class="fa fa-check"></i></span>
                                                    <span class="text font-size-15">Custom solutions for residential, commercial, and automotive power needs</span>
                                                </span>
                                            </div>
                                        </div><!-- /.wprt-list -->

                                        <div class="wprt-list clearfix icon-left icon-top style-1">
                                            <div class="inner">
                                                <span class="icon-wrap">
                                                    <span class="icon"><i class="fa fa-check"></i></span>
                                                    <span class="text font-size-15">Customer support available for product queries and troubleshooting</span>
                                                </span>
                                            </div>
                                        </div><!-- /.wprt-list -->
                                    </div>
                                </div><!-- /.tab-content -->

                                <!-- Tab 3 - Affordability -->
                                <div class="tab-content">
                                    <div class="item-content">
                                        <p>We believe in offering the best value for your money. Our products and services are priced competitively, ensuring that you receive the most affordable solutions without compromising on quality.</p>

                                        <div class="wprt-list clearfix icon-left icon-top style-1">
                                            <div class="inner">
                                                <span class="icon-wrap">
                                                    <span class="icon"><i class="fa fa-check"></i></span>
                                                    <span class="text font-size-15">Affordable pricing for high-end UPS systems, inverters, and batteries</span>
                                                </span>
                                            </div>
                                        </div><!-- /.wprt-list -->

                                        <div class="wprt-list clearfix icon-left icon-top style-1">
                                            <div class="inner">
                                                <span class="icon-wrap">
                                                    <span class="icon"><i class="fa fa-check"></i></span>
                                                    <span class="text font-size-15">Discounts and promotional offers available regularly</span>
                                                </span>
                                            </div>
                                        </div><!-- /.wprt-list -->
                                    </div>
                                </div><!-- /.tab-content -->

                                <!-- Tab 4 - Reliability -->
                                <div class="tab-content">
                                    <div class="item-content">
                                        <p>With years of experience in the industry, we are your trusted partner for power solutions. Our products are built to last, and we offer long-term warranties to ensure peace of mind for our customers.</p>

                                        <div class="wprt-list clearfix icon-left icon-top style-1">
                                            <div class="inner">
                                                <span class="icon-wrap">
                                                    <span class="icon"><i class="fa fa-check"></i></span>
                                                    <span class="text font-size-15">Reliable service and repairs for all power backup needs</span>
                                                </span>
                                            </div>
                                        </div><!-- /.wprt-list -->

                                        <div class="wprt-list clearfix icon-left icon-top style-1">
                                            <div class="inner">
                                                <span class="icon-wrap">
                                                    <span class="icon"><i class="fa fa-check"></i></span>
                                                    <span class="text font-size-15">Guaranteed performance with professional installation</span>
                                                </span>
                                            </div>
                                        </div><!-- /.wprt-list -->
                                    </div>
                                </div><!-- /.tab-content -->
                            </div><!-- /.tab-content-wrap -->
                        </div><!-- /.wprt-tabs -->

                        <div class="wprt-spacer clearfix" data-desktop="0" data-mobi="35" data-smobi="35"></div>
                    </div><!-- /.col-md-7 -->

                    <div class="col-md-5">
                        <div class="wprt-spacer clearfix" data-desktop="20" data-mobi="10" data-smobi="10"></div>

                        <img src="{{ asset('assets/images/technician_services.png')}}" alt="SOS Battery Xpert" />
                    </div><!-- /.col-md-5 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </div>
        <!-- END SERVICES -->


        <!-- SERVICES -->
        {{-- <div class="row-services">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="wprt-spacer clearfix" data-desktop="83" data-mobi="60" data-smobi="60"></div>

                        <div class="wprt-headings style-1 clearfix text-center">
                            <h2 class="heading clearfix">BEST OUR SERVICES</h2>
                            <div class="sep clearfix"></div>
                        </div><!-- /.wprt-headings -->

                        <div class="wprt-spacer clearfix" data-desktop="50" data-mobi="40" data-smobi="40"></div>
                    </div><!-- /.col-md-12 -->

                    <div class="col-md-4">
                        <div class="wprt-icon-box style-3 clearfix icon-left w70 accent-bg align-left rounded-100 has-width">
                            <div class="icon-wrap">
                                <i class="as-icon-air-filter2"></i>
                            </div>

                            <h3 class="heading"><a href="#">AUTOMOTIVE FILTERS</a></h3>

                            <p class="desc">We specialize in automotive filter services, ensuring clean air for your engine. Our services include replacing and servicing air filters, oil filters, fuel filters, and cabin air filters to keep your vehicle running efficiently and
                                smoothly.</p>
                        </div><!-- /.wprt-icon-box -->

                        <div class="wprt-spacer clearfix" data-desktop="60" data-mobi="35" data-smobi="35"></div>

                        <div class="wprt-icon-box style-3 clearfix icon-left w70 accent-bg align-left rounded-100 has-width">
                            <div class="icon-wrap">
                                <i class="as-icon-battery3"></i>
                            </div>

                            <h3 class="heading"><a href="#">BATTERIES SERVICES</a></h3>

                            <p class="desc">Our battery services cover a wide range of vehicle types, from cars to golf carts and even two-wheelers. We offer battery installations, replacements, and diagnostics to ensure your power backup is reliable at all times.</p>
                        </div><!-- /.wprt-icon-box -->

                        <div class="wprt-spacer clearfix" data-desktop="0" data-mobi="35" data-smobi="35"></div>
                    </div><!-- /.col-md-4 -->

                    <div class="col-md-4">
                        <div class="wprt-icon-box style-3 clearfix icon-left w70 accent-bg align-left rounded-100 has-width">
                            <div class="icon-wrap">
                                <i class="as-icon-brake-1"></i>
                            </div>

                            <h3 class="heading"><a href="#">BRAKE FLUID EXCHANGE</a></h3>

                            <p class="desc">We provide thorough brake fluid exchange services, helping maintain your brake system’s efficiency. Regular brake fluid exchange improves braking performance, ensuring the safety and reliability of your vehicle.</p>
                        </div><!-- /.wprt-icon-box -->

                        <div class="wprt-spacer clearfix" data-desktop="60" data-mobi="35" data-smobi="35"></div>

                        <div class="wprt-icon-box style-3 clearfix icon-left w70 accent-bg align-left rounded-100 has-width">
                            <div class="icon-wrap">
                                <i class="as-icon-chassis2"></i>
                            </div>

                            <h3 class="heading"><a href="#">WHEEL ALIGNMENT</a></h3>

                            <p class="desc">We offer precision wheel alignment services to ensure your vehicle’s wheels are correctly aligned. Proper alignment prevents uneven tire wear, enhances fuel efficiency, and provides a smoother driving experience.</p>
                        </div><!-- /.wprt-icon-box -->

                        <div class="wprt-spacer clearfix" data-desktop="0" data-mobi="35" data-smobi="35"></div>
                    </div><!-- /.col-md-4 -->

                    <div class="col-md-4">
                        <div class="wprt-icon-box style-3 clearfix icon-left w70 accent-bg align-left rounded-100 has-width">
                            <div class="icon-wrap">
                                <i class="as-icon-car-lights"></i>
                            </div>

                            <h3 class="heading"><a href="#">CHECK ENGINE LIGHT</a></h3>

                            <p class="desc">If your check engine light is on, don’t ignore it! Our experts will diagnose the issue using advanced diagnostic tools to pinpoint any potential problems and provide the necessary repairs to keep your vehicle running smoothly.</p>
                        </div><!-- /.wprt-icon-box -->

                        <div class="wprt-spacer clearfix" data-desktop="60" data-mobi="35" data-smobi="35"></div>

                        <div class="wprt-icon-box style-3 clearfix icon-left w70 accent-bg align-left rounded-100 has-width">
                            <div class="icon-wrap">
                                <i class="as-icon-speedometer2"></i>
                            </div>

                            <h3 class="heading"><a href="#">CAR TURN-UPS</a></h3>

                            <p class="desc">Ensure your car is in optimal condition with our comprehensive turn-up services. We provide checks and maintenance for all essential systems, including the engine, transmission, and exhaust to enhance performance and longevity.</p>
                        </div><!-- /.wprt-icon-box -->
                    </div><!-- /.col-md-4 -->

                    <div class="col-md-12">
                        <div class="wprt-spacer clearfix" data-desktop="100" data-mobi="60" data-smobi="60"></div>
                    </div><!-- /.col-md-12 -->
                </div><!-- /.row -->
            </div><!-- /.container -->
        </div> --}}
        <!-- END SERVICES -->

        <!-- PRICE -->
        {{-- <div class="row-price bg-light-grey">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="wprt-spacer clearfix" data-desktop="83" data-mobi="60" data-smobi="60"></div>

                                        <div class="wprt-headings style-1 clearfix text-center">
                                            <h2 class="heading clearfix">BEST PACKAGES</h2>
                                            <div class="sep clearfix"></div>
                                            <p class="sub-heading clearfix">Customize the package with any of the following services to meet your vehicle’s needs.</p>
                                        </div><!-- /.wprt-headings -->

                                        <div class="wprt-spacer clearfix" data-desktop="45" data-mobi="30" data-smobi="30"></div>
                                    </div><!-- /.col-md-12 -->

                                    <div class="col-md-4">
                                        <div class="wprt-spacer clearfix" data-desktop="25" data-mobi="20" data-smobi="20"></div>

                                        <div class="wprt-price-table bg-white style-1 head-dark bg-light-grey has-shadow">
                                            <div class="price-table-name">
                                                <div class="title">SILVER PACKAGE</div>
                                            </div>

                                            <div class="price-table-price">
                                                <div class="price-wrap"><span class="figure">$98.88*</span></div>
                                            </div>

                                            <div class="price-table-features">
                                                <ul class="style-1">
                                                    <li><span>Conventional Oil Change</span></li>
                                                    <li><span>Fuel System Cleaning</span></li>
                                                    <li><span>Coolant Exchange</span></li>
                                                    <li><span>Transmission Fluid Service</span></li>
                                                    <li class="disable"><span>Battery Check & Tire Rotation</span></li>
                                                    <li class="disable"><span>Visual Brake Inspection</span></li>
                                                </ul>

                                                <div class="price-table-button">
                                                    <a class="wprt-button outline ol-accent" href="#">CONTACT US</a>
                                                </div>
                                            </div>
                                        </div><!-- /.wprt-price-table -->

                                        <div class="wprt-spacer clearfix" data-desktop="0" data-mobi="35" data-smobi="35"></div>
                                    </div><!-- /.col-md-4 -->

                                    <div class="col-md-4">
                                        <div class="wprt-price-table bg-white style-1 bg-light-grey has-shadow">
                                            <div class="price-table-name">
                                                <div class="title">PLATINUM PACKAGE</div>
                                            </div>

                                            <div class="price-table-price">
                                                <div class="price-wrap"><span class="figure">$244.87*</span></div>
                                            </div>

                                            <div class="price-table-features">
                                                <ul class="style-1">
                                                    <li><span>Conventional Oil Change</span></li>
                                                    <li><span>Fuel System Cleaning</span></li>
                                                    <li><span>Coolant Exchange</span></li>
                                                    <li><span>Transmission Fluid Service</span></li>
                                                    <li><span>Battery Check & Tire Rotation</span></li>
                                                    <li><span>Visual Brake Inspection</span></li>
                                                    <li><span>Performance Snapshot Evaluation</span></li>
                                                </ul>

                                                <div class="price-table-button">
                                                    <a class="wprt-button accent" href="#">CONTACT US</a>
                                                </div>
                                            </div>
                                        </div><!-- /.wprt-price-table -->

                                        <div class="wprt-spacer clearfix" data-desktop="0" data-mobi="35" data-smobi="35"></div>
                                    </div><!-- /.col-md-4 -->

                                    <div class="col-md-4">
                                        <div class="wprt-spacer clearfix" data-desktop="25" data-mobi="20" data-smobi="20"></div>

                                        <div class="wprt-price-table bg-white style-1 head-dark bg-light-grey has-shadow">
                                            <div class="price-table-name">
                                                <div class="title">GOLD PACKAGE</div>
                                            </div>

                                            <div class="price-table-price">
                                                <div class="price-wrap"><span class="figure">$163.98*</span></div>
                                            </div>

                                            <div class="price-table-features">
                                                <ul class="style-1">
                                                    <li><span>Conventional Oil Change</span></li>
                                                    <li><span>Fuel System Cleaning</span></li>
                                                    <li><span>Coolant Exchange</span></li>
                                                    <li><span>Transmission Fluid Service</span></li>
                                                    <li><span>Battery Check & Tire Rotation</span></li>
                                                    <li class="disable"><span>Visual Brake Inspection</span></li>
                                                </ul>

                                                <div class="price-table-button">
                                                    <a class="wprt-button outline ol-accent" href="#">CONTACT US</a>
                                                </div>
                                            </div>
                                        </div><!-- /.wprt-price-table -->
                                    </div><!-- /.col-md-4 -->

                                    <div class="col-md-12">
                                        <div class="wprt-spacer clearfix" data-desktop="80" data-mobi="60" data-smobi="60"></div>
                                    </div><!-- /.col-md-12 -->
                                </div><!-- /.row -->
                            </div><!-- /.container -->
                        </div> --}}
                        
                        
                        
        <!-- END PRICE -->

        <!-- PROMOTION -->
        @include('promotion_footer')
        <!-- END PROMOTION -->
    </div><!-- /.page-content -->
    </div><!-- /#inner-content -->
    </div><!-- /#site-content -->
    </div><!-- /#content-wrap -->
    </div><!-- /#main-content -->

@endsection
