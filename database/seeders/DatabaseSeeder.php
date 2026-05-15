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
        // 🔑 CREATE THE MASTER ADMIN PROFILE
        User::firstOrCreate(
            ['email' => 'admin@nexuslearn.com'], // Checks if this email already exists
            [
                'name' => 'System Administrator',
                'password' => Hash::make('admin1234'), // Choose a secure password for your presentation
                'role' => 'admin',                     // Sets their authority level
                'status' => 'approved',                 // Ensures they bypass the pending lock
            ]
        );

        // 📝 OPTIONAL: Create a couple of pending student accounts so your table isn't empty!
        User::firstOrCreate(
            ['email' => 'alex@example.com'],
            [
                'name' => 'Alex Jones',
                'password' => Hash::make('student123'),
                'role' => 'student',
                'status' => 'pending',
            ]
        );

        User::firstOrCreate(
            ['email' => 'sarah@example.com'],
            [
                'name' => 'Sarah Connor',
                'password' => Hash::make('student123'),
                'role' => 'student',
                'status' => 'pending',
            ]
        );
    }
}