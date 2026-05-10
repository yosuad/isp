<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TechnicianSeeder extends Seeder
{
    public function run(): void
    {
        $technicians = [
            ['name' => 'Carlos Pérez',    'email' => 'carlos@cablenet.com'],
            ['name' => 'Ana Rodríguez',   'email' => 'ana@cablenet.com'],
            ['name' => 'Julián Torres',   'email' => 'julian@cablenet.com'],
            ['name' => 'María Gómez',     'email' => 'maria@cablenet.com'],
        ];

        foreach ($technicians as $tech) {
            $user = User::create([
                'name'     => $tech['name'],
                'email'    => $tech['email'],
                'password' => Hash::make('password123'),
            ]);

            $user->assignRole('Técnico');
        }
    }
}