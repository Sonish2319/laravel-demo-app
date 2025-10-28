@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <section class="about-page">
            <div class="banner-section">
                <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                    alt="Image">
                <p class="banner-text">{{ translate($menu->title) }}</p>
            </div>
            <div class="container">
                <div>
                    <ul class="breadcrumb">
                        <li class="first-text">
                            <a href="#">{{ translate($menu->title) }}</a>
                        </li>

                    </ul>
                </div>

                <!-- Contact Content -->
                <div class="contact-section">
                    <div class="contact-left">
                        <h2>{{ translate('Contact us') }}</h2>
                        <p>
                            <i class="fas fa-home"></i>
                            {{ getConfig('organization-name') }}
                        </p>
                        <p>
                            <i class="fas fa-location"></i>
                            {{ getConfig('location') }}
                        </p>
                        <p>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:env.narc@gov.np" style="color:#646464">{{ getConfig('email') }}</a>
                        </p>
                        <p>
                            <i class="fas fa-phone-alt  "></i>
                            {{ getConfig('contact-number') }}
                        </p>
                        {{-- <p>
                            <i class="fab fa-facebook"></i>
                            <a href="http://www.facebook.com/login" target="_blank">Facebook</a>
                        </p>
                        <p>
                            <i class="fab fa-youtube"></i>
                            <a href="http://www.youtube.com" target="_blank">Youtube</a>
                        </p> --}}
                        <p>
                            <i class="fas fa-map"></i>
                            {{ getConfig('google-location') }}
                        </p>
                        <br>
                        <h3>{{ translate('Follow us') }}</h3>
                        <div class="social-icons">
                            @foreach ($social_link as $link)
                                @php
                                    $url = preg_match('/^http(s)?:\/\//', $link->url)
                                        ? $link->url
                                        : 'https://' . $link->url;
                                @endphp
                                @if (strpos($link->url, 'facebook.com') !== false)
                                    <a href="{{ $link->url }}" target="_blank" aria-label="Facebook" class="facebook">
                                        <i class="fab fa-facebook"></i>
                                    </a>
                                @elseif (strpos($link->url, 'youtube.com') !== false)
                                    <a href="{{ $link->url }}" target="_blank" aria-label="YouTube" class="youtube">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                @elseif (strpos($link->url, 'twitter.com') !== false)
                                    <a href="{{ $link->url }}" target="_blank" aria-label="Twitter" class="twitter">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    <div class="contact-center">
                        {{-- @dd($data) --}}
                        @if ($data)
                            <div class="profile">
                                <div class="profile-image">
                                    @if ($data && $data->files()->exists())
                                        <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset($data->files()->value('path')) }}"
                                            alt="{{ $data->files()->value('title') }}">
                                    @else
                                        <img src="" alt="Image">
                                    @endif
                                </div>
                                <h3>{{ translate('Nodal Officer') }}</h3>
                                <p>{{ translate($data->name) ?? '-' }}</p>
                                <p>{{ translate($data->designation->title) ?? '-' }}</p>
                                <p>
                                    <i class="fas fa-phone"></i>
                                    {{ translate('Phone') }}: {{ getconfig('contact-number') }}
                                </p>
                                <p>
                                    <i class="fas fa-envelope"></i>
                                    <a href="mailto:{{ $data->email }}" style="color:#646464"> {{ $data->email }}</a>
                                </p>
                            </div>
                        @else
                            <p>{{ translate('No Nodal officer found.') }}</p>
                        @endif
                    </div>

                    <div class="contact-right">
                        <form action="{{ route('frontend.feedback.form') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col">
                                    <input name="first_name" type="text" class="form-control"
                                        placeholder="{{ translate('First name') }}" aria-label="First name" required>
                                </div>
                                <div class="col">
                                    <input name="last_name" type="text" class="form-control"
                                        placeholder="{{ translate('Last name') }}" aria-label="Last name" required>
                                </div>
                            </div>

                            <div class="col">
                                <input name="email" type="email" class="form-control"
                                    placeholder="{{ translate('Email') }}" aria-label="email" required>
                            </div>

                            <div class="col">
                                <input name="subject" type="text" class="form-control"
                                    placeholder="{{ translate('Subject') }}" aria-label="Subject" required>
                            </div>

                            <div class="col">
                                <textarea name="message" id="message" class="form-control"
                                    placeholder="{{ translate('Type your message here') }}" aria-label="Message"
                                    rows="4"></textarea required>
                                                                                    </div>
                                                                                    <div class="form-group captcha">
                                                                                        <div>
                                                                                            {{-- <div name="recaptcha" data-sitekey="6LfQNfIqAAAAAEauT6dImhoz2eplFS3N2khm-eU4ss"
                                                                                            class="g-recaptcha">
                                                                                        </div> --}}
                                                                                            <div class="g-recaptcha" data-sitekey="6LfQNfIqAAAAAEauT6dImhoz2eplFS3N2khm-eU4"></div>
                                                                                            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                                                                                        </div>

                                                                        
                                                                                    </div>

                                                                                    <div class="contact-button">
                                                                                        <button type="submit" class="btn w-100 submit-btn">
                                                                                            {{ translate('Send') }}
                                                                                        </button>
                                                                                    </div>
                                                                                </form>
                                                                            </div>
                                                                        </div>

                                                                        <div class="map">
                                                                            <iframe title= "map" src="{{ session('low_bandwidth') ? 'about:blank' : getconfig('iframe') }}"
                                                                                width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy">
                                                                            </iframe>
                                                                        </div>

                                                                    </div>
                                                                </section>
                                                            </main>
                                                            <!-- ======== CONTENT ENDS ======== -->
@endsection
