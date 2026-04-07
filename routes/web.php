<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\VolunteerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/debug-view', function () {
    return view('debug_view');
});

// Public Pages
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('/newsletter/subscribe', [App\Http\Controllers\HomeController::class, 'subscribe'])->name('newsletter.subscribe');

Route::get('/about', [App\Http\Controllers\HomeController::class, 'about'])->name('about');

Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('contact');
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.submit');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['role:donor'])->prefix('donor')->name('donor.')->group(function () {
        Route::get('/donations/history', [DonationController::class, 'list'])->name('donations.list');
        Route::resource('donations', DonationController::class);
        Route::get('/notifications', [DonationController::class, 'notifications'])->name('notifications');
        Route::get('/vault', [DonationController::class, 'vault'])->name('vault');
        Route::get('/profile', [DonationController::class, 'profile'])->name('profile');
        Route::post('/profile', [DonationController::class, 'updateProfile'])->name('profile.update');
    });

    // NGO Routes
    Route::middleware(['role:ngo'])->prefix('ngo')->name('ngo.')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\NgoDashboardController::class, 'index'])->name('dashboard');
        
        // Profile
        Route::get('/profile', [App\Http\Controllers\NgoProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [App\Http\Controllers\NgoProfileController::class, 'update'])->name('profile.update');

        // Donations (Incoming)
        Route::get('/donations/browse', [App\Http\Controllers\NgoRequestController::class, 'index'])->name('donations.index');
        Route::get('/donations/incoming', [App\Http\Controllers\NgoRequestController::class, 'incomingCollections'])->name('donations.incoming');
        Route::post('/donations/{donation}/request', [App\Http\Controllers\NgoRequestController::class, 'store'])->name('donations.request');
        
        // New Modules
        Route::get('/inventory', [App\Http\Controllers\NgoDashboardController::class, 'inventory'])->name('inventory.index');
        Route::post('/inventory', [App\Http\Controllers\NgoDashboardController::class, 'inventoryStore'])->name('inventory.store');
        Route::patch('/inventory/{inventory}', [App\Http\Controllers\NgoDashboardController::class, 'inventoryUpdate'])->name('inventory.update');
        Route::delete('/inventory/{inventory}', [App\Http\Controllers\NgoDashboardController::class, 'inventoryDestroy'])->name('inventory.destroy');
        
        Route::get('/volunteers', [App\Http\Controllers\NgoDashboardController::class, 'volunteers'])->name('volunteers.index');
        Route::post('/volunteers/assign', [App\Http\Controllers\NgoDashboardController::class, 'volunteerAssign'])->name('volunteers.assign');
        
        Route::get('/distribution-history', [App\Http\Controllers\NgoDashboardController::class, 'distributionHistory'])->name('delivery.status');
        Route::post('/distribution-history', [App\Http\Controllers\NgoDashboardController::class, 'distributionStore'])->name('distribution.store');
        
        Route::get('/reports', [App\Http\Controllers\NgoDashboardController::class, 'reports'])->name('reports.index');

        // Standalone Resource Requests
        Route::get('/requests/create', [App\Http\Controllers\NgoRequestController::class, 'createStandalone'])->name('requests.create');
        Route::post('/requests/standalone', [App\Http\Controllers\NgoRequestController::class, 'storeStandalone'])->name('requests.store_standalone');
        
        Route::get('/notifications', [App\Http\Controllers\NgoRequestController::class, 'notifications'])->name('notifications');
        
        // Requests & History
        Route::get('/my-requests', [App\Http\Controllers\NgoRequestController::class, 'myRequests'])->name('requests.index');
        Route::get('/history', [App\Http\Controllers\NgoRequestController::class, 'history'])->name('requests.history');
        Route::delete('/requests/{request}/cancel', [App\Http\Controllers\NgoRequestController::class, 'cancel'])->name('requests.cancel');
    });

    // Volunteer Routes
    Route::middleware(['role:volunteer'])->prefix('volunteer')->name('volunteer.')->group(function () {
        Route::get('/dashboard', [VolunteerController::class, 'index'])->name('dashboard');
        Route::get('/tasks', [VolunteerController::class, 'tasks'])->name('tasks');
        Route::post('/tasks/claim/{donation}', [VolunteerController::class, 'claimTask'])->name('tasks.claim');
        Route::post('/tasks/{task}/update', [VolunteerController::class, 'updateTaskStatus'])->name('tasks.update');
        Route::get('/tasks/history', [VolunteerController::class, 'history'])->name('history');
        Route::get('/notifications', [VolunteerController::class, 'notifications'])->name('notifications');
        Route::get('/wallet', [VolunteerController::class, 'wallet'])->name('wallet');
        Route::get('/profile', [VolunteerController::class, 'profile'])->name('profile');
        Route::post('/profile', [VolunteerController::class, 'updateProfile'])->name('profile.update');
    });
});

