
@extends('layouts.app')

@section('title', 'Masuk')

@section('content')

<div class="auth-wrap auth-modern auth-login">

    <aside class="auth-visual">
        
        <div class="auth-visual-copy">

            <span class="auth-kicker">
                ROOTED IN CARE
            </span>

            <h2>
                Grow a little.<br>
                <em>Live a little.</em>
            </h2>

            <p>
                Setiap tanaman memiliki cerita.
                Mari lanjutkan perjalanan hijaumu
                bersama Growmate.
            </p>

        </div>

        <span class="auth-visual-footer">
            GROW SMARTER · GROW TOGETHER
        </span>

    </aside>

    <form class="form-card auth-form"
          method="POST"
          action="{{ route('login.post') }}">

        @csrf

        <div class="auth-heading">

            <span class="eyebrow">
                WELCOME BACK
            </span>

            <h1>Selamat datang!</h1>

            <p>
                Masuk dan lanjutkan perjalanan hijaumu.
            </p>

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

            <label for="password">Password</label>

            <div class="auth-password">

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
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

        <label class="check auth-remember">

            <input
                type="checkbox"
                name="remember"
                value="1"
                {{ old('remember') ? 'checked' : '' }}
            >

            <span>Ingat saya</span>

        </label>

        <button type="submit" class="btn auth-submit">
            Masuk <span>→</span>
        </button>

        <p class="auth-switch">

            Belum punya akun?

            <a href="{{ route('register') }}">
                Daftar sekarang
            </a>

        </p>

        <div class="auth-bottom-note">
            ✿ A little greener, every day.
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
