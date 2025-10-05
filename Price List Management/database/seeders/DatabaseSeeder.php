<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\PasswordResetTokenSeeder;

use Database\Seeders\CountrySeeder;
use Database\Seeders\CurrencySeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\PriceListSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(PasswordResetTokenSeeder::class);
        
        $this->call(CountrySeeder::class);
        $this->call(CurrencySeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(PriceListSeeder::class);
    }
}
