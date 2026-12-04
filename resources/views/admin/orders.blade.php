
@extends('layouts.admin')

@section('title', $pageTitle . ' · UIN Mart')

@section('admin_content')

@php
    $statusLabels = [
        'pending' => 'Menunggu',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $paymentLabels = [
        'pending' => 'Belum Dibayar',
        'paid' => 'Lunas',
        'failed' => 'Gagal',
    ];
@endphp

<div class="ua-orders-page" id="uinAdminOrdersPage">

    <!-- TIÊU ĐỀ -->
    <div class="ua-main-top">
        <div>
            <p class="ua-eyebrow">ADMIN / PESANAN</p>

           <h1>{{ $pageTitle }}</h1>

            <p class="ua-subtitle">
                Kelola status pembayaran dan pengiriman pesanan UIN Mart.
            </p>
        </div>

        <div class="ua-top-actions">
            <a href="{{ route('admin.index') }}"
               class="ua-btn ua-btn-light">
                ← Dashboard
            </a>
        </div>
    </div>

    <!-- THỐNG KÊ ĐƠN TRÊN TRANG HIỆN TẠI -->

<div style="
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
    margin-bottom:22px;
">

    @foreach([
        'all' => 'Semua Pesanan',
        'admin' => 'Pesanan Admin',
        'seller' => 'Pesanan Seller'
    ] as $key => $label)

        <a
            data-order-filter-ajax="true"
            href="{{ route('admin.orders', [
                'owner' => $key
            ]) }}"
            class="ua-btn {{ $owner === $key
                ? 'ua-btn-primary'
                : 'ua-btn-light' }}"
            @if($owner === $key)
                aria-current="page"
            @endif
            style="gap:8px;"
        >
            {{ $label }}

            <span style="
                display:inline-flex;
                align-items:center;
                justify-content:center;
                min-width:24px;
                height:24px;
                padding:0 7px;
                border-radius:20px;
                font-size:12px;
                background:{{ $owner === $key
                    ? 'rgba(255,255,255,.18)'
                    : '#f8e9eb' }};
                color:{{ $owner === $key
                    ? '#fff'
                    : '#800e19' }};
            ">
                {{ $ownerCounts[$key] }}
            </span>
        </a>

    @endforeach

</div>

<section class="ua-order-stats">

    <div class="ua-panel ua-order-stat">
        <span>Total Pesanan</span>
        <strong>{{ $stats['total'] }}</strong>
        <small>Seluruh pesanan dalam kategori</small>
    </div>

    <div class="ua-panel ua-order-stat">
        <span>Menunggu Diproses</span>
        <strong>{{ $stats['pending'] }}</strong>
        <small>Pesanan menunggu penanganan</small>
    </div>

    <div class="ua-panel ua-order-stat">
        <span>Dalam Proses</span>
        <strong>{{ $stats['processing'] }}</strong>
        <small>Diproses atau dikirim</small>
    </div>

    <div class="ua-panel ua-order-stat">
        <span>Selesai</span>
        <strong>{{ $stats['completed'] }}</strong>
        <small>Pesanan telah selesai</small>
    </div>

</section>


    <!-- DANH SÁCH ĐƠN HÀNG -->
    <section class="ua-panel ua-orders-panel">

        <div class="ua-panel-title">
            <div>
                <h2>Daftar Pesanan</h2>
                <p>
                    Total {{ $orders->total() }} pesanan terdaftar.
                    Menampilkan {{ $orders->count() }} pesanan pada halaman ini.
                </p>
            </div>
        </div>

<form
    method="GET"
    action="{{ route('admin.orders') }}"
    class="ua-search-form"
    style="margin-bottom:18px;"
>
    <input
        type="hidden"
        name="owner"
        value="{{ $owner }}"
    >

    <input
        type="search"
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari nomor pesanan atau pelanggan..."
        aria-label="Cari pesanan"
    >

    <button type="submit">
        Cari Pesanan
    </button>

    @if(request()->filled('q'))
        <a
            data-order-filter-ajax="true"
            href="{{ route('admin.orders', [
                'owner' => $owner
            ]) }}"
        >
            Reset
        </a>
    @endif

