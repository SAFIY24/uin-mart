<?php

namespace Tests\Support;

use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait CreatesMartFixtures
{
    protected function customer(string $role = 'customer'): User
    {
        $key = Str::lower(Str::random(12));

        return User::create([
            'name' => 'Pengguna Uji',
            'username' => $key,
            'email' => $key . '@example.test',
            'password' => 'PasswordUji123!',
            'role' => $role,
        ]);
    }

    protected function product(array $overrides = []): Product
    {
        $category = DB::table('categories')->insertGetId([
            'name' => 'Kategori Uji',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Product::forceCreate(array_merge([
            'category_id' => $category,
            'name' => 'Produk Uji',
            'price' => 20000,
            'stock' => 5,
            'status' => 'active',
            'approval_status' => 'approved',
        ], $overrides));
    }
}
