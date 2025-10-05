<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Pro X',
                'base_price' => 1299.99,
                'description' => 'High-performance laptop for professionals.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Smartphone Ultra 5G',
                'base_price' => 899.99,
                'description' => 'Latest 5G smartphone with advanced features.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Wireless Headphones Max',
                'base_price' => 199.99,
                'description' => 'Noise-canceling wireless headphones with long battery life.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Gaming Monitor 4K',
                'base_price' => 499.99,
                'description' => 'High-refresh-rate 4K monitor for gaming enthusiasts.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('products')->insert($products);
    }
}
