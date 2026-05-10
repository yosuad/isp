<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicePricesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('service_prices')->insert([
            ['service_id' => 1, 'price' => 66000.00, 'created_at' => now(), 'updated_at' => now()],
            ['service_id' => 2, 'price' => 90000.00, 'created_at' => now(), 'updated_at' => now()],
            ['service_id' => 3, 'price' => 0.00,     'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}