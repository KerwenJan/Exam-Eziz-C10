<?php

namespace Database\Factories;

use App\Models\Food;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Food>
 */
class FoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $category = \App\Models\Category::inRandomOrder()->first();
        $restourant = \App\Models\Restourant::inRandomOrder()->first();

        return [
            'category_id' => $category->id,
            'restourant_id' => $restourant->id,
            'name' => fake()->words(2,true),
            'price' => fake()->numberBetween(1,100),
            'code' => fake()->bothify('FOOD-###'),
            'like_count' => fake()->numberBetween(1,500),
        ];
    }
}
