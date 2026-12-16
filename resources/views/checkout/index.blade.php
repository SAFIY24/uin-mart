@extends('layouts.app')

@section('title', 'Checkout · UIN Mart')

@section('content')

@php
    $isBuyNow = session('checkout_source') === 'buy_now';
    $backUrl = $isBuyNow ? route('home') : route('cart.index');

    // Subtotal harga normal sebelum diskon produk.
    $subtotal = $items->sum(function ($product) {
        return (float) ($product->original_price ?? $product->price)
            * (int) $product->cart_quantity;
    });

    // Total aktual sesuai harga dari CheckoutController.
    $total = $items->sum(function ($product) {
        return (float) ($product->final_price ?? $product->price)
            * (int) $product->cart_quantity;
    });

    $discountAmount = max(0, $subtotal - $total);
@endphp

<link rel="stylesheet" href="{{ asset('assets/uin-checkout-discount.css') }}?v=3">

<style>
/* Pilihan bank Virtual Account */

#va-bank-field {
    margin: 20px 0;
}

.va-bank-heading {
    margin-bottom: 15px;
}

.va-bank-heading strong {
    display: block;
    color: #252525;
    font-size: 15px;
    margin-bottom: 5px;
}

.va-bank-heading small {
    color: #777;
    font-size: 12px;
}

.va-bank-list {
    display: grid;
    gap: 10px;
}

.va-bank-option {
    display: block;
    position: relative;
    cursor: pointer;
    margin: 0 !important;
}

.va-bank-option input {
    position: absolute;
    width: 1px;
    height: 1px;
    opacity: 0;
}

.va-bank-content {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 16px;
    background: #fff;
    border: 1.5px solid #e5e5e5;
    border-radius: 12px;
    transition: all .18s ease;
}

.va-bank-content:hover {
    border-color: #b96c76;
    background: #fffafa;
}

.va-bank-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 85px;
    min-height: 40px;
    background: #fff;
    border: 1px solid #eeeeee;
    border-radius: 7px;
    font-size: 18px;
    font-weight: 900;
    font-style: italic;
    flex-shrink: 0;
}

.va-bank-info {
    flex: 1;
}

.va-bank-info strong {
    display: block;
    color: #292929;
    font-size: 14px;
    margin-bottom: 5px;
}

.va-bank-info small {
    color: #888;
    font-size: 12px;
}

.va-bank-check {
    width: 19px;
    height: 19px;
    border: 2px solid #cfcfcf;
    border-radius: 50%;
    flex-shrink: 0;
    box-sizing: border-box;
}

.va-bank-option input:checked + .va-bank-content {
    background: #fcf0f1;
    border-color: #800e19;
    box-shadow: 0 0 0 1px #800e19;
}

.va-bank-option input:checked
+ .va-bank-content .va-bank-check {
    border: 5px solid #800e19;
    background: #ffffff;
}

.va-bank-option input:focus-visible + .va-bank-content {
    outline: 2px solid #800e19;
    outline-offset: 3px;
}

.va-bank-notice {
    margin-top: 15px;
    padding: 13px;
    background: #fff5dd;
    border: 1px solid #efdfb2;
    color: #896000;
    border-radius: 9px;
    font-size: 12px;
    line-height: 1.6;
}

@media (max-width: 500px) {
    .va-bank-content {
        padding: 12px;
        gap: 10px;
    }

    .va-bank-logo {
        width: 65px;
        font-size: 15px;
    }

    .va-bank-info strong {
        font-size: 13px;
    }
}
</style>


