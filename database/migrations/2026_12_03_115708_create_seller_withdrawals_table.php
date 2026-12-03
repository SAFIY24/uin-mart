
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_withdrawals', function (Blueprint $table) {
            $table->id();

            $table->string('withdrawal_number', 60)->unique();

            $table->foreignId('seller_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('wallet_id')
                ->constrained('seller_wallets')
                ->restrictOnDelete();

            $table->foreignId('bank_account_id')
                ->constrained('seller_bank_accounts')
                ->restrictOnDelete();

            // Salinan rekening saat penarikan diajukan
            $table->string('bank_name', 100);
            $table->text('account_number');
            $table->string('account_holder', 150);

            // Nominal penarikan
            $table->unsignedBigInteger('amount');
            $table->unsignedBigInteger('admin_fee')->default(0);
            $table->unsignedBigInteger('net_amount');

            // Status penarikan dana
            $table->string('status', 30)->default('pending');

            // Informasi persetujuan admin
            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('rejected_at')->nullable();

            // Bukti dan referensi pencairan
            $table->string('transfer_reference')->nullable()->unique();
            $table->string('transfer_proof')->nullable();

            $table->text('seller_note')->nullable();
            $table->text('admin_note')->nullable();

            $table->timestamps();

            $table->index(['seller_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_withdrawals');
    }
};
