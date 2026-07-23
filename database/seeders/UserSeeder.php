<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@portal.com',
            'password' => Hash::make('password'),
            'role' => 'administrator',
        ]);

        User::create([
            'name' => 'Tim Humas',
            'email' => 'humas@portal.com',
            'password' => Hash::make('password'),
            'role' => 'humas',
        ]);

        User::create([
            'name' => 'Pimpinan',
            'email' => 'pimpinan@portal.com',
            'password' => Hash::make('password'),
            'role' => 'pimpinan',
        ]);
    }
}