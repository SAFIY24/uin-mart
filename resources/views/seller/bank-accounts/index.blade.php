
@extends('layouts.app')

@section('title', 'Rekening Bank - UIN Mart')

@section('content')

<style>
.bank-page {
    max-width: 1150px;
    margin: 30px auto;
    padding: 0 20px;
}

.bank-back {
    color: #800e19;
    font-weight: 600;
    text-decoration: none;
}

.bank-heading {
    margin: 25px 0;
}

.bank-heading h1 {
    font-size: 28px;
    font-weight: 750;
}

.bank-heading p {
    color: #777;
    margin-top: 8px;
}

.bank-notice {
    background: #fff4d8;
    color: #956600;
    padding: 14px 18px;
    border-radius: 10px;
    margin-bottom: 22px;
    font-size: 13px;
}

.bank-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    align-items: start;
}

.bank-panel {
    background: #fff;
    border: 1px solid #eee0e2;
    border-radius: 16px;
    padding: 26px;
}

.bank-panel h2 {
    color: #800e19;
    font-size: 20px;
    margin-bottom: 22px;
}

.bank-field {
    margin-bottom: 20px;
}

.bank-field label {
    display: block;
    margin-bottom: 9px;
    font-size: 14px;
    font-weight: 600;
}

.bank-field input,
.bank-field select {
    width: 100%;
    box-sizing: border-box;
    min-height: 46px;
    padding: 12px 14px;
    border: 1px solid #ddd;
    border-radius: 9px;
    background: #fff;
    font-size: 14px;
    outline: none;
}

.bank-field input:focus,
.bank-field select:focus {
    border-color: #800e19;
    box-shadow: 0 0 0 3px rgba(128,14,25,.08);
}

.bank-submit {
    width: 100%;
    border: 0;
    background: #800e19;
    color: #fff;
    border-radius: 10px;
    padding: 14px;
    font-weight: 650;
    cursor: pointer;
}

.bank-submit:hover {
    background: #650b13;
}

.bank-item {
    padding: 18px;
    border: 1px solid #eee0e2;
    border-radius: 12px;
    margin-bottom: 15px;
}

.bank-item h3 {
    font-size: 16px;
    margin-bottom: 10px;
}

.bank-number {
    font-size: 20px;
    letter-spacing: 2px;
    font-weight: 700;
    color: #333;
    margin: 8px 0;
}

.bank-owner {
    color: #777;
    font-size: 13px;
}

.bank-badge {
    display: inline-block;
    border-radius: 30px;
    font-size: 12px;
    padding: 6px 12px;
    margin-top: 13px;
}

.bank-pending {
    background: #fff3d7;
    color: #956600;
}

.bank-verified {
    background: #e3f5e9;
    color: #16834b;
}

.bank-rejected {
    background: #fde7e7;
    color: #b42318;
}

.bank-default {
    color: #800e19;
    font-size: 12px;
    margin-top: 12px;
    font-weight: 600;
}

.bank-success {
    background: #e5f5eb;
    color: #16834b;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.bank-error {
    background: #fde8e8;
    color: #b42318;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.bank-empty {
    text-align: center;
    color: #888;
    padding: 35px 10px;
}

@media (max-width: 850px) {
    .bank-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="bank-page">

    <a href="{{ route('seller.wallet.index') }}"
       class="bank-back">
        &larr; Kembali ke Keuangan Seller
    </a>

    <div class="bank-heading">
        <h1>Rekening Bank</h1>
        <p>Kelola rekening tujuan penarikan dana Anda.</p>
    </div>

    <div class="bank-notice">
        Mode Sandbox — Gunakan rekening simulasi.
        Tidak ada pencairan uang nyata.
    </div>

    @if(session('success'))
        <div class="bank-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bank-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="bank-grid">

        <div class="bank-panel">

            <h2>Tambah Rekening Bank</h2>

            <form method="POST"
                  action="{{ route('seller.bank-accounts.store') }}">

                @csrf

                <div class="bank-field">
                    <label for="bank_code">Nama Bank</label>

                    <select name="bank_code"
                            id="bank_code"
                            required>

                        <option value="">Pilih Bank</option>

                        @foreach($banks as $code => $name)

                            <option value="{{ $code }}"
                                @selected(old('bank_code') === $code)>

                                {{ $name }}

                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="bank-field">
                    <label for="account_number">
                        Nomor Rekening
                    </label>

                    <input type="text"
                           id="account_number"
                           name="account_number"
                           inputmode="numeric"
                           minlength="6"
                           maxlength="30"
                           pattern="[0-9]{6,30}"
                           autocomplete="off"
                           placeholder="Masukkan nomor rekening"
                           required>
                </div>

                <div class="bank-field">
                    <label for="account_holder">
                        Nama Pemilik Rekening
                    </label>

                    <input type="text"
                           id="account_holder"
                           name="account_holder"
                           value="{{ old('account_holder') }}"
                           maxlength="150"
                           placeholder="Nama pemilik rekening"
                           required>
                </div>

                <button type="submit"
                        class="bank-submit">
                    + Simpan Rekening
                </button>

            </form>

        </div>

        <div class="bank-panel">

            <h2>Rekening Terdaftar</h2>

            @forelse($accounts as $account)

                <div class="bank-item">

                    <h3>{{ $account->bank_name }}</h3>

                    <div class="bank-number">
                        {{ $account->masked_account_number }}
                    </div>

                    <div class="bank-owner">
                        {{ $account->account_holder }}
                    </div>

                    @if($account->is_default)
                        <div class="bank-default">
                            Rekening Utama
                        </div>
                    @endif

                    @if($account->verification_status === 'verified')

                        <span class="bank-badge bank-verified">
                            Terverifikasi
                        </span>

                    @elseif($account->verification_status === 'rejected')

                        <span class="bank-badge bank-rejected">
                            Ditolak
                        </span>

                    @else

                        <span class="bank-badge bank-pending">
                            Menunggu Verifikasi
                        </span>

                    @endif

                </div>

            @empty

                <div class="bank-empty">
                    Belum ada rekening bank terdaftar.
                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection
