<!-- Header Wrap -->
<div id="site-header-wrap">
    <!-- Top Bar -->
    <div id="top-bar">
        <div id="top-bar-inner" class="wprt-container">
            <div class="top-bar-inner-wrap">
                <div class="top-bar-content">
                    <span class="address content">Yash Battery House, Near Kishan Bhavan Reti Stand Circle, Udaipur - 313001 (Rajasthan)</span>
                    <span class=""><a href="tel:+919610003236" class="phone content">+91 9610003236</a></span>
                    <span class=""><a href="mailto:support@sosbatteryxpert.com" class="phone content">support@sosbatteryxpert.com</a></span>
                    {{-- <span class="time content">Monday-Friday, 8:00am-5:30pm</span> --}}
                </div><!-- /.top-bar-content -->

                <div class="top-bar-socials">
                    <div class="inner">
                        <span class="texts">Follow us</span>
                        <span class="icons">
                            <a href="https://www.instagram.com/sosbatteryxpert/" target="_blank" title="instagram">
                                <span class="rt-icon-instagram" aria-hidden="true"></span>
                            </a>
                            <a href="#" title="Facebook">
                                <span class="rt-icon-facebook" aria-hidden="true"></span>
                            </a>
                            <!--<a href="#" title="Twitter">-->
                            <!--    <span class="rt-icon-twitter" aria-hidden="true"></span>-->
                            <!--</a>-->
                            <!-- <a href="#" title="linkedin">-->
                            <!--    <span class="rt-icon-linkedin" aria-hidden="true"></span>-->
                            <!--</a>-->
                            <!-- <a href="#" title="Youtube">-->
                            <!--    <span class="rt-icon-youtube" aria-hidden="true"></span>-->
                            <!--</a>-->
                            <!--<a href="#" title="Vimeo">-->
                            <!--    <span class="rt-icon-vimeo" aria-hidden="true"></span>-->
                            <!--</a>-->
                            <!--<a href="#" title="Pinterest">-->
                            <!--    <span class="rt-icon-pinterest" aria-hidden="true"></span>-->
                            <!--</a>-->
                            <!--<a href="#" title="Sktype">-->
                            <!--    <span class="rt-icon-skype" aria-hidden="true"></span>-->
                            <!--</a>-->
                        </span>
                    </div>
                </div><!-- /.top-bar-socials -->
            </div>
        </div>
    </div><!-- /#top-bar -->

    <!-- Header -->
    <header id="site-header">
        <div id="site-header-inner" class="wprt-container">
            <div class="wrap-inner">
                <div id="site-logo" class="clearfix">
                    <div id="site-logo-inner">
                        <a href="{{ route('home') }}" title="SOS Battery Xpert" rel="home" class="main-logo"><img src="{{ asset('assets/images/sos_logo.jpg') }}" width="202" height="52" alt="SOS Battery Xpert" data-retina="{{ asset('assets/images/sos_logo.jpg') }}" data-width="202" data-height="52"></a>
                    </div>
                </div><!-- /#site-logo -->

                <div class="mobile-button"><span></span></div><!-- //mobile menu button -->

                <nav id="main-nav" class="main-nav">
                    <ul id="menu-primary-menu" class="menu">
                        <li class="menu-item {{ request()->routeIs('home') ? 'current-menu-item' : '' }}">
                            <a href="{{ route('home') }}">HOME</a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('aboutus') ? 'current-menu-item' : '' }}">
                            <a href="{{ route('aboutus') }}">ABOUT US</a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('services') ? 'current-menu-item' : '' }}">
                            <a href="{{ route('services') }}">OUR SERVICES</a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('amc-plans') ? 'current-menu-item' : '' }}">
                            <a href="{{ route('amc-plans') }}">AMC PLANS</a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('blog') ? 'current-menu-item' : '' }}">
                            <a href="{{ route('blog') }}">BLOG</a>
                        </li>
                        <li class="menu-item {{ request()->routeIs('contact') ? 'current-menu-item' : '' }}">
                            <a href="{{ route('contact') }}">Stores</a>
                        </li>
                        <li class="1">
                            <a href="https://wa.me/919610003236" target="_blank">
                                <button type="button" class="btn btn-success" style="background:red;margin-top: 8px; border-radius: 8px;">Call Now</button>
                            </a>
                        </li>

                    </ul>
                </nav><!-- /#main-nav -->

                <ul class="nav-extend active">
                    <li class="ext c">
                        <a class="cart-info" href="#" title="View your shopping cart">6 items <span class="woocommerce-Price-amount amount">
                                <span class="woocommerce-Price-currencySymbol">$</span>260.00</span></a>
                    </li>
                </ul><!-- /.nav-extend -->
            </div>
        </div><!-- /#site-header-inner -->
    </header><!-- /#site-header -->
</div><!-- #site-header-wrap -->
