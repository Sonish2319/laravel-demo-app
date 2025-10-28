@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <div class="banner-section">
            <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                alt="Image">
            <p class="banner-text">{{ translate('Photo') }}</p>
        </div>
        <div class="container">
            <div>
                <ul class="breadcrumb">
                    <li class="first-text">
                        <a href="#">{{ translate('About') }}</a>
                    </li>
                    <li class="second-text">
                        <a href="{{ url()->previous() }}">{{ translate('Gallery') }}</a>
                    </li>
                    <li class="second-text">
                        <a href="#">{{ translate('Photo') }}</a>
                    </li>
                </ul>
            </div>

            <div class="gallery">
                <div class="gallery_title">{{ translate($data->title) }}</div>
                <div class="gallery-main-content">
                    <div class="gallery__content" data-aos="fade-up" data-aos-duration="1200">
                        @foreach ($data->files()->get() as $item)
                            <div class="gallery__box">
                                <a href="{{ asset($item->path) }}" class="gallery">
                                    <img src="{{ asset($item->path) }}" alt="Image">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- ======== CONTENT ENDS ======== -->
@endsection
