
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_wallet_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('wallet_id')
                ->constrained('seller_wallets')
                ->restrictOnDelete();

            $table->foreignId('seller_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('order_id')
                ->nullable()
                ->constrained('orders')
                ->restrictOnDelete();

            $table->foreignId('allocation_id')
                ->nullable()
                ->constrained('order_payment_allocations')
                ->restrictOnDelete();

            // Jenis transaksi saldo
            $table->string('type', 40);

            // Nominal transaksi dalam Rupiah
            $table->unsignedBigInteger('amount');

            // Catatan saldo sebelum dan sesudah transaksi
            $table->unsignedBigInteger('available_before')->default(0);
            $table->unsignedBigInteger('available_after')->default(0);

            $table->unsignedBigInteger('held_before')->default(0);
            $table->unsignedBigInteger('held_after')->default(0);

            $table->unsignedBigInteger('withdrawal_before')->default(0);
            $table->unsignedBigInteger('withdrawal_after')->default(0);

            // Mencegah transaksi saldo tercatat lebih dari sekali
            $table->string('reference_key', 191)->unique();

            $table->string('description')->nullable();

            $table->timestamps();

            $table->index(['seller_id', 'created_at']);
            $table->index(['order_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_wallet_transactions');
    }
};
