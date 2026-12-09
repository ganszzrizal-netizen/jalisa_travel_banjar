@extends('layouts.admin')

@section('title', 'Manajemen Mobil')

@section('content')
    <div class="mb-4 flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
        <form method="GET" action="{{ route('admin.mobil.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari plat/merk/model..."
                class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <select name="jenis_mobil_id" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua jenis</option>
                @foreach ($jenisMobils as $jenis)
                    <option value="{{ $jenis->id }}" @selected((string) request('jenis_mobil_id') === (string) $jenis->id)>{{ $jenis->nama_jenis }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua status</option>
                <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                <option value="disewa" @selected(request('status') === 'disewa')>Disewa</option>
            </select>
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
        </form>
        <a href="{{ route('admin.mobil.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">+ Tambah Mobil</a>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Foto</th>
                    <th class="px-4 py-3">Mobil</th>
                    <th class="px-4 py-3">Plat</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Tarif/Hari</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($mobils as $mobil)
                    <tr>
                        <td class="px-4 py-3">
                            <img src="{{ $mobil->foto_url }}" alt="{{ $mobil->merk }}" class="h-12 w-20 rounded object-cover">
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $mobil->merk }} {{ $mobil->model }}</p>
                            <p class="text-xs text-slate-500">Tahun {{ $mobil->tahun }}</p>
                        </td>
                        <td class="px-4 py-3 font-mono">{{ $mobil->plat_nomor }}</td>
                        <td class="px-4 py-3">{{ $mobil->jenisMobil?->nama_jenis ?? '-' }}</td>
                        <td class="px-4 py-3">Rp {{ number_format((float) $mobil->tarif_per_hari, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">@include('partials.status-badge', ['status' => $mobil->status])</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.mobil.edit', $mobil) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.mobil.destroy', $mobil) }}" class="inline" onsubmit="return confirm('Hapus mobil ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">Tidak ada data mobil.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $mobils->links() }}</div>
@endsection
