<?php

namespace App\Http\Controllers;

use App\Models\SellerWallet;
use App\Models\SellerBankAccount;
use App\Models\SellerWithdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SellerWithdrawalController extends Controller
{
    private function ensureSeller(Request $request): void
    {
        abort_unless(
            \App\Services\MidtransService::allowsFinanceDemo()
            && !config('services.midtrans.is_production', true),
            403
        );

        abort_unless(
            $request->user()
            && $request->user()->role !== 'admin',
            403
        );

        abort_unless(
            DB::table('seller_applications')
                ->where('user_id', $request->user()->id)
                ->where('status', 'approved')
                ->exists(),
            403
        );
    }

    // Menampilkan halaman penarikan dana
    public function index(Request $request)
    {
        $this->ensureSeller($request);

        $sellerId = $request->user()->id;

        $wallet = SellerWallet::firstOrCreate([
            'seller_id' => $sellerId,
        ]);

        $accounts = SellerBankAccount::query()
            ->where('seller_id', $sellerId)
            ->where('is_active', true)
            ->where('verification_status', 'verified')
            ->orderByDesc('is_default')
            ->get();

        $withdrawals = SellerWithdrawal::query()
            ->where('seller_id', $sellerId)
            ->orderByDesc('id')
            ->paginate(10);

        $requestToken = (string) Str::uuid();

        return view('seller.withdrawals.index', compact(
            'wallet',
            'accounts',
            'withdrawals',
            'requestToken'
        ));
    }

    // Mengajukan penarikan dana simulasi
    public function store(Request $request)
    {
        $this->ensureSeller($request);

        $data = $request->validate([
            'bank_account_id' => [
                'required',
                'integer',
            ],
            'amount' => [
                'required',
                'integer',
                'min:10000',
                'max:100000000',
            ],
            'request_token' => [
                'required',
                'uuid',
            ],
            'seller_note' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $sellerId = $request->user()->id;
        $amount = (int) $data['amount'];

        // Nomor unik untuk mencegah pengajuan ganda
        $number = 'WD-' . $data['request_token'];

        DB::transaction(function () use (
            $sellerId,
            $amount,
            $number,
            $data
        ) {
            $wallet = SellerWallet::query()
                ->where('seller_id', $sellerId)
                ->lockForUpdate()
                ->firstOrFail();

            $existing = SellerWithdrawal::query()
                ->where('withdrawal_number', $number)
                ->first();

            if ($existing) {
                abort_unless(
                    (int) $existing->seller_id === (int) $sellerId,
                    403
                );

                if (
                    (int) $existing->amount !== $amount
                    || (int) $existing->bank_account_id
                        !== (int) $data['bank_account_id']
                ) {
                    throw ValidationException::withMessages([
                        'amount' => 'Token pengajuan sudah digunakan.',
                    ]);
                }

                return;
            }

            // Rekening harus milik seller dan terverifikasi
            $account = SellerBankAccount::query()
                ->whereKey($data['bank_account_id'])
                ->where('seller_id', $sellerId)
                ->where('is_active', true)
                ->where('verification_status', 'verified')
                ->lockForUpdate()
                ->first();

            if (!$account) {
                throw ValidationException::withMessages([
                    'bank_account_id' =>
                        'Rekening tidak valid atau belum terverifikasi.',
                ]);
            }

            if ($wallet->available_balance < $amount) {
                throw ValidationException::withMessages([
                    'amount' => 'Saldo tersedia tidak mencukupi.',
                ]);
            }

            $availableBefore = (int) $wallet->available_balance;
            $heldBefore = (int) $wallet->held_balance;
            $withdrawalBefore = (int) $wallet->withdrawal_balance;

            // Memindahkan saldo tersedia ke saldo penarikan
            // dengan pemeriksaan saldo secara atomik
            $updated = SellerWallet::query()
                ->whereKey($wallet->id)
                ->where('available_balance', $availableBefore)
                ->where('held_balance', $heldBefore)
                ->where('withdrawal_balance', $withdrawalBefore)
                ->where('available_balance', '>=', $amount)
                ->update([
                    'available_balance' =>
                        DB::raw('available_balance - ' . $amount),
                    'withdrawal_balance' =>
                        DB::raw('withdrawal_balance + ' . $amount),
                    'updated_at' => now(),
                ]);

            if ($updated !== 1) {
                throw ValidationException::withMessages([
                    'amount' =>
                        'Saldo berubah. Silakan ulangi pengajuan.',
                ]);
            }

            // Menyimpan rekening tujuan sebagai snapshot
            $withdrawal = new SellerWithdrawal();

            $withdrawal->forceFill([
                'withdrawal_number' => $number,
                'seller_id' => $sellerId,
                'wallet_id' => $wallet->id,
                'bank_account_id' => $account->id,
                'bank_name' => $account->bank_name,
                'account_number' => $account->account_number,
                'account_holder' => $account->account_holder,
                'amount' => $amount,
                'admin_fee' => 0,
                'net_amount' => $amount,
                'status' => 'pending',
                'seller_note' => $data['seller_note'] ?? null,
            ])->save();

            // Mencatat transaksi ke riwayat saldo seller
            DB::table('seller_wallet_transactions')->insert([
                'wallet_id' => $wallet->id,
                'seller_id' => $sellerId,
                'order_id' => null,
                'allocation_id' => null,
                'type' => 'withdrawal_requested',
                'amount' => $amount,
                'available_before' => $availableBefore,
                'available_after' => $availableBefore - $amount,
                'held_before' => $heldBefore,
                'held_after' => $heldBefore,
                'withdrawal_before' => $withdrawalBefore,
                'withdrawal_after' => $withdrawalBefore + $amount,
                'reference_key' =>
                    'sandbox-withdrawal-requested:' . $withdrawal->id,
                'description' =>
                    'Pengajuan penarikan dana simulasi',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        }, 3);

        return redirect()
            ->route('seller.withdrawals.index')
            ->with(
                'success',
                'Pengajuan penarikan berhasil. Menunggu persetujuan Admin.'
            );
    }
}
