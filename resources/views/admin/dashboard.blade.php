@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Mobil</p>
            <p class="mt-2 text-3xl font-bold">{{ $totalMobil }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Mobil Tersedia</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $mobilTersedia }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Mobil Disewa</p>
            <p class="mt-2 text-3xl font-bold text-orange-600">{{ $mobilDisewa }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Pendapatan Bulan Ini</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">Rp {{ number_format((float) $pendapatanBulanIni, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-4">
        <div class="rounded-xl bg-white p-5 shadow-sm xl:col-span-3">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-semibold">Penyewaan Terbaru</h2>
                <a href="{{ route('admin.penyewaan.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-2">Pelanggan</th>
                            <th class="px-3 py-2">Mobil</th>
                            <th class="px-3 py-2">Tanggal</th>
                            <th class="px-3 py-2">Total</th>
                            <th class="px-3 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($penyewaanTerbaru as $penyewaan)
                            <tr>
                                <td class="px-3 py-2">{{ $penyewaan->pelanggan?->user?->name ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}</td>
                                <td class="px-3 py-2">{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</td>
                                <td class="px-3 py-2">Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</td>
                                <td class="px-3 py-2">@include('partials.status-badge', ['status' => $penyewaan->status])</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-6 text-center text-slate-500">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Pelanggan</p>
            <p class="mt-2 text-3xl font-bold text-sky-600">{{ $totalPelanggan }}</p>
            <a href="{{ route('admin.users.index', ['role' => 'pelanggan']) }}" class="mt-4 inline-block text-sm text-indigo-600 hover:underline">Kelola pelanggan</a>
        </div>
    </div>
@endsection
