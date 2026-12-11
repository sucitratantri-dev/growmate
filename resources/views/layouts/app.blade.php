
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f7f6ef">

    <title>@yield('title', 'Growmate') — Grow smarter, grow together</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chat.css') }}?v=1">
    <script src="{{ asset('js/gm-icons.js') }}" defer></script>
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/finance.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/article.css') }}?v=3">
</head>

<body data-role="customer">
    
    {{-- ANNOUNCEMENT --}}
    <div class="announcement">
        <span>✳</span>
        Make everyday a little greener
        <span>·</span>
        Grow with Growmate
    </div>


    {{-- HEADER --}}
    <header class="topbar">

    <a class="brand" href="{{ route('home') }}">
        <img
            src="{{ asset('images/logo-growmate-baru.png') }}"
            alt="GROWMATE"
            class="brand-logo"
        >
    </a>        
    
    <button
            class="mobile-toggle"
            aria-label="Buka menu"
            data-menu-toggle
        >
            <i data-lucide="menu"></i>
        </button>

        {{-- NAVIGASI --}}
        <nav class="desktop-nav" data-mobile-nav>

            <a
                class="{{ request()->routeIs('home') ? 'active' : '' }}"
                href="{{ route('home') }}"
            >
                Beranda
            </a>

            <a
                class="{{ request()->routeIs('shop', 'products.show') ? 'active' : '' }}"
                href="{{ route('shop') }}"
            >
                Belanja
            </a>

            <a
                class="{{ request()->routeIs('starter-kits', 'starter-kits.show') ? 'active' : '' }}"
                href="{{ route('starter-kits') }}"
            >
                Starter Kits
            </a>

            <a
                class="{{ request()->routeIs('articles', 'articles.show') ? 'active' : '' }}"
                href="{{ route('articles') }}"
            >
                Journal
            </a>

        </nav>


        {{-- HEADER ACTIONS --}}
        <div class="top-actions">

        {{-- SHOPPING CART --}}

        @php
            $cartCount = collect(session('cart', []))->sum('quantity');
        @endphp

        <a
            href="{{ route('cart') }}"
            class="icon-link cart-icon-link {{ request()->routeIs('cart') ? 'cart-active' : '' }}"
            aria-label="Keranjang, {{ $cartCount }} produk"
            title="Keranjang belanja"
        >

            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="24"
                height="24"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>

            @if ($cartCount > 0)
                <span class="cart-badge">
                    {{ $cartCount > 99 ? '99+' : $cartCount }}
                </span>
            @endif

        </a>

        {{-- NAVBAR CHAT ICON --}}
        @auth
          @if(in_array(auth()->user()->role,['customer','seller'],true) && auth()->user()->account_status==='active')
            <a href="{{ route('chat.index') }}" class="gm-chat-trigger {{ request()->routeIs('chat.*')?'active':'' }}" aria-label="Pesan saya" title="Pesan saya">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M21 11.5a9 9 0 0 1-13 8L3 21l1.5-5A9 9 0 1 1 21 11.5Z"/></svg>
              <span class="gm-chat-badge" data-chat-badge="customer" data-count-url="{{ route('chat.counts') }}" hidden></span>
            </a>
          @endif
        @endauth

    @auth

        <details class="gm-account-dropdown">

            <summary
                class="gm-account-trigger"
                aria-label="Menu akun"
                title="Menu akun"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                </svg>

            </summary>

            <div class="gm-account-menu">

                <div class="gm-account-user">

                    <div class="gm-account-avatar">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div>

                        <strong>
                            {{ auth()->user()->name }}
                        </strong>

                        <small>
                            {{ ucfirst(auth()->user()->role) }}
                        </small>

                    </div>

                </div>

                @if(in_array(auth()->user()->role,['customer','seller'],true))
                    <a href="{{ route('profile') }}"><i data-lucide="user-round"></i> Profil saya</a>
                    <a href="{{ route('orders') }}"><i data-lucide="package"></i> Pesanan saya</a>
                    @if(auth()->user()->role==='seller')
                        <a href="{{ route('seller.dashboard') }}"><i data-lucide="store"></i> Seller Center</a>
                    @else
                        <a href="{{ route('seller.register') }}"><i data-lucide="store"></i> Buka toko</a>
                    @endif
                @elseif(auth()->user()->role === 'admin')

                    <a href="{{ route('admin.dashboard') }}">
                        Admin Dashboard
                    </a>

                @endif

                <form method="POST"
                    action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="gm-account-logout">

                        <i data-lucide="log-out"></i>

                        Keluar

                    </button>

                </form>

            </div>

        </details>

    @else

        <a href="{{ route('login') }}"
        class="gm-account-trigger"
        aria-label="Masuk ke akun"
        title="Masuk ke akun">

            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.7"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
            </svg>

        </a>

    @endauth

        </div>

    </header>


    {{-- MAIN CONTENT --}}
    <main class="container">

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
            <div class="alert success toast">
                <i data-lucide="check-circle-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if (session('error'))
            <div class="alert error toast">
                <i data-lucide="alert-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDASI FORM --}}
        @if ($errors->any())
            <div class="alert error toast">
                <i data-lucide="alert-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')

    </main>



    {{-- FOOTER --}}
    <footer class="footer">
        <div class="footer-main">

            {{-- BRAND --}}
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}">
                    <img
                        src="{{ asset('images/logo-growmate-baru.png') }}"
                        alt="GROWMATE"
                        class="brand-logo"
                    >
                </a>

                <p>
                    Little things grow into beautiful things.
                    Temani perjalanan berkebunmu, satu tunas
                    dalam satu waktu.
                </p>

                <div class="social-links">
                    <a
                        href="https://www.instagram.com/grow.matee"
                        target="_blank"
                        rel="noopener"
                        aria-label="Instagram"
                    >
                        <i data-lucide="instagram"></i>
                    </a>
                </div>
            </div>

            {{-- BELANJA --}}
            <div class="footer-column">
                <b>Belanja</b>

                <a href="{{ route('shop') }}">Semua produk</a>
                <a href="{{ route('starter-kits') }}">Starter Kits</a>
                <a href="{{ route('cart') }}">Keranjang</a>
            </div>

            {{-- INSPIRASI --}}
            <div class="footer-column">
                <b>Inspirasi</b>

                <a href="{{ route('articles') }}">Artikel & tutorial</a>
                <a href="{{ route('starter-kits') }}">Starter Kits</a>
            </div>

            {{-- KONTAK --}}
            <div class="footer-column footer-contact">
                <b>Say hello</b>

                <p>
                    Punya pertanyaan tentang produk?
                    Hubungi Seller melalui fitur Chat GROWMATE.
                </p>

                <a
                    href="https://www.instagram.com/grow.matee"
                    target="_blank"
                    rel="noopener"
                >
                    @grow.matee
                    <i data-lucide="arrow-up-right"></i>
                </a>
            </div>

        </div>

        {{-- FOOTER BOTTOM --}}
        <div class="footer-bottom">
            <span>
                © {{ date('Y') }} Growmate. Made to grow with you.
            </span>

            <span>
                Rooted in care <b>✿</b>
            </span>
        </div>
    </footer>

    {{-- JAVASCRIPT --}}
    <script
        type="module"
        src="{{ asset('js/app.js') }}"    
    ></script>

    <script src="{{ asset('js/chat-badges.js') }}" defer></script>
    @stack('scripts')

</body>
<script>
    document.addEventListener('click', function (event) {
        document.querySelectorAll('.gm-account-dropdown[open]')
            .forEach(function (dropdown) {
                if (!dropdown.contains(event.target)) {
                    dropdown.open = false;
                }
            });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.gm-account-dropdown[open]')
                .forEach(function (dropdown) {
                    dropdown.open = false;
                    dropdown.querySelector('summary').focus();
                });
        }
    });
</script>
</html>
