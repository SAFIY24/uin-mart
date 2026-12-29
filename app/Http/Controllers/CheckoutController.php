<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\SellerApplication;
use App\Services\MidtransService;
use App\Services\OrderPaymentAllocationService;
use App\Services\ProductPricing;
use App\Services\CartService;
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

       return CartService::get($request);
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

// Menyimpan waktu kedaluwarsa QRIS
'expires_at' => !empty(
    $qris['response_data']['expiry_time']
)
    ? \Illuminate\Support\Carbon::parse(
        $qris['response_data']['expiry_time'],
        'Asia/Jakarta'
    )->setTimezone(config('app.timezone'))
    : null,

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
 
/**
 * Membuat dan menyimpan transaksi Virtual Account.
 */
private function createVaTransaction(
    Order $order,
    MidtransService $midtransService
): object {

    // Memeriksa transaksi yang sudah tersedia
    $existing = DB::table('payment_transactions')
        ->where('order_id', $order->id)
        ->where('provider', 'midtrans')
        ->latest('id')
        ->first();

    if ($existing) {
        return $existing;
    }

    // Membuat transaksi Virtual Account
    $va = $midtransService->createVirtualAccount(
        $order,
        $order->payment_bank
    );

    DB::table('payment_transactions')->insert([
        'order_id' => $order->id,
        'provider' => 'midtrans',
        'provider_order_id' => $va['order_id'],
        'provider_transaction_id' => $va['transaction_id'],
        'payment_type' => $va['payment_type'],
        'status' => $va['transaction_status'],
        'gross_amount' => $va['gross_amount'],
        'currency' => $va['currency'],
        'qr_url' => null,

        'expires_at' => !empty($va['expiry_time'])
            ? \Illuminate\Support\Carbon::parse(
                $va['expiry_time'],
                'Asia/Jakarta'
            )->setTimezone(config('app.timezone'))
            : null,

        'response_data' => json_encode(
            $va['response_data'],
            JSON_THROW_ON_ERROR
        ),

        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return DB::table('payment_transactions')
        ->where('order_id', $order->id)
        ->where('provider', 'midtrans')
        ->latest('id')
        ->first();
}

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

    // Seller tidak dapat membeli produknya sendiri
    if (
        $product->seller_id !== null
        && (int) $product->seller_id === (int) $request->user()->id
    ) {
        return back()->withErrors([
            'product' => 'Anda tidak dapat membeli produk sendiri.',
        ]);
    }

    // Memeriksa ketersediaan stok produk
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
    OrderPaymentAllocationService $allocationService
) {
        $data = $request->validate([
            'customer_name' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'delivery_method' => 'required|in:pickup,seller_delivery',
            'pickup_location' => 'nullable|string|max:255|required_if:delivery_method,pickup',
           'payment_method' => 'required|in:cod,qris,virtual_account',

'payment_bank' => [
    'nullable',
    'required_if:payment_method,virtual_account',
    'in:bca,bni,bri,mandiri,permata,cimb',
],
        ]);

// Virtual Account hanya tersedia dalam mode Sandbox
    if (
        $data['payment_method'] === 'virtual_account'
        && (
            !\App\Services\MidtransService::allowsSandboxVA()
            || config('services.midtrans.is_production') !== false
        )
    ) {
        throw ValidationException::withMessages([
            'payment_method' =>
                'Virtual Account hanya tersedia dalam mode Sandbox.',
        ]);
    }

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

                // Mencegah pembelian produk milik sendiri
if (
    $product->seller_id !== null
    && (int) $product->seller_id === (int) $request->user()->id
) {
    throw ValidationException::withMessages([
        'cart' => 'Anda tidak dapat membeli produk sendiri.',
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
                'payment_bank' => $data['payment_method'] === 'virtual_account'
    ? $data['payment_bank']
    : null,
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

// Kurangi keranjang setelah pesanan berhasil dibuat.
if ($request->session()->get('checkout_source') === 'buy_now') {
    $request->session()->forget('buy_now');
} else {
    CartService::consumeOrder(
        $request,
        (int) $order->id
    );

    $request->session()->forget('cart');
}

        $request->session()->forget([
            'checkout_source',
            'checkout_voucher',
        ]);

// Pembayaran Virtual Account melalui Midtrans
if ($order->payment_method === 'virtual_account') {

    try {

        $this->createVaTransaction(
            $order,
            app(MidtransService::class)
        );

        return redirect()->route(
            'checkout.va',
            $order
        );

    } catch (Throwable $exception) {

        report($exception);

        return redirect()
            ->route('checkout.success', $order)
            ->with(
                'payment_error',
                'Pesanan berhasil dibuat, tetapi Virtual Account belum berhasil dibuat. Hubungi Admin.'
            );
    }
}

        // Jika pembayaran menggunakan QRIS, hubungkan ke Midtrans.
        if ($order->payment_method === 'qris') {
            try {
               $this->createQrisTransaction(
    $order,
    app(MidtransService::class)
);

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
    /**
 * HALAMAN PEMBAYARAN VIRTUAL ACCOUNT
 */
public function showVa(Request $request, Order $order)
{
    // Memastikan pesanan milik pengguna
    abort_unless(
        (int) $order->user_id === (int) $request->user()->id,
        403
    );

    // Memastikan metode pembayaran sesuai
    abort_unless(
        $order->payment_method === 'virtual_account',
        404
    );

    // Hanya tersedia dalam mode Sandbox
    abort_unless(
        \App\Services\MidtransService::allowsSandboxVA()
        && config('services.midtrans.is_production') === false,
        403
    );

    // Mengambil transaksi pembayaran
    $paymentTransaction = DB::table('payment_transactions')
        ->where('order_id', $order->id)
        ->where('provider', 'midtrans')
        ->whereIn('payment_type', [
            'bank_transfer',
            'echannel',
        ])
        ->latest('id')
        ->first();

    if (!$paymentTransaction) {
        return redirect()
            ->route('checkout.success', $order)
            ->with(
                'payment_error',
                'Virtual Account belum tersedia. Hubungi Admin.'
            );
    }

    // Mengambil informasi pembayaran dari Midtrans
    $paymentData = json_decode(
        $paymentTransaction->response_data,
        true
    ) ?? [];

    return view('checkout.va', compact(
        'order',
        'paymentTransaction',
        'paymentData'
    ));
}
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
/**
 * Memeriksa status pembayaran Virtual Account.
 */
public function vaStatus(Request $request, Order $order)
{
    // Memastikan pesanan milik pengguna
    abort_unless(
        (int) $order->user_id === (int) $request->user()->id,
        403
    );

    abort_unless(
        $order->payment_method === 'virtual_account',
        404
    );

    // Hanya tersedia dalam mode Sandbox
    abort_unless(
        \App\Services\MidtransService::allowsSandboxVA()
        && config('services.midtrans.is_production') === false,
        403
    );

    // Mengambil transaksi pembayaran
    $payment = DB::table('payment_transactions')
        ->where('order_id', $order->id)
        ->where('provider', 'midtrans')
        ->whereIn('payment_type', [
            'bank_transfer',
            'echannel',
        ])
        ->latest('id')
        ->first();

    if (!$payment) {
        return response()->json([
            'status' => 'none',
            'paid' => false,
        ]);
    }

    // Memeriksa status langsung ke Midtrans
    try {
        $remote = app(MidtransService::class)
            ->getStatus($payment->provider_order_id);

    } catch (Throwable $exception) {

        report($exception);

        return response()->json([
            'status' => 'connection_error',
            'paid' => false,
        ], 503);
    }

    $verifier = app(
        \App\Services\MidtransPaymentVerifier::class
    );

    // Memastikan identitas dan nominal transaksi
    if (!$verifier->matches($order, $payment, $remote)) {

        return response()->json([
            'status' => 'verification_failed',
            'paid' => false,
        ], 422);
    }

    $status = (string) $remote->transaction_status;

    $isPaid = $verifier->isSettled(
        $order,
        $payment,
        $remote
    );

    // Memperbarui status pembayaran
    DB::transaction(function () use (
        $order,
        $payment,
        $status,
        $isPaid
    ) {

        $currentOrder = Order::query()
            ->whereKey($order->id)
            ->lockForUpdate()
            ->firstOrFail();

        $currentPayment = DB::table('payment_transactions')
            ->where('id', $payment->id)
            ->lockForUpdate()
            ->first();

        if (
            !$currentPayment
            || $currentPayment->provider_transaction_id
                !== $payment->provider_transaction_id
            || $currentOrder->payment_method !== 'virtual_account'
            || (float) $currentOrder->total
                !== (float) $payment->gross_amount
        ) {
            return;
        }

        // Jangan memproses pesanan yang dibatalkan
        if (in_array($currentOrder->order_status, [
            'cancelled',
            'canceled',
        ], true)) {
            return;
        }

        // Mencegah perubahan status pembayaran yang sudah lunas
        if ($currentOrder->payment_status !== 'pending') {
            return;
        }

        if ($isPaid) {

            // Memeriksa seluruh alokasi pembayaran
            $allocations = DB::table('order_payment_allocations')
                ->where('order_id', $currentOrder->id)
                ->lockForUpdate()
                ->get();

            if (
                $allocations->isEmpty()
                || (int) $allocations->sum('amount_due')
                    !== (int) $currentOrder->total
                || $allocations->contains(
                    fn ($a) => $a->amount_due < 0
                        || $a->payment_method !== 'virtual_account'
                        || $a->status !== 'pending'
                )
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'Alokasi pembayaran tidak valid.',
                ]);
            }

            // Menandai transaksi berhasil
            DB::table('payment_transactions')
                ->where('id', $currentPayment->id)
                ->update([
                    'status' => 'settlement',
                    'paid_at' => $currentPayment->paid_at ?? now(),
                    'updated_at' => now(),
                ]);

            // Seluruh tagihan otomatis lunas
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

        } else {

            DB::table('payment_transactions')
                ->where('id', $currentPayment->id)
                ->update([
                    'status' => $status,
                    'updated_at' => now(),
                ]);

            // Menangani pembayaran gagal atau kedaluwarsa
            if (in_array($status, [
                'expire',
                'cancel',
                'deny',
                'failure',
            ], true)) {

                $currentOrder->payment_status = 'failed';
                $currentOrder->save();
            }
        }

    }, 3);

    // Memeriksa status terbaru
    $latestOrder = Order::query()
        ->whereKey($order->id)
        ->firstOrFail();

    $paymentConfirmed = $isPaid
        && $latestOrder->payment_status === 'paid'
        && !in_array($latestOrder->order_status, [
            'cancelled',
            'canceled',
        ], true);

    // Mencatat pendapatan seller
    if ($paymentConfirmed && \App\Services\MidtransService::allowsFinanceDemo()) {

        try {

            $walletService = app(
                \App\Services\SellerWalletService::class
            );

            $walletService->holdOrderIncome(
                (int) $latestOrder->id
            );

            if ($latestOrder->order_status === 'completed') {

                $walletService->releaseOrderIncome(
                    (int) $latestOrder->id
                );
            }

        } catch (Throwable $exception) {

            report($exception);

            return response()->json([
                'status' => 'wallet_sync_pending',
                'paid' => true,
                'redirect' => null,
            ], 503);
        }
    }

    return response()->json([
        'status' => $status,
        'paid' => $paymentConfirmed,
        'redirect' => $paymentConfirmed
            ? route('checkout.success', $latestOrder)
            : null,
    ]);
}

    public function qrisStatus(Request $request, Order $order)
    {
        abort_unless(
            $order->user_id === $request->user()->id,
            403
        );

        abort_unless($order->payment_method === 'qris', 404);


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

 // Memastikan data transaksi sesuai dengan pesanan
if (
    (string) ($midtrans->order_id ?? '')
        !== (string) $transaction->provider_order_id
    || (string) ($midtrans->order_id ?? '')
        !== (string) $order->order_number
    || (string) ($midtrans->transaction_id ?? '')
        !== (string) $transaction->provider_transaction_id
    || !is_numeric($midtrans->gross_amount ?? null)
    || (float) $midtrans->gross_amount
        !== (float) $transaction->gross_amount
    || (float) $midtrans->gross_amount
        !== (float) $order->total
    || ($midtrans->currency ?? '') !== 'IDR'
    || ($midtrans->payment_type ?? '') !== 'qris'
) {
    return response()->json([
        'status' => 'verification_failed',
        'paid' => false,
    ], 422);
}

// Memastikan pembayaran QRIS benar-benar berhasil
$status = (string) $midtrans->transaction_status;

$isPaid = $status === 'settlement'
    && (string) ($midtrans->status_code ?? '') === '200'
    && ($midtrans->fraud_status ?? '') === 'accept';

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

 // Menangani transaksi yang gagal atau kedaluwarsa
if (!$isPaid) {

    if (in_array($status, [
        'expire',
        'cancel',
        'deny',
        'failure'
    ], true)) {

        Order::query()
            ->whereKey($order->id)
            ->where('payment_status', 'pending')
            ->update([
                'payment_status' => 'failed',
                'updated_at' => now(),
            ]);
    }

    return;
}

            $currentOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

 if ($currentOrder->order_status === 'cancelled') {

    throw ValidationException::withMessages([
        'payment' =>
            'Pembayaran diterima pada pesanan yang dibatalkan. Hubungi Admin.',
    ]);
}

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

        // Memeriksa status pembayaran terbaru dari database
        $latestOrder = Order::query()
            ->whereKey($order->id)
            ->firstOrFail();

        $paymentConfirmed = $isPaid
            && $latestOrder->payment_status === 'paid'
            && !in_array(
                $latestOrder->order_status,
                ['cancelled', 'canceled'],
                true
            );

        // Mencatat pendapatan seller setelah transaksi berhasil
        // Fitur dompet hanya berjalan dalam mode Sandbox
        if (
            $paymentConfirmed
            && \App\Services\MidtransService::allowsFinanceDemo()
            && !config('services.midtrans.is_production')
        ) {
            try {
                app(\App\Services\SellerWalletService::class)
                    ->holdOrderIncome((int) $latestOrder->id);

            } catch (\Throwable $exception) {

                // Kesalahan dompet tidak membatalkan pembayaran
                report($exception);

                \Illuminate\Support\Facades\Log::warning(
                    'Pencatatan saldo seller belum berhasil.',
                    [
                        'order_id' => $latestOrder->id,
                    ]
                );
            }
        }

        return response()->json([
            'status' => $status,
            'paid' => $paymentConfirmed,
            'redirect' => $paymentConfirmed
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
