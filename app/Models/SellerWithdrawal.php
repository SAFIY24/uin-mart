<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerWithdrawal extends Model
{
    protected $guarded = ['*'];

    protected $hidden = [
        'account_number',
    ];

    protected $casts = [
        'account_number' => 'encrypted',
        'amount' => 'integer',
        'admin_fee' => 'integer',
        'net_amount' => 'integer',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function wallet()
    {
        return $this->belongsTo(
            SellerWallet::class,
            'wallet_id'
        );
    }

    public function bankAccount()
    {
        return $this->belongsTo(
            SellerBankAccount::class,
            'bank_account_id'
        );
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getMaskedAccountNumberAttribute(): string
    {
        return '****' . substr(
            (string) $this->account_number,
            -4
        );
    }
}
