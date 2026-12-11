
@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="breadcrumbs">
        <a href="{{ route('home') }}">Beranda</a>
        <i data-lucide="chevron-right"></i>

        <a href="{{ route('shop') }}">Shop</a>
        <i data-lucide="chevron-right"></i>

        <span>{{ $product->name }}</span>
    </div>

    <section class="product-detail-page">
        <div class="detail-gallery">
            <div class="detail-main-image">
                <img
                    src="{{ $product->image ? \App\Services\PublicMedia::url($product->image) : 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1200&q=90' }}"
                    alt="{{ $product->name }}"
                >
            </div>

            <div class="detail-image-note">
                <i data-lucide="leaf"></i>
                A little green goes a long way
            </div>
        </div>

        <div class="detail-copy">
            <span class="eyebrow">
                {{ $product->category?->name }}
            </span>

            <h1>{{ $product->name }}</h1>

            <div class="detail-price">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>

            <p>{{ $product->description }}</p>

            <div class="stock-line">
                <span class="stock-pulse"></span>

                {{ $product->stock ? 'Tersedia · ' . $product->stock . ' stok' : 'Stok sedang habis' }}
            </div>

            <div class="spec-grid">
                <div>
                    <i data-lucide="gauge"></i>
                    <small>Tingkat kesulitan</small>
                    <b>{{ $product->difficulty ?? '—' }}</b>
                </div>

                <div>
                    <i data-lucide="sun"></i>
                    <small>Cahaya</small>
                    <b>{{ $product->sunlight ?? '—' }}</b>
                </div>

                <div>
                    <i data-lucide="droplets"></i>
                    <small>Kebutuhan air</small>
                    <b>{{ $product->water_needs ?? '—' }}</b>
                </div>

                <div>
                    <i data-lucide="calendar-days"></i>
                    <small>Estimasi panen</small>
                    <b>
                        {{ $product->harvest_days ? $product->harvest_days . ' hari' : '—' }}
                    </b>
                </div>
            </div>

            @php($canBuy=$product->store?->isOperational() && $product->stock>0 && (!auth()->check() || (int)$product->store->user_id!==(int)auth()->id()))
            @if(!$product->store_id)<p class="gm-shop-notice">Produk belum tersedia untuk dibeli karena belum terhubung ke toko.</p>@elseif(auth()->check() && (int)$product->store?->user_id===(int)auth()->id())<p class="gm-shop-notice">Ini produk tokomu sendiri. Kelola melalui Seller Center.</p>@endif
            <div class="detail-actions">
                <form method="post" action="{{ route('cart.add', $product) }}" class="detail-buy-form" data-quantity-form>
                    @csrf

                    <label>Jumlah</label>

                    <div class="quantity-control">
                        <button type="button" data-qty-minus aria-label="Kurangi jumlah">−</button>

                        <input
                            type="number"
                            name="quantity"
                            min="1"
                            max="{{ max(1,$product->stock) }}"
                            value="1"
                            data-qty-input
                        >

                        <button type="button" data-qty-plus aria-label="Tambah jumlah">+</button>
                    </div>

                    <button class="btn detail-add" @disabled(!$canBuy)>
                        Tambah ke keranjang
                        <i data-lucide="shopping-bag"></i>
                    </button>
                </form>

                <form
                    method="POST"
                    action="{{ route('checkout.buy-now', $product) }}"
                    class="buy-now-form"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="quantity"
                        value="1"
                        data-buy-now-quantity
                    >

                    <button
                        type="submit"
                        class="btn detail-buy-now"
                        @disabled(!$canBuy)
                    >
                        Beli Sekarang
                        <i data-lucide="arrow-up-right"></i>
                    </button>
                </form>

                @if($product->store?->isOperational() && (int)$product->store->user_id !== (int)auth()->id())
                    @include('chat.start-button',['action'=>route('chat.start',$product),'label'=>'Chat Seller'])
                @endif
            </div>

            <div class="detail-assurance">
                <span>
                    <i data-lucide="package-check"></i>
                    Dikemas dengan aman
                </span>

                <span>
                    <i data-lucide="message-circle"></i>
                    Konsultasi dengan Seller
                </span>
            </div>
        </div>
    </section>


    @if($product->store)
        <section class="product-store-section">
            <div class="product-store-card">
                <div class="store-icon">
                    <i data-lucide="store"></i>
                </div>

                <div class="store-information">
                    <small>DIJUAL OLEH</small>

                    <h3>{{ $product->store->store_name }}</h3>
                    <a href="{{ route('stores.show',$product->store->slug) }}">Lihat toko →</a>

                    <p>
                        {{ $product->store->description ?: 'Selamat datang di toko kami. Temukan berbagai kebutuhan berkebun pilihan.' }}
                    </p>

                    @if($product->store->address)
                        <span>
                            <i data-lucide="map-pin"></i>
                            {{ $product->store->address }}
                        </span>
                    @endif
                </div>
            </div>
        </section>
    @endif

@endsection
