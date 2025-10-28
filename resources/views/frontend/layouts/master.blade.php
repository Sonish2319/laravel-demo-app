<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="Script Tutorials" />
    <meta name="keyword" content="National Agriculture Environment Research Council, Lalitpur">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ getConfig('cms-title') }}</title>
    <link rel="icon" href="{{ asset('uploads/config/' . getConfig('fav-icon')) }}" type="image/x-icon">

    <!-- ======== ICONS LINKS ======== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- ======== BOOTSTRAP LINKS ======== -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KyZXEJhoCz9eZCsF6J5T3LqHb9vvo7CgOp3lL9JrJHpgW1gGbSkz8yN42kP30T93" crossorigin="anonymous">

    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../bootstrap-5.3.3-dist/css/bootstrap-grid.min.css">

    <!-- ======== FONT LINKS ======== -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- ======== Font Awesome for Icons ======== -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('Font-awesome/js/all.min.js') }}">

    <!-- ======== Splide CSS ======== -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.9/dist/css/splide.min.css">
    <link rel="stylesheet" href="{{ asset('Splide/css/splide.min.css') }}">

    <!-- Include Slick CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">
    <link rel="stylesheet" href="{{ asset('Slick/css/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Slick/css/slick-theme.min.css') }}">

    <!-- Bootstrap CSS (CDN link) -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZk8Gbtq8A5LfJpHkmM8f9r57fFh96VAt9gseF1M2bV5BGF1y8lJ5r" crossorigin="anonymous">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css"
        integrity="sha512-+EoPw+Fiwh6eSeRK7zwIKG2MA8i3rV/DGa3tdttQGgWyatG/SkncT53KHQaS5Jh9MNOT3dmFL0FjTY08And/Cw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />



    <!-- FlipBook -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@dearhive/dearflip-jquery-flipbook@1.7.3/dflip/css/dflip.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@dearhive/dearflip-jquery-flipbook@1.7.3/dflip/css/themify-icons.min.css" />



    <!-- ======== CSS LINKS ======== -->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
    <link rel="stylesheet" href="{{ asset('css/feedback.css') }}">
    <link rel="stylesheet" href="{{ asset('css/photo/photo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/info-officer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/news-bulletins.css') }}">
    <link rel="stylesheet" href="{{ asset('css/BulletinTemplete.css') }}">

    <!-- ADDED -->
    <link rel="stylesheet" href="{{ asset('css/pnf.css') }}">
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/faq/faq.css') }}">
    <link rel="stylesheet" href="{{ asset('css/marquee.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about/intro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about/staffs.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project/project.css') }}">
    <link rel="stylesheet" href="{{ asset('css/research/research.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bulletin/bulletin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/photo/photo_layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project/project_desc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bulletin/bulletin-flip.css') }}">
    <link rel="stylesheet" href="{{ asset('css/searchresults/searchresults.css') }}">


    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/themify-icons/1.0.1/css/themify-icons.min.css">

    <link rel="stylesheet" href="https://giwmscdnone.gov.np/static/assets/css/style.css?v=3">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"
        integrity="sha512-GWzVrcGlo0TxTRvz9ttioyYJ+Wwk9Ck0G81D+eO63BaqHaJ3YZX9wuqjwgfcV/MrB2PhaVX9DkYVhbFpStnqpQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>

    <script async src="https://www.google.com/recaptcha/api.js"></script>



</head>

<body>

    @php

        $tabIndex = 1;

    @endphp

    <div class="wrapper" id="wrapper">

        @include('frontend.header')

    </div>

    <div class="wrapper" id="wrapper">

        @php
            $tabIndex = 9;
        @endphp

        @include('frontend.menu')

    </div>

    @yield('content')

    @include('frontend.includes.footer')


</body>

</html>
