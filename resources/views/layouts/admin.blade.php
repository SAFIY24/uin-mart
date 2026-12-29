
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin · UIN Mart')</title>

    <link rel="stylesheet"
          href="{{ asset('assets/uin-admin-dashboard.css') }}?v=4">

    <link rel="stylesheet"
          href="{{ asset('assets/uin-admin-v3.css') }}?v=3">

    <!-- CSS SMOOTH NAVIGATION ADMIN -->
<link rel="stylesheet"
      href="{{ asset('assets/uin-smooth.css') }}?v=2">

@stack('styles')

<!-- CSS RESPONSIVE ADMIN -->
<link rel="stylesheet"
      href="{{ asset('assets/uin-admin-responsive.css') }}?v=22">
@vite('resources/js/admin.js')
</head>

<body class="ua-admin-body">

<div class="ua-shell">

    <!-- SIDEBAR ADMIN -->
    <button type="button"
        class="ua-mobile-menu-toggle"
        id="uaMobileMenuToggle"
        aria-expanded="false"
        aria-controls="uaAdminSidebar">

    <svg width="21" height="21"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         aria-hidden="true">
        <path d="M4 6h16M4 12h16M4 18h16"/>
    </svg>

    <span>Menu Administrator</span>

    <svg class="ua-mobile-chevron"
         width="17" height="17"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round"
         aria-hidden="true">
        <path d="m6 9 6 6 6-6"/>
    </svg>

</button>

<aside class="ua-sidebar"
       id="uaAdminSidebar"
       aria-label="Menu Admin">

        <a class="ua-side-heading"
           href="{{ route('admin.index') }}"
           aria-label="Dashboard UIN Mart">

            <img
                class="ua-brand-logo ua-brand-logo-sidebar"
                src="{{ asset('assets/uin-logo.png') }}"
                alt="Logo UIN Imam Bonjol Padang"
                width="52"
                height="52"
            >

            <span class="ua-brand-label">
                <strong>UIN MART</strong>
                <small>ADMIN PANEL</small>
            </span>
        </a>

        <p class="ua-side-label">MENU UTAMA</p>

        <nav class="ua-nav">

            <!-- DASHBOARD -->
            <a
                class="ua-nav-item {{ request()->routeIs('admin.index') ? 'active' : '' }}"
                href="{{ route('admin.index') }}"
            >
                <span class="ua-nav-icon" aria-hidden="true">▦</span>
                <span>Dashboard</span>
            </a>

 
<!-- MANAJEMEN PRODUK -->
<a
    class="ua-nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
    href="{{ route('admin.products.index', ['owner' => 'all']) }}"
>
    <span class="ua-nav-icon" aria-hidden="true">▣</span>
    <span>Produk</span>
</a>
<!-- MANAJEMEN PESANAN -->
<a
    class="ua-nav-item {{ request()->routeIs('admin.orders*') ? 'active' : '' }}"
    href="{{ route('admin.orders') }}"
>
    <span class="ua-nav-icon" aria-hidden="true">▤</span>
    <span>Pesanan</span>
</a>

<!-- PENGAJUAN PENJUAL -->
<a
    class="ua-nav-item {{ request()->routeIs('admin.sellers.*') ? 'active' : '' }}"
    href="{{ route('admin.sellers.index') }}"
>
    <span class="ua-nav-icon" aria-hidden="true">♧</span>
    <span>Pengajuan Penjual</span>
</a>

<!-- PERSETUJUAN PRODUK -->
<a
    class="ua-nav-item {{ request()->routeIs('admin.product-approvals.*') ? 'active' : '' }}"
    href="{{ route('admin.product-approvals.index') }}"
>
    <span class="ua-nav-icon" aria-hidden="true">▣</span>
    <span>Persetujuan Produk</span>
</a>

 
<!-- MANAJEMEN MAHASISWA -->
<a
    class="ua-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
    href="{{ route('admin.users.index') }}"
>
    <span class="ua-nav-icon" aria-hidden="true">♟</span>
    <span>Mahasiswa</span>
</a>

            <!-- DISKON & PROMOSI -->
            
<a
    class="ua-nav-item {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}"
    href="{{ route('admin.promotions.index') }}"
>
    <span class="ua-nav-icon">%</span>
    <span>Diskon & Promo</span>
</a>

<!-- KEUANGAN ADMIN -->
<a
    class="ua-nav-item {{ request()->routeIs('admin.finance.*') ? 'active' : '' }}"
    href="{{ route('admin.finance.index') }}"
>
    <span class="ua-nav-icon" aria-hidden="true">

        <svg
            width="19"
            height="19"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <rect x="3" y="5" width="18" height="15" rx="3"/>
            <path d="M3 9h18"/>
            <path d="M16 14h2"/>
            <path d="M7 5V3"/>
            <path d="M17 5V3"/>
        </svg>

    </span>

    <span>Keuangan Admin</span>
