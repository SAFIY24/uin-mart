@extends('layouts.app')

@section('content')
<section class="panel center">

    <h1>Pembayaran QRIS</h1>

    <p>
        Nomor pesanan:
        <strong>{{ $order->order_number }}</strong>
    </p>

    <p>
        Total pembayaran:
        <strong>
            Rp {{ number_format($paymentTransaction->gross_amount, 0, ',', '.') }}
        </strong>
    </p>

    <h3>Scan QR Code untuk Membayar</h3>

    @if ($paymentTransaction->qr_url)
    <div style="margin: 20px auto;">
        <img
            src="{{ $paymentTransaction->qr_url }}"
            alt="QR Code Pembayaran"
            style="max-width: 280px; width: 100%; height: auto;">
    </div>
    @else
    <p>QR Code belum tersedia.</p>
    @endif

    <p>
        Status pembayaran:
        <strong id="qris-status">{{ $paymentTransaction->status }}</strong>
    </p>

    <p id="qris-message">
        Silakan lakukan pembayaran melalui aplikasi
        yang mendukung QRIS. Halaman ini akan berubah otomatis
        setelah pembayaran diterima.
    </p>

    <a class="btn uin-back-home" href="{{ route('home') }}">
        Kembali ke Beranda
    </a>

</section>

<script>
    (function() {
        var statusUrl = @json(route('checkout.qris.status', $order));
        var statusEl = document.getElementById('qris-status');
        var messageEl = document.getElementById('qris-message');
        var timer = null;

        var finalMessages = {
            expire: 'QRIS sudah kedaluwarsa. Silakan hubungi admin atau buat pesanan baru.',
            cancel: 'Pembayaran dibatalkan.',
            deny: 'Pembayaran ditolak.',
            failure: 'Pembayaran gagal.'
        };

        function check() {
            fetch(statusUrl, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(function(r) {
                    return r.json();
                })
                .then(function(data) {
                    statusEl.textContent = data.paid ? 'paid (lunas)' : data.status;

                    if (data.paid) {
                        clearInterval(timer);
                        messageEl.textContent = 'Pembayaran diterima! Mengalihkan...';
                        setTimeout(function() {
                            window.location.href = data.redirect;
                        }, 1500);
                    } else if (finalMessages[data.status]) {
                        clearInterval(timer);
                        messageEl.textContent = finalMessages[data.status];
                    }
                })
                .catch(function() {
                    /* abaikan, akan dicoba lagi pada putaran berikutnya */
                });
        }

        timer = setInterval(check, 4000);
        check();
    })();
</script>
@endsection
