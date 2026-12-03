<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\SellerApplication;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat kategori produk
        $categories = [
            'Elektronik & Aksesoris',
            'Fashion Mahasiswa',
            'Buku & Alat Tulis',
            'Perlengkapan Kuliah',
            'Kebutuhan Kos',
            'Makanan & Minuman',
            'Olahraga',
            'Lainnya',
        ];

        foreach ($categories as $name) {
            DB::table('categories')->updateOrInsert(
                ['name' => $name],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // Akun demo hanya untuk local dan testing
        if (!app()->environment('local', 'testing')) {
            return;
        }

        DB::transaction(function () {

            // ==========================
            // AKUN ADMIN
            // ==========================

            $admin = User::firstOrNew([
                'email' => 'admin@gmail.com',
            ]);

            if (!$admin->exists) {
                $admin->name = 'Administrator';
                $admin->username = 'admin';
                $admin->nim = '9999999901';
            }

            $admin->password = Hash::make('abc12345');
            $admin->role = 'admin';
            $admin->save();

            // ==========================
            // AKUN USER
            // ==========================

            $user = User::firstOrNew([
                'email' => 'user@gmail.com',
            ]);

            if (!$user->exists) {
                $user->name = 'User UIN Mart';
                $user->username = 'user';
                $user->nim = '9999999902';
            }

            $user->password = Hash::make('abc12345');
            $user->role = 'customer';
            $user->save();

            // ==========================
            // AKTIVASI SELLER
            // ==========================

            SellerApplication::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'shop_name' => 'UIN Mart Store',
                    'phone' => '080000000001',
                    'description' => 'Toko demo UIN Mart',
                    'status' => 'approved',
                    'reviewed_by' => $admin->id,
                    'reviewed_at' => now(),
                ]
            );

        });
    }
}
