@extends('layouts.front')
@section('content')
<section class="top-space-margin half-section bg-gradient-very-light-gray">
    <div class="container">
        <div class="row align-items-center justify-content-center"
            data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
            <div class="col-12 col-xl-8 col-lg-10 text-center position-relative page-title-extra-large">
                <h1 class="alt-font fw-600 text-dark-gray mb-10px">Shopping cart</h1>
            </div>
            <div class="col-12 breadcrumb breadcrumb-style-01 d-flex justify-content-center">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>Shopping cart</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pt-0">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif

        @if (empty($cart))
            <div class="text-center py-5">
                <h4 class="alt-font text-dark-gray fw-500">Your cart is empty</h4>
                <a href="{{ route('shop') }}" class="btn btn-dark-gray btn-small btn-round-edge mt-3">Continue shopping</a>
            </div>
        @else
            <div class="row align-items-start">
                <div class="col-lg-8 pe-50px md-pe-15px md-mb-50px xs-mb-35px">
                    <table class="table cart-products">
                        <thead>
                            <tr>
                                <th scope="col"></th>
                                <th scope="col" class="alt-font fw-600">Product</th>
                                <th scope="col"></th>
                                <th scope="col" class="alt-font fw-600">Price</th>
                                <th scope="col" class="alt-font fw-600">Qty</th>
                                <th scope="col" class="alt-font fw-600">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cart as $item)
                                @php $product = $products[$item['product_id']] ?? null; @endphp
                                @if ($product)
                                    <tr>
                                        <td class="product-remove">
                                            <form action="{{ route('cart.remove', $product) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="fs-20 fw-500 bg-transparent border-0">&times;</button>
                                            </form>
                                        </td>
                                        <td class="product-thumbnail">
                                            <a href="{{ route('product.show', $product) }}">
                                                <img class="cart-product-image" src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/600x765' }}" alt="{{ $product->title }}">
                                            </a>
                                        </td>
                                        <td class="product-name">
                                            <a href="{{ route('product.show', $product) }}" class="text-dark-gray fw-500 d-block lh-initial">{{ $product->title }}</a>
                                        </td>
                                        <td class="product-price" data-title="Price">R{{ number_format($product->price, 2) }}</td>
                                        <td class="product-quantity" data-title="Quantity">1</td>
                                        <td class="product-subtotal" data-title="Total">R{{ number_format($product->price * $item['quantity'], 2) }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-4">
                    <div class="bg-very-light-gray border-radius-6px p-50px xl-p-30px lg-p-25px">
                        <span class="fs-26 alt-font fw-600 text-dark-gray mb-5px d-block">Cart totals</span>
                        <table class="w-100 total-price-table">
                            <tbody>
                                <tr>
                                    <th class="w-45 fw-600 text-dark-gray alt-font">Subtotal</th>
                                    <td class="text-dark-gray fw-600">R{{ number_format($total, 2) }}</td>
                                </tr>
                                <tr class="total-amount">
                                    <th class="fw-600 text-dark-gray alt-font">Total</th>
                                    <td data-title="Total">
                                        <h6 class="d-block fw-700 mb-0 text-dark-gray alt-font">R{{ number_format($total, 2) }}</h6>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <a href="{{ route('checkout.create') }}" class="btn btn-dark-gray btn-large btn-switch-text btn-round-edge btn-box-shadow w-100 mt-30px">
                            <span>
                                <span class="btn-double-text" data-text="Proceed to checkout">Proceed to checkout</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
