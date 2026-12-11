
@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

@php

    $customerCount = \App\Models\User::where(
        'role', 'customer'
    )->count();

    $sellerCount = \App\Models\User::where(
        'role', 'seller'
    )->count();

    $orderCount = \App\Models\Order::count();

    $pendingCount = \App\Models\Store::where(
        'status', 'pending'
    )->count();

    $paidSales = \App\Models\Order::where(
        'payment_status', 'paid'
    )->sum('subtotal');

    $recentOrders = \App\Models\PlatformCommission::latest()
        ->take(5)
        ->get();

    $statusLabels = [
        'pending' => 'Menunggu pembayaran',
        'pending_payment' => 'Menunggu pembayaran',
        'payment_setup_failed' => 'Pembayaran bermasalah',
        'paid' => 'Sudah dibayar',
        'processing' => 'Diproses',
        'shipped' => 'Dalam pengiriman',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'disputed' => 'Kendala pengiriman',
        'refunded' => 'Dana dikembalikan',
    ];

    $commissionRevenue =
    \App\Models\PlatformCommission::where(
        'status',
        'earned'
    )->sum('commission_amount');

@endphp

<section class="gm-dashboard">

    {{-- WELCOME SECTION --}}

    <div class="gm-dash-welcome">

        <div>

            <span class="eyebrow">
                MONITOR YOUR GROWTH
            </span>

            <h1>Selamat datang, Admin.</h1>

            <p>
                Pantau aktivitas dan perkembangan
                platform Growmate dalam satu tempat.
            </p>

        </div>

        <div class="gm-dash-date">

            {{ now()->locale('id')->translatedFormat('l, d F Y') }}

        </div>

    </div>

    {{-- STATISTICS --}}

    <div class="gm-dash-stats">

        <article class="gm-dash-stat">

            <div class="gm-dash-stat-icon">

                @include(
                    'admin.partials.menu-icon',
                    ['icon' => 'users']
                )

            </div>

            <span>Total Customer</span>

            <strong>{{ number_format($customerCount, 0, ',', '.') }}</strong>

            <small>Pengguna dengan role Customer</small>

        </article>

        <article class="gm-dash-stat">

            <div class="gm-dash-stat-icon">

                @include(
                    'admin.partials.menu-icon',
                    ['icon' => 'store']
                )

            </div>

            <span>Total Seller</span>

            <strong>{{ number_format($sellerCount, 0, ',', '.') }}</strong>

            <small>Pengguna dengan role Seller</small>

        </article>

        <article class="gm-dash-stat">

            <div class="gm-dash-stat-icon">

                @include(
                    'admin.partials.menu-icon',
                    ['icon' => 'dashboard']
                )

            </div>

            <span>Total pesanan</span>

            <strong>{{ number_format($orderCount, 0, ',', '.') }}</strong>

            <small>Seluruh transaksi marketplace</small>

        </article>

        <article class="gm-dash-stat">

            <div class="gm-dash-stat-icon">

                @include(
                    'admin.partials.menu-icon',
                    ['icon' => 'reports']
                )

            </div>

            <span>Pendapatan komisi</span>

                <strong>

                    Rp{{ number_format(
                        $commissionRevenue,
                        0, ',', '.'
                    ) }}

                </strong>

                <small>
                    Komisi dari pesanan selesai
                </small>
        </article>

    </div>

    {{-- SELLER APPLICATION NOTICE --}}

    <div class="gm-dash-middle">

        <section class="gm-dash-application">

            <div>

                <span class="eyebrow">
                    SELLER VERIFICATION
                </span>

                <h2>Pengajuan Seller</h2>

                <p>
                    Terdapat {{ $pendingCount }} pengajuan
                    yang menunggu pemeriksaan.
                </p>

                <a
                    href="{{ route('admin.seller-applications') }}"
                    class="gm-dash-button"
                >

                    Periksa pengajuan →

                </a>

            </div>

            <div class="gm-dash-pending-number">

                <strong>{{ $pendingCount }}</strong>

                <span>Menunggu</span>

            </div>

        </section>

        <section class="gm-dash-sales">

            <span class="eyebrow">
                MARKETPLACE PERFORMANCE
            </span>

            <h2>Nilai penjualan dibayar</h2>

            <strong>

                Rp {{ number_format(
                    $paidSales,
                    0, ',', '.'
                ) }}

            </strong>

            <p>
                Subtotal produk dari transaksi yang telah dibayar.
                Belum dikurangi refund dan biaya lainnya.
            </p>

        </section>

    </div>

    {{-- RECENT TRANSACTIONS --}}

    <section class="gm-dash-card">

        <div class="gm-dash-card-head">

            <div>

                <h2>Catatan komisi terbaru</h2>

                <p>
                    Pantau pendapatan platform dari produk yang terjual.
                </p>

            </div>

            @if(\Illuminate\Support\Facades\Route::has('admin.reports'))

                <a href="{{ route('admin.reports') }}"
                   class="gm-dash-link">

                    Lihat laporan →

                </a>

            @endif

        </div>

        <div class="gm-dash-table-wrap">

            <table class="gm-dash-table">

                <thead>

                    <tr>
                        <th>Produk dan toko</th>
                        <th>Tanggal</th>
                        <th>Komisi platform</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($recentOrders as $order)

                        <tr>

                            <td>

                                <strong>
                                    {{ $order->product_name }}<br><small>{{ $order->store_name }}</small>
                                </strong>

                            </td>

                            <td>

                                {{ $order->created_at->format('d/m/Y') }}

                            </td>

                            <td>

                                Rp {{ number_format(
                                    $order->commission_amount,
                                    0, ',', '.'
                                ) }}

                            </td>

                            <td>

                                <span class="gm-dash-status {{ $order->status }}">

                                    {{ ['pending'=>'Tertunda','earned'=>'Diakui','held'=>'Ditahan','reversed'=>'Dibatalkan'][$order->status] ?? $order->status }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4"
                                class="gm-dash-empty">

                                Belum ada catatan komisi.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <div class="gm-dash-bottom">

        GROWMATE ADMIN CENTER · Growing together.

    </div>

</section>

@endsection
