<body>
    <!-- POP-UP -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <div class="popup-head">
                <span class="close-btn">&times;</span>
                <div class="popup-title">Annual Report</div>
            </div>

            <div class="popup-image">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="{{ asset('career.jpg') }}" alt="Slide 1">
                        </div>
                        <div class="swiper-slide">
                            <img src="{{ asset('img/10.jpg') }}" type="application/pdf" width="100%" height="500px"
                                alt="Slide 2">
                        </div>
                        <div class="swiper-slide">
                            <img src="{{ asset('images/fav_icon.png') }}" alt="Slide 3">
                        </div>
                    </div>
                </div>

                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>

    <div class="wrapper" id="wrapper">
        <!-- ======== HEADER STARTS ======== -->
        <header>
            <!-- Top Navigation -->
            <div class="top">
                <div class="container">
                    <div class="top-nav">
                        <div class="top_content">
                            <!-- <div class="button-container"> -->
                            <button class="top-btn" onclick="changeFontSize('increase')">A+</button>
                            <button class="top-btn" onclick="changeFontSize('default')">A</button>
                            <button class="top-btn" onclick="changeFontSize('decrease')">A-</button>
                            <!-- </div> -->
                            <button class="top-btn">
                                <div>
                                    <i class="fas fa-sitemap"></i>
                                </div>
                                <div>
                                    <p>Site map</p>
                                </div>
                            </button>
                            <button class="top-btn">
                                <div>
                                    <i class="fas fa-eye" aria-hidden="true" aria-label="Screen Reader"></i>
                                </div>
                                <div>
                                    <p>Screen Reader</p>
                                </div>
                            </button>
                            <button class="top-btn">
                                <div>
                                    <i class="fas fa-signal"></i>
                                </div>
                                <div>
                                    <p>Low Bandwidth</p>
                                </div>
                            </button>
                            <button class="top-btn invert-button" onclick="toggleInvert()">
                                <div>
                                    <i class="fas fa-adjust"></i>
                                </div>
                                <div>
                                    <p>Color Invert</p>
                                </div>
                            </button>

                            <select class="lang">
                                <option value="eng" selected>Eng</option>
                                <option value="nep">Nep</option>
                            </select>


                            <!-- <a id="langBadge" class="badge" onclick="toggleLanguage()">Eng</a>

                            <script>
                                function toggleLanguage() {
                                    const badge = document.getElementById('langBadge');
                                    if (badge.innerText === 'Eng') {
                                        badge.innerText = 'Nep';
                                    } else {
                                        badge.innerText = 'Eng';
                                    }
                                }
                            </script> -->


                            <span id="clock"></span>
                            <!-- <h1><span id="nepaliDate"></span></h1> -->
                        </div>
                    </div>
                </div>
            </div>


            <!-- Larger Screen -->
            <section class="container head">
                <div class="top-right">
                    <a href="{{ route('frontend.home') }}">
                        <div class="logo">
                            <img src="../src/img/Emblem_of_Nepal 1.png" alt="" />
                        </div>
                    </a>
                    <div class="logo-text">
                        <ul>
                            <li class="first">Government of Nepal</li>
                            <li class="second">Nepal Agricultural Research Council</li>
                            <li class="third">National Agriculture Environment Research Center</li>
                            <li class="last">Khumaltar, Lalitpur, Nepal</li>
                        </ul>
                    </div>
                </div>
                <div class="top-slogan">
                    <ul>
                        <li>Achieving sustainability through better
                            management and climate resilient agriculture</li>
                    </ul>
                </div>
                <div class="top-left">
                    <div class="narc-logo">
                        <img src="../src/img/original-narc.png" alt="">
                    </div>
                    <div class="nepal-flag">
                        <img src="../src/img/nepal-flag.gif" alt="">
                    </div>
                </div>
            </section>

            <!-- Smaller Screen -->
            <section class="smaller-screen">
                <div class="smaller-top">
                    <div class="top-right">
                        <a href="./index.html">
                            <div class="logo">
                                <img src="../../src/img/Emblem_of_Nepal 1.png" alt="" />
                            </div>
                        </a>
                        <div class="logo-text">
                            <ul>
                                <li class="first">Government of Nepal</li>
                                <li class="second">Nepal Agricultural Research Council</li>
                                <li class="third">National Agriculture Environment Research Center</li>
                                <li class="last">Khumaltar, Lalitpur, Nepal</li>
                            </ul>
                        </div>
                    </div>

                    <div class="top-left">
                        <div class="narc-logo">
                            <img src="../src/img/original-narc.png" alt="">
                        </div>
                        <div class="nepal-flag">
                            <img src="../src/img/nepal-flag.gif" alt="">
                        </div>
                    </div>
                </div>

                <div class="smaller-slogan">
                    <ul>
                        <li>Achieving sustainability through better
                            management and climate resilient agriculture</li>
                    </ul>
                </div>
            </section>

        </header>
        <!-- ======== HEADER ENDS ======== -->




        <!-- ======== MENU STARTS ======== -->
        <div class="main-menu">
            <!-- <div class="container"> -->
            <header class="header-7 header__title bg__image__required" id="i7r7c">
                <div class="header-7-top">
                    <div class="container">
                        <div class="top__group">
                            <div class="top-logo">
                                <div class="top-logo-box">

                                </div>
                            </div>

                            <div class="hamburger__toggler">
                                <i class="fas fa-bars"></i>
                            </div>
                        </div>

                        <div class="header-7-bottom">
                            <div class="bottom-wrapper">
                                <div class="bottom-left">
                                    <div class="main__navMenu-bottom">
                                        <ul class="header__menu">
                                            <li class="nav__list dropdown">
                                                <a href="index.html" class="nav__link">
                                                    Home
                                                </a>
                                            </li>

                                            <li class="nav__list dropdown">
                                                <a href="#" class="nav__link">
                                                    About us
                                                    <i class="fas fa-chevron-down"></i>
                                                </a>
                                                <div class="dropdown__menu">
                                                    <ul>
                                                        <li class="dropdown__list">
                                                            <a href="./about/introduction.html"
                                                                class="dropdown__link">Introduction</a>
                                                        </li>
                                                        <li class="dropdown__list">
                                                            <a href="#" class="dropdown__link">Mandates</a>
                                                        </li>
                                                        <li class="dropdown__list">
                                                            <a href="#" class="dropdown__link">Citizens
                                                                Charter</a>
                                                        </li>
                                                        <li class="dropdown__list">
                                                            <a href="#" class="dropdown__link">Staffs</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>

                                            <li class="nav__list dropdown">
                                                <a href="./research_team/team.html" class="nav__link">
                                                    Research Team
                                                </a>
                                            </li>

                                            <li class="nav__list dropdown">
                                                <a href="#" class="nav__link">
                                                    Projects
                                                    <i class="fas fa-chevron-down"></i>
                                                </a>
                                                <div class="dropdown__menu">
                                                    <ul>
                                                        <li class="dropdown__list">
                                                            <a href="./project/regular.html"
                                                                class="dropdown__link">Regular Projects</a>
                                                        </li>
                                                        <li class="dropdown__list">
                                                            <a href="#" class="dropdown__link">Special
                                                                Projects</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>

                                            <li class="nav__list dropdown">
                                                <a href="#" class="nav__link">
                                                    Atlas
                                                    <i class="fas fa-chevron-down"></i>
                                                </a>
                                                <div class="dropdown__menu">
                                                    <ul>
                                                        <li class="dropdown__list">
                                                            <a href="#" class="dropdown__link">Atlas Content
                                                                One</a>
                                                        </li>

                                                        <li class="dropdown__list">
                                                            <a href="#" class="dropdown__link">Atlas Content
                                                                Two</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>

                                            <li class="nav__list dropdown">
                                                <a href="./agro-bulletin/bulletin-detail.html" class="nav__link">
                                                    Agro-met Bulletin
                                                </a>
                                            </li>

                                            <li class="nav__list dropdown">
                                                <a href="#" class="nav__link">
                                                    Publication
                                                    <i class="fas fa-chevron-down"></i>
                                                </a>
                                                <div class="dropdown__menu">
                                                    <ul>
                                                        <li class="dropdown__list">
                                                            <a href="/contact-us" class="dropdown__link">Press
                                                                Release</a>
                                                        </li>
                                                        <li class="dropdown__list">
                                                            <a href="/category/337" class="dropdown__link">News</a>
                                                        </li>
                                                        <li class="dropdown__list">
                                                            <a href="/feedback/" class="dropdown__link">Notices</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>

                                            <li class="nav__list dropdown">
                                                <a href="./contact/contact.html" class="nav__link">
                                                    Contact
                                                </a>
                                            </li>
                                        </ul>

                                        <form class="search-bar" action="#" method="get">
                                            <input type="text" placeholder="Search" name="search">
                                            <button type="submit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path
                                                        d="M10 2a8 8 0 016.32 13.252l4.462 4.463-1.414 1.414-4.463-4.462A8 8 0 1110 2zm0 2a6 6 0 100 12 6 6 0 000-12z" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- </div> -->

            <div id="all-blocks">
                <div id="iw0b">
                    <div class="sidebar__nav">
                        <div class="sidebar__nav-nav">
                            <div class="close__drawer">
                                <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="xmark"
                                    role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"
                                    data-fa-i2svg="" class="svg-inline--fa fa-xmark">
                                    <path fill="currentColor"
                                        d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z">
                                    </path>
                                </svg>
                            </div>

                            <div class="sidebar__nav-menu">
                                <ul>
                                    <li><a href="./index.html" class="nav__link">Home</a></li>

                                    <li class="sidebarHas__dropdown">
                                        <a href="" class="nav__link">
                                            About us
                                            <svg aria-hidden="true" focusable="false" data-prefix="fas"
                                                data-icon="chevron-right" role="img"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                                                data-fa-i2svg="" class="svg-inline--fa fa-chevron-right">
                                                <path fill="currentColor"
                                                    d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z">
                                                </path>
                                            </svg>
                                        </a>
                                        <div class="sidebar__dropdownMenu sidebarDropdown__menu">
                                            <ul>

                                                <li><a href="./about/introduction.html"
                                                        class="nav__link">Introduction</a></li>

                                                <li class="sidebarHas__dropdown">
                                                    <a href="#" class="nav__link">
                                                        Citizen Charter
                                                    </a>
                                                </li>

                                                <li><a href="#" class="nav__link">Staff</a></li>
                                                <li><a href="#" class="nav__link">Mandates</a></li>
                                            </ul>
                                        </div>
                                    </li>

                                    <li><a href="./research_team/team.html" class="nav__link">Research Team</a></li>

                                    <li class="sidebarHas__dropdown">
                                        <a href="" class="nav__link">
                                            Projects
                                            <svg aria-hidden="true" focusable="false" data-prefix="fas"
                                                data-icon="chevron-right" role="img"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                                                data-fa-i2svg="" class="svg-inline--fa fa-chevron-right">
                                                <path fill="currentColor"
                                                    d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z">
                                                </path>
                                            </svg>
                                        </a>
                                        <div class="sidebar__dropdownMenu sidebarDropdown__menu">
                                            <ul>

                                                <li><a href="./project/regular.html" class="nav__link">Regular
                                                        Projects</a></li>

                                                <li class="sidebarHas__dropdown">
                                                    <a href="#" class="nav__link">
                                                        Special Projects
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>

                                    <li class="sidebarHas__dropdown">
                                        <a href="#" class="nav__link">
                                            Atlas
                                            <svg aria-hidden="true" focusable="false" data-prefix="fas"
                                                data-icon="chevron-right" role="img"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                                                data-fa-i2svg="" class="svg-inline--fa fa-chevron-right">
                                                <path fill="currentColor"
                                                    d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z">
                                                </path>
                                            </svg>
                                        </a>
                                        <div class="sidebar__dropdownMenu sidebarDropdown__menu">
                                            <ul>

                                                <li><a href="#" class="nav__link">Atlas Content One</a></li>

                                                <li class="sidebarHas__dropdown">
                                                    <a href="#" class="nav__link">
                                                        Atlas Content Two
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>

                                    <li><a href="./agro-bulletin/bulletin-detail.html" class="nav__link">Agromet
                                            Bulletin</a></li>

                                    <li class="sidebarHas__dropdown">
                                        <a href="" class="nav__link">
                                            Publication
                                            <svg aria-hidden="true" focusable="false" data-prefix="fas"
                                                data-icon="chevron-right" role="img"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                                                data-fa-i2svg="" class="svg-inline--fa fa-chevron-right">
                                                <path fill="currentColor"
                                                    d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z">
                                                </path>
                                            </svg>
                                        </a>
                                        <div class="sidebar__dropdownMenu sidebarDropdown__menu">
                                            <ul>

                                                <li><a href="#" class="nav__link">Press Release</a></li>

                                                <li class="sidebarHas__dropdown">
                                                    <a href="#" class="nav__link">
                                                        News
                                                    </a>
                                                </li>

                                                <li class="sidebarHas__dropdown">
                                                    <a href="#" class="nav__link">
                                                        Notices
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>

                                    <li><a href="./contact/contact.html" class="nav__link">Contact</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="sidebar__nav">
                        <div class="sidebar__nav-nav">
                            <div class="close__drawer"><svg aria-hidden="true" focusable="false" data-prefix="fas"
                                    data-icon="xmark" role="img" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 384 512" data-fa-i2svg="" class="svg-inline--fa fa-xmark">
                                    <path fill="currentColor"
                                        d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z">
                                    </path>
                                </svg></div>
                            <div class="sidebar__nav-menu">
                                <ul>
                                    <li><a href="" class="nav__link">गृह पृष्ठ</a></li>
                                    <li class="sidebarHas__dropdown"><a href="" class="nav__link">
                                            हाम्रोबारे
                                            <svg aria-hidden="true" focusable="false" data-prefix="fas"
                                                data-icon="chevron-right" role="img"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                                                data-fa-i2svg="" class="svg-inline--fa fa-chevron-right">
                                                <path fill="currentColor"
                                                    d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z">
                                                </path>
                                            </svg></a>
                                        <div class="sidebar__dropdownMenu sidebarDropdown__menu">
                                            <ul>
                                                <li><a href="" class="nav__link">सेवाहरू</a></li>
                                                <li class="sidebarHas__dropdown"><a href="" class="nav__link">
                                                        मिडिया केन्द्र
                                                        <svg aria-hidden="true" focusable="false" data-prefix="fas"
                                                            data-icon="chevron-right" role="img"
                                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                                                            data-fa-i2svg="" class="svg-inline--fa fa-chevron-right">
                                                            <path fill="currentColor"
                                                                d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z">
                                                            </path>
                                                        </svg></a>
                                                    <div class="sidebar__dropdownMenu sidebarSubDropdown__menu">
                                                        <ul>
                                                            <li><a href="" class="nav__link">सेवाहरू</a></li>
                                                            <li class="sidebarHas__dropdown"><a href=""
                                                                    class="nav__link">
                                                                    मिडिया केन्द्र
                                                                    <svg aria-hidden="true" focusable="false"
                                                                        data-prefix="fas" data-icon="chevron-right"
                                                                        role="img"
                                                                        xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 320 512" data-fa-i2svg=""
                                                                        class="svg-inline--fa fa-chevron-right">
                                                                        <path fill="currentColor"
                                                                            d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z">
                                                                        </path>
                                                                    </svg></a>
                                                                <div
                                                                    class="sidebar__dropdownMenu sidebarSubDropdown__menu-more">
                                                                    <ul>
                                                                        <li><a href=""
                                                                                class="nav__link">सेवाहरू</a>
                                                                        </li>
                                                                        <li><a href="" class="nav__link">मिडिया
                                                                                केन्द्र</a></li>
                                                                        <li><a href=""
                                                                                class="nav__link">स्रोतहरू</a>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </li>
                                                            <li><a href="" class="nav__link">स्रोतहरू</a></li>
                                                        </ul>
                                                    </div>
                                                </li>
                                                <li><a href="" class="nav__link">स्रोतहरू</a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li><a href="" class="nav__link">सेवाहरू</a></li>
                                    <li><a href="" class="nav__link">स्रोतहरू</a></li>
                                    <li><a href="" class="nav__link">मिडिया केन्द्र</a></li>
                                    <li><a href="" class="nav__link">डाउनलोडहरू</a></li>
                                    <li><a href="" class="nav__link">अनलाइन सेवाहरू</a></li>
                                    <li><a href="" class="nav__link">सम्पर्क गर्नुहोस्</a></li>
                                </ul>
                            </div>
                            <div class="social__menu"><a href="" class="social__icon"><svg aria-hidden="true"
                                        focusable="false" data-prefix="fab" data-icon="facebook-f" role="img"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" data-fa-i2svg=""
                                        class="svg-inline--fa fa-facebook-f">
                                        <path fill="currentColor"
                                            d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z">
                                        </path>
                                    </svg></a><a href="" class="social__icon"><svg aria-hidden="true"
                                        focusable="false" data-prefix="fab" data-icon="x-twitter" role="img"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""
                                        class="svg-inline--fa fa-x-twitter">
                                        <path fill="currentColor"
                                            d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z">
                                        </path>
                                    </svg></a><a href="" class="social__icon"><svg aria-hidden="true"
                                        focusable="false" data-prefix="fab" data-icon="google" role="img"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 488 512" data-fa-i2svg=""
                                        class="svg-inline--fa fa-google">
                                        <path fill="currentColor"
                                            d="M488 261.8C488 403.3 391.1 504 248 504 110.8 504 0 393.2 0 256S110.8 8 248 8c66.8 0 123 24.5 166.3 64.9l-67.5 64.9C258.5 52.6 94.3 116.6 94.3 256c0 86.5 69.1 156.6 153.7 156.6 98.2 0 135-70.4 140.8-106.9H248v-85.3h236.1c2.3 12.7 3.9 24.9 3.9 41.4z">
                                        </path>
                                    </svg></a><a href="" class="social__icon"><svg aria-hidden="true"
                                        focusable="false" data-prefix="fas" data-icon="envelope" role="img"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""
                                        class="svg-inline--fa fa-envelope">
                                        <path fill="currentColor"
                                            d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48H48zM0 176V384c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V176L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z">
                                        </path>
                                    </svg></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <script>
                var searchToggler = document.querySelector('.search__toggler');
                var searchDropdown = document.querySelector('.search__cta');

                if (searchToggler) {
                    document.addEventListener("DOMContentLoaded", function() {
                        searchToggler.addEventListener('click', function(e) {
                            e.preventDefault()
                            searchDropdown.classList.toggle('active');
                        });
                    });
                    document.body.addEventListener('click', function(event) {
                        const isClickInside = searchToggler.contains(event.target) || searchDropdown.contains(event.target);

                        if (!isClickInside) {
                            searchDropdown.classList.remove('active');
                        }
                    });
                }
                var hamburgerBtn = document.querySelector('.hamburger__toggler');
                var sidebarMenu = document.querySelector('.sidebar__nav');
                var sidebarCLosebtn = document.querySelector('.close__drawer');
                if (hamburgerBtn) {
                    hamburgerBtn.addEventListener('click', (e) => {
                        sidebarMenu.classList.add('active');
                        document.querySelector('body').append(overlayDiv);
                        document.querySelector('body').style.overflow = 'hidden';
                    })
                    sidebarCLosebtn.addEventListener('click', () => {
                        sidebarMenu.classList.remove('active');
                        overlayDiv.remove();
                        document.querySelector('body').style.overflow = 'visible';
                        document.querySelector('.sidebarHas__dropdown').classList.remove('active')
                    })
                }
                $('.sidebar__nav-menu .nav__link').click(function(e) {
                    if ($(this).parent('.sidebarHas__dropdown').hasClass('sidebarHas__dropdown')) {
                        e.preventDefault();
                        $(this).parent('.sidebarHas__dropdown').toggleClass('active');
                    }
                })
            </script>
        </div>
        <!-- ======== MENU ENDS ======== -->

        <!-- ======== MAIN BODY STARTS ======== -->
        <main>
            <!-- HOME SECTION -->
            <div class="home">
                <section class="splide">
                    <div class="splide__track">
                        <ul class="splide__list">
                            <li class="splide__slide">
                                <div class="overlay">
                                    <div class="content">
                                        <h2>Join Us in Creating a Greener Tomorrow</h2>
                                        <p>Empowering Communities to Protect Nature and Embrace Sustainability</p>
                                        <button>
                                            <p>Explore Now</p>
                                        </button>
                                    </div>
                                </div>
                                <img src="../src/img/6.jpg" alt="Slide 1">
                            </li>
                            <li class="splide__slide">
                                <div class="overlay">
                                    <div class="content">
                                        <h2>Green Today for a Better Tomorrow</h2>
                                        <p>Together, We Protect Nature and Promote Sustainability</p>
                                        <button>
                                            <p>Explore Now</p>
                                        </button>
                                    </div>
                                </div>
                                <img src="../src/img/3.jpg" alt="Slide 1">
                            </li>
                            <li class="splide__slide">
                                <div class="overlay">
                                    <div class="content">
                                        <h2>Sow Green, Reap a Better Future</h2>
                                        <p>Nature's Guardians: Communities Embracing Sustainability</p>
                                        <button>
                                            <p>Explore Now</p>
                                        </button>
                                    </div>
                                </div>
                                <img src="../src/img/9.jpg" alt="Slide 3">
                            </li>
                        </ul>
                    </div>
                </section>
            </div>

            <!-- ABOUT SECTION -->
            <div class="container">
                <section class="about">
                    <div class="left-section">
                        <div class="heading">
                            <div class="title">ABOUT US</div>
                            <div class="sub-title">Committed to Environmental Stewardship and Sustainable Solutions
                            </div>
                        </div>
                        <div class="paragraph">
                            <p>Nepal's agriculture faces threats from climate change and environmental degradation,
                                including extreme weather and harmful agrochemical use, endangering food security.
                                The
                                National Agriculture Environment Research Centre (NAERC), formed by NARC, develops
                                resilient
                                technologies to protect agriculture, working with public and private partners to
                                support
                                food security and farmer livelihoods.</p>
                        </div>
                        <div class="link">
                            <li><a href="">See more >></a></li>
                        </div>
                    </div>

                    <div class="right-section">
                        <div class="about_image">
                            <img src="../src/img/earth-in-hand-507x573.png" alt="">
                        </div>
                    </div>
                </section>
            </div>
        </main>

        <!-- GALLERY SECTION -->
        <section class="gallery">
            <div class="container">
                <div class="gallery-title">Gallery</div>
                <div class="autoplay">
                    <div class="gallery-item">
                        <div class="gallery-image">
                            <img src="../src/img/10.jpg" alt="Slide 1">
                        </div>
                        <div class="gallery-caption">
                            <p>Hello NAERC</p>
                        </div>
                    </div>

                    <div class="gallery-item">
                        <div class="gallery-image">
                            <img src="../src/img/11.jpg" alt="Slide 2">
                        </div>
                        <div class="gallery-caption">
                            <p>Hello NAERC</p>
                        </div>
                    </div>

                    <div class="gallery-item">
                        <div class="gallery-image">
                            <img src="../src/img/9.jpg" alt="Slide 3">
                        </div>
                        <div class="gallery-caption">
                            <p>Hello NAERC</p>
                        </div>
                    </div>

                    <div class="gallery-item">
                        <div class="gallery-image">
                            <img src="../src/img/6.jpg" alt="Slide 4">
                        </div>
                        <div class="gallery-caption">
                            <p> Hello NARC</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- INFORMANTION SECTION -->
        <section class="news-bulletins">
            <div class="container">
                <div class="buttetins_content">
                    <!-- INFORMATION -->
                    <div class="b_information">
                        <div class="title">Information</div>
                        <div class="information-content">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active reports" id="home-tab" data-bs-toggle="tab"
                                        data-bs-target="#home-tab-pane" type="button" role="tab"
                                        aria-controls="home-tab-pane" aria-selected="true">Reports</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link notice" id="profile-tab" data-bs-toggle="tab"
                                        data-bs-target="#profile-tab-pane" type="button" role="tab"
                                        aria-controls="profile-tab-pane" aria-selected="false">Notices</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link news" id="contact-tab" data-bs-toggle="tab"
                                        data-bs-target="#contact-tab-pane" type="button" role="tab"
                                        aria-controls="contact-tab-pane" aria-selected="false">News</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <!-- FIRST TAB -->
                                <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel"
                                    aria-labelledby="home-tab" tabindex="0">
                                    <div class="items">
                                        <div class="item">
                                            <i class="fas fa-file-pdf"></i>
                                            <div class="item-info">
                                                <a href="#">Climate Smart Horticulture technologies_DRB</a>
                                                <p>Published Date: 2024-03-02</p>
                                            </div>
                                            <p class="size">Size: 978.62 KB</p>
                                        </div>

                                        <div class="item">
                                            <i class="fas fa-file-pdf"></i>
                                            <div class="item-info">
                                                <a href="#">GAP of DRM n CCA_AKG et al</a>
                                                <p>Published Date: 2024-03-02</p>
                                            </div>
                                            <p class="size">Size: 978.62 KB</p>
                                        </div>

                                        <div class="item">
                                            <i class="fas fa-file-pdf"></i>
                                            <div class="item-info">
                                                <a href="#">AFACI_Brochure</a>
                                                <p>Published Date: 2024-03-02</p>
                                            </div>
                                            <p class="size">Size: 978.62 KB</p>
                                        </div>

                                        <div class="view-more">View more</div>
                                    </div>
                                </div>
                                <!-- SECOND TAB -->
                                <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel"
                                    aria-labelledby="profile-tab" tabindex="0">
                                    <div class="items">
                                        <div class="item">
                                            <i class="fas fa-file-pdf"></i>
                                            <div class="item-info">
                                                <a href="#">Climate Smart Horticulture technologies_DRB</a>
                                                <p>Published Date: 2024-03-02</p>
                                            </div>
                                            <p class="size">Size: 978.62 KB</p>
                                        </div>

                                        <div class="item">
                                            <i class="fas fa-file-pdf"></i>
                                            <div class="item-info">
                                                <a href="#">GAP of DRM n CCA_AKG et al</a>
                                                <p>Published Date: 2024-03-02</p>
                                            </div>
                                            <p class="size">Size: 978.62 KB</p>
                                        </div>

                                        <div class="item">
                                            <i class="fas fa-file-pdf"></i>
                                            <div class="item-info">
                                                <a href="#">AFACI_Brochure</a>
                                                <p>Published Date: 2024-03-02</p>
                                            </div>
                                            <p class="size">Size: 978.62 KB</p>
                                        </div>

                                        <div class="view-more">View more</div>
                                    </div>
                                </div>
                                <!-- THIRD TAB -->
                                <div class="tab-pane fade" id="contact-tab-pane" role="tabpanel"
                                    aria-labelledby="contact-tab" tabindex="0">
                                    <div class="items">
                                        <div class="item">
                                            <i class="fas fa-file-pdf"></i>
                                            <div class="item-info">
                                                <a href="#">427th (Yr 9 No 26)_AAB</a>
                                                <p>Published Date: 2024-03-02</p>
                                            </div>
                                            <p class="size">Size: 978.62 KB</p>
                                        </div>

                                        <div class="item">
                                            <i class="fas fa-file-pdf"></i>
                                            <div class="item-info">
                                                <a href="#">427th (Yr 9 No 26)_AAB</a>
                                                <p>Published Date: 2024-03-02</p>
                                            </div>
                                            <p class="size">Size: 978.62 KB</p>
                                        </div>

                                        <div class="item">
                                            <i class="fas fa-file-pdf"></i>
                                            <div class="item-info">
                                                <a href="#">427th (Yr 9 No 26)_AAB</a>
                                                <p>Published Date: 2024-03-02</p>
                                            </div>
                                            <p class="size">Size: 978.62 KB</p>
                                        </div>

                                        <div class="view-more">View more</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- AGROMET BULLETIN -->
                    <div class="agro-Bulletin">
                        <div class="title">Agro-Bulletin</div>

                        <div class="items">
                            <div class="item">
                                <i class="fas fa-file-pdf"></i>
                                <div class="item-info">
                                    <a href="#">427th (Yr 9 No 26)_AAB</a>
                                    <p>Published Date: 2024-03-02</p>
                                </div>
                                <p class="size">Size: 978.62 KB</p>
                            </div>

                            <div class="item">
                                <i class="fas fa-file-pdf"></i>
                                <div class="item-info">
                                    <a href="#">427th (Yr 9 No 26)_AAB</a>
                                    <p>Published Date: 2024-03-02</p>
                                </div>
                                <p class="size">Size: 978.62 KB</p>
                            </div>

                            <div class="item">
                                <i class="fas fa-file-pdf"></i>
                                <div class="item-info">
                                    <a href="#">427th (Yr 9 No 26)_AAB</a>
                                    <p>Published Date: 2024-03-02</p>
                                </div>
                                <p class="size">Size: 978.62 KB</p>
                            </div>

                            <div class="view-more">View more</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FEEDBACK -->
        <section class="feedback">
            <div class="container">
                <div class="feedback_content">
                    <div class="feedback_left">
                        <h4>Empowering the Future of Farming</h4>
                        <p>Your feedback helps us improve and serve you better. Please take a moment to share your
                            thoughts
                            with us.</p>
                    </div>
                    <div class="feedback_right">
                        <div>
                            <button type="button" class="btn" data-bs-toggle="modal"
                                data-bs-target="#staticBackdrop">Feedback</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- MAP & INFORMATION OFFICER -->
        <section class="officer">
            <div class="container">
                <div class="officer_content">
                    <div class="content_left">
                        <iframe title= "map"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3532.8476032935605!2d85.28362467532311!3d27.691104676191877!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb1971a0ce21a3%3A0x39ca4ba28cf82384!2sEndeavor%20Nepal%20Pvt.%20Ltd.!5e0!3m2!1sen!2snp!4v1706685822257!5m2!1sen!2snp&quot; width=&quot;600&quot; height=&quot;450&quot; style=&quot;border:0;&quot; allowfullscreen=&quot;&quot; loading=&quot;lazy&quot; referrerpolicy=&quot;no-referrer-when-downgrade"
                            width="" height="350" style="border:0; width: 100%;" allowfullscreen=""
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="content_right">
                        <div class="frame">
                            <div class="frame_content">
                                <div class="info-image">
                                    <img src="../src/img/officers/Dr. Pradeep Shah.jpg" alt="">
                                </div>
                                <h2 class="designation">Information Officer</h2>
                                <p class="name">Dr. Pradeep Shah</p>
                                <p class="position">Scientist</p>
                                <p class="phone"><i class="fas fa-phone"></i>Phone: 9845051897</p>
                                <p class="email"><i class="fas fa-envelope"></i>pradeep75shah@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ======== MAIN BODY ENDS ======== -->
