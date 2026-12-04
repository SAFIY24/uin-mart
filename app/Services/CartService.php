<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    // Mengambil keranjang berdasarkan akun pengguna.
    public static function get(Request $request): array
    {
        if (!$request->user()) {
            return [];
        }

        return DB::table('cart_items')
            ->where('user_id', $request->user()->id)
            ->pluck('quantity', 'product_id')
            ->map(fn ($quantity) => (int) $quantity)
            ->all();
    }

    // Menambahkan produk ke keranjang.
    public static function add(
        Request $request,
        int $productId,
        int $quantity,
        int $stock
    ): array {
        abort_unless($request->user(), 401);

        $userId = $request->user()->id;

        return DB::transaction(function () use (
            $request,
            $userId,
            $productId,
            $quantity,
            $stock
        ) {
            DB::table('users')
                ->where('id', $userId)
                ->lockForUpdate()
                ->first();

            $current = (int) DB::table('cart_items')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->value('quantity');

            $newQuantity = $current + $quantity;

            if ($newQuantity > $stock || $newQuantity > 999) {
                throw ValidationException::withMessages([
                    'stock' => 'Stok tidak mencukupi atau jumlah melebihi batas.',
                ]);
            }

            self::setQuantity(
                $request,
                $productId,
                $newQuantity
            );

            return self::get($request);
        }, 3);
    }

    // Menyimpan atau menghapus jumlah produk.
    public static function setQuantity(
        Request $request,
        int $productId,
        int $quantity
    ): void {
        abort_unless($request->user(), 401);

        $userId = $request->user()->id;

        if ($quantity <= 0) {
            DB::table('cart_items')
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->delete();

            return;
        }

        DB::table('cart_items')->upsert(
            [[
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
                'created_at' => now(),
                'updated_at' => now(),
            ]],
            ['user_id', 'product_id'],
            ['quantity', 'updated_at']
        );
    }

    // Menyimpan perubahan keranjang pengguna.
    public static function saveChanges(
        Request $request,
        array $before,
        array $after
    ): void {
        DB::transaction(function () use (
            $request,
            $before,
            $after
        ) {
            foreach ($before as $id => $quantity) {
                if (!array_key_exists($id, $after)) {
                    self::setQuantity(
                        $request,
                        (int) $id,
                        0
                    );
                }
            }

            foreach ($after as $id => $quantity) {
                if (
                    (int) ($before[$id] ?? 0)
                    !== (int) $quantity
                ) {
                    self::setQuantity(
                        $request,
                        (int) $id,
                        (int) $quantity
                    );
                }
            }
        }, 3);
    }

    // Mengurangi produk setelah pesanan berhasil dibuat.
    public static function consumeOrder(
        Request $request,
        int $orderId
    ): void {
        abort_unless($request->user(), 401);

        $userId = $request->user()->id;

        abort_unless(
            DB::table('orders')
                ->where('id', $orderId)
                ->where('user_id', $userId)
                ->exists(),
            403
        );

        DB::transaction(function () use (
            $userId,
            $orderId
        ) {
            $items = DB::table('order_items')
                ->where('order_id', $orderId)
                ->selectRaw(
                    'product_id, SUM(quantity) as quantity'
                )
                ->groupBy('product_id')
                ->get();

            foreach ($items as $item) {
                $quantity = (int) $item->quantity;

                if ($quantity <= 0) {
                    continue;
                }

                $query = DB::table('cart_items')
                    ->where('user_id', $userId)
                    ->where('product_id', $item->product_id);

                $deleted = (clone $query)
                    ->where('quantity', '<=', $quantity)
                    ->delete();

                if ($deleted === 0) {
                    (clone $query)
                        ->where('quantity', '>', $quantity)
                        ->decrement('quantity', $quantity, [
                            'updated_at' => now(),
                        ]);
                }
            }
        }, 3);
    }

    // Menghitung jumlah produk pada ikon keranjang.
    public static function count(Request $request): int
    {
        return array_sum(self::get($request));
    }
}