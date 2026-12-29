
@extends('layouts.app')

@section('title', 'Detail Pembayaran - UIN Mart')

@section('content')

@php
    // Status pesanan dan pembayaran
    $isPaid = $order->payment_status === 'paid';

    $isCancelled = in_array(
        $order->order_status,
        ['cancelled', 'canceled'],
        true
    );

    $isFailed = in_array(
        $order->payment_status,
        ['failed', 'expired', 'cancelled', 'canceled'],
        true
    );

    $isPending = $order->payment_status === 'pending';

    $isMidtrans = in_array(
        $order->payment_method,
        ['qris', 'virtual_account'],
        true
    );

    $isSandbox = \App\Services\MidtransService::allowsFinanceDemo()
        && config('services.midtrans.is_production') === false;

    // Nama metode pembayaran
    $paymentMethod = match ($order->payment_method) {
        'qris' => 'QRIS',
        'virtual_account' => 'Virtual Account',
        'cod' => 'Cash on Delivery (COD)',
        'bank_transfer' => 'Transfer Bank Manual',
        default => ucfirst($order->payment_method ?? '-'),
    };

    // Nama bank Virtual Account
    $bankNames = [
        'bca' => 'Bank BCA',
        'bni' => 'Bank BNI',
        'bri' => 'Bank BRI',
        'mandiri' => 'Bank Mandiri - Bill Payment',
        'permata' => 'Permata Bank',
        'cimb' => 'CIMB Niaga',
    ];

    $bankName = $bankNames[$order->payment_bank]
        ?? '-';

    // Label status pembayaran
    $paymentLabel = match ($order->payment_status) {
        'paid' => 'Lunas',
        'pending' => 'Belum Lunas',
        'failed' => 'Gagal',
        'expired' => 'Kedaluwarsa',
        'refunded' => 'Dana Dikembalikan',
        'cancelled', 'canceled' => 'Dibatalkan',
        default => ucfirst($order->payment_status ?? '-'),
    };

    // Label status pesanan
    $orderLabel = match ($order->order_status) {
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'processing', 'preparing' => 'Sedang Diproses',
        'ready' => 'Pesanan Siap',
        'shipped' => 'Dalam Pengiriman',
        'handed_over' => 'Menunggu Konfirmasi Penerimaan',
        'completed' => 'Pesanan Selesai',
        'cancelled', 'canceled' => 'Dibatalkan',
        default => ucfirst(
            str_replace('_', ' ', $order->order_status ?? '-')
        ),
    };

    // Tampilan berdasarkan status
    if ($isCancelled) {

        $state = 'failed';
        $heading = 'Pesanan Dibatalkan';
        $subtitle = 'Silakan periksa detail pesanan Anda.';

    } elseif ($isPaid) {

        $state = 'success';
        $heading = 'Pembayaran Berhasil!';
        $subtitle = 'Terima kasih telah berbelanja di UIN Mart.';

    } elseif ($isFailed) {

        $state = 'failed';
        $heading = 'Pembayaran Tidak Berhasil';
        $subtitle = 'Silakan periksa informasi pembayaran Anda.';

    } elseif ($isPending) {

        $state = 'pending';
        $heading = 'Pesanan Berhasil Dibuat!';
        $subtitle = 'Pesanan Anda telah tercatat dalam sistem.';

    } else {

        $state = 'neutral';
        $heading = 'Detail Pesanan';
        $subtitle = 'Informasi pesanan dan pembayaran Anda.';

    }

    // Informasi langkah berikutnya
    if ($isCancelled || $isFailed) {

        $nextMessage =
            'Periksa detail pesanan atau hubungi Admin jika Anda membutuhkan bantuan.';

    } elseif ($order->order_status === 'completed') {

        $nextMessage =
            'Pesanan Anda telah selesai. Terima kasih telah berbelanja di UIN Mart.';

    } elseif ($isPaid) {

        $nextMessage =
            'Pantau perkembangan pesanan Anda melalui halaman Pesanan Saya.';

    } elseif ($isPending && $order->payment_method === 'cod') {

        $nextMessage =
            'Siapkan pembayaran sesuai total pesanan saat menerima barang.';

    } elseif ($isPending && $order->payment_method === 'bank_transfer') {

        $nextMessage =
            'Ikuti instruksi transfer dan konfirmasi pembayaran pada detail pesanan.';

    } elseif ($isPending && $isMidtrans) {

        $nextMessage =
            'Selesaikan pembayaran sesuai metode pembayaran yang Anda pilih.';

    } else {

        $nextMessage =
            'Silakan periksa detail pesanan untuk informasi selanjutnya.';

    }
