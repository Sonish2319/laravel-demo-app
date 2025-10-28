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

@section('create')
@endsection

@section('headings')
    <th>{{ translate('S.N') }}</th>
    <th>{{ translate('Name') }}</th>
    <th>{{ translate('Email') }}</th>
    <th>{{ translate('Subject') }}</th>
    <th>{{ translate('Message') }}</th>
    <th>{{ translate('Mailed') }}</th>
    <th>{{ translate('Date') }}</th>
    @if (checkPermission($indexUrl . '/*' . '/edit', 'PUT') || checkPermission($indexUrl . '/*', 'DELETE'))
        <th>{{ translate('Action') }}</th>
    @endif
@endsection

@section('data')
    @foreach ($items as $key => $item)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $item->first_name . ' ' . $item->last_name }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->subject }}</td>
            <td>{{ $item->message }}</td>
            <td>
                {!! $item->is_mail
                    ? '<p class="badge badge-success">' . translate('Sent') . '</p>'
                    : '<p class="badge badge-danger">' . translate('Not Sent') . '</p>' !!}
            </td>
            <td>{{ $item->created_at->format('Y-m-d') }}</td>


            @if (checkPermission($indexUrl . '/*' . '/edit', 'PUT') || checkPermission($indexUrl . '/*', 'DELETE'))
                <td>
                    @include('system.partials.deleteButton')
                </td>
            @endif
        </tr>
    @endforeach
@endsection
