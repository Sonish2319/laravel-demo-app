<div class="container">
    <div class="news-ticker">
        <div class="highlight-title">{{ translate('Highlights') }}</div>
        <div class="ticker-container">
            <div class="news-content" id="scrolling-text">
                @foreach ($highlights as $highlight)
                    @php
                        $decodedPublishedDate = json_decode($highlight->published_date);
                        $engDate = $decodedPublishedDate->eng ?? null;
                        $isNew = false;

                        if ($engDate) {
                            $publishedDate = Carbon\Carbon::parse($engDate);
                            $isNew = $publishedDate->diffInDays(Carbon\Carbon::today()) <= 7;
                        }
                    @endphp

                    @if ($isNew)
                        <span class="new-badge">{{ translate('NEW') }}</span>
                    @endif
                    {{-- <a href="{{ url('publication/' . $highlight->documentType->slug . '/' . $highlight->id) }}">
                        {{ isset($highlight->title['np']) && !empty($highlight->title['np']) ? translate($highlight->title) : $highlight->title['eng'] }}
                    </a> --}}
                    <a
                        href="{{ isset($highlight->documentType) ? url('publication/' . $highlight->documentType->slug . '/' . $highlight->id) : '#' }}">
                        {{ isset($highlight->title['np']) && !empty($highlight->title['np']) ? translate($highlight->title) : $highlight->title['eng'] }}
                    </a>

                    @if (!$loop->last)
                        <span class="seperator" aria-hidden="true">|</span>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        const scrollingText = document.getElementById("scrolling-text");
        let scrollAmount = 0;

        function scrollTicker() {
            scrollAmount -= 1.15;
            if (scrollAmount <= -scrollingText.scrollWidth) {
                scrollAmount = scrollingText.parentElement.clientWidth;
            }
            scrollingText.style.transform = `translateX(${scrollAmount}px)`;
        }

        let tickerInterval = setInterval(scrollTicker, 20);

        scrollingText.addEventListener("mouseenter", () => {
            clearInterval(tickerInterval);
        });

        scrollingText.addEventListener("mouseleave", () => {
            tickerInterval = setInterval(scrollTicker, 20);
        });
    });
</script>
