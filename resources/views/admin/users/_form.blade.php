@php
    $isEdit = isset($user);
    $currentRole = old('role', $user->role ?? 'pelanggan');
    $pelanggan = $user->pelanggan ?? null;
@endphp

<form method="POST" action="{{ $action }}" class="space-y-4">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div x-data="{ role: '{{ $currentRole }}' }" class="space-y-4">
        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm font-medium">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Password {{ $isEdit ? '(opsional)' : '' }}</label>
                <input type="password" name="password" {{ $isEdit ? '' : 'required' }}
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                @if ($isEdit)
                    <p class="mt-1 text-xs text-slate-500">Kosongkan jika tidak ingin mengubah password.</p>
                @endif
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium">Role</label>
                <select name="role" x-model="role" required
                    class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="pelanggan">Pelanggan</option>
                </select>
            </div>
        </div>

        <div x-show="role === 'pelanggan'" x-cloak class="rounded-xl border border-sky-200 bg-sky-50 p-4">
            <h3 class="mb-3 text-sm font-semibold text-sky-900">Data Pelanggan</h3>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-medium">NIK (16 digit)</label>
                    <input type="text" name="nik" value="{{ old('nik', $pelanggan->nik ?? '') }}" maxlength="16"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">No. SIM</label>
                    <input type="text" name="no_sim" value="{{ old('no_sim', $pelanggan->no_sim ?? '') }}"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium">Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $pelanggan->telepon ?? '') }}"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-sm font-medium">Alamat</label>
                    <textarea name="alamat" rows="3"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan User' }}
        </button>
        <a href="{{ route('admin.users.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
    </div>
</form>
