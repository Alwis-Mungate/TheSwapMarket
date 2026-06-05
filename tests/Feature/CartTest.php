<?php

use App\Models\Product;
use App\Models\User;

test('guests cannot access cart', function () {
    $this->get(route('cart.index'))->assertRedirect(route('login'));
});

test('authenticated user can view empty cart', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get(route('cart.index'))->assertOk()->assertSee('Your cart is empty');
});

test('authenticated user can order now and go to checkout', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $this->actingAs($user);

    $this->post(route('checkout.add', $product))->assertRedirect(route('checkout.create'));

    $this->get(route('cart.index'))->assertSee($product->title);
});

test('authenticated user can remove product from cart', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $this->actingAs($user);

    $this->post(route('cart.add', $product));
    $this->post(route('cart.remove', $product));

    $this->get(route('cart.index'))->assertSee('Your cart is empty');
});

test('authenticated user can update cart quantity', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $this->actingAs($user);

    $this->post(route('cart.add', $product));
    $this->post(route('cart.update', $product), ['quantity' => 3]);

    $this->get(route('cart.index'))->assertOk();
});

test('guests cannot add to cart', function () {
    $product = Product::factory()->create();

    $this->post(route('cart.add', $product))->assertRedirect(route('login'));
});
