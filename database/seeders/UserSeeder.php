<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name'            => 'Administrador',
            'document_type'   => null,
            'document_number' => null,
            'email'           => 'admin@wiquiweb.com',
            'password'        => Hash::make('_&[2(*Rg\'U@37qZv/5'),
            'phone'           => null,
            'mobile'          => null,
        ]);

        $admin->assignRole('Administrador');
    }
}