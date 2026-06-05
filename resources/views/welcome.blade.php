@extends('layouts.front')
@section('content')
    <!-- start section -->
    <section class="p-0">
        <div class="swiper full-screen top-space-margin md-h-600px sm-h-500px magic-cursor swiper-slider-vertical magic-cursor-vertical swiper-number-pagination-progress swiper-number-pagination-progress-vertical"
            data-slider-options='{ "slidesPerView": 1, "direction": "horizontal", "loop": true, "parallax": true, "speed": 1000, "pagination": { "el": ".swiper-number", "clickable": true }, "autoplay": { "delay": 4000, "disableOnInteraction": false },  "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "1199": { "direction": "vertical" }}, "effect": "slide" }'
            data-swiper-number-pagination-progress="true">
            <div class="swiper-wrapper">
                <!-- start slider item -->
                <div class="swiper-slide overflow-hidden">
                    <a href="{{ route('shop') }}" class="cover-background position-absolute top-0 start-0 w-100 h-100" data-swiper-parallax="500"
                        style="background-image:url('{{ asset('drip.jpeg') }}');">
                        
                    </a>
                </div>
                <!-- end slider item -->
                <!-- start slider item -->
                <div class="swiper-slide overflow-hidden">
                    <a href="{{ route('shop') }}" class="cover-background position-absolute top-0 start-0 w-100 h-100" data-swiper-parallax="500"
                        style="background-image:url('{{ asset('electronics.jpeg') }}');">
                         
                    </a>
                </div>
                <!-- end slider item -->
                <!-- start slider item -->
                <div class="swiper-slide overflow-hidden">
                    <a href="{{ route('filament.admin.auth.register') }}" target="_blank" class="cover-background position-absolute top-0 start-0 w-100 h-100" data-swiper-parallax="500"
                        style="background-image:url('{{ asset('become-seller.jpeg') }}');">
                         
                    </a>
                </div>
                <!-- end slider item -->
            </div>
            <!-- start slider pagination -->
            <div class="swiper-pagination-wrapper">
                <div class="pagination-progress-vertical d-flex align-items-center justify-content-center">
                    <div class="number-prev text-dark-gray fs-16 fw-500"></div>
                    <div class="swiper-pagination-progress">
                        <span class="swiper-progress"></span>
                    </div>
                    <div class="number-next text-dark-gray fs-16 fw-500"></div>
                </div>
            </div>
            <!-- end slider pagination -->
        </div>
    </section>
    <!-- end section -->
    <!-- start section -->
    <section class="half-section">
        <div class="container">
            <div class="row row-cols-1 row-cols-xl-4 row-cols-lg-4 row-cols-md-2 row-cols-sm-2"
                data-anime='{ "el": "childs", "translateX": [30, 0], "opacity": [0,1], "duration": 800, "delay": 200, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <!-- start features box item -->
                <div class="col icon-with-text-style-01 md-mb-35px">
                    <div class="feature-box feature-box-left-icon-middle last-paragraph-no-margin">
                        <div class="feature-box-icon me-20px">
                            <i class="line-icon-Box-Close icon-large text-dark-gray"></i>
                        </div>
                        <div class="feature-box-content">
                            <span class="alt-font fs-20 fw-500 d-block text-dark-gray">Free to sell</span>
                            <p class="fs-16 lh-24">Start selling in minutes</p>
                        </div>
                    </div>
                </div>
                <!-- end features box item -->
                <!-- start features box item -->
                <div class="col icon-with-text-style-01 md-mb-35px">
                    <div class="feature-box feature-box-left-icon-middle last-paragraph-no-margin">
                        <div class="feature-box-icon me-20px">
                            <i class="line-icon-Reload-3 icon-large text-dark-gray"></i>
                        </div>
                        <div class="feature-box-content">
                            <span class="alt-font fs-20 fw-500 d-block text-dark-gray">Buyer protection</span>
                            <p class="fs-16 lh-24">Shop with confidence</p>
                        </div>
                    </div>
                </div>
                <!-- end features box item -->
                <!-- start features box item -->
                <div class="col icon-with-text-style-01 xs-mb-35px">
                    <div class="feature-box feature-box-left-icon-middle last-paragraph-no-margin">
                        <div class="feature-box-icon me-20px">
                            <i class="line-icon-Credit-Card2 icon-large text-dark-gray"></i>
                        </div>
                        <div class="feature-box-content">
                            <span class="alt-font fs-20 fw-500 d-block text-dark-gray">Trusted community</span>
                            <p class="fs-16 lh-24">Real people, real reviews</p>
                        </div>
                    </div>
                </div>
                <!-- end features box item -->
                <!-- start features box item -->
                <div class="col icon-with-text-style-01">
                    <div class="feature-box feature-box-left-icon-middle last-paragraph-no-margin">
                        <div class="feature-box-icon me-20px">
                            <i class="line-icon-Phone-2 icon-large text-dark-gray"></i>
                        </div>
                        <div class="feature-box-content">
                            <span class="alt-font fs-20 fw-500 d-block text-dark-gray">Online support</span>
                            <p class="fs-16 lh-24">24/7 days a week support</p>
                        </div>
                    </div>
                </div>
                <!-- end features box item -->
            </div>
        </div>
    </section>
    <!-- end section -->
    <!-- start section -->
    <section class="half-section">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-4 row-cols-sm-2 clients-style-06 appear anime-child anime-complete"
                data-anime='{ "el": "childs", "scale": [0,1], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                @foreach ($categories as $category)
                    <div class="col client-box text-center pt-5 pb-5 sm-pt-8 sm-pb-8">
                        <a href="{{ route('shop') }}" class="fw-600 fs-20 text-dark-gray text-uppercase">{{ $category->name }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- end section -->
    <!-- start section -->
    <section class="ps-7 pe-7 pb-3 lg-ps-3 lg-pe-3 sm-pb-6 xs-px-0">
        <div class="container">
            <div class="row mb-5 xs-mb-8">
                <div class="col-12 text-center">
                    <h2 class="alt-font text-dark-gray mb-0 ls-minus-2px">Some <span
                            class="text-highlight fw-600">products<span
                                class="bg-base-color h-5px bottom-2px"></span></span></h2>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <ul class="shop-modern shop-wrapper grid-loading grid grid-5col lg-grid-4col md-grid-3col sm-grid-2col xs-grid-1col gutter-extra-large text-center"
                        data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 100, "easing": "easeOutQuad" }'>
                        <li class="grid-sizer"></li>
                        @foreach ($products as $product)
                            <li class="grid-item">
                                <div class="shop-box mb-10px">
                                    <div class="shop-image mb-20px">
                                        <a href="{{ route('product.show', $product) }}">
                                            <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x765' }}" alt="{{ $product->title }}" style="width: 100%; aspect-ratio: 4 / 5; object-fit: cover;">
                                            <div class="shop-overlay bg-gradient-gray-light-dark-transparent"></div>
                                        </a>
                                        <div class="shop-buttons-wrap">
                                            <form action="{{ route('checkout.add', $product) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit"
                                                    class="alt-font btn btn-small btn-box-shadow btn-white btn-round-edge left-icon add-to-cart border-0">
                                                    <i class="feather icon-feather-shopping-bag"></i><span
                                                        class="quick-view-text button-text">Order now</span>
                                                </button>
                                            </form>
                                        </div>
                                        <div class="shop-hover d-flex justify-content-center">
                                            <ul>
                                                <li>
                                                    <a href="{{ route('product.show', $product) }}"
                                                        class="w-40px h-40px bg-white text-dark-gray d-flex align-items-center justify-content-center rounded-circle ms-5px me-5px"
                                                        data-bs-toggle="tooltip" data-bs-placement="left"
                                                        title="Quick shop"><i class="feather icon-feather-eye fs-16"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="shop-footer text-center">
                                        <a href="{{ route('product.show', $product) }}" class="alt-font text-dark-gray fs-19 fw-500">{{ $product->title }}</a>
                                        <div class="price lh-22 fs-16">R{{ number_format($product->price, 2) }}</div>
                                        <div class="price lh-22 fs-16">{{ ucwords(str_replace('_', ' ', $product->location)) }}</div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->
    
     
    <!-- start section -->
    <section class="half-section border-bottom border-color-extra-medium-gray">
        <div class="container">
            <div class="row row-cols-2 row-cols-md-5 row-cols-sm-3 position-relative justify-content-center"
                data-anime='{ "el": "childs", "translateY": [-15, 0], "scale": [0.8, 1], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 100, "easing": "easeOutQuad" }'>
                <!-- start client item -->
                <div class="col text-center sm-mb-30px">
                    <a href="#"><img src="{{ asset('front/images/logo-asos.svg') }}" class="h-30px" alt="" /></a>
                </div>
                <!-- end client item -->
                <!-- start client item -->
                <div class="col text-center sm-mb-30px">
                    <a href="#"><img src="{{ asset('front/images/logo-chanel.svg') }}" class="h-30px" alt="" /></a>
                </div>
                <!-- end client item -->
                <!-- start client item -->
                <div class="col text-center sm-mb-30px">
                    <a href="#"><img src="{{ asset('front/images/logo-gucci.svg') }}" class="h-30px" alt="" /></a>
                </div>
                <!-- end client item -->
                <!-- start client item -->
                <div class="col text-center xs-mb-30px">
                    <a href="#"><img src="{{ asset('front/images/logo-celine.svg') }}" class="h-30px" alt="" /></a>
                </div>
                <!-- end client item -->
                <!-- start client item -->
                <div class="col text-center">
                    <a href="#"><img src="{{ asset('front/images/logo-adidas.svg') }}" class="h-30px" alt="" /></a>
                </div>
                <!-- end client item -->
            </div>
        </div>
    </section>
    <!-- end section -->
    <!-- start section -->
    <section class="p-0 border-top border-bottom border-color-extra-medium-gray">
        <div class="container-fluid">
            <div class="row position-relative">
                <div class="col swiper text-center swiper-width-auto"
                    data-slider-options='{ "slidesPerView": "auto", "spaceBetween":0, "speed": 10000, "loop": true, "pagination": { "el": ".slider-four-slide-pagination-2", "clickable": false }, "allowTouchMove": false, "autoplay": { "delay":0, "disableOnInteraction": false }, "navigation": { "nextEl": ".slider-four-slide-next-2", "prevEl": ".slider-four-slide-prev-2" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "effect": "slide" }'>
                    <div class="swiper-wrapper marquee-slide">
                        <!-- start client item -->
                        <div class="swiper-slide">
                            <div
                                class="alt-font fs-26 fw-500 text-dark-gray border-color-extra-medium-gray border-end pt-30px pb-30px ps-60px pe-60px sm-p-25px">
                                Get 20% off for your first order</div>
                        </div>
                        <!-- end client item -->
                        <!-- start client item -->
                        <div class="swiper-slide">
                            <div
                                class="alt-font fs-26 fw-500 text-dark-gray border-color-extra-medium-gray border-end pt-30px pb-30px ps-60px pe-60px sm-p-25px">
                                The fashion core collection</div>
                        </div>
                        <!-- end client item -->
                        <!-- start client item -->
                        <div class="swiper-slide">
                            <div
                                class="alt-font fs-26 fw-500 text-dark-gray border-color-extra-medium-gray border-end pt-30px pb-30px ps-60px pe-60px sm-p-25px">
                                100% secure protected payment</div>
                        </div>
                        <!-- end client item -->
                        <!-- start client item -->
                        <div class="swiper-slide">
                            <div
                                class="alt-font fs-26 fw-500 text-dark-gray border-color-extra-medium-gray border-end pt-30px pb-30px ps-60px pe-60px sm-p-25px">
                                Free shipping for orders over $130</div>
                        </div>
                        <!-- end client item -->
                        <!-- start client item -->
                        <div class="swiper-slide">
                            <div
                                class="alt-font fs-26 fw-500 text-dark-gray border-color-extra-medium-gray border-end pt-30px pb-30px ps-60px pe-60px sm-p-25px">
                                Pay with multiple credit cards</div>
                        </div>
                        <!-- end client item -->
                        <!-- start client item -->
                        <div class="swiper-slide">
                            <div
                                class="alt-font fs-26 fw-500 text-dark-gray border-color-extra-medium-gray border-end pt-30px pb-30px ps-60px pe-60px sm-p-25px">
                                Get 20% off for your first order</div>
                        </div>
                        <!-- end client item -->
                        <!-- start client item -->
                        <div class="swiper-slide">
                            <div
                                class="alt-font fs-26 fw-500 text-dark-gray border-color-extra-medium-gray border-end pt-30px pb-30px ps-60px pe-60px sm-p-25px">
                                The fashion core collection</div>
                        </div>
                        <!-- end client item -->
                        <!-- start client item -->
                        <div class="swiper-slide">
                            <div
                                class="alt-font fs-26 fw-500 text-dark-gray border-color-extra-medium-gray border-end pt-30px pb-30px ps-60px pe-60px sm-p-25px">
                                100% secure protected payment</div>
                        </div>
                        <!-- end client item -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->
@endsection
