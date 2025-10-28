@extends('frontend.layouts.master')

@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ translate('Sitemap') }}</title>
        <link rel="stylesheet" href="styles.css">
        {{-- <style>
            /* General Styles */
            body {
                font-family: 'Open Sans', sans-serif;
                margin: 0;
                padding: 0;
                background-color: #f9f9f9;
                color: #333;
            }

            .sitemap {
                max-width: 1440px;
                margin: 20px auto;
                padding: 20px;
                background-color: #fff;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                border-radius: 8px;
            }

            .sitemap h1 {
                text-align: center;
                font-size: 2rem;
                margin-bottom: 20px;
                color: #444;
            }

            /* Sitemap List */
            .sitemap ul {
                list-style: none;
                padding-left: 0;
            }

            .sitemap ul li {
                margin: 10px 0;
                padding-left: 20px;
                position: relative;
            }

            .sitemap ul li a {
                text-decoration: none;
                color: #000000;
                transition: color 0.3s ease;
            }

            /* Nested List */
            .sitemap ul li ul {
                margin-top: 10px;
                margin-left: 20px;
                /* border-left: 2px solid #ddd; */
                /* padding-left: 20px; */
            }

            .sitemap ul li::before {
                /* content: "•"; */
                position: absolute;
                left: 0;
                /* color: #007BFF; */
                font-weight: bold;
            }
        </style> --}}

        <style>
            .sitemap {
                /* border: 2px solid red; */
                max-width: 1440px;
                margin: 0 auto;
                padding: 0 20px;
                background-color: #fff;
                border-radius: 8px;
                text-align: left;
            }

            .sitemap h1 {
                font-size: 35px;
                font-weight: bold;
                margin: 20px 0;
                color: #444;
            }

            .sitemap h3 {
                /* border: 2px solid red; */
                font-size: 18px;
                font-weight: 600;
                padding-top: 10px;
                margin: 0;
                color: #444;
            }

            /* Sitemap List */
            .sitemap ul {
                list-style: none;
                padding-left: 0;
            }

            .sitemap ul li {
                margin: 10px 0;
                padding-left: 20px;
                position: relative;
                /* color: #6d6d6d; */
                color: green;
            }

            .sitemap ul li a {
                text-decoration: none;
                /* color: #6d6d6d; */
                color: green;
                transition: color 0.3s ease;
            }

            /* Nested List */
            .sitemap ul li ul {
                margin-top: 10px;
                margin-left: 20px;
            }

            .sitemap ul li::before {
                content: "";
                position: absolute;
                left: 0;
                font-weight: bold;
            }

            .heading-with-border {
                border-bottom: 2px solid #999999;
                margin: 20px 0;
                width: 100%;
            }

            .parent {
                font-weight: bold;
                color: #747474
            }

            .parent {
                /* border: 2px solid red; */
                /* color: #6d6d6d !important; */
            }
        </style>
    </head>

    <body>
        <div class="sitemap">
            <h1>{{ translate('Sitemap') }}</h1>
            <h3>
                <i class="fa-solid fa-pencil"></i>
                &nbsp;&nbsp;
                National Agriculture Environment Research Center
            </h3>
            <div class="heading-with-border"></div>
            <ul>
                @foreach ($menuTree as $menu)
                    <li class="parent"><i class="fa-solid fa-sitemap"></i>
                        <a class="parent" href="{{ $menu['url'] }}">&nbsp
                            &nbsp{{ translate($menu['title']) }}</a>
                        @if (!empty($menu['children']))
                            <ul>
                                @foreach ($menu['children'] as $child)
                                    <li class="child"><i class="fa-solid fa-arrow-right"></i>
                                        <a href="{{ $child['url'] }}">{{ translate($child['title']) }}</a>
                                        @if (!empty($child['children']))
                                            <ul>
                                                @foreach ($child['children'] as $grandChild)
                                                    <li>
                                                        {{-- <i class="fas fa-arrow"></i> --}}
                                                        {{-- <i class="nav-icon fas fa-home"></i> --}}
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                        <a href="{{ $grandChild['url'] }}">&nbsp
                                                            {{ $grandChild['title'] }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </body>

    </html>
@endsection
