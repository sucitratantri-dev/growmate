
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Seller Center') — Growmate
    </title>

    <link rel="stylesheet" href="{{ asset('css/seller.css') }}?v=7">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/chat.css') }}?v=1">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/finance.css') }}?v=1">
</head>

<body class="seller-body" data-role="seller">

    @php
        $sellerStore = auth()->user()->store;

        $menus = [
            [
                'name' => 'Dashboard',
                'route' => 'seller.dashboard',
                'icon' => 'dashboard',
            ],
            [
                'name' => 'Produk Saya',
                'route' => 'seller.products',
                'icon' => 'products',
            ],
            [
                'name' => 'Starter Kits',
                'route' => 'seller.starter-kits.index',
                'icon' => 'kits',
            ],
            [
                'name' => 'Pesanan',
                'route' => 'seller.orders.index',
                'icon' => 'orders',
            ],
            ['name'=>'Chat Pelanggan','route'=>'seller.chat.index','icon'=>'chat'],
            [
                'name' => 'Journal',
                'route' => 'seller.articles.index',
                'icon' => 'journal',
            ],
            [
                'name' => 'Informasi Toko',
                'route' => 'seller.store',
                'icon' => 'store',
            ],
            [
                'name' => 'Keuangan Toko', 'route' => 'seller.finance', 'icon' => 'statistics',
            ],
            [
                'name' => 'Statistik Penjualan',
                'route' => 'seller.statistics',
                'icon' => 'statistics',
            ],
        ];
    @endphp

    {{-- SIDEBAR --}}

    <aside class="seller-sidebar">

        <a class="gm-seller-brand"
           href="{{ route('seller.dashboard') }}">

            <img
                src="{{ asset('images/logo-growmate-baru.png') }}"
                alt="Growmate"
            >

        </a>

        <div class="gm-seller-console">
            SELLER CENTER
        </div>

        {{-- STORE PROFILE --}}

        <div class="gm-seller-store-profile">

            <div class="gm-seller-store-avatar">
                {{ mb_strtoupper(mb_substr(
                    $sellerStore?->store_name ?? auth()->user()->name,
                    0,
                    1
                )) }}
            </div>

            <div class="gm-seller-store-name">

                <strong>
                    {{ $sellerStore?->store_name ?? 'Toko saya' }}
                </strong>

                @if($sellerStore?->status === 'approved' &&
                    $sellerStore?->operational_status === 'active')

                    <small class="store-active">
                        ● Toko aktif
                    </small>

                @else

                    <small class="store-inactive">
                        ● Toko belum aktif
                    </small>

                @endif

            </div>

        </div>

        <span class="gm-seller-nav-label">
            MANAGEMENT
        </span>

        {{-- NAVIGATION --}}

        <nav class="seller-nav">

            @foreach($menus as $menu)

                @if(\Illuminate\Support\Facades\Route::has($menu['route']))

                    <a
                        href="{{ route($menu['route']) }}"
                        class="{{ request()->routeIs(
                            $menu['route'],
                            $menu['route'].'.*',
                            str_replace('.index', '', $menu['route']).'.*'
                        ) ? 'active' : '' }}"
                    >

                        @include('seller.partials.menu-icon', [
                            'icon' => $menu['icon']
                        ])

                        <span>{{ $menu['name'] }}</span>
                        @if($menu['icon'] === 'chat')<b class="gm-seller-chat-badge" data-chat-badge="seller" data-count-url="{{ route('chat.counts') }}" hidden></b>@endif

                    </a>

                @else

                    <div class="gm-seller-disabled">

                        @include('seller.partials.menu-icon', [
                            'icon' => $menu['icon']
                        ])

                        <span>{{ $menu['name'] }}</span>

                        <small>Segera</small>

                    </div>

                @endif

            @endforeach

        </nav>

        {{-- BOTTOM MENU --}}

        <div class="seller-sidebar-bottom">
            @if($sellerStore && $sellerStore->isOperational())
                <a href="{{ route('stores.show', $sellerStore->slug) }}">↗ Lihat toko saya</a>
            @endif

            <a href="{{ route('home') }}">

                @include('seller.partials.menu-icon', [
                    'icon' => 'home'
                ])

                <span>Lihat website</span>

            </a>

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit" class="link-button">

                    @include('seller.partials.menu-icon', [
                        'icon' => 'logout'
                    ])

                    <span>Keluar</span>

                </button>

            </form>

        </div>

    </aside>

    {{-- MAIN AREA --}}

    <main class="seller-main">

        <header class="seller-topbar">

            <div class="gm-seller-topbar-title">

                <small>GROWMATE WORKSPACE</small>

                <strong>
                    @yield('title', 'Dashboard')
                </strong>

            </div>

            <div class="gm-seller-account">

                <div class="gm-seller-account-avatar">

                    {{ mb_strtoupper(
                        mb_substr(auth()->user()->name, 0, 1)
                    ) }}

                </div>

                <div>

                    <strong>
                        {{ auth()->user()->name }}
                    </strong>

                    <small>Growmate Seller</small>

                </div>

            </div>

        </header>

        <div class="seller-content">

            @if(session('success'))

                <div class="gm-seller-alert success">
                    {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div class="gm-seller-alert error">
                    {{ session('error') }}
                </div>

            @endif

            @if($errors->any())

                <div class="gm-seller-alert error">

                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach

                </div>

            @endif

            @if($sellerStore?->operational_status === 'inactive')
                <div class="gm-seller-alert error">Toko nonaktif: {{ $sellerStore->deactivation_reason }}. Pesanan lama tetap dapat diproses. Buka Informasi Toko untuk meminta aktivasi ulang.</div>
            @elseif($sellerStore && !$sellerStore->first_product_uploaded_at && ($sellerStore->first_warning_at || $sellerStore->final_warning_at))
                <div class="gm-seller-alert error">{{ $sellerStore->final_warning_at ? 'Peringatan terakhir' : 'Peringatan pertama' }}: segera unggah produk pertama agar toko tetap aktif.</div>
            @elseif($sellerStore?->inactivity_warning_at && (!$sellerStore->last_activity_at || $sellerStore->last_activity_at->lte($sellerStore->inactivity_warning_at)))
                <div class="gm-seller-alert error">Peringatan: lakukan aktivitas pengelolaan toko agar toko tetap aktif.</div>
            @endif
            @yield('content')

        </div>

    </main>

    <script src="{{ asset('js/chat-badges.js') }}" defer></script>
    @stack('scripts')

</body>

</html>
