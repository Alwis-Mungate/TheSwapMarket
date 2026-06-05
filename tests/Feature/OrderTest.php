<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

test('guests cannot access order history', function () {
    $this->get(route('orders.index'))->assertRedirect(route('login'));
});

test('guests cannot access checkout', function () {
    $this->get(route('checkout.create'))->assertRedirect(route('login'));
    $this->post(route('checkout.store'))->assertRedirect(route('login'));
});

test('authenticated user can view empty order history', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get(route('orders.index'))->assertOk()->assertSee('No orders yet');
});

test('authenticated user can place an order', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $product = Product::factory()->create(['user_id' => $seller->id, 'price' => 100.00]);

    $this->actingAs($buyer);

    $this->post(route('checkout.add', $product));
    $this->post(route('checkout.store'))->assertRedirect(route('orders.index'));

    $this->assertDatabaseHas('orders', [
        'buyer_id' => $buyer->id,
        'seller_id' => $seller->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'total_amount' => 100.00,
        'status' => 'pending',
    ]);
});

test('cart is cleared after placing order', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $product = Product::factory()->create(['user_id' => $seller->id]);

    $this->actingAs($buyer);

    $this->post(route('checkout.add', $product));
    $this->post(route('checkout.store'));

    $this->get(route('cart.index'))->assertSee('Your cart is empty');
});

test('empty cart redirects from checkout', function () {
    $buyer = User::factory()->create();

    $this->actingAs($buyer);

    $this->get(route('checkout.create'));
    $this->post(route('checkout.store'))->assertRedirect(route('cart.index'));
});

test('user can see their placed orders', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $product = Product::factory()->create(['user_id' => $seller->id]);

    $this->actingAs($buyer);

    $this->post(route('checkout.add', $product));
    $this->post(route('checkout.store'));

    $this->get(route('orders.index'))
        ->assertOk()
        ->assertSee($product->title);
});

test('user cannot view another users order detail', function () {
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

    $this->get(route('orders.show', $order))->assertForbidden();
});

test('order owner can view order detail', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $product = Product::factory()->create(['user_id' => $seller->id]);

    $order = Order::factory()->create([
        'buyer_id' => $buyer->id,
        'seller_id' => $seller->id,
        'product_id' => $product->id,
    ]);

    $this->actingAs($buyer);

    $this->get(route('orders.show', $order))->assertOk()->assertSee($product->title);
});
