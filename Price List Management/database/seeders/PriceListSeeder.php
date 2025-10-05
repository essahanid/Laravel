<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PriceListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have products, countries, and currencies before seeding price lists
        $productIds = DB::table('products')->pluck('id')->toArray();
        $countryCodes = DB::table('countries')->pluck('code')->toArray();
        $currencyCodes = DB::table('currencies')->pluck('code')->toArray();

        if (empty($productIds)) {
            $this->command->warn('No products found. Skipping price list seeding.');
            return;
        }

        $priceLists = [
            [
                'product_id' => $productIds[array_rand($productIds)],
                'country_code' => $countryCodes[array_rand($countryCodes)],
                'currency_code' => $currencyCodes[array_rand($currencyCodes)],
                'price' => 1200.00,
                'start_date' => Carbon::now()->subDays(10),
                'end_date' => Carbon::now()->addDays(30),
                'priority' => 1,
            ],
            [
                'product_id' => $productIds[array_rand($productIds)],
                'country_code' => $countryCodes[array_rand($countryCodes)],
                'currency_code' => $currencyCodes[array_rand($currencyCodes)],
                'price' => 950.00,
                'start_date' => Carbon::now()->subDays(5),
                'end_date' => Carbon::now()->addDays(20),
                'priority' => 2,
            ],
            [
                'product_id' => $productIds[array_rand($productIds)],
                'country_code' => null, // Global price (no country restriction)
                'currency_code' => 'USD',
                'price' => 1000.00,
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()->addDays(60),
                'priority' => 0,
            ],
        ];

        DB::table('price_lists')->insert($priceLists);
    }
}
