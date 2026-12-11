
@extends('admin.layout')

@section('title', 'Pengaturan Platform')

@section('content')

<section class="gm-reports-page">

    <div class="gm-ad-heading">

        <span class="eyebrow">
            PLATFORM MANAGEMENT
        </span>

        <h1>Laporan Platform.</h1>

        <p>
            Kelola kebijakan dan perkembangan
            marketplace Growmate.
        </p>

    </div>

    @include('admin.reports.tabs')

    <form
        method="POST"
        action="{{ route('admin.reports.settings.update') }}"
        id="platformSettingsForm"
    >

        @csrf
        @method('PATCH')

        <div class="gm-settings-grid">

            {{-- PENGATURAN KOMISI --}}

            <section class="gm-ad-card gm-settings-card">

                <div class="gm-settings-heading">

                    <div class="gm-settings-icon">

                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="15" rx="3"/>
                            <path d="M3 9h18M16 14h2"/>
                        </svg>

                    </div>

                    <div>

                        <h2>Komisi platform</h2>

                        <p>
                            Atur tarif komisi Growmate.
                        </p>

                    </div>

                </div>

                <div class="gm-ad-divider"></div>

                <div class="gm-settings-field">

                    <label for="commission_rate">
                        Persentase komisi
                    </label>

                    <div class="gm-settings-input">

                        <input
                            type="number"
                            name="commission_rate"
                            id="commission_rate"
                            min="0"
                            max="100"
                            step="0.01"
                            value="{{ old('commission_rate', $settings->commission_rate) }}"
                            required
                        >

                        <span>%</span>

                    </div>

                    <small>
                        Komisi dihitung dari nilai produk,
                        tidak termasuk biaya pengiriman.
                    </small>

                </div>

                {{-- SIMULASI KOMISI --}}

                <div class="gm-settings-simulation">

                    <span class="eyebrow">
                        COMMISSION SIMULATION
                    </span>

                    <div class="gm-settings-field">

                        <label for="simulation_amount">
                            Harga produk
                        </label>

                        <div class="gm-settings-input">

                            <span>Rp</span>

                            <input
                                type="number"
                                id="simulation_amount"
                                value="100000"
                                min="0"
                                step="1000"
                            >

                        </div>

                    </div>

                    <div class="gm-settings-result">

                        <small>
                            Pendapatan komisi Growmate
                        </small>

                        <strong id="platformCommission">
                            Rp5.000
                        </strong>

                    </div>

                    <div class="gm-ad-divider"></div>

                    <div class="gm-settings-result">

                        <small>
                            Pendapatan bersih produk Seller
                        </small>

                        <strong id="sellerRevenue">
                            Rp95.000
                        </strong>

                    </div>

                </div>

                <div class="gm-settings-note">

                    Tarif ini akan digunakan pada transaksi
                    baru saat checkout.
                    Tidak mengubah transaksi lama.

                </div>

            </section>

            {{-- KEBIJAKAN SELLER --}}

            <section class="gm-ad-card gm-settings-card">

                <div class="gm-settings-heading">

                    <div class="gm-settings-icon">

                        <svg viewBox="0 0 24 24">
                            <path d="M3 9l2-6h14l2 6"/>
                            <path d="M3 9v2a3 3 0 006 0V9"/>
                            <path d="M9 9v2a3 3 0 006 0V9"/>
                            <path d="M15 9v2a3 3 0 006 0V9"/>
                            <path d="M5 14v7h14v-7"/>
                            <path d="M9 21v-6h6v6"/>
                        </svg>

                    </div>

                    <div>

                        <h2>Kebijakan aktivitas Seller</h2>

                        <p>
                            Atur batas waktu operasional toko.
                        </p>

                    </div>

                </div>

                <div class="gm-ad-divider"></div>

                <h3>Seller baru tanpa produk</h3>

                <div class="gm-settings-field-row">

                    <label for="first_warning_days">
                        Peringatan pertama
                    </label>

                    <div class="gm-settings-input compact">

                        <input
                            type="number"
                            id="first_warning_days"
                            name="first_warning_days"
                            min="1"
                            max="365"
                            value="{{ old('first_warning_days', $settings->first_warning_days) }}"
                            required
                        >

                        <span>hari</span>

                    </div>

                </div>

                <div class="gm-settings-field-row">

                    <label for="final_warning_days">
                        Peringatan terakhir
                    </label>

                    <div class="gm-settings-input compact">

                        <input
                            type="number"
                            id="final_warning_days"
                            name="final_warning_days"
                            min="1"
                            max="365"
                            value="{{ old('final_warning_days', $settings->final_warning_days) }}"
                            required
                        >

                        <span>hari</span>

                    </div>

                </div>

                <div class="gm-settings-field-row">

                    <label for="no_product_limit_days">
                        Batas waktu tanpa upload produk
                    </label>

                    <div class="gm-settings-input compact">

                        <input
                            type="number"
                            id="no_product_limit_days"
                            name="no_product_limit_days"
                            min="1"
                            max="365"
                            value="{{ old('no_product_limit_days', $settings->no_product_limit_days) }}"
                            required
                        >

                        <span>hari</span>

                    </div>

                </div>

                <div class="gm-ad-divider"></div>

                <h3>Seller tidak aktif</h3>

                <div class="gm-settings-field-row">

                    <label for="inactivity_warning_days">
                        Peringatan ketidakaktifan
                    </label>

                    <div class="gm-settings-input compact">

                        <input
                            type="number"
                            id="inactivity_warning_days"
                            name="inactivity_warning_days"
                            min="1"
                            max="365"
                            value="{{ old('inactivity_warning_days', $settings->inactivity_warning_days) }}"
                            required
                        >

                        <span>hari</span>

                    </div>

                </div>

                <div class="gm-settings-field-row">

                    <label for="inactivity_limit_days">
                        Batas waktu tanpa aktivitas
                    </label>

                    <div class="gm-settings-input compact">

                        <input
                            type="number"
                            id="inactivity_limit_days"
                            name="inactivity_limit_days"
                            min="1"
                            max="365"
                            value="{{ old('inactivity_limit_days', $settings->inactivity_limit_days) }}"
                            required
                        >

                        <span>hari</span>

                    </div>

                </div>

                <div class="gm-ad-divider"></div>

                {{-- AUTO DEACTIVATION SWITCH --}}

                <div class="gm-settings-toggle-row">

                    <div>

                        <strong>
                            Penonaktifan otomatis
                        </strong>

                        <p>
                            Izinkan sistem menonaktifkan toko
                            yang melewati batas waktu.
                        </p>

                    </div>

                    <input
                        type="hidden"
                        name="auto_deactivate"
                        value="0"
                    >

                    <label class="gm-settings-switch">

                        <input
                            type="checkbox"
                            name="auto_deactivate"
                            value="1"
                            aria-label="Penonaktifan otomatis"
                            @checked(old('auto_deactivate', $settings->auto_deactivate))
                        >

                        <span></span>

                    </label>

                </div>

                <div class="gm-settings-note warning">

                    Pemeriksaan berjalan ketika Laravel Scheduler aktif. Seller menerima peringatan di Seller Center sebelum penonaktifan. Biarkan OFF sampai pengujian lokal selesai.

                </div>

            </section>

        </div>

        {{-- TRANSACTION PROTECTION --}}

        <section class="gm-ad-card gm-settings-protection">

            <div class="gm-settings-heading">

                <div class="gm-settings-icon">

                    <svg viewBox="0 0 24 24">
                        <path d="M12 2l9 4v6c0 5-9 10-9 10S3 17 3 12V6z"/>
                        <path d="m8 12 3 3 5-6"/>
                    </svg>

                </div>

                <div>

                    <h2>Perlindungan transaksi</h2>

                    <p>
                        Ketentuan wajib untuk sistem
                        penonaktifan Seller.
                    </p>

                </div>

            </div>

            <div class="gm-ad-divider"></div>

            <div class="gm-settings-protection-items">

                <span>
                    ✓ Riwayat transaksi tetap tersimpan
                </span>

                <span>
                    ✓ Seller tetap dapat berbelanja
                </span>

                <span>
                    ✓ Pesanan lama dapat diselesaikan
                </span>

                <span>
                    ✓ Toko nonaktif tidak menerima pesanan baru
                </span>

            </div>

        </section>

        {{-- SAVE SETTINGS --}}

        <div class="gm-settings-footer">

            <div>

                <strong>
                    Pengaturan platform
                </strong>

                <p>
                    Terakhir diperbarui:
                    {{ $settings->updated_at?->format('d/m/Y H:i') }}
                </p>

                <small>
                    Oleh:
                    {{ $settings->updater?->name ?? 'Sistem Growmate' }}
                </small>

            </div>

            <button
                type="submit"
                class="gm-ad-button gm-settings-save"
                onclick="return confirm('Simpan perubahan pengaturan platform?')"
            >

                Simpan pengaturan

            </button>

        </div>

    </form>

</section>

@endsection

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const commissionInput =
            document.getElementById('commission_rate');

        const simulationInput =
            document.getElementById('simulation_amount');

        const platformOutput =
            document.getElementById('platformCommission');

        const sellerOutput =
            document.getElementById('sellerRevenue');

        const rupiah = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0,
            minimumFractionDigits: 0
        });

        function calculateCommission() {

            const amount = Math.max(
                0,
                Number(simulationInput.value) || 0
            );

            const rate = Math.min(
                100,
                Math.max(
                    0,
                    Number(commissionInput.value) || 0
                )
            );

            const commission =
                Math.round(amount * rate / 100);

            const sellerRevenue =
                amount - commission;

            platformOutput.textContent =
                rupiah.format(commission);

            sellerOutput.textContent =
                rupiah.format(sellerRevenue);
        }

        commissionInput.addEventListener(
            'input',
            calculateCommission
        );

        simulationInput.addEventListener(
            'input',
            calculateCommission
        );

        calculateCommission();
    });
</script>

@endpush
