@props(['car'])

@php
    $message = "Halo Jalisa Travel, saya ingin pesan {$car['name']}. Mohon info ketersediaan dan harga.";
@endphp

<article class="group relative flex flex-col overflow-hidden rounded-3xl border border-white/10 bg-navy-900/60 shadow-2xl shadow-navy-950/40 transition duration-500 hover:-translate-y-2 hover:border-gold-400/40 hover:shadow-[0_30px_60px_-20px_rgba(212,175,55,0.35)]">
    <div class="relative aspect-[16/10] overflow-hidden bg-navy-800">
        <img src="{{ asset($car['image']) }}"
             alt="{{ $car['name'] }} - armada {{ config('travel.name') }}"
             loading="lazy"
             class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-110">
        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/80 via-navy-950/10 to-transparent"></div>

        <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-navy-950/70 px-3 py-1 text-[11px] font-semibold text-gold-200 ring-1 ring-white/10 backdrop-blur">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
            </svg>
            {{ $car['capacity'] }}
        </span>

        <span class="absolute right-4 top-4 inline-flex items-center gap-1 rounded-full bg-gold-400/90 px-3 py-1 text-[11px] font-bold text-navy-950 shadow-lg">
            Tersedia
        </span>
    </div>

    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <h3 class="font-display text-xl font-bold text-white">{{ $car['name'] }}</h3>

        @isset($car['description'])
            <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ $car['description'] }}</p>
        @endisset

        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach ($car['features'] as $feature)
                <li class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[11px] font-medium text-slate-300">
                    <svg class="h-3 w-3 text-gold-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.704 5.296a1 1 0 0 1 0 1.408l-7.5 7.5a1 1 0 0 1-1.408 0l-3.5-3.5a1 1 0 1 1 1.408-1.408L8.5 12.09l6.796-6.795a1 1 0 0 1 1.408 0Z" clip-rule="evenodd"/>
                    </svg>
                    {{ $feature }}
                </li>
            @endforeach
        </ul>

        <div class="mt-auto flex items-end justify-between border-t border-white/10 pt-5">
            <div>
                <p class="text-[11px] uppercase tracking-wider text-slate-500">Mulai dari</p>
                <p class="font-display text-lg font-bold text-gold-300">
                    {{ rupiah($car['price']) }}
                    <span class="text-xs font-medium text-slate-500">/hari</span>
                </p>
            </div>
            <span class="text-[11px] font-medium text-slate-500">Include driver</span>
        </div>

        <div class="mt-4">
            <x-wa-button :message="$message" class="w-full" size="md">
                Pesan Unit Ini
                <svg class="h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/>
                </svg>
            </x-wa-button>
        </div>
    </div>
</article>
