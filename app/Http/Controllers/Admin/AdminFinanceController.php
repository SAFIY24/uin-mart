<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminFinanceController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'method' => 'nullable|in:all,cod,qris,virtual_account,bank_transfer',
            'status' => 'nullable|in:all,paid,pending',
            'q' => 'nullable|string|max:200',
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        $method = $filters['method'] ?? 'all';
        $status = $filters['status'] ?? 'all';

        // Hanya alokasi pembayaran milik Admin.
        $base = DB::table('order_payment_allocations as a')
            ->join('orders as o', 'o.id', '=', 'a.order_id')
            ->where('a.recipient_type', 'admin')
            ->where('a.recipient_id', 0);

        // Pembayaran yang telah dikonfirmasi.
        $paid = (clone $base)->where('a.status', 'paid');

        // Tagihan pending yang belum dibatalkan.
        $pending = (clone $base)
            ->where('a.status', 'pending')
            ->where('o.order_status', '!=', 'cancelled')
            ->whereNotIn('o.payment_status', [
                'expired',
                'failed',
                'cancelled',
                'denied',
            ]);

        $stats = [
            'total' => (clone $paid)->sum('a.amount_due'),

            'cod' => (clone $paid)
                ->where('a.payment_method', 'cod')
                ->sum('a.amount_due'),

            'qris' => (clone $paid)
                ->where('a.payment_method', 'qris')
                ->sum('a.amount_due'),

            'virtual_account' => (clone $paid)
                ->where('a.payment_method', 'virtual_account')
                ->sum('a.amount_due'),

            'bank_transfer' => (clone $paid)
                ->where('a.payment_method', 'bank_transfer')
                ->sum('a.amount_due'),

            'pending' => (clone $pending)
                ->sum('a.amount_due'),

            'paid_count' => (clone $paid)->count(),

            'pending_count' => (clone $pending)->count(),
        ];

        // Pendapatan online yang tercatat melalui Midtrans.
        $stats['online'] =
            $stats['qris'] + $stats['virtual_account'];

        // Pembayaran lunas dan pengiriman Admin selesai.
        $stats['completed'] = (clone $paid)
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('admin_order_fulfillments as f')
                    ->whereColumn('f.order_id', 'a.order_id')
                    ->where('f.status', 'completed');
            })
            ->sum('a.amount_due');

        $stats['not_completed'] =
            $stats['total'] - $stats['completed'];

        // Riwayat transaksi Admin.
        $transactions = (clone $base)
            ->select([
                'a.id',
                'a.order_id',
                'a.amount_due',
                'a.payment_method',
                'a.status',
                'a.confirmed_at',
                'a.created_at',
                'o.order_number',
                'o.customer_name',
                'o.order_status',
                'o.payment_status as order_payment_status',
            ])

            ->when($method !== 'all', function ($query) use ($method) {
                $query->where('a.payment_method', $method);
            })

            ->when($status !== 'all', function ($query) use ($status) {
                $query->where('a.status', $status);
            })

            ->when(!empty($filters['q']), function ($query) use ($filters) {
                $keyword = $filters['q'];

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery
                        ->where('o.order_number', 'like', '%' . $keyword . '%')
                        ->orWhere('o.customer_name', 'like', '%' . $keyword . '%');
                });
            })

            ->when(!empty($filters['start_date']), function ($query) use ($filters) {
                $query->whereDate(
                    'a.created_at',
                    '>=',
                    $filters['start_date']
                );
            })

            ->when(!empty($filters['end_date']), function ($query) use ($filters) {
                $query->whereDate(
                    'a.created_at',
                    '<=',
                    $filters['end_date']
                );
            })

            ->orderByDesc('a.id')
            ->paginate(10)
            ->withQueryString();

        $isSandbox = config('services.midtrans.is_production') === false;

        return view('admin.finance.index', compact(
            'stats',
            'transactions',
            'method',
            'status',
            'isSandbox'
        ));
    }
}