// Admin Routes (New Separate Auth)
Route::get('/admin/login', [App\Http\Controllers\AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [App\Http\Controllers\AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [App\Http\Controllers\AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
    
    // Users
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/toggle', [App\Http\Controllers\AdminController::class, 'toggleUserStatus'])->name('users.toggle');
    
    // Donors (NEW)
    Route::get('/donors', [App\Http\Controllers\AdminController::class, 'donors'])->name('donors');
    Route::get('/donors/{user}/history', [App\Http\Controllers\AdminController::class, 'donorHistory'])->name('donors.history');

    // Campaigns (NEW)
    Route::get('/campaigns', [App\Http\Controllers\AdminController::class, 'campaigns'])->name('campaigns');
    Route::post('/campaigns', [App\Http\Controllers\AdminController::class, 'storeCampaign'])->name('campaigns.store');
    Route::put('/campaigns/{campaign}', [App\Http\Controllers\AdminController::class, 'updateCampaign'])->name('campaigns.update');
    Route::delete('/campaigns/{campaign}', [App\Http\Controllers\AdminController::class, 'destroyCampaign'])->name('campaigns.destroy');

    // Notifications (NEW)
    Route::get('/notifications', [App\Http\Controllers\AdminController::class, 'notifications'])->name('notifications');
    
    // Donations
    Route::get('/donations', [App\Http\Controllers\AdminController::class, 'donations'])->name('donations');
    Route::patch('/donations/{donation}/update', [App\Http\Controllers\AdminController::class, 'updateDonationStatus'])->name('donations.update');
    
    // Requests
    Route::get('/requests', [App\Http\Controllers\AdminController::class, 'requests'])->name('requests');
    Route::patch('/requests/{ngoRequest}/update', [App\Http\Controllers\AdminController::class, 'updateRequestStatus'])->name('requests.update');
    
    // Tasks
    Route::get('/tasks', [App\Http\Controllers\AdminController::class, 'tasks'])->name('tasks');
    Route::post('/tasks/assign', [App\Http\Controllers\AdminController::class, 'assignTask'])->name('tasks.assign');

    // Logs
    Route::get('/logs', [App\Http\Controllers\AdminController::class, 'logs'])->name('logs');
    
    // Reports
    Route::get('/reports', [App\Http\Controllers\AdminReportController::class, 'index'])->name('reports');

    // Credits
    Route::get('/credits', [App\Http\Controllers\AdminController::class, 'credits'])->name('credits');
    Route::post('/credits/update', [App\Http\Controllers\AdminController::class, 'updateCredits'])->name('credits.update');

    // Contacts
    Route::get('/contacts', [App\Http\Controllers\AdminController::class, 'messages'])->name('contacts');
    Route::patch('/contacts/{message}/toggle', [App\Http\Controllers\AdminController::class, 'toggleMessageStatus'])->name('contacts.toggle');
    Route::delete('/contacts/{message}', [App\Http\Controllers\AdminController::class, 'destroyMessage'])->name('contacts.destroy');

    // Settings
    Route::get('/settings', [App\Http\Controllers\AdminController::class, 'settings'])->name('settings');
    Route::put('/settings/update', [App\Http\Controllers\AdminController::class, 'updateSettings'])->name('settings.update');
    Route::put('/settings/password', [App\Http\Controllers\AdminController::class, 'changePassword'])->name('settings.password');
});

// Temporary Maintenance Route
Route::get('/fix-passwords', function() {
    $users = \App\Models\User::all();
    $count = 0;
    foreach($users as $user) {
        if (\Illuminate\Support\Facades\Hash::info($user->password)['algoName'] === 'unknown') {
            $user->password = \Illuminate\Support\Facades\Hash::make($user->password); 
            $user->save();
            $count++;
        }
    }
    return "Fixed $count users.";
});
