@extends('system.layouts.form')

@section('form')
    {{-- Menu --}}
    <x-system.select :input="[
        'name' => 'menu_id',
        'required' => true,
        'options' => $menu ?? [],
        'value' => $item->menu_id ?? old('menu_id'),
    ]" />


    {{-- title English --}}
    <div class = "title-eng">

        <x-system.input :input="[
            'name' => 'title[eng]',
            'label' => 'Title (English)',
            'maxlength' => 50,
            'autofocus' => true,
            'value' => $item->title['eng'] ?? old('title.eng'),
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


    {{-- title (Nepali) --}}
    <div class="title-np">

        <x-system.input :input="[
            'name' => 'title[np]',
            'label' => 'Title (Nepali)',
            'class' => 'nepali-input',
            'required' => false,
            'maxlength' => 75,
            'value' => $item->title['np'] ?? old('title.np'),
        ]" />
    </div>


    {{-- Rank --}}
    <x-system.input :input="[
        'name' => 'rank',
        'type' => 'number',
        'required' => false,
        'value' => $item->rank ?? old('rank'),
    ]" />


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
            'class' => 'ck-editor',
            'required' => false,
            'value' => $item->description_np ?? old('description_np'),
        ]" />
    </div>

    {{-- File --}}
    <x-system.image :input="[
        'name' => 'photo',
        'required' => isset($item) ? false : true,
        'value' => $item->files ?? null,
        'folder' => $indexUrl,
        'required' => false,
    ]" />

    {{-- Status --}}
    <x-system.radio :input="[
        'name' => 'status',
        'options' => $status,
        'value' => $item->status ?? true,
    ]" />
@endsection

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
            const nepaliInput = document.querySelector("input[name='title[np]']");
            const englishInput = document.querySelector("input[name='title[eng]']");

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
