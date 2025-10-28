@extends('system.layouts.form')

@section('form')
    {{-- @dd($item->start_date) --}}

    {{-- Title English --}}
    <div class = "title-eng">

        <x-system.input :input="[
            'name' => 'title[eng]',
            'label' => 'Title (Eng)',
            'placeholder' => 'Title in English',
            'required' => true,
            'value' => $item->title['eng'] ?? old('title.eng'),
            'autofocus' => true,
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


    {{-- Title (Nepali) --}}
    <div class="title-np">

        <x-system.input :input="[
            'name' => 'title[np]',
            'label' => 'Title (Nepali)',
            'placeholder' => 'Title in Nepali',
            'class' => 'nepali-input',
            'required' => false,
            'value' => $item->title['np'] ?? old('title.np'),
        ]" />
    </div>


    {{-- Project Id --}}
    <x-system.input :input="[
        'name' => 'project_code',
        'type' => 'string',
        'required' => false,
        'value' => $item->project_code ?? old('project_code'),
    ]" />

    {{-- Project Leader --}}
    <x-system.input :input="[
        'name' => 'project_leader',
        'type' => 'string',
        'required' => false,
        'value' => $item->project_leader ?? old('project_leader'),
    ]" />


    {{-- Start Date  --}}
    <x-system.input :input="[
        'name' => 'start_date',
        'value' => $item->start_date['np'] ?? old('start_date'),
        'class' => 'np_date',
    ]" />


    {{-- Finish date Date  --}}
    <x-system.input :input="[
        'name' => 'finish_date',
        'value' => $item->finish_date['np'] ?? old('finish_date'),
        'class' => 'np_date',
        'required' => false,
    ]" />


    {{-- Project Type --}}
    <x-system.radio :input="[
        'name' => 'project_type',
        'label' => 'Project Type',
        'options' => $projectTypes,
        'value' => $item->project_type ?? true,
    ]" />

    {{-- Project Status --}}
    <x-system.radio :input="[
        'name' => 'project_status',
        'label' => 'Project Status',
        'options' => $projectStatus,
        'value' => $item->project_status ?? true,
    ]" />


    {{-- Status --}}
    <x-system.radio :input="[
        'name' => 'status',
        'label' => 'Status',
        'options' => $status,
        'value' => $item->status ?? true,
    ]" />

    {{-- Description --}}
    {{-- <x-system.textarea :input="[
        'name' => 'description',
        'class' => 'ck-editor',
        'required' => false,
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


    {{-- File --}}
    <x-system.image :input="[
        'name' => 'photo',
        'required' => isset($item) ? false : true,
        'value' => $item->files ?? null,
        'required' => false,
        'folder' => $indexUrl,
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
