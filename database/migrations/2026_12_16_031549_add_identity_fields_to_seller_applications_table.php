
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_applications', function (Blueprint $table) {
            $table->string('full_name', 150)->nullable()->after('user_id');
            $table->string('nik', 16)->nullable()->after('full_name');
            $table->string('ktp_photo')->nullable()->after('nik');
            $table->text('address')->nullable()->after('ktp_photo');
        });
    }

    public function down(): void
    {
        Schema::table('seller_applications', function (Blueprint $table) {
            $table->dropColumn([
                'full_name',
                'nik',
                'ktp_photo',
                'address',
            ]);
        });
    }
};
