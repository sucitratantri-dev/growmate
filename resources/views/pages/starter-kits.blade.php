
@extends('layouts.app')

@section('title', 'Starter Kits — Growmate')

@section('content')
    <section class="kits-hero reveal">
        <div>
            <span class="eyebrow">CURATED TO HELP YOU GROW</span>

            <h1>
                Small beginnings.<br>
                <em>Beautiful gardens.</em>
            </h1>

            <p>
                Paket berkebun pilihan yang dirancang sesuai ruang,
                minat, dan pengalamanmu. Pilih satu paket, lalu lihat
                semua isi di dalamnya.
            </p>

            <a class="btn" href="#kit-collections">
                Temukan paket
                <i data-lucide="arrow-down-right"></i>
            </a>
        </div>

        <div class="kits-hero-art">
            <span>✿</span>
            <small>GROW AT YOUR OWN PACE</small>
        </div>
    </section>

    <section class="section" id="kit-collections">
        <div class="section-head">
            <div>
                <span class="eyebrow">FIND YOUR KIND OF GREEN</span>
                <h2>Choose your growing journey</h2>
            </div>

            <p>Empat cara memulai kebun impianmu.</p>
        </div>

        <nav class="kit-tabs">
            <a
                class="{{ !$category ? 'active' : '' }}"
                href="{{ route('starter-kits') }}"
            >
                Semua paket
            </a>

            @foreach($groups as $key => $label)
                <a
                    class="{{ $category === $key ? 'active' : '' }}"
                    href="{{ route('starter-kits', ['category' => $key]) }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="kit-grid">
            @forelse($kits as $kit)
                <article class="kit-card reveal">
                    <a href="{{ route('starter-kits.show', $kit->slug) }}">
                        <div class="kit-card-art art-{{ $kit->category }}">
                            @if($kit->image)
                                <img
                                    src="{{ \App\Services\PublicMedia::url($kit->image) }}"
                                    alt="{{ $kit->name }}"
                                >
                            @else
                                <span>
                                    {{ [
                                        'vegetable' => '🥬',
                                        'flower' => '🌷',
                                        'balcony' => '🪴',
                                        'beginner' => '🌱'
                                    ][$kit->category] ?? '🌱' }}
                                </span>
                            @endif

                            <small>
                                {{ $groups[$kit->category] ?? 'GROWMATE KIT' }}
                            </small>
                        </div>

                        <div class="kit-card-body">
                            <h3>{{ $kit->name }}</h3>

                            <p>{{ $kit->description }}</p>

                            <strong>
                                Rp {{ number_format($kit->price, 0, ',', '.') }}
                            </strong>

                            <span class="kit-view-link">
                                Lihat isi paket
                                <i data-lucide="arrow-up-right"></i>
                            </span>
                        </div>
                    </a>
                </article>
            @empty
                <div class="empty-kits">
                    <span>🌿</span>

                    <h3>Belum ada paket di kategori ini</h3>

                    <p>
                        Admin sedang menyiapkan pilihan paket terbaik.
                        Coba kategori lainnya.
                    </p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
