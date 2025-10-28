            <!-- ABOUT SECTION -->
            <div class="container">
                <section class="about" aria-labelledby="about-section-title">
                    <div class="left-section">
                        <div class="heading">
                            <div class="title" id="about-section-title">{{ translate('ABOUT US') }}</div>
                            <div class="sub-title">{{ translate($about->title ?? '') }}
                            </div>
                        </div>
                        <div class="paragraph">
                            <p id="dynamic-content about-section-desc">
                                @if (app()->getLocale() === 'en')
                                    {!! \Illuminate\Support\Str::words($about->description_eng ?? '', 85, '...') !!}
                                @else
                                    {!! \Illuminate\Support\Str::words($about->description_np ?? '', 85, '...') !!}
                                @endif
                            </p>

                        </div>
                        <div class="link">
                            <li><a href="{{ url('/about/introduction') }}"
                                    aria-label="Learn more about NAERC and its initiatives">{{ translate('See more') . ' ' . '>>' }}
                                </a></li>
                        </div>
                    </div>

                    <div class="right-section">
                        <div class="about_image">
                            {{-- <img src="{{ asset('img/earth-in-hand-507x573.png') }}" alt=""> --}}
                            <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/earth-in-hand-507x573.png') }}"
                                alt="Earth in Hand">

                        </div>
                    </div>
                </section>
            </div>
