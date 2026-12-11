<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta name="google-site-verification" content="8OjUsslVwxaPCpwDZh_YwO5kplKBrxoV41Wogx83gT8" />
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('travel.name').' — '.config('travel.tagline'))</title>
        <meta name="description" content="@yield('meta_description', config('travel.name').' melayani penjemputan area Jabodetabek, antar jemput bandara, sewa mobil + driver, dan private tour dengan harga transparan. Pesan cepat via WhatsApp.')">
        <meta name="theme-color" content="#060f22">

        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ config('travel.name') }}">
        <meta property="og:title" content="@yield('title', config('travel.name').' — '.config('travel.tagline'))">
        <meta property="og:description" content="@yield('meta_description', config('travel.name').' melayani penjemputan area Jabodetabek, antar jemput bandara, sewa mobil + driver, dan private tour.')">
        <meta property="og:image" content="{{ asset('images/banner-jalisa.jpg') }}">
        <meta name="twitter:card" content="summary_large_image">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|playfair-display:600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="min-h-screen bg-navy-950 font-sans text-slate-200 antialiased selection:bg-gold-400/30 selection:text-gold-100">
        <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-gold-400 focus:px-4 focus:py-2 focus:text-navy-950">
            Lewati ke konten
        </a>

        <x-navbar />

        <main id="konten">
            @yield('content')
        </main>

        <x-footer />

        {{-- Floating WhatsApp --}}
        <div class="fixed bottom-5 right-5 z-50 sm:bottom-7 sm:right-7">
            <a href="{{ waLink('Halo Jalisa Trans, saya ingin bertanya tentang layanan travel.') }}"
               target="_blank" rel="noopener noreferrer"
               aria-label="Chat WhatsApp Jalisa Trans"
               class="group relative flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-[0_12px_35px_-8px_rgba(37,211,102,0.75)] transition duration-300 hover:scale-110 hover:bg-[#1ebe5b] sm:h-16 sm:w-16">
                <span class="absolute inset-0 -z-10 animate-ping rounded-full bg-[#25D366]/60"></span>
                <span class="absolute -inset-1 -z-10 rounded-full bg-[#25D366]/20"></span>
                <svg class="h-7 w-7 sm:h-8 sm:w-8" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zm-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884zm8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
                </svg>
                <span class="pointer-events-none absolute right-full mr-3 hidden whitespace-nowrap rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-navy-900 opacity-0 shadow-lg transition group-hover:opacity-100 sm:block">
                    Chat kami sekarang
                </span>
            </a>
        </div>

        @stack('scripts')
    </body>
</html>
