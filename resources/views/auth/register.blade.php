
@extends('layouts.app')

@section('title', 'Daftar')

@section('content')

<div class="auth-wrap auth-modern auth-register">

    <aside class="auth-visual">

        <div class="auth-visual-copy">

            <span class="auth-kicker">
                LET'S GROW TOGETHER
            </span>

            <h2>
                Small steps.<br>
                <em>Big growth.</em>
            </h2>

            <p>
                Mulai perjalanan berkebunmu,
                temukan tanaman favorit, dan tumbuh
                bersama Growmate.
            </p>

        </div>

        <span class="auth-visual-footer">
            YOUR LITTLE GREEN JOURNEY STARTS HERE
        </span>

    </aside>

    <form class="form-card auth-form"
          method="POST"
          action="{{ route('register.post') }}">

        @csrf

        <div class="auth-heading">

            <span class="eyebrow">
                JOIN THE GROWTH
            </span>

            <h1>Mulai bertumbuh.</h1>

            <p>
                Buat akun dan jadilah bagian dari Growmate.
            </p>

        </div>

        <div class="auth-field">

            <label for="name">Nama lengkap</label>

            <input
                id="name"
                type="text"
                name="name"
                placeholder="Masukkan nama lengkap"
                value="{{ old('name') }}"
                autocomplete="name"
                required
            >

            @error('name')
                <small class="auth-error">{{ $message }}</small>
            @enderror

        </div>

        <div class="auth-field">

            <label for="email">Email</label>

            <input
                id="email"
                type="email"
                name="email"
                placeholder="nama@email.com"
                value="{{ old('email') }}"
                autocomplete="email"
                required
            >

            @error('email')
                <small class="auth-error">{{ $message }}</small>
            @enderror

        </div>

        <div class="auth-field">

            <label for="phone">
                Nomor WhatsApp
                <small>(Opsional)</small>
            </label>

            <input
                id="phone"
                type="tel"
                name="phone"
                placeholder="08xxxxxxxxxx"
                value="{{ old('phone') }}"
                autocomplete="tel"
            >

            @error('phone')
                <small class="auth-error">{{ $message }}</small>
            @enderror

        </div>

        <div class="auth-field">

            <label for="password">Password</label>

            <div class="auth-password">

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Buat password"
                    autocomplete="new-password"
                    required
                >

                <button
                    type="button"
                    class="password-toggle"
                    aria-label="Tampilkan password"
                    aria-pressed="false"
                    onclick="toggleAuthPassword(this, 'password')"
                >
                    Lihat
                </button>

            </div>

            @error('password')
                <small class="auth-error">{{ $message }}</small>
            @enderror

        </div>

        <div class="auth-field">

            <label for="password_confirmation">
                Konfirmasi password
            </label>

            <div class="auth-password">

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    autocomplete="new-password"
                    required
                >

                <button
                    type="button"
                    class="password-toggle"
                    aria-label="Tampilkan konfirmasi password"
                    aria-pressed="false"
                    onclick="toggleAuthPassword(this, 'password_confirmation')"
                >
                    Lihat
                </button>

            </div>

        </div>

        <button type="submit" class="btn auth-submit">
            Buat akun <span>→</span>
        </button>

        <p class="auth-switch">

            Sudah punya akun?

            <a href="{{ route('login') }}">
                Masuk sekarang
            </a>

        </p>

        <div class="auth-bottom-note">
            ✿ Good things take thyme.
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    function toggleAuthPassword(button, id) {
        const input = document.getElementById(id);
        const hidden = input.type === 'password';

        input.type = hidden ? 'text' : 'password';
        button.textContent = hidden ? 'Tutup' : 'Lihat';
        button.setAttribute('aria-pressed', String(hidden));
        button.setAttribute(
            'aria-label',
            hidden ? 'Sembunyikan password' : 'Tampilkan password'
        );
    }
</script>
@endpush
