
@extends('layouts.app')

@section('title', 'Keuangan Seller - UIN Mart')

@section('content')

<style>
.seller-finance {
    max-width: 1150px;
    margin: 30px auto;
    padding: 0 20px;
    color: #252525;
}

.finance-heading {
    margin-bottom: 25px;
}

.finance-heading h1 {
    font-size: 28px;
    margin-bottom: 6px;
    color: #800e19;
    font-weight: 750;
}

.finance-heading p {
    color: #777;
    font-size: 14px;
}

.finance-back {
    display: inline-block;
    margin-bottom: 20px;
    color: #800e19;
    font-weight: 600;
    text-decoration: none;
}

.finance-sandbox {
    background: #fff4d8;
    color: #956600;
    padding: 13px 18px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 20px;
}

.wallet-main {
    background: linear-gradient(
        125deg,
        #650b13,
        #a62030
    );
    color: #fff;
    padding: 35px;
    border-radius: 20px;
    margin-bottom: 22px;
    box-shadow: 0 10px 25px rgba(128,14,25,.12);
}

.wallet-label {
    font-size: 14px;
    opacity: .85;
}

.wallet-amount {
    font-size: clamp(28px, 5vw, 42px);
    font-weight: 750;
    margin: 12px 0;
}

.wallet-description {
    color: #f0cdd2;
    font-size: 13px;
}

.wallet-withdraw {
    margin-top: 22px;
    padding: 12px 25px;
    border: 0;
    border-radius: 9px;
    background: #fff;
    color: #800e19;
    font-weight: 700;
}

.wallet-withdraw:disabled {
    opacity: .65;
    cursor: not-allowed;
}

.finance-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 25px;
}

.finance-card {
    background: #fff;
    border: 1px solid #eee5e7;
    border-radius: 15px;
    padding: 22px;
    box-shadow: 0 4px 15px rgba(0,0,0,.025);
}

.finance-card span {
    color: #777;
    font-size: 13px;
}

.finance-card strong {
    display: block;
    font-size: 22px;
    margin-top: 12px;
}

.finance-held {
    color: #b17e10;
}

.finance-income {
    color: #16834b;
}

.finance-history {
    background: #fff;
    border: 1px solid #eee5e7;
    border-radius: 15px;
    padding: 24px;
}

.finance-history h2 {
    color: #800e19;
    font-size: 20px;
    margin-bottom: 20px;
}

.finance-table-wrapper {
    overflow-x: auto;
}

.finance-table {
    width: 100%;
    border-collapse: collapse;
}

.finance-table th {
    text-align: left;
    background: #faf4f5;
    color: #800e19;
    padding: 15px;
    font-size: 13px;
    white-space: nowrap;
}

.finance-table td {
    border-bottom: 1px solid #eee;
    padding: 16px 15px;
    font-size: 14px;
}

.finance-badge {
    display: inline-block;
    background: #fff3d7;
    color: #9b7000;
    border-radius: 20px;
    padding: 7px 13px;
    font-size: 12px;
    white-space: nowrap;
}

.finance-empty {
    padding: 40px 15px;
    text-align: center;
    color: #888;
}

.finance-pagination {
    margin-top: 20px;
}

@media (max-width: 850px) {
    .finance-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .seller-finance {
        padding: 0 12px;
    }

    .wallet-main {
        padding: 24px;
    }

    .finance-card {
        padding: 15px;
    }

    .finance-card strong {
        font-size: 18px;
    }

    .finance-history {
        padding: 15px;
    }
}

.wallet-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 22px;
}

.wallet-actions .wallet-withdraw {
    margin-top: 0;
    min-height: 46px;
}

.wallet-bank-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 46px;
    padding: 12px 22px;
    box-sizing: border-box;
    border: 1px solid rgba(255,255,255,.65);
    background: rgba(255,255,255,.09);
    color: #fff !important;
    border-radius: 9px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: background .2s;
}

.wallet-bank-button:hover {
    background: rgba(255,255,255,.2);
}

/* Tombol aksi Keuangan Seller */
.wallet-action-buttons {
    display: flex !important;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 24px;
}

.wallet-action-buttons .wallet-action-btn {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-width: 175px;
    min-height: 48px;
    padding: 12px 22px;
    box-sizing: border-box;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none !important;
    opacity: 1 !important;
    cursor: pointer;
    transition: all .2s ease;
}

/* Tombol Tarik Dana */
.wallet-action-buttons .wallet-withdraw-btn {
    background: #ffffff !important;
    color: #800e19 !important;
    border: 1px solid #ffffff;
}

.wallet-action-buttons .wallet-withdraw-btn:hover {
    background: #f5e4e6 !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,.12);
}

