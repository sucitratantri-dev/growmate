
@extends('layouts.app')

@section('title', 'Shop kebutuhan berkebun')

@section('content')
    <section class="page-hero page-hero-shop">
        <span class="eyebrow">GROW YOUR SPACE</span>

        <h1>
            Find your next<br>
            <em>favorite green thing.</em>
        </h1>

        <p>
            Pilih bibit dan perlengkapan yang sesuai dengan ruang,
            waktu, dan cerita tumbuhmu.
        </p>

        <div class="page-hero-deco">
            <i data-lucide="flower-2"></i>
            <span>CURATED WITH CARE</span>
        </div>
    </section>

    <section class="shop-content">
        <form class="shop-toolbar" method="get">
            <label class="search-field">
                <i data-lucide="search"></i>

                <input
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari produk atau nama toko..."
                >
            </label>

            <select name="category" aria-label="Filter kategori">
                <option value="">Semua kategori</option>

                @foreach($categories as $c)
                    <option
                        value="{{ $c->id }}"
                        @selected(request('category') == $c->id)
                    >
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>

            <select name="sort" aria-label="Urutkan produk">
                <option value="">Terbaru</option>

                <option
                    value="price_asc"
                    @selected(request('sort') === 'price_asc')
                >
                    Harga terendah
                </option>

                <option
                    value="price_desc"
                    @selected(request('sort') === 'price_desc')
                >
                    Harga tertinggi
                </option>
            </select>

            <label class="gm-shop-stock"><input type="checkbox" name="available" value="1" @checked(request()->boolean('available'))> Stok tersedia</label>
            <button class="btn">
                Terapkan
                <i data-lucide="sliders-horizontal"></i>
            </button>
            <a class="gm-shop-reset" href="{{ route('shop') }}">Reset</a>
        </form>

        <div class="shop-result-head">
            <span>
                <b>{{ $products->total() }}</b>
                produk pilihan
            </span>

            <span>
                Made for little green moments
                <i data-lucide="sparkles"></i>
            </span>
        </div>

        <div class="product-grid">
            @forelse($products as $p)
                @php
                    $photo = $p->image
                        ? \App\Services\PublicMedia::url($p->image)
                        : 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=900&q=85';
                @endphp

                <article class="product-card reveal">
                    <a
                        class="product-card-link"
                        href="{{ route('products.show', $p->slug) }}"
                    >
                        <div class="product-image">
                            <img
                                src="{{ $photo }}"
                                alt="{{ $p->name }}"
                                loading="lazy"
                            >

                            <span class="image-tag">
                                {{ $p->stock ? 'READY TO GROW' : 'SOLD OUT' }}
                            </span>

                            <span class="quick-view">
                                <i data-lucide="arrow-up-right"></i>
                            </span>
                        </div>

                        <div class="product-info">
                            <small>{{ $p->category?->name }}</small>
                            <small class="gm-shop-store">{{ $p->store?->store_name ?? 'Toko belum tersedia' }}</small>

                            <h3>{{ $p->name }}</h3>

                            <b>
                                Rp {{ number_format($p->price, 0, ',', '.') }}
                            </b>

                            <small>
                                {{ $p->stock ? 'Stok tersedia: ' . $p->stock : 'Stok habis' }}
                            </small>
                        </div>
                    </a>

                    <form method="post" action="{{ route('cart.add', $p) }}">
                        @csrf

                        <button
                            class="add-button"
                            @disabled(!$p->stock || !$p->store_id || (auth()->check() && (int)$p->store?->user_id===(int)auth()->id()))
                        >
                            {{ !$p->store_id ? 'Toko belum tersedia' : ((auth()->check() && (int)$p->store?->user_id===(int)auth()->id()) ? 'Produk toko sendiri' : 'Tambah ke keranjang') }}
                            <i data-lucide="plus"></i>
                        </button>
                    </form>
                </article>
            @empty
                <div class="empty-state">
                    <i data-lucide="flower-2"></i>

                    <h2>Belum ada produk yang cocok</h2>

                    <p>
                        Coba kata pencarian atau kategori lainnya.
                    </p>

                    <a class="btn" href="{{ route('shop') }}">
                        Lihat semua produk
                    </a>
                </div>
            @endforelse
        </div>

        <div class="pagination">
            {{ $products->links() }}
        </div>
    </section>
@endsection
