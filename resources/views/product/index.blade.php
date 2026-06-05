@extends('layouts.front')
@section('content')
    <!-- start section -->
    <section class="top-space-margin half-section bg-gradient-very-light-gray">
        <div class="container">
            <div class="row align-items-center justify-content-center"
                data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 100, "easing": "easeOutQuad" }'>
                <div class="col-12 col-xl-8 col-lg-10 text-center position-relative page-title-extra-large">
                    <h1 class="alt-font fw-600 text-dark-gray mb-10px">{{ request('search') ? 'Search: '.request('search') : 'Shop' }}</h1>
                </div>
                <div class="col-12 breadcrumb breadcrumb-style-01 d-flex justify-content-center">
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li>{{ request('search') ? 'Search' : 'Shop' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->
    <!-- start section -->
    <section class="pt-0 ps-6 pe-6 lg-ps-2 lg-pe-2 sm-ps-0 sm-pe-0">
        <div class="container-fluid">
            <div class="row flex-row-reverse">
                <div class="col-xxl-10 col-lg-9 ps-5 md-ps-15px md-mb-60px">
                    <ul class="shop-modern shop-wrapper grid-loading grid grid-4col xl-grid-3col sm-grid-2col xs-grid-1col gutter-extra-large text-center"
                        data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 150, "easing": "easeOutQuad" }'>
                        <li class="grid-sizer"></li>
                        @forelse ($products as $product)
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
                                                        data-bs-toggle="tooltip" data-bs-placement="left" title="Quick shop"><i
                                                            class="feather icon-feather-eye fs-16"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="shop-footer text-center">
                                        <a href="{{ route('product.show', $product) }}"
                                            class="alt-font text-dark-gray fs-19 fw-500">{{ $product->title }}</a>
                                        <div class="price lh-22 fs-16">R{{ number_format($product->price, 2) }}</div>
                                        <div class="price lh-22 fs-16">{{ ucwords(str_replace('_', ' ', $product->location)) }}</div>

                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="grid-item col-12">
                                <p class="fs-18 text-dark-gray text-center mt-5">No products belongs to this category</p>
                            </li>
                        @endforelse
                    </ul>
                    <div class="w-100 d-flex mt-4 justify-content-center md-mt-30px">
                        {{ $products->links() }}
                    </div>
                </div>
                <div class="col-xxl-2 col-lg-3 shop-sidebar"
                    data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <form method="GET" action="{{ route('shop') }}">
                        <div class="mb-30px">
                            <span class="alt-font fw-500 fs-19 text-dark-gray d-block mb-10px">Filter by categories</span>
                            <ul class="shop-filter category-filter fs-16">
                                <li>
                                    <a href="{{ route('shop', request()->except('category')) }}">
                                        <span class="product-cb product-category-cb {{ !request('category') ? 'active' : '' }}"></span>All
                                    </a>
                                </li>
                                @foreach ($categories as $category)
                                    <li>
                                        <a href="{{ route('shop', array_merge(request()->except('category'), ['category' => $category->id])) }}">
                                            <span class="product-cb product-category-cb {{ request('category') == $category->id ? 'active' : '' }}"></span>{{ $category->name }}
                                        </a>
                                        <span class="item-qty">{{ $category->products->count() }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="mb-30px">
                            <span class="alt-font fw-500 fs-19 text-dark-gray d-block mb-10px">Filter by price</span>
                            <div class="d-flex gap-2 align-items-center">
                                <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}" class="form-control form-control-sm border-color-extra-medium-gray bg-transparent">
                                <span class="text-dark-gray">—</span>
                                <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}" class="form-control form-control-sm border-color-extra-medium-gray bg-transparent">
                            </div>
                            <button type="submit" class="btn btn-dark-gray btn-box-shadow btn-very-small mt-10px w-100">Apply</button>
                        </div>
                        <div class="mb-30px">
                            <span class="alt-font fw-500 fs-19 text-dark-gray d-block mb-10px">Filter by location</span>
                            <select name="location" class="form-select form-control-sm border-color-extra-medium-gray bg-transparent" onchange="this.form.submit()">
                                <option value="">All locations</option>
                                @foreach ($locations as $value => $label)
                                    <option value="{{ $value }}" {{ request('location') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- end section -->
@endsection
