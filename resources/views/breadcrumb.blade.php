@php
    $breadcrumb_bg = match (true) {
        request()->routeIs('contact-us') => asset('frontend/assets/img/breadcrumb/hero-contact.jpg'),
        request()->routeIs('blogs') || request()->routeIs('blog') => asset('frontend/assets/img/breadcrumb/hero-explores.jpg'),
        request()->routeIs('teams') || request()->routeIs('teamPerson') => asset('frontend/assets/img/breadcrumb/hero-teams.jpg'),
        default => asset($general_setting->breadcrumb_image),
    };
@endphp
<div class="tg-breadcrumb-area tg-breadcrumb-spacing-5 fix p-relative z-index-1 include-bg"
    data-background="{{ $breadcrumb_bg }}">
    <div class="tg-hero-top-shadow"></div>
    <div class="tg-breadcrumb-shadow"></div>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tg-breadcrumb-content text-center">
                    <h2 class="tg-breadcrumb-title mb-10 fs-40">{{ $page_title ?? $breadcrumb_title }}</h2>
                    <div class="tg-breadcrumb-list-4">
                        <ul>
                            <li><a href="{{ route('home') }}">{{ __('translate.Home') }}</a></li>
                            <li><i class="fa-sharp fa-solid fa-angle-right"></i></li>
                            @if(isset($breadcrumb_parent) && isset($breadcrumb_parent_url))
                                <li><a href="{{ $breadcrumb_parent_url }}">{{ $breadcrumb_parent }}</a></li>
                                <li><i class="fa-sharp fa-solid fa-angle-right"></i></li>
                            @endif
                            <li>{{ $breadcrumb_title }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tg-hero-bottom-shape d-none d-md-block">
        <span>
          @include('svg.breadcrumb_shape1')
        </span>
    </div>
    <div class="tg-hero-bottom-shape-2 d-none d-md-block">
        <span>
          @include('svg.breadcrumb_shape2')
        </span>
    </div>
</div>
