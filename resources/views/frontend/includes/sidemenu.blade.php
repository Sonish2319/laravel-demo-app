<div class="nav-menu-content">

    <div class="side-menu-nav">
        <div class="side-menu-title">{{ translate('Important Links') }}</div>
        <div class="side-menu-items">
            @foreach ($important_link as $item)
                <div class="item">
                    <div class="menu-title">
                        <a href="{{ $item->url }}" class="sub-btn active-menu">
                            {{ translate($item->title) }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="side-menu-nav">
        <div class="side-menu-title">{{ translate('Other Links') }}</div>
        <div class="side-menu-items">

            @foreach ($other_link as $item)
                <div class="item">
                    <div class="menu-title">
                        <a href="{{ $item->url }}" class="sub-btn active-menu"
                            aria-label="{{ translate($item->title) }}">
                            {{ translate($item->title) }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="side-menu-nav">
        <div class="side-menu-title">{{ translate('Follow us') }}</div>
        <div class="side-menu-items">
            <div class="top_socialicons">
                @foreach ($social_link as $link)
                    @php
                        $url = preg_match('/^http(s)?:\/\//', $link->url) ? $link->url : 'https://' . $link->url;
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
    <!-- </div> -->
    <!-- </div> -->
    <!-- </section> -->
</div>
