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

class UserSpecificMockSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'bpatgir@gmail.com';
        $user = User::where('email', $email)->first();

        if (!$user) {
            $user = User::create([
                'name' => 'Bipul Patgiri',
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'volunteer',
                'phone' => '7002003000',
                'status' => 'active',
            ]);
        }

        $volunteer = Volunteer::firstOrCreate(
            ['user_id' => $user->id],
            [
                'city' => 'Guwahati',
                'area_of_service' => 'Assam',
                'availability_status' => 'available'
            ]
        );

        // 1. Existing sample entities
        $donor = User::where('role', 'donor')->first();
        $ngo = User::where('role', 'ngo')->first();
        
        if (!$donor || !$ngo) {
            // Should exist from other seeders, but just in case
            return;
        }

        // 2. Clear existing tasks for this user to avoid duplicates if re-running
        Task::where('volunteer_id', $volunteer->id)->delete();

        // 3. Create Tasks
        $missions = [
            ['res' => 'food', 'qty' => 30, 'city' => 'Guwahati', 'addr' => 'GS Road Food Center', 'status' => 'assigned'],
            ['res' => 'clothes', 'qty' => 10, 'city' => 'Guwahati', 'addr' => 'Zoo Road Collection Point', 'status' => 'in_progress'],
        ];

        foreach ($missions as $m) {
            $donation = Donation::create([
                'donor_id' => $donor->id,
                'resource_type' => $m['res'],
                'quantity' => $m['qty'],
                'description' => 'Urgent ' . $m['res'] . ' delivery mission.',
                'pickup_address' => $m['addr'],
                'city' => $m['city'],
                'donation_status' => 'assigned',
            ]);

            NgoRequest::create([
                'donation_id' => $donation->id,
                'ngo_id' => $ngo->id,
                'request_status' => 'approved'
            ]);

            Task::create([
                'donation_id' => $donation->id,
                'volunteer_id' => $volunteer->id,
                'assigned_by' => 1,
                'task_status' => $m['status'],
                'assigned_date' => now()->subHours(rand(1, 12)),
            ]);
        }

        // 4. Completed Tasks for History
        for ($i = 0; $i < 3; $i++) {
            $donation = Donation::create([
                'donor_id' => $donor->id,
                'resource_type' => 'essentials',
                'quantity' => 5,
                'description' => 'Completed delivery.',
                'pickup_address' => 'Station Road ' . $i,
                'city' => 'Guwahati',
                'donation_status' => 'completed',
            ]);

            NgoRequest::create([
                'donation_id' => $donation->id,
                'ngo_id' => $ngo->id,
                'request_status' => 'approved'
            ]);

            Task::create([
                'donation_id' => $donation->id,
                'volunteer_id' => $volunteer->id,
                'assigned_by' => 1,
                'task_status' => 'completed',
                'assigned_date' => now()->subDays(5 + $i),
                'completed_date' => now()->subDays(5 + $i)->addHours(2),
            ]);
        }

        // 5. Wallet
        $wallet = CreditWallet::firstOrCreate(['user_id' => $user->id]);
        $wallet->total_credits = 500; // Aligned with the transaction below
        $wallet->save();

        CreditTransaction::create([
            'user_id' => $user->id,
            'transaction_type' => 'earned',
            'credits' => 500,
            'reference_note' => 'Initial reward for active volunteering'
        ]);

        // 6. Notifications
        Notification::create([
            'user_id' => $user->id,
            'message' => 'Welcome to the new professional dashboard, Bipul!',
            'type' => 'success'
        ]);

        Notification::create([
            'user_id' => $user->id,
            'message' => 'New mission available at GS Road Food Center.',
            'type' => 'info'
        ]);
    }
}
