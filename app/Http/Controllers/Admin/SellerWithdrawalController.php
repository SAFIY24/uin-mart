<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerWithdrawal;
use App\Models\SellerWallet;
use App\Models\SellerBankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SellerWithdrawalController extends Controller
{
    // Membatasi akses hanya untuk admin dalam mode Sandbox
    private function ensureAdmin(Request $request): void
    {
        abort_unless(
            $request->user()
            && $request->user()->role === 'admin',
            403
        );

        abort_unless(
            \App\Services\MidtransService::allowsFinanceDemo()
            && config('services.midtrans.is_production') === false,
            403
        );
    }

    // Menampilkan daftar pengajuan penarikan
    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $status = $request->query('status', 'all');

        $withdrawals = SellerWithdrawal::query()
            ->when(
                in_array($status, [
                    'pending',
                    'approved',
                    'completed',
                    'rejected'
                ], true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderByRaw(
                "CASE WHEN status = 'pending' THEN 0
                WHEN status = 'approved' THEN 1 ELSE 2 END"
            )
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'pending' => SellerWithdrawal::where(
                'status', 'pending'
            )->count(),

            'approved' => SellerWithdrawal::where(
                'status', 'approved'
            )->count(),

            'completed' => SellerWithdrawal::where(
                'status', 'completed'
            )->count(),

            'rejected' => SellerWithdrawal::where(
                'status', 'rejected'
            )->count(),
        ];

        return view('admin.withdrawals.index', compact(
            'withdrawals',
            'stats',
            'status'
        ));
    }

    // Menyetujui pengajuan penarikan
    public function approve(
        Request $request,
        SellerWithdrawal $withdrawal
    ) {
        $this->ensureAdmin($request);

        DB::transaction(function () use ($request, $withdrawal) {

            $current = SellerWithdrawal::query()
                ->whereKey($withdrawal->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureNotOwn($request, $current);

            $wallet = SellerWallet::query()
                ->whereKey($current->wallet_id)
                ->where('seller_id', $current->seller_id)
                ->lockForUpdate()
                ->firstOrFail();

            $amount = (int) $current->amount;

            $this->ensureAmount($current);

            if ($wallet->withdrawal_balance < $amount) {
                throw ValidationException::withMessages([
                    'withdrawal' => 'Saldo penarikan tidak mencukupi.',
                ]);
            }

            $this->ensureVerifiedAccount($current);

            $updated = SellerWithdrawal::query()
                ->whereKey($current->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'approved',
                    'processed_by' => $request->user()->id,
                    'approved_at' => now(),
                    'admin_note' =>
                        'Pengajuan penarikan simulasi disetujui.',
                    'updated_at' => now(),
                ]);

            if ($updated !== 1) {
                throw ValidationException::withMessages([
                    'withdrawal' => 'Pengajuan sudah diproses.',
                ]);
            }

        }, 3);

 if ($request->expectsJson()) {
    return response()->json([
        'success' => true,
        'message' => 'Pengajuan penarikan berhasil disetujui.',
    ]);
}

return back()->with(
    'success',
    'Pengajuan penarikan berhasil disetujui.'
);
    }

    // Menolak pengajuan dan mengembalikan saldo
    public function reject(
        Request $request,
        SellerWithdrawal $withdrawal
    ) {
        $this->ensureAdmin($request);

        $data = $request->validate([
            'admin_note' => [
                'required',
                'string',
                'min:5',
                'max:500',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $withdrawal,
            $data
        ) {
            $current = SellerWithdrawal::query()
                ->whereKey($withdrawal->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureNotOwn($request, $current);

            $wallet = SellerWallet::query()
                ->whereKey($current->wallet_id)
                ->where('seller_id', $current->seller_id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAmount($current);

            $amount = (int) $current->amount;

            $updated = SellerWithdrawal::query()
                ->whereKey($current->id)
                ->whereIn('status', ['pending', 'approved'])
                ->update([
                    'status' => 'rejected',
                    'processed_by' => $request->user()->id,
                    'rejected_at' => now(),
                    'admin_note' => $data['admin_note'],
                    'updated_at' => now(),
                ]);

            if ($updated !== 1) {
                throw ValidationException::withMessages([
                    'withdrawal' => 'Pengajuan sudah diproses.',
                ]);
            }

            $this->updateWallet(
                $wallet,
                $current,
                'withdrawal_rejected',
                $amount
            );

        }, 3);

 if ($request->expectsJson()) {
    return response()->json([
        'success' => true,
        'message' => 'Penarikan ditolak. Saldo seller telah dikembalikan.',
    ]);
}

return back()->with(
    'success',
    'Penarikan ditolak. Saldo seller telah dikembalikan.'
);
    }

    // Mengonfirmasi pencairan dana simulasi
    public function complete(
        Request $request,
        SellerWithdrawal $withdrawal
    ) {
        $this->ensureAdmin($request);

        $request->validate([
            'confirm_simulation' => ['required', 'accepted'],
        ]);

        DB::transaction(function () use ($request, $withdrawal) {

            $current = SellerWithdrawal::query()
                ->whereKey($withdrawal->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureNotOwn($request, $current);

            $wallet = SellerWallet::query()
                ->whereKey($current->wallet_id)
                ->where('seller_id', $current->seller_id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureAmount($current);
            $this->ensureVerifiedAccount($current);

            $amount = (int) $current->amount;

            $updated = SellerWithdrawal::query()
                ->whereKey($current->id)
                ->where('status', 'approved')
                ->update([
                    'status' => 'completed',
                    'processed_by' => $request->user()->id,
                    'completed_at' => now(),
                    'transfer_reference' =>
                        'SIM-WD-' . $current->id,
                    'admin_note' =>
                        'Pencairan dana simulasi selesai. Tidak ada transfer nyata.',
                    'updated_at' => now(),
                ]);

            if ($updated !== 1) {
                throw ValidationException::withMessages([
                    'withdrawal' =>
                        'Pengajuan belum disetujui atau sudah diproses.',
                ]);
            }

            $this->updateWallet(
                $wallet,
                $current,
                'withdrawal_completed',
                $amount
            );

        }, 3);

 if ($request->expectsJson()) {
    return response()->json([
        'success' => true,
        'message' => 'Pencairan dana simulasi berhasil diselesaikan.',
    ]);
}

return back()->with(
    'success',
    'Pencairan dana simulasi berhasil diselesaikan.'
);
    }

    // Mencegah admin memproses pengajuan sendiri
    private function ensureNotOwn(
        Request $request,
        SellerWithdrawal $withdrawal
    ): void {
        abort_if(
            (int) $request->user()->id
            === (int) $withdrawal->seller_id,
            403
        );
    }

    // Memastikan nominal penarikan konsisten
    private function ensureAmount(
        SellerWithdrawal $withdrawal
    ): void {
        if (
            (int) $withdrawal->amount < 10000
            || (int) $withdrawal->amount > 100000000
            || (int) $withdrawal->admin_fee !== 0
            || (int) $withdrawal->net_amount
                !== (int) $withdrawal->amount
        ) {
            throw ValidationException::withMessages([
                'withdrawal' => 'Nominal penarikan tidak valid.',
            ]);
        }
    }

    // Memastikan rekening tujuan masih valid
    private function ensureVerifiedAccount(
        SellerWithdrawal $withdrawal
    ): void {
        $account = SellerBankAccount::query()
            ->whereKey($withdrawal->bank_account_id)
            ->where('seller_id', $withdrawal->seller_id)
            ->where('is_active', true)
            ->where('verification_status', 'verified')
            ->lockForUpdate()
            ->first();

        if (
            !$account
            || $account->account_number !== $withdrawal->account_number
            || $account->bank_name !== $withdrawal->bank_name
            || $account->account_holder !== $withdrawal->account_holder
        ) {
            throw ValidationException::withMessages([
                'withdrawal' =>
                    'Rekening tujuan tidak valid atau telah berubah.',
            ]);
        }
    }

    // Memperbarui saldo dan mencatat riwayat secara atomik
    private function updateWallet(
        SellerWallet $wallet,
        SellerWithdrawal $withdrawal,
        string $type,
        int $amount
    ): void {
        $availableBefore = (int) $wallet->available_balance;
        $heldBefore = (int) $wallet->held_balance;
        $withdrawalBefore = (int) $wallet->withdrawal_balance;
        $withdrawnBefore = (int) $wallet->total_withdrawn;

        if ($withdrawalBefore < $amount) {
            throw ValidationException::withMessages([
                'withdrawal' => 'Saldo penarikan tidak mencukupi.',
            ]);
        }

        $isRejected = $type === 'withdrawal_rejected';

        $availableAfter = $availableBefore
            + ($isRejected ? $amount : 0);

        $withdrawalAfter = $withdrawalBefore - $amount;

        $withdrawnAfter = $withdrawnBefore
            + ($isRejected ? 0 : $amount);

        $updated = SellerWallet::query()
            ->whereKey($wallet->id)
            ->where('available_balance', $availableBefore)
            ->where('held_balance', $heldBefore)
            ->where('withdrawal_balance', $withdrawalBefore)
            ->where('total_withdrawn', $withdrawnBefore)
            ->update([
                'available_balance' => $availableAfter,
                'withdrawal_balance' => $withdrawalAfter,
                'total_withdrawn' => $withdrawnAfter,
                'updated_at' => now(),
            ]);

        if ($updated !== 1) {
            throw ValidationException::withMessages([
                'withdrawal' => 'Saldo berubah. Silakan coba kembali.',
            ]);
        }

        DB::table('seller_wallet_transactions')->insert([
            'wallet_id' => $wallet->id,
            'seller_id' => $wallet->seller_id,
            'order_id' => null,
            'allocation_id' => null,
            'type' => $type,
            'amount' => $amount,
            'available_before' => $availableBefore,
            'available_after' => $availableAfter,
            'held_before' => $heldBefore,
            'held_after' => $heldBefore,
            'withdrawal_before' => $withdrawalBefore,
            'withdrawal_after' => $withdrawalAfter,
            'reference_key' =>
                'sandbox-' . $type . ':' . $withdrawal->id,
            'description' => $isRejected
                ? 'Penarikan ditolak, saldo dikembalikan'
                : 'Pencairan dana simulasi selesai',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
