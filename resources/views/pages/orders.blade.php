
@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')

<section class="gm-orders-page">

    {{-- PAGE HEADING --}}

    <div class="gm-orders-heading">

        <span class="eyebrow">
            YOUR GREEN JOURNEY
        </span>

        <h1>Riwayat pesanan<span>.</span></h1>

        <p>
            Pantau perjalanan setiap pesananmu
            bersama Growmate.
        </p>

    </div>

    {{-- ORDER FILTER --}}

    <div class="gm-order-filters">

        <button type="button"
                class="gm-order-filter active"
                data-filter="all">
            Semua pesanan
        </button>

        <button type="button"
                class="gm-order-filter"
                data-filter="unpaid">
            Belum bayar
        </button>

        <button type="button"
                class="gm-order-filter"
                data-filter="processing">
            Diproses
        </button>

        <button type="button"
                class="gm-order-filter"
                data-filter="shipped">
            Dikirim
        </button>

        <button type="button"
                class="gm-order-filter"
                data-filter="completed">
            Selesai
        </button>

        <button type="button"
                class="gm-order-filter"
                data-filter="cancelled">
            Dibatalkan
        </button>

    </div>

    {{-- STATUS LABELS --}}

    @php

        $statusLabels = [
            'pending' => 'Menunggu pembayaran',
            'pending_payment' => 'Menunggu pembayaran',
            'awaiting_payment' => 'Menunggu pembayaran',
            'payment_setup_failed' => 'Pembayaran gagal disiapkan',
            'processing' => 'Sedang diproses',
            'shipped' => 'Dalam pengiriman',
            'completed' => 'Pesanan selesai',
            'cancelled' => 'Dibatalkan',
            'paid' => 'Pembayaran berhasil', 'refunded'=>'Dana dikembalikan',
        ];

        $paymentLabels = [
            'pending' => 'Belum dibayar',
            'paid' => 'Sudah dibayar',
            'failed' => 'Pembayaran gagal',
            'expired' => 'Kedaluwarsa',
            'expire' => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
            'cancel' => 'Dibatalkan',
            'deny' => 'Pembayaran ditolak',
            'refund' => 'Dana dikembalikan', 'refunded'=>'Dana dikembalikan',
        ];

    @endphp

    {{-- ORDER LIST --}}

    <div class="gm-orders-list">

        @forelse($orders as $o)

            <article
                class="gm-order-card"
                data-status="{{ $o->status }}"
                data-payment="{{ $o->payment_status }}"
            >

                {{-- ORDER HEADER --}}

                <div class="gm-order-header">

                    <div class="gm-order-identity">

                        <div class="gm-order-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M3 7h18v14H3z"/>
                                <path d="M3 7l3-4h12l3 4"/>
                                <path d="M12 3v4"/>
                                <path d="M9 12h6"/>
                            </svg>

                        </div>

                        <div>

                            <span class="gm-order-small">
                                NOMOR PESANAN
                            </span>

                            <strong class="gm-order-number">
                                {{ $o->order_number }}
                            </strong>

                            <span class="gm-order-date">
                                {{ $o->created_at->locale('id')->translatedFormat('d F Y') }}
                            </span>

                        </div>

                    </div>

                    <span class="gm-order-status status-{{ $o->status }}">

                        <span class="gm-status-dot"></span>

                        {{ $statusLabels[$o->status] ?? 'Status lainnya' }}

                    </span>

                </div>

                {{-- ORDER INFORMATION --}}

                <div class="gm-order-body">

                    <div class="gm-order-info">

                        <span>Total belanja</span>

                        <strong class="gm-order-price">
                            Rp {{ number_format($o->total, 0, ',', '.') }}
                        </strong>

                    </div>

                    <div class="gm-order-info">

                        <span>Jumlah jenis produk</span>

                        <strong class="gm-order-items">
                            {{ $o->items->count() }} produk
                        </strong>

                    </div>

                    <div class="gm-order-info">

                        <span>Status pembayaran</span>

                        <strong class="gm-payment-status payment-{{ $o->payment_status }}">

                            {{ $o->manualQris?->status==='review' ? 'Menunggu verifikasi' : ($o->manualQris?->status==='rejected' ? 'Perbaiki bukti pembayaran' : ($paymentLabels[$o->payment_status] ?? 'Status lainnya')) }}

                        </strong>

                    </div>

                </div>

                {{-- PAYMENT ERROR NOTICE --}}

                @if($o->status === 'payment_setup_failed')

                    <div class="gm-order-notice">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 8v5M12 16h.01"/>
                        </svg>

                        <p>
                            Pembayaran belum berhasil disiapkan.
                            Buka detail pesanan untuk melihat
                            informasi selengkapnya.
                        </p>

                    </div>

                @endif

                @if($o->sellerOrders->isNotEmpty())
                    <div class="gm-customer-order-stores">
                        @foreach($o->sellerOrders as $so)
                            <div><strong>{{ $so->store_name }}</strong><small>{{ $so->order_number }} · {{ ['processing'=>'Diproses','shipped'=>'Dikirim','completed'=>'Selesai','pending_payment'=>'Menunggu pembayaran','cancelled'=>'Dibatalkan'][$so->status]??ucfirst(str_replace('_',' ',$so->status)) }}</small>
                            @if($o->payment_status==='paid') @include('chat.start-button',['action'=>route('chat.order',$so),'label'=>'Chat Seller']) @endif</div>
                        @endforeach
                    </div>
                @endif
                {{-- ORDER FOOTER --}}

                <div class="gm-order-footer">

                    <span class="gm-order-footer-note">
                        ✿ A little closer to greener days.
                    </span>

                    @if($o->payment_status==='pending' && $o->manualQris)<a class="gm-order-detail" href="{{ route('payment.show',$o) }}">{{ $o->manualQris->status==='review'?'Lihat verifikasi':'Lanjut pembayaran' }} →</a>@endif
                    <a
                        href="{{ route('orders.show', $o) }}"
                        class="gm-order-detail"
                    >
                        Lihat detail <span>→</span>
                    </a>

                </div>

            </article>

        @empty

            {{-- EMPTY ORDER HISTORY --}}

            <div class="gm-orders-empty">

                <div class="gm-orders-empty-icon">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.3"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M3 7h18v14H3z"/>
                        <path d="M3 7l3-4h12l3 4"/>
                        <path d="M9 12h6"/>
                    </svg>

                </div>

                <span class="eyebrow">
                    SOMETHING GOOD IS GROWING
                </span>

                <h2>Belum ada pesanan.</h2>

                <p>
                    Perjalanan hijaumu dimulai dari
                    satu langkah kecil. Temukan produk
                    berkebun favoritmu sekarang.
                </p>

                <a
                    href="{{ route('shop') }}"
                    class="gm-order-detail"
                >
                    Mulai belanja <span>→</span>
                </a>

            </div>

        @endforelse

        {{-- EMPTY FILTER RESULT --}}

        <div class="gm-orders-empty"
             id="gm-filter-empty"
             hidden>

            <h2>Belum ada pesanan di halaman ini.</h2>

            <p>
                Coba pilih kategori atau halaman lainnya
                untuk melihat pesananmu.
            </p>

        </div>

    </div>

    {{-- PAGINATION --}}

    @if($orders->hasPages())

        <div class="gm-orders-pagination">
            {{ $orders->links() }}
        </div>

    @endif

    <div class="gm-orders-bottom">
        ✿ Every order is a little step toward greener days.
    </div>

</section>

{{-- FILTER SCRIPT --}}

<script>

    const orderFilters = document.querySelectorAll(
        '.gm-order-filter'
    );

    const orderCards = document.querySelectorAll(
        '.gm-order-card'
    );

    orderFilters.forEach(function(button) {

        button.addEventListener('click', function() {

            orderFilters.forEach(function(item) {
                item.classList.remove('active');
            });

            button.classList.add('active');

            const filter = button.dataset.filter;

            let visibleCount = 0;

            orderCards.forEach(function(card) {

                const status = card.dataset.status;
                const payment = card.dataset.payment;

                let visible = false;

                if (filter === 'all') {

                    visible = true;

                } else if (filter === 'unpaid') {

                    visible =
                        payment === 'pending' &&
                        status !== 'cancelled';

                } else {

                    visible = status === filter;

                }

                card.hidden = !visible;

                if (visible) {
                    visibleCount++;
                }

            });

            const empty = document.getElementById(
                'gm-filter-empty'
            );

            empty.hidden =
                orderCards.length === 0 ||
                visibleCount > 0;

        });

    });

</script>

@endsection
