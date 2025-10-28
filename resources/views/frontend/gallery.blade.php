<!-- GALLERY SECTION -->
<section class="gallery" aria-labelledby="gallery-title" style="background-image: url('{{ asset('img/bg-2.jpg') }}');">
    <div class="container">
        <div class="gallery-title">{{ translate('Gallery') }}</div>
        <div class="autoplay" role="list" aria-label="Image gallery autoplay">

            @foreach ($gallery as $item)
                @if ($item->files()->count() != 0)
                    <a href="{{ url('/about/gallery') }}">
                        <div class="gallery-item" role="list item">
                            <div class="gallery-image">
                                {{-- <img src="{{ asset($item->files()->where('is_feature', true)->latest()->value('path')) }}"
                                    alt=""> --}}
                                <img src="{{ session('low_bandwidth')
                                    ? asset('images/placeholder-image.jpg')
                                    : asset($item->files()->where('is_feature', true)->latest()->value('path')) }}"
                                    alt="Gallery Image">

                            </div>
                            <div class="gallery-caption">
                                <p id="gallery-title">
                                    {{ Str::limit(implode(' ', array_slice(explode(' ', translate($item->title)), 0, 5)), 35) }}
                                </p>
                            </div>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</section>
<!-- ======== CONTENT ENDS ======== -->
