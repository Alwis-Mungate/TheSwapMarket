<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function addDirect(Product $product): RedirectResponse
    {
        session()->put('cart', [
            ['product_id' => $product->id, 'quantity' => 1],
        ]);

        return redirect()->route('checkout.create');
    }

    public function index(): View
    {
        $orders = Order::with('product', 'seller')
            ->where('buyer_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        if ($order->buyer_id !== auth()->id()) {
            abort(403);
        }

        $order->load('product', 'seller', 'review');

        return view('orders.show', compact('order'));
    }

    public function create(): View
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return view('cart.index', [
                'cart' => [],
                'products' => collect(),
                'total' => 0,
                'error' => 'Your cart is empty.',
            ]);
        }

        $productIds = collect($cart)->pluck('product_id');
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $total = 0;
        foreach ($cart as $item) {
            if (isset($products[$item['product_id']])) {
                $total += $products[$item['product_id']]->price * $item['quantity'];
            }
        }

        return view('checkout.index', compact('cart', 'products', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'address' => ['required', 'string', 'max:500'],
        ]);

        $productIds = collect($cart)->pluck('product_id');
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        DB::transaction(function () use ($cart, $products, $validated) {
            foreach ($cart as $item) {
                $product = $products[$item['product_id']] ?? null;

                if (! $product) {
                    continue;
                }

                Order::create([
                    'buyer_id' => auth()->id(),
                    'seller_id' => $product->user_id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'total_amount' => $product->price * $item['quantity'],
                    'address' => $validated['address'],
                    'status' => OrderStatus::Pending,
                ]);
            }
        });

        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
    }
}
