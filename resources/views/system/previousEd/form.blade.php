@extends('system.layouts.form')

@section('form')
    {{-- name English --}}
    <div class = "title-eng">
        <x-system.input :input="[
            'name' => 'name[eng]',
            'label' => 'Name (English)',
            'required' => true,
            'value' => isset($item) ? $item->name['eng'] : '' ?? old('name.eng'),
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

    {{-- name (Nepali) --}}
    <div class="title-np">

        <x-system.input :input="[
            'name' => 'name[np]',
            'label' => 'Name (Nepali)',
            'class' => 'nepali-input',
            'required' => false,
            'value' => isset($item) ? $item->name['np'] : '' ?? old('name.np'),
        ]" />
    </div>



    {{-- Position --}}
    {{-- <x-system.select :input="[
        'name' => 'position_id',
        'required' => true,
        'label' => 'Select Position',
        'options' => $position ?? [],
        'value' => $item->position_id ?? old('position_id'),
    ]" /> --}}


    {{-- Designation --}}
    {{-- <x-system.select :input="[
        'name' => 'designation_id',
        'required' => true,
        'label' => 'Select Designation',
        'options' => $designation ?? [],
        'value' => $item->designation_id ?? old('designation_id'),
    ]" /> --}}

    {{-- email --}}
    <x-system.input :input="[
        'name' => 'email',
        'type' => 'email',
        'value' => $item->email ?? old('email'),
        'required' => false,
    ]" />

    {{-- Rank --}}
    <x-system.input :input="[
        'name' => 'rank',
        'type' => 'number',
        'value' => $item->rank ?? old('rank'),
    ]" />


    {{-- Joined Date  --}}
    <x-system.input :input="[
        'name' => 'joined_date',
        'value' => $item->joined_date['np'] ?? old('joined_date.np'),
        'class' => 'np_date',
        'required' => true,
    ]" />


    {{-- Retired Date  --}}
    <x-system.input :input="[
        'name' => 'exited_date',
        'value' => $item->exited_date['np'] ?? old('exited_date.np'),
        'class' => 'np_date',
        'required' => false,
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
        // 'required' => isset($item) ? false : true,
        'required' => false,
        'value' => $item->files ?? null,
        'folder' => $indexUrl,
    ]" />
@endsection

@section('js')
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
