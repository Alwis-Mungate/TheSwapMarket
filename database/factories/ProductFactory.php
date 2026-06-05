<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => fake()->words(3, true),
            'description' => fake()->sentences(3, true),
            'price' => fake()->randomFloat(2, 1, 9999),
            'condition' => fake()->randomElement(['new', 'like_new', 'good', 'fair', 'poor']),
            'image' => null,
            'location' => fake()->randomElement(['johannesburg', 'cape_town', 'durban', 'pretoria', 'soweto', 'kempton_park', 'mbombela', 'polokwane', 'bloemfontein']),
            'status' => 'active',
        ];
    }

    public function sold(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sold',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    public function withImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'image' => 'products/'.fake()->uuid().'.jpg',
        ]);
    }
}
