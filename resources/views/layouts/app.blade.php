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
        href="{{ asset('assets/uin-modern-reference.css') }}?v=65">

    <!-- CSS AUTH -->
    <link rel="stylesheet"
        href="{{ asset('assets/uin-login.css') }}?v=12">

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
<link rel="stylesheet" href="{{ asset('assets/uin-responsive.css') }}?v=21">

@vite('resources/js/app.js')

</head>

<body class="mart-body" data-cart-add-url="{{ route('cart.add') }}">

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


            @auth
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

            <!-- MENU PENGUNJUNG -->
            <nav class="mart-header-right"
                aria-label="Navigasi pengunjung">

                <a class="mart-greeting"
                    href="{{ route('profile.edit') }}"
                    style="text-decoration:none;color:inherit;">
                    Profil
                </a>

                <a class="mart-greeting"
                    href="{{ route('login') }}"
                    style="text-decoration:none;color:inherit;">
                    Masuk
                </a>

                <a class="mart-greeting"
                    href="{{ route('register') }}"
                    style="text-decoration:none;color:inherit;">
                    Daftar
                </a>
            </nav>

            @endauth


        </div>
    </header>

    <!-- KONTEN WEBSITE -->
    <main class="mart-page" id="main-content">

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

    <!-- FOOTER -->
    <footer class="mart-footer">
        © {{ date('Y') }} UIN Mart · UIN Imam Bonjol Padang
    </footer>

    @stack('scripts')


<script src="{{ asset('assets/uin-cart-ajax.js') }}?v=4" defer></script>



    <!-- GLOBAL HEADER SCROLL -->
    <script src="{{ asset('assets/header-scroll.js') }}?v=2" defer></script>


</body>

</html>
