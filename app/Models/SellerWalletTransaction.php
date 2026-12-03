<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerWalletTransaction extends Model
{
    protected $guarded = ['*'];

    protected $casts = [
        'amount' => 'integer',
        'available_before' => 'integer',
        'available_after' => 'integer',
        'held_before' => 'integer',
        'held_after' => 'integer',
        'withdrawal_before' => 'integer',
        'withdrawal_after' => 'integer',
    ];

    public function wallet()
    {
        return $this->belongsTo(
            SellerWallet::class,
            'wallet_id'
        );
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
