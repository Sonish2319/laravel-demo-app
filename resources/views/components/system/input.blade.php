<div>
    <div class="form-group row">
        <label for="inputName"
            class="{{ isset($input['isModal']) ? 'col-sm-4' : 'col-sm-2' }} col-form-label {{ $input['label-class'] ?? '' }}">
            {{ isset($input['label']) ? (isset($input['translate']) && $input['translate'] == false ? $input['label'] : translate($input['label'])) : translate(formatter($input['name'])) }}
            <span class="text text-danger">
                {{ isset($input['required']) && $input['required'] == false ? '' : '*' }}
            </span>
        </label>

        <div class="{{ isset($input['isModal']) ? 'col-sm-8' : 'col-sm-10' }}">
            <input type="{{ $input['type'] ?? 'text' }}" class="form-control {{ $input['class'] ?? '' }}"
                name="{{ $input['name'] }}" id="{{ $input['id'] ?? $input['name'] }}"
                {{ isset($input['required']) && $input['required'] == false ? '' : 'required' }}
                value="{{ $input['value'] ?? '' }}"
                placeholder="{{ isset($input['placeholder'])
                    ? translate($input['placeholder'])
                    : (isset($input['label'])
                        ? (isset($input['translate']) && $input['translate'] == false
                            ? $input['label']
                            : translate(formatter($input['label'])))
                        : translate(formatter($input['name']))) }}"
                {{ isset($input['readonly']) && $input['readonly'] == true ? 'readonly' : '' }}
                {{ isset($input['autofocus']) && $input['autofocus'] == true ? 'autofocus' : '' }}>

            <span class="text text-danger customError-{{ $input['name'] }}"></span>

            @error(errorTitleFormatter($input['name']))
                <span class="text text-danger">{{ $message }}</span>
            @enderror
        </div>

    </div>
</div>
