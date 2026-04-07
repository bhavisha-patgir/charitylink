<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_credits',
        'last_updated',
    ];

    protected $casts = [
        'last_updated' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Recalculate total credits based on transactions.
     */
    public function recalculateTotal()
    {
        $earned = CreditTransaction::where('user_id', $this->user_id)
            ->where('transaction_type', 'earned')
            ->sum('credits');
            
        $spent = CreditTransaction::where('user_id', $this->user_id)
            ->where('transaction_type', 'spent')
            ->sum('credits');
            
        $newTotal = $earned - $spent;
        
        if ($this->total_credits != $newTotal) {
            $this->total_credits = $newTotal;
            $this->save();
        }
        
        return $this->total_credits;
    }
}
