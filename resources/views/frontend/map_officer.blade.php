    <!-- MAP & INFORMATION OFFICER -->
    <section class="officer">
        <div class="container">
            <div class="officer_content">
                <div class="content_left">
                    {{-- <iframe src="{{ getconfig('iframe') }}" width="100%" height="400" style="border:0;"
                        allowfullscreen="" loading="lazy"> --}}
                    <iframe title= "map"src="{{ session('low_bandwidth') ? 'about:blank' : getconfig('iframe') }}"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>

                    </iframe>
                </div>
                <div class="content_right">
                    <div class="frame">
                        <div class="frame_content">
                            <div class="info-image">
                                @if ($data && $data->files()->exists())
                                    {{-- <img src="{{ asset($data->files()->value('path')) }}"
                                        alt="{{ $data->files()->value('title') }}"> --}}
                                    <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset($data->files()->value('path')) }}"
                                        alt="{{ $data->files()->value('title') }}">
                                @else
                                    <img src="" alt="Image">
                                @endif
                            </div>
                            {{-- <h2 class="designation">{{ translate('Nodal Officer') }}</h2> --}}
                            <p class="name">{{ translate($data->name ?? null) ?? '-' }}</p>
                            <p class="position">{{ translate($data->designation->title ?? null) ?? '-' }}</p>
                            <p class="phone">
                                <i class="fas fa-phone"></i>
                                <a href="https://wa.me/{{ getconfig('contact-number') }}" target="_blank">
                                    {{ getconfig('contact-number') }}
                                </a>
                            </p>

                            @if (isset($data))
                                <a href="mailto:{{ $data->email }}">
                                    <p class="email"><i class="fas fa-envelope"></i>{{ $data->email }}</p>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
