<?php

namespace App\Services;

class MidtransPaymentVerifier
{
    // Memeriksa jenis pembayaran yang dikelola Midtrans
    public function supports(string $method): bool
    {
        return in_array($method, [
            'qris',
            'virtual_account',
        ], true);
    }

    // Memastikan jenis transaksi sesuai metode pembayaran
    public function matchesType(
        string $method,
        string $type
    ): bool {

        return match ($method) {

            'qris' => $type === 'qris',

            'virtual_account' => in_array(
                $type,
                ['bank_transfer', 'echannel'],
                true
            ),

            default => false,
        };
    }

    // Mengubah nominal menjadi Rupiah bulat
    private function rupiah(mixed $value): ?int
    {
        $raw = (string) $value;

        if (!preg_match('/^\d{1,15}(?:\.0{1,2})?$/', $raw)) {
            return null;
        }

        return (int) explode('.', $raw)[0];
    }

    // Memastikan identitas dan nominal transaksi sesuai
    public function matches(
        object $order,
        object $payment,
        object $remote
    ): bool {

        if (
            (int) $payment->order_id !== (int) $order->id
            || $payment->provider !== 'midtrans'
            || !$this->supports($order->payment_method)
        ) {
            return false;
        }

        $remoteType = (string) ($remote->payment_type ?? '');

        if (
            !$this->matchesType(
                $order->payment_method,
                $remoteType
            )
            || $remoteType !== $payment->payment_type
        ) {
            return false;
        }

        $orderNumber = (string) $order->order_number;

        $remoteOrder = (string) ($remote->order_id ?? '');

        $remoteTransaction = (string) (
            $remote->transaction_id ?? ''
        );

        if (
            $remoteOrder === ''
            || $remoteTransaction === ''
            || $remoteOrder !== $orderNumber
            || $remoteOrder !== $payment->provider_order_id
            || $remoteTransaction
                !== $payment->provider_transaction_id
            || ($remote->currency ?? '') !== 'IDR'
            || $payment->currency !== 'IDR'
        ) {
            return false;
        }

        $orderAmount = $this->rupiah($order->total);

        $paymentAmount = $this->rupiah(
            $payment->gross_amount
        );

        $remoteAmount = $this->rupiah(
            $remote->gross_amount ?? null
        );

        return $orderAmount !== null
            && $orderAmount > 0
            && $orderAmount === $paymentAmount
            && $orderAmount === $remoteAmount;
    }

    // Memeriksa apakah pembayaran sudah berhasil
    public function isSettled(
        object $order,
        object $payment,
        object $remote
    ): bool {

        if (!$this->matches($order, $payment, $remote)) {
            return false;
        }

        if (
            ($remote->transaction_status ?? '') !== 'settlement'
            || (string) ($remote->status_code ?? '') !== '200'
        ) {
            return false;
        }

        // QRIS harus memiliki status fraud accept
        if ($order->payment_method === 'qris') {
            return ($remote->fraud_status ?? '') === 'accept';
        }

        // Pada VA, fraud_status dapat tidak tersedia
        return !isset($remote->fraud_status)
            || $remote->fraud_status === 'accept';
    }
}
