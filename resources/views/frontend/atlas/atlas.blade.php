@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <section class="about-page">
            <!-- HEADER -->
            <div class="banner-section">
                <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                    alt="Image">
                <p class="banner-text">{{ translate($menu->title) }}</p>
            </div>
            <!-- Breadcrumb -->
            <div class="container">
                <div class="nav-content_container">
                    <div class="content-container">
                        <div>
                            <ul class="breadcrumb">
                                <li class="first-text">
                                    <a href="#">{{ translate($menu->title) }}</a>
                                </li>
                            </ul>
                        </div>

                        <div class="main-title">{{ translate($atlasData->title ?? '') ?? '' }}</div>

                        <div class="about_desc">
                            <p>
                                {{-- {!! translate($atlasData->description ?? '') !!} --}}
                                @if (app()->getLocale() === 'en')
                                    {!! isset($atlasData) ? $atlasData->description_eng : '' !!}
                                @else
                                    {!! isset($atlasData) ? $atlasData->description_np : '' !!}
                                @endif
                            </p>
                            <div class="about-img">
                                @if ($atlasData && $atlasData->files()->exists())
                                    <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset($atlasData->files()->value('path')) }}"
                                        alt="Image">
                                @else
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
