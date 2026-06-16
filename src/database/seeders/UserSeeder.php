<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sembako.com'],
            [
                'name' => 'Admin Toko',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'ibu@sembako.com'],
            [
                'name' => 'ibi',
                'username' => 'ibu',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'phone' => '081234567891',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'bapak@sembako.com'],
            [
                'name' => 'bapak',
                'username' => 'bapak',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'phone' => '081234567892',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'kakak@sembako.com'],
            [
                'name' => 'Kakak',
                'username' => 'kakak',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'phone' => '081234567893',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'adek@sembako.com'],
            [
                'name' => 'adek',
                'username' => 'adek',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'phone' => '081234567894',
                'is_active' => true,
            ]
        );
    }
}