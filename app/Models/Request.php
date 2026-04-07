<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'quantity_needed',
        'delivery_address',
        'city',
        'priority',
        'status',
        'urgency',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
