@extends('layouts.app')

@section('title', $article->title . ' — Growmate Journal')

@section('content')
@php
    $heroImage = \App\Services\PublicMedia::url($article->cover_image ?? $article->image ?? null);
    $authorName = $article->store->store_name ?? $article->user->name ?? 'Growmate';
    $publishDate = optional($article->published_at ?? $article->created_at)->format('d M Y');
@endphp

<section class="journal-detail-page">
    <div class="journal-detail-shell">

        <div class="journal-detail-breadcrumb">
            <a href="{{ route('journal.index') }}">← Kembali ke journal</a>
        </div>

        <div class="journal-detail-head">
            <div class="journal-detail-meta">
                <span class="journal-kicker">The Growmate Journal</span>
                <span class="journal-dot">•</span>
                <span>Vol. 01</span>
            </div>

            <div class="journal-detail-mini">
                <span class="journal-label">Grow Notes</span>
                <span>•</span>
                <span>{{ $publishDate }}</span>
            </div>

            <h1 class="journal-detail-title">
                {{ $article->title }}
            </h1>

            @if(!empty($article->excerpt))
                <p class="journal-detail-excerpt">
                    {{ $article->excerpt }}
                </p>
            @endif

            <div class="journal-detail-author">
                <span>Oleh <strong>{{ $authorName }}</strong></span>
            </div>
        </div>

        <div class="journal-detail-hero">
            <img src="{{ $heroImage }}" alt="{{ $article->title }}">
        </div>

        <div class="journal-detail-content-wrap">
            <article class="journal-detail-content">
                {!! collect(preg_split("/\\r\\n|\\r|\\n/", trim($article->content)))
                    ->filter()
                    ->map(fn ($paragraph) => '<p>' . e($paragraph) . '</p>')
                    ->implode('') !!}            
                </article>
        </div>

    </div>
</section>
@endsection