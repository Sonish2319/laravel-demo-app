@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <div class="banner-section">
            <img src="../../src/img/7.jpg" alt="">
            <p class="banner-text">{{ translate('Photos') }}</p>
        </div>
        <div class="container">
            <div>
                <ul class="breadcrumb">
                    <li class="first-text">
                        <a href="#">{{ translate('About') }}</a>
                    </li>

                    <li class="second-text">
                        <a href="#">{{ translate('Gallery') }}</a>
                    </li>


                    <li class="second-text">
                        <a href="#">{{ translate('Photos') }}</a>
                    </li>
                </ul>
            </div>

            <div class="gallery">
                <div class="gallery_title">Agro-Meteorological Advisory</div>
                <div class="gallery-main-content">
                    <div class="gallery__content" data-aos="fade-up" data-aos-duration="1200">
                        <div class="gallery__box">
                            <a href="../../src/img/1.jpg" class="gallery">
                                <img src="../../src/img/1.jpg" alt="">
                            </a>
                        </div>

                        <div class="gallery__box">
                            <a href="../../src/img/2.jpg" class="gallery">
                                <img src="../../src/img/2.jpg" alt="">
                            </a>
                        </div>

                        <div class="gallery__box">
                            <a href="../../src/img/3.jpg" class="gallery">
                                <img src="../../src/img/3.jpg" alt="">
                            </a>
                        </div>

                        <div class="gallery__box">
                            <a href="../../src/img/4.jpg" class="gallery">
                                <img src="../../src/img/4.jpg" alt="">
                            </a>
                        </div>

                        <div class="gallery__box">
                            <a href="../../src/img/5.jpg" class="gallery">
                                <img src="../../src/img/5.jpg" alt="">
                            </a>
                        </div>

                        <div class="gallery__box">
                            <a href="../../src/img/6.jpg" class="gallery">
                                <img src="../../src/img/6.jpg" alt="">
                            </a>
                        </div>

                        <div class="gallery__box">
                            <a href="../../src/img/7.jpg" class="gallery">
                                <img src="../../src/img/7.jpg" alt="">
                            </a>
                        </div>

                        <div class="gallery__box">
                            <a href="../../src/img/8.jpg" class="gallery">
                                <img src="../../src/img/8.jpg" alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- ======== CONTENT ENDS ======== -->
@endsection
