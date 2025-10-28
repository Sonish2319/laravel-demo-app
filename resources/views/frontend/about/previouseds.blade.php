@extends('frontend.layouts.master')

@section('content')

    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <div class="banner-section">
            <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                alt="Image">
            <p class="banner-text">{{ translate($menu->title) }}</p>
        </div>

        <div class="container">
            <div>
                <ul class="breadcrumb">
                    <li class="first-text">
                        <a href="#">{{ translate('About') }}</a>
                    </li>
                    <li class="second-text">
                        <a href="#">{{ translate($menu->titles) }}</a>
                    </li>
                </ul>
            </div>
            <div class="research-team">
                <div class="research-team_title">{{ translate($menu->titles) }}</div>
                <div class="research-team_box">
                    <div class="team_box">

                        @if (!empty($data) && is_iterable($data))
                            @foreach ($data as $staff)
                                <div class="box">
                                    <div class="team_image">
                                        <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset($staff->files()->value('path')) }}"
                                            alt="Image">
                                    </div>
                                    <h5 class="team_name">{{ translate($staff->name) ?? '' }}</h5>
                                    <p class="team_position">{{ translate($staff->position->title) ?? '' }}</p>
                                    <p class="team_expertise">{{ translate($staff->designation->title) ?? '' }}</p>
                                    <p class="team_contact-info">
                                        <i class="fas fa-envelope" style="margin-right: 8px;"></i>
                                        <a href="">{{ translate($staff->email) ?? '' }}</a>
                                    </p>
                                </div>
                            @endforeach
                        @else
                            <p>No data available.</p>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- ======== CONTENT ENDS ======== -->
@endsection
