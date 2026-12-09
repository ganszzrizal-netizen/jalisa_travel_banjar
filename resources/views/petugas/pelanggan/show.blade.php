@extends('layouts.petugas')

@section('title', 'Detail Pelanggan')

@section('content')
    <div class="mb-4">
        <a href="{{ route('petugas.pelanggan.index') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali</a>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-semibold">Data Pelanggan</h2>
            <dl class="space-y-3 text-sm">
                <div><dt class="text-slate-500">Nama</dt><dd class="font-medium">{{ $pelanggan->user?->name ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Email</dt><dd>{{ $pelanggan->user?->email ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">NIK</dt><dd>{{ $pelanggan->nik }}</dd></div>
                <div><dt class="text-slate-500">No. SIM</dt><dd>{{ $pelanggan->no_sim }}</dd></div>
                <div><dt class="text-slate-500">Telepon</dt><dd>{{ $pelanggan->telepon }}</dd></div>
                <div><dt class="text-slate-500">Alamat</dt><dd>{{ $pelanggan->alamat }}</dd></div>
            </dl>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm xl:col-span-2">
            <h2 class="mb-4 font-semibold">Riwayat Penyewaan</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-2">Kode</th>
                            <th class="px-3 py-2">Mobil</th>
                            <th class="px-3 py-2">Tanggal</th>
                            <th class="px-3 py-2">Lama</th>
                            <th class="px-3 py-2">Total</th>
                            <th class="px-3 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pelanggan->penyewaan as $penyewaan)
                            <tr>
                                <td class="px-3 py-2">
                                    <a href="{{ route('petugas.penyewaan.show', $penyewaan) }}" class="text-emerald-700 hover:underline">
                                        #{{ str_pad($penyewaan->id, 4, '0', STR_PAD_LEFT) }}
                                    </a>
                                </td>
                                <td class="px-3 py-2">{{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}</td>
                                <td class="px-3 py-2">{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</td>
                                <td class="px-3 py-2">{{ $penyewaan->lama_sewa }} hari</td>
                                <td class="px-3 py-2">Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</td>
                                <td class="px-3 py-2">@include('partials.status-badge', ['status' => $penyewaan->status])</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-3 py-6 text-center text-slate-500">Belum ada riwayat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