@endphp

<style>
/* Halaman hasil checkout UIN Mart */

.ucs-page {
    max-width: 710px;
    margin: 35px auto;
    padding: 0 18px;
}

.ucs-card {
    background: #ffffff;
    border: 1px solid #eee3e5;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(80, 20, 30, .055);
}

.ucs-top-line {
    height: 7px;
    background: linear-gradient(
        90deg,
        #650b13,
        #a62030,
        #e9b538
    );
}

.ucs-body {
    padding: 35px;
}

/* Bagian status */

.ucs-header {
    text-align: center;
    padding: 10px 0 25px;
}

.ucs-status-icon {
    width: 88px;
    height: 88px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 21px;
    animation: ucsAppear .4s ease both;
}

.ucs-status-icon.success {
    background: #e5f7ed;
    color: #16834b;
    box-shadow: 0 0 0 9px #f3fbf6;
}

.ucs-status-icon.pending {
    background: #fff3d8;
    color: #a16d09;
    box-shadow: 0 0 0 9px #fffbf1;
}

.ucs-status-icon.failed {
    background: #fce8e8;
    color: #b91c1c;
    box-shadow: 0 0 0 9px #fff5f5;
}

.ucs-status-icon.neutral {
    background: #f0f1f4;
    color: #666666;
}

@keyframes ucsAppear {
    from {
        opacity: 0;
        transform: scale(.88);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.ucs-header h1 {
    color: #252525;
    font-size: clamp(23px, 4vw, 30px);
    font-weight: 800;
    margin: 0 0 10px;
}

.ucs-header p {
    color: #777;
    font-size: 14px;
    line-height: 1.6;
    margin: 0 0 17px;
}

.ucs-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
}

.ucs-badge.success {
    color: #16834b;
    background: #e5f7ed;
}

.ucs-badge.pending {
    color: #946600;
    background: #fff3d8;
}

.ucs-badge.failed {
    color: #b91c1c;
    background: #fce8e8;
}

.ucs-badge.neutral {
    color: #666;
    background: #f0f1f4;
}

.ucs-badge-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

/* Total pesanan */

.ucs-total-box {
    background: #faf2f3;
    border: 1px solid #f1e3e5;
    border-radius: 15px;
    padding: 25px 18px;
    text-align: center;
    margin-bottom: 25px;
}

.ucs-total-label {
    color: #826d71;
    font-size: 13px;
    margin-bottom: 10px;
}

.ucs-total-amount {
    color: #800e19;
    font-size: clamp(28px, 5vw, 38px);
    font-weight: 800;
}

/* Detail transaksi */

.ucs-details-heading {
    font-size: 16px;
    color: #333;
    font-weight: 750;
    margin: 0 0 8px;
}

.ucs-detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    padding: 16px 0;
    border-bottom: 1px solid #efedef;
}

.ucs-detail-label {
    font-size: 13px;
    color: #777;
    flex-shrink: 0;
}

.ucs-detail-value {
    text-align: right;
    font-size: 14px;
    color: #292929;
    font-weight: 650;
    overflow-wrap: anywhere;
    min-width: 0;
}

.ucs-detail-value.paid {
    color: #16834b;
}

.ucs-detail-value.pending {
    color: #a16d09;
}

.ucs-detail-value.failed {
    color: #b91c1c;
}

.ucs-detail-value.completed {
    color: #16834b;
}

/* Informasi berikutnya */

.ucs-next {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    background: #f6f7f9;
    padding: 20px;
    border-radius: 13px;
    margin-top: 25px;
}

.ucs-next-icon {
    color: #800e19;
    flex-shrink: 0;
}

.ucs-next strong {
    display: block;
    font-size: 14px;
    margin-bottom: 7px;
}

.ucs-next p {
    color: #666;
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
}

.ucs-error {
    background: #fff0f0;
    border: 1px solid #f1c1c1;
    color: #b91c1c;
    padding: 15px;
    border-radius: 11px;
    margin: 20px 0;
    font-size: 13px;
    line-height: 1.6;
}

