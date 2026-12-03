
@extends('layouts.app')

@section('title', 'Virtual Account · UIN Mart')

@section('content')

@php
    $banks = [
        'bca' => 'Bank BCA',
        'bni' => 'Bank BNI',
        'bri' => 'Bank BRI',
        'mandiri' => 'Bank Mandiri',
        'permata' => 'Permata Bank',
        'cimb' => 'CIMB Niaga',
    ];

    $bank = $order->payment_bank;
    $bankName = $banks[$bank] ?? strtoupper($bank ?? '');

    $vaNumber = $bank === 'permata'
        ? ($paymentData['permata_va_number'] ?? null)
        : null;

    foreach ($paymentData['va_numbers'] ?? [] as $va) {
        if (($va['bank'] ?? '') === $bank) {
            $vaNumber = $va['va_number'] ?? null;
            break;
        }
    }

    $isPaid = $order->payment_status === 'paid';

    $isFailed = $order->payment_status === 'failed'
        || in_array($order->order_status, ['cancelled', 'canceled'], true);

    $canPay = !$isPaid && !$isFailed;
@endphp

<style>
.va-page {
    max-width: 760px;
    margin: 36px auto;
    padding: 0 18px;
}

.va-card {
    background: #ffffff;
    border: 1px solid #e8e8e8;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0,0,0,.06);
}

.va-header {
    background: linear-gradient(135deg, #650b14, #a21d2c);
    padding: 30px;
    color: #ffffff;
}

.va-header h1 {
    font-size: 26px;
    color: #ffffff !important;
    margin: 0 0 8px;
}

.va-header p {
    color: #f5dce0 !important;
    font-size: 14px;
    margin: 0;
}

.va-body {
    padding: 28px;
}

.va-sandbox {
    padding: 14px;
    background: #fff6df;
    color: #896000;
    border: 1px solid #f0dfaa;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 22px;
}

.va-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fff1cf;
    color: #946600;
    padding: 9px 15px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 700;
}

.va-status.paid {
    background: #dcfce7;
    color: #166534;
}

.va-status.failed {
    background: #fee2e2;
    color: #b91c1c;
}

.va-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin: 24px 0;
}

.va-label {
    color: #777777;
    font-size: 13px;
    margin-bottom: 8px;
}

.va-info {
    color: #292929;
    font-size: 15px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.va-total-box {
    background: #faf4f5;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 24px;
}

.va-total {
    font-size: 32px;
    font-weight: 800;
    color: #800e19;
}

.va-number-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 20px;
    border: 1px dashed #cb969c;
    background: #fffafa;
    border-radius: 12px;
    margin-bottom: 20px;
}

.va-number {
    color: #800e19;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: 1px;
    overflow-wrap: anywhere;
}

.va-copy {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #800e19 !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 9px;
    padding: 12px 18px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    opacity: 1 !important;
}

.va-copy:hover {
    background: #650b14 !important;
}

.va-instruction {
    background: #f6f7f9;
    border-radius: 12px;
    padding: 20px;
    margin-top: 25px;
    font-size: 14px;
    line-height: 1.9;
}

.va-instruction h3 {
    margin: 0 0 12px;
    font-size: 16px;
}

.va-instruction ol {
    padding-left: 20px;
    margin: 0;
}

.va-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 25px;
}

.va-action {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    flex: 1;
    min-width: 180px;
    padding: 13px 20px;
    border-radius: 10px;
    text-decoration: none !important;
    font-size: 14px;
    font-weight: 700;
}

.va-simulator {
    background: #800e19 !important;
    color: #ffffff !important;
}

.va-simulator:hover {
    background: #650b14 !important;
}

.va-back {
    border: 1px solid #dedede;
    background: #ffffff;
    color: #800e19 !important;
}

.va-back:hover {
    background: #faf0f1;
}

@media (max-width: 500px) {
    .va-header,
    .va-body {
        padding: 20px;
    }

    .va-info-grid {
        grid-template-columns: 1fr;
    }

    .va-number {
        font-size: 19px;
    }

    .va-total {
        font-size: 27px;
    }
}

/* Indikator pemeriksaan pembayaran */
.va-payment-monitor {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 18px;
    margin-top: 24px;
    background: #fff7e5;
    border: 1px solid #ecd8a5;
    border-radius: 12px;
    color: #8a6200;
}

