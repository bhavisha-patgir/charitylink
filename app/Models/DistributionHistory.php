<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DistributionHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'ngo_id',
        'donation_id',
        'item_name',
        'quantity',
        'distributed_to',
        'distribution_date',
    ];

    protected $casts = [
        'distribution_date' => 'date',
    ];

    public function ngo()
    {
        return $this->belongsTo(User::class, 'ngo_id');
    }

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}
