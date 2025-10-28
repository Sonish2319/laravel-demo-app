<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="author" content="Script Tutorials" />
    <meta name="keyword" content="National Agriculture Environment Research Council, Lalitpur">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin-PDF</title>
    <link rel="icon" href="https://nijamatilive.conceptualframe.com/public/uploads/logo/logo-34655-png"
        type="image/x-icon">

    <!-- ======== ICONS LINKS ======== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- ======== BOOTSTRAP LINKS ======== -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KyZXEJhoCz9eZCsF6J5T3LqHb9vvo7CgOp3lL9JrJHpgW1gGbSkz8yN42kP30T93" crossorigin="anonymous">

    <!-- ======== FONT LINKS ======== -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- ======== Font Awesome for Icons ======== -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">

    <!-- ======== Splide CSS ======== -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.9/dist/css/splide.min.css">

    <!-- Include Slick CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

    <!-- Bootstrap CSS (CDN link) -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZk8Gbtq8A5LfJpHkmM8f9r57fFh96VAt9gseF1M2bV5BGF1y8lJ5r" crossorigin="anonymous">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />

    <!-- FlipBook -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@dearhive/dearflip-jquery-flipbook@1.7.3/dflip/css/dflip.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@dearhive/dearflip-jquery-flipbook@1.7.3/dflip/css/themify-icons.min.css" />

    <!-- ======== CSS LINKS ======== -->
    <link rel="stylesheet" href="../../css/main.css">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/header.css">
    <link rel="stylesheet" href="../../css/footer.css">
    <link rel="stylesheet" href="../../css/menu.css">
    <link rel="stylesheet" href="../../css/about/intro.css">
    <link rel="stylesheet" href="../../css/bulletin/bulletin.css">
    <link rel="stylesheet" href="../../css/contact/contact.css">

    <link rel="stylesheet" href="../../css/bulletin/bulletin.css">
    <link rel="stylesheet" href="../../css/bulletin/bulletin-flip.css">

    <!-- ADDED -->
    <link rel="stylesheet" href="../css/menu.css">

    <link rel="stylesheet" href="https://giwmscdnone.gov.np/static/assets/css/style.css?v=3">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"
        integrity="sha512-GWzVrcGlo0TxTRvz9ttioyYJ+Wwk9Ck0G81D+eO63BaqHaJ3YZX9wuqjwgfcV/MrB2PhaVX9DkYVhbFpStnqpQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</head>

