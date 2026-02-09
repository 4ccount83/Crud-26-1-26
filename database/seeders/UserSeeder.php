<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone_number' => '+1234567890',
            'address' => '123 Admin Street',
            'gender' => 'male',
            'city' => 'New York',
            'country' => 'USA',
        ]);

        // Create Member
        User::create([
            'name' => 'Member User',
            'email' => 'member@example.com',
            'password' => Hash::make('password'),
            'role' => 'member',
            'phone_number' => '+0987654321',
            'address' => '456 Member Avenue',
            'gender' => 'female',
            'city' => 'Los Angeles',
            'country' => 'USA',
        ]);

        // Create Guest
        User::create([
            'name' => 'Guest User',
            'email' => 'guest@example.com',
            'password' => Hash::make('password'),
            'role' => 'guest',
        ]);
    }
}