.va-payment-monitor strong {
    display: block;
    font-size: 14px;
    margin-bottom: 5px;
}

.va-payment-monitor p {
    font-size: 13px;
    margin: 0;
    line-height: 1.5;
}

.va-spinner {
    display: block;
    width: 25px;
    height: 25px;
    flex-shrink: 0;
    border: 3px solid #ecd8a5;
    border-top-color: #b68920;
    border-radius: 50%;
    animation: vaSpin 1s linear infinite;
}

@keyframes vaSpin {
    to {
        transform: rotate(360deg);
    }
}

.va-payment-monitor.success {
    background: #ecfdf3;
    border-color: #a7dfb9;
    color: #166534;
}

.va-payment-monitor.failed {
    background: #fff0f0;
    border-color: #efb8b8;
    color: #b91c1c;
}

.va-payment-monitor.success .va-spinner,
.va-payment-monitor.failed .va-spinner {
    display: none;
}

</style>

<div class="va-page">

    <div class="va-card">

        <div class="va-header">
            <h1>Pembayaran Virtual Account</h1>
            <p>Pembayaran aman melalui Midtrans.</p>
        </div>

        <div class="va-body">

            <div class="va-sandbox">
                Mode Sandbox — Pembayaran simulasi.
                Jangan melakukan transfer uang nyata.
            </div>

            <span class="va-status {{ $isPaid ? 'paid' : ($isFailed ? 'failed' : '') }}">

                {{ $isPaid
                    ? 'Pembayaran Berhasil'
                    : ($isFailed
                        ? 'Pembayaran Gagal atau Dibatalkan'
                        : 'Menunggu Pembayaran') }}

            </span>

            <div class="va-info-grid">

                <div>
                    <div class="va-label">Nomor Pesanan</div>
                    <div class="va-info">
                        {{ $order->order_number }}
                    </div>
                </div>

                <div>
                    <div class="va-label">Bank Pembayaran</div>
                    <div class="va-info">
                        {{ $bankName }}
                    </div>
                </div>

            </div>

            <div class="va-total-box">

                <div class="va-label">Total Pembayaran</div>

                <div class="va-total">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </div>

            </div>

            @if($canPay)

                @if($bank === 'mandiri')

                    <div class="va-label">Kode Perusahaan</div>

                    <div class="va-number-box">

                        <span class="va-number">
                            {{ $paymentData['biller_code'] ?? '-' }}
                        </span>

                        @if(!empty($paymentData['biller_code']))
                            <button type="button"
                                    class="va-copy"
                                    data-copy="{{ $paymentData['biller_code'] }}">
                                Salin
                            </button>
                        @endif

                    </div>

                    <div class="va-label">Kode Pembayaran</div>

                    <div class="va-number-box">

                        <span class="va-number">
                            {{ $paymentData['bill_key'] ?? '-' }}
                        </span>

                        @if(!empty($paymentData['bill_key']))
                            <button type="button"
                                    class="va-copy"
                                    data-copy="{{ $paymentData['bill_key'] }}">
                                Salin
                            </button>
                        @endif

                    </div>

                @else

                    <div class="va-label">Nomor Virtual Account</div>

                    <div class="va-number-box">

                        <span class="va-number">
                            {{ $vaNumber ?? 'Belum tersedia' }}
                        </span>

                        @if($vaNumber)

                            <button type="button"
                                    class="va-copy"
                                    data-copy="{{ $vaNumber }}">

                                <svg width="17" height="17"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <rect x="8" y="8" width="12"
                                          height="12" rx="2"/>

                                    <path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/>

                                </svg>

                                <span>Salin</span>

                            </button>

                        @endif

                    </div>

                @endif

                <div class="va-instruction">

                    <h3>Cara Pembayaran</h3>

                    <ol>
                        <li>Salin nomor atau kode pembayaran.</li>
                        <li>Buka Midtrans Payment Simulator.</li>
                        <li>Pilih bank yang sesuai.</li>
                        <li>Masukkan nomor pembayaran.</li>
                        <li>Lakukan simulasi pembayaran.</li>
                    </ol>

                </div>

            @endif

            @if($canPay)

    <div id="va-payment-monitor"
         class="va-payment-monitor">

        <span class="va-spinner"></span>

        <div>
            <strong id="va-monitor-title">
                Menunggu Pembayaran
            </strong>

            <p id="va-monitor-message">
                Sistem memeriksa status pembayaran secara otomatis.
            </p>
        </div>

    </div>

