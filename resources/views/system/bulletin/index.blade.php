@extends('system.layouts.index')

@section('search')
    <x-system.form :action="$indexUrl">
        <x-slot name="inputs">
            <x-system.search :input="[
                'name' => 'keyword',
                'value' => Request::input('keyword') ?? old('keyword'),
                'placeholder' => 'Enter Keyword',
            ]" />

            <x-system.select-search :input="[
                'name' => 'bulletin_type',
                'options' => $bulletinTypes,
                'value' => Request::input('bulletin_type') ?? old('bulletin_type'),
                'placeholder' => 'Select Bulletin Type',
                'label' => null,
            ]" />

            <x-system.select-search :input="[
                'name' => 'created_by',
                'options' => $users,
                'value' => Request::input('created_by') ?? old('created_by'),
                'placeholder' => 'Select Creator',
            ]" />
        </x-slot>
    </x-system.form>
@endsection

@section('headings')
    <th>{{ translate('S.N') }}</th>
    <th>{{ translate('Title') }}</th>
    <th>{{ translate('Bulletin Type') }}</th>
    <th>{{ translate('Created By') }}</th>
    <th>{{ translate('Published date') }}</th>
    <th>{{ translate('Rank') }}</th>
    <th>{{ translate('Status') }}</th>
    @if (checkPermission($indexUrl . '/*/edit', 'POST') || checkPermission($indexUrl . '/*', 'DELETE'))
        <th>{{ translate('Action') }}</th>
    @endif
@endsection
@section('data')
    @foreach ($items as $key => $item)
        <tr>
            <td>{{ translate($key + 1) }}</td>
            <td>{{ translate($item->title ?? null) ?? '-' }}</td>
            <td>{{ translate($item->documentType->title ?? null) ?? '-' }} </td>
            <td>{{ $item->createdBy->name ?? '-' }}</td>
            <td>{{ translate($item->published_date ?? null) ?? '-' }}</td>
            <td>{{ $item->rank ?? '-' }}</td>
            <td>{!! statusBadge($item, $indexUrl) !!}</td>
            @if (checkPermission($indexUrl . '/*' . '/edit', 'POST') || checkPermission($indexUrl . '/*', 'DELETE'))
                <td>
                    {{-- @if (authUser()->role_id != 1) --}}
                    @include('system.partials.editButton')
                    {{-- @endif --}}
                    @include('system.partials.deleteButton')
                    @if (translate($item->documentType->title) != 'Bulletin')
                        @include('system.partials.showButton')
                    @endif
                </td>
            @endif
        </tr>
    @endforeach
@endsection
