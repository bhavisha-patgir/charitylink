<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $ngos = User::where('role', 'ngo')->get();

        foreach ($ngos as $ngo) {
            Notification::create([
                'user_id' => $ngo->id,
                'type' => 'success',
                'message' => 'New donation alert! 50kg rice available in your area.',
                'is_read' => false,
                'created_at' => now()->subHours(2),
            ]);

            Notification::create([
                'user_id' => $ngo->id,
                'type' => 'info',
                'message' => 'Volunteer "John Doe" has accepted your pickup request.',
                'is_read' => false,
                'created_at' => now()->subHours(5),
            ]);

            Notification::create([
                'user_id' => $ngo->id,
                'type' => 'warning',
                'message' => 'Low inventory alert: Wheat supplies are below 10 units.',
                'is_read' => true,
                'created_at' => now()->subDays(1),
            ]);

            Notification::create([
                'user_id' => $ngo->id,
                'type' => 'error',
                'message' => 'Delivery failed for Donation #1024. Please contact the donor.',
                'is_read' => false,
                'created_at' => now()->subDays(2),
            ]);
        }
    }
}