/* Tombol Rekening Bank */
.wallet-action-buttons .wallet-bank-btn {
    background: #e9b538 !important;
    color: #650b13 !important;
    border: 1px solid #e9b538;
}

.wallet-action-buttons .wallet-bank-btn:hover {
    background: #f7ca59 !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,.12);
}

/* Warna ikon mengikuti warna teks */
.wallet-action-buttons .wallet-action-btn svg {
    color: inherit !important;
    stroke: currentColor;
    flex-shrink: 0;
}

@media (max-width: 500px) {
    .wallet-action-buttons .wallet-action-btn {
        flex: 1;
        min-width: 135px;
    }
}

/* Desain baru Riwayat Transaksi */

.finance-history .history-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 24px;
}

.finance-history .history-heading h2 {
    margin: 0 0 5px;
    font-size: 21px;
}

.finance-history .history-heading p {
    margin: 0;
    color: #777;
    font-size: 13px;
}

.finance-history .history-heading-icon {
    width: 46px;
    height: 46px;
    background: #fae9eb;
    color: #800e19;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.finance-history .finance-table {
    min-width: 720px;
}

.finance-history .finance-table th {
    padding: 16px;
    font-size: 12px;
    letter-spacing: .3px;
}

.finance-history .finance-table th:first-child {
    border-radius: 10px 0 0 10px;
}

.finance-history .finance-table th:last-child {
    border-radius: 0 10px 10px 0;
}

.finance-history .finance-table td {
    padding: 18px 16px;
    vertical-align: middle;
}

.finance-history .finance-table tbody tr:hover {
    background: #fcfafb;
}

.finance-transaction {
    display: flex;
    align-items: center;
    gap: 13px;
}

.finance-transaction-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    flex-shrink: 0;
}

.finance-transaction-info strong {
    display: block;
    color: #292929;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 5px;
}

.finance-transaction-info small {
    display: block;
    color: #888;
    font-size: 12px;
}

.finance-date {
    color: #666;
    white-space: nowrap;
    font-size: 13px;
}

.finance-nominal {
    font-weight: 750;
    font-size: 14px;
    white-space: nowrap;
}

.finance-history .finance-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    border-radius: 30px;
    padding: 8px 12px;
    font-weight: 600;
    font-size: 11px;
    white-space: nowrap;
}

.finance-badge-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
}

/* Warna berdasarkan jenis transaksi */

.finance-history .tx-success {
    background: #e8f7ef;
    color: #16834b;
}

.finance-history .tx-pending {
    background: #fff4d8;
    color: #a16d09;
}

.finance-history .tx-danger {
    background: #fce8e8;
    color: #b91c1c;
}

.finance-history .tx-info {
    background: #eaf1ff;
    color: #315cb5;
}

.finance-history .tx-neutral {
    background: #f0f1f3;
    color: #666;
}

.finance-history .amount-positive {
    color: #16834b;
}

.finance-history .amount-negative {
    color: #b91c1c;
}

.finance-history .amount-neutral {
    color: #333;
}

.finance-history .finance-empty svg {
    display: block;
    margin: 0 auto 12px;
    color: #aaa;
}

@media (max-width: 600px) {

    .finance-history .history-heading h2 {
        font-size: 18px;
    }

    .finance-history .history-heading-icon {
        width: 40px;
        height: 40px;
    }

    .finance-history .finance-table td {
        padding: 14px 12px;
    }

}

/* Pagination Riwayat Transaksi */

.finance-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-top: 24px;
    padding-top: 8px;
}

.finance-page-summary {
    color: #777;
    font-size: 13px;
    margin: 0;
}

.finance-page-buttons {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
}

.finance-page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    min-height: 36px;
    padding: 8px 13px;
    border: 1px solid #e6dcde;
    border-radius: 8px;
    background: #fff;
    color: #800e19 !important;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none !important;
    transition: all .2s ease;
}

.finance-page-btn:hover {
    background: #faf0f1;
    border-color: #800e19;
}

.finance-page-btn.active {
    background: #800e19 !important;
    color: #fff !important;
    border-color: #800e19;
}

.finance-page-btn.disabled {
    background: #f5f5f5;
    color: #aaa !important;
    border-color: #eee;
    cursor: not-allowed;
}

@media (max-width: 600px) {
    .finance-pagination {
        justify-content: center;
    }

    .finance-page-buttons {
        justify-content: center;
    }
}

</style>

