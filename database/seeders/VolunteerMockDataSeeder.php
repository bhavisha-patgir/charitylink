<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\Donation;
use App\Models\Task;
use App\Models\CreditWallet;
use App\Models\CreditTransaction;
use App\Models\Notification;
use App\Models\NgoProfile;
use App\Models\NgoRequest;
use Illuminate\Support\Facades\Hash;

class VolunteerMockDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure we have a Volunteer
        $user = User::firstOrCreate(
            ['email' => 'volunteer@charitylink.org'],
            [
                'name' => 'John Doe (Volunteer)',
                'password' => Hash::make('password123'),
                'role' => 'volunteer',
                'phone' => '9876543210',
                'status' => 'active',
            ]
        );

        $volunteer = Volunteer::firstOrCreate(
            ['user_id' => $user->id],
            [
                'city' => 'San Francisco',
                'area_of_service' => 'Bay Area',
                'availability_status' => 'available'
            ]
        );

        // 2. Ensure we have some Donors and NGOs for relationships
        $donor = User::where('role', 'donor')->first() ?? User::create([
            'name' => 'Sample Donor',
            'email' => 'donor_sample@example.com',
            'password' => Hash::make('password123'),
            'role' => 'donor'
        ]);

        $ngo = User::where('role', 'ngo')->first() ?? User::create([
            'name' => 'Unity NGO',
            'email' => 'ngo_sample@example.com',
            'password' => Hash::make('password123'),
            'role' => 'ngo'
        ]);

        $ngoProfile = NgoProfile::firstOrCreate(
            ['user_id' => $ngo->id],
            [
                'organization_name' => 'Unity Food Bank',
                'contact_person' => 'Director Smith',
                'city' => 'San Francisco',
                'address' => 'Mission District, SF'
            ]
        );

        // 3. Create Available Donations (Approved + No Task)
        $availables = [
            ['resource' => 'food', 'qty' => 20, 'city' => 'San Francisco', 'addr' => 'Pier 39, Fisherman Wharf'],
            ['resource' => 'clothes', 'qty' => 50, 'city' => 'San Francisco', 'addr' => 'Golden Gate Park Hub'],
            ['resource' => 'books', 'qty' => 15, 'city' => 'Oakland', 'addr' => 'Downtown Library Branch'],
        ];

        foreach($availables as $item) {
            $donation = Donation::create([
                'donor_id' => $donor->id,
                'resource_type' => $item['resource'],
                'quantity' => $item['qty'],
                'description' => 'Mock donation for volunteer testing.',
                'pickup_address' => $item['addr'],
                'city' => $item['city'],
                'donation_status' => 'approved',
                'created_at' => now()->subHours(rand(1, 24))
            ]);

            // Link to NGO so "Destination" shows up
            NgoRequest::create([
                'donation_id' => $donation->id,
                'ngo_id' => $ngo->id,
                'request_status' => 'approved'
            ]);
        }

        // 4. Create Assigned/In-Progress Tasks for our Volunteer
        $activeDonation = Donation::create([
            'donor_id' => $donor->id,
            'resource_type' => 'essentials',
            'quantity' => 10,
            'description' => 'Emergency hygiene kits.',
            'pickup_address' => 'San Jose General Hospital',
            'city' => 'San Jose',
            'donation_status' => 'assigned',
        ]);

        NgoRequest::create([
            'donation_id' => $activeDonation->id,
            'ngo_id' => $ngo->id,
            'request_status' => 'approved'
        ]);

        Task::create([
            'donation_id' => $activeDonation->id,
            'volunteer_id' => $volunteer->id,
            'assigned_by' => 1, // Admin 1
            'task_status' => 'in_progress',
            'assigned_date' => now()->subDay(),
        ]);

        // 5. Credits
        $wallet = CreditWallet::firstOrCreate(['user_id' => $user->id]);
        $wallet->increment('total_credits', 250);

        CreditTransaction::create([
            'user_id' => $user->id,
            'transaction_type' => 'earned',
            'credits' => 100,
            'reference_note' => 'Mission achievement: Fast Responder'
        ]);

        CreditTransaction::create([
            'user_id' => $user->id,
            'transaction_type' => 'earned',
            'credits' => 150,
            'reference_note' => 'Completed 3 food deliveries'
        ]);

        // 6. Notifications
        Notification::create([
            'user_id' => $user->id,
            'message' => 'New Badge Earned! You earned the "Local Hero" badge for completed deliveries.',
            'type' => 'success'
        ]);

        Notification::create([
            'user_id' => $user->id,
            'message' => 'Urgent Request Nearby: A new food donation is available in San Francisco.',
            'type' => 'info'
        ]);
    }
}
