@extends('layouts.app')

@section('title', 'Pembayaran QRIS')

@section('content')
@php
    $p = $order->manualQris;
@endphp

<div class="gm-fin gm-fin-payment">
    <h1>Pembayaran QRIS.</h1>
    <p>{{ $order->order_number }}</p>

    @include('finance.errors')

    <section class="gm-fin-card">
        <p>Total pembayaran</p>
        <h2>Rp{{ number_format($order->total, 0, ',', '.') }}</h2>

        @if ($order->payment_status === 'paid')
            <p class="gm-fin-status">
                Pembayaran terverifikasi. Pesanan sedang diproses.
            </p>

        @elseif ($order->payment_status === 'refunded')
            <p>Pengembalian dana selesai.</p>

        @elseif ($order->payment_status === 'cancelled')
            <p>
                Pesanan dibatalkan. Jika sudah membayar, hubungi Admin dan jangan bayar lagi.
            </p>

        @elseif (!$p)
            <p class="gm-fin-alert">
                Pesanan lama perlu rekonsiliasi Admin. Jangan bayar ulang sebelum transaksi dipastikan aman.
            </p>

        @elseif ($p->status === 'review')
            <p class="gm-fin-status">Menunggu verifikasi Admin</p>
            <p>Bukti sudah diterima. Jangan membayar lagi.</p>

            <a href="{{ route('qris.proof', $order) }}" target="_blank" rel="noopener">
                Lihat bukti pembayaran
            </a>

        @elseif (in_array($p->status, ['pending', 'rejected']))
            @if ($p->status === 'rejected')
                <p class="gm-fin-alert">
                    Bukti perlu diperbaiki: {{ $p->note }}.
                    Jangan bayar ulang jika dana sudah dikirim.
                </p>
            @endif

            @if ($p->deadline && $p->deadline->isFuture() && $p->status === 'pending')
                <img
                    class="gm-fin-qr"
                    src="{{ asset('images/qris/qris-growmate.jpg') }}"
                    alt="QRIS {{ $p->merchant }}"
                    style="max-width: 280px; width: 100%; height: auto; display: block; margin: 20px auto;"
                >

                <p>Merchant: <b>{{ $p->merchant }}</b></p>
                <p>
                    Scan QRIS dengan aplikasi pembayaran. Masukkan nominal tepat sesuai total di atas.
                </p>

                <p>
                    <a href="{{ asset('images/qris/qris-growmate.jpg') }}" target="_blank">
                        Buka gambar QRIS
                    </a>
                </p>

                <p>Batas pembayaran: {{ $p->deadline->format('d/m/Y H:i') }}</p>
                <p id="gm-fin-countdown" data-deadline="{{ $p->deadline->getTimestamp() * 1000 }}"></p>
            @else
                <p class="gm-fin-alert">
                    Jangan melakukan pembayaran baru. Jika sudah membayar, kirim bukti yang benar atau hubungi Admin.
                </p>
            @endif

            <form
                action="{{ route('qris.submit', $order) }}"
                method="POST"
                enctype="multipart/form-data"
                class="gm-fin-form"
            >
                @csrf

                <label>
                    Nomor referensi transaksi dari aplikasi pembayaran
                    <input
                        type="text"
                        name="reference"
                        required
                        maxlength="160"
                        value="{{ old('reference', $p->buyer_reference) }}"
                    >
                </label>

                <label>
                    Upload bukti pembayaran
                    <input
                        type="file"
                        name="proof"
                        accept="image/jpeg,image/png,image/webp"
                        required
                    >
                </label>

                <p>
                    JPG, PNG, WEBP, maks. 4 MB. Jangan unggah PIN, OTP, atau informasi yang tidak diperlukan.
                </p>

                <button type="submit" class="gm-fin-btn">
                    Kirim bukti pembayaran
                </button>
            </form>

        @else
            <p>Status: {{ $p->status }}</p>
        @endif

        <p>
            <a href="{{ route('payment.show', $order) }}">Muat ulang status</a>
            &middot;
            <a href="{{ route('orders.show', $order) }}">Lihat detail pesanan</a>
        </p>
    </section>
</div>

<script>
    const gmTimer = document.getElementById('gm-fin-countdown');

    if (gmTimer) {
        const tick = () => {
            let seconds = Math.max(
                0,
                Math.ceil((Number(gmTimer.dataset.deadline) - Date.now()) / 1000)
            );

            gmTimer.textContent = seconds
                ? `${Math.floor(seconds / 60)} menit ${seconds % 60} detik`
                : 'Waktu pembayaran habis. Muat ulang halaman; jangan bayar baru.';

            if (!seconds) {
                const qr = document.querySelector('.gm-fin-qr');
                if (qr) {
                    qr.setAttribute('hidden', 'hidden');
                }
            }
        };

        tick();
        setInterval(tick, 1000);
    }
</script>
@endsection