
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<section class="gm-profile-page">

    {{-- PAGE HEADING --}}

    <div class="gm-profile-heading">

        <span class="eyebrow">
            MY LITTLE GREEN SPACE
        </span>

        <h1>Akun saya<span>.</span></h1>

        <p>
            Kelola akun dan perjalanan berkebunmu
            bersama Growmate.
        </p>

    </div>

    <div class="gm-profile-layout">

        {{-- SIDEBAR PROFILE --}}

        <aside class="gm-profile-sidebar">

            <div class="gm-profile-identity">

                <div class="gm-profile-avatar">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>

                <h3>{{ $user->name }}</h3>

                <p>{{ $user->email }}</p>

                <span class="gm-profile-role">
                    ✿ Growmate {{ $user->role==='seller'?'Seller':'Customer' }}
                </span>

            </div>

            <nav class="gm-profile-menu">

                <a href="{{ route('profile') }}"
                   class="active">

                    <i data-lucide="user-round"></i>

                    Profil saya

                </a>

                <a href="{{ route('orders') }}">

                    <i data-lucide="package"></i>

                    Pesanan saya

                </a>

                <a href="{{ route('cart') }}">

                    <i data-lucide="shopping-cart"></i>

                    Keranjang

                </a>

                <a href="#password-section">

                    <i data-lucide="lock-keyhole"></i>

                    Keamanan akun

                </a>

            </nav>

            {{-- SELLER INVITATION --}}


            <div class="gm-profile-seller">

                <span class="eyebrow">
                    GROW WITH US
                </span>

                @if(
                    auth()->user()->role === 'seller' &&
                    auth()->user()->store?->status === 'approved'
                )

                    <h4>Seller Center</h4>

                    <p>
                        Kelola tokomu dan tumbuhkan
                        bisnis hijaumu bersama Growmate.
                    </p>

                    <a href="{{ route('seller.dashboard') }}">
                        Masuk ke Seller Center →
                    </a>

                @elseif(auth()->user()->store?->status === 'pending')

                    <h4>Menunggu verifikasi</h4>

                    <p>
                        Pengajuan tokomu sedang
                        diperiksa oleh Admin.
                    </p>

                    <a href="{{ route('seller.application.status') }}">
                        Lihat status pengajuan →
                    </a>

                @elseif(auth()->user()->store?->status === 'rejected')

                    <h4>Perbaiki pengajuan</h4>

                    <p>
                        Lihat catatan Admin dan
                        lengkapi kembali informasi tokomu.
                    </p>

                    <a href="{{ route('seller.application.status') }}">
                        Lihat catatan Admin →
                    </a>

                @else

                    <h4>Ingin buka toko?</h4>

                    <p>
                        Ubah hobi berkebunmu
                        menjadi peluang bisnis.
                    </p>

                    <a href="{{ route('seller.register') }}">
                        Mulai jadi Seller →
                    </a>

                @endif

            </div>

            {{-- LOGOUT --}}

            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button type="submit"
                        class="gm-profile-logout">

                    <i data-lucide="log-out"></i>

                    Keluar dari akun

                </button>

            </form>

        </aside>

        {{-- MAIN PROFILE CONTENT --}}

        <div class="gm-profile-main">

            {{-- PERSONAL INFORMATION --}}

            <section class="gm-profile-card">

                <div class="gm-profile-card-heading">

                    <span class="eyebrow">
                        PERSONAL DETAILS
                    </span>

                    <h2>Informasi pribadi</h2>

                    <p>
                        Pastikan informasi akunmu
                        selalu terbaru.
                    </p>

                </div>

                <form method="POST"
                      action="{{ route('profile.update') }}">

                    @csrf
                    @method('PATCH')

                    <div class="gm-profile-field">

                        <label for="name">
                            Nama lengkap
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            autocomplete="name"
                            required
                        >

                        @error('name')
                            <small class="gm-profile-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="gm-profile-field">

                        <label for="email">
                            Alamat email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            autocomplete="email"
                            required
                        >

                        @error('email')
                            <small class="gm-profile-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="gm-profile-field">

                        <label for="phone">
                            Nomor WhatsApp
                        </label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="08xxxxxxxxxx"
                            autocomplete="tel"
                        >

                        @error('phone')
                            <small class="gm-profile-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="gm-profile-form-footer">

                        <button type="submit"
                                class="gm-profile-save">

                            Simpan perubahan <span>→</span>

                        </button>

                    </div>

                </form>

            </section>

            {{-- PASSWORD SECTION --}}

            <section class="gm-profile-card"
                     id="password-section">

                <div class="gm-profile-card-heading">

                    <span class="eyebrow">
                        KEEP IT SAFE
                    </span>

                    <h2>Keamanan akun</h2>

                    <p>
                        Lindungi akunmu dengan password
                        yang kuat dan aman.
                    </p>

                </div>

                <form method="POST"
                      action="{{ route('profile.password') }}">

                    @csrf
                    @method('PATCH')

                    <div class="gm-profile-field">

                        <label for="current_password">
                            Password saat ini
                        </label>

                        <div class="gm-profile-password">

                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                placeholder="Masukkan password saat ini"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                onclick="toggleProfilePassword(this)"
                            >
                                Lihat
                            </button>

                        </div>

                        @error('current_password')
                            <small class="gm-profile-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="gm-profile-field">

                        <label for="password">
                            Password baru
                        </label>

                        <div class="gm-profile-password">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                onclick="toggleProfilePassword(this)"
                            >
                                Lihat
                            </button>

                        </div>

                        @error('password')
                            <small class="gm-profile-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="gm-profile-field">

                        <label for="password_confirmation">
                            Konfirmasi password baru
                        </label>

                        <div class="gm-profile-password">

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password baru"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                onclick="toggleProfilePassword(this)"
                            >
                                Lihat
                            </button>

                        </div>

                    </div>

                    <div class="gm-profile-form-footer">

                        <button type="submit"
                                class="gm-profile-save">

                            Perbarui password <span>→</span>

                        </button>

                    </div>

                </form>

            </section>

        </div>

    </div>

    <div class="gm-profile-bottom">
        ✿ Growing together, one day at a time.
    </div>

</section>

<script>
    function toggleProfilePassword(button) {

        const input = button
            .parentElement
            .querySelector('input');

        const hidden = input.type === 'password';

        input.type = hidden ? 'text' : 'password';

        button.textContent = hidden ? 'Tutup' : 'Lihat';

        button.setAttribute(
            'aria-pressed',
            String(hidden)
        );

        button.setAttribute(
            'aria-label',
            hidden
                ? 'Sembunyikan password'
                : 'Tampilkan password'
        );
    }
</script>

@endsection
