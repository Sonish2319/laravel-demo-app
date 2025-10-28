@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <section class="about-page">
            <!-- HEADER -->
            <div class="banner-section">
                <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                    alt="Banner Image">
                <p class="banner-text">{{ translate($menu->title) }}</p>
            </div>
            <!-- Breadcrumb -->
            <div class="container">
                <div class="nav-content_container">
                    <div class="content-container">
                        <div>
                            <ul class="breadcrumb">
                                <li class="first-text">
                                    <a href="#" aria-label="Navigate to About page">{{ translate('About') }}</a>
                                </li>
                                <li class="second-text">
                                    <a href="#"
                                        aria-label="Navigate to Introduction page">{{ translate($menu->title) }}</a>
                                </li>
                            </ul>
                        </div>

                        <div class="main-title"> {{ isset($data) ? translate($data->title) : '' }}</div>

                        <div class="about_desc">
                            <p>
                                {{-- {!! isset($data) ? translate($data->description) : '' !!} --}}
                                @if (app()->getLocale() === 'en')
                                    {!! isset($data) ? $data->description_eng : '' !!}
                                @else
                                    {!! isset($data) ? $data->description_np : '' !!}
                                @endif
                            </p>
                            <div class="about-img">
                                @if ($data && $data->files()->exists())
                                    <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset($data->files()->value('path')) }}"
                                        alt="Information Image">
                                @endif
                            </div>
                        </div>

                    </div>
                    @include('frontend.includes.sidemenu')
                </div>
            </div>
        </section>
    </main>
    <!-- ======== CONTENT ENDS ======== -->
@endsection
