
@extends('layouts.app')

@section('title', 'Status Pengajuan Seller')

@section('content')

@php
    $approved = $store->status === 'approved';
    $rejected = $store->status === 'rejected';
@endphp

<section class="gm-application-page">

    <div class="gm-application-card">

        {{-- STATUS ICON --}}

        <div class="gm-application-icon {{ $store->status }}">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                @if($approved)

                    <circle cx="12" cy="12" r="9"/>
                    <path d="m8 12 3 3 5-6"/>

                @elseif($rejected)

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v6M12 17h.01"/>

                @else

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 6v6l4 2"/>

                @endif

            </svg>

        </div>

        <span class="eyebrow">
            GROW YOUR LITTLE BUSINESS
        </span>

        {{-- HEADING --}}

        @if($approved)

            <h1>Welcome, Growmate Seller!</h1>

            <p class="gm-application-description">
                Selamat! Pengajuan tokomu telah disetujui.
                Saatnya menumbuhkan bisnis hijaumu
                bersama Growmate.
            </p>

        @elseif($rejected)

            <h1>Let's try again.</h1>

            <p class="gm-application-description">
                Pengajuan tokomu belum dapat disetujui.
                Perbaiki informasi berdasarkan catatan Admin.
            </p>

        @else

            <h1>Selangkah lebih dekat.</h1>

            <p class="gm-application-description">
                Pengajuan tokomu telah diterima.
                Tim Growmate sedang memeriksa
                informasi dan dokumen identitasmu.
            </p>

        @endif

        {{-- STORE INFORMATION --}}

        <div class="gm-application-info">

            <div class="gm-application-row">

                <span>Nama toko</span>

                <strong>{{ $store->store_name }}</strong>

            </div>

            <div class="gm-application-row">

                <span>Nomor pengajuan</span>

                <strong>
                    GM-SLR-{{ str_pad($store->id, 4, '0', STR_PAD_LEFT) }}
                </strong>

            </div>

            <div class="gm-application-row">

                <span>Tanggal pendaftaran toko</span>

                <strong>
                    {{ $store->created_at
                        ->locale('id')
                        ->translatedFormat('d F Y') }}
                </strong>

            </div>

            <div class="gm-application-row">

                <span>Status pengajuan</span>

                <strong class="gm-application-badge {{ $store->status }}">

                    @if($approved)

                        Disetujui

                    @elseif($rejected)

                        Ditolak

                    @else

                        Menunggu verifikasi

                    @endif

                </strong>

            </div>

        </div>

        {{-- APPLICATION PROGRESS --}}

        @unless($rejected)

            <div class="gm-application-progress">

                <div class="gm-application-progress-item done">

                    <span>✓</span>

                    <small>Pengajuan dikirim</small>

                </div>

                <div class="gm-application-progress-line"></div>

                <div class="gm-application-progress-item {{ $approved ? 'done' : 'current' }}">

                    <span>{{ $approved ? '✓' : '2' }}</span>

                    <small>Verifikasi Admin</small>

                </div>

                <div class="gm-application-progress-line"></div>

                <div class="gm-application-progress-item {{ $approved ? 'done' : '' }}">

                    <span>{{ $approved ? '✓' : '3' }}</span>

                    <small>Seller aktif</small>

                </div>

            </div>

        @endunless

        {{-- REJECTION REASON --}}

        @if($rejected && $store->rejection_reason)

            <div class="gm-application-rejection">

                <strong>Catatan Admin</strong>

                <p>{{ $store->rejection_reason }}</p>

            </div>

        @endif

        {{-- ACTION BUTTONS --}}

        @if($approved)

            <a href="{{ route('seller.dashboard') }}"
               class="gm-application-button">

                Masuk ke Seller Center →

            </a>

            <a href="{{ route('shop') }}"
               class="gm-application-secondary">

                Kembali berbelanja

            </a>

        @elseif($rejected)

            <a href="{{ route('seller.register') }}"
               class="gm-application-button">

                Perbaiki dan ajukan ulang →

            </a>

            <a href="{{ route('home') }}"
               class="gm-application-secondary">

                Kembali ke beranda

            </a>

        @else

            <div class="gm-application-notice">

                Kamu tetap dapat berbelanja selama
                pengajuan toko sedang diperiksa.

            </div>

            <a href="{{ route('shop') }}"
               class="gm-application-button">

                Lanjut berbelanja →

            </a>

            <a href="{{ route('seller.application.status') }}"
               class="gm-application-secondary">

                ↻ Perbarui status pengajuan

            </a>

        @endif

        <div class="gm-application-footer">
            ✿ Beautiful things take time to grow.
        </div>

    </div>

</section>

@endsection
