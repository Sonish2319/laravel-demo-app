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
    <th>{{ translate('Label') }}</th>
    <th>{{ translate('Slug') }}</th>
    <th style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;">{{ translate('Image') }}
    </th>
    <th style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;">
        {{ translate('Value Eng') }}</th>
    <th style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;">{{ translate('Value Np') }}
    </th>
    <th>{{ translate('Status') }}</th>
    <th>{{ translate('Action') }}</th>
@endsection

@section('data')
    @foreach ($items as $key => $item)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $item->label }}</td>
            <td>{{ $item->slug ?? 'N/A' }}</td>
            <td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis;">
                @if ($item->type === 'file')
                    @if ($item->value == null)
                        {!! indexImagePreview($item) !!}
                    @else
                        <a class="test-popup-link" href="{{ asset('uploads/config/' . $item->value) }}">
                            <img src="{{ asset('uploads/config/' . $item->value) }}" width="100px" class="img-thumbnail"
                                alt="{{ $item->value }}">
                        </a>
                    @endif
                @endif
            </td>
            <td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;">
                {!! $item->value_en !!}
            </td>
            <td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;">
                {!! $item->value_np !!}
            </td>
            <td>{!! statusBadge($item, $indexUrl) !!}</td>
            <td>
                @include('system.partials.editButton')
                @include('system.partials.deleteButton')
            </td>
        </tr>
    @endforeach
@endsection

@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"
        integrity="sha512-IsNh5E3eYy3tr/JiX2Yx4vsCujtkhwl7SLqgnwLNgf04Hrt9BT9SXlLlZlWx+OK4ndzAoALhsMNcCmkggjZB1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            $('.test-popup-link').magnificPopup({
                type: 'image'
            });
        });
    </script>
@endsection
