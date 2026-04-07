<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'resource_type',
        'quantity',
        'description',
        'pickup_address',
        'city',
        'preferred_pickup_date',
        'donation_status',
    ];

    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }

    public function ngoRequest()
    {
        return $this->hasOne(NgoRequest::class);
    }

    public function task()
    {
        return $this->hasOne(Task::class);
    }
}
