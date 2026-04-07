-- CharityLink Sample Data Seed Script
-- Target: MySQL / phpMyAdmin
-- Purpose: Testing and Demonstration

SET FOREIGN_KEY_CHECKS = 0;

-- Clear existing data (optional, but good for a clean seed)
TRUNCATE TABLE `notifications`;
TRUNCATE TABLE `contact_messages`;
TRUNCATE TABLE `messages`;
TRUNCATE TABLE `credit_transactions`;
TRUNCATE TABLE `credit_wallets`;
TRUNCATE TABLE `tasks`;
TRUNCATE TABLE `deliveries`;
TRUNCATE TABLE `claims`;
TRUNCATE TABLE `requests`;
TRUNCATE TABLE `donations`;
TRUNCATE TABLE `ngo_profiles`;
TRUNCATE TABLE `volunteers`;
TRUNCATE TABLE `admins`;
TRUNCATE TABLE `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------
-- 1. USERS
-- --------------------------------------------------
-- Passwords are 'password' hashed with Laravel's default (typically $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi)
-- Note: Using simple placeholders for demonstration if hashing isn't strictly required by phpMyAdmin directly.
-- For Laravel integration, standard hashes are better.

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `status`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@charitylink.com', '9876543210', 'admin', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),

-- Donors (IDs 2-6)
(2, 'John Doe', 'john@example.com', '9000000001', 'donor', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(3, 'Sarah Smith', 'sarah@example.com', '9000000002', 'donor', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(4, 'Michael Brown', 'michael@example.com', '9000000003', 'donor', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(5, 'Emily Davis', 'emily@example.com', '9000000004', 'donor', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(6, 'Robert Wilson', 'robert@example.com', '9000000005', 'donor', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),

-- Volunteers (IDs 7-11)
(7, 'Alex Johnson', 'alex@volunteer.com', '8000000001', 'volunteer', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(8, 'Jessica Lee', 'jessica@volunteer.com', '8000000002', 'volunteer', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(9, 'David Miller', 'david@volunteer.com', '8000000003', 'volunteer', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(10, 'Sophia Garcia', 'sophia@volunteer.com', '8000000004', 'volunteer', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(11, 'Ryan Taylor', 'ryan@volunteer.com', '8000000005', 'volunteer', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),

-- NGOs (IDs 12-16)
(12, 'Helping Hands NGO', 'contact@helpinghands.org', '7000000001', 'ngo', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(13, 'Green Earth Foundation', 'info@greenearth.org', '7000000002', 'ngo', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(14, 'Bright Future NGO', 'admin@brightfuture.org', '7000000003', 'ngo', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(15, 'Care & Share', 'support@careshare.org', '7000000004', 'ngo', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(16, 'Unity Relief', 'reach@unityrelief.com', '7000000005', 'ngo', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

-- --------------------------------------------------
-- 2. ADMINS
-- --------------------------------------------------
INSERT INTO `admins` (`id`, `name`, `email`, `password`, `phone`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'superadmin@charitylink.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9998887776', 'active', NOW(), NOW());

-- --------------------------------------------------
-- 3. VOLUNTEERS
-- --------------------------------------------------
INSERT INTO `volunteers` (`id`, `user_id`, `availability_status`, `area_of_service`, `created_at`, `updated_at`) VALUES
(1, 7, 'available', 'Downtown Area', NOW(), NOW()),
(2, 8, 'busy', 'Suburb West', NOW(), NOW()),
(3, 9, 'available', 'East City', NOW(), NOW()),
(4, 10, 'available', 'Central Junction', NOW(), NOW()),
(5, 11, 'busy', 'North Industrial Zone', NOW(), NOW());

-- --------------------------------------------------
-- 4. NGO PROFILES
-- --------------------------------------------------
INSERT INTO `ngo_profiles` (`id`, `user_id`, `organization_name`, `registration_number`, `contact_person`, `phone`, `city`, `address`, `service_areas`, `created_at`, `updated_at`) VALUES
(1, 12, 'Helping Hands NGO', 'NGO-1001', 'Robert Thorne', '7000000001', 'Nagpur', '123 Charity St, Nagpur', 'Food, Healthcare', NOW(), NOW()),
(2, 13, 'Green Earth Foundation', 'NGO-1002', 'Linda Green', '7000000002', 'Pune', '45 Eco Park, Pune', 'Environment, Education', NOW(), NOW()),
(3, 14, 'Bright Future NGO', 'NGO-1003', 'James Bond', '7000000003', 'Mumbai', '007 Skyfall Rd, Mumbai', 'Youth Support', NOW(), NOW()),
(4, 15, 'Care & Share', 'NGO-1004', 'Maria Garcia', '7000000004', 'Bangalore', '55 Silicon Valey, Bangalore', 'Essentials', NOW(), NOW()),
(5, 16, 'Unity Relief', 'NGO-1005', 'Suresh Patel', '7000000005', 'Ahmedabad', 'Unity Circle, Ahmedabad', 'Disaster Relief', NOW(), NOW());

-- --------------------------------------------------
-- 5. DONATIONS
-- --------------------------------------------------
INSERT INTO `donations` (`id`, `donor_id`, `resource_type`, `quantity`, `description`, `pickup_address`, `city`, `preferred_pickup_date`, `donation_status`, `created_at`, `updated_at`) VALUES
(1, 2, 'food', 50, 'Fresh cooked meal for 50 people', 'Apt 4B, Sunlight Residency', 'Nagpur', CURDATE(), 'completed', NOW(), NOW()),
(2, 2, 'clothes', 10, 'Assorted winter clothes for kids', 'Apt 4B, Sunlight Residency', 'Nagpur', CURDATE() + INTERVAL 1 DAY, 'assigned', NOW(), NOW()),
(3, 3, 'books', 20, 'Textbooks for secondary school', 'Villa 12, Orchard Lane', 'Pune', CURDATE(), 'approved', NOW(), NOW()),
(4, 4, 'essentials', 5, 'Hygiene kits (soap, toothpaste)', 'Flat 101, Metro Tower', 'Mumbai', CURDATE(), 'pending', NOW(), NOW()),
(5, 5, 'food', 100, 'Dry ration packets', 'Green Valley Bunglow', 'Bangalore', CURDATE() + INTERVAL 2 DAY, 'approved', NOW(), NOW()),
(6, 6, 'clothes', 30, 'Blankets and sweaters', 'Plot 88, Civil Lines', 'Ahmedabad', CURDATE(), 'pending', NOW(), NOW()),
(7, 3, 'food', 25, 'Fruit baskets', 'Villa 12, Orchard Lane', 'Pune', CURDATE(), 'completed', NOW(), NOW());

-- --------------------------------------------------
-- 6. REQUESTS (NGO Requests)
-- --------------------------------------------------
INSERT INTO `requests` (`id`, `user_id`, `title`, `description`, `category`, `quantity_needed`, `delivery_address`, `city`, `priority`, `status`, `urgency`, `created_at`, `updated_at`) VALUES
(1, 12, 'Urgent Food Required', 'Need meals for 30 orphan children', 'food', 30, '123 Charity St, Nagpur', 'Nagpur', 'high', 'fulfilled', 'high', NOW(), NOW()),
(6, 12, 'Clothing for Winter', 'Sweaters and blankets for elderly', 'clothes', 20, '123 Charity St, Nagpur', 'Nagpur', 'medium', 'pending', 'normal', NOW(), NOW()),
(2, 13, 'School Books Needed', 'Books for poor students in Suburb', 'books', 50, '45 Eco Park, Pune', 'Pune', 'medium', 'pending', 'normal', NOW(), NOW()),
(3, 14, 'Winter Clothes Request', 'Requesting sweaters for roadside dwellers', 'clothes', 100, '007 Skyfall Rd, Mumbai', 'Mumbai', 'high', 'pending', 'high', NOW(), NOW()),
(4, 15, 'Hygiene Kits for Shelter', 'Soap and sanitizers needed for 20 families', 'essentials', 20, '55 Silicon Valey, Bangalore', 'Bangalore', 'medium', 'pending', 'normal', NOW(), NOW()),
(5, 16, 'Immediate Ration Support', 'Ration for drought affected area', 'food', 200, 'Unity Circle, Ahmedabad', 'Ahmedabad', 'high', 'pending', 'high', NOW(), NOW());

-- --------------------------------------------------
-- 7. CLAIMS (NGO claiming donations)
-- --------------------------------------------------
INSERT INTO `claims` (`id`, `donation_id`, `ngo_id`, `claimed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 12, NOW() - INTERVAL 2 DAY, NOW(), NOW()),
(2, 2, 12, NOW() - INTERVAL 1 DAY, NOW(), NOW()),
(3, 7, 13, NOW() - INTERVAL 1 DAY, NOW(), NOW());

