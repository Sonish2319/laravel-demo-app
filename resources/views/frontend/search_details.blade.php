@extends('frontend.layouts.master')

@section('content')
    <!-- ======== MENU ENDS ======== -->
    <div class="main-content">
        <div class="">
            <br>
            {{-- <h2>{{ translate('Search Results for the keyword') }}: "{{$searchKeyword}}"</h2> --}}
            <p>
                <div class="container">
                    <div class="card">
                        <h1 class="title">
                            {{ isset($searchDetails->title) ? translate($searchDetails) 
                            : translate($searchDetails->name) }}
                        </h1>
                        <div class="description">
                            {!! isset($searchDetails->description) ? $searchDetails->description : '' !!}
                        </div>
                    </div>
                </div>
                <br><br>
            </p>
            <br><br>
        </div>
    </div>
    <!-- ======== MAIN BODY ENDS ======== -->
@endsection
