
@extends('layouts.admin')

@section('title', 'Verifikasi Rekening Seller - UIN Mart')

@section('admin_content')

<style>
.admin-bank-page {
    width: 100%;
    max-width: 100%;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.ab-heading {
    margin: 25px 0;
}

.ab-heading h1 {
    font-size: 28px;
    font-weight: 750;
}

.ab-heading p {
    color: #777;
    margin-top: 8px;
}

.ab-back {
    color: #800e19;
    text-decoration: none;
    font-weight: 600;
}

.ab-notice {
    padding: 15px 18px;
    background: #fff4d8;
    color: #956600;
    border-radius: 10px;
    margin-bottom: 22px;
    font-size: 13px;
}

.ab-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 24px;
}

.ab-stat {
    background: #fff;
    border: 1px solid #eee0e2;
    border-radius: 15px;
    padding: 24px;
}

.ab-stat span {
    color: #777;
    font-size: 14px;
}

.ab-stat strong {
    display: block;
    font-size: 32px;
    margin-top: 10px;
}

.ab-pending {
    color: #b08015;
}

.ab-verified {
    color: #16834b;
}

.ab-rejected {
    color: #b42318;
}

.ab-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 22px;
}

.ab-filter {
    padding: 10px 18px;
    background: #fff;
    border: 1px solid #eee0e2;
    border-radius: 9px;
    color: #555;
    text-decoration: none;
    font-size: 14px;
}

.ab-filter.active {
    color: #fff;
    background: #800e19;
    border-color: #800e19;
}

.ab-card {
    background: #fff;
    border: 1px solid #eee0e2;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 18px;
}

.ab-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.ab-card-header h2 {
    font-size: 19px;
    color: #800e19;
}

.ab-number {
    font-size: 25px;
    font-weight: 750;
    letter-spacing: 2px;
    margin: 10px 0;
}

.ab-owner {
    color: #777;
    font-size: 14px;
}

.ab-badge {
    display: inline-block;
    border-radius: 25px;
    padding: 7px 13px;
    font-size: 12px;
}

.ab-badge.pending {
    color: #956600;
    background: #fff4d8;
}

.ab-badge.verified {
    color: #16834b;
    background: #e5f5eb;
}

.ab-badge.rejected {
    color: #b42318;
    background: #fde8e8;
}

.ab-details {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    padding: 18px 0;
    border-top: 1px solid #eee;
}

.ab-details span {
    display: block;
    font-size: 12px;
    color: #888;
    margin-bottom: 7px;
}

.ab-details strong {
    font-size: 14px;
}

.ab-actions {
    padding-top: 18px;
    border-top: 1px solid #eee;
}

.ab-button {
    border: 0;
    border-radius: 9px;
    padding: 12px 22px;
    font-weight: 650;
    cursor: pointer;
}

.ab-approve {
    background: #16834b;
    color: #fff;
}

.ab-reject {
    background: #b42318;
    color: #fff;
}

.ab-reject-panel {
    margin-top: 15px;
    padding: 15px;
    border: 1px solid #f1d8d8;
    border-radius: 10px;
}

.ab-reject-panel summary {
    color: #b42318;
    font-weight: 600;
    cursor: pointer;
}

.ab-reject-panel textarea {
    box-sizing: border-box;
    width: 100%;
    min-height: 90px;
    border: 1px solid #ddd;
    border-radius: 9px;
    margin: 15px 0;
    padding: 12px;
}

