<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word,
            'base_price' => $this->faker->randomFloat(2, 5, 1000), // Matches 'base_price' column
            'description' => $this->faker->optional()->sentence, // Nullable description
        ];
    }
}
