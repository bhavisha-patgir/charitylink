<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NgoRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'ngo_id',
        'donation_id',
        'request_status',
        'priority',
    ];

    // Relationships
    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }

    public function ngo()
    {
        return $this->belongsTo(User::class, 'ngo_id');
    }
}