.ab-success,
.ab-error {
    padding: 15px 18px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.ab-success {
    background: #e5f5eb;
    color: #16834b;
}

.ab-error {
    background: #fde8e8;
    color: #b42318;
}

.ab-empty {
    background: #fff;
    border-radius: 15px;
    text-align: center;
    padding: 45px;
    color: #888;
}

@media (max-width: 650px) {
    .ab-stats {
        grid-template-columns: 1fr;
    }

    .ab-details {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="admin-bank-page">

   <a href="{{ route('admin.index') }}" class="ab-back">
        &larr; Kembali ke Dashboard Admin
    </a>

    <div class="ab-heading">
        <h1>Verifikasi Rekening Seller</h1>
        <p>
            Kelola dan verifikasi rekening tujuan
            penarikan dana seller.
        </p>
    </div>

    <div class="ab-notice">
        Mode Sandbox — Verifikasi rekening hanya simulasi,
        bukan validasi rekening oleh pihak bank.
    </div>

    @if(session('success'))
        <div class="ab-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="ab-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="ab-stats">

        <div class="ab-stat">
            <span>Menunggu Verifikasi</span>
            <strong class="ab-pending">
                {{ $pending }}
            </strong>
        </div>

        <div class="ab-stat">
            <span>Terverifikasi</span>
            <strong class="ab-verified">
                {{ $verified }}
            </strong>
        </div>

        <div class="ab-stat">
            <span>Ditolak</span>
            <strong class="ab-rejected">
                {{ $rejected }}
            </strong>
        </div>

    </div>

    <div class="ab-filters">

        @foreach([
            'all' => 'Semua Rekening',
            'pending' => 'Menunggu',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak'
        ] as $key => $label)

            <a href="{{ route(
                'admin.bank-accounts.index',
                ['status' => $key]
            ) }}"
               class="ab-filter {{ $status === $key ? 'active' : '' }}">

                {{ $label }}

            </a>

        @endforeach

    </div>

    @forelse($accounts as $account)

        <div class="ab-card">

            <div class="ab-card-header">

                <div>
                    <h2>{{ $account->bank_name }}</h2>

                    <div class="ab-number">
                        {{ $account->masked_account_number }}
                    </div>

                    <div class="ab-owner">
                        {{ $account->account_holder }}
                    </div>
                </div>

                <span class="ab-badge {{ $account->verification_status }}">

                    {{ match($account->verification_status) {
                        'verified' => 'Terverifikasi',
                        'rejected' => 'Ditolak',
                        default => 'Menunggu Verifikasi'
                    } }}

                </span>

            </div>

            <div class="ab-details">

                <div>
                    <span>Nama Seller</span>
                    <strong>
                        {{ $account->seller?->name ?? '-' }}
                    </strong>
                </div>

                <div>
                    <span>Seller ID</span>
                    <strong>{{ $account->seller_id }}</strong>
                </div>

                <div>
                    <span>Tanggal Pengajuan</span>
                    <strong>
                        {{ $account->created_at->format('d/m/Y H:i') }}
                    </strong>
                </div>

                @if($account->verified_at)
                    <div>
                        <span>Tanggal Diproses</span>
                        <strong>
                            {{ $account->verified_at->format('d/m/Y H:i') }}
                        </strong>
                    </div>
                @endif

            </div>

            @if($account->verification_status === 'pending')

                <div class="ab-actions">

                    <form method="POST"
                          action="{{ route(
                              'admin.bank-accounts.verify',
                              $account
                          ) }}">

                        @csrf

                        <button type="submit"
                                class="ab-button ab-approve"
                                onclick="return confirm('Verifikasi rekening simulasi ini?')">

                            &#10003; Verifikasi Rekening

                        </button>

                    </form>

                    <details class="ab-reject-panel">

                        <summary>Tolak Rekening</summary>

                        <form method="POST"
                              action="{{ route(
                                  'admin.bank-accounts.reject',
                                  $account
                              ) }}">

                            @csrf

                            <textarea
                                name="verification_note"
                                placeholder="Masukkan alasan penolakan"
                                minlength="5"
                                maxlength="500"
                                required></textarea>

                            <button type="submit"
                                    class="ab-button ab-reject">

                                Konfirmasi Penolakan

                            </button>

                        </form>

                    </details>

                </div>

            @elseif($account->verification_note)

                <div class="ab-details">

                    <div>
                        <span>Catatan Admin</span>
                        <strong>
                            {{ $account->verification_note }}
                        </strong>
                    </div>

                </div>

            @endif

        </div>

    @empty

        <div class="ab-empty">
            Tidak ada rekening seller.
        </div>

    @endforelse

    @include('components.order-pagination', ['orders' => $accounts, 'paginationLabel' => 'rekening'])

</div>



@endsection
