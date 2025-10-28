@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <section class="about-page">
            <!-- HEADER -->
            <div class="banner-section">
                <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                    alt="Image">
                <p class="banner-text">{{ Str::ucfirst(translate(str_replace('-', ' ', $data))) }}</p>
            </div>
            <!-- Breadcrumb -->
            <div class="container">
                <div>
                    <ul class="breadcrumb">
                        <li class="first-text">
                            <a href="#">{{ translate('Publication') }}</a>
                        </li>
                        <li class="second-text">
                            <a href="#">{{ Str::ucfirst(translate(str_replace('-', ' ', $data))) }}</a>
                        </li>
                    </ul>
                </div>

                <div class="main-title">{{ Str::ucfirst(translate(str_replace('-', ' ', $data))) }}</div>
                <div class="agro-bulletin">
                    <div class="bulletin_items">
                        {{-- @dd($bulletinData) --}}
                        @foreach ($bulletinData as $document)
                            <div class="item">

                                <div class="item-title">
                                    <i class="fas fa-file-pdf"></i>
                                    <a href="{{ url('bulletin/' . $document->documentType->slug . '/' . $document->id) }}"><span
                                            title="{{ translate($document->title ?? '') }}">
                                            {{ Str::limit(translate($document->title ?? ''), 40, '...') }}
                                        </span>
                                    </a>
                                </div>

                                <div class="item-info">
                                    <p>Published Date:
                                        {{ $document->created_at ? $document->created_at->format('Y-m-d') : translate('N/A') }}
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
                                    <a href="{{ url('bulletin/' . $document->documentType->slug . '/' . $document->id) }}">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- <a href="{{ url('/bulletin', $document->id) }}"><i class="fas fa-eye"></i></a> --}}
                                    {{-- <a href="{{ route('frontend.documents.download', $document->id) }}"><i
                                            class="fas fa-download"></i></a> --}}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            @if ($bulletinData->lastPage() > 1)
                <div class="pagination" aria-label="Pagination controls">
                    <button class="arrow-btn" id="prev" aria-label="Previous page"
                        onclick="window.location='{{ $bulletinData->previousPageUrl() }}'"
                        {{ $bulletinData->onFirstPage() ? 'disabled' : '' }}>
                        <i class="fa-solid fa-angle-left"></i>
                    </button>

                    @for ($page = 1; $page <= $bulletinData->lastPage(); $page++)
                        <button class="page-btn {{ $page == $bulletinData->currentPage() ? 'active' : '' }}"
                            onclick="window.location='{{ $bulletinData->url($page) }}'">
                            {{ $page }}
                        </button>
                    @endfor

                    <button class="arrow-btn" id="next" aria-label="Next page"
                        onclick="window.location='{{ $bulletinData->nextPageUrl() }}'"
                        {{ $bulletinData->hasMorePages() ? '' : 'disabled' }}>
                        <i class="fa-solid fa-angle-right"></i>
                    </button>
                </div>
            @endif
            </div>
        </section>
    </main>
    <!-- ======== CONTENT ENDS ======== -->
@endsection
