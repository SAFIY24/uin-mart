
@extends('layouts.admin')

@section('title', 'Keuangan Admin · UIN Mart')

@section('admin_content')

<style>
    .af-hero {
        background: linear-gradient(125deg, #650b13, #a62030);
        color: #fff;
        padding: 32px;
        border-radius: 17px;
        margin-bottom: 22px;
        box-shadow: 0 8px 22px rgba(128,14,25,.12);
    }

    .af-hero-label {
        font-size: 14px;
        opacity: .9;
    }

    .af-hero-amount {
        font-size: clamp(28px, 4vw, 40px);
        font-weight: 800;
        margin: 12px 0;
        color: #fff;
    }

    .af-hero small {
        color: #f0cdd2;
        line-height: 1.7;
    }

    .af-notice {
        background: #fff4d8;
        color: #956600;
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 20px;
        font-size: 13px;
        line-height: 1.6;
    }

    .af-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .af-card {
        background: #fff;
        border: 1px solid #eadfe2;
        border-radius: 14px;
        padding: 22px;
        min-width: 0;
    }

    .af-card span {
        color: #777;
        font-size: 13px;
    }

    .af-card strong {
        display: block;
        margin: 12px 0 8px;
        font-size: clamp(17px, 1.7vw, 23px);
        color: #800e19;
        overflow-wrap: anywhere;
    }

    .af-card small {
        color: #888;
        font-size: 12px;
    }

    .af-summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .af-summary-grid h2 {
        margin: 0 0 20px;
        font-size: 18px;
        color: #800e19;
    }

    .af-bar-row {
        margin-bottom: 18px;
    }

    .af-bar-label {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .af-bar-label strong {
        color: #800e19;
    }

    .af-bar-track {
        height: 11px;
        border-radius: 20px;
        background: #f5e7e9;
        overflow: hidden;
    }

    .af-bar-fill {
        height: 100%;
        background: #800e19;
        border-radius: 20px;
        transition: width .2s ease;
    }

    .af-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 16px 0;
        border-bottom: 1px solid #eee5e7;
        font-size: 13px;
    }

    .af-summary-row:last-child {
        border-bottom: 0;
    }

    .af-filter {
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        margin: 20px 0;
    }

    .af-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        flex: 1;
        min-width: 135px;
    }

    .af-field label {
        font-size: 12px;
        color: #65545a;
        font-weight: 700;
    }

    .af-field input,
    .af-field select {
        width: 100%;
        min-height: 43px;
        box-sizing: border-box;
        border: 1px solid #e6dcde;
        border-radius: 8px;
        background: #fff;
        padding: 10px 12px;
        color: #30252a;
        font-size: 13px;
    }

    .af-filter-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .af-history .ua-table {
        min-width: 930px;
    }

    .af-history .ua-table td {
        vertical-align: middle;
    }

    .af-history small {
        display: block;
        color: #999;
        font-size: 11px;
        margin-top: 6px;
    }

    .af-money {
        color: #800e19;
        font-weight: 800;
        white-space: nowrap;
    }

    .af-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .af-paid {
        color: #14794d;
        background: #e5f5eb;
    }

    .af-pending {
        color: #986000;
        background: #fff3dd;
    }

    .af-other {
        color: #777;
        background: #eee;
    }

    .af-history .ua-pagination {
        margin-top: 22px;
    }

    @media (max-width: 1000px) {
        .af-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .af-summary-grid {
            grid-template-columns: 1fr;
        }

        .af-hero {
            padding: 23px;
        }

        .af-card {
            padding: 16px;
        }
    }
</style>

@php
    $rupiah = fn($amount) =>
        'Rp ' . number_format($amount, 0, ',', '.');

    $methodLabels = [
        'cod' => 'COD',
        'qris' => 'QRIS',
        'virtual_account' => 'Virtual Account',
        'bank_transfer' => 'Transfer Bank',
    ];

    $statusLabels = [
        'paid' => 'Lunas',
        'pending' => 'Menunggu',
        'expired' => 'Kedaluwarsa',
        'failed' => 'Gagal',
        'cancelled' => 'Dibatalkan',
        'denied' => 'Ditolak',
    ];

    $financeCards = [
        [
            'label' => 'Pendapatan COD',
            'amount' => $stats['cod'],
            'description' => 'Pembayaran langsung',
        ],
        [
            'label' => 'Pendapatan QRIS',
            'amount' => $stats['qris'],
            'description' => 'Pembayaran melalui QRIS',
        ],
        [
            'label' => 'Virtual Account',
            'amount' => $stats['virtual_account'],
            'description' => 'Pembayaran melalui VA',
        ],
        [
            'label' => 'Tagihan Pending',
            'amount' => $stats['pending'],
            'description' => $stats['pending_count'] . ' alokasi menunggu',
        ],
    ];
