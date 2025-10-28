<div>
    @php
        $currentLocale = app()->getLocale();
        if (isset($input['isJson']) && $input['isJson'] == true) {
            $jsonOptions = [];
            foreach ($input['options'] as $id => $option) {
                $decodedOption = json_decode($option, true);
                $jsonOptions[$id] = $decodedOption[$currentLocale == 'np' ? 'np' : 'eng'];
            }
        }
    @endphp

    <div class="form-group row">
        <label for="inputName"
            class="{{ isset($input['isModal']) ? 'col-sm-4' : 'col-sm-2' }}  }} col-form-label">{{ isset($input['label']) ? translate($input['label']) : translate(formatter($input['name'])) }}
            <span class="text text-danger">
                {{ isset($input['required']) && $input['required'] == false ? '' : '*' }}
            </span>
        </label>


        <div class="{{ isset($input['isModal']) ? 'col-sm-8' : 'col-sm-10' }}">
            <select name="{{ $input['name'] }}" id="{{ $input['id'] ?? $input['name'] }}"
                {{ isset($input['required']) && $input['required'] == false ? '' : 'required' }} class="form-control"
                {{ isset($input['isMultiple']) && $input['isMultiple'] == true ? 'multiple' : '' }}>

                @if (!isset($input['hidePlacholder']))
                    <option value="">
                        {{ '-- ' . translate('Select ' . (isset($input['label']) ? $input['label'] : (isset($input['name']) ? formatter($input['name']) : ''))) . ' --' }}
                    </option>
                @endif


                @if (isset($input['isJson']) && $input['isJson'] == true)

                    @foreach ($jsonOptions as $key => $value)
                        <option value="{{ $key }}" {{ $key == $input['value'] ? 'selected' : '' }}>
                            {{ $value }}</option>
                    @endforeach
                @else
                    @foreach ($input['options'] as $key => $value)
                        <option value="{{ $key }}" {{ $key == $input['value'] ? 'selected' : '' }}>
                            {{ translate($value) }}</option>
                    @endforeach
                @endif
            </select>
            @error($input['name'])
                <span class="text text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
