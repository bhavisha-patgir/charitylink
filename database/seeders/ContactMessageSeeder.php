<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ContactMessage;

class ContactMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
            [
                'full_name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '+91 98765 43210',
                'user_type' => 'Donor',
                'subject' => 'Donation Inquiry',
                'message' => 'I would like to donate some clothes and books. How can I schedule a pickup?',
                'status' => 'pending',
            ],
            [
                'full_name' => 'Sarah Smith',
                'email' => 'sarah@ngo.org',
                'phone' => '+91 87654 32109',
                'user_type' => 'NGO',
                'subject' => 'Partnership Request',
                'message' => 'Our NGO is interested in partnering with CharityLink for food distribution.',
                'status' => 'replied',
            ],
            [
                'full_name' => 'Mike Johnson',
                'email' => 'mike@email.com',
                'phone' => '+91 76543 21098',
                'user_type' => 'Volunteer',
                'subject' => 'Volunteer Application',
                'message' => 'I am available every weekend for delivery tasks. Please let me know the process.',
                'status' => 'pending',
            ],
            [
                'full_name' => 'Emma Wilson',
                'email' => 'emma@visitor.com',
                'phone' => '+91 65432 10987',
                'user_type' => 'Visitor',
                'subject' => 'General Inquiry',
                'message' => 'Is there any office located in South Delhi? I would like to visit.',
                'status' => 'replied',
            ],
            [
                'full_name' => 'Robert Brown',
                'email' => 'robert@donor.com',
                'phone' => '+91 54321 09876',
                'user_type' => 'Donor',
                'subject' => 'Large Hardware Donation',
                'message' => 'I have 10 old laptops in good condition. Can you accept electronic items?',
                'status' => 'pending',
            ],
            [
                'full_name' => 'Anita Desai',
                'email' => 'anita@help.org',
                'phone' => '+91 43210 98765',
                'user_type' => 'NGO',
                'subject' => 'Emergency Resource Request',
                'message' => 'We need urgent medical supplies for an orphanage. How quickly can we get help?',
                'status' => 'pending',
            ],
        ];

        foreach ($messages as $msg) {
            ContactMessage::create($msg);
        }
    }
}
