@extends('frontend.layouts.master')

@section('content')
    <main class="main-content">
        <section class="about-page">
            <div class="banner-section">
                <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                    alt="">
                <p class="banner-text">{{ translate($menu->title) }}</p>
            </div>
            <div class="container">
                <div>
                    <ul class="breadcrumb">
                        <li class="first-text">
                            <a href="#">{{ translate($menu->title) }} </a>
                        </li>
                        <li class="second-text">
                            <a href="">{{ translate($memberData->name) }}</a>
                        </li>
                    </ul>
                </div>
                <div class="main-title">{{ translate($menu->title) }}</div>
            </div>
        </section>

        <div class="container">
            <div class="research-team-content">
                <div class="research-team-detail">
                    <div class="research-member-detail">
                        <div class="research-member-image">
                            <img src="{{ asset($memberData->files()->value('path')) }}" alt="Image">
                        </div>
                        <div class="research-member-name">{{ translate($memberData->name) ?? '' }}</div>
                        <div class="research-member-expertise">
                            {{ app()->getlocale() === 'np' ? $memberData->designation_np ?? $memberData->designation_eng : $memberData->designation_eng ?? '' }}
                            </p>
                        </div>
                    </div>
                    <div class="research-interest">
                        <div class="research-interest-title">{{ translate('Research Interest') }}</div>
                        <div class="research-interest-list">
                            <ul>
                                {{-- @dd($memberData) --}}
                                @if (!empty($memberData->interest))
                                    {{-- @foreach ($memberData->interest as $interest) --}}
                                    <li>{{ $memberData->interest ?? '' }}</li>
                                    {{-- @endforeach --}}
                                @else
                                    <li></li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <div class="research-contact">
                        <p><i class="fas fa-phone"></i> {{ $memberData->phone_number }}</p>
                        <p><i class="fas fa-envelope"></i> {{ $memberData->email }}</p>
                    </div>
                </div>
                <div class="research-team-desc">
                    <div class="biography">
                        <div class="biography-title">Biography</div>
                        <div class="biography-desc">
                            <p>
                                @if (app()->getLocale() === 'en')
                                    {!! $memberData->description_eng ?? '' !!}
                                @else
                                    {!! $memberData->description_np ?: $memberData->description_eng ?? '' !!}
                                @endif

                            </p>
                        </div>
                    </div>
                    <div class="research-gate">
                        <div class="research-gate-title">Research Gate</div>
                        <div class="research-gate-link">
                            <li><a href="{{ $memberData->link }}">{{ $memberData->link }}</a>
                            </li>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
