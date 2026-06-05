@extends('layouts.front')
@section('content')
<style>
.star-rating { direction: rtl; }
.star-rating label { cursor: pointer; font-size: 22px; padding: 0 2px; }
.star-rating input:checked ~ label i,
.star-rating label:hover i,
.star-rating label:hover ~ label i { color: #fd961e; }
</style>
   <!-- start section -->
    <section class="top-space-margin half-section bg-gradient-very-light-gray">
        <div class="container">
            <div class="row align-items-center justify-content-center"
                data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 100, "easing": "easeOutQuad" }'>
                <div class="col-12 col-xl-8 col-lg-10 text-center position-relative page-title-extra-large">
                    <h1 class="alt-font fw-600 text-dark-gray mb-10px">{{ $product->title }}</h1>
                </div>
                <div class="col-12 breadcrumb breadcrumb-style-01 d-flex justify-content-center">
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="{{ route('shop') }}">Shop</a></li>
                        <li>{{ $product->title }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->
    <!-- start section -->
        <section class="pt-60px pb-0 md-pt-30px">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 pe-50px md-pe-15px md-mb-40px">
                        <div class="row overflow-hidden position-relative">
                            <div class="col-12 col-lg-10 position-relative order-lg-2 product-image ps-30px md-ps-15px">
                                <div class="swiper product-image-slider" data-slider-options='{ "spaceBetween": 10, "loop": true, "autoplay": { "delay": 2000, "disableOnInteraction": false }, "watchOverflow": true, "navigation": { "nextEl": ".slider-product-next", "prevEl": ".slider-product-prev" }, "thumbs": { "swiper": { "el": ".product-image-thumb", "slidesPerView": "auto", "spaceBetween": 15, "direction": "vertical", "navigation": { "nextEl": ".swiper-thumb-next", "prevEl": ".swiper-thumb-prev" } } } }' data-thumb-slider-md-direction="horizontal">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide gallery-box">
                                            <a href="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x765' }}" data-group="lightbox-gallery" title="{{ $product->title }}">
                                                <img class="w-100" src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x765' }}" alt="{{ $product->title }}" style="width: 100%; aspect-ratio: 4 / 5; object-fit: cover;">
                                            </a>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                            <div class="col-12 col-lg-2 order-lg-1 position-relative single-product-thumb">
                                <div class="swiper-container product-image-thumb slider-vertical">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide"><img class="w-100" src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x765' }}" alt="{{ $product->title }}" style="width: 100%; aspect-ratio: 4 / 5; object-fit: cover;"></div>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5 product-info">
                        <h4 class="alt-font text-dark-gray fw-500 mb-5px">{{ $product->title }}</h4>
                            <div class="product-price mb-10px">
                                <span class="text-dark-gray fs-28 xs-fs-24 fw-700 ls-minus-1px">R{{ number_format($product->price, 2) }}</span>
                            </div>
                            <p>{{ $product->description }}</p>
                            <p class="mb-15px"><span class="text-dark-gray fw-500">Condition:</span> {{ $product->condition }}</p>
                            <p class="mb-15px"><span class="text-dark-gray fw-500">Location:</span> {{ ucwords(str_replace('_', ' ', $product->location)) }}</p>
                            <p class="mb-15px"><span class="text-dark-gray fw-500">Seller:</span> {{ $product->user->name }}</p>


                            <form action="{{ route('checkout.add', $product) }}" method="POST" class="mb-20px position-relative">
                                @csrf
                                <button type="submit" class="btn btn-cart btn-extra-large btn-switch-text btn-box-shadow btn-none-transform btn-dark-gray left-icon btn-round-edge border-0">
                                    <span>
                                        <span><i class="feather icon-feather-shopping-bag"></i></span>
                                        <span class="btn-double-text ls-0px" data-text="Order now">Order now</span> 
                                    </span>
                                </button>
                            </form>
                            
                            <div class="mb-20px h-1px w-100 bg-extra-medium-gray d-block"></div>
                            <div class="row mb-15px">
                                <div class="col-12 icon-with-text-style-08">
                                    <div class="feature-box feature-box-left-icon d-inline-flex align-middle">
                                        <div class="feature-box-icon me-10px">  
                                            <i class="feather icon-feather-truck top-8px position-relative align-middle text-dark-gray"></i>
                                        </div>
                                        <div class="feature-box-content">
                                            <span><span class="alt-font text-dark-gray fw-500">Estimated delivery:</span> March 03 - March 07</span> 
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 icon-with-text-style-08 mb-10px">
                                    <div class="feature-box feature-box-left-icon d-inline-flex align-middle">
                                        <div class="feature-box-icon me-10px">  
                                            <i class="feather icon-feather-archive top-8px position-relative align-middle text-dark-gray"></i>
                                        </div>
                                        <div class="feature-box-content">
                                            <span><span class="alt-font text-dark-gray fw-500">Free shipping & returns:</span> On all orders over R50</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-very-light-gray ps-30px pe-30px pt-25px pb-25px mb-20px xs-p-25px border-radius-4px">
                                <span class="alt-font fs-17 fw-500 text-dark-gray mb-15px d-block lh-initial">Guarantee safe and secure checkout</span>
                                <div>
                                    <a href="#"><img src="{{ asset('front/images/visa.svg') }}" class="h-30px me-5px mb-5px" alt=""></a>
                                    <a href="#"><img src="{{ asset('front/images/mastercard.svg') }}" class="h-30px me-5px mb-5px" alt=""></a>
                                    <a href="#"><img src="{{ asset('front/images/american-express.svg') }}" class="h-30px me-5px mb-5px" alt=""></a>
                                    <a href="#"><img src="{{ asset('front/images/discover.svg') }}" class="h-30px me-5px mb-5px" alt=""></a>
                                    <a href="#"><img src="{{ asset('front/images/diners-club.svg') }}" class="h-30px me-5px mb-5px" alt=""></a>
                                    <a href="#"><img src="{{ asset('front/images/union-pay.svg') }}" class="h-30px" alt=""></a>  
                                </div>
                            </div>
                            <div>
                                <div class="w-100 d-block"><span class="text-dark-gray alt-font fw-500">Category:</span> <a href="{{ route('shop') }}">{{ $product->category?->name }}</a></div>
                            </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end section -->
        <!-- start section -->
        <section id="tab" class="pt-4 sm-pt-40px">
            <div class="container">
                <div class="row">
                    <div class="col-12 tab-style-04">
                        <ul class="nav nav-tabs border-0 justify-content-center alt-font fs-19">
                            <li class="nav-item"><a data-bs-toggle="tab" href="#tab_five1" class="nav-link active">Description<span class="tab-border bg-dark-gray"></span></a></li>
                            <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab_five4" data-tab="review-tab">Reviews ({{ $reviewsCount }})<span class="tab-border bg-dark-gray"></span></a></li>
                        </ul>
                        <div class="mb-5 h-1px w-100 bg-extra-medium-gray sm-mt-10px xs-mb-8"></div>
                        <div class="tab-content">
                            <!-- start tab content -->
                            <div class="tab-pane fade in active show" id="tab_five1">
                                <p class="w-90">{{ $product->description }}</p>
                            </div>
                            <!-- start tab content -->
                            <div class="tab-pane fade in" id="tab_five4">
                                @if ($reviewsCount > 0)
                                <div class="row align-items-center mb-6 sm-mb-10">
                                    <div class="col-lg-4 col-md-12 col-sm-7 md-mb-30px text-center text-lg-start">
                                        <h5 class="alt-font text-dark-gray fw-500 mb-0 w-85 lg-w-100"><span class="fw-600">{{ $reviewsCount }}</span> customer review{{ $reviewsCount !== 1 ? 's' : '' }}</h5>
                                    </div>
                                    <div class="col-lg-2 col-md-4 col-sm-5 text-center sm-mb-20px p-0 md-ps-15px md-pe-15px">
                                        <div class="border-radius-4px bg-very-light-gray p-30px xl-p-20px">
                                            <h2 class="mb-5px alt-font text-dark-gray fw-600">{{ $avgRating }}</h2>
                                            <span class="text-golden-yellow icon-small d-block ls-minus-1px mb-5px">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="bi bi-star{{ $i <= (int) $avgRating ? '-fill' : ($i - 0.5 <= $avgRating ? '-half' : '') }}"></i>
                                                @endfor
                                            </span>
                                            <span class="ps-15px pe-15px pt-10px pb-10px lh-normal bg-dark-gray text-white fs-12 fw-600 text-uppercase border-radius-4px d-inline-block text-center">{{ $reviewsCount }} Review{{ $reviewsCount !== 1 ? 's' : '' }}</span>
                                        </div>
                                    </div>
                                    <div class="col-9 col-lg-4 col-md-5 col-sm-8 progress-bar-style-02">
                                        <div class="ps-20px md-ps-0">
                                            <div class="text-dark-gray mb-15px fw-600">Average customer ratings</div>
                                            @foreach (range(5, 1) as $star)
                                            <div class="d-flex align-items-center mb-5px">
                                                <span class="fw-500 fs-14 text-dark-gray me-10px w-20px text-end">{{ $star }}★</span>
                                                <div class="progress flex-grow-1 mb-0 border-radius-6px" style="height: 8px;">
                                                    <div class="progress-bar bg-green m-0" role="progressbar" style="width: {{ $ratingBreakdown[$star] }}%" aria-valuenow="{{ $ratingBreakdown[$star] }}" aria-valuemin="0" aria-valuemax="100" aria-label="rating"></div>
                                                </div>
                                                <span class="fs-13 text-dark-gray fw-600 ms-10px">{{ $ratingBreakdown[$star] }}%</span>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-0 mb-4 md-mb-35px">
                                    @foreach ($reviews as $review)
                                    <div class="col-12 border-bottom border-color-extra-medium-gray pb-40px mb-40px xs-pb-30px xs-mb-30px">
                                        <div class="d-block d-md-flex w-100 align-items-center">
                                            <div class="w-300px md-w-250px sm-w-100 sm-mb-10px text-center">
                                                <div class="w-90px h-90px rounded-circle bg-dark-gray text-white d-flex align-items-center justify-content-center mx-auto mb-10px fs-22 fw-600 alt-font">
                                                    {{ $review->reviewer->initials() }}
                                                </div>
                                                <span class="text-dark-gray fw-600 d-block">{{ $review->reviewer->name }}</span>
                                                <div class="fs-14 lh-18">{{ $review->created_at->format('d F Y') }}</div>
                                            </div>
                                            <div class="w-100 last-paragraph-no-margin sm-ps-0 position-relative text-center text-md-start">
                                                <span class="text-golden-yellow ls-minus-1px mb-5px sm-me-10px sm-mb-0 d-inline-block d-md-block">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                                    @endfor
                                                </span>
                                                <p class="w-85 sm-w-100 sm-mt-15px">{{ $review->comment }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <div class="text-center py-5">
                                    <p class="text-muted fs-16">No reviews yet for this product.</p>
                                </div>
                                @endif
                                <div class="row justify-content-center">
                                    <div class="col-12">
                                        <div class="p-7 lg-p-5 sm-p-7 bg-very-light-gray">
                                            <div class="row justify-content-center mb-30px sm-mb-10px">
                                                <div class="col-md-9 text-center">
                                                    <h4 class="alt-font text-dark-gray fw-500 mb-15px">Add a review</h4>
                                                </div>
                                            </div>
                                            @auth
                                                @if ($purchasedOrder)
                                                    <form action="{{ route('reviews.store') }}" method="POST" class="text-center">
                                                        @csrf
                                                        <input type="hidden" name="order_id" value="{{ $purchasedOrder->id }}">
                                                        <div class="mb-20px">
                                                            <span class="text-dark-gray fw-500 d-block mb-10px">Your rating</span>
                                                            <div class="star-rating d-inline-flex flex-row-reverse">
                                                                @for ($i = 5; $i >= 1; $i--)
                                                                    <input id="star{{ $i }}" type="radio" name="rating" value="{{ $i }}" class="d-none"{{ $i === 5 ? ' checked' : '' }}>
                                                                    <label for="star{{ $i }}" class="fs-22 text-golden-yellow cursor-pointer px-2px" style="cursor:pointer;">
                                                                        <i class="bi bi-star"></i>
                                                                    </label>
                                                                @endfor
                                                            </div>
                                                            @error('rating') <div class="text-red fs-14 mt-5px">{{ $message }}</div> @enderror
                                                        </div>
                                                        <div class="mb-20px">
                                                            <textarea name="comment" rows="4" class="form-control border-radius-4px ps-15px pe-15px pt-10px pb-10px" placeholder="Share your experience with this product..." required></textarea>
                                                            @error('comment') <div class="text-red fs-14 mt-5px">{{ $message }}</div> @enderror
                                                        </div>
                                                        <button type="submit" class="btn btn-dark-gray btn-small btn-box-shadow btn-round-edge">Submit review</button>
                                                    </form>
                                                @else
                                                    <div class="text-center p-30px bg-very-light-gray border-radius-4px">
                                                        <p class="mb-10px">Have you purchased this product?</p>
                                                        <a href="{{ route('orders.index') }}" class="btn btn-dark-gray btn-small btn-box-shadow btn-round-edge">Submit a review from your orders</a>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="text-center p-30px bg-very-light-gray border-radius-4px">
                                                    <p class="mb-10px"><a href="{{ route('login') }}" class="text-dark-gray fw-600">Login</a> to leave a review.</p>
                                                </div>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end tab content -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end section -->
        <!-- start section -->
        <section class="pt-0">
            <div class="container">
                <div class="row mb-5">
                    <div class="col-12 text-center">
                        <h2 class="alt-font text-dark-gray mb-0 ls-minus-2px">Related <span class="text-highlight fw-600">products<span class="bg-base-color h-5px bottom-2px"></span></span></h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <ul class="shop-modern shop-wrapper grid grid-4col md-grid-3col sm-grid-2col xs-grid-1col gutter-extra-large text-center">
                            <li class="grid-sizer"></li>
                            @foreach ($relatedProducts as $related)
                                <li class="grid-item">
                                    <div class="shop-box mb-10px">
                                        <div class="shop-image mb-20px">
                                            <a href="{{ route('product.show', $related) }}">
                                                <img src="{{ $related->image ? asset('storage/'.$related->image) : 'https://placehold.co/600x765' }}" alt="{{ $related->title }}" style="width: 100%; aspect-ratio: 4 / 5; object-fit: cover;"> 
                                                <div class="shop-overlay bg-gradient-gray-light-dark-transparent"></div>
                                            </a>
                                            <div class="shop-buttons-wrap">
                                                <form action="{{ route('checkout.add', $related) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="alt-font btn btn-small btn-box-shadow btn-white btn-round-edge left-icon add-to-cart border-0">
                                                        <i class="feather icon-feather-shopping-bag"></i><span class="quick-view-text button-text">Order now</span>
                                                    </button>
                                                </form>
                                            </div>
                                            <div class="shop-hover d-flex justify-content-center"> 
                                                <ul>
                                                    <li>
                                                        <a href="{{ route('product.show', $related) }}" class="w-40px h-40px bg-white text-dark-gray d-flex align-items-center justify-content-center rounded-circle ms-5px me-5px" data-bs-toggle="tooltip" data-bs-placement="left" title="Quick shop"><i class="feather icon-feather-eye fs-16"></i></a>
                                                    </li>
                                                </ul> 
                                            </div>
                                        </div>
                                        <div class="shop-footer text-center">
                                            <a href="{{ route('product.show', $related) }}" class="alt-font text-dark-gray fs-19 fw-500">{{ $related->title }}</a>
                                            <div class="price lh-22 fs-16">R{{ number_format($related->price, 2) }}</div>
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

        @endsection