.ucs-sandbox {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    color: #956600;
    background: #fff5df;
    border-radius: 9px;
    margin-top: 22px;
    padding: 12px;
    text-align: center;
    font-size: 12px;
}

/* Tombol aksi */

.ucs-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 25px;
}

.ucs-page .ucs-button {
    display: inline-flex !important;
    justify-content: center;
    align-items: center;
    gap: 9px;
    padding: 14px 16px;
    min-height: 47px;
    box-sizing: border-box;
    border-radius: 10px;
    font-weight: 700;
    font-size: 13px;
    text-decoration: none !important;
    text-align: center;
    transition: background .2s ease,
                transform .2s ease;
    opacity: 1 !important;
}

.ucs-page .ucs-primary {
    background: #800e19 !important;
    color: #fff !important;
    border: 1px solid #800e19;
}

.ucs-page .ucs-primary:hover {
    background: #650b13 !important;
    transform: translateY(-1px);
}

.ucs-page .ucs-secondary {
    background: #ffffff !important;
    color: #800e19 !important;
    border: 1px solid #800e19;
}

.ucs-page .ucs-secondary:hover {
    background: #faf0f1 !important;
}

.ucs-pay-button {
    grid-column: 1 / -1;
}

.ucs-button svg {
    flex-shrink: 0;
    stroke: currentColor;
}

.ucs-footer {
    color: #999;
    font-size: 12px;
    text-align: center;
    margin-top: 25px;
}

@media (max-width: 550px) {

    .ucs-page {
        margin: 20px auto;
        padding: 0 12px;
    }

    .ucs-body {
        padding: 23px 18px;
    }

    .ucs-status-icon {
        width: 72px;
        height: 72px;
    }

    .ucs-detail-label {
        flex-shrink: 1;
    }

    .ucs-detail-value {
        font-size: 12px;
    }

    .ucs-actions {
        grid-template-columns: 1fr;
    }

}

@media (prefers-reduced-motion: reduce) {

    .ucs-status-icon {
        animation: none;
    }

    .ucs-button {
        transition: none !important;
    }

}
</style>

