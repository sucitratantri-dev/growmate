
@extends('layouts.app')

@section('title', $starterKit->name . ' — Growmate')

@section('content')
    <div class="kit-detail-back">
        <a href="{{ route('starter-kits', ['category' => $starterKit->category]) }}">
            ← Kembali ke {{ [
                'vegetable' => 'Vegetable Kits',
                'flower' => 'Flower Kits',
                'balcony' => 'Balcony Kits',
                'beginner' => 'Beginner Kits'
            ][$starterKit->category] }}
        </a>
    </div>

    <section class="kit-detail-hero">
        <div class="kit-detail-image">
            @if($starterKit->image)
                <img
                    src="{{ \App\Services\PublicMedia::url($starterKit->image) }}"
                    alt="{{ $starterKit->name }}"
                >
            @else
                <span>
                    {{ [
                        'vegetable' => '🥬',
                        'flower' => '🌷',
                        'balcony' => '🪴',
                        'beginner' => '🌱'
                    ][$starterKit->category] }}
                </span>
            @endif
        </div>

        <div>
            <span class="eyebrow">GROWMATE CURATED KIT</span>

            <h1>{{ $starterKit->name }}</h1>

            <p>{{ $starterKit->description }}</p>

            <strong class="kit-detail-price">
                Rp {{ number_format($starterKit->price, 0, ',', '.') }}
            </strong>

            <p class="kit-detail-meta">
                {{ $starterKit->items->count() }} jenis produk dalam paket ini
            </p>

            @if($starterKit->store_id)
                <form method="POST" action="{{ route('starter-kits.cart',$starterKit) }}">@csrf<button class="btn">Tambahkan isi paket ke keranjang</button></form>
                @if($starterKit->store?->isOperational() && (int)$starterKit->store->user_id !== (int)auth()->id())
                    @include('chat.start-button',['action'=>route('chat.kit',$starterKit),'label'=>'Tanya paket ke Seller'])
                @endif
                <p>Harga mengikuti harga produk saat checkout, tanpa diskon paket.</p>
            @else
            <a class="btn" href="{{ route('whatsapp') }}">
                Tanya & pesan paket
                <i data-lucide="arrow-up-right"></i>
            </a>
            @endif
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <div>
                <span class="eyebrow">WHAT'S INSIDE</span>
                <h2>Isi paket pilihanmu</h2>
            </div>

            <p>
                Semua produk yang disusun untuk membantu
                kebunmu mulai tumbuh.
            </p>
        </div>

        <div class="kit-contents">
            @forelse($starterKit->items as $item)
                @if($item->product && $item->product->is_active)
                    <article class="kit-content-card">
                        <div class="kit-content-image">
                            @if($item->product->image)
                                <img
                                    src="{{ \App\Services\PublicMedia::url($item->product->image) }}"
                                    alt="{{ $item->product->name }}"
                                >
                            @else
                                <span>🌱</span>
                            @endif
                        </div>

                        <div>
                            <small>
                                {{ $item->product->category?->name }}
                            </small>

                            <h3>{{ $item->product->name }}</h3>

                            <p>{{ $item->product->description }}</p>

                            <b>Jumlah: {{ $item->quantity }}</b>
                        </div>

                        <strong>
                            Rp {{ number_format($item->product->price, 0, ',', '.') }}
                        </strong>
                    </article>
                @endif
            @empty
                <div class="empty-kits">
                    Belum ada produk dalam paket ini.
                </div>
            @endforelse
        </div>
    </section>
@endsection
