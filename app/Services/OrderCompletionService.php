<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderCompletionService
{
    public function sync(Order $order): bool
    {
        // Pesanan harus sudah lunas.
        if ($order->payment_status !== 'paid') {
            return false;
        }

        // Jangan mengubah pesanan yang dibatalkan atau selesai.
        if (in_array($order->order_status, [
            'cancelled',
            'canceled',
            'completed',
        ], true)) {
            return false;
        }

        $items = $order->items()
            ->select('seller_id')
            ->get();

        if ($items->isEmpty()) {
            return false;
        }

        // Periksa produk milik Admin.
        $hasAdminItems = $items->contains(
            fn ($item) => $item->seller_id === null
        );

        // Ambil seluruh Seller dalam pesanan.
        $sellerIds = $items
            ->pluck('seller_id')
            ->filter(fn ($id) => $id !== null)
            ->unique()
            ->values();

        // Periksa seluruh pengiriman Seller.
        $completedSellerIds = DB::table(
            'seller_order_fulfillments'
        )
            ->where('order_id', $order->id)
            ->whereIn('seller_id', $sellerIds->all())
            ->where('status', 'completed')
            ->pluck('seller_id')
            ->unique();

        $allSellersCompleted =
            $completedSellerIds->count()
            === $sellerIds->count();

        // Periksa pengiriman produk Admin.
        $adminCompleted = true;

        if ($hasAdminItems) {
            $adminCompleted = DB::table(
                'admin_order_fulfillments'
            )
                ->where('order_id', $order->id)
                ->where('status', 'completed')
                ->exists();
        }

        // Selesaikan pesanan jika seluruh barang diterima.
        if ($allSellersCompleted && $adminCompleted) {
            $order->update([
                'order_status' => 'completed',
            ]);

            return true;
        }

        return false;
    }
}