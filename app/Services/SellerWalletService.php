<?php

namespace App\Services;

use App\Models\SellerWallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SellerWalletService
{
    // Mendapatkan atau membuat dompet seller
    public function getWallet(int $sellerId): SellerWallet
    {
        return SellerWallet::firstOrCreate([
            'seller_id' => $sellerId,
        ]);
    }

    // Mencatat pendapatan QRIS yang telah diverifikasi
    public function holdOrderIncome(int $orderId): int
    {
        // Fitur saldo ini hanya untuk pengujian Sandbox
        if (
            !\App\Services\MidtransService::allowsFinanceDemo()
            || config('services.midtrans.is_production') !== false
        ) {
            throw ValidationException::withMessages([
                'wallet' => 'Fitur saldo masih dalam tahap pengujian Sandbox.',
            ]);
        }

        // Memeriksa pesanan
        $order = DB::table('orders')
            ->where('id', $orderId)
            ->first();

        if (
            !$order
            || !in_array($order->payment_method, ['qris', 'virtual_account'], true)
            || $order->payment_status !== 'paid'
            || in_array($order->order_status, [
                'cancelled',
                'canceled',
            ], true)
        ) {
            return 0;
        }

        // Memeriksa transaksi pembayaran
        $payment = DB::table('payment_transactions')
            ->where('order_id', $orderId)
            ->where('provider', 'midtrans')
            ->whereIn(
                'payment_type',
                $order->payment_method === 'qris'
                    ? ['qris']
                    : ['bank_transfer', 'echannel']
            )
            ->where('status', 'settlement')
            ->whereNotNull('paid_at')
            ->latest('id')
            ->first();

        if (!$payment) {
            return 0;
        }

        // Memverifikasi langsung melalui Midtrans
        $midtrans = app(MidtransService::class)
            ->getStatus($payment->provider_order_id);

        if (
            ($midtrans->transaction_status ?? '') !== 'settlement'
            || (string) ($midtrans->status_code ?? '') !== '200'
            || !app(MidtransPaymentVerifier::class)
                ->isSettled($order, $payment, $midtrans)
            || ($midtrans->currency ?? '') !== 'IDR'
            || ($midtrans->order_id ?? '') !== $order->order_number
            || ($midtrans->transaction_id ?? '')
            !== $payment->provider_transaction_id
            || (float) ($midtrans->gross_amount ?? 0)
            !== (float) $order->total
            || (float) $payment->gross_amount
            !== (float) $order->total
        ) {
            return 0;
        }

        return DB::transaction(function () use ($orderId, $payment) {

            // Memeriksa kembali status pesanan
            $order = DB::table('orders')
                ->where('id', $orderId)
                ->lockForUpdate()
                ->first();

            if (
                !$order
                || $order->payment_status !== 'paid'
                || !in_array($order->payment_method, ['qris', 'virtual_account'], true)
                || in_array($order->order_status, [
                    'cancelled',
                    'canceled',
                ], true)
                || (float) $order->total
                !== (float) $payment->gross_amount
            ) {
                return 0;
            }

            $currentPayment = DB::table('payment_transactions')
                ->where('id', $payment->id)
                ->lockForUpdate()
                ->first();

            if (
                !$currentPayment
                || $currentPayment->status !== 'settlement'
                || !$currentPayment->paid_at
            ) {
                return 0;
            }

            // Memeriksa keseluruhan alokasi pembayaran
            $allAllocations = DB::table('order_payment_allocations')
                ->where('order_id', $orderId)
                ->lockForUpdate()
                ->get();

            if (
                (int) $allAllocations->sum('amount_due')
                !== (int) $order->total
                || $allAllocations->contains(
                    fn($a) => $a->amount_due < 0
                        || $a->status !== 'paid'
                        || $a->payment_method !== $order->payment_method
                )
            ) {
                return 0;
            }

            $allocations = $allAllocations
                ->where('recipient_type', 'seller');

            $count = 0;

            foreach ($allocations as $allocation) {

                $sellerId = (int) $allocation->recipient_id;
                $amount = (int) $allocation->amount_due;

                // Mencegah pembelian produk sendiri
                if (
                    $sellerId === (int) $order->user_id
                    || $amount <= 0
                ) {
                    continue;
                }

                // Memastikan seller terkait dengan pesanan
                $ownsItems = DB::table('order_items')
                    ->where('order_id', $orderId)
                    ->where('seller_id', $sellerId)
                    ->exists();

                if (!$ownsItems) {
                    continue;
                }

                $wallet = $this->getWallet($sellerId);

                $wallet = SellerWallet::whereKey($wallet->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Referensi unik untuk mencegah saldo ganda
                $reference = 'sandbox-income-held:'
                    . $allocation->id;

                $exists = DB::table('seller_wallet_transactions')
                    ->where('reference_key', $reference)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $heldBefore = (int) $wallet->held_balance;
                $heldAfter = $heldBefore + $amount;

                // Mencatat riwayat transaksi saldo
                DB::table('seller_wallet_transactions')->insert([
                    'wallet_id' => $wallet->id,
                    'seller_id' => $sellerId,
                    'order_id' => $orderId,
                    'allocation_id' => $allocation->id,
                    'type' => 'income_held',
                    'amount' => $amount,

                    'available_before' => $wallet->available_balance,
                    'available_after' => $wallet->available_balance,

                    'held_before' => $heldBefore,
                    'held_after' => $heldAfter,

                    'withdrawal_before' => $wallet->withdrawal_balance,
                    'withdrawal_after' => $wallet->withdrawal_balance,

                    'reference_key' => $reference,

                    'description' =>
                    'Pendapatan Midtrans Sandbox - '
                        . $order->order_number,

                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Menambahkan saldo tertahan
                $wallet->held_balance = $heldAfter;
                $wallet->total_income += $amount;
                $wallet->save();

                $count++;
            }

            return $count;
        }, 3);
    }


    // Melepaskan saldo setelah seluruh pesanan selesai
    public function releaseOrderIncome(int $orderId): int
    {
        // Hanya untuk simulasi Sandbox
        if (
            !\App\Services\MidtransService::allowsFinanceDemo()
            || config('services.midtrans.is_production')
        ) {
            return 0;
        }

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->first();

        if (
            !$order
            || !in_array($order->payment_method, ['qris', 'virtual_account'], true)
            || $order->payment_status !== 'paid'
            || $order->order_status !== 'completed'
        ) {
            return 0;
        }

        // Memastikan transaksi pembayaran tersedia
        $payment = DB::table('payment_transactions')
            ->where('order_id', $orderId)
            ->where('provider', 'midtrans')
            ->whereIn(
                'payment_type',
                $order->payment_method === 'qris'
                    ? ['qris']
                    : ['bank_transfer', 'echannel']
            )
            ->where('status', 'settlement')
            ->whereNotNull('paid_at')
            ->latest('id')
            ->first();

        if (!$payment) {
            return 0;
        }

        // Verifikasi ulang pembayaran melalui Midtrans
        $midtrans = app(MidtransService::class)
            ->getStatus($payment->provider_order_id);

        if (
            ($midtrans->transaction_status ?? '') !== 'settlement'
            || (string) ($midtrans->status_code ?? '') !== '200'
            || !app(MidtransPaymentVerifier::class)
                ->isSettled($order, $payment, $midtrans)
            || ($midtrans->currency ?? '') !== 'IDR'
            || ($midtrans->order_id ?? '') !== $order->order_number
            || ($midtrans->order_id ?? '') !== $payment->provider_order_id
            || ($midtrans->transaction_id ?? '')
            !== $payment->provider_transaction_id
            || (float) ($midtrans->gross_amount ?? 0)
            !== (float) $order->total
            || (float) $payment->gross_amount
            !== (float) $order->total
        ) {
            return 0;
        }

        return DB::transaction(function () use ($orderId, $payment) {

            // Memeriksa kembali status pesanan
            $order = DB::table('orders')
                ->where('id', $orderId)
                ->lockForUpdate()
                ->first();

            if (
                !$order
                || $order->payment_status !== 'paid'
                || $order->order_status !== 'completed'
                || !in_array($order->payment_method, ['qris', 'virtual_account'], true)
                || (float) $order->total
                !== (float) $payment->gross_amount
            ) {
                return 0;
            }

            $currentPayment = DB::table('payment_transactions')
                ->where('id', $payment->id)
                ->lockForUpdate()
                ->first();

            if (
                !$currentPayment
                || $currentPayment->status !== 'settlement'
                || !$currentPayment->paid_at
                || $currentPayment->provider_transaction_id
                !== $payment->provider_transaction_id
                || (float) $currentPayment->gross_amount
                !== (float) $order->total
            ) {
                return 0;
            }

            // Memeriksa seluruh produk dalam pesanan
            $items = DB::table('order_items')
                ->where('order_id', $orderId)
                ->get();

            if ($items->isEmpty()) {
                return 0;
            }

            $sellerIds = $items
                ->pluck('seller_id')
                ->filter(fn($id) => $id !== null)
                ->unique();

            // Memastikan seluruh pengiriman seller selesai
            foreach ($sellerIds as $sellerId) {

                $completed = DB::table('seller_order_fulfillments')
                    ->where('order_id', $orderId)
                    ->where('seller_id', $sellerId)
                    ->where('status', 'completed')
                    ->whereNotNull('completed_at')
                    ->exists();

                if (!$completed) {
                    return 0;
                }
            }

            // Memastikan pengiriman produk admin selesai
            if ($items->contains(
                fn($item) => $item->seller_id === null
            )) {
                $adminCompleted = DB::table('admin_order_fulfillments')
                    ->where('order_id', $orderId)
                    ->where('status', 'completed')
                    ->whereNotNull('completed_at')
                    ->exists();

                if (!$adminCompleted) {
                    return 0;
                }
            }

            // Memeriksa alokasi pembayaran
            $allAllocations = DB::table('order_payment_allocations')
                ->where('order_id', $orderId)
                ->lockForUpdate()
                ->get();

            if (
                (int) $allAllocations->sum('amount_due')
                !== (int) $order->total
                || $allAllocations->contains(
                    fn($a) => $a->amount_due < 0
                        || $a->status !== 'paid'
                        || $a->payment_method !== $order->payment_method
                )
            ) {
                return 0;
            }

            $allocations = $allAllocations
                ->where('recipient_type', 'seller');

            $count = 0;

            foreach ($allocations as $allocation) {

                $sellerId = (int) $allocation->recipient_id;
                $amount = (int) $allocation->amount_due;

                if (
                    $amount <= 0
                    || $sellerId === (int) $order->user_id
                    || !$sellerIds->contains($sellerId)
                ) {
                    continue;
                }


                // Memastikan pendapatan pernah dicatat
                $heldTransaction = DB::table('seller_wallet_transactions')
                    ->where('reference_key', 'sandbox-income-held:' . $allocation->id)
                    ->where('order_id', $orderId)
                    ->where('seller_id', $sellerId)
                    ->where('allocation_id', $allocation->id)
                    ->lockForUpdate()
                    ->first();

                // Memastikan transaksi awal tersedia dan nominal sesuai
                if (
                    !$heldTransaction
                    || (int) $heldTransaction->amount !== $amount
                    || $heldTransaction->type !== 'income_held'
                ) {
                    continue;
                }

                $wallet = SellerWallet::where('seller_id', $sellerId)
                    ->lockForUpdate()
                    ->first();

                if (!$wallet) {
                    continue;
                }

                // Jangan melepaskan alokasi yang telah dikembalikan
                if (
                    DB::table('seller_wallet_transactions')
                    ->where('allocation_id', $allocation->id)
                    ->where('type', 'refund')
                    ->exists()
                ) {
                    continue;
                }

                // Memastikan wallet dan saldo tertahan sesuai
                if (
                    (int) $wallet->id !== (int) $heldTransaction->wallet_id
                    || (int) $wallet->held_balance < $amount
                ) {
                    continue;
                }

                $availableBefore = (int) $wallet->available_balance;
                $heldBefore = (int) $wallet->held_balance;

                $availableAfter = $availableBefore + $amount;
                $heldAfter = $heldBefore - $amount;

                // Memperbarui transaksi yang sama, bukan membuat transaksi baru
                $updated = DB::table('seller_wallet_transactions')
                    ->where('id', $heldTransaction->id)
                    ->where('type', 'income_held')
                    ->update([
                        'type' => 'income_released',
                        'available_before' => $availableBefore,
                        'available_after' => $availableAfter,
                        'held_before' => $heldBefore,
                        'held_after' => $heldAfter,
                        'description' =>
                        'Saldo tersedia Midtrans Sandbox - '
                            . $order->order_number,
                        'updated_at' => now(),
                    ]);

                // Memastikan transaksi berhasil diperbarui
                if ($updated !== 1) {
                    continue;
                }

                // Memindahkan saldo tanpa menambah total pendapatan
                $wallet->available_balance = $availableAfter;
                $wallet->held_balance = $heldAfter;
                $wallet->save();

                $count++;
            }
            return $count;
        }, 3);
    }
}
