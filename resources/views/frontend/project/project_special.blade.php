@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <section class="about-page">
            <!-- HEADER -->
            <div class="banner-section">
                <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                    alt="Image">
                <p class="banner-text">{{ translate('Projects') }}</p>
            </div>
            <!-- Breadcrumb -->
            <div class="container">
                <div>
                    <ul class="breadcrumb">
                        <li class="first-text">
                            <a href="{{ url()->previous() }}">{{ translate('Projects') }}</a>
                        </li>
                        <li class="second-text">
                            <a href="#">{{ translate('Special Projects') }}</a>
                        </li>
                    </ul>
                </div>

                <div class="main-title">{{ translate('Special Projects') }}</div>
            </div>
        </section>

        <div class="container">
            <!-- <section class="project_content"> -->
            <nav style="padding-top: 15px;">
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <!-- Ongoing Projects -->
                    <button class="nav-link active photo-gallery" id="nav-home-tab" data-bs-toggle="tab"
                        data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home"
                        aria-selected="true">{{ translate('Ongoing Projects') }}</button>
                    <!-- Completed Projects -->
                    <button class="nav-link audio-gallery" id="nav-profile-tab" data-bs-toggle="tab"
                        data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile"
                        aria-selected="false">{{ translate('Completed Projects') }}</button>
                </div>
            </nav>

            <div class="tab-content" id="nav-tabContent">
                <!-- Ongoing Projects -->
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab"
                    tabindex="0">

                    <div class="project_content">
                        <div class="project_list">
                            @foreach ($ongoingProjects->sortByDesc('created_at') as $project)
                                <div class="project-box">
                                    <a href="{{ url('/projects/special-project/project_desc', $project->id) }}">
                                        <div class="project-box-title">{{ translate($project->title) ?? '' }}</div>
                                    </a>
                                    <div class="divider"></div>
                                    <div class="project-box-details">
                                        <div class="project-date">
                                            <p><span>{{ translate('Starting Date') }}:</span>
                                                {{ translateNumbers($project->start_date) ?? '' }}
                                            </p>
                                        </div>
                                        <div class="project-date">
                                            <p><span>{{ translate('Ending Date') }}:</span>
                                                {{ translateNumbers($project->finish_date) ?? '' }}
                                            </p>
                                        </div>
                                        <div class="project-id">
                                            <p><span>{{ translate('Project ID') }}:</span>
                                                {{ $project->project_code ?? '' }} </p>
                                        </div>
                                        <div class="project-leader">
                                            <p><span>{{ translate('Project Leader') }}:</span>
                                                {{ $project->project_leader ?? '' }} </p>
                                        </div>
                                        <div class="project-type">
                                            {{-- <p><span>Project Type:</span></p> --}}
                                        </div>
                                    </div>
                                    <div class="view-more">
                                        <a href="{{ url('/projects/special-project/project_desc', $project->id) }}">{{ translate('View more') }}
                                            >></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Completed Projects -->
                <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab"
                    tabindex="0">
                    <div class="project_content">
                        <div class="project_list">

                            @foreach ($completedProjects->sortByDesc('created_at') as $project)
                                <div class="project-box">
                                    <a href="{{ url('/projects/special-project/project_desc', $project->id) }}">
                                        <div class="project-box-title">{{ translate($project->title) ?? '' }}</div>
                                    </a>
                                    <div class="divider"></div>
                                    <div class="project-box-details">
                                        <div class="project-date">
                                            <p><span>{{ translate('Starting Date') }}:</span>
                                                {{ translateNumbers($project->start_date) ?? '' }}
                                            </p>
                                        </div>
                                        <div class="project-date">
                                            <p><span>{{ translate('Ending Date') }}:</span>
                                                {{ translateNumbers($project->finish_date) ?? '' }}
                                            </p>
                                        </div>
                                        <div class="project-id">
                                            <p><span>{{ translate('Project ID') }}:</span>
                                                {{ $project->project_code ?? '' }} </p>
                                        </div>
                                        <div class="project-leader">
                                            <p><span>{{ translate('Project Leader') }}:</span>
                                                {{ $project->project_leader ?? '' }} </p>
                                        </div>
                                        <div class="project-type">
                                            {{-- <p><span>Project Type:</span></p> --}}
                                        </div>
                                    </div>
                                    <div class="view-more">
                                        <a href="{{ url('/projects/special-project/project_desc', $project->id) }}">{{ translate('View more') }}
                                            >></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
            </section>
        </div>
    </main>
    <!-- ======== CONTENT ENDS ======== -->
@endsection
