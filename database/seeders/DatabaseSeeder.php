<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo tài khoản Admin (chỉ tạo nếu chưa có)
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Tạo tài khoản Sinh viên (chỉ tạo nếu chưa có)
        User::firstOrCreate(
            ['email' => 'sv1@example.com'],
            [
                'name' => 'Sinh viên 1',
                'password' => Hash::make('123456'),
                'role' => 'student',
            ]
        );
    }
}
