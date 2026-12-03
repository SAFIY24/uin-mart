
@extends('layouts.app')

@section('title', 'Tarik Dana - UIN Mart')

@section('content')

<style>
.sw-page {
    max-width: 1100px;
    margin: 30px auto;
    padding: 0 20px;
    color: #292929;
}

.sw-back {
    color: #800e19;
    font-weight: 600;
    text-decoration: none;
}

.sw-heading {
    margin: 24px 0;
}

.sw-heading h1 {
    font-size: 30px;
    font-weight: 750;
    margin-bottom: 8px;
}

.sw-muted {
    color: #777;
    font-size: 14px;
}

.sw-notice {
    background: #fff4dc;
    color: #956600;
    padding: 14px 18px;
    border-radius: 12px;
    margin-bottom: 22px;
    font-size: 13px;
}

.sw-balance {
    background: linear-gradient(120deg, #650b13, #a32130);
    color: white;
    padding: 28px;
    border-radius: 18px;
    margin-bottom: 24px;
}

.sw-balance strong {
    display: block;
    font-size: 36px;
    margin: 12px 0;
}

.sw-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 22px;
    align-items: start;
}

.sw-card {
    background: white;
    border: 1px solid #eee0e2;
    border-radius: 16px;
    padding: 25px;
}

.sw-card h2 {
    font-size: 20px;
    margin-bottom: 20px;
}

.sw-field {
    margin-bottom: 20px;
}

.sw-field label {
    display: block;
    font-size: 14px;
    font-weight: 650;
    margin-bottom: 9px;
}

.sw-field select,
.sw-field input,
.sw-field textarea {
    width: 100%;
    box-sizing: border-box;
    padding: 13px;
    border: 1px solid #ded8d9;
    border-radius: 10px;
    background: white;
    font-size: 14px;
    outline: none;
}

.sw-field select:focus,
.sw-field input:focus,
.sw-field textarea:focus {
    border-color: #800e19;
    box-shadow: 0 0 0 3px #800e1910;
}

.sw-field small {
    display: block;
    margin-top: 8px;
    color: #888;
}

.sw-quick {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 12px;
}

.sw-quick button {
    background: #faf2f3;
    color: #800e19;
    border: 1px solid #ead3d6;
    border-radius: 8px;
    padding: 9px 13px;
    cursor: pointer;
    font-weight: 600;
}

.sw-quick button:hover {
    background: #800e19;
    color: white;
}

.sw-summary {
    background: #faf8f8;
    padding: 16px;
    border-radius: 12px;
    margin-bottom: 18px;
}

.sw-summary-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 9px 0;
    font-size: 14px;
}

.sw-submit {
    width: 100%;
    border: 0;
    border-radius: 10px;
    padding: 14px;
    background: #800e19;
    color: white;
    font-weight: 700;
    cursor: pointer;
}

.sw-submit:disabled {
    opacity: .45;
    cursor: not-allowed;
}

