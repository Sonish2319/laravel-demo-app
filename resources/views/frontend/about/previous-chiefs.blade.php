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

                        @if (!empty($data) && is_iterable($data))
                            @foreach ($data as $staff)
                                <div class="box">
                                    <div class="team_image">
                                    <img 
                                        src="{{ session('low_bandwidth') 
                                            ? asset('') 
                                            : (optional($staff->files()->first())->path 
                                                ? asset(optional($staff->files()->first())->path) 
                                                : asset('images/default_image.jpg')) }}" 
                                        alt="Image">
                                    </div>

                                    <h5 class="team_name">{{ translate(optional($staff)->name) ?? 'No name' }}</h5>

                                    <p class="team_position">
                                        {{ translate(optional($staff->position)->title) ?? 'No position' }}
                                    </p>

                                    <p class="team_expertise">
                                        {{ translate(optional($staff->designation)->title) ?? 'No designation' }}
                                    </p>

                                    <p class="team_expertise">
                                        {{ translate($staff->joined_date ?? 'N/A') ?? 'No joined date' }} 
                                        to 
                                        {{ translate($staff->exited_date ?? 'N/A') ?? 'No exited date' }}
                                    </p>

                                    <p class="team_contact-info">
                                        <i class="fas fa-envelope" style="margin-right: 8px;"></i>
                                        <a href="mailto:{{ $staff->email ?? '' }}">
                                            {{ translate($staff->email) ?? '' }}
                                        </a>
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
