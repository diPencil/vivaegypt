@php
    $theme5_cta = getContent('theme5_cta.content', true);
@endphp

@if (!empty($theme5_cta))
    <!-- tg-cta-area-start -->
    <div class="tg-cta-area-area tg-primary-bg p-relative z-index-1">
        <img class="tg-cta-3-shape-2 d-none d-md-block" src="{{ asset('frontend/assets/img/shape/stadium-2.png') }}" alt="">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 col-md-6">
                    <div class="tg-cta-3-thumb p-relative z-index-1  pt-85 ">
                        <img class="w-100" src="{{ asset(getSingleImage($theme5_cta, 'image')) }}" alt="">
                        <img class="tg-cta-3-shape rotate-infinite" src="{{ asset('frontend/assets/img/shape/star-6.png') }}" alt="shape">
                    </div>
                </div>
                <div class="col-lg-5 col-md-6">
                    <div class="tg-cta-3-content mb-20 pt-15">
                        <h2 class="mb-15 tg-cta-title text-white text-capitalize mb-5">
                            {!! strip_tags(clean(getTranslatedValue($theme5_cta, 'title')), '<br>') !!}
                        </h2>
                        <p class="text-white">
                            {{ getTranslatedValue($theme5_cta, 'sub_title') }}
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="tg-cta-3-apps pt-15 d-flex align-items-center">

                        <a class="mb-10 d-inline-block mr-5"
                            href="tel:+201103900468">
                            <img src="{{ asset('frontend/assets/img/shape/badge-call-us.png') }}" class="viva-cta-badge" style="height:54px !important;width:auto !important;max-width:190px !important;object-fit:contain;" alt="Call us now"></a>

                        <a class="mb-10 d-inline-block"
                            href="{{ url('/contact-us') }}">
                            <img src="{{ asset('frontend/assets/img/shape/badge-booking-request.png') }}" class="viva-cta-badge" style="height:54px !important;width:auto !important;max-width:190px !important;object-fit:contain;" alt="Send a booking request">
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- tg-cta-area-end -->
@endif
