
@extends('seller.layout')

@section('title', 'Dashboard')

@section('content')

<section class="seller-dashboard">

    {{-- ==================================
         RINGKASAN TOKO
    ================================== --}}

    <section class="seller-section">

        <div class="seller-section-head">

            <h2>Ringkasan toko</h2>

            <small style="color: #84917f;">
                {{ now()->locale('id')->translatedFormat('d F Y') }}
            </small>

        </div>

        <p class="gm-seller-welcome">

            Selamat datang, {{ auth()->user()->name }}!
            Pantau perkembangan tokomu hari ini.

        </p>

        <div class="seller-summary-grid">

            <div class="seller-summary-card">

                <strong>
                    {{ $stats['products'] ?? 0 }}
                </strong>

                <span>Produk</span>

                <small>Produk terdaftar</small>

            </div>

            <div class="seller-summary-card">

                <strong>
                    {{ $stats['sold'] ?? 0 }}
                </strong>

                <span>Terjual</span>

                <small>Unit produk terjual</small>

            </div>

            <div class="seller-summary-card">

                <strong>
                    {{ $stats['orders'] ?? 0 }}
                </strong>

                <span>Pesanan</span>

                <small>Pesanan yang telah dibayar</small>

            </div>

            <div class="seller-summary-card">

                <strong>
                    Rp{{ number_format(
                        $stats['revenue'] ?? 0,
                        0, ',', '.'
                    ) }}
                </strong>

                <span>Penjualan produk</span>

                <small>Sebelum potongan komisi</small>

            </div>

        </div>

    </section>

    {{-- ==================================
         KATEGORI PRODUK
    ================================== --}}

    <section class="seller-section">

        <div class="seller-section-head">

            <h2>Kategori</h2>

            @if(Route::has('seller.products'))

                <a href="{{ route('seller.products') }}">
                    Lihat semua →
                </a>

            @endif

        </div>

        <div class="seller-category-row">

            @forelse(($categories ?? collect()) as $category)

                @php
                    $categoryName = $category->name;
                    $categoryLower = strtolower($categoryName);

                    $categoryIcon = match(true) {
                        str_contains($categoryLower, 'bibit') => '🌱',
                        str_contains($categoryLower, 'benih') => '🌱',
                        str_contains($categoryLower, 'media') => '🟫',
                        str_contains($categoryLower, 'pot') => '🪴',
                        str_contains($categoryLower, 'pupuk') => '🌿',
                        str_contains($categoryLower, 'alat') => '✂️',
                        default => '🍃',
                    };
                @endphp

                <a class="seller-category-card" href="{{ route('seller.products', ['category'=>$category->id]) }}">

                    <div class="seller-category-icon">
                        @if($category->image)<img src="{{ \App\Services\PublicMedia::url($category->image) }}" alt="" style="width:42px;height:42px;object-fit:cover;border-radius:8px">@else{{ $categoryIcon }}@endif
                    </div>

                    <strong>{{ $categoryName }}</strong>

                    <small>
                        {{ $category->products_count ?? 0 }} produk
                    </small>

                </a>

            @empty

                <div class="seller-empty-inline">
                    Belum ada kategori produk di tokomu.
                </div>

            @endforelse

        </div>

    </section>

    {{-- ==================================
         PRODUK TOKO
    ================================== --}}

    <section class="seller-section">

        <div class="seller-section-head">

            <h2>Produk toko</h2>

            @if(Route::has('seller.products'))

                <a href="{{ route('seller.products') }}">
                    Lihat semua →
                </a>

            @endif

        </div>

        <div class="seller-product-grid">

            @forelse(($products ?? collect()) as $product)

                <article class="seller-product-card">

                    <div class="seller-product-image">

                        @php
                            $imageUrl = \App\Services\PublicMedia::url($product->image);
                        @endphp

                        @if($imageUrl)

                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                onerror="this.hidden=true;this.nextElementSibling.hidden=false;"
                            >

                            <span
                                hidden
                                class="seller-product-placeholder"
                            >
                                🌿
                            </span>

                        @else

                            <span class="seller-product-placeholder">
                                🌿
                            </span>

                        @endif

                    </div>

                    <div class="seller-product-body">

                        <strong>{{ $product->name }}</strong>

                        <small>
                            {{ $product->category?->name ?? 'Produk Growmate' }}
                        </small>

                        <div class="seller-product-meta">

                            <span>
                                Rp{{ number_format(
                                    $product->price,
                                    0, ',', '.'
                                ) }}
                            </span>

                            <span>
                                Stok: {{ $product->stock }}
                            </span>

                        </div>

                    </div>

                </article>

            @empty

                <div class="seller-empty-state">

                    <span class="seller-empty-icon">🪴</span>

                    <h3>Belum ada produk di tokomu</h3>

                    <p>
                        Mulai tumbuhkan bisnismu dengan
                        menambahkan produk pertama.
                    </p>

                    @if(Route::has('seller.products.create') && $store->isOperational())

                        <a
                            href="{{ route('seller.products.create') }}"
                            class="seller-primary-link"
                        >
                            + Tambah produk
                        </a>

                    @endif

                </div>

            @endforelse

        </div>

    </section>

    {{-- ==================================
         TOP ITEM DAN LAST ORDER
    ================================== --}}

    <div class="seller-dashboard-grid">

        {{-- TOP ITEM --}}

        <section class="seller-panel">

            <div class="seller-section-head">

                <h2>Top item</h2>

                <small style="color: #84917f;">
                    Produk terlaris
                </small>

            </div>

            <div class="seller-top-grid">

                @forelse(($topProducts ?? collect()) as $item)

                    <div class="seller-top-card">

                        <div class="seller-top-rank">

                            #{{ $loop->iteration }}

                        </div>

                        <div class="seller-top-illustration">
                            @if($item->product?->image)
                                <img src="{{ \App\Services\PublicMedia::url($item->product->image) }}" alt="{{ $item->product_name }}" loading="lazy" style="width:100%;height:85px;object-fit:cover;border-radius:8px">
                            @else 🌿 @endif
                        </div>

                        <div class="seller-top-body">

                            <strong>
                                {{ $item->product_name }}
                            </strong>

                            <small>
                                {{ $item->total_qty }} terjual
                            </small>

                        </div>

                    </div>

                @empty

                    <div class="seller-empty-state">

                        <span class="seller-empty-icon">🏆</span>

                        <h3>Belum ada produk terlaris</h3>

                        <p>
                            Produk terlaris akan muncul
                            setelah terdapat penjualan.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

        {{-- LAST ORDER --}}

        <section class="seller-panel">

            <div class="seller-section-head">

                <h2>Last order</h2>

                @if(Route::has('seller.orders.index'))

                    <a href="{{ route('seller.orders.index') }}">
                        Lihat semua →
                    </a>

                @endif

            </div>

            <div class="seller-last-order-list">

                @forelse(($latestOrders ?? collect()) as $order)

                    <div class="seller-order-item">

                        <div class="seller-order-icon">
                            📦
                        </div>

                        <div class="seller-order-details">

                            <strong>
                                <a href="{{ route('seller.orders.show',$order) }}">{{ $order->order_number }}</a>
                            </strong>

                            <small>

                                {{ $order->created_at->format('d/m/Y') }}

                            </small>

                        </div>

                        <div class="seller-order-value">

                            <strong>

                                Rp{{ number_format(
                                    $order->subtotal,
                                    0, ',', '.'
                                ) }}

                            </strong>

                            <span class="seller-badge {{ $order->status }}">

                                @switch($order->status)

                                    @case('processing')
                                        Diproses
                                        @break

                                    @case('shipped')
                                        Dikirim
                                        @break

                                    @case('completed')
                                        Selesai
                                        @break

                                    @default
                                        {{ ucfirst(str_replace(
                                            '_', ' ', $order->status
                                        )) }}

                                @endswitch

                            </span>

                        </div>

                    </div>

                @empty

                    <div class="seller-empty-state">

                        <span class="seller-empty-icon">📦</span>

                        <h3>Belum ada pesanan</h3>

                        <p>
                            Pesanan terbaru tokomu
                            akan muncul di sini.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

    </div>

</section>

@endsection
