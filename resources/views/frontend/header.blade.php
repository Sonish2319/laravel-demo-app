        <!-- ======== HEADER STARTS ======== -->
        <header>
            <!-- Top Navigation -->
            <div class="top">
                <div class="container">
                    <div class="top-nav">
                        <div class="top_content">
                            <!-- <div class="button-container"> -->

                            <button class="top-btn top-btn-btn btn-increase" onclick="changeFontSize('increase')"
                                tabindex="{{ $tabIndex++ }}" aria-label="Increase font size">
                                @if (app()->getLocale() === 'np')
                                    अ+
                                @else
                                    A+
                                @endif
                            </button>
                            <button class="top-btn top-btn-btn btn-default" onclick="changeFontSize('default')"
                                tabindex="{{ $tabIndex++ }}" aria-label="Increase font size">
                                @if (app()->getLocale() === 'np')
                                    अ
                                @else
                                    A
                                @endif
                            </button>
                            <button class="top-btn top-btn-btn btn-decrease"
                                onclick="changeFontSize('decrease')"tabindex="{{ $tabIndex++ }}"
                                aria-label="Increase font size">
                                @if (app()->getLocale() === 'np')
                                    अ-
                                @else
                                    A-
                                @endif
                            </button>
                            <!-- </div> -->
                            <button class="top-btn top-btn-btn" tabindex="{{ $tabIndex++ }}"
                                aria-label="Open site map">
                                <div>
                                    <i class="fas fa-sitemap" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <a href="{{ url('sitemap') }}" style="color: black; text-decoration: none;">
                                        <p>{{ translate('Site map') }}</p>
                                    </a>
                                </div>
                            </button>
                            <button class="top-btn top-btn-btn" tabindex="{{ $tabIndex++ }}"
                                aria-label="Enable Screen Reader">
                                <div>
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <a href="https://www.nvaccess.org/" target="/blank"
                                        style="color: black; text-decoration: none;">
                                        <p>{{ translate('Screen Reader') }}</p>
                                    </a>
                                </div>
                            </button>
                            <form id="lowBandwidthForm" method="POST" action="{{ route('low-bandwidth.toggle') }}"
                                style="display: none;">
                                @csrf
                            </form>

                            <button class="top-btn low-bandwidth"
                                onclick="document.getElementById('lowBandwidthForm').submit();"
                                tabindex="{{ $tabIndex++ }}" aria-label="Activate Low Bandwidth Mode"9>
                                @if (session('low_bandwidth'))
                                    <div>
                                        <i class="fas fa-check" aria-hidden="true"></i>
                                    </div>
                                    <p>
                                        {{ translate('Low Bandwidth') }}
                                    </p>
                                @else
                                    <div>
                                        <i class="fas fa-signal" aria-hidden="true"></i>
                                    </div>
                                    <div>
                                        <p>
                                            {{ translate('Low Bandwidth') }}
                                        </p>
                                    </div>
                                @endif
                            </button>


                            <button class="top-btn top-btn-btn invert-button" onclick="toggleInvert()"
                                tabindex="{{ $tabIndex++ }}" aria-label="Toggle Color Inversion">
                                <div>
                                    <i class="fas fa-brush" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <p>{{ translate('Color Invert') }}</p>
                                </div>
                            </button>

                            <select class="lang language-toggle" id="userSelect" onchange="redirectToLink()"
                                tabindex="{{ $tabIndex++ }}" aria-label="Select Language">
                                <option value="{{ route('set-language', ['lang' => 'en']) }}"
                                    {{ app()->getLocale() === 'eng' ? 'selected' : '' }}>
                                    Eng
                                </option>
                                <option value="{{ route('set-language', ['lang' => 'np']) }} "
                                    {{ app()->getLocale() === 'np' ? 'selected' : '' }}>
                                    नेप
                                </option>
                            </select>


                            @if (app()->getLocale() === 'np')
                                <div class ="clockNp" style="font-weight: bold; color: #027f30;">
                                    <span class="times" aria-live="polite" role="status"
                                        aria-label="Current time">{{ $time }}</span>,
                                    <span id="time" class="times" aria-live="polite" role="status"
                                        aria-label="Current time"></span>
                                </div>
                            @else
                                <span class="clock" id="clock" aria-live="polite" role="status"
                                    aria-label="Current time"></span>
                            @endif




                        </div>

                        {{-- <div class="top-social-links">
                            <a href="https://facebook.com" target="_blank" aria-label="Facebook">
                                <i class="fab fa-facebook"></i>
                            </a>

                            <a href="https://youtube.com" target="_blank" aria-label="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div> --}}

                        <div class="top-social-links">
                            @foreach ($social_link as $link)
                                @php
                                    $url = preg_match('/^http(s)?:\/\//', $link->url)
                                        ? $link->url
                                        : 'https://' . $link->url;
                                @endphp
                                @if (strpos($url, 'facebook.com') !== false)
                                    <a href="{{ $url }}" target="_blank" aria-label="Facebook">
                                        <i class="fab fa-facebook"></i>
                                    </a>
                                @elseif (strpos($url, 'youtube.com') !== false)
                                    <a href="{{ $url }}" target="_blank" aria-label="YouTube">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                @elseif (strpos($url, 'twitter.com') !== false)
                                    <a href="{{ $url }}" target="_blank" aria-label="Twitter">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                @endif
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>


            <!-- Larger Screen -->
            <section class="container head">
                <div class="top-right">
                    <a href="/" aria-label="Go to the homepage">
                        <div class="logo">
                            {{-- <img src="{{ asset('img/Emblem_of_Nepal 1.png') }}" alt="" /> --}}
                            <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/Emblem_of_Nepal 1.png') }}"
                                alt="Emblem of Nepal">
                        </div>
                    </a>
                    <div class="logo-text">
                        <ul>
                            <li class="first" aria-label="Government of Nepal">{{ translate('Government of Nepal') }}
                            </li>
                            <li class="second" aria-label="Nepal Agricultural Research Council">
                                {{ translate('Nepal Agricultural Research Council') }}</li>
                            <li class="third" aria-label={{ getConfig('organization-name') }}>
                                {{ getConfig('organization-name') }}</li>
                            <li class="last" aria-label={{ getConfig('location') }}>
                                {{ getConfig('location') }}</li>
                        </ul>

                    </div>
                </div>
                <div class="top-slogan">
                    <ul>
                        <li>{{ getConfig('slogan') }}</li>
                    </ul>
                </div>
                <div class="top-left">
                    <div class="narc-logo" aria-hidden="true">
                        <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/original-narc.png') }}"
                            alt="Narc logo">
                    </div>
                    <div class="nepal-flag" aria-hidden="true">
                        <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/nepal-flag.gif') }}"
                            alt="Nepal flag">
                    </div>
                </div>
            </section>

            <!-- Smaller Screen -->
            {{-- <section class="smaller-screen">
                <div class="smaller-top">
                    <div class="top-right">
                        <a href="/">
                            <div class="logo">
                                <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/Emblem_of_Nepal 1.png') }}"
                                    alt="Emblem of Nepal" />
                            </div>
                        </a>
                        <div class="logo-text">
                            <ul>
                                <li class="first">{{ translate('Government of Nepal') }}</li>
                                <li class="second">{{ translate('Nepal Agricultural Research Council') }}</li>
                                <li class="third">{{ translate(getConfig('organization-name')) }}</li>
                                <li class="last">{{ translate(getConfig('location')) }}</li>
                            </ul>
                        </div>
                    </div>

                    <div class="top-left">
                        <div class="narc-logo">
                            <img src="{{ asset('img/original-narc.png') }}" alt="">
                        </div>
                        <div class="nepal-flag">
                            <img src="{{ asset('img/nepal-flag.gif') }}" alt="">
                        </div>
                    </div>
                </div>

                <div class="smaller-slogan">
                    <ul>
                        <li>{{ translate(getConfig('slogan')) }}</li>
                    </ul>
                </div>
            </section> --}}

            <section class="smaller-screen">
                <div class="top-top">
                    <div class="container">
                        {{-- <div class="top-top-nav">
                            <div class="top_top_content">
                                <div class="top_top_content_bandwidth">
                                    <button class="top-btn"
                                        onclick="document.getElementById('lowBandwidthForm').submit();"
                                        tabindex="{{ $tabIndex++ }}" aria-label="Activate Low Bandwidth Mode"9>
                                        @if (session('low_bandwidth'))
                                            <div>
                                                <i class="fas fa-check" aria-hidden="true"></i>
                                            </div>
                                            <p>
                                                {{ translate('Low Bandwidth') }}
                                            </p>
                                        @else
                                            <div>
                                                <i class="fas fa-signal" aria-hidden="true"></i>
                                            </div>
                                            <div>
                                                <p>
                                                    {{ translate('Low Bandwidth') }}
                                                </p>
                                            </div>
                                        @endif
                                    </button>
                                </div>
                                <div>
                                    <select class="lang" id="userSelect" onchange="redirectToLink()"
                                        tabindex="{{ $tabIndex++ }}" aria-label="Select Language">
                                        <option value="{{ route('set-language', ['lang' => 'en']) }}"
                                            {{ app()->getLocale() === 'eng' ? 'selected' : '' }}>
                                            English (eng)
                                        </option>
                                        <option value="{{ route('set-language', ['lang' => 'np']) }} "
                                            {{ app()->getLocale() === 'np' ? 'selected' : '' }}>
                                            नेपाली (ने)
                                        </option>
                                    </select>
                                </div>

                                <span id="clock" aria-live="polite" role="status"
                                    aria-label="Current time"></span>
                                <!-- <h1><span id="nepaliDate"></span></h1> -->
                            </div>
                        </div> --}}
                    </div>
                </div>

                <div class="smaller-top">
                    <div class="top-right">
                        <a href="./index.html">
                            <div class="logo">
                                <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/Emblem_of_Nepal 1.png') }}"
                                    alt="Emblem of Nepal" />
                            </div>
                        </a>
                        <div class="logo-text">
                            <ul>
                                <li class="first">{{ translate('Government of Nepal') }}</li>
                                <li class="second">{{ translate('Nepal Agricultural Research Council') }}</li>
                                <li class="third">{{ translate(getConfig('organization-name')) }}</li>
                                <li class="last">{{ translate(getConfig('location')) }}</li>
                            </ul>
                        </div>
                    </div>

                    <div class="top-left">
                        <div class="narc-logo">
                            <img src="{{ asset('img/original-narc.png') }}" alt="">
                        </div>
                        <div class="nepal-flag">
                            <img src="{{ asset('img/nepal-flag.gif') }}" alt="">
                        </div>
                    </div>
                </div>

                <div class="smaller-slogan">
                    <ul>
                        <li>{{ translate(getConfig('slogan')) }}</li>
                    </ul>
                </div>
            </section>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

            <script>
                $(document).ready(function() {
                    $('#lowBandwidthButton').on('click', function() {
                        $.ajax({
                            url: '{{ route('low-bandwidth.toggle') }}', // Toggle route
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.low_bandwidth) {
                                    $('#lowBandwidthButton').html(
                                        '<i class="fas fa-check"></i> Low Bandwidth Mode Active');
                                } else {
                                    $('#lowBandwidthButton').html(
                                        '<i class="fas fa-signal"></i> Low Bandwidth Mode Off');
                                }
                            },
                            error: function() {
                                alert('Something went wrong!');
                            }
                        });
                    });
                });
            </script>
        </header>
        <!-- ======== HEADER ENDS ======== -->
