@extends('layouts.pelanggan')

@section('title', 'Detail Penyewaan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('pelanggan.penyewaan.index') }}" class="text-sm text-sky-700 hover:underline">&larr; Kembali</a>
        <div class="flex items-center gap-2">
            @include('partials.status-badge', ['status' => $penyewaan->status])
            <span class="font-mono text-sm text-slate-500">#{{ str_pad($penyewaan->id, 4, '0', STR_PAD_LEFT) }}</span>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="rounded-xl bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-semibold">Mobil yang Disewa</h2>
                <div class="flex flex-col gap-4 sm:flex-row">
                    <img src="{{ $penyewaan->mobil?->foto_url }}" alt="Foto mobil" class="h-32 w-48 rounded-lg object-cover">
                    <dl class="grid flex-1 gap-2 text-sm sm:grid-cols-2">
                        <div><dt class="text-slate-500">Mobil</dt><dd class="font-medium">{{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}</dd></div>
                        <div><dt class="text-slate-500">Plat Nomor</dt><dd class="font-mono">{{ $penyewaan->mobil?->plat_nomor }}</dd></div>
                        <div><dt class="text-slate-500">Jenis</dt><dd>{{ $penyewaan->mobil?->jenisMobil?->nama_jenis ?? '-' }}</dd></div>
                        <div><dt class="text-slate-500">Tahun</dt><dd>{{ $penyewaan->mobil?->tahun }}</dd></div>
                    </dl>
                </div>
            </div>

            @if ($penyewaan->pengembalian)
                <div class="rounded-xl bg-white p-5 shadow-sm">
                    <h2 class="mb-4 font-semibold">Pengembalian & Pembayaran</h2>
                    <dl class="grid gap-3 text-sm sm:grid-cols-2">
                        <div><dt class="text-slate-500">Tanggal Kembali Aktual</dt><dd>{{ $penyewaan->pengembalian->tanggal_kembali_aktual->format('d/m/Y') }}</dd></div>
                        <div><dt class="text-slate-500">Hari Terlambat</dt><dd>{{ $penyewaan->pengembalian->hari_terlambat }} hari</dd></div>
                        <div><dt class="text-slate-500">Biaya Sewa</dt><dd>Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-slate-500">Deposit</dt><dd>Rp {{ number_format((float) $penyewaan->deposit, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-slate-500">Denda</dt><dd class="text-rose-600">Rp {{ number_format((float) $penyewaan->pengembalian->denda, 0, ',', '.') }}</dd></div>
                        <div><dt class="text-slate-500">Total Bayar</dt><dd class="font-semibold">Rp {{ number_format((float) $penyewaan->pengembalian->total_bayar, 0, ',', '.') }}</dd></div>
                    </dl>
                </div>
            @endif
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-semibold">Rincian Sewa</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Tanggal Sewa</dt><dd>{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Lama Sewa</dt><dd>{{ $penyewaan->lama_sewa }} hari</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Rencana Kembali</dt><dd>{{ \Carbon\Carbon::parse($penyewaan->tanggal_rencana_kembali)->format('d/m/Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Petugas</dt><dd>{{ $penyewaan->petugas?->name ?? '-' }}</dd></div>
                <div class="flex justify-between border-t border-slate-100 pt-3"><dt class="text-slate-500">Biaya Sewa</dt><dd>Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Deposit</dt><dd>Rp {{ number_format((float) $penyewaan->deposit, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-semibold">
                    <dt>Total</dt>
                    <dd>Rp {{ number_format((float) $penyewaan->total_biaya + (float) $penyewaan->deposit, 0, ',', '.') }}</dd>
                </div>
            </dl>

            @if ($penyewaan->status === 'menunggu')
                <p class="mt-4 rounded-lg bg-amber-50 p-3 text-xs text-amber-800">Pengajuan Anda sedang menunggu persetujuan petugas.</p>
            @elseif ($penyewaan->status === 'disetujui')
                <p class="mt-4 rounded-lg bg-blue-50 p-3 text-xs text-blue-800">Pengajuan disetujui. Silakan ambil mobil sesuai jadwal.</p>
            @elseif ($penyewaan->status === 'berjalan')
                <p class="mt-4 rounded-lg bg-indigo-50 p-3 text-xs text-indigo-800">Penyewaan sedang berjalan.</p>
            @elseif ($penyewaan->status === 'selesai')
                <p class="mt-4 rounded-lg bg-emerald-50 p-3 text-xs text-emerald-800">Penyewaan selesai. Terima kasih.</p>
            @elseif ($penyewaan->status === 'batal')
                <p class="mt-4 rounded-lg bg-rose-50 p-3 text-xs text-rose-800">Pengajuan ditolak/dibatalkan.</p>
            @endif
        </div>
    </div>
@endsection
