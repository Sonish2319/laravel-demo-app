{{-- <script>
     $.widget.bridge('uibutton', $.ui.button)
 </script> --}}
<!-- Bootstrap 4 -->
<script src="{{ asset('system/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
</script>
<!-- ChartJS -->
<script src="{{ asset('system/plugins/chart.js/Chart.min.js') }}"></script>
<!-- Sparkline -->
<script src="{{ asset('system/plugins/sparklines/sparkline.js') }}"></script>
<!-- JQVMap -->
<script src="{{ asset('system/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
<script src="{{ asset('system/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
<!-- jQuery Knob Chart -->
<script src="{{ asset('system/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
<!-- daterangepicker -->
<script src="{{ asset('system/plugins/moment/moment.min.js') }}"></script>
<script src="{{ asset('system/plugins/daterangepicker/daterangepicker.js') }}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{ asset('system/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<!-- Summernote -->
<script src="{{ asset('system/plugins/summernote/summernote-bs4.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('system/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>

<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>




<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.2.0/jquery.magnific-popup.min.js"
    integrity="sha512-fCRpXk4VumjVNtE0j+OyOqzPxF1eZwacU3kN3SsznRPWHgMTSSo7INc8aY03KQDBWztuMo5KjKzCFXI/a5rVYQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<script src="https://nepalidatepicker.sajanmaharjan.com.np/nepali.datepicker/js/nepali.datepicker.v4.0.4.min.js"
    type="text/javascript"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.2.0/jquery.magnific-popup.min.js"
    integrity="sha512-fCRpXk4VumjVNtE0j+OyOqzPxF1eZwacU3kN3SsznRPWHgMTSSo7INc8aY03KQDBWztuMo5KjKzCFXI/a5rVYQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.6/cropper.js"></script>


<script>
    let test = "{!! app()->getLocale() !!}";

    $('.np_date').nepaliDatePicker({
        language: test == 'np' ? 'np' : 'english'
    });

    $(document).ready(function() {
        $('.np_date').on('input', function() {
            let value = $(this).val();
            value = value.replace(/[^0-9]/g, '');
            if (value.length > 4 && value.length <= 6) {
                value = value.replace(/^(\d{4})(\d{1,2})/, '$1-$2');
            } else if (value.length > 6) {
                value = value.replace(/^(\d{4})(\d{2})(\d{1,2})/, '$1-$2-$3');
            }
            value = value.substring(0, 10);
            $(this).val(value);
        });
    });
</script>

<script>
    $('.np_date1').nepaliDatePicker({
        language: test == 'np' ? 'np' : 'english'
    });

    $(document).ready(function() {
        $('.np_date1').on('input', function() {
            let value = $(this).val();
            value = value.replace(/[^0-9]/g, '');
            if (value.length > 4 && value.length <= 6) {
                value = value.replace(/^(\d{4})(\d{1,2})/, '$1-$2');
            } else if (value.length > 6) {
                value = value.replace(/^(\d{4})(\d{2})(\d{1,2})/, '$1-$2-$3');
            }
            value = value.substring(0, 10);
            $(this).val(value);
        });
    });
</script>





{{-- Magnific Popup --}}
<script>
    $(document).ready(function() {
        $('.image-link').magnificPopup({
            type: 'image'
        });
    });
</script>


<script>
    $(document).ready(function() {
        $('.upload').on('change', function(event) {
            var input = event.target;
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('.preview').attr('src', e.target.result).removeClass('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#title').on('keyup', function() {
            var title = $(this).val().toLowerCase().trim();
            var slug = title.replace(/\s+/g, '-').replace(/[^\w\-]+/g, '');
            $('#slug').val(slug);
        });
    });
</script>


{{-- Restrict to 5 digits --}}
<script>
    document.querySelectorAll('.restrict-5-digit').forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.length > 5) {
                this.value = this.value.slice(0, 5);
            }
        });
    });
</script>


<script>
    function previewImage(previewClass, event) {
        var input = event.target;
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('.' + previewClass).attr('src', e.target.result).removeClass('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>


{{-- Magnific Popup --}}
<script>
    $(document).ready(function() {
        $('.image-link').magnificPopup({
            type: 'image'
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


{{-- Nepalify --}}
<script src="https://unpkg.com/nepalify"></script>
<script>
    $(document).ready(function() {
        $('.nepali-input').on('input', function() {
            const nepaliText = nepalify.format($(this).val(), {
                lang: "ne"
            });
            $(this).val(nepaliText);
        });
    });
</script>



<script>
    $(document).on('click', '.action-btn', function(event) {
        event.preventDefault();
        var button = $(this);
        var form = button.closest('form')[0];
        var icon = button.find('i');
        var originalIconClass = icon.attr('class');

        if (form.checkValidity()) {
            button.prop('disabled', true);
            icon.attr('class', 'fas fa-spinner fa-spin');
            form.submit();
            form.reportValidity();
        }
    });
</script>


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
