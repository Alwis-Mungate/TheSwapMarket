<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($search = $request->input('search')) {
            $query->whereAny(['title', 'description'], 'like', "%{$search}%");
        }

        if ($category = $request->input('category')) {
            $query->where('category_id', $category);
        }

        if ($minPrice = $request->input('min_price')) {
            $query->where('price', '>=', (float) $minPrice);
        }

        if ($maxPrice = $request->input('max_price')) {
            $query->where('price', '<=', (float) $maxPrice);
        }

        if ($location = $request->input('location')) {
            $query->where('location', $location);
        }

        $locations = Product::distinct()
            ->pluck('location')
            ->mapWithKeys(fn ($loc) => [$loc => ucwords(str_replace('_', ' ', $loc))])
            ->sort()
            ->toArray();

        return view('product.index', [
            'categories' => Category::all(),
            'locations' => $locations,
            'products' => $query->latest()->paginate(12),
        ]);
    }

    public function show(Product $product)
    {
        $reviews = Review::with('reviewer')
            ->whereHas('order', fn ($q) => $q->where('product_id', $product->id))
            ->latest()
            ->get();

        $avgRating = $reviews->isNotEmpty() ? round($reviews->avg('rating'), 1) : null;
        $reviewsCount = $reviews->count();

        $ratingBreakdown = collect(range(5, 1))->mapWithKeys(fn ($star) => [
            $star => $reviewsCount > 0
                ? round(($reviews->where('rating', $star)->count() / $reviewsCount) * 100)
                : 0,
        ]);

        $purchasedOrder = null;
        if (Auth::check()) {
            $purchasedOrder = $product->orders()
                ->where('buyer_id', Auth::id())
                ->where('status', OrderStatus::Completed)
                ->doesntHave('review')
                ->first();
        }

        return view('product.show', [
            'product' => $product,
            'relatedProducts' => Product::where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->latest()
                ->take(4)
                ->get(),
            'reviews' => $reviews,
            'avgRating' => $avgRating,
            'reviewsCount' => $reviewsCount,
            'ratingBreakdown' => $ratingBreakdown,
            'purchasedOrder' => $purchasedOrder,
        ]);
    }
}
