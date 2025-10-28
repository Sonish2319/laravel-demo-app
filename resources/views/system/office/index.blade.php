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
    <th> {{ translate('Title') }}</th>
    <th>{{ translate('Slug') }}</th>
    <th>{{ translate('Address') }}</th>
    <th>{{ translate('Status') }}</th>
    @if (checkPermission($indexUrl . '/*' . '/edit', 'PUT') || checkPermission($indexUrl . '/*', 'DELETE'))
        <th>{{ translate('Action') }}</th>
    @endif
@endsection

@section('data')
    @foreach ($items as $key => $item)
        <tr>
            <td>{{ translate($key + 1) }}</td>
            <td>
                @php
                    $title = json_decode($item->title, true);
                @endphp

                @if (app()->getLocale() === 'np')
                    {{ $title['np'] ?? 'N/A' }}
                @else
                    {{ $title['eng'] ?? 'N/A' }}
                @endif
            </td>
            <td>{{ $item->slug ?? 'N/A' }}</td>
            <td>
                @php
                    $address = json_decode($item->address, true);
                @endphp

                @if (app()->getLocale() === 'np')
                    {{ $address['np'] ?? 'N/A' }}
                @else
                    {{ $address['eng'] ?? 'N/A' }}
                @endif
            <td>{!! statusBadge($item, $indexUrl) !!}</td>
            @if (checkPermission($indexUrl . '/*' . '/edit', 'PUT') || checkPermission($indexUrl . '/*', 'DELETE'))
                <td>
                    @include('system.partials.editButton')
                    @include('system.partials.deleteButton')
                    <a href="{{ route('users.index', ['item_id' => $item->id]) }}" class="btn btn-sm btn-primary">
                        Assign ({{ count($item->users ?? []) }})
                    </a>
                </td>
            @endif
        </tr>
    @endforeach
@endsection
