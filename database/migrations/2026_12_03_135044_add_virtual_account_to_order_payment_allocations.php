<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_payment_allocations', function (Blueprint $table) {
            $table->enum('payment_method', [
                'cod',
                'bank_transfer',
                'qris',
                'virtual_account',
            ])->change();
        });
    }

    public function down(): void
    {
        // Mencegah rollback apabila transaksi VA sudah tersedia
        if (
            DB::table('order_payment_allocations')
                ->where('payment_method', 'virtual_account')
                ->exists()
        ) {
            throw new \RuntimeException(
                'Rollback tidak dapat dilakukan karena transaksi Virtual Account sudah tersedia.'
            );
        }

        Schema::table('order_payment_allocations', function (Blueprint $table) {
            $table->enum('payment_method', [
                'cod',
                'bank_transfer',
                'qris',
            ])->change();
        });
    }
};