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
    <th>{{ translate('Document Type') }}</th>
    {{-- <th>{{ translate('Document Sub Type') }}</th> --}}
    <th>{{ translate('Rank') }}</th>
    <th>{{ translate('Status') }}</th>
    @if (checkPermission($indexUrl . '/*/edit', 'GET'))
        <th>{{ translate('Highlights') }}</th>
        <th scope="col">{{ translate('Is PopUp Notice ?') }}</th>
    @endif
    @if (checkPermission($indexUrl . '/*/edit', 'PUT') || checkPermission($indexUrl . '/*', 'DELETE'))
        <th>{{ translate('Action') }}</th>
    @endif
@endsection

@section('data')
    @foreach ($items as $key => $item)
        <tr>
            <td>{{ translate($key + 1) }}</td>
            <td>{{ translate($item->title) ?? '-' }}</td>
            <td>{{ translate($item->documentType->title) ?? '-' }}</td>
            {{-- <td>{{ $item->subDocumentType ? translate($item->subDocumentType->title) : '-' }}</td> --}}
            <td>{{ $item->rank ?? '-' }}</td>
            <td>
                {!! statusBadge($item, $indexUrl) !!}
            </td>

            @if (checkPermission($indexUrl . '/*/edit', 'GET'))
                <td>
                    @if (!$item->is_marquee)
                        <x-system.modal :input="[
                            'route' => 'toggleMarqueeStatus',
                            'title' => 'Add Date',
                            'btn-title' => 'No',
                            'btnColor' => 'danger',
                            'primaryBtn' => 'Change',
                            'method' => 'post',
                            'id' => 'document-' . $item->id,
                        ]">
                            <x-slot name="body">
                                <input type="hidden" name="modal_id" value="{{ $item->id }}">
                                {{-- Returned Date --}}
                                <div class="form-group row">
                                    <label for="published_date_{{ $item->id }}"
                                        class="col-sm-4">{{ translate(formatter('published_date')) }}
                                        <span class="text text-danger">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control np_date" name="marquee_published_date"
                                            id="marquee_published_date_{{ $item->id }}"
                                            value="{{ $item->id == old('modal_id') ? old('published_date') : $item->published_date ?? '' }}"
                                            placeholder="YYYY-MM-DD" required>

                                        <div class="text-start">
                                            <span class="text text-danger date-error"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="expiry_date_{{ $item->id }}"
                                        class="col-sm-4">{{ translate(formatter('expiry_date')) }}
                                        <span class="text text-danger">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control np_date" name="marquee_expiry_date"
                                            id="marquee_expiry_date_{{ $item->id }}"
                                            value="{{ $item->id == old('modal_id') ? old('expiry_date') : $item->expiry_date ?? '' }}"
                                            placeholder="YYYY-MM-DD" required>

                                        <div class="text-start">
                                            <span class="text text-danger date-error"></span>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name='document_id' value={{ $item->id }}>
                                <input type="hidden" name='action' value="yes">
                            </x-slot>
                        </x-system.modal>
                    @else
                        <form action="{{ route('toggleMarqueeStatus') }}" method="POST">
                            @csrf
                            <input type="hidden" name='action' value="no">

                            <input type="hidden" name='document_id' value={{ $item->id }}>

                            <button class="btn btn-success btn-sm">Yes</button>
                        </form>
                    @endif

                </td>
                {{-- <td>
                {!! noticeDocumentBadge($item, route('files.index')) !!}
            </td> --}}

                <td>
                    @php
                        $firstFile = $item->files->first();
                    @endphp
                    @if ($firstFile->is_notice === 0)
                        <x-system.modal :input="[
                            'route' => 'toggleNoticeStatus',
                            'title' => 'Add Pop-Up Dates',
                            'btn-title' => 'No',
                            'btnColor' => 'danger',
                            'primaryBtn' => 'Change',
                            'method' => 'post',
                            'id' => 'files-' . $item->id,
                        ]">
                            <x-slot name="body">
                                <input type="hidden" name="file_id" value="{{ $item->id }}">
                                <div class="form-group row">
                                    <label for="published_date_{{ $item->id }}"
                                        class="col-sm-4">{{ translate(formatter('published_date')) }} {{ 'B.S.' }}
                                        <span class="text text-danger">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control np_date1" name="notice_published_date"
                                            id="notice_published_date_{{ $item->id }}"
                                            value="{{ $item->id == old('file_id') ? old('published_date') : $item->published_date['eng'] ?? '' }}"
                                            placeholder="YYYY-MM-DD" required>

                                        <div class="text-start">
                                            <span class="text text-danger date-error"></span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Expiry Date --}}
                                <div class="form-group row">
                                    <label for="expiry_date_{{ $item->id }}"
                                        class="col-sm-4">{{ translate(formatter('expiry_date')) }} {{ 'B.S.' }}
                                        <span class="text text-danger">*</span>
                                    </label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control np_date1" name="notice_expiry_date"
                                            id="notice_expiry_date_{{ $item->id }}"
                                            value="{{ $item->id == old('file_id') ? old('expiry_date') : $item->expiry_date['eng'] ?? '' }}"
                                            placeholder="YYYY-MM-DD" required>

                                        <div class="text-start">
                                            <span class="text text-danger date-error"></span>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name='action' value="yes">
                            </x-slot>
                        </x-system.modal>
                    @else
                        <form action="{{ route('toggleNoticeStatus') }}" method="POST">
                            @csrf
                            <input type="hidden" name="action" value="no">
                            <input type="hidden" name="file_id" value="{{ $item->id }}">
                            <button class="btn btn-success btn-sm">Yes</button>
                        </form>
                    @endif
                </td>
            @endif

            @if (checkPermission($indexUrl . '/*/edit', 'PUT') || checkPermission($indexUrl . '/*', 'DELETE'))
                <td>
                    @include('system.partials.editButton', ['url' => route('documents.edit', $item->id)])
                    @include('system.partials.deleteButton', [
                        'url' => route('documents.destroy', $item->id),
                    ])
                </td>
            @endif
        </tr>
    @endforeach
@endsection
