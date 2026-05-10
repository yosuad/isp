<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => '50 Megas',  'speed' => '50'],
            ['name' => '100 Megas', 'speed' => '100'],
            ['name' => 'Otro',      'speed' => null],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}