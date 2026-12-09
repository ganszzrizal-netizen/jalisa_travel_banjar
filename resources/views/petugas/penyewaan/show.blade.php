@extends('layouts.petugas')

@section('title', 'Detail Penyewaan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('petugas.penyewaan.index') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali</a>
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
                    <div><dt class="text-slate-500">Telepon</dt><dd>{{ $penyewaan->pelanggan?->telepon ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">NIK</dt><dd>{{ $penyewaan->pelanggan?->nik ?? '-' }}</dd></div>
                    <div><dt class="text-slate-500">No. SIM</dt><dd>{{ $penyewaan->pelanggan?->no_sim ?? '-' }}</dd></div>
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
                        <div><dt class="text-slate-500">Tanggal Kembali</dt><dd>{{ $penyewaan->pengembalian->tanggal_kembali_aktual->format('d/m/Y') }}</dd></div>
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
                    <div class="flex justify-between"><dt class="text-slate-500">Biaya Sewa</dt><dd>Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Deposit</dt><dd>Rp {{ number_format((float) $penyewaan->deposit, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-semibold">
                        <dt>Total</dt>
                        <dd>Rp {{ number_format((float) $penyewaan->total_biaya + (float) $penyewaan->deposit, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm">
                <h2 class="mb-3 font-semibold">Aksi Petugas</h2>
                <div class="space-y-2 text-sm">
                    @if ($penyewaan->status === 'menunggu')
                        <form method="POST" action="{{ route('petugas.penyewaan.setujui', $penyewaan) }}" onsubmit="return confirm('Setujui pengajuan ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2 font-medium text-white hover:bg-emerald-700">Setujui Pengajuan</button>
                        </form>
                        <form method="POST" action="{{ route('petugas.penyewaan.tolak', $penyewaan) }}" onsubmit="return confirm('Tolak pengajuan ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full rounded-lg bg-rose-600 px-4 py-2 font-medium text-white hover:bg-rose-700">Tolak Pengajuan</button>
                        </form>
                    @endif

                    @if ($penyewaan->status === 'disetujui')
                        <form method="POST" action="{{ route('petugas.penyewaan.mulai', $penyewaan) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 font-medium text-white hover:bg-indigo-700">Mulai Penyewaan</button>
                        </form>
                    @endif

                    @if (in_array($penyewaan->status, ['disetujui', 'berjalan'], true))
                        <a href="{{ route('petugas.pengembalian.create', $penyewaan) }}" class="block w-full rounded-lg bg-sky-600 px-4 py-2 text-center font-medium text-white hover:bg-sky-700">Proses Pengembalian</a>
                    @endif

                    <a href="{{ route('petugas.penyewaan.surat', $penyewaan) }}" target="_blank" class="block w-full rounded-lg border border-slate-300 px-4 py-2 text-center font-medium text-slate-700 hover:bg-slate-50">Cetak Surat Perjanjian</a>
                </div>
            </div>
        </div>
    </div>
@endsection
