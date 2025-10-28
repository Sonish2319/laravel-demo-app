        <!-- FEEDBACK SECTION -->
        <section class="feedback" aria-labelledby="feedback-title"
            style="background-image: url('{{ asset('img/Feedback.png') }}');">
            <div class="container">
                <div class="feedback-content">
                    <div class="feedback_left">
                        <h4>{{ translate('Empowering the Future of Farming') }}</h4>
                        <p>{{ translate('Your feedback helps us improve and serve you better. Please take a moment to share your thoughts with us.') }}
                        </p>
                    </div>
                    <div class="feedback_right">
                        <!-- Trigger Button -->
                        <button class="btn feedback_button" data-bs-toggle="modal" data-bs-target="#gridModal">
                            {{ translate('Feedback') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="gridModal" tabindex="-1" aria-labelledby="gridModalLabel" aria-hidden="true"
                style="z-index: 10000;">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content feedback-modal-content" style="width: 100%; height: auto;">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="gridModalLabel">Get In Touch</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="map-info d-flex flex-wrap">
                                <!-- Map Section -->
                                <div class="modal-map flex-fill" style="min-width: auto; max-width: 600px;">
                                    <iframe src="{{ session('low_bandwidth') ? 'about:blank' : getconfig('iframe') }}"
                                        width="100%" height="300" allowfullscreen="" loading="lazy"
                                        style="border: 0;" referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                                <!-- Contact Info Section -->
                                <div class="modal-info flex-fill">
                                    <div class="contact-information text-start">
                                        <p>
                                            <i class="fas fa-home"></i>
                                            {{ getConfig('organization-name') }}
                                        </p>
                                        <p>
                                            <i class="fas fa-map-marker-alt"></i>
                                            {{ getConfig('location') }}
                                        </p>
                                        <p>
                                            <i class="fas fa-envelope"></i>
                                            <a href="mailto:env.narc@gov.np"
                                                style="color:#646464">{{ getConfig('email') }}</a>
                                        </p>
                                        <p>
                                            <i class="fas fa-phone"></i><a href="" style="color:#646464">
                                                {{ getConfig('contact-number') }}</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <!-- Feedback Form Section -->
                            {{-- <div class="feedback-form mt-4">
                                <form action="{{ route('frontend.feedback.form') }}" method="post">
                                    @csrf
                                    <div class="row mb-3">
                                        <div class="col">
                                            <input name="first_name" type="text" class="form-control"
                                                placeholder="{{ translate('First name') }}" aria-label="First name"
                                                required>
                                        </div>
                                        <div class="col">
                                            <input name="last_name" type="text" class="form-control"
                                                placeholder="{{ translate('Last name') }}" aria-label="Last name"
                                                required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <input name="email" type="email" class="form-control"
                                            placeholder="{{ translate('Email') }}" aria-label="email" required>
                                    </div>
                                    <div class="mb-3">
                                        <input name="subject" type="text" class="form-control"
                                            placeholder="{{ translate('Subject') }}" aria-label="Subject" required>
                                    </div>
                                    <div class="mb-3">
                                        <textarea name="message" id="message" class="form-control"
                                            placeholder="{{ translate('Type your message here') }}"
                                            aria-label="Message" rows="4"></textarea required>
                                    </div>
                                    <div class="form-group captcha mb-3">
                                        <div class="g-recaptcha" data-sitekey="6LfQNfIqAAAAAEauT6dImhoz2eplFS3N2khm-eU4"></div>
                                        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                                    </div>

                                    <div class="contact-button">
                                        <button type="submit" class="btn w-100">{{ translate('Send') }}</button>
                                    </div>
                                </form>
                            </div> --}}

                            <div class="feedback-form mt-4">
                                <form action="{{ route('frontend.feedback.form') }}" method="post">
                                    @csrf
                                    <div class="row mb-3">
                                        <div class="col">
                                            <input name="first_name" type="text" class="form-control"
                                                placeholder="{{ translate('First name') }}" aria-label="First name"
                                                required>
                                            @error('first_name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col">
                                            <input name="last_name" type="text" class="form-control"
                                                placeholder="{{ translate('Last name') }}" aria-label="Last name"
                                                required>
                                            @error('last_name')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <input name="email" type="email" class="form-control"
                                            placeholder="{{ translate('Email') }}" aria-label="email" required>
                                        @error('email')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <input name="subject" type="text" class="form-control"
                                            placeholder="{{ translate('Subject') }}" aria-label="Subject" required>
                                        @error('subject')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <textarea name="message" id="message" class="form-control" placeholder="{{ translate('Type your message here') }}"
                                            aria-label="Message" rows="4"></textarea>
                                        @error('message')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group captcha mb-3">
                                        <div class="g-recaptcha"
                                            data-sitekey="6LfQNfIqAAAAAEauT6dImhoz2eplFS3N2khm-eU4"></div>
                                        @error('g-recaptcha-response')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="contact-button">
                                        <button type="submit" class="btn w-100">{{ translate('Send') }}</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