<div class="um-checkout-page">

    <!-- HEADER -->

    <div class="um-checkout-heading">

        <div>

            <p class="um-checkout-eyebrow">

                UIN MART / PEMBAYARAN

            </p>

            <h1>Checkout</h1>

            <p>

                Lengkapi informasi pengiriman

                untuk menyelesaikan pesanan Anda.

            </p>

        </div>

        @if(request()->query('source') === 'cart' && !$isBuyNow)
            <a href="{{ route('cart.index') }}" class="um-checkout-top-back">
                ← Kembali ke Keranjang
            </a>
        @endif

    </div>

    <div class="um-checkout-layout">

        <!-- INFORMASI PENGIRIMAN -->

        <section class="um-checkout-card um-checkout-shipping">

            <div class="um-checkout-section-heading">

                <span class="um-checkout-step">1</span>

                <div>

                    <h2>Informasi Pengiriman</h2>

                    <p>Masukkan data penerima dan alamat pengiriman.</p>

                </div>

            </div>

            <form

                id="checkoutOrderForm"

                method="POST"

                action="{{ route('checkout.store') }}"

            >

                @csrf

                <div class="um-checkout-field">

                    <label for="customer_name">

                        Nama Penerima <span>*</span>

                    </label>

                    <input

                        id="customer_name"

                        type="text"

                        name="customer_name"

                        value="{{ old('customer_name', auth()->user()->username ?? '') }}"

                        placeholder="Nama lengkap penerima"

                        maxlength="150"

                        autocomplete="name"

                        required

                    >

                    @error('customer_name')

                        <small class="um-checkout-field-error">

                            {{ $message }}

                        </small>

                    @enderror

                </div>

                <div class="um-checkout-field">

                    <label for="phone">

                        Nomor Telepon <span>*</span>

                    </label>

                    <input

                        id="phone"

                        type="tel"

                        name="phone"

                        value="{{ old('phone') }}"

                        placeholder="Contoh: 081234567890"

                        maxlength="30"

                        autocomplete="tel"

                        required

                    >

                    @error('phone')

                        <small class="um-checkout-field-error">

                            {{ $message }}

                        </small>

                    @enderror

                </div>

                <div class="um-checkout-field">

                    <label for="address">

                        Alamat Pengiriman <span>*</span>

                    </label>

                    <textarea

                        id="address"

                        name="address"

                        rows="4"

                        maxlength="500"

                        autocomplete="street-address"

                        placeholder="Nama jalan, nomor rumah atau kos, kecamatan, kota..."

                        required

                    >{{ old('address') }}</textarea>

                    <small class="um-checkout-help">

                        Pastikan alamat lengkap agar pesanan mudah dikirim.

                    </small>

                    @error('address')

                        <small class="um-checkout-field-error">

                            {{ $message }}

                        </small>

                    @enderror

                </div>

                <div class="um-checkout-field">

                    <label for="notes">

                        Catatan Pesanan

                        <span class="um-checkout-optional">(Opsional)</span>

                    </label>

                    <textarea

                        id="notes"

                        name="notes"

                        rows="3"

                        maxlength="1000"

                        placeholder="Contoh: Hubungi sebelum mengantar..."

                    >{{ old('notes') }}</textarea>

                    @error('notes')

                        <small class="um-checkout-field-error">

                            {{ $message }}

                        </small>

                    @enderror

                </div>

                
<!-- METODE PENGIRIMAN -->
<div class="um-checkout-field">

    <label for="delivery_method">
        Metode Pengiriman <span>*</span>
    </label>

    <select
        id="delivery_method"
        name="delivery_method"
        required
    >
        <option value="">
            Pilih Metode Pengiriman
        </option>

        <option
            value="pickup"
            @selected(old('delivery_method') === 'pickup')
        >
            Ambil di Kampus
        </option>

        <option
            value="seller_delivery"
            @selected(old('delivery_method') === 'seller_delivery')
        >
            Diantar Penjual
        </option>
    </select>

    <small class="um-checkout-help">
        Pengambilan di kampus atau pengantaran
        akan dikoordinasikan dengan penjual.
        Belum ada biaya pengiriman otomatis.
    </small>

    @error('delivery_method')
        <small class="um-checkout-field-error">
            {{ $message }}
        </small>
    @enderror

</div>

<!-- LOKASI PENGAMBILAN -->
<div
    class="um-checkout-field"
    id="pickup_location_field"
    style="display:none;"
