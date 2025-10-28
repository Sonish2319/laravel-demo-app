@extends('frontend.layouts.master')

@section('content')
    <!-- ======== MENU ENDS ======== -->
    <div class="main-content">
        <div class="pagenotfound">
            <h2>Page Not Found</h2>
            <div class="pagenotfound_img">
                <img src="{{ asset('img/404.png') }}" alt="">
            </div>
            <p>
                The page you request could not found. Try using the search box below or click on the homepage button
                to get there.
            </p>
            <button class="homepage_button">
                <a href="{{ url('/') }}" style="color: white;">Go To Homepage</a>
            </button>
        </div>
    </div>
    <!-- ======== MAIN BODY ENDS ======== -->
@endsection
