@extends('layouts.admin')

@section('title', 'Detail Penyewaan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.penyewaan.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke daftar</a>
        <div class="flex items-center gap-2">
            @include('partials.status-badge', ['status' => $penyewaan->status])
            <span class="font-mono text-sm text-slate-500">#{{ str_pad($penyewaan->id, 4, '0', STR_PAD_LEFT) }}</span>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="rounded-xl bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-semibold">Data Pelanggan</h2>
                <dl class="grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-slate-500">Nama</dt><dd class="font-medium">{{ $penyewaan->pelanggan?->user?->name ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Email</dt><dd>{{ $penyewaan->pelanggan?->user?->email ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">NIK</dt><dd>{{ $penyewaan->pelanggan?->nik ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">No. SIM</dt><dd>{{ $penyewaan->pelanggan?->no_sim ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Telepon</dt><dd>{{ $penyewaan->pelanggan?->telepon ?? '-' }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-slate-500">Alamat</dt><dd>{{ $penyewaan->pelanggan?->alamat ?? '-' }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-semibold">Data Mobil</h2>
                <dl class="grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-slate-500">Mobil</dt><dd class="font-medium">{{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}</dd></div>
                    <div><dt class="text-slate-500">Plat Nomor</dt><dd class="font-mono">{{ $penyewaan->mobil?->plat_nomor }}</dd></div>
                    <div><dt class="text-slate-500">Jenis</dt><dd>{{ $penyewaan->mobil?->jenisMobil?->nama_jenis ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">Tarif per Hari</dt><dd>Rp {{ number_format((float) $penyewaan->mobil?->tarif_per_hari, 0, ',', '.') }}</dd></div>
                </dl>
            </div>

            @if ($penyewaan->pengembalian)
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <h2 class="mb-4 font-semibold">Pengembalian</h2>
                    <dl class="grid gap-3 text-sm sm:grid-cols-2">
                        <div><dt class="text-slate-500">Tanggal Kembali Aktual</dt><dd>{{ $penyewaan->pengembalian->tanggal_kembali_aktual->format('d/m/Y') }}</dd></div>
                        <div><dt class="text-slate-500">Hari Terlambat</dt><dd>{{ $penyewaan->pengembalian->hari_terlambat }} hari</dd></div>
                        <div><dt class="text-slate-500">Denda</dt><dd>Rp {{ number_format((float) $penyewaan->pengembalian->denda, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-slate-500">Total Bayar</dt><dd class="font-semibold">Rp {{ number_format((float) $penyewaan->pengembalian->total_bayar, 0, ',', '.') }}</dd></div>
                    </dl>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="rounded-xl bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-semibold">Rincian</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Tanggal Sewa</dt><dd>{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Lama Sewa</dt><dd>{{ $penyewaan->lama_sewa }} hari</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Rencana Kembali</dt><dd>{{ \Carbon\Carbon::parse($penyewaan->tanggal_rencana_kembali)->format('d/m/Y') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Petugas</dt><dd>{{ $penyewaan->petugas?->name ?? '-' }}</dd></div>
                    <div class="border-t border-slate-100 pt-3 flex justify-between"><dt class="text-slate-500">Biaya Sewa</dt><dd>Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Deposit</dt><dd>Rp {{ number_format((float) $penyewaan->deposit, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-semibold">
                        <dt>Total</dt>
                        <dd>Rp {{ number_format((float) $penyewaan->total_biaya + (float) $penyewaan->deposit, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
