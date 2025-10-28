@extends('system.layouts.index')


@section('search')
    <x-system.form :action="$indexUrl">
        <x-slot name="inputs">
            <x-system.search :input="[
                'name' => 'keyword',
                'value' => Request::input('keyword') ?? old('keyword'),
                'placeholder' => 'Enter Keyword',
            ]" />

        </x-slot>
    </x-system.form>
@endsection

@section('headings')
    <th>{{ translate('S.N') }}</th>
    <th>{{ translate('Name') }}</th>
    <th>{{ translate('Email') }}</th>
    <th>{{ translate('Position') }}</th>
    <th>{{ translate('Designation') }}</th>
    {{-- <th>{{ translate('Joined Date') }}</th> --}}
    {{-- <th>{{ translate('Exited Date') }}</th> --}}
    <th>{{ translate('Rank') }}</th>
    <th>{{ translate('Photo') }}</th>
    <th>{{ translate('Status') }}</th>
    @if (checkPermission($indexUrl . '/*' . '/edit', 'POST') || checkPermission($indexUrl . '/*', 'DELETE'))
        <th>{{ translate('Action') }}</th>
    @endif
@endsection

@section('data')
    @foreach ($items as $key => $item)
        <tr>
            <td>{{ translate($key + 1) }}</td>
            <td>{{ translate($item->name ?? null) ?? 'N/A' }}</td>
            <td>{{ $item->email ?? 'N/A' }}</td>
            <td>{{ translate($item->position->title ?? null) ?? 'N/A' }}</td>
            <td>{{ translate($item->designation->title ?? null) ?? 'N/A' }}</td>
            {{-- <td>{{ translate($item->joined_date) ?? 'N/A' }}</td> --}}
            {{-- <td>{{ translate($item->exited_date) ?? 'N/A' }}</td> --}}
            {{-- <td>{!! indexImagePreview($item) !!}</td> --}}
            <td>{{ $item->rank ?? 'N/A' }}</td>

            <td>
                {!! file_exists($item->files()->value('path')) ? indexImagePreview($item) : '-' !!}
            </td>
            <td>{!! statusBadge($item, $indexUrl) !!}</td>
            @if (checkPermission($indexUrl . '/*' . '/edit', 'POST') || checkPermission($indexUrl . '/*', 'DELETE'))
                <td>
                    @include('system.partials.editButton')
                    @include('system.partials.deleteButton')
                    @include('system.partials.showButton')
                </td>
            @endif
        </tr>
    @endforeach
@endsection
