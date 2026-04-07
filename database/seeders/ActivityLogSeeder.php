<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->count() === 0) {
            $this->command->info('No users found! Please seed users first.');
            return;
        }

        $activities = [
            'Logged in successfully',
            'Updated profile information',
            'Made a new donation pledge',
            'Requested volunteer assistance',
            'Updated password',
            'Viewed dashboard stats',
            'Downloaded donation receipt',
            'Configured notification settings',
            'Verified email address',
            'Submitted a feedback form',
            'Updated avatar image',
            ' browsed new campaigns',
        ];

        for ($i = 0; $i < 50; $i++) {
            ActivityLog::create([
                'user_id' => $users->random()->id,
                'activity' => $activities[array_rand($activities)],
                'ip_address' => '192.168.1.' . rand(1, 255),
                'created_at' => now()->subMinutes(rand(1, 10000)),
            ]);
        }
    }
}
