<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@evnfield.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Test Organizer',
            'email' => 'organizer@evnfield.com',
            'password' => Hash::make('password'),
            'role' => 'organizer',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Test Attendee',
            'email' => 'attendee@evnfield.com',
            'password' => Hash::make('password'),
            'role' => 'attendee',
            'email_verified_at' => now(),
        ]);
    }
}
