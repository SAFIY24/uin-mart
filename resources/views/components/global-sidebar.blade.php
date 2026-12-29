<!-- ICON SVG GLOBAL -->
<svg class="mart-svg-library"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
    focusable="false">

    <symbol id="mart-phone" viewBox="0 0 24 24">
        <rect x="6" y="2.5" width="12" height="19" rx="2" />
        <path d="M10 5h4M11 18.5h2" />
    </symbol>

    <symbol id="mart-shirt" viewBox="0 0 24 24">
        <path d="m8 3 4 3 4-3 5 4-3 5-3-2v11H9V10l-3 2-3-5z" />
    </symbol>

    <symbol id="mart-book" viewBox="0 0 24 24">
        <path d="M12 6c-3-2.4-6-2.6-10-1v15c4-1.6 7-1.4 10 1 3-2.4 6-2.6 10-1V5c-4-1.6-7-1.4-10 1Zm0 0v15" />
        <path d="M5 9c2-.5 3-.2 4 .4m6 0c1-.6 2-1 4-.4" />
    </symbol>

    <symbol id="mart-school" viewBox="0 0 24 24">
        <path d="m2 9 10-6 10 6-10 6zM6 12v6c4 3 8 3 12 0v-6M22 9v8" />
    </symbol>

    <symbol id="mart-home" viewBox="0 0 24 24">
        <path d="M2 11 12 3l10 8M5 10v11h14V10M10 21v-7h4v7" />
    </symbol>

    <symbol id="mart-food" viewBox="0 0 24 24">
        <path d="M4 3v7c0 2 4 2 4 0V3M6 3v18M16 21V4c3 0 5 3 5 7v4h-5" />
    </symbol>

    <symbol id="mart-ball" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10" />
        <path d="M4 6c5 1 7 5 8 16M20 6c-5 1-7 5-8 16M2 12h20" />
    </symbol>

    <symbol id="mart-grid" viewBox="0 0 24 24">
        <rect x="3" y="3" width="7" height="7" rx="1" />
        <rect x="14" y="3" width="7" height="7" rx="1" />
        <rect x="3" y="14" width="7" height="7" rx="1" />
        <rect x="14" y="14" width="7" height="7" rx="1" />
    </symbol>

    <symbol id="mart-list" viewBox="0 0 24 24">
        <path d="M8 6h13M8 12h13M8 18h13M3 6h1M3 12h1M3 18h1" />
    </symbol>

    <symbol id="mart-cart" viewBox="0 0 24 24">
        <circle cx="9" cy="21" r="1" />
        <circle cx="19" cy="21" r="1" />
        <path d="M2 3h2l3 13h13l2-10H5" />
    </symbol>
</svg>

<!-- SIDEBAR SEMUA KATEGORI -->
<aside class="mart-sidebar" aria-label="Menu navigasi">

    <h2>
        <svg class="mart-icon">
            <use href="#mart-list" />
        </svg>
        Semua Kategori
    </h2>

    <nav class="mart-sidebar-items">

        <a href="{{ route('home') }}"
            class="mart-side-item {{ request()->routeIs('home') && !request('category') ? 'active' : '' }}">
            <svg class="mart-icon">
                <use href="#mart-grid" />
            </svg>
            <span>Semua Produk</span>
            <b>&rsaquo;</b>
        </a>

        @guest

        <a href="{{ route('profile.edit') }}"
            class="mart-side-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <svg class="mart-icon">
                <use href="#mart-school" />
            </svg>
            <span>Profil Saya</span>
            <b>&rsaquo;</b>
        </a>

        <a href="{{ route('login') }}" class="mart-side-item">
            <svg class="mart-icon">
                <use href="#mart-home" />
            </svg>
            <span>Masuk</span>
            <b>&rsaquo;</b>
        </a>

        <a href="{{ route('register') }}" class="mart-side-item">
            <svg class="mart-icon">
                <use href="#mart-grid" />
            </svg>
            <span>Daftar Akun</span>
            <b>&rsaquo;</b>
        </a>

        @endguest

        @auth
        @php
        $sellerApproved = \App\Models\SellerApplication::where('user_id', auth()->id())
        ->where('status', 'approved')
        ->exists();
        @endphp

        @if($sellerApproved)

        <a href="{{ route('seller.dashboard') }}" class="mart-side-item {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
            <svg class="mart-icon">
                <use href="#mart-home" />
            </svg>
            <span>Toko Saya</span>
            <b>&rsaquo;</b>
        </a>

        <a href="{{ route('seller.products.create') }}" class="mart-side-item {{ request()->routeIs('seller.products.create') ? 'active' : '' }}">
            <svg class="mart-icon">
                <use href="#mart-school" />
            </svg>
            <span>Jual Produk</span>
            <b>&rsaquo;</b>
        </a>

          <!-- PESANAN MASUK SELLER -->
        <a href="{{ route('seller.orders.index') }}"
           class="mart-side-item {{ request()->routeIs('seller.orders.*') ? 'active' : '' }}">

            <svg class="mart-icon"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <rect x="3" y="5" width="18" height="15" rx="2"/>
                <path d="M3 9h18"/>
                <path d="M7 14h6"/>
                <path d="m15 15 2 2 3-3"/>
            </svg>

            <span>Pesanan Masuk</span>
            <b>&rsaquo;</b>
        </a>

        <!-- KEUANGAN SELLER -->
        @if(\App\Services\MidtransService::allowsFinanceDemo() && config('services.midtrans.is_production') === false)

        <a href="{{ route('seller.wallet.index') }}"
           class="mart-side-item {{ request()->routeIs('seller.wallet.*', 'seller.bank-accounts.*', 'seller.withdrawals.*') ? 'active' : '' }}">

            <svg class="mart-icon"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M20 8V6a2 2 0 0 0-2-2H6a3 3 0 0 0 0 6h14"/>
                <path d="M6 10h14v10H6a3 3 0 0 1-3-3V7"/>
                <path d="M20 12h-4a2 2 0 0 0 0 4h4"/>
            </svg>

            <span>Keuangan Seller</span>
            <b>&rsaquo;</b>
        </a>

        @endif

        @else

        <a href="{{ route('seller.register') }}" class="mart-side-item {{ request()->routeIs('seller.register') ? 'active' : '' }}">
            <svg class="mart-icon">
                <use href="#mart-school" />
            </svg>
            <span>Daftar Penjual</span>
            <b>&rsaquo;</b>
        </a>

        @endif

        <a href="{{ route('cart.index') }}" class="mart-side-item {{ request()->routeIs('cart.*') ? 'active' : '' }}">
            <svg class="mart-icon">
                <use href="#mart-cart" />
            </svg>
            <span>Keranjang Saya</span>
            <b>&rsaquo;</b>
        </a>

        <a href="{{ route('customer.orders.index') }}" class="mart-side-item {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}">
            <svg class="mart-icon"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M3 7 12 3 21 7 12 11 3 7Z" />
                <path d="M3 7v10l9 4 9-4V7" />
                <path d="M12 11v10" />
                <path d="m16 14 2 2 3-3" />
            </svg>
            <span>Pesanan Saya</span>
            <b>&rsaquo;</b>
        </a>

        @endauth

    </nav>
</aside>