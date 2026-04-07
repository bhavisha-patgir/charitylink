-- CharityLink Donor Dashboard Sample Data
-- Target: MySQL / phpMyAdmin

SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------
-- 1. USERS (Donor Role)
-- --------------------------------------------------
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `status`, `password`, `created_at`, `updated_at`) VALUES
(101, 'David Smith', 'david.smith@example.com', '9111111111', 'donor', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(102, 'Emily Clark', 'emily.clark@example.com', '9111111112', 'donor', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(103, 'James Wilson', 'james.wilson@example.com', '9111111113', 'donor', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(104, 'Linda Taylor', 'linda.taylor@example.com', '9111111114', 'donor', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW()),
(105, 'Robert Brown', 'robert.brown@example.com', '9111111115', 'donor', 'active', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW(), NOW());

-- --------------------------------------------------
-- 2. DONOR PROFILES
-- --------------------------------------------------
INSERT INTO `donors` (`id`, `user_id`, `address`, `city`, `created_at`, `updated_at`) VALUES
(1, 101, 'Flat 202, Blue Heights', 'Nagpur', NOW(), NOW()),
(2, 102, 'Bunglow 45, Green Park', 'Pune', NOW(), NOW()),
(3, 103, 'Sector 5, Royal Palms', 'Mumbai', NOW(), NOW()),
(4, 104, 'Apartment 10C, City Center', 'Bangalore', NOW(), NOW()),
(5, 105, 'House 88, Lake View', 'Ahmedabad', NOW(), NOW());

-- --------------------------------------------------
-- 3. DONATIONS
-- --------------------------------------------------
INSERT INTO `donations` (`id`, `donor_id`, `resource_type`, `quantity`, `description`, `pickup_address`, `city`, `donation_status`, `preferred_pickup_date`, `created_at`, `updated_at`) VALUES
-- Donor 1 (David Smith)
(101, 1, 'food', 20, 'Cooked rice and dal', 'Flat 202, Blue Heights', 'Nagpur', 'completed', CURDATE(), NOW(), NOW()),
(102, 1, 'clothes', 5, 'Children\'s winter jackets', 'Flat 202, Blue Heights', 'Nagpur', 'approved', CURDATE() + INTERVAL 1 DAY, NOW(), NOW()),
(103, 1, 'books', 10, 'General knowledge books', 'Flat 202, Blue Heights', 'Nagpur', 'pending', CURDATE() + INTERVAL 2 DAY, NOW(), NOW()),

-- Donor 2 (Emily Clark)
(104, 2, 'essentials', 15, 'Soap and Sanitizer kits', 'Bunglow 45, Green Park', 'Pune', 'assigned', CURDATE(), NOW(), NOW()),
(105, 2, 'food', 50, 'Packaged biscuits', 'Bunglow 45, Green Park', 'Pune', 'completed', CURDATE() - INTERVAL 2 DAY, NOW(), NOW()),
(106, 2, 'clothes', 12, 'Adult sweaters', 'Bunglow 45, Green Park', 'Pune', 'pending', CURDATE() + INTERVAL 1 DAY, NOW(), NOW()),

-- Donor 3 (James Wilson)
(107, 3, 'food', 30, 'Vegetable salad bowls', 'Sector 5, Royal Palms', 'Mumbai', 'completed', CURDATE() - INTERVAL 1 DAY, NOW(), NOW()),
(108, 3, 'essentials', 20, 'Blankets for migrants', 'Sector 5, Royal Palms', 'Mumbai', 'assigned', CURDATE(), NOW(), NOW()),
(109, 3, 'books', 15, 'Storybooks for library', 'Sector 5, Royal Palms', 'Mumbai', 'approved', CURDATE() + INTERVAL 3 DAY, NOW(), NOW()),

-- Donor 4 (Linda Taylor)
(110, 4, 'food', 40, 'Bread and Jam packets', 'Apartment 10C, City Center', 'Bangalore', 'pending', CURDATE(), NOW(), NOW()),
(111, 4, 'clothes', 8, 'Used but clean jeans', 'Apartment 10C, City Center', 'Bangalore', 'approved', CURDATE() + INTERVAL 1 DAY, NOW(), NOW()),
(112, 4, 'food', 25, 'Fruit packages', 'Apartment 10C, City Center', 'Bangalore', 'completed', CURDATE() - INTERVAL 3 DAY, NOW(), NOW()),

-- Donor 5 (Robert Brown)
(113, 5, 'essentials', 10, 'First aid kits', 'House 88, Lake View', 'Ahmedabad', 'assigned', CURDATE(), NOW(), NOW()),
(114, 5, 'food', 100, 'Water bottles', 'House 88, Lake View', 'Ahmedabad', 'pending', CURDATE() + INTERVAL 1 DAY, NOW(), NOW()),
(115, 5, 'clothes', 15, 'Socks and Gloves', 'House 88, Lake View', 'Ahmedabad', 'completed', CURDATE() - INTERVAL 4 DAY, NOW(), NOW());

-- --------------------------------------------------
-- 4. NOTIFICATIONS
-- --------------------------------------------------
INSERT INTO `notifications` (`user_id`, `type`, `message`, `is_read`, `related_id`, `created_at`, `updated_at`) VALUES
-- Donor 1
(101, 'success', 'Your donation of cooked meals has been delivered!', 1, 101, NOW(), NOW()),
(101, 'info', 'Your clothing donation has been approved.', 0, 102, NOW(), NOW()),
-- Donor 2
(102, 'warning', 'A volunteer has been assigned to pick up your essentials.', 0, 104, NOW(), NOW()),
(102, 'success', 'Packaged biscuits donation completed.', 1, 105, NOW(), NOW()),
-- Donor 3
(103, 'success', 'Vegetable salad bowls delivered to NGO.', 1, 107, NOW(), NOW()),
(103, 'warning', 'Volunteer Alex Johnson is on the way for your donation.', 0, 108, NOW(), NOW()),
-- Donor 4
(104, 'info', 'Donation of jeans approved for pickup.', 0, 111, NOW(), NOW()),
(104, 'success', 'Donation of fruit packages completed.', 1, 112, NOW(), NOW()),
-- Donor 5
(105, 'warning', 'A volunteer has been assigned for your first aid kits.', 0, 113, NOW(), NOW()),
(105, 'success', 'Water bottles donation is waiting for approval.', 0, 114, NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
