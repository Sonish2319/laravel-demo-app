@extends('system.layouts.form')

@section('form')
    {{-- name English --}}
    <div class = "title-eng">
        <x-system.input :input="[
            'name' => 'name[eng]',
            'label' => 'Name (English)',
            'required' => true,
            'value' => $item->name['eng'] ?? old('name.eng'),
            'autofocus' => true,
            'maxlength' => 50,
        ]" />
    </div>


    {{-- Do you want the Nepali title to match the English title? --}}
    <div class="sync-nepali-title">
        <x-system.radio :input="[
            'name' => 'sync_nepali_title',
            'label' => 'Same as English title?',
            'options' => [['value' => 'yes', 'label' => 'Yes'], ['value' => 'no', 'label' => 'No']],
            'value' => $item->sync_nepali_title ?? 'no',
        ]" />
    </div>

    {{-- name (Nepali) --}}
    <div class="title-np">

        <x-system.input :input="[
            'name' => 'name[np]',
            'label' => 'Name (Nepali)',
            'class' => 'nepali-input',
            'required' => true,
            'value' => $item->name['np'] ?? old('name.np'),
            'maxlength' => 75,
        ]" />
    </div>



    {{-- Designation English --}}
    <x-system.input :input="[
        'name' => 'designation_eng',
        'label' => 'Designation (English)',
        'value' => $item->designation_eng ?? old('designation_eng'),
        'maxlength' => 50,
    ]" />


    {{-- Designation Nepali --}}
    <x-system.input :input="[
        'name' => 'designation_np',
        'label' => 'Designation (Nepali)',
        'value' => $item->designation_np ?? old('designation_np'),
        'maxlength' => 50,
    ]" />




    {{-- Rank --}}
    <x-system.input :input="[
        'name' => 'rank',
        'type' => 'number',
        'value' => $item->rank ?? old('rank'),
    ]" />


    {{-- Phone Number --}}
    <x-system.input :input="[
        'name' => 'phone_number',
        'maxlength' => 10,
        'type' => 'number',
        'required' => false,
        'value' => $item->phone_number ?? old('phone_number'),
    ]" />

    {{-- email --}}
    <x-system.input :input="[
        'name' => 'email',
        'type' => 'email',
        'required' => false,
        'value' => $item->email ?? old('email'),
    ]" />


    {{-- Description --}}
    {{-- <x-system.textarea :input="[
        'name' => 'description',
        'type' => 'text',
        'value' => $item->description ?? old('description'),
    ]" /> --}}

    {{-- Description English --}}
    <div class="description-eng">
        <x-system.textarea :input="[
            'name' => 'description_eng',
            'label' => 'Description (English)',
            'class' => 'ck-editor',
            'required' => false,
            'value' => $item->description_eng ?? old('description_eng'),
        ]" />
    </div>

    {{-- Do you want the Nepali description to match the English description? --}}
    <div class="sync-nepali-description">
        <x-system.radio :input="[
            'name' => 'sync_nepali_description',
            'label' => 'Same as English description?',
            'options' => [['value' => 'yes', 'label' => 'Yes'], ['value' => 'no', 'label' => 'No']],
            'value' => $item->sync_nepali_description ?? 'no',
        ]" />
    </div>

    {{-- Description Nepali --}}
    <div class="description-np">
        <x-system.textarea :input="[
            'name' => 'description_np',
            'label' => 'Description (Nepali)',
            // 'class' => 'ck-editor1',
            'required' => false,
            'value' => $item->description_np ?? old('description_np'),
        ]" />
    </div>



    {{-- @php
        $array = json_decode($item->interest, true);
        $commaSeparatedString = is_array($array) ? implode(', ', $array) : '';
    @endphp --}}


    {{-- Interest --}}
    {{-- <x-system.input :input="[
        'name' => 'interest',
        'required' => false,
        'value' => isset($item) ? $commaSeparatedString : old('interest', $commaSeparatedString),
    ]" /> --}}


    {{-- @php
        $array = json_decode($item->interest, true);
        $commaSeparatedString = is_array($array) ? implode(', ', $array) : '';
        $value = old('interest', $commaSeparatedString);
    @endphp --}}

    @php
        $value = isset($item)
            ? old(
                'interest',
                implode(', ', is_array(json_decode($item->interest, true)) ? json_decode($item->interest, true) : []),
            )
            : old('interest', '');
    @endphp


    {{-- Interest Input --}}
    <x-system.input :input="[
        'name' => 'interest',
        'required' => false,
        'value' => $item->interest ?? '',
    ]" />



    {{-- Link --}}
    <x-system.input :input="[
        'name' => 'link',
        'required' => false,
        'value' => $item->link ?? old('link'),
    ]" />


    {{-- Status --}}
    <x-system.radio :input="[
        'name' => 'status',
        'options' => $status,
        'value' => $item->status ?? true,
    ]" />

    {{-- File --}}
    <x-system.image :input="[
        'name' => 'photo',
        'required' => isset($item) ? false : true,
        'value' => $item->files ?? null,
        'folder' => $indexUrl,
    ]" />
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Add new interest field
            $('#add-field').click(function() {
                $('#dynamic-interest-fields').append(`
                <div class="input-group mb-2">
                    <input type="text" name="interest[]" class="form-control" placeholder="Enter interest" required>
                    <button type="button" class="btn btn-outline-danger remove-field">Remove</button>
                </div>
            `);
            });

            // Remove interest field
            $(document).on('click', '.remove-field', function() {
                $(this).parent('.input-group').remove();
            });
        });
    </script>
