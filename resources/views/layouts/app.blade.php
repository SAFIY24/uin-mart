<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'UIN Mart')</title>

    <!-- CSS WEBSITE -->
    <link rel="stylesheet"
        href="{{ asset('assets/app.css') }}?v=2">

    <link rel="stylesheet"
        href="{{ asset('assets/uin-modern-reference.css') }}?v=66">

    <!-- CSS AUTH -->
    <link rel="stylesheet"
        href="{{ asset('assets/uin-login.css') }}?v=28">

    <link rel="stylesheet"
        href="{{ asset('assets/uin-cart-checkout.css') }}?v=1">

    <link rel="stylesheet"
        href="{{ asset('assets/back-button.css') }}?v=1">

    <!-- CSS SMOOTH NAVIGATION -->
<link rel="stylesheet"
      href="{{ asset('assets/uin-smooth.css') }}?v=4">

@stack('styles')

<link rel="stylesheet"
      href="{{ asset('assets/uin-cart-ajax.css') }}?v=2">
<link rel="stylesheet" href="{{ asset('assets/uin-responsive.css') }}?v=24">

@vite('resources/js/app.js')
<style>
    @media screen and (min-width: 768px) {
        body.mart-body.mart-auth-body
        > main#main-content.mart-page {
            display: flex !important;
            flex-direction: column !important;
            flex: 1 0 auto !important;
            margin: 0 !important;
            padding: 0 !important;
            gap: 0 !important;
        }

        body.mart-body.mart-auth-body
        > main#main-content.mart-page
        > section.um-login-page {
            flex: 1 0 auto !important;
            height: auto !important;
            max-height: none !important;
            margin: 0 !important;
        }
    }
</style>
</head>

<body class="mart-body {{ request()->routeIs('login', 'register') ? 'mart-auth-body' : '' }}"
      data-cart-add-url="{{ route('cart.add') }}">

    <!-- HEADER WEBSITE -->
    <header class="mart-header">
        <div class="mart-header-inner">

            <!-- LOGO -->
            <a href="{{ route('home') }}"
                class="mart-brand"
                aria-label="Beranda UIN Mart">

                <img
                    src="{{ asset('assets/uin-logo.png') }}"
                    alt="Logo UIN Imam Bonjol Padang"
                    width="70"
                    height="70">

                <span class="mart-brand-words">
                    <strong>UIN <em>MART</em></strong>
                    <small>UIN IMAM BONJOL PADANG</small>
                </span>

            </a>

            
@if (!request()->routeIs('login', 'register'))
    <!-- PENCARIAN -->
    <form
        class="mart-search"
        action="{{ route('home') }}"
        method="GET"
        role="search">

        <input
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari produk, kategori, atau merek..."
            aria-label="Cari produk">

     
<button type="submit" aria-label="Cari produk">
    <svg viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="10.5" cy="10.5" r="7.5" />
        <path d="m16 16 5 5" />
    </svg>
</button>

    </form>
@endif

@auth
<!-- MENU AKUN -->

            <!-- MENU AKUN -->
            <nav class="mart-header-right"
                aria-label="Akun dan keranjang">

                <a class="mart-greeting"
                    href="{{ route('profile.edit') }}"
                    style="text-decoration:none;color:inherit;">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21c0-5 3-8 8-8s8 3 8 8" />
                    </svg>
                    Halo, {{ auth()->user()->username }}
                </a>

                @if(auth()->user()->role === 'admin')
                <a class="mart-admin-link"
                    href="{{ route('admin.index') }}">
                    Admin
                </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="mart-logout" type="submit">
                        Keluar
                    </button>
                </form>

                <a class="mart-cart-header"
   href="{{ route('cart.index') }}"
   aria-label="Lihat keranjang">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="9" cy="21" r="1" />
                        <circle cx="19" cy="21" r="1" />
                        <path d="M2 3h2l3 13h13l2-10H5" />
                    </svg>
                    <span class="mart-cart-count">
                        {{ \App\Services\CartService::count(request()) }}
                    </span>
                </a>
            </nav>

            @else

            @if (!request()->routeIs('login', 'register'))

<!-- MENU PENGUNJUNG -->
<nav class="mart-header-right"
     aria-label="Navigasi pengunjung">

    <button type="button"
            class="mart-guest-login"
            data-auth-modal="welcome">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21c0-5 3-8 8-8s8 3 8 8"/>
        </svg>
        Masuk
    </button>

</nav>

@endif

            @endauth


        </div>
    </header>

    <!-- KONTEN WEBSITE -->
    <main class="mart-page" id="main-content"
    @if(request()->routeIs('login', 'register'))
        style="display: flex !important; flex-direction: column !important; flex: 1 0 auto !important;"
    @endif
