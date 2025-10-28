@extends('system.layouts.form')

@section('form')
    {{-- Document Type --}}


    @if ($id !== $userRole)
        @if (isset($item))
            <div style = "display: none">
                <x-system.input :input="[
                    'name' => 'document_type_id',
                    'required' => true,
                    'value' => $item->document_type_id,
                    'readonly' => true,
                ]" />
            </div>
        @else
            <x-system.input :input="[
                'name' => 'document_type_id',
                'required' => true,
                'value' => $bulletinType->first() ? translate($bulletinType->first()) : 'No Assigned Type',
                'readonly' => true,
            ]" />
        @endif
    @endif

    {{-- Title English --}}
    <div class = "title-eng">
        <x-system.input :input="[
            'name' => 'title[eng]',
            'label' => 'Title (English)',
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


    {{-- title (Nepali) --}}
    <div class="title-np">
        <x-system.input :input="[
            'name' => 'title[np]',
            'label' => 'Title (Nepali)',
            'class' => 'nepali-input',
            'required' => false,
            'value' => $item->title['np'] ?? old('title.np'),
        ]" />
    </div>


    {{-- Description (Visible to non-super-admin users) --}}
    @if ($id !== $userRole)
        <x-system.textarea :input="[
            'name' => 'description',
            'label' => 'Description',
            'class' => 'ck-editor',
            'required' => false,
            'value' => $item->description ?? old('description'),
        ]" />
    @endif

    {{-- File Upload (Only for Super Admin) --}}
    @if ($id == $userRole)
        <x-system.file :input="[
            'name' => 'document',
            'value' => $item->document ?? old('document'),
            'folder' => $indexUrl,
            'required' => isset($item) ? false : true,
            'fileTypes' => 'application/pdf',
            'enctype' => 'multipart/form-data',
        ]" />
    @endif


    {{-- Published Date  --}}
    <x-system.input :input="[
        'name' => 'published_date',
        'value' => $item->published_date['np'] ?? old('published_date'),
        'required' => true,
        // 'class' => 'np_date',
    ]" />

    {{-- Rank --}}
    <x-system.input :input="[
        'name' => 'rank',
        'type' => 'number',
        'required' => false,
        'value' => $item->rank ?? old('rank'),
    ]" />

    {{-- File Upload (Only for Super Admin) --}}
    @if ($id == $userRole)
        {{-- Special --}}
        <x-system.radio :input="[
            'name' => 'is_special',
            'label' => 'Special',
            'options' => [['value' => '1', 'label' => 'Yes'], ['value' => '0', 'label' => 'No']],
            'value' => $item->is_special ?? '0',
        ]" />
    @endif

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
        $(document).on('change', '#document_type', function() {
            let lang = "{{ app()->getLocale() }}"
            let documentType = $(this).val();
            let oldSubcategory = "{{ isset($item) ? $item->document_types_id : '' }}"
            $.ajax({
                url: "{{ route('getSubDocumentType') }}",
                data: {
                    'parentId': documentType
                },
                method: "GET",
                dataType: "text",
                success: function(response) {
                    let subDocuments = JSON.parse(response);

                    if (subDocuments.length > 0) {
                        $('.toggle-sub-doc').removeClass('d-none');
                        let data =
                            lang === "en" ?
                            "<option value=''>-- Select Sub Document Type --</option>" :
                            "<option value=''>-- सब डकुमेन्ट छान्नुहोस् --</option>";

                        $.each(subDocuments, function(index, value) {
                            let title = JSON.parse(value.title);
                            if (oldSubcategory && oldSubcategory == value.id) {
                                data += `<option value=${value.id} selected>${
                        lang === "np" ? title.np : title.eng
                            }</option>`;
                            } else {
                                data += `<option value=${value.id}>${
                        lang === "np" ? title.np : title.eng
                    }</option>`;
                            }
                        });

                        $('#sub_document_type').html(data);
                    } else {
                        $('.toggle-sub-doc').addClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    console.log("Error: " + error);
                    console.log(xhr.responseText);
                },
            });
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
