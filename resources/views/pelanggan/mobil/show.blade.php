@extends('layouts.pelanggan')

@section('title', 'Detail Mobil')

@section('content')
    <div class="mb-4">
        <a href="{{ route('pelanggan.mobil.index') }}" class="text-sm text-sky-700 hover:underline">&larr; Kembali ke katalog</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="overflow-hidden rounded-xl bg-white shadow-sm">
            <img src="{{ $mobil->foto_url }}" alt="{{ $mobil->merk }} {{ $mobil->model }}" class="h-80 w-full object-cover">
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold">{{ $mobil->merk }} {{ $mobil->model }}</h1>
                    <p class="text-sm text-slate-500">{{ $mobil->jenisMobil?->nama_jenis }} · Tahun {{ $mobil->tahun }}</p>
                </div>
                @include('partials.status-badge', ['status' => $mobil->status])
            </div>

            <dl class="mt-5 space-y-3 text-sm">
                <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Plat Nomor</dt><dd class="font-mono">{{ $mobil->plat_nomor }}</dd></div>
                <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Jenis</dt><dd>{{ $mobil->jenisMobil?->nama_jenis ?? '-' }}</dd></div>
                <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Tahun</dt><dd>{{ $mobil->tahun }}</dd></div>
                <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">Tarif per Hari</dt><dd class="font-semibold text-sky-700">Rp {{ number_format((float) $mobil->tarif_per_hari, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd>{{ ucfirst($mobil->status) }}</dd></div>
            </dl>

            <div class="mt-6">
                @if ($mobil->status === 'tersedia')
                    <a href="{{ route('pelanggan.penyewaan.create', ['mobil' => $mobil->id]) }}" class="inline-block rounded-lg bg-sky-600 px-5 py-2.5 font-medium text-white hover:bg-sky-700">Ajukan Penyewaan</a>
                @else
                    <button type="button" disabled class="inline-block cursor-not-allowed rounded-lg bg-slate-300 px-5 py-2.5 font-medium text-slate-600">Mobil Sedang Disewa</button>
                @endif
            </div>
        </div>
    </div>
@endsection
