<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donation;
use App\Models\User;

class DonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $donors = User::where('role', 'donor')->get();

        if ($donors->isEmpty()) {
            return;
        }

        // Expanded Donation List
        $donations = [
            // Safe/Approved
            ['type' => 'food', 'qty' => 50, 'city' => 'New York', 'desc' => 'Fresh apples, organic, exp in 5 days.', 'status' => 'approved', 'donor' => $donors->random()],
            ['type' => 'food', 'qty' => 100, 'city' => 'Chicago', 'desc' => 'Canned soup, long shelf life.', 'status' => 'approved', 'donor' => $donors->random()],
            ['type' => 'clothes', 'qty' => 30, 'city' => 'New York', 'desc' => 'Adult winter coats, various sizes.', 'status' => 'approved', 'donor' => $donors->random()],
            ['type' => 'clothes', 'qty' => 200, 'city' => 'San Francisco', 'desc' => 'T-shirts and jeans, new condition.', 'status' => 'approved', 'donor' => $donors->random()],
            ['type' => 'books', 'qty' => 50, 'city' => 'Boston', 'desc' => 'High school math and science textbooks.', 'status' => 'approved', 'donor' => $donors->random()],
            ['type' => 'essentials', 'qty' => 100, 'city' => 'New York', 'desc' => 'Hygiene kits (soap, toothpaste, etc.).', 'status' => 'approved', 'donor' => $donors->random()],
            ['type' => 'food', 'qty' => 40, 'city' => 'Seattle', 'desc' => 'Bread loaves, bakery surplus.', 'status' => 'approved', 'donor' => $donors->random()],
            
            // Pending Verification
            ['type' => 'food', 'qty' => 20, 'city' => 'Miami', 'desc' => 'Surplus catering food from event.', 'status' => 'pending', 'donor' => $donors->random()],
            ['type' => 'clothes', 'qty' => 15, 'city' => 'Austin', 'desc' => 'Used children clothes.', 'status' => 'pending', 'donor' => $donors->random()],
            
            // Completed
            ['type' => 'food', 'qty' => 75, 'city' => 'Chicago', 'desc' => 'Vegetable crates.', 'status' => 'completed', 'donor' => $donors->random()],
        ];

        foreach ($donations as $data) {
            Donation::create([
                'donor_id' => $data['donor']->id,
                'resource_type' => $data['type'],
                'quantity' => $data['qty'],
                'description' => $data['desc'],
                'pickup_address' => '123 Test St, ' . $data['city'],
                'city' => $data['city'],
                'donation_status' => $data['status'],
                'image_path' => null, // or add placeholder logic later
                'created_at' => now()->subDays(rand(0, 30)),
            ]);
        }
    }
}
