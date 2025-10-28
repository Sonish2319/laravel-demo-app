@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <div class="container">
            <div class="bulletin-pdf">
                <div class="bulletin-pdf-title">{{ translate($documentData->title) }}</div>
                <div class="bulletin-pdf-desc">
                </div>

            </div>
            <div class="detail-4">
                <div class="custom-container">
                    <div class="detail__page-inner">
                        <div class="detail__page-inner-image">
                            <div class="detail__page-inner-seperator">
                                <div class="_df_book" id="flipbookContainer"></div>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- ======== CONTENT ENDS ======== -->


    <!-- FLIPBOOK JS -->
    <script src="https://cdn.jsdelivr.net/npm/@dearhive/dearflip-jquery-flipbook@1.7.3/dflip/js/dflip.min.js"></script>

    <script>
        //best to start when the document is loaded
        jQuery(document).ready(function() {
            var options = {
                webgl: true,
                webglShadow: false,
                soundEnable: true,
                backgroundColor: 'gray',
                icons: {
                    'altnext': 'ti-angle-right',
                    'altprev': 'ti-angle-left',
                    'next': 'ti-angle-right',
                    'prev': 'ti-angle-left',
                    'end': 'ti-angle-double-right',
                    'start': 'ti-angle-double-left',
                    'share': 'ti-sharethis',
                    'help': 'ti-help-alt',
                    'more': 'ti-more-alt',
                    'download': 'ti-download',
                    'zoomin': 'ti-zoom-in',
                    'zoomout': 'ti-zoom-out',
                    'fullscreen': 'ti-fullscreen',
                    'fitscreen': 'ti-arrows-corner',
                    'thumbnail': 'ti-layout-grid2',
                    'outline': 'ti-menu-alt',
                    'close': 'ti-close',
                    'doublepage': 'ti-book',
                    'singlepage': 'ti-file',
                    'sound': 'ti-volume',
                    'facebook': 'ti-facebook',
                    'google': 'ti-google',
                    'twitter': 'ti-twitter-alt',
                    'mail': 'ti-email',
                    'play': 'ti-control-play',
                    'pause': 'ti-control-pause'
                },
            };
            // var pdf = 'https://giwmscdnone.gov.np/media/app/public/1/posts/1677582409_54.pdf';
            // var pdf = "{!! asset('bulletin.pdf') !!}";

            var pdf = "{!! asset($documentData->files()->value('path')) !!}";
            var flipBook = $("#flipbookContainer").flipBook(pdf, options);
        });
    </script>
@endsection
