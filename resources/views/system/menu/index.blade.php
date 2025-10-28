@extends('system.layouts.index')

{{-- @dd($items[0]->title) --}}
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

{{-- @dd($items->pluck('slug')) --}}

@php
    $sub_parentId = request()->query('parent_id');
@endphp

{{-- @if ($sub_parentId == 13 || $sub_parentId == 14)
    @section('create')
    @endsection
@endif --}}

@php
    $slug = App\Models\System\Menu::where('id', request()->query('parent_id'))->value('slug');
@endphp

@if ($slug == 'publication' || $slug == 'agro-met-bulletin')
    @section('create')
    @endsection
@endif



@section('headings')
    <th>{{ translate('S.N') }}</th>
    <th>{{ translate('Title') }}</th>
    <th>{{ translate('URL') }}</th>
    <th>{{ translate('Rank') }}</th>
    <th>{{ translate('Status') }}</th>
    <th>{{ translate('Action') }}</th>
@endsection
@section('data')
    @foreach ($items as $key => $item)
        <tr>
            <td>{{ translate($key + 1) }}</td>
            <td>{{ translate($item->title) ?? '-' }}</td>
            <td>{{ $item->url ?? '-' }}</td>
            <td>{{ translate($item->rank) ?? '-' }}</td>
            <td>{!! statusBadge($item, $indexUrl) !!}</td>
            <td>
                @include('system.partials.editButton')
                @include('system.partials.deleteButton')
                @if ($sub_parentId)
                    <a href="{{ route('menus.index', ['parent_id' => $item->id]) }}" class='btn btn-info btn-sm'>Sub
                        menus
                        {{ count($item->children) > 0 ? '(' . count($item->children) . ')' : '' }}</a>
                @else
                    @if (!$item->parent_id)
                        <a href="{{ route('menus.index', ['parent_id' => $item->id]) }}" class='btn btn-info btn-sm'>Sub
                            menus
                            {{ count($item->children) > 0 ? '(' . count($item->children) . ')' : '' }}</a>
                    @endif
                @endif
            </td>
        </tr>
    @endforeach
@endsection
