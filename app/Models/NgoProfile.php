<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NgoProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'organization_name',
        'registration_number',
        'contact_person',
        'phone',
        'city',
        'address',
        'service_areas',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
