@extends('layouts.app')

@section('title', $article->title)

@section('content')

<style>
.gm-journal-detail {
    max-width: 1000px;
    margin: 0 auto;
    padding: 35px 24px 80px;
    color: #263c2e;
}

.gm-journal-back {
    display: inline-block;
    color: #315b43;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    margin-bottom: 28px;
}

.gm-journal-edition {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    border-top: 1px solid #b9c8b5;
    border-bottom: 1px solid #b9c8b5;
    padding: 14px 0;
    color: #52704f;
    font-size: 12px;
    letter-spacing: 2px;
}

.gm-journal-heading {
    max-width: 820px;
    margin: 35px auto 28px;
    text-align: center;
}

.gm-journal-meta {
    color: #b77b55;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 16px;
}

.gm-journal-detail .gm-journal-title {
    font-family: Georgia, serif;
    font-size: clamp(30px, 4.5vw, 54px);
    line-height: 1.15;
    letter-spacing: -1.5px;
    font-weight: 500;
    color: #233a2b;
    margin: 0 0 20px;
}

.gm-journal-excerpt {
    max-width: 690px;
    margin: 0 auto 20px;
    font-size: 16px;
    line-height: 1.8;
    color: #748071;
}

.gm-journal-author {
    font-size: 14px;
    color: #64865c;
}

.gm-journal-cover {
    width: 100%;
    height: clamp(230px, 38vw, 430px);
    object-fit: cover;
    display: block;
    border-radius: 16px;
    margin: 25px 0 35px;
}

.gm-journal-body {
    max-width: 740px;
    margin: 0 auto;
    font-size: 17px;
    line-height: 1.95;
    color: #39483b;
    overflow-wrap: anywhere;
}

.gm-journal-body p {
    margin: 0 0 22px;
}

.gm-journal-body h2 {
    font-size: 23px;
    line-height: 1.5;
    color: #315b43;
    margin: 30px 0 12px;
}

.gm-journal-footer {
    max-width: 740px;
    margin: 40px auto 0;
    padding: 28px;
    background: #e8efe2;
    border-radius: 16px;
    text-align: center;
}

.gm-journal-footer a {
    color: #315b43;
    font-weight: 600;
    text-decoration: none;
}

@media(max-width:600px) {
    .gm-journal-detail {
        padding: 22px 18px 50px;
    }

    .gm-journal-edition {
        font-size: 10px;
        letter-spacing: 1px;
    }

    .gm-journal-body {
        font-size: 15px;
    }
}
</style>

<section class="gm-journal-detail">

    <a href="{{ url('/journal') }}" class="gm-journal-back">
        &larr; Kembali ke Journal
    </a>

    <div class="gm-journal-edition">
        <span>THE GROWMATE JOURNAL</span>
        <span>VOL. 01</span>
    </div>

    <header class="gm-journal-heading">

        <div class="gm-journal-meta">
            GROW NOTES &middot;
            {{ $article->created_at?->format('d M Y') }}
        </div>

        <h1 class="gm-journal-title">
            {{ $article->title }}
        </h1>

        @if($article->excerpt)
            <p class="gm-journal-excerpt">
                {{ $article->excerpt }}
            </p>
        @endif

        <div class="gm-journal-author">
            Oleh <strong>
                {{ $article->store?->store_name ?? 'Growmate' }}
            </strong>
        </div>

    </header>

    @if($article->image)
        <img
            class="gm-journal-cover"
            src="{{ \App\Services\PublicMedia::url($article->image) }}"
            alt="{{ $article->title }}"
        >
    @endif

    <article class="gm-journal-body">

        @foreach(preg_split('/\r\n|\r|\n/', (string) $article->body) as $paragraph)

            @php
                $paragraph = trim($paragraph);
            @endphp

            @if($paragraph !== '')

                @if(preg_match('/^\*\*(.+)\*\*$/u', $paragraph, $heading))
                    <h2>{{ $heading[1] }}</h2>

                @elseif(preg_match('/^\d+\.\s+.+$/u', $paragraph))
                    <h2>{{ $paragraph }}</h2>

                @else
                    <p>{{ $paragraph }}</p>
                @endif

            @endif

        @endforeach

    </article>

    <footer class="gm-journal-footer">
        <strong>Small steps, greener days.</strong>
        <p>Tumbuhkan kebahagiaan kecil bersama Growmate.</p>

        <a href="{{ url('/journal') }}">
            Baca artikel lainnya &rarr;
        </a>
    </footer>

</section>

@endsection