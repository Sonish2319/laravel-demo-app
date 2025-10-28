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
    <th>{{ translate('Title') }}</th>
    {{-- <th>{{ translate('Slug') }}</th> --}}
    <th>{{ translate('Rank') }}</th>
    <th>{{ translate('Status') }}</th>
    @if (checkPermission($indexUrl . '/*' . '/edit', 'PUT') || checkPermission($indexUrl . '/*', 'DELETE'))
        <th>{{ translate('Action') }}</th>
    @endif
@endsection

@section('data')
    @foreach ($items as $key => $item)
        <tr>
            <td>{{ translate($key + 1) }}</td>
            <td>{{ translate($item->title) ?? 'N/A' }}</td>
            {{-- <td>{{ translate($item->slug) ?? 'N/A' }}</td> --}}
            <td>{{ translate($item->rank) ?? 'N/A' }}</td>
            <td>{!! statusBadge($item, $indexUrl) !!}</td>
            @if (checkPermission($indexUrl . '/*' . '/edit', 'PUT') || checkPermission($indexUrl . '/*', 'DELETE'))
                <td>
                    @include('system.partials.editButton')
                    @include('system.partials.deleteButton')
                </td>
            @endif
        </tr>
    @endforeach
@endsection
