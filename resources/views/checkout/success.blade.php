@extends('layouts.app')

@section('content')
<section class="panel center">

    <h1>Pesanan Berhasil Dibuat!</h1>

    <p>Nomor pesanan: <strong>{{ $order->order_number }}</strong></p>
    <p>Total: Rp {{ number_format($order->total, 0, ',', '.') }}</p>
    <p>Status pembayaran: {{ $order->payment_status }}</p>

    @if (session('payment_error'))
        <p style="color:#b91c1c;">{{ session('payment_error') }}</p>
    @endif

    @if ($order->payment_method === 'qris' && $order->payment_status === 'pending')
        <a class="btn" href="{{ route('checkout.qris', $order) }}">
            Bayar dengan QRIS
        </a>
    @endif

    <a class="btn" href="{{ route('home') }}">Kembali Belanja</a>

</section>
@endsection
