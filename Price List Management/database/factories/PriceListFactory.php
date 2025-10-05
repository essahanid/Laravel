<?php

namespace Database\Factories;

use App\Models\PriceList;
use App\Models\Product;
use App\Models\Country;
use App\Models\Currency;
use Illuminate\Database\Eloquent\Factories\Factory;

class PriceListFactory extends Factory
{
    protected $model = PriceList::class;

    public function definition()
    {
        return [
            'product_id' => Product::factory(), // Ensures a product is created
            'country_code' => Country::factory()->create()->code, // Ensures a country exists (nullable)
            'currency_code' => Currency::factory()->create()->code, // Ensures a currency exists (nullable)
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'start_date' => $this->faker->date(),
            'end_date' => $this->faker->date(),
            'priority' => $this->faker->numberBetween(1, 10),
        ];
    }
}
