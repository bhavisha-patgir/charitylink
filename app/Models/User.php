<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
    
    // Helpers
    public function isNgo() { return $this->role === 'ngo'; }
    public function isDonor() { return $this->role === 'donor'; }
    public function isVolunteer() { return $this->role === 'volunteer'; }
    public function isAdmin() { return $this->role === 'admin'; }

    // Relationships
    public function donations()
    {
        return $this->hasManyThrough(Donation::class, Donor::class, 'user_id', 'donor_id');
    }

    public function ngoRequests()
    {
        return $this->hasMany(NgoRequest::class, 'ngo_id');
    }

    public function volunteer()
    {
        return $this->hasOne(Volunteer::class);
    }

    public function wallet()
    {
        return $this->hasOne(CreditWallet::class);
    }

    public function creditTransactions()
    {
        return $this->hasMany(CreditTransaction::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
    
    public function ngoProfile()
    {
        return $this->hasOne(NgoProfile::class);
    }

    public function donor()
    {
        return $this->hasOne(Donor::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)->latest();
    }
}
