@extends('layouts.pelanggan')

@section('title', 'Profil Pelanggan')

@section('content')
    <div class="max-w-2xl rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 font-semibold">Data Profil</h2>

        <form method="POST" action="{{ route('pelanggan.profil.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">NIK (16 digit)</label>
                    <input type="text" name="nik" value="{{ old('nik', $pelanggan?->nik) }}" maxlength="16" required
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">No. SIM</label>
                    <input type="text" name="no_sim" value="{{ old('no_sim', $pelanggan?->no_sim) }}" required
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $pelanggan?->telepon) }}" required
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1 block text-sm font-medium">Alamat</label>
                    <textarea name="alamat" rows="3" required
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">{{ old('alamat', $pelanggan?->alamat) }}</textarea>
                </div>
            </div>

            <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">Simpan Profil</button>
        </form>
    </div>
@endsection
