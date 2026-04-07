<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class VolunteerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $volunteers = [
            ['name' => 'Volunteer Bob', 'email' => 'vol1@example.com', 'city' => 'New York'],
            ['name' => 'Volunteer Sarah', 'email' => 'vol2@example.com', 'city' => 'Chicago'],
            ['name' => 'Volunteer Mike', 'email' => 'vol3@example.com', 'city' => 'San Francisco'],
        ];

        foreach ($volunteers as $vol) {
            User::create([
                'name' => $vol['name'],
                'email' => $vol['email'],
                'password' => Hash::make('password123'),
                'role' => 'volunteer',
                'phone' => '5551234567',
                'status' => 'active',
            ]);
        }
    }
}
