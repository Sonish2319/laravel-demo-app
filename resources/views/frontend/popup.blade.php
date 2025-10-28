    <!-- POP-UP STARTS-->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <div class="popup-head">
                <span class="close-btn">&times;</span>
                <div class="popup-title">Notices</div>
            </div>

            <div class="popup-image">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        {{-- @foreach ($pop_up as $popUpPhoto)
                            <div class="swiper-slide">
                                <img src="{{ asset($popUpPhoto->path) }}" alt="Slide 1">
                            </div>
                        @endforeach --}}
                        @foreach ($pop_up as $popUpFile)
                            <div class="swiper-slide">
                                @if (strtolower(pathinfo($popUpFile->path, PATHINFO_EXTENSION)) === 'pdf')
                                    <!-- Embed PDF Viewer -->
                                    <embed
                                        src="{{ asset($popUpFile->path) }}#view=FitH&toolbar=0&navpanes=0&scrollbar=0"
                                        type="application/pdf" width="100%" height="800px">
                                    {{-- <a href="{{ asset($popUpFile->path) }}" target="_blank">View PDF</a> --}}
                                @else
                                    <!-- Display Image -->
                                    <img src="{{ asset($popUpFile->path) }}" alt="Slide">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
    <!-- POP-UP STOP-->
