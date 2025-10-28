@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <div class="banner-section">
            <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                alt="">
            <p class="banner-text">{{ translate($menu->title) }}</p>
        </div>

        <div class="container">

            <div>
                <ul class="breadcrumb">
                    <li class="first-text">
                        <a href="#">{{ translate($menu->title) }}</a>
                    </li>
                </ul>
            </div>
            <div class="research-team">
                <div class="research-team_title">{{ translate($menu->title) }}</div>
                <div class="research-team_box">
                    <div class="team_box">
                        @foreach ($data as $team)
                            <a class="box" href="{{ url('/team', $team->id) }}">
                                <div class="team_image">
                                    <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset($team->files()->value('path')) }}"
                                        alt= "{{ translate($team->name) }}">
                                </div>
                                <h5 class="team_name">{{ translate($team->name) ?? '' }}</h5>
                                <p class="team_expertise">
                                    {{ app()->getlocale() === 'np' ? $team->designation_np ?? $team->designation_eng : $team->designation_eng ?? '' }}
                                </p>
                                <p class="team_contact-info">
                                    <i class="fas fa-envelope" style="margin-right: 8px;"></i>
                                    {{ $team->email ?? '' }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- ======== CONTENT ENDS ======== -->
@endsection
