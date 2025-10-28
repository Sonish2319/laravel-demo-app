@extends('system.layouts.form')


@section('form')
    @php
        if (isset($item)) {
            $title = json_decode($item->title, true);
        }
    @endphp

    {{-- Parent Menu --}}
    {{-- <x-system.select :input="[
        'name' => 'parent_id',
        'label' => 'Document Type',
        'required' => false,
        'options' => $parentDocumentType,
        'value' => $item->parent_id ?? old('parent_id'),
    ]" /> --}}

    {{-- title English --}}
    <x-system.input :input="[
        'name' => 'title[eng]',
        'label' => 'Title (English)',
        'value' => $title['eng'] ?? old('title.eng'),
        'autofocus' => true,
        'maxlength' => 50,
    ]" />

    {{-- title (Nepali) --}}
    <x-system.input :input="[
        'name' => 'title[np]',
        'label' => 'Title (Nepali)',
        'class' => 'nepali-input',
        'required' => false,
        'value' => $title['np'] ?? old('title.np'),
        'maxlength' => 75,
    ]" />

    {{-- Rank --}}
    <x-system.input :input="[
        'name' => 'rank',
        'type' => 'number',
        'required' => false,
        'value' => $item->rank ?? old('rank'),
    ]" />

    {{-- Status --}}
    <x-system.radio :input="[
        'name' => 'status',
        'options' => $status,
        'value' => $item->status ?? true,
    ]" />
@endsection
