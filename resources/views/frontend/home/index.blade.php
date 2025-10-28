@extends('frontend.layouts.master')


@section('content')
    @if ($pop_up->isNotEmpty())
        <section id="home">
            @include('frontend.popup')
        </section>
    @endif

    <div class="wrapper" id="wrapper">
        @include('frontend.highlights')
    </div>

    <div class="wrapper" id="wrapper">

        <!-- ======== MAIN BODY STARTS ======== -->
        <main>

            @include('frontend.home')

            @include('frontend.about')

        </main>

        <!-- ======== MAIN BODY ENDS ======== -->

        @include('frontend.gallery')

        @include('frontend.information')

        @include('frontend.feedback')

    </div>

    @include('frontend.map_officer')
@endsection
