
@extends('layouts.admin')

@section('title', 'Pencairan Dana Seller - UIN Mart')

@section('admin_content')

<style>
.aw-page {
    width: 100%;
    color: #292929;
}

.aw-heading {
    margin-bottom: 24px;
}

.aw-heading h1 {
    font-size: 28px;
    font-weight: 750;
    margin: 8px 0;
}

.aw-muted {
    color: #777;
    font-size: 13px;
}

.aw-notice {
    background: #fff4dc;
    color: #956600;
    padding: 15px 18px;
    border-radius: 12px;
    margin-bottom: 24px;
    font-size: 13px;
}

.aw-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 24px;
}

.aw-stat {
    padding: 20px;
    background: #fff;
    border: 1px solid #eee0e2;
    border-radius: 14px;
}

.aw-stat strong {
    display: block;
    font-size: 30px;
    margin-top: 10px;
}

.aw-pending { color: #b08015; }
.aw-approved { color: #285bb0; }
.aw-completed { color: #16834b; }
.aw-rejected { color: #b42318; }

.aw-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 22px;
}

.aw-filter {
    padding: 10px 17px;
    border: 1px solid #eee0e2;
    background: white;
    border-radius: 9px;
    color: #555;
    text-decoration: none;
    font-size: 14px;
}

.aw-filter.active {
    background: #800e19;
    color: white;
    border-color: #800e19;
}

.aw-card {
    background: white;
    border: 1px solid #eee0e2;
    border-radius: 15px;
    padding: 24px;
    margin-bottom: 18px;
}

.aw-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 18px;
}

.aw-amount {
    color: #800e19;
    font-size: 28px;
    font-weight: 750;
    margin-top: 8px;
}

.aw-badge {
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 650;
}

.aw-badge.pending {
    background: #fff4dc;
    color: #956600;
}

.aw-badge.approved {
    background: #e6efff;
    color: #285bb0;
}

.aw-badge.completed {
    background: #e5f5eb;
    color: #16834b;
}

.aw-badge.rejected {
    background: #fde8e8;
    color: #b42318;
}

.aw-info {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    padding: 18px 0;
    border-top: 1px solid #eee;
}

.aw-info span {
    display: block;
    color: #888;
    font-size: 12px;
    margin-bottom: 7px;
}

.aw-info strong {
    font-size: 14px;
    overflow-wrap: anywhere;
}

.aw-summary {
    background: #faf7f7;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 18px;
}

.aw-summary-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 7px 0;
    font-size: 14px;
}

.aw-button {
    padding: 12px 20px;
    border: 0;
    border-radius: 9px;
    cursor: pointer;
    font-weight: 650;
    color: white;
}

.aw-approve {
    background: #16834b;
}

.aw-complete {
    background: #800e19;
}

.aw-reject {
    background: #b42318;
}

.aw-reject-panel {
    border: 1px solid #f1d8d8;
    padding: 14px;
    border-radius: 10px;
    margin-top: 15px;
}

.aw-reject-panel summary {
    color: #b42318;
    cursor: pointer;
    font-weight: 600;
}

.aw-reject-panel textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #ddd;
    border-radius: 9px;
    padding: 12px;
    margin: 12px 0;
    min-height: 80px;
}

.aw-confirm {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 14px;
    font-size: 13px;
}

.aw-empty {
    padding: 45px;
    background: white;
    border-radius: 14px;
    text-align: center;
    color: #888;
}

@media (max-width: 850px) {
    .aw-stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .aw-info {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 500px) {
    .aw-info {
        grid-template-columns: 1fr;
    }
}
</style>

@php
    $labels = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
    ];
@endphp

