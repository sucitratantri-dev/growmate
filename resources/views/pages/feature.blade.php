
@extends('layouts.app')

@section('title', $title)

@section('content')
    <section class="page-heading">
        <span class="eyebrow">GROWMATE EXPERIENCE</span>

        <h1>{{ $title }}</h1>

        <p>
            Fitur ini sudah disiapkan dalam struktur Growmate.
            Modul interaktif lengkap akan diaktifkan pada iterasi
            pengembangan berikutnya.
        </p>
    </section>

    <div class="feature-placeholder">
        <div class="placeholder-icon">🌱</div>

        <h2>{{ $title }} bersama Growmate</h2>

        <p>
            Masuk ke akunmu untuk melanjutkan pengalaman berkebun digital.
        </p>

        @auth
            <a class="btn" href="{{ route('shop') }}">
                Jelajahi produk
            </a>
        @else
            <a class="btn" href="{{ route('login') }}">
                Masuk untuk memulai
            </a>
        @endauth
    </div>
@endsection
