<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'target_amount',
        'raised_amount',
        'status',
        'deadline',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];
}
