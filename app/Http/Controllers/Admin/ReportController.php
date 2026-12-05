<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SellerApplication;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    private function reportData(Request $request, bool $export = false)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Filter pesanan berdasarkan tanggal
        $orders = Order::query()
            ->when($startDate, function ($query) use ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            });

        $totalOrders = (clone $orders)->count();

        // Pendapatan dari pesanan yang sudah dibayar
        $totalRevenue = (clone $orders)
            ->where('payment_status', 'paid')
            ->sum('total');

        // Produk terjual dari pesanan yang sudah dibayar
        $productsSold = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.payment_status', 'paid')
            ->when($startDate, function ($query) use ($startDate) {
                $query->whereDate('orders.created_at', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                $query->whereDate('orders.created_at', '<=', $endDate);
            })
            ->sum('order_items.quantity');

        $totalSellers = SellerApplication::query()
            ->where('status', 'approved')
            ->count();

        $totalProducts = Product::count();

        // Jumlah pesanan per bulan dalam 12 bulan terakhir
        // Jumlah pesanan per bulan dalam 12 bulan terakhir
        $monthlyOrders = Order::query()
            ->selectRaw("CAST(strftime('%Y', created_at) AS INTEGER) as tahun")
            ->selectRaw("CAST(strftime('%m', created_at) AS INTEGER) as bulan")
            ->selectRaw("COUNT(*) as jumlah")
            ->where('created_at', '>=', now()->startOfMonth()->subMonths(11))
            ->groupByRaw("strftime('%Y', created_at), strftime('%m', created_at)")
            ->orderByRaw("strftime('%Y', created_at), strftime('%m', created_at)")
            ->get();

        // ==========================================
        // LAPORAN KEUANGAN ADMIN DAN SELLER
        // ==========================================

        $tab = $request->query('tab', 'all');

        if (!in_array($tab, ['all', 'sales', 'admin', 'seller'], true)) {
            $tab = 'all';
        }

        // Pembayaran berdasarkan tanggal konfirmasi.
        $paidAllocations = DB::table('order_payment_allocations')
            ->where('status', 'paid')
            ->when($startDate, function ($query) use ($startDate) {
                $query->whereDate('confirmed_at', '>=', $startDate);
            })
            ->when($endDate, function ($query) use ($endDate) {
                $query->whereDate('confirmed_at', '<=', $endDate);
            });

        $adminPayments = (clone $paidAllocations)
            ->where('recipient_type', 'admin')
            ->where('recipient_id', 0);

        $sellerPayments = (clone $paidAllocations)
            ->where('recipient_type', 'seller');

        // Ringkasan pembayaran Admin.
        $adminFinance = [
            'total' => (clone $adminPayments)->sum('amount_due'),

            'cod' => (clone $adminPayments)
                ->where('payment_method', 'cod')
                ->sum('amount_due'),

            'qris' => (clone $adminPayments)
                ->where('payment_method', 'qris')
                ->sum('amount_due'),

            'va' => (clone $adminPayments)
                ->where('payment_method', 'virtual_account')
                ->sum('amount_due'),

            'bank' => (clone $adminPayments)
                ->where('payment_method', 'bank_transfer')
                ->sum('amount_due'),

            'count' => (clone $adminPayments)->count(),
        ];

        // Ringkasan pembayaran Seller.
        $sellerFinance = [
            'total' => (clone $sellerPayments)->sum('amount_due'),

            'cod' => (clone $sellerPayments)
                ->where('payment_method', 'cod')
                ->sum('amount_due'),

            'qris' => (clone $sellerPayments)
                ->where('payment_method', 'qris')
                ->sum('amount_due'),

            'va' => (clone $sellerPayments)
                ->where('payment_method', 'virtual_account')
                ->sum('amount_due'),

            'bank' => (clone $sellerPayments)
                ->where('payment_method', 'bank_transfer')
                ->sum('amount_due'),
        ];

        // Total pembayaran marketplace tanpa menghitung ganda.
        $salesFinance = [
            'total' => $adminFinance['total'] + $sellerFinance['total'],

            'admin' => $adminFinance['total'],

            'seller' => $sellerFinance['total'],

            'cod' => $adminFinance['cod'] + $sellerFinance['cod'],

            'online' =>
                $adminFinance['qris'] +
                $adminFinance['va'] +
                $sellerFinance['qris'] +
                $sellerFinance['va'],

            'bank' => $adminFinance['bank'] + $sellerFinance['bank'],
        ];

        // Saldo wallet aktual, tidak mengikuti filter tanggal.
        $walletBase = DB::table('seller_wallets');

        $walletStats = [
            'available' => (clone $walletBase)
                ->sum('available_balance'),

            'held' => (clone $walletBase)
                ->sum('held_balance'),

            'withdrawal' => (clone $walletBase)
                ->sum('withdrawal_balance'),

            'income' => (clone $walletBase)
                ->sum('total_income'),

            'withdrawn' => (clone $walletBase)
                ->sum('total_withdrawn'),

            'count' => (clone $walletBase)->count(),
        ];

        // Daftar wallet Seller.
         $walletQuery = DB::table('seller_wallets as w')
            ->leftJoin('users as u', 'u.id', '=', 'w.seller_id')
            ->select([
                'w.*',
                'u.username as seller_name',
            ])
            ->orderByDesc('w.available_balance')
            ->orderBy('w.id');

        $wallets = $export
            ? $walletQuery->get()
            : $walletQuery
                ->paginate(10, ['*'], 'wallet_page')
                ->withQueryString();

        $isSandbox = config('services.midtrans.is_production') === false;

        return compact(
            'totalOrders',
            'totalRevenue',
            'productsSold',
            'totalSellers',
            'totalProducts',
            'monthlyOrders',
            'startDate',
            'endDate',
            'tab',
            'adminFinance',
            'sellerFinance',
            'salesFinance',
            'walletStats',
            'wallets',
            'isSandbox'
        );
    }

    

    // Menampilkan halaman laporan.
    public function index(Request $request)
    {
        return view(
            'admin.reports.index',
            $this->reportData($request)
        );
    }

    // Menyiapkan data untuk CSV dan PDF.
    private function exportData(Request $request)
    {
        $data = $this->reportData($request, true);

        $tab = $data['tab'];

        $titles = [
            'all' => 'Ringkasan UIN Mart',
            'sales' => 'Laporan Penjualan',
            'admin' => 'Laporan Keuangan Admin',
            'seller' => 'Laporan Keuangan Seller',
        ];

        $rows = match ($tab) {

            'sales' => [
                ['Total Pembayaran Terkonfirmasi', $data['salesFinance']['total'], 'Rp'],
                ['Pembayaran Admin', $data['salesFinance']['admin'], 'Rp'],
                ['Pembayaran Seller', $data['salesFinance']['seller'], 'Rp'],
                ['Pembayaran COD', $data['salesFinance']['cod'], 'Rp'],
                ['Pembayaran Online', $data['salesFinance']['online'], 'Rp'],
            ],

            'admin' => [
                ['Total Pembayaran Admin', $data['adminFinance']['total'], 'Rp'],
                ['Pendapatan COD', $data['adminFinance']['cod'], 'Rp'],
                ['Pendapatan QRIS', $data['adminFinance']['qris'], 'Rp'],
                ['Virtual Account', $data['adminFinance']['va'], 'Rp'],
                ['Jumlah Alokasi Lunas', $data['adminFinance']['count'], 'transaksi'],
            ],

            'seller' => [
                ['Saldo Tersedia Saat Ini', $data['walletStats']['available'], 'Rp'],
                ['Saldo Ditahan Saat Ini', $data['walletStats']['held'], 'Rp'],
                ['Penarikan Diproses', $data['walletStats']['withdrawal'], 'Rp'],
                ['Total Pendapatan Wallet', $data['walletStats']['income'], 'Rp'],
                ['Total Dana Dicairkan', $data['walletStats']['withdrawn'], 'Rp'],
                ['Jumlah Wallet', $data['walletStats']['count'], 'akun'],
                ['Pembayaran Seller Dalam Periode', $data['sellerFinance']['total'], 'Rp'],
                ['COD Langsung Dalam Periode', $data['sellerFinance']['cod'], 'Rp'],
                ['QRIS Dalam Periode', $data['sellerFinance']['qris'], 'Rp'],
                ['Virtual Account Dalam Periode', $data['sellerFinance']['va'], 'Rp'],
            ],

            default => [
                ['Total Pesanan', $data['totalOrders'], 'pesanan'],
                ['Nilai Pesanan Lunas', $data['totalRevenue'], 'Rp'],
                ['Produk Terjual', $data['productsSold'], 'unit'],
                ['Penjual Disetujui Saat Ini', $data['totalSellers'], 'penjual'],
                ['Total Produk Saat Ini', $data['totalProducts'], 'produk'],
            ],
        };

        // Metode lama hanya ditampilkan jika memiliki nominal.
        $legacyBank = match ($tab) {
            'sales' => $data['salesFinance']['bank'],
            'admin' => $data['adminFinance']['bank'],
            'seller' => $data['sellerFinance']['bank'],
            default => 0,
        };

        if ($legacyBank != 0) {
            $rows[] = [
                'Transfer Bank (Metode Lama)',
                $legacyBank,
                'Rp',
            ];
        }

        $data['reportTitle'] = $titles[$tab];

        $data['rows'] = $rows;

        $data['period'] =
            ($data['startDate'] ?: 'Awal') .
            ' s/d ' .
            ($data['endDate'] ?: 'Sekarang');

        $data['printedAt'] = now('Asia/Jakarta')
            ->format('d/m/Y H:i') . ' WIB';

        $data['filename'] =
            'Laporan-UIN-Mart-' .
            $tab . '-' .
            now('Asia/Jakarta')->format('Y-m-d-His');

        return $data;
    }

    // Mencegah formula berbahaya pada file CSV.
    private function safeCsvText($value)
    {
        $value = (string) $value;

        if (preg_match('/^\s*[=+\-@]|^[\t\r\n]/u', $value)) {
            return "'" . $value;
        }

        return $value;
    }

    // Mengunduh laporan CSV.
    public function exportCsv(Request $request)
    {
        $data = $this->exportData($request);

        return response()->streamDownload(function () use ($data) {

            $file = fopen('php://output', 'w');

            // UTF-8 BOM untuk kompatibilitas Excel.
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, ['UIN MART'], ';', '"', '');
            fputcsv($file, [$data['reportTitle']], ';', '"', '');
            fputcsv($file, ['Periode', $data['period']], ';', '"', '');
            fputcsv($file, ['Dicetak', $data['printedAt']], ';', '"', '');

            if ($data['isSandbox']) {
                fputcsv($file, ['MODE SANDBOX - SIMULASI'], ';', '"', '');
            }

            fputcsv($file, [], ';', '"', '');

            fputcsv(
                $file,
                ['Keterangan', 'Jumlah', 'Satuan'],
                ';',
                '"',
                ''
            );

            foreach ($data['rows'] as $row) {
                fputcsv($file, $row, ';', '"', '');
            }

            if ($data['tab'] === 'all') {

                fputcsv($file, [], ';', '"', '');

                fputcsv(
                    $file,
                    ['Pesanan Bulanan - 12 Bulan Terakhir'],
                    ';', '"', ''
                );

                fputcsv(
                    $file,
                    ['Tahun', 'Bulan', 'Jumlah Pesanan'],
                    ';', '"', ''
                );

                $monthlyMap = $data['monthlyOrders']->keyBy(
                    fn ($item) => $item->tahun . '-' .
                        str_pad($item->bulan, 2, '0', STR_PAD_LEFT)
                );

                foreach (range(11, 0) as $offset) {

                    $date = now()->startOfMonth()->subMonths($offset);

                    $item = $monthlyMap->get($date->format('Y-m'));

                    fputcsv($file, [
                        $date->format('Y'),
                        $date->format('m'),
                        $item?->jumlah ?? 0,
                    ], ';', '"', '');
                }

                fputcsv($file, [
                    'Catatan: Pesanan bulanan tidak mengikuti filter tanggal.'
                ], ';', '"', '');
            }

            if ($data['tab'] === 'seller') {

                fputcsv($file, [], ';', '"', '');

                fputcsv($file, [
                    'ID Seller',
                    'Nama Seller',
                    'Saldo Tersedia',
                    'Saldo Ditahan',
                    'Penarikan Diproses',
                    'Total Pendapatan',
                    'Total Dicairkan',
                ], ';', '"', '');

                foreach ($data['wallets'] as $wallet) {

                    fputcsv($file, [
                        $wallet->seller_id,
                        $this->safeCsvText(
                            $wallet->seller_name ?: 'Seller #' . $wallet->seller_id
                        ),
                        $wallet->available_balance,
                        $wallet->held_balance,
                        $wallet->withdrawal_balance,
                        $wallet->total_income,
                        $wallet->total_withdrawn,
                    ], ';', '"', '');
                }

                fputcsv($file, [
                    'Catatan: Saldo wallet adalah saldo saat ini, bukan saldo historis.'
                ], ';', '"', '');

                fputcsv($file, [
                    'Pembayaran COD langsung tidak termasuk saldo wallet.'
                ], ';', '"', '');
            }

            fputcsv($file, [], ';', '"', '');

            fputcsv($file, [
                'Nominal pembayaran bruto, bukan saldo rekening bank.'
            ], ';', '"', '');

            fclose($file);

        }, $data['filename'] . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    // Mengunduh laporan PDF.
    public function exportPdf(Request $request)
    {
        $data = $this->exportData($request);

        $pdf = Pdf::loadView(
            'admin.reports.pdf',
            $data
        )->setPaper(
            'a4',
            $data['tab'] === 'seller'
                ? 'landscape'
                : 'portrait'
        )->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isRemoteEnabled' => false,
            'isPhpEnabled' => false,
        ]);

        return $pdf
            ->download($data['filename'] . '.pdf')
            ->header('Cache-Control', 'private, no-store');
    }
}