</form>

        <div class="ua-table-scroll">
            <table class="ua-table ua-orders-table">

                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Total Pesanan</th>
                        <th>Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                        <tr>

                            <!-- MÃ ĐƠN -->
                            <td>
 <strong>{{ $order->order_number }}</strong>

@php
    $hasAdmin = $order->items->contains(
        fn($item) => $item->seller_id === null
    );

    $hasSeller = $order->items->contains(
        fn($item) => $item->seller_id !== null
    );
@endphp

<div style="
    display:flex;
    flex-wrap:wrap;
    gap:5px;
    margin-top:7px;
">
    @if($hasAdmin)
        <span style="
            background:#f8e9eb;
            color:#800e19;
            padding:4px 8px;
            border-radius:6px;
            font-size:11px;
            font-weight:700;
        ">
            Admin
        </span>
    @endif

    @if($hasSeller)
        <span style="
            background:#eaf2ff;
            color:#205caa;
            padding:4px 8px;
            border-radius:6px;
            font-size:11px;
            font-weight:700;
        ">
            Seller
        </span>
    @endif
</div>

                                <a href="{{ route('admin.orders.show', $order) }}"
   style="display:inline-block;margin-top:8px;color:#800e19;font-weight:700;font-size:12px;">
    Lihat Detail →
</a>

                                <small>
                                    {{ $order->created_at?->format('d/m/Y H:i') }}
                                </small>
                            </td>

                            <!-- KHÁCH HÀNG -->
                            <td>
                                <strong>{{ $order->customer_name }}</strong>
                                <small>{{ $order->phone }}</small>
                            </td>

                            <!-- SẢN PHẨM TRONG ĐƠN -->
                            <td>
                                <details class="ua-order-details">
                                    <summary>
                                        {{ $order->items->count() }} produk
                                    </summary>

                                    <div class="ua-order-items">
                                        @forelse($order->items as $item)
                                            <div class="ua-order-item">
                                                <span>
                                                    {{ $item->product_name }}
                                                    × {{ $item->quantity }}
                                                </span>

                                                <strong>
                                                    Rp {{ number_format(
                                                        $item->subtotal,
                                                        0,
                                                        ',',
                                                        '.'
                                                    ) }}
                                                </strong>
                                            </div>
                                        @empty
                                            <p>Tidak ada detail produk.</p>
                                        @endforelse
                                    </div>
                                </details>
                            </td>

                            <!-- TỔNG TIỀN -->
                            <td>
                                <strong class="ua-order-total">
                                    Rp {{ number_format(
                                        $order->total,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </strong>
                            </td>

                            <!-- FORM CẬP NHẬT -->
                            <td colspan="3">

                                <form
                                    method="POST"
                                    action="{{ route('admin.orders.update', $order) }}"
                                    class="ua-order-update-form"
                                >
                                    @csrf
                                    @method('PATCH')

<div class="ua-order-control">

    <label>Pembayaran</label>

    <span style="
        display:inline-flex;
        padding:9px 12px;
        border-radius:7px;
        font-size:12px;
        font-weight:700;
        background:{{ $order->payment_status === 'paid'
            ? '#e5f5eb'
            : '#fff3dd' }};
        color:{{ $order->payment_status === 'paid'
            ? '#168353'
            : '#986000' }};
    ">
        {{ $paymentLabels[$order->payment_status]
            ?? $order->payment_status }}
    </span>

</div>

                                    <div class="ua-order-control">

                                        <label for="status-{{ $order->id }}">
                                            Status Pesanan
                                        </label>

                                        <select
                                            id="status-{{ $order->id }}"
                                            name="order_status"
                                            aria-label="Status pesanan {{ $order->order_number }}"
                                            required
                                        >
                                            @foreach($statusLabels as $value => $label)
                                                <option
                                                    value="{{ $value }}"
                                                    @selected($order->order_status === $value)
                                                >
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>

                                    <button
                                        type="submit"
                                        class="ua-btn ua-btn-primary ua-order-save"
                                    >
                                        Simpan
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="ua-empty">
                                Belum ada pesanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="ua-pagination">
       @include('components.order-pagination', ['orders' => $orders])
        </div>

    </section>

</div>

@endsection
@push('scripts')
<script src="{{ asset('assets/uin-admin-orders-ajax.js') }}?v=1" defer></script>
@endpush
