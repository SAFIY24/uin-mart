<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SellerApplication;
use App\Services\ProductPricing;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CHECK PRODUCT AVAILABILITY
    |--------------------------------------------------------------------------
    */

    public static function isAvailable(Product $product): bool
    {
        // Produk harus aktif dan disetujui Admin.
        if (
            $product->status !== 'active' ||
            $product->approval_status !== 'approved'
        ) {
            return false;
        }

        // Produk Admin tidak memiliki seller_id.
        if ($product->seller_id === null) {
            return true;
        }

        // Produk Seller hanya tersedia jika akun penjual disetujui.
        return SellerApplication::query()
            ->where('user_id', $product->seller_id)
            ->where('status', 'approved')
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | GET CART ITEMS
    |--------------------------------------------------------------------------
    */

    public static function items(Request $request)
    {
   $cart = CartService::get($request);
$originalCart = $cart;

// Hapus produk milik sendiri dari keranjang.
if ($request->user() && !empty($cart)) {

    $ownProductIds = Product::query()
        ->whereIn('id', array_keys($cart))
        ->where('seller_id', $request->user()->id)
        ->pluck('id');

    foreach ($ownProductIds as $productId) {
        unset($cart[$productId]);
    }

    if ($ownProductIds->isNotEmpty()) {
        CartService::saveChanges($request, $originalCart, $cart);
    }
}

if (empty($cart)) {
    return collect();
}

        $pricing = app(ProductPricing::class);

        // Ambil hanya produk yang boleh dijual.
        /** @var \Illuminate\Database\Eloquent\Collection<int, Product> $products */
        $products = Product::with('discount')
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

        return $products->map(function ($product) use ($cart, $pricing) {

            $quantity = (int) ($cart[$product->id] ?? 0);

            $originalPrice = $pricing->originalPrice($product);
            $finalPrice = $pricing->finalPrice($product);
            $discountPercentage = $pricing->discountPercentage($product);

            // Informasi tambahan untuk tampilan keranjang.
            $product->cart_quantity = $quantity;
            $product->original_price = $originalPrice;
            $product->final_price = $finalPrice;
            $product->discount_percentage = $discountPercentage;

            // Harga yang digunakan dalam keranjang.
            $product->price = $finalPrice;
            $product->subtotal = round($finalPrice * $quantity, 2);

            return $product;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CART PAGE
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $request->session()->forget('buy_now');

        $items = self::items($request);

        return view('cart.index', compact('items'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADD TO CART
    |--------------------------------------------------------------------------
    */


public function add(Request $request)
{
    $data = $request->validate([
        'product_id' => 'required|integer|exists:products,id',
        'quantity' => 'required|integer|min:1|max:999',
    ]);

    $product = Product::findOrFail($data['product_id']);

    // Mencegah pembelian produk milik sendiri.
    if (
        $request->user() &&
        $product->seller_id !== null &&
        (int) $product->seller_id === (int) $request->user()->id
    ) {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat membeli produk milik sendiri.',
            ], 422);
        }

        return back()->withErrors([
            'product_id' => 'Anda tidak dapat membeli produk milik sendiri.',
        ]);
    }

    // Memeriksa ketersediaan produk.
    abort_unless(self::isAvailable($product), 404);

    // Menyimpan keranjang ke database berdasarkan akun pengguna.
    $cart = CartService::add(
        $request,
        (int) $product->id,
        (int) $data['quantity'],
        (int) $product->stock
    );

    // Respons JSON untuk AJAX.
    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang.',
            'cart_count' => array_sum($cart),
        ]);
    }

    // Respons untuk permintaan biasa.
    return back()->with(
        'success',
        'Produk berhasil ditambahkan ke keranjang.'
    );
}


    /*
    |--------------------------------------------------------------------------
    | UPDATE CART
    |--------------------------------------------------------------------------
    */

public function update(Request $request)
{
    $data = $request->validate([
        'quantities' => 'required|array',
        'quantities.*' => 'required|integer|min:0|max:999',
    ]);

    $cart = CartService::get($request);
    $originalCart = $cart;

    foreach ($data['quantities'] as $id => $quantity) {

        if (!array_key_exists($id, $cart)) {
            continue;
        }

        if ((int) $quantity === 0) {
            unset($cart[$id]);
            continue;
        }

        $product = Product::find($id);

        // Mencegah pembelian produk milik sendiri.
        if (
            $product &&
            $product->seller_id !== null &&
            (int) $product->seller_id === (int) $request->user()->id
        ) {
            $message = 'Anda tidak dapat membeli produk milik sendiri.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->withErrors([
                'product_id' => $message,
            ]);
        }

        // Memeriksa ketersediaan dan stok produk.
        if (
            !$product ||
            !self::isAvailable($product) ||
            $product->stock < (int) $quantity
        ) {
            $message = 'Produk tidak tersedia atau stok tidak mencukupi.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->withErrors([
                'stock' => $message,
            ]);
        }

        $cart[$id] = (int) $quantity;
    }

    CartService::saveChanges(
        $request,
        $originalCart,
        $cart
    );

    // Respons untuk AJAX.
    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil diperbarui.',
            'cart_count' => CartService::count($request),
            'cart_url' => route('cart.index'),
        ]);
    }

    return back()->with(
        'success',
        'Keranjang diperbarui.'
    );
}
    /*
    |--------------------------------------------------------------------------
    | REMOVE FROM CART
    |--------------------------------------------------------------------------
    */

 public function remove(Request $request, Product $product)
{
    $cart = CartService::get($request);
    $originalCart = $cart;

    unset($cart[$product->id]);

    CartService::saveChanges(
        $request,
        $originalCart,
        $cart
    );

    // Respons untuk AJAX.
    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus dari keranjang.',
            'cart_count' => CartService::count($request),
            'cart_url' => route('cart.index'),
        ]);
    }

    return back();
}
}
