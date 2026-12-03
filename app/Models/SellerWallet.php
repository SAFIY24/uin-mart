<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerWallet extends Model
{
    protected $fillable = [
        'seller_id',
    ];

    protected $casts = [
        'available_balance' => 'integer',
        'held_balance' => 'integer',
        'withdrawal_balance' => 'integer',
        'total_income' => 'integer',
        'total_withdrawn' => 'integer',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function transactions()
    {
        return $this->hasMany(
            SellerWalletTransaction::class,
            'wallet_id'
        );
    }

    public function withdrawals()
    {
        return $this->hasMany(
            SellerWithdrawal::class,
            'wallet_id'
        );
    }
}
