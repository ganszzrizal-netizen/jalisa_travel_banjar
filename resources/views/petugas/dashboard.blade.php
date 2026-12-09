@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Mobil Tersedia</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $mobilTersedia }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Mobil Disewa</p>
            <p class="mt-2 text-3xl font-bold text-orange-600">{{ $mobilDisewa }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Transaksi Hari Ini</p>
            <p class="mt-2 text-3xl font-bold text-sky-600">{{ $transaksiHariIni }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Menunggu Persetujuan</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $pengajuanMenunggu }}</p>
        </div>
    </div>

    <div class="mt-6 rounded-xl bg-white p-5 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold">Pengajuan Terbaru</h2>
            <a href="{{ route('petugas.penyewaan.index', ['status' => 'menunggu']) }}" class="text-sm text-emerald-700 hover:underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-3 py-2">Pelanggan</th>
                        <th class="px-3 py-2">Mobil</th>
                        <th class="px-3 py-2">Tanggal</th>
                        <th class="px-3 py-2">Lama</th>
                        <th class="px-3 py-2">Total</th>
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pengajuanTerbaru as $penyewaan)
                        <tr>
                            <td class="px-3 py-2">{{ $penyewaan->pelanggan?->user?->name ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}</td>
                            <td class="px-3 py-2">{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</td>
                            <td class="px-3 py-2">{{ $penyewaan->lama_sewa }} hari</td>
                            <td class="px-3 py-2">Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</td>
                            <td class="px-3 py-2 text-right">
                                <a href="{{ route('petugas.penyewaan.show', $penyewaan) }}" class="text-emerald-700 hover:underline">Proses</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-slate-500">Tidak ada pengajuan menunggu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
