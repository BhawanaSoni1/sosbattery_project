<!DOCTYPE html>
<html lang="en">

<head>
    
    
    <!-- Performance & Compatibility -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Security -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Title -->
    <title>@yield('title','SOS Battery Xpert | SOS Battery Xpert - Inverter & Car Battery Services')</title>
    

    
    @push('meta')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "SOS Battery",
  "image": "{{ asset('assets/images/blog-emergency-battery.webp') }}",
  "author": {
    "@type": "Person",
    "name": "Admin"
  },
  "publisher": {
    "@type": "Organization",
    "name": "SOS Battery Xpert",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('assets/images/logo.png') }}"
    }
  },
  "datePublished": "2025-04-07",
  "dateModified": "2025-04-07",
  "description": "Our emergency battery service ensures quick roadside support and trusted battery replacements like Exide and Amaron in Udaipur and Kota."
}
</script>
@endpush

    

    <!-- SEO Meta Tags -->
    <meta name="description" content="SOS Battery Xpert is your trusted battery dealer in Udaipur & Kota for car batteries, inverters, UPS, and vehicle insurance. Best price & fast service.">
    <meta name="keywords" content="battery dealer in Udaipur, battery dealer in Kota, inverter battery Udaipur, car battery replacement Kota, inverter in Udaipur, UPS battery Kota, SOS Battery, luminous battery, exide battery, amaron battery Udaipur, battery shop Udaipur, inverter shop Kota">
    <meta name="author" content="SOS Battery Xpert">

    <!-- Additional SEO Meta -->
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="geo.region" content="IN-RJ">
    <meta name="geo.placename" content="Udaipur">
    <meta name="geo.position" content="24.5854;73.7125">
    <meta name="ICBM" content="24.5854, 73.7125"> <!-- Deprecated, but kept for legacy support -->

    <!-- Open Graph Tags for Social Sharing -->
     <meta property="og:title" content="SOS Battery Xpert | Car & Inverter Batteries, UPS & Insurance in Udaipur & Kota">
    <meta property="og:description" content="Get reliable car and inverter battery services in Udaipur. Quick, affordable, and high-quality solutions for all your battery needs.">
    <meta property="og:image" content="https://sosbatteryxpert.com/assets/images/og-battery-services.jpg">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- Twitter Card Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="SOS Battery Xpert | Car & Inverter Batteries, UPS & Insurance in Udaipur & Kota">
    <meta name="twitter:description" content="Professional battery services in Udaipur for cars and inverters. Affordable pricing and top-notch quality.">
    <meta name="twitter:image" content="https://sosbatteryxpert.com/assets/images/og-battery-services.jpg"> <!-- Replace with actual image URL -->


  

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon-32x32.png') }}" type="image/x-icon">

    <!-- Google AdSense Script -->
    {{-- <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9749392894892047" crossorigin="anonymous"></script> --}}

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-KQ2BFWVFMG"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-KQ2BFWVFMG');
    </script>

    <!-- Google Fonts -->
    {{-- <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet"> --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:400,400i,600,600i,700,700i|Poppins:300,400,500,600,700&amp;subset=latin">

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animsition.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/themecore-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/carservice-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/cubeportfolio.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/flexslider.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/simpletextrotator.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vegas.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/shortcodes.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/woocommerce.css') }}">
    <!-- For Revolution Slider -->
    <link rel="stylesheet" href="{{ asset('assets/includes/rev-slider/css/settings.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/includes/rev-slider/css/layers.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/includes/rev-slider/css/navigation.css') }}">



    @stack('styles')

    {{-- <style>
        .whatsapp-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background-color: #25d366;
            border-radius: 50%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
            text-decoration: none;
        }

        .whatsapp-button:hover {
            transform: scale(1.1);
        }
    </style> --}}
    
    <style>
    
        /* SEO Hidden Headings - Visible to bots, hidden from users */
    .seo-heading {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        border: 0;
    }
    
    /* Featured Title Section */
    .featured-title {
        background: url('your-image-path.jpg') no-repeat center center;
        background-size: cover;
        padding: 50px 0;
        position: relative;
    }

    /* Overlay Effect */
    .featured-title:before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7); /* Dark overlay */
    }

    .featured-title-inner {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    /* Flexbox for proper alignment */
    .title-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    /* Title Styling */
    .featured-title h1 {
        font-size: 36px;
        font-weight: bold;
        color: #fff;
        border-left: 5px solid red;
        padding-left: 10px;
        margin: 0;
    }

    /* Breadcrumb Styling */
    .breadcrumb-trail {
        background: linear-gradient(to right, #e52d27, #ff4b2b);
        display: inline-block;
        padding: 10px 20px;
        border-radius: 25px;
        color: #fff;
        font-weight: bold;
    }

    .breadcrumb-trail a {
        color: #fff;
        text-decoration: none;
    }

    .breadcrumb-trail i {
        margin: 0 10px;
    }

    /* Responsive Fix */
    @media (max-width: 768px) {
        .title-row {
            flex-direction: column;
            text-align: center;
        }
        .breadcrumb-trail {
            margin-top: 10px;
        }
    }
</style>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "SOS Battery Xpert",
  "image": "https://sosbatteryxpert.com/images/logo.png",
  "url": "https://sosbatteryxpert.com",
  "telephone": "+919610003236",
  "email": "yashbatteryhouse11@gmail.com",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Kishan Bhavan, Near Reti Stand Circle, Central Area",
    "addressLocality": "Udaipur",
    "addressRegion": "Rajasthan",
    "postalCode": "313001",
    "addressCountry": "IN"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 24.5854,
    "longitude": 73.7125
  },
  "sameAs": [
    "https://www.facebook.com/sosbatteryxpert",
    "https://www.instagram.com/sosbatteryxpert"
  ]
}
</script>


</head>

<body class="@yield('body-class', 'page header-fixed no-sidebar site-layout-full-width header-style-1 menu-has-search menu-has-cart')">
<h1 class="seo-heading">SOS Battery Xpert - Best Battery Services</h1>
<h2 class="seo-heading">Reliable Car & Inverter Battery Solutions</h2>

    <div id="wrapper" class="animsition">
        <div id="page" class="clearfix">

            <!-- Preloader Start -->
            {{-- <div class="preloader">
                <div class="loading-container">
                    <div class="loading"></div>
                    <div id="loading-icon"><img src="{{ asset('assets/images/loader.svg') }}" alt=""></div>
                </div>
            </div> --}}
            <!-- Preloader End -->

            <!-- Header Include -->
            @include('layouts.header')

            <!-- Content Section -->
            @yield('content')

            <!-- Footer Include -->
            @include('layouts.footer')

            <!-- Bottom -->
            <div id="bottom" class="clearfix style-1">
                <div id="bottom-bar-inner" class="wprt-container">
                    <div class="bottom-bar-inner-wrap">
                        <div class="bottom-bar-content">
                            <div id="copyright">
                                &copy; {{ date('Y') }} SOS <span style="color: red;">Battery</span> Xpert - Design by <a href="https://qubitmindtech.com/" target="_blank">Qubit Mind Tech</a>
                                with Love. All Rights Reserved.
                            </div><!-- /#copyright -->
                        </div><!-- /.bottom-bar-content -->

                        <div class="bottom-bar-menu">
                            <ul class="bottom-nav">
                                <li class="menu-item {{ request()->routeIs('home') ? 'current-menu-item' : '' }}">
                                    <a href="{{ route('home') }}">Home</a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('aboutus') ? 'current-menu-item' : '' }}">
                                    <a href="{{ route('aboutus') }}">About Us</a>
                                </li>
                                <li class="menu-item {{ request()->routeIs('services') ? 'current-menu-item' : '' }}">
                                    <a href="{{ route('services') }}">Book Your MOD</a>
                                </li>
                            </ul>
                        </div><!-- /.bottom-bar-menu -->
                    </div>
                </div>
            </div><!-- /#bottom -->
        </div><!-- /#page -->
    </div><!-- /#wrapper -->

    <a id="scroll-top"></a>

    <!-- Javascript -->
    <script src="{{ asset('assets/js/jquery.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/plugins.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/animsition.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/countto.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/cubeportfolio.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/owl.carousel.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/magnific.popup.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/equalize.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/shortcodes.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ now()->timestamp }}"></script>

    <!-- Revolution Slider -->
    <script src="{{ asset('assets/includes/rev-slider/js/jquery.themepunch.tools.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/includes/rev-slider/js/jquery.themepunch.revolution.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/js/rev-slider.js') }}?v={{ now()->timestamp }}"></script>

    <!-- Load Extensions only on Local File Systems -->
    <script src="{{ asset('assets/includes/rev-slider/js/extensions/revolution.extension.actions.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/includes/rev-slider/js/extensions/revolution.extension.carousel.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/includes/rev-slider/js/extensions/revolution.extension.kenburn.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/includes/rev-slider/js/extensions/revolution.extension.layeranimation.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/includes/rev-slider/js/extensions/revolution.extension.migration.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/includes/rev-slider/js/extensions/revolution.extension.navigation.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/includes/rev-slider/js/extensions/revolution.extension.parallax.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/includes/rev-slider/js/extensions/revolution.extension.slideanims.min.js') }}?v={{ now()->timestamp }}"></script>
    <script src="{{ asset('assets/includes/rev-slider/js/extensions/revolution.extension.video.min.js') }}?v={{ now()->timestamp }}"></script>

    {{-- whatsapp button --}}
    {{-- <a href="https://wa.me/919413027972" target="_blank" class="whatsapp-button">
        <div class="ctc_s_7_icon_padding">
            <svg height="24px" viewBox="0 0 509 512" width="24px">
                <g fill="none" fill-rule="evenodd" stroke="none" stroke-width="1">
                    <path style="fill: #ffffff;"
                        d="M259.253137,0.00180389396 C121.502859,0.00180389396 9.83730687,111.662896 9.83730687,249.413175 C9.83730687,296.530232 22.9142299,340.597122 45.6254897,378.191325 L0.613226597,512.001804 L138.700183,467.787757 C174.430395,487.549184 215.522926,498.811168 259.253137,498.811168 C396.994498,498.811168 508.660049,387.154535 508.660049,249.415405 C508.662279,111.662896 396.996727,0.00180389396 259.253137,0.00180389396 L259.253137,0.00180389396 Z M259.253137,459.089875 C216.65782,459.089875 176.998957,446.313956 143.886359,424.41206 L63.3044195,450.21808 L89.4939401,372.345171 C64.3924908,337.776609 49.5608297,295.299463 49.5608297,249.406486 C49.5608297,133.783298 143.627719,39.7186378 259.253137,39.7186378 C374.871867,39.7186378 468.940986,133.783298 468.940986,249.406486 C468.940986,365.025215 374.874096,459.089875 259.253137,459.089875 Z M200.755924,146.247066 C196.715791,136.510165 193.62103,136.180176 187.380228,135.883632 C185.239759,135.781068 182.918689,135.682963 180.379113,135.682963 C172.338979,135.682963 164.002301,138.050856 158.97889,143.19021 C152.865178,149.44439 137.578667,164.09322 137.578667,194.171258 C137.578667,224.253755 159.487251,253.321759 162.539648,257.402027 C165.600963,261.477835 205.268745,324.111057 266.985579,349.682963 C315.157262,369.636141 329.460495,367.859106 340.450462,365.455539 C356.441543,361.9639 376.521811,350.186865 381.616571,335.917077 C386.711331,321.63837 386.711331,309.399797 385.184018,306.857991 C383.654475,304.305037 379.578667,302.782183 373.464955,299.716408 C367.351242,296.659552 337.288812,281.870254 331.68569,279.83458 C326.080339,277.796676 320.898622,278.418749 316.5887,284.378615 C310.639982,292.612729 304.918689,301.074268 300.180674,306.09099 C296.46161,310.02856 290.477218,310.577055 285.331175,308.389764 C278.564174,305.506821 259.516237,298.869139 236.160607,278.048627 C217.988923,261.847958 205.716906,241.83458 202.149458,235.711949 C198.582011,229.598236 201.835077,225.948292 204.584241,222.621648 C207.719135,218.824546 210.610997,216.097679 213.667853,212.532462 C216.724709,208.960555 218.432625,207.05866 220.470529,202.973933 C222.508433,198.898125 221.137195,194.690767 219.607652,191.629452 C218.07588,188.568136 205.835077,158.494558 200.755924,146.247066 Z"
                        fill="#ffffff" id="htwaicon-chat"></path>
                </g>
            </svg>
        </div>
    </a> --}}

</body>

</html>
