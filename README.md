# CharityLink - NGO Donation & Logistics Platform

A comprehensive BCA 6th Semester project built with Laravel, facilitating transparent donations and volunteer-driven logistics.

## Features

- **Donor Module**: Post donations (Food, Clothes, Books, Essentials).
- **NGO Module**: Request resources, track history, and manage profiles.
- **Volunteer Module**: Real-time task tracking, delivery updates, and credit earning system.
- **Admin Dashboard**: Centralized control, user status management, and detailed analytics.
- **Security**: Separate Admin authentication, role-based access control, and audit logs.

## Setup Instructions

### 1. Requirements

- PHP 8.2+
- Composer
- MySQL/MariaDB
- Node.js & NPM (for build) or use CDN version (currently set to CDN).

### 2. Installation

```bash
git clone [repository-url]
cd charitylink
composer install
cp .env.example .env
php artisan key:generate
```

### 3. Database Configuration

Update `.env` with your MySQL credentials:

```env
DB_DATABASE=charitylink
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migration & Seeding

```bash
php artisan migrate:fresh --seed
```

### 5. Access Credentials

- **Admin**: `admin@charitylink.com` / `password123`
- **NGO**: `ngo@example.com` / `password123`
- **Donor**: `donor1@example.com` / `password123`
- **Volunteer**: `vol1@example.com` / `password123`

## Testing

```bash
php artisan test
```
