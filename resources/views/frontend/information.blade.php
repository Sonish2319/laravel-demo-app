<section class="news-bulletins" aria-labelledby="news-bulletins-title">

    <div class="container">
        <div class="buttetins_content">
            <!-- INFORMATION -->
            <div class="b_information">
                {{-- <h2 id="news-bulletins-title" class="title">{{ translate('Information') }}</h2> --}}
                <div class="information-content">
                    <ul class="nav nav-tabs" id="myTab" role="tablist" aria-label="Information Categories">
                        {{-- @dd($documentTypes) --}}
                        @foreach ($documentTypes->take(3) as $index => $type)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link news {{ $index == 0 ? 'active' : '' }}"
                                    id="tab-{{ $index }}" data-bs-toggle="tab"
                                    data-bs-target="#tab-pane-{{ $index }}" type="button" role="tab"
                                    aria-controls="tab-pane-{{ $index }}"
                                    aria-selected="{{ $index == 0 ? 'true' : 'false' }}">
                                    {{ translate($type->title) }}
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content" id="myTabContent">
                        <!-- FIRST TAB -->
                        @foreach ($documentTypes as $index => $type)
                            <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}"
                                id="tab-pane-{{ $index }}" role="tabpanel"
                                aria-labelledby="tab-{{ $index }}" tabindex="0">
                                <div class="items">
                                    @php
                                        $filteredDocuments = $documents->where('document_type_id', $type->id)->take(5);
                                    @endphp
                                    @if ($filteredDocuments->isEmpty())
                                        <p>{{ translate('No documents available for this type.') }}</p>
                                    @else
                                        @foreach ($filteredDocuments as $document)
                                            <div class="item">
                                                <div class="icon-info">
                                                    <div>
                                                        <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                                    </div>
                                                    <div class="item-info">
                                                        <a
                                                            href="{{ url('publication/' . $type->slug . '/' . $document->id) }}">
                                                            {{ Str::limit(translate($document->title ?? ''), 30, '...') }}
                                                        </a>
                                                        <p>{{ translate('Published Date') }}:
                                                            {{ $document->created_at ? $document->created_at->format('Y-m-d') : translate('N/A') }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="file-size">
                                                    <p class="size">Size: @if (\Illuminate\Support\Facades\File::exists($document->files()->value('path')))
                                                            {{ fileSizeCalculator(filesize(public_path($document->files()->value('path')))) }}
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                        <div class="view-more" role="button" tabindex="0"
                                            aria-label="View more reports">
                                            <a href="{{ url('publication/' . $type->slug) }}">
                                                {{ translate('View more') }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- AGROMET BULLETIN -->
            <div class="agro-Bulletin">
                <h2 class="title" id="agro-bulletin-title">{{ translate('Agro-Bulletin') }}</h2>

                <div class="items">
                    @foreach ($bulletin as $index => $data)
                        {{-- @dump($data) --}}
                        <div class="item">
                            <div class="icon-info">
                                <div class="item-info">
                                    <p>{{ $index + 1 }}.</p>
                                </div>
                                <div>
                                    <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                </div>
                                <div class="item-info">
                                    <a href="{{ url('bulletin/' . $data->id) }}">
                                        {{ isset($data->title['np']) ? Str::limit(translate($data->title ?? ''), 30, '...') : Str::limit($data->title['eng'] ?? '', 30, '...') }}
                                        @if ($data->is_special == true)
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
                                    <!-- <p>Published Date:
                                        {{ $data->published_date ? $data->published_date : translate('N/A') }}
                                    </p> -->
                                </div>
                            </div>
                            <div class="item-info">
                                <p>Published Date:
                                    {{ $data->published_date ? $data->published_date : translate('N/A') }}
                                </p>
                            </div>
                            <div class="file-size">
                                <p class="size">
                                    Size:
                                    @if (
                                        $data &&
                                            $data->files()->exists() &&
                                            \Illuminate\Support\Facades\File::exists(public_path($data->files()->value('path'))))
                                        {{ fileSizeCalculator(filesize(public_path($data->files()->value('path')))) }}
                                    @else
                                        {{ translate(' Not available') }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endforeach


                    <div class="view-more" role="button" tabindex="0" aria-label="View more Agro-Bulletins">
                        <a href="{{ url('bulletin') }}"> {{ translate('View more') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
