@extends('frontend.layouts.master')

@section('content')
    <style>
        .download-pdf {
            width: 100%;
            display: flex;
            justify-content: end;
            align-items: flex-end;
            padding-bottom: 20px;
        }

        #download-pdf {
            /* width: 100%; */
            display: flex;

        }


        @media only screen and (max-width: 768px) {

            /* styles for mobile devices */
            .main-content {
                padding: 20px;
            }

            .about-page {
                padding: 20px;
            }

            .banner-section {
                height: 200px;
                overflow: hidden;
            }

            .banner-section img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .breadcrumb {
                flex-direction: column;
            }

            .breadcrumb li {
                margin-bottom: 10px;
            }

            .download-pdf {
                flex-direction: column;
            }

            #template {
                width: 100%;
            }

            .template-head {
                flex-direction: column;
            }

            .gov_logo,
            .company_title,
            .company_logo {
                margin-bottom: 20px;
            }

            .gov_logo img,
            .company_logo img {
                width: 100px;
                height: 100px;
            }
        }
    </style>
    </head>

    <body>
        <main class="main-content">
            <section class="about-page">
                <!-- HEADER -->
                <div class="banner-section">
                    <img src="{{ session('low_bandwidth') ? asset('images/placeholder-image.jpg') : asset('img/7.jpg') }}"
                        alt="Image">
                </div>
                <!-- Breadcrumb -->
                <div class="container">
                    <div>

                        <ul class="breadcrumb">
                            <li class="first-text">

                                <a href="#">{{ $slug }}</a>

                            </li>
                            <li class="second-text">
                                <a href="#">
                                    {{ app()->getLocale() == 'en'
                                        ? $documentData->title['eng']
                                        : $documentData->title['np'] ?? $documentData->title['eng'] }}</a>
                            </li>
                        </ul>
                    </div>

                    <div class="download-pdf">
                        <button id="download-pdf" class="btn btn-primary">Download</button>
                    </div>



                    <div id="template">
                        <div class="template" style="border-collapse: collapse; margin-bottom: 20px; width: 100%;">
                            <div class="template-head"
                                style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                <div class="gov_logo">
                                    <img src="{{ asset('Emblem_of_Nepal.jpg') }}" alt="Logo"
                                        style="width: 150px; height: 130px;">
                                </div>
                                <div class="company_title" style="text-align: center;">
                                    <div
                                        style="font-family: 'kalimati', sans-serif; font-size: 28px; font-weight: bold; color: red;">
                                        कृषि मौसम सल्लाह बुलेटिन
                                    </div>
                                    <div
                                        style="font-family: 'Arial', sans-serif; font-size: 20px; font-weight: bold; letter-spacing: 3px;">
                                        [Agro-met Advisory Bulletin]
                                    </div>
                                    <br>
                                    <div style="font-size: 15px; font-weight: bold; margin-top: 5px;">
                                        नेपाल कृषि अनुसन्धान परिषद्, राष्ट्रिय कृषि वातावरण अनुसन्धान<br>
                                        केन्द्रद्वारा जल तथा मौसम विज्ञान विभागसँगको सहयोगमा जारी
                                    </div>
                                </div>
                                <div class="company_logo">
                                    <img src="{{ asset('original-narc.jpg') }}" alt="Logo"
                                        style="width: 150px; height: 130px;s">
                                </div>
                            </div>
                        </div>
                        <div
                            style="border: 1px solid rgb(18, 0, 69); display: flex; justify-content: space-between; padding: 10px; color: red; font-weight: 500; font-size: 20px; background: linear-gradient(to bottom, #ffffff, #85b28e); margin-bottom: 20px;">
                        </div>
                        <div style="padding: 10px; text-align: left;">
                            <div style="font-size: 20px; font-weight: 500; color: rgb(5, 148, 5); margin-bottom: 10px;">
                            </div style="text-align: justify;">
                            {!! $documentData->description !!}
                        </div>
                    </div>
            </section>
        </main>

        <script>
            document.getElementById('download-pdf').addEventListener('click', function() {
                const element = document.getElementById('template');

                const options = {
                    margin: [10, 10, 10, 10],
                    filename: "{{ app()->getLocale() == 'en'
                        ? $documentData->title['eng']
                        : $documentData->title['np'] ?? $documentData->title['eng'] }}.pdf",


                    image: {
                        type: 'jpeg',
                        quality: 2
                    },
                    html2canvas: {
                        scale: 1,
                        logging: true,
                        letterRendering: true,
                        useCORS: true
                    },
                    jsPDF: {
                        unit: 'mm',
                        format: 'a4',
                        orientation: 'portrait',
                        pageSize: 'a4'
                    }
                };
                html2pdf().from(element).set(options).save();
            });
        </script>
    @endsection
