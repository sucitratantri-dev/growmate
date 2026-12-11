
@extends('admin.layout')

@section('title', 'Pendapatan Platform')

@section('content')

<section class="gm-reports-page">

    <div class="gm-ad-heading">

        <span class="eyebrow">
            PLATFORM REVENUE
        </span>

        <h1>Laporan Platform.</h1>

        <p>
            Pantau pendapatan komisi dari setiap
            produk yang terjual di Growmate.
        </p>

    </div>

    @include('admin.reports.tabs')

    {{-- STATISTIK PENDAPATAN --}}

    <div class="gm-ad-stats">

        <div class="gm-ad-stat">

            <span>Pendapatan komisi diakui</span>

            <strong class="gm-report-money">

                Rp{{ number_format(
                    $stats['earned'], 0, ',', '.'
                ) }}

            </strong>

            <small>Komisi dari pesanan selesai</small>

        </div>

        <div class="gm-ad-stat stat-pending">

            <span>Komisi tertunda</span>

            <strong class="gm-report-money">

                Rp{{ number_format(
                    $stats['pending'], 0, ',', '.'
                ) }}

            </strong>

            <small>Pesanan masih berlangsung</small>

        </div>

        <div class="gm-ad-stat stat-rejected">

            <span>Komisi ditahan</span>

            <strong class="gm-report-money">

                Rp{{ number_format(
                    $stats['held'], 0, ',', '.'
                ) }}

            </strong>

            <small>Transaksi dalam sengketa</small>

        </div>

        <div class="gm-ad-stat">

            <span>Tarif komisi saat ini</span>

            <strong>

                {{ rtrim(rtrim(
                    $settings->commission_rate,
                    '0'
                ), '.') }}%

            </strong>

            <small>Berlaku untuk transaksi baru</small>

        </div>

    </div>

    {{-- INFORMASI PENDAPATAN --}}

    <div class="gm-commission-info">

        <div class="gm-commission-info-icon">

            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v6M12 7h.01"/>
            </svg>

        </div>

        <div>

            <strong>Tentang pendapatan Growmate</strong>

            <p>
                Komisi dihitung berdasarkan nilai penjualan
                produk tanpa biaya pengiriman.
                Pendapatan diakui setelah pesanan selesai.
                Statistik di atas mencakup seluruh periode.
            </p>

        </div>

    </div>

    <section class="gm-ad-card gm-ops-space" style="margin-bottom:20px"><h2>Tren komisi diakui</h2><p>30 hari terakhir, mengikuti filter tabel. Hanya komisi yang masih berstatus diakui.</p><div class="gm-revenue-chart">@php($peak = max(1,(float)$daily->max('amount'))) @forelse($daily as $day)<div class="gm-revenue-row"><span>{{ $day->day }}</span><div class="gm-revenue-track"><div class="gm-revenue-bar" style="width:{{ max(0,min(100,(float)$day->amount/$peak*100)) }}%"></div></div><strong>Rp{{ number_format($day->amount,0,',','.') }}</strong></div>@empty<p>Belum ada komisi diakui dalam periode ini.</p>@endforelse</div></section>
    {{-- RIWAYAT KOMISI --}}

    <section class="gm-ad-card">

        <div class="gm-ad-card-head">

            <h2>Riwayat pendapatan komisi</h2><a class="gm-ad-button secondary" href="{{ route('admin.reports.export',request()->only(['search','status','from','to'])) }}">Unduh CSV</a>

            <p>
                Catatan pendapatan platform
                berdasarkan produk dan toko.
            </p>

        </div>

        {{-- PENCARIAN DAN FILTER --}}

        <form
            method="GET"
            action="{{ route('admin.reports.transactions') }}"
            class="gm-ad-filters gm-commission-filters"
        >

            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Cari produk, toko, atau referensi..."
                aria-label="Cari komisi"
            >

            <select
                name="status"
                aria-label="Status komisi"
            >

                <option value="all"
                    @selected($status === 'all')>
                    Semua status
                </option>

                <option value="earned"
                    @selected($status === 'earned')>
                    Diakui
                </option>

                <option value="pending"
                    @selected($status === 'pending')>
                    Tertunda
                </option>

                <option value="held"
                    @selected($status === 'held')>
                    Ditahan
                </option>

                <option value="reversed"
                    @selected($status === 'reversed')>
                    Dibatalkan
                </option>

            </select>

            <div class="gm-commission-date">

                <label for="from">
                    Tanggal mulai
                </label>

                <input
                    type="date"
                    id="from"
                    name="from"
                    value="{{ $from }}"
                >

            </div>

            <div class="gm-commission-date">

                <label for="to">
                    Tanggal akhir
                </label>

                <input
                    type="date"
                    id="to"
                    name="to"
                    value="{{ $to }}"
                >

            </div>

            <button type="submit"
                    class="gm-ad-button">

                Filter

            </button>

            <a
                href="{{ route('admin.reports.transactions') }}"
                class="gm-ad-button secondary"
            >

                Reset

            </a>

        </form>

        {{-- TABEL KOMISI --}}

        <div class="gm-ad-table-wrap">

            <table class="gm-ad-table gm-commission-table">

                <thead>

                    <tr>

                        <th>Produk</th>
                        <th>Nama toko</th>
                        <th>Qty</th>
                        <th>Nilai penjualan</th>
                        <th>Tarif</th>
                        <th>Komisi platform</th>
                        <th>Tanggal tercatat</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($commissions as $commission)

                        <tr>

                            <td>

                                <strong>
                                    {{ $commission->product_name }}
                                </strong>

                                <small>
                                    {{ $commission->reference_number }}
                                </small>

                            </td>

                            <td>

                                {{ $commission->store_name }}

                            </td>

                            <td>

                                {{ $commission->quantity }}

                            </td>

                            <td>

                                Rp{{ number_format(
                                    $commission->product_subtotal,
                                    0, ',', '.'
                                ) }}

                            </td>

                            <td>

                                <span class="gm-commission-rate">

                                    {{ rtrim(rtrim(
                                        $commission->commission_rate,
                                        '0'
                                    ), '.') }}%

                                </span>

                            </td>

                            <td>

                                <strong class="gm-commission-amount">

                                    Rp{{ number_format(
                                        $commission->commission_amount,
                                        0, ',', '.'
                                    ) }}

                                </strong>

                            </td>

                            <td>

                                {{ $commission->created_at->format('d/m/Y') }}

                                @if($commission->status === 'earned')

                                    <small>

                                        Diakui:
                                        {{ $commission->recognized_at?->format('d/m/Y') }}

                                    </small>

                                @endif

                            </td>

                            <td>

                                <span class="gm-commission-status {{ $commission->status }}">

                                    @switch($commission->status)

                                        @case('earned')
                                            Diakui
                                            @break

                                        @case('pending')
                                            Tertunda
                                            @break

                                        @case('held')
                                            Ditahan
                                            @break

                                        @case('reversed')
                                            Dibatalkan
                                            @break

                                        @default
                                            Tidak diketahui

                                    @endswitch

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="gm-ad-empty">

                                    <div class="gm-commission-empty-icon">

                                        <svg viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="15" rx="3"/>
                                            <path d="M3 9h18M16 14h2"/>
                                        </svg>

                                    </div>

                                    <h3>Belum ada catatan komisi</h3>

                                    <p>
                                        Komisi akan ditampilkan setelah
                                        transaksi baru berhasil dibayar,
                                        atau ketika data sesuai filter tersedia.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="gm-ad-pagination">

            {{ $commissions->links() }}

        </div>

    </section>

    {{-- KOMISI DIBATALKAN --}}

    <section class="gm-ad-card gm-commission-reversal">

        <div>

            <h2>Komisi dibatalkan</h2>

            <p>
                Total komisi yang tidak diakui
                karena pembatalan atau refund penuh.
            </p>

        </div>

        <strong>

            Rp{{ number_format(
                $stats['reversed'], 0, ',', '.'
            ) }}

        </strong>

    </section>

</section>

@endsection
