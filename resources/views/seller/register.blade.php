
@extends('layouts.app')

@section('title', 'Buka Toko — Growmate')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/seller-register-compact.css') }}?v=1">
@endpush

@section('content')

<section class="gm-seller-registration">

    <a href="{{ route('home') }}"
       class="gm-sr-back">
        ← Kembali ke beranda
    </a>

    <div class="gm-sr-heading">

        <span class="eyebrow">
            GROW YOUR LITTLE BUSINESS
        </span>

        <h1>Mulai buka toko<span>.</span></h1>

        <p>
            Tumbuhkan bisnismu dan bagikan kecintaanmu
            terhadap tanaman bersama Growmate.
        </p>

    </div>

    @if($errors->any())
        <div class="gm-sr-error">

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach

        </div>
    @endif

    <form
        action="{{ route('seller.register.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <div class="gm-sr-layout">

            <div class="gm-sr-main">

                {{-- INFORMASI PEMILIK --}}

                <section class="gm-sr-card">

                    <div class="gm-sr-card-head">

                        <span class="gm-sr-step">01</span>

                        <div>
                            <h2>Informasi pemilik</h2>
                            <p>Lengkapi identitas pemilik toko.</p>
                        </div>

                    </div>

                    @guest

                        <div class="gm-sr-notice">
                            Sudah memiliki akun Growmate?

                            <a href="{{ route('login') }}">
                                Masuk terlebih dahulu.
                            </a>
                        </div>

                    @else

                        <div class="gm-sr-notice">
                            ✓ Informasi diambil dari akun Growmate kamu.
                        </div>

                    @endguest

                    <div class="gm-sr-fields gm-sr-owner-fields">

                        <div class="gm-sr-field">

                            <label for="name">
                                Nama lengkap *
                            </label>

                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ $user ? $user->name : old('name') }}"
                                placeholder="Nama sesuai identitas"
                                @readonly($user !== null)
                                required
                            >

                        </div>

                        <div class="gm-sr-field">

                            <label for="email">
                                Email *
                            </label>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ $user ? $user->email : old('email') }}"
                                placeholder="nama@email.com"
                                @readonly($user !== null)
                                required
                            >

                        </div>

                        <div class="gm-sr-field">

                            <label for="phone">
                                Nomor WhatsApp *
                            </label>

                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                value="{{ old('phone', $store?->phone ?? $user?->phone) }}"
                                placeholder="08xxxxxxxxxx"
                                required
                            >

                        </div>

                        @guest

                            <div class="gm-sr-field">

                                <label for="password">
                                    Password *
                                </label>

                                <div class="gm-sr-password">

                                    <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        minlength="8"
                                        placeholder="Minimal 8 karakter"
                                        autocomplete="new-password"
                                        required
                                    >

                                    <button
                                        type="button"
                                        onclick="toggleSellerPassword(this)"
                                    >
                                        Lihat
                                    </button>

                                </div>

                            </div>

                            <div class="gm-sr-field">

                                <label for="password_confirmation">
                                    Konfirmasi password *
                                </label>

                                <div class="gm-sr-password">

                                    <input
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        type="password"
                                        minlength="8"
                                        placeholder="Ulangi password"
                                        autocomplete="new-password"
                                        required
                                    >

                                    <button
                                        type="button"
                                        onclick="toggleSellerPassword(this)"
                                    >
                                        Lihat
                                    </button>

                                </div>

                            </div>

                        @endguest

                    </div>

                </section>

                {{-- INFORMASI TOKO --}}

                <section class="gm-sr-card">

                    <div class="gm-sr-card-head">

                        <span class="gm-sr-step">02</span>

                        <div>
                            <h2>Informasi toko</h2>
                            <p>Ceritakan sedikit tentang bisnismu.</p>
                        </div>

                    </div>

                    <div class="gm-sr-fields">

                        <div class="gm-sr-field">

                            <label for="store_name">
                                Nama toko *
                            </label>

                            <input
                                id="store_name"
                                name="store_name"
                                type="text"
                                value="{{ old('store_name', $store?->store_name) }}"
                                placeholder="Contoh: Green Garden Store"
                                required
                            >

                        </div>

                        <div class="gm-sr-field">

                            <label for="address">
                                Alamat toko *
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                placeholder="Alamat lengkap toko, kecamatan, kota, provinsi, dan kode pos"
                                required
                            >{{ old('address', $store?->address) }}</textarea>

                        </div>

                        <div class="gm-sr-field full-width">

                            <label for="description">
                                Deskripsi toko *
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                placeholder="Ceritakan tentang toko dan produk yang kamu jual..."
                                required
                            >{{ old('description', $store?->description) }}</textarea>

                        </div>

                    </div>

                </section>

                {{-- VERIFIKASI KTP --}}

                <section class="gm-sr-card">

                    <div class="gm-sr-card-head">

                        <span class="gm-sr-step">03</span>

                        <div>
                            <h2>Verifikasi identitas</h2>

                            <p>
                                Unggah KTP untuk proses
                                verifikasi oleh Admin.
                            </p>
                        </div>

                    </div>

                    <div class="gm-ktp-compact">
                    <label class="gm-ktp-upload" for="ktp">

                        <div class="gm-ktp-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                            >
                                <rect x="2" y="5"
                                      width="20" height="14" rx="3"/>

                                <circle cx="8" cy="10" r="2"/>

                                <path d="M4 16a4 4 0 018 0"/>
                                <path d="M15 10h4M15 14h4"/>
                            </svg>

                        </div>

                        <strong>Upload foto KTP</strong>

                        <span>
                            JPG, JPEG, PNG, atau WEBP.
                            Maksimal 2 MB.
                        </span>

                        <input
                            type="file"
                            id="ktp"
                            name="ktp"
                            accept="image/jpeg,image/png,image/webp"
                            onchange="previewSellerKtp(event)"
                            required
                        >

                        <span class="gm-ktp-select">
                            Pilih file
                        </span>

                        <small id="ktp-file-name">
                            Belum ada file dipilih
                        </small>

                    </label>

                    <div class="gm-ktp-instructions">

                        <strong>Pastikan foto KTP:</strong>

                        <ul>
                            <li>Jelas dan tidak buram.</li>
                            <li>Seluruh bagian KTP terlihat.</li>
                            <li>Milik pemilik akun yang mendaftar.</li>
                        </ul>

                    </div>

                    </div>

                    <div id="ktp-preview-wrap"
                         class="gm-ktp-preview"
                         hidden>

                        <img
                            id="ktp-preview"
                            alt="Preview foto KTP"
                        >

                        <button
                            type="button"
                            onclick="removeSellerKtp()"
                        >
                            Hapus foto
                        </button>

                    </div>

                    <label class="gm-sr-consent">

                        <input
                            type="checkbox"
                            name="ktp_consent"
                            value="1"
                            @checked(old('ktp_consent'))
                            required
                        >

                        <span>
                            Saya menyetujui penggunaan data
                            identitas untuk keperluan
                            verifikasi Seller Growmate.
                        </span>

                    </label>

                </section>

            </div>

            {{-- SIDEBAR --}}

            <aside class="gm-sr-sidebar">

                <div class="gm-sr-promo">

                    <span class="eyebrow">
                        GROW WITH US
                    </span>

                    <h2>
                        Grow your<br>
                        <em>little business.</em>
                    </h2>

                    <img
                        src="{{ asset('images/seller-promo.jpeg') }}"
                        alt="Growmate Seller"
                    >

                    <p>
                        Mulai bisnis hijaumu dan jangkau
                        lebih banyak pecinta tanaman.
                    </p>

                </div>

                <div class="gm-sr-timeline">

                    <h3>Langkah menjadi Seller</h3>

                    <div class="gm-sr-timeline-item">
                        <span>1</span>
                        <div>
                            <strong>Lengkapi data</strong>
                            <small>Informasi pemilik dan toko.</small>
                        </div>
                    </div>

                    <div class="gm-sr-timeline-item">
                        <span>2</span>
                        <div>
                            <strong>Verifikasi identitas</strong>
                            <small>Admin memeriksa pengajuan.</small>
                        </div>
                    </div>

                    <div class="gm-sr-timeline-item">
                        <span>3</span>
                        <div>
                            <strong>Mulai berjualan</strong>
                            <small>Akses Seller Dashboard.</small>
                        </div>
                    </div>

                </div>

                <button type="submit"
                        class="gm-sr-submit">

                    {{ $store ? 'Ajukan ulang' : 'Ajukan pembukaan toko' }}

                    <span>→</span>

                </button>

                <p class="gm-sr-security">
                    Dokumen identitas disimpan secara privat
                    untuk proses verifikasi.
                </p>

            </aside>

        </div>

    </form>

    <div class="gm-sr-bottom">
        ✿ Small businesses, beautiful growth.
    </div>

