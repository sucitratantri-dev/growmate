
@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

<section class="gm-checkout-page">

    <a href="{{ route('cart') }}"
       class="gm-checkout-back">
        ← Kembali ke keranjang
    </a>

    <div class="gm-checkout-heading">

        <span class="eyebrow">
            ONE STEP CLOSER TO GREEN
        </span>

        <h1>Checkout<span>.</span></h1>

        <p>
            Lengkapi informasi pengiriman pesananmu.
        </p>

    </div>

    @if($errors->any())

        <div class="gm-checkout-error">

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach

        </div>

    @endif

    <form
        method="POST"
        action="{{ route('checkout.store') }}"
        id="gm-checkout-form"
    >

        @csrf
        <input type="hidden" name="checkout_token" value="{{ session('checkout_token') }}">

        <div class="gm-checkout-layout">

            {{-- LEFT COLUMN --}}

            <div class="gm-checkout-main">

                {{-- SHIPPING ADDRESS --}}

                <section class="gm-checkout-card">

                    <div class="gm-checkout-card-head">

                        <span class="gm-checkout-step">
                            01
                        </span>

                        <div>

                            <h2>Alamat pengiriman</h2>

                            <p>
                                Pastikan alamat tujuan
                                sudah benar.
                            </p>

                        </div>

                    </div>

                    <div class="gm-checkout-fields">

                        <div class="gm-checkout-field">

                            <label for="shipping_name">
                                Nama penerima
                            </label>

                            <input
                                type="text"
                                id="shipping_name"
                                name="shipping_name"
                                value="{{ old(
                                    'shipping_name',
                                    auth()->user()->name
                                ) }}"
                                required
                            >

                        </div>

                        <div class="gm-checkout-field">

                            <label for="shipping_phone">
                                Nomor WhatsApp
                            </label>

                            <input
                                type="tel"
                                id="shipping_phone"
                                name="shipping_phone"
                                value="{{ old(
                                    'shipping_phone',
                                    auth()->user()->phone
                                ) }}"
                                placeholder="08xxxxxxxxxx"
                                required
                            >

                        </div>

                        <div class="gm-checkout-field full-width">

                            <label for="shipping_address">
                                Alamat lengkap
                            </label>

                            <textarea
                                id="shipping_address"
                                name="shipping_address"
                                rows="4"
                                placeholder="Nama jalan, nomor rumah, kecamatan, kota, provinsi, dan kode pos"
                                required
                            >{{ old('shipping_address') }}</textarea>

                        </div>

                        <div class="gm-checkout-field full-width">

                            <label for="notes">
                                Catatan pengiriman
                                <small>(Opsional)</small>
                            </label>

                            <textarea
                                id="notes"
                                name="notes"
                                rows="2"
                                placeholder="Contoh: Rumah pagar hijau."
                            >{{ old('notes') }}</textarea>

                        </div>

                    </div>

                </section>

                {{-- ORDER ITEMS --}}

                <section class="gm-checkout-card">

                    <div class="gm-checkout-card-head">

                        <span class="gm-checkout-step">
                            02
                        </span>

                        <div>

                            <h2>Produk pesanan</h2>

                            <p>
                                Produk dikelompokkan
                                berdasarkan toko.
                            </p>

                        </div>

                    </div>

                    @foreach($groupedCart as $storeId => $items)

                        <div class="gm-checkout-store">

                            <div class="gm-checkout-store-head">

                                <div class="gm-checkout-store-name">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="M3 9l2-6h14l2 6"/>
                                        <path d="M3 9v2a3 3 0 006 0V9"/>
                                        <path d="M9 9v2a3 3 0 006 0V9"/>
                                        <path d="M15 9v2a3 3 0 006 0V9"/>
                                        <path d="M5 14v7h14v-7"/>
                                        <path d="M9 21v-6h6v6"/>
                                    </svg>

                                    <strong>
                                        {{ $items->first()['store_name'] }}
                                    </strong>

                                </div>

                                <span>
                                    {{ $items->count() }} jenis produk
                                </span>

                            </div>

                            @foreach($items as $item)

                                <article class="gm-checkout-item">

                                    <div class="gm-checkout-photo">

                                        @if(!empty($item['image']))

                                            <img
                                                src="{{ \App\Services\PublicMedia::url($item['image']) }}"
                                                alt="{{ $item['name'] }}"
                                            >

                                        @else

                                            <span>🌱</span>

                                        @endif

                                    </div>

                                    <div class="gm-checkout-item-info">

                                        <strong>
                                            {{ $item['name'] }}
                                        </strong>

                                        <small>

                                            {{ $item['quantity'] }} ×
                                            Rp {{ number_format(
                                                $item['price'],
                                                0, ',', '.'
                                            ) }}

                                        </small>

                                    </div>

                                    <strong class="gm-checkout-item-price">

                                        Rp {{ number_format(
                                            $item['subtotal'],
                                            0, ',', '.'
                                        ) }}

                                    </strong>

                                </article>

                            @endforeach

                            <div class="gm-checkout-shipping">

                                <div>

                                    <strong>
                                        Pengiriman standar
                                    </strong>

                                    <small>
                                        Ekspedisi ditentukan oleh Seller.
                                    </small>

                                </div>

                                <strong>

                                    Rp {{ number_format(
                                        $shippingPerStore,
                                        0, ',', '.'
                                    ) }}

                                </strong>

                            </div>

                            <div class="gm-checkout-store-total">

                                <span>Total pesanan toko</span>

                                <strong>

                                    Rp {{ number_format(
                                        $items->sum('subtotal')
                                        + $shippingPerStore,
                                        0, ',', '.'
                                    ) }}

                                </strong>

                            </div>

                        </div>

                    @endforeach

                </section>

            </div>

            {{-- RIGHT COLUMN --}}

            <aside class="gm-checkout-summary">

                <span class="eyebrow">
                    ALMOST YOURS
                </span>

                <h2>Ringkasan belanja</h2>

                <div class="gm-checkout-row">

                    <span>Jumlah produk</span>

                    <strong>
                        {{ $cart->sum('quantity') }} produk
                    </strong>

                </div>

                <div class="gm-checkout-row">

                    <span>Jumlah toko</span>

                    <strong>
                        {{ $groupedCart->count() }} toko
                    </strong>

                </div>

                <div class="gm-checkout-row">

                    <span>Subtotal produk</span>

                    <strong>

                        Rp {{ number_format(
                            $subtotal,
                            0, ',', '.'
                        ) }}

                    </strong>

                </div>

                <div class="gm-checkout-row">

                    <span>Total pengiriman</span>

                    <strong>

                        Rp {{ number_format(
                            $shipping,
                            0, ',', '.'
                        ) }}

                    </strong>

                </div>

                <div class="gm-checkout-divider"></div>

                <div class="gm-checkout-grand-total">

                    <span>Total pembayaran</span>

                    <strong>

                        Rp {{ number_format(
                            $total,
                            0, ',', '.'
                        ) }}

                    </strong>

                </div>

                {{-- PAYMENT METHOD --}}

                <div class="gm-checkout-payment">

                    <div class="gm-payment-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <rect x="3" y="3" width="7" height="7"/>
                            <rect x="14" y="3" width="7" height="7"/>
                            <rect x="3" y="14" width="7" height="7"/>
                            <path d="M14 14h3v3h4v4h-7v-3"/>
                        </svg>

                    </div>

                    <div>

                        <strong>QRIS</strong>

                        <small>
                            QRIS Growmate — verifikasi manual oleh Admin
                        </small>

                    </div>

                    <span class="gm-payment-selected">
                        ✓
                    </span>

                </div>

                <button
                    type="submit"
                    class="btn gm-place-order"
                    id="gm-order-submit"
                >
                    Buat pesanan <span>→</span>
                </button>

                <div class="gm-checkout-notice">

                    <strong>
                        Satu kali pembayaran.
                    </strong>

                    <p>
                        Pesanan dari toko yang berbeda
                        akan dikirim secara terpisah
                        oleh masing-masing Seller.
                    </p>

                </div>

            </aside>

        </div>

    </form>

    <div class="gm-checkout-bottom">
        ✿ Good things are about to grow.
    </div>

</section>

<script>
    document.getElementById('gm-checkout-form')
        .addEventListener('submit', function () {

            const button =
                document.getElementById('gm-order-submit');

            button.disabled = true;

            button.textContent = 'Membuat pesanan...';
        });

    window.addEventListener('pageshow', function () {

        const button =
            document.getElementById('gm-order-submit');

        button.disabled = false;
        button.innerHTML = 'Buat pesanan <span>→</span>';
    });
</script>

@endsection
