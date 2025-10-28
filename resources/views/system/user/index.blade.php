@extends('system.layouts.index')

@section('search')
    <x-system.form :action="$indexUrl">

        <x-slot name="inputs">
            <x-system.search :input="[
                'name' => 'keyword',
                'value' => Request::input('keyword') ?? old('keyword'),
                'placeholder' => 'Enter Username',
            ]" />

            <x-system.select-search :input="[
                'name' => 'role_id',
                'label' => 'Role',
                'options' => $roles ?? [],
                'value' => Request::input('role_id') ?? old('role_id'),
            ]" />

        </x-slot>
    </x-system.form>
@endsection

@section('headings')
    <th>{{ translate('S.N') }}</th>
    <th>{{ translate('Name') }}</th>
    <th>{{ translate('Username') }}</th>
    <th>{{ translate('Role') }}</th>
    <th> {{ translate('Password Status') }}</th>
    <th>{{ translate(' Account Status') }}</th>
    @if (checkPermission($indexUrl . '/*' . '/edit', 'PUT') ||
            checkPermission($indexUrl . '/*', 'DELETE') ||
            checkPermission('resend-password/*', 'GET'))
        <th>{{ translate('Action') }}</th>
    @endif
@endsection

@section('data')
    @foreach ($items as $key => $item)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->username ?? '' }}</td>

            <td>
                @if ($item->role->slug === 'super_admin')
                    <p class="badge badge-success">{{ translate(Str::ucfirst($item->role->name)) }}</p>
                @else
                    <p class="badge badge-info">{{ translate(Str::ucfirst($item->role->name)) }}</p>
                @endif
            </td>

            <td>
                @if ($item->is_password_set)
                    <span class="badge badge-success">{{ translate('Set') }}</span>
                @else
                    <span class="badge badge-warning">{{ translate('Pending') }}</span>
                @endif
            </td>
            <td>{!! statusBadge($item, $indexUrl) !!}</td>
            @if (checkPermission($indexUrl . '/*' . '/edit', 'PUT') ||
                    checkPermission($indexUrl . '/*', 'DELETE') ||
                    checkPermission('resend-password/*', 'GET'))
                <td>
                    @include('system.partials.editButton')
                    {{-- @include('system.partials.deleteButton') --}}
                    @if ($item->role->slug !== 'super_admin')
                        @include('system.partials.deleteButton')
                    @endif
                    @if (checkPermission('resend-password/*', 'GET'))
                        <x-system.button :input="[
                            'title' => translate('Resend Password'),
                            'btnType' => 'info',
                            'anchor' => true,
                            'icon' => 'fas fa-recycle',
                            'disabled' => $item->is_password_set,
                            'link' => [
                                'route' => 'resendPassword',
                                'params' => $item->id,
                            ],
                        ]" />
                    @endif
                </td>
            @endif
        </tr>
    @endforeach
@endsection
<style>
    .text-faded {
        color: #b0b0b0;
    }
</style>
@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
    </script>
@endsection
