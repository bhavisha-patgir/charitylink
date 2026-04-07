<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'ngo_id',
        'item_name',
        'category',
        'quantity_available',
        'status',
    ];

    public function ngo()
    {
        return $this->belongsTo(User::class, 'ngo_id');
    }
}