</a>

<!-- VERIFIKASI REKENING SELLER -->
@if(\App\Services\MidtransService::allowsFinanceDemo() && !config('services.midtrans.is_production'))

<a
    class="ua-nav-item {{ request()->routeIs('admin.bank-accounts.*') ? 'active' : '' }}"
    href="{{ route('admin.bank-accounts.index') }}"
>
    <span class="ua-nav-icon" aria-hidden="true">

        <svg width="19" height="19"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="m3 10 9-7 9 7"/>
            <path d="M4 10h16"/>
            <path d="M6 10v7M10 10v7M14 10v7M18 10v7"/>
            <path d="M3 21h18M4 17h16"/>

        </svg>

    </span>

    <span>Verifikasi Rekening</span>
</a>

@endif
  
<!-- PENCAIRAN DANA SELLER -->
@if(\App\Services\MidtransService::allowsFinanceDemo() && config('services.midtrans.is_production') === false)

<a
    class="ua-nav-item {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}"
    href="{{ route('admin.withdrawals.index') }}"
>
    <span class="ua-nav-icon" aria-hidden="true">

        <svg width="19" height="19"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">

            <rect x="3" y="5"
                  width="18" height="15" rx="3"/>

            <path d="M16 12h5"/>
            <path d="M16 16h2"/>

        </svg>

    </span>

    <span>Pencairan Dana</span>
</a>

@endif

<!-- LAPORAN -->
<a
    href="{{ route('admin.reports.index') }}"
    class="ua-nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
>
    <span class="ua-nav-icon" aria-hidden="true">▥</span>
    <span>Laporan</span>
</a>

</nav>
        <!-- SIDEBAR FOOTER -->
        <div class="ua-side-bottom">

            <small>UIN Imam Bonjol Padang</small>
        </div>

    </aside>

    <!-- MAIN WORKSPACE -->
    <div class="ua-workspace">

        <!-- HEADER ADMIN -->
        <header class="ua-topbar">

            <div class="ua-topbar-brand">
                <img
                    class="ua-brand-logo ua-brand-logo-topbar"
                    src="{{ asset('assets/uin-logo.png') }}"
                    alt="Logo UIN Imam Bonjol Padang"
                    width="42"
                    height="42"
                >

                <span>
                    UIN MART <b>ADMIN</b>
                </span>
            </div>

            <div class="ua-topbar-right">

                <span class="ua-admin-name">
                    Halo, {{ auth()->user()?->username ?? 'Admin' }}
                </span>



                <form
                    action="{{ route('logout') }}"
                    method="POST"
                >
                    @csrf

                    <button class="ua-logout" type="submit">
                        Keluar
                    </button>
                </form>

            </div>
        </header>

        <!-- NỘI DUNG TRANG ADMIN -->
        <main class="ua-main" id="uinAdminMain">

            @if(session('success'))
                <div class="ua-alert ua-alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="ua-alert ua-alert-danger" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('admin_content')

        </main>

        <!-- FOOTER ADMIN -->
        <footer class="ua-footer">
            © {{ date('Y') }} UIN Mart · UIN Imam Bonjol Padang
        </footer>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('uinAuthModal');

    if (!modal) return;

    const loginContent = document.getElementById('uinLoginModalContent');
    const registerContent = document.getElementById('uinRegisterModalContent');

    function openAuthModal(type) {
        modal.classList.add('is-active');
        modal.setAttribute('aria-hidden', 'false');

        loginContent.hidden = type !== 'login';
        registerContent.hidden = type !== 'register';

        document.body.classList.add('uin-auth-modal-open');

        const firstInput = modal.querySelector(
            type === 'login'
                ? '#uinLoginModalContent input:not([type="hidden"])'
                : '#uinRegisterModalContent input:not([type="hidden"])'
        );

        if (firstInput) {
            setTimeout(() => firstInput.focus(), 100);
        }
    }

    function closeAuthModal() {
        modal.classList.remove('is-active');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('uin-auth-modal-open');
    }

    document.addEventListener('click', function (event) {
        const authButton = event.target.closest('[data-auth-modal]');

        if (authButton) {
            event.preventDefault();
            openAuthModal(authButton.dataset.authModal);
            return;
        }

        if (event.target.closest('[data-auth-close]')) {
            closeAuthModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('is-active')) {
            closeAuthModal();
        }
    });
});
</script>


@stack('scripts')

<script src="{{ asset('assets/uin-admin-responsive.js') }}?v=1"
        defer></script>

        <script
    src="{{ asset('assets/uin-admin-bank-accounts-ajax.js') }}?v=2"
    defer
></script>

<script
    src="{{ asset('assets/uin-admin-withdrawals-ajax.js') }}?v=2"
    defer
></script>

</body>
</html>
