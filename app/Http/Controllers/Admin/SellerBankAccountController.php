<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerBankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SellerBankAccountController extends Controller
{
    // Memastikan akses hanya untuk admin dalam Sandbox
    private function ensureAdmin(Request $request): void
    {
        abort_unless(
            $request->user()
            && $request->user()->role === 'admin',
            403
        );

        abort_unless(
            \App\Services\MidtransService::allowsFinanceDemo()
            && !config('services.midtrans.is_production'),
            403
        );
    }

    // Menampilkan daftar rekening seller
    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $status = $request->query('status', 'all');

        $accounts = SellerBankAccount::query()
            ->with('seller')
            ->where('is_active', true)
            ->when(
                in_array($status, [
                    'pending',
                    'verified',
                    'rejected'
                ], true),
                fn ($query) => $query->where(
                    'verification_status',
                    $status
                )
            )
            ->orderByRaw(
                "CASE WHEN verification_status = 'pending'
                THEN 0 ELSE 1 END"
            )
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $base = SellerBankAccount::query()
            ->where('is_active', true);

        $pending = (clone $base)
            ->where('verification_status', 'pending')
            ->count();

        $verified = (clone $base)
            ->where('verification_status', 'verified')
            ->count();

        $rejected = (clone $base)
            ->where('verification_status', 'rejected')
            ->count();

        return view('admin.bank-accounts.index', compact(
            'accounts',
            'pending',
            'verified',
            'rejected',
            'status'
        ));
    }

    // Menyetujui rekening simulasi seller
    public function verify(
        Request $request,
        SellerBankAccount $account
    ) {
        $this->ensureAdmin($request);

        DB::transaction(function () use ($request, $account) {

            $current = SellerBankAccount::query()
                ->whereKey($account->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !$current->is_active
                || $current->verification_status !== 'pending'
            ) {
                throw ValidationException::withMessages([
                    'account' =>
                        'Rekening sudah diproses atau tidak aktif.',
                ]);
            }

            $isSeller = DB::table('seller_applications')
                ->where('user_id', $current->seller_id)
                ->where('status', 'approved')
                ->exists();

            if (!$isSeller) {
                throw ValidationException::withMessages([
                    'account' =>
                        'Pemilik rekening bukan seller aktif.',
                ]);
            }

            // Mencegah admin memverifikasi rekening sendiri
            abort_if(
                (int) $current->seller_id
                === (int) $request->user()->id,
                403
            );

            $current->verification_status = 'verified';
            $current->verified_by = $request->user()->id;
            $current->verified_at = now();
            $current->verification_note =
                'Rekening simulasi disetujui oleh Admin.';
            $current->save();

        }, 3);

if ($request->expectsJson()) {
    return response()->json([
        'success' => true,
        'message' => 'Rekening seller berhasil diverifikasi.',
    ]);
}

return back()->with(
    'success',
    'Rekening seller berhasil diverifikasi.'
);
    }

    // Menolak rekening seller
    public function reject(
        Request $request,
        SellerBankAccount $account
    ) {
        $this->ensureAdmin($request);

        $data = $request->validate([
            'verification_note' => [
                'required',
                'string',
                'min:5',
                'max:500',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $account,
            $data
        ) {

            $current = SellerBankAccount::query()
                ->whereKey($account->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !$current->is_active
                || $current->verification_status !== 'pending'
            ) {
                throw ValidationException::withMessages([
                    'account' =>
                        'Rekening sudah diproses atau tidak aktif.',
                ]);
            }

            abort_if(
                (int) $current->seller_id
                === (int) $request->user()->id,
                403
            );

            $current->verification_status = 'rejected';
            $current->verified_by = $request->user()->id;
            $current->verified_at = now();
            $current->verification_note =
                $data['verification_note'];

            $current->save();

        }, 3);

if ($request->expectsJson()) {
    return response()->json([
        'success' => true,
        'message' => 'Rekening seller berhasil ditolak.',
    ]);
}

return back()->with(
    'success',
    'Rekening seller berhasil ditolak.'
);
    }
}