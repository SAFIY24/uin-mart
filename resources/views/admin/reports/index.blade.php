
@extends('layouts.admin')

@section('title', 'Laporan · UIN Mart')

@section('admin_content')

<style>
.lr-page { width:100%; max-width:1400px; margin:0 auto; }
.lr-heading { margin-bottom:24px; }
.lr-heading h1 { margin:6px 0; color:#800e19; font-size:27px; }
.lr-heading p { margin:0; color:#777; font-size:13px; }
.lr-eyebrow { color:#a16d0b; font-size:11px; font-weight:800; letter-spacing:1px; }


.lr-page .lr-filter {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: flex-start;
    gap: 14px;
    padding: 20px;
    background: #fff;
    border: 1px solid #e9e1e3;
    border-radius: 13px;
    margin-bottom: 24px;
}

.lr-filter .lr-field {
    flex: 0 1 220px;
    min-width: 150px;
}

.lr-filter .lr-field input {
    width: 100%;
    min-height: 44px;
    box-sizing: border-box;
}

.lr-filter .lr-btn {
    width: auto !important;
    min-height: 44px;
    padding: 11px 24px;
}

.lr-filter .lr-reset {
    display: inline-flex;
    align-items: center;
    min-height: 44px;
    box-sizing: border-box;
}

@media (max-width: 600px) {
    .lr-filter .lr-field {
        flex: 1 1 100%;
    }
}

.lr-field { display:flex; flex-direction:column; gap:7px; }
.lr-field label { font-size:12px; color:#666; font-weight:700; }
.lr-field input {
    padding:11px; border:1px solid #e5dadd;
    border-radius:8px; font:inherit;
}
.lr-btn {
    padding:11px 18px; background:#800e19; color:#fff;
    border:0; border-radius:8px; font-weight:700; cursor:pointer;
}
.lr-reset { color:#800e19; font-weight:700; text-decoration:none; padding:11px; }

.lr-stats {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:16px; margin-bottom:24px;
}
.lr-card {
    background:white; border:1px solid #e9e1e3;
    border-radius:13px; padding:22px; min-width:0;
}
.lr-card span { display:block; font-size:12px; color:#777; }
.lr-card strong {
    display:block; margin-top:12px;
    font-size:25px; color:#800e19; overflow-wrap:anywhere;
}
.lr-card small { color:#999; font-size:11px; }

.lr-panel {
    background:#fff; border:1px solid #e9e1e3;
    border-radius:13px; padding:24px;
}
.lr-panel h2 { margin:0 0 7px; font-size:20px; color:#800e19; }
.lr-panel p { margin:0 0 22px; color:#777; font-size:13px; }

.lr-chart {
    display:flex; align-items:end; gap:12px;
    height:260px; padding:18px 4px 28px;
    border-bottom:1px solid #e9e1e3;
}
.lr-chart-col {
    flex:1; height:100%; min-width:0;
    display:flex; align-items:end; position:relative;
}
.lr-bar {
    width:100%; background:#800e19;
    border-radius:6px 6px 0 0;
    min-height:3px;
}
.lr-chart-label {
    position:absolute; bottom:-25px; left:0;
    width:100%; text-align:center; font-size:11px; color:#777;
}
.lr-chart-value {
    position:absolute; bottom:calc(var(--h) + 6px);
    width:100%; text-align:center; font-size:11px; color:#800e19;
    font-weight:700;
}
.lr-chart-note {
    color:#777; font-size:12px; margin-top:42px;
}

@media(max-width:1000px) {
    .lr-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
}
@media(max-width:600px) {
    .lr-stats { grid-template-columns:1fr; }
    .lr-chart { gap:5px; }
    .lr-chart-label { font-size:9px; }
}


.lr-tabs {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 22px;
}

.lr-sandbox {
    padding: 13px 18px;
    background: #fff4d8;
    color: #956600;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 13px;
    line-height: 1.7;
}

.lr-finance-hero {
    background: linear-gradient(125deg, #650b13, #a62030);
    color: #fff;
    padding: 32px;
    border-radius: 17px;
    margin-bottom: 22px;
    box-shadow: 0 8px 22px rgba(128,14,25,.12);
}

.lr-finance-hero span {
    font-size: 14px;
    color: #f0cdd2;
}

.lr-finance-hero strong {
    display: block;
    color: #fff;
    font-size: clamp(27px, 4vw, 40px);
    font-weight: 800;
    margin: 12px 0;
    overflow-wrap: anywhere;
}

.lr-finance-hero small {
    font-size: 13px;
    color: #f0cdd2;
}

.lr-finance-bar {
    margin-bottom: 22px;
}

.lr-finance-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    font-size: 13px;
    margin-bottom: 9px;
}

.lr-finance-row strong {
    color: #800e19;
    font-weight: 750;
}

.lr-summary-line {
    padding: 12px 0;
    border-bottom: 1px solid #eee5e7;
}

.lr-summary-line:last-child {
    border-bottom: none;
}

.lr-track {
    height: 12px;
    background: #f5e7e9;
    border-radius: 20px;
    overflow: hidden;
}

.lr-fill {
    height: 100%;
    background: #800e19;
    border-radius: 20px;
}

.lr-wallet-table {
    width: 100%;
    min-width: 1050px;
}

.lr-wallet-table td {
    vertical-align: middle;
    white-space: nowrap;
}

.lr-wallet-table td small {
    display: block;
    margin-top: 5px;
    color: #888;
}

.lr-panel .ua-pagination {
    margin-top: 22px;
}

@media(max-width:600px) {
    .lr-finance-hero {
        padding: 23px;
    }

    .lr-tabs .ua-btn {
        font-size: 12px;
    }

    .lr-finance-row {
        flex-wrap: wrap;
    }
}


/* Tombol unduh laporan */

.lr-export-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 18px;
    margin-top: 28px;
    padding: 22px 0 8px;
    border-top: 1px solid #e6dcde;
}

.lr-export-heading strong {
    display: block;
    color: #30252a;
    font-size: 15px;
    margin-bottom: 5px;
}

.lr-export-heading small {
    color: #888;
    font-size: 12px;
}

.lr-export-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
    margin-left: auto;
}

.lr-export-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-width: 145px;
    min-height: 46px;
    box-sizing: border-box;
    padding: 12px 20px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 750;
    text-decoration: none !important;
    transition: background .18s ease,
                transform .18s ease,
                box-shadow .18s ease;
}

.lr-export-btn svg {
    width: 19px;
    height: 19px;
    flex-shrink: 0;
}

.lr-export-csv {
    background: #ffffff;
    border: 1px solid #168353;
    color: #168353 !important;
}

.lr-export-csv:hover {
    background: #e8f6ee;
    transform: translateY(-2px);
}

.lr-export-pdf {
    background: #800e19;
    border: 1px solid #800e19;
    color: #ffffff !important;
}

.lr-export-pdf:hover {
    background: #650b13;
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(128,14,25,.15);
}

@media (max-width: 600px) {
    .lr-export-heading {
        width: 100%;
    }

    .lr-export-actions {
        width: 100%;
    }

    .lr-export-btn {
        flex: 1;
        min-width: 120px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .lr-export-btn {
        transition: none;
    }

    .lr-export-btn:hover {
        transform: none;
    }
}

.lr-stats.lr-stats-admin {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

@media (max-width: 768px) {
    .lr-stats.lr-stats-admin {
        grid-template-columns: 1fr;
    }
}

</style>

<div class="lr-page" id="uinAdminReportsPage">

    <div class="lr-heading">
        <span class="lr-eyebrow">ADMIN / LAPORAN</span>
        <h1>Laporan UIN Mart</h1>
        <p>Ringkasan penjualan, transaksi, dan aktivitas marketplace.</p>
    </div>

<div class="lr-tabs">

    @foreach([
        'all' => 'Ringkasan',
        'sales' => 'Penjualan',
        'admin' => 'Keuangan Admin',
        'seller' => 'Keuangan Seller'
    ] as $key => $label)

        <a
            data-report-ajax="true"
            href="{{ route('admin.reports.index', array_filter([
                'tab' => $key,
                'start_date' => $startDate,
                'end_date' => $endDate
            ])) }}"
            class="ua-btn {{ $tab === $key
                ? 'ua-btn-primary'
                : 'ua-btn-light' }}"
            @if($tab === $key)
                aria-current="page"
            @endif
        >
            {{ $label }}
        </a>

    @endforeach

</div>

@if($isSandbox)
    <div class="lr-sandbox">
        <strong>Mode Sandbox</strong> &mdash;
        Data keuangan merupakan simulasi pengujian,
        bukan saldo rekening bank yang sebenarnya.
    </div>
@endif


<form
    class="lr-filter"
    data-report-form="true"
    method="GET"
    action="{{ route('admin.reports.index') }}"
>
    <input type="hidden" name="tab" value="{{ $tab }}">

    <div class="lr-field">

        <label for="start_date">Dari Tanggal</label>

        <input
            id="start_date"
            type="date"
            name="start_date"
            value="{{ $startDate }}"
        >

    </div>

    <div class="lr-field">

        <label for="end_date">Sampai Tanggal</label>

        <input
            id="end_date"
            type="date"
            name="end_date"
            value="{{ $endDate }}"
        >

    </div>

    <button type="submit" class="lr-btn">
        Tampilkan
    </button>

    <a
        class="lr-reset"
        data-report-ajax="true"
        href="{{ route('admin.reports.index', ['tab' => $tab]) }}"
    >
        Reset
    </a>

</form>

@if($tab === 'all')
    <div class="lr-stats">
        <div class="lr-card">
            <span>Total Pesanan</span>
            <strong>{{ number_format($totalOrders, 0, ',', '.') }}</strong>
            <small>Sesuai filter tanggal</small>
        </div>

        <div class="lr-card">
            <span>Nilai Pesanan Lunas</span>
            <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
            <small>Pesanan dengan pembayaran paid</small>
        </div>

        <div class="lr-card">
            <span>Produk Terjual</span>
            <strong>{{ number_format($productsSold, 0, ',', '.') }}</strong>
            <small>Jumlah unit dari pesanan paid</small>
        </div>

        <div class="lr-card">
            <span>Penjual Disetujui</span>
            <strong>{{ number_format($totalSellers, 0, ',', '.') }}</strong>
            <small>Jumlah saat ini</small>
        </div>

        <div class="lr-card">
            <span>Total Produk</span>
            <strong>{{ number_format($totalProducts, 0, ',', '.') }}</strong>
            <small>Jumlah saat ini</small>
        </div>
    </div>

    <section class="lr-panel">
        <h2>Grafik Pesanan Bulanan</h2>
        <p>Jumlah pesanan yang dibuat selama 12 bulan terakhir.</p>

        @php
            $monthlyMap = $monthlyOrders->keyBy(
                fn ($item) => $item->tahun . '-' . str_pad($item->bulan, 2, '0', STR_PAD_LEFT)
            );

            $months = collect(range(11, 0))->map(function ($offset) use ($monthlyMap) {
                $date = now()->startOfMonth()->subMonths($offset);
                $key = $date->format('Y-m');

                return [
                    'label' => $date->format('M'),
                    'value' => (int) ($monthlyMap->get($key)?->jumlah ?? 0),
                ];
            });

            $maxOrders = max(1, (int) $months->max('value'));
        @endphp

        <div class="lr-chart">
            @foreach($months as $month)
                @php
                    $height = round(($month['value'] / $maxOrders) * 100, 2);
                @endphp

                <div class="lr-chart-col">
                    <div
                        class="lr-bar"
                        style="height:{{ $height }}%;"
                        title="{{ $month['value'] }} pesanan"
                    ></div>

                    <span class="lr-chart-value" style="--h:{{ $height }}%;">
                        {{ $month['value'] }}
                    </span>

                    <span class="lr-chart-label">{{ $month['label'] }}</span>
                </div>
            @endforeach
        </div>

        <div class="lr-chart-note">
            Catatan: Grafik menampilkan semua pesanan, termasuk yang belum dibayar.
            Filter tanggal hanya berlaku untuk statistik pesanan dan penjualan
            di bagian atas.
        </div>

    </section>

@elseif($tab === 'sales')

    {{-- LAPORAN PENJUALAN --}}

    <div class="lr-finance-hero">
        <span>Total Alokasi Pembayaran Terkonfirmasi</span>

        <strong>
            Rp {{ number_format($salesFinance['total'], 0, ',', '.') }}
        </strong>

        <small>
            Pembayaran Admin dan Seller sesuai periode konfirmasi.
        </small>
    </div>

    <div class="lr-stats">

        @foreach([
            'Pembayaran Admin' => $salesFinance['admin'],
            'Pembayaran Seller' => $salesFinance['seller'],
            'Pembayaran COD' => $salesFinance['cod'],
'Pembayaran Online' => $salesFinance['online'],
...($salesFinance['bank'] != 0
    ? ['Transfer Bank (Metode Lama)' => $salesFinance['bank']]
    : []),
        ] as $label => $amount)

            <div class="lr-card">
                <span>{{ $label }}</span>

                <strong>
                    Rp {{ number_format($amount, 0, ',', '.') }}
                </strong>

                <small>Sesuai periode konfirmasi</small>
            </div>

        @endforeach

    </div>

    <section class="lr-panel">

        <h2>Perbandingan Penjualan</h2>

        <p>
            Distribusi pembayaran berdasarkan pemilik produk.
        </p>

        @foreach([
            'Admin' => $salesFinance['admin'],
            'Seller' => $salesFinance['seller']
        ] as $label => $amount)

            @php
                $percentage = $salesFinance['total'] > 0
                    ? round(($amount / $salesFinance['total']) * 100, 1)
                    : 0;
            @endphp

            <div class="lr-finance-bar">

                <div class="lr-finance-row">
                    <span>{{ $label }} ({{ $percentage }}%)</span>

                    <strong>
                        Rp {{ number_format($amount, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="lr-track">
                    <div
                        class="lr-fill"
                        style="width:{{ $percentage }}%;"
                    ></div>
                </div>

            </div>

        @endforeach

    </section>

@elseif($tab === 'admin')

    {{-- LAPORAN KEUANGAN ADMIN --}}

    <div class="lr-finance-hero">

        <span>Total Pembayaran Admin Terkonfirmasi</span>

        <strong>
            Rp {{ number_format($adminFinance['total'], 0, ',', '.') }}
        </strong>

        <small>
            {{ $adminFinance['count'] }} transaksi lunas
            sesuai periode konfirmasi.
        </small>

    </div>

<div class="lr-stats lr-stats-admin">

        @foreach([
            'Pendapatan COD' => $adminFinance['cod'],
            'Pendapatan QRIS' => $adminFinance['qris'],
'Virtual Account' => $adminFinance['va'],
...($adminFinance['bank'] != 0
    ? ['Transfer Bank (Metode Lama)' => $adminFinance['bank']]
    : []),
        ] as $label => $amount)

            <div class="lr-card">

                <span>{{ $label }}</span>

                <strong>
                    Rp {{ number_format($amount, 0, ',', '.') }}
                </strong>

                <small>Pembayaran terkonfirmasi</small>

            </div>

        @endforeach

    </div>

    <section class="lr-panel">
 <h2>Distribusi Pembayaran Admin</h2>

    <p>Pembayaran khusus produk resmi UIN Mart.</p>
@foreach([
    'COD' => $adminFinance['cod'],
    'QRIS' => $adminFinance['qris'],
    'Virtual Account' => $adminFinance['va'],
    ...($adminFinance['bank'] != 0
        ? ['Transfer Bank (Metode Lama)' => $adminFinance['bank']]
        : [])
] as $label => $amount)

            @php
                $percentage = $adminFinance['total'] > 0
                    ? round(($amount / $adminFinance['total']) * 100, 1)
                    : 0;
            @endphp

            <div class="lr-finance-bar">

                <div class="lr-finance-row">

                    <span>{{ $label }}</span>

                    <strong>
                        Rp {{ number_format($amount, 0, ',', '.') }}
                    </strong>

                </div>

                <div class="lr-track">
                    <div
                        class="lr-fill"
                        style="width:{{ $percentage }}%;"
                    ></div>
                </div>

            </div>

        @endforeach

        <a
            class="ua-btn ua-btn-primary"
            href="{{ route('admin.finance.index') }}"
        >
            Lihat Detail Keuangan Admin &rarr;
        </a>

    </section>

@elseif($tab === 'seller')

    {{-- LAPORAN KEUANGAN SELLER --}}

    <div class="lr-finance-hero">

        <span>Total Saldo Tersedia Seller</span>

        <strong>
            Rp {{ number_format($walletStats['available'], 0, ',', '.') }}
        </strong>

        <small>
            {{ $walletStats['count'] }} akun wallet.
            Saldo saat ini, tidak mengikuti filter tanggal.
        </small>

    </div>

    <div class="lr-stats">

        @foreach([
            'Saldo Ditahan' => $walletStats['held'],
            'Penarikan Diproses' => $walletStats['withdrawal'],
            'Total Pendapatan Wallet' => $walletStats['income'],
            'Total Dana Dicairkan' => $walletStats['withdrawn']
        ] as $label => $amount)

            <div class="lr-card">

                <span>{{ $label }}</span>

                <strong>
                    Rp {{ number_format($amount, 0, ',', '.') }}
                </strong>

                <small>Akumulasi wallet saat ini</small>

            </div>

        @endforeach

    </div>

    <section class="lr-panel" style="margin-bottom:24px;">

        <h2>Pembayaran Penjualan Seller</h2>

        <p>
            Pembayaran sesuai periode konfirmasi.
            COD langsung tidak termasuk saldo wallet.
        </p>

        @foreach([
            'Total Pembayaran Seller' => $sellerFinance['total'],
            'COD Langsung' => $sellerFinance['cod'],
            'QRIS' => $sellerFinance['qris'],
  'Virtual Account' => $sellerFinance['va'],
...($sellerFinance['bank'] != 0
    ? ['Transfer Bank (Metode Lama)' => $sellerFinance['bank']]
    : []),
        ] as $label => $amount)

            <div class="lr-finance-row lr-summary-line">

                <span>{{ $label }}</span>

                <strong>
                    Rp {{ number_format($amount, 0, ',', '.') }}
                </strong>

            </div>

        @endforeach

    </section>

    <section class="lr-panel">

        <h2>Daftar Keuangan Seller</h2>

        <p>
            Ringkasan saldo seluruh wallet Seller.
            Data hanya dapat dilihat oleh Admin.
        </p>

        <div class="ua-table-scroll">

            <table class="ua-table lr-wallet-table">

                <thead>
                    <tr>
                        <th>Seller</th>
                        <th>Saldo Tersedia</th>
                        <th>Saldo Ditahan</th>
                        <th>Penarikan</th>
                        <th>Pendapatan</th>
                        <th>Dicairkan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($wallets as $wallet)

                        <tr>

                            <td>
                                <strong>
                                    {{ $wallet->seller_name
                                        ?: 'Seller #' . $wallet->seller_id }}
                                </strong>

                                <small>
                                    ID: {{ $wallet->seller_id }}
                                </small>
                            </td>

                            <td style="color:#168353;font-weight:700;">
                                Rp {{ number_format(
                                    $wallet->available_balance, 0, ',', '.'
                                ) }}
                            </td>

                            <td style="color:#986000;font-weight:700;">
                                Rp {{ number_format(
                                    $wallet->held_balance, 0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                Rp {{ number_format(
                                    $wallet->withdrawal_balance, 0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                Rp {{ number_format(
                                    $wallet->total_income, 0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                Rp {{ number_format(
                                    $wallet->total_withdrawn, 0, ',', '.'
                                ) }}
                            </td>

                            <td>
                                @if($wallet->seller_name)
                                    <a
                                        class="ua-btn ua-btn-light"
                                        href="{{ route(
                                            'admin.users.show',
                                            $wallet->seller_id
                                        ) }}"
                                    >
                                        Profil
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="ua-empty">
                                Belum ada wallet Seller.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($wallets->hasPages())

            <div class="ua-pagination">

                <div class="lr-finance-row" style="flex-wrap:wrap;">

                    <small>
                        Menampilkan {{ $wallets->firstItem() }}
                        &ndash; {{ $wallets->lastItem() }}
                        dari {{ $wallets->total() }} wallet
                    </small>

                    <div class="lr-tabs" style="margin:0;">

                        @if(!$wallets->onFirstPage())
                            <a
                                class="ua-btn ua-btn-light"
                                href="{{ $wallets->previousPageUrl() }}"
                            >
                                &lsaquo; Sebelumnya
                            </a>
                        @endif

                        @foreach($wallets->getUrlRange(
                            max(1, $wallets->currentPage() - 2),
                            min(
                                $wallets->lastPage(),
                                $wallets->currentPage() + 2
                            )
                        ) as $page => $url)

                            <a
                                href="{{ $url }}"
                                class="ua-btn {{ $page === $wallets->currentPage()
                                    ? 'ua-btn-primary'
                                    : 'ua-btn-light' }}"
                            >
                                {{ $page }}
                            </a>

                        @endforeach

                        @if($wallets->hasMorePages())
                            <a
                                class="ua-btn ua-btn-light"
                                href="{{ $wallets->nextPageUrl() }}"
                            >
                                Berikutnya &rsaquo;
                            </a>
                        @endif

                    </div>

                </div>

            </div>

        @endif

    </section>

    @if(app()->environment('local', 'testing') && $isSandbox)

        <div class="lr-tabs" style="margin-top:22px;">

            <a
                class="ua-btn ua-btn-light"
                href="{{ route('admin.bank-accounts.index') }}"
            >
                Verifikasi Rekening
            </a>

            <a
                class="ua-btn ua-btn-primary"
                href="{{ route('admin.withdrawals.index') }}"
            >
                Kelola Pencairan Dana &rarr;
            </a>

        </div>

    @endif


@endif

<div class="lr-export-footer">

    <div class="lr-export-heading">

        <strong>Unduh Laporan</strong>

        <small>
            Unduh laporan sesuai kategori dan periode yang dipilih.
        </small>

    </div>

    <div class="lr-export-actions">

        <a
            class="lr-export-btn lr-export-csv"
            href="{{ route('admin.reports.csv', array_filter([
                'tab' => $tab,
                'start_date' => $startDate,
                'end_date' => $endDate
            ])) }}"
            download
        >

            <svg
                width="19"
                height="19"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <path d="M14 2v6h6"/>
                <path d="M8 13h8M8 17h8M12 13v4"/>
            </svg>

            Export CSV

        </a>

        <a
            class="lr-export-btn lr-export-pdf"
            href="{{ route('admin.reports.pdf', array_filter([
                'tab' => $tab,
                'start_date' => $startDate,
                'end_date' => $endDate
            ])) }}"
            download
        >

            <svg
                width="19"
                height="19"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <path d="M14 2v6h6"/>
                <path d="M12 11v7m-3-3 3 3 3-3"/>
            </svg>

            Export PDF

        </a>

    </div>

</div>

</div>

@endsection


@push('scripts')
<script
    src="{{ asset('assets/uin-admin-reports-ajax.js') }}?v=2"
    defer
></script>
@endpush
