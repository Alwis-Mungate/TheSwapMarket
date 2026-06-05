<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        $user = auth()->user();

        $ordersCount = Order::where('buyer_id', $user->id)->count();
        $recentOrders = Order::with('product')
            ->where('buyer_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('profile.show', compact('user', 'ordersCount', 'recentOrders'));
    }
}