-- --------------------------------------------------
-- 8. DELIVERIES
-- --------------------------------------------------
INSERT INTO `deliveries` (`id`, `claim_id`, `volunteer_id`, `status`, `otp_code`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 7, 'delivered', '1234', NOW() - INTERVAL 1 DAY, NOW(), NOW()),
(2, 2, 7, 'pending', '5678', NULL, NOW(), NOW()),
(3, 3, 8, 'delivered', '9012', NOW(), NOW(), NOW());

-- --------------------------------------------------
-- 9. TASKS (Assignments)
-- --------------------------------------------------
-- volunteer_id points to volunteers.id, assigned_by points to users.id (admin/system)
INSERT INTO `tasks` (`id`, `donation_id`, `volunteer_id`, `assigned_by`, `task_status`, `assigned_date`, `completed_date`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'completed', NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 1 DAY, NOW(), NOW()),
(2, 2, 1, 1, 'assigned', NOW() - INTERVAL 1 DAY, NULL, NOW(), NOW()),
(3, 7, 2, 1, 'completed', NOW() - INTERVAL 1 DAY, NOW(), NOW(), NOW()),
(4, 3, 3, 1, 'assigned', NOW(), NULL, NOW(), NOW());

-- --------------------------------------------------
-- 10. CREDIT WALLETS
-- --------------------------------------------------
INSERT INTO `credit_wallets` (`id`, `user_id`, `total_credits`, `last_updated`, `created_at`, `updated_at`) VALUES
(1, 7, 50, NOW(), NOW(), NOW()),
(2, 8, 25, NOW(), NOW(), NOW()),
(3, 9, 0, NOW(), NOW(), NOW()),
(4, 10, 0, NOW(), NOW(), NOW()),
(5, 11, 0, NOW(), NOW(), NOW());

