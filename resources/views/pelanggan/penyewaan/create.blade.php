@extends('layouts.pelanggan')

@section('title', 'Ajukan Penyewaan')

@php
    $selectedId = old('mobil_id', $mobilTerpilih);
    $selectedMobil = $selectedId ? $mobils->firstWhere('id', (int) $selectedId) : null;
    $initialTarif = (float) ($selectedMobil?->tarif_per_hari ?? 0);
@endphp

@section('content')
    <div class="mb-4">
        <a href="{{ route('pelanggan.mobil.index') }}" class="text-sm text-sky-700 hover:underline">&larr; Kembali ke katalog</a>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2">
            <div class="rounded-xl bg-white p-5 shadow-sm">
                <h2 class="mb-4 font-semibold">Form Pengajuan Sewa</h2>

                <form method="POST" action="{{ route('pelanggan.penyewaan.store') }}" class="space-y-4"
                    x-data="{
                        tarif: {{ $initialTarif }},
                        lama: {{ (int) old('lama_sewa', 1) }},
                        deposit: {{ (float) old('deposit', 500000) }},
                        get total() { return (this.tarif * this.lama) + this.deposit; }
                    }">
                    @csrf

                    <div>
                        <label class="mb-1 block text-sm font-medium">Pilih Mobil</label>
                        <select name="mobil_id" required
                            x-on:change="tarif = parseFloat($event.target.selectedOptions[0].dataset.tarif || 0)"
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                            <option value="" data-tarif="0">-- Pilih mobil tersedia --</option>
                            @foreach ($mobils as $mobil)
                                <option value="{{ $mobil->id }}" data-tarif="{{ (float) $mobil->tarif_per_hari }}"
                                    @selected((string) $selectedId === (string) $mobil->id)>
                                    {{ $mobil->merk }} {{ $mobil->model }} ({{ $mobil->plat_nomor }}) — Rp {{ number_format((float) $mobil->tarif_per_hari, 0, ',', '.') }}/hari
                                </option>
                            @endforeach
                        </select>
                        @if ($mobils->isEmpty())
                            <p class="mt-1 text-xs text-rose-600">Tidak ada mobil tersedia saat ini.</p>
                        @endif
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium">Tanggal Sewa</label>
                            <input type="date" name="tanggal_sewa" value="{{ old('tanggal_sewa', now()->toDateString()) }}"
                                min="{{ now()->toDateString() }}" required
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium">Lama Sewa (hari)</label>
                            <input type="number" name="lama_sewa" min="1" max="365" x-model.number="lama" required
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium">Deposit (Rp)</label>
                            <input type="number" name="deposit" min="0" step="50000" x-model.number="deposit" required
                                class="w-full rounded-lg border-slate-300 text-sm focus:border-sky-500 focus:ring-sky-500">
                            <p class="mt-1 text-xs text-slate-500">Deposit dikembalikan/diperhitungkan saat pengembalian.</p>
                        </div>
                        <div class="rounded-lg bg-sky-50 p-4 text-sm">
                            <p class="text-slate-500">Estimasi Total</p>
                            <p class="mt-1 text-xl font-bold text-sky-700">
                                <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(total)"></span>
                            </p>
                            <p class="mt-1 text-xs text-slate-500">Biaya sewa + deposit (belum termasuk denda).</p>
                        </div>
                    </div>

                    <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">
                        Kirim Pengajuan
                    </button>
                </form>
            </div>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-semibold">Alur Penyewaan</h2>
            <ol class="space-y-3 text-sm text-slate-600">
                <li><span class="font-semibold text-slate-800">1.</span> Pilih mobil dan isi tanggal serta lama sewa.</li>
                <li><span class="font-semibold text-slate-800">2.</span> Pengajuan berstatus <em>menunggu</em>.</li>
                <li><span class="font-semibold text-slate-800">3.</span> Petugas menyetujui atau menolak.</li>
                <li><span class="font-semibold text-slate-800">4.</span> Setelah dikembalikan, denda dihitung otomatis bila terlambat.</li>
            </ol>
        </div>
    </div>
@endsection
