    <!-- ======== FOOTER STARTS ======== -->
    <footer aria-labelledby="footer-section">
        <div class="container">
            <div class="footer-content">
                <div class="important-link" role="navigation" aria-labelledby="important-links">
                    <div class="footer-content-title">{{ translate('Important Links') }}</div>

                    <ul>
                        @foreach ($important_link as $item)
                            <li>
                                <a href="{{ $item->url }}" aria-label="{{ translate($item->title) }}">
                                    {{ translate($item->title) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="other-link" role="navigation" aria-labelledby="other-links">
                    <div class="footer-content-title">{{ translate('Other Links') }}</div>
                    <ul>
                        @foreach ($other_link as $item)
                            <li><a href="{{ $item->url }}"
                                    aria-label="{{ translate($item->title) }}">{{ translate($item->title) }}</a></li>
                        @endforeach
                    </ul>
                </div>


                <div class="contact-us" role="contentinfo" aria-labelledby="contact-us">

                    <div class="footer-content-title">{{ translate('Contact us') }}</div>

                    <div class="contact-us-content">

                        <div class="contact-organization">
                            <div class="contact-icon">
                                <i class="fas fa-home"></i>
                            </div>
                            <div class="contact-info"
                                aria-label="{{ translate('Nepal Agricultural Research Council') }}">
                                {{ getConfig('organization-name') }}
                            </div>
                        </div>

                        <div class="contact-organization">
                            <div class="contact-icon">
                                <i class="fas fa-location"></i>
                            </div>
                            <div class="contact-info" aria-label="{{ translate(getConfig('location')) }}">
                                {{ getConfig('location') }}
                            </div>
                        </div>

                        <div class="contact-organization">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <a href="mailto:{{ getConfig('email') }}" style="color:white;">
                                <div class="contact-info" aria-label="{{ translate(getConfig('email')) }}">
                                    {{ getConfig('email') }}</div>
                            </a>
                        </div>

                        <div class="contact-organization">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-info" aria-label="{{ translate(getConfig('contact-number')) }}">
                                {{ translate('Phone') }}:
                                {{ getConfig('contact-number') }}</div>
                        </div>

                    </div>

                </div>

                <div class="office-hours">
                    <div class="footer-content-title">{{ translate('Office Hours') }}</div>
                    <div class="office-hours-content">
                        <div class="office-hours-summer">
                            <div class="office-hours-title">
                                {{ translate('Summer') }}: . {{ getConfig('summer-date-range') }}

                            </div>
                            <div class="summer-time">
                                <p>{{ translate('Sun - Thu') }}: . {{ getConfig('summer-hours-sun---thu') }}</p>
                                <p>{{ translate('Fri') }}: .{{ getConfig('summer-hours-fri') }}</p>
                            </div>
                        </div>

                        <div class="office-hour-line"></div>
                        <div class="office-hours-winter">
                            <div class="office-hours-title">
                                {{ translate('Winter') }}: . {{ getConfig('winter-date-range') }}
                            </div>
                            <div class="winter-time">
                                <p>{{ translate('Sun - Thu') }}: . {{ getConfig('winter-hours-sun---thu') }}</p>
                                <p>{{ translate('Fri') }}: .{{ configText('winter-hours-fri') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div class="container">
        <div class="footer-bottom" role="contentinfo">
            <p class="update" aria-live="polite">{{ translate('Last Updated') }}: <span class="update-date">
                    {{ $lastUpdatedAt }} </span>
            </p>
            <p class="copyright" aria-label="Copyright information: NAERC - Powered by Endeavor Nepal">©<span
                    id="current-year"></span> &nbsp;NAERC -
                <a href="https://www.endeavornepal.com/">{{ translate('Powered by Endeavor Nepal') }}</a>
            </p>
            <p class="visitors">{{ translate('Visitors') }}:
                @foreach (str_split((string) $count) as $digit)
                    <span class="digit">{{ translate($digit) }}</span>
                @endforeach
            </p>
        </div>
    </div>
    <!-- ======== FOOTER ENDS ======== -->
    </div>

    <!-- Scroll to top button with Bootstrap styling -->
    <button id="scrollToTopBtn" class="btn btn-success" onclick="scrollToTop()"
        style=" color:white; background-color: #24B14D; transition: background-color 0.3s ease; z-index:1000"
        onmouseover="this.style.backgroundColor='#4F5354'" onmouseout="this.style.backgroundColor='#24B14D'">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Scroll to top script -->
    <script>
        // Show/hide button based on scroll position
        window.onscroll = function() {
            var scrollToTopBtn = document.getElementById("scrollToTopBtn");
            if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
                scrollToTopBtn.style.display = "block";
            } else {
                scrollToTopBtn.style.display = "none";
            }
        };

        function scrollToTop() {
            // Scroll to the top of the document with smooth behavior
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>

    <script>
        function changeColor(element) {
            element.classList.toggle('clicked');
        }
    </script>

    <script>
        document.getElementById('current-year').textContent = new Date().getFullYear();
    </script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const swiper = new Swiper('.swiper-container', {
                loop: true,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                slidesPerView: 1,
                spaceBetween: 10,
            });
        });
    </script>



    <!-- NEPAL SAMBAT JS -->
    <script>
        const NS_MONTHS = ["कछला", "थिंला", "प्वँहेला", "सिल्ला", "चिल्ला", "चौला", "बछला", "तछला", "दिल्ला", "गुँला",
            "ञला", "कौला"
        ];
        const NS_AD_OFFSET = 879;

        function arabic_number_to_nepali(number) {
            const NEPALI_DIGITS = ["०", "१", "२", "३", "४", "५", "६", "७", "८", "९"];
            return number.toString().split('').map(digit => NEPALI_DIGITS[digit] || digit).join('');
        }

        function getNepalSambatDate(date) {
            const gregYear = date.getFullYear();
            const gregMonth = date.getMonth() + 1; // JS months are 0-indexed (0 = January)
            const gregDate = date.getDate();

            // Approximate start of Nepal Sambat New Year (late October)
            const NS_NEW_YEAR_START = new Date(gregYear, 9, 25); // October 25
            let nsYear = gregYear - NS_AD_OFFSET;

            if (date < NS_NEW_YEAR_START) {
                nsYear--;
            }

            let nsMonthIndex;
            if (gregMonth <= 10) {
                nsMonthIndex = gregMonth + 2;
            } else {
                nsMonthIndex = gregMonth - 11;
            }

            const nsMonth = NS_MONTHS[nsMonthIndex];
            const nepaliYear = arabic_number_to_nepali(nsYear);
            const nepaliDate = arabic_number_to_nepali(gregDate);

            // Adding colon after "नेपाल संवत"
            return `नेपाल संवत: ${nepaliYear} ${nsMonth} - ${nepaliDate}`;
        }

        // Show today's Nepal Sambat date
        function updateDate() {
            const dateToUse = new Date();
            const nsDate = getNepalSambatDate(dateToUse);
            document.getElementById('nepaliDate').textContent = nsDate;
        }

        // Show today's date initially
        window.onload = updateDate;
    </script>


    <!-- ======== SCRIPT LINK ======== -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0-alpha1/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- ======== SCRIPT LINK ======== -->
    <script src="{{ asset('js/frontend/js/header.js') }}"></script>
    <script src="{{ asset('js/frontend/js/colorinvert.js') }}"></script>
    <script src="{{ asset('js/frontend/js/time.js') }}"></script>
    <script src="{{ asset('js/frontend/js/onlytime.js') }}"></script>
    <script src="{{ asset('js/frontend/js/nepali.js') }}"></script>
    <script src="{{ asset('js/frontend/js/fontsize.js') }}"></script>
    <script src="{{ asset('js/frontend/js/splide.js') }}"></script>
    <script src="{{ asset('js/frontend/js/popup.js') }}"></script>
    <script src="{{ asset('js/frontend/js/faq.js') }}"></script>

    <!-- Bootstrap JS (CDN link) -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"
        integrity="sha384-pzjw8f+ua7Kw1TIq0FxdfX1Kse41tBJL2OM5gUq5DkDqcUewVjqjFg1E5k7H4SYZ" crossorigin="anonymous">
    </script>


    <!-- Tab-menu JS -->
    <script src="../js/tabmenu.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <!-- SPLIDE JS -->
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.9/dist/js/splide.min.js"></script>
    <script>
        var splide = new Splide('.splide', {
            type: 'loop',
            perPage: 1,
            autoplay: true,
            interval: 3000
        });

        splide.mount();
    </script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Slick JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <!-- Custom JS -->
    <script>
        $(document).ready(function() {
            $('.autoplay').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                responsive: [{
                        breakpoint: 1024,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
        });
    </script>

    <script>
        // Select all navigation links
        const navLinks = document.querySelectorAll('.header__menu .nav__link');

        // Get the current page URL
        const currentUrl = window.location.href;

        // Loop through all links
        navLinks.forEach(link => {
            // Check if the link's href matches the current URL
            if (link.href === currentUrl) {
                // Add the 'active' class to the parent list item
                link.classList.add('active');
            }
        });
    </script>

    <script>
        function redirectToLink() {
            const selectElement = document.getElementById('userSelect');
            const selectedValue = selectElement.value;
            // alert(selectedValue);
            if (selectedValue) {
                window.location.href = selectedValue;
            }
        }
    </script>


    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <!-- gallery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"
        integrity="sha512-IsNh5E3eYy3tr/JiX2Yx4vsCujtkhwl7SLqgnwLNgf04Hrt9BT9SXlLlZlWx+OK4ndzAoALhsMNcCmkggjZB1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            $('.gallery-main-content a.gallery').magnificPopup({
                type: 'image',
                gallery: {
                    enabled: true
                }
            });
        });
    </script>


    <!-- FLIPBOOK JS -->
    <script src="https://cdn.jsdelivr.net/npm/@dearhive/dearflip-jquery-flipbook@1.7.3/dflip/js/dflip.min.js"></script>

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
        function getSearchDetails(formTableNameAndId) {
            const form = document.getElementById(formTableNameAndId);
            form.submit();
        }

        function submitFormBasedOnSelection() {
            const sortSelect = document.getElementById('sortSelect');
            const hiddenSort = document.getElementById('hiddenSort');
            const sortForm = document.getElementById('sortForm');
            // Update the hidden input value based on the dropdown selection
            hiddenSort.value = sortSelect.value;
            // Submit the form
            sortForm.submit();
        }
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

    {{-- <script>
        const marquee = document.querySelector('.highlight-marquee');

        marquee.addEventListener('mouseover', function() {
            element.setAttribute('scrollamount', 10)
            // this.classList.add('paused');
        });

        marquee.addEventListener('mouseout', function() {
            this.classList.remove('paused');
        });
    </script> --}}
