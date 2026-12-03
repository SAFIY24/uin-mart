<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerBankAccount extends Model
{
    protected $fillable = [
        'bank_code',
        'bank_name',
        'account_number',
        'account_holder',
    ];

    protected $hidden = [
        'account_number',
    ];

    protected $casts = [
        'account_number' => 'encrypted',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getMaskedAccountNumberAttribute(): string
    {
        return '****' . substr(
            (string) $this->account_number,
            -4
        );
    }

    public function withdrawals()
    {
        return $this->hasMany(
            SellerWithdrawal::class,
            'bank_account_id'
        );
    }
}
