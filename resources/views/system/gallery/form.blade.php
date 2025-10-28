@extends('system.layouts.form')

@section('form')
    {{-- Upload Type --}}
    <x-system.radio :input="[
        'name' => 'data_type',
        'options' => $dataTypes,
        'value' => $item->data_type ?? (old('data_type') ?? 1),
    ]" />


    @if (isset(request()->gallery_id))
        <input type="hidden" name="gallery_id" value="{{ request()->gallery_id }}">
    @endif


    @php
        $title =
            isset($item) && isset($item->title)
                ? (is_array($item->title)
                    ? $item->title
                    : json_decode($item->title, true))
                : [];
    @endphp

    @if (!request()->has('gallery_id'))
        {{-- Title English --}}
        <div class = "title-eng">
            <x-system.input :input="[
                'name' => 'title[eng]',
                // 'value' => $item->title['eng'] ?? old('title.eng'),
                'value' => old('title.eng', $title['eng'] ?? ''),
                'autofocus' => true,
                'maxlength' => 50,
                'required' => !request()->has('gallery_id'),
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
                'label' => 'शीर्षक',
                'class' => 'nepali-input',
                'required' => false,
                'maxlength' => 75,
                // 'value' => $item->title['np'] ?? old('title.np'),
                'value' => old('title.np', $title['np'] ?? ''),
            ]" />
        </div>


        {{-- Rank --}}
        <x-system.input :input="[
            'name' => 'rank',
            'type' => 'number',
            'required' => false,
            'maxlength' => 5,
            'value' => $item->rank ?? old('rank'),
        ]" />

        {{-- <div class="toggle-url {{ in_array($item['data_type'], [2, 3]) ? '' : 'd-none' }}"> --}}

        {{-- For data_type 3 --}}
        <div class="toggle-url {{ isset($item['data_type']) && in_array($item['data_type'], [2, 3]) ? '' : 'd-none' }}">
            {{-- URL Input --}}
            <x-system.input :input="[
                'name' => 'url',
                'required' => false,
                'value' => $item->url ?? old('url'),
            ]" />
        </div>
    @endif


    {{-- @dd(request()->gallery_id) --}}

    @if (!isset($item))
        <div class="toggle-upload_type">
            {{-- Upload Type --}}
            <x-system.radio :input="[
                'name' => 'upload_type',
                'required' => false,
                'options' => $uploadTypes,
                'value' => $item->upload_type ?? true,
            ]" />
        </div>
        {{-- Multiple Image --}}
        <div class="toggle-multiple-image">
            <x-system.file :input="[
                'label' => translate('Images'),
                'name' => 'image[]',
                'multiple' => true,
                'folder' => $indexUrl,
                'required' => false,
                'fileTypes' => 'image/jpg,image/jpeg,image/png',
                'value' => $item->images ?? old('image'),
                'path' => 'uploads/galleries',
            ]" />
        </div>


        {{-- Single Images --}}
        <div class="toggle-single-image d-none">
            <div class="form-group row" id="document-1">
                <label for="inputName" class="col-sm-2 col-form-label">
                    {{ translate('Photo 1') }}
                    {{-- <span class="text text-danger">*</span> --}}
                </label>

                <div class="col-sm-10">
                    <div class="d-flex document">
                        <input type="file" class="form-control image" style="width:100%"
                            accept="image/jpg,image/jpeg,image/png" data-id="1">
                        <i class="fas fa-times removeDocument d-none text text-danger" data-buttonId="1"></i>
                    </div>
                    <div class="previewImage">
                        <img src="" alt="" class="img-thumbnail d-none mt-3" width="200px"
                            data-croppedImageId="1">
                        <input type="hidden" name="pictures[0]" id="cropped_image_1">
                    </div>
                </div>
            </div>

            <div class="dynamic-input"></div>

            <div class="form-group row toggle-add-button">
                <label for="" class="col-sm-2"></label>
                <div class="col-sm-2">
                    <button type="button" class="btn btn-primary btn-sm" id="btnAdd"><i
                            class="fas fa-plus"></i>&nbsp{{ translate('Add') }}</button>
                </div>
            </div>

            {{-- Modal Starts --}}
            <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalLabel">Crop Document</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="img-container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <img id="image" src="https://avatars0.githubusercontent.com/u/3456749">
                                    </div>
                                    <div class="col-md-4">
                                        <div class="preview-cropped-image"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-warning btn-sm" id="rotate-left">Rotate Left</button>
                            <button type="button" class="btn btn-info btn-sm" id="rotate-right">Rotate Right</button>
                            <button type="button" class="btn btn-primary btn-sm" id="crop">Crop</button>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Cancel</button>

                        </div>
                    </div>
                </div>
            </div>
            {{-- Modal Ends --}}
        </div>


        @if (!isset(request()->gallery_id))
            {{-- Status --}}
            <x-system.radio :input="[
                'name' => 'status',
                'options' => $status,
                'value' => $item->status ?? true,
            ]" />
        @endif
    @endif
@endsection


