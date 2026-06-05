<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $sellerOne = User::where('email', 'seller@gmail.com')->first() ?? User::factory()->create([
            'name' => 'John Seller',
            'email' => 'seller@gmail.com',
            'role' => 'seller',
            'password' => Hash::make('password'),
            'phone' => '0123456789',
        ]);

        $sellerTwo = User::where('email', 'seller2@gmail.com')->first() ?? User::factory()->create([
            'name' => 'Brighton Seller',
            'email' => 'seller2@gmail.com',
            'role' => 'seller',
            'password' => Hash::make('password'),
            'phone' => '0123456782',
        ]);

        $categories = Category::all()->keyBy('name');

        $products = [
            [
                'title' => 'Iphone 11',
                'description' => 'Iphone 11 is good 5 years old',
                'price' => 12000.00,
                'condition' => 'fair',
                'category' => 'Accessories',
                'location' => 'johannesburg',
                'image' => '01KT9TXVC1BV0PR2FZE92PS7KV.jpg',
                'user_id' => $sellerOne->id,
            ],
            [
                'title' => 'Samsung s26',
                'description' => 'Samsung good',
                'price' => 1200.00,
                'condition' => 'good',
                'category' => 'Electronics',
                'location' => 'johannesburg',
                'image' => '01KT9VPDT6F6XZSG04A4JS298T.webp',
                'user_id' => $sellerTwo->id,
            ],
            [
                'title' => 'Laptop',
                'description' => 'Good condition refurbished',
                'price' => 8000.00,
                'condition' => 'good',
                'category' => 'Electronics',
                'location' => 'soweto',
                'image' => '01KT9VRX3TN7YD4HQVBEX64VND.webp',
                'user_id' => $sellerTwo->id,
            ],
            [
                'title' => 'HP Pro Printer',
                'description' => 'm 1005 Printer',
                'price' => 3000.00,
                'condition' => 'like_new',
                'category' => 'Electronics',
                'location' => 'kempton_park',
                'image' => '01KT9VVEJCGK1W04JAVJARN12Y.avif',
                'user_id' => $sellerOne->id,
            ],
        ];

        foreach ($products as $product) {
            Product::create([
                'user_id' => $product['user_id'],
                'category_id' => $categories->get($product['category'])->id,
                'title' => $product['title'],
                'description' => $product['description'],
                'price' => $product['price'],
                'condition' => $product['condition'],
                'location' => $product['location'],
                'image' => $product['image'],
                'status' => 'active',
            ]);
        }
    }
}