<div class="aw-page">

    <div class="aw-heading">

        <p class="ua-eyebrow">ADMIN / KEUANGAN</p>

        <h1>Pencairan Dana Seller</h1>

        <p class="aw-muted">
            Kelola dan proses pengajuan penarikan dana seller.
        </p>

    </div>

    <div class="aw-notice">
        Mode Sandbox — Pencairan dana hanya simulasi.
        Tidak ada transfer uang sungguhan.
    </div>

    <!-- STATISTIK PENARIKAN -->
    <div class="aw-stats">

        @foreach($labels as $key => $label)

            <div class="aw-stat">

                <span class="aw-muted">
                    {{ $label }}
                </span>

                <strong class="aw-{{ $key }}">
                    {{ $stats[$key] ?? 0 }}
                </strong>

            </div>

        @endforeach

    </div>

    <!-- FILTER STATUS -->
    <div class="aw-filters">

        @foreach(['all' => 'Semua Pengajuan'] + $labels as $key => $label)

            <a href="{{ route(
                    'admin.withdrawals.index',
                    ['status' => $key]
                ) }}"
               class="aw-filter {{ $status === $key ? 'active' : '' }}">

                {{ $label }}

            </a>

        @endforeach

    </div>

    <!-- DAFTAR PENGAJUAN -->
    @forelse($withdrawals as $withdrawal)

        <article class="aw-card">

            <div class="aw-card-top">

                <div>

                    <span class="aw-muted">
                        Pengajuan #{{ $withdrawal->id }}
                    </span>

                    <div class="aw-amount">
                        Rp {{ number_format(
                            $withdrawal->amount, 0, ',', '.'
                        ) }}
                    </div>

                </div>

                <span class="aw-badge {{ $withdrawal->status }}">

                    {{ $labels[$withdrawal->status]
                        ?? $withdrawal->status }}

                </span>

            </div>

            <div class="aw-info">

                <div>
                    <span>Seller ID</span>
                    <strong>{{ $withdrawal->seller_id }}</strong>
                </div>

                <div>
                    <span>Nama Bank</span>
                    <strong>{{ $withdrawal->bank_name }}</strong>
                </div>

                <div>
                    <span>Nomor Rekening</span>
                    <strong>
                        {{ $withdrawal->masked_account_number }}
                    </strong>
                </div>

                <div>
                    <span>Nama Pemilik Rekening</span>
                    <strong>
                        {{ $withdrawal->account_holder }}
                    </strong>
                </div>

                <div>
                    <span>Tanggal Pengajuan</span>
                    <strong>
                        {{ $withdrawal->created_at->format('d/m/Y H:i') }}
                    </strong>
                </div>

                <div>
                    <span>Nomor Referensi</span>
                    <strong>
                        {{ $withdrawal->transfer_reference ?? '-' }}
                    </strong>
                </div>

                @if($withdrawal->seller_note)

                    <div>
                        <span>Catatan Seller</span>
                        <strong>
                            {{ $withdrawal->seller_note }}
                        </strong>
                    </div>

                @endif

                @if($withdrawal->admin_note)

                    <div>
                        <span>Catatan Admin</span>
                        <strong>
                            {{ $withdrawal->admin_note }}
                        </strong>
                    </div>

                @endif

            </div>

            <div class="aw-summary">

                <div class="aw-summary-row">
                    <span>Nominal Penarikan</span>
                    <strong>
                        Rp {{ number_format(
                            $withdrawal->amount, 0, ',', '.'
                        ) }}
                    </strong>
                </div>

                <div class="aw-summary-row">
                    <span>Biaya Admin</span>
                    <strong>
                        Rp {{ number_format(
                            $withdrawal->admin_fee, 0, ',', '.'
                        ) }}
                    </strong>
                </div>

                <div class="aw-summary-row">
                    <span>Total Diterima</span>
                    <strong class="aw-completed">
                        Rp {{ number_format(
                            $withdrawal->net_amount, 0, ',', '.'
                        ) }}
                    </strong>
                </div>

            </div>

            <!-- SETUJUI PENGAJUAN -->
            @if($withdrawal->status === 'pending')

                <form method="POST"
                      action="{{ route(
                          'admin.withdrawals.approve',
                          $withdrawal
                      ) }}">

                    @csrf

                    <button type="submit"
                            class="aw-button aw-approve"
                            onclick="return confirm('Setujui pengajuan penarikan ini?')">

                        &#10003; Setujui Penarikan

                    </button>

                </form>

            @endif

            <!-- KONFIRMASI PENCAIRAN -->
            @if($withdrawal->status === 'approved')

                <form method="POST"
                      action="{{ route(
                          'admin.withdrawals.complete',
                          $withdrawal
                      ) }}">

                    @csrf

                    <label class="aw-confirm">

                        <input type="checkbox"
                               name="confirm_simulation"
                               value="1"
                               required>

                        Saya memahami bahwa pencairan ini hanya simulasi.

                    </label>

                    <button type="submit"
                            class="aw-button aw-complete"
                            onclick="return confirm('Selesaikan pencairan dana simulasi?')">

                        Konfirmasi Pencairan Simulasi

                    </button>

                </form>

            @endif

            <!-- TOLAK PENGAJUAN -->
            @if(in_array($withdrawal->status, ['pending', 'approved'], true))

                <details class="aw-reject-panel">

                    <summary>Tolak Penarikan</summary>

                    <form method="POST"
                          action="{{ route(
                              'admin.withdrawals.reject',
                              $withdrawal
                          ) }}">

                        @csrf

                        <textarea
                            name="admin_note"
                            placeholder="Masukkan alasan penolakan"
                            minlength="5"
                            maxlength="500"
                            required></textarea>

                        <button type="submit"
                                class="aw-button aw-reject"
                                onclick="return confirm('Tolak pengajuan dan kembalikan saldo seller?')">

                            Tolak dan Kembalikan Saldo

                        </button>

                    </form>

                </details>

            @endif

        </article>

    @empty

        <div class="aw-empty">
            Belum ada pengajuan penarikan dana.
        </div>

    @endforelse

    @include('components.order-pagination', ['orders' => $withdrawals, 'paginationLabel' => 'penarikan'])

</div>



@endsection
