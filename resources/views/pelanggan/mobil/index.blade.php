@extends('layouts.pelanggan')

@section('title', 'Katalog Mobil')

@section('content')
    <form method="GET" action="{{ route('pelanggan.mobil.index') }}" class="mb-5 flex flex-wrap items-end gap-2">
        <div>
            <label class="mb-1 block text-xs text-slate-500">Merk</label>
            <select name="merk" class="rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                <option value="">Semua merk</option>
                @foreach ($merks as $merk)
                    <option value="{{ $merk }}" @selected(request('merk') === $merk)>{{ $merk }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs text-slate-500">Jenis</label>
            <select name="jenis_mobil_id" class="rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                <option value="">Semua jenis</option>
                @foreach ($jenisMobils as $jenis)
                    <option value="{{ $jenis->id }}" @selected((string) request('jenis_mobil_id') === (string) $jenis->id)>{{ $jenis->nama_jenis }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs text-slate-500">Status</label>
            <select name="status" class="rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                <option value="">Semua status</option>
                <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                <option value="disewa" @selected(request('status') === 'disewa')>Disewa</option>
            </select>
        </div>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
        <a href="{{ route('pelanggan.mobil.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:underline">Reset</a>
    </form>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($mobils as $mobil)
            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                <img src="{{ $mobil->foto_url }}" alt="{{ $mobil->merk }} {{ $mobil->model }}" class="h-44 w-full object-cover">
                <div class="p-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 class="font-semibold">{{ $mobil->merk }} {{ $mobil->model }}</h2>
                            <p class="text-xs text-slate-500">{{ $mobil->jenisMobil?->nama_jenis }} · {{ $mobil->tahun }}</p>
                        </div>
                        @include('partials.status-badge', ['status' => $mobil->status])
                    </div>
                    <p class="mt-2 font-mono text-xs text-slate-500">{{ $mobil->plat_nomor }}</p>
                    <p class="mt-3 text-lg font-bold text-sky-700">Rp {{ number_format((float) $mobil->tarif_per_hari, 0, ',', '.') }} <span class="text-xs font-normal text-slate-500">/ hari</span></p>
                    <div class="mt-4 flex items-center gap-3 text-sm">
                        <a href="{{ route('pelanggan.mobil.show', $mobil) }}" class="text-slate-600 hover:underline">Detail</a>
                        @if ($mobil->status === 'tersedia')
                            <a href="{{ route('pelanggan.penyewaan.create', ['mobil' => $mobil->id]) }}" class="rounded-lg bg-sky-600 px-3 py-1.5 font-medium text-white hover:bg-sky-700">Ajukan Sewa</a>
                        @else
                            <span class="text-slate-400">Sedang disewa</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-xl bg-white p-8 text-center text-slate-500 shadow-sm sm:col-span-2 xl:col-span-3">
                Tidak ada mobil yang sesuai filter.
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $mobils->links() }}</div>
@endsection
