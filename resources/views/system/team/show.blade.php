@extends('system.layouts.show')



@section('content-first-left')
    {{-- Name --}}
    <x-system.detail :input="[
        'label' => 'Name',
        'value' => $item->name ?? 'N/A',
    ]" />

    {{-- Designation --}}
    <x-system.detail :input="[
        'label' => 'Designation',
        'value' => $item->designation ?? 'N/A',
    ]" />

    {{-- Rank --}}
    <x-system.detail :input="[
        'label' => 'Rank',
        'value' => $item->rank ?? 'N/A',
    ]" />

    {{-- Link --}}
    <x-system.detail :input="[
        'label' => 'Link',
        'value' => $item->link ?? '',
    ]" />

    <x-system.detail :input="[
        'label' => 'Interest',
        'value' => is_string($item->interest)
            ? implode(', ', json_decode($item->interest, true) ?? [])
            : implode(', ', $item->interest ?? []),
    ]" />


    {{-- Status --}}
    <x-system.detail :input="[
        'label' => 'Status',
        'isLink' => true,
        'value' => statusBadge($item, $indexUrl),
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
        Description
    </h3>
    <hr>
    <div class="card">
        <div class="card-body text-justify">

            @if (app()->getLocale() == 'np')
                {!! $item->description_np !!}
            @else
                {!! $item->description_eng !!}
            @endif


        </div>
    </div>
@endsection
