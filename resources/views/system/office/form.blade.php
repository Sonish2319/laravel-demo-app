@extends('system.layouts.form')

@section('form')
    {{-- Title English --}}
    <x-system.input :input="[
        'name' => 'title[eng]',
        'label' => 'Title (Eng)',
        'placeholder' => 'Title in English',
        'required' => true,
        'value' => $item->title['eng'] ?? old('title.eng'),
        'autofocus' => true,
    ]" />

    {{-- Title (Nepali) --}}
    <x-system.input :input="[
        'name' => 'title[np]',
        'label' => 'Title (Nepali)',
        'placeholder' => 'Title in Nepali',
        'class' => 'nepali-input',
        'required' => true,
        'value' => $item->title['np'] ?? old('title.np'),
        'autofocus' => true,
    ]" />

    {{-- slug --}}
    <x-system.input :input="[
        'name' => 'slug',
        'label' => 'Slug',
        'required' => true,
        'value' => $item->slug ?? old('slug'),
    ]" />

    {{-- Address English --}}
    <x-system.input :input="[
        'name' => 'address[eng]',
        'placeholder' => 'Address in English',
        'label' => 'Address (Eng)',
        'required' => true,
        'value' => $item->address['eng'] ?? old('address.eng'),
        'autofocus' => true,
    ]" />

    {{-- Address Nepali --}}
    <x-system.input :input="[
        'name' => 'address[np]',
        'label' => 'Address (Nepali)',
        'placeholder' => 'Address in Nepali',
        'class' => 'nepali-input',
        'required' => true,
        'value' => $item->address['np'] ?? old('address.np'),
        'autofocus' => true,
    ]" />

    {{-- Status --}}
    <x-system.radio :input="[
        'name' => 'status',
        'label' => 'Status',
        'options' => $status,
        'value' => $item->status ?? true,
    ]" />
@endsection