<div class="seller-finance">

 <a href="{{ route('seller.dashboard') }}"
   class="finance-back">
        &larr; Kembali ke Dashboard
    </a>

    <div class="finance-heading">
        <h1>Keuangan Seller</h1>

        <p>
            Pantau pendapatan, saldo, dan riwayat transaksi Anda.
        </p>
    </div>

    <div class="finance-sandbox">
        Mode Sandbox — Saldo simulasi.
        Tidak dapat dicairkan menjadi uang nyata.
    </div>

    <div class="wallet-main">

        <div class="wallet-label">
            Saldo Tersedia
        </div>

        <div class="wallet-amount">
            Rp {{ number_format(
                $wallet->available_balance,
                0, ',', '.'
            ) }}
        </div>

        <div class="wallet-description">
            Saldo yang tersedia setelah proses verifikasi
            dan penyelesaian pesanan.
        </div>

 <div class="wallet-action-buttons">

    <!-- Tombol tarik dana -->
    <a href="{{ route('seller.withdrawals.index') }}"
       class="wallet-action-btn wallet-withdraw-btn">

        <svg width="20" height="20"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <rect x="3" y="3" width="18" height="18" rx="4"/>
            <path d="M12 7v10m-4-4 4 4 4-4"/>

        </svg>

        Tarik Dana

    </a>

    <!-- Tombol rekening bank -->
    <a href="{{ route('seller.bank-accounts.index') }}"
       class="wallet-action-btn wallet-bank-btn">

        <svg width="20" height="20"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="m3 10 9-7 9 7"/>
            <path d="M4 10h16"/>
            <path d="M6 10v7M10 10v7M14 10v7M18 10v7"/>
            <path d="M3 21h18M4 17h16"/>

        </svg>

        Rekening Bank

    </a>

</div>

    </div>

    <div class="finance-grid">

        <div class="finance-card">
            <span>Saldo Tertahan</span>

            <strong class="finance-held">
                Rp {{ number_format(
                    $wallet->held_balance,
                    0, ',', '.'
                ) }}
            </strong>
        </div>

        <div class="finance-card">
            <span>Total Pendapatan</span>

            <strong class="finance-income">
                Rp {{ number_format(
                    $wallet->total_income,
                    0, ',', '.'
                ) }}
            </strong>
        </div>

        <div class="finance-card">
            <span>Penarikan Diproses</span>

            <strong>
                Rp {{ number_format(
                    $wallet->withdrawal_balance,
                    0, ',', '.'
                ) }}
            </strong>
        </div>

        <div class="finance-card">
            <span>Total Dicairkan</span>

            <strong>
                Rp {{ number_format(
                    $wallet->total_withdrawn,
                    0, ',', '.'
                ) }}
            </strong>
        </div>

    </div>

    <div class="finance-history">

  <div class="history-heading">

    <div class="history-heading-icon">

        <svg width="24" height="24"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M3 12a9 9 0 1 0 9-9 10 10 0 0 0-7 3"/>
            <path d="M3 3v5h5"/>
            <path d="M12 7v5l3 2"/>

        </svg>

    </div>

    <div>

        <h2>Riwayat Transaksi</h2>

        <p>
            Pantau seluruh aktivitas keuangan toko Anda.
        </p>

    </div>

</div>

        <div class="finance-table-wrapper">

            <table class="finance-table">

                <thead>
                    <tr>
                        <th>Transaksi</th>
                        <th>Tanggal</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>


