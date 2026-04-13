<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BusinessWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'total_funded',
        'total_spent',
        'payment_method',
        'payment_account',
        'is_verified',
        'last_funded_at',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'total_funded' => 'decimal:2',
        'total_spent' => 'decimal:2',
        'is_verified' => 'boolean',
        'last_funded_at' => 'datetime',
    ];

    /**
     * Get the user that owns this wallet
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Add funds to wallet
     */
    public function addFunds($amount, $paymentMethod = null, $paymentAccount = null)
    {
        $this->balance += $amount;
        $this->total_funded += $amount;
        
        if ($paymentMethod) {
            $this->payment_method = $paymentMethod;
        }
        if ($paymentAccount) {
            $this->payment_account = $paymentAccount;
        }
        
        $this->last_funded_at = now();
        $this->save();
        
        return $this;
    }

    /**
     * Deduct funds from wallet
     */
    public function deductFunds($amount)
    {
        if ($this->balance < $amount) {
            throw new \Exception('Insufficient balance');
        }
        
        $this->balance -= $amount;
        $this->total_spent += $amount;
        $this->save();
        
        return $this;
    }

    /**
     * Check if wallet has sufficient balance
     */
    public function hasSufficientBalance($amount)
    {
        return $this->balance >= $amount;
    }

    /**
     * Get available balance
     */
    public function getAvailableBalance()
    {
        return $this->balance;
    }
}
