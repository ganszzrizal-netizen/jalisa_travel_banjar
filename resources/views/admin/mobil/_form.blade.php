@php
    $isEdit = isset($mobil);
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Jenis Mobil</label>
            <select name="jenis_mobil_id" required
                class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Pilih jenis</option>
                @foreach ($jenisMobils as $jenis)
                    <option value="{{ $jenis->id }}" @selected((string) old('jenis_mobil_id', $mobil->jenis_mobil_id ?? '') === (string) $jenis->id)>
                        {{ $jenis->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Plat Nomor</label>
            <input type="text" name="plat_nomor" value="{{ old('plat_nomor', $mobil->plat_nomor ?? '') }}" required placeholder="B 1234 ABC"
                class="w-full rounded-lg border-slate-300 text-sm uppercase focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Merk</label>
            <input type="text" name="merk" value="{{ old('merk', $mobil->merk ?? '') }}" required
                class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Model</label>
            <input type="text" name="model" value="{{ old('model', $mobil->model ?? '') }}" required
                class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Tahun</label>
            <input type="number" name="tahun" value="{{ old('tahun', $mobil->tahun ?? date('Y')) }}" min="1990" max="{{ date('Y') + 1 }}" required
                class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Tarif per Hari (Rp)</label>
            <input type="number" name="tarif_per_hari" value="{{ old('tarif_per_hari', $mobil->tarif_per_hari ?? '') }}" min="0" step="1000" required
                class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Status</label>
            <select name="status" required
                class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="tersedia" @selected(old('status', $mobil->status ?? 'tersedia') === 'tersedia')>Tersedia</option>
                <option value="disewa" @selected(old('status', $mobil->status ?? '') === 'disewa')>Disewa</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Foto</label>
            <input type="file" name="foto" accept="image/*"
                class="w-full rounded-lg border border-slate-300 p-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-indigo-700">
            @if ($isEdit && $mobil->foto)
                <img src="{{ $mobil->foto_url }}" alt="Foto mobil" class="mt-2 h-24 w-40 rounded object-cover">
            @endif
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Mobil' }}
        </button>
        <a href="{{ route('admin.mobil.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
    </div>
</form>