<body>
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
                            <!-- <button class=" lang">
                                <div class="language-toggle">
                                    <a href="#" id="lang-toggle" class="lang__option lang__option--current">
                                        Eng <span class="lang__chevron">›</span>
                                    </a>
                                    <ul class="lang__list">
                                        <li>
                                            <a href="#" class="lang__option">Nep</a>
                                        </li>
                                    </ul>
                                </div>
                            </button> -->
                            <span id="clock"></span>
                        </div>
                        <!-- <div class="top_socialicons">
                            <a href="https://facebook.com" target="_blank" aria-label="Facebook">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <a href="https://youtube.com" target="_blank" aria-label="YouTube">
                                <i class="fab fa-youtube" style="color: #FF0000;"></i>
                            </a>
                        </div> -->
                    </div>
                </div>
            </div>

            <!-- Larger Screen -->
            <section class="container head">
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
                <div class="top-slogan">
                    <ul>
                        <li>Achieving sustainability through better
                            management and climate resilient agriculture</li>
                    </ul>
                </div>
                <div class="top-left">
                    <div class="narc-logo">
                        <img src="../../src/img/original-narc.png" alt="">
                    </div>
                    <div class="nepal-flag">
                        <img src="../../src/img/nepal-flag.gif" alt="">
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
                            <img src="../../src/img/original-narc.png" alt="">
                        </div>
                        <div class="nepal-flag">
                            <img src="../../src/img/nepal-flag.gif" alt="">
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
            <!-- <div class="container">
                <ul class="nav">
                    <li>
                        <a href="https://nijamatilive.conceptualframe.com">
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" width="30" height="30"
                                viewBox="0 0 39.573 30.773">
                                <path
                                    d="M19.261,10.237,6.595,20.669V31.928a1.1,1.1,0,0,0,1.1,1.1l7.7-.02a1.1,1.1,0,0,0,1.094-1.1V25.333a1.1,1.1,0,0,1,1.1-1.1h4.4a1.1,1.1,0,0,1,1.1,1.1V31.9a1.1,1.1,0,0,0,1.1,1.1l7.7.021a1.1,1.1,0,0,0,1.1-1.1V20.661L20.312,10.237A.837.837,0,0,0,19.261,10.237Zm20.007,7.09-5.743-4.734V3.078a.824.824,0,0,0-.824-.824H28.853a.824.824,0,0,0-.824.824V8.066l-6.151-5.06a3.3,3.3,0,0,0-4.191,0L.3,17.327a.824.824,0,0,0-.11,1.161l1.752,2.13A.824.824,0,0,0,3.1,20.73L19.261,7.42a.837.837,0,0,1,1.051,0l16.16,13.31a.824.824,0,0,0,1.161-.11l1.752-2.13a.824.824,0,0,0-.117-1.163Z"
                                    fill="white" />
                            </svg>
                        </a>
                    </li>

                    <li>
                        <a href="#">About Us
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="7" viewBox="0 0 12.057 7.443"
                                class="dropdown-icon">
                                <path d="M1 1l5 5 5-5" fill="none" stroke="white" stroke-width="2" />
                            </svg></a>
                        <ul class="dropdown-menu">
                            <li><a href="./about/introduction.html">Introduction</a></li>
                            <li><a href="#">Aims & Goals</a></li>
                            <li><a href="#">Message From DG</a></li>
                            <li><a href="#">Organization Chart</a></li>
                            <li><a href="#">Staffs</a></li>
                        </ul>
                    </li>
        
                    <li>
                        <a href="./research_team/research_team.html">Research Team</a>
                    </li>

                    <li>
                        <a href="#">Projects
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="7" viewBox="0 0 12.057 7.443"
                                class="dropdown-icon">
                                <path d="M1 1l5 5 5-5" fill="none" stroke="white" stroke-width="2" />
                            </svg>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="./project/regular.html">Regular Porjects</a></li>
                            <li><a href="#">Special Prrojects</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="./agro-bulletin/bulletin-detail.html">Agro-Bulletin</a>
                    </li>

                    <li>
                        <a href="#">Atlas</a>
                    </li>

                    <li>
                        <a href="#">Publication
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="7" viewBox="0 0 12.057 7.443"
                                class="dropdown-icon">
                                <path d="M1 1l5 5 5-5" fill="none" stroke="white" stroke-width="2" />
                            </svg>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="./publication/news.html">News</a></li>
                            <li><a href="#">Notices</a></li>
                            <li><a href="#">Tender</a></li>
                            <li><a href="#">Press Release</a></li>
                        </ul>
                    </li>

                    <li>
                        <a href="./contact/contact.html">Contact</a>
                    </li>
                </ul>
           
                <form class="search-bar" action="#" method="get">
                    <input type="text" placeholder="Search..." name="search">
                    <button type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M10 2a8 8 0 016.32 13.252l4.462 4.463-1.414 1.414-4.463-4.462A8 8 0 1110 2zm0 2a6 6 0 100 12 6 6 0 000-12z" />
                        </svg>
                    </button>
                </form>
            </div> -->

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
                                                <a href="#" class="nav__link">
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
                                                            <a href="#" class="dropdown__link">Introduction</a>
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
                                                <a href="#" class="nav__link">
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
                                                            <a href="#" class="dropdown__link">Regular
                                                                Projects</a>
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
                                                            <a href="#" class="dropdown__link">Form regarding
                                                                VAPT</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>

                                            <li class="nav__list dropdown">
                                                <a href="#" class="nav__link">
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
                                                <a href="#" class="nav__link">
                                                    Contact
                                                </a>
                                            </li>
                                        </ul>

                                        <form class="search-bar" action="#" method="get">
                                            <input type="text" placeholder="Search..." name="search">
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
                                    <li><a href="#" class="nav__link">Home</a></li>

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

                                                <li><a href="" class="nav__link">Introduction</a></li>

                                                <li class="sidebarHas__dropdown">
                                                    <a href="" class="nav__link">
                                                        Citizen Charter
                                                    </a>
                                                </li>

                                                <li><a href="" class="nav__link">Staff</a></li>
                                                <li><a href="" class="nav__link">Mandates</a></li>
                                            </ul>
                                        </div>
                                    </li>

                                    <li><a href="#" class="nav__link">Research Team</a></li>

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

                                                <li><a href="" class="nav__link">Regular Projects</a></li>

                                                <li class="sidebarHas__dropdown">
                                                    <a href="" class="nav__link">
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

                                                <li><a href="" class="nav__link">Regular Projects</a></li>

                                                <li class="sidebarHas__dropdown">
                                                    <a href="" class="nav__link">
                                                        Special Projects
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>

                                    <li><a href="#" class="nav__link">Agromet Bulletin</a></li>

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

                                                <li><a href="" class="nav__link">Press Release</a></li>

                                                <li class="sidebarHas__dropdown">
                                                    <a href="" class="nav__link">
                                                        News
                                                    </a>
                                                </li>

                                                <li class="sidebarHas__dropdown">
                                                    <a href="" class="nav__link">
                                                        Notices
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>

                                    <li><a href="#" class="nav__link">Contact</a></li>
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

        <!-- ======== CONTENT STARTS ======== -->
        <main class="main-content">
            <div class="container">
                <div class="bulletin-pdf">
                    <div class="bulletin-pdf-title">421st (Yr 9 No 20)_AAB_2080-05-08</div>
                    <div class="bulletin-pdf-desc">
                        <p>E-Library Access provides a comprehensive range of agricultural publications and eBooks,
                            offering
                            valuable resources for students, researchers, and professionals in the field. Through this
                            platform, users can access an extensive collection of digital materials covering topics such
                            as
                            crop science, sustainable farming, agribusiness, soil health, and advanced agricultural
                            technologies.</p>
                    </div>
                </div>
                <div class="detail-4">
                    <div class="custom-container">
                        <div class="detail__page-inner">
                            <div class="detail__page-inner-image">

                                <div class="detail__page-inner-seperator">
                                    <div class="_df_book" id="flipbookContainer"></div>
                                    <br>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <!-- ======== CONTENT ENDS ======== -->

        <!-- ======== FOOTER STARTS ======== -->
        <footer class="footer">
            <div class="container">
                <div class="footer-container">
                    <div class="footer-section">
                        <h4>Important Links</h4>
                        <ul>
                            <li><a href="#">About us</a></li>
                            <li><a href="#">NARC Stations & Command District Map</a></li>
                            <li><a href="./faq/faq.html">FAQ</a></li>
                            <li><a href="#">Terms & conditions</a></li>
                        </ul>
                    </div>
                    <div class="footer-section">
                        <h4>Other Links</h4>
                        <ul>
                            <li><a href="#">About us</a></li>
                            <li><a href="#">ACASA</a></li>
                            <li><a href="#">NARC</a></li>
                            <li><a href="#">Sitemap</a></li>
                        </ul>
                    </div>
                    <div class="footer-section">
                        <h4>Contact us</h4>
                        <div class="information-organization">
                            <i class="fas fa-building"></i>
                            <p> Nepal Agricultural Research Council<br>National Agriculture Environment Research Center
                                <br>(NAERC)
                            </p>
                        </div>
                        <div class="information">
                            <i class="fas fa-map-marker-alt"></i>
                            <p>Khumaltar, Lalitpur, Nepal</p>
                        </div>
                        <div class="information">
                            <i class="fas fa-envelope"></i>
                            <p>env.narc@narc.gov.np</p>
                        </div>
                        <div class="information">
                            <i class="fas fa-phone"></i>
                            <p> Phone: +977-1-5423041</p>
                        </div>
                    </div>
                    <div class="footer-section">
                        <h4>Office Hours</h4>
                        <p class="time">Summer (Magh 16 to Kartik 15)</p>
                        <p>Sun - Thu: (10:00 A.M. - 5:00 P.M.)</p>
                        <p>Fri: (10:00 A.M. - 3:00 P.M.)</p>
                        <p class="time">Winter (Kartik 16 to Magh 15)</p>
                        <p>Sun - Thu: (10:00 A.M. - 4:00 P.M.)</p>
                        <p>Fri: (10:00 A.M. - 3:00 P.M.)</p>
                    </div>
                </div>
            </div>
        </footer>

        <div class="container">
            <div class="footer-bottom">
                <p class="update">Last Update: <span class="update-date">12 Nov, 2024</span></p>
                <p class="copyright">©2024 NAERC - Powered by Endeavor Nepal</p>
                <p class="visitors">Visitors:
                    <span class="digit">5</span>
                    <span class="digit">5</span>
                    <span class="digit">1</span>
                    <span class="digit">4</span>
                </p>
            </div>
        </div>
        <!-- ======== FOOTER ENDS ======== -->

    </div>

    <!-- ======== FOOTER ENDS ======== -->


    <!-- ======== SCRIPT LINK ======== -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0-alpha1/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- ======== Splide JavaScript ======== -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.9/dist/js/splide.min.js"></script>
    <script>
        var splide = new Splide('.splide', {
            type: 'loop',
            perPage: 1,
            autoplay: true,
            interval: 3000
        });

        splide.mount();
    </script> -->

    <!-- ======== SCRIPT LINK ======== -->
    <script src="../js/header.js"></script>
    <script src="../js/colorinvert.js"></script>
    <script src="../js/time.js"></script>
    <script src="../js/fontsize.js"></script>
    <script src="../js/splide.js"></script>

    <!-- ======== Include jQuery and Slick JS for GALLERY SECTION ======== -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.autoplay').slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
            });
        });
    </script>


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

    <!-- FLIPBOOK JS -->
    <script src="https://cdn.jsdelivr.net/npm/@dearhive/dearflip-jquery-flipbook@1.7.3/dflip/js/dflip.min.js"></script>

    <script>
        //best to start when the document is loaded
        jQuery(document).ready(function() {
            var options = {
                webgl: true,
                webglShadow: false,
                soundEnable: true,
                backgroundColor: 'gray',
                icons: {
                    'altnext': 'ti-angle-right',
                    'altprev': 'ti-angle-left',
                    'next': 'ti-angle-right',
                    'prev': 'ti-angle-left',
                    'end': 'ti-angle-double-right',
                    'start': 'ti-angle-double-left',
                    'share': 'ti-sharethis',
                    'help': 'ti-help-alt',
                    'more': 'ti-more-alt',
                    'download': 'ti-download',
                    'zoomin': 'ti-zoom-in',
                    'zoomout': 'ti-zoom-out',
                    'fullscreen': 'ti-fullscreen',
                    'fitscreen': 'ti-arrows-corner',
                    'thumbnail': 'ti-layout-grid2',
                    'outline': 'ti-menu-alt',
                    'close': 'ti-close',
                    'doublepage': 'ti-book',
                    'singlepage': 'ti-file',
                    'sound': 'ti-volume',
                    'facebook': 'ti-facebook',
                    'google': 'ti-google',
                    'twitter': 'ti-twitter-alt',
                    'mail': 'ti-email',
                    'play': 'ti-control-play',
                    'pause': 'ti-control-pause'
                },
            };

            var pdf = 'https://giwmscdnone.gov.np/media/app/public/1/posts/1677582409_54.pdf';
            // var pdf = 'bulletin.pdf';
            var flipBook = $("#flipbookContainer").flipBook(pdf, options);
        });
    </script>
</body>

</html>