@section('js')
    <!-- Cropper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.11/cropper.min.js"></script>

    <script src="{{ asset('compiledCssAndJs/js/vehicle.js') }}"></script>

    <script>
        $(document).ready(function() {
            let count = 0;
            let maxFileCount = null;
            var fileId = null;

            function setCurrentId($id) {
                fileId = $id;
            }

            //Removing Document
            $(document).on('click', '.removeDocument', function() {
                let buttonId = $(this).data('buttonid');
                $(`#document-${buttonId}`).remove();
                let countDocuments = $('.removeDocument').length;

                if (countDocuments === 1) {
                    $('.removeDocument').addClass('d-none');
                }
            })

            function test(maxCount) {
                if ($('.removeDocument').length == maxCount) {
                    $('.toggle-add-button').addClass('d-none');
                } else {
                    $('.toggle-add-button').removeClass('d-none');
                }

            }

            $('#btnAdd').click(function() {
                count++;
                if ($('.removeDocument').length == maxFileCount - 1) {
                    $('.toggle-add-button').addClass('d-none');
                } else {
                    $('.toggle-add-button').removeClass('d-none');
                }
                $('.removeDocument').removeClass('d-none');

                var template = ` 
                <div class="form-group row" id="document-${count+1}">
                    <label for="inputName" class="col-sm-2 col-form-label">
                        {{ translate('Photo') }}  ${count + 1}
                        <span class="text text-danger">*</span>
                    </label>

                    <div class="col-sm-10">
                        <div class="d-flex document">
                            <input type="file" class="form-control image" id="document-${count+1}" style="width:100%" accept="image/jpg,image/jpeg,image/png" data-id="${count+1}">
                            <i class="fas fa-times removeDocument text text-danger" data-buttonid="${count+1}"></i>
                        </div>
                        <div class="previewImage">
                            <img src="" alt="" class="img-thumbnail d-none mt-3" width="200px"
                            data-croppedImageId="${count+1}" required>
                            <input type="hidden" name="pictures[${count}]" id="cropped_image_${count+1}" >
                        </div>
                    </div>
                </div>`;

                $('.dynamic-input').append(template);
            });

            $(document).on('keyup', '#pid', function() {
                let inputValue = $(this).val();

                if (inputValue.length > 8) {
                    inputValue = inputValue.slice(0, 8);
                }

                inputValue = inputValue.toUpperCase();

                $(this).val(inputValue);
            });


            // Cropping
            var $modal = $('#modal');
            var image = document.getElementById('image');
            var cropper;



            $(document).on("change", ".image", function(e) {
                var currentFileId = $(this).attr('data-id');
                setCurrentId(currentFileId);
                var files = e.target.files;
                var done = function(url) {
                    image.src = url;
                    $modal.modal('show');
                };

                var reader;
                var file;
                var url;

                if (files && files.length > 0) {
                    file = files[0];

                    if (URL) {
                        done(URL.createObjectURL(file));
                    } else if (FileReader) {
                        reader = new FileReader();
                        reader.onload = function(e) {
                            done(reader.result);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            });

            $modal.on('shown.bs.modal', function() {
                cropper = new Cropper(image, {
                    preview: '.preview-cropped-image'
                });
            }).on('hidden.bs.modal', function() {
                cropper.destroy();
                cropper = null;
            });

            $("#crop").click(function() {
                var canvas = cropper.getCroppedCanvas();

                canvas.toBlob(function(blob) {
                    url = URL.createObjectURL(blob);
                    var reader = new FileReader();
                    reader.readAsDataURL(blob);
                    reader.onloadend = function() {
                        var base64data = reader.result;
                        $modal.modal('hide');
                        $(`[data-croppedImageId="${fileId}"]`).removeClass('d-none')
                            .attr(
                                'src',
                                base64data);
                        $(`#cropped_image_${fileId}`).val(
                            base64data);
                        setCurrentId(null);
                    }
                }, 'image/jpeg', 0.5);
            });

            // Rotate Left
            $("#rotate-left").click(function() {
                cropper.rotate(-90);
            });

            // Rotate Right
            $("#rotate-right").click(function() {
                cropper.rotate(90);
            });


        });
    </script>

    <script>
        $(document).on('change', '#upload_type', function() {
            let value = $(this).val();
            console.log(value);
            if (value == 1) {
                $('.toggle-single-image').addClass('d-none');
                $('.toggle-multiple-image').removeClass('d-none');
            } else {
                $('.toggle-multiple-image').addClass('d-none');
                $('.toggle-single-image').removeClass('d-none');
            }
        });
    </script>

    <script>
        $(document).on('change', '#data_type', function() {
            let value = $(this).val();
            console.log(value);
            if (value == 1) {
                $('.toggle-url').addClass('d-none');
                $('.toggle-upload_type').removeClass('d-none');
            } else {
                $('.toggle-multiple-image').addClass('d-none');
                $('.toggle-upload_type').addClass('d-none');
                $('.toggle-single-image').addClass('d-none');
                $('.toggle-url').removeClass('d-none');
            }
            // Adjust placeholder based on data_type
            if (value == 2) {
                $('input[name="url"]').attr('placeholder', 'Enter a URL in MP3 format');
            } else if (value == 3) {
                $('input[name="url"]').attr('placeholder', 'Enter an embedded video iframe link');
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
        });
    </script>
@endsection