@endif

            <div class="va-actions">

                @if($canPay)

                    <a href="https://simulator.sandbox.midtrans.com/"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="va-action va-simulator">

                        Buka Payment Simulator

                    </a>

                @endif

                <a href="{{ route('checkout.success', $order) }}"
                   class="va-action va-back">

                    Lihat Detail Pesanan

                </a>

            </div>

        </div>

    </div>

</div>

<script>
document.querySelectorAll('.va-copy').forEach(function (button) {

    button.addEventListener('click', async function () {

        const original = button.innerHTML;

        try {

            await navigator.clipboard.writeText(
                button.dataset.copy
            );

            button.textContent = 'Berhasil Disalin';

            setTimeout(function () {
                button.innerHTML = original;
            }, 1800);

        } catch (error) {
            alert('Silakan salin nomor pembayaran secara manual.');
        }

    });

});
</script>

@if($canPay)

<script>
(function () {

    const monitor = document.getElementById(
        'va-payment-monitor'
    );

    const title = document.getElementById(
        'va-monitor-title'
    );

    const message = document.getElementById(
        'va-monitor-message'
    );

    const statusUrl = @json(route('checkout.va.status', $order));

    let stopped = false;

    if (!monitor || !title || !message) {
        return;
    }

    async function checkPayment() {

        if (stopped) {
            return;
        }

        let nextDelay = 5000;

        try {

            const response = await fetch(statusUrl, {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',

                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            // Membatasi permintaan jika terlalu banyak
            if (response.status === 429) {

                nextDelay = 60000;

                message.textContent =
                    'Pemeriksaan dijeda sementara.';

                return;
            }

            if ([401, 403, 404].includes(response.status)) {

                stopped = true;

                monitor.classList.add('failed');

                title.textContent =
                    'Pemeriksaan Dihentikan';

                message.textContent =
                    'Silakan masuk kembali atau hubungi Admin.';

                return;
            }

            const data = await response.json();

            // Memastikan sinkronisasi saldo selesai
            if (data.status === 'wallet_sync_pending') {

                title.textContent =
                    'Pembayaran Diterima';

                message.textContent =
                    'Sistem sedang menyinkronkan transaksi.';

                nextDelay = 10000;

                return;
            }

            // Pembayaran berhasil
            if (
                response.ok
                && data.paid === true
                && data.redirect
            ) {

                stopped = true;

                monitor.classList.add('success');

                title.textContent =
                    'Pembayaran Berhasil!';

                message.textContent =
                    'Anda akan diarahkan ke detail pesanan.';

                setTimeout(function () {

                    window.location.href = data.redirect;

                }, 1500);

                return;
            }

            // Pembayaran gagal atau kedaluwarsa
            if (
                response.ok
                && ['expire', 'cancel', 'deny', 'failure']
                    .includes(data.status)
            ) {

                stopped = true;

                monitor.classList.add('failed');

                title.textContent =
                    'Pembayaran Tidak Berhasil';

                message.textContent =
                    'Transaksi gagal atau telah kedaluwarsa.';

                return;
            }

            if (
                data.status === 'verification_failed'
                || data.status === 'none'
            ) {

                stopped = true;

                monitor.classList.add('failed');

                title.textContent =
                    'Pembayaran Belum Terverifikasi';

                message.textContent =
                    'Silakan hubungi Admin.';

                return;
            }

            if (!response.ok) {
                throw new Error('Pemeriksaan gagal');
            }

            title.textContent =
                'Menunggu Pembayaran';

            message.textContent =
                'Status pembayaran diperiksa setiap 5 detik.';

        } catch (error) {

            message.textContent =
                'Koneksi terganggu. Sistem akan mencoba kembali.';

            nextDelay = 10000;

        } finally {

            if (!stopped) {

                setTimeout(checkPayment, nextDelay);

            }

        }

    }

    checkPayment();

})();
</script>

@endif

@endsection
