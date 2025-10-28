     @extends('frontend.layouts.master')

     @section('content')
         <!-- ======== CONTENT STARTS ======== -->
         <main class="main-content">
             <section class="about-page">
                 <!-- HEADER -->
                 <div class="banner-section">
                     <img src="{{ asset('img/7.jpg') }}" alt="">
                     <p class="banner-text">{{ translate('Frequently Asked Questions') }}</p>
                 </div>
                 <!-- Breadcrumb -->
                 <div class="container">
                     <div class="nav-content_container">
                         <div class="content-container">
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

                             <div class="main-title">{{ translate($menu->title) }}</div>
                             <br>
                             <div class="about_desc">
                                 <div class="faq_content">
                                     <section id="faq">
                                         <div class="overlap-group" data-aos="fade-up" data-aos-duration="1200">

                                             {{-- @foreach ($data as $faq)
                                            <div class="rectangle" onclick="toggleAnswer('answer1', 'toggle1')"
                                                data-aos="fade-up" data-aos-duration="1200">
                                                <div class="rectangle__first">
                                                    <div class="rectangle__content" onclick="changeColor(this)">
                                                        {{ translate($faq->title) }}
                                                    </div>
                                                    <div class="rectangle__toggle" id="toggle1">+</div>
                                                </div>
                                                <div class="rectangle__second">
                                                    <div class="answer" id="answer1">
                                                        {{ translate($faq->description) }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach --}}


                                             @foreach ($data as $index => $faq)
                                                 <div class="rectangle"
                                                     onclick="toggleAnswer('answer{{ $index }}', 'toggle{{ $index }}')"
                                                     data-aos="fade-up" data-aos-duration="1200">
                                                     <div class="rectangle__first">
                                                         <div class="rectangle__content" onclick="changeColor(this)">
                                                             {{ translate($faq->title) }}
                                                         </div>
                                                         <div class="rectangle__toggle" id="toggle{{ $index }}">+
                                                         </div>
                                                     </div>
                                                     <div class="rectangle__second">
                                                         <div class="answer" id="answer{{ $index }}">
                                                             {{ translate($faq->description) }}
                                                         </div>
                                                     </div>
                                                 </div>
                                             @endforeach


                                         </div>
                                     </section>
                                 </div>
                             </div>
                         </div>

                         @include('frontend.includes.sidemenu')
                     </div>
                 </div>
             </section>
         </main>
         <!-- ======== CONTENT ENDS ======== -->

         <script>
             function changeColor(element) {
                 element.classList.toggle('clicked');
             }
         </script>
     @endsection
