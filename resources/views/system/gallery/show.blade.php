@extends('system.layouts.show')

@section('content-first-left')
    {{-- Name --}}
    <x-system.detail :input="[
        'label' => 'Name',
        'value' => $item->title ?? 'N/A',
    ]" />

    {{-- Rank --}}
    <x-system.detail :input="[
        'label' => 'Rank',
        'value' => $item->rank ?? 'N/A',
    ]" />

    {{-- Status --}}
    <x-system.detail :input="[
        'label' => 'Status',
        'isLink' => true,
        'value' => statusBadge($item, $indexUrl),
    ]" />
@endsection


@section('content-second')
    <hr>
    <div class="d-flex justify-content-between ">
        <h3>{{ translate('Images') }}</h3>
        <a href="{{ route('galleries.create', 'gallery_id=' . $item->id) }}" class="btn btn-primary"><i class="fa fa-plus"></i>
            {{ translate('Add Images') }}</a>
    </div>
    <hr>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">{{ translate('#') }}</th>
                <th scope="col">{{ translate('Image') }}</th>
                <th scope="col">{{ translate('Is Slider ?') }}</th>
                <th scope="col">{{ translate('Is Featured ?') }}</th>
                <th scope="col">{{ translate('Is PopUp Notice ?') }}</th>
                <th scope="col">{{ translate('Action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($item->files as $key => $item)
                <tr>
                    <th scope="row">{{ $key + 1 }}</th>
                    <td>
                        <a href="{{ asset($item->path) }}" class="image-link">
                            <img src="{{ asset($item->path) }}" alt="" width="150px" class="img-thumbnail">
                        </a>
                    </td>

                    <td>
                        @if ($item->is_slider)
                            <form action="{{ route('toggleSlider', $item->id) }}" method="POST"
                                id="toggle-slider-form-{{ $item->id }}">
                                @csrf
                                <input type="hidden" name="image_id" value="{{ $item->id }}">
                                <input type="hidden" name="badge_type" value="off">
                                <span class="badge badge-success"
                                    onclick="document.getElementById('toggle-slider-form-{{ $item->id }}').submit();"
                                    style="cursor: pointer;">
                                    Yes
                                </span>
                            </form>
                        @else
                            <p data-bs-toggle="modal" data-bs-target="#photo-{{ $item->id }}" style="cursor: pointer;">
                                <span class="badge badge-danger">{{ translate('No') }}</span>
                            </p>
                        @endif

                        <!-- Modal -->
                        <div class="modal fade" id="photo-{{ $item->id }}" tabindex="-1"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">
                                            {{ translate('Add Slider Description') }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" action="{{ route('toggleSlider', $item->id) }}">
                                            @csrf
                                            <input type="hidden" name="badge_type" value="on">

                                            <input type="hidden" name='image_id' value='{{ $item->id }}'>
                                            <div class="modal-body">
                                                <x-system.input :input="[
                                                    'name' => 'sub_description_en',
                                                    'label' => 'Short Description (English)',
                                                    'required' => false,
                                                    'isModal' => true,
                                                    'value' => $item->sub_description_en ?? old('sub_description_en'),
                                                ]" />

                                                <x-system.input :input="[
                                                    'name' => 'sub_description_np',
                                                    'label' => 'Short Description (Nepali)',
                                                    'required' => false,
                                                    'class' => 'nepali-input',
                                                    'isModal' => true,
                                                    'value' => $item->sub_description_np ?? old('sub_description_np'),
                                                ]" />

                                                <x-system.textarea :input="[
                                                    'name' => 'description_en',
                                                    'label' => 'Description (English)',
                                                    'required' => false,
                                                    'isModal' => true,
                                                    'value' => $item->description_en ?? old('description_en'),
                                                ]" />

                                                <x-system.textarea :input="[
                                                    'name' => 'description_np',
                                                    'label' => 'Description (Nepali)',
                                                    'required' => false,
                                                    'class' => 'nepali-input',
                                                    'isModal' => true,
                                                    'value' => $item->description_np ?? old('description_np'),
                                                ]" />
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">{{ translate('Cancel') }}</button>
                                                <button type="submit"
                                                    class="btn btn-primary">{{ translate('Save') }}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>

                    <td>{!! featureBadge($item, route('files.index')) !!}</td>

                    {{-- <td>
                        {!! noticeBadge($item, route('files.index')) !!}
                    </td> --}}


                    <td>
                        {{-- @if (!$item->is_notice)
                            <form action="{{ route('toggleNotice', $item->id) }}" method="GET"
                                id="toggle-notice-form-{{ $item->id }}">
                                @csrf
                                <input type="hidden" name="image_id" value="{{ $item->id }}">
                                <input type="hidden" name="badge_type" value="off">
                                <span class="badge badge-danger" style="cursor: pointer;"
                                    onclick="document.getElementById('toggle-notice-form-{{ $item->id }}').submit();">
                                    {{ translate('No') }}
                                </span>
                            </form>
                        @else
                            <p data-bs-toggle="modal" data-bs-target="#notice-modal-{{ $item->id }}"
                                style="cursor: pointer;">
                                <span class="badge badge-success">{{ translate('Yes') }}</span>
                            </p>
                        @endif --}}


                        @if (!$item->is_notice)
                            <span class="badge badge-danger" style="cursor: pointer;" data-bs-toggle="modal"
                                data-bs-target="#notice-modal-{{ $item->id }}">
                                {{ translate('No') }}
                            </span>
                        @else
                            <form action="{{ route('toggleNotice', $item->id) }}" method="GET"
                                id="toggle-notice-form-{{ $item->id }}">
                                @csrf
                                <input type="hidden" name="image_id" value="{{ $item->id }}">
                                <input type="hidden" name="badge_type" value="off">
                                <span class="badge badge-success" style="cursor: pointer;"
                                    onclick="document.getElementById('toggle-notice-form-{{ $item->id }}').submit();">
                                    {{ translate('Yes') }}
                                </span>
                            </form>
                        @endif

                        <!-- Modal for is_notice -->
                        <div class="modal fade" id="notice-modal-{{ $item->id }}" tabindex="-1"
                            aria-labelledby="noticeModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="noticeModalLabel">{{ translate('Add Notice Details') }}
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" action="{{ route('toggleGalleryNotice', $item->id) }}">
                                            @csrf
                                            <input type="hidden" name="badge_type" value="on">
                                            <input type="hidden" name="image_id" value="{{ $item->id }}">

                                            <div class="modal-body">
                                                <x-system.input :input="[
                                                    'name' => 'published_date',
                                                    'label' => 'Published Date (in BS)',
                                                    'required' => true,
                                                    'isModal' => true,
                                                    'value' => $item->published_date ?? old('published_date'),
                                                ]" />

                                                <x-system.input :input="[
                                                    'name' => 'expiry_date',
                                                    'label' => 'Expiry Date (in BS)',
                                                    'required' => true,
                                                    'isModal' => true,
                                                    'value' => $item->expiry_date ?? old('expiry_date'),
                                                ]" />

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">{{ translate('Cancel') }}</button>
                                                <button type="submit"
                                                    class="btn btn-primary">{{ translate('Save') }}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>


                    <td>
                        <a href="{{ route('files.edit', $item->id) }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-pen"></i>&nbsp; {{ translate('Edit') }}</a>

                        <x-system.delete :input="[
                            'btnColor' => 'primary',
                            'id' => 'delete-file-' . $item->id,
                            'btnTitle' => translate(' Delete'),
                            'isConfirmation' => true,
                            'indexUrl' => 'files',
                            'itemId' => $item->id,
                        ]" />
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('input[name="sub_description"]').addEventListener('input', function() {
                if (this.value.length > 40) {
                    this.value = this.value.slice(0, 40);
                }
            });

            document.querySelector('textarea[name="description"]').addEventListener('input', function() {
                if (this.value.length > 60) {
                    this.value = this.value.slice(0, 60);
                }
            });
        });
    </script>
@endsection
