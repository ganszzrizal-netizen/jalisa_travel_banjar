@php
    $badgeClasses = [
        'menunggu' => 'bg-amber-100 text-amber-800',
        'disetujui' => 'bg-blue-100 text-blue-800',
        'berjalan' => 'bg-indigo-100 text-indigo-800',
        'selesai' => 'bg-emerald-100 text-emerald-800',
        'batal' => 'bg-rose-100 text-rose-800',
        'tersedia' => 'bg-emerald-100 text-emerald-800',
        'disewa' => 'bg-orange-100 text-orange-800',
        'admin' => 'bg-slate-800 text-white',
        'petugas' => 'bg-emerald-100 text-emerald-800',
        'pelanggan' => 'bg-sky-100 text-sky-800',
    ];
@endphp
<span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClasses[$status] ?? 'bg-slate-100 text-slate-700' }}">
    {{ ucfirst($status) }}
</span>
