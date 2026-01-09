@extends('layouts.app')

@section('title', 'Contact - SOS Battery Xpert')

@section('content')

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .store-container {
            text-align: center;
            /* margin: 50px 0; */
        }

        .store-header {
            font-size: 24px;
            font-weight: bold;
        }

        .store-box {
            padding: 20px;
            border-radius: 5px;
            text-align: center;
        }

        .udaipur {
            color: red;
            font-size: 22px;
            font-weight: bold;
        }

        .kota {
            color: orange;
            font-size: 22px;
            font-weight: bold;
        }

        .phone-number {
            font-weight: bold;
        }

        .store-location {
            margin-top: 10px;
        }

        .map-container {
            margin-top: 20px;
        }
    </style>

    <!-- Featured Title -->
    <!--<div id="featured-title" class="clearfix featured-title-left">-->
    <!--    <div id="featured-title-inner" class="wprt-container clearfix">-->
    <!--        <div class="featured-title-inner-wrap">-->
    <!--            <div class="featured-title-heading-wrap">-->
    <!--                <h1 class="featured-title-heading">Stores</h1>-->
    <!--            </div>-->

    <!--            <div id="breadcrumbs">-->
    <!--                <div class="breadcrumbs-inner">-->
    <!--                    <div class="breadcrumb-trail"><a href="#" title="Home" rel="home" class="trail-begin">Home</a> <span class="sep"><i class="rt-icon-right-arrow12"></i></span> <span-->
    <!--                            class="trail-end">Stores</span></div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="featured-title">
        <div class="container featured-title-inner">
            <div class="title-row">
                <h1>Stores</h1>
                <div class="breadcrumb-trail">
                    <a href="{{ route('home') }}">Home</a> <i class="glyphicon glyphicon-chevron-right"></i> <span>Stores</span>
                </div>
            </div>
        </div>
    </div>
    <!-- #featured-title -->

    <!-- Main Content -->
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div id="main-content" class="site-main clearfix">
        <div id="content-wrap">
            <div id="site-content" class="site-content clearfix">
                <div id="inner-content" class="inner-content-wrap">
                    <div class="page-content">
                        {{-- <!-- MAP 1 --> --}}
                        <div class="row-map-1">
                            <div class="container-fluid no-padding">
                                <div class="row no-gutters">
                                    <div class="col-md-12">
                                        <!--<div id="gmap" class="wprt-gmap">-->
                                        <!--    {{-- <iframe-->
                                        <!--        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3627.8397319590536!2d73.765179!3d24.5947267!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3967e57caa45a795%3A0xea33fc032d001242!2sQubit%20Mind%20Tech!5e0!3m2!1sen!2sin!4v1736356711394!5m2!1sen!2sin"-->
                                        <!--        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">-->
                                        <!--    </iframe> --}}-->

                                        <!--    <iframe-->
                                        <!--        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3628.8371614448038!2d73.702816!3d24.560288699999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3967ef720e12e135%3A0xc4502074d732c508!2sYash%20Battery%20House!5e0!3m2!1sen!2sin!4v1737202758692!5m2!1sen!2sin"-->
                                        <!--        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>-->
                                        <!--</div>-->
                                        <div class="wprt-spacer clearfix" data-desktop="50" data-mobi="40" data-smobi="40"></div>
                                    </div><!-- /.col-md-12 -->
                                </div><!-- /.row -->
                            </div><!-- /.container -->

                            <div class="container store-container">
                                <h2 class="store-header">SOS Battery Xpert - Our Stores</h2>
                                <p>
                                    SOS Battery Xpert is your ultimate destination for all battery-related needs. Explore our extensive selection of top-tier brands, carefully chosen to meet your backup
                                    power
                                    requirements. With a variety of reliable and long-lasting battery options, we offer the perfect solution to keep your devices powered and running smoothly, no matter
                                    the
                                    occasion.
                                </p>

                                <div class="row">
                                    <div class="col-md-6 store-box">
                                        <h3 class="udaipur">Udaipur, Rajasthan</h3>
                                        <p>Near Kishan Bhavan Reti Stand Circle, Udaipur City-313001</p>
                                        <p class="phone-number">Phone Number: +91 96100 03236</p>
                                        <p class="store-location">Store Location</p>
                                        <div class="map-container">
                                            <iframe
                                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3628.8371614448038!2d73.702816!3d24.560288699999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3967ef720e12e135%3A0xc4502074d732c508!2sYash%20Battery%20House!5e0!3m2!1sen!2sin!4v1741352723953!5m2!1sen!2sin"
                                                width="100%" height="250" frameborder="0" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                            </iframe>
                                        </div>
                                    </div>

                                    <div class="col-md-6 store-box">
                                        <h3 class="kota">Kota, Rajasthan</h3>
                                        <p>5-Namrata Aabas Colony Bajrang Nagar - Kota (Rajasthan)</p>
                                        <p class="phone-number">Phone Number: +91 88750 61797</p>
                                        <p class="store-location">Store Location</p>
                                        <div class="map-container">
                                            <iframe
                                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3628.8371614448038!2d73.702816!3d24.560288699999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3967ef720e12e135%3A0xc4502074d732c508!2sYash%20Battery%20House!5e0!3m2!1sen!2sin!4v1741352723953!5m2!1sen!2sin"
                                                width="100%" height="250" frameborder="0" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                            </iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="container">
                                <div class="row large-gutters">
                                    <div class="col-md-4">
                                        <div class="wprt-headings style-1 clearfix">
                                            <h3 class="heading clearfix">Get In Touch</h3>
                                            <div class="sep clearfix"></div>
                                            <p class="sub-heading clearfix">Get in touch with the professionals at AutoService Group for quality services at competitive prices.</p>
                                        </div><!-- /.wprt-headings -->

                                        <div class="wprt-spacer clearfix" data-desktop="40" data-mobi="30" data-smobi="30"></div>

                                        <div class="wprt-icon-box style-5 clearfix icon-left w50 accent-outline outline-type align-left rounded-100 has-width">
                                            <div class="icon-wrap">
                                                <i class="rt-icon-placeholder2"></i>
                                            </div>
                                            <h3 class="heading"><a href="#">ADDRESS:</a></h3>
                                            <p class="desc">Near Kishan Bhavan Reti Stand Circle, Udaipur City-313001</p>
                                        </div><!-- /.wprt-icon-box -->

                                        <div class="wprt-spacer clearfix" data-desktop="25" data-mobi="25" data-smobi="25"></div>

                                        <div class="wprt-icon-box style-5 clearfix icon-left w50 accent-outline outline-type align-left rounded-100 has-width">
                                            <div class="icon-wrap">
                                                <i class="rt-icon-alarm-clock"></i>
                                            </div>
                                            <h3 class="heading"><a href="#">BUSINESS HOURS:</a></h3>
                                            <p class="desc">Monday - Friday: 8:00 AM - 6:00 PM <br>Saturday: 8:00 AM - 3:00 PM</p>
                                        </div><!-- /.wprt-icon-box -->

                                        <div class="wprt-spacer clearfix" data-desktop="25" data-mobi="25" data-smobi="25"></div>

                                        <div class="wprt-icon-box style-5 clearfix icon-left w50 accent-outline outline-type align-left rounded-100 has-width">
                                            <div class="icon-wrap">
                                                <i class="rt-icon-chat"></i>
                                            </div>
                                            <h3 class="heading"><a href="#">CALL US:</a></h3>
                                            <p class="desc">Phone:+91 96100 03236</p>
                                        </div><!-- /.wprt-icon-box -->

                                        <div class="wprt-spacer clearfix" data-desktop="0" data-mobi="35" data-smobi="35"></div>
                                    </div><!-- /.col-md-4 -->

                                    <div class="col-md-8">
                                        <div class="wprt-contact-form style-1 margin-top-10">
                                            <form action="{{ route('contact.send') }}" method="post" class="">
                                                @csrf

                                                <span class="form-control-wrap your-name">
                                                    <input type="text" id="name" name="name" class="wpcf7-form-control" placeholder="Name *" value="{{ old('name') }}" required>
                                                    @error('name')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </span>

                                                <span class="form-control-wrap your-email">
                                                    <input type="email" id="email" name="email" class="wpcf7-form-control" placeholder="E-mail *" value="{{ old('email') }}" required>
                                                    @error('email')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </span>

                                                <span class="form-control-wrap your-subject">
                                                    <input type="text" id="subject" name="subject" class="wpcf7-form-control" placeholder="Subject *" value="{{ old('subject') }}" required>
                                                    @error('subject')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </span>

                                                <span class="form-control-wrap your-message">
                                                    <textarea name="message" id="message" class="wpcf7-form-control wpcf7-textarea" placeholder="Message *" required>{{ old('message') }}</textarea>
                                                    @error('message')
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </span>

                                                <div class="wrap-submit">
                                                    <input type="submit" value="SEND MESSAGE" class="submit wpcf7-form-control wpcf7-submit">
                                                </div>
                                            </form>

                                        </div><!-- /.wprt-contact-form -->
                                    </div><!-- /.col-md-8 -->
                                </div><!-- /.row -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="wprt-spacer clearfix" data-desktop="90" data-mobi="60" data-smobi="60"></div>
                                    </div><!-- /.col-md-12 -->
                                </div><!-- /.row -->
                            </div><!-- /.container -->
                        </div>
                        <!-- END MAP 1 -->



                        {{-- <div id="main-content" class="site-main clearfix">
                            <div id="content-wrap">
                                <div id="site-content" class="site-content clearfix">
                                    <div id="inner-content" class="inner-content-wrap">
                                        <div class="page-content">

                                            <!-- MAP Section -->
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h3 class="text-center">Location 1</h3>
                                                        <iframe
                                                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3627.8397319590536!2d73.765179!3d24.5947267!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3967e57caa45a795%3A0xea33fc032d001242!2sQubit%20Mind%20Tech!5e0!3m2!1sen!2sin!4v1736356711394!5m2!1sen!2sin"
                                                            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <h3 class="text-center">Location 2</h3>
                                                        <iframe
                                                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3628.8371614448038!2d73.702816!3d24.560288699999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3967ef720e12e135%3A0xc4502074d732c508!2sYash%20Battery%20House!5e0!3m2!1sen!2sin!4v1737202758692!5m2!1sen!2sin"
                                                            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                                                    </div>
                                                </div>
                                            </div><!-- /.container -->

                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h3>Udaipur, Rajasthan</h3>
                                                        <p><strong>Address:</strong> Near Kishan Bhavan Reti Stand Circle, Udaipur City-313001</p>
                                                        <p><strong>Business Hours:</strong> Mon-Fri: 8:00 AM - 6:00 PM, Sat: 8:00 AM - 3:00 PM</p>
                                                        <p><strong>Call Us:</strong> 096100 03236</p>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <h3>Kota, Rajasthan</h3>
                                                        <p><strong>Address:</strong> 5-Namrata Aabas Colony Bajrang Nagar - Kota (Rajasthan)</p>
                                                        <p><strong>Business Hours:</strong> Mon-Fri: 9:00 AM - 7:00 PM, Sat: 9:00 AM - 5:00 PM</p>
                                                        <p><strong>Call Us:</strong>+91 88750 61797</p>
                                                    </div>
                                                </div>
                                            </div><!-- /.container -->

                                        </div><!-- /.page-content -->
                                    </div><!-- /#inner-content -->
                                </div><!-- /#site-content -->
                            </div><!-- /#content-wrap -->
                        </div><!-- /#main-content --> --}}

                        <!-- PROMOTION -->
                        @include('promotion_footer')
                        <!-- END PROMOTION -->
                    </div><!-- /.page-content -->
                </div><!-- /#inner-content -->
            </div><!-- /#site-content -->
        </div><!-- /#content-wrap -->
    </div><!-- /#main-content -->

@endsection
