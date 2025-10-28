<input type="{{ $input['type'] ?? translate('text') }}" name="{{ $input['name'] ?? '' }}"
    class="form-control float-right mr-2{{ $input['class'] ?? '' }}"
    placeholder="{{ translate($input['placeholder']) ?? '' }}" value="{{ Request::input('keyword') }}"
    id="{{ $input['id'] ?? translate($input['name']) }}" autocomplete="off" style="width: 150px">