@endphp

<div id="uinAdminFinancePage">

    <div class="ua-main-top">

        <div>
            <p class="ua-eyebrow">ADMIN / KEUANGAN</p>
            <h1>Keuangan Admin</h1>

            <p class="ua-subtitle">
                Pantau pembayaran dan pendapatan produk resmi UIN Mart.
            </p>
        </div>

        <div class="ua-top-actions">
            <a
                href="{{ route('admin.orders', ['owner' => 'admin']) }}"
                class="ua-btn ua-btn-light"
            >
                Pesanan Admin &rarr;
            </a>
        </div>

    </div>

    @if($isSandbox)
        <div class="af-notice">
            <strong>Mode Sandbox</strong> &mdash;
            Data pembayaran merupakan simulasi pengujian.
            Tidak ada pencairan uang nyata melalui Midtrans.
        </div>
    @endif

    <div class="af-hero">

        <div class="af-hero-label">
            Total Pembayaran Admin Terkonfirmasi
        </div>

        <div class="af-hero-amount">
            {{ $rupiah($stats['total']) }}
        </div>

        <small>
            {{ $stats['paid_count'] }} transaksi lunas
            &middot; Khusus alokasi produk Admin.
            <br>
            Nominal bruto, bukan saldo rekening atau dana
            yang sudah dicairkan.
        </small>

    </div>

    <div class="af-grid">

        @foreach($financeCards as $card)

            <div class="af-card">

                <span>{{ $card['label'] }}</span>

                <strong>
                    {{ $rupiah($card['amount']) }}
                </strong>

                <small>{{ $card['description'] }}</small>

            </div>

        @endforeach

    </div>

    <div class="af-summary-grid">

        <section class="ua-panel">

            <h2>Distribusi Pembayaran</h2>

@foreach($methodLabels as $key => $label)
    @continue($key === 'bank_transfer' && $stats['bank_transfer'] == 0)

                @php
                    $percentage = $stats['total'] > 0
                        ? round(
                            ($stats[$key] / $stats['total']) * 100,
                            1
                        )
                        : 0;
                @endphp

                <div class="af-bar-row">

                    <div class="af-bar-label">
                        <span>{{ $label }}</span>

                        <strong>
                            {{ $rupiah($stats[$key]) }}
                        </strong>
                    </div>

                    <div
                        class="af-bar-track"
                        role="progressbar"
                        aria-label="{{ $label }}"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="{{ $percentage }}"
                    >
                        <div
                            class="af-bar-fill"
                            style="width:{{ $percentage }}%"
                        ></div>
                    </div>

                </div>

            @endforeach

        </section>

        <section class="ua-panel">

            <h2>Ringkasan Keuangan</h2>

            <div class="af-summary-row">
                <span>Pembayaran Online Midtrans</span>

                <strong class="af-money">
                    {{ $rupiah($stats['online']) }}
                </strong>
            </div>

@if($stats['bank_transfer'] != 0)
    <div class="af-summary-row">
        <span>Transfer Bank (Metode Lama)</span>

        <strong class="af-money">
            {{ $rupiah($stats['bank_transfer']) }}
        </strong>
    </div>