>
    <label for="pickup_location">
        Lokasi Pengambilan <span>*</span>
    </label>

    <input
        type="text"
        id="pickup_location"
        name="pickup_location"
        value="{{ old('pickup_location') }}"
        maxlength="255"
        placeholder="Contoh: lokasi pertemuan di area kampus"
    >

    <small class="um-checkout-help">
        Tulis lokasi pengambilan yang diinginkan.
        Lokasi akhir perlu disepakati dengan penjual.
    </small>

    @error('pickup_location')
        <small class="um-checkout-field-error">
            {{ $message }}
        </small>
    @enderror
</div>


                <div class="um-checkout-divider"></div>

                <!-- PEMBAYARAN -->

                <div class="um-checkout-section-heading um-checkout-payment-heading">

                    <span class="um-checkout-step">2</span>

                    <div>

                        <h2>Metode Pembayaran</h2>

                        <p>Pilih metode pembayaran pesanan Anda.</p>

                    </div>

                </div>

  <div class="um-checkout-field">

    <label for="payment_method">
        Metode Pembayaran <span>*</span>
    </label>

    <select
        id="payment_method"
        name="payment_method"
        required
    >

        <option value="cod"
            @selected(old('payment_method', 'cod') === 'cod')>
            COD — Bayar di Tempat
        </option>

        <option value="qris"
            @selected(old('payment_method') === 'qris')>
            QRIS — Pembayaran melalui QR Code
        </option>

        @if(config('services.midtrans.is_production') === false)

            <option value="virtual_account"
                @selected(old('payment_method') === 'virtual_account')>
                Bank Transfer — Virtual Account (Demo)
            </option>

        @endif

    </select>

    @error('payment_method')
        <small class="um-checkout-field-error">
            {{ $message }}
        </small>
    @enderror

</div>

@if(config('services.midtrans.is_production') === false)

<div id="va-bank-field" style="display:none;">

    <div class="va-bank-heading">
        <strong>Pilih Bank Pembayaran</strong>
        <small>Pembayaran diverifikasi otomatis oleh Midtrans.</small>
    </div>

    @php
        $vaBanks = [
            ['bca', 'BCA', 'Bank Central Asia', '#0055a5'],
            ['bni', 'BNI', 'Bank Negara Indonesia', '#00867e'],
            ['bri', 'BRI', 'Bank Rakyat Indonesia', '#00529c'],
            ['mandiri', 'mandiri', 'Bank Mandiri', '#153e70'],
            ['permata', 'Permata', 'Permata Bank', '#08794c'],
            ['cimb', 'CIMB', 'CIMB Niaga', '#b91c24'],
        ];
    @endphp

    <div class="va-bank-list">

        @foreach($vaBanks as [$code, $logo, $name, $color])

            <label class="va-bank-option">

                <input
                    type="radio"
                    name="payment_bank"
                    value="{{ $code }}"
                    @checked(old('payment_bank', 'bca') === $code)
                    disabled
                >

                <div class="va-bank-content">

                    <span class="va-bank-logo"
                          style="color:{{ $color }}">

                        {{ $logo }}

                    </span>

                    <div class="va-bank-info">

                        <strong>{{ $name }}</strong>

                        <small>
                            {{ $code === 'mandiri'
                                ? 'Bill Payment'
                                : 'Virtual Account' }}
                        </small>

                    </div>

                    <span class="va-bank-check"></span>

                </div>

            </label>

        @endforeach

    </div>

    @error('payment_bank')
        <small class="um-checkout-field-error">
            {{ $message }}
        </small>
    @enderror

    <div class="va-bank-notice">
        Mode Sandbox — Pembayaran simulasi.
        Jangan melakukan transfer uang nyata.
    </div>

</div>

@endif

                <div class="um-checkout-payment-notice">

                    <strong>Informasi Pembayaran</strong>

                    <p>

                        Detail pembayaran dan status pesanan

                        akan tersedia setelah pesanan dibuat.

                    </p>

                </div>

                <!-- ACTION -->

                <div class="um-checkout-actions uin-checkout-desktop-actions">

                    <a

                        href="{{ $backUrl }}"

                        class="um-checkout-back"

                    >

                        ← Kembali

                    </a>

                    <button

                        type="submit"

                        class="um-checkout-submit"

                    >

                        Buat Pesanan →

                    </button>

                </div>

            </form>

        </section>

        <!-- RINGKASAN -->

        <aside class="um-checkout-card um-checkout-summary">

            <div class="um-checkout-summary-heading">

                <h2>Ringkasan Pesanan</h2>

                <span>

                    {{ $items->sum('cart_quantity') }} barang

                </span>

            </div>

            @php
