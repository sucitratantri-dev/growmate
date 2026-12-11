
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Dashboard') — Growmate Admin
    </title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=7">

    <link rel="stylesheet" href="{{ asset('css/finance.css') }}?v=1">
</head>

<body class="admin-body gm-admin">

    @php

        $pendingSellers = \App\Models\Store::where(
            'status', 'pending'
        )->count();

        $menus = [
            [
                'name' => 'Dashboard',
                'route' => 'admin.dashboard',
                'icon' => 'dashboard',
            ],
            [
                'name' => 'Kelola Pengguna',
                'route' => 'admin.users',
                'icon' => 'users',
            ],
            [
                'name' => 'Pengajuan Seller',
                'route' => 'admin.seller-applications',
                'icon' => 'store',
            ],
            [
                'name' => 'Kelola Kategori', 'route' => 'admin.categories', 'icon' => 'products',
            ],
            ['name'=>'Verifikasi Pembayaran','route'=>'admin.qris','icon'=>'reports'],
            ['name'=>'Retur & Refund','route'=>'admin.returns','icon'=>'store'],
            ['name'=>'Pencairan Seller','route'=>'admin.payouts','icon'=>'reports'],
            [
                'name' => 'Moderasi Journal',
                'route' => 'admin.articles',
                'icon' => 'journal',
            ],
            [
                'name' => 'Laporan Platform',
                'route' => 'admin.reports',
                'icon' => 'reports',
            ],
        ];

    @endphp

    {{-- SIDEBAR --}}

    <aside class="gm-admin-sidebar">

        <div class="gm-admin-brand">

            <img
                src="{{ asset('images/logo-growmate-baru.png') }}"
                alt="Growmate"
            >

        </div>

        <div class="gm-admin-console">

            ADMIN CENTER

        </div>

        <nav class="gm-admin-nav">

            <span class="gm-admin-nav-label">

                MANAGEMENT

            </span>

            @foreach($menus as $menu)

                @if(\Illuminate\Support\Facades\Route::has($menu['route']))

                    <a
                        href="{{ route($menu['route']) }}"
                        class="{{ request()->routeIs($menu['route'], $menu['route'].'.*') ? 'active' : '' }}"
                    >

                        @include(
                            'admin.partials.menu-icon',
                            ['icon' => $menu['icon']]
                        )

                        <span>{{ $menu['name'] }}</span>

                        @if(
                            $menu['icon'] === 'store'
                            && $pendingSellers > 0
                        )

                            <span class="gm-admin-count">

                                {{ $pendingSellers }}

                            </span>

                        @endif

                    </a>

                @else

                    <div class="gm-admin-menu-disabled">

                        @include(
                            'admin.partials.menu-icon',
                            ['icon' => $menu['icon']]
                        )

                        <span>{{ $menu['name'] }}</span>

                        <small>Segera</small>

                    </div>

                @endif

            @endforeach

        </nav>

        <div class="gm-admin-sidebar-bottom">

            <a
                href="{{ route('home') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="gm-admin-website"
            >

                Lihat website ↗

            </a>

            <form
                method="POST"
                action="{{ route('logout') }}"
            >

                @csrf

                <button
                    type="submit"
                    class="gm-admin-logout"
                >

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path d="M10 17l5-5-5-5"/>
                        <path d="M15 12H3"/>
                        <path d="M15 3h6v18h-6"/>

                    </svg>

                    Keluar

                </button>

            </form>

        </div>

    </aside>

    {{-- MAIN CONTENT --}}

    <main class="gm-admin-main">

        <header class="gm-admin-topbar">

            <div>

                <small>
                    GROWMATE MANAGEMENT SYSTEM
                </small>

                <strong>
                    @yield('title', 'Dashboard')
                </strong>

            </div>

            <div class="gm-admin-account">

                <div class="gm-admin-avatar">

                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div>

                    <strong>
                        {{ auth()->user()->name }}
                    </strong>

                    <small>Administrator</small>

                </div>

            </div>

        </header>

        <div class="gm-admin-content">

            @if(session('success'))

                <div class="gm-admin-alert success">

                    {{ session('success') }}

                </div>

            @endif

            @if(session('error'))

                <div class="gm-admin-alert error">

                    {{ session('error') }}

                </div>

            @endif

            @if($errors->any())

                <div class="gm-admin-alert error">

                    @foreach($errors->all() as $error)

                        <p>{{ $error }}</p>

                    @endforeach

                </div>

            @endif

            @yield('content')

        </div>

    </main>

    @stack('scripts')

</body>

</html>
