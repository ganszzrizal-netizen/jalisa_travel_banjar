@extends('layouts.petugas')

@section('title', 'Data Pengembalian')

@section('content')
    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Tanggal Kembali</th>
                    <th class="px-4 py-3">Kode Sewa</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Mobil</th>
                    <th class="px-4 py-3">Terlambat</th>
                    <th class="px-4 py-3">Denda</th>
                    <th class="px-4 py-3">Total Bayar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pengembalians as $pengembalian)
                    <tr>
                        <td class="px-4 py-3">{{ $pengembalian->tanggal_kembali_aktual->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('petugas.penyewaan.show', $pengembalian->penyewaan) }}" class="font-mono text-emerald-700 hover:underline">
                                #{{ str_pad($pengembalian->penyewaan_id, 4, '0', STR_PAD_LEFT) }}
                            </a>
                        </td>
                        <td class="px-4 py-3">{{ $pengembalian->penyewaan?->pelanggan?->user?->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $pengembalian->penyewaan?->mobil?->plat_nomor ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $pengembalian->hari_terlambat }} hari</td>
                        <td class="px-4 py-3 text-rose-600">Rp {{ number_format((float) $pengembalian->denda, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 font-medium">Rp {{ number_format((float) $pengembalian->total_bayar, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada pengembalian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $pengembalians->links() }}</div>
@endsection
