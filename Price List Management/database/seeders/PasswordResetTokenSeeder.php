<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PasswordResetTokenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('password_reset_tokens')->insert([
            'email' => 'john.ososs@ososs.com',
            'token' => Str::random(60), // you can use any random string generator
            'created_at' => now(),
        ]);
    }
}
