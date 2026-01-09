@extends('layouts.app')

@section('title', 'AMC Plans - SOS Battery Xpert')

@section('content')

    <style>
        .nav-tabs>li>a {
            font-weight: bold;
            color: #000;
        }

        .nav-tabs>li.active>a,
        .nav-tabs>li.active>a:focus,
        .nav-tabs>li.active>a:hover {
            background-color: #f8f9fa;
            border-bottom: 3px solid #007bff;
        }

        .plan-card {
            text-align: center;
            padding: 20px;
            color: white;font-size: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .home-ups {
            background: #4caf50;
            color: #f8f9fa;
            font-size: 20px;
        }

        .office-ups {
            background: #fbc02d;
            color: #f8f9fa;
            font-size: 20px;
        }

        .ups-premium {
            background: #e65100;
            color: #f8f9fa;
            font-size: 20px;
        }

        tbody tr td:first-child {
            background: lightgray;
        }

        tbody tr td:not(:first-child) {
            text-align: center;
        }
    </style>

    <!-- Featured Title -->
    <!--<div id="featured-title" class="clearfix featured-title-left">-->
    <!--    <div id="featured-title-inner" class="wprt-container clearfix">-->
    <!--        <div class="featured-title-inner-wrap">-->
    <!--            <div class="featured-title-heading-wrap">-->
    <!--                <h1 class="featured-title-heading">Battery & UPS Service Packages</h1>-->
    <!--            </div>-->

    <!--            <div id="breadcrumbs">-->
    <!--                <div class="breadcrumbs-inner">-->
    <!--                    <div class="breadcrumb-trail"><a href="#" title="Home" rel="home" class="trail-begin">Home</a> <span class="sep"><i class="rt-icon-right-arrow12"></i></span> <span class="trail-end">Battery & UPS Service Packages</span></div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
      <div class="featured-title">
        <div class="container featured-title-inner">
            <div class="title-row">
                <h1>Battery & UPS Service Packages</h1>
                <div class="breadcrumb-trail">
                    <a href="{{ route('home') }}">Home</a> <i class="glyphicon glyphicon-chevron-right"></i> <span>Battery & UPS Service Packages</span>
                </div>
            </div>
        </div>
    </div>
    <!-- #featured-title -->

    <div id="main-content" class="site-main clearfix" style="margin-top:20px;">
        <div id="content-wrap" class="wprt-container">
            <div id="site-content" class="site-content clearfix">
                <div id="inner-content" class="inner-content-wrap">
                    <div class="page-content">

                        <div class="container mt-4">
                            <!-- Navigation Tabs -->
                            <ul class="nav nav-tabs" id="serviceTabs" style="margin:0px;">
                                <li class="active">
                                    <a data-toggle="tab" href="#ups">🔌 UPS</a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#solar-ups">📊 Solar UPS</a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#bike">🚲 Bike</a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#car">🚗 Car</a>
                                </li>
                                <li>
                                    <a data-toggle="tab" href="#trucks">🚛 Trucks</a>
                                </li>
                            </ul>

                            <!-- Tab Content -->
                            <div class="tab-content mt-3">
                                <div id="ups" class="tab-pane fade in active">
                                    @php
                                        $ups_plans = [
                                            'Home UPS' => [
                                                'price' => '₹ 599/- Year',
                                                'Total Activities' => 7,
                                                'Grace Period' => '24 hours',
                                                'System Capacity' => '24V',
                                                'Scheduled Service' => '4Month',
                                                'Service Timings' => '9AM-5PM',
                                                'Inverter Check' => 1,
                                                'Battery Health Monitoring' => 1,
                                                'Distilled Water' => '1<br>(Free 3ltrs of DM Water)',
                                                'Terminal Inspection' => 1,
                                                'Spare Parts Availability' => 'Yes',
                                                'Inverter Repair' => '1<br>(Chargeable)',
                                                'Repairs and Replacement' => 'Yes<br>(Chargeable)',
                                                'Panel Cleaning' => 1,
                                                'Complementary Service' => '1<br>- Bike Battery Health Check -<br>1<br>- Car Battery Health Check -',
                                            ],
                                            'Office UPS' => [
                                                'price' => '₹ 1599/- Year',
                                                'Total Activities' => 16,
                                                'Grace Period' => '24 hours',
                                                'System Capacity' => '48V',
                                                'Scheduled Service' => '4Month',
                                                'Service Timings' => '9AM-5PM',
                                                'Inverter Check' => 2,
                                                'Battery Health Monitoring' => 2,
                                                'Distilled Water' => '2<br>(Free 12 ltrs of DM Water)',
                                                'Terminal Inspection' => 1,
                                                'Spare Parts Availability' => 'Yes',
                                                'Inverter Repair' => '1<br>(Chargeable)',
                                                'Repairs and Replacement' => 'Yes<br>(Chargeable)',
                                                'Panel Cleaning' => 2,
                                                'Complementary Service' => '2<br>- Bike Battery Health Check -<br>2<br>- Car Battery Health Check -',
                                            ],
                                            'UPS Premium' => [
                                                'price' => '₹ 2599/- Year',
                                                'Total Activities' => 19,
                                                'Grace Period' => '24 hours',
                                                'System Capacity' => '5KV',
                                                'Scheduled Service' => '4Month',
                                                'Service Timings' => '9AM-5PM',
                                                'Inverter Check' => 2,
                                                'Battery Health Monitoring' => 2,
                                                'Distilled Water' => '2 <br>(Free 25 ltrs of DM Water))',
                                                'Terminal Inspection' => 2,
                                                'Spare Parts Availability' => 'Yes',
                                                'Inverter Repair' => '2<br>(Chargeable)',
                                                'Repairs and Replacement' => 'Yes<br>(Chargeable)',
                                                'Panel Cleaning' => 2,
                                                'Complementary Service' => '&infin;<br>- Bike Battery Health Check -<br>&infin;<br>- Car Battery Health Check -',
                                            ],
                                        ];

                                        // Extract service categories dynamically
                                        $serviceCategories = array_keys(reset($ups_plans));
                                        array_shift($serviceCategories); // Remove 'price' from categories

                                        $solar_plans_header = [
                                            'Home' => [
                                                'name' => 'Home UPS',
                                                'price' => '₹ 599/- Year',
                                                'class' => 'home-ups',
                                            ],
                                            'Office' => [
                                                'name' => 'Office UPS',
                                                'price' => '₹ 1599/- Year',
                                                'class' => 'office-ups',
                                            ],
                                            'OFFICE PRO' => [
                                                'name' => 'UPS Premium',
                                                'price' => '₹ 2599/- Year',
                                                'class' => 'ups-premium',
                                            ],
                                        ];

                                    @endphp
                                    <table class="table plan-table">
                                        <thead>
                                            <tr style="height: 100px;">
                                                <th rowspan="2" style="vertical-align: middle !important; background: #afa03d;color: white;font-size: 20px;">UPS Service Plans</th>
                                                @foreach ($solar_plans_header as $plan)
                                                    <th class="{{ $plan['class'] }}" style="text-align: center; vertical-align: middle;">
                                                        {{ $plan['name'] }} <br> {{ $plan['price'] }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($serviceCategories as $category)
                                                <tr>
                                                    <td style="vertical-align: middle;">
                                                        @if (in_array($category, ['Total Activities', 'Grace Period', 'Complementary Service']))
                                                            <strong>{{ $category }}</strong>
                                                        @else
                                                            {{ $category }}
                                                        @endif
                                                    </td>
                                                    @foreach ($ups_plans as $details)
                                                        <td style="vertical-align: middle;">
                                                            @if (in_array($category, ['Distilled Water', 'Inverter Repair', 'Repairs and Replacement', 'Complementary Service']))
                                                                {!! nl2br($details[$category] ?? '') !!}
                                                            @else
                                                                {!! nl2br($details[$category] ?? '') !!}
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                            <tr style=" height: 77px; ">
                                                <td></td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="solar-ups" class="tab-pane fade">
                                    @php
                                        $solor_plans = [
                                            'Home Solar' => [
                                                'price' => '₹ 699/- Year',
                                                'Total Activities' => 5,
                                                'Grace Period' => '24 hours',
                                                'System Capacity' => '12V',
                                                'Scheduled Service' => '4Month',
                                                'Service Timings' => '9AM-5PM',
                                                'Inverter Check' => 1,
                                                'Battery Health Monitoring' => 1,
                                                'Distilled Water' => '1<br>(Free 3ltrs of DM Water)',
                                                'Terminal Inspection' => 1,
                                                'Spare Parts Availability' => 'Yes',
                                                'Inverter Repair' => '1<br>(Chargeable)',
                                                'Repairs and Replacement' => 'Yes<br>(Chargeable)',
                                                'Panel Cleaning' => 1,
                                                'Complementary Service' => '1<br>- Bike Battery Health Check -',
                                            ],
                                            'Office Solar' => [
                                                'price' => '₹ 1699/- Year',
                                                'Total Activities' => 16,
                                                'Grace Period' => '24 hours',
                                                'System Capacity' => '24V',
                                                'Scheduled Service' => '4Month',
                                                'Service Timings' => '8AM-8PM',
                                                'Inverter Check' => 2,
                                                'Battery Health Monitoring' => 2,
                                                'Distilled Water' => '2<br>(Free 12 ltrs of DM Water)',
                                                'Terminal Inspection' => 2,
                                                'Spare Parts Availability' => 'Yes',
                                                'Inverter Repair' => '1<br>(Chargeable)',
                                                'Repairs and Replacement' => 'Yes<br>(Chargeable)',
                                                'Panel Cleaning' => 2,
                                                'Complementary Service' => '1<br>- Bike Battery Health Check -<br>1<br>- Car Battery Health Check -',
                                            ],
                                            'OFFICE PRO Solar' => [
                                                'price' => '₹ 2699/- Year',
                                                'Total Activities' => 19,
                                                'Grace Period' => '24 hours',
                                                'System Capacity' => '3KV',
                                                'Scheduled Service' => '4Month',
                                                'Service Timings' => '6AM-11PM',
                                                'Inverter Check' => 2,
                                                'Battery Health Monitoring' => 2,
                                                'Distilled Water' => '2<br>(Free 25 ltrs of DM Water)',
                                                'Terminal Inspection' => 2,
                                                'Spare Parts Availability' => 'Yes',
                                                'Inverter Repair' => '2<br>(Chargeable)',
                                                'Repairs and Replacement' => 'Yes<br>(Chargeable)',
                                                'Panel Cleaning' => 2,
                                                'Complementary Service' => '1<br>- Bike Battery Health Check -<br>1<br>- Car Battery Health Check -',
                                            ],
                                        ];

                                        // Extract service categories dynamically
                                        $serviceCategories = array_keys(reset($ups_plans));
                                        array_shift($serviceCategories); // Remove 'price' from categories

                                        $solar_plans_header = [
                                            'Home' => [
                                                'name' => 'Home Solar',
                                                'price' => '₹ 699/- Year',
                                                'class' => 'home-ups',
                                            ],
                                            'Office' => [
                                                'name' => 'Office Solar',
                                                'price' => '₹ 1699/- Year',
                                                'class' => 'office-ups',
                                            ],
                                            'OFFICE PRO' => [
                                                'name' => 'OFFICE PRO Solar',
                                                'price' => '₹ 2699/- Year',
                                                'class' => 'ups-premium',
                                            ],
                                        ];

                                    @endphp
                                    <table class="table plan-table">
                                        <thead>
                                            <tr style="height: 100px;">
                                                <th rowspan="2" style="vertical-align: middle !important; background: #afa03d;color: white;font-size: 20px;">Solar UPS Service Plans</th>
                                                @foreach ($solar_plans_header as $plan)
                                                    <th class="{{ $plan['class'] }}" style="text-align: center; vertical-align: middle;">
                                                        {{ $plan['name'] }} <br> {{ $plan['price'] }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($serviceCategories as $category)
                                                <tr>
                                                    <td style="vertical-align: middle;">
                                                        @if (in_array($category, ['Total Activities', 'Grace Period', 'Complementary Service']))
                                                            <strong>{{ $category }}</strong>
                                                        @else
                                                            {{ $category }}
                                                        @endif
                                                    </td>
                                                    @foreach ($ups_plans as $details)
                                                        <td style="vertical-align: middle;">
                                                            @if (in_array($category, ['Distilled Water', 'Inverter Repair', 'Repairs and Replacement', 'Complementary Service']))
                                                                {!! nl2br($details[$category] ?? '') !!}
                                                            @else
                                                                {!! nl2br($details[$category] ?? '') !!}
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                            <tr style=" height: 77px; ">
                                                <td></td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="bike" class="tab-pane fade">
                                    @php
                                        $bike_plans = [
                                            'Home Solar' => [
                                                'price' => '₹ 699/- Year',
                                                'Total Activities' => 23,
                                                'Flat Tyre' => 3,
                                                'Battery Jumpstart' => 3,
                                                'Battery Swapping' => '3<br>(15km Limit. Extra ₹30/km)',
                                                'Custody Service' => 3,
                                                'Key Unlock Assistance' => '2<br>(25km Limit. Extra ₹20/km)',
                                                'Fuel Delivery' => 1,
                                                'Flatbed Towing' => 2,
                                                'Minor Electrical Works' => 2,
                                                'Accident Towing' => '2<br>(50km Limit. Extra ₹30/km)',
                                                'Starting Problem' => '✗',
                                                'Additional Bike' => '20% off',
                                                // 'Panel Cleaning' => 1,
                                                'Complementary Service' => '1<br>- Home UPS Health Check -',
                                            ],
                                            'Office Solar' => [
                                                'price' => '₹ 1699/- Year',
                                                'Total Activities' => 43,
                                                'Flat Tyre' => 5,
                                                'Battery Jumpstart' => 5,
                                                'Battery Swapping' => '5<br>(15km Limit. Extra ₹30/km)',
                                                'Custody Service' => 5,
                                                'Key Unlock Assistance' => '4<br>(25km Limit. Extra ₹20/km)',
                                                'Fuel Delivery' => 2,
                                                'Flatbed Towing' => 3,
                                                'Minor Electrical Works' => 3,
                                                'Accident Towing' => '4<br>(50km Limit. Extra ₹30/km)',
                                                'Starting Problem' => 1,
                                                'Additional Bike' => '30% off',
                                                // 'Panel Cleaning' => 2,
                                                'Complementary Service' => '2<br>- Home UPS Health Check -<br>1<br>- Office UPS Health Check -<br>1<br>- Home Solar Health Check -',
                                            ],
                                            // 'OFFICE PRO Solar' => [
                                            //     'price' => '₹ 2699/- Year',
                                            //     'Total Activities' => 19,
                                            //     'Grace Period' => '24 hours',
                                            //     'System Capacity' => '3KV',
                                            //     'Scheduled Service' => '4Month',
                                            //     'Service Timings' => '6AM-11PM',
                                            //     'Inverter Check' => 2,
                                            //     'Battery Health Monitoring' => 2,
                                            //     'Distilled Water' => '2<br>(Free 25 ltrs of DM Water)',
                                            //     'Terminal Inspection' => 2,
                                            //     'Spare Parts Availability' => 'Yes',
                                            //     'Inverter Repair' => '2<br>(Chargeable)',
                                            //     'Repairs and Replacement' => 'Yes<br>(Chargeable)',
                                            //     'Panel Cleaning' => 2,
                                            //     'Complementary Service' => '1<br>- Bike Battery Health Check -<br>1<br>- Car Battery Health Check -',
                                            // ],
                                        ];

                                        // Extract service categories dynamically
                                        $serviceCategories = array_keys(reset($bike_plans));
                                        array_shift($serviceCategories); // Remove 'price' from categories

                                        $solar_plans_header = [
                                            'Home' => [
                                                'name' => 'BIKE Pro',
                                                'price' => '₹ 1199/- Year',
                                                'class' => 'home-ups',
                                            ],
                                            'Office' => [
                                                'name' => 'BIKE Prmium',
                                                'price' => '₹ 1799/- Year',
                                                'class' => 'office-ups',
                                            ],
                                            // 'OFFICE PRO' => [
                                            //     'name' => 'OFFICE PRO Solar',
                                            //     'price' => '₹ 2699/- Year',
                                            //     'class' => 'ups-premium',
                                            // ],
                                        ];

                                    @endphp
                                    <table class="table plan-table">
                                        <thead>
                                            <tr style="height: 100px;">
                                                <th rowspan="2" style="vertical-align: middle !important; background: #afa03d;color: white;font-size: 20px;">Bike Service Plans</th>
                                                @foreach ($solar_plans_header as $plan)
                                                    <th class="{{ $plan['class'] }}" style="text-align: center; vertical-align: middle;">
                                                        {{ $plan['name'] }} <br> {{ $plan['price'] }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($serviceCategories as $category)
                                                <tr>
                                                    <td style="vertical-align: middle;">
                                                        @if (in_array($category, ['Total Activities', 'Grace Period', 'Complementary Service']))
                                                            <strong>{{ $category }}</strong>
                                                        @else
                                                            {{ $category }}
                                                        @endif
                                                    </td>
                                                    @foreach ($bike_plans as $details)
                                                        <td style="vertical-align: middle;">
                                                            @if (in_array($category, ['Distilled Water', 'Inverter Repair', 'Repairs and Replacement', 'Complementary Service']))
                                                                {!! nl2br($details[$category] ?? '') !!}
                                                            @else
                                                                {!! nl2br($details[$category] ?? '') !!}
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                            <tr style=" height: 77px; ">
                                                <td></td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                                {{-- <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td> --}}
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="car" class="tab-pane fade">
                                    @php
                                        $car_plans = [
                                            'Home Solar' => [
                                                'price' => '₹ 699/- Year',
                                                'Total Activities' => 20,
                                                'Flat Tyre' => 3,
                                                'Battery Jumpstart' => 3,
                                                'Key Unlock Assistance' => '2 (15km Limit. Extra ₹20/km)',
                                                'Minor Electrical Works' => 3,
                                                'Custody Service' => 3,
                                                'Car Battery Health Check' => 1,
                                                'Accident Towing' => '3 (50km Limit. Extra ₹30/km)',
                                                'Battery Swapping' => '✗',
                                                'Fuel Delivery' => '✗',
                                                'Flatbed Towing' => '✗',
                                                'Stepney Change' => '✗',
                                                'Starting Problem' => '✗',
                                                'Car Battery Charging' => '✗',
                                                'Additional Car' => '20% off',
                                                'Complementary Service' => '1<br>- Home UPS Health Check -<br>1<br>- Office UPS Health Check -',
                                            ],
                                            'Office Solar' => [
                                                'price' => '₹ 1699/- Year',
                                                'Total Activities' => 47,
                                                'Flat Tyre' => 5,
                                                'Battery Jumpstart' => 5,
                                                'Key Unlock Assistance' => '4 (25km Limit. Extra ₹20/km)',
                                                'Minor Electrical Works' => 5,
                                                'Custody Service' => 5,
                                                'Car Battery Health Check' => 2,
                                                'Accident Towing' => '5 (50km Limit. Extra ₹30/km)',
                                                'Battery Swapping' => '2 (50km Limit. Extra ₹20/km)',
                                                'Fuel Delivery' => 2,
                                                'Flatbed Towing' => '2 (100km Limit. Extra ₹40/km)',
                                                'Stepney Change' => 2,
                                                'Starting Problem' => 2,
                                                'Car Battery Charging' => 1,
                                                'Additional Car' => '30% off',
                                                'Complementary Service' => '2<br>- Home UPS Health Check -<br>2<br>- Office UPS Health Check -<br>1<br>- Home Solar Health Check -',
                                            ],
                                            // 'OFFICE PRO Solar' => [
                                            //     'price' => '₹ 2699/- Year',
                                            //     'Total Activities' => 19,
                                            //     'Grace Period' => '24 hours',
                                            //     'System Capacity' => '3KV',
                                            //     'Scheduled Service' => '4Month',
                                            //     'Service Timings' => '6AM-11PM',
                                            //     'Inverter Check' => 2,
                                            //     'Battery Health Monitoring' => 2,
                                            //     'Distilled Water' => '2<br>(Free 25 ltrs of DM Water)',
                                            //     'Terminal Inspection' => 2,
                                            //     'Spare Parts Availability' => 'Yes',
                                            //     'Inverter Repair' => '2<br>(Chargeable)',
                                            //     'Repairs and Replacement' => 'Yes<br>(Chargeable)',
                                            //     'Panel Cleaning' => 2,
                                            //     'Complementary Service' => '1<br>- Bike Battery Health Check -<br>1<br>- Car Battery Health Check -',
                                            // ],
                                        ];

                                        // Extract service categories dynamically
                                        $serviceCategories = array_keys(reset($car_plans));
                                        array_shift($serviceCategories); // Remove 'price' from categories

                                        $solar_plans_header = [
                                            'Home' => [
                                                'name' => 'CAR PRO',
                                                'price' => '₹ 1499/- Year',
                                                'class' => 'home-ups',
                                            ],
                                            'Office' => [
                                                'name' => 'CAR PREMIUM',
                                                'price' => '₹ 2499/- Year',
                                                'class' => 'office-ups',
                                            ],
                                            // 'OFFICE PRO' => [
                                            //     'name' => 'OFFICE PRO Solar',
                                            //     'price' => '₹ 2699/- Year',
                                            //     'class' => 'ups-premium',
                                            // ],
                                        ];

                                    @endphp
                                    <table class="table plan-table">
                                        <thead>
                                            <tr style="height: 100px;">
                                                <th rowspan="2" style="vertical-align: middle !important; background: #afa03d;color: white;font-size: 20px;">Car Service Plans</th>
                                                @foreach ($solar_plans_header as $plan)
                                                    <th class="{{ $plan['class'] }}" style="text-align: center; vertical-align: middle;">
                                                        {{ $plan['name'] }} <br> {{ $plan['price'] }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($serviceCategories as $category)
                                                <tr>
                                                    <td style="vertical-align: middle;">
                                                        @if (in_array($category, ['Total Activities', 'Grace Period', 'Complementary Service']))
                                                            <strong>{{ $category }}</strong>
                                                        @else
                                                            {{ $category }}
                                                        @endif
                                                    </td>
                                                    @foreach ($car_plans as $details)
                                                        <td style="vertical-align: middle;">
                                                            @if (in_array($category, ['Distilled Water', 'Inverter Repair', 'Repairs and Replacement', 'Complementary Service']))
                                                                {!! nl2br($details[$category] ?? '') !!}
                                                            @else
                                                                {!! nl2br($details[$category] ?? '') !!}
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                            <tr style=" height: 77px; ">
                                                <td></td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                                {{-- <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td> --}}
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div id="trucks" class="tab-pane fade">
                                    @php
                                        $truck_plans = [
                                            'Home Solar' => [
                                                'price' => '₹ 699/- Year',
                                                'Total Activities' => 15,
                                                'Flat Tyre' => 2,
                                                'Battery Jumpstart' => 3,
                                                'Key Unlock Assistance' => 2,
                                                'Minor Electrical Works' => 2,
                                                'Auto Electrical Works' => 2,
                                                'Truck Battery Health Check' => '2 (5km Limit. Extra ₹20/km)',
                                                'Fuel Delivery' => '✗',
                                                'Starting Problem' => '✗',
                                                'Battery Charging' => '✗',
                                                'Spare Alternator/Self Motor' => '✗',
                                                'Spare Battery (Up to 100Ah)' => '✗',
                                                'Vehicle Towing' => '✗',
                                                'Flatbed/Lift Towing' => '✗',
                                                'Stepney Change' => '✗',
                                                'Additional Truck' => '10% off',
                                                'Complementary Service' => '1<br>- Home UPS Health Check -<br>1<br>- Office UPS Health Check -',
                                            ],
                                            'Office Solar' => [
                                                'price' => '₹ 1699/- Year',
                                                'Total Activities' => 33,
                                                'Flat Tyre' => 4,
                                                'Battery Jumpstart' => 5,
                                                'Key Unlock Assistance' => 3,
                                                'Minor Electrical Works' => 4,
                                                'Auto Electrical Works' => 3,
                                                'Truck Battery Health Check' => '3 (10km Limit. Extra ₹20/km)',
                                                'Fuel Delivery' => 1,
                                                'Starting Problem' => 1,
                                                'Battery Charging' => '1 (5km Limit. Extra ₹30/km)',
                                                'Spare Alternator/Self Motor' => '✗',
                                                'Spare Battery (Up to 100Ah)' => '1 (5km Limit. Extra ₹30/km)',
                                                'Vehicle Towing' => '1 (50km Limit. Extra ₹30/km)',
                                                'Flatbed/Lift Towing' => '✗',
                                                'Stepney Change' => 1,
                                                'Additional Truck' => '20% off',
                                                'Complementary Service' => '2<br>- Home UPS Health Check -<br>2<br>- Office UPS Health Check -<br>-1<br>- Home Solar Health Check -',
                                            ],
                                            'OFFICE PRO Solar' => [
                                                'price' => '₹ 2699/- Year',
                                                'Total Activities' => 41,
                                                'Flat Tyre' => 4,
                                                'Battery Jumpstart' => 5,
                                                'Key Unlock Assistance' => 4,
                                                'Minor Electrical Works' => 4,
                                                'Auto Electrical Works' => 4,
                                                'Truck Battery Health Check' => '3 (10km Limit. Extra ₹20/km)',
                                                'Fuel Delivery' => 2,
                                                'Starting Problem' => 2,
                                                'Battery Charging' => '1 (5km Limit. Extra ₹30/km)',
                                                'Spare Alternator/Self Motor' => '✗',
                                                'Spare Battery (Up to 100Ah)' => '2 (5km Limit. Extra ₹30/km)',
                                                'Vehicle Towing' => '1 (50km Limit. Extra ₹30/km)',
                                                'Flatbed/Lift Towing' => '1 (50km Limit. Extra ₹80/km)',
                                                'Stepney Change' => 2,
                                                'Additional Truck' => '25% off',
                                                'Complementary Service' => '2<br>- Home UPS Health Check -<br>2<br>- Office UPS Health Check -<br>-1<br>- Home Solar Health Check -',
                                            ],
                                        ];

                                        // Extract service categories dynamically
                                        $serviceCategories = array_keys(reset($truck_plans));
                                        array_shift($serviceCategories); // Remove 'price' from categories

                                        $solar_plans_header = [
                                            'Home' => [
                                                'name' => 'Home Solar',
                                                'price' => '₹ 3499/- Year',
                                                'class' => 'home-ups',
                                            ],
                                            'Office' => [
                                                'name' => 'Office Solar',
                                                'price' => '₹ 5499/- Year',
                                                'class' => 'office-ups',
                                            ],
                                            'OFFICE PRO' => [
                                                'name' => 'OFFICE PRO Solar',
                                                'price' => '₹ 6499/- Year',
                                                'class' => 'ups-premium',
                                            ],
                                        ];

                                    @endphp
                                    <table class="table plan-table">
                                        <thead>
                                            <tr style="height: 100px;">
                                                <th rowspan="2" style="vertical-align: middle !important; background: #afa03d;color: white;font-size: 20px;">Truck Service Plans</th>
                                                @foreach ($solar_plans_header as $plan)
                                                    <th class="{{ $plan['class'] }}" style="text-align: center; vertical-align: middle;">
                                                        {{ $plan['name'] }} <br> {{ $plan['price'] }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($serviceCategories as $category)
                                                <tr>
                                                    <td style="vertical-align: middle;">
                                                        @if (in_array($category, ['Total Activities', 'Grace Period', 'Complementary Service']))
                                                            <strong>{{ $category }}</strong>
                                                        @else
                                                            {{ $category }}
                                                        @endif
                                                    </td>
                                                    @foreach ($truck_plans as $details)
                                                        <td style="vertical-align: middle;">
                                                            @if (in_array($category, ['Distilled Water', 'Inverter Repair', 'Repairs and Replacement', 'Complementary Service']))
                                                                {!! nl2br($details[$category] ?? '') !!}
                                                            @else
                                                                {!! nl2br($details[$category] ?? '') !!}
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                            <tr style=" height: 77px; ">
                                                <td></td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                                <td style="vertical-align: middle !important;">
                                                    <div class="price-table-button">
                                                        <a class="wprt-button accent" href="{{ route('contact') }}">CONTACT US</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('promotion_footer')


@endsection
