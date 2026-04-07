<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class, // Creates Strict Admins
            DonorSeeder::class, // Creates Users 
            VolunteerSeeder::class, 
            NgoProfileSeeder::class, 
            DonationSeeder::class, 
            ContactMessageSeeder::class,
            VolunteerMockDataSeeder::class,
        ]);
    }
}