$uinPhoto = static function ($path) {
    $path = ltrim((string) $path, '/');
    if ($path === '') return null;
    if (preg_match('~^https?://~i', $path)) return $path;
    $file = rawurlencode(basename($path));
    if (app()->environment('production')) {
        return url('product-image.php') . '?file=' . $file;
    }
    return str_starts_with($path, 'products/')
        ? asset('storage/' . $path)
        : asset('uploads/products/' . $file);
};
@endphp
<script>
(function () {
    const tried = new WeakMap();
    document.addEventListener('error', function (event) {
        const img = event.target;
        if (!(img instanceof HTMLImageElement) || !img.matches('#umMainProductImage, .um-product-thumb img, .um-checkout-product-image img')) return;
        const current = new URL(img.src, location.href);
        const name = current.pathname.endsWith('/product-image.php') ? current.searchParams.get('file') : current.pathname.split('/').pop();
        let state = tried.get(img);
        if (!state || state.last !== current.href) {
            if (!name || !/^[a-zA-Z0-9_-]+\.(jpe?g|png|webp|gif|avif)$/i.test(name)) return;
            const paths = ['/product-image.php?file=', '/storage/products/', '/public/storage/products/', '/public/product-image.php?file=', '/uploads/products/', '/public/uploads/products/'];
            state = { urls: paths.map(path => new URL(path + name, location.origin).href).filter(url => url !== current.href) };
            tried.set(img, state);
        }
        const next = state.urls.shift();
        if (!next) return;
        state.last = next;
        img.src = next;
    }, true);
})();
</script>
<div class="um-checkout-products">

                @foreach($items as $product)

                    @php

                        $imageUrl = $uinPhoto($product->image);

                        $originalPrice = (float) ($product->original_price ?? $product->price);
            $finalPrice = (float) ($product->final_price ?? $product->price);
            $discountPercent = (int) ($product->discount_percentage ?? 0);
            $lineTotal = $finalPrice * (int) $product->cart_quantity;

                    @endphp

                    <div class="um-checkout-product">

                        <div class="um-checkout-product-image">

                            @if($imageUrl)

                                <img

                                    src="{{ $imageUrl }}"

                                    alt="{{ $product->name }}"

                                    loading="lazy"

                                >

                            @else

                                <span>UIN</span>

                            @endif

                        </div>

                        <div class="um-checkout-product-info">
                <strong>{{ $product->name }}</strong>
                @if($discountPercent > 0)
                    <div class="um-checkout-discount-info">
                        <span class="um-checkout-old-price">Rp {{ number_format($originalPrice, 0, ',', '.') }}</span>
                        <span class="um-checkout-discount-badge">-{{ $discountPercent }}%</span>
                    </div>
                @endif
                <small>
                    {{ $product->cart_quantity }} × Rp {{ number_format($finalPrice, 0, ',', '.') }}
                </small>
            </div>

                        <strong class="um-checkout-product-total">

                            Rp {{ number_format($lineTotal, 0, ',', '.') }}

                        </strong>

                    </div>

                @endforeach

            </div>

            <div class="um-checkout-divider"></div>

            <!-- VOUCHER -->

            
<style>
.um-checkout-voucher-row button[type="button"] {
    background: #800e19 !important;
    color: #ffffff !important;
    opacity: 1 !important;
    cursor: pointer !important;
    border: none !important;
    border-radius: 9px;
    font-weight: 700;
}

