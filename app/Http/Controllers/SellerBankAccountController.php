<?php

namespace App\Http\Controllers;

use App\Models\SellerBankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SellerBankAccountController extends Controller
{
    private const BANKS = [
        'bca' => 'Bank Central Asia (BCA)',
        'bri' => 'Bank Rakyat Indonesia (BRI)',
        'bni' => 'Bank Negara Indonesia (BNI)',
        'mandiri' => 'Bank Mandiri',
        'bsi' => 'Bank Syariah Indonesia (BSI)',
        'cimb' => 'CIMB Niaga',
        'permata' => 'Bank Permata',
        'btn' => 'Bank BTN',
        'bsi_sumbar' => 'Bank Nagari',
        'danamon' => 'Bank Danamon',
        'jago' => 'Bank Jago',
        'seabank' => 'SeaBank',
    ];

    // Memastikan pengguna merupakan seller yang disetujui
    private function ensureSeller(Request $request): int
    {
        abort_unless(
            \App\Services\MidtransService::allowsFinanceDemo()
            && !config('services.midtrans.is_production'),
            403
        );

        $sellerId = (int) $request->user()->id;

        abort_unless(
            DB::table('seller_applications')
                ->where('user_id', $sellerId)
                ->where('status', 'approved')
                ->exists(),
            403
        );

        return $sellerId;
    }

    // Menampilkan daftar rekening seller
    public function index(Request $request)
    {
        $sellerId = $this->ensureSeller($request);

        $accounts = SellerBankAccount::query()
            ->where('seller_id', $sellerId)
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();

        $banks = self::BANKS;

        return view('seller.bank-accounts.index', compact(
            'accounts',
            'banks'
        ));
    }

    // Menambahkan rekening bank baru
    public function store(Request $request)
    {
        $sellerId = $this->ensureSeller($request);

        $data = $request->validate([
            'bank_code' => [
                'required',
                Rule::in(array_keys(self::BANKS)),
            ],
            'account_number' => [
                'required',
                'string',
                'regex:/^[0-9]{6,30}$/',
            ],
            'account_holder' => [
                'required',
                'string',
                'max:150',
            ],
        ]);

        DB::transaction(function () use ($sellerId, $data) {

            // Mengunci data seller selama proses penyimpanan
            DB::table('users')
                ->where('id', $sellerId)
                ->lockForUpdate()
                ->first();

            $accounts = SellerBankAccount::query()
                ->where('seller_id', $sellerId)
                ->where('is_active', true)
                ->get();

            // Mencegah rekening yang sama didaftarkan dua kali
            foreach ($accounts as $account) {
                if (
                    $account->bank_code === $data['bank_code']
                    && $account->account_number === $data['account_number']
                ) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'account_number' =>
                            'Rekening ini sudah terdaftar.',
                    ]);
                }
            }

            if ($accounts->count() >= 5) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'bank_code' =>
                        'Maksimal 5 rekening bank aktif.',
                ]);
            }

            $account = new SellerBankAccount();

            $account->seller_id = $sellerId;
            $account->bank_code = $data['bank_code'];
            $account->bank_name = self::BANKS[$data['bank_code']];
            $account->account_number = $data['account_number'];
            $account->account_holder = trim($data['account_holder']);

            $account->is_default = $accounts->isEmpty();
            $account->is_active = true;
            $account->verification_status = 'pending';

            $account->save();

        }, 3);

        return redirect()
            ->route('seller.bank-accounts.index')
            ->with(
                'success',
                'Rekening berhasil ditambahkan. Menunggu verifikasi Admin.'
            );
    }
}