@forelse($transactions as $transaction)

    @php
        // Informasi berdasarkan jenis transaksi
        $meta = match ($transaction->type) {

            'income_held' => [
                'label' => 'Saldo Tertahan',
                'description' => 'Pendapatan Midtrans Sandbox',
                'color' => 'pending',
                'icon' => 'clock',
            ],

            'income_released' => [
                'label' => 'Saldo Tersedia',
                'description' => 'Penyelesaian pesanan',
                'color' => 'success',
                'icon' => 'check',
            ],

            'withdrawal_requested' => [
                'label' => 'Penarikan Diproses',
                'description' => 'Pengajuan penarikan dana',
                'color' => 'info',
                'icon' => 'withdrawal',
            ],

            'withdrawal_completed' => [
                'label' => 'Penarikan Berhasil',
                'description' => 'Pencairan saldo simulasi',
                'color' => 'success',
                'icon' => 'bank',
            ],

            'withdrawal_rejected' => [
                'label' => 'Penarikan Ditolak',
                'description' => 'Pengembalian saldo tersedia',
                'color' => 'danger',
                'icon' => 'refund',
            ],

            'refund' => [
                'label' => 'Pengembalian Dana',
                'description' => 'Pengembalian pembayaran',
                'color' => 'neutral',
                'icon' => 'refund',
            ],

            default => [
                'label' => $transaction->type,
                'description' => 'Aktivitas saldo',
                'color' => 'neutral',
                'icon' => 'wallet',
            ],

        };

        // Menentukan nama transaksi
        $transactionName = 'Transaksi #' . $transaction->id;

        if ($transaction->order_id) {

            $transactionName =
                'Pesanan #' . $transaction->order_id;

        } elseif (
            str_starts_with(
                $transaction->type,
                'withdrawal_'
            )
        ) {

            $reference = (string) $transaction->reference_key;

            if (preg_match('/:(\d+)$/', $reference, $matches)) {

                $transactionName =
                    'Penarikan Dana #' . $matches[1];

            } else {

                $transactionName = 'Penarikan Dana';

            }
        }

        // Warna nominal berdasarkan perubahan saldo tersedia
        $availableChange =
            (int) $transaction->available_after
            - (int) $transaction->available_before;

        $amountClass = match (true) {
            $availableChange > 0 => 'amount-positive',
            $availableChange < 0 => 'amount-negative',
            default => 'amount-neutral',
        };

    @endphp

    <tr>

        <td>

            <div class="finance-transaction">

                <div class="finance-transaction-icon tx-{{ $meta['color'] }}">

                    <svg width="21" height="21"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        @switch($meta['icon'])

                            @case('clock')

                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>

                                @break

                            @case('check')

                                <rect x="3" y="3"
                                      width="18" height="18"
                                      rx="5"/>

                                <path d="m8 12 3 3 5-6"/>

                                @break

                            @case('withdrawal')

                                <rect x="3" y="3"
                                      width="18" height="18"
                                      rx="4"/>

                                <path d="M12 7v10m-4-4 4 4 4-4"/>

                                @break

                            @case('bank')

                                <path d="m3 10 9-7 9 7"/>
                                <path d="M4 10h16"/>
                                <path d="M6 10v7M10 10v7M14 10v7M18 10v7"/>
                                <path d="M3 21h18M4 17h16"/>

                                @break

                            @case('refund')

                                <path d="M3 12a9 9 0 1 0 3-7"/>
                                <path d="M3 3v6h6"/>

                                @break

                            @default

                                <rect x="3" y="5"
                                      width="18" height="14"
                                      rx="3"/>

                                <path d="M16 10h5v4h-5z"/>

                        @endswitch

                    </svg>

                </div>

                <div class="finance-transaction-info">

                    <strong>
                        {{ $transactionName }}
                    </strong>

                    <small>
                        {{ $meta['description'] }}
                    </small>

                </div>

            </div>

        </td>

        <td>

            <span class="finance-date">

                {{ \Carbon\Carbon::parse(
                    $transaction->created_at
                )->format('d/m/Y H:i') }}

            </span>

        </td>

        <td>

            <span class="finance-nominal {{ $amountClass }}">

                Rp {{ number_format(
                    $transaction->amount,
                    0, ',', '.'
                ) }}

            </span>

        </td>

        <td>

            <span class="finance-badge tx-{{ $meta['color'] }}">

                <span class="finance-badge-dot"></span>

                {{ $meta['label'] }}

            </span>

        </td>

    </tr>

@empty

    <tr>

        <td colspan="4" class="finance-empty">

            <svg width="42" height="42"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5">

                <rect x="4" y="3"
                      width="16" height="18"
                      rx="3"/>

                <path d="M8 8h8M8 12h8M8 16h5"/>

            </svg>

            Belum ada transaksi saldo.

        </td>

    </tr>

@endforelse


                </tbody>

            </table>

        </div>

 @if($transactions->hasPages())

    <div class="finance-pagination">

        <p class="finance-page-summary">
            Menampilkan
            {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }}
            dari {{ $transactions->total() }} transaksi
        </p>

        <div class="finance-page-buttons">

            @if($transactions->onFirstPage())

                <span class="finance-page-btn disabled">
                    &lsaquo; Sebelumnya
                </span>

            @else

                <a href="{{ $transactions->previousPageUrl() }}"
                   class="finance-page-btn">
                    &lsaquo; Sebelumnya
                </a>

            @endif

            @foreach($transactions->getUrlRange(
                max(1, $transactions->currentPage() - 2),
                min(
                    $transactions->lastPage(),
                    $transactions->currentPage() + 2
                )
            ) as $page => $url)

                <a href="{{ $url }}"
                   class="finance-page-btn {{ $page == $transactions->currentPage() ? 'active' : '' }}">
                    {{ $page }}
                </a>

            @endforeach

            @if($transactions->hasMorePages())

                <a href="{{ $transactions->nextPageUrl() }}"
                   class="finance-page-btn">
                    Berikutnya &rsaquo;
                </a>

            @else

                <span class="finance-page-btn disabled">
                    Berikutnya &rsaquo;
                </span>

            @endif

        </div>

    </div>

@endif

    </div>

</div>

@endsection
