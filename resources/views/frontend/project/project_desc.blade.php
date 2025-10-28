@extends('frontend.layouts.master')

@section('content')
    <!-- ======== CONTENT STARTS ======== -->
    <main class="main-content">
        <div class="container">
            <div>
                @php
                    $thisProjectData = $projectData->project_type === 1 ? 'Regular Project' : 'Special Project';
                @endphp

                <ul class="breadcrumb">
                    <li class="first-text">
                        <a href="#">{{ translate('Project') }} > {{ translate($thisProjectData) }} </a>
                    </li>
                    <li class="second-text">
                        <a href="#">{{ translate($projectData->title ?? '') }}</a>
                    </li>
                </ul>

            </div>
            <div class="project_description" aria-hidden='true'>
                <div class="project_title">
                    {{ translate($projectData->title ?? '') }}
                </div>
                <div class="project_date">
                    {{ translate('From ') }} : {{ translateNumbers($projectData->start_date ?? '') }}
                    @if (isset($projectData->finish_date))
                        {{ translate('To') }} : {{ translateNumbers($projectData->finish_date ?? '') }}
                    @endif
                </div>

                <div class="line"></div>

                <div class="project_paragraph">
                    <p>
                        @if (app()->getLocale() === 'en')
                            {!! $projectData->description_eng ?? ($projectData->description_np ?? '') !!}
                        @else
                            {!! $projectData->description_np ?? ($projectData->description_eng ?? '') !!}
                        @endif

                    </p>
                </div>
                <br>

                <div class="project_details">
                    <div class="pdetails_title">{{ translate('Project Details') }}</div>
                    <br>

                    <div class="p_details">
                        <div class="project-leader-container">
                            <p class="project-leader-text">
                            <h5>{{ translate('Project Leader') }}:</h5>
                            <li>{{ $projectData->project_leader ?? '' }}</li>
                            </p>
                        </div>

                        <div class="start-date-container">
                            <p class="project-leader-text">
                            <h5>{{ translate('Start Date') }}:</h5>
                            <li>{{ translateNumbers($projectData->start_date ?? '') }}</li>
                            </p>
                        </div>

                        <div class="end-date-container">
                            <p class="project-leader-text">
                            <h5>{{ translate('End Date') }}:</h5>
                            <li>{{ translateNumbers($projectData->finish_date ?? '') }}</li>
                            </p>
                        </div>
                    </div>
                </div>

                @if ($projectData->files()->exists())
                    <div class="project_image">
                        <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset($projectData->files()->value('path')) }}"
                            alt="Image">

                    </div>
                @endif
            </div>


        </div>

    </main>
    <!-- ======== CONTENT ENDS ======== -->
@endsection
