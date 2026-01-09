@extends('layouts.app')
@section('title', 'On-Call Assistance - SOS Battery Xpert')


@section('body-class', 'page-template-default page page-id-15 page-child parent-pageid-11 wp-custom-logo kingcomposer kc-css-system')
@section('content')

    <section id="breadcrumb-section" class="breadcrumb-area breadcrumb-left breadcrumb-effect-active">
        <div class="av-container">
            <div class="av-columns-area">
                <div class="av-column-12">
                    <div class="breadcrumb-content">
                        <div class="breadcrumb-heading wow fadeInLeft">
                            <h2>
                                On Call Assistance </h2>
                        </div>
                        <ol class="breadcrumb-list wow fadeInRight">
                            <li><a href="{{ route('home') }}">Home</a> &nbsp-&nbsp<a href="{{ route('services') }}">Services</a>&nbsp-&nbsp&nbsp
                            <li class="active">On Call Assistance</li>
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
                        <section class="kc-elm kc-css-369600 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-851162 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-142747 kc-title-wrap ">

                                                <h3 class="kc_title">Home or Office or Vehicle? Help is just a minute away.</h3>
                                            </div>
                                            <div class="kc-elm kc-css-702502" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-471778 kc_text_block">
                                                <p>We understand the inconvenience of a drained put or dead battery. It may be on the road, home, or office UPS, get on-demand battery service at doorstep. </p>
                                            </div>
                                            <div class="kc-elm kc-css-963242" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-573602">
                                                <a class="kc_button" href="{{ route('contact') }}" target="_self" title="Contact Us" onclick="">
                                                    Call Now <i class="fa-phone"></i> </a>
                                            </div>
                                            <div class="kc-elm kc-css-284299" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-348076 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-814241 kc_shortcode kc_single_image">

                                                <img decoding="async" src="{{ asset('assets/images/OCA-4-500x300xc.jpg') }}" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-722095" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-15718 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-811774 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-287477" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-630676 kc-title-wrap ">

                                                <h3 class="kc_title">How to Request Our Service On Demand?</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section data-kc-fullwidth="row" class="kc-elm kc-css-129560 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-247510 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-222129" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-747336 kc-icon-wrapper">
                                                <i class="sl-call-out"></i>
                                            </div>
                                            <div class="kc-elm kc-css-399437" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-383615 kc_text_block">
                                                <p style="text-align: center;">Use the SOS Battery Xpert phone app or call to request on-demand battery service anytime, anywhere.</p>
                                            </div>
                                            <div class="kc-elm kc-css-260332" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-94614 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-503130" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-979279 kc-icon-wrapper">
                                                <i class="et-clock"></i>
                                            </div>
                                            <div class="kc-elm kc-css-401150" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-854553 kc_text_block">
                                                <p style="text-align: center;">Schedule battery service at your preferred time for convenient or immediate assistance.</p>
                                            </div>
                                            <div class="kc-elm kc-css-60222" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-259813 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-892212" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-123443 kc-icon-wrapper">
                                                <i class="fa-list-ol"></i>
                                            </div>
                                            <div class="kc-elm kc-css-602538" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-499153 kc_text_block">
                                                <p style="text-align: center;">Choose from a range of battery services tailored to your specific needs.</p>
                                            </div>
                                            <div class="kc-elm kc-css-166990" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-706307 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-619452" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-145514 kc-icon-wrapper">
                                                <i class="et-tools-2"></i>
                                            </div>
                                            <div class="kc-elm kc-css-651984" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-81516 kc_text_block">
                                                <p style="text-align: center;">Our skilled technicians arrive equipped with the necessary tools to efficiently repair batteries.</p>
                                            </div>
                                            <div class="kc-elm kc-css-377858" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-804368 kc_col-of-5 kc_column kc_col-of-5">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-752541" style="height: 30px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-693942 kc-icon-wrapper">
                                                <i class="fa-clipboard-check"></i>
                                            </div>
                                            <div class="kc-elm kc-css-100478" style="height: 10px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-428423 kc_text_block">
                                                <p style="text-align: center;">We ensure thorough inspection, diagnosis, and completion of the requested service for your satisfaction.</p>
                                            </div>
                                            <div class="kc-elm kc-css-516716" style="height: 30px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-661200 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-47931 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-430616" style="height: 50px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-293281 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-672005 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-680040 kc-title-wrap ">

                                                <h3 class="kc_title">On-Demand Battery Service on Your Fingertips</h3>
                                            </div>
                                            <div class="kc-elm kc-css-17317" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-168099 kc_text_block">
                                                <p><b>SOS Battery Xpert</b> offers an innovative on-demand battery service for various brands, providing reliable assistance whenever and wherever you need it. With a user-friendly app or a simple phone call, you can request immediate battery service for your
                                                    home, office, or automobile batteries. Our skilled technicians equipped with the necessary tools promptly arrive at your location to complete the requested service, providing peace of mind and a reliable power source when you need it most.</p>
                                            </div>
                                            <div class="kc-elm kc-css-984884" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-243903 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-401830 kc_shortcode kc_single_image">

                                                <img decoding="async" src="https://www.batterysos.in/wp-content/uploads/2023/06/OC3-e1687256816902.jpg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-857457" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-282715 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-677465 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-785109" style="height: 50px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-672648 kc-title-wrap ">

                                                <h3 class="kc_title">Features of Our On-Call Battery Service</h3>
                                            </div>
                                            <div class="kc-elm kc-css-100581" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-216833 kc_text_block">
                                                <p style="text-align: center;">Don&#8217;t fret over battery-related breakdowns. With our On-Demand Battery Service, expert technicians are minutes away, just one call or app request for rapid assistance. Here&#8217;s the features of our service.</p>
                                            </div>
                                            <div class="kc-elm kc-css-748832" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-451892 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-16729 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-834326 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="et-hourglass"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Faster Response Time</div>
                                                    <div class="content-desc">Receive prompt assistance with quick response times to address your battery needs efficiently.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-916142 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-rupee-sign"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Transparent Pricing</div>
                                                    <div class="content-desc">Benefit from transparent and upfront pricing, ensuring you have a clear understanding of the costs involved before confirming the service.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-649900" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-749428 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-961103 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="fa-wrench"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Expert Technicians</div>
                                                    <div class="content-desc">Benefit from skilled and experienced technicians who possess the knowledge and tools to handle various battery services.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-144705 kc-feature-boxes kc-fb-layout-3">

                                                <div class="content-icon"><i class="et-map"></i></div>
                                                <div class="box-right">
                                                    <div class="content-title">Service Guarantee</div>
                                                    <div class="content-desc">Enjoy peace of mind with a service guarantee that ensures customer satisfaction and quality workmanship for all battery services provided.</div>
                                                </div>
                                            </div>
                                            <div class="kc-elm kc-css-323862" style="height: 40px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-894813 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-50483 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-339182" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-95632 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-51569 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-852857 kc_shortcode kc_single_image">

                                                <img decoding="async" src="https://www.batterysos.in/wp-content/uploads/2023/06/OC-2-450x450xc.jpg" class="" alt="" />
                                            </div>
                                            <div class="kc-elm kc-css-984169" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                    <div class="kc-elm kc-css-838589 kc_col-sm-6 kc_column kc_col-sm-6">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-371177 kc-feature-boxes kc-fb-layout-5">

                                                <div class="content-position">Safety Instructions</div>
                                                <div class="content-title">Get All Your Batteries Serviced On-Demand</div>
                                            </div>
                                            <div class="kc-elm kc-css-975725 kc_text_block">
                                                <ul>
                                                    <li>Communicate any relevant safety concerns or hazards to the service provider before they arrive.</li>
                                                    <li>Maintain a safe distance from the technician while they work on the battery.<br />Avoid touching any exposed electrical components or cables during the service.</li>
                                                    <li>Follow any additional safety instructions or recommendations provided by the SOS Battery Xpert technician.</li>
                                                    <li>Once the service is complete, double-check that all battery connections are secure before resuming their utility.
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="kc-elm kc-css-618336" style="height: 20px; clear: both; width:100%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="kc-elm kc-css-358649 kc_row">
                            <div class="kc-row-container  kc-container">
                                <div class="kc-wrap-columns">
                                    <div class="kc-elm kc-css-172189 kc_col-sm-12 kc_column kc_col-sm-12">
                                        <div class="kc-col-container">
                                            <div class="kc-elm kc-css-413281" style="height: 20px; clear: both; width:100%;"></div>
                                            <div class="kc-elm kc-css-655407 kc-title-wrap ">

                                                <h3 class="kc_title">Customer Testimonial</h3>
                                            </div>
                                            <div class="kc-elm kc-css-727788 kc_text_block">
                                                <p style="text-align: center;">Here&#8217;s what our customers say about our service!</p>
                                            </div>
                                            <div class="kc-elm kc-css-395136 kc-testimo kc-testi-layout-2">

                                                <div class="content-title">Nirmala Guptha</div>
                                                <div class="content-position">Business Owner, Hoskote</div>
                                                <div class="content-desc">SOS Battery Xpert has truly been a lifesaver for our office. With their on-demand battery service, we never have to worry about power outages disrupting our work. Their technicians respond quickly, ensuring our backup power battery is
                                                    efficiently installed and ready to keep our office running smoothly. </div>
                                            </div>
                                            <div class="kc-elm kc-css-648313" style="height: 20px; clear: both; width:100%;"></div>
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
