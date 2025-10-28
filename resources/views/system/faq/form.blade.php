@extends('system.layouts.form')

@section('form')
    {{-- Title English --}}
    <div class = "title-eng">

        <x-system.input :input="[
            'name' => 'title[eng]',
            'label' => 'Question',
            'required' => true,
            'value' => $item->title['eng'] ?? old('title.eng'),
            'autofocus' => true,
        ]" />
    </div>

    {{-- Do you want the Nepali title to match the English title? --}}
    <div class="sync-nepali-title">
        <x-system.radio :input="[
            'name' => 'sync_nepali_title',
            'label' => 'Same as English Question?',
            'options' => [['value' => 'yes', 'label' => 'Yes'], ['value' => 'no', 'label' => 'No']],
            'value' => $item->sync_nepali_title ?? 'no',
        ]" />
    </div>

    {{-- Title (Nepali) --}}
    <div class="title-np">
        <x-system.input :input="[
            'name' => 'title[np]',
            'label' => 'प्रश्न',
            'class' => 'nepali-input',
            'required' => false,
            'value' => $item->title['np'] ?? old('title.np'),
        ]" />
    </div>


    {{-- Description (English) --}}
    <div class="description-eng">
        <x-system.textarea :input="[
            'name' => 'description[eng]',
            'label' => 'Answer',
            'value' => $item->description['eng'] ?? old('description.eng'),
        ]" />
    </div>


    {{-- Do you want the Nepali description to match the English description? --}}
    <div class="sync-nepali-description">
        <x-system.radio :input="[
            'name' => 'sync_nepali_description',
            'label' => 'Same as English Answer?',
            'options' => [['value' => 'yes', 'label' => 'Yes'], ['value' => 'no', 'label' => 'No']],
            'value' => $item->sync_nepali_description ?? 'no',
        ]" />
    </div>


    {{-- Description (Nepali) --}}
    <div class="description-np">
        <x-system.textarea :input="[
            'name' => 'description[np]',
            'class' => 'nepali-input',
            'label' => 'उत्तर',
            'value' => $item->description['np'] ?? old('description.np'),
        ]" />
    </div>


    {{-- Rank --}}
    <x-system.input :input="[
        'name' => 'rank',
        'type' => 'number',
        'value' => $item->rank ?? old('rank'),
    ]" />

    {{-- Status --}}
    <x-system.radio :input="[
        'name' => 'status',
        'options' => $status,
        'value' => $item->status ?? true,
    ]" />
@endsection



@section('js')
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

            // const syncNepaliDescriptionRadios = document.querySelectorAll("input[name='sync_nepali_description']");
            // const nepaliDescription = document.querySelector("textarea[name='description_np']");
            // const englishDescription = document.querySelector("textarea[name='description_eng']");

            // const toggleNepaliDescription = () => {
            //     const selectedOption = document.querySelector("input[name='sync_nepali_description']:checked")
            //         .value;
            //     if (selectedOption === 'yes') {
            //         nepaliDescription.readOnly = true;
            //         nepaliDescription.value = englishDescription.value;
            //     } else {
            //         nepaliDescription.readOnly = false;
            //     }
            // };

            // englishDescription.addEventListener("input", () => {
            //     if (document.querySelector("input[name='sync_nepali_description']:checked").value ===
            //         'yes') {
            //         nepaliDescription.value = englishDescription.value;
            //     }
            // });

            // syncNepaliDescriptionRadios.forEach(radio => {
            //     radio.addEventListener("change", toggleNepaliDescription);
            // });

            // toggleNepaliDescription();
        });
    </script>

    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            const syncNepaliDescriptionRadios = document.querySelectorAll("input[name='sync_nepali_description']");
            const nepaliDescription = document.querySelector("textarea[name='description[np]']");
            const englishDescription = document.querySelector("textarea[name='description[eng]']");

            const toggleNepaliDescription = () => {
                const selectedOption = document.querySelector("input[name='sync_nepali_description']:checked")
                    .value;
                if (selectedOption === 'yes') {
                    nepaliDescription.readOnly = true;
                    nepaliDescription.classList.remove("nepali-input");
                    nepaliDescription.value = englishInput.value;

                } else {
                    nepaliDescription.readOnly = false;
                    if (!nepaliDescription.classList.contains("nepali-input")) {
                        nepaliDescription.classList.add("nepali-input");
                    }
                }
            };

            englishDescription.addEventListener("input", () => {
                if (document.querySelector("input[name='sync_nepali_description']:checked").value ===
                    'yes') {
                    nepaliDescription.value = englishDescription.value;
                }
            });

            syncNepaliDescriptionRadios.forEach(radio => {
                radio.addEventListener("change", togglenepaliDescription);
            });

            togglenepaliDescription();
        });
    </script> --}}

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const syncNepaliDescriptionRadios = document.querySelectorAll("input[name='sync_nepali_description']");
            const nepaliDescription = document.querySelector("textarea[name='description[np]']");
            const englishDescription = document.querySelector("textarea[name='description[eng]']");

            const toggleNepaliDescription = () => {
                const selectedOption = document.querySelector("input[name='sync_nepali_description']:checked");

                if (!selectedOption) return; // Prevent errors if no radio is selected

                if (selectedOption.value === 'yes') {
                    nepaliDescription.readOnly = true;
                    nepaliDescription.classList.remove("nepali-input");
                    nepaliDescription.value = englishDescription.value; // Fix variable name
                } else {
                    nepaliDescription.readOnly = false;
                    if (!nepaliDescription.classList.contains("nepali-input")) {
                        nepaliDescription.classList.add("nepali-input");
                    }
                }
            };

            englishDescription.addEventListener("input", () => {
                const selectedOption = document.querySelector(
                    "input[name='sync_nepali_description']:checked");
                if (selectedOption && selectedOption.value === 'yes') {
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
