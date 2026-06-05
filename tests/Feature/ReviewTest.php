<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

test('guests cannot submit a review', function () {
    $this->post(route('reviews.store'), [
        'order_id' => 1,
        'rating' => 5,
        'comment' => 'Great!',
    ])->assertRedirect(route('login'));
});

test('user can submit a review on their order', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $product = Product::factory()->create(['user_id' => $seller->id]);

    $order = Order::factory()->create([
        'buyer_id' => $buyer->id,
        'seller_id' => $seller->id,
        'product_id' => $product->id,
    ]);

    $this->actingAs($buyer);

    $this->post(route('reviews.store'), [
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Excellent product!',
    ])->assertRedirect();

    $this->assertDatabaseHas('reviews', [
        'order_id' => $order->id,
        'reviewer_id' => $buyer->id,
        'seller_id' => $seller->id,
        'rating' => 5,
        'comment' => 'Excellent product!',
    ]);
});

test('user cannot submit review on someone elses order', function () {
    $seller = User::factory()->create();
    $buyer1 = User::factory()->create();
    $buyer2 = User::factory()->create();
    $product = Product::factory()->create(['user_id' => $seller->id]);

    $order = Order::factory()->create([
        'buyer_id' => $buyer1->id,
        'seller_id' => $seller->id,
        'product_id' => $product->id,
    ]);

    $this->actingAs($buyer2);

    $this->post(route('reviews.store'), [
        'order_id' => $order->id,
        'rating' => 5,
        'comment' => 'Nice!',
    ])->assertForbidden();
});

test('review requires valid data', function () {
    $buyer = User::factory()->create();

    $this->actingAs($buyer);

    $this->post(route('reviews.store'), [
        'order_id' => null,
        'rating' => 6,
        'comment' => '',
    ])->assertSessionHasErrors(['order_id', 'rating', 'comment']);
});
