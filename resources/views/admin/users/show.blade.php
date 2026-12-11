
@extends('admin.layout')

@section('title', 'Detail Pengguna')

@section('content')

<section class="gm-ad-review gm-users-page">

    <a href="{{ route('admin.users') }}"
       class="gm-ad-back">

        ← Kembali ke daftar pengguna

    </a>

    <div class="gm-ad-heading">

        <span class="eyebrow">
            USER INFORMATION
        </span>

        <h1>Detail pengguna.</h1>

        <p>
            Informasi akun dan aktivitas pengguna Growmate.
        </p>

    </div>

    {{-- PROFILE HEADER --}}

    <section class="gm-ad-card">

        <div class="gm-user-profile">

            <div class="gm-user-profile-avatar">

                {{ mb_strtoupper(
                    mb_substr($user->name, 0, 1)
                ) }}

            </div>

            <div class="gm-user-profile-name">

                <h2>{{ $user->name }}</h2>

                <p>{{ $user->email }}</p>

                <span class="gm-user-role {{ $user->role }}">

                    {{ ucfirst($user->role) }}

                </span>

                <small>
                    USER #{{ $user->id }}
                </small>

            </div>

            <span class="gm-user-status {{ $user->account_status }}">

                <span class="gm-user-dot"></span>

                {{ $user->isSuspended()
                    ? 'Ditangguhkan'
                    : 'Aktif' }}

            </span>

        </div>

        <div class="gm-ad-divider"></div>

        <div class="gm-user-information-grid">

            <div>

                <small>Nama lengkap</small>

                <strong>{{ $user->name }}</strong>

            </div>

            <div>

                <small>Email</small>

                <strong>{{ $user->email }}</strong>

            </div>

            <div>

                <small>Nomor WhatsApp</small>

                <strong>{{ $user->phone ?? '—' }}</strong>

            </div>

            <div>

                <small>Tanggal pendaftaran</small>

                <strong>

                    {{ $user->created_at
                        ->locale('id')
                        ->translatedFormat('d F Y') }}

                </strong>

            </div>

            

            <div>

                <small>Role pengguna</small>

                <strong>{{ ucfirst($user->role) }}</strong>

            </div>

        </div>

    </section>

    {{-- INFORMASI TOKO --}}

    @if($user->store)

        <section class="gm-ad-card gm-ad-review-card">

            <span class="eyebrow">
                STORE INFORMATION
            </span>

            <h2>Informasi toko</h2>

            <dl class="gm-ad-information">

                <dt>Nama toko</dt>

                <dd>{{ $user->store->store_name }}</dd>

                <dt>Alamat toko</dt>

                <dd>{{ $user->store->address }}</dd>

                <dt>Status toko</dt>

                <dd>

                    @switch($user->store->status)

                        @case('approved')
                            Disetujui
                            @break

                        @case('pending')
                            Menunggu verifikasi
                            @break

                        @case('rejected')
                            Ditolak
                            @break

                        @default
                            Status lainnya

                    @endswitch

                </dd>

            </dl>

            <a
                href="{{ route('admin.seller-applications.show', $user->store) }}"
                class="gm-ad-button"
            >
                Lihat pengajuan toko →
            </a>

        </section>

    @endif

    {{-- ACCOUNT MANAGEMENT --}}

    <section class="gm-ad-card gm-ad-review-card">

        <h2>Pengelolaan akun</h2>

        @if($user->isSuspended())

            <div class="gm-user-suspension-note">

                <strong>Akun sedang ditangguhkan.</strong>

                <p>{{ $user->suspension_reason }}</p>

                <small>

                    Ditangguhkan pada:

                    {{ $user->suspended_at?->format('d/m/Y H:i') }}

                </small>

            </div>

            <form
                method="POST"
                action="{{ route('admin.users.activate', $user) }}"
                onsubmit="return confirm('Aktifkan kembali akun pengguna ini?')"
            >

                @csrf
                @method('PATCH')

                <button type="submit"
                        class="gm-ad-button">

                    Aktifkan kembali akun

                </button>

            </form>

        @else

            <p>
                Penangguhan membatasi akses akun
                tanpa menghapus data dan riwayat transaksi.
            </p>

            <details class="gm-ad-rejection">

                <summary>
                    Tangguhkan akun pengguna
                </summary>

                <form
                    method="POST"
                    action="{{ route('admin.users.suspend', $user) }}"
                    onsubmit="return confirm('Tangguhkan akun pengguna ini?')"
                >

                    @csrf
                    @method('PATCH')

                    <label for="suspension_reason">

                        Alasan penangguhan *

                    </label>

                    <textarea
                        name="suspension_reason"
                        id="suspension_reason"
                        minlength="10"
                        maxlength="1000"
                        rows="4"
                        placeholder="Jelaskan alasan penangguhan akun..."
                        required
                    >{{ old('suspension_reason') }}</textarea>

                    <small>
                        Penangguhan tidak akan menghapus
                        riwayat transaksi pengguna.
                    </small>

                    <button type="submit"
                            class="gm-ad-button reject">

                        Konfirmasi penangguhan

                    </button>

                </form>

            </details>

        @endif

    </section>

</section>

@endsection
