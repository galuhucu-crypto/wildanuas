<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Gudang
        User::create([
            'name' => 'Admin Gudang',
            'email' => 'admin@gudang.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Akun Staf Gudang
        User::create([
            'name' => 'Staf Gudang',
            'email' => 'staf@gudang.com',
            'password' => Hash::make('password123'),
            'role' => 'staf',
        ]);
    }
}