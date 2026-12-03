
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_wallets', function (Blueprint $table) {
            $table->id();

            // Setiap seller memiliki satu dompet
            $table->foreignId('seller_id')
                ->unique()
                ->constrained('users')
                ->restrictOnDelete();

            // Saldo dalam satuan Rupiah
            $table->unsignedBigInteger('available_balance')->default(0);
            $table->unsignedBigInteger('held_balance')->default(0);
            $table->unsignedBigInteger('withdrawal_balance')->default(0);

            // Ringkasan pendapatan
            $table->unsignedBigInteger('total_income')->default(0);
            $table->unsignedBigInteger('total_withdrawn')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_wallets');
    }
};
