
<svg
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.6"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
>

    @switch($icon)

        @case('dashboard')

            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>

            @break

        @case('users')

            <circle cx="9" cy="7" r="4"/>
            <path d="M2 21v-3a7 7 0 0114 0v3"/>
            <path d="M17 3a4 4 0 010 8M22 21v-3a7 7 0 00-4-6"/>

            @break

        @case('products')
            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
            @break
        @case('store')

            <path d="M3 9l2-6h14l2 6"/>
            <path d="M3 9v2a3 3 0 006 0V9"/>
            <path d="M9 9v2a3 3 0 006 0V9"/>
            <path d="M15 9v2a3 3 0 006 0V9"/>
            <path d="M5 14v7h14v-7"/>
            <path d="M9 21v-6h6v6"/>

            @break

        @case('journal')

            <path d="M3 4h6a3 3 0 013 3v14H6a3 3 0 00-3 1z"/>
            <path d="M12 7a3 3 0 013-3h6v18a3 3 0 00-3-1h-6"/>

            @break

        @case('reports')

            <path d="M3 3v18h18"/>
            <path d="M8 16v-4M13 16V8M18 16V5"/>

            @break

    @endswitch

</svg>
