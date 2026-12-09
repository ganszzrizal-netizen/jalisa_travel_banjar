@extends('layouts.admin')

@section('title', 'Laporan Penyewaan')

@section('content')
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="mb-4 flex flex-wrap items-end gap-2">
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
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Tampilkan</button>
        <a href="{{ route('admin.laporan.cetak', request()->query()) }}" target="_blank"
            class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Cetak / PDF</a>
    </form>

    <div class="mb-4 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Biaya Sewa</p>
            <p class="mt-2 text-xl font-bold text-indigo-600">Rp {{ number_format((float) $totalBiaya, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Deposit</p>
            <p class="mt-2 text-xl font-bold text-sky-600">Rp {{ number_format((float) $totalDeposit, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Denda</p>
            <p class="mt-2 text-xl font-bold text-rose-600">Rp {{ number_format((float) $totalDenda, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Mobil</th>
                    <th class="px-4 py-3">Lama</th>
                    <th class="px-4 py-3">Biaya</th>
                    <th class="px-4 py-3">Deposit</th>
                    <th class="px-4 py-3">Denda</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($penyewaans as $penyewaan)
                    <tr>
                        <td class="px-4 py-3 font-mono">#{{ str_pad($penyewaan->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-4 py-3">{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $penyewaan->pelanggan?->user?->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $penyewaan->mobil?->plat_nomor }}</td>
                        <td class="px-4 py-3">{{ $penyewaan->lama_sewa }} hari</td>
                        <td class="px-4 py-3">Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">Rp {{ number_format((float) $penyewaan->deposit, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">Rp {{ number_format((float) ($penyewaan->pengembalian?->denda ?? 0), 0, ',', '.') }}</td>
                        <td class="px-4 py-3">@include('partials.status-badge', ['status' => $penyewaan->status])</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-slate-500">Tidak ada data laporan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $penyewaans->links() }}</div>
@endsection
