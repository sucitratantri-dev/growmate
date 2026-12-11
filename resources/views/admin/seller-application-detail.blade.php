
@extends('admin.layout')

@section('title', 'Detail Pengajuan Seller')

@section('content')

<section class="gm-ad-review">

    <a href="{{ route('admin.seller-applications') }}"
       class="gm-ad-back">
        ← Kembali ke pengajuan Seller
    </a>

    <div class="gm-ad-heading">

        <span class="eyebrow">
            SELLER VERIFICATION
        </span>

        <h1>Detail pengajuan Seller.</h1>

        <p>
            Periksa informasi toko dan dokumen identitas
            sebelum menyetujui pengajuan.
        </p>

    </div>

    {{-- RINGKASAN PENGAJUAN --}}

    <section class="gm-ad-card">

        <div class="gm-user-profile">

            <div class="gm-user-profile-avatar">
                {{ mb_strtoupper(
                    mb_substr($store->store_name, 0, 1)
                ) }}
            </div>

            <div class="gm-user-profile-name">

                <h2>{{ $store->store_name }}</h2>

                <p>
                    GM-SLR-{{ str_pad($store->id, 4, '0', STR_PAD_LEFT) }}
                </p>

                <span class="gm-ad-status {{ $store->status }}">

                    @switch($store->status)

                        @case('pending')
                            Menunggu verifikasi
                            @break

                        @case('approved')
                            Disetujui
                            @break

                        @case('rejected')
                            Ditolak
                            @break

                    @endswitch

                </span>

            </div>

        </div>

    </section>

    {{-- INFORMASI PEMILIK DAN TOKO --}}

    <div class="gm-ad-review-grid"
         style="margin-top: 22px;">

        <section class="gm-ad-card">

            <span class="eyebrow">
                OWNER INFORMATION
            </span>

            <h2>Informasi pemilik</h2>

            <dl class="gm-ad-information">

                <dt>Nama lengkap</dt>

                <dd>{{ $store->user?->name ?? '—' }}</dd>

                <dt>Email</dt>

                <dd>{{ $store->user?->email ?? '—' }}</dd>

                <dt>Nomor WhatsApp</dt>

                <dd>
                    {{ $store->phone ?? $store->user?->phone ?? '—' }}
                </dd>

                <dt>Role pengguna</dt>

                <dd>
                    {{ ucfirst($store->user?->role ?? '—') }}
                </dd>

                <dt>Status akun</dt>

                <dd>
                    {{ $store->user?->account_status === 'active'
                        ? 'Aktif'
                        : 'Tidak aktif' }}
                </dd>

            </dl>

        </section>

        <section class="gm-ad-card">

            <span class="eyebrow">
                STORE INFORMATION
            </span>

            <h2>Informasi toko</h2>

            <dl class="gm-ad-information">

                <dt>Nama toko</dt>

                <dd>{{ $store->store_name }}</dd>

                <dt>Alamat toko</dt>

                <dd>{{ $store->address ?? '—' }}</dd>

                <dt>Deskripsi toko</dt>

                <dd>{{ $store->description ?? '—' }}</dd>

                <dt>Tanggal pengajuan</dt>

                <dd>
                    {{ $store->created_at->format('d/m/Y H:i') }}
                </dd>

                <dt>Status operasional</dt>

                <dd>
                    @if($store->status !== 'approved')
                        Belum aktif
                    @elseif($store->operational_status === 'active')
                        Aktif
                    @else
                        Nonaktif
                    @endif
                </dd>

            </dl>

        </section>

    </div>

    {{-- VERIFIKASI KTP --}}

    <section class="gm-ad-card gm-ad-review-card">

        <span class="eyebrow">
            IDENTITY VERIFICATION
        </span>

        <h2>Dokumen identitas (KTP)</h2>

        <p>
            Dokumen ini bersifat rahasia dan hanya boleh
            digunakan untuk keperluan verifikasi Seller.
        </p>

        <div class="gm-ad-divider"></div>

        @if($store->ktp_path)

            <div class="gm-ktp-preview">

                <img
                    src="{{ route('admin.seller-applications.ktp', $store) }}"
                    alt="Dokumen identitas calon Seller"
                >

            </div>

            <a
                href="{{ route('admin.seller-applications.ktp', $store) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="gm-ad-button secondary"
            >
                Buka gambar ukuran penuh ↗
            </a>

        @else

            <div class="gm-ad-empty">

                <h3>Dokumen KTP belum tersedia</h3>

                <p>
                    Calon Seller belum memiliki dokumen
                    identitas yang dapat diperiksa.
                </p>

            </div>

        @endif

        <div class="gm-ad-divider"></div>

        <dl class="gm-ad-information">

            <dt>Persetujuan penggunaan data</dt>

            <dd>
                {{ $store->ktp_consent_at
                    ? 'Sudah memberikan persetujuan'
                    : 'Belum memberikan persetujuan' }}
            </dd>

            <dt>Status verifikasi identitas</dt>

            <dd>
                {{ $store->ktp_verified_at
                    ? 'Sudah diverifikasi'
                    : 'Belum diverifikasi' }}
            </dd>

        </dl>

    </section>

    {{-- KEPUTUSAN ADMIN --}}

    @if($store->status === 'pending')

        <section class="gm-ad-card gm-ad-review-card">

            <span class="eyebrow">
                ADMIN DECISION
            </span>

            <h2>Keputusan pengajuan</h2>

            <p>
                Pastikan seluruh informasi telah diperiksa
                sebelum mengambil keputusan.
            </p>

            <div class="gm-ad-divider"></div>

            {{-- PERSETUJUAN --}}

            @if(
                $store->ktp_path &&
                $store->ktp_consent_at &&
                $store->user?->account_status === 'active'
            )

                <form
                    method="POST"
                    action="{{ route('admin.seller-applications.approve', $store) }}"
                    onsubmit="return confirm('Setujui pengajuan Seller ini?')"
                >

                    @csrf
                    @method('PATCH')

                    <label class="gm-verify-checkbox">

                        <input
                            type="checkbox"
                            name="identity_verified"
                            value="1"
                            required
                        >

                        <span>
                            Saya telah memeriksa dokumen KTP
                            dan memastikan informasi pemilik
                            toko sesuai.
                        </span>

                    </label>

                    <button
                        type="submit"
                        class="gm-ad-button"
                    >
                        ✓ Setujui pengajuan
                    </button>

                </form>

            @else

                <div class="gm-settings-note warning">
                    Pengajuan belum dapat disetujui karena
                    dokumen, persetujuan identitas, atau
                    status akun belum memenuhi persyaratan.
                </div>

            @endif

            <div class="gm-ad-divider"></div>

            {{-- PENOLAKAN --}}

            <details class="gm-ad-rejection">

                <summary>
                    Tolak pengajuan Seller
                </summary>

                <form
                    method="POST"
                    action="{{ route('admin.seller-applications.reject', $store) }}"
                    onsubmit="return confirm('Tolak pengajuan Seller ini?')"
                >

                    @csrf
                    @method('PATCH')

                    <label for="rejection_reason">
                        Alasan penolakan *
                    </label>

                    <textarea
                        id="rejection_reason"
                        name="rejection_reason"
                        rows="4"
                        minlength="10"
                        maxlength="1000"
                        placeholder="Tuliskan alasan pengajuan belum dapat disetujui..."
                        required
                    >{{ old('rejection_reason') }}</textarea>

                    <small>
                        Alasan ini akan ditampilkan kepada
                        calon Seller agar dapat memperbaiki
                        pengajuannya.
                    </small>

                    <button
                        type="submit"
                        class="gm-ad-button reject"
                    >
                        Konfirmasi penolakan
                    </button>

                </form>

            </details>

        </section>

    @else

        {{-- RIWAYAT VERIFIKASI --}}

        <section class="gm-ad-card gm-ad-review-card">

            <span class="eyebrow">
                VERIFICATION HISTORY
            </span>

            <h2>Riwayat keputusan Admin</h2>

            <dl class="gm-ad-information">

                <dt>Keputusan</dt>

                <dd>
                    {{ $store->status === 'approved'
                        ? 'Pengajuan disetujui'
                        : 'Pengajuan ditolak' }}
                </dd>

                <dt>Diproses oleh</dt>

                <dd>
                    {{ $store->reviewer?->name ?? '—' }}
                </dd>

                <dt>Tanggal pemeriksaan</dt>

                <dd>
                    {{ $store->reviewed_at?->format('d/m/Y H:i') ?? '—' }}
                </dd>

                @if($store->status === 'rejected')

                    <dt>Alasan penolakan</dt>

                    <dd>
                        {{ $store->rejection_reason ?? '—' }}
                    </dd>

                @endif

            </dl>

        </section>

    @endif

</section>

@endsection
