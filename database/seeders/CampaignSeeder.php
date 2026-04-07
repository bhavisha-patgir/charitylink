<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Campaign;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $campaigns = [
            [
                'title' => 'Winter Warmth Mission',
                'description' => 'Providing high-quality blankets and warm clothing for homeless communities as temperatures drop.',
                'target_amount' => 5000.00,
                'raised_amount' => 1250.00,
                'status' => 'active',
                'deadline' => now()->addDays(30),
            ],
            [
                'title' => 'Digital Literacy for Rural Youth',
                'description' => 'Setting up computer labs and providing basic coding education for children in remote areas.',
                'target_amount' => 12000.00,
                'raised_amount' => 8400.00,
                'status' => 'active',
                'deadline' => now()->addDays(45),
            ],
            [
                'title' => 'Clean Water Initiative',
                'description' => 'Installing solar-powered water filtration systems in villages facing severe water scarcity.',
                'target_amount' => 15000.00,
                'raised_amount' => 15000.00,
                'status' => 'completed',
                'deadline' => now()->subDays(10),
            ],
            [
                'title' => 'Project Nourish: School Meals',
                'description' => 'A monthly program ensuring that no child goes through their school day on an empty stomach.',
                'target_amount' => 3000.00,
                'raised_amount' => 450.00,
                'status' => 'active',
                'deadline' => now()->addDays(15),
            ],
            [
                'title' => 'Emergency Medical Fund',
                'description' => 'Rapid response fund to cover life-saving surgeries for families who cannot afford specialized medical care.',
                'target_amount' => 25000.00,
                'raised_amount' => 21000.00,
                'status' => 'active',
                'deadline' => now()->addDays(60),
            ],
            [
                'title' => 'Street Library Project',
                'description' => 'Creating accessible open-air bookshelf kiosks in neighborhoods to promote a culture of reading.',
                'target_amount' => 2000.00,
                'raised_amount' => 180.00,
                'status' => 'active',
                'deadline' => now()->addDays(20),
            ],
        ];

        foreach ($campaigns as $campaign) {
            Campaign::create($campaign);
        }
    }
}
