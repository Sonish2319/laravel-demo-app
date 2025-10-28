@extends('system.layouts.form')



@section('form')
    {{-- Label Dropdown --}}
    <x-system.select :input="[
        'name' => 'label',
        'required' => true,
        'value' => $item->label ?? old('label'),
        'autofocus' => true,
        'type' => 'select',
        'label' => 'Label',
        'options' => [
            'CMS Title' => 'CMS Title',
            'CMS Logo' => 'CMS Logo',
            'Site Logo' => 'Site Logo',
            'Fav-Icon' => 'Fav-Icon',
            'location' => 'location',
            'Google Location' => 'Google Location',
            'Emblem of Nepal' => 'Emblem-Nepal',
            'Organization Name' => 'org-name',
            'Company Name' => 'company-name',
            'Email' => 'Email',
            'Contact Number' => 'Contact Number',
            'iframe' => 'iframe',
            'Important Links' => 'Important Links',
            'Other Links' => 'Other Links',
            'slogan' => 'Slogan',
            'Office Hours' => 'Office Hours',
            'Summer Date Range' => 'Summer Date Range',
            'Summer Hours (Sun - Thu)' => 'Summer Hours (Sun - Thu)',
            'Summer Hours (Fri)' => 'Summer Hours (Fri)',
            'Summer Hours (Fri)' => 'Summer Hours (Fri)',
            'Winter Date Range' => 'Winter Date Range',
            'Winter Hours (Sun - Thu)' => 'Winter Hours (Sun - Thu)',
            'Winter Hours (Fri)' => 'Winter Hours (Fri)',
        ],
    ]" />


    {{-- Slug --}}
    <x-system.input :input="[
        'name' => 'slug',
        'required' => true,
        'value' => $item->slug ?? old('slug'),
    ]" />

    {{-- Content Type --}}
    <x-system.select :input="[
        'name' => 'type',
        'required' => true,
        'label' => 'Config Type',
        'options' => ['text' => 'Text', 'file' => 'File'] ?? [],
        'value' => $item->type ?? old('type'),
    ]" />

    <div class="toggle-text {{ isset($item) && $item->type === 'text' ? '' : 'd-none' }}">
        <x-system.input :input="[
            'name' => 'value_en',
            'required' => false,
            'label' => 'Text (Eng)',
            'value' => $item->value_en ?? old('value_en'),
        ]" />

        <x-system.input :input="[
            'name' => 'value_np',
            'required' => false,
            'label' => 'Text (Np)',
            'value' => $item->value_np ?? old('value_np'),
        ]" />
    </div>


    <div class="form-group row toggle-file {{ isset($item) && $item->type === 'file' ? '' : 'd-none' }}">

        {{-- File --}}
        <x-system.image :input="[
            'name' => 'photo',
            'required' => false,
            'value' => $item->files ?? null,
            'folder' => $indexUrl,
        ]" />
    </div>


    {{-- Status --}}
    <x-system.radio :input="[
        'name' => 'status',
        'options' => $status,
        'value' => $item->status ?? true,
    ]" />
@endsection

@section('js')
    <script>
        function previewImage(event) {
            var input = event.target;
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var previewImg = document.getElementById('preview');
                    previewImg.setAttribute('src', e.target.result);
                    previewImg.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <script>
        $(document).on('change', '#type', function() {
            let type = $(this).val();
            if (type === 'text') {
                $('.toggle-text').removeClass('d-none');
                $('.toggle-file').addClass('d-none');
            } else {
                $('.toggle-file').removeClass('d-none');
                $('.toggle-text').addClass('d-none');
            }

        });
    </script>

    <script>
        $(document).ready(function() {
            $('#label').on('change', function() {
                var label = $(this).val().toLowerCase().trim();
                var slug = label.replace(/\s+/g, '-').replace(/[^\w\-]+/g, '');
                $('#slug').val(slug);
            });
        });
    </script>
@endsection
