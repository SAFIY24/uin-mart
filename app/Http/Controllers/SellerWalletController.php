<?php

namespace App\Http\Controllers;

use App\Services\SellerWalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellerWalletController extends Controller
{
    public function index(
        Request $request,
        SellerWalletService $walletService
    ) {
        // Memastikan fitur hanya digunakan dalam Sandbox
        abort_unless(
            \App\Services\MidtransService::allowsFinanceDemo()
            && !config('services.midtrans.is_production'),
            403
        );

        $sellerId = (int) $request->user()->id;

        // Memastikan pengguna adalah seller yang disetujui
        $isSeller = DB::table('seller_applications')
            ->where('user_id', $sellerId)
            ->where('status', 'approved')
            ->exists();

        abort_unless($isSeller, 403);

        // Mengambil saldo seller
        $wallet = $walletService->getWallet($sellerId);

        // Mengambil riwayat transaksi milik seller
        $transactions = DB::table('seller_wallet_transactions')
            ->where('wallet_id', $wallet->id)
            ->where('seller_id', $sellerId)
            ->orderByDesc('id')
            ->paginate(10);

        return view('seller.wallet.index', compact(
            'wallet',
            'transactions'
        ));
    }
}
