<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Clothing', 'description' => 'Tops, bottoms, dresses and more', 'sort_order' => 1],
            ['name' => 'Shoes', 'description' => 'Sneakers, heels, boots and sandals', 'sort_order' => 2],
            ['name' => 'Accessories', 'description' => 'Bags, jewellery, belts and hats', 'sort_order' => 3],
            ['name' => 'Electronics', 'description' => 'Phones, laptops, gadgets and more', 'sort_order' => 4],
            ['name' => 'Home & Living', 'description' => 'Furniture, decor and kitchenware', 'sort_order' => 5],
            ['name' => 'Beauty', 'description' => 'Skincare, makeup and fragrances', 'sort_order' => 6],
            ['name' => 'Sports & Outdoors', 'description' => 'Gym gear, camping and fitness', 'sort_order' => 7],
            ['name' => 'Books & Media', 'description' => 'Books, music and movies', 'sort_order' => 8],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
