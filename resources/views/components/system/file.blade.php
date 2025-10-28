@php
    if (isset($input['fileTypes'])) {
        $mime_array = explode(',', $input['fileTypes']);

        $file_extensions = [];
        foreach ($mime_array as $mime) {
            if ($mime != '.xls' && $mime != '.xlsx') {
                $parts = explode('/', $mime);
                $file_extensions[] = $parts[1];
                $result = implode(', ', $file_extensions);
            } else {
                $result = 'xls, xlsx';
            }
        }
    }

    $isMultipleFile = isset($input['multiple']) && $input['multiple'] == true;

@endphp

<div>
    <div class="form-group row {{ $input['divClass'] ?? '' }} {{ $input['class'] ?? '' }}">
        <label for="{{ $input['name'] }}_input"
            class="{{ isset($input['isModal']) && $input['isModal'] ? 'col-sm-4' : 'col-sm-2' }} col-form-label {{ $input['label-class'] ?? '' }}">
            {{ $input['label'] ?? translate(Str::ucfirst($input['name'])) }}
            <span class="text text-danger">
                {{ isset($input['required']) && $input['required'] == false ? '' : '*' }}
            </span>
        </label>

        <div class="{{ isset($input['isModal']) && $input['isModal'] ? 'col-sm-8' : 'col-sm-10' }}">
            <input type="file" class="form-control {{ $input['uploadClass'] ?? '' }}" name="{{ $input['name'] }}"
                id="{{ $input['name'] }}_input"
                {{ isset($input['required']) && $input['required'] == false ? '' : 'required' }}
                onchange="previewImage('{{ $input['name'] ?? '' }}', event)" accept="{{ $input['fileTypes'] ?? '' }}"
                {{ $isMultipleFile ? 'multiple' : '' }}>


            <div class="text text-secondary mt-1" style="font-size: 15px">
                {{ translate('File must be in ' . $result . ' format.') }}

                {{-- {{ translateFileMessage('File must be in jpg,jpeg,png format.') }} --}}
            </div>


            @if ($result != 'pdf')
                @if (strpos($input['fileTypes'], '.xls') === false ||
                        strpos($input['fileTypes'], '.xlsx') === false ||
                        strpos($result, 'pdf') === false)
                    <div>
                        <img id="{{ $input['name'] }}_preview"
                            class="{{ !$input['value'] ? 'd-none' : '' }} mt-3 img-thumbnail p-2 {{ $input['name'] ?? '' }}"
                            src="{{ isset($input['value']) ? asset('uploads/' . $input['folder'] . '/' . $input['value']->files()->value('title')) : '' }}"
                            width="300px" alt="...">
                    </div>
                @endif
            @endif

            @error($input['name'])
                <span class="text text-danger">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <input type="hidden" name="folder" value="{{ $input['folder'] }}">
</div>
