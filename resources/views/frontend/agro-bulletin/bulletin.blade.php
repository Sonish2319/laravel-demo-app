@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <section class="about-page">
            <div class="banner-section">
                <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                    alt="Image">
                <p class="banner-text">{{ translate('Agromet-Bulletin') }}</p>
            </div>
            <div class="container">
                <div>
                    <ul class="breadcrumb">
                        <li class="first-text">
                            <a href="#">{{ translate('Agromet-Bulletin') }}</a>
                        </li>
                    </ul>
                </div>

                <div class="main-title">{{ translate('Agromet-Bulletin') }}</div>

                <!-- Agromet Bulletin -->
                <div class="agro-bulletin">
                    <div class="bulletin_items">
                        @foreach ($documents->sortByDesc('published_date')->values() as $index => $document)
                            <div class="item">

                                <div class="item-title">
                                    <div class="item-info">
                                        <p>{{ $index + 1 }}.</p>
                                    </div>
                                    <i class="fas fa-file-pdf"></i>
                                    <a href="{{ url('/bulletin', $document->id) }}"><span
                                            title="{{ translate($document->title ?? '') }}">
                                            {{ Str::limit(translate($document->title ?? ''), 40, '...') }}
                                        </span>
                                        @if ($document->is_special == true)
                                            <span
                                                style="
                                            color: red;
                                            font-weight: bold;
                                            font-size: 12px;
                                            margin-left: 5px;
                                            animation: blink 1s infinite;">
                                                {{ translate('Special') }}
                                            </span>

                                            <style>
                                                @keyframes blink {
                                                    0% {
                                                        opacity: 1;
                                                    }

                                                    50% {
                                                        opacity: 0;
                                                    }

                                                    100% {
                                                        opacity: 1;
                                                    }
                                                }
                                            </style>
                                        @endif
                                    </a>
                                </div>

                                <div class="item-info">
                                    <p>Published Date:
                                        {{ $document->published_date ? $document->published_date : translate('N/A') }}
                                    </p>
                                </div>
                                <div class="item-size">
                                    <p class="size">
                                        @if (\Illuminate\Support\Facades\File::exists($document->files()->value('path')))
                                            {{ fileSizeCalculator(filesize(public_path($document->files()->value('path')))) }}
                                        @endif
                                    </p>
                                </div>
                                <div class="view-download">
                                    <a href="{{ url('/bulletin', $document->id) }}"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('frontend.documents.download', $document->id) }}"><i
                                            class="fas fa-download"></i></a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- ======== CONTENT ENDS ======== -->

    @if ($totalDocuments > 0 && $limit > 0)
        @php
            $totalPages = ceil($totalDocuments / $limit);
        @endphp

        @if ($totalPages > 1)
            <div class="pagination" aria-label="Pagination controls">
                <button class="arrow-btn" id="prev" aria-label="Previous page"
                    onclick="navigatePage({{ $currentPage - 1 }})" {{ $currentPage <= 1 ? 'disabled' : '' }}>
                    <i class="fa-solid fa-angle-left"></i>
                </button>

                @for ($i = 1; $i <= $totalPages; $i++)
                    <button class="page-btn {{ $i == $currentPage ? 'active' : '' }}"
                        onclick="navigatePage({{ $i }})">
                        {{ $i }}
                    </button>
                @endfor

                <button class="arrow-btn" id="next" aria-label="Next page"
                    onclick="navigatePage({{ $currentPage + 1 }})" {{ $currentPage >= $totalPages ? 'disabled' : '' }}>
                    <i class="fa-solid fa-angle-right"></i>
                </button>
            </div>
        @endif
    @endif


    <script>
        function navigatePage(page) {
            let totalPages = {{ $totalPages }}; // Get total pages from Blade variable

            if (page < 1 || page > totalPages) return; // Prevent going out of range

            const url = new URL(window.location.href);
            url.searchParams.set('page', page); // Update page number in URL
            window.location.href = url.toString(); // Reload with updated URL
        }
    </script>

@endsection
