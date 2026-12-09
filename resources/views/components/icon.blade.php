@props(['name', 'class' => 'h-6 w-6'])

<svg {{ $attributes->merge(['class' => $class]) }}
     viewBox="0 0 24 24"
     fill="none"
     stroke="currentColor"
     stroke-width="1.6"
     stroke-linecap="round"
     stroke-linejoin="round"
     aria-hidden="true">
    @switch($name)
        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7.5V12l3 1.75" />
            @break

        @case('driver')
            <circle cx="12" cy="12" r="8.5" />
            <circle cx="12" cy="12" r="2.75" />
            <path d="M12 9.25V3.5M9.6 13.4 4.6 18.4M14.4 13.4l5 5" />
            @break

        @case('sparkle')
            <path d="M12 3.5 13.6 8l4.4 1.5-4.4 1.5L12 15.5 10.4 11 6 9.5 10.4 8 12 3.5Z" />
            <path d="M18.5 15.5 19.2 17.3 21 18l-1.8.7-.7 1.8-.7-1.8L16 18l1.8-.7.7-1.8Z" />
            @break

        @case('wallet')
            <path d="M3.5 7.5A2.5 2.5 0 0 1 6 5h12a2.5 2.5 0 0 1 2.5 2.5v9A2.5 2.5 0 0 1 18 19H6a2.5 2.5 0 0 1-2.5-2.5v-9Z" />
            <path d="M3.5 8.5h14a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-3a3 3 0 0 1 0-6h3" />
            <circle cx="17" cy="11.5" r=".6" fill="currentColor" stroke="none" />
            @break

        @case('plane')
            <path d="m3.5 13.5 7.5-3.2V5.3a1.2 1.2 0 0 1 2.4 0v5L21 13.5v1.7l-7.6-2.2v3.7l2 1.6v1.4L12 19l-3.4 1.2v-1.4l2-1.6v-3.7L3 15.2v-1.7Z" />
            @break

        @case('compass')
            <circle cx="12" cy="12" r="9" />
            <path d="m15.5 8.5-2 5-5 2 2-5 5-2Z" />
            @break

        @case('route')
            <circle cx="6" cy="18" r="2.2" />
            <circle cx="18" cy="6" r="2.2" />
            <path d="M8.2 18H14a3 3 0 0 0 0-6h-4a3 3 0 0 1 0-6h5.8" />
            @break

        @case('calendar')
            <rect x="3.5" y="5" width="17" height="15.5" rx="2.5" />
            <path d="M3.5 9.5h17M8 3v4M16 3v4" />
            <path d="M7.5 13h2M7.5 16.5h2M13 13h2M13 16.5h2" />
            @break

        @case('users')
            <circle cx="9" cy="8" r="3.2" />
            <path d="M3.5 20a5.5 5.5 0 0 1 11 0" />
            <path d="M16 5.2a3.2 3.2 0 0 1 0 6M17.5 14.3a5.4 5.4 0 0 1 3 4.9" />
            @break

        @case('umbrella')
            <path d="M12 3.5c-4.7 0-8.5 3.4-8.5 7.6h17c0-4.2-3.8-7.6-8.5-7.6Z" />
            <path d="M12 11.1V18a2.5 2.5 0 0 0 5 0" />
            @break

        @case('list')
            <rect x="4.5" y="3.5" width="15" height="17" rx="2.5" />
            <path d="M8 8h8M8 12h8M8 16h5" />
            @break

        @case('chat')
            <path d="M20.5 11.5a7.9 7.9 0 0 1-8 7.8 8.6 8.6 0 0 1-3.5-.7L4 20l1.3-4.2a7.6 7.6 0 0 1-1.3-4.3 7.9 7.9 0 0 1 8-7.8 7.9 7.9 0 0 1 8.5 7.8Z" />
            <path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01" />
            @break

        @case('flag')
            <path d="M5 21V4.5M5 4.5c4-2.2 7 2.2 11 0v8c-4 2.2-7-2.2-11 0" />
            @break

        @case('shield')
            <path d="M12 3.5 19 6v5.2c0 4-2.8 6.9-7 8.8-4.2-1.9-7-4.8-7-8.8V6l7-2.5Z" />
            <path d="m9 11.8 2 2 4-4" />
            @break

        @case('check')
            <path d="m5 12.5 4.5 4.5L19 7" />
            @break

        @case('phone')
            <path d="M6.6 3.8 9 3.2l1.6 3.8-1.8 1.4a11 11 0 0 0 5.8 5.8l1.4-1.8 3.8 1.6-.6 2.4a2.2 2.2 0 0 1-2.4 1.7C10.2 17.4 6.6 13.8 4.9 6.2a2.2 2.2 0 0 1 1.7-2.4Z" />
            @break

        @case('map-pin')
            <path d="M12 21s6.5-5.3 6.5-10.2A6.5 6.5 0 0 0 5.5 10.8C5.5 15.7 12 21 12 21Z" />
            <circle cx="12" cy="10.5" r="2.3" />
            @break

        @case('mail')
            <rect x="3.5" y="5.5" width="17" height="13" rx="2.5" />
            <path d="m4.5 7 7.5 5 7.5-5" />
            @break

        @case('arrow-right')
            <path d="M4.5 12h15M13.5 6l6 6-6 6" />
            @break

        @case('arrow-down')
            <path d="M12 4.5v15M6 13.5l6 6 6-6" />
            @break

        @default
            <circle cx="12" cy="12" r="9" />
    @endswitch
</svg>
