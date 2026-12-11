
@extends('layouts.app')

@section('title', 'Growmate Journal — Artikel & Tutorial')

@section('content')
    <section class="journal-hero">
        <div class="journal-hero-copy">
            <span class="eyebrow">
                <i data-lucide="book-open"></i>
                THE GROWMATE JOURNAL
            </span>

            <h1>
                Learn a little.<br>
                <em>Grow a lot.</em>
            </h1>

            <p>
                Catatan kecil, ide segar, dan panduan praktis untuk membuat
                perjalanan berkebun terasa lebih menyenangkan.
            </p>

            <div class="journal-hero-meta">
                <span>
                    <i data-lucide="leaf"></i>
                    Plant care
                </span>

                <span>
                    <i data-lucide="sun"></i>
                    Everyday inspiration
                </span>
            </div>
        </div>

        <div class="journal-hero-book">
            <div class="journal-book-large">
                <div class="book-pages"></div>

                <div class="book-cover">
                    <small>THE GROWMATE EDIT · VOL. 01</small>

                    <i data-lucide="sprout"></i>

                    <b>
                        Growing<br>
                        is a way<br>
                        of living.
                    </b>

                    <span>NOTES FOR YOUR LITTLE GARDEN</span>
                </div>
            </div>

            <span class="book-shadow"></span>
        </div>
    </section>

    <section class="journal-list-section">
        <div class="section-head">
            <div>
                <span class="eyebrow">READ, LEARN & GROW</span>

                <h2>Stories for greener days.</h2>

                <p>
                    Pilih cerita yang ingin kamu bawa pulang hari ini.
                </p>
            </div>

            <span class="journal-total">
                <b>{{ $articles->total() }}</b>
                stories to explore
            </span>
        </div>

        <div class="journal-grid">
            @forelse($articles as $index => $a)
                <a
                    class="journal-card reveal"
                    href="{{ route('articles.show', $a->slug) }}"
                >
                    <div class="journal-card-visual visual-{{ $index % 4 }}" @if($a->image) style="background-image:url('{{ \App\Services\PublicMedia::url($a->image) }}');background-size:cover;background-position:center" @endif>
                        @unless($a->image)
                        <div class="mini-book">
                            <span>GROWMATE JOURNAL</span>

                            <i data-lucide="{{ $index % 2 ? 'flower-2' : 'sprout' }}"></i>

                            <b>
                                {{ $index % 2 ? 'Bloom with care.' : 'Start with a seed.' }}
                            </b>
                        </div>

                        @endunless
                        <span class="journal-card-number">
                            0{{ $index + 1 }}
                        </span>
                    </div>

                    <div class="journal-card-copy">
                        <span class="journal-date">
                            {{ optional($a->published_at)->format('d M Y') }}
                            <i>·</i>
                            GROW NOTES
                        </span>

                        <h3>{{ $a->title }}</h3>

                        <p>{{ $a->excerpt }}</p>

                        <span class="text-arrow">
                            Buka cerita
                            <i data-lucide="arrow-up-right"></i>
                        </span>
                    </div>
                </a>
            @empty
                <div class="empty-state">
                    <i data-lucide="book-open"></i>

                    <h2>Cerita baru sedang disiapkan</h2>

                    <p>
                        Kembali lagi untuk menemukan inspirasi berkebun dari Growmate.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="pagination">
            {{ $articles->links() }}
        </div>
    </section>
@endsection
