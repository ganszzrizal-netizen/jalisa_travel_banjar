@extends('layouts.petugas')

@section('title', 'Proses Pengembalian')

@section('content')
    <div class="mb-4">
        <a href="{{ route('petugas.penyewaan.show', $penyewaan) }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke detail penyewaan</a>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <div class="rounded-xl bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-semibold">Form Pengembalian</h2>

                <form method="POST" action="{{ route('petugas.pengembalian.store', $penyewaan) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="mb-1 block text-sm font-medium">Tanggal Kembali Aktual</label>
                        <input type="date" name="tanggal_kembali_aktual" value="{{ old('tanggal_kembali_aktual', now()->toDateString()) }}" required
                            class="w-full max-w-xs rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        <p class="mt-1 text-xs text-slate-500">Denda dihitung otomatis jika melewati tanggal rencana kembali.</p>
                    </div>

                    <div class="rounded-lg bg-slate-50 p-4 text-sm">
                        <p class="font-medium text-slate-700">Rencana Kembali: {{ \Carbon\Carbon::parse($penyewaan->tanggal_rencana_kembali)->format('d/m/Y') }}</p>
                        <p class="mt-1 text-slate-500">Denda per hari terlambat: Rp {{ number_format((float) $penyewaan->mobil->tarif_per_hari * 0.5, 0, ',', '.') }}</p>
                    </div>

                    <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700" onclick="return confirm('Proses pengembalian ini?')">
                        Proses Pengembalian
                    </button>
                </form>
            </div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-semibold">Ringkasan</h2>
            <dl class="space-y-3 text-sm">
                <div><dt class="text-slate-500">Pelanggan</dt><dd class="font-medium">{{ $penyewaan->pelanggan?->user?->name ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Mobil</dt><dd>{{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}</dd></div>
                <div><dt class="text-slate-500">Plat Nomor</dt><dd class="font-mono">{{ $penyewaan->mobil?->plat_nomor }}</dd></div>
                <div><dt class="text-slate-500">Tanggal Sewa</dt><dd>{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</dd></div>
                <div><dt class="text-slate-500">Lama Sewa</dt><dd>{{ $penyewaan->lama_sewa }} hari</dd></div>
                <div><dt class="text-slate-500">Biaya Sewa</dt><dd>Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</dd></div>
                <div><dt class="text-slate-500">Deposit</dt><dd>Rp {{ number_format((float) $penyewaan->deposit, 0, ',', '.') }}</dd></div>
            </dl>
        </div>
    </div>
@endsection
