@extends('system.layouts.form')

@section('form')
    {{-- Parent Menu --}}
    @php
        $parent_id_url = request()->query('parent_id');
        // $title = is_array($item->title) ? $item->title : json_decode($item->title, true);
        $title =
            isset($item) && isset($item->title)
                ? (is_array($item->title)
                    ? $item->title
                    : json_decode($item->title, true))
                : [];
    @endphp
    @if ($parent_id_url)
        <x-system.select :input="[
            'name' => 'parent_id',
            'label' => 'Parent Menu',
            'options' => $parentMenus,
            'value' => $parent_id_url ? $parent_id_url : $item->parent_id ?? old('parent_id'),
            'placeholder' => '-- Select Parent Menu --',
            'required' => false,
            'readonly' => $parent_id_url ? true : false,
        ]" />
    @endif


    {{-- Title English --}}
    <div class = "title-eng">
        <x-system.input :input="[
            'name' => 'title[eng]',
            'label' => 'Title (English)',
            // 'value' => $item->title['eng'] ?? old('title.eng'),
            'value' => old('title.eng', $title['eng'] ?? ''),
            'type' => 'text',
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


    {{-- Title (Nepali) --}}
    <div class="title-np">
        <x-system.input :input="[
            'name' => 'title[np]',
            'label' => 'Title (Nepali)',
            'class' => 'nepali-input',
            // 'value' => $item->title['np'] ?? old('title.np'),
            'value' => old('title.np', $title['np'] ?? ''),
            'maxlength' => 75,
        ]" />
    </div>

    {{-- Rank --}}
    <x-system.input :input="[
        'name' => 'rank',
        'type' => 'number',
        'value' => $item->rank ?? old('rank'),
        'required' => false,
    ]" />

    {{-- Url --}}
    <x-system.input :input="[
        'name' => 'url',
        'type' => 'string',
        'value' => $item->url ?? old('url'),
        'required' => false,
        'readonly' => isset($item) ? true : '',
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

            // Listen for changes to the English title input to sync when "yes" is selected
            englishInput.addEventListener("input", () => {
                if (document.querySelector("input[name='sync_nepali_title']:checked").value === 'yes') {
                    nepaliInput.value = englishInput.value;
                }
            });

            // Attach event listeners to the radio buttons
            syncNepaliTitleRadios.forEach(radio => {
                radio.addEventListener("change", toggleNepaliInput);
            });

            // Initialize the state on page load
            toggleNepaliInput();
        });
    </script>
@endsection
