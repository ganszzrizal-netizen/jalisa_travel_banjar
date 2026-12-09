@extends('layouts.admin')

@section('title', 'Jenis Mobil')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <p class="text-sm text-slate-500">Kelola kategori/jenis kendaraan.</p>
        <a href="{{ route('admin.jenis-mobil.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">+ Tambah Jenis</a>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama Jenis</th>
                    <th class="px-4 py-3">Jumlah Mobil</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($jenisMobils as $jenisMobil)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $jenisMobil->nama_jenis }}</td>
                        <td class="px-4 py-3">{{ $jenisMobil->mobil_count }} mobil</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.jenis-mobil.edit', $jenisMobil) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.jenis-mobil.destroy', $jenisMobil) }}" class="inline" onsubmit="return confirm('Hapus jenis mobil ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-slate-500">Belum ada jenis mobil.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $jenisMobils->links() }}</div>
@endsection
