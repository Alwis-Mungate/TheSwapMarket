<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('welcome', [
            'categories' => Category::all(),
            'products' => Product::latest()->take(10)->get(),
        ]);
    }
}
