@extends('layouts.front')
@section('content')
<section class="top-space-margin half-section bg-gradient-very-light-gray">
    <div class="container">
        <div class="row align-items-center justify-content-center"
            data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
            <div class="col-12 col-xl-8 col-lg-10 text-center position-relative page-title-extra-large">
                <h1 class="alt-font fw-600 text-dark-gray mb-10px">My orders</h1>
            </div>
            <div class="col-12 breadcrumb breadcrumb-style-01 d-flex justify-content-center">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>My orders</li>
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

        @if ($orders->isEmpty())
            <div class="text-center py-5">
                <h4 class="alt-font text-dark-gray fw-500">No orders yet</h4>
                <a href="{{ route('shop') }}" class="btn btn-dark-gray btn-small btn-round-edge mt-3">Start shopping</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table cart-products">
                    <thead>
                        <tr>
                            <th scope="col" class="alt-font fw-600">Order</th>
                            <th scope="col" class="alt-font fw-600">Product</th>
                            <th scope="col" class="alt-font fw-600">Quantity</th>
                            <th scope="col" class="alt-font fw-600">Total</th>
                            <th scope="col" class="alt-font fw-600">Status</th>
                            <th scope="col" class="alt-font fw-600">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="product-name">
                                    <a href="{{ route('orders.show', $order) }}" class="text-dark-gray fw-500">#{{ $order->id }}</a>
                                </td>
                                <td class="product-name">
                                    <a href="{{ route('product.show', $order->product) }}" class="text-dark-gray fw-500 d-block lh-initial">{{ $order->product->title }}</a>
                                    <span class="fs-14 text-muted">Sold by {{ $order->seller->name }}</span>
                                </td>
                                <td class="product-quantity">{{ $order->quantity }}</td>
                                <td class="product-subtotal">R{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status->value === 'completed' ? 'success' : ($order->status->value === 'approved' ? 'info' : ($order->status->value === 'rejected' ? 'danger' : 'warning')) }} text-dark px-3 py-2">
                                        {{ ucfirst($order->status->value) }}
                                    </span>
                                </td>
                                <td class="product-price">{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
