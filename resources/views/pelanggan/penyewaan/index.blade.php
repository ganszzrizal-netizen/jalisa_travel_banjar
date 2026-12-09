@extends('layouts.pelanggan')

@section('title', 'Penyewaan Saya')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <p class="text-sm text-slate-500">Riwayat dan status pengajuan penyewaan Anda.</p>
        <a href="{{ route('pelanggan.mobil.index') }}" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">+ Sewa Mobil</a>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Mobil</th>
                    <th class="px-4 py-3">Tanggal Sewa</th>
                    <th class="px-4 py-3">Lama</th>
                    <th class="px-4 py-3">Biaya</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($penyewaans as $penyewaan)
                    <tr>
                        <td class="px-4 py-3 font-mono">#{{ str_pad($penyewaan->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-4 py-3">
                            {{ $penyewaan->mobil?->merk }} {{ $penyewaan->mobil?->model }}
                            <span class="block text-xs text-slate-500">{{ $penyewaan->mobil?->plat_nomor }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $penyewaan->tanggal_sewa->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $penyewaan->lama_sewa }} hari</td>
                        <td class="px-4 py-3">Rp {{ number_format((float) $penyewaan->total_biaya, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">@include('partials.status-badge', ['status' => $penyewaan->status])</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('pelanggan.penyewaan.show', $penyewaan) }}" class="text-sky-700 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada penyewaan. Mulai dari katalog mobil.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $penyewaans->links() }}</div>
@endsection
