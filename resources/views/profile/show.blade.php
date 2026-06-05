@extends('layouts.front')
@section('content')
<section class="top-space-margin half-section bg-gradient-very-light-gray">
    <div class="container">
        <div class="row align-items-center justify-content-center"
            data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
            <div class="col-12 col-xl-8 col-lg-10 text-center position-relative page-title-extra-large">
                <h1 class="alt-font fw-600 text-dark-gray mb-10px">My account</h1>
            </div>
            <div class="col-12 breadcrumb breadcrumb-style-01 d-flex justify-content-center">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li>My account</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pt-0">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="bg-very-light-gray border-radius-6px p-40px">
                    <div class="text-center mb-30px">
                        <div class="w-100px h-100px rounded-circle bg-dark-gray text-white d-flex align-items-center justify-content-center mx-auto mb-15px fs-32 fw-600 alt-font">
                            {{ $user->initials() }}
                        </div>
                        <h4 class="alt-font fw-600 text-dark-gray mb-5px">{{ $user->name }}</h4>
                        <p class="fs-15 mb-0">{{ $user->email }}</p>
                        <p class="fs-14 text-muted mb-0">Member since {{ $user->created_at->format('M Y') }}</p>
                    </div>
                    <div class="d-flex justify-content-around border-top border-color-extra-medium-gray pt-25px">
                        <div class="text-center">
                            <div class="fs-28 fw-700 text-dark-gray alt-font">{{ $ordersCount }}</div>
                            <div class="fs-14 text-muted">Orders</div>
                        </div>
                        <div class="text-center">
                            <div class="fs-28 fw-700 text-dark-gray alt-font">
                                <a href="{{ route('cart.index') }}" class="text-dark-gray">{{ session()->get('cart', collect()) ? count(session()->get('cart', [])) : 0 }}</a>
                            </div>
                            <div class="fs-14 text-muted">Cart items</div>
                        </div>
                    </div>
                    <div class="border-top border-color-extra-medium-gray mt-25px pt-25px">
                        <a href="{{ route('orders.index') }}" class="d-flex align-items-center justify-content-between text-dark-gray fw-500 py-8px">
                            <span><i class="feather icon-feather-package me-10px"></i>Order history</span>
                            <i class="feather icon-feather-chevron-right fs-16"></i>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="d-flex align-items-center justify-content-between text-dark-gray fw-500 py-8px">
                            <span><i class="feather icon-feather-settings me-10px"></i>Account settings</span>
                            <i class="feather icon-feather-chevron-right fs-16"></i>
                        </a>
                        <a href="{{ route('cart.index') }}" class="d-flex align-items-center justify-content-between text-dark-gray fw-500 py-8px">
                            <span><i class="feather icon-feather-shopping-bag me-10px"></i>Shopping cart</span>
                            <i class="feather icon-feather-chevron-right fs-16"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                @if ($recentOrders->isNotEmpty())
                    <h4 class="alt-font fw-600 text-dark-gray mb-20px">Recent orders</h4>
                    <div class="table-responsive">
                        <table class="table cart-products">
                            <thead>
                                <tr>
                                    <th scope="col" class="alt-font fw-600">Product</th>
                                    <th scope="col" class="alt-font fw-600">Total</th>
                                    <th scope="col" class="alt-font fw-600">Status</th>
                                    <th scope="col" class="alt-font fw-600">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentOrders as $order)
                                    <tr>
                                        <td class="product-name">
                                            <a href="{{ route('orders.show', $order) }}" class="text-dark-gray fw-500 d-block lh-initial">{{ $order->product->title }}</a>
                                        </td>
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
                    @if ($ordersCount > 5)
                        <div class="mt-3 text-end">
                            <a href="{{ route('orders.index') }}" class="btn btn-dark-gray btn-small btn-round-edge">View all orders</a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-5 bg-very-light-gray border-radius-6px">
                        <h4 class="alt-font text-dark-gray fw-500">No orders yet</h4>
                        <p class="text-muted">Start shopping to see your orders here.</p>
                        <a href="{{ route('shop') }}" class="btn btn-dark-gray btn-small btn-round-edge">Start shopping</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
