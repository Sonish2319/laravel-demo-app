@extends('system.layouts.show')



@section('content-first-left')
    {{-- Name --}}
    <x-system.detail :input="[
        'label' => 'Name',
        'value' => $item->name ?? 'N/A',
    ]" />

    {{-- Position --}}
    <x-system.detail :input="[
        'label' => 'Position',
        'value' => $item->position->title ?? 'N/A',
    ]" />

    {{-- Joined Date --}}
    <x-system.detail :input="[
        'label' => 'Joined Date',
        'value' => $item->joined_date ?? 'N/A',
    ]" />

    {{-- Retired Date --}}
    {{-- <x-system.detail :input="[
        'label' => 'Retired Date',
        'value' => $item->exited_date ?? 'N/A',
    ]" /> --}}

    {{-- Rank --}}
    <x-system.detail :input="[
        'label' => 'Rank',
        'value' => $item->rank ?? 'N/A',
    ]" />

    {{-- Status --}}
    <x-system.detail :input="[
        'label' => 'Status',
        'isLink' => true,
        'value' => statusBadge($item, $indexUrl),
    ]" />
@endsection


@section('content-first-right')
    <div class= "text-end ">
        {{-- Edit --}}
        <a href="{{ asset($item->files()->value('path')) }}" class="image-link">
            <img src="{{ asset($item->files()->value('path')) }}" alt="" height="250px" class= "img-thumbnail">
        </a>
    </div>
@endsection
