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
                        <a href="#">{{ translate($menu->title) }}</a>
                    </li>
                </ul>
            </div>

            <div class="research-team">
                <div class="research-team_title">{{ translate($menu->title) }}</div>
                <div class="research-team_box">
                    <div class="team_box">

                        @foreach ($data as $staff)
                            <div class="box">
                                <div class="team_image">
                                <img src="{{ session('low_bandwidth') 
                                    ? asset('') 
                                    : ($staff->files()->value('path') 
                                        ? asset($staff->files()->value('path')) 
                                        : asset('images/default_image.jpg')) }}" 
                                    alt="Image">
                                </div>
                                <h5 class="team_name">{{ translate($staff->name) ?? '' }}</h5>
                                <p class="team_position">{{ translate($staff->position->title ?? null) ?? '' }}</p>
                                <p class="team_expertise">{{ translate($staff->designation->title ?? null) ?? '' }}</p>
                                <p class="team_contact-info">
                                    <i class="fas fa-envelope" style="margin-right: 8px;"></i>
                                    <a href="">{{ $staff->email ?? '' }}</a>
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- ======== CONTENT ENDS ======== -->
@endsection
