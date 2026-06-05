<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session()->get('cart', []);

        $products = [];
        $total = 0;

        if (! empty($cart)) {
            $productIds = collect($cart)->pluck('product_id');
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($cart as $item) {
                if (isset($products[$item['product_id']])) {
                    $total += $products[$item['product_id']]->price * $item['quantity'];
                }
            }
        }

        return view('cart.index', compact('cart', 'products', 'total'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $cart = session()->get('cart', []);

        $existingIndex = null;
        foreach ($cart as $index => $item) {
            if ($item['product_id'] === $product->id) {
                $existingIndex = $index;
                break;
            }
        }

        if ($existingIndex === null) {
            $cart[] = [
                'product_id' => $product->id,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', "{$product->title} added!");
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session()->get('cart', []);

        $cart = array_filter($cart, fn ($item) => $item['product_id'] !== $product->id);

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', "{$product->title} removed from cart.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $cart = session()->get('cart', []);

        foreach ($cart as $index => $item) {
            if ($item['product_id'] === $product->id) {
                break;
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }
}
