
<nav class="gm-report-tabs">

    <a
        href="{{ route('admin.reports') }}"
        class="{{ request()->routeIs('admin.reports') && request('tab') !== 'sellers' ? 'active' : '' }}"
    >
        <svg viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>

        Ringkasan
    </a>

    <a
        href="{{ route('admin.reports.transactions') }}"
        class="{{ request()->routeIs('admin.reports.transactions') ? 'active' : '' }}"
    >
        <svg viewBox="0 0 24 24">
            <path d="M5 3h14v18l-3-2-4 2-4-2-3 2z"/>
            <path d="M9 8h6M9 12h6M9 16h4"/>
        </svg>
            Pendapatan Platform    
        </a>

    <a
        href="{{ route('admin.reports', ['tab' => 'sellers']) }}"
        class="{{ (request()->routeIs('admin.reports') && request('tab') === 'sellers') || request()->routeIs('admin.reports.stores.*') ? 'active' : '' }}"
    >
        <svg viewBox="0 0 24 24">
            <path d="M3 9l2-6h14l2 6"/>
            <path d="M3 9v2a3 3 0 006 0V9"/>
            <path d="M9 9v2a3 3 0 006 0V9"/>
            <path d="M15 9v2a3 3 0 006 0V9"/>
            <path d="M5 14v7h14v-7"/>
            <path d="M9 21v-6h6v6"/>
        </svg>

        Pengawasan Seller
    </a>

    <a
        href="{{ route('admin.reports.settings') }}"
        class="{{ request()->routeIs('admin.reports.settings*') ? 'active' : '' }}"
    >
        <svg viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="3"/>
            <path d="M12 2v3M12 19v3M2 12h3M19 12h3"/>
            <path d="M5 5l2 2M17 17l2 2M5 19l2-2M17 7l2-2"/>
            <circle cx="12" cy="12" r="8"/>
        </svg>

        Pengaturan
    </a>

    <a href="{{ route('admin.reports.disputes') }}" class="{{ request()->routeIs('admin.reports.disputes*')?'active':'' }}">Sengketa</a>
    <a href="{{ route('admin.reports.logs') }}" class="{{ request()->routeIs('admin.reports.logs')?'active':'' }}">Riwayat tindakan</a>
    <a href="{{ route('admin.reports.chat') }}" class="{{ request()->routeIs('admin.reports.chat*')?'active':'' }}">Laporan Chat</a>
</nav>
