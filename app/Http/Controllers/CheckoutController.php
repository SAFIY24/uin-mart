<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\SellerApplication;
use App\Services\MidtransService;
use App\Services\OrderPaymentAllocationService;
use App\Services\ProductPricing;
use App\Services\VoucherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class CheckoutController extends Controller
{
    /**
     * Mengambil sumber keranjang:
     * - buy_now: pembelian langsung
     * - cart: pembelian dari keranjang
     */
    private function getCart(Request $request): array
    {
        if ($request->session()->get('checkout_source') === 'buy_now') {
            return $request->session()->get('buy_now', []);
        }

        return $request->session()->get('cart', []);
    }

    /**
     * Mengambil produk yang memenuhi syarat untuk dijual.
     */
    private function getCheckoutProducts(array $cart)
    {
        if (empty($cart)) {
            return collect();
        }

        return Product::with('discount')
            ->whereIn('id', array_keys($cart))
            ->where('status', 'active')
            ->where('approval_status', 'approved')
            ->where(function ($query) {
                $query->whereNull('seller_id')
                    ->orWhereIn(
                        'seller_id',
                        SellerApplication::query()
                            ->select('user_id')
                            ->where('status', 'approved')
                    );
            })
            ->get();
    }

    /**
     * Memastikan nominal pembayaran berupa Rupiah bulat.
     */
    private function isWholeRupiah(float $amount): bool
    {
        return abs($amount - round($amount)) < 0.00001;
    }

    /**
     * Membuat transaksi QRIS di Midtrans dan menyimpannya.
     */
    private function createQrisTransaction(
        Order $order,
        MidtransService $midtransService
    ): object {
        $qris = $midtransService->createQris($order);

        DB::table('payment_transactions')->insert([
            'order_id' => $order->id,
            'provider' => 'midtrans',
            'provider_order_id' => $qris['order_id'],
            'provider_transaction_id' => $qris['transaction_id'],
            'payment_type' => $qris['payment_type'],
            'status' => $qris['transaction_status'],
            'gross_amount' => (int) $qris['gross_amount'],
            'currency' => $qris['currency'],
            'qr_url' => $qris['qr_url'],
            'response_data' => json_encode($qris['response_data']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('payment_transactions')
            ->where('order_id', $order->id)
            ->where('provider', 'midtrans')
            ->latest('id')
            ->first();
    }

    /**
     * BELI SEKARANG
     */
    public function buyNow(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:999',
        ]);

        $product = Product::where('status', 'active')
            ->where('approval_status', 'approved')
            ->where(function ($query) {
                $query->whereNull('seller_id')
                    ->orWhereIn(
                        'seller_id',
                        SellerApplication::query()
                            ->select('user_id')
                            ->where('status', 'approved')
                    );
            })
            ->findOrFail($data['product_id']);

        if ($data['quantity'] > $product->stock) {
            return back()->withErrors([
                'stock' => 'Stok produk tidak mencukupi.',
            ]);
        }

        $request->session()->put('buy_now', [
            $product->id => $data['quantity'],
        ]);

        $request->session()->put('checkout_source', 'buy_now');

        // Voucher dari transaksi sebelumnya tidak digunakan otomatis.
        $request->session()->forget('checkout_voucher');

        return redirect()->route('checkout.index');
    }

    /**
     * HALAMAN CHECKOUT
     */
    public function index(Request $request)
    {
        if ($request->query('source') === 'cart') {
            $request->session()->put('checkout_source', 'cart');
            $request->session()->forget('buy_now');
        }

        $cart = $this->getCart($request);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $items = $this->getCheckoutProducts($cart);

        if ($items->count() !== count($cart)) {
            return redirect()->route('cart.index')
                ->withErrors([
                    'stock' => 'Beberapa produk tidak tersedia atau tidak dapat dibeli.',
                ]);
        }

        $pricing = app(ProductPricing::class);

        foreach ($items as $product) {
            $quantity = (int) ($cart[$product->id] ?? 0);

            if ($quantity < 1 || $product->stock < $quantity) {
                return redirect()->route('cart.index')
                    ->withErrors([
                        'stock' => 'Stok tidak mencukupi: ' . $product->name,
                    ]);
            }

            $product->cart_quantity = $quantity;
            $product->original_price = $pricing->originalPrice($product);
            $product->final_price = $pricing->finalPrice($product);
            $product->discount_percentage = $pricing->discountPercentage($product);
            $product->price = $product->final_price;
            $product->subtotal = round(
                $product->final_price * $quantity,
                2
            );
        }

        // Subtotal setelah diskon produk.
        $subtotalAfterProductDiscount = $items->sum('subtotal');

        $hasProductDiscount = $items->contains(
            fn($product) => $product->discount_percentage > 0
        );

        $voucherCode = $request->session()->get('checkout_voucher', '');
        $voucherDiscount = 0;
        $voucherError = null;
        $voucherTotal = $subtotalAfterProductDiscount;

        if ($voucherCode !== '') {
            try {
                $voucherResult = app(VoucherService::class)->calculate(
                    $voucherCode,
                    (float) $subtotalAfterProductDiscount,
                    $hasProductDiscount
                );

                $voucherDiscount = $voucherResult['discount'];
                $voucherTotal = $voucherResult['total'];
            } catch (ValidationException $exception) {
                $voucherError = $exception->errors()['promotion_code'][0]
                    ?? 'Voucher tidak dapat digunakan.';

                $request->session()->forget('checkout_voucher');
                $voucherCode = '';
            }
        }

        return view('checkout.index', compact(
            'items',
            'voucherCode',
            'voucherDiscount',
            'voucherError',
            'voucherTotal'
        ));
    }

    /**
     * MENERAPKAN VOUCHER
     */
    public function applyVoucher(
        Request $request,
        VoucherService $voucherService
    ) {
        $data = $request->validate([
            'promotion_code' => 'required|string|max:100',
        ]);

        $cart = $this->getCart($request);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $items = $this->getCheckoutProducts($cart);

        if ($items->count() !== count($cart)) {
            return redirect()->route('cart.index')
                ->withErrors([
                    'promotion_code' => 'Produk dalam keranjang tidak tersedia.',
                ]);
        }

        $pricing = app(ProductPricing::class);
        $subtotal = 0;
        $hasProductDiscount = false;

        foreach ($items as $product) {
            $quantity = (int) ($cart[$product->id] ?? 0);

            if ($quantity < 1 || $product->stock < $quantity) {
                return redirect()->route('checkout.index')
                    ->withErrors([
                        'promotion_code' => 'Stok produk tidak mencukupi.',
                    ]);
            }

            $finalPrice = $pricing->finalPrice($product);

            $subtotal += $finalPrice * $quantity;

            if ($pricing->discountPercentage($product) > 0) {
                $hasProductDiscount = true;
            }
        }

        try {
            $voucherResult = $voucherService->calculate(
                strtoupper(trim($data['promotion_code'])),
                (float) $subtotal,
                $hasProductDiscount
            );

            $request->session()->put(
                'checkout_voucher',
                $voucherResult['voucher']->code
            );

            return redirect()->route('checkout.index')
                ->with('success_voucher', 'Voucher berhasil diterapkan.');
        } catch (ValidationException $exception) {
            return redirect()->route('checkout.index')
                ->withErrors($exception->errors());
        }
    }

    /**
     * MEMBUAT PESANAN
     */
    public function store(
        Request $request,
        VoucherService $voucherService,
        ProductPricing $pricing,
        OrderPaymentAllocationService $allocationService,
        MidtransService $midtransService
    ) {
        $data = $request->validate([
            'customer_name' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'delivery_method' => 'required|in:pickup,seller_delivery',
            'pickup_location' => 'nullable|string|max:255|required_if:delivery_method,pickup',
            'payment_method' => 'required|in:cod,bank_transfer,qris',
        ]);

        $cart = $this->getCart($request);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $order = DB::transaction(function () use (
            $request,
            $cart,
            $data,
            $pricing,
            $voucherService
        ) {
            $totalBeforeVoucher = 0;
            $details = [];
            $hasProductDiscount = false;

            ksort($cart);

            foreach ($cart as $id => $quantity) {
                if (
                    !filter_var($id, FILTER_VALIDATE_INT)
                    || !filter_var($quantity, FILTER_VALIDATE_INT)
                    || (int) $quantity < 1
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Data keranjang tidak valid.',
                    ]);
                }

                $product = Product::with('discount')
                    ->where('status', 'active')
                    ->where('approval_status', 'approved')
                    ->where(function ($query) {
                        $query->whereNull('seller_id')
                            ->orWhereIn(
                                'seller_id',
                                SellerApplication::query()
                                    ->select('user_id')
                                    ->where('status', 'approved')
                            );
                    })
                    ->lockForUpdate()
                    ->find($id);

                if (!$product || $product->stock < (int) $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Produk tidak tersedia atau stok tidak mencukupi.',
                    ]);
                }

                $originalPrice = $pricing->originalPrice($product);
                $finalPrice = $pricing->finalPrice($product);
                $discountPercentage = $pricing->discountPercentage($product);

                $lineSubtotal = round(
                    $finalPrice * (int) $quantity,
                    2
                );

                // Diskon produk merupakan total diskon satu baris produk.
                $productDiscountAmount = round(
                    ($originalPrice - $finalPrice) * (int) $quantity,
                    2
                );

                if ($discountPercentage > 0) {
                    $hasProductDiscount = true;
                }

                $totalBeforeVoucher += $lineSubtotal;

                $details[] = [
                    'product' => $product,
                    'quantity' => (int) $quantity,
                    'original_price' => $originalPrice,
                    'final_price' => $finalPrice,
                    'product_discount_amount' => $productDiscountAmount,
                    'subtotal' => $lineSubtotal,
                ];
            }

            // Sistem pembayaran dan alokasi menggunakan Rupiah bulat.
            if (!$this->isWholeRupiah((float) $totalBeforeVoucher)) {
                throw ValidationException::withMessages([
                    'cart' => 'Total harga mengandung pecahan Rupiah. Silakan periksa harga produk.',
                ]);
            }

            $voucherCode = $request->session()->get('checkout_voucher');
            $voucherResult = null;

            if ($voucherCode) {
                $voucherResult = $voucherService->calculate(
                    $voucherCode,
                    (float) $totalBeforeVoucher,
                    $hasProductDiscount
                );
            }

            $voucherDiscount = $voucherResult
                ? (float) $voucherResult['discount']
                : 0;

            $total = $voucherResult
                ? (float) $voucherResult['total']
                : (float) $totalBeforeVoucher;

            if (
                !$this->isWholeRupiah($voucherDiscount)
                || !$this->isWholeRupiah($total)
            ) {
                throw ValidationException::withMessages([
                    'cart' => 'Nominal pembayaran harus berupa Rupiah bulat.',
                ]);
            }

            $promotion = $voucherResult['voucher'] ?? null;

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'UIN'
                    . now()->format('YmdHis')
                    . strtoupper(Str::random(6)),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'notes' => $data['notes'] ?? null,
                'subtotal' => $totalBeforeVoucher,
                'discount_amount' => $voucherDiscount,
                'total' => $total,
                'promotion_id' => $promotion?->id,
                'promotion_code' => $promotion?->code,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'order_status' => 'pending',
            ]);

            $sellerIds = [];
            $hasAdminProduct = false;

            foreach ($details as $detail) {
                $product = $detail['product'];
                $quantity = $detail['quantity'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'seller_id' => $product->seller_id,
                    'product_name' => $product->name,
                    'price' => $detail['final_price'],
                    'quantity' => $quantity,
                    'subtotal' => $detail['subtotal'],
                    'original_price' => $detail['original_price'],
                    'product_discount_amount' => $detail['product_discount_amount'],
                ]);

                $product->decrement('stock', $quantity);

                if ($product->seller_id !== null) {
                    $sellerIds[] = (int) $product->seller_id;
                } else {
                    $hasAdminProduct = true;
                }
            }

            // Buat fulfillment untuk setiap penjual.
            foreach (array_unique($sellerIds) as $sellerId) {
                DB::table('seller_order_fulfillments')->insert([
                    'order_id' => $order->id,
                    'seller_id' => $sellerId,
                    'delivery_method' => $data['delivery_method'],
                    'delivery_address' => $data['delivery_method'] === 'seller_delivery'
                        ? $data['address']
                        : null,
                    'pickup_location' => $data['delivery_method'] === 'pickup'
                        ? $data['pickup_location']
                        : null,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Buat fulfillment admin jika pesanan memiliki produk admin.
            if ($hasAdminProduct) {
                DB::table('admin_order_fulfillments')->insert([
                    'order_id' => $order->id,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Perbarui jumlah penggunaan voucher.
            if ($promotion) {
                Promotion::whereKey($promotion->id)
                    ->increment('used_count');
            }

            return $order;
        });

        // Membuat alokasi pembayaran untuk admin dan penjual.
        $allocationService->createForOrder($order);

        // Keranjang dikosongkan setelah pesanan berhasil dibuat.
        if ($request->session()->get('checkout_source') === 'buy_now') {
            $request->session()->forget('buy_now');
        } else {
            $request->session()->forget('cart');
        }

        $request->session()->forget([
            'checkout_source',
            'checkout_voucher',
        ]);

        // Jika pembayaran menggunakan QRIS, hubungkan ke Midtrans.
        if ($order->payment_method === 'qris') {
            try {
                $this->createQrisTransaction($order, $midtransService);

                return redirect()->route('checkout.qris', $order);
            } catch (Throwable $exception) {
                report($exception);

                return redirect()
                    ->route('checkout.success', $order)
                    ->with(
                        'payment_error',
                        'Pesanan berhasil dibuat, tetapi QRIS belum berhasil dibuat. Silakan coba buat ulang QRIS atau hubungi admin.'
                    );
            }
        }

        return redirect()->route('checkout.success', $order);
    }

    /**
     * HALAMAN PEMBAYARAN QRIS
     */
    public function showQris(Request $request, Order $order)
    {
        abort_unless(
            $order->user_id === $request->user()->id,
            403
        );

        abort_unless($order->payment_method === 'qris', 404);

        $paymentTransaction = DB::table('payment_transactions')
            ->where('order_id', $order->id)
            ->where('provider', 'midtrans')
            ->latest('id')
            ->first();

        // Belum ada transaksi (mis. pembuatan pertama gagal): coba buat ulang.
        if (!$paymentTransaction && $order->payment_status === 'pending') {
            try {
                $paymentTransaction = $this->createQrisTransaction(
                    $order,
                    app(MidtransService::class)
                );
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        if (!$paymentTransaction) {
            return redirect()
                ->route('checkout.success', $order)
                ->with(
                    'payment_error',
                    'QRIS belum berhasil dibuat. Periksa Server Key Midtrans di file .env lalu coba lagi.'
                );
        }

        return view('checkout.qris', compact(
            'order',
            'paymentTransaction'
        ));
    }

    /**
     * CEK STATUS PEMBAYARAN QRIS (dipanggil otomatis oleh halaman QRIS).
     */
    public function qrisStatus(Request $request, Order $order)
    {
        abort_unless(
            $order->user_id === $request->user()->id,
            403
        );

        abort_unless($order->payment_method === 'qris', 404);

        if ($order->payment_status === 'paid') {
            return response()->json([
                'status' => 'settlement',
                'paid' => true,
                'redirect' => route('checkout.success', $order),
            ]);
        }

        $transaction = DB::table('payment_transactions')
            ->where('order_id', $order->id)
            ->where('provider', 'midtrans')
            ->latest('id')
            ->first();

        if (!$transaction) {
            return response()->json(['status' => 'none', 'paid' => false]);
        }

        try {
            $midtrans = app(MidtransService::class)
                ->getStatus($transaction->provider_order_id);
        } catch (Throwable $exception) {
            report($exception);

            // Gagal menghubungi Midtrans: tampilkan status terakhir.
            return response()->json([
                'status' => $transaction->status,
                'paid' => false,
            ]);
        }

        $status = (string) $midtrans->transaction_status;
        $isPaid = in_array($status, ['settlement', 'capture'], true);

        DB::transaction(function () use ($order, $transaction, $status, $isPaid) {
            DB::table('payment_transactions')
                ->where('id', $transaction->id)
                ->update([
                    'status' => $status,
                    'paid_at' => $isPaid
                        ? ($transaction->paid_at ?? now())
                        : $transaction->paid_at,
                    'updated_at' => now(),
                ]);

            if (!$isPaid) {
                return;
            }

            $currentOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($currentOrder->payment_status !== 'pending') {
                return;
            }

            // Pembayaran QRIS masuk lewat Midtrans, jadi seluruh
            // tagihan (admin dan penjual) otomatis lunas.
            DB::table('order_payment_allocations')
                ->where('order_id', $currentOrder->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'paid',
                    'confirmed_at' => now(),
                    'updated_at' => now(),
                ]);

            $currentOrder->payment_status = 'paid';
            $currentOrder->save();
        });

        return response()->json([
            'status' => $status,
            'paid' => $isPaid,
            'redirect' => $isPaid
                ? route('checkout.success', $order)
                : null,
        ]);
    }

    /**
     * HALAMAN PESANAN BERHASIL
     */
    public function success(Request $request, Order $order)
    {
        abort_unless(
            $order->user_id === $request->user()->id,
            403
        );

        return view('checkout.success', compact('order'));
    }
}
