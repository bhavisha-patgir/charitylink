<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\NgoProfile;

class NgoProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ngos = User::where('role', 'ngo')->get();

        foreach ($ngos as $ngo) {
            NgoProfile::create([
                'user_id' => $ngo->id,
                'organization_name' => 'Helping Hands Foundation',
                'registration_number' => 'REG-' . rand(1000, 9999),
                'contact_person' => 'Director Smith',
                'phone' => $ngo->phone,
                'city' => 'New York',
                'address' => '456 Charity Lane, NY',
                'service_areas' => 'Manhattan, Brooklyn, Queens',
            ]);
        }
    }
}
