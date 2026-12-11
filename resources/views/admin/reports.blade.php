
@extends('admin.layout')

@section('title', 'Laporan Platform')

@section('content')

<section class="gm-reports-page">

    <div class="gm-ad-heading">

        <span class="eyebrow">
            PLATFORM ANALYTICS
        </span>

        <h1>Laporan Platform.</h1>

        <p>
            Pantau transaksi, pertumbuhan bisnis,
            dan aktivitas Seller Growmate.
        </p>

    </div>

    @include('admin.reports.tabs')

    @if(request('tab') !== 'sellers')

    {{-- FINANCIAL OVERVIEW --}}

    <div class="gm-ad-stats">

        <div class="gm-ad-stat">

            <span>Penjualan produk tercatat (setelah refund)</span>

            <strong class="gm-report-money">
                Rp{{ number_format($stats['sales'], 0, ',', '.') }}
            </strong>

            <small>Transaksi yang telah dibayar</small>

        </div>

        <div class="gm-ad-stat">

            <span>Pendapatan komisi</span>

            <strong class="gm-report-money">

                Rp{{ number_format(
                    $stats['commission_earned'],
                    0, ',', '.'
                ) }}

            </strong>

            <small>

                Tertunda:
                Rp{{ number_format(
                    $stats['commission_pending'],
                    0, ',', '.'
                ) }}

            </small>
        </div>

        <div class="gm-ad-stat">

            <span>Total transaksi dibayar</span>

            <strong>{{ $stats['transactions'] }}</strong>

            <small>Pesanan dengan pembayaran berhasil</small>

        </div>

        <div class="gm-ad-stat">

            <span>Tarif komisi saat ini</span>

            <strong>
                {{ rtrim(rtrim($settings->commission_rate, '0'), '.') }}%
            </strong>

            <small>Berlaku untuk transaksi baru</small>

        </div>

    </div>

    {{-- MARKETPLACE HEALTH --}}

    <div class="gm-ad-heading">

        <h2>Kesehatan marketplace</h2>

        <p>Ringkasan perkembangan pengguna dan toko.</p>

    </div>

    <div class="gm-ad-stats">

        <div class="gm-ad-stat">

            <span>Customer</span>

            <strong>{{ $stats['customers'] }}</strong>

            <small>Pengguna dengan role Customer</small>

        </div>

        <div class="gm-ad-stat">

            <span>Seller aktif</span>

            <strong>{{ $stats['active_stores'] }}</strong>

            <small>Toko aktif dan terverifikasi</small>

        </div>

        <div class="gm-ad-stat">

            <span>Total produk</span>

            <strong>{{ $stats['products'] }}</strong>

            <small>Seluruh produk yang tercatat</small>

        </div>

        <div class="gm-ad-stat stat-rejected">

            <span>Toko nonaktif</span>

            <strong>{{ $stats['inactive_stores'] }}</strong>

            <small>Hak berjualan dinonaktifkan</small>

        </div>

    </div>

    @endif

    {{-- SELLER MONITORING --}}

    @if(request('tab') === 'sellers')

    <section class="gm-ad-card">

        <div class="gm-ad-card-head">

            <h2>Pengawasan Seller</h2>

            <p>
                Pantau toko yang belum memiliki produk
                atau tidak aktif dalam waktu lama.
            </p>

        </div>

        <div class="gm-ad-table-wrap">

            <table class="gm-ad-table">

                <thead>

                    <tr>
                        <th>Nama toko</th>
                        <th>Jumlah produk</th>
                        <th>Tanggal disetujui</th>
                        <th>Aktivitas terakhir</th>
                        <th>Status operasional</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($stores as $store)

                        <tr>

                            <td>

                                <strong>
                                    {{ $store->store_name }}
                                </strong>

                                <small>
                                    {{ $store->user?->name }}
                                </small>

                            </td>

                            <td>

                                {{ $store->products_count }} produk
@if($store->reactivation_requested_at)<small>Meminta aktivasi ulang</small>@endif
@if(!$store->first_product_uploaded_at && $store->final_warning_at)<small>Peringatan terakhir</small>@elseif(!$store->first_product_uploaded_at && $store->first_warning_at)<small>Peringatan pertama</small>@elseif($store->inactivity_warning_at && (!$store->last_activity_at || $store->last_activity_at->lte($store->inactivity_warning_at)))<small>Peringatan ketidakaktifan</small>@endif

                                @if($store->products_count === 0)

                                    <small class="gm-report-warning">
                                        Belum memiliki produk
                                    </small>

                                @endif

                            </td>

                            <td>

                                {{ $store->ktp_verified_at?->format('d/m/Y') ?? '—' }}

                            </td>

                            <td>

                                {{ $store->last_activity_at?->format('d/m/Y H:i') ?? 'Belum tercatat' }}

                            </td>

                            <td>

                                @if($store->operational_status === 'inactive')

                                    <span class="gm-user-status suspended">
                                        Nonaktif
                                    </span>

                                @elseif($store->user?->account_status !== 'active')

                                    <span class="gm-user-status suspended">
                                        Akun dibatasi
                                    </span>

                                @else

                                    <span class="gm-user-status active">
                                        Aktif
                                    </span>

                                @endif

                            </td>

                            <td>

                                <a
                                    href="{{ route('admin.reports.stores.show', $store) }}"
                                    class="gm-ad-button"
                                >
                                    Kelola toko →
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6">

                                <div class="gm-ad-empty">

                                    <h3>Belum ada Seller terverifikasi</h3>

                                    <p>
                                        Aktivitas Seller akan muncul
                                        setelah pengajuan disetujui.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="gm-ad-pagination">
            {{ $stores->links() }}
        </div>

    </section>

    @endif

</section>

@endsection
