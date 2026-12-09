@extends('layouts.app')

@section('title', config('travel.name').' — '.config('travel.tagline'))
@section('meta_description', config('travel.name').' melayani penjemputan area Jabodetabek, antar jemput bandara, sewa mobil + driver, dan private tour Puncak & Bandung. Harga transparan, driver profesional, siap 24 jam. Pesan cepat via WhatsApp.')

@section('content')
    @php
        $travel = config('travel');
        $generalMessage = 'Halo Jalisa Travel, saya ingin bertanya tentang layanan travel.';
        $bookingMessage = 'Halo Jalisa Travel, saya ingin pesan layanan travel. Mohon info ketersediaan dan harga.';
        $avatarGradients = [
            'from-gold-400 to-amber-600',
            'from-sky-400 to-blue-600',
            'from-emerald-400 to-teal-600',
            'from-rose-400 to-pink-600',
        ];
    @endphp

    {{-- ============================ HERO ============================ --}}
    <section id="home" class="relative overflow-hidden bg-navy-950">
        <div class="pointer-events-none absolute inset-0 bg-grid opacity-60"></div>
        <div class="pointer-events-none absolute -left-32 top-24 h-96 w-96 rounded-full bg-gold-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 top-1/3 h-[28rem] w-[28rem] rounded-full bg-sky-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-navy-950 to-transparent"></div>

        <div class="relative mx-auto grid w-full max-w-7xl items-center gap-14 px-4 pb-24 pt-32 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:gap-10 lg:px-8 lg:pb-32 lg:pt-40">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-gold-400/30 bg-gold-400/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] text-gold-200">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-gold-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-gold-400"></span>
                    </span>
                    Travel &amp; Private Tour Jabodetabek
                </span>

                <h1 class="mt-6 font-display text-4xl font-bold leading-[1.08] tracking-tight text-white text-balance sm:text-5xl xl:text-6xl">
                    Perjalanan Nyaman,
                    <span class="text-gold-400">Penjemputan Tepat Waktu</span>
                    di Jabodetabek
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                    {{ $travel['name'] }} — solusi transportasi &amp; private tour terpercaya. Antar jemput bandara,
                    sewa harian, hingga perjalanan luar kota dengan driver profesional.
                </p>

                <div class="mt-9 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-wa-button :message="$bookingMessage" size="lg">
                        Pesan via WhatsApp
                    </x-wa-button>
                    <a href="#armada"
                       class="inline-flex items-center justify-center gap-2 rounded-full border border-white/20 bg-white/5 px-7 py-3.5 text-base font-semibold text-white backdrop-blur transition duration-300 hover:border-gold-400/60 hover:bg-white/10">
                        Lihat Armada
                        <x-icon name="arrow-down" class="h-4 w-4" />
                    </a>
                </div>

                <ul class="mt-9 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-slate-300">
                    <li class="inline-flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-gold-400/15 text-gold-300">
                            <x-icon name="check" class="h-3 w-3" />
                        </span>
                        500+ Pelanggan Puas
                    </li>
                    <li class="inline-flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-gold-400/15 text-gold-300">
                            <x-icon name="check" class="h-3 w-3" />
                        </span>
                        Layanan 24 Jam
                    </li>
                    <li class="inline-flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-gold-400/15 text-gold-300">
                            <x-icon name="check" class="h-3 w-3" />
                        </span>
                        Harga Transparan
                    </li>
                </ul>
            </div>

            <div class="relative mx-auto w-full max-w-xl">
                <div class="absolute inset-6 -z-10 rounded-full bg-gold-500/20 blur-3xl"></div>

                <div class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-gradient-to-br from-white/[0.07] to-white/[0.01] p-2.5 shadow-2xl shadow-navy-950/60">
                    <div class="overflow-hidden rounded-[1.6rem] bg-navy-900/60">
                        <img src="{{ asset('images/banner-jalisa.jpg') }}"
                             alt="Armada premium {{ $travel['name'] }}"
                             class="aspect-[2/1] w-full object-cover">
                    </div>
                </div>

                <div class="absolute -left-3 top-10 hidden items-center gap-3 rounded-2xl border border-white/10 bg-navy-900/90 px-4 py-3 shadow-xl backdrop-blur sm:flex">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-400/15 text-gold-300">
                        <x-icon name="clock" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-xs text-slate-400">Selalu</p>
                        <p class="text-sm font-semibold text-white">Tepat Waktu</p>
                    </div>
                </div>

                <div class="absolute -right-3 bottom-10 hidden items-center gap-3 rounded-2xl border border-white/10 bg-navy-900/90 px-4 py-3 shadow-xl backdrop-blur sm:flex">
                    <div class="flex -space-x-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gold-400 text-[11px] font-bold text-navy-950 ring-2 ring-navy-900">RW</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-500 text-[11px] font-bold text-white ring-2 ring-navy-900">DP</span>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500 text-[11px] font-bold text-white ring-2 ring-navy-900">SK</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-1 text-gold-400">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.6l2.47 5.01 5.53.8-4 3.9.94 5.5L10 14.2l-4.94 2.6.94-5.5-4-3.9 5.53-.8L10 1.6z"/></svg>
                            @endfor
                        </div>
                        <p class="mt-0.5 text-xs font-semibold text-white">4.9 / 5.0</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================ STATS ============================ --}}
    <section class="relative z-20 mx-auto -mt-14 w-full max-w-6xl px-4 sm:px-6 lg:px-8" aria-label="Statistik Jalisa Travel">
        <div class="grid grid-cols-2 gap-px overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-2xl shadow-navy-950/50 backdrop-blur md:grid-cols-4">
            @foreach ($stats as $stat)
                <div class="bg-navy-900/70 px-5 py-7 text-center">
                    <p class="font-display text-3xl font-bold text-gold-300 sm:text-4xl">{{ $stat['value'] }}</p>
                    <p class="mt-1.5 text-[11px] font-medium uppercase tracking-[0.16em] text-slate-400">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============================ KEUNGGULAN ============================ --}}
    <section id="keunggulan" class="relative bg-navy-950 py-24 sm:py-28">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">Keunggulan</span>
                <h2 class="section-title mt-4">Kenapa Memilih {{ $travel['name'] }}?</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-400 sm:text-base">
                    Kami tidak hanya mengantar Anda dari titik A ke titik B. Kami memastikan setiap perjalanan
                    terasa aman, nyaman, dan bebas repot.
                </p>
            </div>

            <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($advantages as $index => $item)
                    <div class="group relative overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-b from-white/[0.06] to-white/[0.02] p-6 transition duration-300 hover:-translate-y-1 hover:border-gold-400/40 hover:shadow-xl hover:shadow-gold-500/5">
                        <span class="absolute right-5 top-4 font-display text-4xl font-bold text-white/5">0{{ $index + 1 }}</span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-gold-400/10 text-gold-300 ring-1 ring-gold-400/20 transition group-hover:bg-gold-400/20">
                            <x-icon name="{{ $item['icon'] }}" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-5 font-display text-lg font-semibold text-white">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-400">{{ $item['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================ LAYANAN ============================ --}}
    <section id="layanan" class="relative overflow-hidden border-y border-white/5 bg-navy-900/40 py-24 sm:py-28">
        <div class="pointer-events-none absolute -right-20 top-10 h-72 w-72 rounded-full bg-gold-500/10 blur-3xl"></div>
        <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <span class="section-eyebrow">Layanan Kami</span>
                    <h2 class="section-title mt-4">Satu Travel, Semua Kebutuhan Perjalanan</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-400 sm:text-base">
                        Dari jemputan bandara hingga private tour keluarga, pilih layanan yang paling sesuai.
                    </p>
                </div>
                <x-wa-button :message="$generalMessage" variant="outline" size="md" class="shrink-0">
                    Konsultasi Gratis
                </x-wa-button>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <article class="group flex gap-4 rounded-2xl border border-white/10 bg-white/[0.03] p-6 transition duration-300 hover:-translate-y-1 hover:border-gold-400/30 hover:bg-white/[0.06]">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-gold-400/20 to-gold-600/10 text-gold-300 ring-1 ring-gold-400/20">
                            <x-icon name="{{ $service['icon'] }}" class="h-6 w-6" />
                        </span>
                        <div>
                            <h3 class="font-display text-lg font-semibold text-white">{{ $service['title'] }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-slate-400">{{ $service['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================ ARMADA ============================ --}}
    <section id="armada" class="relative bg-navy-950 py-24 sm:py-28">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">Galeri Armada</span>
                <h2 class="section-title mt-4">Pilih Kendaraan Favorit Anda</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-400 sm:text-base">
                    Semua unit terawat, bersih, dan sudah termasuk driver. Klik tombol di setiap unit untuk
                    cek ketersediaan langsung via WhatsApp.
                </p>
            </div>

            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cars as $car)
                    <x-car-card :car="$car" />
                @endforeach

                <article class="group relative flex flex-col items-center justify-center overflow-hidden rounded-3xl border border-dashed border-gold-400/30 bg-gradient-to-br from-gold-400/[0.08] to-transparent p-8 text-center transition duration-300 hover:border-gold-400/60 hover:from-gold-400/[0.14]">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gold-400/15 text-gold-300 ring-1 ring-gold-400/25">
                        <x-icon name="phone" class="h-7 w-7" />
                    </span>
                    <h3 class="mt-5 font-display text-xl font-bold text-white">Butuh Armada Lain?</h3>
                    <p class="mt-2 max-w-xs text-sm leading-relaxed text-slate-400">
                        Kami juga menyediakan unit lain untuk rombongan besar. Tanyakan kebutuhan Anda.
                    </p>
                    <x-wa-button :message="'Halo Jalisa Travel, saya ingin menanyakan ketersediaan armada lain untuk kebutuhan perjalanan saya.'" class="mt-6" size="md">
                        Tanya Ketersediaan
                    </x-wa-button>
                </article>
            </div>
        </div>
    </section>

    {{-- ============================ HARGA ============================ --}}
    <section id="harga" class="relative overflow-hidden border-y border-white/5 bg-navy-900/40 py-24 sm:py-28">
        <div class="pointer-events-none absolute -left-24 bottom-0 h-80 w-80 rounded-full bg-gold-500/10 blur-3xl"></div>
        <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-12 lg:grid-cols-[0.85fr_1.15fr] lg:gap-14">
                <div class="lg:sticky lg:top-28">
                    <span class="section-eyebrow">Harga &amp; Paket</span>
                    <h2 class="section-title mt-4">Harga Transparan, Tanpa Biaya Tersembunyi</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-400 sm:text-base">
                        Pilih paket yang paling pas untuk kebutuhan Anda. Belum yakin? Tim kami siap membantu
                        merekomendasikan paket terbaik sesuai rute dan jumlah penumpang.
                    </p>

                    <div class="mt-7 flex items-start gap-3 rounded-2xl border border-gold-400/20 bg-gold-400/[0.06] p-5">
                        <span class="mt-0.5 text-gold-300">
                            <x-icon name="shield" class="h-5 w-5" />
                        </span>
                        <p class="text-sm leading-relaxed text-slate-300">
                            Harga sudah termasuk driver berpengalaman. BBM dan tol menyesuaikan paket yang dipilih.
                            Konfirmasi detail via WhatsApp sebelum pemesanan.
                        </p>
                    </div>

                    <x-wa-button :message="'Halo Jalisa Travel, saya ingin konsultasi paket travel yang cocok untuk kebutuhan saya.'" size="lg" class="mt-7">
                        Konsultasi Paket
                    </x-wa-button>
                </div>

                <div class="overflow-hidden rounded-3xl border border-white/10 bg-navy-950/60 shadow-2xl shadow-navy-950/40">
                    <div class="border-b border-white/10 px-5 py-5 sm:px-6">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h3 class="font-display text-lg font-semibold text-white">Daftar Paket Populer</h3>
                                <p class="mt-1 text-xs text-slate-400">Harga per paket, dapat disesuaikan dengan kebutuhan.</p>
                            </div>
                            <span class="hidden rounded-full bg-gold-400/10 px-3 py-1 text-[11px] font-semibold text-gold-300 ring-1 ring-gold-400/20 sm:inline-flex">
                                Update 2026
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="hidden bg-white/[0.03] text-[11px] uppercase tracking-wider text-slate-400 sm:table-header-group">
                                <tr>
                                    <th class="px-5 py-4 font-semibold sm:px-6">Paket</th>
                                    <th class="px-3 py-4 font-semibold">Harga</th>
                                    <th class="px-5 py-4 text-right font-semibold sm:px-6">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @foreach ($packages as $package)
                                    @php
                                        $packagePrice = rupiah($package['price']);
                                        $packageMessage = "Halo Jalisa Travel, saya tertarik paket {$package['name']} ({$package['desc']}) seharga {$packagePrice}. Mohon info ketersediaan dan detailnya.";
                                    @endphp
                                    <tr class="group transition {{ ! empty($package['highlight']) ? 'bg-gold-400/[0.07] hover:bg-gold-400/[0.11]' : 'hover:bg-white/[0.03]' }}">
                                        <td class="px-5 py-5 sm:px-6">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="font-display text-base font-semibold text-white">{{ $package['name'] }}</span>
                                                @if (! empty($package['highlight']))
                                                    <span class="rounded-full bg-gold-400 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-navy-950">Terpopuler</span>
                                                @endif
                                            </div>
                                            <p class="mt-1 text-xs leading-relaxed text-slate-400">{{ $package['desc'] }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-5">
                                            <span class="font-display text-base font-bold text-gold-300">{{ $packagePrice }}</span>
                                            <span class="block text-[11px] text-slate-500">per paket</span>
                                        </td>
                                        <td class="px-5 py-5 text-right sm:px-6">
                                            <x-wa-button :message="$packageMessage" size="sm">
                                                Pesan
                                            </x-wa-button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="border-t border-white/10 px-5 py-4 text-center text-xs text-slate-500 sm:px-6">
                        Harga dapat berubah pada hari libur nasional. Hubungi kami untuk penawaran terbaru.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================ TESTIMONI ============================ --}}
    <section id="testimoni" class="relative bg-navy-950 py-24 sm:py-28">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">Testimoni</span>
                <h2 class="section-title mt-4">Cerita Pelanggan Kami</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-400 sm:text-base">
                    Kepuasan pelanggan adalah alasan kami terus meningkatkan layanan.
                </p>
            </div>

            <div class="mt-14 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($testimonials as $testimonial)
                    @php
                        $initials = collect(preg_split('/\s+/', trim($testimonial['name'])))
                            ->map(fn ($word) => mb_substr($word, 0, 1))
                            ->take(2)
                            ->implode('');
                        $gradient = $avatarGradients[$loop->index % count($avatarGradients)];
                    @endphp
                    <figure class="relative flex flex-col rounded-2xl border border-white/10 bg-white/[0.03] p-6 transition duration-300 hover:border-gold-400/30 hover:bg-white/[0.05]">
                        <div class="flex items-center gap-1 text-gold-400">
                            @for ($star = 1; $star <= 5; $star++)
                                <svg class="h-4 w-4 {{ $star <= $testimonial['rating'] ? 'text-gold-400' : 'text-slate-600' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M10 1.6l2.47 5.01 5.53.8-4 3.9.94 5.5L10 14.2l-4.94 2.6.94-5.5-4-3.9 5.53-.8L10 1.6z"/>
                                </svg>
                            @endfor
                        </div>

                        <blockquote class="mt-4 flex-1 text-sm leading-relaxed text-slate-300">
                            “{{ $testimonial['message'] }}”
                        </blockquote>

                        <figcaption class="mt-6 flex items-center gap-3 border-t border-white/10 pt-5">
                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br {{ $gradient }} text-sm font-bold text-navy-950">
                                {{ $initials }}
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $testimonial['name'] }}</p>
                                <p class="text-xs text-slate-400">{{ $testimonial['role'] }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================ CARA PESAN ============================ --}}
    <section id="cara-pesan" class="relative border-y border-white/5 bg-navy-900/40 py-24 sm:py-28">
        <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">Cara Pesan</span>
                <h2 class="section-title mt-4">Pesan dalam 3 Langkah Mudah</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-400 sm:text-base">
                    Tidak perlu ribet. Cukup chat, konfirmasi, dan driver kami siap menjemput Anda.
                </p>
            </div>

            <div class="relative mt-16">
                <div class="pointer-events-none absolute left-[16.6%] right-[16.6%] top-8 hidden border-t border-dashed border-white/15 md:block"></div>

                <div class="grid gap-10 md:grid-cols-3">
                    @foreach ($steps as $step)
                        <div class="relative text-center">
                            <div class="relative mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-gold-400/30 bg-navy-950 text-gold-300 shadow-xl shadow-navy-950/40">
                                <x-icon name="{{ $step['icon'] }}" class="h-7 w-7" />
                                <span class="absolute -right-2 -top-2 flex h-7 w-7 items-center justify-center rounded-full bg-gold-400 text-[11px] font-bold text-navy-950">
                                    {{ $step['number'] }}
                                </span>
                            </div>
                            <h3 class="mt-5 font-display text-lg font-semibold text-white">{{ $step['title'] }}</h3>
                            <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-slate-400">{{ $step['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-14 text-center">
                <x-wa-button :message="$bookingMessage" size="lg">
                    Mulai Pesan Sekarang
                </x-wa-button>
            </div>
        </div>
    </section>

    {{-- ============================ CTA / KONTAK ============================ --}}
    <section id="kontak" class="relative overflow-hidden bg-navy-950 py-24 sm:py-28">
        <div class="pointer-events-none absolute left-1/2 top-0 h-96 w-[48rem] -translate-x-1/2 rounded-full bg-gold-500/10 blur-3xl"></div>

        <div class="relative mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-[2rem] border border-gold-400/20 bg-gradient-to-br from-navy-800 via-navy-900 to-navy-950 px-6 py-12 shadow-2xl shadow-navy-950/50 sm:px-10 lg:px-14 lg:py-16">
                <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-gold-400/10 blur-3xl"></div>

                <div class="relative grid items-center gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                    <div>
                        <span class="section-eyebrow">Kontak &amp; Reservasi</span>
                        <h2 class="mt-4 font-display text-3xl font-bold leading-tight text-white text-balance sm:text-4xl">
                            Siap Berangkat? Hubungi {{ $travel['name'] }} Sekarang
                        </h2>
                        <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-300 sm:text-base">
                            Tim kami siap membantu 24 jam setiap hari. Ceritakan kebutuhan perjalanan Anda,
                            kami akan merekomendasikan armada dan paket terbaik.
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <x-wa-button :message="$generalMessage" size="lg">
                                Chat WhatsApp Sekarang
                            </x-wa-button>
                            <a href="tel:+{{ preg_replace('/\D+/', '', $travel['wa_number']) }}"
                               class="inline-flex items-center justify-center gap-2 rounded-full border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white transition hover:border-gold-400/50 hover:bg-white/10">
                                <x-icon name="phone" class="h-4 w-4" />
                                {{ waNumberDisplay() }}
                            </a>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <a href="{{ waLink($generalMessage) }}" target="_blank" rel="noopener noreferrer"
                           class="group rounded-2xl border border-white/10 bg-white/5 p-5 transition hover:border-gold-400/40 hover:bg-white/10">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#25D366]/15 text-[#25D366]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.71.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zM12.05 21.785h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884Z"/></svg>
                            </span>
                            <p class="mt-4 text-[11px] uppercase tracking-wider text-slate-400">WhatsApp</p>
                            <p class="mt-1 text-sm font-semibold text-white group-hover:text-gold-300">{{ waNumberDisplay() }}</p>
                        </a>

                        <a href="mailto:{{ $travel['email'] }}"
                           class="group rounded-2xl border border-white/10 bg-white/5 p-5 transition hover:border-gold-400/40 hover:bg-white/10">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-400/15 text-gold-300">
                                <x-icon name="mail" class="h-5 w-5" />
                            </span>
                            <p class="mt-4 text-[11px] uppercase tracking-wider text-slate-400">Email</p>
                            <p class="mt-1 truncate text-sm font-semibold text-white group-hover:text-gold-300">{{ $travel['email'] }}</p>
                        </a>

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-400/15 text-gold-300">
                                <x-icon name="map-pin" class="h-5 w-5" />
                            </span>
                            <p class="mt-4 text-[11px] uppercase tracking-wider text-slate-400">Area Layanan</p>
                            <p class="mt-1 text-sm font-semibold text-white">{{ $travel['address'] }}</p>
                        </div>

                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gold-400/15 text-gold-300">
                                <x-icon name="clock" class="h-5 w-5" />
                            </span>
                            <p class="mt-4 text-[11px] uppercase tracking-wider text-slate-400">Jam Operasional</p>
                            <p class="mt-1 text-sm font-semibold text-white">{{ $travel['hours'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