.sw-history {
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.sw-history:last-child {
    border-bottom: none;
}

.sw-history-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

.sw-badge {
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.sw-badge.pending {
    background: #fff4dc;
    color: #956600;
}

.sw-badge.approved {
    background: #e6efff;
    color: #285bb0;
}

.sw-badge.completed {
    background: #e5f5eb;
    color: #16834b;
}

.sw-badge.rejected {
    background: #fde8e8;
    color: #b42318;
}

.sw-success,
.sw-error {
    padding: 15px;
    margin-bottom: 18px;
    border-radius: 10px;
}

.sw-success {
    background: #e5f5eb;
    color: #16834b;
}

.sw-error {
    background: #fde8e8;
    color: #b42318;
}

.sw-empty {
    padding: 35px 15px;
    text-align: center;
    color: #888;
    background: #faf8f8;
    border-radius: 12px;
}

@media (max-width: 800px) {
    .sw-grid {
        grid-template-columns: 1fr;
    }

    .sw-page {
        padding: 0 12px;
    }
}
</style>

<div class="sw-page">

    <a href="{{ route('seller.wallet.index') }}"
       class="sw-back">
        &larr; Kembali ke Keuangan Seller
    </a>

    <div class="sw-heading">
        <h1>Tarik Dana</h1>
        <p class="sw-muted">
            Tarik saldo pendapatan ke rekening bank Anda.
        </p>
    </div>

    <div class="sw-notice">
        Mode Sandbox — Penarikan dana hanya simulasi.
        Tidak ada transfer uang sungguhan.
    </div>

    @if(session('success'))
        <div class="sw-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="sw-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- SALDO TERSEDIA -->
    <div class="sw-balance">

        <span>Saldo Tersedia</span>

        <strong>
            Rp {{ number_format(
                $wallet->available_balance, 0, ',', '.'
            ) }}
        </strong>

        <span>
            Saldo yang dapat diajukan untuk penarikan.
        </span>

    </div>

    <div class="sw-grid">

        <!-- FORM PENARIKAN -->
        <div class="sw-card">

            <h2>Ajukan Penarikan</h2>

            @if($accounts->isEmpty())

                <p class="sw-muted">
                    Anda belum memiliki rekening terverifikasi.
                </p>

                <a class="sw-back"
                   href="{{ route('seller.bank-accounts.index') }}">
                    Kelola Rekening Bank &rarr;
                </a>

            @else

                <form method="POST"
                      action="{{ route('seller.withdrawals.store') }}"
                      id="sw-form">

                    @csrf

                    <input type="hidden"
                           name="request_token"
                           value="{{ old('request_token', $requestToken) }}">

                    <!-- REKENING TUJUAN -->
                    <div class="sw-field">

                        <label for="sw-account">
                            Rekening Tujuan
                        </label>

                        <select id="sw-account"
                                name="bank_account_id"
                                required>

                            @foreach($accounts as $account)

                                <option value="{{ $account->id }}"
                                    @selected(old('bank_account_id') == $account->id)>

                                    {{ $account->bank_name }}
                                    -
                                    {{ $account->masked_account_number }}
                                    -
                                    {{ $account->account_holder }}

                                </option>

                            @endforeach

                        </select>

                        <small>
                            Hanya rekening terverifikasi yang dapat digunakan.
                        </small>

                    </div>

                    <!-- NOMINAL PENARIKAN -->
                    <div class="sw-field">

                        <label for="sw-amount">
                            Nominal Penarikan (Rp)
                        </label>

                        <input type="number"
                               id="sw-amount"
                               name="amount"
                               value="{{ old('amount') }}"
                               min="10000"
                               max="{{ min($wallet->available_balance, 100000000) }}"
                               step="1"
                               placeholder="10000"
                               required>

                        <small>
                            Minimal penarikan Rp 10.000.
                        </small>

                        <div class="sw-quick">

                            @foreach([10000, 15000, 20000] as $nominal)

                                @if($nominal <= $wallet->available_balance)

                                    <button type="button"
                                            data-amount="{{ $nominal }}">

                                        Rp {{ number_format(
                                            $nominal, 0, ',', '.'
                                        ) }}

                                    </button>

                                @endif

                            @endforeach

                            @if($wallet->available_balance >= 10000)

                                <button type="button"
                                        data-amount="{{ min($wallet->available_balance, 100000000) }}">
                                    Maksimal
                                </button>

                            @endif

                        </div>

                    </div>

                    <!-- CATATAN SELLER -->
                    <div class="sw-field">

                        <label for="sw-note">
                            Catatan (Opsional)
                        </label>

                        <textarea id="sw-note"
                                  name="seller_note"
                                  rows="3"
                                  maxlength="500"
                                  placeholder="Tambahkan catatan penarikan">{{ old('seller_note') }}</textarea>

                    </div>

                    <!-- RINGKASAN PENARIKAN -->
                    <div class="sw-summary">

                        <div class="sw-summary-row">
                            <span>Biaya Admin</span>
                            <strong>Rp 0</strong>
                        </div>

                        <div class="sw-summary-row">
                            <span>Total Diterima</span>
                            <strong id="sw-total">Rp 0</strong>
                        </div>

                        <div class="sw-summary-row">
                            <span>Sisa Saldo</span>
                            <strong id="sw-remaining">
                                Rp {{ number_format(
                                    $wallet->available_balance,
                                    0, ',', '.'
                                ) }}
                            </strong>
                        </div>

                    </div>

                    <button type="submit"
                            id="sw-submit"
                            class="sw-submit"
                            @disabled($wallet->available_balance < 10000)>

                        Ajukan Penarikan

                    </button>

                </form>

            @endif

        </div>

        <!-- RIWAYAT PENARIKAN -->
        <div class="sw-card">

            <h2>Riwayat Penarikan</h2>

            @forelse($withdrawals as $withdrawal)

                <div class="sw-history">

                    <div class="sw-history-top">

                        <strong>
                            Rp {{ number_format(
                                $withdrawal->amount, 0, ',', '.'
                            ) }}
                        </strong>

                        <span class="sw-badge {{ $withdrawal->status }}">

                            {{ match($withdrawal->status) {
                                'approved' => 'Disetujui',
                                'completed' => 'Selesai',
                                'rejected' => 'Ditolak',
                                default => 'Menunggu'
                            } }}

                        </span>

                    </div>

                    <p class="sw-muted">

                        {{ $withdrawal->bank_name }}
                        -
                        {{ $withdrawal->masked_account_number }}

                    </p>

                    <p class="sw-muted">

                        {{ $withdrawal->created_at->format('d/m/Y H:i') }}

                    </p>

                    @if($withdrawal->admin_note)

                        <p class="sw-muted">
                            {{ $withdrawal->admin_note }}
                        </p>

                    @endif

                </div>

            @empty

                <div class="sw-empty">

                    <svg width="48" height="48"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="#aaa"
                         stroke-width="1.4"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <rect x="3" y="5" width="18" height="15" rx="3"/>
                        <path d="M16 12h5M16 16h2"/>

                    </svg>

                    <p>Belum ada riwayat penarikan dana.</p>

                </div>

            @endforelse

            {{ $withdrawals->links() }}

        </div>

    </div>

</div>

<script>
(function () {
    const form = document.getElementById('sw-form');
    const input = document.getElementById('sw-amount');
    const submit = document.getElementById('sw-submit');

    if (!form || !input || !submit) return;

    const balance = @json((int) $wallet->available_balance);

    const format = value =>
        'Rp ' + new Intl.NumberFormat('id-ID').format(value);

    // Memperbarui ringkasan nominal penarikan
    function updateSummary() {
        const amount = Number(input.value) || 0;

        const valid = Number.isInteger(amount)
            && amount >= 10000
            && amount <= balance
            && amount <= 100000000;

        document.getElementById('sw-total').textContent =
            format(amount);

        document.getElementById('sw-remaining').textContent =
            valid ? format(balance - amount) : '-';

        submit.disabled = !valid;

        return valid;
    }

    // Tombol nominal cepat
    form.querySelectorAll('[data-amount]').forEach(button => {
        button.addEventListener('click', function () {
            input.value = this.dataset.amount;
            updateSummary();
        });
    });

    input.addEventListener('input', updateSummary);

    // Konfirmasi sebelum mengirim pengajuan
    form.addEventListener('submit', function (event) {

        if (!updateSummary()) {
            event.preventDefault();
            return;
        }

        if (!confirm('Ajukan penarikan dana simulasi ini?')) {
            event.preventDefault();
            return;
        }

        submit.disabled = true;
        submit.textContent = 'Memproses...';
    });

    updateSummary();
})();
</script>

@endsection
