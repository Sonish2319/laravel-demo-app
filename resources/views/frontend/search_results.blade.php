@extends('frontend.layouts.master')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/searchresults/searchresults.css') }}">
    <!-- ======== MENU ENDS ======== -->
    <div class="main-content">
        <div class="container">
            <div>
                <ul class="breadcrumb">
                    <li class="first-text" role="navigation" aria-label="Breadcrumb navigation">
                        <a href="#" aria-label="home page">{{ translate('Home') }}</a>
                    </li>
                    <li class="second-text">
                        <a href="#" aria-label="search page">{{ translate('Search') }}</a>
                    </li>
                </ul>
            </div>

            <div class="gloabl-search">
                <div class="search-count-filter">
                    <div class="search-count">
                        <a href="">{{ translate('Results') }}</a>
                    </div>
                    <div class="search-filter">
                        <p>{{ translate('Sort by') }}:</p>
                        <select id="sortSelect" onchange="submitFormBasedOnSelection()">
                            <option value="relevance" {{ $sortFrom == 'relevance' ? 'selected' : '' }}>
                                {{ translate('Relevance') }}</option>
                            <option value="date" {{ $sortFrom == 'date' ? 'selected' : '' }}>{{ translate('Date') }}
                            </option>
                        </select>
                        <!-- The form (hidden) -->
                        <form id="sortForm" action="{{ route('frontend.search.get.results') }}" method="post">
                            <!-- Hidden input field to dynamically set the sort value -->
                            @csrf
                            <input type="hidden" id="hiddenSort" name="sort" value="relevance">
                            <input type="hidden" id="fromSelection" name="from_selection" value="fromSelection">
                            <input type="hidden" name="search_from_selection" value="{{ $searchKeyword }}">
                        </form>
                    </div>
                </div>

                <div class="search-result-title">
                    <div class="search-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="search-title">
                        <p> {{ translate('Search Results for the keyword') }}: <span> "{{ $searchKeyword }}"</span>
                        </p>
                    </div>
                </div>

                @if (count($results) == 0)
                    {{ translate('No Results Found') }}
                @else
                    <div class="search-results">
                        @foreach ($results as $myTableName => $tableDetails)
                            @foreach ($tableDetails as $index => $columnDetail)
                                <div class="search-result">
                                    <div class="result-row">
                                        <span class="index-number">
                                            {{ $index + 1 }}.
                                        </span>
                                        <span class="result-value">
                                            @switch($myTableName)
                                                @case('projects')
                                                    @if ($columnDetail->project_type == 0)
                                                        <!-- For Regular Project (project_type = 0) -->
                                                        <a href="{{ url('projects/regular-project/project_desc/' . $columnDetail->id) }}"
                                                            target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @elseif ($columnDetail->project_type == 1)
                                                        <!-- For Partial Projects (project_type = 1) -->
                                                        <a href="{{ url('projects/special-project/project_desc/' . $columnDetail->id) }}"
                                                            target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @endif
                                                @break

                                                @case('documents')
                                                    @if ($columnDetail->documentType->slug == 'press-release')
                                                        <a href="{{ url('publication/press-release/' . $columnDetail->id) }}"
                                                            target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @elseif ($columnDetail->documentType->slug == 'notice')
                                                        <a href="{{ url('publication/notice/' . $columnDetail->id) }}"
                                                            target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @elseif ($columnDetail->documentType->slug == 'news')
                                                        <a href="{{ url('publication/news/' . $columnDetail->id) }}"
                                                            target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @endif
                                                @break

                                                @case('teams')
                                                    <a href="{{ url('team/' . $columnDetail->id) }}" target="_blank">
                                                        <h3>{!! $columnDetail->outputlink !!} ({{ translate('Teams') }})</h3>
                                                    </a>
                                                @break

                                                @case('staffs')
                                                    <a href="{{ url('about/staffs') }}" target="_blank">
                                                        <h3>{!! $columnDetail->outputlink !!} ({{ translate('Staffs') }})</h3>
                                                    </a>
                                                @break

                                                @case('contents')
                                                    @if ($columnDetail->menu->slug == 'introduction')
                                                        <a href="{{ url('/about/introduction/') }}" target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @elseif ($columnDetail->menu->slug == 'mandates')
                                                        <a href="{{ url('/about/mandates/') }}" target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @elseif ($columnDetail->menu->slug == 'citizen-charter')
                                                        <a href="{{ url('/about/citizen-charter/') }}" target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @elseif ($columnDetail->menu->slug == 'staffs')
                                                        <a href="{{ url('/about/staffs/') }}" target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @elseif ($columnDetail->menu->slug == 'agro-met-bulletin')
                                                        <a href="{{ url('bulletin/' . $columnDetail->id) }}" target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @endif
                                                @break

                                                @case('galleries')
                                                    <a href="{{ url('about/gallery/' . $columnDetail->id) }}" target="_blank">
                                                        <h3>{!! $columnDetail->outputlink !!}</h3>
                                                    </a>
                                                @break

                                                @case('menus')
                                                    {{-- <a href="{{ url($columnDetail->url) }}" target="_blank">
                                                        <h3>{!! $columnDetail->outputlink !!}</h3>
                                                    </a> --}}
                                                    @if (!in_array($columnDetail->slug, ['publication', 'about-us', 'projects']))
                                                        <a href="{{ url($columnDetail->url) }}" target="_blank">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @else
                                                        <a href="#">
                                                            <h3>{!! $columnDetail->outputlink !!}</h3>
                                                        </a>
                                                    @endif

                                                    @if ($columnDetail->children)
                                                        @foreach ($columnDetail->children as $menuChildren)
                                                            <a href="{{ url($menuChildren->url) }}" target="_blank">
                                                                <h3>
                                                                    {!! translate($menuChildren->title) !!}
                                                                </h3>
                                                            </a>
                                                        @endforeach
                                                    @endif
                                                @break
                                            @endswitch


                                        </span>
                                    </div>
                                </div>
                                <br>
                            @endforeach
                        @endforeach
                    </div>
                @endif
                <br><br>
            </div>
        </div>
    </div>
    <!-- ======== MAIN BODY ENDS ======== -->
@endsection
