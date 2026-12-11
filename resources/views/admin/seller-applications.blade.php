
@extends('admin.layout')

@section('title', 'Pengajuan Seller')

@section('content')

<section class="gm-admin-applications">

    <div class="gm-ad-heading">
        <span class="eyebrow">SELLER MANAGEMENT</span>

        <h1>Pengajuan Seller.</h1>

        <p>
            Kelola dan verifikasi pengajuan pembukaan toko Growmate.
        </p>
    </div>

    {{-- STATISTIK --}}

    <div class="gm-ad-stats">

        <a href="{{ route('admin.seller-applications') }}"
           class="gm-ad-stat">

            <span>Total pengajuan</span>
            <strong>{{ $stats['total'] }}</strong>
            <small>Seluruh pengajuan toko</small>

        </a>

        <a href="{{ route('admin.seller-applications', ['status' => 'pending']) }}"
           class="gm-ad-stat stat-pending">

            <span>Menunggu verifikasi</span>
            <strong>{{ $stats['pending'] }}</strong>
            <small>Memerlukan pemeriksaan Admin</small>

        </a>

        <a href="{{ route('admin.seller-applications', ['status' => 'approved']) }}"
           class="gm-ad-stat stat-approved">

            <span>Disetujui</span>
            <strong>{{ $stats['approved'] }}</strong>
            <small>Toko berhasil diverifikasi</small>

        </a>

        <a href="{{ route('admin.seller-applications', ['status' => 'rejected']) }}"
           class="gm-ad-stat stat-rejected">

            <span>Ditolak</span>
            <strong>{{ $stats['rejected'] }}</strong>
            <small>Pengajuan belum memenuhi syarat</small>

        </a>

    </div>

    {{-- DAFTAR PENGAJUAN --}}

    <section class="gm-ad-card">

        <div class="gm-ad-card-head">
            <h2>Daftar pengajuan toko</h2>
            <p>Periksa informasi toko dan identitas pemilik.</p>
        </div>

        {{-- SEARCH DAN FILTER --}}

        <form method="GET"
              action="{{ route('admin.seller-applications') }}"
              class="gm-ad-filters">

            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama toko, pemilik, atau email..."
            >

            <select name="status">

                <option value="all"
                    @selected($status === 'all')>
                    Semua status
                </option>

                <option value="pending"
                    @selected($status === 'pending')>
                    Menunggu verifikasi
                </option>

                <option value="approved"
                    @selected($status === 'approved')>
                    Disetujui
                </option>

                <option value="rejected"
                    @selected($status === 'rejected')>
                    Ditolak
                </option>

            </select>

            <button type="submit" class="gm-ad-button">
                Cari
            </button>

            <a href="{{ route('admin.seller-applications') }}"
               class="gm-ad-button secondary">
                Reset
            </a>

        </form>

        {{-- TABEL --}}

        <div class="gm-ad-table-wrap">

            <table class="gm-ad-table">

                <thead>
                    <tr>
                        <th>Nama toko</th>
                        <th>Pemilik toko</th>
                        <th>Tanggal pengajuan</th>
                        <th>Dokumen KTP</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($applications as $application)

                        <tr>

                            <td>

                                <div class="gm-ad-store">

                                    <div class="gm-ad-store-avatar">
                                        {{ mb_strtoupper(
                                            mb_substr(
                                                $application->store_name,
                                                0,
                                                1
                                            )
                                        ) }}
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $application->store_name }}
                                        </strong>

                                        <small>
                                            STORE #{{ $application->id }}
                                        </small>
                                    </div>

                                </div>

                            </td>

                            <td>

                                <strong>
                                    {{ $application->user?->name ?? '—' }}
                                </strong>

                                <small>
                                    {{ $application->user?->email ?? '—' }}
                                </small>

                            </td>

                            <td>
                                {{ $application->created_at->format('d/m/Y') }}
                            </td>

                            <td>

                                @if($application->ktp_path)

                                    <span class="gm-ad-document">
                                        ✓ Tersedia
                                    </span>

                                @else

                                    <span class="gm-ad-document missing">
                                        Belum tersedia
                                    </span>

                                @endif

                            </td>

                            <td>

                                <span class="gm-ad-status {{ $application->status }}">

                                    @switch($application->status)

                                        @case('pending')
                                            Menunggu verifikasi
                                            @break

                                        @case('approved')
                                            Disetujui
                                            @break

                                        @case('rejected')
                                            Ditolak
                                            @break

                                        @default
                                            Tidak diketahui

                                    @endswitch

                                </span>

                            </td>

                            <td>

                                <a href="{{ route(
                                    'admin.seller-applications.show',
                                    $application
                                ) }}"
                                   class="gm-ad-button">

                                    {{ $application->status === 'pending'
                                        ? 'Periksa'
                                        : 'Detail' }} →

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6">

                                <div class="gm-ad-empty">

                                    <h3>Belum ada pengajuan Seller</h3>

                                    <p>
                                        Pengajuan pembukaan toko akan
                                        ditampilkan di halaman ini.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="gm-ad-pagination">
            {{ $applications->links() }}
        </div>

    </section>

</section>

@endsection