.um-checkout-voucher-row button[type="button"]:hover {
    background: #650b14 !important;
}
</style>

 
<div id="uin-voucher-panel" style="display:contents" aria-live="polite">
<div class="um-checkout-voucher">

    <label for="promotion_code">
        Kode Voucher
    </label>

    <div data-voucher-url="{{ route('checkout.voucher.apply', [], false) }}">
        @csrf
        <div class="um-checkout-voucher-row">

            <input
                id="promotion_code"
                type="text"
                name="promotion_code"
                placeholder="Contoh: UINMART10"
                maxlength="50"
                value="{{ old('promotion_code', session('checkout_voucher', '')) }}"
                required
            >

            <button type="button" id="uin-apply-code">
                Gunakan
            </button>

        </div>

    </div>

    @error('promotion_code')
        <small style="display:block;margin-top:10px;color:#b42936;">
            {{ $message }}
        </small>
    @enderror

    @if(session('success_voucher'))
        <small style="display:block;margin-top:10px;color:#267a44;">
            {{ session('success_voucher') }}
        </small>
    @endif

    
@if(!empty($voucherCode))
    <small style="display:block;margin-top:10px;color:#267a44;">
        Voucher {{ $voucherCode }} aktif.
        Diskon Rp {{ number_format($voucherDiscount, 0, ',', '.') }}
    </small>
@endif

@if(!empty($voucherError))
    <small style="display:block;margin-top:10px;color:#b42936;">
        {{ $voucherError }}
    </small>
@endif


    <small id="voucher-help" style="display:block;margin-top:10px;">
        Jika tombol tidak merespons, aktifkan JavaScript lalu muat ulang halaman.
    </small>

</div>


            <!-- TOTAL HARGA -->

            <div class="um-checkout-price-row">

                <span>Subtotal (Harga Normal)</span>

                <strong>

                    Rp {{ number_format($subtotal, 0, ',', '.') }}

                </strong>

            </div>

            <div class="um-checkout-price-row">

                <span>Diskon Produk</span>

                <strong>

                    - Rp {{ number_format($discountAmount, 0, ',', '.') }}

                </strong>

            </div>

            <div class="um-checkout-divider"></div>

            
@if($voucherDiscount > 0)
    <div class="um-checkout-price-row">
        <span>Diskon Voucher ({{ $voucherCode }})</span>

        <strong style="color:#267a44;">
            - Rp {{ number_format($voucherDiscount, 0, ',', '.') }}
        </strong>
    </div>

    <div class="um-checkout-divider"></div>
@endif


            <div class="um-checkout-total">

                <span>Total Pembayaran</span>

                <strong>

                    Rp {{ number_format($voucherTotal, 0, ',', '.') }}

                </strong>

            </div>

            </div>
            <p class="um-checkout-note">

                Total pembayaran akan dihitung kembali

                oleh sistem saat pesanan dibuat.

            </p>

<style>
    @media screen and (min-width: 768px) {
        .uin-checkout-mobile-actions {
            display: none !important;
        }
    }

    @media screen and (max-width: 767px) {
        .uin-checkout-mobile-actions {
            display: flex !important;
        }
    }
</style>

 <!-- Tombol checkout khusus mobile -->
<div class="uin-checkout-mobile-actions">

    <button
        type="submit"
        form="checkoutOrderForm"
        class="um-checkout-submit">

        Buat Pesanan &rarr;

    </button>

    <a href="{{ $backUrl }}"
       class="um-checkout-back">

        &larr; Kembali

    </a>

</div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const method = document.getElementById('delivery_method');
    const pickupField = document.getElementById('pickup_location_field');
    const pickupInput = document.getElementById('pickup_location');

    if (!method || !pickupField || !pickupInput) {
        return;
    }

    function updateDeliveryFields() {
        const isPickup = method.value === 'pickup';

        pickupField.style.display = isPickup ? 'block' : 'none';
        pickupInput.required = isPickup;
        pickupInput.disabled = !isPickup;
    }

    method.addEventListener('change', updateDeliveryFields);

    updateDeliveryFields();
});
</script>

