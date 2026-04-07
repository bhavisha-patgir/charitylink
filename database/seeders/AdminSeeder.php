<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'admin@charitylink.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'phone' => '9998887777',
                'status' => 'active',
            ]
        );
        
        // Optional: Another admin
        Admin::firstOrCreate(
            ['email' => 'manager@charitylink.com'],
            [
                'name' => 'System Manager',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
