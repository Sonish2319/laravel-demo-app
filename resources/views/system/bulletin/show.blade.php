@extends('system.layouts.show')



@section('content-first-left')
    {{-- Name --}}
    <x-system.detail :input="[
        'label' => 'Title',
        'value' => $item->title ?? 'N/A',
    ]" />

    {{-- Name --}}
    <x-system.detail :input="[
        'label' => 'Date',
        'value' => $item->published_date ?? 'N/A',
    ]" />
@endsection


@section('content-first-right')
    <div class="text-end">
        {{-- Edit --}}
        <a href="{{ asset($item->files()->value('path')) }}" class="image-link" alt="Image">
            <img src="{{ asset($item->files()->value('path')) }}" alt="" width="250px" class="img-thumbnail">
        </a>
    </div>
@endsection

@section('content-second')
    <hr>
    <h3>
        Contents
    </h3>
    <hr>
    <div class="card">
        <div class="card-body text-justify">
            {!! $item->description !!}
        </div>
    </div>
@endsection
