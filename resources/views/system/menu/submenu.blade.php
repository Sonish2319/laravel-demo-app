@extends('system.layouts.index')

@section('content')
    <h2>Submenu for {{ $menu->title_eng }}</h2>
    <p>Number of submenus: {{ $submenuCount }}</p>

    <ul>
        @foreach ($menu->children as $submenu)
            <li>{{ $submenu->title_eng }}</li>
        @endforeach
    </ul>
@endsection
