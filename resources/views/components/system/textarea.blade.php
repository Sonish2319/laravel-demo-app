<div>
    <div class="form-group row">
        <label for="inputName"
            class="{{ isset($input['isModal']) ? 'col-sm-4' : 'col-sm-2' }} col-form-label">{{ isset($input['label']) ? translate($input['label']) : translate(Str::ucfirst($input['name'])) }}
            <span class="text text-danger">
                {{ isset($input['required']) && $input['required'] == false ? '' : '*' }}
            </span>
        </label>
        <div class="{{ isset($input['isModal']) ? 'col-sm-8' : 'col-sm-10' }}  ">

            <textarea name="{{ $input['name'] }}" class="form-control {{ isset($input['class']) ? $input['class'] : '' }} "
                cols="80" rows="5"
                placeholder="{{ isset($input['label']) ? translate($input['label']) : translate(Str::ucfirst($input['name'])) }}"
                {{ isset($input['required']) && $input['required'] == false ? '' : 'required' }}>{{ isset($input['value']) ? $input['value'] : '' }}</textarea>

            @error($input['name'])
                <span class="text text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
