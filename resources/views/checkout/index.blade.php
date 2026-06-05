@extends('layouts.front')
@section('content')
<section class="top-space-margin half-section bg-gradient-very-light-gray">
    <div class="container">
        <div class="row align-items-center justify-content-center"
            data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
            <div class="col-12 col-xl-8 col-lg-10 text-center position-relative page-title-extra-large">
                <h1 class="alt-font fw-600 text-dark-gray mb-10px">Checkout</h1>
            </div>
            <div class="col-12 breadcrumb breadcrumb-style-01 d-flex justify-content-center">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('cart.index') }}">Cart</a></li>
                    <li>Checkout</li>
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

        <div class="row align-items-start">
            <div class="col-lg-7 pe-50px md-pe-15px md-mb-50px xs-mb-35px">
                <span class="fs-26 alt-font fw-600 text-dark-gray mb-20px d-block">Order summary</span>

                <table class="table cart-products">
                    <thead>
                        <tr>
                            <th scope="col" class="alt-font fw-600">Product</th>
                            <th scope="col" class="alt-font fw-600">Price</th>
                            <th scope="col" class="alt-font fw-600">Quantity</th>
                            <th scope="col" class="alt-font fw-600">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart as $item)
                            @php $product = $products[$item['product_id']] ?? null; @endphp
                            @if ($product)
                                <tr>
                                    <td class="product-name">
                                        <a href="{{ route('product.show', $product) }}" class="text-dark-gray fw-500 d-block lh-initial">{{ $product->title }}</a>
                                    </td>
                                    <td class="product-price">R{{ number_format($product->price, 2) }}</td>
                                    <td class="product-quantity">{{ $item['quantity'] }}</td>
                                    <td class="product-subtotal">R{{ number_format($product->price * $item['quantity'], 2) }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="col-lg-5">
                <div class="bg-very-light-gray border-radius-6px p-50px lg-p-25px your-order-box">
                    <span class="fs-26 alt-font fw-600 text-dark-gray mb-5px d-block">Your order</span>
                    <table class="w-100 total-price-table your-order-table">
                        <tbody>
                            @foreach ($cart as $item)
                                @php $product = $products[$item['product_id']] ?? null; @endphp
                                @if ($product)
                                    <tr class="product">
                                        <td class="product-thumbnail">
                                            <a href="{{ route('product.show', $product) }}" class="text-dark-gray fw-500 d-block lh-initial">{{ $product->title }} x {{ $item['quantity'] }}</a>
                                        </td>
                                        <td class="product-price">R{{ number_format($product->price * $item['quantity'], 2) }}</td>
                                    </tr>
                                @endif
                            @endforeach
                            <tr>
                                <th class="w-50 fw-600 text-dark-gray alt-font">Subtotal</th>
                                <td class="text-dark-gray fw-600">R{{ number_format($total, 2) }}</td>
                            </tr>
                            <tr class="total-amount">
                                <th class="fw-600 text-dark-gray alt-font">Total</th>
                                <td>
                                    <h6 class="d-block fw-700 mb-0 text-dark-gray alt-font">R{{ number_format($total, 2) }}</h6>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf

                        <div class="mb-20px">
                            <label class="mb-10px fw-500">Delivery address <span class="text-red">*</span></label>
                            <textarea name="address" rows="3" class="form-control border-radius-4px" placeholder="Enter your full delivery address..." required>{{ old('address') }}</textarea>
                            @error('address') <div class="text-red fs-14 mt-5px">{{ $message }}</div> @enderror
                        </div>

                        <div class="position-relative terms-condition-box text-start d-flex align-items-center mt-20px">
                            <label>
                                <input type="checkbox" name="terms" value="1" class="check-box align-middle" required>
                                <span class="box fs-14 lh-28">I agree to the <a href="#" class="text-decoration-line-bottom text-dark-gray fw-500">terms and conditions</a>.</span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-dark-gray btn-large btn-switch-text btn-round-edge btn-box-shadow w-100 mt-30px">
                            <span>
                                <span class="btn-double-text" data-text="Place order">Place order</span>
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
