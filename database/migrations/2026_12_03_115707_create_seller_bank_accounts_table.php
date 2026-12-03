
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_bank_accounts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('seller_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Informasi rekening bank seller
            $table->string('bank_code', 30);
            $table->string('bank_name', 100);
            $table->text('account_number');
            $table->string('account_holder', 150);

            // Status rekening
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);

            $table->string('verification_status', 30)
                ->default('pending');

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->text('verification_note')->nullable();

            $table->timestamps();

            $table->index(['seller_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_bank_accounts');
    }
};
