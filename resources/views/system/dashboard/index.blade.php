@extends('system.layouts.master')

@section('content')
<section class="content">
        <div class="container-fluid">
            {{-- Stats Starts --}}
            @include('system.dashboard.includes.stats')
            {{-- Stats Ends --}}

            <div class="card m-3">
                {{-- Highlight Starts --}}
                @include('system.dashboard.includes.reminders', [
                    'title' => 'Hightlights',
                    'items' => $documents,
                ])
                {{-- Highlight Starts --}}
                @include('system.dashboard.includes.reminderspopup', [
                    'title' => 'Popup',
                    'items' => $documents,
                ])
            </div>
        </div>
    </section>
@endsection
