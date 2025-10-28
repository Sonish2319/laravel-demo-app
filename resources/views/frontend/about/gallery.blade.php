@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <div class="banner-section">
            <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                alt="Gallery Banner">
            <p class="banner-text">{{ translate($menu->title) }}</p>
        </div>
        <div class="container">
            <div>
                <ul class="breadcrumb">
                    <li class="first-text">
                        <a href="#">{{ translate('About') }}</a>
                    </li>
                    <li class="second-text">
                        <a href="#">{{ translate($menu->title) }}</a>
                    </li>
                </ul>
            </div>

            <div class="gallery">
                <div class="gallery_title">{{ translate($menu->title) }}</div>
                <div class="gallery_content">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active photo-gallery" data-bs-toggle="tab"
                                data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane"
                                aria-selected="true">{{ translate('Photo Gallery') }}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link audio-gallery" id="profile-tab" data-bs-toggle="tab"
                                data-bs-target="#profile-tab-pane" type="button" role="tab"
                                aria-controls="profile-tab-pane"
                                aria-selected="false">{{ translate('Audio Gallery') }}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link video-gallery" id="contact-tab" data-bs-toggle="tab"
                                data-bs-target="#contact-tab-pane" type="button" role="tab"
                                aria-controls="contact-tab-pane"
                                aria-selected="false">{{ translate('Video Gallery') }}</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">

                        <!-- Photo Gallery -->
                        <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab"
                            tabindex="0">
                            <div class="gallery_box">
                                @foreach ($data['photos'] as $photo)
                                    <div class="gallery_item">
                                        <a href="{{ url('/about/gallery', $photo->id) }}">
                                            <div class="gallery_img">
                                                <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset($photo->files()->where('is_feature', true)->latest()->value('path')) }}"
                                                    alt="Image">
                                            </div>
                                            <div class="gallery_caption">
                                                {{ Str::limit(implode(' ', array_slice(explode(' ', translate($photo->title)), 0, 5)), 30) }}
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Audio Tab -->
                        <div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab"
                            tabindex="0">
                            <div class="gallery_box">
                                @foreach ($data['audio'] as $audio)
                                    <div class="gallery_item">
                                        <div class="gallery_audio">
                                            <img src="{{ asset('music.jpg') }}" alt="{{ translate($audio->title) }}"
                                                class="audio_thumbnail">
                                            <button class="audio_play_button" onclick="toggleAudio(this)">&#9658;</button>
                                            <audio id="audioPlayer" src="{{ $audio->url }}"></audio>
                                        </div>
                                        <div class="gallery_caption">
                                            {{ Str::limit(implode(' ', array_slice(explode(' ', translate($audio->title)), 0, 5)), 30) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Video Gallery -->
                        <div class="tab-pane fade" id="contact-tab-pane" role="tabpanel" aria-labelledby="contact-tab"
                            tabindex="0">
                            <div class="gallery_box">
                                @foreach ($data['video'] as $video)
                                    <div class="gallery_item">
                                        <div class="gallery_video">
                                            <iframe title= "video" src="{{ $video->url }}?rel=0&autoplay=0&loop=1"
                                                title="Sustainable Farming Practices video" frameborder="0"
                                                allow="accelerometer; clipboard-write; picture-in-picture" allowfullscreen>
                                            </iframe>
                                        </div>
                                        <div class="gallery_caption">
                                            {{ Str::limit(implode(' ', array_slice(explode(' ', translate($video->title)), 0, 5)), 30) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>

        @if ($data['totalItems'] > 8)
            <div class="pagination" aria-label="Pagination controls">
                <button class="arrow-btn" id="prev" aria-label="Previous page" onclick="navigatePage('prev')">
                    <i class="fa-solid fa-angle-left"></i>
                </button>
                <div id="pages"></div>
                <button class="arrow-btn" id="next" aria-label="Next page" onclick="navigatePage('next')">
                    <i class="fa-solid fa-angle-right"></i>
                </button>
            </div>
        @endif
    </main>
    <!-- ======== CONTENT ENDS ======== -->


    <script>
        // AUDIO JS 
        function toggleAudio(button) {
            const audioPlayer = button.closest('.gallery_audio').querySelector('audio');

            if (audioPlayer.paused) {
                document.querySelectorAll('audio').forEach(audio => audio.pause());
                audioPlayer.play();
                button.innerHTML = '&#10073;&#10073;';
            } else {
                audioPlayer.pause();
                button.innerHTML = '&#9658;';
            }
        }
        // Handle pagination
        function navigatePage(direction) {
            let currentPage = parseInt(new URLSearchParams(window.location.search).get('page') || 1);
            const totalPages = {{ ceil($data['totalItems'] / $data['limit']) }}; // Total pages calculation from backend

            if (direction === 'prev') {
                currentPage = Math.max(1, currentPage - 1);
            } else if (direction === 'next') {
                currentPage = Math.min(totalPages, currentPage + 1);
            }

            const skip = (currentPage - 1) * 8; // Adjust skip for pagination
            window.location.href = `{{ url('about/gallery') }}?page=${currentPage}&skip=${skip}`;
        }

        function renderPagination(totalPages, currentPage) {
            const pagesContainer = document.getElementById('pages');
            pagesContainer.innerHTML = '';
            const fragment = document.createDocumentFragment();

            // Show previous page button and pages dynamically
            if (currentPage > 2) {
                fragment.appendChild(createPageButton(1));
                if (currentPage > 3) {
                    fragment.appendChild(createDots());
                }
            }

            for (let i = Math.max(1, currentPage - 1); i <= Math.min(totalPages, currentPage + 1); i++) {
                fragment.appendChild(createPageButton(i, i === currentPage));
            }

            if (currentPage < totalPages - 1) {
                if (currentPage < totalPages - 2) {
                    fragment.appendChild(createDots());
                }
                fragment.appendChild(createPageButton(totalPages));
            }

            pagesContainer.appendChild(fragment);
        }

        function createPageButton(page, isActive = false) {
            const button = document.createElement('button');
            button.className = 'page-btn';
            if (isActive) {
                button.classList.add('active');
            }
            button.textContent = page;
            button.dataset.page = page;
            button.addEventListener('click', () => {
                window.location.href = `{{ url('about/gallery') }}?page=${page}&skip=${(page - 1) * 8}`;
            });
            return button;
        }

        function createDots() {
            const span = document.createElement('span');
            span.className = 'dots';
            span.textContent = '...';
            return span;
        }

        // Initialize the page
        document.addEventListener('DOMContentLoaded', () => {
            const totalPages =
                {{ ceil($data['totalItems'] / $data['limit']) }}; // Total pages calculation from backend
            const currentPage = parseInt(new URLSearchParams(window.location.search).get('page') || 1);
            renderPagination(totalPages, currentPage);
        });
    </script>
@endsection
