@php
    $travel = config('travel');
    $year = date('Y');
    $generalMessage = 'Halo Jalisa Travel, saya ingin bertanya tentang layanan travel.';
    $quickLinks = [
        ['label' => 'Layanan', 'href' => '#layanan'],
        ['label' => 'Armada', 'href' => '#armada'],
        ['label' => 'Harga &amp; Paket', 'href' => '#harga'],
        ['label' => 'Testimoni', 'href' => '#testimoni'],
        ['label' => 'Cara Pesan', 'href' => '#cara-pesan'],
    ];
@endphp

<footer class="relative overflow-hidden border-t border-white/10 bg-navy-950">
    <div class="pointer-events-none absolute -top-40 left-1/2 h-80 w-[42rem] -translate-x-1/2 rounded-full bg-gold-500/10 blur-3xl"></div>

    <div class="relative mx-auto w-full max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="#home" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-gold-300 via-gold-400 to-gold-600 text-navy-950 shadow-lg shadow-gold-500/25">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M21.5 15.5 13 11V5.25a1.25 1.25 0 1 0-2.5 0V11l-8.5 4.5v1.75l8.5-2.5v4.25l-2.25 1.75V22L12 21l2.75 1v-1.25L12.5 19v-4.25l9 2.5V15.5Z"/>
                        </svg>
                    </span>
                    <span class="font-display text-xl font-bold text-white">Jalisa<span class="text-gold-400"> Travel</span></span>
                </a>

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-slate-400">
                    {{ $travel['tagline'] }}. Solusi transportasi &amp; private tour terpercaya untuk perjalanan yang lebih nyaman.
                </p>

                <div class="mt-6 flex items-center gap-2.5">
                    @foreach ($travel['socials'] as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                           aria-label="{{ $social['label'] }}"
                           class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-300 transition hover:border-gold-400/50 hover:bg-gold-400/10 hover:text-gold-300">
                            @switch($social['icon'])
                                @case('instagram')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069Zm0-2.163C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0Zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324Zm0 10.162a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881Z"/></svg>
                                @break
                                @case('facebook')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073c0 6.027 4.388 11.02 10.125 11.927v-8.437H7.078v-3.49h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.49h-2.796v8.437C19.612 23.094 24 18.1 24 12.073Z"/></svg>
                                @break
                                @case('tiktok')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 1 1-2.05-2.77V9.42a6.34 6.34 0 1 0 5.5 6.28V8.93a8.24 8.24 0 0 0 4.77 1.52V7.02a4.83 4.83 0 0 1-1-.33Z"/></svg>
                                @break
                                @case('youtube')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814ZM9.545 15.568V8.432L15.818 12l-6.273 3.568Z"/></svg>
                                @break
                            @endswitch
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Navigasi</h3>
                <ul class="mt-5 space-y-3 text-sm text-slate-400">
                    @foreach ($quickLinks as $link)
                        <li>
                            <a href="{{ $link['href'] }}" class="transition hover:text-gold-300">{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-sm font-semibold uppercase tracking-wider text-white">Kontak</h3>
                <ul class="mt-5 space-y-4 text-sm text-slate-400">
                    <li class="flex gap-3">
                        <span class="mt-0.5 text-gold-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zM12.05 21.785h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884Z"/></svg>
                        </span>
                        <a href="{{ waLink($generalMessage) }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-gold-300">
                            {{ waNumberDisplay() }}
                        </a>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 text-gold-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                        </span>
                        <a href="mailto:{{ $travel['email'] }}" class="transition hover:text-gold-300">{{ $travel['email'] }}</a>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 text-gold-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                        </span>
                        <span>{{ $travel['address'] }}</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 text-gold-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        </span>
                        <span>{{ $travel['hours'] }}</span>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <p class="text-sm font-semibold text-white">Butuh kendaraan hari ini?</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-400">Tim kami siap membantu 24 jam. Chat sekarang dan dapatkan penawaran terbaik.</p>
                    <x-wa-button :message="$generalMessage" class="mt-4 w-full" size="sm">
                        Chat WhatsApp
                    </x-wa-button>
                </div>
            </div>
        </div>

        <div class="mt-14 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-7 text-xs text-slate-500 sm:flex-row">
            <p>&copy; {{ $year }} {{ $travel['name'] }}. Seluruh hak cipta dilindungi.</p>
            <p class="flex items-center gap-1.5">
                Dibuat dengan
                <svg class="h-3.5 w-3.5 text-gold-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35Z"/></svg>
                untuk perjalanan Anda
            </p>
        </div>
    </div>
</footer>
