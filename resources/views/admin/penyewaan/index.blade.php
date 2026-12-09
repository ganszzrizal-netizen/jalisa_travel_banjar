@extends('layouts.admin')

@section('title', 'Semua Penyewaan')

@section('content')
    <form method="GET" action="{{ route('admin.penyewaan.index') }}" class="mb-4 flex flex-wrap items-end gap-2">
        <div>
            <label class="mb-1 block text-xs text-slate-500">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama pelanggan / plat"
                class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="mb-1 block text-xs text-slate-500">Dari tanggal</label>
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="mb-1 block text-xs text-slate-500">Sampai tanggal</label>
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="mb-1 block text-xs text-slate-500">Status</label>
            <select name="status" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua</option>
                @foreach (['menunggu', 'disetujui', 'berjalan', 'selesai', 'batal'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
        <a href="{{ route('admin.penyewaan.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:underline">Reset</a>
    </form>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Mobil</th>
                    <th class="px-4 py-3">Tanggal Sewa</th>
                    <th class="px-4 py-3">Lama</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($penyewaans as $penyewaan)
                    <tr>
                        <td class="px-4 py-3 font-mono">#{{ str_pad($penyewaan->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-4 py-3">{{ $penyewaan->pelanggan?->user?->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            {{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}
                            <span class="block text-xs text-slate-500">{{ $penyewaan->mobil?->plat_nomor }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $penyewaan->lama_sewa }} hari</td>
                        <td class="px-4 py-3">Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">@include('partials.status-badge', ['status' => $penyewaan->status])</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.penyewaan.show', $penyewaan) }}" class="text-indigo-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-slate-500">Tidak ada data penyewaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $penyewaans->links() }}</div>
@endsection
