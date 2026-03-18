<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@smartecotourism.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'roles' => ['admin'],
                'phone' => '081234567890',
                'address' => 'Painan, Pesisir Selatan, Sumatera Barat',
            ]
        );

        // Create Sample Tourist User
        User::updateOrCreate(
            ['email' => 'tourist@example.com'],
            [
                'name' => 'Tourist Demo',
                'password' => Hash::make('password123'),
                'roles' => ['tourist'],
                'phone' => '081234567891',
            ]
        );

        // Create Sample Stakeholder User
        User::updateOrCreate(
            ['email' => 'stakeholder@example.com'],
            [
                'name' => 'Stakeholder Demo',
                'password' => Hash::make('password123'),
                'roles' => ['stakeholder'],
                'phone' => '081234567892',
            ]
        );
    }
}