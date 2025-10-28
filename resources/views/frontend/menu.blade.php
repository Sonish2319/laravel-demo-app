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
                                        <div style="display: flex; align-items: center;  width: 1100px;">
                                            <div>
                                                <ul class="header__menu">
                                                    @php
                                                        $tabIndex = 9;
                                                    @endphp
                                                    <ul class="nav__menu" id="menuContainer">
                                                        @foreach ($menus->sortBy('rank') as $menu)
                                                            <li class="nav__list menu-item">
                                                                <a href="{{ $menu->url }}"
                                                                    class="nav__link {{ $menu->children->count() ? 'disabled' : '' }}">
                                                                    {{ translate($menu->title) }}
                                                                    @if ($menu->children->count())
                                                                        <i class="fas fa-chevron-down"></i>
                                                                    @endif
                                                                </a>
                                                                @if ($menu->children->count())
                                                                    <div class="dropdown__menu">
                                                                        <ul>
                                                                            @foreach ($menu->children->sortBy('rank') as $child)
                                                                                <li class="dropdown__list">
                                                                                    <a href="{{ $child->url }}"
                                                                                        class="dropdown__link">
                                                                                        {{ translate($child->title) }}
                                                                                    </a>
                                                                                </li>
                                                                            @endforeach
                                                                        </ul>
                                                                    </div>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </ul>
                                            </div>
                                            <div>
                                                <li class="nav__list toggle-button" id="moreButton">
                                                    <button class="toggle-btn"><i
                                                            class="fas fa-chevron-right"></i></button>
                                                </li>
                                                <li class="nav__list toggle-button" id="lessButton"
                                                    style="display: none;">
                                                    <button class="toggle-btn"><i
                                                            class="fas fa-chevron-up"></i></button>
                                                </li>
                                            </div>
                                        </div>

                                        <script>
                                            document.addEventListener("DOMContentLoaded", function() {
                                                const maxVisibleMenus = 8;
                                                const menuItems = document.querySelectorAll(".menu-item");
                                                const moreButton = document.getElementById("moreButton");
                                                const lessButton = document.getElementById("lessButton");

                                                // function getMaxVisibleMenus() {
                                                //     const screenWidth = window.innerWidth;
                                                //     if (screenWidth > 1450) return 7;
                                                //     if (screenWidth > 1200) return 6;
                                                //     if (screenWidth > 992) return 5;
                                                //     if (screenWidth > 768) return 4;
                                                //     return 4;
                                                // }

                                                function showMoreItems() {
                                                    // const maxVisibleMenus = getMaxVisibleMenus();
                                                    menuItems.forEach((item, index) => {
                                                        if (index >= maxVisibleMenus) {
                                                            item.style.display = "block";
                                                        }
                                                    });
                                                    moreButton.style.display = "none";
                                                    lessButton.style.display = "block";
                                                }

                                                function showLessItems() {
                                                    menuItems.forEach((item, index) => {
                                                        if (index >= maxVisibleMenus) {
                                                            item.style.display = "none";
                                                        }
                                                    });
                                                    moreButton.style.display = "block";
                                                    lessButton.style.display = "none";
                                                }

                                                if (menuItems.length > maxVisibleMenus) {
                                                    moreButton.style.display = "block";
                                                    moreButton.addEventListener("click", showMoreItems);
                                                    lessButton.addEventListener("click", showLessItems);

                                                    menuItems.forEach((item, index) => {
                                                        if (index >= maxVisibleMenus) {
                                                            item.style.display = "none";
                                                        }
                                                    });
                                                } else {
                                                    moreButton.style.display = "none";
                                                }
                                            });
                                        </script>

                                        <style>
                                            .nav__menu {
                                                display: flex;
                                                flex-wrap: wrap;
                                                align-items: center;
                                                list-style: none;
                                                padding: 0;
                                                margin: 0;
                                            }

                                            .nav__list {
                                                padding: 0px 10px;
                                                white-space: nowrap;
                                                display: block;
                                            }

                                            .nav__link {
                                                text-decoration: none;
                                                color: black;
                                                display: block;
                                                padding: 8px 12px;
                                            }

                                            .dropdown__menu {
                                                display: none;
                                                position: absolute;
                                                background: #ffffff;
                                                /* border: 1px solid #ccc; */
                                                min-width: 150px;
                                                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                                                z-index: 1000;
                                            }

                                            .nav__list:hover .dropdown__menu {
                                                display: block;
                                            }

                                            .dropdown__list {
                                                /* padding: 8px 15px; */
                                            }

                                            .dropdown__link {
                                                border-radius: 5px;
                                                padding: 8px 15px;
                                                padding-right: 60px;
                                                text-decoration: none;
                                                color: gray;
                                                background: #ffffff;
                                                display: block;
                                                text-align: left;
                                            }

                                            .dropdown__link:hover {
                                                background: green;
                                                color: white;
                                            }

                                            .toggle-button {
                                                display: none;
                                            }

                                            .toggle-btn {
                                                background: transparent;
                                                border: none;
                                                padding: 2px 5px;
                                                cursor: pointer;
                                                font-size: 14px;
                                            }

                                            .toggle-btn {
                                                color: white;
                                                font-size: 14px;
                                            }

                                            #lessButton {
                                                display: none;
                                            }
                                        </style>
                                        {{-- </ul> --}}

                                        <form class="search-bar" role="search"
                                            action="{{ route('frontend.search.get.results') }}" method="post">
                                            @csrf
                                            <input aria-label="Search" type="text" required
                                                placeholder="{{ translate('Search') }}" name="search"
                                                @if (app()->getLocale() == 'np') class="nepali-input" @endif>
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

            <div id="all-blocks" role="navigation" aria-label="Sidebar Navigation">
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

                            <div class="sidebar__nav-menu" role="menu">
                                <ul>
                                    @foreach ($menus->where('status', true)->sortBy('rank') as $menu)
                                        <li class="{{ $menu->children->where('status', true)->isNotEmpty() ? 'sidebarHas__dropdown' : '' }}"
                                            role="presentation">
                                            <a href="{{ $menu->children->count() ? '#' : $menu->url }}"
                                                class="nav__link">
                                                {{ translate($menu->title) }}
                                                @if ($menu->children->where('status', true)->isNotEmpty())
                                                    <svg aria-hidden="true" focusable="false" data-prefix="fas"
                                                        data-icon="chevron-right" xmlns="http://www.w3.org/2000/svg"
                                                        viewBox="0 0 320 512" class="svg-inline--fa fa-chevron-right">
                                                        <path fill="currentColor"
                                                            d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z">
                                                        </path>
                                                    </svg>
                                                @endif
                                            </a>
                                            @if ($menu->children->where('status', true)->isNotEmpty())
                                                <div class="sidebar__dropdownMenu sidebarDropdown__menu" role="menu"
                                                    aria-hidden="true">
                                                    <ul>
                                                        @foreach ($menu->children as $child)
                                                            <li>
                                                                <a href="{{ $child->url }}" class="nav__link">
                                                                    {{ translate($child->title) }}
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <script>
                window.addEventListener("scroll", function() {
                    var header = document.querySelector(".header-7");
                    if (window.scrollY > 350) {
                        header.classList.add("fixed-menu");
                    } else {
                        header.classList.remove("fixed-menu");
                    }
                });
            </script>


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
