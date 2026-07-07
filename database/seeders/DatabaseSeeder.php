<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat / Memperbarui Akun Admin Utama
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Gudang',
                'password' => bcrypt('password123'),
                'role' => 'admin',
            ]
        );

        // 2. Membuat / Memperbarui Akun Staff Gudang
        User::updateOrCreate(
            ['email' => 'staff@gmail.com'],
            [
                'name' => 'Staff Gudang',
                'password' => bcrypt('staff123'),
                'role' => 'staff',
            ]
        );
    }
}