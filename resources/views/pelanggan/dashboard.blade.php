@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Mobil Tersedia</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $mobilTersedia }}</p>
            <a href="{{ route('pelanggan.mobil.index', ['status' => 'tersedia']) }}" class="mt-3 inline-block text-sm text-sky-700 hover:underline">Lihat katalog</a>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Penyewaan Saya</p>
            <p class="mt-2 text-3xl font-bold text-sky-600">{{ $totalPenyewaan }}</p>
            <a href="{{ route('pelanggan.penyewaan.index') }}" class="mt-3 inline-block text-sm text-sky-700 hover:underline">Riwayat lengkap</a>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Data Pelanggan</p>
            <p class="mt-2 text-sm font-medium">{{ $pelanggan->nik }}</p>
            <p class="text-sm text-slate-500">SIM {{ $pelanggan->no_sim }}</p>
            <a href="{{ route('pelanggan.profil.edit') }}" class="mt-3 inline-block text-sm text-sky-700 hover:underline">Edit profil</a>
        </div>
    </div>

    <div class="mt-6 rounded-xl bg-white p-5 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold">Riwayat Terbaru</h2>
            <a href="{{ route('pelanggan.penyewaan.index') }}" class="text-sm text-sky-700 hover:underline">Lihat semua</a>
        </div>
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
                        <th class="px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($riwayatTerbaru as $penyewaan)
                        <tr>
                            <td class="px-3 py-2 font-mono">#{{ str_pad($penyewaan->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-3 py-2">{{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}</td>
                            <td class="px-3 py-2">{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</td>
                            <td class="px-3 py-2">{{ $penyewaan->lama_sewa }} hari</td>
                            <td class="px-3 py-2">Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</td>
                            <td class="px-3 py-2">@include('partials.status-badge', ['status' => $penyewaan->status])</td>
                            <td class="px-3 py-2 text-right">
                                <a href="{{ route('pelanggan.penyewaan.show', $penyewaan) }}" class="text-sky-700 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-6 text-center text-slate-500">Belum ada riwayat penyewaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
