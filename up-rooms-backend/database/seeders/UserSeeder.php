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
            'name' => 'Colette SOSSOU',
            'nom' => 'Colette SOSSOU',
            'email' => 'c.sossou@univ-parakou.bj',
            'password' => Hash::make('parakou2025'),
            'role' => 'chef',
        ]);

        User::create([
            'name' => 'Admin UP',
            'nom' => 'Admin UP',
            'email' => 'admin@univ-parakou.bj',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}