-- --------------------------------------------------
-- 11. CREDIT TRANSACTIONS
-- --------------------------------------------------
INSERT INTO `credit_transactions` (`id`, `user_id`, `transaction_type`, `credits`, `reference_note`, `created_at`) VALUES
(1, 7, 'earned', 25, 'Task Completion: Donation #1', NOW() - INTERVAL 1 DAY),
(2, 7, 'earned', 25, 'Bonus: Prompt Delivery', NOW() - INTERVAL 1 DAY),
(3, 8, 'earned', 25, 'Task Completion: Donation #7', NOW());

-- --------------------------------------------------
-- 12. NOTIFICATIONS
-- --------------------------------------------------
INSERT INTO `notifications` (`id`, `user_id`, `type`, `message`, `is_read`, `related_id`, `created_at`, `updated_at`) VALUES
(1, 2, 'success', 'Your donation of food has been completed! Thank you.', 1, 1, NOW(), NOW()),
(2, 12, 'info', 'A new donation is available in your city.', 0, 3, NOW(), NOW()),
(3, 7, 'warning', 'New task assigned: Pick up clothes from John Doe.', 0, 2, NOW(), NOW()),
(4, 1, 'info', 'New NGO registration: Helping Hands NGO.', 1, 12, NOW(), NOW());

-- --------------------------------------------------
-- 13. CONTACT MESSAGES
-- --------------------------------------------------
INSERT INTO `contact_messages` (`id`, `full_name`, `email`, `phone`, `user_type`, `subject`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Alice Wonder', 'alice@wonder.com', '9988776655', 'Visitor', 'How to donate?', 'I have some old furniture, do you accept that?', 'replied', NOW() - INTERVAL 5 DAY, NOW()),
(2, 'Bob Builder', 'bob@builder.com', '9900990099', 'Donor', 'Pickup issue', 'The volunteer didn\'t show up at the scheduled time.', 'read', NOW() - INTERVAL 1 DAY, NOW()),
(3, 'Charlie NGO', 'charlie@ngo.org', '8877665544', 'NGO', 'Partnership Inquiry', 'We would like to partner for long term food distribution.', 'pending', NOW(), NOW());
