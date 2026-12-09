@php
    $navLinks = [
        ['label' => 'Home', 'href' => '#home'],
        ['label' => 'Layanan', 'href' => '#layanan'],
        ['label' => 'Armada', 'href' => '#armada'],
        ['label' => 'Harga', 'href' => '#harga'],
        ['label' => 'Testimoni', 'href' => '#testimoni'],
        ['label' => 'Kontak', 'href' => '#kontak'],
    ];
    $generalMessage = 'Halo Jalisa Travel, saya ingin bertanya tentang layanan travel.';
@endphp

<header x-data="{ open: false, scrolled: false }"
        x-init="scrolled = window.scrollY > 24"
        x-on:scroll.window="scrolled = window.scrollY > 24"
        x-on:keydown.escape.window="open = false"
        class="fixed inset-x-0 top-0 z-50">
    <nav x-bind:class="scrolled ? 'border-b border-white/10 bg-navy-950/90 shadow-lg shadow-navy-950/40 backdrop-blur-xl' : 'border-b border-transparent bg-transparent'"
         class="transition-all duration-300">
        <div class="mx-auto flex h-20 w-full max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            {{-- Logo --}}
            <a href="#home" class="group flex items-center gap-3" aria-label="{{ config('travel.name') }} - Home">
                <span class="relative flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-gold-300 via-gold-400 to-gold-600 text-navy-950 shadow-lg shadow-gold-500/25 transition duration-300 group-hover:scale-105">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M21.5 15.5 13 11V5.25a1.25 1.25 0 1 0-2.5 0V11l-8.5 4.5v1.75l8.5-2.5v4.25l-2.25 1.75V22L12 21l2.75 1v-1.25L12.5 19v-4.25l9 2.5V15.5Z"/>
                    </svg>
                </span>
                <span class="leading-none">
                    <span class="block font-display text-xl font-bold tracking-tight text-white">
                        Jalisa<span class="text-gold-400"> Travel</span>
                    </span>
                    <span class="mt-1 block text-[10px] font-medium uppercase tracking-[0.28em] text-slate-400">Jabodetabek &amp; Tour</span>
                </span>
            </a>

            {{-- Desktop menu --}}
            <div class="hidden items-center gap-1 lg:flex">
                @foreach ($navLinks as $link)
                    <a href="{{ $link['href'] }}"
                       class="group relative rounded-full px-3.5 py-2 text-sm font-medium text-slate-200 transition hover:text-white">
                        {{ $link['label'] }}
                        <span class="absolute inset-x-3.5 -bottom-0.5 h-0.5 origin-left scale-x-0 rounded-full bg-gold-400 transition-transform duration-300 group-hover:scale-x-100"></span>
                    </a>
                @endforeach
            </div>

            <div class="hidden items-center gap-3 lg:flex">
                <a href="tel:+{{ preg_replace('/\D+/', '', config('travel.wa_number')) }}"
                   class="text-sm font-semibold text-slate-200 transition hover:text-gold-300">
                    {{ waNumberDisplay() }}
                </a>
                <x-wa-button :message="$generalMessage" size="sm">
                    Pesan Sekarang
                </x-wa-button>
            </div>

            {{-- Mobile toggle --}}
            <button type="button"
                    x-on:click="open = !open"
                    x-bind:aria-expanded="open"
                    aria-controls="mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/15 bg-white/5 text-white backdrop-blur transition hover:border-gold-400/50 hover:text-gold-300 lg:hidden">
                <svg x-show="!open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/>
                </svg>
                <svg x-show="open" x-cloak class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu"
             x-show="open"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="-translate-y-2 opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="translate-y-0 opacity-100"
             x-transition:leave-end="-translate-y-2 opacity-0"
             class="border-t border-white/10 bg-navy-950/95 backdrop-blur-xl lg:hidden">
            <div class="space-y-1 px-4 py-5 sm:px-6">
                @foreach ($navLinks as $link)
                    <a href="{{ $link['href'] }}"
                       x-on:click="open = false"
                       class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/5 hover:text-gold-300">
                        {{ $link['label'] }}
                        <svg class="h-4 w-4 text-slate-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                @endforeach

                <div class="pt-3">
                    <x-wa-button :message="$generalMessage" class="w-full" size="md">
                        Pesan Sekarang
                    </x-wa-button>
                </div>
            </div>
        </div>
    </nav>
</header>
