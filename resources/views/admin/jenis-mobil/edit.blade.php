@extends('layouts.admin')

@section('title', 'Edit Jenis Mobil')

@section('content')
    <div class="max-w-xl rounded-xl bg-white p-5 shadow-sm">
        <form method="POST" action="{{ route('admin.jenis-mobil.update', $jenisMobil) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-1 block text-sm font-medium">Nama Jenis</label>
                <input type="text" name="nama_jenis" value="{{ old('nama_jenis', $jenisMobil->nama_jenis) }}" required
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Simpan Perubahan</button>
                <a href="{{ route('admin.jenis-mobil.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
@endsection
