
@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')

<section class="gm-cart-page">

    <a href="{{ route('shop') }}" class="gm-cart-back">
        <span>←</span> Lanjut belanja
    </a>

    <div class="gm-cart-heading">

        <span class="eyebrow">
            YOUR LITTLE GREEN BAG
        </span>

        <h1>Keranjang belanja<span>.</span></h1>

        <p>
            Selangkah lebih dekat dengan kebun impianmu.
        </p>

    </div>

    @if(empty($cart))

        <div class="gm-cart-empty">

            <div class="gm-empty-icon">
                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5">
                    <path d="M3 3h2l2.5 12h12L22 6H6"/>
                    <circle cx="9" cy="20" r="1.5"/>
                    <circle cx="19" cy="20" r="1.5"/>
                </svg>
            </div>

            <span class="eyebrow">
                NOTHING GROWING YET
            </span>

            <h2>Keranjangmu masih kosong.</h2>

            <p>
                Temukan produk berkebun favoritmu
                dan mulai perjalanan hijaumu.
            </p>

            <a href="{{ route('shop') }}"
               class="btn gm-checkout-btn">
                Mulai belanja →
            </a>

        </div>

    @else

        <form method="POST"
              action="{{ route('cart.update') }}"
              id="cart-update-form">

            @csrf
            @method('PATCH')

            <div class="gm-cart-layout">

                {{-- LEFT COLUMN --}}

                <div class="gm-cart-store-list">

                    {{-- SELECT ALL --}}

                    <div class="gm-select-all">

                        <label class="gm-cart-check-label">

                            <input
                                type="checkbox"
                                id="select-all"
                            >

                            <strong>
                                Pilih semua produk
                            </strong>

                        </label>

                        <span id="cart-count">
                            0 produk dipilih
                        </span>

                    </div>

                    {{-- STORE GROUPS --}}

                    @foreach($groupedCart as $storeId => $items)

                        <section class="gm-cart-products gm-store-group">

                            {{-- STORE HEADER --}}

                            <div class="gm-store-header">

                                <label class="gm-cart-check-label">

                                    <input
                                        type="checkbox"
                                        class="gm-store-checkbox"
                                    >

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

                                </label>

                                <span class="gm-store-item-count">
                                    {{ $items->count() }} produk
                                </span>

                            </div>

                            {{-- PRODUCTS --}}

                            @foreach($items as $item)
                                @php
                                    $id = (int) $item['product_id'];
                                @endphp

                                <article
                                    class="gm-cart-item gm-multi-item"
                                    data-price="{{ $item['price'] }}"
                                    data-available="{{ $item['available'] ? '1' : '0' }}"
                                >

                                    {{-- SELECT PRODUCT --}}

                                    <input
                                        type="checkbox"
                                        class="gm-item-checkbox"
                                        name="selected[]"
                                        form="cart-update-form"
                                        value="{{ (int) $item['product_id'] }}"
                                        aria-label="Pilih {{ $item['name'] }}"
                                        @checked($item['selected'])
                                        @disabled(!$item['available'])
                                    >

                                    {{-- PRODUCT IMAGE --}}

                                    <div class="gm-product-photo">

                                        @if(!empty($item['image']))

                                            <img
                                                src="{{ \App\Services\PublicMedia::url($item['image']) }}"
                                                alt="{{ $item['name'] }}"
                                                loading="lazy"
                                            >

                                        @else

                                            <span>🌱</span>

                                        @endif

                                    </div>

                                    {{-- PRODUCT INFO --}}

                                    <div class="gm-product-info">

                                        <span class="gm-product-name">
                                            {{ $item['name'] }}
                                        </span>

                                        <p class="gm-product-price">

                                            Rp {{ number_format($item['price'], 0, ',', '.') }}

                                        </p>

                                        <div class="gm-quantity">

                                            <button
                                                type="button"
                                                onclick="changeQuantity(this, -1)"
                                                aria-label="Kurangi jumlah"
                                                @disabled(!$item['available'])
                                            >
                                                −
                                            </button>

                                            <input
                                                type="number"
                                                name="quantities[{{ $id }}]"
                                                form="cart-update-form"
                                                value="{{ $item['quantity'] }}"
                                                min="1"
                                                max="{{ max(1, min(99, $item['stock'])) }}"
                                                step="1"
                                                aria-label="Jumlah {{ $item['name'] }}"
                                                @disabled(!$item['available'])
                                            >

                                            <button
                                                type="button"
                                                onclick="changeQuantity(this, 1)"
                                                aria-label="Tambah jumlah"
                                                @disabled(!$item['available'])
                                            >
                                                +
                                            </button>

                                        </div>

                                        @if(!$item['available'])

                                            <small class="gm-unavailable">
                                                Produk atau stok tidak tersedia.
                                            </small>

                                        @else

                                            <small class="gm-stock-label">
                                                Stok: {{ $item['stock'] }}
                                            </small>

                                        @endif

                                    </div>

                                    {{-- SUBTOTAL & REMOVE --}}

                                    <div class="gm-product-right">

                                        <span class="gm-subtotal-label">
                                            Subtotal
                                        </span>

                                        <strong class="gm-item-subtotal">

                                            Rp {{ number_format(
                                                $item['price'] * $item['quantity'],
                                                0, ',', '.'
                                            ) }}

                                        </strong>

                                        <button
                                            type="submit"
                                            form="remove-{{ $id }}"
                                            class="gm-remove-btn"
                                            onclick="return confirm('Hapus produk dari keranjang?')"
                                        >

                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.6"
                                                stroke-linecap="round"
                                                aria-hidden="true"
                                            >
                                                <path d="M3 6h18"/>
                                                <path d="M19 6l-1 14H6L5 6"/>
                                                <path d="M9 6V3h6v3"/>
                                                <path d="M10 10v6M14 10v6"/>
                                            </svg>

                                            Hapus

                                        </button>

                                    </div>

                                </article>

                            @endforeach

                            {{-- STORE SUBTOTAL --}}

                            <div class="gm-store-footer">

                                <span>Subtotal toko</span>

                                <strong class="gm-store-subtotal">
                                    Rp 0
                                </strong>

                            </div>

                        </section>

                    @endforeach

                    {{-- UPDATE BUTTON --}}

                    <div class="gm-cart-update-area">

                        <button
                            type="submit"
                            form="cart-update-form"
                            name="action"
                            value="update"
                            class="gm-update-btn"
                        >
                            Perbarui keranjang
                        </button>

                    </div>

                </div>

                {{-- RIGHT COLUMN --}}

                <aside class="gm-cart-summary">

                    <div class="gm-summary-heading">

                        <span class="eyebrow">
                            ALMOST YOURS
                        </span>

                        <h2>Ringkasan belanja</h2>

                    </div>

                    <div class="gm-summary-row">

                        <span>Produk dipilih</span>

                        <strong id="summary-quantity">
                            0 produk
                        </strong>

                    </div>

                    <div class="gm-summary-row">

                        <span>Jumlah toko</span>

                        <strong id="summary-stores">
                            0 toko
                        </strong>

                    </div>

                    <div class="gm-summary-row">

                        <span>Subtotal produk</span>

                        <strong id="cart-subtotal">

                            Rp {{ number_format($total, 0, ',', '.') }}

                        </strong>

                    </div>

                    <div class="gm-summary-row">

                        <span>Pengiriman</span>

                        <small>Dihitung per toko</small>

                    </div>

                    <div class="gm-summary-divider"></div>

                    <div class="gm-summary-total">

                        <span>Subtotal belanja</span>

                        <strong id="cart-total">

                            Rp {{ number_format($total, 0, ',', '.') }}

                        </strong>

                    </div>

                    <button
                        type="submit"
                        form="cart-update-form"
                            name="action"
                        value="checkout"
                        class="btn gm-checkout-btn"
                        id="cart-checkout"
                        disabled
                    >

                        <span id="checkout-text">
                            Lanjut checkout
                        </span>

                        <span>→</span>

                    </button>

                    <div class="gm-multi-notice">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M1 5h15v12H1z"/>
                            <path d="M16 9h4l3 3v5h-7"/>
                            <circle cx="5.5" cy="18" r="2.5"/>
                            <circle cx="18.5" cy="18" r="2.5"/>
                        </svg>

                        <p>
                            Produk dari toko berbeda
                            akan dikirim secara terpisah.
                        </p>

                    </div>

                </aside>

            </div>

        </form>

        {{-- REMOVE FORMS --}}

        @foreach($cart as $id => $item)

            <form
                id="remove-{{ $id }}"
                method="POST"
                action="{{ route('cart.remove', $id) }}"
                hidden
            >
                @csrf
                @method('DELETE')
            </form>

        @endforeach

    @endif

    <div class="gm-cart-bottom-note">
        ✿ Good things are growing.
    </div>

