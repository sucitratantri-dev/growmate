
@extends('layouts.app')

@section('title', 'Growmate — Grow smarter, grow together')

@section('content')
    @php($heroImageExt = collect(['jpg', 'jpeg', 'png', 'webp'])->first(fn($ext) => file_exists(public_path('images/growmate-hero.'.$ext))))

    <section class="hero reveal">
        <div class="hero-copy">
            <span class="eyebrow">
                ✳ A LITTLE GREEN GOES A LONG WAY
            </span>

            <h1>
                Bring nature<br>
                <em>closer to home.</em>
            </h1>

            <p>
                Temukan bibit, perlengkapan, dan inspirasi untuk menghadirkan
                kehidupan di setiap sudut ruangmu.
            </p>

            <div class="actions">
                <a class="btn" href="{{ route('shop') }}">
                    Jelajahi produk
                    <i data-lucide="arrow-up-right"></i>
                </a>

                <a class="btn btn-outline" href="{{ route('starter-kits') }}">
                    Temukan Starter Kits
                    <i data-lucide="leaf"></i>
                </a>
            </div>

            <div class="hero-proof">
                <span>
                    <i data-lucide="sprout"></i>
                    Mulai dari satu tunas
                </span>

                <span>
                    <i data-lucide="heart"></i>
                    Grow with joy
                </span>
            </div>
        </div>

        <div class="hero-art">
            <div
                class="hero-photo"
                style="background-image: linear-gradient(0deg, #1c352a66, transparent 45%), url('{{ asset('images/growmate-hero.webp.jpeg') }}')"
            >
                <div class="photo-caption">
                    A slower, greener kind of living
                    <span>✳</span>
                </div>
            </div>

            <div class="floating-note">
                <span>✿</span>

                <div>
                    <b>Grow a little every day</b>
                    <small>Your garden starts here.</small>
                </div>
            </div>

            <div class="hero-stamp">
                GROW<br>
                <em>with joy</em> ✿
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <span class="eyebrow">SHOP BY CATEGORY</span>
                <h2>Find your green thing.</h2>
            </div>

            <a class="text-arrow" href="{{ route('shop') }}">
                Lihat semua produk
                <i data-lucide="arrow-up-right"></i>
            </a>
        </div>

        <div class="category-grid">
            @foreach($categories as $c)
                <a
                    class="category-card reveal"
                    href="{{ route('shop', ['category' => $c->id]) }}"
                >
                    <span class="category-icon">
                        @if($c->image)<img src="{{ \App\Services\PublicMedia::url($c->image) }}" alt="" style="width:42px;height:42px;object-fit:cover;border-radius:8px">@else
                        <i data-lucide="{{ str_contains(strtolower($c->name), 'bunga') ? 'flower-2' : (str_contains(strtolower($c->name), 'pot') ? 'flower-pot' : 'sprout') }}"></i>@endif
                    </span>

                    <b>{{ $c->name }}</b>

                    <small>{{ $c->products_count }} pilihan</small>
                </a>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <span class="eyebrow">THE GROWMATE EDIT</span>
                <h2>Little favorites, big joy.</h2>
            </div>

            <a class="text-arrow" href="{{ route('shop') }}">
                Shop all
                <i data-lucide="arrow-up-right"></i>
            </a>
        </div>

        <div class="product-grid">
            @foreach($products as $p)
                <article class="product-card reveal">
                    <a href="{{ route('products.show', $p->slug) }}">
                        <div class="product-image">
                            @if($p->image)
                                <img
                                    src="{{ \App\Services\PublicMedia::url($p->image) }}"
                                    alt="{{ $p->name }}"
                                >
                            @else
                                <span>✿</span>
                            @endif
                        </div>

                        <div class="product-info">
                            <small>{{ $p->category?->name }}</small><small class="gm-shop-store">{{ $p->store?->store_name ?? 'Toko belum tersedia' }}</small>

                            <h3>{{ $p->name }}</h3>

                            <b>
                                Rp {{ number_format($p->price, 0, ',', '.') }}
                            </b>

                            <small>
                                {{ $p->stock ? 'Ready to grow' : 'Stok habis' }}
                            </small>
                        </div>
                    </a>

                    <form method="post" action="{{ route('cart.add', $p) }}">
                        @csrf

                        <button class="btn btn-block" @disabled(!$p->stock || !$p->store_id || (auth()->check() && (int)$p->store?->user_id===(int)auth()->id()))>
                            Tambah ke keranjang
                            <i data-lucide="plus"></i>
                        </button>
                    </form>
                </article>
            @endforeach
        </div>
    </section>

    <section class="starter-promo reveal">
        <div class="promo-content">
            <span class="eyebrow">A GOOD PLACE TO START</span>

            <h2>
                Your first garden,<br>
                made a little easier.
            </h2>

            <p>
                Starter kits pilihan untuk sayur, bunga, balkon, dan pemula.
                Tinggal pilih perjalanan tumbuhmu.
            </p>

            <a class="btn btn-light" href="{{ route('starter-kits') }}">
                Explore Starter Kits
                <i data-lucide="arrow-up-right"></i>
            </a>
        </div>

        <div class="promo-image">
            <img
                src="{{ asset('images/growmate-hero2.webp.jpeg') }}"
                alt="Growmate gardening starter kit"
            >
        </div>
    </section>


    {{-- SELLER INVITATION --}}
    <section class="seller-invitation reveal">
        <div class="seller-invitation-content">
            <span class="eyebrow">GROW WITH GROWMATE</span>

            <h2>
                Punya produk berkebun<br>
                untuk dibagikan?
            </h2>

            <p>
                Bergabunglah bersama Growmate dan mulai kembangkan
                tokomu. Jangkau lebih banyak pecinta tanaman dan
                bagikan produk terbaikmu kepada mereka.
            </p>

            @auth
                @if(auth()->user()->role === 'seller')
                    <a class="btn seller-invitation-btn"
                       href="{{ route('seller.dashboard') }}">
                        Buka Seller Center
                        <i data-lucide="arrow-up-right"></i>
                    </a>
                @elseif(auth()->user()->role === 'customer')
                    @if(auth()->user()->store)
                        <a class="btn seller-invitation-btn"
                           href="{{ route('seller.application.status') }}">
                            Lihat Status Pengajuan
                            <i data-lucide="arrow-up-right"></i>
                        </a>
                    @else
                        <a class="btn seller-invitation-btn"
                           href="{{ route('seller.register') }}">
                            Daftar Menjadi Seller
                            <i data-lucide="arrow-up-right"></i>
                        </a>
                    @endif
                    
                @endif

                @else
                    <a class="btn seller-invitation-btn"
                    href="{{ route('seller.register') }}">
                        Mulai Menjadi Seller
                        <i data-lucide="arrow-up-right"></i>
                    </a>
                @endauth        
            </div>


        <div class="seller-invitation-art">
            <img
                src="{{ asset('images/seller-promo.jpeg') }}"
                alt="Grow your little business - Growmate Seller"
                class="seller-promo-image"
            >
        </div>
    </section>

@endsection
