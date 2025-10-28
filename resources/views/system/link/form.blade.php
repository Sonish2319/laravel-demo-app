@extends('system.layouts.form')

@section('form')
    {{-- Link Type --}}
    <x-system.select :input="[
        'name' => 'link_type',
        'required' => true,
        'value' => $item->link_type ?? old('link_type'),
        'type' => 'select',
        'options' => [
            'important_links' => 'Important Links',
            'other_links' => 'Other Links',
            'social_links' => 'Social Links',
        ],
    ]" id="link_type" />


    {{-- Is it a menu? --}}
    <div class="d-none toggle-is-menu">
        <x-system.select :input="[
            'name' => 'is_menu',
            'value' => $item->is_menu ?? old('is_menu'),
            'type' => 'select',
            'required' => false,
            'options' => [
                '0' => 'No',
                '1' => 'Yes',
            ],
        ]" id="is_menu" />
    </div>


    {{-- Menu --}}
    <div class="d-none toggle-menu-id">
        <x-system.select :input="[
            'name' => 'menu_id',
            'label' => 'Select Menu Type',
            'required' => false,
            'options' => $menu ?? [],
            'value' => $item->menu_id ?? old('menu_id'),
        ]" id="menu_id" />
    </div>


    {{-- Title English --}}
    <div class = "title-eng">

        <x-system.input :input="[
            'name' => 'title[eng]',
            'label' => 'Title (English)',
            'translate' => false,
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
            'class' => 'nepali-input',
            'required' => false,
            'value' => $item->title['np'] ?? old('title.np'),
        ]" />
    </div>


    {{-- Url --}}
    <div class="d-none toggle-url">
        <x-system.input :input="[
            'name' => 'url',
            'type' => 'string',
            'required' => false,
            'value' => $item->url ?? old('url'),
        ]" id="url" />
    </div>


    {{-- Rank --}}
    <x-system.input :input="[
        'name' => 'rank',
        'type' => 'number',
        'required' => false,
        'value' => $item->rank ?? old('rank'),
    ]" />


    {{-- Status --}}
    <x-system.radio :input="[
        'name' => 'status',
        'options' => $status,
        'value' => $item->status ?? true,
    ]" />

    <script>
        $(document).on('change', '#link_type', function() {
            let linkType = $(this).val();
            if (linkType == 'important_links' || linkType == 'other_links') {
                $('.toggle-is-menu').removeClass('d-none');
            } else {
                $('.toggle-url').removeClass('d-none');
                $('.toggle-is-menu').addClass('d-none');
                $('.toggle-menu-id').addClass('d-none');
            }
        });
        $(document).on('change', '#is_menu', function() {
            let isMenu = $(this).val();
            if (isMenu == 1) {
                $('.toggle-menu-id').removeClass('d-none');
                $('.toggle-url').addClass('d-none');
            } else {
                $('.toggle-url').removeClass('d-none');
                $('.toggle-menu-id').addClass('d-none');
            }
        });
    </script>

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
