<?php

namespace App\Services;

use App\Models\Order;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Transaction;
use RuntimeException;

class MidtransService
{
    public static function allowsFinanceDemo(): bool
    {
        return config('services.midtrans.is_production') === false
            && (app()->environment('local', 'testing')
                || (config('services.midtrans.finance_demo') === true
                    && str_starts_with((string) config('services.midtrans.server_key'), 'SB-Mid-server-')));
    }

    public static function allowsSandboxVA(): bool
    {
        if (config('services.midtrans.is_production') !== false) {
            return false;
        }
        if (app()->environment('local', 'testing')) {
            return true;
        }

        return config('services.midtrans.va_demo') === true
            && str_starts_with((string) config('services.midtrans.server_key'), 'SB-Mid-server-');
    }

    /**
     * Mengatur konfigurasi Midtrans.
     */
    public function __construct()
    {
        $serverKey = config('services.midtrans.server_key');

        if (empty($serverKey)) {
            throw new RuntimeException(
                'Midtrans Server Key belum dikonfigurasi.'
            );
        }

        Config::$serverKey = $serverKey;

        Config::$isProduction = (bool) config(
            'services.midtrans.is_production',
            false
        );

        Config::$isSanitized = true;
    }

    /**
     * Membuat transaksi QRIS melalui Midtrans Core API.
     */
    public function createQris(Order $order): array
    {
        // Pastikan nominal pembayaran berupa Rupiah bulat.
        $total = (string) $order->getRawOriginal('total');

        if (!preg_match('/^\d+(?:\.0{1,2})?$/', $total)) {
            throw new RuntimeException(
                'Nominal pembayaran harus berupa Rupiah bulat.'
            );
        }

        $amount = (int) explode('.', $total)[0];

        if ($amount < 1) {
            throw new RuntimeException(
                'Nominal pembayaran tidak valid.'
            );
        }

        // Data transaksi yang dikirim ke Midtrans.
        $params = [
            'payment_type' => 'qris',

            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => $amount,
            ],

            'qris' => [
                'acquirer' => 'gopay',
            ],
        ];

        // Meminta Midtrans membuat transaksi QRIS.
        $response = CoreApi::charge($params);
        if (!is_object($response)) {
            throw new RuntimeException(
                'Respons Midtrans tidak valid.'
            );
        }

        // Memeriksa respons transaksi.
        if (
            empty($response->transaction_id) ||
            empty($response->order_id)
        ) {
            throw new RuntimeException(
                'Respons transaksi QRIS dari Midtrans tidak lengkap.'
            );
        }

        // Mengambil URL gambar QR Code.
        $qrUrl = null;

        foreach ($response->actions ?? [] as $action) {
            if (($action->name ?? '') === 'generate-qr-code-v2') {
                $qrUrl = $action->url ?? null;
                break;
            }

            if (
                ($action->name ?? '') === 'generate-qr-code' &&
                empty($qrUrl)
            ) {
                $qrUrl = $action->url ?? null;
            }
        }

        if (empty($qrUrl)) {
            throw new RuntimeException(
                'URL QR Code tidak ditemukan pada respons Midtrans.'
            );
        }

        // Mengubah respons SDK menjadi array agar mudah disimpan.
        $responseData = json_decode(
            json_encode($response),
            true
        );