<script>
(function () {

    const paymentMethod = document.getElementById(
        'payment_method'
    );

    const bankField = document.getElementById(
        'va-bank-field'
    );

    if (!paymentMethod || !bankField) {
        return;
    }

    const bankInputs = bankField.querySelectorAll(
        'input[name="payment_bank"]'
    );

    function updatePaymentFields() {

        const isVA =
            paymentMethod.value === 'virtual_account';

        bankField.style.display = isVA
            ? 'block'
            : 'none';

        bankInputs.forEach(function (input) {

            input.disabled = !isVA;
            input.required = isVA;

        });

    }

    paymentMethod.addEventListener(
        'change',
        updatePaymentFields
    );

    updatePaymentFields();

})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('checkoutOrderForm');

    if (!form) return;

    let isSubmitting = false;

    const buttons = document.querySelectorAll(
        '.um-checkout-submit'
    );

    const originalLabels = Array.from(
        buttons,
        button => button.innerHTML
    );

    form.addEventListener('submit', function (event) {

        if (event.defaultPrevented) return;

        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        isSubmitting = true;

        buttons.forEach(function (button) {

            button.disabled = true;

            button.textContent = 'Memproses Pesanan...';

            button.setAttribute('aria-busy', 'true');

        });

    });

    window.addEventListener('pageshow', function () {

        isSubmitting = false;

        buttons.forEach(function (button, index) {

            button.disabled = false;

            button.innerHTML = originalLabels[index];

            button.removeAttribute('aria-busy');

        });

    });

});
</script>

<script>
(() => {
    const panel = document.getElementById('uin-voucher-panel');
    const order = document.getElementById('checkoutOrderForm');
    if (!panel || !order) return;
    let busy = false;
    order.addEventListener('submit', event => {
        if (busy) event.preventDefault();
    }, true);
    const hint = 'Masukkan kode voucher untuk memeriksa diskon.';
    panel.querySelector('#voucher-help').textContent = hint;
    panel.addEventListener('click', event => {
        if (!event.target.closest('#uin-apply-code')) return;
        event.preventDefault();
        applyCode();
    });
    panel.addEventListener('keydown', event => {
        if (event.target.id !== 'promotion_code' || event.key !== 'Enter' || event.isComposing) return;
        event.preventDefault();
        if (!event.repeat) applyCode();
    });
    async function applyCode() {
        if (busy) return;
        const group = panel.querySelector('[data-voucher-url]');
        const button = panel.querySelector('#uin-apply-code');
        const input = panel.querySelector('#promotion_code');
        const message = panel.querySelector('#voucher-help');
        input.value = input.value.trim();
        if (!input.reportValidity()) return;
        const buttons = Array.from(order.elements).filter(el => el.type === 'submit' && !el.disabled);
        const data = new FormData();
        data.set('_token', group.querySelector('input[name="_token"]').value);
        data.set('promotion_code', input.value);
        busy = true;
        input.readOnly = true;
        button.disabled = true;
        buttons.forEach(el => el.disabled = true);
        button.textContent = 'Memeriksa…';
        message.textContent = 'Memeriksa voucher…';
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 20000);
        try {
            const response = await fetch(group.dataset.voucherUrl, {
                method: 'POST', body: data, credentials: 'same-origin',
                mode: 'same-origin', cache: 'no-store', signal: controller.signal,
                headers: { Accept: 'text/html' }
            });
            if (!response.ok) throw new Error();
            const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
            const next = doc.getElementById('uin-voucher-panel');
            if (!next || !next.querySelector('.um-checkout-total') || !next.querySelector('#promotion_code')) throw new Error();
            if (!next.querySelector('#uin-apply-code')) throw new Error();
            next.querySelector('#voucher-help').textContent = hint;
            panel.replaceChildren(...next.childNodes);
        } catch {
            message.style.color = '#b42936';
            message.textContent = 'Voucher belum dapat dikonfirmasi. Coba lagi dan periksa total sebelum membuat pesanan.';
        } finally {
            clearTimeout(timer);
            busy = false;
            input.readOnly = false;
            button.disabled = false;
            button.textContent = 'Gunakan';
            buttons.forEach(el => el.disabled = false);
        }
    }
})();
</script>
@endsection
