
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

            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
            <rect x="14" y="14" width="7" height="7" rx="1.5"/>

            @break

        @case('products')

            <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
            <path d="M3 8v9l9 5 9-5V8"/>
            <path d="M12 13v9"/>

            @break

        @case('kits')

            <rect x="3" y="8" width="18" height="13" rx="2"/>
            <path d="M3 12h18M12 8v13"/>
            <path d="M12 8C2 8 5-1 10 3l2 5Z"/>
            <path d="M12 8c10 0 7-9 2-5l-2 5Z"/>

            @break

        @case('orders')

            <rect x="5" y="5" width="14" height="16" rx="2"/>
            <path d="M9 5V3h6v2"/>
            <path d="M9 10h6M9 14h6M9 18h4"/>

            @break

        @case('chat')
            <path d="M21 11.5a9 9 0 0 1-13 8L3 21l1.5-5A9 9 0 1 1 21 11.5Z"/>
            @break

        @case('journal')

            <path d="M12 5C8 2 3 3 3 3v17s5-1 9 2c4-3 9-2 9-2V3s-5-1-9 2Z"/>
            <path d="M12 5v17"/>

            @break

        @case('store')

            <path d="M3 9l2-6h14l2 6"/>
            <path d="M3 9v2a3 3 0 0 0 6 0V9"/>
            <path d="M9 9v2a3 3 0 0 0 6 0V9"/>
            <path d="M15 9v2a3 3 0 0 0 6 0V9"/>
            <path d="M5 14v7h14v-7"/>
            <path d="M9 21v-6h6v6"/>

            @break

        @case('statistics')

            <path d="M3 3v18h18"/>
            <rect x="6" y="13" width="3" height="5" rx="1"/>
            <rect x="11" y="9" width="3" height="9" rx="1"/>
            <rect x="16" y="5" width="3" height="13" rx="1"/>

            @break

        @case('home')

            <path d="m3 10 9-7 9 7v11H3Z"/>
            <path d="M9 21v-8h6v8"/>

            @break

        @case('logout')

            <path d="M10 17l5-5-5-5"/>
            <path d="M15 12H3"/>
            <path d="M15 3h6v18h-6"/>

            @break

    @endswitch

</svg>