</section>

<script>
    let ktpPreviewUrl = null;

    function toggleSellerPassword(button) {

        const input = button.parentElement.querySelector('input');

        const hidden = input.type === 'password';

        input.type = hidden ? 'text' : 'password';

        button.textContent = hidden ? 'Tutup' : 'Lihat';
    }

    function previewSellerKtp(event) {

        const file = event.target.files[0];

        if (!file) return;

        const validTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!validTypes.includes(file.type)) {

            alert('Gunakan format JPG, PNG atau WEBP.');

            removeSellerKtp();

            return;
        }

        if (file.size > 2 * 1024 * 1024) {

            alert('Ukuran foto KTP maksimal 2 MB.');

            removeSellerKtp();

            return;
        }

        if (ktpPreviewUrl) {
            URL.revokeObjectURL(ktpPreviewUrl);
        }

        ktpPreviewUrl = URL.createObjectURL(file);

        document.getElementById('ktp-preview').src =
            ktpPreviewUrl;

        document.getElementById('ktp-preview-wrap').hidden =
            false;

        document.getElementById('ktp-file-name').textContent =
            file.name;
    }

    function removeSellerKtp() {

        if (ktpPreviewUrl) {

            URL.revokeObjectURL(ktpPreviewUrl);

            ktpPreviewUrl = null;
        }

        document.getElementById('ktp').value = '';

        document.getElementById('ktp-preview')
            .removeAttribute('src');

        document.getElementById('ktp-preview-wrap').hidden =
            true;

        document.getElementById('ktp-file-name').textContent =
            'Belum ada file dipilih';
    }
</script>

@endsection