        return [
            'order_id' => $response->order_id,
            'transaction_id' => $response->transaction_id,
            'payment_type' => $response->payment_type ?? 'qris',
            'transaction_status' => $response->transaction_status ?? 'pending',
            'gross_amount' => $response->gross_amount ?? $amount,
            'currency' => $response->currency ?? 'IDR',
            'qr_url' => $qrUrl,
            'transaction_time' => $response->transaction_time ?? null,
            'response_data' => $responseData,
        ];
    }



    /**
     * Membuat pembayaran Virtual Account melalui Midtrans.
     */
    public function createVirtualAccount(
        Order $order,
        string $bank
    ): array {

        // Hanya diizinkan dalam mode Sandbox
        if (
            !self::allowsSandboxVA()
            || config('services.midtrans.is_production') !== false
        ) {
            throw new RuntimeException(
                'Virtual Account hanya tersedia dalam mode Sandbox.'
            );
        }

        $bank = strtolower(trim($bank));

        // Daftar bank yang didukung
        $supportedBanks = [
            'bca',
            'bni',
            'bri',
            'mandiri',
            'permata',
            'cimb',
        ];

        if (!in_array($bank, $supportedBanks, true)) {
            throw new RuntimeException(
                'Bank tidak didukung.'
            );
        }

        // Memastikan nominal berupa Rupiah bulat
        $total = (string) $order->getRawOriginal('total');

        if (!preg_match('/^\d+(?:\.0{1,2})?$/', $total)) {
            throw new RuntimeException(
                'Nominal pembayaran harus berupa Rupiah bulat.'
            );
        }

        $amount = (int) explode('.', $total)[0];

        if ($amount < 1) {
            throw new RuntimeException(
                'Nominal pembayaran tidak valid.'
            );
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => $amount,
            ],
        ];

        // Mandiri menggunakan Bill Payment
        if ($bank === 'mandiri') {

            $params['payment_type'] = 'echannel';

            $params['echannel'] = [
                'bill_info1' => 'Pembayaran:',
                'bill_info2' => 'UIN Mart',
            ];

        } else {

            $params['payment_type'] = 'bank_transfer';

            $params['bank_transfer'] = [
                'bank' => $bank,
            ];
        }

        // Membuat transaksi melalui Midtrans Core API
        $response = CoreApi::charge($params);

        if (
            !is_object($response)
            || empty($response->transaction_id)
            || empty($response->order_id)
        ) {
            throw new RuntimeException(
                'Respons transaksi Midtrans tidak lengkap.'
            );
        }

        if (
            (string) $response->order_id
                !== (string) $order->order_number
            || (string) ($response->payment_type ?? '')
                !== $params['payment_type']
            || ($response->currency ?? '') !== 'IDR'
            || (string) ($response->transaction_status ?? '')
                !== 'pending'
            || (string) ($response->status_code ?? '') !== '201'
        ) {
            throw new RuntimeException(
                'Data transaksi Midtrans tidak sesuai.'
            );
        }

        $responseAmount = (string) ($response->gross_amount ?? '');

        if (
            !preg_match('/^\d+(?:\.0{1,2})?$/', $responseAmount)
            || (int) explode('.', $responseAmount)[0] !== $amount
        ) {
            throw new RuntimeException(
                'Nominal transaksi Midtrans tidak sesuai.'
            );
        }

        $vaNumber = null;
        $billerCode = null;
        $billKey = null;

        // Mengambil nomor pembayaran berdasarkan bank
        if ($bank === 'mandiri') {

            $billerCode = $response->biller_code ?? null;
            $billKey = $response->bill_key ?? null;

            if (!$billerCode || !$billKey) {
                throw new RuntimeException(
                    'Kode pembayaran Mandiri tidak ditemukan.'
                );
            }

        } elseif ($bank === 'permata') {

            $vaNumber = $response->permata_va_number ?? null;

        } else {

            foreach ($response->va_numbers ?? [] as $va) {

                if (($va->bank ?? '') === $bank) {
                    $vaNumber = $va->va_number ?? null;
                    break;
                }
            }
        }

        if (
            $bank !== 'mandiri'
            && empty($vaNumber)
        ) {
            throw new RuntimeException(
                'Nomor Virtual Account tidak ditemukan.'
            );
        }

        $responseData = json_decode(
            json_encode($response),
            true
        );

        return [
            'order_id' => $response->order_id,
            'transaction_id' => $response->transaction_id,
            'payment_type' => $params['payment_type'],
            'transaction_status' =>
                $response->transaction_status,
            'gross_amount' => $amount,
            'currency' => 'IDR',
            'bank' => $bank,
            'va_number' => $vaNumber,
            'biller_code' => $billerCode,
            'bill_key' => $billKey,
            'qr_url' => null,
            'transaction_time' =>
                $response->transaction_time ?? null,
            'expiry_time' =>
                $response->expiry_time ?? null,
            'response_data' => $responseData,
        ];
    }


    /**
     * Mengecek status transaksi langsung ke Midtrans.
     * Tidak membutuhkan URL publik, jadi cocok untuk localhost.
     */
    public function getStatus(string $orderNumber): object
    {
        $response = Transaction::status($orderNumber);

        if (!is_object($response) || empty($response->transaction_status)) {
            throw new RuntimeException(
                'Respons status Midtrans tidak valid.'
            );
        }

        return $response;
    }
}