<div class="ucs-page">

    <div class="ucs-card">

        <div class="ucs-top-line"></div>

        <div class="ucs-body">

            <!-- Status pembayaran -->
            <div class="ucs-header">

                <div class="ucs-status-icon {{ $state }}">

                    <svg width="43" height="43"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        @if($state === 'success')

                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 3 3 5-6"/>

                        @elseif($state === 'pending')

                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>

                        @elseif($state === 'failed')

                            <circle cx="12" cy="12" r="9"/>
                            <path d="m9 9 6 6m0-6-6 6"/>

                        @else

                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 11v5M12 8h.01"/>

                        @endif

                    </svg>

                </div>

                <h1>{{ $heading }}</h1>

                <p>{{ $subtitle }}</p>

                <span class="ucs-badge {{ $state }}">

                    <span class="ucs-badge-dot"></span>

                    {{ $isCancelled
                        ? 'Pesanan Dibatalkan'
                        : $paymentLabel }}

                </span>

            </div>

            <!-- Total pembayaran -->
            <div class="ucs-total-box">

                <div class="ucs-total-label">

                    {{ $isPaid
                        ? 'Total Pembayaran'
                        : 'Total Pesanan' }}

                </div>

                <div class="ucs-total-amount">

                    Rp {{ number_format(
                        $order->total,
                        0, ',', '.'
                    ) }}

                </div>

            </div>

            <!-- Detail pesanan -->
            <h2 class="ucs-details-heading">
                Detail Transaksi
            </h2>

            <div class="ucs-detail-row">

                <span class="ucs-detail-label">
                    Nomor Pesanan
                </span>

                <strong class="ucs-detail-value">
                    {{ $order->order_number }}
                </strong>

            </div>

            <div class="ucs-detail-row">

                <span class="ucs-detail-label">
                    Metode Pembayaran
                </span>

                <strong class="ucs-detail-value">
                    {{ $paymentMethod }}
                </strong>

            </div>

            @if($order->payment_method === 'virtual_account')

                <div class="ucs-detail-row">

                    <span class="ucs-detail-label">
                        Bank Pembayaran
                    </span>

                    <strong class="ucs-detail-value">
                        {{ $bankName }}
                    </strong>

                </div>

            @endif

            <div class="ucs-detail-row">

                <span class="ucs-detail-label">
                    Status Pembayaran
                </span>

                <strong class="ucs-detail-value
                    {{ $isPaid
                        ? 'paid'
                        : ($isFailed
                            ? 'failed'
                            : ($isPending ? 'pending' : '')) }}">

                    {{ $paymentLabel }}

                </strong>

            </div>

            <div class="ucs-detail-row">

                <span class="ucs-detail-label">
                    Status Pesanan
                </span>

                <strong class="ucs-detail-value
                    {{ $isCancelled
                        ? 'failed'
                        : ($order->order_status === 'completed'
                            ? 'completed'
                            : 'pending') }}">

                    {{ $orderLabel }}

                </strong>

            </div>

            <div class="ucs-detail-row">

                <span class="ucs-detail-label">
                    Tanggal Pesanan
                </span>

                <strong class="ucs-detail-value">

                    {{ \Carbon\Carbon::parse(
                        $order->created_at
                    )->timezone('Asia/Jakarta')
                    ->format('d/m/Y H:i') }} WIB

                </strong>

            </div>

            <!-- Pesan kesalahan pembayaran -->
            @if(session('payment_error'))

                <div class="ucs-error" role="alert">

                    {{ session('payment_error') }}

                </div>

            @endif

            <!-- Informasi langkah berikutnya -->
            <div class="ucs-next">

                <div class="ucs-next-icon">

                    <svg width="25" height="25"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <rect x="4" y="7"
                              width="16" height="14" rx="3"/>

                        <path d="M9 7V5a3 3 0 0 1 6 0v2"/>
                        <path d="m9 14 2 2 4-4"/>

                    </svg>

                </div>

                <div>

                    <strong>Apa selanjutnya?</strong>

                    <p>{{ $nextMessage }}</p>

                </div>

            </div>

            <!-- Tombol aksi -->
            <div class="ucs-actions">

                @if($isPending && !$isCancelled
                    && !session('payment_error'))

                    @if($order->payment_method === 'qris')

                        <a href="{{ route('checkout.qris', $order) }}"
                           class="ucs-button ucs-primary ucs-pay-button">

                            <svg width="19" height="19"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 aria-hidden="true">

                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                                <path d="M14 14h3v3h4v4h-7z"/>

                            </svg>

                            Lanjutkan Pembayaran QRIS

                        </a>

                    @elseif(
                        $order->payment_method === 'virtual_account'
                        && $isSandbox
                    )

                        <a href="{{ route('checkout.va', $order) }}"
                           class="ucs-button ucs-primary ucs-pay-button">

                            <svg width="19" height="19"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 aria-hidden="true">

                                <rect x="3" y="5"
                                      width="18" height="14" rx="3"/>

                                <path d="M3 10h18M7 15h4"/>

                            </svg>

                            Lanjutkan Pembayaran Virtual Account

                        </a>

                    @endif

                @endif

                <!-- Detail pesanan customer -->
                <a href="{{ route('customer.orders.show', $order) }}"
                   class="ucs-button ucs-primary">

                    <svg width="19" height="19"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="m3 7 9-4 9 4v10l-9 4-9-4z"/>
                        <path d="m3 7 9 4 9-4M12 11v10"/>

                    </svg>

                    Lihat Pesanan

                </a>

                <!-- Kembali ke halaman utama -->
                <a href="{{ route('home') }}"
                   class="ucs-button ucs-secondary">

                    <svg width="19" height="19"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         aria-hidden="true">

                        <rect x="4" y="7"
                              width="16" height="14" rx="3"/>

                        <path d="M9 7V5a3 3 0 0 1 6 0v2"/>

                    </svg>

                    Kembali Belanja

                </a>

            </div>

            @if($isMidtrans && $isSandbox)

                <div class="ucs-sandbox">

                    Mode Sandbox — Pembayaran simulasi.
                    Bukan transaksi uang nyata.

                </div>

            @endif

            <div class="ucs-footer">

                UIN MART &middot; UIN Imam Bonjol Padang

            </div>

        </div>

    </div>

</div>

@endsection