@endif

            <div class="af-summary-row">
                <span>Lunas &amp; Produk Admin Diterima</span>

                <strong style="color:#168353;">
                    {{ $rupiah($stats['completed']) }}
                </strong>
            </div>

            <div class="af-summary-row">
                <span>Lunas, Pengiriman Belum Selesai</span>

                <strong style="color:#986000;">
                    {{ $rupiah($stats['not_completed']) }}
                </strong>
            </div>

        </section>

    </div>

    <section class="ua-panel af-history">

        <div class="ua-panel-title">
            <div>
                <h2>Riwayat Transaksi Admin</h2>

                <p>
                    Daftar pembayaran khusus produk Admin.
                    Filter hanya berlaku untuk riwayat transaksi.
                </p>
            </div>
        </div>

        <form
            method="GET"
            action="{{ route('admin.finance.index') }}"
            class="af-filter ua-search-form"
        >

            <div class="af-field">
                <label for="afSearch">Cari Transaksi</label>

                <input
                    id="afSearch"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Nomor pesanan..."
                >
            </div>

            <div class="af-field">
                <label for="afMethod">Metode Pembayaran</label>

                <select id="afMethod" name="method">

                    <option value="all">
                        Semua Metode
                    </option>

                    @foreach($methodLabels as $key => $label)
                        <option
                            value="{{ $key }}"
                            @selected($method === $key)
                        >
                            {{ $label }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="af-field">
                <label for="afStatus">Status Alokasi</label>

                <select id="afStatus" name="status">

                    <option value="all">Semua Status</option>

                    <option
                        value="paid"
                        @selected($status === 'paid')
                    >
                        Lunas
                    </option>

                    <option
                        value="pending"
                        @selected($status === 'pending')
                    >
                        Menunggu
                    </option>

                </select>
            </div>

            <div class="af-field">
                <label for="afStart">Tanggal Awal</label>

                <input
                    id="afStart"
                    type="date"
                    name="start_date"
                    value="{{ request('start_date') }}"
                >
            </div>

            <div class="af-field">
                <label for="afEnd">Tanggal Akhir</label>

                <input
                    id="afEnd"
                    type="date"
                    name="end_date"
                    value="{{ request('end_date') }}"
                >
            </div>

            <div class="af-filter-actions">

                <button
                    type="submit"
                    class="ua-btn ua-btn-primary"
                >
                    Terapkan
                </button>

                <a
                    href="{{ route('admin.finance.index') }}"
                    class="ua-btn ua-btn-light"
                    data-finance-ajax="true"
                >
                    Reset
                </a>

            </div>

        </form>

        <div class="ua-table-scroll">

            <table class="ua-table">

                <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Nominal Admin</th>
                        <th>Status</th>
                        <th>Tanggal Dibayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transactions as $transaction)

                        @php
                            $displayStatus = $transaction->status;

                            if ($displayStatus === 'pending') {
                                if ($transaction->order_status === 'cancelled') {
                                    $displayStatus = 'cancelled';
                                } elseif (in_array(
                                    $transaction->order_payment_status,
                                    ['expired', 'failed', 'denied', 'cancelled'],
                                    true
                                )) {
                                    $displayStatus = $transaction->order_payment_status;
                                }
                            }

                            $badgeClass = match($displayStatus) {
                                'paid' => 'af-paid',
                                'pending' => 'af-pending',
                                default => 'af-other',
                            };
                        @endphp

                        <tr>

                            <td>
                                <strong>
                                    {{ $transaction->order_number
                                        ?: '#' . $transaction->order_id }}
                                </strong>

                                <small>
                                    {{ \Carbon\Carbon::parse(
                                        $transaction->created_at
                                    )->format('d/m/Y H:i') }}
                                </small>
                            </td>

                            <td>
                                {{ $transaction->customer_name }}
                            </td>

                            <td>
                                {{ $methodLabels[$transaction->payment_method]
                                    ?? $transaction->payment_method }}
                            </td>

                            <td class="af-money">
                                {{ $rupiah($transaction->amount_due) }}
                            </td>

                            <td>
                                <span class="af-badge {{ $badgeClass }}">
                                    {{ $statusLabels[$displayStatus]
                                        ?? ucfirst($displayStatus) }}
                                </span>
                            </td>

                            <td>
                                {{ $transaction->confirmed_at
                                    ? \Carbon\Carbon::parse(
                                        $transaction->confirmed_at
                                      )->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td>
                                <a
                                    class="ua-btn ua-btn-light"
                                    href="{{ route(
                                        'admin.orders.show',
                                        $transaction->order_id
                                    ) }}"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="ua-empty">
                                Tidak ada transaksi yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="ua-pagination">

            @include('components.order-pagination', [
                'orders' => $transactions
            ])

        </div>

    </section>

</div>

@endsection

@push('scripts')
<script
    src="{{ asset('assets/uin-admin-finance-ajax.js') }}?v=1"
    defer
></script>
@endpush
