@php
    $page_title = __('brand.faq_title');
@endphp

@extends('layout_inner_page')

@section('title')
    <title>{{ $page_title }}</title>
    <meta name="title" content="{{ $page_title }}">
    <meta name="description" content="{!! strip_tags(clean($seo_setting->seo_description)) !!}">
@endsection

@section('front-content')
    @include('breadcrumb', ['page_title' => $page_title])

    <!-- tg-faq-area-start -->
    <div class="tg-pricing-area pb-120 pt-125 p-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="tg-faq-content-wrap">
                        <div class="tg-faq-section-title text-center mb-40">
                            <h5 class="tg-section-subtitle mb-15 wow fadeInUp" data-wow-delay=".3s" data-wow-duration=".9s">
                                {{ __('brand.faq_subtitle') }}
                            </h5>
                            <h2 class="mb-15 text-capitalize wow fadeInUp" data-wow-delay=".4s" data-wow-duration=".9s">
                                {{ __('brand.faq_title') }}
                            </h2>
                        </div>
                        
                        <div class="tg-faq-content">
                            <div class="accordion tg-custom-accordion" id="accordionExample">
                                @php
                                    $faqs = [];
                                    if (!empty($admin_faqs) && $admin_faqs->isNotEmpty()) {
                                        foreach ($admin_faqs as $admin_faq) {
                                            $faqs[] = ['q' => $admin_faq->question, 'a' => $admin_faq->answer];
                                        }
                                    } else {
                                        foreach (getTranslatedSlides($faq, 'slides') as $faq_slide) {
                                            if (!empty($faq_slide['title'])) {
                                                $faqs[] = ['q' => $faq_slide['title'], 'a' => $faq_slide['description'] ?? ''];
                                            }
                                        }
                                    }
                                    if (empty($faqs)) {
                                        $faqs = [
                                            ['q' => __('brand.faq_1_q'), 'a' => __('brand.faq_1_a')],
                                            ['q' => __('brand.faq_2_q'), 'a' => __('brand.faq_2_a')],
                                            ['q' => __('brand.faq_3_q'), 'a' => __('brand.faq_3_a')],
                                            ['q' => __('brand.faq_4_q'), 'a' => __('brand.faq_4_a')],
                                            ['q' => __('brand.faq_5_q'), 'a' => __('brand.faq_5_a')],
                                            ['q' => __('brand.faq_6_q'), 'a' => __('brand.faq_6_a')],
                                            ['q' => __('brand.faq_7_q'), 'a' => __('brand.faq_7_a')],
                                            ['q' => __('brand.faq_8_q'), 'a' => __('brand.faq_8_a')],
                                        ];
                                    }
                                @endphp

                                @foreach ($faqs as $key => $slide)
                                    <div @class([
                                        'accordion-item mb-10 wow fadeInUp',
                                        'tg-faq-active' => $key == 0,
                                    ]) data-wow-delay=".3s" data-wow-duration=".9s">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button {{ $key != 0 ? 'collapsed' : '' }}"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse_{{ $key }}"
                                                aria-expanded="{{ $key == 0 ? 'true' : 'false' }}"
                                                aria-controls="collapse_{{ $key }}">
                                                {{ $slide['q'] }}
                                            </button>
                                        </h2>
                                        <div id="collapse_{{ $key }}" @class(['accordion-collapse collapse', 'show' => $key == 0])
                                            data-bs-parent="#accordionExample">
                                            <div class="accordion-body">
                                                <p class="mb-0">
                                                    {{ $slide['a'] }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- tg-faq-area-end -->

    <!-- tg-cta-area-start -->
    <div class="tg-cta-area-area tg-cta-space pt-125 z-index-9 p-relative">
        <img class="tg-cta-price-shape d-none d-xl-block" src="{{ asset('frontend/assets/img/shape/hill.png') }}" alt="">
        <img class="tg-cta-price-shape-2 d-none d-xl-block" src="{{ asset('frontend/assets/img/shape/tree.png') }}" alt="">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="tg-cta-wrap include-bg"
                        data-background="{{ asset('frontend/assets/img/shape/cta-banner.jpg') }}">
                        <div class="row align-items-end">
                            <div class="col-lg-3 d-none d-lg-block">
                                <div class="tg-cta-thumb pt-50 ml-60">
                                    <img src="{{ asset(getSingleImage($footer_cta, 'image')) }}" alt="">
                                </div>
                            </div>
                            <div class="col-lg-5 col-md-6">
                                <div class="tg-cta-content">
                                    <h5 class="tg-section-subtitle text-white mb-10">
                                        {{ __('brand.faq_subtitle') }}
                                    </h5>
                                    <h2 class="mb-15 tg-cta-title text-white text-capitalize">
                                        {{ __('brand.app_cta_title') }}
                                    </h2>
                                    <p class="text-white opacity-75 mb-0">
                                        {{ __('brand.app_cta_subtitle') }}
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6">
                                <div class="tg-cta-apps">
                                    <a class="mb-20 d-inline-block mr-5"
                                        href="tel:+201103900468">
                                        <img src="{{ asset('frontend/assets/img/shape/badge-call-us.png') }}" class="viva-cta-badge" style="height:54px !important;width:auto !important;max-width:190px !important;object-fit:contain;" alt="Call us now">
                                    </a>
                                    <a class="mb-20 d-inline-block"
                                        href="{{ url('/contact-us') }}">
                                        <img src="{{ asset('frontend/assets/img/shape/badge-booking-request.png') }}" class="viva-cta-badge" style="height:54px !important;width:auto !important;max-width:190px !important;object-fit:contain;" alt="Send a booking request">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- tg-cta-area-end -->
@endsection