@endpush

@section('js')
    <script type="importmap">
    {
        "imports": {
            "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/43.3.1/ckeditor5.js",
            "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/43.3.1/"
        }
    }
    </script>

    <script type="module" src="{{ asset('js/system/ckeditor/main.js') }}"></script>
    <script type="module" src="{{ asset('js/system/ckeditor/main1.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const syncNepaliTitleRadios = document.querySelectorAll("input[name='sync_nepali_title']");
            const nepaliInput = document.querySelector("input[name='name[np]']");
            const englishInput = document.querySelector("input[name='name[eng]']");

            const toggleNepaliInput = () => {
                const selectedOption = document.querySelector("input[name='sync_nepali_title']:checked").value;
                if (selectedOption === 'yes') {
                    nepaliInput.readOnly = true;
                    nepaliInput.classList.remove("nepali-input");
                    nepaliInput.value = englishInput.value;
                } else {
                    nepaliInput.readOnly = false;
                    if (!nepaliInput.classList.contains("nepali-input")) {
                        nepaliInput.classList.add("nepali-input");
                    }
                }
            };

            englishInput.addEventListener("input", () => {
                if (document.querySelector("input[name='sync_nepali_title']:checked").value === 'yes') {
                    nepaliInput.value = englishInput.value;
                }
            });

            syncNepaliTitleRadios.forEach(radio => {
                radio.addEventListener("change", toggleNepaliInput);
            });

            toggleNepaliInput();

            const syncNepaliDescriptionRadios = document.querySelectorAll("input[name='sync_nepali_description']");
            const nepaliDescription = document.querySelector("textarea[name='description_np']");
            const englishDescription = document.querySelector("textarea[name='description_eng']");

            const toggleNepaliDescription = () => {
                const selectedOption = document.querySelector("input[name='sync_nepali_description']:checked")
                    .value;
                if (selectedOption === 'yes') {
                    nepaliDescription.readOnly = true;
                    nepaliDescription.value = englishDescription.value;
                } else {
                    nepaliDescription.readOnly = false;
                }
            };

            englishDescription.addEventListener("input", () => {
                if (document.querySelector("input[name='sync_nepali_description']:checked").value ===
                    'yes') {
                    nepaliDescription.value = englishDescription.value;
                }
            });

            syncNepaliDescriptionRadios.forEach(radio => {
                radio.addEventListener("change", toggleNepaliDescription);
            });

            toggleNepaliDescription();
        });
    </script>
@endsection
