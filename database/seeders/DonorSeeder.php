<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DonorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Donor 1
        User::create([
            'name' => 'John Doe',
            'email' => 'donor1@example.com',
            'password' => Hash::make('password123'),
            'role' => 'donor',
            'phone' => '9876543210',
            'status' => 'active',
        ]);

        // Donor 2
        User::create([
            'name' => 'Jane Smith',
            'email' => 'donor2@example.com',
            'password' => Hash::make('password123'),
            'role' => 'donor',
            'phone' => '8765432109',
            'status' => 'active',
        ]);

        // Donor 3
        User::create([
            'name' => 'Alice Johnson',
            'email' => 'donor3@example.com',
            'password' => Hash::make('password123'),
            'role' => 'donor',
            'phone' => '7654321098',
            'status' => 'active',
        ]);

        // NGO User
        $ngo = User::create([
            'name' => 'Helping Hands NGO',
            'email' => 'ngo@example.com',
            'password' => Hash::make('password123'),
            'role' => 'ngo',
            'phone' => '1234567890',
            'status' => 'active',
        ]);
        
        // Admin User
         User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '1122334455',
            'status' => 'active',
        ]);
    }
}
