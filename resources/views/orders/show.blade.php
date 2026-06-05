@extends('layouts.front')
@section('content')
<section class="top-space-margin half-section bg-gradient-very-light-gray">
    <div class="container">
        <div class="row align-items-center justify-content-center"
            data-anime='{ "el": "childs", "translateY": [-15, 0], "opacity": [0,1], "duration": 300, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
            <div class="col-12 col-xl-8 col-lg-10 text-center position-relative page-title-extra-large">
                <h1 class="alt-font fw-600 text-dark-gray mb-10px">Order #{{ $order->id }}</h1>
            </div>
            <div class="col-12 breadcrumb breadcrumb-style-01 d-flex justify-content-center">
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('orders.index') }}">My orders</a></li>
                    <li>Order #{{ $order->id }}</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="pt-0">
    <div class="container">
        <div class="row align-items-start">
            <div class="col-lg-8 pe-50px md-pe-15px md-mb-50px">
                <div class="bg-very-light-gray border-radius-6px p-50px xl-p-30px">
                    <div class="d-flex justify-content-between align-items-center mb-30px">
                        <span class="fs-26 alt-font fw-600 text-dark-gray">Order details</span>
                        <span class="badge bg-{{ $order->status->value === 'completed' ? 'success' : ($order->status->value === 'approved' ? 'info' : ($order->status->value === 'rejected' ? 'danger' : 'warning')) }} text-dark px-3 py-2 fs-14">
                            {{ ucfirst($order->status->value) }}
                        </span>
                    </div>

                    <table class="w-100 total-price-table">
                        <tbody>
                            <tr>
                                <th class="w-45 fw-600 text-dark-gray alt-font">Product</th>
                                <td>
                                    <a href="{{ route('product.show', $order->product) }}" class="text-dark-gray fw-500">{{ $order->product->title }}</a>
                                </td>
                            </tr>
                            <tr>
                                <th class="fw-600 text-dark-gray alt-font">Seller</th>
                                <td>{{ $order->seller->name }}</td>
                            </tr>
                            <tr>
                                <th class="fw-600 text-dark-gray alt-font">Quantity</th>
                                <td>{{ $order->quantity }}</td>
                            </tr>
                            <tr>
                                <th class="fw-600 text-dark-gray alt-font">Price per item</th>
                                <td>R{{ number_format($order->total_amount / $order->quantity, 2) }}</td>
                            </tr>
                            <tr class="total-amount">
                                <th class="fw-600 text-dark-gray alt-font">Total</th>
                                <td>
                                    <h6 class="d-block fw-700 mb-0 text-dark-gray alt-font">R{{ number_format($order->total_amount, 2) }}</h6>
                                </td>
                            </tr>
                            <tr>
                                <th class="fw-600 text-dark-gray alt-font">Delivery address</th>
                                <td>{{ $order->address }}</td>
                            </tr>
                            <tr>
                                <th class="fw-600 text-dark-gray alt-font">Order date</th>
                                <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if (! $order->review)
                    <div class="bg-very-light-gray border-radius-6px p-50px xl-p-30px mt-30px">
                        <span class="fs-20 alt-font fw-600 text-dark-gray mb-20px d-block">Leave a review</span>
                        <form action="{{ route('reviews.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <div class="mb-20px">
                                <label class="mb-10px fw-500">Rating <span class="text-red">*</span></label>
                                <select name="rating" class="form-select select-small border-radius-4px" required>
                                    <option value="">Select rating</option>
                                    <option value="5">5 - Excellent</option>
                                    <option value="4">4 - Good</option>
                                    <option value="3">3 - Average</option>
                                    <option value="2">2 - Poor</option>
                                    <option value="1">1 - Terrible</option>
                                </select>
                                @error('rating') <div class="text-red fs-14 mt-5px">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-20px">
                                <label class="mb-10px fw-500">Comment <span class="text-red">*</span></label>
                                <textarea name="comment" class="border-radius-4px form-control" rows="4" placeholder="Write your review..." required></textarea>
                                @error('comment') <div class="text-red fs-14 mt-5px">{{ $message }}</div> @enderror
                            </div>
                            <button type="submit" class="btn btn-dark-gray btn-small btn-round-edge">Submit review</button>
                        </form>
                    </div>
                @else
                    <div class="bg-very-light-gray border-radius-6px p-50px xl-p-30px mt-30px">
                        <span class="fs-20 alt-font fw-600 text-dark-gray mb-20px d-block">Your review</span>
                        <div class="mb-10px">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $order->review->rating ? '-fill' : '' }} text-golden-yellow fs-16"></i>
                            @endfor
                        </div>
                        <p>{{ $order->review->comment }}</p>
                    </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="bg-very-light-gray border-radius-6px p-50px xl-p-30px lg-p-25px">
                    <span class="fs-20 alt-font fw-600 text-dark-gray mb-15px d-block">Product</span>
                    <a href="{{ route('product.show', $order->product) }}">
                        <img src="{{ $order->product->image ? asset('storage/'.$order->product->image) : 'https://placehold.co/600x765' }}" alt="{{ $order->product->title }}" class="w-100 border-radius-4px mb-15px">
                    </a>
                    <a href="{{ route('product.show', $order->product) }}" class="alt-font text-dark-gray fs-17 fw-500">{{ $order->product->title }}</a>
                    <div class="price lh-22 fs-16 mt-5px">R{{ number_format($order->product->price, 2) }}</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