</section>

<script>

    const formatCartRupiah = value =>
        'Rp ' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(value);

    // UPDATE QUANTITY

    function changeQuantity(button, change) {

        const input = button
            .closest('.gm-quantity')
            .querySelector('input');

        const max = Number(input.max) || 99;

        const current = Number(input.value) || 1;

        input.value = Math.max(
            1,
            Math.min(max, current + change)
        );

        calculateMultiCart();
    }

    // CALCULATE TOTAL

    function calculateMultiCart() {

        let grandTotal = 0;
        let grandQuantity = 0;
        let totalStores = 0;

        document.querySelectorAll('.gm-store-group')
            .forEach(group => {

                let storeTotal = 0;
                let storeQuantity = 0;

                const enabledChecks = group.querySelectorAll(
                    '.gm-item-checkbox:not(:disabled)'
                );

                let checkedCount = 0;

                group.querySelectorAll('.gm-multi-item')
                    .forEach(item => {

                        const checkbox = item.querySelector(
                            '.gm-item-checkbox'
                        );

                        const input = item.querySelector(
                            '.gm-quantity input'
                        );

                        let quantity = Number(input.value) || 1;

                        if (!input.disabled) {

                            quantity = Math.max(
                                1,
                                Math.min(
                                    Number(input.max) || 99,
                                    Math.floor(quantity)
                                )
                            );

                            input.value = quantity;

                        }

                        const price = Number(item.dataset.price);

                        const subtotal = price * quantity;

                        item.querySelector('.gm-item-subtotal')
                            .textContent =
                                formatCartRupiah(subtotal);

                        item.classList.toggle(
                            'gm-item-unselected',
                            !checkbox.checked
                        );

                        if (
                            checkbox.checked &&
                            !checkbox.disabled
                        ) {
                            storeTotal += subtotal;
                            storeQuantity += quantity;
                            checkedCount++;
                        }

                    });

                const storeCheckbox = group.querySelector(
                    '.gm-store-checkbox'
                );

                storeCheckbox.disabled =
                    enabledChecks.length === 0;

                storeCheckbox.checked =
                    enabledChecks.length > 0 &&
                    checkedCount === enabledChecks.length;

                storeCheckbox.indeterminate =
                    checkedCount > 0 &&
                    checkedCount < enabledChecks.length;

                group.querySelector('.gm-store-subtotal')
                    .textContent = formatCartRupiah(storeTotal);

                grandTotal += storeTotal;
                grandQuantity += storeQuantity;

                if (storeQuantity > 0) {
                    totalStores++;
                }

            });

        const allChecks = document.querySelectorAll(
            '.gm-item-checkbox:not(:disabled)'
        );

        const allChecked = document.querySelectorAll(
            '.gm-item-checkbox:checked:not(:disabled)'
        );

        const selectAll = document.getElementById('select-all');

        if (!selectAll) return;

        selectAll.disabled = allChecks.length === 0;

        selectAll.checked =
            allChecks.length > 0 &&
            allChecks.length === allChecked.length;

        selectAll.indeterminate =
            allChecked.length > 0 &&
            allChecked.length < allChecks.length;

        document.getElementById('cart-count')
            .textContent = grandQuantity + ' produk dipilih';

        document.getElementById('summary-quantity')
            .textContent = grandQuantity + ' produk';

        document.getElementById('summary-stores')
            .textContent = totalStores + ' toko';

        document.getElementById('cart-subtotal')
            .textContent = formatCartRupiah(grandTotal);

        document.getElementById('cart-total')
            .textContent = formatCartRupiah(grandTotal);

        document.getElementById('checkout-text')
            .textContent = 'Checkout (' + grandQuantity + ')';

        document.getElementById('cart-checkout')
            .disabled = grandQuantity === 0;
    }

    // SELECT ALL PRODUCTS

    document.getElementById('select-all')
        ?.addEventListener('change', function () {

            document.querySelectorAll(
                '.gm-item-checkbox:not(:disabled)'
            ).forEach(checkbox => {
                checkbox.checked = this.checked;
            });

            calculateMultiCart();
        });

    // SELECT ALL PRODUCTS BY STORE

    document.querySelectorAll('.gm-store-checkbox')
        .forEach(checkbox => {

            checkbox.addEventListener('change', function () {

                this.closest('.gm-store-group')
                    .querySelectorAll(
                        '.gm-item-checkbox:not(:disabled)'
                    )
                    .forEach(item => {
                        item.checked = this.checked;
                    });

                calculateMultiCart();
            });

        });

    // INDIVIDUAL PRODUCT SELECTION

    document.querySelectorAll('.gm-item-checkbox')
        .forEach(checkbox => {

            checkbox.addEventListener(
                'change',
                calculateMultiCart
            );

        });

    // MANUAL QUANTITY INPUT

    document.querySelectorAll('.gm-quantity input')
        .forEach(input => {

            input.addEventListener(
                'change',
                calculateMultiCart
            );

        });

    calculateMultiCart();

</script>

@endsection
