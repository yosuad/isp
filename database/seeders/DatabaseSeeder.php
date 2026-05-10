<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(\Database\Seeders\RoleAndPermissionsSeeder::class);
        $this->call(\Database\Seeders\UserSeeder::class);
        $this->call(\Database\Seeders\ServicesSeeder::class);
        $this->call(\Database\Seeders\ServicePricesSeeder::class);
        $this->call(\Database\Seeders\TechnicianSeeder::class);
    }
}