>

        @if(session('success'))
        <div class="mart-alert" role="status">
            {{ session('success') }}
        </div>
        @endif

        @unless(request()->routeIs('login', 'register'))
        @if($errors->any())
        <div class="mart-alert mart-alert-error" role="alert">
            @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif
        @endunless


        @if(request()->routeIs('home', 'login', 'register'))

        @yield('content')

        @else

        <div class="mart-shop mart-global-layout">

   <div class="mart-global-sidebar-wrapper">

    <!-- Menu navigasi khusus mobile -->
    <button type="button"
            class="uin-mobile-menu-toggle"
            id="martSidebarToggle"
            aria-expanded="false"
            aria-controls="martGlobalSidebar">

        <svg class="mart-icon" viewBox="0 0 24 24"
             aria-hidden="true">
            <path d="M4 6h16M4 12h16M4 18h16"/>
        </svg>

        <span>Menu UIN Mart</span>

        <svg class="mart-icon uin-menu-chevron"
             viewBox="0 0 24 24"
             aria-hidden="true">
            <path d="m6 9 6 6 6-6"/>
        </svg>

    </button>

    <div id="martGlobalSidebar">
        @include('components.global-sidebar')
    </div>

</div>

            <div class="mart-content mart-global-content uin-navigation-content">
                @yield('content')
            </div>

        </div>

        @endif


    </main>

    @if(auth()->guest())
    <!-- MODAL AUTENTIKASI -->
    <div class="uin-auth-modal" id="uinAuthModal" aria-hidden="true">

        <div class="uin-auth-modal-overlay" data-auth-close></div>

        <div class="uin-auth-modal-dialog"
             role="dialog"
             aria-modal="true"
             aria-labelledby="uinAuthModalTitle">

            <button type="button"
                    class="uin-auth-modal-close"
                    data-auth-close
                    aria-label="Tutup modal">
                &times;
            </button>

            <!-- MODAL SAMBUTAN -->
<div class="uin-auth-modal-content"
     id="uinWelcomeModalContent"
     hidden>

    <div class="uin-auth-welcome-icon">
        <svg viewBox="0 0 24 24"
             width="42"
             height="42"
             fill="none"
             stroke="currentColor"
             stroke-width="1.8"
             stroke-linecap="round"
             stroke-linejoin="round">
            <rect x="4" y="10" width="16" height="11" rx="2"/>
            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
            <circle cx="12" cy="15.5" r="1"/>
        </svg>
    </div>

    <h2 class="uin-welcome-title">Masuk dulu, yuk!</h2>

    <p class="uin-welcome-description">
        Masuk untuk menambahkan produk ke keranjang
        atau langsung membeli.
    </p>

    <a href="{{ route('login') }}"
    class="uin-welcome-login"> Masuk
    </a>

    <p class="uin-welcome-register">
    Belum punya akun?
    <a href="{{ route('register') }}">
        Daftar
    </a>
</p>

    <button type="button"
            class="uin-welcome-continue"
            data-auth-close>
        Lanjut lihat produk
    </button>

</div>

            <!-- MODAL LOGIN -->
            <div class="uin-auth-modal-content"
                 id="uinLoginModalContent"
                 hidden>

                <span class="um-login-eyebrow">
                    SELAMAT DATANG DI UIN MART
                </span>

                <h2 id="uinAuthModalTitle">Masuk ke Akun</h2>

                <p class="um-login-description">
                    Masuk menggunakan email atau NIM untuk melanjutkan pengalaman belanja Anda.
                </p>

                @include('auth.partials.login-form')

                <p class="um-login-register">
                    Belum punya akun?
                    <button type="button" data-auth-modal="register">
                        Daftar Sekarang
                    </button>
                </p>

            </div>

            <!-- MODAL REGISTER -->
            <div class="uin-auth-modal-content"
                 id="uinRegisterModalContent"
                 hidden>

                <span class="um-login-eyebrow">
                    SELAMAT DATANG DI UIN MART
                </span>

                <h2 id="uinAuthModalTitleRegister">Buat Akun Mahasiswa</h2>

                <p class="um-login-description">
                    Lengkapi data berikut untuk membuat akun UIN Mart.
                </p>

                @include('auth.partials.register-form')

                <p class="um-login-register">
                    Sudah punya akun?
                    <button type="button" data-auth-modal="login">
                        Masuk
                    </button>
                </p>

            </div>

        </div>
       </div>
    @endif

    <!-- FOOTER -->
    <footer class="mart-footer">
        &copy; {{ date('Y') }} UIN Mart &middot; UIN Imam Bonjol Padang
    </footer>


<script src="{{ asset('assets/uin-cart-ajax.js') }}?v=4" defer></script>
<script src="{{ asset('assets/uin-order-ajax.js') }}?v=2" defer></script>


  
    <!-- GLOBAL HEADER SCROLL -->
    <script src="{{ asset('assets/header-scroll.js') }}?v=2" defer></script>

    <!-- AUTH MODAL -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('uinAuthModal');

        if (!modal) return;

        const loginContent = document.getElementById('uinLoginModalContent');
        const registerContent = document.getElementById('uinRegisterModalContent');
        const welcomeContent = document.getElementById('uinWelcomeModalContent');

        function openAuthModal(type) {
    modal.classList.add('is-active');
    modal.setAttribute('aria-hidden', 'false');

    welcomeContent.hidden = type !== 'welcome';
    loginContent.hidden = type !== 'login';
    registerContent.hidden = type !== 'register';

    document.body.classList.add('uin-auth-modal-open');

    const activeContent =
        type === 'login' ? loginContent :
        type === 'register' ? registerContent :
        welcomeContent;

    const firstInput = activeContent.querySelector(
        'input:not([type="hidden"])'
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
</body>
</html>

