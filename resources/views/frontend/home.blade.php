<!-- HOME SECTION -->
<div class="home" style="{{ session('low_bandwidth') ? 'height: 80vh;' : '' }}">
    <section class="splide" aria-label="NAERC Home page">
        <div class="splide__track" role="region" aria-roledescription="carousel">
            <ul class="splide__list">
                @if ($sliders->isNotEmpty())
                    @foreach ($sliders as $slide)
                        <li class="splide__slide" style="{{ session('low_bandwidth') ? 'height: 80vh;' : '' }}">
                            <div class="overlay">
                                <div class="content">
                                    <h2>{{ app()->getLocale() === 'np' ? $slide->sub_description_np ?? $slide->sub_description_en : $slide->sub_description_en }}
                                    </h2>
                                    <p>{{ app()->getLocale() === 'np' ? $slide->description_np ?? $slide->description_en : $slide->description_en }}
                                    </p>

                                    @if (
                                        !empty($slide->description_en) ||
                                            !empty($slide->description_np) ||
                                            !empty($slide->sub_description_en) ||
                                            !empty($slide->sub_description_np))
                                        <a href="{{ url('about/introduction') }}">
                                            <button>
                                                <p>{{ translate('Explore Now') }}</p>
                                            </button>
                                        </a>
                                    @endif

                                </div>
                            </div>
                            {{-- <img src="{{ !empty($slide->path) ? asset($slide->path) : asset('images/default-image.jpg') }}"PAGE
                                alt=""> --}}
                            <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : (!empty($slide->path) ? asset($slide->path) : asset('images/default-image.jpg')) }}"
                                alt="Slide Image">
                        </li>
                    @endforeach
                @else
                    <li class="splide__slide" style="{{ session('low_bandwidth') ? 'height: 80vh;' : '' }}">
                        <div class="overlay">
                            <div class="content">
                                <h2>{{ translate('Welcome to Our Site') }}</h2>
                                <p>{{ translate('Explore our content now!') }}</p>
                                <a href="{{ url('about/introduction') }}">
                                    <button>
                                        <p>{{ translate('Explore Now') }}</p>
                                    </button>
                                </a>
                            </div>
                        </div>
                        {{-- <img src="{{ asset('img/7.jpg') }}" alt="Default Image"> --}}
                        <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                            alt="Default Image">

                    </li>
                @endif
            </ul>
        </div>
    </section>
</div>
