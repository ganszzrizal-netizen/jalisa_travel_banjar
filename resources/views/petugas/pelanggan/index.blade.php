@extends('layouts.petugas')

@section('title', 'Data Pelanggan')

@section('content')
    <form method="GET" action="{{ route('petugas.pelanggan.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/NIK/SIM..."
            class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Cari</button>
    </form>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">NIK</th>
                    <th class="px-4 py-3">No. SIM</th>
                    <th class="px-4 py-3">Telepon</th>
                    <th class="px-4 py-3">Total Sewa</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pelanggans as $pelanggan)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $pelanggan->user?->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $pelanggan->nik }}</td>
                        <td class="px-4 py-3">{{ $pelanggan->no_sim }}</td>
                        <td class="px-4 py-3">{{ $pelanggan->telepon }}</td>
                        <td class="px-4 py-3">{{ $pelanggan->penyewaan_count }} transaksi</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('petugas.pelanggan.show', $pelanggan) }}" class="text-emerald-700 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pelanggans->links() }}</div>
@endsection
